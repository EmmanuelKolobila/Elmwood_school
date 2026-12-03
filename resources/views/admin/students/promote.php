<?php
use App\Helpers\View;
?>

<div class="mb-4">
    <a href="<?= View::url('/admin/students') ?>" class="text-decoration-none small text-muted">
        &larr; Back to Student Directory
    </a>
    <h3 class="fw-bold mt-1" style="color: var(--eis-primary);">Student Promotions &amp; Transfers</h3>
    <p class="text-muted small">Select one or multiple students to promote or transfer together while preserving academic and attendance history</p>
</div>

<div class="row justify-content-center">
    <div class="col-lg-10">
        <div class="card-modern p-4 p-md-5">
            <div class="d-flex align-items-center gap-3 mb-4 p-3 rounded-3" style="background:var(--eis-primary-subtle); border: 1px solid rgba(93,121,54,0.2);">
                <i class="fa-solid fa-graduation-cap fa-2x text-primary-green"></i>
                <div>
                    <h6 class="fw-bold mb-1 text-primary-green">Bulk Promotion &amp; Historical Preservation</h6>
                    <p class="small text-muted mb-0">Filter by current class or search by name/EIS ID, check all students you want to move together, choose the destination class, and promote them in one step. Prior report cards and attendance records remain untouched.</p>
                </div>
            </div>

            <form action="<?= View::url('/admin/students/promote') ?>" method="POST" id="bulkPromoteForm">
                <?= View::csrfField() ?>

                <!-- Step 1: Filter & Multi-Select Students -->
                <div class="mb-4">
                    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-2">
                        <label class="form-label mb-0 fw-bold">
                            1. Select Students to Promote / Transfer <span class="text-danger">*</span>
                        </label>
                        <div class="d-flex align-items-center gap-2">
                            <span class="badge bg-success-subtle text-success border border-success-subtle px-2 py-1" id="selectedStudentCount">0 selected</span>
                            <button type="button" class="btn btn-sm btn-outline-primary py-1" id="btnSelectAllVisible">
                                <i class="fa-solid fa-check-double me-1"></i> Select All Visible
                            </button>
                            <button type="button" class="btn btn-sm btn-outline-secondary py-1" id="btnClearSelection">
                                Clear
                            </button>
                        </div>
                    </div>

                    <div class="row g-2 mb-3">
                        <div class="col-md-5">
                            <select class="form-select" id="filter_current_class">
                                <option value="">All Current Classes (<?= count($students) ?> active)</option>
                                <?php foreach ($classes as $c): ?>
                                    <option value="<?= (int)$c['id'] ?>">
                                        <?= View::e($c['name']) ?><?= !empty($c['nickname']) ? ' (' . View::e($c['nickname']) . ')' : '' ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-7">
                            <div class="input-group">
                                <span class="input-group-text bg-white text-muted"><i class="fa-solid fa-magnifying-glass"></i></span>
                                <input type="text" class="form-control" id="promote_student_search" placeholder="Search by student name or EIS ID...">
                            </div>
                        </div>
                    </div>

                    <div class="border rounded-3 overflow-hidden">
                        <div style="max-height: 360px; overflow-y: auto;">
                            <table class="table table-hover align-middle mb-0" id="promoteStudentsTable">
                                <thead class="table-light sticky-top" style="font-size: 0.78rem; text-transform: uppercase;">
                                    <tr>
                                        <th class="ps-3" style="width: 44px;">
                                            <input type="checkbox" class="form-check-input" id="chkMasterVisible" title="Toggle all visible students">
                                        </th>
                                        <th>Student</th>
                                        <th>Current Class</th>
                                        <th class="text-end pe-3">Department</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if (empty($students)): ?>
                                        <tr>
                                            <td colspan="4" class="text-center py-4 text-muted">No active students available for promotion.</td>
                                        </tr>
                                    <?php else: ?>
                                        <?php foreach ($students as $st):
                                            $fullName = trim(($st['first_name'] ?? '') . ' ' . ($st['last_name'] ?? ''));
                                            $searchText = strtolower(($st['student_id'] ?? '') . ' ' . $fullName . ' ' . ($st['class_name'] ?? '') . ' ' . ($st['class_nickname'] ?? ''));
                                        ?>
                                            <tr class="promote-student-row"
                                                data-class-id="<?= (int)$st['current_class_id'] ?>"
                                                data-search="<?= View::e($searchText) ?>"
                                                style="cursor: pointer;">
                                                <td class="ps-3">
                                                    <input type="checkbox"
                                                           class="form-check-input student-promote-checkbox"
                                                           name="student_ids[]"
                                                           value="<?= (int)$st['id'] ?>">
                                                </td>
                                                <td>
                                                    <div class="d-flex align-items-center gap-2">
                                                        <?php if (!empty($st['photo'])): ?>
                                                            <img src="<?= View::asset($st['photo']) ?>" alt="" style="width: 34px; height: 34px; border-radius: 50%; object-fit: cover; border: 1px solid #dee2e6;">
                                                        <?php else: ?>
                                                            <div style="width: 34px; height: 34px; border-radius: 50%; background: var(--eis-primary-subtle); color: var(--eis-primary); display: flex; align-items: center; justify-content: center; font-weight: 700; font-size: 0.85rem;">
                                                                <?= strtoupper(substr($st['first_name'] ?? 'S', 0, 1)) ?>
                                                            </div>
                                                        <?php endif; ?>
                                                        <div>
                                                            <div class="fw-semibold text-dark"><?= View::e($fullName) ?></div>
                                                            <small class="text-muted"><?= View::e($st['student_id'] ?? '') ?></small>
                                                        </div>
                                                    </div>
                                                </td>
                                                <td>
                                                    <span class="badge bg-light text-dark border">
                                                        <?= View::e($st['class_name'] ?? '') ?><?= !empty($st['class_nickname']) ? ' (' . View::e($st['class_nickname']) . ')' : '' ?>
                                                    </span>
                                                </td>
                                                <td class="text-end pe-3">
                                                    <small class="text-muted"><?= View::e($st['department_name'] ?? '') ?></small>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                        <tr id="promoteNoMatchRow" class="d-none">
                                            <td colspan="4" class="text-center py-4 text-muted">No students match the selected class/search filter.</td>
                                        </tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <!-- Step 2: Destination Class & Session -->
                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label class="form-label fw-bold" for="promote_new_class_id">2. Target Class &amp; Nickname <span class="text-danger">*</span></label>
                        <select class="form-select" id="promote_new_class_id" name="new_class_id" required>
                            <option value="" selected disabled>Select Destination Class</option>
                            <?php foreach ($classes as $c): ?>
                                <option value="<?= $c['id'] ?>">
                                    <?= View::e($c['name']) ?><?= !empty($c['nickname']) ? ' &bull; ' . View::e($c['nickname']) : '' ?> (<?= View::e($c['department_name']) ?>)
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-bold" for="promote_academic_year_id">3. Academic Session <span class="text-danger">*</span></label>
                        <select class="form-select" id="promote_academic_year_id" name="academic_year_id" required>
                            <?php foreach ($academicYears as $yr): ?>
                                <option value="<?= $yr['id'] ?>" <?= $yr['is_current'] ? 'selected' : '' ?>><?= View::e($yr['name']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>

                <div class="d-grid mt-4">
                    <button type="submit" class="btn btn-primary-green btn-lg py-3" id="btnSubmitPromote">
                        <i class="fa-solid fa-arrow-up-right-dots me-2"></i> Promote / Transfer Selected Students
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    var form = document.getElementById('bulkPromoteForm');
    var classFilter = document.getElementById('filter_current_class');
    var searchInput = document.getElementById('promote_student_search');
    var masterChk = document.getElementById('chkMasterVisible');
    var btnSelectAll = document.getElementById('btnSelectAllVisible');
    var btnClear = document.getElementById('btnClearSelection');
    var countBadge = document.getElementById('selectedStudentCount');
    var noMatchRow = document.getElementById('promoteNoMatchRow');
    var submitBtn = document.getElementById('btnSubmitPromote');
    var targetClassSelect = document.getElementById('promote_new_class_id');
    var rows = Array.from(document.querySelectorAll('.promote-student-row'));

    function isRowVisible(row) {
        return !row.classList.contains('d-none');
    }

    function updateSummary() {
        var checkedBoxes = rows.filter(function (r) {
            return r.querySelector('.student-promote-checkbox').checked;
        });
        var visibleRows = rows.filter(isRowVisible);
        var visibleChecked = visibleRows.filter(function (r) {
            return r.querySelector('.student-promote-checkbox').checked;
        });

        countBadge.textContent = checkedBoxes.length + ' selected';
        if (masterChk) {
            masterChk.checked = visibleRows.length > 0 && visibleChecked.length === visibleRows.length;
            masterChk.indeterminate = visibleChecked.length > 0 && visibleChecked.length < visibleRows.length;
        }
        if (submitBtn) {
            submitBtn.innerHTML = '<i class="fa-solid fa-arrow-up-right-dots me-2"></i> Promote / Transfer Selected Students (' + checkedBoxes.length + ')';
        }
    }

    function applyFilters() {
        var cid = classFilter ? classFilter.value : '';
        var term = searchInput ? searchInput.value.trim().toLowerCase() : '';
        var visibleCount = 0;

        rows.forEach(function (row) {
            var matchesClass = !cid || row.getAttribute('data-class-id') === cid;
            var matchesText = !term || (row.getAttribute('data-search') || '').indexOf(term) !== -1;
            var show = matchesClass && matchesText;
            row.classList.toggle('d-none', !show);
            if (show) visibleCount++;
        });

        if (noMatchRow) {
            noMatchRow.classList.toggle('d-none', visibleCount > 0 || rows.length === 0);
        }
        updateSummary();
    }

    rows.forEach(function (row) {
        var chk = row.querySelector('.student-promote-checkbox');
        row.addEventListener('click', function (e) {
            if (e.target !== chk) {
                chk.checked = !chk.checked;
            }
            row.classList.toggle('table-success', chk.checked);
            updateSummary();
        });
        chk.addEventListener('change', function () {
            row.classList.toggle('table-success', chk.checked);
            updateSummary();
        });
    });

    if (masterChk) {
        masterChk.addEventListener('change', function () {
            var check = masterChk.checked;
            rows.filter(isRowVisible).forEach(function (row) {
                var chk = row.querySelector('.student-promote-checkbox');
                chk.checked = check;
                row.classList.toggle('table-success', check);
            });
            updateSummary();
        });
    }

    if (btnSelectAll) {
        btnSelectAll.addEventListener('click', function () {
            rows.filter(isRowVisible).forEach(function (row) {
                var chk = row.querySelector('.student-promote-checkbox');
                chk.checked = true;
                row.classList.add('table-success');
            });
            updateSummary();
        });
    }

    if (btnClear) {
        btnClear.addEventListener('click', function () {
            rows.forEach(function (row) {
                var chk = row.querySelector('.student-promote-checkbox');
                chk.checked = false;
                row.classList.remove('table-success');
            });
            updateSummary();
        });
    }

    if (classFilter) classFilter.addEventListener('change', applyFilters);
    if (searchInput) searchInput.addEventListener('input', applyFilters);

    if (form) {
        form.addEventListener('submit', function (e) {
            var selectedCount = rows.filter(function (r) {
                return r.querySelector('.student-promote-checkbox').checked;
            }).length;

            if (selectedCount === 0) {
                e.preventDefault();
                alert('Please select at least one student to promote or transfer.');
                return;
            }

            var destLabel = targetClassSelect && targetClassSelect.selectedIndex > 0
                ? targetClassSelect.options[targetClassSelect.selectedIndex].text.trim()
                : 'the selected class';

            if (!confirm('Are you sure you want to promote/transfer ' + selectedCount + ' selected student(s) to ' + destLabel + '?')) {
                e.preventDefault();
            }
        });
    }

    updateSummary();
});
</script>
