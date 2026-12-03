<?php
use App\Helpers\View;
?>
<div class="row align-items-center mb-4">
    <div class="col-md-7">
        <h2 class="h4 fw-bold mb-1" style="color: var(--eis-primary);">
            <i class="fa-solid fa-user-shield me-2"></i>Authorised Pickup Guardians
        </h2>
        <p class="text-muted small mb-0">
            Student: <strong><?= View::e($activeChild['first_name'] . ' ' . $activeChild['last_name']) ?></strong> &bull; 
            Class: <strong><?= View::e($activeChild['class_name']) ?> (<?= View::e($activeChild['class_nickname'] ?: 'Class') ?>)</strong>
        </p>
    </div>
    <div class="col-md-5 text-md-end mt-3 mt-md-0 d-flex gap-2 justify-content-md-end">
        <button type="button" class="btn btn-primary-eis" data-bs-toggle="modal" data-bs-target="#addPersonModal">
            <i class="fa-solid fa-user-plus me-1"></i> Register New Guardian
        </button>
        <a href="<?= View::url('/parent/pickup?child_id=' . $activeChild['id']) ?>" class="btn btn-light border">
            <i class="fa-solid fa-arrow-left me-1"></i> Pickup Passes
        </a>
    </div>
</div>

<!-- Explanatory Safety Card -->
<div class="card border-0 shadow-sm rounded-4 bg-white p-4 mb-4" style="border-left: 4px solid var(--eis-primary) !important;">
    <div class="d-flex align-items-center gap-3">
        <div style="width: 44px; height: 44px; border-radius: 12px; background: var(--eis-primary-subtle); color: var(--eis-primary); display: flex; align-items: center; justify-content: center; font-size: 1.25rem;">
            <i class="fa-solid fa-shield-halved"></i>
        </div>
        <div>
            <h6 class="fw-bold mb-1" style="color: var(--eis-primary);">Elmwood Child Safety &amp; Protection Protocol</h6>
            <p class="text-muted small mb-0">
                Only parents and registered authorised individuals listed below are permitted to pick up students from the campus gate. 
                Our security officers compare the national identification and photo presented against these records prior to releasing any child.
            </p>
        </div>
    </div>
</div>

<!-- Guardians Cards Grid -->
<div class="row g-3">
    <?php if (empty($authorisedPersons)): ?>
        <div class="col-12">
            <div class="card border-0 shadow-sm rounded-4 p-5 text-center bg-white">
                <i class="fa-solid fa-user-lock fa-3x text-muted mb-3"></i>
                <h5 class="fw-bold text-dark mb-1">No Guardians Registered Yet</h5>
                <p class="text-muted small mb-3">Register family members, trusted drivers, or caretakers who have your permission to pick up <?= View::e($activeChild['first_name']) ?>.</p>
                <div>
                    <button type="button" class="btn btn-primary-eis px-4" data-bs-toggle="modal" data-bs-target="#addPersonModal">
                        <i class="fa-solid fa-user-plus me-1"></i> Add Authorised Guardian Now
                    </button>
                </div>
            </div>
        </div>
    <?php else: ?>
        <?php foreach ($authorisedPersons as $p): ?>
            <div class="col-md-6 col-lg-4">
                <div class="card border-0 shadow-sm rounded-4 h-100 bg-white p-4 position-relative overflow-hidden">
                    <div class="d-flex align-items-start gap-3">
                        <?php if (!empty($p['photo'])): ?>
                            <img src="<?= View::asset($p['photo']) ?>" alt="Photo" class="rounded-3 object-fit-cover shadow-sm border" style="width: 70px; height: 70px;">
                        <?php else: ?>
                            <div class="rounded-3 bg-light border d-flex align-items-center justify-content-center text-muted fw-bold" style="width: 70px; height: 70px; font-size: 1.6rem;">
                                <?= strtoupper(substr($p['full_name'], 0, 1)) ?>
                            </div>
                        <?php endif; ?>

                        <div class="flex-grow-1 overflow-hidden">
                            <h6 class="fw-bold mb-1 text-dark text-truncate"><?= View::e($p['full_name']) ?></h6>
                            <span class="badge bg-light text-dark border me-1"><?= View::e($p['relationship']) ?></span>
                            <?php if ($p['is_active']): ?>
                                <span class="badge bg-success-subtle text-success border border-success-subtle">Active</span>
                            <?php else: ?>
                                <span class="badge bg-secondary-subtle text-secondary">Suspended</span>
                            <?php endif; ?>

                            <div class="text-muted small mt-2">
                                <div><i class="fa-solid fa-phone me-1 text-muted"></i> <?= View::e($p['phone_number']) ?></div>
                                <?php if (!empty($p['id_number'])): ?>
                                    <div><i class="fa-solid fa-id-card me-1 text-muted"></i> <?= View::e($p['id_type']) ?>: <?= View::e($p['id_number']) ?></div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>

                    <hr class="my-3 text-muted opacity-25">

                    <div class="d-flex justify-content-between align-items-center">
                        <a href="<?= View::url('/parent/pickup/persons/toggle/' . $p['id']) ?>" class="btn btn-sm <?= $p['is_active'] ? 'btn-outline-warning' : 'btn-outline-success' ?>" onclick="return confirm('Change status for this guardian?');">
                            <i class="fa-solid <?= $p['is_active'] ? 'fa-pause' : 'fa-play' ?> me-1"></i>
                            <?= $p['is_active'] ? 'Deactivate' : 'Activate' ?>
                        </a>
                        <a href="<?= View::url('/parent/pickup/persons/delete/' . $p['id']) ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Remove this authorised guardian?');">
                            <i class="fa-solid fa-trash-can me-1"></i> Remove
                        </a>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
