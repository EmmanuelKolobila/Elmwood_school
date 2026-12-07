<?php
use App\Helpers\View;
use App\Models\LiveActivityPost;

$statusMeta = LiveActivityPost::STATUS_META;
$maxPics = (int)($settings['max_pictures_per_post'] ?? 12);
$maxVids = (int)($settings['max_videos_per_post'] ?? 3);
$maxVidSec = (int)($settings['max_video_duration_seconds'] ?? 90);
$maxMb = (int)($settings['max_upload_size_mb'] ?? 35);
?>
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <div>
        <h3 class="fw-bold mb-1" style="color:#5d7936;"><i class="fa-solid fa-camera-retro me-2"></i>Live School Activities &amp; Media Studio</h3>
        <p class="text-muted small mb-0">Capture photos, record short activity videos, tag consented students, and share securely with parents.</p>
    </div>
</div>

<?php if (empty($cap['allowed'])): ?>
    <div class="card border-0 shadow-sm text-center p-5" style="border-radius:16px;">
        <div class="mb-3"><i class="fa-solid fa-lock text-muted fa-3x"></i></div>
        <h5 class="fw-bold">Live Activities Unavailable</h5>
        <p class="text-muted small mx-auto mb-0" style="max-width:520px;"><?= View::e($cap['reason'] ?? 'You do not currently have permission to use Live School Activities.') ?></p>
    </div>
