<?php
use App\Helpers\Money;
use App\Helpers\View;

$st = $detail['student'];
$sum = $detail['summary'];
?>
<div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3 d-print-none">
    <div>
        <h3 class="fw-bold mb-1" style="color: var(--eis-primary);">
            <i class="fa-solid fa-user-graduate me-2"></i>Student Fee Account: <?= View::e($st['first_name'] . ' ' . $st['last_name']) ?>
        </h3>
        <p class="text-muted small mb-0">
            ID: <code><?= View::e($st['student_id']) ?></code> &bull;
            Class: <strong><?= View::e($st['class_name']) ?> (<?= View::e($st['class_nickname']) ?>)</strong> &bull;
            Dept: <?= View::e($st['department_name']) ?>
        </p>
    </div>
    <div class="d-flex flex-wrap gap-2">
        <button onclick="window.print()" class="btn btn-primary-green btn-sm"><i class="fa-solid fa-print me-1"></i> Print Statement</button>
        <a href="<?= View::url('/admin/finance/accounts/' . (int)$st['id'] . '/download?academic_year_id=' . $yearId . '&term_id=' . $termId) ?>" class="btn btn-outline-green btn-sm"><i class="fa-solid fa-download me-1"></i> Download Statement</a>
        <a href="<?= View::url('/admin/finance/record-payment?student_id=' . (int)$st['id']) ?>" class="btn btn-accent-blue btn-sm"><i class="fa-solid fa-hand-holding-dollar me-1"></i> Record Payment</a>
        <a href="<?= View::url('/admin/finance/accounts') ?>" class="btn btn-light border btn-sm"><i class="fa-solid fa-arrow-left me-1"></i> Accounts</a>
    </div>
</div>

<!-- Print Header -->
<div class="card-modern p-4 mb-4">
    <div class="text-center pb-3 mb-3 border-bottom">
        <h4 class="fw-bold mb-0" style="color: var(--eis-primary);">ELMWOOD INTERNATIONAL SCHOOL</h4>
        <div class="text-muted small">Official Student Statement of Fee Account</div>
    </div>

    <!-- C, D, F Summary Strip -->
    <div class="row g-3 text-center">
        <div class="col-6 col-md-2">
            <small class="text-muted fw-bold d-block">ACADEMIC FEES</small>
            <h5 class="fw-bold mb-0"><?= Money::format($sum['total_academic_due'] ?? 0) ?></h5>
        </div>
        <div class="col-6 col-md-2">
            <small class="text-muted fw-bold d-block">ADDITIONAL FEES</small>
            <h5 class="fw-bold mb-0"><?= Money::format($sum['total_additional_due'] ?? 0) ?></h5>
        </div>
        <div class="col-6 col-md-2">
            <small class="text-muted fw-bold d-block">C. TOTAL AMOUNT DUE</small>
            <h5 class="fw-bold mb-0 text-dark"><?= Money::format($sum['total_due'] ?? 0) ?></h5>
        </div>
        <div class="col-6 col-md-2">
            <small class="text-success fw-bold d-block">D. CONFIRMED PAID</small>
            <h5 class="fw-bold mb-0 text-success"><?= Money::format($sum['total_confirmed_paid'] ?? 0) ?></h5>
        </div>
        <div class="col-6 col-md-2">
            <small class="text-danger fw-bold d-block">F. OUTSTANDING</small>
            <h5 class="fw-bold mb-0 text-danger"><?= Money::format($sum['outstanding_balance'] ?? 0) ?></h5>
        </div>
        <div class="col-6 col-md-2">
            <small class="text-muted fw-bold d-block">ACCOUNT STATUS</small>
            <div class="mt-1">
                <?php View::component('finance_status_badge', ['status' => $sum['payment_status'] ?? 'Not Paid']); ?>
                <?php if (!empty($sum['has_overdue']) && (float)($sum['outstanding_balance'] ?? 0) > 0): ?>
                    <span class="badge bg-danger rounded-pill mt-1">Overdue</span>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<!-- A. Academic Fees -->
