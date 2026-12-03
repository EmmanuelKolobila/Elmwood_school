<?php
/**
 * Academic Year & Terms Model
 * Elmwood International School
 */

declare(strict_types=1);

namespace App\Models;

use App\Helpers\Database;

class AcademicYear
{
    public static function all(): array
    {
        $years = Database::fetchAll("SELECT * FROM academic_years ORDER BY start_date DESC");
        foreach ($years as &$yr) {
            $yr['terms'] = self::getTerms((int)$yr['id']);
        }
        return $years;
    }

    public static function find(int $id): ?array
    {
        $year = Database::fetchOne("SELECT * FROM academic_years WHERE id = ?", [$id]);
        if ($year) {
            $year['terms'] = self::getTerms($id);
        }
        return $year;
    }

    public static function getCurrent(): ?array
    {
        $year = Database::fetchOne("SELECT * FROM academic_years WHERE is_current = 1 LIMIT 1");
        if ($year) {
            $year['terms'] = self::getTerms((int)$year['id']);
            $year['current_term'] = self::getCurrentTerm();
        }
        return $year;
    }

    public static function getCurrentYear(): ?array
    {
        return self::getCurrent();
    }

    public static function setCurrent(int $id): bool
    {
        Database::query("UPDATE academic_years SET is_current = 0");
        Database::query("UPDATE academic_years SET is_current = 1 WHERE id = ?", [$id]);
        Database::query("UPDATE system_settings SET setting_value = ? WHERE setting_key = 'academic_year_id'", [(string)$id]);
        return true;
    }

    public static function create(array $data): int
    {
        if (!empty($data['is_current'])) {
            Database::query("UPDATE academic_years SET is_current = 0");
        }

        $sql = "INSERT INTO academic_years (name, start_date, end_date, is_current) VALUES (?, ?, ?, ?)";
        Database::query($sql, [
            $data['name'],
            $data['start_date'],
            $data['end_date'],
            !empty($data['is_current']) ? 1 : 0,
        ]);
        $id = (int)Database::lastInsertId();

        if (!empty($data['is_current'])) {
            Database::query("UPDATE system_settings SET setting_value = ? WHERE setting_key = 'academic_year_id'", [(string)$id]);
        }

        return $id;
    }

    public static function update(int $id, array $data): bool
    {
        if (!empty($data['is_current'])) {
            Database::query("UPDATE academic_years SET is_current = 0");
        }

        $sql = "UPDATE academic_years SET name = ?, start_date = ?, end_date = ?, is_current = ? WHERE id = ?";
        Database::query($sql, [
            $data['name'],
            $data['start_date'],
            $data['end_date'],
            !empty($data['is_current']) ? 1 : 0,
            $id,
        ]);

        if (!empty($data['is_current'])) {
            Database::query("UPDATE system_settings SET setting_value = ? WHERE setting_key = 'academic_year_id'", [(string)$id]);
        }

        return true;
    }

    public static function getTerms(int $yearId): array
    {
        return Database::fetchAll("
            SELECT * FROM academic_terms 
            WHERE academic_year_id = ? 
            ORDER BY term_number ASC
        ", [$yearId]);
    }

    public static function getCurrentTerm(): ?array
    {
        return Database::fetchOne("
            SELECT t.*, y.name as year_name 
            FROM academic_terms t
            JOIN academic_years y ON y.id = t.academic_year_id
            WHERE t.is_current = 1 
            LIMIT 1
        ");
    }

    public static function setCurrentTerm(int $termId): bool
    {
        Database::query("UPDATE academic_terms SET is_current = 0");
        Database::query("UPDATE academic_terms SET is_current = 1 WHERE id = ?", [$termId]);
        Database::query("UPDATE system_settings SET setting_value = ? WHERE setting_key = 'academic_term_id'", [(string)$termId]);
        return true;
    }

    public static function createTerm(array $data): int
    {
        if (!empty($data['is_current'])) {
            Database::query("UPDATE academic_terms SET is_current = 0");
        }

        $sql = "INSERT INTO academic_terms (academic_year_id, name, term_number, start_date, end_date, is_current)
                VALUES (?, ?, ?, ?, ?, ?)";
        Database::query($sql, [
            $data['academic_year_id'],
            $data['name'],
            $data['term_number'],
            $data['start_date'],
            $data['end_date'],
            !empty($data['is_current']) ? 1 : 0,
        ]);
        return (int)Database::lastInsertId();
    }
}
