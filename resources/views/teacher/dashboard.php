<?php
use App\Helpers\View;
use App\Models\Teacher;

$roleKey = $roleKey ?? Teacher::normalizeRole($teacher['primary_role'] ?? 'lead_teacher');
$roleLabel = $roleLabel ?? Teacher::getRoleLabel($roleKey);
$canAssessments = Teacher::canAccessFeature($roleKey, 'assessments');
$canReportCards = Teacher::canAccessFeature($roleKey, 'report_cards');
$canLearning = Teacher::canAccessFeature($roleKey, 'learning');
$canRecords = Teacher::canAccessFeature($roleKey, 'academic_records');
$teacherAvatar = $teacher['avatar'] ?? ($user['avatar'] ?? null);
?>
<div class="row align-items-center mb-4">
    <div class="col-md-7">
        <div class="d-flex align-items-center gap-3">
            <?php if (!empty($teacherAvatar)): ?>
                <img src="<?= View::asset($teacherAvatar) ?>" alt="" style="width: 56px; height: 56px; border-radius: 50%; object-fit: cover; border: 2px solid var(--eis-primary);">
            <?php else: ?>
                <div style="width: 56px; height: 56px; border-radius: 50%; background: var(--eis-primary-subtle); color: var(--eis-primary); display: flex; align-items: center; justify-content: center; font-weight: 700; font-size: 1.25rem;">
                    <?= strtoupper(substr($teacher['first_name'] ?? 'T', 0, 1)) ?>
                </div>
            <?php endif; ?>
            <div>
                <h2 class="h4 fw-bold mb-1" style="color: var(--eis-primary);">
                    Welcome, <?= View::e(($teacher['first_name'] ?? '') . ' ' . ($teacher['last_name'] ?? '')) ?>!
                </h2>
                <p class="text-muted small mb-0 d-flex flex-wrap align-items-center gap-2">
                    <span><?= $currentTerm ? View::e($currentTerm['name'] . ' &bull; ' . $currentTerm['year_name']) : 'Academic Year 2025/2026' ?></span>
                    <span class="badge bg-light text-dark border"><?= View::e($teacher['staff_id'] ?? 'EIS-T001') ?></span>
                    <span class="badge bg-success-subtle text-success border border-success-subtle"><?= View::e($roleLabel) ?></span>
                    <?php if (!empty($teacher['assigned_class_name'])): ?>
                        <span class="badge bg-primary-subtle text-primary border border-primary-subtle">
                            <i class="fa-solid fa-door-open me-1"></i><?= View::e($teacher['assigned_class_name']) ?>
                        </span>
                    <?php endif; ?>
                </p>
            </div>
        </div>
    </div>
    <div class="col-md-5 text-md-end mt-3 mt-md-0 d-flex flex-wrap gap-2 justify-content-md-end">
        <!-- Teacher Arrival Sound Button (Requirement 4.1) -->
        <button id="btn-teacher-sound" onclick="toggleTeacherSound()" class="btn btn-outline-secondary shadow-sm">
            <i id="teacher-sound-icon" class="fa-solid fa-volume-xmark me-1 text-danger"></i>
            <span id="teacher-sound-label">ENABLE ARRIVAL SOUND</span>
        </button>

        <a href="<?= View::url('/teacher/attendance/take') ?>" class="btn btn-primary-eis shadow-sm">
            <i class="fa-solid fa-clipboard-check me-1"></i> Take Attendance
        </a>
        <?php if ($canAssessments): ?>
            <a href="<?= View::url('/teacher/assessments') ?>" class="btn btn-outline-secondary">
                <i class="fa-solid fa-square-plus me-1"></i> New Assessment
            </a>
        <?php else: ?>
            <a href="<?= View::url('/teacher/movements') ?>" class="btn btn-outline-secondary">
                <i class="fa-solid fa-car-side me-1"></i> Pickup &amp; Drop-off
            </a>
        <?php endif; ?>
    </div>
</div>

<!-- Real-time Campus Gate Arrival Toast/Banner for Teachers -->
<div id="teacherArrivalAlertBanner" class="alert alert-danger border-0 rounded-4 shadow p-3 mb-4 d-none">
    <div class="d-flex align-items-center justify-content-between flex-wrap gap-2">
        <div class="d-flex align-items-center gap-3">
            <div class="rounded-circle bg-danger text-white p-3 d-flex align-items-center justify-content-center flex-shrink-0" style="width: 48px; height: 48px;">
                <i class="fa-solid fa-bell fa-shake fs-4"></i>
            </div>
            <div>
                <span class="badge bg-white text-danger fw-bold text-uppercase mb-1" style="font-size: 0.72rem;">
                    <i class="fa-solid fa-volume-high me-1"></i> PARENT HAS ARRIVED AT CAMPUS GATE
                </span>
                <h5 class="fw-bold mb-0 text-white" id="teacherArrivalTitle">Parent has arrived at the gate!</h5>
                <small class="text-white-50 d-block" id="teacherArrivalMsg">Please help prepare the student for handover.</small>
            </div>
        </div>
        <button type="button" class="btn btn-sm btn-light text-danger fw-bold rounded-pill px-3 py-1 shadow-sm" onclick="document.getElementById('teacherArrivalAlertBanner').classList.add('d-none');">
            <i class="fa-solid fa-check me-1"></i> Acknowledged
        </button>
    </div>