<div class="card-modern overflow-hidden mb-4">
    <div class="p-3 px-4 border-bottom bg-white">
        <h6 class="fw-bold mb-0" style="color: var(--eis-primary);">A. Academic Fees Breakdown</h6>
    </div>
    <div class="table-responsive">
        <table class="table table-modern">
            <thead>
                <tr>
                    <th>Fee Name &amp; Code</th>
                    <th>Category</th>
                    <th>Assigned</th>
                    <th>Paid</th>
                    <th>Adjustments</th>
                    <th>Balance</th>
                    <th>Deadline</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($detail['academic_fees'])): ?>
                    <tr><td colspan="8" class="text-center py-3 text-muted">No academic fees assigned for this term.</td></tr>
                <?php else: ?>
                    <?php foreach ($detail['academic_fees'] as $o): ?>
                        <tr>
                            <td><strong><?= View::e($o['fee_name']) ?></strong><br><small class="text-muted font-monospace"><?= View::e($o['fee_code']) ?></small></td>
                            <td><?= View::e($o['fee_category']) ?></td>
                            <td><?= Money::format($o['assigned_amount']) ?></td>
                            <td class="text-success fw-semibold"><?= Money::format($o['paid_amount']) ?></td>
                            <td><?= Money::format($o['adjustment_amount']) ?></td>
                            <td class="text-danger fw-bold"><?= Money::format($o['balance']) ?></td>
                            <td><?= View::formatDate($o['deadline']) ?></td>
                            <td><?php View::component('finance_status_badge', ['status' => $o['status']]); ?></td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- B. Additional Fees -->
<div class="card-modern overflow-hidden mb-4">
    <div class="p-3 px-4 border-bottom bg-white">
        <h6 class="fw-bold mb-0" style="color: var(--eis-primary);">B. Additional Fees Breakdown</h6>
    </div>
    <div class="table-responsive">
        <table class="table table-modern">
            <thead>
                <tr>
                    <th>Fee Name &amp; Code</th>
                    <th>Category</th>
                    <th>Assigned</th>
                    <th>Paid</th>
                    <th>Adjustments</th>
                    <th>Balance</th>
                    <th>Deadline</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($detail['additional_fees'])): ?>
                    <tr><td colspan="8" class="text-center py-3 text-muted">No additional fees assigned for this term.</td></tr>
                <?php else: ?>
                    <?php foreach ($detail['additional_fees'] as $o): ?>
                        <tr>
                            <td><strong><?= View::e($o['fee_name']) ?></strong><br><small class="text-muted font-monospace"><?= View::e($o['fee_code']) ?></small></td>
                            <td><?= View::e($o['fee_category']) ?></td>
                            <td><?= Money::format($o['assigned_amount']) ?></td>
                            <td class="text-success fw-semibold"><?= Money::format($o['paid_amount']) ?></td>
                            <td><?= Money::format($o['adjustment_amount']) ?></td>
                            <td class="text-danger fw-bold"><?= Money::format($o['balance']) ?></td>
                            <td><?= View::formatDate($o['deadline']) ?></td>
                            <td><?php View::component('finance_status_badge', ['status' => $o['status']]); ?></td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- E. Pending Payment Submissions -->
<div class="card-modern overflow-hidden mb-4">
    <div class="p-3 px-4 border-bottom bg-white d-flex justify-content-between align-items-center">
        <h6 class="fw-bold mb-0" style="color: var(--eis-primary);">E. Offline Payment Submissions (Pending &amp; Reviewed)</h6>
        <span class="badge bg-light text-muted border"><?= count($detail['pending_submissions']) ?> submissions</span>
    </div>
    <div class="table-responsive">
        <table class="table table-modern">
            <thead>
                <tr>
                    <th>Submission Ref</th>
                    <th>Fee</th>
                    <th>Method &amp; Ref</th>
                    <th>Amount</th>
                    <th>Status</th>
                    <th class="d-print-none">Receipt</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($detail['pending_submissions'])): ?>
                    <tr><td colspan="6" class="text-center py-3 text-muted">No offline payment submissions recorded.</td></tr>
                <?php else: ?>
                    <?php foreach ($detail['pending_submissions'] as $sub): ?>
                        <tr>
                            <td class="font-monospace fw-semibold"><?= View::e($sub['submission_ref']) ?></td>
                            <td><?= View::e($sub['fee_name']) ?></td>
                            <td><?= View::e($sub['payment_method']) ?> &bull; <small class="text-muted"><?= View::e($sub['transaction_reference']) ?></small></td>
                            <td class="fw-bold"><?= Money::format($sub['amount_submitted']) ?></td>
                            <td>
                                <?php View::component('finance_status_badge', ['status' => $sub['status']]); ?>
                                <?php if (!empty($sub['rejection_reason'])): ?>
                                    <div class="text-danger small mt-1"><?= View::e($sub['rejection_reason']) ?></div>
                                <?php endif; ?>
                            </td>
                            <td class="d-print-none">
                                <a href="<?= View::url('/admin/finance/verification/receipt/' . (int)$sub['id']) ?>" target="_blank" class="btn btn-sm btn-light border">View Proof</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- G. Complete Transaction History -->
