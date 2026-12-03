<?php
use App\Helpers\View;
?>

<div class="container py-5 text-center my-5">
    <div class="empty-state max-w-700 mx-auto shadow-sm">
        <div class="empty-state-icon" style="background:#fee2e2; color:#b91c1c;">
            <i class="fa-solid fa-compass-drafting"></i>
        </div>
        <h1 class="fw-bold display-4 mb-2">404</h1>
        <h3 class="fw-bold mb-3">Page Not Found</h3>
        <p class="empty-state-text">
            The page you requested may have moved, been renamed, or does not exist. Please check the URL or return to the school homepage.
        </p>
        <div class="mt-4">
            <a href="<?= View::url('/') ?>" class="btn btn-primary-green">
                <i class="fa-solid fa-house me-1"></i> Return to Homepage
            </a>
            <a href="<?= View::url('/contact') ?>" class="btn btn-outline-green ms-2">
                <i class="fa-solid fa-headset me-1"></i> Contact Admissions
            </a>
        </div>
    </div>
</div>
