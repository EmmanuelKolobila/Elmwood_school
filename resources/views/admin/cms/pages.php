<?php
use App\Helpers\View;
?>
<div class="row align-items-center mb-4">
    <div class="col-md-7">
        <h2 class="h4 fw-bold mb-1" style="color: var(--eis-primary);">
            <i class="fa-solid fa-pen-to-square me-2"></i>Website Content Management (CMS)
        </h2>
        <p class="text-muted small mb-0">Update live text, hero headers, intro sections, and admissions information on the public school website</p>
    </div>
    <div class="col-md-5 text-md-end mt-3 mt-md-0 d-flex gap-2 justify-content-md-end">
        <a href="<?= View::url('/') ?>" class="btn btn-outline-primary" target="_blank">
            <i class="fa-solid fa-arrow-up-right-from-square me-1"></i> View Live Website
        </a>
    </div>
</div>

<div class="card border-0 shadow-sm rounded-4 bg-white overflow-hidden p-3 p-md-4 mb-4">
    <!-- Page Selector Tabs -->
    <ul class="nav nav-pills mb-4 gap-2" id="cms-tabs" role="tablist">
        <?php foreach ($pages as $idx => $p): ?>
            <li class="nav-item" role="presentation">
                <button class="nav-link rounded-3 fw-semibold <?= $idx === 0 ? 'active' : '' ?>" 
                        id="tab-<?= $p['page_key'] ?>" 
                        data-bs-toggle="pill" 
                        data-bs-target="#content-<?= $p['page_key'] ?>" 
                        type="button" role="tab">
                    <?= ucfirst($p['page_key']) ?> Page
                </button>
            </li>
        <?php endforeach; ?>
    </ul>

    <!-- Tab Contents -->
    <div class="tab-content" id="cms-tabContent">
        <?php foreach ($pages as $idx => $p): ?>
            <div class="tab-pane fade <?= $idx === 0 ? 'show active' : '' ?>" id="content-<?= $p['page_key'] ?>" role="tabpanel">
                <form action="<?= View::url('/admin/cms/pages/update/' . $p['page_key']) ?>" method="POST">
                    <?= View::csrfField() ?>
                    <div class="card border rounded-3 p-3 p-md-4 bg-light">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h5 class="fw-bold mb-0 text-dark">
                                Edit '<?= strtoupper($p['page_key']) ?>' Page Content
                            </h5>
                            <?php if (!empty($p['editor_first_name'])): ?>
                                <small class="text-muted">
                                    Last updated by <?= View::e($p['editor_first_name'] . ' ' . $p['editor_last_name']) ?> &bull; <?= date('d M Y, H:i', strtotime($p['updated_at'])) ?>
                                </small>
                            <?php endif; ?>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold small">Page Title / Hero Heading <span class="text-danger">*</span></label>
                            <input type="text" name="title" class="form-control" value="<?= View::e($p['title']) ?>" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold small">Hero Subtitle / Tagline</label>
                            <input type="text" name="subtitle" class="form-control" value="<?= View::e($p['subtitle'] ?? '') ?>">
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold small">Main Body / Overview Content <span class="text-danger">*</span></label>
                            <textarea name="content" class="form-control" rows="8" required><?= View::e($p['content']) ?></textarea>
                            <div class="form-text small">Standard paragraphs or clean HTML formatting allowed.</div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold small">Meta Description (SEO &amp; Search Engines)</label>
                            <input type="text" name="meta_description" class="form-control" value="<?= View::e($p['meta_description'] ?? '') ?>">
                        </div>

                        <div class="d-flex justify-content-between align-items-center mt-3 pt-3 border-top">
                            <a href="<?= View::url('/' . ($p['page_key'] === 'home' ? '' : $p['page_key'])) ?>" target="_blank" class="btn btn-sm btn-link text-decoration-none">
                                <i class="fa-solid fa-eye me-1"></i> Preview <?= ucfirst($p['page_key']) ?> Live
                            </a>
                            <button type="submit" class="btn btn-primary-eis px-4">
                                <i class="fa-solid fa-save me-1"></i> Save Changes
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        <?php endforeach; ?>
    </div>
</div>
