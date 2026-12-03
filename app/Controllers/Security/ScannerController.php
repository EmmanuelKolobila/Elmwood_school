<?php
/**
 * Security & Reception Gate Scanner Controller
 * Camera-based QR verification, identity confirmation, and handover logging
 * Elmwood International School
 */

declare(strict_types=1);

namespace App\Controllers\Security;

use App\Helpers\Auth;
use App\Helpers\Database;
use App\Helpers\Router;
use App\Helpers\Session;
use App\Helpers\View;
use App\Models\PickupRequest;
use App\Models\PickupQR;
use App\Models\CampusSetting;
use App\Models\LocationSession;

class ScannerController
{
    /**
     * Gate Scanner & Live Monitor Terminal
     */
    public function index(): void
    {
        $user = Auth::user();
        $today = date('Y-m-d');
        $stats = PickupRequest::getDailyStats($today);
        $dailyRequests = PickupRequest::getDailyFeed($today);
        $campus = CampusSetting::get();
        $approachingAlerts = LocationSession::getActiveApproachingAlerts();

        View::render('security.scanner', [
            'title'             => 'Gate Security & Pickup Scanner | Elmwood International School',
            'user'              => $user,
            'today'             => $today,
            'stats'             => $stats,
            'dailyRequests'     => $dailyRequests,
            'campus'            => $campus,
            'approachingAlerts' => $approachingAlerts,
        ], 'security');
    }

    /**
     * AJAX: Verify scanned or entered QR token
     */
    public function verify(): void
    {
        header('Content-Type: application/json');

        $input = json_decode(file_get_contents('php://input'), true) ?? $_POST;
        $token = trim((string)($input['token'] ?? ''));

        if (empty($token)) {
            echo json_encode([
                'success' => false,
                'status'  => 'Invalid',
                'message' => 'Please present or enter a valid QR code token.',
            ]);
            exit;
        }

        $result = PickupQR::verifyToken($token);
        $record = $result['record'] ?? null;

        if (is_array($record)) {
            foreach (['student_photo', 'person_photo', 'parent_avatar'] as $photoKey) {
                if (!empty($record[$photoKey]) && !preg_match('#^(https?://|/)#i', (string)$record[$photoKey])) {
                    $record[$photoKey] = View::asset($record[$photoKey]);
                }
            }
        }

        echo json_encode([
            'success' => ($result['status'] === 'Valid'),
            'status'  => $result['status'],
            'message' => $result['message'],
            'record'  => $record,
        ]);
        exit;
    }

    /**
     * AJAX: Confirm student handover by security/reception
     */
    public function confirmHandover(): void
    {
        header('Content-Type: application/json');

        $input = json_decode(file_get_contents('php://input'), true) ?? $_POST;
        $qrAuthId = (int)($input['qr_auth_id'] ?? 0);
        $requestId = (int)($input['request_id'] ?? 0);
        $notes = trim((string)($input['notes'] ?? ''));

        if ($qrAuthId <= 0 && $requestId <= 0) {
            echo json_encode([
                'success' => false,
                'message' => 'Invalid authorization or request ID provided.',
            ]);
            exit;
        }

        $officerId = Auth::id() ?? 1;
        $deviceInfo = $_SERVER['HTTP_USER_AGENT'] ?? 'Gate Terminal Camera';

        $success = PickupQR::confirmHandover($qrAuthId, $officerId, $deviceInfo, $notes, $requestId);

        if ($success) {
            echo json_encode([
                'success' => true,
                'message' => 'Student handover confirmed! Verification logged in security audit.',
            ]);
        } else {
            echo json_encode([
                'success' => false,
                'message' => 'Failed to confirm handover. The pass may already have been used or revoked.',
            ]);
        }
        exit;
    }

    /**
     * AJAX: Live Feed Polling for Gate Monitor
     */
    public function liveFeed(): void
    {
        header('Content-Type: application/json');

        $today = date('Y-m-d');
        $feed = PickupRequest::getDailyFeed($today);
        $stats = PickupRequest::getDailyStats($today);
        $approachingAlerts = LocationSession::getActiveApproachingAlerts();

        echo json_encode([
            'success'           => true,
            'stats'             => $stats,
            'feed'              => $feed,
            'approachingAlerts' => $approachingAlerts,
        ]);
        exit;
    }

    /**
     * AJAX: Mark student as being prepared for handover
     */
    public function prepareStudent(): void
    {
        header('Content-Type: application/json');

        $input = json_decode(file_get_contents('php://input'), true) ?? $_POST;
        $requestId = (int)($input['request_id'] ?? 0);

        if ($requestId <= 0) {
            echo json_encode(['success' => false, 'message' => 'Invalid request ID.']);
            exit;
        }

        $success = PickupRequest::updateStatus($requestId, 'Preparing Student for Handover');

        echo json_encode([
            'success' => $success,
            'message' => $success ? 'Classroom notified: Student is being prepared for handover.' : 'Unable to update status.',
        ]);
        exit;
    }

    /**
     * Security Audit Logs View
     */
    public function audit(): void
    {
        $user = Auth::user();
        $logs = PickupQR::getAuditLogs(60);

        View::render('security.audit', [
            'title' => 'Pickup Verification Audit Trail | Elmwood Security',
            'user'  => $user,
            'logs'  => $logs,
        ], 'security');
    }
}
