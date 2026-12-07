<?php
use App\Helpers\View;
?>
<div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center mb-4 gap-3">
    <div>
        <h2 class="h4 fw-bold mb-1" style="color: var(--eis-primary);">
            <i class="fa-solid fa-book me-2"></i>Subjects Management
        </h2>
        <p class="text-muted small mb-0">Create, edit, categorize, activate/deactivate, and archive school subjects safely</p>
    </div>
    <div class="d-flex gap-2">
        <a href="<?= View::url('/admin/academic/subjects?archived=' . (($filters['archived'] ?? '0') === '1' ? '0' : '1')) ?>" class="btn btn-sm btn-light border">
            <i class="fa-solid fa-box-archive me-1"></i> <?= ($filters['archived'] ?? '0') === '1' ? 'View Active Subjects' : 'View Archived' ?>
        </a>
        <button type="button" class="btn btn-sm btn-primary-green" data-bs-toggle="modal" data-bs-target="#addSubjectModal">
            <i class="fa-solid fa-plus me-1"></i> Add New Subject
        </button>
    </div>
</div>

<!-- Search & Filters -->
<div class="card-modern p-3 mb-4">
    <form method="GET" action="<?= View::url('/admin/academic/subjects') ?>" class="row g-2 align-items-end">
        <input type="hidden" name="archived" value="<?= View::e($filters['archived'] ?? '0') ?>">
        <div class="col-md-4">
            <label class="form-label small fw-semibold mb-1">Search Subject</label>
            <input type="text" name="search" value="<?= View::e($filters['search'] ?? '') ?>" class="form-control form-control-sm" placeholder="Name, code, description...">
        </div>
        <div class="col-6 col-md-2">
            <label class="form-label small fw-semibold mb-1">Level / Dept</label>
            <select name="department_id" class="form-select form-select-sm">
                <option value="">All Levels</option>
                <?php foreach ($departments as $d): ?>
                    <option value="<?= (int)$d['id'] ?>" <?= (string)($filters['department_id'] ?? '') === (string)$d['id'] ? 'selected' : '' ?>><?= View::e($d['name']) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-6 col-md-3">
            <label class="form-label small fw-semibold mb-1">Category</label>
            <select name="category" class="form-select form-select-sm">
                <option value="">All Categories</option>
                <?php foreach ($categories as $cat): ?>
                    <option value="<?= View::e($cat) ?>" <?= ($filters['category'] ?? '') === $cat ? 'selected' : '' ?>><?= View::e($cat) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-6 col-md-2">
            <label class="form-label small fw-semibold mb-1">Status</label>
            <select name="status" class="form-select form-select-sm">
                <option value="">All</option>
                <option value="1" <?= ($filters['status'] ?? '') === '1' ? 'selected' : '' ?>>Active</option>
                <option value="0" <?= ($filters['status'] ?? '') === '0' ? 'selected' : '' ?>>Inactive</option>
            </select>
        </div>
        <div class="col-6 col-md-1">
            <button type="submit" class="btn btn-sm btn-primary-green w-100">Go</button>
        </div>
    </form>
</div>

