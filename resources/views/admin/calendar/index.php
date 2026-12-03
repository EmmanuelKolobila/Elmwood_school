<?php
use App\Helpers\View;
?>

<div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">
    <div>
        <h3 class="fw-bold mb-1" style="color: var(--eis-primary);">Academic Calendar &amp; Terms</h3>
        <p class="text-muted small mb-0">Configure academic years, semester terms, and active session boundaries</p>
    </div>
    <div class="d-flex gap-2">
        <button type="button" class="btn btn-primary-green btn-sm" data-bs-toggle="modal" data-bs-target="#addYearModal">
            <i class="fa-solid fa-plus me-1"></i> New Academic Year
        </button>
        <button type="button" class="btn btn-outline-green btn-sm" data-bs-toggle="modal" data-bs-target="#addTermModal">
            <i class="fa-solid fa-plus me-1"></i> Add Term
        </button>
    </div>
</div>

<!-- Active Session Highlight Card -->
<div class="card-modern p-4 mb-4 border-2" style="background: linear-gradient(135deg, #ffffff 0%, var(--eis-primary-subtle) 100%); border-color: rgba(93,121,54,0.3);">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
        <div>
            <span class="badge-brand mb-2"><i class="fa-solid fa-clock-rotate-left me-1"></i> Currently Active Session</span>
            <h4 class="fw-bold mb-1">
                <?= View::e($currentYear['name'] ?? 'No Year Set') ?> 
                &bull; 
                <span class="text-primary-green"><?= View::e($currentTerm['name'] ?? 'No Term Active') ?></span>
            </h4>
            <p class="text-muted small mb-0">
                Term Period: <?= !empty($currentTerm) ? date('M d, Y', strtotime($currentTerm['start_date'])) . ' – ' . date('M d, Y', strtotime($currentTerm['end_date'])) : 'N/A' ?>
            </p>
        </div>
        <div>
            <span class="badge bg-success p-2 fs-6"><i class="fa-solid fa-circle-check me-1"></i> In Session</span>
        </div>
    </div>
</div>

<!-- Academic Years List -->
<div class="row g-4">
    <?php foreach ($years as $yr): ?>
        <div class="col-12">
            <div class="card-modern p-4">
                <div class="d-flex flex-wrap justify-content-between align-items-center mb-3 border-bottom pb-2">
                    <div>
                        <div class="d-flex align-items-center gap-2">
                            <h4 class="fw-bold mb-0"><?= View::e($yr['name']) ?></h4>
                            <?php if ($yr['is_current']): ?>
                                <span class="badge bg-success">Current Year</span>
                            <?php else: ?>
                                <a href="<?= View::url("/admin/calendar/years/set-current/{$yr['id']}") ?>" class="btn btn-sm btn-outline-secondary py-0">
                                    Set as Current
                                </a>
                            <?php endif; ?>
                        </div>
                        <span class="small text-muted">
                            <?= date('M d, Y', strtotime($yr['start_date'])) ?> – <?= date('M d, Y', strtotime($yr['end_date'])) ?>
                        </span>
                    </div>
                    <div>
                        <span class="badge-brand"><?= count($yr['terms']) ?> Terms</span>
                    </div>
                </div>

                <!-- Terms Table -->
                <div class="table-responsive-wrapper">
                    <table class="table table-modern">
                        <thead>
                            <tr>
                                <th>Term Number</th>
                                <th>Term Name</th>
                                <th>Start Date</th>
                                <th>End Date</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($yr['terms'])): ?>
                                <?php foreach ($yr['terms'] as $tm): ?>
                                    <tr>
                                        <td class="fw-bold font-monospace">Term <?= (int)$tm['term_number'] ?></td>
                                        <td class="fw-semibold"><?= View::e($tm['name']) ?></td>
                                        <td class="small"><?= date('M d, Y', strtotime($tm['start_date'])) ?></td>
                                        <td class="small"><?= date('M d, Y', strtotime($tm['end_date'])) ?></td>
                                        <td>
                                            <?php if ($tm['is_current']): ?>
                                                <span class="badge bg-success"><i class="fa-solid fa-check me-1"></i> Active Term</span>
                                            <?php else: ?>
                                                <span class="badge bg-light text-muted border">Inactive</span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <?php if (!$tm['is_current']): ?>
                                                <a href="<?= View::url("/admin/calendar/terms/set-current/{$tm['id']}") ?>" class="btn btn-sm btn-outline-green">
                                                    Make Active
                                                </a>
                                            <?php else: ?>
                                                <span class="small text-success fw-bold">Active</span>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr><td colspan="6" class="text-center py-3 text-muted">No terms added to this academic year yet.</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    <?php endforeach; ?>
