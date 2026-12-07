<?php
/**
 * Teacher Academic Results, Excel Import, Lead Teacher Permissions & Comments Controller
 * Enforces strict server-side RBAC for Lead Teachers, Teaching Assistants & Coordinators
 * Elmwood International School
 */

declare(strict_types=1);

namespace App\Controllers\Teacher;

use App\Helpers\Auth;
use App\Helpers\Database;
use App\Helpers\Router;
use App\Helpers\Session;
use App\Helpers\SpreadsheetHelper;
use App\Helpers\View;
use App\Models\AcademicComment;
use App\Models\AcademicResult;
use App\Models\AcademicYear;
use App\Models\ClassSubject;
use App\Models\ResultEntryPermission;
use App\Models\SchoolClass;
use App\Models\Subject;
use App\Models\Teacher;

class AcademicResultController
{
    private function getTeacherContext(): array
    {
        $user = Auth::user();
        $teacher = Teacher::findByUserId((int)$user['id']);
        if (!$teacher) {
            Session::setFlash('danger', 'Teacher profile not found.');
            Router::redirect(View::url('/teacher/dashboard'));
            exit;
        }
        $roleKey = Teacher::normalizeRole($teacher['primary_role'] ?? Auth::primaryRole());
        return [$user, $teacher, $roleKey];
    }

