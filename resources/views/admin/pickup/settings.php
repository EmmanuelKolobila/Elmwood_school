<?php
use App\Helpers\View;
$campusLat = (float)($campus['latitude'] ?? 0.34759600);
$campusLng = (float)($campus['longitude'] ?? 32.58252000);
$approachingKm = (float)($campus['approaching_distance_km'] ?? 1.00);
$geofenceMeters = (int)($campus['campus_geofence_meters'] ?? 120);
?>
<!-- Leaflet.js Map CSS & JS -->
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

<div class="row align-items-center mb-4">
    <div class="col-md-7">
        <h2 class="h4 fw-bold mb-1" style="color: var(--eis-primary);">
            <i class="fa-solid fa-map-location-dot me-2"></i>Campus GPS &amp; Geofence Settings
        </h2>
        <p class="text-muted small mb-0">Configure school GPS coordinates, approaching radius, and gate arrival geofence</p>
    </div>
    <div class="col-md-5 text-md-end mt-3 mt-md-0 d-flex gap-2 justify-content-md-end">
        <a href="<?= View::url('/admin/pickup') ?>" class="btn btn-light border">
            <i class="fa-solid fa-arrow-left me-1"></i> Pickup Monitor
        </a>
        <a href="<?= View::url('/security/scanner') ?>" class="btn btn-outline-success" target="_blank">
            <i class="fa-solid fa-camera me-1"></i> Gate Scanner
        </a>
    </div>
</div>