</div>

<!-- Modal: Add Academic Year -->
<div class="modal fade" id="addYearModal" tabindex="-1" aria-labelledby="addYearModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content border-0 shadow">
            <form action="<?= View::url('/admin/calendar/years/store') ?>" method="POST">
                <?= View::csrfField() ?>
                <div class="modal-header border-bottom">
                    <h5 class="modal-title fw-bold" id="addYearModalLabel">Add Academic Year</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="form-label" for="yr_name">Academic Year Name <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="yr_name" name="name" placeholder="e.g. 2027/2028" required>
                    </div>
                    <div class="row g-2 mb-3">
                        <div class="col-sm-6">
                            <label class="form-label" for="yr_start_date">Start Date <span class="text-danger">*</span></label>
                            <input type="date" class="form-control" id="yr_start_date" name="start_date" required>
                        </div>
                        <div class="col-sm-6">
                            <label class="form-label" for="yr_end_date">End Date <span class="text-danger">*</span></label>
                            <input type="date" class="form-control" id="yr_end_date" name="end_date" required>
                        </div>
                    </div>
                    <div class="form-check form-switch mt-2">
                        <input class="form-check-input" type="checkbox" id="yr_is_current" name="is_current" value="1">
                        <label class="form-check-label" for="yr_is_current">Set as Current Active Year</label>
                    </div>
                </div>
                <div class="modal-footer border-top">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary-green">Create Year</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal: Add Academic Term -->
<div class="modal fade" id="addTermModal" tabindex="-1" aria-labelledby="addTermModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content border-0 shadow">
            <form action="<?= View::url('/admin/calendar/terms/store') ?>" method="POST">
                <?= View::csrfField() ?>
                <div class="modal-header border-bottom">
                    <h5 class="modal-title fw-bold" id="addTermModalLabel">Add Academic Term</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="form-label" for="term_year_id">Academic Year <span class="text-danger">*</span></label>
                        <select class="form-select" id="term_year_id" name="academic_year_id" required>
                            <?php foreach ($years as $y): ?>
                                <option value="<?= $y['id'] ?>" <?= $y['is_current'] ? 'selected' : '' ?>><?= View::e($y['name']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="row g-2 mb-3">
                        <div class="col-sm-8">
                            <label class="form-label" for="term_name">Term Name <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="term_name" name="name" placeholder="e.g. Term 1 (Autumn)" required>
                        </div>
                        <div class="col-sm-4">
                            <label class="form-label" for="term_number">Term # <span class="text-danger">*</span></label>
                            <input type="number" class="form-control" id="term_number" name="term_number" min="1" max="4" value="1" required>
                        </div>
                    </div>

                    <div class="row g-2 mb-3">
                        <div class="col-sm-6">
                            <label class="form-label" for="term_start_date">Start Date <span class="text-danger">*</span></label>
                            <input type="date" class="form-control" id="term_start_date" name="start_date" required>
                        </div>
                        <div class="col-sm-6">
                            <label class="form-label" for="term_end_date">End Date <span class="text-danger">*</span></label>
                            <input type="date" class="form-control" id="term_end_date" name="end_date" required>
                        </div>
                    </div>

                    <div class="form-check form-switch mt-2">
                        <input class="form-check-input" type="checkbox" id="term_is_current" name="is_current" value="1">
                        <label class="form-check-label" for="term_is_current">Set as Current Active Term</label>
                    </div>
                </div>
                <div class="modal-footer border-top">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary-green">Add Term</button>
                </div>
            </form>
        </div>
    </div>
</div>
