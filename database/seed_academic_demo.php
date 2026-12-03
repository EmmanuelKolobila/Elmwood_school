<?php
/**
 * Academic & Portal Demonstration Seeder
 * Elmwood International School
 * 
 * Run via CLI: php database/seed_academic_demo.php
 * Or browser: http://localhost/1_ElmWood/database/seed_academic_demo.php
 */

declare(strict_types=1);

$isCli = (php_sapi_name() === 'cli');

function out(string $msg, bool $isCli): void {
    if ($isCli) {
        echo $msg . PHP_EOL;
    } else {
        echo '<div style="font-family:sans-serif; margin:6px 0; padding:8px 12px; background:#f0fdf4; border:1px solid #bbf7d0; color:#166534; border-radius:6px; font-size:14px;">' . htmlspecialchars($msg) . '</div>';
    }
}

try {
    $dbConfig = require __DIR__ . '/../config/database.php';
    $dsn = "mysql:host={$dbConfig['host']};port={$dbConfig['port']};dbname={$dbConfig['database']};charset={$dbConfig['charset']}";
    $pdo = new PDO($dsn, $dbConfig['username'], $dbConfig['password'], $dbConfig['options']);

    out("Connected to database '{$dbConfig['database']}'.", $isCli);

    // 1. Ensure Year 1 (Cedar, id 6) and Year 4 (Aspen, id 9) exist
    $classY1 = $pdo->query("SELECT id FROM classes WHERE name LIKE '%Year 1%' LIMIT 1")->fetch();
    $classY4 = $pdo->query("SELECT id FROM classes WHERE name LIKE '%Year 4%' LIMIT 1")->fetch();
    $classY1Id = $classY1 ? (int)$classY1['id'] : 6;
    $classY4Id = $classY4 ? (int)$classY4['id'] : 9;

    $year = $pdo->query("SELECT id FROM academic_years WHERE is_current = 1 LIMIT 1")->fetch();
    $yearId = $year ? (int)$year['id'] : 1;

    $term = $pdo->query("SELECT id FROM academic_terms WHERE academic_year_id = {$yearId} AND is_current = 1 LIMIT 1")->fetch();
    $termId = $term ? (int)$term['id'] : 1;

    // 2. Create Sample Teacher User (`teacher` / `Teacher@2026`)
    $teacherUser = $pdo->query("SELECT id FROM users WHERE username = 'teacher' OR email = 'teacher@elmwoodschool.ac'")->fetch();
    if (!$teacherUser) {
        $stmt = $pdo->prepare("INSERT INTO users (username, email, password_hash, first_name, last_name, phone, status, created_at) VALUES (?, ?, ?, ?, ?, ?, 'active', NOW())");
        $stmt->execute(['teacher', 'teacher@elmwoodschool.ac', password_hash('Teacher@2026', PASSWORD_DEFAULT), 'Grace', 'Auma', '+256 701 987 654']);
        $teacherUserId = (int)$pdo->lastInsertId();

        // Assign class_teacher role (role_id 3)
        $pdo->exec("INSERT INTO user_roles (user_id, role_id) VALUES ({$teacherUserId}, 3)");
        out("Sample Teacher user account created: teacher / Teacher@2026", $isCli);
    } else {
        $teacherUserId = (int)$teacherUser['id'];
        out("Sample Teacher user account exists (User ID: {$teacherUserId}).", $isCli);
    }

    // Ensure Teacher Profile exists
    $teacherRow = $pdo->query("SELECT id FROM teachers WHERE user_id = {$teacherUserId}")->fetch();
    if (!$teacherRow) {
        $stmt = $pdo->prepare("INSERT INTO teachers (user_id, staff_id, department_id, qualification, specialization, hire_date, status, created_at) VALUES (?, 'EIS-T001', 2, 'Bachelor of Education (Primary)', 'Early Literacy & Numeracy', '2023-01-15', 'Active', NOW())");
        $stmt->execute([$teacherUserId]);
        $teacherId = (int)$pdo->lastInsertId();
        out("Teacher profile created (ID: {$teacherId}, Staff ID: EIS-T001).", $isCli);
    } else {
        $teacherId = (int)$teacherRow['id'];
        out("Teacher profile exists (ID: {$teacherId}).", $isCli);
    }

    // Assign Teacher to Year 1 (Cedar) and Year 4 (Aspen)
    $sub1 = $pdo->query("SELECT id FROM subjects WHERE name LIKE '%English%' LIMIT 1")->fetch();
    $sub2 = $pdo->query("SELECT id FROM subjects WHERE name LIKE '%Math%' LIMIT 1")->fetch();
    $sub1Id = $sub1 ? (int)$sub1['id'] : 1;
    $sub2Id = $sub2 ? (int)$sub2['id'] : 2;

    $pdo->exec("INSERT IGNORE INTO teacher_subjects (teacher_id, subject_id, class_id, academic_year_id, is_class_teacher) VALUES ({$teacherId}, {$sub1Id}, {$classY1Id}, {$yearId}, 1)");
    $pdo->exec("INSERT IGNORE INTO teacher_subjects (teacher_id, subject_id, class_id, academic_year_id, is_class_teacher) VALUES ({$teacherId}, {$sub2Id}, {$classY1Id}, {$yearId}, 1)");
    $pdo->exec("INSERT IGNORE INTO teacher_subjects (teacher_id, subject_id, class_id, academic_year_id, is_class_teacher) VALUES ({$teacherId}, {$sub1Id}, {$classY4Id}, {$yearId}, 0)");

    out("Teacher assigned to Year 1 (Cedar) as Class Teacher and Year 4 (Aspen).", $isCli);

    // 3. Create Sample Students (Liam Davis in Year 1, Sophia Davis in Year 4)
    $student1 = $pdo->query("SELECT id FROM students WHERE student_id = 'EIS0001'")->fetch();
    if (!$student1) {
        $stmt = $pdo->prepare("INSERT INTO students (student_id, first_name, last_name, gender, date_of_birth, nationality, admission_date, academic_year_id, department_id, current_class_id, residential_address, emergency_contact_name, emergency_contact_phone, status, created_at) VALUES ('EIS0001', 'Liam', 'Davis', 'Male', '2019-04-12', 'Ugandan', '2024-09-01', ?, 2, ?, 'Plot 45, Kololo Hill, Kampala', 'Marcus Davis', '+256 702 333 444', 'Active', NOW())");
        $stmt->execute([$yearId, $classY1Id]);
        $student1Id = (int)$pdo->lastInsertId();
        out("Created sample student: Liam Davis (EIS0001) in Year 1 - Cedar", $isCli);
    } else {
        $student1Id = (int)$student1['id'];
    }

    $student2 = $pdo->query("SELECT id FROM students WHERE student_id = 'EIS0002'")->fetch();
    if (!$student2) {
        $stmt = $pdo->prepare("INSERT INTO students (student_id, first_name, last_name, gender, date_of_birth, nationality, admission_date, academic_year_id, department_id, current_class_id, residential_address, emergency_contact_name, emergency_contact_phone, status, created_at) VALUES ('EIS0002', 'Sophia', 'Davis', 'Female', '2016-08-23', 'Ugandan', '2022-09-01', ?, 2, ?, 'Plot 45, Kololo Hill, Kampala', 'Marcus Davis', '+256 702 333 444', 'Active', NOW())");
        $stmt->execute([$yearId, $classY4Id]);
        $student2Id = (int)$pdo->lastInsertId();
        out("Created sample student: Sophia Davis (EIS0002) in Year 4 - Aspen", $isCli);
    } else {
        $student2Id = (int)$student2['id'];
    }

    // Also add 2 classmates in Year 1 for roster display
    $classmate1 = $pdo->query("SELECT id FROM students WHERE student_id = 'EIS0003'")->fetch();
    if (!$classmate1) {
        $pdo->exec("INSERT INTO students (student_id, first_name, last_name, gender, date_of_birth, nationality, admission_date, academic_year_id, department_id, current_class_id, residential_address, emergency_contact_name, emergency_contact_phone, status, created_at) VALUES ('EIS0003', 'Ethan', 'Mukasa', 'Male', '2019-02-18', 'Ugandan', '2024-09-01', {$yearId}, 2, {$classY1Id}, 'Naguru Drive, Kampala', 'Dr. Mukasa', '+256 772 456 789', 'Active', NOW())");
    }
    $classmate2 = $pdo->query("SELECT id FROM students WHERE student_id = 'EIS0004'")->fetch();
    if (!$classmate2) {
        $pdo->exec("INSERT INTO students (student_id, first_name, last_name, gender, date_of_birth, nationality, admission_date, academic_year_id, department_id, current_class_id, residential_address, emergency_contact_name, emergency_contact_phone, status, created_at) VALUES ('EIS0004', 'Amara', 'Kato', 'Female', '2019-07-05', 'Ugandan', '2024-09-01', {$yearId}, 2, {$classY1Id}, 'Bukoto Heights, Kampala', 'Grace Kato', '+256 782 123 456', 'Active', NOW())");
    }

    // 4. Create Sample Parent Account (`parent` / `Parent@2026`)
    $parentUser = $pdo->query("SELECT id FROM users WHERE username = 'parent' OR email = 'parent@elmwoodschool.ac'")->fetch();
    if (!$parentUser) {
        $stmt = $pdo->prepare("INSERT INTO users (username, email, password_hash, first_name, last_name, phone, status, created_at) VALUES (?, ?, ?, ?, ?, ?, 'active', NOW())");
        $stmt->execute(['parent', 'parent@elmwoodschool.ac', password_hash('Parent@2026', PASSWORD_DEFAULT), 'Marcus', 'Davis', '+256 702 333 444']);
        $parentUserId = (int)$pdo->lastInsertId();

        // Assign parent role (role_id 8)
        $pdo->exec("INSERT INTO user_roles (user_id, role_id) VALUES ({$parentUserId}, 8)");
        out("Sample Parent user account created: parent / Parent@2026", $isCli);
    } else {
        $parentUserId = (int)$parentUser['id'];
        out("Sample Parent user account exists (User ID: {$parentUserId}).", $isCli);
    }

    $pRow = $pdo->query("SELECT id FROM parents WHERE user_id = {$parentUserId}")->fetch();
    if (!$pRow) {
        $stmt = $pdo->prepare("INSERT INTO parents (user_id, relationship, occupation, workplace, address, alt_phone, created_at) VALUES (?, 'Father', 'Civil Engineer', 'Davis Consulting Ltd', 'Plot 45, Kololo Hill, Kampala', '+256 772 111 222', NOW())");
        $stmt->execute([$parentUserId]);
        $parentId = (int)$pdo->lastInsertId();
        out("Parent profile created (ID: {$parentId}).", $isCli);
    } else {
        $parentId = (int)$pRow['id'];
        out("Parent profile exists (ID: {$parentId}).", $isCli);
    }

    // Link Parent to both Liam (EIS0001) and Sophia (EIS0002)
    $pdo->exec("INSERT IGNORE INTO student_parents (student_id, parent_id, relationship_label, is_primary, can_pickup) VALUES ({$student1Id}, {$parentId}, 'Father', 1, 1)");
    $pdo->exec("INSERT IGNORE INTO student_parents (student_id, parent_id, relationship_label, is_primary, can_pickup) VALUES ({$student2Id}, {$parentId}, 'Father', 1, 1)");
    out("Linked Liam Davis & Sophia Davis to Parent account (Multi-child switcher enabled).", $isCli);

    // 5. Seed Attendance Records for the last 15 school days
    $today = new DateTime();
    $daysCount = 0;
    while ($daysCount < 15) {
        $today->modify('-1 day');
        if ((int)$today->format('N') <= 5) { // Weekdays only
            $dStr = $today->format('Y-m-d');
            $statusLiam = ($daysCount === 3) ? 'Late' : (($daysCount === 9) ? 'Excused' : 'Present');
            $remarksLiam = ($daysCount === 3) ? 'Traffic delay on Entebbe Road' : (($daysCount === 9) ? 'Dental checkup with note' : null);

            $pdo->exec("INSERT IGNORE INTO attendance (student_id, class_id, date, status, recorded_by, remarks, created_at, updated_at) VALUES ({$student1Id}, {$classY1Id}, '{$dStr}', '{$statusLiam}', {$teacherUserId}, " . ($remarksLiam ? "'{$remarksLiam}'" : "NULL") . ", NOW(), NOW())");
            $pdo->exec("INSERT IGNORE INTO attendance (student_id, class_id, date, status, recorded_by, remarks, created_at, updated_at) VALUES ({$student2Id}, {$classY4Id}, '{$dStr}', 'Present', {$teacherUserId}, NULL, NOW(), NOW())");
            $daysCount++;
        }
    }
    out("Seeded 15 days of realistic attendance logs.", $isCli);

    // 6. Seed Sample Assessments & Marks
    $asg1 = $pdo->query("SELECT id FROM assessments WHERE title = 'Phonics & Early Reading Quiz 1'")->fetch();
    if (!$asg1) {
        $stmt = $pdo->prepare("INSERT INTO assessments (class_id, subject_id, academic_year_id, term_id, title, assessment_type, max_marks, weight_percentage, assessment_date, created_by, created_at) VALUES (?, ?, ?, ?, 'Phonics & Early Reading Quiz 1', 'Continuous Assessment', 50, 40, DATE_SUB(NOW(), INTERVAL 14 DAY), ?, NOW())");
        $stmt->execute([$classY1Id, $sub1Id, $yearId, $termId, $teacherUserId]);
        $asg1Id = (int)$pdo->lastInsertId();

        // Enter Marks for Liam (47/50 = 94% -> A*)
        $pdo->exec("INSERT INTO examination_results (assessment_id, student_id, marks_obtained, grade, remarks, is_approved, recorded_by, created_at, updated_at) VALUES ({$asg1Id}, {$student1Id}, 47.0, 'A*', 'Superb phonics sound blending and sentence comprehension.', 1, {$teacherUserId}, NOW(), NOW())");
    }

    $asg2 = $pdo->query("SELECT id FROM assessments WHERE title = 'Numbers to 20 & Addition Test'")->fetch();
    if (!$asg2) {
        $stmt = $pdo->prepare("INSERT INTO assessments (class_id, subject_id, academic_year_id, term_id, title, assessment_type, max_marks, weight_percentage, assessment_date, created_by, created_at) VALUES (?, ?, ?, ?, 'Numbers to 20 & Addition Test', 'Continuous Assessment', 100, 40, DATE_SUB(NOW(), INTERVAL 7 DAY), ?, NOW())");
        $stmt->execute([$classY1Id, $sub2Id, $yearId, $termId, $teacherUserId]);
        $asg2Id = (int)$pdo->lastInsertId();

        // Enter Marks for Liam (88/100 -> A)
        $pdo->exec("INSERT INTO examination_results (assessment_id, student_id, marks_obtained, grade, remarks, is_approved, recorded_by, created_at, updated_at) VALUES ({$asg2Id}, {$student1Id}, 88.0, 'A', 'Strong number bonds and clear workings.', 1, {$teacherUserId}, NOW(), NOW())");
    }

    out("Seeded sample Continuous Assessments and graded exam results.", $isCli);

    // 7. Seed Official Published Term Report Card for Liam Davis
    $rcCheck = $pdo->query("SELECT id FROM report_cards WHERE student_id = {$student1Id} AND academic_year_id = {$yearId} AND term_id = {$termId}")->fetch();
    if (!$rcCheck) {
        $stmt = $pdo->prepare("
            INSERT INTO report_cards (student_id, class_id, academic_year_id, term_id, attendance_total, attendance_present, teacher_comments, head_teacher_comments, is_approved, approved_by, approved_at, is_published, created_at, updated_at)
            VALUES (?, ?, ?, ?, 65, 63, ?, ?, 1, 1, NOW(), 1, NOW(), NOW())
        ");
        $tComments = "Liam has made exceptional progress in Key Stage 1 this term. He demonstrates remarkable curiosity in reading and works harmoniously with peers. Keep up this wonderful enthusiasm!";
        $htComments = "A commendable term of academic achievement and exemplary character growth. An outstanding student of Elmwood International School.";
        $stmt->execute([$student1Id, $classY1Id, $yearId, $termId, $tComments, $htComments]);
        $rcId = (int)$pdo->lastInsertId();

        // Seed Subject Breakdown
        $pdo->exec("INSERT INTO report_card_subjects (report_card_id, subject_id, assessment_marks, exam_marks, total_marks, grade, teacher_remarks) VALUES ({$rcId}, {$sub1Id}, 94.0, 91.0, 92.2, 'A*', 'Outstanding vocabulary, creative expression, and reading speed.')");
        $pdo->exec("INSERT INTO report_card_subjects (report_card_id, subject_id, assessment_marks, exam_marks, total_marks, grade, teacher_remarks) VALUES ({$rcId}, {$sub2Id}, 88.0, 85.0, 86.2, 'A', 'Very solid grasp of mental arithmetic and geometric patterns.')");

        out("Generated, approved, and published official Term Report Card for Liam Davis.", $isCli);
    }

    // 8. Seed Homework Assignment
    $hwCheck = $pdo->query("SELECT id FROM assignments WHERE class_id = {$classY1Id} AND title LIKE '%Fractions%'")->fetch();
    if (!$hwCheck) {
        $stmt = $pdo->prepare("INSERT INTO assignments (class_id, subject_id, teacher_id, title, description, due_date, max_marks, is_published, created_at) VALUES (?, ?, ?, 'Fractions & Shape Halves Activity', 'Complete pages 12-14 in the Numeracy Workbook. Color the half shapes accurately.', DATE_ADD(NOW(), INTERVAL 5 DAY), 20, 1, NOW())");
        $stmt->execute([$classY1Id, $sub2Id, $teacherId]);
        out("Seeded active homework assignment for Year 1 - Cedar.", $isCli);
    }

    // 9. Seed Fee Structures & Term Fee Notices
    $fsCheck = $pdo->query("SELECT id FROM fee_structures WHERE fee_title LIKE '%Tuition%' LIMIT 1")->fetch();
    if (!$fsCheck) {
        $pdo->exec("INSERT INTO fee_structures (academic_year_id, term_id, department_id, class_id, fee_title, amount, description, created_at) VALUES ({$yearId}, {$termId}, 2, NULL, 'Primary Key Stage 1 Tuition Fee', 1800000.00, 'Core academic curriculum, learning materials, and laboratory resources', NOW())");
        $pdo->exec("INSERT INTO fee_structures (academic_year_id, term_id, department_id, class_id, fee_title, amount, description, created_at) VALUES ({$yearId}, {$termId}, NULL, NULL, 'Meals & Daily Nutrition Scheme', 450000.00, 'Morning break snack and hot balanced three-course lunch', NOW())");
        $pdo->exec("INSERT INTO fee_structures (academic_year_id, term_id, department_id, class_id, fee_title, amount, description, created_at) VALUES ({$yearId}, {$termId}, NULL, NULL, 'Development & Campus ICT Levy', 200000.00, 'Interactive smartboards and technology maintenance', NOW())");
        out("Seeded 3 official fee tariff structures.", $isCli);
    }

    // 10. Seed Term 1 Fee Notice and Student Invoices
    $fnCheck = $pdo->query("SELECT id FROM fee_notices WHERE notice_number = 'EIS-FN-2026-0001'")->fetch();
    if (!$fnCheck) {
        $stmt = $pdo->prepare("
            INSERT INTO fee_notices (
                notice_number, academic_year_id, term_id, target_type, target_id,
                title, description, amount, due_date, payment_instructions, created_by, is_active, created_at
            ) VALUES (
                'EIS-FN-2026-0001', ?, ?, 'All Parents', NULL,
                'Term 1 2025/2026 Tuition & School Services Fee Notice',
                'Tuition (GHA 1,800,000) + Meals Scheme (GHA 450,000) + ICT Levy (GHA 200,000)',
                2450000.00, DATE_ADD(NOW(), INTERVAL 25 DAY),
                'Bank: Standard Chartered Bank Uganda\nAccount: Elmwood International School\nAccount No: 0100 2345 6789 00\nBranch: Speke Road, Kampala\nSwift: SCBLUGKX\nRef: Quote Student ID & Full Name on all deposits/transfers.',
                1, 1, NOW()
            )
        ");
        $stmt->execute([$yearId, $termId]);
        $fnId = (int)$pdo->lastInsertId();

        // Create student fee records for Liam Davis and Sophia Davis
        $pdo->exec("INSERT INTO student_fee_records (student_id, fee_notice_id, total_due, paid_amount, balance, status, created_at, updated_at) VALUES ({$student1Id}, {$fnId}, 2450000.00, 1500000.00, 950000.00, 'Partially Paid', NOW(), NOW())");
        $sfrLiamId = (int)$pdo->lastInsertId();

        $pdo->exec("INSERT INTO student_fee_records (student_id, fee_notice_id, total_due, paid_amount, balance, status, created_at, updated_at) VALUES ({$student2Id}, {$fnId}, 2450000.00, 0.00, 2450000.00, 'Unpaid', NOW(), NOW())");

        // Record sample verified payment for Liam Davis
        $stmt = $pdo->prepare("
            INSERT INTO fee_payments (
                student_fee_record_id, student_id, amount_paid, payment_date,
                payment_method_note, reference_number, notes, recorded_by, receipt_number, created_at
            ) VALUES (
                ?, ?, 1500000.00, DATE_SUB(NOW(), INTERVAL 5 DAY),
                'Bank Deposit Slip', 'SCB-DEP-982341',
                'First installment deposited by father Marcus Davis at Speke Road branch',
                1, 'EIS-REC-2026-0001', NOW()
            )
        ");
        $stmt->execute([$sfrLiamId, $student1Id]);

        out("Seeded Term 1 Fee Notice (EIS-FN-2026-0001), student invoices, and verified receipt (EIS-REC-2026-0001).", $isCli);
    }

    out("All academic and financial demonstration data seeded successfully!", $isCli);
    out("Ready for testing with:", $isCli);
    out("- Teacher login: teacher / Teacher@2026", $isCli);
    out("- Parent login:  parent / Parent@2026", $isCli);
    out("- Admin login:   admin / ElmwoodAdmin@2026", $isCli);

    if (!$isCli) {
        echo '<div style="margin-top:20px; font-family:sans-serif;">';
        echo '<a href="../public/login" style="background:#5d7936; color:#fff; padding:10px 18px; text-decoration:none; border-radius:6px; margin-right:10px;">Proceed to Login</a>';
        echo '<a href="../public/parent/dashboard" style="background:#a3d9f9; color:#1e293b; padding:10px 18px; text-decoration:none; border-radius:6px;">Go to Parent Portal</a>';
        echo '</div>';
    }

} catch (Throwable $e) {
    if ($isCli) {
        echo "[ERROR] Seeding failed: " . $e->getMessage() . PHP_EOL;
    } else {
        echo '<div style="font-family:sans-serif; margin:10px; padding:12px; background:#fef2f2; border:1px solid #fecaca; color:#991b1b; border-radius:6px;">[ERROR] ' . htmlspecialchars($e->getMessage()) . '</div>';
    }
}
