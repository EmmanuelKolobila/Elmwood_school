<?php
/**
 * Paystack Payment Gateway Configuration
 * Reads all secrets strictly from environment variables (.env)
 * Elmwood International School
 */

use App\Helpers\Env;

$secretKey = trim((string)Env::get('PAYSTACK_SECRET_KEY', ''));
$webhookSecret = trim((string)Env::get('PAYSTACK_WEBHOOK_SECRET', ''));

return [
    'mode'            => strtolower((string)Env::get('PAYSTACK_MODE', 'test')) === 'live' ? 'live' : 'test',
    'public_key'      => trim((string)Env::get('PAYSTACK_PUBLIC_KEY', '')),
    'secret_key'      => $secretKey,
    // Paystack signs webhooks with the secret key (or dedicated webhook secret if provided)
    'webhook_secret'  => $webhookSecret !== '' ? $webhookSecret : $secretKey,
    'currency'        => strtoupper((string)Env::get('PAYSTACK_CURRENCY', 'GHS')),
    'callback_url'    => trim((string)Env::get('PAYSTACK_CALLBACK_URL', '')),
    'base_url'        => 'https://api.paystack.co',
    // Supported Ghana channels; Paystack filters automatically by school's enabled account channels
    'default_channels' => ['card', 'mobile_money', 'bank_transfer'],
];
