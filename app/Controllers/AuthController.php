<?php
/**
 * Auth Controller
 * User Authentication, Session Lifecycle & Password Resets
 * Elmwood International School
 */

declare(strict_types=1);

namespace App\Controllers;

use App\Helpers\Auth;
use App\Helpers\Database;
use App\Helpers\Router;
use App\Helpers\Session;
use App\Helpers\Validator;
use App\Helpers\View;
use App\Helpers\AuditLogger;
use Throwable;

class AuthController
{
    /**
     * Show unified login page
     */
    public function showLogin(): void
    {
        if (Auth::check()) {
            Router::redirect(View::url(Auth::getDashboardUrl()));
            return;
        }

        View::render('auth.login', [
            'title' => 'Sign In | Elmwood International School Portal',
        ], 'auth');
    }

    /**
     * Handle Login POST
     */
    public function login(): void
    {
        $validator = Validator::make($_POST, [
            'identifier' => 'required',
            'password'   => 'required',
        ]);

        if ($validator->fails()) {
            Session::setFlash('danger', $validator->firstError());
            Router::redirect(View::url('/login'));
            return;
        }

        $identifier = trim($_POST['identifier']);
        $password = $_POST['password'];

        if (Auth::attempt($identifier, $password)) {
            $user = Auth::user();
            Session::setFlash('success', "Welcome back, {$user['first_name']}!");
            Router::redirect(View::url(Auth::getDashboardUrl()));
            return;
        }

        Session::setFlash('danger', 'Invalid username/email or password. Please verify your credentials.');
        Router::redirect(View::url('/login'));
    }

    /**
     * Handle Logout
     */
    public function logout(): void
    {
        Auth::logout();
        Session::setFlash('info', 'You have been safely signed out. Thank you.');
        Router::redirect(View::url('/login'));
    }

    /**
     * Show forgot password view
     */
    public function showForgotPassword(): void
    {
        View::render('auth.forgot_password', [
            'title' => 'Reset Password | Elmwood International School',
        ], 'auth');
    }

    /**
     * Handle forgot password submission
     */
    public function forgotPassword(): void
    {
        $validator = Validator::make($_POST, [
            'email' => 'required|email',
        ]);

        if ($validator->fails()) {
            Session::setFlash('danger', $validator->firstError());
            Router::redirect(View::url('/forgot-password'));
            return;
        }

        $email = trim($_POST['email']);

        try {
            $user = Database::fetchOne("SELECT id, email, first_name FROM users WHERE email = ? AND status = 'active'", [$email]);
            if ($user) {
                // Generate secure token
                $plainToken = bin2hex(random_bytes(24));
                $tokenHash = hash('sha256', $plainToken);
                $expiresAt = date('Y-m-d H:i:s', time() + 3600); // 1 hour

                $db = Database::getConnection();
                $update = $db->prepare("UPDATE users SET reset_token_hash = ?, reset_token_expires_at = ? WHERE id = ?");
                $update->execute([$tokenHash, $expiresAt, $user['id']]);

                // Store in session flash for testing in local environment
                $resetLink = View::url("/reset-password?token={$plainToken}&email=" . urlencode($email));
                Session::setFlash('success', "Password reset link generated. (Local Dev Link: <a href='{$resetLink}' class='alert-link'>Click here to reset password</a>)");
            } else {
                // Generic feedback to avoid email enumeration
                Session::setFlash('info', 'If an active account exists with that email address, password reset instructions have been sent.');
            }
        } catch (Throwable $e) {
            Session::setFlash('danger', 'An error occurred while processing your request. Please try again.');
        }

        Router::redirect(View::url('/forgot-password'));
    }

    /**
     * Show reset password view
     */
    public function showResetPassword(): void
    {
        $token = $_GET['token'] ?? '';
        $email = $_GET['email'] ?? '';

        View::render('auth.reset_password', [
            'title' => 'Set New Password | Elmwood School',
            'token' => $token,
            'email' => $email,
        ], 'auth');
    }

    /**
     * Handle set new password POST
     */
    public function resetPassword(): void
    {
        $validator = Validator::make($_POST, [
            'email'                 => 'required|email',
            'token'                 => 'required',
            'password'              => 'required|min:8',
            'password_confirmation' => 'required|same:password',
        ]);

        if ($validator->fails()) {
            Session::setFlash('danger', $validator->firstError());
            Router::redirect(View::url('/reset-password?token=' . urlencode($_POST['token']) . '&email=' . urlencode($_POST['email'])));
            return;
        }

        $email = trim($_POST['email']);
        $token = trim($_POST['token']);
        $newPassword = $_POST['password'];
        $tokenHash = hash('sha256', $token);

        try {
            $user = Database::fetchOne("
                SELECT id, reset_token_expires_at 
                FROM users 
                WHERE email = ? AND reset_token_hash = ?
            ", [$email, $tokenHash]);

            if (!$user || strtotime($user['reset_token_expires_at']) < time()) {
                Session::setFlash('danger', 'The password reset token is invalid or has expired. Please request a new one.');
                Router::redirect(View::url('/forgot-password'));
                return;
            }

            // Update password
            $newHash = password_hash($newPassword, PASSWORD_DEFAULT);
            $db = Database::getConnection();
            $stmt = $db->prepare("
                UPDATE users 
                SET password_hash = ?, reset_token_hash = NULL, reset_token_expires_at = NULL 
                WHERE id = ?
            ");
            $stmt->execute([$newHash, $user['id']]);

            AuditLogger::log((int)$user['id'], 'user', 'reset_password', 'auth', (string)$user['id']);

            Session::setFlash('success', 'Your password has been successfully reset! You can now sign in.');
            Router::redirect(View::url('/login'));
        } catch (Throwable $e) {
            Session::setFlash('danger', 'Failed to update password. Please try again.');
            Router::redirect(View::url('/login'));
        }
    }
}
