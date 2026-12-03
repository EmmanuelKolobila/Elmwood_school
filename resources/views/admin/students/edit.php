<?php
use App\Helpers\View;
?>

<div class="mb-4">
    <a href="<?= View::url("/admin/students/view/{$student['id']}") ?>" class="text-decoration-none small text-muted">
        &larr; Back to Student Profile
    </a>
    <h3 class="fw-bold mt-1" style="color: var(--eis-primary);">Edit Student Details: <?= View::e($student['student_id']) ?></h3>
</div>

<form action="<?= View::url("/admin/students/update/{$student['id']}") ?>" method="POST" enctype="multipart/form-data">
    <?= View::csrfField() ?>

    <div class="row g-4">
        <!-- Col 1: Bio & Academic Info -->
        <div class="col-lg-8">
            <div class="card-modern p-4 mb-4">
                <h5 class="fw-bold mb-3 border-bottom pb-2">1. Student Identity</h5>

                <div class="row g-3">
                    <div class="col-md-4">
                        <label class="form-label" for="edit_first_name">First Name <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="edit_first_name" name="first_name" value="<?= View::e($student['first_name']) ?>" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label" for="edit_middle_name">Middle Name</label>
                        <input type="text" class="form-control" id="edit_middle_name" name="middle_name" value="<?= View::e($student['middle_name'] ?? '') ?>">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label" for="edit_last_name">Last Name <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="edit_last_name" name="last_name" value="<?= View::e($student['last_name']) ?>" required>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label" for="edit_gender">Gender <span class="text-danger">*</span></label>
                        <select class="form-select" id="edit_gender" name="gender" required>
                            <option value="Male" <?= ($student['gender'] === 'Male') ? 'selected' : '' ?>>Male</option>
                            <option value="Female" <?= ($student['gender'] === 'Female') ? 'selected' : '' ?>>Female</option>
                            <option value="Other" <?= ($student['gender'] === 'Other') ? 'selected' : '' ?>>Other</option>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label" for="edit_date_of_birth">Date of Birth <span class="text-danger">*</span></label>
                        <input type="date" class="form-control" id="edit_date_of_birth" name="date_of_birth" value="<?= View::e($student['date_of_birth']) ?>" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label" for="edit_nationality">Nationality</label>
                        <input type="text" class="form-control" id="edit_nationality" name="nationality" value="<?= View::e($student['nationality']) ?>" required>
                    </div>
                </div>
            </div>

            <div class="card-modern p-4 mb-4">
                <h5 class="fw-bold mb-3 border-bottom pb-2">2. Department &amp; Class</h5>

                <div class="row g-3">
                    <div class="col-md-4">
                        <label class="form-label" for="edit_academic_year_id">Academic Year</label>
                        <select class="form-select" id="edit_academic_year_id" name="academic_year_id" required>
                            <?php foreach ($academicYears as $yr): ?>
                                <option value="<?= $yr['id'] ?>" <?= ($student['academic_year_id'] == $yr['id']) ? 'selected' : '' ?>><?= View::e($yr['name']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label" for="edit_department_id">Department</label>
                        <select class="form-select" id="edit_department_id" name="department_id" required>
                            <?php foreach ($departments as $d): ?>
                                <option value="<?= $d['id'] ?>" <?= ($student['department_id'] == $d['id']) ? 'selected' : '' ?>><?= View::e($d['name']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label" for="edit_current_class_id">Class (Nickname)</label>
                        <select class="form-select" id="edit_current_class_id" name="current_class_id" required>
                            <?php foreach ($classes as $c): ?>
                                <option value="<?= $c['id'] ?>" <?= ($student['current_class_id'] == $c['id']) ? 'selected' : '' ?>>
                                    <?= View::e($c['name']) ?> (<?= View::e($c['nickname']) ?>)
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label" for="edit_admission_date">Admission Date</label>
                        <input type="date" class="form-control" id="edit_admission_date" name="admission_date" value="<?= View::e($student['admission_date']) ?>" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label" for="edit_status">Enrolment Status</label>
                        <select class="form-select" id="edit_status" name="status">
                            <option value="Active" <?= ($student['status'] === 'Active') ? 'selected' : '' ?>>Active</option>
                            <option value="Promoted" <?= ($student['status'] === 'Promoted') ? 'selected' : '' ?>>Promoted</option>
                            <option value="Transferred" <?= ($student['status'] === 'Transferred') ? 'selected' : '' ?>>Transferred</option>
                            <option value="Graduated" <?= ($student['status'] === 'Graduated') ? 'selected' : '' ?>>Graduated</option>
                            <option value="Withdrawn" <?= ($student['status'] === 'Withdrawn') ? 'selected' : '' ?>>Withdrawn</option>
                        </select>
                    </div>
                </div>
            </div>

            <div class="card-modern p-4 mb-4">
                <h5 class="fw-bold mb-3 border-bottom pb-2">3. Address &amp; Emergency Contact</h5>

                <div class="row g-3">
                    <div class="col-12">
                        <label class="form-label" for="edit_residential_address">Residential Address</label>
                        <textarea class="form-control" id="edit_residential_address" name="residential_address" rows="2" required><?= View::e($student['residential_address']) ?></textarea>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label" for="edit_emergency_contact_name">Emergency Contact Person</label>
                        <input type="text" class="form-control" id="edit_emergency_contact_name" name="emergency_contact_name" value="<?= View::e($student['emergency_contact_name']) ?>" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label" for="edit_emergency_contact_phone">Emergency Phone</label>
                        <input type="tel" class="form-control" id="edit_emergency_contact_phone" name="emergency_contact_phone" value="<?= View::e($student['emergency_contact_phone']) ?>" required>
                    </div>
                </div>
            </div>

            <div class="card-modern p-4">
                <h5 class="fw-bold mb-3 border-bottom pb-2">4. Medical Information &amp; Allergies</h5>

                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label" for="edit_medical_allergies">Allergies</label>
                        <textarea class="form-control" id="edit_medical_allergies" name="medical_allergies" rows="3"><?= View::e($student['medical_allergies'] ?? '') ?></textarea>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label" for="edit_medical_notes">Medical / Care Notes</label>
                        <textarea class="form-control" id="edit_medical_notes" name="medical_notes" rows="3"><?= View::e($student['medical_notes'] ?? '') ?></textarea>
                    </div>
                </div>
            </div>
        </div>

        <!-- Col 2: Photo and Update Action -->
        <div class="col-lg-4">
            <div class="card-modern p-4 mb-4 text-center">
                <h5 class="fw-bold mb-3">Student Photograph</h5>
                <div class="mb-3">
                    <div class="rounded-3 border mx-auto d-flex align-items-center justify-content-center overflow-hidden" style="width:160px; height:180px; background:#f7f9f2;">
                        <?php if (!empty($student['photo'])): ?>
                            <img id="photoPreview" src="<?= View::asset($student['photo']) ?>" alt="Preview" style="width:100%; height:100%; object-fit:cover;" onerror="this.style.display='none'; document.getElementById('photoPlaceholder').style.display='block';">
                            <i id="photoPlaceholder" class="fa-solid fa-user-circle fa-5x text-muted opacity-50" style="display:none;"></i>
                        <?php else: ?>
                            <i id="photoPlaceholder" class="fa-solid fa-user-circle fa-5x text-muted opacity-50"></i>
                            <img id="photoPreview" src="" alt="Preview" style="display:none; width:100%; height:100%; object-fit:cover;">
                        <?php endif; ?>
                    </div>
                </div>
                <div class="mb-3 text-start">
                    <label class="form-label small" for="photo">Change Photo (Optional)</label>
                    <input type="file" class="form-control" id="photo" name="photo" accept="image/jpeg,image/png,image/webp">
                </div>
            </div>

            <div class="card-modern p-4">
                <div class="d-grid gap-2">
                    <button type="submit" class="btn btn-primary-green btn-lg py-2">
                        <i class="fa-solid fa-check me-2"></i> Save Changes
                    </button>
                    <a href="<?= View::url("/admin/students/view/{$student['id']}") ?>" class="btn btn-outline-secondary">
                        Cancel
                    </a>
                </div>
            </div>
        </div>
    </div>
</form>

<script>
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
                    if (photoPlaceholder) photoPlaceholder.style.display = 'none';
                };
                reader.readAsDataURL(file);
            }
        });
    }
</script>
