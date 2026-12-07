<?php
/**
 * Live Activities Configuration & Categories Model
 * Elmwood International School
 */

declare(strict_types=1);

namespace App\Models;

use App\Helpers\Database;

class ActivitySetting
{
    public static function get(): array
    {
        $row = Database::fetchOne("SELECT * FROM activity_settings WHERE id = 1 LIMIT 1");
        if (!$row) {
            Database::query("INSERT IGNORE INTO activity_settings (id) VALUES (1)");
            $row = Database::fetchOne("SELECT * FROM activity_settings WHERE id = 1 LIMIT 1");
        }
        return $row ?: [
            'id'                               => 1,
            'is_module_enabled'                => 1,
            'allow_pictures'                   => 1,
            'allow_videos'                     => 1,
            'max_pictures_per_post'            => 12,
            'max_videos_per_post'              => 3,
            'max_video_duration_seconds'       => 90,
            'max_upload_size_mb'               => 35,
            'allowed_image_formats'            => 'image/jpeg,image/png,image/webp',
            'allowed_video_formats'            => 'video/mp4,video/webm,video/quicktime',
            'default_publication_mode'         => 'ADMIN_APPROVAL',
            'allow_parent_downloads'           => 1,
            'enable_comments'                  => 1,
            'enable_reactions'                 => 1,
            'enable_teacher_replies'           => 1,
            'require_comment_moderation'       => 0,
            'notify_on_publish'                => 1,
            'media_retention_days'             => 365,
            'require_group_consent_all'        => 1,
            'allow_parent_consent_self_service'=> 1,
            'featured_enabled'                 => 1,
        ];
    }

    public static function isEnabled(): bool
    {
        $cfg = self::get();
        return (int)($cfg['is_module_enabled'] ?? 0) === 1;
    }

    public static function update(array $data, int $adminUserId): bool
    {
        $old = self::get();

        $mode = in_array($data['default_publication_mode'] ?? '', ['AUTOMATIC', 'ADMIN_APPROVAL', 'RESTRICTED'], true)
            ? $data['default_publication_mode']
            : 'ADMIN_APPROVAL';

        $allowedImages = array_filter(array_map('trim', explode(',', (string)($data['allowed_image_formats'] ?? 'image/jpeg,image/png,image/webp'))));
        $allowedVideos = array_filter(array_map('trim', explode(',', (string)($data['allowed_video_formats'] ?? 'video/mp4,video/webm,video/quicktime'))));

        Database::query("
            UPDATE activity_settings
            SET is_module_enabled = ?,
                allow_pictures = ?,
                allow_videos = ?,
                max_pictures_per_post = ?,
                max_videos_per_post = ?,
                max_video_duration_seconds = ?,
                max_upload_size_mb = ?,
                allowed_image_formats = ?,
                allowed_video_formats = ?,
                default_publication_mode = ?,
                allow_parent_downloads = ?,
                enable_comments = ?,
                enable_reactions = ?,
                enable_teacher_replies = ?,
                require_comment_moderation = ?,
                notify_on_publish = ?,
                media_retention_days = ?,
                require_group_consent_all = ?,
                allow_parent_consent_self_service = ?,
                featured_enabled = ?,
                updated_by = ?,
                updated_at = NOW()
            WHERE id = 1
        ", [
            !empty($data['is_module_enabled']) ? 1 : 0,
            !empty($data['allow_pictures']) ? 1 : 0,
            !empty($data['allow_videos']) ? 1 : 0,
            max(1, min(50, (int)($data['max_pictures_per_post'] ?? 12))),
            max(0, min(10, (int)($data['max_videos_per_post'] ?? 3))),
            max(5, min(600, (int)($data['max_video_duration_seconds'] ?? 90))),
            max(1, min(200, (int)($data['max_upload_size_mb'] ?? 35))),
            implode(',', $allowedImages ?: ['image/jpeg', 'image/png', 'image/webp']),
            implode(',', $allowedVideos ?: ['video/mp4', 'video/webm', 'video/quicktime']),
            $mode,
            !empty($data['allow_parent_downloads']) ? 1 : 0,
            !empty($data['enable_comments']) ? 1 : 0,
            !empty($data['enable_reactions']) ? 1 : 0,
            !empty($data['enable_teacher_replies']) ? 1 : 0,
            !empty($data['require_comment_moderation']) ? 1 : 0,
            !empty($data['notify_on_publish']) ? 1 : 0,
            max(7, min(3650, (int)($data['media_retention_days'] ?? 365))),
            !empty($data['require_group_consent_all']) ? 1 : 0,
            !empty($data['allow_parent_consent_self_service']) ? 1 : 0,
            !empty($data['featured_enabled']) ? 1 : 0,
            $adminUserId,
        ]);

