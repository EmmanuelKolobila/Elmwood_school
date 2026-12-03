<?php
use App\Helpers\View;
?>

<div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">
    <div>
        <h3 class="fw-bold mb-1" style="color: var(--eis-primary);">School Structure &amp; Classes</h3>
        <p class="text-muted small mb-0">Manage Elmwood departments, key stages, classes and assigned class nicknames</p>
    </div>
    <div>
        <button type="button" class="btn btn-primary-green btn-sm" data-bs-toggle="modal" data-bs-target="#addClassModal">
            <i class="fa-solid fa-plus me-1"></i> Add New Class
        </button>
    </div>
</div>

<!-- Department Cards with Accordions or Grids -->
<div class="row g-4">
    <?php foreach ($departments as $dept): ?>
        <div class="col-12">
            <div class="card-modern p-4">
                <div class="d-flex flex-wrap justify-content-between align-items-center mb-3 border-bottom pb-2">
                    <div>
                        <div class="d-flex align-items-center gap-2">
                            <h4 class="fw-bold mb-0 text-primary-green"><?= View::e($dept['name']) ?></h4>
                            <span class="badge bg-light text-dark border font-monospace"><?= View::e($dept['code']) ?></span>
                        </div>
                        <p class="text-muted small mb-0 mt-1"><?= View::e($dept['description']) ?></p>
                    </div>
                    <div>
                        <span class="badge-brand"><?= count($dept['classes']) ?> Classes</span>
                    </div>
                </div>

                <!-- Classes Table -->
                <div class="table-responsive-wrapper">
                    <table class="table table-modern">
                        <thead>
                            <tr>
                                <th>Class &amp; Nickname</th>
                                <th>Key Stage &amp; Room</th>
                                <th>Max Capacity</th>
                                <th>Status</th>
                                <th class="text-end">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($dept['classes'])): ?>
                                <?php foreach ($dept['classes'] as $cls): ?>
                                    <tr>
                                        <td>
                                            <div class="fw-bold"><?= View::e($cls['name']) ?></div>
                                            <span class="badge-brand fw-bold mt-1 d-inline-block" style="font-size: 0.75rem;">
                                                <i class="fa-solid fa-leaf me-1"></i> <?= View::e($cls['nickname']) ?>
                                            </span>
                                        </td>
                                        <td>
                                            <div class="small text-dark"><?= View::e($cls['key_stage_name'] ?? 'General') ?></div>
                                            <small class="text-muted">Room: <?= View::e($cls['room_number'] ?? 'N/A') ?></small>
                                        </td>
                                        <td class="small"><?= (int)$cls['capacity'] ?> learners</td>
                                        <td>
                                            <?php if ($cls['is_active']): ?>
                                                <span class="badge bg-success">Active</span>
                                            <?php else: ?>
                                                <span class="badge bg-secondary">Inactive</span>
                                            <?php endif; ?>
                                        </td>
                                        <td class="text-end">
                                            <button type="button" class="btn btn-sm btn-outline-secondary edit-class-btn"
                                                data-id="<?= $cls['id'] ?>"
                                                data-dept="<?= $cls['department_id'] ?>"
                                                data-keystage="<?= $cls['key_stage_id'] ?>"
                                                data-name="<?= View::e($cls['name']) ?>"
                                                data-nickname="<?= View::e($cls['nickname']) ?>"
                                                data-room="<?= View::e($cls['room_number'] ?? '') ?>"
                                                data-capacity="<?= $cls['capacity'] ?>"
                                                data-sort="<?= $cls['sort_order'] ?>"
                                                data-active="<?= $cls['is_active'] ?>"
                                                data-bs-toggle="modal" data-bs-target="#editClassModal">
                                                <i class="fa-solid fa-pen-to-square me-1"></i> Edit
                                            </button>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr><td colspan="5" class="text-center py-3 text-muted">No classes configured under this department.</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    <?php endforeach; ?>
</div>

