<?php
use App\Helpers\View;
?>

<div class="mb-4">
    <a href="<?= View::url('/admin/parents') ?>" class="text-decoration-none small text-muted">
        &larr; Back to Parents Directory
    </a>
</div>

<!-- Header Identity Card -->
<div class="card-modern p-4 mb-4">
    <div class="d-flex flex-wrap align-items-center justify-content-between gap-4">
        <div class="d-flex align-items-center gap-3">
            <?php if (!empty($parent['avatar'])): ?>
                <img src="<?= View::asset($parent['avatar']) ?>" alt="<?= View::e($parent['first_name']) ?>" class="rounded-circle border flex-shrink-0" style="width:72px; height:72px; object-fit:cover;" onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                <div class="rounded-circle align-items-center justify-content-center text-white fw-bold fs-2 flex-shrink-0" style="display:none; width:72px; height:72px; background:var(--eis-primary);">
                    <?= strtoupper(substr($parent['first_name'], 0, 1) . substr($parent['last_name'], 0, 1)) ?>
                </div>
            <?php else: ?>
                <div class="rounded-circle d-flex align-items-center justify-content-center text-white fw-bold fs-2 flex-shrink-0" style="width:72px; height:72px; background:var(--eis-primary);">
                    <?= strtoupper(substr($parent['first_name'], 0, 1) . substr($parent['last_name'], 0, 1)) ?>
                </div>
            <?php endif; ?>
            <div>
                <div class="d-flex flex-wrap align-items-center gap-2 mb-1">
                    <h3 class="fw-bold mb-0 text-dark"><?= View::e($parent['first_name'] . ' ' . $parent['last_name']) ?></h3>
                    <span class="badge bg-light text-dark border"><?= View::e($parent['relationship']) ?></span>
                    <?php if ($parent['account_status'] === 'active'): ?>
                        <span class="badge bg-success">Active Account</span>
                    <?php else: ?>
                        <span class="badge bg-secondary"><?= View::e($parent['account_status']) ?></span>
                    <?php endif; ?>
                </div>
                <div class="d-flex flex-wrap gap-3 text-muted small">
                    <span><i class="fa-solid fa-envelope text-primary-green me-1"></i> <?= View::e($parent['email']) ?></span>
                    <span><i class="fa-solid fa-phone text-primary-green me-1"></i> <?= View::e($parent['phone']) ?></span>
                    <span><i class="fa-solid fa-clock me-1"></i> Last Login: <?= $parent['last_login_at'] ? date('M d, Y h:i A', strtotime($parent['last_login_at'])) : 'Never' ?></span>
                </div>
            </div>
        </div>

        <div class="d-flex gap-2">
            <a href="<?= View::url("/admin/parents/edit/{$parent['id']}") ?>" class="btn btn-outline-green btn-sm">
                <i class="fa-solid fa-pen-to-square me-1"></i> Edit Account
            </a>
            <button type="button" class="btn btn-primary-green btn-sm" data-bs-toggle="modal" data-bs-target="#linkChildModal">
                <i class="fa-solid fa-plus me-1"></i> Link Another Child
            </button>
        </div>
    </div>
</div>

