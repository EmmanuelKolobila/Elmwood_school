<?php
use App\Helpers\Session;
use App\Helpers\View;

$totalDays = (int)($attendanceSummary['total_days'] ?? 0);
$presentDays = (int)($attendanceSummary['present_days'] ?? 0);
$absentDays = (int)($attendanceSummary['absent_days'] ?? 0);
$lateDays = (int)($attendanceSummary['late_days'] ?? 0);
$attRate = $totalDays > 0 ? round(($presentDays / $totalDays) * 100) : 0;
?>
<div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
    <a href="<?= View::url('/teacher/students') ?>" class="btn btn-sm btn-light border">
        <i class="fa-solid fa-arrow-left me-1"></i> Back to Student Records
    </a>
    <span class="badge bg-light text-dark border">Viewing as: <?= View::e($roleLabel ?? 'Teacher') ?></span>
</div>

<!-- Student Profile Banner -->
<div class="card border-0 shadow-sm rounded-4 mb-4">
    <div class="card-body p-4">
        <div class="row align-items-center g-3">
            <div class="col-md-7 d-flex align-items-center gap-3">
                <?php if (!empty($student['photo'])): ?>
                    <img src="<?= View::asset($student['photo']) ?>" alt="" style="width: 72px; height: 72px; border-radius: 50%; object-fit: cover; border: 3px solid var(--eis-primary-subtle);">
                <?php else: ?>
                    <div style="width: 72px; height: 72px; border-radius: 50%; background: var(--eis-primary-subtle); color: var(--eis-primary); display: flex; align-items: center; justify-content: center; font-weight: 800; font-size: 1.6rem;">
                        <?= strtoupper(substr($student['first_name'] ?? 'S', 0, 1)) ?>
                    </div>
                <?php endif; ?>
                <div>
                    <h2 class="h4 fw-bold mb-1" style="color: var(--eis-primary);">
                        <?= View::e(($student['first_name'] ?? '') . ' ' . ($student['last_name'] ?? '')) ?>
                    </h2>
                    <div class="d-flex flex-wrap gap-2 small text-muted">
                        <span class="badge bg-light text-dark border"><?= View::e($student['student_id'] ?? '') ?></span>
                        <span class="badge bg-success-subtle text-success border border-success-subtle">
                            <?= View::e($student['class_name'] ?? '') ?><?= !empty($student['class_nickname']) ? ' (' . View::e($student['class_nickname']) . ')' : '' ?>
                        </span>
                        <span class="badge bg-info-subtle text-info border border-info-subtle"><?= View::e($student['department_name'] ?? '') ?></span>
                    </div>
                </div>
            </div>
            <div class="col-md-5 text-md-end">
                <div class="small text-muted mb-1">Today's Campus Movement Status</div>
                <div class="d-flex flex-wrap gap-2 justify-content-md-end">
                    <?php if (!empty($todayDropOff)): ?>
                        <span class="badge bg-success-subtle text-success border border-success-subtle">
                            <i class="fa-solid fa-sun me-1"></i>Signed In <?= date('h:i A', strtotime($todayDropOff['sign_in_time'])) ?>
                        </span>
                    <?php else: ?>
                        <span class="badge bg-warning-subtle text-dark border border-warning-subtle">
                            <i class="fa-solid fa-clock me-1"></i>Drop-off Pending
                        </span>
                    <?php endif; ?>

                    <?php if (!empty($todayPickup)): ?>
                        <span class="badge bg-primary-subtle text-primary border border-primary-subtle">
                            <i class="fa-solid fa-car-side me-1"></i>Pickup: <?= View::e($todayPickup['status']) ?>
                        </span>
                    <?php else: ?>
                        <span class="badge bg-light text-muted border">No Pickup Queue Today</span>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Summary KPIs -->
