<?php
use App\Helpers\View;
use App\Helpers\Session;
?>
<div class="row align-items-center mb-4">
    <div class="col-md-7">
        <h2 class="h4 fw-bold mb-1" style="color: var(--eis-primary);">
            <i class="fa-solid fa-file-invoice me-2"></i>Term Report Cards
        </h2>
        <p class="text-muted small mb-0">
            <?= $currentTerm ? View::e($currentTerm['name'] . ' &bull; ' . $currentTerm['year_name']) : 'Academic Year 2025/2026' ?> &bull; 
            Generate grades, record personalized teacher comments, and preview official report cards
        </p>
    </div>
    <div class="col-md-5 text-md-end mt-3 mt-md-0">
        <?php if ($selectedClassId > 0 && $currentYear && $currentTerm): ?>
            <form method="POST" action="<?= View::url('/teacher/report-cards/batch-generate') ?>" class="d-inline" onsubmit="return confirm('Recalculate report cards for all students in this class based on their current assessment results and attendance?');">
                <input type="hidden" name="csrf_token" value="<?= View::e(Session::getCsrfToken()) ?>">
                <input type="hidden" name="class_id" value="<?= (int)$selectedClassId ?>">
                <input type="hidden" name="year_id" value="<?= (int)$currentYear['id'] ?>">
                <input type="hidden" name="term_id" value="<?= (int)$currentTerm['id'] ?>">
                <button type="submit" class="btn btn-primary-eis shadow-sm">
                    <i class="fa-solid fa-arrows-rotate me-1"></i> Generate / Recalculate Class Cards
                </button>
            </form>
        <?php endif; ?>
    </div>
</div>