    /**
     * Authorize access to a specific (classId, subjectId, yearId, termId)
     * Returns ['allowed' => bool, 'can_review' => bool, 'can_submit' => bool, 'is_assistant' => bool]
     */
    private function authorizeSubjectScope(array $teacher, string $roleKey, int $classId, int $subjectId, int $yearId, int $termId): array
    {
        if (in_array($roleKey, ['principal', 'primary_coordinator', 'eyfs_head'], true)) {
            $scopedClasses = Teacher::getScopedClasses($teacher, $roleKey);
            $allowedIds = array_map(fn($c) => (int)$c['id'], $scopedClasses);
            if (in_array($classId, $allowedIds, true)) {
                return ['allowed' => true, 'can_review' => true, 'can_submit' => true, 'is_assistant' => false];
            }
            return ['allowed' => false, 'can_review' => false, 'can_submit' => false, 'is_assistant' => false];
        }

        if ($roleKey === 'lead_teacher') {
            $assigned = Database::fetchOne("
                SELECT * FROM teacher_subjects
                WHERE teacher_id = ? AND class_id = ? AND subject_id = ? AND academic_year_id = ? AND is_active = 1
                LIMIT 1
            ", [(int)$teacher['id'], $classId, $subjectId, $yearId]);

            if ($assigned || (int)($teacher['assigned_class_id'] ?? 0) === $classId) {
                $isLead = ($assigned && (int)$assigned['is_lead_teacher'] === 1) || ((int)($teacher['assigned_class_id'] ?? 0) === $classId);
                return ['allowed' => true, 'can_review' => $isLead, 'can_submit' => true, 'is_assistant' => false];
            }
            return ['allowed' => false, 'can_review' => false, 'can_submit' => false, 'is_assistant' => false];
        }

        // Teaching assistant: ONLY explicitly granted permissions for this exact (class, subject, year, term)
        $perm = ResultEntryPermission::hasPermission((int)$teacher['id'], $classId, $subjectId, $yearId, $termId);
        if ($perm) {
            return [
                'allowed'      => true,
                'can_review'   => false,
                'can_submit'   => (int)$perm['can_submit'] === 1,
                'is_assistant' => true,
            ];
        }

        return ['allowed' => false, 'can_review' => false, 'can_submit' => false, 'is_assistant' => true];
    }

    /**
     * Gather all class+subject pairs this user is permitted to work on
     */
    private function getAuthorizedPairs(array $teacher, string $roleKey, int $yearId, int $termId): array
    {
        if (in_array($roleKey, ['principal', 'primary_coordinator', 'eyfs_head'], true)) {
            $classes = Teacher::getScopedClasses($teacher, $roleKey);
            $cIds = array_map(fn($c) => (int)$c['id'], $classes);
            if (empty($cIds)) return [];
            $in = implode(',', $cIds);
            return Database::fetchAll("
                SELECT cs.class_id, cs.subject_id,
                       c.name as class_name, c.nickname as class_nickname,
                       s.name as subject_name, s.code as subject_code,
                       1 as can_review, 1 as can_submit,
                       COALESCE(rs.workflow_status, 'NOT_STARTED') as workflow_status
                FROM class_subjects cs
                JOIN classes c ON c.id = cs.class_id
                JOIN subjects s ON s.id = cs.subject_id
                LEFT JOIN result_submissions rs ON rs.class_id = cs.class_id AND rs.subject_id = cs.subject_id AND rs.academic_year_id = ? AND rs.term_id = ?
                WHERE cs.class_id IN ({$in}) AND cs.academic_year_id = ? AND cs.is_active = 1
                ORDER BY c.sort_order ASC, s.name ASC
            ", [$yearId, $termId, $yearId]);
        }

        if ($roleKey === 'lead_teacher') {
            $tid = (int)$teacher['id'];
            $assignedClassId = (int)($teacher['assigned_class_id'] ?? 0);
            return Database::fetchAll("
                SELECT DISTINCT cs.class_id, cs.subject_id,
                       c.name as class_name, c.nickname as class_nickname,
                       s.name as subject_name, s.code as subject_code,
                       MAX(CASE WHEN ts.is_lead_teacher = 1 OR c.id = ? THEN 1 ELSE 0 END) as can_review,
                       1 as can_submit,
                       COALESCE(rs.workflow_status, 'NOT_STARTED') as workflow_status
                FROM class_subjects cs
                JOIN classes c ON c.id = cs.class_id
                JOIN subjects s ON s.id = cs.subject_id
                LEFT JOIN teacher_subjects ts ON ts.class_id = cs.class_id AND ts.subject_id = cs.subject_id AND ts.academic_year_id = cs.academic_year_id AND ts.teacher_id = ? AND ts.is_active = 1
                LEFT JOIN result_submissions rs ON rs.class_id = cs.class_id AND rs.subject_id = cs.subject_id AND rs.academic_year_id = ? AND rs.term_id = ?
                WHERE cs.academic_year_id = ? AND cs.is_active = 1
                  AND (ts.id IS NOT NULL OR cs.lead_teacher_id = ? OR cs.class_id = ?)
                GROUP BY cs.class_id, cs.subject_id, c.name, c.nickname, s.name, s.code, rs.workflow_status
                ORDER BY c.sort_order ASC, s.name ASC
            ", [$assignedClassId, $tid, $yearId, $termId, $yearId, $tid, $assignedClassId]);
        }

        // Teaching assistant: strict ResultEntryPermission lookup
        return Database::fetchAll("
            SELECT rep.class_id, rep.subject_id,
                   c.name as class_name, c.nickname as class_nickname,
                   s.name as subject_name, s.code as subject_code,
                   0 as can_review, rep.can_submit,
                   COALESCE(rs.workflow_status, 'NOT_STARTED') as workflow_status
            FROM result_entry_permissions rep
            JOIN classes c ON c.id = rep.class_id
            JOIN subjects s ON s.id = rep.subject_id
            LEFT JOIN result_submissions rs ON rs.class_id = rep.class_id AND rs.subject_id = rep.subject_id AND rs.academic_year_id = ? AND rs.term_id = ?
            WHERE rep.assistant_teacher_id = ? AND rep.academic_year_id = ? AND rep.term_id = ? AND rep.status = 'Active'
            ORDER BY c.sort_order ASC, s.name ASC
        ", [$yearId, $termId, (int)$teacher['id'], $yearId, $termId]);
    }

    /**
     * Teacher Result Entry Hub & Spreadsheet Workspace
     */
    public function index(): void
    {
        [$user, $teacher, $roleKey] = $this->getTeacherContext();

        $years = AcademicYear::all();
        $currentYear = AcademicYear::getCurrentYear();
        $currentTerm = AcademicYear::getCurrentTerm();

        $yearId = !empty($_GET['academic_year_id']) ? (int)$_GET['academic_year_id'] : ($currentYear ? (int)$currentYear['id'] : 1);
        $terms = AcademicYear::getTerms($yearId);
        $termId = !empty($_GET['term_id']) ? (int)$_GET['term_id'] : ($currentTerm && (int)$currentTerm['academic_year_id'] === $yearId ? (int)$currentTerm['id'] : (int)($terms[0]['id'] ?? 1));

        $authorizedPairs = $this->getAuthorizedPairs($teacher, $roleKey, $yearId, $termId);

        $selectedClassId = isset($_GET['class_id']) ? (int)$_GET['class_id'] : (int)($authorizedPairs[0]['class_id'] ?? 0);
        $selectedSubjectId = isset($_GET['subject_id']) ? (int)$_GET['subject_id'] : (int)($authorizedPairs[0]['subject_id'] ?? 0);

        $scope = ['allowed' => false, 'can_review' => false, 'can_submit' => false, 'is_assistant' => ($roleKey === 'teaching_assistant')];
        $roster = null;
        $correctionRequests = [];

        if ($selectedClassId > 0 && $selectedSubjectId > 0) {
            $scope = $this->authorizeSubjectScope($teacher, $roleKey, $selectedClassId, $selectedSubjectId, $yearId, $termId);
            if (!$scope['allowed']) {
                Session::setFlash('danger', 'Access Denied: You do not have permission to access results for that class and subject.');
                Router::redirect(View::url('/teacher/results'));
                return;
            }
            $roster = AcademicResult::getEntryRoster($selectedClassId, $selectedSubjectId, $yearId, $termId);
            $correctionRequests = Database::fetchAll("
                SELECT rcr.*, st.first_name as student_first, st.last_name as student_last, st.student_id as student_code
                FROM result_correction_requests rcr
                JOIN students st ON st.id = rcr.student_id
                WHERE rcr.class_id = ? AND rcr.subject_id = ? AND rcr.academic_year_id = ? AND rcr.term_id = ?
                ORDER BY rcr.created_at DESC
            ", [$selectedClassId, $selectedSubjectId, $yearId, $termId]);
        }

        $importPreview = Session::get('academic_import_preview');
        Session::remove('academic_import_preview');

        View::render('teacher.results.index', [
            'title'              => 'Result Entry & Submission Portal | Elmwood School',
            'user'               => $user,
            'teacher'            => $teacher,
            'roleKey'            => $roleKey,
            'years'              => $years,
            'terms'              => $terms,
            'yearId'             => $yearId,
            'termId'             => $termId,
            'authorizedPairs'    => $authorizedPairs,
            'selectedClassId'    => $selectedClassId,
            'selectedSubjectId'  => $selectedSubjectId,
            'scope'              => $scope,
            'roster'             => $roster,
            'correctionRequests' => $correctionRequests,
            'importPreview'      => $importPreview,
        ], 'teacher');
    }

    /**
     * Save Draft or Submit Results
     */
    public function saveMarks(): void
    {
        [$user, $teacher, $roleKey] = $this->getTeacherContext();

        $classId = (int)($_POST['class_id'] ?? 0);
        $subjectId = (int)($_POST['subject_id'] ?? 0);
        $yearId = (int)($_POST['academic_year_id'] ?? 1);
        $termId = (int)($_POST['term_id'] ?? 1);
        $submitAction = ($_POST['submit_mode'] ?? 'draft') === 'submit';

        $scope = $this->authorizeSubjectScope($teacher, $roleKey, $classId, $subjectId, $yearId, $termId);
        if (!$scope['allowed']) {
            Session::setFlash('danger', 'Unauthorized: You do not have permission to enter marks for this class/subject.');
            Router::redirect(View::url('/teacher/results'));
            return;
        }
        if ($submitAction && !$scope['can_submit']) {
            Session::setFlash('danger', 'You only have draft-entry permission and cannot finalize submission.');
            Router::redirect(View::url("/teacher/results?class_id={$classId}&subject_id={$subjectId}&academic_year_id={$yearId}&term_id={$termId}"));
            return;
        }

        $marks = $_POST['marks'] ?? [];
        $remarks = $_POST['remarks'] ?? [];

        $res = AcademicResult::saveMarks($classId, $subjectId, $yearId, $termId, $marks, $remarks, (int)$user['id'], $roleKey, $submitAction);
        if ($res['success']) {
            $msg = $submitAction
                ? "Results submitted successfully ({$res['saved_count']} students). Status: {$res['status']}."
                : "Draft saved safely for {$res['saved_count']} student(s) with automatic weighted totals and grades.";
            Session::setFlash('success', $msg);
        } else {
            Session::setFlash('danger', $res['message']);
        }

        Router::redirect(View::url("/teacher/results?class_id={$classId}&subject_id={$subjectId}&academic_year_id={$yearId}&term_id={$termId}"));
    }

    /**
     * Lead Teacher Review Action (Approve for Admin Review OR Return to Assistant)
     */
    public function leadReview(): void
    {
        [$user, $teacher, $roleKey] = $this->getTeacherContext();

        if ($roleKey === 'teaching_assistant') {
            Session::setFlash('danger', 'Teaching assistants cannot review or approve results.');
            Router::redirect(View::url('/teacher/results'));
            return;
        }

        $subId = (int)($_POST['submission_id'] ?? 0);
        $action = trim((string)($_POST['action'] ?? ''));
        $comment = !empty($_POST['comment']) ? trim((string)$_POST['comment']) : null;

        $sub = Database::fetchOne("SELECT * FROM result_submissions WHERE id = ?", [$subId]);
        if (!$sub) {
            Session::setFlash('danger', 'Submission not found.');
            Router::redirect(View::url('/teacher/results'));
            return;
        }

        $scope = $this->authorizeSubjectScope($teacher, $roleKey, (int)$sub['class_id'], (int)$sub['subject_id'], (int)$sub['academic_year_id'], (int)$sub['term_id']);
        if (!$scope['can_review']) {
            Session::setFlash('danger', 'Only an assigned Lead Teacher or Coordinator may perform result review.');
            Router::redirect(View::url('/teacher/results'));
            return;
        }

        $allowedAction = in_array($action, ['lead_approve', 'return'], true) ? $action : 'lead_approve';
        $res = AcademicResult::transitionWorkflow($subId, $allowedAction, (int)$user['id'], $roleKey, $comment);
        Session::setFlash($res['success'] ? 'success' : 'danger', $res['success'] ? 'Result review decision recorded.' : $res['message']);
        Router::redirect(View::url("/teacher/results?class_id={$sub['class_id']}&subject_id={$sub['subject_id']}&academic_year_id={$sub['academic_year_id']}&term_id={$sub['term_id']}"));
    }

    /**
     * Download Pre-filled Excel CSV Template matching active components
     */
    public function downloadTemplate(): void
    {
        [$user, $teacher, $roleKey] = $this->getTeacherContext();
        $classId = (int)($_GET['class_id'] ?? 0);
        $subjectId = (int)($_GET['subject_id'] ?? 0);
        $yearId = (int)($_GET['academic_year_id'] ?? 1);
        $termId = (int)($_GET['term_id'] ?? 1);

        $scope = $this->authorizeSubjectScope($teacher, $roleKey, $classId, $subjectId, $yearId, $termId);
        if (!$scope['allowed']) {
            Session::setFlash('danger', 'Unauthorized class/subject export.');
            Router::redirect(View::url('/teacher/results'));
            return;
        }

        $roster = AcademicResult::getEntryRoster($classId, $subjectId, $yearId, $termId);
        $headers = ['Student ID', 'Student Name'];
        foreach ($roster['components'] as $c) {
            $headers[] = $c['name'];
        }

        $rows = [];
        foreach ($roster['students'] as $st) {
            $row = [$st['student_code'], $st['first_name'] . ' ' . $st['last_name']];
            foreach ($roster['components'] as $c) {
                $cid = (int)$c['id'];
                $row[] = $st['scores'][$cid]['raw_score'] ?? '';
            }
            $rows[] = $row;
        }

        $cls = SchoolClass::find($classId);
        $sub = Subject::find($subjectId);
        $fname = 'Elmwood_Marks_Template_' . preg_replace('/[^A-Za-z0-9_-]/', '_', ($cls['name'] ?? 'Class') . '_' . ($sub['code'] ?? 'SUB')) . '.csv';
        SpreadsheetHelper::downloadCsv($fname, $headers, $rows);
    }

    /**
     * Parse & Preview Uploaded Excel (.xlsx / .csv) Marks
     */
    public function previewImport(): void
    {
        [$user, $teacher, $roleKey] = $this->getTeacherContext();
        $classId = (int)($_POST['class_id'] ?? 0);
        $subjectId = (int)($_POST['subject_id'] ?? 0);
        $yearId = (int)($_POST['academic_year_id'] ?? 1);
        $termId = (int)($_POST['term_id'] ?? 1);

        $scope = $this->authorizeSubjectScope($teacher, $roleKey, $classId, $subjectId, $yearId, $termId);
        if (!$scope['allowed']) {
            Session::setFlash('danger', 'Unauthorized import attempt.');
            Router::redirect(View::url('/teacher/results'));
            return;
        }

        if (empty($_FILES['marks_file']['tmp_name']) || $_FILES['marks_file']['error'] !== UPLOAD_ERR_OK) {
            Session::setFlash('danger', 'Please select a valid .xlsx or .csv file to upload.');
            Router::redirect(View::url("/teacher/results?class_id={$classId}&subject_id={$subjectId}&academic_year_id={$yearId}&term_id={$termId}"));
            return;
        }

        $parsed = SpreadsheetHelper::parseUploadedFile($_FILES['marks_file']['tmp_name'], $_FILES['marks_file']['name']);
        if (!$parsed['success']) {
            Session::setFlash('danger', $parsed['message']);
            Router::redirect(View::url("/teacher/results?class_id={$classId}&subject_id={$subjectId}&academic_year_id={$yearId}&term_id={$termId}"));
            return;
        }

        $validation = AcademicResult::validateSpreadsheetImport($classId, $subjectId, $yearId, $termId, $parsed['rows']);
        if (!$validation['success']) {
            Session::setFlash('danger', $validation['message']);
            Router::redirect(View::url("/teacher/results?class_id={$classId}&subject_id={$subjectId}&academic_year_id={$yearId}&term_id={$termId}"));
            return;
        }

        $validation['class_id'] = $classId;
        $validation['subject_id'] = $subjectId;
        $validation['academic_year_id'] = $yearId;
        $validation['term_id'] = $termId;
        Session::set('academic_import_preview', $validation);

        if ($validation['error_count'] > 0) {
            Session::setFlash('warning', "Import preview checked: {$validation['valid_count']} valid row(s), {$validation['error_count']} row(s) with errors. Review carefully before saving.");
        } else {
            Session::setFlash('info', "All {$validation['valid_count']} spreadsheet rows passed validation! Click 'Confirm & Save Imported Marks' below.");
        }

        Router::redirect(View::url("/teacher/results?class_id={$classId}&subject_id={$subjectId}&academic_year_id={$yearId}&term_id={$termId}"));
    }

    /**
     * Confirm & Save Validated Excel Marks
     */
    public function commitImport(): void
    {
        [$user, $teacher, $roleKey] = $this->getTeacherContext();
        $classId = (int)($_POST['class_id'] ?? 0);
        $subjectId = (int)($_POST['subject_id'] ?? 0);
        $yearId = (int)($_POST['academic_year_id'] ?? 1);
        $termId = (int)($_POST['term_id'] ?? 1);

        $scope = $this->authorizeSubjectScope($teacher, $roleKey, $classId, $subjectId, $yearId, $termId);
        if (!$scope['allowed']) {
            Session::setFlash('danger', 'Unauthorized import confirmation.');
            Router::redirect(View::url('/teacher/results'));
            return;
        }

        $marksJson = $_POST['valid_marks_json'] ?? '';
        $marksMap = json_decode((string)$marksJson, true);
        if (!is_array($marksMap) || empty($marksMap)) {
            Session::setFlash('danger', 'No valid marks payload to import.');
            Router::redirect(View::url("/teacher/results?class_id={$classId}&subject_id={$subjectId}&academic_year_id={$yearId}&term_id={$termId}"));
            return;
        }

        $res = AcademicResult::saveMarks($classId, $subjectId, $yearId, $termId, $marksMap, [], (int)$user['id'], $roleKey, false);
        Session::setFlash($res['success'] ? 'success' : 'danger', $res['success'] ? "Imported and saved draft marks for {$res['saved_count']} student(s)!" : $res['message']);
        Router::redirect(View::url("/teacher/results?class_id={$classId}&subject_id={$subjectId}&academic_year_id={$yearId}&term_id={$termId}"));
    }

    /**
     * Request Correction for Locked / Approved Score
     */
    public function requestCorrection(): void
    {
        [$user, $teacher, $roleKey] = $this->getTeacherContext();
        $resultId = (int)($_POST['subject_result_id'] ?? 0);
        $resRow = Database::fetchOne("SELECT * FROM student_subject_results WHERE id = ?", [$resultId]);

        if (!$resRow) {
            Session::setFlash('danger', 'Result record not found.');
            Router::redirect(View::url('/teacher/results'));
            return;
        }

        $scope = $this->authorizeSubjectScope($teacher, $roleKey, (int)$resRow['class_id'], (int)$resRow['subject_id'], (int)$resRow['academic_year_id'], (int)$resRow['term_id']);
        if (!$scope['allowed']) {
            Session::setFlash('danger', 'Unauthorized correction request.');
            Router::redirect(View::url('/teacher/results'));
            return;
        }

        $res = AcademicResult::createCorrectionRequest([
            'subject_result_id'    => $resultId,
            'component_id'         => (int)($_POST['component_id'] ?? 0),
            'requested_raw_score'  => (float)($_POST['requested_raw_score'] ?? 0),
            'reason'               => $_POST['reason'] ?? '',
            'requested_by_user_id' => (int)$user['id'],
        ]);

        Session::setFlash($res['success'] ? 'success' : 'danger', $res['success'] ? "Correction request {$res['request_code']} submitted for review." : $res['message']);
        Router::redirect(View::url("/teacher/results?class_id={$resRow['class_id']}&subject_id={$resRow['subject_id']}&academic_year_id={$resRow['academic_year_id']}&term_id={$resRow['term_id']}"));
    }

    /**
     * Lead Teacher endorses or rejects a Teaching Assistant's correction request
     */
    public function reviewCorrection(): void
    {
        [$user, $teacher, $roleKey] = $this->getTeacherContext();
        if ($roleKey === 'teaching_assistant') {
            Session::setFlash('danger', 'Teaching assistants cannot review correction requests.');
            Router::redirect(View::url('/teacher/results'));
            return;
        }
        $reqId = (int)($_POST['request_id'] ?? 0);
        $decision = ($_POST['decision'] ?? '') === 'reject' ? 'reject' : 'lead_endorse';
        $res = AcademicResult::processCorrectionRequest($reqId, $decision, (int)$user['id'], $roleKey, $_POST['notes'] ?? null);
        Session::setFlash($res['success'] ? 'success' : 'danger', $res['success'] ? 'Correction request forwarded for admin approval.' : $res['message']);
        Router::redirect($_SERVER['HTTP_REFERER'] ?? View::url('/teacher/results'));
    }

    // =========================================================================
    // LEAD TEACHER PERMISSION MANAGEMENT (FOR TEACHING ASSISTANTS)
    // =========================================================================
    public function leadPermissions(): void
    {
        [$user, $teacher, $roleKey] = $this->getTeacherContext();

        if (!in_array($roleKey, ['lead_teacher', 'principal', 'primary_coordinator', 'eyfs_head'], true)) {
            Session::setFlash('danger', 'Only Lead Teachers and Coordinators can manage Teaching Assistant permissions.');
            Router::redirect(View::url('/teacher/dashboard'));
            return;
        }

        $years = AcademicYear::all();
        $currentYear = AcademicYear::getCurrentYear();
        $currentTerm = AcademicYear::getCurrentTerm();
        $yearId = !empty($_GET['academic_year_id']) ? (int)$_GET['academic_year_id'] : ($currentYear ? (int)$currentYear['id'] : 1);
        $terms = AcademicYear::getTerms($yearId);
        $termId = !empty($_GET['term_id']) ? (int)$_GET['term_id'] : ($currentTerm ? (int)$currentTerm['id'] : (int)($terms[0]['id'] ?? 1));

        $scopedClasses = Teacher::getScopedClasses($teacher, $roleKey);
        $classIds = array_map(fn($c) => (int)$c['id'], $scopedClasses);

        $permissions = !empty($classIds)
            ? ResultEntryPermission::listManagedPermissions(['class_ids' => $classIds, 'academic_year_id' => $yearId, 'term_id' => $termId])
            : [];

        $assistants = ResultEntryPermission::getTeachingAssistants();
        $authorizedPairs = $this->getAuthorizedPairs($teacher, $roleKey, $yearId, $termId);

        View::render('teacher.results.permissions', [
            'title'           => 'Lead Teacher Result Entry Permissions | Elmwood School',
            'user'            => $user,
            'teacher'         => $teacher,
            'roleKey'         => $roleKey,
            'years'           => $years,
            'terms'           => $terms,
            'yearId'          => $yearId,
            'termId'          => $termId,
            'scopedClasses'   => $scopedClasses,
            'authorizedPairs' => $authorizedPairs,
            'assistants'      => $assistants,
            'permissions'     => $permissions,
        ], 'teacher');
    }

    public function grantPermission(): void
    {
        [$user, $teacher, $roleKey] = $this->getTeacherContext();
        if (!in_array($roleKey, ['lead_teacher', 'principal', 'primary_coordinator', 'eyfs_head'], true)) {
            Session::setFlash('danger', 'Access denied.');
            Router::redirect(View::url('/teacher/dashboard'));
            return;
        }

        $classId = (int)($_POST['class_id'] ?? 0);
        $subjectId = (int)($_POST['subject_id'] ?? 0);
        $yearId = (int)($_POST['academic_year_id'] ?? 1);
        $termId = (int)($_POST['term_id'] ?? 1);

        // Verify this Lead Teacher actually manages that exact class & subject
        $scope = $this->authorizeSubjectScope($teacher, $roleKey, $classId, $subjectId, $yearId, $termId);
        if (!$scope['can_review']) {
            Session::setFlash('danger', 'You can only grant permissions for classes and subjects where you are assigned as Lead Teacher.');
            Router::redirect(View::url('/teacher/lead-permissions'));
            return;
        }

        $res = ResultEntryPermission::grant([
            'assistant_teacher_id'  => (int)($_POST['assistant_teacher_id'] ?? 0),
            'granted_by_teacher_id' => (int)$teacher['id'],
            'granted_by_user_id'    => (int)$user['id'],
            'class_id'              => $classId,
            'subject_id'            => $subjectId,
            'academic_year_id'      => $yearId,
            'term_id'               => $termId,
            'can_enter_draft'       => 1,
            'can_submit'            => !empty($_POST['can_submit']) ? 1 : 0,
            'notes'                 => $_POST['notes'] ?? '',
        ]);

        Session::setFlash($res['success'] ? 'success' : 'danger', $res['success'] ? 'Teaching assistant result-entry permission granted and logged.' : $res['message']);
        Router::redirect(View::url("/teacher/lead-permissions?academic_year_id={$yearId}&term_id={$termId}"));
    }

    public function revokePermission(string $id): void
    {
        [$user, $teacher, $roleKey] = $this->getTeacherContext();
        if (!in_array($roleKey, ['lead_teacher', 'principal', 'primary_coordinator', 'eyfs_head'], true)) {
            Session::setFlash('danger', 'Access denied.');
            Router::redirect(View::url('/teacher/dashboard'));
            return;
        }

        ResultEntryPermission::revoke((int)$id, (int)$user['id'], $_POST['reason'] ?? 'Revoked by Lead Teacher');
        Session::setFlash('info', 'Teaching assistant permission revoked.');
        Router::redirect($_SERVER['HTTP_REFERER'] ?? View::url('/teacher/lead-permissions'));
    }

    // =========================================================================
    // STUDENT DEVELOPMENT COMMENTS INTERFACE
    // =========================================================================
    public function comments(): void
    {
        [$user, $teacher, $roleKey] = $this->getTeacherContext();
        if ($roleKey === 'teaching_assistant') {
            Session::setFlash('danger', 'Teaching assistants do not manage term development comments.');
            Router::redirect(View::url('/teacher/dashboard'));
            return;
        }

        $years = AcademicYear::all();
        $currentYear = AcademicYear::getCurrentYear();
        $currentTerm = AcademicYear::getCurrentTerm();
        $yearId = !empty($_GET['academic_year_id']) ? (int)$_GET['academic_year_id'] : ($currentYear ? (int)$currentYear['id'] : 1);
        $terms = AcademicYear::getTerms($yearId);
        $termId = !empty($_GET['term_id']) ? (int)$_GET['term_id'] : ($currentTerm ? (int)$currentTerm['id'] : (int)($terms[0]['id'] ?? 1));

        $scopedClasses = Teacher::getScopedClasses($teacher, $roleKey);
        $selectedClassId = isset($_GET['class_id']) ? (int)$_GET['class_id'] : (int)($scopedClasses[0]['id'] ?? 0);

        $students = [];
        if ($selectedClassId > 0) {
            $students = Database::fetchAll("
                SELECT st.id, st.student_id as student_code, st.first_name, st.last_name,
                       sac.academic_performance_comment, sac.strengths, sac.areas_requiring_improvement,
                       sac.behaviour_conduct, sac.attitude, sac.participation,
                       sac.attendance_observations, sac.recommendations, sac.promotion_status, sac.headteacher_comment
                FROM students st
                LEFT JOIN student_academic_comments sac
                       ON sac.student_id = st.id AND sac.academic_year_id = ? AND sac.term_id = ?
                WHERE st.current_class_id = ? AND st.status = 'Active'
                ORDER BY st.first_name ASC, st.last_name ASC
            ", [$yearId, $termId, $selectedClassId]);
        }

        View::render('teacher.results.comments', [
            'title'            => 'Student Comments & Development | Elmwood School',
            'user'             => $user,
            'teacher'          => $teacher,
            'roleKey'          => $roleKey,
            'years'            => $years,
            'terms'            => $terms,
            'yearId'           => $yearId,
            'termId'           => $termId,
            'scopedClasses'    => $scopedClasses,
            'selectedClassId'  => $selectedClassId,
            'students'         => $students,
            'preparedBank'     => AcademicComment::PREPARED_COMMENTS,
            'conductOptions'   => AcademicComment::CONDUCT_OPTIONS,
            'attitudeOptions'  => AcademicComment::ATTITUDE_OPTIONS,
            'promotionOptions' => AcademicComment::PROMOTION_OPTIONS,
        ], 'teacher');
    }

    public function saveComments(): void
    {
        [$user, $teacher, $roleKey] = $this->getTeacherContext();
        $studentId = (int)($_POST['student_id'] ?? 0);
        $classId = (int)($_POST['class_id'] ?? 0);
        $yearId = (int)($_POST['academic_year_id'] ?? 1);
        $termId = (int)($_POST['term_id'] ?? 1);

        $scopedClasses = Teacher::getScopedClasses($teacher, $roleKey);
        $allowedIds = array_map(fn($c) => (int)$c['id'], $scopedClasses);
        if (!in_array($classId, $allowedIds, true)) {
            Session::setFlash('danger', 'Unauthorized class comment update.');
            Router::redirect(View::url('/teacher/comments'));
            return;
        }

        AcademicComment::save($studentId, $classId, $yearId, $termId, $_POST, (int)$user['id']);
        Session::setFlash('success', 'Student development comments saved.');
        Router::redirect(View::url("/teacher/comments?class_id={$classId}&academic_year_id={$yearId}&term_id={$termId}"));
    }
}
