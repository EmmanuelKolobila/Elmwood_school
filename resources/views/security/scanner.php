<?php
use App\Helpers\View;
use App\Helpers\Auth;

$currentUser = $user ?? Auth::user();
$isReception = Auth::hasRole('receptionist');
?>

<style>
    /* Mobile-First Scanner Styles */
    .scanner-stat-card {
        border-radius: 14px;
        background: #ffffff;
        border: 1px solid var(--eis-border-subtle);
        box-shadow: 0 1px 4px rgba(0,0,0,0.04);
        padding: 0.85rem 0.75rem;
        text-align: center;
        transition: transform 0.15s ease;
    }
    .scanner-stat-card .stat-num {
        font-size: 1.5rem;
        font-weight: 800;
        line-height: 1.1;
    }
    @media (min-width: 768px) {
        .scanner-stat-card .stat-num {
            font-size: 1.9rem;
        }
    }

    /* Mobile Segmented View Control */
    .mobile-view-tabs {
        background: #ffffff;
        border: 1px solid var(--eis-border-subtle);
        border-radius: 12px;
        padding: 4px;
        box-shadow: 0 2px 6px rgba(0,0,0,0.04);
    }
    .mobile-tab-btn {
        border-radius: 8px;
        font-weight: 600;
        font-size: 0.82rem;
        padding: 8px 12px;
        border: none;
        color: #64748b;
        background: transparent;
        transition: all 0.2s ease;
    }
    .mobile-tab-btn.active {
        background: var(--eis-primary);
        color: #ffffff !important;
        box-shadow: 0 2px 6px rgba(93, 121, 54, 0.3);
    }

    /* Scanner Viewfinder Box */
    #scanner-wrapper {
        width: 100%;
        max-width: 480px;
        min-height: 260px;
        border-radius: 16px;
        background: #0f172a;
        position: relative;
        overflow: hidden;
        margin: 0 auto;
        box-shadow: 0 4px 16px rgba(0,0,0,0.15);
    }

    #qr-reader {
        width: 100% !important;
        border: none !important;
    }
    #qr-reader video {
        border-radius: 16px;
        object-fit: cover !important;
        width: 100% !important;
    }

    /* Animated Laser Reticle Line */
    .scanner-laser {
        position: absolute;
        left: 8%;
        right: 8%;
        height: 3px;
        background: linear-gradient(90deg, transparent, #22c55e, #10b981, transparent);
        box-shadow: 0 0 12px #22c55e;
        z-index: 10;
        animation: scanMove 2.2s ease-in-out infinite alternate;
        display: none;
    }
    @keyframes scanMove {
        0% { top: 12%; }
        100% { top: 88%; }
    }

    /* Touch-friendly code input */
    .manual-code-input {
        font-family: monospace;
        letter-spacing: 0.12em;
        text-transform: uppercase;
        font-weight: 700;
        font-size: 1.15rem;
    }

    /* Mobile Pickup Feed Cards */
    .mobile-feed-card {
        background: #ffffff;
        border: 1px solid var(--eis-border-subtle);
        border-radius: 12px;
        padding: 0.9rem;
        margin-bottom: 0.65rem;
        box-shadow: 0 1px 3px rgba(0,0,0,0.03);
    }
    .mobile-feed-card:active {
        background: #f8fafc;
    }

    /* Floating Result Action */
    .sticky-confirm-btn {
        position: sticky;
        bottom: 74px;
        z-index: 1020;
    }
    @media (min-width: 768px) {
        .sticky-confirm-btn {
            position: static;
        }
    }
</style>

<!-- Top Title & Quick Actions Bar -->
<div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
    <div>
        <h4 class="fw-bold mb-0 text-dark d-flex align-items-center gap-2">
            <span style="color: var(--eis-primary);"><i class="fa-solid <?= $isReception ? 'fa-bell-concierge' : 'fa-shield-halved' ?>"></i></span>
            <span class="fs-5 fs-sm-4"><?= $isReception ? 'Reception Desk' : 'Gate Scanner Terminal' ?></span>
        </h4>
        <small class="text-muted d-block" style="font-size: 0.78rem;">
            Live QR Verification &bull; Handover Clearance &bull; <?= date('D, d M Y') ?>
        </small>
    </div>
    <div class="d-flex align-items-center gap-2">
        <!-- Sound alert toggle -->
        <button id="btn-sec-sound" onclick="toggleSecurityArrivalSound()" class="btn btn-sm btn-outline-secondary shadow-sm py-1 px-2 px-sm-3 fw-semibold d-flex align-items-center gap-1" title="Toggle Sound Chime for Arrivals">
            <i id="sec-sound-icon" class="fa-solid fa-volume-xmark text-danger"></i>
            <span id="sec-sound-label" class="d-none d-sm-inline">Sound Alerts</span>
        </button>
        <!-- Audit log shortcut -->
        <a href="<?= View::url('/security/audit') ?>" class="btn btn-sm btn-light border py-1 px-2 px-sm-3 fw-semibold">
            <i class="fa-solid fa-clipboard-list text-muted me-1"></i> Logs
        </a>
    </div>
</div>

<!-- Quick Statistics Bar (Touch Cards) -->
<div class="row g-2 g-sm-3 mb-3">
    <!-- Stat 1: Total Expected -->
    <div class="col-6 col-md-3">
        <div class="scanner-stat-card">
            <span class="text-muted small fw-semibold d-block text-truncate">Total Expected</span>
            <div class="stat-num text-dark" id="stat-total"><?= (int)($stats['total'] ?? 0) ?></div>
        </div>
    </div>
    <!-- Stat 2: Approaching -->
    <div class="col-6 col-md-3">
        <div class="scanner-stat-card">
            <span class="text-muted small fw-semibold d-block text-truncate">Approaching</span>
            <div class="stat-num text-info" id="stat-approaching"><?= (int)($stats['approaching'] ?? 0) ?></div>
        </div>
    </div>
    <!-- Stat 3: On Campus / Gate -->
    <div class="col-6 col-md-3">
        <div class="scanner-stat-card">
            <span class="text-muted small fw-semibold d-block text-truncate">At Campus Gate</span>
            <div class="stat-num text-warning" id="stat-campus"><?= (int)($stats['on_campus'] ?? 0) ?></div>
        </div>
    </div>
    <!-- Stat 4: Handover Completed -->
    <div class="col-6 col-md-3">
        <div class="scanner-stat-card">
            <span class="text-muted small fw-semibold d-block text-truncate">Handed Over</span>
            <div class="stat-num text-success" id="stat-completed"><?= (int)($stats['completed'] ?? 0) ?></div>
        </div>
    </div>
</div>

<!-- Mobile Tab Segmented Switcher (< 992px) -->
<div class="d-flex d-lg-none mobile-view-tabs mb-3 gap-1">
    <button type="button" class="mobile-tab-btn active flex-fill text-center" id="tab-btn-scanner" onclick="switchMobileTab('view-scanner')">
        <i class="fa-solid fa-qrcode me-1"></i> Scanner
    </button>
    <button type="button" class="mobile-tab-btn flex-fill text-center" id="tab-btn-feed" onclick="switchMobileTab('view-feed')">
        <i class="fa-solid fa-list-check me-1"></i> Today's Queue
        <span class="badge bg-primary text-white rounded-pill ms-1" id="badge-queue-count"><?= count($dailyRequests ?? []) ?></span>
    </button>
    <button type="button" class="mobile-tab-btn flex-fill text-center <?= empty($approachingAlerts) ? 'd-none' : '' ?>" id="tab-btn-alerts" onclick="switchMobileTab('view-alerts')">
        <i class="fa-solid fa-satellite-dish fa-beat text-warning me-1"></i> Alerts
        <span class="badge bg-warning text-dark rounded-pill ms-1" id="badge-alerts-count"><?= count($approachingAlerts ?? []) ?></span>
    </button>
</div>

<!-- Live Approaching & Campus Gate Geofence Alerts (Phase 6) -->
<div id="approaching-alerts-card" class="card border-0 shadow-sm rounded-4 mb-3 overflow-hidden <?= empty($approachingAlerts) ? 'd-none' : '' ?>" style="border-left: 5px solid #f59e0b !important; background: #fffcf0;">
    <div class="card-body p-2 p-sm-3 px-sm-4">
        <div class="d-flex align-items-center justify-content-between mb-2">
            <div class="d-flex align-items-center gap-2 fw-bold text-warning-emphasis small">
                <i class="fa-solid fa-satellite-dish fa-beat text-warning"></i>
                <span style="letter-spacing: 0.05em;">CAMPUS GEOFENCE ARRIVALS</span>
            </div>
            <span class="badge bg-warning text-dark"><span id="approaching-count"><?= count($approachingAlerts ?? []) ?></span> Active</span>
        </div>
        <div id="approaching-alerts-container" class="row g-2">
            <?php if (!empty($approachingAlerts)): ?>
                <?php foreach ($approachingAlerts as $alert): ?>
                    <div class="col-12 col-md-6" id="alert-item-<?= $alert['id'] ?>">
                        <div class="p-2 p-sm-3 rounded-3 bg-white border shadow-sm d-flex align-items-center justify-content-between gap-2">
                            <div class="overflow-hidden">
                                <div class="d-flex align-items-center gap-1 gap-sm-2">
                                    <span class="fw-bold text-dark text-truncate" style="font-size: 0.9rem;"><?= View::e($alert['student_first_name'] . ' ' . $alert['student_last_name']) ?></span>
                                    <span class="badge bg-light text-dark border" style="font-size: 0.72rem;"><?= View::e($alert['class_nickname'] ?: $alert['class_name']) ?></span>
                                </div>
                                <small class="text-muted d-block text-truncate" style="font-size: 0.75rem;">
                                    Guardian: <?= View::e($alert['person_name'] ?: 'Parent') ?> &bull; 
                                    <strong class="<?= $alert['status'] === 'Parent on Campus' ? 'text-success' : 'text-primary' ?>">
                                        <?= !empty($alert['distance_meters']) ? (round((float)$alert['distance_meters']) . 'm away') : $alert['status'] ?>
                                    </strong>
                                </small>
                            </div>
                            <div class="d-flex align-items-center gap-1 flex-shrink-0">
                                <?php if ($alert['status'] !== 'Preparing Student for Handover'): ?>
                                    <button onclick="notifyPrepareStudent(<?= $alert['id'] ?>)" class="btn btn-sm btn-outline-warning py-1 px-2" title="Notify classroom teacher">
                                        <i class="fa-solid fa-bell"></i> <span class="d-none d-sm-inline">Prepare</span>
                                    </button>
                                <?php else: ?>
                                    <span class="badge bg-info-subtle text-info border">Preparing</span>
                                <?php endif; ?>
                                <button onclick="quickVerifyCode('<?= View::e($alert['request_code']) ?>')" class="btn btn-sm btn-success py-1 px-2">
                                    <i class="fa-solid fa-qrcode me-1"></i> Scan
                                </button>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
</div>

<div class="row g-3 g-lg-4">
    <!-- Left Column: Camera Scanner & Manual Input -->
    <div class="col-lg-6" id="section-scanner">
        <div class="card border-0 shadow-sm rounded-4 bg-white overflow-hidden mb-3">
            <div class="card-header bg-white border-0 py-3 px-3 px-sm-4 d-flex justify-content-between align-items-center">
                <div>
                    <h6 class="fw-bold mb-0 text-dark" style="color: var(--eis-primary);">
                        <i class="fa-solid fa-camera me-1 me-sm-2 text-success"></i>Gate Camera Scanner
                    </h6>
                    <small class="text-muted d-block" style="font-size: 0.76rem;">Scan parent's phone QR pass or printed token</small>
                </div>
                <div class="d-flex align-items-center gap-1">
                    <button id="btn-toggle-cam" class="btn btn-sm btn-outline-success fw-bold py-1 px-2 px-sm-3">
                        <i class="fa-solid fa-play me-1"></i> Start Camera
                    </button>
                </div>
            </div>

            <div class="card-body p-2 p-sm-3 p-md-4 text-center">
                <!-- Camera Viewfinder Area -->
                <div id="scanner-wrapper" class="d-flex align-items-center justify-content-center">
                    <div id="qr-reader"></div>
                    <div class="scanner-laser" id="scanner-laser-bar"></div>
                    <div id="camera-placeholder" class="text-center text-white-50 p-4">
                        <i class="fa-solid fa-video fa-3x mb-2 text-secondary opacity-75"></i>
                        <h6 class="text-white fw-bold">Camera Standby</h6>
                        <small class="d-block text-white-50 mb-3" style="font-size: 0.8rem;">Tap below to activate your phone's back camera</small>
                        <button onclick="startScanner()" class="btn btn-success px-4 py-2 rounded-pill fw-bold shadow">
                            <i class="fa-solid fa-camera me-1"></i> Activate Camera
                        </button>
                    </div>
                </div>

                <!-- Camera switch & controls (visible when running) -->
                <div id="camera-controls" class="mt-2 d-none">
                    <div class="d-flex justify-content-center align-items-center gap-2 flex-wrap">
                        <button id="btn-flip-cam" onclick="flipCamera()" class="btn btn-sm btn-outline-secondary py-1 px-2" title="Flip Camera">
                            <i class="fa-solid fa-camera-rotate me-1"></i> Flip Camera
                        </button>
                        <select id="camera-select" class="form-select form-select-sm w-auto d-none d-sm-inline-block">
                            <option value="">Select Camera...</option>
                        </select>
                        <button onclick="stopScanner()" class="btn btn-sm btn-outline-danger py-1 px-2">
                            <i class="fa-solid fa-stop me-1"></i> Stop Camera
                        </button>
                    </div>
                </div>

                <div class="d-flex align-items-center my-3">
                    <hr class="flex-grow-1 my-0 text-muted">
                    <span class="px-2 text-muted fw-bold text-uppercase" style="font-size: 0.72rem;">OR ENTER PASS CODE</span>
                    <hr class="flex-grow-1 my-0 text-muted">
                </div>

                <!-- Manual Pass Code Entry -->
                <form id="form-manual-verify" onsubmit="event.preventDefault(); verifyManualCode();">
                    <div class="input-group input-group-lg shadow-sm">
                        <span class="input-group-text bg-light text-muted px-2 px-sm-3"><i class="fa-solid fa-keyboard"></i></span>
                        <input type="text" id="manual-token" class="form-control manual-code-input text-center text-sm-start" placeholder="e.g. EIS-PK-XXXX or 6-digit code" autocomplete="off" autocapitalize="characters" required>
                        <button type="button" class="btn btn-light border text-muted px-2" onclick="document.getElementById('manual-token').value=''; document.getElementById('manual-token').focus();" title="Clear">
                            <i class="fa-solid fa-xmark"></i>
                        </button>
                        <button type="submit" class="btn btn-primary-eis px-3 px-sm-4">
                            <i class="fa-solid fa-magnifying-glass me-1"></i> Verify
                        </button>
                    </div>
                    <div class="form-text small text-start mt-1" style="font-size: 0.75rem;">
                        Parent pickup pass code, delegate passcode, or request ID.
                    </div>
                </form>
            </div>
        </div>

        <!-- Security Protocol Card (Accordion/Collapsible on Mobile) -->
        <div class="card border-0 shadow-sm rounded-4 bg-white p-3 mb-3">
            <div class="d-flex justify-content-between align-items-center cursor-pointer" data-bs-toggle="collapse" data-bs-target="#protocol-collapse">
                <span class="fw-bold small text-dark d-flex align-items-center gap-2">
                    <i class="fa-solid fa-circle-info text-success"></i> Handover Protocol Checklist
                </span>
                <i class="fa-solid fa-chevron-down text-muted small"></i>
            </div>
            <div class="collapse show mt-2" id="protocol-collapse">
                <ol class="small text-muted mb-0 ps-3" style="font-size: 0.8rem; line-height: 1.5;">
                    <li class="mb-1">Scan digital QR pass from guardian's phone.</li>
                    <li class="mb-1"><strong>Cross-check photo identification</strong> against guardian profile on screen.</li>
                    <li class="mb-1">Verify child's class and department match the order.</li>
                    <li>Click <strong>"Confirm Student Handover"</strong> to record release.</li>
                </ol>
            </div>
        </div>
    </div>

    <!-- Right Column: Verification Result & Today's Feed -->
    <div class="col-lg-6" id="section-feed">
        <!-- Verification Result Card (Dynamic) -->
        <div id="verification-card" class="card border-0 shadow rounded-4 bg-white mb-3 overflow-hidden d-none">
            <!-- Header Status Banner -->
            <div id="result-banner" class="p-3 text-white d-flex justify-content-between align-items-center">
                <div class="d-flex align-items-center gap-2">
                    <i id="result-icon" class="fa-solid fa-shield-check fs-4"></i>
                    <div>
                        <h6 id="result-status-title" class="fw-bold mb-0 text-uppercase">PASS STATUS</h6>
                        <small id="result-message" class="opacity-90 d-block" style="font-size: 0.8rem;">Message details here</small>
                    </div>
                </div>
                <button type="button" class="btn-close btn-close-white" onclick="resetVerification()"></button>
            </div>

            <!-- Profile Comparison Body -->
            <div class="card-body p-3 p-sm-4">
                <div class="row g-2 g-sm-3">
                    <!-- Child Profile -->
                    <div class="col-12 col-sm-6">
                        <div class="p-2 p-sm-3 rounded-3 border bg-light h-100">
                            <span class="badge bg-secondary text-white mb-2" style="font-size: 0.68rem;">STUDENT TO RELEASE</span>
                            <div class="d-flex align-items-center gap-2 gap-sm-3 mb-2">
                                <div id="res-student-avatar" style="width: 52px; height: 52px; border-radius: 12px; background: var(--eis-primary); color: white; display: flex; align-items: center; justify-content: center; font-size: 1.3rem; font-weight: bold; flex-shrink: 0; overflow: hidden;">
                                    S
                                </div>
                                <div class="overflow-hidden">
                                    <h6 id="res-student-name" class="fw-bold mb-0 text-dark text-truncate" style="font-size: 0.95rem;">Student Name</h6>
                                    <small id="res-student-code" class="text-muted d-block" style="font-size: 0.78rem;">EIS/2026/001</small>
                                </div>
                            </div>
                            <div class="small text-muted" style="font-size: 0.8rem;">
                                <div>Class: <strong id="res-student-class" class="text-dark">Year 1 Cedar</strong></div>
                                <div>Department: <span id="res-student-dept">Primary</span></div>
                            </div>
                        </div>
                    </div>

                    <!-- Pickup Guardian Profile -->
                    <div class="col-12 col-sm-6">
                        <div class="p-2 p-sm-3 rounded-3 border h-100" style="background: #fafaea; border-color: var(--eis-primary) !important;">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <span class="badge bg-success text-white" style="font-size: 0.68rem;">AUTHORISED GUARDIAN</span>
                                <a id="res-person-call-btn" href="#" class="btn btn-xs btn-outline-success py-0 px-2 small d-none" style="font-size: 0.72rem;">
                                    <i class="fa-solid fa-phone me-1"></i> Call
                                </a>
                            </div>
                            <div class="d-flex align-items-center gap-2 gap-sm-3 mb-2">
                                <div id="res-person-avatar" style="width: 52px; height: 52px; border-radius: 12px; background: #2c3e50; color: white; display: flex; align-items: center; justify-content: center; font-size: 1.3rem; font-weight: bold; flex-shrink: 0; overflow: hidden;">
                                    G
                                </div>
                                <div class="overflow-hidden">
                                    <h6 id="res-person-name" class="fw-bold mb-0 text-dark text-truncate" style="font-size: 0.95rem;">Guardian Name</h6>
                                    <small id="res-person-relation" class="badge bg-light text-dark border" style="font-size: 0.72rem;">Relation</small>
                                </div>
                            </div>
                            <div class="small text-muted" style="font-size: 0.8rem;">
                                <div>Phone: <strong id="res-person-phone" class="text-dark">+256 700 000 000</strong></div>
                                <div>ID Ref: <span id="res-person-id">National ID</span></div>
                                <div id="res-passcode-box" class="mt-1 d-none">
                                    <span class="badge bg-warning text-dark font-monospace py-1 px-2" style="font-size: 0.8rem;">
                                        <i class="fa-solid fa-key me-1"></i> Passcode: <span id="res-passcode-val"></span>
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Notes from Parent / Request -->
                <div id="res-notes-wrapper" class="alert alert-info border-0 rounded-3 small mt-2 mb-0 d-none" style="font-size: 0.8rem;">
                    <i class="fa-solid fa-note-sticky me-1"></i> <span id="res-notes-text">Parent notes</span>
                </div>

                <!-- Handover Action Confirmation Form -->
                <div id="handover-action-box" class="mt-3 pt-3 border-top">
                    <div class="mb-2">
                        <label class="form-label small fw-semibold text-muted mb-1">Gate Officer Notes (Optional)</label>
                        <input type="text" id="handover-notes" class="form-control form-control-sm" placeholder="e.g. Photo ID verified, student released safely">
                        <!-- Quick comment pills on mobile -->
                        <div class="d-flex gap-1 flex-wrap mt-1">
                            <button type="button" class="btn btn-xs btn-light border py-0 px-2 text-muted" style="font-size: 0.7rem;" onclick="document.getElementById('handover-notes').value='Photo ID checked & confirmed';">ID Verified</button>
                            <button type="button" class="btn btn-xs btn-light border py-0 px-2 text-muted" style="font-size: 0.7rem;" onclick="document.getElementById('handover-notes').value='Parent picked up in vehicle';">Car Pickup</button>
                            <button type="button" class="btn btn-xs btn-light border py-0 px-2 text-muted" style="font-size: 0.7rem;" onclick="document.getElementById('handover-notes').value='Delegate passcode matched';">Passcode OK</button>
                        </div>
                    </div>
                    <div class="d-flex gap-2 mt-3">
                        <button id="btn-confirm-handover" onclick="confirmHandover()" class="btn btn-success btn-lg flex-grow-1 fw-bold shadow py-2 py-sm-3" style="font-size: 1.05rem;">
                            <i class="fa-solid fa-shield-check me-2"></i> Confirm Handover
                        </button>
                        <button onclick="resetVerification()" class="btn btn-light border px-3">
                            <i class="fa-solid fa-rotate-left"></i>
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Today's Live Pickup Feed Card -->
        <div class="card border-0 shadow-sm rounded-4 bg-white overflow-hidden mb-4">
            <div class="card-header bg-white border-0 py-3 px-3 px-sm-4 d-flex justify-content-between align-items-center">
                <div>
                    <h6 class="fw-bold mb-0 text-dark" style="color: var(--eis-primary);">
                        <i class="fa-solid fa-list-check me-2 text-success"></i>Today's Pickup Monitor Feed
                    </h6>
                    <small class="text-muted" style="font-size: 0.76rem;">Real-time student arrivals &amp; handovers</small>
                </div>
                <div class="d-flex align-items-center gap-1">
                    <button onclick="refreshLiveFeed()" class="btn btn-sm btn-light border py-1 px-2" title="Refresh Live Queue">
                        <i class="fa-solid fa-arrows-rotate"></i>
                    </button>
                </div>
            </div>

            <!-- Feed Search on Mobile -->
            <div class="px-3 pb-2">
                <div class="input-group input-group-sm">
                    <span class="input-group-text bg-light text-muted border-end-0"><i class="fa-solid fa-magnifying-glass"></i></span>
                    <input type="text" id="feed-search-input" onkeyup="filterQueueCards()" class="form-control border-start-0" placeholder="Filter student or guardian name...">
                </div>
            </div>

            <div class="card-body p-0">
                <!-- Mobile Card List View (< 768px) -->
                <div class="d-block d-md-none p-2" id="feed-mobile-list" style="max-height: 480px; overflow-y: auto;">
                    <?php if (empty($dailyRequests)): ?>
                        <div class="text-center py-4 text-muted small">
                            <i class="fa-solid fa-clipboard-list fa-2x mb-2 text-muted opacity-50"></i>
                            <p class="mb-0">No student pickups registered for today yet.</p>
                        </div>
                    <?php else: ?>
                        <?php foreach ($dailyRequests as $req): ?>
                            <?php 
                                $stuName = $req['student_first_name'] . ' ' . $req['student_last_name'];
                                $guardianName = $req['person_name'] ?: ($req['parent_first_name'] . ' ' . $req['parent_last_name']);
                                $isCompleted = ($req['status'] === 'Student Handover Completed');
                            ?>
                            <div class="mobile-feed-card queue-item-card" data-search="<?= strtolower(View::e($stuName . ' ' . $guardianName)) ?>">
                                <div class="d-flex justify-content-between align-items-start gap-2 mb-2">
                                    <div>
                                        <div class="fw-bold text-dark" style="font-size: 0.95rem;"><?= View::e($stuName) ?></div>
                                        <small class="badge bg-light text-dark border" style="font-size: 0.72rem;"><?= View::e($req['class_nickname'] ?: $req['class_name']) ?></small>
                                        <small class="text-muted ms-1" style="font-size: 0.72rem;"><?= View::e($req['student_code']) ?></small>
                                    </div>
                                    <div>
                                        <?php if ($req['status'] === 'Student Handover Completed'): ?>
                                            <span class="badge bg-success-subtle text-success border border-success-subtle" style="font-size: 0.7rem;">Completed</span>
                                        <?php elseif ($req['status'] === 'Parent on Campus'): ?>
                                            <span class="badge bg-warning text-dark" style="font-size: 0.7rem;">At Gate</span>
                                        <?php elseif ($req['status'] === 'Parent Approaching Campus'): ?>
                                            <span class="badge bg-info-subtle text-info border" style="font-size: 0.7rem;">Approaching</span>
                                        <?php elseif ($req['status'] === 'Preparing Student for Handover'): ?>
                                            <span class="badge bg-info text-dark" style="font-size: 0.7rem;">Preparing</span>
                                        <?php else: ?>
                                            <span class="badge bg-light text-muted border" style="font-size: 0.7rem;"><?= View::e($req['status']) ?></span>
                                        <?php endif; ?>
                                    </div>
                                </div>
                                <div class="d-flex justify-content-between align-items-center pt-1 border-top" style="font-size: 0.8rem;">
                                    <div class="text-muted text-truncate me-2">
                                        <i class="fa-solid fa-user me-1 text-secondary"></i> <?= View::e($guardianName) ?>
                                        <small>(<?= View::e($req['person_relation'] ?: 'Parent') ?>)</small>
                                    </div>
                                    <div>
                                        <?php if (!$isCompleted && $req['status'] !== 'Pickup Cancelled'): ?>
                                            <button onclick="quickVerifyCode('<?= View::e($req['request_code']) ?>')" class="btn btn-sm btn-success py-1 px-2 fw-semibold">
                                                <i class="fa-solid fa-qrcode me-1"></i> Scan
                                            </button>
                                        <?php else: ?>
                                            <i class="fa-solid fa-circle-check text-success fs-5"></i>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>

                <!-- Desktop Table View (>= 768px) -->
                <div class="table-responsive d-none d-md-block" style="max-height: 480px; overflow-y: auto;">
                    <table class="table table-hover align-middle mb-0" style="font-size: 0.88rem;">
                        <thead class="table-light sticky-top" style="font-size: 0.75rem; text-transform: uppercase;">
                            <tr>
                                <th class="ps-3 ps-sm-4">Student</th>
                                <th>Class</th>
                                <th>Guardian</th>
                                <th>Status</th>
                                <th class="text-end pe-3 pe-sm-4">Action</th>
                            </tr>
                        </thead>
                        <tbody id="feed-tbody">
                            <?php if (empty($dailyRequests)): ?>
                                <tr>
                                    <td colspan="5" class="text-center py-4 text-muted">
                                        No student pickups registered for today yet.
                                    </td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($dailyRequests as $req): ?>
                                    <tr>
                                        <td class="ps-3 ps-sm-4">
                                            <div class="fw-bold text-dark"><?= View::e($req['student_first_name'] . ' ' . $req['student_last_name']) ?></div>
                                            <small class="text-muted"><?= View::e($req['student_code']) ?></small>
                                        </td>
                                        <td>
                                            <span class="badge bg-light text-dark border"><?= View::e($req['class_nickname'] ?: $req['class_name']) ?></span>
                                        </td>
                                        <td>
                                            <div class="fw-semibold text-dark"><?= View::e($req['person_name'] ?: ($req['parent_first_name'] . ' ' . $req['parent_last_name'])) ?></div>
                                            <small class="text-muted"><?= View::e($req['person_relation'] ?: 'Parent') ?></small>
                                        </td>
                                        <td>
                                            <?php if ($req['status'] === 'Student Handover Completed'): ?>
                                                <span class="badge bg-success-subtle text-success border border-success-subtle">Completed</span>
                                            <?php elseif ($req['status'] === 'Parent on Campus'): ?>
                                                <span class="badge bg-warning text-dark">At Gate</span>
                                            <?php elseif ($req['status'] === 'Parent Approaching Campus'): ?>
                                                <span class="badge bg-info-subtle text-info border">Approaching</span>
                                            <?php else: ?>
                                                <span class="badge bg-light text-muted border"><?= View::e($req['status']) ?></span>
                                            <?php endif; ?>
                                        </td>
                                        <td class="text-end pe-3 pe-sm-4">
                                            <?php if ($req['status'] !== 'Student Handover Completed' && $req['status'] !== 'Pickup Cancelled'): ?>
                                                <button onclick="quickVerifyCode('<?= View::e($req['request_code']) ?>')" class="btn btn-sm btn-outline-success">
                                                    <i class="fa-solid fa-qrcode me-1"></i> Scan
                                                </button>
                                            <?php else: ?>
                                                <i class="fa-solid fa-circle-check text-success"></i>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Web Audio API Chime Synth & Mobile Terminal Logic -->
<script>
    var currentQrAuthId = null;
    var currentRequestId = null;
    var html5QrCode = null;
    var isCameraActive = false;
    var currentCameraIndex = 0;
    var availableCameras = [];

    // Filter queue cards on mobile
    function filterQueueCards() {
        var query = (document.getElementById('feed-search-input')?.value || '').toLowerCase().trim();
        var cards = document.querySelectorAll('.queue-item-card');
        cards.forEach(function(card) {
            var searchData = card.getAttribute('data-search') || '';
            if (!query || searchData.includes(query)) {
                card.style.display = '';
            } else {
                card.style.display = 'none';
            }
        });
    }

    // Mobile Tab Switching
    function switchMobileTab(view) {
        var tabScanner = document.getElementById('tab-btn-scanner');
        var tabFeed = document.getElementById('tab-btn-feed');
        var tabAlerts = document.getElementById('tab-btn-alerts');
        var secScanner = document.getElementById('section-scanner');
        var secFeed = document.getElementById('section-feed');
        var secAlerts = document.getElementById('approaching-alerts-card');

        // Reset active tabs
        if (tabScanner) tabScanner.classList.remove('active');
        if (tabFeed) tabFeed.classList.remove('active');
        if (tabAlerts) tabAlerts.classList.remove('active');

        if (view === 'view-scanner') {
            if (tabScanner) tabScanner.classList.add('active');
            if (secScanner) secScanner.style.display = '';
            if (secFeed) secFeed.style.display = '';
            window.scrollTo({ top: 0, behavior: 'smooth' });
        } else if (view === 'view-feed') {
            if (tabFeed) tabFeed.classList.add('active');
            if (secFeed) {
                secFeed.scrollIntoView({ behavior: 'smooth', block: 'start' });
            }
        } else if (view === 'view-alerts') {
            if (tabAlerts) tabAlerts.classList.add('active');
            if (secAlerts) {
                secAlerts.scrollIntoView({ behavior: 'smooth', block: 'start' });
            }
        }
    }
    window.switchMobileTab = switchMobileTab;

    // Quick focus manual input from bottom bar
    window.focusManualInput = function() {
        switchMobileTab('view-scanner');
        var inp = document.getElementById('manual-token');
        if (inp) {
            inp.scrollIntoView({ behavior: 'smooth', block: 'center' });
            setTimeout(function() { inp.focus(); }, 300);
        }
    };

    // Quick activate camera from bottom bar
    window.activateMobileCameraModal = function() {
        switchMobileTab('view-scanner');
        window.scrollTo({ top: 0, behavior: 'smooth' });
        if (!isCameraActive) {
            startScanner();
        }
    };

    // Audio chime synthesis for verification feedback
    function playBeep(success) {
        // Haptic feedback on phone
        if (window.navigator && window.navigator.vibrate) {
            if (success) {
                window.navigator.vibrate([80, 40, 80]);
            } else {
                window.navigator.vibrate([200, 100, 200]);
            }
        }

        try {
            var audioCtx = new (window.AudioContext || window.webkitAudioContext)();
            var osc = audioCtx.createOscillator();
            var gain = audioCtx.createGain();
            osc.connect(gain);
            gain.connect(audioCtx.destination);

            if (success) {
                osc.type = 'sine';
                osc.frequency.setValueAtTime(880, audioCtx.currentTime); // A5
                gain.gain.setValueAtTime(0.3, audioCtx.currentTime);
                osc.start();
                osc.stop(audioCtx.currentTime + 0.15);

                setTimeout(function() {
                    var osc2 = audioCtx.createOscillator();
                    var gain2 = audioCtx.createGain();
                    osc2.connect(gain2);
                    gain2.connect(audioCtx.destination);
                    osc2.frequency.setValueAtTime(1174.66, audioCtx.currentTime); // D6
                    gain2.gain.setValueAtTime(0.3, audioCtx.currentTime);
                    osc2.start();
                    osc2.stop(audioCtx.currentTime + 0.25);
                }, 160);
            } else {
                osc.type = 'sawtooth';
                osc.frequency.setValueAtTime(180, audioCtx.currentTime);
                gain.gain.setValueAtTime(0.4, audioCtx.currentTime);
                osc.start();
                osc.stop(audioCtx.currentTime + 0.4);
            }
        } catch (e) {}
    }

    // Flip Camera button for smartphones
    function flipCamera() {
        if (!availableCameras || availableCameras.length < 2) {
            alert('Only one camera is detected on this device.');
            return;
        }
        currentCameraIndex = (currentCameraIndex + 1) % availableCameras.length;
        var nextCamId = availableCameras[currentCameraIndex].id;
        var selectEl = document.getElementById('camera-select');
        if (selectEl) selectEl.value = nextCamId;

        if (html5QrCode && isCameraActive) {
            html5QrCode.stop().then(function() {
                startScanningWithCameraId(nextCamId);
            });
        }
    }

    // Camera scanner toggle
    document.getElementById('btn-toggle-cam').addEventListener('click', function() {
        if (isCameraActive) {
            stopScanner();
        } else {
            startScanner();
        }
    });

    function startScanner() {
        if (typeof Html5Qrcode === 'undefined') {
            alert('Scanner library is loading. Please try again in a few seconds or enter code manually.');
            return;
        }

        document.getElementById('camera-placeholder').classList.add('d-none');
        document.getElementById('scanner-laser-bar').style.display = 'block';
        html5QrCode = new Html5Qrcode("qr-reader");

        Html5Qrcode.getCameras().then(function(cameras) {
            if (cameras && cameras.length) {
                availableCameras = cameras;
                var selectEl = document.getElementById('camera-select');
                selectEl.innerHTML = '';
                cameras.forEach(function(cam, idx) {
                    var opt = document.createElement('option');
                    opt.value = cam.id;
                    opt.text = cam.label || ('Camera ' + (idx + 1));
                    selectEl.appendChild(opt);
                });
                document.getElementById('camera-controls').classList.remove('d-none');

                // Default to rear / back camera on phone
                var selectedCamId = cameras[0].id;
                currentCameraIndex = 0;
                for (var i = 0; i < cameras.length; i++) {
                    var lbl = cameras[i].label.toLowerCase();
                    if (lbl.includes('back') || lbl.includes('rear') || lbl.includes('environment')) {
                        selectedCamId = cameras[i].id;
                        currentCameraIndex = i;
                        selectEl.value = selectedCamId;
                        break;
                    }
                }

                startScanningWithCameraId(selectedCamId);
            } else {
                alert('No camera found on this device. Please use manual pass code entry.');
                stopScanner();
            }
        }).catch(function(err) {
            alert('Camera permission denied or camera not accessible on this device.');
            stopScanner();
        });
    }

    function startScanningWithCameraId(camId) {
        var qrBoxSize = function(viewfinderWidth, viewfinderHeight) {
            var minEdge = Math.min(viewfinderWidth, viewfinderHeight);
            return {
                width: Math.floor(minEdge * 0.78),
                height: Math.floor(minEdge * 0.78)
            };
        };

        html5QrCode.start(
            camId,
            {
                fps: 15,
                qrbox: qrBoxSize,
                aspectRatio: 1.0
            },
            function(decodedText, decodedResult) {
                handleScannedToken(decodedText);
            },
            function(errorMessage) {
                // ignore per-frame detection failures
            }
        ).then(function() {
            isCameraActive = true;
            document.getElementById('btn-toggle-cam').innerHTML = '<i class="fa-solid fa-stop me-1"></i> Stop Camera';
            document.getElementById('btn-toggle-cam').className = 'btn btn-sm btn-outline-danger fw-bold py-1 px-2 px-sm-3';
        }).catch(function(err) {
            alert('Unable to access camera: ' + err);
            stopScanner();
        });
    }

    function stopScanner() {
        if (html5QrCode && isCameraActive) {
            html5QrCode.stop().then(function() {
                html5QrCode.clear();
                isCameraActive = false;
                document.getElementById('camera-placeholder').classList.remove('d-none');
                document.getElementById('camera-controls').classList.add('d-none');
                document.getElementById('scanner-laser-bar').style.display = 'none';
                document.getElementById('btn-toggle-cam').innerHTML = '<i class="fa-solid fa-play me-1"></i> Start Camera';
                document.getElementById('btn-toggle-cam').className = 'btn btn-sm btn-outline-success fw-bold py-1 px-2 px-sm-3';
            }).catch(function(err) {
                console.error(err);
            });
        }
    }

    // Process Token Scanned via Camera
    function handleScannedToken(token) {
        verifyTokenEndpoint(token);
    }

    // Process Token Entered Manually
    function verifyManualCode() {
        var input = document.getElementById('manual-token');
        var val = input.value.trim();
        if (!val) return;
        verifyTokenEndpoint(val);
    }

    // Shortcut from Live Feed
    function quickVerifyCode(code) {
        verifyTokenEndpoint(code);
    }

    // Common Verification Endpoint Caller
    function verifyTokenEndpoint(token) {
        var verifyUrl = "<?= View::url('/security/scanner/verify') ?>";
        var csrfVal = window.CSRF_TOKEN || document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';

        fetch(verifyUrl, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': csrfVal,
                'X-Requested-With': 'XMLHttpRequest'
            },
            body: JSON.stringify({ token: token, csrf_token: csrfVal })
        })
        .then(function(res) { return res.json(); })
        .then(function(data) {
            displayVerificationResult(data);
        })
        .catch(function(err) {
            alert('Network error verifying code. Please check connection.');
            console.error(err);
        });
    }

    // Render result on screen
    function displayVerificationResult(data) {
        var card = document.getElementById('verification-card');
        var banner = document.getElementById('result-banner');
        var icon = document.getElementById('result-icon');
        var statusTitle = document.getElementById('result-status-title');
        var message = document.getElementById('result-message');
        var actionBox = document.getElementById('handover-action-box');

        card.classList.remove('d-none');
        message.innerText = data.message;
        statusTitle.innerText = data.status.toUpperCase();

        var rec = data.record;

        if (data.status === 'Valid') {
            playBeep(true);
            banner.style.background = '#10b981';
            icon.className = 'fa-solid fa-circle-check fs-4';
            actionBox.classList.remove('d-none');
            currentQrAuthId = rec ? (rec.id || rec.qr_auth_id || null) : null;
            currentRequestId = rec ? (rec.request_id || rec.id || null) : null;
        } else if (data.status === 'Already Used') {
            playBeep(false);
            banner.style.background = '#f59e0b';
            icon.className = 'fa-solid fa-clock-rotate-left fs-4';
            actionBox.classList.add('d-none');
            currentQrAuthId = null;
            currentRequestId = null;
        } else {
            playBeep(false);
            banner.style.background = '#ef4444';
            icon.className = 'fa-solid fa-circle-exclamation fs-4';
            actionBox.classList.add('d-none');
            currentQrAuthId = null;
            currentRequestId = null;
        }

        if (rec) {
            // Student details
            document.getElementById('res-student-name').innerText = rec.student_first_name + ' ' + rec.student_last_name;
            document.getElementById('res-student-code').innerText = rec.student_code;
            document.getElementById('res-student-class').innerText = rec.class_name + (rec.class_nickname ? ' (' + rec.class_nickname + ')' : '');
            document.getElementById('res-student-dept').innerText = rec.department_name;

            // Student photo or initial
            var stuAvatar = document.getElementById('res-student-avatar');
            if (rec.student_photo) {
                stuAvatar.innerHTML = '<img src="' + rec.student_photo + '" class="w-100 h-100 object-fit-cover rounded-3">';
            } else {
                stuAvatar.innerHTML = rec.student_first_name.charAt(0);
            }

            // Guardian details
            var guardianName = rec.person_name || (rec.parent_first_name + ' ' + rec.parent_last_name + ' (Parent)');
            document.getElementById('res-person-name').innerText = guardianName;
            document.getElementById('res-person-relation').innerText = rec.person_relation || 'Parent';
            var phoneVal = rec.person_phone || rec.parent_phone || 'N/A';
            document.getElementById('res-person-phone').innerText = phoneVal;
            
            // Call button
            var callBtn = document.getElementById('res-person-call-btn');
            if (phoneVal && phoneVal !== 'N/A') {
                callBtn.href = 'tel:' + phoneVal.replace(/[^0-9+]/g, '');
                callBtn.classList.remove('d-none');
            } else {
                callBtn.classList.add('d-none');
            }

            document.getElementById('res-person-id').innerText = (rec.person_id_type || 'ID') + ': ' + (rec.person_id_number || 'Parent on Record');

            // Passcode badge if delegate pass
            var passBox = document.getElementById('res-passcode-box');
            if (passBox) {
                if (rec.pickup_password) {
                    passBox.classList.remove('d-none');
                    document.getElementById('res-passcode-val').innerText = rec.pickup_password;
                } else {
                    passBox.classList.add('d-none');
                }
            }

            // Guardian photo or initial
            var perAvatar = document.getElementById('res-person-avatar');
            var guardianPhoto = rec.person_photo || rec.parent_avatar;
            if (guardianPhoto) {
                perAvatar.innerHTML = '<img src="' + guardianPhoto + '" class="w-100 h-100 object-fit-cover rounded-3">';
            } else {
                perAvatar.innerHTML = guardianName.charAt(0);
            }

            // Notes
            var notesWrap = document.getElementById('res-notes-wrapper');
            if (rec.request_notes) {
                notesWrap.classList.remove('d-none');
                document.getElementById('res-notes-text').innerText = rec.request_notes;
            } else {
                notesWrap.classList.add('d-none');
            }
        }

        // Scroll to result on mobile
        card.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
    }

    // Confirm handover action
    function confirmHandover() {
        if (!currentQrAuthId && !currentRequestId) {
            alert('No active valid pass selected.');
            return;
        }

        var btn = document.getElementById('btn-confirm-handover');
        btn.disabled = true;
        btn.innerHTML = '<i class="fa-solid fa-spinner fa-spin me-2"></i> Confirming Handover...';

        var handoverUrl = "<?= View::url('/security/scanner/confirm') ?>";
        var notes = document.getElementById('handover-notes').value.trim();

        var csrfVal = window.CSRF_TOKEN || document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
        fetch(handoverUrl, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': csrfVal,
                'X-Requested-With': 'XMLHttpRequest'
            },
            body: JSON.stringify({
                qr_auth_id: currentQrAuthId || 0,
                request_id: currentRequestId || 0,
                notes: notes,
                csrf_token: csrfVal
            })
        })
        .then(function(res) { return res.json(); })
        .then(function(res) {
            if (res.success) {
                playBeep(true);
                alert('SUCCESS: Student handover logged and verified!');
                resetVerification();
                refreshLiveFeed();
            } else {
                playBeep(false);
                alert('ERROR: ' + res.message);
                btn.disabled = false;
                btn.innerHTML = '<i class="fa-solid fa-shield-check me-2"></i> Confirm Handover';
            }
        })
        .catch(function(err) {
            alert('Network error completing handover.');
            btn.disabled = false;
            btn.innerHTML = '<i class="fa-solid fa-shield-check me-2"></i> Confirm Handover';
        });
    }

    function resetVerification() {
        document.getElementById('verification-card').classList.add('d-none');
        document.getElementById('manual-token').value = '';
        document.getElementById('handover-notes').value = '';
        currentQrAuthId = null;
        currentRequestId = null;
    }

    // Notify classroom teacher to prepare student for handover
    function notifyPrepareStudent(reqId) {
        var url = "<?= View::url('/security/scanner/prepare') ?>";
        var csrfVal = window.CSRF_TOKEN || document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
        fetch(url, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': csrfVal,
                'X-Requested-With': 'XMLHttpRequest'
            },
            body: JSON.stringify({ request_id: reqId, csrf_token: csrfVal })
        })
        .then(function(r) { return r.json(); })
        .then(function(data) {
            if (data.success) {
                playBeep(true);
                refreshLiveFeed();
            } else {
                alert(data.message);
            }
        })
        .catch(function(e) { console.error(e); });
    }

    // Refresh live feed table & geofence alerts via AJAX
    function refreshLiveFeed() {
        var feedUrl = "<?= View::url('/security/scanner/feed') ?>";
        fetch(feedUrl)
        .then(function(r) { return r.json(); })
        .then(function(data) {
            if (data.success) {
                // Update stats
                document.getElementById('stat-total').innerText = data.stats.total || 0;
                document.getElementById('stat-approaching').innerText = data.stats.approaching || 0;
                document.getElementById('stat-campus').innerText = data.stats.on_campus || 0;
                document.getElementById('stat-completed').innerText = data.stats.completed || 0;

                // Update Approaching Alerts Card
                var alertsCard = document.getElementById('approaching-alerts-card');
                var alertsContainer = document.getElementById('approaching-alerts-container');
                var alertsCount = document.getElementById('approaching-count');
                var tabAlerts = document.getElementById('tab-btn-alerts');
                var badgeAlerts = document.getElementById('badge-alerts-count');

                if (data.approachingAlerts && data.approachingAlerts.length > 0) {
                    alertsCard.classList.remove('d-none');
                    if (alertsCount) alertsCount.innerText = data.approachingAlerts.length;
                    if (tabAlerts) tabAlerts.classList.remove('d-none');
                    if (badgeAlerts) badgeAlerts.innerText = data.approachingAlerts.length;

                    var alertHtml = '';
                    data.approachingAlerts.forEach(function(al) {
                        var distText = al.distance_meters ? (Math.round(al.distance_meters) + 'm away') : al.status;
                        var isPrep = (al.status === 'Preparing Student for Handover');
                        var prepBtn = isPrep 
                            ? '<span class="badge bg-info-subtle text-info border">Preparing</span>'
                            : '<button onclick="notifyPrepareStudent(' + al.id + ')" class="btn btn-sm btn-outline-warning py-1 px-2" title="Notify classroom teacher"><i class="fa-solid fa-bell"></i></button>';

                        alertHtml += '<div class="col-12 col-md-6" id="alert-item-' + al.id + '">' +
                            '<div class="p-2 p-sm-3 rounded-3 bg-white border shadow-sm d-flex align-items-center justify-content-between gap-2">' +
                                '<div class="overflow-hidden">' +
                                    '<div class="d-flex align-items-center gap-1 gap-sm-2">' +
                                        '<span class="fw-bold text-dark text-truncate" style="font-size: 0.9rem;">' + al.student_first_name + ' ' + al.student_last_name + '</span>' +
                                        '<span class="badge bg-light text-dark border" style="font-size: 0.72rem;">' + (al.class_nickname || al.class_name) + '</span>' +
                                    '</div>' +
                                    '<small class="text-muted d-block text-truncate" style="font-size: 0.75rem;">' +
                                        'Guardian: ' + (al.person_name || 'Parent') + ' &bull; ' +
                                        '<strong class="' + (al.status === 'Parent on Campus' ? 'text-success' : 'text-primary') + '">' + distText + '</strong>' +
                                    '</small>' +
                                '</div>' +
                                '<div class="d-flex align-items-center gap-1 flex-shrink-0">' +
                                    prepBtn +
                                    '<button onclick="quickVerifyCode(\'' + al.request_code + '\')" class="btn btn-sm btn-success py-1 px-2">' +
                                        '<i class="fa-solid fa-qrcode me-1"></i> Scan' +
                                    '</button>' +
                                '</div>' +
                            '</div>' +
                        '</div>';
                    });
                    alertsContainer.innerHTML = alertHtml;
                } else {
                    alertsCard.classList.add('d-none');
                    if (tabAlerts) tabAlerts.classList.add('d-none');
                }

                // Update queue badge count
                var queueCount = data.feed ? data.feed.length : 0;
                var badgeQueue = document.getElementById('badge-queue-count');
                if (badgeQueue) badgeQueue.innerText = queueCount;

                // Update mobile feed list
                var mobileList = document.getElementById('feed-mobile-list');
                if (mobileList) {
                    if (!data.feed || data.feed.length === 0) {
                        mobileList.innerHTML = '<div class="text-center py-4 text-muted small"><i class="fa-solid fa-clipboard-list fa-2x mb-2 text-muted opacity-50"></i><p class="mb-0">No student pickups registered for today yet.</p></div>';
                    } else {
                        var mobHtml = '';
                        data.feed.forEach(function(req) {
                            var stuName = req.student_first_name + ' ' + req.student_last_name;
                            var guardianName = req.person_name || (req.parent_first_name + ' ' + req.parent_last_name);
                            var relation = req.person_relation || 'Parent';
                            var isCompleted = (req.status === 'Student Handover Completed');
                            var statusBadge = '';

                            if (isCompleted) {
                                statusBadge = '<span class="badge bg-success-subtle text-success border border-success-subtle" style="font-size: 0.7rem;">Completed</span>';
                            } else if (req.status === 'Parent on Campus') {
                                statusBadge = '<span class="badge bg-warning text-dark" style="font-size: 0.7rem;">At Gate</span>';
                            } else if (req.status === 'Parent Approaching Campus') {
                                statusBadge = '<span class="badge bg-info-subtle text-info border" style="font-size: 0.7rem;">Approaching</span>';
                            } else if (req.status === 'Preparing Student for Handover') {
                                statusBadge = '<span class="badge bg-info text-dark" style="font-size: 0.7rem;">Preparing</span>';
                            } else {
                                statusBadge = '<span class="badge bg-light text-muted border" style="font-size: 0.7rem;">' + req.status + '</span>';
                            }

                            var actionBtn = '';
                            if (!isCompleted && req.status !== 'Pickup Cancelled') {
                                actionBtn = '<button onclick="quickVerifyCode(\'' + req.request_code + '\')" class="btn btn-sm btn-success py-1 px-2 fw-semibold"><i class="fa-solid fa-qrcode me-1"></i> Scan</button>';
                            } else {
                                actionBtn = '<i class="fa-solid fa-circle-check text-success fs-5"></i>';
                            }

                            mobHtml += '<div class="mobile-feed-card queue-item-card" data-search="' + (stuName + ' ' + guardianName).toLowerCase() + '">' +
                                '<div class="d-flex justify-content-between align-items-start gap-2 mb-2">' +
                                    '<div>' +
                                        '<div class="fw-bold text-dark" style="font-size: 0.95rem;">' + stuName + '</div>' +
                                        '<small class="badge bg-light text-dark border" style="font-size: 0.72rem;">' + (req.class_nickname || req.class_name) + '</small>' +
                                        '<small class="text-muted ms-1" style="font-size: 0.72rem;">' + req.student_code + '</small>' +
                                    '</div>' +
                                    '<div>' + statusBadge + '</div>' +
                                '</div>' +
                                '<div class="d-flex justify-content-between align-items-center pt-1 border-top" style="font-size: 0.8rem;">' +
                                    '<div class="text-muted text-truncate me-2">' +
                                        '<i class="fa-solid fa-user me-1 text-secondary"></i> ' + guardianName + ' <small>(' + relation + ')</small>' +
                                    '</div>' +
                                    '<div>' + actionBtn + '</div>' +
                                '</div>' +
                            '</div>';
                        });
                        mobileList.innerHTML = mobHtml;
                    }
                }

                // Update desktop table body
                var tbody = document.getElementById('feed-tbody');
                if (tbody) {
                    if (!data.feed || data.feed.length === 0) {
                        tbody.innerHTML = '<tr><td colspan="5" class="text-center py-4 text-muted">No student pickups registered for today yet.</td></tr>';
                        return;
                    }

                    var html = '';
                    data.feed.forEach(function(req) {
                        var stuName = req.student_first_name + ' ' + req.student_last_name;
                        var guardianName = req.person_name || (req.parent_first_name + ' ' + req.parent_last_name);
                        var relation = req.person_relation || 'Parent';
                        var statusBadge = '';

                        if (req.status === 'Student Handover Completed') {
                            statusBadge = '<span class="badge bg-success-subtle text-success border border-success-subtle">Completed</span>';
                        } else if (req.status === 'Parent on Campus') {
                            statusBadge = '<span class="badge bg-warning text-dark">At Gate</span>';
                        } else if (req.status === 'Parent Approaching Campus') {
                            statusBadge = '<span class="badge bg-info-subtle text-info border">Approaching</span>';
                        } else if (req.status === 'Preparing Student for Handover') {
                            statusBadge = '<span class="badge bg-info text-dark">Preparing Student</span>';
                        } else {
                            statusBadge = '<span class="badge bg-light text-muted border">' + req.status + '</span>';
                        }

                        var actionBtn = '';
                        if (req.status !== 'Student Handover Completed' && req.status !== 'Pickup Cancelled') {
                            actionBtn = '<button onclick="quickVerifyCode(\'' + req.request_code + '\')" class="btn btn-sm btn-outline-success"><i class="fa-solid fa-qrcode me-1"></i> Scan</button>';
                        } else {
                            actionBtn = '<i class="fa-solid fa-circle-check text-success"></i>';
                        }

                        html += '<tr>' +
                            '<td class="ps-3 ps-sm-4"><div class="fw-bold text-dark">' + stuName + '</div><small class="text-muted">' + req.student_code + '</small></td>' +
                            '<td><span class="badge bg-light text-dark border">' + (req.class_nickname || req.class_name) + '</span></td>' +
                            '<td><div class="fw-semibold text-dark">' + guardianName + '</div><small class="text-muted">' + relation + '</small></td>' +
                            '<td>' + statusBadge + '</td>' +
                            '<td class="text-end pe-3 pe-sm-4">' + actionBtn + '</td>' +
                        '</tr>';

                        // Play arrival sound if new parent has arrived on campus (Requirement 4.1)
                        if (req.status === 'Parent on Campus') {
                            if (!secAlertedArrivals.has(req.id)) {
                                secAlertedArrivals.add(req.id);
                                if (secSoundEnabled) {
                                    playArrivalSoundChime();
                                }
                            }
                        }
                    });
                    tbody.innerHTML = html;
                }
            }
        })
        .catch(function(e) { console.error('Live feed poll error:', e); });
    }

    var secSoundEnabled = false;
    var secAudioCtx = null;
    var secAlertedArrivals = new Set();

    function toggleSecurityArrivalSound() {
        secSoundEnabled = !secSoundEnabled;
        var btn = document.getElementById('btn-sec-sound');
        var icon = document.getElementById('sec-sound-icon');
        var label = document.getElementById('sec-sound-label');

        if (secSoundEnabled) {
            if (!secAudioCtx) {
                secAudioCtx = new (window.AudioContext || window.webkitAudioContext)();
            }
            if (secAudioCtx.state === 'suspended') {
                secAudioCtx.resume();
            }
            playArrivalSoundChime();
            btn.className = 'btn btn-sm btn-success shadow-sm py-1 px-2 px-sm-3 fw-semibold d-flex align-items-center gap-1';
            icon.className = 'fa-solid fa-volume-high text-white';
            if (label) label.innerText = 'Sound ON';
        } else {
            btn.className = 'btn btn-sm btn-outline-secondary shadow-sm py-1 px-2 px-sm-3 fw-semibold d-flex align-items-center gap-1';
            icon.className = 'fa-solid fa-volume-xmark text-danger';
            if (label) label.innerText = 'Sound Alerts';
        }
    }

    function playArrivalSoundChime() {
        if (!secAudioCtx) return;
        try {
            var osc = secAudioCtx.createOscillator();
            var gain = secAudioCtx.createGain();
            osc.type = 'sine';
            osc.frequency.setValueAtTime(587.33, secAudioCtx.currentTime);
            gain.gain.setValueAtTime(0.3, secAudioCtx.currentTime);
            gain.gain.exponentialRampToValueAtTime(0.01, secAudioCtx.currentTime + 0.35);
            osc.connect(gain);
            gain.connect(secAudioCtx.destination);
            osc.start();
            osc.stop(secAudioCtx.currentTime + 0.35);

            var osc2 = secAudioCtx.createOscillator();
            var gain2 = secAudioCtx.createGain();
            osc2.type = 'triangle';
            osc2.frequency.setValueAtTime(880, secAudioCtx.currentTime + 0.15);
            gain2.gain.setValueAtTime(0.35, secAudioCtx.currentTime + 0.15);
            gain2.gain.exponentialRampToValueAtTime(0.01, secAudioCtx.currentTime + 0.6);
            osc2.connect(gain2);
            gain2.connect(secAudioCtx.destination);
            osc2.start(secAudioCtx.currentTime + 0.15);
            osc2.stop(secAudioCtx.currentTime + 0.6);
        } catch(e) {}
    }

    // Auto-refresh feed every 5 seconds for real-time responsiveness
    setInterval(refreshLiveFeed, 5000);
</script>