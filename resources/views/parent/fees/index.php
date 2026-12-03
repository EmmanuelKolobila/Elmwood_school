<?php
use App\Helpers\View;
?>
<div class="row align-items-center mb-4">
    <div class="col-md-7">
        <h2 class="h4 fw-bold mb-1" style="color: var(--eis-primary);">
            <i class="fa-solid fa-file-invoice-dollar me-2"></i>Fee Statement & Invoices
        </h2>
        <p class="text-muted small mb-0">
            Student: <strong><?= View::e($activeChild['first_name'] . ' ' . $activeChild['last_name']) ?></strong> &bull; 
            Class: <strong><?= View::e($activeChild['class_name']) ?> (<?= View::e($activeChild['class_nickname'] ?: 'Class') ?>)</strong> &bull; 
            ID: <span class="badge bg-light text-dark border"><?= View::e($activeChild['student_id']) ?></span>
        </p>
    </div>
    <div class="col-md-5 text-md-end mt-3 mt-md-0">
        <a href="<?= View::url('/parent/dashboard?child_id=' . $activeChild['id']) ?>" class="btn btn-light border">
            <i class="fa-solid fa-arrow-left me-1"></i> Dashboard
        </a>
    </div>
</div>

<!-- Account Balance Cards -->
<div class="row g-3 mb-4">
    <div class="col-6 col-lg-4">
        <div class="card border-0 shadow-sm rounded-4 p-3 bg-white text-center h-100">
            <span class="text-muted small fw-semibold d-block">Total Invoiced</span>
            <h4 class="fw-bold mb-0 text-dark">GHA <?= number_format($summary['total_billed']) ?></h4>
        </div>
    </div>
    <div class="col-6 col-lg-4">
        <div class="card border-0 shadow-sm rounded-4 p-3 bg-white text-center h-100">
            <span class="text-muted small fw-semibold d-block">Total Paid</span>
            <h4 class="fw-bold mb-0 text-success">GHA <?= number_format($summary['total_paid']) ?></h4>
        </div>
    </div>
    <div class="col-12 col-lg-4">
        <div class="card border-0 shadow-sm rounded-4 p-3 text-center h-100 <?= $summary['total_balance'] > 0 ? 'bg-danger-subtle border border-danger-subtle' : 'bg-white' ?>">
            <span class="text-muted small fw-semibold d-block">Outstanding Balance</span>
            <h4 class="fw-bold mb-0 <?= $summary['total_balance'] > 0 ? 'text-danger' : 'text-success' ?>">
                GHA <?= number_format($summary['total_balance']) ?>
            </h4>
        </div>
    </div>
</div>

<!-- Official Bank Account & Payment Instructions Box -->
<div class="card border-0 shadow-sm rounded-4 bg-white p-4 mb-4" style="border-left: 4px solid var(--eis-primary) !important;">
    <div class="d-flex align-items-center gap-2 mb-2">
        <div style="width: 32px; height: 32px; border-radius: 8px; background: var(--eis-primary-subtle); color: var(--eis-primary); display: flex; align-items: center; justify-content: center;">
            <i class="fa-solid fa-building-columns"></i>
        </div>
        <h5 class="fw-bold mb-0" style="color: var(--eis-primary);">Official School Bank Payment Details</h5>
    </div>
    <p class="text-muted small mb-3">
        School fees are payable via bank deposit, electronic wire transfer, or direct payment at the campus bursar's desk. Once paid, the school bursar verifies and updates your balance within 24 hours.
    </p>
    <div class="row g-3 p-3 rounded-3 bg-light border">
        <div class="col-sm-6 col-md-3">
            <small class="text-muted d-block fw-semibold" style="font-size: 0.72rem;">BANK NAME</small>
            <span class="fw-bold text-dark">Standard Chartered Bank</span>
        </div>
        <div class="col-sm-6 col-md-3">
            <small class="text-muted d-block fw-semibold" style="font-size: 0.72rem;">ACCOUNT NAME</small>
            <span class="fw-bold text-dark">Elmwood International School</span>
        </div>
        <div class="col-sm-6 col-md-3">
            <small class="text-muted d-block fw-semibold" style="font-size: 0.72rem;">ACCOUNT NUMBER</small>
            <span class="fw-bold text-success font-monospace fs-6">0100 2345 6789 00</span>
        </div>
        <div class="col-sm-6 col-md-3">
            <small class="text-muted d-block fw-semibold" style="font-size: 0.72rem;">PAYMENT REFERENCE</small>
            <span class="fw-bold text-primary font-monospace"><?= View::e($activeChild['student_id']) ?> - <?= View::e($activeChild['first_name']) ?></span>
        </div>
    </div>
</div>

