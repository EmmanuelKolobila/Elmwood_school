<?php
use App\Helpers\Money;
use App\Helpers\View;
?>
<div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">
    <div>
        <h3 class="fw-bold mb-1" style="color: var(--eis-primary);">
            <i class="fa-solid fa-users me-2"></i>Assigned Students: <?= View::e($fee['fee_name']) ?>
        </h3>
        <p class="text-muted small mb-0">
            Code: <code><?= View::e($fee['fee_code']) ?></code> &bull; Category: <strong><?= View::e($fee['fee_category']) ?></strong> &bull;
            Amount: <strong><?= Money::format($fee['amount']) ?></strong> &bull; Status: <?php View::component('finance_status_badge', ['status' => $fee['status']]); ?>
        </p>
    </div>
    <a href="<?= View::url($fee['fee_scope'] === 'Additional' ? '/admin/finance/additional-fees' : '/admin/finance/academic-fees') ?>" class="btn btn-light border btn-sm">
        <i class="fa-solid fa-arrow-left me-1"></i> Back to Fees
    </a>
</div>

<?php if (!empty($unassigned) && $fee['status'] === 'Active'): ?>
<div class="card-modern p-4 mb-4">
    <h6 class="fw-bold mb-3" style="color: var(--eis-primary);">Assign Additional Students to This Fee</h6>
    <form method="POST" action="<?= View::url('/admin/finance/fees/' . (int)$fee['id'] . '/assign') ?>" class="row g-3 align-items-end">
        <?= View::csrfField() ?>
        <div class="col-md-7">
            <label class="form-label small">Select Unassigned Active Students (Hold Ctrl/Cmd to select multiple)</label>
            <select name="student_ids[]" class="form-select" multiple size="4" required>
                <?php foreach ($unassigned as $u): ?>
                    <option value="<?= (int)$u['id'] ?>"><?= View::e($u['student_id'] . ' - ' . $u['first_name'] . ' ' . $u['last_name'] . ' (' . $u['class_name'] . ')') ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-3">
            <div class="form-check mb-3">
                <input class="form-check-input" type="checkbox" name="notify_parents" value="1" id="notifyAddCheck" checked>
                <label class="form-check-label small" for="notifyAddCheck">Notify affected parents</label>
            </div>
            <button type="submit" class="btn btn-primary-green btn-sm w-100">
                <i class="fa-solid fa-user-plus me-1"></i> Assign Selected Students
            </button>
        </div>
    </form>
</div>
<?php endif; ?>

<div class="card-modern overflow-hidden">
    <div class="p-3 px-4 border-bottom bg-white d-flex justify-content-between align-items-center">
        <h6 class="fw-bold mb-0" style="color: var(--eis-primary);">Assigned Student Obligations (<?= count($assigned) ?>)</h6>
    </div>
    <div class="table-responsive">
        <table class="table table-modern">
            <thead>
                <tr>
                    <th>Student ID</th>
                    <th>Student Name</th>
                    <th>Class &amp; Dept</th>
                    <th>Assigned</th>
                    <th>Paid</th>
                    <th>Balance</th>
                    <th>Status</th>
                    <th class="text-end">Account</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($assigned)): ?>
                    <tr><td colspan="8" class="text-center py-4 text-muted">No students assigned to this fee yet.</td></tr>
                <?php else: ?>
                    <?php foreach ($assigned as $a): ?>
                        <tr>
                            <td class="font-monospace fw-semibold"><?= View::e($a['student_code']) ?></td>
                            <td class="fw-semibold"><?= View::e($a['first_name'] . ' ' . $a['last_name']) ?></td>
                            <td>
                                <div><?= View::e($a['class_name']) ?></div>
                                <small class="text-muted"><?= View::e($a['department_name']) ?></small>
                            </td>
                            <td><?= Money::format($a['assigned_amount']) ?></td>
                            <td class="text-success fw-semibold"><?= Money::format($a['paid_amount']) ?></td>
                            <td class="text-danger fw-bold"><?= Money::format($a['balance']) ?></td>
                            <td><?php View::component('finance_status_badge', ['status' => $a['status']]); ?></td>
                            <td class="text-end">
                                <a href="<?= View::url('/admin/finance/accounts/' . (int)$a['student_id']) ?>" class="btn btn-sm btn-outline-green">View Account</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
