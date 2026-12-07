<?php
use App\Helpers\View;
?>
<div class="mb-3">
    <h3 class="fw-bold mb-1" style="color:#5d7936;"><i class="fa-solid fa-clipboard-list me-2"></i>Live Activities &amp; Media Audit Logs</h3>
    <p class="text-muted small mb-0">Immutable activity ledger covering uploads, permissions, consent changes, approvals, removals &amp; settings updates.</p>
</div>

<div class="card border-0 shadow-sm mb-3" style="border-radius:14px;">
    <div class="card-body">
        <form method="GET" action="<?= View::url('/admin/live-activities/audit-logs') ?>" class="row g-2 align-items-end">
            <div class="col-md-3">
                <label class="form-label small fw-semibold text-muted mb-1">Search</label>
                <input type="text" name="search" value="<?= View::e($filters['search'] ?? '') ?>" class="form-control form-control-sm" placeholder="Action, actor, post...">
            </div>
            <div class="col-md-3">
                <label class="form-label small fw-semibold text-muted mb-1">Action Type</label>
                <select name="action" class="form-select form-select-sm">
                    <option value="">All Actions</option>
                    <?php foreach ($actions as $a): ?>
                        <option value="<?= View::e($a['action']) ?>" <?= ($filters['action'] ?? '') === $a['action'] ? 'selected' : '' ?>><?= View::e($a['action']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label small fw-semibold text-muted mb-1">From</label>
                <input type="date" name="date_from" value="<?= View::e($filters['date_from'] ?? '') ?>" class="form-control form-control-sm">
            </div>
            <div class="col-md-2">
                <label class="form-label small fw-semibold text-muted mb-1">To</label>
                <input type="date" name="date_to" value="<?= View::e($filters['date_to'] ?? '') ?>" class="form-control form-control-sm">
            </div>
            <div class="col-md-2 d-flex gap-1">
                <button type="submit" class="btn btn-sm text-white fw-semibold flex-grow-1" style="background:#5d7936;">Filter</button>
                <a href="<?= View::url('/admin/live-activities/audit-logs') ?>" class="btn btn-sm btn-outline-secondary">Reset</a>
            </div>
        </form>
    </div>
</div>

<div class="card border-0 shadow-sm" style="border-radius:14px;">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0 small">
            <thead class="table-light">
                <tr>
                    <th>Timestamp</th>
                    <th>Action</th>
                    <th>Actor</th>
                    <th>Context</th>
                    <th>Summary</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($result['rows'])): ?>
                    <tr><td colspan="5" class="text-center text-muted py-4">No audit log entries recorded yet.</td></tr>
                <?php else: ?>
                    <?php foreach ($result['rows'] as $row): ?>
                        <tr>
                            <td class="text-nowrap"><?= View::formatDateTime($row['created_at']) ?></td>
                            <td><code><?= View::e($row['action']) ?></code></td>
                            <td>
                                <?= View::e(($row['actor_first'] ?? 'System') . ' ' . ($row['actor_last'] ?? '')) ?>
                                <div class="text-muted"><?= View::e($row['actor_role'] ?? '') ?></div>
                            </td>
                            <td>
                                <?php if (!empty($row['post_code'])): ?>
                                    <span class="badge bg-light text-dark border"><?= View::e($row['post_code']) ?></span>
                                <?php endif; ?>
                                <?php if (!empty($row['class_name'])): ?>
                                    <div><?= View::e($row['class_nickname'] ?: $row['class_name']) ?></div>
                                <?php endif; ?>
                                <?php if (!empty($row['student_first'])): ?>
                                    <div class="text-muted"><?= View::e($row['student_first'] . ' ' . $row['student_last']) ?></div>
                                <?php endif; ?>
                            </td>
                            <td><?= View::e($row['summary'] ?? '') ?></td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
