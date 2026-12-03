<?php
use App\Helpers\View;

$subjects = $activeReportCard['subjects'] ?? [];
$attTotal = (int)($activeReportCard['attendance_total'] ?? 0);
$attPresent = (int)($activeReportCard['attendance_present'] ?? 0);
$attRate = $attTotal > 0 ? round(($attPresent / $attTotal) * 100, 1) : 100;
?>
<div class="row align-items-center mb-4">
    <div class="col-md-7">
        <h2 class="h4 fw-bold mb-1" style="color: var(--eis-primary);">
            <i class="fa-solid fa-file-invoice me-2"></i>Official Term Report Cards
        </h2>
        <p class="text-muted small mb-0">
            Student: <strong><?= View::e($activeChild['first_name'] . ' ' . $activeChild['last_name']) ?></strong> &bull; 
            Class: <strong><?= View::e($activeChild['class_name']) ?> (<?= View::e($activeChild['class_nickname'] ?: 'Class') ?>)</strong>
        </p>
    </div>
    <div class="col-md-5 text-md-end mt-3 mt-md-0 d-flex gap-2 justify-content-md-end">
        <?php if ($activeReportCard): ?>
            <button onclick="window.print()" class="btn btn-primary-eis shadow-sm">
                <i class="fa-solid fa-print me-1"></i> Print / Save PDF
            </button>
        <?php endif; ?>
        <a href="<?= View::url('/parent/dashboard?child_id=' . $activeChild['id']) ?>" class="btn btn-light border">
            <i class="fa-solid fa-arrow-left me-1"></i> Dashboard
        </a>
    </div>
</div>

<?php if (empty($publishedCards)): ?>
    <!-- Notice: Not Published Yet -->
    <div class="card border-0 shadow-sm rounded-4 bg-white p-5 text-center mb-4">
        <div style="width: 80px; height: 80px; border-radius: 50%; background: var(--eis-accent); color: var(--eis-primary); display: flex; align-items: center; justify-content: center; margin: 0 auto 20px;">
            <i class="fa-solid fa-file-signature fa-3x"></i>
        </div>
        <h4 class="fw-bold mb-2" style="color: var(--eis-primary);">Report Cards Under Review</h4>
        <p class="text-muted mb-4" style="max-width: 550px; margin: 0 auto;">
            The official report card for this academic term is currently being finalized, graded, and reviewed by the Head Teacher. As soon as approval is completed, your child's official report card will appear here automatically.
        </p>
        <div>
            <a href="<?= View::url('/parent/academics/results?child_id=' . $activeChild['id']) ?>" class="btn btn-outline-primary me-2">
                <i class="fa-solid fa-square-poll-vertical me-1"></i> View Continuous Assessment Marks
            </a>
            <a href="<?= View::url('/parent/dashboard?child_id=' . $activeChild['id']) ?>" class="btn btn-light border">
                Return to Dashboard
            </a>
        </div>
    </div>
