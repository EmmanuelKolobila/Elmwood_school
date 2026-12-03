<?php
use App\Helpers\View;
?>

<div class="mb-4">
    <a href="<?= View::url('/admin/students') ?>" class="text-decoration-none small text-muted">
        &larr; Back to Student Directory
    </a>
    <h3 class="fw-bold mt-1" style="color: var(--eis-primary);">Register New Student</h3>
    <p class="text-muted small">Admit a learner into Elmwood International School</p>
</div>

<form action="<?= View::url('/admin/students/store') ?>" method="POST" enctype="multipart/form-data">
    <?= View::csrfField() ?>

    <div class="row g-4">
        <!-- Col 1: Core Profile Info -->
        <div class="col-lg-8">
            <!-- Student Identity & Bio -->
            <div class="card-modern p-4 mb-4">
                <div class="d-flex justify-content-between align-items-center mb-3 border-bottom pb-2">
                    <h5 class="fw-bold mb-0">1. Student Identity &amp; Bio</h5>
                    <div>
                        <span class="badge-brand font-monospace">Auto ID: <?= View::e($nextId) ?></span>
                        <input type="hidden" name="student_id" value="<?= View::e($nextId) ?>">
                    </div>
                </div>

                <div class="row g-3">
                    <div class="col-md-4">
                        <label class="form-label" for="first_name">First Name <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="first_name" name="first_name" placeholder="e.g. Liam" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label" for="middle_name">Middle Name</label>
                        <input type="text" class="form-control" id="middle_name" name="middle_name" placeholder="e.g. Kato">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label" for="last_name">Last Name <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="last_name" name="last_name" placeholder="e.g. Ssemwogerere" required>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label" for="gender">Gender <span class="text-danger">*</span></label>
                        <select class="form-select" id="gender" name="gender" required>
                            <option value="" selected disabled>Select Gender</option>
                            <option value="Male">Male</option>
                            <option value="Female">Female</option>
                            <option value="Other">Other</option>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label" for="date_of_birth">Date of Birth <span class="text-danger">*</span></label>
                        <input type="date" class="form-control" id="date_of_birth" name="date_of_birth" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label" for="nationality">Nationality</label>
                        <input type="text" class="form-control" id="nationality" name="nationality" value="Ugandan" required>
                    </div>
                </div>
            </div>

            <!-- Academic Placement -->
            <div class="card-modern p-4 mb-4">
                <h5 class="fw-bold mb-3 border-bottom pb-2">2. Academic Placement &amp; Enrolment</h5>

                <div class="row g-3">
                    <div class="col-md-4">
                        <label class="form-label" for="academic_year_id">Academic Year <span class="text-danger">*</span></label>
                        <select class="form-select" id="academic_year_id" name="academic_year_id" required>
                            <?php foreach ($academicYears as $yr): ?>
                                <option value="<?= $yr['id'] ?>" <?= $yr['is_current'] ? 'selected' : '' ?>><?= View::e($yr['name']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label" for="department_id">Department <span class="text-danger">*</span></label>
                        <select class="form-select" id="department_id" name="department_id" required>
                            <option value="" selected disabled>Select Department</option>
                            <?php foreach ($departments as $d): ?>
                                <option value="<?= $d['id'] ?>"><?= View::e($d['name']) ?> (<?= View::e($d['code']) ?>)</option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label" for="current_class_id">Class (Nickname) <span class="text-danger">*</span></label>
                        <select class="form-select" id="current_class_id" name="current_class_id" required>
                            <option value="" selected disabled>Select Class</option>
                            <?php foreach ($classes as $c): ?>
                                <option value="<?= $c['id'] ?>" data-dept="<?= $c['department_id'] ?>">
                                    <?= View::e($c['name']) ?> (<?= View::e($c['nickname']) ?>)
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label" for="admission_date">Admission Date <span class="text-danger">*</span></label>
                        <input type="date" class="form-control" id="admission_date" name="admission_date" value="<?= date('Y-m-d') ?>" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label" for="previous_school">Previous School (If any)</label>
                        <input type="text" class="form-control" id="previous_school" name="previous_school" placeholder="e.g. Rainbow International School">
                    </div>
                </div>
            </div>

            <!-- Address & Emergency Contact -->
            <div class="card-modern p-4 mb-4">
                <h5 class="fw-bold mb-3 border-bottom pb-2">3. Residential Address &amp; Emergency Contact</h5>

                <div class="row g-3">
                    <div class="col-12">
                        <label class="form-label" for="residential_address">Residential Address <span class="text-danger">*</span></label>
                        <textarea class="form-control" id="residential_address" name="residential_address" rows="2" placeholder="e.g. Plot 24, Upper Kololo Terrace, Kampala" required></textarea>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label" for="emergency_contact_name">Emergency Contact Person <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="emergency_contact_name" name="emergency_contact_name" placeholder="e.g. Dr. Arthur Ssemwogerere (Father)" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label" for="emergency_contact_phone">Emergency Phone <span class="text-danger">*</span></label>
                        <input type="tel" class="form-control" id="emergency_contact_phone" name="emergency_contact_phone" placeholder="e.g. +256 700 987 654" required>
                    </div>
                </div>
            </div>

            <!-- Medical Information -->
            <div class="card-modern p-4">
                <h5 class="fw-bold mb-3 border-bottom pb-2">4. Essential Medical Information &amp; Allergies</h5>

                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label" for="medical_allergies">Allergies (Food, Meds, Environmental)</label>
                        <textarea class="form-control" id="medical_allergies" name="medical_allergies" rows="3" placeholder="e.g. Peanuts, Penicillin (Leave blank if none)"></textarea>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label" for="medical_notes">Special Educational / Medical Needs</label>
                        <textarea class="form-control" id="medical_notes" name="medical_notes" rows="3" placeholder="e.g. Asthma inhaler kept in office, sensory sensitivity in crowded rooms"></textarea>
                    </div>
                </div>
            </div>
        </div>

        <!-- Col 2: Student Photograph & Action -->
        <div class="col-lg-4">
            <div class="card-modern p-4 mb-4 text-center">
                <h5 class="fw-bold mb-3">Student Photograph</h5>
                <div class="mb-3">
                    <div class="rounded-3 border mx-auto d-flex align-items-center justify-content-center overflow-hidden" style="width:160px; height:180px; background:#f7f9f2;">
                        <img id="photoPreview" src="" alt="Preview" style="display:none; width:100%; height:100%; object-fit:cover;">
                        <i id="photoPlaceholder" class="fa-solid fa-user-circle fa-5x text-muted opacity-50"></i>
                    </div>
                </div>
                <div class="mb-3 text-start">
                    <label class="form-label small" for="photo">Upload Image (JPG, PNG, WebP &bull; Max 2MB)</label>
                    <input type="file" class="form-control" id="photo" name="photo" accept="image/jpeg,image/png,image/webp">
                </div>
                <div class="small text-muted text-start">
                    <i class="fa-solid fa-circle-info text-info me-1"></i> Used for ID badges and QR pickup security verification.
                </div>
            </div>

            <div class="card-modern p-4">
                <div class="d-grid gap-2">
                    <button type="submit" class="btn btn-primary-green btn-lg py-3">
                        <i class="fa-solid fa-check me-2"></i> Register Student
                    </button>
                    <a href="<?= View::url('/admin/students') ?>" class="btn btn-outline-secondary">
                        Cancel
                    </a>
                </div>
            </div>
        </div>
    </div>
</form>

<script>
    // Photo preview
    const photoInput = document.getElementById('photo');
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
                    photoPlaceholder.style.display = 'none';
                };
                reader.readAsDataURL(file);
            }
        });
    }

    // Dynamic class filter by department
    const deptSelect = document.getElementById('department_id');
    const classSelect = document.getElementById('current_class_id');

    if (deptSelect && classSelect) {
        deptSelect.addEventListener('change', function () {
            const selectedDept = this.value;
            const options = classSelect.querySelectorAll('option');

            options.forEach(opt => {
                if (opt.value === '') return;
                if (opt.getAttribute('data-dept') === selectedDept) {
                    opt.style.display = 'block';
                } else {
                    opt.style.display = 'none';
                }
            });

            classSelect.value = '';
        });
    }
</script>
