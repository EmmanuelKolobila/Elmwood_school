<?php
use App\Helpers\View;
use App\Models\LiveActivityPost;

$statusMeta = LiveActivityPost::STATUS_META;
?>
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <div>
        <h3 class="fw-bold mb-1" style="color:#5d7936;"><i class="fa-solid fa-newspaper me-2"></i><?= View::e($pageHeading ?? 'Activity Posts') ?></h3>
        <p class="text-muted small mb-0">Inspect pictures, play uploaded videos, verify student consent tags, and approve or moderate posts.</p>
    </div>
    <div class="d-flex flex-wrap gap-2">
        <a href="<?= View::url('/admin/live-activities/posts') ?>" class="btn btn-sm btn-outline-secondary">All Posts</a>
        <a href="<?= View::url('/admin/live-activities/approvals') ?>" class="btn btn-sm btn-warning">Pending Approvals</a>
        <a href="<?= View::url('/admin/live-activities/published') ?>" class="btn btn-sm btn-outline-success">Published</a>
        <a href="<?= View::url('/admin/live-activities/archived') ?>" class="btn btn-sm btn-outline-dark">Archived</a>
    </div>
</div>

<?php if (empty($forcedStatus)): ?>
    <div class="card border-0 shadow-sm mb-3" style="border-radius:14px;">
        <div class="card-body">
            <form method="GET" action="<?= View::url('/admin/live-activities/posts') ?>" class="row g-2 align-items-end">
                <div class="col-md-3">
                    <label class="form-label small fw-semibold text-muted mb-1">Search</label>
                    <input type="text" name="search" value="<?= View::e($filters['search'] ?? '') ?>" class="form-control form-control-sm" placeholder="Title, code, description...">
                </div>
                <div class="col-md-2">
                    <label class="form-label small fw-semibold text-muted mb-1">Class</label>
                    <select name="class_id" class="form-select form-select-sm">
                        <option value="">All Classes</option>
                        <?php foreach ($classes as $cl): ?>
                            <option value="<?= (int)$cl['id'] ?>" <?= (int)($filters['class_id'] ?? 0) === (int)$cl['id'] ? 'selected' : '' ?>><?= View::e($cl['nickname'] ?: $cl['name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label small fw-semibold text-muted mb-1">Category</label>
                    <select name="category_id" class="form-select form-select-sm">
                        <option value="">All Categories</option>
                        <?php foreach ($categories as $cat): ?>
                            <option value="<?= (int)$cat['id'] ?>" <?= (int)($filters['category_id'] ?? 0) === (int)$cat['id'] ? 'selected' : '' ?>><?= View::e($cat['name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label small fw-semibold text-muted mb-1">Status</label>
                    <select name="status" class="form-select form-select-sm">
                        <option value="">All Statuses</option>
                        <?php foreach ($statusMeta as $sk => $sm): ?>
                            <option value="<?= View::e($sk) ?>" <?= ($filters['status'] ?? '') === $sk ? 'selected' : '' ?>><?= View::e($sm['label']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-3 d-flex gap-2">
                    <button type="submit" class="btn btn-sm text-white fw-semibold flex-grow-1" style="background:#5d7936;">Apply Filters</button>
                    <a href="<?= View::url('/admin/live-activities/posts') ?>" class="btn btn-sm btn-outline-secondary">Reset</a>
                </div>
            </form>
        </div>
    </div>
<?php endif; ?>

<?php if (empty($posts)): ?>
    <div class="card border-0 shadow-sm text-center py-5" style="border-radius:14px;">
        <i class="fa-regular fa-images text-muted fa-3x mb-2"></i>
        <h5 class="fw-bold">No Matching Activity Posts</h5>
        <p class="text-muted small mb-0">No activity posts matched this queue or filter selection.</p>
    </div>
<?php else: ?>
    <div class="row g-4">
        <?php foreach ($posts as $p):
            $sm = $statusMeta[$p['status']] ?? ['label' => $p['status'], 'badge' => 'secondary'];
            $consentBlockedCount = 0;
            foreach ($p['students'] as $st) {
                if (($st['live_consent_status'] ?? 'Pending') !== 'Granted') $consentBlockedCount++;
            }
        ?>
            <div class="col-12">
                <div class="card border-0 shadow-sm" style="border-radius:16px;">
                    <div class="card-header bg-white py-3 d-flex flex-wrap justify-content-between align-items-center gap-2">
                        <div>
                            <div class="d-flex flex-wrap align-items-center gap-2">
                                <span class="badge bg-<?= $sm['badge'] ?>"><?= View::e($sm['label']) ?></span>
                                <?php if (!empty($p['is_featured'])): ?>
                                    <span class="badge bg-info text-dark"><i class="fa-solid fa-star me-1"></i>Featured</span>
                                <?php endif; ?>
                                <code><?= View::e($p['post_code']) ?></code>
                                <h5 class="fw-bold mb-0"><?= View::e($p['title']) ?></h5>
                            </div>
                            <div class="small text-muted mt-1">
                                <strong><?= View::e($p['class_nickname'] ?: $p['class_name']) ?></strong> &bull;
                                <?= View::e($p['category_name']) ?> &bull;
                                <?= View::formatDate($p['activity_date']) ?> &bull;
                                Posted by <?= View::e($p['creator_first'] . ' ' . $p['creator_last']) ?> &bull;
                                Views: <?= (int)$p['view_count'] ?>
                            </div>
                        </div>

                        <div class="d-flex flex-wrap gap-2">
                            <form method="POST" action="<?= View::url('/admin/live-activities/posts/moderate/' . (int)$p['id']) ?>">
                                <?= View::csrfField() ?>
                                <input type="hidden" name="action" value="toggle_featured">
                                <button type="submit" class="btn btn-sm btn-outline-info">
                                    <i class="fa-solid fa-star me-1"></i><?= !empty($p['is_featured']) ? 'Unfeature' : 'Feature' ?>
                                </button>
                            </form>
                            <?php if ($p['status'] !== 'ARCHIVED'): ?>
                                <form method="POST" action="<?= View::url('/admin/live-activities/posts/moderate/' . (int)$p['id']) ?>">
                                    <?= View::csrfField() ?>
                                    <input type="hidden" name="action" value="archive">
                                    <button type="submit" class="btn btn-sm btn-outline-dark"><i class="fa-solid fa-box-archive me-1"></i>Archive</button>
                                </form>
                            <?php else: ?>
                                <form method="POST" action="<?= View::url('/admin/live-activities/posts/moderate/' . (int)$p['id']) ?>">
                                    <?= View::csrfField() ?>
                                    <input type="hidden" name="action" value="restore">
                                    <button type="submit" class="btn btn-sm btn-outline-success">Restore</button>
                                </form>
                            <?php endif; ?>
                        </div>
                    </div>

                    <div class="card-body">
                        <p class="mb-2"><?= nl2br(View::e($p['description'])) ?></p>
                        <?php if (!empty($p['teacher_note'])): ?>
                            <div class="alert alert-light border py-2 px-3 small mb-3">
                                <strong>Teacher Note:</strong> <?= View::e($p['teacher_note']) ?>
                            </div>
                        <?php endif; ?>

                        <!-- Consent Verification Strip -->
                        <div class="p-2 rounded mb-3" style="background:#fafaea; border:1px solid #e5e7eb;">
                            <div class="d-flex flex-wrap justify-content-between align-items-center mb-1">
                                <span class="small fw-bold" style="color:#5d7936;">
                                    Tagged Students (<?= count($p['students']) ?>) — Scope: <?= View::e(str_replace('_', ' ', ucfirst($p['share_scope']))) ?>
                                </span>
                                <?php if ($consentBlockedCount > 0): ?>
                                    <span class="badge bg-danger"><i class="fa-solid fa-triangle-exclamation me-1"></i><?= $consentBlockedCount ?> student(s) lack Granted consent!</span>
                                <?php else: ?>
                                    <span class="badge bg-success"><i class="fa-solid fa-shield-check me-1"></i>All Students Consented</span>
                                <?php endif; ?>
                            </div>
                            <div class="d-flex flex-wrap gap-1">
                                <?php foreach ($p['students'] as $st):
                                    $cs = $st['live_consent_status'] ?? 'Pending';
                                    $clsBadge = $cs === 'Granted' ? 'bg-success-subtle text-success border border-success-subtle' : 'bg-danger-subtle text-danger border border-danger-subtle';
                                ?>
                                    <span class="badge <?= $clsBadge ?>"><?= View::e($st['first_name'] . ' ' . $st['last_name'] . ' (' . $cs . ')') ?></span>
                                <?php endforeach; ?>
                            </div>
                        </div>

                        <!-- Media Preview Grid -->
                        <?php if (!empty($p['media'])): ?>
                            <div class="row g-2 mb-3">
                                <?php foreach ($p['media'] as $m): ?>
                                    <div class="col-6 col-md-4 col-lg-3">
                                        <div class="border rounded p-2 h-100 d-flex flex-column justify-content-between bg-light">
                                            <?php if ($m['media_type'] === 'image'): ?>
                                                <a href="<?= View::url('/live-activities/media/' . (int)$m['id']) ?>" target="_blank">
                                                    <img src="<?= View::url('/live-activities/media/' . (int)$m['id'] . (!empty($m['thumbnail_path']) ? '?thumb=1' : '')) ?>"
                                                         alt="Activity image" class="img-fluid rounded w-100" style="height:150px; object-fit:cover;">
                                                </a>
                                            <?php else: ?>
                                                <video controls preload="metadata" class="w-100 rounded" style="height:150px; background:#000;"
                                                       <?= !empty($m['thumbnail_path']) ? 'poster="' . View::url('/live-activities/media/' . (int)$m['id'] . '?thumb=1') . '"' : '' ?>>
                                                    <source src="<?= View::url('/live-activities/media/' . (int)$m['id']) ?>" type="<?= View::e($m['mime_type']) ?>">
                                                </video>
                                            <?php endif; ?>
                                            <div class="d-flex justify-content-between align-items-center mt-2 gap-1">
                                                <small class="text-muted text-truncate"><?= View::e($m['original_filename']) ?></small>
                                                <form method="POST" action="<?= View::url('/admin/live-activities/media/moderate/' . (int)$m['id']) ?>" onsubmit="return confirm('Remove this media item from parent view?');">
                                                    <?= View::csrfField() ?>
                                                    <input type="hidden" name="status" value="removed">
                                                    <button type="submit" class="btn btn-xs btn-outline-danger" title="Remove Media"><i class="fa-solid fa-trash"></i></button>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>

                        <!-- Approval / Moderation Controls -->
                        <?php if (in_array($p['status'], ['PENDING_APPROVAL', 'DRAFT', 'RETURNED'], true)): ?>
                            <form method="POST" action="<?= View::url('/admin/live-activities/posts/moderate/' . (int)$p['id']) ?>" class="p-3 rounded" style="background:#f2f8ea; border:1px solid #c9deb0;">
                                <?= View::csrfField() ?>
                                <div class="row g-2 align-items-center">
                                    <div class="col-md-6">
                                        <input type="text" name="notes" class="form-control form-control-sm" placeholder="Internal admin notes or feedback to teacher...">
                                    </div>
                                    <div class="col-md-6 d-flex flex-wrap gap-2">
                                        <button type="submit" name="action" value="approve" class="btn btn-sm text-white fw-semibold" style="background:#5d7936;">
                                            <i class="fa-solid fa-check me-1"></i> Approve &amp; Publish to Parents
                                        </button>
                                        <button type="submit" name="action" value="return" class="btn btn-sm btn-outline-primary">
                                            <i class="fa-solid fa-rotate-left me-1"></i> Request Corrections
                                        </button>
                                        <button type="submit" name="action" value="reject" class="btn btn-sm btn-outline-danger">
                                            <i class="fa-solid fa-xmark me-1"></i> Reject
                                        </button>
                                    </div>
                                </div>
                            </form>
                        <?php endif; ?>

                        <!-- Comments Moderation -->
                        <?php if (!empty($p['comments'])): ?>
                            <div class="mt-3 pt-2 border-top">
                                <div class="small fw-bold text-muted mb-2">Parent &amp; Teacher Comments (<?= count($p['comments']) ?>)</div>
                                <?php foreach ($p['comments'] as $cm): ?>
                                    <div class="d-flex justify-content-between align-items-start py-1 border-bottom small">
                                        <div>
                                            <strong><?= View::e($cm['first_name'] . ' ' . $cm['last_name']) ?></strong>
                                            <span class="badge bg-light text-dark border ms-1"><?= View::e($cm['user_role']) ?></span>
                                            <span class="badge bg-<?= $cm['status'] === 'visible' ? 'success' : 'secondary' ?> ms-1"><?= View::e($cm['status']) ?></span>:
                                            <?= View::e($cm['comment_text']) ?>
                                        </div>
                                        <form method="POST" action="<?= View::url('/admin/live-activities/comments/moderate/' . (int)$cm['id']) ?>" class="d-flex gap-1">
                                            <?= View::csrfField() ?>
                                            <?php if ($cm['status'] !== 'visible'): ?>
                                                <button type="submit" name="status" value="visible" class="btn btn-xs btn-outline-success">Show</button>
                                            <?php else: ?>
                                                <button type="submit" name="status" value="hidden" class="btn btn-xs btn-outline-warning">Hide</button>
                                            <?php endif; ?>
                                            <button type="submit" name="status" value="deleted" class="btn btn-xs btn-outline-danger">Delete</button>
                                        </form>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>