        MediaAuditLog::record('activity_settings_updated', 'activity_settings', '1', [
            'actor_user_id' => $adminUserId,
            'summary'       => "Updated Live Activities settings (Mode: {$mode}, Enabled: " . (!empty($data['is_module_enabled']) ? 'Yes' : 'No') . ")",
            'old_value'     => $old,
            'new_value'     => self::get(),
        ]);

        return true;
    }

    public static function getAllowedImageMimes(): array
    {
        $cfg = self::get();
        $valid = ['image/jpeg', 'image/png', 'image/webp'];
        $raw = array_map('trim', explode(',', (string)($cfg['allowed_image_formats'] ?? '')));
        return array_values(array_intersect($raw, $valid)) ?: $valid;
    }

    public static function getAllowedVideoMimes(): array
    {
        $cfg = self::get();
        $valid = ['video/mp4', 'video/webm', 'video/quicktime', 'video/x-m4v'];
        $raw = array_map('trim', explode(',', (string)($cfg['allowed_video_formats'] ?? '')));
        return array_values(array_intersect($raw, $valid)) ?: ['video/mp4', 'video/webm', 'video/quicktime'];
    }

    public static function getCategories(bool $onlyActive = false): array
    {
        $where = $onlyActive ? "WHERE is_active = 1" : "";
        return Database::fetchAll("SELECT * FROM activity_categories {$where} ORDER BY display_order ASC, name ASC");
    }

    public static function saveCategory(array $data, int $adminUserId): array
    {
        $id = !empty($data['id']) ? (int)$data['id'] : 0;
        $name = trim((string)($data['name'] ?? ''));
        if ($name === '') {
            return ['success' => false, 'message' => 'Category name is required.'];
        }
        $slug = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $name), '-'));
        $dup = Database::fetchOne("SELECT id FROM activity_categories WHERE (LOWER(name) = LOWER(?) OR slug = ?) AND id != ?", [$name, $slug, $id]);
        if ($dup) {
            return ['success' => false, 'message' => 'A category with that name already exists.'];
        }

        $desc = trim((string)($data['description'] ?? ''));
        $icon = trim((string)($data['icon'] ?? 'fa-camera-retro')) ?: 'fa-camera-retro';
        $color = trim((string)($data['color_hex'] ?? '#5d7936')) ?: '#5d7936';
        $order = (int)($data['display_order'] ?? 0);
        $active = isset($data['is_active']) ? (int)$data['is_active'] : 1;

        if ($id > 0) {
            Database::query("
                UPDATE activity_categories
                SET name = ?, slug = ?, description = ?, icon = ?, color_hex = ?, display_order = ?, is_active = ?, updated_at = NOW()
                WHERE id = ?
            ", [$name, $slug, $desc ?: null, $icon, $color, $order, $active, $id]);
        } else {
            Database::query("
                INSERT INTO activity_categories (name, slug, description, icon, color_hex, display_order, is_active, created_by, created_at, updated_at)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, NOW(), NOW())
            ", [$name, $slug, $desc ?: null, $icon, $color, $order, $active, $adminUserId]);
            $id = (int)Database::lastInsertId();
        }

        MediaAuditLog::record('activity_category_saved', 'activity_category', (string)$id, [
            'actor_user_id' => $adminUserId,
            'summary'       => "Saved activity category '{$name}'",
            'new_value'     => ['name' => $name, 'is_active' => $active],
        ]);

        return ['success' => true, 'id' => $id];
    }

    public static function toggleCategory(int $id, int $adminUserId): bool
    {
        $cat = Database::fetchOne("SELECT * FROM activity_categories WHERE id = ?", [$id]);
        if (!$cat) return false;
        $newVal = (int)$cat['is_active'] === 1 ? 0 : 1;
        Database::query("UPDATE activity_categories SET is_active = ?, updated_at = NOW() WHERE id = ?", [$newVal, $id]);
        MediaAuditLog::record('activity_category_toggled', 'activity_category', (string)$id, [
            'actor_user_id' => $adminUserId,
            'summary'       => ($newVal ? 'Activated' : 'Deactivated') . " category '{$cat['name']}'",
        ]);
        return true;
    }
}
