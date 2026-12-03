<?php
/**
 * Student Model
 * Elmwood International School
 */

declare(strict_types=1);

namespace App\Models;

use App\Helpers\Database;
use PDO;

class Student
{
    /**
     * Generate next sequential unique Student ID (e.g. EIS0001, EIS0002)
     */
    public static function generateStudentId(): string
    {
        $prefix = 'EIS';
        
        // Find highest existing numerical suffix
        $sql = "SELECT student_id FROM students WHERE student_id LIKE 'EIS%' ORDER BY id DESC LIMIT 1";
        $lastId = Database::fetchColumn($sql);

        $nextNum = 1;
        if ($lastId && preg_match('/EIS(\d+)/', (string)$lastId, $matches)) {
            $nextNum = (int)$matches[1] + 1;
        }

        // Ensure uniqueness
        do {
            $candidate = sprintf("%s%04d", $prefix, $nextNum);
            $exists = (int)Database::fetchColumn("SELECT COUNT(*) FROM students WHERE student_id = ?", [$candidate]);
            if ($exists > 0) {
                $nextNum++;
            } else {
                return $candidate;
            }
        } while (true);
    }

    /**
     * Fetch all students with optional search and filters
     */
    public static function all(array $filters = []): array
    {
        $sql = "
            SELECT s.*, 
                   c.name as class_name, c.nickname as class_nickname,
                   d.name as department_name, d.code as department_code,
                   ks.name as key_stage_name,
                   y.name as academic_year_name
            FROM students s
            JOIN classes c ON c.id = s.current_class_id
            JOIN departments d ON d.id = s.department_id
            LEFT JOIN key_stages ks ON ks.id = s.key_stage_id
            JOIN academic_years y ON y.id = s.academic_year_id
            WHERE 1=1
        ";
        $params = [];

        if (!empty($filters['search'])) {
            $sql .= " AND (s.student_id LIKE ? OR s.first_name LIKE ? OR s.last_name LIKE ? OR CONCAT(s.first_name, ' ', s.last_name) LIKE ?)";
            $term = '%' . trim($filters['search']) . '%';
            $params[] = $term;
            $params[] = $term;
            $params[] = $term;
            $params[] = $term;
        }

        if (!empty($filters['department_id'])) {
            $sql .= " AND s.department_id = ?";
            $params[] = (int)$filters['department_id'];
        }

        if (!empty($filters['class_id'])) {
            $sql .= " AND s.current_class_id = ?";
            $params[] = (int)$filters['class_id'];
        }

        if (!empty($filters['status'])) {
            $sql .= " AND s.status = ?";
            $params[] = $filters['status'];
        }

        $sql .= " ORDER BY s.id DESC";

        return Database::fetchAll($sql, $params);
    }

