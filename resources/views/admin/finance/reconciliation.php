<?php
use App\Helpers\Money;
use App\Helpers\View;
?>
<div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">
    <div>
        <h3 class="fw-bold mb-1" style="color: var(--eis-primary);">
            <i class="fa-solid fa-arrows-rotate me-2"></i>Bank &amp; Paystack Reconciliation
        </h3>
        <p class="text-muted small mb-0">Review Paystack settlements, bank transfers, cash receipts, duplicate warnings &amp; CSV bank statements</p>
    </div>
    <button type="button" class="btn btn-primary-green btn-sm" data-bs-toggle="modal" data-bs-target="#uploadStmtModal">
        <i class="fa-solid fa-file-csv me-1"></i> Upload Bank Statement (CSV)
    </button>
</div>

<!-- Summary Cards -->
<div class="row g-3 mb-4">
    <div class="col-6 col-md-3"><div class="card-modern p-3"><small class="text-muted fw-semibold d-block">Matched</small><h4 class="fw-bold text-success mb-0"><?= (int)$counts['matched'] ?></h4></div></div>
    <div class="col-6 col-md-3"><div class="card-modern p-3"><small class="text-muted fw-semibold d-block">Pending Review</small><h4 class="fw-bold text-warning-emphasis mb-0"><?= (int)$counts['pending'] ?></h4></div></div>
    <div class="col-6 col-md-3"><div class="card-modern p-3"><small class="text-muted fw-semibold d-block">Unmatched</small><h4 class="fw-bold text-danger mb-0"><?= (int)$counts['unmatched'] ?></h4></div></div>
    <div class="col-6 col-md-3"><div class="card-modern p-3"><small class="text-muted fw-semibold d-block">Discrepancies</small><h4 class="fw-bold text-danger mb-0"><?= (int)$counts['discrepancy'] ?></h4></div></div>
</div>

<?php if (!empty($dupWarnings)): ?>
<div class="alert alert-warning border-warning mb-4">
    <h6 class="fw-bold mb-1"><i class="fa-solid fa-triangle-exclamation me-1"></i> Duplicate Gateway Reference Warnings</h6>
    <ul class="mb-0 small">
        <?php foreach ($dupWarnings as $dw): ?>
            <li>Reference <code><?= View::e($dw['gateway_reference']) ?></code> appears <?= (int)$dw['dup_count'] ?> times (Total: <?= Money::format($dw['total_amount']) ?>)</li>
        <?php endforeach; ?>
    </ul>
</div>
<?php endif; ?>

<!-- Filter Strip -->
<div class="d-flex flex-wrap gap-2 mb-3">
    <?php foreach (['All','Matched','Pending','Unmatched','Discrepancy'] as $st): ?>
        <a href="<?= View::url('/admin/finance/reconciliation?status=' . urlencode($st) . '&channel=' . urlencode($channelFilter)) ?>"
           class="btn btn-sm <?= $statusFilter === $st ? 'btn-primary-green' : 'btn-light border' ?>"><?= $st ?></a>
    <?php endforeach; ?>
</div>

