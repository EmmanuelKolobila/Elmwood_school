<?php
use App\Helpers\View;

$campusLat = (float)($campus['latitude'] ?? 0.34759600);
$campusLng = (float)($campus['longitude'] ?? 32.58252000);
$approachingKm = (float)($campus['approaching_distance_km'] ?? 1.00);
$campusMeters = (int)($campus['campus_geofence_meters'] ?? 120);
?>
<!-- Leaflet Map Assets -->
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

<div class="row align-items-center mb-4">
    <div class="col-md-6">
        <h2 class="h4 fw-bold mb-1" style="color: var(--eis-primary);">
            <i class="fa-solid fa-shield-cat me-2"></i>Student Pickup Management &amp; Gate Monitor
        </h2>
        <p class="text-muted small mb-0">Live campus gate monitoring, GPS parent tracking, and student handover clearance</p>
    </div>
    <div class="col-md-6 text-md-end mt-3 mt-md-0 d-flex flex-wrap gap-2 justify-content-md-end">
        <!-- Sound Toggle Button (Requirement 4.1) -->
        <button id="btn-sound-toggle" onclick="toggleArrivalSound()" class="btn btn-outline-secondary shadow-sm">
            <i id="sound-icon" class="fa-solid fa-volume-xmark me-1 text-danger"></i>
            <span id="sound-label">ENABLE ARRIVAL SOUND</span>
        </button>

        <a href="<?= View::url('/security/scanner') ?>" class="btn btn-primary-eis shadow-sm" target="_blank">
            <i class="fa-solid fa-camera me-1"></i> Gate Scanner Terminal
        </a>
        <a href="<?= View::url('/admin/movement-records?tab=pickups') ?>" class="btn btn-light border">
            <i class="fa-solid fa-clock-rotate-left me-1"></i> Movement Records
        </a>
    </div>
</div>

<!-- Arrival Audio Notification Toast -->
<div id="arrival-alert-toast" class="alert alert-warning border-2 border-warning shadow-lg rounded-4 p-3 mb-4 d-none">
    <div class="d-flex align-items-center justify-content-between">
        <div class="d-flex align-items-center gap-3">
            <div class="rounded-circle bg-warning text-dark d-flex align-items-center justify-content-center p-3 fs-4">
                <i class="fa-solid fa-bell fa-shake"></i>
            </div>
            <div>
                <h6 id="alert-toast-title" class="fw-bold mb-1 text-dark">PARENT HAS ARRIVED ON CAMPUS</h6>
                <p id="alert-toast-body" class="small mb-0 text-muted">A parent has crossed the campus gate perimeter.</p>
            </div>
        </div>
        <button type="button" class="btn-close" onclick="document.getElementById('arrival-alert-toast').classList.add('d-none')"></button>
    </div>
</div>

