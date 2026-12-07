<?php
use App\Helpers\View;
use App\Models\AcademicResult;

$selectedPair = null;
foreach ($authorizedPairs as $pair) {
    if ((int)$pair['class_id'] === (int)$selectedClassId && (int)$pair['subject_id'] === (int)$selectedSubjectId) {
        $selectedPair = $pair;
        break;
    }
}
$components = $roster['components'] ?? [];
$gradingBands = $roster['grading_bands'] ?? [];
$students = $roster['students'] ?? [];
$submission = $roster['submission'] ?? null;
$workflowStatus = $submission['workflow_status'] ?? 'DRAFT';
$isLocked = (int)($submission['is_locked'] ?? 0) === 1 || in_array($workflowStatus, ['APPROVED', 'PUBLISHED'], true);
$canEdit = !$isLocked && in_array($workflowStatus, ['DRAFT', 'RETURNED', 'REJECTED'], true) && ($scope['allowed'] ?? false);
$statusLabels = AcademicResult::STATUS_LABELS;
$statusMeta = $statusLabels[$workflowStatus] ?? ['label' => $workflowStatus, 'badge' => 'secondary'];
?>
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <div>
        <h3 class="fw-bold mb-1" style="color:#5d7936;"><i class="bi bi-table me-2"></i>Result Entry &amp; Assessment Portal</h3>
        <p class="text-muted small mb-0">
            Weighted assessment scoring, Excel spreadsheet upload, Lead Teacher review &amp; locked score correction requests.
        </p>
    </div>
    <div class="d-flex flex-wrap gap-2">
        <?php if (!empty($scope['can_review'])): ?>
            <a href="<?= View::url('/teacher/lead-permissions?academic_year_id=' . $yearId . '&term_id=' . $termId) ?>" class="btn btn-sm btn-outline-success">
                <i class="bi bi-person-check me-1"></i> Assistant Permissions
            </a>
        <?php endif; ?>
        <?php if (($roleKey ?? '') !== 'teaching_assistant'): ?>
            <a href="<?= View::url('/teacher/comments?academic_year_id=' . $yearId . '&term_id=' . $termId . '&class_id=' . $selectedClassId) ?>" class="btn btn-sm btn-outline-primary">
                <i class="bi bi-chat-quote me-1"></i> Student Comments
            </a>
        <?php endif; ?>
    </div>
</div>

