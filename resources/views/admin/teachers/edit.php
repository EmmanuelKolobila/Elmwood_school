<?php
use App\Helpers\View;
use App\Models\Teacher;

$normalizedRole = Teacher::normalizeRole($teacher['primary_role'] ?? 'lead_teacher');
?>

<div class="mb-4">
    <a href="<?= View::url("/admin/teachers/view/{$teacher['id']}") ?>" class="text-decoration-none small text-muted">
        &larr; Back to Teacher Profile
    </a>
    <h3 class="fw-bold mt-1" style="color: var(--eis-primary);">Edit Teacher: <?= View::e($teacher['first_name'] . ' ' . $teacher['last_name']) ?></h3>
</div>

<form action="<?= View::url("/admin/teachers/update/{$teacher['id']}") ?>" method="POST" enctype="multipart/form-data">
    <?= View::csrfField() ?>

    <div class="row g-4">
        <div class="col-lg-8">
            <div class="card-modern p-4 p-md-5">
                <h5 class="fw-bold mb-3 border-bottom pb-2">Teacher Particulars &amp; Credentials</h5>

                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label" for="edit_t_first_name">First Name <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="edit_t_first_name" name="first_name" value="<?= View::e($teacher['first_name']) ?>" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label" for="edit_t_last_name">Last Name <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="edit_t_last_name" name="last_name" value="<?= View::e($teacher['last_name']) ?>" required>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label" for="edit_t_email">Email Address <span class="text-danger">*</span></label>
                        <input type="email" class="form-control" id="edit_t_email" name="email" value="<?= View::e($teacher['email']) ?>" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label" for="edit_t_phone">Phone Number <span class="text-danger">*</span></label>
                        <input type="tel" class="form-control" id="edit_t_phone" name="phone" value="<?= View::e($teacher['phone']) ?>" required>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label" for="edit_t_department_id">Department</label>
                        <select class="form-select" id="edit_t_department_id" name="department_id">
                            <option value="">General / Cross-Department</option>
                            <?php foreach ($departments as $d): ?>
                                <option value="<?= $d['id'] ?>" <?= ($teacher['department_id'] == $d['id']) ? 'selected' : '' ?>><?= View::e($d['name']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label" for="edit_t_role_key">Teacher Role</label>
                        <select class="form-select" id="edit_t_role_key" name="role_key">
                            <option value="lead_teacher" <?= ($normalizedRole === 'lead_teacher') ? 'selected' : '' ?>>Lead Teacher</option>
                            <option value="principal" <?= ($normalizedRole === 'principal') ? 'selected' : '' ?>>Principal</option>
                            <option value="primary_coordinator" <?= ($normalizedRole === 'primary_coordinator') ? 'selected' : '' ?>>Primary Coordinator</option>
                            <option value="eyfs_head" <?= ($normalizedRole === 'eyfs_head') ? 'selected' : '' ?>>Head of Early Years Foundation (EYFS)</option>
                            <option value="teaching_assistant" <?= ($normalizedRole === 'teaching_assistant') ? 'selected' : '' ?>>Teaching / Learning Support Assistant</option>
                        </select>
                    </div>

                    <div class="col-12" id="editAssignedClassWrapper">
                        <div class="p-3 rounded-3 border" style="background: #f7f9f2;">
                            <label class="form-label fw-semibold" for="edit_t_assigned_class_id">
                                <i class="fa-solid fa-chalkboard me-1 text-primary-green"></i> Assigned Class
                            </label>
                            <select class="form-select" id="edit_t_assigned_class_id" name="assigned_class_id">
                                <option value="">Select class (EYFS, Year 1–6, or SEND)...</option>
                                <?php foreach ($classes as $cls): ?>
                                    <option value="<?= (int)$cls['id'] ?>" data-dept="<?= (int)$cls['department_id'] ?>" <?= ((int)($teacher['assigned_class_id'] ?? 0) === (int)$cls['id']) ? 'selected' : '' ?>>
                                        <?= View::e($cls['name']) ?> &bull; <?= View::e($cls['nickname']) ?> (<?= View::e($cls['department_name']) ?>)
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label" for="edit_t_hire_date">Appointment Date</label>
                        <input type="date" class="form-control" id="edit_t_hire_date" name="hire_date" value="<?= View::e($teacher['hire_date']) ?>" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label" for="edit_t_status">Employment Status</label>
                        <select class="form-select" id="edit_t_status" name="teacher_status">
                            <option value="Active" <?= ($teacher['status'] === 'Active') ? 'selected' : '' ?>>Active</option>
                            <option value="On Leave" <?= ($teacher['status'] === 'On Leave') ? 'selected' : '' ?>>On Leave</option>
                            <option value="Resigned" <?= ($teacher['status'] === 'Resigned') ? 'selected' : '' ?>>Resigned</option>
                            <option value="Terminated" <?= ($teacher['status'] === 'Terminated') ? 'selected' : '' ?>>Terminated</option>
                        </select>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label" for="edit_t_qualification">Highest Qualification</label>
                        <input type="text" class="form-control" id="edit_t_qualification" name="qualification" value="<?= View::e($teacher['qualification'] ?? '') ?>">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label" for="edit_t_specialization">Subject Specialization</label>
                        <input type="text" class="form-control" id="edit_t_specialization" name="specialization" value="<?= View::e($teacher['specialization'] ?? '') ?>">
                    </div>

                    <div class="col-12">
                        <label class="form-label" for="edit_t_password">Reset Password (Leave blank to keep unchanged)</label>
                        <input type="password" class="form-control" id="edit_t_password" name="password" placeholder="••••••••" minlength="6">
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card-modern p-4 mb-4 text-center">
                <h5 class="fw-bold mb-3">Profile Picture</h5>
                <div class="mb-3">
                    <div class="rounded-circle border mx-auto d-flex align-items-center justify-content-center overflow-hidden" style="width:140px; height:140px; background:#f7f9f2;">
                        <?php if (!empty($teacher['avatar'])): ?>
                            <img id="photoPreview" src="<?= View::asset($teacher['avatar']) ?>" alt="Preview" style="width:100%; height:100%; object-fit:cover;" onerror="this.style.display='none'; document.getElementById('photoPlaceholder').style.display='block';">
                            <i id="photoPlaceholder" class="fa-solid fa-user-circle fa-5x text-muted opacity-50" style="display:none;"></i>
                        <?php else: ?>
                            <i id="photoPlaceholder" class="fa-solid fa-user-circle fa-5x text-muted opacity-50"></i>
                            <img id="photoPreview" src="" alt="Preview" style="display:none; width:100%; height:100%; object-fit:cover;">
                        <?php endif; ?>
                    </div>
                </div>
                <div class="mb-2 text-start">
                    <label class="form-label small" for="edit_t_photo">Change Photo (Optional)</label>
                    <input type="file" class="form-control" id="edit_t_photo" name="photo" accept="image/jpeg,image/png,image/webp">
                </div>
            </div>

            <div class="card-modern p-4">
                <div class="d-grid gap-2">
                    <button type="submit" class="btn btn-primary-green btn-lg py-2">
                        <i class="fa-solid fa-check me-2"></i> Save Changes
                    </button>
                    <a href="<?= View::url("/admin/teachers/view/{$teacher['id']}") ?>" class="btn btn-outline-secondary">
                        Cancel
                    </a>
                </div>
            </div>
        </div>
    </div>
</form>

<script>
    const photoInput = document.getElementById('edit_t_photo');
    const photoPreview = document.getElementById('photoPreview');
    const photoPlaceholder = document.getElementById('photoPlaceholder');
    if (photoInput) {
        photoInput.addEventListener('change', function () {
            const file = this.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function (e) {
                    photoPreview.src = e.target.result;
                    photoPreview.style.display = 'block';
                    if (photoPlaceholder) photoPlaceholder.style.display = 'none';
                };
                reader.readAsDataURL(file);
            }
        });
    }

    const roleSelect = document.getElementById('edit_t_role_key');
    const classWrapper = document.getElementById('editAssignedClassWrapper');
    const classSelect = document.getElementById('edit_t_assigned_class_id');
    const deptSelect = document.getElementById('edit_t_department_id');
    function syncEditRoleClassUI() {
        const role = roleSelect.value;
        const showClass = (role === 'lead_teacher' || role === 'teaching_assistant');
        classWrapper.style.display = showClass ? 'block' : 'none';
        classSelect.required = (role === 'lead_teacher');
    }
    if (roleSelect && classSelect) {
        roleSelect.addEventListener('change', syncEditRoleClassUI);
        classSelect.addEventListener('change', function () {
            const opt = this.options[this.selectedIndex];
            const dId = opt ? opt.getAttribute('data-dept') : '';
            if (dId && deptSelect) deptSelect.value = dId;
        });
        syncEditRoleClassUI();
    }
</script>
