<?php
/**
 * Administrator Student Movement Controller
 * Permanent Drop-off & Pickup History, Audited Corrections, and Reporting
 * Elmwood International School
 */

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Helpers\Auth;
use App\Helpers\Database;
use App\Helpers\Router;
use App\Helpers\Session;
use App\Helpers\View;
use App\Models\AcademicYear;
use App\Models\Department;
use App\Models\SchoolClass;
use App\Models\StudentDropOff;
use App\Models\PickupRequest;

class MovementController
{
    /**
     * Compute date range from preset filter
     */
    private function resolveDateFilter(string $preset, ?string $from = null, ?string $to = null): array
    {
        $today = date('Y-m-d');
        switch ($preset) {
            case 'today':
                return ['date_from' => $today, 'date_to' => $today];
            case 'yesterday':
                $y = date('Y-m-d', strtotime('-1 day'));
                return ['date_from' => $y, 'date_to' => $y];
            case 'this_week':
                $wStart = date('Y-m-d', strtotime('monday this week'));
                $wEnd = date('Y-m-d', strtotime('sunday this week'));
                return ['date_from' => $wStart, 'date_to' => $wEnd];
            case 'last_week':
                $lwStart = date('Y-m-d', strtotime('monday last week'));
                $lwEnd = date('Y-m-d', strtotime('sunday last week'));
                return ['date_from' => $lwStart, 'date_to' => $lwEnd];
            case 'this_month':
                return ['date_from' => date('Y-m-01'), 'date_to' => date('Y-m-t')];
            case 'last_month':
                $lmStart = date('Y-m-01', strtotime('first day of last month'));
                $lmEnd = date('Y-m-t', strtotime('last day of last month'));
                return ['date_from' => $lmStart, 'date_to' => $lmEnd];
            case 'current_year':
                return ['date_from' => date('Y-01-01'), 'date_to' => date('Y-12-31')];
            case 'custom':
                return [
                    'date_from' => !empty($from) ? $from : null,
                    'date_to'   => !empty($to) ? $to : null,
                ];
            default:
                return ['date_from' => null, 'date_to' => null];
        }
    }

