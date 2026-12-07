<?php
/**
 * Teacher Live School Activities, Mobile Camera Capture & Video Upload Controller
 * Strictly enforces teacher permission, assigned class ownership, and student media consent
 * Elmwood International School
 */

declare(strict_types=1);

namespace App\Controllers\Teacher;

use App\Helpers\Auth;
use App\Helpers\Database;
use App\Helpers\MediaStorageHelper;
use App\Helpers\Router;
use App\Helpers\Session;
use App\Helpers\View;
use App\Models\AcademicYear;
use App\Models\ActivityPermission;
use App\Models\ActivitySetting;
use App\Models\LiveActivityPost;
use App\Models\StudentMediaConsent;
use App\Models\Teacher;

class LiveActivityController
{
    private function getContext(): array
    {
        $user = Auth::user();
        $teacher = Teacher::findByUserId((int)$user['id']);
        if (!$teacher) {
            return [$user, null, Auth::primaryRole(), ['allowed' => false, 'reason' => 'Teacher profile not found.', 'classes' => []]];
        }
        $roleKey = Teacher::normalizeRole($teacher['primary_role'] ?? Auth::primaryRole());
        $cap = ActivityPermission::resolveTeacherCapabilities($teacher, $roleKey);
        return [$user, $teacher, $roleKey, $cap];
    }

    private function isAjax(): bool
    {
        return strtolower($_SERVER['HTTP_X_REQUESTED_WITH'] ?? '') === 'xmlhttprequest'
            || str_contains(strtolower($_SERVER['HTTP_ACCEPT'] ?? ''), 'application/json');
    }

    private function jsonResponse(array $payload, int $status = 200): void
    {
        http_response_code($status);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($payload, JSON_UNESCAPED_UNICODE);
    }

    public function index(): void
    {
        [$user, $teacher, $roleKey, $cap] = $this->getContext();
        $settings = ActivitySetting::get();
        $years = AcademicYear::all();
        $curYear = AcademicYear::getCurrentYear();
        $curTerm = AcademicYear::getCurrentTerm();
        $yearId = !empty($_GET['academic_year_id']) ? (int)$_GET['academic_year_id'] : ($curYear ? (int)$curYear['id'] : 1);
        $terms = AcademicYear::getTerms($yearId);
        $termId = !empty($_GET['term_id']) ? (int)$_GET['term_id'] : ($curTerm ? (int)$curTerm['id'] : (int)($terms[0]['id'] ?? 1));

        $categories = ActivitySetting::getCategories(true);
        $myPosts = $teacher ? ActivityPermission::getTeacherUploadHistory((int)$teacher['id'], 25) : [];

        // Attach active media & visible comments for quick preview / teacher replies
        foreach ($myPosts as &$mp) {
            $mp['media'] = Database::fetchAll("SELECT * FROM school_activity_media WHERE post_id = ? AND status = 'active' ORDER BY sort_order ASC", [(int)$mp['id']]);
            $mp['comments'] = LiveActivityPost::getPostComments((int)$mp['id'], true);
        }
        unset($mp);

        View::render('teacher.live_activities.index', [
            'title'      => 'Live School Activities & Camera Capture | Elmwood School',
            'user'       => $user,
            'teacher'    => $teacher,
            'roleKey'    => $roleKey,
            'cap'        => $cap,
            'settings'   => $settings,
            'years'      => $years,
            'terms'      => $terms,
            'yearId'     => $yearId,
            'termId'     => $termId,
            'categories' => $categories,
            'myPosts'    => $myPosts,
        ], 'teacher');
    }

