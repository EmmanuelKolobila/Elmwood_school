<?php
/**
 * Admin Live School Activities & Media Management Controller
 * Implements all 13 Admin Live Activities Management Sections
 * Elmwood International School
 */

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Helpers\Auth;
use App\Helpers\Database;
use App\Helpers\MediaStorageHelper;
use App\Helpers\Router;
use App\Helpers\Session;
use App\Helpers\SpreadsheetHelper;
use App\Helpers\View;
use App\Models\AcademicYear;
use App\Models\ActivityPermission;
use App\Models\ActivitySetting;
use App\Models\LiveActivityPost;
use App\Models\MediaAuditLog;
use App\Models\SchoolClass;
use App\Models\StudentMediaConsent;

class LiveActivityController
{
    private function currentFilters(): array
    {
        return [
            'academic_year_id' => !empty($_GET['academic_year_id']) ? (int)$_GET['academic_year_id'] : null,
            'term_id'          => !empty($_GET['term_id']) ? (int)$_GET['term_id'] : null,
            'class_id'         => !empty($_GET['class_id']) ? (int)$_GET['class_id'] : null,
            'teacher_id'       => !empty($_GET['teacher_id']) ? (int)$_GET['teacher_id'] : null,
            'category_id'      => !empty($_GET['category_id']) ? (int)$_GET['category_id'] : null,
            'status'           => !empty($_GET['status']) ? trim((string)$_GET['status']) : '',
            'date_from'        => !empty($_GET['date_from']) ? trim((string)$_GET['date_from']) : '',
            'date_to'          => !empty($_GET['date_to']) ? trim((string)$_GET['date_to']) : '',
            'search'           => !empty($_GET['search']) ? trim((string)$_GET['search']) : '',
        ];
    }

    private function baseFilterLists(?int $yearId = null): array
    {
        $years = AcademicYear::all();
        $curYear = AcademicYear::getCurrentYear();
        $effYearId = $yearId ?: ($curYear ? (int)$curYear['id'] : (int)($years[0]['id'] ?? 1));
        return [
            'years'      => $years,
            'terms'      => AcademicYear::getTerms($effYearId),
            'classes'    => SchoolClass::all(),
            'categories' => ActivitySetting::getCategories(false),
            'teachers'   => ActivityPermission::listTeachersWithPermissions(),
            'settings'   => ActivitySetting::get(),
        ];
    }

    // 1. Admin Live Activities Dashboard
    public function dashboard(): void
    {
        $filters = $this->currentFilters();
        $lists = $this->baseFilterLists($filters['academic_year_id']);
        $analytics = LiveActivityPost::getDashboardAnalytics($filters);
        $recentPosts = array_slice(LiveActivityPost::listForAdmin($filters), 0, 8);

        View::render('admin.live_activities.dashboard', array_merge($lists, [
            'title'       => 'Live Activities Dashboard | Elmwood Admin',
            'filters'     => $filters,
            'analytics'   => $analytics,
            'recentPosts' => $recentPosts,
        ]), 'admin');
    }

    // 2, 7, 8, 9. Activity Posts / Pending Approvals / Published / Archived
    public function posts(?string $forcedStatus = null, string $pageTitle = 'Activity Posts'): void
    {
        $filters = $this->currentFilters();
        if ($forcedStatus !== null) {
            $filters['status'] = $forcedStatus;
        }
        $lists = $this->baseFilterLists($filters['academic_year_id']);
        $posts = LiveActivityPost::listForAdmin($filters);

        // Attach comments for moderation visibility
        foreach ($posts as &$p) {
            $p['comments'] = LiveActivityPost::getPostComments((int)$p['id'], false);
        }
        unset($p);

        View::render('admin.live_activities.posts', array_merge($lists, [
            'title'        => $pageTitle . ' | Elmwood Admin',
            'pageHeading'  => $pageTitle,
            'forcedStatus' => $forcedStatus,
            'filters'      => $filters,
            'posts'        => $posts,
        ]), 'admin');
    }

    public function approvals(): void
    {
        $this->posts('PENDING_APPROVAL', 'Pending Activity Approvals');
    }

