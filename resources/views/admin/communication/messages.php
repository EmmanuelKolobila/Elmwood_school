<?php
use App\Helpers\View;
?>
<div class="row align-items-center mb-4">
    <div class="col-md-7">
        <h2 class="h4 fw-bold mb-1" style="color: var(--eis-primary);">
            <i class="fa-solid fa-bullhorn me-2"></i>Bulk Messaging &amp; Announcements
        </h2>
        <p class="text-muted small mb-0">Dispatch targeted broadcast communications to parents, teachers, and staff</p>
    </div>
    <div class="col-md-5 text-md-end mt-3 mt-md-0 d-flex gap-2 justify-content-md-end">
        <button type="button" class="btn btn-primary-eis shadow-sm" data-bs-toggle="modal" data-bs-target="#composeModal">
            <i class="fa-solid fa-paper-plane me-1"></i> Compose Broadcast
        </button>
        <a href="<?= View::url('/admin/communication/announcements') ?>" class="btn btn-outline-secondary">
            <i class="fa-solid fa-newspaper me-1"></i> Notice Board
        </a>
    </div>
</div>

<!-- Dispatched Messages Table -->
<div class="card border-0 shadow-sm rounded-4 bg-white overflow-hidden mb-4">
    <div class="card-header bg-white border-0 py-3 px-4 d-flex justify-content-between align-items-center">
        <div>
            <h5 class="fw-bold mb-0" style="color: var(--eis-primary);">Dispatched Broadcast Log</h5>
            <small class="text-muted">Showing latest <?= count($messages) ?> communication broadcasts</small>
        </div>
    </div>
    <div class="card-body p-0">
        <?php if (empty($messages)): ?>
            <div class="text-center py-5 text-muted">
                <i class="fa-solid fa-envelopes-bulk fa-3x mb-3 text-muted"></i>
                <p class="mb-0">No broadcast messages dispatched yet.</p>
                <button type="button" class="btn btn-sm btn-primary-eis mt-2" data-bs-toggle="modal" data-bs-target="#composeModal">
                    <i class="fa-solid fa-plus me-1"></i> Send First Broadcast
                </button>
            </div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0" style="font-size: 0.88rem;">
                    <thead class="table-light" style="font-size: 0.76rem; text-transform: uppercase;">
                        <tr>
                            <th class="ps-4">Dispatched</th>
                            <th>Message Subject</th>
                            <th>Audience</th>
                            <th>Read Rate</th>
                            <th class="text-end pe-4">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($messages as $m): ?>
                            <tr>
                                <td class="ps-4">
                                    <div class="fw-semibold text-dark">
                                        <i class="fa-regular fa-clock me-1 text-muted"></i><?= date('d M Y, H:i', strtotime($m['created_at'])) ?>
                                    </div>
                                    <small class="text-muted">By <?= View::e($m['sender_first_name'] . ' ' . $m['sender_last_name']) ?></small>
                                </td>
                                <td>
                                    <div class="fw-bold text-dark"><?= View::e($m['title']) ?></div>
                                    <small class="text-muted d-block">
                                        <?= View::e(substr(strip_tags($m['content']), 0, 80)) ?>...
                                    </small>
                                </td>
                                <td>
                                    <span class="badge bg-light text-dark border mb-1"><?= View::e($m['recipient_group']) ?></span>
                                    <div>
                                        <?php if (!empty($m['class_name'])): ?>
                                            <span class="badge bg-primary-subtle text-primary border border-primary-subtle">
                                                <?= View::e($m['class_name']) ?> (<?= View::e($m['class_nickname'] ?: 'Class') ?>)
                                            </span>
                                        <?php else: ?>
                                            <span class="text-muted small">School-wide</span>
                                        <?php endif; ?>
                                    </div>
                                </td>
                                <td>
                                    <?php 
                                        $tot = (int)$m['total_recipients'];
                                        $rd = (int)$m['read_count'];
                                        $pct = $tot > 0 ? round(($rd / $tot) * 100) : 0;
                                    ?>
                                    <div class="d-flex align-items-center gap-2">
                                        <div class="progress flex-grow-1" style="height: 6px; width: 60px;">
                                            <div class="progress-bar bg-success" style="width: <?= $pct ?>%;"></div>
                                        </div>
                                        <small class="fw-semibold text-dark"><?= $rd ?>/<?= $tot ?></small>
                                    </div>
                                </td>
                                <td class="text-end pe-4">
                                    <a href="<?= View::url('/admin/communication/messages/view/' . $m['id']) ?>" class="btn btn-sm btn-outline-secondary">
                                        <i class="fa-solid fa-eye me-1"></i> Receipts
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</div>

