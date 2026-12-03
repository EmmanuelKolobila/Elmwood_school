<?php
use App\Helpers\View;
?>
<div class="row align-items-center mb-4">
    <div class="col-md-7">
        <h2 class="h4 fw-bold mb-1" style="color: var(--eis-primary);">
            <i class="fa-solid fa-envelope-open-text me-2"></i>Broadcast Read Receipts &amp; Audit
        </h2>
        <p class="text-muted small mb-0">Delivery and read confirmation tracking for dispatched broadcast</p>
    </div>
    <div class="col-md-5 text-md-end mt-3 mt-md-0 d-flex gap-2 justify-content-md-end">
        <a href="<?= View::url('/admin/communication/messages') ?>" class="btn btn-light border">
            <i class="fa-solid fa-arrow-left me-1"></i> Messages Log
        </a>
    </div>
</div>

<div class="row g-4">
    <!-- Message Content Card -->
    <div class="col-lg-5">
        <div class="card border-0 shadow-sm rounded-4 bg-white p-4 h-100">
            <span class="badge bg-light text-dark border align-self-start mb-2"><?= View::e($message['recipient_group']) ?></span>
            <h4 class="fw-bold mb-2 text-dark"><?= View::e($message['title']) ?></h4>
            <div class="small text-muted mb-3 pb-3 border-bottom">
                <i class="fa-solid fa-user me-1 text-muted"></i> Dispatched by <strong><?= View::e($message['sender_first_name'] . ' ' . $message['sender_last_name']) ?></strong> &bull; 
                <?= date('d M Y, H:i', strtotime($message['created_at'])) ?>
            </div>

            <div class="p-3 rounded-3 bg-light border mb-3" style="white-space: pre-wrap; font-size: 0.92rem; line-height: 1.6;">
                <?= View::e($message['content']) ?>
            </div>

            <?php if (!empty($message['attachment_path'])): ?>
                <div class="p-3 rounded-3 border bg-white d-flex align-items-center justify-content-between">
                    <div class="d-flex align-items-center gap-2">
                        <i class="fa-solid fa-paperclip text-primary fs-5"></i>
                        <span class="small fw-semibold text-dark">Circular Attachment</span>
                    </div>
                    <a href="<?= View::asset($message['attachment_path']) ?>" target="_blank" class="btn btn-sm btn-outline-primary">
                        <i class="fa-solid fa-download me-1"></i> Download File
                    </a>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- Recipients & Read Receipts Table -->
    <div class="col-lg-7">
        <div class="card border-0 shadow-sm rounded-4 bg-white overflow-hidden h-100">
            <div class="card-header bg-white border-0 py-3 px-4 d-flex justify-content-between align-items-center">
                <div>
                    <h5 class="fw-bold mb-0" style="color: var(--eis-primary);">Recipient Delivery Status</h5>
                    <small class="text-muted">Total <?= count($recipients) ?> recipients notified</small>
                </div>
            </div>
            <div class="card-body p-0">
                <?php if (empty($recipients)): ?>
                    <div class="text-center py-5 text-muted">
                        <p class="mb-0">No recipient accounts matched this broadcast criteria.</p>
                    </div>
                <?php else: ?>
                    <div class="table-responsive" style="max-height: 480px; overflow-y: auto;">
                        <table class="table table-hover align-middle mb-0" style="font-size: 0.88rem;">
                            <thead class="table-light sticky-top" style="font-size: 0.78rem; text-transform: uppercase;">
                                <tr>
                                    <th class="ps-4">Recipient</th>
                                    <th>Contact</th>
                                    <th>Status</th>
                                    <th class="pe-4 text-end">Read Timestamp</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($recipients as $r): ?>
                                    <tr>
                                        <td class="ps-4">
                                            <div class="fw-bold text-dark"><?= View::e($r['first_name'] . ' ' . $r['last_name']) ?></div>
                                        </td>
                                        <td>
                                            <div class="small text-muted"><?= View::e($r['email']) ?></div>
                                            <?php if (!empty($r['phone'])): ?>
                                                <small class="text-muted"><?= View::e($r['phone']) ?></small>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <?php if ((int)$r['is_read'] === 1): ?>
                                                <span class="badge bg-success-subtle text-success border border-success-subtle">
                                                    <i class="fa-solid fa-check-double me-1"></i> Read
                                                </span>
                                            <?php else: ?>
                                                <span class="badge bg-light text-muted border">Delivered / Unread</span>
                                            <?php endif; ?>
                                        </td>
                                        <td class="pe-4 text-end text-muted small">
                                            <?= !empty($r['read_at']) ? date('d M Y, H:i', strtotime($r['read_at'])) : '&mdash;' ?>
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
</div>