    public function published(): void
    {
        $this->posts('PUBLISHED', 'Published Activities');
    }

    public function archived(): void
    {
        $this->posts('ARCHIVED', 'Archived Activities');
    }

    public function moderatePost(string $id): void
    {
        $user = Auth::user();
        $action = trim((string)($_POST['action'] ?? ''));
        $notes = trim((string)($_POST['notes'] ?? ''));
        $res = LiveActivityPost::moderate((int)$id, $action, (int)$user['id'], Auth::primaryRole(), $notes ?: null);

        if ($action === 'toggle_featured') {
            $post = LiveActivityPost::find((int)$id);
            if ($post) {
                $newFeat = (int)$post['is_featured'] === 1 ? 0 : 1;
                Database::query("UPDATE school_activity_posts SET is_featured = ?, updated_at = NOW() WHERE id = ?", [$newFeat, (int)$id]);
                Session::setFlash('success', $newFeat ? 'Post marked as Featured.' : 'Removed Featured highlight.');
                Router::redirect($_SERVER['HTTP_REFERER'] ?? View::url('/admin/live-activities/posts'));
                return;
            }
        }

        Session::setFlash($res['success'] ? 'success' : 'danger', $res['success'] ? 'Activity moderation decision saved.' : $res['message']);
        Router::redirect($_SERVER['HTTP_REFERER'] ?? View::url('/admin/live-activities/approvals'));
    }

    public function moderateComment(string $commentId): void
    {
        $user = Auth::user();
        $status = trim((string)($_POST['status'] ?? 'hidden'));
        $reason = trim((string)($_POST['reason'] ?? ''));
        LiveActivityPost::moderateComment((int)$commentId, $status, (int)$user['id'], $reason);
        Session::setFlash('info', 'Comment moderation updated.');
        Router::redirect($_SERVER['HTTP_REFERER'] ?? View::url('/admin/live-activities/posts'));
    }

