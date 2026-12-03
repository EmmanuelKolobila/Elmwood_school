<?php
/**
 * Location Tracking & Geofence Session Model
 * Elmwood International School
 */

declare(strict_types=1);

namespace App\Models;

use App\Helpers\Database;
use App\Models\CampusSetting;
use App\Models\PickupRequest;

class LocationSession
{
    /**
     * Get or initialize a live location sharing session for a pickup request
     */
    public static function getOrCreate(int $pickupRequestId, int $parentId): array
    {
        $db = Database::getConnection();
        $session = Database::fetch("SELECT * FROM location_sessions WHERE pickup_request_id = ? LIMIT 1", [$pickupRequestId]);

        if (!$session) {
            $stmt = $db->prepare("
                INSERT INTO location_sessions 
                (pickup_request_id, parent_id, is_active, started_at, has_notified_approaching, has_notified_arrived)
                VALUES (?, ?, 1, NOW(), 0, 0)
            ");
            $stmt->execute([$pickupRequestId, $parentId]);
            $sessionId = (int)$db->lastInsertId();
            $session = Database::fetch("SELECT * FROM location_sessions WHERE id = ? LIMIT 1", [$sessionId]);
        } elseif ((int)$session['is_active'] === 0) {
            $db->prepare("UPDATE location_sessions SET is_active = 1, ended_at = NULL WHERE id = ?")->execute([$session['id']]);
            $session['is_active'] = 1;
        }

        return $session;
    }

    /**
     * Record a live GPS coordinate update and process geofence rules
     */
    public static function recordUpdate(
        int $pickupRequestId,
        int $parentId,
        float $latitude,
        float $longitude,
        ?float $accuracy = null,
        ?float $speed = null
    ): array {
        $db = Database::getConnection();
        $session = self::getOrCreate($pickupRequestId, $parentId);
        $campus = CampusSetting::get();

        // 1. Calculate distance in meters using Haversine formula
        $distanceMeters = CampusSetting::haversineDistance(
            (float)$campus['latitude'],
            (float)$campus['longitude'],
            $latitude,
            $longitude
        );

        // 2. Insert into location_updates audit table
        $db->prepare("
            INSERT INTO location_updates 
            (location_session_id, latitude, longitude, accuracy, speed, distance_to_school, recorded_at)
            VALUES (?, ?, ?, ?, ?, ?, NOW())
        ")->execute([
            (int)$session['id'],
            $latitude,
            $longitude,
            $accuracy,
            $speed,
            $distanceMeters,
        ]);

        // 3. Geofence evaluation
        $approachingThresholdMeters = ((float)$campus['approaching_distance_km']) * 1000.0;
        $campusGeofenceMeters = (float)$campus['campus_geofence_meters'];

        $newStatus = 'Parent on the Way';
        $triggerAlert = null;
        $hasNotifiedApproaching = (int)$session['has_notified_approaching'];
        $hasNotifiedArrived = (int)$session['has_notified_arrived'];

        // Update approx distance on pickup_request
        $db->prepare("UPDATE pickup_requests SET approx_distance_meters = ? WHERE id = ?")->execute([$distanceMeters, $pickupRequestId]);

        if ($distanceMeters <= $campusGeofenceMeters) {
            $newStatus = 'Parent on Campus';
            if ($hasNotifiedArrived === 0) {
                $hasNotifiedArrived = 1;
                $hasNotifiedApproaching = 1;
                $triggerAlert = 'ARRIVED_CAMPUS';
                PickupRequest::updateStatus($pickupRequestId, 'Parent on Campus');

                $req = PickupRequest::find($pickupRequestId);
                if ($req) {
                    $stName = $req['student_first_name'] . ' ' . $req['student_last_name'];
                    $clName = $req['class_name'] . ($req['class_nickname'] ? ' (' . $req['class_nickname'] . ')' : '');
                    $pName = $req['person_name'] ?: ($req['parent_first_name'] . ' ' . $req['parent_last_name']);
                    $title = "PARENT HAS ARRIVED ON CAMPUS";
                    $msg = "Parent {$pName} has arrived at the campus gate to collect {$stName} ({$clName}).";
                    Notification::sendToRoles(['super_admin', 'head_teacher', 'receptionist', 'security'], $title, $msg, 'urgent', 'fa-school', '/security/scanner');
                    Notification::sendToStudentClassTeacher((int)$req['student_id'], $title, $msg, 'urgent', 'fa-school', '/teacher/dashboard');
                    Notification::sendToStudentTeachers((int)$req['student_id'], $title, $msg, 'urgent', 'fa-school', '/teacher/dashboard');
                }
            }
        } elseif ($distanceMeters <= $approachingThresholdMeters) {
            $newStatus = 'Parent Approaching Campus';
            if ($hasNotifiedApproaching === 0) {
                $hasNotifiedApproaching = 1;
                $triggerAlert = 'APPROACHING_1KM';
                PickupRequest::updateStatus($pickupRequestId, 'Parent Approaching Campus');

                $req = PickupRequest::find($pickupRequestId);
                if ($req) {
                    $stName = $req['student_first_name'] . ' ' . $req['student_last_name'];
                    $clName = $req['class_name'] . ($req['class_nickname'] ? ' (' . $req['class_nickname'] . ')' : '');
                    $pName = $req['person_name'] ?: ($req['parent_first_name'] . ' ' . $req['parent_last_name']);
                    $distTxt = $distanceMeters >= 1000 ? number_format($distanceMeters / 1000.0, 1) . ' km' : round($distanceMeters) . ' meters';
                    $title = "APPROACHING CAMPUS: Parent is approaching school";
                    $msg = "A parent ({$pName}) is approaching the school to collect {$stName} ({$clName}). Distance: {$distTxt}.";
                    Notification::sendToRoles(['super_admin', 'head_teacher', 'receptionist', 'security'], $title, $msg, 'warning', 'fa-bell', '/admin/pickup');
                    Notification::sendToStudentClassTeacher((int)$req['student_id'], $title, $msg, 'warning', 'fa-bell', '/teacher/dashboard');
                    Notification::sendToStudentTeachers((int)$req['student_id'], $title, $msg, 'warning', 'fa-bell', '/teacher/dashboard');
                }
            }
        } else {
            // Further away: set status to 'Parent on the Way' if still 'Pickup Requested'
            $currentReq = PickupRequest::find($pickupRequestId);
            if ($currentReq && $currentReq['status'] === 'Pickup Requested') {
                PickupRequest::updateStatus($pickupRequestId, 'Parent on the Way');
            }
        }

        // 4. Update session
        $db->prepare("
            UPDATE location_sessions 
            SET last_latitude = ?, 
                last_longitude = ?, 
                last_accuracy = ?, 
                last_update_at = NOW(), 
                has_notified_approaching = ?, 
                has_notified_arrived = ?
            WHERE id = ?
        ")->execute([
            $latitude,
            $longitude,
            $accuracy,
            $hasNotifiedApproaching,
            $hasNotifiedArrived,
            $session['id'],
        ]);