<!-- Context Filter Bar -->
<div class="card border-0 shadow-sm mb-3" style="border-radius:14px;">
    <div class="card-body">
        <form method="GET" action="<?= View::url('/teacher/results') ?>" class="row g-2 align-items-end">
            <div class="col-md-3">
                <label class="form-label small fw-semibold text-muted mb-1">Academic Year</label>
                <select name="academic_year_id" class="form-select form-select-sm" onchange="this.form.submit()">
                    <?php foreach ($years as $y): ?>
                        <option value="<?= (int)$y['id'] ?>" <?= (int)$y['id'] === (int)$yearId ? 'selected' : '' ?>>
                            <?= View::e($y['name']) ?> <?= !empty($y['is_current']) ? '(Current)' : '' ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label small fw-semibold text-muted mb-1">Term</label>
                <select name="term_id" class="form-select form-select-sm" onchange="this.form.submit()">
                    <?php foreach ($terms as $t): ?>
                        <option value="<?= (int)$t['id'] ?>" <?= (int)$t['id'] === (int)$termId ? 'selected' : '' ?>>
                            <?= View::e($t['name']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-5">
                <label class="form-label small fw-semibold text-muted mb-1">Assigned Class &amp; Subject</label>
                <select id="pairSelector" class="form-select form-select-sm" onchange="switchPair(this.value)">
                    <?php if (empty($authorizedPairs)): ?>
                        <option value="">No assigned subjects or permissions for this term</option>
                    <?php else: ?>
                        <?php foreach ($authorizedPairs as $pair):
                            $val = $pair['class_id'] . ':' . $pair['subject_id'];
                            $isSel = ((int)$pair['class_id'] === (int)$selectedClassId && (int)$pair['subject_id'] === (int)$selectedSubjectId);
                            $cLabel = ($pair['class_nickname'] ?: $pair['class_name']);
                        ?>
                            <option value="<?= $val ?>" <?= $isSel ? 'selected' : '' ?>>
                                <?= View::e($cLabel . ' — ' . $pair['subject_name'] . ' (' . $pair['subject_code'] . ') [' . $pair['workflow_status'] . ']') ?>
                            </option>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </select>
                <input type="hidden" name="class_id" id="filterClassId" value="<?= (int)$selectedClassId ?>">
                <input type="hidden" name="subject_id" id="filterSubjectId" value="<?= (int)$selectedSubjectId ?>">
            </div>
            <div class="col-md-2 d-grid">
                <button type="submit" class="btn btn-sm text-white fw-semibold" style="background:#5d7936;">
                    <i class="bi bi-arrow-repeat me-1"></i> Load Sheet
                </button>
            </div>
        </form>
    </div>
</div>

<?php if (empty($authorizedPairs)): ?>
    <div class="card border-0 shadow-sm text-center py-5" style="border-radius:14px;">
        <div class="card-body">
            <i class="bi bi-lock text-muted" style="font-size:2.5rem;"></i>
            <h5 class="mt-3 fw-bold">No Class &amp; Subject Assigned</h5>
            <p class="text-muted mb-0">
                <?php if (($roleKey ?? '') === 'teaching_assistant'): ?>
                    You do not have active Lead Teacher permissions for any class/subject in this academic term yet. Ask your Lead Teacher to grant result-entry access.
                <?php else: ?>
                    No subjects are currently assigned to your classes for this academic year. Contact the Academic Administrator.
                <?php endif; ?>
            </p>
        </div>
    </div>
<?php elseif ($roster): ?>
    <!-- Status & Metrics Strip -->
    <div class="row g-3 mb-3">
        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100" style="border-radius:14px; border-left:4px solid #5d7936 !important;">
                <div class="card-body py-3">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <div class="small text-muted">Workflow Status</div>
                            <span class="badge bg-<?= View::e($statusMeta['badge']) ?> mt-1 fs-6"><?= View::e($statusMeta['label']) ?></span>
                        </div>
                        <div class="text-end">
                            <span class="badge <?= $isLocked ? 'bg-dark' : 'bg-light text-dark border' ?>">
                                <i class="bi <?= $isLocked ? 'bi-lock-fill' : 'bi-unlock' ?> me-1"></i>
                                <?= $isLocked ? 'Locked' : 'Editable' ?>
                            </span>
                        </div>
                    </div>
                    <?php if (!empty($submission['return_reason'])): ?>
                        <div class="alert alert-warning py-1 px-2 mt-2 mb-0 small">
                            <strong>Returned Reason:</strong> <?= View::e($submission['return_reason']) ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100" style="border-radius:14px; border-left:4px solid #a3d9f9 !important;">
                <div class="card-body py-3">
                    <div class="small text-muted">Active Assessment Structure</div>
                    <div class="fw-bold" style="color:#2b3e19;">
                        <?= View::e($roster['structure']['name'] ?? 'Default') ?>
                    </div>
                    <div class="small text-muted mt-1">
                        <?php foreach ($components as $ci => $cp): ?>
                            <?= $ci > 0 ? ' + ' : '' ?><?= View::e($cp['name']) ?> (<?= (float)$cp['weight_percentage'] ?>%)
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100" style="border-radius:14px; border-left:4px solid #5d7936 !important;">
                <div class="card-body py-3">
                    <div class="small text-muted">Completion Summary</div>
                    <div class="d-flex align-items-baseline gap-3 mt-1">
                        <span class="fs-4 fw-bold text-success"><?= (int)$roster['completed_count'] ?> / <?= (int)$roster['total_students'] ?></span>
                        <span class="small <?= (int)$roster['missing_count'] > 0 ? 'text-danger fw-semibold' : 'text-muted' ?>">
                            <?= (int)$roster['missing_count'] ?> missing compulsory marks
                        </span>
                    </div>
                    <div class="small text-muted mt-1">
                        Mode: <?= !empty($scope['can_submit']) ? 'Enter &amp; Submit' : 'Draft Entry Only' ?>
                        <?= !empty($scope['can_review']) ? ' | Lead Review Enabled' : '' ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Lead Teacher Review Panel (when submitted) -->
    <?php if (!empty($scope['can_review']) && in_array($workflowStatus, ['SUBMITTED', 'LEAD_TEACHER_REVIEW'], true) && $submission): ?>
        <div class="card border-0 shadow-sm mb-3" style="border-radius:14px; background:#f2f8ea; border:1px solid #c9deb0 !important;">
            <div class="card-body">
                <h6 class="fw-bold mb-2" style="color:#5d7936;"><i class="bi bi-check2-circle me-1"></i> Lead Teacher Review &amp; Verification</h6>
                <p class="small text-muted mb-2">
                    Review all entered student marks below. Forward to Academic Admin for final approval, or return to the Teaching Assistant for corrections.
                </p>
                <form method="POST" action="<?= View::url('/teacher/results/lead-review') ?>" class="row g-2 align-items-center">
                    <?= View::csrfField() ?>
                    <input type="hidden" name="submission_id" value="<?= (int)$submission['id'] ?>">
                    <div class="col-md-6">
                        <input type="text" name="comment" class="form-control form-control-sm" placeholder="Review note or return instruction...">
                    </div>
                    <div class="col-md-6 d-flex flex-wrap gap-2">
                        <button type="submit" name="action" value="lead_approve" class="btn btn-sm text-white fw-semibold" style="background:#5d7936;">
                            <i class="bi bi-send-check me-1"></i> Verify &amp; Forward to Admin
                        </button>
                        <button type="submit" name="action" value="return" class="btn btn-sm btn-outline-danger fw-semibold">
                            <i class="bi bi-arrow-counterclockwise me-1"></i> Return for Revision
                        </button>
                    </div>
                </form>
            </div>
        </div>
    <?php endif; ?>

    <!-- Excel / CSV Import & Template Tools -->
    <?php if ($canEdit): ?>
        <div class="card border-0 shadow-sm mb-3" style="border-radius:14px;">
            <div class="card-body py-2 px-3">
                <div class="row g-2 align-items-center">
                    <div class="col-md-5">
                        <div class="d-flex flex-wrap align-items-center gap-2">
                            <span class="small fw-semibold"><i class="bi bi-file-earmark-excel text-success me-1"></i> Excel / CSV Import:</span>
                            <a href="<?= View::url('/teacher/results/template?class_id=' . $selectedClassId . '&subject_id=' . $selectedSubjectId . '&academic_year_id=' . $yearId . '&term_id=' . $termId) ?>" class="btn btn-sm btn-outline-secondary">
                                <i class="bi bi-download me-1"></i> Download Template
                            </a>
                        </div>
                    </div>
                    <div class="col-md-7">
                        <form method="POST" action="<?= View::url('/teacher/results/import-preview') ?>" enctype="multipart/form-data" class="d-flex flex-wrap gap-2 justify-content-md-end align-items-center">
                            <?= View::csrfField() ?>
                            <input type="hidden" name="class_id" value="<?= (int)$selectedClassId ?>">
                            <input type="hidden" name="subject_id" value="<?= (int)$selectedSubjectId ?>">
                            <input type="hidden" name="academic_year_id" value="<?= (int)$yearId ?>">
                            <input type="hidden" name="term_id" value="<?= (int)$termId ?>">
                            <input type="file" name="marks_file" accept=".csv,.xlsx" class="form-control form-control-sm" style="max-width:260px;" required>
                            <button type="submit" class="btn btn-sm text-dark fw-semibold" style="background:#a3d9f9;">
                                <i class="bi bi-upload me-1"></i> Upload &amp; Preview Marks
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    <?php endif; ?>

    <!-- Excel Import Preview Panel -->
    <?php if (!empty($importPreview) && (int)($importPreview['class_id'] ?? 0) === (int)$selectedClassId && (int)($importPreview['subject_id'] ?? 0) === (int)$selectedSubjectId): ?>
        <div class="card border-0 shadow-sm mb-3" style="border-radius:14px; border:2px solid #a3d9f9 !important;">
            <div class="card-header bg-white d-flex flex-wrap justify-content-between align-items-center gap-2">
                <span class="fw-bold"><i class="bi bi-eye me-1 text-primary"></i> Spreadsheet Import Validation Preview
                    (Valid: <span class="text-success"><?= (int)$importPreview['valid_count'] ?></span>, Errors: <span class="text-danger"><?= (int)$importPreview['error_count'] ?></span>)
                </span>
                <?php if (!empty($importPreview['valid_marks_map'])): ?>
                    <form method="POST" action="<?= View::url('/teacher/results/import-commit') ?>">
                        <?= View::csrfField() ?>
                        <input type="hidden" name="class_id" value="<?= (int)$selectedClassId ?>">
                        <input type="hidden" name="subject_id" value="<?= (int)$selectedSubjectId ?>">
                        <input type="hidden" name="academic_year_id" value="<?= (int)$yearId ?>">
                        <input type="hidden" name="term_id" value="<?= (int)$termId ?>">
                        <input type="hidden" name="valid_marks_json" value="<?= View::e(json_encode($importPreview['valid_marks_map'])) ?>">
                        <button type="submit" class="btn btn-sm text-white fw-semibold" style="background:#5d7936;">
                            <i class="bi bi-check2-all me-1"></i> Confirm &amp; Save <?= (int)$importPreview['valid_count'] ?> Valid Row(s)
                        </button>
                    </form>
                <?php endif; ?>
            </div>
            <div class="table-responsive" style="max-height:300px;">
                <table class="table table-sm table-bordered mb-0 align-middle small">
                    <thead class="table-light">
                        <tr>
                            <th>Row</th>
                            <th>Student ID</th>
                            <th>Name</th>
                            <?php foreach ($components as $c): ?>
                                <th class="text-center"><?= View::e($c['name']) ?></th>
                            <?php endforeach; ?>
                            <th class="text-center">Preview Total</th>
                            <th>Validation Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($importPreview['preview_rows'] as $pr): ?>
                            <tr class="<?= !empty($pr['errors']) ? 'table-danger' : 'table-success' ?>">
                                <td><?= (int)$pr['row_num'] ?></td>
                                <td><code><?= View::e($pr['student_code']) ?></code></td>
                                <td><?= View::e($pr['student_name']) ?></td>
                                <?php foreach ($components as $c): ?>
                                    <td class="text-center"><?= View::e((string)($pr['scores'][(int)$c['id']] ?? '-')) ?></td>
                                <?php endforeach; ?>
                                <td class="text-center fw-bold"><?= number_format((float)$pr['total_preview'], 2) ?>%</td>
                                <td>
                                    <?php if (empty($pr['errors'])): ?>
                                        <span class="badge bg-success">Valid</span>
                                    <?php else: ?>
                                        <span class="text-danger fw-semibold"><?= View::e(implode('; ', $pr['errors'])) ?></span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    <?php endif; ?>

    <!-- Spreadsheet Marks Entry Form -->
    <div class="card border-0 shadow-sm mb-4" style="border-radius:14px;">
        <div class="card-header bg-white py-3 d-flex flex-wrap justify-content-between align-items-center gap-2">
            <div>
                <h6 class="fw-bold mb-0">Student Marks Sheet — <?= View::e(($selectedPair['class_nickname'] ?: ($selectedPair['class_name'] ?? '')) . ' · ' . ($selectedPair['subject_name'] ?? '')) ?></h6>
                <small class="text-muted">Totals and grades calculate live using the server-configured weights. Press Enter or Arrow keys to move between mark cells.</small>
            </div>
            <div class="d-flex flex-wrap gap-2 align-items-center">
                <input type="text" id="rosterSearch" class="form-control form-control-sm" placeholder="Filter student..." style="width:180px;">
            </div>
        </div>

        <form method="POST" action="<?= View::url('/teacher/results/save') ?>" id="marksSheetForm">
            <?= View::csrfField() ?>
            <input type="hidden" name="class_id" value="<?= (int)$selectedClassId ?>">
            <input type="hidden" name="subject_id" value="<?= (int)$selectedSubjectId ?>">
            <input type="hidden" name="academic_year_id" value="<?= (int)$yearId ?>">
            <input type="hidden" name="term_id" value="<?= (int)$termId ?>">

            <div class="table-responsive">
                <table class="table table-hover table-bordered align-middle mb-0" id="marksTable">
                    <thead style="background:#fafaea;">
                        <tr class="small">
                            <th style="min-width:105px;">Student ID</th>
                            <th style="min-width:170px;">Student Name</th>
                            <?php foreach ($components as $c): ?>
                                <th class="text-center" style="min-width:125px;">
                                    <div class="fw-bold"><?= View::e($c['name']) ?></div>
                                    <div class="text-muted" style="font-size:11px;">
                                        Max: <?= (float)$c['max_raw_mark'] ?> · Wt: <?= (float)$c['weight_percentage'] ?>%
                                    </div>
                                </th>
                            <?php endforeach; ?>
                            <th class="text-center" style="min-width:95px;">Final %</th>
                            <th class="text-center" style="min-width:75px;">Grade</th>
                            <th style="min-width:170px;">Subject Remark</th>
                            <?php if ($isLocked): ?>
                                <th class="text-center" style="min-width:110px;">Correction</th>
                            <?php endif; ?>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($students)): ?>
                            <tr>
                                <td colspan="<?= count($components) + ($isLocked ? 6 : 5) ?>" class="text-center text-muted py-4">
                                    No active students enrolled in this class.
                                </td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($students as $rIdx => $st):
                                $sid = (int)$st['student_id'];
                                $rowMissing = !(bool)$st['is_complete'];
                            ?>
                                <tr class="student-row <?= $rowMissing ? 'table-warning bg-opacity-25' : '' ?>" data-search="<?= View::e(strtolower($st['student_code'] . ' ' . $st['first_name'] . ' ' . $st['last_name'])) ?>">
                                    <td><code><?= View::e($st['student_code']) ?></code></td>
                                    <td>
                                        <div class="fw-semibold"><?= View::e($st['first_name'] . ' ' . $st['last_name']) ?></div>
                                        <?php if ($rowMissing): ?>
                                            <span class="badge bg-warning text-dark" style="font-size:10px;">Incomplete</span>
                                        <?php endif; ?>
                                    </td>
                                    <?php foreach ($components as $cIdx => $c):
                                        $cid = (int)$c['id'];
                                        $rawVal = $st['scores'][$cid]['raw_score'] ?? '';
                                        $weightedVal = $st['scores'][$cid]['weighted_score'] ?? null;
                                        $stepAttr = !empty($c['allow_decimal']) ? '0.01' : '1';
                                    ?>
                                        <td class="text-center">
                                            <?php if ($canEdit): ?>
                                                <input type="number"
                                                       name="marks[<?= $sid ?>][<?= $cid ?>]"
                                                       value="<?= $rawVal !== '' && $rawVal !== null ? View::e((string)$rawVal) : '' ?>"
                                                       min="<?= (float)$c['min_raw_mark'] ?>"
                                                       max="<?= (float)$c['max_raw_mark'] ?>"
                                                       step="<?= $stepAttr ?>"
                                                       data-row="<?= $rIdx ?>"
                                                       data-col="<?= $cIdx ?>"
                                                       data-student="<?= $sid ?>"
                                                       data-max="<?= (float)$c['max_raw_mark'] ?>"
                                                       data-weight="<?= (float)$c['weight_percentage'] ?>"
                                                       data-include="<?= (int)$c['include_in_final'] ?>"
                                                       class="form-control form-control-sm text-center mark-input <?= ($rawVal === '' && (int)$c['is_compulsory'] === 1) ? 'border-warning' : '' ?>"
                                                       placeholder="0-<?= (float)$c['max_raw_mark'] ?>">
                                            <?php else: ?>
                                                <span class="fw-semibold"><?= $rawVal !== '' && $rawVal !== null ? number_format((float)$rawVal, 2) : '-' ?></span>
                                            <?php endif; ?>
                                            <div class="text-muted weighted-preview" style="font-size:10px;" data-weighted-for="<?= $sid ?>-<?= $cid ?>">
                                                Wt: <?= $weightedVal !== null ? number_format((float)$weightedVal, 2) : '0.00' ?>%
                                            </div>
                                        </td>
                                    <?php endforeach; ?>
                                    <td class="text-center fw-bold fs-6" id="total-<?= $sid ?>" style="color:#5d7936;">
                                        <?= $st['total_weighted_score'] !== null ? number_format((float)$st['total_weighted_score'], 2) . '%' : '-' ?>
                                    </td>
                                    <td class="text-center" id="grade-<?= $sid ?>">
                                        <?php if (!empty($st['grade'])): ?>
                                            <span class="badge bg-success"><?= View::e($st['grade']) ?></span>
                                        <?php else: ?>
                                            <span class="text-muted">-</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <?php if ($canEdit): ?>
                                            <input type="text"
                                                   name="remarks[<?= $sid ?>]"
                                                   value="<?= View::e((string)($st['teacher_remark'] ?? '')) ?>"
                                                   class="form-control form-control-sm"
                                                   placeholder="Optional note...">
                                        <?php else: ?>
                                            <span class="small text-muted"><?= View::e((string)($st['teacher_remark'] ?: $st['remark'] ?: '-')) ?></span>
                                        <?php endif; ?>
                                    </td>
                                    <?php if ($isLocked): ?>
                                        <td class="text-center">
                                            <?php if (!empty($st['subject_result_id'])): ?>
                                                <button type="button" class="btn btn-sm btn-outline-warning"
                                                        onclick="openCorrectionModal(<?= (int)$st['subject_result_id'] ?>, '<?= View::e(addslashes($st['first_name'] . ' ' . $st['last_name'])) ?>')">
                                                    <i class="bi bi-pencil-square me-1"></i> Request Change
                                                </button>
                                            <?php endif; ?>
                                        </td>
                                    <?php endif; ?>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>

            <?php if ($canEdit && !empty($students)): ?>
                <div class="card-footer bg-white py-3 d-flex flex-wrap justify-content-between align-items-center gap-2">
                    <div class="small text-muted">
                        <i class="bi bi-shield-check text-success me-1"></i>
                        Weighted totals are re-verified and calculated authoritatively on the server upon saving.
                    </div>
                    <div class="d-flex flex-wrap gap-2">
                        <button type="submit" name="submit_mode" value="draft" class="btn btn-outline-secondary fw-semibold">
                            <i class="bi bi-save me-1"></i> Save as Draft
                        </button>
                        <?php if (!empty($scope['can_submit'])): ?>
                            <button type="submit" name="submit_mode" value="submit" class="btn text-white fw-semibold" style="background:#5d7936;"
                                    onclick="return confirm('Submit marks for review? Incomplete compulsory marks cannot be submitted.');">
                                <i class="bi bi-send-check me-1"></i>
                                <?= !empty($scope['is_assistant']) ? 'Submit to Lead Teacher' : 'Submit to Admin Review' ?>
                            </button>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endif; ?>
        </form>
    </div>

    <!-- Correction Requests History & Review -->
    <?php if (!empty($correctionRequests)): ?>
        <div class="card border-0 shadow-sm mb-4" style="border-radius:14px;">
            <div class="card-header bg-white py-3">
                <h6 class="fw-bold mb-0"><i class="bi bi-arrow-repeat text-warning me-1"></i> Post-Approval Score Correction Requests</h6>
            </div>
            <div class="table-responsive">
                <table class="table table-sm align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Code</th>
                            <th>Student</th>
                            <th>Component</th>
                            <th class="text-center">Old Raw &rarr; Requested</th>
                            <th>Reason</th>
                            <th>Status</th>
                            <?php if (!empty($scope['can_review'])): ?>
                                <th>Lead Review</th>
                            <?php endif; ?>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($correctionRequests as $cr): ?>
                            <tr>
                                <td><code><?= View::e($cr['request_code']) ?></code></td>
                                <td><?= View::e($cr['student_first'] . ' ' . $cr['student_last']) ?> <small class="text-muted">(<?= View::e($cr['student_code']) ?>)</small></td>
                                <td><?= View::e($cr['component_name']) ?></td>
                                <td class="text-center fw-bold"><?= number_format((float)$cr['old_raw_score'], 2) ?> &rarr; <span class="text-primary"><?= number_format((float)$cr['requested_raw_score'], 2) ?></span></td>
                                <td class="small"><?= View::e($cr['reason']) ?></td>
                                <td><span class="badge bg-<?= $cr['status'] === 'APPROVED' ? 'success' : ($cr['status'] === 'REJECTED' ? 'danger' : 'warning text-dark') ?>"><?= View::e($cr['status']) ?></span></td>
                                <?php if (!empty($scope['can_review'])): ?>
                                    <td>
                                        <?php if ($cr['status'] === 'PENDING_LEAD_REVIEW'): ?>
                                            <form method="POST" action="<?= View::url('/teacher/results/review-correction') ?>" class="d-flex gap-1">
                                                <?= View::csrfField() ?>
                                                <input type="hidden" name="request_id" value="<?= (int)$cr['id'] ?>">
                                                <button type="submit" name="decision" value="lead_endorse" class="btn btn-xs btn-success">Endorse</button>
                                                <button type="submit" name="decision" value="reject" class="btn btn-xs btn-outline-danger">Reject</button>
                                            </form>
                                        <?php else: ?>
                                            <span class="small text-muted">Processed</span>
                                        <?php endif; ?>
                                    </td>
                                <?php endif; ?>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    <?php endif; ?>
