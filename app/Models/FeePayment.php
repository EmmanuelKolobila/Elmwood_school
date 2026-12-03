<?php
/**
 * Fee Payment Model
 * Elmwood International School
 */

declare(strict_types=1);

namespace App\Models;

use App\Helpers\Database;
use App\Helpers\AuditLogger;

class FeePayment
{
    /**
     * Auto-generate Official Receipt Number (e.g. EIS-REC-2026-0001)
     */
    public static function generateReceiptNumber(): string
    {
        $year = date('Y');
        $prefix = "EIS-REC-{$year}-";
        $sql = "SELECT receipt_number FROM fee_payments WHERE receipt_number LIKE '{$prefix}%' ORDER BY id DESC LIMIT 1";
        $lastReceipt = Database::fetchColumn($sql);

        $nextNum = 1;
        if ($lastReceipt && preg_match('/EIS-REC-\d{4}-(\d+)/', (string)$lastReceipt, $matches)) {
            $nextNum = (int)$matches[1] + 1;
        }

        do {
            $candidate = sprintf("EIS-REC-%s-%04d", $year, $nextNum);
            $exists = (int)Database::fetchColumn("SELECT COUNT(*) FROM fee_payments WHERE receipt_number = ?", [$candidate]);
            if ($exists > 0) {
                $nextNum++;
            } else {
                return $candidate;
            }
        } while (true);
    }

    /**
     * Record a manual payment, update student fee balance, and issue receipt
     */
    public static function recordPayment(array $data, int $recordedBy): int
    {
        $studentFeeRecordId = (int)$data['student_fee_record_id'];
        $amountPaid = (float)$data['amount_paid'];
        $paymentDate = $data['payment_date'] ?? date('Y-m-d');
        $paymentMethod = $data['payment_method_note'] ?? 'Bank Deposit';
        $referenceNumber = trim($data['reference_number'] ?? 'REF-' . time());
        $notes = !empty($data['notes']) ? trim($data['notes']) : null;
        $receiptNumber = !empty($data['receipt_number']) ? $data['receipt_number'] : self::generateReceiptNumber();

        // 1. Fetch current fee record
        $feeRecord = StudentFeeRecord::find($studentFeeRecordId);
        if (!$feeRecord) {
            throw new \InvalidArgumentException("Invalid student fee record ID {$studentFeeRecordId}.");
        }

        $studentId = (int)$feeRecord['student_id'];
        $db = Database::getConnection();

        // 2. Insert Payment
        $paySql = "
            INSERT INTO fee_payments (
                student_fee_record_id, student_id, amount_paid, payment_date,
                payment_method_note, reference_number, notes, recorded_by, receipt_number, created_at
            ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, NOW())
        ";
        Database::query($paySql, [
            $studentFeeRecordId,
            $studentId,
            $amountPaid,
            $paymentDate,
            $paymentMethod,
            $referenceNumber,
            $notes,
            $recordedBy,
            $receiptNumber,
        ]);
        $paymentId = (int)Database::lastInsertId();

        // 3. Recalculate student fee record paid amount & balance
        $newPaid = (float)$feeRecord['paid_amount'] + $amountPaid;
        $newBalance = max(0.0, (float)$feeRecord['total_due'] - $newPaid);
        $newStatus = ($newBalance <= 0.01) ? 'Paid' : 'Partially Paid';

        $updateSql = "
            UPDATE student_fee_records 
            SET paid_amount = ?, balance = ?, status = ?, updated_at = NOW() 
            WHERE id = ?
        ";
        Database::query($updateSql, [$newPaid, $newBalance, $newStatus, $studentFeeRecordId]);

        // 4. Audit Log
        AuditLogger::log($recordedBy, 'admin', 'record_payment', 'fee_payments', (string)$paymentId, null, [
            'receipt_number' => $receiptNumber,
            'amount_paid'    => $amountPaid,
            'student_id'     => $studentId,
            'payment_method' => $paymentMethod
        ]);

        return $paymentId;
    }

    /**
     * Find payment receipt by ID
     */
    public static function find(int $id): ?array
    {
        return Database::fetchOne("
            SELECT fp.*,
                   s.student_id as student_code, s.first_name, s.last_name,
                   c.name as class_name, c.nickname as class_nickname,
                   d.name as department_name,
                   fn.title as notice_title, fn.notice_number,
                   sfr.total_due, sfr.paid_amount as total_student_paid, sfr.balance as remaining_balance, sfr.status as fee_status,
                   u.first_name as recorded_by_first, u.last_name as recorded_by_last
            FROM fee_payments fp
            JOIN students s ON s.id = fp.student_id
            JOIN classes c ON c.id = s.current_class_id
            JOIN departments d ON d.id = s.department_id
            JOIN student_fee_records sfr ON sfr.id = fp.student_fee_record_id
            JOIN fee_notices fn ON fn.id = sfr.fee_notice_id
            JOIN users u ON u.id = fp.recorded_by
            WHERE fp.id = ?
        ", [$id]);
    }

    /**
     * Find payment by Receipt Number
     */
    public static function findByReceipt(string $receiptNumber): ?array
    {
        $id = Database::fetchColumn("SELECT id FROM fee_payments WHERE receipt_number = ?", [$receiptNumber]);
        return $id ? self::find((int)$id) : null;
    }

    /**
     * Get payments for a specific student
     */
    public static function forStudent(int $studentId): array
    {
        return Database::fetchAll("
            SELECT fp.*, 
                   fn.title as notice_title, fn.notice_number,
                   u.first_name as recorded_by_first, u.last_name as recorded_by_last
            FROM fee_payments fp
            JOIN student_fee_records sfr ON sfr.id = fp.student_fee_record_id
            JOIN fee_notices fn ON fn.id = sfr.fee_notice_id
            JOIN users u ON u.id = fp.recorded_by
            WHERE fp.student_id = ?
            ORDER BY fp.payment_date DESC, fp.id DESC
        ", [$studentId]);
    }

    /**
     * Get recent payments across entire school
     */
    public static function recent(int $limit = 10): array
    {
        return Database::fetchAll("
            SELECT fp.*, 
                   s.student_id as student_code, s.first_name, s.last_name,
                   c.name as class_name, c.nickname as class_nickname,
                   fn.title as notice_title
            FROM fee_payments fp
            JOIN students s ON s.id = fp.student_id
            JOIN classes c ON c.id = s.current_class_id
            JOIN student_fee_records sfr ON sfr.id = fp.student_fee_record_id
            JOIN fee_notices fn ON fn.id = sfr.fee_notice_id
            ORDER BY fp.created_at DESC
            LIMIT ?
        ", [$limit]);
    }
}
