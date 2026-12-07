<?php
use App\Helpers\View;
?>
<div class="mb-4">
    <h2 class="h4 fw-bold mb-1" style="color: var(--eis-primary);">
        <i class="fa-solid fa-clock-rotate-left me-2"></i>Result History &amp; Academic Audit Logs
    </h2>
    <p class="text-muted small mb-0">Immutable audit trail of subject edits, assessment configs, grading bands, permissions, marks, approvals &amp; report publications</p>
</div>

<!-- Filters -->
<div class="card-modern p-3 mb-4">
    <form method="GET" action="<?= View::url('/admin/academic/audit-logs') ?>" class="row g-2 align-items-end">
        <div class="col-6 col-md-2">
            <label class="form-label small fw-semibold mb-1">Action</label>
            <select name="action" class="form-select form-select-sm">
                <option value="">All Actions</option>
                <?php foreach ($actions as $act): ?>
                    <option value="<?= View::e($act['action']) ?>" <?= ($filters['action'] ?? '') === $act['action'] ? 'selected' : '' ?>><?= View::e($act['action']) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-6 col-md-2">
            <label class="form-label small fw-semibold mb-1">Class</label>
            <select name="class_id" class="form-select form-select-sm">
                <option value="">All Classes</option>
                <?php foreach ($classes as $c): ?><option value="<?= (int)$c['id'] ?>" <?= (string)($filters['class_id'] ?? '') === (string)$c['id'] ? 'selected' : '' ?>><?= View::e($c['name']) ?></option><?php endforeach; ?>
            </select>
        </div>
        <div class="col-6 col-md-2">
            <label class="form-label small fw-semibold mb-1">Subject</label>
            <select name="subject_id" class="form-select form-select-sm">
                <option value="">All Subjects</option>
                <?php foreach ($subjects as $s): ?><option value="<?= (int)$s['id'] ?>" <?= (string)($filters['subject_id'] ?? '') === (string)$s['id'] ? 'selected' : '' ?>><?= View::e($s['name']) ?></option><?php endforeach; ?>
            </select>
        </div>
        <div class="col-6 col-md-2">
            <label class="form-label small fw-semibold mb-1">From</label>
            <input type="date" name="date_from" value="<?= View::e($filters['date_from'] ?? '') ?>" class="form-control form-control-sm">
        </div>
        <div class="col-8 col-md-3">
            <label class="form-label small fw-semibold mb-1">Search</label>
            <input type="text" name="search" value="<?= View::e($filters['search'] ?? '') ?>" class="form-control form-control-sm" placeholder="User, student, reason...">
        </div>
        <div class="col-4 col-md-1">
            <button type="submit" class="btn btn-sm btn-primary-green w-100">Go</button>
        </div>
    </form>
</div>

<!-- Audit Logs Table -->
<div class="card-modern overflow-hidden">
    <div class="table-responsive">
        <table class="table table-modern">
            <thead>
                <tr>
                    <th>Timestamp</th>
                    <th>User &amp; Role</th>
                    <th>Action</th>
                    <th>Context</th>
                    <th>Changes / Details</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($result['rows'])): ?>
                    <tr><td colspan="5" class="text-center py-5 text-muted">No audit logs recorded yet.</td></tr>
                <?php else: ?>
                    <?php foreach ($result['rows'] as $row): ?>
                        <tr>
                            <td><small class="font-monospace"><?= View::formatDateTime($row['created_at'], true) ?></small></td>
                            <td>
                                <div class="fw-semibold text-dark"><?= View::e($row['user_name'] ?: 'System') ?></div>
                                <small class="text-muted"><?= View::e($row['user_role'] ?: '') ?></small>
                            </td>
                            <td><span class="badge bg-light text-dark border font-monospace"><?= View::e($row['action']) ?></span></td>
                            <td>
                                <small class="text-muted d-block">
                                    <?= View::e($row['class_name'] ?? '') ?>
                                    <?= !empty($row['subject_name']) ? ' &bull; ' . View::e($row['subject_name']) : '' ?>
                                    <?= !empty($row['student_first']) ? ' &bull; ' . View::e($row['student_first'] . ' ' . $row['student_last']) : '' ?>
                                </small>
                            </td>
                            <td style="max-width: 340px;">
                                <?php if (!empty($row['reason'])): ?>
                                    <div class="small text-dark"><strong>Reason:</strong> <?= View::e($row['reason']) ?></div>
                                <?php endif; ?>
                                <?php if (!empty($row['previous_value'])): ?>
                                    <div class="text-danger text-truncate" style="font-size: 0.72rem;" title="<?= View::e($row['previous_value']) ?>">Prev: <?= View::e($row['previous_value']) ?></div>
                                <?php endif; ?>
                                <?php if (!empty($row['new_value'])): ?>
                                    <div class="text-success text-truncate" style="font-size: 0.72rem;" title="<?= View::e($row['new_value']) ?>">New: <?= View::e($row['new_value']) ?></div>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
    <?php if ($result['total_pages'] > 1): ?>
        <div class="p-3 bg-white border-top d-flex justify-content-between align-items-center small">
            <span>Showing page <?= $result['page'] ?> of <?= $result['total_pages'] ?> (<?= $result['total'] ?> total entries)</span>
            <div class="d-flex gap-1">
                <?php for ($p = max(1, $result['page'] - 2); $p <= min($result['total_pages'], $result['page'] + 2); $p++): ?>
                    <a href="<?= View::url('/admin/academic/audit-logs?page=' . $p) ?>" class="btn btn-sm <?= $p === $result['page'] ? 'btn-primary-green' : 'btn-light border' ?>"><?= $p ?></a>
                <?php endfor; ?>
            </div>
        </div>
    <?php endif; ?>
</div>
