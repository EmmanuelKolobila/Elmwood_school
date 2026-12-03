<?php
/**
 * Application Web Routes
 * Elmwood International School
 */

declare(strict_types=1);

use App\Controllers\AuthController;
use App\Controllers\HomeController;
use App\Controllers\Admin\DashboardController as AdminDashboard;
use App\Controllers\Admin\StructureController;
use App\Controllers\Admin\AcademicCalendarController;
use App\Controllers\Admin\StudentController;
use App\Controllers\Admin\ParentController;
use App\Controllers\Admin\TeacherController;
use App\Controllers\Admin\StaffController;
use App\Controllers\Admin\AttendanceController as AdminAttendance;
use App\Controllers\Admin\ReportCardController as AdminReportCard;
use App\Controllers\Admin\FeeController as AdminFee;
use App\Controllers\Admin\PickupController as AdminPickup;
use App\Controllers\Admin\MovementController as AdminMovement;
use App\Controllers\Admin\CommunicationController as AdminCommunication;
use App\Controllers\Admin\CmsController as AdminCms;
use App\Controllers\Teacher\DashboardController as TeacherDashboard;
use App\Controllers\Teacher\AttendanceController as TeacherAttendance;
use App\Controllers\Teacher\AssessmentController as TeacherAssessment;
use App\Controllers\Teacher\ReportCardController as TeacherReportCard;
use App\Controllers\Teacher\LearningController as TeacherLearning;
use App\Controllers\Teacher\CommunicationController as TeacherCommunication;
use App\Controllers\Teacher\StudentRecordsController as TeacherStudents;
use App\Controllers\Teacher\MovementController as TeacherMovement;
use App\Controllers\Parent\DashboardController as ParentDashboard;
use App\Controllers\Parent\AcademicController as ParentAcademic;
use App\Controllers\Parent\FeeController as ParentFee;
use App\Controllers\Parent\PickupController as ParentPickup;
use App\Controllers\Parent\CommunicationController as ParentCommunication;
use App\Controllers\Security\ScannerController as SecurityScanner;
use App\Helpers\Auth;
use App\Helpers\Router;
use App\Helpers\View;
use App\Middleware\AuthMiddleware;
use App\Middleware\RoleMiddleware;

// ----------------------------------------------------
// Public School Website Routes
// ----------------------------------------------------
Router::get('/', [HomeController::class, 'index']);
Router::get('/about', [HomeController::class, 'about']);
Router::get('/academics', [HomeController::class, 'academics']);
Router::get('/admissions', [HomeController::class, 'admissions']);
Router::get('/gallery', [HomeController::class, 'gallery']);
Router::get('/news', [HomeController::class, 'news']);
Router::get('/events', [HomeController::class, 'events']);
Router::get('/contact', [HomeController::class, 'contact']);
Router::post('/contact/submit', [HomeController::class, 'submitContact']);

// ----------------------------------------------------
// Authentication Routes
// ----------------------------------------------------
Router::get('/login', [AuthController::class, 'showLogin']);
Router::post('/login', [AuthController::class, 'login']);
Router::get('/logout', [AuthController::class, 'logout']);
Router::post('/logout', [AuthController::class, 'logout']);

Router::get('/forgot-password', [AuthController::class, 'showForgotPassword']);
Router::post('/forgot-password', [AuthController::class, 'forgotPassword']);
Router::get('/reset-password', [AuthController::class, 'showResetPassword']);
Router::post('/reset-password', [AuthController::class, 'resetPassword']);

// Session Keepalive & CSRF Token Refresh Endpoint
Router::get('/session/keepalive', function (): void {
    header('Content-Type: application/json');
    echo json_encode([
        'status'     => 'ok',
        'csrf_token' => \App\Helpers\Session::getCsrfToken()
    ]);
    exit;
});

// ----------------------------------------------------
// Super Administrator & Head Teacher Routes (Phase 1 & 2)
// ----------------------------------------------------
$adminMW = [AuthMiddleware::class, new RoleMiddleware(['super_admin', 'head_teacher'])];

// Admin Dashboard
Router::get('/admin/dashboard', [AdminDashboard::class, 'index'], $adminMW);

