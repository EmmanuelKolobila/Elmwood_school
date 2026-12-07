<?php
use App\Helpers\View;
?>
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <div>
        <h3 class="fw-bold mb-1" style="color:#5d7936;"><i class="bi bi-chat-square-text me-2"></i>Student Development &amp; Report Card Comments</h3>
        <p class="text-muted small mb-0">
            Record holistic performance, strengths, conduct, attitude, promotion recommendations &amp; prepared school comment snippets.
        </p>
    </div>
    <a href="<?= View::url('/teacher/results?academic_year_id=' . $yearId . '&term_id=' . $termId) ?>" class="btn btn-sm btn-outline-success">
        <i class="bi bi-table me-1"></i> Back to Result Entry
    </a>
</div>

<div class="card border-0 shadow-sm mb-3" style="border-radius:14px;">
    <div class="card-body">
        <form method="GET" action="<?= View::url('/teacher/comments') ?>" class="row g-2 align-items-end">
            <div class="col-md-3">
                <label class="form-label small fw-semibold text-muted mb-1">Academic Year</label>
                <select name="academic_year_id" class="form-select form-select-sm" onchange="this.form.submit()">
                    <?php foreach ($years as $y): ?>
                        <option value="<?= (int)$y['id'] ?>" <?= (int)$y['id'] === (int)$yearId ? 'selected' : '' ?>><?= View::e($y['name']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label small fw-semibold text-muted mb-1">Term</label>
                <select name="term_id" class="form-select form-select-sm" onchange="this.form.submit()">
                    <?php foreach ($terms as $t): ?>
                        <option value="<?= (int)$t['id'] ?>" <?= (int)$t['id'] === (int)$termId ? 'selected' : '' ?>><?= View::e($t['name']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-4">
                <label class="form-label small fw-semibold text-muted mb-1">Assigned Class</label>
                <select name="class_id" class="form-select form-select-sm" onchange="this.form.submit()">
                    <?php foreach ($scopedClasses as $cl): ?>
                        <option value="<?= (int)$cl['id'] ?>" <?= (int)$cl['id'] === (int)$selectedClassId ? 'selected' : '' ?>>
                            <?= View::e($cl['nickname'] ?: $cl['name']) ?> (<?= View::e($cl['name']) ?>)
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
        </form>
    </div>
</div>

<?php if (empty($students)): ?>
    <div class="card border-0 shadow-sm text-center py-5" style="border-radius:14px;">
        <p class="text-muted mb-0">No active students found in the selected class.</p>
    </div>
<?php else: ?>
    <div class="row g-3">
        <?php foreach ($students as $st):
            $sid = (int)$st['id'];
        ?>
            <div class="col-12">
                <div class="card border-0 shadow-sm" style="border-radius:14px;">
                    <div class="card-header bg-white py-2 px-3 d-flex flex-wrap justify-content-between align-items-center">
                        <div>
                            <strong style="color:#5d7936;"><?= View::e($st['first_name'] . ' ' . $st['last_name']) ?></strong>
                            <code class="ms-2 small"><?= View::e($st['student_code']) ?></code>
                        </div>
                        <div class="d-flex align-items-center gap-2">
                            <select class="form-select form-select-sm" style="max-width:260px;" onchange="applyPreparedComment(<?= $sid ?>, this.value)">
                                <option value="">+ Insert Prepared Comment...</option>
                                <?php foreach ($preparedBank as $label => $txt): ?>
                                    <option value="<?= View::e($txt) ?>"><?= View::e($label) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                    <form method="POST" action="<?= View::url('/teacher/comments/save') ?>" class="card-body">
                        <?= View::csrfField() ?>
                        <input type="hidden" name="student_id" value="<?= $sid ?>">
                        <input type="hidden" name="class_id" value="<?= (int)$selectedClassId ?>">
                        <input type="hidden" name="academic_year_id" value="<?= (int)$yearId ?>">
                        <input type="hidden" name="term_id" value="<?= (int)$termId ?>">

                        <div class="row g-2 mb-2">
                            <div class="col-md-4">
                                <label class="form-label small fw-semibold mb-1">Behaviour / Conduct</label>
                                <select name="behaviour_conduct" class="form-select form-select-sm">
                                    <?php foreach ($conductOptions as $opt): ?>
                                        <option value="<?= View::e($opt) ?>" <?= ($st['behaviour_conduct'] ?? 'Good') === $opt ? 'selected' : '' ?>><?= View::e($opt) ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label small fw-semibold mb-1">Learning Attitude</label>
                                <select name="attitude" class="form-select form-select-sm">
                                    <?php foreach ($attitudeOptions as $opt): ?>
                                        <option value="<?= View::e($opt) ?>" <?= ($st['attitude'] ?? 'Cooperative & Attentive') === $opt ? 'selected' : '' ?>><?= View::e($opt) ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label small fw-semibold mb-1">Promotion / Progression</label>
                                <select name="promotion_status" class="form-select form-select-sm">
                                    <?php foreach ($promotionOptions as $opt): ?>
                                        <option value="<?= View::e($opt) ?>" <?= ($st['promotion_status'] ?? 'On Track') === $opt ? 'selected' : '' ?>><?= View::e($opt) ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>

                        <div class="row g-2 mb-2">
                            <div class="col-md-6">
                                <label class="form-label small fw-semibold mb-1">Academic Performance Comment</label>
                                <textarea name="academic_performance_comment" id="perfComment-<?= $sid ?>" rows="2" class="form-control form-control-sm"><?= View::e((string)($st['academic_performance_comment'] ?? '')) ?></textarea>
                            </div>
                            <div class="col-md-3">
                                <label class="form-label small fw-semibold mb-1">Key Strengths</label>
                                <textarea name="strengths" rows="2" class="form-control form-control-sm"><?= View::e((string)($st['strengths'] ?? '')) ?></textarea>
                            </div>
                            <div class="col-md-3">
                                <label class="form-label small fw-semibold mb-1">Areas Requiring Improvement</label>
                                <textarea name="areas_requiring_improvement" rows="2" class="form-control form-control-sm"><?= View::e((string)($st['areas_requiring_improvement'] ?? '')) ?></textarea>
                            </div>
                        </div>

                        <div class="row g-2 align-items-end">
                            <div class="col-md-3">
                                <label class="form-label small fw-semibold mb-1">Class Participation</label>
                                <input type="text" name="participation" class="form-control form-control-sm" value="<?= View::e((string)($st['participation'] ?? '')) ?>" placeholder="e.g. Active & collaborative">
                            </div>
                            <div class="col-md-3">
                                <label class="form-label small fw-semibold mb-1">Attendance Observation</label>
                                <input type="text" name="attendance_observations" class="form-control form-control-sm" value="<?= View::e((string)($st['attendance_observations'] ?? '')) ?>" placeholder="Punctuality & consistency">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label small fw-semibold mb-1">Recommendations / Next Steps</label>
                                <input type="text" name="recommendations" class="form-control form-control-sm" value="<?= View::e((string)($st['recommendations'] ?? '')) ?>" placeholder="Recommended focus areas...">
                            </div>
                            <div class="col-md-2 d-grid">
                                <button type="submit" class="btn btn-sm text-white fw-semibold" style="background:#5d7936;">
                                    <i class="bi bi-save me-1"></i> Save Comments
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<script>
function applyPreparedComment(studentId, text) {
    if (!text) return;
    const area = document.getElementById('perfComment-' + studentId);
    if (!area) return;
    area.value = area.value.trim() ? (area.value.trim() + ' ' + text) : text;
}
</script>
