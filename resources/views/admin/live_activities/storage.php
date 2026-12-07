<?php
use App\Helpers\MediaStorageHelper;
use App\Helpers\View;
?>
<div class="mb-3">
    <h3 class="fw-bold mb-1" style="color:#5d7936;"><i class="fa-solid fa-hard-drive me-2"></i>Media Storage &amp; Optimization Management</h3>
    <p class="text-muted small mb-0">Private authenticated storage under <code>storage/private_uploads/live_activities/</code> with retention policy (<?= (int)($settings['media_retention_days'] ?? 365) ?> days).</p>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-3">
        <div class="card border-0 shadow-sm h-100" style="border-radius:14px; border-left:4px solid #5d7936 !important;">
            <div class="card-body">
                <div class="small text-muted">Total Storage Used</div>
                <div class="fs-4 fw-bold" style="color:#5d7936;"><?= View::e($stats['formatted_total'] ?? '0 B') ?></div>
                <small class="text-muted"><?= (int)($stats['total_files'] ?? 0) ?> total file records</small>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm h-100" style="border-radius:14px; border-left:4px solid #2d7aa6 !important;">
            <div class="card-body">
                <div class="small text-muted">Pictures Storage</div>
                <div class="fs-4 fw-bold text-primary"><?= View::e($stats['formatted_images'] ?? '0 B') ?></div>
                <small class="text-muted"><?= (int)($stats['active_images'] ?? 0) ?> active image(s)</small>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm h-100" style="border-radius:14px; border-left:4px solid #6c5ce7 !important;">
            <div class="card-body">
                <div class="small text-muted">Videos Storage</div>
                <div class="fs-4 fw-bold" style="color:#6c5ce7;"><?= View::e($stats['formatted_videos'] ?? '0 B') ?></div>
                <small class="text-muted"><?= (int)($stats['active_videos'] ?? 0) ?> active video(s)</small>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm h-100" style="border-radius:14px; border-left:4px solid #d97706 !important;">
            <div class="card-body">
                <div class="small text-muted">Server Image Processor (GD)</div>
                <div class="fs-5 fw-bold mt-1">
                    <?php if (!empty($stats['gd_available'])): ?>
                        <span class="text-success">Active (Auto-Resize &amp; Thumbs)</span>
                    <?php else: ?>
                        <span class="text-warning">Fallback Mode (ext-gd off)</span>
                    <?php endif; ?>
                </div>
                <small class="text-muted">Enable <code>extension=gd</code> in php.ini &amp; FFmpeg for server transcoding</small>
            </div>
        </div>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-5">
        <div class="card border-0 shadow-sm" style="border-radius:14px;">
            <div class="card-header bg-white py-3"><h6 class="fw-bold mb-0">Storage Breakdown by Class</h6></div>
            <div class="table-responsive">
                <table class="table table-sm align-middle mb-0 small">
                    <thead class="table-light"><tr><th>Class</th><th class="text-center">Files</th><th class="text-end">Used</th></tr></thead>
                    <tbody>
                        <?php foreach ($topClasses as $tc): ?>
                            <tr>
                                <td><?= View::e($tc['nickname'] ?: $tc['name']) ?></td>
                                <td class="text-center"><?= (int)$tc['file_count'] ?></td>
                                <td class="text-end fw-semibold"><?= MediaStorageHelper::formatBytes((int)$tc['total_bytes']) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="col-lg-7">
        <div class="card border-0 shadow-sm" style="border-radius:14px;">
            <div class="card-header bg-white py-3"><h6 class="fw-bold mb-0">Archived &amp; Removed Media Queue (Authorised Purge)</h6></div>
            <div class="table-responsive">
                <table class="table table-sm align-middle mb-0 small">
                    <thead class="table-light"><tr><th>File</th><th>Post</th><th>Status</th><th>Size</th><th class="text-end">Action</th></tr></thead>
                    <tbody>
                        <?php if (empty($removedOrArchived)): ?>
                            <tr><td colspan="5" class="text-center text-muted py-4">No archived or removed media queued.</td></tr>
                        <?php else: ?>
                            <?php foreach ($removedOrArchived as $rm): ?>
                                <tr>
                                    <td><code><?= View::e($rm['original_filename']) ?></code></td>
                                    <td><?= View::e($rm['post_title']) ?></td>
                                    <td><span class="badge bg-<?= $rm['status'] === 'removed' ? 'danger' : 'secondary' ?>"><?= View::e($rm['status']) ?></span></td>
                                    <td><?= MediaStorageHelper::formatBytes((int)$rm['file_size_bytes']) ?></td>
                                    <td class="text-end">
                                        <form method="POST" action="<?= View::url('/admin/live-activities/storage/purge') ?>" onsubmit="return confirm('Permanently delete this binary file from disk? This cannot be undone.');">
                                            <?= View::csrfField() ?>
                                            <input type="hidden" name="media_id" value="<?= (int)$rm['id'] ?>">
                                            <button type="submit" class="btn btn-xs btn-outline-danger">Purge File</button>
                                        </form>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