<?php endif; ?>

<!-- Locked Score Correction Modal -->
<div class="modal fade" id="correctionModal" tabindex="-1">
    <div class="modal-dialog">
        <form method="POST" action="<?= View::url('/teacher/results/request-correction') ?>" class="modal-content" style="border-radius:14px;">
            <?= View::csrfField() ?>
            <input type="hidden" name="subject_result_id" id="corrResultId" value="">
            <div class="modal-header">
                <h5 class="modal-title fw-bold">Request Locked Score Correction</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p class="small text-muted mb-3">
                    Result is locked. Submitting this request creates an immutable audit trail and sends it for Lead Teacher &amp; Admin approval without overwriting the original score yet.
                </p>
                <div class="mb-2">
                    <label class="form-label small fw-semibold">Student</label>
                    <input type="text" id="corrStudentName" class="form-control form-control-sm" readonly>
                </div>
                <div class="mb-2">
                    <label class="form-label small fw-semibold">Assessment Component</label>
                    <select name="component_id" class="form-select form-select-sm" required>
                        <?php foreach ($components as $c): ?>
                            <option value="<?= (int)$c['id'] ?>"><?= View::e($c['name']) ?> (Max: <?= (float)$c['max_raw_mark'] ?>)</option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="mb-2">
                    <label class="form-label small fw-semibold">Requested Corrected Raw Score</label>
                    <input type="number" step="0.01" min="0" name="requested_raw_score" class="form-control form-control-sm" required>
                </div>
                <div class="mb-2">
                    <label class="form-label small fw-semibold">Mandatory Reason for Correction</label>
                    <textarea name="reason" rows="3" class="form-control form-control-sm" required placeholder="Explain the marking adjustment..."></textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-sm btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="submit" class="btn btn-sm text-white fw-semibold" style="background:#5d7936;">Submit Request</button>
            </div>
        </form>
    </div>
