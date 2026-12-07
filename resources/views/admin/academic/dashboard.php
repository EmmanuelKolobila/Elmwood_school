<?php
use App\Helpers\View;
use App\Models\AcademicResult;

$k = $analytics['kpis'];
?>
<div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center mb-4 gap-3">
    <div>
        <h2 class="h4 fw-bold mb-1" style="color: var(--eis-primary);">
            <i class="fa-solid fa-graduation-cap me-2"></i>Academic Management Dashboard
        </h2>
        <p class="text-muted small mb-0">Real-time overview of subjects, teacher assignments, result submissions, and report cards</p>
    </div>
    <div class="d-flex flex-wrap gap-2">
        <a href="<?= View::url('/admin/academic/approvals') ?>" class="btn btn-sm btn-primary-green">
            <i class="fa-solid fa-stamp me-1"></i> Approval Queue (<?= (int)$k['results_pending'] ?>)
        </a>
        <a href="<?= View::url('/admin/academic/report-cards') ?>" class="btn btn-sm btn-outline-green">
            <i class="fa-solid fa-file-invoice me-1"></i> Report Cards
        </a>
    </div>
</div>

<!-- Filters -->
<div class="card-modern p-3 mb-4">
    <form method="GET" action="<?= View::url('/admin/academic/dashboard') ?>" class="row g-2 align-items-end">
        <div class="col-6 col-md-2">
            <label class="form-label small fw-semibold mb-1">Academic Year</label>
            <select name="academic_year_id" class="form-select form-select-sm" onchange="this.form.submit()">
                <?php foreach ($years as $y): ?>
                    <option value="<?= (int)$y['id'] ?>" <?= (int)$y['id'] === $yearId ? 'selected' : '' ?>><?= View::e($y['name']) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-6 col-md-2">
            <label class="form-label small fw-semibold mb-1">Term</label>
            <select name="term_id" class="form-select form-select-sm" onchange="this.form.submit()">
                <?php foreach ($terms as $t): ?>
                    <option value="<?= (int)$t['id'] ?>" <?= (int)$t['id'] === $termId ? 'selected' : '' ?>><?= View::e($t['name']) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-6 col-md-2">
            <label class="form-label small fw-semibold mb-1">Department</label>
            <select name="department_id" class="form-select form-select-sm" onchange="this.form.submit()">
                <option value="">All Levels</option>
                <?php foreach ($departments as $d): ?>
                    <option value="<?= (int)$d['id'] ?>" <?= (int)($deptId ?? 0) === (int)$d['id'] ? 'selected' : '' ?>><?= View::e($d['name']) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-6 col-md-3">
            <label class="form-label small fw-semibold mb-1">Class</label>
            <select name="class_id" class="form-select form-select-sm" onchange="this.form.submit()">
                <option value="">All Classes</option>
                <?php foreach ($classes as $c): ?>
                    <option value="<?= (int)$c['id'] ?>" <?= (int)($classId ?? 0) === (int)$c['id'] ? 'selected' : '' ?>><?= View::e($c['name']) ?> (<?= View::e($c['nickname']) ?>)</option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-12 col-md-3 d-flex gap-2">
            <select name="subject_id" class="form-select form-select-sm">
                <option value="">All Subjects</option>
                <?php foreach ($subjects as $s): ?>
                    <option value="<?= (int)$s['id'] ?>" <?= (int)($subjectId ?? 0) === (int)$s['id'] ? 'selected' : '' ?>><?= View::e($s['name']) ?></option>
                <?php endforeach; ?>
            </select>
            <button type="submit" class="btn btn-sm btn-primary-green px-3">Filter</button>
        </div>
    </form>
</div>

