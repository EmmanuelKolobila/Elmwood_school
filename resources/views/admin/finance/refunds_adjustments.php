<?php
use App\Helpers\Money;
use App\Helpers\View;
?>
<div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">
    <div>
        <h3 class="fw-bold mb-1" style="color: var(--eis-primary);">
            <i class="fa-solid fa-rotate-left me-2"></i>Refunds &amp; Financial Adjustments
        </h3>
        <p class="text-muted small mb-0">Process authorised refunds, payment reallocations &amp; balance corrections with full audit preservation</p>
    </div>
    <div class="d-flex gap-2">
        <button type="button" class="btn btn-danger btn-sm" data-bs-toggle="modal" data-bs-target="#refundModal">
            <i class="fa-solid fa-rotate-left me-1"></i> Record Refund
        </button>
        <button type="button" class="btn btn-primary-green btn-sm" data-bs-toggle="modal" data-bs-target="#adjustmentModal">
            <i class="fa-solid fa-sliders me-1"></i> Record Adjustment / Reallocation
        </button>
    </div>
</div>

<div class="row g-4">
    <!-- Refunds History -->
    <div class="col-lg-6">
        <div class="card-modern overflow-hidden h-100">
            <div class="p-3 px-4 border-bottom bg-white">
                <h6 class="fw-bold mb-0 text-danger">Refunds &amp; Payment Reversals (<?= count($refunds) ?>)</h6>
            </div>
            <div class="table-responsive">
                <table class="table table-modern">
                    <thead><tr><th>Ref &amp; Student</th><th>Original Tx</th><th>Method</th><th>Amount</th><th>Reason</th></tr></thead>
                    <tbody>
                        <?php if (empty($refunds)): ?>
                            <tr><td colspan="5" class="text-center py-4 text-muted">No refunds processed.</td></tr>
                        <?php else: ?>
                            <?php foreach ($refunds as $rf): ?>
                                <tr>
                                    <td>
                                        <div class="font-monospace small fw-bold"><?= View::e($rf['refund_ref']) ?></div>
                                        <small><?= View::e($rf['first_name'] . ' ' . $rf['last_name']) ?></small>
                                    </td>
                                    <td><small class="font-monospace"><?= View::e($rf['receipt_number'] ?: $rf['transaction_ref']) ?></small></td>
                                    <td><small><?= View::e($rf['refund_method']) ?></small></td>
                                    <td class="fw-bold text-danger"><?= Money::format($rf['amount']) ?></td>
                                    <td><small class="text-muted"><?= View::e($rf['reason']) ?></small></td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Adjustments History -->
    <div class="col-lg-6">
        <div class="card-modern overflow-hidden h-100">
            <div class="p-3 px-4 border-bottom bg-white">
                <h6 class="fw-bold mb-0" style="color: var(--eis-primary);">Financial Adjustments &amp; Reallocations (<?= count($adjustments) ?>)</h6>
            </div>
            <div class="table-responsive">
                <table class="table table-modern">
                    <thead><tr><th>Ref &amp; Student</th><th>Type</th><th>Fee</th><th>Amount</th><th>Reason</th></tr></thead>
                    <tbody>
                        <?php if (empty($adjustments)): ?>
                            <tr><td colspan="5" class="text-center py-4 text-muted">No financial adjustments recorded.</td></tr>
                        <?php else: ?>
                            <?php foreach ($adjustments as $adj): ?>
                                <tr>
                                    <td>
                                        <div class="font-monospace small fw-bold"><?= View::e($adj['adjustment_ref']) ?></div>
                                        <small><?= View::e($adj['first_name'] . ' ' . $adj['last_name']) ?></small>
                                    </td>
                                    <td><span class="badge-accent"><?= View::e($adj['adjustment_type']) ?></span></td>
                                    <td><small><?= View::e($adj['fee_name'] ?? '-') ?></small></td>
                                    <td class="fw-bold"><?= Money::format($adj['amount']) ?></td>
                                    <td><small class="text-muted"><?= View::e($adj['reason']) ?></small></td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Refund Modal -->
