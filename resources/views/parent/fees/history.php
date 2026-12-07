<?php
use App\Helpers\Money;
use App\Helpers\View;
?>
<div class="mb-3">
    <h3 class="h5 h4-md fw-bold mb-1" style="color: var(--eis-primary);">
        <i class="fa-solid fa-clock-rotate-left me-2"></i>Payment History &amp; Receipts
    </h3>
    <p class="text-muted small mb-0">View confirmed transactions, download official receipts, and track pending offline verification submissions</p>
</div>

<?php View::component('parent_fees_nav', ['activeChild' => $activeChild]); ?>

<!-- Search & Filters -->
<form method="GET" action="<?= View::url('/parent/fees/history') ?>" class="card-modern p-3 mb-4">
    <div class="row g-2 align-items-end">
        <div class="col-12 col-sm-6 col-md-3">
            <label class="form-label small fw-semibold mb-1">Child</label>
            <select name="filter_child_id" class="form-select form-select-sm">
                <option value="">All My Children</option>
                <?php foreach ($children as $ch): ?>
                    <option value="<?= (int)$ch['id'] ?>" <?= (int)($filters['student_id'] ?? 0) === (int)$ch['id'] ? 'selected' : '' ?>><?= View::e($ch['first_name'] . ' ' . $ch['last_name']) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-6 col-sm-6 col-md-2">
            <label class="form-label small fw-semibold mb-1">Status</label>
            <select name="payment_status" class="form-select form-select-sm">
                <option value="">All</option>
                <?php foreach (['Successful','Pending','Failed','Rejected','Refunded'] as $ps): ?>
                    <option value="<?= $ps ?>" <?= ($filters['payment_status'] ?? '') === $ps ? 'selected' : '' ?>><?= $ps ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-6 col-sm-6 col-md-2"><label class="form-label small fw-semibold mb-1">From</label><input type="date" name="date_from" value="<?= View::e($filters['date_from'] ?? '') ?>" class="form-control form-control-sm"></div>
        <div class="col-6 col-sm-6 col-md-2"><label class="form-label small fw-semibold mb-1">To</label><input type="date" name="date_to" value="<?= View::e($filters['date_to'] ?? '') ?>" class="form-control form-control-sm"></div>
        <div class="col-8 col-sm-9 col-md-2"><label class="form-label small fw-semibold mb-1">Search</label><input type="text" name="search" value="<?= View::e($filters['search'] ?? '') ?>" class="form-control form-control-sm" placeholder="Ref, fee..."></div>
        <div class="col-4 col-sm-3 col-md-1"><button type="submit" class="btn btn-primary-green btn-sm w-100">Go</button></div>
    </div>
</form>

<!-- Pending / Offline Submissions (Separated clearly from confirmed payments) -->
<?php
$pendingOffline = array_values(array_filter($offlineSubmissions, fn($s) => $s['status'] !== 'Approved'));
?>
<?php if (!empty($pendingOffline)): ?>
<div class="card-modern overflow-hidden mb-4" style="border-left: 4px solid #d97706;">
    <div class="p-3 px-md-4 border-bottom bg-white">
        <h6 class="fw-bold mb-0 text-warning-emphasis">Pending / Offline Payment Submissions (Not Yet Credited)</h6>
    </div>

    <!-- Mobile Cards -->
    <div class="d-md-none p-3">
        <div class="d-flex flex-column gap-2">
            <?php foreach ($pendingOffline as $po): ?>
                <div class="p-3 rounded-3 border bg-light">
                    <div class="d-flex justify-content-between align-items-start gap-2 mb-1">
                        <div class="min-w-0">
                            <div class="fw-bold text-dark small"><?= View::e($po['fee_name']) ?></div>
                            <div class="font-monospace text-muted text-break" style="font-size: 0.72rem;"><?= View::e($po['submission_ref']) ?></div>
                        </div>
                        <div class="flex-shrink-0">
                            <?php View::component('finance_status_badge', ['status' => $po['status']]); ?>
                        </div>
                    </div>
                    <div class="d-flex justify-content-between align-items-center small mt-2 pt-2 border-top">
                        <span class="text-muted"><?= View::e($po['student_first'] . ' ' . $po['student_last']) ?> &bull; <?= View::formatDate($po['payment_date']) ?></span>
                        <strong class="text-dark"><?= Money::format($po['amount_submitted']) ?></strong>
                    </div>
                    <?php if (!empty($po['rejection_reason'])): ?>
                        <div class="small text-danger mt-2"><?= View::e($po['rejection_reason']) ?></div>
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>
        </div>
    </div>

    <!-- Desktop Table -->
    <div class="table-responsive d-none d-md-block">
        <table class="table table-modern">
            <thead><tr><th>Submission Ref</th><th>Child</th><th>Fee</th><th>Amount</th><th>Method &amp; Date</th><th>Status / Notes</th></tr></thead>
            <tbody>
                <?php foreach ($pendingOffline as $po): ?>
                    <tr>
                        <td class="font-monospace small fw-bold"><?= View::e($po['submission_ref']) ?></td>
                        <td><?= View::e($po['student_first'] . ' ' . $po['student_last']) ?></td>
                        <td><?= View::e($po['fee_name']) ?></td>
                        <td class="fw-bold"><?= Money::format($po['amount_submitted']) ?></td>
                        <td><small><?= View::e($po['payment_method']) ?> &bull; <?= View::formatDate($po['payment_date']) ?></small></td>
                        <td>
                            <?php View::component('finance_status_badge', ['status' => $po['status']]); ?>
                            <?php if (!empty($po['rejection_reason'])): ?>
                                <div class="small text-danger mt-1"><?= View::e($po['rejection_reason']) ?></div>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<?php endif; ?>

