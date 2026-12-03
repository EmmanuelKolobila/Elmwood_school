<?php
/**
 * Staff Controller (Reception, Security, Support Staff)
 * Elmwood International School
 */

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Helpers\Database;
use App\Helpers\Router;
use App\Helpers\Session;
use App\Helpers\Validator;
use App\Helpers\View;
use App\Models\Department;
use App\Models\StaffProfile;
use Throwable;

class StaffController
{
    /**
     * Staff directory
     */
    public function index(): void
    {
        $roleFilter = $_GET['role'] ?? '';
        $staff = StaffProfile::all($roleFilter);

        View::render('admin.staff.index', [
            'title'      => 'Administrative & Security Staff | Elmwood School',
            'staff'      => $staff,
            'roleFilter' => $roleFilter,
        ], 'admin');
    }

    /**
     * Create staff form
     */
    public function create(): void
    {
        $departments = Department::all(true);

        View::render('admin.staff.create', [
            'title'       => 'Add Staff Member | Elmwood School',
            'departments' => $departments,
        ], 'admin');
    }

    /**
     * Store new staff member
     */
    public function store(): void
    {
        $validator = Validator::make($_POST, [
            'first_name' => 'required|min:2|max:60',
            'last_name'  => 'required|min:2|max:60',
            'email'      => 'required|email|unique:users,email',
            'password'   => 'required|min:6',
            'phone'      => 'required|min:7|max:30',
            'role_key'   => 'required|in:receptionist,security,support_staff',
            'job_title'  => 'required|min:2|max:80',
        ]);

        if ($validator->fails()) {
            Session::setFlash('danger', $validator->firstError());
            Router::redirect(View::url('/admin/staff/create'));
            return;
        }

        try {
            $roleKey = $_POST['role_key'];
            $userData = [
                'username'   => !empty($_POST['username']) ? trim($_POST['username']) : null,
                'email'      => trim($_POST['email']),
                'password'   => $_POST['password'],
                'first_name' => trim($_POST['first_name']),
                'last_name'  => trim($_POST['last_name']),
                'phone'      => trim($_POST['phone']),
                'status'     => $_POST['status'] ?? 'active',
            ];

            $staffData = [
                'staff_id'      => !empty($_POST['staff_id']) ? trim($_POST['staff_id']) : null,
                'department_id' => !empty($_POST['department_id']) ? (int)$_POST['department_id'] : null,
                'job_title'     => trim($_POST['job_title']),
                'status'        => $_POST['staff_status'] ?? 'Active',
            ];

            StaffProfile::create($userData, $staffData, $roleKey);

            Session::setFlash('success', "Staff member {$userData['first_name']} {$userData['last_name']} added successfully!");
            Router::redirect(View::url('/admin/staff'));
        } catch (Throwable $e) {
            Session::setFlash('danger', 'Error adding staff member: ' . $e->getMessage());
            Router::redirect(View::url('/admin/staff/create'));
        }
    }
}
