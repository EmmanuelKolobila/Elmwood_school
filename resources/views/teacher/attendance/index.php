<?php
use App\Helpers\View;
?>
<div class="row align-items-center mb-4">
    <div class="col-md-7">
        <h2 class="h4 fw-bold mb-1" style="color: var(--eis-primary);">
            <i class="fa-solid fa-clipboard-user me-2"></i>Class Attendance Register
        </h2>
        <p class="text-muted small mb-0">
            View attendance history, status rates, and daily records for your assigned classes
        </p>
    </div>
    <div class="col-md-5 text-md-end mt-3 mt-md-0">
        <?php if ($selectedClassId > 0): ?>
            <a href="<?= View::url('/teacher/attendance/take?class_id=' . $selectedClassId . '&date=' . $date) ?>" class="btn btn-primary-eis shadow-sm">
                <i class="fa-solid fa-pen-to-square me-1"></i> Record / Edit Attendance
            </a>
        <?php endif; ?>
    </div>
</div>

<!-- Class & Date Filter Bar -->
<div class="card border-0 shadow-sm rounded-4 mb-4 bg-white">
    <div class="card-body p-3">
        <form method="GET" action="<?= View::url('/teacher/attendance') ?>" class="row g-2 align-items-center">
            <div class="col-md-5">
                <label class="form-label small fw-semibold text-muted mb-1">Select Assigned Class:</label>
                <select name="class_id" class="form-select" onchange="this.form.submit()">
                    <?php foreach ($assignedClasses as $ac): ?>
                        <option value="<?= $ac['id'] ?>" <?= $selectedClassId === (int)$ac['id'] ? 'selected' : '' ?>>
                            <?= View::e($ac['name']) ?> (<?= View::e($ac['nickname'] ?: 'Class') ?>)
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-5">
                <label class="form-label small fw-semibold text-muted mb-1">Attendance Date:</label>
                <input type="date" name="date" class="form-control" value="<?= View::e($date) ?>" onchange="this.form.submit()">
            </div>
            <div class="col-md-2 d-flex align-items-end">
                <button type="submit" class="btn btn-light border w-100 mt-auto" style="height: 38px;">
                    <i class="fa-solid fa-filter me-1"></i> Filter
                </button>
            </div>
        </form>
    </div>
</div>

