<?php
/**
 * Fee Notice Model
 * Elmwood International School
 */

declare(strict_types=1);

namespace App\Models;

use App\Helpers\Database;

class FeeNotice
{
    /**
     * Auto-generate Notice Number (e.g. EIS-FN-2026-0001)
     */
    public static function generateNoticeNumber(): string
    {
        $year = date('Y');
        $prefix = "EIS-FN-{$year}-";
        $sql = "SELECT notice_number FROM fee_notices WHERE notice_number LIKE '{$prefix}%' ORDER BY id DESC LIMIT 1";
        $lastNumber = Database::fetchColumn($sql);

        $nextNum = 1;
        if ($lastNumber && preg_match('/EIS-FN-\d{4}-(\d+)/', (string)$lastNumber, $matches)) {
            $nextNum = (int)$matches[1] + 1;
        }

        do {
            $candidate = sprintf("EIS-FN-%s-%04d", $year, $nextNum);
            $exists = (int)Database::fetchColumn("SELECT COUNT(*) FROM fee_notices WHERE notice_number = ?", [$candidate]);
            if ($exists > 0) {
                $nextNum++;
            } else {
                return $candidate;
            }
        } while (true);
    }

    /**
     * Get all fee notices with billing & collection stats
     */
    public static function all(?int $yearId = null, ?int $termId = null): array
    {
        $sql = "
            SELECT fn.*,
                   y.name as year_name,
                   t.name as term_name,
                   (SELECT COUNT(*) FROM student_fee_records sfr WHERE sfr.fee_notice_id = fn.id) as billed_students_count,
                   (SELECT COALESCE(SUM(sfr.paid_amount), 0) FROM student_fee_records sfr WHERE sfr.fee_notice_id = fn.id) as total_collected,
                   (SELECT COALESCE(SUM(sfr.total_due), 0) FROM student_fee_records sfr WHERE sfr.fee_notice_id = fn.id) as total_expected
            FROM fee_notices fn
            JOIN academic_years y ON y.id = fn.academic_year_id
            JOIN academic_terms t ON t.id = fn.term_id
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

        $sql .= " ORDER BY fn.created_at DESC";

        return Database::fetchAll($sql, $params);
    }

    /**
     * Find fee notice by ID
     */
    public static function find(int $id): ?array
    {
        return Database::fetchOne("
            SELECT fn.*,
                   y.name as year_name,
                   t.name as term_name,
                   u.first_name as creator_first, u.last_name as creator_last
            FROM fee_notices fn
            JOIN academic_years y ON y.id = fn.academic_year_id
            JOIN academic_terms t ON t.id = fn.term_id
            JOIN users u ON u.id = fn.created_by
            WHERE fn.id = ?
        ", [$id]);
    }

    /**
     * Create Fee Notice and automatically populate student fee records
     */
    public static function create(array $data): int
    {
        $noticeNumber = !empty($data['notice_number']) ? $data['notice_number'] : self::generateNoticeNumber();
        $amount = (float)$data['amount'];

        $sql = "
            INSERT INTO fee_notices (
                notice_number, academic_year_id, term_id, target_type, target_id,
                title, description, amount, due_date, payment_instructions, created_by, is_active, created_at
            ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 1, NOW())
        ";

        Database::query($sql, [
            $noticeNumber,
            $data['academic_year_id'],
            $data['term_id'],
            $data['target_type'] ?? 'All Parents',
            $data['target_id'] ?: null,
            $data['title'],
            $data['description'] ?? '',
            $amount,
            $data['due_date'],
            $data['payment_instructions'] ?? "Bank Name: Standard Chartered Bank Uganda\nAccount Name: Elmwood International School\nAccount Number: 0100 2345 6789 00\nBranch: Speke Road, Kampala\nReference: Please quote Student ID & Full Name on all deposits/transfers.",
            $data['created_by'],
        ]);

        $noticeId = (int)Database::lastInsertId();

        // Automatically generate student_fee_records for the targeted group
        self::generateStudentRecords($noticeId, $data['target_type'], $data['target_id'] ? (int)$data['target_id'] : null, $amount);

        return $noticeId;
    }

    /**
     * Generate individual student fee records for a notice
     */
    public static function generateStudentRecords(int $noticeId, string $targetType, ?int $targetId, float $amount): int
    {
        $studentSql = "SELECT id FROM students WHERE status = 'Active'";
        $params = [];

        if ($targetType === 'Class' && $targetId) {
            $studentSql .= " AND current_class_id = ?";
            $params[] = $targetId;
        } elseif ($targetType === 'Individual' && $targetId) {
            $studentSql .= " AND id = ?";
            $params[] = $targetId;
        }

        $students = Database::fetchAll($studentSql, $params);
        $db = Database::getConnection();

        $stmt = $db->prepare("
            INSERT INTO student_fee_records (student_id, fee_notice_id, total_due, paid_amount, balance, status, created_at, updated_at)
            VALUES (?, ?, ?, 0.00, ?, 'Unpaid', NOW(), NOW())
            ON DUPLICATE KEY UPDATE total_due = VALUES(total_due), balance = VALUES(total_due) - paid_amount
        ");

        $count = 0;
        foreach ($students as $st) {
            $sId = (int)$st['id'];
            $stmt->execute([$sId, $noticeId, $amount, $amount]);
            $count++;
        }

        return $count;
    }
}
