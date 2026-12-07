<?php
use App\Helpers\Money;
use App\Helpers\View;

$s = $report['summary'];
$qs = http_build_query($filters);
?>
<div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">
    <div>
        <h3 class="fw-bold mb-1" style="color: var(--eis-primary);">
            <i class="fa-solid fa-file-excel me-2"></i>Financial Reports &amp; Analytics
        </h3>
        <p class="text-muted small mb-0">Live database reports across years, terms, classes, departments, additional fees, income, expenses &amp; collections</p>
    </div>
    <div class="d-flex flex-wrap gap-2">
        <a href="<?= View::url('/admin/finance/reports/export?format=excel&' . $qs) ?>" class="btn btn-primary-green btn-sm"><i class="fa-solid fa-file-excel me-1"></i> Export Excel</a>
        <a href="<?= View::url('/admin/finance/reports/export?format=pdf&' . $qs) ?>" target="_blank" class="btn btn-outline-green btn-sm"><i class="fa-solid fa-file-pdf me-1"></i> Printable PDF</a>
        <button onclick="window.print()" class="btn btn-light border btn-sm"><i class="fa-solid fa-print me-1"></i> Print</button>
    </div>
</div>

<!-- Filters -->
<form method="GET" action="<?= View::url('/admin/finance/reports') ?>" class="card-modern p-3 mb-4 d-print-none">
    <div class="row g-2 align-items-end">
        <div class="col-md-2 col-6">
            <label class="form-label small fw-semibold mb-1">Academic Year</label>
            <select name="academic_year_id" class="form-select form-select-sm">
                <?php foreach ($years as $y): ?><option value="<?= (int)$y['id'] ?>" <?= (int)$filters['academic_year_id'] === (int)$y['id'] ? 'selected' : '' ?>><?= View::e($y['name']) ?></option><?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-2 col-6">
            <label class="form-label small fw-semibold mb-1">Term</label>
            <select name="term_id" class="form-select form-select-sm">
                <?php foreach ($terms as $t): ?><option value="<?= (int)$t['id'] ?>" <?= (int)$filters['term_id'] === (int)$t['id'] ? 'selected' : '' ?>><?= View::e($t['name']) ?></option><?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-2 col-6">
            <label class="form-label small fw-semibold mb-1">Department</label>
            <select name="department_id" class="form-select form-select-sm">
                <option value="">All</option>
                <?php foreach ($departments as $d): ?><option value="<?= (int)$d['id'] ?>" <?= $filters['department_id'] == $d['id'] ? 'selected' : '' ?>><?= View::e($d['name']) ?></option><?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-2 col-6">
            <label class="form-label small fw-semibold mb-1">From</label>
            <input type="date" name="date_from" value="<?= View::e($filters['date_from']) ?>" class="form-control form-control-sm">
        </div>
        <div class="col-md-2 col-6">
            <label class="form-label small fw-semibold mb-1">To</label>
            <input type="date" name="date_to" value="<?= View::e($filters['date_to']) ?>" class="form-control form-control-sm">
        </div>
        <div class="col-md-2 col-6">
            <button type="submit" class="btn btn-primary-green btn-sm w-100">Generate</button>
        </div>
    </div>
</form>

<!-- Executive Financial Summary -->
<div class="row g-3 mb-4">
    <div class="col-6 col-md-3"><div class="card-modern p-3"><small class="text-muted d-block">Total Fees Expected</small><h5 class="fw-bold mb-0"><?= Money::format($s['total_fees_expected']) ?></h5></div></div>
    <div class="col-6 col-md-3"><div class="card-modern p-3"><small class="text-muted d-block">Total Fees Collected</small><h5 class="fw-bold text-success mb-0"><?= Money::format($s['total_confirmed_received']) ?></h5></div></div>
    <div class="col-6 col-md-3"><div class="card-modern p-3"><small class="text-muted d-block">Total Outstanding</small><h5 class="fw-bold text-danger mb-0"><?= Money::format($s['total_outstanding']) ?></h5></div></div>
    <div class="col-6 col-md-3"><div class="card-modern p-3"><small class="text-muted d-block">Net Income - Expenses</small><h5 class="fw-bold mb-0" style="color: var(--eis-primary);"><?= Money::format($report['net_position']) ?></h5></div></div>
</div>

