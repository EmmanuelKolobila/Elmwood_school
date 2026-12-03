<?php
use App\Helpers\View;
use App\Helpers\Auth;

$isReception = Auth::hasRole('receptionist');
?>
<div class="row align-items-center mb-3 mb-sm-4 gap-2">
    <div class="col-12 col-md-7">
        <h4 class="fw-bold mb-1 d-flex align-items-center gap-2" style="color: var(--eis-primary);">
            <i class="fa-solid fa-clipboard-check"></i>
            <span><?= $isReception ? 'Reception' : 'Gate' ?> Verification Audit Trail</span>
        </h4>
        <p class="text-muted small mb-0">Chronological logs of student pickups, QR scans, and confirmed handovers</p>
    </div>
    <div class="col-12 col-md-5 d-flex gap-2 justify-content-start justify-content-md-end">
        <a href="<?= View::url('/security/scanner') ?>" class="btn btn-sm btn-success fw-semibold">
            <i class="fa-solid fa-qrcode me-1"></i> Live Scanner
        </a>
        <button onclick="window.print()" class="btn btn-sm btn-light border fw-semibold">
            <i class="fa-solid fa-print me-1"></i> Print
        </button>
    </div>
</div>

<div class="card border-0 shadow-sm rounded-4 bg-white overflow-hidden mb-4">
    <div class="card-header bg-white border-0 py-3 px-3 px-sm-4 d-flex justify-content-between align-items-center flex-wrap gap-2">
        <div>
            <h6 class="fw-bold mb-0 text-dark" style="color: var(--eis-primary);">Gate Verification Records</h6>
            <small class="text-muted">Showing latest <?= count($logs) ?> handover records</small>
        </div>
        <!-- Quick search filter -->
        <div class="w-100 w-sm-auto mt-2 mt-sm-0" style="max-width: 280px;">
            <div class="input-group input-group-sm">
                <span class="input-group-text bg-light text-muted border-end-0"><i class="fa-solid fa-magnifying-glass"></i></span>
                <input type="text" id="audit-search" onkeyup="filterAuditLogs()" class="form-control border-start-0" placeholder="Filter student, guardian...">
            </div>
        </div>
    </div>

    <div class="card-body p-0">
        <?php if (empty($logs)): ?>
            <div class="text-center py-5 text-muted">
                <i class="fa-solid fa-clipboard-list fa-3x mb-3 text-muted opacity-50"></i>
                <p class="mb-0">No pickup verification events recorded yet.</p>
            </div>
        <?php else: ?>
            <!-- Mobile Card View (< 768px) -->
            <div class="d-block d-md-none p-2 p-sm-3" id="audit-mobile-container">
                <?php foreach ($logs as $log): ?>
                    <?php 
                        $stuName = $log['student_first_name'] . ' ' . $log['student_last_name'];
                        $guardianName = $log['person_name'] ?: ($log['parent_first_name'] . ' ' . $log['parent_last_name']);
                        $searchStr = strtolower($stuName . ' ' . $guardianName . ' ' . ($log['student_code'] ?? ''));
                    ?>
                    <div class="p-3 mb-2 rounded-3 border bg-white shadow-sm audit-log-item" data-search="<?= View::e($searchStr) ?>">
                        <div class="d-flex justify-content-between align-items-center mb-2 pb-2 border-bottom">
                            <span class="small fw-semibold text-muted">
                                <i class="fa-regular fa-clock me-1"></i><?= date('d M Y, H:i', strtotime($log['verified_at'])) ?>
                            </span>
                            <span class="badge bg-success-subtle text-success border border-success-subtle">
                                <i class="fa-solid fa-circle-check me-1"></i> Valid
                            </span>
                        </div>
                        <div class="mb-2">
                            <div class="fw-bold text-dark fs-6"><?= View::e($stuName) ?></div>
                            <div class="d-flex align-items-center gap-2 mt-1">
                                <span class="badge bg-light text-dark border" style="font-size: 0.72rem;"><?= View::e($log['class_nickname'] ?: $log['class_name']) ?></span>
                                <small class="text-muted" style="font-size: 0.75rem;"><?= View::e($log['student_code']) ?></small>
                            </div>
                        </div>
                        <div class="small text-muted mb-2 bg-light p-2 rounded-2">
                            <div><strong>Guardian:</strong> <?= View::e($guardianName) ?> <span class="badge bg-white text-dark border ms-1"><?= View::e($log['person_relation'] ?: 'Parent') ?></span></div>
                            <?php if (!empty($log['person_phone'])): ?>
                                <div class="mt-1">
                                    <i class="fa-solid fa-phone me-1 text-muted"></i>
                                    <a href="tel:<?= preg_replace('/[^0-9+]/', '', $log['person_phone']) ?>" class="text-decoration-none text-dark fw-semibold">
                                        <?= View::e($log['person_phone']) ?>
                                    </a>
                                </div>
                            <?php endif; ?>
                            <div class="mt-1 text-truncate">
                                <strong>Officer:</strong> <?= View::e($log['officer_first_name'] . ' ' . $log['officer_last_name']) ?>
                            </div>
                        </div>
                        <?php if (!empty($log['notes'])): ?>
                            <div class="text-muted small fst-italic">
                                <i class="fa-solid fa-note-sticky me-1 text-secondary"></i> <?= View::e($log['notes']) ?>
                            </div>
                        <?php endif; ?>
                    </div>
                <?php endforeach; ?>
            </div>

            <!-- Desktop Table View (>= 768px) -->
            <div class="table-responsive d-none d-md-block">
                <table class="table table-hover align-middle mb-0" style="font-size: 0.88rem;">
                    <thead class="table-light" style="font-size: 0.75rem; text-transform: uppercase;">
                        <tr>
                            <th class="ps-4">Timestamp</th>
                            <th>Student &amp; Class</th>
                            <th>Pickup Collector</th>
                            <th>Gate Officer</th>
                            <th>Result</th>
                            <th class="pe-4">Handover Notes</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($logs as $log): ?>
                            <?php 
                                $stuName = $log['student_first_name'] . ' ' . $log['student_last_name'];
                                $guardianName = $log['person_name'] ?: ($log['parent_first_name'] . ' ' . $log['parent_last_name']);
                                $searchStr = strtolower($stuName . ' ' . $guardianName . ' ' . ($log['student_code'] ?? ''));
                            ?>
                            <tr class="audit-log-row" data-search="<?= View::e($searchStr) ?>">
                                <td class="ps-4 fw-semibold text-dark">
                                    <div><i class="fa-regular fa-clock me-1 text-muted"></i><?= date('d M Y', strtotime($log['verified_at'])) ?></div>
                                    <small class="text-muted font-monospace"><?= date('H:i', strtotime($log['verified_at'])) ?></small>
                                </td>
                                <td>
                                    <div class="fw-bold text-dark"><?= View::e($stuName) ?></div>
                                    <small class="text-muted">
                                        <span class="font-monospace"><?= View::e($log['student_code']) ?></span>
                                        &bull; <?= View::e($log['class_nickname'] ?: $log['class_name']) ?>
                                    </small>
                                </td>
                                <td>
                                    <div class="fw-semibold text-dark"><?= View::e($guardianName) ?></div>
                                    <small class="text-muted">
                                        <?= View::e($log['person_relation'] ?: 'Parent') ?>
                                        <?php if (!empty($log['person_phone'])): ?>
                                            &bull; <?= View::e($log['person_phone']) ?>
                                        <?php endif; ?>
                                    </small>
                                </td>
                                <td>
                                    <span class="small fw-semibold text-dark">
                                        <i class="fa-solid fa-user-shield me-1 text-success"></i>
                                        <?= View::e($log['officer_first_name'] . ' ' . $log['officer_last_name']) ?>
                                    </span>
                                </td>
                                <td>
                                    <span class="badge bg-success-subtle text-success border border-success-subtle">
                                        <i class="fa-solid fa-circle-check me-1"></i> Valid
                                    </span>
                                </td>
                                <td class="pe-4 small text-muted">
                                    <?= View::e($log['notes'] ?: 'Verified and safely released') ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</div>

<script>
    function filterAuditLogs() {
        var q = (document.getElementById('audit-search')?.value || '').toLowerCase().trim();
        
        // Filter mobile cards
        document.querySelectorAll('.audit-log-item').forEach(function(el) {
            var s = el.getAttribute('data-search') || '';
            el.style.display = (!q || s.includes(q)) ? '' : 'none';
        });

        // Filter desktop table rows
        document.querySelectorAll('.audit-log-row').forEach(function(el) {
            var s = el.getAttribute('data-search') || '';
            el.style.display = (!q || s.includes(q)) ? '' : 'none';
        });
    }
</script>