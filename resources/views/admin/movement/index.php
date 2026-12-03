<?php
use App\Helpers\View;

$activeTab = $activeTab ?? 'dropoffs';
$preset = $preset ?? 'today';
?>
<div class="row align-items-center mb-4">
    <div class="col-md-7">
        <h2 class="h4 fw-bold mb-1" style="color: var(--eis-primary);">
            <i class="fa-solid fa-clock-rotate-left me-2"></i>Student Movement Records
        </h2>
        <p class="text-muted small mb-0">Permanent historical records for morning drop-offs, campus gate arrivals, and student handovers</p>
    </div>
    <div class="col-md-5 text-md-end mt-3 mt-md-0 d-flex gap-2 justify-content-md-end">
        <button type="button" class="btn btn-primary-eis shadow-sm" data-bs-toggle="modal" data-bs-target="#adminDropOffModal">
            <i class="fa-solid fa-user-check me-1"></i> Sign In Student (Drop-off)
        </button>
        <button onclick="window.print()" class="btn btn-outline-secondary">
            <i class="fa-solid fa-print me-1"></i> Print
        </button>
    </div>
</div>

<!-- KPI Summary Cards -->
<div class="row g-3 mb-4">
    <div class="col-6 col-md-3">
        <div class="card border-0 shadow-sm rounded-4 p-3 bg-white text-center h-100">
            <span class="text-muted small fw-semibold d-block">Today's Drop-offs</span>
            <h3 class="fw-bold mb-0 text-success"><?= (int)$todayDropOffCount ?></h3>
            <small class="text-muted" style="font-size: 0.72rem;">Morning Sign-ins</small>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card border-0 shadow-sm rounded-4 p-3 bg-white text-center h-100">
            <span class="text-muted small fw-semibold d-block">Today's Pickups</span>
            <h3 class="fw-bold mb-0 text-primary"><?= (int)($todayPickupStats['total'] ?? 0) ?></h3>
            <small class="text-muted" style="font-size: 0.72rem;">Total Pickup Requests</small>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card border-0 shadow-sm rounded-4 p-3 bg-white text-center h-100">
            <span class="text-muted small fw-semibold d-block">Approaching / Gate</span>
            <h3 class="fw-bold mb-0 text-warning"><?= (int)(($todayPickupStats['approaching'] ?? 0) + ($todayPickupStats['on_campus'] ?? 0)) ?></h3>
            <small class="text-muted" style="font-size: 0.72rem;">Radar Active</small>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card border-0 shadow-sm rounded-4 p-3 bg-white text-center h-100">
            <span class="text-muted small fw-semibold d-block">Handovers Completed</span>
            <h3 class="fw-bold mb-0 text-success"><?= (int)($todayPickupStats['completed'] ?? 0) ?></h3>
            <small class="text-muted" style="font-size: 0.72rem;">Safely Released</small>
        </div>
    </div>
</div>

