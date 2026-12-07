<?php
/**
 * Paystack Payment Gateway Service (Ghana Cedis - GHS)
 * Handles official API transaction initialization, server-side verification,
 * HMAC-SHA512 webhook validation, idempotent settlement, and refunds.
 * Elmwood International School
 */

declare(strict_types=1);

namespace App\Services;

use App\Helpers\Database;
use App\Helpers\Money;
use App\Helpers\View;
use App\Models\FinanceAccount;
use App\Models\FinanceNotice;
use App\Models\FinancialAuditLog;
use App\Models\PaymentTransaction;

class PaystackService
{
    private array $config;

    public function __construct()
    {
        $this->config = require dirname(__DIR__, 2) . '/config/paystack.php';
    }

    public function getConfig(): array
    {
        return $this->config;
    }

    public function isConfigured(): bool
    {
        return !empty($this->config['public_key']) && !empty($this->config['secret_key']);
    }

    public function getMode(): string
    {
        return $this->config['mode'] ?? 'test';
    }

    /**
     * Initialize a Paystack transaction for a specific student fee obligation
     * Never exposes secret key; validates ownership, balance, and partial payment rules on backend
     */
    public function initializeForParent(
        int $parentId,
        int $userId,
        string $parentEmail,
        int $studentId,
        int $obligationId,
        string $amountInput,
        ?int $instalmentId = null,
        ?string $preferredChannel = null
    ): array {
        if (!$this->isConfigured()) {
            throw new \RuntimeException('Paystack online payments are not yet configured. Please add PAYSTACK_PUBLIC_KEY and PAYSTACK_SECRET_KEY in .env or use Report a Payment for offline bank transfers.');
        }

        // Verify student belongs to parent
        $owns = (int)Database::fetchColumn(
            "SELECT COUNT(*) FROM student_parents WHERE parent_id = ? AND student_id = ?",
            [$parentId, $studentId]
        );
        if ($owns === 0) {
            throw new \RuntimeException('Unauthorized access to student fee account.');
        }

        $obl = Database::fetchOne("
            SELECT sfo.*, fd.fee_name, fd.fee_code, fd.fee_category, fd.fee_scope, fd.allow_partial_payment,
                   s.student_id as student_code, s.first_name, s.last_name
            FROM student_fee_obligations sfo
            JOIN fee_definitions fd ON fd.id = sfo.fee_definition_id
            JOIN students s ON s.id = sfo.student_id
            WHERE sfo.id = ? AND sfo.student_id = ? AND sfo.is_active = 1 AND fd.status = 'Active'
        ", [$obligationId, $studentId]);

        if (!$obl) {
            throw new \InvalidArgumentException('Selected fee obligation was not found or is inactive.');
        }

        $amount = Money::normalize($amountInput);
        if (Money::compare($amount, '0.00') <= 0) {
            throw new \InvalidArgumentException('Payment amount must be greater than zero.');
        }
        if (Money::compare($obl['balance'], '0.00') <= 0) {
            throw new \RuntimeException('This fee has already been paid in full.');
        }
        if (Money::compare($amount, $obl['balance']) > 0) {
            throw new \InvalidArgumentException('Payment amount cannot exceed the outstanding fee balance (' . Money::format($obl['balance']) . ').');
        }
        if ((int)$obl['allow_partial_payment'] === 0 && Money::compare($amount, $obl['balance']) < 0) {
            throw new \InvalidArgumentException('Partial payments are not enabled for this fee. Please pay the full balance of ' . Money::format($obl['balance']) . '.');
        }

        $reference = PaymentTransaction::generateTransactionRef('EIS-PSK');
        $minorUnits = Money::toMinorUnits($amount);
        $currency = $this->config['currency'] ?: 'GHS';
        $callbackUrl = $this->config['callback_url'] ?: View::url('/parent/fees/paystack/callback');

        // Persist Pending transaction BEFORE calling Paystack so reference & expected amount are locked in DB
        Database::query("
            INSERT INTO payment_transactions (
                transaction_ref, student_id, parent_id, initiated_by_user_id,
                academic_year_id, term_id, fee_definition_id, student_fee_obligation_id, instalment_id,
                amount, currency, payment_method, payment_channel, payment_date,
                payment_status, verification_status, gateway_provider, gateway_reference,
                notes, created_at
            ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'Paystack Online Payment', 'pending', ?, 'Pending', 'Pending', 'paystack', ?, ?, NOW())
        ", [
            $reference,
            $studentId,
            $parentId,
            $userId,
            (int)$obl['academic_year_id'],
            (int)$obl['term_id'],
            (int)$obl['fee_definition_id'],
            $obligationId,
            $instalmentId,
            $amount,
            $currency,
            date('Y-m-d'),
            $reference,
            'Paystack checkout initiated for ' . $obl['fee_name'],
        ]);

        $txId = (int)Database::lastInsertId();

        $allowedChannels = $this->config['default_channels'] ?? ['card', 'mobile_money', 'bank_transfer'];
        $channels = ($preferredChannel && in_array($preferredChannel, $allowedChannels, true))
            ? [$preferredChannel]
            : $allowedChannels;

        $payload = [
            'email'        => $parentEmail,
            'amount'       => $minorUnits,
            'currency'     => $currency,
            'reference'    => $reference,
            'callback_url' => $callbackUrl,
            'channels'     => $channels,
            'metadata'     => [
                'transaction_id' => $txId,
                'student_id'     => $studentId,
                'student_code'   => $obl['student_code'],
                'student_name'   => $obl['first_name'] . ' ' . $obl['last_name'],
                'parent_id'      => $parentId,
                'obligation_id'  => $obligationId,
                'fee_name'       => $obl['fee_name'],
                'instalment_id'  => $instalmentId,
            ],
        ];

        $resp = $this->request('POST', '/transaction/initialize', $payload);
        if (empty($resp['status']) || empty($resp['data']['authorization_url'])) {
            Database::query("
                UPDATE payment_transactions
                SET payment_status = 'Failed', verification_status = 'Failed', gateway_response = ?, updated_at = NOW()
                WHERE id = ?
            ", [json_encode($resp), $txId]);

            throw new \RuntimeException('Paystack initialization failed: ' . ($resp['message'] ?? 'Unknown gateway error.'));
        }

        $authUrl = $resp['data']['authorization_url'];
        Database::query("
            UPDATE payment_transactions
            SET gateway_authorization_url = ?, gateway_response = ?, updated_at = NOW()
            WHERE id = ?
        ", [$authUrl, json_encode($resp), $txId]);

        FinancialAuditLog::record(
            $userId,
            'parent',
            'paystack_payment_initiated',
            'payment_transaction',
            (string)$txId,
            $studentId,
            null,
            ['reference' => $reference, 'amount' => $amount, 'currency' => $currency]
        );

        return [
            'transaction_id'    => $txId,
            'reference'         => $reference,
            'authorization_url' => $authUrl,
        ];
    }

    /**
     * Server-side Paystack transaction verification (/transaction/verify/:reference)
     */
    public function verifyAndSettle(string $reference): array
    {
        if (!$this->isConfigured()) {
            throw new \RuntimeException('Paystack API credentials are not configured.');
        }

        $resp = $this->request('GET', '/transaction/verify/' . rawurlencode($reference));
        if (empty($resp['status']) || empty($resp['data'])) {
            return [
                'success' => false,
                'status'  => 'Failed',
                'message' => $resp['message'] ?? 'Unable to verify transaction with Paystack.',
            ];
        }

        return $this->processVerifiedGatewayPayload($resp['data'], 'verify');
    }

    /**
     * Process verified Paystack payload (used by both callback verify and webhook charge.success)
     * Enforces idempotency, row locking, exact amount/currency validation, and ownership validation.
     */
    public function processVerifiedGatewayPayload(array $data, string $source = 'verify'): array
    {
        $reference = (string)($data['reference'] ?? '');
        $gatewayStatus = strtolower((string)($data['status'] ?? ''));
        $gatewayCurrency = strtoupper((string)($data['currency'] ?? ''));
        $gatewayAmountMinor = (int)($data['amount'] ?? 0);
        $channel = (string)($data['channel'] ?? 'paystack');

        if ($reference === '') {
            return ['success' => false, 'status' => 'Failed', 'message' => 'Missing Paystack reference.'];
        }

        $db = Database::getConnection();
        $startedTx = !$db->inTransaction();
        if ($startedTx) {
            $db->beginTransaction();
        }

        try {
            $tx = Database::fetchOne("
                SELECT pt.*, sfo.balance as obligation_balance, fd.fee_name, fd.fee_category, fd.fee_scope
                FROM payment_transactions pt
                LEFT JOIN student_fee_obligations sfo ON sfo.id = pt.student_fee_obligation_id
                LEFT JOIN fee_definitions fd ON fd.id = pt.fee_definition_id
                WHERE pt.transaction_ref = ? FOR UPDATE
            ", [$reference]);

            if (!$tx) {
                if ($startedTx) $db->rollBack();
                return ['success' => false, 'status' => 'NotFound', 'message' => 'Transaction reference not found in school ledger.'];
            }

            // Idempotency guard: already confirmed
            if ($tx['payment_status'] === 'Successful' && $tx['verification_status'] === 'Verified') {
                if ($source === 'webhook' && (int)$tx['webhook_verified'] === 0) {
                    Database::query("UPDATE payment_transactions SET webhook_verified = 1, updated_at = NOW() WHERE id = ?", [(int)$tx['id']]);
                }
                if ($startedTx) $db->commit();
                return [
                    'success'        => true,
                    'status'         => 'Successful',
                    'already_settled'=> true,
                    'transaction_id' => (int)$tx['id'],
                    'receipt_number' => $tx['receipt_number'],
                    'student_id'     => (int)$tx['student_id'],
                    'message'        => 'Transaction verified and settled.',
                ];
            }

            // If gateway says failed/abandoned
            if ($gatewayStatus !== 'success') {
                $mappedStatus = in_array($gatewayStatus, ['failed', 'abandoned', 'reversed'], true) ? 'Failed' : 'Pending';
                Database::query("
                    UPDATE payment_transactions
                    SET payment_status = ?, verification_status = ?, payment_channel = ?, gateway_response = ?, updated_at = NOW()
                    WHERE id = ?
                ", [
                    $mappedStatus,
                    $mappedStatus === 'Failed' ? 'Failed' : 'Pending',
                    $channel,
                    json_encode($data),
                    (int)$tx['id'],
                ]);

                FinancialAuditLog::record(
                    $tx['initiated_by_user_id'] ? (int)$tx['initiated_by_user_id'] : null,
                    'system',
                    'paystack_payment_' . strtolower($mappedStatus),
                    'payment_transaction',
                    (string)$tx['id'],
                    (int)$tx['student_id'],
                    ['payment_status' => $tx['payment_status']],
                    ['payment_status' => $mappedStatus, 'gateway_status' => $gatewayStatus]
                );

                if ($startedTx) $db->commit();
                return [
                    'success'        => false,
                    'status'         => $mappedStatus,
                    'transaction_id' => (int)$tx['id'],
                    'student_id'     => (int)$tx['student_id'],
                    'message'        => 'Payment was not completed (' . ucfirst($gatewayStatus ?: 'unknown') . ').',
                ];
            }

            // Security validation: currency & amount must match DB record
            $expectedMinor = Money::toMinorUnits($tx['amount']);
            if ($gatewayCurrency !== strtoupper($tx['currency']) || $gatewayAmountMinor < $expectedMinor) {
                Database::query("
                    UPDATE payment_transactions
                    SET payment_status = 'Failed', verification_status = 'Failed',
                        notes = CONCAT(COALESCE(notes,''), ' | Security mismatch: expected ', ?, ' ', ?, ', got ', ?, ' ', ?),
                        gateway_response = ?, updated_at = NOW()
                    WHERE id = ?
                ", [$tx['currency'], $expectedMinor, $gatewayCurrency, $gatewayAmountMinor, json_encode($data), (int)$tx['id']]);

                FinancialAuditLog::record(
                    null,
                    'system',
                    'paystack_amount_currency_mismatch',
                    'payment_transaction',
                    (string)$tx['id'],
                    (int)$tx['student_id'],
                    ['expected_minor' => $expectedMinor, 'expected_currency' => $tx['currency']],
                    ['received_minor' => $gatewayAmountMinor, 'received_currency' => $gatewayCurrency],
                    'Amount or currency mismatch detected during Paystack verification'
                );

                if ($startedTx) $db->commit();
                return [
                    'success' => false,
                    'status'  => 'Failed',
                    'message' => 'Payment amount or currency mismatch detected. Transaction flagged for security review.',
                ];
            }

            // Security validation: metadata student_id & parent_id if provided
            $meta = $data['metadata'] ?? [];
            if (is_array($meta) && isset($meta['student_id']) && (int)$meta['student_id'] !== (int)$tx['student_id']) {
                if ($startedTx) $db->rollBack();
                return ['success' => false, 'status' => 'Failed', 'message' => 'Transaction student mismatch.'];
            }

            // Settle confirmed payment!
            $receiptNumber = PaymentTransaction::generateReceiptNumber();
            $paidAt = !empty($data['paid_at']) ? date('Y-m-d H:i:s', strtotime((string)$data['paid_at'])) : date('Y-m-d H:i:s');
            $gatewayRef = (string)($data['id'] ?? $reference);

            Database::query("
                UPDATE payment_transactions
                SET receipt_number = ?, payment_status = 'Successful', verification_status = 'Verified',
                    payment_channel = ?, gateway_reference = ?, gateway_response = ?,
                    webhook_verified = ?, paid_at = ?, verified_at = NOW(), updated_at = NOW()
                WHERE id = ?
            ", [
                $receiptNumber,
                $channel,
                $gatewayRef,
                json_encode($data),
                $source === 'webhook' ? 1 : 0,
                $paidAt,
                (int)$tx['id'],
            ]);

            $obligationId = (int)$tx['student_fee_obligation_id'];
            $studentId = (int)$tx['student_id'];

            // Prevent duplicate allocation for this transaction
            $allocExists = (int)Database::fetchColumn("SELECT COUNT(*) FROM payment_allocations WHERE payment_transaction_id = ? AND status = 'Active'", [(int)$tx['id']]);
            if ($allocExists === 0 && $obligationId > 0) {
                Database::query("
                    INSERT INTO payment_allocations (
                        payment_transaction_id, student_fee_obligation_id, student_id,
                        allocated_amount, status, allocated_by, allocation_note, created_at
                    ) VALUES (?, ?, ?, ?, 'Active', ?, ?, NOW())
                ", [
                    (int)$tx['id'],
                    $obligationId,
                    $studentId,
                    $tx['amount'],
                    $tx['initiated_by_user_id'] ?: null,
                    'Paystack verified online payment (' . $channel . ')',
                ]);

                Database::query("UPDATE fee_definitions SET is_financially_finalised = 1 WHERE id = ?", [(int)$tx['fee_definition_id']]);
                FinanceAccount::recalculateObligation($obligationId);
                FinanceAccount::recalculateStudentSummary($studentId, (int)$tx['academic_year_id'], (int)$tx['term_id']);
            }

            // Record confirmed school income
            $incomeExists = (int)Database::fetchColumn("SELECT COUNT(*) FROM school_income_records WHERE related_transaction_id = ?", [(int)$tx['id']]);
            if ($incomeExists === 0) {
                Database::query("
                    INSERT INTO school_income_records (
                        income_ref, title, category, source_type, amount, income_date,
                        payment_method, reference_number, related_transaction_id, notes, recorded_by, created_at
                    ) VALUES (?, ?, ?, ?, ?, ?, 'Paystack Online Payment', ?, ?, ?, ?, NOW())
                ", [
                    'INC-' . $receiptNumber,
                    'Online Fee Payment - ' . ($tx['fee_name'] ?? 'School Fee'),
                    $tx['fee_category'] ?? 'Tuition Fees',
                    ($tx['fee_scope'] ?? 'Academic') === 'Additional' ? 'Additional Fee Collection' : 'Fee Collection',
                    $tx['amount'],
                    date('Y-m-d', strtotime($paidAt)),
                    $reference,
                    (int)$tx['id'],
                    'Paystack channel: ' . $channel,
                    (int)($tx['initiated_by_user_id'] ?: 1),
                ]);
            }

            // Record matched reconciliation
            $recExists = (int)Database::fetchColumn("SELECT COUNT(*) FROM payment_reconciliations WHERE payment_transaction_id = ?", [(int)$tx['id']]);
            if ($recExists === 0) {
                Database::query("
                    INSERT INTO payment_reconciliations (
                        payment_transaction_id, external_reference, external_amount, external_date,
                        source_channel, reconciliation_status, reconciled_at, created_at
                    ) VALUES (?, ?, ?, ?, 'Paystack', 'Matched', NOW(), NOW())
                ", [
                    (int)$tx['id'],
                    $reference,
                    $tx['amount'],
                    date('Y-m-d', strtotime($paidAt)),
                ]);
            }

            // Notify parent
            $senderId = (int)($tx['initiated_by_user_id'] ?: 1);
            FinanceNotice::sendForStudents([
                'notice_category'   => 'Payment Confirmation',
                'title'             => 'Online Payment Confirmed: ' . $receiptNumber,
                'message'           => sprintf(
                    'Your Paystack payment of %s for %s has been verified (%s). Official Receipt: %s.',
                    Money::format($tx['amount']),
                    $tx['fee_name'] ?? 'School Fee',
                    $channel,
                    $receiptNumber
                ),
                'fee_definition_id' => $tx['fee_definition_id'] ? (int)$tx['fee_definition_id'] : null,
                'fee_name'          => $tx['fee_name'] ?? null,
                'amount'            => $tx['amount'],
                'academic_year_id'  => (int)$tx['academic_year_id'],
                'term_id'           => (int)$tx['term_id'],
                'target_type'       => 'Individual',
            ], [$studentId], $senderId);

            FinancialAuditLog::record(
                $tx['initiated_by_user_id'] ? (int)$tx['initiated_by_user_id'] : null,
                $source === 'webhook' ? 'webhook' : 'parent',
                'paystack_payment_verified',
                'payment_transaction',
                (string)$tx['id'],
                $studentId,
                ['payment_status' => 'Pending'],
                ['payment_status' => 'Successful', 'receipt_number' => $receiptNumber, 'channel' => $channel, 'source' => $source]
            );

            if ($startedTx) {
                $db->commit();
            }

            return [
                'success'        => true,
                'status'         => 'Successful',
                'already_settled'=> false,
                'transaction_id' => (int)$tx['id'],
                'receipt_number' => $receiptNumber,
                'student_id'     => $studentId,
                'message'        => 'Payment verified and official receipt generated.',
            ];
        } catch (\Throwable $e) {
            if ($startedTx && $db->inTransaction()) {
                $db->rollBack();
            }
            throw $e;
        }
    }

    /**
     * Validate Paystack HMAC-SHA512 webhook signature
     */
    public function verifyWebhookSignature(string $rawBody, ?string $signatureHeader): bool
    {
        $secret = $this->config['webhook_secret'] ?? '';
        if ($secret === '' || empty($signatureHeader)) {
            return false;
        }
        $expected = hash_hmac('sha512', $rawBody, $secret);
        return hash_equals($expected, strtolower(trim($signatureHeader)));
    }

    /**
     * Handle incoming Paystack webhook payload with signature check and duplicate event idempotency
     */
    public function handleWebhook(string $rawBody, ?string $signatureHeader): array
    {
        $isValidSig = $this->verifyWebhookSignature($rawBody, $signatureHeader);
        $decoded = json_decode($rawBody, true);
        $eventType = is_array($decoded) ? (string)($decoded['event'] ?? 'unknown') : 'invalid_json';
        $data = is_array($decoded) && isset($decoded['data']) && is_array($decoded['data']) ? $decoded['data'] : [];
        $reference = (string)($data['reference'] ?? '');
        $eventHash = hash('sha256', $rawBody);

        if (!$isValidSig) {
            Database::query("
                INSERT IGNORE INTO paystack_webhook_events (event_type, reference, event_hash, payload, signature_valid, processed, process_result, received_at)
                VALUES (?, ?, ?, ?, 0, 0, 'Rejected: Invalid signature', NOW())
            ", [$eventType, $reference ?: null, $eventHash, $rawBody]);

            FinancialAuditLog::record(null, 'webhook', 'paystack_forged_webhook_rejected', 'paystack_webhook', $reference ?: null, null, null, ['event' => $eventType]);
            return ['http_code' => 401, 'success' => false, 'message' => 'Invalid webhook signature.'];
        }

        // Duplicate webhook idempotency check
        $existing = Database::fetchOne("SELECT * FROM paystack_webhook_events WHERE event_hash = ?", [$eventHash]);
        if ($existing && (int)$existing['processed'] === 1) {
            return ['http_code' => 200, 'success' => true, 'message' => 'Duplicate webhook already processed.'];
        }

        if (!$existing) {
            Database::query("
                INSERT INTO paystack_webhook_events (event_type, reference, event_hash, payload, signature_valid, processed, received_at)
                VALUES (?, ?, ?, ?, 1, 0, NOW())
            ", [$eventType, $reference ?: null, $eventHash, $rawBody]);
        }

        $resultMsg = 'Ignored unhandled event: ' . $eventType;
        if ($eventType === 'charge.success' && $reference !== '') {
            $res = $this->processVerifiedGatewayPayload($data, 'webhook');
            $resultMsg = $res['message'] ?? 'Processed';
        } elseif ($eventType === 'charge.failed' && $reference !== '') {
            $data['status'] = 'failed';
            $res = $this->processVerifiedGatewayPayload($data, 'webhook');
            $resultMsg = $res['message'] ?? 'Failed handled';
        }

        Database::query("
            UPDATE paystack_webhook_events
            SET processed = 1, process_result = ?, processed_at = NOW()
            WHERE event_hash = ?
        ", [$resultMsg, $eventHash]);

        return ['http_code' => 200, 'success' => true, 'message' => $resultMsg];
    }

    /**
     * Initiate official Paystack refund
     */
    public function refundTransaction(string $reference, int $amountPesewas, ?string $reason = null): array
    {
        if (!$this->isConfigured()) {
            throw new \RuntimeException('Paystack API credentials are not configured. Cannot process Paystack gateway refund.');
        }

        $payload = [
            'transaction'   => $reference,
            'amount'        => $amountPesewas,
            'merchant_note' => $reason ?? 'Approved school fee refund',
        ];
        $resp = $this->request('POST', '/refund', $payload);
        if (empty($resp['status'])) {
            throw new \RuntimeException('Paystack refund failed: ' . ($resp['message'] ?? 'Gateway rejected refund request.'));
        }

        return $resp;
    }

    /**
     * Low-level Paystack HTTP client using cURL
     */
    private function request(string $method, string $endpoint, ?array $payload = null): array
    {
        $url = rtrim($this->config['base_url'], '/') . $endpoint;
        $ch = curl_init($url);
        $headers = [
            'Authorization: Bearer ' . $this->config['secret_key'],
            'Content-Type: application/json',
            'Accept: application/json',
        ];

        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT        => 30,
            CURLOPT_CUSTOMREQUEST  => strtoupper($method),
            CURLOPT_HTTPHEADER     => $headers,
        ]);

        if ($payload !== null && strtoupper($method) !== 'GET') {
            curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($payload));
        }

        $raw = curl_exec($ch);
        $err = curl_error($ch);
        curl_close($ch);

        if ($raw === false) {
            throw new \RuntimeException('Paystack API connection error: ' . $err);
        }

        $decoded = json_decode($raw, true);
        if (!is_array($decoded)) {
            throw new \RuntimeException('Invalid response from Paystack API.');
        }

        return $decoded;
    }
}
