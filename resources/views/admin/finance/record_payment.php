<?php
use App\Helpers\Money;
use App\Helpers\View;
?>
<div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">
    <div>
        <h3 class="fw-bold mb-1" style="color: var(--eis-primary);">
            <i class="fa-solid fa-hand-holding-dollar me-2"></i>Record Offline / Cash / Bank Payment
        </h3>
        <p class="text-muted small mb-0">Log verified bank transfers, cash receipts, or approved offline payments and allocate to a specific fee</p>
    </div>
    <a href="<?= View::url('/admin/finance/transactions') ?>" class="btn btn-light border btn-sm">
        <i class="fa-solid fa-arrow-left me-1"></i> Transactions
    </a>
</div>

<div class="card-modern p-4 mb-4">
    <form method="GET" action="<?= View::url('/admin/finance/record-payment') ?>">
        <label class="form-label fw-bold">Step 1: Select Student Account</label>
        <div class="row g-2">
            <div class="col-md-9">
                <select name="student_id" class="form-select" onchange="this.form.submit()">
                    <option value="">-- Choose Student --</option>
                    <?php foreach ($students as $st): ?>
                        <option value="<?= (int)$st['id'] ?>" <?= $studentId === (int)$st['id'] ? 'selected' : '' ?>>
                            <?= View::e($st['student_id'] . ' - ' . $st['first_name'] . ' ' . $st['last_name'] . ' (' . $st['class_name'] . ')') ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-3">
                <button type="submit" class="btn btn-outline-green w-100">Load Student Fees</button>
            </div>
        </div>
    </form>
</div>

<?php if ($selectedStudent): ?>
    <div class="card-modern p-4">
        <h6 class="fw-bold mb-3" style="color: var(--eis-primary);">
            Step 2: Allocate Payment for <?= View::e($selectedStudent['first_name'] . ' ' . $selectedStudent['last_name']) ?> (<?= View::e($selectedStudent['student_id']) ?>)
        </h6>

        <?php if (empty($obligations)): ?>
            <div class="alert alert-success mb-0">This student has no outstanding fee balances.</div>
        <?php else: ?>
            <form method="POST" action="<?= View::url('/admin/finance/save-payment') ?>">
                <?= View::csrfField() ?>
                <input type="hidden" name="student_id" value="<?= (int)$selectedStudent['id'] ?>">

                <div class="row g-3">
                    <div class="col-12">
                        <label class="form-label">Select Fee Obligation to Credit *</label>
                        <select name="student_fee_obligation_id" id="oblSelect" class="form-select" required onchange="updateMaxBalance()">
                            <?php foreach ($obligations as $o): ?>
                                <option value="<?= (int)$o['id'] ?>" data-balance="<?= View::e($o['balance']) ?>">
                                    [<?= View::e($o['fee_scope']) ?>] <?= View::e($o['fee_name']) ?> (<?= View::e($o['term_name']) ?>) &mdash; Balance: <?= Money::format($o['balance']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Amount Paid (GH&#8373;) *</label>
                        <input type="number" step="0.01" min="0.01" name="amount" id="amountInput" class="form-control fw-bold text-success" value="<?= View::e($obligations[0]['balance']) ?>" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Payment Date *</label>
                        <input type="date" name="payment_date" class="form-control" value="<?= date('Y-m-d') ?>" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Payment Method *</label>
                        <select name="payment_method" class="form-select" required>
                            <option value="Bank Transfer">Bank Transfer</option>
                            <option value="Cash">Cash</option>
                            <option value="Other Approved Offline Payment">Other Approved Offline Payment</option>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Unique Transaction Reference / Slip No. *</label>
                        <input type="text" name="transaction_ref" class="form-control" value="EIS-OFF-<?= date('YmdHis') ?>" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Bank / Payment Channel Details</label>
                        <input type="text" name="payment_channel" class="form-control" placeholder="e.g. GCB Bank Slip #4521 or Bursar Cash Desk">
                    </div>
                    <div class="col-12">
                        <label class="form-label">Remarks / Notes</label>
                        <input type="text" name="notes" class="form-control" placeholder="Optional cashier remarks">
                    </div>
                </div>
                <div class="mt-4 text-end">
                    <button type="submit" class="btn btn-primary-green px-4">
                        <i class="fa-solid fa-check-double me-1"></i> Verify Payment &amp; Issue Receipt
                    </button>
                </div>
            </form>
        <?php endif; ?>
    </div>
<?php endif; ?>

<script>
function updateMaxBalance() {
    const sel = document.getElementById('oblSelect');
    const opt = sel.options[sel.selectedIndex];
    if (opt && opt.dataset.balance) {
        document.getElementById('amountInput').value = opt.dataset.balance;
    }
}
</script>