<!-- KPI Cards Grid -->
<div class="row g-3 mb-4">
    <?php
        $cards = [
            ['label' => 'Active Subjects',      'val' => $k['active_subjects'],   'icon' => 'fa-book',             'bg' => 'var(--eis-primary-subtle)', 'color' => 'var(--eis-primary)'],
            ['label' => 'Active Classes',       'val' => $k['total_classes'],     'icon' => 'fa-school',           'bg' => 'var(--eis-accent-subtle)',  'color' => '#0b5d8f'],
            ['label' => 'Assigned Teachers',    'val' => $k['assigned_teachers'], 'icon' => 'fa-chalkboard-user',  'bg' => '#eef3e8',                   'color' => '#5d7936'],
            ['label' => 'Lead Teachers',        'val' => $k['lead_teachers'],     'icon' => 'fa-star',             'bg' => '#fef3c7',                   'color' => '#b45309'],
            ['label' => 'Enrolled Students',    'val' => $k['total_students'],    'icon' => 'fa-user-graduate',    'bg' => '#f0f9ff',                   'color' => '#0369a1'],
            ['label' => 'Results Submitted',    'val' => $k['results_submitted'], 'icon' => 'fa-paper-plane',      'bg' => '#e0f2fe',                   'color' => '#0284c7'],
            ['label' => 'Pending Review',       'val' => $k['results_pending'],   'icon' => 'fa-hourglass-half',   'bg' => '#fff7ed',                   'color' => '#c2410c'],
            ['label' => 'Results Approved',     'val' => $k['results_approved'],  'icon' => 'fa-circle-check',     'bg' => '#ecfdf5',                   'color' => '#047857'],
            ['label' => 'Reports Generated',    'val' => $k['report_cards_gen'],  'icon' => 'fa-file-invoice',     'bg' => '#f3f4f6',                   'color' => '#374151'],
            ['label' => 'Reports Published',    'val' => $k['report_cards_pub'],  'icon' => 'fa-cloud-arrow-up',   'bg' => '#ecfdf5',                   'color' => '#15803d'],
            ['label' => 'Entry Completion',     'val' => $k['completion_pct'] . '%', 'icon' => 'fa-chart-pie',     'bg' => 'var(--eis-primary-subtle)', 'color' => 'var(--eis-primary)'],
            ['label' => 'Pending Class/Subj',   'val' => count($analytics['outstanding_items']), 'icon' => 'fa-triangle-exclamation', 'bg' => '#fef2f2', 'color' => '#b91c1c'],
        ];
    ?>
    <?php foreach ($cards as $c): ?>
        <div class="col-6 col-sm-4 col-lg-2">
            <div class="card-modern p-3 h-100">
                <div class="d-flex justify-content-between align-items-start mb-2">
                    <span class="rounded-3 d-inline-flex align-items-center justify-content-center" style="width: 34px; height: 34px; background: <?= $c['bg'] ?>; color: <?= $c['color'] ?>;">
                        <i class="fa-solid <?= $c['icon'] ?>"></i>
                    </span>
                </div>
                <div class="fw-bold fs-4 text-dark mb-0"><?= View::e((string)$c['val']) ?></div>
                <small class="text-muted fw-medium d-block" style="font-size: 0.74rem;"><?= View::e($c['label']) ?></small>
            </div>
        </div>
    <?php endforeach; ?>
</div>

<!-- Charts Row -->
<div class="row g-4 mb-4">
    <div class="col-lg-6">
        <div class="card-modern p-4 h-100">
            <h6 class="fw-bold mb-3" style="color: var(--eis-primary);">Class Performance Comparison (Avg %)</h6>
            <canvas id="classPerfChart" height="170"></canvas>
        </div>
    </div>
    <div class="col-lg-6">
        <div class="card-modern p-4 h-100">
            <h6 class="fw-bold mb-3" style="color: var(--eis-primary);">Subject Performance Comparison (Avg %)</h6>
            <canvas id="subjectPerfChart" height="170"></canvas>
        </div>
    </div>
    <div class="col-lg-5">
        <div class="card-modern p-4 h-100">
            <h6 class="fw-bold mb-3" style="color: var(--eis-primary);">Grade Distribution</h6>
            <canvas id="gradeDistChart" height="190"></canvas>
        </div>
    </div>
    <div class="col-lg-7">
        <div class="card-modern p-4 h-100">
            <h6 class="fw-bold mb-3" style="color: var(--eis-primary);">Term Performance Trends &amp; Submission Progress</h6>
            <div class="mb-3">
                <div class="d-flex justify-content-between small mb-1">
                    <span class="text-muted fw-semibold">Class-Subject Result Submission Progress</span>
                    <strong style="color: var(--eis-primary);"><?= (int)$k['results_submitted'] ?> / <?= (int)$k['expected_pairs'] ?> (<?= $k['completion_pct'] ?>%)</strong>
                </div>
                <div class="progress rounded-pill" style="height: 10px;">
                    <div class="progress-bar" style="width: <?= min(100, (float)$k['completion_pct']) ?>%; background: var(--eis-primary);"></div>
                </div>
            </div>
            <canvas id="termTrendChart" height="145"></canvas>
        </div>
    </div>
</div>

