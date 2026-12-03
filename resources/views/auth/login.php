<?php
use App\Helpers\View;
?>

<div class="text-center mb-4">
    <h4 class="fw-bold mb-1">Sign In to Portal</h4>
    <p class="text-muted small">Enter your Elmwood credentials to continue</p>
</div>

<form action="<?= View::url('/login') ?>" method="POST">
    <?= View::csrfField() ?>

    <!-- Username or Email -->
    <div class="mb-3">
        <label for="identifier" class="form-label">Username or Email Address</label>
        <div class="input-group">
            <span class="input-group-text bg-white border-end-0 text-muted">
                <i class="fa-solid fa-user"></i>
            </span>
            <input type="text" class="form-control border-start-0 ps-0" id="identifier" name="identifier" placeholder="e.g. admin or parent@example.com" required autofocus>
        </div>
    </div>

    <!-- Password -->
    <div class="mb-3">
        <div class="d-flex justify-content-between align-items-center mb-1">
            <label for="password" class="form-label mb-0">Password</label>
            <a href="<?= View::url('/forgot-password') ?>" class="small text-muted text-decoration-none">Forgot password?</a>
        </div>
        <div class="input-group">
            <span class="input-group-text bg-white border-end-0 text-muted">
                <i class="fa-solid fa-lock"></i>
            </span>
            <input type="password" class="form-control border-start-0 border-end-0 px-0" id="password" name="password" placeholder="••••••••" required>
            <button type="button" class="btn btn-outline-secondary border-start-0 btn-toggle-password bg-white text-muted" data-target="password" tabindex="-1">
                <i class="fa-solid fa-eye"></i>
            </button>
        </div>
    </div>

    <!-- Submit Button -->
    <div class="d-grid mt-4">
        <button type="submit" class="btn btn-primary-green btn-lg py-2 fs-6">
            <i class="fa-solid fa-right-to-bracket me-2"></i> Sign In to Account
        </button>
    </div>
</form>

<!-- Security Reminder -->
<div class="mt-4 pt-3 border-top text-center text-muted small">
    <p class="mb-1"><i class="fa-solid fa-shield-halved text-success me-1"></i> Individual Secure Session &bull; Role Protected</p>
    <span style="font-size: 0.78rem;">Parents, Teachers, Staff and Security use their personal assigned login credentials.</span>
</div>

<!-- Initial Admin Credentials Notice (for local development testing) -->
<!-- <div class="mt-3 p-3 rounded-3" style="background: var(--eis-primary-subtle); border: 1px dashed rgba(93,121,54,0.4); font-size: 0.8rem;">
    <div class="fw-bold text-dark mb-1"><i class="fa-solid fa-key me-1 text-primary-green"></i> Initial Administrator Login:</div>
    <div class="text-muted">Username: <strong>adminSchool</strong> | Password: <strong>ElmwoodAdmin@2025</strong></div>
    <div class="text-muted mt-1" style="font-size:0.75rem;">(Run <code>php database/setup.php</code> once if not yet initialized)</div>
</div> -->
