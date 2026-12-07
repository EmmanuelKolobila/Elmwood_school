<?php
use App\Helpers\View;
?>
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <div>
        <h3 class="fw-bold mb-1" style="color:#5d7936;"><i class="bi bi-shield-lock me-2"></i>Teaching Assistant Result Entry Permissions</h3>
        <p class="text-muted small mb-0">
            Grant or revoke tightly scoped result-entry permissions for Teaching Assistants per exact Class, Subject, Academic Year &amp; Term.
        </p>
    </div>
    <a href="<?= View::url('/teacher/results?academic_year_id=' . $yearId . '&term_id=' . $termId) ?>" class="btn btn-sm btn-outline-success">
        <i class="bi bi-arrow-left me-1"></i> Back to Result Entry
    </a>
</div>

<div class="card border-0 shadow-sm mb-3" style="border-radius:14px;">
    <div class="card-body">
        <form method="GET" action="<?= View::url('/teacher/lead-permissions') ?>" class="row g-2 align-items-end">
            <div class="col-md-4">
                <label class="form-label small fw-semibold text-muted mb-1">Academic Year</label>
                <select name="academic_year_id" class="form-select form-select-sm" onchange="this.form.submit()">
                    <?php foreach ($years as $y): ?>
                        <option value="<?= (int)$y['id'] ?>" <?= (int)$y['id'] === (int)$yearId ? 'selected' : '' ?>><?= View::e($y['name']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-4">
                <label class="form-label small fw-semibold text-muted mb-1">Term</label>
                <select name="term_id" class="form-select form-select-sm" onchange="this.form.submit()">
                    <?php foreach ($terms as $t): ?>
                        <option value="<?= (int)$t['id'] ?>" <?= (int)$t['id'] === (int)$termId ? 'selected' : '' ?>><?= View::e($t['name']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
        </form>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-4">
        <div class="card border-0 shadow-sm" style="border-radius:14px;">
            <div class="card-header bg-white py-3">
                <h6 class="fw-bold mb-0"><i class="bi bi-person-plus text-success me-1"></i> Grant Assistant Access</h6>
            </div>
            <div class="card-body">
                <?php if (empty($assistants)): ?>
                    <div class="alert alert-info small mb-0">No active Teaching Assistant accounts found in the staff registry.</div>
                <?php elseif (empty($authorizedPairs)): ?>
                    <div class="alert alert-warning small mb-0">No Lead Teacher classes/subjects found under your account for this term.</div>
                <?php else: ?>
                    <form method="POST" action="<?= View::url('/teacher/lead-permissions/grant') ?>">
                        <?= View::csrfField() ?>
                        <input type="hidden" name="academic_year_id" value="<?= (int)$yearId ?>">
                        <input type="hidden" name="term_id" value="<?= (int)$termId ?>">
                        <input type="hidden" name="class_id" id="permClassId" value="<?= (int)($authorizedPairs[0]['class_id'] ?? 0) ?>">
                        <input type="hidden" name="subject_id" id="permSubjectId" value="<?= (int)($authorizedPairs[0]['subject_id'] ?? 0) ?>">

                        <div class="mb-3">
                            <label class="form-label small fw-semibold">Teaching Assistant</label>
                            <select name="assistant_teacher_id" class="form-select form-select-sm" required>
                                <option value="">Select Teaching Assistant...</option>
                                <?php foreach ($assistants as $as): ?>
                                    <option value="<?= (int)$as['id'] ?>">
                                        <?= View::e($as['first_name'] . ' ' . $as['last_name']) ?> (<?= View::e($as['staff_id']) ?>)
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label small fw-semibold">Exact Class &amp; Subject Scope</label>
                            <select id="permPairSelect" class="form-select form-select-sm" onchange="setPermPair(this.value)" required>
                                <?php foreach ($authorizedPairs as $pair):
                                    if (empty($pair['can_review'])) continue;
                                    $val = $pair['class_id'] . ':' . $pair['subject_id'];
                                ?>
                                    <option value="<?= $val ?>">
                                        <?= View::e(($pair['class_nickname'] ?: $pair['class_name']) . ' — ' . $pair['subject_name']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="mb-3 form-check">
                            <input type="checkbox" class="form-check-input" id="canSubmitChk" name="can_submit" value="1" checked>
                            <label class="form-check-label small" for="canSubmitChk">
                                Allow assistant to submit completed marks for Lead Teacher review
                            </label>
                        </div>

                        <div class="mb-3">
                            <label class="form-label small fw-semibold">Assignment Note</label>
                            <textarea name="notes" rows="2" class="form-control form-control-sm" placeholder="Optional instruction or scope note..."></textarea>
                        </div>

                        <button type="submit" class="btn w-100 text-white fw-semibold" style="background:#5d7936;">
                            <i class="bi bi-check-circle me-1"></i> Grant Scoped Permission
                        </button>
                    </form>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <div class="col-lg-8">
        <div class="card border-0 shadow-sm" style="border-radius:14px;">
            <div class="card-header bg-white py-3">
                <h6 class="fw-bold mb-0"><i class="bi bi-list-check text-primary me-1"></i> Granted Permissions &amp; Audit History</h6>
            </div>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0 small">
                    <thead class="table-light">
                        <tr>
                            <th>Teaching Assistant</th>
                            <th>Class &amp; Subject</th>
                            <th>Scope</th>
                            <th>Status</th>
                            <th>Granted By / At</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($permissions)): ?>
                            <tr>
                                <td colspan="6" class="text-center text-muted py-4">No assistant permissions granted for this term.</td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($permissions as $p): ?>
                                <tr>
                                    <td>
                                        <div class="fw-semibold"><?= View::e($p['assistant_first'] . ' ' . $p['assistant_last']) ?></div>
                                        <small class="text-muted"><?= View::e($p['assistant_staff_id']) ?></small>
                                    </td>
                                    <td>
                                        <div><?= View::e($p['class_nickname'] ?: $p['class_name']) ?></div>
                                        <small class="text-muted"><?= View::e($p['subject_name']) ?></small>
                                    </td>
                                    <td>
                                        <span class="badge bg-light text-dark border">Draft</span>
                                        <?php if (!empty($p['can_submit'])): ?>
                                            <span class="badge bg-info text-dark">Submit</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <span class="badge bg-<?= $p['status'] === 'Active' ? 'success' : 'secondary' ?>">
                                            <?= View::e($p['status']) ?>
                                        </span>
                                    </td>
                                    <td>
                                        <div><?= View::e(($p['granted_by_first'] ?? '') . ' ' . ($p['granted_by_last'] ?? '')) ?></div>
                                        <small class="text-muted"><?= View::formatDateTime($p['granted_at'] ?? null) ?></small>
                                    </td>
                                    <td>
                                        <?php if ($p['status'] === 'Active'): ?>
                                            <form method="POST" action="<?= View::url('/teacher/lead-permissions/revoke/' . (int)$p['id']) ?>" onsubmit="return confirm('Revoke this Teaching Assistant\'s access immediately?');">
                                                <?= View::csrfField() ?>
                                                <input type="hidden" name="reason" value="Revoked by Lead Teacher">
                                                <button type="submit" class="btn btn-sm btn-outline-danger">Revoke</button>
                                            </form>
                                        <?php else: ?>
                                            <span class="text-muted"><?= View::e($p['revoke_reason'] ?: 'Revoked') ?></span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script>
function setPermPair(val) {
    if (!val || val.indexOf(':') === -1) return;
    const p = val.split(':');
    document.getElementById('permClassId').value = p[0];
    document.getElementById('permSubjectId').value = p[1];
}
document.addEventListener('DOMContentLoaded', () => {
    const sel = document.getElementById('permPairSelect');
    if (sel && sel.value) setPermPair(sel.value);
});
</script>
