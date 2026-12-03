<?php
/**
 * Department Model
 * Elmwood International School
 */

declare(strict_types=1);

namespace App\Models;

use App\Helpers\Database;

class Department
{
    public static function all(bool $activeOnly = false): array
    {
        $sql = "SELECT * FROM departments";
        if ($activeOnly) {
            $sql .= " WHERE is_active = 1";
        }
        $sql .= " ORDER BY sort_order ASC, name ASC";
        return Database::fetchAll($sql);
    }

    public static function find(int $id): ?array
    {
        return Database::fetchOne("SELECT * FROM departments WHERE id = ?", [$id]);
    }

    public static function withClasses(): array
    {
        $departments = self::all(true);
        foreach ($departments as &$dept) {
            $dept['classes'] = Database::fetchAll("
                SELECT c.*, ks.name as key_stage_name, ks.code as key_stage_code
                FROM classes c
                LEFT JOIN key_stages ks ON ks.id = c.key_stage_id
                WHERE c.department_id = ?
                ORDER BY c.sort_order ASC, c.name ASC
            ", [$dept['id']]);
        }
        return $departments;
    }

    public static function create(array $data): int
    {
        $sql = "INSERT INTO departments (name, code, description, sort_order, is_active) VALUES (?, ?, ?, ?, ?)";
        Database::query($sql, [
            $data['name'],
            $data['code'],
            $data['description'] ?? null,
            $data['sort_order'] ?? 0,
            $data['is_active'] ?? 1,
        ]);
        return (int)Database::lastInsertId();
    }

    public static function update(int $id, array $data): bool
    {
        $sql = "UPDATE departments SET name = ?, code = ?, description = ?, sort_order = ?, is_active = ? WHERE id = ?";
        Database::query($sql, [
            $data['name'],
            $data['code'],
            $data['description'] ?? null,
            $data['sort_order'] ?? 0,
            $data['is_active'] ?? 1,
            $id,
        ]);
        return true;
    }
}
