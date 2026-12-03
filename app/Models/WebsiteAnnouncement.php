<?php
/**
 * Website & Portal Announcement Model
 * Elmwood International School
 */

declare(strict_types=1);

namespace App\Models;

use App\Helpers\Database;

class WebsiteAnnouncement
{
    /**
     * Get all announcements
     */
    public static function all(bool $onlyActive = false): array
    {
        $where = $onlyActive ? "WHERE is_active = 1 AND CURDATE() BETWEEN start_date AND end_date" : "";
        return Database::fetchAll("
            SELECT * FROM website_announcements 
            {$where}
            ORDER BY display_order ASC, created_at DESC
        ");
    }

    /**
     * Find single announcement by ID
     */
    public static function find(int $id): ?array
    {
        return Database::fetch("SELECT * FROM website_announcements WHERE id = ? LIMIT 1", [$id]);
    }

    /**
     * Create announcement
     */
    public static function create(array $data): int
    {
        $db = Database::getConnection();
        $stmt = $db->prepare("
            INSERT INTO website_announcements 
            (title, content, badge, display_order, is_active, start_date, end_date, created_at)
            VALUES (?, ?, ?, ?, ?, ?, ?, NOW())
        ");
        $stmt->execute([
            trim((string)$data['title']),
            trim((string)$data['content']),
            trim((string)($data['badge'] ?? 'Notice')),
            (int)($data['display_order'] ?? 0),
            isset($data['is_active']) ? (int)$data['is_active'] : 1,
            $data['start_date'] ?? date('Y-m-d'),
            $data['end_date'] ?? date('Y-m-d', strtotime('+30 days')),
        ]);
        return (int)$db->lastInsertId();
    }

    /**
     * Update announcement
     */
    public static function update(int $id, array $data): bool
    {
        $db = Database::getConnection();
        $stmt = $db->prepare("
            UPDATE website_announcements 
            SET title = ?, 
                content = ?, 
                badge = ?, 
                display_order = ?, 
                is_active = ?, 
                start_date = ?, 
                end_date = ?
            WHERE id = ?
        ");
        return $stmt->execute([
            trim((string)$data['title']),
            trim((string)$data['content']),
            trim((string)($data['badge'] ?? 'Notice')),
            (int)($data['display_order'] ?? 0),
            isset($data['is_active']) ? (int)$data['is_active'] : 1,
            $data['start_date'],
            $data['end_date'],
            $id,
        ]);
    }

    /**
     * Delete announcement
     */
    public static function delete(int $id): bool
    {
        $db = Database::getConnection();
        return $db->prepare("DELETE FROM website_announcements WHERE id = ?")->execute([$id]);
    }
}
