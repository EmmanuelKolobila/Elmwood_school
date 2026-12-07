<?php
use App\Helpers\View;
?>
<div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center mb-4 gap-3 no-print">
    <div>
        <h2 class="h4 fw-bold mb-1" style="color: var(--eis-primary);">
            <i class="fa-solid fa-chart-column me-2"></i>Academic Performance Reports
        </h2>
        <p class="text-muted small mb-0">Generate and export real-time class, subject, teacher submission, academic support &amp; ranking reports</p>
    </div>
    <div class="d-flex gap-2">
        <button onclick="window.print()" class="btn btn-sm btn-light border"><i class="fa-solid fa-print me-1"></i> Print</button>
        <a href="<?= View::url('/admin/academic/reports/export?report_type=' . urlencode($reportType) . '&academic_year_id=' . $yearId . '&term_id=' . $termId . '&class_id=' . ($classId ?? '') . '&subject_id=' . ($subjectId ?? '') . '&student_id=' . ($studentId ?? '')) ?>" class="btn btn-sm btn-primary-green">
            <i class="fa-solid fa-file-excel me-1"></i> Export Excel (CSV)
        </a>
    </div>
</div>

<!-- Report Selector & Filters -->
<div class="card-modern p-3 mb-4 no-print">
    <form method="GET" action="<?= View::url('/admin/academic/reports') ?>" class="row g-2 align-items-end">
        <div class="col-12 col-md-3">
            <label class="form-label small fw-semibold mb-1">Report Type</label>
            <select name="report_type" class="form-select form-select-sm" onchange="this.form.submit()">
                <option value="class_performance" <?= $reportType === 'class_performance' ? 'selected' : '' ?>>Class Academic Performance</option>
                <option value="subject_performance" <?= $reportType === 'subject_performance' ? 'selected' : '' ?>>Subject Performance Report</option>
                <option value="teacher_submission" <?= $reportType === 'teacher_submission' ? 'selected' : '' ?>>Teacher Submission Progress</option>
                <option value="incomplete_results" <?= $reportType === 'incomplete_results' ? 'selected' : '' ?>>Students with Incomplete Results</option>
                <option value="academic_support" <?= $reportType === 'academic_support' ? 'selected' : '' ?>>Students Requiring Academic Support (&lt;50%)</option>
                <option value="term_comparison" <?= $reportType === 'term_comparison' ? 'selected' : '' ?>>Term Comparison Report</option>
                <option value="individual_student" <?= $reportType === 'individual_student' ? 'selected' : '' ?>>Individual Student Performance</option>
                <?php if (!empty($settings['show_class_position'])): ?>
                    <option value="class_ranking" <?= $reportType === 'class_ranking' ? 'selected' : '' ?>>Class Ranking Report</option>
                <?php endif; ?>
            </select>
        </div>
        <div class="col-6 col-md-2">
            <label class="form-label small fw-semibold mb-1">Year</label>
            <select name="academic_year_id" class="form-select form-select-sm">
                <?php foreach ($years as $y): ?><option value="<?= (int)$y['id'] ?>" <?= (int)$y['id'] === $yearId ? 'selected' : '' ?>><?= View::e($y['name']) ?></option><?php endforeach; ?>
            </select>
        </div>
        <div class="col-6 col-md-2">
            <label class="form-label small fw-semibold mb-1">Term</label>
            <select name="term_id" class="form-select form-select-sm">
                <?php foreach ($terms as $t): ?><option value="<?= (int)$t['id'] ?>" <?= (int)$t['id'] === $termId ? 'selected' : '' ?>><?= View::e($t['name']) ?></option><?php endforeach; ?>
            </select>
        </div>
        <div class="col-6 col-md-2">
            <label class="form-label small fw-semibold mb-1">Class</label>
            <select name="class_id" class="form-select form-select-sm">
                <option value="">All Classes</option>
                <?php foreach ($classes as $c): ?><option value="<?= (int)$c['id'] ?>" <?= (int)($classId ?? 0) === (int)$c['id'] ? 'selected' : '' ?>><?= View::e($c['name']) ?></option><?php endforeach; ?>
            </select>
        </div>
        <?php if ($reportType === 'individual_student'): ?>
            <div class="col-6 col-md-2">
                <label class="form-label small fw-semibold mb-1">Student</label>
                <select name="student_id" class="form-select form-select-sm">
                    <option value="">Choose Student...</option>
                    <?php foreach ($students as $st): ?><option value="<?= (int)$st['id'] ?>" <?= (int)($studentId ?? 0) === (int)$st['id'] ? 'selected' : '' ?>><?= View::e($st['first_name'] . ' ' . $st['last_name']) ?></option><?php endforeach; ?>
                </select>
            </div>
        <?php else: ?>
            <div class="col-6 col-md-2">
                <label class="form-label small fw-semibold mb-1">Subject</label>
                <select name="subject_id" class="form-select form-select-sm">
                    <option value="">All Subjects</option>
                    <?php foreach ($subjects as $s): ?><option value="<?= (int)$s['id'] ?>" <?= (int)($subjectId ?? 0) === (int)$s['id'] ? 'selected' : '' ?>><?= View::e($s['name']) ?></option><?php endforeach; ?>
                </select>
            </div>
        <?php endif; ?>
        <div class="col-12 col-md-1">
            <button type="submit" class="btn btn-sm btn-primary-green w-100">Run</button>
        </div>
    </form>
</div>

<!-- Results Table -->
<div class="card-modern overflow-hidden">
    <div class="table-responsive">
        <table class="table table-modern">
            <?php if (empty($rows)): ?>
                <tbody>
                    <tr><td class="text-center py-5 text-muted">No matching records for the selected report &amp; filters.</td></tr>
                </tbody>
            <?php else: ?>
                <thead>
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