<!-- 9 Summary Metric Cards (Requirement 9) -->
<div class="row g-2 mb-4 row-cols-2 row-cols-sm-3 row-cols-md-5">
    <div class="col">
        <div class="card border-0 shadow-sm rounded-4 p-2 px-3 bg-white text-center h-100">
            <span class="text-muted small fw-semibold d-block text-truncate" style="font-size: 0.72rem;">1. Requested</span>
            <h4 class="fw-bold mb-0 text-secondary" id="stat-requested"><?= (int)($stats['pickup_requested'] ?? 0) ?></h4>
        </div>
    </div>
    <div class="col">
        <div class="card border-0 shadow-sm rounded-4 p-2 px-3 bg-white text-center h-100">
            <span class="text-muted small fw-semibold d-block text-truncate" style="font-size: 0.72rem;">2. On the Way</span>
            <h4 class="fw-bold mb-0 text-info" id="stat-ontheway"><?= (int)($stats['on_the_way'] ?? 0) ?></h4>
        </div>
    </div>
    <div class="col">
        <div class="card border-0 shadow-sm rounded-4 p-2 px-3 bg-white text-center h-100">
            <span class="text-muted small fw-semibold d-block text-truncate" style="font-size: 0.72rem;">3. Approaching</span>
            <h4 class="fw-bold mb-0 text-warning" id="stat-approaching"><?= (int)($stats['approaching'] ?? 0) ?></h4>
        </div>
    </div>
    <div class="col">
        <div class="card border-0 shadow-sm rounded-4 p-2 px-3 bg-white text-center h-100">
            <span class="text-muted small fw-semibold d-block text-truncate" style="font-size: 0.72rem;">4. At Gate</span>
            <h4 class="fw-bold mb-0 text-danger" id="stat-oncampus"><?= (int)($stats['on_campus'] ?? 0) ?></h4>
        </div>
    </div>
    <div class="col">
        <div class="card border-0 shadow-sm rounded-4 p-2 px-3 bg-white text-center h-100">
            <span class="text-muted small fw-semibold d-block text-truncate" style="font-size: 0.72rem;">5. QR Pending</span>
            <h4 class="fw-bold mb-0 text-muted" id="stat-qrpending"><?= (int)($stats['qr_pending'] ?? 0) ?></h4>
        </div>
    </div>
    <div class="col">
        <div class="card border-0 shadow-sm rounded-4 p-2 px-3 bg-white text-center h-100">
            <span class="text-muted small fw-semibold d-block text-truncate" style="font-size: 0.72rem;">6. QR Verified</span>
            <h4 class="fw-bold mb-0 text-primary" id="stat-qrverified"><?= (int)($stats['qr_verified'] ?? 0) ?></h4>
        </div>
    </div>
    <div class="col">
        <div class="card border-0 shadow-sm rounded-4 p-2 px-3 bg-white text-center h-100">
            <span class="text-muted small fw-semibold d-block text-truncate" style="font-size: 0.72rem;">7. Preparing</span>
            <h4 class="fw-bold mb-0 text-warning" id="stat-awaiting"><?= (int)($stats['awaiting_handover'] ?? 0) ?></h4>
        </div>
    </div>
    <div class="col">
        <div class="card border-0 shadow-sm rounded-4 p-2 px-3 bg-white text-center h-100">
            <span class="text-muted small fw-semibold d-block text-truncate" style="font-size: 0.72rem;">8. Completed</span>
            <h4 class="fw-bold mb-0 text-success" id="stat-completed"><?= (int)($stats['completed'] ?? 0) ?></h4>
        </div>
    </div>
    <div class="col">
        <div class="card border-0 shadow-sm rounded-4 p-2 px-3 bg-white text-center h-100">
            <span class="text-muted small fw-semibold d-block text-truncate" style="font-size: 0.72rem;">9. Cancelled</span>
            <h4 class="fw-bold mb-0 text-danger" id="stat-cancelled"><?= (int)($stats['cancelled'] ?? 0) ?></h4>
        </div>
    </div>
    <div class="col">
        <div class="card border-0 shadow-sm rounded-4 p-2 px-3 bg-white text-center h-100" style="background: var(--eis-primary-subtle) !important;">
            <span class="text-dark small fw-semibold d-block text-truncate" style="font-size: 0.72rem;">Total Today</span>
            <h4 class="fw-bold mb-0" style="color: var(--eis-primary);" id="stat-total"><?= (int)($stats['total'] ?? 0) ?></h4>
        </div>
    </div>
</div>

<!-- Live Campus GPS Radar Map (Leaflet) -->
<div class="card border-0 shadow-sm rounded-4 bg-white overflow-hidden mb-4">
    <div class="card-header bg-white border-0 py-3 px-4 d-flex justify-content-between align-items-center">
        <div>
            <h6 class="fw-bold mb-0" style="color: var(--eis-primary);">
                <i class="fa-solid fa-map-location-dot me-2"></i>Campus Geofence &amp; Active Parent GPS Radar
            </h6>
            <small class="text-muted">Blue Circle: 1km Approaching Perimeter &bull; Green Circle: <?= $campusMeters ?>m Campus Gate Geofence</small>
        </div>
        <div class="d-flex align-items-center gap-2">
            <span class="badge bg-light text-dark border">
                <i class="fa-solid fa-arrows-rotate fa-spin text-success me-1"></i> Auto-Syncing (5s)
            </span>
            <a href="<?= View::url('/admin/pickup/settings') ?>" class="btn btn-sm btn-outline-secondary">
                <i class="fa-solid fa-sliders me-1"></i> Settings
            </a>
        </div>
    </div>
    <div class="card-body p-0">
        <div id="admin-pickup-map" style="height: 320px; width: 100%;"></div>
    </div>
