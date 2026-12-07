<?php
/**
 * Class Subject & Teacher Assignment Model
 * Manages subjects taught per class, academic year, teachers, and lead teachers
 * Elmwood International School
 */

declare(strict_types=1);

namespace App\Models;

use App\Helpers\Database;

class ClassSubject
{
    /**
     * List class-subject assignments with filters
     */
    public static function all(array $filters = []): array
    {
        $where = ['1=1'];
        $params = [];

        if (!empty($filters['academic_year_id'])) {
            $where[] = 'cs.academic_year_id = ?';
            $params[] = (int)$filters['academic_year_id'];
        }
        if (!empty($filters['class_id'])) {
            $where[] = 'cs.class_id = ?';
            $params[] = (int)$filters['class_id'];
        }
        if (!empty($filters['department_id'])) {
            $where[] = 'c.department_id = ?';
            $params[] = (int)$filters['department_id'];
        }
        if (!empty($filters['subject_id'])) {
            $where[] = 'cs.subject_id = ?';
            $params[] = (int)$filters['subject_id'];
        }
        if (isset($filters['is_active']) && $filters['is_active'] !== '') {
            $where[] = 'cs.is_active = ?';
            $params[] = (int)$filters['is_active'];
        }

        $whereSql = implode(' AND ', $where);

        $rows = Database::fetchAll("
            SELECT cs.*,
                   c.name as class_name, c.nickname as class_nickname, c.department_id as class_dept_id,
                   d.name as department_name,
                   s.name as subject_name, s.code as subject_code, s.category as subject_category,
                   ay.name as year_name,
                   lu.first_name as lead_first, lu.last_name as lead_last, lt.staff_id as lead_staff_id
            FROM class_subjects cs
            JOIN classes c ON c.id = cs.class_id
            JOIN departments d ON d.id = c.department_id
            JOIN subjects s ON s.id = cs.subject_id
            JOIN academic_years ay ON ay.id = cs.academic_year_id
            LEFT JOIN teachers lt ON lt.id = cs.lead_teacher_id
            LEFT JOIN users lu ON lu.id = lt.user_id
            WHERE {$whereSql}
            ORDER BY c.sort_order ASC, s.name ASC
        ", $params);

        if (empty($rows)) {
            return [];
        }

        // Attach assigned teachers per (class_id, subject_id, academic_year_id)
        $teacherRows = Database::fetchAll("
            SELECT ts.class_id, ts.subject_id, ts.academic_year_id, ts.teacher_id, ts.is_lead_teacher,
                   u.first_name, u.last_name, t.staff_id
            FROM teacher_subjects ts
            JOIN teachers t ON t.id = ts.teacher_id
            JOIN users u ON u.id = t.user_id
            WHERE ts.is_active = 1
        ");

        $teacherMap = [];
        foreach ($teacherRows as $tr) {
            $key = $tr['class_id'] . '-' . $tr['subject_id'] . '-' . $tr['academic_year_id'];
            $teacherMap[$key][] = $tr;
        }

        foreach ($rows as &$r) {
            $key = $r['class_id'] . '-' . $r['subject_id'] . '-' . $r['academic_year_id'];
            $r['teachers'] = $teacherMap[$key] ?? [];
        }

        return $rows;
    }

    /**
     * Find single class_subject record
     */
    public static function find(int $id): ?array
    {
        return Database::fetchOne("
            SELECT cs.*, c.name as class_name, c.nickname as class_nickname,
                   s.name as subject_name, s.code as subject_code, ay.name as year_name
            FROM class_subjects cs
            JOIN classes c ON c.id = cs.class_id
            JOIN subjects s ON s.id = cs.subject_id
            JOIN academic_years ay ON ay.id = cs.academic_year_id
            WHERE cs.id = ?
        ", [$id]);
    }

    /**
     * Assign a subject (or multiple subjects) to a class with optional teachers and lead teacher
     */
    public static function assign(
        int $classId,
        int $subjectId,
        int $academicYearId,
        ?int $leadTeacherId = null,
        array $teacherIds = [],
        int $isCompulsory = 1,
        ?int $actorUserId = null
    ): array {
        $existing = Database::fetchOne("
            SELECT id FROM class_subjects
            WHERE class_id = ? AND subject_id = ? AND academic_year_id = ?
        ", [$classId, $subjectId, $academicYearId]);

        $class = SchoolClass::find($classId);
        $deptId = $class ? (int)$class['department_id'] : null;
        $db = Database::getConnection();

        $db->beginTransaction();
        try {
            if ($existing) {
                $db->prepare("
                    UPDATE class_subjects
                    SET department_id = ?, lead_teacher_id = ?, is_compulsory = ?, is_active = 1, updated_at = NOW()
                    WHERE id = ?
                ")->execute([$deptId, $leadTeacherId ?: null, $isCompulsory, $existing['id']]);
                $csId = (int)$existing['id'];
            } else {
                $db->prepare("
                    INSERT INTO class_subjects
                    (class_id, subject_id, academic_year_id, department_id, lead_teacher_id, is_compulsory, is_active, created_at, updated_at)
                    VALUES (?, ?, ?, ?, ?, ?, 1, NOW(), NOW())
                ")->execute([$classId, $subjectId, $academicYearId, $deptId, $leadTeacherId ?: null, $isCompulsory]);
                $csId = (int)$db->lastInsertId();
            }

            // Ensure lead teacher is also included in teacherIds
            if ($leadTeacherId && !in_array($leadTeacherId, $teacherIds, true)) {
                $teacherIds[] = $leadTeacherId;
            }

            if (!empty($teacherIds)) {
                // Deactivate prior entries if explicit list supplied, then upsert
                $db->prepare("
                    UPDATE teacher_subjects SET is_active = 0, is_lead_teacher = 0
                    WHERE class_id = ? AND subject_id = ? AND academic_year_id = ?
                ")->execute([$classId, $subjectId, $academicYearId]);

                $tsStmt = $db->prepare("
                    INSERT INTO teacher_subjects (teacher_id, subject_id, class_id, academic_year_id, is_class_teacher, is_lead_teacher, is_active, assigned_by, created_at)
                    VALUES (?, ?, ?, ?, ?, ?, 1, ?, NOW())
                    ON DUPLICATE KEY UPDATE
                        is_lead_teacher = VALUES(is_lead_teacher),
                        is_active = 1,
                        assigned_by = VALUES(assigned_by)
                ");

                foreach (array_unique(array_map('intval', $teacherIds)) as $tid) {
                    if ($tid <= 0) continue;
                    $isLead = ($leadTeacherId && $tid === $leadTeacherId) ? 1 : 0;
                    $tsStmt->execute([$tid, $subjectId, $classId, $academicYearId, $isLead, $isLead, $actorUserId]);
                }
            }

            $db->commit();

            AcademicAuditLog::record('class_subject_assigned', 'class_subject', (string)$csId, [
                'class_id'         => $classId,
                'subject_id'       => $subjectId,
                'academic_year_id' => $academicYearId,
                'new_value'        => ['lead_teacher_id' => $leadTeacherId, 'teacher_ids' => $teacherIds, 'is_compulsory' => $isCompulsory],
            ]);

            return ['success' => true, 'id' => $csId, 'already_existed' => (bool)$existing];
        } catch (\Throwable $e) {
            $db->rollBack();
            throw $e;
        }
    }

    /**
     * Update assignment teachers / lead teacher / active status
     */
    public static function updateAssignment(
        int $id,
        ?int $leadTeacherId,
        array $teacherIds,
        int $isCompulsory,
        int $isActive,
        ?int $actorUserId = null
    ): bool {
        $old = self::find($id);
        if (!$old) {
            return false;
        }

        $classId = (int)$old['class_id'];
        $subjectId = (int)$old['subject_id'];
        $yearId = (int)$old['academic_year_id'];

        $db = Database::getConnection();
        $db->beginTransaction();
        try {
            $db->prepare("
                UPDATE class_subjects
                SET lead_teacher_id = ?, is_compulsory = ?, is_active = ?, updated_at = NOW()
                WHERE id = ?
            ")->execute([$leadTeacherId ?: null, $isCompulsory, $isActive, $id]);

            if ($leadTeacherId && !in_array($leadTeacherId, $teacherIds, true)) {
                $teacherIds[] = $leadTeacherId;
            }

            $db->prepare("
                UPDATE teacher_subjects SET is_active = 0, is_lead_teacher = 0
                WHERE class_id = ? AND subject_id = ? AND academic_year_id = ?
            ")->execute([$classId, $subjectId, $yearId]);

            $tsStmt = $db->prepare("
                INSERT INTO teacher_subjects (teacher_id, subject_id, class_id, academic_year_id, is_class_teacher, is_lead_teacher, is_active, assigned_by, created_at)
                VALUES (?, ?, ?, ?, ?, ?, 1, ?, NOW())
                ON DUPLICATE KEY UPDATE
                    is_lead_teacher = VALUES(is_lead_teacher),
                    is_active = 1,
                    assigned_by = VALUES(assigned_by)
            ");

            foreach (array_unique(array_map('intval', $teacherIds)) as $tid) {
                if ($tid <= 0) continue;
                $isLead = ($leadTeacherId && $tid === $leadTeacherId) ? 1 : 0;
                $tsStmt->execute([$tid, $subjectId, $classId, $yearId, $isLead, $isLead, $actorUserId]);
            }

            $db->commit();

            AcademicAuditLog::record('class_subject_updated', 'class_subject', (string)$id, [
                'class_id'         => $classId,
                'subject_id'       => $subjectId,
                'academic_year_id' => $yearId,
                'previous_value'   => ['lead_teacher_id' => $old['lead_teacher_id'], 'is_active' => $old['is_active']],
                'new_value'        => ['lead_teacher_id' => $leadTeacherId, 'teacher_ids' => $teacherIds, 'is_active' => $isActive],
            ]);

            return true;
        } catch (\Throwable $e) {
            $db->rollBack();
            throw $e;
        }
    }

    /**
     * Toggle active status of class-subject mapping
     */
    public static function toggleActive(int $id): bool
    {
        $row = self::find($id);
        if (!$row) {
            return false;
        }
        $next = (int)$row['is_active'] === 1 ? 0 : 1;
        Database::query("UPDATE class_subjects SET is_active = ?, updated_at = NOW() WHERE id = ?", [$next, $id]);

        AcademicAuditLog::record('class_subject_toggled', 'class_subject', (string)$id, [
            'class_id'         => (int)$row['class_id'],
            'subject_id'       => (int)$row['subject_id'],
            'academic_year_id' => (int)$row['academic_year_id'],
            'previous_value'   => ['is_active' => $row['is_active']],
            'new_value'        => ['is_active' => $next],
        ]);

        return true;
    }

    /**
     * Get active subjects assigned to a class for a specific academic year
     */
    public static function getForClass(int $classId, int $academicYearId): array
    {
        return Database::fetchAll("
            SELECT cs.*, s.name as subject_name, s.code as subject_code, s.category,
                   u.first_name as lead_first, u.last_name as lead_last
            FROM class_subjects cs
            JOIN subjects s ON s.id = cs.subject_id
            LEFT JOIN teachers lt ON lt.id = cs.lead_teacher_id
            LEFT JOIN users u ON u.id = lt.user_id
            WHERE cs.class_id = ? AND cs.academic_year_id = ? AND cs.is_active = 1 AND s.is_active = 1 AND s.is_archived = 0
            ORDER BY s.is_compulsory DESC, s.name ASC
        ", [$classId, $academicYearId]);
    }
}
