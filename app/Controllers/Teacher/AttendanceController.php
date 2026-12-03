<?php
/**
 * Teacher Attendance Controller
 * Elmwood International School
 */

declare(strict_types=1);

namespace App\Controllers\Teacher;

use App\Helpers\Auth;
use App\Helpers\Database;
use App\Helpers\Router;
use App\Helpers\Session;
use App\Helpers\Validator;
use App\Helpers\View;
use App\Models\Teacher;
use App\Models\Attendance;
use App\Models\SchoolClass;

class AttendanceController
{
    /**
     * Attendance Overview / History
     */
    public function index(): void
    {
        $user = Auth::user();
        $teacher = Teacher::findByUserId((int)$user['id']);

        if (!$teacher) {
            Session::setFlash('danger', 'Teacher profile not found.');
            Router::redirect(View::url('/teacher/dashboard'));
            return;
        }

        $roleKey = Teacher::normalizeRole($teacher['primary_role'] ?? Auth::primaryRole());
        $assignedClasses = array_map(fn($c) => [
            'id'       => (int)$c['id'],
            'name'     => $c['name'],
            'nickname' => $c['nickname'],
        ], Teacher::getScopedClasses($teacher, $roleKey));

        $date = $_GET['date'] ?? date('Y-m-d');
        $selectedClassId = isset($_GET['class_id']) ? (int)$_GET['class_id'] : (int)($assignedClasses[0]['id'] ?? 0);

        $roster = [];
        $selectedClass = null;
        if ($selectedClassId > 0) {
            $selectedClass = SchoolClass::find($selectedClassId);
            $roster = Attendance::getClassAttendance($selectedClassId, $date);
        }

        View::render('teacher.attendance.index', [
            'title'           => 'Class Attendance | Elmwood School',
            'user'            => $user,
            'teacher'         => $teacher,
            'assignedClasses' => array_values($assignedClasses),
            'selectedClassId' => $selectedClassId,
            'selectedClass'   => $selectedClass,
            'date'            => $date,
            'roster'          => $roster,
        ], 'teacher');
    }

    /**
     * Show Attendance Sheet / Take Attendance
     */
    public function take(): void
    {
        $user = Auth::user();
        $teacher = Teacher::findByUserId((int)$user['id']);

        if (!$teacher) {
            Session::setFlash('danger', 'Teacher profile not found.');
            Router::redirect(View::url('/teacher/dashboard'));
            return;
        }

        $roleKey = Teacher::normalizeRole($teacher['primary_role'] ?? Auth::primaryRole());
        $assignedClasses = array_map(fn($c) => [
            'id'       => (int)$c['id'],
            'name'     => $c['name'],
            'nickname' => $c['nickname'],
        ], Teacher::getScopedClasses($teacher, $roleKey));

        $date = $_GET['date'] ?? date('Y-m-d');
        $selectedClassId = isset($_GET['class_id']) ? (int)$_GET['class_id'] : (int)($assignedClasses[0]['id'] ?? 0);

        if ($selectedClassId <= 0) {
            Session::setFlash('warning', 'No classes are assigned to your teacher account.');
            Router::redirect(View::url('/teacher/dashboard'));
            return;
        }

        $selectedClass = SchoolClass::find($selectedClassId);
        $roster = Attendance::getClassAttendance($selectedClassId, $date);

        View::render('teacher.attendance.take', [
            'title'           => 'Record Attendance | Elmwood School',
            'user'            => $user,
            'teacher'         => $teacher,
            'assignedClasses' => array_values($assignedClasses),
            'selectedClassId' => $selectedClassId,
            'selectedClass'   => $selectedClass,
            'date'            => $date,
            'roster'          => $roster,
        ], 'teacher');
    }

    /**
     * Store Attendance Batch
     */
    public function store(): void
    {
        $user = Auth::user();
        $classId = (int)($_POST['class_id'] ?? 0);
        $date = trim($_POST['date'] ?? date('Y-m-d'));
        $records = $_POST['attendance'] ?? [];

        if ($classId <= 0 || empty($records)) {
            Session::setFlash('danger', 'Invalid attendance submission or empty class roster.');
            Router::redirect(View::url('/teacher/attendance'));
            return;
        }

        try {
            Attendance::recordBatch($classId, $date, $records, (int)$user['id']);
            Session::setFlash('success', "Daily attendance for " . date('D, d M Y', strtotime($date)) . " recorded successfully!");
            Router::redirect(View::url("/teacher/attendance?class_id={$classId}&date={$date}"));
        } catch (\Throwable $e) {
            Session::setFlash('danger', 'Error saving attendance: ' . $e->getMessage());
            Router::redirect(View::url("/teacher/attendance/take?class_id={$classId}&date={$date}"));
        }
    }
}
