<?php
use App\Helpers\View;
?>

<div class="mb-4">
    <a href="<?= View::url('/admin/teachers') ?>" class="text-decoration-none small text-muted">
        &larr; Back to Teachers Directory
    </a>
</div>

<!-- Header Identity Card -->
<div class="card-modern p-4 mb-4">
    <div class="d-flex flex-wrap align-items-center justify-content-between gap-4">
        <div class="d-flex align-items-center gap-3">
            <?php if (!empty($teacher['avatar'])): ?>
                <img src="<?= View::asset($teacher['avatar']) ?>" alt="<?= View::e($teacher['first_name']) ?>" class="rounded-circle border flex-shrink-0" style="width:72px; height:72px; object-fit:cover;" onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                <div class="rounded-circle align-items-center justify-content-center text-white fw-bold fs-2 flex-shrink-0" style="display:none; width:72px; height:72px; background:var(--eis-primary);">
                    <?= strtoupper(substr($teacher['first_name'], 0, 1) . substr($teacher['last_name'], 0, 1)) ?>
                </div>
            <?php else: ?>
                <div class="rounded-circle d-flex align-items-center justify-content-center text-white fw-bold fs-2 flex-shrink-0" style="width:72px; height:72px; background:var(--eis-primary);">
                    <?= strtoupper(substr($teacher['first_name'], 0, 1) . substr($teacher['last_name'], 0, 1)) ?>
                </div>
            <?php endif; ?>
            <div>
                <div class="d-flex flex-wrap align-items-center gap-2 mb-1">
                    <h3 class="fw-bold mb-0 text-dark"><?= View::e($teacher['first_name'] . ' ' . $teacher['last_name']) ?></h3>
                    <span class="badge bg-light text-dark border font-monospace"><?= View::e($teacher['staff_id']) ?></span>
                    <span class="badge-brand"><?= View::e(\App\Models\Teacher::getRoleLabel($teacher['primary_role'] ?? 'lead_teacher')) ?></span>
                    <?php if (!empty($teacher['assigned_class_name'])): ?>
                        <span class="badge bg-info-subtle text-info-emphasis border border-info-subtle">
                            <i class="fa-solid fa-chalkboard me-1"></i><?= View::e($teacher['assigned_class_name']) ?> (<?= View::e($teacher['assigned_class_nickname'] ?? '') ?>)
                        </span>
                    <?php endif; ?>
                    <?php if ($teacher['status'] === 'Active'): ?>
                        <span class="badge bg-success">Active</span>
                    <?php else: ?>
                        <span class="badge bg-secondary"><?= View::e($teacher['status']) ?></span>
                    <?php endif; ?>
                </div>
                <div class="d-flex flex-wrap gap-3 text-muted small">
                    <span><i class="fa-solid fa-envelope text-primary-green me-1"></i> <?= View::e($teacher['email']) ?></span>
                    <span><i class="fa-solid fa-phone text-primary-green me-1"></i> <?= View::e($teacher['phone']) ?></span>
                    <span><i class="fa-solid fa-sitemap text-primary-green me-1"></i> <?= View::e($teacher['department_name'] ?? 'General') ?></span>
                    <span><i class="fa-solid fa-calendar me-1"></i> Appointed: <?= date('M d, Y', strtotime($teacher['hire_date'])) ?></span>
                </div>
            </div>
        </div>

        <div class="d-flex gap-2">
            <a href="<?= View::url("/admin/teachers/edit/{$teacher['id']}") ?>" class="btn btn-outline-green btn-sm">
                <i class="fa-solid fa-pen-to-square me-1"></i> Edit Profile
            </a>
            <button type="button" class="btn btn-primary-green btn-sm" data-bs-toggle="modal" data-bs-target="#assignSubjectModal">
                <i class="fa-solid fa-plus me-1"></i> Assign Subject / Class
            </button>
        </div>
    </div>
</div>

