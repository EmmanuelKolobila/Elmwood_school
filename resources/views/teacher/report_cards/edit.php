<?php
use App\Helpers\View;
use App\Helpers\Session;
use App\Helpers\Auth;

$subjects = $reportCard['subjects'] ?? [];
$isHeadTeacher = Auth::hasRole(['super_admin', 'head_teacher']);
?>
<div class="row align-items-center mb-4">
    <div class="col-md-7">
        <h2 class="h4 fw-bold mb-1" style="color: var(--eis-primary);">
            <i class="fa-solid fa-comment-pen me-2"></i>Report Card Evaluation & Comments
        </h2>
        <p class="text-muted small mb-0">
            Student: <strong><?= View::e($reportCard['first_name'] . ' ' . $reportCard['last_name']) ?></strong> (<?= View::e($reportCard['student_code']) ?>) &bull; 
            Class: <strong><?= View::e($reportCard['class_name']) ?> (<?= View::e($reportCard['class_nickname'] ?: 'Class') ?>)</strong> &bull; 
            <?= View::e($reportCard['term_name']) ?> (<?= View::e($reportCard['year_name']) ?>)
        </p>
    </div>
    <div class="col-md-5 text-md-end mt-3 mt-md-0 d-flex gap-2 justify-content-md-end">
        <a href="<?= View::url('/teacher/report-cards/view/' . $reportCard['id']) ?>" target="_blank" class="btn btn-outline-primary">
            <i class="fa-solid fa-print me-1"></i> Preview Official Card
        </a>
        <a href="<?= View::url('/teacher/report-cards?class_id=' . $reportCard['class_id']) ?>" class="btn btn-light border">
            <i class="fa-solid fa-arrow-left me-1"></i> Back
        </a>
    </div>
</div>

<!-- Subject Performance Summary Table -->
<div class="card border-0 shadow-sm rounded-4 bg-white overflow-hidden mb-4">
    <div class="card-header bg-white border-0 py-3 px-4 d-flex justify-content-between align-items-center">
        <div>
            <h5 class="fw-bold mb-0" style="color: var(--eis-primary);">Computed Subject Performance</h5>
            <small class="text-muted">Calculated from continuous assessment coursework (40%) and term examination marks (60%)</small>
        </div>
        <div class="d-flex align-items-center gap-2">
            <span class="badge bg-light text-dark border px-3 py-2">
                Attendance: <strong><?= (int)$reportCard['attendance_present'] ?> / <?= (int)$reportCard['attendance_total'] ?> Days</strong>
                <?php $attRate = $reportCard['attendance_total'] > 0 ? round(($reportCard['attendance_present'] / $reportCard['attendance_total']) * 100, 1) : 100; ?>
                (<?= $attRate ?>%)
            </span>
        </div>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light" style="font-size: 0.8rem; text-transform: uppercase;">
                    <tr>
                        <th class="ps-4">Subject</th>
                        <th>Coursework (40%)</th>
                        <th>Exam (60%)</th>
                        <th>Total Score</th>
                        <th>Grade</th>
                        <th class="pe-4">Subject Assessment</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($subjects as $sb): ?>
                        <tr>
                            <td class="ps-4">
                                <span class="fw-semibold text-dark"><?= View::e($sb['subject_name']) ?></span>
                            </td>
                            <td><?= (float)$sb['assessment_marks'] ?>%</td>
                            <td><?= (float)$sb['exam_marks'] ?>%</td>
                            <td>
                                <strong><?= (float)$sb['total_marks'] ?>%</strong>
                            </td>
                            <td>
                                <span class="badge px-3 py-1 fs-6 <?= in_array($sb['grade'], ['A*', 'A']) ? 'bg-success-subtle text-success border border-success-subtle' : (in_array($sb['grade'], ['B', 'C']) ? 'bg-info-subtle text-info border border-info-subtle' : 'bg-warning-subtle text-warning border border-warning-subtle text-dark') ?>">
                                    <?= View::e($sb['grade']) ?>
                                </span>
                            </td>
                            <td class="pe-4">
                                <small class="text-muted"><?= View::e($sb['teacher_remarks'] ?: '-') ?></small>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Comments Form -->
<div class="card border-0 shadow-sm rounded-4 bg-white p-4 mb-4">
    <h5 class="fw-bold mb-3" style="color: var(--eis-primary);">
        <i class="fa-solid fa-pen-fancy me-2"></i>Official Report Card Remarks
    </h5>
    <form method="POST" action="<?= View::url('/teacher/report-cards/comments/' . $reportCard['id']) ?>">
        <input type="hidden" name="csrf_token" value="<?= View::e(Session::getCsrfToken()) ?>">

        <div class="mb-4">
            <label class="form-label fw-semibold">
                <i class="fa-solid fa-user-tie text-success me-1"></i>Class Teacher Comments & Recommendations:
            </label>
            <textarea name="teacher_comments" class="form-control" rows="4" placeholder="Enter personalized academic feedback, social growth, behavior, and recommendations for next term..."><?= View::e($reportCard['teacher_comments'] ?? '') ?></textarea>
            <small class="text-muted">These comments will be displayed prominently on the student's official printed and portal report card.</small>
        </div>

        <?php if ($isHeadTeacher): ?>
            <div class="mb-4 p-3 rounded-3 border bg-light">
                <label class="form-label fw-semibold">
                    <i class="fa-solid fa-signature text-primary me-1"></i>Head Teacher General Remarks & Endorsement:
                </label>
                <textarea name="head_teacher_comments" class="form-control" rows="3" placeholder="Head teacher overall assessment and signature endorsement..."><?= View::e($reportCard['head_teacher_comments'] ?? '') ?></textarea>
            </div>
        <?php else: ?>
            <?php if (!empty($reportCard['head_teacher_comments'])): ?>
                <div class="p-3 rounded-3 border bg-light mb-4">
                    <label class="form-label fw-semibold text-muted">Head Teacher Remarks:</label>
                    <p class="mb-0 text-dark"><?= View::e($reportCard['head_teacher_comments']) ?></p>
                </div>
            <?php endif; ?>
        <?php endif; ?>

        <div class="text-end">
            <button type="submit" class="btn btn-primary-eis px-4 py-2 shadow-sm fw-semibold">
                <i class="fa-solid fa-floppy-disk me-1"></i> Save Comments
            </button>
        </div>
    </form>
</div>
