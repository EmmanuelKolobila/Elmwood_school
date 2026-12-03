<?php
use App\Helpers\View;
?>
<div class="row align-items-center mb-4">
    <div class="col-md-7">
        <h2 class="h4 fw-bold mb-1" style="color: var(--eis-primary);">
            <i class="fa-solid fa-square-poll-vertical me-2"></i>Academic Results & Assessments
        </h2>
        <p class="text-muted small mb-0">
            Student: <strong><?= View::e($activeChild['first_name'] . ' ' . $activeChild['last_name']) ?></strong> &bull; 
            Class: <strong><?= View::e($activeChild['class_name']) ?> (<?= View::e($activeChild['class_nickname'] ?: 'Class') ?>)</strong>
        </p>
    </div>
    <div class="col-md-5 text-md-end mt-3 mt-md-0 d-flex gap-2 justify-content-md-end">
        <a href="<?= View::url('/parent/academics/report-card?child_id=' . $activeChild['id']) ?>" class="btn btn-outline-primary">
            <i class="fa-solid fa-file-invoice me-1"></i> Term Report Card
        </a>
        <a href="<?= View::url('/parent/dashboard?child_id=' . $activeChild['id']) ?>" class="btn btn-light border">
            <i class="fa-solid fa-arrow-left me-1"></i> Dashboard
        </a>
    </div>
</div>

<!-- Grading Scale Reference Banner -->
<div class="card border-0 shadow-sm rounded-4 mb-4 bg-white">
    <div class="card-body p-3">
        <div class="d-flex flex-wrap align-items-center justify-content-between gap-2">
            <span class="text-muted small fw-bold text-uppercase">Elmwood Grading System:</span>
            <?php foreach ($gradingScales as $gs): ?>
                <span class="badge bg-light text-dark border px-2 py-1" style="font-size: 0.75rem;">
                    <strong><?= View::e($gs['grade']) ?>:</strong> <?= (int)$gs['min_score'] ?>-<?= (int)$gs['max_score'] ?>% (<?= View::e($gs['description']) ?>)
                </span>
            <?php endforeach; ?>
        </div>
    </div>
</div>

<!-- Results Table Card -->
<div class="card border-0 shadow-sm rounded-4 bg-white overflow-hidden mb-4">
    <div class="card-header bg-white border-0 py-3 px-4 d-flex justify-content-between align-items-center">
        <div>
            <h5 class="fw-bold mb-0" style="color: var(--eis-primary);">Assessment & Examination Marks</h5>
            <small class="text-muted"><?= count($results) ?> graded entries</small>
        </div>
    </div>
    <div class="card-body p-0">
        <?php if (empty($results)): ?>
            <div class="text-center py-5">
                <i class="fa-solid fa-square-poll-vertical text-muted fa-3x mb-3"></i>
                <p class="text-muted">No assessment results have been posted for this academic term yet.</p>
            </div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light" style="font-size: 0.8rem; text-transform: uppercase;">
                        <tr>
                            <th class="ps-4">Subject & Assessment</th>
                            <th>Term</th>
                            <th>Type</th>
                            <th>Score</th>
                            <th>Percentage</th>
                            <th>Grade</th>
                            <th>Date</th>
                            <th class="pe-4">Teacher Remarks</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($results as $res): ?>
                            <?php
                                $score = (float)$res['marks_obtained'];
                                $max = (float)$res['max_marks'];
                                $pct = $max > 0 ? round(($score / $max) * 100, 1) : $score;
                                $grade = $res['grade'];
                            ?>
                            <tr>
                                <td class="ps-4">
                                    <div class="fw-semibold text-dark"><?= View::e($res['subject_name']) ?></div>
                                    <small class="text-muted"><?= View::e($res['assessment_title']) ?></small>
                                </td>
                                <td>
                                    <span class="badge bg-light text-dark border" style="font-size: 0.72rem;">
                                        <?= View::e($res['term_name']) ?>
                                    </span>
                                </td>
                                <td>
                                    <span class="badge bg-light text-muted border" style="font-size: 0.72rem;">
                                        <?= View::e($res['assessment_type']) ?>
                                    </span>
                                </td>
                                <td>
                                    <strong><?= $score ?></strong> <small class="text-muted">/ <?= $max ?></small>
                                </td>
                                <td>
                                    <span class="fw-bold"><?= $pct ?>%</span>
                                </td>
                                <td>
                                    <span class="badge px-3 py-1 fs-6 <?= in_array($grade, ['A*', 'A']) ? 'bg-success-subtle text-success border border-success-subtle' : (in_array($grade, ['B', 'C']) ? 'bg-info-subtle text-info border border-info-subtle' : 'bg-warning-subtle text-warning border border-warning-subtle text-dark') ?>">
                                        <?= View::e($grade) ?>
                                    </span>
                                </td>
                                <td>
                                    <small class="text-muted"><?= date('d M Y', strtotime($res['assessment_date'])) ?></small>
                                </td>
                                <td class="pe-4">
                                    <small class="text-muted"><?= View::e($res['remarks'] ?: '-') ?></small>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</div>
