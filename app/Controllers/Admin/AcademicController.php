<?php
/**
 * Admin Academic Management Controller
 * Unified Backend for Academic Dashboard, Subjects, Class Assignments, Assessment Config,
 * Grading Scales, Teacher Assignments, Permissions, Results, Approvals, Report Cards, Reports & Audit Logs
 * Elmwood International School
 */

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Helpers\AcademicPdfGenerator;
use App\Helpers\Auth;
use App\Helpers\Database;
use App\Helpers\Router;
use App\Helpers\Session;
use App\Helpers\SpreadsheetHelper;
use App\Helpers\View;
use App\Models\AcademicAnalytics;
use App\Models\AcademicAuditLog;
use App\Models\AcademicResult;
use App\Models\AcademicYear;
use App\Models\AssessmentStructure;
use App\Models\ClassSubject;
use App\Models\Department;
use App\Models\GradingScale;
use App\Models\ReportCard;
use App\Models\ReportCardSetting;
use App\Models\ResultEntryPermission;
use App\Models\SchoolClass;
use App\Models\Student;
use App\Models\Subject;
use App\Models\Teacher;

class AcademicController
{
    private function getContext(): array
    {
        $years = AcademicYear::all();
        $currentYear = AcademicYear::getCurrentYear();
        $currentTerm = AcademicYear::getCurrentTerm();

        $yearId = !empty($_GET['academic_year_id'])
            ? (int)$_GET['academic_year_id']
            : (!empty($_POST['academic_year_id']) ? (int)$_POST['academic_year_id'] : ($currentYear ? (int)$currentYear['id'] : 1));

        $terms = AcademicYear::getTerms($yearId);
        $termId = !empty($_GET['term_id'])
            ? (int)$_GET['term_id']
            : (!empty($_POST['term_id']) ? (int)$_POST['term_id'] : ($currentTerm && (int)$currentTerm['academic_year_id'] === $yearId
                ? (int)$currentTerm['id']
                : (!empty($terms) ? (int)$terms[0]['id'] : 1)));

        return [
            'years'       => $years,
            'terms'       => $terms,
            'currentYear' => $currentYear,
            'currentTerm' => $currentTerm,
            'yearId'      => $yearId,
            'termId'      => $termId,
            'departments' => Department::all(),
            'classes'     => SchoolClass::all(true),
        ];
    }

    // =========================================================================
    // 1. ACADEMIC DASHBOARD
    // =========================================================================
    public function dashboard(): void
    {
        $ctx = $this->getContext();
        $deptId = !empty($_GET['department_id']) ? (int)$_GET['department_id'] : null;
        $classId = !empty($_GET['class_id']) ? (int)$_GET['class_id'] : null;
        $subjectId = !empty($_GET['subject_id']) ? (int)$_GET['subject_id'] : null;

        $analytics = AcademicAnalytics::getDashboardData([
            'academic_year_id' => $ctx['yearId'],
            'term_id'          => $ctx['termId'],
            'department_id'    => $deptId,
            'class_id'         => $classId,
            'subject_id'       => $subjectId,
        ]);

        $subjects = Subject::all(['academic_year_id' => $ctx['yearId']]);

        View::render('admin.academic.dashboard', array_merge($ctx, [
            'title'     => 'Academic Management Dashboard | Elmwood Admin',
            'analytics' => $analytics,
            'subjects'  => $subjects,
            'deptId'    => $deptId,
            'classId'   => $classId,
            'subjectId' => $subjectId,
        ]), 'admin');
    }

    // =========================================================================
    // 2. SUBJECTS MANAGEMENT
    // =========================================================================
    public function subjects(): void
    {
        $ctx = $this->getContext();
        $filters = [
            'search'           => $_GET['search'] ?? '',
            'department_id'    => $_GET['department_id'] ?? '',
            'category'         => $_GET['category'] ?? '',
            'status'           => $_GET['status'] ?? '',
            'archived'         => $_GET['archived'] ?? '0',
            'academic_year_id' => $ctx['yearId'],
        ];
        $subjects = Subject::all($filters);
        $teachers = Teacher::all();

        View::render('admin.academic.subjects', array_merge($ctx, [
            'title'      => 'Subjects Management | Elmwood Admin',
            'subjects'   => $subjects,
            'teachers'   => $teachers,
            'categories' => Subject::CATEGORIES,
            'filters'    => $filters,
        ]), 'admin');
    }

