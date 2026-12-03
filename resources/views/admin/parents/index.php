<?php
use App\Helpers\View;
?>

<div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">
    <div>
        <h3 class="fw-bold mb-1" style="color: var(--eis-primary);">Parent &amp; Guardian Accounts</h3>
        <p class="text-muted small mb-0">Manage registered parent accounts, children linkages, and portal access</p>
    </div>
    <div>
        <a href="<?= View::url('/admin/parents/create') ?>" class="btn btn-primary-green btn-sm">
            <i class="fa-solid fa-user-plus me-1"></i> Add Parent Account
        </a>
    </div>
</div>

<!-- Search Bar -->
<div class="card-modern p-3 mb-4">
    <form method="GET" action="<?= View::url('/admin/parents') ?>" class="row g-2">
        <div class="col-md-9">
            <div class="input-group">
                <span class="input-group-text bg-white text-muted"><i class="fa-solid fa-magnifying-glass"></i></span>
                <input type="text" class="form-control" name="search" placeholder="Search by name, email, or phone..." value="<?= View::e($search) ?>">
            </div>
        </div>
        <div class="col-md-3 d-flex gap-2">
            <button type="submit" class="btn btn-primary-green w-100">Search</button>
            <?php if (!empty($search)): ?>
                <a href="<?= View::url('/admin/parents') ?>" class="btn btn-outline-secondary">Reset</a>
            <?php endif; ?>
        </div>
    </form>
</div>

<!-- Parents Table -->
<div class="card-modern p-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <span class="badge-brand"><?= count($parents) ?> Parents Registered</span>
    </div>

    <div class="table-responsive-wrapper">
        <table class="table table-modern">
            <thead>
                <tr>
                    <th>Parent / Guardian</th>
                    <th>Contact &amp; Username</th>
                    <th>Linked Children</th>
                    <th>Status</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($parents)): ?>
                    <?php foreach ($parents as $p): ?>
                        <tr>
                            <td>
                                <div class="d-flex align-items-center gap-3">
                                    <?php if (!empty($p['avatar'])): ?>
                                        <img src="<?= View::asset($p['avatar']) ?>" alt="<?= View::e($p['first_name']) ?>" class="rounded-circle border flex-shrink-0" style="width:38px; height:38px; object-fit:cover;" onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                                        <div class="rounded-circle align-items-center justify-content-center text-white fw-bold flex-shrink-0" style="display:none; width:38px; height:38px; background:var(--eis-primary); font-size:0.82rem;">
                                            <?= strtoupper(substr($p['first_name'], 0, 1) . substr($p['last_name'], 0, 1)) ?>
                                        </div>
                                    <?php else: ?>
                                        <div class="rounded-circle d-flex align-items-center justify-content-center text-white fw-bold flex-shrink-0" style="width:38px; height:38px; background:var(--eis-primary); font-size:0.82rem;">
                                            <?= strtoupper(substr($p['first_name'], 0, 1) . substr($p['last_name'], 0, 1)) ?>
                                        </div>
                                    <?php endif; ?>
                                    <div>
                                        <a href="<?= View::url("/admin/parents/view/{$p['id']}") ?>" class="fw-semibold text-dark text-decoration-none d-block">
                                            <?= View::e($p['first_name'] . ' ' . $p['last_name']) ?>
                                        </a>
                                        <span class="badge bg-light text-dark border mt-1" style="font-size:0.72rem;"><?= View::e($p['relationship']) ?></span>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <div class="small"><?= View::e($p['email']) ?></div>
                                <small class="text-muted font-monospace"><?= View::e($p['username']) ?> &bull; <?= View::e($p['phone'] ?? 'N/A') ?></small>
                            </td>
                            <td>
                                <a href="<?= View::url("/admin/parents/view/{$p['id']}") ?>" class="badge-brand text-decoration-none">
                                    <i class="fa-solid fa-child me-1"></i> <?= $p['children_count'] ?> Children
                                </a>
                            </td>
                            <td>
                                <?php if ($p['account_status'] === 'active'): ?>
                                    <span class="badge bg-success">Active</span>
                                <?php else: ?>
                                    <span class="badge bg-secondary"><?= View::e($p['account_status']) ?></span>
                                <?php endif; ?>
                            </td>
                            <td class="text-end">
                                <div class="d-inline-flex gap-1">
                                    <a href="<?= View::url("/admin/parents/view/{$p['id']}") ?>" class="btn btn-sm btn-outline-secondary" title="View Profile">
                                        <i class="fa-solid fa-eye"></i>
                                    </a>
                                    <a href="<?= View::url("/admin/parents/edit/{$p['id']}") ?>" class="btn btn-sm btn-outline-green" title="Edit Profile">
                                        <i class="fa-solid fa-pen-to-square"></i>
                                    </a>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="5" class="text-center py-5">
                            <div class="empty-state border-0 py-2">
                                <div class="empty-state-icon">
                                    <i class="fa-solid fa-hands-holding-child"></i>
                                </div>
                                <h5 class="empty-state-title">No Parent Accounts Found</h5>
                                <p class="empty-state-text">Create parent accounts to enable the parent portal, student pickup QR generation, and real-time attendance notifications.</p>
                                <a href="<?= View::url('/admin/parents/create') ?>" class="btn btn-primary-green btn-sm">
                                    <i class="fa-solid fa-user-plus me-1"></i> Add Parent Account
                                </a>
                            </div>
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
