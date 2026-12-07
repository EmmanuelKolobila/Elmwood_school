<?php
/**
 * Elmwood International School Management System & Parent Portal
 * Front Controller Entry Point
 */

declare(strict_types=1);

// Error reporting configuration
error_reporting(E_ALL);
ini_set('display_errors', '1');

// Set Application Default Timezone (Africa/Accra)
date_default_timezone_set('Africa/Accra');

// Define root constants
define('ROOT_PATH', dirname(__DIR__));
define('APP_PATH', ROOT_PATH . '/app');
define('CONFIG_PATH', ROOT_PATH . '/config');
define('PUBLIC_PATH', __DIR__);
define('STORAGE_PATH', ROOT_PATH . '/storage');

// Register PSR-4 autoloader for "App\" namespace
spl_autoload_register(function (string $class): void {
    $prefix = 'App\\';
    $baseDir = APP_PATH . '/';

    $len = strlen($prefix);
    if (strncmp($prefix, $class, $len) !== 0) {
        return;
    }

    $relativeClass = substr($class, $len);
    $file = $baseDir . str_replace('\\', '/', $relativeClass) . '.php';

    if (file_exists($file)) {
        require_once $file;
    }
});

// Load composer autoloader if vendor exists
if (file_exists(ROOT_PATH . '/vendor/autoload.php')) {
    require_once ROOT_PATH . '/vendor/autoload.php';
}

// Start Secure Session & Load Environment
\App\Helpers\Env::load();
\App\Helpers\Session::start();

// Load Web Routes
require_once ROOT_PATH . '/routes/web.php';

// Dispatch Request
try {
    \App\Helpers\Router::dispatch();
} catch (\Throwable $e) {
    if (ini_get('display_errors')) {
        echo "<div style='font-family:sans-serif; padding:20px; background:#fff1f2; border:1px solid #fecdd3; border-radius:8px; margin:20px; color:#9f1239;'>";
        echo "<h3>Application Exception</h3>";
        echo "<p><strong>Message:</strong> " . htmlspecialchars($e->getMessage()) . "</p>";
        echo "<p><strong>File:</strong> " . htmlspecialchars($e->getFile()) . " on line " . $e->getLine() . "</p>";
        echo "<pre style='background:#ffffff; padding:12px; border-radius:4px; overflow-x:auto;'>" . htmlspecialchars($e->getTraceAsString()) . "</pre>";
        echo "</div>";
    } else {
        http_response_code(500);
        echo "<h1>500 - Server Error</h1><p>An unexpected error occurred. Please try again later.</p>";
    }
}
