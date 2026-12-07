<?php
/**
 * Student Media Consent Management Model
 * Strictly protects children's privacy - never assumes account registration grants consent
 * Elmwood International School
 */

declare(strict_types=1);

namespace App\Models;

use App\Helpers\Database;

class StudentMediaConsent
{
    public const STATUSES = ['Pending', 'Granted', 'Declined', 'Revoked'];

    /**
     * List all active students with linked parent info & current media consent state
     */
    public static function listStudentsWithConsents(array $filters = []): array
    {
        $where = ["s.status = 'Active'"];
        $params = [];

        if (!empty($filters['class_id'])) {
            $where[] = 's.current_class_id = ?';
            $params[] = (int)$filters['class_id'];
        }
        if (!empty($filters['consent_status'])) {
            if ($filters['consent_status'] === 'Pending') {
                $where[] = "(smc.consent_status IS NULL OR smc.consent_status = 'Pending')";
            } else {
                $where[] = 'smc.consent_status = ?';
                $params[] = $filters['consent_status'];
            }
        }
        if (!empty($filters['search'])) {
            $q = '%' . trim($filters['search']) . '%';
            $where[] = '(s.first_name LIKE ? OR s.last_name LIKE ? OR s.student_id LIKE ? OR pu.first_name LIKE ? OR pu.last_name LIKE ?)';
            array_push($params, $q, $q, $q, $q, $q);
        }

        $whereSql = implode(' AND ', $where);
        return Database::fetchAll("
            SELECT s.id as student_id, s.student_id as student_code, s.first_name, s.last_name,
                   c.id as class_id, c.name as class_name, c.nickname as class_nickname,
                   p.id as linked_parent_id,
                   CONCAT(pu.first_name, ' ', pu.last_name) as parent_name,
                   pu.email as parent_email, pu.phone as parent_phone,
                   COALESCE(smc.consent_status, 'Pending') as consent_status,
                   smc.id as consent_id, smc.allow_photos, smc.allow_videos,
                   smc.allow_class_group_media, smc.allow_individual_media,
                   smc.consent_scope_notes, smc.documentation_path,
                   smc.granted_by_name, smc.consent_date, smc.revoked_reason, smc.updated_at as consent_updated_at
            FROM students s
            JOIN classes c ON c.id = s.current_class_id
            LEFT JOIN student_parents sp ON sp.student_id = s.id AND sp.is_primary = 1
            LEFT JOIN parents p ON p.id = sp.parent_id
            LEFT JOIN users pu ON pu.id = p.user_id
            LEFT JOIN student_media_consents smc ON smc.student_id = s.id
            WHERE {$whereSql}
            ORDER BY c.sort_order ASC, s.first_name ASC, s.last_name ASC
        ", $params);
    }

    public static function getForStudent(int $studentId): array
    {
        $row = Database::fetchOne("SELECT * FROM student_media_consents WHERE student_id = ? LIMIT 1", [$studentId]);
        if ($row) return $row;

        return [
            'id'                      => null,
            'student_id'              => $studentId,
            'parent_id'               => null,
            'consent_status'          => 'Pending',
            'allow_photos'            => 0,
            'allow_videos'            => 0,
            'allow_class_group_media' => 0,
            'allow_individual_media'  => 0,
            'consent_scope_notes'     => null,
            'documentation_path'      => null,
            'granted_by_name'         => null,
            'consent_date'            => null,
        ];
    }

    public static function getHistoryForStudent(int $studentId): array
    {
        return Database::fetchAll("
            SELECT h.*, u.first_name as actor_first, u.last_name as actor_last
            FROM student_media_consent_history h
            LEFT JOIN users u ON u.id = h.changed_by_user_id
            WHERE h.student_id = ?
            ORDER BY h.created_at DESC, h.id DESC
        ", [$studentId]);
    }

    /**
     * Save/Update Media Consent (Admin or Parent Self-Service) with immutable history log
     */
    public static function saveConsent(int $studentId, array $data, int $actorUserId, string $actorRole, ?string $docPath = null): array
    {
        $student = Student::find($studentId);
        if (!$student) {
            return ['success' => false, 'message' => 'Student not found.'];
        }

        $status = $data['consent_status'] ?? 'Pending';
        if (!in_array($status, self::STATUSES, true)) {
            return ['success' => false, 'message' => 'Invalid consent status.'];
        }

        $old = self::getForStudent($studentId);
        $oldStatus = $old['consent_status'] ?? 'Pending';

        // If Declined or Revoked or Pending, automatically enforce zero media flags!
        if ($status === 'Granted') {
            $allowPhotos = !empty($data['allow_photos']) ? 1 : 0;
            $allowVideos = !empty($data['allow_videos']) ? 1 : 0;
            $allowGroup = !empty($data['allow_class_group_media']) ? 1 : 0;
            $allowIndiv = !empty($data['allow_individual_media']) ? 1 : 0;
            if ($allowPhotos === 0 && $allowVideos === 0) {
                return ['success' => false, 'message' => 'Granted consent must permit at least Photos or Videos.'];
            }
        } else {
            $allowPhotos = 0;
            $allowVideos = 0;
            $allowGroup = 0;
            $allowIndiv = 0;
        }

        $parentId = !empty($data['parent_id']) ? (int)$data['parent_id'] : null;
        if (!$parentId) {
            $sp = Database::fetchOne("SELECT parent_id FROM student_parents WHERE student_id = ? ORDER BY is_primary DESC LIMIT 1", [$studentId]);
            $parentId = $sp ? (int)$sp['parent_id'] : null;
        }

        $grantedByName = trim((string)($data['granted_by_name'] ?? ''));
        $scopeNotes = trim((string)($data['consent_scope_notes'] ?? ''));
        $revokedReason = $status === 'Revoked' ? trim((string)($data['revoked_reason'] ?? 'Consent revoked')) : null;
        $consentDate = !empty($data['consent_date']) ? $data['consent_date'] : date('Y-m-d H:i:s');
        $finalDocPath = $docPath ?: ($old['documentation_path'] ?? null);

        Database::query("
            INSERT INTO student_media_consents
            (student_id, parent_id, consent_status, allow_photos, allow_videos, allow_class_group_media, allow_individual_media,
             consent_scope_notes, documentation_path, granted_by_name, granted_by_user_id, consent_date,
             last_reviewed_by_user_id, last_reviewed_at, revoked_reason, created_at, updated_at)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, NOW(), ?, NOW(), NOW())
            ON DUPLICATE KEY UPDATE
                parent_id = COALESCE(VALUES(parent_id), parent_id),
                consent_status = VALUES(consent_status),
                allow_photos = VALUES(allow_photos),
                allow_videos = VALUES(allow_videos),
                allow_class_group_media = VALUES(allow_class_group_media),
                allow_individual_media = VALUES(allow_individual_media),
                consent_scope_notes = VALUES(consent_scope_notes),
                documentation_path = COALESCE(VALUES(documentation_path), documentation_path),
                granted_by_name = VALUES(granted_by_name),
                granted_by_user_id = VALUES(granted_by_user_id),
                consent_date = VALUES(consent_date),
                last_reviewed_by_user_id = VALUES(last_reviewed_by_user_id),
                last_reviewed_at = NOW(),
                revoked_reason = VALUES(revoked_reason),
                updated_at = NOW()
        ", [
            $studentId, $parentId, $status, $allowPhotos, $allowVideos, $allowGroup, $allowIndiv,
            $scopeNotes ?: null, $finalDocPath, $grantedByName ?: null, $actorUserId, $consentDate,
            $actorUserId, $revokedReason
        ]);

        $consentId = (int)Database::fetchColumn("SELECT id FROM student_media_consents WHERE student_id = ?", [$studentId]);

        Database::query("
            INSERT INTO student_media_consent_history
            (consent_id, student_id, old_status, new_status, allow_photos, allow_videos,
             allow_class_group_media, allow_individual_media, reason, documentation_path,
             changed_by_user_id, changed_by_role, created_at)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, NOW())
        ", [
            $consentId, $studentId, $oldStatus, $status, $allowPhotos, $allowVideos,
            $allowGroup, $allowIndiv, $revokedReason ?: ($scopeNotes ?: 'Consent updated'),
            $finalDocPath, $actorUserId, $actorRole
        ]);

        // Privacy rule 3: If revoked or declined, mark affected future/unnotified assignments as excluded!
        if (in_array($status, ['Declined', 'Revoked'], true)) {
            Database::query("
                UPDATE activity_student_assignments
                SET is_excluded_due_to_consent = 1, consent_status_snapshot = ?
                WHERE student_id = ?
            ", [$status, $studentId]);
        } else {
            Database::query("
                UPDATE activity_student_assignments
                SET is_excluded_due_to_consent = 0, consent_status_snapshot = ?
                WHERE student_id = ?
            ", [$status, $studentId]);
        }

        MediaAuditLog::record('student_media_consent_updated', 'student_media_consent', (string)$consentId, [
            'actor_user_id' => $actorUserId,
            'actor_role'    => $actorRole,
            'student_id'    => $studentId,
            'summary'       => "Consent for {$student['first_name']} {$student['last_name']} updated: {$oldStatus} -> {$status}",
            'old_value'     => $old,
            'new_value'     => self::getForStudent($studentId),
        ]);

        return ['success' => true, 'consent_id' => $consentId];
    }

    /**
     * Evaluate strict student-level media consent for a proposed activity post.
     * Enforces:
     * - Consent must be 'Granted'
     * - Photo / Video permission match
     * - Class group vs individual permission match
     */
    public static function evaluateStudentsForActivity(
        array $studentIds,
        bool $hasImages,
        bool $hasVideos,
        bool $isGroupActivity
    ): array {
        $studentIds = array_values(array_unique(array_map('intval', $studentIds)));
        if (empty($studentIds)) {
            return ['all_eligible' => false, 'eligible_ids' => [], 'blocked' => []];
        }

        $placeholders = implode(',', array_fill(0, count($studentIds), '?'));
        $rows = Database::fetchAll("
            SELECT s.id as student_id, s.student_id as student_code, s.first_name, s.last_name,
                   COALESCE(smc.consent_status, 'Pending') as consent_status,
                   COALESCE(smc.allow_photos, 0) as allow_photos,
                   COALESCE(smc.allow_videos, 0) as allow_videos,
                   COALESCE(smc.allow_class_group_media, 0) as allow_class_group_media,
                   COALESCE(smc.allow_individual_media, 0) as allow_individual_media
            FROM students s
            LEFT JOIN student_media_consents smc ON smc.student_id = s.id
            WHERE s.id IN ({$placeholders}) AND s.status = 'Active'
        ", $studentIds);

        $eligibleIds = [];
        $blocked = [];

        foreach ($rows as $r) {
            $sid = (int)$r['student_id'];
            $reasons = [];

            if ($r['consent_status'] !== 'Granted') {
                $reasons[] = "Consent status is {$r['consent_status']}";
            } else {
                if ($hasImages && (int)$r['allow_photos'] !== 1) {
                    $reasons[] = 'Photo consent not granted';
                }
                if ($hasVideos && (int)$r['allow_videos'] !== 1) {
                    $reasons[] = 'Video consent not granted';
                }
                if ($isGroupActivity && (int)$r['allow_class_group_media'] !== 1) {
                    $reasons[] = 'Class group media consent not granted';
                }
                if (!$isGroupActivity && (int)$r['allow_individual_media'] !== 1) {
                    $reasons[] = 'Individual student media consent not granted';
                }
            }

            if (empty($reasons)) {
                $eligibleIds[] = $sid;
            } else {
                $blocked[] = [
                    'student_id'     => $sid,
                    'student_code'   => $r['student_code'],
                    'name'           => $r['first_name'] . ' ' . $r['last_name'],
                    'consent_status' => $r['consent_status'],
                    'reasons'        => $reasons,
                ];
            }
        }

        return [
            'all_eligible' => empty($blocked) && !empty($eligibleIds),
            'eligible_ids' => $eligibleIds,
            'blocked'      => $blocked,
        ];
    }

    /**
     * Save uploaded consent form documentation privately
     */
    public static function saveDocumentationFile(array $file): ?string
    {
        if (empty($file['tmp_name']) || ($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) {
            return null;
        }
        $finfo = new \finfo(FILEINFO_MIME_TYPE);
        $mime = $finfo->file($file['tmp_name']);
        $map = ['application/pdf' => 'pdf', 'image/jpeg' => 'jpg', 'image/png' => 'png'];
        if (!isset($map[$mime]) || ($file['size'] ?? 0) > 5 * 1024 * 1024) {
            throw new \InvalidArgumentException('Consent document must be PDF, JPG, or PNG under 5MB.');
        }
        $dir = dirname(__DIR__, 2) . '/storage/private_uploads/consent_docs/' . date('Y/m');
        if (!is_dir($dir)) {
            mkdir($dir, 0750, true);
        }
        $name = 'consent_' . date('YmdHis') . '_' . bin2hex(random_bytes(6)) . '.' . $map[$mime];
        $dest = $dir . '/' . $name;
        if (!(is_uploaded_file($file['tmp_name']) ? move_uploaded_file($file['tmp_name'], $dest) : copy($file['tmp_name'], $dest))) {
            throw new \RuntimeException('Failed to store consent document.');
        }
        return 'consent_docs/' . date('Y/m') . '/' . $name;
    }
}
