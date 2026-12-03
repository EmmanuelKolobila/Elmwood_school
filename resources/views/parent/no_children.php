<?php
use App\Helpers\View;
?>
<div class="row justify-content-center py-5">
    <div class="col-md-7 col-lg-6 text-center">
        <div class="card border-0 shadow-sm rounded-4 p-5 bg-white">
            <div style="width: 80px; height: 80px; border-radius: 50%; background: var(--eis-accent); color: var(--eis-primary); display: flex; align-items: center; justify-content: center; margin: 0 auto 20px;">
                <i class="fa-solid fa-child fa-3x"></i>
            </div>
            <h4 class="fw-bold mb-2" style="color: var(--eis-primary);">No Students Linked Yet</h4>
            <p class="text-muted mb-4">
                Your parent account is verified, but currently has no students linked to it.
            </p>
            <div class="alert alert-light border text-start small mb-4">
                <strong><i class="fa-solid fa-circle-info text-primary me-1"></i> Registration Help:</strong><br>
                Please contact Elmwood International School reception or admissions desk with your child's full name and admission details to link your profile.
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