<!-- Section 1: Term Fee Notices -->
<div class="card border-0 shadow-sm rounded-4 bg-white overflow-hidden mb-4">
    <div class="card-header bg-white border-0 py-3 px-4 d-flex justify-content-between align-items-center">
        <div>
            <h5 class="fw-bold mb-0" style="color: var(--eis-primary);">
                <i class="fa-solid fa-file-invoice me-2"></i>Term Billing Notices & Dues
            </h5>
            <small class="text-muted">Issued by Elmwood Finance Department</small>
        </div>
    </div>
    <div class="card-body p-0">
        <?php if (empty($feeRecords)): ?>
            <div class="text-center py-5">
                <i class="fa-solid fa-receipt text-muted fa-3x mb-3"></i>
                <p class="text-muted mb-0">No fee notices issued for <?= View::e($activeChild['first_name']) ?> at this time.</p>
            </div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light" style="font-size: 0.8rem; text-transform: uppercase;">
                        <tr>
                            <th class="ps-4">Notice Title & Ref</th>
                            <th>Term</th>
                            <th>Total Due</th>
                            <th>Paid to Date</th>
                            <th>Outstanding</th>
                            <th>Due Date</th>
                            <th class="pe-4 text-end">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($feeRecords as $fr): ?>
                            <tr>
                                <td class="ps-4">
                                    <div class="fw-bold text-dark"><?= View::e($fr['notice_title']) ?></div>
                                    <small class="text-muted"><?= View::e($fr['notice_number']) ?></small>
                                </td>
                                <td>
                                    <span class="badge bg-light text-dark border">
                                        <?= View::e($fr['term_name']) ?>
                                    </span>
                                </td>
                                <td>
                                    <strong>GHA <?= number_format((float)$fr['total_due']) ?></strong>
                                </td>
                                <td>
                                    <span class="text-success fw-semibold">GHA <?= number_format((float)$fr['paid_amount']) ?></span>
                                </td>
                                <td>
                                    <span class="fw-bold <?= (float)$fr['balance'] > 0 ? 'text-danger' : 'text-success' ?>">
                                        GHA <?= number_format((float)$fr['balance']) ?>
                                    </span>
                                </td>
                                <td>
                                    <small class="text-muted"><?= date('d M Y', strtotime($fr['due_date'])) ?></small>
                                </td>
                                <td class="pe-4 text-end">
                                    <span class="badge <?= $fr['status'] === 'Paid' ? 'bg-success-subtle text-success border border-success-subtle' : ($fr['status'] === 'Partially Paid' ? 'bg-warning-subtle text-warning-emphasis border border-warning-subtle' : 'bg-danger-subtle text-danger border border-danger-subtle') ?>">
                                        <?= View::e($fr['status']) ?>
                                    </span>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</div>

<!-- Section 2: Payments & Official Receipts -->
<div class="card border-0 shadow-sm rounded-4 bg-white overflow-hidden mb-4">
    <div class="card-header bg-white border-0 py-3 px-4 d-flex justify-content-between align-items-center">
        <div>
            <h5 class="fw-bold mb-0" style="color: var(--eis-primary);">
                <i class="fa-solid fa-receipt me-2"></i>Payment History & Receipts
            </h5>
            <small class="text-muted">Verified payment records</small>
        </div>
        <span class="badge bg-light text-muted border"><?= count($payments) ?> receipts</span>
    </div>
    <div class="card-body p-0">
        <?php if (empty($payments)): ?>
            <div class="text-center py-5">
                <i class="fa-solid fa-clock text-muted fa-3x mb-3"></i>
                <p class="text-muted mb-0">No payment receipts logged yet for this academic year.</p>
            </div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light" style="font-size: 0.8rem; text-transform: uppercase;">
                        <tr>
                            <th class="ps-4">Receipt Number</th>
                            <th>Fee Item</th>
                            <th>Payment Date</th>
                            <th>Method</th>
                            <th>Amount Paid</th>
                            <th class="pe-4 text-end">Official Receipt</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($payments as $p): ?>
                            <tr>
                                <td class="ps-4">
                                    <span class="fw-bold text-dark"><?= View::e($p['receipt_number']) ?></span>
                                </td>
                                <td>
                                    <div class="fw-semibold text-dark"><?= View::e($p['notice_title']) ?></div>
                                    <small class="text-muted">Ref: <?= View::e($p['reference_number']) ?></small>
                                </td>
                                <td>
                                    <small class="text-muted"><?= date('d M Y', strtotime($p['payment_date'])) ?></small>
                                </td>
                                <td>
                                    <span class="badge bg-light text-dark border">
                                        <?= View::e($p['payment_method_note']) ?>
                                    </span>
                                </td>
                                <td>
                                    <strong class="text-success">GHA <?= number_format((float)$p['amount_paid']) ?></strong>
                                </td>
                                <td class="pe-4 text-end">
                                    <a href="<?= View::url('/parent/fees/receipt/' . $p['id']) ?>" target="_blank" class="btn btn-sm btn-primary-eis py-1 px-3" style="font-size: 0.78rem;">
                                        <i class="fa-solid fa-print me-1"></i> View Receipt
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</div>