    /**
     * Student Movement Records Dashboard (Drop-off History & Pickup History)
     */
    public function index(): void
    {
        $activeTab = $_GET['tab'] ?? 'dropoffs';
        $preset = $_GET['preset'] ?? 'today';
        $customFrom = $_GET['date_from'] ?? null;
        $customTo = $_GET['date_to'] ?? null;
        $classId = !empty($_GET['class_id']) ? (int)$_GET['class_id'] : null;
        $deptId = !empty($_GET['department_id']) ? (int)$_GET['department_id'] : null;
        $search = trim((string)($_GET['search'] ?? ''));
        $method = !empty($_GET['sign_in_method']) ? $_GET['sign_in_method'] : null;
        $status = !empty($_GET['status']) ? $_GET['status'] : null;

        $dates = $this->resolveDateFilter($preset, $customFrom, $customTo);

        $filterParams = [
            'preset'        => $preset,
            'date_from'     => $dates['date_from'],
            'date_to'       => $dates['date_to'],
            'class_id'      => $classId,
            'department_id' => $deptId,
            'search'        => $search,
            'sign_in_method'=> $method,
            'status'        => $status,
        ];

        // Fetch Drop-off records
        $dropOffs = StudentDropOff::getHistory($filterParams, 150);
        $totalDropOffs = StudentDropOff::countHistory($filterParams);

        // Fetch Pickup records
        $pickups = PickupRequest::getPermanentHistory($filterParams, 150);
        $totalPickups = PickupRequest::countPermanentHistory($filterParams);

        // Today metrics
        $today = date('Y-m-d');
        $todayDropOffCount = (int)Database::fetchColumn("SELECT COUNT(*) FROM student_drop_offs WHERE school_date = ?", [$today]);
        $todayPickupStats = PickupRequest::getDailyStats($today);

        $classes = SchoolClass::all();
        $departments = Department::all();

        // All active students for manual drop-off modal
        $activeStudents = Database::fetchAll("
            SELECT s.id, s.student_id as student_code, s.first_name, s.last_name, 
                   c.name as class_name, c.nickname as class_nickname
            FROM students s
            JOIN classes c ON c.id = s.current_class_id
            WHERE s.status = 'Active'
            ORDER BY c.sort_order ASC, s.first_name ASC
        ");

        View::render('admin.movement.index', [
            'title'              => 'Student Movement Records | Elmwood Admin',
            'activeTab'          => $activeTab,
            'filterParams'       => $filterParams,
            'preset'             => $preset,
            'dropOffs'           => $dropOffs,
            'totalDropOffs'      => $totalDropOffs,
            'pickups'            => $pickups,
            'totalPickups'       => $totalPickups,
            'todayDropOffCount'  => $todayDropOffCount,
            'todayPickupStats'   => $todayPickupStats,
            'classes'            => $classes,
            'departments'        => $departments,
            'activeStudents'     => $activeStudents,
        ], 'admin');
    }

    /**
     * Administrator Manual Drop-off Sign-in
     */
    public function signIn(): void
    {
        $admin = Auth::user();
        $studentId = (int)($_POST['student_id'] ?? 0);
        $remarks = trim((string)($_POST['remarks'] ?? ''));
        $time = !empty($_POST['sign_in_time']) ? trim($_POST['sign_in_time']) : date('H:i:s');
        $date = !empty($_POST['school_date']) ? trim($_POST['school_date']) : date('Y-m-d');

        if ($studentId <= 0) {
            Session::setFlash('danger', 'Please select a student to sign in.');
            Router::redirect(View::url('/admin/movement-records?tab=dropoffs'));
            return;
        }

        $res = StudentDropOff::record([
            'student_id'          => $studentId,
            'school_date'         => $date,
            'sign_in_time'        => $time,
            'signed_in_by_user_id'=> (int)$admin['id'],
            'signed_in_by_name'   => $admin['first_name'] . ' ' . $admin['last_name'] . ' (Admin)',
            'signed_in_by_role'   => 'super_admin',
            'sign_in_method'      => 'Administrator',
            'remarks'             => $remarks,
        ]);

        if ($res['success']) {
            Session::setFlash('success', $res['message']);
        } else {
            Session::setFlash('warning', $res['message']);
        }

        Router::redirect(View::url('/admin/movement-records?tab=dropoffs'));
    }

    /**
     * Administrator Correct Drop-off Record (Preserves original with audit log)
     */
    public function correct(): void
    {
        $admin = Auth::user();
        $dropOffId = (int)($_POST['drop_off_id'] ?? 0);
        $newTime = trim((string)($_POST['new_sign_in_time'] ?? ''));
        $newMethod = trim((string)($_POST['new_sign_in_method'] ?? ''));
        $newRemarks = trim((string)($_POST['new_remarks'] ?? ''));
        $reason = trim((string)($_POST['correction_reason'] ?? ''));

        if ($dropOffId <= 0 || empty($reason)) {
            Session::setFlash('danger', 'Please provide a valid correction reason.');
            Router::redirect(View::url('/admin/movement-records?tab=dropoffs'));
            return;
        }

        $success = StudentDropOff::correct($dropOffId, [
            'sign_in_time'   => $newTime,
            'sign_in_method' => $newMethod,
            'remarks'        => $newRemarks,
        ], $reason, (int)$admin['id']);

        if ($success) {
            Session::setFlash('success', 'Drop-off record updated successfully. Audit trail preserved.');
        } else {
            Session::setFlash('danger', 'Failed to correct record. Record not found.');
        }

        Router::redirect(View::url('/admin/movement-records?tab=dropoffs'));
    }

    /**
     * Export Drop-off Records to CSV
     */
    public function exportDropOffs(): void
    {
        $preset = $_GET['preset'] ?? 'this_month';
        $dates = $this->resolveDateFilter($preset, $_GET['date_from'] ?? null, $_GET['date_to'] ?? null);

        $filterParams = [
            'date_from'     => $dates['date_from'],
            'date_to'       => $dates['date_to'],
            'class_id'      => !empty($_GET['class_id']) ? (int)$_GET['class_id'] : null,
            'department_id' => !empty($_GET['department_id']) ? (int)$_GET['department_id'] : null,
            'search'        => trim((string)($_GET['search'] ?? '')),
            'sign_in_method'=> !empty($_GET['sign_in_method']) ? $_GET['sign_in_method'] : null,
        ];

        $records = StudentDropOff::getHistory($filterParams, 5000);

        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename=Elmwood_DropOff_Records_' . date('Ymd_His') . '.csv');

        $out = fopen('php://output', 'w');
        fputcsv($out, ['Drop-off Code', 'Student ID', 'Student Name', 'Department', 'Class', 'Date', 'Sign-in Time', 'Signed In By', 'Role', 'Method', 'Remarks', 'Corrected', 'Correction Reason']);

        foreach ($records as $r) {
            fputcsv($out, [
                $r['drop_off_code'],
                $r['student_code'],
                $r['student_name'],
                $r['department_name'],
                $r['class_name'],
                $r['school_date'],
                $r['sign_in_time'],
                $r['signed_in_by_name'],
                $r['signed_in_by_role'],
                $r['sign_in_method'],
                $r['remarks'] ?? '',
                $r['is_corrected'] ? 'Yes' : 'No',
                $r['correction_reason'] ?? '',
            ]);
        }

        fclose($out);
        exit;
    }

    /**
     * Export Pickup Records to CSV
     */
    public function exportPickups(): void
    {
        $preset = $_GET['preset'] ?? 'this_month';
        $dates = $this->resolveDateFilter($preset, $_GET['date_from'] ?? null, $_GET['date_to'] ?? null);

        $filterParams = [
            'date_from'     => $dates['date_from'],
            'date_to'       => $dates['date_to'],
            'class_id'      => !empty($_GET['class_id']) ? (int)$_GET['class_id'] : null,
            'department_id' => !empty($_GET['department_id']) ? (int)$_GET['department_id'] : null,
            'search'        => trim((string)($_GET['search'] ?? '')),
            'status'        => !empty($_GET['status']) ? $_GET['status'] : null,
        ];

        $records = PickupRequest::getPermanentHistory($filterParams, 5000);

        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename=Elmwood_Pickup_Records_' . date('Ymd_His') . '.csv');

        $out = fopen('php://output', 'w');
        fputcsv($out, [
            'Request Code', 'Student ID', 'Student Name', 'Department', 'Class', 'Parent Name', 'Parent Phone',
            'Authorised Collector', 'Collector Phone', 'Date', 'Requested At', 'Approaching At', 'Arrived At',
            'QR Scanned At', 'Handover At', 'Final Status', 'Verified By', 'Handed Over By', 'Cancellation Reason'
        ]);

        foreach ($records as $r) {
            fputcsv($out, [
                $r['request_code'],
                $r['student_code'],
                $r['student_name_at_pickup'] ?: ($r['student_first_name'] . ' ' . $r['student_last_name']),
                $r['department_name_at_pickup'] ?: $r['department_name'],
                $r['class_name_at_pickup'] ?: $r['class_name'],
                $r['parent_name_at_pickup'] ?: ($r['parent_first_name'] . ' ' . $r['parent_last_name']),
                $r['parent_phone'] ?? '',
                $r['person_name'] ?: ($r['parent_first_name'] . ' ' . $r['parent_last_name']),
                $r['person_phone'] ?? '',
                $r['pickup_date'],
                $r['requested_at'] ?? $r['created_at'],
                $r['approaching_at'] ?? '',
                $r['arrived_at'] ?? '',
                $r['qr_scanned_at'] ?? '',
                $r['handover_at'] ?? '',
                $r['status'],
                ($r['verified_by_first_name'] ?? '') . ' ' . ($r['verified_by_last_name'] ?? ''),
                ($r['handover_by_first_name'] ?? '') . ' ' . ($r['handover_by_last_name'] ?? ''),
                $r['cancellation_reason'] ?? '',
            ]);
        }

        fclose($out);
        exit;
    }
}
