<?php
/**
 * Teacher Controller
 * Elmwood International School
 */

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Helpers\Database;
use App\Helpers\Router;
use App\Helpers\Session;
use App\Helpers\Validator;
use App\Helpers\View;
use App\Models\AcademicYear;
use App\Models\Department;
use App\Models\SchoolClass;
use App\Models\Teacher;
use Throwable;

class TeacherController
{
    /**
     * Teacher directory
     */
    public function index(): void
    {
        $search = $_GET['search'] ?? '';
        $teachers = Teacher::all($search);

        View::render('admin.teachers.index', [
            'title'    => 'Teachers & Educators | Elmwood School',
            'teachers' => $teachers,
            'search'   => $search,
        ], 'admin');
    }

    /**
     * Create teacher form
     */
    public function create(): void
    {
        $nextStaffId = Teacher::generateStaffId();
        $departments = Department::all(true);
        $classes = SchoolClass::all(true);
        $roleDefinitions = Teacher::getRoleDefinitions();

        View::render('admin.teachers.create', [
            'title'           => 'Add Teacher / Educator | Elmwood School',
            'nextStaffId'     => $nextStaffId,
            'departments'     => $departments,
            'classes'         => $classes,
            'roleDefinitions' => $roleDefinitions,
        ], 'admin');
    }

