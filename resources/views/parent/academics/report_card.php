<?php
use App\Helpers\View;
?>
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4 no-print">
    <div>
        <h3 class="fw-bold mb-1" style="color: #5d7936;">
            <i class="fa-solid fa-graduation-cap me-2"></i>Academic Reports &amp; Official Report Cards
        </h3>
        <p class="text-muted small mb-0">
            Verified &amp; published official term performance reports for
            <strong><?= View::e($activeChild['first_name'] . ' ' . $activeChild['last_name']) ?></strong>
            (<?= View::e($activeChild['class_nickname'] ?: ($activeChild['class_name'] ?? 'Assigned Class')) ?>)
        </p>
    </div>

    <?php if (!empty($activeReportCard)): ?>
        <div class="d-flex flex-wrap gap-2">
            <a href="<?= View::url('/parent/academics/report-card/pdf/' . (int)$activeReportCard['id'] . '?child_id=' . (int)$activeChild['id']) ?>"
               class="btn btn-sm text-white fw-semibold shadow-sm" style="background: #5d7936; border-radius: 10px;">
                <i class="fa-solid fa-file-pdf me-1"></i> Download Official PDF
            </a>
            <button type="button" onclick="window.print()" class="btn btn-sm btn-outline-secondary fw-semibold shadow-sm" style="border-radius: 10px;">
                <i class="fa-solid fa-print me-1"></i> Print
            </button>
        </div>
    <?php endif; ?>
</div>

<?php if (!empty($children) && count($children) > 1): ?>
    <div class="d-flex flex-wrap gap-2 mb-3 no-print">
        <?php foreach ($children as $ch):
            $isAct = (int)$ch['id'] === (int)$activeChild['id'];
        ?>
            <a href="<?= View::url('/parent/academic-reports?child_id=' . (int)$ch['id']) ?>"
               class="btn btn-sm <?= $isAct ? 'text-white' : 'btn-outline-secondary bg-white' ?>"
               style="<?= $isAct ? 'background:#5d7936;' : '' ?> border-radius:20px;">
                <i class="fa-solid fa-child-reaching me-1"></i>
                <?= View::e($ch['first_name'] . ' ' . $ch['last_name']) ?>
            </a>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<?php if (empty($publishedCards)): ?>
    <div class="card border-0 shadow-sm text-center p-5" style="border-radius: 16px; background: #ffffff;">
        <div class="mb-3">
            <span class="d-inline-flex align-items-center justify-content-center rounded-circle"
                  style="width:70px; height:70px; background:#fafaea; border:2px solid #a3d9f9; color:#5d7936;">
                <i class="fa-solid fa-file-shield fa-2x"></i>
            </span>
        </div>
        <h5 class="fw-bold text-dark">No Published Report Cards Yet</h5>
        <p class="text-muted small mx-auto mb-0" style="max-width: 480px;">
            Report cards for <?= View::e($activeChild['first_name']) ?> are currently being compiled or verified by school leadership.
            Once officially approved and published, they will appear here for viewing and PDF download.
        </p>
    </div>
<?php else: ?>
    <!-- Term Report Switcher -->
    <div class="card border-0 shadow-sm mb-4 no-print" style="border-radius: 14px;">
        <div class="card-body py-2 px-3 d-flex flex-wrap align-items-center justify-content-between gap-2">
            <span class="small fw-semibold text-muted"><i class="fa-solid fa-calendar-check me-1"></i> Select Published Term Report:</span>
            <div class="d-flex flex-wrap gap-2">
                <?php foreach ($publishedCards as $pc):
                    $isSel = $activeReportCard && (int)$pc['id'] === (int)$activeReportCard['id'];
                ?>
                    <a href="<?= View::url('/parent/academic-reports?child_id=' . (int)$activeChild['id'] . '&card_id=' . (int)$pc['id']) ?>"
                       class="btn btn-sm <?= $isSel ? 'text-white fw-semibold' : 'btn-outline-secondary' ?>"
                       style="<?= $isSel ? 'background:#5d7936;' : '' ?> border-radius:10px;">
                        <?= View::e(($pc['year_name'] ?? '') . ' · ' . ($pc['term_name'] ?? 'Term')) ?>
                    </a>
                <?php endforeach; ?>
            </div>
        </div>
    </div>

    <?php if ($activeReportCard): ?>
        <?php View::component('official_report_card', [
            'reportCard' => $activeReportCard,
            'settings'   => $settings,
        ]); ?>

        <?php if (!empty($gradingScales)): ?>
            <div class="card border-0 shadow-sm mt-3 no-print" style="border-radius: 14px;">
                <div class="card-body py-2 px-3">
                    <div class="small fw-bold text-muted mb-1">Grading Scale Reference (Preserved for This Term):</div>
                    <div class="d-flex flex-wrap gap-2">
                        <?php foreach ($gradingScales as $gs): ?>
                            <span class="badge bg-light text-dark border fw-normal">
                                <strong><?= View::e($gs['grade']) ?></strong>:
                                <?= (int)$gs['min_score'] ?>–<?= (int)$gs['max_score'] ?>%
                                (<?= View::e($gs['description'] ?? '') ?>)
                            </span>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        <?php endif; ?>
    <?php endif; ?>
<?php endif; ?>

<style>
@media print {
    .no-print, .parent-bottom-nav, header, nav { display: none !important; }
    body { background: #ffffff !important; }
}
</style>