<div class="row g-4">
    <!-- Col 1: Linked Children -->
    <div class="col-lg-7">
        <div class="card-modern p-4">
            <div class="d-flex justify-content-between align-items-center mb-3 border-bottom pb-2">
                <div>
                    <h5 class="fw-bold mb-0">Linked Children (<?= count($parent['children']) ?>)</h5>
                    <span class="text-muted small">Students this parent can view, track, and generate QR pickups for</span>
                </div>
                <button type="button" class="btn btn-outline-green btn-sm" data-bs-toggle="modal" data-bs-target="#linkChildModal">
                    <i class="fa-solid fa-link me-1"></i> Link Child
                </button>
            </div>

            <?php if (!empty($parent['children'])): ?>
                <div class="d-flex flex-column gap-3">
                    <?php foreach ($parent['children'] as $child): ?>
                        <div class="p-3 bg-light rounded-3 border d-flex flex-wrap align-items-center justify-content-between gap-3">
                            <div class="d-flex align-items-center gap-3">
                                <?php if (!empty($child['photo'])): ?>
                                    <img src="<?= View::asset(ltrim($child['photo'], 'public/assets/')) ?>" alt="Avatar" class="rounded-circle border" style="width:48px; height:48px; object-fit:cover;">
                                <?php else: ?>
                                    <div class="rounded-circle d-flex align-items-center justify-content-center text-white fw-bold" style="width:48px; height:48px; background:var(--eis-primary);">
                                        <?= strtoupper(substr($child['first_name'], 0, 1) . substr($child['last_name'], 0, 1)) ?>
                                    </div>
                                <?php endif; ?>

                                <div>
                                    <h6 class="fw-bold mb-0">
                                        <a href="<?= View::url("/admin/students/view/{$child['id']}") ?>" class="text-dark text-decoration-none">
                                            <?= View::e($child['first_name'] . ' ' . $child['last_name']) ?>
                                        </a>
                                    </h6>
                                    <span class="small text-muted font-monospace me-2"><?= View::e($child['student_id']) ?></span>
                                    <span class="badge-brand" style="font-size:0.75rem;"><?= View::e($child['class_name']) ?> &bull; <?= View::e($child['class_nickname']) ?></span>
                                </div>
                            </div>

                            <div class="d-flex align-items-center gap-2">
                                <?php if ($child['is_primary']): ?>
                                    <span class="badge bg-success">Primary</span>
                                <?php endif; ?>
                                <?php if ($child['can_pickup']): ?>
                                    <span class="badge-brand" style="font-size:0.75rem;"><i class="fa-solid fa-qrcode me-1"></i> Pickup</span>
                                <?php endif; ?>

                                <form action="<?= View::url('/admin/parents/unlink') ?>" method="POST" class="d-inline" data-confirm="Unlink this child from parent?">
                                    <?= View::csrfField() ?>
                                    <input type="hidden" name="parent_id" value="<?= $parent['id'] ?>">
                                    <input type="hidden" name="student_id" value="<?= $child['id'] ?>">
                                    <button type="submit" class="btn btn-sm btn-outline-danger ms-2" title="Unlink Child">
                                        <i class="fa-solid fa-unlink"></i>
                                    </button>
                                </form>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <div class="empty-state p-4 border-0 text-center">
                    <div class="empty-state-icon">
                        <i class="fa-solid fa-child"></i>
                    </div>
                    <h5 class="empty-state-title">No Children Linked Yet</h5>
                    <p class="empty-state-text">Link this parent to an enrolled student so they can access grades, attendance, and pickup QR passes on the parent portal.</p>
                    <button type="button" class="btn btn-primary-green btn-sm" data-bs-toggle="modal" data-bs-target="#linkChildModal">
                        <i class="fa-solid fa-link me-1"></i> Link Enrolled Child
                    </button>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- Col 2: Profile Details -->
    <div class="col-lg-5">
        <div class="card-modern p-4 mb-4">
            <h5 class="fw-bold mb-3 border-bottom pb-2">Parent Details</h5>
            <div class="d-flex flex-column gap-2 small">
                <div>
                    <span class="text-muted d-block">Occupation</span>
                    <span class="fw-semibold text-dark"><?= View::e($parent['occupation'] ?? 'Not specified') ?></span>
                </div>
                <div>
                    <span class="text-muted d-block">Workplace</span>
                    <span class="fw-semibold text-dark"><?= View::e($parent['workplace'] ?? 'Not specified') ?></span>
                </div>
                <div>
                    <span class="text-muted d-block">Alternative Phone</span>
                    <span class="fw-semibold text-dark"><?= View::e($parent['alt_phone'] ?? 'None') ?></span>
                </div>
                <div>
                    <span class="text-muted d-block">Residential Address</span>
                    <span class="fw-semibold text-dark"><?= nl2br(View::e($parent['address'] ?? 'Not specified')) ?></span>
                </div>
                <div>
                    <span class="text-muted d-block">Account Registered On</span>
                    <span class="fw-semibold text-dark"><?= date('F j, Y', strtotime($parent['registered_at'])) ?></span>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal: Link Child -->
<div class="modal fade" id="linkChildModal" tabindex="-1" aria-labelledby="linkChildModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content border-0 shadow">
            <form action="<?= View::url('/admin/parents/link') ?>" method="POST">
                <?= View::csrfField() ?>
                <input type="hidden" name="parent_id" value="<?= $parent['id'] ?>">

                <div class="modal-header border-bottom">
                    <h5 class="modal-title fw-bold" id="linkChildModalLabel">Link Child to Parent</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="form-label" for="link_child_student_id">Select Enrolled Student <span class="text-danger">*</span></label>
                        <select class="form-select" id="link_child_student_id" name="student_id" required>
                            <option value="" selected disabled>Choose a student...</option>
                            <?php foreach ($allStudents as $st): ?>
                                <option value="<?= $st['id'] ?>">
                                    <?= View::e($st['student_id']) ?> &bull; <?= View::e($st['first_name'] . ' ' . $st['last_name']) ?> (<?= View::e($st['class_name']) ?> - <?= View::e($st['class_nickname']) ?>)
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label" for="link_child_rel">Relationship Label</label>
                        <select class="form-select" id="link_child_rel" name="relationship_label" required>
                            <option value="Mother" selected>Mother</option>
                            <option value="Father">Father</option>
                            <option value="Legal Guardian">Legal Guardian</option>
                            <option value="Aunt">Aunt</option>
                            <option value="Uncle">Uncle</option>
                            <option value="Grandparent">Grandparent</option>
                        </select>
                    </div>

                    <div class="form-check mb-2">
                        <input class="form-check-input" type="checkbox" id="lc_is_primary" name="is_primary" value="1" checked>
                        <label class="form-check-label small" for="lc_is_primary">Primary Contact for Reports &amp; Inquiries</label>
                    </div>

                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" id="lc_can_pickup" name="can_pickup" value="1" checked>
                        <label class="form-check-label small" for="lc_can_pickup">Authorized to Pick Up &amp; Generate QR Pass</label>
                    </div>
                </div>
                <div class="modal-footer border-top">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary-green">Link Student</button>
                </div>
            </form>
        </div>
    </div>
</div>