    /**
     * AJAX endpoint returning registered students in an assigned class with live consent status
     */
    public function classStudents(string $classId): void
    {
        [$user, $teacher, $roleKey, $cap] = $this->getContext();
        if (!$teacher || !$cap['allowed']) {
            $this->jsonResponse(['success' => false, 'message' => $cap['reason'] ?? 'Unauthorized'], 403);
            return;
        }

        $cid = (int)$classId;
        $access = ActivityPermission::canTeacherAccessClass($teacher, $roleKey, $cid);
        if (!$access) {
            $this->jsonResponse(['success' => false, 'message' => 'You are not permitted to access students in that class.'], 403);
            return;
        }

        $students = Database::fetchAll("
            SELECT s.id, s.student_id as student_code, s.first_name, s.last_name,
                   COALESCE(smc.consent_status, 'Pending') as consent_status,
                   COALESCE(smc.allow_photos, 0) as allow_photos,
                   COALESCE(smc.allow_videos, 0) as allow_videos,
                   COALESCE(smc.allow_class_group_media, 0) as allow_class_group_media,
                   COALESCE(smc.allow_individual_media, 0) as allow_individual_media
            FROM students s
            LEFT JOIN student_media_consents smc ON smc.student_id = s.id
            WHERE s.current_class_id = ? AND s.status = 'Active'
            ORDER BY s.first_name ASC, s.last_name ASC
        ", [$cid]);

        $allConsentedPhotos = !empty($students);
        $allConsentedVideos = !empty($students);
        foreach ($students as $st) {
            if ($st['consent_status'] !== 'Granted' || (int)$st['allow_class_group_media'] !== 1) {
                $allConsentedPhotos = false;
                $allConsentedVideos = false;
                break;
            }
            if ((int)$st['allow_photos'] !== 1) $allConsentedPhotos = false;
            if ((int)$st['allow_videos'] !== 1) $allConsentedVideos = false;
        }

        $this->jsonResponse([
            'success'               => true,
            'students'              => $students,
            'allow_entire_class'    => !empty($cap['can_share_entire_class']) && !empty($access['class']['class_entire_ok']),
            'all_consented_photos'  => $allConsentedPhotos,
            'all_consented_videos'  => $allConsentedVideos,
            'class_pics_ok'         => !empty($access['class']['class_pics_ok']) && !empty($cap['can_upload_pictures']),
            'class_vids_ok'         => !empty($access['class']['class_vids_ok']) && !empty($cap['can_upload_videos']),
        ]);
    }

    /**
     * Save Activity Post + Upload/Capture Photos & Videos + Submit or Publish
     * Supports AJAX XHR progress uploads as well as standard POST fallback
     */
    public function savePost(): void
    {
        [$user, $teacher, $roleKey, $cap] = $this->getContext();
        if (!$teacher || !$cap['allowed']) {
            if ($this->isAjax()) {
                $this->jsonResponse(['success' => false, 'message' => $cap['reason'] ?? 'Unauthorized'], 403);
            } else {
                Session::setFlash('danger', $cap['reason'] ?? 'Unauthorized');
                Router::redirect(View::url('/teacher/live-activities'));
            }
            return;
        }

        $classId = (int)($_POST['class_id'] ?? 0);
        $access = ActivityPermission::canTeacherAccessClass($teacher, $roleKey, $classId);
        if (!$access) {
            $msg = 'Access Denied: You cannot create activities for a class you are not permitted to manage.';
            $this->isAjax() ? $this->jsonResponse(['success' => false, 'message' => $msg], 403) : (Session::setFlash('danger', $msg) || true);
            if (!$this->isAjax()) Router::redirect(View::url('/teacher/live-activities'));
            return;
        }

        $shareScope = ($_POST['share_scope'] ?? 'selected_students') === 'entire_class' ? 'entire_class' : 'selected_students';
        if ($shareScope === 'entire_class' && (empty($cap['can_share_entire_class']) || empty($access['class']['class_entire_ok']))) {
            $msg = 'Entire-class sharing is not enabled for your account or this class.';
            $this->isAjax() ? $this->jsonResponse(['success' => false, 'message' => $msg], 403) : (Session::setFlash('danger', $msg) || true);
            if (!$this->isAjax()) Router::redirect(View::url('/teacher/live-activities'));
            return;
        }

        $mode = trim((string)($_POST['action_mode'] ?? 'draft')); // 'draft', 'submit', 'publish'
        $cfg = ActivitySetting::get();

        // Create Draft Post
        $draftRes = LiveActivityPost::createDraft($_POST, (int)$teacher['id'], (int)$user['id']);
        if (!$draftRes['success']) {
            if ($this->isAjax()) {
                $this->jsonResponse($draftRes, 422);
            } else {
                Session::setFlash('danger', $draftRes['message']);
                Router::redirect(View::url('/teacher/live-activities'));
            }
            return;
        }

        $postId = (int)$draftRes['id'];
        $studentIds = isset($_POST['student_ids']) && is_array($_POST['student_ids']) ? $_POST['student_ids'] : [];
        $syncRes = LiveActivityPost::syncStudentAssignments($postId, $classId, $studentIds, $shareScope);
        if (!$syncRes['success']) {
            Database::query("DELETE FROM school_activity_posts WHERE id = ?", [$postId]);
            if ($this->isAjax()) {
                $this->jsonResponse($syncRes, 422);
            } else {
                Session::setFlash('danger', $syncRes['message']);
                Router::redirect(View::url('/teacher/live-activities'));
            }
            return;
        }

        $uploadErrors = [];
        $uploadedImgCount = 0;
        $uploadedVidCount = 0;

        // 1. Handle standard / XHR uploaded files (`media[]`)
        if (!empty($_FILES['media']['name']) && is_array($_FILES['media']['name'])) {
            $countFiles = count($_FILES['media']['name']);
            $captions = $_POST['media_captions'] ?? [];
            $durations = $_POST['media_durations'] ?? [];

            for ($i = 0; $i < $countFiles; $i++) {
                if (($_FILES['media']['error'][$i] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
                    continue;
                }
                $single = [
                    'name'     => $_FILES['media']['name'][$i],
                    'type'     => $_FILES['media']['type'][$i] ?? '',
                    'tmp_name' => $_FILES['media']['tmp_name'][$i],
                    'error'    => $_FILES['media']['error'][$i],
                    'size'     => $_FILES['media']['size'][$i] ?? 0,
                ];

                $thumb = null;
                if (!empty($_FILES['thumbs']['tmp_name'][$i]) && ($_FILES['thumbs']['error'][$i] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_OK) {
                    $thumb = [
                        'name'     => $_FILES['thumbs']['name'][$i] ?? 'thumb.jpg',
                        'tmp_name' => $_FILES['thumbs']['tmp_name'][$i],
                        'error'    => $_FILES['thumbs']['error'][$i],
                    ];
                }

                $stored = MediaStorageHelper::storeUploadedMedia($single, $postId, $thumb);
                if (!$stored['success']) {
                    $uploadErrors[] = ($single['name'] ?? 'File') . ': ' . $stored['message'];
                    continue;
                }

                // Teacher-level picture/video permission check
                if ($stored['media_type'] === 'image' && (empty($cap['can_upload_pictures']) || empty($access['class']['class_pics_ok']))) {
                    $uploadErrors[] = $single['name'] . ': Picture uploads are not permitted for your account/class.';
                    continue;
                }
                if ($stored['media_type'] === 'video' && (empty($cap['can_upload_videos']) || empty($access['class']['class_vids_ok']))) {
                    $uploadErrors[] = $single['name'] . ': Video uploads are not permitted for your account/class.';
                    continue;
                }

                $dur = !empty($durations[$i]) ? (int)$durations[$i] : null;
                if ($stored['media_type'] === 'video' && $dur !== null && $dur > (int)$cfg['max_video_duration_seconds']) {
                    $uploadErrors[] = $single['name'] . ": Duration ({$dur}s) exceeds maximum {$cfg['max_video_duration_seconds']}s.";
                    continue;
                }

                if ($stored['media_type'] === 'image') $uploadedImgCount++;
                else $uploadedVidCount++;

                LiveActivityPost::attachMedia($postId, $stored, (int)$user['id'], (int)$teacher['id'], $captions[$i] ?? null, $dur);
            }
        }

        // 2. Handle base64 captured camera snapshots fallback if posted (`captured_images[]`)
        if (!empty($_POST['captured_images']) && is_array($_POST['captured_images'])) {
            foreach ($_POST['captured_images'] as $dataUrl) {
                if (empty($dataUrl) || empty($cap['can_upload_pictures'])) continue;
                $stored = MediaStorageHelper::storeBase64Image((string)$dataUrl, $postId);
                if ($stored['success']) {
                    $uploadedImgCount++;
                    LiveActivityPost::attachMedia($postId, $stored, (int)$user['id'], (int)$teacher['id']);
                } else {
                    $uploadErrors[] = $stored['message'];
                }
            }
        }

        if (!empty($uploadErrors) && $uploadedImgCount === 0 && $uploadedVidCount === 0 && empty($_POST['allow_text_only'])) {
            Database::query("DELETE FROM school_activity_posts WHERE id = ?", [$postId]);
            $msg = 'Media validation errors: ' . implode(' | ', $uploadErrors);
            if ($this->isAjax()) {
                $this->jsonResponse(['success' => false, 'message' => $msg], 422);
            } else {
                Session::setFlash('danger', $msg);
                Router::redirect(View::url('/teacher/live-activities'));
            }
            return;
        }

        $finalStatus = 'DRAFT';
        $finalMsg = "Activity post saved as Draft.";

        if ($mode === 'submit' || $mode === 'publish') {
            $wantPublish = ($mode === 'publish');
            $subRes = LiveActivityPost::submitOrPublish($postId, $wantPublish, $cap, (int)$user['id'], $roleKey, false);
            if (!$subRes['success']) {
                // Keep saved safely as DRAFT so captured photos/videos aren't lost!
                $finalMsg = 'Post saved as DRAFT, but could not submit/publish yet: ' . $subRes['message'];
                if ($this->isAjax()) {
                    $this->jsonResponse([
                        'success' => false,
                        'saved_as_draft' => true,
                        'post_id' => $postId,
                        'message' => $finalMsg,
                        'warnings' => $uploadErrors,
                    ], 422);
                } else {
                    Session::setFlash('warning', $finalMsg);
                    Router::redirect(View::url('/teacher/live-activities'));
                }
                return;
            }
            $finalStatus = $subRes['status'];
            $finalMsg = $finalStatus === 'PUBLISHED'
                ? 'Activity published immediately and eligible parents notified!'
                : 'Activity submitted for Administrator review & approval.';
        }

        if (!empty($uploadErrors)) {
            $finalMsg .= ' Warnings: ' . implode('; ', $uploadErrors);
        }

        if ($this->isAjax()) {
            $this->jsonResponse([
                'success'  => true,
                'post_id'  => $postId,
                'status'   => $finalStatus,
                'message'  => $finalMsg,
                'redirect' => View::url('/teacher/live-activities'),
            ]);
        } else {
            Session::setFlash('success', $finalMsg);
            Router::redirect(View::url('/teacher/live-activities'));
        }
    }

    public function submitExisting(string $postId): void
    {
        [$user, $teacher, $roleKey, $cap] = $this->getContext();
        $pid = (int)$postId;
        $post = LiveActivityPost::find($pid);
        if (!$teacher || !$cap['allowed'] || !$post || (int)$post['teacher_id'] !== (int)$teacher['id']) {
            Session::setFlash('danger', 'Unauthorized submission attempt.');
            Router::redirect(View::url('/teacher/live-activities'));
            return;
        }
        $wantPublish = ($_POST['mode'] ?? '') === 'publish';
        $res = LiveActivityPost::submitOrPublish($pid, $wantPublish, $cap, (int)$user['id'], $roleKey, false);
        Session::setFlash($res['success'] ? 'success' : 'danger', $res['success'] ? "Activity status updated to {$res['status']}." : $res['message']);
        Router::redirect(View::url('/teacher/live-activities'));
    }

    public function replyComment(string $postId): void
    {
        [$user, $teacher, $roleKey, $cap] = $this->getContext();
        if (!$teacher || !$cap['allowed'] || empty($cap['can_reply_comments'])) {
            Session::setFlash('danger', 'Teacher replies are not enabled for your account.');
            Router::redirect(View::url('/teacher/live-activities'));
            return;
        }
        $res = LiveActivityPost::addComment((int)$postId, (int)$user['id'], $roleKey, (string)($_POST['comment_text'] ?? ''), !empty($_POST['parent_comment_id']) ? (int)$_POST['parent_comment_id'] : null);
        Session::setFlash($res['success'] ? 'success' : 'danger', $res['success'] ? 'Reply posted.' : $res['message']);
        Router::redirect(View::url('/teacher/live-activities'));
    }
}