<?php else: ?>
    <!-- Composer + Mobile Camera/Video Studio -->
    <div class="row g-4 mb-4">
        <div class="col-lg-7">
            <div class="card border-0 shadow-sm" style="border-radius:16px;">
                <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                    <h6 class="fw-bold mb-0"><i class="fa-solid fa-pen-to-square text-success me-1"></i> Create Activity Update</h6>
                    <span class="badge bg-light text-dark border">
                        Mode: <?= !empty($cap['can_publish_immediately']) ? 'Immediate Publish Allowed' : 'Requires Admin Approval' ?>
                    </span>
                </div>
                <form id="liveActivityForm" method="POST" action="<?= View::url('/teacher/live-activities/save') ?>" enctype="multipart/form-data" class="card-body">
                    <?= View::csrfField() ?>
                    <div class="row g-2 mb-2">
                        <div class="col-md-4">
                            <label class="form-label small fw-semibold mb-1">Academic Year</label>
                            <select name="academic_year_id" id="actYearId" class="form-select form-select-sm" required>
                                <?php foreach ($years as $y): ?>
                                    <option value="<?= (int)$y['id'] ?>" <?= (int)$y['id'] === (int)$yearId ? 'selected' : '' ?>><?= View::e($y['name']) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-semibold mb-1">Term</label>
                            <select name="term_id" id="actTermId" class="form-select form-select-sm" required>
                                <?php foreach ($terms as $t): ?>
                                    <option value="<?= (int)$t['id'] ?>" <?= (int)$t['id'] === (int)$termId ? 'selected' : '' ?>><?= View::e($t['name']) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-semibold mb-1">Activity Date</label>
                            <input type="date" name="activity_date" id="actDate" value="<?= date('Y-m-d') ?>" class="form-control form-control-sm" required>
                        </div>
                    </div>

                    <div class="row g-2 mb-2">
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold mb-1">Assigned Class *</label>
                            <select name="class_id" id="actClassId" class="form-select form-select-sm" onchange="loadClassStudents(this.value)" required>
                                <?php foreach ($cap['classes'] as $cl): ?>
                                    <option value="<?= (int)$cl['id'] ?>"><?= View::e(($cl['nickname'] ?: $cl['name']) . ' (' . $cl['name'] . ')') ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold mb-1">Activity Category *</label>
                            <select name="category_id" id="actCategoryId" class="form-select form-select-sm" required>
                                <?php foreach ($categories as $cat): ?>
                                    <option value="<?= (int)$cat['id'] ?>"><?= View::e($cat['name']) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>

                    <div class="mb-2">
                        <label class="form-label small fw-semibold mb-1">Activity Title *</label>
                        <input type="text" name="title" id="actTitle" class="form-control form-control-sm" required placeholder="e.g. Science Leaf Observation Walk">
                    </div>

                    <div class="mb-2">
                        <label class="form-label small fw-semibold mb-1">Activity Description / Parent Caption *</label>
                        <textarea name="description" id="actDescription" rows="3" class="form-control form-control-sm" required placeholder="Describe what students explored and learned today..."></textarea>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-semibold mb-1">Optional Teacher Note</label>
                        <input type="text" name="teacher_note" id="actTeacherNote" class="form-control form-control-sm" placeholder="Optional note for parents or reviewing admin...">
                    </div>

                    <!-- Student Selection & Consent Enforcement Box -->
                    <div class="p-3 rounded mb-3" style="background:#fafaea; border:1px solid #d9e2c8;">
                        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-2">
                            <span class="small fw-bold" style="color:#5d7936;"><i class="fa-solid fa-children me-1"></i> Select Students &amp; Verify Consent</span>
                            <div class="d-flex align-items-center gap-2">
                                <label class="form-check mb-0 small" id="entireClassWrap" style="display:none;">
                                    <input class="form-check-input" type="checkbox" id="shareEntireClassChk" onchange="toggleEntireClass(this.checked)">
                                    <span class="fw-semibold">Select Entire Class</span>
                                </label>
                                <input type="hidden" name="share_scope" id="shareScopeInput" value="selected_students">
                            </div>
                        </div>
                        <div id="consentSummaryHint" class="small text-muted mb-2">Loading registered students...</div>
                        <div id="studentsChecklist" class="row g-2" style="max-height:220px; overflow-y:auto;"></div>
                    </div>

                    <!-- Upload Progress & Status Feedback -->
                    <div id="uploadFeedback" class="mb-3" style="display:none;">
                        <div class="progress mb-1" style="height:10px;">
                            <div id="uploadProgressBar" class="progress-bar progress-bar-striped progress-bar-animated" style="width:0%; background:#5d7936;"></div>
                        </div>
                        <div id="uploadStatusMsg" class="small fw-semibold">Uploading...</div>
                    </div>

                    <!-- Queued Media Previews inside Form -->
                    <div class="mb-3">
                        <div class="d-flex justify-content-between align-items-center mb-1">
                            <span class="small fw-bold">Queued Media Items (<span id="queuedCount">0</span>)</span>
                            <button type="button" class="btn btn-xs btn-outline-primary" onclick="openPostPreview()">
                                <i class="fa-solid fa-eye me-1"></i> Preview Full Post
                            </button>
                        </div>
                        <div id="queuedMediaGrid" class="row g-2">
                            <div class="col-12 small text-muted fst-italic" id="noMediaHint">No pictures or videos attached yet. Use the Camera &amp; Video Studio or Upload buttons.</div>
                        </div>
                    </div>

                    <div class="d-flex flex-wrap gap-2 pt-2 border-top">
                        <button type="button" onclick="submitActivityAjax('draft')" class="btn btn-sm btn-outline-secondary fw-semibold">
                            <i class="fa-regular fa-floppy-disk me-1"></i> Save Draft
                        </button>
                        <button type="button" onclick="submitActivityAjax('submit')" class="btn btn-sm text-dark fw-semibold" style="background:#a3d9f9;">
                            <i class="fa-solid fa-paper-plane me-1"></i> Submit for Approval
                        </button>
                        <?php if (!empty($cap['can_publish_immediately'])): ?>
                            <button type="button" onclick="submitActivityAjax('publish')" class="btn btn-sm text-white fw-semibold" style="background:#5d7936;">
                                <i class="fa-solid fa-globe me-1"></i> Publish Now
                            </button>
                        <?php endif; ?>
                        <button type="button" onclick="resetComposer()" class="btn btn-sm btn-link text-muted ms-auto">Cancel / Clear</button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Mobile Camera & Video Capture Studio -->
        <div class="col-lg-5">
            <div class="card border-0 shadow-sm h-100" style="border-radius:16px;">
                <div class="card-header bg-white py-3">
                    <h6 class="fw-bold mb-0"><i class="fa-solid fa-mobile-screen-button text-success me-1"></i> Camera &amp; Video Studio</h6>
                    <small class="text-muted">Max <?= $maxPics ?> pics &bull; Max <?= $maxVids ?> videos (<?= $maxVidSec ?>s, <?= $maxMb ?>MB)</small>
                </div>
                <div class="card-body">
                    <?php if (empty($cap['can_upload_pictures']) && empty($cap['can_upload_videos'])): ?>
                        <div class="alert alert-warning small">Both picture and video uploads are disabled for your account or class.</div>
                    <?php else: ?>
                        <!-- Camera Live Viewfinder -->
                        <div class="rounded overflow-hidden bg-dark position-relative mb-3" style="aspect-ratio:4/3;">
                            <video id="cameraStreamVideo" autoplay playsinline muted class="w-100 h-100" style="object-fit:cover; display:none;"></video>
                            <img id="capturedPhotoPreview" alt="Captured preview" class="w-100 h-100" style="object-fit:contain; display:none;">
                            <video id="recordedVideoPreview" controls playsinline class="w-100 h-100" style="display:none;"></video>
                            <div id="cameraPlaceholder" class="w-100 h-100 d-flex flex-column justify-content-center align-items-center text-white p-3 text-center">
                                <i class="fa-solid fa-camera fa-2x mb-2 opacity-75"></i>
                                <div class="small fw-semibold">Tap "Open Live Camera" to capture photos or record clips directly on your phone.</div>
                                <div id="secureContextWarn" class="small text-warning mt-1" style="display:none;"></div>
                            </div>
                            <div id="recBadge" class="position-absolute top-0 start-0 m-2 badge bg-danger" style="display:none;">
                                <i class="fa-solid fa-circle me-1"></i> REC <span id="recTimer">00:00</span>
                            </div>
                        </div>

                        <!-- One-Handed Mobile Action Buttons -->
                        <div class="d-grid gap-2 mb-3">
                            <div class="d-flex gap-2">
                                <button type="button" id="btnOpenCamera" onclick="startLiveCamera()" class="btn btn-sm text-white fw-semibold flex-grow-1" style="background:#5d7936; min-height:42px;">
                                    <i class="fa-solid fa-video me-1"></i> Open Live Camera
                                </button>
                                <button type="button" id="btnSwitchCamera" onclick="switchCameraFacing()" class="btn btn-sm btn-outline-secondary" style="display:none; min-height:42px;" title="Switch Front/Rear">
                                    <i class="fa-solid fa-camera-rotate"></i>
                                </button>
                                <button type="button" id="btnStopCamera" onclick="stopLiveCamera()" class="btn btn-sm btn-outline-danger" style="display:none; min-height:42px;">
                                    <i class="fa-solid fa-power-off"></i>
                                </button>
                            </div>

                            <?php if (!empty($cap['can_upload_pictures'])): ?>
                                <div class="d-flex gap-2" id="photoCaptureControls" style="display:none !important;">
                                    <button type="button" onclick="capturePhotoFrame()" class="btn btn-sm btn-primary fw-semibold flex-grow-1" style="min-height:42px;">
                                        <i class="fa-solid fa-camera me-1"></i> Capture Picture
                                    </button>
                                </div>
                                <div class="d-flex gap-2" id="photoReviewControls" style="display:none !important;">
                                    <button type="button" onclick="acceptCapturedPhoto()" class="btn btn-sm btn-success fw-semibold flex-grow-1" style="min-height:42px;">
                                        <i class="fa-solid fa-check me-1"></i> Accept &amp; Add Photo
                                    </button>
                                    <button type="button" onclick="retakeCamera()" class="btn btn-sm btn-outline-warning" style="min-height:42px;">Retake</button>
                                </div>
                            <?php endif; ?>

                            <?php if (!empty($cap['can_upload_videos'])): ?>
                                <div class="d-flex gap-2" id="videoRecordControls" style="display:none !important;">
                                    <button type="button" id="btnStartRec" onclick="startVideoRecording()" class="btn btn-sm btn-danger fw-semibold flex-grow-1" style="min-height:42px;">
                                        <i class="fa-solid fa-record-vinyl me-1"></i> Start Video Recording
                                    </button>
                                    <button type="button" id="btnStopRec" onclick="stopVideoRecording()" class="btn btn-sm btn-dark fw-semibold flex-grow-1" style="display:none; min-height:42px;">
                                        <i class="fa-solid fa-stop me-1"></i> Stop Recording
                                    </button>
                                </div>
                                <div class="d-flex gap-2" id="videoReviewControls" style="display:none !important;">
                                    <button type="button" onclick="acceptRecordedVideo()" class="btn btn-sm btn-success fw-semibold flex-grow-1" style="min-height:42px;">
                                        <i class="fa-solid fa-check me-1"></i> Save &amp; Add Video
                                    </button>
                                    <button type="button" onclick="retakeCamera()" class="btn btn-sm btn-outline-warning" style="min-height:42px;">Retake</button>
                                </div>
                            <?php endif; ?>
                        </div>

                        <!-- Native Mobile Fallback & Device File Upload -->
                        <div class="p-3 rounded" style="background:#fafaea; border:1px dashed #9cb37d;">
                            <div class="small fw-bold mb-2">Upload / Native Mobile Camera Fallback</div>
                            <div class="d-flex flex-wrap gap-2">
                                <?php if (!empty($cap['can_upload_pictures'])): ?>
                                    <label class="btn btn-sm btn-outline-success flex-grow-1 mb-0">
                                        <i class="fa-solid fa-image me-1"></i> Camera / Pick Photos
                                        <input type="file" accept="image/jpeg,image/png,image/webp" capture="environment" multiple class="d-none" onchange="handleFileInput(this.files, 'image')">
                                    </label>
                                <?php endif; ?>
                                <?php if (!empty($cap['can_upload_videos'])): ?>
                                    <label class="btn btn-sm btn-outline-primary flex-grow-1 mb-0">
                                        <i class="fa-solid fa-film me-1"></i> Record / Pick Videos
                                        <input type="file" accept="video/mp4,video/webm,video/quicktime" capture="camcorder" multiple class="d-none" onchange="handleFileInput(this.files, 'video')">
                                    </label>
                                <?php endif; ?>
                            </div>
                            <div id="cameraErrorMsg" class="small text-danger mt-2"></div>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <!-- Teacher's Activity History & Replies -->
    <div class="card border-0 shadow-sm" style="border-radius:16px;">
        <div class="card-header bg-white py-3"><h6 class="fw-bold mb-0"><i class="fa-solid fa-clock-rotate-left text-primary me-1"></i> My Activity Posts</h6></div>
        <div class="card-body">
            <?php if (empty($myPosts)): ?>
                <p class="text-muted small mb-0">You have not created any activity posts yet.</p>
            <?php else: ?>
                <div class="row g-3">
                    <?php foreach ($myPosts as $mp):
                        $sm = $statusMeta[$mp['status']] ?? ['label' => $mp['status'], 'badge' => 'secondary'];
                    ?>
                        <div class="col-md-6">
                            <div class="border rounded p-3 h-100" style="border-radius:12px;">
                                <div class="d-flex justify-content-between align-items-start gap-2 mb-2">
                                    <div>
                                        <h6 class="fw-bold mb-0"><?= View::e($mp['title']) ?></h6>
                                        <small class="text-muted"><?= View::e(($mp['class_nickname'] ?: $mp['class_name']) . ' · ' . $mp['category_name'] . ' · ' . View::formatDate($mp['activity_date'])) ?></small>
                                    </div>
                                    <span class="badge bg-<?= $sm['badge'] ?>"><?= View::e($sm['label']) ?></span>
                                </div>
                                <p class="small text-muted mb-2"><?= View::e(mb_strimwidth($mp['description'], 0, 140, '...')) ?></p>
                                <?php if (!empty($mp['admin_notes'])): ?>
                                    <div class="alert alert-warning py-1 px-2 small mb-2"><strong>Admin Note:</strong> <?= View::e($mp['admin_notes']) ?></div>
                                <?php endif; ?>
                                <div class="d-flex flex-wrap gap-2 align-items-center mb-2">
                                    <span class="badge bg-light text-dark border"><?= (int)$mp['image_count'] ?> photo(s)</span>
                                    <span class="badge bg-light text-dark border"><?= (int)$mp['video_count'] ?> video(s)</span>
                                    <?php if (in_array($mp['status'], ['DRAFT', 'RETURNED'], true)): ?>
                                        <form method="POST" action="<?= View::url('/teacher/live-activities/submit/' . (int)$mp['id']) ?>" class="ms-auto d-flex gap-1">
                                            <?= View::csrfField() ?>
                                            <button type="submit" name="mode" value="submit" class="btn btn-xs btn-primary">Submit</button>
                                            <?php if (!empty($cap['can_publish_immediately'])): ?>
                                                <button type="submit" name="mode" value="publish" class="btn btn-xs text-white" style="background:#5d7936;">Publish</button>
                                            <?php endif; ?>
                                        </form>
                                    <?php endif; ?>
                                </div>
                                <?php if (!empty($mp['comments']) && !empty($cap['can_reply_comments'])): ?>
                                    <div class="border-top pt-2 small">
                                        <?php foreach ($mp['comments'] as $cm): ?>
                                            <div class="mb-1"><strong><?= View::e($cm['first_name']) ?>:</strong> <?= View::e($cm['comment_text']) ?></div>
                                        <?php endforeach; ?>
                                        <form method="POST" action="<?= View::url('/teacher/live-activities/comment/' . (int)$mp['id']) ?>" class="d-flex gap-1 mt-1">
                                            <?= View::csrfField() ?>
                                            <input type="text" name="comment_text" class="form-control form-control-sm" placeholder="Reply to parents..." required>
                                            <button type="submit" class="btn btn-sm btn-outline-success">Reply</button>
                                        </form>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
