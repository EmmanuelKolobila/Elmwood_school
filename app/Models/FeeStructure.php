<?php
/**
 * Fee Structure Model
 * Elmwood International School
 */

declare(strict_types=1);

namespace App\Models;

use App\Helpers\Database;

class FeeStructure
{
    /**
     * Get all fee structures for an academic year and term
     */
    public static function all(?int $yearId = null, ?int $termId = null): array
    {
        $sql = "
            SELECT fs.*, 
                   y.name as year_name, 
                   t.name as term_name,
                   d.name as department_name, d.code as department_code,
                   c.name as class_name, c.nickname as class_nickname
            FROM fee_structures fs
            JOIN academic_years y ON y.id = fs.academic_year_id
            JOIN academic_terms t ON t.id = fs.term_id
            LEFT JOIN departments d ON d.id = fs.department_id
            LEFT JOIN classes c ON c.id = fs.class_id
            WHERE 1=1
        ";
        $params = [];

        if ($yearId) {
            $sql .= " AND fs.academic_year_id = ?";
            $params[] = $yearId;
        }

        if ($termId) {
            $sql .= " AND fs.term_id = ?";
            $params[] = $termId;
        }

        $sql .= " ORDER BY fs.id DESC";

        return Database::fetchAll($sql, $params);
    }

    /**
     * Find single structure by ID
     */
    public static function find(int $id): ?array
    {
        return Database::fetchOne("
            SELECT fs.*, 
                   y.name as year_name, 
                   t.name as term_name,
                   d.name as department_name,
                   c.name as class_name
            FROM fee_structures fs
            JOIN academic_years y ON y.id = fs.academic_year_id
            JOIN academic_terms t ON t.id = fs.term_id
            LEFT JOIN departments d ON d.id = fs.department_id
            LEFT JOIN classes c ON c.id = fs.class_id
            WHERE fs.id = ?
        ", [$id]);
    }

    /**
     * Create fee structure item
     */
    public static function create(array $data): int
    {
        $sql = "
            INSERT INTO fee_structures (academic_year_id, term_id, department_id, class_id, fee_title, amount, description, created_at)
            VALUES (?, ?, ?, ?, ?, ?, ?, NOW())
        ";
        Database::query($sql, [
            $data['academic_year_id'],
            $data['term_id'],
            $data['department_id'] ?: null,
            $data['class_id'] ?: null,
            $data['fee_title'],
            $data['amount'],
            $data['description'] ?? null,
        ]);

        return (int)Database::lastInsertId();
    }

    /**
     * Delete fee structure
     */
    public static function delete(int $id): bool
    {
        Database::query("DELETE FROM fee_structures WHERE id = ?", [$id]);
        return true;
    }
}
