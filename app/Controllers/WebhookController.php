<?php
/**
 * Webhook Controller
 * Handles external server-to-server webhooks (Paystack)
 * Verified strictly via cryptographic HMAC-SHA512 signature, never browser redirect
 * Elmwood International School
 */

declare(strict_types=1);

namespace App\Controllers;

use App\Services\PaystackService;

class WebhookController
{
    public function paystack(): void
    {
        header('Content-Type: application/json');
        $rawBody = file_get_contents('php://input') ?: '';
        $signature = $_SERVER['HTTP_X_PAYSTACK_SIGNATURE'] ?? null;

        try {
            $service = new PaystackService();
            $result = $service->handleWebhook($rawBody, $signature);
            http_response_code($result['http_code'] ?? 200);
            echo json_encode([
                'success' => $result['success'],
                'message' => $result['message'],
            ]);
        } catch (\Throwable $e) {
            http_response_code(500);
            echo json_encode([
                'success' => false,
                'message' => 'Webhook processing error.',
            ]);
        }
        exit;
    }
}