    /**
     * Find student by ID with full relational details
     */
    public static function find(int $id): ?array
    {
        $student = Database::fetchOne("
            SELECT s.*, 
                   c.name as class_name, c.nickname as class_nickname, c.room_number,
                   d.name as department_name, d.code as department_code,
                   ks.name as key_stage_name,
                   y.name as academic_year_name
            FROM students s
            JOIN classes c ON c.id = s.current_class_id
            JOIN departments d ON d.id = s.department_id
            LEFT JOIN key_stages ks ON ks.id = s.key_stage_id
            JOIN academic_years y ON y.id = s.academic_year_id
            WHERE s.id = ?
        ", [$id]);

        if ($student) {
            $student['parents'] = self::getParents($id);
            $student['enrolments'] = self::getEnrolments($id);
        }

        return $student;
    }

    /**
     * Register new student
     */
    public static function create(array $data): int
    {
        $db = Database::getConnection();
        $studentId = !empty($data['student_id']) ? $data['student_id'] : self::generateStudentId();

        $sql = "
            INSERT INTO students (
                student_id, first_name, middle_name, last_name, gender, date_of_birth, nationality, photo,
                admission_date, academic_year_id, department_id, key_stage_id, current_class_id,
                residential_address, emergency_contact_name, emergency_contact_phone,
                medical_allergies, medical_notes, previous_school, status, created_at
            ) VALUES (
                ?, ?, ?, ?, ?, ?, ?, ?,
                ?, ?, ?, ?, ?,
                ?, ?, ?,
                ?, ?, ?, ?, NOW()
            )
        ";

        $stmt = $db->prepare($sql);
        $stmt->execute([
            $studentId,
            $data['first_name'],
            $data['middle_name'] ?? null,
            $data['last_name'],
            $data['gender'],
            $data['date_of_birth'],
            $data['nationality'] ?? 'Ugandan',
            $data['photo'] ?? null,
            $data['admission_date'],
            $data['academic_year_id'],
            $data['department_id'],
            $data['key_stage_id'] ?: null,
            $data['current_class_id'],
            $data['residential_address'],
            $data['emergency_contact_name'],
            $data['emergency_contact_phone'],
            $data['medical_allergies'] ?? null,
            $data['medical_notes'] ?? null,
            $data['previous_school'] ?? null,
            $data['status'] ?? 'Active',
        ]);

        $id = (int)$db->lastInsertId();

        // Create initial enrolment history record
        $enrolSql = "
            INSERT INTO student_enrolments (student_id, class_id, academic_year_id, status, enrolled_at)
            VALUES (?, ?, ?, 'Active', NOW())
        ";
        Database::query($enrolSql, [$id, $data['current_class_id'], $data['academic_year_id']]);

        return $id;
    }

    /**
     * Update student details
     */
    public static function update(int $id, array $data): bool
    {
        $sql = "
            UPDATE students SET
                first_name = ?, middle_name = ?, last_name = ?, gender = ?, date_of_birth = ?,
                nationality = ?, admission_date = ?, academic_year_id = ?, department_id = ?,
                key_stage_id = ?, current_class_id = ?, residential_address = ?,
                emergency_contact_name = ?, emergency_contact_phone = ?,
                medical_allergies = ?, medical_notes = ?, previous_school = ?, status = ?
        ";
        $params = [
            $data['first_name'],
            $data['middle_name'] ?? null,
            $data['last_name'],
            $data['gender'],
            $data['date_of_birth'],
            $data['nationality'] ?? 'Ugandan',
            $data['admission_date'],
            $data['academic_year_id'],
            $data['department_id'],
            $data['key_stage_id'] ?: null,
            $data['current_class_id'],
            $data['residential_address'],
            $data['emergency_contact_name'],
            $data['emergency_contact_phone'],
            $data['medical_allergies'] ?? null,
            $data['medical_notes'] ?? null,
            $data['previous_school'] ?? null,
            $data['status'] ?? 'Active',
        ];

        if (isset($data['photo'])) {
            $sql .= ", photo = ?";
            $params[] = $data['photo'];
        }

        $sql .= " WHERE id = ?";
        $params[] = $id;

        Database::query($sql, $params);
        return true;
    }

    /**
     * Promote or transfer student to a new class
     */
    public static function promote(int $studentId, int $newClassId, int $academicYearId, ?int $termId = null): bool
    {
        $student = self::find($studentId);
        if (!$student) {
            return false;
        }

        $oldClassId = (int)$student['current_class_id'];
        $classInfo = Database::fetchOne("SELECT department_id, key_stage_id FROM classes WHERE id = ?", [$newClassId]);
        if (!$classInfo) {
            return false;
        }

        // Close old enrolment record
        Database::query("
            UPDATE student_enrolments 
            SET status = 'Promoted' 
            WHERE student_id = ? AND class_id = ? AND status = 'Active'
        ", [$studentId, $oldClassId]);

        // Insert new active enrolment record
        Database::query("
            INSERT INTO student_enrolments (student_id, class_id, academic_year_id, term_id, status, enrolled_at)
            VALUES (?, ?, ?, ?, 'Active', NOW())
        ", [$studentId, $newClassId, $academicYearId, $termId]);

        // Update student current class, department, and key stage
        Database::query("
            UPDATE students 
            SET current_class_id = ?, department_id = ?, key_stage_id = ?, academic_year_id = ?, status = 'Active'
            WHERE id = ?
        ", [$newClassId, $classInfo['department_id'], $classInfo['key_stage_id'], $academicYearId, $studentId]);

        return true;
    }

    /**
     * Promote or transfer multiple students in one atomic transaction
     */
    public static function promoteMany(array $studentIds, int $newClassId, int $academicYearId, ?int $termId = null): array
    {
        $ids = array_values(array_unique(array_filter(
            array_map('intval', $studentIds),
            fn(int $id): bool => $id > 0
        )));

        if (empty($ids)) {
            return ['promoted' => 0, 'skipped' => 0];
        }

        $classExists = Database::fetchOne("SELECT id FROM classes WHERE id = ? LIMIT 1", [$newClassId]);
        if (!$classExists) {
            return ['promoted' => 0, 'skipped' => count($ids)];
        }

        $db = Database::getConnection();
        $startedTx = false;
        if (!$db->inTransaction()) {
            $db->beginTransaction();
            $startedTx = true;
        }

        $promoted = 0;
        $skipped = 0;

        try {
            foreach ($ids as $sid) {
                if (self::promote($sid, $newClassId, $academicYearId, $termId)) {
                    $promoted++;
                } else {
                    $skipped++;
                }
            }

            if ($startedTx) {
                $db->commit();
            }
        } catch (\Throwable $e) {
            if ($startedTx && $db->inTransaction()) {
                $db->rollBack();
            }
            throw $e;
        }

        return ['promoted' => $promoted, 'skipped' => $skipped];
    }

    /**
     * Get linked parents/guardians for this student
     */
    public static function getParents(int $studentId): array
    {
        return Database::fetchAll("
            SELECT p.*, sp.is_primary, sp.can_pickup, sp.relationship_label,
                   u.first_name, u.last_name, u.email, u.phone, u.status as account_status, u.avatar
            FROM student_parents sp
            JOIN parents p ON p.id = sp.parent_id
            JOIN users u ON u.id = p.user_id
            WHERE sp.student_id = ?
            ORDER BY sp.is_primary DESC, u.first_name ASC
        ", [$studentId]);
    }

    /**
     * Link parent to student
     */
    public static function linkParent(int $studentId, int $parentId, string $relationshipLabel, bool $isPrimary, bool $canPickup): bool
    {
        if ($isPrimary) {
            // Set all existing parents of this child to non-primary
            Database::query("UPDATE student_parents SET is_primary = 0 WHERE student_id = ?", [$studentId]);
        }

        $sql = "
            INSERT INTO student_parents (student_id, parent_id, is_primary, can_pickup, relationship_label, created_at)
            VALUES (?, ?, ?, ?, ?, NOW())
            ON DUPLICATE KEY UPDATE 
                is_primary = VALUES(is_primary),
                can_pickup = VALUES(can_pickup),
                relationship_label = VALUES(relationship_label)
        ";
        Database::query($sql, [
            $studentId,
            $parentId,
            $isPrimary ? 1 : 0,
            $canPickup ? 1 : 0,
            $relationshipLabel,
        ]);
        return true;
    }

    /**
     * Unlink parent from student
     */
    public static function unlinkParent(int $studentId, int $parentId): bool
    {
        Database::query("DELETE FROM student_parents WHERE student_id = ? AND parent_id = ?", [$studentId, $parentId]);
        return true;
    }

    /**
     * Get enrolment history for academic audit
     */
    public static function getEnrolments(int $studentId): array
    {
        return Database::fetchAll("
            SELECT se.*, c.name as class_name, c.nickname as class_nickname,
                   y.name as year_name, t.name as term_name
            FROM student_enrolments se
            JOIN classes c ON c.id = se.class_id
            JOIN academic_years y ON y.id = se.academic_year_id
            LEFT JOIN academic_terms t ON t.id = se.term_id
            WHERE se.student_id = ?
            ORDER BY se.enrolled_at DESC
        ", [$studentId]);
    }
}
