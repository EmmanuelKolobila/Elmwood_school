<?php
use App\Helpers\View;
use App\Helpers\QRCodeHelper;
?>
<div class="row align-items-center mb-4">
    <div class="col-md-7">
        <h2 class="h4 fw-bold mb-1" style="color: var(--eis-primary);">
            <i class="fa-solid fa-qrcode me-2"></i>Student Pickup &amp; Gate Passes
        </h2>
        <p class="text-muted small mb-0">
            Active Child: <strong><?= View::e($activeChild['first_name'] . ' ' . $activeChild['last_name']) ?></strong> &bull; 
            Class: <strong><?= View::e($activeChild['class_name']) ?> (<?= View::e($activeChild['class_nickname'] ?: 'Class') ?>)</strong> &bull; 
            ID: <span class="badge bg-light text-dark border"><?= View::e($activeChild['student_id']) ?></span>
        </p>
    </div>
    <div class="col-md-5 text-md-end mt-3 mt-md-0 d-flex gap-2 justify-content-md-end">
        <a href="<?= View::url('/parent/pickup/persons?child_id=' . $activeChild['id']) ?>" class="btn btn-outline-secondary">
            <i class="fa-solid fa-user-shield me-1"></i> Authorised Guardians
        </a>
        <a href="<?= View::url('/parent/dashboard?child_id=' . $activeChild['id']) ?>" class="btn btn-light border">
            <i class="fa-solid fa-arrow-left me-1"></i> Dashboard
        </a>
    </div>
</div>