    public function storeSubject(): void
    {
        $name = trim((string)($_POST['name'] ?? ''));
        $code = strtoupper(trim((string)($_POST['code'] ?? '')));

        if ($name === '' || $code === '') {
            Session::setFlash('danger', 'Subject name and unique code are required.');
            Router::redirect(View::url('/admin/academic/subjects'));
            return;
        }
        if (Subject::findByCode($code)) {
            Session::setFlash('danger', "Subject code '{$code}' is already in use.");
            Router::redirect(View::url('/admin/academic/subjects'));
            return;
        }

        $subjectId = Subject::create($_POST);

        // Optional immediate assignment to selected classes & lead teacher
        $classIds = $_POST['class_ids'] ?? [];
        $leadTeacherId = !empty($_POST['lead_teacher_id']) ? (int)$_POST['lead_teacher_id'] : null;
        $teacherIds = array_map('intval', $_POST['teacher_ids'] ?? []);
        $cy = AcademicYear::getCurrentYear();
        $yearId = $cy ? (int)$cy['id'] : 1;

        foreach ((array)$classIds as $cid) {
            if ((int)$cid > 0) {
                ClassSubject::assign((int)$cid, $subjectId, $yearId, $leadTeacherId, $teacherIds, (int)($_POST['is_compulsory'] ?? 1), Auth::id());
            }
        }

        Session::setFlash('success', "Subject '{$name}' ({$code}) created successfully.");
        Router::redirect(View::url('/admin/academic/subjects'));
    }

    public function updateSubject(): void
    {
        $id = (int)($_POST['id'] ?? 0);
        $code = strtoupper(trim((string)($_POST['code'] ?? '')));
        $name = trim((string)($_POST['name'] ?? ''));

        if ($id <= 0 || $name === '' || $code === '') {
            Session::setFlash('danger', 'Invalid subject update payload.');
            Router::redirect(View::url('/admin/academic/subjects'));
            return;
        }
        if (Subject::findByCode($code, $id)) {
            Session::setFlash('danger', "Another subject already uses code '{$code}'.");
            Router::redirect(View::url('/admin/academic/subjects'));
            return;
        }

        Subject::update($id, $_POST);
        Session::setFlash('success', "Subject '{$name}' updated successfully.");
        Router::redirect(View::url('/admin/academic/subjects'));
    }

    public function toggleSubject(string $id): void
    {
        Subject::toggleActive((int)$id);
        Session::setFlash('success', 'Subject status updated.');
        Router::redirect(View::url('/admin/academic/subjects'));
    }

    public function archiveSubject(string $id): void
    {
        Subject::setArchived((int)$id, true);
        Session::setFlash('info', 'Subject archived safely. All historical results remain preserved.');
        Router::redirect(View::url('/admin/academic/subjects'));
    }

    public function restoreSubject(string $id): void
    {
        Subject::setArchived((int)$id, false);
        Session::setFlash('success', 'Subject restored and activated.');
        Router::redirect(View::url('/admin/academic/subjects?archived=1'));
    }

    // =========================================================================
    // 3. CLASS AND SUBJECT ASSIGNMENT
    // =========================================================================
    public function classSubjects(): void
    {
        $ctx = $this->getContext();
        $classId = !empty($_GET['class_id']) ? (int)$_GET['class_id'] : null;
        $deptId = !empty($_GET['department_id']) ? (int)$_GET['department_id'] : null;
        $subjectId = !empty($_GET['subject_id']) ? (int)$_GET['subject_id'] : null;

        $assignments = ClassSubject::all([
            'academic_year_id' => $ctx['yearId'],
            'class_id'         => $classId,
            'department_id'    => $deptId,
            'subject_id'       => $subjectId,
        ]);

        $subjects = Subject::all(['status' => 1, 'archived' => 0]);
        $teachers = Teacher::all();

        View::render('admin.academic.class_subjects', array_merge($ctx, [
            'title'       => 'Class & Subject Assignment | Elmwood Admin',
            'assignments' => $assignments,
            'subjects'    => $subjects,
            'teachers'    => $teachers,
            'classId'     => $classId,
            'deptId'      => $deptId,
            'subjectId'   => $subjectId,
        ]), 'admin');
    }

    public function assignClassSubject(): void
    {
        $yearId = (int)($_POST['academic_year_id'] ?? 1);
        $classId = (int)($_POST['class_id'] ?? 0);
        $subjectIds = (array)($_POST['subject_ids'] ?? []);
        $leadTeacherId = !empty($_POST['lead_teacher_id']) ? (int)$_POST['lead_teacher_id'] : null;
        $teacherIds = array_map('intval', (array)($_POST['teacher_ids'] ?? []));
        $isCompulsory = isset($_POST['is_compulsory']) ? (int)$_POST['is_compulsory'] : 1;

        if ($classId <= 0 || empty($subjectIds)) {
            Session::setFlash('danger', 'Please select a class and at least one subject.');
            Router::redirect(View::url('/admin/academic/class-subjects'));
            return;
        }

        $added = 0;
        $updated = 0;
        foreach ($subjectIds as $sid) {
            if ((int)$sid <= 0) continue;
            $res = ClassSubject::assign($classId, (int)$sid, $yearId, $leadTeacherId, $teacherIds, $isCompulsory, Auth::id());
            if ($res['already_existed']) $updated++;
            else $added++;
        }

        Session::setFlash('success', "Assignment saved: {$added} new subject(s) added, {$updated} existing updated without duplicates.");
        Router::redirect(View::url('/admin/academic/class-subjects?academic_year_id=' . $yearId . '&class_id=' . $classId));
    }

