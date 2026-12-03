<?php
/**
 * Session Helper
 * Secure session handling and flash messaging
 * Elmwood International School
 */

declare(strict_types=1);

namespace App\Helpers;

class Session
{
    private static bool $started = false;

    /**
     * Start secure session
     */
    public static function start(): void
    {
        if (self::$started || session_status() === PHP_SESSION_ACTIVE) {
            self::$started = true;
            self::checkTimeout();
            return;
        }

        $appConfig = require dirname(__DIR__, 2) . '/config/app.php';
        $lifetime = (int)($appConfig['session_lifetime'] ?? 7200);

        $isHttps = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
            || (isset($_SERVER['SERVER_PORT']) && $_SERVER['SERVER_PORT'] == 443)
            || (!empty($_SERVER['HTTP_X_FORWARDED_PROTO']) && $_SERVER['HTTP_X_FORWARDED_PROTO'] === 'https');

        if (session_status() === PHP_SESSION_NONE) {
            $sessionSavePath = dirname(__DIR__, 2) . '/storage/sessions';
            if (!is_dir($sessionSavePath)) {
                @mkdir($sessionSavePath, 0777, true);
            }
            if (is_dir($sessionSavePath) && is_writable($sessionSavePath)) {
                @session_save_path($sessionSavePath);
            }

            // Sync garbage collection lifetime with session lifetime
            @ini_set('session.gc_maxlifetime', (string)$lifetime);
            @ini_set('session.cookie_lifetime', (string)$lifetime);
            @ini_set('session.use_strict_mode', '1');
            @ini_set('session.use_only_cookies', '1');
            @ini_set('session.cookie_httponly', '1');

            if (!headers_sent()) {
                session_name('ELMWOOD_SESSION');
                session_set_cookie_params([
                    'lifetime' => $lifetime,
                    'path'     => '/',
                    'domain'   => '',
                    'secure'   => $isHttps,
                    'httponly' => true,
                    'samesite' => 'Lax',
                ]);
            }

            @session_start();
        }

        self::$started = true;
        self::checkTimeout();

        // Ensure CSRF token exists
        if (empty($_SESSION['csrf_token'])) {
            self::regenerateCsrfToken();
        }
    }

    /**
     * Check session timeout and invalidate if expired
     */
    private static function checkTimeout(): void
    {
        $appConfig = require dirname(__DIR__, 2) . '/config/app.php';
        $lifetime = (int)($appConfig['session_lifetime'] ?? 7200);

        if (isset($_SESSION['LAST_ACTIVITY']) && (time() - $_SESSION['LAST_ACTIVITY'] > $lifetime)) {
            self::invalidate();
        }
        $_SESSION['LAST_ACTIVITY'] = time();
    }

    /**
     * Invalidate current session and generate a clean new session ID
     * Safely flushes state on logout/timeout while preserving cookies and flash messages
     */
    public static function invalidate(): void
    {
        if (session_status() !== PHP_SESSION_ACTIVE) {
            self::start();
        }

        $flashes = $_SESSION['flash_messages'] ?? [];
        $_SESSION = [];
        if (!empty($flashes)) {
            $_SESSION['flash_messages'] = $flashes;
        }

        if (session_status() === PHP_SESSION_ACTIVE) {
            session_regenerate_id(true);
        }

        self::regenerateCsrfToken();
    }

    /**
     * Regenerate session ID (call on login)
     */
    public static function regenerate(): void
    {
        self::start();
        session_regenerate_id(true);
        self::regenerateCsrfToken();
    }

    /**
     * Regenerate CSRF Token (keeps previous token as fallback)
     */
    public static function regenerateCsrfToken(): string
    {
        if (!empty($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token_prev'] = $_SESSION['csrf_token'];
        }
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        return $_SESSION['csrf_token'];
    }

    /**
     * Get CSRF Token
     */
    public static function getCsrfToken(): string
    {
        self::start();
        if (empty($_SESSION['csrf_token'])) {
            self::regenerateCsrfToken();
        }
        return $_SESSION['csrf_token'];
    }

    /**
     * Verify CSRF Token (supports current and previous fallback token)
     */
    public static function verifyCsrfToken(?string $token): bool
    {
        self::start();
        if (empty($token) || !is_string($token)) {
            return false;
        }

        $currentToken = $_SESSION['csrf_token'] ?? null;
        if (!empty($currentToken) && hash_equals($currentToken, $token)) {
            return true;
        }

        $previousToken = $_SESSION['csrf_token_prev'] ?? null;
        if (!empty($previousToken) && hash_equals($previousToken, $token)) {
            return true;
        }

        return false;
    }

    /**
     * Set session variable
     */
    public static function set(string $key, mixed $value): void
    {
        self::start();
        $_SESSION[$key] = $value;
    }

    /**
     * Get session variable
     */
    public static function get(string $key, mixed $default = null): mixed
    {
        self::start();
        return $_SESSION[$key] ?? $default;
    }

    /**
     * Check if key exists
     */
    public static function has(string $key): bool
    {
        self::start();
        return isset($_SESSION[$key]);
    }

    /**
     * Remove key
     */
    public static function remove(string $key): void
    {
        self::start();
        unset($_SESSION[$key]);
    }

    /**
     * Set flash message
     */
    public static function setFlash(string $type, string $message): void
    {
        self::start();
        $_SESSION['flash_messages'][$type][] = $message;
    }

    /**
     * Get and clear flash messages
     */
    public static function getFlashes(): array
    {
        self::start();
        $flashes = $_SESSION['flash_messages'] ?? [];
        unset($_SESSION['flash_messages']);
        return $flashes;
    }

    /**
     * Check if flash messages exist
     */
    public static function hasFlashes(): bool
    {
        self::start();
        return !empty($_SESSION['flash_messages']);
    }

    /**
     * Check if specific flash type exists
     */
    public static function hasFlash(string $type): bool
    {
        self::start();
        return !empty($_SESSION['flash_messages'][$type]);
    }

    /**
     * Get first flash message of type and clear it
     */
    public static function getFlash(string $type, string $default = ''): string
    {
        self::start();
        if (!empty($_SESSION['flash_messages'][$type])) {
            $msg = array_shift($_SESSION['flash_messages'][$type]);
            if (empty($_SESSION['flash_messages'][$type])) {
                unset($_SESSION['flash_messages'][$type]);
            }
            return is_string($msg) ? $msg : $default;
        }
        return $default;
    }

    /**
     * Destroy session
     */
    public static function destroy(): void
    {
        if (session_status() === PHP_SESSION_ACTIVE) {
            $_SESSION = [];
            if (ini_get("session.use_cookies") && !headers_sent()) {
                $params = session_get_cookie_params();
                setcookie(
                    session_name(),
                    '',
                    time() - 42000,
                    $params["path"],
                    $params["domain"],
                    $params["secure"],
                    $params["httponly"]
                );
            }
            @session_destroy();
            self::$started = false;
        }
    }
}
