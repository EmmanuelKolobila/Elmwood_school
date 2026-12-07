<?php
use App\Helpers\View;
?>
<div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2 no-print">
    <div>
        <h3 class="h5 fw-bold mb-0" style="color: var(--eis-primary);">Official Report Card Preview</h3>
        <small class="text-muted">Review A4 formatting and dynamic assessment columns before publishing</small>
    </div>
    <div class="d-flex flex-wrap gap-2">
        <button onclick="window.print()" class="btn btn-sm btn-primary-green"><i class="fa-solid fa-print me-1"></i> Print A4</button>
        <a href="<?= View::url('/admin/academic/report-cards/pdf/' . (int)$reportCard['id']) ?>" class="btn btn-sm btn-outline-green"><i class="fa-solid fa-file-pdf me-1"></i> Download PDF</a>
        <?php if (empty($reportCard['is_approved'])): ?>
            <a href="<?= View::url('/admin/report-cards/approve/' . (int)$reportCard['id']) ?>" class="btn btn-sm btn-primary-green"><i class="fa-solid fa-check me-1"></i> Approve</a>
        <?php elseif (empty($reportCard['is_published'])): ?>
            <a href="<?= View::url('/admin/report-cards/publish/' . (int)$reportCard['id']) ?>" class="btn btn-sm btn-primary-green"><i class="fa-solid fa-cloud-arrow-up me-1"></i> Publish to Parent</a>
        <?php endif; ?>
        <a href="<?= View::url('/admin/academic/report-cards?class_id=' . (int)$reportCard['class_id']) ?>" class="btn btn-sm btn-light border">Back</a>
    </div>
</div>

<?php View::component('official_report_card', ['reportCard' => $reportCard, 'settings' => $settings]); ?>