<!-- 1. Today's Pickup Status Banner -->
<?php if (!empty($activeRequest)): ?>
    <?php 
        $isCompleted = ($activeRequest['status'] === 'Student Handover Completed');
        $isCancelled = ($activeRequest['status'] === 'Pickup Cancelled');
        $isParentSelf = empty($activeRequest['pickup_person_id']);
        $passCode = $activeRequest['pickup_password'] ?: ($activeRequest['original_token_hint'] ?? '------');
        $reqIndexId = (int)$activeRequest['id'];
    ?>
    <!-- Collapsed Dismissed Summary Bar (Shown when parent closes the pass) -->
    <div id="pickupDismissedBarIndex-<?= $reqIndexId ?>" class="alert alert-success border-0 rounded-4 d-flex flex-column flex-sm-row align-items-start align-items-sm-center justify-content-between gap-2 p-3 mb-4 d-none shadow-sm">
        <div class="d-flex align-items-center gap-2 gap-md-3">
            <div class="rounded-circle bg-success text-white p-2 d-flex align-items-center justify-content-center flex-shrink-0" style="width: 38px; height: 38px;">
                <i class="fa-solid fa-circle-check fs-6"></i>
            </div>
            <div>
                <div class="d-flex align-items-center gap-2 flex-wrap">
                    <span class="badge bg-success text-white" style="font-size: 0.7rem;">
                        <?= $isCompleted ? "TODAY'S PICKUP COMPLETED" : ($isParentSelf ? "PARENT SELF-PICKUP" : "AUTHORIZED COLLECTOR PASS") ?>
                    </span>
                    <span class="text-muted small" style="font-size: 0.75rem;">
                        <i class="fa-regular fa-clock me-1"></i><?= View::formatTime($isCompleted ? ($activeRequest['handover_at'] ?? $activeRequest['updated_at']) : ($activeRequest['requested_at'] ?? $activeRequest['created_at'])) ?>
                    </span>
                </div>
                <h6 class="fw-bold mb-0 text-dark small fs-6-md mt-1">
                    <?= View::e($activeChild['first_name']) ?> &bull; <?= $isCompleted ? ('Handed over to ' . View::e($isParentSelf ? 'Parent' : $activeRequest['person_name'])) : ($isParentSelf ? 'Parent Self-Pickup Confirmed' : 'Collector: ' . View::e($activeRequest['person_name'])) ?>
                </h6>
                <small class="text-muted d-block" style="font-size: 0.72rem;">Gate handover verified and permanently archived.</small>
            </div>
        </div>
        <div class="d-flex align-items-center gap-2 align-self-stretch align-self-sm-center">
            <button type="button" class="btn btn-sm btn-outline-success fw-bold px-3 py-1 flex-grow-1 flex-sm-grow-0" onclick="restorePickupIndex(<?= $reqIndexId ?>)">
                <i class="fa-solid fa-eye me-1"></i> View Pass Details
            </button>
        </div>
    </div>

    <div id="pickupPassCardIndex-<?= $reqIndexId ?>" class="card border-0 shadow-sm rounded-4 mb-4 overflow-hidden" style="border: 2px solid <?= $isCompleted ? '#10b981' : ($isParentSelf ? 'var(--eis-primary)' : '#f59e0b') ?> !important;">
        <div class="p-3 px-4 text-white d-flex justify-content-between align-items-center" style="background: <?= $isCompleted ? '#10b981' : ($isParentSelf ? 'var(--eis-primary)' : '#f59e0b') ?>;">
            <div class="d-flex align-items-center gap-2">
                <i class="fa-solid <?= $isCompleted ? 'fa-circle-check' : ($isParentSelf ? 'fa-user-check' : 'fa-id-badge') ?> fs-5"></i>
                <span class="fw-bold text-uppercase" style="letter-spacing: 0.05em; font-size: 0.88rem;">
                    <?= $isCompleted ? "Today's Pickup Completed" : ($isParentSelf ? "Parent Self-Pickup Confirmed" : "Authorized Collector Pass Active") ?>
                </span>
            </div>
            <div class="d-flex align-items-center gap-2">
                <span class="badge bg-white text-dark fw-bold"><?= View::e($activeRequest['request_code']) ?></span>
                <button type="button" class="btn btn-sm btn-white bg-white text-secondary py-1 px-2 rounded-pill fw-bold border shadow-sm" onclick="dismissPickupIndex(<?= $reqIndexId ?>)" title="Close and minimize this pass" style="font-size: 0.75rem;">
                    <i class="fa-solid fa-xmark text-danger me-1"></i> Close
                </button>
            </div>
        </div>
        <div class="card-body p-4 bg-white">
            <div class="row align-items-center g-3">
                <div class="col-md-7">
                    <div class="d-flex align-items-center gap-3 mb-3">
                        <div style="width: 54px; height: 54px; border-radius: 14px; background: <?= $isParentSelf ? 'var(--eis-primary-subtle)' : '#fffdf5' ?>; color: <?= $isParentSelf ? 'var(--eis-primary)' : '#f59e0b' ?>; display: flex; align-items: center; justify-content: center; font-size: 1.5rem; border: 1px solid <?= $isParentSelf ? 'var(--eis-primary)' : '#f59e0b' ?>;">
                            <i class="fa-solid <?= $isParentSelf ? 'fa-car-side' : 'fa-user-check' ?>"></i>
                        </div>
                        <div>
                            <small class="text-muted text-uppercase d-block fw-semibold" style="font-size: 0.72rem;">
                                <?= $isParentSelf ? 'PICKUP CONFIRMATION' : 'PICKUP GUARDIAN' ?>
                            </small>
                            <h5 class="fw-bold mb-0 text-dark">
                                <?= $isParentSelf ? ('You (Parent - ' . View::e($user['first_name'] . ' ' . $user['last_name']) . ')') : View::e($activeRequest['person_name']) ?>
                            </h5>
                            <span class="text-muted small">
                                Relationship: <strong><?= View::e($activeRequest['person_relation'] ?: 'Parent') ?></strong>
                                <?php if (!empty($activeRequest['person_phone'])): ?>
                                    &bull; <?= View::e($activeRequest['person_phone']) ?>
                                <?php endif; ?>
                            </span>
                        </div>
                    </div>

                    <div class="d-flex flex-wrap gap-2 align-items-center mb-2">
                        <span class="badge p-2 px-3 rounded-pill <?= $isCompleted ? 'bg-success' : 'bg-primary' ?>" style="font-size: 0.82rem;">
                            <i class="fa-solid fa-circle-dot me-1"></i> Status: <?= View::e($activeRequest['status']) ?>
                        </span>
                        <span class="badge bg-light text-dark border p-2 px-3 rounded-pill" style="font-size: 0.82rem;">
                            <i class="fa-regular fa-clock me-1 text-muted"></i> Confirmed: <?= View::formatTime($activeRequest['requested_at'] ?? $activeRequest['created_at']) ?>
                        </span>
                    </div>

                    <?php if ($isParentSelf && !$isCompleted): ?>
                        <div class="alert alert-success border-0 py-2 px-3 small mb-0 rounded-3">
                            <i class="fa-solid fa-bell text-success me-1"></i> 
                            <strong>Admin &amp; Teachers Notified:</strong> <?= View::e($activeChild['first_name']) ?> will be packed and escorted to the dismissal area. No QR code needed.
                        </div>
                    <?php elseif (!$isParentSelf && !$isCompleted): ?>
                        <!-- Passcode Box -->
                        <div class="p-2 px-3 rounded-3 border bg-light small mb-0">
                            <div class="d-flex align-items-center justify-content-between flex-wrap gap-2">
                                <div>
                                    <small class="text-muted fw-bold text-uppercase d-block" style="font-size: 0.68rem;">
                                        <i class="fa-solid fa-key text-warning me-1"></i> VERIFICATION PASSWORD FOR COLLECTOR
                                    </small>
                                    <span class="fs-4 fw-bold font-monospace text-dark"><?= View::e($passCode) ?></span>
                                </div>
                                <button type="button" class="btn btn-sm btn-outline-secondary" onclick="navigator.clipboard.writeText('<?= View::e($passCode) ?>'); alert('Password copied: <?= View::e($passCode) ?>');">
                                    <i class="fa-solid fa-copy me-1"></i> Copy
                                </button>
                            </div>
                            <small class="text-muted d-block mt-1">Give this password &amp; QR code to <?= View::e($activeRequest['person_name']) ?>.</small>
                        </div>
                    <?php endif; ?>

                    <?php if (!empty($activeRequest['notes'])): ?>
                        <div class="text-muted small mt-2">
                            <i class="fa-solid fa-clipboard-list me-1 text-muted"></i> <em>Note: <?= View::e($activeRequest['notes']) ?></em>
                        </div>
                    <?php endif; ?>
                </div>

                <div class="col-md-5 text-md-end">
                    <?php if (!$isCompleted && !$isCancelled): ?>
                        <div class="d-flex flex-column gap-2 align-items-md-end">
                            <?php if ($isParentSelf): ?>
                                <?php if ($activeRequest['status'] !== 'Parent on Campus'): ?>
                                    <form action="<?= View::url('/parent/pickup/parent-arrived') ?>" method="POST" class="w-100 w-md-auto">
                                        <?= View::csrfField() ?>
                                        <input type="hidden" name="child_id" value="<?= $activeChild['id'] ?>">
                                        <button type="submit" class="btn btn-warning btn-lg px-4 shadow-sm fw-bold w-100">
                                            <i class="fa-solid fa-door-open me-2"></i> I Have Arrived at Gate
                                        </button>
                                    </form>
                                <?php else: ?>
                                    <div class="badge bg-warning text-dark py-2 px-3 fs-6 w-100 w-md-auto">
                                        <i class="fa-solid fa-circle-check me-1"></i> At Campus Gate &bull; Security Notified
                                    </div>
                                <?php endif; ?>
                            <?php else: ?>
                                <a href="<?= View::url('/parent/pickup/pass/' . $activeRequest['id']) ?>" class="btn btn-primary-eis btn-lg px-4 shadow-sm w-100 w-md-auto">
                                    <i class="fa-solid fa-qrcode me-2"></i> View QR Pass &amp; Password
                                </a>
                                <?php 
                                    $shareText = rawurlencode("Elmwood International School - Pickup Pass for {$activeChild['first_name']} {$activeChild['last_name']} ({$activeChild['class_name']})\nCollector: {$activeRequest['person_name']}\nDate: " . date('d M Y') . "\nVerification Password: {$passCode}\nPlease present the QR code or quote the Verification Password at the security gate.");
                                ?>
                                <a href="https://api.whatsapp.com/send?text=<?= $shareText ?>" target="_blank" class="btn btn-sm btn-success w-100 w-md-auto">
                                    <i class="fa-brands fa-whatsapp me-1"></i> Share via WhatsApp
                                </a>
                            <?php endif; ?>
                            <a href="<?= View::url('/parent/pickup/cancel/' . $activeRequest['id']) ?>" class="btn btn-sm btn-link text-danger text-decoration-none" onclick="return confirm('Cancel this pickup?');">
                                <i class="fa-solid fa-ban me-1"></i> Cancel Pickup
                            </a>
                        </div>
                    <?php else: ?>
                        <div class="alert alert-success border-0 mb-0 py-2 px-3 text-center text-md-end shadow-sm bg-white bg-opacity-75">
                            <div class="d-flex flex-column align-items-center align-items-md-end gap-1">
                                <span class="small fw-semibold text-success-emphasis">
                                    <i class="fa-solid fa-circle-check text-success me-1"></i> Handover verified and completed at gate.
                                </span>
                                <button type="button" class="btn btn-sm btn-success px-3 py-1 fw-bold shadow-sm mt-1" onclick="dismissPickupIndex(<?= $reqIndexId ?>)">
                                    <i class="fa-solid fa-check me-1"></i> Done &bull; Close Pass
                                </button>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
