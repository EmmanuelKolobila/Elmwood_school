<?php
/**
 * Environment Configuration Loader
 * Safely loads variables from .env without overwriting existing server variables
 * Elmwood International School
 */

declare(strict_types=1);

namespace App\Helpers;

class Env
{
    private static bool $loaded = false;
    private static array $cache = [];

    /**
     * Load .env file from project root if present
     */
    public static function load(?string $path = null): void
    {
        if (self::$loaded) {
            return;
        }

        $envPath = $path ?? (dirname(__DIR__, 2) . '/.env');
        self::$loaded = true;

        if (!is_file($envPath) || !is_readable($envPath)) {
            return;
        }

        $lines = file($envPath, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
        if ($lines === false) {
            return;
        }

        foreach ($lines as $line) {
            $trimmed = trim($line);
            if ($trimmed === '' || str_starts_with($trimmed, '#')) {
                continue;
            }

            if (!str_contains($trimmed, '=')) {
                continue;
            }

            [$key, $val] = explode('=', $trimmed, 2);
            $key = trim($key);
            $val = trim($val);

            // Strip surrounding quotes
            if ((str_starts_with($val, '"') && str_ends_with($val, '"')) ||
                (str_starts_with($val, "'") && str_ends_with($val, "'"))) {
                $val = substr($val, 1, -1);
            }

            self::$cache[$key] = $val;

            if (getenv($key) === false) {
                $_ENV[$key] = $val;
                @putenv("{$key}={$val}");
            }
        }
    }

    /**
     * Retrieve an environment variable with fallback default
     */
    public static function get(string $key, mixed $default = null): mixed
    {
        self::load();

        $val = getenv($key);
        if ($val !== false) {
            return $val;
        }

        if (array_key_exists($key, $_ENV)) {
            return $_ENV[$key];
        }

        if (array_key_exists($key, self::$cache)) {
            return self::$cache[$key];
        }

        return $default;
    }
}
