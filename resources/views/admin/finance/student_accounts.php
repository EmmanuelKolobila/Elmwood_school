<?php
use App\Helpers\Money;
use App\Helpers\View;
?>
<div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">
    <div>
        <h3 class="fw-bold mb-1" style="color: var(--eis-primary);">
            <i class="fa-solid fa-address-book me-2"></i>Student Fee Accounts
        </h3>
        <p class="text-muted small mb-0">Search and review student fee balances, confirmed payments, statements &amp; payment statuses</p>
    </div>
    <a href="<?= View::url('/admin/finance/record-payment') ?>" class="btn btn-primary-green btn-sm">
        <i class="fa-solid fa-hand-holding-dollar me-1"></i> Record Payment
    </a>
</div>

<form method="GET" action="<?= View::url('/admin/finance/accounts') ?>" class="card-modern p-3 mb-4">
    <div class="row g-2 align-items-end">
        <div class="col-md-2 col-6">
            <label class="form-label small fw-semibold mb-1">Academic Year</label>
            <select name="academic_year_id" class="form-select form-select-sm">
                <?php foreach ($years as $y): ?>
                    <option value="<?= (int)$y['id'] ?>" <?= (int)$y['id'] === $yearId ? 'selected' : '' ?>><?= View::e($y['name']) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-2 col-6">
            <label class="form-label small fw-semibold mb-1">Term</label>
            <select name="term_id" class="form-select form-select-sm">
                <?php foreach ($terms as $t): ?>
                    <option value="<?= (int)$t['id'] ?>" <?= (int)$t['id'] === $termId ? 'selected' : '' ?>><?= View::e($t['name']) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-2 col-6">
            <label class="form-label small fw-semibold mb-1">Department</label>
            <select name="department_id" class="form-select form-select-sm">
                <option value="">All</option>
                <?php foreach ($departments as $d): ?>
                    <option value="<?= (int)$d['id'] ?>" <?= ($filters['department_id'] ?? '') == $d['id'] ? 'selected' : '' ?>><?= View::e($d['name']) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-2 col-6">
            <label class="form-label small fw-semibold mb-1">Class</label>
            <select name="class_id" class="form-select form-select-sm">
                <option value="">All</option>
                <?php foreach ($classes as $c): ?>
                    <option value="<?= (int)$c['id'] ?>" <?= ($filters['class_id'] ?? '') == $c['id'] ? 'selected' : '' ?>><?= View::e($c['name']) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-2 col-6">
            <label class="form-label small fw-semibold mb-1">Status</label>
            <select name="payment_status" class="form-select form-select-sm">
                <option value="">All Statuses</option>
                <?php foreach (['Fully Paid','Partially Paid','Not Paid','Overdue','No Fees Assigned'] as $st): ?>
                    <option value="<?= $st ?>" <?= ($filters['payment_status'] ?? '') === $st ? 'selected' : '' ?>><?= $st ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-2 col-6">
            <label class="form-label small fw-semibold mb-1">Search</label>
            <input type="text" name="search" value="<?= View::e($filters['search'] ?? '') ?>" class="form-control form-control-sm" placeholder="Student, ID, parent...">
        </div>
        <div class="col-12 d-flex justify-content-end gap-2 mt-2">
            <button type="submit" class="btn btn-primary-green btn-sm"><i class="fa-solid fa-magnifying-glass me-1"></i> Search</button>
            <a href="<?= View::url('/admin/finance/accounts') ?>" class="btn btn-light border btn-sm">Reset</a>
        </div>
    </div>
</form>

<div class="card-modern overflow-hidden">
    <div class="table-responsive">
        <table class="table table-modern">
            <thead>
                <tr>
                    <th>Student ID &amp; Name</th>
                    <th>Dept &amp; Class</th>
                    <th>Parent / Guardian</th>
                    <th>Year &amp; Term</th>
                    <th>Total Assigned</th>
                    <th>Confirmed Paid</th>
                    <th>Outstanding</th>
                    <th>Status</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($result['rows'])): ?>
                    <tr><td colspan="9" class="text-center py-5 text-muted">No student fee accounts matched your search.</td></tr>
                <?php else: ?>
                    <?php foreach ($result['rows'] as $r): ?>
                        <tr>
                            <td>
                                <div class="fw-bold text-dark"><?= View::e($r['first_name'] . ' ' . $r['last_name']) ?></div>
                                <small class="font-monospace text-muted"><?= View::e($r['student_code']) ?></small>
                            </td>
                            <td>
                                <div><?= View::e($r['class_name']) ?> <small class="text-muted">(<?= View::e($r['class_nickname']) ?>)</small></div>
                                <small class="text-muted"><?= View::e($r['department_name']) ?></small>
                            </td>
                            <td><small><?= View::e($r['parent_name'] ?: 'Not Linked') ?></small></td>
                            <td><small><?= View::e($r['year_name'] . ' / ' . $r['term_name']) ?></small></td>
                            <td class="fw-semibold"><?= Money::format($r['total_due']) ?></td>
                            <td class="text-success fw-semibold"><?= Money::format($r['total_confirmed_paid']) ?></td>
                            <td class="text-danger fw-bold"><?= Money::format($r['outstanding_balance']) ?></td>
                            <td>
                                <?php View::component('finance_status_badge', ['status' => $r['payment_status']]); ?>
                                <?php if ((int)$r['has_overdue'] === 1 && (float)$r['outstanding_balance'] > 0): ?>
                                    <span class="badge bg-danger rounded-pill mt-1 d-inline-block" style="font-size: 0.68rem;">Overdue</span>
                                <?php endif; ?>
                            </td>
                            <td class="text-end">
                                <div class="d-flex flex-wrap gap-1 justify-content-end">
                                    <a href="<?= View::url('/admin/finance/accounts/' . (int)$r['id'] . '?academic_year_id=' . $yearId . '&term_id=' . $termId) ?>" class="btn btn-sm btn-primary-green" title="View Account &amp; Breakdown">
                                        <i class="fa-solid fa-eye me-1"></i> Account
                                    </a>
                                    <a href="<?= View::url('/admin/finance/accounts/' . (int)$r['id'] . '?academic_year_id=' . $yearId . '&term_id=' . $termId . '&print=1') ?>" target="_blank" class="btn btn-sm btn-light border" title="Print Statement">
                                        <i class="fa-solid fa-print"></i>
                                    </a>
                                    <a href="<?= View::url('/admin/finance/accounts/' . (int)$r['id'] . '/download?academic_year_id=' . $yearId . '&term_id=' . $termId) ?>" class="btn btn-sm btn-light border" title="Download Statement">
                                        <i class="fa-solid fa-download"></i>
                                    </a>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
    <?php if ($result['total_pages'] > 1): ?>
        <div class="p-3 border-top d-flex justify-content-between align-items-center bg-white">
            <small class="text-muted">Showing page <?= $result['page'] ?> of <?= $result['total_pages'] ?> (<?= $result['total'] ?> students)</small>
            <div class="d-flex gap-1">
                <?php for ($p = 1; $p <= $result['total_pages']; $p++): ?>
                    <a href="<?= View::url('/admin/finance/accounts?' . http_build_query(array_merge($_GET, ['page' => $p]))) ?>" class="btn btn-sm <?= $p === $result['page'] ? 'btn-primary-green' : 'btn-light border' ?>"><?= $p ?></a>
                <?php endfor; ?>
            </div>
        </div>
    <?php endif; ?>
</div>
