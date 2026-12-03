<?php
/**
 * Teacher Pickup & Drop-off Movement Controller
 * Scoped daily drop-off and pickup operations for Principal, Coordinators, Lead Teachers, and Support Assistants
 * Elmwood International School
 */

declare(strict_types=1);

namespace App\Controllers\Teacher;

use App\Helpers\Auth;
use App\Helpers\Database;
use App\Helpers\Router;
use App\Helpers\Session;
use App\Helpers\View;
use App\Models\PickupRequest;
use App\Models\StudentDropOff;
use App\Models\Teacher;

class MovementController
{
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
        $scopedClasses = Teacher::getScopedClasses($teacher, $roleKey);
        $scopedClassIds = array_map(fn($c) => (int)$c['id'], $scopedClasses);

        $selectedClassId = isset($_GET['class_id']) ? (int)$_GET['class_id'] : 0;
        $date = $_GET['date'] ?? date('Y-m-d');

        $targetIds = ($selectedClassId > 0 && in_array($selectedClassId, $scopedClassIds, true))
            ? [$selectedClassId]
            : $scopedClassIds;

        $dropOffRows = [];
        $pickupRows = [];
        $stats = ['signed_in' => 0, 'unsigned' => 0, 'pickups_active' => 0, 'pickups_done' => 0];

        if (!empty($targetIds)) {
            foreach ($targetIds as $cId) {
                $sheet = StudentDropOff::getClassDropOffSheet($cId, $date);
                foreach ($sheet as $row) {
                    $dropOffRows[] = $row;
                    if (!empty($row['is_signed_in'])) {
                        $stats['signed_in']++;
                    } else {
                        $stats['unsigned']++;
                    }
                }
            }

            $inClause = implode(',', array_map('intval', $targetIds));
            $pickupRows = Database::fetchAll("
                SELECT pr.*,
                       s.first_name as student_first_name, s.last_name as student_last_name, s.student_id as student_code, s.photo as student_photo,
                       c.name as class_name, c.nickname as class_nickname,
                       pu.first_name as parent_first_name, pu.last_name as parent_last_name, pu.phone as parent_phone, pu.avatar as parent_avatar,
                       app.full_name as person_name, app.relationship as person_relation
                FROM pickup_requests pr
                JOIN students s ON s.id = pr.student_id
                JOIN classes c ON c.id = s.current_class_id
                JOIN parents p ON p.id = pr.parent_id
                JOIN users pu ON pu.id = p.user_id
                LEFT JOIN authorised_pickup_persons app ON app.id = pr.pickup_person_id
                WHERE pr.pickup_date = ?
                  AND s.current_class_id IN ({$inClause})
                ORDER BY
                    CASE pr.status
                        WHEN 'Parent on Campus' THEN 1
                        WHEN 'Parent Approaching Campus' THEN 2
                        WHEN 'Preparing Student for Handover' THEN 3
                        WHEN 'Parent on the Way' THEN 4
                        WHEN 'Student Handover Completed' THEN 6
                        ELSE 5
                    END ASC,
                    pr.updated_at DESC
            ", [$date]);

            foreach ($pickupRows as $pr) {
                if ($pr['status'] === 'Student Handover Completed') {
                    $stats['pickups_done']++;
                } elseif ($pr['status'] !== 'Pickup Cancelled') {
                    $stats['pickups_active']++;
                }
            }
        }

        View::render('teacher.movement.index', [
            'title'           => 'Pickup & Drop-off Monitor | Elmwood School',
            'user'            => $user,
            'teacher'         => $teacher,
            'roleKey'         => $roleKey,
            'roleLabel'       => Teacher::getRoleLabel($roleKey),
            'scopedClasses'   => $scopedClasses,
            'selectedClassId' => $selectedClassId,
            'date'            => $date,
            'dropOffRows'     => $dropOffRows,
            'pickupRows'      => $pickupRows,
            'stats'           => $stats,
        ], 'teacher');
    }

    /**
     * Mark student as preparing for handover from Teacher Portal
     */
    public function prepareStudent(): void
    {
        $requestId = (int)($_POST['request_id'] ?? 0);
        if ($requestId <= 0) {
            Session::setFlash('danger', 'Invalid pickup request.');
            Router::redirect(View::url('/teacher/movements'));
            return;
        }

        $user = Auth::user();
        PickupRequest::updateStatus($requestId, 'Preparing Student for Handover', (int)$user['id']);
        Session::setFlash('success', 'Student marked as preparing for gate handover.');
        Router::redirect(View::url('/teacher/movements'));
    }
}
