<?php
use App\Helpers\View;
use App\Helpers\Session;
?>
<div class="row align-items-center mb-4">
    <div class="col-md-7">
        <h2 class="h4 fw-bold mb-1" style="color: var(--eis-primary);">
            <i class="fa-solid fa-file-invoice-dollar me-2"></i>Fee Notices & Term Invoices
        </h2>
        <p class="text-muted small mb-0">
            Publish official fee notices, broadcast term dues to parent portals, and generate student billing records
        </p>
    </div>
    <div class="col-md-5 text-md-end mt-3 mt-md-0 d-flex gap-2 justify-content-md-end">
        <button type="button" class="btn btn-primary-eis shadow-sm" data-bs-toggle="modal" data-bs-target="#newNoticeModal">
            <i class="fa-solid fa-plus me-1"></i> Issue Fee Notice
        </button>
        <a href="<?= View::url('/admin/fees') ?>" class="btn btn-light border">
            <i class="fa-solid fa-arrow-left me-1"></i> Dashboard
        </a>
    </div>
</div>

<!-- Fee Notices Table Card -->
<div class="card border-0 shadow-sm rounded-4 bg-white overflow-hidden mb-4">
    <div class="card-header bg-white border-0 py-3 px-4 d-flex justify-content-between align-items-center">
        <h5 class="fw-bold mb-0" style="color: var(--eis-primary);">Issued Fee Notices</h5>
        <span class="badge bg-light text-muted border"><?= count($notices) ?> notices issued</span>
    </div>
    <div class="card-body p-0">
        <?php if (empty($notices)): ?>
            <div class="text-center py-5">
                <i class="fa-solid fa-file-invoice text-muted fa-3x mb-3"></i>
                <p class="text-muted">No fee notices published yet. Click "Issue Fee Notice" to broadcast term invoices.</p>
            </div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light" style="font-size: 0.78rem; text-transform: uppercase;">
                        <tr>
                            <th class="ps-4">Notice Ref &amp; Title</th>
                            <th>Target &amp; Due Date</th>
                            <th>Amount (GHA)</th>
                            <th>Students</th>
                            <th class="text-end pe-4">Collected &amp; Progress</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($notices as $nt): ?>
                            <?php
                                $expected = (float)$nt['total_expected'];
                                $collected = (float)$nt['total_collected'];
                                $pct = $expected > 0 ? round(($collected / $expected) * 100, 1) : 0.0;
                            ?>
                            <tr>
                                <td class="ps-4">
                                    <div class="fw-bold text-dark"><?= View::e($nt['title']) ?></div>
                                    <small class="text-muted"><?= View::e($nt['notice_number']) ?> &bull; <?= View::e($nt['term_name']) ?></small>
                                </td>
                                <td>
                                    <span class="badge bg-light text-dark border mb-1">
                                        <?= View::e($nt['target_type']) ?>
                                    </span>
                                    <div class="small text-muted">Due: <?= date('d M Y', strtotime($nt['due_date'])) ?></div>
                                </td>
                                <td>
                                    <strong>GHA <?= number_format((float)$nt['amount']) ?></strong>
                                </td>
                                <td>
                                    <span class="fw-semibold text-dark"><?= (int)$nt['billed_students_count'] ?></span> students
                                </td>
                                <td class="text-end pe-4">
                                    <div class="text-success fw-bold mb-1">GHA <?= number_format($collected) ?></div>
                                    <div class="d-inline-flex align-items-center gap-2">
                                        <div class="progress" style="height: 6px; width: 60px;">
                                            <div class="progress-bar bg-success" style="width: <?= $pct ?>%;"></div>
                                        </div>
                                        <small class="fw-bold"><?= $pct ?>%</small>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</div>

<!-- Modal: New Fee Notice -->
<div class="modal fade" id="newNoticeModal" tabindex="-1" aria-labelledby="newNoticeModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 shadow rounded-4">
            <form method="POST" action="<?= View::url('/admin/fees/notices/store') ?>">
                <input type="hidden" name="csrf_token" value="<?= View::e(Session::getCsrfToken()) ?>">
                
                <div class="modal-header border-0 pt-4 px-4 pb-0">
                    <h5 class="modal-title fw-bold" id="newNoticeModalLabel" style="color: var(--eis-primary);">
                        <i class="fa-solid fa-bullhorn me-2"></i>Issue Term Fee Notice & Generate Invoices
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Notice Title <span class="text-danger">*</span></label>
                        <input type="text" name="title" class="form-control" placeholder="e.g. Term 1 2025/2026 Tuition & Facility Fee Notice" required>
                    </div>

                    <div class="row g-2 mb-3">
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Target Students <span class="text-danger">*</span></label>
                            <select name="target_type" id="targetTypeSelect" class="form-select" onchange="handleTargetChange(this)" required>
                                <option value="All Parents">All Active Students (School-wide)</option>
                                <option value="Class">Specific Class Only</option>
                            </select>
                        </div>
                        <div class="col-md-6" id="targetClassDiv" style="display: none;">
                            <label class="form-label small fw-semibold">Select Class</label>
                            <select name="target_class_id" class="form-select">
                                <option value="">-- Choose Class --</option>
                                <?php foreach ($classes as $c): ?>
                                    <option value="<?= $c['id'] ?>"><?= View::e($c['name']) ?> (<?= View::e($c['nickname'] ?: 'Class') ?>)</option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>

                    <div class="row g-2 mb-3">
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Invoice Amount per Student (GHA) <span class="text-danger">*</span></label>
                            <input type="number" step="1000" min="0" name="amount" class="form-control" placeholder="e.g. 2400000" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Payment Due Date <span class="text-danger">*</span></label>
                            <input type="date" name="due_date" class="form-control" value="<?= date('Y-m-d', strtotime('+30 days')) ?>" required>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Description / Purpose</label>
                        <textarea name="description" class="form-control" rows="2" placeholder="Breakdown of fee components e.g. Tuition: 1,800,000 | Meals: 400,000 | Development: 200,000"></textarea>
                    </div>

                    <div class="mb-2">
                        <label class="form-label small fw-semibold">Official Bank Deposit / Wire Instructions</label>
                        <textarea name="payment_instructions" class="form-control" rows="4">Bank Name: Standard Chartered Bank Uganda
Account Name: Elmwood International School
Account Number: 0100 2345 6789 00
Branch: Speke Road, Kampala
Swift Code: SCBLUGKX
Reference: Please quote Student ID & Student Full Name on all bank slips/transfers.</textarea>
                    </div>
                </div>

                <div class="modal-footer border-0 pb-4 px-4 pt-0">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary-eis">
                        <i class="fa-solid fa-paper-plane me-1"></i> Issue & Generate Invoices
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function handleTargetChange(sel) {
    const div = document.getElementById('targetClassDiv');
    if (sel.value === 'Class') {
        div.style.display = 'block';
    } else {
        div.style.display = 'none';
    }
}
</script>