</div>

<!-- Daily Pickup Queue Table (Requirement 9) -->
<div class="card border-0 shadow-sm rounded-4 bg-white overflow-hidden mb-4">
    <div class="card-header bg-white border-0 py-3 px-4 d-flex justify-content-between align-items-center">
        <div>
            <h5 class="fw-bold mb-0" style="color: var(--eis-primary);">
                <i class="fa-solid fa-clock-rotate-left me-2"></i>Daily Pickup Queue &bull; <?= date('d F Y') ?>
            </h5>
            <small class="text-muted">Live status of pickups across all departments</small>
        </div>
        <div class="d-flex align-items-center gap-2">
            <span id="last-updated-time" class="small text-muted">Updated: <?= date('h:i:s A') ?></span>
        </div>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0" id="pickup-table" style="font-size: 0.88rem;">
                <thead class="table-light" style="font-size: 0.75rem; text-transform: uppercase;">
                    <tr>
                        <th class="ps-4">Pass &amp; Time</th>
                        <th>Student &amp; Class</th>
                        <th>Parent / Guardian</th>
                        <th>Status &amp; Gate Progress</th>
                        <th class="pe-4 text-end">Actions</th>
                    </tr>
                </thead>
                <tbody id="pickup-table-body">
                    <?php if (empty($dailyRequests)): ?>
                        <tr id="empty-row">
                            <td colspan="5" class="text-center py-5 text-muted">
                                <i class="fa-solid fa-shield-cat fa-3x mb-3 text-muted"></i>
                                <p class="mb-0">No pickup requests logged for today yet.</p>
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($dailyRequests as $r): ?>
                            <tr id="row-<?= $r['id'] ?>">
                                <td class="ps-4">
                                    <span class="badge bg-light text-dark border font-monospace"><?= View::e($r['request_code']) ?></span>
                                    <div class="small text-muted font-monospace mt-1"><?= View::formatTime($r['requested_at'] ?? $r['created_at']) ?></div>
                                </td>
                                <td>
                                    <div class="fw-bold text-dark"><?= View::e($r['student_first_name'] . ' ' . $r['student_last_name']) ?></div>
                                    <small class="text-muted">
                                        <span class="font-monospace fw-semibold"><?= View::e($r['student_code']) ?></span>
                                        &bull; <?= View::e($r['class_name']) ?> (<?= View::e($r['class_nickname'] ?: 'Class') ?>)
                                    </small>
                                </td>
                                <td>
                                    <div class="d-flex align-items-center gap-2">
                                        <?php if (!empty($r['parent_avatar'])): ?>
                                            <img src="<?= View::asset($r['parent_avatar']) ?>" alt="<?= View::e($r['parent_first_name']) ?>" class="rounded-circle border flex-shrink-0" style="width:32px; height:32px; object-fit:cover;" onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                                            <div class="rounded-circle align-items-center justify-content-center text-white fw-bold flex-shrink-0" style="display:none; width:32px; height:32px; background:var(--eis-primary); font-size:0.75rem;">
                                                <?= strtoupper(substr($r['parent_first_name'], 0, 1) . substr($r['parent_last_name'], 0, 1)) ?>
                                            </div>
                                        <?php else: ?>
                                            <div class="rounded-circle d-flex align-items-center justify-content-center text-white fw-bold flex-shrink-0" style="width:32px; height:32px; background:var(--eis-primary); font-size:0.75rem;">
                                                <?= strtoupper(substr($r['parent_first_name'], 0, 1) . substr($r['parent_last_name'], 0, 1)) ?>
                                            </div>
                                        <?php endif; ?>
                                        <div>
                                            <div class="text-dark fw-semibold"><?= View::e($r['parent_first_name'] . ' ' . $r['parent_last_name']) ?></div>
                                            <small class="text-muted"><i class="fa-solid fa-phone me-1"></i><?= View::e($r['parent_phone'] ?: '&mdash;') ?></small>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <div class="mb-1"><?= View::pickupStatusBadge($r['status']) ?></div>
                                    <div class="d-flex flex-wrap gap-1 align-items-center" style="font-size: 0.75rem;">
                                        <?php if ((int)($r['is_used'] ?? 0) === 1): ?>
                                            <span class="badge bg-success"><i class="fa-solid fa-check me-1"></i>QR Scanned</span>
                                        <?php elseif (!empty($r['original_token_hint'])): ?>
                                            <span class="badge bg-light text-dark border">QR Pending</span>
                                        <?php endif; ?>
                                        <?php if (!empty($r['arrived_at'])): ?>
                                            <span class="badge bg-warning-subtle text-warning-emphasis border border-warning-subtle"><i class="fa-solid fa-school me-1"></i><?= View::formatTime($r['arrived_at']) ?></span>
                                        <?php elseif (!empty($r['approaching_at'])): ?>
                                            <span class="badge bg-info-subtle text-info border border-info-subtle"><i class="fa-solid fa-car-side me-1"></i><?= View::formatTime($r['approaching_at']) ?></span>
                                        <?php endif; ?>
                                        <?php if (!empty($r['approx_distance_meters'])): ?>
                                            <span class="badge bg-light text-muted border">
                                                <?= $r['approx_distance_meters'] >= 1000 ? number_format($r['approx_distance_meters'] / 1000.0, 1) . ' km' : round($r['approx_distance_meters']) . ' m' ?>
                                            </span>
                                        <?php endif; ?>
                                    </div>
                                </td>
                                <td class="pe-4 text-end">
                                    <div class="btn-group btn-group-sm">
                                        <?php if ($r['status'] === 'Parent Approaching Campus' || $r['status'] === 'Parent on Campus'): ?>
                                            <button type="button" class="btn btn-warning" onclick="markPrepare(<?= (int)$r['id'] ?>)" title="Mark preparing student">
                                                <i class="fa-solid fa-person-walking-luggage me-1"></i> Prepare
                                            </button>
                                        <?php endif; ?>
                                        <?php if (!empty($r['qr_auth_id']) && (int)$r['is_used'] === 0 && $r['status'] !== 'Pickup Cancelled'): ?>
                                            <button type="button" class="btn btn-success" onclick="adminConfirmHandover(<?= (int)$r['qr_auth_id'] ?>)" title="Confirm Handover">
                                                <i class="fa-solid fa-check me-1"></i> Handover
                                            </button>
                                        <?php endif; ?>
                                        <a href="<?= View::url('/admin/movement-records?tab=pickups&search=' . urlencode($r['request_code'])) ?>" class="btn btn-light border" title="View in Records">
                                            <i class="fa-solid fa-eye"></i>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
