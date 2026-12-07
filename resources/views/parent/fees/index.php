<?php
use App\Helpers\Money;
use App\Helpers\View;

$st = $detail['student'];
$sum = $detail['summary'];
$totalDue = (float)($sum['total_due'] ?? 0);
$totalPaid = (float)($sum['total_confirmed_paid'] ?? 0);
$pct = $totalDue > 0 ? min(100, round(($totalPaid / $totalDue) * 100, 1)) : 100;
?>
<div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center mb-3 gap-2 gap-md-3">
    <div class="min-w-0">
        <h3 class="h5 h4-md fw-bold mb-1" style="color: var(--eis-primary);">
            <i class="fa-solid fa-wallet me-2"></i>Fees &amp; Payments Overview
        </h3>
        <p class="text-muted small mb-0">
            <strong><?= View::e($st['first_name'] . ' ' . $st['last_name']) ?></strong> &bull;
            <?= View::e($st['student_id']) ?> &bull;
            <?= View::e($st['class_name']) ?> (<?= View::e($st['class_nickname']) ?>)
            <span class="d-none d-sm-inline"> &bull; <?= View::e($st['department_name']) ?></span>
        </p>
    </div>
    <div class="d-flex flex-column flex-sm-row gap-2 w-100 w-md-auto">
        <a href="<?= View::url('/parent/fees/pay?child_id=' . (int)$st['id']) ?>" class="btn btn-primary-green btn-sm flex-fill text-nowrap">
            <i class="fa-solid fa-credit-card me-1"></i> Pay Online
        </a>
        <a href="<?= View::url('/parent/fees/report-payment?child_id=' . (int)$st['id']) ?>" class="btn btn-outline-green btn-sm flex-fill text-nowrap">
            <i class="fa-solid fa-cloud-arrow-up me-1"></i> Report Payment
        </a>
    </div>
</div>

<?php View::component('parent_fees_nav', ['activeChild' => $activeChild]); ?>

<?php if (count($children) > 1): ?>
<!-- Multi-Child Summary Cards -->
<div class="row g-2 mb-4">
    <?php foreach ($children as $ch): ?>
        <?php $cs = $childrenSummaries[(int)$ch['id']] ?? []; ?>
        <div class="col-12 col-sm-6 col-md-4">
            <a href="<?= View::url('/parent/fees?child_id=' . (int)$ch['id']) ?>"
               class="card-modern p-3 d-block text-decoration-none <?= (int)$ch['id'] === (int)$st['id'] ? 'border-success' : '' ?>"
               style="<?= (int)$ch['id'] === (int)$st['id'] ? 'border: 2px solid var(--eis-primary) !important;' : '' ?>">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="fw-bold text-dark"><?= View::e($ch['first_name'] . ' ' . $ch['last_name']) ?></div>
                        <small class="text-muted"><?= View::e($ch['class_name']) ?></small>
                    </div>
                    <?php View::component('finance_status_badge', ['status' => $cs['payment_status'] ?? 'Not Paid']); ?>
                </div>
                <div class="mt-2 small text-muted">Outstanding: <strong class="text-danger"><?= Money::format($cs['outstanding_balance'] ?? 0) ?></strong></div>
            </a>
        </div>
    <?php endforeach; ?>
</div>
<?php endif; ?>

