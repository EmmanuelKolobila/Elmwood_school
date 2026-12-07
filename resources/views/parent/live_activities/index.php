<?php
use App\Helpers\View;
use App\Models\StudentMediaConsent;

$allowComments = !empty($settings['enable_comments']);
$allowReactions = !empty($settings['enable_reactions']);
$allowDownload = !empty($settings['allow_parent_downloads']);
$allowSelfConsent = !empty($settings['allow_parent_consent_self_service']);
$activeConsent = $childConsents[(int)$activeChild['id']] ?? ['consent_status' => 'Pending'];
?>
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <div>
        <h3 class="fw-bold mb-1" style="color:#5d7936;"><i class="fa-solid fa-camera-retro me-2"></i>Live School Activities</h3>
        <p class="text-muted small mb-0">
            Private classroom updates, photos, and videos shared exclusively with authorised parents.
        </p>
    </div>
    <?php if ($allowSelfConsent): ?>
        <button type="button" class="btn btn-sm btn-outline-success fw-semibold" data-bs-toggle="collapse" data-bs-target="#consentPanel">
            <i class="fa-solid fa-shield-heart me-1"></i> Media Consent: <?= View::e($activeConsent['consent_status'] ?? 'Pending') ?>
        </button>
    <?php endif; ?>
</div>

<?php if ($allowSelfConsent): ?>
    <div class="collapse mb-4" id="consentPanel">
        <div class="card border-0 shadow-sm" style="border-radius:16px; border-left:4px solid #5d7936 !important;">
            <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                <h6 class="fw-bold mb-0">Media Sharing Consent for <?= View::e($activeChild['first_name'] . ' ' . $activeChild['last_name']) ?></h6>
                <span class="badge bg-<?= ($activeConsent['consent_status'] ?? 'Pending') === 'Granted' ? 'success' : 'warning text-dark' ?>">
                    <?= View::e($activeConsent['consent_status'] ?? 'Pending') ?>
                </span>
            </div>
            <form method="POST" action="<?= View::url('/parent/live-activities/consent/save') ?>" class="card-body">
                <?= View::csrfField() ?>
                <input type="hidden" name="student_id" value="<?= (int)$activeChild['id'] ?>">
                <div class="row g-3 align-items-center">
                    <div class="col-md-3">
                        <label class="form-label small fw-semibold mb-1">Consent Decision</label>
                        <select name="consent_status" class="form-select form-select-sm">
                            <option value="Granted" <?= ($activeConsent['consent_status'] ?? '') === 'Granted' ? 'selected' : '' ?>>Grant Consent</option>
                            <option value="Declined" <?= ($activeConsent['consent_status'] ?? '') === 'Declined' ? 'selected' : '' ?>>Decline Consent</option>
                            <option value="Revoked" <?= ($activeConsent['consent_status'] ?? '') === 'Revoked' ? 'selected' : '' ?>>Revoke Consent</option>
                        </select>
                    </div>
                    <div class="col-md-6 d-flex flex-wrap gap-3 pt-md-3 small">
                        <label class="form-check mb-0"><input class="form-check-input" type="checkbox" name="allow_photos" value="1" <?= !empty($activeConsent['allow_photos']) ? 'checked' : '' ?>> School Photos</label>
                        <label class="form-check mb-0"><input class="form-check-input" type="checkbox" name="allow_videos" value="1" <?= !empty($activeConsent['allow_videos']) ? 'checked' : '' ?>> School Videos</label>
                        <label class="form-check mb-0"><input class="form-check-input" type="checkbox" name="allow_class_group_media" value="1" <?= !empty($activeConsent['allow_class_group_media']) ? 'checked' : '' ?>> Class Group Media</label>
                        <label class="form-check mb-0"><input class="form-check-input" type="checkbox" name="allow_individual_media" value="1" <?= !empty($activeConsent['allow_individual_media']) ? 'checked' : '' ?>> Individual Media</label>
                    </div>
                    <div class="col-md-3 d-grid pt-md-3">
                        <button type="submit" class="btn btn-sm text-white fw-semibold" style="background:#5d7936;">Update Consent</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
<?php endif; ?>

<?php if (!$isEnabled): ?>
    <div class="card border-0 shadow-sm text-center p-5" style="border-radius:16px;">
        <i class="fa-solid fa-pause-circle text-muted fa-3x mb-3"></i>
        <h5 class="fw-bold">Live School Activities Paused</h5>
        <p class="text-muted small mb-0">This module is currently turned off by the school administration.</p>
    </div>
