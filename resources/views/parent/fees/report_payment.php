<?php
use App\Helpers\Money;
use App\Helpers\View;

$st = $activeChild;
?>
<div class="mb-3">
    <h3 class="h5 h4-md fw-bold mb-1" style="color: var(--eis-primary);">
        <i class="fa-solid fa-cloud-arrow-up me-2"></i>Report a Payment / Upload Receipt
    </h3>
    <p class="text-muted small mb-0">Submit proof of bank transfer or approved offline payment for verification by the school finance office.</p>
</div>

<?php View::component('parent_fees_nav', ['activeChild' => $activeChild]); ?>

<div class="row g-3 g-md-4">
    <div class="col-lg-6">
        <div class="card-modern p-3 p-md-4">
            <?php if (empty($unpaidObligations)): ?>
                <div class="alert alert-success mb-0">No unpaid fees remaining for <?= View::e($st['first_name']) ?>.</div>
            <?php else: ?>
                <form method="POST" action="<?= View::url('/parent/fees/report-payment/submit') ?>" enctype="multipart/form-data">
                    <?= View::csrfField() ?>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Child *</label>
                        <select name="student_id" class="form-select" onchange="window.location='<?= View::url('/parent/fees/report-payment?child_id=') ?>'+this.value">
                            <?php foreach ($children as $ch): ?>
                                <option value="<?= (int)$ch['id'] ?>" <?= (int)$ch['id'] === (int)$st['id'] ? 'selected' : '' ?>>
                                    <?= View::e($ch['first_name'] . ' ' . $ch['last_name'] . ' (' . $ch['class_name'] . ')') ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Select Fee *</label>
                        <select name="student_fee_obligation_id" class="form-select" required>
                            <?php foreach ($unpaidObligations as $uo): ?>
                                <option value="<?= (int)$uo['id'] ?>" <?= $selectedOblId === (int)$uo['id'] ? 'selected' : '' ?>>
                                    <?= View::e($uo['fee_name']) ?> (Balance: <?= Money::format($uo['balance']) ?>)
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="row g-2 mb-3">
                        <div class="col-12 col-sm-6">
                            <label class="form-label fw-semibold">Amount Paid (GH&#8373;) *</label>
                            <input type="number" step="0.01" min="0.01" name="amount_submitted" class="form-control" required>
                        </div>
                        <div class="col-12 col-sm-6">
                            <label class="form-label fw-semibold">Payment Date *</label>
                            <input type="date" name="payment_date" class="form-control" value="<?= date('Y-m-d') ?>" required>
                        </div>
                    </div>
                    <div class="row g-2 mb-3">
                        <div class="col-12 col-sm-6">
                            <label class="form-label fw-semibold">Payment Method *</label>
                            <select name="payment_method" class="form-select" required>
                                <option value="Bank Transfer">Bank Transfer</option>
                                <option value="Cash">Cash</option>
                                <option value="Other Approved Offline Payment">Other Approved Offline Payment</option>
                            </select>
                        </div>
                        <div class="col-12 col-sm-6">
                            <label class="form-label fw-semibold">Transaction Reference *</label>
                            <input type="text" name="transaction_reference" class="form-control" placeholder="Bank slip / transfer ref" required>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Bank / Payment Details</label>
                        <input type="text" name="bank_or_payment_details" class="form-control" placeholder="e.g. GCB Bank, Main Branch">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Upload Receipt (PDF, JPG, JPEG, PNG &bull; Max 5MB) *</label>
                        <input type="file" name="receipt_file" class="form-control" accept=".pdf,.jpg,.jpeg,.png" required>
                    </div>
                    <div class="mb-4">
                        <label class="form-label fw-semibold">Additional Remarks</label>
                        <textarea name="remarks" class="form-control" rows="2"></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary-green w-100 py-2 fw-bold">
                        <i class="fa-solid fa-paper-plane me-1"></i> Submit Payment Proof for Verification
                    </button>
                </form>
            <?php endif; ?>
        </div>
    </div>

    <div class="col-lg-6">
        <div class="card-modern p-3 p-md-4 h-100">
            <h6 class="fw-bold mb-3" style="color: var(--eis-primary);">Submitted Offline Payment Proofs</h6>
            <?php if (empty($submissions)): ?>
                <p class="text-muted small mb-0">No offline payment proofs submitted yet for <?= View::e($st['first_name']) ?>.</p>
            <?php else: ?>
                <div class="d-flex flex-column gap-3">
                    <?php foreach ($submissions as $sub): ?>
                        <div class="p-3 rounded-3 border bg-light">
                            <div class="d-flex flex-wrap justify-content-between align-items-start gap-2 mb-1">
                                <div class="min-w-0">
                                    <div class="fw-bold text-dark"><?= View::e($sub['fee_name']) ?></div>
                                    <small class="font-monospace text-muted text-break d-block"><?= View::e($sub['submission_ref']) ?> &bull; Ref: <?= View::e($sub['transaction_reference']) ?></small>
                                </div>
                                <div class="flex-shrink-0">
                                    <?php View::component('finance_status_badge', ['status' => $sub['status']]); ?>
                                </div>
                            </div>
                            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mt-2 pt-2 border-top">
                                <strong class="text-dark"><?= Money::format($sub['amount_submitted']) ?></strong>
                                <div class="d-flex flex-wrap gap-2">
                                    <a href="<?= View::url('/parent/fees/submission-receipt/' . (int)$sub['id']) ?>" target="_blank" class="btn btn-sm btn-light border">Uploaded File</a>
                                    <?php if ($sub['status'] === 'Approved' && !empty($sub['approved_transaction_id'])): ?>
                                        <a href="<?= View::url('/parent/fees/receipt/' . (int)$sub['approved_transaction_id']) ?>" class="btn btn-sm btn-primary-green">Official Receipt</a>
                                    <?php endif; ?>
                                </div>
                            </div>
                            <?php if ($sub['status'] === 'Rejected' && !empty($sub['rejection_reason'])): ?>
                                <div class="alert alert-danger py-2 px-3 small mt-2 mb-0"><strong>Rejection Reason:</strong> <?= View::e($sub['rejection_reason']) ?></div>
                            <?php elseif ($sub['status'] === 'More Information Requested' && !empty($sub['admin_notes'])): ?>
                                <div class="alert alert-info py-2 px-3 small mt-2 mb-0"><strong>School Request:</strong> <?= View::e($sub['admin_notes']) ?></div>
                            <?php endif; ?>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>
