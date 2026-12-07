<?php
use App\Helpers\Money;
use App\Helpers\Session;
use App\Helpers\View;

$isAdditional = ($feeScope ?? 'Academic') === 'Additional';
$pageTitle = $isAdditional ? 'Additional Fees Management' : 'Academic Fees Management';
$pageIcon = $isAdditional ? 'fa-layer-group' : 'fa-graduation-cap';
$currentRoute = $isAdditional ? '/admin/finance/additional-fees' : '/admin/finance/academic-fees';
?>
<div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">
    <div>
        <h3 class="fw-bold mb-1" style="color: var(--eis-primary);">
            <i class="fa-solid <?= $pageIcon ?> me-2"></i><?= View::e($pageTitle) ?>
        </h3>
        <p class="text-muted small mb-0">
            <?= $isAdditional
                ? 'Create and manage examination, sports, excursion, uniform, textbook &amp; special activity charges separately from core tuition.'
                : 'Define, assign, activate, and manage core academic fees per year, term, department, class, or individual student.' ?>
        </p>
    </div>
    <div class="d-flex gap-2">
        <button type="button" class="btn btn-primary-green btn-sm" data-bs-toggle="modal" data-bs-target="#createFeeModal">
            <i class="fa-solid fa-plus me-1"></i> Create <?= View::e($feeScope) ?> Fee
        </button>
        <a href="<?= View::url('/admin/finance') ?>" class="btn btn-light border btn-sm">
            <i class="fa-solid fa-arrow-left me-1"></i> Overview
        </a>
    </div>
</div>

<!-- Filters -->
<form method="GET" action="<?= View::url($currentRoute) ?>" class="card-modern p-3 mb-4">
    <div class="row g-2 align-items-end">
        <div class="col-md-3 col-6">
            <label class="form-label small fw-semibold mb-1">Academic Year</label>
            <select name="academic_year_id" class="form-select form-select-sm">
                <?php foreach ($years as $y): ?>
                    <option value="<?= (int)$y['id'] ?>" <?= (int)$y['id'] === $yearId ? 'selected' : '' ?>><?= View::e($y['name']) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-2 col-6">
            <label class="form-label small fw-semibold mb-1">Term</label>
            <select name="term_id" class="form-select form-select-sm">
                <?php foreach ($terms as $t): ?>
                    <option value="<?= (int)$t['id'] ?>" <?= (int)$t['id'] === $termId ? 'selected' : '' ?>><?= View::e($t['name']) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-2 col-6">
            <label class="form-label small fw-semibold mb-1">Status</label>
            <select name="status" class="form-select form-select-sm">
                <option value="">All Statuses</option>
                <?php foreach (['Draft','Active','Inactive','Archived'] as $st): ?>
                    <option value="<?= $st ?>" <?= $statusFilter === $st ? 'selected' : '' ?>><?= $st ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-3 col-6">
            <label class="form-label small fw-semibold mb-1">Search</label>
            <input type="text" name="search" value="<?= View::e($search) ?>" class="form-control form-control-sm" placeholder="Fee name, code, category...">
        </div>
        <div class="col-md-2 d-flex gap-2">
            <button type="submit" class="btn btn-primary-green btn-sm w-100">Filter</button>
            <a href="<?= View::url($currentRoute) ?>" class="btn btn-light border btn-sm">Reset</a>
        </div>
    </div>
</form>

