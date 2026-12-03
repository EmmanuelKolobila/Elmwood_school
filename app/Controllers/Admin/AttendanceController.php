<?php
/**
 * Admin Attendance Controller
 * School-wide attendance overview and reporting
 * Elmwood International School
 */

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Helpers\Auth;
use App\Helpers\Database;
use App\Helpers\View;
use App\Models\Attendance;
use App\Models\Department;
use App\Models\SchoolClass;

class AttendanceController
{
    /**
     * School-wide Attendance Dashboard
     */
    public function index(): void
    {
        $date = $_GET['date'] ?? date('Y-m-d');
        $departmentId = isset($_GET['department_id']) ? (int)$_GET['department_id'] : 0;

        $departments = Department::all();
        $classSummaries = Attendance::getSchoolSummary($date);

        // Filter by department if selected
        if ($departmentId > 0) {
            $classSummaries = array_filter($classSummaries, function ($item) use ($departmentId) {
                $class = SchoolClass::find((int)$item['class_id']);
                return $class && (int)$class['department_id'] === $departmentId;
            });
        }

        // Totals
        $grandTotalStudents = 0;
        $grandPresent = 0;
        $grandAbsent = 0;
        $grandLate = 0;
        $grandExcused = 0;
        $classesRecorded = 0;

        foreach ($classSummaries as $cs) {
            $grandTotalStudents += (int)$cs['total_students'];
            $grandPresent += (int)$cs['present_count'];
            $grandAbsent += (int)$cs['absent_count'];
            $grandLate += (int)$cs['late_count'];
            $grandExcused += (int)$cs['excused_count'];
            if ((int)$cs['recorded_count'] > 0) {
                $classesRecorded++;
            }
        }

        $overallRate = $grandTotalStudents > 0 
            ? round((($grandPresent + $grandLate * 0.5 + $grandExcused) / $grandTotalStudents) * 100, 1) 
            : 0.0;

        View::render('admin.attendance.index', [
            'title'              => 'School-wide Attendance | Elmwood Admin',
            'date'               => $date,
            'departments'        => $departments,
            'selectedDeptId'     => $departmentId,
            'classSummaries'     => $classSummaries,
            'grandTotalStudents' => $grandTotalStudents,
            'grandPresent'       => $grandPresent,
            'grandAbsent'        => $grandAbsent,
            'grandLate'          => $grandLate,
            'grandExcused'       => $grandExcused,
            'classesRecorded'    => $classesRecorded,
            'overallRate'        => $overallRate,
        ], 'admin');
    }

    /**
     * View detailed attendance sheet for a specific class and date
     */
    public function classSheet(): void
    {
        $classId = (int)($_GET['class_id'] ?? 0);
        $date = $_GET['date'] ?? date('Y-m-d');

        $class = SchoolClass::find($classId);
        if (!$class) {
            View::render('errors.404', ['title' => 'Class Not Found'], 'admin');
            return;
        }

        $roster = Attendance::getClassAttendance($classId, $date);

        View::render('admin.attendance.class_sheet', [
            'title'  => 'Attendance Sheet: ' . $class['name'] . ' | Elmwood Admin',
            'class'  => $class,
            'date'   => $date,
            'roster' => $roster,
        ], 'admin');
    }
}