    public function updateClassSubject(): void
    {
        $id = (int)($_POST['id'] ?? 0);
        $leadTeacherId = !empty($_POST['lead_teacher_id']) ? (int)$_POST['lead_teacher_id'] : null;
        $teacherIds = array_map('intval', (array)($_POST['teacher_ids'] ?? []));
        $isCompulsory = isset($_POST['is_compulsory']) ? (int)$_POST['is_compulsory'] : 1;
        $isActive = isset($_POST['is_active']) ? (int)$_POST['is_active'] : 1;

        ClassSubject::updateAssignment($id, $leadTeacherId, $teacherIds, $isCompulsory, $isActive, Auth::id());
        Session::setFlash('success', 'Class-subject teachers and lead teacher updated.');
        Router::redirect($_SERVER['HTTP_REFERER'] ?? View::url('/admin/academic/class-subjects'));
    }

    public function toggleClassSubject(string $id): void
    {
        ClassSubject::toggleActive((int)$id);
        Session::setFlash('success', 'Class-subject assignment status toggled.');
        Router::redirect($_SERVER['HTTP_REFERER'] ?? View::url('/admin/academic/class-subjects'));
    }

    // =========================================================================
    // 4. ASSESSMENT CONFIGURATION
    // =========================================================================
    public function assessments(): void
    {
        $ctx = $this->getContext();
        $structures = AssessmentStructure::all([
            'academic_year_id' => $ctx['yearId'],
            'term_id'          => $ctx['termId'],
        ]);
        if (empty($structures)) {
            $structures = AssessmentStructure::all();
        }

        $selectedId = isset($_GET['structure_id']) ? (int)$_GET['structure_id'] : (int)($structures[0]['id'] ?? 0);
        $selectedStructure = $selectedId > 0 ? AssessmentStructure::find($selectedId) : null;
        $subjects = Subject::all(['status' => 1]);

        View::render('admin.academic.assessments', array_merge($ctx, [
            'title'             => 'Assessment Configuration | Elmwood Admin',
            'structures'        => $structures,
            'selectedStructure' => $selectedStructure,
            'subjects'          => $subjects,
        ]), 'admin');
    }

    public function storeStructure(): void
    {
        $name = trim((string)($_POST['name'] ?? ''));
        if ($name === '') {
            Session::setFlash('danger', 'Assessment structure name is required.');
            Router::redirect(View::url('/admin/academic/assessments'));
            return;
        }
        $id = AssessmentStructure::create($_POST, Auth::id());
        Session::setFlash('success', "Assessment structure '{$name}' created. Add components summing to 100% then click Activate & Publish.");
        Router::redirect(View::url('/admin/academic/assessments?structure_id=' . $id));
    }

    public function addComponent(): void
    {
        $structureId = (int)($_POST['structure_id'] ?? 0);
        if ($structureId <= 0) {
            Session::setFlash('danger', 'Invalid structure selected.');
            Router::redirect(View::url('/admin/academic/assessments'));
            return;
        }

        $res = AssessmentStructure::addComponent($structureId, $_POST);
        if ($res['success']) {
            Session::setFlash('success', "Component saved. Current total active weight: {$res['total_weight']}%.");
        } else {
            Session::setFlash('danger', $res['message']);
        }
        Router::redirect(View::url('/admin/academic/assessments?structure_id=' . $structureId));
    }

    public function removeComponent(): void
    {
        $structureId = (int)($_POST['structure_id'] ?? 0);
        $compId = (int)($_POST['component_id'] ?? 0);
        AssessmentStructure::removeComponent($structureId, $compId);
        Session::setFlash('info', 'Component removed/deactivated. Recalculated structure weight.');
        Router::redirect(View::url('/admin/academic/assessments?structure_id=' . $structureId));
    }

    public function activateStructure(string $id): void
    {
        $res = AssessmentStructure::activateAndPublish((int)$id);
        Session::setFlash($res['success'] ? 'success' : 'danger', $res['message']);
        Router::redirect(View::url('/admin/academic/assessments?structure_id=' . (int)$id));
    }

    // =========================================================================
    // 5. GRADING SYSTEM CONFIGURATION
    // =========================================================================
    public function grading(): void
    {
        $ctx = $this->getContext();
        $sets = GradingScale::getAllSets();
        $selectedSetId = isset($_GET['set_id']) ? (int)$_GET['set_id'] : (int)($sets[0]['id'] ?? 1);
        $coverage = GradingScale::checkCoverage($selectedSetId);

        $previewScore = isset($_GET['preview_score']) && is_numeric($_GET['preview_score']) ? (float)$_GET['preview_score'] : null;
        $previewResult = $previewScore !== null ? GradingScale::getGradeForScore($previewScore, $selectedSetId) : null;

        View::render('admin.academic.grading', array_merge($ctx, [
            'title'         => 'Grading System Configuration | Elmwood Admin',
            'sets'          => $sets,
            'selectedSetId' => $selectedSetId,
            'coverage'      => $coverage,
            'previewScore'  => $previewScore,
            'previewResult' => $previewResult,
        ]), 'admin');
    }