</div>

<!-- Active Approaching Student Pickups Alert Container -->
<div id="teacherApproachingContainer">
<?php if (!empty($approachingPickups)): ?>
    <div class="card border-0 shadow-sm rounded-4 mb-4 overflow-hidden" style="border-left: 5px solid #f59e0b !important; background: #fffdf5;">
        <div class="card-body p-3 px-4">
            <div class="d-flex align-items-center justify-content-between mb-2">
                <div class="d-flex align-items-center gap-2 text-warning-emphasis fw-bold">
                    <i class="fa-solid fa-bell fa-shake"></i>
                    <span>STUDENT DISMISSAL ALERTS &bull; PARENT APPROACHING / ON CAMPUS</span>
                </div>
                <span class="badge bg-warning text-dark" id="approachingCountBadge"><?= count($approachingPickups) ?> Active</span>
            </div>
            <div class="row g-2" id="approachingPickupsList">
                <?php foreach ($approachingPickups as $p): ?>
                    <div class="col-md-6">
                        <div class="p-2 px-3 rounded-3 bg-white border d-flex align-items-center justify-content-between">
                            <div>
                                <span class="fw-bold text-dark"><?= View::e($p['student_first_name'] . ' ' . $p['student_last_name']) ?></span>
                                <small class="text-muted d-block"><?= View::e($p['class_nickname'] ?: $p['class_name']) ?> &bull; Picked up by: <?= View::e($p['person_name'] ?: 'Parent') ?></small>
                            </div>
                            <span class="badge <?= $p['status'] === 'Parent on Campus' ? 'bg-danger text-white' : ($p['status'] === 'Preparing Student for Handover' ? 'bg-info text-dark' : 'bg-warning text-dark') ?>">
                                <?= View::e($p['status']) ?>
                            </span>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
<?php endif; ?>
</div>

<!-- Stat Cards -->
<div class="row g-3 mb-4">
    <div class="col-6 col-lg-3">
        <div class="card border-0 shadow-sm rounded-4 h-100 p-3 bg-white">
            <div class="d-flex align-items-center gap-3">
                <div class="rounded-3 p-3 text-white" style="background: var(--eis-primary);">
                    <i class="fa-solid fa-users-rectangle fa-xl"></i>
                </div>
                <div>
                    <span class="text-muted d-block small fw-semibold">Assigned Students</span>
                    <h3 class="fw-bold mb-0" style="color: var(--eis-primary);"><?= (int)$totalStudents ?></h3>
                </div>
            </div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="card border-0 shadow-sm rounded-4 h-100 p-3 bg-white">
            <div class="d-flex align-items-center gap-3">
                <div class="rounded-3 p-3 text-dark" style="background: var(--eis-accent);">
                    <i class="fa-solid fa-chalkboard fa-xl"></i>
                </div>
                <div>
                    <span class="text-muted d-block small fw-semibold">My Classes</span>
                    <h3 class="fw-bold mb-0 text-dark"><?= count($assignedClasses) ?></h3>
                </div>
            </div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="card border-0 shadow-sm rounded-4 h-100 p-3 bg-white">
            <div class="d-flex align-items-center gap-3">
                <div class="rounded-3 p-3 <?= $todayAttendanceDone > 0 ? 'bg-success text-white' : 'bg-warning text-dark' ?>">
                    <i class="fa-solid fa-calendar-check fa-xl"></i>
                </div>
                <div>
                    <span class="text-muted d-block small fw-semibold">Today's Register</span>
                    <h5 class="fw-bold mb-0 <?= $todayAttendanceDone > 0 ? 'text-success' : 'text-warning' ?>">
                        <?= $todayAttendanceDone > 0 ? 'Completed' : 'Pending' ?>
                    </h5>
                </div>
            </div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="card border-0 shadow-sm rounded-4 h-100 p-3 bg-white">
            <div class="d-flex align-items-center gap-3">
                <div class="rounded-3 p-3 text-white" style="background: #3b82f6;">
                    <i class="fa-solid fa-file-signature fa-xl"></i>
                </div>
                <div>
                    <span class="text-muted d-block small fw-semibold">Assessments</span>
                    <h3 class="fw-bold mb-0 text-primary"><?= count($recentAssessments) ?></h3>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Assigned Classes Cards -->
