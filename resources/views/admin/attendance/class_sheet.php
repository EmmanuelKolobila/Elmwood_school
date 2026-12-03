<?php
use App\Helpers\View;
?>
<div class="row align-items-center mb-4">
    <div class="col-md-7">
        <h2 class="h4 fw-bold mb-1" style="color: var(--eis-primary);">
            <i class="fa-solid fa-clipboard-check me-2"></i>Class Attendance Register
        </h2>
        <p class="text-muted small mb-0">
            <?= View::e($class['name']) ?> (<?= View::e($class['nickname'] ?: 'Class') ?>) &bull; Date: <strong><?= date('l, d F Y', strtotime($date)) ?></strong>
        </p>
    </div>
    <div class="col-md-5 text-md-end mt-3 mt-md-0">
        <a href="<?= View::url('/admin/attendance?date=' . $date) ?>" class="btn btn-light border">
            <i class="fa-solid fa-arrow-left me-1"></i> Back to Monitor
        </a>
    </div>
</div>

<div class="card border-0 shadow-sm rounded-4 bg-white overflow-hidden mb-4">
    <div class="card-header bg-white border-0 py-3 px-4 d-flex justify-content-between align-items-center">
        <div>
            <h5 class="fw-bold mb-0" style="color: var(--eis-primary);">Student Attendance Roster</h5>
            <small class="text-muted"><?= count($roster) ?> students enrolled</small>
        </div>
    </div>
    <div class="card-body p-0">
        <?php if (empty($roster)): ?>
            <div class="text-center py-5">
                <i class="fa-solid fa-users text-muted fa-3x mb-3"></i>
                <p class="text-muted">No students currently enrolled in this class.</p>
            </div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light" style="font-size: 0.8rem; text-transform: uppercase;">
                        <tr>
                            <th class="ps-4">Student</th>
                            <th>Student ID</th>
                            <th>Status</th>
                            <th>Remarks</th>
                            <th class="pe-4 text-end">Recorded By</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($roster as $r): ?>
                            <tr>
                                <td class="ps-4">
                                    <div class="d-flex align-items-center gap-2">
                                        <div style="width: 34px; height: 34px; border-radius: 50%; background: var(--eis-primary-subtle); color: var(--eis-primary); display: flex; align-items: center; justify-content: center; font-weight: 700; font-size: 0.85rem;">
                                            <?= strtoupper(substr($r['first_name'], 0, 1)) ?>
                                        </div>
                                        <div class="fw-semibold text-dark"><?= View::e($r['first_name'] . ' ' . $r['last_name']) ?></div>
                                    </div>
                                </td>
                                <td>
                                    <span class="badge bg-light text-dark border"><?= View::e($r['student_code']) ?></span>
                                </td>
                                <td>
                                    <?php if (!empty($r['status'])): ?>
                                        <?php if ($r['status'] === 'Present'): ?>
                                            <span class="badge bg-success-subtle text-success border border-success-subtle px-2 py-1">
                                                <i class="fa-solid fa-circle-check me-1"></i>Present
                                            </span>
                                        <?php elseif ($r['status'] === 'Absent'): ?>
                                            <span class="badge bg-danger-subtle text-danger border border-danger-subtle px-2 py-1">
                                                <i class="fa-solid fa-circle-xmark me-1"></i>Absent
                                            </span>
                                        <?php elseif ($r['status'] === 'Late'): ?>
                                            <span class="badge bg-warning-subtle text-warning-emphasis border border-warning-subtle px-2 py-1">
                                                <i class="fa-solid fa-clock me-1"></i>Late
                                            </span>
                                        <?php elseif ($r['status'] === 'Excused'): ?>
                                            <span class="badge bg-info-subtle text-info border border-info-subtle px-2 py-1">
                                                <i class="fa-solid fa-circle-info me-1"></i>Excused
                                            </span>
                                        <?php endif; ?>
                                    <?php else: ?>
                                        <span class="badge bg-light text-muted border">Unrecorded</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <small class="text-muted"><?= View::e($r['remarks'] ?: '-') ?></small>
                                </td>
                                <td class="pe-4 text-end">
                                    <small class="text-muted">
                                        <?= !empty($r['recorded_by_first']) ? View::e($r['recorded_by_first'] . ' ' . $r['recorded_by_last']) : 'Pending' ?>
                                    </small>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</div>
