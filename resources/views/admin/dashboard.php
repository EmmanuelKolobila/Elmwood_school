<?php
use App\Helpers\View;
?>

<!-- Page Title & Header -->
<div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">
    <div>
        <h3 class="fw-bold mb-1" style="color: var(--eis-primary);">School Overview &amp; Statistics</h3>
        <p class="text-muted small mb-0">Live data insights from Elmwood International School database</p>
    </div>
    <div class="d-flex flex-wrap gap-2">
        <a href="<?= View::url('/admin/students/create') ?>" class="btn btn-primary-green btn-sm">
            <i class="fa-solid fa-user-plus me-1"></i> Register Student
        </a>
        <a href="<?= View::url('/admin/parents/create') ?>" class="btn btn-outline-green btn-sm">
            <i class="fa-solid fa-user-tag me-1"></i> Add Parent
        </a>
        <a href="<?= View::url('/admin/teachers/create') ?>" class="btn btn-accent-blue btn-sm">
            <i class="fa-solid fa-chalkboard-user me-1"></i> Add Teacher
        </a>
    </div>
</div>

<!-- 1. Top Stat Cards -->
<div class="row g-3 mb-4">
    <!-- Total Students -->
    <div class="col-xl-3 col-sm-6">
        <div class="card-modern p-3 card-lift h-100">
            <div class="d-flex justify-content-between align-items-center mb-2">
                <span class="text-muted small fw-semibold text-uppercase" style="letter-spacing:0.5px;">Active Students</span>
                <div class="rounded-circle d-flex align-items-center justify-content-center" style="width:40px; height:40px; background:var(--eis-primary-subtle); color:var(--eis-primary);">
                    <i class="fa-solid fa-user-graduate"></i>
                </div>
            </div>
            <h2 class="fw-bold mb-1" style="color:var(--eis-primary);"><?= $stats['total_students'] ?></h2>
            <div class="small text-muted">
                <a href="<?= View::url('/admin/students') ?>" class="text-decoration-none small text-primary-green">View directory &rarr;</a>
            </div>
        </div>
    </div>

    <!-- Total Teachers -->
    <div class="col-xl-3 col-sm-6">
        <div class="card-modern p-3 card-lift h-100">
            <div class="d-flex justify-content-between align-items-center mb-2">
                <span class="text-muted small fw-semibold text-uppercase" style="letter-spacing:0.5px;">Faculty &amp; Teachers</span>
                <div class="rounded-circle d-flex align-items-center justify-content-center" style="width:40px; height:40px; background:var(--eis-accent-subtle); color:#0c4a6e;">
                    <i class="fa-solid fa-chalkboard-user"></i>
                </div>
            </div>
            <h2 class="fw-bold mb-1" style="color:#0c4a6e;"><?= $stats['total_teachers'] ?></h2>
            <div class="small text-muted">
                <a href="<?= View::url('/admin/teachers') ?>" class="text-decoration-none small text-info">View teachers &rarr;</a>
            </div>
        </div>
    </div>

    <!-- Total Parents -->
    <div class="col-xl-3 col-sm-6">
        <div class="card-modern p-3 card-lift h-100">
            <div class="d-flex justify-content-between align-items-center mb-2">
                <span class="text-muted small fw-semibold text-uppercase" style="letter-spacing:0.5px;">Registered Parents</span>
                <div class="rounded-circle d-flex align-items-center justify-content-center" style="width:40px; height:40px; background:#fef3c7; color:#b45309;">
                    <i class="fa-solid fa-hands-holding-child"></i>
                </div>
            </div>
            <h2 class="fw-bold mb-1" style="color:#b45309;"><?= $stats['total_parents'] ?></h2>
            <div class="small text-muted">
                <a href="<?= View::url('/admin/parents') ?>" class="text-decoration-none small text-warning text-darken">Manage accounts &rarr;</a>
            </div>
        </div>
    </div>

    <!-- Classes & Active Structure -->
    <div class="col-xl-3 col-sm-6">
        <div class="card-modern p-3 card-lift h-100">
            <div class="d-flex justify-content-between align-items-center mb-2">
                <span class="text-muted small fw-semibold text-uppercase" style="letter-spacing:0.5px;">Classes / Depts</span>
                <div class="rounded-circle d-flex align-items-center justify-content-center" style="width:40px; height:40px; background:var(--eis-primary-subtle); color:var(--eis-primary);">
                    <i class="fa-solid fa-sitemap"></i>
                </div>
            </div>
            <h2 class="fw-bold mb-1" style="color:var(--eis-primary);"><?= $stats['total_classes'] ?> <span class="fs-6 fw-normal text-muted">/ <?= $stats['total_departments'] ?></span></h2>
            <div class="small text-muted">
                <a href="<?= View::url('/admin/structure') ?>" class="text-decoration-none small text-primary-green">School structure &rarr;</a>
            </div>
        </div>
    </div>