<!-- Filter Bar Card -->
<div class="card border-0 shadow-sm rounded-4 bg-white p-3 mb-4">
    <form method="GET" action="<?= View::url('/admin/movement-records') ?>" class="row g-2 align-items-end">
        <input type="hidden" name="tab" value="<?= View::e($activeTab) ?>">

        <div class="col-md-3 col-sm-6">
            <label class="form-label small fw-semibold text-muted mb-1">Time Period</label>
            <select name="preset" class="form-select form-select-sm" onchange="toggleCustomDates(this.value)">
                <option value="today" <?= $preset === 'today' ? 'selected' : '' ?>>Today (<?= date('d M') ?>)</option>
                <option value="yesterday" <?= $preset === 'yesterday' ? 'selected' : '' ?>>Yesterday</option>
                <option value="this_week" <?= $preset === 'this_week' ? 'selected' : '' ?>>This Week</option>
                <option value="last_week" <?= $preset === 'last_week' ? 'selected' : '' ?>>Last Week</option>
                <option value="this_month" <?= $preset === 'this_month' ? 'selected' : '' ?>>This Month (<?= date('F Y') ?>)</option>
                <option value="last_month" <?= $preset === 'last_month' ? 'selected' : '' ?>>Last Month</option>
                <option value="current_year" <?= $preset === 'current_year' ? 'selected' : '' ?>>Academic Year <?= date('Y') ?></option>
                <option value="custom" <?= $preset === 'custom' ? 'selected' : '' ?>>Custom Date Range</option>
            </select>
        </div>

        <div id="custom-date-from" class="col-md-2 col-sm-6 <?= $preset === 'custom' ? '' : 'd-none' ?>">
            <label class="form-label small fw-semibold text-muted mb-1">From Date</label>
            <input type="date" name="date_from" value="<?= View::e($filterParams['date_from'] ?? '') ?>" class="form-select form-select-sm">
        </div>

        <div id="custom-date-to" class="col-md-2 col-sm-6 <?= $preset === 'custom' ? '' : 'd-none' ?>">
            <label class="form-label small fw-semibold text-muted mb-1">To Date</label>
            <input type="date" name="date_to" value="<?= View::e($filterParams['date_to'] ?? '') ?>" class="form-select form-select-sm">
        </div>

        <div class="col-md-2 col-sm-6">
            <label class="form-label small fw-semibold text-muted mb-1">Class</label>
            <select name="class_id" class="form-select form-select-sm">
                <option value="">All Classes</option>
                <?php foreach ($classes as $c): ?>
                    <option value="<?= $c['id'] ?>" <?= (!empty($filterParams['class_id']) && (int)$filterParams['class_id'] === (int)$c['id']) ? 'selected' : '' ?>>
                        <?= View::e($c['name']) ?> (<?= View::e($c['nickname'] ?: 'Class') ?>)
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="col-md-3 col-sm-6">
            <label class="form-label small fw-semibold text-muted mb-1">Search Student / Parent</label>
            <div class="input-group input-group-sm">
                <input type="text" name="search" class="form-control" placeholder="Name, Student ID, Code..." value="<?= View::e($filterParams['search'] ?? '') ?>">
                <button type="submit" class="btn btn-primary-eis">
                    <i class="fa-solid fa-magnifying-glass"></i>
                </button>
            </div>
        </div>

        <div class="col-auto">
            <a href="<?= View::url('/admin/movement-records?tab=' . $activeTab) ?>" class="btn btn-sm btn-light border" title="Reset Filters">
                <i class="fa-solid fa-arrows-rotate"></i>
            </a>
        </div>

        <div class="col-auto ms-auto">
            <?php if ($activeTab === 'dropoffs'): ?>
                <a href="<?= View::url('/admin/movement-records/export-dropoffs?' . http_build_query($_GET)) ?>" class="btn btn-sm btn-outline-success">
                    <i class="fa-solid fa-file-excel me-1"></i> Export Drop-offs (.CSV)
                </a>
            <?php else: ?>
                <a href="<?= View::url('/admin/movement-records/export-pickups?' . http_build_query($_GET)) ?>" class="btn btn-sm btn-outline-success">
                    <i class="fa-solid fa-file-excel me-1"></i> Export Pickups (.CSV)
                </a>
            <?php endif; ?>
        </div>
    </form>
</div>

<!-- Tabs Navigation -->
<ul class="nav nav-pills mb-3 gap-2" id="movementTabs" role="tablist">
    <li class="nav-item" role="presentation">
        <a class="nav-link rounded-pill px-4 <?= $activeTab === 'dropoffs' ? 'active' : 'bg-white border text-dark' ?>" 
           href="<?= View::url('/admin/movement-records?tab=dropoffs&preset=' . $preset . '&class_id=' . ($filterParams['class_id'] ?? '') . '&search=' . urlencode($filterParams['search'] ?? '')) ?>"
           style="<?= $activeTab === 'dropoffs' ? 'background: var(--eis-primary); color: white;' : '' ?>">
            <i class="fa-solid fa-sun me-2"></i>A. Drop-off History
            <span class="badge bg-light text-dark ms-2"><?= (int)$totalDropOffs ?></span>
        </a>
    </li>
    <li class="nav-item" role="presentation">
        <a class="nav-link rounded-pill px-4 <?= $activeTab === 'pickups' ? 'active' : 'bg-white border text-dark' ?>" 
           href="<?= View::url('/admin/movement-records?tab=pickups&preset=' . $preset . '&class_id=' . ($filterParams['class_id'] ?? '') . '&search=' . urlencode($filterParams['search'] ?? '')) ?>"
           style="<?= $activeTab === 'pickups' ? 'background: var(--eis-primary); color: white;' : '' ?>">
            <i class="fa-solid fa-shield-cat me-2"></i>B. Pickup History
            <span class="badge bg-light text-dark ms-2"><?= (int)$totalPickups ?></span>
        </a>
    </li>
</ul>

