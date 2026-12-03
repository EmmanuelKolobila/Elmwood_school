<?php
/**
 * School Class Model
 * Elmwood International School
 */

declare(strict_types=1);

namespace App\Models;

use App\Helpers\Database;

class SchoolClass
{
    public static function all(bool $activeOnly = false): array
    {
        $sql = "
            SELECT c.*, d.name as department_name, d.code as department_code,
                   ks.name as key_stage_name, ks.code as key_stage_code,
                   (SELECT COUNT(*) FROM students s WHERE s.current_class_id = c.id AND s.status = 'Active') as student_count
            FROM classes c
            JOIN departments d ON d.id = c.department_id
            LEFT JOIN key_stages ks ON ks.id = c.key_stage_id
        ";
        if ($activeOnly) {
            $sql .= " WHERE c.is_active = 1";
        }
        $sql .= " ORDER BY d.sort_order ASC, c.sort_order ASC, c.name ASC";
        return Database::fetchAll($sql);
    }

    public static function find(int $id): ?array
    {
        return Database::fetchOne("
            SELECT c.*, d.name as department_name, d.code as department_code,
                   ks.name as key_stage_name, ks.code as key_stage_code
            FROM classes c
            JOIN departments d ON d.id = c.department_id
            LEFT JOIN key_stages ks ON ks.id = c.key_stage_id
            WHERE c.id = ?
        ", [$id]);
    }

    public static function findByDepartment(int $deptId): array
    {
        return Database::fetchAll("
            SELECT c.*, ks.name as key_stage_name
            FROM classes c
            LEFT JOIN key_stages ks ON ks.id = c.key_stage_id
            WHERE c.department_id = ? AND c.is_active = 1
            ORDER BY c.sort_order ASC, c.name ASC
        ", [$deptId]);
    }

    public static function create(array $data): int
    {
        $sql = "INSERT INTO classes (department_id, key_stage_id, name, nickname, room_number, capacity, sort_order, is_active)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
        Database::query($sql, [
            $data['department_id'],
            $data['key_stage_id'] ?: null,
            $data['name'],
            $data['nickname'],
            $data['room_number'] ?? null,
            $data['capacity'] ?? 25,
            $data['sort_order'] ?? 0,
            $data['is_active'] ?? 1,
        ]);
        return (int)Database::lastInsertId();
    }

    public static function update(int $id, array $data): bool
    {
        $sql = "UPDATE classes SET department_id = ?, key_stage_id = ?, name = ?, nickname = ?, room_number = ?, capacity = ?, sort_order = ?, is_active = ?
                WHERE id = ?";
        Database::query($sql, [
            $data['department_id'],
            $data['key_stage_id'] ?: null,
            $data['name'],
            $data['nickname'],
            $data['room_number'] ?? null,
            $data['capacity'] ?? 25,
            $data['sort_order'] ?? 0,
            $data['is_active'] ?? 1,
            $id,
        ]);
        return true;
    }

    public static function getKeyStages(): array
    {
        return Database::fetchAll("SELECT * FROM key_stages ORDER BY department_id ASC, sort_order ASC");
    }
}
