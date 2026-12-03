<?php
use App\Helpers\View;
use App\Helpers\Session;
?>
<div class="row align-items-center mb-4">
    <div class="col-md-7">
        <h2 class="h4 fw-bold mb-1" style="color: var(--eis-primary);">
            <i class="fa-solid fa-square-poll-vertical me-2"></i>Assessments & Gradebook
        </h2>
        <p class="text-muted small mb-0">
            Create quizzes, tests, assignments, exams, and record student grades
        </p>
    </div>
    <div class="col-md-5 text-md-end mt-3 mt-md-0">
        <button type="button" class="btn btn-primary-eis shadow-sm" data-bs-toggle="modal" data-bs-target="#newAssessmentModal">
            <i class="fa-solid fa-plus me-1"></i> New Assessment
        </button>
    </div>
</div>

<!-- Assessments Table Card -->
<div class="card border-0 shadow-sm rounded-4 bg-white overflow-hidden mb-4">
    <div class="card-header bg-white border-0 py-3 px-4 d-flex justify-content-between align-items-center">
        <div>
            <h5 class="fw-bold mb-0" style="color: var(--eis-primary);">Assessment Schedule & Marks</h5>
            <small class="text-muted"><?= count($assessments) ?> assessment activities registered</small>
        </div>
    </div>
    <div class="card-body p-0">
        <?php if (empty($assessments)): ?>
            <div class="text-center py-5">
                <i class="fa-solid fa-pen-ruler text-muted fa-3x mb-3"></i>
                <p class="text-muted">No assessments created yet. Click "New Assessment" to schedule a test or assignment.</p>
            </div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light" style="font-size: 0.8rem; text-transform: uppercase;">
                        <tr>
                            <th class="ps-4">Title & Subject</th>
                            <th>Class</th>
                            <th>Assessment Type</th>
                            <th>Max Marks</th>
                            <th>Grading Progress</th>
                            <th>Date</th>
                            <th class="text-end pe-4">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($assessments as $a): ?>
                            <tr>
                                <td class="ps-4">
                                    <div class="fw-semibold text-dark"><?= View::e($a['title']) ?></div>
                                    <small class="text-muted"><?= View::e($a['subject_name']) ?> (<?= View::e($a['subject_code']) ?>)</small>
                                </td>
                                <td>
                                    <span class="badge bg-light text-dark border">
                                        <?= View::e($a['class_name']) ?> (<?= View::e($a['class_nickname'] ?: 'Class') ?>)
                                    </span>
                                </td>
                                <td>
                                    <span class="badge bg-info-subtle text-info border border-info-subtle">
                                        <?= View::e($a['assessment_type']) ?>
                                    </span>
                                </td>
                                <td>
                                    <span class="fw-semibold"><?= (float)$a['max_marks'] ?></span> <small class="text-muted">pts</small>
                                </td>
                                <td>
                                    <?php 
                                        $graded = (int)($a['graded_students_count'] ?? 0);
                                        $total = (int)($a['total_class_students'] ?? 1);
                                        $pct = $total > 0 ? round(($graded / $total) * 100) : 0;
                                    ?>
                                    <div class="d-flex align-items-center gap-2">
                                        <div class="progress flex-grow-1" style="height: 6px; width: 70px;">
                                            <div class="progress-bar <?= $pct === 100 ? 'bg-success' : 'bg-primary' ?>" style="width: <?= $pct ?>%;"></div>
                                        </div>
                                        <small class="text-muted fw-semibold" style="font-size: 0.75rem;"><?= $graded ?>/<?= $total ?></small>
                                    </div>
                                </td>
                                <td>
                                    <small class="text-muted"><?= date('d M Y', strtotime($a['assessment_date'])) ?></small>
                                </td>
                                <td class="text-end pe-4">
                                    <a href="<?= View::url('/teacher/assessments/marks/' . $a['id']) ?>" class="btn btn-sm btn-primary-eis py-1 px-3">
                                        <i class="fa-solid fa-pen-to-square me-1"></i> Enter Marks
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

<!-- Modal: New Assessment -->
<div class="modal fade" id="newAssessmentModal" tabindex="-1" aria-labelledby="newAssessmentModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow rounded-4">
            <form method="POST" action="<?= View::url('/teacher/assessments/store') ?>">
                <input type="hidden" name="csrf_token" value="<?= View::e(Session::getCsrfToken()) ?>">
                
                <div class="modal-header border-0 pt-4 px-4 pb-0">
                    <h5 class="modal-title fw-bold" id="newAssessmentModalLabel" style="color: var(--eis-primary);">
                        <i class="fa-solid fa-plus-circle me-2"></i>Create New Assessment
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Class & Subject Assignment <span class="text-danger">*</span></label>
                        <select name="class_subject" id="classSubjectSelect" class="form-select" required onchange="handleClassSubjectChange(this)">
                            <option value="">-- Choose Assigned Class & Subject --</option>
                            <?php foreach ($assignments as $asg): ?>
                                <option value="<?= $asg['class_id'] ?>_<?= $asg['subject_id'] ?>" data-class="<?= $asg['class_id'] ?>" data-subject="<?= $asg['subject_id'] ?>">
                                    <?= View::e($asg['class_name']) ?> (<?= View::e($asg['class_nickname'] ?: 'Class') ?>) - <?= View::e($asg['subject_name']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <input type="hidden" name="class_id" id="hiddenClassId" value="">
                        <input type="hidden" name="subject_id" id="hiddenSubjectId" value="">
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Assessment Title <span class="text-danger">*</span></label>
                        <input type="text" name="title" class="form-control" placeholder="e.g. Mid-Term Math Quiz 1, Term 1 Final Exam" required>
                    </div>

                    <div class="row g-2 mb-3">
                        <div class="col-6">
                            <label class="form-label small fw-semibold">Assessment Type</label>
                            <select name="assessment_type" class="form-select">
                                <option value="Continuous Assessment">Continuous Assessment</option>
                                <option value="Quiz / Test">Quiz / Test</option>
                                <option value="Mid-Term Exam">Mid-Term Exam</option>
                                <option value="End-Term Exam">End-Term Exam</option>
                                <option value="Practical / Project">Practical / Project</option>
                            </select>
                        </div>
                        <div class="col-6">
                            <label class="form-label small fw-semibold">Assessment Date <span class="text-danger">*</span></label>
                            <input type="date" name="assessment_date" class="form-control" value="<?= date('Y-m-d') ?>" required>
                        </div>
                    </div>

                    <div class="row g-2 mb-2">
                        <div class="col-6">
                            <label class="form-label small fw-semibold">Maximum Marks <span class="text-danger">*</span></label>
                            <input type="number" step="0.5" min="1" max="500" name="max_marks" class="form-control" value="100" required>
                        </div>
                        <div class="col-6">
                            <label class="form-label small fw-semibold">Weight (%)</label>
                            <input type="number" step="1" min="1" max="100" name="weight_percentage" class="form-control" value="100">
                        </div>
                    </div>
                </div>

                <div class="modal-footer border-0 pb-4 px-4 pt-0">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary-eis">
                        <i class="fa-solid fa-check me-1"></i> Create Assessment
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function handleClassSubjectChange(sel) {
    const opt = sel.options[sel.selectedIndex];
    if (opt && opt.dataset.class) {
        document.getElementById('hiddenClassId').value = opt.dataset.class;
        document.getElementById('hiddenSubjectId').value = opt.dataset.subject;
    } else {
        document.getElementById('hiddenClassId').value = '';
        document.getElementById('hiddenSubjectId').value = '';
    }
}
</script>
