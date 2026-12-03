<?php
/**
 * Attendance Model
 * Elmwood International School
 */

declare(strict_types=1);

namespace App\Models;

use App\Helpers\Database;
use PDO;

class Attendance
{
    /**
     * Get attendance roster for a class on a specific date
     * Includes recorder identity, user role, and drop-off arrival metadata
     */
    public static function getClassAttendance(int $classId, string $date): array
    {
        $sql = "
            SELECT s.id as student_id, s.student_id as student_code, s.first_name, s.last_name, s.photo,
                   a.id as attendance_id, a.status, a.remarks, a.recorded_by,
                   u.first_name as recorded_by_first, u.last_name as recorded_by_last,
                   r.role_key as recorded_by_role_key, r.role_name as recorded_by_role_name,
                   sdo.id as drop_off_id, sdo.sign_in_time as drop_off_time, sdo.sign_in_method as drop_off_method,
                   sdo.signed_in_by_name as drop_off_by_name
            FROM students s
            LEFT JOIN attendance a ON a.student_id = s.id AND a.date = ?
            LEFT JOIN users u ON u.id = a.recorded_by
            LEFT JOIN user_roles ur ON ur.user_id = u.id
            LEFT JOIN roles r ON r.id = ur.role_id
            LEFT JOIN student_drop_offs sdo ON sdo.student_id = s.id AND sdo.school_date = ?
            WHERE s.current_class_id = ? AND s.status = 'Active'
            ORDER BY s.first_name ASC, s.last_name ASC
        ";
        return Database::fetchAll($sql, [$date, $date, $classId]);
    }

    /**
     * Mark or update attendance for an individual student (e.g. by parent during drop-off)
     * Automatically syncs with the teacher's daily class register
     */
    public static function markStudentAttendance(
        int $studentId, 
        int $classId, 
        string $date, 
        string $status, 
        int $recordedByUserId, 
        ?string $remarks = null
    ): bool {
        $db = Database::getConnection();
        $stmt = $db->prepare("
            INSERT INTO attendance (student_id, class_id, date, status, recorded_by, remarks, created_at, updated_at)
            VALUES (?, ?, ?, ?, ?, ?, NOW(), NOW())
            ON DUPLICATE KEY UPDATE
                status = VALUES(status),
                remarks = VALUES(remarks),
                recorded_by = VALUES(recorded_by),
                updated_at = NOW()
        ");

        return $stmt->execute([
            $studentId,
            $classId,
            $date,
            $status,
            $recordedByUserId,
            $remarks
        ]);
    }

    /**
     * Save/update batch attendance for class students
     * Prevents duplicate entries using ON DUPLICATE KEY UPDATE
     */
    public static function recordBatch(int $classId, string $date, array $records, int $recordedBy): bool
    {
        $db = Database::getConnection();

        $stmt = $db->prepare("
            INSERT INTO attendance (student_id, class_id, date, status, recorded_by, remarks, created_at, updated_at)
            VALUES (?, ?, ?, ?, ?, ?, NOW(), NOW())
            ON DUPLICATE KEY UPDATE
                status = VALUES(status),
                remarks = VALUES(remarks),
                recorded_by = VALUES(recorded_by),
                updated_at = NOW()
        ");

        foreach ($records as $studentId => $data) {
            $status = $data['status'] ?? 'Present';
            $remarks = !empty($data['remarks']) ? trim($data['remarks']) : null;
            $stmt->execute([
                (int)$studentId,
                $classId,
                $date,
                $status,
                $recordedBy,
                $remarks
            ]);
        }

        return true;
    }

    /**
     * Get attendance summary for a specific student (Total, Present, Absent, Late, Percentage)
     */
    public static function getStudentSummary(int $studentId): array
    {
        $sql = "
            SELECT 
                COUNT(*) as total_days,
                SUM(CASE WHEN status = 'Present' THEN 1 ELSE 0 END) as present_days,
                SUM(CASE WHEN status = 'Absent' THEN 1 ELSE 0 END) as absent_days,
                SUM(CASE WHEN status = 'Late' THEN 1 ELSE 0 END) as late_days,
                SUM(CASE WHEN status = 'Excused' THEN 1 ELSE 0 END) as excused_days
            FROM attendance
            WHERE student_id = ?
        ";
        $row = Database::fetchOne($sql, [$studentId]);

        $total = (int)($row['total_days'] ?? 0);
        $present = (int)($row['present_days'] ?? 0);
        $late = (int)($row['late_days'] ?? 0);
        $excused = (int)($row['excused_days'] ?? 0);
        $absent = (int)($row['absent_days'] ?? 0);

        // Attendance rate: Present + Excused counts towards positive attendance
        $effectivePresent = $present + ($late * 0.5) + $excused;
        $percentage = $total > 0 ? round(($effectivePresent / $total) * 100, 1) : 100.0;

        return [
            'total_days'   => $total,
            'present_days' => $present,
            'absent_days'  => $absent,
            'late_days'    => $late,
            'excused_days' => $excused,
            'percentage'   => $percentage,
        ];
    }

    /**
     * Get recent daily attendance logs for a student
     */
    public static function getStudentRecords(int $studentId, int $limit = 30): array
    {
        return Database::fetchAll("
            SELECT a.*, c.name as class_name, c.nickname as class_nickname
            FROM attendance a
            JOIN classes c ON c.id = a.class_id
            WHERE a.student_id = ?
            ORDER BY a.date DESC
            LIMIT ?
        ", [$studentId, $limit]);
    }

    /**
     * Get school-wide attendance summary for a specific date
     */
    public static function getSchoolSummary(string $date): array
    {
        return Database::fetchAll("
            SELECT c.id as class_id, c.name as class_name, c.nickname as class_nickname, d.name as department_name,
                   (SELECT COUNT(*) FROM students s WHERE s.current_class_id = c.id AND s.status = 'Active') as total_students,
                   SUM(CASE WHEN a.status = 'Present' THEN 1 ELSE 0 END) as present_count,
                   SUM(CASE WHEN a.status = 'Absent' THEN 1 ELSE 0 END) as absent_count,
                   SUM(CASE WHEN a.status = 'Late' THEN 1 ELSE 0 END) as late_count,
                   SUM(CASE WHEN a.status = 'Excused' THEN 1 ELSE 0 END) as excused_count,
                   COUNT(a.id) as recorded_count
            FROM classes c
            JOIN departments d ON d.id = c.department_id
            LEFT JOIN attendance a ON a.class_id = c.id AND a.date = ?
            WHERE c.is_active = 1
            GROUP BY c.id
            ORDER BY d.sort_order ASC, c.sort_order ASC
        ", [$date]);
    }
}
