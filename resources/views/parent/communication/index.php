<?php
use App\Helpers\View;
?>
<div class="row align-items-center mb-4">
    <div class="col-md-7">
        <h2 class="h4 fw-bold mb-1" style="color: var(--eis-primary);">
            <i class="fa-solid fa-bullhorn me-2"></i>Announcements &amp; Messages
        </h2>
        <p class="text-muted small mb-0">Official circulars, school notices, and broadcast messages from Elmwood International School</p>
    </div>
    <div class="col-md-5 text-md-end mt-3 mt-md-0">
        <a href="<?= View::url('/parent/dashboard') ?>" class="btn btn-light border">
            <i class="fa-solid fa-arrow-left me-1"></i> Dashboard
        </a>
    </div>
</div>

<!-- Section 1: Direct Broadcast Messages Received -->
<div class="card border-0 shadow-sm rounded-4 bg-white overflow-hidden mb-4">
    <div class="card-header bg-white border-0 py-3 px-4 d-flex justify-content-between align-items-center">
        <div>
            <h5 class="fw-bold mb-0" style="color: var(--eis-primary);">
                <i class="fa-solid fa-envelope-open-text me-2"></i>Direct Parent Messages
            </h5>
            <small class="text-muted">Targeted communications sent to your account</small>
        </div>
    </div>
    <div class="card-body p-0">
        <?php if (empty($messages)): ?>
            <div class="text-center py-4 text-muted">
                <i class="fa-solid fa-inbox fa-2x mb-2 text-muted"></i>
                <p class="mb-0">No direct broadcast messages in your inbox.</p>
            </div>
        <?php else: ?>
            <div class="list-group list-group-flush">
                <?php foreach ($messages as $m): ?>
                    <div class="list-group-item p-3 p-md-4 <?= (int)$m['is_read'] === 0 ? 'bg-light' : '' ?>">
                        <div class="d-flex justify-content-between align-items-start mb-2">
                            <div>
                                <span class="badge bg-light text-dark border me-1"><?= View::e($m['recipient_group']) ?></span>
                                <?php if ((int)$m['is_read'] === 0): ?>
                                    <span class="badge bg-warning text-dark">New</span>
                                <?php endif; ?>
                                <h5 class="fw-bold text-dark mt-1 mb-1"><?= View::e($m['title']) ?></h5>
                            </div>
                            <small class="text-muted text-nowrap">
                                <?= date('d M Y, H:i', strtotime($m['created_at'])) ?>
                            </small>
                        </div>

                        <div class="p-3 rounded-3 bg-white border mb-2 text-dark" style="white-space: pre-wrap; font-size: 0.92rem; line-height: 1.6;">
                            <?= View::e($m['content']) ?>
                        </div>

                        <div class="d-flex justify-content-between align-items-center">
                            <small class="text-muted">
                                Sent by: <strong><?= View::e($m['sender_first_name'] . ' ' . $m['sender_last_name']) ?></strong>
                            </small>

                            <div class="d-flex align-items-center gap-2">
                                <?php if (!empty($m['attachment_path'])): ?>
                                    <a href="<?= View::asset($m['attachment_path']) ?>" target="_blank" class="btn btn-sm btn-outline-primary">
                                        <i class="fa-solid fa-download me-1"></i> Attachment
                                    </a>
                                <?php endif; ?>

                                <?php if ((int)$m['is_read'] === 0): ?>
                                    <a href="<?= View::url('/parent/announcements/read/' . $m['id']) ?>" class="btn btn-sm btn-light border">
                                        <i class="fa-solid fa-check me-1"></i> Mark as Read
                                    </a>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</div>

<!-- Section 2: School-wide Notice Board -->
<div class="card border-0 shadow-sm rounded-4 bg-white overflow-hidden mb-4">
    <div class="card-header bg-white border-0 py-3 px-4">
        <h5 class="fw-bold mb-0" style="color: var(--eis-primary);">
            <i class="fa-solid fa-clipboard-list me-2"></i>Campus Notice Board
        </h5>
        <small class="text-muted">General notices &amp; calendar announcements</small>
    </div>
    <div class="card-body p-4 pt-1">
        <?php if (empty($schoolAnnouncements)): ?>
            <p class="text-muted text-center py-3 mb-0">No active general notices at this time.</p>
        <?php else: ?>
            <div class="row g-3">
                <?php foreach ($schoolAnnouncements as $ann): ?>
                    <div class="col-md-6">
                        <div class="card border rounded-3 p-3 h-100 bg-white" style="border-left: 4px solid var(--eis-primary) !important;">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <span class="badge bg-primary-subtle text-primary border border-primary-subtle"><?= View::e($ann['badge'] ?: 'Notice') ?></span>
                                <small class="text-muted"><?= date('d M Y', strtotime($ann['start_date'])) ?></small>
                            </div>
                            <h6 class="fw-bold text-dark mb-2"><?= View::e($ann['title']) ?></h6>
                            <p class="small text-muted mb-0" style="font-size: 0.85rem; line-height: 1.5;">
                                <?= View::e($ann['content']) ?>
                            </p>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</div>