<?php else: ?>
    <!-- Selector Bar if multiple cards published -->
    <?php if (count($publishedCards) > 1): ?>
        <div class="card border-0 shadow-sm rounded-4 bg-white p-3 mb-4">
            <div class="d-flex align-items-center gap-3">
                <span class="text-muted small fw-semibold text-uppercase">Select Term Report:</span>
                <div class="d-flex flex-wrap gap-2">
                    <?php foreach ($publishedCards as $pc): ?>
                        <a href="<?= View::url('/parent/academics/report-card?child_id=' . $activeChild['id'] . '&card_id=' . $pc['id']) ?>" class="btn btn-sm <?= ($activeReportCard && (int)$activeReportCard['id'] === (int)$pc['id']) ? 'btn-primary-eis' : 'btn-light border' ?>">
                            <?= View::e($pc['term_name']) ?> (<?= View::e($pc['year_name']) ?>)
                        </a>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    <?php endif; ?>

    <?php if ($activeReportCard): ?>
        <!-- High Fidelity Printable Official Report Card -->
        <div class="card border-0 shadow rounded-4 bg-white p-4 p-md-5 mb-5" style="border: 2px solid var(--eis-primary) !important;">
            <!-- School Header -->
            <div class="text-center pb-3 mb-4 border-bottom" style="border-bottom: 2px double var(--eis-primary) !important;">
                <div class="d-flex align-items-center justify-content-center gap-3 mb-2">
                    <div style="width: 48px; height: 48px; border-radius: 12px; background: var(--eis-primary); color: white; display: flex; align-items: center; justify-content: center; font-size: 1.5rem;">
                        <i class="fa-solid fa-school"></i>
                    </div>
                    <div>
                        <h2 class="fw-bold mb-0" style="color: var(--eis-primary); font-family: serif; letter-spacing: 0.05em;">ELMWOOD INTERNATIONAL SCHOOL</h2>
                    </div>
                </div>
                <div class="text-muted fst-italic small mb-1">"Excellence in Education, Integrity in Character"</div>
                <small class="text-muted">Plot 12, Education Ridge, Kampala &bull; Tel: +256 700 123 456 &bull; info@elmwoodschool.ac</small>
            </div>

            <!-- Banner Title -->
            <div class="text-center p-2 mb-4 text-white fw-bold rounded-2 text-uppercase" style="background: var(--eis-primary); font-size: 1rem; letter-spacing: 0.05em;">
                Official Term Academic & Character Progress Report
            </div>

            <!-- Student Metadata Table -->
            <div class="table-responsive mb-4">
                <table class="table table-bordered mb-0" style="background: #fafaea; font-size: 0.88rem;">
                    <tr>
                        <td class="fw-bold" style="color: var(--eis-primary); width: 20%;">Student Name:</td>
                        <td class="fw-semibold text-dark" style="width: 30%;"><?= View::e($activeReportCard['first_name'] . ' ' . ($activeReportCard['middle_name'] ? $activeReportCard['middle_name'] . ' ' : '') . $activeReportCard['last_name']) ?></td>
                        <td class="fw-bold" style="color: var(--eis-primary); width: 20%;">Student ID:</td>
                        <td class="fw-semibold text-dark" style="width: 30%;"><?= View::e($activeReportCard['student_code']) ?></td>
                    </tr>
                    <tr>
                        <td class="fw-bold" style="color: var(--eis-primary);">Class & Section:</td>
                        <td class="text-dark"><?= View::e($activeReportCard['class_name']) ?> (<?= View::e($activeReportCard['class_nickname'] ?: 'Class') ?>)</td>
                        <td class="fw-bold" style="color: var(--eis-primary);">Department:</td>
                        <td class="text-dark"><?= View::e($activeReportCard['department_name']) ?></td>
                    </tr>
                    <tr>
                        <td class="fw-bold" style="color: var(--eis-primary);">Academic Term:</td>
                        <td class="text-dark"><?= View::e($activeReportCard['term_name']) ?></td>
                        <td class="fw-bold" style="color: var(--eis-primary);">Academic Year:</td>
                        <td class="text-dark"><?= View::e($activeReportCard['year_name']) ?></td>
                    </tr>
                </table>
            </div>

            <!-- Term Attendance Strip -->
            <div class="row g-2 text-center p-2 rounded-3 mb-4" style="background: #ffffff; border: 1.5px solid var(--eis-primary);">
                <div class="col-3">
                    <span class="text-muted d-block small fw-bold">TOTAL DAYS</span>
                    <h5 class="fw-bold mb-0 text-dark"><?= $attTotal ?></h5>
                </div>
                <div class="col-3">
                    <span class="text-success d-block small fw-bold">DAYS PRESENT</span>
                    <h5 class="fw-bold mb-0 text-success"><?= $attPresent ?></h5>
                </div>
                <div class="col-3">
                    <span class="text-danger d-block small fw-bold">DAYS ABSENT</span>
                    <h5 class="fw-bold mb-0 text-danger"><?= max(0, $attTotal - $attPresent) ?></h5>
                </div>
                <div class="col-3">
                    <span class="d-block small fw-bold" style="color: var(--eis-primary);">ATTENDANCE RATE</span>
                    <h5 class="fw-bold mb-0" style="color: var(--eis-primary);"><?= $attRate ?>%</h5>
                </div>
            </div>

            <!-- Subject Performance Table -->
            <div class="table-responsive mb-4">
                <table class="table table-bordered align-middle mb-0" style="font-size: 0.88rem;">
                    <thead>
                        <tr class="text-white" style="background: var(--eis-primary);">
                            <th style="width: 35%;">Subject</th>
                            <th class="text-center" style="width: 15%;">Coursework (40%)</th>
                            <th class="text-center" style="width: 15%;">Exam (60%)</th>
                            <th class="text-center" style="width: 15%;">Final Score</th>
                            <th class="text-center" style="width: 10%;">Grade</th>
                            <th class="pe-3" style="width: 10%;">Evaluation</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($subjects as $sb): ?>
                            <tr>
                                <td class="fw-semibold text-dark"><?= View::e($sb['subject_name']) ?></td>
                                <td class="text-center"><?= (float)$sb['assessment_marks'] ?>%</td>
                                <td class="text-center"><?= (float)$sb['exam_marks'] ?>%</td>
                                <td class="text-center"><strong><?= (float)$sb['total_marks'] ?>%</strong></td>
                                <td class="text-center">
                                    <span class="badge px-2 py-1 <?= in_array($sb['grade'], ['A*', 'A']) ? 'bg-success-subtle text-success border border-success-subtle' : (in_array($sb['grade'], ['B', 'C']) ? 'bg-info-subtle text-info border border-info-subtle' : 'bg-warning-subtle text-warning border border-warning-subtle text-dark') ?>">
                                        <?= View::e($sb['grade']) ?>
                                    </span>
                                </td>
                                <td><small class="text-muted"><?= View::e($sb['teacher_remarks'] ?: 'Good') ?></small></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

            <!-- Grading Scale Strip -->
            <div class="d-flex flex-wrap align-items-center justify-content-between p-2 rounded mb-4" style="background: #fafaea; border: 1px solid #e5e7eb; font-size: 0.72rem;">
                <span class="fw-bold text-muted text-uppercase">Grading Key:</span>
                <?php foreach ($gradingScales as $gs): ?>
                    <span><strong><?= View::e($gs['grade']) ?>:</strong> <?= (int)$gs['min_score'] ?>-<?= (int)$gs['max_score'] ?>% (<?= View::e($gs['description']) ?>)</span>
                <?php endforeach; ?>
            </div>

            <!-- Class Teacher Comments -->
            <div class="p-3 rounded-3 border mb-3 bg-white">
                <span class="fw-bold d-block mb-1 small text-uppercase" style="color: var(--eis-primary);">
                    <i class="fa-solid fa-comment-dots me-1"></i> Class Teacher's Personalized Comments:
                </span>
                <p class="mb-0 text-dark" style="font-size: 0.9rem; line-height: 1.5;">
                    <?= !empty($activeReportCard['teacher_comments']) ? nl2br(View::e($activeReportCard['teacher_comments'])) : '<em>Consistent academic effort and enthusiastic participation in class activities shown throughout the term.</em>' ?>
                </p>
            </div>

            <!-- Head Teacher Endorsement -->
            <div class="p-3 rounded-3 border mb-4 bg-white">
                <span class="fw-bold d-block mb-1 small text-uppercase" style="color: var(--eis-primary);">
                    <i class="fa-solid fa-stamp me-1"></i> Head Teacher's Endorsement:
                </span>
                <p class="mb-0 text-dark" style="font-size: 0.9rem; line-height: 1.5;">
                    <?= !empty($activeReportCard['head_teacher_comments']) ? nl2br(View::e($activeReportCard['head_teacher_comments'])) : '<em>A commendable term of academic achievement and character growth. Promoted with confidence.</em>' ?>
                </p>
            </div>

            <!-- Signatures Strip -->
            <div class="row pt-4 mt-2">
                <div class="col-6 text-center">
                    <div style="border-top: 1px dashed #9ca3af; padding-top: 8px; width: 80%; margin: 0 auto; font-size: 0.85rem; color: #4b5563;">
                        <strong>Class Teacher</strong><br>
                        <span>Elmwood International School</span>
                    </div>
                </div>
                <div class="col-6 text-center">
                    <div style="border-top: 1px dashed #9ca3af; padding-top: 8px; width: 80%; margin: 0 auto; font-size: 0.85rem; color: #4b5563;">
                        <strong>Head Teacher</strong><br>
                        <span>Official Seal & Signature</span>
                    </div>
                </div>
            </div>
        </div>
    <?php endif; ?>
<?php endif; ?>
