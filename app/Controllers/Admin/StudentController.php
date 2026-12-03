<?php
/**
 * Student Controller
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
use App\Models\Student;
use Throwable;

class StudentController
{
    /**
     * List all students with search and filters
     */
    public function index(): void
    {
        $filters = [
            'search'        => $_GET['search'] ?? '',
            'department_id' => $_GET['department_id'] ?? '',
            'class_id'      => $_GET['class_id'] ?? '',
            'status'        => $_GET['status'] ?? 'Active',
        ];

        $students = Student::all($filters);
        $departments = Department::all(true);
        $classes = SchoolClass::all(true);

        View::render('admin.students.index', [
            'title'       => 'Student Directory | Elmwood School',
            'students'    => $students,
            'departments' => $departments,
            'classes'     => $classes,
            'filters'     => $filters,
        ], 'admin');
    }

    /**
     * Show registration form
     */
    public function create(): void
    {
        $nextId = Student::generateStudentId();
        $departments = Department::all(true);
        $classes = SchoolClass::all(true);
        $academicYears = AcademicYear::all();
        $currentYear = AcademicYear::getCurrent();

        View::render('admin.students.create', [
            'title'         => 'Register New Student | Elmwood School',
            'nextId'        => $nextId,
            'departments'   => $departments,
            'classes'       => $classes,
            'academicYears' => $academicYears,
            'currentYear'   => $currentYear,
        ], 'admin');
    }

    /**
     * Store new student registration
     */
    public function store(): void
    {
        $validator = Validator::make($_POST, [
            'first_name'             => 'required|min:2|max:60',
            'last_name'              => 'required|min:2|max:60',
            'gender'                 => 'required|in:Male,Female,Other',
            'date_of_birth'          => 'required',
            'admission_date'         => 'required',
            'department_id'          => 'required|numeric',
            'current_class_id'       => 'required|numeric',
            'academic_year_id'       => 'required|numeric',
            'residential_address'    => 'required|min:3',
            'emergency_contact_name' => 'required|min:2|max:100',
            'emergency_contact_phone'=> 'required|min:7|max:40',
        ]);

        if ($validator->fails()) {
            Session::setFlash('danger', $validator->firstError());
            Router::redirect(View::url('/admin/students/create'));
            return;
        }

        // Handle Photo Upload
        $photoPath = null;
        if (!empty($_FILES['photo']['name']) && $_FILES['photo']['error'] === UPLOAD_ERR_OK) {
            $photoPath = $this->handlePhotoUpload($_FILES['photo']);
            if (!$photoPath) {
                Router::redirect(View::url('/admin/students/create'));
                return;
            }
        }

        try {
            // Find class key_stage_id
            $class = SchoolClass::find((int)$_POST['current_class_id']);
            $keyStageId = $class['key_stage_id'] ?? null;

            $data = [
                'student_id'             => !empty($_POST['student_id']) ? trim($_POST['student_id']) : Student::generateStudentId(),
                'first_name'             => trim($_POST['first_name']),
                'middle_name'            => !empty($_POST['middle_name']) ? trim($_POST['middle_name']) : null,
                'last_name'              => trim($_POST['last_name']),
                'gender'                 => $_POST['gender'],
                'date_of_birth'          => $_POST['date_of_birth'],
                'nationality'            => !empty($_POST['nationality']) ? trim($_POST['nationality']) : 'Ugandan',
                'photo'                  => $photoPath,
                'admission_date'         => $_POST['admission_date'],
                'academic_year_id'       => (int)$_POST['academic_year_id'],
                'department_id'          => (int)$_POST['department_id'],
                'key_stage_id'           => $keyStageId,
                'current_class_id'       => (int)$_POST['current_class_id'],
                'residential_address'    => trim($_POST['residential_address']),
                'emergency_contact_name' => trim($_POST['emergency_contact_name']),
                'emergency_contact_phone'=> trim($_POST['emergency_contact_phone']),
                'medical_allergies'      => !empty($_POST['medical_allergies']) ? trim($_POST['medical_allergies']) : null,
                'medical_notes'          => !empty($_POST['medical_notes']) ? trim($_POST['medical_notes']) : null,
                'previous_school'        => !empty($_POST['previous_school']) ? trim($_POST['previous_school']) : null,
                'status'                 => 'Active',
            ];

            $newStudentId = Student::create($data);

            Session::setFlash('success', "Student {$data['first_name']} {$data['last_name']} registered successfully with ID {$data['student_id']}!");
            Router::redirect(View::url("/admin/students/view/{$newStudentId}"));
        } catch (Throwable $e) {
            Session::setFlash('danger', 'Registration error: ' . $e->getMessage());
            Router::redirect(View::url('/admin/students/create'));
        }
    }

    /**
     * View detailed student profile
     */
    public function view(string $id): void
    {
        $student = Student::find((int)$id);
        if (!$student) {
            Session::setFlash('danger', 'Student record not found.');
            Router::redirect(View::url('/admin/students'));
            return;
        }

        $allParents = Database::fetchAll("
            SELECT p.id, u.first_name, u.last_name, u.phone, u.email 
            FROM parents p 
            JOIN users u ON u.id = p.user_id 
            ORDER BY u.first_name ASC
        ");

        $dropOffHistory = \App\Models\StudentDropOff::getHistoryForStudent((int)$id, 50);
        $pickupHistory = \App\Models\PickupRequest::getHistoryForStudent((int)$id, 50);

        View::render('admin.students.view', [
            'title'           => "{$student['first_name']} {$student['last_name']} ({$student['student_id']}) | Elmwood School",
            'student'         => $student,
            'allParents'      => $allParents,
            'dropOffHistory'  => $dropOffHistory,
            'pickupHistory'   => $pickupHistory,
        ], 'admin');
    }

    /**
     * Edit student form
     */
    public function edit(string $id): void
    {
        $student = Student::find((int)$id);
        if (!$student) {
            Session::setFlash('danger', 'Student not found.');
            Router::redirect(View::url('/admin/students'));
            return;
        }

        $departments = Department::all(true);
        $classes = SchoolClass::all(true);
        $academicYears = AcademicYear::all();

        View::render('admin.students.edit', [
            'title'         => "Edit Student {$student['student_id']} | Elmwood School",
            'student'       => $student,
            'departments'   => $departments,
            'classes'       => $classes,
            'academicYears' => $academicYears,
        ], 'admin');
    }

    /**
     * Update student details
     */
    public function update(string $id): void
    {
        $studentId = (int)$id;
        $student = Student::find($studentId);
        if (!$student) {
            Session::setFlash('danger', 'Student not found.');
            Router::redirect(View::url('/admin/students'));
            return;
        }

        $validator = Validator::make($_POST, [
            'first_name'             => 'required|min:2|max:60',
            'last_name'              => 'required|min:2|max:60',
            'gender'                 => 'required|in:Male,Female,Other',
            'date_of_birth'          => 'required',
            'admission_date'         => 'required',
            'department_id'          => 'required|numeric',
            'current_class_id'       => 'required|numeric',
            'academic_year_id'       => 'required|numeric',
            'residential_address'    => 'required|min:3',
            'emergency_contact_name' => 'required|min:2|max:100',
            'emergency_contact_phone'=> 'required|min:7|max:40',
        ]);

        if ($validator->fails()) {
            Session::setFlash('danger', $validator->firstError());
            Router::redirect(View::url("/admin/students/edit/{$studentId}"));
            return;
        }

        try {
            $class = SchoolClass::find((int)$_POST['current_class_id']);
            $keyStageId = $class['key_stage_id'] ?? null;

            $data = [
                'first_name'             => trim($_POST['first_name']),
                'middle_name'            => !empty($_POST['middle_name']) ? trim($_POST['middle_name']) : null,
                'last_name'              => trim($_POST['last_name']),
                'gender'                 => $_POST['gender'],
                'date_of_birth'          => $_POST['date_of_birth'],
                'nationality'            => !empty($_POST['nationality']) ? trim($_POST['nationality']) : 'Ugandan',
                'admission_date'         => $_POST['admission_date'],
                'academic_year_id'       => (int)$_POST['academic_year_id'],
                'department_id'          => (int)$_POST['department_id'],
                'key_stage_id'           => $keyStageId,
                'current_class_id'       => (int)$_POST['current_class_id'],
                'residential_address'    => trim($_POST['residential_address']),
                'emergency_contact_name' => trim($_POST['emergency_contact_name']),
                'emergency_contact_phone'=> trim($_POST['emergency_contact_phone']),
                'medical_allergies'      => !empty($_POST['medical_allergies']) ? trim($_POST['medical_allergies']) : null,
                'medical_notes'          => !empty($_POST['medical_notes']) ? trim($_POST['medical_notes']) : null,
                'previous_school'        => !empty($_POST['previous_school']) ? trim($_POST['previous_school']) : null,
                'status'                 => $_POST['status'] ?? 'Active',
            ];

            // If new photo uploaded
            if (!empty($_FILES['photo']['name']) && $_FILES['photo']['error'] === UPLOAD_ERR_OK) {
                $photoPath = $this->handlePhotoUpload($_FILES['photo']);
                if ($photoPath) {
                    $data['photo'] = $photoPath;
                }
            }

            Student::update($studentId, $data);

            Session::setFlash('success', 'Student profile updated successfully!');
            Router::redirect(View::url("/admin/students/view/{$studentId}"));
        } catch (Throwable $e) {
            Session::setFlash('danger', 'Update error: ' . $e->getMessage());
            Router::redirect(View::url("/admin/students/edit/{$studentId}"));
        }
    }

    /**
     * Show Promotion & Transfer Interface
     */
    public function showPromote(): void
    {
        $classes = SchoolClass::all(true);
        $academicYears = AcademicYear::all();
        $currentYear = AcademicYear::getCurrent();
        $students = Student::all(['status' => 'Active']);

        View::render('admin.students.promote', [
            'title'         => 'Student Promotion & Transfers | Elmwood School',
            'classes'       => $classes,
            'academicYears' => $academicYears,
            'currentYear'   => $currentYear,
            'students'      => $students,
        ], 'admin');
    }

    /**
     * Process Promotion or Transfer (Single or Bulk)
     */
    public function promote(): void
    {
        $validator = Validator::make($_POST, [
            'new_class_id'     => 'required|numeric',
            'academic_year_id' => 'required|numeric',
        ]);

        if ($validator->fails()) {
            Session::setFlash('danger', $validator->firstError());
            Router::redirect(View::url('/admin/students/promote'));
            return;
        }

        $rawIds = $_POST['student_ids'] ?? ($_POST['student_id'] ?? []);
        if (!is_array($rawIds)) {
            $rawIds = [$rawIds];
        }
        $studentIds = array_values(array_unique(array_filter(
            array_map('intval', $rawIds),
            fn(int $id): bool => $id > 0
        )));

        if (empty($studentIds)) {
            Session::setFlash('danger', 'Please select at least one active student to promote or transfer.');
            Router::redirect(View::url('/admin/students/promote'));
            return;
        }

        $newClassId = (int)$_POST['new_class_id'];
        $academicYearId = (int)$_POST['academic_year_id'];
        $termId = !empty($_POST['term_id']) ? (int)$_POST['term_id'] : null;

        try {
            $result = Student::promoteMany($studentIds, $newClassId, $academicYearId, $termId);
            if ($result['promoted'] > 0) {
                $newClass = SchoolClass::find($newClassId);
                $classLabel = $newClass
                    ? $newClass['name'] . (!empty($newClass['nickname']) ? " ({$newClass['nickname']})" : '')
                    : 'selected class';
                $noun = $result['promoted'] === 1 ? '1 student' : "{$result['promoted']} students";
                $msg = "Successfully promoted/transferred {$noun} to {$classLabel}!";
                if ($result['skipped'] > 0) {
                    $msg .= " ({$result['skipped']} skipped.)";
                }
                Session::setFlash('success', $msg);
            } else {
                Session::setFlash('danger', 'Promotion failed. Please check the selected student records.');
            }
        } catch (Throwable $e) {
            Session::setFlash('danger', 'Error: ' . $e->getMessage());
        }

        Router::redirect(View::url('/admin/students/promote'));
    }

    /**
     * Update Student Status (Active, Withdrawn, Transferred, Graduated)
     */
    public function updateStatus(string $id): void
    {
        $studentId = (int)$id;
        $status = $_POST['status'] ?? 'Active';

        $allowed = ['Active', 'Inactive', 'Promoted', 'Transferred', 'Graduated', 'Withdrawn'];
        if (in_array($status, $allowed, true)) {
            Database::query("UPDATE students SET status = ? WHERE id = ?", [$status, $studentId]);
            Session::setFlash('success', "Student status updated to '{$status}'!");
        }

        Router::redirect(View::url("/admin/students/view/{$studentId}"));
    }

    /**
     * Helper to safely validate and upload photo
     */
    private function handlePhotoUpload(array $file): ?string
    {
        $allowedExtensions = ['jpg', 'jpeg', 'png', 'webp'];
        $allowedMimes = ['image/jpeg', 'image/png', 'image/webp'];

        $filename = $file['name'];
        $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));

        if (!in_array($ext, $allowedExtensions, true)) {
            Session::setFlash('danger', 'Only JPG, PNG and WebP images are allowed for student photographs.');
            return null;
        }

        if ($file['size'] > 2 * 1024 * 1024) { // 2MB
            Session::setFlash('danger', 'Student photograph must be under 2MB.');
            return null;
        }

        // Validate MIME type
        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $mime = finfo_file($finfo, $file['tmp_name']);
        finfo_close($finfo);

        if (!in_array($mime, $allowedMimes, true)) {
            Session::setFlash('danger', 'Invalid image file provided.');
            return null;
        }

        $uploadDir = dirname(__DIR__, 3) . '/public/assets/uploads/students';
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }

        $newFileName = 'student_' . bin2hex(random_bytes(8)) . '.' . $ext;
        $destination = $uploadDir . '/' . $newFileName;

        if (move_uploaded_file($file['tmp_name'], $destination)) {
            return 'assets/uploads/students/' . $newFileName;
        }

        Session::setFlash('danger', 'Failed to save student photograph.');
        return null;
    }
}
