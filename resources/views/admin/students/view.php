<?php
use App\Helpers\View;
?>

<div class="mb-4">
    <a href="<?= View::url('/admin/students') ?>" class="text-decoration-none small text-muted">
        &larr; Back to Student Directory
    </a>
</div>

<!-- Header Identity Card -->
<div class="card-modern p-4 mb-4">
    <div class="d-flex flex-wrap align-items-center justify-content-between gap-4">
        <div class="d-flex align-items-center gap-3">
            <?php if (!empty($student['photo'])): ?>
                <img src="<?= View::asset($student['photo']) ?>" alt="<?= View::e($student['first_name']) ?>" class="rounded-3 border" style="width:84px; height:96px; object-fit:cover;" onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                <div class="rounded-3 align-items-center justify-content-center text-white fw-bold fs-2" style="display:none; width:84px; height:96px; background:var(--eis-primary);">
                    <?= strtoupper(substr($student['first_name'], 0, 1) . substr($student['last_name'], 0, 1)) ?>
                </div>
            <?php else: ?>
                <div class="rounded-3 d-flex align-items-center justify-content-center text-white fw-bold fs-2" style="width:84px; height:96px; background:var(--eis-primary);">
                    <?= strtoupper(substr($student['first_name'], 0, 1) . substr($student['last_name'], 0, 1)) ?>
                </div>
            <?php endif; ?>

            <div>
                <div class="d-flex flex-wrap align-items-center gap-2 mb-1">
                    <h3 class="fw-bold mb-0 text-dark"><?= View::e($student['first_name'] . ' ' . ($student['middle_name'] ? $student['middle_name'] . ' ' : '') . $student['last_name']) ?></h3>
                    <span class="badge bg-light text-dark border font-monospace"><?= View::e($student['student_id']) ?></span>
                    <?php
                        $badgeClass = match($student['status']) {
                            'Active' => 'bg-success',
                            'Promoted' => 'bg-info',
                            'Withdrawn' => 'bg-danger',
                            'Transferred' => 'bg-warning text-dark',
                            default => 'bg-secondary'
                        };
                    ?>
                    <span class="badge <?= $badgeClass ?>"><?= View::e($student['status']) ?></span>
                </div>

                <div class="d-flex flex-wrap gap-2 align-items-center text-muted small">
                    <span><i class="fa-solid fa-tree text-primary-green me-1"></i> Class: <strong><?= View::e($student['class_name']) ?></strong> (<span class="badge-brand" style="font-size:0.75rem;"><?= View::e($student['class_nickname']) ?></span>)</span>
                    <span>&bull;</span>
                    <span><i class="fa-solid fa-sitemap text-primary-green me-1"></i> <?= View::e($student['department_name']) ?></span>
                    <span>&bull;</span>
                    <span><i class="fa-solid fa-calendar me-1"></i> Admitted: <?= date('M d, Y', strtotime($student['admission_date'])) ?></span>
                </div>
            </div>
        </div>

        <div class="d-flex flex-wrap gap-2">
            <a href="<?= View::url("/admin/students/edit/{$student['id']}") ?>" class="btn btn-outline-green btn-sm">
                <i class="fa-solid fa-pen-to-square me-1"></i> Edit Profile
            </a>
            <button type="button" class="btn btn-outline-secondary btn-sm" data-bs-toggle="modal" data-bs-target="#changeStatusModal">
                <i class="fa-solid fa-user-gear me-1"></i> Change Status
            </button>
        </div>
    </div>
</div>