<div class="card border-0 shadow-sm rounded-4 mb-4">
    <div class="card-header bg-white border-0 py-3 px-4 d-flex justify-content-between align-items-center">
        <div>
            <h5 class="fw-bold mb-0" style="color: var(--eis-primary);">
                <i class="fa-solid fa-graduation-cap me-2"></i>My Classroom Assignments
            </h5>
            <small class="text-muted">Classes and subject curriculums currently assigned to you</small>
        </div>
    </div>
    <div class="card-body px-4 pb-4 pt-1">
        <?php if (empty($assignedClasses)): ?>
            <div class="text-center py-4">
                <i class="fa-solid fa-chalkboard-user text-muted fa-3x mb-3"></i>
                <p class="text-muted">No classes are currently assigned. Contact the administrator to set your class assignments.</p>
            </div>
        <?php else: ?>
            <div class="row g-3">
                <?php foreach ($assignedClasses as $ac): ?>
                    <div class="col-md-6 col-xl-4">
                        <div class="card h-100 border rounded-4 p-3 shadow-none hover-lift" style="background: #fdfdf9;">
                            <div class="d-flex justify-content-between align-items-start mb-2">
                                <div>
                                    <h6 class="fw-bold mb-0" style="color: var(--eis-primary); font-size: 1.05rem;">
                                        <?= View::e($ac['class_name']) ?>
                                    </h6>
                                    <span class="badge rounded-pill text-dark border" style="background: var(--eis-accent); font-size: 0.72rem;">
                                        <?= View::e($ac['class_nickname'] ?: 'Class') ?>
                                    </span>
                                </div>
                                <?php if (!empty($ac['is_class_teacher'])): ?>
                                    <span class="badge bg-success-subtle text-success border border-success-subtle" style="font-size: 0.7rem;">
                                        <i class="fa-solid fa-star me-1"></i>Class Teacher
                                    </span>
                                <?php endif; ?>
                            </div>

                            <div class="my-2">
                                <small class="text-muted d-block mb-1" style="font-size: 0.75rem; text-transform: uppercase; font-weight: 600;">Teaching Subjects:</small>
                                <div class="d-flex flex-wrap gap-1">
                                    <?php foreach ($ac['subjects'] as $sub): ?>
                                        <span class="badge bg-white text-secondary border" style="font-size: 0.75rem;">
                                            <?= View::e($sub['name']) ?>
                                        </span>
                                    <?php endforeach; ?>
                                </div>
                            </div>

                            <div class="mt-auto pt-3 border-top d-flex gap-2">
                                <a href="<?= View::url('/teacher/attendance/take?class_id=' . $ac['class_id']) ?>" class="btn btn-sm btn-outline-success flex-fill" style="font-size: 0.78rem;">
                                    <i class="fa-solid fa-clipboard-user me-1"></i> Register
                                </a>
                                <?php if ($canAssessments): ?>
                                    <a href="<?= View::url('/teacher/assessments?class_id=' . $ac['class_id']) ?>" class="btn btn-sm btn-outline-primary flex-fill" style="font-size: 0.78rem;">
                                        <i class="fa-solid fa-pen-ruler me-1"></i> Marks
                                    </a>
                                <?php endif; ?>
                                <?php if ($canReportCards): ?>
                                    <a href="<?= View::url('/teacher/report-cards?class_id=' . $ac['class_id']) ?>" class="btn btn-sm btn-outline-secondary flex-fill" style="font-size: 0.78rem;">
                                        <i class="fa-solid fa-file-lines me-1"></i> Reports
                                    </a>
                                <?php elseif ($canRecords): ?>
                                    <a href="<?= View::url('/teacher/students?class_id=' . $ac['class_id']) ?>" class="btn btn-sm btn-outline-primary flex-fill" style="font-size: 0.78rem;">
                                        <i class="fa-solid fa-folder-open me-1"></i> Records
                                    </a>
                                <?php else: ?>
                                    <a href="<?= View::url('/teacher/movements?class_id=' . $ac['class_id']) ?>" class="btn btn-sm btn-outline-primary flex-fill" style="font-size: 0.78rem;">
                                        <i class="fa-solid fa-car-side me-1"></i> Movement
                                    </a>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</div>

