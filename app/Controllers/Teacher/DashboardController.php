<?php
/**
 * Teacher Dashboard Controller
 * Student Drop-off Sign-in, Pickup Radar, Classroom Dismissal Alerts, and Academic Management
 * Elmwood International School
 */

declare(strict_types=1);

namespace App\Controllers\Teacher;

use App\Helpers\Auth;
use App\Helpers\Database;
use App\Helpers\Router;
use App\Helpers\Session;
use App\Helpers\View;
use App\Models\AcademicYear;
use App\Models\Teacher;
use App\Models\Attendance;
use App\Models\Assessment;
use App\Models\Assignment;
use App\Models\StudentDropOff;
use App\Models\PickupRequest;

class DashboardController
{
    public function index(): void
    {
        $user = Auth::user();
        $teacher = Teacher::findByUserId((int)$user['id']);

        if (!$teacher) {
            View::render('teacher.no_profile', [
                'title' => 'Profile Notice | Teacher Portal',
                'user'  => $user,
            ], 'teacher');
            return;
        }

        $teacherId = (int)$teacher['id'];
        $roleKey = Teacher::normalizeRole($teacher['primary_role'] ?? Auth::primaryRole());
        $currentTerm = null;
        try {
            $currentTerm = AcademicYear::getCurrentTerm();
        } catch (\Throwable $e) {}

        // Get scoped classes according to role (Principal = All, Primary Coord = Y1-6, EYFS Head = EYFS, Lead/TA = Assigned class)
        $scopedClasses = Teacher::getScopedClasses($teacher, $roleKey);
        $assignments = Teacher::getAssignments($teacherId);

        $subjectsByClass = [];
        foreach ($assignments as $a) {
            $subjectsByClass[(int)$a['class_id']][] = [
                'id'   => $a['subject_id'],
                'name' => $a['subject_name'],
                'code' => $a['subject_code'],
            ];
        }

        $assignedClassIds = [];
        $assignedClasses = [];
        foreach ($scopedClasses as $sc) {
            $cId = (int)$sc['id'];
            $assignedClassIds[] = $cId;
            $assignedClasses[$cId] = [
                'class_id'        => $cId,
                'class_name'      => $sc['name'],
                'class_nickname'  => $sc['nickname'],
                'department_name' => $sc['department_name'] ?? '',
                'is_class_teacher'=> (bool)($sc['is_class_teacher'] ?? false),
                'subjects'        => $subjectsByClass[$cId] ?? [],
            ];
        }

        // Count total students across assigned classes
        $totalStudents = 0;
        if (!empty($assignedClassIds)) {
            $inClause = implode(',', array_map('intval', $assignedClassIds));
            $totalStudents = (int)Database::fetchColumn("SELECT COUNT(*) FROM students WHERE current_class_id IN ({$inClause}) AND status = 'Active'");
        }

        // Check today's attendance status for assigned classes
        $today = date('Y-m-d');
        $todayAttendanceDone = 0;
        foreach ($assignedClasses as $c) {
            $count = (int)Database::fetchColumn("SELECT COUNT(*) FROM attendance WHERE class_id = ? AND date = ?", [$c['class_id'], $today]);
            if ($count > 0) {
                $todayAttendanceDone++;
            }
        }

        // Fetch Drop-off status sheet for assigned classes
        $classDropOffs = [];
        $dropOffStats = ['signed_in' => 0, 'unsigned' => 0];
        foreach ($assignedClasses as $c) {
            $sheet = StudentDropOff::getClassDropOffSheet((int)$c['class_id'], $today);
            $classDropOffs[$c['class_id']] = $sheet;
            foreach ($sheet as $st) {
                if ($st['is_signed_in']) {
                    $dropOffStats['signed_in']++;
                } else {
                    $dropOffStats['unsigned']++;
                }
            }
        }

        // Recent assessments within teacher's role scope
        $recentAssessments = [];
        if (Teacher::canAccessFeature($roleKey, 'assessments') && !empty($assignedClassIds)) {
            $inClause = implode(',', array_map('intval', $assignedClassIds));
            $recentAssessments = Database::fetchAll("
                SELECT a.*, c.name as class_name, c.nickname as class_nickname, s.name as subject_name,
                       (SELECT COUNT(*) FROM examination_results er WHERE er.assessment_id = a.id) as graded_count,
                       (SELECT COUNT(*) FROM students st WHERE st.current_class_id = a.class_id AND st.status = 'Active') as total_class_students
                FROM assessments a
                JOIN classes c ON c.id = a.class_id
                JOIN subjects s ON s.id = a.subject_id
                WHERE a.class_id IN ({$inClause})
                ORDER BY a.created_at DESC
                LIMIT 6
            ");
        }

        // Recent assignments
        $recentAssignments = Assignment::forClass($assignedClassIds[0] ?? 0);

        // Active pickup requests & dismissal alerts for assigned classes
        $approachingPickups = [];
        $assignedClassPickups = [];
        if (!empty($assignedClassIds)) {
            $inClause = implode(',', array_map('intval', $assignedClassIds));
            $approachingPickups = Database::fetchAll("
                SELECT pr.*, 
                       s.first_name as student_first_name, s.last_name as student_last_name, s.student_id as student_code, s.photo as student_photo,
                       c.name as class_name, c.nickname as class_nickname,
                       app.full_name as person_name, app.relationship as person_relation, app.phone_number as person_phone
                FROM pickup_requests pr
                JOIN students s ON s.id = pr.student_id
                JOIN classes c ON c.id = s.current_class_id
                LEFT JOIN authorised_pickup_persons app ON app.id = pr.pickup_person_id
                WHERE pr.pickup_date = CURDATE()
                  AND s.current_class_id IN ({$inClause})
                  AND pr.status IN ('Parent on the Way', 'Parent Approaching Campus', 'Parent on Campus', 'Preparing Student for Handover')
                ORDER BY 
                    CASE pr.status
                        WHEN 'Parent on Campus' THEN 1
                        WHEN 'Parent Approaching Campus' THEN 2
                        WHEN 'Preparing Student for Handover' THEN 3
                        ELSE 4
                    END ASC,
                    pr.updated_at DESC
            ");

            $assignedClassPickups = Database::fetchAll("
                SELECT pr.*, 
                       s.first_name as student_first_name, s.last_name as student_last_name, s.student_id as student_code,
                       c.name as class_name, c.nickname as class_nickname,
                       pu.first_name as parent_first_name, pu.last_name as parent_last_name,
                       app.full_name as person_name, app.relationship as person_relation
                FROM pickup_requests pr
                JOIN students s ON s.id = pr.student_id
                JOIN classes c ON c.id = s.current_class_id
                JOIN parents p ON p.id = pr.parent_id
                JOIN users pu ON pu.id = p.user_id
                LEFT JOIN authorised_pickup_persons app ON app.id = pr.pickup_person_id
                WHERE pr.pickup_date = CURDATE()
                  AND s.current_class_id IN ({$inClause})
                ORDER BY pr.updated_at DESC
            ");
        }

        View::render('teacher.dashboard', [
            'title'                 => Teacher::getRoleLabel($roleKey) . ' Dashboard | Elmwood School',
            'user'                  => $user,
            'teacher'               => $teacher,
            'roleKey'               => $roleKey,
            'roleLabel'             => Teacher::getRoleLabel($roleKey),
            'currentTerm'           => $currentTerm,
            'assignedClasses'       => array_values($assignedClasses),
            'totalStudents'         => $totalStudents,
            'todayAttendanceDone'   => $todayAttendanceDone,
            'classDropOffs'         => $classDropOffs,
            'dropOffStats'          => $dropOffStats,
            'recentAssessments'     => $recentAssessments,
            'recentAssignments'     => $recentAssignments,
            'approachingPickups'    => $approachingPickups,
            'assignedClassPickups'  => $assignedClassPickups,
            'today'                 => $today,
        ], 'teacher');
    }

    /**
     * Teacher Morning Drop-Off Sign-In (Assigned class only)
     */
    public function signInDropOff(): void
    {
        $user = Auth::user();
        $teacher = Teacher::findByUserId((int)$user['id']);

        if (!$teacher) {
            Session::setFlash('danger', 'Teacher profile not found.');
            Router::redirect(View::url('/teacher/dashboard'));
            return;
        }

        $studentId = (int)($_POST['student_id'] ?? 0);
        $remarks = trim((string)($_POST['remarks'] ?? ''));

        if ($studentId <= 0) {
            Session::setFlash('danger', 'Please select a student.');
            Router::redirect(View::url('/teacher/dashboard'));
            return;
        }

        // Security check: teacher can only sign in students within their role-scoped classes
        $roleKey = Teacher::normalizeRole($teacher['primary_role'] ?? Auth::primaryRole());
        $scopedClasses = Teacher::getScopedClasses($teacher, $roleKey);
        $assignedClassIds = array_unique(array_map(fn($c) => (int)$c['id'], $scopedClasses));

        $student = Database::fetch("SELECT id, current_class_id, first_name, last_name FROM students WHERE id = ? LIMIT 1", [$studentId]);
        if (!$student || !in_array((int)$student['current_class_id'], $assignedClassIds, true)) {
            Session::setFlash('danger', 'Unauthorized: You are only permitted to sign in students within your assigned scope.');
            Router::redirect(View::url('/teacher/dashboard'));
            return;
        }

        $res = StudentDropOff::record([
            'student_id'           => $studentId,
            'school_date'          => date('Y-m-d'),
            'sign_in_time'         => date('H:i:s'),
            'signed_in_by_user_id' => (int)$user['id'],
            'signed_in_by_name'    => $user['first_name'] . ' ' . $user['last_name'] . ' (' . Teacher::getRoleLabel($roleKey) . ')',
            'signed_in_by_role'    => $roleKey,
            'sign_in_method'       => 'Teacher',
            'remarks'              => $remarks,
        ]);

        if ($res['success']) {
            Session::setFlash('success', "Student {$student['first_name']} {$student['last_name']} signed in successfully and marked Present on the class register at " . date('h:i A') . ".");
        } else {
            Session::setFlash('warning', $res['message']);
        }

        Router::redirect(View::url('/teacher/dashboard'));
    }

    /**
     * AJAX: Live Pickup & Approaching Feed for Teacher Dashboard
     */
    public function liveFeed(): void
    {
        header('Content-Type: application/json');

        $user = Auth::user();
        $teacher = Teacher::findByUserId((int)$user['id']);

        if (!$teacher) {
            echo json_encode(['success' => false, 'approachingPickups' => []]);
            exit;
        }

        $roleKey = Teacher::normalizeRole($teacher['primary_role'] ?? Auth::primaryRole());
        $scopedClasses = Teacher::getScopedClasses($teacher, $roleKey);
        $assignedClassIds = array_unique(array_map(fn($c) => (int)$c['id'], $scopedClasses));

        $approachingPickups = [];
        if (!empty($assignedClassIds)) {
            $inClause = implode(',', array_map('intval', $assignedClassIds));
            $approachingPickups = Database::fetchAll("
                SELECT pr.*, 
                       s.first_name as student_first_name, s.last_name as student_last_name, s.student_id as student_code, s.photo as student_photo,
                       c.name as class_name, c.nickname as class_nickname,
                       app.full_name as person_name, app.relationship as person_relation, app.phone_number as person_phone
                FROM pickup_requests pr
                JOIN students s ON s.id = pr.student_id
                JOIN classes c ON c.id = s.current_class_id
                LEFT JOIN authorised_pickup_persons app ON app.id = pr.pickup_person_id
                WHERE pr.pickup_date = CURDATE()
                  AND s.current_class_id IN ({$inClause})
                  AND pr.status IN ('Parent on the Way', 'Parent Approaching Campus', 'Parent on Campus', 'Preparing Student for Handover')
                ORDER BY 
                    CASE pr.status
                        WHEN 'Parent on Campus' THEN 1
                        WHEN 'Parent Approaching Campus' THEN 2
                        WHEN 'Preparing Student for Handover' THEN 3
                        ELSE 4
                    END ASC,
                    pr.updated_at DESC
            ");
        }

        $onCampusCount = 0;
        foreach ($approachingPickups as $p) {
            if ($p['status'] === 'Parent on Campus') {
                $onCampusCount++;
            }
        }

        echo json_encode([
            'success'            => true,
            'approachingPickups' => $approachingPickups,
            'onCampusCount'      => $onCampusCount,
            'server_time'        => date('h:i:s A'),
        ]);
        exit;
    }
}
