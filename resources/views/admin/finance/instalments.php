<?php
use App\Helpers\Money;
use App\Helpers\View;
?>
<div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">
    <div>
        <h3 class="fw-bold mb-1" style="color: var(--eis-primary);">
            <i class="fa-solid fa-calendar-check me-2"></i>Instalment Management
        </h3>
        <p class="text-muted small mb-0">Define structured instalment schedules for fees and monitor paid, outstanding &amp; overdue instalments</p>
    </div>
    <button type="button" class="btn btn-primary-green btn-sm" data-bs-toggle="modal" data-bs-target="#instScheduleModal">
        <i class="fa-solid fa-plus me-1"></i> Configure Fee Instalments
    </button>
</div>

<!-- Fee Instalment Configurations -->
<div class="card-modern p-4 mb-4">
    <h6 class="fw-bold mb-3" style="color: var(--eis-primary);">Fee Instalment Schedules</h6>
    <div class="row g-3">
        <?php foreach ($fees as $f): ?>
            <div class="col-md-6">
                <div class="p-3 rounded-3 border bg-light h-100">
                    <div class="d-flex justify-content-between align-items-start mb-2">
                        <div>
                            <div class="fw-bold text-dark"><?= View::e($f['fee_name']) ?></div>
                            <small class="text-muted">Total Fee: <strong><?= Money::format($f['amount']) ?></strong></small>
                        </div>
                        <form method="POST" action="<?= View::url('/admin/finance/instalments/toggle/' . (int)$f['id']) ?>">
                            <?= View::csrfField() ?>
                            <input type="hidden" name="enabled" value="<?= (int)$f['is_instalment_enabled'] === 1 ? '0' : '1' ?>">
                            <button type="submit" class="btn btn-sm <?= (int)$f['is_instalment_enabled'] === 1 ? 'btn-success' : 'btn-outline-secondary' ?>">
                                <?= (int)$f['is_instalment_enabled'] === 1 ? 'Enabled' : 'Disabled' ?>
                            </button>
                        </form>
                    </div>
                    <?php if (empty($f['instalments'])): ?>
                        <small class="text-muted">No instalment schedule configured.</small>
                    <?php else: ?>
                        <ul class="list-group list-group-flush small rounded-3">
                            <?php foreach ($f['instalments'] as $inst): ?>
                                <li class="list-group-item d-flex justify-content-between align-items-center bg-white">
                                    <span><?= View::e($inst['title']) ?> <small class="text-muted">(Due <?= View::formatDate($inst['due_date']) ?>)</small></span>
                                    <strong><?= Money::format($inst['amount']) ?></strong>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    <?php endif; ?>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>

<!-- Student Instalment Tracking -->
<div class="card-modern overflow-hidden">
    <div class="p-3 px-4 border-bottom bg-white d-flex flex-wrap justify-content-between align-items-center gap-2">
        <h6 class="fw-bold mb-0" style="color: var(--eis-primary);">Student Instalment Tracker</h6>
        <div class="d-flex gap-1">
            <?php foreach (['' => 'All', 'Paid' => 'Paid', 'Partially Paid' => 'Partial', 'Pending' => 'Outstanding', 'Overdue' => 'Overdue'] as $val => $lbl): ?>
                <a href="<?= View::url('/admin/finance/instalments?status=' . urlencode($val)) ?>" class="btn btn-sm <?= $statusFilter === $val ? 'btn-primary-green' : 'btn-light border' ?>"><?= $lbl ?></a>
            <?php endforeach; ?>
        </div>
    </div>
    <div class="table-responsive">
        <table class="table table-modern">
            <thead>
                <tr>
                    <th>Student</th>
                    <th>Fee &amp; Instalment</th>
                    <th>Due Date</th>
                    <th>Amount Due</th>
                    <th>Paid</th>
                    <th>Balance</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($studentInstalments)): ?>
                    <tr><td colspan="7" class="text-center py-4 text-muted">No student instalment records found.</td></tr>
                <?php else: ?>
                    <?php foreach ($studentInstalments as $si): ?>
                        <tr>
                            <td>
                                <div class="fw-semibold"><?= View::e($si['first_name'] . ' ' . $si['last_name']) ?></div>
                                <small class="text-muted"><?= View::e($si['student_code'] . ' &bull; ' . $si['class_name']) ?></small>
                            </td>
                            <td>
                                <div class="fw-semibold small"><?= View::e($si['fee_name']) ?></div>
                                <small class="text-muted"><?= View::e($si['instalment_title']) ?></small>
                            </td>
                            <td><?= View::formatDate($si['due_date']) ?></td>
                            <td><?= Money::format($si['amount_due']) ?></td>
                            <td class="text-success fw-semibold"><?= Money::format($si['amount_paid']) ?></td>
                            <td class="text-danger fw-bold"><?= Money::format($si['balance']) ?></td>
                            <td><?php View::component('finance_status_badge', ['status' => $si['status']]); ?></td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Configure Instalments Modal -->