<?php else: ?>
    <!-- No pass created yet for today: Two Distinct Choices -->
    <div class="row g-3 mb-4">
        <!-- Choice 1: Parent Self-Pickup (1 click button) -->
        <div class="col-md-6">
            <div class="card border-0 shadow-sm rounded-4 h-100 p-4 bg-white" style="border-left: 5px solid #10b981 !important;">
                <div class="d-flex align-items-center gap-3 mb-3">
                    <div class="rounded-circle p-3 text-white flex-shrink-0" style="background: #10b981; width: 48px; height: 48px; display: flex; align-items: center; justify-content: center;">
                        <i class="fa-solid fa-car-side fa-lg"></i>
                    </div>
                    <div>
                        <span class="badge bg-success-subtle text-success border border-success-subtle" style="font-size: 0.7rem;">RECOMMENDED</span>
                        <h5 class="fw-bold mb-0 text-dark">I Am Coming to Pick Up</h5>
                        <small class="text-muted">Parent Self-Pickup</small>
                    </div>
                </div>
                <p class="text-muted small mb-3">
                    Coming to collect <?= View::e($activeChild['first_name']) ?> yourself? Click below to confirm. <strong>School administration and classroom teachers are notified immediately</strong> so your child is packed and ready.
                </p>
                <form action="<?= View::url('/parent/pickup/confirm-coming') ?>" method="POST">
                    <?= View::csrfField() ?>
                    <input type="hidden" name="child_id" value="<?= $activeChild['id'] ?>">
                    <button type="submit" class="btn btn-success fw-bold shadow-sm w-100 py-2">
                        <i class="fa-solid fa-car me-2"></i> CONFIRM I AM COMING FOR <?= strtoupper(View::e($activeChild['first_name'])) ?>
                    </button>
                </form>
            </div>
        </div>

        <!-- Choice 2: Authorize Someone Else (Generate QR & Password) -->
        <div class="col-md-6">
            <div class="card border-0 shadow-sm rounded-4 h-100 p-4 bg-white" style="border-left: 5px solid #2563eb !important;">
                <div class="d-flex align-items-center gap-3 mb-3">
                    <div class="rounded-circle p-3 text-white flex-shrink-0" style="background: #2563eb; width: 48px; height: 48px; display: flex; align-items: center; justify-content: center;">
                        <i class="fa-solid fa-qrcode fa-lg"></i>
                    </div>
                    <div>
                        <span class="badge bg-light text-muted border" style="font-size: 0.7rem;">DELEGATE / THIRD PARTY</span>
                        <h5 class="fw-bold mb-0 text-dark">Sending Someone Else?</h5>
                        <small class="text-muted">Generate QR &amp; Password</small>
                    </div>
                </div>
                <p class="text-muted small mb-3">
                    Authorizing a family member, driver, or trusted guardian? <strong>Generate a secure QR code and verification password</strong> to give to them for verification at the gate.
                </p>
                <button type="button" class="btn btn-outline-primary fw-bold w-100 py-2" data-bs-toggle="modal" data-bs-target="#generatePassModal">
                    <i class="fa-solid fa-key me-2"></i> GENERATE QR CODE &amp; PASSWORD
                </button>
            </div>
        </div>
    </div>
