<?php
use App\Helpers\Session;
use App\Helpers\View;
?>
<div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-4">
    <div>
        <h2 class="h4 fw-bold mb-1" style="color: var(--eis-primary);">
            <i class="fa-solid fa-car-side me-2"></i>Pickup &amp; Drop-off Monitor
        </h2>
        <p class="text-muted small mb-0">
            Daily student arrival sign-ins and gate pickup dispatches for your
            <span class="badge bg-success-subtle text-success border border-success-subtle"><?= View::e($roleLabel ?? 'Teacher') ?></span> scope
        </p>
    </div>
</div>

<!-- Filter Bar -->
<div class="card border-0 shadow-sm rounded-4 mb-4">
    <div class="card-body p-3">
        <form method="GET" action="<?= View::url('/teacher/movements') ?>" class="row g-2 align-items-center">
            <div class="col-md-5">
                <select name="class_id" class="form-select form-select-sm" onchange="this.form.submit()">
                    <option value="0">All Scoped Classes (<?= count($scopedClasses ?? []) ?>)</option>
                    <?php foreach ($scopedClasses ?? [] as $sc): ?>
                        <option value="<?= (int)$sc['id'] ?>" <?= ((int)($selectedClassId ?? 0) === (int)$sc['id']) ? 'selected' : '' ?>>
                            <?= View::e($sc['name']) ?><?= !empty($sc['nickname']) ? ' (' . View::e($sc['nickname']) . ')' : '' ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-4">
                <input type="date" name="date" class="form-control form-control-sm" value="<?= View::e($date ?? date('Y-m-d')) ?>">
            </div>
            <div class="col-md-3 d-flex gap-2">
                <button type="submit" class="btn btn-sm btn-primary-eis flex-fill">
                    <i class="fa-solid fa-filter me-1"></i> Apply
                </button>
                <a href="<?= View::url('/teacher/movements') ?>" class="btn btn-sm btn-light border">Today</a>
            </div>
        </form>
    </div>
</div>

<!-- Movement Stats Strip -->
<div class="row g-3 mb-4">
    <div class="col-6 col-lg-3">
        <div class="card border-0 shadow-sm rounded-4 p-3 h-100">
            <span class="text-muted small fw-semibold">Signed In (Drop-off)</span>
            <h3 class="fw-bold mb-0 mt-1 text-success"><?= (int)($stats['signed_in'] ?? 0) ?></h3>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="card border-0 shadow-sm rounded-4 p-3 h-100">
            <span class="text-muted small fw-semibold">Awaiting Arrival</span>
            <h3 class="fw-bold mb-0 mt-1 text-warning"><?= (int)($stats['unsigned'] ?? 0) ?></h3>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="card border-0 shadow-sm rounded-4 p-3 h-100">
            <span class="text-muted small fw-semibold">Active Gate Pickups</span>
            <h3 class="fw-bold mb-0 mt-1 text-primary"><?= (int)($stats['pickups_active'] ?? 0) ?></h3>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="card border-0 shadow-sm rounded-4 p-3 h-100">
            <span class="text-muted small fw-semibold">Handovers Completed</span>
            <h3 class="fw-bold mb-0 mt-1" style="color: var(--eis-primary);"><?= (int)($stats['pickups_done'] ?? 0) ?></h3>
        </div>
    </div>
</div>