<div class="row g-4">
    <!-- Left Column: Bio, Medical, Address -->
    <div class="col-lg-7">
        <!-- Biological & Personal Details -->
        <div class="card-modern p-4 mb-4">
            <h5 class="fw-bold mb-3 border-bottom pb-2">Student Particulars</h5>
            <div class="row g-3">
                <div class="col-sm-6">
                    <span class="text-muted small d-block">Gender</span>
                    <span class="fw-semibold"><?= View::e($student['gender']) ?></span>
                </div>
                <div class="col-sm-6">
                    <span class="text-muted small d-block">Date of Birth</span>
                    <span class="fw-semibold"><?= date('F j, Y', strtotime($student['date_of_birth'])) ?></span>
                </div>
                <div class="col-sm-6">
                    <span class="text-muted small d-block">Nationality</span>
                    <span class="fw-semibold"><?= View::e($student['nationality']) ?></span>
                </div>
                <div class="col-sm-6">
                    <span class="text-muted small d-block">Academic Session</span>
                    <span class="fw-semibold"><?= View::e($student['academic_year_name']) ?></span>
                </div>
                <div class="col-12">
                    <span class="text-muted small d-block">Residential Address</span>
                    <span class="fw-semibold"><?= nl2br(View::e($student['residential_address'])) ?></span>
                </div>
                <?php if (!empty($student['previous_school'])): ?>
                    <div class="col-12">
                        <span class="text-muted small d-block">Previous School</span>
                        <span class="fw-semibold"><?= View::e($student['previous_school']) ?></span>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- Emergency Contact & Medical -->
        <div class="card-modern p-4 mb-4">
            <h5 class="fw-bold mb-3 border-bottom pb-2">Emergency Contact &amp; Medical Notes</h5>
            <div class="row g-3">
                <div class="col-sm-6">
                    <div class="p-3 bg-light rounded border">
                        <span class="text-muted small d-block">Emergency Contact Person</span>
                        <span class="fw-bold fs-6 text-dark"><?= View::e($student['emergency_contact_name']) ?></span>
                    </div>
                </div>
                <div class="col-sm-6">
                    <div class="p-3 bg-light rounded border">
                        <span class="text-muted small d-block">Emergency Phone</span>
                        <span class="fw-bold fs-6 text-primary-green"><?= View::e($student['emergency_contact_phone']) ?></span>
                    </div>
                </div>
                <div class="col-12">
                    <div class="p-3 rounded border" style="background: #fff8f8; border-color: #ffd2d2 !important;">
                        <span class="text-danger fw-bold small d-block"><i class="fa-solid fa-triangle-exclamation me-1"></i> Allergies &amp; Medical Alerts</span>
                        <div class="mt-1 small">
                            <?= !empty($student['medical_allergies']) ? nl2br(View::e($student['medical_allergies'])) : '<span class="text-muted">No known allergies recorded.</span>' ?>
                        </div>
                    </div>
                </div>
                <?php if (!empty($student['medical_notes'])): ?>
                    <div class="col-12">
                        <div class="p-3 rounded border bg-light">
                            <span class="text-muted small d-block fw-semibold">Special Education / Physical Care Notes</span>
                            <div class="mt-1 small"><?= nl2br(View::e($student['medical_notes'])) ?></div>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- Enrolment History Card -->
        <div class="card-modern p-4">
            <h5 class="fw-bold mb-3 border-bottom pb-2">Academic Enrolment History</h5>
            <div class="table-responsive-wrapper">
                <table class="table table-modern">
                    <thead>
                        <tr>
                            <th>Class (Nickname)</th>
                            <th>Academic Year</th>
                            <th>Enrolment Date</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($student['enrolments'])): ?>
                            <?php foreach ($student['enrolments'] as $enr): ?>
                                <tr>
                                    <td class="fw-bold"><?= View::e($enr['class_name']) ?> (<?= View::e($enr['class_nickname']) ?>)</td>
                                    <td class="small"><?= View::e($enr['year_name']) ?></td>
                                    <td class="small"><?= date('M d, Y', strtotime($enr['enrolled_at'])) ?></td>
                                    <td>
                                        <span class="badge bg-secondary"><?= View::e($enr['status']) ?></span>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr><td colspan="4" class="text-center py-2 text-muted">No prior enrolment records.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Right Column: Linked Parents & Guardians -->
    <div class="col-lg-5">
        <div class="card-modern p-4 mb-4">
            <div class="d-flex justify-content-between align-items-center mb-3 border-bottom pb-2">
                <div>
                    <h5 class="fw-bold mb-0">Linked Parents &amp; Guardians</h5>
                    <span class="text-muted small">Family portal accounts</span>
                </div>
                <button type="button" class="btn btn-outline-green btn-sm" data-bs-toggle="modal" data-bs-target="#linkParentModal">
                    <i class="fa-solid fa-link me-1"></i> Link Parent
                </button>
            </div>

            <?php if (!empty($student['parents'])): ?>
                <div class="d-flex flex-column gap-3">
                    <?php foreach ($student['parents'] as $pr): ?>
                        <div class="p-3 rounded-3 border bg-light">
                            <div class="d-flex justify-content-between align-items-start mb-2">
                                <div class="d-flex align-items-center gap-2">
                                    <?php if (!empty($pr['avatar'])): ?>
                                        <img src="<?= View::asset($pr['avatar']) ?>" alt="<?= View::e($pr['first_name']) ?>" class="rounded-circle border flex-shrink-0" style="width:42px; height:42px; object-fit:cover;" onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                                        <div class="rounded-circle align-items-center justify-content-center text-white fw-bold flex-shrink-0" style="display:none; width:42px; height:42px; background:var(--eis-primary); font-size:0.85rem;">
                                            <?= strtoupper(substr($pr['first_name'], 0, 1) . substr($pr['last_name'], 0, 1)) ?>
                                        </div>
                                    <?php else: ?>
                                        <div class="rounded-circle d-flex align-items-center justify-content-center text-white fw-bold flex-shrink-0" style="width:42px; height:42px; background:var(--eis-primary); font-size:0.85rem;">
                                            <?= strtoupper(substr($pr['first_name'], 0, 1) . substr($pr['last_name'], 0, 1)) ?>
                                        </div>
                                    <?php endif; ?>
                                    <div>
                                        <h6 class="fw-bold mb-0 text-dark"><?= View::e($pr['first_name'] . ' ' . $pr['last_name']) ?></h6>
                                        <span class="small text-muted"><?= View::e($pr['relationship_label'] ?: $pr['relationship']) ?></span>
                                    </div>
                                </div>
                                <div class="d-flex gap-1">
                                    <?php if ($pr['is_primary']): ?>
                                        <span class="badge bg-success" title="Primary Point of Contact">Primary</span>
                                    <?php endif; ?>
                                    <?php if ($pr['can_pickup']): ?>
                                        <span class="badge-brand" style="font-size:0.75rem;" title="Authorized to generate QR Pickup"><i class="fa-solid fa-qrcode me-1"></i> Pickup</span>
                                    <?php endif; ?>
                                </div>
                            </div>
                            <div class="small text-muted d-flex flex-column gap-1">
                                <div><i class="fa-solid fa-phone me-1 text-primary-green"></i> <?= View::e($pr['phone']) ?></div>
                                <div><i class="fa-solid fa-envelope me-1 text-primary-green"></i> <?= View::e($pr['email']) ?></div>
                            </div>
                            <div class="mt-2 pt-2 border-top d-flex justify-content-between align-items-center">
                                <a href="<?= View::url("/admin/parents/view/{$pr['id']}") ?>" class="small text-decoration-none text-primary-green">
                                    View Parent Account &rarr;
                                </a>
                                <form action="<?= View::url('/admin/parents/unlink') ?>" method="POST" class="d-inline" data-confirm="Unlink this parent from student?">
                                    <?= View::csrfField() ?>
                                    <input type="hidden" name="parent_id" value="<?= $pr['id'] ?>">
                                    <input type="hidden" name="student_id" value="<?= $student['id'] ?>">
                                    <button type="submit" class="btn btn-sm btn-link text-danger p-0 border-0" title="Unlink Parent">
                                        <i class="fa-solid fa-unlink"></i>
                                    </button>
                                </form>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <div class="empty-state p-3 border-0 text-center">
                    <p class="text-muted small mb-2">No parents or guardians linked yet.</p>
                    <button type="button" class="btn btn-primary-green btn-sm" data-bs-toggle="modal" data-bs-target="#linkParentModal">
                        <i class="fa-solid fa-user-plus me-1"></i> Link Parent Account
                    </button>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- Student Movement History Section (Permanent Drop-off & Pickup Activity) -->