        // Formatted human-readable distance
        if ($distanceMeters >= 1000) {
            $distFormatted = number_format($distanceMeters / 1000.0, 1) . ' km away';
        } else {
            $distFormatted = round($distanceMeters) . ' meters away';
        }

        // Rough ETA calculation assuming average city transit speed of 30 km/h (~8.33 m/s)
        $etaMinutes = max(1, (int)round(($distanceMeters / 8.33) / 60));

        return [
            'distance_meters'    => $distanceMeters,
            'distance_formatted' => $distFormatted,
            'eta_minutes'        => $etaMinutes,
            'status'             => $newStatus,
            'trigger_alert'      => $triggerAlert,
            'school_lat'         => (float)$campus['latitude'],
            'school_lng'         => (float)$campus['longitude'],
            'approaching_radius' => $approachingThresholdMeters,
            'campus_geofence'    => $campusGeofenceMeters,
        ];
    }

    /**
     * Stop location session
     */
    public static function stopSession(int $pickupRequestId): bool
    {
        $db = Database::getConnection();
        return $db->prepare("UPDATE location_sessions SET is_active = 0, ended_at = NOW() WHERE pickup_request_id = ?")->execute([$pickupRequestId]);
    }

    /**
     * Get live approaching and on-campus students for Reception, Security & Teacher alerts
     */
    public static function getActiveApproachingAlerts(): array
    {
        return Database::fetchAll("
            SELECT pr.*, 
                   s.first_name as student_first_name, s.last_name as student_last_name, s.student_id as student_code, s.photo as student_photo,
                   c.name as class_name, c.nickname as class_nickname, c.id as class_id,
                   d.name as department_name,
                   app.full_name as person_name, app.relationship as person_relation, app.phone_number as person_phone,
                   ls.last_latitude, ls.last_longitude, ls.last_update_at,
                   (
                       SELECT lu.distance_to_school 
                       FROM location_updates lu 
                       WHERE lu.location_session_id = ls.id 
                       ORDER BY lu.id DESC LIMIT 1
                   ) as distance_meters
            FROM pickup_requests pr
            JOIN students s ON s.id = pr.student_id
            JOIN classes c ON c.id = s.current_class_id
            JOIN departments d ON d.id = s.department_id
            JOIN location_sessions ls ON ls.pickup_request_id = pr.id
            LEFT JOIN authorised_pickup_persons app ON app.id = pr.pickup_person_id
            WHERE pr.pickup_date = CURDATE()
              AND ls.is_active = 1
              AND pr.status IN ('Parent Approaching Campus', 'Parent on Campus', 'Preparing Student for Handover')
            ORDER BY 
                CASE pr.status
                    WHEN 'Parent on Campus' THEN 1
                    WHEN 'Parent Approaching Campus' THEN 2
                    WHEN 'Preparing Student for Handover' THEN 3
                    ELSE 4
                END ASC,
                ls.last_update_at DESC
        ");
    }
}