var campusLat = <?= $campusLat ?>;
var campusLng = <?= $campusLng ?>;
var approachingRadiusMeters = <?= (int)($approachingKm * 1000) ?>;
var campusGeofenceMeters = <?= $campusMeters ?>;

var map = null;
var schoolMarker = null;
var approachingCircle = null;
var gateCircle = null;
var parentMarkers = {};

// Audio State - Auto-enabled by default so admin receives arrival sound alert
var soundEnabled = true;
var audioCtx = null;
var alertedArrivalRequests = new Set();

// Pre-populate already on-campus requests
<?php if (!empty($dailyRequests)): ?>
    <?php foreach ($dailyRequests as $r): ?>
        <?php if ($r['status'] === 'Parent on Campus'): ?>
            alertedArrivalRequests.add(<?= (int)$r['id'] ?>);
        <?php endif; ?>
    <?php endforeach; ?>
<?php endif; ?>

function initAdminAudio() {
    if (!audioCtx) {
        audioCtx = new (window.AudioContext || window.webkitAudioContext)();
    }
    if (audioCtx.state === 'suspended') {
        audioCtx.resume();
    }
}
document.addEventListener('click', initAdminAudio, { passive: true });
document.addEventListener('touchstart', initAdminAudio, { passive: true });

// Initialize Leaflet Map
document.addEventListener('DOMContentLoaded', function() {
    map = L.map('admin-pickup-map').setView([campusLat, campusLng], 14);

    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '&copy; OpenStreetMap contributors'
    }).addTo(map);

    // School Marker
    schoolMarker = L.marker([campusLat, campusLng]).addTo(map)
        .bindPopup('<strong>Elmwood International School</strong><br>Gate Security Dispatch').openPopup();

    // Geofence Circles
    approachingCircle = L.circle([campusLat, campusLng], {
        color: '#3b82f6',
        fillColor: '#93c5fd',
        fillOpacity: 0.15,
        radius: approachingRadiusMeters
    }).addTo(map);

    gateCircle = L.circle([campusLat, campusLng], {
        color: '#10b981',
        fillColor: '#6ee7b7',
        fillOpacity: 0.25,
        radius: campusGeofenceMeters
    }).addTo(map);

    // Check saved sound preference
    try {
        if (localStorage.getItem('admin_pickup_sound') === '0') {
            soundEnabled = false;
            var btn = document.getElementById('btn-sound-toggle');
            var icon = document.getElementById('sound-icon');
            var label = document.getElementById('sound-label');
            if (btn) btn.className = 'btn btn-outline-secondary shadow-sm';
            if (icon) icon.className = 'fa-solid fa-volume-xmark me-1 text-danger';
            if (label) label.innerText = 'ENABLE ARRIVAL SOUND';
        } else {
            soundEnabled = true;
            var btn = document.getElementById('btn-sound-toggle');
            var icon = document.getElementById('sound-icon');
            var label = document.getElementById('sound-label');
            if (btn) btn.className = 'btn btn-success shadow-sm';
            if (icon) icon.className = 'fa-solid fa-volume-high me-1 text-white';
            if (label) label.innerText = 'ARRIVAL SOUND ON';
        }
    } catch(e) {}

    // Start auto polling (every 4 seconds)
    setInterval(pollLiveFeed, 4000);
});

