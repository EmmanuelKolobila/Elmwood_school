<?php
use App\Helpers\View;
?>

<!-- Header Banner -->
<section class="py-5 text-center" style="background: linear-gradient(135deg, rgba(250, 250, 234, 0.95) 0%, rgba(222, 239, 252, 0.8) 100%); border-bottom: 1px solid var(--eis-border);">
    <div class="container py-3">
        <span class="badge-brand mb-2">Moments of Joy &amp; Discovery</span>
        <h1 class="fw-bold display-5 mb-2">School Activities &amp; Gallery</h1>
        <p class="text-muted max-w-700 mx-auto">
            Explore daily life, athletic events, STEM exhibitions, and creative achievements at Elmwood International School.
        </p>
    </div>
</section>

<!-- Filter Navigation -->
<div class="bg-white border-bottom py-3 sticky-top" style="top: 72px; z-index: 990;">
    <div class="container">
        <div class="d-flex flex-wrap justify-content-center gap-2">
            <button class="btn btn-sm gallery-filter-btn <?= ($activeCategory === 'all') ? 'btn-primary-green active' : 'btn-outline-green' ?>" data-filter="all">
                All Activities
            </button>
            <button class="btn btn-sm gallery-filter-btn <?= ($activeCategory === 'STEM & Robotics') ? 'btn-primary-green active' : 'btn-outline-green' ?>" data-filter="STEM & Robotics">
                STEM &amp; Robotics
            </button>
            <button class="btn btn-sm gallery-filter-btn <?= ($activeCategory === 'Arts & Culture') ? 'btn-primary-green active' : 'btn-outline-green' ?>" data-filter="Arts & Culture">
                Arts &amp; Culture
            </button>
            <button class="btn btn-sm gallery-filter-btn <?= ($activeCategory === 'Sports') ? 'btn-primary-green active' : 'btn-outline-green' ?>" data-filter="Sports">
                Sports &amp; Athletics
            </button>
            <button class="btn btn-sm gallery-filter-btn <?= ($activeCategory === 'Community') ? 'btn-primary-green active' : 'btn-outline-green' ?>" data-filter="Community">
                Community &amp; SEND
            </button>
        </div>
    </div>
</div>

<!-- Gallery Grid -->
<section class="py-5 bg-white">
    <div class="container py-3">
        <div class="row g-4" id="galleryContainer">
            <?php if (!empty($activities)): ?>
                <?php foreach ($activities as $act): ?>
                    <div class="col-lg-4 col-md-6 gallery-item" data-category="<?= View::e($act['category']) ?>">
                        <div class="gallery-card">
                            <div class="gallery-img-container d-flex align-items-center justify-content-center text-muted">
                                <i class="fa-solid fa-camera fa-3x" style="color: var(--eis-primary); opacity: 0.4;"></i>
                                <span class="gallery-badge"><?= View::e($act['category']) ?></span>
                            </div>
                            <div class="p-3">
                                <div class="text-muted small mb-1">
                                    <i class="fa-regular fa-calendar me-1"></i> <?= date('F j, Y', strtotime($act['activity_date'])) ?>
                                </div>
                                <h5 class="fw-bold mb-2 fs-6"><?= View::e($act['title']) ?></h5>
                                <p class="text-muted small mb-0">
                                    <?= View::e($act['description']) ?>
                                </p>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="col-12 text-center py-5">
                    <div class="empty-state">
                        <div class="empty-state-icon">
                            <i class="fa-solid fa-images"></i>
                        </div>
                        <h4 class="empty-state-title">No Media Found in this Category</h4>
                        <p class="empty-state-text">Check back soon as our educators and media coordinators upload fresh photos and highlights from school life.</p>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>
