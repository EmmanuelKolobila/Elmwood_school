<?php
use App\Helpers\Money;
use App\Helpers\View;
?>
<div class="mb-3">
    <h3 class="h5 h4-md fw-bold mb-1" style="color: var(--eis-primary);">
        <i class="fa-solid fa-calendar-days me-2"></i>Payment Schedule (Instalments)
    </h3>
    <p class="text-muted small mb-0">Instalment breakdown and due dates for <strong><?= View::e($activeChild['first_name'] . ' ' . $activeChild['last_name']) ?></strong></p>
</div>

<?php View::component('parent_fees_nav', ['activeChild' => $activeChild]); ?>

<!-- Mobile Card View -->
<div class="d-md-none">
    <?php if (empty($instalments)): ?>
        <div class="card-modern p-4 text-center text-muted small">
            No instalment schedules configured for <?= View::e($activeChild['first_name']) ?>'s current fees.
        </div>
    <?php else: ?>
        <div class="d-flex flex-column gap-3">
            <?php foreach ($instalments as $inst): ?>
                <div class="card-modern p-3">
                    <div class="d-flex justify-content-between align-items-start gap-2 mb-2">
                        <div class="min-w-0">
                            <div class="fw-bold text-dark"><?= View::e($inst['fee_name']) ?></div>
                            <small class="text-muted d-block"><?= View::e($inst['instalment_title']) ?> &bull; Total Fee: <?= Money::format($inst['total_fee_amount']) ?></small>
                        </div>
                        <div class="flex-shrink-0">
                            <?php View::component('finance_status_badge', ['status' => $inst['status']]); ?>
                        </div>
                    </div>

                    <div class="row g-2 text-center my-2 p-2 rounded-3 bg-light border">
                        <div class="col-4">
                            <span class="text-muted d-block" style="font-size: 0.65rem;">DUE</span>
                            <strong class="small text-dark"><?= Money::format($inst['amount_due']) ?></strong>
                        </div>
                        <div class="col-4">
                            <span class="text-success d-block" style="font-size: 0.65rem;">PAID</span>
                            <strong class="small text-success"><?= Money::format($inst['amount_paid']) ?></strong>
                        </div>
                        <div class="col-4">
                            <span class="text-danger d-block" style="font-size: 0.65rem;">REMAINING</span>
                            <strong class="small text-danger"><?= Money::format($inst['balance']) ?></strong>
                        </div>
                    </div>

                    <div class="d-flex justify-content-between align-items-center small text-muted mb-2">
                        <span><i class="fa-regular fa-calendar me-1"></i>Deadline: <strong><?= View::formatDate($inst['due_date']) ?></strong></span>
                    </div>

                    <?php if ((float)$inst['balance'] > 0 && (float)$inst['obligation_balance'] > 0): ?>
                        <div class="d-grid pt-2 border-top">
                            <a href="<?= View::url('/parent/fees/pay?child_id=' . (int)$activeChild['id'] . '&obligation_id=' . (int)$inst['student_fee_obligation_id']) ?>" class="btn btn-sm btn-primary-green">
                                <i class="fa-solid fa-credit-card me-1"></i> Pay Now
                            </a>
                        </div>
                    <?php else: ?>
                        <div class="pt-2 border-top text-success small fw-semibold text-center">
                            <i class="fa-solid fa-check-circle me-1"></i> Paid
                        </div>
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>

<!-- Desktop Table View -->
<div class="card-modern overflow-hidden d-none d-md-block">
    <div class="table-responsive">
        <table class="table table-modern">
            <thead>
                <tr>
                    <th>Fee Name</th>
                    <th>Total Fee</th>
                    <th>Instalment</th>
                    <th>Deadline</th>
                    <th>Instalment Amount</th>
                    <th>Paid</th>
                    <th>Remaining</th>
                    <th>Status</th>
                    <th class="text-end">Action</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($instalments)): ?>
                    <tr><td colspan="9" class="text-center py-5 text-muted">No instalment schedules configured for <?= View::e($activeChild['first_name']) ?>'s current fees.</td></tr>
                <?php else: ?>
                    <?php foreach ($instalments as $inst): ?>
                        <tr>
                            <td class="fw-semibold"><?= View::e($inst['fee_name']) ?></td>
                            <td><?= Money::format($inst['total_fee_amount']) ?></td>
                            <td><?= View::e($inst['instalment_title']) ?></td>
                            <td><?= View::formatDate($inst['due_date']) ?></td>
                            <td class="fw-bold"><?= Money::format($inst['amount_due']) ?></td>
                            <td class="text-success fw-semibold"><?= Money::format($inst['amount_paid']) ?></td>
                            <td class="text-danger fw-bold"><?= Money::format($inst['balance']) ?></td>
                            <td><?php View::component('finance_status_badge', ['status' => $inst['status']]); ?></td>
                            <td class="text-end">
                                <?php if ((float)$inst['balance'] > 0 && (float)$inst['obligation_balance'] > 0): ?>
                                    <a href="<?= View::url('/parent/fees/pay?child_id=' . (int)$activeChild['id'] . '&obligation_id=' . (int)$inst['student_fee_obligation_id']) ?>" class="btn btn-sm btn-primary-green">Pay Now</a>
                                <?php else: ?>
                                    <span class="text-success small fw-semibold">Paid</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