<div class="modal fade" id="refundModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow rounded-4">
            <form method="POST" action="<?= View::url('/admin/finance/refunds/process') ?>" data-confirm="Process this refund? The original transaction will be preserved in audit history.">
                <?= View::csrfField() ?>
                <div class="modal-header border-0 pt-4 px-4">
                    <h5 class="modal-title fw-bold text-danger">Process Approved Refund</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="form-label">Select Verified Transaction *</label>
                        <select name="payment_transaction_id" class="form-select" required>
                            <?php foreach ($successfulTx as $tx): ?>
                                <option value="<?= (int)$tx['id'] ?>">
                                    <?= View::e(($tx['receipt_number'] ?: $tx['transaction_ref']) . ' - ' . $tx['first_name'] . ' ' . $tx['last_name'] . ' (' . Money::format($tx['amount']) . ')') ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="row g-2 mb-3">
                        <div class="col-6"><label class="form-label">Refund Amount (GH&#8373;) *</label><input type="number" step="0.01" min="0.01" name="amount" class="form-control" required></div>
                        <div class="col-6">
                            <label class="form-label">Refund Method *</label>
                            <select name="refund_method" class="form-select">
                                <option value="Bank Transfer">Bank Transfer</option>
                                <option value="Cash">Cash</option>
                                <option value="Paystack Refund">Paystack Refund (Gateway Verified)</option>
                                <option value="Other Approved Refund">Other Approved Refund</option>
                            </select>
                        </div>
                    </div>
                    <div class="mb-2"><label class="form-label">Reason (Required) *</label><textarea name="reason" class="form-control" rows="2" required></textarea></div>
                </div>
                <div class="modal-footer border-0 px-4 pb-4">
                    <button type="button" class="btn btn-light border" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-danger">Confirm Refund</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Adjustment Modal -->
<div class="modal fade" id="adjustmentModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 shadow rounded-4">
            <form method="POST" action="<?= View::url('/admin/finance/adjustments/process') ?>" data-confirm="Apply this financial adjustment? This action is permanently audited.">
                <?= View::csrfField() ?>
                <div class="modal-header border-0 pt-4 px-4">
                    <h5 class="modal-title fw-bold" style="color: var(--eis-primary);">Record Authorised Financial Adjustment</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body p-4">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Student *</label>
                            <select name="student_id" id="adjStudentSelect" class="form-select" required onchange="loadStudentObls(this.value)">
                                <option value="">-- Choose Student --</option>
                                <?php foreach ($students as $st): ?>
                                    <option value="<?= (int)$st['id'] ?>"><?= View::e($st['student_id'] . ' - ' . $st['first_name'] . ' ' . $st['last_name']) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Adjustment Type *</label>
                            <select name="adjustment_type" id="adjTypeSelect" class="form-select" onchange="toggleTransferFields(this.value)" required>
                                <option value="Credit Adjustment">Credit Adjustment (Reduce Balance)</option>
                                <option value="Debit Correction">Debit Correction (Increase Balance)</option>
                                <option value="Offline Correction">Offline Transaction Correction</option>
                                <option value="Allocation Transfer">Reallocate Payment Between Fees</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Affected Fee Obligation *</label>
                            <select name="student_fee_obligation_id" id="adjOblSelect" class="form-select" required></select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Amount (GH&#8373;) *</label>
                            <input type="number" step="0.01" min="0.01" name="amount" class="form-control" required>
                        </div>
                        <div class="col-md-6 transfer-field d-none">
                            <label class="form-label">Source Payment Transaction</label>
                            <select name="payment_transaction_id" id="adjTxSelect" class="form-select"></select>
                        </div>
                        <div class="col-md-6 transfer-field d-none">
                            <label class="form-label">Destination Fee Obligation</label>
                            <select name="target_obligation_id" id="adjTargetOblSelect" class="form-select"></select>
                        </div>
                        <div class="col-12">
                            <label class="form-label">Reason (Required) *</label>
                            <textarea name="reason" class="form-control" rows="2" required placeholder="Explain the financial justification for this adjustment..."></textarea>
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-0 px-4 pb-4">
                    <button type="button" class="btn btn-light border" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary-green">Save Adjustment</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function toggleTransferFields(type) {
    document.querySelectorAll('.transfer-field').forEach(el => {
        if (type === 'Allocation Transfer') el.classList.remove('d-none');
        else el.classList.add('d-none');
    });
}
async function loadStudentObls(studentId) {
    if (!studentId) return;
    const res = await fetch(getAppUrl('/admin/finance/ajax/student-obligations/' + studentId));
    const data = await res.json();
    const oblSel = document.getElementById('adjOblSelect');
    const targetSel = document.getElementById('adjTargetOblSelect');
    const txSel = document.getElementById('adjTxSelect');
    oblSel.innerHTML = '';
    targetSel.innerHTML = '';
    txSel.innerHTML = '';
    (data.obligations || []).forEach(o => {
        const txt = o.fee_name + ' (Bal: GH₵' + o.balance + ')';
        oblSel.add(new Option(txt, o.id));
        targetSel.add(new Option(txt, o.id));
    });
    (data.transactions || []).forEach(t => {
        txSel.add(new Option((t.receipt_number || t.transaction_ref) + ' (GH₵' + t.amount + ')', t.id));
    });
}
</script>