<!-- Modal: Add New Class -->
<div class="modal fade" id="addClassModal" tabindex="-1" aria-labelledby="addClassModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content border-0 shadow">
            <form action="<?= View::url('/admin/structure/classes/store') ?>" method="POST">
                <?= View::csrfField() ?>
                <div class="modal-header border-bottom">
                    <h5 class="modal-title fw-bold" id="addClassModalLabel">Add New Class</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="form-label" for="add_department_id">Department <span class="text-danger">*</span></label>
                        <select class="form-select" id="add_department_id" name="department_id" required>
                            <option value="" selected disabled>Select Department</option>
                            <?php foreach ($departments as $d): ?>
                                <option value="<?= $d['id'] ?>"><?= View::e($d['name']) ?> (<?= View::e($d['code']) ?>)</option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label" for="add_key_stage_id">Key Stage (Optional)</label>
                        <select class="form-select" id="add_key_stage_id" name="key_stage_id">
                            <option value="">None / General</option>
                            <?php foreach ($keyStages as $ks): ?>
                                <option value="<?= $ks['id'] ?>"><?= View::e($ks['name']) ?> (<?= View::e($ks['code']) ?>)</option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="row g-2 mb-3">
                        <div class="col-sm-6">
                            <label class="form-label" for="add_name">Class Name <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="add_name" name="name" placeholder="e.g. Year 7" required>
                        </div>
                        <div class="col-sm-6">
                            <label class="form-label" for="add_nickname">Class Nickname <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="add_nickname" name="nickname" placeholder="e.g. Baobab" required>
                        </div>
                    </div>

                    <div class="row g-2 mb-3">
                        <div class="col-sm-6">
                            <label class="form-label" for="add_room_number">Room / Location</label>
                            <input type="text" class="form-control" id="add_room_number" name="room_number" placeholder="e.g. Rm 104">
                        </div>
                        <div class="col-sm-6">
                            <label class="form-label" for="add_capacity">Max Capacity</label>
                            <input type="number" class="form-control" id="add_capacity" name="capacity" value="25" min="1" max="100">
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label" for="add_sort_order">Sort Order</label>
                        <input type="number" class="form-control" id="add_sort_order" name="sort_order" value="10">
                    </div>
                </div>
                <div class="modal-footer border-top">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary-green">Create Class</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal: Edit Class -->
<div class="modal fade" id="editClassModal" tabindex="-1" aria-labelledby="editClassModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content border-0 shadow">
            <form id="editClassForm" action="" method="POST">
                <?= View::csrfField() ?>
                <div class="modal-header border-bottom">
                    <h5 class="modal-title fw-bold" id="editClassModalLabel">Edit Class Information</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="form-label" for="edit_department_id">Department</label>
                        <select class="form-select" id="edit_department_id" name="department_id" required>
                            <?php foreach ($departments as $d): ?>
                                <option value="<?= $d['id'] ?>"><?= View::e($d['name']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label" for="edit_key_stage_id">Key Stage</label>
                        <select class="form-select" id="edit_key_stage_id" name="key_stage_id">
                            <option value="">None / General</option>
                            <?php foreach ($keyStages as $ks): ?>
                                <option value="<?= $ks['id'] ?>"><?= View::e($ks['name']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="row g-2 mb-3">
                        <div class="col-sm-6">
                            <label class="form-label" for="edit_name">Class Name</label>
                            <input type="text" class="form-control" id="edit_name" name="name" required>
                        </div>
                        <div class="col-sm-6">
                            <label class="form-label" for="edit_nickname">Class Nickname</label>
                            <input type="text" class="form-control" id="edit_nickname" name="nickname" required>
                        </div>
                    </div>

                    <div class="row g-2 mb-3">
                        <div class="col-sm-6">
                            <label class="form-label" for="edit_room_number">Room Number</label>
                            <input type="text" class="form-control" id="edit_room_number" name="room_number">
                        </div>
                        <div class="col-sm-6">
                            <label class="form-label" for="edit_capacity">Max Capacity</label>
                            <input type="number" class="form-control" id="edit_capacity" name="capacity" min="1" max="100">
                        </div>
                    </div>

                    <div class="row g-2 mb-3">
                        <div class="col-sm-6">
                            <label class="form-label" for="edit_sort_order">Sort Order</label>
                            <input type="number" class="form-control" id="edit_sort_order" name="sort_order">
                        </div>
                        <div class="col-sm-6 d-flex align-items-center mt-3">
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" id="edit_is_active" name="is_active" value="1">
                                <label class="form-check-label" for="edit_is_active">Class is Active</label>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-top">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary-green">Save Changes</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const editButtons = document.querySelectorAll('.edit-class-btn');
        const form = document.getElementById('editClassForm');

        editButtons.forEach(btn => {
            btn.addEventListener('click', function () {
                const id = this.getAttribute('data-id');
                form.action = '<?= View::url("/admin/structure/classes/update/") ?>' + id;

                document.getElementById('edit_department_id').value = this.getAttribute('data-dept');
                document.getElementById('edit_key_stage_id').value = this.getAttribute('data-keystage') || '';
                document.getElementById('edit_name').value = this.getAttribute('data-name');
                document.getElementById('edit_nickname').value = this.getAttribute('data-nickname');
                document.getElementById('edit_room_number').value = this.getAttribute('data-room');
                document.getElementById('edit_capacity').value = this.getAttribute('data-capacity');
                document.getElementById('edit_sort_order').value = this.getAttribute('data-sort');
                document.getElementById('edit_is_active').checked = (this.getAttribute('data-active') === '1');
            });
        });
    });
</script>
