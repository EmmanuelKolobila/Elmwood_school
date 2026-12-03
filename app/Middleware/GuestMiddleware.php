<?php
/**
 * Guest Middleware
 * Prevents logged-in users from seeing login/register forms
 * Elmwood International School
 */

declare(strict_types=1);

namespace App\Middleware;

use App\Helpers\Auth;
use App\Helpers\Router;
use App\Helpers\View;

class GuestMiddleware
{
    public function handle(): void
    {
        if (Auth::check()) {
            Router::redirect(View::url(Auth::getDashboardUrl()));
        }
    }
}
