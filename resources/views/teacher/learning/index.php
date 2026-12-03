<?php
use App\Helpers\View;
use App\Helpers\Session;
?>
<div class="row align-items-center mb-4">
    <div class="col-md-7">
        <h2 class="h4 fw-bold mb-1" style="color: var(--eis-primary);">
            <i class="fa-solid fa-book-open-reader me-2"></i>Assignments & Learning Resources
        </h2>
        <p class="text-muted small mb-0">
            Publish homework assignments, lecture handouts, worksheets, and study notes for students and parents
        </p>
    </div>
    <div class="col-md-5 text-md-end mt-3 mt-md-0 d-flex gap-2 justify-content-md-end">
        <button type="button" class="btn btn-outline-success" data-bs-toggle="modal" data-bs-target="#newMaterialModal">
            <i class="fa-solid fa-cloud-arrow-up me-1"></i> Upload Material
        </button>
        <button type="button" class="btn btn-primary-eis shadow-sm" data-bs-toggle="modal" data-bs-target="#newAssignmentModal">
            <i class="fa-solid fa-plus me-1"></i> Create Assignment
        </button>
    </div>
</div>

<!-- Class Filter Bar -->
<div class="card border-0 shadow-sm rounded-4 mb-4 bg-white">
    <div class="card-body p-3">
        <form method="GET" action="<?= View::url('/teacher/learning') ?>" class="row g-2 align-items-center">
            <div class="col-md-8">
                <label class="form-label small fw-semibold text-muted mb-1">Select Assigned Class:</label>
                <select name="class_id" class="form-select" onchange="this.form.submit()">
                    <?php foreach ($assignedClasses as $ac): ?>
                        <option value="<?= $ac['id'] ?>" <?= $selectedClassId === (int)$ac['id'] ? 'selected' : '' ?>>
                            <?= View::e($ac['name']) ?> (<?= View::e($ac['nickname'] ?: 'Class') ?>)
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-4 d-flex align-items-end">
                <button type="submit" class="btn btn-light border w-100" style="height: 38px;">
                    <i class="fa-solid fa-filter me-1"></i> Switch Class
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Two-Section Layout: Assignments & Study Materials -->
<div class="row g-4">
    <!-- Active Homework & Assignments -->
    <div class="col-lg-6">
        <div class="card border-0 shadow-sm rounded-4 bg-white h-100">
            <div class="card-header bg-white border-0 py-3 px-4 d-flex justify-content-between align-items-center">
                <h5 class="fw-bold mb-0" style="color: var(--eis-primary);">
                    <i class="fa-solid fa-list-check me-2"></i>Class Homework & Assignments
                </h5>
                <span class="badge bg-light text-muted border"><?= count($assignments) ?></span>
            </div>
            <div class="card-body p-4 pt-1">
                <?php if (empty($assignments)): ?>
                    <div class="text-center py-4">
                        <i class="fa-solid fa-book text-muted fa-2x mb-2"></i>
                        <p class="text-muted small">No assignments created for this class yet. Click "Create Assignment" to post one.</p>
                    </div>
                <?php else: ?>
                    <div class="d-flex flex-column gap-3">
                        <?php foreach ($assignments as $asg): ?>
                            <div class="p-3 rounded-4 border bg-light shadow-none">
                                <div class="d-flex justify-content-between align-items-start mb-1">
                                    <h6 class="fw-bold text-dark mb-0"><?= View::e($asg['title']) ?></h6>
                                    <span class="badge bg-primary-subtle text-primary border border-primary-subtle" style="font-size: 0.72rem;">
                                        <?= View::e($asg['subject_name']) ?>
                                    </span>
                                </div>
                                <?php if (!empty($asg['description'])): ?>
                                    <p class="text-muted small mb-2"><?= View::e($asg['description']) ?></p>
                                <?php endif; ?>
                                <div class="d-flex align-items-center justify-content-between pt-2 border-top" style="font-size: 0.78rem;">
                                    <span class="text-muted">
                                        <i class="fa-regular fa-clock me-1 text-danger"></i>Due: <strong><?= date('d M Y', strtotime($asg['due_date'])) ?></strong>
                                    </span>
                                    <span class="text-muted">Max: <?= (float)$asg['max_marks'] ?> pts</span>
                                    <?php if (!empty($asg['attachment_path'])): ?>
                                        <a href="<?= View::asset($asg['attachment_path']) ?>" target="_blank" class="btn btn-sm btn-light border py-0 px-2" style="font-size: 0.75rem;">
                                            <i class="fa-solid fa-paperclip me-1 text-primary"></i> Attachment
                                        </a>
                                    <?php endif; ?>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Study Materials & Resource Documents -->
    <div class="col-lg-6">
        <div class="card border-0 shadow-sm rounded-4 bg-white h-100">
            <div class="card-header bg-white border-0 py-3 px-4 d-flex justify-content-between align-items-center">
                <h5 class="fw-bold mb-0" style="color: var(--eis-primary);">
                    <i class="fa-solid fa-folder-open me-2"></i>Shared Learning Resources
                </h5>
                <span class="badge bg-light text-muted border"><?= count($materials) ?></span>
            </div>
            <div class="card-body p-4 pt-1">
                <?php if (empty($materials)): ?>
                    <div class="text-center py-4">
                        <i class="fa-solid fa-cloud-arrow-up text-muted fa-2x mb-2"></i>
                        <p class="text-muted small">No learning materials uploaded for this class yet. Click "Upload Material" to share study guides.</p>
                    </div>
                <?php else: ?>
                    <div class="d-flex flex-column gap-3">
                        <?php foreach ($materials as $mat): ?>
                            <div class="p-3 rounded-4 border bg-light shadow-none d-flex align-items-center justify-content-between">
                                <div class="d-flex align-items-center gap-3">
                                    <div style="width: 40px; height: 40px; border-radius: 10px; background: var(--eis-accent); display: flex; align-items: center; justify-content: center; color: var(--eis-primary); font-size: 1.1rem;">
                                        <i class="fa-solid fa-file-pdf"></i>
                                    </div>
                                    <div>
                                        <div class="fw-bold text-dark" style="font-size: 0.9rem;"><?= View::e($mat['title']) ?></div>
                                        <small class="text-muted"><?= View::e($mat['subject_name']) ?> &bull; <?= round((int)$mat['file_size'] / 1024, 1) ?> KB</small>
                                    </div>
                                </div>
                                <a href="<?= View::asset($mat['file_path']) ?>" target="_blank" class="btn btn-sm btn-primary-eis py-1 px-3" style="font-size: 0.78rem;">
                                    <i class="fa-solid fa-download me-1"></i> View
                                </a>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<!-- Modal: New Assignment -->
