<?php
use App\Helpers\Money;
use App\Helpers\View;

$rate = (float)($attendanceSummary['percentage'] ?? 100);
$feeTotalDue = (float)($feeSummary['total_due'] ?? 0);
$feeTotalPaid = (float)($feeSummary['total_confirmed_paid'] ?? 0);
$feeBalance = (float)($feeSummary['outstanding_balance'] ?? 0);
$feePct = $feeTotalDue > 0 ? min(100, round(($feeTotalPaid / $feeTotalDue) * 100, 1)) : 100;
?>
<style>
/* Responsive Mobile-Friendly Dashboard Styles */
.hero-avatar {
    width: 60px;
    height: 60px;
    border-radius: 50%;
    background: linear-gradient(135deg, var(--eis-primary), #759846);
    color: white;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.55rem;
    font-weight: 700;
    border: 3px solid #ffffff;
    box-shadow: 0 4px 10px rgba(93, 121, 54, 0.2);
    flex-shrink: 0;
}
@media (min-width: 768px) {
    .hero-avatar {
        width: 76px;
        height: 76px;
        font-size: 2rem;
    }
}
.hero-name {
    font-size: 1.2rem;
}
@media (min-width: 768px) {
    .hero-name {
        font-size: 1.45rem;
    }
}
.quick-action-icon {
    width: 36px;
    height: 36px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 0.95rem;
}
@media (min-width: 768px) {
    .quick-action-icon {
        width: 42px;
        height: 42px;
        font-size: 1.05rem;
    }
}
.quick-action-text {
    font-size: 0.72rem;
}
@media (min-width: 768px) {
    .quick-action-text {
        font-size: 0.78rem;
    }
}
#movementPillTabs .nav-link {
    font-size: 0.8rem;
    padding: 0.5rem 0.6rem;
    text-align: center;
    display: flex;
    align-items: center;
    justify-content: center;
}
@media (min-width: 768px) {
    #movementPillTabs .nav-link {
        font-size: 0.88rem;
        padding: 0.55rem 1rem;
    }
}
.fee-stat-box {
    min-width: 0;
    word-break: break-word;
}
.fee-stat-amount {
    font-size: clamp(0.88rem, 3.6vw, 1.15rem);
    line-height: 1.25;
}
.fee-stat-label {
    font-size: clamp(0.62rem, 2.3vw, 0.75rem);
    letter-spacing: 0.03em;
}
</style>

<!-- Active Child Hero Banner -->
<div class="card border-0 shadow-sm rounded-4 bg-white mb-3 mb-md-4 overflow-hidden">
    <div class="card-body p-3 p-md-4">
        <div class="row align-items-center g-3">
            <div class="col-auto">
                <div class="hero-avatar">
                    <?= strtoupper(substr($activeChild['first_name'], 0, 1)) ?>
                </div>
            </div>
            <div class="col">
                <div class="d-flex flex-wrap align-items-center gap-1 gap-md-2 mb-1">
                    <h3 class="fw-bold mb-0 text-dark hero-name">
                        <?= View::e($activeChild['first_name'] . ' ' . $activeChild['last_name']) ?>
                    </h3>
                    <span class="badge rounded-pill text-dark border" style="background: var(--eis-accent); font-size: 0.75rem;">
                        <?= View::e($activeChild['class_nickname'] ?: $activeChild['class_name']) ?>
                    </span>
                    <span class="badge bg-light text-muted border font-monospace" style="font-size: 0.72rem;">
                        ID: <?= View::e($activeChild['student_id'] ?? 'EIS0001') ?>
                    </span>
                </div>
                <p class="text-muted small mb-0 lh-sm">
                    <?= View::e($activeChild['department_name']) ?> &bull; 
                    Class: <strong><?= View::e($activeChild['class_name']) ?></strong>
                    <span class="d-none d-sm-inline"> &bull; Room: <?= View::e($activeChild['room_number'] ?? 'Main Block') ?></span>
                </p>
            </div>
            <div class="col-12 col-md-auto d-flex gap-2">
                <a href="<?= View::url('/parent/academics/report-card?child_id=' . $activeChild['id']) ?>" class="btn btn-outline-primary btn-sm flex-fill">
                    <i class="fa-solid fa-file-invoice me-1"></i> Term Report
                </a>
                <a href="<?= View::url('/parent/academics/attendance?child_id=' . $activeChild['id']) ?>" class="btn btn-primary-eis btn-sm flex-fill">
                    <i class="fa-solid fa-clipboard-user me-1"></i> Attendance
                </a>
            </div>
        </div>
    </div>
</div>

<!-- Mobile Quick Action Shortcuts (Clean 3-col on phones, 6-col on desktop) -->
<div class="row g-2 mb-3 mb-md-4 row-cols-3 row-cols-md-6">
    <div class="col">
        <a href="<?= View::url('/parent/academics/attendance?child_id=' . $activeChild['id']) ?>" class="card border-0 shadow-sm rounded-4 text-center p-2 p-md-3 text-decoration-none bg-white hover-lift h-100">
            <div class="rounded-3 p-2 mx-auto mb-1 mb-md-2 text-white quick-action-icon" style="background: var(--eis-primary);">
                <i class="fa-solid fa-calendar-check"></i>
            </div>
            <span class="text-dark fw-semibold d-block text-truncate quick-action-text">Attendance</span>
        </a>
    </div>
    <div class="col">
        <a href="<?= View::url('/parent/pickup?child_id=' . $activeChild['id']) ?>" class="card border-0 shadow-sm rounded-4 text-center p-2 p-md-3 text-decoration-none bg-white hover-lift h-100">
            <div class="rounded-3 p-2 mx-auto mb-1 mb-md-2 text-white quick-action-icon" style="background: #eab308;">
                <i class="fa-solid fa-qrcode"></i>
            </div>
            <span class="text-dark fw-semibold d-block text-truncate quick-action-text">Pickup QR</span>
        </a>
    </div>
    <div class="col">
        <a href="<?= View::url('/parent/movement-history?child_id=' . $activeChild['id']) ?>" class="card border-0 shadow-sm rounded-4 text-center p-2 p-md-3 text-decoration-none bg-white hover-lift h-100">
            <div class="rounded-3 p-2 mx-auto mb-1 mb-md-2 text-white quick-action-icon" style="background: #0284c7;">
                <i class="fa-solid fa-clock-rotate-left"></i>
            </div>
            <span class="text-dark fw-semibold d-block text-truncate quick-action-text">History</span>
        </a>
    </div>
    <div class="col">
        <a href="<?= View::url('/parent/academics/results?child_id=' . $activeChild['id']) ?>" class="card border-0 shadow-sm rounded-4 text-center p-2 p-md-3 text-decoration-none bg-white hover-lift h-100">
            <div class="rounded-3 p-2 mx-auto mb-1 mb-md-2 text-white quick-action-icon" style="background: #3b82f6;">
                <i class="fa-solid fa-square-poll-vertical"></i>
            </div>
            <span class="text-dark fw-semibold d-block text-truncate quick-action-text">Results</span>
        </a>
    </div>
    <div class="col">
        <a href="<?= View::url('/parent/fees?child_id=' . $activeChild['id']) ?>" class="card border-0 shadow-sm rounded-4 text-center p-2 p-md-3 text-decoration-none bg-white hover-lift h-100">
            <div class="rounded-3 p-2 mx-auto mb-1 mb-md-2 text-white quick-action-icon" style="background: #166534;">
                <i class="fa-solid fa-receipt"></i>
            </div>
            <span class="text-dark fw-semibold d-block text-truncate quick-action-text">Fees</span>
        </a>
    </div>
    <div class="col">
        <a href="<?= View::url('/parent/academics/learning?child_id=' . $activeChild['id']) ?>" class="card border-0 shadow-sm rounded-4 text-center p-2 p-md-3 text-decoration-none bg-white hover-lift h-100">
            <div class="rounded-3 p-2 mx-auto mb-1 mb-md-2 text-white quick-action-icon" style="background: #8b5cf6;">
                <i class="fa-solid fa-book-open"></i>
            </div>
            <span class="text-dark fw-semibold d-block text-truncate quick-action-text">Homework</span>
        </a>
    </div>
</div>

<!-- ======================================================= -->
<!-- CAMPUS MOVEMENT PORTAL: DROP-OFF, PICKUP & STORED RECORDS -->
<!-- ======================================================= -->
<?php
    // Determine default active tab based on server time window or manual ?tab= override
    $defaultTab = 'dropoff';
    if ($isPickupWindow || $activeMode === 'pickup') {
        $defaultTab = 'pickup';
    } elseif ($activeMode === 'records') {
        $defaultTab = 'records';
    } elseif ($isDropOffWindow || $activeMode === 'dropoff') {
        $defaultTab = 'dropoff';
    } elseif ($isLearningHours) {
        // Between 9:00 and 11:00 AM, if child is already signed in, showcase pickup, otherwise drop-off
        $activeChildSigned = !empty($dropOffStatusByChild[(int)$activeChild['id']]);
        $defaultTab = $activeChildSigned ? 'pickup' : 'dropoff';
    }
?>

