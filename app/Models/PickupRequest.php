<?php
/**
 * Pickup Request Model
 * Enhanced for Drop-off, Pickup, GPS Alerts, Status Events, and Permanent Movement History
 * Elmwood International School
 */

declare(strict_types=1);

namespace App\Models;

use App\Helpers\Database;
use App\Models\Notification;

class PickupRequest
{
    /**
     * Generate unique request code (e.g. EIS-REQ-2026-A1B2C3)
     */
    public static function generateRequestCode(): string
    {
        $year = date('Y');
        do {
            $code = 'EIS-REQ-' . $year . '-' . strtoupper(bin2hex(random_bytes(3)));
            $existing = Database::fetch("SELECT id FROM pickup_requests WHERE request_code = ? LIMIT 1", [$code]);
        } while ($existing);

        return $code;
    }

    /**
     * Create a new pickup request with snapshot fields and initial event log
     */
    public static function create(array $data): int
    {
        $db = Database::getConnection();
        $code = self::generateRequestCode();
        $studentId = (int)$data['student_id'];
        $parentId = (int)$data['parent_id'];
        $pickupPersonId = !empty($data['pickup_person_id']) ? (int)$data['pickup_person_id'] : null;
        $pickupDate = $data['pickup_date'] ?? date('Y-m-d');
        $status = $data['status'] ?? 'Pickup Requested';
        $notes = $data['notes'] ?? null;

        // Fetch student & class & parent details for permanent snapshot
        $info = Database::fetch("
            SELECT s.first_name, s.last_name, s.student_id as student_code,
                   c.id as class_id, c.name as class_name, c.nickname as class_nickname,
                   d.id as department_id, d.name as department_name,
                   pu.first_name as parent_first_name, pu.last_name as parent_last_name
            FROM students s
            JOIN classes c ON c.id = s.current_class_id
            JOIN departments d ON d.id = s.department_id
            JOIN parents p ON p.id = ?
            JOIN users pu ON pu.id = p.user_id
            WHERE s.id = ?
            LIMIT 1
        ", [$parentId, $studentId]);

        $studentName = $info ? ($info['first_name'] . ' ' . $info['last_name']) : 'Student';
        $className = $info ? ($info['class_name'] . ($info['class_nickname'] ? ' (' . $info['class_nickname'] . ')' : '')) : 'Class';
        $classId = $info ? (int)$info['class_id'] : null;
        $deptName = $info ? $info['department_name'] : 'Department';
        $deptId = $info ? (int)$info['department_id'] : null;
        $parentName = $info ? ($info['parent_first_name'] . ' ' . $info['parent_last_name']) : 'Parent';

        $password = !empty($data['pickup_password']) ? trim((string)$data['pickup_password']) : null;

        $stmt = $db->prepare("
            INSERT INTO pickup_requests 
            (request_code, student_id, parent_id, pickup_person_id, pickup_date, status, notes, pickup_password,
             student_name_at_pickup, class_id_at_pickup, class_name_at_pickup, department_id_at_pickup, department_name_at_pickup, parent_name_at_pickup,
             requested_at, gps_started_at, created_at, updated_at)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, NOW(), ?, NOW(), NOW())
        ");

        $gpsStartedAt = ($status === 'Parent on the Way') ? date('Y-m-d H:i:s') : null;

        $stmt->execute([
            $code,
            $studentId,
            $parentId,
            $pickupPersonId,
            $pickupDate,
            $status,
            $notes,
            $password,
            $studentName,
            $classId,
            $className,
            $deptId,
            $deptName,
            $parentName,
            $gpsStartedAt,
        ]);

        $requestId = (int)$db->lastInsertId();

        // Log initial event into pickup_status_events
        self::logStatusEvent($requestId, $status, "Pickup request initiated: {$status}", (int)($data['user_id'] ?? $parentId));

        return $requestId;
    }

    /**
     * Log a status transition into pickup_status_events
     */
    public static function logStatusEvent(int $requestId, string $status, ?string $notes = null, ?int $userId = null, ?array $metadata = null): void
    {
        $db = Database::getConnection();
        $stmt = $db->prepare("
            INSERT INTO pickup_status_events (pickup_request_id, status, notes, triggered_by_user_id, metadata, created_at)
            VALUES (?, ?, ?, ?, ?, NOW())
        ");
        $stmt->execute([
            $requestId,
            $status,
            $notes,
            $userId,
            $metadata ? json_encode($metadata) : null,
        ]);
    }

    /**
     * Find pickup request by ID with complete relationships
     */
    public static function find(int $id): ?array
    {
        return Database::fetch("
            SELECT pr.*, 
                   s.first_name as student_first_name, s.last_name as student_last_name, s.student_id as student_code, s.photo as student_photo,
                   c.name as class_name, c.nickname as class_nickname,
                   d.name as department_name,
                   pu.first_name as parent_first_name, pu.last_name as parent_last_name, pu.phone as parent_phone, pu.avatar as parent_avatar,
                   app.full_name as person_name, app.relationship as person_relation, app.phone_number as person_phone,
                   app.id_type as person_id_type, app.id_number as person_id_number, app.photo as person_photo,
                   pqr.id as qr_auth_id, pqr.token_hash, pqr.original_token_hint, pqr.valid_from, pqr.valid_until,
                   pqr.is_used, pqr.used_at, pqr.is_revoked
            FROM pickup_requests pr
            JOIN students s ON s.id = pr.student_id
            JOIN classes c ON c.id = s.current_class_id
            JOIN departments d ON d.id = s.department_id
            JOIN parents p ON p.id = pr.parent_id
            JOIN users pu ON pu.id = p.user_id
            LEFT JOIN authorised_pickup_persons app ON app.id = pr.pickup_person_id
            LEFT JOIN pickup_qr_authorisations pqr ON pqr.pickup_request_id = pr.id
            WHERE pr.id = ?
            LIMIT 1
        ", [$id]);
    }

    /**
     * Find by request code
     */
    public static function findByCode(string $code): ?array
    {
        return Database::fetch("
            SELECT pr.*, 
                   s.first_name as student_first_name, s.last_name as student_last_name, s.student_id as student_code, s.photo as student_photo,
                   c.name as class_name, c.nickname as class_nickname,
                   pu.first_name as parent_first_name, pu.last_name as parent_last_name,
                   app.full_name as person_name, app.relationship as person_relation, app.phone_number as person_phone
            FROM pickup_requests pr
            JOIN students s ON s.id = pr.student_id
            JOIN classes c ON c.id = s.current_class_id
            JOIN parents p ON p.id = pr.parent_id
            JOIN users pu ON pu.id = p.user_id
            LEFT JOIN authorised_pickup_persons app ON app.id = pr.pickup_person_id
            WHERE pr.request_code = ?
            LIMIT 1
        ", [$code]);
    }

    /**
     * Get active request for a student on a specific date (defaults to today)
     */
    public static function getActiveForStudent(int $studentId, ?string $date = null): ?array
    {
        $date = $date ?? date('Y-m-d');
        return Database::fetch("
            SELECT pr.*, 
                   s.first_name as student_first_name, s.last_name as student_last_name, s.student_id as student_code, s.photo as student_photo,
                   c.name as class_name, c.nickname as class_nickname,
                   d.name as department_name,
                   app.full_name as person_name, app.relationship as person_relation, app.phone_number as person_phone,
                   app.id_type as person_id_type, app.id_number as person_id_number, app.photo as person_photo,
                   pqr.id as qr_auth_id, pqr.original_token_hint, pqr.valid_from, pqr.valid_until,
                   pqr.is_used, pqr.used_at, pqr.is_revoked,
                   COALESCE(pr.pickup_password, pqr.pickup_password, pqr.original_token_hint) as pickup_password
            FROM pickup_requests pr
            JOIN students s ON s.id = pr.student_id
            JOIN classes c ON c.id = s.current_class_id
            JOIN departments d ON d.id = s.department_id
            LEFT JOIN authorised_pickup_persons app ON app.id = pr.pickup_person_id
            LEFT JOIN pickup_qr_authorisations pqr ON pqr.pickup_request_id = pr.id
            WHERE pr.student_id = ? AND pr.pickup_date = ? AND pr.status != 'Pickup Cancelled'
            ORDER BY pr.id DESC
            LIMIT 1
        ", [$studentId, $date]);
    }

    /**
     * Get permanent chronological pickup history for a student
     */
    public static function getHistoryForStudent(int $studentId, int $limit = 50): array
    {
        return Database::fetchAll("
            SELECT pr.*, 
                   app.full_name as person_name, app.relationship as person_relation,
                   pqr.is_used, pqr.used_at, pqr.is_revoked,
                   u.first_name as staff_first_name, u.last_name as staff_last_name
            FROM pickup_requests pr
            LEFT JOIN authorised_pickup_persons app ON app.id = pr.pickup_person_id
            LEFT JOIN pickup_qr_authorisations pqr ON pqr.pickup_request_id = pr.id
            LEFT JOIN users u ON u.id = pqr.used_by_staff_id
            WHERE pr.student_id = ?
            ORDER BY pr.pickup_date DESC, pr.id DESC
            LIMIT ?
        ", [$studentId, $limit]);
    }

    /**
     * Get all pickup history records for parent's linked children
     */
    public static function getByParent(int $parentId, int $limit = 50): array
    {
        return Database::fetchAll("
            SELECT pr.*, 
                   s.first_name as student_first_name, s.last_name as student_last_name, s.student_id as student_code, s.photo as student_photo,
                   c.name as class_name, c.nickname as class_nickname,
                   app.full_name as person_name, app.relationship as person_relation,
                   pqr.is_used, pqr.used_at, pqr.is_revoked,
                   u.first_name as staff_first_name, u.last_name as staff_last_name
            FROM pickup_requests pr
            JOIN students s ON s.id = pr.student_id
            JOIN classes c ON c.id = s.current_class_id
            LEFT JOIN authorised_pickup_persons app ON app.id = pr.pickup_person_id
            LEFT JOIN pickup_qr_authorisations pqr ON pqr.pickup_request_id = pr.id
            LEFT JOIN users u ON u.id = pqr.used_by_staff_id
            WHERE pr.parent_id = ?
            ORDER BY pr.pickup_date DESC, pr.id DESC
            LIMIT ?
        ", [$parentId, $limit]);
    }

    /**
     * Daily pickup monitor feed for Gate / Reception / Admin
     */
    public static function getDailyFeed(?string $date = null, ?string $statusFilter = null): array
    {
        $date = $date ?? date('Y-m-d');
        $params = [$date];
        $whereStatus = '';

        if (!empty($statusFilter)) {
            $whereStatus = "AND pr.status = ?";
            $params[] = $statusFilter;
        }

        return Database::fetchAll("
            SELECT pr.*, 
                   s.first_name as student_first_name, s.last_name as student_last_name, s.student_id as student_code, s.photo as student_photo,
                   c.name as class_name, c.nickname as class_nickname,
                   d.name as department_name,
                   pu.first_name as parent_first_name, pu.last_name as parent_last_name, pu.phone as parent_phone, pu.avatar as parent_avatar,
                   app.full_name as person_name, app.relationship as person_relation, app.phone_number as person_phone,
                   app.id_type as person_id_type, app.id_number as person_id_number, app.photo as person_photo,
                   pqr.id as qr_auth_id, pqr.original_token_hint, pqr.valid_from, pqr.valid_until,
                   pqr.is_used, pqr.used_at, pqr.is_revoked,
                   u.first_name as staff_first_name, u.last_name as staff_last_name
            FROM pickup_requests pr
            JOIN students s ON s.id = pr.student_id
            JOIN classes c ON c.id = s.current_class_id
            JOIN departments d ON d.id = s.department_id
            JOIN parents p ON p.id = pr.parent_id
            JOIN users pu ON pu.id = p.user_id
            LEFT JOIN authorised_pickup_persons app ON app.id = pr.pickup_person_id
            LEFT JOIN pickup_qr_authorisations pqr ON pqr.pickup_request_id = pr.id
            LEFT JOIN users u ON u.id = pqr.used_by_staff_id
            WHERE pr.pickup_date = ? {$whereStatus}
            ORDER BY 
                CASE pr.status
                    WHEN 'Parent on Campus' THEN 1
                    WHEN 'Parent Approaching Campus' THEN 2
                    WHEN 'Parent on the Way' THEN 3
                    WHEN 'QR Verification Pending' THEN 4
                    WHEN 'QR Code Verification Pending' THEN 4
                    WHEN 'Preparing Student for Handover' THEN 5
                    WHEN 'Pickup Requested' THEN 6
                    WHEN 'Student Handover Completed' THEN 7
                    WHEN 'Pickup Cancelled' THEN 8
                    ELSE 9
                END ASC,
                pr.updated_at DESC
        ", $params);
    }

    /**
     * Get summary statistics for a given date
     */
    public static function getDailyStats(?string $date = null): array
    {
        $date = $date ?? date('Y-m-d');
        $all = Database::fetchAll("
            SELECT status, COUNT(*) as count
            FROM pickup_requests
            WHERE pickup_date = ?
            GROUP BY status
        ", [$date]);

        $stats = [
            'total'               => 0,
            'pickup_requested'    => 0,
            'on_the_way'          => 0,
            'approaching'         => 0,
            'on_campus'           => 0,
            'qr_pending'          => 0,
            'qr_verified'         => 0,
            'awaiting_handover'   => 0,
            'completed'           => 0,
            'cancelled'           => 0,
        ];

        foreach ($all as $row) {
            $count = (int)$row['count'];
            $stats['total'] += $count;
            $st = $row['status'];

            switch ($st) {
                case 'Pickup Requested':
                    $stats['pickup_requested'] += $count;
                    break;
                case 'Parent on the Way':
                    $stats['on_the_way'] += $count;
                    break;
                case 'Parent Approaching Campus':
                    $stats['approaching'] += $count;
                    break;
                case 'Parent on Campus':
                    $stats['on_campus'] += $count;
                    break;
                case 'QR Verification Pending':
                case 'QR Code Verification Pending':
                    $stats['qr_pending'] += $count;
                    break;
                case 'QR Verified':
                case 'QR Code Verified':
                    $stats['qr_verified'] += $count;
                    break;
                case 'Preparing Student for Handover':
                    $stats['awaiting_handover'] += $count;
                    break;
                case 'Student Handover Completed':
                    $stats['completed'] += $count;
                    break;
                case 'Pickup Cancelled':
                    $stats['cancelled'] += $count;
                    break;
            }
        }

        return $stats;
    }

    /**
     * Update request status and timestamp columns
     */
    public static function updateStatus(int $id, string $status, ?int $userId = null, ?string $notes = null): bool
    {
        $db = Database::getConnection();

        // Determine specific timestamp field to update
        $fieldSql = "";
        switch ($status) {
            case 'Parent on the Way':
                $fieldSql = ", gps_started_at = COALESCE(gps_started_at, NOW())";
                break;
            case 'Parent Approaching Campus':
                $fieldSql = ", approaching_at = COALESCE(approaching_at, NOW())";
                break;
            case 'Parent on Campus':
                $fieldSql = ", arrived_at = COALESCE(arrived_at, NOW())";
                break;
            case 'QR Verification Pending':
            case 'QR Code Verification Pending':
                $fieldSql = ", qr_scanned_at = COALESCE(qr_scanned_at, NOW())";
                break;
            case 'QR Verified':
            case 'QR Code Verified':
                $fieldSql = ", qr_scanned_at = COALESCE(qr_scanned_at, NOW()), identity_verified_at = COALESCE(identity_verified_at, NOW()), verified_by_user_id = " . ($userId ?: 'NULL');
                break;
            case 'Preparing Student for Handover':
                $fieldSql = ", preparing_at = COALESCE(preparing_at, NOW())";
                break;
            case 'Student Handover Completed':
                $fieldSql = ", handover_at = COALESCE(handover_at, NOW()), completed_at = COALESCE(completed_at, NOW()), handover_by_user_id = " . ($userId ?: 'NULL');
                break;
            case 'Pickup Cancelled':
                $fieldSql = ", cancelled_at = COALESCE(cancelled_at, NOW())";
                break;
        }

        $res = $db->prepare("UPDATE pickup_requests SET status = ?, updated_at = NOW() {$fieldSql} WHERE id = ?")->execute([$status, $id]);

        if ($res) {
            self::logStatusEvent($id, $status, $notes, $userId);
        }

        return (bool)$res;
    }

    /**
     * Cancel request permanently preserving record
     */
    public static function cancel(int $id, ?string $reason = null, ?int $userId = null): bool
    {
        $db = Database::getConnection();
        $db->prepare("
            UPDATE pickup_requests 
            SET status = 'Pickup Cancelled', 
                cancelled_at = NOW(), 
                cancellation_reason = ?, 
                updated_at = NOW() 
            WHERE id = ?
        ")->execute([$reason ?: 'Cancelled by parent / administrator', $id]);

        $db->prepare("UPDATE pickup_qr_authorisations SET is_revoked = 1, revoked_at = NOW() WHERE pickup_request_id = ?")->execute([$id]);

        // Stop active location session if any
        $db->prepare("UPDATE location_sessions SET is_active = 0, ended_at = NOW() WHERE pickup_request_id = ?")->execute([$id]);

        self::logStatusEvent($id, 'Pickup Cancelled', $reason ?: 'Cancelled', $userId);

        return true;
    }

    /**
     * Get all status timeline events for a pickup request
     */
    public static function getTimelineEvents(int $pickupRequestId): array
    {
        return Database::fetchAll("
            SELECT pse.*, u.first_name, u.last_name, u.username
            FROM pickup_status_events pse
            LEFT JOIN users u ON u.id = pse.triggered_by_user_id
            WHERE pse.pickup_request_id = ?
            ORDER BY pse.created_at ASC
        ", [$pickupRequestId]);
    }

    /**
     * Permanent Pickup History Query with extensive filters (Admin & Reports)
     */
    public static function getPermanentHistory(array $filters = [], int $limit = 100, int $offset = 0): array
    {
        $sql = "
            SELECT pr.*, 
                   s.student_id as student_code, s.photo as student_photo,
                   c.name as class_name, c.nickname as class_nickname,
                   d.name as department_name,
                   pu.first_name as parent_first_name, pu.last_name as parent_last_name, pu.phone as parent_phone, pu.avatar as parent_avatar,
                   app.full_name as person_name, app.relationship as person_relation, app.phone_number as person_phone,
                   app.id_type as person_id_type, app.id_number as person_id_number,
                   vu.first_name as verified_by_first_name, vu.last_name as verified_by_last_name,
                   hu.first_name as handover_by_first_name, hu.last_name as handover_by_last_name
            FROM pickup_requests pr
            JOIN students s ON s.id = pr.student_id
            JOIN classes c ON c.id = s.current_class_id
            JOIN departments d ON d.id = s.department_id
            JOIN parents p ON p.id = pr.parent_id
            JOIN users pu ON pu.id = p.user_id
            LEFT JOIN authorised_pickup_persons app ON app.id = pr.pickup_person_id
            LEFT JOIN users vu ON vu.id = pr.verified_by_user_id
            LEFT JOIN users hu ON hu.id = pr.handover_by_user_id
            WHERE 1=1
        ";
        $params = [];

        // Date range filters
        if (!empty($filters['date_from'])) {
            $sql .= " AND pr.pickup_date >= ?";
            $params[] = $filters['date_from'];
        }
        if (!empty($filters['date_to'])) {
            $sql .= " AND pr.pickup_date <= ?";
            $params[] = $filters['date_to'];
        }
        if (!empty($filters['pickup_date'])) {
            $sql .= " AND pr.pickup_date = ?";
            $params[] = $filters['pickup_date'];
        }

        // Status filter
        if (!empty($filters['status'])) {
            $sql .= " AND pr.status = ?";
            $params[] = $filters['status'];
        }

        // Class & Dept filter
        if (!empty($filters['class_id'])) {
            $sql .= " AND s.current_class_id = ?";
            $params[] = (int)$filters['class_id'];
        }
        if (!empty($filters['department_id'])) {
            $sql .= " AND s.department_id = ?";
            $params[] = (int)$filters['department_id'];
        }

        // Student search
        if (!empty($filters['search'])) {
            $sql .= " AND (CONCAT(s.first_name, ' ', s.last_name) LIKE ? OR s.student_id LIKE ? OR pr.request_code LIKE ? OR CONCAT(pu.first_name, ' ', pu.last_name) LIKE ?)";
            $term = '%' . trim((string)$filters['search']) . '%';
            $params[] = $term;
            $params[] = $term;
            $params[] = $term;
            $params[] = $term;
        }

        $sql .= " ORDER BY pr.pickup_date DESC, pr.id DESC LIMIT ? OFFSET ?";
        $params[] = $limit;
        $params[] = $offset;

        return Database::fetchAll($sql, $params);
    }

    /**
     * Count permanent pickup history records
     */
    public static function countPermanentHistory(array $filters = []): int
    {
        $sql = "
            SELECT COUNT(*)
            FROM pickup_requests pr
            JOIN students s ON s.id = pr.student_id
            JOIN parents p ON p.id = pr.parent_id
            JOIN users pu ON pu.id = p.user_id
            WHERE 1=1
        ";
        $params = [];

        if (!empty($filters['date_from'])) {
            $sql .= " AND pr.pickup_date >= ?";
            $params[] = $filters['date_from'];
        }
        if (!empty($filters['date_to'])) {
            $sql .= " AND pr.pickup_date <= ?";
            $params[] = $filters['date_to'];
        }
        if (!empty($filters['pickup_date'])) {
            $sql .= " AND pr.pickup_date = ?";
            $params[] = $filters['pickup_date'];
        }
        if (!empty($filters['status'])) {
            $sql .= " AND pr.status = ?";
            $params[] = $filters['status'];
        }
        if (!empty($filters['class_id'])) {
            $sql .= " AND s.current_class_id = ?";
            $params[] = (int)$filters['class_id'];
        }
        if (!empty($filters['department_id'])) {
            $sql .= " AND s.department_id = ?";
            $params[] = (int)$filters['department_id'];
        }
        if (!empty($filters['search'])) {
            $sql .= " AND (CONCAT(s.first_name, ' ', s.last_name) LIKE ? OR s.student_id LIKE ? OR pr.request_code LIKE ? OR CONCAT(pu.first_name, ' ', pu.last_name) LIKE ?)";
            $term = '%' . trim((string)$filters['search']) . '%';
            $params[] = $term;
            $params[] = $term;
            $params[] = $term;
            $params[] = $term;
        }

        return (int)Database::fetchColumn($sql, $params);
    }
}
