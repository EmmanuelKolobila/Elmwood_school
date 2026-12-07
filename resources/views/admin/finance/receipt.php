<?php
use App\Helpers\Money;
use App\Helpers\View;
?>
<div class="d-flex justify-content-between align-items-center mb-4 d-print-none">
    <div>
        <h3 class="fw-bold mb-1" style="color: var(--eis-primary);"><i class="fa-solid fa-receipt me-2"></i>Official Payment Receipt</h3>
        <small class="text-muted">Receipt No: <strong><?= View::e($tx['receipt_number'] ?: $tx['transaction_ref']) ?></strong></small>
    </div>
    <div class="d-flex gap-2">
        <button onclick="window.print()" class="btn btn-primary-green btn-sm"><i class="fa-solid fa-print me-1"></i> Print / Save PDF</button>
        <a href="<?= View::url('/admin/finance/transactions') ?>" class="btn btn-light border btn-sm">Back to Transactions</a>
    </div>
</div>

<div class="card-modern p-4 p-md-5 mx-auto" style="max-width: 820px; border: 2px solid var(--eis-primary);">
    <div class="text-center pb-3 mb-4 border-bottom" style="border-bottom: 2px double var(--eis-primary) !important;">
        <h3 class="fw-bold mb-1" style="color: var(--eis-primary); letter-spacing: 0.04em;">ELMWOOD INTERNATIONAL SCHOOL</h3>
        <div class="text-muted small">Finance &amp; Accounts Office &bull; Official Fee Payment Receipt</div>
    </div>

    <div class="d-flex justify-content-between align-items-center p-3 mb-4 rounded-3 text-white" style="background: var(--eis-primary);">
        <div>
            <small class="d-block opacity-75 text-uppercase">Official Receipt Number</small>
            <h4 class="fw-bold mb-0 text-white"><?= View::e($tx['receipt_number'] ?: $tx['transaction_ref']) ?></h4>
        </div>
        <div class="text-end">
            <small class="d-block opacity-75 text-uppercase">Payment Date</small>
            <div class="fw-bold"><?= View::formatDate($tx['payment_date']) ?></div>
        </div>
    </div>

    <table class="table table-bordered mb-4" style="background: #fafaea; font-size: 0.9rem;">
        <tr>
            <th style="width: 22%; color: var(--eis-primary);">Student Name</th>
            <td style="width: 28%;"><?= View::e($tx['first_name'] . ' ' . $tx['last_name']) ?></td>
            <th style="width: 22%; color: var(--eis-primary);">Student ID</th>
            <td style="width: 28%;" class="font-monospace"><?= View::e($tx['student_code']) ?></td>
        </tr>
        <tr>
            <th style="color: var(--eis-primary);">Class</th>
            <td><?= View::e($tx['class_name']) ?> (<?= View::e($tx['class_nickname']) ?>)</td>
            <th style="color: var(--eis-primary);">Academic Period</th>
            <td><?= View::e($tx['year_name'] . ' &bull; ' . $tx['term_name']) ?></td>
        </tr>
        <tr>
            <th style="color: var(--eis-primary);">Transaction Ref</th>
            <td class="font-monospace small"><?= View::e($tx['transaction_ref']) ?></td>
            <th style="color: var(--eis-primary);">Verification</th>
            <td><?= View::e($tx['verification_status']) ?> (<?= View::e($tx['payment_status']) ?>)</td>
        </tr>
    </table>

    <table class="table table-bordered align-middle mb-4">
        <thead class="table-light">
            <tr>
                <th>Fee Description</th>
                <th>Payment Method &amp; Channel</th>
                <th class="text-end">Amount Paid</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>
                    <div class="fw-bold"><?= View::e($tx['fee_name'] ?? 'School Fee') ?></div>
                    <small class="text-muted"><?= View::e($tx['fee_code'] ?? '') ?> &bull; <?= View::e($tx['fee_category'] ?? '') ?></small>
                </td>
                <td>
                    <div><?= View::e($tx['payment_method']) ?></div>
                    <small class="text-muted"><?= View::e($tx['payment_channel'] ?? '') ?></small>
                </td>
                <td class="text-end fw-bold fs-5 text-success"><?= Money::format($tx['amount']) ?></td>
            </tr>
        </tbody>
    </table>

    <?php if (isset($tx['assigned_amount'])): ?>
    <div class="row g-2 text-center p-3 rounded-3 mb-4" style="border: 1.5px solid var(--eis-primary);">
        <div class="col-4">
            <small class="text-muted fw-bold d-block">FEE ASSIGNED</small>
            <h5 class="fw-bold mb-0"><?= Money::format($tx['assigned_amount']) ?></h5>
        </div>
        <div class="col-4">
            <small class="text-success fw-bold d-block">PAID ON THIS FEE</small>
            <h5 class="fw-bold mb-0 text-success"><?= Money::format($tx['obligation_paid_amount']) ?></h5>
        </div>
        <div class="col-4">
            <small class="text-danger fw-bold d-block">FEE BALANCE</small>
            <h5 class="fw-bold mb-0 text-danger"><?= Money::format($tx['obligation_balance']) ?></h5>
        </div>
    </div>
    <?php endif; ?>

    <div class="row pt-4 mt-3 text-center small text-muted">
        <div class="col-6">
            <div style="border-top: 1px dashed #9ca3af; padding-top: 6px; width: 75%; margin: 0 auto;">
                <strong><?= View::e(trim(($tx['verifier_first'] ?? 'System') . ' ' . ($tx['verifier_last'] ?? 'Verified'))) ?></strong><br>
                Verified By
            </div>
        </div>
        <div class="col-6">
            <div style="border-top: 1px dashed #9ca3af; padding-top: 6px; width: 75%; margin: 0 auto;">
                <strong>Elmwood Finance Office</strong><br>
                Official Accounts Stamp
            </div>
        </div>
    </div>
</div>