<div class="card-modern p-4 mt-4">
    <div class="d-flex justify-content-between align-items-center mb-3 border-bottom pb-2">
        <div>
            <h5 class="fw-bold mb-0">
                <i class="fa-solid fa-clock-rotate-left text-primary-green me-2"></i>Student Movement History
            </h5>
            <small class="text-muted">Permanent chronological record of all morning sign-ins and afternoon gate pickups</small>
        </div>
        <span class="badge bg-light text-dark border">
            Total Records: <?= count($dropOffHistory ?? []) + count($pickupHistory ?? []) ?>
        </span>
    </div>

    <?php
        // Merge drop-offs and pickups into a chronological timeline
        $timeline = [];
        foreach (($dropOffHistory ?? []) as $do) {
            $timeline[] = [
                'type'       => 'dropoff',
                'datetime'   => $do['school_date'] . ' ' . $do['sign_in_time'],
                'date'       => $do['school_date'],
                'time'       => $do['sign_in_time'],
                'title'      => 'Morning Drop-off Sign-in',
                'code'       => $do['drop_off_code'],
                'by'         => $do['signed_in_by_name'] . ' (' . $do['sign_in_method'] . ')',
                'status'     => 'Signed In',
                'remarks'    => $do['remarks'],
                'icon'       => 'fa-sun text-warning',
            ];
        }
        foreach (($pickupHistory ?? []) as $pu) {
            $pTime = $pu['handover_at'] ?? $pu['arrived_at'] ?? $pu['requested_at'] ?? $pu['created_at'];
            $timeline[] = [
                'type'       => 'pickup',
                'datetime'   => $pu['pickup_date'] . ' ' . date('H:i:s', strtotime($pTime)),
                'date'       => $pu['pickup_date'],
                'time'       => date('H:i:s', strtotime($pTime)),
                'title'      => 'Afternoon Student Pickup',
                'code'       => $pu['request_code'],
                'by'         => $pu['person_name'] ?: 'Parent in Person',
                'status'     => $pu['status'],
                'remarks'    => $pu['notes'],
                'icon'       => 'fa-shield-cat text-primary',
            ];
        }

        // Sort descending by datetime
        usort($timeline, function($a, $b) {
            return strcmp($b['datetime'], $a['datetime']);
        });
    ?>

    <?php if (empty($timeline)): ?>
        <div class="empty-state p-4 text-center">
            <i class="fa-solid fa-timeline fa-2x text-muted mb-2"></i>
            <p class="text-muted small mb-0">No drop-off or pickup movement activities logged yet for this student.</p>
        </div>
    <?php else: ?>
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0" style="font-size: 0.88rem;">
                <thead class="table-light" style="font-size: 0.75rem; text-transform: uppercase;">
                    <tr>
                        <th class="ps-3">Date &amp; Time</th>
                        <th>Activity</th>
                        <th>Responsible Person</th>
                        <th>Status</th>
                        <th class="pe-3">Notes &amp; Remarks</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($timeline as $item): ?>
                        <tr>
                            <td class="ps-3">
                                <div class="fw-semibold text-dark"><?= View::formatDate($item['date']) ?></div>
                                <span class="badge bg-light text-dark border font-monospace mt-1">
                                    <i class="fa-regular fa-clock me-1 text-muted"></i><?= View::formatTime($item['time']) ?>
                                </span>
                            </td>
                            <td>
                                <div>
                                    <i class="fa-solid <?= $item['icon'] ?> me-1"></i>
                                    <strong><?= View::e($item['title']) ?></strong>
                                </div>
                                <span class="badge bg-light text-muted border font-monospace mt-1"><?= View::e($item['code']) ?></span>
                            </td>
                            <td>
                                <div class="text-dark"><?= View::e($item['by']) ?></div>
                            </td>
                            <td>
                                <?php if ($item['type'] === 'dropoff'): ?>
                                    <span class="badge bg-success-subtle text-success border border-success-subtle px-2 py-1">
                                        <i class="fa-solid fa-check me-1"></i>Signed In
                                    </span>
                                <?php else: ?>
                                    <?= View::pickupStatusBadge($item['status']) ?>
                                <?php endif; ?>
                            </td>
                            <td class="pe-3">
                                <small class="text-muted"><?= View::e($item['remarks'] ?: '&mdash;') ?></small>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>

