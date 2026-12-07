<?php
/**
 * Shared Official Report Card Component
 * Dynamically renders assessment component columns, attendance, development comments, optional ranking & signatures
 */
use App\Helpers\View;

$tpl = $settings ?? ($reportCard['template'] ?? []);
$subjects = $reportCard['subjects'] ?? [];
$attTotal = (int)($reportCard['attendance_total'] ?? 0);
$attPresent = (int)($reportCard['attendance_present'] ?? 0);
$attAbsent = max(0, $attTotal - $attPresent);
$attRate = $attTotal > 0 ? round(($attPresent / $attTotal) * 100, 1) : null;

// Discover dynamic component columns from subject records
$dynamicComponents = [];
foreach ($subjects as $sb) {
    if (!empty($sb['components'])) {
        foreach ($sb['components'] as $cp) {
            $cName = $cp['component_name'];
            if (!isset($dynamicComponents[$cName])) {
                $dynamicComponents[$cName] = (float)$cp['weight_percentage'];
            }
        }
    }
}

$logoSrc = !empty($tpl['logo_path']) ? View::url($tpl['logo_path']) : View::url('/images/logo_polished.png');
?>
<style>
@media print {
    @page { size: A4; margin: 10mm; }
    .no-print, .admin-sidebar, .admin-header, .teacher-sidebar, .teacher-header, .parent-navbar, .child-switcher-bar, .parent-bottom-nav {
        display: none !important;
    }
    .admin-main, .teacher-main, .parent-main {
        margin: 0 !important;
        padding: 0 !important;
        max-width: 100% !important;
    }
    .official-rc-sheet {
        box-shadow: none !important;
        border: 2px solid #5d7936 !important;
        padding: 16px !important;
        margin: 0 !important;
    }
}
</style>

