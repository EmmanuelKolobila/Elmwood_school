<?php
use App\Helpers\View;
?>
<div class="row align-items-center mb-4">
    <div class="col-md-7">
        <h2 class="h4 fw-bold mb-1" style="color: var(--eis-primary);">
            <i class="fa-solid fa-calendar-days me-2"></i>School Calendar &amp; Events Management
        </h2>
        <p class="text-muted small mb-0">Schedule school galas, conferences, holidays, and academic exhibitions</p>
    </div>
    <div class="col-md-5 text-md-end mt-3 mt-md-0 d-flex gap-2 justify-content-md-end">
        <button type="button" class="btn btn-primary-eis shadow-sm" data-bs-toggle="modal" data-bs-target="#newEventModal">
            <i class="fa-solid fa-plus me-1"></i> Add New Event
        </button>
        <a href="<?= View::url('/events') ?>" class="btn btn-outline-primary" target="_blank">
            <i class="fa-solid fa-eye me-1"></i> Public Calendar
        </a>
    </div>
</div>

<div class="card border-0 shadow-sm rounded-4 bg-white overflow-hidden mb-4">
    <div class="card-header bg-white border-0 py-3 px-4 d-flex justify-content-between align-items-center">
        <div>
            <h5 class="fw-bold mb-0" style="color: var(--eis-primary);">Scheduled School Events</h5>
            <small class="text-muted">Total <?= count($events) ?> calendar events on record</small>
        </div>
    </div>
    <div class="card-body p-0">
        <?php if (empty($events)): ?>
            <div class="text-center py-5 text-muted">
                <i class="fa-solid fa-calendar-xmark fa-3x mb-3 text-muted"></i>
                <p class="mb-0">No school events scheduled yet.</p>
            </div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0" style="font-size: 0.9rem;">
                    <thead class="table-light" style="font-size: 0.78rem; text-transform: uppercase;">
                        <tr>
                            <th class="ps-4">Date &amp; Time</th>
                            <th>Event Title</th>
                            <th>Location</th>
                            <th>Audience</th>
                            <th>Status</th>
                            <th class="text-end pe-4">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($events as $ev): ?>
                            <tr>
                                <td class="ps-4">
                                    <div class="fw-bold text-dark">
                                        <i class="fa-regular fa-calendar me-1 text-primary"></i>
                                        <?= date('d M Y', strtotime($ev['event_date'])) ?>
                                    </div>
                                    <small class="text-muted">
                                        <?= date('h:i A', strtotime($ev['start_time'])) ?> &ndash; <?= date('h:i A', strtotime($ev['end_time'])) ?>
                                    </small>
                                </td>
                                <td>
                                    <div class="fw-bold text-dark"><?= View::e($ev['title']) ?></div>
                                    <small class="text-muted text-truncate d-inline-block" style="max-width: 300px;">
                                        <?= View::e(substr(strip_tags($ev['description']), 0, 80)) ?>...
                                    </small>
                                </td>
                                <td>
                                    <span class="small text-muted"><i class="fa-solid fa-location-dot me-1 text-danger"></i> <?= View::e($ev['location']) ?></span>
                                </td>
                                <td>
                                    <span class="badge bg-light text-dark border"><?= View::e($ev['audience']) ?></span>
                                </td>
                                <td>
                                    <?php if ($ev['is_published']): ?>
                                        <span class="badge bg-success-subtle text-success border border-success-subtle">Published</span>
                                    <?php else: ?>
                                        <span class="badge bg-secondary-subtle text-muted">Draft</span>
                                    <?php endif; ?>
                                </td>
                                <td class="text-end pe-4">
                                    <a href="<?= View::url('/admin/cms/events/delete/' . $ev['id']) ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Delete this event?');">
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

<!-- Modal: New Event -->
<div class="modal fade" id="newEventModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4">
            <div class="modal-header border-0 pb-0">
                <h5 class="modal-title fw-bold" style="color: var(--eis-primary);">
                    <i class="fa-solid fa-calendar-plus me-2"></i>Schedule School Event
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="<?= View::url('/admin/cms/events/store') ?>" method="POST">
                <?= View::csrfField() ?>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label fw-semibold small">Event Title <span class="text-danger">*</span></label>
                        <input type="text" name="title" class="form-control" placeholder="e.g. Primary Sports Day &amp; Athletics Gala" required>
                    </div>

                    <div class="row g-2 mb-3">
                        <div class="col-6">
                            <label class="form-label fw-semibold small">Event Date <span class="text-danger">*</span></label>
                            <input type="date" name="event_date" class="form-control" value="<?= date('Y-m-d') ?>" required>
                        </div>
                        <div class="col-6">
                            <label class="form-label fw-semibold small">Audience</label>
                            <select name="audience" class="form-select">
                                <option value="All">All School Community</option>
                                <option value="Parents">Parents Only</option>
                                <option value="Students">Students Only</option>
                                <option value="Staff">Staff Only</option>
                                <option value="Public">Public &amp; Visitors</option>
                            </select>
                        </div>
                    </div>

                    <div class="row g-2 mb-3">
                        <div class="col-6">
                            <label class="form-label fw-semibold small">Start Time</label>
                            <input type="time" name="start_time" class="form-control" value="08:30" required>
                        </div>
                        <div class="col-6">
                            <label class="form-label fw-semibold small">End Time</label>
                            <input type="time" name="end_time" class="form-control" value="15:30" required>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold small">Location / Venue</label>
                        <input type="text" name="location" class="form-control" value="Main Campus Assembly Hall" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold small">Event Description <span class="text-danger">*</span></label>
                        <textarea name="description" class="form-control" rows="3" placeholder="Overview of event..." required></textarea>
                    </div>

                    <div class="form-check form-switch">
                        <input class="form-check-input" type="checkbox" name="is_published" value="1" id="publishSwitch" checked>
                        <label class="form-check-label small fw-semibold" for="publishSwitch">Publish to Calendar Immediately</label>
                    </div>
                </div>
                <div class="modal-footer border-0 pt-0">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary-eis px-4">
                        <i class="fa-solid fa-save me-1"></i> Schedule Event
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