<?php if ($selectedClass): ?>
    <?php
        $totalStudents = count($roster);
        $presentCount = 0;
        $absentCount = 0;
        $lateCount = 0;
        $excusedCount = 0;
        $recordedCount = 0;

        foreach ($roster as $r) {
            if (!empty($r['status'])) {
                $recordedCount++;
                if ($r['status'] === 'Present') $presentCount++;
                elseif ($r['status'] === 'Absent') $absentCount++;
                elseif ($r['status'] === 'Late') $lateCount++;
                elseif ($r['status'] === 'Excused') $excusedCount++;
            }
        }

        $rate = $totalStudents > 0 ? round((($presentCount + $lateCount * 0.5 + $excusedCount) / $totalStudents) * 100, 1) : 0;
    ?>

    <!-- Status Stats Row -->
    <div class="row g-3 mb-4">
        <div class="col-6 col-md-3">
            <div class="card border-0 shadow-sm rounded-4 p-3 bg-white text-center">
                <span class="text-muted small fw-semibold d-block">Present</span>
                <h4 class="fw-bold mb-0 text-success"><?= $presentCount ?> <small class="text-muted fw-normal" style="font-size: 0.8rem;">/ <?= $totalStudents ?></small></h4>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card border-0 shadow-sm rounded-4 p-3 bg-white text-center">
                <span class="text-muted small fw-semibold d-block">Absent</span>
                <h4 class="fw-bold mb-0 text-danger"><?= $absentCount ?></h4>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card border-0 shadow-sm rounded-4 p-3 bg-white text-center">
                <span class="text-muted small fw-semibold d-block">Late Arrival</span>
                <h4 class="fw-bold mb-0 text-warning"><?= $lateCount ?></h4>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card border-0 shadow-sm rounded-4 p-3 bg-white text-center">
                <span class="text-muted small fw-semibold d-block">Attendance Rate</span>
                <h4 class="fw-bold mb-0" style="color: var(--eis-primary);"><?= $rate ?>%</h4>
            </div>
        </div>
    </div>

    <!-- Attendance Roster Table -->
    <div class="card border-0 shadow-sm rounded-4 bg-white overflow-hidden">
        <div class="card-header bg-white border-0 py-3 px-4 d-flex justify-content-between align-items-center">
            <div>
                <h5 class="fw-bold mb-0" style="color: var(--eis-primary);">
                    <?= View::e($selectedClass['name']) ?> (<?= View::e($selectedClass['nickname'] ?: 'Class') ?>) - <?= date('l, d F Y', strtotime($date)) ?>
                </h5>
                <small class="text-muted"><?= $recordedCount ?> of <?= $totalStudents ?> student records registered</small>
            </div>
        </div>
        <div class="card-body p-0">
            <?php if (empty($roster)): ?>
                <div class="text-center py-5">
                    <i class="fa-solid fa-user-group text-muted fa-3x mb-3"></i>
                    <p class="text-muted">No active students enrolled in this class.</p>
                </div>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light" style="font-size: 0.8rem; text-transform: uppercase;">
                            <tr>
                                <th class="ps-4">Student</th>
                                <th>Student ID</th>
                                <th>Attendance Status</th>
                                <th>Remarks / Reason</th>
                                <th class="text-end pe-4">Recorded By</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($roster as $r): ?>
                                <?php 
                                    $isParentCheckin = (($r['recorded_by_role_key'] ?? '') === 'parent' || (!empty($r['drop_off_method']) && $r['drop_off_method'] === 'Parent'));
                                ?>
                                <tr class="<?= $isParentCheckin ? 'bg-success-subtle bg-opacity-10' : '' ?>">
                                    <td class="ps-4">
                                        <div class="d-flex align-items-center gap-3">
                                            <div style="width: 36px; height: 36px; border-radius: 50%; background: var(--eis-bg); border: 1px solid var(--eis-border); display: flex; align-items: center; justify-content: center; font-weight: 700; color: var(--eis-primary);">
                                                <?= strtoupper(substr($r['first_name'], 0, 1)) ?>
                                            </div>
                                            <div>
                                                <div class="fw-semibold text-dark"><?= View::e($r['first_name'] . ' ' . $r['last_name']) ?></div>
                                                <?php if ($isParentCheckin): ?>
                                                    <span class="badge bg-info-subtle text-info border border-info-subtle" style="font-size: 0.68rem;">
                                                        <i class="fa-solid fa-hands-holding-child me-1"></i>Parent Check-in <?= !empty($r['drop_off_time']) ? '(' . View::formatTime($r['drop_off_time']) . ')' : '' ?>
                                                    </span>
                                                <?php endif; ?>
                                            </div>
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
                                                <?php if ($isParentCheckin): ?>
                                                    <span class="badge bg-light text-success border ms-1" style="font-size: 0.68rem;" title="Updated from parent drop-off sign-in">
                                                        <i class="fa-solid fa-bolt text-warning me-1"></i>Live Parent
                                                    </span>
                                                <?php endif; ?>
                                            <?php elseif ($r['status'] === 'Absent'): ?>
                                                <span class="badge bg-danger-subtle text-danger border border-danger-subtle px-2 py-1">
                                                    <i class="fa-solid fa-circle-xmark me-1"></i>Absent
                                                </span>
                                            <?php elseif ($r['status'] === 'Late'): ?>
                                                <span class="badge bg-warning-subtle text-warning border border-warning-subtle px-2 py-1">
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
                                    <td class="text-end pe-4">
                                        <?php if ($isParentCheckin): ?>
                                            <div class="fw-semibold text-dark" style="font-size: 0.8rem;">
                                                <i class="fa-solid fa-user-tag text-success me-1"></i>Parent Drop-off
                                            </div>
                                            <small class="text-muted" style="font-size: 0.72rem;">
                                                <?= View::e($r['drop_off_by_name'] ?: ($r['recorded_by_first'] . ' ' . $r['recorded_by_last'])) ?>
                                            </small>
                                        <?php elseif (!empty($r['recorded_by_first'])): ?>
                                            <small class="text-muted">
                                                <i class="fa-solid fa-chalkboard-user me-1"></i><?= View::e($r['recorded_by_first'] . ' ' . $r['recorded_by_last']) ?>
                                            </small>
                                        <?php else: ?>
                                            <small class="text-muted">Not yet</small>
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
