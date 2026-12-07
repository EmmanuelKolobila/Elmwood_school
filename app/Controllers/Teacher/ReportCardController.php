<?php
/**
 * Teacher Report Card Controller
 * Elmwood International School
 */

declare(strict_types=1);

namespace App\Controllers\Teacher;

use App\Helpers\Auth;
use App\Helpers\Database;
use App\Helpers\Router;
use App\Helpers\Session;
use App\Helpers\View;
use App\Models\Teacher;
use App\Models\ReportCard;
use App\Models\AcademicYear;
use App\Models\SchoolClass;
use App\Models\GradingScale;

class ReportCardController
{
    private function authorizeReportCards(): array
    {
        $user = Auth::user();
        $teacher = Teacher::findByUserId((int)$user['id']);
        if (!$teacher) {
            Session::setFlash('danger', 'Teacher profile not found.');
            Router::redirect(View::url('/teacher/dashboard'));
            exit;
        }
        $roleKey = Teacher::normalizeRole($teacher['primary_role'] ?? Auth::primaryRole());
        if (!Teacher::canAccessFeature($roleKey, 'report_cards')) {
            Session::setFlash('danger', 'Your role does not have access to term report cards.');
            Router::redirect(View::url('/teacher/dashboard'));
            exit;
        }
        return [$user, $teacher, $roleKey];
    }

    /**
     * Report Card Roster for Scoped Classes
     */
    public function index(): void
    {
        [$user, $teacher, $roleKey] = $this->authorizeReportCards();

        $assignedClasses = array_map(fn($c) => [
            'id'       => (int)$c['id'],
            'name'     => $c['name'],
            'nickname' => $c['nickname'],
        ], Teacher::getScopedClasses($teacher, $roleKey));

        $currentYear = AcademicYear::getCurrentYear();
        $currentTerm = AcademicYear::getCurrentTerm();
        $yearId = $currentYear ? (int)$currentYear['id'] : 1;
        $termId = $currentTerm ? (int)$currentTerm['id'] : 1;

        $selectedClassId = isset($_GET['class_id']) ? (int)$_GET['class_id'] : (int)($assignedClasses[0]['id'] ?? 0);

        $students = [];
        $selectedClass = null;
        if ($selectedClassId > 0) {
            $selectedClass = SchoolClass::find($selectedClassId);
            $students = ReportCard::forClass($selectedClassId, $yearId, $termId);
        }

        View::render('teacher.report_cards.index', [
            'title'           => 'Term Report Cards | Elmwood School',
            'user'            => $user,
            'teacher'         => $teacher,
            'roleKey'         => $roleKey,
            'canApprove'      => Teacher::canAccessFeature($roleKey, 'approve_reports'),
            'canPublish'      => Teacher::canAccessFeature($roleKey, 'publish_reports'),
            'assignedClasses' => $assignedClasses,
            'selectedClassId' => $selectedClassId,
            'selectedClass'   => $selectedClass,
            'currentYear'     => $currentYear,
            'currentTerm'     => $currentTerm,
            'students'        => $students,
        ], 'teacher');
    }

    /**
     * Generate or recalculate report card for student
     */
    public function generate(): void
    {
        $studentId = (int)($_POST['student_id'] ?? 0);
        $classId = (int)($_POST['class_id'] ?? 0);
        $yearId = (int)($_POST['year_id'] ?? 0);
        $termId = (int)($_POST['term_id'] ?? 0);

        if ($studentId <= 0 || $classId <= 0 || $yearId <= 0 || $termId <= 0) {
            Session::setFlash('danger', 'Missing parameters to generate report card.');
            Router::redirect(View::url('/teacher/report-cards'));
            return;
        }

        try {
            $reportCardId = ReportCard::generateOrGet($studentId, $classId, $yearId, $termId);
            Session::setFlash('success', 'Report card calculated and updated successfully.');
            Router::redirect(View::url("/teacher/report-cards/edit/{$reportCardId}"));
        } catch (\Throwable $e) {
            Session::setFlash('danger', 'Error generating report card: ' . $e->getMessage());
            Router::redirect(View::url("/teacher/report-cards?class_id={$classId}"));
        }
    }

    /**
     * Batch generate report cards for entire class
     */
    public function batchGenerate(): void
    {
        $classId = (int)($_POST['class_id'] ?? 0);
        $yearId = (int)($_POST['year_id'] ?? 0);
        $termId = (int)($_POST['term_id'] ?? 0);

        if ($classId <= 0 || $yearId <= 0 || $termId <= 0) {
            Session::setFlash('danger', 'Missing parameters for batch generation.');
            Router::redirect(View::url('/teacher/report-cards'));
            return;
        }

        $students = Database::fetchAll("SELECT id FROM students WHERE current_class_id = ? AND status = 'Active'", [$classId]);
        $count = 0;
        foreach ($students as $st) {
            ReportCard::generateOrGet((int)$st['id'], $classId, $yearId, $termId);
            $count++;
        }

        Session::setFlash('success', "Successfully generated/updated {$count} student report cards for this class.");
        Router::redirect(View::url("/teacher/report-cards?class_id={$classId}"));
    }