<?php endif; ?>

<!-- Preview Post Modal -->
<div class="modal fade" id="postPreviewModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content" style="border-radius:16px;">
            <div class="modal-header">
                <h5 class="modal-title fw-bold">Activity Post Preview</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" id="postPreviewBody"></div>
        </div>
    </div>
</div>

<script>
const CFG = {
    maxPics: <?= $maxPics ?>,
    maxVids: <?= $maxVids ?>,
    maxVidSec: <?= $maxVidSec ?>,
    maxBytes: <?= $maxMb * 1024 * 1024 ?>,
    canPics: <?= !empty($cap['can_upload_pictures']) ? 'true' : 'false' ?>,
    canVids: <?= !empty($cap['can_upload_videos']) ? 'true' : 'false' ?>,
    csrf: document.querySelector('meta[name="csrf-token"]')?.content || ''
};

let queuedItems = []; // { id, type:'image'|'video', file:File, url:string, caption:string, duration:number|null, thumbBlob:Blob|null }
let mediaStream = null;
let facingMode = 'environment';
let mediaRecorder = null;
let recChunks = [];
let recSeconds = 0;
let recInterval = null;
let pendingPhotoBlob = null;
let pendingVideoBlob = null;
let pendingVideoMime = 'video/mp4';
let pendingVideoDur = 0;
let classConsentMeta = {};