<!-- Tab 1: Drop-off History Table -->
<?php if ($activeTab === 'dropoffs'): ?>
    <div class="card border-0 shadow-sm rounded-4 bg-white overflow-hidden mb-4">
        <div class="card-header bg-white border-0 py-3 px-4 d-flex justify-content-between align-items-center">
            <h6 class="fw-bold mb-0 text-dark">
                <i class="fa-solid fa-list-check me-2 text-success"></i>Permanent Drop-off Log
            </h6>
            <small class="text-muted">Filtered: <?= count($dropOffs) ?> records shown</small>
        </div>
        <div class="card-body p-0">
            <?php if (empty($dropOffs)): ?>
                <div class="text-center py-5 text-muted">
                    <i class="fa-solid fa-calendar-xmark fa-3x mb-3 text-muted"></i>
                    <p class="mb-0">No drop-off records match the selected time period and filters.</p>
                </div>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0" style="font-size: 0.88rem;">
                        <thead class="table-light" style="font-size: 0.76rem; text-transform: uppercase;">
                            <tr>
                                <th class="ps-4">Code &amp; Sign-in</th>
                                <th>Student &amp; Class</th>
                                <th>Signed In By</th>
                                <th>Remarks</th>
                                <th class="pe-4 text-end">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($dropOffs as $d): ?>
                                <tr>
                                    <td class="ps-4">
                                        <span class="badge bg-light text-dark border font-monospace"><?= View::e($d['drop_off_code']) ?></span>
                                        <div class="small text-dark fw-semibold mt-1"><?= View::formatDate($d['school_date']) ?></div>
                                        <div class="mt-1">
                                            <span class="badge bg-success-subtle text-success border border-success-subtle font-monospace py-1 px-2">
                                                <i class="fa-regular fa-clock me-1"></i><?= View::formatTime($d['sign_in_time']) ?>
                                            </span>
                                            <?php if ((int)$d['is_corrected'] === 1): ?>
                                                <span class="badge bg-warning-subtle text-warning border border-warning-subtle ms-1" title="Corrected: <?= View::e($d['correction_reason']) ?>">
                                                    <i class="fa-solid fa-pen-nib"></i> Edited
                                                </span>
                                            <?php endif; ?>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="fw-bold text-dark"><?= View::e($d['student_name']) ?></div>
                                        <div class="small">
                                            <a href="<?= View::url('/admin/students/view/' . $d['student_id']) ?>" class="fw-semibold font-monospace text-decoration-none" style="color: var(--eis-primary);">
                                                <?= View::e($d['student_code']) ?>
                                            </a>
                                            <span class="text-muted">&bull; <?= View::e($d['class_name']) ?></span>
                                        </div>
                                        <small class="text-muted"><?= View::e($d['department_name']) ?></small>
                                    </td>
                                    <td>
                                        <div class="text-dark fw-semibold"><?= View::e($d['signed_in_by_name']) ?></div>
                                        <div class="d-flex flex-wrap align-items-center gap-1 mt-1">
                                            <?php 
                                                $methodBadge = match($d['sign_in_method']) {
                                                    'Parent' => 'bg-info-subtle text-info border border-info-subtle',
                                                    'Teacher' => 'bg-primary-subtle text-primary border border-primary-subtle',
                                                    'Administrator' => 'bg-warning-subtle text-warning border border-warning-subtle',
                                                    default => 'bg-light text-dark border'
                                                };
                                            ?>
                                            <span class="badge <?= $methodBadge ?> px-2 py-1"><?= View::e($d['sign_in_method']) ?></span>
                                            <small class="text-muted"><?= View::e($d['signed_in_by_role']) ?></small>
                                        </div>
                                    </td>
                                    <td>
                                        <small class="text-muted"><?= View::e($d['remarks'] ?: '&mdash;') ?></small>
                                    </td>
                                    <td class="pe-4 text-end">
                                        <button type="button" class="btn btn-sm btn-outline-secondary" 
                                                onclick="openCorrectModal(<?= htmlspecialchars(json_encode($d), ENT_QUOTES, 'UTF-8') ?>)">
                                            <i class="fa-solid fa-pen me-1"></i> Correct
                                        </button>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>
    </div>

