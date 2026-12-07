<?php
use App\Helpers\View;
use App\Models\AcademicResult;
?>
<div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center mb-4 gap-3">
    <div>
        <h2 class="h4 fw-bold mb-1" style="color: var(--eis-primary);">
            <i class="fa-solid fa-table-list me-2"></i>Results Management
        </h2>
        <p class="text-muted small mb-0">Inspect class and subject mark sheets, weighted component scores, and submission progress</p>
    </div>
    <a href="<?= View::url('/admin/academic/approvals') ?>" class="btn btn-sm btn-primary-green">
        <i class="fa-solid fa-stamp me-1"></i> Go to Result Approval Queue
    </a>
</div>

<!-- Filter Bar -->
<div class="card-modern p-3 mb-4">
    <form method="GET" action="<?= View::url('/admin/academic/results') ?>" class="row g-2 align-items-end">
        <div class="col-6 col-md-2">
            <label class="form-label small fw-semibold mb-1">Academic Year</label>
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
        <div class="col-6 col-md-3">
            <label class="form-label small fw-semibold mb-1">Class</label>
            <select name="class_id" class="form-select form-select-sm">
                <option value="">All Classes</option>
                <?php foreach ($classes as $c): ?><option value="<?= (int)$c['id'] ?>" <?= (int)($classId ?? 0) === (int)$c['id'] ? 'selected' : '' ?>><?= View::e($c['name']) ?> (<?= View::e($c['nickname']) ?>)</option><?php endforeach; ?>
            </select>
        </div>
        <div class="col-6 col-md-2">
            <label class="form-label small fw-semibold mb-1">Subject</label>
            <select name="subject_id" class="form-select form-select-sm">
                <option value="">All Subjects</option>
                <?php foreach ($subjects as $s): ?><option value="<?= (int)$s['id'] ?>" <?= (int)($subjectId ?? 0) === (int)$s['id'] ? 'selected' : '' ?>><?= View::e($s['name']) ?></option><?php endforeach; ?>
            </select>
        </div>
        <div class="col-8 col-md-2">
            <label class="form-label small fw-semibold mb-1">Status</label>
            <select name="workflow_status" class="form-select form-select-sm">
                <option value="">All Statuses</option>
                <?php foreach (AcademicResult::STATUS_LABELS as $k => $info): ?>
                    <option value="<?= $k ?>" <?= ($statusFilter ?? '') === $k ? 'selected' : '' ?>><?= View::e($info['label']) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-4 col-md-1">
            <button type="submit" class="btn btn-sm btn-primary-green w-100">Go</button>
        </div>
    </form>
</div>

<?php if ($roster): ?>
<!-- Detailed Component Score Sheet when Class + Subject Selected -->
<div class="card-modern overflow-hidden mb-4">
    <div class="p-3 px-4 border-bottom bg-white d-flex flex-wrap justify-content-between align-items-center gap-2">
        <div>
            <h6 class="fw-bold mb-0" style="color: var(--eis-primary);">Detailed Student Score Sheet (<?= (int)$roster['completed_count'] ?>/<?= (int)$roster['total_students'] ?> Complete)</h6>
            <small class="text-muted">Weighted scores auto-calculated from active assessment components</small>
        </div>
        <a href="<?= View::url('/admin/academic/results?academic_year_id=' . $yearId . '&term_id=' . $termId) ?>" class="btn btn-sm btn-light border">Back to Submissions List</a>
    </div>
    <div class="table-responsive">
        <table class="table table-modern">
            <thead>
                <tr>
                    <th>Student ID</th>
                    <th>Student Name</th>
                    <?php foreach ($roster['components'] as $c): ?>
                        <th class="text-center"><?= View::e($c['name']) ?><br><small class="text-muted">(Max <?= (float)$c['max_raw_mark'] ?> / <?= (float)$c['weight_percentage'] ?>%)</small></th>
                    <?php endforeach; ?>
                    <th class="text-center">Total %</th>
                    <th class="text-center">Grade</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($roster['students'] as $st): ?>
                    <tr>
                        <td class="font-monospace small"><?= View::e($st['student_code']) ?></td>
                        <td class="fw-semibold"><?= View::e($st['first_name'] . ' ' . $st['last_name']) ?></td>
                        <?php foreach ($roster['components'] as $c): ?>
                            <?php $sc = $st['scores'][(int)$c['id']] ?? null; ?>
                            <td class="text-center">
                                <?php if ($sc && $sc['raw_score'] !== null): ?>
                                    <strong><?= number_format((float)$sc['raw_score'], 1) ?></strong>
                                    <div class="text-muted" style="font-size: 0.68rem;">w: <?= number_format((float)$sc['weighted_score'], 1) ?></div>
                                <?php else: ?>
                                    <span class="text-danger small">Missing</span>
                                <?php endif; ?>
                            </td>
                        <?php endforeach; ?>
                        <td class="text-center fw-bold" style="color: var(--eis-primary);"><?= $st['subject_result_id'] ? number_format((float)$st['total_weighted_score'], 2) . '%' : '-' ?></td>
                        <td class="text-center"><span class="badge-brand"><?= View::e($st['grade'] ?: '-') ?></span></td>
                        <td>
                            <?php
                                $ws = $st['workflow_status'] ?? 'NOT_STARTED';
                                $sInfo = AcademicResult::STATUS_LABELS[$ws] ?? ['label' => $ws, 'badge' => 'bg-light text-muted border'];
                            ?>
                            <span class="badge <?= $sInfo['badge'] ?>"><?= View::e($sInfo['label']) ?></span>
                            <?php if (!empty($st['is_locked'])): ?><span class="badge bg-dark text-white ms-1"><i class="fa-solid fa-lock"></i></span><?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<?php endif; ?>