<div class="card border-0 shadow-sm rounded-4 bg-white mb-3 mb-md-4 overflow-hidden" id="campusMovementContainer">
    <!-- Movement Window Header & Live Clock -->
    <div class="card-header bg-white border-0 py-3 px-3 px-md-4">
        <div class="d-flex flex-column flex-sm-row justify-content-between align-items-start align-items-sm-center gap-2">
            <div>
                <div class="d-flex align-items-center gap-2 mb-1">
                    <h5 class="fw-bold mb-0 text-dark fs-6 fs-md-5">
                        <i class="fa-solid fa-arrows-split-up-and-left me-2 text-primary"></i>Daily Student Movement
                    </h5>
                    <span class="badge bg-light text-muted border font-monospace small" id="liveClockBadge">
                        <i class="fa-regular fa-clock me-1 text-primary"></i><span id="liveClockText"><?= View::e($currentTime) ?></span>
                    </span>
                </div>
                <small class="text-muted d-none d-sm-block">
                    Schedule: <strong>Morning Drop-off (6:00 – 9:00 AM)</strong> &bull; <strong>Afternoon Pickup (11:00 AM – 5:30 PM)</strong>
                </small>
            </div>

            <!-- Current Phase Indicator -->
            <div id="phaseIndicatorBadge" class="w-100 w-sm-auto text-start text-sm-end">
                <?php if ($isDropOffWindow): ?>
                    <span class="badge bg-success-subtle text-success border border-success-subtle px-2 py-1 px-md-3 py-md-2 rounded-pill small fw-semibold">
                        <i class="fa-solid fa-sun me-1"></i> Drop-off Active (6:00 – 9:00 AM)
                    </span>
                <?php elseif ($isPickupWindow): ?>
                    <span class="badge bg-primary-subtle text-primary border border-primary-subtle px-2 py-1 px-md-3 py-md-2 rounded-pill small fw-semibold" style="color: var(--eis-primary) !important; border-color: var(--eis-primary) !important;">
                        <i class="fa-solid fa-car-side me-1"></i> Pickup Active (11:00 AM – 5:30 PM)
                    </span>
                <?php elseif ($isLearningHours): ?>
                    <span class="badge bg-info-subtle text-info-emphasis border border-info-subtle px-2 py-1 px-md-3 py-md-2 rounded-pill small fw-semibold">
                        <i class="fa-solid fa-book-open me-1"></i> Classes in Session &bull; Pickup Opens 11 AM
                    </span>
                <?php else: ?>
                    <span class="badge bg-secondary-subtle text-secondary border border-secondary-subtle px-2 py-1 px-md-3 py-md-2 rounded-pill small fw-semibold">
                        <i class="fa-solid fa-moon me-1"></i> Campus Closed &bull; Archived
                    </span>
                <?php endif; ?>
            </div>
        </div>

        <!-- Mode Navigation Pills (Tab Switchers) - Mobile friendly segmented style -->
        <ul class="nav nav-pills nav-fill mt-2 mt-md-3 gap-1 gap-md-2 border-top pt-2 pt-md-3" id="movementPillTabs" role="tablist">
            <li class="nav-item" role="presentation">
                <button class="nav-link rounded-pill fw-semibold <?= $defaultTab === 'dropoff' ? 'active' : '' ?>" id="tab-dropoff-btn" data-bs-toggle="pill" data-bs-target="#tab-dropoff" type="button" role="tab" aria-selected="<?= $defaultTab === 'dropoff' ? 'true' : 'false' ?>">
                    <i class="fa-solid fa-sun me-1 <?= $isDropOffWindow ? 'text-warning' : '' ?>"></i>
                    <span class="d-none d-sm-inline">Morning </span>Drop-off
                    <?php if ($isDropOffWindow): ?>
                        <span class="badge bg-success text-white ms-1 d-none d-md-inline" style="font-size: 0.65rem;">ACTIVE</span>
                        <span class="d-inline d-md-none text-success" title="Active Now">&bull;</span>
                    <?php else: ?>
                        <span class="badge bg-light text-muted border ms-1 d-none d-md-inline" style="font-size: 0.65rem;">6–9 AM</span>
                    <?php endif; ?>
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link rounded-pill fw-semibold <?= $defaultTab === 'pickup' ? 'active' : '' ?>" id="tab-pickup-btn" data-bs-toggle="pill" data-bs-target="#tab-pickup" type="button" role="tab" aria-selected="<?= $defaultTab === 'pickup' ? 'true' : 'false' ?>">
                    <i class="fa-solid fa-car-side me-1 <?= $isPickupWindow ? 'text-primary' : '' ?>"></i>
                    <span class="d-none d-sm-inline">Afternoon </span>Pickup
                    <?php if ($isPickupWindow): ?>
                        <span class="badge bg-primary text-white ms-1 d-none d-md-inline" style="font-size: 0.65rem; background: var(--eis-primary) !important;">ACTIVE</span>
                        <span class="d-inline d-md-none text-primary" title="Active Now">&bull;</span>
                    <?php elseif ($isLearningHours): ?>
                        <span class="badge bg-warning-subtle text-warning-emphasis border ms-1 d-none d-md-inline" style="font-size: 0.65rem;">11 AM</span>
                    <?php else: ?>
                        <span class="badge bg-light text-muted border ms-1 d-none d-md-inline" style="font-size: 0.65rem;">11–5:30</span>
                    <?php endif; ?>
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link rounded-pill fw-semibold <?= $defaultTab === 'records' ? 'active' : '' ?>" id="tab-records-btn" data-bs-toggle="pill" data-bs-target="#tab-records" type="button" role="tab" aria-selected="<?= $defaultTab === 'records' ? 'true' : 'false' ?>">
                    <i class="fa-solid fa-clock-rotate-left me-1 text-info"></i>
                    <span>Records</span><span class="d-none d-md-inline"> &amp; History</span>
                    <span class="badge bg-light text-dark border ms-1 d-none d-md-inline" style="font-size: 0.65rem;">Archive</span>
                </button>
            </li>
        </ul>
    </div>

    <!-- Tab Contents -->
    <div class="card-body p-3 p-md-4 pt-2">
        <div class="tab-content" id="movementTabContent">

            <!-- ============================================== -->
            <!-- TAB 1: MORNING DROP-OFF (6:00 AM - 9:00 AM)     -->
            <!-- ============================================== -->
            <div class="tab-pane fade <?= $defaultTab === 'dropoff' ? 'show active' : '' ?>" id="tab-dropoff" role="tabpanel">
                <!-- Drop-off Time Window Guidance Banner -->
                <?php if ($isDropOffWindow): ?>
                    <div class="alert alert-success border-0 rounded-4 d-flex flex-column flex-sm-row align-items-start align-items-sm-center justify-content-between gap-2 p-2 p-md-3 mb-3">
                        <div class="d-flex align-items-center gap-2 gap-md-3">
                            <div class="rounded-circle bg-success text-white p-2 d-flex align-items-center justify-content-center flex-shrink-0" style="width: 36px; height: 36px;">
                                <i class="fa-solid fa-sun"></i>
                            </div>
                            <div>
                                <h6 class="fw-bold mb-0 text-success small fs-6-md">Morning Drop-off Window ACTIVE (6:00 – 9:00 AM)</h6>
                                <small class="text-muted d-block" style="font-size: 0.75rem;">Arrival marks your child as <strong>Present</strong> on the class register.</small>
                            </div>
                        </div>
                        <span class="badge bg-white text-success border border-success px-2 py-1 font-monospace small align-self-start align-self-sm-center">Open until 09:00 AM</span>
                    </div>
                <?php elseif ($isPickupWindow): ?>
                    <div class="alert alert-light border rounded-4 d-flex flex-column flex-sm-row align-items-start align-items-sm-center justify-content-between gap-2 p-2 p-md-3 mb-3">
                        <div class="d-flex align-items-center gap-2 gap-md-3">
                            <div class="rounded-circle bg-light text-muted p-2 d-flex align-items-center justify-content-center flex-shrink-0" style="width: 36px; height: 36px;">
                                <i class="fa-solid fa-circle-check text-success"></i>
                            </div>
                            <div>
                                <h6 class="fw-bold mb-0 text-dark small fs-6-md">Morning Drop-off Completed &bull; <?= date('d M Y') ?></h6>
                                <small class="text-muted d-block" style="font-size: 0.75rem;">The system is currently in <strong>Afternoon Pickup Mode</strong>.</small>
                            </div>
                        </div>
                        <button type="button" class="btn btn-sm btn-primary-eis align-self-stretch align-self-sm-center" onclick="document.getElementById('tab-pickup-btn').click();">
                            <i class="fa-solid fa-car-side me-1"></i> Go to Pickup Tab &rarr;
                        </button>
                    </div>
                <?php else: ?>
                    <div class="alert alert-warning-subtle border border-warning-subtle rounded-4 p-2 p-md-3 mb-3 d-flex flex-column flex-sm-row align-items-start align-items-sm-center justify-content-between gap-2">
                        <div class="d-flex align-items-center gap-2 gap-md-3">
                            <div class="rounded-circle bg-warning text-dark p-2 d-flex align-items-center justify-content-center flex-shrink-0" style="width: 36px; height: 36px;">
                                <i class="fa-solid fa-clock"></i>
                            </div>
                            <div>
                                <h6 class="fw-bold mb-0 text-dark small fs-6-md">Outside Regular Drop-off Hours (6:00 – 9:00 AM)</h6>
                                <small class="text-muted d-block" style="font-size: 0.75rem;">Standard drop-off is 6:00 to 9:00 AM. Any sign-in submitted now is audited as late arrival.</small>
                            </div>
                        </div>
                        <span class="badge bg-warning text-dark px-2 py-1 font-monospace small align-self-start align-self-sm-center"><?= View::e($currentTime) ?></span>
                    </div>
                <?php endif; ?>

                <!-- Children Drop-off Status Cards -->
                <div class="row g-3">
                    <?php foreach ($children as $ch): ?>
                        <?php 
                            $cId = (int)$ch['id'];
                            $dropRecord = $dropOffStatusByChild[$cId] ?? null;
                            $isSigned = !empty($dropRecord);
                        ?>
                        <div class="col-md-6">
                            <div class="p-3 rounded-4 border h-100 <?= $isSigned ? 'bg-light' : 'bg-white' ?>" style="<?= (int)$ch['id'] === (int)$activeChild['id'] ? 'border-color: #10b981 !important; box-shadow: 0 4px 12px rgba(16, 185, 129, 0.1);' : '' ?>">
                                <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-2">
                                    <div class="d-flex align-items-center gap-2">
                                        <div class="rounded-circle d-flex align-items-center justify-content-center text-white fw-bold flex-shrink-0" style="width: 36px; height: 36px; background: var(--eis-primary); font-size: 0.9rem;">
                                            <?= strtoupper(substr($ch['first_name'], 0, 1)) ?>
                                        </div>
                                        <div>
                                            <h6 class="fw-bold mb-0 text-dark" style="font-size: 0.95rem;"><?= View::e($ch['first_name'] . ' ' . $ch['last_name']) ?></h6>
                                            <small class="text-muted" style="font-size: 0.75rem;"><?= View::e($ch['class_nickname'] ?: $ch['class_name']) ?> &bull; <?= View::e($ch['student_id']) ?></small>
                                        </div>
                                    </div>
                                    <?php if ($isSigned): ?>
                                        <span class="badge bg-success-subtle text-success border border-success-subtle px-2 py-1" style="font-size: 0.72rem;">
                                            <i class="fa-solid fa-circle-check me-1"></i>Present &bull; Signed In
                                        </span>
                                    <?php else: ?>
                                        <span class="badge bg-warning-subtle text-warning-emphasis border border-warning-subtle px-2 py-1" style="font-size: 0.72rem;">
                                            <i class="fa-solid fa-clock me-1"></i>Not Marked
                                        </span>
                                    <?php endif; ?>
                                </div>

                                <?php if ($isSigned): ?>
                                    <div class="alert alert-success border-0 py-2 px-3 small mb-0 rounded-3">
                                        <div class="fw-semibold">
                                            <i class="fa-solid fa-circle-check me-1"></i>Marked <strong>Present</strong> at <?= View::formatTime($dropRecord['sign_in_time']) ?>
                                        </div>
                                        <div class="text-muted mt-1" style="font-size: 0.75rem;">
                                            <span class="badge bg-success-subtle text-success border border-success-subtle me-1"><i class="fa-solid fa-check me-1"></i>Class Register</span>
                                            Signed by: <strong><?= View::e($dropRecord['signed_in_by_name']) ?></strong> &bull; Ref: <code class="text-dark"><?= View::e($dropRecord['drop_off_code']) ?></code>
                                        </div>
                                    </div>
                                <?php else: ?>
                                    <div class="d-flex flex-column flex-sm-row align-items-stretch align-items-sm-center justify-content-between gap-2 pt-2 border-top mt-2">
                                        <small class="text-muted text-center text-sm-start" style="font-size: 0.78rem;">Dropping off <?= View::e($ch['first_name']) ?>?</small>
                                        <button type="button" class="btn btn-sm btn-success px-3 py-2 shadow-sm fw-bold w-100 w-sm-auto" data-bs-toggle="modal" data-bs-target="#dropOffModal-<?= $cId ?>">
                                            <i class="fa-solid fa-clipboard-check me-1"></i> MARK ATTENDANCE &amp; CHECK IN 
                                        </button>
                                    </div>

                                    <!-- ElmwoodAdmin@2026 -->

                                    <!-- Modal: Confirm Drop-off & Attendance -->
                                    <div class="modal fade" id="dropOffModal-<?= $cId ?>" tabindex="-1" aria-hidden="true">
                                        <div class="modal-dialog modal-dialog-centered">
                                            <div class="modal-content border-0 shadow-lg rounded-4">
                                                <form action="<?= View::url('/parent/drop-off/sign-in') ?>" method="POST">
                                                    <?= View::csrfField() ?>
                                                    <input type="hidden" name="child_id" value="<?= $cId ?>">

                                                    <div class="modal-header border-0 pb-0 pt-4 px-4">
                                                        <h5 class="fw-bold mb-0 text-dark">
                                                            <i class="fa-solid fa-clipboard-check me-2 text-success"></i>Mark Daily Attendance &amp; Sign In
                                                        </h5>
                                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                    </div>
                                                    <div class="modal-body p-4">
                                                        <p class="text-muted mb-3 small">
                                                            Are you dropping off <strong><?= View::e($ch['first_name'] . ' ' . $ch['last_name']) ?></strong> at Elmwood International School? Marking attendance here records morning drop-off and immediately updates the teacher's daily class register as <strong>Present</strong>.
                                                        </p>
                                                        <div class="p-3 rounded-3 bg-light border mb-3 small">
                                                            <div class="mb-1"><strong>Student:</strong> <?= View::e($ch['first_name'] . ' ' . $ch['last_name']) ?> (<?= View::e($ch['student_id']) ?>)</div>
                                                            <div class="mb-1"><strong>Class:</strong> <?= View::e($ch['class_name']) ?> (<?= View::e($ch['class_nickname'] ?: 'Class') ?>)</div>
                                                            <div class="mb-1"><strong>Status:</strong> <span class="badge bg-success"><i class="fa-solid fa-check me-1"></i>Present</span></div>
                                                            <div class="mb-1"><strong>Marked By:</strong> <?= View::e($user['first_name'] . ' ' . $user['last_name']) ?> (Parent)</div>
                                                            <div><strong>Time:</strong> <?= View::e($currentTime) ?> (Africa/Accra)</div>
                                                        </div>
                                                        <div class="mb-3">
                                                            <label class="form-label small fw-bold">Remarks / Notes (Optional)</label>
                                                            <input type="text" name="remarks" class="form-control form-control-sm" placeholder="e.g. Dropped off by car, medicine in backpack...">
                                                        </div>
                                                    </div>
                                                    <div class="modal-footer border-0 pt-0 px-4 pb-4">
                                                        <button type="button" class="btn btn-light border" data-bs-dismiss="modal">Cancel</button>
                                                        <button type="submit" class="btn btn-success px-4 fw-bold">
                                                            <i class="fa-solid fa-check me-1"></i> Confirm &amp; Mark Present
                                                        </button>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>

            <!-- ============================================== -->
            <!-- TAB 2: AFTERNOON PICKUP (11:00 AM - 5:30 PM)    -->
            <!-- ============================================== -->
            <div class="tab-pane fade <?= $defaultTab === 'pickup' ? 'show active' : '' ?>" id="tab-pickup" role="tabpanel">
                <!-- Pickup Guidance Banner -->
                <?php if ($isPickupWindow): ?>
                    <div class="alert alert-primary border-0 rounded-4 d-flex flex-column flex-sm-row align-items-start align-items-sm-center justify-content-between gap-2 p-2 p-md-3 mb-3" style="background: var(--eis-primary-subtle); color: #1c3d10;">
                        <div class="d-flex align-items-center gap-2 gap-md-3">
                            <div class="rounded-circle text-white p-2 d-flex align-items-center justify-content-center flex-shrink-0" style="width: 36px; height: 36px; background: var(--eis-primary);">
                                <i class="fa-solid fa-car-side"></i>
                            </div>
                            <div>
                                <h6 class="fw-bold mb-0 small fs-6-md">Student Pickup Window is ACTIVE (11:00 AM – 5:30 PM)</h6>
                                <small class="d-block" style="font-size: 0.75rem;">Confirm arrival or generate a collector pass. Classroom teachers and gate security are monitoring.</small>
                            </div>
                        </div>
                        <span class="badge bg-white text-dark border px-2 py-1 font-monospace small align-self-start align-self-sm-center">Until 5:30 PM</span>
                    </div>
                <?php elseif ($isLearningHours): ?>
                    <div class="alert alert-info border-0 rounded-4 d-flex flex-column flex-sm-row align-items-start align-items-sm-center justify-content-between gap-2 p-2 p-md-3 mb-3">
                        <div class="d-flex align-items-center gap-2 gap-md-3">
                            <div class="rounded-circle bg-info text-white p-2 d-flex align-items-center justify-content-center flex-shrink-0" style="width: 36px; height: 36px;">
                                <i class="fa-solid fa-book-open"></i>
                            </div>
                            <div>
                                <h6 class="fw-bold mb-0 text-dark small fs-6-md">Classes in Session &bull; Pickup Begins at 11:00 AM</h6>
                                <small class="text-muted d-block" style="font-size: 0.75rem;">You may pre-confirm pickup below so teachers prepare your child in advance.</small>
                            </div>
                        </div>
                        <span class="badge bg-white text-dark border px-2 py-1 font-monospace small align-self-start align-self-sm-center">Opens at 11:00 AM</span>
                    </div>
                <?php elseif ($isDropOffWindow): ?>
                    <div class="alert alert-light border rounded-4 d-flex flex-column flex-sm-row align-items-start align-items-sm-center justify-content-between gap-2 p-2 p-md-3 mb-3">
                        <div class="d-flex align-items-center gap-2 gap-md-3">
                            <div class="rounded-circle bg-light text-muted p-2 d-flex align-items-center justify-content-center flex-shrink-0" style="width: 36px; height: 36px;">
                                <i class="fa-solid fa-clock text-primary"></i>
                            </div>
                            <div>
                                <h6 class="fw-bold mb-0 text-dark small fs-6-md">Morning Hours &bull; Pickup Portal Preview</h6>
                                <small class="text-muted d-block" style="font-size: 0.75rem;">Student pickup opens at 11:00 AM. Pre-authorize delegates or review authorized guardians.</small>
                            </div>
                        </div>
                        <a href="<?= View::url('/parent/pickup/persons?child_id=' . $activeChild['id']) ?>" class="btn btn-sm btn-outline-secondary align-self-stretch align-self-sm-center">
                            <i class="fa-solid fa-user-shield me-1"></i> Guardians List
                        </a>
                    </div>
                <?php else: ?>
                    <div class="alert alert-secondary border-0 rounded-4 d-flex flex-column flex-sm-row align-items-start align-items-sm-center justify-content-between gap-2 p-2 p-md-3 mb-3">
                        <div class="d-flex align-items-center gap-2 gap-md-3">
                            <div class="rounded-circle bg-secondary text-white p-2 d-flex align-items-center justify-content-center flex-shrink-0" style="width: 36px; height: 36px;">
                                <i class="fa-solid fa-moon"></i>
                            </div>
                            <div>
                                <h6 class="fw-bold mb-0 small fs-6-md">Campus Gate Closed for Today (After 5:30 PM)</h6>
                                <small class="d-block" style="font-size: 0.75rem;">Pickup operations concluded. All handover records are safely archived in permanent logs.</small>
                            </div>
                        </div>
                        <button type="button" class="btn btn-sm btn-light border align-self-stretch align-self-sm-center" onclick="document.getElementById('tab-records-btn').click();">
                            <i class="fa-solid fa-clock-rotate-left me-1"></i> Stored Records
                        </button>
                    </div>
                <?php endif; ?>

                <!-- Active Pickup Status or Action Cards -->
                <?php 
                    $hasActivePickup = (!empty($activePickup) && $activePickup['status'] !== 'Pickup Cancelled');
                    $activeReqId = $hasActivePickup ? (int)$activePickup['id'] : 0;
                    $isCompleted = $hasActivePickup && ($activePickup['status'] === 'Student Handover Completed');
                    $isParentSelf = $hasActivePickup && empty($activePickup['pickup_person_id']);
                    $passCode = $hasActivePickup ? (($activePickup['pickup_password'] ?? '') ?: ($activePickup['original_token_hint'] ?? '------')) : '';
                ?>

                <?php if ($hasActivePickup): ?>
                    <!-- Collapsed Dismissed Summary Bar (Shown when parent closes the pass) -->
                    <div id="pickupDismissedBar-<?= $activeReqId ?>" class="alert alert-success border-0 rounded-4 d-flex flex-column flex-sm-row align-items-start align-items-sm-center justify-content-between gap-2 p-3 mb-3 d-none shadow-sm">
                        <div class="d-flex align-items-center gap-2 gap-md-3">
                            <div class="rounded-circle bg-success text-white p-2 d-flex align-items-center justify-content-center flex-shrink-0" style="width: 38px; height: 38px;">
                                <i class="fa-solid fa-circle-check fs-6"></i>
                            </div>
                            <div>
                                <div class="d-flex align-items-center gap-2 flex-wrap">
                                    <span class="badge bg-success text-white" style="font-size: 0.7rem;">
                                        <?= $isCompleted ? "TODAY'S PICKUP COMPLETED" : ($isParentSelf ? "PARENT SELF-PICKUP" : "AUTHORIZED COLLECTOR PASS") ?>
                                    </span>
                                    <span class="text-muted small" style="font-size: 0.75rem;">
                                        <i class="fa-regular fa-clock me-1"></i><?= View::formatTime($isCompleted ? ($activePickup['handover_at'] ?? $activePickup['updated_at']) : ($activePickup['requested_at'] ?? $activePickup['created_at'])) ?>
                                    </span>
                                </div>
                                <h6 class="fw-bold mb-0 text-dark small fs-6-md mt-1">
                                    <?= View::e($activeChild['first_name']) ?> &bull; <?= $isCompleted ? ('Handed over to ' . View::e($isParentSelf ? 'Parent' : $activePickup['person_name'])) : ($isParentSelf ? 'Parent Self-Pickup Confirmed' : 'Collector: ' . View::e($activePickup['person_name'])) ?>
                                </h6>
                                <small class="text-muted d-block" style="font-size: 0.72rem;">Gate handover verified and permanently archived in stored records.</small>
                            </div>
                        </div>
                        <div class="d-flex align-items-center gap-2 align-self-stretch align-self-sm-center flex-wrap flex-sm-nowrap">
                            <button type="button" class="btn btn-sm btn-outline-success fw-bold px-3 py-1 flex-grow-1 flex-sm-grow-0" onclick="restorePickupCard(<?= $activeReqId ?>)">
                                <i class="fa-solid fa-eye me-1"></i> View Pass Details
                            </button>
                            <button type="button" class="btn btn-sm btn-light border text-muted px-2 py-1 flex-grow-1 flex-sm-grow-0" onclick="document.getElementById('tab-records-btn').click();" title="View in Stored Records">
                                <i class="fa-solid fa-clock-rotate-left me-1"></i> Stored Records
                            </button>
                        </div>
                    </div>

                    <!-- Active Pickup Card with Close Button -->
                    <div id="pickupPassCard-<?= $activeReqId ?>" class="p-3 p-md-4 rounded-4 position-relative <?= $isCompleted ? 'bg-success-subtle border border-success-subtle' : ($isParentSelf ? 'bg-light border' : 'border') ?>" style="<?= !$isCompleted && !$isParentSelf ? 'background: #fffdf5; border-color: #f59e0b !important;' : '' ?>">
                        <!-- Top-Right Close Button -->
                        <div class="position-absolute top-0 end-0 p-2 p-md-3" style="z-index: 5;">
                            <button type="button" class="btn btn-sm btn-white bg-white border shadow-sm rounded-pill px-2 py-1 text-secondary hover-lift" onclick="dismissPickupCard(<?= $activeReqId ?>)" title="Close and minimize this pass" style="font-size: 0.75rem;">
                                <i class="fa-solid fa-xmark text-danger me-1"></i> Close
                            </button>
                        </div>

                        <div class="row align-items-center g-3">
                            <div class="col-md-7">
                                <div class="d-flex align-items-start gap-2 gap-md-3 pe-4 pe-md-0">
                                    <div class="rounded-3 p-2 p-md-3 text-white flex-shrink-0" style="background: <?= $isCompleted ? '#10b981' : ($isParentSelf ? 'var(--eis-primary)' : '#f59e0b') ?>; width: 44px; height: 44px; display: flex; align-items: center; justify-content: center;">
                                        <i class="fa-solid <?= $isCompleted ? 'fa-circle-check' : ($isParentSelf ? 'fa-user-check' : 'fa-id-badge') ?> fa-xl"></i>
                                    </div>
                                    <div class="w-100">
                                        <span class="badge <?= $isParentSelf ? 'bg-success text-white' : 'bg-warning text-dark' ?> text-uppercase mb-1" style="font-size: 0.7rem; letter-spacing: 0.05em;">
                                            <?= $isParentSelf ? '<i class="fa-solid fa-user-check me-1"></i> Parent Self-Pickup' : '<i class="fa-solid fa-shield-halved me-1"></i> Authorized Collector Pass' ?>
                                        </span>
                                        <h5 class="fw-bold mb-1 text-dark fs-6 fs-md-5">
                                            <?php if ($isParentSelf): ?>
                                                You (Parent) are coming to pick up <?= View::e($activeChild['first_name']) ?>
                                            <?php else: ?>
                                                Collector: <?= View::e($activePickup['person_name']) ?> <small class="text-muted fw-normal">(<?= View::e($activePickup['person_relation'] ?: 'Collector') ?>)</small>
                                            <?php endif; ?>
                                        </h5>

                                        <div class="d-flex flex-wrap gap-2 align-items-center mb-2">
                                            <?= View::pickupStatusBadge($activePickup['status']) ?>
                                            <span class="badge bg-white text-muted border font-monospace small">
                                                <i class="fa-regular fa-clock me-1"></i><?= View::formatTime($activePickup['requested_at'] ?? $activePickup['created_at']) ?>
                                            </span>
                                        </div>

                                        <?php if ($isParentSelf && !$isCompleted): ?>
                                            <div class="alert alert-success border-0 py-2 px-3 small mb-2 rounded-3">
                                                <div class="d-flex align-items-center justify-content-between flex-wrap gap-1">
                                                    <span>
                                                        <i class="fa-solid fa-bell me-1 text-success"></i> 
                                                        <strong>Admin &amp; Teachers notified:</strong> <?= View::e($activeChild['first_name']) ?> is being prepared for dismissal.
                                                    </span>
                                                    <span class="badge bg-success-subtle text-success border border-success-subtle" style="font-size: 0.7rem;">
                                                        <i class="fa-solid fa-shield me-1"></i> Photo ID at Gate
                                                    </span>
                                                </div>
                                            </div>

                                            <!-- Live GPS Approaching Radar Card -->
                                            <div class="p-3 rounded-3 border bg-white shadow-sm mb-2" id="gpsRadarCard">
                                                <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-2">
                                                    <div class="d-flex align-items-center gap-2">
                                                        <span class="spinner-grow spinner-grow-sm text-success" role="status" style="width: 10px; height: 10px;"></span>
                                                        <span class="badge bg-success text-white fw-bold px-2 py-1" style="font-size: 0.72rem; letter-spacing: 0.04em;">
                                                            <i class="fa-solid fa-satellite-dish me-1"></i> LIVE GPS RADAR ACTIVE
                                                        </span>
                                                    </div>
                                                    <span id="gpsLiveStatusPill" class="badge bg-light text-muted border font-monospace" style="font-size: 0.72rem;">
                                                        <i class="fa-solid fa-circle-dot text-success me-1"></i> Tracking Phone GPS
                                                    </span>
                                                </div>

                                                <div class="row g-2 align-items-center mb-2">
                                                    <div class="col-7 col-sm-8">
                                                        <small class="text-muted text-uppercase fw-bold d-block" style="font-size: 0.68rem; letter-spacing: 0.05em;">
                                                            Distance to Elmwood Campus
                                                        </small>
                                                        <div class="d-flex align-items-baseline gap-2">
                                                            <span id="gpsDistanceVal" class="fs-4 fw-bold text-dark font-monospace">Locating...</span>
                                                            <span id="gpsEtaVal" class="badge bg-info-subtle text-info border border-info-subtle small">ETA: Calculating...</span>
                                                        </div>
                                                    </div>
                                                    <div class="col-5 col-sm-4 text-end">
                                                        <div id="gpsZoneBadge" class="badge bg-secondary-subtle text-secondary border px-2 py-1 text-wrap" style="font-size: 0.72rem;">
                                                            Acquiring Signal...
                                                        </div>
                                                    </div>
                                                </div>

                                                <!-- 3-Stage Approaching Radius Progress Bar -->
                                                <div class="progress mb-2" style="height: 6px;">
                                                    <div id="gpsProgressBar" class="progress-bar bg-success progress-bar-striped progress-bar-animated" role="progressbar" style="width: 15%;"></div>
                                                </div>

                                                <div class="d-flex justify-content-between text-muted" style="font-size: 0.68rem;">
                                                    <span><i class="fa-solid fa-car me-1"></i> En Route</span>
                                                    <span class="fw-semibold text-primary"><i class="fa-solid fa-radar me-1"></i> Approaching (&le;1 km)</span>
                                                    <span class="fw-bold text-success"><i class="fa-solid fa-school-flag me-1"></i> Gate (&le;120m)</span>
                                                </div>

                                                <div id="gpsArrivalAlertMsg" class="alert alert-warning border-0 py-1 px-2 mt-2 mb-0 d-none" style="font-size: 0.75rem;">
                                                    <i class="fa-solid fa-circle-exclamation me-1"></i> <strong>Approaching Zone:</strong> Classroom teachers and gate officers are alerted!
                                                </div>
                                            </div>
                                        <?php elseif (!$isParentSelf && !$isCompleted): ?>
                                            <!-- Highlighted Verification Password for Third-Party / Delegate -->
                                            <div class="p-2 px-3 rounded-3 border bg-white small mb-0">
                                                <div class="d-flex align-items-center justify-content-between flex-wrap gap-2">
                                                    <div>
                                                        <small class="text-muted fw-bold text-uppercase d-block" style="font-size: 0.68rem;">
                                                            <i class="fa-solid fa-key text-warning me-1"></i> VERIFICATION PASSWORD FOR COLLECTOR
                                                        </small>
                                                        <span class="fs-4 fw-bold font-monospace text-dark" id="disp-passcode"><?= View::e($passCode) ?></span>
                                                    </div>
                                                    <button type="button" class="btn btn-sm btn-outline-secondary" onclick="navigator.clipboard.writeText('<?= View::e($passCode) ?>'); alert('Password copied: <?= View::e($passCode) ?>');">
                                                        <i class="fa-solid fa-copy me-1"></i> Copy
                                                    </button>
                                                </div>
                                                <small class="text-muted d-block mt-1" style="font-size: 0.75rem;">
                                                    Give this verification password and the QR code to <strong><?= View::e($activePickup['person_name']) ?></strong> to present at the gate.
                                                </small>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-5 mt-2 mt-md-0">
                                <?php if (!$isCompleted): ?>
                                    <div class="d-flex flex-column gap-2 align-items-stretch align-items-md-end">
                                        <?php if ($isParentSelf): ?>
                                            <!-- Parent Self-Pickup Actions -->
                                            <div id="parentGateArrivalSection" class="w-100">
                                                <?php if ($activePickup['status'] !== 'Parent on Campus'): ?>
                                                    <form action="<?= View::url('/parent/pickup/parent-arrived') ?>" method="POST" class="w-100" id="formParentArrived">
                                                        <?= View::csrfField() ?>
                                                        <input type="hidden" name="child_id" value="<?= $activeChild['id'] ?>">
                                                        <button type="submit" class="btn btn-warning btn-lg py-2 py-md-3 px-4 shadow-sm fw-bold w-100" id="btnArrivedAtGate">
                                                            <i class="fa-solid fa-door-open me-2"></i> I Have Arrived at Gate
                                                        </button>
                                                    </form>
                                                    <small class="text-muted d-block text-center mt-1" style="font-size: 0.72rem;">
                                                        <i class="fa-solid fa-location-arrow text-success me-1"></i> Auto-detects via GPS or click when at gate
                                                    </small>
                                                <?php else: ?>
                                                    <div class="badge bg-success text-white py-2 px-3 fs-6 w-100 text-center shadow-sm">
                                                        <i class="fa-solid fa-circle-check me-1"></i> Arrived at Gate &bull; Security &amp; Teachers Alerted
                                                    </div>
                                                    <small class="text-muted d-block text-center mt-1" style="font-size: 0.72rem;">
                                                        Gate security officer is verifying student for handover.
                                                    </small>
                                                <?php endif; ?>
                                            </div>

                                            <a href="<?= View::url('/parent/pickup/cancel/' . $activePickup['id']) ?>" class="btn btn-sm btn-link text-danger text-decoration-none text-center" onclick="return confirm('Cancel this pickup confirmation?');">
                                                <i class="fa-solid fa-ban me-1"></i> Cancel Confirmation
                                            </a>
                                        <?php else: ?>
                                            <!-- Authorized Third-Party Pass Actions -->
                                            <a href="<?= View::url('/parent/pickup/pass/' . $activePickup['id']) ?>" class="btn btn-primary-eis btn-lg py-2 py-md-3 px-4 shadow-sm w-100">
                                                <i class="fa-solid fa-qrcode me-2"></i> View QR Code Pass
                                            </a>
                                            <?php 
                                                $shareText = rawurlencode("Elmwood International School - Pickup Pass for {$activeChild['first_name']} {$activeChild['last_name']} ({$activeChild['class_name']})\nCollector: {$activePickup['person_name']}\nDate: " . date('d M Y') . "\nVerification Password: {$passCode}\nPlease present the QR code or quote the Verification Password at the security gate.");
                                            ?>
                                            <a href="https://api.whatsapp.com/send?text=<?= $shareText ?>" target="_blank" class="btn btn-sm btn-success w-100 py-2">
                                                <i class="fa-brands fa-whatsapp me-1"></i> Share QR &amp; Password on WhatsApp
                                            </a>
                                            <a href="<?= View::url('/parent/pickup/cancel/' . $activePickup['id']) ?>" class="btn btn-sm btn-link text-danger text-decoration-none text-center" onclick="return confirm('Revoke this pickup authorization pass?');">
                                                <i class="fa-solid fa-ban me-1"></i> Revoke Pass
                                            </a>
                                        <?php endif; ?>
                                    </div>
                                <?php else: ?>
                                    <div class="alert alert-success border-0 py-2 px-3 mb-0 text-center text-md-end shadow-sm bg-white bg-opacity-75">
                                        <div class="d-flex flex-column align-items-center align-items-md-end gap-1">
                                            <span class="small fw-semibold text-success-emphasis">
                                                <i class="fa-solid fa-circle-check text-success me-1"></i> <?= View::e($activeChild['first_name']) ?> was safely verified and handed over at the gate at <?= View::formatTime($activePickup['handover_at'] ?? $activePickup['updated_at']) ?>.
                                            </span>
                                            <div class="d-flex align-items-center gap-2 mt-1">
                                                <button type="button" class="btn btn-sm btn-success px-3 py-1 fw-bold shadow-sm" onclick="dismissPickupCard(<?= $activeReqId ?>)">
                                                    <i class="fa-solid fa-check me-1"></i> Done &bull; Close Pass
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                <?php endif; ?>

                <!-- Two Clear Options: Parent Coming (1-click) VS Authorize Someone Else (QR & Password) -->
                <div id="pickupOptionsBlock" class="<?= $hasActivePickup ? 'd-none' : '' ?>">
                    <div class="row g-3">
                        <!-- Option 1: Parent Coming to Pick Up (One click button, No QR code, Admin & Teachers Notified) -->
                        <div class="col-md-6">
                            <div class="p-3 p-md-4 rounded-4 border h-100 d-flex flex-column justify-content-between hover-lift" style="background: linear-gradient(to bottom, #ffffff, #f7faf2); border-color: #5d7936 !important; border-width: 2px !important;">
                                <div>
                                    <div class="d-flex align-items-center gap-2 gap-md-3 mb-2 mb-md-3">
                                        <div class="rounded-circle text-white flex-shrink-0" style="background: var(--eis-primary); width: 44px; height: 44px; display: flex; align-items: center; justify-content: center;">
                                            <i class="fa-solid fa-car-side fa-lg"></i>
                                        </div>
                                        <div>
                                            <span class="badge bg-success-subtle text-success border border-success-subtle px-2 py-0 mb-1" style="font-size: 0.68rem;">RECOMMENDED</span>
                                            <h5 class="fw-bold mb-0 text-dark fs-6 fs-md-5">I Am Coming for <?= View::e($activeChild['first_name']) ?></h5>
                                            <small class="text-muted" style="font-size: 0.75rem;">Parent Self-Pickup</small>
                                        </div>
                                    </div>
                                    <p class="text-muted small mb-3 lh-sm">
                                        Coming to school yourself? Click below to confirm. <strong>School administration and classroom teachers will be notified immediately</strong> so <?= View::e($activeChild['first_name']) ?> is packed and ready. No QR code needed.
                                    </p>
                                </div>
                                <div>
                                    <button type="button" class="btn btn-success btn-lg py-2 py-md-3 fw-bold shadow-sm w-100" data-bs-toggle="modal" data-bs-target="#confirmComingModal">
                                        <i class="fa-solid fa-car me-2"></i> CONFIRM I AM COMING
                                    </button>
                                    <small class="text-muted d-block text-center mt-2" style="font-size: 0.72rem;">
                                        <i class="fa-solid fa-bell text-success me-1"></i> Admin &amp; Teachers alerted with one click
                                    </small>
                                </div>
                            </div>
                        </div>

                        <!-- Option 2: Authorize Someone Else (Generates QR Code & Password for that person) -->
                        <div class="col-md-6">
                            <div class="p-3 p-md-4 rounded-4 border h-100 d-flex flex-column justify-content-between hover-lift bg-white">
                                <div>
                                    <div class="d-flex align-items-center gap-2 gap-md-3 mb-2 mb-md-3">
                                        <div class="rounded-circle text-white flex-shrink-0" style="background: #2563eb; width: 44px; height: 44px; display: flex; align-items: center; justify-content: center;">
                                            <i class="fa-solid fa-qrcode fa-lg"></i>
                                        </div>
                                        <div>
                                            <span class="badge bg-light text-muted border px-2 py-0 mb-1" style="font-size: 0.68rem;">DELEGATE / DRIVER</span>
                                            <h5 class="fw-bold mb-0 text-dark fs-6 fs-md-5">Sending Someone Else?</h5>
                                            <small class="text-muted" style="font-size: 0.75rem;">Generate QR &amp; Password</small>
                                        </div>
                                    </div>
                                    <p class="text-muted small mb-3 lh-sm">
                                        Authorizing a relative, driver, or friend? <strong>Generate a secure QR code and verification password</strong> to give to that person to present at the gate.
                                    </p>
                                </div>
                                <div>
                                    <button type="button" class="btn btn-outline-primary btn-lg py-2 py-md-3 fw-bold w-100" data-bs-toggle="modal" data-bs-target="#delegateModal">
                                        <i class="fa-solid fa-key me-2"></i> AUTHORIZE SOMEONE ELSE
                                    </button>
                                    <small class="text-muted d-block text-center mt-2" style="font-size: 0.72rem;">
                                        <i class="fa-solid fa-shield-halved text-primary me-1"></i> Gives QR code &amp; password to that person
                                    </small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Modal 1: Confirm Parent Coming (Self-Pickup) -->
                    <div class="modal fade" id="confirmComingModal" tabindex="-1" aria-hidden="true">
                        <div class="modal-dialog modal-dialog-centered">
                            <div class="modal-content border-0 shadow-lg rounded-4">
                                <form action="<?= View::url('/parent/pickup/confirm-coming') ?>" method="POST" id="confirmComingForm">
                                    <?= View::csrfField() ?>
                                    <input type="hidden" name="child_id" value="<?= $activeChild['id'] ?>">
                                    <input type="hidden" name="latitude" id="confirm_coming_lat" value="">
                                    <input type="hidden" name="longitude" id="confirm_coming_lng" value="">
                                    <input type="hidden" name="accuracy" id="confirm_coming_acc" value="">

                                    <div class="modal-header border-0 pb-0 pt-4 px-4">
                                        <h5 class="fw-bold mb-0 text-dark">
                                            <i class="fa-solid fa-car-side me-2 text-success"></i>Confirm Pickup for <?= View::e($activeChild['first_name']) ?>
                                        </h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                    </div>
                                    <div class="modal-body p-4">
                                        <div class="alert alert-success border-0 small mb-3">
                                            <i class="fa-solid fa-bell me-1"></i> Confirming will immediately alert <strong>School Administration</strong> and <strong><?= View::e($activeChild['first_name']) ?>'s classroom teachers</strong> to help your child prepare before you arrive.
                                        </div>

                                        <!-- Live GPS Notice -->
                                        <div class="p-2 px-3 rounded-3 border bg-success-subtle border-success-subtle mb-3 small d-flex align-items-center gap-2">
                                            <i class="fa-solid fa-satellite-dish text-success fs-5"></i>
                                            <div>
                                                <strong class="text-success-emphasis d-block" style="font-size: 0.78rem;">Live GPS &amp; Approaching Radius Activated</strong>
                                                <span class="text-muted" style="font-size: 0.72rem;">Your phone's GPS will track your distance to campus. Teachers and security will receive automated sound alerts as you reach campus.</span>
                                            </div>
                                        </div>

                                        <div class="p-3 rounded-3 bg-light border mb-3 small">
                                            <div class="mb-1"><strong>Student:</strong> <?= View::e($activeChild['first_name'] . ' ' . $activeChild['last_name']) ?> (<?= View::e($activeChild['student_id']) ?>)</div>
                                            <div class="mb-1"><strong>Class:</strong> <?= View::e($activeChild['class_name']) ?> (<?= View::e($activeChild['class_nickname'] ?: 'Class') ?>)</div>
                                            <div class="mb-1"><strong>Collector:</strong> <?= View::e($user['first_name'] . ' ' . $user['last_name']) ?> (Parent)</div>
                                            <div><strong>Gate Verification:</strong> Photo ID checked at gate (No QR code needed for parent)</div>
                                        </div>

                                        <div class="mb-3">
                                            <label class="form-label small fw-bold">Optional Arrival Note for Gate &amp; Teacher</label>
                                            <input type="text" name="notes" class="form-control form-control-sm" placeholder="e.g. Arriving in 10-15 mins in a silver Prado, picking up sibling too...">
                                        </div>
                                    </div>
                                    <div class="modal-footer border-0 pt-0 px-4 pb-4">
                                        <button type="button" class="btn btn-light border" data-bs-dismiss="modal">Cancel</button>
                                        <button type="button" class="btn btn-success px-4 py-2 fw-bold" id="btnConfirmComingSubmit" onclick="handleConfirmComingGps(this)">
                                            <i class="fa-solid fa-check me-1"></i> Yes, Confirm I Am Coming
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>

                    <!-- Modal 2: Authorize Someone Else (Generate QR & Password) -->
                    <?php 
                        $suggestedPasscode = sprintf('%06d', random_int(100000, 999999));
                    ?>
                    <div class="modal fade" id="delegateModal" tabindex="-1" aria-hidden="true">
                        <div class="modal-dialog modal-dialog-centered">
                            <div class="modal-content border-0 shadow-lg rounded-4">
                                <form action="<?= View::url('/parent/pickup/delegate') ?>" method="POST">
                                    <?= View::csrfField() ?>
                                    <input type="hidden" name="child_id" value="<?= $activeChild['id'] ?>">

                                    <div class="modal-header border-0 pb-0 pt-4 px-4">
                                        <h5 class="fw-bold mb-0 text-dark">
                                            <i class="fa-solid fa-qrcode me-2 text-primary"></i>Generate QR Pass &amp; Password
                                        </h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                    </div>
                                    <div class="modal-body p-4">
                                        <div class="alert alert-info border-0 small mb-3">
                                            <i class="fa-solid fa-info-circle me-1"></i> A secure <strong>QR code</strong> and <strong>verification password</strong> will be generated. You can give both to the person coming for <?= View::e($activeChild['first_name']) ?>.
                                        </div>

                                        <div class="mb-3">
                                            <label class="form-label small fw-bold">Who is coming to pick up <?= View::e($activeChild['first_name']) ?>?</label>
                                            <select name="pickup_person_id" id="delegatePersonSelect" class="form-select" onchange="toggleNewPersonInputs(this.value)">
                                                <?php if (!empty($authorisedPersons)): ?>
                                                    <optgroup label="Registered Authorised Guardians">
                                                        <?php foreach ($authorisedPersons as $ap): ?>
                                                            <?php if ($ap['is_active']): ?>
                                                                <option value="<?= $ap['id'] ?>"><?= View::e($ap['full_name']) ?> (<?= View::e($ap['relationship']) ?> &bull; <?= View::e($ap['phone_number']) ?>)</option>
                                                            <?php endif; ?>
                                                        <?php endforeach; ?>
                                                    </optgroup>
                                                <?php endif; ?>
                                                <option value="new" <?= empty($authorisedPersons) ? 'selected' : '' ?>>+ Add New Person for this Pickup...</option>
                                            </select>
                                        </div>

                                        <!-- New Person Inputs (Visible if "new" is selected) -->
                                        <div id="newPersonFields" class="<?= !empty($authorisedPersons) ? 'd-none' : '' ?> p-3 rounded-3 bg-light border mb-3">
                                            <h6 class="fw-bold small mb-2 text-primary"><i class="fa-solid fa-user-plus me-1"></i> New Collector Details</h6>
                                            <div class="row g-2">
                                                <div class="col-12">
                                                    <label class="form-label small fw-semibold">Full Name *</label>
                                                    <input type="text" name="new_person_name" class="form-control form-control-sm" placeholder="e.g. John Doe">
                                                </div>
                                                <div class="col-6">
                                                    <label class="form-label small fw-semibold">Relationship *</label>
                                                    <input type="text" name="new_person_relation" class="form-control form-control-sm" placeholder="e.g. Uncle / Driver / Aunt">
                                                </div>
                                                <div class="col-6">
                                                    <label class="form-label small fw-semibold">Phone Number *</label>
                                                    <input type="text" name="new_person_phone" class="form-control form-control-sm" placeholder="e.g. +233 20 000 0000">
                                                </div>
                                                <div class="col-6">
                                                    <label class="form-label small fw-semibold">ID Type</label>
                                                    <select name="new_person_id_type" class="form-select form-select-sm">
                                                        <option value="National ID">National ID / Ghana Card</option>
                                                        <option value="Driving License">Driving License</option>
                                                        <option value="Passport">Passport</option>
                                                        <option value="Other">Other ID</option>
                                                    </select>
                                                </div>
                                                <div class="col-6">
                                                    <label class="form-label small fw-semibold">ID Number (Optional)</label>
                                                    <input type="text" name="new_person_id_number" class="form-control form-control-sm" placeholder="e.g. GHA-12345678-0">
                                                </div>
                                            </div>
                                        </div>

                                        <!-- Verification Password Input -->
                                        <div class="mb-3">
                                            <label class="form-label small fw-bold">
                                                <i class="fa-solid fa-key text-warning me-1"></i> Verification Password (Given to Collector)
                                            </label>
                                            <div class="input-group">
                                                <input type="text" name="verification_password" id="inputVerificationPassword" class="form-control font-monospace fs-5 text-center fw-bold text-primary" value="<?= $suggestedPasscode ?>" required maxlength="30">
                                                <button type="button" class="btn btn-outline-secondary" onclick="document.getElementById('inputVerificationPassword').value = Math.floor(100000 + Math.random() * 900000);" title="Generate new PIN">
                                                    <i class="fa-solid fa-arrows-rotate"></i>
                                                </button>
                                            </div>
                                            <div class="form-text small">
                                                The person coming for your child will present this password or the QR code at the security gate.
                                            </div>
                                        </div>

                                        <div class="mb-3">
                                            <label class="form-label small fw-bold">Optional Notes for Gate Officer</label>
                                            <input type="text" name="notes" class="form-control form-control-sm" placeholder="e.g. Authorized to pick up child today only">
                                        </div>
                                    </div>
                                    <div class="modal-footer border-0 pt-0 px-4 pb-4">
                                        <button type="button" class="btn btn-light border" data-bs-dismiss="modal">Cancel</button>
                                        <button type="submit" class="btn btn-primary-eis px-4 py-2 fw-bold">
                                            <i class="fa-solid fa-qrcode me-1"></i> Generate QR Code &amp; Password
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                    <script>
                        function toggleNewPersonInputs(val) {
                            var el = document.getElementById('newPersonFields');
                            if (val === 'new') {
                                el.classList.remove('d-none');
                            } else {
                                el.classList.add('d-none');
                            }
                        }

                        function handleConfirmComingGps(btn) {
                            btn.disabled = true;
                            btn.innerHTML = '<i class="fa-solid fa-satellite-dish fa-spin me-2"></i> Activating GPS &amp; Confirming...';
                            var form = document.getElementById('confirmComingForm');

                            if ('geolocation' in navigator) {
                                var handled = false;
                                var timer = setTimeout(function() {
                                    if (!handled) {
                                        handled = true;
                                        form.submit();
                                    }
                                }, 3000);

                                navigator.geolocation.getCurrentPosition(
                                    function(pos) {
                                        if (handled) return;
                                        handled = true;
                                        clearTimeout(timer);
                                        var latEl = document.getElementById('confirm_coming_lat');
                                        var lngEl = document.getElementById('confirm_coming_lng');
                                        var accEl = document.getElementById('confirm_coming_acc');
                                        if (latEl) latEl.value = pos.coords.latitude;
                                        if (lngEl) lngEl.value = pos.coords.longitude;
                                        if (accEl) accEl.value = pos.coords.accuracy;
                                        form.submit();
                                    },
                                    function(err) {
                                        if (handled) return;
                                        handled = true;
                                        clearTimeout(timer);
                                        form.submit();
                                    },
                                    { enableHighAccuracy: true, timeout: 3000, maximumAge: 0 }
                                );
                            } else {
                                form.submit();
                            }
                        }

                        function dismissPickupCard(reqId) {
                            var card = document.getElementById('pickupPassCard-' + reqId);
                            var bar  = document.getElementById('pickupDismissedBar-' + reqId);
                            var opts = document.getElementById('pickupOptionsBlock');
                            if (card) card.classList.add('d-none');
                            if (bar)  bar.classList.remove('d-none');
                            if (opts) opts.classList.remove('d-none');
                            try {
                                localStorage.setItem('eis_dismiss_pickup_' + reqId, '1');
                            } catch(e) {}
                        }

                        function restorePickupCard(reqId) {
                            var card = document.getElementById('pickupPassCard-' + reqId);
                            var bar  = document.getElementById('pickupDismissedBar-' + reqId);
                            var opts = document.getElementById('pickupOptionsBlock');
                            if (card) card.classList.remove('d-none');
                            if (bar)  bar.classList.add('d-none');
                            if (opts) opts.classList.add('d-none');
                            try {
                                localStorage.removeItem('eis_dismiss_pickup_' + reqId);
                            } catch(e) {}
                        }

                        function startParentGpsTracker(reqId) {
                            if (!('geolocation' in navigator)) {
                                var statusEl = document.getElementById('gpsLiveStatusPill');
                                if (statusEl) statusEl.innerHTML = '<span class="text-danger"><i class="fa-solid fa-triangle-exclamation me-1"></i> GPS not available</span>';
                                return;
                            }

                            var lastSent = 0;
                            var campusGeofenceMeters = 120;
                            var approachingMeters = 1000;

                            function sendGpsUpdate(pos) {
                                var now = Date.now();
                                if (now - lastSent < 4000) return;
                                lastSent = now;

                                var lat = pos.coords.latitude;
                                var lng = pos.coords.longitude;
                                var acc = pos.coords.accuracy;
                                var spd = pos.coords.speed;

                                var statusPill = document.getElementById('gpsLiveStatusPill');
                                if (statusPill) statusPill.innerHTML = '<i class="fa-solid fa-signal text-success me-1"></i> Signal: &plusmn;' + Math.round(acc) + 'm';

                                fetch('<?= View::url('/parent/pickup/location/update') ?>', {
                                    method: 'POST',
                                    headers: {
                                        'Content-Type': 'application/json',
                                        'X-Requested-With': 'XMLHttpRequest'
                                    },
                                    body: JSON.stringify({
                                        request_id: reqId,
                                        latitude: lat,
                                        longitude: lng,
                                        accuracy: acc,
                                        speed: spd
                                    })
                                })
                                .then(function(r) { return r.json(); })
                                .then(function(resp) {
                                    if (!resp.success || !resp.data) return;
                                    var d = resp.data;
                                    var distMeters = d.distance_meters;
                                    var distFormatted = d.distance_formatted;
                                    var etaMinutes = d.eta_minutes;
                                    var status = d.status;

                                    var distEl = document.getElementById('gpsDistanceVal');
                                    var etaEl = document.getElementById('gpsEtaVal');
                                    var zoneEl = document.getElementById('gpsZoneBadge');
                                    var barEl = document.getElementById('gpsProgressBar');
                                    var alertMsgEl = document.getElementById('gpsArrivalAlertMsg');

                                    if (distEl) distEl.innerText = distFormatted;
                                    if (etaEl) etaEl.innerText = 'ETA: ~' + etaMinutes + ' min' + (etaMinutes > 1 ? 's' : '');

                                    if (distMeters <= (d.campus_geofence || campusGeofenceMeters) || status === 'Parent on Campus') {
                                        if (zoneEl) {
                                            zoneEl.className = 'badge bg-success text-white px-2 py-1';
                                            zoneEl.innerHTML = '<i class="fa-solid fa-school-flag me-1"></i> At Campus Gate!';
                                        }
                                        if (barEl) {
                                            barEl.style.width = '100%';
                                            barEl.className = 'progress-bar bg-success';
                                        }
                                        if (alertMsgEl) {
                                            alertMsgEl.className = 'alert alert-success border-0 py-1 px-2 mt-2 mb-0';
                                            alertMsgEl.innerHTML = '<i class="fa-solid fa-circle-check text-success me-1"></i> <strong>Arrived at Gate!</strong> Teachers and gate security have been alerted with sound alert.';
                                            alertMsgEl.classList.remove('d-none');
                                        }
                                        var arrivalSec = document.getElementById('parentGateArrivalSection');
                                        if (arrivalSec) {
                                            arrivalSec.innerHTML = '<div class="badge bg-success text-white py-2 px-3 fs-6 w-100 text-center shadow-sm"><i class="fa-solid fa-circle-check me-1"></i> Arrived at Gate &bull; Security &amp; Teachers Alerted</div><small class="text-muted d-block text-center mt-1" style="font-size: 0.72rem;">Gate security officer is verifying student for handover.</small>';
                                        }
                                    } else if (distMeters <= (d.approaching_radius || approachingMeters)) {
                                        if (zoneEl) {
                                            zoneEl.className = 'badge bg-warning text-dark px-2 py-1';
                                            zoneEl.innerHTML = '<i class="fa-solid fa-radar me-1"></i> Approaching (&le;1 km)';
                                        }
                                        if (barEl) {
                                            barEl.style.width = '75%';
                                            barEl.className = 'progress-bar bg-warning progress-bar-striped progress-bar-animated';
                                        }
                                        if (alertMsgEl) {
                                            alertMsgEl.className = 'alert alert-warning border-0 py-1 px-2 mt-2 mb-0';
                                            alertMsgEl.innerHTML = '<i class="fa-solid fa-bell fa-shake me-1 text-warning-emphasis"></i> <strong>Within Approaching Zone:</strong> Classroom teachers are preparing student for dismissal.';
                                            alertMsgEl.classList.remove('d-none');
                                        }
                                    } else {
                                        if (zoneEl) {
                                            zoneEl.className = 'badge bg-primary-subtle text-primary border border-primary-subtle px-2 py-1';
                                            zoneEl.innerHTML = '<i class="fa-solid fa-car me-1"></i> En Route';
                                        }
                                        var pct = Math.max(15, Math.min(60, Math.round(100 - (distMeters / 5000) * 100)));
                                        if (barEl) {
                                            barEl.style.width = pct + '%';
                                            barEl.className = 'progress-bar bg-primary progress-bar-striped progress-bar-animated';
                                        }
                                        if (alertMsgEl) alertMsgEl.classList.add('d-none');
                                    }
                                })
                                .catch(function(err) {
                                    console.warn('GPS sync error:', err);
                                });
                            }

                            navigator.geolocation.watchPosition(
                                sendGpsUpdate,
                                function(err) {
                                    console.warn('GPS tracking notice:', err.message);
                                    var statusPill = document.getElementById('gpsLiveStatusPill');
                                    if (statusPill) statusPill.innerHTML = '<span class="text-muted"><i class="fa-solid fa-satellite me-1"></i> GPS Active</span>';
                                },
                                { enableHighAccuracy: true, maximumAge: 5000, timeout: 15000 }
                            );

                            navigator.geolocation.getCurrentPosition(sendGpsUpdate, function(){}, { enableHighAccuracy: true, timeout: 5000 });
                            setInterval(function() {
                                navigator.geolocation.getCurrentPosition(sendGpsUpdate, function(){}, { enableHighAccuracy: true, timeout: 5000, maximumAge: 5000 });
                            }, 8000);
                        }

                        <?php if ($hasActivePickup): ?>
                        (function() {
                            var reqId = <?= $activeReqId ?>;
                            try {
                                if (localStorage.getItem('eis_dismiss_pickup_' + reqId) === '1') {
                                    var card = document.getElementById('pickupPassCard-' + reqId);
                                    var bar  = document.getElementById('pickupDismissedBar-' + reqId);
                                    var opts = document.getElementById('pickupOptionsBlock');
                                    if (card) card.classList.add('d-none');
                                    if (bar)  bar.classList.remove('d-none');
                                    if (opts) opts.classList.remove('d-none');
                                }
                            } catch(e) {}

                            <?php if ($isParentSelf && !$isCompleted && ($activePickup['status'] ?? '') !== 'Parent on Campus'): ?>
                                // Auto-start continuous GPS tracking on phone
                                startParentGpsTracker(reqId);
                            <?php endif; ?>
                        })();
                        <?php endif; ?>
                    </script>

                <!-- Multi-Child Pickup Overview (if parent has multiple children) -->
                <?php if (count($children) > 1): ?>
                    <div class="mt-4 pt-3 border-top">
                        <div class="d-flex align-items-center justify-content-between mb-2">
                            <small class="text-uppercase fw-bold text-muted" style="font-size: 0.72rem; letter-spacing: 0.05em;">
                                <i class="fa-solid fa-children me-1 text-primary"></i> Pickup Status for All Your Children (<?= count($children) ?>)
                            </small>
                        </div>
                        <div class="row g-2">
                            <?php foreach ($children as $c): ?>
                                <?php 
                                    $cId = (int)$c['id'];
                                    $pRecord = $pickupsByChild[$cId] ?? null;
                                    $isActiveThis = ($cId === (int)$activeChild['id']);
                                ?>
                                <div class="col-md-6">
                                    <div class="p-2 px-3 rounded-3 border d-flex flex-column flex-sm-row align-items-start align-items-sm-center justify-content-between gap-2 bg-white <?= $isActiveThis ? 'border-primary' : '' ?>">
                                        <div class="d-flex align-items-center gap-2">
                                            <div class="rounded-circle text-white d-flex align-items-center justify-content-center fw-bold flex-shrink-0" style="width: 32px; height: 32px; background: var(--eis-primary); font-size: 0.85rem;">
                                                <?= strtoupper(substr($c['first_name'], 0, 1)) ?>
                                            </div>
                                            <div>
                                                <div class="fw-bold text-dark small mb-0"><?= View::e($c['first_name'] . ' ' . $c['last_name']) ?></div>
                                                <small class="text-muted" style="font-size: 0.72rem;"><?= View::e($c['class_nickname'] ?: $c['class_name']) ?></small>
                                            </div>
                                        </div>
                                        <div class="d-flex align-items-center gap-2 w-100 w-sm-auto justify-content-between justify-content-sm-end">
                                            <?php if (!empty($pRecord) && $pRecord['status'] !== 'Pickup Cancelled'): ?>
                                                <span class="badge <?= $pRecord['status'] === 'Student Handover Completed' ? 'bg-success' : 'bg-info text-dark' ?>" style="font-size: 0.72rem;">
                                                    <?= View::e($pRecord['status']) ?>
                                                </span>
                                            <?php else: ?>
                                                <form action="<?= View::url('/parent/pickup/confirm-coming') ?>" method="POST" class="d-inline">
                                                    <?= View::csrfField() ?>
                                                    <input type="hidden" name="child_id" value="<?= $cId ?>">
                                                    <button type="submit" class="btn btn-sm btn-outline-success py-1 px-2" style="font-size: 0.75rem;" title="Confirm coming to pick up <?= View::e($c['first_name']) ?>">
                                                        <i class="fa-solid fa-car me-1"></i> I'm Coming
                                                    </button>
                                                </form>
                                            <?php endif; ?>
                                            <?php if (!$isActiveThis): ?>
                                                <a href="<?= View::url('/parent/dashboard?child_id=' . $cId) ?>" class="btn btn-sm btn-light border py-1 px-2" style="font-size: 0.75rem;" title="Switch Active Child">
                                                    Switch
                                                </a>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                <?php endif; ?>
            </div>

            <!-- ============================================================== -->
            <!-- TAB 3: STORED MOVEMENT RECORDS & AUDIT TRAIL                    -->
            <!-- ============================================================== -->
            <div class="tab-pane fade <?= $defaultTab === 'records' ? 'show active' : '' ?>" id="tab-records" role="tabpanel">
                <div class="d-flex flex-column flex-sm-row align-items-start align-items-sm-center justify-content-between mb-3 gap-2">
                    <div>
                        <h6 class="fw-bold mb-0 text-dark">
                            <i class="fa-solid fa-database text-primary me-2"></i>Permanently Stored Movement Records &bull; <?= date('d F Y') ?>
                        </h6>
                        <small class="text-muted">Complete audit trail of morning drop-offs, afternoon pickup requests, and gate handovers</small>
                    </div>
                    <a href="<?= View::url('/parent/movement-history?child_id=' . $activeChild['id']) ?>" class="btn btn-sm btn-outline-primary align-self-stretch align-self-sm-auto">
                        <i class="fa-solid fa-clock-rotate-left me-1"></i> Full Archive History &rarr;
                    </a>
                </div>

                <!-- 1. Today's Summary: Mobile Card View (d-md-none) -->
                <div class="d-md-none mb-3">
                    <h6 class="fw-bold text-dark small text-uppercase mb-2" style="letter-spacing: 0.05em;">
                        <i class="fa-solid fa-calendar-day text-success me-1"></i> Today's Records (All Children)
                    </h6>
                    <div class="d-flex flex-column gap-2">
                        <?php foreach ($children as $c): ?>
                            <?php 
                                $cId = (int)$c['id'];
                                $dRec = $dropOffStatusByChild[$cId] ?? null;
                                $pRec = $pickupsByChild[$cId] ?? null;
                            ?>
                            <div class="card border rounded-3 p-3 bg-white shadow-none">
                                <div class="d-flex align-items-center gap-2 mb-2 pb-2 border-bottom">
                                    <div class="rounded-circle text-white d-flex align-items-center justify-content-center fw-bold" style="width: 30px; height: 30px; background: var(--eis-primary); font-size: 0.8rem;">
                                        <?= strtoupper(substr($c['first_name'], 0, 1)) ?>
                                    </div>
                                    <div>
                                        <div class="fw-bold text-dark small"><?= View::e($c['first_name'] . ' ' . $c['last_name']) ?></div>
                                        <small class="text-muted" style="font-size: 0.72rem;"><?= View::e($c['class_nickname'] ?: $c['class_name']) ?></small>
                                    </div>
                                </div>

                                <!-- Morning Drop-off Item -->
                                <div class="mb-2">
                                    <span class="text-muted small fw-semibold d-block" style="font-size: 0.7rem;">MORNING DROP-OFF (6:00 – 9:00 AM)</span>
                                    <?php if ($dRec): ?>
                                        <div class="d-flex align-items-center justify-content-between mt-1">
                                            <span class="badge bg-success-subtle text-success border border-success-subtle">
                                                <i class="fa-solid fa-circle-check me-1"></i>Present &bull; <?= View::formatTime($dRec['sign_in_time']) ?>
                                            </span>
                                            <code class="text-dark small"><?= View::e($dRec['drop_off_code']) ?></code>
                                        </div>
                                    <?php else: ?>
                                        <span class="badge bg-light text-muted border mt-1">No drop-off recorded</span>
                                    <?php endif; ?>
                                </div>

                                <!-- Afternoon Pickup Item -->
                                <div>
                                    <span class="text-muted small fw-semibold d-block" style="font-size: 0.7rem;">AFTERNOON PICKUP (11:00 AM – 5:30 PM)</span>
                                    <?php if ($pRec && $pRec['status'] !== 'Pickup Cancelled'): ?>
                                        <div class="mt-1 d-flex flex-wrap gap-1 align-items-center justify-content-between">
                                            <?= View::pickupStatusBadge($pRec['status']) ?>
                                            <?php if (!empty($pRec['pickup_password'])): ?>
                                                <span class="badge bg-white text-dark border font-monospace">PIN: <?= View::e($pRec['pickup_password']) ?></span>
                                            <?php endif; ?>
                                        </div>
                                        <small class="text-muted d-block mt-1" style="font-size: 0.72rem;">
                                            <?= empty($pRec['pickup_person_id']) ? 'Parent Self-Pickup' : 'Collector: ' . View::e($pRec['person_name']) ?>
                                            <?php if ($pRec['status'] === 'Student Handover Completed'): ?>
                                                &bull; Handover: <strong><?= View::formatTime($pRec['handover_at'] ?? $pRec['updated_at']) ?></strong>
                                            <?php endif; ?>
                                        </small>
                                    <?php else: ?>
                                        <span class="badge bg-light text-muted border mt-1">No active pickup</span>
                                    <?php endif; ?>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>

                <!-- 1. Today's Summary: Desktop Table View (d-none d-md-block) -->
                <div class="card border rounded-4 bg-light p-3 mb-4 d-none d-md-block">
                    <h6 class="fw-bold text-dark small text-uppercase mb-2" style="letter-spacing: 0.05em;">
                        <i class="fa-solid fa-calendar-day text-success me-1"></i> Today's Movement Audit Log (All Linked Children)
                    </h6>
                    <div class="table-responsive bg-white rounded-3 border">
                        <table class="table table-hover align-middle mb-0 small">
                            <thead class="table-light">
                                <tr>
                                    <th>Child</th>
                                    <th>Morning Drop-off (6:00 – 9:00 AM)</th>
                                    <th>Afternoon Pickup (11:00 AM – 5:30 PM)</th>
                                    <th>Gate Handover &amp; Verification</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($children as $c): ?>
                                    <?php 
                                        $cId = (int)$c['id'];
                                        $dRec = $dropOffStatusByChild[$cId] ?? null;
                                        $pRec = $pickupsByChild[$cId] ?? null;
                                    ?>
                                    <tr>
                                        <td>
                                            <div class="fw-bold text-dark"><?= View::e($c['first_name'] . ' ' . $c['last_name']) ?></div>
                                            <small class="text-muted"><?= View::e($c['class_nickname'] ?: $c['class_name']) ?></small>
                                        </td>
                                        <td>
                                            <?php if ($dRec): ?>
                                                <span class="badge bg-success-subtle text-success border border-success-subtle mb-1">
                                                    <i class="fa-solid fa-circle-check me-1"></i>Present &bull; Signed In
                                                </span>
                                                <div class="text-muted" style="font-size: 0.75rem;">
                                                    Time: <strong><?= View::formatTime($dRec['sign_in_time']) ?></strong> &bull; By: <?= View::e($dRec['signed_in_by_name']) ?>
                                                    <br>Code: <code class="text-dark"><?= View::e($dRec['drop_off_code']) ?></code>
                                                </div>
                                            <?php else: ?>
                                                <span class="badge bg-secondary-subtle text-muted border">No drop-off recorded</span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <?php if ($pRec && $pRec['status'] !== 'Pickup Cancelled'): ?>
                                                <?= View::pickupStatusBadge($pRec['status']) ?>
                                                <div class="text-muted mt-1" style="font-size: 0.75rem;">
                                                    <?php if (empty($pRec['pickup_person_id'])): ?>
                                                        <i class="fa-solid fa-user-check text-success me-1"></i><strong>Parent Self-Pickup</strong>
                                                    <?php else: ?>
                                                        <i class="fa-solid fa-id-badge text-warning me-1"></i>Collector: <strong><?= View::e($pRec['person_name']) ?></strong>
                                                        <br>Password: <strong class="font-monospace text-dark"><?= View::e($pRec['pickup_password'] ?: '------') ?></strong>
                                                    <?php endif; ?>
                                                </div>
                                            <?php else: ?>
                                                <span class="badge bg-light text-muted border">No pickup request active</span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <?php if ($pRec && $pRec['status'] === 'Student Handover Completed'): ?>
                                                <span class="badge bg-success text-white">
                                                    <i class="fa-solid fa-shield-check me-1"></i>Handover Complete
                                                </span>
                                                <div class="text-muted mt-1" style="font-size: 0.75rem;">
                                                    Gate dismissal recorded at <?= View::formatTime($pRec['handover_at'] ?? $pRec['updated_at']) ?>
                                                </div>
                                            <?php elseif ($pRec && !empty($pRec['status'])): ?>
                                                <span class="badge bg-warning-subtle text-warning-emphasis border">Awaiting gate release</span>
                                            <?php else: ?>
                                                <span class="text-muted" style="font-size: 0.75rem;">Pending dismissal</span>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- 2. Recent Movement History for Active Child -->
                <div class="row g-3">
                    <div class="col-md-6">
                        <div class="p-3 bg-white rounded-4 border h-100">
                            <h6 class="fw-bold text-dark small text-uppercase mb-2">
                                <i class="fa-solid fa-clipboard-check text-success me-1"></i> Recent Drop-offs (<?= View::e($activeChild['first_name']) ?>)
                            </h6>
                            <?php if (empty($recentDropOffs)): ?>
                                <p class="text-muted small mb-0">No past drop-off records found for this student.</p>
                            <?php else: ?>
                                <div class="table-responsive">
                                    <table class="table table-sm table-hover align-middle mb-0" style="font-size: 0.76rem;">
                                        <thead class="table-light">
                                            <tr>
                                                <th>Date</th>
                                                <th>Arrival</th>
                                                <th>Signed In By</th>
                                                <th>Method</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php foreach (array_slice($recentDropOffs, 0, 5) as $rdo): ?>
                                                <tr>
                                                    <td><strong><?= date('d M Y', strtotime($rdo['school_date'])) ?></strong></td>
                                                    <td><?= View::formatTime($rdo['sign_in_time']) ?></td>
                                                    <td><?= View::e($rdo['signed_in_by_name']) ?></td>
                                                    <td><span class="badge bg-light text-dark border"><?= View::e($rdo['sign_in_method']) ?></span></td>
                                                </tr>
                                            <?php endforeach; ?>
                                        </tbody>
                                    </table>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="p-3 bg-white rounded-4 border h-100">
                            <h6 class="fw-bold text-dark small text-uppercase mb-2">
                                <i class="fa-solid fa-car-side text-primary me-1"></i> Recent Pickups (<?= View::e($activeChild['first_name']) ?>)
                            </h6>
                            <?php if (empty($recentPickups)): ?>
                                <p class="text-muted small mb-0">No past pickup records found for this student.</p>
                            <?php else: ?>
                                <div class="table-responsive">
                                    <table class="table table-sm table-hover align-middle mb-0" style="font-size: 0.76rem;">
                                        <thead class="table-light">
                                            <tr>
                                                <th>Date</th>
                                                <th>Collector</th>
                                                <th>Password</th>
                                                <th>Status</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php foreach (array_slice($recentPickups, 0, 5) as $rpu): ?>
                                                <tr>
                                                    <td><strong><?= date('d M Y', strtotime($rpu['pickup_date'])) ?></strong></td>
                                                    <td><?= empty($rpu['pickup_person_id']) ? 'Parent' : View::e($rpu['person_name'] ?? 'Authorized') ?></td>
                                                    <td><code class="text-dark"><?= View::e(($rpu['pickup_password'] ?? '') ?: '------') ?></code></td>
                                                    <td><?= View::pickupStatusBadge($rpu['status']) ?></td>
                                                </tr>
                                            <?php endforeach; ?>
                                        </tbody>
                                    </table>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>