    public function storeScaleSet(): void
    {
        $name = trim((string)($_POST['name'] ?? ''));
        if ($name === '') {
            Session::setFlash('danger', 'Grading scale set name is required.');
            Router::redirect(View::url('/admin/academic/grading'));
            return;
        }
        $setId = GradingScale::createSet($_POST, Auth::id());
        Session::setFlash('success', "Grading scale '{$name}' created. Add non-overlapping bands covering 0 to 100.");
        Router::redirect(View::url('/admin/academic/grading?set_id=' . $setId));
    }

    public function saveGradeBand(): void
    {
        $setId = (int)($_POST['scale_set_id'] ?? 1);
        $res = GradingScale::saveBand($_POST);
        if ($res['success']) {
            $msg = 'Grading band saved successfully.';
            if (!$res['coverage']['complete']) {
                $msg .= ' Note: ' . implode('; ', $res['coverage']['gaps']);
            }
            Session::setFlash('success', $msg);
        } else {
            Session::setFlash('danger', $res['message']);
        }
        Router::redirect(View::url('/admin/academic/grading?set_id=' . $setId));
    }

    public function deleteGradeBand(string $id): void
    {
        $setId = (int)($_GET['set_id'] ?? 1);
        GradingScale::deleteBand((int)$id);
        Session::setFlash('info', 'Grading band deleted.');
        Router::redirect(View::url('/admin/academic/grading?set_id=' . $setId));
    }

