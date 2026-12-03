<?php
use App\Helpers\View;
use App\Helpers\Session;

$maxMarks = (float)$assessment['max_marks'];
?>
<div class="row align-items-center mb-4">
    <div class="col-md-7">
        <h2 class="h4 fw-bold mb-1" style="color: var(--eis-primary);">
            <i class="fa-solid fa-pen-to-square me-2"></i>Grade Marks & Scores
        </h2>
        <p class="text-muted small mb-0">
            <?= View::e($assessment['title']) ?> &bull; 
            <strong><?= View::e($assessment['class_name']) ?> (<?= View::e($assessment['class_nickname'] ?: 'Class') ?>)</strong> &bull; 
            Subject: <strong><?= View::e($assessment['subject_name']) ?></strong>
        </p>
    </div>
    <div class="col-md-5 text-md-end mt-3 mt-md-0 d-flex gap-2 justify-content-md-end">
        <a href="<?= View::url('/teacher/assessments') ?>" class="btn btn-light border">
            <i class="fa-solid fa-arrow-left me-1"></i> Back to Assessments
        </a>
    </div>
</div>

<!-- Assessment Info & Grading Legend Banner -->
<div class="card border-0 shadow-sm rounded-4 mb-4 bg-white">
    <div class="card-body p-3">
        <div class="row align-items-center">
            <div class="col-md-4 mb-3 mb-md-0">
                <div class="d-flex align-items-center gap-2">
                    <span class="badge bg-primary-subtle text-primary border border-primary-subtle px-3 py-2 fs-6">
                        Max Marks: <?= $maxMarks ?>
                    </span>
                    <span class="badge bg-light text-dark border px-3 py-2 fs-6">
                        <?= View::e($assessment['assessment_type']) ?>
                    </span>
                </div>
            </div>
            <div class="col-md-8">
                <div class="d-flex flex-wrap align-items-center gap-1 justify-content-md-end">
                    <small class="text-muted fw-bold me-2" style="font-size: 0.75rem; text-transform: uppercase;">Grading System:</small>
                    <?php foreach ($gradingScales as $gs): ?>
                        <span class="badge bg-light text-dark border px-2 py-1" style="font-size: 0.72rem;">
                            <strong><?= View::e($gs['grade']) ?></strong> (<?= (int)$gs['min_score'] ?>-<?= (int)$gs['max_score'] ?>%)
                        </span>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Marks Entry Form -->
