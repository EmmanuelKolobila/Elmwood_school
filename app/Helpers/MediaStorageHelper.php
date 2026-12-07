<?php
/**
 * Secure Private Media Storage, Optimization & Byte-Range Streaming Helper
 * Never places student media in public webroot; validates actual file MIME bytes
 * Elmwood International School
 */

declare(strict_types=1);

namespace App\Helpers;

use App\Models\ActivitySetting;

class MediaStorageHelper
{
    public const IMAGE_EXT_MAP = [
        'image/jpeg' => 'jpg',
        'image/png'  => 'png',
        'image/webp' => 'webp',
    ];

    public const VIDEO_EXT_MAP = [
        'video/mp4'       => 'mp4',
        'video/webm'      => 'webm',
        'video/quicktime' => 'mov',
        'video/x-m4v'     => 'm4v',
    ];

    public static function getPrivateBaseDir(): string
    {
        return dirname(__DIR__, 2) . '/storage/private_uploads';
    }

    /**
     * Store a single uploaded or camera-captured image/video securely inside storage/private_uploads/live_activities
     * Validates real MIME bytes via finfo, size limit, image optimization (if GD loaded), and optional thumbnail
     */
    public static function storeUploadedMedia(
        array $file,
        int $postId,
        ?array $optionalThumbFile = null
    ): array {
        $err = $file['error'] ?? UPLOAD_ERR_NO_FILE;
        if ($err !== UPLOAD_ERR_OK) {
            return ['success' => false, 'message' => self::uploadErrorMessage((int)$err)];
        }

        $tmpPath = (string)($file['tmp_name'] ?? '');
        if ($tmpPath === '' || (!is_uploaded_file($tmpPath) && !is_file($tmpPath))) {
            return ['success' => false, 'message' => 'Uploaded media temporary file not found.'];
        }

        $cfg = ActivitySetting::get();
        $maxBytes = max(1, (int)($cfg['max_upload_size_mb'] ?? 35)) * 1024 * 1024;
        $size = (int)filesize($tmpPath);
        if ($size <= 0 || $size > $maxBytes) {
            return ['success' => false, 'message' => "File size exceeds allowed limit ({$cfg['max_upload_size_mb']} MB)."];
        }

        $finfo = new \finfo(FILEINFO_MIME_TYPE);
        $mime = (string)$finfo->file($tmpPath);

        $allowedImages = ActivitySetting::getAllowedImageMimes();
        $allowedVideos = ActivitySetting::getAllowedVideoMimes();

        $mediaType = null;
        $ext = null;
        if (in_array($mime, $allowedImages, true) && isset(self::IMAGE_EXT_MAP[$mime])) {
            $mediaType = 'image';
            $ext = self::IMAGE_EXT_MAP[$mime];
        } elseif (in_array($mime, $allowedVideos, true) && isset(self::VIDEO_EXT_MAP[$mime])) {
            $mediaType = 'video';
            $ext = self::VIDEO_EXT_MAP[$mime];
        } else {
            return ['success' => false, 'message' => "Unsupported or disallowed file content type ({$mime})."];
        }

        if ($mediaType === 'image' && (int)$cfg['allow_pictures'] !== 1) {
            return ['success' => false, 'message' => 'Picture uploads are currently disabled by administration.'];
        }
        if ($mediaType === 'video' && (int)$cfg['allow_videos'] !== 1) {
            return ['success' => false, 'message' => 'Video uploads are currently disabled by administration.'];
        }

        $subDir = 'live_activities/' . date('Y/m');
        $baseDir = self::getPrivateBaseDir() . '/' . $subDir;
        $thumbDir = $baseDir . '/thumbs';
        if (!is_dir($thumbDir)) {
            mkdir($thumbDir, 0750, true);
        }

        $token = bin2hex(random_bytes(8));
        $baseName = 'act' . $postId . '_' . date('YmdHis') . '_' . $token;
        $safeFilename = $baseName . '.' . $ext;
        $destPath = $baseDir . '/' . $safeFilename;
        $relPath = $subDir . '/' . $safeFilename;

        $moved = is_uploaded_file($tmpPath) ? move_uploaded_file($tmpPath, $destPath) : copy($tmpPath, $destPath);
        if (!$moved) {
            return ['success' => false, 'message' => 'Failed to write media to private storage.'];
        }

        $width = null;
        $height = null;
        $thumbRel = null;
        $processingStatus = 'ready';

        if ($mediaType === 'image') {
            $imgInfo = @getimagesize($destPath);
            if ($imgInfo) {
                $width = (int)$imgInfo[0];
                $height = (int)$imgInfo[1];
            }
            if (extension_loaded('gd')) {
                $opt = self::optimizeImageWithGd($destPath, $mime, $thumbDir . '/' . $baseName . '_thumb.jpg');
                if ($opt['thumb_created']) {
                    $thumbRel = $subDir . '/thumbs/' . $baseName . '_thumb.jpg';
                }
                if ($opt['width']) $width = $opt['width'];
                if ($opt['height']) $height = $opt['height'];
                clearstatcache(true, $destPath);
                $size = (int)filesize($destPath);
            } else {
                // Save client-generated thumb if supplied, else safe direct image fallback
                $thumbRel = self::saveOptionalThumbnail($optionalThumbFile, $thumbDir, $baseName, $subDir);
            }
        } else {
            // Video: attempt client-supplied poster thumb OR ffmpeg poster if installed
            $thumbRel = self::saveOptionalThumbnail($optionalThumbFile, $thumbDir, $baseName, $subDir);
            if (!$thumbRel) {
                $ffmpegThumb = self::tryFfmpegThumbnail($destPath, $thumbDir . '/' . $baseName . '_thumb.jpg');
                if ($ffmpegThumb) {
                    $thumbRel = $subDir . '/thumbs/' . $baseName . '_thumb.jpg';
                } else {
                    $processingStatus = 'fallback';
                }
            }
        }

        return [
            'success'           => true,
            'media_type'        => $mediaType,
            'storage_path'      => $relPath,
            'thumbnail_path'    => $thumbRel,
            'original_filename' => basename((string)($file['name'] ?? $safeFilename)),
            'mime_type'         => $mime,
            'file_size_bytes'   => $size,
            'width'             => $width,
            'height'            => $height,
            'processing_status' => $processingStatus,
        ];
    }

