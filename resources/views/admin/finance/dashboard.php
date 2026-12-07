<?php
use App\Helpers\Money;
use App\Helpers\View;
?>
<div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">
    <div>
        <h3 class="fw-bold mb-1" style="color: var(--eis-primary);">
            <i class="fa-solid fa-chart-line me-2"></i>Finance &amp; Accounts Overview
        </h3>
        <p class="text-muted small mb-0">Real-time school financial position, student payment statuses, collections &amp; audit activity</p>
    </div>
    <div class="d-flex flex-wrap gap-2">
        <a href="<?= View::url('/admin/finance/record-payment') ?>" class="btn btn-primary-green btn-sm">
            <i class="fa-solid fa-hand-holding-dollar me-1"></i> Record Payment
        </a>
        <a href="<?= View::url('/admin/finance/verification') ?>" class="btn btn-outline-green btn-sm position-relative">
            <i class="fa-solid fa-file-shield me-1"></i> Verify Offline Payments
            <?php if ($stats['pending_verification_count'] > 0): ?>
                <span class="badge bg-danger ms-1"><?= (int)$stats['pending_verification_count'] ?></span>
            <?php endif; ?>
        </a>
        <a href="<?= View::url('/admin/finance/reports') ?>" class="btn btn-accent-blue btn-sm">
            <i class="fa-solid fa-file-export me-1"></i> Reports &amp; Exports
        </a>
    </div>
</div>

<!-- Filters Bar -->
<form method="GET" action="<?= View::url('/admin/finance') ?>" class="card-modern p-3 mb-4">
    <div class="row g-2 align-items-end">
        <div class="col-md-3 col-6">
            <label class="form-label small fw-semibold mb-1">Academic Year</label>
            <select name="academic_year_id" class="form-select form-select-sm">
                <?php foreach ($years as $y): ?>
                    <option value="<?= (int)$y['id'] ?>" <?= (int)$y['id'] === $yearId ? 'selected' : '' ?>><?= View::e($y['name']) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-3 col-6">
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
                <option value="">All Departments</option>
                <?php foreach ($departments as $d): ?>
                    <option value="<?= (int)$d['id'] ?>" <?= $deptId === (int)$d['id'] ? 'selected' : '' ?>><?= View::e($d['name']) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-2 col-6">
            <label class="form-label small fw-semibold mb-1">Class</label>
            <select name="class_id" class="form-select form-select-sm">
                <option value="">All Classes</option>
                <?php foreach ($classes as $c): ?>
                    <option value="<?= (int)$c['id'] ?>" <?= $classId === (int)$c['id'] ? 'selected' : '' ?>><?= View::e($c['name']) ?> (<?= View::e($c['nickname']) ?>)</option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-2 d-flex gap-2">
            <button type="submit" class="btn btn-primary-green btn-sm w-100"><i class="fa-solid fa-filter me-1"></i> Filter</button>
            <a href="<?= View::url('/admin/finance') ?>" class="btn btn-light border btn-sm">Reset</a>
        </div>
    </div>
</form>