<div class="card-modern overflow-hidden mb-4">
    <div class="table-responsive">
        <table class="table table-modern">
            <thead>
                <tr>
                    <th>Channel</th>
                    <th>Ledger Transaction</th>
                    <th>Student</th>
                    <th>External Ref &amp; Statement</th>
                    <th>Ledger / External Amount</th>
                    <th>Status</th>
                    <th class="text-end">Update</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($records)): ?>
                    <tr><td colspan="7" class="text-center py-4 text-muted">No reconciliation entries found.</td></tr>
                <?php else: ?>
                    <?php foreach ($records as $r): ?>
                        <tr>
                            <td><span class="badge-accent"><?= View::e($r['source_channel']) ?></span></td>
                            <td>
                                <?php if (!empty($r['transaction_ref'])): ?>
                                    <div class="font-monospace small fw-bold"><?= View::e($r['transaction_ref']) ?></div>
                                    <small class="text-muted"><?= View::e($r['receipt_number'] ?? '') ?></small>
                                <?php else: ?>
                                    <span class="text-danger small fw-semibold">No Matched Ledger Tx</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php if (!empty($r['first_name'])): ?>
                                    <div class="small fw-semibold"><?= View::e($r['first_name'] . ' ' . $r['last_name']) ?></div>
                                    <small class="text-muted font-monospace"><?= View::e($r['student_code']) ?></small>
                                <?php else: ?>
                                    <small class="text-muted">-</small>
                                <?php endif; ?>
                            </td>
                            <td>
                                <div class="font-monospace small"><?= View::e($r['external_reference'] ?? '-') ?></div>
                                <?php if (!empty($r['batch_ref'])): ?>
                                    <small class="text-muted"><?= View::e($r['batch_ref']) ?></small>
                                <?php endif; ?>
                                <?php if (!empty($r['discrepancy_notes'])): ?>
                                    <div class="small text-muted"><?= View::e($r['discrepancy_notes']) ?></div>
                                <?php endif; ?>
                            </td>
                            <td>
                                <div class="small">Ledger: <strong><?= $r['tx_amount'] !== null ? Money::format($r['tx_amount']) : '-' ?></strong></div>
                                <div class="small text-muted">Ext: <?= $r['external_amount'] !== null ? Money::format($r['external_amount']) : '-' ?></div>
                            </td>
                            <td><?php View::component('finance_status_badge', ['status' => $r['reconciliation_status']]); ?></td>
                            <td class="text-end">
                                <form method="POST" action="<?= View::url('/admin/finance/reconciliation/update/' . (int)$r['id']) ?>" class="d-flex gap-1 justify-content-end">
                                    <?= View::csrfField() ?>
                                    <select name="reconciliation_status" class="form-select form-select-sm" style="width: 130px;">
                                        <?php foreach (['Matched','Pending','Unmatched','Discrepancy'] as $opt): ?>
                                            <option value="<?= $opt ?>" <?= $r['reconciliation_status'] === $opt ? 'selected' : '' ?>><?= $opt ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                    <button type="submit" class="btn btn-sm btn-outline-green">Save</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php if (!empty($failedTx)): ?>
<div class="card-modern overflow-hidden">
    <div class="p-3 px-4 border-bottom bg-white">
        <h6 class="fw-bold mb-0 text-danger">Failed, Rejected &amp; Reversed/Refunded Transactions</h6>
    </div>
    <div class="table-responsive">
        <table class="table table-modern">
            <thead>
                <tr><th>Reference</th><th>Student</th><th>Method</th><th>Amount</th><th>Date</th><th>Status</th></tr>
            </thead>
            <tbody>
                <?php foreach ($failedTx as $ft): ?>
                    <tr>
                        <td class="font-monospace small"><?= View::e($ft['transaction_ref']) ?></td>
                        <td><?= View::e($ft['first_name'] . ' ' . $ft['last_name']) ?> (<?= View::e($ft['student_code']) ?>)</td>
                        <td><?= View::e($ft['payment_method']) ?></td>
                        <td><?= Money::format($ft['amount']) ?></td>
                        <td><?= View::formatDate($ft['payment_date']) ?></td>
                        <td><?php View::component('finance_status_badge', ['status' => $ft['payment_status']]); ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<?php endif; ?>

<!-- Upload Statement Modal -->
<div class="modal fade" id="uploadStmtModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow rounded-4">
            <form method="POST" action="<?= View::url('/admin/finance/reconciliation/upload') ?>" enctype="multipart/form-data">
                <?= View::csrfField() ?>
                <div class="modal-header border-0 pt-4 px-4">
                    <h5 class="modal-title fw-bold" style="color: var(--eis-primary);">Upload Bank Statement (CSV)</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body p-4">
                    <p class="small text-muted">CSV format: <code>date,reference,amount</code> (e.g. <code>2026-12-03,SCB-DEP-982341,2500.00</code>). Unmatched bank rows are flagged for review and never auto-credited.</p>
                    <input type="file" name="statement_csv" class="form-control" accept=".csv" required>
                </div>
                <div class="modal-footer border-0 px-4 pb-4">
                    <button type="button" class="btn btn-light border" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary-green">Import &amp; Match</button>
                </div>
            </form>
        </div>
    </div>
</div>
