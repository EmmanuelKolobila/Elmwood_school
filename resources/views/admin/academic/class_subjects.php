<?php
use App\Helpers\View;
?>
<div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center mb-4 gap-3">
    <div>
        <h2 class="h4 fw-bold mb-1" style="color: var(--eis-primary);">
            <i class="fa-solid fa-layer-group me-2"></i>Class &amp; Subject Assignment
        </h2>
        <p class="text-muted small mb-0">Map curriculum subjects to classes per academic year with assigned teachers and specific Lead Teachers</p>
    </div>
    <button type="button" class="btn btn-sm btn-primary-green" data-bs-toggle="modal" data-bs-target="#assignClassSubModal">
        <i class="fa-solid fa-plus me-1"></i> Assign Subjects to Class
    </button>
</div>

<!-- Filters -->
<div class="card-modern p-3 mb-4">
    <form method="GET" action="<?= View::url('/admin/academic/class-subjects') ?>" class="row g-2 align-items-end">
        <div class="col-6 col-md-2">
            <label class="form-label small fw-semibold mb-1">Academic Year</label>
            <select name="academic_year_id" class="form-select form-select-sm" onchange="this.form.submit()">
                <?php foreach ($years as $y): ?>
                    <option value="<?= (int)$y['id'] ?>" <?= (int)$y['id'] === $yearId ? 'selected' : '' ?>><?= View::e($y['name']) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-6 col-md-3">
            <label class="form-label small fw-semibold mb-1">Department / Level</label>
            <select name="department_id" class="form-select form-select-sm" onchange="this.form.submit()">
                <option value="">All Departments</option>
                <?php foreach ($departments as $d): ?>
                    <option value="<?= (int)$d['id'] ?>" <?= (int)($deptId ?? 0) === (int)$d['id'] ? 'selected' : '' ?>><?= View::e($d['name']) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-6 col-md-3">
            <label class="form-label small fw-semibold mb-1">Class</label>
            <select name="class_id" class="form-select form-select-sm" onchange="this.form.submit()">
                <option value="">All Classes</option>
                <?php foreach ($classes as $c): ?>
                    <option value="<?= (int)$c['id'] ?>" <?= (int)($classId ?? 0) === (int)$c['id'] ? 'selected' : '' ?>><?= View::e($c['name']) ?> (<?= View::e($c['nickname']) ?>)</option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-6 col-md-3">
            <label class="form-label small fw-semibold mb-1">Subject</label>
            <select name="subject_id" class="form-select form-select-sm" onchange="this.form.submit()">
                <option value="">All Subjects</option>
                <?php foreach ($subjects as $s): ?>
                    <option value="<?= (int)$s['id'] ?>" <?= (int)($subjectId ?? 0) === (int)$s['id'] ? 'selected' : '' ?>><?= View::e($s['name']) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-12 col-md-1">
            <button type="submit" class="btn btn-sm btn-primary-green w-100">Go</button>
        </div>
    </form>
</div>

