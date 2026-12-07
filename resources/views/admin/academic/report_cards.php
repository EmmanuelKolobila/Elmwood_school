<?php
use App\Helpers\View;
?>
<div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center mb-4 gap-3">
    <div>
        <h2 class="h4 fw-bold mb-1" style="color: var(--eis-primary);">
            <i class="fa-solid fa-file-invoice me-2"></i>Report Card Generation &amp; Publishing
        </h2>
        <p class="text-muted small mb-0">Generate report cards strictly from approved results, preview A4 layouts, download combined PDFs, and publish to parents</p>
    </div>
    <div class="d-flex flex-wrap gap-2">
        <?php if ($selectedClassId > 0): ?>
            <a href="<?= View::url('/admin/academic/report-cards/bulk-pdf?class_id=' . $selectedClassId . '&academic_year_id=' . $yearId . '&term_id=' . $termId) ?>" class="btn btn-sm btn-outline-green">
                <i class="fa-solid fa-file-pdf me-1"></i> Combined Class PDF
            </a>
            <form method="POST" action="<?= View::url('/admin/academic/report-cards/publish-bulk') ?>" class="d-inline" onsubmit="return confirm('Publish all approved report cards for this class to Parent Portal?');">
                <?= View::csrfField() ?>
                <input type="hidden" name="class_id" value="<?= $selectedClassId ?>">
                <input type="hidden" name="year_id" value="<?= $yearId ?>">
                <input type="hidden" name="term_id" value="<?= $termId ?>">
                <button type="submit" class="btn btn-sm btn-primary-green"><i class="fa-solid fa-cloud-arrow-up me-1"></i> Publish Approved to Parents</button>
            </form>
        <?php endif; ?>
        <a href="<?= View::url('/admin/academic/report-card-settings') ?>" class="btn btn-sm btn-light border">
            <i class="fa-solid fa-gear me-1"></i> Template Settings
        </a>
    </div>
</div>

<!-- Filters -->
<div class="card-modern p-3 mb-4">
    <form method="GET" action="<?= View::url('/admin/academic/report-cards') ?>" class="row g-2 align-items-end">
        <div class="col-6 col-md-3">
            <label class="form-label small fw-semibold mb-1">Academic Year</label>
            <select name="academic_year_id" class="form-select form-select-sm" onchange="this.form.submit()">
                <?php foreach ($years as $y): ?><option value="<?= (int)$y['id'] ?>" <?= (int)$y['id'] === $yearId ? 'selected' : '' ?>><?= View::e($y['name']) ?></option><?php endforeach; ?>
            </select>
        </div>
        <div class="col-6 col-md-3">
            <label class="form-label small fw-semibold mb-1">Term</label>
            <select name="term_id" class="form-select form-select-sm" onchange="this.form.submit()">
                <?php foreach ($terms as $t): ?><option value="<?= (int)$t['id'] ?>" <?= (int)$t['id'] === $termId ? 'selected' : '' ?>><?= View::e($t['name']) ?></option><?php endforeach; ?>
            </select>
        </div>
        <div class="col-8 col-md-4">
            <label class="form-label small fw-semibold mb-1">Class</label>
            <select name="class_id" class="form-select form-select-sm" onchange="this.form.submit()">
                <?php foreach ($classes as $c): ?><option value="<?= (int)$c['id'] ?>" <?= (int)$c['id'] === $selectedClassId ? 'selected' : '' ?>><?= View::e($c['name']) ?> (<?= View::e($c['nickname']) ?>)</option><?php endforeach; ?>
            </select>
        </div>
        <div class="col-4 col-md-2">
            <button type="submit" class="btn btn-sm btn-primary-green w-100">Load Roster</button>
        </div>
    </form>
</div>

