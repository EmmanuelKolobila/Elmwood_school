<?php
/**
 * Website Page CMS Content Model
 * Elmwood International School
 */

declare(strict_types=1);

namespace App\Models;

use App\Helpers\Database;

class WebsitePage
{
    /**
     * Get all editable website pages
     */
    public static function all(): array
    {
        return Database::fetchAll("
            SELECT wp.*, u.first_name as editor_first_name, u.last_name as editor_last_name
            FROM website_pages wp
            LEFT JOIN users u ON u.id = wp.updated_by
            ORDER BY wp.id ASC
        ");
    }

    /**
     * Find by page key (e.g. 'home', 'about', 'academics', 'admissions', 'contact')
     */
    public static function findByKey(string $key): ?array
    {
        return Database::fetch("SELECT * FROM website_pages WHERE page_key = ? LIMIT 1", [$key]);
    }

    /**
     * Update page content
     */
    public static function updatePage(string $key, array $data, int $userId): bool
    {
        $db = Database::getConnection();
        $stmt = $db->prepare("
            UPDATE website_pages 
            SET title = ?, 
                subtitle = ?, 
                content = ?, 
                meta_description = ?, 
                updated_by = ?, 
                updated_at = NOW()
            WHERE page_key = ?
        ");
        return $stmt->execute([
            trim((string)$data['title']),
            trim((string)($data['subtitle'] ?? '')),
            trim((string)$data['content']),
            trim((string)($data['meta_description'] ?? '')),
            $userId,
            $key,
        ]);
    }
}
