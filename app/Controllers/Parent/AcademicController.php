<?php
/**
 * Parent Academic Controller
 * Handles Attendance, Results, Report Cards, and Learning Resources
 * Elmwood International School
 */

declare(strict_types=1);

namespace App\Controllers\Parent;

use App\Helpers\Auth;
use App\Helpers\Database;
use App\Helpers\Router;
use App\Helpers\Session;
use App\Helpers\View;
use App\Models\ParentModel;
use App\Models\Attendance;
use App\Models\Assessment;
use App\Models\ReportCard;
use App\Models\Assignment;
use App\Models\LearningMaterial;
use App\Models\AcademicYear;
use App\Models\GradingScale;

class AcademicController
{
    /**
     * Helper to retrieve authenticated parent and active child
     */
    private function getActiveChildContext(): ?array
    {
        $user = Auth::user();
        $parent = ParentModel::findByUserId((int)$user['id']);

        if (!$parent || empty($parent['children'])) {
            return null;
        }

        $activeChildId = isset($_GET['child_id']) ? (int)$_GET['child_id'] : (int)Session::get('parent_active_child_id', 0);
        $activeChild = null;

        foreach ($parent['children'] as $c) {
            if ((int)$c['id'] === $activeChildId) {
                $activeChild = $c;
                break;
            }
        }

        if (!$activeChild) {
            $activeChild = $parent['children'][0];
            Session::set('parent_active_child_id', $activeChild['id']);
        }

        return [
            'user'        => $user,
            'parent'      => $parent,
            'children'    => $parent['children'],
            'activeChild' => $activeChild,
        ];
    }

    /**
     * Attendance History View
     */
    public function attendance(): void
    {
        $ctx = $this->getActiveChildContext();
        if (!$ctx) {
            Router::redirect(View::url('/parent/dashboard'));
            return;
        }

        $studentId = (int)$ctx['activeChild']['id'];
        $summary = Attendance::getStudentSummary($studentId);
        $records = Attendance::getStudentRecords($studentId, 60);

        View::render('parent.academics.attendance', [
            'title'       => 'Attendance Record | ' . $ctx['activeChild']['first_name'],
            'user'        => $ctx['user'],
            'parent'      => $ctx['parent'],
            'activeChild' => $ctx['activeChild'],
            'summary'     => $summary,
            'records'     => $records,
        ], 'parent');
    }

    /**
     * Assessment & Examination Results View
     */
    public function results(): void
    {
        $ctx = $this->getActiveChildContext();
        if (!$ctx) {
            Router::redirect(View::url('/parent/dashboard'));
            return;
        }

        $studentId = (int)$ctx['activeChild']['id'];
        $results = Assessment::getStudentResults($studentId);
        $gradingScales = GradingScale::all();

        View::render('parent.academics.results', [
            'title'         => 'Academic Results | ' . $ctx['activeChild']['first_name'],
            'user'          => $ctx['user'],
            'parent'        => $ctx['parent'],
            'activeChild'   => $ctx['activeChild'],
            'results'       => $results,
            'gradingScales' => $gradingScales,
        ], 'parent');
    }

    /**
     * Official Term Report Card Viewer
     */
    public function reportCard(): void
    {
        $ctx = $this->getActiveChildContext();
        if (!$ctx) {
            Router::redirect(View::url('/parent/dashboard'));
            return;
        }

        $studentId = (int)$ctx['activeChild']['id'];
        $publishedCards = ReportCard::getPublishedForStudent($studentId);

        $selectedCardId = isset($_GET['card_id']) ? (int)$_GET['card_id'] : (int)($publishedCards[0]['id'] ?? 0);
        $activeReportCard = null;

        if ($selectedCardId > 0) {
            // Find report card and ensure it belongs to this student and is approved & published
            $card = ReportCard::find($selectedCardId);
            if ($card && (int)$card['student_id'] === $studentId && (int)$card['is_approved'] === 1 && (int)$card['is_published'] === 1) {
                $activeReportCard = $card;
            }
        }

        $gradingScales = GradingScale::all();

        View::render('parent.academics.report_card', [
            'title'            => 'Official Term Report Cards | ' . $ctx['activeChild']['first_name'],
            'user'             => $ctx['user'],
            'parent'           => $ctx['parent'],
            'activeChild'      => $ctx['activeChild'],
            'publishedCards'   => $publishedCards,
            'activeReportCard' => $activeReportCard,
            'gradingScales'    => $gradingScales,
        ], 'parent');
    }

    /**
     * Homework & Learning Materials View
     */
    public function learning(): void
    {
        $ctx = $this->getActiveChildContext();
        if (!$ctx) {
            Router::redirect(View::url('/parent/dashboard'));
            return;
        }

        $classId = (int)$ctx['activeChild']['current_class_id'];
        $assignments = Assignment::forClass($classId, true);
        $materials = LearningMaterial::forClass($classId, true);

        View::render('parent.academics.learning', [
            'title'       => 'Learning Hub & Homework | ' . $ctx['activeChild']['first_name'],
            'user'        => $ctx['user'],
            'parent'      => $ctx['parent'],
            'activeChild' => $ctx['activeChild'],
            'assignments' => $assignments,
            'materials'   => $materials,
        ], 'parent');
    }
}