<!-- ==================================================== -->
<!-- Classroom Student Drop-off Register (Requirement 1.3 & 10) -->
<!-- ==================================================== -->
<div class="card border-0 shadow-sm rounded-4 mb-4 overflow-hidden" style="border-left: 5px solid #10b981 !important;">
    <div class="card-header bg-white border-0 py-3 px-4 d-flex justify-content-between align-items-center">
        <div>
            <h5 class="fw-bold mb-0 text-dark">
                <i class="fa-solid fa-sun me-2 text-warning"></i>Classroom Student Drop-off Register &bull; <?= date('d F Y') ?>
            </h5>
            <small class="text-muted">Morning arrival status for students in your assigned classes</small>
        </div>
        <div class="d-flex align-items-center gap-2">
            <span class="badge bg-success-subtle text-success border border-success-subtle px-3 py-1">
                <i class="fa-solid fa-check me-1"></i>Signed In: <?= (int)($dropOffStats['signed_in'] ?? 0) ?>
            </span>
            <span class="badge bg-warning-subtle text-warning border border-warning-subtle px-3 py-1">
                <i class="fa-solid fa-clock me-1"></i>Not Signed In: <?= (int)($dropOffStats['unsigned'] ?? 0) ?>
            </span>
        </div>
    </div>
    <div class="card-body p-0">
        <?php if (empty($classDropOffs)): ?>
            <div class="text-center py-4 text-muted">
                <p class="mb-0">No assigned class student rosters available.</p>
            </div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0" style="font-size: 0.88rem;">
                    <thead class="table-light" style="font-size: 0.75rem; text-transform: uppercase;">
                        <tr>
                            <th class="ps-4">Student</th>
                            <th>Class</th>
                            <th>Drop-off &amp; Time</th>
                            <th>Attendance Register</th>
                            <th>Signed In By</th>
                            <th class="pe-4 text-end">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($classDropOffs as $cId => $roster): ?>
                            <?php foreach ($roster as $st): ?>
                                <tr>
                                    <td class="ps-4">
                                        <div class="d-flex align-items-center gap-2">
                                            <?php if (!empty($st['photo'])): ?>
                                                <img src="<?= View::asset($st['photo']) ?>" alt="Photo" class="rounded-circle object-fit-cover" style="width: 34px; height: 34px;">
                                            <?php else: ?>
                                                <div class="rounded-circle bg-light border d-flex align-items-center justify-content-center text-muted fw-bold" style="width: 34px; height: 34px; font-size: 0.85rem;">
                                                    <?= strtoupper(substr($st['first_name'], 0, 1)) ?>
                                                </div>
                                            <?php endif; ?>
                                            <div>
                                                <span class="fw-bold text-dark"><?= View::e($st['first_name'] . ' ' . $st['last_name']) ?></span>
                                                <small class="text-muted d-block"><?= View::e($st['student_code']) ?></small>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <span class="badge bg-light text-dark border">
                                            <?= View::e($st['class_nickname'] ?: $st['class_name']) ?>
                                        </span>
                                    </td>
                                    <td>
                                        <?php if ($st['is_signed_in']): ?>
                                            <span class="badge bg-success-subtle text-success border border-success-subtle px-2 py-1">
                                                <i class="fa-solid fa-circle-check me-1"></i>Signed In
                                            </span>
                                            <div class="mt-1">
                                                <span class="badge bg-light text-dark border font-monospace">
                                                    <?= View::formatTime($st['sign_in_time']) ?>
                                                </span>
                                            </div>
                                        <?php else: ?>
                                            <span class="badge bg-warning-subtle text-warning border border-warning-subtle px-2 py-1">
                                                <i class="fa-solid fa-clock me-1"></i>Not Signed In
                                            </span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <?php if (!empty($st['attendance_status']) && $st['attendance_status'] === 'Present'): ?>
                                            <span class="badge bg-success-subtle text-success border border-success-subtle px-2 py-1">
                                                <i class="fa-solid fa-circle-check me-1"></i>Present
                                            </span>
                                            <?php if (($st['sign_in_method'] ?? '') === 'Parent'): ?>
                                                <span class="badge bg-light text-success border ms-1" style="font-size: 0.68rem;" title="Marked by parent upon arrival">
                                                    <i class="fa-solid fa-bolt text-warning me-1"></i>Parent
                                                </span>
                                            <?php endif; ?>
                                        <?php elseif (!empty($st['attendance_status'])): ?>
                                            <span class="badge bg-info-subtle text-info border border-info-subtle px-2 py-1">
                                                <?= View::e($st['attendance_status']) ?>
                                            </span>
                                        <?php else: ?>
                                            <span class="badge bg-light text-muted border">Unrecorded</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <?php if ($st['is_signed_in']): ?>
                                            <div class="text-dark fw-semibold" style="font-size: 0.82rem;"><?= View::e($st['signed_in_by_name']) ?></div>
                                            <small class="text-muted"><?= View::e($st['sign_in_method']) ?></small>
                                        <?php else: ?>
                                            <span class="text-muted">&mdash;</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="pe-4 text-end">
                                        <?php if (!$st['is_signed_in']): ?>
                                            <button type="button" class="btn btn-sm btn-success px-3 shadow-sm" data-bs-toggle="modal" data-bs-target="#teacherDropModal-<?= $st['student_id'] ?>">
                                                <i class="fa-solid fa-check me-1"></i> Sign In &amp; Mark Present
                                            </button>

                                            <!-- Teacher Drop-off Modal -->
                                            <div class="modal fade" id="teacherDropModal-<?= $st['student_id'] ?>" tabindex="-1" aria-hidden="true">
                                                <div class="modal-dialog modal-dialog-centered">
                                                    <div class="modal-content border-0 shadow-lg rounded-4 text-start">
                                                        <form action="<?= View::url('/teacher/drop-off/sign-in') ?>" method="POST">
                                                            <?= View::csrfField() ?>
                                                            <input type="hidden" name="student_id" value="<?= $st['student_id'] ?>">

                                                            <div class="modal-header border-0 pb-0 pt-4 px-4">
                                                                <h5 class="fw-bold mb-0 text-dark">
                                                                    <i class="fa-solid fa-sun me-2 text-warning"></i>Teacher Sign-in &bull; Morning Drop-off
                                                                </h5>
                                                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                            </div>
                                                            <div class="modal-body p-4">
                                                                <p class="text-muted mb-3">
                                                                    Sign in <strong><?= View::e($st['first_name'] . ' ' . $st['last_name']) ?></strong> (<?= View::e($st['class_nickname'] ?: $st['class_name']) ?>) for morning arrival?
                                                                </p>
                                                                <div class="p-3 bg-light rounded-3 border mb-3 small">
                                                                    <div><strong>Date:</strong> <?= date('d M Y') ?></div>
                                                                    <div><strong>Time:</strong> <?= date('h:i A') ?> (Server Timestamp)</div>
                                                                    <div><strong>Signed in by:</strong> <?= View::e(($teacher['first_name'] ?? '') . ' ' . ($teacher['last_name'] ?? '')) ?> (Class Teacher)</div>
                                                                </div>
                                                                <div class="mb-3">
                                                                    <label class="form-label small fw-bold">Remarks / Teacher Notes</label>
                                                                    <input type="text" name="remarks" class="form-control form-control-sm" placeholder="e.g. Arrived on foot, reported late due to rain...">
                                                                </div>
                                                            </div>
                                                            <div class="modal-footer border-0 pt-0 px-4 pb-4">
                                                                <button type="button" class="btn btn-light border" data-bs-dismiss="modal">Cancel</button>
                                                                <button type="submit" class="btn btn-success px-4">
                                                                    <i class="fa-solid fa-check me-1"></i> Complete Sign-in
                                                                </button>
                                                            </div>
                                                        </form>
                                                    </div>
                                                </div>
                                            </div>
                                        <?php else: ?>
                                            <span class="text-success small fw-semibold"><i class="fa-solid fa-check-double me-1"></i>Complete</span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</div>