document.addEventListener('DOMContentLoaded', () => {
    const clsSel = document.getElementById('actClassId');
    if (clsSel && clsSel.value) {
        loadClassStudents(clsSel.value);
    }
    if (!window.isSecureContext && location.hostname !== 'localhost' && location.hostname !== '127.0.0.1') {
        const w = document.getElementById('secureContextWarn');
        if (w) {
            w.style.display = 'block';
            w.textContent = 'Camera APIs require HTTPS. Use the fallback camera buttons below or access via HTTPS.';
        }
    }
});

async function loadClassStudents(classId) {
    const listEl = document.getElementById('studentsChecklist');
    const hintEl = document.getElementById('consentSummaryHint');
    const entireWrap = document.getElementById('entireClassWrap');
    const entireChk = document.getElementById('shareEntireClassChk');
    if (!listEl) return;

    listEl.innerHTML = '<div class="col-12 small text-muted">Loading students...</div>';
    try {
        const res = await fetch('<?= View::url('/teacher/live-activities/class-students') ?>/' + classId);
        const data = await res.json();
        if (!data.success) {
            listEl.innerHTML = `<div class="col-12 small text-danger">${data.message}</div>`;
            return;
        }
        classConsentMeta = data;
        const students = data.students || [];
        if (entireWrap) {
            const canAll = data.allow_entire_class && (data.all_consented_photos || data.all_consented_videos);
            entireWrap.style.display = canAll ? 'block' : 'none';
            if (entireChk) entireChk.checked = false;
            document.getElementById('shareScopeInput').value = 'selected_students';
        }

        let grantedCount = 0;
        listEl.innerHTML = students.map(st => {
            const ok = st.consent_status === 'Granted';
            if (ok) grantedCount++;
            const badge = ok
                ? `<span class="badge bg-success-subtle text-success border border-success-subtle">Consented (${st.allow_photos==1?'P':''}${st.allow_videos==1?'/V':''})</span>`
                : `<span class="badge bg-danger-subtle text-danger border border-danger-subtle">${st.consent_status}</span>`;
            return `
                <div class="col-sm-6">
                    <label class="d-flex align-items-center justify-content-between p-2 bg-white rounded border small cursor-pointer">
                        <span>
                            <input type="checkbox" class="form-check-input me-2 student-chk" name="student_ids[]" value="${st.id}" ${ok ? '' : ''}>
                            <strong>${escapeHtml(st.first_name + ' ' + st.last_name)}</strong>
                        </span>
                        ${badge}
                    </label>
                </div>`;
        }).join('') || '<div class="col-12 small text-muted">No active students in this class.</div>';

        hintEl.innerHTML = `${grantedCount} of ${students.length} students currently have Granted media consent.` +
            (!data.allow_entire_class || (!data.all_consented_photos && !data.all_consented_videos)
                ? ' Select-All is hidden until all students in this class hold active group consent.' : '');
    } catch (e) {
        listEl.innerHTML = '<div class="col-12 small text-danger">Failed to load class students.</div>';
    }
}

