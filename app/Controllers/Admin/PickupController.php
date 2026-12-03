<?php
/**
 * Admin Pickup Management & Safety Controller
 * Complete Pickup Management Dashboard, GPS Map, Live Polling & Sound Alerts
 * Elmwood International School
 */

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Helpers\Auth;
use App\Helpers\Database;
use App\Helpers\Router;
use App\Helpers\Session;
use App\Helpers\View;
use App\Models\PickupRequest;
use App\Models\PickupQR;
use App\Models\SchoolClass;
use App\Models\Department;
use App\Models\CampusSetting;
use App\Models\LocationSession;

class PickupController
{
    /**
     * Admin Daily Pickup Monitor Overview
     */
    public function index(): void
    {
        $today = date('Y-m-d');
        $stats = PickupRequest::getDailyStats($today);
        $dailyRequests = PickupRequest::getDailyFeed($today);
        $classes = SchoolClass::all();
        $campus = CampusSetting::get();
        $activeAlerts = LocationSession::getActiveApproachingAlerts();

        View::render('admin.pickup.index', [
            'title'         => 'Student Pickup Management & Gate Monitor | Elmwood Admin',
            'today'         => $today,
            'stats'         => $stats,
            'dailyRequests' => $dailyRequests,
            'classes'       => $classes,
            'campus'        => $campus,
            'activeAlerts'  => $activeAlerts,
        ], 'admin');
    }

    /**
     * AJAX: Live Feed Polling for Admin Pickup Dashboard
     */
    public function liveFeed(): void
    {
        header('Content-Type: application/json');

        $today = date('Y-m-d');
        $stats = PickupRequest::getDailyStats($today);
        $dailyRequests = PickupRequest::getDailyFeed($today);
        $activeAlerts = LocationSession::getActiveApproachingAlerts();

        echo json_encode([
            'success'      => true,
            'stats'        => $stats,
            'feed'         => $dailyRequests,
            'activeAlerts' => $activeAlerts,
            'server_time'  => date('h:i:s A'),
        ]);
        exit;
    }

    /**
     * Security & Verification Audit Trail
     */
    public function audit(): void
    {
        $logs = PickupQR::getAuditLogs(100);

        View::render('admin.pickup.audit', [
            'title' => 'Pickup Verification Audit Logs | Elmwood Admin',
            'logs'  => $logs,
        ], 'admin');
    }

    /**
     * Campus GPS Coordinates & Geofencing Settings
     */
    public function settings(): void
    {
        $campus = CampusSetting::get();

        View::render('admin.pickup.settings', [
            'title'  => 'Campus GPS & Geofence Settings | Elmwood Admin',
            'campus' => $campus,
        ], 'admin');
    }

    /**
     * Save Campus GPS Settings
     */
    public function updateSettings(): void
    {
        CampusSetting::updateSettings([
            'latitude'                => (float)($_POST['latitude'] ?? 0.34759600),
            'longitude'               => (float)($_POST['longitude'] ?? 32.58252000),
            'approaching_distance_km' => (float)($_POST['approaching_distance_km'] ?? 1.00),
            'campus_geofence_meters'  => (int)($_POST['campus_geofence_meters'] ?? 120),
            'address'                 => $_POST['address'] ?? '',
            'contact_phone'           => $_POST['contact_phone'] ?? '',
            'contact_email'           => $_POST['contact_email'] ?? '',
        ]);

        Session::setFlash('success', 'Campus GPS coordinates and geofence parameters updated successfully.');
        Router::redirect(View::url('/admin/pickup/settings'));
    }

    /**
     * Prepare student for handover (Admin action)
     */
    public function prepareStudent(): void
    {
        header('Content-Type: application/json');
        $input = json_decode(file_get_contents('php://input'), true) ?? $_POST;
        $requestId = (int)($input['request_id'] ?? 0);

        if ($requestId > 0) {
            PickupRequest::updateStatus($requestId, 'Preparing Student for Handover', Auth::id(), 'Student being escorted to dismissal area');
            echo json_encode(['success' => true]);
        } else {
            echo json_encode(['success' => false, 'message' => 'Invalid request ID.']);
        }
        exit;
    }

    /**
     * Direct Handover confirmation by Admin
     */
    public function confirmHandover(): void
    {
        header('Content-Type: application/json');
        $input = json_decode(file_get_contents('php://input'), true) ?? $_POST;
        $qrAuthId = (int)($input['qr_auth_id'] ?? 0);
        $requestId = (int)($input['request_id'] ?? 0);
        $notes = trim((string)($input['notes'] ?? 'Handover verified and recorded by administrator'));

        if ($qrAuthId > 0 || $requestId > 0) {
            $officerId = Auth::id() ?? 1;
            $success = PickupQR::confirmHandover($qrAuthId, $officerId, 'Admin Console', $notes, $requestId);
            echo json_encode(['success' => $success]);
        } else {
            echo json_encode(['success' => false, 'message' => 'Invalid authorization or request ID.']);
        }
        exit;
    }
}