<!-- Two-Column Section: Recent Assessments & Quick Links -->
<div class="row g-4">
    <?php if ($canAssessments): ?>
    <!-- Left: Recent Assessments -->
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm rounded-4 h-100">
            <div class="card-header bg-white border-0 py-3 px-4 d-flex justify-content-between align-items-center">
                <h5 class="fw-bold mb-0" style="color: var(--eis-primary);">
                    <i class="fa-solid fa-list-check me-2"></i>Recent Assessments & Marks
                </h5>
                <a href="<?= View::url('/teacher/assessments') ?>" class="btn btn-sm btn-link text-decoration-none" style="color: var(--eis-primary);">
                    View All <i class="fa-solid fa-arrow-right ms-1"></i>
                </a>
            </div>
            <div class="card-body p-0">
                <?php if (empty($recentAssessments)): ?>
                    <div class="text-center py-4">
                        <i class="fa-solid fa-square-poll-vertical text-muted fa-2x mb-2"></i>
                        <p class="text-muted small">No assessments created yet. Click "New Assessment" to begin recording student marks.</p>
                    </div>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr style="font-size: 0.8rem; text-transform: uppercase;">
                                    <th class="ps-4">Title & Subject</th>
                                    <th>Class</th>
                                    <th>Type</th>
                                    <th>Graded</th>
                                    <th>Date</th>
                                    <th class="text-end pe-4">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($recentAssessments as $ra): ?>
                                    <tr>
                                        <td class="ps-4">
                                            <div class="fw-semibold text-dark"><?= View::e($ra['title']) ?></div>
                                            <small class="text-muted"><?= View::e($ra['subject_name']) ?></small>
                                        </td>
                                        <td>
                                            <span class="badge bg-light text-dark border">
                                                <?= View::e($ra['class_nickname'] ?: $ra['class_name']) ?>
                                            </span>
                                        </td>
                                        <td>
                                            <span class="badge bg-info-subtle text-info border border-info-subtle">
                                                <?= View::e($ra['assessment_type']) ?>
                                            </span>
                                        </td>
                                        <td>
                                            <span class="small fw-semibold"><?= (int)$ra['graded_count'] ?> / <?= (int)$ra['total_class_students'] ?></span>
                                            <div class="progress mt-1" style="height: 4px; width: 60px;">
                                                <?php $pct = $ra['total_class_students'] > 0 ? ($ra['graded_count'] / $ra['total_class_students']) * 100 : 0; ?>
                                                <div class="progress-bar bg-success" style="width: <?= $pct ?>%;"></div>
                                            </div>
                                        </td>
                                        <td>
                                            <small class="text-muted"><?= date('d M Y', strtotime($ra['assessment_date'])) ?></small>
                                        </td>
                                        <td class="text-end pe-4">
                                            <a href="<?= View::url('/teacher/assessments/marks/' . $ra['id']) ?>" class="btn btn-sm btn-primary-eis py-1 px-2" style="font-size: 0.78rem;">
                                                <i class="fa-solid fa-pen-to-square me-1"></i> Marks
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
    </div>
    <?php endif; ?>

    <!-- Right: Quick Actions & Materials -->
    <div class="<?= $canAssessments ? 'col-lg-4' : 'col-12' ?>">
        <div class="card border-0 shadow-sm rounded-4 mb-4">
            <div class="card-header bg-white border-0 py-3 px-4">
                <h5 class="fw-bold mb-0" style="color: var(--eis-primary);">
                    <i class="fa-solid fa-bolt me-2"></i>Quick Actions
                </h5>
            </div>
            <div class="card-body p-4 pt-1">
                <div class="d-grid gap-2">
                    <a href="<?= View::url('/teacher/attendance/take') ?>" class="btn btn-light text-start p-3 border rounded-3 d-flex align-items-center gap-3 hover-lift">
                        <div class="p-2 rounded-2 bg-success text-white">
                            <i class="fa-solid fa-clipboard-user"></i>
                        </div>
                        <div>
                            <div class="fw-semibold text-dark">Take Attendance</div>
                            <small class="text-muted">Record today's student presence</small>
                        </div>
                    </a>
                    <a href="<?= View::url('/teacher/movements') ?>" class="btn btn-light text-start p-3 border rounded-3 d-flex align-items-center gap-3 hover-lift">
                        <div class="p-2 rounded-2 bg-info text-white">
                            <i class="fa-solid fa-car-side"></i>
                        </div>
                        <div>
                            <div class="fw-semibold text-dark">Pickup &amp; Drop-off Monitor</div>
                            <small class="text-muted">Manage morning arrivals &amp; gate pickups</small>
                        </div>
                    </a>
                    <?php if ($canRecords): ?>
                    <a href="<?= View::url('/teacher/students') ?>" class="btn btn-light text-start p-3 border rounded-3 d-flex align-items-center gap-3 hover-lift">
                        <div class="p-2 rounded-2 text-white" style="background: var(--eis-primary);">
                            <i class="fa-solid fa-folder-open"></i>
                        </div>
                        <div>
                            <div class="fw-semibold text-dark">Student Academic Records</div>
                            <small class="text-muted">Inspect academic work, grades &amp; attendance</small>
                        </div>
                    </a>
                    <?php endif; ?>
                    <?php if ($canAssessments): ?>
                    <a href="<?= View::url('/teacher/assessments') ?>" class="btn btn-light text-start p-3 border rounded-3 d-flex align-items-center gap-3 hover-lift">
                        <div class="p-2 rounded-2 text-white" style="background: var(--eis-primary);">
                            <i class="fa-solid fa-square-poll-vertical"></i>
                        </div>
                        <div>
                            <div class="fw-semibold text-dark">New Assessment</div>
                            <small class="text-muted">Create quiz, test or exam entry</small>
                        </div>
                    </a>
                    <?php endif; ?>
                    <?php if ($canReportCards): ?>
                    <a href="<?= View::url('/teacher/report-cards') ?>" class="btn btn-light text-start p-3 border rounded-3 d-flex align-items-center gap-3 hover-lift">
                        <div class="p-2 rounded-2 text-dark" style="background: var(--eis-accent);">
                            <i class="fa-solid fa-file-signature"></i>
                        </div>
                        <div>
                            <div class="fw-semibold text-dark">Term Report Cards</div>
                            <small class="text-muted">Generate, review &amp; approve term reports</small>
                        </div>
                    </a>
                    <?php endif; ?>
                    <?php if ($canLearning): ?>
                    <a href="<?= View::url('/teacher/learning') ?>" class="btn btn-light text-start p-3 border rounded-3 d-flex align-items-center gap-3 hover-lift">
                        <div class="p-2 rounded-2 bg-primary text-white">
                            <i class="fa-solid fa-file-arrow-up"></i>
                        </div>
                        <div>
                            <div class="fw-semibold text-dark">Upload Materials</div>
                            <small class="text-muted">Share homework and study notes</small>
                        </div>
                    </a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