function toggleEntireClass(checked) {
    document.getElementById('shareScopeInput').value = checked ? 'entire_class' : 'selected_students';
    document.querySelectorAll('.student-chk').forEach(c => { c.checked = checked; c.disabled = checked; });
}

function setCamUi(state) {
    const vid = document.getElementById('cameraStreamVideo');
    const imgP = document.getElementById('capturedPhotoPreview');
    const vidP = document.getElementById('recordedVideoPreview');
    const ph = document.getElementById('cameraPlaceholder');
    const sw = document.getElementById('btnSwitchCamera');
    const st = document.getElementById('btnStopCamera');
    const pCtrl = document.getElementById('photoCaptureControls');
    const pRev  = document.getElementById('photoReviewControls');
    const vCtrl = document.getElementById('videoRecordControls');
    const vRev  = document.getElementById('videoReviewControls');

    [vid, imgP, vidP, ph].forEach(el => { if (el) el.style.display = 'none'; });
    [pCtrl, pRev, vCtrl, vRev].forEach(el => { if (el) el.setAttribute('style', 'display:none !important;'); });

    if (state === 'idle') {
        if (ph) ph.style.display = 'flex';
        if (sw) sw.style.display = 'none';
        if (st) st.style.display = 'none';
    } else if (state === 'live') {
        if (vid) vid.style.display = 'block';
        if (sw) sw.style.display = 'inline-block';
        if (st) st.style.display = 'inline-block';
        if (pCtrl) pCtrl.setAttribute('style', 'display:flex !important;');
        if (vCtrl) vCtrl.setAttribute('style', 'display:flex !important;');
    } else if (state === 'photo_review') {
        if (imgP) imgP.style.display = 'block';
        if (pRev) pRev.setAttribute('style', 'display:flex !important;');
    } else if (state === 'video_review') {
        if (vidP) vidP.style.display = 'block';
        if (vRev) vRev.setAttribute('style', 'display:flex !important;');
    }
}

