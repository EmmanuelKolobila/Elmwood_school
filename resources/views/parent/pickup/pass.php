<?php
use App\Helpers\View;
use App\Helpers\QRCodeHelper;

$isUsed = (int)($qrRecord['is_used'] ?? 0) === 1;
$isRevoked = (int)($qrRecord['is_revoked'] ?? 0) === 1 || $request['status'] === 'Pickup Cancelled';
$now = date('Y-m-d H:i:s');
$isExpired = ($qrRecord['valid_until'] ?? '') < $now;
$campusLat = (float)($campus['latitude'] ?? 0.34759600);
$campusLng = (float)($campus['longitude'] ?? 32.58252000);
$approachingKm = (float)($campus['approaching_distance_km'] ?? 1.00);
$campusMeters = (int)($campus['campus_geofence_meters'] ?? 120);
?>
<!-- Include QRCodeJS -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>

<div class="d-flex justify-content-between align-items-center mb-3">
    <a href="<?= View::url('/parent/pickup?child_id=' . $request['student_id']) ?>" class="btn btn-sm btn-light border">
        <i class="fa-solid fa-arrow-left me-1"></i> Back to Pickups
    </a>
    <span class="badge bg-light text-dark border">
        Date: <?= date('d M Y', strtotime($request['pickup_date'])) ?>
    </span>
</div>

