<?php
/**
 * View Helper
 * Template engine and URL resolution
 * Elmwood International School
 */

declare(strict_types=1);

namespace App\Helpers;

use RuntimeException;

class View
{
    private static ?string $baseUrl = null;

    /**
     * Compute or retrieve base URL of the application
     */
    public static function baseUrl(): string
    {
        if (self::$baseUrl !== null) {
            return self::$baseUrl;
        }

        $appConfig = require dirname(__DIR__, 2) . '/config/app.php';
        if (!empty($appConfig['url'])) {
            self::$baseUrl = rtrim($appConfig['url'], '/');
            return self::$baseUrl;
        }

        // Automatic base URL detection
        $isHttps = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
            || (isset($_SERVER['SERVER_PORT']) && $_SERVER['SERVER_PORT'] == 443);
        $protocol = $isHttps ? 'https://' : 'http://';
        $host = $_SERVER['HTTP_HOST'] ?? 'localhost';

        $scriptName = $_SERVER['SCRIPT_NAME'] ?? '';
        $dir = str_replace('\\', '/', dirname($scriptName));
        $dir = trim($dir, '/');

        $requestUri = $_SERVER['REQUEST_URI'] ?? '';

        // If running through rewrite or root dispatcher, and URL does not contain /public
        if (str_ends_with($dir, 'public')) {
            $parentDir = substr($dir, 0, -6);
            $parentDir = trim($parentDir, '/');
            if (!str_contains($requestUri, '/public')) {
                $dir = $parentDir;
            }
        }

        $dir = $dir !== '' ? '/' . $dir : '';

        self::$baseUrl = rtrim($protocol . $host . $dir, '/');
        return self::$baseUrl;
    }

    /**
     * Generate an absolute application URL
     */
    public static function url(string $path = ''): string
    {
        $base = self::baseUrl();
        $path = '/' . ltrim($path, '/');
        return $base . $path;
    }

    /**
     * Generate asset URL, normalizing physical uploaded paths, assets, and static files
     */
    public static function asset(?string $path): string
    {
        if (empty($path)) {
            return '';
        }

        $base = self::baseUrl();
        $clean = str_replace('\\', '/', trim($path));
        $clean = ltrim($clean, '/');

        // Normalize if path already starts with 'public/assets/' or 'public/'
        if (str_starts_with($clean, 'public/assets/')) {
            $clean = substr($clean, 14);
        } elseif (str_starts_with($clean, 'public/')) {
            $clean = substr($clean, 7);
        }

        // If path begins with 'assets/', strip it because base asset URL includes it
        if (str_starts_with($clean, 'assets/')) {
            $clean = substr($clean, 7);
        }

        // Append file modification timestamp for JS/CSS assets to bust stale browser caches
        $suffix = '';
        if (str_ends_with($clean, '.js') || str_ends_with($clean, '.css')) {
            $diskPath = (defined('PUBLIC_PATH') ? PUBLIC_PATH : dirname(__DIR__, 2) . '/public') . '/assets/' . $clean;
            if (is_file($diskPath)) {
                $suffix = '?v=' . filemtime($diskPath);
            }
        }

        // Check if baseUrl already ends in /public
        if (str_ends_with($base, '/public')) {
            return $base . '/assets/' . $clean . $suffix;
        }

        return $base . '/public/assets/' . $clean . $suffix;
    }

    /**
     * Escape HTML output
     */
    public static function e(?string $value): string
    {
        return htmlspecialchars((string)($value ?? ''), ENT_QUOTES, 'UTF-8');
    }

    /**
     * Render a CSRF hidden input field
     */
    public static function csrfField(): string
    {
        $token = Session::getCsrfToken();
        return '<input type="hidden" name="csrf_token" value="' . self::e($token) . '">';
    }

    /**
     * Get normalized current request path (stripped of base URL and /public)
     */
    public static function currentPath(): string
    {
        $currentUri = $_SERVER['REQUEST_URI'] ?? '/';
        $path = (string)(parse_url($currentUri, PHP_URL_PATH) ?? '/');
        $base = (string)(parse_url(self::baseUrl(), PHP_URL_PATH) ?? '');

        if ($base !== '' && stripos($path, $base) === 0) {
            $path = substr($path, strlen($base));
        }

        if (stripos($path, '/public/') === 0) {
            $path = substr($path, 7);
        } elseif (strcasecmp($path, '/public') === 0) {
            $path = '/';
        }

        return '/' . trim($path, '/');
    }

    /**
     * Check if current URI matches a pattern exactly
     */
    public static function isExact(string $uriPattern): bool
    {
        return strcasecmp(self::currentPath(), '/' . trim($uriPattern, '/')) === 0;
    }

