<?php
/**
 * Live Activities Teacher & Class Permission Manager
 * Strictly denies access unless explicitly granted by Admin
 * Elmwood International School
 */

declare(strict_types=1);

namespace App\Models;

use App\Helpers\Database;

class ActivityPermission
{
    /**
     * All active teachers with their Live Activities permission state and post count
     */
    public static function listTeachersWithPermissions(string $search = ''): array
    {
        $where = "t.status = 'Active'";
        $params = [];
        if ($search !== '') {
            $q = '%' . trim($search) . '%';
            $where .= " AND (u.first_name LIKE ? OR u.last_name LIKE ? OR t.staff_id LIKE ? OR u.email LIKE ?)";
            array_push($params, $q, $q, $q, $q);
        }

        return Database::fetchAll("
            SELECT t.id as teacher_id, t.staff_id, t.assigned_class_id, t.user_id,
                   u.first_name, u.last_name, u.email,
                   r.role_key, r.role_name,
                   c.name as primary_class_name, c.nickname as primary_class_nickname,
                   atp.is_enabled, atp.can_upload_pictures, atp.can_upload_videos,
                   atp.can_publish_immediately, atp.requires_admin_approval,
                   atp.can_share_entire_class, atp.can_reply_comments,
                   atp.notes as permission_notes, atp.granted_at, atp.revoked_at,
                   (SELECT COUNT(*) FROM school_activity_posts sap WHERE sap.teacher_id = t.id) as total_posts,
                   (SELECT COUNT(*) FROM activity_class_permissions acp WHERE acp.teacher_id = t.id AND acp.is_enabled = 1) as explicit_class_count
            FROM teachers t
            JOIN users u ON u.id = t.user_id
            LEFT JOIN user_roles ur ON ur.user_id = u.id
            LEFT JOIN roles r ON r.id = ur.role_id
            LEFT JOIN classes c ON c.id = t.assigned_class_id
            LEFT JOIN activity_teacher_permissions atp ON atp.teacher_id = t.id
            WHERE {$where}
            ORDER BY COALESCE(atp.is_enabled, 0) DESC, u.first_name ASC, u.last_name ASC
        ", $params);
    }

    public static function getTeacherPermission(int $teacherId): ?array
    {
        return Database::fetchOne("SELECT * FROM activity_teacher_permissions WHERE teacher_id = ? LIMIT 1", [$teacherId]);
    }

    /**
     * Save or update a teacher's Live Activities permissions & specific class assignments
     */
    public static function saveTeacherPermission(int $teacherId, array $data, int $adminUserId): array
    {
        $teacher = Teacher::find($teacherId);
        if (!$teacher) {
            return ['success' => false, 'message' => 'Teacher record not found.'];
        }

        $old = self::getTeacherPermission($teacherId);
        $isEnabled = !empty($data['is_enabled']) ? 1 : 0;
        $canPics = !empty($data['can_upload_pictures']) ? 1 : 0;
        $canVids = !empty($data['can_upload_videos']) ? 1 : 0;
        $canPub = !empty($data['can_publish_immediately']) ? 1 : 0;
        $reqApproval = !empty($data['requires_admin_approval']) ? 1 : ($canPub ? 0 : 1);
        $canEntire = !empty($data['can_share_entire_class']) ? 1 : 0;
        $canReply = !empty($data['can_reply_comments']) ? 1 : 0;
        $notes = trim((string)($data['notes'] ?? ''));

        Database::query("
            INSERT INTO activity_teacher_permissions
            (teacher_id, is_enabled, can_upload_pictures, can_upload_videos, can_publish_immediately,
             requires_admin_approval, can_share_entire_class, can_reply_comments, notes,
             granted_by_user_id, granted_at, revoked_by_user_id, revoked_at, created_at, updated_at)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, NOW(), NULL, NULL, NOW(), NOW())
            ON DUPLICATE KEY UPDATE
                is_enabled = VALUES(is_enabled),
                can_upload_pictures = VALUES(can_upload_pictures),
                can_upload_videos = VALUES(can_upload_videos),
                can_publish_immediately = VALUES(can_publish_immediately),
                requires_admin_approval = VALUES(requires_admin_approval),
                can_share_entire_class = VALUES(can_share_entire_class),
                can_reply_comments = VALUES(can_reply_comments),
                notes = VALUES(notes),
                granted_by_user_id = IF(VALUES(is_enabled) = 1, VALUES(granted_by_user_id), granted_by_user_id),
                granted_at = IF(VALUES(is_enabled) = 1, NOW(), granted_at),
                revoked_by_user_id = IF(VALUES(is_enabled) = 0, ?, NULL),
                revoked_at = IF(VALUES(is_enabled) = 0, NOW(), NULL),
                updated_at = NOW()
        ", [
            $teacherId, $isEnabled, $canPics, $canVids, $canPub, $reqApproval, $canEntire, $canReply,
            $notes ?: null, $adminUserId, $adminUserId
        ]);