<!-- Digital Gate Pass Card -->
<div class="card border-0 shadow-lg rounded-4 overflow-hidden mx-auto bg-white mb-4" style="max-width: 440px; border: 2px solid var(--eis-primary) !important;">
    <!-- Top Pass Banner -->
    <div class="p-3 text-white text-center position-relative" style="background: <?= $isUsed ? '#10b981' : ($isRevoked || $isExpired ? '#dc3545' : 'var(--eis-primary)') ?>;">
        <div class="d-flex align-items-center justify-content-center gap-2 mb-1">
            <div style="width: 28px; height: 28px; border-radius: 6px; background: rgba(255,255,255,0.2); display: flex; align-items: center; justify-content: center; font-size: 0.9rem;">
                <i class="fa-solid fa-shield-halved"></i>
            </div>
            <span class="fw-bold text-uppercase" style="letter-spacing: 0.08em; font-size: 0.85rem;">ELMWOOD STUDENT PICKUP PASS</span>
        </div>
        <div class="small opacity-90">Official Security Gate Clearance</div>

        <?php if ($isUsed): ?>
            <div class="badge bg-white text-success fw-bold mt-2 px-3 py-1">
                <i class="fa-solid fa-check-double me-1"></i> VERIFIED &amp; COMPLETED
            </div>
        <?php elseif ($isRevoked): ?>
            <div class="badge bg-white text-danger fw-bold mt-2 px-3 py-1">
                <i class="fa-solid fa-ban me-1"></i> PASS REVOKED
            </div>
        <?php elseif ($isExpired): ?>
            <div class="badge bg-white text-danger fw-bold mt-2 px-3 py-1">
                <i class="fa-solid fa-triangle-exclamation me-1"></i> PASS EXPIRED
            </div>
        <?php else: ?>
            <div id="live-pass-status-badge" class="badge bg-white text-dark fw-bold mt-2 px-3 py-1">
                <i class="fa-solid fa-bolt me-1 text-success"></i> <?= strtoupper(View::e($request['status'])) ?>
            </div>
        <?php endif; ?>
    </div>

    <!-- Student Visual Badge -->
    <div class="p-3 bg-light border-bottom text-center">
        <div class="d-inline-flex align-items-center gap-3 p-2 px-3 rounded-pill bg-white border shadow-sm">
            <?php if (!empty($request['student_photo'])): ?>
                <img src="<?= View::asset($request['student_photo']) ?>" alt="Student" class="rounded-circle object-fit-cover" style="width: 44px; height: 44px;">
            <?php else: ?>
                <div class="rounded-circle d-flex align-items-center justify-content-center text-white fw-bold" style="width: 44px; height: 44px; background: var(--eis-primary); font-size: 1.1rem;">
                    <?= strtoupper(substr($request['student_first_name'], 0, 1)) ?>
                </div>
            <?php endif; ?>
            <div class="text-start">
                <h6 class="fw-bold mb-0 text-dark"><?= View::e($request['student_first_name'] . ' ' . $request['student_last_name']) ?></h6>
                <small class="text-muted">
                    <?= View::e($request['class_name']) ?> (<?= View::e($request['class_nickname'] ?: 'Class') ?>) &bull; ID: <?= View::e($request['student_code']) ?>
                </small>
            </div>
        </div>
    </div>

    <!-- Central QR Code Surface -->
    <div class="card-body p-4 text-center">
        <?php if (!$isRevoked && !$isExpired): ?>
            <?php 
                $passcode = $request['pickup_password'] ?: ($qrRecord['pickup_password'] ?: ($qrRecord['original_token_hint'] ?? '------'));
            ?>
            <!-- Verification Password Highlight Box -->
            <div class="p-3 rounded-4 border border-2 text-center my-3 shadow-sm" style="background: #fffdf5; border-color: #f59e0b !important;">
                <small class="text-uppercase fw-bold text-muted d-block mb-1" style="font-size: 0.72rem; letter-spacing: 0.05em;">
                    <i class="fa-solid fa-key text-warning me-1"></i> VERIFICATION PASSWORD FOR COLLECTOR
                </small>
                <div class="d-flex align-items-center justify-content-center gap-2">
                    <span class="fs-2 fw-bold font-monospace text-dark" id="passcode-val"><?= View::e($passcode) ?></span>
                    <button type="button" class="btn btn-sm btn-outline-secondary" onclick="navigator.clipboard.writeText('<?= View::e($passcode) ?>'); alert('Password copied: <?= View::e($passcode) ?>');" title="Copy password">
                        <i class="fa-solid fa-copy"></i>
                    </button>
                </div>
                <small class="text-muted d-block mt-1" style="font-size: 0.78rem;">
                    Give this password and the QR code to <strong><?= View::e($request['person_name'] ?: 'the collector') ?></strong> for gate verification.
                </small>
            </div>

            <!-- One-Click Sharing Options -->
            <?php 
                $studentFullName = $request['student_first_name'] . ' ' . $request['student_last_name'];
                $personFullName = $request['person_name'] ?: ($user['first_name'] . ' ' . $user['last_name']);
                $shareMsg = "Elmwood International School - Student Pickup Pass\n" .
                            "Student: {$studentFullName} ({$request['class_name']})\n" .
                            "Collector: {$personFullName}\n" .
                            "Date: " . date('d M Y', strtotime($request['pickup_date'])) . "\n" .
                            "Verification Password: {$passcode}\n" .
                            "Pass Code: {$tokenString}\n" .
                            "Please show this message/QR code or give the Verification Password to the gate security officer.";
                $waUrl = "https://api.whatsapp.com/send?text=" . rawurlencode($shareMsg);
            ?>
            <div class="row g-2 mb-3">
                <div class="col-6">
                    <a href="<?= $waUrl ?>" target="_blank" class="btn btn-success btn-sm w-100 fw-semibold">
                        <i class="fa-brands fa-whatsapp me-1"></i> Share via WhatsApp
                    </a>
                </div>
                <div class="col-6">
                    <button type="button" class="btn btn-outline-secondary btn-sm w-100 fw-semibold" onclick="navigator.clipboard.writeText(<?= json_encode($shareMsg) ?>); alert('Full pickup pass details copied to clipboard!');">
                        <i class="fa-solid fa-copy me-1"></i> Copy Details
                    </button>
                </div>
            </div>

            <div class="mb-3 d-flex justify-content-center">
                <?= QRCodeHelper::renderHtml($tokenString, 230, 'gate-qrcode') ?>
            </div>
            <div class="text-muted small fw-bold font-monospace mb-2" style="letter-spacing: 0.1em;">
                <?= View::e($tokenString) ?>
            </div>
            <div class="text-muted small mb-3">
                <i class="fa-solid fa-mobile-screen-button me-1"></i> Present this QR code or provide the Verification Password to the gate officer
            </div>
        <?php else: ?>
            <div class="p-5 text-center text-muted">
                <i class="fa-solid fa-qrcode fa-4x text-danger opacity-50 mb-3"></i>
                <h6 class="fw-bold text-danger">This pass cannot be scanned</h6>
                <p class="small text-muted mb-0">The authorization has either been cancelled or expired.</p>
            </div>
        <?php endif; ?>

        <!-- Pickup Guardian Verified Details -->
        <div class="p-3 rounded-3 text-start mb-3 border" style="background: #fafaea;">
            <div class="d-flex align-items-center gap-3">
                <?php if (!empty($request['person_photo'])): ?>
                    <img src="<?= View::asset($request['person_photo']) ?>" alt="Guardian" class="rounded-circle object-fit-cover border" style="width: 48px; height: 48px;">
                <?php else: ?>
                    <div class="rounded-circle bg-white border d-flex align-items-center justify-content-center text-dark fw-bold" style="width: 48px; height: 48px;">
                        <i class="fa-solid fa-user-check text-success"></i>
                    </div>
                <?php endif; ?>
                <div>
                    <small class="text-muted text-uppercase d-block fw-semibold" style="font-size: 0.68rem;">AUTHORISED GUARDIAN</small>
                    <span class="fw-bold text-dark d-block">
                        <?= View::e($request['person_name'] ?: ($user['first_name'] . ' ' . $user['last_name'])) ?>
                    </span>
                    <small class="text-muted">
                        Relation: <strong><?= View::e($request['person_relation'] ?: 'Parent') ?></strong>
                        <?php if (!empty($request['person_phone'])): ?>
                            &bull; <?= View::e($request['person_phone']) ?>
                        <?php endif; ?>
                    </small>
                </div>
            </div>
        </div>

        <!-- Validity Countdown & Notes -->
        <div class="small text-muted d-flex justify-content-between align-items-center p-2 rounded-2 bg-light border">
            <span><i class="fa-regular fa-clock me-1"></i> Valid Window:</span>
            <span class="fw-semibold text-dark">
                <?= date('h:i A', strtotime($qrRecord['valid_from'] ?? 'now')) ?> &ndash; <?= date('h:i A', strtotime($qrRecord['valid_until'] ?? 'now')) ?>
            </span>
        </div>

        <?php if (!empty($request['notes'])): ?>
            <div class="text-muted small mt-2 text-start">
                <i class="fa-solid fa-info-circle me-1 text-primary"></i> <em><?= View::e($request['notes']) ?></em>
            </div>
        <?php endif; ?>
    </div>

    <!-- Pass Footer Actions -->
    <div class="card-footer bg-light p-3 border-0 d-flex justify-content-between align-items-center">
        <?php if (!$isUsed && !$isRevoked): ?>
            <a href="<?= View::url('/parent/pickup/cancel/' . $request['id']) ?>" class="btn btn-sm btn-link text-danger text-decoration-none" onclick="return confirm('Revoke this pickup pass immediately?');">
                <i class="fa-solid fa-ban me-1"></i> Revoke Pass
            </a>
            <button onclick="window.print()" class="btn btn-sm btn-outline-secondary">
                <i class="fa-solid fa-camera me-1"></i> Save / Print
            </button>
        <?php else: ?>
            <span class="small text-muted">Pass finalized</span>
            <a href="<?= View::url('/parent/pickup?child_id=' . $request['student_id']) ?>" class="btn btn-sm btn-primary-eis">
                <i class="fa-solid fa-house me-1"></i> Return
            </a>
        <?php endif; ?>
    </div>
