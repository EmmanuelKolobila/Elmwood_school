<?php
/**
 * Pickup QR Authorisation & Verification Model
 * Elmwood International School
 */

declare(strict_types=1);

namespace App\Models;

use App\Helpers\Database;

class PickupQR
{
    /**
     * Generate secure pickup token and store QR authorisation record
     */
    public static function generate(int $pickupRequestId, int $studentId, int $validHours = 8, ?string $customPassword = null): array
    {
        $db = Database::getConnection();

        // High entropy secure token: EIS-PK-YYYYMMDD-HEX
        $plainToken = 'EIS-PK-' . date('Ymd') . '-' . strtoupper(bin2hex(random_bytes(6)));
        $tokenHash = hash('sha256', $plainToken);
        $hint = substr($plainToken, -6);

        // Generate or use custom 6-digit / alphanumeric verification password
        $password = !empty($customPassword) ? trim($customPassword) : (string)random_int(100000, 999999);

        $now = date('Y-m-d H:i:s');
        $validUntil = date('Y-m-d H:i:s', strtotime("+{$validHours} hours"));

        // Check if an authorization record already exists for this request
        $existing = Database::fetch("SELECT id FROM pickup_qr_authorisations WHERE pickup_request_id = ? LIMIT 1", [$pickupRequestId]);

        if ($existing) {
            $stmt = $db->prepare("
                UPDATE pickup_qr_authorisations 
                SET token_hash = ?, original_token_hint = ?, pickup_password = ?, valid_from = ?, valid_until = ?, is_used = 0, used_at = NULL, is_revoked = 0, revoked_at = NULL
                WHERE id = ?
            ");
            $stmt->execute([$tokenHash, $hint, $password, $now, $validUntil, $existing['id']]);
            $qrAuthId = (int)$existing['id'];
        } else {
            $stmt = $db->prepare("
                INSERT INTO pickup_qr_authorisations 
                (pickup_request_id, student_id, token_hash, original_token_hint, pickup_password, valid_from, valid_until, is_used, is_revoked, created_at)
                VALUES (?, ?, ?, ?, ?, ?, ?, 0, 0, NOW())
            ");
            $stmt->execute([$pickupRequestId, $studentId, $tokenHash, $hint, $password, $now, $validUntil]);
            $qrAuthId = (int)$db->lastInsertId();
        }

        // Synchronize password to pickup_requests as well
        $db->prepare("UPDATE pickup_requests SET pickup_password = ? WHERE id = ?")->execute([$password, $pickupRequestId]);

        return [
            'id'              => $qrAuthId,
            'token'           => $plainToken,
            'token_hash'      => $tokenHash,
            'hint'            => $hint,
            'pickup_password' => $password,
            'valid_from'      => $now,
            'valid_until'     => $validUntil,
        ];
    }

    /**
     * Verify a presented QR code token or verification password (scanned by camera or typed)
     */
    public static function verifyToken(string $token): array
    {
        $cleanToken = trim($token);
        if (empty($cleanToken)) {
            return [
                'status'  => 'Invalid',
                'message' => 'Empty QR token or verification password presented.',
            ];
        }

        $tokenHash = hash('sha256', $cleanToken);

        // Lookup authorization record by hash, hint, request code, OR verification password
        $record = Database::fetch("
            SELECT pqr.*, 
                   pr.id as request_id, pr.request_code, pr.status as request_status, pr.pickup_date, pr.notes as request_notes,
                   COALESCE(pr.pickup_password, pqr.pickup_password, pqr.original_token_hint) as pickup_password,
                   s.id as student_id, s.first_name as student_first_name, s.last_name as student_last_name, 
                   s.student_id as student_code, s.photo as student_photo, s.date_of_birth, s.gender,
                   c.name as class_name, c.nickname as class_nickname,
                   d.name as department_name,
                   pu.first_name as parent_first_name, pu.last_name as parent_last_name, pu.phone as parent_phone, pu.avatar as parent_avatar,
                   app.id as person_id, app.full_name as person_name, app.relationship as person_relation, 
                   app.phone_number as person_phone, app.id_type as person_id_type, app.id_number as person_id_number, 
                   app.photo as person_photo,
                   u.first_name as used_by_staff_name
            FROM pickup_qr_authorisations pqr
            JOIN pickup_requests pr ON pr.id = pqr.pickup_request_id
            JOIN students s ON s.id = pqr.student_id
            JOIN classes c ON c.id = s.current_class_id
            JOIN departments d ON d.id = s.department_id
            JOIN parents p ON p.id = pr.parent_id
            JOIN users pu ON pu.id = p.user_id
            LEFT JOIN authorised_pickup_persons app ON app.id = pr.pickup_person_id
            LEFT JOIN users u ON u.id = pqr.used_by_staff_id
            WHERE pqr.token_hash = ? 
               OR pqr.original_token_hint = ? 
               OR pr.request_code = ?
               OR pqr.pickup_password = ?
               OR pr.pickup_password = ?
            LIMIT 1
        ", [$tokenHash, $cleanToken, $cleanToken, $cleanToken, $cleanToken]);

        // If not found in QR authorisations, check for active parent self-pickup requests
        if (!$record) {
            $selfRecord = Database::fetch("
                SELECT NULL as id,
                       pr.id as request_id, pr.request_code, pr.status as request_status, pr.pickup_date, pr.notes as request_notes,
                       pr.pickup_password as pickup_password,
                       s.id as student_id, s.first_name as student_first_name, s.last_name as student_last_name, 
                       s.student_id as student_code, s.photo as student_photo, s.date_of_birth, s.gender,
                       c.name as class_name, c.nickname as class_nickname,
                       d.name as department_name,
                       pu.first_name as parent_first_name, pu.last_name as parent_last_name, pu.phone as parent_phone, pu.avatar as parent_avatar,
                       NULL as person_id, NULL as person_name, 'Parent' as person_relation, 
                       pu.phone as person_phone, 'Parent Profile' as person_id_type, 'Verified Parent' as person_id_number, 
                       pu.avatar as person_photo,
                       NULL as used_by_staff_name,
                       NULL as original_token_hint,
                       0 as is_used, 0 as is_revoked,
                       pr.created_at as valid_from,
                       DATE_ADD(pr.created_at, INTERVAL 12 HOUR) as valid_until
                FROM pickup_requests pr
                JOIN students s ON s.id = pr.student_id
                JOIN classes c ON c.id = s.current_class_id
                JOIN departments d ON d.id = s.department_id
                JOIN parents p ON p.id = pr.parent_id
                JOIN users pu ON pu.id = p.user_id
                WHERE (pr.request_code = ? OR s.student_id = ? OR pr.pickup_password = ?)
                  AND pr.pickup_date = CURDATE()
                  AND pr.status != 'Pickup Cancelled'
                LIMIT 1
            ", [$cleanToken, $cleanToken, $cleanToken]);

            if ($selfRecord) {
                if ($selfRecord['request_status'] === 'Student Handover Completed') {
                    return [
                        'status'  => 'Already Used',
                        'message' => 'SECURITY ALERT: Student handover for this pickup was already completed today.',
                        'record'  => $selfRecord,
                    ];
                }
                return [
                    'status'  => 'Valid',
                    'message' => 'PARENT CONFIRMED PICKUP: Parent is personally collecting the student. Confirm physical identity and complete handover.',
                    'record'  => $selfRecord,
                ];
            }

            return [
                'status'  => 'Invalid',
                'message' => 'Unrecognized QR code or verification password. Please verify the code and try again.',
            ];
        }

        $now = date('Y-m-d H:i:s');

        // Check if revoked
        if ((int)$record['is_revoked'] === 1 || $record['request_status'] === 'Pickup Cancelled') {
            return [
                'status'  => 'Revoked',
                'message' => 'SECURITY WARNING: This pickup authorization was REVOKED by the parent or school administration.',
                'record'  => $record,
            ];
        }

        // Check if already used
        if ((int)$record['is_used'] === 1 || $record['request_status'] === 'Student Handover Completed') {
            $usedAtTime = !empty($record['used_at']) ? date('H:i, d M Y', strtotime($record['used_at'])) : 'Earlier today';
            $staff = $record['used_by_staff_name'] ?: 'Gate Security';
            return [
                'status'  => 'Already Used',
                'message' => "SECURITY ALERT: This pickup pass has ALREADY BEEN USED at {$usedAtTime} by {$staff}.",
                'record'  => $record,
            ];
        }

        // Check expiry
        if ($record['valid_until'] < $now) {
            $expiredAt = date('H:i, d M Y', strtotime($record['valid_until']));
            return [
                'status'  => 'Expired',
                'message' => "This pickup pass expired at {$expiredAt}. Please request the parent to generate a fresh QR code.",
                'record'  => $record,
            ];
        }

        // Check if not yet valid
        if ($record['valid_from'] > $now) {
            $validFrom = date('H:i, d M Y', strtotime($record['valid_from']));
            return [
                'status'  => 'Not Yet Valid',
                'message' => "This pickup pass is only valid starting from {$validFrom}.",
                'record'  => $record,
            ];
        }

        // Valid pass! Update status to QR Verified if still earlier
        if ($record['request_status'] !== 'Student Handover Completed' && $record['request_status'] !== 'QR Verified') {
            PickupRequest::updateStatus((int)$record['request_id'], 'QR Verified', null, 'QR token / password scanned and validated');
        }

        return [
            'status'  => 'Valid',
            'message' => 'AUTHORIZED PICKUP: Valid pass. Cross-check physical identity against the guardian profile and complete student handover.',
            'record'  => $record,
        ];
    }

    /**
     * Confirm and complete student handover (supports both QR auth and direct request)
     */
    public static function confirmHandover(
        int $qrAuthId = 0, 
        int $scannedByUserId = 1, 
        ?string $deviceInfo = null, 
        ?string $notes = null,
        ?int $requestId = null
    ): bool {
        $db = Database::getConnection();

        $auth = null;
        if ($qrAuthId > 0) {
            $auth = Database::fetch("SELECT * FROM pickup_qr_authorisations WHERE id = ? LIMIT 1", [$qrAuthId]);
            if ($auth) {
                if ((int)$auth['is_used'] === 1) {
                    return false;
                }
                $requestId = (int)$auth['pickup_request_id'];
            }
        }

        if (!$requestId) {
            return false;
        }

        $request = Database::fetch("SELECT * FROM pickup_requests WHERE id = ? LIMIT 1", [$requestId]);
        if (!$request || $request['status'] === 'Student Handover Completed') {
            return false;
        }

        $studentId = (int)$request['student_id'];

        // 2. Mark QR authorisations as used if auth exists
        if ($auth && $qrAuthId > 0) {
            $stmt = $db->prepare("
                UPDATE pickup_qr_authorisations 
                SET is_used = 1, used_at = NOW(), used_by_staff_id = ? 
                WHERE id = ?
            ");
            $stmt->execute([$scannedByUserId, $qrAuthId]);
        }

        // 3. Update pickup request status and timestamps
        $db->prepare("
            UPDATE pickup_requests 
            SET status = 'Student Handover Completed',
                handover_at = NOW(),
                completed_at = NOW(),
                handover_by_user_id = ?,
                updated_at = NOW() 
            WHERE id = ?
        ")->execute([$scannedByUserId, $requestId]);

        // 4. Log status event
        PickupRequest::logStatusEvent($requestId, 'Student Handover Completed', 'Student safely verified and handed over at gate', $scannedByUserId);

        // 5. Log verification into pickup_verifications if auth exists
        if ($qrAuthId > 0) {
            $vStmt = $db->prepare("
                INSERT INTO pickup_verifications 
                (qr_authorisation_id, pickup_request_id, scanned_by_user_id, verification_result, verified_at, device_info, notes)
                VALUES (?, ?, ?, 'Valid', NOW(), ?, ?)
            ");
            $vStmt->execute([
                $qrAuthId,
                $requestId,
                $scannedByUserId,
                $deviceInfo ?: ($_SERVER['HTTP_USER_AGENT'] ?? 'Gate Scanner'),
                $notes ?: 'Student safely verified and handed over at security gate',
            ]);
        }

        // 6. Record in student_handover_records
        $personId = $request['pickup_person_id'] ?? null;
        $db->prepare("
            INSERT INTO student_handover_records
            (pickup_request_id, student_id, pickup_person_id, verified_by_staff_id, handover_time, physical_id_checked, notes)
            VALUES (?, ?, ?, ?, NOW(), 1, ?)
        ")->execute([
            $requestId,
            $studentId,
            $personId,
            $scannedByUserId,
            $notes ?: 'Handover verified and recorded at security gate',
        ]);

        // 7. Stop location session
        LocationSession::stopSession($requestId);

        // 8. Send completion notification to parent and teachers
        $student = Database::fetch("SELECT first_name, last_name, current_class_id FROM students WHERE id = ? LIMIT 1", [$studentId]);
        $parent = Database::fetch("SELECT user_id FROM parents WHERE id = ? LIMIT 1", [(int)$request['parent_id']]);
        $studentName = $student ? ($student['first_name'] . ' ' . $student['last_name']) : 'Student';

        if ($parent) {
            Notification::sendToUser(
                (int)$parent['user_id'],
                "Pickup Handover Completed",
                "Your child {$studentName} has been safely collected and verified at the security gate at " . date('h:i A') . ".",
                'success',
                'fa-circle-check',
                '/parent/dashboard'
            );
        }

        Notification::sendToStudentTeachers(
            $studentId,
            "Student Dismissal Complete",
            "{$studentName} has been safely handed over at the security gate.",
            'info',
            'fa-circle-check',
            '/teacher/dashboard'
        );

        return true;
    }

    /**
     * Get recent verification logs for security audit
     */
    public static function getAuditLogs(int $limit = 50): array
    {
        return Database::fetchAll("
            SELECT pv.*,
                   s.first_name as student_first_name, s.last_name as student_last_name, s.student_id as student_code,
                   c.name as class_name, c.nickname as class_nickname,
                   app.full_name as person_name, app.relationship as person_relation, app.phone_number as person_phone,
                   pu.first_name as parent_first_name, pu.last_name as parent_last_name,
                   u.first_name as officer_first_name, u.last_name as officer_last_name
            FROM pickup_verifications pv
            JOIN pickup_requests pr ON pr.id = pv.pickup_request_id
            JOIN students s ON s.id = pr.student_id
            JOIN classes c ON c.id = s.current_class_id
            JOIN parents p ON p.id = pr.parent_id
            JOIN users pu ON pu.id = p.user_id
            LEFT JOIN authorised_pickup_persons app ON app.id = pr.pickup_person_id
            LEFT JOIN users u ON u.id = pv.scanned_by_user_id
            ORDER BY pv.verified_at DESC
            LIMIT ?
        ", [$limit]);
    }
}
