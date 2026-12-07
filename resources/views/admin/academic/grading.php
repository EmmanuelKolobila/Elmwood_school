<?php
use App\Helpers\View;
?>
<div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center mb-4 gap-3">
    <div>
        <h2 class="h4 fw-bold mb-1" style="color: var(--eis-primary);">
            <i class="fa-solid fa-award me-2"></i>Grading System Configuration
        </h2>
        <p class="text-muted small mb-0">Configure non-overlapping score ranges, grade letters, grade points, and remarks (supports level-specific scales)</p>
    </div>
    <button type="button" class="btn btn-sm btn-primary-green" data-bs-toggle="modal" data-bs-target="#newScaleSetModal">
        <i class="fa-solid fa-plus me-1"></i> Create Grading Scale Set
    </button>
</div>

<div class="row g-4">
    <div class="col-lg-4">
        <div class="card-modern p-3 mb-4">
            <h6 class="fw-bold mb-3" style="color: var(--eis-primary);">Grading Scale Sets</h6>
            <div class="d-flex flex-column gap-2">
                <?php foreach ($sets as $set): ?>
                    <a href="<?= View::url('/admin/academic/grading?set_id=' . (int)$set['id']) ?>"
                       class="p-3 rounded-3 border text-decoration-none d-block <?= (int)$set['id'] === $selectedSetId ? 'border-success bg-light' : 'bg-white' ?>"
                       style="<?= (int)$set['id'] === $selectedSetId ? 'border: 2px solid var(--eis-primary) !important;' : '' ?>">
                        <div class="d-flex justify-content-between align-items-center mb-1">
                            <strong class="text-dark small"><?= View::e($set['name']) ?></strong>
                            <?php if ((int)$set['is_default'] === 1): ?>
                                <span class="badge-brand small">Default</span>
                            <?php endif; ?>
                        </div>
                        <small class="text-muted d-block"><?= !empty($set['department_name']) ? 'Level: ' . View::e($set['department_name']) : 'All School Levels' ?> &bull; <?= count($set['bands']) ?> band(s)</small>
                    </a>
                <?php endforeach; ?>
            </div>
        </div>

        <!-- Preview Tester -->
        <div class="card-modern p-3">
            <h6 class="fw-bold mb-2" style="color: var(--eis-primary);"><i class="fa-solid fa-flask me-1"></i> Preview Grading Result</h6>
            <form method="GET" action="<?= View::url('/admin/academic/grading') ?>" class="d-flex gap-2 mb-2">
                <input type="hidden" name="set_id" value="<?= $selectedSetId ?>">
                <input type="number" step="0.01" min="0" max="100" name="preview_score" value="<?= $previewScore !== null ? $previewScore : '78.5' ?>" class="form-control form-control-sm" placeholder="Enter score e.g. 78.5">
                <button type="submit" class="btn btn-sm btn-primary-green">Test</button>
            </form>
            <?php if ($previewResult): ?>
                <div class="p-3 rounded-3 bg-light border small">
                    Score <strong><?= number_format($previewScore, 2) ?>%</strong> &rarr;
                    Grade: <span class="badge bg-success fs-6"><?= View::e($previewResult['grade']) ?></span>
                    <div class="text-muted mt-1">Remark: <strong><?= View::e($previewResult['description']) ?></strong></div>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <div class="col-lg-8">
        <div class="card-modern p-4">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <div>
                    <h5 class="fw-bold mb-0 text-dark">Configured Grade Bands</h5>
                    <?php if ($coverage['complete']): ?>
                        <small class="text-success fw-semibold"><i class="fa-solid fa-circle-check me-1"></i>Full 0.00 to 100.00 coverage verified without overlaps</small>
                    <?php else: ?>
                        <small class="text-danger fw-semibold"><i class="fa-solid fa-triangle-exclamation me-1"></i><?= View::e(implode(', ', $coverage['gaps'])) ?></small>
                    <?php endif; ?>
                </div>
                <button type="button" class="btn btn-sm btn-primary-green" onclick="openBandModal(null)">
                    <i class="fa-solid fa-plus me-1"></i> Add Grade Band
                </button>
            </div>

            <?php
                $activeSet = null;
                foreach ($sets as $s) {
                    if ((int)$s['id'] === $selectedSetId) {
                        $activeSet = $s;
                        break;
                    }
                }
                $bands = $activeSet['bands'] ?? [];
            ?>
            <div class="table-responsive">
                <table class="table table-modern">
                    <thead>
                        <tr>
                            <th>Min Score</th>
                            <th>Max Score</th>
                            <th>Grade</th>
                            <th>GPA / Point</th>
                            <th>Official Remark</th>
                            <th class="text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($bands as $b): ?>
                            <tr>
                                <td class="fw-semibold"><?= number_format((float)$b['min_score'], 2) ?></td>
                                <td class="fw-semibold"><?= number_format((float)$b['max_score'], 2) ?></td>
                                <td><span class="badge-brand fs-6"><?= View::e($b['grade']) ?></span></td>
                                <td><?= number_format((float)$b['grade_point'], 2) ?></td>
                                <td><?= View::e($b['description']) ?></td>
                                <td class="text-end">
                                    <button type="button" class="btn btn-sm btn-light border" onclick='openBandModal(<?= json_encode($b) ?>)'><i class="fa-solid fa-pen"></i></button>
                                    <a href="<?= View::url('/admin/academic/grading/delete-band/' . (int)$b['id'] . '?set_id=' . $selectedSetId) ?>" class="btn btn-sm btn-light border text-danger" onclick="return confirm('Delete this grade band?');"><i class="fa-solid fa-trash"></i></a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Modal: Save Grade Band -->
