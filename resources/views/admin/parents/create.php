<?php
use App\Helpers\View;
?>

<div class="mb-4">
    <a href="<?= View::url('/admin/parents') ?>" class="text-decoration-none small text-muted">
        &larr; Back to Parents Directory
    </a>
    <h3 class="fw-bold mt-1" style="color: var(--eis-primary);">Create Parent / Guardian Account</h3>
    <p class="text-muted small">Register an individual login account and profile for a parent or guardian</p>
</div>

<form action="<?= View::url('/admin/parents/store') ?>" method="POST" enctype="multipart/form-data">
    <?= View::csrfField() ?>

    <div class="row g-4">
        <!-- Col 1: Credentials & Contact -->
        <div class="col-lg-7">
            <div class="card-modern p-4 mb-4">
                <h5 class="fw-bold mb-3 border-bottom pb-2">1. Personal &amp; Login Information</h5>

                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label" for="p_first_name">First Name <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="p_first_name" name="first_name" placeholder="e.g. Grace" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label" for="p_last_name">Last Name <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="p_last_name" name="last_name" placeholder="e.g. Namubiru" required>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label" for="p_email">Email Address (Login Username) <span class="text-danger">*</span></label>
                        <input type="email" class="form-control" id="p_email" name="email" placeholder="e.g. grace@example.com" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label" for="p_phone">Phone / WhatsApp Number <span class="text-danger">*</span></label>
                        <input type="tel" class="form-control" id="p_phone" name="phone" placeholder="e.g. +256 701 234 567" required>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label" for="p_password">Initial Portal Password <span class="text-danger">*</span></label>
                        <input type="password" class="form-control" id="p_password" name="password" placeholder="Min 6 characters" minlength="6" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label" for="p_relationship">Relationship to Child <span class="text-danger">*</span></label>
                        <select class="form-select" id="p_relationship" name="relationship" required>
                            <option value="Mother" selected>Mother</option>
                            <option value="Father">Father</option>
                            <option value="Guardian">Guardian</option>
                            <option value="Other">Other</option>
                        </select>
                    </div>
                </div>
            </div>

            <div class="card-modern p-4">
                <h5 class="fw-bold mb-3 border-bottom pb-2">2. Employment &amp; Residential Info</h5>

                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label" for="p_occupation">Occupation</label>
                        <input type="text" class="form-control" id="p_occupation" name="occupation" placeholder="e.g. Civil Engineer">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label" for="p_workplace">Workplace / Organization</label>
                        <input type="text" class="form-control" id="p_workplace" name="workplace" placeholder="e.g. Ministry of Works">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label" for="p_alt_phone">Alternative Phone</label>
                        <input type="tel" class="form-control" id="p_alt_phone" name="alt_phone" placeholder="e.g. +256 782 000 000">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label" for="p_status">Account Status</label>
                        <select class="form-select" id="p_status" name="status">
                            <option value="active" selected>Active (Can login)</option>
                            <option value="inactive">Inactive / Pending</option>
                        </select>
                    </div>

                    <div class="col-12">
                        <label class="form-label" for="p_address">Residential Address</label>
                        <textarea class="form-control" id="p_address" name="address" rows="2" placeholder="e.g. Plot 15, Naguru Hill Road, Kampala"></textarea>
                    </div>
                </div>
            </div>
        </div>

        <!-- Col 2: Profile Picture & Link Initial Child -->
        <div class="col-lg-5">
            <div class="card-modern p-4 mb-4 text-center">
                <h5 class="fw-bold mb-3">Parent Profile Picture</h5>
                <div class="mb-3">
                    <div class="rounded-circle border mx-auto d-flex align-items-center justify-content-center overflow-hidden" style="width:140px; height:140px; background:#f7f9f2;">
                        <img id="photoPreview" src="" alt="Preview" style="display:none; width:100%; height:100%; object-fit:cover;">
                        <i id="photoPlaceholder" class="fa-solid fa-user-circle fa-5x text-muted opacity-50"></i>
                    </div>
                </div>
                <div class="mb-2 text-start">
                    <label class="form-label small" for="p_photo">Upload Photo (JPG, PNG, WebP &bull; Max 2MB)</label>
                    <input type="file" class="form-control" id="p_photo" name="photo" accept="image/jpeg,image/png,image/webp">
                </div>
                <div class="small text-muted text-start">
                    <i class="fa-solid fa-circle-info text-info me-1"></i> Displayed in Parent Directory, Parent Portal, and Gate Pickup Verification.
                </div>
            </div>

            <div class="card-modern p-4 mb-4">
                <h5 class="fw-bold mb-2">3. Link Enrolled Child (Optional)</h5>
                <p class="text-muted small mb-3">You can link an enrolled child now, or link multiple children later.</p>

                <div class="mb-3">
                    <label class="form-label" for="link_student_id">Select Student</label>
                    <select class="form-select" id="link_student_id" name="student_id">
                        <option value="">None right now (Link later)</option>
                        <?php foreach ($students as $st): ?>
                            <option value="<?= $st['id'] ?>">
                                <?= View::e($st['student_id']) ?> &bull; <?= View::e($st['first_name'] . ' ' . $st['last_name']) ?> (<?= View::e($st['class_name']) ?> - <?= View::e($st['class_nickname']) ?>)
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label" for="rel_label">Specific Relationship Label</label>
                    <input type="text" class="form-control" id="rel_label" name="relationship_label" placeholder="e.g. Mother, Father, Aunt">
                </div>

                <div class="form-check mb-2">
                    <input class="form-check-input" type="checkbox" id="check_is_primary" name="is_primary" value="1" checked>
                    <label class="form-check-label small" for="check_is_primary">Primary Contact for Reports &amp; Billing</label>
                </div>

                <div class="form-check">
                    <input class="form-check-input" type="checkbox" id="check_can_pickup" name="can_pickup" value="1" checked>
                    <label class="form-check-label small" for="check_can_pickup">Authorized to Pick Up &amp; Generate QR Pass</label>
                </div>
            </div>

            <div class="card-modern p-4">
                <div class="d-grid gap-2">
                    <button type="submit" class="btn btn-primary-green btn-lg py-3">
                        <i class="fa-solid fa-user-plus me-2"></i> Create Parent Account
                    </button>
                    <a href="<?= View::url('/admin/parents') ?>" class="btn btn-outline-secondary">
                        Cancel
                    </a>
                </div>
            </div>
        </div>
    </div>
</form>

<script>
    const photoInput = document.getElementById('p_photo');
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
