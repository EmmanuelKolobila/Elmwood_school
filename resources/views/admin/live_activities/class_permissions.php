<?php
use App\Helpers\View;
?>
<div class="mb-3">
    <h3 class="fw-bold mb-1" style="color:#5d7936;"><i class="fa-solid fa-school-circle-check me-2"></i>Class Live Activities Permissions</h3>
    <p class="text-muted small mb-0">Enable or disable Live School Activities, entire-class sharing, pictures, and videos at the class level.</p>
</div>

<div class="card border-0 shadow-sm" style="border-radius:14px;">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0 small">
            <thead class="table-light">
                <tr>
                    <th>Class &amp; Department</th>
                    <th class="text-center">Active Students</th>
                    <th class="text-center">Published Posts</th>
                    <th>Class Sharing Controls</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($classes as $cl): ?>
                    <tr>
                        <td>
                            <div class="fw-bold"><?= View::e($cl['nickname'] ?: $cl['class_name']) ?></div>
                            <small class="text-muted"><?= View::e($cl['class_name'] . ' · ' . $cl['department_name']) ?></small>
                        </td>
                        <td class="text-center"><?= (int)$cl['student_count'] ?></td>
                        <td class="text-center"><?= (int)$cl['published_posts'] ?></td>
                        <td>
                            <form method="POST" action="<?= View::url('/admin/live-activities/class-permissions/save') ?>" class="d-flex flex-wrap align-items-center gap-3">
                                <?= View::csrfField() ?>
                                <input type="hidden" name="class_id" value="<?= (int)$cl['class_id'] ?>">
                                <label class="form-check mb-0">
                                    <input class="form-check-input" type="checkbox" name="is_enabled" value="1" <?= (int)$cl['is_enabled'] === 1 ? 'checked' : '' ?>>
                                    <span class="form-check-label fw-semibold">Enabled</span>
                                </label>
                                <label class="form-check mb-0">
                                    <input class="form-check-input" type="checkbox" name="allow_entire_class_sharing" value="1" <?= (int)$cl['allow_entire_class_sharing'] === 1 ? 'checked' : '' ?>>
                                    <span class="form-check-label">Allow Select-All Class</span>
                                </label>
                                <label class="form-check mb-0">
                                    <input class="form-check-input" type="checkbox" name="allow_pictures" value="1" <?= (int)$cl['allow_pictures'] === 1 ? 'checked' : '' ?>>
                                    <span class="form-check-label">Pictures</span>
                                </label>
                                <label class="form-check mb-0">
                                    <input class="form-check-input" type="checkbox" name="allow_videos" value="1" <?= (int)$cl['allow_videos'] === 1 ? 'checked' : '' ?>>
                                    <span class="form-check-label">Videos</span>
                                </label>
                                <button type="submit" class="btn btn-sm text-white fw-semibold ms-auto" style="background:#5d7936;">Save</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
