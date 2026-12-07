<?php
/**
 * Router Helper
 * Modern front-controller routing with parameters, middleware and CSRF checking
 * Elmwood International School
 */

declare(strict_types=1);

namespace App\Helpers;

use Throwable;

class Router
{
    private static array $routes = [];
    private static array $csrfExemptPatterns = [];

    /**
     * Register a GET route
     */
    public static function get(string $pattern, array|callable $handler, array $middleware = []): void
    {
        self::addRoute('GET', $pattern, $handler, $middleware);
    }

    /**
     * Register a POST route
     */
    public static function post(string $pattern, array|callable $handler, array $middleware = []): void
    {
        self::addRoute('POST', $pattern, $handler, $middleware);
    }

    /**
     * Register a webhook POST route (exempt from session CSRF; verified by cryptographic signature)
     */
    public static function postWebhook(string $pattern, array|callable $handler, array $middleware = []): void
    {
        $normalized = '/' . trim($pattern, '/');
        self::$csrfExemptPatterns[] = $normalized;
        self::addRoute('POST', $pattern, $handler, $middleware);
    }

    public static function getRoutes(): array
    {
        return self::$routes;
    }

    /**
     * Add route to internal collection
     */
    private static function addRoute(string $method, string $pattern, array|callable $handler, array $middleware): void
    {
        self::$routes[] = [
            'method'     => strtoupper($method),
            'pattern'    => '/' . trim($pattern, '/'),
            'handler'    => $handler,
            'middleware' => $middleware,
        ];
    }

    /**
     * Resolve current request and dispatch route
     */
    public static function dispatch(): void
    {
        $requestMethod = $_SERVER['REQUEST_METHOD'] ?? 'GET';
        $requestUri = $_SERVER['REQUEST_URI'] ?? '/';

        // Parse path
        $path = parse_url($requestUri, PHP_URL_PATH);

        // Strip project subfolder path if running inside /1_ElmWood or /1_ElmWood/public
        $scriptDir = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? ''));
        $scriptDir = rtrim($scriptDir, '/');

        if ($scriptDir !== '' && $scriptDir !== '/') {
            if (str_starts_with($path, $scriptDir)) {
                $path = substr($path, strlen($scriptDir));
            } elseif (str_ends_with($scriptDir, '/public')) {
                $parentDir = substr($scriptDir, 0, -7);
                if ($parentDir !== '' && str_starts_with($path, $parentDir)) {
                    $path = substr($path, strlen($parentDir));
                }
            }
        }

        // Also strip leading /public if it appears in path
        if (str_starts_with($path, '/public/')) {
            $path = substr($path, 7);
        } elseif ($path === '/public') {
            $path = '/';
        }

        $path = '/' . trim($path, '/');

        // Automatic CSRF protection for all POST requests (except cryptographic webhook endpoints)
        if ($requestMethod === 'POST' && !in_array($path, self::$csrfExemptPatterns, true)) {
            $csrfToken = $_POST['csrf_token'] ?? null;

            // Check server header
            if (!$csrfToken && isset($_SERVER['HTTP_X_CSRF_TOKEN'])) {
                $csrfToken = $_SERVER['HTTP_X_CSRF_TOKEN'];
            }

            // Check header variants
            if (!$csrfToken && function_exists('getallheaders')) {
                $headers = getallheaders();
                $csrfToken = $headers['X-CSRF-TOKEN'] ?? $headers['X-CSRF-Token'] ?? $headers['X-Csrf-Token'] ?? $headers['x-csrf-token'] ?? null;
            }

            // Check JSON body if Content-Type is application/json
            if (!$csrfToken && str_contains($_SERVER['CONTENT_TYPE'] ?? '', 'application/json')) {
                $rawBody = file_get_contents('php://input');
                if (!empty($rawBody)) {
                    $jsonData = json_decode($rawBody, true);
                    if (is_array($jsonData)) {
                        $csrfToken = $jsonData['csrf_token'] ?? $jsonData['_token'] ?? null;
                    }
                }
            }

            if (!Session::verifyCsrfToken($csrfToken)) {
                http_response_code(419);

                $isAjax = (!empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest')
                    || str_contains($_SERVER['HTTP_ACCEPT'] ?? '', 'application/json')
                    || str_contains($_SERVER['CONTENT_TYPE'] ?? '', 'application/json');

                if ($isAjax) {
                    header('Content-Type: application/json');
                    echo json_encode([
                        'success' => false,
                        'error'   => 'Security token expired. Please refresh the page and try again.'
                    ]);
                    exit;
                }

                Session::setFlash('danger', 'Your session expired or the security token was invalid. Please try again.');

                // Redirect back to referring form if on same host, otherwise /login
                $referer = $_SERVER['HTTP_REFERER'] ?? '';
                $currentHost = $_SERVER['HTTP_HOST'] ?? '';
                if (!empty($referer) && !empty($currentHost) && str_contains($referer, $currentHost)) {
                    self::redirect($referer);
                    return;
                }

                self::redirect(View::url('/login'));
                return;
            }
        }

        // Match routes
        foreach (self::$routes as $route) {
            if ($route['method'] !== $requestMethod) {
                continue;
            }

            // Convert pattern to regex
            $regex = preg_replace('#\{([a-zA-Z0-9_]+)\}#', '(?P<$1>[^/]+)', $route['pattern']);
            $regex = '#^' . $regex . '$#';

            if (preg_match($regex, $path, $matches)) {
                // Filter string keys
                $params = array_filter($matches, 'is_string', ARRAY_FILTER_USE_KEY);

                // Execute middleware stack
                foreach ($route['middleware'] as $mw) {
                    if (is_object($mw) && method_exists($mw, 'handle')) {
                        $mw->handle();
                    } elseif (is_callable($mw)) {
                        $mw();
                    } elseif (is_string($mw) && class_exists($mw)) {
                        $instance = new $mw();
                        if (method_exists($instance, 'handle')) {
                            $instance->handle();
                        }
                    }
                }

                // Execute handler
                $posParams = array_values($params);
                if (is_callable($route['handler'])) {
                    call_user_func_array($route['handler'], $posParams);
                    return;
                }

                if (is_array($route['handler'])) {
                    [$class, $method] = $route['handler'];
                    if (class_exists($class)) {
                        $controller = new $class();
                        if (method_exists($controller, $method)) {
                            call_user_func_array([$controller, $method], $posParams);
                            return;
                        }
                    }
                }
            }
        }

        // Route Not Found
        http_response_code(404);
        try {
            View::render('errors.404', ['title' => 'Page Not Found - Elmwood School'], 'website');
        } catch (Throwable $e) {
            echo "<h1>404 - Page Not Found</h1><p>The requested page could not be located.</p>";
        }
    }

    /**
     * HTTP Redirect helper
     */
    public static function redirect(string $url): void
    {
        header("Location: {$url}");
        exit;
    }
}