// School Structure (Departments & Classes)
Router::get('/admin/structure', [StructureController::class, 'index'], $adminMW);
Router::post('/admin/structure/classes/store', [StructureController::class, 'storeClass'], $adminMW);
Router::post('/admin/structure/classes/update/{id}', [StructureController::class, 'updateClass'], $adminMW);

// Academic Calendar & Terms
Router::get('/admin/calendar', [AcademicCalendarController::class, 'index'], $adminMW);
Router::post('/admin/calendar/years/store', [AcademicCalendarController::class, 'storeYear'], $adminMW);
Router::get('/admin/calendar/years/set-current/{id}', [AcademicCalendarController::class, 'setCurrentYear'], $adminMW);
Router::post('/admin/calendar/terms/store', [AcademicCalendarController::class, 'storeTerm'], $adminMW);
Router::get('/admin/calendar/terms/set-current/{id}', [AcademicCalendarController::class, 'setCurrentTerm'], $adminMW);

// Student Management
Router::get('/admin/students', [StudentController::class, 'index'], $adminMW);
Router::get('/admin/students/create', [StudentController::class, 'create'], $adminMW);
Router::post('/admin/students/store', [StudentController::class, 'store'], $adminMW);
Router::get('/admin/students/view/{id}', [StudentController::class, 'view'], $adminMW);
Router::get('/admin/students/edit/{id}', [StudentController::class, 'edit'], $adminMW);
Router::post('/admin/students/update/{id}', [StudentController::class, 'update'], $adminMW);
Router::get('/admin/students/promote', [StudentController::class, 'showPromote'], $adminMW);
Router::post('/admin/students/promote', [StudentController::class, 'promote'], $adminMW);
Router::post('/admin/students/status/{id}', [StudentController::class, 'updateStatus'], $adminMW);

// Parent & Guardian Management
Router::get('/admin/parents', [ParentController::class, 'index'], $adminMW);
Router::get('/admin/parents/create', [ParentController::class, 'create'], $adminMW);
Router::post('/admin/parents/store', [ParentController::class, 'store'], $adminMW);
Router::get('/admin/parents/view/{id}', [ParentController::class, 'view'], $adminMW);
Router::get('/admin/parents/edit/{id}', [ParentController::class, 'edit'], $adminMW);
Router::post('/admin/parents/update/{id}', [ParentController::class, 'update'], $adminMW);
Router::post('/admin/parents/link', [ParentController::class, 'linkChild'], $adminMW);
Router::post('/admin/parents/unlink', [ParentController::class, 'unlinkChild'], $adminMW);

// Teacher & Staff Management
Router::get('/admin/teachers', [TeacherController::class, 'index'], $adminMW);
Router::get('/admin/teachers/create', [TeacherController::class, 'create'], $adminMW);
Router::post('/admin/teachers/store', [TeacherController::class, 'store'], $adminMW);
Router::get('/admin/teachers/view/{id}', [TeacherController::class, 'view'], $adminMW);
Router::get('/admin/teachers/edit/{id}', [TeacherController::class, 'edit'], $adminMW);
Router::post('/admin/teachers/update/{id}', [TeacherController::class, 'update'], $adminMW);
Router::post('/admin/teachers/assignment/store', [TeacherController::class, 'assignSubject'], $adminMW);
Router::post('/admin/teachers/assignment/remove', [TeacherController::class, 'removeAssignment'], $adminMW);

// Operational Staff Management (Reception, Security, Support)
Router::get('/admin/staff', [StaffController::class, 'index'], $adminMW);
Router::get('/admin/staff/create', [StaffController::class, 'create'], $adminMW);
Router::post('/admin/staff/store', [StaffController::class, 'store'], $adminMW);

// School-wide Attendance & Monitoring (Phase 3)
Router::get('/admin/attendance', [AdminAttendance::class, 'index'], $adminMW);
Router::get('/admin/attendance/class-sheet', [AdminAttendance::class, 'classSheet'], $adminMW);

