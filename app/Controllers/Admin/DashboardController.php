<?php
/**
 * Admin Dashboard Controller
 * Elmwood International School
 */

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Helpers\Auth;
use App\Helpers\Database;
use App\Helpers\View;
use App\Models\AcademicYear;
use App\Models\StudentDropOff;
use App\Models\PickupRequest;
use Throwable;

class DashboardController
{
    public function index(): void
    {
        $stats = [
            'total_students'    => 0,
            'total_teachers'    => 0,
            'total_parents'     => 0,
            'total_staff'       => 0,
            'total_classes'     => 0,
            'total_departments' => 0,
        ];
        $deptBreakdown = [];
        $recentStudents = [];
        $classes = [];
        $currentTerm = null;

        try {
            $stats['total_students'] = (int)Database::fetchColumn("SELECT COUNT(*) FROM students WHERE status = 'Active'");
            $stats['total_teachers'] = (int)Database::fetchColumn("SELECT COUNT(*) FROM teachers WHERE status = 'Active'");
            $stats['total_parents'] = (int)Database::fetchColumn("SELECT COUNT(*) FROM parents");
            $stats['total_staff'] = (int)Database::fetchColumn("SELECT COUNT(*) FROM staff_profiles WHERE status = 'Active'");
            $stats['total_classes'] = (int)Database::fetchColumn("SELECT COUNT(*) FROM classes WHERE is_active = 1");
            $stats['total_departments'] = (int)Database::fetchColumn("SELECT COUNT(*) FROM departments WHERE is_active = 1");

            // Student breakdown by department
            $deptBreakdown = Database::fetchAll("
                SELECT d.name, d.code, COUNT(s.id) as student_count
                FROM departments d
                LEFT JOIN students s ON s.department_id = d.id AND s.status = 'Active'
                WHERE d.is_active = 1
                GROUP BY d.id
                ORDER BY d.sort_order ASC
            ");

            // Recent student enrolments
            $recentStudents = Database::fetchAll("
                SELECT s.id, s.student_id, s.first_name, s.last_name, s.gender, s.admission_date, s.status,
                       c.name as class_name, c.nickname as class_nickname, d.name as department_name
                FROM students s
                JOIN classes c ON c.id = s.current_class_id
                JOIN departments d ON d.id = s.department_id
                ORDER BY s.id DESC
                LIMIT 5
            ");

            // Class list with enrollment count
            $classes = Database::fetchAll("
                SELECT c.id, c.name, c.nickname, c.capacity, d.name as department_name,
                       (SELECT COUNT(*) FROM students s WHERE s.current_class_id = c.id AND s.status = 'Active') as student_count
                FROM classes c
                JOIN departments d ON d.id = c.department_id
                WHERE c.is_active = 1
                ORDER BY d.sort_order ASC, c.sort_order ASC
            ");

            $currentTerm = AcademicYear::getCurrentTerm();
        } catch (Throwable $e) {
            // Handled gracefully if database setup is pending
        }

        // Campus Movement Time Windows:
        // Morning Drop-off: 06:00 to 09:00 (6:00 AM - 9:00 AM)
        // Classes in Session: 09:00 to 11:00 (9:00 AM - 11:00 AM)
        // Afternoon Pickup: 11:00 to 17:30 (11:00 AM - 5:30 PM)
        // Evening / Closed: After 17:30 or Before 06:00
        $today = date('Y-m-d');
        $currentTime24 = date('H:i');
        $currentTime = date('h:i A');
        $isDropOffWindow = ($currentTime24 >= '06:00' && $currentTime24 < '09:00');
        $isPickupWindow  = ($currentTime24 >= '11:00' && $currentTime24 <= '17:30');
        $isLearningHours = ($currentTime24 >= '09:00' && $currentTime24 < '11:00');
        $isAfterHours    = !$isDropOffWindow && !$isPickupWindow && !$isLearningHours;
        $movementMode    = $isDropOffWindow ? 'dropoff' : ($isPickupWindow ? 'pickup' : ($isLearningHours ? 'learning' : 'closed'));

        $movementStats = [
            'today_dropoffs'     => 0,
            'today_pickups'      => 0,
            'pickups_active'     => 0,
            'pickups_completed'  => 0,
            'parent_self_count'  => 0,
            'delegated_count'    => 0,
        ];

        try {
            $movementStats['today_dropoffs'] = StudentDropOff::countHistory(['school_date' => $today]);
            $pickupStats = PickupRequest::getDailyStats($today);
            $movementStats['today_pickups'] = $pickupStats['total'] ?? 0;
            $movementStats['pickups_completed'] = $pickupStats['completed'] ?? 0;
            $movementStats['pickups_active'] = ($pickupStats['total'] ?? 0) - ($pickupStats['completed'] ?? 0) - ($pickupStats['cancelled'] ?? 0);

            $movementStats['parent_self_count'] = (int)Database::fetchColumn("
                SELECT COUNT(*) FROM pickup_requests WHERE pickup_date = ? AND pickup_person_id IS NULL AND status != 'Pickup Cancelled'
            ", [$today]);
            $movementStats['delegated_count'] = (int)Database::fetchColumn("
                SELECT COUNT(*) FROM pickup_requests WHERE pickup_date = ? AND pickup_person_id IS NOT NULL AND status != 'Pickup Cancelled'
            ", [$today]);
        } catch (Throwable $e) {}

        View::render('admin.dashboard', [
            'title'           => 'Administrator Control Panel | Elmwood School',
            'stats'           => $stats,
            'deptBreakdown'   => $deptBreakdown,
            'recentStudents'  => $recentStudents,
            'classes'         => $classes,
            'currentTerm'     => $currentTerm,
            'movementStats'   => $movementStats,
            'movementMode'    => $movementMode,
            'isDropOffWindow' => $isDropOffWindow,
            'isPickupWindow'  => $isPickupWindow,
            'isLearningHours' => $isLearningHours,
            'isAfterHours'    => $isAfterHours,
            'currentTime'     => $currentTime,
            'currentTime24'   => $currentTime24,
            'today'           => $today,
        ], 'admin');
    }
}
