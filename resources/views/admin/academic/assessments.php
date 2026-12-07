<?php
use App\Helpers\View;
?>
<div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center mb-4 gap-3">
    <div>
        <h2 class="h4 fw-bold mb-1" style="color: var(--eis-primary);">
            <i class="fa-solid fa-sliders me-2"></i>Assessment Configuration &amp; Weighting
        </h2>
        <p class="text-muted small mb-0">Configure dynamic weighted components per level, class, or subject. Total weight must equal 100% before publishing.</p>
    </div>
    <button type="button" class="btn btn-sm btn-primary-green" data-bs-toggle="modal" data-bs-target="#newStructureModal">
        <i class="fa-solid fa-plus me-1"></i> Create Assessment Structure
    </button>
</div>

<div class="row g-4">
    <!-- Left List: Structures -->
    <div class="col-lg-4">
        <div class="card-modern p-3 h-100">
            <h6 class="fw-bold mb-3" style="color: var(--eis-primary);">Configured Structures</h6>
            <div class="d-flex flex-column gap-2">
                <?php foreach ($structures as $st): ?>
                    <?php $isSel = $selectedStructure && (int)$selectedStructure['id'] === (int)$st['id']; ?>
                    <a href="<?= View::url('/admin/academic/assessments?structure_id=' . (int)$st['id']) ?>"
                       class="p-3 rounded-3 border text-decoration-none d-block <?= $isSel ? 'border-success bg-light' : 'bg-white' ?>"
                       style="<?= $isSel ? 'border: 2px solid var(--eis-primary) !important;' : '' ?>">
                        <div class="d-flex justify-content-between align-items-start gap-2 mb-1">
                            <div class="fw-bold text-dark small"><?= View::e($st['name']) ?></div>
                            <?php if ((int)$st['is_active'] === 1 && (int)$st['is_published'] === 1): ?>
                                <span class="badge bg-success text-white">Published</span>
                            <?php else: ?>
                                <span class="badge bg-warning text-dark">Draft</span>
                            <?php endif; ?>
                        </div>
                        <div class="small text-muted">
                            Scope: <strong class="text-uppercase"><?= View::e($st['scope_level']) ?></strong>
                            <?php if (!empty($st['class_name'])): ?> &bull; <?= View::e($st['class_name']) ?><?php endif; ?>
                            <?php if (!empty($st['subject_name'])): ?> &bull; <?= View::e($st['subject_name']) ?><?php endif; ?>
                            <?php if (!empty($st['department_name'])): ?> &bull; <?= View::e($st['department_name']) ?><?php endif; ?>
                        </div>
                        <div class="d-flex justify-content-between align-items-center mt-2 small">
                            <span><?= (int)$st['components_count'] ?> component(s)</span>
                            <span class="fw-bold <?= abs((float)$st['total_weight'] - 100.0) < 0.01 ? 'text-success' : 'text-danger' ?>">
                                Total Weight: <?= number_format((float)$st['total_weight'], 1) ?>%
                            </span>
                        </div>
                    </a>
                <?php endforeach; ?>
            </div>
        </div>
    </div>

    <!-- Right Workspace: Components & Calculator Preview -->
    <div class="col-lg-8">
        <?php if ($selectedStructure): ?>
            <?php
                $totWeight = (float)$selectedStructure['total_weight'];
                $isExact100 = abs($totWeight - 100.0) < 0.01;
            ?>
            <div class="card-modern p-4 mb-4">
                <div class="d-flex flex-wrap justify-content-between align-items-start gap-2 pb-3 mb-3 border-bottom">
                    <div>
                        <span class="badge-brand small mb-1 d-inline-block"><?= strtoupper(View::e($selectedStructure['scope_level'])) ?> &bull; <?= View::e($selectedStructure['year_name'] . ' / ' . $selectedStructure['term_name']) ?></span>
                        <h5 class="fw-bold mb-1 text-dark"><?= View::e($selectedStructure['name']) ?></h5>
                        <small class="text-muted"><?= View::e($selectedStructure['description'] ?: '') ?></small>
                    </div>
                    <div class="d-flex flex-wrap gap-2">
                        <button type="button" class="btn btn-sm btn-outline-green" data-bs-toggle="modal" data-bs-target="#addComponentModal">
                            <i class="fa-solid fa-plus me-1"></i> Add Component
                        </button>
                        <?php if ($isExact100): ?>
                            <a href="<?= View::url('/admin/academic/assessments/activate/' . (int)$selectedStructure['id']) ?>" class="btn btn-sm btn-primary-green">
                                <i class="fa-solid fa-check-double me-1"></i> Activate &amp; Publish
                            </a>
                        <?php else: ?>
                            <button type="button" class="btn btn-sm btn-secondary" disabled title="Total weight must equal 100%">
                                <i class="fa-solid fa-lock me-1"></i> Need 100% Weight
                            </button>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- 100% Weight Meter -->
                <div class="mb-4">
                    <div class="d-flex justify-content-between small mb-1">
                        <span class="fw-semibold text-muted">Active Component Weight Sum</span>
                        <strong class="<?= $isExact100 ? 'text-success' : 'text-danger' ?>"><?= number_format($totWeight, 2) ?>% / 100.00%</strong>
                    </div>
                    <div class="progress rounded-pill" style="height: 12px;">
                        <div class="progress-bar <?= $isExact100 ? 'bg-success' : ($totWeight > 100 ? 'bg-danger' : 'bg-warning') ?>" style="width: <?= min(100, $totWeight) ?>%;"></div>
                    </div>
                </div>

                <!-- Components Table -->
                <div class="table-responsive">
                    <table class="table table-modern">
                        <thead>
                            <tr>
                                <th>Order</th>
                                <th>Component</th>
                                <th>Weight %</th>
                                <th>Raw Mark Range</th>
                                <th>Flags</th>
                                <th class="text-end">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($selectedStructure['components'])): ?>
                                <tr><td colspan="6" class="text-center py-4 text-muted">No components added yet.</td></tr>
                            <?php else: ?>
                                <?php foreach ($selectedStructure['components'] as $c): ?>
                                    <tr>
                                        <td><span class="badge bg-light text-dark border">#<?= (int)$c['display_order'] ?></span></td>
                                        <td>
                                            <div class="fw-bold text-dark"><?= View::e($c['name']) ?> <small class="font-monospace text-muted">(<?= View::e($c['code']) ?>)</small></div>
                                            <small class="text-muted"><?= View::e($c['description'] ?: '') ?></small>
                                        </td>
                                        <td class="fw-bold" style="color: var(--eis-primary);"><?= number_format((float)$c['weight_percentage'], 2) ?>%</td>
                                        <td><?= number_format((float)$c['min_raw_mark'], 1) ?> &ndash; <?= number_format((float)$c['max_raw_mark'], 1) ?></td>
                                        <td>
                                            <?php if ((int)$c['is_compulsory'] === 1): ?><span class="badge bg-success-subtle text-success border">Compulsory</span><?php endif; ?>
                                            <?php if ((int)$c['include_in_final'] === 1): ?><span class="badge bg-info-subtle text-info-emphasis border">In Final</span><?php endif; ?>
                                            <?php if ((int)$c['is_active'] === 0): ?><span class="badge bg-secondary text-white">Inactive</span><?php endif; ?>
                                        </td>
                                        <td class="text-end">
                                            <button type="button" class="btn btn-sm btn-light border"
                                                    onclick='editComponent(<?= json_encode($c) ?>)' title="Edit">
                                                <i class="fa-solid fa-pen"></i>
                                            </button>
                                            <form method="POST" action="<?= View::url('/admin/academic/assessments/remove-component') ?>" class="d-inline" onsubmit="return confirm('Remove this component?');">
                                                <?= View::csrfField() ?>
                                                <input type="hidden" name="structure_id" value="<?= (int)$selectedStructure['id'] ?>">
                                                <input type="hidden" name="component_id" value="<?= (int)$c['id'] ?>">
                                                <button type="submit" class="btn btn-sm btn-light border text-danger"><i class="fa-solid fa-trash"></i></button>
                                            </form>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Interactive Formula & Final Score Simulation Preview -->
            <div class="card-modern p-4">
                <h6 class="fw-bold mb-2" style="color: var(--eis-primary);"><i class="fa-solid fa-calculator me-2"></i>Score Calculation Preview Simulator</h6>
                <p class="small text-muted mb-3">Formula: <code>Weighted Contribution = (Student Raw Score / Maximum Raw Score) &times; Component Weight</code></p>
                <div class="row g-2 mb-3">
                    <?php foreach ($selectedStructure['components'] as $c): ?>
                        <?php if ((int)$c['is_active'] !== 1 || (int)$c['include_in_final'] !== 1) continue; ?>
                        <div class="col-6 col-md-4">
                            <label class="form-label small fw-semibold mb-1"><?= View::e($c['name']) ?> (/<?= (float)$c['max_raw_mark'] ?>)</label>
                            <input type="number" step="0.5" min="0" max="<?= (float)$c['max_raw_mark'] ?>"
                                   value="<?= round((float)$c['max_raw_mark'] * 0.8, 1) ?>"
                                   class="form-control form-control-sm sim-input"
                                   data-max="<?= (float)$c['max_raw_mark'] ?>"
                                   data-weight="<?= (float)$c['weight_percentage'] ?>"
                                   oninput="runScoreSimulator()">
                        </div>
                    <?php endforeach; ?>
                </div>
                <div class="p-3 rounded-3 d-flex justify-content-between align-items-center" style="background: var(--eis-bg); border: 1.5px solid var(--eis-primary);">
                    <span class="fw-semibold text-dark">Simulated Final Weighted Score:</span>
                    <span class="fw-bold fs-4" style="color: var(--eis-primary);" id="simFinalOutput">80.00%</span>
                </div>
            </div>
        <?php endif; ?>
    </div>
