<?php
use App\Helpers\View;
use App\Models\LiveActivityPost;

$k = $analytics['kpis'] ?? [];
$statusMeta = LiveActivityPost::STATUS_META;
?>
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <div>
        <h3 class="fw-bold mb-1" style="color:#5d7936;"><i class="fa-solid fa-camera-retro me-2"></i>Live School Activities Dashboard</h3>
        <p class="text-muted small mb-0">Real-time overview of classroom captures, video moments, parent engagement, consent compliance &amp; storage.</p>
    </div>
    <div class="d-flex flex-wrap gap-2">
        <a href="<?= View::url('/admin/live-activities/approvals') ?>" class="btn btn-sm btn-warning fw-semibold">
            <i class="bi bi-check2-circle me-1"></i> Pending Approvals (<?= (int)($k['pending_posts'] ?? 0) ?>)
        </a>
        <a href="<?= View::url('/admin/live-activities/settings') ?>" class="btn btn-sm btn-outline-success">
            <i class="bi bi-sliders me-1"></i> Settings
        </a>
    </div>
</div>

<!-- Filter Bar -->
<div class="card border-0 shadow-sm mb-4" style="border-radius:14px;">
    <div class="card-body">
        <form method="GET" action="<?= View::url('/admin/live-activities/dashboard') ?>" class="row g-2 align-items-end">
            <div class="col-md-2">
                <label class="form-label small fw-semibold text-muted mb-1">Academic Year</label>
                <select name="academic_year_id" class="form-select form-select-sm">
                    <option value="">All Years</option>
                    <?php foreach ($years as $y): ?>
                        <option value="<?= (int)$y['id'] ?>" <?= (int)($filters['academic_year_id'] ?? 0) === (int)$y['id'] ? 'selected' : '' ?>><?= View::e($y['name']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label small fw-semibold text-muted mb-1">Term</label>
                <select name="term_id" class="form-select form-select-sm">
                    <option value="">All Terms</option>
                    <?php foreach ($terms as $t): ?>
                        <option value="<?= (int)$t['id'] ?>" <?= (int)($filters['term_id'] ?? 0) === (int)$t['id'] ? 'selected' : '' ?>><?= View::e($t['name']) ?></option>
                    <?php endforeach; ?>
                </select>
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
            <div class="col-md-2 d-flex gap-1">
                <button type="submit" class="btn btn-sm text-white fw-semibold flex-grow-1" style="background:#5d7936;">Filter</button>
                <a href="<?= View::url('/admin/live-activities/dashboard') ?>" class="btn btn-sm btn-outline-secondary">Reset</a>
            </div>
            <div class="col-md-3">
                <label class="form-label small fw-semibold text-muted mb-1">Teacher</label>
                <select name="teacher_id" class="form-select form-select-sm">
                    <option value="">All Teachers</option>
                    <?php foreach ($teachers as $tr): ?>
                        <option value="<?= (int)$tr['teacher_id'] ?>" <?= (int)($filters['teacher_id'] ?? 0) === (int)$tr['teacher_id'] ? 'selected' : '' ?>>
                            <?= View::e($tr['first_name'] . ' ' . $tr['last_name']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label small fw-semibold text-muted mb-1">From Date</label>
                <input type="date" name="date_from" value="<?= View::e($filters['date_from'] ?? '') ?>" class="form-control form-control-sm">
            </div>
            <div class="col-md-2">
                <label class="form-label small fw-semibold text-muted mb-1">To Date</label>
                <input type="date" name="date_to" value="<?= View::e($filters['date_to'] ?? '') ?>" class="form-control form-control-sm">
            </div>
        </form>
    </div>
</div>

<!-- KPI Metric Cards -->
<div class="row g-3 mb-4">
    <?php
        $cards = [
            ['label' => 'Total Posts',       'val' => (int)($k['total_posts'] ?? 0),     'icon' => 'fa-newspaper',      'color' => '#5d7936'],
            ['label' => 'Pictures Uploaded', 'val' => (int)($k['total_images'] ?? 0),    'icon' => 'fa-image',          'color' => '#2d7aa6'],
            ['label' => 'Videos Uploaded',   'val' => (int)($k['total_videos'] ?? 0),    'icon' => 'fa-video',          'color' => '#6c5ce7'],
            ['label' => 'Published Posts',   'val' => (int)($k['published_posts'] ?? 0), 'icon' => 'fa-circle-check',   'color' => '#198754'],
            ['label' => 'Pending Approval',  'val' => (int)($k['pending_posts'] ?? 0),   'icon' => 'fa-hourglass-half', 'color' => '#d97706'],
            ['label' => 'Rejected / Arch.',  'val' => (int)($k['rejected_posts'] ?? 0) . ' / ' . (int)($k['archived_posts'] ?? 0), 'icon' => 'fa-box-archive', 'color' => '#6b7280'],
            ['label' => 'Active Teachers',   'val' => (int)($k['active_teachers'] ?? 0) . ' / ' . (int)($k['active_classes'] ?? 0) . ' Cls', 'icon' => 'fa-chalkboard-user', 'color' => '#5d7936'],
            ['label' => 'Parent Views',      'val' => (int)($k['parent_views'] ?? 0),    'icon' => 'fa-eye',            'color' => '#0284c7'],
            ['label' => 'Storage Used',      'val' => $k['formatted_storage'] ?? '0 B',  'icon' => 'fa-hard-drive',     'color' => '#4a622a'],
        ];
    ?>
    <?php foreach ($cards as $c): ?>
        <div class="col-6 col-md-4 col-xl-3">
            <div class="card border-0 shadow-sm h-100" style="border-radius:14px; border-left:4px solid <?= $c['color'] ?> !important;">
                <div class="card-body py-3 d-flex justify-content-between align-items-center">
                    <div>
                        <div class="small text-muted fw-semibold"><?= View::e($c['label']) ?></div>
                        <div class="fs-5 fw-bold mt-1" style="color:<?= $c['color'] ?>;"><?= View::e((string)$c['val']) ?></div>
                    </div>
                    <div class="rounded-circle d-flex align-items-center justify-content-center" style="width:40px;height:40px;background:#fafaea;color:<?= $c['color'] ?>;">
                        <i class="fa-solid <?= $c['icon'] ?>"></i>
                    </div>
                </div>
            </div>
        </div>
    <?php endforeach; ?>
</div>

<!-- Charts Grid -->
<div class="row g-3 mb-4">
    <div class="col-lg-6">
        <div class="card border-0 shadow-sm h-100" style="border-radius:14px;">
            <div class="card-header bg-white fw-bold py-2">Activities Shared Per Month</div>
            <div class="card-body"><canvas id="chartByMonth" height="140"></canvas></div>
        </div>
    </div>
    <div class="col-lg-6">
        <div class="card border-0 shadow-sm h-100" style="border-radius:14px;">
            <div class="card-header bg-white fw-bold py-2">Published vs Pending vs Rejected Posts</div>
            <div class="card-body"><canvas id="chartStatusSplit" height="140"></canvas></div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="card border-0 shadow-sm h-100" style="border-radius:14px;">
            <div class="card-header bg-white fw-bold py-2">Activities by Class</div>
            <div class="card-body"><canvas id="chartByClass" height="170"></canvas></div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="card border-0 shadow-sm h-100" style="border-radius:14px;">
            <div class="card-header bg-white fw-bold py-2">Activities by Category</div>
            <div class="card-body"><canvas id="chartByCat" height="170"></canvas></div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="card border-0 shadow-sm h-100" style="border-radius:14px;">
            <div class="card-header bg-white fw-bold py-2">Media Uploads by Teacher</div>
            <div class="card-body"><canvas id="chartByTeacher" height="170"></canvas></div>
        </div>
    </div>
</div>

<!-- Recent Activity Uploads -->
<div class="card border-0 shadow-sm" style="border-radius:14px;">
    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
        <h6 class="fw-bold mb-0">Recent Activity Uploads</h6>
        <a href="<?= View::url('/admin/live-activities/posts') ?>" class="btn btn-sm btn-outline-success">View All Posts</a>
    </div>
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0 small">
            <thead class="table-light">
                <tr>
                    <th>Post</th>
                    <th>Class &amp; Category</th>
                    <th>Teacher</th>
                    <th class="text-center">Media</th>
                    <th class="text-center">Students</th>
                    <th class="text-center">Views</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($recentPosts)): ?>
                    <tr><td colspan="7" class="text-center text-muted py-4">No activity posts uploaded yet.</td></tr>
                <?php else: ?>
                    <?php foreach ($recentPosts as $rp):
                        $sm = $statusMeta[$rp['status']] ?? ['label' => $rp['status'], 'badge' => 'secondary'];
                    ?>
                        <tr>
                            <td>
                                <div class="fw-semibold"><?= View::e($rp['title']) ?></div>
                                <small class="text-muted"><?= View::e($rp['post_code']) ?> &bull; <?= View::formatDate($rp['activity_date']) ?></small>
                            </td>
                            <td>
                                <div><?= View::e($rp['class_nickname'] ?: $rp['class_name']) ?></div>
                                <small class="text-muted"><?= View::e($rp['category_name']) ?></small>
                            </td>
                            <td><?= View::e($rp['creator_first'] . ' ' . $rp['creator_last']) ?></td>
                            <td class="text-center">
                                <span class="badge bg-light text-dark border"><i class="fa-regular fa-image me-1"></i><?= (int)$rp['image_count'] ?></span>
                                <span class="badge bg-light text-dark border"><i class="fa-solid fa-video me-1"></i><?= (int)$rp['video_count'] ?></span>
                            </td>
                            <td class="text-center"><?= (int)$rp['student_count'] ?></td>
                            <td class="text-center"><?= (int)$rp['view_count'] ?></td>
                            <td><span class="badge bg-<?= $sm['badge'] ?>"><?= View::e($sm['label']) ?></span></td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
<script>
const monthsData = <?= json_encode($analytics['by_month'] ?? []) ?>;
const classData  = <?= json_encode($analytics['by_class'] ?? []) ?>;
const catData    = <?= json_encode($analytics['by_category'] ?? []) ?>;
const teachData  = <?= json_encode($analytics['by_teacher'] ?? []) ?>;
const kpis       = <?= json_encode($k) ?>;

if (window.Chart) {
    new Chart(document.getElementById('chartByMonth'), {
        type: 'line',
        data: {
            labels: monthsData.map(x => x.ym),
            datasets: [{ label: 'Posts', data: monthsData.map(x => Number(x.cnt)), borderColor: '#5d7936', backgroundColor: 'rgba(93,121,54,0.18)', fill: true, tension: 0.3 }]
        }
    });
    new Chart(document.getElementById('chartStatusSplit'), {
        type: 'doughnut',
        data: {
            labels: ['Published', 'Pending Approval', 'Rejected', 'Archived'],
            datasets: [{ data: [Number(kpis.published_posts||0), Number(kpis.pending_posts||0), Number(kpis.rejected_posts||0), Number(kpis.archived_posts||0)], backgroundColor: ['#5d7936', '#f59e0b', '#dc3545', '#6c757d'] }]
        }
    });
    new Chart(document.getElementById('chartByClass'), {
        type: 'bar',
        data: { labels: classData.map(x => x.label), datasets: [{ label: 'Activities', data: classData.map(x => Number(x.cnt)), backgroundColor: '#5d7936' }] }
    });
    new Chart(document.getElementById('chartByCat'), {
        type: 'bar',
        data: { labels: catData.map(x => x.label), datasets: [{ label: 'Activities', data: catData.map(x => Number(x.cnt)), backgroundColor: '#a3d9f9' }] }
    });
    new Chart(document.getElementById('chartByTeacher'), {
        type: 'bar',
        data: { labels: teachData.map(x => x.label), datasets: [{ label: 'Media Items', data: teachData.map(x => Number(x.media_cnt)), backgroundColor: '#4a622a' }] }
    });
}
</script>
