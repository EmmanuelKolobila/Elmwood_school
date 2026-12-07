<?php
/**
 * Refunds & Financial Adjustments Model
 * Never deletes original transactions; preserves complete audit trail
 * Paystack refunds are verified via gateway BEFORE updating financial records
 * Elmwood International School
 */

declare(strict_types=1);

namespace App\Models;

use App\Helpers\Auth;
use App\Helpers\Database;
use App\Helpers\Money;
use App\Services\PaystackService;

class RefundAdjustment
{
    public static function listRefunds(): array
    {
        return Database::fetchAll("
            SELECT fr.*,
                   pt.transaction_ref, pt.receipt_number, pt.payment_method,
                   s.student_id as student_code, s.first_name, s.last_name,
                   u.first_name as proc_first, u.last_name as proc_last
            FROM fee_refunds fr
            JOIN payment_transactions pt ON pt.id = fr.payment_transaction_id
            JOIN students s ON s.id = fr.student_id
            JOIN users u ON u.id = fr.processed_by
            ORDER BY fr.created_at DESC
        ");
    }

    public static function listAdjustments(): array
    {
        return Database::fetchAll("
            SELECT fa.*,
                   s.student_id as student_code, s.first_name, s.last_name,
                   fd.fee_name,
                   u.first_name as auth_first, u.last_name as auth_last
            FROM financial_adjustments fa
            JOIN students s ON s.id = fa.student_id
            LEFT JOIN student_fee_obligations sfo ON sfo.id = fa.student_fee_obligation_id
            LEFT JOIN fee_definitions fd ON fd.id = sfo.fee_definition_id
            JOIN users u ON u.id = fa.authorised_by
            ORDER BY fa.created_at DESC
        ");
    }

    /**
     * Process an approved refund without deleting the original payment transaction
     */
    public static function processRefund(array $data, int $adminUserId): int
    {
        $txId = (int)($data['payment_transaction_id'] ?? 0);
        $amount = Money::normalize($data['amount'] ?? '0');
        $method = $data['refund_method'] ?? 'Bank Transfer';
        $reason = trim((string)($data['reason'] ?? ''));

        if ($txId <= 0 || Money::compare($amount, '0.00') <= 0 || $reason === '') {
            throw new \InvalidArgumentException('Transaction, positive refund amount, and reason are all required.');
        }

        $tx = Database::fetchOne("SELECT * FROM payment_transactions WHERE id = ?", [$txId]);
        if (!$tx) {
            throw new \InvalidArgumentException('Payment transaction not found.');
        }
        if (!in_array($tx['payment_status'], ['Successful', 'Partially Refunded'], true)) {
            throw new \RuntimeException('Only confirmed successful or partially refunded transactions can be refunded.');
        }

        $refundable = Money::sub($tx['amount'], $tx['refunded_amount']);
        if (Money::compare($amount, $refundable) > 0) {
            throw new \InvalidArgumentException('Refund amount exceeds refundable balance (' . Money::format($refundable) . ').');
        }

        // If Paystack Refund, call gateway and verify response BEFORE altering local ledger
        $gatewayRefundRef = null;
        if ($method === 'Paystack Refund') {
            if ($tx['gateway_provider'] !== 'paystack') {
                throw new \InvalidArgumentException('Paystack Refund can only be used for Paystack Online Payment transactions.');
            }
            $paystack = new PaystackService();
            $resp = $paystack->refundTransaction($tx['transaction_ref'], Money::toMinorUnits($amount), $reason);
            $gatewayRefundRef = (string)($resp['data']['id'] ?? $resp['data']['transaction_reference'] ?? $tx['transaction_ref']);
        }

        $db = Database::getConnection();
        $startedTx = !$db->inTransaction();
        if ($startedTx) {
            $db->beginTransaction();
        }

        try {
            $txLocked = Database::fetchOne("SELECT * FROM payment_transactions WHERE id = ? FOR UPDATE", [$txId]);
            $newRefunded = Money::add($txLocked['refunded_amount'], $amount);
            $newTxStatus = Money::compare($newRefunded, $txLocked['amount']) >= 0 ? 'Refunded' : 'Partially Refunded';

            $refundRef = 'REF-' . date('Ymd') . '-' . strtoupper(bin2hex(random_bytes(3)));
            Database::query("
                INSERT INTO fee_refunds (
                    refund_ref, student_id, payment_transaction_id, student_fee_obligation_id,
                    academic_year_id, term_id, amount, refund_method, reason,
                    gateway_refund_ref, status, processed_by, processed_at, created_at
                ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'Completed', ?, NOW(), NOW())
            ", [
                $refundRef,
                (int)$txLocked['student_id'],
                $txId,
                $txLocked['student_fee_obligation_id'],
                (int)$txLocked['academic_year_id'],
                (int)$txLocked['term_id'],
                $amount,
                $method,
                $reason,
                $gatewayRefundRef,
                $adminUserId,
            ]);
            $refundId = (int)Database::lastInsertId();

            // Update original transaction (NEVER delete it!)
            Database::query("
                UPDATE payment_transactions
                SET refunded_amount = ?, payment_status = ?, updated_at = NOW()
                WHERE id = ?
            ", [$newRefunded, $newTxStatus, $txId]);

            // Reduce active allocation proportionally
            $activeAllocs = Database::fetchAll("
                SELECT * FROM payment_allocations
                WHERE payment_transaction_id = ? AND status = 'Active'
                ORDER BY id DESC FOR UPDATE
            ", [$txId]);

            $remToReduce = $amount;
            $touchedOblIds = [];
            foreach ($activeAllocs as $alloc) {
                if (Money::compare($remToReduce, '0.00') <= 0) {
                    break;
                }
                $allocAmt = Money::normalize($alloc['allocated_amount']);
                $touchedOblIds[] = (int)$alloc['student_fee_obligation_id'];
                if (Money::compare($remToReduce, $allocAmt) >= 0) {
                    Database::query("UPDATE payment_allocations SET status = 'Reversed', allocation_note = CONCAT(COALESCE(allocation_note,''), ' [Refunded: ', ?, ']') WHERE id = ?", [$refundRef, (int)$alloc['id']]);
                    $remToReduce = Money::sub($remToReduce, $allocAmt);
                } else {
                    $newAllocAmt = Money::sub($allocAmt, $remToReduce);
                    Database::query("UPDATE payment_allocations SET allocated_amount = ?, allocation_note = CONCAT(COALESCE(allocation_note,''), ' [Partial Refund: ', ?, ']') WHERE id = ?", [$newAllocAmt, $refundRef, (int)$alloc['id']]);
                    $remToReduce = '0.00';
                }
            }

            foreach (array_unique($touchedOblIds) as $oId) {
                FinanceAccount::recalculateObligation($oId);
            }
            FinanceAccount::recalculateStudentSummary((int)$txLocked['student_id'], (int)$txLocked['academic_year_id'], (int)$txLocked['term_id']);

            FinancialAuditLog::record(
                $adminUserId,
                Auth::primaryRole(),
                'refund_processed',
                'fee_refund',
                (string)$refundId,
                (int)$txLocked['student_id'],
                ['refunded_amount' => $txLocked['refunded_amount'], 'payment_status' => $txLocked['payment_status']],
                ['refund_ref' => $refundRef, 'amount' => $amount, 'new_refunded' => $newRefunded, 'payment_status' => $newTxStatus],
                $reason
            );

            if ($startedTx) {
                $db->commit();
            }
            return $refundId;
        } catch (\Throwable $e) {
            if ($startedTx && $db->inTransaction()) {
                $db->rollBack();
            }
            throw $e;
        }
    }

    /**
     * Record an authorised financial adjustment or payment reallocation
     */
    public static function processAdjustment(array $data, int $adminUserId): int
    {
        $studentId = (int)($data['student_id'] ?? 0);
        $obligationId = (int)($data['student_fee_obligation_id'] ?? 0);
        $type = $data['adjustment_type'] ?? '';
        $amount = Money::normalize($data['amount'] ?? '0');
        $reason = trim((string)($data['reason'] ?? ''));

        $allowedTypes = ['Credit Adjustment', 'Debit Correction', 'Allocation Transfer', 'Offline Correction'];
        if (!in_array($type, $allowedTypes, true) || $studentId <= 0 || $obligationId <= 0 || Money::compare($amount, '0.00') <= 0 || $reason === '') {
            throw new \InvalidArgumentException('Valid student, fee obligation, adjustment type, positive amount, and reason are required.');
        }

        $db = Database::getConnection();
        $startedTx = !$db->inTransaction();
        if ($startedTx) {
            $db->beginTransaction();
        }

        try {
            $obl = Database::fetchOne("SELECT * FROM student_fee_obligations WHERE id = ? AND student_id = ? FOR UPDATE", [$obligationId, $studentId]);
            if (!$obl) {
                throw new \InvalidArgumentException('Fee obligation not found for this student.');
            }

            $oldSnapshot = $obl;
            $targetOblId = !empty($data['target_obligation_id']) ? (int)$data['target_obligation_id'] : null;
            $txId = !empty($data['payment_transaction_id']) ? (int)$data['payment_transaction_id'] : null;

            if ($type === 'Credit Adjustment' || $type === 'Offline Correction') {
                $newAdj = Money::add($obl['adjustment_amount'], $amount);
                Database::query("UPDATE student_fee_obligations SET adjustment_amount = ?, updated_at = NOW() WHERE id = ?", [$newAdj, $obligationId]);
                FinanceAccount::recalculateObligation($obligationId);
            } elseif ($type === 'Debit Correction') {
                $newAssigned = Money::add($obl['assigned_amount'], $amount);
                Database::query("UPDATE student_fee_obligations SET assigned_amount = ?, updated_at = NOW() WHERE id = ?", [$newAssigned, $obligationId]);
                FinanceAccount::recalculateObligation($obligationId);
            } elseif ($type === 'Allocation Transfer') {
                if (!$txId || !$targetOblId || $targetOblId === $obligationId) {
                    throw new \InvalidArgumentException('Allocation Transfer requires a valid source transaction and a different destination fee obligation.');
                }
                $targetObl = Database::fetchOne("SELECT * FROM student_fee_obligations WHERE id = ? AND student_id = ? FOR UPDATE", [$targetOblId, $studentId]);
                if (!$targetObl) {
                    throw new \InvalidArgumentException('Destination fee obligation not found for this student.');
                }

                $sourceAlloc = Database::fetchOne("
                    SELECT * FROM payment_allocations
                    WHERE payment_transaction_id = ? AND student_fee_obligation_id = ? AND status = 'Active'
                    FOR UPDATE
                ", [$txId, $obligationId]);

                if (!$sourceAlloc || Money::compare($sourceAlloc['allocated_amount'], $amount) < 0) {
                    throw new \RuntimeException('Insufficient active allocated amount on source fee to transfer.');
                }

                $remSource = Money::sub($sourceAlloc['allocated_amount'], $amount);
                if (Money::compare($remSource, '0.00') <= 0) {
                    Database::query("UPDATE payment_allocations SET status = 'Reallocated', allocation_note = CONCAT(COALESCE(allocation_note,''), ' [Reallocated]') WHERE id = ?", [(int)$sourceAlloc['id']]);
                } else {
                    Database::query("UPDATE payment_allocations SET allocated_amount = ? WHERE id = ?", [$remSource, (int)$sourceAlloc['id']]);
                }

                Database::query("
                    INSERT INTO payment_allocations (
                        payment_transaction_id, student_fee_obligation_id, student_id,
                        allocated_amount, status, allocated_by, allocation_note, created_at
                    ) VALUES (?, ?, ?, ?, 'Active', ?, ?, NOW())
                ", [$txId, $targetOblId, $studentId, $amount, $adminUserId, 'Reallocated: ' . $reason]);

                FinanceAccount::recalculateObligation($obligationId);
                FinanceAccount::recalculateObligation($targetOblId);
            }

            $newSnapshot = Database::fetchOne("SELECT * FROM student_fee_obligations WHERE id = ?", [$obligationId]);
            FinanceAccount::recalculateStudentSummary($studentId, (int)$obl['academic_year_id'], (int)$obl['term_id']);

            $adjRef = 'ADJ-' . date('Ymd') . '-' . strtoupper(bin2hex(random_bytes(3)));
            Database::query("
                INSERT INTO financial_adjustments (
                    adjustment_ref, student_id, student_fee_obligation_id, payment_transaction_id, target_obligation_id,
                    academic_year_id, term_id, adjustment_type, amount, reason, old_snapshot, new_snapshot, authorised_by, created_at
                ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, NOW())
            ", [
                $adjRef,
                $studentId,
                $obligationId,
                $txId,
                $targetOblId,
                (int)$obl['academic_year_id'],
                (int)$obl['term_id'],
                $type,
                $amount,
                $reason,
                json_encode($oldSnapshot),
                json_encode($newSnapshot),
                $adminUserId,
            ]);
            $adjId = (int)Database::lastInsertId();

            FinancialAuditLog::record(
                $adminUserId,
                Auth::primaryRole(),
                'financial_adjustment_recorded',
                'financial_adjustment',
                (string)$adjId,
                $studentId,
                $oldSnapshot,
                ['adjustment_ref' => $adjRef, 'type' => $type, 'amount' => $amount],
                $reason
            );

            if ($startedTx) {
                $db->commit();
            }
            return $adjId;
        } catch (\Throwable $e) {
            if ($startedTx && $db->inTransaction()) {
                $db->rollBack();
            }
            throw $e;
        }
    }
}