<?php endif; ?>

<!-- 2. Registered Authorised Guardians Section -->
<div class="card border-0 shadow-sm rounded-4 bg-white mb-4">
    <div class="card-header bg-white border-0 py-3 px-4 d-flex justify-content-between align-items-center">
        <div>
            <h5 class="fw-bold mb-0" style="color: var(--eis-primary);">
                <i class="fa-solid fa-users-gear me-2"></i>Authorised Pickup Guardians
            </h5>
            <small class="text-muted">Individuals pre-authorized to pick up <?= View::e($activeChild['first_name']) ?> from school</small>
        </div>
        <a href="<?= View::url('/parent/pickup/persons?child_id=' . $activeChild['id']) ?>" class="btn btn-sm btn-outline-secondary">
            <i class="fa-solid fa-user-plus me-1"></i> Add / Edit Guardians
        </a>
    </div>
    <div class="card-body p-4 pt-1">
        <?php if (empty($authorisedPersons)): ?>
            <div class="text-center py-4 text-muted">
                <i class="fa-solid fa-user-shield fa-2x mb-2 text-muted"></i>
                <p class="mb-2">No additional pickup guardians registered yet.</p>
                <a href="<?= View::url('/parent/pickup/persons?child_id=' . $activeChild['id']) ?>" class="btn btn-sm btn-primary-eis">
                    <i class="fa-solid fa-plus me-1"></i> Register Guardian (e.g. Spouse, Driver, Relative)
                </a>
            </div>
        <?php else: ?>
            <div class="row g-3">
                <?php foreach ($authorisedPersons as $ap): ?>
                    <div class="col-md-6 col-lg-4">
                        <div class="card border rounded-3 p-3 h-100 <?= $ap['is_active'] ? 'bg-white' : 'bg-light opacity-75' ?>">
                            <div class="d-flex align-items-center gap-3">
                                <?php if (!empty($ap['photo'])): ?>
                                    <img src="<?= View::asset($ap['photo']) ?>" alt="Photo" class="rounded-circle object-fit-cover shadow-sm" style="width: 48px; height: 48px;">
                                <?php else: ?>
                                    <div class="rounded-circle bg-light border d-flex align-items-center justify-content-center text-muted fw-bold" style="width: 48px; height: 48px; font-size: 1.1rem;">
                                        <?= strtoupper(substr($ap['full_name'], 0, 1)) ?>
                                    </div>
                                <?php endif; ?>
                                <div class="overflow-hidden">
                                    <h6 class="fw-bold mb-0 text-truncate text-dark"><?= View::e($ap['full_name']) ?></h6>
                                    <span class="badge bg-light text-dark border me-1" style="font-size: 0.72rem;"><?= View::e($ap['relationship']) ?></span>
                                    <?php if ($ap['is_active']): ?>
                                        <span class="badge bg-success-subtle text-success border border-success-subtle" style="font-size: 0.68rem;">Authorised</span>
                                    <?php else: ?>
                                        <span class="badge bg-secondary-subtle text-secondary" style="font-size: 0.68rem;">Inactive</span>
                                    <?php endif; ?>
                                    <div class="text-muted small mt-1 text-truncate">
                                        <i class="fa-solid fa-phone me-1"></i> <?= View::e($ap['phone_number']) ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</div>

