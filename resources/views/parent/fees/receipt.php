<?php
use App\Helpers\Money;
use App\Helpers\View;
?>
<div class="d-flex flex-column flex-sm-row justify-content-between align-items-start align-items-sm-center mb-3 mb-md-4 gap-2 d-print-none">
    <div>
        <h3 class="h5 h4-md fw-bold mb-1" style="color: var(--eis-primary);"><i class="fa-solid fa-receipt me-2"></i>Official Payment Receipt</h3>
        <small class="text-muted text-break">Receipt No: <strong><?= View::e($tx['receipt_number'] ?: $tx['transaction_ref']) ?></strong></small>
    </div>
    <div class="d-flex flex-column flex-sm-row gap-2 w-100 w-sm-auto">
        <button onclick="window.print()" class="btn btn-primary-green btn-sm flex-fill"><i class="fa-solid fa-print me-1"></i> Print / PDF</button>
        <a href="<?= View::url('/parent/fees/history?child_id=' . (int)$tx['student_id']) ?>" class="btn btn-light border btn-sm flex-fill">Payment History</a>
    </div>
</div>

<div class="card-modern p-3 p-md-5 mx-auto" style="max-width: 820px; border: 2px solid var(--eis-primary);">
    <div class="text-center pb-3 mb-3 mb-md-4 border-bottom" style="border-bottom: 2px double var(--eis-primary) !important;">
        <h3 class="h5 h3-md fw-bold mb-1" style="color: var(--eis-primary); letter-spacing: 0.04em;">ELMWOOD INTERNATIONAL SCHOOL</h3>
        <div class="text-muted small">Finance &amp; Accounts Office &bull; Official Fee Payment Receipt</div>
    </div>

    <div class="d-flex flex-column flex-sm-row justify-content-between align-items-start align-items-sm-center p-3 mb-3 mb-md-4 rounded-3 text-white gap-2" style="background: var(--eis-primary);">
        <div class="min-w-0">
            <small class="d-block opacity-75 text-uppercase">Official Receipt</small>
            <h4 class="h5 h4-md fw-bold mb-0 text-white text-break"><?= View::e($tx['receipt_number'] ?: $tx['transaction_ref']) ?></h4>
        </div>
        <div class="text-start text-sm-end flex-shrink-0">
            <small class="d-block opacity-75 text-uppercase">Payment Date</small>
            <div class="fw-bold"><?= View::formatDate($tx['payment_date']) ?></div>
        </div>
    </div>

    <!-- Mobile Metadata Grid (hidden on desktop/print) -->
    <div class="d-md-none d-print-none p-3 rounded-3 border mb-3 small" style="background: #fafaea;">
        <div class="row g-2">
            <div class="col-6"><span class="text-muted d-block" style="font-size: 0.7rem;">STUDENT NAME</span><strong><?= View::e($tx['first_name'] . ' ' . $tx['last_name']) ?></strong></div>
            <div class="col-6"><span class="text-muted d-block" style="font-size: 0.7rem;">STUDENT ID</span><strong class="font-monospace"><?= View::e($tx['student_code']) ?></strong></div>
            <div class="col-6"><span class="text-muted d-block" style="font-size: 0.7rem;">CLASS</span><strong><?= View::e($tx['class_name']) ?> (<?= View::e($tx['class_nickname']) ?>)</strong></div>
            <div class="col-6"><span class="text-muted d-block" style="font-size: 0.7rem;">PERIOD</span><strong><?= View::e($tx['year_name'] . ' • ' . $tx['term_name']) ?></strong></div>
            <div class="col-8"><span class="text-muted d-block" style="font-size: 0.7rem;">TRANSACTION REF</span><strong class="font-monospace text-break"><?= View::e($tx['transaction_ref']) ?></strong></div>
            <div class="col-4"><span class="text-muted d-block" style="font-size: 0.7rem;">STATUS</span><span class="badge bg-success"><?= View::e($tx['verification_status']) ?></span></div>
        </div>
    </div>

    <!-- Desktop & Print Metadata Table -->
    <table class="table table-bordered mb-4 d-none d-md-table d-print-table" style="background: #fafaea; font-size: 0.9rem;">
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
            <th style="color: var(--eis-primary);">Verification Status</th>
            <td><span class="badge bg-success"><?= View::e($tx['verification_status']) ?></span></td>
        </tr>
    </table>

    <!-- Mobile Fee Breakdown Card -->
    <div class="d-md-none d-print-none p-3 rounded-3 border mb-3 bg-white">
        <div class="d-flex justify-content-between align-items-start gap-2 mb-2 pb-2 border-bottom">
            <div>
                <div class="fw-bold text-dark"><?= View::e($tx['fee_name'] ?? 'School Fee') ?></div>
                <small class="text-muted"><?= View::e($tx['fee_code'] ?? '') ?></small>
            </div>
            <div class="fw-bold fs-5 text-success flex-shrink-0"><?= Money::format($tx['amount']) ?></div>
        </div>
        <div class="small text-muted">
            Method: <strong class="text-dark"><?= View::e($tx['payment_method']) ?></strong>
            <?= !empty($tx['payment_channel']) ? ' (' . View::e($tx['payment_channel']) . ')' : '' ?>
        </div>
    </div>

    <!-- Desktop & Print Fee Table -->
    <table class="table table-bordered align-middle mb-4 d-none d-md-table d-print-table">
        <thead class="table-light">
            <tr><th>Fee Paid</th><th>Payment Method</th><th class="text-end">Amount Paid</th></tr>
        </thead>
        <tbody>
            <tr>
                <td>
                    <div class="fw-bold"><?= View::e($tx['fee_name'] ?? 'School Fee') ?></div>
                    <small class="text-muted"><?= View::e($tx['fee_code'] ?? '') ?></small>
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
    <div class="row g-2 text-center p-2 p-sm-3 rounded-3 mb-3 mb-md-4" style="border: 1.5px solid var(--eis-primary);">
        <div class="col-4" style="min-width: 0; word-break: break-word;">
            <small class="text-muted fw-bold d-block" style="font-size: clamp(0.6rem, 2.2vw, 0.75rem);">FEE AMOUNT</small>
            <div class="fw-bold mb-0 text-dark" style="font-size: clamp(0.82rem, 3.2vw, 1.15rem);"><?= Money::format($tx['assigned_amount']) ?></div>
        </div>
        <div class="col-4" style="min-width: 0; word-break: break-word;">
            <small class="text-success fw-bold d-block" style="font-size: clamp(0.6rem, 2.2vw, 0.75rem);">TOTAL PAID</small>
            <div class="fw-bold mb-0 text-success" style="font-size: clamp(0.82rem, 3.2vw, 1.15rem);"><?= Money::format($tx['obligation_paid_amount']) ?></div>
        </div>
        <div class="col-4" style="min-width: 0; word-break: break-word;">
            <small class="text-danger fw-bold d-block" style="font-size: clamp(0.6rem, 2.2vw, 0.75rem);">BALANCE</small>
            <div class="fw-bold mb-0 text-danger" style="font-size: clamp(0.82rem, 3.2vw, 1.15rem);"><?= Money::format($tx['obligation_balance']) ?></div>
        </div>
    </div>
    <?php endif; ?>

    <div class="text-center small text-muted pt-3 border-top">
        Thank you for your payment. Verified by Elmwood International School Finance Department.
    </div>
</div>