async function startLiveCamera() {
    const errEl = document.getElementById('cameraErrorMsg');
    if (errEl) errEl.textContent = '';

    if (!navigator.mediaDevices || !navigator.mediaDevices.getUserMedia) {
        if (errEl) errEl.textContent = 'Live browser camera API unavailable here. Use the "Camera / Pick Photos" or "Record / Pick Videos" buttons.';
        return;
    }

    stopLiveCamera();
    try {
        mediaStream = await navigator.mediaDevices.getUserMedia({
            video: { facingMode: { ideal: facingMode }, width: { ideal: 1280 }, height: { ideal: 720 } },
            audio: CFG.canVids
        });
        const vid = document.getElementById('cameraStreamVideo');
        vid.srcObject = mediaStream;
        await vid.play();
        setCamUi('live');
    } catch (err) {
        if (errEl) errEl.textContent = 'Camera permission denied or device camera unavailable (' + (err.message || err.name) + '). You can still use the fallback file/camera upload buttons.';
        setCamUi('idle');
    }
}

function switchCameraFacing() {
    facingMode = facingMode === 'environment' ? 'user' : 'environment';
    startLiveCamera();
}

function stopLiveCamera() {
    if (mediaRecorder && mediaRecorder.state === 'recording') {
        mediaRecorder.stop();
    }
    if (mediaStream) {
        mediaStream.getTracks().forEach(t => t.stop());
        mediaStream = null;
    }
    clearInterval(recInterval);
    document.getElementById('recBadge').style.display = 'none';
    setCamUi('idle');
}

function retakeCamera() {
    pendingPhotoBlob = null;
    pendingVideoBlob = null;
    if (mediaStream) {
        setCamUi('live');
    } else {
        startLiveCamera();
    }
}

function capturePhotoFrame() {
    const vid = document.getElementById('cameraStreamVideo');
    if (!vid || !vid.videoWidth) return;
    const canvas = document.createElement('canvas');
    canvas.width = vid.videoWidth;
    canvas.height = vid.videoHeight;
    canvas.getContext('2d').drawImage(vid, 0, 0);
    canvas.toBlob(blob => {
        pendingPhotoBlob = blob;
        document.getElementById('capturedPhotoPreview').src = URL.createObjectURL(blob);
        setCamUi('photo_review');
    }, 'image/jpeg', 0.88);
}

function acceptCapturedPhoto() {
    if (!pendingPhotoBlob) return;
    const file = new File([pendingPhotoBlob], 'photo_' + Date.now() + '.jpg', { type: 'image/jpeg' });
    addQueuedMedia(file, 'image', null, pendingPhotoBlob);
    pendingPhotoBlob = null;
    setCamUi('live');
}

function pickSupportedVideoMime() {
    if (typeof MediaRecorder === 'undefined') return null;
    const candidates = ['video/mp4;codecs=avc1', 'video/mp4', 'video/webm;codecs=vp9', 'video/webm;codecs=vp8', 'video/webm'];
    for (const m of candidates) {
        if (MediaRecorder.isTypeSupported(m)) return m;
    }
    return '';
}