<!-- Real-time Automatic Schedule Clock & Dynamic Mode Script -->
<script>
(function() {
    // Dynamic Clock & Auto Time Windows:
    // Drop-off: 06:00 to 09:00
    // Pickup:   11:00 to 17:30
    function updateSchoolSchedule() {
        var now = new Date();
        // Format to hh:mm A in local time (or Ghana Accra time)
        var hours = now.getHours();
        var minutes = now.getMinutes();
        var seconds = now.getSeconds();
        var ampm = hours >= 12 ? 'PM' : 'AM';
        var hours12 = hours % 12;
        hours12 = hours12 ? hours12 : 12;
        var strMinutes = minutes < 10 ? '0' + minutes : minutes;
        var strSeconds = seconds < 10 ? '0' + seconds : seconds;
        var timeStr = hours12 + ':' + strMinutes + ':' + strSeconds + ' ' + ampm;

        var clockEl = document.getElementById('liveClockText');
        if (clockEl) {
            clockEl.textContent = timeStr;
        }

        // Check 24h format for auto mode indicators
        var time24 = (hours < 10 ? '0' + hours : hours) + ':' + (minutes < 10 ? '0' + minutes : minutes);
        var isDropOff = (time24 >= '06:00' && time24 < '09:00');
        var isPickup = (time24 >= '11:00' && time24 <= '17:30');
    }

    setInterval(updateSchoolSchedule, 1000);
    updateSchoolSchedule();
})();
</script>