<!-- Confirmed & Gateway Payment Transactions -->
<div class="card-modern overflow-hidden">
    <div class="p-3 px-md-4 border-bottom bg-white">
        <h6 class="fw-bold mb-0" style="color: var(--eis-primary);">Payment Transactions (<?= count($transactions) ?>)</h6>
    </div>

    <!-- Mobile Card View -->
    <div class="d-md-none p-3">
        <?php if (empty($transactions)): ?>
            <div class="text-center py-4 text-muted small">No payment transactions found.</div>
        <?php else: ?>
            <div class="d-flex flex-column gap-3">
                <?php foreach ($transactions as $tx): ?>
                    <div class="p-3 rounded-3 border bg-light">
                        <div class="d-flex justify-content-between align-items-start gap-2 mb-1">
                            <div class="min-w-0">
                                <div class="fw-bold text-dark"><?= View::e($tx['fee_name'] ?? 'School Fee') ?></div>
                                <small class="text-muted d-block"><?= View::e($tx['student_first'] . ' ' . $tx['student_last']) ?></small>
                            </div>
                            <div class="text-end flex-shrink-0">
                                <div class="fw-bold text-success"><?= Money::format($tx['amount']) ?></div>
                                <?php View::component('finance_status_badge', ['status' => $tx['payment_status']]); ?>
                            </div>
                        </div>

                        <div class="small text-muted mt-2 pt-2 border-top d-flex flex-wrap justify-content-between gap-1">
                            <span><i class="fa-solid fa-credit-card me-1"></i><?= View::e($tx['payment_method']) ?></span>
                            <span><i class="fa-regular fa-calendar me-1"></i><?= View::formatDate($tx['payment_date']) ?></span>
                        </div>
                        <div class="font-monospace text-muted text-break mt-1" style="font-size: 0.72rem;">
                            Ref: <?= View::e($tx['transaction_ref']) ?>
                            <?php if (!empty($tx['receipt_number'])): ?>
                                <br><span class="text-success">Receipt: <?= View::e($tx['receipt_number']) ?></span>
                            <?php endif; ?>
                        </div>

                        <?php if (in_array($tx['payment_status'], ['Successful','Partially Refunded','Refunded'], true) && $tx['verification_status'] === 'Verified'): ?>
                            <div class="d-grid mt-2 pt-2 border-top">
                                <a href="<?= View::url('/parent/fees/receipt/' . (int)$tx['id'] . '?child_id=' . (int)$tx['student_id']) ?>" target="_blank" class="btn btn-sm btn-primary-green">
                                    <i class="fa-solid fa-print me-1"></i> View / Print Receipt
                                </a>
                            </div>
                        <?php endif; ?>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>

    <!-- Desktop Table View -->
    <div class="table-responsive d-none d-md-block">
        <table class="table table-modern">
            <thead>
                <tr>
                    <th>Reference</th>
                    <th>Child</th>
                    <th>Fee Name</th>
                    <th>Amount</th>
                    <th>Method</th>
                    <th>Date</th>
                    <th>Status</th>
                    <th class="text-end">Receipt</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($transactions)): ?>
                    <tr><td colspan="8" class="text-center py-5 text-muted">No payment transactions found.</td></tr>
                <?php else: ?>
                    <?php foreach ($transactions as $tx): ?>
                        <tr>
                            <td>
                                <div class="font-monospace small fw-bold"><?= View::e($tx['transaction_ref']) ?></div>
                                <?php if (!empty($tx['receipt_number'])): ?>
                                    <small class="text-success font-monospace"><?= View::e($tx['receipt_number']) ?></small>
                                <?php endif; ?>
                            </td>
                            <td><?= View::e($tx['student_first'] . ' ' . $tx['student_last']) ?></td>
                            <td><?= View::e($tx['fee_name'] ?? 'School Fee') ?></td>
                            <td class="fw-bold text-success"><?= Money::format($tx['amount']) ?></td>
                            <td><small><?= View::e($tx['payment_method']) ?></small></td>
                            <td><small><?= View::formatDate($tx['payment_date']) ?></small></td>
                            <td><?php View::component('finance_status_badge', ['status' => $tx['payment_status']]); ?></td>
                            <td class="text-end">
                                <?php if (in_array($tx['payment_status'], ['Successful','Partially Refunded','Refunded'], true) && $tx['verification_status'] === 'Verified'): ?>
                                    <a href="<?= View::url('/parent/fees/receipt/' . (int)$tx['id'] . '?child_id=' . (int)$tx['student_id']) ?>" target="_blank" class="btn btn-sm btn-primary-green">
                                        <i class="fa-solid fa-print me-1"></i> Receipt
                                    </a>
                                <?php else: ?>
                                    <span class="text-muted small">-</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