<div class="card-modern overflow-hidden mb-4">
    <div class="p-3 px-4 border-bottom bg-white">
        <h6 class="fw-bold mb-0" style="color: var(--eis-primary);">G. Complete Transaction History</h6>
    </div>
    <div class="table-responsive">
        <table class="table table-modern">
            <thead>
                <tr>
                    <th>Transaction Ref</th>
                    <th>Receipt No</th>
                    <th>Fee</th>
                    <th>Method</th>
                    <th>Date</th>
                    <th>Amount</th>
                    <th>Status</th>
                    <th class="text-end d-print-none">Receipt</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($detail['transactions'])): ?>
                    <tr><td colspan="8" class="text-center py-3 text-muted">No payment transactions recorded.</td></tr>
                <?php else: ?>
                    <?php foreach ($detail['transactions'] as $tx): ?>
                        <tr>
                            <td class="font-monospace small"><?= View::e($tx['transaction_ref']) ?></td>
                            <td class="fw-bold"><?= View::e($tx['receipt_number'] ?: '-') ?></td>
                            <td><?= View::e($tx['fee_name'] ?? '-') ?></td>
                            <td><?= View::e($tx['payment_method']) ?></td>
                            <td><?= View::formatDate($tx['payment_date']) ?></td>
                            <td class="fw-bold text-success"><?= Money::format($tx['amount']) ?></td>
                            <td><?php View::component('finance_status_badge', ['status' => $tx['payment_status']]); ?></td>
                            <td class="text-end d-print-none">
                                <?php if (!empty($tx['receipt_number'])): ?>
                                    <a href="<?= View::url('/admin/finance/receipt/' . (int)$tx['id']) ?>" target="_blank" class="btn btn-sm btn-light border">Receipt</a>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- H. Fee Assignment History (Across Years & Classes) -->
<div class="card-modern overflow-hidden">
    <div class="p-3 px-4 border-bottom bg-white">
        <h6 class="fw-bold mb-0" style="color: var(--eis-primary);">H. Historical Fee Assignment Log</h6>
    </div>
    <div class="table-responsive">
        <table class="table table-modern">
            <thead>
                <tr>
                    <th>Year &amp; Term</th>
                    <th>Class at Assignment</th>
                    <th>Fee Name</th>
                    <th>Scope</th>
                    <th>Assigned</th>
                    <th>Paid</th>
                    <th>Balance</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($detail['assignment_history'] as $ah): ?>
                    <tr>
                        <td><small><?= View::e($ah['year_name'] . ' / ' . $ah['term_name']) ?></small></td>
                        <td><small><?= View::e($ah['assigned_class_name'] ?? '-') ?></small></td>
                        <td><strong><?= View::e($ah['fee_name']) ?></strong></td>
                        <td><span class="badge-accent"><?= View::e($ah['fee_scope']) ?></span></td>
                        <td><?= Money::format($ah['assigned_amount']) ?></td>
                        <td class="text-success"><?= Money::format($ah['paid_amount']) ?></td>
                        <td class="text-danger"><?= Money::format($ah['balance']) ?></td>
                        <td><?php View::component('finance_status_badge', ['status' => $ah['status']]); ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php if (!empty($isPrint)): ?>
<script>window.addEventListener('load', () => window.print());</script>
<?php endif; ?>
