<?php
/**
 * Staff Profile Model (Reception, Security & Support Staff)
 * Elmwood International School
 */

declare(strict_types=1);

namespace App\Models;

use App\Helpers\Database;
use App\Helpers\AuditLogger;
use PDO;

class StaffProfile
{
    /**
     * Generate Staff ID
     */
    public static function generateStaffId(string $roleKey): string
    {
        $prefix = 'EIS-STF';
        if ($roleKey === 'receptionist') $prefix = 'EIS-REC';
        if ($roleKey === 'security') $prefix = 'EIS-SEC';

        $sql = "SELECT staff_id FROM staff_profiles WHERE staff_id LIKE '{$prefix}%' ORDER BY id DESC LIMIT 1";
        $lastId = Database::fetchColumn($sql);

        $nextNum = 1;
        if ($lastId && preg_match('/' . preg_quote($prefix, '/') . '(\d+)/', (string)$lastId, $matches)) {
            $nextNum = (int)$matches[1] + 1;
        }

        do {
            $candidate = sprintf("%s%03d", $prefix, $nextNum);
            $exists = (int)Database::fetchColumn("SELECT COUNT(*) FROM staff_profiles WHERE staff_id = ?", [$candidate]);
            if ($exists > 0) {
                $nextNum++;
            } else {
                return $candidate;
            }
        } while (true);
    }

    /**
     * Fetch all staff members
     */
    public static function all(string $roleFilter = ''): array
    {
        $sql = "
            SELECT sp.*, u.username, u.email, u.first_name, u.last_name, u.phone, u.avatar, u.status as account_status,
                   r.role_key, r.role_name
            FROM staff_profiles sp
            JOIN users u ON u.id = sp.user_id
            JOIN user_roles ur ON ur.user_id = u.id
            JOIN roles r ON r.id = ur.role_id
            WHERE r.role_key IN ('receptionist', 'security', 'support_staff')
        ";
        $params = [];

        if (!empty($roleFilter)) {
            $sql .= " AND r.role_key = ?";
            $params[] = $roleFilter;
        }

        $sql .= " ORDER BY u.first_name ASC";

        return Database::fetchAll($sql, $params);
    }

    /**
     * Find staff profile by ID
     */
    public static function find(int $id): ?array
    {
        return Database::fetchOne("
            SELECT sp.*, u.username, u.email, u.first_name, u.last_name, u.phone, u.avatar, u.status as account_status,
                   r.role_key, r.role_name
            FROM staff_profiles sp
            JOIN users u ON u.id = sp.user_id
            JOIN user_roles ur ON ur.user_id = u.id
            JOIN roles r ON r.id = ur.role_id
            WHERE sp.id = ?
        ", [$id]);
    }

    /**
     * Create new staff profile and user
     */
    public static function create(array $userData, array $staffData, string $roleKey): int
    {
        $db = Database::getConnection();

        $staffId = !empty($staffData['staff_id']) ? $staffData['staff_id'] : self::generateStaffId($roleKey);
        $username = !empty($userData['username']) ? $userData['username'] : strtolower($staffId);
        $passwordHash = password_hash($userData['password'], PASSWORD_DEFAULT);

        // 1. Create user
        $userSql = "
            INSERT INTO users (username, email, password_hash, first_name, last_name, phone, status, created_at)
            VALUES (?, ?, ?, ?, ?, ?, ?, NOW())
        ";
        $stmt = $db->prepare($userSql);
        $stmt->execute([
            $username,
            $userData['email'],
            $passwordHash,
            $userData['first_name'],
            $userData['last_name'],
            $userData['phone'] ?? null,
            $userData['status'] ?? 'active',
        ]);
        $userId = (int)$db->lastInsertId();

        // 2. Assign role
        $roleRow = Database::fetchOne("SELECT id FROM roles WHERE role_key = ?", [$roleKey]);
        $roleId = $roleRow ? (int)$roleRow['id'] : 7;
        Database::query("INSERT INTO user_roles (user_id, role_id) VALUES (?, ?)", [$userId, $roleId]);

        // 3. Create staff profile
        $staffSql = "
            INSERT INTO staff_profiles (user_id, staff_id, department_id, job_title, status, created_at)
            VALUES (?, ?, ?, ?, ?, NOW())
        ";
        Database::query($staffSql, [
            $userId,
            $staffId,
            $staffData['department_id'] ?: null,
            $staffData['job_title'] ?? ucwords(str_replace('_', ' ', $roleKey)),
            $staffData['status'] ?? 'Active',
        ]);
        $staffProfileId = (int)$db->lastInsertId();

        AuditLogger::log(null, 'super_admin', 'create_staff', 'staff_profiles', (string)$staffProfileId, null, [
            'staff_id' => $staffId,
            'role'     => $roleKey
        ]);

        return $staffProfileId;
    }

    /**
     * Update staff profile
     */
    public static function update(int $id, array $userData, array $staffData): bool
    {
        $profile = Database::fetchOne("SELECT user_id FROM staff_profiles WHERE id = ?", [$id]);
        if (!$profile) return false;

        $userId = (int)$profile['user_id'];

        // Update user
        $userSql = "UPDATE users SET first_name = ?, last_name = ?, email = ?, phone = ?, status = ?";
        $params = [
            $userData['first_name'],
            $userData['last_name'],
            $userData['email'],
            $userData['phone'] ?? null,
            $userData['status'] ?? 'active',
        ];

        if (!empty($userData['password'])) {
            $userSql .= ", password_hash = ?";
            $params[] = password_hash($userData['password'], PASSWORD_DEFAULT);
        }

        $userSql .= " WHERE id = ?";
        $params[] = $userId;
        Database::query($userSql, $params);

        // Update profile
        $staffSql = "UPDATE staff_profiles SET job_title = ?, status = ? WHERE id = ?";
        Database::query($staffSql, [
            $staffData['job_title'],
            $staffData['status'] ?? 'Active',
            $id,
        ]);

        return true;
    }
}