    /**
     * Store new teacher
     */
    public function store(): void
    {
        $validator = Validator::make($_POST, [
            'first_name' => 'required|min:2|max:60',
            'last_name'  => 'required|min:2|max:60',
            'email'      => 'required|email|unique:users,email',
            'password'   => 'required|min:6',
            'phone'      => 'required|min:7|max:30',
            'hire_date'  => 'required',
            'role_key'   => 'required',
        ]);

        if ($validator->fails()) {
            Session::setFlash('danger', $validator->firstError());
            Router::redirect(View::url('/admin/teachers/create'));
            return;
        }

        $roleKey = trim((string)($_POST['role_key'] ?? 'lead_teacher'));
        $assignedClassId = !empty($_POST['assigned_class_id']) ? (int)$_POST['assigned_class_id'] : null;

        if ($roleKey === 'lead_teacher' && empty($assignedClassId)) {
            Session::setFlash('danger', 'Please select the assigned class for a Lead Teacher.');
            Router::redirect(View::url('/admin/teachers/create'));
            return;
        }

        // Handle Optional Teacher Profile Picture Upload
        $avatarPath = null;
        if (!empty($_FILES['photo']['name']) && $_FILES['photo']['error'] === UPLOAD_ERR_OK) {
            $avatarPath = $this->handlePhotoUpload($_FILES['photo']);
            if (!$avatarPath) {
                Router::redirect(View::url('/admin/teachers/create'));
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

            $teacherData = [
                'staff_id'          => !empty($_POST['staff_id']) ? trim($_POST['staff_id']) : Teacher::generateStaffId(),
                'department_id'     => !empty($_POST['department_id']) ? (int)$_POST['department_id'] : null,
                'assigned_class_id' => in_array($roleKey, ['lead_teacher', 'teaching_assistant'], true) ? $assignedClassId : null,
                'qualification'     => !empty($_POST['qualification']) ? trim($_POST['qualification']) : null,
                'specialization'    => !empty($_POST['specialization']) ? trim($_POST['specialization']) : null,
                'hire_date'         => $_POST['hire_date'],
                'status'            => $_POST['teacher_status'] ?? 'Active',
            ];

            $teacherId = Teacher::create($userData, $teacherData, $roleKey);

            Session::setFlash('success', "Teacher {$userData['first_name']} {$userData['last_name']} ({$teacherData['staff_id']}) created successfully!");
            Router::redirect(View::url("/admin/teachers/view/{$teacherId}"));
        } catch (Throwable $e) {
            Session::setFlash('danger', 'Error adding teacher: ' . $e->getMessage());
            Router::redirect(View::url('/admin/teachers/create'));
        }
    }

    /**
     * View teacher profile and class/subject assignments
     */
    public function view(string $id): void
    {
        $teacher = Teacher::find((int)$id);
        if (!$teacher) {
            Session::setFlash('danger', 'Teacher not found.');
            Router::redirect(View::url('/admin/teachers'));
            return;
        }

        $classes = SchoolClass::all(true);
        $subjects = Database::fetchAll("SELECT * FROM subjects WHERE is_active = 1 ORDER BY name ASC");
        $academicYears = AcademicYear::all();
        $currentYear = AcademicYear::getCurrent();

        View::render('admin.teachers.view', [
            'title'         => "Teacher: {$teacher['first_name']} {$teacher['last_name']} | Elmwood School",
            'teacher'       => $teacher,
            'classes'       => $classes,
            'subjects'      => $subjects,
            'academicYears' => $academicYears,
            'currentYear'   => $currentYear,
        ], 'admin');
    }

    /**
     * Edit teacher form
     */
    public function edit(string $id): void
    {
        $teacher = Teacher::find((int)$id);
        if (!$teacher) {
            Session::setFlash('danger', 'Teacher not found.');
            Router::redirect(View::url('/admin/teachers'));
            return;
        }

        $departments = Department::all(true);
        $classes = SchoolClass::all(true);
        $roleDefinitions = Teacher::getRoleDefinitions();

        View::render('admin.teachers.edit', [
            'title'           => "Edit Teacher: {$teacher['first_name']} {$teacher['last_name']} | Elmwood School",
            'teacher'         => $teacher,
            'departments'     => $departments,
            'classes'         => $classes,
            'roleDefinitions' => $roleDefinitions,
        ], 'admin');
    }

    /**
     * Update teacher details
     */
    public function update(string $id): void
    {
        $teacherId = (int)$id;
        $teacher = Teacher::find($teacherId);
        if (!$teacher) {
            Session::setFlash('danger', 'Teacher not found.');
            Router::redirect(View::url('/admin/teachers'));
            return;
        }

        $validator = Validator::make($_POST, [
            'first_name' => 'required|min:2|max:60',
            'last_name'  => 'required|min:2|max:60',
            'email'      => 'required|email',
            'phone'      => 'required|min:7|max:30',
            'hire_date'  => 'required',
        ]);

        if ($validator->fails()) {
            Session::setFlash('danger', $validator->firstError());
            Router::redirect(View::url("/admin/teachers/edit/{$teacherId}"));
            return;
        }

        $roleKey = !empty($_POST['role_key']) ? trim((string)$_POST['role_key']) : ($teacher['primary_role'] ?? 'lead_teacher');
        $assignedClassId = !empty($_POST['assigned_class_id']) ? (int)$_POST['assigned_class_id'] : null;

        if ($roleKey === 'lead_teacher' && empty($assignedClassId)) {
            Session::setFlash('danger', 'Please select the assigned class for a Lead Teacher.');
            Router::redirect(View::url("/admin/teachers/edit/{$teacherId}"));
            return;
        }

        $avatarPath = null;
        if (!empty($_FILES['photo']['name']) && $_FILES['photo']['error'] === UPLOAD_ERR_OK) {
            $avatarPath = $this->handlePhotoUpload($_FILES['photo']);
            if (!$avatarPath) {
                Router::redirect(View::url("/admin/teachers/edit/{$teacherId}"));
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

            $teacherData = [
                'department_id'     => !empty($_POST['department_id']) ? (int)$_POST['department_id'] : null,
                'assigned_class_id' => in_array($roleKey, ['lead_teacher', 'teaching_assistant'], true) ? $assignedClassId : null,
                'qualification'     => !empty($_POST['qualification']) ? trim($_POST['qualification']) : null,
                'specialization'    => !empty($_POST['specialization']) ? trim($_POST['specialization']) : null,
                'hire_date'         => $_POST['hire_date'],
                'status'            => $_POST['teacher_status'] ?? 'Active',
            ];

            Teacher::update($teacherId, $userData, $teacherData, $roleKey);

            Session::setFlash('success', 'Teacher profile updated successfully!');
            Router::redirect(View::url("/admin/teachers/view/{$teacherId}"));
        } catch (Throwable $e) {
            Session::setFlash('danger', 'Update error: ' . $e->getMessage());
            Router::redirect(View::url("/admin/teachers/edit/{$teacherId}"));
        }
    }

    /**
     * Assign class and subject to teacher
     */
    public function assignSubject(): void
    {
        $teacherId = (int)$_POST['teacher_id'];
        $subjectId = (int)$_POST['subject_id'];
        $classId = (int)$_POST['class_id'];
        $academicYearId = (int)$_POST['academic_year_id'];
        $isClassTeacher = isset($_POST['is_class_teacher']);

        try {
            Teacher::assignSubject($teacherId, $subjectId, $classId, $academicYearId, $isClassTeacher);
            Session::setFlash('success', 'Subject and class assigned successfully!');
        } catch (Throwable $e) {
            Session::setFlash('danger', 'Error assigning subject: ' . $e->getMessage());
        }

        Router::redirect(View::url("/admin/teachers/view/{$teacherId}"));
    }

    /**
     * Remove teacher assignment
     */
    public function removeAssignment(): void
    {
        $assignmentId = (int)$_POST['assignment_id'];
        $teacherId = (int)$_POST['teacher_id'];

        try {
            Teacher::removeAssignment($assignmentId);
            Session::setFlash('success', 'Assignment removed.');
        } catch (Throwable $e) {
            Session::setFlash('danger', 'Error removing assignment.');
        }

        Router::redirect(View::url("/admin/teachers/view/{$teacherId}"));
    }

    /**
     * Safely validate and upload a teacher profile picture
     */
    private function handlePhotoUpload(array $file): ?string
    {
        $allowedExtensions = ['jpg', 'jpeg', 'png', 'webp'];
        $allowedMimes = ['image/jpeg', 'image/png', 'image/webp'];

        $filename = $file['name'];
        $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));

        if (!in_array($ext, $allowedExtensions, true)) {
            Session::setFlash('danger', 'Only JPG, PNG and WebP images are allowed for teacher profile pictures.');
            return null;
        }

        if ($file['size'] > 2 * 1024 * 1024) { // 2MB
            Session::setFlash('danger', 'Teacher profile picture must be under 2MB.');
            return null;
        }

        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $mime = finfo_file($finfo, $file['tmp_name']);
        finfo_close($finfo);

        if (!in_array($mime, $allowedMimes, true)) {
            Session::setFlash('danger', 'Invalid image file provided.');
            return null;
        }

        $uploadDir = dirname(__DIR__, 3) . '/public/assets/uploads/teachers';
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }

        $newFileName = 'teacher_' . bin2hex(random_bytes(8)) . '.' . $ext;
        $destination = $uploadDir . '/' . $newFileName;

        if (move_uploaded_file($file['tmp_name'], $destination)) {
            return 'assets/uploads/teachers/' . $newFileName;
        }

        Session::setFlash('danger', 'Failed to save teacher profile picture.');
        return null;
    }
}