<div class="modal fade" id="instScheduleModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 shadow rounded-4">
            <form method="POST" action="<?= View::url('/admin/finance/instalments/save') ?>">
                <?= View::csrfField() ?>
                <div class="modal-header border-0 pt-4 px-4">
                    <h5 class="modal-title fw-bold" style="color: var(--eis-primary);">Define Fee Instalment Schedule</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Select Fee *</label>
                        <select name="fee_definition_id" class="form-select" required>
                            <?php foreach ($fees as $f): ?>
                                <option value="<?= (int)$f['id'] ?>"><?= View::e($f['fee_name']) ?> (<?= Money::format($f['amount']) ?>)</option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div id="instRows">
                        <?php for ($k = 1; $k <= 3; $k++): ?>
                        <div class="row g-2 mb-2 inst-row">
                            <div class="col-md-5">
                                <input type="text" name="inst_title[]" class="form-control form-control-sm" value="Instalment <?= $k ?>" placeholder="Title">
                            </div>
                            <div class="col-md-3">
                                <input type="number" step="0.01" min="0" name="inst_amount[]" class="form-control form-control-sm" placeholder="Amount (GH₵)">
                            </div>
                            <div class="col-md-4">
                                <input type="date" name="inst_due_date[]" class="form-control form-control-sm" value="<?= date('Y-m-d', strtotime('+' . ($k * 30) . ' days')) ?>">
                            </div>
                        </div>
                        <?php endfor; ?>
                    </div>
                    <button type="button" class="btn btn-sm btn-outline-green mt-2" onclick="addInstRow()">+ Add Instalment Row</button>
                    <div class="form-check mt-3">
                        <input class="form-check-input" type="checkbox" name="allow_exceed" value="1" id="allowExceedCheck">
                        <label class="form-check-label small text-muted" for="allowExceedCheck">Explicitly allow total instalments to exceed assigned fee amount</label>
                    </div>
                </div>
                <div class="modal-footer border-0 px-4 pb-4">
                    <button type="button" class="btn btn-light border" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary-green">Save Schedule</button>
                </div>
            </form>
        </div>
    </div>
</div>
<script>
function addInstRow() {
    const container = document.getElementById('instRows');
    const count = container.querySelectorAll('.inst-row').length + 1;
    const div = document.createElement('div');
    div.className = 'row g-2 mb-2 inst-row';
    div.innerHTML = '<div class="col-md-5"><input type="text" name="inst_title[]" class="form-control form-control-sm" value="Instalment ' + count + '"></div>' +
        '<div class="col-md-3"><input type="number" step="0.01" min="0" name="inst_amount[]" class="form-control form-control-sm" placeholder="Amount (GH₵)"></div>' +
        '<div class="col-md-4"><input type="date" name="inst_due_date[]" class="form-control form-control-sm"></div>';
    container.appendChild(div);
}
</script>