</div>

<!-- Modal: New Assessment Structure -->
<div class="modal fade" id="newStructureModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4">
            <form method="POST" action="<?= View::url('/admin/academic/assessments/store-structure') ?>">
                <?= View::csrfField() ?>
                <div class="modal-header border-0 pt-4 px-4">
                    <h5 class="fw-bold mb-0" style="color: var(--eis-primary);">Create Assessment Structure</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Structure Name *</label>
                        <input type="text" name="name" class="form-control" required placeholder="e.g. Primary Mathematics Custom Model">
                    </div>
                    <div class="row g-2 mb-3">
                        <div class="col-6">
                            <label class="form-label fw-semibold">Academic Year</label>
                            <select name="academic_year_id" class="form-select">
                                <?php foreach ($years as $y): ?><option value="<?= (int)$y['id'] ?>" <?= (int)$y['id'] === $yearId ? 'selected' : '' ?>><?= View::e($y['name']) ?></option><?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-6">
                            <label class="form-label fw-semibold">Term</label>
                            <select name="term_id" class="form-select">
                                <?php foreach ($terms as $t): ?><option value="<?= (int)$t['id'] ?>" <?= (int)$t['id'] === $termId ? 'selected' : '' ?>><?= View::e($t['name']) ?></option><?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Scope Level *</label>
                        <select name="scope_level" class="form-select" id="structScopeSel" onchange="toggleScopeFields(this.value)">
                            <option value="global">School-Wide (Global Default)</option>
                            <option value="department">Department / School Level</option>
                            <option value="class">Specific Class</option>
                            <option value="subject">Specific Subject (All Classes)</option>
                            <option value="class_subject">Individual Class + Subject Combination</option>
                        </select>
                    </div>
                    <div class="mb-3 d-none" id="wrapDept">
                        <label class="form-label fw-semibold">Department</label>
                        <select name="department_id" class="form-select">
                            <?php foreach ($departments as $d): ?><option value="<?= (int)$d['id'] ?>"><?= View::e($d['name']) ?></option><?php endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-3 d-none" id="wrapClass">
                        <label class="form-label fw-semibold">Class</label>
                        <select name="class_id" class="form-select">
                            <?php foreach ($classes as $c): ?><option value="<?= (int)$c['id'] ?>"><?= View::e($c['name']) ?> (<?= View::e($c['nickname']) ?>)</option><?php endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-3 d-none" id="wrapSubject">
                        <label class="form-label fw-semibold">Subject</label>
                        <select name="subject_id" class="form-select">
                            <?php foreach ($subjects as $s): ?><option value="<?= (int)$s['id'] ?>"><?= View::e($s['name']) ?></option><?php endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Clone Components From (Optional)</label>
                        <select name="copy_from_id" class="form-select">
                            <option value="">Start Empty</option>
                            <?php foreach ($structures as $st): ?><option value="<?= (int)$st['id'] ?>"><?= View::e($st['name']) ?></option><?php endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-0">
                        <label class="form-label fw-semibold">Description</label>
                        <textarea name="description" class="form-control" rows="2"></textarea>
                    </div>
                </div>
                <div class="modal-footer border-0 px-4 pb-4">
                    <button type="button" class="btn btn-light border" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary-green px-4">Create Draft Structure</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal: Add/Edit Component -->