<!-- Subjects Table -->
<div class="card-modern overflow-hidden">
    <div class="table-responsive">
        <table class="table table-modern">
            <thead>
                <tr>
                    <th>Subject Name</th>
                    <th>Code</th>
                    <th>Category</th>
                    <th>Assigned Classes</th>
                    <th>Assigned Teachers</th>
                    <th>Lead Teacher</th>
                    <th>Status</th>
                    <th>Date Created</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($subjects)): ?>
                    <tr><td colspan="9" class="text-center py-5 text-muted">No subjects match your filter criteria.</td></tr>
                <?php else: ?>
                    <?php foreach ($subjects as $sub): ?>
                        <tr>
                            <td>
                                <div class="fw-bold text-dark"><?= View::e($sub['name']) ?></div>
                                <div class="d-flex flex-wrap gap-1 mt-1">
                                    <span class="badge <?= (int)$sub['is_compulsory'] === 1 ? 'bg-success-subtle text-success' : 'bg-info-subtle text-info-emphasis' ?> border" style="font-size: 0.68rem;">
                                        <?= (int)$sub['is_compulsory'] === 1 ? 'Compulsory' : 'Optional' ?>
                                    </span>
                                    <?php if (!empty($sub['department_name'])): ?>
                                        <span class="badge bg-light text-muted border" style="font-size: 0.68rem;"><?= View::e($sub['department_name']) ?></span>
                                    <?php endif; ?>
                                </div>
                            </td>
                            <td><span class="badge bg-light text-dark border font-monospace"><?= View::e($sub['code']) ?></span></td>
                            <td><span class="badge-accent small"><?= View::e($sub['category'] ?? 'Core') ?></span></td>
                            <td>
                                <?php if (empty($sub['assigned_classes'])): ?>
                                    <span class="text-muted small">Not assigned</span>
                                <?php else: ?>
                                    <div class="d-flex flex-wrap gap-1" style="max-width: 220px;">
                                        <?php foreach (array_slice($sub['assigned_classes'], 0, 4) as $cn): ?>
                                            <span class="badge bg-light text-dark border" style="font-size: 0.68rem;"><?= View::e($cn) ?></span>
                                        <?php endforeach; ?>
                                        <?php if (count($sub['assigned_classes']) > 4): ?>
                                            <span class="badge bg-secondary-subtle text-dark" style="font-size: 0.68rem;">+<?= count($sub['assigned_classes']) - 4 ?> more</span>
                                        <?php endif; ?>
                                    </div>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php if (empty($sub['assigned_teachers'])): ?>
                                    <span class="text-muted small">None</span>
                                <?php else: ?>
                                    <small class="text-dark"><?= View::e(implode(', ', $sub['assigned_teachers'])) ?></small>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php if (empty($sub['lead_teachers'])): ?>
                                    <span class="text-muted small">Unassigned</span>
                                <?php else: ?>
                                    <span class="badge-brand small"><?= View::e(implode(', ', $sub['lead_teachers'])) ?></span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php if ((int)$sub['is_archived'] === 1): ?>
                                    <span class="badge bg-secondary text-white">Archived</span>
                                <?php elseif ((int)$sub['is_active'] === 1): ?>
                                    <span class="badge bg-success-subtle text-success border border-success-subtle">Active</span>
                                <?php else: ?>
                                    <span class="badge bg-warning-subtle text-warning-emphasis border">Inactive</span>
                                <?php endif; ?>
                            </td>
                            <td><small class="text-muted"><?= View::formatDate($sub['created_at'] ?? null) ?></small></td>
                            <td class="text-end">
                                <div class="d-inline-flex gap-1">
                                    <button type="button" class="btn btn-sm btn-light border"
                                            onclick='openEditSubject(<?= json_encode([
                                                "id" => (int)$sub["id"],
                                                "name" => $sub["name"],
                                                "code" => $sub["code"],
                                                "category" => $sub["category"],
                                                "department_id" => $sub["department_id"],
                                                "is_compulsory" => (int)$sub["is_compulsory"],
                                                "is_active" => (int)$sub["is_active"],
                                                "description" => $sub["description"] ?? "",
                                            ]) ?>)' title="Edit Subject">
                                        <i class="fa-solid fa-pen"></i>
                                    </button>
                                    <?php if ((int)$sub['is_archived'] === 0): ?>
                                        <a href="<?= View::url('/admin/academic/subjects/toggle/' . (int)$sub['id']) ?>" class="btn btn-sm btn-light border" title="Toggle Active/Inactive">
                                            <i class="fa-solid <?= (int)$sub['is_active'] === 1 ? 'fa-toggle-on text-success' : 'fa-toggle-off text-muted' ?>"></i>
                                        </a>
                                        <a href="<?= View::url('/admin/academic/subjects/archive/' . (int)$sub['id']) ?>" class="btn btn-sm btn-light border text-warning" onclick="return confirm('Archive this subject? Historical scores remain safely stored.');" title="Archive">
                                            <i class="fa-solid fa-box-archive"></i>
                                        </a>
                                    <?php else: ?>
                                        <a href="<?= View::url('/admin/academic/subjects/restore/' . (int)$sub['id']) ?>" class="btn btn-sm btn-outline-success" title="Restore">Restore</a>
                                    <?php endif; ?>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Modal: Add Subject -->
