<?php
use App\Helpers\View;
?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="h4 fw-bold mb-1" style="color: var(--eis-primary);">
            <i class="fa-solid fa-file-pen me-2"></i>Report Card Template &amp; Ranking Settings
        </h2>
        <p class="text-muted small mb-0">Customize school branding, logo, report sections, comment fields, signatures, and class ranking rules</p>
    </div>
    <a href="<?= View::url('/admin/academic/report-cards') ?>" class="btn btn-sm btn-light border">Back to Report Cards</a>
</div>

<form method="POST" action="<?= View::url('/admin/academic/report-card-settings/save') ?>" enctype="multipart/form-data">
    <?= View::csrfField() ?>
    <div class="row g-4">
        <div class="col-lg-6">
            <div class="card-modern p-4 h-100">
                <h6 class="fw-bold mb-3" style="color: var(--eis-primary);">School Identity &amp; Branding</h6>
                <div class="mb-3">
                    <label class="form-label fw-semibold">School Name *</label>
                    <input type="text" name="school_name" class="form-control" value="<?= View::e($settings['school_name']) ?>" required>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold">School Motto</label>
                    <input type="text" name="school_motto" class="form-control" value="<?= View::e($settings['school_motto']) ?>">
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold">School Address</label>
                    <input type="text" name="school_address" class="form-control" value="<?= View::e($settings['school_address']) ?>">
                </div>
                <div class="row g-2 mb-3">
                    <div class="col-6">
                        <label class="form-label fw-semibold">Phone</label>
                        <input type="text" name="school_phone" class="form-control" value="<?= View::e($settings['school_phone']) ?>">
                    </div>
                    <div class="col-6">
                        <label class="form-label fw-semibold">Email</label>
                        <input type="email" name="school_email" class="form-control" value="<?= View::e($settings['school_email']) ?>">
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold">Official Report Card Heading</label>
                    <input type="text" name="report_title" class="form-control" value="<?= View::e($settings['report_title']) ?>">
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold">School Logo Upload (PNG / JPG / WebP, Max 2MB)</label>
                    <input type="file" name="logo_file" class="form-control" accept=".png,.jpg,.jpeg,.webp">
                    <small class="text-muted">Current logo: <code><?= View::e($settings['logo_path'] ?? '') ?></code></small>
                </div>
                <div class="mb-0">
                    <label class="form-label fw-semibold">Footer Legal / Authentication Note</label>
                    <textarea name="footer_note" class="form-control" rows="2"><?= View::e($settings['footer_note']) ?></textarea>
                </div>
            </div>
        </div>

        <div class="col-lg-6">
            <div class="card-modern p-4 h-100">
                <h6 class="fw-bold mb-3" style="color: var(--eis-primary);">Display Toggles, Ranking &amp; Signatures</h6>
                <div class="row g-2 mb-4">
                    <?php
                        $toggles = [
                            'show_student_photo'          => 'Display Student Photograph',
                            'show_dob'                    => 'Display Date of Birth',
                            'show_attendance'             => 'Display Attendance Days & Percentage',
                            'show_conduct_attitude'       => 'Display Conduct & Attitude',
                            'show_strengths_improvements' => 'Display Strengths & Areas to Improve',
                            'show_participation'          => 'Display Class Participation Notes',
                            'show_recommendations'        => 'Display Teacher Recommendations',
                            'show_teacher_comments'       => 'Display Class Teacher Comments',
                            'show_headteacher_comments'   => 'Display Headteacher Comments',
                            'show_promotion_status'       => 'Display Promotion / Progression Status',
                            'show_class_position'         => 'Enable Overall Class Position Ranking',
                            'rank_incomplete_students'    => 'Include Students with Incomplete Results in Ranking',
                        ];
                    ?>
                    <?php foreach ($toggles as $field => $label): ?>
                        <div class="col-12">
                            <label class="form-check p-2 px-4 rounded-3 bg-light border">
                                <input type="checkbox" class="form-check-input" name="<?= $field ?>" value="1" <?= !empty($settings[$field]) ? 'checked' : '' ?>>
                                <span class="fw-medium small"><?= View::e($label) ?></span>
                            </label>
                        </div>
                    <?php endforeach; ?>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Class Teacher Signature Label</label>
                    <input type="text" name="teacher_signature_label" class="form-control" value="<?= View::e($settings['teacher_signature_label']) ?>">
                </div>
                <div class="row g-2 mb-4">
                    <div class="col-6">
                        <label class="form-label fw-semibold">Headteacher Signature Label</label>
                        <input type="text" name="headteacher_signature_label" class="form-control" value="<?= View::e($settings['headteacher_signature_label']) ?>">
                    </div>
                    <div class="col-6">
                        <label class="form-label fw-semibold">Headteacher Name</label>
                        <input type="text" name="headteacher_name" class="form-control" value="<?= View::e($settings['headteacher_name']) ?>">
                    </div>
                </div>

                <button type="submit" class="btn btn-primary-green w-100 py-2 fw-bold">
                    <i class="fa-solid fa-save me-1"></i> Save Report Card Settings
                </button>
            </div>
        </div>
    </div>
</form>