</div>

<script>
const gradingBands = <?= json_encode(array_map(fn($b) => [
    'min' => (float)$b['min_score'],
    'max' => (float)$b['max_score'],
    'grade' => $b['grade'],
], $gradingBands)) ?>;

function switchPair(val) {
    if (!val || val.indexOf(':') === -1) return;
    const parts = val.split(':');
    document.getElementById('filterClassId').value = parts[0];
    document.getElementById('filterSubjectId').value = parts[1];
    document.getElementById('filterClassId').form.submit();
}

function resolveGrade(score) {
    for (const band of gradingBands) {
        if (score >= band.min && score <= band.max) {
            return band.grade;
        }
    }
    return '-';
}

function recalcStudentRow(studentId) {
    const inputs = document.querySelectorAll('.mark-input[data-student="' + studentId + '"]');
    let total = 0;
    let hasValue = false;
    inputs.forEach(inp => {
        const valStr = inp.value.trim();
        const max = parseFloat(inp.dataset.max || '100');
        const wt = parseFloat(inp.dataset.weight || '0');
        const inc = inp.dataset.include === '1';
        const cid = inp.name.match(/\[(\d+)\]$/)?.[1];
        const previewEl = cid ? document.querySelector('[data-weighted-for="' + studentId + '-' + cid + '"]') : null;

        if (valStr === '' || isNaN(Number(valStr))) {
            if (previewEl) previewEl.textContent = 'Wt: 0.00%';
            return;
        }
        hasValue = true;
        let raw = parseFloat(valStr);
        if (raw < 0 || raw > max) {
            inp.classList.add('is-invalid');
        } else {
            inp.classList.remove('is-invalid');
        }
        const weighted = max > 0 ? Math.round(((raw / max) * wt) * 100) / 100 : 0;
        if (previewEl) previewEl.textContent = 'Wt: ' + weighted.toFixed(2) + '%';
        if (inc) total += weighted;
    });

    total = Math.round(total * 100) / 100;
    const totalEl = document.getElementById('total-' + studentId);
    const gradeEl = document.getElementById('grade-' + studentId);
    if (totalEl) totalEl.textContent = hasValue ? total.toFixed(2) + '%' : '-';
    if (gradeEl) {
        const g = hasValue ? resolveGrade(total) : '-';
        gradeEl.innerHTML = g !== '-' ? '<span class="badge bg-success">' + g + '</span>' : '<span class="text-muted">-</span>';
    }
}

