<?php
use App\Helpers\MediaStorageHelper;
use App\Helpers\View;
?>
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <div>
        <h3 class="fw-bold mb-1" style="color:#5d7936;"><i class="fa-solid fa-photo-film me-2"></i>Central Media Gallery</h3>
        <p class="text-muted small mb-0">
            Browse, preview, archive, or remove student photos and videos. Active items: <?= (int)($storageStats['active_images'] ?? 0) ?> pictures, <?= (int)($storageStats['active_videos'] ?? 0) ?> videos (<?= View::e($storageStats['formatted_total'] ?? '0 B') ?>).
        </p>
    </div>
</div>

<div class="card border-0 shadow-sm mb-3" style="border-radius:14px;">
    <div class="card-body">
        <form method="GET" action="<?= View::url('/admin/live-activities/gallery') ?>" class="row g-2 align-items-end">
            <div class="col-md-2">
                <label class="form-label small fw-semibold text-muted mb-1">Media Type</label>
                <select name="media_type" class="form-select form-select-sm">
                    <option value="">All Media</option>
                    <option value="image" <?= $mediaType === 'image' ? 'selected' : '' ?>>Pictures Only</option>
                    <option value="video" <?= $mediaType === 'video' ? 'selected' : '' ?>>Videos Only</option>
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label small fw-semibold text-muted mb-1">Class</label>
                <select name="class_id" class="form-select form-select-sm">
                    <option value="">All Classes</option>
                    <?php foreach ($classes as $cl): ?>
                        <option value="<?= (int)$cl['id'] ?>" <?= (int)($filters['class_id'] ?? 0) === (int)$cl['id'] ? 'selected' : '' ?>><?= View::e($cl['nickname'] ?: $cl['name']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label small fw-semibold text-muted mb-1">Teacher</label>
                <select name="teacher_id" class="form-select form-select-sm">
                    <option value="">All Teachers</option>
                    <?php foreach ($teachers as $tr): ?>
                        <option value="<?= (int)$tr['teacher_id'] ?>" <?= (int)($filters['teacher_id'] ?? 0) === (int)$tr['teacher_id'] ? 'selected' : '' ?>><?= View::e($tr['first_name'] . ' ' . $tr['last_name']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label small fw-semibold text-muted mb-1">Student</label>
                <select name="student_id" class="form-select form-select-sm">
                    <option value="">All Students</option>
                    <?php foreach ($students as $st): ?>
                        <option value="<?= (int)$st['id'] ?>" <?= (int)$studentId === (int)$st['id'] ? 'selected' : '' ?>><?= View::e($st['first_name'] . ' ' . $st['last_name']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label small fw-semibold text-muted mb-1">Media Status</label>
                <select name="media_status" class="form-select form-select-sm">
                    <option value="">Active &amp; Archived</option>
                    <option value="active" <?= $mediaStatus === 'active' ? 'selected' : '' ?>>Active</option>
                    <option value="archived" <?= $mediaStatus === 'archived' ? 'selected' : '' ?>>Archived</option>
                    <option value="removed" <?= $mediaStatus === 'removed' ? 'selected' : '' ?>>Removed</option>
                </select>
            </div>
            <div class="col-md-2 d-flex gap-1">
                <button type="submit" class="btn btn-sm text-white fw-semibold flex-grow-1" style="background:#5d7936;">Filter</button>
                <a href="<?= View::url('/admin/live-activities/gallery') ?>" class="btn btn-sm btn-outline-secondary">Reset</a>
            </div>
        </form>
    </div>
</div>

<?php if (empty($mediaItems)): ?>
    <div class="card border-0 shadow-sm text-center py-5" style="border-radius:14px;">
        <p class="text-muted mb-0">No media files match these filters.</p>
    </div>
<?php else: ?>
    <div class="row g-3">
        <?php foreach ($mediaItems as $m): ?>
            <div class="col-6 col-md-4 col-lg-3">
                <div class="card border-0 shadow-sm h-100" style="border-radius:14px;">
                    <div class="p-2">
                        <?php if ($m['media_type'] === 'image'): ?>
                            <a href="<?= View::url('/live-activities/media/' . (int)$m['id']) ?>" target="_blank">
                                <img src="<?= View::url('/live-activities/media/' . (int)$m['id'] . (!empty($m['thumbnail_path']) ? '?thumb=1' : '')) ?>"
                                     alt="Media" class="w-100 rounded" style="height:170px; object-fit:cover;">
                            </a>
                        <?php else: ?>
                            <video controls preload="metadata" class="w-100 rounded" style="height:170px; background:#000;"
                                   <?= !empty($m['thumbnail_path']) ? 'poster="' . View::url('/live-activities/media/' . (int)$m['id'] . '?thumb=1') . '"' : '' ?>>
                                <source src="<?= View::url('/live-activities/media/' . (int)$m['id']) ?>" type="<?= View::e($m['mime_type']) ?>">
                            </video>
                        <?php endif; ?>
                    </div>
                    <div class="card-body pt-1 pb-2 px-3 small">
                        <div class="fw-semibold text-truncate"><?= View::e($m['post_title']) ?></div>
                        <div class="text-muted text-truncate"><?= View::e($m['class_nickname'] ?: $m['class_name']) ?> &bull; <?= View::e($m['uploader_first']) ?></div>
                        <div class="d-flex justify-content-between align-items-center mt-1">
                            <span class="text-muted"><?= MediaStorageHelper::formatBytes((int)$m['file_size_bytes']) ?></span>
                            <span class="badge bg-<?= $m['status'] === 'active' ? 'success' : ($m['status'] === 'archived' ? 'secondary' : 'danger') ?>"><?= View::e($m['status']) ?></span>
                        </div>
                    </div>
                    <div class="card-footer bg-white border-top-0 pt-0 px-3 pb-3 d-flex gap-1">
                        <?php if ($m['status'] === 'active'): ?>
                            <form method="POST" action="<?= View::url('/admin/live-activities/media/moderate/' . (int)$m['id']) ?>" class="flex-grow-1">
                                <?= View::csrfField() ?>
                                <input type="hidden" name="status" value="archived">
                                <button type="submit" class="btn btn-xs btn-outline-secondary w-100">Archive</button>
                            </form>
                            <form method="POST" action="<?= View::url('/admin/live-activities/media/moderate/' . (int)$m['id']) ?>" class="flex-grow-1" onsubmit="return confirm('Remove from parent view immediately?');">
                                <?= View::csrfField() ?>
                                <input type="hidden" name="status" value="removed">
                                <button type="submit" class="btn btn-xs btn-outline-danger w-100">Remove</button>
                            </form>
                        <?php else: ?>
                            <form method="POST" action="<?= View::url('/admin/live-activities/media/moderate/' . (int)$m['id']) ?>" class="flex-grow-1">
                                <?= View::csrfField() ?>
                                <input type="hidden" name="status" value="active">
                                <button type="submit" class="btn btn-xs btn-outline-success w-100">Restore</button>
                            </form>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>
