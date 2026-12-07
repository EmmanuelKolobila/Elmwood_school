<?php
use App\Helpers\Money;
use App\Helpers\View;
?>
<div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">
    <div>
        <h3 class="fw-bold mb-1" style="color: var(--eis-primary);">
            <i class="fa-solid fa-money-bill-transfer me-2"></i>Payments &amp; Transactions
        </h3>
        <p class="text-muted small mb-0">Complete ledger of online Paystack payments, bank transfers, cash &amp; approved offline transactions</p>
    </div>
    <div class="d-flex gap-2">
        <a href="<?= View::url('/admin/finance/record-payment') ?>" class="btn btn-primary-green btn-sm">
            <i class="fa-solid fa-plus me-1"></i> Record Offline Payment
        </a>
        <a href="<?= View::url('/admin/finance/transactions/export?' . http_build_query($filters)) ?>" class="btn btn-outline-green btn-sm">
            <i class="fa-solid fa-file-csv me-1"></i> Export CSV
        </a>
    </div>
</div>

<form method="GET" action="<?= View::url('/admin/finance/transactions') ?>" class="card-modern p-3 mb-4">
    <div class="row g-2 align-items-end">
        <div class="col-md-3 col-6">
            <label class="form-label small fw-semibold mb-1">Search</label>
            <input type="text" name="search" value="<?= View::e($filters['search'] ?? '') ?>" class="form-control form-control-sm" placeholder="Ref, receipt, student...">
        </div>
        <div class="col-md-2 col-6">
            <label class="form-label small fw-semibold mb-1">Method</label>
            <select name="payment_method" class="form-select form-select-sm">
                <option value="">All Methods</option>
                <?php foreach (['Paystack Online Payment','Bank Transfer','Cash','Other Approved Offline Payment'] as $pm): ?>
                    <option value="<?= View::e($pm) ?>" <?= ($filters['payment_method'] ?? '') === $pm ? 'selected' : '' ?>><?= View::e($pm) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-2 col-6">
            <label class="form-label small fw-semibold mb-1">Status</label>
            <select name="payment_status" class="form-select form-select-sm">
                <option value="">All Statuses</option>
                <?php foreach (['Pending','Successful','Failed','Rejected','Refunded','Partially Refunded'] as $ps): ?>
                    <option value="<?= View::e($ps) ?>" <?= ($filters['payment_status'] ?? '') === $ps ? 'selected' : '' ?>><?= View::e($ps) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-2 col-6">
            <label class="form-label small fw-semibold mb-1">From Date</label>
            <input type="date" name="date_from" value="<?= View::e($filters['date_from'] ?? '') ?>" class="form-control form-control-sm">
        </div>
        <div class="col-md-2 col-6">
            <label class="form-label small fw-semibold mb-1">To Date</label>
            <input type="date" name="date_to" value="<?= View::e($filters['date_to'] ?? '') ?>" class="form-control form-control-sm">
        </div>
        <div class="col-md-1 col-6">
            <button type="submit" class="btn btn-primary-green btn-sm w-100">Go</button>
        </div>
    </div>
</form>

<div class="card-modern overflow-hidden">
    <div class="table-responsive">
        <table class="table table-modern">
            <thead>
                <tr>
                    <th>Tx Reference</th>
                    <th>Student</th>
                    <th>Parent</th>
                    <th>Fee Name</th>
                    <th>Amount</th>
                    <th>Method</th>
                    <th>Date</th>
                    <th>Status</th>
                    <th>Verification</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($result['rows'])): ?>
                    <tr><td colspan="10" class="text-center py-5 text-muted">No transactions found.</td></tr>
                <?php else: ?>
                    <?php foreach ($result['rows'] as $r): ?>
                        <tr>
                            <td>
                                <div class="font-monospace small fw-bold"><?= View::e($r['transaction_ref']) ?></div>
                                <?php if (!empty($r['receipt_number'])): ?>
                                    <small class="text-success font-monospace"><?= View::e($r['receipt_number']) ?></small>
                                <?php endif; ?>
                            </td>
                            <td>
                                <div class="fw-semibold"><?= View::e($r['student_first'] . ' ' . $r['student_last']) ?></div>
                                <small class="text-muted font-monospace"><?= View::e($r['student_code']) ?></small>
                            </td>
                            <td><small><?= View::e(trim(($r['parent_first'] ?? '') . ' ' . ($r['parent_last'] ?? '')) ?: '-') ?></small></td>
                            <td><small><?= View::e($r['fee_name'] ?? 'School Fee') ?></small></td>
                            <td class="fw-bold text-success"><?= Money::format($r['amount']) ?></td>
                            <td>
                                <div class="small"><?= View::e($r['payment_method']) ?></div>
                                <?php if (!empty($r['payment_channel'])): ?>
                                    <small class="text-muted"><?= View::e($r['payment_channel']) ?></small>
                                <?php endif; ?>
                            </td>
                            <td><small><?= View::formatDate($r['payment_date']) ?></small></td>
                            <td><?php View::component('finance_status_badge', ['status' => $r['payment_status']]); ?></td>
                            <td><?php View::component('finance_status_badge', ['status' => $r['verification_status']]); ?></td>
                            <td class="text-end">
                                <div class="d-flex gap-1 justify-content-end">
                                    <?php if (!empty($r['receipt_number'])): ?>
                                        <a href="<?= View::url('/admin/finance/receipt/' . (int)$r['id']) ?>" target="_blank" class="btn btn-sm btn-light border" title="Print / View Receipt">
                                            <i class="fa-solid fa-print"></i>
                                        </a>
                                    <?php endif; ?>
                                    <?php if (!empty($r['offline_submission_id'])): ?>
                                        <a href="<?= View::url('/admin/finance/verification/receipt/' . (int)$r['offline_submission_id']) ?>" target="_blank" class="btn btn-sm btn-outline-secondary" title="View Uploaded Proof">
                                            <i class="fa-solid fa-paperclip"></i>
                                        </a>
                                    <?php endif; ?>
                                    <a href="<?= View::url('/admin/finance/accounts/' . (int)$r['student_id']) ?>" class="btn btn-sm btn-outline-green" title="Student Account">
                                        <i class="fa-solid fa-user"></i>
                                    </a>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
    <?php if ($result['total_pages'] > 1): ?>
        <div class="p-3 border-top d-flex justify-content-between align-items-center bg-white">
            <small class="text-muted">Page <?= $result['page'] ?> of <?= $result['total_pages'] ?> (<?= $result['total'] ?> transactions)</small>
            <div class="d-flex gap-1">
                <?php for ($p = 1; $p <= $result['total_pages']; $p++): ?>
                    <a href="<?= View::url('/admin/finance/transactions?' . http_build_query(array_merge($_GET, ['page' => $p]))) ?>" class="btn btn-sm <?= $p === $result['page'] ? 'btn-primary-green' : 'btn-light border' ?>"><?= $p ?></a>
                <?php endfor; ?>
            </div>
        </div>
    <?php endif; ?>
</div>