<!-- Afternoon Gate Pickup Queue -->
<div class="card border-0 shadow-sm rounded-4 mb-4">
    <div class="card-header bg-white border-0 py-3 px-4 d-flex justify-content-between align-items-center">
        <h5 class="fw-bold mb-0" style="color: var(--eis-primary);">
            <i class="fa-solid fa-bell-concierge me-2"></i>Afternoon Pickup Queue (<?= date('d M Y', strtotime($date ?? date('Y-m-d'))) ?>)
        </h5>
        <span class="badge bg-light text-dark border"><?= count($pickupRows ?? []) ?> requests</span>
    </div>
    <div class="card-body p-0">
        <?php if (empty($pickupRows)): ?>
            <div class="text-center py-4 text-muted small">No pickup requests logged for the selected class &amp; date.</div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light" style="font-size: 0.78rem; text-transform: uppercase;">
                        <tr>
                            <th class="ps-4">Student</th>
                            <th>Class</th>
                            <th>Parent / Collector</th>
                            <th>Status</th>
                            <th class="text-end pe-4">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($pickupRows as $pr):
                            $status = $pr['status'] ?? '';
                            $badgeClass = 'bg-light text-dark border';
                            if ($status === 'Parent on Campus') $badgeClass = 'bg-danger text-white';
                            elseif ($status === 'Parent Approaching Campus') $badgeClass = 'bg-warning text-dark';
                            elseif ($status === 'Preparing Student for Handover') $badgeClass = 'bg-info-subtle text-info border border-info-subtle';
                            elseif ($status === 'Student Handover Completed') $badgeClass = 'bg-success-subtle text-success border border-success-subtle';
                            $collectorName = !empty($pr['person_name'])
                                ? $pr['person_name'] . (!empty($pr['person_relation']) ? ' (' . $pr['person_relation'] . ')' : '')
                                : trim(($pr['parent_first_name'] ?? '') . ' ' . ($pr['parent_last_name'] ?? '')) . ' (Parent)';
                        ?>
                            <tr>
                                <td class="ps-4">
                                    <div class="fw-semibold text-dark"><?= View::e(($pr['student_first_name'] ?? '') . ' ' . ($pr['student_last_name'] ?? '')) ?></div>
                                    <small class="text-muted"><?= View::e($pr['student_code'] ?? '') ?> &bull; <?= View::e($pr['request_code'] ?? '') ?></small>
                                </td>
                                <td><span class="badge bg-light text-dark border"><?= View::e($pr['class_nickname'] ?: ($pr['class_name'] ?? '')) ?></span></td>
                                <td>
                                    <div class="d-flex align-items-center gap-2">
                                        <?php if (!empty($pr['parent_avatar'])): ?>
                                            <img src="<?= View::asset($pr['parent_avatar']) ?>" alt="" style="width: 30px; height: 30px; border-radius: 50%; object-fit: cover; border: 1px solid #dee2e6;">
                                        <?php endif; ?>
                                        <div>
                                            <div class="small fw-semibold text-dark"><?= View::e($collectorName) ?></div>
                                            <?php if (!empty($pr['parent_phone'])): ?>
                                                <small class="text-muted"><?= View::e($pr['parent_phone']) ?></small>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </td>
                                <td><span class="badge <?= $badgeClass ?>"><?= View::e($status) ?></span></td>
                                <td class="text-end pe-4">
                                    <?php if (in_array($status, ['Parent on Campus', 'Parent Approaching Campus', 'Parent on the Way'], true)): ?>
                                        <form method="POST" action="<?= View::url('/teacher/movements/prepare') ?>" class="d-inline">
                                            <input type="hidden" name="csrf_token" value="<?= View::e(Session::getCsrfToken()) ?>">
                                            <input type="hidden" name="request_id" value="<?= (int)$pr['id'] ?>">
                                            <button type="submit" class="btn btn-sm btn-primary-eis py-1 px-2" style="font-size: 0.78rem;">
                                                <i class="fa-solid fa-child-reaching me-1"></i> Prepare Handover
                                            </button>
                                        </form>
                                    <?php elseif ($status === 'Student Handover Completed'): ?>
                                        <span class="text-success small fw-semibold"><i class="fa-solid fa-check-double me-1"></i>Released</span>
                                    <?php else: ?>
                                        <span class="text-muted small">—</span>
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

