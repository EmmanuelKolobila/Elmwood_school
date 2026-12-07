<?php
/**
 * Authenticated Private Media Delivery Controller
 * Serves private student activity media & consent docs ONLY after strict RBAC & consent validation
 * Elmwood International School
 */

declare(strict_types=1);

namespace App\Controllers;

use App\Helpers\Auth;
use App\Helpers\MediaStorageHelper;
use App\Models\ActivitySetting;
use App\Models\LiveActivityPost;
use App\Models\ParentModel;
use App\Models\StudentMediaConsent;

class LiveMediaController
{
    public function serve(string $id): void
    {
        if (!Auth::check()) {
            http_response_code(401);
            echo 'Authentication required.';
            return;
        }

        $user = Auth::user();
        $roleKey = Auth::primaryRole();
        $mediaId = (int)$id;

        $media = LiveActivityPost::authorizeMediaAccess($mediaId, $user, $roleKey);
        if (!$media) {
            http_response_code(403);
            echo 'Access denied or media no longer available.';
            return;
        }

        $isThumb = !empty($_GET['thumb']) && !empty($media['thumbnail_path']);
        $isDownload = !empty($_GET['download']);

        if ($isDownload && $roleKey === 'parent') {
            $cfg = ActivitySetting::get();
            if ((int)($cfg['allow_parent_downloads'] ?? 0) !== 1) {
                http_response_code(403);
                echo 'Media downloads are disabled by school policy.';
                return;
            }
        }

        // Record parent engagement metric
        if ($roleKey === 'parent') {
            $parent = ParentModel::findByUserId((int)$user['id']);
            $viewType = $isDownload ? 'media_download' : ($media['media_type'] === 'video' ? 'video_play' : 'media_view');
            LiveActivityPost::recordView((int)$media['post_id'], $mediaId, (int)$user['id'], $parent ? (int)$parent['id'] : null, null, $viewType);
        }

        if ($isThumb) {
            MediaStorageHelper::streamPrivateFile($media['thumbnail_path'], 'image/jpeg', false, 'thumb_' . $media['original_filename'] . '.jpg');
            return;
        }

        MediaStorageHelper::streamPrivateFile(
            $media['storage_path'],
            $media['mime_type'],
            $isDownload,
            $media['original_filename']
        );
    }

    public function serveConsentDoc(string $studentId): void
    {
        if (!Auth::check()) {
            http_response_code(401);
            echo 'Authentication required.';
            return;
        }

        $user = Auth::user();
        $roleKey = Auth::primaryRole();
        $sid = (int)$studentId;

        $allowed = in_array($roleKey, ['super_admin', 'admin', 'principal', 'head_teacher'], true);
        if (!$allowed && $roleKey === 'parent') {
            $parent = ParentModel::findByUserId((int)$user['id']);
            $childIds = $parent ? array_map(fn($c) => (int)$c['id'], $parent['children'] ?? []) : [];
            $allowed = in_array($sid, $childIds, true);
        }

        if (!$allowed) {
            http_response_code(403);
            echo 'Unauthorized consent documentation access.';
            return;
        }

        $consent = StudentMediaConsent::getForStudent($sid);
        if (empty($consent['documentation_path'])) {
            http_response_code(404);
            echo 'No documentation file attached.';
            return;
        }

        $ext = strtolower(pathinfo($consent['documentation_path'], PATHINFO_EXTENSION));
        $mime = match ($ext) {
            'pdf' => 'application/pdf',
            'png' => 'image/png',
            default => 'image/jpeg',
        };
        MediaStorageHelper::streamPrivateFile($consent['documentation_path'], $mime, false, 'consent_student_' . $sid . '.' . $ext);
    }
}