<!-- Modal: Link Parent -->
<div class="modal fade" id="linkParentModal" tabindex="-1" aria-labelledby="linkParentModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content border-0 shadow">
            <form action="<?= View::url('/admin/parents/link') ?>" method="POST">
                <?= View::csrfField() ?>
                <input type="hidden" name="student_id" value="<?= $student['id'] ?>">

                <div class="modal-header border-bottom">
                    <h5 class="modal-title fw-bold" id="linkParentModalLabel">Link Parent / Guardian</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="form-label" for="link_parent_id">Select Parent <span class="text-danger">*</span></label>
                        <select class="form-select" id="link_parent_id" name="parent_id" required>
                            <option value="" selected disabled>Choose from registered parents</option>
                            <?php foreach ($allParents as $ap): ?>
                                <option value="<?= $ap['id'] ?>"><?= View::e($ap['first_name'] . ' ' . $ap['last_name']) ?> (<?= View::e($ap['email']) ?> &bull; <?= View::e($ap['phone']) ?>)</option>
                            <?php endforeach; ?>
                        </select>
                        <div class="form-text small">
                            Don't see the parent? <a href="<?= View::url('/admin/parents/create') ?>" target="_blank">Add Parent Account first</a>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label" for="link_relationship_label">Relationship Label <span class="text-danger">*</span></label>
                        <select class="form-select" id="link_relationship_label" name="relationship_label" required>
                            <option value="Mother" selected>Mother</option>
                            <option value="Father">Father</option>
                            <option value="Legal Guardian">Legal Guardian</option>
                            <option value="Aunt">Aunt</option>
                            <option value="Uncle">Uncle</option>
                            <option value="Grandparent">Grandparent</option>
                        </select>
                    </div>

                    <div class="form-check mb-2">
                        <input class="form-check-input" type="checkbox" id="link_is_primary" name="is_primary" value="1" checked>
                        <label class="form-check-label" for="link_is_primary">Primary Contact for Emergency &amp; Reports</label>
                    </div>

                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" id="link_can_pickup" name="can_pickup" value="1" checked>
                        <label class="form-check-label" for="link_can_pickup">Authorized to Collect &amp; Generate Pickup QR</label>
                    </div>
                </div>
                <div class="modal-footer border-top">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary-green">Save Link</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal: Change Status -->