<!-- Tab 2: Pickup History Table -->
<?php else: ?>
    <div class="card border-0 shadow-sm rounded-4 bg-white overflow-hidden mb-4">
        <div class="card-header bg-white border-0 py-3 px-4 d-flex justify-content-between align-items-center">
            <h6 class="fw-bold mb-0 text-dark">
                <i class="fa-solid fa-list-check me-2 text-primary"></i>Permanent Pickup History Log
            </h6>
            <small class="text-muted">Filtered: <?= count($pickups) ?> records shown</small>
        </div>
        <div class="card-body p-0">
            <?php if (empty($pickups)): ?>
                <div class="text-center py-5 text-muted">
                    <i class="fa-solid fa-shield-cat fa-3x mb-3 text-muted"></i>
                    <p class="mb-0">No pickup history records match the selected time period and filters.</p>
                </div>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0" style="font-size: 0.88rem;">
                        <thead class="table-light" style="font-size: 0.76rem; text-transform: uppercase;">
                            <tr>
                                <th class="ps-4">Pass &amp; Date</th>
                                <th>Student &amp; Class</th>
                                <th>Parent &amp; Collector</th>
                                <th>Gate Timeline</th>
                                <th class="pe-4 text-end">Status &amp; Staff</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($pickups as $p): ?>
                                <tr>
                                    <td class="ps-4">
                                        <span class="badge bg-light text-dark border font-monospace"><?= View::e($p['request_code']) ?></span>
                                        <div class="small text-dark fw-semibold mt-1"><?= View::formatDate($p['pickup_date']) ?></div>
                                    </td>
                                    <td>
                                        <div class="fw-bold text-dark"><?= View::e($p['student_name_at_pickup'] ?: ($p['student_first_name'] . ' ' . $p['student_last_name'])) ?></div>
                                        <small class="text-muted d-block">
                                            <span class="font-monospace fw-semibold"><?= View::e($p['student_code']) ?></span>
                                            &bull; <?= View::e($p['class_name_at_pickup'] ?: $p['class_name']) ?>
                                        </small>
                                        <small class="text-muted"><?= View::e($p['department_name_at_pickup'] ?: $p['department_name']) ?></small>
                                    </td>
                                    <td>
                                        <div class="fw-semibold text-dark"><?= View::e($p['parent_name_at_pickup'] ?: ($p['parent_first_name'] . ' ' . $p['parent_last_name'])) ?></div>
                                        <small class="text-muted">
                                            Collector: <?= View::e($p['person_name'] ?: 'Parent in Person') ?>
                                            <?php if (!empty($p['person_relation'])): ?>
                                                (<?= View::e($p['person_relation']) ?>)
                                            <?php endif; ?>
                                        </small>
                                    </td>
                                    <td>
                                        <div class="small text-muted">Req: <strong class="text-dark"><?= View::formatTime($p['requested_at'] ?? $p['created_at']) ?></strong></div>
                                        <?php if (!empty($p['arrived_at'])): ?>
                                            <div class="small text-warning fw-semibold"><i class="fa-solid fa-school me-1"></i>Gate: <?= View::formatTime($p['arrived_at']) ?></div>
                                        <?php elseif (!empty($p['approaching_at'])): ?>
                                            <div class="small text-info"><i class="fa-solid fa-car-side me-1"></i>Near: <?= View::formatTime($p['approaching_at']) ?></div>
                                        <?php endif; ?>
                                        <?php if (!empty($p['handover_at'])): ?>
                                            <div class="mt-1">
                                                <span class="badge bg-success-subtle text-success border border-success-subtle py-1 px-2 font-monospace">
                                                    <i class="fa-solid fa-circle-check me-1"></i><?= View::formatTime($p['handover_at']) ?>
                                                </span>
                                            </div>
                                        <?php endif; ?>
                                    </td>
                                    <td class="pe-4 text-end">
                                        <div class="mb-1"><?= View::pickupStatusBadge($p['status']) ?></div>
                                        <?php if (!empty($p['handover_by_first_name'])): ?>
                                            <small class="text-dark fw-semibold d-block"><?= View::e($p['handover_by_first_name'] . ' ' . $p['handover_by_last_name']) ?></small>
                                            <small class="text-muted">Gate Handover</small>
                                        <?php elseif (!empty($p['verified_by_first_name'])): ?>
                                            <small class="text-dark fw-semibold d-block"><?= View::e($p['verified_by_first_name'] . ' ' . $p['verified_by_last_name']) ?></small>
                                            <small class="text-muted">QR Verified</small>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>
    </div>
<?php endif; ?>

