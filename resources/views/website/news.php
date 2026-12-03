<?php
use App\Helpers\View;
?>

<!-- Header Banner -->
<section class="py-5 text-center" style="background: linear-gradient(135deg, rgba(250, 250, 234, 0.95) 0%, rgba(222, 239, 252, 0.8) 100%); border-bottom: 1px solid var(--eis-border);">
    <div class="container py-3">
        <span class="badge-brand mb-2">Campus Bulletins</span>
        <h1 class="fw-bold display-5 mb-2">News &amp; Announcements</h1>
        <p class="text-muted max-w-700 mx-auto">
            Stay informed with the latest official circulars, academic notices, and school community achievements.
        </p>
    </div>
</section>

<!-- News & Announcements List -->
<section class="py-5 bg-white">
    <div class="container py-3">
        <div class="row g-4 justify-content-center">
            <div class="col-lg-9">
                <?php if (!empty($announcements)): ?>
                    <div class="d-flex flex-column gap-4">
                        <?php foreach ($announcements as $notice): ?>
                            <div class="card-modern p-4 card-lift">
                                <div class="d-flex flex-wrap justify-content-between align-items-center mb-3">
                                    <span class="badge-brand">
                                        <i class="fa-solid fa-bullhorn me-1"></i> <?= View::e($notice['badge'] ?? 'Notice') ?>
                                    </span>
                                    <span class="text-muted small">
                                        <i class="fa-regular fa-clock me-1"></i> Published: <?= date('M d, Y', strtotime($notice['created_at'])) ?>
                                    </span>
                                </div>
                                <h4 class="fw-bold mb-2"><?= View::e($notice['title']) ?></h4>
                                <div class="text-muted mb-3" style="line-height: 1.7;">
                                    <?= nl2br(View::e($notice['content'])) ?>
                                </div>
                                <div class="border-top pt-2 d-flex justify-content-between align-items-center text-muted small">
                                    <span><i class="fa-solid fa-school me-1 text-primary-green"></i> Elmwood International School Administration</span>
                                    <span class="text-success"><i class="fa-solid fa-circle-check me-1"></i> Official Circular</span>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <div class="empty-state">
                        <div class="empty-state-icon">
                            <i class="fa-solid fa-newspaper"></i>
                        </div>
                        <h4 class="empty-state-title">No Active Announcements</h4>
                        <p class="empty-state-text">All school circulars and parent bulletins are current. New updates will be displayed here as published.</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>
