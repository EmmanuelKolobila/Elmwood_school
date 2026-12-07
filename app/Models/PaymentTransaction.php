<?php
/**
 * Payment Transaction Model
 * Authoritative financial transaction ledger with unique references, allocations, and receipt generation
 * Elmwood International School
 */

declare(strict_types=1);

namespace App\Models;

use App\Helpers\Auth;
use App\Helpers\Database;
use App\Helpers\Money;

class PaymentTransaction
{
    public static function generateTransactionRef(string $prefix = 'EIS-TX'): string
    {
        do {
            $ref = sprintf('%s-%s-%s', $prefix, date('YmdHis'), strtoupper(bin2hex(random_bytes(3))));
            $exists = (int)Database::fetchColumn("SELECT COUNT(*) FROM payment_transactions WHERE transaction_ref = ?", [$ref]);
            if ($exists === 0) {
                return $ref;
            }
        } while (true);
    }

    public static function generateReceiptNumber(): string
    {
        $year = date('Y');
        $prefix = "EIS-REC-{$year}-";
        $last = Database::fetchColumn(
            "SELECT receipt_number FROM payment_transactions WHERE receipt_number LIKE ? ORDER BY id DESC LIMIT 1",
            [$prefix . '%']
        );
        $next = 1;
        if ($last && preg_match('/EIS-REC-\d{4}-(\d+)/', (string)$last, $m)) {
            $next = (int)$m[1] + 1;
        }
        do {
            $candidate = sprintf('%s%04d', $prefix, $next);
            $exists = (int)Database::fetchColumn("SELECT COUNT(*) FROM payment_transactions WHERE receipt_number = ?", [$candidate]);
            if ($exists === 0) {
                return $candidate;
            }
            $next++;
        } while (true);
    }