<!-- Student Statistics (5 Cards) -->
<h6 class="text-uppercase text-muted fw-bold small mb-2" style="letter-spacing: 0.06em;">Student Payment Statistics</h6>
<div class="row g-3 mb-4">
    <div class="col-6 col-md-4 col-xl">
        <div class="card-modern p-3 h-100">
            <span class="text-muted small fw-semibold d-block">Total Students</span>
            <h3 class="fw-bold mb-0 mt-1" style="color: var(--eis-primary);"><?= (int)$stats['total_students'] ?></h3>
            <small class="text-muted">Active students in system</small>
        </div>
    </div>
    <div class="col-6 col-md-4 col-xl">
        <div class="card-modern p-3 h-100" style="border-left: 4px solid #16a34a;">
            <span class="text-muted small fw-semibold d-block">Fully Paid Students</span>
            <h3 class="fw-bold mb-0 mt-1 text-success"><?= (int)$stats['fully_paid_students'] ?></h3>
            <small class="text-muted">Confirmed payments &ge; due</small>
        </div>
    </div>
    <div class="col-6 col-md-4 col-xl">
        <div class="card-modern p-3 h-100" style="border-left: 4px solid #d97706;">
            <span class="text-muted small fw-semibold d-block">Partially Paid</span>
            <h3 class="fw-bold mb-0 mt-1 text-warning-emphasis"><?= (int)$stats['partially_paid_students'] ?></h3>
            <small class="text-muted">Balance remaining</small>
        </div>
    </div>
    <div class="col-6 col-md-6 col-xl">
        <div class="card-modern p-3 h-100" style="border-left: 4px solid #dc2626;">
            <span class="text-muted small fw-semibold d-block">Not Paid Students</span>
            <h3 class="fw-bold mb-0 mt-1 text-danger"><?= (int)$stats['not_paid_students'] ?></h3>
            <small class="text-muted">Zero confirmed payments</small>
        </div>
    </div>
    <div class="col-12 col-md-6 col-xl">
        <div class="card-modern p-3 h-100 bg-danger-subtle border-danger-subtle">
            <span class="text-danger small fw-semibold d-block">Overdue Fee Accounts</span>
            <h3 class="fw-bold mb-0 mt-1 text-danger"><?= (int)$stats['overdue_students'] ?></h3>
            <small class="text-danger-emphasis">Past payment deadline</small>
        </div>
    </div>
</div>

