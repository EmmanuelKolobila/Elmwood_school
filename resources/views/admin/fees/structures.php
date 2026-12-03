<?php
use App\Helpers\View;
use App\Helpers\Session;
?>
<div class="row align-items-center mb-4">
    <div class="col-md-7">
        <h2 class="h4 fw-bold mb-1" style="color: var(--eis-primary);">
            <i class="fa-solid fa-tags me-2"></i>Fee Structures & Tariffs
        </h2>
        <p class="text-muted small mb-0">
            Define tuition, meals, uniforms, development fees, and transport tariffs by department or class
        </p>
    </div>
    <div class="col-md-5 text-md-end mt-3 mt-md-0 d-flex gap-2 justify-content-md-end">
        <button type="button" class="btn btn-primary-eis shadow-sm" data-bs-toggle="modal" data-bs-target="#newStructureModal">
            <i class="fa-solid fa-plus me-1"></i> Add Fee Item
        </button>
        <a href="<?= View::url('/admin/fees') ?>" class="btn btn-light border">
            <i class="fa-solid fa-arrow-left me-1"></i> Dashboard
        </a>
    </div>
</div>

<!-- Structures Table Card -->
<div class="card border-0 shadow-sm rounded-4 bg-white overflow-hidden mb-4">
    <div class="card-header bg-white border-0 py-3 px-4 d-flex justify-content-between align-items-center">
        <h5 class="fw-bold mb-0" style="color: var(--eis-primary);">Fee Tariff Catalog</h5>
        <span class="badge bg-light text-muted border"><?= count($structures) ?> items configured</span>
    </div>
    <div class="card-body p-0">
        <?php if (empty($structures)): ?>
            <div class="text-center py-5">
                <i class="fa-solid fa-receipt text-muted fa-3x mb-3"></i>
                <p class="text-muted">No fee structure items configured yet. Click "Add Fee Item" to define your fee schedule.</p>
            </div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light" style="font-size: 0.8rem; text-transform: uppercase;">
                        <tr>
                            <th class="ps-4">Fee Item / Title</th>
                            <th>Term & Year</th>
                            <th>Applicable Scope</th>
                            <th>Amount (GHA)</th>
                            <th>Description</th>
                            <th class="text-end pe-4">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($structures as $st): ?>
                            <tr>
                                <td class="ps-4">
                                    <div class="fw-bold text-dark"><?= View::e($st['fee_title']) ?></div>
                                </td>
                                <td>
                                    <small class="text-muted"><?= View::e($st['term_name']) ?> &bull; <?= View::e($st['year_name']) ?></small>
                                </td>
                                <td>
                                    <?php if (!empty($st['class_name'])): ?>
                                        <span class="badge bg-primary-subtle text-primary border border-primary-subtle">
                                            Class: <?= View::e($st['class_name']) ?> (<?= View::e($st['class_nickname'] ?: 'Class') ?>)
                                        </span>
                                    <?php elseif (!empty($st['department_name'])): ?>
                                        <span class="badge rounded-pill text-dark border" style="background: var(--eis-accent);">
                                            Dept: <?= View::e($st['department_name']) ?>
                                        </span>
                                    <?php else: ?>
                                        <span class="badge bg-light text-dark border">Universal / All</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <strong class="text-dark">GHA <?= number_format((float)$st['amount']) ?></strong>
                                </td>
                                <td>
                                    <small class="text-muted"><?= View::e($st['description'] ?: '-') ?></small>
                                </td>
                                <td class="text-end pe-4">
                                    <a href="<?= View::url('/admin/fees/structures/delete/' . $st['id']) ?>" class="btn btn-sm btn-outline-danger py-1 px-2" onclick="return confirm('Delete this fee tariff item?');">
                                        <i class="fa-solid fa-trash"></i>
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

<!-- Modal: New Fee Structure -->
<div class="modal fade" id="newStructureModal" tabindex="-1" aria-labelledby="newStructureModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow rounded-4">
            <form method="POST" action="<?= View::url('/admin/fees/structures/store') ?>">
                <input type="hidden" name="csrf_token" value="<?= View::e(Session::getCsrfToken()) ?>">
                
                <div class="modal-header border-0 pt-4 px-4 pb-0">
                    <h5 class="modal-title fw-bold" id="newStructureModalLabel" style="color: var(--eis-primary);">
                        <i class="fa-solid fa-plus-circle me-2"></i>Add Fee Tariff Item
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Fee Title <span class="text-danger">*</span></label>
                        <input type="text" name="fee_title" class="form-control" placeholder="e.g. Tuition Fee, Meals & Nutrition, Uniform Package, Transport Levy" required>
                    </div>

                    <div class="row g-2 mb-3">
                        <div class="col-6">
                            <label class="form-label small fw-semibold">Department (Optional)</label>
                            <select name="department_id" class="form-select">
                                <option value="">-- All Departments --</option>
                                <?php foreach ($departments as $d): ?>
                                    <option value="<?= $d['id'] ?>"><?= View::e($d['name']) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-6">
                            <label class="form-label small fw-semibold">Specific Class (Optional)</label>
                            <select name="class_id" class="form-select">
                                <option value="">-- All Classes --</option>
                                <?php foreach ($classes as $c): ?>
                                    <option value="<?= $c['id'] ?>"><?= View::e($c['name']) ?> (<?= View::e($c['nickname'] ?: 'Class') ?>)</option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Amount (GHA) <span class="text-danger">*</span></label>
                        <input type="number" step="1000" min="0" name="amount" class="form-control" placeholder="e.g. 1500000" required>
                    </div>

                    <div class="mb-2">
                        <label class="form-label small fw-semibold">Description / Notes</label>
                        <textarea name="description" class="form-control" rows="2" placeholder="Details of what this fee covers..."></textarea>
                    </div>
                </div>

                <div class="modal-footer border-0 pb-4 px-4 pt-0">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary-eis">
                        <i class="fa-solid fa-check me-1"></i> Save Tariff
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