// Term Report Cards Review & Publishing (Phase 3)
Router::get('/admin/report-cards', [AdminReportCard::class, 'index'], $adminMW);
Router::get('/admin/report-cards/approve/{id}', [AdminReportCard::class, 'approve'], $adminMW);
Router::post('/admin/report-cards/batch-approve', [AdminReportCard::class, 'batchApprove'], $adminMW);
Router::get('/admin/report-cards/publish/{id}', [AdminReportCard::class, 'publish'], $adminMW);
Router::post('/admin/report-cards/batch-publish', [AdminReportCard::class, 'batchPublish'], $adminMW);
Router::get('/admin/report-cards/unpublish/{id}', [AdminReportCard::class, 'unpublish'], $adminMW);

// Fee Management & Accounts (Phase 4)
Router::get('/admin/fees', [AdminFee::class, 'index'], $adminMW);
Router::get('/admin/fees/structures', [AdminFee::class, 'structures'], $adminMW);
Router::post('/admin/fees/structures/store', [AdminFee::class, 'storeStructure'], $adminMW);
Router::get('/admin/fees/structures/delete/{id}', [AdminFee::class, 'deleteStructure'], $adminMW);
Router::get('/admin/fees/notices', [AdminFee::class, 'notices'], $adminMW);
Router::post('/admin/fees/notices/store', [AdminFee::class, 'storeNotice'], $adminMW);
Router::get('/admin/fees/record-payment', [AdminFee::class, 'recordPayment'], $adminMW);
Router::post('/admin/fees/save-payment', [AdminFee::class, 'savePayment'], $adminMW);
Router::get('/admin/fees/receipt/{id}', [AdminFee::class, 'receipt'], $adminMW);
Router::get('/admin/fees/ledger/{id}', [AdminFee::class, 'studentLedger'], $adminMW);

// Student Movement Records & Drop-offs
Router::get('/admin/movement-records', [AdminMovement::class, 'index'], $adminMW);
Router::post('/admin/drop-off/sign-in', [AdminMovement::class, 'signIn'], $adminMW);
Router::post('/admin/drop-off/correct', [AdminMovement::class, 'correct'], $adminMW);
Router::get('/admin/movement-records/export-dropoffs', [AdminMovement::class, 'exportDropOffs'], $adminMW);
Router::get('/admin/movement-records/export-pickups', [AdminMovement::class, 'exportPickups'], $adminMW);

// Student Pickups & Gate Safety (Phase 5 & 6)
Router::get('/admin/pickup', [AdminPickup::class, 'index'], $adminMW);
Router::get('/admin/pickup/live-feed', [AdminPickup::class, 'liveFeed'], $adminMW);
Router::post('/admin/pickup/prepare', [AdminPickup::class, 'prepareStudent'], $adminMW);
Router::post('/admin/pickup/confirm-handover', [AdminPickup::class, 'confirmHandover'], $adminMW);
Router::get('/admin/pickup/audit', [AdminPickup::class, 'audit'], $adminMW);
Router::get('/admin/pickup/settings', [AdminPickup::class, 'settings'], $adminMW);
Router::post('/admin/pickup/settings/update', [AdminPickup::class, 'updateSettings'], $adminMW);

// Communication & Bulk Messaging (Phase 7)
Router::get('/admin/communication/messages', [AdminCommunication::class, 'messages'], $adminMW);
Router::post('/admin/communication/messages/send', [AdminCommunication::class, 'sendMessage'], $adminMW);
Router::get('/admin/communication/messages/view/{id}', [AdminCommunication::class, 'viewMessage'], $adminMW);
Router::get('/admin/communication/announcements', [AdminCommunication::class, 'announcements'], $adminMW);
Router::post('/admin/communication/announcements/store', [AdminCommunication::class, 'storeAnnouncement'], $adminMW);
Router::post('/admin/communication/announcements/update/{id}', [AdminCommunication::class, 'updateAnnouncement'], $adminMW);
Router::get('/admin/communication/announcements/delete/{id}', [AdminCommunication::class, 'deleteAnnouncement'], $adminMW);
Router::get('/admin/communication/inquiries', [AdminCommunication::class, 'inquiries'], $adminMW);