<!-- Assignment Table -->
<div class="card-modern overflow-hidden">
    <div class="table-responsive">
        <table class="table table-modern">
            <thead>
                <tr>
                    <th>Class &amp; Level</th>
                    <th>Subject</th>
                    <th>Lead Teacher</th>
                    <th>Assigned Teachers</th>
                    <th>Requirement</th>
                    <th>Status</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($assignments)): ?>
                    <tr><td colspan="7" class="text-center py-5 text-muted">No class-subject assignments found for the selected filter.</td></tr>
                <?php else: ?>
                    <?php foreach ($assignments as $a): ?>
                        <tr>
                            <td>
                                <div class="fw-bold text-dark"><?= View::e($a['class_name']) ?> (<?= View::e($a['class_nickname']) ?>)</div>
                                <small class="text-muted"><?= View::e($a['department_name']) ?> &bull; <?= View::e($a['year_name']) ?></small>
                            </td>
                            <td>
                                <span class="badge bg-light text-dark border font-monospace me-1"><?= View::e($a['subject_code']) ?></span>
                                <strong><?= View::e($a['subject_name']) ?></strong>
                            </td>
                            <td>
                                <?php if (!empty($a['lead_first'])): ?>
                                    <span class="badge-brand small"><i class="fa-solid fa-star me-1"></i><?= View::e($a['lead_first'] . ' ' . $a['lead_last']) ?></span>
                                <?php else: ?>
                                    <span class="badge bg-warning-subtle text-warning-emphasis border">No Lead Assigned</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php if (empty($a['teachers'])): ?>
                                    <span class="text-muted small">None</span>
                                <?php else: ?>
                                    <?php foreach ($a['teachers'] as $t): ?>
                                        <span class="badge bg-light text-dark border me-1" style="font-size: 0.72rem;"><?= View::e($t['first_name'] . ' ' . $t['last_name']) ?></span>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </td>
                            <td>
                                <span class="badge <?= (int)$a['is_compulsory'] === 1 ? 'bg-success-subtle text-success' : 'bg-info-subtle text-info-emphasis' ?> border">
                                    <?= (int)$a['is_compulsory'] === 1 ? 'Compulsory' : 'Optional' ?>
                                </span>
                            </td>
                            <td>
                                <span class="badge <?= (int)$a['is_active'] === 1 ? 'bg-success-subtle text-success border border-success-subtle' : 'bg-secondary-subtle text-muted border' ?>">
                                    <?= (int)$a['is_active'] === 1 ? 'Active' : 'Inactive' ?>
                                </span>
                            </td>
                            <td class="text-end">
                                <button type="button" class="btn btn-sm btn-light border"
                                        onclick='openEditAssignment(<?= json_encode([
                                            "id"              => (int)$a["id"],
                                            "title"           => $a["class_name"] . " - " . $a["subject_name"],
                                            "lead_teacher_id" => $a["lead_teacher_id"],
                                            "teacher_ids"     => array_map(fn($t) => (int)$t["teacher_id"], $a["teachers"]),
                                            "is_compulsory"   => (int)$a["is_compulsory"],
                                            "is_active"       => (int)$a["is_active"],
                                        ]) ?>)' title="Edit Assignment">
                                    <i class="fa-solid fa-pen"></i> Edit
                                </button>
                                <a href="<?= View::url('/admin/academic/class-subjects/toggle/' . (int)$a['id']) ?>" class="btn btn-sm btn-light border" title="Toggle Active">
                                    <i class="fa-solid <?= (int)$a['is_active'] === 1 ? 'fa-toggle-on text-success' : 'fa-toggle-off text-muted' ?>"></i>
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Modal: Assign Subjects to Class -->
<div class="modal fade" id="assignClassSubModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4">
            <form method="POST" action="<?= View::url('/admin/academic/class-subjects/assign') ?>">
                <?= View::csrfField() ?>
                <div class="modal-header border-0 pt-4 px-4">
                    <h5 class="fw-bold mb-0" style="color: var(--eis-primary);">Assign Subjects to Class</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body p-4">
                    <div class="row g-3">
                        <div class="col-md-5">
                            <label class="form-label fw-semibold">Academic Year *</label>
                            <select name="academic_year_id" class="form-select" required>
                                <?php foreach ($years as $y): ?>
                                    <option value="<?= (int)$y['id'] ?>" <?= (int)$y['id'] === $yearId ? 'selected' : '' ?>><?= View::e($y['name']) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-7">
                            <label class="form-label fw-semibold">Target Class *</label>
                            <select name="class_id" class="form-select" required>
                                <?php foreach ($classes as $c): ?>
                                    <option value="<?= (int)$c['id'] ?>" <?= (int)($classId ?? 0) === (int)$c['id'] ? 'selected' : '' ?>><?= View::e($c['name']) ?> (<?= View::e($c['nickname']) ?>)</option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-semibold">Select Subjects (Duplicates automatically merged) *</label>
                            <div class="row g-2 p-3 rounded-3 bg-light border" style="max-height: 180px; overflow-y: auto;">
                                <?php foreach ($subjects as $s): ?>
                                    <div class="col-6 col-md-4">
                                        <label class="form-check small">
                                            <input type="checkbox" class="form-check-input" name="subject_ids[]" value="<?= (int)$s['id'] ?>">
                                            <strong><?= View::e($s['code']) ?></strong> &bull; <?= View::e($s['name']) ?>
                                        </label>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Specific Lead Teacher</label>
                            <select name="lead_teacher_id" class="form-select">
                                <option value="">Assign Lead Teacher...</option>
                                <?php foreach ($teachers as $t): ?>
                                    <option value="<?= (int)$t['id'] ?>"><?= View::e($t['first_name'] . ' ' . $t['last_name'] . ' (' . $t['staff_id'] . ')') ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Requirement Type</label>
                            <select name="is_compulsory" class="form-select">
                                <option value="1">Compulsory</option>
                                <option value="0">Optional</option>
                            </select>
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-semibold">Teaching Staff (Optional multi-select)</label>
                            <select name="teacher_ids[]" class="form-select" multiple size="3">
                                <?php foreach ($teachers as $t): ?>
                                    <option value="<?= (int)$t['id'] ?>"><?= View::e($t['first_name'] . ' ' . $t['last_name'] . ' (' . $t['role_name'] . ')') ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-0 px-4 pb-4">
                    <button type="button" class="btn btn-light border" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary-green px-4">Save Assignments</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal: Edit Assignment -->