<!-- Fees Table -->
<div class="card-modern overflow-hidden">
    <div class="table-responsive">
        <table class="table table-modern">
            <thead>
                <tr>
                    <th>Fee Name &amp; Code</th>
                    <th>Category</th>
                    <th>Scope / Target</th>
                    <th>Amount</th>
                    <th>Due / Deadline</th>
                    <th>Assigned / Collected</th>
                    <th>Status</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($fees)): ?>
                    <tr><td colspan="8" class="text-center py-5 text-muted">No <?= strtolower($feeScope) ?> fees found for the selected filter.</td></tr>
                <?php else: ?>
                    <?php foreach ($fees as $f): ?>
                        <tr>
                            <td>
                                <div class="fw-bold text-dark"><?= View::e($f['fee_name']) ?></div>
                                <small class="text-muted font-monospace"><?= View::e($f['fee_code']) ?> &bull; <?= View::e($f['term_name']) ?></small>
                            </td>
                            <td><span class="badge-accent"><?= View::e($f['fee_category']) ?></span></td>
                            <td>
                                <div class="small fw-semibold"><?= View::e($f['target_scope']) ?></div>
                                <?php if (!empty($f['class_name'])): ?>
                                    <small class="text-muted"><?= View::e($f['class_name']) ?> (<?= View::e($f['class_nickname']) ?>)</small>
                                <?php elseif (!empty($f['department_name'])): ?>
                                    <small class="text-muted"><?= View::e($f['department_name']) ?></small>
                                <?php endif; ?>
                            </td>
                            <td>
                                <strong class="text-dark"><?= Money::format($f['amount']) ?></strong>
                                <div class="text-muted" style="font-size: 0.72rem;">
                                    <?= View::e($f['payment_type']) ?> &bull; <?= (int)$f['allow_partial_payment'] === 1 ? 'Partial OK' : 'Full Only' ?>
                                </div>
                            </td>
                            <td>
                                <small class="d-block">Due: <?= View::formatDate($f['payment_due_date']) ?></small>
                                <small class="text-danger">Deadline: <?= View::formatDate($f['payment_deadline']) ?></small>
                            </td>
                            <td>
                                <div class="small fw-semibold"><?= (int)$f['assigned_count'] ?> students</div>
                                <small class="text-success">Paid: <?= Money::format($f['total_collected']) ?></small>
                            </td>
                            <td>
                                <?php View::component('finance_status_badge', ['status' => $f['status']]); ?>
                                <?php if ((int)$f['is_financially_finalised'] === 1): ?>
                                    <span class="badge bg-light text-muted border d-block mt-1" style="font-size: 0.68rem;">Finalised</span>
                                <?php endif; ?>
                            </td>
                            <td class="text-end">
                                <div class="d-flex flex-wrap gap-1 justify-content-end">
                                    <a href="<?= View::url('/admin/finance/fees/' . (int)$f['id'] . '/students') ?>" class="btn btn-sm btn-light border" title="View Assigned Students">
                                        <i class="fa-solid fa-users"></i>
                                    </a>
                                    <?php if ((int)$f['is_financially_finalised'] === 0): ?>
                                        <button type="button" class="btn btn-sm btn-outline-secondary" data-bs-toggle="modal" data-bs-target="#editFeeModal-<?= (int)$f['id'] ?>" title="Edit Fee">
                                            <i class="fa-solid fa-pen"></i>
                                        </button>
                                    <?php endif; ?>
                                    <?php if ($f['status'] !== 'Active'): ?>
                                        <form method="POST" action="<?= View::url('/admin/finance/fees/status/' . (int)$f['id']) ?>" class="d-inline" data-confirm="Activate this fee and assign obligations to applicable students?">
                                            <?= View::csrfField() ?>
                                            <input type="hidden" name="status" value="Active">
                                            <input type="hidden" name="notify_parents" value="1">
                                            <button type="submit" class="btn btn-sm btn-success" title="Activate &amp; Assign">
                                                <i class="fa-solid fa-bolt"></i> Activate
                                            </button>
                                        </form>
                                    <?php else: ?>
                                        <form method="POST" action="<?= View::url('/admin/finance/fees/status/' . (int)$f['id']) ?>" class="d-inline" data-confirm="Deactivate this fee?">
                                            <?= View::csrfField() ?>
                                            <input type="hidden" name="status" value="Inactive">
                                            <button type="submit" class="btn btn-sm btn-outline-warning" title="Deactivate">
                                                <i class="fa-solid fa-pause"></i>
                                            </button>
                                        </form>
                                    <?php endif; ?>
                                    <?php if ($f['status'] !== 'Archived'): ?>
                                        <form method="POST" action="<?= View::url('/admin/finance/fees/status/' . (int)$f['id']) ?>" class="d-inline" data-confirm="Archive this fee? Historical payment records will remain intact.">
                                            <?= View::csrfField() ?>
                                            <input type="hidden" name="status" value="Archived">
                                            <button type="submit" class="btn btn-sm btn-outline-secondary" title="Archive">
                                                <i class="fa-solid fa-box-archive"></i>
                                            </button>
                                        </form>
                                    <?php endif; ?>
                                </div>
                            </td>
                        </tr>

                        <?php if ((int)$f['is_financially_finalised'] === 0): ?>
                        <!-- Edit Modal -->
                        <div class="modal fade" id="editFeeModal-<?= (int)$f['id'] ?>" tabindex="-1" aria-hidden="true">
                            <div class="modal-dialog modal-lg modal-dialog-centered">
                                <div class="modal-content border-0 shadow rounded-4">
                                    <form method="POST" action="<?= View::url('/admin/finance/fees/update/' . (int)$f['id']) ?>">
                                        <?= View::csrfField() ?>
                                        <div class="modal-header border-0 pt-4 px-4">
                                            <h5 class="modal-title fw-bold" style="color: var(--eis-primary);">Edit <?= View::e($feeScope) ?> Fee</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                        </div>
                                        <div class="modal-body p-4">
                                            <div class="row g-3">
                                                <div class="col-md-6">
                                                    <label class="form-label">Fee Name *</label>
                                                    <input type="text" name="fee_name" class="form-control" value="<?= View::e($f['fee_name']) ?>" required>
                                                </div>
                                                <div class="col-md-6">
                                                    <label class="form-label">Category *</label>
                                                    <select name="fee_category" class="form-select" required>
                                                        <?php foreach ($categories as $cat): ?>
                                                            <option value="<?= View::e($cat) ?>" <?= $f['fee_category'] === $cat ? 'selected' : '' ?>><?= View::e($cat) ?></option>
                                                        <?php endforeach; ?>
                                                    </select>
                                                </div>
                                                <div class="col-md-4">
                                                    <label class="form-label">Academic Year</label>
                                                    <select name="academic_year_id" class="form-select">
                                                        <?php foreach ($years as $y): ?>
                                                            <option value="<?= (int)$y['id'] ?>" <?= (int)$f['academic_year_id'] === (int)$y['id'] ? 'selected' : '' ?>><?= View::e($y['name']) ?></option>
                                                        <?php endforeach; ?>
                                                    </select>
                                                </div>
                                                <div class="col-md-4">
                                                    <label class="form-label">Term</label>
                                                    <select name="term_id" class="form-select">
                                                        <?php foreach ($terms as $t): ?>
                                                            <option value="<?= (int)$t['id'] ?>" <?= (int)$f['term_id'] === (int)$t['id'] ? 'selected' : '' ?>><?= View::e($t['name']) ?></option>
                                                        <?php endforeach; ?>
                                                    </select>
                                                </div>
                                                <div class="col-md-4">
                                                    <label class="form-label">Amount (GH&#8373;) *</label>
                                                    <input type="number" step="0.01" min="0.01" name="amount" class="form-control" value="<?= View::e($f['amount']) ?>" required>
                                                </div>
                                                <div class="col-md-4">
                                                    <label class="form-label">Payment Due Date *</label>
                                                    <input type="date" name="payment_due_date" class="form-control" value="<?= View::e($f['payment_due_date']) ?>" required>
                                                </div>
                                                <div class="col-md-4">
                                                    <label class="form-label">Payment Deadline *</label>
                                                    <input type="date" name="payment_deadline" class="form-control" value="<?= View::e($f['payment_deadline']) ?>" required>
                                                </div>
                                                <div class="col-md-4">
                                                    <label class="form-label">Allow Partial Payments?</label>
                                                    <select name="allow_partial_payment" class="form-select">
                                                        <option value="1" <?= (int)$f['allow_partial_payment'] === 1 ? 'selected' : '' ?>>Yes</option>
                                                        <option value="0" <?= (int)$f['allow_partial_payment'] === 0 ? 'selected' : '' ?>>No</option>
                                                    </select>
                                                </div>
                                                <div class="col-12">
                                                    <label class="form-label">Description</label>
                                                    <textarea name="description" class="form-control" rows="2"><?= View::e($f['description']) ?></textarea>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="modal-footer border-0 px-4 pb-4">
                                            <button type="button" class="btn btn-light border" data-bs-dismiss="modal">Cancel</button>
                                            <button type="submit" class="btn btn-primary-green">Save Changes</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                        <?php endif; ?>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Create Fee Modal -->
<div class="modal fade" id="createFeeModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 shadow rounded-4">
            <form method="POST" action="<?= View::url('/admin/finance/fees/store') ?>">
                <?= View::csrfField() ?>
                <input type="hidden" name="fee_scope" value="<?= View::e($feeScope) ?>">
                <div class="modal-header border-0 pt-4 px-4">
                    <h5 class="modal-title fw-bold" style="color: var(--eis-primary);">Create New <?= View::e($feeScope) ?> Fee</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body p-4">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Fee Name <span class="text-danger">*</span></label>
                            <input type="text" name="fee_name" class="form-control" placeholder="<?= $isAdditional ? 'e.g. Term 1 Examination Fee' : 'e.g. Term 1 Primary Tuition Fee' ?>" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Fee Category <span class="text-danger">*</span></label>
                            <select name="fee_category" class="form-select" required>
                                <?php foreach ($categories as $cat): ?>
                                    <option value="<?= View::e($cat) ?>"><?= View::e($cat) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Academic Year <span class="text-danger">*</span></label>
                            <select name="academic_year_id" class="form-select" required>
                                <?php foreach ($years as $y): ?>
                                    <option value="<?= (int)$y['id'] ?>" <?= (int)$y['id'] === $yearId ? 'selected' : '' ?>><?= View::e($y['name']) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Term <span class="text-danger">*</span></label>
                            <select name="term_id" class="form-select" required>
                                <?php foreach ($terms as $t): ?>
                                    <option value="<?= (int)$t['id'] ?>" <?= (int)$t['id'] === $termId ? 'selected' : '' ?>><?= View::e($t['name']) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Amount (GH&#8373;) <span class="text-danger">*</span></label>
                            <input type="number" step="0.01" min="0.01" name="amount" class="form-control" placeholder="e.g. 2500.00" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Assign Target Scope <span class="text-danger">*</span></label>
                            <select name="target_scope" id="createTargetScope" class="form-select" onchange="toggleTargetFields(this.value)">
                                <option value="All Students">All Students</option>
                                <option value="Department">Selected Department</option>
                                <option value="Class">Selected Class</option>
                                <option value="Selected Students">Selected Students</option>
                                <option value="Individual">Individual Student</option>
                            </select>
                        </div>
                        <div class="col-md-4 target-field d-none" id="deptField">
                            <label class="form-label">Department</label>
                            <select name="department_id" class="form-select">
                                <option value="">-- Choose Department --</option>
                                <?php foreach ($departments as $d): ?>
                                    <option value="<?= (int)$d['id'] ?>"><?= View::e($d['name']) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-4 target-field d-none" id="classField">
                            <label class="form-label">Class</label>
                            <select name="class_id" class="form-select">
                                <option value="">-- Choose Class --</option>
                                <?php foreach ($classes as $c): ?>
                                    <option value="<?= (int)$c['id'] ?>"><?= View::e($c['name']) ?> (<?= View::e($c['nickname']) ?>)</option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-8 target-field d-none" id="studentsMultiField">
                            <label class="form-label">Select Students (Hold Ctrl/Cmd for multiple)</label>
                            <select name="selected_student_ids[]" class="form-select" multiple size="4">
                                <?php foreach ($students as $st): ?>
                                    <option value="<?= (int)$st['id'] ?>"><?= View::e($st['student_id'] . ' - ' . $st['first_name'] . ' ' . $st['last_name'] . ' (' . $st['class_name'] . ')') ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-4 target-field d-none" id="individualField">
                            <label class="form-label">Select Individual Student</label>
                            <select name="individual_student_id" class="form-select">
                                <option value="">-- Choose Student --</option>
                                <?php foreach ($students as $st): ?>
                                    <option value="<?= (int)$st['id'] ?>"><?= View::e($st['student_id'] . ' - ' . $st['first_name'] . ' ' . $st['last_name']) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Payment Due Date <span class="text-danger">*</span></label>
                            <input type="date" name="payment_due_date" class="form-control" value="<?= date('Y-m-d', strtotime('+14 days')) ?>" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Payment Deadline <span class="text-danger">*</span></label>
                            <input type="date" name="payment_deadline" class="form-control" value="<?= date('Y-m-d', strtotime('+30 days')) ?>" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Payment Type</label>
                            <select name="payment_type" class="form-select">
                                <option value="Termly">Termly</option>
                                <option value="One-Time">One-Time</option>
                                <option value="Annual">Annual</option>
                                <option value="Instalment-Eligible">Instalment-Eligible</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Allow Partial Payments?</label>
                            <select name="allow_partial_payment" class="form-select">
                                <option value="1">Yes</option>
                                <option value="0">No</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Fee Status</label>
                            <select name="status" class="form-select">
                                <option value="Active">Active (Assign &amp; Publish Immediately)</option>
                                <option value="Draft">Draft (Save Without Assigning)</option>
                                <option value="Inactive">Inactive</option>
                            </select>
                        </div>
                        <div class="col-md-4 d-flex align-items-end">
                            <div class="form-check mb-2">
                                <input class="form-check-input" type="checkbox" name="notify_parents" value="1" id="notifyParentsCheck" checked>
                                <label class="form-check-label small fw-semibold" for="notifyParentsCheck">Notify affected parents</label>
                            </div>
                        </div>
                        <div class="col-12">
                            <label class="form-label">Fee Description</label>
                            <textarea name="description" class="form-control" rows="2" placeholder="Describe what this fee covers..."></textarea>
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-0 px-4 pb-4">
                    <button type="button" class="btn btn-light border" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary-green"><i class="fa-solid fa-check me-1"></i> Save Fee</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function toggleTargetFields(scope) {
    document.querySelectorAll('.target-field').forEach(el => el.classList.add('d-none'));
    if (scope === 'Department') document.getElementById('deptField').classList.remove('d-none');
    if (scope === 'Class') document.getElementById('classField').classList.remove('d-none');
    if (scope === 'Selected Students') document.getElementById('studentsMultiField').classList.remove('d-none');
    if (scope === 'Individual') document.getElementById('individualField').classList.remove('d-none');
}
</script>
