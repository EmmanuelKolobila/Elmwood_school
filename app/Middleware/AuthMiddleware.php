<?php
/**
 * Auth Middleware
 * Enforces authenticated session
 * Elmwood International School
 */

declare(strict_types=1);

namespace App\Middleware;

use App\Helpers\Auth;
use App\Helpers\Router;
use App\Helpers\Session;
use App\Helpers\View;

class AuthMiddleware
{
    public function handle(): void
    {
        if (!Auth::check()) {
            Session::setFlash('warning', 'Please sign in to access this area.');
            Router::redirect(View::url('/login'));
        }
    }

    public function __invoke(): void
    {
        $this->handle();
    }
}