<div class="row g-3 mb-4">
    <div class="col-6 col-md-3">
        <div class="card border-0 shadow-sm rounded-4 p-3 h-100">
            <span class="text-muted small fw-semibold">Attendance Rate</span>
            <h3 class="fw-bold mb-0 mt-1" style="color: var(--eis-primary);"><?= $totalDays > 0 ? $attRate . '%' : 'N/A' ?></h3>
            <small class="text-muted"><?= $presentDays ?> present / <?= $totalDays ?> days</small>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card border-0 shadow-sm rounded-4 p-3 h-100">
            <span class="text-muted small fw-semibold">Late / Absent</span>
            <h3 class="fw-bold mb-0 mt-1 text-dark"><?= $lateDays ?> / <?= $absentDays ?></h3>
            <small class="text-muted">Recorded sessions</small>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card border-0 shadow-sm rounded-4 p-3 h-100">
            <span class="text-muted small fw-semibold">Assessments</span>
            <h3 class="fw-bold mb-0 mt-1 text-primary"><?= count($examResults ?? []) ?></h3>
            <small class="text-muted">Exam &amp; test entries</small>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card border-0 shadow-sm rounded-4 p-3 h-100">
            <span class="text-muted small fw-semibold">Report Cards</span>
            <h3 class="fw-bold mb-0 mt-1 text-success"><?= count($reportCards ?? []) ?></h3>
            <small class="text-muted">Generated term reports</small>
        </div>
    </div>
</div>

<!-- Assessment & Exam Marks -->
<div class="card border-0 shadow-sm rounded-4 mb-4">
    <div class="card-header bg-white border-0 py-3 px-4 d-flex justify-content-between align-items-center">
        <h5 class="fw-bold mb-0" style="color: var(--eis-primary);">
            <i class="fa-solid fa-pen-ruler me-2"></i>Assessment &amp; Exam Performance
        </h5>
    </div>
    <div class="card-body p-0">
        <?php if (empty($examResults)): ?>
            <div class="text-center py-4 text-muted small">No examination or assessment marks recorded yet.</div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light" style="font-size: 0.78rem; text-transform: uppercase;">
                        <tr>
                            <th class="ps-4">Assessment &amp; Subject</th>
                            <th>Type</th>
                            <th>Score</th>
                            <th>Grade / Remarks</th>
                            <th class="text-end pe-4">Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($examResults as $er): ?>
                            <tr>
                                <td class="ps-4">
                                    <div class="fw-semibold text-dark"><?= View::e($er['assessment_title'] ?? '') ?></div>
                                    <small class="text-muted"><?= View::e($er['subject_name'] ?? '') ?></small>
                                </td>
                                <td><span class="badge bg-info-subtle text-info border border-info-subtle"><?= View::e($er['assessment_type'] ?? '') ?></span></td>
                                <td class="fw-bold">
                                    <?= $er['marks_obtained'] !== null ? View::e((string)$er['marks_obtained']) . ' / ' . View::e((string)($er['max_marks'] ?? 100)) : '<span class="text-muted">Ungraded</span>' ?>
                                </td>
                                <td>
                                    <?php if (!empty($er['grade'])): ?>
                                        <span class="badge bg-primary-subtle text-primary border border-primary-subtle me-1"><?= View::e($er['grade']) ?></span>
                                    <?php endif; ?>
                                    <small class="text-muted"><?= View::e($er['remarks'] ?? '') ?></small>
                                </td>
                                <td class="text-end pe-4 text-muted small">
                                    <?= !empty($er['assessment_date']) ? date('d M Y', strtotime($er['assessment_date'])) : '—' ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</div>