<?php if ($selectedStructure): ?>
<div class="modal fade" id="addComponentModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4">
            <form method="POST" action="<?= View::url('/admin/academic/assessments/add-component') ?>">
                <?= View::csrfField() ?>
                <input type="hidden" name="structure_id" value="<?= (int)$selectedStructure['id'] ?>">
                <input type="hidden" name="id" id="compIdInput" value="">
                <div class="modal-header border-0 pt-4 px-4">
                    <h5 class="fw-bold mb-0" style="color: var(--eis-primary);" id="compModalTitle">Add Assessment Component</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body p-4">
                    <div class="row g-3">
                        <div class="col-8">
                            <label class="form-label fw-semibold">Component Name *</label>
                            <input type="text" name="name" id="compName" class="form-control" required placeholder="e.g. Project Score">
                        </div>
                        <div class="col-4">
                            <label class="form-label fw-semibold">Short Code</label>
                            <input type="text" name="code" id="compCode" class="form-control font-monospace text-uppercase" placeholder="PRJ">
                        </div>
                        <div class="col-4">
                            <label class="form-label fw-semibold">Weight % *</label>
                            <input type="number" step="0.01" min="0" max="100" name="weight_percentage" id="compWeight" class="form-control" required>
                        </div>
                        <div class="col-4">
                            <label class="form-label fw-semibold">Max Raw Mark *</label>
                            <input type="number" step="0.01" min="0.5" name="max_raw_mark" id="compMax" class="form-control" required>
                        </div>
                        <div class="col-4">
                            <label class="form-label fw-semibold">Order</label>
                            <input type="number" min="1" name="display_order" id="compOrder" class="form-control" value="1">
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-semibold">Description</label>
                            <input type="text" name="description" id="compDesc" class="form-control">
                        </div>
                        <div class="col-4">
                            <label class="form-check small"><input type="checkbox" class="form-check-input" name="is_compulsory" id="compCompulsory" value="1" checked> Compulsory</label>
                        </div>
                        <div class="col-4">
                            <label class="form-check small"><input type="checkbox" class="form-check-input" name="include_in_final" id="compInclude" value="1" checked> Include in Final</label>
                        </div>
                        <div class="col-4">
                            <label class="form-check small"><input type="checkbox" class="form-check-input" name="allow_decimal" id="compDec" value="1" checked> Allow Decimals</label>
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-0 px-4 pb-4">
                    <button type="button" class="btn btn-light border" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary-green px-4">Save Component</button>
                </div>
            </form>
        </div>
    </div>
