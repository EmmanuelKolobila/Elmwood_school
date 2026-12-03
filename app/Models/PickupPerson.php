<?php
/**
 * Authorised Pickup Person Model
 * Elmwood International School
 */

declare(strict_types=1);

namespace App\Models;

use App\Helpers\Database;

class PickupPerson
{
    /**
     * Get all pickup persons for a student
     */
    public static function getByStudent(int $studentId): array
    {
        return Database::fetchAll("
            SELECT app.*, pu.first_name as parent_first_name, pu.last_name as parent_last_name
            FROM authorised_pickup_persons app
            JOIN parents p ON p.id = app.parent_id
            JOIN users pu ON pu.id = p.user_id
            WHERE app.student_id = ?
            ORDER BY app.is_active DESC, app.full_name ASC
        ", [$studentId]);
    }

    /**
     * Get all pickup persons registered by a parent
     */
    public static function getByParent(int $parentId): array
    {
        return Database::fetchAll("
            SELECT app.*, s.first_name as student_first_name, s.last_name as student_last_name, s.student_id as student_code,
                   c.name as class_name, c.nickname as class_nickname
            FROM authorised_pickup_persons app
            JOIN students s ON s.id = app.student_id
            JOIN classes c ON c.id = s.current_class_id
            WHERE app.parent_id = ?
            ORDER BY app.is_active DESC, app.full_name ASC
        ", [$parentId]);
    }

    /**
     * Find single pickup person by ID
     */
    public static function find(int $id): ?array
    {
        return Database::fetch("
            SELECT app.*, s.first_name as student_first_name, s.last_name as student_last_name, s.student_id as student_code
            FROM authorised_pickup_persons app
            JOIN students s ON s.id = app.student_id
            WHERE app.id = ?
            LIMIT 1
        ", [$id]);
    }

    /**
     * Create a new authorised pickup person
     */
    public static function create(array $data): int
    {
        $db = Database::getConnection();
        $stmt = $db->prepare("
            INSERT INTO authorised_pickup_persons 
            (student_id, parent_id, full_name, relationship, phone_number, id_type, id_number, photo, is_active, created_at)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, NOW())
        ");
        $stmt->execute([
            (int)$data['student_id'],
            (int)$data['parent_id'],
            trim((string)$data['full_name']),
            trim((string)$data['relationship']),
            trim((string)$data['phone_number']),
            $data['id_type'] ?? 'National ID',
            trim((string)($data['id_number'] ?? '')),
            $data['photo'] ?? null,
            isset($data['is_active']) ? (int)$data['is_active'] : 1,
        ]);
        return (int)$db->lastInsertId();
    }

    /**
     * Update pickup person details
     */
    public static function update(int $id, array $data): bool
    {
        $db = Database::getConnection();
        $fields = [];
        $values = [];

        foreach (['full_name', 'relationship', 'phone_number', 'id_type', 'id_number', 'photo', 'is_active'] as $col) {
            if (array_key_exists($col, $data)) {
                $fields[] = "{$col} = ?";
                $values[] = $data[$col];
            }
        }

        if (empty($fields)) {
            return false;
        }

        $values[] = $id;
        $sql = "UPDATE authorised_pickup_persons SET " . implode(', ', $fields) . " WHERE id = ?";
        return $db->prepare($sql)->execute($values);
    }

    /**
     * Toggle active status
     */
    public static function toggleActive(int $id): bool
    {
        $person = self::find($id);
        if (!$person) {
            return false;
        }
        $newStatus = $person['is_active'] ? 0 : 1;
        $db = Database::getConnection();
        return $db->prepare("UPDATE authorised_pickup_persons SET is_active = ? WHERE id = ?")->execute([$newStatus, $id]);
    }

    /**
     * Delete pickup person
     */
    public static function delete(int $id): bool
    {
        $db = Database::getConnection();
        return $db->prepare("DELETE FROM authorised_pickup_persons WHERE id = ?")->execute([$id]);
    }
}
