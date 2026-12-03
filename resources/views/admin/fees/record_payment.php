<?php
use App\Helpers\View;
use App\Helpers\Session;
?>
<div class="row align-items-center mb-4">
    <div class="col-md-7">
        <h2 class="h4 fw-bold mb-1" style="color: var(--eis-primary);">
            <i class="fa-solid fa-hand-holding-dollar me-2"></i>Record Manual Fee Payment
        </h2>
        <p class="text-muted small mb-0">
            Log bank deposits, wire transfers, cheque payments, or cash receipts and generate official verified payment receipts
        </p>
    </div>
    <div class="col-md-5 text-md-end mt-3 mt-md-0">
        <a href="<?= View::url('/admin/fees') ?>" class="btn btn-light border">
            <i class="fa-solid fa-arrow-left me-1"></i> Dashboard
        </a>
    </div>
</div>

<!-- Step 1: Select Student -->
<div class="card border-0 shadow-sm rounded-4 bg-white p-4 mb-4">
    <form method="GET" action="<?= View::url('/admin/fees/record-payment') ?>">
        <label class="form-label fw-bold mb-2" style="color: var(--eis-primary);">
            <i class="fa-solid fa-magnifying-glass me-1"></i>Step 1: Select Student Account
        </label>
        <div class="row g-2">
            <div class="col-md-9">
                <select name="student_id" class="form-select select2-enable" onchange="this.form.submit()">
                    <option value="">-- Choose Student by Name or Student ID --</option>
                    <?php foreach ($students as $st): ?>
                        <option value="<?= $st['id'] ?>" <?= $studentId === (int)$st['id'] ? 'selected' : '' ?>>
                            <?= View::e($st['first_name'] . ' ' . $st['last_name']) ?> (<?= View::e($st['student_id']) ?> - <?= View::e($st['class_nickname'] ?: $st['class_name']) ?>)
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-3">
                <button type="submit" class="btn btn-light border w-100">
                    <i class="fa-solid fa-user-check me-1"></i> Load Student
                </button>
            </div>
        </div>
    </form>
</div>

<?php if ($selectedStudent): ?>
    <!-- Student Header & Fee Status -->
    <div class="card border-0 shadow-sm rounded-4 bg-white p-4 mb-4">
        <div class="d-flex align-items-center justify-content-between flex-wrap gap-3">
            <div class="d-flex align-items-center gap-3">
                <div style="width: 50px; height: 50px; border-radius: 50%; background: var(--eis-primary-subtle); color: var(--eis-primary); display: flex; align-items: center; justify-content: center; font-weight: 700; font-size: 1.3rem;">
                    <?= strtoupper(substr($selectedStudent['first_name'], 0, 1)) ?>
                </div>
                <div>
                    <h5 class="fw-bold mb-0 text-dark"><?= View::e($selectedStudent['first_name'] . ' ' . $selectedStudent['last_name']) ?></h5>
                    <small class="text-muted">
                        ID: <span class="badge bg-light text-dark border"><?= View::e($selectedStudent['student_id']) ?></span> &bull; 
                        Class: <strong><?= View::e($selectedStudent['class_name']) ?> (<?= View::e($selectedStudent['class_nickname'] ?: 'Class') ?>)</strong> &bull; 
                        Dept: <?= View::e($selectedStudent['department_name']) ?>
                    </small>
                </div>
            </div>
            <div>
                <a href="<?= View::url('/admin/fees/ledger/' . $selectedStudent['id']) ?>" target="_blank" class="btn btn-sm btn-outline-secondary">
                    <i class="fa-solid fa-book-open me-1"></i> View Full Ledger
                </a>
            </div>
        </div>
    </div>

    <!-- Step 2: Payment Details Form -->
    <div class="card border-0 shadow-sm rounded-4 bg-white p-4 mb-4">
        <h5 class="fw-bold mb-3" style="color: var(--eis-primary);">
            <i class="fa-solid fa-file-invoice-dollar me-2"></i>Step 2: Enter Payment Receipt Details
        </h5>

        <?php if (empty($unpaidFeeRecords)): ?>
            <div class="alert alert-success border-0 shadow-sm rounded-3">
                <i class="fa-solid fa-circle-check me-2"></i> This student has no pending fee notices or outstanding balances. All term dues are fully cleared!
            </div>
        <?php else: ?>
            <form method="POST" action="<?= View::url('/admin/fees/save-payment') ?>">
                <input type="hidden" name="csrf_token" value="<?= View::e(Session::getCsrfToken()) ?>">
                <input type="hidden" name="student_id" value="<?= (int)$selectedStudent['id'] ?>">

                <div class="mb-3">
                    <label class="form-label small fw-semibold">Select Fee Notice / Invoice to Credit <span class="text-danger">*</span></label>
                    <select name="student_fee_record_id" id="feeRecordSelect" class="form-select" required onchange="handleRecordChange(this)">
                        <?php foreach ($unpaidFeeRecords as $ufr): ?>
                            <option value="<?= $ufr['id'] ?>" data-balance="<?= (float)$ufr['balance'] ?>" data-total="<?= (float)$ufr['total_due'] ?>" data-paid="<?= (float)$ufr['paid_amount'] ?>">
                                <?= View::e($ufr['notice_title']) ?> &bull; Due: GHA <?= number_format((float)$ufr['total_due']) ?> | Outstanding: GHA <?= number_format((float)$ufr['balance']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold">Amount Paid (GHA) <span class="text-danger">*</span></label>
                        <input type="number" step="1000" min="1" name="amount_paid" id="amountPaidInput" class="form-control form-control-lg fw-bold text-success" value="<?= (float)($unpaidFeeRecords[0]['balance'] ?? 0) ?>" required>
                        <small class="text-muted">You can record partial or full balance payments.</small>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold">Payment Date <span class="text-danger">*</span></label>
                        <input type="date" name="payment_date" class="form-control form-control-lg" value="<?= date('Y-m-d') ?>" required>
                    </div>
                </div>

                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold">Payment Method <span class="text-danger">*</span></label>
                        <select name="payment_method_note" class="form-select" required>
                            <option value="Bank Deposit Slip">Bank Deposit Slip</option>
                            <option value="Electronic Funds Transfer / Wire">Electronic Funds Transfer / Wire</option>
                            <option value="Direct Cash Payment">Direct Cash Payment</option>
                            <option value="Bank Cheque">Bank Cheque</option>
                            <option value="Mobile Money Manual Record">Mobile Money Manual Record</option>
                            <option value="POS Card Terminal">POS Card Terminal</option>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold">Bank Reference / Slip / Cheque No. <span class="text-danger">*</span></label>
                        <input type="text" name="reference_number" class="form-control" placeholder="e.g. SCB-DEP-849201, CHQ-004521" required>
                    </div>
                </div>

                <div class="mb-4">
                    <label class="form-label small fw-semibold">Cashier Remarks / Internal Notes</label>
                    <input type="text" name="notes" class="form-control" placeholder="e.g. Paid by father Marcus Davis at Main Campus cashier desk">
                </div>

                <div class="text-end">
                    <button type="submit" class="btn btn-primary-eis px-4 py-2 fs-6 shadow-sm fw-semibold">
                        <i class="fa-solid fa-receipt me-1"></i> Post Payment & Issue Official Receipt
                    </button>
                </div>
            </form>
        <?php endif; ?>
    </div>
<?php endif; ?>

<script>
function handleRecordChange(sel) {
    const opt = sel.options[sel.selectedIndex];
    if (opt && opt.dataset.balance) {
        document.getElementById('amountPaidInput').value = opt.dataset.balance;
    }
}
</script>
