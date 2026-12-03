<?php
/**
 * Teacher Assessment & Gradebook Controller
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
use App\Models\Assessment;
use App\Models\AcademicYear;
use App\Models\GradingScale;
use App\Models\SchoolClass;

class AssessmentController
{
    private function authorizeAssessments(): array
    {
        $user = Auth::user();
        $teacher = Teacher::findByUserId((int)$user['id']);
        if (!$teacher) {
            Session::setFlash('danger', 'Teacher profile not found.');
            Router::redirect(View::url('/teacher/dashboard'));
            exit;
        }
        $roleKey = Teacher::normalizeRole($teacher['primary_role'] ?? Auth::primaryRole());
        if (!Teacher::canAccessFeature($roleKey, 'assessments')) {
            Session::setFlash('danger', 'Your role does not have access to exams and assessments.');
            Router::redirect(View::url('/teacher/dashboard'));
            exit;
        }
        return [$user, $teacher, $roleKey];
    }

    /**
     * Assessment List & Overview
     */
    public function index(): void
    {
        [$user, $teacher, $roleKey] = $this->authorizeAssessments();

        $assignments = Teacher::getScopedClassSubjects($teacher, $roleKey);
        $scopedClasses = Teacher::getScopedClasses($teacher, $roleKey);
        $scopedClassIds = array_map(fn($c) => (int)$c['id'], $scopedClasses);
        $currentTerm = AcademicYear::getCurrentTerm();
        $currentYear = AcademicYear::getCurrentYear();

        $selectedClassId = isset($_GET['class_id']) ? (int)$_GET['class_id'] : 0;
        $selectedSubjectId = isset($_GET['subject_id']) ? (int)$_GET['subject_id'] : 0;

        $assessments = [];
        if ($selectedClassId > 0 && $selectedSubjectId > 0) {
            $assessments = Assessment::forClassAndSubject($selectedClassId, $selectedSubjectId);
        } elseif (!empty($scopedClassIds)) {
            $inClause = implode(',', array_map('intval', $scopedClassIds));
            $assessments = Database::fetchAll("
                SELECT a.*, s.name as subject_name, s.code as subject_code,
                       c.name as class_name, c.nickname as class_nickname,
                       y.name as year_name, t.name as term_name,
                       (SELECT COUNT(*) FROM examination_results er WHERE er.assessment_id = a.id) as graded_students_count,
                       (SELECT COUNT(*) FROM students st WHERE st.current_class_id = a.class_id AND st.status = 'Active') as total_class_students
                FROM assessments a
                JOIN subjects s ON s.id = a.subject_id
                JOIN classes c ON c.id = a.class_id
                JOIN academic_years y ON y.id = a.academic_year_id
                JOIN academic_terms t ON t.id = a.term_id
                WHERE a.class_id IN ({$inClause})
                ORDER BY a.assessment_date DESC, a.id DESC
            ");
        }

        View::render('teacher.assessments.index', [
            'title'             => 'Assessments & Gradebook | Elmwood School',
            'user'              => $user,
            'teacher'           => $teacher,
            'assignments'       => $assignments,
            'assessments'       => $assessments,
            'selectedClassId'   => $selectedClassId,
            'selectedSubjectId' => $selectedSubjectId,
            'currentTerm'       => $currentTerm,
            'currentYear'       => $currentYear,
        ], 'teacher');
    }

    /**
     * Store new assessment
     */
    public function store(): void
    {
        [$user] = $this->authorizeAssessments();
        $validator = Validator::make($_POST, [
            'class_id'        => 'required',
            'subject_id'      => 'required',
            'title'           => 'required',
            'assessment_date' => 'required',
            'max_marks'       => 'required',
        ]);

        if ($validator->fails()) {
            Session::setFlash('danger', $validator->firstError());
            Router::redirect(View::url('/teacher/assessments'));
            return;
        }

        $currentYear = AcademicYear::getCurrentYear();
        $currentTerm = AcademicYear::getCurrentTerm();

        $assessmentId = Assessment::create([
            'class_id'          => (int)$_POST['class_id'],
            'subject_id'        => (int)$_POST['subject_id'],
            'academic_year_id'  => $currentYear ? (int)$currentYear['id'] : 1,
            'term_id'           => $currentTerm ? (int)$currentTerm['id'] : 1,
            'title'             => trim($_POST['title']),
            'assessment_type'   => $_POST['assessment_type'] ?? 'Continuous Assessment',
            'max_marks'         => (float)($_POST['max_marks'] ?? 100),
            'weight_percentage' => (float)($_POST['weight_percentage'] ?? 100),
            'assessment_date'   => $_POST['assessment_date'],
            'created_by'        => (int)$user['id'],
        ]);

        Session::setFlash('success', 'Assessment created successfully. You can now enter student marks below.');
        Router::redirect(View::url("/teacher/assessments/marks/{$assessmentId}"));
    }

    /**
     * Gradebook Marks Entry View
     */
    public function marks(string $id): void
    {
        [$user] = $this->authorizeAssessments();
        $assessmentId = (int)$id;
        $assessment = Assessment::find($assessmentId);

        if (!$assessment) {
            Session::setFlash('danger', 'Assessment record not found.');
            Router::redirect(View::url('/teacher/assessments'));
            return;
        }

        $marksRoster = Assessment::getMarks($assessmentId);
        $gradingScales = GradingScale::all();

        View::render('teacher.assessments.marks', [
            'title'         => 'Grade Marks: ' . $assessment['title'] . ' | Elmwood School',
            'user'          => $user,
            'assessment'    => $assessment,
            'marksRoster'   => $marksRoster,
            'gradingScales' => $gradingScales,
        ], 'teacher');
    }

    /**
     * Save Marks Submission
     */
    public function saveMarks(string $id): void
    {
        [$user] = $this->authorizeAssessments();
        $assessmentId = (int)$id;
        $marks = $_POST['marks'] ?? [];

        if (empty($marks)) {
            Session::setFlash('warning', 'No mark entries were submitted.');
            Router::redirect(View::url("/teacher/assessments/marks/{$assessmentId}"));
            return;
        }

        try {
            Assessment::saveMarks($assessmentId, $marks, (int)$user['id']);
            Session::setFlash('success', 'Assessment marks and calculated letter grades saved successfully!');
            Router::redirect(View::url("/teacher/assessments/marks/{$assessmentId}"));
        } catch (\Throwable $e) {
            Session::setFlash('danger', 'Error saving marks: ' . $e->getMessage());
            Router::redirect(View::url("/teacher/assessments/marks/{$assessmentId}"));
        }
    }
}