var teacherAudioCtx = null;
var teacherSoundEnabled = true; // Auto-enabled by default so teacher doesn't miss gate arrivals
var alertedTeacherArrivals = new Set();

// Pre-populate already known on-campus pickups to avoid repeat alerts on refresh
<?php if (!empty($approachingPickups)): ?>
    <?php foreach ($approachingPickups as $p): ?>
        <?php if ($p['status'] === 'Parent on Campus'): ?>
            alertedTeacherArrivals.add(<?= (int)$p['id'] ?>);
        <?php endif; ?>
    <?php endforeach; ?>
<?php endif; ?>

function initTeacherAudio() {
    if (!teacherAudioCtx) {
        teacherAudioCtx = new (window.AudioContext || window.webkitAudioContext)();
    }
    if (teacherAudioCtx.state === 'suspended') {
        teacherAudioCtx.resume();
    }
}
document.addEventListener('click', initTeacherAudio, { passive: true });
document.addEventListener('touchstart', initTeacherAudio, { passive: true });

function toggleTeacherSound() {
    teacherSoundEnabled = !teacherSoundEnabled;
    try {
        localStorage.setItem('teacher_sound_enabled', teacherSoundEnabled ? '1' : '0');
    } catch(e) {}

    var btn = document.getElementById('btn-teacher-sound');
    var icon = document.getElementById('teacher-sound-icon');
    var label = document.getElementById('teacher-sound-label');

    if (teacherSoundEnabled) {
        initTeacherAudio();
        playTeacherChime(587.33, 880);
        if (btn) btn.className = 'btn btn-success shadow-sm';
        if (icon) icon.className = 'fa-solid fa-volume-high me-1 text-white';
        if (label) label.innerText = 'ARRIVAL SOUND ON';
    } else {
        if (btn) btn.className = 'btn btn-outline-secondary shadow-sm';
        if (icon) icon.className = 'fa-solid fa-volume-xmark me-1 text-danger';
        if (label) label.innerText = 'ENABLE ARRIVAL SOUND';
    }
}

