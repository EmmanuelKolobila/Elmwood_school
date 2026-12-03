<?php
/**
 * Campus GPS & Geofence Settings Model
 * Elmwood International School
 */

declare(strict_types=1);

namespace App\Models;

use App\Helpers\Database;

class CampusSetting
{
    /**
     * Get active campus GPS and geofence configuration
     */
    public static function get(): array
    {
        $setting = null;
        try {
            $setting = Database::fetch("SELECT * FROM campus_settings WHERE is_active = 1 ORDER BY id ASC LIMIT 1");
        } catch (\Throwable $e) {
            $setting = null;
        }

        if (!$setting) {
            // Default fallback settings: Plot 14, Acacia Avenue, Kololo, Kampala
            return [
                'id'                      => 1,
                'school_name'             => 'Elmwood International School',
                'latitude'                => 0.34759600,
                'longitude'               => 32.58252000,
                'approaching_distance_km' => 1.00,
                'campus_geofence_meters'  => 120,
                'address'                 => 'Plot 14, Acacia Avenue, Kololo, Kampala, Uganda',
                'contact_phone'           => '+256 700 123 456',
                'contact_email'           => 'info@elmwoodschool.ac',
                'map_provider'            => 'openstreetmap',
                'is_active'               => 1,
            ];
        }

        return $setting;
    }

    /**
     * Update campus GPS settings
     */
    public static function updateSettings(array $data): bool
    {
        $db = Database::getConnection();
        $stmt = $db->prepare("
            UPDATE campus_settings 
            SET latitude = ?, 
                longitude = ?, 
                approaching_distance_km = ?, 
                campus_geofence_meters = ?, 
                address = ?, 
                contact_phone = ?, 
                contact_email = ?,
                updated_at = NOW()
            WHERE id = 1
        ");

        return $stmt->execute([
            (float)$data['latitude'],
            (float)$data['longitude'],
            (float)$data['approaching_distance_km'],
            (int)$data['campus_geofence_meters'],
            trim((string)$data['address']),
            trim((string)$data['contact_phone']),
            trim((string)$data['contact_email']),
        ]);
    }

    /**
     * Haversine formula to calculate great-circle distance between two GPS coordinates
     * Returns distance in meters
     */
    public static function haversineDistance(float $lat1, float $lon1, float $lat2, float $lon2): float
    {
        $earthRadius = 6371000.0; // Earth's radius in meters

        $lat1Rad = deg2rad($lat1);
        $lon1Rad = deg2rad($lon1);
        $lat2Rad = deg2rad($lat2);
        $lon2Rad = deg2rad($lon2);

        $deltaLat = $lat2Rad - $lat1Rad;
        $deltaLon = $lon2Rad - $lon1Rad;

        $a = sin($deltaLat / 2.0) ** 2 +
             cos($lat1Rad) * cos($lat2Rad) *
             (sin($deltaLon / 2.0) ** 2);

        $c = 2.0 * atan2(sqrt($a), sqrt(1.0 - $a));

        return round($earthRadius * $c, 2);
    }
}