    /**
     * Record a verified payment (Admin manual entry or Approved offline submission)
     * Allocates payment strictly to the selected fee obligation inside an atomic transaction
     */
    public static function recordVerifiedPayment(array $data, int $verifiedByUserId): int
    {
        $obligationId = (int)($data['student_fee_obligation_id'] ?? 0);
        if ($obligationId <= 0) {
            throw new \InvalidArgumentException('A valid fee obligation must be selected.');
        }

        $amount = Money::normalize($data['amount'] ?? '0');
        if (Money::compare($amount, '0.00') <= 0) {
            throw new \InvalidArgumentException('Payment amount must be greater than zero.');
        }

        $method = $data['payment_method'] ?? 'Bank Transfer';
        $allowedMethods = ['Paystack Online Payment', 'Bank Transfer', 'Cash', 'Other Approved Offline Payment'];
        if (!in_array($method, $allowedMethods, true)) {
            throw new \InvalidArgumentException('Unsupported payment method.');
        }

        $txRef = !empty($data['transaction_ref']) ? trim((string)$data['transaction_ref']) : self::generateTransactionRef();

        $db = Database::getConnection();
        $startedTx = !$db->inTransaction();
        if ($startedTx) {
            $db->beginTransaction();
        }

        try {
            // Prevent duplicate transaction reference
            $dup = (int)Database::fetchColumn("SELECT COUNT(*) FROM payment_transactions WHERE transaction_ref = ?", [$txRef]);
            if ($dup > 0) {
                throw new \RuntimeException("Duplicate transaction reference '{$txRef}' rejected.");
            }

            // Lock obligation row
            $obl = Database::fetchOne("
                SELECT sfo.*, fd.fee_name, fd.fee_category, fd.fee_scope, fd.allow_partial_payment
                FROM student_fee_obligations sfo
                JOIN fee_definitions fd ON fd.id = sfo.fee_definition_id
                WHERE sfo.id = ? FOR UPDATE
            ", [$obligationId]);

            if (!$obl) {
                throw new \InvalidArgumentException('Student fee obligation not found.');
            }

            if (Money::compare($obl['balance'], '0.00') <= 0) {
                throw new \RuntimeException('This fee obligation is already fully paid.');
            }

            if (Money::compare($amount, $obl['balance']) > 0) {
                throw new \InvalidArgumentException(
                    'Payment amount (' . Money::format($amount) . ') cannot exceed the remaining fee balance (' . Money::format($obl['balance']) . ').'
                );
            }

            if ((int)$obl['allow_partial_payment'] === 0 && Money::compare($amount, $obl['balance']) < 0) {
                throw new \InvalidArgumentException('Partial payments are not permitted for this fee. Full remaining balance (' . Money::format($obl['balance']) . ') is required.');
            }

            $receiptNumber = self::generateReceiptNumber();
            $studentId = (int)$obl['student_id'];
            $parentId = !empty($data['parent_id'])
                ? (int)$data['parent_id']
                : (int)(Database::fetchColumn("SELECT parent_id FROM student_parents WHERE student_id = ? ORDER BY is_primary DESC LIMIT 1", [$studentId]) ?: 0);

            $paymentDate = $data['payment_date'] ?? date('Y-m-d');

            Database::query("
                INSERT INTO payment_transactions (
                    transaction_ref, receipt_number, student_id, parent_id, initiated_by_user_id,
                    academic_year_id, term_id, fee_definition_id, student_fee_obligation_id, instalment_id,
                    amount, currency, payment_method, payment_channel, payment_date,
                    payment_status, verification_status, gateway_provider, gateway_reference,
                    verified_by, verified_at, paid_at, notes, created_at
                ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'GHS', ?, ?, ?, 'Successful', 'Verified', ?, ?, ?, NOW(), NOW(), ?, NOW())
            ", [
                $txRef,
                $receiptNumber,
                $studentId,
                $parentId > 0 ? $parentId : null,
                $data['initiated_by_user_id'] ?? $verifiedByUserId,
                (int)$obl['academic_year_id'],
                (int)$obl['term_id'],
                (int)$obl['fee_definition_id'],
                $obligationId,
                !empty($data['instalment_id']) ? (int)$data['instalment_id'] : null,
                $amount,
                $method,
                $data['payment_channel'] ?? $method,
                $paymentDate,
                $data['gateway_provider'] ?? 'manual',
                $data['gateway_reference'] ?? $txRef,
                $verifiedByUserId,
                $data['notes'] ?? null,
            ]);

            $txId = (int)Database::lastInsertId();

            // Create allocation
            Database::query("
                INSERT INTO payment_allocations (
                    payment_transaction_id, student_fee_obligation_id, student_id,
                    allocated_amount, status, allocated_by, allocation_note, created_at
                ) VALUES (?, ?, ?, ?, 'Active', ?, ?, NOW())
            ", [
                $txId,
                $obligationId,
                $studentId,
                $amount,
                $verifiedByUserId,
                $data['allocation_note'] ?? ('Allocated to ' . $obl['fee_name']),
            ]);

            // Finalise fee definition so historical amounts cannot be silently edited
            Database::query("UPDATE fee_definitions SET is_financially_finalised = 1 WHERE id = ?", [(int)$obl['fee_definition_id']]);

            // Recalculate obligation & student summary
            FinanceAccount::recalculateObligation($obligationId);
            FinanceAccount::recalculateStudentSummary($studentId, (int)$obl['academic_year_id'], (int)$obl['term_id']);

            // Record confirmed income (strictly separated from student balances)
            $incomeRef = 'INC-' . $receiptNumber;
            Database::query("
                INSERT INTO school_income_records (
                    income_ref, title, category, source_type, amount, income_date,
                    payment_method, reference_number, related_transaction_id, notes, recorded_by, created_at
                ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, NOW())
            ", [
                $incomeRef,
                'Fee Payment - ' . $obl['fee_name'],
                $obl['fee_category'],
                $obl['fee_scope'] === 'Additional' ? 'Additional Fee Collection' : 'Fee Collection',
                $amount,
                $paymentDate,
                $method,
                $txRef,
                $txId,
                $data['notes'] ?? null,
                $verifiedByUserId,
            ]);

