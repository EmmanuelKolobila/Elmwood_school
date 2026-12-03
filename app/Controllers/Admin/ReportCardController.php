<?php
/**
 * Admin Report Card Controller
 * Review, Approval, and Publishing of Term Report Cards
 * Elmwood International School
 */

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Helpers\Auth;
use App\Helpers\Database;
use App\Helpers\Router;
use App\Helpers\Session;
use App\Helpers\View;
use App\Models\ReportCard;
use App\Models\SchoolClass;
use App\Models\Department;
use App\Models\AcademicYear;

class ReportCardController
{
    /**
     * Report Card Management Overview
     */
    public function index(): void
    {
        $currentYear = AcademicYear::getCurrentYear();
        $currentTerm = AcademicYear::getCurrentTerm();
        $yearId = $currentYear ? (int)$currentYear['id'] : 1;
        $termId = $currentTerm ? (int)$currentTerm['id'] : 1;

        $classes = SchoolClass::all();
        $selectedClassId = isset($_GET['class_id']) ? (int)$_GET['class_id'] : (int)($classes[0]['id'] ?? 0);

        $students = [];
        $selectedClass = null;
        if ($selectedClassId > 0) {
            $selectedClass = SchoolClass::find($selectedClassId);
            $students = ReportCard::forClass($selectedClassId, $yearId, $termId);
        }

        // Summary counts for selected class
        $totalStudents = count($students);
        $generatedCount = 0;
        $approvedCount = 0;
        $publishedCount = 0;

        foreach ($students as $st) {
            if (!empty($st['report_card_id'])) {
                $generatedCount++;
                if (!empty($st['is_approved'])) $approvedCount++;
                if (!empty($st['is_published'])) $publishedCount++;
            }
        }

        View::render('admin.report_cards.index', [
            'title'           => 'Report Card Review & Approval | Elmwood Admin',
            'classes'         => $classes,
            'selectedClassId' => $selectedClassId,
            'selectedClass'   => $selectedClass,
            'currentYear'     => $currentYear,
            'currentTerm'     => $currentTerm,
            'students'        => $students,
            'totalStudents'   => $totalStudents,
            'generatedCount'  => $generatedCount,
            'approvedCount'   => $approvedCount,
            'publishedCount'  => $publishedCount,
        ], 'admin');
    }

    /**
     * Approve single report card
     */
    public function approve(string $id): void
    {
        $reportCardId = (int)$id;
        $user = Auth::user();

        ReportCard::approve($reportCardId, (int)$user['id']);
        Session::setFlash('success', 'Report card approved successfully.');

        $referer = $_SERVER['HTTP_REFERER'] ?? View::url('/admin/report-cards');
        Router::redirect($referer);
    }

    /**
     * Batch approve all generated cards for a class
     */
    public function batchApprove(): void
    {
        $classId = (int)($_POST['class_id'] ?? 0);
        $yearId = (int)($_POST['year_id'] ?? 0);
        $termId = (int)($_POST['term_id'] ?? 0);
        $user = Auth::user();

        if ($classId <= 0) {
            Session::setFlash('danger', 'Invalid class selected.');
            Router::redirect(View::url('/admin/report-cards'));
            return;
        }

        $cards = Database::fetchAll("
            SELECT id FROM report_cards 
            WHERE class_id = ? AND academic_year_id = ? AND term_id = ? AND is_approved = 0
        ", [$classId, $yearId, $termId]);

        foreach ($cards as $c) {
            ReportCard::approve((int)$c['id'], (int)$user['id']);
        }

        Session::setFlash('success', count($cards) . ' report cards approved successfully.');
        Router::redirect(View::url('/admin/report-cards?class_id=' . $classId));
    }

    /**
     * Publish single report card
     */
    public function publish(string $id): void
    {
        $reportCardId = (int)$id;
        ReportCard::publish($reportCardId);
        Session::setFlash('success', 'Report card published and is now visible on the Parent Portal.');

        $referer = $_SERVER['HTTP_REFERER'] ?? View::url('/admin/report-cards');
        Router::redirect($referer);
    }

    /**
     * Batch publish approved report cards for a class
     */
    public function batchPublish(): void
    {
        $classId = (int)($_POST['class_id'] ?? 0);
        $yearId = (int)($_POST['year_id'] ?? 0);
        $termId = (int)($_POST['term_id'] ?? 0);

        if ($classId <= 0) {
            Session::setFlash('danger', 'Invalid class selected.');
            Router::redirect(View::url('/admin/report-cards'));
            return;
        }

        $cards = Database::fetchAll("
            SELECT id FROM report_cards 
            WHERE class_id = ? AND academic_year_id = ? AND term_id = ? AND is_approved = 1 AND is_published = 0
        ", [$classId, $yearId, $termId]);

        foreach ($cards as $c) {
            ReportCard::publish((int)$c['id']);
        }

        Session::setFlash('success', count($cards) . ' report cards published to the Parent Portal.');
        Router::redirect(View::url('/admin/report-cards?class_id=' . $classId));
    }

    /**
     * Unpublish report card
     */
    public function unpublish(string $id): void
    {
        $reportCardId = (int)$id;
        ReportCard::unpublish($reportCardId);
        Session::setFlash('info', 'Report card unpublished.');

        $referer = $_SERVER['HTTP_REFERER'] ?? View::url('/admin/report-cards');
        Router::redirect($referer);
    }
}