<div class="modal fade" id="changeStatusModal" tabindex="-1" aria-labelledby="changeStatusModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content border-0 shadow">
            <form action="<?= View::url("/admin/students/status/{$student['id']}") ?>" method="POST">
                <?= View::csrfField() ?>
                <div class="modal-header border-bottom">
                    <h5 class="modal-title fw-bold" id="changeStatusModalLabel">Update Student Status</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4">
                    <label class="form-label" for="update_status">Current Status</label>
                    <select class="form-select" id="update_status" name="status" required>
                        <option value="Active" <?= ($student['status'] === 'Active') ? 'selected' : '' ?>>Active (Currently Enrolled)</option>
                        <option value="Promoted" <?= ($student['status'] === 'Promoted') ? 'selected' : '' ?>>Promoted</option>
                        <option value="Transferred" <?= ($student['status'] === 'Transferred') ? 'selected' : '' ?>>Transferred to Another School</option>
                        <option value="Graduated" <?= ($student['status'] === 'Graduated') ? 'selected' : '' ?>>Graduated / Completed</option>
                        <option value="Withdrawn" <?= ($student['status'] === 'Withdrawn') ? 'selected' : '' ?>>Withdrawn</option>
                    </select>
                </div>
                <div class="modal-footer border-top">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary-green">Update Status</button>
                </div>
            </form>
        </div>
    </div>
</div>
