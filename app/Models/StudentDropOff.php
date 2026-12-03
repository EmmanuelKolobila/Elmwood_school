<?php
/**
 * Student Drop-Off Model
 * Morning Arrival Sign-ins, Audit Trails, and Permanent Records
 * Elmwood International School
 */

declare(strict_types=1);

namespace App\Models;

use App\Helpers\Database;
use App\Helpers\AuditLogger;
use App\Models\Attendance;

class StudentDropOff
{
    /**
     * Generate unique drop-off code (e.g. EIS-DO-20261117-A1B2C3)
     */
    public static function generateCode(?string $date = null): string
    {
        $d = $date ? date('Ymd', strtotime($date)) : date('Ymd');
        do {
            $code = 'EIS-DO-' . $d . '-' . strtoupper(bin2hex(random_bytes(3)));
            $existing = Database::fetch("SELECT id FROM student_drop_offs WHERE drop_off_code = ? LIMIT 1", [$code]);
        } while ($existing);

        return $code;
    }

    /**
     * Record a new morning student drop-off sign-in
     * Strictly enforces one official sign-in per student per school day.
     */
    public static function record(array $data): array
    {
        $db = Database::getConnection();

        $studentId = (int)$data['student_id'];
        $schoolDate = !empty($data['school_date']) ? $data['school_date'] : date('Y-m-d');
        $signInTime = !empty($data['sign_in_time']) ? $data['sign_in_time'] : date('H:i:s');

        // 1. Check if student has already been signed in today
        $existing = Database::fetch(
            "SELECT * FROM student_drop_offs WHERE student_id = ? AND school_date = ? LIMIT 1",
            [$studentId, $schoolDate]
        );

        if ($existing) {
            $timeFormatted = date('h:i A', strtotime($existing['sign_in_time']));
            return [
                'success' => false,
                'message' => "Student was already signed in today at {$timeFormatted} by {$existing['signed_in_by_name']} ({$existing['sign_in_method']}). Duplicate sign-ins are not permitted.",
                'record'  => $existing,
            ];
        }

        // 2. Fetch current student details for snapshot
        $student = Database::fetch("
            SELECT s.*, c.id as current_class_id, c.name as class_name, c.nickname as class_nickname,
                   d.id as department_id, d.name as department_name
            FROM students s
            JOIN classes c ON c.id = s.current_class_id
            JOIN departments d ON d.id = s.department_id
            WHERE s.id = ?
            LIMIT 1
        ", [$studentId]);

        if (!$student) {
            return [
                'success' => false,
                'message' => 'Student record not found.',
            ];
        }

        $studentName = $student['first_name'] . ' ' . $student['last_name'];
        $className = $student['class_name'] . ($student['class_nickname'] ? ' (' . $student['class_nickname'] . ')' : '');
        $deptName = $student['department_name'];
        $code = self::generateCode($schoolDate);

        $stmt = $db->prepare("
            INSERT INTO student_drop_offs
            (drop_off_code, student_id, student_name, class_id, class_name, department_id, department_name,
             school_date, sign_in_time, signed_in_by_user_id, signed_in_by_name, signed_in_by_role, sign_in_method, remarks, created_at, updated_at)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, NOW(), NOW())
        ");

        $stmt->execute([
            $code,
            $studentId,
            $studentName,
            (int)$student['current_class_id'],
            $className,
            (int)$student['department_id'],
            $deptName,
            $schoolDate,
            $signInTime,
            (int)$data['signed_in_by_user_id'],
            $data['signed_in_by_name'],
            $data['signed_in_by_role'],
            $data['sign_in_method'],
            !empty($data['remarks']) ? trim((string)$data['remarks']) : null,
        ]);

        $dropOffId = (int)$db->lastInsertId();
        $record = Database::fetch("SELECT * FROM student_drop_offs WHERE id = ? LIMIT 1", [$dropOffId]);

        // Audit system log
        AuditLogger::log(
            (int)$data['signed_in_by_user_id'],
            $data['signed_in_by_role'],
            'student_drop_off_signin',
            'student_drop_offs',
            (string)$dropOffId,
            null,
            [
                'student_name' => $studentName,
                'sign_in_time' => $signInTime,
                'method'       => $data['sign_in_method']
            ]
        );

        // Automatically mark/update official daily attendance as Present
        try {
            $formattedTime = date('h:i A', strtotime($signInTime));
            $attRemarks = !empty($data['remarks'])
                ? "Marked by " . $data['sign_in_method'] . " (" . $formattedTime . "): " . trim((string)$data['remarks'])
                : "Marked by " . $data['sign_in_method'] . " at Drop-off (" . $formattedTime . ")";

            Attendance::markStudentAttendance(
                $studentId,
                (int)$student['current_class_id'],
                $schoolDate,
                'Present',
                (int)$data['signed_in_by_user_id'],
                $attRemarks
            );
        } catch (\Throwable $e) {
            error_log("Failed to sync attendance from drop-off: " . $e->getMessage());
        }

        return [
            'success'      => true,
            'message'      => "Your child {$studentName} has been successfully signed in at " . date('h:i A', strtotime($signInTime)) . " and marked Present on the teacher's register.",
            'id'           => $dropOffId,
            'drop_off_code'=> $code,
            'sign_in_time' => $signInTime,
            'record'       => $record,
        ];
    }

    /**
     * Get drop-off status for student on a specific school date
     */
    public static function getForStudent(int $studentId, ?string $date = null): ?array
    {
        $date = $date ?? date('Y-m-d');
        return Database::fetch("
            SELECT sdo.*, u.username as user_username
            FROM student_drop_offs sdo
            LEFT JOIN users u ON u.id = sdo.signed_in_by_user_id
            WHERE sdo.student_id = ? AND sdo.school_date = ?
            LIMIT 1
        ", [$studentId, $date]);
    }

    /**
     * Get all students in a class with their drop-off and academic attendance status
     */
    public static function getClassDropOffSheet(int $classId, ?string $date = null): array
    {
        $date = $date ?? date('Y-m-d');
        return Database::fetchAll("
            SELECT s.id as student_id, s.student_id as student_code, s.first_name, s.last_name, s.photo,
                   c.name as class_name, c.nickname as class_nickname,
                   sdo.id as drop_off_id, sdo.drop_off_code, sdo.sign_in_time, sdo.signed_in_by_name,
                   sdo.signed_in_by_role, sdo.sign_in_method, sdo.remarks, sdo.is_corrected,
                   CASE WHEN sdo.id IS NOT NULL THEN 1 ELSE 0 END as is_signed_in,
                   a.status as attendance_status, a.remarks as attendance_remarks
            FROM students s
            JOIN classes c ON c.id = s.current_class_id
            LEFT JOIN student_drop_offs sdo ON sdo.student_id = s.id AND sdo.school_date = ?
            LEFT JOIN attendance a ON a.student_id = s.id AND a.date = ?
            WHERE s.current_class_id = ? AND s.status = 'Active'
            ORDER BY s.first_name ASC, s.last_name ASC
        ", [$date, $date, $classId]);
    }

    /**
     * Correct a drop-off record (Administrator only, preserves original data with audit trail)
     */
    public static function correct(int $dropOffId, array $newData, string $reason, int $adminUserId): bool
    {
        $db = Database::getConnection();
        $original = Database::fetch("SELECT * FROM student_drop_offs WHERE id = ? LIMIT 1", [$dropOffId]);
        if (!$original) {
            return false;
        }

        // Insert into drop_off_audit_logs
        $auditStmt = $db->prepare("
            INSERT INTO drop_off_audit_logs
            (drop_off_id, original_sign_in_time, new_sign_in_time, original_method, new_method,
             original_remarks, new_remarks, reason, corrected_by_user_id, created_at)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, NOW())
        ");
        $auditStmt->execute([
            $dropOffId,
            $original['sign_in_time'],
            $newData['sign_in_time'] ?? $original['sign_in_time'],
            $original['sign_in_method'],
            $newData['sign_in_method'] ?? $original['sign_in_method'],
            $original['remarks'],
            $newData['remarks'] ?? $original['remarks'],
            $reason,
            $adminUserId,
        ]);

        // Update record
        $updateStmt = $db->prepare("
            UPDATE student_drop_offs
            SET sign_in_time = ?,
                sign_in_method = ?,
                remarks = ?,
                is_corrected = 1,
                corrected_by_user_id = ?,
                corrected_at = NOW(),
                correction_reason = ?,
                updated_at = NOW()
            WHERE id = ?
        ");
        $updateStmt->execute([
            $newData['sign_in_time'] ?? $original['sign_in_time'],
            $newData['sign_in_method'] ?? $original['sign_in_method'],
            $newData['remarks'] ?? $original['remarks'],
            $adminUserId,
            $reason,
            $dropOffId,
        ]);

        return true;
    }

    /**
     * Get drop-off history for a student (permanent movement history)
     */
    public static function getHistoryForStudent(int $studentId, int $limit = 50): array
    {
        return Database::fetchAll("
            SELECT sdo.*, u.username as user_username
            FROM student_drop_offs sdo
            LEFT JOIN users u ON u.id = sdo.signed_in_by_user_id
            WHERE sdo.student_id = ?
            ORDER BY sdo.school_date DESC, sdo.sign_in_time DESC
            LIMIT ?
        ", [$studentId, $limit]);
    }

    /**
     * Search and retrieve historical drop-off records with flexible filters
     */
    public static function getHistory(array $filters = [], int $limit = 100, int $offset = 0): array
    {
        $sql = "
            SELECT sdo.*, s.student_id as student_code, s.photo as student_photo,
                   u.username as user_username
            FROM student_drop_offs sdo
            JOIN students s ON s.id = sdo.student_id
            LEFT JOIN users u ON u.id = sdo.signed_in_by_user_id
            WHERE 1=1
        ";
        $params = [];

        // Date range filters
        if (!empty($filters['date_from'])) {
            $sql .= " AND sdo.school_date >= ?";
            $params[] = $filters['date_from'];
        }
        if (!empty($filters['date_to'])) {
            $sql .= " AND sdo.school_date <= ?";
            $params[] = $filters['date_to'];
        }
        if (!empty($filters['school_date'])) {
            $sql .= " AND sdo.school_date = ?";
            $params[] = $filters['school_date'];
        }

        // Class & Department filters
        if (!empty($filters['class_id'])) {
            $sql .= " AND sdo.class_id = ?";
            $params[] = (int)$filters['class_id'];
        }
        if (!empty($filters['department_id'])) {
            $sql .= " AND sdo.department_id = ?";
            $params[] = (int)$filters['department_id'];
        }

        // Method filter
        if (!empty($filters['sign_in_method'])) {
            $sql .= " AND sdo.sign_in_method = ?";
            $params[] = $filters['sign_in_method'];
        }

        // Student search
        if (!empty($filters['search'])) {
            $sql .= " AND (sdo.student_name LIKE ? OR s.student_id LIKE ? OR sdo.drop_off_code LIKE ?)";
            $term = '%' . trim((string)$filters['search']) . '%';
            $params[] = $term;
            $params[] = $term;
            $params[] = $term;
        }

        $sql .= " ORDER BY sdo.school_date DESC, sdo.sign_in_time DESC LIMIT ? OFFSET ?";
        $params[] = $limit;
        $params[] = $offset;

        return Database::fetchAll($sql, $params);
    }

    /**
     * Count historical records matching filters
     */
    public static function countHistory(array $filters = []): int
    {
        $sql = "
            SELECT COUNT(*)
            FROM student_drop_offs sdo
            JOIN students s ON s.id = sdo.student_id
            WHERE 1=1
        ";
        $params = [];

        if (!empty($filters['date_from'])) {
            $sql .= " AND sdo.school_date >= ?";
            $params[] = $filters['date_from'];
        }
        if (!empty($filters['date_to'])) {
            $sql .= " AND sdo.school_date <= ?";
            $params[] = $filters['date_to'];
        }
        if (!empty($filters['school_date'])) {
            $sql .= " AND sdo.school_date = ?";
            $params[] = $filters['school_date'];
        }
        if (!empty($filters['class_id'])) {
            $sql .= " AND sdo.class_id = ?";
            $params[] = (int)$filters['class_id'];
        }
        if (!empty($filters['department_id'])) {
            $sql .= " AND sdo.department_id = ?";
            $params[] = (int)$filters['department_id'];
        }
        if (!empty($filters['sign_in_method'])) {
            $sql .= " AND sdo.sign_in_method = ?";
            $params[] = $filters['sign_in_method'];
        }
        if (!empty($filters['search'])) {
            $sql .= " AND (sdo.student_name LIKE ? OR s.student_id LIKE ? OR sdo.drop_off_code LIKE ?)";
            $term = '%' . trim((string)$filters['search']) . '%';
            $params[] = $term;
            $params[] = $term;
            $params[] = $term;
        }

        return (int)Database::fetchColumn($sql, $params);
    }

    /**
     * Get audit history for a specific drop-off record
     */
    public static function getAuditTrail(int $dropOffId): array
    {
        return Database::fetchAll("
            SELECT doal.*, u.first_name as admin_first_name, u.last_name as admin_last_name
            FROM drop_off_audit_logs doal
            JOIN users u ON u.id = doal.corrected_by_user_id
            WHERE doal.drop_off_id = ?
            ORDER BY doal.created_at DESC
        ", [$dropOffId]);
    }
}
