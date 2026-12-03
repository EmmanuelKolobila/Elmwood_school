<?php
use App\Helpers\View;
?>

<div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">
    <div>
        <h3 class="fw-bold mb-1" style="color: var(--eis-primary);">Student Directory</h3>
        <p class="text-muted small mb-0">Browse, search, and manage all enrolled students at Elmwood</p>
    </div>
    <div class="d-flex gap-2">
        <a href="<?= View::url('/admin/students/create') ?>" class="btn btn-primary-green btn-sm">
            <i class="fa-solid fa-user-plus me-1"></i> Register New Student
        </a>
        <a href="<?= View::url('/admin/students/promote') ?>" class="btn btn-outline-green btn-sm">
            <i class="fa-solid fa-arrow-up-right-dots me-1"></i> Promote / Transfer
        </a>
    </div>
</div>

<!-- Search & Filter Card -->
<div class="card-modern p-3 mb-4">
    <form method="GET" action="<?= View::url('/admin/students') ?>" class="row g-2 align-items-end">
        <div class="col-lg-4 col-md-6">
            <label class="form-label small mb-1" for="filter_search">Search Student</label>
            <div class="input-group">
                <span class="input-group-text bg-white text-muted"><i class="fa-solid fa-magnifying-glass"></i></span>
                <input type="text" class="form-control" id="filter_search" name="search" placeholder="Name or Student ID (EIS0001)..." value="<?= View::e($filters['search']) ?>">
            </div>
        </div>

        <div class="col-lg-3 col-md-6 col-6">
            <label class="form-label small mb-1" for="filter_dept">Department</label>
            <select class="form-select" id="filter_dept" name="department_id">
                <option value="">All Departments</option>
                <?php foreach ($departments as $d): ?>
                    <option value="<?= $d['id'] ?>" <?= ($filters['department_id'] == $d['id']) ? 'selected' : '' ?>><?= View::e($d['name']) ?></option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="col-lg-3 col-md-6 col-6">
            <label class="form-label small mb-1" for="filter_class">Class</label>
            <select class="form-select" id="filter_class" name="class_id">
                <option value="">All Classes</option>
                <?php foreach ($classes as $c): ?>
                    <option value="<?= $c['id'] ?>" <?= ($filters['class_id'] == $c['id']) ? 'selected' : '' ?>>
                        <?= View::e($c['name']) ?> (<?= View::e($c['nickname']) ?>)
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="col-lg-2 col-md-6 d-flex gap-2">
            <button type="submit" class="btn btn-primary-green w-100">
                Filter
            </button>
            <a href="<?= View::url('/admin/students') ?>" class="btn btn-outline-secondary">
                Reset
            </a>
        </div>
    </form>
</div>

<!-- Students Table -->
<div class="card-modern p-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <span class="badge-brand"><?= count($students) ?> Students Found</span>
    </div>

    <div class="table-responsive-wrapper">
        <table class="table table-modern">
            <thead>
                <tr>
                    <th>Student</th>
                    <th>Class &amp; Department</th>
                    <th>Admitted</th>
                    <th>Status</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($students)): ?>
                    <?php foreach ($students as $st): ?>
                        <tr>
                            <td>
                                <div class="d-flex align-items-center gap-3">
                                    <?php if (!empty($st['photo'])): ?>
                                        <img src="<?= View::asset($st['photo']) ?>" alt="<?= View::e($st['first_name']) ?>" class="rounded-circle flex-shrink-0" style="width:38px; height:38px; object-fit:cover;" onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                                        <div class="rounded-circle align-items-center justify-content-center text-white fw-bold flex-shrink-0" style="display:none; width:38px; height:38px; background:var(--eis-primary); font-size:0.82rem;">
                                            <?= strtoupper(substr($st['first_name'], 0, 1) . substr($st['last_name'], 0, 1)) ?>
                                        </div>
                                    <?php else: ?>
                                        <div class="rounded-circle d-flex align-items-center justify-content-center text-white fw-bold flex-shrink-0" style="width:38px; height:38px; background:var(--eis-primary); font-size:0.82rem;">
                                            <?= strtoupper(substr($st['first_name'], 0, 1) . substr($st['last_name'], 0, 1)) ?>
                                        </div>
                                    <?php endif; ?>
                                    <div>
                                        <a href="<?= View::url("/admin/students/view/{$st['id']}") ?>" class="fw-semibold text-dark text-decoration-none d-block">
                                            <?= View::e($st['first_name'] . ' ' . ($st['middle_name'] ? $st['middle_name'] . ' ' : '') . $st['last_name']) ?>
                                        </a>
                                        <small class="text-muted">
                                            <a href="<?= View::url("/admin/students/view/{$st['id']}") ?>" class="fw-bold font-monospace text-decoration-none">
                                                <?= View::e($st['student_id']) ?>
                                            </a>
                                            &bull; <?= View::e($st['gender']) ?>
                                        </small>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <div class="fw-medium"><?= View::e($st['class_name']) ?> <span class="badge-brand" style="font-size:0.74rem;"><?= View::e($st['class_nickname']) ?></span></div>
                                <small class="text-muted"><?= View::e($st['department_name']) ?></small>
                            </td>
                            <td class="small"><?= date('M d, Y', strtotime($st['admission_date'])) ?></td>
                            <td>
                                <?php
                                    $badgeClass = match($st['status']) {
                                        'Active' => 'bg-success',
                                        'Promoted' => 'bg-info',
                                        'Withdrawn' => 'bg-danger',
                                        'Transferred' => 'bg-warning text-dark',
                                        default => 'bg-secondary'
                                    };
                                ?>
                                <span class="badge <?= $badgeClass ?>"><?= View::e($st['status']) ?></span>
                            </td>
                            <td class="text-end">
                                <div class="d-inline-flex gap-1">
                                    <a href="<?= View::url("/admin/students/view/{$st['id']}") ?>" class="btn btn-sm btn-outline-secondary" title="View Profile">
                                        <i class="fa-solid fa-eye"></i>
                                    </a>
                                    <a href="<?= View::url("/admin/students/edit/{$st['id']}") ?>" class="btn btn-sm btn-outline-green" title="Edit Profile">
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
                                    <i class="fa-solid fa-user-graduate"></i>
                                </div>
                                <h5 class="empty-state-title">No Students Found</h5>
                                <p class="empty-state-text">No student records match your search criteria. Register a student or clear filters.</p>
                                <a href="<?= View::url('/admin/students/create') ?>" class="btn btn-primary-green btn-sm">
                                    <i class="fa-solid fa-user-plus me-1"></i> Register Student
                                </a>
                            </div>
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
