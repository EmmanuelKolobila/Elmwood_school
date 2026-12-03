<?php
/**
 * Role Middleware
 * Enforces role-based access control on backend routes
 * Elmwood International School
 */

declare(strict_types=1);

namespace App\Middleware;

use App\Helpers\Auth;
use App\Helpers\View;

class RoleMiddleware
{
    private array $allowedRoles;

    public function __construct(array $allowedRoles = [])
    {
        $this->allowedRoles = $allowedRoles;
    }

    public function handle(): void
    {
        if (!Auth::check()) {
            (new AuthMiddleware())->handle();
            return;
        }

        if (!empty($this->allowedRoles) && !Auth::hasRole($this->allowedRoles)) {
            http_response_code(403);
            View::render('errors.403', ['title' => 'Access Denied - 403'], 'website');
            exit;
        }
    }

    public function __invoke(): void
    {
        $this->handle();
    }
}