<!-- Class Filter Bar -->
<div class="card border-0 shadow-sm rounded-4 mb-4 bg-white">
    <div class="card-body p-3">
        <form method="GET" action="<?= View::url('/teacher/report-cards') ?>" class="row g-2 align-items-center">
            <div class="col-md-8">
                <label class="form-label small fw-semibold text-muted mb-1">Select Assigned Class:</label>
                <select name="class_id" class="form-select" onchange="this.form.submit()">
                    <?php foreach ($assignedClasses as $ac): ?>
                        <option value="<?= $ac['id'] ?>" <?= $selectedClassId === (int)$ac['id'] ? 'selected' : '' ?>>
                            <?= View::e($ac['name']) ?> (<?= View::e($ac['nickname'] ?: 'Class') ?>)
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-4 d-flex align-items-end">
                <button type="submit" class="btn btn-light border w-100" style="height: 38px;">
                    <i class="fa-solid fa-filter me-1"></i> Switch Class
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Report Cards Table -->
<div class="card border-0 shadow-sm rounded-4 bg-white overflow-hidden mb-4">
    <div class="card-header bg-white border-0 py-3 px-4 d-flex justify-content-between align-items-center">
        <div>
            <h5 class="fw-bold mb-0" style="color: var(--eis-primary);">
                <?= View::e($selectedClass['name'] ?? 'Class') ?> (<?= View::e($selectedClass['nickname'] ?? '') ?>) - Student Report Cards
            </h5>
            <small class="text-muted"><?= count($students) ?> students enrolled</small>
        </div>
    </div>
    <div class="card-body p-0">
        <?php if (empty($students)): ?>
            <div class="text-center py-5">
                <i class="fa-solid fa-file-circle-exclamation text-muted fa-3x mb-3"></i>
                <p class="text-muted">No students in this class.</p>
            </div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light" style="font-size: 0.8rem; text-transform: uppercase;">
                        <tr>
                            <th class="ps-4">Student</th>
                            <th>Card Status</th>
                            <th>Teacher Comments</th>
                            <th>Approval Status</th>
                            <th>Parent Portal</th>
                            <th class="text-end pe-4">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($students as $st): ?>
                            <tr>
                                <td class="ps-4">
                                    <div class="d-flex align-items-center gap-2">
                                        <div style="width: 34px; height: 34px; border-radius: 50%; background: var(--eis-primary-subtle); color: var(--eis-primary); display: flex; align-items: center; justify-content: center; font-weight: 700; font-size: 0.85rem;">
                                            <?= strtoupper(substr($st['first_name'], 0, 1)) ?>
                                        </div>
                                        <div>
                                            <div class="fw-semibold text-dark"><?= View::e($st['first_name'] . ' ' . $st['last_name']) ?></div>
                                            <small class="text-muted"><?= View::e($st['student_code']) ?></small>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <?php if (!empty($st['report_card_id'])): ?>
                                        <span class="badge bg-success-subtle text-success border border-success-subtle">
                                            <i class="fa-solid fa-check me-1"></i>Generated
                                        </span>
                                    <?php else: ?>
                                        <span class="badge bg-light text-muted border">Not Generated</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php if (!empty($st['teacher_comments'])): ?>
                                        <span class="badge bg-light text-dark border">
                                            <i class="fa-solid fa-comment-dots text-success me-1"></i>Recorded
                                        </span>
                                    <?php else: ?>
                                        <span class="badge bg-light text-muted border">Pending</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php if (!empty($st['is_approved'])): ?>
                                        <span class="badge bg-success-subtle text-success border border-success-subtle">
                                            <i class="fa-solid fa-stamp me-1"></i>Approved
                                        </span>
                                    <?php else: ?>
                                        <span class="badge bg-warning-subtle text-warning border border-warning-subtle text-dark">
                                            <i class="fa-solid fa-clock me-1"></i>Draft
                                        </span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php if (!empty($st['is_published'])): ?>
                                        <span class="badge bg-primary-subtle text-primary border border-primary-subtle">
                                            <i class="fa-solid fa-eye me-1"></i>Published
                                        </span>
                                    <?php else: ?>
                                        <span class="badge bg-light text-muted border">Unpublished</span>
                                    <?php endif; ?>
                                </td>
                                <td class="text-end pe-4">
                                    <?php if (!empty($st['report_card_id'])): ?>
                                        <div class="d-inline-flex flex-wrap gap-1 justify-content-end">
                                            <a href="<?= View::url('/teacher/report-cards/edit/' . $st['report_card_id']) ?>" class="btn btn-sm btn-outline-primary py-1 px-2" style="font-size: 0.78rem;">
                                                <i class="fa-solid fa-pen me-1"></i> Edit Comments
                                            </a>
                                            <a href="<?= View::url('/teacher/report-cards/view/' . $st['report_card_id']) ?>" target="_blank" class="btn btn-sm btn-primary-eis py-1 px-2" style="font-size: 0.78rem;">
                                                <i class="fa-solid fa-print me-1"></i> Preview
                                            </a>
                                            <?php if (!empty($canApprove) && empty($st['is_approved'])): ?>
                                                <form method="POST" action="<?= View::url('/teacher/report-cards/approve/' . $st['report_card_id']) ?>" class="d-inline">
                                                    <input type="hidden" name="csrf_token" value="<?= View::e(Session::getCsrfToken()) ?>">
                                                    <button type="submit" class="btn btn-sm btn-outline-success py-1 px-2" style="font-size: 0.78rem;">
                                                        <i class="fa-solid fa-stamp me-1"></i> Approve
                                                    </button>
                                                </form>
                                            <?php endif; ?>
                                            <?php if (!empty($canPublish) && !empty($st['is_approved']) && empty($st['is_published'])): ?>
                                                <form method="POST" action="<?= View::url('/teacher/report-cards/publish/' . $st['report_card_id']) ?>" class="d-inline">
                                                    <input type="hidden" name="csrf_token" value="<?= View::e(Session::getCsrfToken()) ?>">
                                                    <button type="submit" class="btn btn-sm btn-success py-1 px-2" style="font-size: 0.78rem;">
                                                        <i class="fa-solid fa-paper-plane me-1"></i> Publish
                                                    </button>
                                                </form>
                                            <?php endif; ?>
                                        </div>
                                    <?php else: ?>
                                        <form method="POST" action="<?= View::url('/teacher/report-cards/generate') ?>" class="d-inline">
                                            <input type="hidden" name="csrf_token" value="<?= View::e(Session::getCsrfToken()) ?>">
                                            <input type="hidden" name="student_id" value="<?= (int)$st['student_id'] ?>">
                                            <input type="hidden" name="class_id" value="<?= (int)$selectedClassId ?>">
                                            <input type="hidden" name="year_id" value="<?= (int)($currentYear['id'] ?? 1) ?>">
                                            <input type="hidden" name="term_id" value="<?= (int)($currentTerm['id'] ?? 1) ?>">
                                            <button type="submit" class="btn btn-sm btn-outline-success py-1 px-2" style="font-size: 0.78rem;">
                                                <i class="fa-solid fa-bolt me-1"></i> Generate
                                            </button>
                                        </form>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</div>
