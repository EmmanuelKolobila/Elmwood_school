<?php
use App\Helpers\View;
?>

<div class="mb-4">
    <a href="<?= View::url('/admin/teachers') ?>" class="text-decoration-none small text-muted">
        &larr; Back to Teachers Directory
    </a>
    <h3 class="fw-bold mt-1" style="color: var(--eis-primary);">Register Educator / Teacher</h3>
    <p class="text-muted small">Create teacher profile and secure portal login credentials</p>
</div>

<form action="<?= View::url('/admin/teachers/store') ?>" method="POST" enctype="multipart/form-data">
    <?= View::csrfField() ?>

    <div class="row g-4">
        <!-- Col 1: Account & Identity -->
        <div class="col-lg-7">
            <div class="card-modern p-4 mb-4">
                <div class="d-flex justify-content-between align-items-center mb-3 border-bottom pb-2">
                    <h5 class="fw-bold mb-0">1. Teacher Profile &amp; Login</h5>
                    <span class="badge-brand font-monospace">Staff ID: <?= View::e($nextStaffId) ?></span>
                    <input type="hidden" name="staff_id" value="<?= View::e($nextStaffId) ?>">
                </div>

                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label" for="t_first_name">First Name <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="t_first_name" name="first_name" placeholder="e.g. David" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label" for="t_last_name">Last Name <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="t_last_name" name="last_name" placeholder="e.g. Ouma" required>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label" for="t_email">Email Address <span class="text-danger">*</span></label>
                        <input type="email" class="form-control" id="t_email" name="email" placeholder="e.g. d.ouma@elmwoodschool.ac" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label" for="t_phone">Phone Number <span class="text-danger">*</span></label>
                        <input type="tel" class="form-control" id="t_phone" name="phone" placeholder="e.g. +256 772 345 678" required>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label" for="t_password">Initial Portal Password <span class="text-danger">*</span></label>
                        <input type="password" class="form-control" id="t_password" name="password" placeholder="Min 6 characters" minlength="6" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label" for="t_role_key">Teacher Role <span class="text-danger">*</span></label>
                        <select class="form-select" id="t_role_key" name="role_key" required>
                            <option value="lead_teacher" selected>Lead Teacher</option> 
                            <option value="principal">Principal</option>
                            <option value="primary_coordinator">Primary Coordinator</option>
                            <option value="eyfs_head">Head of Early Years Foundation (EYFS)</option>
                            <option value="teaching_assistant">Teaching & Learning Support Assistant</option>
                        </select>
                    </div>

                    <div class="col-12" id="assignedClassWrapper">
                        <div class="p-3 rounded-3 border" style="background: #f7f9f2; border-color: var(--eis-border) !important;">
                            <label class="form-label fw-semibold" for="t_assigned_class_id">
                                <i class="fa-solid fa-chalkboard me-1 text-primary-green"></i>
                                Assigned Class <span class="text-danger" id="assignedClassRequiredMark">*</span>
                            </label>
                            <select class="form-select" id="t_assigned_class_id" name="assigned_class_id" required>
                                <option value="">Select class (EYFS, Year 1–6, or SEND)...</option>
                                <?php foreach ($classes as $cls): ?>
                                    <option value="<?= (int)$cls['id'] ?>" data-dept="<?= (int)$cls['department_id'] ?>">
                                        <?= View::e($cls['name']) ?> &bull; <?= View::e($cls['nickname']) ?> (<?= View::e($cls['department_name']) ?>)
                                    </option>
                                <?php endforeach; ?>
                            </select>
                            <small class="text-muted d-block mt-1" id="assignedClassHint">
                                Lead Teachers manage academic works, attendance, exams, report card loading, and pickup/drop-off for this class.
                            </small>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card-modern p-4">
                <h5 class="fw-bold mb-3 border-bottom pb-2">2. Department &amp; Professional Qualifications</h5>

                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label" for="t_department_id">Primary Department</label>
                        <select class="form-select" id="t_department_id" name="department_id">
                            <option value="">General / Cross-Department</option>
                            <?php foreach ($departments as $d): ?>
                                <option value="<?= $d['id'] ?>"><?= View::e($d['name']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label" for="t_hire_date">Date of Appointment <span class="text-danger">*</span></label>
                        <input type="date" class="form-control" id="t_hire_date" name="hire_date" value="<?= date('Y-m-d') ?>" required>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label" for="t_qualification">Highest Qualification</label>
                        <input type="text" class="form-control" id="t_qualification" name="qualification" placeholder="e.g. B.Ed English & Literature, PGDE">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label" for="t_specialization">Subject Specialization</label>
                        <input type="text" class="form-control" id="t_specialization" name="specialization" placeholder="e.g. Early Literacy, STEM & Robotics">
                    </div>
                </div>
            </div>
        </div>

        <!-- Col 2: Profile Picture, Role Guide & Submit -->
        <div class="col-lg-5">
            <div class="card-modern p-4 mb-4 text-center">
                <h5 class="fw-bold mb-3">Teacher Profile Picture</h5>
                <div class="mb-3">
                    <div class="rounded-circle border mx-auto d-flex align-items-center justify-content-center overflow-hidden" style="width:140px; height:140px; background:#f7f9f2;">
                        <img id="photoPreview" src="" alt="Preview" style="display:none; width:100%; height:100%; object-fit:cover;">
                        <i id="photoPlaceholder" class="fa-solid fa-user-circle fa-5x text-muted opacity-50"></i>
                    </div>
                </div>
                <div class="mb-2 text-start">
                    <label class="form-label small" for="t_photo">Upload Photo (JPG, PNG, WebP &bull; Max 2MB)</label>
                    <input type="file" class="form-control" id="t_photo" name="photo" accept="image/jpeg,image/png,image/webp">
                </div>
                <div class="small text-muted text-start">
                    <i class="fa-solid fa-circle-info text-info me-1"></i> Shown in the Teachers Directory, Teacher Portal, and staff profile header.
                </div>
            </div>

            <div class="card-modern p-4 mb-4">
                <h5 class="fw-bold mb-2">Role Responsibilities</h5>
                <ul class="list-unstyled small text-muted d-flex flex-column gap-2 mb-0">
                    <li class="d-flex gap-2">
                        <i class="fa-solid fa-check text-primary-green mt-1"></i>
                        <span><strong>Principal:</strong> Academic records &amp; student work across all classes, report card approvals, and pickup/drop-off oversight.</span>
                    </li>
                    <li class="d-flex gap-2">
                        <i class="fa-solid fa-check text-primary-green mt-1"></i>
                        <span><strong>Primary Coordinator:</strong> Academic records, exams/reports oversight, and pickup/drop-off for Primary (Year 1 – Year 6).</span>
                    </li>
                    <li class="d-flex gap-2">
                        <i class="fa-solid fa-check text-primary-green mt-1"></i>
                        <span><strong>Head of EYFS:</strong> Academic records, reports oversight, and pickup/drop-off for Little Tots, Pre Nursery, Nursery 1, Nursery 2 &amp; Reception.</span>
                    </li>
                    <li class="d-flex gap-2">
                        <i class="fa-solid fa-check text-primary-green mt-1"></i>
                        <span><strong>Lead Teacher:</strong> Loads academic works, takes attendance, manages all exams &amp; report card loading, and student pickup/drop-off for their class.</span>
                    </li>
                    <li class="d-flex gap-2">
                        <i class="fa-solid fa-check text-primary-green mt-1"></i>
                        <span><strong>Teaching & Learning Support Assistant:</strong> Takes attendance and accesses student pickup &amp; drop-off operations.</span>
                    </li>
                </ul>
            </div>

            <div class="card-modern p-4">
                <div class="d-grid gap-2">
                    <button type="submit" class="btn btn-primary-green btn-lg py-3">
                        <i class="fa-solid fa-user-plus me-2"></i> Register Teacher
                    </button>
                    <a href="<?= View::url('/admin/teachers') ?>" class="btn btn-outline-secondary">
                        Cancel
                    </a>
                </div>
            </div>
        </div>
    </div>
</form>

<script>
    const photoInput = document.getElementById('t_photo');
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

    const roleSelect = document.getElementById('t_role_key');
    const classWrapper = document.getElementById('assignedClassWrapper');
    const classSelect = document.getElementById('t_assigned_class_id');
    const reqMark = document.getElementById('assignedClassRequiredMark');
    const classHint = document.getElementById('assignedClassHint');
    const deptSelect = document.getElementById('t_department_id');

    function syncRoleClassUI() {
        const role = roleSelect.value;
        const showClass = (role === 'lead_teacher' || role === 'teaching_assistant');
        classWrapper.style.display = showClass ? 'block' : 'none';
        classSelect.required = (role === 'lead_teacher');
        if (reqMark) reqMark.style.display = (role === 'lead_teacher') ? 'inline' : 'none';
        if (classHint) {
            classHint.innerText = role === 'teaching_assistant'
                ? 'Optional: assign the classroom this Teaching / Learning Support Assistant supports for attendance and pickup/drop-off.'
                : 'Lead Teachers manage academic works, attendance, exams, report card loading, and pickup/drop-off for this class.';
        }

        // Auto-select matching department for coordinator/head roles
        if (deptSelect) {
            if (role === 'primary_coordinator') {
                Array.from(deptSelect.options).forEach(o => { if (o.text.includes('Primary')) deptSelect.value = o.value; });
            } else if (role === 'eyfs_head') {
                Array.from(deptSelect.options).forEach(o => { if (o.text.includes('EYFS')) deptSelect.value = o.value; });
            } else if (role === 'principal') {
                deptSelect.value = '';
            }
        }
    }

    if (roleSelect && classSelect) {
        roleSelect.addEventListener('change', syncRoleClassUI);
        classSelect.addEventListener('change', function () {
            const opt = this.options[this.selectedIndex];
            const dId = opt ? opt.getAttribute('data-dept') : '';
            if (dId && deptSelect) deptSelect.value = dId;
        });
        syncRoleClassUI();
    }
</script>