</div>

<!-- Live GPS Location Sharing & Geofence Arrival Card (Phase 6) -->
<?php if (!$isUsed && !$isRevoked): ?>
<div class="card border-0 shadow rounded-4 overflow-hidden mx-auto bg-white mb-4" style="max-width: 440px;">
    <div class="card-header bg-white border-0 py-3 px-4 d-flex justify-content-between align-items-center">
        <div>
            <h6 class="fw-bold mb-0" style="color: var(--eis-primary);">
                <i class="fa-solid fa-location-dot me-2"></i>Live Location &amp; Campus Arrival
            </h6>
            <small class="text-muted">Auto-notifies the school when you enter the 1km radius</small>
        </div>
        <div id="live-pulse-indicator" class="d-none">
            <span class="badge bg-success-subtle text-success border border-success-subtle py-1 px-2">
                <i class="fa-solid fa-satellite-dish me-1"></i> Live
            </span>
        </div>
    </div>

    <div class="card-body p-4 pt-1">
        <!-- Live Distance & ETA Display -->
        <div id="geo-status-banner" class="p-3 rounded-3 mb-3 text-center border" style="background: #fafaea;">
            <div id="geo-status-icon" class="mb-1 text-muted">
                <i class="fa-solid fa-car-side fa-2x"></i>
            </div>
            <h6 id="geo-status-title" class="fw-bold mb-1 text-dark">Location Sharing Ready</h6>
            <p id="geo-status-desc" class="small text-muted mb-0">
                Click below when driving to Elmwood so teachers can prepare <?= View::e($request['student_first_name']) ?> before you reach the gate.
            </p>
            <div id="geo-distance-tag" class="badge bg-white text-dark border mt-2 py-1 px-3 fs-6 d-none">
                --
            </div>
        </div>

        <!-- Sharing Action Buttons -->
        <div class="d-grid gap-2 mb-3">
            <button id="btn-start-tracking" onclick="startLocationSharing()" class="btn btn-primary-eis py-2 fw-semibold shadow-sm">
                <i class="fa-solid fa-location-crosshairs me-2"></i> I Am On My Way (Share Live Location)
            </button>
            <button id="btn-stop-tracking" onclick="stopLocationSharing()" class="btn btn-outline-danger py-2 fw-semibold d-none">
                <i class="fa-solid fa-circle-stop me-2"></i> Stop Sharing Location
            </button>
        </div>

        <!-- Geofence Arrival Simulator for Instant Browser Testing -->
        <div class="p-3 rounded-3 bg-light border">
            <div class="d-flex justify-content-between align-items-center mb-2">
                <small class="fw-bold text-uppercase text-muted" style="font-size: 0.72rem;">
                    <i class="fa-solid fa-flask-vial me-1 text-primary"></i> GPS Geofence Simulator (Test Controls)
                </small>
                <span class="badge bg-light text-muted border">Kampala Coordinates</span>
            </div>
            <p class="small text-muted mb-2" style="font-size: 0.78rem;">
                Click any position to test the geofence triggers without physical transit:
            </p>
            <div class="btn-group w-100 btn-group-sm">
                <button type="button" onclick="simulatePosition(0.3700, 32.5850, '3.5 km away')" class="btn btn-outline-secondary">
                    3.5km (On Way)
                </button>
                <button type="button" onclick="simulatePosition(0.3540, 32.5830, '800m away')" class="btn btn-outline-warning">
                    800m (Approaching)
                </button>
                <button type="button" onclick="simulatePosition(0.3478, 32.5826, '50m away')" class="btn btn-outline-success">
                    50m (At Gate)
                </button>
            </div>
        </div>

        <!-- Privacy & Background Suspension Notice (Requirement 3.4) -->
        <div class="mt-3 p-2 px-3 rounded bg-light border text-muted small" style="font-size: 0.72rem;">
            <i class="fa-solid fa-shield-halved text-primary me-1"></i>
            <strong>Privacy &amp; GPS Notice:</strong> Location sharing is only active while on this screen during an authorized pickup session. 
            Browser-based location tracking may pause if your phone screen is locked or browser is minimized. If GPS is unavailable, gate verification continues normally using your QR code.
        </div>
    </div>
