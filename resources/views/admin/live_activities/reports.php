<?php
use App\Helpers\View;
?>
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3 no-print">
    <div>
        <h3 class="fw-bold mb-1" style="color:#5d7936;"><i class="fa-solid fa-chart-pie me-2"></i>Live Activities Reports &amp; Analytics</h3>
        <p class="text-muted small mb-0">Class activity volume, teacher uploads, media counts, views &amp; term engagement with CSV/Print exports.</p>
    </div>
    <div class="d-flex gap-2">
        <a href="<?= View::url('/admin/live-activities/reports/export?report_type=' . urlencode($reportType) . '&academic_year_id=' . ($filters['academic_year_id'] ?? '') . '&term_id=' . ($filters['term_id'] ?? '')) ?>" class="btn btn-sm btn-outline-success">
            <i class="fa-solid fa-file-excel me-1"></i> Export Excel CSV
        </a>
        <button type="button" onclick="window.print()" class="btn btn-sm btn-outline-secondary">
            <i class="fa-solid fa-print me-1"></i> Print / Save PDF
        </button>
    </div>
</div>

<div class="card border-0 shadow-sm mb-3 no-print" style="border-radius:14px;">
    <div class="card-body">
        <form method="GET" action="<?= View::url('/admin/live-activities/reports') ?>" class="row g-2 align-items-end">
            <div class="col-md-4">
                <label class="form-label small fw-semibold text-muted mb-1">Report Dataset</label>
                <select name="report_type" class="form-select form-select-sm" onchange="this.form.submit()">
                    <option value="posts_summary" <?= $reportType === 'posts_summary' ? 'selected' : '' ?>>All Activity Posts &amp; Engagement</option>
                    <option value="by_class" <?= $reportType === 'by_class' ? 'selected' : '' ?>>Activities &amp; Media Summary by Class</option>
                    <option value="by_teacher" <?= $reportType === 'by_teacher' ? 'selected' : '' ?>>Posts &amp; Media Summary by Teacher</option>
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label small fw-semibold text-muted mb-1">Academic Year</label>
                <select name="academic_year_id" class="form-select form-select-sm">
                    <option value="">All Years</option>
                    <?php foreach ($years as $y): ?>
                        <option value="<?= (int)$y['id'] ?>" <?= (int)($filters['academic_year_id'] ?? 0) === (int)$y['id'] ? 'selected' : '' ?>><?= View::e($y['name']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label small fw-semibold text-muted mb-1">Term</label>
                <select name="term_id" class="form-select form-select-sm">
                    <option value="">All Terms</option>
                    <?php foreach ($terms as $t): ?>
                        <option value="<?= (int)$t['id'] ?>" <?= (int)($filters['term_id'] ?? 0) === (int)$t['id'] ? 'selected' : '' ?>><?= View::e($t['name']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-2 d-grid">
                <button type="submit" class="btn btn-sm text-white fw-semibold" style="background:#5d7936;">Run Report</button>
            </div>
        </form>
    </div>
</div>

<div class="card border-0 shadow-sm" style="border-radius:14px;">
    <div class="table-responsive">
        <table class="table table-hover table-bordered align-middle mb-0 small">
            <?php if (empty($rows)): ?>
                <tbody><tr><td class="text-center text-muted py-4">No matching report rows.</td></tr></tbody>
            <?php else: ?>
                <thead class="table-light">
                    <tr>
                        <?php foreach (array_keys($rows[0]) as $col): ?>
                            <th><?= View::e(ucwords(str_replace('_', ' ', $col))) ?></th>
                        <?php endforeach; ?>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($rows as $row): ?>
                        <tr>
                            <?php foreach ($row as $val): ?>
                                <td><?= View::e((string)($val ?? '-')) ?></td>
                            <?php endforeach; ?>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            <?php endif; ?>
        </table>
    </div>
</div>