            // Record reconciliation row
            $reconChannel = $method === 'Cash' ? 'Cash Desk' : 'Bank Transfer';
            $reconStatus = $method === 'Cash' ? 'Matched' : 'Pending';
            Database::query("
                INSERT INTO payment_reconciliations (
                    payment_transaction_id, external_reference, external_amount, external_date,
                    source_channel, reconciliation_status, reconciled_by, reconciled_at, created_at
                ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, NOW())
            ", [
                $txId,
                $data['gateway_reference'] ?? $txRef,
                $amount,
                $paymentDate,
                $reconChannel,
                $reconStatus,
                $reconStatus === 'Matched' ? $verifiedByUserId : null,
                $reconStatus === 'Matched' ? date('Y-m-d H:i:s') : null,
            ]);

            // Notify parent of confirmed payment
            FinanceNotice::sendForStudents([
                'notice_category'   => 'Payment Confirmation',
                'title'             => 'Payment Confirmed: ' . $receiptNumber,
                'message'           => sprintf(
                    'A payment of %s for %s via %s has been verified and credited. Official Receipt: %s.',
                    Money::format($amount),
                    $obl['fee_name'],
                    $method,
                    $receiptNumber
                ),
                'fee_definition_id' => (int)$obl['fee_definition_id'],
                'fee_name'          => $obl['fee_name'],
                'amount'            => $amount,
                'academic_year_id'  => (int)$obl['academic_year_id'],
                'term_id'           => (int)$obl['term_id'],
                'target_type'       => 'Individual',
            ], [$studentId], $verifiedByUserId);

            FinancialAuditLog::record(
                $verifiedByUserId,
                Auth::primaryRole(),
                'payment_recorded_verified',
                'payment_transaction',
                (string)$txId,
                $studentId,
                null,
                [
                    'transaction_ref' => $txRef,
                    'receipt_number'  => $receiptNumber,
                    'amount'          => $amount,
                    'method'          => $method,
                    'obligation_id'   => $obligationId,
                ]
            );

            if ($startedTx) {
                $db->commit();
            }
            return $txId;
        } catch (\Throwable $e) {
            if ($startedTx && $db->inTransaction()) {
                $db->rollBack();
            }
            throw $e;
        }
    }

    public static function listTransactions(array $filters = [], int $page = 1, int $perPage = 25): array
    {
        $where = ['1=1'];
        $params = [];

        if (!empty($filters['search'])) {
            $q = '%' . trim($filters['search']) . '%';
            $where[] = "(pt.transaction_ref LIKE ? OR pt.receipt_number LIKE ? OR pt.gateway_reference LIKE ? OR s.student_id LIKE ? OR s.first_name LIKE ? OR s.last_name LIKE ? OR CONCAT(s.first_name, ' ', s.last_name) LIKE ?)";
            array_push($params, $q, $q, $q, $q, $q, $q, $q);
        }
        if (!empty($filters['student_id'])) {
            $where[] = 'pt.student_id = ?';
            $params[] = (int)$filters['student_id'];
        }
        if (!empty($filters['fee_definition_id'])) {
            $where[] = 'pt.fee_definition_id = ?';
            $params[] = (int)$filters['fee_definition_id'];
        }
        if (!empty($filters['payment_method'])) {
            $where[] = 'pt.payment_method = ?';
            $params[] = $filters['payment_method'];
        }
        if (!empty($filters['payment_status'])) {
            $where[] = 'pt.payment_status = ?';
            $params[] = $filters['payment_status'];
        }
        if (!empty($filters['academic_year_id'])) {
            $where[] = 'pt.academic_year_id = ?';
            $params[] = (int)$filters['academic_year_id'];
        }
        if (!empty($filters['term_id'])) {
            $where[] = 'pt.term_id = ?';
            $params[] = (int)$filters['term_id'];
        }
        if (!empty($filters['date_from'])) {
            $where[] = 'pt.payment_date >= ?';
            $params[] = $filters['date_from'];
        }
        if (!empty($filters['date_to'])) {
            $where[] = 'pt.payment_date <= ?';
            $params[] = $filters['date_to'];
        }

        $whereSql = implode(' AND ', $where);
        $total = (int)Database::fetchColumn("
            SELECT COUNT(*)
            FROM payment_transactions pt
            JOIN students s ON s.id = pt.student_id
            WHERE {$whereSql}
        ", $params);

        $offset = max(0, ($page - 1) * $perPage);
        $rows = Database::fetchAll("
            SELECT pt.*,
                   s.student_id as student_code, s.first_name as student_first, s.last_name as student_last,
                   c.name as class_name, c.nickname as class_nickname,
                   fd.fee_name, fd.fee_code, fd.fee_scope,
                   y.name as year_name, t.name as term_name,
                   pu.first_name as parent_first, pu.last_name as parent_last,
                   vu.first_name as verifier_first, vu.last_name as verifier_last,
                   ops.id as offline_submission_id, ops.receipt_file_path
            FROM payment_transactions pt
            JOIN students s ON s.id = pt.student_id
            JOIN classes c ON c.id = s.current_class_id
            LEFT JOIN fee_definitions fd ON fd.id = pt.fee_definition_id
            JOIN academic_years y ON y.id = pt.academic_year_id
            JOIN academic_terms t ON t.id = pt.term_id
            LEFT JOIN parents p ON p.id = pt.parent_id
            LEFT JOIN users pu ON pu.id = p.user_id
            LEFT JOIN users vu ON vu.id = pt.verified_by
            LEFT JOIN offline_payment_submissions ops ON ops.approved_transaction_id = pt.id
            WHERE {$whereSql}
            ORDER BY pt.created_at DESC, pt.id DESC
            LIMIT {$perPage} OFFSET {$offset}
        ", $params);

        return [
            'rows'        => $rows,
            'total'       => $total,
            'page'        => $page,
            'per_page'    => $perPage,
            'total_pages' => max(1, (int)ceil($total / $perPage)),
        ];
    }

    public static function findDetailed(int $id): ?array
    {
        return Database::fetchOne("
            SELECT pt.*,
                   s.student_id as student_code, s.first_name, s.last_name,
                   c.name as class_name, c.nickname as class_nickname,
                   d.name as department_name,
                   fd.fee_name, fd.fee_code, fd.fee_category, fd.fee_scope,
                   y.name as year_name, t.name as term_name,
                   sfo.assigned_amount, sfo.paid_amount as obligation_paid_amount, sfo.balance as obligation_balance,
                   pu.first_name as parent_first, pu.last_name as parent_last, pu.email as parent_email,
                   vu.first_name as verifier_first, vu.last_name as verifier_last
            FROM payment_transactions pt
            JOIN students s ON s.id = pt.student_id
            JOIN classes c ON c.id = s.current_class_id
            JOIN departments d ON d.id = s.department_id
            LEFT JOIN fee_definitions fd ON fd.id = pt.fee_definition_id
            JOIN academic_years y ON y.id = pt.academic_year_id
            JOIN academic_terms t ON t.id = pt.term_id
            LEFT JOIN student_fee_obligations sfo ON sfo.id = pt.student_fee_obligation_id
            LEFT JOIN parents p ON p.id = pt.parent_id
            LEFT JOIN users pu ON pu.id = p.user_id
            LEFT JOIN users vu ON vu.id = pt.verified_by
            WHERE pt.id = ?
        ", [$id]);
    }

    public static function findByReference(string $ref): ?array
    {
        $id = Database::fetchColumn("SELECT id FROM payment_transactions WHERE transaction_ref = ? LIMIT 1", [$ref]);
        return $id ? self::findDetailed((int)$id) : null;
    }

    public static function forParent(int $parentId, array $filters = []): array
    {
        $where = ['s.id IN (SELECT student_id FROM student_parents WHERE parent_id = ?)'];
        $params = [$parentId];

        if (!empty($filters['student_id'])) {
            $where[] = 'pt.student_id = ?';
            $params[] = (int)$filters['student_id'];
        }
        if (!empty($filters['payment_status'])) {
            $where[] = 'pt.payment_status = ?';
            $params[] = $filters['payment_status'];
        }
        if (!empty($filters['date_from'])) {
            $where[] = 'pt.payment_date >= ?';
            $params[] = $filters['date_from'];
        }
        if (!empty($filters['date_to'])) {
            $where[] = 'pt.payment_date <= ?';
            $params[] = $filters['date_to'];
        }
        if (!empty($filters['search'])) {
            $q = '%' . trim($filters['search']) . '%';
            $where[] = '(pt.transaction_ref LIKE ? OR pt.receipt_number LIKE ? OR fd.fee_name LIKE ?)';
            array_push($params, $q, $q, $q);
        }

        return Database::fetchAll("
            SELECT pt.*,
                   s.student_id as student_code, s.first_name as student_first, s.last_name as student_last,
                   fd.fee_name, fd.fee_code
            FROM payment_transactions pt
            JOIN students s ON s.id = pt.student_id
            LEFT JOIN fee_definitions fd ON fd.id = pt.fee_definition_id
            WHERE " . implode(' AND ', $where) . "
            ORDER BY pt.created_at DESC, pt.id DESC
        ", $params);
    }
}
