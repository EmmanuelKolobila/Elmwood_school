<?php
/**
 * School Activities & Gallery Model
 * Elmwood International School
 */

declare(strict_types=1);

namespace App\Models;

use App\Helpers\Database;

class SchoolActivity
{
    /**
     * Get all activities with optional category filter
     */
    public static function all(?string $category = null, ?bool $onlyPublished = false): array
    {
        $params = [];
        $where = "WHERE 1=1";

        if (!empty($category) && $category !== 'all') {
            $where .= " AND a.category = ?";
            $params[] = $category;
        }

        if ($onlyPublished) {
            $where .= " AND a.is_published = 1";
        }

        return Database::fetchAll("
            SELECT a.*, 
                   u.first_name as creator_first_name, u.last_name as creator_last_name,
                   (SELECT COUNT(*) FROM media_files mf WHERE mf.activity_id = a.id) as media_count
            FROM school_activities a
            JOIN users u ON u.id = a.created_by
            {$where}
            ORDER BY a.activity_date DESC
        ", $params);
    }

    /**
     * Find activity by ID with associated gallery media files
     */
    public static function find(int $id): ?array
    {
        $activity = Database::fetch("
            SELECT a.*, u.first_name as creator_first_name, u.last_name as creator_last_name
            FROM school_activities a
            JOIN users u ON u.id = a.created_by
            WHERE a.id = ?
            LIMIT 1
        ", [$id]);

        if (!$activity) {
            return null;
        }

        $activity['media'] = Database::fetchAll("
            SELECT * FROM media_files 
            WHERE activity_id = ? 
            ORDER BY sort_order ASC, id ASC
        ", [$id]);

        return $activity;
    }

    /**
     * Create activity
     */
    public static function create(array $data): int
    {
        $db = Database::getConnection();

        $title = trim((string)$data['title']);
        $slug = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $title), '-'));

        // Ensure unique slug
        $existing = Database::fetch("SELECT id FROM school_activities WHERE slug = ? LIMIT 1", [$slug]);
        if ($existing) {
            $slug .= '-' . bin2hex(random_bytes(2));
        }

        $stmt = $db->prepare("
            INSERT INTO school_activities 
            (title, slug, category, description, featured_image, activity_date, is_published, created_by, created_at)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, NOW())
        ");

        $stmt->execute([
            $title,
            $slug,
            $data['category'] ?? 'Academics',
            trim((string)$data['description']),
            $data['featured_image'] ?? null,
            $data['activity_date'] ?? date('Y-m-d'),
            isset($data['is_published']) ? (int)$data['is_published'] : 1,
            (int)$data['created_by'],
        ]);

        return (int)$db->lastInsertId();
    }

    /**
     * Update activity
     */
    public static function update(int $id, array $data): bool
    {
        $db = Database::getConnection();
        $fields = [];
        $values = [];

        foreach (['title', 'category', 'description', 'featured_image', 'activity_date', 'is_published'] as $col) {
            if (array_key_exists($col, $data)) {
                $fields[] = "{$col} = ?";
                $values[] = $data[$col];
            }
        }

        if (empty($fields)) {
            return false;
        }

        $values[] = $id;
        $sql = "UPDATE school_activities SET " . implode(', ', $fields) . " WHERE id = ?";
        return $db->prepare($sql)->execute($values);
    }

    /**
     * Delete activity and associated gallery media files
     */
    public static function delete(int $id): bool
    {
        $db = Database::getConnection();
        $db->prepare("DELETE FROM media_files WHERE activity_id = ?")->execute([$id]);
        return $db->prepare("DELETE FROM school_activities WHERE id = ?")->execute([$id]);
    }

    /**
     * Add gallery media file to activity
     */
    public static function addMedia(int $activityId, array $data): int
    {
        $db = Database::getConnection();
        $stmt = $db->prepare("
            INSERT INTO media_files (activity_id, title, file_path, file_type, file_size, caption, sort_order, created_at)
            VALUES (?, ?, ?, ?, ?, ?, ?, NOW())
        ");
        $stmt->execute([
            $activityId,
            trim((string)($data['title'] ?? 'Gallery Photo')),
            $data['file_path'],
            $data['file_type'] ?? 'image',
            (int)($data['file_size'] ?? 0),
            $data['caption'] ?? null,
            (int)($data['sort_order'] ?? 0),
        ]);
        return (int)$db->lastInsertId();
    }

    /**
     * Delete single media file
     */
    public static function deleteMedia(int $mediaId): bool
    {
        $db = Database::getConnection();
        return $db->prepare("DELETE FROM media_files WHERE id = ?")->execute([$mediaId]);
    }
}
