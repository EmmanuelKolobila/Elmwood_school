<?php
/**
 * Live School Activity Posts, Workflow, Gallery, Comments, Reactions & Parent Feed Model
 * Elmwood International School
 */

declare(strict_types=1);

namespace App\Models;

use App\Helpers\Database;
use App\Helpers\MediaStorageHelper;

class LiveActivityPost
{
    public const STATUS_META = [
        'DRAFT'            => ['label' => 'Draft',            'badge' => 'secondary'],
        'PENDING_APPROVAL' => ['label' => 'Pending Approval', 'badge' => 'warning text-dark'],
        'PUBLISHED'        => ['label' => 'Published',        'badge' => 'success'],
        'RETURNED'         => ['label' => 'Needs Revision',   'badge' => 'info text-dark'],
        'REJECTED'         => ['label' => 'Rejected',         'badge' => 'danger'],
        'ARCHIVED'         => ['label' => 'Archived',         'badge' => 'dark'],
    ];

    /**
     * Create a new activity post (DRAFT)
     */
    public static function createDraft(array $data, int $teacherId, int $userId): array
    {
        $title = trim((string)($data['title'] ?? ''));
        $desc = trim((string)($data['description'] ?? ''));
        $classId = (int)($data['class_id'] ?? 0);
        $catId = (int)($data['category_id'] ?? 0);
        $yearId = (int)($data['academic_year_id'] ?? 0);
        $termId = (int)($data['term_id'] ?? 0);
        $date = !empty($data['activity_date']) ? $data['activity_date'] : date('Y-m-d');
        $shareScope = ($data['share_scope'] ?? 'selected_students') === 'entire_class' ? 'entire_class' : 'selected_students';
        $note = trim((string)($data['teacher_note'] ?? ''));

        if ($title === '' || $desc === '' || $classId <= 0 || $catId <= 0 || $yearId <= 0 || $termId <= 0) {
            return ['success' => false, 'message' => 'Title, description, category, academic period, and class are required.'];
        }

        $code = 'ACT-' . date('Ymd') . '-' . strtoupper(bin2hex(random_bytes(3)));
        Database::query("
            INSERT INTO school_activity_posts
            (post_code, title, description, teacher_note, category_id, academic_year_id, term_id,
             class_id, teacher_id, created_by_user_id, activity_date, share_scope, status, created_at, updated_at)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'DRAFT', NOW(), NOW())
        ", [
            $code, $title, $desc, $note ?: null, $catId, $yearId, $termId,
            $classId, $teacherId > 0 ? $teacherId : null, $userId, $date, $shareScope
        ]);

        $postId = (int)Database::lastInsertId();

        MediaAuditLog::record('activity_post_created', 'school_activity_post', (string)$postId, [
            'actor_user_id' => $userId,
            'post_id'       => $postId,
            'class_id'      => $classId,
            'summary'       => "Created draft activity post '{$title}' ({$code})",
        ]);

        return ['success' => true, 'id' => $postId, 'post_code' => $code];
    }

    /**
     * Sync student assignments to a post, verifying every student belongs to the post's class
     * Prevents duplicate assignments and cross-class assignment leaks
     */
    public static function syncStudentAssignments(int $postId, int $classId, array $studentIds, string $shareScope): array
    {
        if ($shareScope === 'entire_class') {
            $classStudents = Database::fetchAll("SELECT id FROM students WHERE current_class_id = ? AND status = 'Active'", [$classId]);
            $studentIds = array_map(fn($r) => (int)$r['id'], $classStudents);
        } else {
            $studentIds = array_values(array_unique(array_filter(array_map('intval', $studentIds), fn($id) => $id > 0)));
            if (!empty($studentIds)) {
                $ph = implode(',', array_fill(0, count($studentIds), '?'));
                $validRows = Database::fetchAll("SELECT id FROM students WHERE id IN ({$ph}) AND current_class_id = ? AND status = 'Active'", array_merge($studentIds, [$classId]));
                $validIds = array_map(fn($r) => (int)$r['id'], $validRows);
                if (count($validIds) !== count($studentIds)) {
                    return ['success' => false, 'message' => 'One or more selected students do not belong to this assigned class.'];
                }
                $studentIds = $validIds;
            }
        }

        if (empty($studentIds)) {
            return ['success' => false, 'message' => 'Select at least one active student in this class.'];
        }

        $db = Database::getConnection();
        $db->beginTransaction();
        try {
            $db->prepare("DELETE FROM activity_student_assignments WHERE post_id = ?")->execute([$postId]);
            $ins = $db->prepare("
                INSERT INTO activity_student_assignments
                (post_id, student_id, consent_verified_at, consent_status_snapshot, is_excluded_due_to_consent, created_at)
                VALUES (?, ?, NOW(), ?, 0, NOW())
                ON DUPLICATE KEY UPDATE
                    consent_verified_at = NOW(),
                    consent_status_snapshot = VALUES(consent_status_snapshot)
            ");
            foreach ($studentIds as $sid) {
                $consent = StudentMediaConsent::getForStudent($sid);
                $ins->execute([$postId, $sid, $consent['consent_status']]);
            }
            $db->commit();
            return ['success' => true, 'student_ids' => $studentIds];
        } catch (\Throwable $e) {
            $db->rollBack();
            return ['success' => false, 'message' => $e->getMessage()];
        }
    }

    /**
     * Attach uploaded media row to post
     */
    public static function attachMedia(int $postId, array $stored, int $userId, ?int $teacherId, ?string $caption = null, ?int $durationSec = null): int
    {
        $maxSort = (int)Database::fetchColumn("SELECT COALESCE(MAX(sort_order), 0) FROM school_activity_media WHERE post_id = ?", [$postId]);
        Database::query("
            INSERT INTO school_activity_media
            (post_id, uploaded_by_user_id, uploaded_by_teacher_id, media_type, storage_path, thumbnail_path,
             original_filename, mime_type, file_size_bytes, duration_seconds, width, height, caption,
             processing_status, status, sort_order, created_at, updated_at)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'active', ?, NOW(), NOW())
        ", [
            $postId, $userId, $teacherId,
            $stored['media_type'], $stored['storage_path'], $stored['thumbnail_path'],
            $stored['original_filename'], $stored['mime_type'], $stored['file_size_bytes'],
            $durationSec, $stored['width'], $stored['height'],
            $caption ?: null, $stored['processing_status'], $maxSort + 1
        ]);

        $mediaId = (int)Database::lastInsertId();
        MediaAuditLog::record('activity_media_uploaded', 'school_activity_media', (string)$mediaId, [
            'actor_user_id' => $userId,
            'post_id'       => $postId,
            'media_id'      => $mediaId,
            'summary'       => "Uploaded {$stored['media_type']} ({$stored['original_filename']}, " . MediaStorageHelper::formatBytes((int)$stored['file_size_bytes']) . ")",
        ]);
        return $mediaId;
    }

    /**
     * Submit or immediately publish a post, strictly verifying teacher permissions & student consent
     */
    public static function submitOrPublish(
        int $postId,
        bool $requestImmediatePublish,
        array $teacherCap,
        int $actorUserId,
        string $actorRole,
        bool $isAdminBypass = false
    ): array {
        $post = self::find($postId);
        if (!$post) {
            return ['success' => false, 'message' => 'Activity post not found.'];
        }

        $activeMedia = array_values(array_filter($post['media'], fn($m) => $m['status'] === 'active'));
        $imgCount = count(array_filter($activeMedia, fn($m) => $m['media_type'] === 'image'));
        $vidCount = count(array_filter($activeMedia, fn($m) => $m['media_type'] === 'video'));

        $cfg = ActivitySetting::get();
        if (!$isAdminBypass) {
            if ($imgCount > (int)$cfg['max_pictures_per_post']) {
                return ['success' => false, 'message' => "Exceeded maximum {$cfg['max_pictures_per_post']} pictures per post."];
            }
            if ($vidCount > (int)$cfg['max_videos_per_post']) {
                return ['success' => false, 'message' => "Exceeded maximum {$cfg['max_videos_per_post']} videos per post."];
            }
        }

        $studentIds = array_map(fn($s) => (int)$s['student_id'], $post['students']);
        if (empty($studentIds)) {
            return ['success' => false, 'message' => 'At least one student must be assigned to this activity post.'];
        }

        $isGroup = $post['share_scope'] === 'entire_class' || count($studentIds) > 1;
        $hasImages = $imgCount > 0;
        $hasVideos = $vidCount > 0;

        // STRICT CHILD PRIVACY CHECK: verify consent for all tagged students!
        $consentCheck = StudentMediaConsent::evaluateStudentsForActivity($studentIds, $hasImages, $hasVideos, $isGroup);
        if (!$consentCheck['all_eligible']) {
            $blockedNames = array_map(fn($b) => $b['name'] . ' (' . implode(', ', $b['reasons']) . ')', array_slice($consentCheck['blocked'], 0, 5));
            MediaAuditLog::record('consent_check_blocked', 'school_activity_post', (string)$postId, [
                'actor_user_id' => $actorUserId,
                'actor_role'    => $actorRole,
                'post_id'       => $postId,
                'class_id'      => (int)$post['class_id'],
                'summary'       => 'Blocked submission/publication due to missing or declined student consent: ' . implode('; ', $blockedNames),
            ]);
            return [
                'success'          => false,
                'consent_blocked'  => $consentCheck['blocked'],
                'message'          => 'Cannot proceed due to student media consent restrictions: ' . implode(' | ', $blockedNames),
            ];
        }

        $canPublishNow = $isAdminBypass || ($requestImmediatePublish && !empty($teacherCap['can_publish_immediately']));
        $targetStatus = $canPublishNow ? 'PUBLISHED' : 'PENDING_APPROVAL';
        $oldStatus = $post['status'];

        $db = Database::getConnection();
        $db->beginTransaction();
        try {
            if ($targetStatus === 'PUBLISHED') {
                $db->prepare("
                    UPDATE school_activity_posts
                    SET status = 'PUBLISHED', submitted_at = COALESCE(submitted_at, NOW()),
                        reviewed_by_user_id = ?, reviewed_at = NOW(), published_at = NOW(), updated_at = NOW()
                    WHERE id = ?
                ")->execute([$actorUserId, $postId]);
            } else {
                $db->prepare("
                    UPDATE school_activity_posts
                    SET status = 'PENDING_APPROVAL', submitted_at = NOW(), updated_at = NOW()
                    WHERE id = ?
                ")->execute([$postId]);
            }

            $db->prepare("
                INSERT INTO activity_approvals (post_id, from_status, to_status, action, actor_user_id, actor_role, notes, created_at)
                VALUES (?, ?, ?, ?, ?, ?, ?, NOW())
            ")->execute([$postId, $oldStatus, $targetStatus, $canPublishNow ? 'publish' : 'submit_for_approval', $actorUserId, $actorRole, 'Consent verified for all tagged students']);

            $db->commit();
        } catch (\Throwable $e) {
            $db->rollBack();
            return ['success' => false, 'message' => $e->getMessage()];
        }

        MediaAuditLog::record($canPublishNow ? 'activity_post_published' : 'activity_post_submitted', 'school_activity_post', (string)$postId, [
            'actor_user_id' => $actorUserId,
            'actor_role'    => $actorRole,
            'post_id'       => $postId,
            'class_id'      => (int)$post['class_id'],
            'summary'       => "{$post['title']} moved from {$oldStatus} to {$targetStatus}",
        ]);

        if ($targetStatus === 'PUBLISHED') {
            self::notifyParentsOfPost($postId);
        } else {
            Notification::sendToRoles(
                ['super_admin', 'principal', 'head_teacher'],
                'Activity Post Awaiting Approval',
                "New activity post \"{$post['title']}\" requires review before parent publication.",
                'info',
                'fa-camera',
                '/admin/live-activities/approvals'
            );
        }

        return ['success' => true, 'status' => $targetStatus];
    }

    /**
     * Admin Moderation Decision (approve, reject, return, archive, restore, toggle_featured)
     */
    public static function moderate(int $postId, string $action, int $adminUserId, string $actorRole, ?string $notes = null): array
    {
        $post = self::find($postId);
        if (!$post) return ['success' => false, 'message' => 'Post not found.'];
        $oldStatus = $post['status'];

        if ($action === 'approve') {
            $studentIds = array_map(fn($s) => (int)$s['student_id'], $post['students']);
            $activeMedia = array_filter($post['media'], fn($m) => $m['status'] === 'active');
            $hasImages = count(array_filter($activeMedia, fn($m) => $m['media_type'] === 'image')) > 0;
            $hasVideos = count(array_filter($activeMedia, fn($m) => $m['media_type'] === 'video')) > 0;
            $isGroup = $post['share_scope'] === 'entire_class' || count($studentIds) > 1;
            $check = StudentMediaConsent::evaluateStudentsForActivity($studentIds, $hasImages, $hasVideos, $isGroup);
            if (!$check['all_eligible']) {
                $blockedNames = array_map(fn($b) => $b['name'] . ' (' . implode(', ', $b['reasons']) . ')', $check['blocked']);
                return ['success' => false, 'message' => 'Cannot approve & publish: consent check failed for ' . implode('; ', $blockedNames)];
            }

            Database::query("
                UPDATE school_activity_posts
                SET status = 'PUBLISHED', admin_notes = COALESCE(?, admin_notes),
                    reviewed_by_user_id = ?, reviewed_at = NOW(), published_at = NOW(), updated_at = NOW()
                WHERE id = ?
            ", [$notes ?: null, $adminUserId, $postId]);
            $newStatus = 'PUBLISHED';
        } elseif ($action === 'reject') {
            Database::query("
                UPDATE school_activity_posts
                SET status = 'REJECTED', rejection_reason = ?, admin_notes = ?,
                    reviewed_by_user_id = ?, reviewed_at = NOW(), updated_at = NOW()
                WHERE id = ?
            ", [$notes ?: 'Rejected by administrator', $notes ?: null, $adminUserId, $postId]);
            $newStatus = 'REJECTED';
        } elseif ($action === 'return') {
            Database::query("
                UPDATE school_activity_posts
                SET status = 'RETURNED', admin_notes = ?, reviewed_by_user_id = ?, reviewed_at = NOW(), updated_at = NOW()
                WHERE id = ?
            ", [$notes ?: 'Please revise and resubmit', $adminUserId, $postId]);
            $newStatus = 'RETURNED';
        } elseif ($action === 'archive') {
            Database::query("UPDATE school_activity_posts SET status = 'ARCHIVED', archived_at = NOW(), updated_at = NOW() WHERE id = ?", [$postId]);
            $newStatus = 'ARCHIVED';
        } elseif ($action === 'restore') {
            $newStatus = !empty($post['published_at']) ? 'PUBLISHED' : 'DRAFT';
            Database::query("UPDATE school_activity_posts SET status = ?, archived_at = NULL, updated_at = NOW() WHERE id = ?", [$newStatus, $postId]);
        } else {
            return ['success' => false, 'message' => 'Invalid moderation action.'];
        }

        Database::query("
            INSERT INTO activity_approvals (post_id, from_status, to_status, action, actor_user_id, actor_role, notes, created_at)
            VALUES (?, ?, ?, ?, ?, ?, ?, NOW())
        ", [$postId, $oldStatus, $newStatus, $action, $adminUserId, $actorRole, $notes]);

        MediaAuditLog::record('activity_moderation_' . $action, 'school_activity_post', (string)$postId, [
            'actor_user_id' => $adminUserId,
            'actor_role'    => $actorRole,
            'post_id'       => $postId,
            'class_id'      => (int)$post['class_id'],
            'summary'       => "Admin {$action}: {$post['title']} ({$oldStatus} -> {$newStatus})",
        ]);

        if ($action === 'approve') {
            self::notifyParentsOfPost($postId);
        } elseif (in_array($action, ['reject', 'return'], true) && !empty($post['created_by_user_id'])) {
            Notification::sendToUser(
                (int)$post['created_by_user_id'],
                $action === 'reject' ? 'Activity Post Rejected' : 'Activity Post Returned for Corrections',
                "Your post \"{$post['title']}\" was marked {$newStatus}. Note: " . ($notes ?: 'See Live Activities Portal'),
                $action === 'reject' ? 'warning' : 'info',
                'fa-camera',
                '/teacher/live-activities'
            );
        }

        return ['success' => true, 'status' => $newStatus];
    }

    /**
     * Notify eligible parents whose linked child is tagged in a published post (duplicate-safe via notified_at)
     */
    public static function notifyParentsOfPost(int $postId): int
    {
        $cfg = ActivitySetting::get();
        if ((int)($cfg['notify_on_publish'] ?? 1) !== 1) {
            return 0;
        }

        $post = Database::fetchOne("SELECT * FROM school_activity_posts WHERE id = ? AND status = 'PUBLISHED'", [$postId]);
        if (!$post) return 0;

        $rows = Database::fetchAll("
            SELECT asa.id as assign_id, asa.student_id, s.first_name as student_first, s.last_name as student_last,
                   p.user_id as parent_user_id
            FROM activity_student_assignments asa
            JOIN students s ON s.id = asa.student_id
            JOIN student_parents sp ON sp.student_id = s.id
            JOIN parents p ON p.id = sp.parent_id
            JOIN student_media_consents smc ON smc.student_id = s.id AND smc.consent_status = 'Granted'
            WHERE asa.post_id = ? AND asa.is_excluded_due_to_consent = 0 AND asa.notified_at IS NULL
        ", [$postId]);

        $sentMap = [];
        $sentCount = 0;
        $shortDesc = mb_strimwidth(strip_tags($post['description']), 0, 110, '...');

        foreach ($rows as $r) {
            $uid = (int)$r['parent_user_id'];
            $sid = (int)$r['student_id'];
            $key = $uid . ':' . $sid;
            if (isset($sentMap[$key])) continue;
            $sentMap[$key] = true;

            Notification::sendToUser(
                $uid,
                "New School Activity: {$post['title']}",
                "{$r['student_first']} {$r['student_last']} ({$post['activity_date']}): {$shortDesc}",
                'success',
                'fa-camera-retro',
                '/parent/live-activities?child_id=' . $sid . '&post_id=' . $postId
            );

            Database::query("UPDATE activity_student_assignments SET notified_at = NOW() WHERE id = ?", [(int)$r['assign_id']]);
            $sentCount++;
        }

        return $sentCount;
    }

    /**
     * Admin Media Moderation: remove / archive / restore individual media item without breaking the post
     */
    public static function moderateMedia(int $mediaId, string $newStatus, int $adminUserId, string $reason = ''): bool
    {
        $media = Database::fetchOne("SELECT * FROM school_activity_media WHERE id = ?", [$mediaId]);
        if (!$media) return false;
        if (!in_array($newStatus, ['active', 'archived', 'removed'], true)) return false;

        if ($newStatus === 'removed') {
            Database::query("
                UPDATE school_activity_media
                SET status = 'removed', processing_status = 'removed',
                    removal_reason = ?, removed_by_user_id = ?, removed_at = NOW(), updated_at = NOW()
                WHERE id = ?
            ", [$reason ?: 'Removed by administrator', $adminUserId, $mediaId]);
        } else {
            Database::query("
                UPDATE school_activity_media
                SET status = ?, updated_at = NOW()
                WHERE id = ?
            ", [$newStatus, $mediaId]);
        }

        MediaAuditLog::record('activity_media_' . $newStatus, 'school_activity_media', (string)$mediaId, [
            'actor_user_id' => $adminUserId,
            'post_id'       => (int)$media['post_id'],
            'media_id'      => $mediaId,
            'summary'       => "Media #{$mediaId} marked '{$newStatus}'" . ($reason ? ": {$reason}" : ''),
        ]);
        return true;
    }

    public static function find(int $postId): ?array
    {
        $post = Database::fetchOne("
            SELECT sap.*,
                   ac.name as category_name, ac.icon as category_icon, ac.color_hex as category_color,
                   c.name as class_name, c.nickname as class_nickname,
                   ay.name as year_name, at.name as term_name,
                   u.first_name as creator_first, u.last_name as creator_last,
                   ru.first_name as reviewer_first, ru.last_name as reviewer_last
            FROM school_activity_posts sap
            JOIN activity_categories ac ON ac.id = sap.category_id
            JOIN classes c ON c.id = sap.class_id
            JOIN academic_years ay ON ay.id = sap.academic_year_id
            JOIN academic_terms at ON at.id = sap.term_id
            JOIN users u ON u.id = sap.created_by_user_id
            LEFT JOIN users ru ON ru.id = sap.reviewed_by_user_id
            WHERE sap.id = ?
            LIMIT 1
        ", [$postId]);

        if (!$post) return null;

        $post['media'] = Database::fetchAll("
            SELECT * FROM school_activity_media
            WHERE post_id = ?
            ORDER BY sort_order ASC, id ASC
        ", [$postId]);

        $post['students'] = Database::fetchAll("
            SELECT asa.*, s.student_id as student_code, s.first_name, s.last_name,
                   COALESCE(smc.consent_status, 'Pending') as live_consent_status,
                   smc.allow_photos, smc.allow_videos, smc.allow_class_group_media, smc.allow_individual_media
            FROM activity_student_assignments asa
            JOIN students s ON s.id = asa.student_id
            LEFT JOIN student_media_consents smc ON smc.student_id = s.id
            WHERE asa.post_id = ?
            ORDER BY s.first_name ASC, s.last_name ASC
        ", [$postId]);

        return $post;
    }

    public static function listForAdmin(array $filters = []): array
    {
        $where = ['1=1'];
        $params = [];

        if (!empty($filters['status'])) {
            $where[] = 'sap.status = ?';
            $params[] = $filters['status'];
        }
        if (!empty($filters['academic_year_id'])) {
            $where[] = 'sap.academic_year_id = ?';
            $params[] = (int)$filters['academic_year_id'];
        }
        if (!empty($filters['term_id'])) {
            $where[] = 'sap.term_id = ?';
            $params[] = (int)$filters['term_id'];
        }
        if (!empty($filters['class_id'])) {
            $where[] = 'sap.class_id = ?';
            $params[] = (int)$filters['class_id'];
        }
        if (!empty($filters['category_id'])) {
            $where[] = 'sap.category_id = ?';
            $params[] = (int)$filters['category_id'];
        }
        if (!empty($filters['teacher_id'])) {
            $where[] = 'sap.teacher_id = ?';
            $params[] = (int)$filters['teacher_id'];
        }
        if (!empty($filters['date_from'])) {
            $where[] = 'sap.activity_date >= ?';
            $params[] = $filters['date_from'];
        }
        if (!empty($filters['date_to'])) {
            $where[] = 'sap.activity_date <= ?';
            $params[] = $filters['date_to'];
        }
        if (!empty($filters['search'])) {
            $q = '%' . trim($filters['search']) . '%';
            $where[] = '(sap.title LIKE ? OR sap.description LIKE ? OR sap.post_code LIKE ?)';
            array_push($params, $q, $q, $q);
        }

        $whereSql = implode(' AND ', $where);
        $posts = Database::fetchAll("
            SELECT sap.*,
                   ac.name as category_name, ac.icon as category_icon, ac.color_hex as category_color,
                   c.name as class_name, c.nickname as class_nickname,
                   ay.name as year_name, at.name as term_name,
                   u.first_name as creator_first, u.last_name as creator_last,
                   (SELECT COUNT(*) FROM school_activity_media sam WHERE sam.post_id = sap.id AND sam.media_type = 'image' AND sam.status = 'active') as image_count,
                   (SELECT COUNT(*) FROM school_activity_media sam WHERE sam.post_id = sap.id AND sam.media_type = 'video' AND sam.status = 'active') as video_count,
                   (SELECT COUNT(*) FROM activity_student_assignments asa WHERE asa.post_id = sap.id) as student_count,
                   (SELECT COUNT(*) FROM activity_views av WHERE av.post_id = sap.id) as view_count
            FROM school_activity_posts sap
            JOIN activity_categories ac ON ac.id = sap.category_id
            JOIN classes c ON c.id = sap.class_id
            JOIN academic_years ay ON ay.id = sap.academic_year_id
            JOIN academic_terms at ON at.id = sap.term_id
            JOIN users u ON u.id = sap.created_by_user_id
            WHERE {$whereSql}
            ORDER BY sap.created_at DESC
        ", $params);

        foreach ($posts as &$p) {
            $p['media'] = Database::fetchAll("SELECT * FROM school_activity_media WHERE post_id = ? AND status != 'removed' ORDER BY sort_order ASC, id ASC", [(int)$p['id']]);
            $p['students'] = Database::fetchAll("
                SELECT asa.student_id, s.student_id as student_code, s.first_name, s.last_name,
                       COALESCE(smc.consent_status, 'Pending') as live_consent_status
                FROM activity_student_assignments asa
                JOIN students s ON s.id = asa.student_id
                LEFT JOIN student_media_consents smc ON smc.student_id = s.id
                WHERE asa.post_id = ?
            ", [(int)$p['id']]);
        }
        unset($p);
        return $posts;
    }

    /**
     * Secure Parent Portal Live Feed:
     * - Strictly checks parent -> linked student IDs
     * - Only PUBLISHED posts
     * - Only students with active 'Granted' media consent (and non-excluded assignment)
     * - Automatically filters out removed/archived media & checks group/photo/video consent flags per media item
     */
    public static function getParentFeed(int $parentId, array $linkedStudentIds, array $filters = []): array
    {
        if (empty($linkedStudentIds) || !ActivitySetting::isEnabled()) {
            return [];
        }

        $targetStudentIds = !empty($filters['student_id'])
            ? array_intersect([(int)$filters['student_id']], $linkedStudentIds)
            : $linkedStudentIds;

        if (empty($targetStudentIds)) {
            return [];
        }

        $ph = implode(',', array_fill(0, count($targetStudentIds), '?'));
        $where = [
            "sap.status = 'PUBLISHED'",
            "asa.student_id IN ({$ph})",
            "asa.is_excluded_due_to_consent = 0",
            "smc.consent_status = 'Granted'",
        ];
        $params = $targetStudentIds;

        if (!empty($filters['academic_year_id'])) {
            $where[] = 'sap.academic_year_id = ?';
            $params[] = (int)$filters['academic_year_id'];
        }
        if (!empty($filters['term_id'])) {
            $where[] = 'sap.term_id = ?';
            $params[] = (int)$filters['term_id'];
        }
        if (!empty($filters['category_id'])) {
            $where[] = 'sap.category_id = ?';
            $params[] = (int)$filters['category_id'];
        }

        $whereSql = implode(' AND ', $where);
        $posts = Database::fetchAll("
            SELECT DISTINCT sap.*,
                   ac.name as category_name, ac.icon as category_icon, ac.color_hex as category_color,
                   c.name as class_name, c.nickname as class_nickname,
                   ay.name as year_name, at.name as term_name,
                   u.first_name as creator_first, u.last_name as creator_last
            FROM school_activity_posts sap
            JOIN activity_student_assignments asa ON asa.post_id = sap.id
            JOIN student_media_consents smc ON smc.student_id = asa.student_id
            JOIN activity_categories ac ON ac.id = sap.category_id
            JOIN classes c ON c.id = sap.class_id
            JOIN academic_years ay ON ay.id = sap.academic_year_id
            JOIN academic_terms at ON at.id = sap.term_id
            JOIN users u ON u.id = sap.created_by_user_id
            WHERE {$whereSql}
            ORDER BY sap.is_featured DESC, sap.activity_date DESC, sap.published_at DESC
        ", $params);

        $visiblePosts = [];
        foreach ($posts as $post) {
            $pid = (int)$post['id'];

            // Determine which of this parent's children are tagged & currently consented on this post
            $taggedLinked = Database::fetchAll("
                SELECT s.id as student_id, s.first_name, s.last_name,
                       smc.allow_photos, smc.allow_videos, smc.allow_class_group_media, smc.allow_individual_media
                FROM activity_student_assignments asa
                JOIN students s ON s.id = asa.student_id
                JOIN student_media_consents smc ON smc.student_id = s.id
                WHERE asa.post_id = ? AND asa.student_id IN ({$ph})
                  AND asa.is_excluded_due_to_consent = 0 AND smc.consent_status = 'Granted'
            ", array_merge([$pid], $targetStudentIds));

            if (empty($taggedLinked)) {
                continue;
            }

            $totalTaggedCount = (int)Database::fetchColumn("SELECT COUNT(*) FROM activity_student_assignments WHERE post_id = ?", [$pid]);
            $isGroup = $post['share_scope'] === 'entire_class' || $totalTaggedCount > 1;

            // Check photo/video permissions across tagged linked child(ren)
            $allowPhotos = false;
            $allowVideos = false;
            $childNames = [];
            foreach ($taggedLinked as $tl) {
                $scopeOk = $isGroup ? ((int)$tl['allow_class_group_media'] === 1) : ((int)$tl['allow_individual_media'] === 1);
                if (!$scopeOk) continue;
                $childNames[] = $tl['first_name'] . ' ' . $tl['last_name'];
                if ((int)$tl['allow_photos'] === 1) $allowPhotos = true;
                if ((int)$tl['allow_videos'] === 1) $allowVideos = true;
            }
            if (empty($childNames)) {
                continue;
            }

            $allMedia = Database::fetchAll("
                SELECT * FROM school_activity_media
                WHERE post_id = ? AND status = 'active'
                ORDER BY sort_order ASC, id ASC
            ", [$pid]);

            $filteredMedia = array_values(array_filter($allMedia, function ($m) use ($allowPhotos, $allowVideos) {
                return ($m['media_type'] === 'image' && $allowPhotos) || ($m['media_type'] === 'video' && $allowVideos);
            }));

            // Skip empty posts if admin removed all media (unless post has none originally and admin left announcement text; or requirement 24.22: parent view reflects removal!)
            $post['media'] = $filteredMedia;
            $post['matched_children_names'] = $childNames;
            $post['comments'] = self::getPostComments($pid, true);
            $post['reactions'] = self::getReactionSummary($pid);
            $visiblePosts[] = $post;
        }

        return $visiblePosts;
    }

    /**
     * Server-side media authorization gate for /live-activities/media/{id}
     */
    public static function authorizeMediaAccess(int $mediaId, array $user, string $roleKey): ?array
    {
        $media = Database::fetchOne("
            SELECT sam.*, sap.status as post_status, sap.teacher_id as post_teacher_id,
                   sap.class_id, sap.share_scope
            FROM school_activity_media sam
            JOIN school_activity_posts sap ON sap.id = sam.post_id
            WHERE sam.id = ?
            LIMIT 1
        ", [$mediaId]);

        if (!$media) return null;

        // Admins & school leadership always allowed (even on archived/pending posts for moderation)
        if (in_array($roleKey, ['super_admin', 'admin', 'principal', 'head_teacher'], true)) {
            return $media;
        }

        if ($media['status'] !== 'active') {
            return null;
        }

        if (!ActivitySetting::isEnabled()) {
            return null;
        }

        // Teachers can view media on posts in their permitted classes or created by them
        if (in_array($roleKey, ['lead_teacher', 'primary_coordinator', 'eyfs_head', 'class_teacher', 'subject_teacher', 'teaching_assistant'], true)) {
            $teacher = Teacher::findByUserId((int)$user['id']);
            if ($teacher && ((int)$media['uploaded_by_user_id'] === (int)$user['id'] || ActivityPermission::canTeacherAccessClass($teacher, $roleKey, (int)$media['class_id']) !== null)) {
                return $media;
            }
            return null;
        }

        // Parents: STRICT verification of PUBLISHED post + linked child + active Granted consent + matching media type
        if ($roleKey === 'parent') {
            if ($media['post_status'] !== 'PUBLISHED') {
                return null;
            }
            $parent = ParentModel::findByUserId((int)$user['id']);
            if (!$parent || empty($parent['children'])) {
                return null;
            }
            $childIds = array_map(fn($c) => (int)$c['id'], $parent['children']);
            $ph = implode(',', array_fill(0, count($childIds), '?'));
            $totalTagged = (int)Database::fetchColumn("SELECT COUNT(*) FROM activity_student_assignments WHERE post_id = ?", [(int)$media['post_id']]);
            $isGroup = $media['share_scope'] === 'entire_class' || $totalTagged > 1;

            $typeCol = $media['media_type'] === 'video' ? 'smc.allow_videos' : 'smc.allow_photos';
            $scopeCol = $isGroup ? 'smc.allow_class_group_media' : 'smc.allow_individual_media';

            $match = Database::fetchOne("
                SELECT asa.student_id
                FROM activity_student_assignments asa
                JOIN student_media_consents smc ON smc.student_id = asa.student_id
                WHERE asa.post_id = ? AND asa.student_id IN ({$ph})
                  AND asa.is_excluded_due_to_consent = 0
                  AND smc.consent_status = 'Granted'
                  AND {$typeCol} = 1 AND {$scopeCol} = 1
                LIMIT 1
            ", array_merge([(int)$media['post_id']], $childIds));

            return $match ? $media : null;
        }

        return null;
    }

    public static function recordView(int $postId, ?int $mediaId, int $userId, ?int $parentId = null, ?int $studentId = null, string $viewType = 'post_view'): void
    {
        try {
            Database::query("
                INSERT INTO activity_views (post_id, media_id, user_id, parent_id, student_id, view_type, ip_address, created_at)
                VALUES (?, ?, ?, ?, ?, ?, ?, NOW())
            ", [$postId, $mediaId, $userId, $parentId, $studentId, $viewType, $_SERVER['REMOTE_ADDR'] ?? null]);
        } catch (\Throwable $e) {
            error_log('recordView error: ' . $e->getMessage());
        }
    }

    public static function getPostComments(int $postId, bool $onlyVisible = true): array
    {
        $where = $onlyVisible ? "AND ac.status = 'visible'" : "AND ac.status != 'deleted'";
        return Database::fetchAll("
            SELECT ac.*, u.first_name, u.last_name
            FROM activity_comments ac
            JOIN users u ON u.id = ac.user_id
            WHERE ac.post_id = ? {$where}
            ORDER BY ac.created_at ASC
        ", [$postId]);
    }

    public static function addComment(int $postId, int $userId, string $roleKey, string $text, ?int $parentCommentId = null): array
    {
        $cfg = ActivitySetting::get();
        if ((int)$cfg['enable_comments'] !== 1) {
            return ['success' => false, 'message' => 'Comments are disabled by school administration.'];
        }
        $clean = trim($text);
        if ($clean === '') {
            return ['success' => false, 'message' => 'Comment text cannot be empty.'];
        }
        $status = ((int)$cfg['require_comment_moderation'] === 1 && $roleKey === 'parent') ? 'pending' : 'visible';

        Database::query("
            INSERT INTO activity_comments (post_id, parent_comment_id, user_id, user_role, comment_text, status, created_at, updated_at)
            VALUES (?, ?, ?, ?, ?, ?, NOW(), NOW())
        ", [$postId, $parentCommentId, $userId, $roleKey, $clean, $status]);

        $cid = (int)Database::lastInsertId();
        MediaAuditLog::record('activity_comment_added', 'activity_comment', (string)$cid, [
            'actor_user_id' => $userId,
            'actor_role'    => $roleKey,
            'post_id'       => $postId,
            'summary'       => "Added comment on post #{$postId} (status: {$status})",
        ]);
        return ['success' => true, 'status' => $status];
    }

    public static function moderateComment(int $commentId, string $status, int $adminUserId, string $reason = ''): bool
    {
        if (!in_array($status, ['visible', 'hidden', 'deleted'], true)) return false;
        Database::query("
            UPDATE activity_comments
            SET status = ?, moderated_by_user_id = ?, moderated_at = NOW(), moderation_reason = ?, updated_at = NOW()
            WHERE id = ?
        ", [$status, $adminUserId, $reason ?: null, $commentId]);
        MediaAuditLog::record('activity_comment_moderated', 'activity_comment', (string)$commentId, [
            'actor_user_id' => $adminUserId,
            'summary'       => "Comment #{$commentId} set to '{$status}'" . ($reason ? ": {$reason}" : ''),
        ]);
        return true;
    }

    public static function toggleReaction(int $postId, int $userId, string $reactionType = 'like'): array
    {
        $cfg = ActivitySetting::get();
        if ((int)$cfg['enable_reactions'] !== 1) {
            return ['success' => false, 'message' => 'Reactions are disabled.'];
        }
        if (!in_array($reactionType, ['like', 'love', 'celebrate', 'clap'], true)) {
            $reactionType = 'like';
        }
        $existing = Database::fetchOne("SELECT * FROM activity_reactions WHERE post_id = ? AND user_id = ?", [$postId, $userId]);
        if ($existing && $existing['reaction_type'] === $reactionType) {
            Database::query("DELETE FROM activity_reactions WHERE id = ?", [(int)$existing['id']]);
            return ['success' => true, 'active' => null];
        }
        Database::query("
            INSERT INTO activity_reactions (post_id, user_id, reaction_type, created_at)
            VALUES (?, ?, ?, NOW())
            ON DUPLICATE KEY UPDATE reaction_type = VALUES(reaction_type)
        ", [$postId, $userId, $reactionType]);
        return ['success' => true, 'active' => $reactionType];
    }

    public static function getReactionSummary(int $postId): array
    {
        $rows = Database::fetchAll("SELECT reaction_type, COUNT(*) as cnt FROM activity_reactions WHERE post_id = ? GROUP BY reaction_type", [$postId]);
        $map = ['like' => 0, 'love' => 0, 'celebrate' => 0, 'clap' => 0, 'total' => 0];
        foreach ($rows as $r) {
            $map[$r['reaction_type']] = (int)$r['cnt'];
            $map['total'] += (int)$r['cnt'];
        }
        return $map;
    }

    /**
     * Admin Dashboard KPIs & Charts
     */
    public static function getDashboardAnalytics(array $filters = []): array
    {
        $where = ['1=1'];
        $params = [];
        if (!empty($filters['academic_year_id'])) { $where[] = 'sap.academic_year_id = ?'; $params[] = (int)$filters['academic_year_id']; }
        if (!empty($filters['term_id'])) { $where[] = 'sap.term_id = ?'; $params[] = (int)$filters['term_id']; }
        if (!empty($filters['class_id'])) { $where[] = 'sap.class_id = ?'; $params[] = (int)$filters['class_id']; }
        if (!empty($filters['teacher_id'])) { $where[] = 'sap.teacher_id = ?'; $params[] = (int)$filters['teacher_id']; }
        if (!empty($filters['category_id'])) { $where[] = 'sap.category_id = ?'; $params[] = (int)$filters['category_id']; }
        if (!empty($filters['status'])) { $where[] = 'sap.status = ?'; $params[] = $filters['status']; }
        if (!empty($filters['date_from'])) { $where[] = 'sap.activity_date >= ?'; $params[] = $filters['date_from']; }
        if (!empty($filters['date_to'])) { $where[] = 'sap.activity_date <= ?'; $params[] = $filters['date_to']; }

        $wSql = implode(' AND ', $where);
        $kpis = Database::fetchOne("
            SELECT COUNT(*) as total_posts,
                   COALESCE(SUM(CASE WHEN sap.status = 'PUBLISHED' THEN 1 ELSE 0 END), 0) as published_posts,
                   COALESCE(SUM(CASE WHEN sap.status = 'PENDING_APPROVAL' THEN 1 ELSE 0 END), 0) as pending_posts,
                   COALESCE(SUM(CASE WHEN sap.status = 'REJECTED' THEN 1 ELSE 0 END), 0) as rejected_posts,
                   COALESCE(SUM(CASE WHEN sap.status = 'ARCHIVED' THEN 1 ELSE 0 END), 0) as archived_posts,
                   COUNT(DISTINCT sap.teacher_id) as active_teachers,
                   COUNT(DISTINCT sap.class_id) as active_classes
            FROM school_activity_posts sap
            WHERE {$wSql}
        ", $params) ?: [];

        $mediaKpis = Database::fetchOne("
            SELECT COALESCE(SUM(CASE WHEN sam.media_type = 'image' AND sam.status != 'removed' THEN 1 ELSE 0 END), 0) as total_images,
                   COALESCE(SUM(CASE WHEN sam.media_type = 'video' AND sam.status != 'removed' THEN 1 ELSE 0 END), 0) as total_videos,
                   COALESCE(SUM(CASE WHEN sam.status != 'removed' THEN sam.file_size_bytes ELSE 0 END), 0) as total_bytes
            FROM school_activity_media sam
            JOIN school_activity_posts sap ON sap.id = sam.post_id
            WHERE {$wSql}
        ", $params) ?: [];

        $totalViews = (int)Database::fetchColumn("
            SELECT COUNT(*) FROM activity_views av
            JOIN school_activity_posts sap ON sap.id = av.post_id
            WHERE {$wSql}
        ", $params);

        $byMonth = Database::fetchAll("
            SELECT DATE_FORMAT(sap.activity_date, '%Y-%m') as ym, COUNT(*) as cnt
            FROM school_activity_posts sap
            WHERE {$wSql}
            GROUP BY ym ORDER BY ym ASC LIMIT 12
        ", $params);

        $byClass = Database::fetchAll("
            SELECT COALESCE(c.nickname, c.name) as label, COUNT(*) as cnt
            FROM school_activity_posts sap
            JOIN classes c ON c.id = sap.class_id
            WHERE {$wSql}
            GROUP BY c.id ORDER BY cnt DESC
        ", $params);

        $byCategory = Database::fetchAll("
            SELECT ac.name as label, COUNT(*) as cnt
            FROM school_activity_posts sap
            JOIN activity_categories ac ON ac.id = sap.category_id
            WHERE {$wSql}
            GROUP BY ac.id ORDER BY cnt DESC
        ", $params);

        $byTeacher = Database::fetchAll("
            SELECT CONCAT(u.first_name, ' ', u.last_name) as label, COUNT(DISTINCT sap.id) as post_cnt, COUNT(sam.id) as media_cnt
            FROM school_activity_posts sap
            JOIN users u ON u.id = sap.created_by_user_id
            LEFT JOIN school_activity_media sam ON sam.post_id = sap.id AND sam.status != 'removed'
            WHERE {$wSql}
            GROUP BY u.id ORDER BY media_cnt DESC LIMIT 10
        ", $params);

        return [
            'kpis' => array_merge($kpis, $mediaKpis, [
                'parent_views'      => $totalViews,
                'formatted_storage' => MediaStorageHelper::formatBytes((int)($mediaKpis['total_bytes'] ?? 0)),
            ]),
            'by_month'    => $byMonth,
            'by_class'    => $byClass,
            'by_category' => $byCategory,
            'by_teacher'  => $byTeacher,
        ];
    }

    public static function getReportData(string $reportType, array $filters = []): array
    {
        $yearId = !empty($filters['academic_year_id']) ? (int)$filters['academic_year_id'] : null;
        $termId = !empty($filters['term_id']) ? (int)$filters['term_id'] : null;
        $wPost = [];
        $pPost = [];
        if ($yearId) { $wPost[] = "sap.academic_year_id = ?"; $pPost[] = $yearId; }
        if ($termId) { $wPost[] = "sap.term_id = ?"; $pPost[] = $termId; }
        $postCond = $wPost ? (' AND ' . implode(' AND ', $wPost)) : '';

        return match ($reportType) {
            'by_class' => Database::fetchAll("
                SELECT c.name as class_name, c.nickname,
                       COUNT(DISTINCT sap.id) as total_posts,
                       COALESCE(SUM(CASE WHEN sap.status = 'PUBLISHED' THEN 1 ELSE 0 END), 0) as published_posts,
                       COALESCE(SUM(CASE WHEN sap.status = 'PENDING_APPROVAL' THEN 1 ELSE 0 END), 0) as pending_posts,
                       (SELECT COUNT(*) FROM school_activity_media sam JOIN school_activity_posts sp2 ON sp2.id = sam.post_id WHERE sp2.class_id = c.id AND sam.media_type = 'image' AND sam.status != 'removed') as images,
                       (SELECT COUNT(*) FROM school_activity_media sam JOIN school_activity_posts sp2 ON sp2.id = sam.post_id WHERE sp2.class_id = c.id AND sam.media_type = 'video' AND sam.status != 'removed') as videos,
                       (SELECT COUNT(*) FROM activity_views av JOIN school_activity_posts sp2 ON sp2.id = av.post_id WHERE sp2.class_id = c.id) as parent_views
                FROM classes c
                LEFT JOIN school_activity_posts sap ON sap.class_id = c.id {$postCond}
                WHERE c.is_active = 1
                GROUP BY c.id ORDER BY c.sort_order ASC
            ", $pPost),

            'by_teacher' => Database::fetchAll("
                SELECT t.staff_id, CONCAT(u.first_name, ' ', u.last_name) as teacher_name,
                       COUNT(DISTINCT sap.id) as total_posts,
                       COALESCE(SUM(CASE WHEN sap.status = 'PUBLISHED' THEN 1 ELSE 0 END), 0) as published_posts,
                       COALESCE(SUM(CASE WHEN sap.status = 'REJECTED' THEN 1 ELSE 0 END), 0) as rejected_posts,
                       COUNT(CASE WHEN sam.media_type = 'image' AND sam.status != 'removed' THEN 1 END) as images,
                       COUNT(CASE WHEN sam.media_type = 'video' AND sam.status != 'removed' THEN 1 END) as videos
                FROM teachers t
                JOIN users u ON u.id = t.user_id
                LEFT JOIN school_activity_posts sap ON sap.teacher_id = t.id {$postCond}
                LEFT JOIN school_activity_media sam ON sam.post_id = sap.id
                WHERE t.status = 'Active'
                GROUP BY t.id ORDER BY total_posts DESC, u.first_name ASC
            ", $pPost),

            default => Database::fetchAll("
                SELECT sap.post_code, sap.title, sap.activity_date, sap.status,
                       c.name as class_name, ac.name as category_name,
                       CONCAT(u.first_name, ' ', u.last_name) as teacher_name,
                       ay.name as year_name, at.name as term_name,
                       (SELECT COUNT(*) FROM school_activity_media sam WHERE sam.post_id = sap.id AND sam.media_type = 'image' AND sam.status != 'removed') as images,
                       (SELECT COUNT(*) FROM school_activity_media sam WHERE sam.post_id = sap.id AND sam.media_type = 'video' AND sam.status != 'removed') as videos,
                       (SELECT COUNT(*) FROM activity_views av WHERE av.post_id = sap.id) as parent_views
                FROM school_activity_posts sap
                JOIN classes c ON c.id = sap.class_id
                JOIN activity_categories ac ON ac.id = sap.category_id
                JOIN users u ON u.id = sap.created_by_user_id
                JOIN academic_years ay ON ay.id = sap.academic_year_id
                JOIN academic_terms at ON at.id = sap.term_id
                WHERE 1=1 {$postCond}
                ORDER BY sap.activity_date DESC
            ", $pPost),
        };
    }
}
