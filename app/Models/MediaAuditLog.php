<?php
/**
 * Immutable Live Activities & Media Audit Log Model
 * Elmwood International School
 */

declare(strict_types=1);

namespace App\Models;

use App\Helpers\Auth;
use App\Helpers\Database;

class MediaAuditLog
{
    public static function record(
        string $action,
        string $entityType,
        string $entityId,
        array $context = []
    ): void {
        try {
            $user = Auth::user();
            $actorId = $context['actor_user_id'] ?? ($user['id'] ?? null);
            $actorRole = $context['actor_role'] ?? Auth::primaryRole();

            Database::query("
                INSERT INTO media_audit_logs
                (action, entity_type, entity_id, actor_user_id, actor_role, post_id, media_id,
                 class_id, student_id, summary, old_value_json, new_value_json, ip_address, created_at)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, NOW())
            ", [
                $action,
                $entityType,
                $entityId,
                $actorId,
                $actorRole,
                $context['post_id'] ?? null,
                $context['media_id'] ?? null,
                $context['class_id'] ?? null,
                $context['student_id'] ?? null,
                $context['summary'] ?? null,
                isset($context['old_value']) ? json_encode($context['old_value'], JSON_UNESCAPED_UNICODE) : null,
                isset($context['new_value']) ? json_encode($context['new_value'], JSON_UNESCAPED_UNICODE) : null,
                $_SERVER['REMOTE_ADDR'] ?? null,
            ]);
        } catch (\Throwable $e) {
            error_log('MediaAuditLog error: ' . $e->getMessage());
        }
    }

    public static function search(array $filters = [], int $page = 1, int $perPage = 30): array
    {
        $where = ['1=1'];
        $params = [];

        if (!empty($filters['action'])) {
            $where[] = 'mal.action = ?';
            $params[] = $filters['action'];
        }
        if (!empty($filters['class_id'])) {
            $where[] = 'mal.class_id = ?';
            $params[] = (int)$filters['class_id'];
        }
        if (!empty($filters['date_from'])) {
            $where[] = 'DATE(mal.created_at) >= ?';
            $params[] = $filters['date_from'];
        }
        if (!empty($filters['date_to'])) {
            $where[] = 'DATE(mal.created_at) <= ?';
            $params[] = $filters['date_to'];
        }
        if (!empty($filters['search'])) {
            $q = '%' . trim($filters['search']) . '%';
            $where[] = '(mal.action LIKE ? OR mal.summary LIKE ? OR u.first_name LIKE ? OR u.last_name LIKE ? OR sap.title LIKE ?)';
            array_push($params, $q, $q, $q, $q, $q);
        }

        $whereSql = implode(' AND ', $where);
        $total = (int)Database::fetchColumn("
            SELECT COUNT(*)
            FROM media_audit_logs mal
            LEFT JOIN users u ON u.id = mal.actor_user_id
            LEFT JOIN school_activity_posts sap ON sap.id = mal.post_id
            WHERE {$whereSql}
        ", $params);

        $offset = max(0, ($page - 1) * $perPage);
        $rows = Database::fetchAll("
            SELECT mal.*,
                   u.first_name as actor_first, u.last_name as actor_last,
                   c.name as class_name, c.nickname as class_nickname,
                   sap.title as post_title, sap.post_code,
                   st.first_name as student_first, st.last_name as student_last
            FROM media_audit_logs mal
            LEFT JOIN users u ON u.id = mal.actor_user_id
            LEFT JOIN classes c ON c.id = mal.class_id
            LEFT JOIN school_activity_posts sap ON sap.id = mal.post_id
            LEFT JOIN students st ON st.id = mal.student_id
            WHERE {$whereSql}
            ORDER BY mal.created_at DESC, mal.id DESC
            LIMIT {$perPage} OFFSET {$offset}
        ", $params);

        return [
            'rows'        => $rows,
            'total'       => $total,
            'page'        => $page,
            'per_page'    => $perPage,
            'total_pages' => max(1, (int)ceil($total / $perPage)),
        ];
    }

    public static function getDistinctActions(): array
    {
        return Database::fetchAll("SELECT DISTINCT action FROM media_audit_logs ORDER BY action ASC");
    }
}
