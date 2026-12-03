<?php
/**
 * Phase 7 Seed Data: Broadcast Messages, Recipient Logs, and Website Inquiries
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
use App\Models\Message;

$db = Database::getConnection();

echo "--- SEEDING PHASE 7: COMMUNICATION & CMS DEMO DATA ---" . PHP_EOL;

// 1. Fetch Admin User
$adminUser = Database::fetch("SELECT id FROM users WHERE username = 'admin' LIMIT 1");
$adminId = $adminUser ? (int)$adminUser['id'] : 1;

// 2. Check if messages already exist
$msgCount = (int)Database::fetchColumn("SELECT COUNT(*) FROM messages");
if ($msgCount === 0) {
    // Broadcast 1: To All Parents
    Message::send([
        'sender_id'       => $adminId,
        'recipient_group' => 'All Parents',
        'title'           => 'Term 1 Parent-Teacher Academic Consultation Notice',
        'content'         => "Dear Elmwood Parents and Guardians,\n\nWe cordially invite you to our upcoming Parent-Teacher Academic Consultation Sessions scheduled for next week. This is an invaluable opportunity to review your child's progress, discuss term assessment reports, and partner with class and subject teachers on future learning milestones.\n\nIndividual time slots have been allocated. Please contact the front desk if you require any adjustments.\n\nWarm regards,\nOffice of the Head Teacher\nElmwood International School",
    ]);

    // Broadcast 2: To All Teachers
    Message::send([
        'sender_id'       => $adminId,
        'recipient_group' => 'All Teachers',
        'title'           => 'Staff Professional Development: Digital Learning & Inclusivity',
        'content'         => "Colleagues,\n\nPlease be reminded that our termly Professional Development session on 'Differentiated Learning & Inclusive Classrooms' in collaboration with the AROA iCan Centre will take place this Friday at 3:30 PM in the Main Staff Conference Room.\n\nAttendance is mandatory for all primary and EYFS educators.\n\nAcademic Affairs\nElmwood International School",
    ]);

    echo "  [OK] Seeded 2 broadcast messages with recipient delivery logs." . PHP_EOL;
} else {
    echo "  [INFO] Broadcast messages already present." . PHP_EOL;
}

// 3. Seed Website Contact Inquiries into notifications
$inqCount = (int)Database::fetchColumn("SELECT COUNT(*) FROM notifications WHERE icon = 'fa-envelope'");
if ($inqCount === 0) {
    $db->prepare("
        INSERT INTO notifications (user_id, title, message, type, icon, created_at)
        VALUES 
        (
            ?,
            'New Website Inquiry: Admission Inquiry for Little Tots (Sprouts) 2026/2027',
            'From: Dr. Sarah Atuhaire (sarah.atuhaire@example.com / +256 702 444 888)\n\nHello Admissions Office, I am inquiring about the registration requirements and term dates for the Little Tots Sprouts class for my 3-year-old daughter. Could you kindly email me the fee schedule and prospectus?',
            'info',
            'fa-envelope',
            DATE_SUB(NOW(), INTERVAL 2 HOUR)
        ),
        (
            ?,
            'New Website Inquiry: SEND - AROA iCan Centre Facility Tour Request',
            'From: Eng. Ronald Kigozi (ronald.kigozi@example.com / +256 772 123 999)\n\nGood day, I would like to schedule a walk-through tour of the AROA iCan Centre sensory facilities for my 5-year-old son who requires specialized learning support. Please let me know available slots this Thursday or Friday.',
            'info',
            'fa-envelope',
            DATE_SUB(NOW(), INTERVAL 1 DAY)
        )
    ")->execute([$adminId, $adminId]);

    echo "  [OK] Seeded 2 website contact inquiries." . PHP_EOL;
} else {
    echo "  [INFO] Website inquiries already present." . PHP_EOL;
}

echo "PHASE 7 DEMO SEEDING COMPLETE!" . PHP_EOL;
