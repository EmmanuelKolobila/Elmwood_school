<?php
use App\Helpers\View;
?>
<div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">
    <div>
        <h3 class="fw-bold mb-1" style="color: var(--eis-primary);">
            <i class="fa-solid fa-clock-rotate-left me-2"></i>Financial Audit Trail
        </h3>
        <p class="text-muted small mb-0">Immutable log of every fee creation, edit, activation, payment, verification, refund, adjustment &amp; export</p>
    </div>
</div>

<form method="GET" action="<?= View::url('/admin/finance/audit-logs') ?>" class="card-modern p-3 mb-4">
    <div class="row g-2 align-items-end">
        <div class="col-md-3 col-6">
            <label class="form-label small fw-semibold mb-1">Entity Type</label>
            <select name="entity_type" class="form-select form-select-sm">
                <option value="">All</option>
                <?php foreach (['fee_definition','payment_transaction','offline_payment_submission','fee_instalment','finance_notice','school_income','school_expense','fee_refund','financial_adjustment','payment_reconciliation','paystack_webhook','export'] as $et): ?>
                    <option value="<?= $et ?>" <?= ($filters['entity_type'] ?? '') === $et ? 'selected' : '' ?>><?= $et ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-3 col-6">
            <label class="form-label small fw-semibold mb-1">Action</label>
            <input type="text" name="action" value="<?= View::e($filters['action'] ?? '') ?>" class="form-control form-control-sm" placeholder="e.g. approved, refund...">
        </div>
        <div class="col-md-2 col-6"><label class="form-label small fw-semibold mb-1">From</label><input type="date" name="date_from" value="<?= View::e($filters['date_from'] ?? '') ?>" class="form-control form-control-sm"></div>
        <div class="col-md-2 col-6"><label class="form-label small fw-semibold mb-1">To</label><input type="date" name="date_to" value="<?= View::e($filters['date_to'] ?? '') ?>" class="form-control form-control-sm"></div>
        <div class="col-md-2"><button type="submit" class="btn btn-primary-green btn-sm w-100">Filter</button></div>
    </div>
</form>

<div class="card-modern overflow-hidden">
    <div class="table-responsive">
        <table class="table table-modern">
            <thead>
                <tr>
                    <th>Timestamp</th>
                    <th>User &amp; Role</th>
                    <th>Action</th>
                    <th>Entity &amp; Student</th>
                    <th>Details / Reason</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($result['rows'])): ?>
                    <tr><td colspan="5" class="text-center py-4 text-muted">No financial audit entries recorded yet.</td></tr>
                <?php else: ?>
                    <?php foreach ($result['rows'] as $row): ?>
                        <tr>
                            <td><small class="font-monospace"><?= View::formatDateTime($row['created_at'], true) ?></small></td>
                            <td>
                                <div class="fw-semibold small"><?= View::e(trim(($row['first_name'] ?? 'System') . ' ' . ($row['last_name'] ?? ''))) ?></div>
                                <span class="badge bg-light text-dark border" style="font-size: 0.7rem;"><?= View::e($row['role_key'] ?? '') ?></span>
                            </td>
                            <td><span class="badge-brand"><?= View::e($row['action']) ?></span></td>
                            <td>
                                <div class="small fw-semibold"><?= View::e($row['entity_type']) ?> #<?= View::e($row['entity_id'] ?? '-') ?></div>
                                <?php if (!empty($row['student_first'])): ?>
                                    <small class="text-muted"><?= View::e($row['student_first'] . ' ' . $row['student_last'] . ' (' . $row['student_code'] . ')') ?></small>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php if (!empty($row['reason'])): ?>
                                    <div class="small text-danger mb-1"><strong>Reason:</strong> <?= View::e($row['reason']) ?></div>
                                <?php endif; ?>
                                <?php if (!empty($row['new_value'])): ?>
                                    <code class="small d-block text-truncate" style="max-width: 340px;"><?= View::e($row['new_value']) ?></code>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