// Toggle Sound
function toggleArrivalSound() {
    soundEnabled = !soundEnabled;
    try {
        localStorage.setItem('admin_pickup_sound', soundEnabled ? '1' : '0');
    } catch(e) {}

    var btn = document.getElementById('btn-sound-toggle');
    var icon = document.getElementById('sound-icon');
    var label = document.getElementById('sound-label');

    if (soundEnabled) {
        initAdminAudio();
        playChime(660, 880);
        if (btn) btn.className = 'btn btn-success shadow-sm';
        if (icon) icon.className = 'fa-solid fa-volume-high me-1 text-white';
        if (label) label.innerText = 'ARRIVAL SOUND ON';
    } else {
        if (btn) btn.className = 'btn btn-outline-secondary shadow-sm';
        if (icon) icon.className = 'fa-solid fa-volume-xmark me-1 text-danger';
        if (label) label.innerText = 'ENABLE ARRIVAL SOUND';
    }
}

// Play Two-tone synthesized arrival chime
function playChime(freq1, freq2) {
    initAdminAudio();
    if (!audioCtx) return;
    try {
        var osc1 = audioCtx.createOscillator();
        var gain1 = audioCtx.createGain();
        osc1.type = 'sine';
        osc1.frequency.setValueAtTime(freq1, audioCtx.currentTime);
        gain1.gain.setValueAtTime(0.2, audioCtx.currentTime);
        gain1.gain.exponentialRampToValueAtTime(0.01, audioCtx.currentTime + 0.35);
        osc1.connect(gain1);
        gain1.connect(audioCtx.destination);
        osc1.start();
        osc1.stop(audioCtx.currentTime + 0.35);

        var osc2 = audioCtx.createOscillator();
        var gain2 = audioCtx.createGain();
        osc2.type = 'triangle';
        osc2.frequency.setValueAtTime(freq2, audioCtx.currentTime + 0.15);
        gain2.gain.setValueAtTime(0.3, audioCtx.currentTime + 0.15);
        gain2.gain.exponentialRampToValueAtTime(0.01, audioCtx.currentTime + 0.55);
        osc2.connect(gain2);
        gain2.connect(audioCtx.destination);
        osc2.start(audioCtx.currentTime + 0.15);
        osc2.stop(audioCtx.currentTime + 0.55);
    } catch(e) {
        console.error('Audio synthesis error:', e);
    }
}