    /**
     * Save base64 data URL image (fallback for canvas camera captures if needed)
     */
    public static function storeBase64Image(string $dataUrl, int $postId): array
    {
        if (!preg_match('/^data:(image\/(?:jpeg|png|webp));base64,(.+)$/', $dataUrl, $m)) {
            return ['success' => false, 'message' => 'Invalid captured image payload.'];
        }
        $raw = base64_decode($m[2], true);
        if ($raw === false || strlen($raw) < 20) {
            return ['success' => false, 'message' => 'Captured image data is empty or corrupted.'];
        }
        $tmp = tempnam(sys_get_temp_dir(), 'cam_');
        file_put_contents($tmp, $raw);
        $ext = self::IMAGE_EXT_MAP[$m[1]] ?? 'jpg';
        $res = self::storeUploadedMedia([
            'name'     => 'camera_capture_' . date('His') . '.' . $ext,
            'tmp_name' => $tmp,
            'error'    => UPLOAD_ERR_OK,
            'size'     => strlen($raw),
        ], $postId);
        @unlink($tmp);
        return $res;
    }

    private static function saveOptionalThumbnail(?array $thumbFile, string $thumbDir, string $baseName, string $subDir): ?string
    {
        if (!$thumbFile || empty($thumbFile['tmp_name']) || ($thumbFile['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) {
            return null;
        }
        $finfo = new \finfo(FILEINFO_MIME_TYPE);
        $mime = (string)$finfo->file($thumbFile['tmp_name']);
        if (!in_array($mime, ['image/jpeg', 'image/png', 'image/webp'], true)) {
            return null;
        }
        $ext = self::IMAGE_EXT_MAP[$mime];
        $fname = $baseName . '_thumb.' . $ext;
        $dest = $thumbDir . '/' . $fname;
        $ok = is_uploaded_file($thumbFile['tmp_name']) ? move_uploaded_file($thumbFile['tmp_name'], $dest) : copy($thumbFile['tmp_name'], $dest);
        return $ok ? ($subDir . '/thumbs/' . $fname) : null;
    }

    private static function optimizeImageWithGd(string $filePath, string $mime, string $thumbPath): array
    {
        $out = ['thumb_created' => false, 'width' => null, 'height' => null];
        $src = match ($mime) {
            'image/jpeg' => @imagecreatefromjpeg($filePath),
            'image/png'  => @imagecreatefrompng($filePath),
            'image/webp' => function_exists('imagecreatefromwebp') ? @imagecreatefromwebp($filePath) : false,
            default      => false,
        };
        if (!$src) return $out;

        $w = imagesx($src);
        $h = imagesy($src);
        $maxDim = 1920;

        if ($w > $maxDim || $h > $maxDim) {
            $scale = min($maxDim / $w, $maxDim / $h);
            $nw = max(1, (int)round($w * $scale));
            $nh = max(1, (int)round($h * $scale));
            $resized = imagecreatetruecolor($nw, $nh);
            if ($mime === 'image/png') {
                imagealphablending($resized, false);
                imagesavealpha($resized, true);
            }
            imagecopyresampled($resized, $src, 0, 0, 0, 0, $nw, $nh, $w, $h);
            if ($mime === 'image/jpeg') imagejpeg($resized, $filePath, 84);
            elseif ($mime === 'image/png') imagepng($resized, $filePath, 6);
            elseif ($mime === 'image/webp' && function_exists('imagewebp')) imagewebp($resized, $filePath, 82);
            imagedestroy($resized);
            $w = $nw;
            $h = $nh;
        }

        // Generate 480px JPEG thumbnail
        $thumbScale = min(480 / max(1, $w), 480 / max(1, $h), 1);
        $tw = max(1, (int)round($w * $thumbScale));
        $th = max(1, (int)round($h * $thumbScale));
        $thumbImg = imagecreatetruecolor($tw, $th);
        $white = imagecolorallocate($thumbImg, 255, 255, 255);
        imagefill($thumbImg, 0, 0, $white);
        imagecopyresampled($thumbImg, $src, 0, 0, 0, 0, $tw, $th, imagesx($src), imagesy($src));
        $out['thumb_created'] = @imagejpeg($thumbImg, $thumbPath, 80);
        imagedestroy($thumbImg);
        imagedestroy($src);

        $out['width'] = $w;
        $out['height'] = $h;
        return $out;
    }

    private static function tryFfmpegThumbnail(string $videoPath, string $thumbPath): bool
    {
        if (!function_exists('shell_exec')) return false;
        $probeCmd = PHP_OS_FAMILY === 'Windows' ? 'where ffmpeg 2>NUL' : 'which ffmpeg 2>/dev/null';
        $ffmpegOut = trim((string)@shell_exec($probeCmd));
        $bin = $ffmpegOut !== '' ? trim(explode("\n", $ffmpegOut)[0]) : '';
        if ($bin === '' || !is_file($bin)) return false;
        $cmd = escapeshellcmd($bin) . ' -y -ss 00:00:01 -i ' . escapeshellarg($videoPath) . ' -vframes 1 -q:v 4 ' . escapeshellarg($thumbPath) . ' 2>&1';
        @shell_exec($cmd);
        return is_file($thumbPath) && filesize($thumbPath) > 0;
    }

    /**
     * Stream private media safely with HTTP Byte-Range support (for smooth mobile video seek)
     */
    public static function streamPrivateFile(string $relPath, string $mimeType, bool $download = false, ?string $downloadName = null): void
    {
        $cleanRel = str_replace(['..', '\\'], ['', '/'], ltrim($relPath, '/'));
        $fullPath = self::getPrivateBaseDir() . '/' . $cleanRel;
        if (!is_file($fullPath)) {
            http_response_code(404);
            echo 'Media file not found.';
            return;
        }

        while (ob_get_level() > 0) {
            ob_end_clean();
        }

        $size = (int)filesize($fullPath);
        $disp = $download ? 'attachment' : 'inline';
        $fname = preg_replace('/[^A-Za-z0-9._-]/', '_', $downloadName ?: basename($fullPath));

        header('Content-Type: ' . $mimeType);
        header("Content-Disposition: {$disp}; filename=\"{$fname}\"");
        header('X-Content-Type-Options: nosniff');
        header('Cache-Control: private, max-age=3600');
        header('Accept-Ranges: bytes');

        if ($download || !str_starts_with($mimeType, 'video/') || empty($_SERVER['HTTP_RANGE'])) {
            header('Content-Length: ' . $size);
            readfile($fullPath);
            return;
        }

        // Byte-Range support for MP4/WebM streaming on iOS Safari & Chrome Mobile
        $range = $_SERVER['HTTP_RANGE'];
        if (preg_match('/bytes=(\d*)-(\d*)/', $range, $m)) {
            $start = $m[1] !== '' ? (int)$m[1] : 0;
            $end = $m[2] !== '' ? (int)$m[2] : ($size - 1);
            $end = min($end, $size - 1);
            if ($start > $end || $start >= $size) {
                http_response_code(416);
                header("Content-Range: bytes */{$size}");
                return;
            }
            $length = $end - $start + 1;
            http_response_code(206);
            header("Content-Range: bytes {$start}-{$end}/{$size}");
            header("Content-Length: {$length}");

            $fp = fopen($fullPath, 'rb');
            fseek($fp, $start);
            $remaining = $length;
            while ($remaining > 0 && !feof($fp)) {
                $chunk = fread($fp, min(65536, $remaining));
                if ($chunk === false) break;
                echo $chunk;
                $remaining -= strlen($chunk);
            }
            fclose($fp);
            return;
        }

        header('Content-Length: ' . $size);
        readfile($fullPath);
    }

    public static function getStorageStats(): array
    {
        $row = Database::fetchOne("
            SELECT COUNT(*) as total_files,
                   COALESCE(SUM(CASE WHEN media_type = 'image' AND status = 'active' THEN 1 ELSE 0 END), 0) as active_images,
                   COALESCE(SUM(CASE WHEN media_type = 'video' AND status = 'active' THEN 1 ELSE 0 END), 0) as active_videos,
                   COALESCE(SUM(CASE WHEN status = 'archived' THEN 1 ELSE 0 END), 0) as archived_files,
                   COALESCE(SUM(CASE WHEN status = 'removed' THEN 1 ELSE 0 END), 0) as removed_files,
                   COALESCE(SUM(CASE WHEN status != 'removed' THEN file_size_bytes ELSE 0 END), 0) as total_bytes,
                   COALESCE(SUM(CASE WHEN media_type = 'image' AND status != 'removed' THEN file_size_bytes ELSE 0 END), 0) as image_bytes,
                   COALESCE(SUM(CASE WHEN media_type = 'video' AND status != 'removed' THEN file_size_bytes ELSE 0 END), 0) as video_bytes
            FROM school_activity_media
        ") ?: [];

        $row['formatted_total'] = self::formatBytes((int)($row['total_bytes'] ?? 0));
        $row['formatted_images'] = self::formatBytes((int)($row['image_bytes'] ?? 0));
        $row['formatted_videos'] = self::formatBytes((int)($row['video_bytes'] ?? 0));
        $row['gd_available'] = extension_loaded('gd');
        return $row;
    }

    public static function formatBytes(int $bytes): string
    {
        if ($bytes < 1024) return $bytes . ' B';
        if ($bytes < 1048576) return round($bytes / 1024, 1) . ' KB';
        if ($bytes < 1073741824) return round($bytes / 1048576, 2) . ' MB';
        return round($bytes / 1073741824, 2) . ' GB';
    }

    private static function uploadErrorMessage(int $code): string
    {
        return match ($code) {
            UPLOAD_ERR_INI_SIZE, UPLOAD_ERR_FORM_SIZE => 'Uploaded file exceeds server upload_max_filesize limit.',
            UPLOAD_ERR_PARTIAL                        => 'Upload was interrupted before completion. Please try again.',
            UPLOAD_ERR_NO_FILE                        => 'No media file was received.',
            default                                   => "File upload failed (error code {$code}).",
        };
    }
}