<div class="row g-4">
    <!-- Col 1: Assigned Classes & Subjects -->
    <div class="col-lg-8">
        <div class="card-modern p-4">
            <div class="d-flex justify-content-between align-items-center mb-3 border-bottom pb-2">
                <div>
                    <h5 class="fw-bold mb-0">Teaching Assignments &amp; Classes</h5>
                    <span class="text-muted small">Classes and subjects this teacher is authorised to assess and mark attendance for</span>
                </div>
                <button type="button" class="btn btn-outline-green btn-sm" data-bs-toggle="modal" data-bs-target="#assignSubjectModal">
                    <i class="fa-solid fa-plus me-1"></i> Assign Subject
                </button>
            </div>

            <div class="table-responsive-wrapper">
                <table class="table table-modern">
                    <thead>
                        <tr>
                            <th>Class (Nickname)</th>
                            <th>Subject</th>
                            <th>Academic Session</th>
                            <th>Class Teacher?</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($teacher['assignments'])): ?>
                            <?php foreach ($teacher['assignments'] as $asgn): ?>
                                <tr>
                                    <td class="fw-bold">
                                        <?= View::e($asgn['class_name']) ?>
                                        <span class="badge-brand small"><?= View::e($asgn['class_nickname']) ?></span>
                                    </td>
                                    <td>
                                        <span class="fw-semibold"><?= View::e($asgn['subject_name']) ?></span>
                                        <span class="small text-muted font-monospace">(<?= View::e($asgn['subject_code']) ?>)</span>
                                    </td>
                                    <td class="small"><?= View::e($asgn['year_name']) ?></td>
                                    <td>
                                        <?php if ($asgn['is_class_teacher']): ?>
                                            <span class="badge bg-success"><i class="fa-solid fa-check me-1"></i> Main Class Teacher</span>
                                        <?php else: ?>
                                            <span class="small text-muted">Subject Teacher</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <form action="<?= View::url('/admin/teachers/assignment/remove') ?>" method="POST" data-confirm="Remove this teaching assignment?">
                                            <?= View::csrfField() ?>
                                            <input type="hidden" name="assignment_id" value="<?= $asgn['id'] ?>">
                                            <input type="hidden" name="teacher_id" value="<?= $teacher['id'] ?>">
                                            <button type="submit" class="btn btn-sm btn-outline-danger" title="Remove Assignment">
                                                <i class="fa-solid fa-trash-can"></i>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="5" class="text-center py-4 text-muted">
                                    No subjects or classes assigned to this teacher yet. Click 'Assign Subject / Class' above.
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Col 2: Academic Profile Summary -->
    <div class="col-lg-4">
        <div class="card-modern p-4 mb-4">
            <h5 class="fw-bold mb-3 border-bottom pb-2">Professional Qualifications</h5>
            <div class="d-flex flex-column gap-2 small">
                <div>
                    <span class="text-muted d-block">Highest Degree / Certification</span>
                    <span class="fw-semibold text-dark"><?= View::e($teacher['qualification'] ?? 'Not specified') ?></span>
                </div>
                <div>
                    <span class="text-muted d-block">Specialization Field</span>
                    <span class="fw-semibold text-dark"><?= View::e($teacher['specialization'] ?? 'Not specified') ?></span>
                </div>
                <div>
                    <span class="text-muted d-block">Department</span>
                    <span class="fw-semibold text-dark"><?= View::e($teacher['department_name'] ?? 'General') ?></span>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal: Assign Subject & Class -->
<div class="modal fade" id="assignSubjectModal" tabindex="-1" aria-labelledby="assignSubjectModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content border-0 shadow">
            <form action="<?= View::url('/admin/teachers/assignment/store') ?>" method="POST">
                <?= View::csrfField() ?>
                <input type="hidden" name="teacher_id" value="<?= $teacher['id'] ?>">

                <div class="modal-header border-bottom">
                    <h5 class="modal-title fw-bold" id="assignSubjectModalLabel">Assign Class &amp; Subject</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="form-label" for="asgn_class_id">Target Class <span class="text-danger">*</span></label>
                        <select class="form-select" id="asgn_class_id" name="class_id" required>
                            <option value="" selected disabled>Select class...</option>
                            <?php foreach ($classes as $c): ?>
                                <option value="<?= $c['id'] ?>"><?= View::e($c['name']) ?> &bull; <?= View::e($c['nickname']) ?> (<?= View::e($c['department_name']) ?>)</option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label" for="asgn_subject_id">Subject <span class="text-danger">*</span></label>
                        <select class="form-select" id="asgn_subject_id" name="subject_id" required>
                            <option value="" selected disabled>Select subject...</option>
                            <?php foreach ($subjects as $sb): ?>
                                <option value="<?= $sb['id'] ?>"><?= View::e($sb['name']) ?> (<?= View::e($sb['code']) ?>)</option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label" for="asgn_academic_year_id">Academic Session <span class="text-danger">*</span></label>
                        <select class="form-select" id="asgn_academic_year_id" name="academic_year_id" required>
                            <?php foreach ($academicYears as $y): ?>
                                <option value="<?= $y['id'] ?>" <?= $y['is_current'] ? 'selected' : '' ?>><?= View::e($y['name']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="form-check mt-3">
                        <input class="form-check-input" type="checkbox" id="asgn_is_class_teacher" name="is_class_teacher" value="1">
                        <label class="form-check-label small" for="asgn_is_class_teacher">
                            Designate as <strong>Class Teacher</strong> for this class (Can take attendance &amp; record term comments)
                        </label>
                    </div>
                </div>
                <div class="modal-footer border-top">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary-green">Save Assignment</button>
                </div>
            </form>
        </div>
    </div>
</div>