</div>

<!-- 1b. Live Campus Movement & Gate Operations Status -->
<div class="card-modern p-4 mb-4 border-0 shadow-sm" style="border-left: 5px solid var(--eis-primary) !important;">
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
        <div>
            <div class="d-flex align-items-center gap-2">
                <h5 class="fw-bold mb-0 fs-6 text-dark">
                    <i class="fa-solid fa-arrows-split-up-and-left me-2 text-primary-green"></i>Live Campus Movement &amp; Gate Operations &bull; <?= date('d F Y') ?>
                </h5>
                <span class="badge bg-light text-muted border font-monospace">
                    <i class="fa-regular fa-clock me-1 text-primary-green"></i><?= View::e($currentTime) ?>
                </span>
            </div>
            <span class="text-muted small">Automated transition: Drop-off (6:00 AM – 9:00 AM) &rarr; Pickup (11:00 AM – 5:30 PM) &bull; All movements stored permanently</span>
        </div>
        <div class="d-flex flex-wrap align-items-center gap-2">
            <?php if ($isDropOffWindow): ?>
                <span class="badge bg-success px-3 py-2 fs-6">
                    <i class="fa-solid fa-sun me-1"></i> Morning Drop-off Window (6:00 AM – 9:00 AM) Active
                </span>
            <?php elseif ($isPickupWindow): ?>
                <span class="badge text-white px-3 py-2 fs-6" style="background: var(--eis-primary) !important;">
                    <i class="fa-solid fa-car-side me-1"></i> Afternoon Pickup Window (11:00 AM – 5:30 PM) Active
                </span>
            <?php elseif ($isLearningHours): ?>
                <span class="badge bg-info text-dark px-3 py-2 fs-6">
                    <i class="fa-solid fa-book-open me-1"></i> Classes in Session &bull; Pickup Opens at 11:00 AM
                </span>
            <?php else: ?>
                <span class="badge bg-secondary text-white px-3 py-2 fs-6">
                    <i class="fa-solid fa-moon me-1"></i> Campus Closed &bull; Daily Records Archived
                </span>
            <?php endif; ?>
        </div>
    </div>

    <!-- Movement KPI Counters -->
    <div class="row g-3 text-center mb-3">
        <div class="col-6 col-md-3">
            <div class="p-3 bg-light rounded-3 border h-100">
                <span class="text-muted small fw-semibold text-uppercase d-block mb-1" style="font-size: 0.72rem;">Drop-offs Today</span>
                <h3 class="fw-bold mb-0 text-success"><?= $movementStats['today_dropoffs'] ?></h3>
                <small class="text-muted" style="font-size: 0.75rem;">Marked present on roll</small>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="p-3 bg-light rounded-3 border h-100">
                <span class="text-muted small fw-semibold text-uppercase d-block mb-1" style="font-size: 0.72rem;">Pickup Requests</span>
                <h3 class="fw-bold mb-0" style="color: var(--eis-primary);"><?= $movementStats['today_pickups'] ?></h3>
                <small class="text-muted" style="font-size: 0.75rem;"><?= $movementStats['parent_self_count'] ?> Parent &bull; <?= $movementStats['delegated_count'] ?> Delegated</small>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="p-3 bg-light rounded-3 border h-100">
                <span class="text-muted small fw-semibold text-uppercase d-block mb-1" style="font-size: 0.72rem;">Pending Handover</span>
                <h3 class="fw-bold mb-0 text-warning"><?= $movementStats['pickups_active'] ?></h3>
                <small class="text-muted" style="font-size: 0.75rem;">Awaiting gate release</small>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="p-3 bg-light rounded-3 border h-100">
                <span class="text-muted small fw-semibold text-uppercase d-block mb-1" style="font-size: 0.72rem;">Handovers Done</span>
                <h3 class="fw-bold mb-0 text-primary"><?= $movementStats['pickups_completed'] ?></h3>
                <small class="text-muted" style="font-size: 0.75rem;">Verified &amp; dismissed</small>
            </div>
        </div>
    </div>

    <!-- Quick Operations Navigation -->
    <div class="d-flex flex-wrap gap-2 pt-2 border-top justify-content-between align-items-center">
        <div class="d-flex flex-wrap gap-2">
            <a href="<?= View::url('/security/scanner') ?>" class="btn btn-sm btn-primary-green">
                <i class="fa-solid fa-qrcode me-1"></i> Gate Scanner &amp; Password Verification
            </a>
            <a href="<?= View::url('/admin/pickup') ?>" class="btn btn-sm btn-outline-green">
                <i class="fa-solid fa-tower-broadcast me-1"></i> Live Pickup Feed &amp; Gate Monitor
            </a>
            <a href="<?= View::url('/admin/movement-records') ?>" class="btn btn-sm btn-outline-secondary">
                <i class="fa-solid fa-database me-1"></i> All Stored Movement Records
            </a>
        </div>
        <span class="text-muted small">
            <i class="fa-solid fa-shield-check text-success me-1"></i> Audit-compliant permanent storage active
        </span>
    </div>
