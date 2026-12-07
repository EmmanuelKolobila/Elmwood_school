<?php
use App\Helpers\View;
?>
<div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center mb-4 gap-3">
    <div>
        <h2 class="h4 fw-bold mb-1" style="color: var(--eis-primary);">
            <i class="fa-solid fa-key me-2"></i>Result Entry Permissions (Oversight)
        </h2>
        <p class="text-muted small mb-0">Audit and manage specific class, subject &amp; term result-entry grants for Teaching Assistants</p>
    </div>
    <button type="button" class="btn btn-sm btn-primary-green" data-bs-toggle="modal" data-bs-target="#adminPermModal">
        <i class="fa-solid fa-plus me-1"></i> Grant Assistant Permission
    </button>
</div>

<div class="card-modern overflow-hidden">
    <div class="table-responsive">
        <table class="table table-modern">
            <thead>
                <tr>
                    <th>Teaching Assistant</th>
                    <th>Class &amp; Subject</th>
                    <th>Academic Period</th>
                    <th>Capabilities</th>
                    <th>Granted By</th>
                    <th>Status</th>
                    <th class="text-end">Action</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($permissions)): ?>
                    <tr><td colspan="7" class="text-center py-5 text-muted">No teaching assistant result-entry permissions recorded for this period.</td></tr>
                <?php else: ?>
                    <?php foreach ($permissions as $p): ?>
                        <tr>
                            <td>
                                <div class="fw-bold text-dark"><?= View::e($p['assistant_first'] . ' ' . $p['assistant_last']) ?></div>
                                <small class="text-muted font-monospace"><?= View::e($p['assistant_staff_id']) ?></small>
                            </td>
                            <td>
                                <div class="fw-semibold"><?= View::e($p['subject_name']) ?></div>
                                <small class="text-muted"><?= View::e($p['class_name']) ?> (<?= View::e($p['class_nickname']) ?>)</small>
                            </td>
                            <td><small><?= View::e($p['year_name']) ?> &bull; <?= View::e($p['term_name']) ?></small></td>
                            <td>
                                <span class="badge bg-light text-dark border">Enter Drafts</span>
                                <?php if ((int)$p['can_submit'] === 1): ?>
                                    <span class="badge bg-info-subtle text-info-emphasis border">Submit to Lead</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <small class="text-dark"><?= View::e($p['granted_by_first'] . ' ' . $p['granted_by_last']) ?></small>
                                <div class="text-muted" style="font-size: 0.7rem;"><?= View::formatDateTime($p['granted_at']) ?></div>
                            </td>
                            <td>
                                <?php if ($p['status'] === 'Active'): ?>
                                    <span class="badge bg-success-subtle text-success border">Active</span>
                                <?php else: ?>
                                    <span class="badge bg-secondary-subtle text-muted border"><?= View::e($p['status']) ?></span>
                                    <?php if (!empty($p['revoke_reason'])): ?>
                                        <div class="text-muted" style="font-size: 0.7rem;"><?= View::e($p['revoke_reason']) ?></div>
                                    <?php endif; ?>
                                <?php endif; ?>
                            </td>
                            <td class="text-end">
                                <?php if ($p['status'] === 'Active'): ?>
                                    <form method="POST" action="<?= View::url('/admin/academic/permissions/revoke/' . (int)$p['id']) ?>" class="d-inline" onsubmit="return confirm('Revoke this permission immediately?');">
                                        <?= View::csrfField() ?>
                                        <button type="submit" class="btn btn-sm btn-outline-danger">Revoke</button>
                                    </form>
                                <?php else: ?>
                                    <span class="text-muted small">&mdash;</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Modal: Grant Permission -->
<div class="modal fade" id="adminPermModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4">
            <form method="POST" action="<?= View::url('/admin/academic/permissions/grant') ?>">
                <?= View::csrfField() ?>
                <input type="hidden" name="academic_year_id" value="<?= $yearId ?>">
                <input type="hidden" name="term_id" value="<?= $termId ?>">
                <div class="modal-header border-0 pt-4 px-4">
                    <h5 class="fw-bold mb-0" style="color: var(--eis-primary);">Grant Assistant Result Permission</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body p-4">
                    <?php if (empty($assistants)): ?>
                        <div class="alert alert-warning small">No active Teaching Assistant staff accounts found. Create one under Staff / Teachers with role Teaching Assistant.</div>
                    <?php else: ?>
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Teaching Assistant *</label>
                            <select name="assistant_teacher_id" class="form-select" required>
                                <?php foreach ($assistants as $as): ?>
                                    <option value="<?= (int)$as['id'] ?>"><?= View::e($as['first_name'] . ' ' . $as['last_name'] . ' (' . $as['staff_id'] . ')') ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Class *</label>
                            <select name="class_id" class="form-select" required>
                                <?php foreach ($classes as $c): ?><option value="<?= (int)$c['id'] ?>"><?= View::e($c['name']) ?> (<?= View::e($c['nickname']) ?>)</option><?php endforeach; ?>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Subject *</label>
                            <select name="subject_id" class="form-select" required>
                                <?php foreach ($subjects as $s): ?><option value="<?= (int)$s['id'] ?>"><?= View::e($s['name']) ?></option><?php endforeach; ?>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-check"><input type="checkbox" class="form-check-input" name="can_submit" value="1" checked> Allow submitting results to Lead Teacher for review</label>
                        </div>
                        <div class="mb-0">
                            <label class="form-label fw-semibold">Notes</label>
                            <input type="text" name="notes" class="form-control" placeholder="e.g. Authorized for Term 1 coursework">
                        </div>
                    <?php endif; ?>
                </div>
                <div class="modal-footer border-0 px-4 pb-4">
                    <button type="button" class="btn btn-light border" data-bs-dismiss="modal">Close</button>
                    <?php if (!empty($assistants)): ?>
                        <button type="submit" class="btn btn-primary-green px-4">Grant Permission</button>
                    <?php endif; ?>
                </div>
            </form>
        </div>
    </div>
</div>
