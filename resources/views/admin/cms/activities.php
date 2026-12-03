<?php
use App\Helpers\View;
?>
<div class="row align-items-center mb-4">
    <div class="col-md-7">
        <h2 class="h4 fw-bold mb-1" style="color: var(--eis-primary);">
            <i class="fa-solid fa-images me-2"></i>School Activities &amp; Media Gallery
        </h2>
        <p class="text-muted small mb-0">Showcase vibrant school experiences, STEM exhibitions, sports galas, and arts</p>
    </div>
    <div class="col-md-5 text-md-end mt-3 mt-md-0 d-flex gap-2 justify-content-md-end">
        <button type="button" class="btn btn-primary-eis shadow-sm" data-bs-toggle="modal" data-bs-target="#newActivityModal">
            <i class="fa-solid fa-plus me-1"></i> Add New Activity
        </button>
        <a href="<?= View::url('/gallery') ?>" class="btn btn-outline-primary" target="_blank">
            <i class="fa-solid fa-eye me-1"></i> Public Gallery
        </a>
    </div>
</div>

<div class="row g-4">
    <?php if (empty($activities)): ?>
        <div class="col-12">
            <div class="card border-0 shadow-sm rounded-4 p-5 text-center bg-white">
                <i class="fa-solid fa-camera-retro fa-3x text-muted mb-3"></i>
                <h5 class="fw-bold text-dark">No Activities Added Yet</h5>
                <p class="text-muted small mb-3">Add photo albums and activity articles for the public website gallery.</p>
                <div>
                    <button type="button" class="btn btn-primary-eis px-4" data-bs-toggle="modal" data-bs-target="#newActivityModal">
                        <i class="fa-solid fa-plus me-1"></i> Create First Activity
                    </button>
                </div>
            </div>
        </div>
    <?php else: ?>
        <?php foreach ($activities as $act): ?>
            <div class="col-md-6 col-lg-4">
                <div class="card border-0 shadow-sm rounded-4 bg-white overflow-hidden h-100 position-relative">
                    <?php if (!empty($act['featured_image'])): ?>
                        <img src="<?= View::asset($act['featured_image']) ?>" class="card-img-top object-fit-cover" style="height: 180px;" alt="Activity">
                    <?php else: ?>
                        <div class="bg-light d-flex align-items-center justify-content-center text-muted" style="height: 180px;">
                            <i class="fa-solid fa-image fa-3x opacity-50"></i>
                        </div>
                    <?php endif; ?>

                    <div class="card-body p-3">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="badge bg-light text-dark border"><?= View::e($act['category']) ?></span>
                            <small class="text-muted"><?= date('d M Y', strtotime($act['activity_date'])) ?></small>
                        </div>
                        <h6 class="fw-bold mb-2 text-dark"><?= View::e($act['title']) ?></h6>
                        <p class="small text-muted mb-3" style="font-size: 0.82rem; line-height: 1.5;">
                            <?= View::e(substr(strip_tags($act['description']), 0, 110)) ?>...
                        </p>

                        <div class="d-flex justify-content-between align-items-center pt-2 border-top">
                            <span class="small text-muted">
                                <i class="fa-solid fa-photo-film me-1"></i> <?= (int)$act['media_count'] ?> Photos
                            </span>
                            <a href="<?= View::url('/admin/cms/activities/delete/' . $act['id']) ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Delete this activity entry?');">
                                <i class="fa-solid fa-trash-can me-1"></i> Delete
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
</div>

<!-- Modal: New Activity -->
<div class="modal fade" id="newActivityModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4">
            <div class="modal-header border-0 pb-0">
                <h5 class="modal-title fw-bold" style="color: var(--eis-primary);">
                    <i class="fa-solid fa-plus-circle me-2"></i>Create Activity &amp; Gallery Entry
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="<?= View::url('/admin/cms/activities/store') ?>" method="POST" enctype="multipart/form-data">
                <?= View::csrfField() ?>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label fw-semibold small">Activity Title <span class="text-danger">*</span></label>
                        <input type="text" name="title" class="form-control" placeholder="e.g. Early Years Outdoor Sensory Garden Walk" required>
                    </div>

                    <div class="row g-2 mb-3">
                        <div class="col-6">
                            <label class="form-label fw-semibold small">Category <span class="text-danger">*</span></label>
                            <select name="category" class="form-select" required>
                                <option value="Academics">Academics</option>
                                <option value="Sports">Sports</option>
                                <option value="Arts & Culture">Arts &amp; Culture</option>
                                <option value="STEM & Robotics">STEM &amp; Robotics</option>
                                <option value="Community">Community</option>
                                <option value="Excursions">Excursions</option>
                            </select>
                        </div>
                        <div class="col-6">
                            <label class="form-label fw-semibold small">Date of Activity</label>
                            <input type="date" name="activity_date" class="form-control" value="<?= date('Y-m-d') ?>" required>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold small">Featured Cover Image</label>
                        <input type="file" name="featured_image" class="form-control" accept="image/*">
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold small">Description / Highlights <span class="text-danger">*</span></label>
                        <textarea name="description" class="form-control" rows="3" placeholder="Tell the story of what the students accomplished..." required></textarea>
                    </div>

                    <div class="form-check form-switch">
                        <input class="form-check-input" type="checkbox" name="is_published" value="1" id="pubSwitch" checked>
                        <label class="form-check-label small fw-semibold" for="pubSwitch">Publish Immediately to Website Gallery</label>
                    </div>
                </div>
                <div class="modal-footer border-0 pt-0">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary-eis px-4">
                        <i class="fa-solid fa-save me-1"></i> Create Activity
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
