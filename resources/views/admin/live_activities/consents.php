<?php
use App\Helpers\View;
use App\Models\StudentMediaConsent;
?>
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <div>
        <h3 class="fw-bold mb-1" style="color:#5d7936;"><i class="fa-solid fa-file-signature me-2"></i>Parent/Guardian Media Consent Management</h3>
        <p class="text-muted small mb-0">Strict child privacy enforcement: student photos &amp; videos cannot be shared or viewed unless consent is explicitly Granted.</p>
    </div>
</div>

<div class="card border-0 shadow-sm mb-3" style="border-radius:14px;">
    <div class="card-body py-2">
        <form method="GET" action="<?= View::url('/admin/live-activities/consents') ?>" class="row g-2 align-items-end">
            <div class="col-md-4">
                <label class="form-label small fw-semibold text-muted mb-1">Search Student / Parent</label>
                <input type="text" name="search" value="<?= View::e($filters['search'] ?? '') ?>" class="form-control form-control-sm" placeholder="Student name, ID, parent...">
            </div>
            <div class="col-md-3">
                <label class="form-label small fw-semibold text-muted mb-1">Class</label>
                <select name="class_id" class="form-select form-select-sm">
                    <option value="">All Classes</option>
                    <?php foreach ($classes as $cl): ?>
                        <option value="<?= (int)$cl['id'] ?>" <?= (int)($filters['class_id'] ?? 0) === (int)$cl['id'] ? 'selected' : '' ?>><?= View::e($cl['nickname'] ?: $cl['name']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label small fw-semibold text-muted mb-1">Consent Status</label>
                <select name="consent_status" class="form-select form-select-sm">
                    <option value="">All Statuses</option>
                    <?php foreach (StudentMediaConsent::STATUSES as $st): ?>
                        <option value="<?= $st ?>" <?= ($filters['consent_status'] ?? '') === $st ? 'selected' : '' ?>><?= $st ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-2 d-flex gap-1">
                <button type="submit" class="btn btn-sm text-white fw-semibold flex-grow-1" style="background:#5d7936;">Filter</button>
                <a href="<?= View::url('/admin/live-activities/consents') ?>" class="btn btn-sm btn-outline-secondary">Reset</a>
            </div>
        </form>
    </div>
</div>

<div class="card border-0 shadow-sm mb-4" style="border-radius:14px;">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0 small">
            <thead class="table-light">
                <tr>
                    <th>Student</th>
                    <th>Linked Parent</th>
                    <th>Current Consent</th>
                    <th>Granular Scope &amp; Update Form</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($rows as $r):
                    $st = $r['consent_status'] ?? 'Pending';
                    $badgeCls = match ($st) {
                        'Granted'  => 'success',
                        'Declined' => 'danger',
                        'Revoked'  => 'dark',
                        default    => 'warning text-dark',
                    };
                    $sid = (int)$r['student_id'];
                ?>
                    <tr>
                        <td>
                            <div class="fw-bold"><?= View::e($r['first_name'] . ' ' . $r['last_name']) ?></div>
                            <small class="text-muted"><?= View::e($r['student_code'] . ' · ' . ($r['class_nickname'] ?: $r['class_name'])) ?></small>
                        </td>
                        <td>
                            <?php if (!empty($r['parent_name'])): ?>
                                <div class="fw-semibold"><?= View::e($r['parent_name']) ?></div>
                                <small class="text-muted"><?= View::e($r['parent_phone'] ?: $r['parent_email']) ?></small>
                            <?php else: ?>
                                <span class="text-danger">No primary parent linked</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <span class="badge bg-<?= $badgeCls ?>"><?= View::e($st) ?></span>
                            <?php if (!empty($r['consent_date'])): ?>
                                <div class="text-muted mt-1"><?= View::formatDate($r['consent_date']) ?></div>
                            <?php endif; ?>
                            <?php if (!empty($r['documentation_path'])): ?>
                                <div class="mt-1">
                                    <a href="<?= View::url('/live-activities/consent-doc/' . $sid) ?>" target="_blank" class="small text-primary">
                                        <i class="fa-solid fa-paperclip me-1"></i>Doc
                                    </a>
                                </div>
                            <?php endif; ?>
                            <div class="mt-1">
                                <a href="<?= View::url('/admin/live-activities/consents?history_student_id=' . $sid) ?>" class="small text-muted">History</a>
                            </div>
                        </td>
                        <td>
                            <form method="POST" action="<?= View::url('/admin/live-activities/consents/save') ?>" enctype="multipart/form-data" class="row g-2 align-items-center">
                                <?= View::csrfField() ?>
                                <input type="hidden" name="student_id" value="<?= $sid ?>">
                                <input type="hidden" name="parent_id" value="<?= (int)($r['linked_parent_id'] ?? 0) ?>">
                                <div class="col-md-2">
                                    <select name="consent_status" class="form-select form-select-sm">
                                        <?php foreach (StudentMediaConsent::STATUSES as $opt): ?>
                                            <option value="<?= $opt ?>" <?= $st === $opt ? 'selected' : '' ?>><?= $opt ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                                <div class="col-md-4 d-flex flex-wrap gap-2">
                                    <label class="form-check mb-0"><input class="form-check-input" type="checkbox" name="allow_photos" value="1" <?= !empty($r['allow_photos']) ? 'checked' : '' ?>> Photos</label>
                                    <label class="form-check mb-0"><input class="form-check-input" type="checkbox" name="allow_videos" value="1" <?= !empty($r['allow_videos']) ? 'checked' : '' ?>> Videos</label>
                                    <label class="form-check mb-0"><input class="form-check-input" type="checkbox" name="allow_class_group_media" value="1" <?= !empty($r['allow_class_group_media']) ? 'checked' : '' ?>> Group</label>
                                    <label class="form-check mb-0"><input class="form-check-input" type="checkbox" name="allow_individual_media" value="1" <?= !empty($r['allow_individual_media']) ? 'checked' : '' ?>> Indiv.</label>
                                </div>
                                <div class="col-md-3">
                                    <input type="text" name="granted_by_name" value="<?= View::e((string)($r['granted_by_name'] ?? $r['parent_name'] ?? '')) ?>" class="form-control form-control-sm" placeholder="Signed by parent...">
                                </div>
                                <div class="col-md-2">
                                    <input type="file" name="consent_doc" accept=".pdf,.jpg,.jpeg,.png" class="form-control form-control-sm" title="Optional signed consent scan">
                                </div>
                                <div class="col-md-1 d-grid">
                                    <button type="submit" class="btn btn-sm text-white fw-semibold" style="background:#5d7936;">Save</button>
                                </div>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php if (!empty($historyStudentId)): ?>
    <div class="card border-0 shadow-sm" style="border-radius:14px;">
        <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
            <h6 class="fw-bold mb-0">Consent Audit History (Student #<?= (int)$historyStudentId ?>)</h6>
            <a href="<?= View::url('/admin/live-activities/consents') ?>" class="btn btn-sm btn-outline-secondary">Close</a>
        </div>
        <div class="table-responsive">
            <table class="table table-sm mb-0 small">
                <thead class="table-light"><tr><th>Timestamp</th><th>Change</th><th>Scope Flags</th><th>Actor</th><th>Notes</th></tr></thead>
                <tbody>
                    <?php if (empty($consentHistory)): ?>
                        <tr><td colspan="5" class="text-center text-muted py-3">No consent history recorded yet.</td></tr>
                    <?php else: ?>
                        <?php foreach ($consentHistory as $ch): ?>
                            <tr>
                                <td><?= View::formatDateTime($ch['created_at']) ?></td>
                                <td><strong><?= View::e($ch['old_status']) ?> &rarr; <?= View::e($ch['new_status']) ?></strong></td>
                                <td>Photos: <?= $ch['allow_photos'] ? 'Yes' : 'No' ?>, Videos: <?= $ch['allow_videos'] ? 'Yes' : 'No' ?>, Group: <?= $ch['allow_class_group_media'] ? 'Yes' : 'No' ?>, Indiv: <?= $ch['allow_individual_media'] ? 'Yes' : 'No' ?></td>
                                <td><?= View::e(($ch['actor_first'] ?? 'System') . ' ' . ($ch['actor_last'] ?? '') . ' (' . ($ch['changed_by_role'] ?? '') . ')') ?></td>
                                <td><?= View::e($ch['reason'] ?? '-') ?></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
<?php endif; ?>
