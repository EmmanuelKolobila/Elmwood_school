<?php
use App\Helpers\Money;
use App\Helpers\View;

$st = $detail['student'];
?>
<div class="mb-3">
    <h3 class="h5 h4-md fw-bold mb-1" style="color: var(--eis-primary);">
        <i class="fa-solid fa-list-check me-2"></i>My Children's Fees
    </h3>
    <p class="text-muted small mb-0">Detailed itemized fees for <strong><?= View::e($st['first_name'] . ' ' . $st['last_name']) ?></strong> (<?= View::e($st['student_id']) ?>)</p>
</div>

<?php View::component('parent_fees_nav', ['activeChild' => $activeChild]); ?>

<!-- Mobile Card View (Phones & Small Tablets) -->
<div class="d-md-none">
    <?php if (empty($detail['obligations'])): ?>
        <div class="card-modern p-4 text-center text-muted small">
            No active fees assigned for this term.
        </div>
    <?php else: ?>
        <div class="d-flex flex-column gap-3">
            <?php foreach ($detail['obligations'] as $o): ?>
                <div class="card-modern p-3">
                    <div class="d-flex justify-content-between align-items-start gap-2 mb-2">
                        <div class="min-w-0">
                            <div class="fw-bold text-dark"><?= View::e($o['fee_name']) ?></div>
                            <span class="badge-accent small mt-1 d-inline-block"><?= View::e($o['fee_category']) ?></span>
                        </div>
                        <div class="flex-shrink-0">
                            <?php View::component('finance_status_badge', ['status' => $o['status']]); ?>
                        </div>
                    </div>

                    <?php if (!empty($o['fee_description'])): ?>
                        <div class="text-muted small mb-2"><?= View::e($o['fee_description']) ?></div>
                    <?php endif; ?>

                    <div class="row g-2 text-center my-2 p-2 rounded-3 bg-light border">
                        <div class="col-4">
                            <span class="text-muted d-block" style="font-size: 0.65rem;">ASSIGNED</span>
                            <strong class="small text-dark"><?= Money::format($o['assigned_amount']) ?></strong>
                        </div>
                        <div class="col-4">
                            <span class="text-success d-block" style="font-size: 0.65rem;">PAID</span>
                            <strong class="small text-success"><?= Money::format($o['paid_amount']) ?></strong>
                        </div>
                        <div class="col-4">
                            <span class="<?= (float)$o['balance'] > 0 ? 'text-danger' : 'text-muted' ?> d-block" style="font-size: 0.65rem;">BALANCE</span>
                            <strong class="small <?= (float)$o['balance'] > 0 ? 'text-danger' : 'text-success' ?>"><?= Money::format($o['balance']) ?></strong>
                        </div>
                    </div>

                    <div class="d-flex justify-content-between align-items-center small text-muted mb-2">
                        <span><i class="fa-regular fa-calendar me-1"></i>Due: <strong><?= View::formatDate($o['deadline']) ?></strong></span>
                    </div>

                    <?php if ((float)$o['balance'] > 0): ?>
                        <div class="d-grid gap-2 d-sm-flex pt-2 border-top">
                            <a href="<?= View::url('/parent/fees/pay?child_id=' . (int)$st['id'] . '&obligation_id=' . (int)$o['id']) ?>" class="btn btn-sm btn-primary-green flex-sm-fill">
                                <i class="fa-solid fa-credit-card me-1"></i> Pay Now
                            </a>
                            <a href="<?= View::url('/parent/fees/report-payment?child_id=' . (int)$st['id'] . '&obligation_id=' . (int)$o['id']) ?>" class="btn btn-sm btn-outline-green flex-sm-fill">
                                <i class="fa-solid fa-cloud-arrow-up me-1"></i> Upload Proof
                            </a>
                        </div>
                    <?php else: ?>
                        <div class="pt-2 border-top text-success small fw-semibold text-center">
                            <i class="fa-solid fa-check-circle me-1"></i> Cleared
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
                    <th>Fee Name &amp; Category</th>
                    <th>Assigned</th>
                    <th>Paid</th>
                    <th>Balance</th>
                    <th>Due Date</th>
                    <th>Status</th>
                    <th class="text-end">Pay</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($detail['obligations'])): ?>
                    <tr><td colspan="7" class="text-center py-5 text-muted">No active fees assigned for this term.</td></tr>
                <?php else: ?>
                    <?php foreach ($detail['obligations'] as $o): ?>
                        <tr>
                            <td>
                                <div class="fw-bold text-dark"><?= View::e($o['fee_name']) ?></div>
                                <span class="badge-accent small"><?= View::e($o['fee_category']) ?></span>
                                <?php if (!empty($o['fee_description'])): ?>
                                    <div class="text-muted small mt-1"><?= View::e($o['fee_description']) ?></div>
                                <?php endif; ?>
                            </td>
                            <td class="fw-semibold"><?= Money::format($o['assigned_amount']) ?></td>
                            <td class="text-success fw-semibold"><?= Money::format($o['paid_amount']) ?></td>
                            <td class="fw-bold <?= (float)$o['balance'] > 0 ? 'text-danger' : 'text-success' ?>"><?= Money::format($o['balance']) ?></td>
                            <td><small><?= View::formatDate($o['deadline']) ?></small></td>
                            <td><?php View::component('finance_status_badge', ['status' => $o['status']]); ?></td>
                            <td class="text-end">
                                <?php if ((float)$o['balance'] > 0): ?>
                                    <div class="d-flex flex-column flex-sm-row gap-1 justify-content-end">
                                        <a href="<?= View::url('/parent/fees/pay?child_id=' . (int)$st['id'] . '&obligation_id=' . (int)$o['id']) ?>" class="btn btn-sm btn-primary-green">Pay Now</a>
                                        <a href="<?= View::url('/parent/fees/report-payment?child_id=' . (int)$st['id'] . '&obligation_id=' . (int)$o['id']) ?>" class="btn btn-sm btn-outline-green">Upload Proof</a>
                                    </div>
                                <?php else: ?>
                                    <span class="text-success small fw-semibold"><i class="fa-solid fa-check-circle me-1"></i>Cleared</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