<!-- ======================================================= -->
<!-- FEES & PAYMENTS SUMMARY SECTION (Mobile-First Card)     -->
<!-- ======================================================= -->
<div class="card border-0 shadow-sm rounded-4 bg-white mb-3 mb-md-4 overflow-hidden">
    <div class="card-header bg-white border-0 py-3 px-3 px-md-4">
        <div class="d-flex flex-column flex-sm-row justify-content-between align-items-start align-items-sm-center gap-2">
            <div>
                <div class="d-flex align-items-center flex-wrap gap-2">
                    <h5 class="fw-bold mb-0 fs-6 fs-md-5" style="color: var(--eis-primary);">
                        <i class="fa-solid fa-wallet me-2"></i>Fees &amp; Payments
                    </h5>
                    <span class="badge bg-light text-muted border small">
                        <?= $currentTerm ? View::e($currentTerm['name']) : 'Current Term' ?>
                    </span>
                </div>
                <small class="text-muted d-block mt-1">
                    Account summary for <strong><?= View::e($activeChild['first_name'] . ' ' . $activeChild['last_name']) ?></strong>
                </small>
            </div>
            <div class="d-flex align-items-center flex-wrap gap-1">
                <?php View::component('finance_status_badge', ['status' => $feeSummary['payment_status'] ?? 'Not Paid']); ?>
                <?php if (!empty($feeSummary['has_overdue']) && $feeBalance > 0): ?>
                    <span class="badge bg-danger rounded-pill">Overdue</span>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <div class="card-body p-3 p-md-4 pt-1">
        <!-- Payment Progress Bar -->
        <div class="mb-3">
            <div class="d-flex justify-content-between align-items-center small mb-1">
                <span class="text-muted fw-semibold">Fee Settlement Progress</span>
                <span class="fw-bold" style="color: var(--eis-primary);"><?= $feePct ?>% Paid</span>
            </div>
            <div class="progress rounded-pill" style="height: 9px;">
                <div class="progress-bar" role="progressbar" style="width: <?= $feePct ?>%; background-color: var(--eis-primary);"></div>
            </div>
        </div>

        <!-- Responsive Financial Totals (Fits 320px phones up to Desktop) -->
        <div class="row g-2 g-md-3 text-center mb-3">
            <div class="col-6 col-sm-4">
                <div class="p-2 p-sm-3 rounded-3 bg-light border h-100 fee-stat-box">
                    <span class="text-muted d-block fw-semibold text-uppercase fee-stat-label">Total Assigned</span>
                    <div class="fw-bold text-dark mt-1 fee-stat-amount"><?= Money::format($feeTotalDue) ?></div>
                </div>
            </div>
            <div class="col-6 col-sm-4">
                <div class="p-2 p-sm-3 rounded-3 bg-success-subtle border border-success-subtle h-100 fee-stat-box">
                    <span class="text-success d-block fw-semibold text-uppercase fee-stat-label">Amount Paid</span>
                    <div class="fw-bold text-success mt-1 fee-stat-amount"><?= Money::format($feeTotalPaid) ?></div>
                </div>
            </div>
            <div class="col-12 col-sm-4">
                <div class="p-2 p-sm-3 rounded-3 border h-100 fee-stat-box <?= $feeBalance > 0 ? 'bg-danger-subtle border-danger-subtle' : 'bg-light' ?>">
                    <span class="<?= $feeBalance > 0 ? 'text-danger' : 'text-muted' ?> d-block fw-semibold text-uppercase fee-stat-label">Outstanding Balance</span>
                    <div class="fw-bold mt-1 fee-stat-amount <?= $feeBalance > 0 ? 'text-danger' : 'text-success' ?>"><?= Money::format($feeBalance) ?></div>
                </div>
            </div>
        </div>

        <!-- Unpaid Fees Preview (if any) -->
        <?php if (!empty($unpaidFees)): ?>
            <div class="rounded-3 border bg-light p-2 p-sm-3 mb-3">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <small class="fw-bold text-uppercase text-muted" style="font-size: 0.7rem; letter-spacing: 0.04em;">
                        Pending Fee Items (<?= (int)($unpaidFeesCount ?? count($unpaidFees)) ?>)
                    </small>
                    <a href="<?= View::url('/parent/fees/breakdown?child_id=' . (int)$activeChild['id']) ?>" class="small fw-semibold text-decoration-none" style="color: var(--eis-primary); font-size: 0.76rem;">
                        View All &rarr;
                    </a>
                </div>
                <div class="d-flex flex-column gap-2">
                    <?php foreach ($unpaidFees as $uf): ?>
                        <div class="p-2 bg-white rounded-3 border d-flex flex-column flex-sm-row align-items-start align-items-sm-center justify-content-between gap-2">
                            <div class="min-w-0">
                                <div class="fw-semibold text-dark small text-truncate"><?= View::e($uf['fee_name']) ?></div>
                                <small class="text-muted d-block" style="font-size: 0.72rem;">
                                    Due: <?= !empty($uf['deadline']) ? View::formatDate($uf['deadline']) : 'End of Term' ?>
                                </small>
                            </div>
                            <div class="d-flex align-items-center justify-content-between gap-2 w-100 w-sm-auto">
                                <span class="fw-bold text-danger small"><?= Money::format($uf['balance']) ?></span>
                                <a href="<?= View::url('/parent/fees/pay?child_id=' . (int)$activeChild['id'] . '&obligation_id=' . (int)$uf['id']) ?>" class="btn btn-sm btn-primary-eis py-1 px-2" style="font-size: 0.74rem;">
                                    Pay Now
                                </a>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endif; ?>

        <!-- Action Buttons: Full-Width Stacked on Narrow Phones, Horizontal Row on Larger Screens -->
        <div class="d-grid gap-2 d-sm-flex flex-wrap">
            <?php if ($feeBalance > 0): ?>
                <a href="<?= View::url('/parent/fees/pay?child_id=' . (int)$activeChild['id']) ?>" class="btn btn-primary-green btn-sm flex-sm-fill py-2 fw-semibold text-center d-inline-flex align-items-center justify-content-center">
                    <i class="fa-solid fa-credit-card me-1"></i> Pay Fees Online
                </a>
                <a href="<?= View::url('/parent/fees/report-payment?child_id=' . (int)$activeChild['id']) ?>" class="btn btn-outline-green btn-sm flex-sm-fill py-2 fw-semibold text-center d-inline-flex align-items-center justify-content-center">
                    <i class="fa-solid fa-cloud-arrow-up me-1"></i> Report Offline Payment
                </a>
            <?php endif; ?>
            <a href="<?= View::url('/parent/fees?child_id=' . (int)$activeChild['id']) ?>" class="btn btn-outline-green btn-sm flex-sm-fill py-2 fw-semibold text-center d-inline-flex align-items-center justify-content-center">
                <i class="fa-solid fa-receipt me-1"></i> Full Statement &amp; Receipts
            </a>
        </div>
    </div>
