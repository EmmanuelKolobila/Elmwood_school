<?php
use App\Helpers\View;
?>
<div class="row align-items-center mb-4">
    <div class="col-md-7">
        <h2 class="h4 fw-bold mb-1" style="color: var(--eis-primary);">
            <i class="fa-solid fa-receipt me-2"></i>Fee Management & Accounts
        </h2>
        <p class="text-muted small mb-0">
            <?= $currentTerm ? View::e($currentTerm['name'] . ' &bull; ' . $currentTerm['year_name']) : 'Academic Year 2025/2026' ?> &bull; 
            Track term billing notices, manual payment collections, student balances, and official receipts
        </p>
    </div>
    <div class="col-md-5 text-md-end mt-3 mt-md-0 d-flex gap-2 justify-content-md-end">
        <a href="<?= View::url('/admin/fees/record-payment') ?>" class="btn btn-primary-eis shadow-sm">
            <i class="fa-solid fa-hand-holding-dollar me-1"></i> Record Payment
        </a>
        <a href="<?= View::url('/admin/fees/notices') ?>" class="btn btn-outline-secondary">
            <i class="fa-solid fa-file-invoice-dollar me-1"></i> Fee Notices
        </a>
        <a href="<?= View::url('/admin/fees/structures') ?>" class="btn btn-light border">
            <i class="fa-solid fa-tags me-1"></i> Tariff Catalog
        </a>
    </div>
</div>

<!-- Financial Summary KPIs -->
<div class="row g-3 mb-4">
    <div class="col-6 col-lg-3">
        <div class="card border-0 shadow-sm rounded-4 p-3 bg-white">
            <div class="d-flex align-items-center gap-3">
                <div class="rounded-3 p-3 text-white" style="background: var(--eis-primary);">
                    <i class="fa-solid fa-file-invoice-dollar fa-xl"></i>
                </div>
                <div>
                    <span class="text-muted d-block small fw-semibold">Total Invoiced</span>
                    <h4 class="fw-bold mb-0 text-dark">GHA <?= number_format($summary['total_billed']) ?></h4>
                </div>
            </div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="card border-0 shadow-sm rounded-4 p-3 bg-white">
            <div class="d-flex align-items-center gap-3">
                <div class="rounded-3 p-3 text-white" style="background: #166534;">
                    <i class="fa-solid fa-circle-check fa-xl"></i>
                </div>
                <div>
                    <span class="text-muted d-block small fw-semibold">Total Collected</span>
                    <h4 class="fw-bold mb-0 text-success">GHA <?= number_format($summary['total_paid']) ?></h4>
                </div>
            </div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="card border-0 shadow-sm rounded-4 p-3 bg-white">
            <div class="d-flex align-items-center gap-3">
                <div class="rounded-3 p-3 text-white" style="background: #dc2626;">
                    <i class="fa-solid fa-hourglass-half fa-xl"></i>
                </div>
                <div>
                    <span class="text-muted d-block small fw-semibold">Outstanding Balance</span>
                    <h4 class="fw-bold mb-0 text-danger">GHA <?= number_format($summary['total_outstanding']) ?></h4>
                </div>
            </div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="card border-0 shadow-sm rounded-4 p-3 bg-white">
            <div class="d-flex align-items-center gap-3">
                <div class="rounded-3 p-3 text-dark" style="background: var(--eis-accent);">
                    <i class="fa-solid fa-chart-pie fa-xl"></i>
                </div>
                <div>
                    <span class="text-muted d-block small fw-semibold">Collection Rate</span>
                    <h4 class="fw-bold mb-0" style="color: var(--eis-primary);"><?= $summary['collection_rate'] ?>%</h4>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Two-Column Section: Recent Payments & Active Term Notices -->
