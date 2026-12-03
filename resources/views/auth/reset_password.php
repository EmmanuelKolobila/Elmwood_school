<?php
use App\Helpers\View;
?>

<div class="text-center mb-4">
    <h4 class="fw-bold mb-1">Set New Password</h4>
    <p class="text-muted small">Create a strong new password for your account</p>
</div>

<form action="<?= View::url('/reset-password') ?>" method="POST">
    <?= View::csrfField() ?>
    <input type="hidden" name="token" value="<?= View::e($token) ?>">
    <input type="hidden" name="email" value="<?= View::e($email) ?>">

    <div class="mb-3">
        <label for="password" class="form-label">New Password</label>
        <div class="input-group">
            <span class="input-group-text bg-white border-end-0 text-muted">
                <i class="fa-solid fa-lock"></i>
            </span>
            <input type="password" class="form-control border-start-0 border-end-0 px-0" id="password" name="password" placeholder="Min 8 characters" minlength="8" required autofocus>
            <button type="button" class="btn btn-outline-secondary border-start-0 btn-toggle-password bg-white text-muted" data-target="password" tabindex="-1">
                <i class="fa-solid fa-eye"></i>
            </button>
        </div>
    </div>

    <div class="mb-3">
        <label for="password_confirmation" class="form-label">Confirm New Password</label>
        <div class="input-group">
            <span class="input-group-text bg-white border-end-0 text-muted">
                <i class="fa-solid fa-shield-check"></i>
            </span>
            <input type="password" class="form-control border-start-0 border-end-0 px-0" id="password_confirmation" name="password_confirmation" placeholder="Repeat new password" minlength="8" required>
            <button type="button" class="btn btn-outline-secondary border-start-0 btn-toggle-password bg-white text-muted" data-target="password_confirmation" tabindex="-1">
                <i class="fa-solid fa-eye"></i>
            </button>
        </div>
    </div>

    <div class="d-grid mt-4">
        <button type="submit" class="btn btn-primary-green btn-lg py-2 fs-6">
            <i class="fa-solid fa-check me-2"></i> Update Password &amp; Sign In
        </button>
    </div>
</form>
