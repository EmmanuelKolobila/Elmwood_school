<?php
use App\Helpers\View;
?>

<div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">
    <div>
        <h3 class="fw-bold mb-1" style="color: var(--eis-primary);">Reception &amp; Security Personnel</h3>
        <p class="text-muted small mb-0">Front desk receptionists, campus security officers, and support personnel</p>
    </div>
    <div>
        <a href="<?= View::url('/admin/staff/create') ?>" class="btn btn-primary-green btn-sm">
            <i class="fa-solid fa-plus me-1"></i> Add Staff Account
        </a>
    </div>
</div>

<!-- Filter Pills -->
<div class="card-modern p-3 mb-4">
    <div class="d-flex flex-wrap gap-2">
        <a href="<?= View::url('/admin/staff') ?>" class="btn btn-sm <?= empty($roleFilter) ? 'btn-primary-green' : 'btn-outline-green' ?>">
            All Personnel
        </a>
        <a href="<?= View::url('/admin/staff?role=receptionist') ?>" class="btn btn-sm <?= ($roleFilter === 'receptionist') ? 'btn-primary-green' : 'btn-outline-green' ?>">
            <i class="fa-solid fa-bell-concierge me-1"></i> Receptionists
        </a>
        <a href="<?= View::url('/admin/staff?role=security') ?>" class="btn btn-sm <?= ($roleFilter === 'security') ? 'btn-primary-green' : 'btn-outline-green' ?>">
            <i class="fa-solid fa-shield-halved me-1"></i> Security Officers
        </a>
        <a href="<?= View::url('/admin/staff?role=support_staff') ?>" class="btn btn-sm <?= ($roleFilter === 'support_staff') ? 'btn-primary-green' : 'btn-outline-green' ?>">
            <i class="fa-solid fa-users-gear me-1"></i> Support Staff
        </a>
    </div>
</div>

<!-- Staff Table -->
<div class="card-modern p-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <span class="badge-brand"><?= count($staff) ?> Staff Members Found</span>
    </div>

    <div class="table-responsive-wrapper">
        <table class="table table-modern">
            <thead>
                <tr>
                    <th>Staff Member</th>
                    <th>Role &amp; Job Title</th>
                    <th>Contact</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($staff)): ?>
                    <?php foreach ($staff as $stf): ?>
                        <tr>
                            <td>
                                <div class="fw-semibold"><?= View::e($stf['first_name'] . ' ' . $stf['last_name']) ?></div>
                                <small class="text-muted font-monospace"><?= View::e($stf['staff_id']) ?></small>
                            </td>
                            <td>
                                <?php
                                    $roleBadge = match($stf['role_key']) {
                                        'security' => 'badge-brand',
                                        'receptionist' => 'badge-accent',
                                        default => 'badge bg-light text-dark border'
                                    };
                                ?>
                                <div class="mb-1"><span class="<?= $roleBadge ?>"><?= View::e($stf['role_name']) ?></span></div>
                                <small class="text-muted"><?= View::e($stf['job_title']) ?></small>
                            </td>
                            <td>
                                <div class="small"><?= View::e($stf['email']) ?></div>
                                <small class="text-muted"><?= View::e($stf['phone'] ?? 'N/A') ?></small>
                            </td>
                            <td>
                                <?php if ($stf['status'] === 'Active'): ?>
                                    <span class="badge bg-success">Active</span>
                                <?php else: ?>
                                    <span class="badge bg-secondary"><?= View::e($stf['status']) ?></span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="4" class="text-center py-5">
                            <div class="empty-state border-0 py-2">
                                <div class="empty-state-icon">
                                    <i class="fa-solid fa-id-badge"></i>
                                </div>
                                <h5 class="empty-state-title">No Staff Accounts Found</h5>
                                <p class="empty-state-text">Create accounts for front desk receptionists and security gate officers to enable QR scanning and parent arrival processing.</p>
                                <a href="<?= View::url('/admin/staff/create') ?>" class="btn btn-primary-green btn-sm">
                                    <i class="fa-solid fa-plus me-1"></i> Add Staff Account
                                </a>
                            </div>
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
