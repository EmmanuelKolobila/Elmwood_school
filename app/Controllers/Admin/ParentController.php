<?php
/**
 * Parent Controller
 * Elmwood International School
 */

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Helpers\Database;
use App\Helpers\Router;
use App\Helpers\Session;
use App\Helpers\Validator;
use App\Helpers\View;
use App\Models\ParentModel;
use App\Models\Student;
use Throwable;

class ParentController
{
    /**
     * Parent directory
     */
    public function index(): void
    {
        $search = $_GET['search'] ?? '';
        $parents = ParentModel::all($search);

        View::render('admin.parents.index', [
            'title'   => 'Parent & Guardian Directory | Elmwood School',
            'parents' => $parents,
            'search'  => $search,
        ], 'admin');
    }

    /**
     * Show form to create parent
     */
    public function create(): void
    {
        $students = Student::all(['status' => 'Active']);

        View::render('admin.parents.create', [
            'title'    => 'Add Parent Account | Elmwood School',
            'students' => $students,
        ], 'admin');
    }

    /**
     * Store parent account and profile
     */
    public function store(): void
    {
        $validator = Validator::make($_POST, [
            'first_name'   => 'required|min:2|max:60',
            'last_name'    => 'required|min:2|max:60',
            'email'        => 'required|email|unique:users,email',
            'password'     => 'required|min:6',
            'phone'        => 'required|min:7|max:30',
            'relationship' => 'required',
        ]);

        if ($validator->fails()) {
            Session::setFlash('danger', $validator->firstError());
            Router::redirect(View::url('/admin/parents/create'));
            return;
        }

        // Handle Optional Profile Picture Upload
        $avatarPath = null;
        if (!empty($_FILES['photo']['name']) && $_FILES['photo']['error'] === UPLOAD_ERR_OK) {
            $avatarPath = $this->handlePhotoUpload($_FILES['photo']);
            if (!$avatarPath) {
                Router::redirect(View::url('/admin/parents/create'));
                return;
            }
        }

        try {
            $userData = [
                'username'   => !empty($_POST['username']) ? trim($_POST['username']) : null,
                'email'      => trim($_POST['email']),
                'password'   => $_POST['password'],
                'first_name' => trim($_POST['first_name']),
                'last_name'  => trim($_POST['last_name']),
                'phone'      => trim($_POST['phone']),
                'avatar'     => $avatarPath,
                'status'     => $_POST['status'] ?? 'active',
            ];

            $parentData = [
                'relationship' => trim($_POST['relationship']),
                'occupation'   => !empty($_POST['occupation']) ? trim($_POST['occupation']) : null,
                'workplace'    => !empty($_POST['workplace']) ? trim($_POST['workplace']) : null,
                'address'      => !empty($_POST['address']) ? trim($_POST['address']) : null,
                'alt_phone'    => !empty($_POST['alt_phone']) ? trim($_POST['alt_phone']) : null,
            ];

            $parentId = ParentModel::create($userData, $parentData);

            // If a child was selected to link immediately
            if (!empty($_POST['student_id'])) {
                $studentId = (int)$_POST['student_id'];
                $relationshipLabel = $_POST['relationship_label'] ?? $_POST['relationship'];
                $isPrimary = isset($_POST['is_primary']);
                $canPickup = isset($_POST['can_pickup']);

                ParentModel::linkChild($parentId, $studentId, $relationshipLabel, $isPrimary, $canPickup);
            }

            Session::setFlash('success', "Parent account for {$userData['first_name']} {$userData['last_name']} created successfully!");
            Router::redirect(View::url("/admin/parents/view/{$parentId}"));
        } catch (Throwable $e) {
            Session::setFlash('danger', 'Error creating parent: ' . $e->getMessage());
            Router::redirect(View::url('/admin/parents/create'));
        }
    }

    /**
     * View parent profile with linked children
     */
    public function view(string $id): void
    {
        $parent = ParentModel::find((int)$id);
        if (!$parent) {
            Session::setFlash('danger', 'Parent not found.');
            Router::redirect(View::url('/admin/parents'));
            return;
        }

        $allStudents = Student::all(['status' => 'Active']);

        View::render('admin.parents.view', [
            'title'       => "Parent Profile: {$parent['first_name']} {$parent['last_name']} | Elmwood School",
            'parent'      => $parent,
            'allStudents' => $allStudents,
        ], 'admin');
    }

    /**
     * Edit parent form
     */
    public function edit(string $id): void
    {
        $parent = ParentModel::find((int)$id);
        if (!$parent) {
            Session::setFlash('danger', 'Parent not found.');
            Router::redirect(View::url('/admin/parents'));
            return;
        }

        View::render('admin.parents.edit', [
            'title'  => "Edit Parent: {$parent['first_name']} {$parent['last_name']} | Elmwood School",
            'parent' => $parent,
        ], 'admin');
    }

