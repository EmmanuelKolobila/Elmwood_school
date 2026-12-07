<?php
/**
 * Academic Audit Log Model
 * Tracks all academic actions, result edits, permissions, approvals, and report publications
 * Elmwood International School
 */

declare(strict_types=1);

namespace App\Models;

use App\Helpers\Auth;
use App\Helpers\Database;

class AcademicAuditLog
{
    /**
     * Record an immutable academic audit event
     */
    public static function record(
        string $action,
        string $entityType,
        ?string $entityId = null,
        array $context = []
    ): void {
        $user = Auth::user();
        $userId = $context['user_id'] ?? ($user ? (int)$user['id'] : null);
        $userName = $context['user_name'] ?? ($user ? trim(($user['first_name'] ?? '') . ' ' . ($user['last_name'] ?? '')) : 'System');
        $userRole = $context['user_role'] ?? Auth::primaryRole();

        $prev = isset($context['previous_value'])
            ? (is_string($context['previous_value']) ? $context['previous_value'] : json_encode($context['previous_value']))
            : null;
        $next = isset($context['new_value'])
            ? (is_string($context['new_value']) ? $context['new_value'] : json_encode($context['new_value']))
            : null;

        try {
            $db = Database::getConnection();
            $stmt = $db->prepare("
                INSERT INTO academic_audit_logs
                (user_id, user_name, user_role, action, entity_type, entity_id,
                 student_id, class_id, subject_id, academic_year_id, term_id,
                 previous_value, new_value, reason, ip_address, created_at)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, NOW())
            ");
            $stmt->execute([
                $userId,
                $userName,
                $userRole,
                $action,
                $entityType,
                $entityId,
                $context['student_id'] ?? null,
                $context['class_id'] ?? null,
                $context['subject_id'] ?? null,
                $context['academic_year_id'] ?? null,
                $context['term_id'] ?? null,
                $prev,
                $next,
                $context['reason'] ?? null,
                $_SERVER['REMOTE_ADDR'] ?? '127.0.0.1',
            ]);
        } catch (\Throwable $e) {
            error_log('AcademicAuditLog error: ' . $e->getMessage());
        }
    }

    /**
     * Fetch filtered & paginated audit logs for administrators
     */
    public static function search(array $filters = [], int $page = 1, int $perPage = 25): array
    {
        $where = ['1=1'];
        $params = [];

        if (!empty($filters['action'])) {
            $where[] = 'aal.action = ?';
            $params[] = $filters['action'];
        }
        if (!empty($filters['entity_type'])) {
            $where[] = 'aal.entity_type = ?';
            $params[] = $filters['entity_type'];
        }
        if (!empty($filters['class_id'])) {
            $where[] = 'aal.class_id = ?';
            $params[] = (int)$filters['class_id'];
        }
        if (!empty($filters['subject_id'])) {
            $where[] = 'aal.subject_id = ?';
            $params[] = (int)$filters['subject_id'];
        }
        if (!empty($filters['academic_year_id'])) {
            $where[] = 'aal.academic_year_id = ?';
            $params[] = (int)$filters['academic_year_id'];
        }
        if (!empty($filters['term_id'])) {
            $where[] = 'aal.term_id = ?';
            $params[] = (int)$filters['term_id'];
        }
        if (!empty($filters['date_from'])) {
            $where[] = 'DATE(aal.created_at) >= ?';
            $params[] = $filters['date_from'];
        }
        if (!empty($filters['date_to'])) {
            $where[] = 'DATE(aal.created_at) <= ?';
            $params[] = $filters['date_to'];
        }
        if (!empty($filters['search'])) {
            $term = '%' . trim($filters['search']) . '%';
            $where[] = '(aal.user_name LIKE ? OR aal.action LIKE ? OR aal.reason LIKE ? OR s.first_name LIKE ? OR s.last_name LIKE ?)';
            array_push($params, $term, $term, $term, $term, $term);
        }

        $whereSql = implode(' AND ', $where);
        $total = (int)Database::fetchColumn("
            SELECT COUNT(*)
            FROM academic_audit_logs aal
            LEFT JOIN students s ON s.id = aal.student_id
            WHERE {$whereSql}
        ", $params);

        $offset = max(0, ($page - 1) * $perPage);
        $sql = "
            SELECT aal.*,
                   s.first_name as student_first, s.last_name as student_last, s.student_id as student_code,
                   c.name as class_name, c.nickname as class_nickname,
                   sub.name as subject_name, sub.code as subject_code,
                   y.name as year_name, t.name as term_name
            FROM academic_audit_logs aal
            LEFT JOIN students s ON s.id = aal.student_id
            LEFT JOIN classes c ON c.id = aal.class_id
            LEFT JOIN subjects sub ON sub.id = aal.subject_id
            LEFT JOIN academic_years y ON y.id = aal.academic_year_id
            LEFT JOIN academic_terms t ON t.id = aal.term_id
            WHERE {$whereSql}
            ORDER BY aal.created_at DESC, aal.id DESC
            LIMIT {$perPage} OFFSET {$offset}
        ";

        return [
            'rows'        => Database::fetchAll($sql, $params),
            'total'       => $total,
            'page'        => $page,
            'per_page'    => $perPage,
            'total_pages' => max(1, (int)ceil($total / $perPage)),
        ];
    }

    /**
     * Distinct actions for filter dropdown
     */
    public static function getDistinctActions(): array
    {
        return Database::fetchAll("SELECT DISTINCT action FROM academic_audit_logs ORDER BY action ASC");
    }
}