<!-- 3. Recent Pickup History -->
<div class="card border-0 shadow-sm rounded-4 bg-white overflow-hidden mb-4">
    <div class="card-header bg-white border-0 py-3 px-4">
        <h5 class="fw-bold mb-0" style="color: var(--eis-primary);">
            <i class="fa-solid fa-history me-2"></i>Pickup Verification History
        </h5>
        <small class="text-muted">Security checkout records for <?= View::e($activeChild['first_name']) ?></small>
    </div>
    <div class="card-body p-0">
        <?php if (empty($history)): ?>
            <div class="text-center py-4 text-muted">
                <i class="fa-solid fa-clipboard-check fa-2x mb-2 text-muted"></i>
                <p class="mb-0">No past pickup records found for this student.</p>
            </div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0" style="font-size: 0.9rem;">
                    <thead class="table-light" style="font-size: 0.78rem; text-transform: uppercase;">
                        <tr>
                            <th class="ps-4">Date</th>
                            <th>Pass Code</th>
                            <th>Picked Up By</th>
                            <th>Status</th>
                            <th>Handover Officer</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($history as $h): ?>
                            <tr>
                                <td class="ps-4 fw-semibold text-dark">
                                    <?= date('d M Y', strtotime($h['pickup_date'])) ?>
                                </td>
                                <td><span class="badge bg-light text-dark border"><?= View::e($h['request_code']) ?></span></td>
                                <td>
                                    <span class="fw-semibold text-dark"><?= View::e($h['person_name'] ?: 'Parent') ?></span>
                                    <small class="text-muted d-block"><?= View::e($h['person_relation'] ?: 'Parent') ?></small>
                                </td>
                                <td>
                                    <?php if ($h['status'] === 'Student Handover Completed'): ?>
                                        <span class="badge bg-success-subtle text-success border border-success-subtle">
                                            <i class="fa-solid fa-check me-1"></i> Handover Completed
                                        </span>
                                    <?php elseif ($h['status'] === 'Pickup Cancelled'): ?>
                                        <span class="badge bg-secondary-subtle text-muted">Cancelled</span>
                                    <?php else: ?>
                                        <span class="badge bg-warning-subtle text-warning-emphasis"><?= View::e($h['status']) ?></span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php if (!empty($h['staff_first_name'])): ?>
                                        <span class="small text-dark"><i class="fa-solid fa-user-shield me-1 text-muted"></i> <?= View::e($h['staff_first_name'] . ' ' . $h['staff_last_name']) ?></span>
                                    <?php else: ?>
                                        <span class="text-muted small">&mdash;</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</div>