<div class="modal fade" id="editAssignModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4">
            <form method="POST" action="<?= View::url('/admin/academic/class-subjects/update') ?>">
                <?= View::csrfField() ?>
                <input type="hidden" name="id" id="editAssignId">
                <div class="modal-header border-0 pt-4 px-4">
                    <h5 class="fw-bold mb-0" style="color: var(--eis-primary);" id="editAssignTitle">Update Assignment</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Lead Teacher</label>
                        <select name="lead_teacher_id" id="editAssignLead" class="form-select">
                            <option value="">None</option>
                            <?php foreach ($teachers as $t): ?>
                                <option value="<?= (int)$t['id'] ?>"><?= View::e($t['first_name'] . ' ' . $t['last_name']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Assigned Teachers (Ctrl/Cmd+Click)</label>
                        <select name="teacher_ids[]" id="editAssignTeachers" class="form-select" multiple size="4">
                            <?php foreach ($teachers as $t): ?>
                                <option value="<?= (int)$t['id'] ?>"><?= View::e($t['first_name'] . ' ' . $t['last_name']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="row g-2">
                        <div class="col-6">
                            <label class="form-label fw-semibold">Requirement</label>
                            <select name="is_compulsory" id="editAssignCompulsory" class="form-select">
                                <option value="1">Compulsory</option>
                                <option value="0">Optional</option>
                            </select>
                        </div>
                        <div class="col-6">
                            <label class="form-label fw-semibold">Status</label>
                            <select name="is_active" id="editAssignActive" class="form-select">
                                <option value="1">Active</option>
                                <option value="0">Inactive</option>
                            </select>
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-0 px-4 pb-4">
                    <button type="button" class="btn btn-light border" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary-green px-4">Save Changes</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function openEditAssignment(a) {
    document.getElementById('editAssignId').value = a.id;
    document.getElementById('editAssignTitle').textContent = a.title;
    document.getElementById('editAssignLead').value = a.lead_teacher_id || '';
    document.getElementById('editAssignCompulsory').value = a.is_compulsory;
    document.getElementById('editAssignActive').value = a.is_active;
    const sel = document.getElementById('editAssignTeachers');
    Array.from(sel.options).forEach(o => {
        o.selected = (a.teacher_ids || []).includes(parseInt(o.value));
    });
    new bootstrap.Modal(document.getElementById('editAssignModal')).show();
}
</script>