<div class="modal fade" id="bandModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4">
            <form method="POST" action="<?= View::url('/admin/academic/grading/save-band') ?>">
                <?= View::csrfField() ?>
                <input type="hidden" name="scale_set_id" value="<?= $selectedSetId ?>">
                <input type="hidden" name="id" id="bandIdInput" value="">
                <div class="modal-header border-0 pt-4 px-4">
                    <h5 class="fw-bold mb-0" style="color: var(--eis-primary);" id="bandModalTitle">Add / Edit Grade Band</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body p-4">
                    <div class="row g-3">
                        <div class="col-6">
                            <label class="form-label fw-semibold">Min Score *</label>
                            <input type="number" step="0.01" min="0" max="100" name="min_score" id="bandMin" class="form-control" required>
                        </div>
                        <div class="col-6">
                            <label class="form-label fw-semibold">Max Score *</label>
                            <input type="number" step="0.01" min="0" max="100" name="max_score" id="bandMax" class="form-control" required>
                        </div>
                        <div class="col-6">
                            <label class="form-label fw-semibold">Grade Letter / Label *</label>
                            <input type="text" name="grade" id="bandGrade" class="form-control fw-bold" required placeholder="e.g. A">
                        </div>
                        <div class="col-6">
                            <label class="form-label fw-semibold">Grade Point</label>
                            <input type="number" step="0.01" min="0" name="grade_point" id="bandPoint" class="form-control" value="4.00">
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-semibold">Remark *</label>
                            <input type="text" name="description" id="bandDesc" class="form-control" required placeholder="e.g. Excellent">
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-0 px-4 pb-4">
                    <button type="button" class="btn btn-light border" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary-green px-4">Save Grade Band</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal: Create Scale Set -->
<div class="modal fade" id="newScaleSetModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4">
            <form method="POST" action="<?= View::url('/admin/academic/grading/store-set') ?>">
                <?= View::csrfField() ?>
                <div class="modal-header border-0 pt-4 px-4">
                    <h5 class="fw-bold mb-0" style="color: var(--eis-primary);">New Grading Scale Set</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Scale Name *</label>
                        <input type="text" name="name" class="form-control" required placeholder="e.g. EYFS Mastery Scale">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">School Level / Department</label>
                        <select name="department_id" class="form-select">
                            <option value="">All Levels</option>
                            <?php foreach ($departments as $d): ?><option value="<?= (int)$d['id'] ?>"><?= View::e($d['name']) ?></option><?php endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Description</label>
                        <input type="text" name="description" class="form-control">
                    </div>
                    <label class="form-check"><input type="checkbox" class="form-check-input" name="is_default" value="1"> Set as Default School Scale</label>
                </div>
                <div class="modal-footer border-0 px-4 pb-4">
                    <button type="button" class="btn btn-light border" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary-green px-4">Create Scale</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function openBandModal(b) {
    document.getElementById('bandIdInput').value = b ? b.id : '';
    document.getElementById('bandMin').value = b ? b.min_score : '';
    document.getElementById('bandMax').value = b ? b.max_score : '';
    document.getElementById('bandGrade').value = b ? b.grade : '';
    document.getElementById('bandPoint').value = b ? b.grade_point : '0.00';
    document.getElementById('bandDesc').value = b ? b.description : '';
    document.getElementById('bandModalTitle').textContent = b ? ('Edit Grade ' + b.grade) : 'Add Grade Band';
    new bootstrap.Modal(document.getElementById('bandModal')).show();
}
</script>