<!-- Active Child Financial Summary -->
<div class="card-modern p-3 p-md-4 mb-3 mb-md-4">
    <div class="d-flex flex-column flex-sm-row justify-content-between align-items-start align-items-sm-center gap-2 mb-3">
        <div class="min-w-0">
            <span class="badge-brand small"><?= View::e($currentYear['name'] ?? '') ?> &bull; <?= View::e($currentTerm['name'] ?? '') ?></span>
            <h5 class="fw-bold mt-2 mb-0 fs-6 fs-md-5"><?= View::e($st['first_name'] . ' ' . $st['last_name']) ?> &mdash; Account Summary</h5>
        </div>
        <div class="text-start text-sm-end d-flex flex-wrap gap-1 align-items-center">
            <?php View::component('finance_status_badge', ['status' => $sum['payment_status'] ?? 'Not Paid']); ?>
            <?php if (!empty($sum['has_overdue']) && (float)($sum['outstanding_balance'] ?? 0) > 0): ?>
                <span class="badge bg-danger rounded-pill">Overdue</span>
            <?php endif; ?>
        </div>
    </div>

    <!-- Payment Progress Bar -->
    <div class="mb-3 mb-md-4">
        <div class="d-flex justify-content-between small mb-1">
            <span class="fw-semibold text-muted">Payment Progress</span>
            <span class="fw-bold" style="color: var(--eis-primary);"><?= $pct ?>% Paid</span>
        </div>
        <div class="progress rounded-pill" style="height: 11px;">
            <div class="progress-bar" role="progressbar" style="width: <?= $pct ?>%; background-color: var(--eis-primary);"></div>
        </div>
    </div>

    <div class="row g-2 g-md-3 text-center">
        <div class="col-6 col-md-3">
            <div class="p-2 p-sm-3 rounded-3 bg-light border h-100" style="min-width: 0; word-break: break-word;">
                <small class="text-muted d-block fw-semibold" style="font-size: clamp(0.66rem, 2.5vw, 0.78rem);">Total Assigned</small>
                <div class="fw-bold mb-0 mt-1 text-dark" style="font-size: clamp(0.88rem, 3.6vw, 1.15rem);"><?= Money::format($sum['total_due'] ?? 0) ?></div>
                <small class="text-muted d-block mt-1" style="font-size: 0.68rem; line-height: 1.3;">
                    Acad: <?= Money::format($sum['total_academic_due'] ?? 0) ?><br>
                    Add'l: <?= Money::format($sum['total_additional_due'] ?? 0) ?>
                </small>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="p-2 p-sm-3 rounded-3 bg-light border h-100" style="min-width: 0; word-break: break-word;">
                <small class="text-muted d-block fw-semibold" style="font-size: clamp(0.66rem, 2.5vw, 0.78rem);">Confirmed Paid</small>
                <div class="fw-bold mb-0 mt-1 text-success" style="font-size: clamp(0.88rem, 3.6vw, 1.15rem);"><?= Money::format($sum['total_confirmed_paid'] ?? 0) ?></div>
                <small class="text-muted d-block mt-1" style="font-size: 0.68rem;">Verified &amp; credited</small>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="p-2 p-sm-3 rounded-3 border h-100 <?= (float)($sum['outstanding_balance'] ?? 0) > 0 ? 'bg-danger-subtle border-danger-subtle' : 'bg-light' ?>" style="min-width: 0; word-break: break-word;">
                <small class="text-muted d-block fw-semibold" style="font-size: clamp(0.66rem, 2.5vw, 0.78rem);">Balance Due</small>
                <div class="fw-bold mb-0 mt-1 <?= (float)($sum['outstanding_balance'] ?? 0) > 0 ? 'text-danger' : 'text-success' ?>" style="font-size: clamp(0.88rem, 3.6vw, 1.15rem);">
                    <?= Money::format($sum['outstanding_balance'] ?? 0) ?>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="p-2 p-sm-3 rounded-3 bg-light border h-100" style="min-width: 0; word-break: break-word;">
                <small class="text-muted d-block fw-semibold" style="font-size: clamp(0.66rem, 2.5vw, 0.78rem);">Next Deadline</small>
                <div class="fw-bold mb-0 mt-1 text-dark" style="font-size: clamp(0.82rem, 3.2vw, 1rem);">
                    <?= !empty($sum['next_due_date']) ? View::formatDate($sum['next_due_date']) : 'All Cleared' ?>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Quick Breakdown Preview -->
<div class="row g-3">
    <div class="col-md-6">
        <div class="card-modern p-3 h-100">
            <div class="d-flex justify-content-between align-items-center mb-2 gap-2">
                <h6 class="fw-bold mb-0" style="color: var(--eis-primary);">Academic Fees (<?= count($detail['academic_fees']) ?>)</h6>
                <a href="<?= View::url('/parent/fees/breakdown?child_id=' . (int)$st['id']) ?>" class="small text-nowrap">View All &rarr;</a>
            </div>
            <?php if (empty($detail['academic_fees'])): ?>
                <p class="text-muted small mb-0">No academic fees assigned yet.</p>
            <?php else: ?>
                <?php foreach ($detail['academic_fees'] as $af): ?>
                    <div class="d-flex justify-content-between align-items-center py-2 border-bottom small gap-2">
                        <div class="min-w-0">
                            <div class="fw-semibold text-truncate"><?= View::e($af['fee_name']) ?></div>
                            <small class="text-muted d-block">Due <?= View::formatDate($af['deadline']) ?></small>
                        </div>
                        <div class="text-end flex-shrink-0">
                            <div class="fw-bold"><?= Money::format($af['balance']) ?></div>
                            <?php View::component('finance_status_badge', ['status' => $af['status']]); ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card-modern p-3 h-100">
            <div class="d-flex justify-content-between align-items-center mb-2 gap-2">
                <h6 class="fw-bold mb-0" style="color: var(--eis-primary);">Additional Fees (<?= count($detail['additional_fees']) ?>)</h6>
                <a href="<?= View::url('/parent/fees/breakdown?child_id=' . (int)$st['id']) ?>" class="small text-nowrap">View All &rarr;</a>
            </div>
            <?php if (empty($detail['additional_fees'])): ?>
                <p class="text-muted small mb-0">No additional fees assigned for this child.</p>
            <?php else: ?>
                <?php foreach ($detail['additional_fees'] as $adf): ?>
                    <div class="d-flex justify-content-between align-items-center py-2 border-bottom small gap-2">
                        <div class="min-w-0">
                            <div class="fw-semibold text-truncate"><?= View::e($adf['fee_name']) ?></div>
                            <small class="text-muted d-block text-truncate"><?= View::e($adf['fee_category']) ?></small>
                        </div>
                        <div class="text-end flex-shrink-0">
                            <div class="fw-bold"><?= Money::format($adf['balance']) ?></div>
                            <?php View::component('finance_status_badge', ['status' => $adf['status']]); ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
</div>