</div>

<!-- Two-Column Section: Attendance Gauge & Academic Summary -->
<div class="row g-3 g-md-4 mb-3 mb-md-4">
    <!-- Attendance Summary Card -->
    <div class="col-lg-5">
        <div class="card border-0 shadow-sm rounded-4 bg-white h-100">
            <div class="card-header bg-white border-0 py-3 px-3 px-md-4 d-flex justify-content-between align-items-center">
                <h5 class="fw-bold mb-0 fs-6 fs-md-5" style="color: var(--eis-primary);">
                    <i class="fa-solid fa-clock-rotate-left me-2"></i>Attendance Overview
                </h5>
                <span class="badge bg-light text-muted border small"><?= $currentTerm ? View::e($currentTerm['name']) : 'Term 1' ?></span>
            </div>
            <div class="card-body p-3 p-md-4 pt-1">
                <div class="d-flex align-items-center justify-content-center py-2 py-md-3">
                    <div class="text-center">
                        <h2 class="display-6 display-md-5 fw-bold mb-0" style="color: <?= $rate >= 90 ? 'var(--eis-primary)' : ($rate >= 75 ? '#eab308' : '#ef4444') ?>;">
                            <?= $rate ?>%
                        </h2>
                        <span class="text-muted small fw-semibold">Term Attendance Rate</span>
                    </div>
                </div>

                <div class="progress mb-3 mb-md-4" style="height: 8px; border-radius: 10px;">
                    <div class="progress-bar" style="width: <?= $rate ?>%; background-color: var(--eis-primary);"></div>
                </div>

                <div class="row g-1 g-sm-2 text-center">
                    <div class="col-3">
                        <div class="p-1 p-sm-2 rounded-3 bg-light border">
                            <span class="text-muted d-block" style="font-size: 0.65rem;">TOTAL</span>
                            <span class="fw-bold text-dark fs-6"><?= (int)$attendanceSummary['total_days'] ?></span>
                        </div>
                    </div>
                    <div class="col-3">
                        <div class="p-1 p-sm-2 rounded-3 bg-success-subtle border border-success-subtle">
                            <span class="text-success d-block" style="font-size: 0.65rem;">PRESENT</span>
                            <span class="fw-bold text-success fs-6"><?= (int)$attendanceSummary['present_days'] ?></span>
                        </div>
                    </div>
                    <div class="col-3">
                        <div class="p-1 p-sm-2 rounded-3 bg-danger-subtle border border-danger-subtle">
                            <span class="text-danger d-block" style="font-size: 0.65rem;">ABSENT</span>
                            <span class="fw-bold text-danger fs-6"><?= (int)$attendanceSummary['absent_days'] ?></span>
                        </div>
                    </div>
                    <div class="col-3">
                        <div class="p-1 p-sm-2 rounded-3 bg-warning-subtle border border-warning-subtle">
                            <span class="text-warning-emphasis d-block" style="font-size: 0.65rem;">LATE</span>
                            <span class="fw-bold text-warning-emphasis fs-6"><?= (int)$attendanceSummary['late_days'] ?></span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Grades & Assessment Results -->
    <div class="col-lg-7">
        <div class="card border-0 shadow-sm rounded-4 bg-white h-100">
            <div class="card-header bg-white border-0 py-3 px-3 px-md-4 d-flex justify-content-between align-items-center">
                <h5 class="fw-bold mb-0 fs-6 fs-md-5" style="color: var(--eis-primary);">
                    <i class="fa-solid fa-graduation-cap me-2"></i>Recent Assessment Scores
                </h5>
                <a href="<?= View::url('/parent/academics/results?child_id=' . $activeChild['id']) ?>" class="btn btn-sm btn-link text-decoration-none small p-0" style="color: var(--eis-primary);">
                    All Results <i class="fa-solid fa-arrow-right ms-1"></i>
                </a>
            </div>
            <div class="card-body p-0">
                <?php if (empty($recentResults)): ?>
                    <div class="text-center py-4">
                        <i class="fa-solid fa-square-poll-vertical text-muted fa-2x mb-2"></i>
                        <p class="text-muted small">No assessment results recorded for this term yet.</p>
                    </div>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0" style="font-size: 0.8rem;">
                            <thead class="table-light" style="font-size: 0.72rem; text-transform: uppercase;">
                                <tr>
                                    <th class="ps-3 ps-md-4">Subject & Title</th>
                                    <th>Type</th>
                                    <th>Score</th>
                                    <th>Grade</th>
                                    <th class="pe-3 pe-md-4 text-end">Date</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($recentResults as $res): ?>
                                    <tr>
                                        <td class="ps-3 ps-md-4">
                                            <div class="fw-semibold text-dark"><?= View::e($res['subject_name']) ?></div>
                                            <small class="text-muted"><?= View::e($res['assessment_title']) ?></small>
                                        </td>
                                        <td>
                                            <span class="badge bg-light text-dark border" style="font-size: 0.68rem;">
                                                <?= View::e($res['assessment_type']) ?>
                                            </span>
                                        </td>
                                        <td>
                                            <strong><?= (float)$res['marks_obtained'] ?></strong> <small class="text-muted">/ <?= (float)$res['max_marks'] ?></small>
                                        </td>
                                        <td>
                                            <span class="badge px-2 py-1 <?= in_array($res['grade'], ['A*', 'A']) ? 'bg-success-subtle text-success border border-success-subtle' : (in_array($res['grade'], ['B', 'C']) ? 'bg-info-subtle text-info border border-info-subtle' : 'bg-warning-subtle text-warning border border-warning-subtle text-dark') ?>">
                                                <?= View::e($res['grade']) ?>
                                            </span>
                                        </td>
                                        <td class="pe-3 pe-md-4 text-end">
                                            <small class="text-muted"><?= date('d M', strtotime($res['assessment_date'])) ?></small>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<!-- Two-Column Section: Published Report Cards & Active Assignments -->
