<?php
/**
 * Teacher Student Academic Records Controller
 * Provides role-scoped access to student academic records, marks, attendance, and learning work
 * Elmwood International School
 */

declare(strict_types=1);

namespace App\Controllers\Teacher;

use App\Helpers\Auth;
use App\Helpers\Database;
use App\Helpers\Router;
use App\Helpers\Session;
use App\Helpers\View;
use App\Models\AcademicYear;
use App\Models\Assignment;
use App\Models\LearningMaterial;
use App\Models\Teacher;

class StudentRecordsController
{
    private function authorize(): array
    {
        $user = Auth::user();
        $teacher = Teacher::findByUserId((int)$user['id']);
        if (!$teacher) {
            Session::setFlash('danger', 'Teacher profile not found.');
            Router::redirect(View::url('/teacher/dashboard'));
            exit;
        }
        $roleKey = Teacher::normalizeRole($teacher['primary_role'] ?? Auth::primaryRole());
        if (!Teacher::canAccessFeature($roleKey, 'academic_records')) {
            Session::setFlash('danger', 'Your role does not have access to student academic records.');
            Router::redirect(View::url('/teacher/dashboard'));
            exit;
        }
        return [$user, $teacher, $roleKey];
    }

    /**
     * Scoped Student Academic Directory
     */
    public function index(): void
    {
        [$user, $teacher, $roleKey] = $this->authorize();
        $scopedClasses = Teacher::getScopedClasses($teacher, $roleKey);
        $scopedClassIds = array_map(fn($c) => (int)$c['id'], $scopedClasses);

        $search = trim((string)($_GET['search'] ?? ''));
        $classFilter = isset($_GET['class_id']) ? (int)$_GET['class_id'] : 0;

        $students = [];
        if (!empty($scopedClassIds)) {
            $targetIds = ($classFilter > 0 && in_array($classFilter, $scopedClassIds, true))
                ? [$classFilter]
                : $scopedClassIds;

            $inClause = implode(',', array_map('intval', $targetIds));
            $params = [];
            $searchSql = '';
            if ($search !== '') {
                $term = '%' . $search . '%';
                $searchSql = "AND (s.first_name LIKE ? OR s.last_name LIKE ? OR s.student_id LIKE ? OR CONCAT(s.first_name, ' ', s.last_name) LIKE ?)";
                $params = [$term, $term, $term, $term];
            }

            $currentTerm = AcademicYear::getCurrentTerm();
            $termId = $currentTerm ? (int)$currentTerm['id'] : 0;

            $students = Database::fetchAll("
                SELECT s.*, c.name as class_name, c.nickname as class_nickname, d.name as department_name,
                       (SELECT COUNT(*) FROM examination_results er WHERE er.student_id = s.id) as exams_count,
                       (SELECT ROUND(AVG(CASE WHEN er.marks_obtained IS NOT NULL THEN (er.marks_obtained / NULLIF(a.max_marks, 0)) * 100 END), 1)
                        FROM examination_results er
                        JOIN assessments a ON a.id = er.assessment_id
                        WHERE er.student_id = s.id) as avg_score_pct,
                       (SELECT rc.id FROM report_cards rc WHERE rc.student_id = s.id AND rc.term_id = {$termId} LIMIT 1) as term_report_id,
                       (SELECT rc.is_approved FROM report_cards rc WHERE rc.student_id = s.id AND rc.term_id = {$termId} LIMIT 1) as term_report_approved,
                       (SELECT COUNT(*) FROM attendance att WHERE att.student_id = s.id AND att.status = 'Present') as present_days,
                       (SELECT COUNT(*) FROM attendance att WHERE att.student_id = s.id) as total_attendance_days
                FROM students s
                JOIN classes c ON c.id = s.current_class_id
                JOIN departments d ON d.id = s.department_id
                WHERE s.status = 'Active' AND s.current_class_id IN ({$inClause}) {$searchSql}
                ORDER BY c.sort_order ASC, s.first_name ASC, s.last_name ASC
            ", $params);
        }

        View::render('teacher.students.index', [
            'title'         => 'Student Academic Records | Elmwood School',
            'user'          => $user,
            'teacher'       => $teacher,
            'roleKey'       => $roleKey,
            'roleLabel'     => Teacher::getRoleLabel($roleKey),
            'scopedClasses' => $scopedClasses,
            'students'      => $students,
            'search'        => $search,
            'classFilter'   => $classFilter,
        ], 'teacher');
    }

    /**
     * Detailed Student Academic Record & Work View
     */
    public function view(string $id): void
    {
        [$user, $teacher, $roleKey] = $this->authorize();
        $studentId = (int)$id;
        $scopedClasses = Teacher::getScopedClasses($teacher, $roleKey);
        $scopedClassIds = array_map(fn($c) => (int)$c['id'], $scopedClasses);

        $student = Database::fetchOne("
            SELECT s.*, c.name as class_name, c.nickname as class_nickname,
                   d.name as department_name, y.name as academic_year_name
            FROM students s
            JOIN classes c ON c.id = s.current_class_id
            JOIN departments d ON d.id = s.department_id
            LEFT JOIN academic_years y ON y.id = s.academic_year_id
            WHERE s.id = ?
        ", [$studentId]);

        if (!$student || !in_array((int)$student['current_class_id'], $scopedClassIds, true)) {
            Session::setFlash('danger', 'Student not found or outside your role scope.');
            Router::redirect(View::url('/teacher/students'));
            return;
        }

        $examResults = Database::fetchAll("
            SELECT er.*, a.title as assessment_title, a.assessment_type, a.max_marks, a.assessment_date,
                   sub.name as subject_name, sub.code as subject_code
            FROM examination_results er
            JOIN assessments a ON a.id = er.assessment_id
            JOIN subjects sub ON sub.id = a.subject_id
            WHERE er.student_id = ?
            ORDER BY a.assessment_date DESC, er.id DESC
        ", [$studentId]);

        $reportCards = Database::fetchAll("
            SELECT rc.*, t.name as term_name, y.name as year_name
            FROM report_cards rc
            JOIN academic_terms t ON t.id = rc.term_id
            JOIN academic_years y ON y.id = rc.academic_year_id
            WHERE rc.student_id = ?
            ORDER BY rc.id DESC
        ", [$studentId]);

        $attendanceSummary = Database::fetchOne("
            SELECT COUNT(*) as total_days,
                   SUM(CASE WHEN status = 'Present' THEN 1 ELSE 0 END) as present_days,
                   SUM(CASE WHEN status = 'Absent' THEN 1 ELSE 0 END) as absent_days,
                   SUM(CASE WHEN status = 'Late' THEN 1 ELSE 0 END) as late_days
            FROM attendance
            WHERE student_id = ?
        ", [$studentId]);

        $assignments = Assignment::forClass((int)$student['current_class_id']);
        $materials = LearningMaterial::forClass((int)$student['current_class_id']);

        $todayDropOff = Database::fetchOne("
            SELECT * FROM student_drop_offs WHERE student_id = ? AND school_date = CURDATE() LIMIT 1
        ", [$studentId]);
        $todayPickup = Database::fetchOne("
            SELECT pr.*, app.full_name as person_name, app.relationship as person_relation
            FROM pickup_requests pr
            LEFT JOIN authorised_pickup_persons app ON app.id = pr.pickup_person_id
            WHERE pr.student_id = ? AND pr.pickup_date = CURDATE()
            ORDER BY pr.id DESC LIMIT 1
        ", [$studentId]);

        View::render('teacher.students.view', [
            'title'             => "Academic Record: {$student['first_name']} {$student['last_name']} | Elmwood School",
            'user'              => $user,
            'teacher'           => $teacher,
            'roleKey'           => $roleKey,
            'roleLabel'         => Teacher::getRoleLabel($roleKey),
            'canApprove'        => Teacher::canAccessFeature($roleKey, 'approve_reports'),
            'canPublish'        => Teacher::canAccessFeature($roleKey, 'publish_reports'),
            'student'           => $student,
            'examResults'       => $examResults,
            'reportCards'       => $reportCards,
            'attendanceSummary' => $attendanceSummary,
            'assignments'       => $assignments,
            'materials'         => $materials,
            'todayDropOff'      => $todayDropOff,
            'todayPickup'       => $todayPickup,
        ], 'teacher');
    }
}