<div class="row g-4">
    <!-- Left: Settings Form -->
    <div class="col-lg-5">
        <div class="card border-0 shadow-sm rounded-4 bg-white p-4">
            <h5 class="fw-bold mb-3" style="color: var(--eis-primary);">
                <i class="fa-solid fa-sliders me-2"></i>Geofence Parameters
            </h5>

            <form action="<?= View::url('/admin/pickup/settings/update') ?>" method="POST">
                <?= View::csrfField() ?>
                <div class="row g-3 mb-3">
                    <div class="col-6">
                        <label class="form-label fw-semibold small">Latitude (Decimal) <span class="text-danger">*</span></label>
                        <input type="number" step="0.00000001" name="latitude" id="input-lat" class="form-control" value="<?= $campusLat ?>" required>
                    </div>
                    <div class="col-6">
                        <label class="form-label fw-semibold small">Longitude (Decimal) <span class="text-danger">*</span></label>
                        <input type="number" step="0.00000001" name="longitude" id="input-lng" class="form-control" value="<?= $campusLng ?>" required>
                    </div>
                </div>

                <div class="row g-3 mb-3">
                    <div class="col-6">
                        <label class="form-label fw-semibold small">Approaching Radius (km)</label>
                        <input type="number" step="0.1" min="0.2" max="10.0" name="approaching_distance_km" id="input-approaching" class="form-control" value="<?= $approachingKm ?>" required>
                        <div class="form-text small">Default: 1.0 km (triggers preparation)</div>
                    </div>
                    <div class="col-6">
                        <label class="form-label fw-semibold small">Campus Geofence (meters)</label>
                        <input type="number" step="10" min="20" max="1000" name="campus_geofence_meters" id="input-geofence" class="form-control" value="<?= $geofenceMeters ?>" required>
                        <div class="form-text small">Default: 120m (triggers arrival at gate)</div>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold small">Official Campus Address</label>
                    <textarea name="address" class="form-control" rows="2" required><?= View::e($campus['address'] ?? '') ?></textarea>
                </div>

                <div class="row g-3 mb-4">
                    <div class="col-6">
                        <label class="form-label fw-semibold small">Gate / Contact Phone</label>
                        <input type="text" name="contact_phone" class="form-control" value="<?= View::e($campus['contact_phone'] ?? '') ?>">
                    </div>
                    <div class="col-6">
                        <label class="form-label fw-semibold small">Contact Email</label>
                        <input type="email" name="contact_email" class="form-control" value="<?= View::e($campus['contact_email'] ?? '') ?>">
                    </div>
                </div>

                <button type="submit" class="btn btn-primary-eis w-100 py-2 fw-semibold shadow-sm">
                    <i class="fa-solid fa-save me-1"></i> Save Campus GPS Settings
                </button>
            </form>
        </div>
    </div>

    <!-- Right: Interactive Leaflet OpenStreetMap -->
    <div class="col-lg-7">
        <div class="card border-0 shadow-sm rounded-4 bg-white overflow-hidden p-3 h-100 d-flex flex-column">
            <div class="d-flex justify-content-between align-items-center mb-2 px-2">
                <div>
                    <h6 class="fw-bold mb-0 text-dark">
                        <i class="fa-solid fa-earth-africa me-1 text-primary"></i> Live Interactive Geofence Map
                    </h6>
                    <small class="text-muted">Click anywhere on the map to pin coordinates</small>
                </div>
                <div class="d-flex align-items-center gap-2 small">
                    <span><i class="fa-solid fa-circle text-primary me-1"></i> Approaching (<?= $approachingKm ?>km)</span>
                    <span><i class="fa-solid fa-circle text-success me-1"></i> Gate (<?= $geofenceMeters ?>m)</span>
                </div>
            </div>

            <!-- Map Surface -->
            <div id="campus-map" class="rounded-3 flex-grow-1" style="min-height: 420px; z-index: 1;"></div>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        var defaultLat = <?= $campusLat ?>;
        var defaultLng = <?= $campusLng ?>;
        var approachingRadiusMeters = <?= $approachingKm * 1000 ?>;
        var gateRadiusMeters = <?= $geofenceMeters ?>;

        // Initialize Map
        var map = L.map('campus-map').setView([defaultLat, defaultLng], 15);

        // OpenStreetMap Tile Layer
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            maxZoom: 19,
            attribution: '&copy; OpenStreetMap contributors | Elmwood International School'
        }).addTo(map);

        // School Marker
        var marker = L.marker([defaultLat, defaultLng], { draggable: true }).addTo(map);
        marker.bindPopup('<strong>Elmwood International School</strong><br>Main Campus Gate').openPopup();

        // Approaching 1km Circle (Blue)
        var approachingCircle = L.circle([defaultLat, defaultLng], {
            color: '#3b82f6',
            fillColor: '#3b82f6',
            fillOpacity: 0.1,
            radius: approachingRadiusMeters,
            dashArray: '5, 5'
        }).addTo(map);

        // Campus Gate 120m Circle (Green)
        var gateCircle = L.circle([defaultLat, defaultLng], {
            color: '#10b981',
            fillColor: '#10b981',
            fillOpacity: 0.25,
            radius: gateRadiusMeters
        }).addTo(map);

        // Handle Map Click to update coordinates
        map.on('click', function(e) {
            updateCoordinates(e.latlng.lat, e.latlng.lng);
        });

        // Handle Marker Drag
        marker.on('dragend', function(e) {
            var pos = marker.getLatLng();
            updateCoordinates(pos.lat, pos.lng);
        });

        function updateCoordinates(lat, lng) {
            marker.setLatLng([lat, lng]);
            approachingCircle.setLatLng([lat, lng]);
            gateCircle.setLatLng([lat, lng]);

            document.getElementById('input-lat').value = lat.toFixed(8);
            document.getElementById('input-lng').value = lng.toFixed(8);
        }

        // Handle Input Changes
        document.getElementById('input-lat').addEventListener('change', function() {
            var lat = parseFloat(this.value);
            var lng = parseFloat(document.getElementById('input-lng').value);
            if (!isNaN(lat) && !isNaN(lng)) updateCoordinates(lat, lng);
        });

        document.getElementById('input-lng').addEventListener('change', function() {
            var lat = parseFloat(document.getElementById('input-lat').value);
            var lng = parseFloat(this.value);
            if (!isNaN(lat) && !isNaN(lng)) updateCoordinates(lat, lng);
        });

        document.getElementById('input-approaching').addEventListener('change', function() {
            var km = parseFloat(this.value);
            if (!isNaN(km)) {
                approachingCircle.setRadius(km * 1000);
            }
        });

        document.getElementById('input-geofence').addEventListener('change', function() {
            var m = parseInt(this.value);
            if (!isNaN(m)) {
                gateCircle.setRadius(m);
            }
        });
    });
</script>
