<?php
use App\Helpers\View;
use App\Helpers\Session;
?>
<div class="row align-items-center mb-4">
    <div class="col-md-7">
        <h2 class="h4 fw-bold mb-1" style="color: var(--eis-primary);">
            <i class="fa-solid fa-file-invoice me-2"></i>Report Card Review & Publishing
        </h2>
        <p class="text-muted small mb-0">
            <?= $currentTerm ? View::e($currentTerm['name'] . ' &bull; ' . $currentTerm['year_name']) : 'Academic Year 2025/2026' ?> &bull; 
            Review teacher grades, approve official term evaluations, and publish to Parent Portal
        </p>
    </div>
    <div class="col-md-5 text-md-end mt-3 mt-md-0 d-flex gap-2 justify-content-md-end">
        <?php if ($selectedClassId > 0 && $currentYear && $currentTerm): ?>
            <!-- Batch Approve -->
            <form method="POST" action="<?= View::url('/admin/report-cards/batch-approve') ?>" class="d-inline" onsubmit="return confirm('Approve all generated report cards for this class?');">
                <input type="hidden" name="csrf_token" value="<?= View::e(Session::getCsrfToken()) ?>">
                <input type="hidden" name="class_id" value="<?= (int)$selectedClassId ?>">
                <input type="hidden" name="year_id" value="<?= (int)$currentYear['id'] ?>">
                <input type="hidden" name="term_id" value="<?= (int)$currentTerm['id'] ?>">
                <button type="submit" class="btn btn-outline-success btn-sm shadow-sm">
                    <i class="fa-solid fa-stamp me-1"></i> Batch Approve
                </button>
            </form>

            <!-- Batch Publish -->
            <form method="POST" action="<?= View::url('/admin/report-cards/batch-publish') ?>" class="d-inline" onsubmit="return confirm('Publish all approved report cards to the Parent Portal? Parents will immediately be able to view their children\'s term report cards.');">
                <input type="hidden" name="csrf_token" value="<?= View::e(Session::getCsrfToken()) ?>">
                <input type="hidden" name="class_id" value="<?= (int)$selectedClassId ?>">
                <input type="hidden" name="year_id" value="<?= (int)$currentYear['id'] ?>">
                <input type="hidden" name="term_id" value="<?= (int)$currentTerm['id'] ?>">
                <button type="submit" class="btn btn-primary-eis btn-sm shadow-sm">
                    <i class="fa-solid fa-cloud-arrow-up me-1"></i> Batch Publish to Parents
                </button>
            </form>
        <?php endif; ?>
    </div>
</div>

<!-- Class Filter Bar -->
<div class="card border-0 shadow-sm rounded-4 mb-4 bg-white">
    <div class="card-body p-3">
        <form method="GET" action="<?= View::url('/admin/report-cards') ?>" class="row g-2 align-items-center">
            <div class="col-md-8">
                <label class="form-label small fw-semibold text-muted mb-1">Select School Class:</label>
                <select name="class_id" class="form-select" onchange="this.form.submit()">
                    <?php foreach ($classes as $c): ?>
                        <option value="<?= $c['id'] ?>" <?= $selectedClassId === (int)$c['id'] ? 'selected' : '' ?>>
                            <?= View::e($c['name']) ?> (<?= View::e($c['nickname'] ?: 'Class') ?>)
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-4 d-flex align-items-end">
                <button type="submit" class="btn btn-light border w-100" style="height: 38px;">
                    <i class="fa-solid fa-filter me-1"></i> Load Class Roster
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Metrics Summary Cards -->
<div class="row g-3 mb-4">
    <div class="col-6 col-lg-3">
        <div class="card border-0 shadow-sm rounded-4 p-3 bg-white text-center">
            <span class="text-muted small fw-semibold d-block">Class Enrolled</span>
            <h3 class="fw-bold mb-0 text-dark"><?= $totalStudents ?></h3>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="card border-0 shadow-sm rounded-4 p-3 bg-white text-center">
            <span class="text-muted small fw-semibold d-block">Generated Cards</span>
            <h3 class="fw-bold mb-0 text-primary"><?= $generatedCount ?> <small class="text-muted fw-normal" style="font-size: 0.8rem;">/ <?= $totalStudents ?></small></h3>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="card border-0 shadow-sm rounded-4 p-3 bg-white text-center">
            <span class="text-muted small fw-semibold d-block">Approved by Head Teacher</span>
            <h3 class="fw-bold mb-0 text-success"><?= $approvedCount ?></h3>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="card border-0 shadow-sm rounded-4 p-3 bg-white text-center">
            <span class="text-muted small fw-semibold d-block">Published to Parents</span>
            <h3 class="fw-bold mb-0" style="color: var(--eis-primary);"><?= $publishedCount ?></h3>
        </div>
    </div>
</div>