function startVideoRecording() {
    const errEl = document.getElementById('cameraErrorMsg');
    if (errEl) errEl.textContent = '';
    if (!mediaStream || typeof MediaRecorder === 'undefined') {
        if (errEl) errEl.textContent = 'MediaRecorder is unsupported on this browser. Please use the "Record / Pick Videos" button below.';
        return;
    }
    const mime = pickSupportedVideoMime();
    try {
        mediaRecorder = mime ? new MediaRecorder(mediaStream, { mimeType: mime }) : new MediaRecorder(mediaStream);
    } catch (e) {
        if (errEl) errEl.textContent = 'Video recording failed to initialize on this device (' + e.message + '). Use fallback video picker.';
        return;
    }

    pendingVideoMime = (mediaRecorder.mimeType || mime || 'video/webm').split(';')[0];
    recChunks = [];
    recSeconds = 0;
    mediaRecorder.ondataavailable = e => { if (e.data && e.data.size > 0) recChunks.push(e.data); };
    mediaRecorder.onstop = () => {
        clearInterval(recInterval);
        document.getElementById('recBadge').style.display = 'none';
        document.getElementById('btnStartRec').style.display = 'inline-block';
        document.getElementById('btnStopRec').style.display = 'none';

        pendingVideoBlob = new Blob(recChunks, { type: pendingVideoMime });
        pendingVideoDur = Math.max(1, recSeconds);
        const preview = document.getElementById('recordedVideoPreview');
        preview.src = URL.createObjectURL(pendingVideoBlob);
        setCamUi('video_review');
    };

    mediaRecorder.start(500);
    document.getElementById('recBadge').style.display = 'inline-block';
    document.getElementById('btnStartRec').style.display = 'none';
    document.getElementById('btnStopRec').style.display = 'inline-block';

    recInterval = setInterval(() => {
        recSeconds++;
        const mm = String(Math.floor(recSeconds / 60)).padStart(2, '0');
        const ss = String(recSeconds % 60).padStart(2, '0');
        document.getElementById('recTimer').textContent = `${mm}:${ss}`;
        if (recSeconds >= CFG.maxVidSec) {
            stopVideoRecording();
        }
    }, 1000);
}

function stopVideoRecording() {
    if (mediaRecorder && mediaRecorder.state === 'recording') {
        mediaRecorder.stop();
    }
}

async function generateVideoPoster(videoFile) {
    return new Promise(resolve => {
        const v = document.createElement('video');
        v.muted = true;
        v.playsInline = true;
        v.preload = 'metadata';
        v.src = URL.createObjectURL(videoFile);
        v.onloadeddata = () => { v.currentTime = Math.min(0.5, (v.duration || 1) / 2); };
        v.onseeked = () => {
            const c = document.createElement('canvas');
            c.width = Math.min(480, v.videoWidth || 480);
            c.height = Math.min(360, v.videoHeight || 360);
            c.getContext('2d').drawImage(v, 0, 0, c.width, c.height);
            c.toBlob(b => resolve({ thumb: b, duration: Math.round(v.duration || 0) }), 'image/jpeg', 0.8);
        };
        v.onerror = () => resolve({ thumb: null, duration: null });
    });
}

async function acceptRecordedVideo() {
    if (!pendingVideoBlob) return;
    const ext = pendingVideoMime.includes('mp4') ? 'mp4' : 'webm';
    const file = new File([pendingVideoBlob], 'video_' + Date.now() + '.' + ext, { type: pendingVideoMime });
    const meta = await generateVideoPoster(file);
    addQueuedMedia(file, 'video', pendingVideoDur || meta.duration, meta.thumb);
    pendingVideoBlob = null;
    setCamUi('live');
}

async function handleFileInput(files, kind) {
    const errEl = document.getElementById('cameraErrorMsg');
    if (errEl) errEl.textContent = '';
    for (const file of files) {
        if (file.size > CFG.maxBytes) {
            if (errEl) errEl.textContent = `${file.name} exceeds maximum ${Math.round(CFG.maxBytes / 1048576)}MB upload limit.`;
            continue;
        }
        if (kind === 'video') {
            const meta = await generateVideoPoster(file);
            if (meta.duration && meta.duration > CFG.maxVidSec) {
                if (errEl) errEl.textContent = `${file.name} duration (${meta.duration}s) exceeds max ${CFG.maxVidSec}s.`;
                continue;
            }
            addQueuedMedia(file, 'video', meta.duration, meta.thumb);
        } else {
            addQueuedMedia(file, 'image', null, null);
        }
    }
}

function addQueuedMedia(file, type, duration, thumbBlob) {
    const picCnt = queuedItems.filter(i => i.type === 'image').length;
    const vidCnt = queuedItems.filter(i => i.type === 'video').length;
    const errEl = document.getElementById('cameraErrorMsg');

    if (type === 'image' && picCnt >= CFG.maxPics) {
        if (errEl) errEl.textContent = `Maximum ${CFG.maxPics} pictures allowed per post.`;
        return;
    }
    if (type === 'video' && vidCnt >= CFG.maxVids) {
        if (errEl) errEl.textContent = `Maximum ${CFG.maxVids} videos allowed per post.`;
        return;
    }

    queuedItems.push({
        id: 'q_' + Date.now() + '_' + Math.random().toString(36).slice(2, 6),
        type, file, url: URL.createObjectURL(file), caption: '', duration, thumbBlob
    });
    renderQueue();
}

function removeQueuedItem(id) {
    queuedItems = queuedItems.filter(i => i.id !== id);
    renderQueue();
}

