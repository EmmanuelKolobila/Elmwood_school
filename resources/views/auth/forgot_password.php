<?php
use App\Helpers\View;
?>

<div class="text-center mb-4">
    <h4 class="fw-bold mb-1">Reset Password</h4>
    <p class="text-muted small">Enter your registered email address to receive password reset instructions</p>
</div>

<form action="<?= View::url('/forgot-password') ?>" method="POST">
    <?= View::csrfField() ?>

    <div class="mb-3">
        <label for="email" class="form-label">Registered Email Address</label>
        <div class="input-group">
            <span class="input-group-text bg-white border-end-0 text-muted">
                <i class="fa-solid fa-envelope"></i>
            </span>
            <input type="email" class="form-control border-start-0 ps-0" id="email" name="email" placeholder="e.g. parent@example.com" required autofocus>
        </div>
    </div>

    <div class="d-grid mt-4">
        <button type="submit" class="btn btn-primary-green btn-lg py-2 fs-6">
            <i class="fa-solid fa-paper-plane me-2"></i> Send Reset Link
        </button>
    </div>
</form>

<div class="text-center mt-4 pt-2 border-top">
    <a href="<?= View::url('/login') ?>" class="small text-muted text-decoration-none">
        <i class="fa-solid fa-arrow-left me-1"></i> Back to Sign In
    </a>
</div>
