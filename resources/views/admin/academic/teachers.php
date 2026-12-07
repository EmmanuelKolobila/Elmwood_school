<?php
use App\Helpers\View;
use App\Models\AcademicResult;
?>
<div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center mb-4 gap-3">
    <div>
        <h2 class="h4 fw-bold mb-1" style="color: var(--eis-primary);">
            <i class="fa-solid fa-chalkboard-user me-2"></i>Teacher &amp; Lead Teacher Assignment
        </h2>
        <p class="text-muted small mb-0">Assign teachers and Lead Teachers to classes/subjects and monitor result submission progress</p>
    </div>
    <button type="button" class="btn btn-sm btn-primary-green" data-bs-toggle="modal" data-bs-target="#quickAssignModal">
        <i class="fa-solid fa-plus me-1"></i> Assign Teacher / Lead Teacher
    </button>
</div>

<!-- Filters -->
<div class="card-modern p-3 mb-4">
    <form method="GET" action="<?= View::url('/admin/academic/teachers') ?>" class="row g-2 align-items-end">
        <div class="col-6 col-md-2">
            <label class="form-label small fw-semibold mb-1">Academic Year</label>
            <select name="academic_year_id" class="form-select form-select-sm" onchange="this.form.submit()">
                <?php foreach ($years as $y): ?><option value="<?= (int)$y['id'] ?>" <?= (int)$y['id'] === $yearId ? 'selected' : '' ?>><?= View::e($y['name']) ?></option><?php endforeach; ?>
            </select>
        </div>
        <div class="col-6 col-md-2">
            <label class="form-label small fw-semibold mb-1">Term</label>
            <select name="term_id" class="form-select form-select-sm" onchange="this.form.submit()">
                <?php foreach ($terms as $t): ?><option value="<?= (int)$t['id'] ?>" <?= (int)$t['id'] === $termId ? 'selected' : '' ?>><?= View::e($t['name']) ?></option><?php endforeach; ?>
            </select>
        </div>
        <div class="col-8 col-md-6">
            <label class="form-label small fw-semibold mb-1">Search Educator</label>
            <input type="text" name="search" value="<?= View::e($search ?? '') ?>" class="form-control form-control-sm" placeholder="Teacher name, staff ID, specialization...">
        </div>
        <div class="col-4 col-md-2">
            <button type="submit" class="btn btn-sm btn-primary-green w-100">Filter</button>
        </div>
    </form>
</div>

<!-- Teachers & Progress Table -->
<div class="card-modern overflow-hidden">
    <div class="table-responsive">
        <table class="table table-modern">
            <thead>
                <tr>
                    <th>Educator</th>
                    <th>Role</th>
                    <th>Assigned Classes &amp; Subjects</th>
                    <th>Outstanding Tasks</th>
                    <th>Submission Progress</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($teachers as $t): ?>
                    <?php
                        $totalTasks = count($t['assignments']);
                        $doneTasks = (int)$t['completed_tasks'];
                        $pct = $totalTasks > 0 ? round(($doneTasks / $totalTasks) * 100) : 0;
                    ?>
                    <tr>
                        <td>
                            <div class="fw-bold text-dark"><?= View::e($t['first_name'] . ' ' . $t['last_name']) ?></div>
                            <small class="text-muted font-monospace"><?= View::e($t['staff_id']) ?></small>
                        </td>
                        <td><span class="badge bg-light text-dark border"><?= View::e($t['role_name'] ?? 'Teacher') ?></span></td>
                        <td>
                            <?php if (empty($t['assignments'])): ?>
                                <span class="text-muted small">No subject assignments</span>
                            <?php else: ?>
                                <div class="d-flex flex-wrap gap-1" style="max-width: 340px;">
                                    <?php foreach ($t['assignments'] as $as): ?>
                                        <span class="badge <?= (int)$as['is_lead_teacher'] === 1 ? 'badge-brand' : 'bg-light text-dark border' ?>" style="font-size: 0.7rem;">
                                            <?php if ((int)$as['is_lead_teacher'] === 1): ?><i class="fa-solid fa-star me-1"></i><?php endif; ?>
                                            <?= View::e(($as['class_nickname'] ?: $as['class_name']) . ': ' . $as['subject_code']) ?>
                                        </span>
                                    <?php endforeach; ?>
                                </div>
                            <?php endif; ?>
                        </td>
                        <td>
                            <?php if ((int)$t['pending_tasks'] > 0): ?>
                                <span class="badge bg-warning-subtle text-warning-emphasis border"><?= (int)$t['pending_tasks'] ?> Pending</span>
                            <?php else: ?>
                                <span class="badge bg-success-subtle text-success border"><?= $totalTasks > 0 ? 'All Clear' : 'None' ?></span>
                            <?php endif; ?>
                        </td>
                        <td style="min-width: 140px;">
                            <div class="d-flex justify-content-between small mb-1">
                                <span><?= $doneTasks ?>/<?= $totalTasks ?></span>
                                <strong><?= $pct ?>%</strong>
                            </div>
                            <div class="progress rounded-pill" style="height: 6px;">
                                <div class="progress-bar" style="width: <?= $pct ?>%; background: var(--eis-primary);"></div>
                            </div>
                        </td>
                        <td class="text-end">
                            <a href="<?= View::url('/admin/teachers/view/' . (int)$t['id']) ?>" class="btn btn-sm btn-light border">Profile</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Modal: Quick Assign Teacher -->
<div class="modal fade" id="quickAssignModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4">
            <form method="POST" action="<?= View::url('/admin/academic/teachers/assign') ?>">
                <?= View::csrfField() ?>
                <input type="hidden" name="academic_year_id" value="<?= $yearId ?>">
                <div class="modal-header border-0 pt-4 px-4">
                    <h5 class="fw-bold mb-0" style="color: var(--eis-primary);">Assign Teacher / Lead Teacher</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Educator *</label>
                        <select name="teacher_id" class="form-select" required>
                            <?php foreach ($teachers as $t): ?>
                                <option value="<?= (int)$t['id'] ?>"><?= View::e($t['first_name'] . ' ' . $t['last_name'] . ' (' . $t['role_name'] . ')') ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Class *</label>
                        <select name="class_id" class="form-select" required>
                            <?php foreach ($classes as $c): ?>
                                <option value="<?= (int)$c['id'] ?>"><?= View::e($c['name']) ?> (<?= View::e($c['nickname']) ?>)</option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Subject *</label>
                        <select name="subject_id" class="form-select" required>
                            <?php foreach ($subjects as $s): ?>
                                <option value="<?= (int)$s['id'] ?>"><?= View::e($s['name'] . ' (' . $s['code'] . ')') ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <label class="form-check">
                        <input type="checkbox" class="form-check-input" name="is_lead_teacher" value="1" checked>
                        <span class="fw-semibold">Designate as Lead Teacher</span>
                        <small class="d-block text-muted">Lead teacher reviews assistant entries and can grant result-entry permissions.</small>
                    </label>
                </div>
                <div class="modal-footer border-0 px-4 pb-4">
                    <button type="button" class="btn btn-light border" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary-green px-4">Save Assignment</button>
                </div>
            </form>
        </div>
    </div>
</div>