function renderQueue() {
    const grid = document.getElementById('queuedMediaGrid');
    document.getElementById('queuedCount').textContent = queuedItems.length;
    if (!queuedItems.length) {
        grid.innerHTML = '<div class="col-12 small text-muted fst-italic">No pictures or videos attached yet.</div>';
        return;
    }
    grid.innerHTML = queuedItems.map((it, idx) => `
        <div class="col-6 col-sm-4">
            <div class="border rounded p-1 bg-light position-relative">
                ${it.type === 'image'
                    ? `<img src="${it.url}" class="w-100 rounded" style="height:105px;object-fit:cover;">`
                    : `<video src="${it.url}" controls class="w-100 rounded" style="height:105px;background:#000;"></video>`}
                <button type="button" onclick="removeQueuedItem('${it.id}')" class="btn btn-xs btn-danger position-absolute top-0 end-0 m-1"><i class="fa-solid fa-xmark"></i></button>
                <input type="text" class="form-control form-control-sm mt-1" placeholder="Caption..." value="${escapeHtml(it.caption)}" onchange="queuedItems[${idx}].caption=this.value">
            </div>
        </div>
    `).join('');
}

function openPostPreview() {
    const title = document.getElementById('actTitle').value || '(No title yet)';
    const desc = document.getElementById('actDescription').value || '(No description yet)';
    const mediaHtml = queuedItems.map(it => it.type === 'image'
        ? `<div class="col-6"><img src="${it.url}" class="img-fluid rounded w-100" style="max-height:220px;object-fit:cover;"><div class="small text-muted">${escapeHtml(it.caption)}</div></div>`
        : `<div class="col-12"><video src="${it.url}" controls class="w-100 rounded" style="max-height:260px;"></video></div>`
    ).join('');
    document.getElementById('postPreviewBody').innerHTML = `
        <h5 class="fw-bold" style="color:#5d7936;">${escapeHtml(title)}</h5>
        <p>${escapeHtml(desc)}</p>
        <div class="row g-2">${mediaHtml || '<div class="col-12 text-muted small">No media attached</div>'}</div>`;
    new bootstrap.Modal(document.getElementById('postPreviewModal')).show();
}

function submitActivityAjax(mode) {
    const form = document.getElementById('liveActivityForm');
    if (!form.reportValidity()) return;

    const fd = new FormData(form);
    fd.set('action_mode', mode);
    fd.set('allow_text_only', queuedItems.length === 0 ? '1' : '');

    queuedItems.forEach((it, idx) => {
        fd.append('media[]', it.file, it.file.name);
        fd.append('media_captions[]', it.caption || '');
        fd.append('media_durations[]', it.duration ? String(it.duration) : '');
        if (it.thumbBlob) {
            fd.append('thumbs[' + idx + ']', it.thumbBlob, 'thumb_' + idx + '.jpg');
        }
    });

    const fb = document.getElementById('uploadFeedback');
    const bar = document.getElementById('uploadProgressBar');
    const msg = document.getElementById('uploadStatusMsg');
    fb.style.display = 'block';
    bar.style.width = '5%';
    msg.className = 'small fw-semibold text-dark';
    msg.textContent = 'Uploading media & verifying consent...';

    const xhr = new XMLHttpRequest();
    xhr.open('POST', form.action, true);
    xhr.setRequestHeader('X-Requested-With', 'XMLHttpRequest');
    xhr.setRequestHeader('Accept', 'application/json');

    xhr.upload.onprogress = e => {
        if (e.lengthComputable) {
            const pct = Math.round((e.loaded / e.total) * 100);
            bar.style.width = pct + '%';
            msg.textContent = `Uploading: ${pct}%`;
        }
    };
    xhr.onload = () => {
        try {
            const data = JSON.parse(xhr.responseText);
            if (data.success) {
                bar.style.width = '100%';
                msg.className = 'small fw-semibold text-success';
                msg.textContent = data.message;
                setTimeout(() => { window.location.href = data.redirect || '<?= View::url('/teacher/live-activities') ?>'; }, 700);
            } else {
                msg.className = 'small fw-semibold text-danger';
                msg.textContent = data.message || 'Submission failed.';
            }
        } catch (err) {
            msg.className = 'small fw-semibold text-danger';
            msg.textContent = 'Server error while saving activity.';
        }
    };
    xhr.onerror = () => {
        msg.className = 'small fw-semibold text-danger';
        msg.textContent = 'Network interruption detected. Your captured media items are still safely queued — tap Save Draft or Submit again to retry.';
    };
    xhr.send(fd);
}

function resetComposer() {
    document.getElementById('liveActivityForm').reset();
    queuedItems = [];
    renderQueue();
    stopLiveCamera();
}

function escapeHtml(s) {
    return String(s || '').replace(/[&<>"']/g, m => ({ '&':'&amp;', '<':'&lt;', '>':'&gt;', '"':'&quot;', "'":'&#39;' }[m]));
}
</script>
