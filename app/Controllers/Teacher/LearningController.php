<?php
/**
 * Teacher Learning Materials & Assignments Controller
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
use App\Models\Assignment;
use App\Models\LearningMaterial;
use App\Models\SchoolClass;

class LearningController
{
    /**
     * Authorize teacher profile and learning access
     */
    private function authorizeLearning(): ?array
    {
        $user = Auth::user();
        $teacher = Teacher::findByUserId((int)$user['id']);

        if (!$teacher) {
            Session::setFlash('danger', 'Teacher profile not found.');
            Router::redirect(View::url('/teacher/dashboard'));
            return null;
        }

        $roleKey = Teacher::normalizeRole($teacher['primary_role'] ?? Auth::primaryRole());
        if (!Teacher::canAccessFeature($roleKey, 'learning')) {
            Session::setFlash('danger', 'Your role does not have access to academic work & curriculum loading.');
            Router::redirect(View::url('/teacher/dashboard'));
            return null;
        }

        return ['user' => $user, 'teacher' => $teacher, 'roleKey' => $roleKey];
    }

    /**
     * Learning Materials & Assignments Hub
     */
    public function index(): void
    {
        $auth = $this->authorizeLearning();
        if (!$auth) {
            return;
        }

        $user = $auth['user'];
        $teacher = $auth['teacher'];
        $roleKey = $auth['roleKey'];

        $scopedClasses = Teacher::getScopedClasses($teacher, $roleKey);
        $classSubjects = Teacher::getScopedClassSubjects($teacher, $roleKey);
        $subjectsMap = [];
        foreach ($classSubjects as $cs) {
            $subjectsMap[(int)$cs['class_id']][] = [
                'id'   => $cs['subject_id'],
                'name' => $cs['subject_name'],
            ];
        }

        $assignedClasses = [];
        foreach ($scopedClasses as $sc) {
            $cId = (int)$sc['id'];
            $assignedClasses[$cId] = [
                'id'       => $cId,
                'name'     => $sc['name'],
                'nickname' => $sc['nickname'],
                'subjects' => $subjectsMap[$cId] ?? [],
            ];
        }

        $selectedClassId = isset($_GET['class_id']) ? (int)$_GET['class_id'] : (array_keys($assignedClasses)[0] ?? 0);

        $assignments = [];
        $materials = [];
        if ($selectedClassId > 0) {
            $assignments = Assignment::forClass($selectedClassId);
            $materials = LearningMaterial::forClass($selectedClassId);
        }

        View::render('teacher.learning.index', [
            'title'           => 'Assignments & Learning Resources | Elmwood School',
            'user'            => $user,
            'teacher'         => $teacher,
            'assignedClasses' => array_values($assignedClasses),
            'selectedClassId' => $selectedClassId,
            'assignments'     => $assignments,
            'materials'       => $materials,
        ], 'teacher');
    }

    /**
     * Store Assignment
     */
    public function storeAssignment(): void
    {
        $auth = $this->authorizeLearning();
        if (!$auth) {
            return;
        }
        $teacher = $auth['teacher'];

        $validator = Validator::make($_POST, [
            'class_id'   => 'required',
            'subject_id' => 'required',
            'title'      => 'required',
            'due_date'   => 'required',
        ]);

        if ($validator->fails()) {
            Session::setFlash('danger', $validator->firstError());
            Router::redirect(View::url('/teacher/learning'));
            return;
        }

        $attachmentPath = null;
        if (isset($_FILES['attachment']) && $_FILES['attachment']['error'] === UPLOAD_ERR_OK) {
            $uploadDir = ROOT_PATH . '/public/assets/uploads/assignments';
            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0755, true);
            }

            $fileName = time() . '_' . preg_replace('/[^a-zA-Z0-9_\.-]/', '_', $_FILES['attachment']['name']);
            $destPath = $uploadDir . '/' . $fileName;

            if (move_uploaded_file($_FILES['attachment']['tmp_name'], $destPath)) {
                $attachmentPath = 'assets/uploads/assignments/' . $fileName;
            }
        }

        Assignment::create([
            'class_id'        => (int)$_POST['class_id'],
            'subject_id'      => (int)$_POST['subject_id'],
            'teacher_id'      => (int)$teacher['id'],
            'title'           => trim($_POST['title']),
            'description'     => trim($_POST['description'] ?? ''),
            'due_date'        => $_POST['due_date'],
            'max_marks'       => (float)($_POST['max_marks'] ?? 100),
            'attachment_path' => $attachmentPath,
            'is_published'    => 1,
        ]);

        Session::setFlash('success', 'Assignment published successfully!');
        Router::redirect(View::url('/teacher/learning?class_id=' . $_POST['class_id']));
    }

    /**
     * Store Learning Material / Resource
     */
    public function storeMaterial(): void
    {
        $auth = $this->authorizeLearning();
        if (!$auth) {
            return;
        }
        $teacher = $auth['teacher'];

        $validator = Validator::make($_POST, [
            'class_id'   => 'required',
            'subject_id' => 'required',
            'title'      => 'required',
        ]);

        if ($validator->fails()) {
            Session::setFlash('danger', $validator->firstError());
            Router::redirect(View::url('/teacher/learning'));
            return;
        }

        if (!isset($_FILES['file']) || $_FILES['file']['error'] !== UPLOAD_ERR_OK) {
            Session::setFlash('danger', 'Please select a valid document or resource file to upload.');
            Router::redirect(View::url('/teacher/learning'));
            return;
        }

        $uploadDir = ROOT_PATH . '/public/assets/uploads/materials';
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }

        $origName = $_FILES['file']['name'];
        $fileSize = (int)$_FILES['file']['size'];
        $ext = strtolower(pathinfo($origName, PATHINFO_EXTENSION));
        $fileName = time() . '_' . preg_replace('/[^a-zA-Z0-9_\.-]/', '_', $origName);
        $destPath = $uploadDir . '/' . $fileName;

        if (move_uploaded_file($_FILES['file']['tmp_name'], $destPath)) {
            $filePath = 'assets/uploads/materials/' . $fileName;

            LearningMaterial::create([
                'class_id'     => (int)$_POST['class_id'],
                'subject_id'   => (int)$_POST['subject_id'],
                'teacher_id'   => (int)$teacher['id'],
                'title'        => trim($_POST['title']),
                'description'  => trim($_POST['description'] ?? ''),
                'file_path'    => $filePath,
                'file_type'    => $ext ?: 'document',
                'file_size'    => $fileSize,
                'is_published' => 1,
            ]);

            Session::setFlash('success', 'Learning material uploaded and made available to students!');
        } else {
            Session::setFlash('danger', 'Failed to upload material file.');
        }

        Router::redirect(View::url('/teacher/learning?class_id=' . $_POST['class_id']));
    }
}
