<?php
use App\Helpers\Money;
use App\Helpers\View;
?>
<div class="mb-3">
    <h3 class="h5 h4-md fw-bold mb-1" style="color: var(--eis-primary);">
        <i class="fa-solid fa-bell me-2"></i>Fee Notices &amp; Updates
    </h3>
    <p class="text-muted small mb-0">Fee announcements, upcoming deadlines, instalment reminders, and payment updates</p>
</div>

<?php View::component('parent_fees_nav', ['activeChild' => $activeChild]); ?>

<?php if (empty($notices)): ?>
    <div class="card-modern p-4 p-md-5 text-center text-muted">
        <i class="fa-solid fa-bell-slash fa-2x mb-2"></i>
        <p class="mb-0">No fee notices received yet.</p>
    </div>
<?php else: ?>
    <div class="d-flex flex-column gap-3">
        <?php foreach ($notices as $n): ?>
            <div class="card-modern p-3 p-md-4 <?= (int)$n['is_read'] === 0 ? 'border-success' : '' ?>" style="<?= (int)$n['is_read'] === 0 ? 'border-left: 4px solid var(--eis-primary);' : '' ?>">
                <div class="d-flex flex-column flex-sm-row justify-content-between align-items-start gap-2 mb-2">
                    <div class="min-w-0">
                        <div class="d-flex flex-wrap gap-1">
                            <span class="badge-accent small"><?= View::e($n['notice_category']) ?></span>
                            <?php if (!empty($n['student_first'])): ?>
                                <span class="badge bg-light text-dark border small"><?= View::e($n['student_first'] . ' ' . $n['student_last']) ?></span>
                            <?php endif; ?>
                        </div>
                        <h6 class="fw-bold mt-2 mb-0 text-dark"><?= View::e($n['title']) ?></h6>
                    </div>
                    <div class="text-start text-sm-end flex-shrink-0">
                        <span class="badge <?= (int)$n['is_read'] === 1 ? 'bg-light text-muted border' : 'bg-success text-white' ?>">
                            <?= (int)$n['is_read'] === 1 ? 'Read' : 'Unread' ?>
                        </span>
                        <div class="small text-muted mt-1"><?= View::formatDateTime($n['sent_at']) ?></div>
                    </div>
                </div>
                <p class="small text-dark mb-2"><?= nl2br(View::e($n['message'])) ?></p>
                <div class="d-flex flex-column flex-sm-row justify-content-between align-items-start align-items-sm-center pt-2 border-top small text-muted gap-2">
                    <div>
                        <?php if (!empty($n['fee_name'])): ?><span>Fee: <strong><?= View::e($n['fee_name']) ?></strong> &bull; </span><?php endif; ?>
                        <?php if ($n['amount'] !== null): ?><span>Amount: <strong><?= Money::format($n['amount']) ?></strong> &bull; </span><?php endif; ?>
                        <?php if (!empty($n['due_date'])): ?><span>Due: <strong><?= View::formatDate($n['due_date']) ?></strong></span><?php endif; ?>
                    </div>
                    <?php if ((int)$n['is_read'] === 0): ?>
                        <a href="<?= View::url('/parent/fees/notices/read/' . (int)$n['recipient_id']) ?>" class="btn btn-sm btn-outline-green w-100 w-sm-auto">Mark as Read</a>
                    <?php endif; ?>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>