<!-- Report Cards Table -->
<div class="card border-0 shadow-sm rounded-4 bg-white overflow-hidden mb-4">
    <div class="card-header bg-white border-0 py-3 px-4 d-flex justify-content-between align-items-center">
        <div>
            <h5 class="fw-bold mb-0" style="color: var(--eis-primary);">
                <?= View::e($selectedClass['name'] ?? 'Class') ?> (<?= View::e($selectedClass['nickname'] ?? '') ?>) - Student Progress Cards
            </h5>
            <small class="text-muted">Review grades, approve evaluations, and toggle visibility on the Parent Portal</small>
        </div>
    </div>
    <div class="card-body p-0">
        <?php if (empty($students)): ?>
            <div class="text-center py-5">
                <i class="fa-solid fa-user-group text-muted fa-3x mb-3"></i>
                <p class="text-muted">No students currently enrolled in this class.</p>
            </div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light" style="font-size: 0.78rem; text-transform: uppercase;">
                        <tr>
                            <th class="ps-4">Student</th>
                            <th>Card Status</th>
                            <th>Comments</th>
                            <th>Approval</th>
                            <th>Parent Portal</th>
                            <th class="text-end pe-4">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($students as $st): ?>
                            <tr>
                                <td class="ps-4">
                                    <div class="d-flex align-items-center gap-2">
                                        <div class="flex-shrink-0" style="width: 34px; height: 34px; border-radius: 50%; background: var(--eis-primary-subtle); color: var(--eis-primary); display: flex; align-items: center; justify-content: center; font-weight: 700; font-size: 0.85rem;">
                                            <?= strtoupper(substr($st['first_name'], 0, 1)) ?>
                                        </div>
                                        <div>
                                            <div class="fw-semibold text-dark"><?= View::e($st['first_name'] . ' ' . $st['last_name']) ?></div>
                                            <small class="text-muted font-monospace"><?= View::e($st['student_code']) ?></small>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <?php if (!empty($st['report_card_id'])): ?>
                                        <span class="badge bg-success-subtle text-success border border-success-subtle">
                                            <i class="fa-solid fa-check me-1"></i>Generated
                                        </span>
                                    <?php else: ?>
                                        <span class="badge bg-light text-muted border">Pending Calc</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php if (!empty($st['teacher_comments'])): ?>
                                        <span class="badge bg-light text-dark border">
                                            <i class="fa-solid fa-check text-success me-1"></i>Recorded
                                        </span>
                                    <?php else: ?>
                                        <span class="badge bg-light text-muted border">Empty</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php if (!empty($st['is_approved'])): ?>
                                        <span class="badge bg-success-subtle text-success border border-success-subtle">
                                            <i class="fa-solid fa-stamp me-1"></i>Approved
                                        </span>
                                    <?php else: ?>
                                        <span class="badge bg-warning-subtle text-warning-emphasis border border-warning-subtle">
                                            <i class="fa-solid fa-clock me-1"></i>Pending Review
                                        </span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php if (!empty($st['is_published'])): ?>
                                        <span class="badge bg-primary-subtle text-primary border border-primary-subtle">
                                            <i class="fa-solid fa-eye me-1"></i>Published
                                        </span>
                                    <?php else: ?>
                                        <span class="badge bg-light text-muted border">
                                            <i class="fa-solid fa-eye-slash me-1"></i>Hidden
                                        </span>
                                    <?php endif; ?>
                                </td>
                                <td class="text-end pe-4">
                                    <?php if (!empty($st['report_card_id'])): ?>
                                        <a href="<?= View::url('/teacher/report-cards/view/' . $st['report_card_id']) ?>" target="_blank" class="btn btn-sm btn-light border py-1 px-2" style="font-size: 0.75rem;">
                                            <i class="fa-solid fa-print me-1"></i> Preview
                                        </a>

                                        <?php if (empty($st['is_approved'])): ?>
                                            <a href="<?= View::url('/admin/report-cards/approve/' . $st['report_card_id']) ?>" class="btn btn-sm btn-outline-success py-1 px-2" style="font-size: 0.75rem;">
                                                <i class="fa-solid fa-stamp me-1"></i> Approve
                                            </a>
                                        <?php endif; ?>

                                        <?php if (!empty($st['is_approved'])): ?>
                                            <?php if (empty($st['is_published'])): ?>
                                                <a href="<?= View::url('/admin/report-cards/publish/' . $st['report_card_id']) ?>" class="btn btn-sm btn-primary-eis py-1 px-2" style="font-size: 0.75rem;">
                                                    <i class="fa-solid fa-cloud-arrow-up me-1"></i> Publish
                                                </a>
                                            <?php else: ?>
                                                <a href="<?= View::url('/admin/report-cards/unpublish/' . $st['report_card_id']) ?>" class="btn btn-sm btn-outline-secondary py-1 px-2" style="font-size: 0.75rem;">
                                                    <i class="fa-solid fa-eye-slash me-1"></i> Unpublish
                                                </a>
                                            <?php endif; ?>
                                        <?php endif; ?>
                                    <?php else: ?>
                                        <small class="text-muted">Awaiting teacher generation</small>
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
