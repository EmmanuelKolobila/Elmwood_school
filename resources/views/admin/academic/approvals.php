<?php
use App\Helpers\View;
use App\Models\AcademicResult;
?>
<div class="mb-4">
    <h2 class="h4 fw-bold mb-1" style="color: var(--eis-primary);">
        <i class="fa-solid fa-stamp me-2"></i>Result Approval, Locking &amp; Correction Requests
    </h2>
    <p class="text-muted small mb-0">Review submitted subject results, approve/reject/return with feedback, lock approved marks, and process formal correction requests</p>
</div>

<!-- Submitted Results Approval Queue -->
<div class="card-modern overflow-hidden mb-4">
    <div class="p-3 px-4 border-bottom bg-white">
        <h6 class="fw-bold mb-0" style="color: var(--eis-primary);">Subject Result Submissions Queue</h6>
    </div>
    <div class="table-responsive">
        <table class="table table-modern">
            <thead>
                <tr>
                    <th>Class &amp; Subject</th>
                    <th>Progress</th>
                    <th>Status</th>
                    <th>Comments</th>
                    <th class="text-end">Administrative Decision</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($submissions)): ?>
                    <tr><td colspan="5" class="text-center py-5 text-muted">No result submissions awaiting review.</td></tr>
                <?php else: ?>
                    <?php foreach ($submissions as $sub): ?>
                        <?php $sInfo = AcademicResult::STATUS_LABELS[$sub['workflow_status']] ?? ['label' => $sub['workflow_status'], 'badge' => 'bg-light text-muted']; ?>
                        <tr>
                            <td>
                                <div class="fw-bold text-dark"><?= View::e($sub['subject_name']) ?></div>
                                <small class="text-muted"><?= View::e($sub['class_name']) ?> (<?= View::e($sub['class_nickname']) ?>) &bull; <?= View::e($sub['term_name']) ?></small>
                            </td>
                            <td>
                                <strong><?= (int)$sub['completed_students'] ?></strong> / <?= (int)$sub['total_students'] ?>
                                <div><a href="<?= View::url('/admin/academic/results?class_id=' . (int)$sub['class_id'] . '&subject_id=' . (int)$sub['subject_id'] . '&academic_year_id=' . (int)$sub['academic_year_id'] . '&term_id=' . (int)$sub['term_id']) ?>" class="small">Inspect Sheet &rarr;</a></div>
                            </td>
                            <td>
                                <span class="badge <?= $sInfo['badge'] ?>"><?= View::e($sInfo['label']) ?></span>
                                <?php if ((int)$sub['is_locked'] === 1): ?>
                                    <span class="badge bg-dark text-white ms-1"><i class="fa-solid fa-lock me-1"></i>Locked</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <small class="text-muted d-block"><?= View::e($sub['lead_comment'] ?: ($sub['admin_comment'] ?: ($sub['rejection_reason'] ?: '-'))) ?></small>
                            </td>
                            <td class="text-end">
                                <div class="d-inline-flex flex-wrap gap-1 justify-content-end">
                                    <?php if (in_array($sub['workflow_status'], ['SUBMITTED', 'LEAD_TEACHER_REVIEW', 'ADMIN_REVIEW'], true)): ?>
                                        <form method="POST" action="<?= View::url('/admin/academic/approvals/transition') ?>" class="d-inline">
                                            <?= View::csrfField() ?>
                                            <input type="hidden" name="submission_id" value="<?= (int)$sub['id'] ?>">
                                            <input type="hidden" name="action" value="admin_approve">
                                            <button type="submit" class="btn btn-sm btn-primary-green"><i class="fa-solid fa-check me-1"></i> Approve</button>
                                        </form>
                                        <button type="button" class="btn btn-sm btn-outline-warning text-dark" onclick="openDecisionModal(<?= (int)$sub['id'] ?>, 'return')">Return</button>
                                        <button type="button" class="btn btn-sm btn-outline-danger" onclick="openDecisionModal(<?= (int)$sub['id'] ?>, 'reject')">Reject</button>
                                    <?php elseif ($sub['workflow_status'] === 'APPROVED' && (int)$sub['is_locked'] === 0): ?>
                                        <form method="POST" action="<?= View::url('/admin/academic/approvals/transition') ?>" class="d-inline">
                                            <?= View::csrfField() ?>
                                            <input type="hidden" name="submission_id" value="<?= (int)$sub['id'] ?>">
                                            <input type="hidden" name="action" value="lock">
                                            <button type="submit" class="btn btn-sm btn-dark"><i class="fa-solid fa-lock me-1"></i> Lock Approved Results</button>
                                        </form>
                                    <?php elseif ((int)$sub['is_locked'] === 1): ?>
                                        <span class="text-success small fw-semibold"><i class="fa-solid fa-shield-halved me-1"></i>Locked &amp; Protected</span>
                                    <?php endif; ?>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Locked Result Correction Requests -->
