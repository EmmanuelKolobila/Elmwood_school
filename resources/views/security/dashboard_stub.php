<?php
use App\Helpers\View;
use App\Helpers\Auth;
?>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card-modern p-4 p-md-5 text-center shadow-sm">
                <div class="rounded-circle mx-auto mb-3 d-flex align-items-center justify-content-center" style="width:68px; height:68px; background:var(--eis-primary-subtle); color:var(--eis-primary); font-size:1.8rem;">
                    <i class="fa-solid fa-shield-halved"></i>
                </div>
                <span class="badge-brand mb-2">Campus Security Gate</span>
                <h3 class="fw-bold mb-2">Welcome, <?= View::e($user['first_name'] . ' ' . $user['last_name']) ?>!</h3>
                <p class="text-muted small max-w-700 mx-auto mb-4">
                    Security officer terminal verified. Mobile camera QR scanner, pickup identity verification, and arrival notification monitoring will be loaded in Phase 5 &amp; Phase 6.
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
