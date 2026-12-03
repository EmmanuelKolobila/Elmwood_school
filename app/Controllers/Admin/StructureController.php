<?php
/**
 * School Structure Controller (Departments, Key Stages, Classes)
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
use App\Models\SchoolClass;
use Throwable;

class StructureController
{
    /**
     * View all school departments, key stages, and classes
     */
    public function index(): void
    {
        $departments = Department::withClasses();
        $keyStages = SchoolClass::getKeyStages();

        View::render('admin.structure.index', [
            'title'       => 'School Structure & Classes | Elmwood School',
            'departments' => $departments,
            'keyStages'   => $keyStages,
        ], 'admin');
    }

    /**
     * Store new class
     */
    public function storeClass(): void
    {
        $validator = Validator::make($_POST, [
            'department_id' => 'required|numeric',
            'name'          => 'required|min:2|max:60',
            'nickname'      => 'required|min:2|max:60',
            'capacity'      => 'required|numeric',
        ]);

        if ($validator->fails()) {
            Session::setFlash('danger', $validator->firstError());
            Router::redirect(View::url('/admin/structure'));
            return;
        }

        try {
            SchoolClass::create([
                'department_id' => (int)$_POST['department_id'],
                'key_stage_id'  => !empty($_POST['key_stage_id']) ? (int)$_POST['key_stage_id'] : null,
                'name'          => trim($_POST['name']),
                'nickname'      => trim($_POST['nickname']),
                'room_number'   => !empty($_POST['room_number']) ? trim($_POST['room_number']) : null,
                'capacity'      => (int)$_POST['capacity'],
                'sort_order'    => !empty($_POST['sort_order']) ? (int)$_POST['sort_order'] : 0,
                'is_active'     => 1,
            ]);

            Session::setFlash('success', "Class '{$_POST['name']}' ({$_POST['nickname']}) created successfully!");
        } catch (Throwable $e) {
            Session::setFlash('danger', 'Failed to create class: ' . $e->getMessage());
        }

        Router::redirect(View::url('/admin/structure'));
    }

    /**
     * Update existing class
     */
    public function updateClass(string $id): void
    {
        $classId = (int)$id;
        $class = SchoolClass::find($classId);

        if (!$class) {
            Session::setFlash('danger', 'Class not found.');
            Router::redirect(View::url('/admin/structure'));
            return;
        }

        $validator = Validator::make($_POST, [
            'department_id' => 'required|numeric',
            'name'          => 'required|min:2|max:60',
            'nickname'      => 'required|min:2|max:60',
            'capacity'      => 'required|numeric',
        ]);

        if ($validator->fails()) {
            Session::setFlash('danger', $validator->firstError());
            Router::redirect(View::url('/admin/structure'));
            return;
        }

        try {
            SchoolClass::update($classId, [
                'department_id' => (int)$_POST['department_id'],
                'key_stage_id'  => !empty($_POST['key_stage_id']) ? (int)$_POST['key_stage_id'] : null,
                'name'          => trim($_POST['name']),
                'nickname'      => trim($_POST['nickname']),
                'room_number'   => !empty($_POST['room_number']) ? trim($_POST['room_number']) : null,
                'capacity'      => (int)$_POST['capacity'],
                'sort_order'    => !empty($_POST['sort_order']) ? (int)$_POST['sort_order'] : 0,
                'is_active'     => isset($_POST['is_active']) ? 1 : 0,
            ]);

            Session::setFlash('success', "Class '{$_POST['name']}' updated successfully!");
        } catch (Throwable $e) {
            Session::setFlash('danger', 'Failed to update class: ' . $e->getMessage());
        }

        Router::redirect(View::url('/admin/structure'));
    }
}