    // 3. Central Media Gallery
    public function gallery(): void
    {
        $filters = $this->currentFilters();
        $lists = $this->baseFilterLists($filters['academic_year_id']);
        $mediaType = !empty($_GET['media_type']) ? trim((string)$_GET['media_type']) : '';
        $mediaStatus = !empty($_GET['media_status']) ? trim((string)$_GET['media_status']) : '';
        $studentId = !empty($_GET['student_id']) ? (int)$_GET['student_id'] : null;

        $where = ['1=1'];
        $params = [];
        if ($mediaType !== '') { $where[] = 'sam.media_type = ?'; $params[] = $mediaType; }
        if ($mediaStatus !== '') { $where[] = 'sam.status = ?'; $params[] = $mediaStatus; }
        else { $where[] = "sam.status != 'removed'"; }
        if (!empty($filters['class_id'])) { $where[] = 'sap.class_id = ?'; $params[] = $filters['class_id']; }
        if (!empty($filters['teacher_id'])) { $where[] = 'sap.teacher_id = ?'; $params[] = $filters['teacher_id']; }
        if (!empty($filters['date_from'])) { $where[] = 'sap.activity_date >= ?'; $params[] = $filters['date_from']; }
        if (!empty($filters['date_to'])) { $where[] = 'sap.activity_date <= ?'; $params[] = $filters['date_to']; }
        if ($studentId) {
            $where[] = 'EXISTS (SELECT 1 FROM activity_student_assignments asa WHERE asa.post_id = sap.id AND asa.student_id = ?)';
            $params[] = $studentId;
        }
        if (!empty($filters['search'])) {
            $q = '%' . $filters['search'] . '%';
            $where[] = '(sap.title LIKE ? OR sam.original_filename LIKE ? OR sam.caption LIKE ?)';
            array_push($params, $q, $q, $q);
        }

        $wSql = implode(' AND ', $where);
        $mediaItems = Database::fetchAll("
            SELECT sam.*, sap.title as post_title, sap.post_code, sap.activity_date, sap.status as post_status,
                   c.name as class_name, c.nickname as class_nickname,
                   u.first_name as uploader_first, u.last_name as uploader_last
            FROM school_activity_media sam
            JOIN school_activity_posts sap ON sap.id = sam.post_id
            JOIN classes c ON c.id = sap.class_id
            JOIN users u ON u.id = sam.uploaded_by_user_id
            WHERE {$wSql}
            ORDER BY sam.created_at DESC
            LIMIT 120
        ", $params);

        $students = Database::fetchAll("SELECT id, student_id as student_code, first_name, last_name FROM students WHERE status = 'Active' ORDER BY first_name ASC");

        View::render('admin.live_activities.gallery', array_merge($lists, [
            'title'       => 'Media Gallery | Elmwood Admin',
            'filters'     => $filters,
            'mediaType'   => $mediaType,
            'mediaStatus' => $mediaStatus,
            'studentId'   => $studentId,
            'students'    => $students,
            'mediaItems'  => $mediaItems,
            'storageStats'=> MediaStorageHelper::getStorageStats(),
        ]), 'admin');
    }

    public function moderateMedia(string $id): void
    {
        $user = Auth::user();
        $action = trim((string)($_POST['status'] ?? 'removed'));
        $reason = trim((string)($_POST['reason'] ?? 'Moderated by administrator'));
        $ok = LiveActivityPost::moderateMedia((int)$id, $action, (int)$user['id'], $reason);
        Session::setFlash($ok ? 'success' : 'danger', $ok ? "Media item status updated to '{$action}'." : 'Media item not found.');
        Router::redirect($_SERVER['HTTP_REFERER'] ?? View::url('/admin/live-activities/gallery'));
    }

    // 4. Teacher Permissions
    public function teacherPermissions(): void
    {
        $search = trim((string)($_GET['search'] ?? ''));
        $teachers = ActivityPermission::listTeachersWithPermissions($search);
        $classes = SchoolClass::all();

        $historyTeacherId = !empty($_GET['history_teacher_id']) ? (int)$_GET['history_teacher_id'] : 0;
        $uploadHistory = $historyTeacherId > 0 ? ActivityPermission::getTeacherUploadHistory($historyTeacherId) : [];

        // Attach explicit class IDs for each teacher
        foreach ($teachers as &$t) {
            $rows = Database::fetchAll("SELECT class_id FROM activity_class_permissions WHERE teacher_id = ? AND is_enabled = 1", [(int)$t['teacher_id']]);
            $t['explicit_class_ids'] = array_map(fn($r) => (int)$r['class_id'], $rows);
        }
        unset($t);

        View::render('admin.live_activities.teacher_permissions', [
            'title'            => 'Teacher Permissions - Live Activities | Elmwood Admin',
            'search'           => $search,
            'teachers'         => $teachers,
            'classes'          => $classes,
            'historyTeacherId' => $historyTeacherId,
            'uploadHistory'    => $uploadHistory,
        ], 'admin');
    }

    public function saveTeacherPermission(): void
    {
        $user = Auth::user();
        $teacherId = (int)($_POST['teacher_id'] ?? 0);
        $res = ActivityPermission::saveTeacherPermission($teacherId, $_POST, (int)$user['id']);
        Session::setFlash($res['success'] ? 'success' : 'danger', $res['success'] ? 'Teacher Live Activities permissions saved and active immediately.' : $res['message']);
        Router::redirect(View::url('/admin/live-activities/teacher-permissions'));
    }

    public function revokeTeacherPermission(string $teacherId): void
    {
        $user = Auth::user();
        ActivityPermission::revokeTeacherPermission((int)$teacherId, (int)$user['id'], trim((string)($_POST['reason'] ?? 'Revoked by administrator')));
        Session::setFlash('info', 'Teacher Live Activities permission revoked immediately.');
        Router::redirect(View::url('/admin/live-activities/teacher-permissions'));
    }

    // 5. Class Permissions
    public function classPermissions(): void
    {
        $classes = ActivityPermission::listClassesWithPermissions();
        View::render('admin.live_activities.class_permissions', [
            'title'   => 'Class Permissions - Live Activities | Elmwood Admin',
            'classes' => $classes,
        ], 'admin');
    }

    public function saveClassPermission(): void
    {
        $user = Auth::user();
        $classId = (int)($_POST['class_id'] ?? 0);
        $ok = ActivityPermission::saveClassPermission($classId, $_POST, (int)$user['id']);
        Session::setFlash($ok ? 'success' : 'danger', $ok ? 'Class sharing permissions updated.' : 'Class not found.');
        Router::redirect(View::url('/admin/live-activities/class-permissions'));
    }

    // 6. Parent Consent Management
    public function consents(): void
    {
        $filters = [
            'class_id'       => !empty($_GET['class_id']) ? (int)$_GET['class_id'] : null,
            'consent_status' => !empty($_GET['consent_status']) ? trim((string)$_GET['consent_status']) : '',
            'search'         => !empty($_GET['search']) ? trim((string)$_GET['search']) : '',
        ];
        $rows = StudentMediaConsent::listStudentsWithConsents($filters);
        $historyStudentId = !empty($_GET['history_student_id']) ? (int)$_GET['history_student_id'] : 0;
        $consentHistory = $historyStudentId > 0 ? StudentMediaConsent::getHistoryForStudent($historyStudentId) : [];

        View::render('admin.live_activities.consents', [
            'title'            => 'Student Media Consent Management | Elmwood Admin',
            'classes'          => SchoolClass::all(),
            'filters'          => $filters,
            'rows'             => $rows,
            'historyStudentId' => $historyStudentId,
            'consentHistory'   => $consentHistory,
        ], 'admin');
    }

    public function saveConsent(): void
    {
        $user = Auth::user();
        $studentId = (int)($_POST['student_id'] ?? 0);
        try {
            $docPath = !empty($_FILES['consent_doc']['tmp_name'])
                ? StudentMediaConsent::saveDocumentationFile($_FILES['consent_doc'])
                : null;
            $res = StudentMediaConsent::saveConsent($studentId, $_POST, (int)$user['id'], Auth::primaryRole(), $docPath);
            Session::setFlash($res['success'] ? 'success' : 'danger', $res['success'] ? 'Student media consent updated and logged.' : $res['message']);
        } catch (\Throwable $e) {
            Session::setFlash('danger', $e->getMessage());
        }
        Router::redirect($_SERVER['HTTP_REFERER'] ?? View::url('/admin/live-activities/consents'));
    }

    // 10. Media Storage Management
    public function storage(): void
    {
        $stats = MediaStorageHelper::getStorageStats();
        $settings = ActivitySetting::get();
        $topClasses = Database::fetchAll("
            SELECT c.name, c.nickname, COUNT(sam.id) as file_count, COALESCE(SUM(sam.file_size_bytes), 0) as total_bytes
            FROM classes c
            LEFT JOIN school_activity_posts sap ON sap.class_id = c.id
            LEFT JOIN school_activity_media sam ON sam.post_id = sap.id AND sam.status != 'removed'
            GROUP BY c.id ORDER BY total_bytes DESC
        ");
        $removedOrArchived = Database::fetchAll("
            SELECT sam.*, sap.title as post_title
            FROM school_activity_media sam
            JOIN school_activity_posts sap ON sap.id = sam.post_id
            WHERE sam.status IN ('archived', 'removed')
            ORDER BY sam.updated_at DESC LIMIT 100
        ");

        View::render('admin.live_activities.storage', [
            'title'             => 'Media Storage Management | Elmwood Admin',
            'stats'             => $stats,
            'settings'          => $settings,
            'topClasses'        => $topClasses,
            'removedOrArchived' => $removedOrArchived,
        ], 'admin');
    }

    public function purgeMedia(): void
    {
        $user = Auth::user();
        $mediaId = (int)($_POST['media_id'] ?? 0);
        $row = Database::fetchOne("SELECT * FROM school_activity_media WHERE id = ? AND status IN ('removed', 'archived')", [$mediaId]);
        if (!$row) {
            Session::setFlash('danger', 'Only already-removed or archived media may be permanently purged.');
            Router::redirect(View::url('/admin/live-activities/storage'));
            return;
        }
        $base = MediaStorageHelper::getPrivateBaseDir();
        foreach ([$row['storage_path'], $row['thumbnail_path']] as $rel) {
            if ($rel) {
                $full = $base . '/' . ltrim(str_replace(['..', '\\'], ['', '/'], $rel), '/');
                if (is_file($full)) @unlink($full);
            }
        }
        Database::query("DELETE FROM school_activity_media WHERE id = ?", [$mediaId]);
        MediaAuditLog::record('activity_media_purged', 'school_activity_media', (string)$mediaId, [
            'actor_user_id' => (int)$user['id'],
            'post_id'       => (int)$row['post_id'],
            'summary'       => "Permanently purged removed/archived media file {$row['original_filename']}",
        ]);
        Session::setFlash('success', 'Media file permanently purged from private storage.');
        Router::redirect(View::url('/admin/live-activities/storage'));
    }

    // 11. Activity Reports & Analytics
    public function reports(): void
    {
        $filters = $this->currentFilters();
        $lists = $this->baseFilterLists($filters['academic_year_id']);
        $reportType = !empty($_GET['report_type']) ? trim((string)$_GET['report_type']) : 'posts_summary';
        $rows = LiveActivityPost::getReportData($reportType, $filters);

        View::render('admin.live_activities.reports', array_merge($lists, [
            'title'      => 'Activity Reports & Analytics | Elmwood Admin',
            'filters'    => $filters,
            'reportType' => $reportType,
            'rows'       => $rows,
        ]), 'admin');
    }

    public function exportReport(): void
    {
        $filters = $this->currentFilters();
        $reportType = !empty($_GET['report_type']) ? trim((string)$_GET['report_type']) : 'posts_summary';
        $rows = LiveActivityPost::getReportData($reportType, $filters);

        $headers = !empty($rows) ? array_keys($rows[0]) : ['Message'];
        $data = !empty($rows) ? array_map('array_values', $rows) : [['No matching activity records']];
        SpreadsheetHelper::downloadCsv('Elmwood_Live_Activities_' . $reportType . '_' . date('Ymd') . '.csv', $headers, $data);
    }

    // 12. Settings & Categories
    public function settings(): void
    {
        View::render('admin.live_activities.settings', [
            'title'      => 'Live Activities Settings & Categories | Elmwood Admin',
            'settings'   => ActivitySetting::get(),
            'categories' => ActivitySetting::getCategories(false),
        ], 'admin');
    }

    public function saveSettings(): void
    {
        $user = Auth::user();
        ActivitySetting::update($_POST, (int)$user['id']);
        Session::setFlash('success', 'Live School Activities settings saved and active immediately.');
        Router::redirect(View::url('/admin/live-activities/settings'));
    }

    public function saveCategory(): void
    {
        $user = Auth::user();
        $res = ActivitySetting::saveCategory($_POST, (int)$user['id']);
        Session::setFlash($res['success'] ? 'success' : 'danger', $res['success'] ? 'Activity category saved.' : $res['message']);
        Router::redirect(View::url('/admin/live-activities/settings'));
    }

    public function toggleCategory(string $id): void
    {
        $user = Auth::user();
        ActivitySetting::toggleCategory((int)$id, (int)$user['id']);
        Session::setFlash('info', 'Activity category status updated.');
        Router::redirect(View::url('/admin/live-activities/settings'));
    }

    // 13. Audit Logs
    public function auditLogs(): void
    {
        $filters = $this->currentFilters();
        $filters['action'] = trim((string)($_GET['action'] ?? ''));
        $page = max(1, (int)($_GET['page'] ?? 1));
        $result = MediaAuditLog::search($filters, $page, 30);

        View::render('admin.live_activities.audit_logs', [
            'title'   => 'Live Activities Audit Logs | Elmwood Admin',
            'filters' => $filters,
            'actions' => MediaAuditLog::getDistinctActions(),
            'classes' => SchoolClass::all(),
            'result'  => $result,
        ], 'admin');
    }
}
