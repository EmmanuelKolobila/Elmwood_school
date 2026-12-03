<?php
use App\Helpers\View;
?>

<!-- Header Banner -->
<section class="py-5 text-center" style="background: linear-gradient(135deg, rgba(250, 250, 234, 0.95) 0%, rgba(222, 239, 252, 0.8) 100%); border-bottom: 1px solid var(--eis-border);">
    <div class="container py-3">
        <span class="badge-brand mb-2">School Calendar</span>
        <h1 class="fw-bold display-5 mb-2">Events &amp; School Term Dates</h1>
        <p class="text-muted max-w-700 mx-auto">
            Mark your calendar for upcoming parent-teacher conferences, athletic galas, exhibitions, and term breaks.
        </p>
    </div>
</section>

<!-- Events List -->
<section class="py-5 bg-white">
    <div class="container py-3">
        <div class="row g-4 justify-content-center">
            <div class="col-lg-9">
                <?php if (!empty($events)): ?>
                    <div class="d-flex flex-column gap-3">
                        <?php foreach ($events as $ev): ?>
                            <div class="event-card">
                                <div class="event-date-badge flex-shrink-0">
                                    <div class="day"><?= date('d', strtotime($ev['event_date'])) ?></div>
                                    <div class="month"><?= date('M', strtotime($ev['event_date'])) ?></div>
                                </div>
                                <div class="flex-grow-1">
                                    <div class="d-flex flex-wrap gap-2 align-items-center mb-1">
                                        <h5 class="fw-bold mb-0"><?= View::e($ev['title']) ?></h5>
                                        <span class="badge bg-light text-dark border small"><?= View::e($ev['audience']) ?></span>
                                    </div>
                                    <p class="text-muted small mb-2"><?= View::e($ev['description']) ?></p>
                                    <div class="d-flex flex-wrap gap-3 text-muted small">
                                        <span><i class="fa-regular fa-clock me-1 text-primary-green"></i> <?= date('h:i A', strtotime($ev['start_time'])) ?> - <?= date('h:i A', strtotime($ev['end_time'])) ?></span>
                                        <span><i class="fa-solid fa-location-dot me-1 text-primary-green"></i> <?= View::e($ev['location']) ?></span>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <div class="empty-state">
                        <div class="empty-state-icon">
                            <i class="fa-regular fa-calendar-xmark"></i>
                        </div>
                        <h4 class="empty-state-title">No Events Scheduled</h4>
                        <p class="empty-state-text">Check back soon for the updated term calendar and upcoming co-curricular activities.</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>
