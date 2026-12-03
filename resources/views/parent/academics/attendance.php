<?php
use App\Helpers\View;

$rate = (float)($summary['percentage'] ?? 100);
?>
<div class="row align-items-center mb-4">
    <div class="col-md-7">
        <h2 class="h4 fw-bold mb-1" style="color: var(--eis-primary);">
            <i class="fa-solid fa-clipboard-user me-2"></i>Attendance Record
        </h2>
        <p class="text-muted small mb-0">
            Student: <strong><?= View::e($activeChild['first_name'] . ' ' . $activeChild['last_name']) ?></strong> &bull; 
            Class: <strong><?= View::e($activeChild['class_name']) ?> (<?= View::e($activeChild['class_nickname'] ?: 'Class') ?>)</strong>
        </p>
    </div>
    <div class="col-md-5 text-md-end mt-3 mt-md-0">
        <a href="<?= View::url('/parent/dashboard?child_id=' . $activeChild['id']) ?>" class="btn btn-light border">
            <i class="fa-solid fa-arrow-left me-1"></i> Dashboard
        </a>
    </div>
</div>

<!-- Summary Gauge Cards -->
<div class="row g-3 mb-4">
    <div class="col-6 col-lg-3">
        <div class="card border-0 shadow-sm rounded-4 p-3 bg-white text-center">
            <span class="text-muted small fw-semibold d-block">Attendance Rate</span>
            <h3 class="fw-bold mb-0" style="color: <?= $rate >= 90 ? 'var(--eis-primary)' : ($rate >= 75 ? '#eab308' : '#ef4444') ?>;">
                <?= $rate ?>%
            </h3>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="card border-0 shadow-sm rounded-4 p-3 bg-white text-center">
            <span class="text-muted small fw-semibold d-block">Days Present</span>
            <h3 class="fw-bold mb-0 text-success"><?= (int)$summary['present_days'] ?></h3>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="card border-0 shadow-sm rounded-4 p-3 bg-white text-center">
            <span class="text-muted small fw-semibold d-block">Days Absent</span>
            <h3 class="fw-bold mb-0 text-danger"><?= (int)$summary['absent_days'] ?></h3>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="card border-0 shadow-sm rounded-4 p-3 bg-white text-center">
            <span class="text-muted small fw-semibold d-block">Late Arrivals</span>
            <h3 class="fw-bold mb-0 text-warning-emphasis"><?= (int)$summary['late_days'] ?></h3>
        </div>
    </div>
</div>

<?php
    $todayDate = date('Y-m-d');
    $hasTodayRecord = false;
    foreach ($records as $r) {
        if ($r['date'] === $todayDate) {
            $hasTodayRecord = true;
            break;
        }
    }
?>

<?php if (!$hasTodayRecord): ?>
    <div class="card border-0 shadow-sm rounded-4 mb-4 bg-white" style="border-left: 5px solid #10b981 !important;">
        <div class="card-body p-3 d-flex flex-wrap align-items-center justify-content-between gap-3">
            <div>
                <h6 class="fw-bold mb-1 text-dark">
                    <i class="fa-solid fa-clipboard-check text-success me-2"></i>Today's Attendance (<?= date('l, d F Y') ?>): Not Yet Marked
                </h6>
                <small class="text-muted">Bringing <?= View::e($activeChild['first_name']) ?> to school today? You can mark attendance directly upon arrival.</small>
            </div>
            <form action="<?= View::url('/parent/drop-off/sign-in') ?>" method="POST" class="d-inline">
                <?= View::csrfField() ?>
                <input type="hidden" name="child_id" value="<?= (int)$activeChild['id'] ?>">
                <input type="hidden" name="remarks" value="Marked directly from Parent Attendance Portal">
                <button type="submit" class="btn btn-success shadow-sm fw-medium">
                    <i class="fa-solid fa-check me-1"></i> Check In (PRESENT)
                </button>
            </form>
        </div>
    </div>
<?php endif; ?>

<!-- Detailed Daily Attendance Logs -->
<div class="card border-0 shadow-sm rounded-4 bg-white overflow-hidden mb-4">
    <div class="card-header bg-white border-0 py-3 px-4 d-flex justify-content-between align-items-center">
        <div>
            <h5 class="fw-bold mb-0" style="color: var(--eis-primary);">Daily Attendance Register</h5>
            <small class="text-muted">Recorded daily by class teacher</small>
        </div>
        <span class="badge bg-light text-muted border"><?= count($records) ?> logs</span>
    </div>
    <div class="card-body p-0">
        <?php if (empty($records)): ?>
            <div class="text-center py-5">
                <i class="fa-solid fa-calendar-xmark text-muted fa-3x mb-3"></i>
                <p class="text-muted">No daily attendance logs recorded yet for this academic term.</p>
            </div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light" style="font-size: 0.8rem; text-transform: uppercase;">
                        <tr>
                            <th class="ps-4">Date & Day</th>
                            <th>Class</th>
                            <th>Status</th>
                            <th class="pe-4">Remarks / Explanation</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($records as $rec): ?>
                            <tr>
                                <td class="ps-4">
                                    <div class="fw-semibold text-dark"><?= date('l, d F Y', strtotime($rec['date'])) ?></div>
                                </td>
                                <td>
                                    <span class="badge bg-light text-dark border">
                                        <?= View::e($rec['class_name']) ?> (<?= View::e($rec['class_nickname'] ?: 'Class') ?>)
                                    </span>
                                </td>
                                <td>
                                    <?php if ($rec['status'] === 'Present'): ?>
                                        <span class="badge bg-success-subtle text-success border border-success-subtle px-2 py-1">
                                            <i class="fa-solid fa-circle-check me-1"></i>Present
                                        </span>
                                        <?php if (str_contains($rec['remarks'] ?? '', 'Parent') || str_contains($rec['remarks'] ?? '', 'Drop-off')): ?>
                                            <span class="badge bg-info-subtle text-info border border-info-subtle ms-1" style="font-size: 0.68rem;">
                                                <i class="fa-solid fa-hands-holding-child me-1"></i>Parent Drop-off
                                            </span>
                                        <?php endif; ?>
                                    <?php elseif ($rec['status'] === 'Absent'): ?>
                                        <span class="badge bg-danger-subtle text-danger border border-danger-subtle px-2 py-1">
                                            <i class="fa-solid fa-circle-xmark me-1"></i>Absent
                                        </span>
                                    <?php elseif ($rec['status'] === 'Late'): ?>
                                        <span class="badge bg-warning-subtle text-warning-emphasis border border-warning-subtle px-2 py-1">
                                            <i class="fa-solid fa-clock me-1"></i>Late
                                        </span>
                                    <?php elseif ($rec['status'] === 'Excused'): ?>
                                        <span class="badge bg-info-subtle text-info border border-info-subtle px-2 py-1">
                                            <i class="fa-solid fa-circle-info me-1"></i>Excused
                                        </span>
                                    <?php endif; ?>
                                </td>
                                <td class="pe-4">
                                    <small class="text-muted"><?= View::e($rec['remarks'] ?: '-') ?></small>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</div>