<!-- Financial Statistics (9 Cards + Collection Percentage) -->
<h6 class="text-uppercase text-muted fw-bold small mb-2" style="letter-spacing: 0.06em;">Financial Position (GHS / GH&#8373;)</h6>
<div class="row g-3 mb-4">
    <div class="col-6 col-lg-3">
        <div class="card-modern p-3 h-100">
            <span class="text-muted small fw-semibold d-block">Total Fees Expected</span>
            <h4 class="fw-bold mb-1 mt-1 text-dark"><?= Money::format($stats['total_fees_expected']) ?></h4>
            <div class="progress mt-2" style="height: 6px;">
                <div class="progress-bar" style="width: <?= min(100, $stats['collection_percentage']) ?>%; background: var(--eis-primary);"></div>
            </div>
            <small class="text-muted">Collection Rate: <strong><?= number_format($stats['collection_percentage'], 1) ?>%</strong></small>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="card-modern p-3 h-100">
            <span class="text-muted small fw-semibold d-block">Confirmed Payments Received</span>
            <h4 class="fw-bold mb-1 mt-1 text-success"><?= Money::format($stats['total_confirmed_received']) ?></h4>
            <small class="text-muted">Verified online &amp; approved offline</small>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="card-modern p-3 h-100">
            <span class="text-muted small fw-semibold d-block">Total Outstanding Fees</span>
            <h4 class="fw-bold mb-1 mt-1 text-danger"><?= Money::format($stats['total_outstanding']) ?></h4>
            <small class="text-muted">Remaining uncollected dues</small>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="card-modern p-3 h-100" style="background: var(--eis-accent-subtle);">
            <span class="text-muted small fw-semibold d-block">Fee Collection Percentage</span>
            <h4 class="fw-bold mb-1 mt-1" style="color: var(--eis-primary);"><?= number_format($stats['collection_percentage'], 1) ?>%</h4>
            <small class="text-muted">Confirmed vs Expected</small>
        </div>
    </div>

    <div class="col-6 col-md-4 col-lg-2">
        <div class="card-modern p-3 h-100">
            <span class="text-muted small fw-semibold d-block">Received Today</span>
            <h5 class="fw-bold mb-0 mt-1 text-success"><?= Money::format($stats['received_today']) ?></h5>
        </div>
    </div>
    <div class="col-6 col-md-4 col-lg-2">
        <div class="card-modern p-3 h-100">
            <span class="text-muted small fw-semibold d-block">Received This Month</span>
            <h5 class="fw-bold mb-0 mt-1 text-success"><?= Money::format($stats['received_this_month']) ?></h5>
        </div>
    </div>
    <div class="col-6 col-md-4 col-lg-2">
        <div class="card-modern p-3 h-100">
            <span class="text-muted small fw-semibold d-block">Pending Verification</span>
            <h5 class="fw-bold mb-0 mt-1 text-warning-emphasis"><?= (int)$stats['pending_verification_count'] ?></h5>
            <small class="text-muted"><?= Money::format($stats['pending_verification_amount']) ?></small>
        </div>
    </div>
    <div class="col-6 col-md-4 col-lg-2">
        <div class="card-modern p-3 h-100">
            <span class="text-muted small fw-semibold d-block">Failed Payments</span>
            <h5 class="fw-bold mb-0 mt-1 text-danger"><?= (int)$stats['failed_payments_count'] ?></h5>
            <small class="text-muted"><?= Money::format($stats['failed_payments_amount']) ?></small>
        </div>
    </div>
    <div class="col-6 col-md-4 col-lg-2">
        <div class="card-modern p-3 h-100">
            <span class="text-muted small fw-semibold d-block">Total Additional Fees</span>
            <h5 class="fw-bold mb-0 mt-1" style="color: var(--eis-primary);"><?= Money::format($stats['total_additional_fees']) ?></h5>
        </div>
    </div>
    <div class="col-6 col-md-4 col-lg-2">
        <div class="card-modern p-3 h-100">
            <span class="text-muted small fw-semibold d-block">Total Refunds</span>
            <h5 class="fw-bold mb-0 mt-1 text-dark"><?= Money::format($stats['total_refunds']) ?></h5>
        </div>
    </div>
</div>

<!-- Charts Row -->
<div class="row g-4 mb-4">
    <div class="col-lg-4">
        <div class="card-modern p-4 h-100">
            <h6 class="fw-bold mb-3" style="color: var(--eis-primary);">Payment Status Distribution</h6>
            <canvas id="statusDistChart" height="220"></canvas>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="card-modern p-4 h-100">
            <h6 class="fw-bold mb-3" style="color: var(--eis-primary);">Fees Collected by Term</h6>
            <canvas id="termCollectChart" height="220"></canvas>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="card-modern p-4 h-100">
            <h6 class="fw-bold mb-3" style="color: var(--eis-primary);">Payments by Method &amp; Year</h6>
            <canvas id="methodChart" height="220"></canvas>
            <div class="mt-3 pt-2 border-top small">
                <?php foreach ($stats['by_year'] as $by): ?>
                    <div class="d-flex justify-content-between">
                        <span class="text-muted"><?= View::e($by['year_name']) ?></span>
                        <strong><?= Money::format($by['collected']) ?></strong>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</div>

<!-- Recent Transactions & Recent Fee Activities -->
<div class="row g-4">
    <div class="col-lg-7">
        <div class="card-modern overflow-hidden h-100">
            <div class="p-3 px-4 border-bottom d-flex justify-content-between align-items-center bg-white">
                <h6 class="fw-bold mb-0" style="color: var(--eis-primary);">Recent Transactions</h6>
                <a href="<?= View::url('/admin/finance/transactions') ?>" class="btn btn-sm btn-outline-green">View All</a>
            </div>
            <div class="table-responsive">
                <table class="table table-modern">
                    <thead>
                        <tr>
                            <th>Reference &amp; Student</th>
                            <th>Fee</th>
                            <th>Method</th>
                            <th>Amount</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($stats['recent_transactions'])): ?>
                            <tr><td colspan="5" class="text-center py-4 text-muted">No transactions recorded yet.</td></tr>
                        <?php else: ?>
                            <?php foreach ($stats['recent_transactions'] as $tx): ?>
                                <tr>
                                    <td>
                                        <div class="fw-semibold"><?= View::e($tx['first_name'] . ' ' . $tx['last_name']) ?></div>
                                        <small class="text-muted font-monospace"><?= View::e($tx['receipt_number'] ?: $tx['transaction_ref']) ?></small>
                                    </td>
                                    <td><small><?= View::e($tx['fee_name'] ?? 'School Fee') ?></small></td>
                                    <td><small><?= View::e($tx['payment_method']) ?></small></td>
                                    <td class="fw-bold text-success"><?= Money::format($tx['amount']) ?></td>
                                    <td><?php View::component('finance_status_badge', ['status' => $tx['payment_status']]); ?></td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <div class="col-lg-5">
        <div class="card-modern overflow-hidden h-100">
            <div class="p-3 px-4 border-bottom d-flex justify-content-between align-items-center bg-white">
                <h6 class="fw-bold mb-0" style="color: var(--eis-primary);">Recent Fee Activities</h6>
                <a href="<?= View::url('/admin/finance/audit-logs') ?>" class="btn btn-sm btn-light border">Audit Trail</a>
            </div>
            <div class="p-3" style="max-height: 380px; overflow-y: auto;">
                <?php if (empty($stats['recent_activities'])): ?>
                    <p class="text-muted small text-center py-4 mb-0">No recent financial activities logged.</p>
                <?php else: ?>
                    <div class="d-flex flex-column gap-2">
                        <?php foreach ($stats['recent_activities'] as $act): ?>
                            <div class="p-2 px-3 rounded-3 border bg-light small">
                                <div class="d-flex justify-content-between">
                                    <strong class="text-dark"><?= View::e(ucwords(str_replace('_', ' ', $act['action']))) ?></strong>
                                    <span class="text-muted" style="font-size: 0.72rem;"><?= View::formatDateTime($act['created_at']) ?></span>
                                </div>
                                <div class="text-muted" style="font-size: 0.78rem;">
                                    By <?= View::e(trim(($act['first_name'] ?? 'System') . ' ' . ($act['last_name'] ?? ''))) ?>
                                    <?php if (!empty($act['student_first'])): ?>
                                        &bull; <?= View::e($act['student_first'] . ' ' . $act['student_last']) ?>
                                    <?php endif; ?>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    new Chart(document.getElementById('statusDistChart'), {
        type: 'doughnut',
        data: {
            labels: ['Fully Paid', 'Partially Paid', 'Not Paid', 'Overdue'],
            datasets: [{
                data: [
                    <?= (int)$stats['fully_paid_students'] ?>,
                    <?= (int)$stats['partially_paid_students'] ?>,
                    <?= (int)$stats['not_paid_students'] ?>,
                    <?= (int)$stats['overdue_students'] ?>
                ],
                backgroundColor: ['#5d7936', '#eab308', '#94a3b8', '#dc2626']
            }]
        },
        options: { plugins: { legend: { position: 'bottom' } } }
    });

    new Chart(document.getElementById('termCollectChart'), {
        type: 'bar',
        data: {
            labels: <?= json_encode(array_map(fn($r) => $r['term_name'], $stats['by_term'])) ?>,
            datasets: [{
                label: 'Collected (GH₵)',
                data: <?= json_encode(array_map(fn($r) => (float)$r['collected'], $stats['by_term'])) ?>,
                backgroundColor: '#5d7936',
                borderRadius: 6
            }]
        },
        options: { plugins: { legend: { display: false } }, scales: { y: { beginAtZero: true } } }
    });

    new Chart(document.getElementById('methodChart'), {
        type: 'pie',
        data: {
            labels: <?= json_encode(array_map(fn($r) => $r['payment_method'], $stats['by_method'])) ?>,
            datasets: [{
                data: <?= json_encode(array_map(fn($r) => (float)$r['total_amount'], $stats['by_method'])) ?>,
                backgroundColor: ['#5d7936', '#a3d9f9', '#0ea5e9', '#f59e0b']
            }]
        },
        options: { plugins: { legend: { position: 'bottom' } } }
    });
});
</script>