</div>

<!-- 2. Breakdown and Class Enrollment -->
<div class="row g-4 mb-4">
    <!-- Department Breakdown -->
    <div class="col-lg-4">
        <div class="card-modern p-4 h-100">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="fw-bold mb-0 fs-6">Enrollment by Department</h5>
                <span class="badge-brand small">Live DB</span>
            </div>
            <div class="d-flex flex-column gap-3">
                <?php if (!empty($deptBreakdown)): ?>
                    <?php foreach ($deptBreakdown as $dept): ?>
                        <div class="p-3 bg-light rounded-3 border">
                            <div class="d-flex justify-content-between align-items-center mb-1">
                                <span class="fw-bold text-dark small"><?= View::e($dept['name']) ?></span>
                                <span class="badge bg-white text-dark border fw-bold"><?= $dept['student_count'] ?> Students</span>
                            </div>
                            <div class="progress" style="height: 6px;">
                                <?php 
                                    $pct = $stats['total_students'] > 0 ? round(($dept['student_count'] / $stats['total_students']) * 100) : 0;
                                ?>
                                <div class="progress-bar" style="width: <?= $pct ?>%; background-color: var(--eis-primary);"></div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <p class="text-muted small">No department data found.</p>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Classes & Nicknames Status -->
    <div class="col-lg-8">
        <div class="card-modern p-4 h-100">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <div>
                    <h5 class="fw-bold mb-0 fs-6">Official Class Structure &amp; Nicknames</h5>
                    <span class="text-muted small">EYFS, Primary KS1 &amp; KS2, and SEND AROA iCan Centre</span>
                </div>
                <a href="<?= View::url('/admin/structure') ?>" class="btn btn-outline-green btn-sm">
                    Manage Classes
                </a>
            </div>

            <div class="table-responsive-wrapper">
                <table class="table table-modern">
                    <thead>
                        <tr>
                            <th>Class</th>
                            <th>Department</th>
                            <th class="text-end">Enrolment</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($classes)): ?>
                            <?php foreach ($classes as $c): ?>
                                <tr>
                                    <td>
                                        <div class="fw-bold"><?= View::e($c['name']) ?></div>
                                        <span class="badge-brand small"><?= View::e($c['nickname']) ?></span>
                                    </td>
                                    <td class="small text-muted"><?= View::e($c['department_name']) ?></td>
                                    <td class="text-end">
                                        <span class="fw-bold text-primary-green"><?= $c['student_count'] ?></span>
                                        <span class="small text-muted">/ <?= $c['capacity'] ?> Max</span>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr><td colspan="3" class="text-center py-3 text-muted">No classes found.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- 3. Recent Student Admissions Table -->
<div class="card-modern p-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <h5 class="fw-bold mb-0 fs-6">Recent Student Admissions</h5>
            <span class="text-muted small">Latest students registered in the system</span>
        </div>
        <a href="<?= View::url('/admin/students') ?>" class="btn btn-sm btn-outline-green">
            View All Students &rarr;
        </a>
    </div>

    <div class="table-responsive-wrapper">
        <table class="table table-modern">
            <thead>
                <tr>
                    <th>Student</th>
                    <th>Class &amp; Department</th>
                    <th>Admitted</th>
                    <th>Status</th>
                    <th class="text-end">Action</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($recentStudents)): ?>
                    <?php foreach ($recentStudents as $s): ?>
                        <tr>
                            <td>
                                <div class="fw-semibold"><?= View::e($s['first_name'] . ' ' . $s['last_name']) ?></div>
                                <small class="text-muted font-monospace"><?= View::e($s['student_id']) ?> &bull; <?= View::e($s['gender']) ?></small>
                            </td>
                            <td>
                                <div><?= View::e($s['class_name']) ?> <span class="badge-brand small"><?= View::e($s['class_nickname']) ?></span></div>
                                <small class="text-muted"><?= View::e($s['department_name']) ?></small>
                            </td>
                            <td class="small"><?= date('M d, Y', strtotime($s['admission_date'])) ?></td>
                            <td>
                                <span class="badge bg-success"><?= View::e($s['status']) ?></span>
                            </td>
                            <td class="text-end">
                                <a href="<?= View::url("/admin/students/view/{$s['id']}") ?>" class="btn btn-sm btn-outline-secondary">
                                    <i class="fa-solid fa-eye"></i> View
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="5" class="text-center py-4">
                            <div class="empty-state py-3 border-0">
                                <p class="text-muted mb-2">No students registered yet.</p>
                                <a href="<?= View::url('/admin/students/create') ?>" class="btn btn-primary-green btn-sm">
                                    <i class="fa-solid fa-user-plus me-1"></i> Register First Student
                                </a>
                            </div>
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