<form method="POST" action="<?= View::url('/teacher/assessments/marks/' . $assessment['id']) ?>">
    <input type="hidden" name="csrf_token" value="<?= View::e(Session::getCsrfToken()) ?>">

    <div class="card border-0 shadow-sm rounded-4 bg-white overflow-hidden mb-4">
        <div class="card-header bg-white border-0 py-3 px-4 d-flex justify-content-between align-items-center">
            <h5 class="fw-bold mb-0" style="color: var(--eis-primary);">Student Marks Roster</h5>
            <span class="badge bg-light text-muted border"><?= count($marksRoster) ?> Students</span>
        </div>
        <div class="card-body p-0">
            <?php if (empty($marksRoster)): ?>
                <div class="text-center py-5">
                    <i class="fa-solid fa-users text-muted fa-3x mb-3"></i>
                    <p class="text-muted">No active students in this class.</p>
                </div>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table align-middle mb-0">
                        <thead class="table-light" style="font-size: 0.8rem; text-transform: uppercase;">
                            <tr>
                                <th class="ps-4" style="width: 32%;">Student</th>
                                <th style="width: 20%;">Marks Obtained (Max <?= $maxMarks ?>)</th>
                                <th style="width: 15%;">Grade Preview</th>
                                <th class="pe-4" style="width: 33%;">Teacher Remarks</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($marksRoster as $student): ?>
                                <?php
                                    $sId = (int)$student['student_id'];
                                    $currMarks = $student['marks_obtained'] !== null ? (float)$student['marks_obtained'] : '';
                                    $currGrade = $student['grade'] ?? '-';
                                ?>
                                <tr class="border-bottom">
                                    <td class="ps-4">
                                        <div class="d-flex align-items-center gap-2">
                                            <div style="width: 34px; height: 34px; border-radius: 50%; background: var(--eis-bg); border: 1px solid var(--eis-border); display: flex; align-items: center; justify-content: center; font-weight: 700; color: var(--eis-primary); font-size: 0.85rem;">
                                                <?= strtoupper(substr($student['first_name'], 0, 1)) ?>
                                            </div>
                                            <div>
                                                <div class="fw-semibold text-dark"><?= View::e($student['first_name'] . ' ' . $student['last_name']) ?></div>
                                                <small class="text-muted"><?= View::e($student['student_code']) ?></small>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="input-group">
                                            <input type="number" 
                                                   step="0.5" 
                                                   min="0" 
                                                   max="<?= $maxMarks ?>" 
                                                   name="marks[<?= $sId ?>][marks_obtained]" 
                                                   id="mark_input_<?= $sId ?>" 
                                                   class="form-control mark-input" 
                                                   placeholder="0.0" 
                                                   value="<?= $currMarks !== '' ? $currMarks : '' ?>"
                                                   data-max="<?= $maxMarks ?>"
                                                   data-target="grade_badge_<?= $sId ?>">
                                            <span class="input-group-text bg-light text-muted" style="font-size: 0.82rem;">/ <?= $maxMarks ?></span>
                                        </div>
                                    </td>
                                    <td>
                                        <span id="grade_badge_<?= $sId ?>" class="badge px-3 py-2 fs-6 <?= $currGrade !== '-' ? 'bg-success-subtle text-success border border-success-subtle' : 'bg-light text-muted border' ?>">
                                            <?= View::e($currGrade) ?>
                                        </span>
                                    </td>
                                    <td class="pe-4">
                                        <input type="text" 
                                               name="marks[<?= $sId ?>][remarks]" 
                                               class="form-control form-control-sm" 
                                               placeholder="e.g. Excellent work, Well reasoned" 
                                               value="<?= View::e($student['remarks'] ?? '') ?>">
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>
        <?php if (!empty($marksRoster)): ?>
            <div class="card-footer bg-white border-0 p-4 text-end">
                <button type="submit" class="btn btn-primary-eis px-4 py-2 shadow-sm" style="font-weight: 600;">
                    <i class="fa-solid fa-floppy-disk me-1"></i> Save Marks & Calculate Grades
                </button>
            </div>
        <?php endif; ?>
    </div>
</form>

<script>
    const gradingScales = <?= json_encode($gradingScales) ?>;

    function calculateGrade(score, max) {
        if (score === '' || isNaN(score) || max <= 0) return '-';
        const pct = (parseFloat(score) / parseFloat(max)) * 100;
        for (let g of gradingScales) {
            if (pct >= parseFloat(g.min_score) && pct <= parseFloat(g.max_score)) {
                return g.grade;
            }
        }
        return 'F';
    }

    document.querySelectorAll('.mark-input').forEach(input => {
        input.addEventListener('input', function() {
            const max = parseFloat(this.dataset.max);
            const score = this.value.trim();
            const badgeId = this.dataset.target;
            const badge = document.getElementById(badgeId);

            if (score === '') {
                badge.textContent = '-';
                badge.className = 'badge px-3 py-2 fs-6 bg-light text-muted border';
            } else {
                const grade = calculateGrade(score, max);
                badge.textContent = grade;
                if (grade === 'A*' || grade === 'A') {
                    badge.className = 'badge px-3 py-2 fs-6 bg-success-subtle text-success border border-success-subtle';
                } else if (grade === 'B' || grade === 'C') {
                    badge.className = 'badge px-3 py-2 fs-6 bg-info-subtle text-info border border-info-subtle';
                } else if (grade === 'D' || grade === 'E') {
                    badge.className = 'badge px-3 py-2 fs-6 bg-warning-subtle text-warning border border-warning-subtle';
                } else {
                    badge.className = 'badge px-3 py-2 fs-6 bg-danger-subtle text-danger border border-danger-subtle';
                }
            }
        });
    });
</script>
