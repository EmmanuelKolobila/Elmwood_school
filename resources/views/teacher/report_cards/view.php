<?php
use App\Helpers\View;
use App\Models\ReportCardSetting;

$settings = $settings ?? ($reportCard['template'] ?? ReportCardSetting::get());
?>
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3 no-print">
    <div>
        <h4 class="fw-bold mb-1" style="color:#5d7936;">
            <i class="fa-solid fa-file-lines me-2"></i>Official Report Card Preview
        </h4>
        <small class="text-muted">
            <?= View::e(($reportCard['first_name'] ?? '') . ' ' . ($reportCard['last_name'] ?? '')) ?>
            &bull; <?= View::e($reportCard['term_name'] ?? '') ?> (<?= View::e($reportCard['year_name'] ?? '') ?>)
        </small>
    </div>
    <div class="d-flex flex-wrap gap-2">
        <a href="<?= View::url('/teacher/report-cards/pdf/' . (int)$reportCard['id']) ?>" class="btn btn-sm text-white fw-semibold" style="background:#5d7936;">
            <i class="fa-solid fa-file-pdf me-1"></i> Download A4 PDF
        </a>
        <button type="button" onclick="window.print()" class="btn btn-sm btn-outline-secondary">
            <i class="fa-solid fa-print me-1"></i> Print
        </button>
        <a href="<?= View::url('/teacher/report-cards?class_id=' . (int)($reportCard['class_id'] ?? 0)) ?>" class="btn btn-sm btn-outline-dark">
            <i class="fa-solid fa-arrow-left me-1"></i> Back
        </a>
    </div>
</div>

<?php View::component('official_report_card', [
    'reportCard' => $reportCard,
    'settings'   => $settings,
]); ?>

<style>
@media print {
    .no-print, .sidebar, nav, header { display: none !important; }
    body { background: #ffffff !important; }
}
</style>