<div class="row g-4">
    <!-- Left: Recent Payments Table -->
    <div class="col-lg-7">
        <div class="card border-0 shadow-sm rounded-4 bg-white h-100 overflow-hidden">
            <div class="card-header bg-white border-0 py-3 px-4 d-flex justify-content-between align-items-center">
                <h5 class="fw-bold mb-0" style="color: var(--eis-primary);">
                    <i class="fa-solid fa-clock-rotate-left me-2"></i>Recent Fee Payments
                </h5>
                <a href="<?= View::url('/admin/fees/record-payment') ?>" class="btn btn-sm btn-primary-eis py-1 px-3">
                    <i class="fa-solid fa-plus me-1"></i> New Entry
                </a>
            </div>
            <div class="card-body p-0">
                <?php if (empty($recentPayments)): ?>
                    <div class="text-center py-5">
                        <i class="fa-solid fa-receipt text-muted fa-3x mb-3"></i>
                        <p class="text-muted small">No payment entries recorded yet. Click "Record Payment" to log bank deposits or cash receipts.</p>
                    </div>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light" style="font-size: 0.8rem; text-transform: uppercase;">
                                <tr>
                                    <th class="ps-4">Receipt & Student</th>
                                    <th>Class</th>
                                    <th>Amount Paid</th>
                                    <th>Method</th>
                                    <th>Date</th>
                                    <th class="text-end pe-4">Receipt</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($recentPayments as $pay): ?>
                                    <tr>
                                        <td class="ps-4">
                                            <div class="fw-bold text-dark"><?= View::e($pay['receipt_number']) ?></div>
                                            <small class="text-muted"><?= View::e($pay['first_name'] . ' ' . $pay['last_name']) ?> (<?= View::e($pay['student_code']) ?>)</small>
                                        </td>
                                        <td>
                                            <span class="badge bg-light text-dark border">
                                                <?= View::e($pay['class_nickname'] ?: $pay['class_name']) ?>
                                            </span>
                                        </td>
                                        <td>
                                            <strong class="text-success">GHA <?= number_format((float)$pay['amount_paid']) ?></strong>
                                        </td>
                                        <td>
                                            <span class="badge bg-info-subtle text-info border border-info-subtle" style="font-size: 0.72rem;">
                                                <?= View::e($pay['payment_method_note']) ?>
                                            </span>
                                        </td>
                                        <td>
                                            <small class="text-muted"><?= date('d M Y', strtotime($pay['payment_date'])) ?></small>
                                        </td>
                                        <td class="text-end pe-4">
                                            <a href="<?= View::url('/admin/fees/receipt/' . $pay['id']) ?>" target="_blank" class="btn btn-sm btn-light border py-1 px-2" style="font-size: 0.78rem;">
                                                <i class="fa-solid fa-print me-1"></i> Print
                                            </a>
                                            <a href="<?= View::url('/admin/fees/ledger/' . $pay['student_id']) ?>" class="btn btn-sm btn-outline-secondary py-1 px-2" style="font-size: 0.78rem;">
                                                <i class="fa-solid fa-book-open me-1"></i> Ledger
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
    </div>

    <!-- Right: Active Fee Notices / Bills -->
    <div class="col-lg-5">
        <div class="card border-0 shadow-sm rounded-4 bg-white h-100">
            <div class="card-header bg-white border-0 py-3 px-4 d-flex justify-content-between align-items-center">
                <h5 class="fw-bold mb-0" style="color: var(--eis-primary);">
                    <i class="fa-solid fa-bullhorn me-2"></i>Active Term Fee Notices
                </h5>
                <a href="<?= View::url('/admin/fees/notices') ?>" class="btn btn-sm btn-link text-decoration-none" style="color: var(--eis-primary);">
                    Manage <i class="fa-solid fa-arrow-right ms-1"></i>
                </a>
            </div>
            <div class="card-body p-4 pt-1">
                <?php if (empty($notices)): ?>
                    <div class="text-center py-4">
                        <i class="fa-solid fa-file-invoice text-muted fa-2x mb-2"></i>
                        <p class="text-muted small mb-0">No fee notices published yet for this term. Go to "Fee Notices" to issue invoices to students.</p>
                    </div>
                <?php else: ?>
                    <div class="d-flex flex-column gap-3">
                        <?php foreach ($notices as $nt): ?>
                            <?php
                                $expected = (float)$nt['total_expected'];
                                $collected = (float)$nt['total_collected'];
                                $pct = $expected > 0 ? round(($collected / $expected) * 100) : 0;
                            ?>
                            <div class="p-3 rounded-4 border bg-light shadow-none">
                                <div class="d-flex justify-content-between align-items-start mb-1">
                                    <h6 class="fw-bold text-dark mb-0"><?= View::e($nt['title']) ?></h6>
                                    <span class="badge bg-light text-dark border" style="font-size: 0.75rem;">
                                        <?= View::e($nt['target_type']) ?>
                                    </span>
                                </div>
                                <div class="d-flex justify-content-between align-items-center my-2">
                                    <span class="fw-bold" style="color: var(--eis-primary);">
                                        GHA <?= number_format((float)$nt['amount']) ?>
                                    </span>
                                    <small class="text-muted">
                                        <i class="fa-regular fa-clock me-1 text-danger"></i>Due: <?= date('d M Y', strtotime($nt['due_date'])) ?>
                                    </small>
                                </div>
                                <div>
                                    <div class="d-flex justify-content-between small text-muted mb-1" style="font-size: 0.75rem;">
                                        <span>Collected: GHA <?= number_format($collected) ?></span>
                                        <span><?= $pct ?>%</span>
                                    </div>
                                    <div class="progress" style="height: 6px;">
                                        <div class="progress-bar bg-success" style="width: <?= $pct ?>%;"></div>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
