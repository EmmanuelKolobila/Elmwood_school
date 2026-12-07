<?php
use App\Helpers\View;
?>
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <div>
        <h3 class="fw-bold mb-1" style="color:#5d7936;"><i class="fa-solid fa-user-shield me-2"></i>Teacher Live Activities Permissions</h3>
        <p class="text-muted small mb-0">Explicitly authorise Lead Teachers &amp; staff, restrict picture/video uploads, set approval rules, or revoke immediately.</p>
    </div>
</div>

<div class="card border-0 shadow-sm mb-3" style="border-radius:14px;">
    <div class="card-body py-2">
        <form method="GET" action="<?= View::url('/admin/live-activities/teacher-permissions') ?>" class="row g-2 align-items-center">
            <div class="col-md-5">
                <input type="text" name="search" value="<?= View::e($search ?? '') ?>" class="form-control form-control-sm" placeholder="Search teacher name, staff ID, or email...">
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-sm text-white fw-semibold" style="background:#5d7936;">Search</button>
            </div>
        </form>
    </div>
</div>

<div class="card border-0 shadow-sm mb-4" style="border-radius:14px;">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0 small">
            <thead class="table-light">
                <tr>
                    <th>Teacher</th>
                    <th>Role / Primary Class</th>
                    <th>Status</th>
                    <th>Media &amp; Publishing Controls</th>
                    <th>Permitted Classes (Empty = Assigned Only)</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($teachers as $tr):
                    $tid = (int)$tr['teacher_id'];
                    $enabled = (int)($tr['is_enabled'] ?? 0) === 1;
                ?>
                    <tr>
                        <td>
                            <div class="fw-bold"><?= View::e($tr['first_name'] . ' ' . $tr['last_name']) ?></div>
                            <small class="text-muted"><?= View::e($tr['staff_id']) ?></small>
                        </td>
                        <td>
                            <span class="badge bg-light text-dark border"><?= View::e($tr['role_name'] ?: $tr['role_key']) ?></span>
                            <div class="text-muted"><?= View::e($tr['primary_class_nickname'] ?: ($tr['primary_class_name'] ?? 'Unassigned')) ?></div>
                        </td>
                        <td>
                            <span class="badge bg-<?= $enabled ? 'success' : 'secondary' ?>"><?= $enabled ? 'Authorised' : 'Disabled' ?></span>
                            <div class="text-muted mt-1"><?= (int)$tr['total_posts'] ?> post(s)</div>
                        </td>
                        <td colspan="3">
                            <form method="POST" action="<?= View::url('/admin/live-activities/teacher-permissions/save') ?>" class="row g-2 align-items-center">
                                <?= View::csrfField() ?>
                                <input type="hidden" name="teacher_id" value="<?= $tid ?>">
                                <div class="col-md-5">
                                    <div class="d-flex flex-wrap gap-2">
                                        <label class="form-check form-check-inline mb-0">
                                            <input class="form-check-input" type="checkbox" name="is_enabled" value="1" <?= $enabled ? 'checked' : '' ?>>
                                            <span class="form-check-label fw-semibold">Enable</span>
                                        </label>
                                        <label class="form-check form-check-inline mb-0">
                                            <input class="form-check-input" type="checkbox" name="can_upload_pictures" value="1" <?= (int)($tr['can_upload_pictures'] ?? 1) === 1 ? 'checked' : '' ?>>
                                            <span class="form-check-label">Pics</span>
                                        </label>
                                        <label class="form-check form-check-inline mb-0">
                                            <input class="form-check-input" type="checkbox" name="can_upload_videos" value="1" <?= (int)($tr['can_upload_videos'] ?? 0) === 1 ? 'checked' : '' ?>>
                                            <span class="form-check-label">Videos</span>
                                        </label>
                                        <label class="form-check form-check-inline mb-0">
                                            <input class="form-check-input" type="checkbox" name="can_publish_immediately" value="1" <?= (int)($tr['can_publish_immediately'] ?? 0) === 1 ? 'checked' : '' ?>>
                                            <span class="form-check-label">Direct Publish</span>
                                        </label>
                                        <label class="form-check form-check-inline mb-0">
                                            <input class="form-check-input" type="checkbox" name="can_share_entire_class" value="1" <?= (int)($tr['can_share_entire_class'] ?? 1) === 1 ? 'checked' : '' ?>>
                                            <span class="form-check-label">Whole Class</span>
                                        </label>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <select name="class_ids[]" class="form-select form-select-sm" multiple size="2">
                                        <?php foreach ($classes as $cl): ?>
                                            <option value="<?= (int)$cl['id'] ?>" <?= in_array((int)$cl['id'], $tr['explicit_class_ids'] ?? [], true) ? 'selected' : '' ?>>
                                                <?= View::e($cl['nickname'] ?: $cl['name']) ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                                <div class="col-md-3 d-flex flex-wrap gap-1 justify-content-end">
                                    <button type="submit" class="btn btn-sm text-white fw-semibold" style="background:#5d7936;">Save</button>
                                    <a href="<?= View::url('/admin/live-activities/teacher-permissions?history_teacher_id=' . $tid) ?>" class="btn btn-sm btn-outline-primary">History</a>
                                </div>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php if (!empty($historyTeacherId)): ?>
    <div class="card border-0 shadow-sm" style="border-radius:14px;">
        <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
            <h6 class="fw-bold mb-0">Teacher Upload History (#<?= (int)$historyTeacherId ?>)</h6>
            <a href="<?= View::url('/admin/live-activities/teacher-permissions') ?>" class="btn btn-sm btn-outline-secondary">Close</a>
        </div>
        <div class="table-responsive">
            <table class="table table-sm mb-0 small">
                <thead class="table-light"><tr><th>Code</th><th>Title</th><th>Class</th><th>Date</th><th>Media</th><th>Status</th></tr></thead>
                <tbody>
                    <?php if (empty($uploadHistory)): ?>
                        <tr><td colspan="6" class="text-center text-muted py-3">No posts uploaded by this teacher yet.</td></tr>
                    <?php else: ?>
                        <?php foreach ($uploadHistory as $uh): ?>
                            <tr>
                                <td><code><?= View::e($uh['post_code']) ?></code></td>
                                <td><?= View::e($uh['title']) ?></td>
                                <td><?= View::e($uh['class_nickname'] ?: $uh['class_name']) ?></td>
                                <td><?= View::formatDate($uh['activity_date']) ?></td>
                                <td><?= (int)$uh['image_count'] ?> pics, <?= (int)$uh['video_count'] ?> vids</td>
                                <td><span class="badge bg-secondary"><?= View::e($uh['status']) ?></span></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
<?php endif; ?>