<div class="modal fade" id="addSubjectModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4">
            <form method="POST" action="<?= View::url('/admin/academic/subjects/store') ?>">
                <?= View::csrfField() ?>
                <div class="modal-header border-0 pt-4 px-4">
                    <h5 class="fw-bold mb-0" style="color: var(--eis-primary);"><i class="fa-solid fa-plus-circle me-2"></i>Add New Subject</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body p-4">
                    <div class="row g-3">
                        <div class="col-md-7">
                            <label class="form-label fw-semibold">Subject Name *</label>
                            <input type="text" name="name" class="form-control" required placeholder="e.g. Further Mathematics">
                        </div>
                        <div class="col-md-5">
                            <label class="form-label fw-semibold">Unique Code *</label>
                            <input type="text" name="code" class="form-control font-monospace text-uppercase" required placeholder="e.g. FMATH">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Category *</label>
                            <select name="category" class="form-select">
                                <?php foreach ($categories as $cat): ?>
                                    <option value="<?= View::e($cat) ?>"><?= View::e($cat) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Department / Level</label>
                            <select name="department_id" class="form-select">
                                <option value="">All Departments</option>
                                <?php foreach ($departments as $d): ?>
                                    <option value="<?= (int)$d['id'] ?>"><?= View::e($d['name']) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Requirement Type</label>
                            <select name="is_compulsory" class="form-select">
                                <option value="1">Compulsory Subject</option>
                                <option value="0">Optional / Elective</option>
                            </select>
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-semibold">Description</label>
                            <textarea name="description" class="form-control" rows="2" placeholder="Curriculum overview..."></textarea>
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-semibold">Assign to Classes (Optional immediate mapping)</label>
                            <div class="row g-2 p-2 rounded-3 bg-light border" style="max-height: 140px; overflow-y: auto;">
                                <?php foreach ($classes as $c): ?>
                                    <div class="col-6 col-md-4">
                                        <label class="form-check small">
                                            <input type="checkbox" class="form-check-input" name="class_ids[]" value="<?= (int)$c['id'] ?>">
                                            <?= View::e($c['name']) ?> (<?= View::e($c['nickname']) ?>)
                                        </label>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Lead Teacher (Optional)</label>
                            <select name="lead_teacher_id" class="form-select">
                                <option value="">Assign Later</option>
                                <?php foreach ($teachers as $t): ?>
                                    <option value="<?= (int)$t['id'] ?>"><?= View::e($t['first_name'] . ' ' . $t['last_name'] . ' (' . $t['staff_id'] . ')') ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Additional Teachers (Hold Ctrl/Cmd)</label>
                            <select name="teacher_ids[]" class="form-select" multiple size="3">
                                <?php foreach ($teachers as $t): ?>
                                    <option value="<?= (int)$t['id'] ?>"><?= View::e($t['first_name'] . ' ' . $t['last_name']) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-0 px-4 pb-4">
                    <button type="button" class="btn btn-light border" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary-green px-4">Create Subject</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal: Edit Subject -->
<div class="modal fade" id="editSubjectModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4">
            <form method="POST" action="<?= View::url('/admin/academic/subjects/update') ?>">
                <?= View::csrfField() ?>
                <input type="hidden" name="id" id="editSubId">
                <div class="modal-header border-0 pt-4 px-4">
                    <h5 class="fw-bold mb-0" style="color: var(--eis-primary);">Edit Subject</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body p-4">
                    <div class="row g-3">
                        <div class="col-8">
                            <label class="form-label fw-semibold">Subject Name *</label>
                            <input type="text" name="name" id="editSubName" class="form-control" required>
                        </div>
                        <div class="col-4">
                            <label class="form-label fw-semibold">Code *</label>
                            <input type="text" name="code" id="editSubCode" class="form-control font-monospace text-uppercase" required>
                        </div>
                        <div class="col-6">
                            <label class="form-label fw-semibold">Category</label>
                            <select name="category" id="editSubCategory" class="form-select">
                                <?php foreach ($categories as $cat): ?>
                                    <option value="<?= View::e($cat) ?>"><?= View::e($cat) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-6">
                            <label class="form-label fw-semibold">Department</label>
                            <select name="department_id" id="editSubDept" class="form-select">
                                <option value="">All Departments</option>
                                <?php foreach ($departments as $d): ?>
                                    <option value="<?= (int)$d['id'] ?>"><?= View::e($d['name']) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-6">
                            <label class="form-label fw-semibold">Type</label>
                            <select name="is_compulsory" id="editSubCompulsory" class="form-select">
                                <option value="1">Compulsory</option>
                                <option value="0">Optional</option>
                            </select>
                        </div>
                        <div class="col-6">
                            <label class="form-label fw-semibold">Status</label>
                            <select name="is_active" id="editSubActive" class="form-select">
                                <option value="1">Active</option>
                                <option value="0">Inactive</option>
                            </select>
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-semibold">Description</label>
                            <textarea name="description" id="editSubDesc" class="form-control" rows="2"></textarea>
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
function openEditSubject(sub) {
    document.getElementById('editSubId').value = sub.id;
    document.getElementById('editSubName').value = sub.name;
    document.getElementById('editSubCode').value = sub.code;
    document.getElementById('editSubCategory').value = sub.category || 'Core';
    document.getElementById('editSubDept').value = sub.department_id || '';
    document.getElementById('editSubCompulsory').value = sub.is_compulsory;
    document.getElementById('editSubActive').value = sub.is_active;
    document.getElementById('editSubDesc').value = sub.description || '';
    new bootstrap.Modal(document.getElementById('editSubjectModal')).show();
}
</script>