    // =========================================================================
    // 6. TEACHER & LEAD TEACHER ASSIGNMENT
    // =========================================================================
    public function teachers(): void
    {
        $ctx = $this->getContext();
        $teachers = Teacher::all($_GET['search'] ?? '');
        $subjects = Subject::all(['status' => 1]);

        // Compute assignment summary and submission progress per teacher
        foreach ($teachers as &$t) {
            $tid = (int)$t['id'];
            $assignments = Database::fetchAll("
                SELECT ts.*, c.name as class_name, c.nickname as class_nickname,
                       s.name as subject_name, s.code as subject_code,
                       COALESCE(rs.workflow_status, 'NOT_STARTED') as submission_status
                FROM teacher_subjects ts
                JOIN classes c ON c.id = ts.class_id
                JOIN subjects s ON s.id = ts.subject_id
                LEFT JOIN result_submissions rs
                       ON rs.class_id = ts.class_id AND rs.subject_id = ts.subject_id
                      AND rs.academic_year_id = ? AND rs.term_id = ?
                WHERE ts.teacher_id = ? AND ts.academic_year_id = ? AND ts.is_active = 1
                ORDER BY ts.is_lead_teacher DESC, c.sort_order ASC, s.name ASC
            ", [$ctx['yearId'], $ctx['termId'], $tid, $ctx['yearId']]);

            $t['assignments'] = $assignments;
            $t['pending_tasks'] = count(array_filter($assignments, fn($a) => !in_array($a['submission_status'], ['APPROVED', 'PUBLISHED'], true)));
            $t['completed_tasks'] = count(array_filter($assignments, fn($a) => in_array($a['submission_status'], ['APPROVED', 'PUBLISHED'], true)));
        }

        View::render('admin.academic.teachers', array_merge($ctx, [
            'title'    => 'Teacher & Lead Teacher Assignment | Elmwood Admin',
            'teachers' => $teachers,
            'subjects' => $subjects,
            'search'   => $_GET['search'] ?? '',
        ]), 'admin');
    }

    public function assignTeacherQuick(): void
    {
        $yearId = (int)($_POST['academic_year_id'] ?? 1);
        $teacherId = (int)($_POST['teacher_id'] ?? 0);
        $classId = (int)($_POST['class_id'] ?? 0);
        $subjectId = (int)($_POST['subject_id'] ?? 0);
        $isLead = !empty($_POST['is_lead_teacher']) ? 1 : 0;

        if ($teacherId <= 0 || $classId <= 0 || $subjectId <= 0) {
            Session::setFlash('danger', 'Teacher, class, and subject are required.');
            Router::redirect(View::url('/admin/academic/teachers'));
            return;
        }

        // Ensure class_subject exists
        $cs = Database::fetchOne("SELECT * FROM class_subjects WHERE class_id = ? AND subject_id = ? AND academic_year_id = ?", [$classId, $subjectId, $yearId]);
        if (!$cs) {
            ClassSubject::assign($classId, $subjectId, $yearId, $isLead ? $teacherId : null, [$teacherId], 1, Auth::id());
        } else {
            if ($isLead) {
                Database::query("UPDATE teacher_subjects SET is_lead_teacher = 0 WHERE class_id = ? AND subject_id = ? AND academic_year_id = ?", [$classId, $subjectId, $yearId]);
                Database::query("UPDATE class_subjects SET lead_teacher_id = ? WHERE id = ?", [$teacherId, $cs['id']]);
            }
            Database::query("
                INSERT INTO teacher_subjects (teacher_id, subject_id, class_id, academic_year_id, is_class_teacher, is_lead_teacher, is_active, assigned_by, created_at)
                VALUES (?, ?, ?, ?, ?, ?, 1, ?, NOW())
                ON DUPLICATE KEY UPDATE is_lead_teacher = VALUES(is_lead_teacher), is_active = 1
            ", [$teacherId, $subjectId, $classId, $yearId, $isLead, $isLead, Auth::id()]);
        }

        $t = Teacher::find($teacherId);
        $sub = Subject::find($subjectId);
        $cls = SchoolClass::find($classId);
        if ($t && !empty($t['user_id'])) {
            \App\Models\Notification::sendToUser(
                (int)$t['user_id'],
                $isLead ? 'Assigned as Lead Teacher' : 'New Subject Teaching Assignment',
                "You have been assigned to teach {$sub['name']} for {$cls['name']}" . ($isLead ? ' as Lead Teacher.' : '.'),
                'info',
                'fa-chalkboard-user',
                '/teacher/results'
            );
        }

        AcademicAuditLog::record('teacher_assigned', 'teacher_subject', "{$teacherId}-{$classId}-{$subjectId}", [
            'class_id'         => $classId,
            'subject_id'       => $subjectId,
            'academic_year_id' => $yearId,
            'new_value'        => ['teacher_id' => $teacherId, 'is_lead_teacher' => $isLead],
        ]);

        Session::setFlash('success', 'Teacher assignment saved successfully.');
        Router::redirect(View::url('/admin/academic/teachers'));
    }

    // =========================================================================
    // 7. RESULT ENTRY PERMISSIONS (ADMIN OVERSIGHT)
    // =========================================================================
    public function permissions(): void
    {
        $ctx = $this->getContext();
        $permissions = ResultEntryPermission::listManagedPermissions([
            'academic_year_id' => $ctx['yearId'],
            'term_id'          => $ctx['termId'],
        ]);
        $assistants = ResultEntryPermission::getTeachingAssistants();
        $subjects = Subject::all(['status' => 1]);

        View::render('admin.academic.permissions', array_merge($ctx, [
            'title'       => 'Result Entry Permissions | Elmwood Admin',
            'permissions' => $permissions,
            'assistants'  => $assistants,
            'subjects'    => $subjects,
        ]), 'admin');
    }

    public function adminGrantPermission(): void
    {
        $res = ResultEntryPermission::grant([
            'assistant_teacher_id' => (int)($_POST['assistant_teacher_id'] ?? 0),
            'granted_by_user_id'   => (int)Auth::id(),
            'class_id'             => (int)($_POST['class_id'] ?? 0),
            'subject_id'           => (int)($_POST['subject_id'] ?? 0),
            'academic_year_id'     => (int)($_POST['academic_year_id'] ?? 1),
            'term_id'              => (int)($_POST['term_id'] ?? 1),
            'can_enter_draft'      => 1,
            'can_submit'           => !empty($_POST['can_submit']) ? 1 : 0,
            'notes'                => $_POST['notes'] ?? 'Granted by Administrator',
        ]);
        Session::setFlash($res['success'] ? 'success' : 'danger', $res['success'] ? 'Permission granted to teaching assistant.' : $res['message']);
        Router::redirect(View::url('/admin/academic/permissions'));
    }

    public function adminRevokePermission(string $id): void
    {
        ResultEntryPermission::revoke((int)$id, (int)Auth::id(), $_POST['reason'] ?? 'Revoked by Administrator');
        Session::setFlash('info', 'Teaching assistant permission revoked.');
        Router::redirect(View::url('/admin/academic/permissions'));
    }

    // =========================================================================
    // 8 & 9. RESULTS MANAGEMENT & APPROVAL WORKFLOW + CORRECTION REQUESTS
    // =========================================================================
    public function results(): void
    {
        $ctx = $this->getContext();
        $classId = !empty($_GET['class_id']) ? (int)$_GET['class_id'] : null;
        $subjectId = !empty($_GET['subject_id']) ? (int)$_GET['subject_id'] : null;
        $statusFilter = $_GET['workflow_status'] ?? null;

        $submissions = AcademicResult::listSubmissions([
            'academic_year_id' => $ctx['yearId'],
            'term_id'          => $ctx['termId'],
            'class_id'         => $classId,
            'subject_id'       => $subjectId,
            'workflow_status'  => $statusFilter,
        ]);

        $subjects = Subject::all(['status' => 1]);
        $roster = null;
        if ($classId && $subjectId) {
            $roster = AcademicResult::getEntryRoster($classId, $subjectId, $ctx['yearId'], $ctx['termId']);
        }

        View::render('admin.academic.results', array_merge($ctx, [
            'title'        => 'Results Management | Elmwood Admin',
            'submissions'  => $submissions,
            'subjects'     => $subjects,
            'classId'      => $classId,
            'subjectId'    => $subjectId,
            'statusFilter' => $statusFilter,
            'roster'       => $roster,
        ]), 'admin');
    }

    public function approvals(): void
    {
        $ctx = $this->getContext();
        $submissions = AcademicResult::listSubmissions([
            'academic_year_id' => $ctx['yearId'],
            'term_id'          => $ctx['termId'],
        ]);

        $corrections = Database::fetchAll("
            SELECT rcr.*,
                   st.first_name as student_first, st.last_name as student_last, st.student_id as student_code,
                   c.name as class_name, sub.name as subject_name,
                   ru.first_name as req_first, ru.last_name as req_last,
                   lu.first_name as lead_first, lu.last_name as lead_last
            FROM result_correction_requests rcr
            JOIN students st ON st.id = rcr.student_id
            JOIN classes c ON c.id = rcr.class_id
            JOIN subjects sub ON sub.id = rcr.subject_id
            JOIN users ru ON ru.id = rcr.requested_by_user_id
            LEFT JOIN users lu ON lu.id = rcr.lead_reviewed_by_user_id
            WHERE rcr.academic_year_id = ? AND rcr.term_id = ?
            ORDER BY FIELD(rcr.status, 'PENDING_ADMIN', 'PENDING_LEAD', 'APPROVED', 'REJECTED'), rcr.created_at DESC
        ", [$ctx['yearId'], $ctx['termId']]);

        View::render('admin.academic.approvals', array_merge($ctx, [
            'title'       => 'Result Approval, Locking & Corrections | Elmwood Admin',
            'submissions' => $submissions,
            'corrections' => $corrections,
        ]), 'admin');
    }

    public function transitionSubmission(): void
    {
        $subId = (int)($_POST['submission_id'] ?? 0);
        $action = trim((string)($_POST['action'] ?? ''));
        $comment = !empty($_POST['comment']) ? trim((string)$_POST['comment']) : null;

        $res = AcademicResult::transitionWorkflow($subId, $action, (int)Auth::id(), Auth::primaryRole(), $comment);
        Session::setFlash($res['success'] ? 'success' : 'danger', $res['success'] ? "Submission updated ({$action})." : $res['message']);
        Router::redirect($_SERVER['HTTP_REFERER'] ?? View::url('/admin/academic/approvals'));
    }

    public function processCorrection(): void
    {
        $reqId = (int)($_POST['request_id'] ?? 0);
        $decision = trim((string)($_POST['decision'] ?? ''));
        $notes = !empty($_POST['notes']) ? trim((string)$_POST['notes']) : null;

        $res = AcademicResult::processCorrectionRequest($reqId, $decision, (int)Auth::id(), Auth::primaryRole(), $notes);
        Session::setFlash($res['success'] ? 'success' : 'danger', $res['success'] ? 'Correction request processed and audit logged.' : $res['message']);
        Router::redirect(View::url('/admin/academic/approvals'));
    }

    // =========================================================================
    // 10. REPORT CARD GENERATION & TEMPLATE SETTINGS
    // =========================================================================
    public function reportCards(): void
    {
        $ctx = $this->getContext();
        $selectedClassId = isset($_GET['class_id']) ? (int)$_GET['class_id'] : (int)($ctx['classes'][0]['id'] ?? 0);
        $selectedClass = $selectedClassId > 0 ? SchoolClass::find($selectedClassId) : null;
        $students = $selectedClassId > 0 ? ReportCard::forClass($selectedClassId, $ctx['yearId'], $ctx['termId']) : [];
        $settings = ReportCardSetting::get();

        View::render('admin.academic.report_cards', array_merge($ctx, [
            'title'           => 'Report Card Generation & Publishing | Elmwood Admin',
            'selectedClassId' => $selectedClassId,
            'selectedClass'   => $selectedClass,
            'students'        => $students,
            'settings'        => $settings,
        ]), 'admin');
    }

    public function generateBulkReportCards(): void
    {
        $classId = (int)($_POST['class_id'] ?? 0);
        $yearId = (int)($_POST['year_id'] ?? 1);
        $termId = (int)($_POST['term_id'] ?? 1);
        $studentIds = array_map('intval', (array)($_POST['student_ids'] ?? []));

        if ($classId <= 0) {
            Session::setFlash('danger', 'Select a class first.');
            Router::redirect(View::url('/admin/academic/report-cards'));
            return;
        }

        if (empty($studentIds)) {
            $rows = Database::fetchAll("SELECT id FROM students WHERE current_class_id = ? AND status = 'Active'", [$classId]);
            $studentIds = array_map(fn($r) => (int)$r['id'], $rows);
        }

        $generated = 0;
        $skipped = [];
        foreach ($studentIds as $sid) {
            $res = ReportCard::generateOfficial($sid, $classId, $yearId, $termId, true);
            if ($res['success']) {
                $generated++;
            } else {
                $st = Student::find($sid);
                $skipped[] = ($st ? $st['first_name'] . ' ' . $st['last_name'] : "#{$sid}") . ': ' . $res['message'];
            }
        }

        if ($generated > 0) {
            Session::setFlash('success', "{$generated} official report card(s) generated from approved results." . (!empty($skipped) ? ' Skipped ' . count($skipped) . ' student(s) with incomplete/unapproved results.' : ''));
        } else {
            Session::setFlash('warning', 'No report cards generated. Ensure student results are complete and Approved first. ' . implode(' | ', array_slice($skipped, 0, 2)));
        }

        Router::redirect(View::url("/admin/academic/report-cards?class_id={$classId}&academic_year_id={$yearId}&term_id={$termId}"));
    }

    public function previewReportCard(string $id): void
    {
        $rc = ReportCard::find((int)$id);
        if (!$rc) {
            Session::setFlash('danger', 'Report card not found.');
            Router::redirect(View::url('/admin/academic/report-cards'));
            return;
        }

        View::render('admin.academic.report_card_preview', [
            'title'      => 'Report Card Preview: ' . $rc['first_name'] . ' ' . $rc['last_name'],
            'reportCard' => $rc,
            'settings'   => $rc['template'] ?? ReportCardSetting::get(),
        ], 'admin');
    }

    public function downloadPdf(string $id): void
    {
        $rc = ReportCard::find((int)$id);
        if (!$rc) {
            Session::setFlash('danger', 'Report card not found.');
            Router::redirect(View::url('/admin/academic/report-cards'));
            return;
        }
        $fname = 'Elmwood_Report_' . preg_replace('/[^A-Za-z0-9_-]/', '_', $rc['student_code'] . '_' . $rc['term_name']) . '.pdf';
        AcademicPdfGenerator::streamReportCardsPdf([$rc], $fname);
    }

    public function downloadBulkPdf(): void
    {
        $classId = (int)($_GET['class_id'] ?? 0);
        $yearId = (int)($_GET['academic_year_id'] ?? 1);
        $termId = (int)($_GET['term_id'] ?? 1);

        $rows = Database::fetchAll("
            SELECT id FROM report_cards
            WHERE class_id = ? AND academic_year_id = ? AND term_id = ?
            ORDER BY student_id ASC
        ", [$classId, $yearId, $termId]);

        $cards = [];
        foreach ($rows as $r) {
            $c = ReportCard::find((int)$r['id']);
            if ($c) $cards[] = $c;
        }

        if (empty($cards)) {
            Session::setFlash('warning', 'No generated report cards found for this class and term.');
            Router::redirect(View::url("/admin/academic/report-cards?class_id={$classId}&academic_year_id={$yearId}&term_id={$termId}"));
            return;
        }

        $cls = SchoolClass::find($classId);
        $fname = 'Elmwood_Class_Reports_' . preg_replace('/[^A-Za-z0-9_-]/', '_', $cls['name'] ?? 'Class') . '.pdf';
        AcademicPdfGenerator::streamReportCardsPdf($cards, $fname);
    }

    public function publishBulkReportCards(): void
    {
        $classId = (int)($_POST['class_id'] ?? 0);
        $yearId = (int)($_POST['year_id'] ?? 1);
        $termId = (int)($_POST['term_id'] ?? 1);

        $cards = Database::fetchAll("
            SELECT id FROM report_cards
            WHERE class_id = ? AND academic_year_id = ? AND term_id = ? AND is_approved = 1 AND is_published = 0
        ", [$classId, $yearId, $termId]);

        foreach ($cards as $c) {
            ReportCard::publish((int)$c['id'], Auth::id());
        }

        Session::setFlash('success', count($cards) . ' approved report card(s) published to Parent Portal and parents notified.');
        Router::redirect(View::url("/admin/academic/report-cards?class_id={$classId}&academic_year_id={$yearId}&term_id={$termId}"));
    }

    public function reportCardSettings(): void
    {
        $settings = ReportCardSetting::get();
        View::render('admin.academic.report_card_settings', [
            'title'    => 'Report Card Template Settings | Elmwood Admin',
            'settings' => $settings,
        ], 'admin');
    }

    public function saveReportCardSettings(): void
    {
        $data = $_POST;

        // Secure school logo upload if supplied
        if (!empty($_FILES['logo_file']['name']) && $_FILES['logo_file']['error'] === UPLOAD_ERR_OK) {
            $file = $_FILES['logo_file'];
            $finfo = new \finfo(FILEINFO_MIME_TYPE);
            $mime = $finfo->file($file['tmp_name']);
            $allowed = ['image/png' => 'png', 'image/jpeg' => 'jpg', 'image/webp' => 'webp'];
            if (!isset($allowed[$mime])) {
                Session::setFlash('danger', 'Invalid logo file type. Only PNG, JPG, and WebP images are permitted.');
                Router::redirect(View::url('/admin/academic/report-card-settings'));
                return;
            }
            if ($file['size'] > 2 * 1024 * 1024) {
                Session::setFlash('danger', 'Logo image must not exceed 2MB.');
                Router::redirect(View::url('/admin/academic/report-card-settings'));
                return;
            }

            $uploadDir = ROOT_PATH . '/public/images/uploads';
            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0755, true);
            }
            $newName = 'school_logo_' . date('YmdHis') . '.' . $allowed[$mime];
            if (move_uploaded_file($file['tmp_name'], $uploadDir . '/' . $newName)) {
                $data['logo_path'] = '/images/uploads/' . $newName;
            }
        }

        ReportCardSetting::update($data, (int)Auth::id());
        Session::setFlash('success', 'Official report card template settings updated.');
        Router::redirect(View::url('/admin/academic/report-card-settings'));
    }

    // =========================================================================
    // 11. ACADEMIC PERFORMANCE REPORTS & EXPORTS
    // =========================================================================
    public function reports(): void
    {
        $ctx = $this->getContext();
        $reportType = $_GET['report_type'] ?? 'class_performance';
        $classId = !empty($_GET['class_id']) ? (int)$_GET['class_id'] : null;
        $subjectId = !empty($_GET['subject_id']) ? (int)$_GET['subject_id'] : null;
        $studentId = !empty($_GET['student_id']) ? (int)$_GET['student_id'] : null;

        $rows = AcademicAnalytics::getReport($reportType, [
            'academic_year_id' => $ctx['yearId'],
            'term_id'          => $ctx['termId'],
            'class_id'         => $classId,
            'subject_id'       => $subjectId,
            'student_id'       => $studentId,
        ]);

        $subjects = Subject::all(['status' => 1]);
        $students = Student::all(['status' => 'Active']);
        $settings = ReportCardSetting::get();

        View::render('admin.academic.reports', array_merge($ctx, [
            'title'      => 'Academic Performance Reports | Elmwood Admin',
            'reportType' => $reportType,
            'rows'       => $rows,
            'subjects'   => $subjects,
            'students'   => $students,
            'classId'    => $classId,
            'subjectId'  => $subjectId,
            'studentId'  => $studentId,
            'settings'   => $settings,
        ]), 'admin');
    }

    public function exportReport(): void
    {
        $ctx = $this->getContext();
        $reportType = $_GET['report_type'] ?? 'class_performance';
        $rows = AcademicAnalytics::getReport($reportType, [
            'academic_year_id' => $ctx['yearId'],
            'term_id'          => $ctx['termId'],
            'class_id'         => !empty($_GET['class_id']) ? (int)$_GET['class_id'] : null,
            'subject_id'       => !empty($_GET['subject_id']) ? (int)$_GET['subject_id'] : null,
            'student_id'       => !empty($_GET['student_id']) ? (int)$_GET['student_id'] : null,
        ]);

        $headers = !empty($rows) ? array_keys($rows[0]) : ['Message'];
        $data = !empty($rows) ? array_map('array_values', $rows) : [['No records matched your filter']];

        AcademicAuditLog::record('academic_report_exported', 'report', $reportType, [
            'academic_year_id' => $ctx['yearId'],
            'term_id'          => $ctx['termId'],
            'new_value'        => ['rows' => count($rows)],
        ]);

        SpreadsheetHelper::downloadCsv("Elmwood_{$reportType}_" . date('Ymd_His') . '.csv', $headers, $data);
    }

    // =========================================================================
    // 12. RESULT HISTORY & AUDIT LOGS
    // =========================================================================
    public function auditLogs(): void
    {
        $ctx = $this->getContext();
        $page = max(1, (int)($_GET['page'] ?? 1));
        $filters = [
            'action'           => $_GET['action'] ?? '',
            'class_id'         => $_GET['class_id'] ?? '',
            'subject_id'       => $_GET['subject_id'] ?? '',
            'academic_year_id' => $_GET['academic_year_id'] ?? '',
            'term_id'          => $_GET['term_id'] ?? '',
            'date_from'        => $_GET['date_from'] ?? '',
            'date_to'          => $_GET['date_to'] ?? '',
            'search'           => $_GET['search'] ?? '',
        ];

        $result = AcademicAuditLog::search($filters, $page, 25);
        $actions = AcademicAuditLog::getDistinctActions();
        $subjects = Subject::all(['include_archived' => 1]);

        View::render('admin.academic.audit_logs', array_merge($ctx, [
            'title'   => 'Result History & Audit Logs | Elmwood Admin',
            'result'  => $result,
            'actions' => $actions,
            'subjects'=> $subjects,
            'filters' => $filters,
        ]), 'admin');
    }
}
