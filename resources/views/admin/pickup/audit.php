<?php
use App\Helpers\View;
?>
<div class="row align-items-center mb-4">
    <div class="col-md-7">
        <h2 class="h4 fw-bold mb-1" style="color: var(--eis-primary);">
            <i class="fa-solid fa-clipboard-check me-2"></i>Security Pickup Verification Audit Trail
        </h2>
        <p class="text-muted small mb-0">Official immutable log of gate authorizations, identity checks, and child departures</p>
    </div>
    <div class="col-md-5 text-md-end mt-3 mt-md-0 d-flex gap-2 justify-content-md-end">
        <a href="<?= View::url('/admin/pickup') ?>" class="btn btn-light border">
            <i class="fa-solid fa-arrow-left me-1"></i> Pickup Monitor
        </a>
        <button onclick="window.print()" class="btn btn-primary-eis">
            <i class="fa-solid fa-print me-1"></i> Print / Export Log
        </button>
    </div>
</div>

<div class="card border-0 shadow-sm rounded-4 bg-white overflow-hidden mb-4">
    <div class="card-header bg-white border-0 py-3 px-4 d-flex justify-content-between align-items-center">
        <div>
            <h5 class="fw-bold mb-0" style="color: var(--eis-primary);">Gate Handover Verification Logs</h5>
            <small class="text-muted">Showing latest <?= count($logs) ?> entries across all school gates</small>
        </div>
    </div>
    <div class="card-body p-0">
        <?php if (empty($logs)): ?>
            <div class="text-center py-5 text-muted">
                <i class="fa-solid fa-clipboard-list fa-3x mb-3 text-muted"></i>
                <p class="mb-0">No pickup verification records found.</p>
            </div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0" style="font-size: 0.88rem;">
                    <thead class="table-light" style="font-size: 0.76rem; text-transform: uppercase;">
                        <tr>
                            <th class="ps-4">Timestamp</th>
                            <th>Student &amp; Class</th>
                            <th>Pickup Collector</th>
                            <th>Gate Officer</th>
                            <th>Result</th>
                            <th class="pe-4">Handover Notes</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($logs as $l): ?>
                            <tr>
                                <td class="ps-4 fw-semibold text-dark">
                                    <div><i class="fa-regular fa-clock me-1 text-muted"></i><?= date('d M Y', strtotime($l['verified_at'])) ?></div>
                                    <small class="text-muted font-monospace"><?= date('H:i:s', strtotime($l['verified_at'])) ?></small>
                                </td>
                                <td>
                                    <div class="fw-bold text-dark"><?= View::e($l['student_first_name'] . ' ' . $l['student_last_name']) ?></div>
                                    <small class="text-muted">
                                        <span class="font-monospace"><?= View::e($l['student_code']) ?></span>
                                        &bull; <?= View::e($l['class_nickname'] ?: $l['class_name']) ?>
                                    </small>
                                </td>
                                <td>
                                    <div class="fw-semibold text-dark"><?= View::e($l['person_name'] ?: ($l['parent_first_name'] . ' ' . $l['parent_last_name'])) ?></div>
                                    <small class="text-muted">
                                        <?= View::e($l['person_relation'] ?: 'Parent') ?>
                                        <?php if (!empty($l['person_phone'])): ?>
                                            &bull; <?= View::e($l['person_phone']) ?>
                                        <?php endif; ?>
                                    </small>
                                </td>
                                <td>
                                    <span class="small fw-semibold text-dark">
                                        <i class="fa-solid fa-user-shield me-1 text-success"></i>
                                        <?= View::e($l['officer_first_name'] . ' ' . $l['officer_last_name']) ?>
                                    </span>
                                </td>
                                <td>
                                    <span class="badge bg-success-subtle text-success border border-success-subtle">
                                        <i class="fa-solid fa-circle-check me-1"></i> Valid
                                    </span>
                                </td>
                                <td class="pe-4 small text-muted">
                                    <?= View::e($l['notes'] ?: 'Student safely verified & handed over') ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</div>
