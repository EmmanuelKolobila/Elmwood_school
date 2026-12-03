<?php
/**
 * Learning Material Model
 * Elmwood International School
 */

declare(strict_types=1);

namespace App\Models;

use App\Helpers\Database;

class LearningMaterial
{
    public static function forClass(int $classId, bool $publishedOnly = false): array
    {
        $sql = "
            SELECT lm.*, s.name as subject_name, s.code as subject_code,
                   u.first_name as teacher_first, u.last_name as teacher_last
            FROM learning_materials lm
            JOIN subjects s ON s.id = lm.subject_id
            JOIN teachers t ON t.id = lm.teacher_id
            JOIN users u ON u.id = t.user_id
            WHERE lm.class_id = ?
        ";
        if ($publishedOnly) {
            $sql .= " AND lm.is_published = 1";
        }
        $sql .= " ORDER BY lm.created_at DESC";

        return Database::fetchAll($sql, [$classId]);
    }

    public static function create(array $data): int
    {
        $sql = "
            INSERT INTO learning_materials (class_id, subject_id, teacher_id, title, description, file_path, file_type, file_size, is_published, created_at)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, NOW())
        ";
        Database::query($sql, [
            $data['class_id'],
            $data['subject_id'],
            $data['teacher_id'],
            $data['title'],
            $data['description'] ?? null,
            $data['file_path'],
            $data['file_type'] ?? 'document',
            $data['file_size'] ?? 0,
            !empty($data['is_published']) ? 1 : 0,
        ]);

        return (int)Database::lastInsertId();
    }
}