<!-- Term Report Cards -->
<div class="card border-0 shadow-sm rounded-4 mb-4">
    <div class="card-header bg-white border-0 py-3 px-4">
        <h5 class="fw-bold mb-0" style="color: var(--eis-primary);">
            <i class="fa-solid fa-file-signature me-2"></i>Term Report Cards
        </h5>
    </div>
    <div class="card-body p-0">
        <?php if (empty($reportCards)): ?>
            <div class="text-center py-4 text-muted small">No term report cards generated for this student yet.</div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light" style="font-size: 0.78rem; text-transform: uppercase;">
                        <tr>
                            <th class="ps-4">Term &amp; Academic Year</th>
                            <th>Approval</th>
                            <th>Parent Portal</th>
                            <th class="text-end pe-4">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($reportCards as $rc): ?>
                            <tr>
                                <td class="ps-4">
                                    <div class="fw-semibold text-dark"><?= View::e($rc['term_name'] ?? '') ?></div>
                                    <small class="text-muted"><?= View::e($rc['year_name'] ?? '') ?></small>
                                </td>
                                <td>
                                    <?php if (!empty($rc['is_approved'])): ?>
                                        <span class="badge bg-success-subtle text-success border border-success-subtle">Approved</span>
                                    <?php else: ?>
                                        <span class="badge bg-warning-subtle text-dark border border-warning-subtle">Draft</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php if (!empty($rc['is_published'])): ?>
                                        <span class="badge bg-primary-subtle text-primary border border-primary-subtle">Published</span>
                                    <?php else: ?>
                                        <span class="badge bg-light text-muted border">Unpublished</span>
                                    <?php endif; ?>
                                </td>
                                <td class="text-end pe-4">
                                    <div class="d-inline-flex flex-wrap gap-1 justify-content-end">
                                        <a href="<?= View::url('/teacher/report-cards/view/' . (int)$rc['id']) ?>" target="_blank" class="btn btn-sm btn-primary-eis py-1 px-2" style="font-size: 0.78rem;">
                                            <i class="fa-solid fa-print me-1"></i> Preview
                                        </a>
                                        <?php if (!empty($canApprove) && empty($rc['is_approved'])): ?>
                                            <form method="POST" action="<?= View::url('/teacher/report-cards/approve/' . (int)$rc['id']) ?>" class="d-inline">
                                                <input type="hidden" name="csrf_token" value="<?= View::e(Session::getCsrfToken()) ?>">
                                                <button type="submit" class="btn btn-sm btn-outline-success py-1 px-2" style="font-size: 0.78rem;">
                                                    <i class="fa-solid fa-stamp me-1"></i> Approve
                                                </button>
                                            </form>
                                        <?php endif; ?>
                                        <?php if (!empty($canPublish) && !empty($rc['is_approved']) && empty($rc['is_published'])): ?>
                                            <form method="POST" action="<?= View::url('/teacher/report-cards/publish/' . (int)$rc['id']) ?>" class="d-inline">
                                                <input type="hidden" name="csrf_token" value="<?= View::e(Session::getCsrfToken()) ?>">
                                                <button type="submit" class="btn btn-sm btn-success py-1 px-2" style="font-size: 0.78rem;">
                                                    <i class="fa-solid fa-paper-plane me-1"></i> Publish
                                                </button>
                                            </form>
                                        <?php endif; ?>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</div>

<!-- Class Academic Work & Study Materials -->
<div class="row g-4">
    <div class="col-lg-6">
        <div class="card border-0 shadow-sm rounded-4 h-100">
            <div class="card-header bg-white border-0 py-3 px-4">
                <h6 class="fw-bold mb-0" style="color: var(--eis-primary);">
                    <i class="fa-solid fa-book-open me-2"></i>Class Assignments (<?= count($assignments ?? []) ?>)
                </h6>
            </div>
            <div class="card-body pt-0">
                <?php if (empty($assignments)): ?>
                    <p class="text-muted small mb-0">No assignments posted for this class yet.</p>
                <?php else: ?>
                    <div class="list-group list-group-flush">
                        <?php foreach (array_slice($assignments, 0, 6) as $as): ?>
                            <div class="list-group-item px-0 py-2">
                                <div class="d-flex justify-content-between align-items-start">
                                    <div>
                                        <div class="fw-semibold small text-dark"><?= View::e($as['title'] ?? '') ?></div>
                                        <small class="text-muted"><?= View::e($as['subject_name'] ?? '') ?></small>
                                    </div>
                                    <small class="text-muted">Due <?= !empty($as['due_date']) ? date('d M', strtotime($as['due_date'])) : '—' ?></small>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
    <div class="col-lg-6">
        <div class="card border-0 shadow-sm rounded-4 h-100">
            <div class="card-header bg-white border-0 py-3 px-4">
                <h6 class="fw-bold mb-0" style="color: var(--eis-primary);">
                    <i class="fa-solid fa-file-arrow-down me-2"></i>Learning Materials (<?= count($materials ?? []) ?>)
                </h6>
            </div>
            <div class="card-body pt-0">
                <?php if (empty($materials)): ?>
                    <p class="text-muted small mb-0">No learning resources uploaded for this class yet.</p>
                <?php else: ?>
                    <div class="list-group list-group-flush">
                        <?php foreach (array_slice($materials, 0, 6) as $mat): ?>
                            <div class="list-group-item px-0 py-2 d-flex justify-content-between align-items-center">
                                <div>
                                    <div class="fw-semibold small text-dark"><?= View::e($mat['title'] ?? '') ?></div>
                                    <small class="text-muted"><?= View::e($mat['subject_name'] ?? '') ?></small>
                                </div>
                                <?php if (!empty($mat['file_path'])): ?>
                                    <a href="<?= View::asset($mat['file_path']) ?>" target="_blank" class="btn btn-xs btn-outline-primary py-1 px-2" style="font-size: 0.74rem;">Open</a>
                                <?php endif; ?>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