<!-- Breakdown Tables -->
<div class="row g-4 mb-4">
    <div class="col-lg-6">
        <div class="card-modern overflow-hidden h-100">
            <div class="p-3 px-4 border-bottom bg-white"><h6 class="fw-bold mb-0" style="color: var(--eis-primary);">Fees Collected by Class</h6></div>
            <div class="table-responsive">
                <table class="table table-modern">
                    <thead><tr><th>Class</th><th>Expected</th><th>Collected</th><th>Outstanding</th></tr></thead>
                    <tbody>
                        <?php foreach ($report['by_class'] as $r): ?>
                            <tr>
                                <td><strong><?= View::e($r['label']) ?></strong></td>
                                <td><?= Money::format($r['expected']) ?></td>
                                <td class="text-success fw-semibold"><?= Money::format($r['collected']) ?></td>
                                <td class="text-danger"><?= Money::format($r['outstanding']) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <div class="col-lg-6">
        <div class="card-modern overflow-hidden h-100">
            <div class="p-3 px-4 border-bottom bg-white"><h6 class="fw-bold mb-0" style="color: var(--eis-primary);">Fees Collected by Department &amp; Term</h6></div>
            <div class="table-responsive">
                <table class="table table-modern">
                    <thead><tr><th>Department / Term</th><th>Expected</th><th>Collected</th><th>Outstanding</th></tr></thead>
                    <tbody>
                        <?php foreach ($report['by_department'] as $r): ?>
                            <tr>
                                <td><strong><?= View::e($r['label']) ?></strong></td>
                                <td><?= Money::format($r['expected']) ?></td>
                                <td class="text-success fw-semibold"><?= Money::format($r['collected']) ?></td>
                                <td class="text-danger"><?= Money::format($r['outstanding']) ?></td>
                            </tr>
                        <?php endforeach; ?>
                        <?php foreach ($report['by_term'] as $r): ?>
                            <tr class="table-light">
                                <td><em><?= View::e($r['label']) ?></em></td>
                                <td><?= Money::format($r['expected']) ?></td>
                                <td class="text-success fw-semibold"><?= Money::format($r['collected']) ?></td>
                                <td class="text-danger"><?= Money::format($r['outstanding']) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Additional Fees & Examination Fees Report + Period Collections -->
<div class="row g-4 mb-4">
    <div class="col-lg-6">
        <div class="card-modern overflow-hidden h-100">
            <div class="p-3 px-4 border-bottom bg-white"><h6 class="fw-bold mb-0" style="color: var(--eis-primary);">Additional &amp; Examination Fees Report</h6></div>
            <div class="table-responsive">
                <table class="table table-modern">
                    <thead><tr><th>Fee Name</th><th>Category</th><th>Expected</th><th>Collected</th><th>Outstanding</th></tr></thead>
                    <tbody>
                        <?php if (empty($report['additional_report'])): ?>
                            <tr><td colspan="5" class="text-center py-3 text-muted">No additional fees configured.</td></tr>
                        <?php else: ?>
                            <?php foreach ($report['additional_report'] as $ar): ?>
                                <tr>
                                    <td><strong><?= View::e($ar['fee_name']) ?></strong></td>
                                    <td><span class="badge-accent"><?= View::e($ar['fee_category']) ?></span></td>
                                    <td><?= Money::format($ar['expected']) ?></td>
                                    <td class="text-success"><?= Money::format($ar['collected']) ?></td>
                                    <td class="text-danger"><?= Money::format($ar['outstanding']) ?></td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <div class="col-lg-6">
        <div class="card-modern overflow-hidden h-100">
            <div class="p-3 px-4 border-bottom bg-white"><h6 class="fw-bold mb-0" style="color: var(--eis-primary);">Daily, Weekly &amp; Monthly Collections</h6></div>
            <div class="table-responsive">
                <table class="table table-modern">
                    <thead><tr><th>Period</th><th>Transactions</th><th class="text-end">Total Collected</th></tr></thead>
                    <tbody>
                        <?php foreach (array_slice($report['daily_collections'], 0, 5) as $dc): ?>
                            <tr><td>Daily: <?= View::formatDate($dc['period_label']) ?></td><td><?= (int)$dc['tx_count'] ?></td><td class="text-end fw-bold text-success"><?= Money::format($dc['total_amount']) ?></td></tr>
                        <?php endforeach; ?>
                        <?php foreach (array_slice($report['weekly_collections'], 0, 4) as $wc): ?>
                            <tr class="table-light"><td>Weekly: <?= View::e($wc['period_label']) ?></td><td><?= (int)$wc['tx_count'] ?></td><td class="text-end fw-bold"><?= Money::format($wc['total_amount']) ?></td></tr>
                        <?php endforeach; ?>
                        <?php foreach (array_slice($report['monthly_collections'], 0, 4) as $mc): ?>
                            <tr><td>Monthly: <?= View::e($mc['period_label']) ?></td><td><?= (int)$mc['tx_count'] ?></td><td class="text-end fw-bold" style="color: var(--eis-primary);"><?= Money::format($mc['total_amount']) ?></td></tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