    /**
     * Update parent details
     */
    public function update(string $id): void
    {
        $parentId = (int)$id;
        $parent = ParentModel::find($parentId);
        if (!$parent) {
            Session::setFlash('danger', 'Parent not found.');
            Router::redirect(View::url('/admin/parents'));
            return;
        }

        $validator = Validator::make($_POST, [
            'first_name'   => 'required|min:2|max:60',
            'last_name'    => 'required|min:2|max:60',
            'email'        => 'required|email',
            'phone'        => 'required|min:7|max:30',
            'relationship' => 'required',
        ]);

        if ($validator->fails()) {
            Session::setFlash('danger', $validator->firstError());
            Router::redirect(View::url("/admin/parents/edit/{$parentId}"));
            return;
        }

        // Handle Optional New Profile Picture Upload
        $avatarPath = null;
        if (!empty($_FILES['photo']['name']) && $_FILES['photo']['error'] === UPLOAD_ERR_OK) {
            $avatarPath = $this->handlePhotoUpload($_FILES['photo']);
            if (!$avatarPath) {
                Router::redirect(View::url("/admin/parents/edit/{$parentId}"));
                return;
            }
        }

        try {
            $userData = [
                'first_name' => trim($_POST['first_name']),
                'last_name'  => trim($_POST['last_name']),
                'email'      => trim($_POST['email']),
                'phone'      => trim($_POST['phone']),
                'status'     => $_POST['status'] ?? 'active',
                'password'   => !empty($_POST['password']) ? $_POST['password'] : null,
                'avatar'     => $avatarPath,
            ];

            $parentData = [
                'relationship' => trim($_POST['relationship']),
                'occupation'   => !empty($_POST['occupation']) ? trim($_POST['occupation']) : null,
                'workplace'    => !empty($_POST['workplace']) ? trim($_POST['workplace']) : null,
                'address'      => !empty($_POST['address']) ? trim($_POST['address']) : null,
                'alt_phone'    => !empty($_POST['alt_phone']) ? trim($_POST['alt_phone']) : null,
            ];

            ParentModel::update($parentId, $userData, $parentData);

            Session::setFlash('success', 'Parent profile updated successfully!');
            Router::redirect(View::url("/admin/parents/view/{$parentId}"));
        } catch (Throwable $e) {
            Session::setFlash('danger', 'Update error: ' . $e->getMessage());
            Router::redirect(View::url("/admin/parents/edit/{$parentId}"));
        }
    }

    /**
     * Link student to parent
     */
    public function linkChild(): void
    {
        $parentId = (int)$_POST['parent_id'];
        $studentId = (int)$_POST['student_id'];
        $relationshipLabel = !empty($_POST['relationship_label']) ? trim($_POST['relationship_label']) : 'Parent';
        $isPrimary = isset($_POST['is_primary']);
        $canPickup = isset($_POST['can_pickup']);

        try {
            ParentModel::linkChild($parentId, $studentId, $relationshipLabel, $isPrimary, $canPickup);
            Session::setFlash('success', 'Child linked successfully!');
        } catch (Throwable $e) {
            Session::setFlash('danger', 'Error linking child: ' . $e->getMessage());
        }

        Router::redirect(View::url("/admin/parents/view/{$parentId}"));
    }

    /**
     * Unlink child from parent
     */
    public function unlinkChild(): void
    {
        $parentId = (int)$_POST['parent_id'];
        $studentId = (int)$_POST['student_id'];

        try {
            Student::unlinkParent($studentId, $parentId);
            Session::setFlash('success', 'Child unlinked from this parent.');
        } catch (Throwable $e) {
            Session::setFlash('danger', 'Error unlinking child.');
        }

        Router::redirect(View::url("/admin/parents/view/{$parentId}"));
    }

    /**
     * Safely validate and upload a parent profile picture
     */
    private function handlePhotoUpload(array $file): ?string
    {
        $allowedExtensions = ['jpg', 'jpeg', 'png', 'webp'];
        $allowedMimes = ['image/jpeg', 'image/png', 'image/webp'];

        $filename = $file['name'];
        $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));

        if (!in_array($ext, $allowedExtensions, true)) {
            Session::setFlash('danger', 'Only JPG, PNG and WebP images are allowed for parent profile pictures.');
            return null;
        }

        if ($file['size'] > 2 * 1024 * 1024) { // 2MB
            Session::setFlash('danger', 'Parent profile picture must be under 2MB.');
            return null;
        }

        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $mime = finfo_file($finfo, $file['tmp_name']);
        finfo_close($finfo);

        if (!in_array($mime, $allowedMimes, true)) {
            Session::setFlash('danger', 'Invalid image file provided.');
            return null;
        }

        $uploadDir = dirname(__DIR__, 3) . '/public/assets/uploads/parents';
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }

        $newFileName = 'parent_' . bin2hex(random_bytes(8)) . '.' . $ext;
        $destination = $uploadDir . '/' . $newFileName;

        if (move_uploaded_file($file['tmp_name'], $destination)) {
            return 'assets/uploads/parents/' . $newFileName;
        }

        Session::setFlash('danger', 'Failed to save parent profile picture.');
        return null;
    }
}