<!-- Modal: Compose Broadcast -->
<div class="modal fade" id="composeModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 shadow-lg rounded-4">
            <div class="modal-header border-0 pb-0">
                <h5 class="modal-title fw-bold" style="color: var(--eis-primary);">
                    <i class="fa-solid fa-paper-plane me-2"></i>Compose Communication Broadcast
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="<?= View::url('/admin/communication/messages/send') ?>" method="POST" enctype="multipart/form-data">
                <?= View::csrfField() ?>
                <div class="modal-body">
                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold small">Recipient Group <span class="text-danger">*</span></label>
                            <select name="recipient_group" id="recipient-group" class="form-select" onchange="toggleGroupOptions(this.value)" required>
                                <option value="All Parents">All Parents &amp; Guardians</option>
                                <option value="Class Parents">Parents of Specific Class</option>
                                <option value="Individual Parent">Individual Parent</option>
                                <option value="All Teachers">All Teachers &amp; Educators</option>
                                <option value="All Staff">All School Staff &amp; Operations</option>
                            </select>
                        </div>

                        <!-- Class Selector (conditionally visible) -->
                        <div class="col-md-6 d-none" id="class-select-box">
                            <label class="form-label fw-semibold small">Select Class</label>
                            <select name="class_id" class="form-select">
                                <option value="">Choose Class...</option>
                                <?php foreach ($classes as $c): ?>
                                    <option value="<?= $c['id'] ?>"><?= View::e($c['name']) ?> (<?= View::e($c['nickname'] ?: 'Class') ?>)</option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <!-- Individual Parent Selector (conditionally visible) -->
                        <div class="col-md-6 d-none" id="parent-select-box">
                            <label class="form-label fw-semibold small">Select Parent</label>
                            <select name="individual_user_id" class="form-select">
                                <option value="">Choose Parent...</option>
                                <?php foreach ($parents as $p): ?>
                                    <option value="<?= $p['user_id'] ?>"><?= View::e($p['first_name'] . ' ' . $p['last_name']) ?> (<?= View::e($p['email']) ?>)</option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold small">Broadcast Subject / Title <span class="text-danger">*</span></label>
                        <input type="text" name="title" class="form-control" placeholder="e.g. End of Term Arrangements &amp; Academic Dismissal Notice" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold small">Message Content <span class="text-danger">*</span></label>
                        <textarea name="content" class="form-control" rows="5" placeholder="Type official notice here..." required></textarea>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold small">Attachment (Optional: PDF circular, newsletter, or image)</label>
                        <input type="file" name="attachment" class="form-control" accept=".pdf,.doc,.docx,.jpg,.jpeg,.png,.zip">
                    </div>
                </div>
                <div class="modal-footer border-0 pt-0">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary-eis px-4">
                        <i class="fa-solid fa-paper-plane me-1"></i> Dispatch Broadcast
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    function toggleGroupOptions(val) {
        var classBox = document.getElementById('class-select-box');
        var parentBox = document.getElementById('parent-select-box');

        if (val === 'Class Parents') {
            classBox.classList.remove('d-none');
            parentBox.classList.add('d-none');
        } else if (val === 'Individual Parent') {
            classBox.classList.add('d-none');
            parentBox.classList.remove('d-none');
        } else {
            classBox.classList.add('d-none');
            parentBox.classList.add('d-none');
        }
    }
</script>
