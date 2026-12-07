<?php
/**
 * Parent Dashboard Controller
 * Student Drop-off, Pickup, Academic Highlights, and Multi-Child Switcher
 * Elmwood International School
 */

declare(strict_types=1);

namespace App\Controllers\Parent;

use App\Helpers\Auth;
use App\Helpers\Database;
use App\Helpers\Session;
use App\Helpers\View;
use App\Models\ParentModel;
use App\Models\Attendance;
use App\Models\Assessment;
use App\Models\ReportCard;
use App\Models\Assignment;
use App\Models\AcademicYear;
use App\Models\FinanceAccount;
use App\Models\StudentDropOff;
use App\Models\PickupRequest;
use App\Models\PickupPerson;

class DashboardController
{
    public function index(): void
    {
        $user = Auth::user();
        $parent = ParentModel::findByUserId((int)$user['id']);

        if (!$parent) {
            View::render('parent.no_profile', [
                'title' => 'Profile Notice | Parent Portal',
                'user'  => $user,
            ], 'parent');
            return;
        }

        $children = $parent['children'] ?? [];
        if (empty($children)) {
            View::render('parent.no_children', [
                'title'  => 'Linked Students | Parent Portal',
                'user'   => $user,
                'parent' => $parent,
            ], 'parent');
            return;
        }

        // Active child selection
        $activeChildId = isset($_GET['child_id']) ? (int)$_GET['child_id'] : (int)Session::get('parent_active_child_id', 0);
        $activeChild = null;

        foreach ($children as $c) {
            if ((int)$c['id'] === $activeChildId) {
                $activeChild = $c;
                break;
            }
        }

        if (!$activeChild) {
            $activeChild = $children[0];
            $activeChildId = (int)$activeChild['id'];
            Session::set('parent_active_child_id', $activeChildId);
        }

        $studentId = (int)$activeChild['id'];
        $classId = (int)$activeChild['current_class_id'];
        $today = date('Y-m-d');

        // 1. Today's Drop-off Sign-in status for each linked child
        $dropOffStatusByChild = [];
        foreach ($children as $ch) {
            $cId = (int)$ch['id'];
            $dropOffStatusByChild[$cId] = StudentDropOff::getForStudent($cId, $today);
        }

        // 2. Today's Pickup Request status for active child and all children
        $activePickup = PickupRequest::getActiveForStudent($studentId, $today);
        $authorisedPersons = PickupPerson::getByStudent($studentId);

        $pickupsByChild = [];
        foreach ($children as $ch) {
            $cId = (int)$ch['id'];
            $pickupsByChild[$cId] = PickupRequest::getActiveForStudent($cId, $today);
        }

        // 2b. Stored Movement History Records for active child (Drop-offs & Pickups)
        $recentDropOffs = StudentDropOff::getHistoryForStudent($studentId, 10);
        $recentPickups  = PickupRequest::getHistoryForStudent($studentId, 10);

        // 3. Attendance Summary
        $attendanceSummary = Attendance::getStudentSummary($studentId);

        // 4. Recent Academic Assessment Scores
        $recentResults = Assessment::getStudentResults($studentId);

        // 5. Published Report Cards (Only is_approved = 1 AND is_published = 1)
        $publishedReportCards = ReportCard::getPublishedForStudent($studentId);

        // 6. Active Assignments & Homework for child's class
        $activeAssignments = Assignment::forClass($classId, true);

        // 7. Current Academic Term & Fee Summary
        $currentYear = null;
        $currentTerm = null;
        $feeSummary = [
            'total_due'            => '0.00',
            'total_confirmed_paid' => '0.00',
            'outstanding_balance'  => '0.00',
            'payment_status'       => 'Not Paid',
            'has_overdue'          => 0,
            'next_due_date'        => null,
        ];
        $feeObligations = [];
        try {
            $currentYear = AcademicYear::getCurrentYear();
            $currentTerm = AcademicYear::getCurrentTerm();
            $yearId = $currentYear ? (int)$currentYear['id'] : 1;
            $termId = $currentTerm ? (int)$currentTerm['id'] : 1;
            $feeDetail = FinanceAccount::getStudentAccountDetail($studentId, $yearId, $termId);
            if (!empty($feeDetail['summary'])) {
                $feeSummary = $feeDetail['summary'];
            }
            $feeObligations = array_values(array_filter(
                $feeDetail['obligations'] ?? [],
                fn($o) => (float)($o['balance'] ?? 0) > 0
            ));
        } catch (\Throwable $e) {}

        // 8. Daily Movement Time Windows:
        // Morning Drop-off: 06:00 to 09:00 (6:00 AM - 9:00 AM)
        // Classes in Session: 09:00 to 11:00 (9:00 AM - 11:00 AM)
        // Afternoon Pickup: 11:00 to 17:30 (11:00 AM - 5:30 PM)
        // Evening / Closed: After 17:30 or Before 06:00
        $currentTime24 = date('H:i');
        $isDropOffWindow = ($currentTime24 >= '06:00' && $currentTime24 < '09:00');
        $isPickupWindow  = ($currentTime24 >= '11:00' && $currentTime24 <= '17:30');
        $isLearningHours = ($currentTime24 >= '09:00' && $currentTime24 < '11:00');
        $isAfterHours    = !$isDropOffWindow && !$isPickupWindow && !$isLearningHours;

        // Auto mode determines which section has primary focus
        $activeMode = $isDropOffWindow ? 'dropoff' : ($isPickupWindow ? 'pickup' : ($isLearningHours ? 'learning' : 'evening'));

        // Allow manual tab override if provided (?tab=dropoff, ?tab=pickup, ?tab=records)
        if (isset($_GET['tab']) && in_array($_GET['tab'], ['dropoff', 'pickup', 'records'], true)) {
            $activeMode = $_GET['tab'];
        }

        View::render('parent.dashboard', [
            'title'                => 'Parent Portal | ' . $activeChild['first_name'] . ' ' . $activeChild['last_name'],
            'user'                 => $user,
            'parent'               => $parent,
            'children'             => $children,
            'activeChild'          => $activeChild,
            'dropOffStatusByChild' => $dropOffStatusByChild,
            'activePickup'         => $activePickup,
            'pickupsByChild'       => $pickupsByChild,
            'recentDropOffs'       => $recentDropOffs,
            'recentPickups'        => $recentPickups,
            'authorisedPersons'    => $authorisedPersons,
            'attendanceSummary'    => $attendanceSummary,
            'recentResults'        => array_slice($recentResults, 0, 5),
            'publishedReportCards' => $publishedReportCards,
            'activeAssignments'    => array_slice($activeAssignments, 0, 4),
            'currentYear'          => $currentYear,
            'currentTerm'          => $currentTerm,
            'feeSummary'           => $feeSummary,
            'unpaidFees'           => array_slice($feeObligations, 0, 3),
            'unpaidFeesCount'      => count($feeObligations),
            'today'                => $today,
            'currentTime'          => date('h:i A'),
            'currentTime24'        => $currentTime24,
            'isDropOffWindow'      => $isDropOffWindow,
            'isPickupWindow'       => $isPickupWindow,
            'isLearningHours'      => $isLearningHours,
            'isAfterHours'         => $isAfterHours,
            'activeMode'           => $activeMode,
        ], 'parent');
    }
}