<!-- Submissions Summary Table -->
<div class="card-modern overflow-hidden">
    <div class="p-3 px-4 border-bottom bg-white">
        <h6 class="fw-bold mb-0 text-dark">Subject Result Submissions (<?= count($submissions) ?>)</h6>
    </div>
    <div class="table-responsive">
        <table class="table table-modern">
            <thead>
                <tr>
                    <th>Batch Code</th>
                    <th>Class &amp; Subject</th>
                    <th>Completion</th>
                    <th>Workflow Status</th>
                    <th>Submitted / Reviewed By</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($submissions)): ?>
                    <tr><td colspan="6" class="text-center py-5 text-muted">No result submissions started for this period yet.</td></tr>
                <?php else: ?>
                    <?php foreach ($submissions as $sub): ?>
                        <?php $sInfo = AcademicResult::STATUS_LABELS[$sub['workflow_status']] ?? ['label' => $sub['workflow_status'], 'badge' => 'bg-light text-muted']; ?>
                        <tr>
                            <td class="font-monospace small fw-bold"><?= View::e($sub['submission_code']) ?></td>
                            <td>
                                <div class="fw-bold text-dark"><?= View::e($sub['subject_name']) ?></div>
                                <small class="text-muted"><?= View::e($sub['class_name']) ?> (<?= View::e($sub['class_nickname']) ?>) &bull; <?= View::e($sub['term_name']) ?></small>
                            </td>
                            <td><strong><?= (int)$sub['completed_students'] ?></strong> / <?= (int)$sub['total_students'] ?> students</td>
                            <td>
                                <span class="badge <?= $sInfo['badge'] ?>"><?= View::e($sInfo['label']) ?></span>
                                <?php if ((int)$sub['is_locked'] === 1): ?>
                                    <span class="badge bg-dark text-white ms-1"><i class="fa-solid fa-lock me-1"></i>Locked</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <small class="text-muted d-block">Sub: <?= $sub['submitted_first'] ? View::e($sub['submitted_first'] . ' ' . $sub['submitted_last']) : '-' ?></small>
                                <small class="text-muted d-block">Lead: <?= $sub['lead_first'] ? View::e($sub['lead_first'] . ' ' . $sub['lead_last']) : '-' ?></small>
                            </td>
                            <td class="text-end">
                                <a href="<?= View::url('/admin/academic/results?class_id=' . (int)$sub['class_id'] . '&subject_id=' . (int)$sub['subject_id'] . '&academic_year_id=' . (int)$sub['academic_year_id'] . '&term_id=' . (int)$sub['term_id']) ?>" class="btn btn-sm btn-outline-green">View Sheet</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
