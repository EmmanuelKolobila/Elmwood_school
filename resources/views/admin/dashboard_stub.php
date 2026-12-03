<?php
use App\Helpers\View;
use App\Helpers\Auth;
?>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-10">
            <!-- Welcome Header Card -->
            <div class="card-modern p-4 p-md-5 mb-4 shadow-sm" style="background: linear-gradient(135deg, #ffffff 0%, #f7faf3 100%); border-left: 5px solid var(--eis-primary);">
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
                    <div>
                        <span class="badge-brand mb-2"><i class="fa-solid fa-user-shield me-1"></i> Super Administrator</span>
                        <h2 class="fw-bold mb-1">Welcome, <?= View::e($user['first_name'] . ' ' . $user['last_name']) ?>!</h2>
                        <p class="text-muted small mb-0">System Control Centre &bull; Elmwood International School</p>
                    </div>
                    <div class="d-flex gap-2">
                        <a href="<?= View::url('/logout') ?>" class="btn btn-outline-danger btn-sm">
                            <i class="fa-solid fa-right-from-bracket me-1"></i> Sign Out
                        </a>
                    </div>
                </div>
            </div>

            <!-- Quick Foundation Stats -->
            <div class="row g-3 mb-4">
                <div class="col-md-3 col-6">
                    <div class="card-modern p-3 text-center">
                        <div class="fs-3 fw-bold text-primary-green">3</div>
                        <div class="small text-muted text-uppercase">Departments</div>
                    </div>
                </div>
                <div class="col-md-3 col-6">
                    <div class="card-modern p-3 text-center">
                        <div class="fs-3 fw-bold text-primary-green">12</div>
                        <div class="small text-muted text-uppercase">Classes</div>
                    </div>
                </div>
                <div class="col-md-3 col-6">
                    <div class="card-modern p-3 text-center">
                        <div class="fs-3 fw-bold text-primary-green">11</div>
                        <div class="small text-muted text-uppercase">Subjects</div>
                    </div>
                </div>
                <div class="col-md-3 col-6">
                    <div class="card-modern p-3 text-center">
                        <div class="fs-3 fw-bold text-primary-green">Active</div>
                        <div class="small text-muted text-uppercase">2026/2027 Term 1</div>
                    </div>
                </div>
            </div>

            <!-- Foundation Status Card -->
            <div class="card-modern p-4">
                <h5 class="fw-bold mb-3"><i class="fa-solid fa-circle-check text-success me-2"></i> Phase 1: Foundation Successfully Deployed</h5>
                <p class="text-muted small">
                    The core framework, secure authentication, password hashing, role-based access control, CSRF engine, and responsive public website are live and functioning. Ready to proceed to <strong>Phase 2: School Structure &amp; Student Management</strong> upon your approval.
                </p>
                <div class="d-flex gap-2">
                    <a href="<?= View::url('/') ?>" class="btn btn-outline-green btn-sm">
                        <i class="fa-solid fa-globe me-1"></i> View Public Website
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