    /**
     * Check if current URI matches a pattern (exact or prefix) for active menu highlighting
     */
    public static function isActive(string $uriPattern): bool
    {
        $path = self::currentPath();
        $uriPattern = '/' . trim($uriPattern, '/');

        if ($uriPattern === '/') {
            return $path === '/';
        }

        return strcasecmp($path, $uriPattern) === 0
            || stripos($path . '/', $uriPattern . '/') === 0;
    }

    /**
     * Render view with layout
     */
    public static function render(string $viewPath, array $data = [], ?string $layout = 'website'): void
    {
        extract($data);

        $viewFile = dirname(__DIR__, 2) . '/resources/views/' . str_replace('.', '/', $viewPath) . '.php';
        if (!file_exists($viewFile)) {
            throw new RuntimeException("View file not found: {$viewFile}");
        }

        // Start buffering view content
        ob_start();
        require $viewFile;
        $content = ob_get_clean();

        if ($layout === null) {
            echo $content;
            return;
        }

        $layoutFile = dirname(__DIR__, 2) . '/resources/views/layouts/' . $layout . '.php';
        if (!file_exists($layoutFile)) {
            throw new RuntimeException("Layout file not found: {$layoutFile}");
        }

        require $layoutFile;
    }

    /**
     * Render component partial
     */
    public static function component(string $componentName, array $data = []): void
    {
        extract($data);
        $file = dirname(__DIR__, 2) . '/resources/views/components/' . $componentName . '.php';
        if (file_exists($file)) {
            require $file;
        }
    }

    /**
     * Format a date into readable Africa/Accra local format (e.g. 17 Nov 2026)
     */
    public static function formatDate(?string $date): string
    {
        if (empty($date)) {
            return '&mdash;';
        }
        $ts = strtotime($date);
        return $ts ? date('d M Y', $ts) : (string)$date;
    }

    /**
     * Format a time into readable Africa/Accra local format (e.g. 7:35 AM)
     */
    public static function formatTime(?string $time, bool $includeSeconds = false): string
    {
        if (empty($time)) {
            return '&mdash;';
        }
        $ts = strtotime($time);
        $format = $includeSeconds ? 'h:i:s A' : 'h:i A';
        return $ts ? date($format, $ts) : (string)$time;
    }

    /**
     * Format a date & time string into readable format (e.g. 17 Nov 2026, 7:35 AM)
     */
    public static function formatDateTime(?string $datetime, bool $includeSeconds = false): string
    {
        if (empty($datetime)) {
            return '&mdash;';
        }
        $ts = strtotime($datetime);
        $format = $includeSeconds ? 'd M Y, h:i:s A' : 'd M Y, h:i A';
        return $ts ? date($format, $ts) : (string)$datetime;
    }

    /**
     * Render a standard status badge for pickup requests
     */
    public static function pickupStatusBadge(string $status): string
    {
        $badgeClass = 'bg-secondary';
        $icon = 'fa-circle-question';

        switch ($status) {
            case 'Pickup Requested':
                $badgeClass = 'bg-light text-dark border';
                $icon = 'fa-paper-plane';
                break;
            case 'Parent on the Way':
                $badgeClass = 'bg-info text-dark';
                $icon = 'fa-car-side';
                break;
            case 'Parent Approaching Campus':
                $badgeClass = 'bg-warning text-dark';
                $icon = 'fa-bell';
                break;
            case 'Parent on Campus':
                $badgeClass = 'bg-primary-subtle text-primary border border-primary-subtle';
                $icon = 'fa-school';
                break;
            case 'QR Verification Pending':
            case 'QR Code Verification Pending':
                $badgeClass = 'bg-secondary text-white';
                $icon = 'fa-qrcode';
                break;
            case 'QR Verified':
            case 'QR Code Verified':
                $badgeClass = 'bg-primary text-white';
                $icon = 'fa-shield-check';
                break;
            case 'Preparing Student for Handover':
                $badgeClass = 'bg-warning-subtle text-warning border border-warning-subtle';
                $icon = 'fa-person-walking-luggage';
                break;
            case 'Student Handover Completed':
                $badgeClass = 'bg-success text-white';
                $icon = 'fa-circle-check';
                break;
            case 'Pickup Cancelled':
                $badgeClass = 'bg-danger text-white';
                $icon = 'fa-circle-xmark';
                break;
        }

        return '<span class="badge ' . $badgeClass . ' px-2 py-1"><i class="fa-solid ' . $icon . ' me-1"></i>' . htmlspecialchars($status, ENT_QUOTES, 'UTF-8') . '</span>';
    }
}
