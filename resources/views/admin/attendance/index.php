<?php
use App\Helpers\View;
?>
<div class="row align-items-center mb-4">
    <div class="col-md-7">
        <h2 class="h4 fw-bold mb-1" style="color: var(--eis-primary);">
            <i class="fa-solid fa-clipboard-user me-2"></i>School-wide Attendance Monitor
        </h2>
        <p class="text-muted small mb-0">
            Real-time daily attendance rates and register tracking across EYFS, Primary KS1, Primary KS2, and SEND
        </p>
    </div>
    <div class="col-md-5 text-md-end mt-3 mt-md-0">
        <span class="badge bg-white text-dark border p-2 shadow-sm" style="font-size: 0.88rem;">
            <i class="fa-solid fa-calendar-day text-success me-1"></i> <?= date('l, d F Y', strtotime($date)) ?>
        </span>
    </div>
</div>

<!-- Date & Department Filter -->
<div class="card border-0 shadow-sm rounded-4 mb-4 bg-white">
    <div class="card-body p-3">
        <form method="GET" action="<?= View::url('/admin/attendance') ?>" class="row g-2 align-items-center">
            <div class="col-md-5">
                <label class="form-label small fw-semibold text-muted mb-1">Filter by Department:</label>
                <select name="department_id" class="form-select" onchange="this.form.submit()">
                    <option value="0">-- All School Departments --</option>
                    <?php foreach ($departments as $d): ?>
                        <option value="<?= $d['id'] ?>" <?= $selectedDeptId === (int)$d['id'] ? 'selected' : '' ?>>
                            <?= View::e($d['name']) ?> (<?= View::e($d['code']) ?>)
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-5">
                <label class="form-label small fw-semibold text-muted mb-1">Select Date:</label>
                <input type="date" name="date" class="form-control" value="<?= View::e($date) ?>" onchange="this.form.submit()">
            </div>
            <div class="col-md-2 d-flex align-items-end">
                <button type="submit" class="btn btn-light border w-100" style="height: 38px;">
                    <i class="fa-solid fa-filter me-1"></i> Filter
                </button>
            </div>
        </form>
    </div>
</div>

<!-- KPI Summary Cards -->
<div class="row g-3 mb-4">
    <div class="col-6 col-lg-3">
        <div class="card border-0 shadow-sm rounded-4 p-3 bg-white text-center">
            <span class="text-muted small fw-semibold d-block">Overall School Rate</span>
            <h3 class="fw-bold mb-0" style="color: var(--eis-primary);"><?= $overallRate ?>%</h3>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="card border-0 shadow-sm rounded-4 p-3 bg-white text-center">
            <span class="text-muted small fw-semibold d-block">Total Present</span>
            <h3 class="fw-bold mb-0 text-success"><?= $grandPresent ?> <small class="text-muted fw-normal" style="font-size: 0.8rem;">/ <?= $grandTotalStudents ?></small></h3>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="card border-0 shadow-sm rounded-4 p-3 bg-white text-center">
            <span class="text-muted small fw-semibold d-block">Total Absent</span>
            <h3 class="fw-bold mb-0 text-danger"><?= $grandAbsent ?></h3>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="card border-0 shadow-sm rounded-4 p-3 bg-white text-center">
            <span class="text-muted small fw-semibold d-block">Registers Submitted</span>
            <h3 class="fw-bold mb-0 text-primary"><?= $classesRecorded ?> <small class="text-muted fw-normal" style="font-size: 0.8rem;">/ <?= count($classSummaries) ?> classes</small></h3>
        </div>
    </div>
</div>

<!-- Class Breakdown Table -->
<div class="card border-0 shadow-sm rounded-4 bg-white overflow-hidden mb-4">
    <div class="card-header bg-white border-0 py-3 px-4 d-flex justify-content-between align-items-center">
        <div>
            <h5 class="fw-bold mb-0" style="color: var(--eis-primary);">Class Attendance Roster Summary</h5>
            <small class="text-muted"><?= count($classSummaries) ?> active school classes</small>
        </div>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light" style="font-size: 0.78rem; text-transform: uppercase;">
                    <tr>
                        <th class="ps-4">Class &amp; Department</th>
                        <th>Enrolled</th>
                        <th>Present / Absent / Late</th>
                        <th>Rate</th>
                        <th>Status</th>
                        <th class="text-end pe-4">Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($classSummaries as $cs): ?>
                        <?php
                            $enrolled = (int)$cs['total_students'];
                            $p = (int)$cs['present_count'];
                            $a = (int)$cs['absent_count'];
                            $l = (int)$cs['late_count'];
                            $rec = (int)$cs['recorded_count'];
                            $cRate = $enrolled > 0 ? round((($p + $l * 0.5) / $enrolled) * 100, 1) : 0.0;
                        ?>
                        <tr>
                            <td class="ps-4">
                                <div class="d-flex flex-wrap align-items-center gap-2">
                                    <span class="fw-semibold text-dark"><?= View::e($cs['class_name']) ?></span>
                                    <span class="badge rounded-pill text-dark border" style="background: var(--eis-accent); font-size: 0.72rem;">
                                        <?= View::e($cs['class_nickname'] ?: 'Class') ?>
                                    </span>
                                </div>
                                <small class="text-muted"><?= View::e($cs['department_name']) ?></small>
                            </td>
                            <td><strong><?= $enrolled ?></strong></td>
                            <td>
                                <div class="d-flex flex-wrap gap-1">
                                    <span class="badge bg-success-subtle text-success border border-success-subtle">P: <?= $p ?></span>
                                    <span class="badge bg-danger-subtle text-danger border border-danger-subtle">A: <?= $a ?></span>
                                    <span class="badge bg-warning-subtle text-warning-emphasis border border-warning-subtle">L: <?= $l ?></span>
                                </div>
                            </td>
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    <div class="progress" style="height: 6px; width: 55px;">
                                        <div class="progress-bar bg-success" style="width: <?= $cRate ?>%;"></div>
                                    </div>
                                    <small class="fw-bold"><?= $cRate ?>%</small>
                                </div>
                            </td>
                            <td>
                                <?php if ($rec > 0): ?>
                                    <span class="badge bg-success-subtle text-success border border-success-subtle">
                                        <i class="fa-solid fa-check me-1"></i>Recorded
                                    </span>
                                <?php else: ?>
                                    <span class="badge bg-warning-subtle text-warning-emphasis border border-warning-subtle">
                                        <i class="fa-solid fa-clock me-1"></i>Pending
                                    </span>
                                <?php endif; ?>
                            </td>
                            <td class="text-end pe-4">
                                <a href="<?= View::url('/admin/attendance/class-sheet?class_id=' . $cs['class_id'] . '&date=' . $date) ?>" class="btn btn-sm btn-light border py-1 px-3" style="font-size: 0.78rem;">
                                    <i class="fa-solid fa-eye me-1"></i> View Sheet
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