</div>
<?php endif; ?>

<script>
function toggleScopeFields(val) {
    document.getElementById('wrapDept').classList.toggle('d-none', val !== 'department');
    document.getElementById('wrapClass').classList.toggle('d-none', val !== 'class' && val !== 'class_subject');
    document.getElementById('wrapSubject').classList.toggle('d-none', val !== 'subject' && val !== 'class_subject');
}
function editComponent(c) {
    document.getElementById('compModalTitle').textContent = 'Edit Component: ' + c.name;
    document.getElementById('compIdInput').value = c.id;
    document.getElementById('compName').value = c.name;
    document.getElementById('compCode').value = c.code || '';
    document.getElementById('compWeight').value = c.weight_percentage;
    document.getElementById('compMax').value = c.max_raw_mark;
    document.getElementById('compOrder').value = c.display_order;
    document.getElementById('compDesc').value = c.description || '';
    document.getElementById('compCompulsory').checked = parseInt(c.is_compulsory) === 1;
    document.getElementById('compInclude').checked = parseInt(c.include_in_final) === 1;
    document.getElementById('compDec').checked = parseInt(c.allow_decimal) === 1;
    new bootstrap.Modal(document.getElementById('addComponentModal')).show();
}
function runScoreSimulator() {
    let total = 0;
    document.querySelectorAll('.sim-input').forEach(inp => {
        const raw = Math.max(0, Math.min(parseFloat(inp.dataset.max), parseFloat(inp.value || 0)));
        const max = parseFloat(inp.dataset.max || 1);
        const w = parseFloat(inp.dataset.weight || 0);
        if (max > 0) total += (raw / max) * w;
    });
    const out = document.getElementById('simFinalOutput');
    if (out) out.textContent = total.toFixed(2) + '%';
}
document.addEventListener('DOMContentLoaded', runScoreSimulator);
</script>
