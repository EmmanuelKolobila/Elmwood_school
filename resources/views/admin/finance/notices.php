<?php
use App\Helpers\Money;
use App\Helpers\View;
?>
<div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">
    <div>
        <h3 class="fw-bold mb-1" style="color: var(--eis-primary);">
            <i class="fa-solid fa-bell-concierge me-2"></i>Fee Notices &amp; Reminders
        </h3>
        <p class="text-muted small mb-0">Dispatch fee announcements, deadline reminders, and overdue notices directly to parent portals</p>
    </div>
    <button type="button" class="btn btn-primary-green btn-sm" data-bs-toggle="modal" data-bs-target="#sendNoticeModal">
        <i class="fa-solid fa-paper-plane me-1"></i> Send Fee Notice / Reminder
    </button>
</div>

<div class="card-modern overflow-hidden">
    <div class="p-3 px-4 border-bottom bg-white">
        <h6 class="fw-bold mb-0" style="color: var(--eis-primary);">Notification Delivery History</h6>
    </div>
    <div class="table-responsive">
        <table class="table table-modern">
            <thead>
                <tr>
                    <th>Notice Ref &amp; Title</th>
                    <th>Category</th>
                    <th>Fee / Amount</th>
                    <th>Target Recipients</th>
                    <th>Date Sent</th>
                    <th>Read Status</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($history)): ?>
                    <tr><td colspan="6" class="text-center py-5 text-muted">No fee notices sent yet.</td></tr>
                <?php else: ?>
                    <?php foreach ($history as $h): ?>
                        <tr>
                            <td>
                                <div class="fw-bold text-dark"><?= View::e($h['title']) ?></div>
                                <small class="text-muted font-monospace"><?= View::e($h['notice_ref']) ?></small>
                                <div class="small text-muted mt-1"><?= View::e(mb_strimwidth($h['message'], 0, 90, '...')) ?></div>
                            </td>
                            <td><span class="badge-accent"><?= View::e($h['notice_category']) ?></span></td>
                            <td>
                                <div><?= View::e($h['fee_name'] ?: '-') ?></div>
                                <?php if ($h['amount'] !== null): ?>
                                    <small class="fw-semibold"><?= Money::format($h['amount']) ?></small>
                                <?php endif; ?>
                            </td>
                            <td>
                                <span class="badge bg-light text-dark border"><?= View::e($h['target_type']) ?></span>
                                <small class="d-block text-muted"><?= (int)$h['recipient_count'] ?> parent(s)</small>
                            </td>
                            <td><small><?= View::formatDateTime($h['sent_at']) ?></small></td>
                            <td>
                                <span class="fw-semibold text-success"><?= (int)$h['read_count'] ?></span> / <?= (int)$h['recipient_count'] ?> read
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Send Notice Modal -->
<div class="modal fade" id="sendNoticeModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 shadow rounded-4">
            <form method="POST" action="<?= View::url('/admin/finance/notices/send') ?>">
                <?= View::csrfField() ?>
                <div class="modal-header border-0 pt-4 px-4">
                    <h5 class="modal-title fw-bold" style="color: var(--eis-primary);">Send Fee Notice / Reminder</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body p-4">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Notice Type *</label>
                            <select name="notice_category" class="form-select" required>
                                <?php foreach ($categories as $cat): ?>
                                    <option value="<?= View::e($cat) ?>"><?= View::e($cat) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Target Recipients *</label>
                            <select name="target_type" class="form-select" onchange="toggleNoticeTarget(this.value)" required>
                                <option value="All Parents">All Parents</option>
                                <option value="Outstanding Balances">Parents with Outstanding Balances</option>
                                <option value="Overdue Payments">Parents with Overdue Payments</option>
                                <option value="Department">Selected Department</option>
                                <option value="Class">Selected Class</option>
                                <option value="Selected Students">Parents of Selected Students</option>
                            </select>
                        </div>
                        <div class="col-md-6 notice-target d-none" id="ntDept">
                            <label class="form-label">Department</label>
                            <select name="department_id" class="form-select">
                                <?php foreach ($departments as $d): ?>
                                    <option value="<?= (int)$d['id'] ?>"><?= View::e($d['name']) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-6 notice-target d-none" id="ntClass">
                            <label class="form-label">Class</label>
                            <select name="class_id" class="form-select">
                                <?php foreach ($classes as $c): ?>
                                    <option value="<?= (int)$c['id'] ?>"><?= View::e($c['name']) ?> (<?= View::e($c['nickname']) ?>)</option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-12 notice-target d-none" id="ntStudents">
                            <label class="form-label">Select Students</label>
                            <select name="student_ids[]" class="form-select" multiple size="4">
                                <?php foreach ($students as $st): ?>
                                    <option value="<?= (int)$st['id'] ?>"><?= View::e($st['student_id'] . ' - ' . $st['first_name'] . ' ' . $st['last_name']) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Academic Year</label>
                            <select name="academic_year_id" class="form-select">
                                <?php foreach ($years as $y): ?>
                                    <option value="<?= (int)$y['id'] ?>" <?= (int)$y['id'] === $yearId ? 'selected' : '' ?>><?= View::e($y['name']) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Term</label>
                            <select name="term_id" class="form-select">
                                <?php foreach ($terms as $t): ?>
                                    <option value="<?= (int)$t['id'] ?>" <?= (int)$t['id'] === $termId ? 'selected' : '' ?>><?= View::e($t['name']) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Related Fee (Optional)</label>
                            <select name="fee_definition_id" class="form-select">
                                <option value="">-- General / None --</option>
                                <?php foreach ($fees as $f): ?>
                                    <option value="<?= (int)$f['id'] ?>"><?= View::e($f['fee_name']) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-8">
                            <label class="form-label">Notice Title *</label>
                            <input type="text" name="title" class="form-control" placeholder="e.g. Term 1 Fee Payment Deadline Reminder" required>
                        </div>
                        <div class="col-md-2">
                            <label class="form-label">Amount</label>
                            <input type="number" step="0.01" name="amount" class="form-control" placeholder="0.00">
                        </div>
                        <div class="col-md-2">
                            <label class="form-label">Due Date</label>
                            <input type="date" name="due_date" class="form-control">
                        </div>
                        <div class="col-12">
                            <label class="form-label">Message *</label>
                            <textarea name="message" class="form-control" rows="3" required placeholder="Write clear payment reminder or fee notice details..."></textarea>
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-0 px-4 pb-4">
                    <button type="button" class="btn btn-light border" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary-green"><i class="fa-solid fa-paper-plane me-1"></i> Send Notice</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function toggleNoticeTarget(val) {
    document.querySelectorAll('.notice-target').forEach(el => el.classList.add('d-none'));
    if (val === 'Department') document.getElementById('ntDept').classList.remove('d-none');
    if (val === 'Class') document.getElementById('ntClass').classList.remove('d-none');
    if (val === 'Selected Students') document.getElementById('ntStudents').classList.remove('d-none');
}
</script>
