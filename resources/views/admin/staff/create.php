<?php
use App\Helpers\View;
?>

<div class="mb-4">
    <a href="<?= View::url('/admin/staff') ?>" class="text-decoration-none small text-muted">
        &larr; Back to Staff Directory
    </a>
    <h3 class="fw-bold mt-1" style="color: var(--eis-primary);">Add Operational Staff Member</h3>
    <p class="text-muted small">Register an account for Reception Desk, Campus Security Gate, or Support Administration</p>
</div>

<form action="<?= View::url('/admin/staff/store') ?>" method="POST">
    <?= View::csrfField() ?>

    <div class="row g-4">
        <div class="col-lg-7">
            <div class="card-modern p-4 mb-4">
                <h5 class="fw-bold mb-3 border-bottom pb-2">1. Staff Member Identity &amp; Portal Account</h5>

                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label" for="stf_first_name">First Name <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="stf_first_name" name="first_name" placeholder="e.g. Moses" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label" for="stf_last_name">Last Name <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="stf_last_name" name="last_name" placeholder="e.g. Okello" required>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label" for="stf_email">Email Address <span class="text-danger">*</span></label>
                        <input type="email" class="form-control" id="stf_email" name="email" placeholder="e.g. security.gate1@elmwoodschool.ac" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label" for="stf_phone">Phone Number <span class="text-danger">*</span></label>
                        <input type="tel" class="form-control" id="stf_phone" name="phone" placeholder="e.g. +256 752 987 654" required>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label" for="stf_password">Initial Portal Password <span class="text-danger">*</span></label>
                        <input type="password" class="form-control" id="stf_password" name="password" placeholder="Min 6 characters" minlength="6" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label" for="stf_role_key">Role Assignment <span class="text-danger">*</span></label>
                        <select class="form-select" id="stf_role_key" name="role_key" required>
                            <option value="security" selected>Security Officer (QR Scanner &amp; Gate)</option>
                            <option value="receptionist">Receptionist (Front Desk &amp; Arrivals)</option>
                            <option value="support_staff">Support Staff</option>
                        </select>
                    </div>
                </div>
            </div>

            <div class="card-modern p-4">
                <h5 class="fw-bold mb-3 border-bottom pb-2">2. Position &amp; Department</h5>

                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label" for="stf_job_title">Official Job Title <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="stf_job_title" name="job_title" placeholder="e.g. Senior Gate Security Officer" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label" for="stf_department_id">Department (Optional)</label>
                        <select class="form-select" id="stf_department_id" name="department_id">
                            <option value="">Campus Operations / Security</option>
                            <?php foreach ($departments as $d): ?>
                                <option value="<?= $d['id'] ?>"><?= View::e($d['name']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label" for="stf_id_custom">Custom Staff ID (Leave blank to auto-generate)</label>
                        <input type="text" class="form-control font-monospace" id="stf_id_custom" name="staff_id" placeholder="e.g. EIS-SEC001">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label" for="stf_status">Employment Status</label>
                        <select class="form-select" id="stf_status" name="staff_status">
                            <option value="Active" selected>Active</option>
                            <option value="On Leave">On Leave</option>
                            <option value="Terminated">Terminated</option>
                        </select>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-5">
            <div class="card-modern p-4 mb-4">
                <h5 class="fw-bold mb-2">Role Capabilities</h5>
                <ul class="list-unstyled small text-muted d-flex flex-column gap-2 mb-0">
                    <li class="d-flex gap-2">
                        <i class="fa-solid fa-shield-halved text-primary-green mt-1"></i>
                        <span><strong>Security Officers:</strong> Access the mobile camera QR scanner to verify parent pickup passes, check pickup authorization photos, and confirm physical handover.</span>
                    </li>
                    <li class="d-flex gap-2">
                        <i class="fa-solid fa-bell-concierge text-primary-green mt-1"></i>
                        <span><strong>Receptionists:</strong> View parent arrival notifications (approaching &amp; on-campus), coordinate pickup queues, and communicate with class teachers.</span>
                    </li>
                </ul>
            </div>

            <div class="card-modern p-4">
                <div class="d-grid gap-2">
                    <button type="submit" class="btn btn-primary-green btn-lg py-3">
                        <i class="fa-solid fa-user-plus me-2"></i> Register Staff Member
                    </button>
                    <a href="<?= View::url('/admin/staff') ?>" class="btn btn-outline-secondary">
                        Cancel
                    </a>
                </div>
            </div>
        </div>
    </div>
</form>