<!-- Classes & Subjects with Outstanding Results -->
<div class="card-modern overflow-hidden">
    <div class="p-3 px-4 border-bottom bg-white d-flex justify-content-between align-items-center">
        <div>
            <h6 class="fw-bold mb-0 text-dark"><i class="fa-solid fa-list-check text-warning me-2"></i>Classes &amp; Subjects With Outstanding Results</h6>
            <small class="text-muted">Assignments not yet finalized &amp; approved for the selected term</small>
        </div>
        <a href="<?= View::url('/admin/academic/results') ?>" class="btn btn-sm btn-outline-green">Open Results Manager</a>
    </div>
    <div class="table-responsive">
        <table class="table table-modern">
            <thead>
                <tr>
                    <th>Class</th>
                    <th>Subject</th>
                    <th>Lead Teacher</th>
                    <th>Status</th>
                    <th class="text-end">Action</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($analytics['outstanding_items'])): ?>
                    <tr><td colspan="5" class="text-center py-4 text-success fw-semibold">All assigned class subjects have approved results for this term!</td></tr>
                <?php else: ?>
                    <?php foreach ($analytics['outstanding_items'] as $oi): ?>
                        <?php $stInfo = AcademicResult::STATUS_LABELS[$oi['workflow_status']] ?? ['label' => $oi['workflow_status'], 'badge' => 'bg-light text-muted border']; ?>
                        <tr>
                            <td><strong><?= View::e($oi['class_name']) ?></strong> <small class="text-muted">(<?= View::e($oi['class_nickname']) ?>)</small></td>
                            <td><span class="badge bg-light text-dark border font-monospace me-1"><?= View::e($oi['subject_code']) ?></span> <?= View::e($oi['subject_name']) ?></td>
                            <td><?= !empty($oi['lead_first']) ? View::e($oi['lead_first'] . ' ' . $oi['lead_last']) : '<span class="text-muted small">Unassigned</span>' ?></td>
                            <td><span class="badge <?= $stInfo['badge'] ?>"><?= View::e($stInfo['label']) ?></span></td>
                            <td class="text-end">
                                <a href="<?= View::url('/admin/academic/results?class_id=' . (int)$oi['class_id'] . '&subject_id=' . (int)$oi['subject_id'] . '&academic_year_id=' . $yearId . '&term_id=' . $termId) ?>" class="btn btn-sm btn-light border">Inspect</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const classPerf = <?= json_encode($analytics['class_performance']) ?>;
    const subjectPerf = <?= json_encode($analytics['subject_performance']) ?>;
    const gradeDist = <?= json_encode($analytics['grade_distribution']) ?>;
    const termTrends = <?= json_encode($analytics['term_trends']) ?>;

    if (document.getElementById('classPerfChart')) {
        new Chart(document.getElementById('classPerfChart'), {
            type: 'bar',
            data: {
                labels: classPerf.map(c => c.nickname || c.name),
                datasets: [{ label: 'Average %', data: classPerf.map(c => parseFloat(c.avg_score || 0)), backgroundColor: '#5d7936', borderRadius: 6 }]
            },
            options: { responsive: true, scales: { y: { beginAtZero: true, max: 100 } } }
        });
    }

    if (document.getElementById('subjectPerfChart')) {
        new Chart(document.getElementById('subjectPerfChart'), {
            type: 'bar',
            data: {
                labels: subjectPerf.map(s => s.code),
                datasets: [{ label: 'Average %', data: subjectPerf.map(s => parseFloat(s.avg_score || 0)), backgroundColor: '#69b3e7', borderRadius: 6 }]
            },
            options: { responsive: true, scales: { y: { beginAtZero: true, max: 100 } } }
        });
    }

    if (document.getElementById('gradeDistChart')) {
        new Chart(document.getElementById('gradeDistChart'), {
            type: 'doughnut',
            data: {
                labels: gradeDist.length ? gradeDist.map(g => 'Grade ' + g.grade) : ['No Results Yet'],
                datasets: [{
                    data: gradeDist.length ? gradeDist.map(g => parseInt(g.cnt)) : [1],
                    backgroundColor: gradeDist.length ? ['#5d7936', '#7ca146', '#a3d9f9', '#38bdf8', '#f59e0b', '#fb7185', '#ef4444'] : ['#e5e7eb']
                }]
            },
            options: { responsive: true }
        });
    }

    if (document.getElementById('termTrendChart')) {
        new Chart(document.getElementById('termTrendChart'), {
            type: 'line',
            data: {
                labels: termTrends.map(t => t.term_name),
                datasets: [{ label: 'School Avg %', data: termTrends.map(t => parseFloat(t.avg_score || 0)), borderColor: '#5d7936', backgroundColor: 'rgba(93,121,54,0.12)', fill: true, tension: 0.35 }]
            },
            options: { responsive: true, scales: { y: { beginAtZero: true, max: 100 } } }
        });
    }
});
</script>