// Restore saved sound preference
try {
    if (localStorage.getItem('teacher_sound_enabled') === '0') {
        teacherSoundEnabled = false;
        var btn = document.getElementById('btn-teacher-sound');
        var icon = document.getElementById('teacher-sound-icon');
        var label = document.getElementById('teacher-sound-label');
        if (btn) btn.className = 'btn btn-outline-secondary shadow-sm';
        if (icon) icon.className = 'fa-solid fa-volume-xmark me-1 text-danger';
        if (label) label.innerText = 'ENABLE ARRIVAL SOUND';
    } else {
        teacherSoundEnabled = true;
        var btn = document.getElementById('btn-teacher-sound');
        var icon = document.getElementById('teacher-sound-icon');
        var label = document.getElementById('teacher-sound-label');
        if (btn) btn.className = 'btn btn-success shadow-sm';
        if (icon) icon.className = 'fa-solid fa-volume-high me-1 text-white';
        if (label) label.innerText = 'ARRIVAL SOUND ON';
    }
} catch(e) {}

function playTeacherChime(f1, f2) {
    initTeacherAudio();
    if (!teacherAudioCtx) return;
    try {
        var now = teacherAudioCtx.currentTime;
        var osc = teacherAudioCtx.createOscillator();
        var gain = teacherAudioCtx.createGain();
        osc.type = 'sine';
        osc.frequency.setValueAtTime(f1, now);
        gain.gain.setValueAtTime(0.25, now);
        gain.gain.exponentialRampToValueAtTime(0.01, now + 0.35);
        osc.connect(gain);
        gain.connect(teacherAudioCtx.destination);
        osc.start(now);
        osc.stop(now + 0.35);

        var osc2 = teacherAudioCtx.createOscillator();
        var gain2 = teacherAudioCtx.createGain();
        osc2.type = 'triangle';
        osc2.frequency.setValueAtTime(f2, now + 0.15);
        gain2.gain.setValueAtTime(0.3, now + 0.15);
        gain2.gain.exponentialRampToValueAtTime(0.01, now + 0.55);
        osc2.connect(gain2);
        gain2.connect(teacherAudioCtx.destination);
        osc2.start(now + 0.15);
        osc2.stop(now + 0.55);
    } catch(e) {
        console.warn('Teacher audio chime error:', e);
    }
}

