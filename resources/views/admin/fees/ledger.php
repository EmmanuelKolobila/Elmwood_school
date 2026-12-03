<?php
use App\Helpers\View;
?>
<div class="row align-items-center mb-4 d-print-none">
    <div class="col-md-7">
        <h2 class="h4 fw-bold mb-1" style="color: var(--eis-primary);">
            <i class="fa-solid fa-book-open me-2"></i>Student Fee Statement & Ledger
        </h2>
        <p class="text-muted small mb-0">
            Student: <strong><?= View::e($student['first_name'] . ' ' . $student['last_name']) ?></strong> (<?= View::e($student['student_id']) ?>) &bull; 
            Class: <strong><?= View::e($student['class_name']) ?> (<?= View::e($student['class_nickname'] ?: 'Class') ?>)</strong>
        </p>
    </div>
    <div class="col-md-5 text-md-end mt-3 mt-md-0 d-flex gap-2 justify-content-md-end">
        <button onclick="window.print()" class="btn btn-primary-eis shadow-sm">
            <i class="fa-solid fa-print me-1"></i> Print Statement
        </button>
        <a href="<?= View::url('/admin/fees/record-payment?student_id=' . $student['id']) ?>" class="btn btn-outline-success">
            <i class="fa-solid fa-hand-holding-dollar me-1"></i> Record Payment
        </a>
        <a href="<?= View::url('/admin/fees') ?>" class="btn btn-light border">
            <i class="fa-solid fa-arrow-left me-1"></i> Fee Dashboard
        </a>
    </div>
</div>

