<?php
/**
 * Audit Logger Helper
 * Tracks all security, administrative, and data modifications
 * Elmwood International School
 */

declare(strict_types=1);

namespace App\Helpers;

use Throwable;

class AuditLogger
{
    /**
     * Log an action in the database
     */
    public static function log(
        ?int $userId,
        ?string $roleKey,
        string $action,
        string $module,
        ?string $recordId = null,
        mixed $oldValues = null,
        mixed $newValues = null
    ): void {
        try {
            $db = Database::getConnection();

            $ip = $_SERVER['REMOTE_ADDR'] ?? '127.0.0.1';
            $userAgent = substr($_SERVER['HTTP_USER_AGENT'] ?? '', 0, 255);

            $oldStr = $oldValues !== null ? json_encode($oldValues, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) : null;
            $newStr = $newValues !== null ? json_encode($newValues, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) : null;

            $stmt = $db->prepare("
                INSERT INTO audit_logs 
                (user_id, role_key, action, module, record_id, old_values, new_values, ip_address, user_agent, created_at)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, NOW())
            ");
            $stmt->execute([
                $userId,
                $roleKey,
                $action,
                $module,
                $recordId,
                $oldStr,
                $newStr,
                $ip,
                $userAgent
            ]);
        } catch (Throwable $e) {
            // Fail silently to avoid breaking primary workflows, but write to error log
            error_log("Failed to write audit log: " . $e->getMessage());
        }
    }
}
