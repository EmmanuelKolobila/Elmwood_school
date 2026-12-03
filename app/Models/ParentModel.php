<?php
/**
 * Parent Model
 * Elmwood International School
 */

declare(strict_types=1);

namespace App\Models;

use App\Helpers\Database;
use App\Helpers\AuditLogger;
use PDO;

class ParentModel
{
    /**
     * Fetch all parents with linked children summary
     */
    public static function all(string $search = ''): array
    {
        $sql = "
            SELECT p.*, u.username, u.email, u.first_name, u.last_name, u.phone, u.avatar, u.status as account_status,
                   u.last_login_at,
                   (SELECT COUNT(*) FROM student_parents sp WHERE sp.parent_id = p.id) as children_count
            FROM parents p
            JOIN users u ON u.id = p.user_id
            WHERE 1=1
        ";
        $params = [];

        if (!empty($search)) {
            $sql .= " AND (u.first_name LIKE ? OR u.last_name LIKE ? OR u.email LIKE ? OR u.phone LIKE ? OR CONCAT(u.first_name, ' ', u.last_name) LIKE ?)";
            $term = '%' . trim($search) . '%';
            $params = [$term, $term, $term, $term, $term];
        }

        $sql .= " ORDER BY u.first_name ASC, u.last_name ASC";

        return Database::fetchAll($sql, $params);
    }

    /**
     * Find parent by parent ID
     */
    public static function find(int $id): ?array
    {
        $parent = Database::fetchOne("
            SELECT p.*, u.username, u.email, u.first_name, u.last_name, u.phone, u.avatar, u.status as account_status,
                   u.last_login_at, u.last_login_ip, u.created_at as registered_at
            FROM parents p
            JOIN users u ON u.id = p.user_id
            WHERE p.id = ?
        ", [$id]);

        if ($parent) {
            $parent['children'] = self::getChildren($id);
        }

        return $parent;
    }

    /**
     * Find parent by linked User ID
     */
    public static function findByUserId(int $userId): ?array
    {
        $parent = Database::fetchOne("
            SELECT p.*, u.username, u.email, u.first_name, u.last_name, u.phone, u.avatar, u.status as account_status
            FROM parents p
            JOIN users u ON u.id = p.user_id
            WHERE p.user_id = ?
        ", [$userId]);

        if ($parent) {
            $parent['children'] = self::getChildren((int)$parent['id']);
        }

        return $parent;
    }

    /**
     * Register a new Parent Account and Profile
     */
    public static function create(array $userData, array $parentData): int
    {
        $db = Database::getConnection();

        // 1. Create User account
        $username = !empty($userData['username']) ? $userData['username'] : explode('@', $userData['email'])[0] . rand(10, 99);
        $passwordHash = password_hash($userData['password'], PASSWORD_DEFAULT);

        $userSql = "
            INSERT INTO users (username, email, password_hash, first_name, last_name, phone, avatar, status, created_at)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, NOW())
        ";
        $stmt = $db->prepare($userSql);
        $stmt->execute([
            $username,
            $userData['email'],
            $passwordHash,
            $userData['first_name'],
            $userData['last_name'],
            $userData['phone'] ?? null,
            $userData['avatar'] ?? null,
            $userData['status'] ?? 'active',
        ]);
        $userId = (int)$db->lastInsertId();

        // 2. Assign Parent Role (role_id 8)
        $roleSql = "INSERT INTO user_roles (user_id, role_id) VALUES (?, 8)";
        Database::query($roleSql, [$userId]);

        // 3. Create Parent Profile
        $parentSql = "
            INSERT INTO parents (user_id, relationship, occupation, workplace, address, alt_phone, created_at)
            VALUES (?, ?, ?, ?, ?, ?, NOW())
        ";
        Database::query($parentSql, [
            $userId,
            $parentData['relationship'] ?? 'Parent',
            $parentData['occupation'] ?? null,
            $parentData['workplace'] ?? null,
            $parentData['address'] ?? null,
            $parentData['alt_phone'] ?? null,
        ]);
        $parentId = (int)$db->lastInsertId();

        AuditLogger::log(null, 'super_admin', 'create_parent', 'parents', (string)$parentId, null, [
            'email' => $userData['email'],
            'name'  => $userData['first_name'] . ' ' . $userData['last_name']
        ]);

        return $parentId;
    }

    /**
     * Update parent details and associated user account
     */
    public static function update(int $id, array $userData, array $parentData): bool
    {
        $parent = Database::fetchOne("SELECT user_id FROM parents WHERE id = ?", [$id]);
        if (!$parent) {
            return false;
        }

        $userId = (int)$parent['user_id'];

        // Update user record
        $userSql = "
            UPDATE users SET first_name = ?, last_name = ?, email = ?, phone = ?, status = ?
        ";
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

        if (!empty($userData['avatar'])) {
            $userSql .= ", avatar = ?";
            $params[] = $userData['avatar'];
        }

        $userSql .= " WHERE id = ?";
        $params[] = $userId;
        Database::query($userSql, $params);

        // Update parent profile
        $parentSql = "
            UPDATE parents SET relationship = ?, occupation = ?, workplace = ?, address = ?, alt_phone = ?
            WHERE id = ?
        ";
        Database::query($parentSql, [
            $parentData['relationship'] ?? 'Parent',
            $parentData['occupation'] ?? null,
            $parentData['workplace'] ?? null,
            $parentData['address'] ?? null,
            $parentData['alt_phone'] ?? null,
            $id,
        ]);

        return true;
    }

    /**
     * Get children linked to this parent
     */
    public static function getChildren(int $parentId): array
    {
        return Database::fetchAll("
            SELECT s.*, sp.is_primary, sp.can_pickup, sp.relationship_label,
                   c.name as class_name, c.nickname as class_nickname, c.room_number,
                   d.name as department_name, d.code as department_code
            FROM student_parents sp
            JOIN students s ON s.id = sp.student_id
            JOIN classes c ON c.id = s.current_class_id
            JOIN departments d ON d.id = s.department_id
            WHERE sp.parent_id = ?
            ORDER BY s.first_name ASC
        ", [$parentId]);
    }

    /**
     * Link parent to student
     */
    public static function linkChild(int $parentId, int $studentId, string $relationshipLabel, bool $isPrimary, bool $canPickup): bool
    {
        return Student::linkParent($studentId, $parentId, $relationshipLabel, $isPrimary, $canPickup);
    }
}