</div>
<?php endif; ?>

<!-- Geolocation & Live Ping Script -->
<script>
    var requestId = <?= (int)$request['id'] ?>;
    var campusLat = <?= $campusLat ?>;
    var campusLng = <?= $campusLng ?>;
    var watchId = null;
    var isTracking = false;

    // Check autostart URL param
    document.addEventListener('DOMContentLoaded', function() {
        var urlParams = new URLSearchParams(window.location.search);
        if (urlParams.get('autostart') === '1') {
            startLocationSharing();
        }
    });

    // Start Real Browser Geolocation Tracking
    function startLocationSharing() {
        if (!navigator.geolocation) {
            alert('Geolocation is not supported by your browser. Please use the Simulator buttons below.');
            return;
        }

        document.getElementById('btn-start-tracking').classList.add('d-none');
        document.getElementById('btn-stop-tracking').classList.remove('d-none');
        document.getElementById('live-pulse-indicator').classList.remove('d-none');

        updateStatusUI('Locating your position...', 'Connecting to GPS satellites...', 'fa-satellite-dish', '#3b82f6');

        watchId = navigator.geolocation.watchPosition(
            function(pos) {
                var lat = pos.coords.latitude;
                var lng = pos.coords.longitude;
                var acc = pos.coords.accuracy;
                var spd = pos.coords.speed;
                sendLocationPing(lat, lng, acc, spd);
            },
            function(err) {
                console.warn('Geolocation error: ' + err.message);
                updateStatusUI('GPS Error: ' + err.message, 'You can still use the Simulation buttons below to test.', 'fa-triangle-exclamation', '#ef4444');
            },
            {
                enableHighAccuracy: true,
                timeout: 10000,
                maximumAge: 5000
            }
        );
        isTracking = true;
    }

    // Stop Tracking
    function stopLocationSharing() {
        if (watchId !== null) {
            navigator.geolocation.clearWatch(watchId);
            watchId = null;
        }
        isTracking = false;

        document.getElementById('btn-start-tracking').classList.remove('d-none');
        document.getElementById('btn-stop-tracking').classList.add('d-none');
        document.getElementById('live-pulse-indicator').classList.add('d-none');

        // Tell backend session stopped
        var csrfVal = window.CSRF_TOKEN || document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
        fetch("<?= View::url('/parent/pickup/location/stop') ?>", {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': csrfVal,
                'X-Requested-With': 'XMLHttpRequest'
            },
            body: JSON.stringify({ request_id: requestId, csrf_token: csrfVal })
        });

        updateStatusUI('Location Sharing Paused', 'Click button above to resume live tracking.', 'fa-location-dot', '#6b7280');
    }

    // Simulate GPS Position for testing without travel
    function simulatePosition(lat, lng, label) {
        document.getElementById('live-pulse-indicator').classList.remove('d-none');
        updateStatusUI('Simulating ' + label + '...', 'Calculating geofence boundary...', 'fa-arrows-spin fa-spin', '#f59e0b');
        sendLocationPing(lat, lng, 10, 8.5);
    }

    // Send coordinates to backend via AJAX
    function sendLocationPing(lat, lng, acc, spd) {
        var url = "<?= View::url('/parent/pickup/location/update') ?>";
        var csrfVal = window.CSRF_TOKEN || document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';

        fetch(url, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': csrfVal,
                'X-Requested-With': 'XMLHttpRequest'
            },
            body: JSON.stringify({
                request_id: requestId,
                latitude: lat,
                longitude: lng,
                accuracy: acc,
                speed: spd,
                csrf_token: csrfVal
            })
        })
        .then(function(res) { return res.json(); })
        .then(function(data) {
            if (data.success && data.data) {
                var d = data.data;
                var distTag = document.getElementById('geo-distance-tag');
                distTag.classList.remove('d-none');
                distTag.innerText = d.distance_formatted + ' (ETA ~' + d.eta_minutes + ' min)';

                var badge = document.getElementById('live-pass-status-badge');
                if (badge) {
                    badge.innerText = d.status.toUpperCase();
                }

                if (d.status === 'Parent on Campus') {
                    updateStatusUI('Arrived at Campus Gate!', 'Security and reception have been notified of your arrival.', 'fa-circle-check', '#10b981');
                    badge.className = 'badge bg-success text-white fw-bold mt-2 px-3 py-1';
                } else if (d.status === 'Parent Approaching Campus') {
                    updateStatusUI('Approaching Campus (' + d.distance_formatted + ')', 'Classroom teacher notified to prepare student for dismissal.', 'fa-bell fa-bounce', '#f59e0b');
                    badge.className = 'badge bg-warning text-dark fw-bold mt-2 px-3 py-1';
                } else {
                    updateStatusUI('On the Way (' + d.distance_formatted + ')', 'ETA ~' + d.eta_minutes + ' mins to Elmwood International School.', 'fa-car-side', '#3b82f6');
                    badge.className = 'badge bg-info text-dark fw-bold mt-2 px-3 py-1';
                }
            }
        })
        .catch(function(err) {
            console.error('Location ping error:', err);
        });
    }

    function updateStatusUI(title, desc, iconClass, color) {
        document.getElementById('geo-status-title').innerText = title;
        document.getElementById('geo-status-desc').innerText = desc;
        document.getElementById('geo-status-icon').innerHTML = '<i class="fa-solid ' + iconClass + ' fa-2x" style="color: ' + color + ';"></i>';
    }
</script>
