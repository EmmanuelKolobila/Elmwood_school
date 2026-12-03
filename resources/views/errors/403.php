<?php
use App\Helpers\View;
?>

<div class="container py-5 text-center my-5">
    <div class="empty-state max-w-700 mx-auto shadow-sm">
        <div class="empty-state-icon" style="background:#fef3c7; color:#b45309;">
            <i class="fa-solid fa-user-lock"></i>
        </div>
        <h1 class="fw-bold display-4 mb-2">403</h1>
        <h3 class="fw-bold mb-3">Access Restricted</h3>
        <p class="empty-state-text">
            You do not have permission to access this module or view this information. If you believe this is an error, please contact the school administrator.
        </p>
        <div class="mt-4">
            <a href="<?= View::url('/') ?>" class="btn btn-primary-green">
                <i class="fa-solid fa-arrow-left me-1"></i> Return to Homepage
            </a>
            <a href="<?= View::url('/login') ?>" class="btn btn-outline-green ms-2">
                <i class="fa-solid fa-user-shield me-1"></i> Switch Account
            </a>
        </div>
    </div>
</div>
