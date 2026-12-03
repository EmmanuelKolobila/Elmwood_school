<?php
/**
 * Student Fee Record Model
 * Elmwood International School
 */

declare(strict_types=1);

namespace App\Models;

use App\Helpers\Database;

class StudentFeeRecord
{
    /**
     * Get fee records for a specific student
     */
    public static function forStudent(int $studentId): array
    {
        $sql = "
            SELECT sfr.*,
                   fn.notice_number, fn.title as notice_title, fn.due_date, fn.payment_instructions,
                   y.name as year_name,
                   t.name as term_name
            FROM student_fee_records sfr
            JOIN fee_notices fn ON fn.id = sfr.fee_notice_id
            JOIN academic_years y ON y.id = fn.academic_year_id
            JOIN academic_terms t ON t.id = fn.term_id
            WHERE sfr.student_id = ?
            ORDER BY fn.due_date DESC, sfr.id DESC
        ";
        return Database::fetchAll($sql, [$studentId]);
    }

    /**
     * Get summary metrics for a student (Total Billed, Total Paid, Total Balance)
     */
    public static function getStudentBalanceSummary(int $studentId): array
    {
        $sql = "
            SELECT 
                COALESCE(SUM(total_due), 0) as total_billed,
                COALESCE(SUM(paid_amount), 0) as total_paid,
                COALESCE(SUM(balance), 0) as total_balance,
                COUNT(*) as notices_count,
                SUM(CASE WHEN status = 'Paid' THEN 1 ELSE 0 END) as paid_count,
                SUM(CASE WHEN status = 'Partially Paid' THEN 1 ELSE 0 END) as partial_count,
                SUM(CASE WHEN status = 'Unpaid' THEN 1 ELSE 0 END) as unpaid_count
            FROM student_fee_records
            WHERE student_id = ?
        ";
        $row = Database::fetchOne($sql, [$studentId]);

        return [
            'total_billed'   => (float)($row['total_billed'] ?? 0),
            'total_paid'     => (float)($row['total_paid'] ?? 0),
            'total_balance'  => (float)($row['total_balance'] ?? 0),
            'notices_count'  => (int)($row['notices_count'] ?? 0),
            'paid_count'     => (int)($row['paid_count'] ?? 0),
            'partial_count'  => (int)($row['partial_count'] ?? 0),
            'unpaid_count'   => (int)($row['unpaid_count'] ?? 0),
        ];
    }

    /**
     * Find single student fee record by ID
     */
    public static function find(int $id): ?array
    {
        return Database::fetchOne("
            SELECT sfr.*,
                   s.student_id as student_code, s.first_name, s.last_name, s.photo,
                   c.name as class_name, c.nickname as class_nickname,
                   fn.notice_number, fn.title as notice_title, fn.due_date, fn.payment_instructions,
                   y.name as year_name,
                   t.name as term_name
            FROM student_fee_records sfr
            JOIN students s ON s.id = sfr.student_id
            JOIN classes c ON c.id = s.current_class_id
            JOIN fee_notices fn ON fn.id = sfr.fee_notice_id
            JOIN academic_years y ON y.id = fn.academic_year_id
            JOIN academic_terms t ON t.id = fn.term_id
            WHERE sfr.id = ?
        ", [$id]);
    }

    /**
     * School-wide overall fee summary statistics
     */
    public static function getOverallSummary(?int $yearId = null, ?int $termId = null): array
    {
        $sql = "
            SELECT 
                COALESCE(SUM(sfr.total_due), 0) as total_billed,
                COALESCE(SUM(sfr.paid_amount), 0) as total_paid,
                COALESCE(SUM(sfr.balance), 0) as total_outstanding,
                COUNT(sfr.id) as total_records,
                SUM(CASE WHEN sfr.status = 'Paid' THEN 1 ELSE 0 END) as fully_paid_count,
                SUM(CASE WHEN sfr.status = 'Partially Paid' THEN 1 ELSE 0 END) as partially_paid_count,
                SUM(CASE WHEN sfr.status = 'Unpaid' THEN 1 ELSE 0 END) as unpaid_count
            FROM student_fee_records sfr
            JOIN fee_notices fn ON fn.id = sfr.fee_notice_id
            WHERE 1=1
        ";
        $params = [];

        if ($yearId) {
            $sql .= " AND fn.academic_year_id = ?";
            $params[] = $yearId;
        }

        if ($termId) {
            $sql .= " AND fn.term_id = ?";
            $params[] = $termId;
        }

        $row = Database::fetchOne($sql, $params);
        $billed = (float)($row['total_billed'] ?? 0);
        $paid = (float)($row['total_paid'] ?? 0);
        $rate = $billed > 0 ? round(($paid / $billed) * 100, 1) : 0.0;

        return [
            'total_billed'       => $billed,
            'total_paid'         => $paid,
            'total_outstanding'  => (float)($row['total_outstanding'] ?? 0),
            'collection_rate'    => $rate,
            'total_records'      => (int)($row['total_records'] ?? 0),
            'fully_paid_count'   => (int)($row['fully_paid_count'] ?? 0),
            'partially_paid_count'=> (int)($row['partially_paid_count'] ?? 0),
            'unpaid_count'       => (int)($row['unpaid_count'] ?? 0),
        ];
    }
}
