<?php
use App\Helpers\View;
?>
<div class="row align-items-center mb-4">
    <div class="col-md-7">
        <h2 class="h4 fw-bold mb-1" style="color: var(--eis-primary);">
            <i class="fa-solid fa-book-open-reader me-2"></i>Class Learning & Homework Hub
        </h2>
        <p class="text-muted small mb-0">
            Student: <strong><?= View::e($activeChild['first_name'] . ' ' . $activeChild['last_name']) ?></strong> &bull; 
            Class: <strong><?= View::e($activeChild['class_name']) ?> (<?= View::e($activeChild['class_nickname'] ?: 'Class') ?>)</strong>
        </p>
    </div>
    <div class="col-md-5 text-md-end mt-3 mt-md-0">
        <a href="<?= View::url('/parent/dashboard?child_id=' . $activeChild['id']) ?>" class="btn btn-light border">
            <i class="fa-solid fa-arrow-left me-1"></i> Dashboard
        </a>
    </div>
</div>

<div class="row g-4">
    <!-- Homework & Class Assignments -->
    <div class="col-lg-6">
        <div class="card border-0 shadow-sm rounded-4 bg-white h-100">
            <div class="card-header bg-white border-0 py-3 px-4 d-flex justify-content-between align-items-center">
                <h5 class="fw-bold mb-0" style="color: var(--eis-primary);">
                    <i class="fa-solid fa-list-check me-2"></i>Active Homework Assignments
                </h5>
                <span class="badge bg-light text-muted border"><?= count($assignments) ?></span>
            </div>
            <div class="card-body p-4 pt-2">
                <?php if (empty($assignments)): ?>
                    <div class="text-center py-4">
                        <i class="fa-solid fa-check-double text-muted fa-2x mb-2"></i>
                        <p class="text-muted small mb-0">No pending homework assignments posted for <?= View::e($activeChild['first_name']) ?>'s class.</p>
                    </div>
                <?php else: ?>
                    <div class="d-flex flex-column gap-3">
                        <?php foreach ($assignments as $asg): ?>
                            <div class="p-3 rounded-4 border bg-light shadow-none">
                                <div class="d-flex justify-content-between align-items-start mb-1">
                                    <h6 class="fw-bold text-dark mb-0"><?= View::e($asg['title']) ?></h6>
                                    <span class="badge bg-primary-subtle text-primary border border-primary-subtle" style="font-size: 0.72rem;">
                                        <?= View::e($asg['subject_name']) ?>
                                    </span>
                                </div>
                                <?php if (!empty($asg['description'])): ?>
                                    <p class="text-muted small mb-2"><?= View::e($asg['description']) ?></p>
                                <?php endif; ?>
                                <div class="d-flex align-items-center justify-content-between pt-2 border-top" style="font-size: 0.78rem;">
                                    <span class="text-muted">
                                        <i class="fa-regular fa-clock me-1 text-danger"></i>Due Date: <strong><?= date('d M Y', strtotime($asg['due_date'])) ?></strong>
                                    </span>
                                    <?php if (!empty($asg['attachment_path'])): ?>
                                        <a href="<?= View::asset($asg['attachment_path']) ?>" target="_blank" class="btn btn-sm btn-primary-eis py-0 px-2" style="font-size: 0.75rem;">
                                            <i class="fa-solid fa-download me-1"></i> Attachment
                                        </a>
                                    <?php endif; ?>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Study Notes & Resource Documents -->
    <div class="col-lg-6">
        <div class="card border-0 shadow-sm rounded-4 bg-white h-100">
            <div class="card-header bg-white border-0 py-3 px-4 d-flex justify-content-between align-items-center">
                <h5 class="fw-bold mb-0" style="color: var(--eis-primary);">
                    <i class="fa-solid fa-folder-open me-2"></i>Teacher Shared Study Notes
                </h5>
                <span class="badge bg-light text-muted border"><?= count($materials) ?></span>
            </div>
            <div class="card-body p-4 pt-2">
                <?php if (empty($materials)): ?>
                    <div class="text-center py-4">
                        <i class="fa-solid fa-file-pdf text-muted fa-2x mb-2"></i>
                        <p class="text-muted small mb-0">No study notes or worksheets shared yet for this class.</p>
                    </div>
                <?php else: ?>
                    <div class="d-flex flex-column gap-3">
                        <?php foreach ($materials as $mat): ?>
                            <div class="p-3 rounded-4 border bg-light shadow-none d-flex align-items-center justify-content-between">
                                <div class="d-flex align-items-center gap-3">
                                    <div style="width: 42px; height: 42px; border-radius: 12px; background: var(--eis-accent); color: var(--eis-primary); display: flex; align-items: center; justify-content: center; font-size: 1.15rem;">
                                        <i class="fa-solid fa-file-pdf"></i>
                                    </div>
                                    <div>
                                        <div class="fw-bold text-dark" style="font-size: 0.9rem;"><?= View::e($mat['title']) ?></div>
                                        <small class="text-muted"><?= View::e($mat['subject_name']) ?> &bull; <?= round((int)$mat['file_size'] / 1024, 1) ?> KB</small>
                                    </div>
                                </div>
                                <a href="<?= View::asset($mat['file_path']) ?>" target="_blank" class="btn btn-sm btn-primary-eis py-1 px-3" style="font-size: 0.78rem;">
                                    <i class="fa-solid fa-download me-1"></i> Download
                                </a>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
