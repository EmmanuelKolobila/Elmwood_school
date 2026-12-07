<?php
/**
 * Subject Model
 * Complete Subjects Management, Categories, Department/Class Mapping & Archiving
 * Elmwood International School
 */

declare(strict_types=1);

namespace App\Models;

use App\Helpers\Database;

class Subject
{
    public const CATEGORIES = [
        'Core',
        'Literacy & Languages',
        'STEM & Discovery',
        'Humanities & Social Studies',
        'Creative & Performing Arts',
        'Physical Education',
        'SEND Support',
        'Elective / Co-Curricular',
    ];

    /**
     * Search & list subjects with class and teacher counts/assignments
     */
    public static function all(array $filters = []): array
    {
        $where = ['1=1'];
        $params = [];

        if (isset($filters['archived']) && $filters['archived'] !== '') {
            $where[] = 's.is_archived = ?';
            $params[] = (int)$filters['archived'];
        } elseif (!isset($filters['include_archived'])) {
            $where[] = 's.is_archived = 0';
        }

        if (isset($filters['status']) && $filters['status'] !== '') {
            $where[] = 's.is_active = ?';
            $params[] = (int)$filters['status'];
        }

        if (!empty($filters['department_id'])) {
            $where[] = '(s.department_id = ? OR s.department_id IS NULL)';
            $params[] = (int)$filters['department_id'];
        }

        if (!empty($filters['category'])) {
            $where[] = 's.category = ?';
            $params[] = $filters['category'];
        }

        if (isset($filters['is_compulsory']) && $filters['is_compulsory'] !== '') {
            $where[] = 's.is_compulsory = ?';
            $params[] = (int)$filters['is_compulsory'];
        }

        if (!empty($filters['search'])) {
            $term = '%' . trim($filters['search']) . '%';
            $where[] = '(s.name LIKE ? OR s.code LIKE ? OR s.description LIKE ? OR s.category LIKE ?)';
            array_push($params, $term, $term, $term, $term);
        }

        $whereSql = implode(' AND ', $where);
        $yearId = !empty($filters['academic_year_id']) ? (int)$filters['academic_year_id'] : 0;
        if ($yearId <= 0) {
            $cy = AcademicYear::getCurrentYear();
            $yearId = $cy ? (int)$cy['id'] : 1;
        }

        $subjects = Database::fetchAll("
            SELECT s.*, d.name as department_name, d.code as department_code
            FROM subjects s
            LEFT JOIN departments d ON d.id = s.department_id
            WHERE {$whereSql}
            ORDER BY s.is_archived ASC, s.is_active DESC, s.name ASC
        ", $params);

        if (empty($subjects)) {
            return [];
        }

        // Batch-load class assignments & teachers for current year
        $classRows = Database::fetchAll("
            SELECT cs.subject_id, cs.class_id, cs.lead_teacher_id, cs.is_active as assignment_active,
                   c.name as class_name, c.nickname as class_nickname,
                   u.first_name as lead_first, u.last_name as lead_last
            FROM class_subjects cs
            JOIN classes c ON c.id = cs.class_id
            LEFT JOIN teachers lt ON lt.id = cs.lead_teacher_id
            LEFT JOIN users u ON u.id = lt.user_id
            WHERE cs.academic_year_id = ? AND cs.is_active = 1
            ORDER BY c.sort_order ASC
        ", [$yearId]);

        $teacherRows = Database::fetchAll("
            SELECT DISTINCT ts.subject_id, ts.teacher_id, ts.is_lead_teacher,
                   u.first_name, u.last_name
            FROM teacher_subjects ts
            JOIN teachers t ON t.id = ts.teacher_id
            JOIN users u ON u.id = t.user_id
            WHERE ts.academic_year_id = ? AND ts.is_active = 1
            ORDER BY ts.is_lead_teacher DESC, u.first_name ASC
        ", [$yearId]);

        $classesBySub = [];
        $leadsBySub = [];
        foreach ($classRows as $cr) {
            $sid = (int)$cr['subject_id'];
            $classesBySub[$sid][] = $cr['class_nickname'] ? "{$cr['class_name']} ({$cr['class_nickname']})" : $cr['class_name'];
            if (!empty($cr['lead_first'])) {
                $leadsBySub[$sid][(int)$cr['lead_teacher_id']] = trim($cr['lead_first'] . ' ' . $cr['lead_last']);
            }
        }

        $teachersBySub = [];
        foreach ($teacherRows as $tr) {
            $sid = (int)$tr['subject_id'];
            $name = trim($tr['first_name'] . ' ' . $tr['last_name']);
            $teachersBySub[$sid][(int)$tr['teacher_id']] = $name;
            if ((int)$tr['is_lead_teacher'] === 1) {
                $leadsBySub[$sid][(int)$tr['teacher_id']] = $name;
            }
        }

        foreach ($subjects as &$sub) {
            $sid = (int)$sub['id'];
            $sub['assigned_classes'] = $classesBySub[$sid] ?? [];
            $sub['assigned_teachers'] = array_values($teachersBySub[$sid] ?? []);
            $sub['lead_teachers'] = array_values($leadsBySub[$sid] ?? []);
        }

        return $subjects;
    }

    /**
     * Find single subject by ID
     */
    public static function find(int $id): ?array
    {
        return Database::fetchOne("
            SELECT s.*, d.name as department_name
            FROM subjects s
            LEFT JOIN departments d ON d.id = s.department_id
            WHERE s.id = ?
        ", [$id]);
    }

    /**
     * Find by unique code
     */
    public static function findByCode(string $code, ?int $excludeId = null): ?array
    {
        if ($excludeId) {
            return Database::fetchOne("SELECT * FROM subjects WHERE code = ? AND id != ?", [strtoupper(trim($code)), $excludeId]);
        }
        return Database::fetchOne("SELECT * FROM subjects WHERE code = ?", [strtoupper(trim($code))]);
    }

    /**
     * Create subject
     */
    public static function create(array $data): int
    {
        $code = strtoupper(trim($data['code']));
        $db = Database::getConnection();
        $stmt = $db->prepare("
            INSERT INTO subjects (code, name, department_id, category, is_compulsory, description, is_active, is_archived, created_at, updated_at)
            VALUES (?, ?, ?, ?, ?, ?, ?, 0, NOW(), NOW())
        ");
        $stmt->execute([
            $code,
            trim($data['name']),
            !empty($data['department_id']) ? (int)$data['department_id'] : null,
            $data['category'] ?? 'Core',
            isset($data['is_compulsory']) ? (int)$data['is_compulsory'] : 1,
            !empty($data['description']) ? trim($data['description']) : null,
            isset($data['is_active']) ? (int)$data['is_active'] : 1,
        ]);

        $id = (int)$db->lastInsertId();
        AcademicAuditLog::record('subject_created', 'subject', (string)$id, [
            'subject_id' => $id,
            'new_value'  => ['code' => $code, 'name' => $data['name'], 'category' => $data['category'] ?? 'Core'],
        ]);

        return $id;
    }

    /**
     * Update subject
     */
    public static function update(int $id, array $data): bool
    {
        $old = self::find($id);
        if (!$old) {
            return false;
        }

        $code = strtoupper(trim($data['code']));
        $res = Database::query("
            UPDATE subjects
            SET code = ?, name = ?, department_id = ?, category = ?, is_compulsory = ?, description = ?, is_active = ?, updated_at = NOW()
            WHERE id = ?
        ", [
            $code,
            trim($data['name']),
            !empty($data['department_id']) ? (int)$data['department_id'] : null,
            $data['category'] ?? 'Core',
            isset($data['is_compulsory']) ? (int)$data['is_compulsory'] : 1,
            !empty($data['description']) ? trim($data['description']) : null,
            isset($data['is_active']) ? (int)$data['is_active'] : 1,
            $id,
        ]);

        AcademicAuditLog::record('subject_updated', 'subject', (string)$id, [
            'subject_id'     => $id,
            'previous_value' => $old,
            'new_value'      => $data,
        ]);

        return (bool)$res;
    }

    /**
     * Toggle Active / Inactive without deleting
     */
    public static function toggleActive(int $id): bool
    {
        $old = self::find($id);
        if (!$old) {
            return false;
        }
        $newStatus = (int)$old['is_active'] === 1 ? 0 : 1;
        Database::query("UPDATE subjects SET is_active = ?, updated_at = NOW() WHERE id = ?", [$newStatus, $id]);

        AcademicAuditLog::record('subject_status_toggled', 'subject', (string)$id, [
            'subject_id'     => $id,
            'previous_value' => ['is_active' => $old['is_active']],
            'new_value'      => ['is_active' => $newStatus],
        ]);
        return true;
    }

    /**
     * Archive or restore subject (preserves all historical scores & report cards)
     */
    public static function setArchived(int $id, bool $archive = true): bool
    {
        $old = self::find($id);
        if (!$old) {
            return false;
        }
        $val = $archive ? 1 : 0;
        $activeVal = $archive ? 0 : 1;
        Database::query("UPDATE subjects SET is_archived = ?, is_active = ?, updated_at = NOW() WHERE id = ?", [$val, $activeVal, $id]);

        AcademicAuditLog::record($archive ? 'subject_archived' : 'subject_restored', 'subject', (string)$id, [
            'subject_id'     => $id,
            'previous_value' => ['is_archived' => $old['is_archived'], 'is_active' => $old['is_active']],
            'new_value'      => ['is_archived' => $val, 'is_active' => $activeVal],
        ]);
        return true;
    }

    /**
     * Get detailed class & teacher assignments for a subject
     */
    public static function getAssignments(int $subjectId, int $yearId): array
    {
        return Database::fetchAll("
            SELECT cs.*, c.name as class_name, c.nickname as class_nickname,
                   d.name as department_name,
                   u.first_name as lead_first, u.last_name as lead_last
            FROM class_subjects cs
            JOIN classes c ON c.id = cs.class_id
            LEFT JOIN departments d ON d.id = c.department_id
            LEFT JOIN teachers lt ON lt.id = cs.lead_teacher_id
            LEFT JOIN users u ON u.id = lt.user_id
            WHERE cs.subject_id = ? AND cs.academic_year_id = ?
            ORDER BY c.sort_order ASC
        ", [$subjectId, $yearId]);
    }
}
