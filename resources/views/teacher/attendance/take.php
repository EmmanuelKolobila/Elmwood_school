<?php
use App\Helpers\View;
use App\Helpers\Session;
?>
<div class="row align-items-center mb-4">
    <div class="col-md-7">
        <h2 class="h4 fw-bold mb-1" style="color: var(--eis-primary);">
            <i class="fa-solid fa-clipboard-check me-2"></i>Record Daily Attendance
        </h2>
        <p class="text-muted small mb-0">
            <?= View::e($selectedClass['name']) ?> (<?= View::e($selectedClass['nickname'] ?: 'Class') ?>) &bull; Date: <strong><?= date('l, d F Y', strtotime($date)) ?></strong>
        </p>
    </div>
    <div class="col-md-5 text-md-end mt-3 mt-md-0 d-flex gap-2 justify-content-md-end">
        <button type="button" class="btn btn-outline-success" id="markAllPresentBtn">
            <i class="fa-solid fa-check-double me-1"></i> Mark All Present
        </button>
        <a href="<?= View::url('/teacher/attendance?class_id=' . $selectedClassId . '&date=' . $date) ?>" class="btn btn-light border">
            <i class="fa-solid fa-arrow-left me-1"></i> Back
        </a>
    </div>
</div>

<form method="POST" action="<?= View::url('/teacher/attendance/store') ?>">
    <input type="hidden" name="csrf_token" value="<?= View::e(Session::getCsrfToken()) ?>">
    <input type="hidden" name="class_id" value="<?= (int)$selectedClassId ?>">
    <input type="hidden" name="date" value="<?= View::e($date) ?>">

    <div class="card border-0 shadow-sm rounded-4 bg-white overflow-hidden mb-4">
        <div class="card-header bg-white border-0 py-3 px-4 d-flex justify-content-between align-items-center">
            <h5 class="fw-bold mb-0" style="color: var(--eis-primary);">Student Attendance Roster</h5>
            <span class="badge bg-light text-muted border"><?= count($roster) ?> Students</span>
        </div>
        <div class="card-body p-0">
            <?php if (empty($roster)): ?>
                <div class="text-center py-5">
                    <i class="fa-solid fa-user-group text-muted fa-3x mb-3"></i>
                    <p class="text-muted">No active students enrolled in this class.</p>
                </div>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table align-middle mb-0">
                        <thead class="table-light" style="font-size: 0.8rem; text-transform: uppercase;">
                            <tr>
                                <th class="ps-4" style="width: 30%;">Student</th>
                                <th style="width: 40%;">Attendance Status</th>
                                <th class="pe-4" style="width: 30%;">Remarks (Optional)</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($roster as $index => $student): ?>
                                <?php
                                    $isParentCheckin = (($student['recorded_by_role_key'] ?? '') === 'parent' || (!empty($student['drop_off_method']) && $student['drop_off_method'] === 'Parent'));
                                    $currStatus = $student['status'] ?? 'Present'; // Default to Present for convenience
                                    $sId = (int)$student['student_id'];
                                ?>
                                <tr class="border-bottom <?= $isParentCheckin ? 'bg-success-subtle bg-opacity-10' : '' ?>">
                                    <td class="ps-4">
                                        <div class="d-flex align-items-center gap-2">
                                            <div style="width: 34px; height: 34px; border-radius: 50%; background: var(--eis-primary-subtle); color: var(--eis-primary); display: flex; align-items: center; justify-content: center; font-weight: 700; font-size: 0.85rem;">
                                                <?= strtoupper(substr($student['first_name'], 0, 1)) ?>
                                            </div>
                                            <div>
                                                <div class="fw-semibold text-dark" style="font-size: 0.92rem;">
                                                    <?= View::e($student['first_name'] . ' ' . $student['last_name']) ?>
                                                </div>
                                                <div class="d-flex align-items-center gap-1 flex-wrap">
                                                    <small class="text-muted" style="font-size: 0.75rem;"><?= View::e($student['student_code']) ?></small>
                                                    <?php if ($isParentCheckin): ?>
                                                        <span class="badge bg-success-subtle text-success border border-success-subtle" style="font-size: 0.68rem;" title="Updated automatically from parent morning drop-off">
                                                            <i class="fa-solid fa-hands-holding-child me-1"></i>Marked Present by Parent <?= !empty($student['drop_off_time']) ? '(' . View::formatTime($student['drop_off_time']) . ')' : '' ?>
                                                        </span>
                                                    <?php endif; ?>
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="btn-group w-100" role="group">
                                            <!-- Present -->
                                            <input type="radio" class="btn-check status-radio status-present" name="attendance[<?= $sId ?>][status]" id="status_p_<?= $sId ?>" value="Present" <?= $currStatus === 'Present' ? 'checked' : '' ?>>
                                            <label class="btn btn-outline-success py-2 btn-sm fw-medium" for="status_p_<?= $sId ?>">
                                                <i class="fa-solid fa-check me-1 d-none d-sm-inline"></i>Present
                                            </label>

                                            <!-- Absent -->
                                            <input type="radio" class="btn-check status-radio status-absent" name="attendance[<?= $sId ?>][status]" id="status_a_<?= $sId ?>" value="Absent" <?= $currStatus === 'Absent' ? 'checked' : '' ?>>
                                            <label class="btn btn-outline-danger py-2 btn-sm fw-medium" for="status_a_<?= $sId ?>">
                                                <i class="fa-solid fa-xmark me-1 d-none d-sm-inline"></i>Absent
                                            </label>

                                            <!-- Late -->
                                            <input type="radio" class="btn-check status-radio status-late" name="attendance[<?= $sId ?>][status]" id="status_l_<?= $sId ?>" value="Late" <?= $currStatus === 'Late' ? 'checked' : '' ?>>
                                            <label class="btn btn-outline-warning py-2 btn-sm fw-medium text-dark" for="status_l_<?= $sId ?>">
                                                <i class="fa-solid fa-clock me-1 d-none d-sm-inline"></i>Late
                                            </label>

                                            <!-- Excused -->
                                            <input type="radio" class="btn-check status-radio status-excused" name="attendance[<?= $sId ?>][status]" id="status_e_<?= $sId ?>" value="Excused" <?= $currStatus === 'Excused' ? 'checked' : '' ?>>
                                            <label class="btn btn-outline-info py-2 btn-sm fw-medium text-dark" for="status_e_<?= $sId ?>">
                                                <i class="fa-solid fa-circle-info me-1 d-none d-sm-inline"></i>Excused
                                            </label>
                                        </div>
                                    </td>
                                    <td class="pe-4">
                                        <input type="text" name="attendance[<?= $sId ?>][remarks]" class="form-control form-control-sm" placeholder="e.g. Doctor's appointment, bus breakdown" value="<?= View::e($student['remarks'] ?? '') ?>">
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>

        <?php if (!empty($roster)): ?>
            <div class="card-footer bg-white border-0 p-4 text-end">
                <button type="submit" class="btn btn-primary-eis px-4 py-2 shadow-sm" style="font-weight: 600;">
                    <i class="fa-solid fa-floppy-disk me-1"></i> Save Daily Attendance Register
                </button>
            </div>
        <?php endif; ?>
    </div>
</form>

<script>
    document.getElementById('markAllPresentBtn')?.addEventListener('click', function() {
        const presentRadios = document.querySelectorAll('.status-present');
        presentRadios.forEach(radio => {
            radio.checked = true;
        });
    });
</script>
