<?php
use App\Helpers\View;
?>

<div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">
    <div>
        <h3 class="fw-bold mb-1" style="color: var(--eis-primary);">Teachers &amp; Educators</h3>
        <p class="text-muted small mb-0">Manage teaching staff, class teacher appointments, and subject assignments</p>
    </div>
    <div>
        <a href="<?= View::url('/admin/teachers/create') ?>" class="btn btn-primary-green btn-sm">
            <i class="fa-solid fa-plus me-1"></i> Add New Teacher
        </a>
    </div>
</div>

<!-- Search Bar -->
<div class="card-modern p-3 mb-4">
    <form method="GET" action="<?= View::url('/admin/teachers') ?>" class="row g-2">
        <div class="col-md-9">
            <div class="input-group">
                <span class="input-group-text bg-white text-muted"><i class="fa-solid fa-magnifying-glass"></i></span>
                <input type="text" class="form-control" name="search" placeholder="Search by name, email, or Staff ID (EIS-T001)..." value="<?= View::e($search) ?>">
            </div>
        </div>
        <div class="col-md-3 d-flex gap-2">
            <button type="submit" class="btn btn-primary-green w-100">Search</button>
            <?php if (!empty($search)): ?>
                <a href="<?= View::url('/admin/teachers') ?>" class="btn btn-outline-secondary">Reset</a>
            <?php endif; ?>
        </div>
    </form>
</div>

<!-- Teachers Table -->
<div class="card-modern p-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <span class="badge-brand"><?= count($teachers) ?> Teachers Found</span>
    </div>

    <div class="table-responsive-wrapper">
        <table class="table table-modern">
            <thead>
                <tr>
                    <th>Teacher</th>
                    <th>Contact</th>
                    <th>Department</th>
                    <th>Assignments</th>
                    <th>Status</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($teachers)): ?>
                    <?php foreach ($teachers as $t): ?>
                        <tr>
                            <td>
                                <div class="d-flex align-items-center gap-3">
                                    <?php if (!empty($t['avatar'])): ?>
                                        <img src="<?= View::asset($t['avatar']) ?>" alt="<?= View::e($t['first_name']) ?>" class="rounded-circle border flex-shrink-0" style="width:38px; height:38px; object-fit:cover;" onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                                        <div class="rounded-circle align-items-center justify-content-center text-white fw-bold flex-shrink-0" style="display:none; width:38px; height:38px; background:var(--eis-primary); font-size:0.82rem;">
                                            <?= strtoupper(substr($t['first_name'], 0, 1) . substr($t['last_name'], 0, 1)) ?>
                                        </div>
                                    <?php else: ?>
                                        <div class="rounded-circle d-flex align-items-center justify-content-center text-white fw-bold flex-shrink-0" style="width:38px; height:38px; background:var(--eis-primary); font-size:0.82rem;">
                                            <?= strtoupper(substr($t['first_name'], 0, 1) . substr($t['last_name'], 0, 1)) ?>
                                        </div>
                                    <?php endif; ?>
                                    <div>
                                        <a href="<?= View::url("/admin/teachers/view/{$t['id']}") ?>" class="fw-semibold text-dark text-decoration-none d-block">
                                            <?= View::e($t['first_name'] . ' ' . $t['last_name']) ?>
                                        </a>
                                        <small class="text-muted">
                                            <a href="<?= View::url("/admin/teachers/view/{$t['id']}") ?>" class="fw-bold font-monospace text-decoration-none">
                                                <?= View::e($t['staff_id']) ?>
                                            </a>
                                            &bull; <?= View::e(\App\Models\Teacher::getRoleLabel($t['primary_role'] ?? 'lead_teacher')) ?>
                                        </small>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <div class="small"><?= View::e($t['email']) ?></div>
                                <small class="text-muted"><?= View::e($t['phone'] ?? 'N/A') ?></small>
                            </td>
                            <td class="small text-muted">
                                <div><?= View::e($t['department_name'] ?? 'General') ?></div>
                                <?php if (!empty($t['assigned_class_name'])): ?>
                                    <span class="badge bg-light text-dark border mt-1" style="font-size:0.72rem;"><?= View::e($t['assigned_class_name']) ?></span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <a href="<?= View::url("/admin/teachers/view/{$t['id']}") ?>" class="badge-brand text-decoration-none">
                                    <?= $t['subjects_count'] ?> Assignments
                                </a>
                            </td>
                            <td>
                                <?php if ($t['status'] === 'Active'): ?>
                                    <span class="badge bg-success">Active</span>
                                <?php else: ?>
                                    <span class="badge bg-secondary"><?= View::e($t['status']) ?></span>
                                <?php endif; ?>
                            </td>
                            <td class="text-end">
                                <div class="d-inline-flex gap-1">
                                    <a href="<?= View::url("/admin/teachers/view/{$t['id']}") ?>" class="btn btn-sm btn-outline-secondary" title="View Profile & Assignments">
                                        <i class="fa-solid fa-eye"></i>
                                    </a>
                                    <a href="<?= View::url("/admin/teachers/edit/{$t['id']}") ?>" class="btn btn-sm btn-outline-green" title="Edit Teacher">
                                        <i class="fa-solid fa-pen-to-square"></i>
                                    </a>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="6" class="text-center py-5">
                            <div class="empty-state border-0 py-2">
                                <div class="empty-state-icon">
                                    <i class="fa-solid fa-chalkboard-user"></i>
                                </div>
                                <h5 class="empty-state-title">No Teachers Registered</h5>
                                <p class="empty-state-text">Add educators to assign class teachers and subject instructors for attendance and grading.</p>
                                <a href="<?= View::url('/admin/teachers/create') ?>" class="btn btn-primary-green btn-sm">
                                    <i class="fa-solid fa-plus me-1"></i> Add First Teacher
                                </a>
                            </div>
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
