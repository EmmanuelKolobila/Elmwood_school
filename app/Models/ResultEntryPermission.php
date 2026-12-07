<?php
/**
 * Result Entry Permission Model
 * Lead Teacher controls scoped result-entry grants for Teaching Assistants
 * Elmwood International School
 */

declare(strict_types=1);

namespace App\Models;

use App\Helpers\Database;

class ResultEntryPermission
{
    /**
     * Check whether a teaching assistant holds active permission for a specific class, subject, year & term
     */
    public static function hasPermission(
        int $assistantTeacherId,
        int $classId,
        int $subjectId,
        int $academicYearId,
        int $termId,
        string $capability = 'can_enter_draft'
    ): ?array {
        $col = $capability === 'can_submit' ? 'can_submit' : 'can_enter_draft';
        return Database::fetchOne("
            SELECT rep.*
            FROM result_entry_permissions rep
            WHERE rep.assistant_teacher_id = ?
              AND rep.class_id = ?
              AND rep.subject_id = ?
              AND rep.academic_year_id = ?
              AND rep.term_id = ?
              AND rep.status = 'Active'
              AND rep.{$col} = 1
            LIMIT 1
        ", [$assistantTeacherId, $classId, $subjectId, $academicYearId, $termId]);
    }

    /**
     * Get all active permissions for a Teaching Assistant
     */
    public static function getForAssistant(int $assistantTeacherId, ?int $yearId = null, ?int $termId = null): array
    {
        $where = ["rep.assistant_teacher_id = ?", "rep.status = 'Active'"];
        $params = [$assistantTeacherId];

        if ($yearId) {
            $where[] = 'rep.academic_year_id = ?';
            $params[] = $yearId;
        }
        if ($termId) {
            $where[] = 'rep.term_id = ?';
            $params[] = $termId;
        }

        return Database::fetchAll("
            SELECT rep.*,
                   c.name as class_name, c.nickname as class_nickname,
                   s.name as subject_name, s.code as subject_code,
                   ay.name as year_name, t.name as term_name,
                   gu.first_name as granted_by_first, gu.last_name as granted_by_last
            FROM result_entry_permissions rep
            JOIN classes c ON c.id = rep.class_id
            JOIN subjects s ON s.id = rep.subject_id
            JOIN academic_years ay ON ay.id = rep.academic_year_id
            JOIN academic_terms t ON t.id = rep.term_id
            JOIN users gu ON gu.id = rep.granted_by_user_id
            WHERE " . implode(' AND ', $where) . "
            ORDER BY c.sort_order ASC, s.name ASC
        ", $params);
    }

    /**
     * List permissions granted by a lead teacher (or all if Admin / Principal / Coordinator)
     */
    public static function listManagedPermissions(array $filters = []): array
    {
        $where = ['1=1'];
        $params = [];

        if (!empty($filters['class_ids']) && is_array($filters['class_ids'])) {
            $in = implode(',', array_map('intval', $filters['class_ids']));
            $where[] = "rep.class_id IN ({$in})";
        }
        if (!empty($filters['academic_year_id'])) {
            $where[] = 'rep.academic_year_id = ?';
            $params[] = (int)$filters['academic_year_id'];
        }
        if (!empty($filters['term_id'])) {
            $where[] = 'rep.term_id = ?';
            $params[] = (int)$filters['term_id'];
        }
        if (!empty($filters['status'])) {
            $where[] = 'rep.status = ?';
            $params[] = $filters['status'];
        }

        return Database::fetchAll("
            SELECT rep.*,
                   au.first_name as assistant_first, au.last_name as assistant_last, at.staff_id as assistant_staff_id,
                   gu.first_name as granted_by_first, gu.last_name as granted_by_last,
                   ru.first_name as revoked_by_first, ru.last_name as revoked_by_last,
                   c.name as class_name, c.nickname as class_nickname,
                   s.name as subject_name, s.code as subject_code,
                   ay.name as year_name, t.name as term_name
            FROM result_entry_permissions rep
            JOIN teachers at ON at.id = rep.assistant_teacher_id
            JOIN users au ON au.id = at.user_id
            JOIN users gu ON gu.id = rep.granted_by_user_id
            LEFT JOIN users ru ON ru.id = rep.revoked_by_user_id
            JOIN classes c ON c.id = rep.class_id
            JOIN subjects s ON s.id = rep.subject_id
            JOIN academic_years ay ON ay.id = rep.academic_year_id
            JOIN academic_terms t ON t.id = rep.term_id
            WHERE " . implode(' AND ', $where) . "
            ORDER BY FIELD(rep.status, 'Active', 'Revoked', 'Expired'), rep.granted_at DESC
        ", $params);
    }

    /**
     * Grant result-entry permission to a Teaching Assistant for an exact class, subject & term
     */
    public static function grant(array $data): array
    {
        $assistantTeacherId = (int)$data['assistant_teacher_id'];
        $classId = (int)$data['class_id'];
        $subjectId = (int)$data['subject_id'];
        $yearId = (int)$data['academic_year_id'];
        $termId = (int)$data['term_id'];

        $existing = Database::fetchOne("
            SELECT id FROM result_entry_permissions
            WHERE assistant_teacher_id = ? AND class_id = ? AND subject_id = ? AND academic_year_id = ? AND term_id = ? AND status = 'Active'
            LIMIT 1
        ", [$assistantTeacherId, $classId, $subjectId, $yearId, $termId]);

        if ($existing) {
            return ['success' => false, 'message' => 'This teaching assistant already holds active permission for this class, subject, and term.'];
        }

        $db = Database::getConnection();
        $stmt = $db->prepare("
            INSERT INTO result_entry_permissions
            (assistant_teacher_id, granted_by_teacher_id, granted_by_user_id, class_id, subject_id, academic_year_id, term_id,
             can_enter_draft, can_submit, status, notes, granted_at)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, 'Active', ?, NOW())
        ");
        $stmt->execute([
            $assistantTeacherId,
            !empty($data['granted_by_teacher_id']) ? (int)$data['granted_by_teacher_id'] : null,
            (int)$data['granted_by_user_id'],
            $classId,
            $subjectId,
            $yearId,
            $termId,
            isset($data['can_enter_draft']) ? (int)$data['can_enter_draft'] : 1,
            isset($data['can_submit']) ? (int)$data['can_submit'] : 1,
            !empty($data['notes']) ? trim((string)$data['notes']) : null,
        ]);

        $permId = (int)$db->lastInsertId();

        // Notify the Teaching Assistant
        $assistant = Teacher::find($assistantTeacherId);
        $class = SchoolClass::find($classId);
        $subject = Subject::find($subjectId);
        $term = Database::fetchOne("SELECT name FROM academic_terms WHERE id = ?", [$termId]);

        if ($assistant && !empty($assistant['user_id'])) {
            Notification::sendToUser(
                (int)$assistant['user_id'],
                "Result Entry Permission Granted",
                "You have been authorized to enter results for {$subject['name']} ({$class['name']}) - {$term['name']}.",
                'info',
                'fa-key',
                '/teacher/results'
            );
        }

        AcademicAuditLog::record('result_permission_granted', 'result_entry_permission', (string)$permId, [
            'class_id'         => $classId,
            'subject_id'       => $subjectId,
            'academic_year_id' => $yearId,
            'term_id'          => $termId,
            'new_value'        => ['assistant_teacher_id' => $assistantTeacherId, 'can_submit' => $data['can_submit'] ?? 1],
        ]);

        return ['success' => true, 'id' => $permId];
    }

    /**
     * Revoke an active permission and record history
     */
    public static function revoke(int $permissionId, int $actorUserId, string $reason = 'Revoked by Lead Teacher'): bool
    {
        $perm = Database::fetchOne("SELECT * FROM result_entry_permissions WHERE id = ? AND status = 'Active'", [$permissionId]);
        if (!$perm) {
            return false;
        }

        Database::query("
            UPDATE result_entry_permissions
            SET status = 'Revoked', revoked_at = NOW(), revoked_by_user_id = ?, revoke_reason = ?
            WHERE id = ?
        ", [$actorUserId, $reason, $permissionId]);

        $assistant = Teacher::find((int)$perm['assistant_teacher_id']);
        $class = SchoolClass::find((int)$perm['class_id']);
        $subject = Subject::find((int)$perm['subject_id']);

        if ($assistant && !empty($assistant['user_id'])) {
            Notification::sendToUser(
                (int)$assistant['user_id'],
                "Result Entry Permission Revoked",
                "Your result-entry permission for {$subject['name']} ({$class['name']}) has been revoked. Reason: {$reason}",
                'warning',
                'fa-ban',
                '/teacher/dashboard'
            );
        }

        AcademicAuditLog::record('result_permission_revoked', 'result_entry_permission', (string)$permissionId, [
            'class_id'         => (int)$perm['class_id'],
            'subject_id'       => (int)$perm['subject_id'],
            'academic_year_id' => (int)$perm['academic_year_id'],
            'term_id'          => (int)$perm['term_id'],
            'previous_value'   => ['status' => 'Active'],
            'new_value'        => ['status' => 'Revoked'],
            'reason'           => $reason,
        ]);

        return true;
    }

    /**
     * Get all available teaching assistants in the school
     */
    public static function getTeachingAssistants(): array
    {
        return Database::fetchAll("
            SELECT t.id, t.user_id, t.staff_id, t.assigned_class_id,
                   u.first_name, u.last_name, u.email,
                   c.name as assigned_class_name, c.nickname as assigned_class_nickname
            FROM teachers t
            JOIN users u ON u.id = t.user_id
            JOIN user_roles ur ON ur.user_id = u.id
            JOIN roles r ON r.id = ur.role_id
            LEFT JOIN classes c ON c.id = t.assigned_class_id
            WHERE r.role_key = 'teaching_assistant' AND u.status = 'active' AND t.status = 'Active'
            ORDER BY u.first_name ASC, u.last_name ASC
        ");
    }
}
