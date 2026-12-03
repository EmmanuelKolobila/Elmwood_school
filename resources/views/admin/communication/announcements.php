<?php
use App\Helpers\View;
?>
<div class="row align-items-center mb-4">
    <div class="col-md-7">
        <h2 class="h4 fw-bold mb-1" style="color: var(--eis-primary);">
            <i class="fa-solid fa-bullhorn me-2"></i>School Announcements &amp; Notice Board
        </h2>
        <p class="text-muted small mb-0">Publish notices displayed on the public website and parent/teacher portals</p>
    </div>
    <div class="col-md-5 text-md-end mt-3 mt-md-0 d-flex gap-2 justify-content-md-end">
        <button type="button" class="btn btn-primary-eis shadow-sm" data-bs-toggle="modal" data-bs-target="#newAnnouncementModal">
            <i class="fa-solid fa-plus me-1"></i> New Notice
        </button>
        <a href="<?= View::url('/admin/communication/messages') ?>" class="btn btn-light border">
            <i class="fa-solid fa-arrow-left me-1"></i> Broadcasts
        </a>
    </div>
</div>

<div class="card border-0 shadow-sm rounded-4 bg-white overflow-hidden mb-4">
    <div class="card-header bg-white border-0 py-3 px-4 d-flex justify-content-between align-items-center">
        <div>
            <h5 class="fw-bold mb-0" style="color: var(--eis-primary);">Published Notices</h5>
            <small class="text-muted">Total <?= count($announcements) ?> notices on record</small>
        </div>
    </div>
    <div class="card-body p-0">
        <?php if (empty($announcements)): ?>
            <div class="text-center py-5 text-muted">
                <i class="fa-solid fa-clipboard-list fa-3x mb-3 text-muted"></i>
                <p class="mb-0">No announcements published yet.</p>
            </div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0" style="font-size: 0.9rem;">
                    <thead class="table-light" style="font-size: 0.78rem; text-transform: uppercase;">
                        <tr>
                            <th class="ps-4">Notice Title</th>
                            <th>Category Badge</th>
                            <th>Active Dates</th>
                            <th>Status</th>
                            <th>Sort Order</th>
                            <th class="text-end pe-4">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($announcements as $ann): ?>
                            <tr>
                                <td class="ps-4">
                                    <div class="fw-bold text-dark"><?= View::e($ann['title']) ?></div>
                                    <small class="text-muted text-truncate d-inline-block" style="max-width: 320px;">
                                        <?= View::e(substr(strip_tags($ann['content']), 0, 90)) ?>...
                                    </small>
                                </td>
                                <td>
                                    <span class="badge bg-primary-subtle text-primary border border-primary-subtle">
                                        <?= View::e($ann['badge'] ?: 'Notice') ?>
                                    </span>
                                </td>
                                <td>
                                    <small class="text-dark d-block"><?= date('d M Y', strtotime($ann['start_date'])) ?></small>
                                    <small class="text-muted">to <?= date('d M Y', strtotime($ann['end_date'])) ?></small>
                                </td>
                                <td>
                                    <?php if ($ann['is_active']): ?>
                                        <span class="badge bg-success-subtle text-success border border-success-subtle">Active</span>
                                    <?php else: ?>
                                        <span class="badge bg-secondary-subtle text-muted">Inactive</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <span class="badge bg-light text-dark border"><?= (int)$ann['display_order'] ?></span>
                                </td>
                                <td class="text-end pe-4">
                                    <a href="<?= View::url('/admin/communication/announcements/delete/' . $ann['id']) ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Delete this announcement?');">
                                        <i class="fa-solid fa-trash-can"></i>
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</div>

<!-- Modal: New Announcement -->
<div class="modal fade" id="newAnnouncementModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4">
            <div class="modal-header border-0 pb-0">
                <h5 class="modal-title fw-bold" style="color: var(--eis-primary);">
                    <i class="fa-solid fa-plus-circle me-2"></i>Publish New Notice
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="<?= View::url('/admin/communication/announcements/store') ?>" method="POST">
                <?= View::csrfField() ?>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label fw-semibold small">Notice Title <span class="text-danger">*</span></label>
                        <input type="text" name="title" class="form-control" placeholder="e.g. End of Term Arrangements &amp; Early Dismissal" required>
                    </div>

                    <div class="row g-2 mb-3">
                        <div class="col-6">
                            <label class="form-label fw-semibold small">Badge Tag</label>
                            <select name="badge" class="form-select">
                                <option value="Notice">Notice</option>
                                <option value="Important">Important</option>
                                <option value="Admissions">Admissions</option>
                                <option value="Events">Events</option>
                                <option value="Academics">Academics</option>
                                <option value="Holiday">Holiday</option>
                            </select>
                        </div>
                        <div class="col-6">
                            <label class="form-label fw-semibold small">Display Priority</label>
                            <input type="number" name="display_order" class="form-control" value="0">
                        </div>
                    </div>

                    <div class="row g-2 mb-3">
                        <div class="col-6">
                            <label class="form-label fw-semibold small">Start Date</label>
                            <input type="date" name="start_date" class="form-control" value="<?= date('Y-m-d') ?>" required>
                        </div>
                        <div class="col-6">
                            <label class="form-label fw-semibold small">End Date</label>
                            <input type="date" name="end_date" class="form-control" value="<?= date('Y-m-d', strtotime('+30 days')) ?>" required>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold small">Announcement Body <span class="text-danger">*</span></label>
                        <textarea name="content" class="form-control" rows="4" placeholder="Full details of notice..." required></textarea>
                    </div>

                    <div class="form-check form-switch">
                        <input class="form-check-input" type="checkbox" name="is_active" value="1" id="activeSwitch" checked>
                        <label class="form-check-label small fw-semibold" for="activeSwitch">Immediately Active &amp; Visible</label>
                    </div>
                </div>
                <div class="modal-footer border-0 pt-0">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary-eis px-4">
                        <i class="fa-solid fa-save me-1"></i> Save Notice
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
