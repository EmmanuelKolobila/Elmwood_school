<?php
/**
 * Assignment Model
 * Elmwood International School
 */

declare(strict_types=1);

namespace App\Models;

use App\Helpers\Database;

class Assignment
{
    public static function forClass(int $classId, bool $publishedOnly = false): array
    {
        $sql = "
            SELECT a.*, s.name as subject_name, s.code as subject_code,
                   u.first_name as teacher_first, u.last_name as teacher_last
            FROM assignments a
            JOIN subjects s ON s.id = a.subject_id
            JOIN teachers t ON t.id = a.teacher_id
            JOIN users u ON u.id = t.user_id
            WHERE a.class_id = ?
        ";
        if ($publishedOnly) {
            $sql .= " AND a.is_published = 1";
        }
        $sql .= " ORDER BY a.due_date DESC";

        return Database::fetchAll($sql, [$classId]);
    }

    public static function create(array $data): int
    {
        $sql = "
            INSERT INTO assignments (class_id, subject_id, teacher_id, title, description, due_date, max_marks, attachment_path, is_published, created_at)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, NOW())
        ";
        Database::query($sql, [
            $data['class_id'],
            $data['subject_id'],
            $data['teacher_id'],
            $data['title'],
            $data['description'],
            $data['due_date'],
            $data['max_marks'] ?? 100.0,
            $data['attachment_path'] ?? null,
            !empty($data['is_published']) ? 1 : 0,
        ]);

        return (int)Database::lastInsertId();
    }

    public static function find(int $id): ?array
    {
        return Database::fetchOne("
            SELECT a.*, s.name as subject_name, s.code as subject_code,
                   c.name as class_name, c.nickname as class_nickname,
                   u.first_name as teacher_first, u.last_name as teacher_last
            FROM assignments a
            JOIN subjects s ON s.id = a.subject_id
            JOIN classes c ON c.id = a.class_id
            JOIN teachers t ON t.id = a.teacher_id
            JOIN users u ON u.id = t.user_id
            WHERE a.id = ?
        ", [$id]);
    }
}