// Public Website Content Management - CMS (Phase 7)
Router::get('/admin/cms/pages', [AdminCms::class, 'pages'], $adminMW);
Router::post('/admin/cms/pages/update/{id}', [AdminCms::class, 'updatePage'], $adminMW);
Router::get('/admin/cms/events', [AdminCms::class, 'events'], $adminMW);
Router::post('/admin/cms/events/store', [AdminCms::class, 'storeEvent'], $adminMW);
Router::post('/admin/cms/events/update/{id}', [AdminCms::class, 'updateEvent'], $adminMW);
Router::get('/admin/cms/events/delete/{id}', [AdminCms::class, 'deleteEvent'], $adminMW);
Router::get('/admin/cms/activities', [AdminCms::class, 'activities'], $adminMW);
Router::post('/admin/cms/activities/store', [AdminCms::class, 'storeActivity'], $adminMW);
Router::get('/admin/cms/activities/delete/{id}', [AdminCms::class, 'deleteActivity'], $adminMW);

// ----------------------------------------------------
// Teacher Portal Routes (Phase 3 + Role Updates)
// ----------------------------------------------------
$teacherMW = [AuthMiddleware::class, new RoleMiddleware([
    'principal',
    'primary_coordinator',
    'eyfs_head',
    'lead_teacher',
    'teaching_assistant',
    'class_teacher',
    'subject_teacher',
    'head_teacher',
])];

Router::get('/teacher/dashboard', [TeacherDashboard::class, 'index'], $teacherMW);
Router::get('/teacher/pickup/live-feed', [TeacherDashboard::class, 'liveFeed'], $teacherMW);
Router::post('/teacher/drop-off/sign-in', [TeacherDashboard::class, 'signInDropOff'], $teacherMW);
Router::get('/teacher/movements', [TeacherMovement::class, 'index'], $teacherMW);
Router::post('/teacher/movements/prepare', [TeacherMovement::class, 'prepareStudent'], $teacherMW);

Router::get('/teacher/students', [TeacherStudents::class, 'index'], $teacherMW);
Router::get('/teacher/students/view/{id}', [TeacherStudents::class, 'view'], $teacherMW);

Router::get('/teacher/attendance', [TeacherAttendance::class, 'index'], $teacherMW);
Router::get('/teacher/attendance/take', [TeacherAttendance::class, 'take'], $teacherMW);
Router::post('/teacher/attendance/store', [TeacherAttendance::class, 'store'], $teacherMW);

Router::get('/teacher/assessments', [TeacherAssessment::class, 'index'], $teacherMW);
Router::post('/teacher/assessments/store', [TeacherAssessment::class, 'store'], $teacherMW);
Router::get('/teacher/assessments/marks/{id}', [TeacherAssessment::class, 'marks'], $teacherMW);
Router::post('/teacher/assessments/marks/{id}', [TeacherAssessment::class, 'saveMarks'], $teacherMW);

Router::get('/teacher/report-cards', [TeacherReportCard::class, 'index'], $teacherMW);
Router::post('/teacher/report-cards/generate', [TeacherReportCard::class, 'generate'], $teacherMW);
Router::post('/teacher/report-cards/batch-generate', [TeacherReportCard::class, 'batchGenerate'], $teacherMW);
Router::get('/teacher/report-cards/edit/{id}', [TeacherReportCard::class, 'edit'], $teacherMW);
Router::post('/teacher/report-cards/comments/{id}', [TeacherReportCard::class, 'saveComments'], $teacherMW);
Router::get('/teacher/report-cards/view/{id}', [TeacherReportCard::class, 'view'], $teacherMW);
Router::get('/teacher/report-cards/approve/{id}', [TeacherReportCard::class, 'approve'], $teacherMW);
Router::get('/teacher/report-cards/publish/{id}', [TeacherReportCard::class, 'publish'], $teacherMW);

Router::get('/teacher/learning', [TeacherLearning::class, 'index'], $teacherMW);
Router::post('/teacher/learning/assignment/store', [TeacherLearning::class, 'storeAssignment'], $teacherMW);
Router::post('/teacher/learning/material/store', [TeacherLearning::class, 'storeMaterial'], $teacherMW);
Router::get('/teacher/announcements', [TeacherCommunication::class, 'announcements'], $teacherMW);
Router::get('/teacher/announcements/read/{id}', [TeacherCommunication::class, 'markRead'], $teacherMW);