<!-- Modal: Admin Manual Drop-Off Sign-In -->
<div class="modal fade" id="adminDropOffModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4">
            <form action="<?= View::url('/admin/drop-off/sign-in') ?>" method="POST">
                <?= View::csrfField() ?>
                <div class="modal-header border-0 pb-0 pt-4 px-4">
                    <h5 class="fw-bold mb-0 text-dark">
                        <i class="fa-solid fa-user-check me-2" style="color: var(--eis-primary);"></i>Administrator Student Sign-in
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4">
                    <div class="alert alert-info border-0 py-2 small mb-3">
                        <i class="fa-solid fa-info-circle me-1"></i> Use this when a parent forgot to sign in their child upon morning arrival.
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-bold">Select Student <span class="text-danger">*</span></label>
                        <select name="student_id" class="form-select" required>
                            <option value="">-- Choose Student --</option>
                            <?php foreach ($activeStudents as $st): ?>
                                <option value="<?= $st['id'] ?>">
                                    <?= View::e($st['first_name'] . ' ' . $st['last_name']) ?> (<?= View::e($st['student_code']) ?> &bull; <?= View::e($st['class_nickname'] ?: $st['class_name']) ?>)
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="row g-2 mb-3">
                        <div class="col-6">
                            <label class="form-label small fw-bold">School Date</label>
                            <input type="date" name="school_date" value="<?= date('Y-m-d') ?>" class="form-control" required>
                        </div>
                        <div class="col-6">
                            <label class="form-label small fw-bold">Sign-in Time</label>
                            <input type="time" name="sign_in_time" value="<?= date('H:i') ?>" class="form-control" required>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-bold">Remarks / Notes</label>
                        <textarea name="remarks" class="form-control" rows="2" placeholder="e.g. Dropped off by school shuttle bus, parent called front desk..."></textarea>
                    </div>
                </div>
                <div class="modal-footer border-0 pt-0 px-4 pb-4">
                    <button type="button" class="btn btn-light border" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary-eis px-4">
                        <i class="fa-solid fa-check me-1"></i> Complete Sign-in
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal: Correct Drop-off Record -->
<div class="modal fade" id="correctDropOffModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4">
            <form action="<?= View::url('/admin/drop-off/correct') ?>" method="POST">
                <?= View::csrfField() ?>
                <input type="hidden" name="drop_off_id" id="edit_drop_off_id">

                <div class="modal-header border-0 pb-0 pt-4 px-4">
                    <h5 class="fw-bold mb-0 text-dark">
                        <i class="fa-solid fa-pen-to-square me-2 text-warning"></i>Correct Drop-off Record
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4">
                    <div class="p-2 mb-3 rounded bg-light border text-muted small">
                        Student: <strong id="edit_student_name" class="text-dark"></strong> &bull; Code: <span id="edit_drop_off_code" class="font-monospace"></span>
                    </div>

                    <div class="row g-2 mb-3">
                        <div class="col-6">
                            <label class="form-label small fw-bold">Corrected Sign-in Time</label>
                            <input type="time" name="new_sign_in_time" id="edit_sign_in_time" class="form-control" required>
                        </div>
                        <div class="col-6">
                            <label class="form-label small fw-bold">Sign-in Method</label>
                            <select name="new_sign_in_method" id="edit_sign_in_method" class="form-select" required>
                                <option value="Parent">Parent</option>
                                <option value="Teacher">Teacher</option>
                                <option value="Administrator">Administrator</option>
                            </select>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-bold">Updated Remarks</label>
                        <textarea name="new_remarks" id="edit_remarks" class="form-control" rows="2"></textarea>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-bold text-danger">Reason for Correction <span class="text-danger">*</span></label>
                        <input type="text" name="correction_reason" class="form-control" placeholder="Mandatory reason for audit trail..." required>
                        <small class="text-muted" style="font-size: 0.72rem;">Original timestamps and values are permanently retained in the audit log.</small>
                    </div>
                </div>
                <div class="modal-footer border-0 pt-0 px-4 pb-4">
                    <button type="button" class="btn btn-light border" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-warning px-4">
                        <i class="fa-solid fa-save me-1"></i> Save Correction
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function toggleCustomDates(val) {
    var fromEl = document.getElementById('custom-date-from');
    var toEl = document.getElementById('custom-date-to');
    if (val === 'custom') {
        fromEl.classList.remove('d-none');
        toEl.classList.remove('d-none');
    } else {
        fromEl.classList.add('d-none');
        toEl.classList.add('d-none');
    }
}

function openCorrectModal(record) {
    document.getElementById('edit_drop_off_id').value = record.id;
    document.getElementById('edit_student_name').innerText = record.student_name;
    document.getElementById('edit_drop_off_code').innerText = record.drop_off_code;
    document.getElementById('edit_sign_in_time').value = record.sign_in_time.substring(0, 5);
    document.getElementById('edit_sign_in_method').value = record.sign_in_method;
    document.getElementById('edit_remarks').value = record.remarks || '';

    var modal = new bootstrap.Modal(document.getElementById('correctDropOffModal'));
    modal.show();
}
</script>