<!-- Class Roster Generation Form -->
<form method="POST" action="<?= View::url('/admin/academic/report-cards/generate-bulk') ?>">
    <?= View::csrfField() ?>
    <input type="hidden" name="class_id" value="<?= $selectedClassId ?>">
    <input type="hidden" name="year_id" value="<?= $yearId ?>">
    <input type="hidden" name="term_id" value="<?= $termId ?>">

    <div class="card-modern overflow-hidden">
        <div class="p-3 px-4 border-bottom bg-white d-flex flex-wrap justify-content-between align-items-center gap-2">
            <div>
                <h6 class="fw-bold mb-0" style="color: var(--eis-primary);">
                    <?= View::e($selectedClass['name'] ?? 'Class') ?> &bull; Student Report Eligibility &amp; Actions
                </h6>
                <small class="text-muted">Only students with complete, approved results can generate official final report cards</small>
            </div>
            <div class="d-flex gap-2">
                <button type="button" class="btn btn-sm btn-light border" onclick="document.querySelectorAll('.rc-check:not(:disabled)').forEach(c => c.checked = true)">Select Eligible</button>
                <button type="submit" class="btn btn-sm btn-primary-green"><i class="fa-solid fa-wand-magic-sparkles me-1"></i> Generate Selected Report Cards</button>
            </div>
        </div>
        <div class="table-responsive">
            <table class="table table-modern">
                <thead>
                    <tr>
                        <th style="width: 36px;"><input type="checkbox" onclick="document.querySelectorAll('.rc-check:not(:disabled)').forEach(c => c.checked = this.checked)"></th>
                        <th>Student</th>
                        <th>Results Eligibility</th>
                        <th>Average / Grade</th>
                        <th>Report Status</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($students)): ?>
                        <tr><td colspan="6" class="text-center py-5 text-muted">No active students in this class.</td></tr>
                    <?php else: ?>
                        <?php foreach ($students as $st): ?>
                            <?php $ready = !empty($st['readiness']['ready']); ?>
                            <tr>
                                <td><input type="checkbox" name="student_ids[]" value="<?= (int)$st['student_id'] ?>" class="form-check-input rc-check" <?= $ready ? '' : 'disabled' ?>></td>
                                <td>
                                    <div class="fw-bold text-dark"><?= View::e($st['first_name'] . ' ' . $st['last_name']) ?></div>
                                    <small class="font-monospace text-muted"><?= View::e($st['student_code']) ?></small>
                                </td>
                                <td>
                                    <?php if ($ready): ?>
                                        <span class="badge bg-success-subtle text-success border"><i class="fa-solid fa-check me-1"></i>All Approved</span>
                                    <?php else: ?>
                                        <span class="badge bg-warning-subtle text-warning-emphasis border" title="<?= View::e($st['readiness']['reason']) ?>">
                                            <i class="fa-solid fa-triangle-exclamation me-1"></i><?= View::e(substr($st['readiness']['reason'], 0, 58)) ?>
                                        </span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php if (!empty($st['report_card_id'])): ?>
                                        <strong><?= number_format((float)$st['average_score'], 1) ?>%</strong>
                                        <span class="badge-brand ms-1"><?= View::e($st['overall_grade'] ?: '-') ?></span>
                                        <?php if (!empty($settings['show_class_position']) && !empty($st['class_position'])): ?>
                                            <small class="text-muted d-block">Pos: #<?= (int)$st['class_position'] ?></small>
                                        <?php endif; ?>
                                    <?php else: ?>
                                        <span class="text-muted small">Not generated</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php if (!empty($st['is_published'])): ?>
                                        <span class="badge bg-success text-white">Published</span>
                                    <?php elseif (!empty($st['is_approved'])): ?>
                                        <span class="badge bg-info-subtle text-info-emphasis border">Approved</span>
                                    <?php elseif (!empty($st['report_card_id'])): ?>
                                        <span class="badge bg-light text-dark border">Draft Card</span>
                                    <?php else: ?>
                                        <span class="badge bg-light text-muted border">Pending</span>
                                    <?php endif; ?>
                                </td>
                                <td class="text-end">
                                    <?php if (!empty($st['report_card_id'])): ?>
                                        <a href="<?= View::url('/admin/academic/report-cards/preview/' . (int)$st['report_card_id']) ?>" class="btn btn-sm btn-light border"><i class="fa-solid fa-eye"></i> Preview</a>
                                        <a href="<?= View::url('/admin/academic/report-cards/pdf/' . (int)$st['report_card_id']) ?>" class="btn btn-sm btn-outline-green"><i class="fa-solid fa-file-pdf"></i> PDF</a>
                                        <?php if (empty($st['is_approved'])): ?>
                                            <a href="<?= View::url('/admin/report-cards/approve/' . (int)$st['report_card_id']) ?>" class="btn btn-sm btn-primary-green">Approve</a>
                                        <?php elseif (empty($st['is_published'])): ?>
                                            <a href="<?= View::url('/admin/report-cards/publish/' . (int)$st['report_card_id']) ?>" class="btn btn-sm btn-primary-green">Publish</a>
                                        <?php endif; ?>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</form>