<div class="row g-3 g-md-4">
    <!-- Published Official Report Cards -->
    <div class="col-lg-6">
        <div class="card border-0 shadow-sm rounded-4 bg-white h-100">
            <div class="card-header bg-white border-0 py-3 px-3 px-md-4 d-flex justify-content-between align-items-center">
                <h5 class="fw-bold mb-0 fs-6 fs-md-5" style="color: var(--eis-primary);">
                    <i class="fa-solid fa-file-invoice me-2"></i>Official Term Report Cards
                </h5>
                <span class="badge bg-light text-muted border small"><?= count($publishedReportCards) ?></span>
            </div>
            <div class="card-body p-3 p-md-4 pt-2">
                <?php if (empty($publishedReportCards)): ?>
                    <div class="text-center py-4">
                        <i class="fa-solid fa-file-lines text-muted fa-2x mb-2"></i>
                        <p class="text-muted small mb-0">The official report card for this term is currently being finalized by the school administration and will be published shortly.</p>
                    </div>
                <?php else: ?>
                    <div class="d-flex flex-column gap-2 gap-md-3">
                        <?php foreach ($publishedReportCards as $prc): ?>
                            <div class="p-3 rounded-4 border bg-light shadow-none d-flex flex-column flex-sm-row align-items-start align-items-sm-center justify-content-between gap-2">
                                <div class="d-flex align-items-center gap-3">
                                    <div style="width: 38px; height: 38px; border-radius: 10px; background: var(--eis-primary-subtle); color: var(--eis-primary); display: flex; align-items: center; justify-content: center; font-size: 1.1rem; flex-shrink: 0;">
                                        <i class="fa-solid fa-certificate"></i>
                                    </div>
                                    <div>
                                        <h6 class="fw-bold text-dark mb-0 small fs-6-md"><?= View::e($prc['term_name']) ?> Report Card</h6>
                                        <small class="text-muted" style="font-size: 0.75rem;"><?= View::e($prc['year_name']) ?> &bull; <?= View::e($prc['class_name']) ?></small>
                                    </div>
                                </div>
                                <a href="<?= View::url('/parent/academics/report-card?child_id=' . $activeChild['id'] . '&card_id=' . $prc['id']) ?>" class="btn btn-sm btn-primary-eis py-1 px-3 w-100 w-sm-auto text-center">
                                    <i class="fa-solid fa-eye me-1"></i> View Card
                                </a>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Active Homework & Class Assignments -->
    <div class="col-lg-6">
        <div class="card border-0 shadow-sm rounded-4 bg-white h-100">
            <div class="card-header bg-white border-0 py-3 px-3 px-md-4 d-flex justify-content-between align-items-center">
                <h5 class="fw-bold mb-0 fs-6 fs-md-5" style="color: var(--eis-primary);">
                    <i class="fa-solid fa-book-open-reader me-2"></i>Class Homework & Tasks
                </h5>
                <a href="<?= View::url('/parent/academics/learning?child_id=' . $activeChild['id']) ?>" class="btn btn-sm btn-link text-decoration-none small p-0" style="color: var(--eis-primary);">
                    View All <i class="fa-solid fa-arrow-right ms-1"></i>
                </a>
            </div>
            <div class="card-body p-3 p-md-4 pt-2">
                <?php if (empty($activeAssignments)): ?>
                    <div class="text-center py-4">
                        <i class="fa-solid fa-check-double text-muted fa-2x mb-2"></i>
                        <p class="text-muted small mb-0">No active homework assignments for <?= View::e($activeChild['first_name']) ?>'s class at this time.</p>
                    </div>
                <?php else: ?>
                    <div class="d-flex flex-column gap-2 gap-md-3">
                        <?php foreach ($activeAssignments as $asg): ?>
                            <div class="p-3 rounded-4 border bg-light shadow-none">
                                <div class="d-flex justify-content-between align-items-start mb-1 gap-2">
                                    <h6 class="fw-bold text-dark mb-0 small"><?= View::e($asg['title']) ?></h6>
                                    <span class="badge bg-primary-subtle text-primary border border-primary-subtle flex-shrink-0" style="font-size: 0.68rem;">
                                        <?= View::e($asg['subject_name']) ?>
                                    </span>
                                </div>
                                <div class="d-flex align-items-center justify-content-between pt-2 border-top mt-2" style="font-size: 0.76rem;">
                                    <span class="text-muted">
                                        <i class="fa-regular fa-clock me-1 text-danger"></i>Due: <strong><?= date('d M Y', strtotime($asg['due_date'])) ?></strong>
                                    </span>
                                    <?php if (!empty($asg['attachment_path'])): ?>
                                        <a href="<?= View::asset($asg['attachment_path']) ?>" target="_blank" class="btn btn-sm btn-light border py-0 px-2" style="font-size: 0.72rem;">
                                            <i class="fa-solid fa-paperclip me-1 text-primary"></i> File
                                        </a>
                                    <?php endif; ?>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
