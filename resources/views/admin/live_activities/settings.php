<?php
use App\Helpers\View;
?>
<div class="mb-3">
    <h3 class="fw-bold mb-1" style="color:#5d7936;"><i class="fa-solid fa-sliders me-2"></i>Live Activities Settings &amp; Categories</h3>
    <p class="text-muted small mb-0">Global controls for publication workflow mode, media limits, parent downloads, comments/reactions, retention &amp; categories.</p>
</div>

<div class="row g-4">
    <div class="col-lg-7">
        <form method="POST" action="<?= View::url('/admin/live-activities/settings/save') ?>" class="card border-0 shadow-sm" style="border-radius:14px;">
            <?= View::csrfField() ?>
            <div class="card-header bg-white py-3"><h6 class="fw-bold mb-0">System &amp; Policy Configuration</h6></div>
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" name="is_module_enabled" value="1" <?= !empty($settings['is_module_enabled']) ? 'checked' : '' ?>>
                            <span class="form-check-label fw-bold">Enable Live School Activities Module</span>
                        </label>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold mb-1">Publication Workflow Mode</label>
                        <select name="default_publication_mode" class="form-select form-select-sm">
                            <option value="AUTOMATIC" <?= ($settings['default_publication_mode'] ?? '') === 'AUTOMATIC' ? 'selected' : '' ?>>Mode A — Automatic Publishing</option>
                            <option value="ADMIN_APPROVAL" <?= ($settings['default_publication_mode'] ?? '') === 'ADMIN_APPROVAL' ? 'selected' : '' ?>>Mode B — Admin Approval Required</option>
                            <option value="RESTRICTED" <?= ($settings['default_publication_mode'] ?? '') === 'RESTRICTED' ? 'selected' : '' ?>>Mode C — Restricted Immediate Publishing</option>
                        </select>
                    </div>

                    <div class="col-md-4">
                        <label class="form-check"><input class="form-check-input" type="checkbox" name="allow_pictures" value="1" <?= !empty($settings['allow_pictures']) ? 'checked' : '' ?>> Allow Picture Uploads</label>
                    </div>
                    <div class="col-md-4">
                        <label class="form-check"><input class="form-check-input" type="checkbox" name="allow_videos" value="1" <?= !empty($settings['allow_videos']) ? 'checked' : '' ?>> Allow Video Uploads</label>
                    </div>
                    <div class="col-md-4">
                        <label class="form-check"><input class="form-check-input" type="checkbox" name="allow_parent_downloads" value="1" <?= !empty($settings['allow_parent_downloads']) ? 'checked' : '' ?>> Allow Parent Downloads</label>
                    </div>

                    <div class="col-md-3">
                        <label class="form-label small fw-semibold mb-1">Max Pics / Post</label>
                        <input type="number" name="max_pictures_per_post" min="1" max="50" value="<?= (int)($settings['max_pictures_per_post'] ?? 12) ?>" class="form-control form-control-sm">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label small fw-semibold mb-1">Max Videos / Post</label>
                        <input type="number" name="max_videos_per_post" min="0" max="10" value="<?= (int)($settings['max_videos_per_post'] ?? 3) ?>" class="form-control form-control-sm">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label small fw-semibold mb-1">Max Video Secs</label>
                        <input type="number" name="max_video_duration_seconds" min="5" max="600" value="<?= (int)($settings['max_video_duration_seconds'] ?? 90) ?>" class="form-control form-control-sm">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label small fw-semibold mb-1">Max File Size (MB)</label>
                        <input type="number" name="max_upload_size_mb" min="1" max="200" value="<?= (int)($settings['max_upload_size_mb'] ?? 35) ?>" class="form-control form-control-sm">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label small fw-semibold mb-1">Allowed Image MIME Formats</label>
                        <input type="text" name="allowed_image_formats" value="<?= View::e($settings['allowed_image_formats'] ?? 'image/jpeg,image/png,image/webp') ?>" class="form-control form-control-sm">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold mb-1">Allowed Video MIME Formats</label>
                        <input type="text" name="allowed_video_formats" value="<?= View::e($settings['allowed_video_formats'] ?? 'video/mp4,video/webm,video/quicktime') ?>" class="form-control form-control-sm">
                    </div>

                    <div class="col-md-4"><label class="form-check"><input class="form-check-input" type="checkbox" name="enable_comments" value="1" <?= !empty($settings['enable_comments']) ? 'checked' : '' ?>> Enable Parent Comments</label></div>
                    <div class="col-md-4"><label class="form-check"><input class="form-check-input" type="checkbox" name="enable_reactions" value="1" <?= !empty($settings['enable_reactions']) ? 'checked' : '' ?>> Enable Reactions</label></div>
                    <div class="col-md-4"><label class="form-check"><input class="form-check-input" type="checkbox" name="enable_teacher_replies" value="1" <?= !empty($settings['enable_teacher_replies']) ? 'checked' : '' ?>> Enable Teacher Replies</label></div>
                    <div class="col-md-4"><label class="form-check"><input class="form-check-input" type="checkbox" name="require_comment_moderation" value="1" <?= !empty($settings['require_comment_moderation']) ? 'checked' : '' ?>> Moderate Comments First</label></div>
                    <div class="col-md-4"><label class="form-check"><input class="form-check-input" type="checkbox" name="notify_on_publish" value="1" <?= !empty($settings['notify_on_publish']) ? 'checked' : '' ?>> Notify Parents on Publish</label></div>
                    <div class="col-md-4"><label class="form-check"><input class="form-check-input" type="checkbox" name="allow_parent_consent_self_service" value="1" <?= !empty($settings['allow_parent_consent_self_service']) ? 'checked' : '' ?>> Parent Self-Service Consent</label></div>
                    <div class="col-md-6"><label class="form-check"><input class="form-check-input" type="checkbox" name="require_group_consent_all" value="1" <?= !empty($settings['require_group_consent_all']) ? 'checked' : '' ?>> Require All Students Consented for Group Posts</label></div>
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold mb-1">Media Retention (Days)</label>
                        <input type="number" name="media_retention_days" min="7" max="3650" value="<?= (int)($settings['media_retention_days'] ?? 365) ?>" class="form-control form-control-sm">
                    </div>
                </div>
            </div>
            <div class="card-footer bg-white text-end">
                <button type="submit" class="btn text-white fw-semibold" style="background:#5d7936;"><i class="fa-solid fa-save me-1"></i> Save Settings</button>
            </div>
        </form>
    </div>

    <div class="col-lg-5">
        <div class="card border-0 shadow-sm mb-3" style="border-radius:14px;">
            <div class="card-header bg-white py-3"><h6 class="fw-bold mb-0">Add / Update Activity Category</h6></div>
            <form method="POST" action="<?= View::url('/admin/live-activities/categories/save') ?>" class="card-body">
                <?= View::csrfField() ?>
                <div class="mb-2">
                    <label class="form-label small fw-semibold mb-1">Category Name</label>
                    <input type="text" name="name" class="form-control form-control-sm" required placeholder="e.g. Swimming Gala">
                </div>
                <div class="row g-2 mb-2">
                    <div class="col-8">
                        <label class="form-label small fw-semibold mb-1">FontAwesome Icon Class</label>
                        <input type="text" name="icon" value="fa-camera-retro" class="form-control form-control-sm">
                    </div>
                    <div class="col-4">
                        <label class="form-label small fw-semibold mb-1">Color</label>
                        <input type="color" name="color_hex" value="#5d7936" class="form-control form-control-color form-control-sm w-100">
                    </div>
                </div>
                <div class="mb-2">
                    <label class="form-label small fw-semibold mb-1">Description</label>
                    <input type="text" name="description" class="form-control form-control-sm" placeholder="Optional category note...">
                </div>
                <button type="submit" class="btn btn-sm text-white fw-semibold w-100" style="background:#5d7936;">Add Category</button>
            </form>
        </div>

        <div class="card border-0 shadow-sm" style="border-radius:14px;">
            <div class="card-header bg-white py-2"><h6 class="fw-bold mb-0 small">Configured Categories (<?= count($categories) ?>)</h6></div>
            <div class="list-group list-group-flush small">
                <?php foreach ($categories as $cat): ?>
                    <div class="list-group-item d-flex justify-content-between align-items-center">
                        <div>
                            <i class="fa-solid <?= View::e($cat['icon']) ?> me-2" style="color:<?= View::e($cat['color_hex']) ?>;"></i>
                            <strong><?= View::e($cat['name']) ?></strong>
                        </div>
                        <form method="POST" action="<?= View::url('/admin/live-activities/categories/toggle/' . (int)$cat['id']) ?>">
                            <?= View::csrfField() ?>
                            <button type="submit" class="btn btn-xs btn-outline-<?= $cat['is_active'] ? 'success' : 'secondary' ?>">
                                <?= $cat['is_active'] ? 'Active' : 'Inactive' ?>
                            </button>
                        </form>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</div>
