<?php
use App\Helpers\View;
?>
<div class="row align-items-center mb-4">
    <div class="col-md-7">
        <h2 class="h4 fw-bold mb-1" style="color: var(--eis-primary);">
            <i class="fa-solid fa-clock-rotate-left me-2"></i>Student Movement History
        </h2>
        <p class="text-muted small mb-0">
            Chronological records of morning drop-offs and afternoon pickups for your children
        </p>
    </div>
    <div class="col-md-5 text-md-end mt-3 mt-md-0 d-flex gap-2 justify-content-md-end">
        <a href="<?= View::url('/parent/dashboard?child_id=' . ($activeChild['id'] ?? '')) ?>" class="btn btn-light border">
            <i class="fa-solid fa-arrow-left me-1"></i> Dashboard
        </a>
        <button onclick="window.print()" class="btn btn-outline-secondary">
            <i class="fa-solid fa-print me-1"></i> Print Records
        </button>
    </div>
</div>

<!-- Child Switcher Pills -->
<?php if (count($children) > 1): ?>
    <div class="mb-4">
        <label class="form-label small fw-bold text-muted mb-2 d-block">SELECT CHILD:</label>
        <div class="d-flex flex-wrap gap-2">
            <?php foreach ($children as $ch): ?>
                <a href="<?= View::url('/parent/movement-history?child_id=' . $ch['id']) ?>" 
                   class="btn btn-sm rounded-pill px-3 <?= (int)$ch['id'] === (int)$activeChild['id'] ? 'btn-primary-eis text-white' : 'btn-light border text-dark' ?>">
                    <i class="fa-solid fa-child me-1"></i>
                    <?= View::e($ch['first_name'] . ' ' . $ch['last_name']) ?> (<?= View::e($ch['class_nickname'] ?: $ch['class_name']) ?>)
                </a>
            <?php endforeach; ?>
        </div>
    </div>
<?php endif; ?>

<!-- 1. Drop-off Sign-in History Card -->
<div class="card border-0 shadow-sm rounded-4 bg-white overflow-hidden mb-4">
    <div class="card-header bg-white border-0 py-3 px-4 d-flex justify-content-between align-items-center">
        <h6 class="fw-bold mb-0 text-dark">
            <i class="fa-solid fa-sun me-2 text-warning"></i>Morning Drop-off Records &bull; <?= View::e($activeChild['first_name']) ?>
        </h6>
        <span class="badge bg-light text-dark border"><?= count($dropOffs) ?> Sign-ins</span>
    </div>
    <div class="card-body p-0">
        <?php if (empty($dropOffs)): ?>
            <div class="text-center py-4 text-muted">
                <i class="fa-solid fa-sun fa-2x mb-2 text-muted"></i>
                <p class="mb-0">No drop-off records logged for <?= View::e($activeChild['first_name']) ?> yet.</p>
            </div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0" style="font-size: 0.88rem;">
                    <thead class="table-light" style="font-size: 0.75rem; text-transform: uppercase;">
                        <tr>
                            <th class="ps-4">Date</th>
                            <th>Sign-in Time</th>
                            <th>Signed In By</th>
                            <th>Method</th>
                            <th class="pe-4">Remarks</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($dropOffs as $do): ?>
                            <tr>
                                <td class="ps-4 fw-semibold text-dark">
                                    <?= View::formatDate($do['school_date']) ?>
                                </td>
                                <td>
                                    <span class="badge bg-success-subtle text-success border border-success-subtle font-monospace py-1 px-2">
                                        <i class="fa-regular fa-clock me-1"></i><?= View::formatTime($do['sign_in_time']) ?>
                                    </span>
                                </td>
                                <td>
                                    <div class="fw-semibold text-dark"><?= View::e($do['signed_in_by_name']) ?></div>
                                </td>
                                <td>
                                    <span class="badge bg-light text-dark border px-2 py-1"><?= View::e($do['sign_in_method']) ?></span>
                                </td>
                                <td class="pe-4">
                                    <small class="text-muted"><?= View::e($do['remarks'] ?: '&mdash;') ?></small>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</div>

<!-- 2. Pickup History Card -->
<div class="card border-0 shadow-sm rounded-4 bg-white overflow-hidden mb-4">
    <div class="card-header bg-white border-0 py-3 px-4 d-flex justify-content-between align-items-center">
        <h6 class="fw-bold mb-0 text-dark">
            <i class="fa-solid fa-shield-cat me-2 text-primary"></i>Afternoon Pickup &amp; Gate Clearance &bull; <?= View::e($activeChild['first_name']) ?>
        </h6>
        <span class="badge bg-light text-dark border"><?= count($pickups) ?> Pickups</span>
    </div>
    <div class="card-body p-0">
        <?php if (empty($pickups)): ?>
            <div class="text-center py-4 text-muted">
                <i class="fa-solid fa-shield-cat fa-2x mb-2 text-muted"></i>
                <p class="mb-0">No pickup history records logged for <?= View::e($activeChild['first_name']) ?> yet.</p>
            </div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0" style="font-size: 0.88rem;">
                    <thead class="table-light" style="font-size: 0.75rem; text-transform: uppercase;">
                        <tr>
                            <th class="ps-4">Date</th>
                            <th>Request Time</th>
                            <th>Campus Arrival</th>
                            <th>Handover Time</th>
                            <th>Authorised Collector</th>
                            <th>Final Status</th>
                            <th class="pe-4 text-end">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($pickups as $pu): ?>
                            <tr>
                                <td class="ps-4 fw-semibold text-dark">
                                    <?= View::formatDate($pu['pickup_date']) ?>
                                </td>
                                <td>
                                    <small class="text-muted font-monospace"><?= View::formatTime($pu['requested_at'] ?? $pu['created_at']) ?></small>
                                </td>
                                <td>
                                    <?php if (!empty($pu['arrived_at'])): ?>
                                        <span class="text-warning fw-semibold"><i class="fa-solid fa-school me-1"></i><?= View::formatTime($pu['arrived_at']) ?></span>
                                    <?php else: ?>
                                        <span class="text-muted">&mdash;</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php if (!empty($pu['handover_at'])): ?>
                                        <span class="badge bg-success-subtle text-success border border-success-subtle font-monospace py-1 px-2">
                                            <i class="fa-solid fa-circle-check me-1"></i><?= View::formatTime($pu['handover_at']) ?>
                                        </span>
                                    <?php else: ?>
                                        <span class="text-muted">&mdash;</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <div class="fw-semibold text-dark"><?= View::e($pu['person_name'] ?: ($user['first_name'] . ' ' . $user['last_name'])) ?></div>
                                    <?php if (!empty($pu['person_relation'])): ?>
                                        <small class="text-muted">(<?= View::e($pu['person_relation']) ?>)</small>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?= View::pickupStatusBadge($pu['status']) ?>
                                </td>
                                <td class="pe-4 text-end">
                                    <a href="<?= View::url('/parent/pickup/pass/' . $pu['id']) ?>" class="btn btn-sm btn-outline-secondary">
                                        <i class="fa-solid fa-id-card me-1"></i> View Pass
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</div>