<div class="card-modern overflow-hidden">
    <div class="p-3 px-4 border-bottom bg-white">
        <h6 class="fw-bold mb-0 text-dark"><i class="fa-solid fa-pen-to-square text-warning me-2"></i>Locked Result Correction Requests (<?= count($corrections) ?>)</h6>
    </div>
    <div class="table-responsive">
        <table class="table table-modern">
            <thead>
                <tr>
                    <th>Request</th>
                    <th>Student &amp; Subject</th>
                    <th>Component</th>
                    <th>Score Change</th>
                    <th>Reason</th>
                    <th>Status</th>
                    <th class="text-end">Action</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($corrections)): ?>
                    <tr><td colspan="7" class="text-center py-4 text-muted">No score correction requests submitted.</td></tr>
                <?php else: ?>
                    <?php foreach ($corrections as $cr): ?>
                        <tr>
                            <td class="font-monospace small fw-bold"><?= View::e($cr['request_code']) ?></td>
                            <td>
                                <div class="fw-semibold"><?= View::e($cr['student_first'] . ' ' . $cr['student_last']) ?></div>
                                <small class="text-muted"><?= View::e($cr['class_name'] . ' • ' . $cr['subject_name']) ?></small>
                            </td>
                            <td><?= View::e($cr['component_name']) ?></td>
                            <td>
                                <span class="badge bg-light text-muted border text-decoration-line-through"><?= $cr['original_raw_score'] ?></span>
                                &rarr;
                                <span class="badge bg-warning text-dark fw-bold"><?= $cr['requested_raw_score'] ?></span>
                            </td>
                            <td><small><?= View::e($cr['reason']) ?></small></td>
                            <td><span class="badge bg-light text-dark border"><?= View::e($cr['status']) ?></span></td>
                            <td class="text-end">
                                <?php if (in_array($cr['status'], ['PENDING_LEAD', 'PENDING_ADMIN'], true)): ?>
                                    <form method="POST" action="<?= View::url('/admin/academic/approvals/correction') ?>" class="d-inline">
                                        <?= View::csrfField() ?>
                                        <input type="hidden" name="request_id" value="<?= (int)$cr['id'] ?>">
                                        <input type="hidden" name="decision" value="admin_approve">
                                        <button type="submit" class="btn btn-sm btn-primary-green" onclick="return confirm('Approve score change and preserve original value in audit history?');">Approve Change</button>
                                    </form>
                                    <form method="POST" action="<?= View::url('/admin/academic/approvals/correction') ?>" class="d-inline">
                                        <?= View::csrfField() ?>
                                        <input type="hidden" name="request_id" value="<?= (int)$cr['id'] ?>">
                                        <input type="hidden" name="decision" value="reject">
                                        <button type="submit" class="btn btn-sm btn-outline-danger">Reject</button>
                                    </form>
                                <?php else: ?>
                                    <span class="text-muted small">Processed</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Modal: Return / Reject Comment -->
<div class="modal fade" id="decisionModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4">
            <form method="POST" action="<?= View::url('/admin/academic/approvals/transition') ?>">
                <?= View::csrfField() ?>
                <input type="hidden" name="submission_id" id="decSubId">
                <input type="hidden" name="action" id="decAction">
                <div class="modal-header border-0 pt-4 px-4">
                    <h5 class="fw-bold mb-0 text-dark" id="decModalTitle">Provide Feedback</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body p-4">
                    <label class="form-label fw-semibold">Reason / Correction Instructions *</label>
                    <textarea name="comment" class="form-control" rows="3" required placeholder="Explain clearly what needs to be corrected..."></textarea>
                </div>
                <div class="modal-footer border-0 px-4 pb-4">
                    <button type="button" class="btn btn-light border" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-danger px-4">Confirm</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function openDecisionModal(subId, action) {
    document.getElementById('decSubId').value = subId;
    document.getElementById('decAction').value = action;
    document.getElementById('decModalTitle').textContent = action === 'return' ? 'Return Results for Correction' : 'Reject Submitted Results';
    new bootstrap.Modal(document.getElementById('decisionModal')).show();
}
</script>