document.querySelectorAll('.mark-input').forEach(inp => {
    inp.addEventListener('input', () => recalcStudentRow(inp.dataset.student));
    inp.addEventListener('keydown', (e) => {
        const r = parseInt(inp.dataset.row, 10);
        const c = parseInt(inp.dataset.col, 10);
        let next = null;
        if (e.key === 'Enter' || e.key === 'ArrowDown') {
            e.preventDefault();
            next = document.querySelector(`.mark-input[data-row="${r + 1}"][data-col="${c}"]`);
        } else if (e.key === 'ArrowUp') {
            e.preventDefault();
            next = document.querySelector(`.mark-input[data-row="${r - 1}"][data-col="${c}"]`);
        } else if (e.key === 'ArrowRight' && inp.selectionStart === inp.value.length) {
            next = document.querySelector(`.mark-input[data-row="${r}"][data-col="${c + 1}"]`);
        } else if (e.key === 'ArrowLeft' && inp.selectionStart === 0) {
            next = document.querySelector(`.mark-input[data-row="${r}"][data-col="${c - 1}"]`);
        }
        if (next) {
            next.focus();
            next.select();
        }
    });
});

document.getElementById('rosterSearch')?.addEventListener('input', function() {
    const q = this.value.trim().toLowerCase();
    document.querySelectorAll('.student-row').forEach(tr => {
        tr.style.display = !q || tr.dataset.search.includes(q) ? '' : 'none';
    });
});

function openCorrectionModal(resId, studentName) {
    document.getElementById('corrResultId').value = resId;
    document.getElementById('corrStudentName').value = studentName;
    new bootstrap.Modal(document.getElementById('correctionModal')).show();
}
</script>
