<?php
/**
 * School Events & Calendar Model
 * Elmwood International School
 */

declare(strict_types=1);

namespace App\Models;

use App\Helpers\Database;

class SchoolEvent
{
    /**
     * Get all events with optional audience and publishing filter
     */
    public static function all(?string $audience = null, ?bool $onlyPublished = false): array
    {
        $params = [];
        $where = "WHERE 1=1";

        if ($audience !== null) {
            $where .= " AND (audience = ? OR audience = 'All')";
            $params[] = $audience;
        }

        if ($onlyPublished) {
            $where .= " AND is_published = 1";
        }

        return Database::fetchAll("
            SELECT e.*, u.first_name as creator_first_name, u.last_name as creator_last_name
            FROM school_events e
            JOIN users u ON u.id = e.created_by
            {$where}
            ORDER BY e.event_date ASC, e.start_time ASC
        ", $params);
    }

    /**
     * Find event by ID
     */
    public static function find(int $id): ?array
    {
        return Database::fetch("SELECT * FROM school_events WHERE id = ? LIMIT 1", [$id]);
    }

    /**
     * Create event
     */
    public static function create(array $data): int
    {
        $db = Database::getConnection();
        $stmt = $db->prepare("
            INSERT INTO school_events 
            (title, description, event_date, start_time, end_time, location, audience, is_published, created_by, created_at)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, NOW())
        ");
        $stmt->execute([
            trim((string)$data['title']),
            trim((string)$data['description']),
            $data['event_date'],
            $data['start_time'] ?? '08:30:00',
            $data['end_time'] ?? '15:30:00',
            trim((string)($data['location'] ?? 'Main Campus')),
            $data['audience'] ?? 'All',
            isset($data['is_published']) ? (int)$data['is_published'] : 1,
            (int)$data['created_by'],
        ]);

        return (int)$db->lastInsertId();
    }

    /**
     * Update event
     */
    public static function update(int $id, array $data): bool
    {
        $db = Database::getConnection();
        $stmt = $db->prepare("
            UPDATE school_events 
            SET title = ?, 
                description = ?, 
                event_date = ?, 
                start_time = ?, 
                end_time = ?, 
                location = ?, 
                audience = ?, 
                is_published = ?
            WHERE id = ?
        ");

        return $stmt->execute([
            trim((string)$data['title']),
            trim((string)$data['description']),
            $data['event_date'],
            $data['start_time'],
            $data['end_time'],
            trim((string)$data['location']),
            $data['audience'],
            (int)$data['is_published'],
            $id,
        ]);
    }

    /**
     * Delete event
     */
    public static function delete(int $id): bool
    {
        $db = Database::getConnection();
        return $db->prepare("DELETE FROM school_events WHERE id = ?")->execute([$id]);
    }
}