// Live AJAX Polling
function pollLiveFeed() {
    fetch("<?= View::url('/admin/pickup/live-feed') ?>")
    .then(function(res) { return res.json(); })
    .then(function(data) {
        if (!data.success) return;

        // Update Stats
        var s = data.stats;
        document.getElementById('stat-requested').innerText = s.pickup_requested || 0;
        document.getElementById('stat-ontheway').innerText = s.on_the_way || 0;
        document.getElementById('stat-approaching').innerText = s.approaching || 0;
        document.getElementById('stat-oncampus').innerText = s.on_campus || 0;
        document.getElementById('stat-qrpending').innerText = s.qr_pending || 0;
        document.getElementById('stat-qrverified').innerText = s.qr_verified || 0;
        document.getElementById('stat-awaiting').innerText = s.awaiting_handover || 0;
        document.getElementById('stat-completed').innerText = s.completed || 0;
        document.getElementById('stat-cancelled').innerText = s.cancelled || 0;
        document.getElementById('stat-total').innerText = s.total || 0;
        document.getElementById('last-updated-time').innerText = 'Updated: ' + data.server_time;

        // Check for new arrivals to play sound alert
        if (data.feed && data.feed.length > 0) {
            data.feed.forEach(function(item) {
                if (item.status === 'Parent on Campus') {
                    if (!alertedArrivalRequests.has(item.id)) {
                        alertedArrivalRequests.add(item.id);

                        // Trigger Audible Sound
                        if (soundEnabled) {
                            playChime(587.33, 880); // D5 to A5 fanfare
                        }

                        // Trigger Visible Alert Banner
                        var toast = document.getElementById('arrival-alert-toast');
                        var title = document.getElementById('alert-toast-title');
                        var body = document.getElementById('alert-toast-body');

                        title.innerText = "PARENT HAS ARRIVED ON CAMPUS: " + (item.person_name || item.parent_first_name + ' ' + item.parent_last_name);
                        body.innerText = "Student: " + item.student_first_name + " " + item.student_last_name + " (" + item.class_name + "). Handover ready at gate.";
                        toast.classList.remove('d-none');
                    }
                }
            });
        }

        // Update Map Markers for active GPS locations
        if (map && data.activeAlerts) {
            data.activeAlerts.forEach(function(al) {
                if (al.last_latitude && al.last_longitude) {
                    var mId = 'marker_' + al.id;
                    var label = '<strong>' + al.student_first_name + ' ' + al.student_last_name + '</strong><br>' +
                                (al.person_name || 'Parent') + '<br>Status: ' + al.status;

                    if (!parentMarkers[mId]) {
                        parentMarkers[mId] = L.marker([al.last_latitude, al.last_longitude], {
                            title: al.student_first_name
                        }).addTo(map).bindPopup(label);
                    } else {
                        parentMarkers[mId].setLatLng([al.last_latitude, al.last_longitude]);
                    }
                }
            });
        }
    })
    .catch(function(err) {
        console.warn('Poll error:', err);
    });
}

function markPrepare(reqId) {
    const csrfVal = window.CSRF_TOKEN || document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
    fetch("<?= View::url('/admin/pickup/prepare') ?>", {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': csrfVal,
            'X-Requested-With': 'XMLHttpRequest'
        },
        body: JSON.stringify({ request_id: reqId, csrf_token: csrfVal })
    })
    .then(function(res) { return res.json(); })
    .then(function(d) {
        if (d.success) {
            pollLiveFeed();
        }
    });
}

function adminConfirmHandover(qrId) {
    if (!confirm('Confirm student handover at security gate?')) return;

    const csrfVal = window.CSRF_TOKEN || document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
    fetch("<?= View::url('/admin/pickup/confirm-handover') ?>", {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': csrfVal,
            'X-Requested-With': 'XMLHttpRequest'
        },
        body: JSON.stringify({ qr_auth_id: qrId, csrf_token: csrfVal })
    })
    .then(function(res) { return res.json(); })
    .then(function(d) {
        if (d.success) {
            alert('Handover confirmed! Permanent record logged.');
            window.location.reload();
        } else {
            alert(d.message || 'Error completing handover.');
        }
    });
}
</script>
