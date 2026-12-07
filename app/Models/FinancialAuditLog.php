<?php
/**
 * Financial Audit Log Model
 * Tracks every financial creation, modification, payment, verification, refund, adjustment, and export
 * Elmwood International School
 */

declare(strict_types=1);

namespace App\Models;

use App\Helpers\AuditLogger;
use App\Helpers\Database;
use Throwable;

class FinancialAuditLog
{
    public static function record(
        ?int $userId,
        ?string $roleKey,
        string $action,
        string $entityType,
        ?string $entityId = null,
        ?int $studentId = null,
        mixed $previousValue = null,
        mixed $newValue = null,
        ?string $reason = null
    ): void {
        try {
            $db = Database::getConnection();
            $ip = $_SERVER['REMOTE_ADDR'] ?? '127.0.0.1';
            $userAgent = substr($_SERVER['HTTP_USER_AGENT'] ?? '', 0, 255);

            $prevJson = $previousValue !== null ? json_encode($previousValue, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) : null;
            $newJson = $newValue !== null ? json_encode($newValue, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) : null;

            $stmt = $db->prepare("
                INSERT INTO financial_audit_logs
                (user_id, role_key, action, entity_type, entity_id, student_id, previous_value, new_value, reason, ip_address, user_agent, created_at)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, NOW())
            ");
            $stmt->execute([
                $userId,
                $roleKey,
                $action,
                $entityType,
                $entityId,
                $studentId,
                $prevJson,
                $newJson,
                $reason,
                $ip,
                $userAgent,
            ]);

            // Mirror to system-wide audit_logs
            AuditLogger::log($userId, $roleKey, $action, 'finance_' . $entityType, $entityId, $previousValue, $newValue);
        } catch (Throwable $e) {
            error_log('FinancialAuditLog failure: ' . $e->getMessage());
        }
    }

    public static function list(array $filters = [], int $page = 1, int $perPage = 30): array
    {
        $where = ['1=1'];
        $params = [];

        if (!empty($filters['entity_type'])) {
            $where[] = 'fal.entity_type = ?';
            $params[] = $filters['entity_type'];
        }
        if (!empty($filters['action'])) {
            $where[] = 'fal.action LIKE ?';
            $params[] = '%' . trim($filters['action']) . '%';
        }
        if (!empty($filters['student_id'])) {
            $where[] = 'fal.student_id = ?';
            $params[] = (int)$filters['student_id'];
        }
        if (!empty($filters['date_from'])) {
            $where[] = 'DATE(fal.created_at) >= ?';
            $params[] = $filters['date_from'];
        }
        if (!empty($filters['date_to'])) {
            $where[] = 'DATE(fal.created_at) <= ?';
            $params[] = $filters['date_to'];
        }

        $whereSql = implode(' AND ', $where);
        $total = (int)Database::fetchColumn("SELECT COUNT(*) FROM financial_audit_logs fal WHERE {$whereSql}", $params);

        $offset = max(0, ($page - 1) * $perPage);
        $rows = Database::fetchAll("
            SELECT fal.*,
                   u.first_name, u.last_name, u.username,
                   s.student_id as student_code, s.first_name as student_first, s.last_name as student_last
            FROM financial_audit_logs fal
            LEFT JOIN users u ON u.id = fal.user_id
            LEFT JOIN students s ON s.id = fal.student_id
            WHERE {$whereSql}
            ORDER BY fal.created_at DESC, fal.id DESC
            LIMIT {$perPage} OFFSET {$offset}
        ", $params);

        return [
            'rows'       => $rows,
            'total'      => $total,
            'page'       => $page,
            'per_page'   => $perPage,
            'total_pages'=> max(1, (int)ceil($total / $perPage)),
        ];
    }

    public static function recent(int $limit = 15): array
    {
        return Database::fetchAll("
            SELECT fal.*,
                   u.first_name, u.last_name,
                   s.student_id as student_code, s.first_name as student_first, s.last_name as student_last
            FROM financial_audit_logs fal
            LEFT JOIN users u ON u.id = fal.user_id
            LEFT JOIN students s ON s.id = fal.student_id
            ORDER BY fal.created_at DESC, fal.id DESC
            LIMIT ?
        ", [$limit]);
    }
}