</div>

<!-- Modal: Add Guardian -->
<div class="modal fade" id="addPersonModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4">
            <div class="modal-header border-0 pb-0">
                <h5 class="modal-title fw-bold" style="color: var(--eis-primary);">
                    <i class="fa-solid fa-user-plus me-2"></i>Register Authorised Guardian
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="<?= View::url('/parent/pickup/persons/store') ?>" method="POST" enctype="multipart/form-data">
                <?= View::csrfField() ?>
                <div class="modal-body">
                    <p class="text-muted small mb-3">
                        Authorising pickup for: <strong><?= View::e($activeChild['first_name'] . ' ' . $activeChild['last_name']) ?></strong>
                    </p>

                    <div class="mb-3">
                        <label class="form-label fw-semibold small">Full Legal Name <span class="text-danger">*</span></label>
                        <input type="text" name="full_name" class="form-control" placeholder="e.g. Mary Davis, James Mukasa" required>
                    </div>

                    <div class="row g-2 mb-3">
                        <div class="col-6">
                            <label class="form-label fw-semibold small">Relationship <span class="text-danger">*</span></label>
                            <select name="relationship" class="form-select" required>
                                <option value="Mother">Mother</option>
                                <option value="Father">Father</option>
                                <option value="Grandparent">Grandparent</option>
                                <option value="Uncle">Uncle</option>
                                <option value="Aunt">Aunt</option>
                                <option value="Sibling (Adult)">Sibling (Adult)</option>
                                <option value="Authorised Driver">Authorised Driver</option>
                                <option value="Nanny / Caretaker">Nanny / Caretaker</option>
                                <option value="Other Guardian">Other Guardian</option>
                            </select>
                        </div>
                        <div class="col-6">
                            <label class="form-label fw-semibold small">Phone Number <span class="text-danger">*</span></label>
                            <input type="tel" name="phone_number" class="form-control" placeholder="+256 700 123 456" required>
                        </div>
                    </div>

                    <div class="row g-2 mb-3">
                        <div class="col-6">
                            <label class="form-label fw-semibold small">Identification Type</label>
                            <select name="id_type" class="form-select">
                                <option value="National ID">National ID (NIN)</option>
                                <option value="Passport">Passport</option>
                                <option value="Driving License">Driving License</option>
                                <option value="Other">Other Government ID</option>
                            </select>
                        </div>
                        <div class="col-6">
                            <label class="form-label fw-semibold small">ID / Document Number</label>
                            <input type="text" name="id_number" class="form-control" placeholder="e.g. CM1234567890">
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold small">Guardian Photo (Optional but recommended)</label>
                        <input type="file" name="photo" class="form-control" accept="image/*">
                        <div class="form-text small">Upload clear headshot for gate visual comparison.</div>
                    </div>
                </div>
                <div class="modal-footer border-0 pt-0">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary-eis px-4">
                        <i class="fa-solid fa-save me-1"></i> Register Guardian
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