<div class="card border-0 shadow rounded-4 bg-white p-3 p-md-5 mb-4 official-rc-sheet" style="border: 2px solid var(--eis-primary) !important;">
    <!-- Report Card Header -->
    <div class="d-flex flex-column flex-md-row align-items-center justify-content-between gap-3 pb-3 mb-3 border-bottom" style="border-bottom: 2px double var(--eis-primary) !important;">
        <div class="d-flex align-items-center gap-3 text-center text-md-start flex-column flex-md-row">
            <img src="<?= View::e($logoSrc) ?>" alt="School Crest" style="width: 68px; height: 68px; object-fit: contain;" onerror="this.style.display='none';">
            <div>
                <h2 class="h4 fw-bold mb-0 text-uppercase" style="color: var(--eis-primary); letter-spacing: 0.04em;">
                    <?= View::e($tpl['school_name'] ?? 'Elmwood International School') ?>
                </h2>
                <div class="text-muted fst-italic small"><?= View::e($tpl['school_motto'] ?? '') ?></div>
                <small class="text-muted d-block">
                    <?= View::e($tpl['school_address'] ?? '') ?>
                    <?php if (!empty($tpl['school_phone'])): ?> &bull; <?= View::e($tpl['school_phone']) ?><?php endif; ?>
                    <?php if (!empty($tpl['school_email'])): ?> &bull; <?= View::e($tpl['school_email']) ?><?php endif; ?>
                </small>
            </div>
        </div>
        <?php if (!empty($tpl['show_student_photo']) && !empty($reportCard['photo'])): ?>
            <img src="<?= View::asset($reportCard['photo']) ?>" alt="Student Photo" class="rounded-3 border" style="width: 78px; height: 86px; object-fit: cover; border-color: var(--eis-primary) !important;">
        <?php endif; ?>
    </div>

    <!-- Banner Title -->
    <div class="text-center p-2 mb-3 text-white fw-bold rounded-2 text-uppercase" style="background: var(--eis-primary); font-size: 0.92rem; letter-spacing: 0.05em;">
        <?= View::e($tpl['report_title'] ?? 'OFFICIAL TERM ACADEMIC REPORT CARD') ?> &bull;
        <?= View::e($reportCard['year_name']) ?> &bull; <?= View::e($reportCard['term_name']) ?>
    </div>

    <!-- Student Information Grid (Mobile & Print friendly) -->
    <div class="p-3 rounded-3 border mb-3" style="background: #fafaea; font-size: 0.85rem;">
        <div class="row g-2">
            <div class="col-6 col-md-4">
                <span class="text-muted d-block" style="font-size: 0.72rem;">STUDENT FULL NAME</span>
                <strong class="text-dark"><?= View::e($reportCard['first_name'] . ' ' . ($reportCard['middle_name'] ? $reportCard['middle_name'] . ' ' : '') . $reportCard['last_name']) ?></strong>
            </div>
            <div class="col-6 col-md-4">
                <span class="text-muted d-block" style="font-size: 0.72rem;">STUDENT ID</span>
                <strong class="font-monospace text-dark"><?= View::e($reportCard['student_code']) ?></strong>
            </div>
            <div class="col-6 col-md-4">
                <span class="text-muted d-block" style="font-size: 0.72rem;">CLASS / SECTION</span>
                <strong class="text-dark"><?= View::e($reportCard['class_name']) ?> (<?= View::e($reportCard['class_nickname'] ?: 'Class') ?>)</strong>
            </div>
            <div class="col-6 col-md-4">
                <span class="text-muted d-block" style="font-size: 0.72rem;">CLASS / LEAD TEACHER</span>
                <strong class="text-dark"><?= View::e($reportCard['class_teacher_name'] ?? 'Assigned Teacher') ?></strong>
            </div>
            <div class="col-6 col-md-4">
                <span class="text-muted d-block" style="font-size: 0.72rem;">DEPARTMENT</span>
                <strong class="text-dark"><?= View::e($reportCard['department_name']) ?></strong>
            </div>
            <?php if (!empty($tpl['show_dob']) && !empty($reportCard['date_of_birth'])): ?>
                <div class="col-6 col-md-4">
                    <span class="text-muted d-block" style="font-size: 0.72rem;">DATE OF BIRTH</span>
                    <strong class="text-dark"><?= date('d M Y', strtotime($reportCard['date_of_birth'])) ?></strong>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- General Performance Summary Strip -->
    <div class="row g-2 text-center p-2 rounded-3 mb-3" style="background: #ffffff; border: 1.5px solid var(--eis-primary);">
        <div class="col-4 col-md">
            <span class="text-muted d-block fw-bold" style="font-size: 0.68rem;">TOTAL SCORE</span>
            <div class="fw-bold fs-6 text-dark"><?= number_format((float)($reportCard['total_score'] ?? 0), 1) ?></div>
        </div>
        <div class="col-4 col-md">
            <span class="d-block fw-bold" style="font-size: 0.68rem; color: var(--eis-primary);">AVERAGE</span>
            <div class="fw-bold fs-6" style="color: var(--eis-primary);"><?= number_format((float)($reportCard['average_score'] ?? 0), 2) ?>%</div>
        </div>
        <div class="col-4 col-md">
            <span class="text-muted d-block fw-bold" style="font-size: 0.68rem;">SUBJECTS</span>
            <div class="fw-bold fs-6 text-dark"><?= (int)($reportCard['subjects_count'] ?: count($subjects)) ?></div>
        </div>
        <div class="col-4 col-md">
            <span class="text-muted d-block fw-bold" style="font-size: 0.68rem;">OVERALL GRADE</span>
            <div class="fw-bold fs-6 text-success"><?= View::e($reportCard['overall_grade'] ?: '-') ?></div>
        </div>
        <?php if (!empty($tpl['show_class_position'])): ?>
            <div class="col-4 col-md">
                <span class="text-muted d-block fw-bold" style="font-size: 0.68rem;">CLASS POSITION</span>
                <div class="fw-bold fs-6 text-dark">
                    <?= !empty($reportCard['class_position']) ? ($reportCard['class_position'] . ' / ' . ($reportCard['class_total_students'] ?? '-')) : 'N/A' ?>
                </div>
            </div>
        <?php endif; ?>
        <?php if (!empty($tpl['show_attendance'])): ?>
            <div class="col-4 col-md">
                <span class="text-muted d-block fw-bold" style="font-size: 0.68rem;">ATTENDANCE</span>
                <?php if ($attTotal > 0): ?>
                    <div class="fw-bold small text-dark"><?= $attPresent ?>/<?= $attTotal ?> (<?= $attRate ?>%)</div>
                <?php else: ?>
                    <div class="small text-muted">Unavailable</div>
                <?php endif; ?>
            </div>
        <?php endif; ?>
    </div>

    <!-- Dynamic Subject Performance Table -->
    <div class="table-responsive mb-3">
        <table class="table table-bordered align-middle mb-0" style="font-size: 0.84rem;">
            <thead>
                <tr class="text-white" style="background: var(--eis-primary);">
                    <th>Subject</th>
                    <?php if (!empty($dynamicComponents)): ?>
                        <?php foreach ($dynamicComponents as $cName => $cWeight): ?>
                            <th class="text-center"><?= View::e($cName) ?><br><small class="opacity-75">(<?= (float)$cWeight ?>%)</small></th>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <th class="text-center">Coursework</th>
                        <th class="text-center">Examination</th>
                    <?php endif; ?>
                    <th class="text-center">Total %</th>
                    <th class="text-center">Grade</th>
                    <th>Subject Remark</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($subjects as $sb): ?>
                    <?php
                        $cMap = [];
                        foreach ($sb['components'] ?? [] as $cp) {
                            $cMap[$cp['component_name']] = $cp['weighted_score'];
                        }
                    ?>
                    <tr>
                        <td class="fw-semibold text-dark"><?= View::e($sb['subject_name']) ?></td>
                        <?php if (!empty($dynamicComponents)): ?>
                            <?php foreach ($dynamicComponents as $cName => $cWeight): ?>
                                <td class="text-center"><?= isset($cMap[$cName]) ? number_format((float)$cMap[$cName], 1) : '-' ?></td>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <td class="text-center"><?= number_format((float)($sb['assessment_marks'] ?? 0), 1) ?></td>
                            <td class="text-center"><?= number_format((float)($sb['exam_marks'] ?? 0), 1) ?></td>
                        <?php endif; ?>
                        <td class="text-center fw-bold" style="color: var(--eis-primary);"><?= number_format((float)$sb['total_marks'], 1) ?>%</td>
                        <td class="text-center"><span class="badge-brand"><?= View::e($sb['grade']) ?></span></td>
                        <td><small class="text-muted"><?= View::e($sb['teacher_remarks'] ?: '-') ?></small></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <!-- Attendance & Development Observations -->
    <?php if (!empty($tpl['show_attendance']) || !empty($tpl['show_conduct_attitude'])): ?>
        <div class="row g-2 mb-3 small">
            <?php if (!empty($tpl['show_attendance'])): ?>
                <div class="col-md-6">
                    <div class="p-2 px-3 rounded-3 border bg-light h-100">
                        <strong style="color: var(--eis-primary);">Attendance Summary:</strong>
                        <?php if ($attTotal > 0): ?>
                            Total School Days: <strong><?= $attTotal ?></strong> &bull;
                            Present: <strong class="text-success"><?= $attPresent ?></strong> &bull;
                            Absent: <strong class="text-danger"><?= $attAbsent ?></strong> (<?= $attRate ?>%)
                        <?php else: ?>
                            <span class="text-muted">Attendance register not yet recorded for this period.</span>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endif; ?>
            <?php if (!empty($tpl['show_conduct_attitude'])): ?>
                <div class="col-md-6">
                    <div class="p-2 px-3 rounded-3 border bg-light h-100">
                        <strong style="color: var(--eis-primary);">Conduct:</strong> <?= View::e($reportCard['conduct'] ?: 'Good') ?> &bull;
                        <strong style="color: var(--eis-primary);">Attitude:</strong> <?= View::e($reportCard['attitude'] ?: 'Positive') ?>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    <?php endif; ?>

    <!-- Teacher & Headteacher Comments -->
    <div class="p-3 rounded-3 border mb-4" style="background: #fafaea; font-size: 0.85rem;">
        <?php if (!empty($tpl['show_teacher_comments'])): ?>
            <div class="mb-2">
                <strong style="color: var(--eis-primary);">Class / Lead Teacher's Comment:</strong>
                <div class="text-dark"><?= View::e($reportCard['teacher_comments'] ?: 'Consistent progress demonstrated this term.') ?></div>
            </div>
        <?php endif; ?>
        <?php if (!empty($tpl['show_strengths_improvements']) && (!empty($reportCard['strengths']) || !empty($reportCard['areas_requiring_improvement']))): ?>
            <div class="row g-2 mb-2">
                <?php if (!empty($reportCard['strengths'])): ?>
                    <div class="col-md-6"><strong class="text-success">Strengths:</strong> <?= View::e($reportCard['strengths']) ?></div>
                <?php endif; ?>
                <?php if (!empty($reportCard['areas_requiring_improvement'])): ?>
                    <div class="col-md-6"><strong class="text-warning-emphasis">Areas to Improve:</strong> <?= View::e($reportCard['areas_requiring_improvement']) ?></div>
                <?php endif; ?>
            </div>
        <?php endif; ?>
        <?php if (!empty($tpl['show_participation']) && !empty($reportCard['participation'])): ?>
            <div class="mb-2"><strong style="color: var(--eis-primary);">Participation:</strong> <?= View::e($reportCard['participation']) ?></div>
        <?php endif; ?>
        <?php if (!empty($tpl['show_recommendations']) && !empty($reportCard['recommendations'])): ?>
            <div class="mb-2"><strong style="color: var(--eis-primary);">Recommendations:</strong> <?= View::e($reportCard['recommendations']) ?></div>
        <?php endif; ?>
        <?php if (!empty($tpl['show_headteacher_comments'])): ?>
            <div class="pt-2 border-top">
                <strong style="color: var(--eis-primary);">Headteacher's Comment:</strong>
                <span class="text-dark"><?= View::e($reportCard['head_teacher_comments'] ?: 'Approved. Keep striving for excellence.') ?></span>
            </div>
        <?php endif; ?>
        <?php if (!empty($tpl['show_promotion_status']) && !empty($reportCard['promotion_status'])): ?>
            <div class="mt-2"><strong style="color: var(--eis-primary);">Progression Status:</strong> <span class="badge-brand"><?= View::e($reportCard['promotion_status']) ?></span></div>
        <?php endif; ?>
    </div>

    <!-- Signatures & Official School Stamp -->
    <div class="row g-3 align-items-end pt-3 border-top text-center">
        <div class="col-4">
            <div class="border-bottom mb-1 mx-auto" style="height: 30px; max-width: 180px;"></div>
            <div class="fw-bold small text-dark"><?= View::e($tpl['teacher_signature_label'] ?? 'Class Teacher Signature') ?></div>
            <small class="text-muted"><?= View::e($reportCard['class_teacher_name'] ?? '') ?></small>
        </div>
        <div class="col-4">
            <div class="border-bottom mb-1 mx-auto" style="height: 30px; max-width: 180px;"></div>
            <div class="fw-bold small text-dark"><?= View::e($tpl['headteacher_signature_label'] ?? 'Headteacher Signature') ?></div>
            <small class="text-muted"><?= View::e($tpl['headteacher_name'] ?? 'Principal') ?></small>
        </div>
        <div class="col-4">
            <div class="p-2 rounded-3 border mx-auto" style="max-width: 170px; border-color: var(--eis-primary) !important; background: #fafaea;">
                <div class="fw-bold small" style="color: var(--eis-primary);">OFFICIAL STAMP</div>
                <small class="text-muted">Issued: <?= View::formatDate($reportCard['issued_date'] ?? date('Y-m-d')) ?></small>
            </div>
        </div>
    </div>

    <?php if (!empty($tpl['footer_note'])): ?>
        <div class="text-center text-muted mt-3 pt-2 border-top" style="font-size: 0.72rem;">
            <?= View::e($tpl['footer_note']) ?>
        </div>
    <?php endif; ?>
</div>