    /**
     * Edit comments and review subject scores on report card
     */
    public function edit(string $id): void
    {
        $reportCardId = (int)$id;
        $reportCard = ReportCard::find($reportCardId);

        if (!$reportCard) {
            Session::setFlash('danger', 'Report card record not found.');
            Router::redirect(View::url('/teacher/report-cards'));
            return;
        }

        $user = Auth::user();
        $gradingScales = GradingScale::all();

        View::render('teacher.report_cards.edit', [
            'title'         => 'Edit Report Card Comments | Elmwood School',
            'user'          => $user,
            'reportCard'    => $reportCard,
            'gradingScales' => $gradingScales,
        ], 'teacher');
    }

    /**
     * Save report card comments
     */
    public function saveComments(string $id): void
    {
        $reportCardId = (int)$id;
        $teacherComments = !empty($_POST['teacher_comments']) ? trim($_POST['teacher_comments']) : null;
        $headTeacherComments = !empty($_POST['head_teacher_comments']) ? trim($_POST['head_teacher_comments']) : null;

        ReportCard::saveComments($reportCardId, $teacherComments, $headTeacherComments);

        Session::setFlash('success', 'Teacher comments saved successfully!');
        Router::redirect(View::url("/teacher/report-cards/edit/{$reportCardId}"));
    }

    /**
     * Official printable report card view
     */
    public function view(string $id): void
    {
        $reportCardId = (int)$id;
        $reportCard = ReportCard::find($reportCardId);

        if (!$reportCard) {
            Session::setFlash('danger', 'Report card record not found.');
            Router::redirect(View::url('/teacher/report-cards'));
            return;
        }

        $gradingScales = GradingScale::all();

        View::render('teacher.report_cards.view', [
            'title'         => 'Report Card: ' . $reportCard['first_name'] . ' ' . $reportCard['last_name'] . ' | Elmwood International School',
            'reportCard'    => $reportCard,
            'gradingScales' => $gradingScales,
        ], 'teacher');
    }

    /**
     * Approve a report card (Principal, Primary Coordinator, Head of EYFS)
     */
    public function approve(string $id): void
    {
        [$user, $teacher, $roleKey] = $this->authorizeReportCards();
        if (!Teacher::canAccessFeature($roleKey, 'approve_reports')) {
            Session::setFlash('danger', 'Only Principal or Department Coordinators can approve report cards.');
            Router::redirect(View::url('/teacher/report-cards'));
            return;
        }

        $rcId = (int)$id;
        $rc = ReportCard::find($rcId);
        if (!$rc) {
            Session::setFlash('danger', 'Report card not found.');
            Router::redirect(View::url('/teacher/report-cards'));
            return;
        }

        ReportCard::approve($rcId, (int)$user['id']);
        Session::setFlash('success', 'Report card approved.');
        Router::redirect(View::url('/teacher/report-cards?class_id=' . (int)$rc['class_id']));
    }

    /**
     * Publish an approved report card to Parent Portal (Principal)
     */
    public function publish(string $id): void
    {
        [$user, $teacher, $roleKey] = $this->authorizeReportCards();
        if (!Teacher::canAccessFeature($roleKey, 'publish_reports')) {
            Session::setFlash('danger', 'Only the Principal can publish report cards to the Parent Portal.');
            Router::redirect(View::url('/teacher/report-cards'));
            return;
        }

        $rcId = (int)$id;
        $rc = ReportCard::find($rcId);
        if (!$rc) {
            Session::setFlash('danger', 'Report card not found.');
            Router::redirect(View::url('/teacher/report-cards'));
            return;
        }

        ReportCard::publish($rcId, (int)$user['id']);
        Session::setFlash('success', 'Report card published to the Parent Portal.');
        Router::redirect(View::url('/teacher/report-cards?class_id=' . (int)$rc['class_id']));
    }

    /**
     * Download A4 PDF for a report card
     */
    public function downloadPdf(string $id): void
    {
        $this->authorizeReportCards();
        $rc = ReportCard::find((int)$id);
        if (!$rc) {
            Session::setFlash('danger', 'Report card not found.');
            Router::redirect(View::url('/teacher/report-cards'));
            return;
        }
        $fname = 'Elmwood_Report_' . preg_replace('/[^A-Za-z0-9_-]/', '_', $rc['student_code'] . '_' . $rc['term_name']) . '.pdf';
        \App\Helpers\AcademicPdfGenerator::streamReportCardsPdf([$rc], $fname);
    }
}
