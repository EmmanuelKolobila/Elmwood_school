<?php
use App\Helpers\View;
?>
<div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-4">
    <div>
        <h2 class="h4 fw-bold mb-1" style="color: var(--eis-primary);">
            <i class="fa-solid fa-folder-open me-2"></i>Student Academic Records
        </h2>
        <p class="text-muted small mb-0">
            Access academic performance, attendance logs, and term reports within your
            <span class="badge bg-success-subtle text-success border border-success-subtle"><?= View::e($roleLabel ?? 'Teacher') ?></span> scope
        </p>
    </div>
</div>

<!-- Filter Bar -->
<div class="card border-0 shadow-sm rounded-4 mb-4">
    <div class="card-body p-3">
        <form method="GET" action="<?= View::url('/teacher/students') ?>" class="row g-2 align-items-center">
            <div class="col-md-5">
                <div class="input-group input-group-sm">
                    <span class="input-group-text bg-white border-end-0 text-muted"><i class="fa-solid fa-magnifying-glass"></i></span>
                    <input type="text" name="search" class="form-control border-start-0" placeholder="Search by student name or EIS ID..." value="<?= View::e($search ?? '') ?>">
                </div>
            </div>
            <div class="col-md-4">
                <select name="class_id" class="form-select form-select-sm" onchange="this.form.submit()">
                    <option value="0">All Classes in My Scope (<?= count($scopedClasses ?? []) ?>)</option>
                    <?php foreach ($scopedClasses ?? [] as $sc): ?>
                        <option value="<?= (int)$sc['id'] ?>" <?= ((int)($classFilter ?? 0) === (int)$sc['id']) ? 'selected' : '' ?>>
                            <?= View::e($sc['name']) ?><?= !empty($sc['nickname']) ? ' (' . View::e($sc['nickname']) . ')' : '' ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-3 d-flex gap-2">
                <button type="submit" class="btn btn-sm btn-primary-eis flex-fill">
                    <i class="fa-solid fa-filter me-1"></i> Filter
                </button>
                <a href="<?= View::url('/teacher/students') ?>" class="btn btn-sm btn-light border">Reset</a>
            </div>
        </form>
    </div>
</div>

<!-- Scoped Students Academic Table -->
<div class="card border-0 shadow-sm rounded-4">
    <div class="card-header bg-white border-0 py-3 px-4 d-flex justify-content-between align-items-center">
        <h5 class="fw-bold mb-0" style="color: var(--eis-primary);">
            Student Roster <span class="badge bg-light text-dark border ms-2"><?= count($students ?? []) ?></span>
        </h5>
    </div>
    <div class="card-body p-0">
        <?php if (empty($students)): ?>
            <div class="text-center py-5">
                <i class="fa-solid fa-user-graduate text-muted fa-3x mb-3 opacity-50"></i>
                <p class="text-muted mb-0">No active students match your current filter within your scope.</p>
            </div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light" style="font-size: 0.78rem; text-transform: uppercase;">
                        <tr>
                            <th class="ps-4">Student</th>
                            <th>Class &amp; Dept</th>
                            <th>Attendance</th>
                            <th>Exam Avg</th>
                            <th>Term Report</th>
                            <th class="text-end pe-4">Academic File</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($students as $st):
                            $totalDays = (int)($st['total_attendance_days'] ?? 0);
                            $presentDays = (int)($st['present_days'] ?? 0);
                            $attPct = $totalDays > 0 ? round(($presentDays / $totalDays) * 100) : null;
                        ?>
                            <tr>
                                <td class="ps-4">
                                    <div class="d-flex align-items-center gap-2">
                                        <?php if (!empty($st['photo'])): ?>
                                            <img src="<?= View::asset($st['photo']) ?>" alt="" style="width: 36px; height: 36px; border-radius: 50%; object-fit: cover; border: 1px solid #dee2e6;">
                                        <?php else: ?>
                                            <div style="width: 36px; height: 36px; border-radius: 50%; background: var(--eis-primary-subtle); color: var(--eis-primary); display: flex; align-items: center; justify-content: center; font-weight: 700; font-size: 0.85rem;">
                                                <?= strtoupper(substr($st['first_name'] ?? 'S', 0, 1)) ?>
                                            </div>
                                        <?php endif; ?>
                                        <div>
                                            <div class="fw-semibold text-dark"><?= View::e(($st['first_name'] ?? '') . ' ' . ($st['last_name'] ?? '')) ?></div>
                                            <small class="text-muted"><?= View::e($st['student_id'] ?? '') ?></small>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <div class="fw-semibold small text-dark"><?= View::e($st['class_name'] ?? '') ?></div>
                                    <small class="text-muted"><?= View::e($st['department_name'] ?? '') ?></small>
                                </td>
                                <td>
                                    <?php if ($attPct !== null): ?>
                                        <span class="fw-semibold small <?= $attPct >= 85 ? 'text-success' : 'text-warning' ?>"><?= $attPct ?>%</span>
                                        <small class="text-muted d-block" style="font-size: 0.72rem;"><?= $presentDays ?>/<?= $totalDays ?> days</small>
                                    <?php else: ?>
                                        <span class="text-muted small">No logs</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php if ($st['avg_score_pct'] !== null): ?>
                                        <span class="badge bg-primary-subtle text-primary border border-primary-subtle"><?= View::e((string)$st['avg_score_pct']) ?>%</span>
                                        <small class="text-muted d-block" style="font-size: 0.72rem;"><?= (int)($st['exams_count'] ?? 0) ?> graded</small>
                                    <?php else: ?>
                                        <span class="text-muted small">No marks</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php if (!empty($st['term_report_id'])): ?>
                                        <?php if (!empty($st['term_report_approved'])): ?>
                                            <span class="badge bg-success-subtle text-success border border-success-subtle"><i class="fa-solid fa-check me-1"></i>Approved</span>
                                        <?php else: ?>
                                            <span class="badge bg-warning-subtle text-dark border border-warning-subtle"><i class="fa-solid fa-clock me-1"></i>Draft</span>
                                        <?php endif; ?>
                                    <?php else: ?>
                                        <span class="badge bg-light text-muted border">Pending</span>
                                    <?php endif; ?>
                                </td>
                                <td class="text-end pe-4">
                                    <a href="<?= View::url('/teacher/students/view/' . (int)$st['id']) ?>" class="btn btn-sm btn-primary-eis py-1 px-2" style="font-size: 0.78rem;">
                                        <i class="fa-solid fa-file-lines me-1"></i> View Record
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</div>