        // Optional explicit teacher-class list
        if (isset($data['class_ids']) && is_array($data['class_ids'])) {
            Database::query("UPDATE activity_class_permissions SET is_enabled = 0 WHERE teacher_id = ?", [$teacherId]);
            foreach (array_unique(array_map('intval', $data['class_ids'])) as $cid) {
                if ($cid <= 0) continue;
                Database::query("
                    INSERT INTO activity_class_permissions (class_id, teacher_id, is_enabled, allow_entire_class_sharing, allow_pictures, allow_videos, granted_by_user_id, created_at, updated_at)
                    VALUES (?, ?, 1, ?, ?, ?, ?, NOW(), NOW())
                    ON DUPLICATE KEY UPDATE
                        is_enabled = 1,
                        allow_entire_class_sharing = VALUES(allow_entire_class_sharing),
                        allow_pictures = VALUES(allow_pictures),
                        allow_videos = VALUES(allow_videos),
                        granted_by_user_id = VALUES(granted_by_user_id),
                        updated_at = NOW()
                ", [$cid, $teacherId, $canEntire, $canPics, $canVids, $adminUserId]);
            }
        }

        MediaAuditLog::record('teacher_activity_permission_updated', 'teacher', (string)$teacherId, [
            'actor_user_id' => $adminUserId,
            'summary'       => ($isEnabled ? 'Enabled' : 'Disabled') . " Live Activities for {$teacher['first_name']} {$teacher['last_name']}",
            'old_value'     => $old,
            'new_value'     => self::getTeacherPermission($teacherId),
        ]);

        return ['success' => true];
    }