<!-- Modal: Generate Pickup Pass for Someone Else -->
<?php 
    $indexSuggestedPass = sprintf('%06d', random_int(100000, 999999));
?>
<div class="modal fade" id="generatePassModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4">
            <div class="modal-header border-0 pb-0">
                <h5 class="modal-title fw-bold" style="color: var(--eis-primary);">
                    <i class="fa-solid fa-qrcode me-2"></i>Authorize Someone Else to Pick Up
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="<?= View::url('/parent/pickup/delegate') ?>" method="POST">
                <?= View::csrfField() ?>
                <input type="hidden" name="child_id" value="<?= $activeChild['id'] ?>">
                <div class="modal-body">
                    <p class="text-muted small mb-3">
                        Authorizing collector for: <strong><?= View::e($activeChild['first_name'] . ' ' . $activeChild['last_name']) ?></strong> (<?= View::e($activeChild['class_nickname'] ?: $activeChild['class_name']) ?>)
                    </p>

                    <div class="mb-3">
                        <label class="form-label fw-semibold small">Who is coming to pick up the child? <span class="text-danger">*</span></label>
                        <select name="pickup_person_id" id="indexPersonSelect" class="form-select" onchange="toggleIndexNewPerson(this.value)">
                            <?php if (!empty($authorisedPersons)): ?>
                                <optgroup label="Registered Authorised Guardians">
                                    <?php foreach ($authorisedPersons as $p): ?>
                                        <?php if ($p['is_active']): ?>
                                            <option value="<?= $p['id'] ?>">
                                                <?= View::e($p['full_name']) ?> (<?= View::e($p['relationship']) ?> &bull; <?= View::e($p['phone_number']) ?>)
                                            </option>
                                        <?php endif; ?>
                                    <?php endforeach; ?>
                                </optgroup>
                            <?php endif; ?>
                            <option value="new" <?= empty($authorisedPersons) ? 'selected' : '' ?>>+ Add New Person for this Pickup...</option>
                        </select>
                    </div>

                    <!-- New person fields -->
                    <div id="indexNewPersonFields" class="<?= !empty($authorisedPersons) ? 'd-none' : '' ?> p-3 rounded-3 bg-light border mb-3">
                        <h6 class="fw-bold small mb-2 text-primary"><i class="fa-solid fa-user-plus me-1"></i> New Collector Details</h6>
                        <div class="row g-2">
                            <div class="col-12">
                                <label class="form-label small fw-semibold">Full Name *</label>
                                <input type="text" name="new_person_name" class="form-control form-control-sm" placeholder="e.g. John Doe">
                            </div>
                            <div class="col-6">
                                <label class="form-label small fw-semibold">Relationship *</label>
                                <input type="text" name="new_person_relation" class="form-control form-control-sm" placeholder="e.g. Uncle / Driver / Aunt">
                            </div>
                            <div class="col-6">
                                <label class="form-label small fw-semibold">Phone Number *</label>
                                <input type="text" name="new_person_phone" class="form-control form-control-sm" placeholder="e.g. +256 700 000000">
                            </div>
                        </div>
                    </div>

                    <!-- Verification Password -->
                    <div class="mb-3">
                        <label class="form-label fw-semibold small">
                            <i class="fa-solid fa-key text-warning me-1"></i> Verification Password (Given to Collector)
                        </label>
                        <div class="input-group">
                            <input type="text" name="verification_password" id="indexPassInput" class="form-control font-monospace fs-5 text-center fw-bold text-primary" value="<?= $indexSuggestedPass ?>" required maxlength="30">
                            <button type="button" class="btn btn-outline-secondary" onclick="document.getElementById('indexPassInput').value = Math.floor(100000 + Math.random() * 900000);" title="Generate new PIN">
                                <i class="fa-solid fa-arrows-rotate"></i>
                            </button>
                        </div>
                        <div class="form-text small">
                            Give this password and the generated QR code to the collector to present at the gate.
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold small">Notes for Gate Security / Class Teacher (Optional)</label>
                        <textarea name="notes" class="form-control" rows="2" placeholder="e.g. Doctor appointment, early dismissal, or special instructions..."></textarea>
                    </div>

                    <div class="p-3 rounded-3 bg-light border small text-muted">
                        <i class="fa-solid fa-shield-halved text-success me-1"></i>
                        The security officer will scan the QR code or verify the password before releasing the child.
                    </div>
                </div>
                <div class="modal-footer border-0 pt-0">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary-eis px-4">
                        <i class="fa-solid fa-key me-1"></i> Generate QR Code &amp; Password
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
<script>
    function toggleIndexNewPerson(val) {
        var el = document.getElementById('indexNewPersonFields');
        if (val === 'new') {
            el.classList.remove('d-none');
        } else {
            el.classList.add('d-none');
        }
    }

    function dismissPickupIndex(reqId) {
        var card = document.getElementById('pickupPassCardIndex-' + reqId);
        var bar  = document.getElementById('pickupDismissedBarIndex-' + reqId);
        if (card) card.classList.add('d-none');
        if (bar)  bar.classList.remove('d-none');
        try {
            localStorage.setItem('eis_dismiss_pickup_' + reqId, '1');
        } catch(e) {}
    }

    function restorePickupIndex(reqId) {
        var card = document.getElementById('pickupPassCardIndex-' + reqId);
        var bar  = document.getElementById('pickupDismissedBarIndex-' + reqId);
        if (card) card.classList.remove('d-none');
        if (bar)  bar.classList.add('d-none');
        try {
            localStorage.removeItem('eis_dismiss_pickup_' + reqId);
        } catch(e) {}
    }

    <?php if (!empty($activeRequest)): ?>
    (function() {
        var reqId = <?= (int)$activeRequest['id'] ?>;
        try {
            if (localStorage.getItem('eis_dismiss_pickup_' + reqId) === '1') {
                var card = document.getElementById('pickupPassCardIndex-' + reqId);
                var bar  = document.getElementById('pickupDismissedBarIndex-' + reqId);
                if (card) card.classList.add('d-none');
                if (bar)  bar.classList.remove('d-none');
            }
        } catch(e) {}
    })();
    <?php endif; ?>
</script>
