<?php
/**
 * Auth Helper
 * Authentication and Role-Based Authorization
 * Elmwood International School
 */

declare(strict_types=1);

namespace App\Helpers;

use PDO;

class Auth
{
    private static ?array $currentUser = null;
    private static ?array $userRoles = null;

    /**
     * Attempt login with username or email and password
     */
    public static function attempt(string $identifier, string $password): bool
    {
        $db = Database::getConnection();

        $cleanId = trim($identifier);
        $stmt = $db->prepare("
            SELECT u.* 
            FROM users u
            WHERE (u.email = ? OR u.username = ?)
            LIMIT 1
        ");
        $stmt->execute([$cleanId, $cleanId]);
        $user = $stmt->fetch();

        if (!$user) {
            return false;
        }

        // Check password
        if (!password_verify($password, $user['password_hash'])) {
            return false;
        }

        // Check status
        if ($user['status'] !== 'active') {
            Session::setFlash('danger', 'Your account is currently ' . htmlspecialchars($user['status']) . '. Please contact school administration.');
            return false;
        }

        // Login success: regenerate session ID to prevent fixation
        Session::regenerate();

        // Fetch user roles
        $rolesStmt = $db->prepare("
            SELECT r.role_key, r.role_name
            FROM roles r
            JOIN user_roles ur ON ur.role_id = r.id
            WHERE ur.user_id = ?
        ");
        $rolesStmt->execute([$user['id']]);
        $roles = $rolesStmt->fetchAll();
        $roleKeys = array_column($roles, 'role_key');

        // Store session auth state
        Session::set('auth_user_id', (int)$user['id']);
        Session::set('auth_user_email', $user['email']);
        Session::set('auth_user_name', $user['first_name'] . ' ' . $user['last_name']);
        Session::set('auth_user_roles', $roleKeys);

        // Update last login
        $ip = $_SERVER['REMOTE_ADDR'] ?? '127.0.0.1';
        $updateStmt = $db->prepare("
            UPDATE users 
            SET last_login_at = NOW(), last_login_ip = ?
            WHERE id = ?
        ");
        $updateStmt->execute([$ip, $user['id']]);

        // Audit log
        AuditLogger::log(
            (int)$user['id'],
            $roleKeys[0] ?? 'unknown',
            'login',
            'auth',
            (string)$user['id'],
            null,
            ['status' => 'success', 'ip' => $ip]
        );

        self::$currentUser = $user;
        self::$userRoles = $roleKeys;

        return true;
    }

    /**
     * Check if user is authenticated
     */
    public static function check(): bool
    {
        return Session::has('auth_user_id');
    }

    /**
     * Get current authenticated user ID
     */
    public static function id(): ?int
    {
        return Session::get('auth_user_id');
    }

    /**
     * Get current user record from database
     */
    public static function user(): ?array
    {
        if (!self::check()) {
            return null;
        }

        if (self::$currentUser === null) {
            $userId = self::id();
            try {
                $db = Database::getConnection();
                $stmt = $db->prepare("SELECT * FROM users WHERE id = ? LIMIT 1");
                $stmt->execute([$userId]);
                self::$currentUser = $stmt->fetch() ?: null;
            } catch (\Throwable $e) {
                // Fallback to session details if database is momentarily unreachable
                self::$currentUser = [
                    'id'         => $userId,
                    'first_name' => Session::get('auth_user_name', 'System Administrator'),
                    'last_name'  => '',
                    'email'      => Session::get('auth_user_email', 'admin@elmwoodschool.ac'),
                    'status'     => 'active',
                ];
            }
        }

        return self::$currentUser;
    }

    /**
     * Get user roles
     */
    public static function roles(): array
    {
        if (!self::check()) {
            return [];
        }

        if (self::$userRoles === null) {
            self::$userRoles = Session::get('auth_user_roles', []);
        }

        return self::$userRoles;
    }

    /**
     * Check if user has specific role or one of given roles
     */
    public static function hasRole(string|array $roles): bool
    {
        if (!self::check()) {
            return false;
        }

        $userRoles = self::roles();

        // Super Admin has universal access
        if (in_array('super_admin', $userRoles, true)) {
            return true;
        }

        if (is_string($roles)) {
            $roles = [$roles];
        }

        foreach ($roles as $role) {
            if (in_array($role, $userRoles, true)) {
                return true;
            }
        }

        return false;
    }

    /**
     * Check exact role without super_admin bypass
     */
    public static function isRole(string $role): bool
    {
        return in_array($role, self::roles(), true);
    }

    /**
     * Get primary role key
     */
    public static function primaryRole(): string
    {
        $roles = self::roles();
        return $roles[0] ?? 'guest';
    }

    /**
     * Get default redirect path according to role
     */
    public static function getDashboardUrl(): string
    {
        $config = require dirname(__DIR__, 2) . '/config/permissions.php';
        $redirects = $config['default_redirects'] ?? [];
        $primary = self::primaryRole();

        return $redirects[$primary] ?? '/login';
    }

    /**
     * Logout user
     */
    public static function logout(): void
    {
        if (self::check()) {
            $userId = self::id();
            AuditLogger::log(
                $userId,
                self::primaryRole(),
                'logout',
                'auth',
                (string)$userId,
                null,
                ['status' => 'logged_out']
            );
        }

        Session::invalidate();
        self::$currentUser = null;
        self::$userRoles = null;
    }
}
