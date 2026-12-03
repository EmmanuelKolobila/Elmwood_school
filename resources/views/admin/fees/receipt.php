<?php
use App\Helpers\View;
?>
<div class="row align-items-center mb-4 d-print-none">
    <div class="col-md-7">
        <h2 class="h4 fw-bold mb-1" style="color: var(--eis-primary);">
            <i class="fa-solid fa-receipt me-2"></i>Official Payment Receipt
        </h2>
        <p class="text-muted small mb-0">Receipt No: <strong><?= View::e($payment['receipt_number']) ?></strong></p>
    </div>
    <div class="col-md-5 text-md-end mt-3 mt-md-0 d-flex gap-2 justify-content-md-end">
        <button onclick="window.print()" class="btn btn-primary-eis shadow-sm">
            <i class="fa-solid fa-print me-1"></i> Print / Save PDF
        </button>
        <a href="<?= View::url('/admin/fees') ?>" class="btn btn-light border">
            <i class="fa-solid fa-arrow-left me-1"></i> Fee Dashboard
        </a>
    </div>
</div>

<!-- Receipt Document Surface -->
<div class="card border-0 shadow rounded-4 bg-white p-4 p-md-5 mx-auto" style="max-width: 840px; border: 2px solid var(--eis-primary) !important;">
    <!-- School Header -->
    <div class="text-center pb-3 mb-4 border-bottom" style="border-bottom: 2px double var(--eis-primary) !important;">
        <div class="d-flex align-items-center justify-content-center gap-3 mb-2">
            <div style="width: 44px; height: 44px; border-radius: 12px; background: var(--eis-primary); color: white; display: flex; align-items: center; justify-content: center; font-size: 1.3rem;">
                <i class="fa-solid fa-school"></i>
            </div>
            <div>
                <h3 class="fw-bold mb-0" style="color: var(--eis-primary); font-family: serif; letter-spacing: 0.05em;">ELMWOOD INTERNATIONAL SCHOOL</h3>
            </div>
        </div>
        <div class="text-muted fst-italic small mb-1">"Excellence in Education, Integrity in Character"</div>
        <small class="text-muted">Plot 12, Education Ridge, Kampala &bull; Accounts Office &bull; accounts@elmwoodschool.ac &bull; +256 700 123 456</small>
    </div>

    <!-- Receipt Title & Number Banner -->
    <div class="d-flex justify-content-between align-items-center p-3 mb-4 rounded-3 text-white" style="background: var(--eis-primary);">
        <div>
            <span class="d-block small text-uppercase" style="letter-spacing: 0.08em; opacity: 0.9;">OFFICIAL PAYMENT RECEIPT</span>
            <h4 class="fw-bold mb-0 text-white"><?= View::e($payment['receipt_number']) ?></h4>
        </div>
        <div class="text-end">
            <span class="d-block small opacity-90">PAYMENT DATE</span>
            <span class="fw-bold"><?= date('d F Y', strtotime($payment['payment_date'])) ?></span>
        </div>
    </div>

    <!-- Student Metadata Grid -->
    <div class="table-responsive mb-4">
        <table class="table table-bordered mb-0" style="background: #fafaea; font-size: 0.88rem;">
            <tr>
                <td class="fw-bold" style="color: var(--eis-primary); width: 20%;">Student Name:</td>
                <td class="fw-semibold text-dark" style="width: 30%;"><?= View::e($payment['first_name'] . ' ' . $payment['last_name']) ?></td>
                <td class="fw-bold" style="color: var(--eis-primary); width: 20%;">Student Code:</td>
                <td class="fw-semibold text-dark" style="width: 30%;"><?= View::e($payment['student_code']) ?></td>
            </tr>
            <tr>
                <td class="fw-bold" style="color: var(--eis-primary);">Class & Section:</td>
                <td class="text-dark"><?= View::e($payment['class_name']) ?> (<?= View::e($payment['class_nickname'] ?: 'Class') ?>)</td>
                <td class="fw-bold" style="color: var(--eis-primary);">Department:</td>
                <td class="text-dark"><?= View::e($payment['department_name']) ?></td>
            </tr>
        </table>
    </div>

    <!-- Payment Particulars Table -->
    <div class="table-responsive mb-4">
        <table class="table table-bordered align-middle mb-0" style="font-size: 0.9rem;">
            <thead class="table-light">
                <tr style="font-size: 0.8rem; text-transform: uppercase;">
                    <th style="width: 50%;">Description / Term Notice</th>
                    <th style="width: 25%;">Payment Mode & Ref</th>
                    <th class="text-end pe-3" style="width: 25%;">Amount Paid</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>
                        <div class="fw-bold text-dark"><?= View::e($payment['notice_title']) ?></div>
                        <small class="text-muted">Invoice Ref: <?= View::e($payment['notice_number']) ?></small>
                        <?php if (!empty($payment['notes'])): ?>
                            <div class="text-muted small mt-1"><em>Note: <?= View::e($payment['notes']) ?></em></div>
                        <?php endif; ?>
                    </td>
                    <td>
                        <div class="fw-semibold text-dark"><?= View::e($payment['payment_method_note']) ?></div>
                        <small class="text-muted">Ref: <?= View::e($payment['reference_number']) ?></small>
                    </td>
                    <td class="text-end pe-3">
                        <h5 class="fw-bold text-success mb-0">GHA <?= number_format((float)$payment['amount_paid']) ?></h5>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>

    <!-- Account Balance Summary -->
    <div class="row g-2 text-center p-3 rounded-3 mb-4" style="background: #ffffff; border: 1.5px solid var(--eis-primary);">
        <div class="col-4">
            <span class="text-muted d-block small fw-bold">TOTAL BILLED</span>
            <h5 class="fw-bold mb-0 text-dark">GHA <?= number_format((float)$payment['total_due']) ?></h5>
        </div>
        <div class="col-4">
            <span class="text-success d-block small fw-bold">TOTAL PAID TO DATE</span>
            <h5 class="fw-bold mb-0 text-success">GHA <?= number_format((float)$payment['total_student_paid']) ?></h5>
        </div>
        <div class="col-4">
            <span class="text-danger d-block small fw-bold">REMAINING BALANCE</span>
            <h5 class="fw-bold mb-0 text-danger">GHA <?= number_format((float)$payment['remaining_balance']) ?></h5>
        </div>
    </div>

    <!-- Signatures Block -->
    <div class="row pt-4 mt-3">
        <div class="col-6 text-center">
            <div style="border-top: 1px dashed #9ca3af; padding-top: 8px; width: 75%; margin: 0 auto; font-size: 0.85rem; color: #4b5563;">
                <strong><?= View::e($payment['recorded_by_first'] . ' ' . $payment['recorded_by_last']) ?></strong><br>
                <span>Accounts Cashier</span>
            </div>
        </div>
        <div class="col-6 text-center">
            <div style="border-top: 1px dashed #9ca3af; padding-top: 8px; width: 75%; margin: 0 auto; font-size: 0.85rem; color: #4b5563;">
                <strong>School Bursar / Finance</strong><br>
                <span>Official Accounts Stamp</span>
            </div>
        </div>
    </div>
</div>
