<?php
use App\Helpers\Money;
use App\Helpers\View;
?>
<div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">
    <div>
        <h3 class="fw-bold mb-1" style="color: var(--eis-primary);">
            <i class="fa-solid fa-file-shield me-2"></i>Manual Payment Verification
        </h3>
        <p class="text-muted small mb-0">Review parent-submitted offline payment proofs. Unverified receipts never credit student balances until approved.</p>
    </div>
    <div class="d-flex gap-2">
        <?php foreach (['All','Pending Verification','More Information Requested','Approved','Rejected'] as $st): ?>
            <a href="<?= View::url('/admin/finance/verification?status=' . urlencode($st)) ?>"
               class="btn btn-sm <?= $statusFilter === $st ? 'btn-primary-green' : 'btn-light border' ?>"><?= View::e($st) ?></a>
        <?php endforeach; ?>
    </div>
</div>

<div class="card-modern overflow-hidden">
    <div class="table-responsive">
        <table class="table table-modern">
            <thead>
                <tr>
                    <th>Submission Ref &amp; Date</th>
                    <th>Parent &amp; Student</th>
                    <th>Fee Being Paid</th>
                    <th>Amount</th>
                    <th>Method &amp; Ref</th>
                    <th>Receipt Proof</th>
                    <th>Status</th>
                    <th class="text-end">Verification Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($submissions)): ?>
                    <tr><td colspan="8" class="text-center py-5 text-muted">No offline payment submissions found.</td></tr>
                <?php else: ?>
                    <?php foreach ($submissions as $sub): ?>
                        <tr>
                            <td>
                                <div class="font-monospace fw-bold small"><?= View::e($sub['submission_ref']) ?></div>
                                <small class="text-muted">Submitted: <?= View::formatDateTime($sub['created_at']) ?></small>
                            </td>
                            <td>
                                <div class="fw-semibold"><?= View::e($sub['parent_first'] . ' ' . $sub['parent_last']) ?></div>
                                <small class="text-muted">Student: <?= View::e($sub['student_first'] . ' ' . $sub['student_last']) ?> (<?= View::e($sub['student_code']) ?>)</small>
                            </td>
                            <td>
                                <div class="fw-semibold small"><?= View::e($sub['fee_name']) ?></div>
                                <small class="text-muted font-monospace"><?= View::e($sub['fee_code']) ?></small>
                            </td>
                            <td class="fw-bold text-dark"><?= Money::format($sub['amount_submitted']) ?></td>
                            <td>
                                <div class="small fw-semibold"><?= View::e($sub['payment_method']) ?></div>
                                <small class="text-muted font-monospace">Ref: <?= View::e($sub['transaction_reference']) ?></small><br>
                                <small class="text-muted">Paid Date: <?= View::formatDate($sub['payment_date']) ?></small>
                            </td>
                            <td>
                                <a href="<?= View::url('/admin/finance/verification/receipt/' . (int)$sub['id']) ?>" target="_blank" class="btn btn-sm btn-outline-secondary">
                                    <i class="fa-solid fa-file-lines me-1"></i> View Proof
                                </a>
                            </td>
                            <td>
                                <?php View::component('finance_status_badge', ['status' => $sub['status']]); ?>
                                <?php if (!empty($sub['rejection_reason'])): ?>
                                    <div class="text-danger small mt-1">Reason: <?= View::e($sub['rejection_reason']) ?></div>
                                <?php endif; ?>
                                <?php if (!empty($sub['reviewer_first'])): ?>
                                    <div class="text-muted" style="font-size: 0.7rem;">By <?= View::e($sub['reviewer_first'] . ' ' . $sub['reviewer_last']) ?></div>
                                <?php endif; ?>
                            </td>
                            <td class="text-end">
                                <?php if (in_array($sub['status'], ['Pending Verification', 'More Information Requested'], true)): ?>
                                    <div class="d-flex flex-wrap gap-1 justify-content-end">
                                        <form method="POST" action="<?= View::url('/admin/finance/verification/approve/' . (int)$sub['id']) ?>" class="d-inline" data-confirm="Approve this payment of <?= Money::format($sub['amount_submitted']) ?> and credit the student's account?">
                                            <?= View::csrfField() ?>
                                            <button type="submit" class="btn btn-sm btn-success"><i class="fa-solid fa-check me-1"></i> Approve</button>
                                        </form>
                                        <button type="button" class="btn btn-sm btn-danger" data-bs-toggle="modal" data-bs-target="#rejectModal-<?= (int)$sub['id'] ?>">
                                            <i class="fa-solid fa-xmark me-1"></i> Reject
                                        </button>
                                        <button type="button" class="btn btn-sm btn-outline-info" data-bs-toggle="modal" data-bs-target="#infoModal-<?= (int)$sub['id'] ?>">
                                            <i class="fa-solid fa-circle-question"></i>
                                        </button>
                                    </div>

                                    <!-- Reject Modal -->
                                    <div class="modal fade text-start" id="rejectModal-<?= (int)$sub['id'] ?>" tabindex="-1" aria-hidden="true">
                                        <div class="modal-dialog modal-dialog-centered">
                                            <div class="modal-content border-0 shadow rounded-4">
                                                <form method="POST" action="<?= View::url('/admin/finance/verification/reject/' . (int)$sub['id']) ?>">
                                                    <?= View::csrfField() ?>
                                                    <div class="modal-header border-0 pt-4 px-4">
                                                        <h6 class="modal-title fw-bold text-danger">Reject Offline Payment (<?= View::e($sub['submission_ref']) ?>)</h6>
                                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                    </div>
                                                    <div class="modal-body px-4">
                                                        <label class="form-label small fw-semibold">Rejection Reason (Required) *</label>
                                                        <textarea name="rejection_reason" class="form-control" rows="3" placeholder="Explain why this payment proof cannot be verified..." required></textarea>
                                                    </div>
                                                    <div class="modal-footer border-0 px-4 pb-4">
                                                        <button type="button" class="btn btn-light border btn-sm" data-bs-dismiss="modal">Cancel</button>
                                                        <button type="submit" class="btn btn-danger btn-sm">Confirm Rejection</button>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Request More Info Modal -->
                                    <div class="modal fade text-start" id="infoModal-<?= (int)$sub['id'] ?>" tabindex="-1" aria-hidden="true">
                                        <div class="modal-dialog modal-dialog-centered">
                                            <div class="modal-content border-0 shadow rounded-4">
                                                <form method="POST" action="<?= View::url('/admin/finance/verification/info/' . (int)$sub['id']) ?>">
                                                    <?= View::csrfField() ?>
                                                    <div class="modal-header border-0 pt-4 px-4">
                                                        <h6 class="modal-title fw-bold" style="color: var(--eis-primary);">Request Additional Information</h6>
                                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                    </div>
                                                    <div class="modal-body px-4">
                                                        <label class="form-label small fw-semibold">Message to Parent *</label>
                                                        <textarea name="admin_notes" class="form-control" rows="3" placeholder="e.g. Receipt image is blurry, please provide bank transaction ID..." required></textarea>
                                                    </div>
                                                    <div class="modal-footer border-0 px-4 pb-4">
                                                        <button type="button" class="btn btn-light border btn-sm" data-bs-dismiss="modal">Cancel</button>
                                                        <button type="submit" class="btn btn-primary-green btn-sm">Send Request</button>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                <?php elseif (!empty($sub['approved_transaction_id'])): ?>
                                    <a href="<?= View::url('/admin/finance/receipt/' . (int)$sub['approved_transaction_id']) ?>" target="_blank" class="btn btn-sm btn-outline-green">
                                        <i class="fa-solid fa-receipt me-1"></i> Official Receipt
                                    </a>
                                <?php else: ?>
                                    <span class="text-muted small">Closed</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