<!-- Ledger Document Container -->
<div class="card border-0 shadow rounded-4 bg-white p-4 p-md-5 mb-5">
    <!-- School Header for Print -->
    <div class="text-center pb-3 mb-4 border-bottom" style="border-bottom: 2px double var(--eis-primary) !important;">
        <h3 class="fw-bold mb-0" style="color: var(--eis-primary); font-family: serif; letter-spacing: 0.05em;">ELMWOOD INTERNATIONAL SCHOOL</h3>
        <div class="text-muted fst-italic small mb-1">Official Student Statement of Account</div>
        <small class="text-muted">Plot 12, Education Ridge, Kampala &bull; Accounts & Bursar's Office</small>
    </div>

    <!-- Student Metadata -->
    <div class="table-responsive mb-4">
        <table class="table table-bordered mb-0" style="background: #fafaea; font-size: 0.88rem;">
            <tr>
                <td class="fw-bold" style="color: var(--eis-primary); width: 20%;">Student Name:</td>
                <td class="fw-semibold text-dark" style="width: 30%;"><?= View::e($student['first_name'] . ' ' . $student['last_name']) ?></td>
                <td class="fw-bold" style="color: var(--eis-primary); width: 20%;">Student ID:</td>
                <td class="fw-semibold text-dark" style="width: 30%;"><?= View::e($student['student_id']) ?></td>
            </tr>
            <tr>
                <td class="fw-bold" style="color: var(--eis-primary);">Class:</td>
                <td class="text-dark"><?= View::e($student['class_name']) ?> (<?= View::e($student['class_nickname'] ?: 'Class') ?>)</td>
                <td class="fw-bold" style="color: var(--eis-primary);">Department:</td>
                <td class="text-dark"><?= View::e($student['department_name']) ?></td>
            </tr>
        </table>
    </div>

    <!-- Summary Balance Strip -->
    <div class="row g-2 text-center p-3 rounded-3 mb-4" style="background: #ffffff; border: 1.5px solid var(--eis-primary);">
        <div class="col-4">
            <span class="text-muted d-block small fw-bold">TOTAL BILLED</span>
            <h4 class="fw-bold mb-0 text-dark">GHA <?= number_format($summary['total_billed']) ?></h4>
        </div>
        <div class="col-4">
            <span class="text-success d-block small fw-bold">TOTAL PAID</span>
            <h4 class="fw-bold mb-0 text-success">GHA <?= number_format($summary['total_paid']) ?></h4>
        </div>
        <div class="col-4">
            <span class="text-danger d-block small fw-bold">OUTSTANDING BALANCE</span>
            <h4 class="fw-bold mb-0 text-danger">GHA <?= number_format($summary['total_balance']) ?></h4>
        </div>
    </div>

    <!-- Section 1: Invoiced Dues / Notices -->
    <h5 class="fw-bold mb-3" style="color: var(--eis-primary);">
        <i class="fa-solid fa-file-invoice me-2"></i>Term Invoices & Fee Notices
    </h5>
    <div class="table-responsive mb-4">
        <table class="table table-hover align-middle mb-0" style="font-size: 0.88rem;">
            <thead class="table-light">
                <tr style="font-size: 0.78rem; text-transform: uppercase;">
                    <th class="ps-3">Notice Ref & Title</th>
                    <th>Term</th>
                    <th>Due Date</th>
                    <th>Total Due</th>
                    <th>Paid Amount</th>
                    <th>Balance</th>
                    <th class="pe-3 text-end">Status</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($feeRecords)): ?>
                    <tr>
                        <td colspan="7" class="text-center py-3 text-muted">No fee notices billed to this student.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($feeRecords as $fr): ?>
                        <tr>
                            <td class="ps-3">
                                <div class="fw-bold text-dark"><?= View::e($fr['notice_title']) ?></div>
                                <small class="text-muted"><?= View::e($fr['notice_number']) ?></small>
                            </td>
                            <td><?= View::e($fr['term_name']) ?></td>
                            <td><?= date('d M Y', strtotime($fr['due_date'])) ?></td>
                            <td><strong>GHA <?= number_format((float)$fr['total_due']) ?></strong></td>
                            <td class="text-success fw-semibold">GHA <?= number_format((float)$fr['paid_amount']) ?></td>
                            <td class="text-danger fw-semibold">GHA <?= number_format((float)$fr['balance']) ?></td>
                            <td class="pe-3 text-end">
                                <span class="badge <?= $fr['status'] === 'Paid' ? 'bg-success-subtle text-success border border-success-subtle' : ($fr['status'] === 'Partially Paid' ? 'bg-warning-subtle text-warning-emphasis border border-warning-subtle' : 'bg-danger-subtle text-danger border border-danger-subtle') ?>">
                                    <?= View::e($fr['status']) ?>
                                </span>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <!-- Section 2: Payments Made -->
    <h5 class="fw-bold mb-3" style="color: var(--eis-primary);">
        <i class="fa-solid fa-receipt me-2"></i>Payments & Receipts Log
    </h5>
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0" style="font-size: 0.88rem;">
            <thead class="table-light">
                <tr style="font-size: 0.78rem; text-transform: uppercase;">
                    <th class="ps-3">Receipt No</th>
                    <th>Date</th>
                    <th>Payment Mode</th>
                    <th>Reference</th>
                    <th>Amount Paid</th>
                    <th class="pe-3 text-end">Receipt</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($payments)): ?>
                    <tr>
                        <td colspan="6" class="text-center py-3 text-muted">No payment records logged yet.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($payments as $p): ?>
                        <tr>
                            <td class="ps-3 fw-bold text-dark"><?= View::e($p['receipt_number']) ?></td>
                            <td><?= date('d M Y', strtotime($p['payment_date'])) ?></td>
                            <td><?= View::e($p['payment_method_note']) ?></td>
                            <td><small class="text-muted"><?= View::e($p['reference_number']) ?></small></td>
                            <td><strong class="text-success">GHA <?= number_format((float)$p['amount_paid']) ?></strong></td>
                            <td class="pe-3 text-end">
                                <a href="<?= View::url('/admin/fees/receipt/' . $p['id']) ?>" target="_blank" class="btn btn-sm btn-light border py-1 px-2" style="font-size: 0.78rem;">
                                    <i class="fa-solid fa-print me-1"></i> Print Receipt
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