<div class="modal fade" id="newAssignmentModal" tabindex="-1" aria-labelledby="newAssignmentModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow rounded-4">
            <form method="POST" action="<?= View::url('/teacher/learning/assignment/store') ?>" enctype="multipart/form-data">
                <input type="hidden" name="csrf_token" value="<?= View::e(Session::getCsrfToken()) ?>">
                
                <div class="modal-header border-0 pt-4 px-4 pb-0">
                    <h5 class="modal-title fw-bold" id="newAssignmentModalLabel" style="color: var(--eis-primary);">
                        <i class="fa-solid fa-plus-circle me-2"></i>Post Class Assignment
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Class & Subject <span class="text-danger">*</span></label>
                        <select name="class_subject" class="form-select" required onchange="handleAssignmentClassSubject(this)">
                            <option value="">-- Choose Class & Subject --</option>
                            <?php foreach ($assignedClasses as $ac): ?>
                                <?php foreach ($ac['subjects'] as $sub): ?>
                                    <option value="<?= $ac['id'] ?>_<?= $sub['id'] ?>" data-class="<?= $ac['id'] ?>" data-subject="<?= $sub['id'] ?>">
                                        <?= View::e($ac['name']) ?> (<?= View::e($ac['nickname'] ?: 'Class') ?>) - <?= View::e($sub['name']) ?>
                                    </option>
                                <?php endforeach; ?>
                            <?php endforeach; ?>
                        </select>
                        <input type="hidden" name="class_id" id="asgClassId" value="<?= $selectedClassId ?>">
                        <input type="hidden" name="subject_id" id="asgSubjectId" value="">
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Assignment Title <span class="text-danger">*</span></label>
                        <input type="text" name="title" class="form-control" placeholder="e.g. Chapter 4 Fractions Worksheet, Creative Writing Task" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Instructions / Description</label>
                        <textarea name="description" class="form-control" rows="3" placeholder="Provide instructions for students and parents..."></textarea>
                    </div>

                    <div class="row g-2 mb-3">
                        <div class="col-6">
                            <label class="form-label small fw-semibold">Submission Due Date <span class="text-danger">*</span></label>
                            <input type="date" name="due_date" class="form-control" value="<?= date('Y-m-d', strtotime('+7 days')) ?>" required>
                        </div>
                        <div class="col-6">
                            <label class="form-label small fw-semibold">Max Marks</label>
                            <input type="number" step="0.5" min="1" max="500" name="max_marks" class="form-control" value="100">
                        </div>
                    </div>

                    <div class="mb-2">
                        <label class="form-label small fw-semibold">Optional Attachment (PDF, Word, Image)</label>
                        <input type="file" name="attachment" class="form-control">
                    </div>
                </div>

                <div class="modal-footer border-0 pb-4 px-4 pt-0">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary-eis">
                        <i class="fa-solid fa-paper-plane me-1"></i> Publish Assignment
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal: Upload Learning Material -->
<div class="modal fade" id="newMaterialModal" tabindex="-1" aria-labelledby="newMaterialModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow rounded-4">
            <form method="POST" action="<?= View::url('/teacher/learning/material/store') ?>" enctype="multipart/form-data">
                <input type="hidden" name="csrf_token" value="<?= View::e(Session::getCsrfToken()) ?>">
                
                <div class="modal-header border-0 pt-4 px-4 pb-0">
                    <h5 class="modal-title fw-bold" id="newMaterialModalLabel" style="color: var(--eis-primary);">
                        <i class="fa-solid fa-cloud-arrow-up me-2"></i>Upload Learning Material
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Class & Subject <span class="text-danger">*</span></label>
                        <select name="class_subject" class="form-select" required onchange="handleMaterialClassSubject(this)">
                            <option value="">-- Choose Class & Subject --</option>
                            <?php foreach ($assignedClasses as $ac): ?>
                                <?php foreach ($ac['subjects'] as $sub): ?>
                                    <option value="<?= $ac['id'] ?>_<?= $sub['id'] ?>" data-class="<?= $ac['id'] ?>" data-subject="<?= $sub['id'] ?>">
                                        <?= View::e($ac['name']) ?> (<?= View::e($ac['nickname'] ?: 'Class') ?>) - <?= View::e($sub['name']) ?>
                                    </option>
                                <?php endforeach; ?>
                            <?php endforeach; ?>
                        </select>
                        <input type="hidden" name="class_id" id="matClassId" value="<?= $selectedClassId ?>">
                        <input type="hidden" name="subject_id" id="matSubjectId" value="">
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Resource Title <span class="text-danger">*</span></label>
                        <input type="text" name="title" class="form-control" placeholder="e.g. Science Term 1 Revision Notes, Phonics Workbook" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Description (Optional)</label>
                        <input type="text" name="description" class="form-control" placeholder="Brief note about this document...">
                    </div>

                    <div class="mb-2">
                        <label class="form-label small fw-semibold">Resource File (PDF, DOCX, PPTX, ZIP, Image) <span class="text-danger">*</span></label>
                        <input type="file" name="file" class="form-control" required>
                    </div>
                </div>

                <div class="modal-footer border-0 pb-4 px-4 pt-0">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary-eis">
                        <i class="fa-solid fa-upload me-1"></i> Upload Resource
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function handleAssignmentClassSubject(sel) {
    const opt = sel.options[sel.selectedIndex];
    if (opt && opt.dataset.class) {
        document.getElementById('asgClassId').value = opt.dataset.class;
        document.getElementById('asgSubjectId').value = opt.dataset.subject;
    }
}

function handleMaterialClassSubject(sel) {
    const opt = sel.options[sel.selectedIndex];
    if (opt && opt.dataset.class) {
        document.getElementById('matClassId').value = opt.dataset.class;
        document.getElementById('matSubjectId').value = opt.dataset.subject;
    }
}
</script>
