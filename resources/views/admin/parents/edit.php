<?php
use App\Helpers\View;
?>

<div class="mb-4">
    <a href="<?= View::url("/admin/parents/view/{$parent['id']}") ?>" class="text-decoration-none small text-muted">
        &larr; Back to Parent Profile
    </a>
    <h3 class="fw-bold mt-1" style="color: var(--eis-primary);">Edit Parent: <?= View::e($parent['first_name'] . ' ' . $parent['last_name']) ?></h3>
</div>

<form action="<?= View::url("/admin/parents/update/{$parent['id']}") ?>" method="POST" enctype="multipart/form-data">
    <?= View::csrfField() ?>

    <div class="row g-4">
        <div class="col-lg-8">
            <div class="card-modern p-4 p-md-5">
                <h5 class="fw-bold mb-3 border-bottom pb-2">Account &amp; Profile Details</h5>

                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label" for="edit_p_first_name">First Name <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="edit_p_first_name" name="first_name" value="<?= View::e($parent['first_name']) ?>" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label" for="edit_p_last_name">Last Name <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="edit_p_last_name" name="last_name" value="<?= View::e($parent['last_name']) ?>" required>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label" for="edit_p_email">Email Address <span class="text-danger">*</span></label>
                        <input type="email" class="form-control" id="edit_p_email" name="email" value="<?= View::e($parent['email']) ?>" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label" for="edit_p_phone">Phone / WhatsApp <span class="text-danger">*</span></label>
                        <input type="tel" class="form-control" id="edit_p_phone" name="phone" value="<?= View::e($parent['phone']) ?>" required>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label" for="edit_p_relationship">Relationship</label>
                        <input type="text" class="form-control" id="edit_p_relationship" name="relationship" value="<?= View::e($parent['relationship']) ?>" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label" for="edit_p_status">Account Status</label>
                        <select class="form-select" id="edit_p_status" name="status">
                            <option value="active" <?= ($parent['account_status'] === 'active') ? 'selected' : '' ?>>Active (Can Login)</option>
                            <option value="inactive" <?= ($parent['account_status'] === 'inactive') ? 'selected' : '' ?>>Inactive (Blocked)</option>
                            <option value="suspended" <?= ($parent['account_status'] === 'suspended') ? 'selected' : '' ?>>Suspended</option>
                        </select>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label" for="edit_p_occupation">Occupation</label>
                        <input type="text" class="form-control" id="edit_p_occupation" name="occupation" value="<?= View::e($parent['occupation'] ?? '') ?>">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label" for="edit_p_workplace">Workplace</label>
                        <input type="text" class="form-control" id="edit_p_workplace" name="workplace" value="<?= View::e($parent['workplace'] ?? '') ?>">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label" for="edit_p_alt_phone">Alternative Phone</label>
                        <input type="tel" class="form-control" id="edit_p_alt_phone" name="alt_phone" value="<?= View::e($parent['alt_phone'] ?? '') ?>">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label" for="edit_p_password">Reset Password (Leave blank to keep current)</label>
                        <input type="password" class="form-control" id="edit_p_password" name="password" placeholder="••••••••" minlength="6">
                    </div>

                    <div class="col-12">
                        <label class="form-label" for="edit_p_address">Residential Address</label>
                        <textarea class="form-control" id="edit_p_address" name="address" rows="2"><?= View::e($parent['address'] ?? '') ?></textarea>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card-modern p-4 mb-4 text-center">
                <h5 class="fw-bold mb-3">Profile Picture</h5>
                <div class="mb-3">
                    <div class="rounded-circle border mx-auto d-flex align-items-center justify-content-center overflow-hidden" style="width:140px; height:140px; background:#f7f9f2;">
                        <?php if (!empty($parent['avatar'])): ?>
                            <img id="photoPreview" src="<?= View::asset($parent['avatar']) ?>" alt="Preview" style="width:100%; height:100%; object-fit:cover;" onerror="this.style.display='none'; document.getElementById('photoPlaceholder').style.display='block';">
                            <i id="photoPlaceholder" class="fa-solid fa-user-circle fa-5x text-muted opacity-50" style="display:none;"></i>
                        <?php else: ?>
                            <i id="photoPlaceholder" class="fa-solid fa-user-circle fa-5x text-muted opacity-50"></i>
                            <img id="photoPreview" src="" alt="Preview" style="display:none; width:100%; height:100%; object-fit:cover;">
                        <?php endif; ?>
                    </div>
                </div>
                <div class="mb-2 text-start">
                    <label class="form-label small" for="edit_p_photo">Change Photo (Optional)</label>
                    <input type="file" class="form-control" id="edit_p_photo" name="photo" accept="image/jpeg,image/png,image/webp">
                </div>
            </div>

            <div class="card-modern p-4">
                <div class="d-grid gap-2">
                    <button type="submit" class="btn btn-primary-green btn-lg py-2">
                        <i class="fa-solid fa-check me-2"></i> Save Changes
                    </button>
                    <a href="<?= View::url("/admin/parents/view/{$parent['id']}") ?>" class="btn btn-outline-secondary">
                        Cancel
                    </a>
                </div>
            </div>
        </div>
    </div>
</form>

<script>
    const photoInput = document.getElementById('edit_p_photo');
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
