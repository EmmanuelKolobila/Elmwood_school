<?php
/**
 * Phase 5 Seed Data: Security Officers, Authorised Pickup Persons, QR Passes & Verification Logs
 * Elmwood International School
 */

declare(strict_types=1);

require_once __DIR__ . '/../config/database.php';
spl_autoload_register(function ($class) {
    $prefix = 'App\\';
    $base_dir = __DIR__ . '/../app/';
    $len = strlen($prefix);
    if (strncmp($prefix, $class, $len) !== 0) return;
    $relative_class = substr($class, $len);
    $file = $base_dir . str_replace('\\', '/', $relative_class) . '.php';
    if (file_exists($file)) require $file;
});

use App\Helpers\Database;
use App\Models\PickupPerson;
use App\Models\PickupRequest;
use App\Models\PickupQR;

$db = Database::getConnection();

echo "--- SEEDING PHASE 5: QR PICKUP VERIFICATION SYSTEM ---" . PHP_EOL;

// 1. Ensure Security Officer User
$securityRole = Database::fetch("SELECT id FROM roles WHERE role_key = 'security' LIMIT 1");
$securityRoleId = $securityRole ? (int)$securityRole['id'] : 6;

$secUser = Database::fetch("SELECT id FROM users WHERE username = 'security' LIMIT 1");
if (!$secUser) {
    $passHash = password_hash('Security@2026', PASSWORD_DEFAULT);
    $db->prepare("
        INSERT INTO users (username, email, password_hash, first_name, last_name, phone, status, created_at)
        VALUES ('security', 'security@elmwoodschool.ac', ?, 'Patrick', 'Okello', '+256 700 888 999', 'active', NOW())
    ")->execute([$passHash]);
    $secUserId = (int)$db->lastInsertId();
    $db->prepare("INSERT INTO user_roles (user_id, role_id) VALUES (?, ?)")->execute([$secUserId, $securityRoleId]);
    echo "  [OK] Created Security Officer: 'security' / 'Security@2026' (Officer Patrick Okello)" . PHP_EOL;
} else {
    $secUserId = (int)$secUser['id'];
    echo "  [INFO] Security Officer already exists (ID: {$secUserId})" . PHP_EOL;
}

// 2. Ensure Receptionist User
$receptionRole = Database::fetch("SELECT id FROM roles WHERE role_key = 'receptionist' LIMIT 1");
$receptionRoleId = $receptionRole ? (int)$receptionRole['id'] : 5;

$recUser = Database::fetch("SELECT id FROM users WHERE username = 'reception' LIMIT 1");
if (!$recUser) {
    $passHash = password_hash('Reception@2026', PASSWORD_DEFAULT);
    $db->prepare("
        INSERT INTO users (username, email, password_hash, first_name, last_name, phone, status, created_at)
        VALUES ('reception', 'reception@elmwoodschool.ac', ?, 'Grace', 'Nambi', '+256 700 777 666', 'active', NOW())
    ")->execute([$passHash]);
    $recUserId = (int)$db->lastInsertId();
    $db->prepare("INSERT INTO user_roles (user_id, role_id) VALUES (?, ?)")->execute([$recUserId, $receptionRoleId]);
    echo "  [OK] Created Receptionist: 'reception' / 'Reception@2026' (Grace Nambi)" . PHP_EOL;
} else {
    $recUserId = (int)$recUser['id'];
    echo "  [INFO] Receptionist already exists (ID: {$recUserId})" . PHP_EOL;
}

// 3. Fetch Parent and Children
$parent = Database::fetch("SELECT id, user_id FROM parents LIMIT 1");
$parentId = $parent ? (int)$parent['id'] : 1;

$students = Database::fetchAll("SELECT s.id, s.first_name, s.last_name, s.current_class_id FROM students s LIMIT 2");
if (empty($students)) {
    echo "  [ERROR] No students found to link pickups." . PHP_EOL;
    exit;
}

$liamId = (int)$students[0]['id'];
$sophiaId = isset($students[1]) ? (int)$students[1]['id'] : $liamId;

// 4. Seed Authorised Pickup Persons
$existingPersons = Database::fetchAll("SELECT id FROM authorised_pickup_persons WHERE parent_id = ?", [$parentId]);
if (empty($existingPersons)) {
    // Person 1: Mary Davis (Mother) for Liam
    $maryId = PickupPerson::create([
        'student_id'   => $liamId,
        'parent_id'    => $parentId,
        'full_name'    => 'Mary Davis',
        'relationship' => 'Mother',
        'phone_number' => '+256 700 333 444',
        'id_type'      => 'National ID',
        'id_number'    => 'CF9823412098K',
        'is_active'    => 1,
    ]);

    // Person 2: James Mukasa (Authorised Family Driver) for Liam
    $jamesId = PickupPerson::create([
        'student_id'   => $liamId,
        'parent_id'    => $parentId,
        'full_name'    => 'James Mukasa',
        'relationship' => 'Authorised Driver',
        'phone_number' => '+256 772 555 777',
        'id_type'      => 'Driving License',
        'id_number'    => 'DL-UG-882319',
        'is_active'    => 1,
    ]);

    // Person 3: Mary Davis for Sophia
    if ($sophiaId !== $liamId) {
        PickupPerson::create([
            'student_id'   => $sophiaId,
            'parent_id'    => $parentId,
            'full_name'    => 'Mary Davis',
            'relationship' => 'Mother',
            'phone_number' => '+256 700 333 444',
            'id_type'      => 'National ID',
            'id_number'    => 'CF9823412098K',
            'is_active'    => 1,
        ]);
        PickupPerson::create([
            'student_id'   => $sophiaId,
            'parent_id'    => $parentId,
            'full_name'    => 'James Mukasa',
            'relationship' => 'Authorised Driver',
            'phone_number' => '+256 772 555 777',
            'id_type'      => 'Driving License',
            'id_number'    => 'DL-UG-882319',
            'is_active'    => 1,
        ]);
    }

    echo "  [OK] Registered authorised guardians: Mary Davis (Mother) & James Mukasa (Driver)" . PHP_EOL;
} else {
    $jamesId = (int)$existingPersons[0]['id'];
    echo "  [INFO] Authorised pickup persons already seeded." . PHP_EOL;
}

// 5. Seed Today's Active Pickup Request for Liam Davis
$today = date('Y-m-d');
$activeReq = Database::fetch("SELECT id FROM pickup_requests WHERE student_id = ? AND pickup_date = ? LIMIT 1", [$liamId, $today]);

if (!$activeReq) {
    // Fetch driver James
    $driver = Database::fetch("SELECT id FROM authorised_pickup_persons WHERE full_name LIKE '%Mukasa%' LIMIT 1");
    $pickupPersonId = $driver ? (int)$driver['id'] : null;

    $reqId = PickupRequest::create([
        'student_id'       => $liamId,
        'parent_id'        => $parentId,
        'pickup_person_id' => $pickupPersonId,
        'pickup_date'      => $today,
        'status'           => 'Parent Approaching Campus',
        'notes'            => 'Leaving early for doctor checkup at 3:30 PM with driver James',
    ]);

    $qrData = PickupQR::generate($reqId, $liamId, 10);
    echo "  [OK] Generated active pickup pass for Liam Davis (Pass Code: {$qrData['token']}, Hint: {$qrData['hint']})" . PHP_EOL;
} else {
    echo "  [INFO] Today's pickup pass for Liam already exists (ID: {$activeReq['id']})" . PHP_EOL;
}

// 6. Seed Yesterday's Completed Verification for Sophia Davis (Audit History)
$yesterday = date('Y-m-d', strtotime('-1 day'));
$completedReq = Database::fetch("SELECT id FROM pickup_requests WHERE student_id = ? AND pickup_date = ? LIMIT 1", [$sophiaId, $yesterday]);

if (!$completedReq) {
    $reqCode = 'EIS-REQ-' . date('Y') . '-YEST01';
    $db->prepare("
        INSERT INTO pickup_requests 
        (request_code, student_id, parent_id, pickup_person_id, pickup_date, status, notes, created_at, updated_at)
        VALUES (?, ?, ?, NULL, ?, 'Student Handover Completed', 'Standard afternoon dismissal', ?, ?)
    ")->execute([$reqCode, $sophiaId, $parentId, $yesterday, $yesterday . ' 15:30:00', $yesterday . ' 16:15:00']);
    $histReqId = (int)$db->lastInsertId();

    $histToken = 'EIS-PK-' . date('Ymd', strtotime($yesterday)) . '-YEST01';
    $histHash = hash('sha256', $histToken);
    $db->prepare("
        INSERT INTO pickup_qr_authorisations 
        (pickup_request_id, student_id, token_hash, original_token_hint, valid_from, valid_until, is_used, used_at, used_by_staff_id, is_revoked, created_at)
        VALUES (?, ?, ?, 'YEST01', ?, ?, 1, ?, ?, 0, ?)
    ")->execute([
        $histReqId,
        $sophiaId,
        $histHash,
        $yesterday . ' 14:00:00',
        $yesterday . ' 18:00:00',
        $yesterday . ' 16:14:22',
        $secUserId,
        $yesterday . ' 14:00:00',
    ]);
    $histAuthId = (int)$db->lastInsertId();

    $db->prepare("
        INSERT INTO pickup_verifications 
        (qr_authorisation_id, pickup_request_id, scanned_by_user_id, verification_result, verified_at, device_info, notes)
        VALUES (?, ?, ?, 'Valid', ?, 'Gate 1 Android Scanner Terminal', 'Parent presented National ID, Sophia safely handed over')
    ")->execute([$histAuthId, $histReqId, $secUserId, $yesterday . ' 16:14:22']);

    echo "  [OK] Seeded completed historical verification in audit log for Sophia Davis." . PHP_EOL;
} else {
    echo "  [INFO] Historical verification already seeded." . PHP_EOL;
}

echo "PHASE 5 DEMO SEEDING COMPLETE!" . PHP_EOL;