<!-- Morning Drop-Off Sign-In Register -->
<div class="card border-0 shadow-sm rounded-4">
    <div class="card-header bg-white border-0 py-3 px-4 d-flex justify-content-between align-items-center">
        <h5 class="fw-bold mb-0" style="color: var(--eis-primary);">
            <i class="fa-solid fa-sun me-2 text-warning"></i>Morning Drop-off Sign-in Register
        </h5>
        <span class="badge bg-light text-dark border"><?= count($dropOffRows ?? []) ?> students</span>
    </div>
    <div class="card-body p-0">
        <?php if (empty($dropOffRows)): ?>
            <div class="text-center py-4 text-muted small">No students found in your scoped classes.</div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light" style="font-size: 0.78rem; text-transform: uppercase;">
                        <tr>
                            <th class="ps-4">Student</th>
                            <th>Class</th>
                            <th>Drop-off Status</th>
                            <th>Signed In By</th>
                            <th class="text-end pe-4">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($dropOffRows as $row): ?>
                            <tr>
                                <td class="ps-4">
                                    <div class="d-flex align-items-center gap-2">
                                        <?php if (!empty($row['photo'])): ?>
                                            <img src="<?= View::asset($row['photo']) ?>" alt="" style="width: 32px; height: 32px; border-radius: 50%; object-fit: cover; border: 1px solid #dee2e6;">
                                        <?php else: ?>
                                            <div style="width: 32px; height: 32px; border-radius: 50%; background: var(--eis-primary-subtle); color: var(--eis-primary); display: flex; align-items: center; justify-content: center; font-weight: 700; font-size: 0.8rem;">
                                                <?= strtoupper(substr($row['first_name'] ?? 'S', 0, 1)) ?>
                                            </div>
                                        <?php endif; ?>
                                        <div>
                                            <div class="fw-semibold text-dark"><?= View::e(($row['first_name'] ?? '') . ' ' . ($row['last_name'] ?? '')) ?></div>
                                            <small class="text-muted"><?= View::e($row['student_code'] ?? '') ?></small>
                                        </div>
                                    </div>
                                </td>
                                <td><span class="badge bg-light text-dark border"><?= View::e($row['class_nickname'] ?: ($row['class_name'] ?? '')) ?></span></td>
                                <td>
                                    <?php if (!empty($row['is_signed_in'])): ?>
                                        <span class="badge bg-success-subtle text-success border border-success-subtle">
                                            <i class="fa-solid fa-check me-1"></i><?= !empty($row['sign_in_time']) ? date('h:i A', strtotime($row['sign_in_time'])) : 'Signed In' ?>
                                        </span>
                                    <?php else: ?>
                                        <span class="badge bg-warning-subtle text-dark border border-warning-subtle">Not Signed In</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php if (!empty($row['is_signed_in'])): ?>
                                        <div class="small text-dark"><?= View::e($row['signed_in_by_name'] ?? '—') ?></div>
                                        <small class="text-muted"><?= View::e($row['sign_in_method'] ?? '') ?></small>
                                    <?php else: ?>
                                        <span class="text-muted small">—</span>
                                    <?php endif; ?>
                                </td>
                                <td class="text-end pe-4">
                                    <?php if (empty($row['is_signed_in']) && ($date ?? date('Y-m-d')) === date('Y-m-d')): ?>
                                        <form method="POST" action="<?= View::url('/teacher/drop-off/sign-in') ?>" class="d-inline">
                                            <input type="hidden" name="csrf_token" value="<?= View::e(Session::getCsrfToken()) ?>">
                                            <input type="hidden" name="student_id" value="<?= (int)$row['student_id'] ?>">
                                            <button type="submit" class="btn btn-sm btn-success py-1 px-2" style="font-size: 0.78rem;">
                                                <i class="fa-solid fa-right-to-bracket me-1"></i> Sign In Student
                                            </button>
                                        </form>
                                    <?php elseif (!empty($row['is_signed_in'])): ?>
                                        <span class="text-success small fw-semibold"><i class="fa-solid fa-check-double me-1"></i>Signed In</span>
                                    <?php else: ?>
                                        <span class="text-muted small">Past Date</span>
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