// ----------------------------------------------------
// Parent Portal Routes (Phase 3)
// ----------------------------------------------------
$parentMW = [AuthMiddleware::class, new RoleMiddleware(['parent'])];

Router::get('/parent/dashboard', [ParentDashboard::class, 'index'], $parentMW);
Router::post('/parent/drop-off/sign-in', [ParentPickup::class, 'signInDropOff'], $parentMW);
Router::get('/parent/movement-history', [ParentPickup::class, 'movementHistory'], $parentMW);
Router::get('/parent/academics/attendance', [ParentAcademic::class, 'attendance'], $parentMW);
Router::get('/parent/academics/results', [ParentAcademic::class, 'results'], $parentMW);
Router::get('/parent/academics/report-card', [ParentAcademic::class, 'reportCard'], $parentMW);
Router::get('/parent/academics/learning', [ParentAcademic::class, 'learning'], $parentMW);
Router::get('/parent/fees', [ParentFee::class, 'index'], $parentMW);
Router::get('/parent/fees/receipt/{id}', [ParentFee::class, 'receipt'], $parentMW);

// Student Pickup & QR Passes (Phase 5 & 6)
Router::get('/parent/pickup', [ParentPickup::class, 'index'], $parentMW);
Router::get('/parent/pickup/persons', [ParentPickup::class, 'persons'], $parentMW);
Router::post('/parent/pickup/persons/store', [ParentPickup::class, 'storePerson'], $parentMW);
Router::get('/parent/pickup/persons/toggle/{id}', [ParentPickup::class, 'togglePerson'], $parentMW);
Router::get('/parent/pickup/persons/delete/{id}', [ParentPickup::class, 'deletePerson'], $parentMW);
Router::post('/parent/pickup/request', [ParentPickup::class, 'createRequest'], $parentMW);
Router::post('/parent/pickup/confirm-coming', [ParentPickup::class, 'confirmParentComing'], $parentMW);
Router::post('/parent/pickup/parent-arrived', [ParentPickup::class, 'parentArrived'], $parentMW);
Router::post('/parent/pickup/delegate', [ParentPickup::class, 'delegatePickup'], $parentMW);
Router::post('/parent/pickup/on-my-way', [ParentPickup::class, 'onMyWay'], $parentMW);
Router::get('/parent/pickup/pass/{id}', [ParentPickup::class, 'showPass'], $parentMW);
Router::get('/parent/pickup/cancel/{id}', [ParentPickup::class, 'cancelRequest'], $parentMW);
Router::post('/parent/pickup/location/update', [ParentPickup::class, 'updateLocation'], $parentMW);
Router::post('/parent/pickup/location/stop', [ParentPickup::class, 'stopLocation'], $parentMW);
Router::get('/parent/announcements', [ParentCommunication::class, 'announcements'], $parentMW);
Router::get('/parent/announcements/read/{id}', [ParentCommunication::class, 'markRead'], $parentMW);

// ----------------------------------------------------
// Gate Security & Reception QR Scanner (Phase 5 & 6)
// ----------------------------------------------------
$gateMW = [AuthMiddleware::class, new RoleMiddleware(['security', 'receptionist', 'super_admin'])];

Router::get('/security/dashboard', [SecurityScanner::class, 'index'], $gateMW);
Router::get('/security/scanner', [SecurityScanner::class, 'index'], $gateMW);
Router::post('/security/scanner/verify', [SecurityScanner::class, 'verify'], $gateMW);
Router::post('/security/scanner/confirm', [SecurityScanner::class, 'confirmHandover'], $gateMW);
Router::post('/security/scanner/prepare', [SecurityScanner::class, 'prepareStudent'], $gateMW);
Router::get('/security/scanner/feed', [SecurityScanner::class, 'liveFeed'], $gateMW);
Router::get('/security/audit', [SecurityScanner::class, 'audit'], $gateMW);
Router::get('/reception/dashboard', [SecurityScanner::class, 'index'], $gateMW);