    public static function revokeTeacherPermission(int $teacherId, int $adminUserId, string $reason = 'Revoked by administrator'): bool
    {
        $teacher = Teacher::find($teacherId);
        if (!$teacher) return false;

        Database::query("
            UPDATE activity_teacher_permissions
            SET is_enabled = 0, revoked_by_user_id = ?, revoked_at = NOW(), notes = COALESCE(?, notes), updated_at = NOW()
            WHERE teacher_id = ?
        ", [$adminUserId, $reason, $teacherId]);

        MediaAuditLog::record('teacher_activity_permission_revoked', 'teacher', (string)$teacherId, [
            'actor_user_id' => $adminUserId,
            'summary'       => "Revoked Live Activities permission for {$teacher['first_name']} {$teacher['last_name']}: {$reason}",
        ]);
        return true;
    }

    /**
     * Class-level permissions overview (teacher_id IS NULL)
     */
    public static function listClassesWithPermissions(): array
    {
        return Database::fetchAll("
            SELECT c.id as class_id, c.name as class_name, c.nickname, d.name as department_name,
                   COALESCE(acp.is_enabled, 1) as is_enabled,
                   COALESCE(acp.allow_entire_class_sharing, 1) as allow_entire_class_sharing,
                   COALESCE(acp.allow_pictures, 1) as allow_pictures,
                   COALESCE(acp.allow_videos, 1) as allow_videos,
                   (SELECT COUNT(*) FROM students s WHERE s.current_class_id = c.id AND s.status = 'Active') as student_count,
                   (SELECT COUNT(*) FROM school_activity_posts sap WHERE sap.class_id = c.id AND sap.status = 'PUBLISHED') as published_posts
            FROM classes c
            JOIN departments d ON d.id = c.department_id
            LEFT JOIN activity_class_permissions acp ON acp.class_id = c.id AND acp.teacher_id IS NULL
            WHERE c.is_active = 1
            ORDER BY c.sort_order ASC
        ");
    }

    public static function saveClassPermission(int $classId, array $data, int $adminUserId): bool
    {
        $cls = SchoolClass::find($classId);
        if (!$cls) return false;

        $isEnabled = !empty($data['is_enabled']) ? 1 : 0;
        $allowEntire = !empty($data['allow_entire_class_sharing']) ? 1 : 0;
        $allowPics = !empty($data['allow_pictures']) ? 1 : 0;
        $allowVids = !empty($data['allow_videos']) ? 1 : 0;

        Database::query("
            DELETE FROM activity_class_permissions WHERE class_id = ? AND teacher_id IS NULL
        ", [$classId]);
        Database::query("
            INSERT INTO activity_class_permissions
            (class_id, teacher_id, is_enabled, allow_entire_class_sharing, allow_pictures, allow_videos, granted_by_user_id, created_at, updated_at)
            VALUES (?, NULL, ?, ?, ?, ?, ?, NOW(), NOW())
        ", [$classId, $isEnabled, $allowEntire, $allowPics, $allowVids, $adminUserId]);

        MediaAuditLog::record('class_activity_permission_updated', 'class', (string)$classId, [
            'actor_user_id' => $adminUserId,
            'class_id'      => $classId,
            'summary'       => "Updated class Live Activities settings for {$cls['name']}",
            'new_value'     => compact('isEnabled', 'allowEntire', 'allowPics', 'allowVids'),
        ]);
        return true;
    }

    /**
     * Resolve full capability matrix for a teacher inside Live Activities
     * Returns ['allowed' => bool, 'reason' => string, 'perm' => array|null, 'classes' => array, 'can_publish_immediately' => bool]
     */
    public static function resolveTeacherCapabilities(array $teacher, string $roleKey): array
    {
        $cfg = ActivitySetting::get();
        if ((int)$cfg['is_module_enabled'] !== 1) {
            return ['allowed' => false, 'reason' => 'Live School Activities is currently disabled by the school administrator.', 'perm' => null, 'classes' => [], 'can_publish_immediately' => false];
        }

        $tid = (int)$teacher['id'];
        $perm = self::getTeacherPermission($tid);
        if (!$perm || (int)$perm['is_enabled'] !== 1) {
            return ['allowed' => false, 'reason' => 'You do not have Live Activities permission enabled. Ask an administrator to grant access.', 'perm' => $perm, 'classes' => [], 'can_publish_immediately' => false];
        }

        // Gather eligible classes: explicit teacher-class grants UNION teacher's assigned scoped classes, intersected with class-level enabled status
        $explicitClasses = Database::fetchAll("
            SELECT c.*, acp.allow_entire_class_sharing as class_entire_ok, acp.allow_pictures as class_pics_ok, acp.allow_videos as class_vids_ok
            FROM activity_class_permissions acp
            JOIN classes c ON c.id = acp.class_id
            LEFT JOIN activity_class_permissions global_cp ON global_cp.class_id = c.id AND global_cp.teacher_id IS NULL
            WHERE acp.teacher_id = ? AND acp.is_enabled = 1 AND c.is_active = 1
              AND COALESCE(global_cp.is_enabled, 1) = 1
            ORDER BY c.sort_order ASC
        ", [$tid]);

        $byId = [];
        foreach ($explicitClasses as $ec) {
            $byId[(int)$ec['id']] = $ec;
        }

        // Also include teacher's assigned classes (if teacher doesn't restrict solely to explicit overrides or has assigned_class_id / teacher_subjects)
        $hasExplicitRows = (int)Database::fetchColumn("SELECT COUNT(*) FROM activity_class_permissions WHERE teacher_id = ?", [$tid]) > 0;
        if (!$hasExplicitRows) {
            $scoped = Teacher::getScopedClasses($teacher, $roleKey);
            foreach ($scoped as $sc) {
                $cid = (int)$sc['id'];
                $gcp = Database::fetchOne("SELECT * FROM activity_class_permissions WHERE class_id = ? AND teacher_id IS NULL", [$cid]);
                if ($gcp && (int)$gcp['is_enabled'] !== 1) {
                    continue;
                }
                $sc['class_entire_ok'] = $gcp ? (int)$gcp['allow_entire_class_sharing'] : 1;
                $sc['class_pics_ok'] = $gcp ? (int)$gcp['allow_pictures'] : 1;
                $sc['class_vids_ok'] = $gcp ? (int)$gcp['allow_videos'] : 1;
                $byId[$cid] = $sc;
            }
        }

        $classes = array_values($byId);
        if (empty($classes)) {
            return ['allowed' => false, 'reason' => 'No active permitted classes are linked to your Live Activities permission.', 'perm' => $perm, 'classes' => [], 'can_publish_immediately' => false];
        }

        $mode = $cfg['default_publication_mode'] ?? 'ADMIN_APPROVAL';
        $canImmediate = false;
        if ($mode === 'AUTOMATIC') {
            $canImmediate = ((int)$perm['requires_admin_approval'] === 0 || (int)$perm['can_publish_immediately'] === 1);
            // If admin left default requires_admin_approval=1 for a specific teacher, respect it unless overridden
            if ((int)$perm['requires_admin_approval'] === 0) {
                $canImmediate = true;
            }
        } elseif ($mode === 'RESTRICTED') {
            $canImmediate = ((int)$perm['can_publish_immediately'] === 1 && (int)$perm['requires_admin_approval'] === 0);
        } else {
            // ADMIN_APPROVAL: Every teacher post must be approved by an admin before parents view it
            $canImmediate = false;
        }

        return [
            'allowed'                  => true,
            'reason'                   => '',
            'perm'                     => $perm,
            'classes'                  => $classes,
            'can_upload_pictures'      => ((int)$cfg['allow_pictures'] === 1 && (int)$perm['can_upload_pictures'] === 1),
            'can_upload_videos'        => ((int)$cfg['allow_videos'] === 1 && (int)$perm['can_upload_videos'] === 1),
            'can_share_entire_class'   => ((int)$perm['can_share_entire_class'] === 1),
            'can_publish_immediately'  => $canImmediate,
            'can_reply_comments'       => ((int)$cfg['enable_teacher_replies'] === 1 && (int)$perm['can_reply_comments'] === 1),
            'publication_mode'         => $mode,
        ];
    }

    public static function canTeacherAccessClass(array $teacher, string $roleKey, int $classId): ?array
    {
        $cap = self::resolveTeacherCapabilities($teacher, $roleKey);
        if (!$cap['allowed']) return null;
        foreach ($cap['classes'] as $cl) {
            if ((int)$cl['id'] === $classId) {
                return ['capabilities' => $cap, 'class' => $cl];
            }
        }
        return null;
    }

    public static function getTeacherUploadHistory(int $teacherId, int $limit = 30): array
    {
        return Database::fetchAll("
            SELECT sap.*, c.name as class_name, c.nickname as class_nickname,
                   ac.name as category_name,
                   (SELECT COUNT(*) FROM school_activity_media sam WHERE sam.post_id = sap.id AND sam.media_type = 'image' AND sam.status = 'active') as image_count,
                   (SELECT COUNT(*) FROM school_activity_media sam WHERE sam.post_id = sap.id AND sam.media_type = 'video' AND sam.status = 'active') as video_count
            FROM school_activity_posts sap
            JOIN classes c ON c.id = sap.class_id
            JOIN activity_categories ac ON ac.id = sap.category_id
            WHERE sap.teacher_id = ?
            ORDER BY sap.created_at DESC
            LIMIT {$limit}
        ", [$teacherId]);
    }
}
