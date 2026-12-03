<?php
use App\Helpers\View;
?>
<div class="row justify-content-center py-5">
    <div class="col-md-7 col-lg-6 text-center">
        <div class="card border-0 shadow-sm rounded-4 p-5 bg-white">
            <div style="width: 80px; height: 80px; border-radius: 50%; background: var(--eis-primary-subtle); color: var(--eis-primary); display: flex; align-items: center; justify-content: center; margin: 0 auto 20px;">
                <i class="fa-solid fa-chalkboard-user fa-3x"></i>
            </div>
            <h4 class="fw-bold mb-2" style="color: var(--eis-primary);">Teacher Profile Setup In Progress</h4>
            <p class="text-muted mb-4">
                Your user login account is active, but your teacher profile and classroom/subject assignments have not been linked yet by the school administration.
            </p>
            <div class="alert alert-light border text-start small mb-4">
                <strong><i class="fa-solid fa-circle-info text-primary me-1"></i> What to do:</strong><br>
                Please contact the School Administrator or Head Teacher to link your staff profile to your assigned classes and subjects.
            </div>
            <div>
                <a href="<?= View::url('/') ?>" class="btn btn-outline-secondary me-2">
                    <i class="fa-solid fa-globe me-1"></i> Public Website
                </a>
                <a href="<?= View::url('/logout') ?>" class="btn btn-danger">
                    <i class="fa-solid fa-arrow-right-from-bracket me-1"></i> Sign Out
                </a>
            </div>
        </div>
    </div>
</div>