// Live polling for approaching pickups & campus gate arrivals
function pollTeacherPickupFeed() {
    fetch('<?= View::url('/teacher/pickup/live-feed') ?>', {
        headers: { 'X-Requested-With': 'XMLHttpRequest' }
    })
    .then(function(res) { return res.json(); })
    .then(function(data) {
        if (!data.success) return;
        var pickups = data.approachingPickups || [];
        var newArrivals = [];

        pickups.forEach(function(item) {
            if (item.status === 'Parent on Campus') {
                if (!alertedTeacherArrivals.has(Number(item.id))) {
                    alertedTeacherArrivals.add(Number(item.id));
                    newArrivals.push(item);
                }
            }
        });

        if (newArrivals.length > 0) {
            // 1. Play Sound Chime!
            if (teacherSoundEnabled) {
                playTeacherChime(587.33, 880);
            }

            // 2. Show Gate Arrival Alert Banner
            var banner = document.getElementById('teacherArrivalAlertBanner');
            var title = document.getElementById('teacherArrivalTitle');
            var msg = document.getElementById('teacherArrivalMsg');

            var names = newArrivals.map(function(a) {
                return (a.student_first_name + ' ' + a.student_last_name + ' (' + (a.class_nickname || a.class_name) + ')');
            }).join(', ');

            if (title) title.innerText = 'Parent at Campus Gate: ' + names;
            if (msg) msg.innerText = 'Parent ' + (newArrivals[0].person_name || 'Parent') + ' has arrived at the gate! Please prepare ' + newArrivals[0].student_first_name + ' for dismissal.';
            if (banner) banner.classList.remove('d-none');
        }

        // Dynamically update the approaching pickups section
        updateTeacherApproachingUI(pickups);
    })
    .catch(function(err) {
        console.warn('Teacher live feed poll error:', err);
    });
}

function updateTeacherApproachingUI(pickups) {
    var container = document.getElementById('teacherApproachingContainer');
    if (!container) return;

    if (!pickups || pickups.length === 0) {
        container.innerHTML = '';
        return;
    }

    var html = '<div class="card border-0 shadow-sm rounded-4 mb-4 overflow-hidden" style="border-left: 5px solid #f59e0b !important; background: #fffdf5;">' +
        '<div class="card-body p-3 px-4">' +
        '<div class="d-flex align-items-center justify-content-between mb-2">' +
        '<div class="d-flex align-items-center gap-2 text-warning-emphasis fw-bold">' +
        '<i class="fa-solid fa-bell fa-shake"></i>' +
        '<span>STUDENT DISMISSAL ALERTS &bull; PARENT APPROACHING / ON CAMPUS</span>' +
        '</div>' +
        '<span class="badge bg-warning text-dark">' + pickups.length + ' Active</span>' +
        '</div>' +
        '<div class="row g-2">';

    pickups.forEach(function(p) {
        var badgeClass = p.status === 'Parent on Campus' ? 'bg-danger text-white' :
            (p.status === 'Preparing Student for Handover' ? 'bg-info text-dark' : 'bg-warning text-dark');

        html += '<div class="col-md-6">' +
            '<div class="p-2 px-3 rounded-3 bg-white border d-flex align-items-center justify-content-between">' +
            '<div>' +
            '<span class="fw-bold text-dark">' + escapeHtml(p.student_first_name + ' ' + p.student_last_name) + '</span>' +
            '<small class="text-muted d-block">' + escapeHtml(p.class_nickname || p.class_name) + ' &bull; Picked up by: ' + escapeHtml(p.person_name || 'Parent') + '</small>' +
            '</div>' +
            '<span class="badge ' + badgeClass + '">' + escapeHtml(p.status) + '</span>' +
            '</div>' +
            '</div>';
    });

    html += '</div></div></div>';
    container.innerHTML = html;
}

function escapeHtml(text) {
    if (!text) return '';
    var map = { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#039;' };
    return String(text).replace(/[&<>"']/g, function(m) { return map[m]; });
}

// Start live polling every 4 seconds
setInterval(pollTeacherPickupFeed, 4000);
</script>
