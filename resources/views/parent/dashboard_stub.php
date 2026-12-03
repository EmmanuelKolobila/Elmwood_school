<?php
use App\Helpers\View;
use App\Helpers\Auth;
?>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card-modern p-4 p-md-5 text-center shadow-sm">
                <div class="rounded-circle mx-auto mb-3 d-flex align-items-center justify-content-center" style="width:68px; height:68px; background:var(--eis-accent-subtle); color:#0c4a6e; font-size:1.8rem;">
                    <i class="fa-solid fa-hands-holding-child"></i>
                </div>
                <span class="badge-accent mb-2">Parent Portal Verified</span>
                <h3 class="fw-bold mb-2">Welcome, <?= View::e($user['first_name'] . ' ' . $user['last_name']) ?>!</h3>
                <p class="text-muted small max-w-700 mx-auto mb-4">
                    Your authenticated session is active. The dedicated Parent Portal module (Linked children, real-time attendance, terminal report cards, fee notices, QR-code pickups and GPS location sharing) will be fully configured in Phase 3 &amp; Phase 5.
                </p>
                <div>
                    <a href="<?= View::url('/logout') ?>" class="btn btn-outline-danger btn-sm">
                        <i class="fa-solid fa-right-from-bracket me-1"></i> Sign Out
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
