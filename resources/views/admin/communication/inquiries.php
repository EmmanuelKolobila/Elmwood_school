<?php
use App\Helpers\View;
?>
<div class="row align-items-center mb-4">
    <div class="col-md-7">
        <h2 class="h4 fw-bold mb-1" style="color: var(--eis-primary);">
            <i class="fa-solid fa-inbox me-2"></i>Public Website Inquiries
        </h2>
        <p class="text-muted small mb-0">Messages and admissions inquiries submitted through the public website contact form</p>
    </div>
    <div class="col-md-5 text-md-end mt-3 mt-md-0 d-flex gap-2 justify-content-md-end">
        <a href="<?= View::url('/admin/communication/messages') ?>" class="btn btn-primary-eis shadow-sm">
            <i class="fa-solid fa-paper-plane me-1"></i> Send Broadcast
        </a>
    </div>
</div>

<div class="card border-0 shadow-sm rounded-4 bg-white overflow-hidden mb-4">
    <div class="card-header bg-white border-0 py-3 px-4 d-flex justify-content-between align-items-center">
        <div>
            <h5 class="fw-bold mb-0" style="color: var(--eis-primary);">Website Contact Form Submissions</h5>
            <small class="text-muted">Showing recent <?= count($inquiries) ?> inquiries received</small>
        </div>
    </div>
    <div class="card-body p-0">
        <?php if (empty($inquiries)): ?>
            <div class="text-center py-5 text-muted">
                <i class="fa-solid fa-envelope-open fa-3x mb-3 text-muted"></i>
                <p class="mb-0">No new website contact messages at this time.</p>
            </div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0" style="font-size: 0.9rem;">
                    <thead class="table-light" style="font-size: 0.78rem; text-transform: uppercase;">
                        <tr>
                            <th class="ps-4">Received At</th>
                            <th>Subject</th>
                            <th>Message Content</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($inquiries as $inq): ?>
                            <tr>
                                <td class="ps-4 fw-semibold text-dark">
                                    <i class="fa-regular fa-clock me-1 text-muted"></i>
                                    <?= date('d M Y, H:i', strtotime($inq['created_at'])) ?>
                                </td>
                                <td>
                                    <div class="fw-bold text-dark"><?= View::e($inq['title']) ?></div>
                                </td>
                                <td style="max-width: 480px;">
                                    <div class="small text-muted p-2 rounded-2 bg-light border" style="white-space: pre-wrap;">
                                        <?= View::e($inq['message']) ?>
                                    </div>
                                </td>
                                <td>
                                    <span class="badge bg-success-subtle text-success border border-success-subtle">
                                        Received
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
