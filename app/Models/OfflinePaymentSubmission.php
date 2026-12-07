<?php
/**
 * Offline Payment Submission Model
 * Handles parent-submitted receipts for bank transfers & offline payments.
 * CRITICAL RULE: Uploading a receipt NEVER counts as a confirmed payment until approved by an admin.
 * Elmwood International School
 */

declare(strict_types=1);

namespace App\Models;

use App\Helpers\Auth;
use App\Helpers\Database;
use App\Helpers\Money;

class OfflinePaymentSubmission
{
    public const MAX_FILE_BYTES = 5242880; // 5 MB
    public const ALLOWED_MIMES = [
        'application/pdf' => 'pdf',
        'image/jpeg'      => 'jpg',
        'image/png'       => 'png',
    ];

    public static function generateRef(): string
    {
        do {
            $ref = 'EIS-SUB-' . date('Ymd') . '-' . strtoupper(bin2hex(random_bytes(3)));
            $exists = (int)Database::fetchColumn("SELECT COUNT(*) FROM offline_payment_submissions WHERE submission_ref = ?", [$ref]);
            if ($exists === 0) {
                return $ref;
            }
        } while (true);
    }

    /**
     * Save uploaded receipt securely inside storage/private_uploads/receipts/
     */
    public static function storePrivateReceipt(array $file): array
    {
        if (empty($file) || ($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) {
            throw new \InvalidArgumentException('Please attach a valid payment receipt file (PDF, JPG, JPEG, or PNG).');
        }

        if (($file['size'] ?? 0) <= 0 || $file['size'] > self::MAX_FILE_BYTES) {
            throw new \InvalidArgumentException('Receipt file size must be between 1 byte and 5 MB.');
        }

        $tmpPath = $file['tmp_name'] ?? '';
        if (!is_uploaded_file($tmpPath) && !is_file($tmpPath)) {
            throw new \InvalidArgumentException('Invalid uploaded receipt file.');
        }

        $finfo = new \finfo(FILEINFO_MIME_TYPE);
        $mime = $finfo->file($tmpPath);
        if (!isset(self::ALLOWED_MIMES[$mime])) {
            throw new \InvalidArgumentException('Invalid receipt file format. Only PDF, JPG, JPEG, and PNG files are allowed.');
        }

        $ext = self::ALLOWED_MIMES[$mime];
        $subDir = 'receipts/' . date('Y/m');
        $storageBase = dirname(__DIR__, 2) . '/storage/private_uploads/' . $subDir;
        if (!is_dir($storageBase)) {
            mkdir($storageBase, 0750, true);
        }

        $safeName = 'rcpt_' . date('YmdHis') . '_' . bin2hex(random_bytes(8)) . '.' . $ext;
        $destFull = $storageBase . '/' . $safeName;
        $relPath = $subDir . '/' . $safeName;

        $moved = is_uploaded_file($tmpPath) ? move_uploaded_file($tmpPath, $destFull) : copy($tmpPath, $destFull);
        if (!$moved) {
            throw new \RuntimeException('Failed to store uploaded receipt securely.');
        }

        return [
            'path'          => $relPath,
            'original_name' => basename((string)($file['name'] ?? $safeName)),
            'mime_type'     => $mime,
            'file_size'     => (int)$file['size'],
        ];
    }

    /**
     * Parent submits offline payment proof (Pending Verification — does NOT credit balance!)
     */
    public static function submit(array $data, array $fileInfo, int $parentId, int $userId): int
    {
        $studentId = (int)($data['student_id'] ?? 0);
        $obligationId = (int)($data['student_fee_obligation_id'] ?? 0);
        $amount = Money::normalize($data['amount_submitted'] ?? '0');
        $txRef = trim((string)($data['transaction_reference'] ?? ''));
        $method = $data['payment_method'] ?? 'Bank Transfer';

        if (!in_array($method, ['Bank Transfer', 'Cash', 'Other Approved Offline Payment'], true)) {
            throw new \InvalidArgumentException('Invalid offline payment method.');
        }
        if ($txRef === '') {
            throw new \InvalidArgumentException('Transaction reference / bank slip number is required.');
        }
        if (Money::compare($amount, '0.00') <= 0) {
            throw new \InvalidArgumentException('Amount submitted must be greater than zero.');
        }

        // Security check: parent must own student
        $owns = (int)Database::fetchColumn(
            "SELECT COUNT(*) FROM student_parents WHERE parent_id = ? AND student_id = ?",
            [$parentId, $studentId]
        );
        if ($owns === 0) {
            throw new \RuntimeException('Unauthorized: You may only submit payments for your own linked children.');
        }

        $obl = Database::fetchOne("
            SELECT sfo.*, fd.fee_name, fd.allow_partial_payment
            FROM student_fee_obligations sfo
            JOIN fee_definitions fd ON fd.id = sfo.fee_definition_id
            WHERE sfo.id = ? AND sfo.student_id = ? AND sfo.is_active = 1
        ", [$obligationId, $studentId]);

        if (!$obl) {
            throw new \InvalidArgumentException('Selected fee does not belong to this student.');
        }
        if (Money::compare($obl['balance'], '0.00') <= 0) {
            throw new \RuntimeException('This fee is already fully paid.');
        }
        if (Money::compare($amount, $obl['balance']) > 0) {
            throw new \InvalidArgumentException('Submitted amount cannot exceed the remaining balance of ' . Money::format($obl['balance']) . '.');
        }

        // Prevent duplicate pending/approved submission with same reference for same obligation
        $dupSub = (int)Database::fetchColumn("
            SELECT COUNT(*) FROM offline_payment_submissions
            WHERE transaction_reference = ? AND status IN ('Pending Verification', 'Approved')
        ", [$txRef]);
        $dupTx = (int)Database::fetchColumn("
            SELECT COUNT(*) FROM payment_transactions
            WHERE (transaction_ref = ? OR gateway_reference = ?) AND payment_status = 'Successful'
        ", [$txRef, $txRef]);

        if ($dupSub > 0 || $dupTx > 0) {
            throw new \RuntimeException("A payment submission or verified transaction with reference '{$txRef}' already exists.");
        }

        $stored = self::storePrivateReceipt($fileInfo);
        $subRef = self::generateRef();

        Database::query("
            INSERT INTO offline_payment_submissions (
                submission_ref, parent_id, submitted_by_user_id, student_id, student_fee_obligation_id,
                academic_year_id, term_id, amount_submitted, payment_method, payment_date,
                transaction_reference, bank_or_payment_details, remarks,
                receipt_file_path, receipt_original_name, receipt_mime_type, receipt_file_size,
                status, created_at
            ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'Pending Verification', NOW())
        ", [
            $subRef,
            $parentId,
            $userId,
            $studentId,
            $obligationId,
            (int)$obl['academic_year_id'],
            (int)$obl['term_id'],
            $amount,
            $method,
            $data['payment_date'] ?? date('Y-m-d'),
            $txRef,
            trim((string)($data['bank_or_payment_details'] ?? '')),
            trim((string)($data['remarks'] ?? '')),
            $stored['path'],
            $stored['original_name'],
            $stored['mime_type'],
            $stored['file_size'],
        ]);

        $subId = (int)Database::lastInsertId();

        $student = Student::find($studentId);
        Notification::sendToRoles(
            ['super_admin', 'head_teacher'],
            'Offline Payment Pending Verification',
            sprintf(
                'Parent submitted %s (%s) for %s %s (%s). Ref: %s.',
                Money::format($amount),
                $method,
                $student['first_name'] ?? '',
                $student['last_name'] ?? '',
                $obl['fee_name'],
                $txRef
            ),
            'warning',
            'fa-clock',
            '/admin/finance/verification'
        );

        FinancialAuditLog::record(
            $userId,
            'parent',
            'offline_payment_submitted',
            'offline_payment_submission',
            (string)$subId,
            $studentId,
            null,
            [
                'submission_ref'        => $subRef,
                'amount_submitted'      => $amount,
                'transaction_reference' => $txRef,
                'status'                => 'Pending Verification',
            ]
        );

        return $subId;
    }

    /**
     * Approve offline payment submission inside atomic transaction with FOR UPDATE lock
     * Prevents double-approval!
     */
    public static function approve(int $submissionId, int $adminUserId, ?string $adminNotes = null): int
    {
        $db = Database::getConnection();
        $startedTx = !$db->inTransaction();
        if ($startedTx) {
            $db->beginTransaction();
        }

        try {
            $sub = Database::fetchOne("SELECT * FROM offline_payment_submissions WHERE id = ? FOR UPDATE", [$submissionId]);
            if (!$sub) {
                throw new \InvalidArgumentException('Payment submission not found.');
            }
            if ($sub['status'] === 'Approved') {
                throw new \RuntimeException('This offline payment submission has already been approved and cannot be approved twice.');
            }
            if ($sub['status'] === 'Rejected') {
                throw new \RuntimeException('Rejected submissions cannot be approved.');
            }

            $txRef = 'OFF-' . $sub['submission_ref'];
            $txId = PaymentTransaction::recordVerifiedPayment([
                'transaction_ref'           => $txRef,
                'student_fee_obligation_id' => (int)$sub['student_fee_obligation_id'],
                'parent_id'                 => (int)$sub['parent_id'],
                'initiated_by_user_id'      => (int)$sub['submitted_by_user_id'],
                'amount'                    => $sub['amount_submitted'],
                'payment_method'            => $sub['payment_method'],
                'payment_channel'           => $sub['bank_or_payment_details'] ?: $sub['payment_method'],
                'payment_date'              => $sub['payment_date'],
                'gateway_provider'          => 'offline',
                'gateway_reference'         => $sub['transaction_reference'],
                'notes'                     => trim(($sub['remarks'] ? $sub['remarks'] . ' | ' : '') . ($adminNotes ?? 'Verified offline submission ' . $sub['submission_ref'])),
            ], $adminUserId);

            Database::query("
                UPDATE offline_payment_submissions
                SET status = 'Approved', admin_notes = ?, reviewed_by = ?, reviewed_at = NOW(),
                    approved_transaction_id = ?, updated_at = NOW()
                WHERE id = ?
            ", [$adminNotes, $adminUserId, $txId, $submissionId]);

            FinancialAuditLog::record(
                $adminUserId,
                Auth::primaryRole(),
                'offline_payment_approved',
                'offline_payment_submission',
                (string)$submissionId,
                (int)$sub['student_id'],
                ['status' => $sub['status']],
                ['status' => 'Approved', 'transaction_id' => $txId]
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

    /**
     * Reject offline payment submission (requires rejection reason, preserves original submission)
     */
    public static function reject(int $submissionId, int $adminUserId, string $reason): void
    {
        $reason = trim($reason);
        if ($reason === '') {
            throw new \InvalidArgumentException('A rejection reason is required.');
        }

        $db = Database::getConnection();
        $startedTx = !$db->inTransaction();
        if ($startedTx) {
            $db->beginTransaction();
        }

        try {
            $sub = Database::fetchOne("
                SELECT ops.*, fd.fee_name, fd.id as fee_def_id
                FROM offline_payment_submissions ops
                JOIN student_fee_obligations sfo ON sfo.id = ops.student_fee_obligation_id
                JOIN fee_definitions fd ON fd.id = sfo.fee_definition_id
                WHERE ops.id = ? FOR UPDATE
            ", [$submissionId]);

            if (!$sub) {
                throw new \InvalidArgumentException('Payment submission not found.');
            }
            if ($sub['status'] === 'Approved') {
                throw new \RuntimeException('Approved submissions cannot be rejected; use Refunds & Adjustments instead.');
            }
            if ($sub['status'] === 'Rejected') {
                throw new \RuntimeException('This submission has already been rejected.');
            }

            Database::query("
                UPDATE offline_payment_submissions
                SET status = 'Rejected', rejection_reason = ?, reviewed_by = ?, reviewed_at = NOW(), updated_at = NOW()
                WHERE id = ?
            ", [$reason, $adminUserId, $submissionId]);

            FinanceNotice::sendForStudents([
                'notice_category'   => 'Payment Rejection',
                'title'             => 'Payment Proof Rejected: ' . $sub['submission_ref'],
                'message'           => sprintf(
                    'Your offline payment submission (%s) of %s for %s was rejected. Reason: %s',
                    $sub['submission_ref'],
                    Money::format($sub['amount_submitted']),
                    $sub['fee_name'],
                    $reason
                ),
                'fee_definition_id' => (int)$sub['fee_def_id'],
                'fee_name'          => $sub['fee_name'],
                'amount'            => $sub['amount_submitted'],
                'academic_year_id'  => (int)$sub['academic_year_id'],
                'term_id'           => (int)$sub['term_id'],
                'target_type'       => 'Individual',
            ], [(int)$sub['student_id']], $adminUserId);

            FinancialAuditLog::record(
                $adminUserId,
                Auth::primaryRole(),
                'offline_payment_rejected',
                'offline_payment_submission',
                (string)$submissionId,
                (int)$sub['student_id'],
                ['status' => $sub['status']],
                ['status' => 'Rejected'],
                $reason
            );

            if ($startedTx) {
                $db->commit();
            }
        } catch (\Throwable $e) {
            if ($startedTx && $db->inTransaction()) {
                $db->rollBack();
            }
            throw $e;
        }
    }

    public static function requestMoreInfo(int $submissionId, int $adminUserId, string $message): void
    {
        $message = trim($message);
        if ($message === '') {
            throw new \InvalidArgumentException('Please provide instructions on what additional information is needed.');
        }

        $sub = self::find($submissionId);
        if (!$sub) {
            throw new \InvalidArgumentException('Submission not found.');
        }
        if (in_array($sub['status'], ['Approved', 'Rejected'], true)) {
            throw new \RuntimeException('Cannot request more info on a finalized submission.');
        }

        Database::query("
            UPDATE offline_payment_submissions
            SET status = 'More Information Requested', admin_notes = ?, reviewed_by = ?, reviewed_at = NOW(), updated_at = NOW()
            WHERE id = ?
        ", [$message, $adminUserId, $submissionId]);

        FinanceNotice::sendForStudents([
            'notice_category'  => 'Payment Reminder',
            'title'            => 'Additional Information Needed: ' . $sub['submission_ref'],
            'message'          => $message,
            'fee_name'         => $sub['fee_name'],
            'amount'           => $sub['amount_submitted'],
            'academic_year_id' => (int)$sub['academic_year_id'],
            'term_id'          => (int)$sub['term_id'],
            'target_type'      => 'Individual',
        ], [(int)$sub['student_id']], $adminUserId);

        FinancialAuditLog::record(
            $adminUserId,
            Auth::primaryRole(),
            'offline_payment_info_requested',
            'offline_payment_submission',
            (string)$submissionId,
            (int)$sub['student_id'],
            null,
            ['message' => $message]
        );
    }

    public static function find(int $id): ?array
    {
        return Database::fetchOne("
            SELECT ops.*,
                   s.student_id as student_code, s.first_name as student_first, s.last_name as student_last,
                   c.name as class_name, c.nickname as class_nickname,
                   fd.fee_name, fd.fee_code,
                   pu.first_name as parent_first, pu.last_name as parent_last, pu.email as parent_email,
                   ru.first_name as reviewer_first, ru.last_name as reviewer_last
            FROM offline_payment_submissions ops
            JOIN students s ON s.id = ops.student_id
            JOIN classes c ON c.id = s.current_class_id
            JOIN student_fee_obligations sfo ON sfo.id = ops.student_fee_obligation_id
            JOIN fee_definitions fd ON fd.id = sfo.fee_definition_id
            JOIN parents p ON p.id = ops.parent_id
            JOIN users pu ON pu.id = p.user_id
            LEFT JOIN users ru ON ru.id = ops.reviewed_by
            WHERE ops.id = ?
        ", [$id]);
    }

    public static function listAll(?string $statusFilter = null): array
    {
        $where = ['1=1'];
        $params = [];
        if ($statusFilter && $statusFilter !== 'All') {
            $where[] = 'ops.status = ?';
            $params[] = $statusFilter;
        }
        return Database::fetchAll("
            SELECT ops.*,
                   s.student_id as student_code, s.first_name as student_first, s.last_name as student_last,
                   c.name as class_name, c.nickname as class_nickname,
                   fd.fee_name, fd.fee_code,
                   pu.first_name as parent_first, pu.last_name as parent_last,
                   ru.first_name as reviewer_first, ru.last_name as reviewer_last
            FROM offline_payment_submissions ops
            JOIN students s ON s.id = ops.student_id
            JOIN classes c ON c.id = s.current_class_id
            JOIN student_fee_obligations sfo ON sfo.id = ops.student_fee_obligation_id
            JOIN fee_definitions fd ON fd.id = sfo.fee_definition_id
            JOIN parents p ON p.id = ops.parent_id
            JOIN users pu ON pu.id = p.user_id
            LEFT JOIN users ru ON ru.id = ops.reviewed_by
            WHERE " . implode(' AND ', $where) . "
            ORDER BY FIELD(ops.status, 'Pending Verification', 'More Information Requested', 'Approved', 'Rejected'), ops.created_at DESC
        ", $params);
    }

    public static function forParent(int $parentId, ?int $studentId = null): array
    {
        $where = ['ops.parent_id = ?'];
        $params = [$parentId];
        if ($studentId) {
            $where[] = 'ops.student_id = ?';
            $params[] = $studentId;
        }
        return Database::fetchAll("
            SELECT ops.*,
                   s.student_id as student_code, s.first_name as student_first, s.last_name as student_last,
                   fd.fee_name, fd.fee_code,
                   pt.receipt_number
            FROM offline_payment_submissions ops
            JOIN students s ON s.id = ops.student_id
            JOIN student_fee_obligations sfo ON sfo.id = ops.student_fee_obligation_id
            JOIN fee_definitions fd ON fd.id = sfo.fee_definition_id
            LEFT JOIN payment_transactions pt ON pt.id = ops.approved_transaction_id
            WHERE " . implode(' AND ', $where) . "
            ORDER BY ops.created_at DESC
        ", $params);
    }
}