<?php else: ?>
    <!-- Filters & Child Feed Scope -->
    <div class="card border-0 shadow-sm mb-4" style="border-radius:14px;">
        <div class="card-body py-2 px-3">
            <form method="GET" action="<?= View::url('/parent/live-activities') ?>" class="row g-2 align-items-end">
                <input type="hidden" name="child_id" value="<?= (int)$activeChild['id'] ?>">
                <?php if (count($children) > 1): ?>
                    <div class="col-md-3">
                        <label class="form-label small fw-semibold text-muted mb-1">Feed View</label>
                        <select name="scope" class="form-select form-select-sm" onchange="this.form.submit()">
                            <option value="active_child" <?= $feedScope === 'active_child' ? 'selected' : '' ?>><?= View::e($activeChild['first_name']) ?> Only</option>
                            <option value="all_children" <?= $feedScope === 'all_children' ? 'selected' : '' ?>>All My Children Combined</option>
                        </select>
                    </div>
                <?php endif; ?>
                <div class="col-md-3">
                    <label class="form-label small fw-semibold text-muted mb-1">Category</label>
                    <select name="category_id" class="form-select form-select-sm" onchange="this.form.submit()">
                        <option value="">All Categories</option>
                        <?php foreach ($categories as $cat): ?>
                            <option value="<?= (int)$cat['id'] ?>" <?= (int)$categoryId === (int)$cat['id'] ? 'selected' : '' ?>><?= View::e($cat['name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label small fw-semibold text-muted mb-1">Academic Year</label>
                    <select name="academic_year_id" class="form-select form-select-sm" onchange="this.form.submit()">
                        <option value="">All Years</option>
                        <?php foreach ($years as $y): ?>
                            <option value="<?= (int)$y['id'] ?>" <?= (int)$yearId === (int)$y['id'] ? 'selected' : '' ?>><?= View::e($y['name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-3 d-grid">
                    <a href="<?= View::url('/parent/live-activities?child_id=' . (int)$activeChild['id']) ?>" class="btn btn-sm btn-outline-secondary">Reset Filters</a>
                </div>
            </form>
        </div>
    </div>

    <?php if (empty($posts)): ?>
        <div class="card border-0 shadow-sm text-center p-5" style="border-radius:16px;">
            <i class="fa-regular fa-images text-muted fa-3x mb-3"></i>
            <h5 class="fw-bold">No Published Activities Yet</h5>
            <p class="text-muted small mx-auto mb-0" style="max-width:480px;">
                <?php if (($activeConsent['consent_status'] ?? 'Pending') !== 'Granted'): ?>
                    Media consent for <?= View::e($activeChild['first_name']) ?> is currently <strong><?= View::e($activeConsent['consent_status'] ?? 'Pending') ?></strong>. Open "Media Consent" above or contact school reception to grant permission.
                <?php else: ?>
                    When teachers share approved photos or videos featuring <?= View::e($activeChild['first_name']) ?>, they will appear right here.
                <?php endif; ?>
            </p>
        </div>
    <?php else: ?>
        <div class="d-flex flex-column gap-4">
            <?php foreach ($posts as $p):
                $photos = array_values(array_filter($p['media'], fn($m) => $m['media_type'] === 'image'));
                $videos = array_values(array_filter($p['media'], fn($m) => $m['media_type'] === 'video'));
                $photoUrlsJson = json_encode(array_map(fn($ph) => [
                    'id' => (int)$ph['id'],
                    'src' => View::url('/live-activities/media/' . (int)$ph['id']),
                    'caption' => $ph['caption'] ?? '',
                    'dl' => View::url('/live-activities/media/' . (int)$ph['id'] . '?download=1'),
                ], $photos));
                $myReact = $myReactions[(int)$p['id']] ?? null;
                $reacts = $p['reactions'] ?? ['like'=>0,'love'=>0,'celebrate'=>0,'clap'=>0,'total'=>0];
            ?>
                <article class="card border-0 shadow-sm overflow-hidden" style="border-radius:18px; background:#ffffff;">
                    <div class="card-header bg-white border-bottom py-3 px-3 px-md-4 d-flex flex-wrap justify-content-between align-items-start gap-2">
                        <div class="d-flex align-items-center gap-3">
                            <div class="rounded-circle d-flex align-items-center justify-content-center text-white flex-shrink-0"
                                 style="width:42px; height:42px; background:<?= View::e($p['category_color'] ?: '#5d7936') ?>;">
                                <i class="fa-solid <?= View::e($p['category_icon'] ?: 'fa-camera-retro') ?>"></i>
                            </div>
                            <div>
                                <div class="d-flex flex-wrap align-items-center gap-2">
                                    <h5 class="fw-bold mb-0"><?= View::e($p['title']) ?></h5>
                                    <?php if (!empty($p['is_featured'])): ?>
                                        <span class="badge" style="background:#a3d9f9; color:#1f2937;"><i class="fa-solid fa-star me-1"></i>Featured</span>
                                    <?php endif; ?>
                                </div>
                                <div class="small text-muted">
                                    <strong><?= View::e($p['class_nickname'] ?: $p['class_name']) ?></strong> &bull;
                                    <?= View::e($p['category_name']) ?> &bull;
                                    <?= View::formatDate($p['activity_date']) ?> &bull;
                                    Shared by <?= View::e($p['creator_first'] . ' ' . $p['creator_last']) ?>
                                </div>
                            </div>
                        </div>
                        <div class="d-flex flex-wrap gap-1 align-items-center">
                            <?php foreach ($p['matched_children_names'] as $cn): ?>
                                <span class="badge rounded-pill" style="background:#f2f8ea; color:#5d7936; border:1px solid #c9deb0;">
                                    <i class="fa-solid fa-child me-1"></i><?= View::e($cn) ?>
                                </span>
                            <?php endforeach; ?>
                        </div>
                    </div>

                    <div class="card-body px-3 px-md-4 py-3">
                        <p class="mb-2"><?= nl2br(View::e($p['description'])) ?></p>
                        <?php if (!empty($p['teacher_note'])): ?>
                            <div class="p-2 px-3 rounded small mb-3" style="background:#fafaea; border-left:3px solid #5d7936;">
                                <strong>Teacher Caption:</strong> <?= View::e($p['teacher_note']) ?>
                            </div>
                        <?php endif; ?>

                        <!-- Photo Gallery Grid -->
                        <?php if (!empty($photos)): ?>
                            <div class="d-flex justify-content-between align-items-center mb-2 small text-muted">
                                <span><i class="fa-regular fa-images me-1"></i><?= count($photos) ?> Photo<?= count($photos) > 1 ? 's' : '' ?></span>
                            </div>
                            <div class="row g-2 mb-3">
                                <?php foreach ($photos as $idx => $ph):
                                    $colClass = count($photos) === 1 ? 'col-12' : (count($photos) === 2 ? 'col-6' : 'col-6 col-md-4');
                                ?>
                                    <div class="<?= $colClass ?>">
                                        <div class="position-relative rounded overflow-hidden border bg-light" style="cursor:pointer;"
                                             onclick='openPhotoLightbox(<?= $photoUrlsJson ?>, <?= $idx ?>)'>
                                            <img src="<?= View::url('/live-activities/media/' . (int)$ph['id'] . (!empty($ph['thumbnail_path']) ? '?thumb=1' : '')) ?>"
                                                 alt="<?= View::e($ph['caption'] ?: $p['title']) ?>"
                                                 class="w-100" style="height:<?= count($photos) === 1 ? '340px' : '190px' ?>; object-fit:cover;">
                                            <?php if (!empty($ph['caption'])): ?>
                                                <div class="position-absolute bottom-0 start-0 end-0 p-1 px-2 text-white small" style="background:rgba(0,0,0,0.45);">
                                                    <?= View::e($ph['caption']) ?>
                                                </div>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>

                        <!-- Video Players (Never autoplays with sound!) -->
                        <?php if (!empty($videos)): ?>
                            <div class="d-flex flex-column gap-3 mb-3">
                                <?php foreach ($videos as $vd): ?>
                                    <div class="rounded overflow-hidden border bg-dark">
                                        <video controls preload="metadata" playsinline class="w-100" style="max-height:420px; display:block;"
                                               <?= !empty($vd['thumbnail_path']) ? 'poster="' . View::url('/live-activities/media/' . (int)$vd['id'] . '?thumb=1') . '"' : '' ?>>
                                            <source src="<?= View::url('/live-activities/media/' . (int)$vd['id']) ?>" type="<?= View::e($vd['mime_type']) ?>">
                                        </video>
                                        <div class="bg-light px-3 py-2 d-flex justify-content-between align-items-center small">
                                            <span>
                                                <i class="fa-solid fa-film text-primary me-1"></i>
                                                <?= View::e($vd['caption'] ?: 'Activity Video') ?>
                                                <?= !empty($vd['duration_seconds']) ? ' (' . (int)$vd['duration_seconds'] . 's)' : '' ?>
                                            </span>
                                            <?php if ($allowDownload): ?>
                                                <a href="<?= View::url('/live-activities/media/' . (int)$vd['id'] . '?download=1') ?>" class="btn btn-xs btn-outline-success">
                                                    <i class="fa-solid fa-download me-1"></i> Download
                                                </a>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>

                        <!-- Reactions & Comments -->
                        <?php if ($allowReactions || $allowComments): ?>
                            <div class="border-top pt-3 mt-2">
                                <?php if ($allowReactions): ?>
                                    <form method="POST" action="<?= View::url('/parent/live-activities/react/' . (int)$p['id']) ?>" class="d-flex flex-wrap gap-2 mb-3">
                                        <?= View::csrfField() ?>
                                        <?php
                                            $rDefs = [
                                                'like'      => ['icon' => 'fa-thumbs-up',  'label' => 'Like'],
                                                'love'      => ['icon' => 'fa-heart',      'label' => 'Love'],
                                                'celebrate' => ['icon' => 'fa-star',       'label' => 'Celebrate'],
                                                'clap'      => ['icon' => 'fa-hands-clapping','label' => 'Well Done'],
                                            ];
                                            foreach ($rDefs as $rk => $rd):
                                                $isMine = $myReact === $rk;
                                        ?>
                                            <button type="submit" name="reaction_type" value="<?= $rk ?>"
                                                    class="btn btn-sm <?= $isMine ? 'text-white' : 'btn-outline-secondary' ?>"
                                                    style="<?= $isMine ? 'background:#5d7936;' : '' ?> border-radius:20px;">
                                                <i class="fa-solid <?= $rd['icon'] ?> me-1"></i><?= $rd['label'] ?> (<?= (int)$reacts[$rk] ?>)
                                            </button>
                                        <?php endforeach; ?>
                                    </form>
                                <?php endif; ?>

                                <?php if ($allowComments): ?>
                                    <?php if (!empty($p['comments'])): ?>
                                        <div class="mb-2 d-flex flex-column gap-1 small">
                                            <?php foreach ($p['comments'] as $cm): ?>
                                                <div class="p-2 rounded" style="background:#fafaea;">
                                                    <strong><?= View::e($cm['first_name'] . ' ' . $cm['last_name']) ?></strong>
                                                    <?php if ($cm['user_role'] !== 'parent'): ?>
                                                        <span class="badge bg-success ms-1">Teacher</span>
                                                    <?php endif; ?>:
                                                    <?= View::e($cm['comment_text']) ?>
                                                </div>
                                            <?php endforeach; ?>
                                        </div>
                                    <?php endif; ?>
                                    <form method="POST" action="<?= View::url('/parent/live-activities/comment/' . (int)$p['id']) ?>" class="d-flex gap-2">
                                        <?= View::csrfField() ?>
                                        <input type="text" name="comment_text" class="form-control form-control-sm" placeholder="Write a supportive comment..." required>
                                        <button type="submit" class="btn btn-sm text-white fw-semibold" style="background:#5d7936;">Post</button>
                                    </form>
                                <?php endif; ?>
                            </div>
                        <?php endif; ?>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
<?php endif; ?>

<!-- Photo Lightbox Modal -->
<div class="modal fade" id="photoLightboxModal" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content bg-dark text-white" style="border-radius:16px;">
            <div class="modal-header border-secondary py-2">
                <span id="lightboxCounter" class="small">1 / 1</span>
                <div class="ms-auto d-flex gap-2">
                    <?php if ($allowDownload): ?>
                        <a id="lightboxDownload" href="#" class="btn btn-sm btn-outline-light"><i class="fa-solid fa-download me-1"></i>Download</a>
                    <?php endif; ?>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
            </div>
            <div class="modal-body text-center p-2">
                <img id="lightboxImg" src="" alt="Full photo" class="img-fluid rounded" style="max-height:72vh;">
                <div id="lightboxCaption" class="small text-light mt-2"></div>
            </div>
            <div class="modal-footer border-secondary justify-content-between py-2">
                <button type="button" class="btn btn-sm btn-outline-light" onclick="stepLightbox(-1)"><i class="fa-solid fa-chevron-left me-1"></i>Prev</button>
                <button type="button" class="btn btn-sm btn-outline-light" onclick="stepLightbox(1)">Next<i class="fa-solid fa-chevron-right ms-1"></i></button>
            </div>
        </div>
    </div>
</div>

<script>
let lbPhotos = [];
let lbIndex = 0;

function openPhotoLightbox(photos, idx) {
    lbPhotos = photos || [];
    lbIndex = idx || 0;
    renderLightbox();
    new bootstrap.Modal(document.getElementById('photoLightboxModal')).show();
}

function stepLightbox(delta) {
    if (!lbPhotos.length) return;
    lbIndex = (lbIndex + delta + lbPhotos.length) % lbPhotos.length;
    renderLightbox();
}

function renderLightbox() {
    const item = lbPhotos[lbIndex];
    if (!item) return;
    document.getElementById('lightboxImg').src = item.src;
    document.getElementById('lightboxCaption').textContent = item.caption || '';
    document.getElementById('lightboxCounter').textContent = `${lbIndex + 1} / ${lbPhotos.length}`;
    const dl = document.getElementById('lightboxDownload');
    if (dl) dl.href = item.dl;
}
</script>
