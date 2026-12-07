<?php
use App\Helpers\Auth;
use App\Helpers\Session;
use App\Helpers\View;
use App\Models\AcademicYear;
use App\Models\Teacher;

$user = Auth::user();
$currentTerm = null;
try {
    $currentTerm = AcademicYear::getCurrentTerm();
} catch (\Throwable $e) {}

$teacherLayoutProfile = null;
$teacherRoleKey = 'lead_teacher';
try {
    if (!empty($user['id'])) {
        $teacherLayoutProfile = Teacher::findByUserId((int)$user['id']);
        $teacherRoleKey = Teacher::normalizeRole($teacherLayoutProfile['primary_role'] ?? Auth::primaryRole());
    }
} catch (\Throwable $e) {}
$teacherRoleLabel = Teacher::getRoleLabel($teacherRoleKey);
$canAcademic = Teacher::canAccessFeature($teacherRoleKey, 'academic_records');
$canExams    = Teacher::canAccessFeature($teacherRoleKey, 'assessments');
$canReports  = Teacher::canAccessFeature($teacherRoleKey, 'report_cards');
$canLearning = Teacher::canAccessFeature($teacherRoleKey, 'learning');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= View::e($title ?? 'Teacher Portal | Elmwood International School') ?></title>
    <meta name="csrf-token" content="<?= View::e(Session::getCsrfToken()) ?>">

    <!-- Google Fonts: Poppins -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <!-- Bootstrap 5 & Font Awesome 6 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <!-- Core Stylesheet -->
    <link rel="stylesheet" href="<?= View::asset('css/style.css') ?>">
    <style>
        :root {
            --sidebar-width: 260px;
        }

        body {
            background-color: var(--eis-bg);
            overflow-x: hidden;
            font-family: 'Poppins', sans-serif;
        }

        /* Sidebar Styles */
        .teacher-sidebar {
            width: var(--sidebar-width);
            height: 100vh;
            position: fixed;
            top: 0;
            left: 0;
            background-color: #ffffff;
            border-right: 1.5px solid var(--eis-border);
            z-index: 1040;
            display: flex;
            flex-direction: column;
            transition: transform 0.3s ease;
        }

        .sidebar-brand {
            padding: 1.25rem 1.5rem;
            display: flex;
            align-items: center;
            gap: 12px;
            border-bottom: 1px solid var(--eis-border-subtle);
        }

        .sidebar-nav {
            padding: 1rem 0;
            overflow-y: auto;
            flex-grow: 1;
        }

        .nav-section-title {
            font-size: 0.72rem;
            text-transform: uppercase;
            letter-spacing: 0.1em;
            color: var(--eis-text-muted);
            font-weight: 700;
            padding: 0.8rem 1.5rem 0.3rem;
        }

        .sidebar-link {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 0.68rem 1.5rem;
            color: var(--eis-text);
            font-size: 0.92rem;
            font-weight: 500;
            text-decoration: none;
            transition: var(--eis-transition);
            border-left: 3.5px solid transparent;
        }

        .sidebar-link i {
            width: 20px;
            text-align: center;
            font-size: 1.05rem;
            color: var(--eis-text-muted);
            transition: color 0.25s ease;
        }

        .sidebar-link:hover {
            background-color: var(--eis-primary-subtle);
            color: var(--eis-primary);
        }

        .sidebar-link:hover i {
            color: var(--eis-primary);
        }

        .sidebar-link.active {
            background-color: var(--eis-primary-subtle);
            color: var(--eis-primary);
            border-left-color: var(--eis-primary);
            font-weight: 600;
        }

        .sidebar-link.active i {
            color: var(--eis-primary);
        }

        /* Top Header */
        .teacher-header {
            height: 68px;
            background-color: #ffffff;
            border-bottom: 1px solid var(--eis-border);
            margin-left: var(--sidebar-width);
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 1.5rem;
            position: sticky;
            top: 0;
            z-index: 1030;
            transition: margin-left 0.3s ease;
        }

        /* Main Content */
        .teacher-main {
            margin-left: var(--sidebar-width);
            padding: 2rem 1.75rem 4rem;
            min-height: calc(100vh - 68px);
            transition: margin-left 0.3s ease;
        }

        /* Sidebar Backdrop on Mobile */
        .sidebar-backdrop {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100vw;
            height: 100vh;
            background: rgba(0, 0, 0, 0.4);
            z-index: 1035;
        }

        @media (max-width: 991px) {
            .teacher-sidebar {
                transform: translateX(-100%);
            }

            .teacher-sidebar.show {
                transform: translateX(0);
            }

            .sidebar-backdrop.show {
                display: block;
            }

            .teacher-header {
                margin-left: 0;
            }

            .teacher-main {
                margin-left: 0;
                padding: 1.25rem 1rem 3rem;
            }
        }
    </style>
</head>
<body>

    <!-- Mobile Backdrop -->
    <div class="sidebar-backdrop" id="sidebarBackdrop"></div>

    <!-- Teacher Sidebar -->
    <aside class="teacher-sidebar" id="teacherSidebar">
        <div class="sidebar-brand">
            <a href="<?= View::url('/teacher/dashboard') ?>" class="d-flex align-items-center gap-2 text-decoration-none">
                <div style="width: 38px; height: 38px; border-radius: 10px; background: linear-gradient(135deg, var(--eis-primary), #759846); display: flex; align-items: center; justify-content: center; color: white;">
                    <i class="fa-solid fa-chalkboard-user"></i>
                </div>
                <div>
                    <span style="font-weight: 700; color: var(--eis-primary); font-size: 1.05rem; display: block; line-height: 1.2;">ELMWOOD</span>
                    <span style="font-size: 0.72rem; color: var(--eis-text-muted); font-weight: 600; letter-spacing: 0.05em; text-transform: uppercase;">Teacher Portal</span>
                </div>
            </a>
            <button class="btn btn-sm btn-light d-lg-none ms-auto" id="closeSidebarBtn">
                <i class="fa-solid fa-times"></i>
            </button>
        </div>

        <nav class="sidebar-nav">
            <div class="nav-section-title">Core Operations</div>
            <a href="<?= View::url('/teacher/dashboard') ?>" class="sidebar-link <?= (str_contains($_SERVER['REQUEST_URI'] ?? '', '/teacher/dashboard')) ? 'active' : '' ?>">
                <i class="fa-solid fa-gauge-high"></i>
                <span><?= $teacherRoleKey === 'principal' ? 'Principal Dashboard' : ($teacherRoleKey === 'primary_coordinator' ? 'Primary Coordinator' : ($teacherRoleKey === 'eyfs_head' ? 'EYFS Head Portal' : 'Teacher Dashboard')) ?></span>
            </a>
            <a href="<?= View::url('/teacher/announcements') ?>" class="sidebar-link <?= (str_contains($_SERVER['REQUEST_URI'] ?? '', '/teacher/announcements')) ? 'active' : '' ?>">
                <i class="fa-solid fa-bullhorn"></i>
                <span>Notices &amp; Circulars</span>
            </a>
            <a href="<?= View::url('/teacher/live-activities') ?>" class="sidebar-link <?= (str_contains($_SERVER['REQUEST_URI'] ?? '', '/teacher/live-activities')) ? 'active' : '' ?>">
                <i class="fa-solid fa-camera-retro"></i>
                <span>Live School Activities</span>
            </a>

            <div class="nav-section-title">Classroom &amp; Gate Safety</div>
            <a href="<?= View::url('/teacher/attendance') ?>" class="sidebar-link <?= (str_contains($_SERVER['REQUEST_URI'] ?? '', '/teacher/attendance')) ? 'active' : '' ?>">
                <i class="fa-solid fa-clipboard-user"></i>
                <span>Daily Attendance</span>
            </a>
            <a href="<?= View::url('/teacher/movements') ?>" class="sidebar-link <?= (str_contains($_SERVER['REQUEST_URI'] ?? '', '/teacher/movements')) ? 'active' : '' ?>">
                <i class="fa-solid fa-arrows-split-up-and-left"></i>
                <span>Pickup &amp; Drop-off</span>
            </a>

            <div class="nav-section-title">Academics &amp; Results</div>
            <?php if ($canAcademic): ?>
                <a href="<?= View::url('/teacher/students') ?>" class="sidebar-link <?= (str_contains($_SERVER['REQUEST_URI'] ?? '', '/teacher/students')) ? 'active' : '' ?>">
                    <i class="fa-solid fa-user-graduate"></i>
                    <span>Student Academic Records</span>
                </a>
            <?php endif; ?>
            <a href="<?= View::url('/teacher/results') ?>" class="sidebar-link <?= (str_contains($_SERVER['REQUEST_URI'] ?? '', '/teacher/results')) ? 'active' : '' ?>">
                <i class="fa-solid fa-table-cells"></i>
                <span>Result Entry &amp; Import</span>
            </a>
            <?php if (in_array($teacherRoleKey, ['lead_teacher', 'principal', 'primary_coordinator', 'eyfs_head'], true)): ?>
                <a href="<?= View::url('/teacher/lead-permissions') ?>" class="sidebar-link <?= (str_contains($_SERVER['REQUEST_URI'] ?? '', '/teacher/lead-permissions')) ? 'active' : '' ?>">
                    <i class="fa-solid fa-key"></i>
                    <span>Assistant Permissions</span>
                </a>
                <a href="<?= View::url('/teacher/comments') ?>" class="sidebar-link <?= (str_contains($_SERVER['REQUEST_URI'] ?? '', '/teacher/comments')) ? 'active' : '' ?>">
                    <i class="fa-solid fa-comment-dots"></i>
                    <span>Student Comments</span>
                </a>
            <?php endif; ?>
            <?php if ($canExams): ?>
                <a href="<?= View::url('/teacher/assessments') ?>" class="sidebar-link <?= (str_contains($_SERVER['REQUEST_URI'] ?? '', '/teacher/assessments')) ? 'active' : '' ?>">
                    <i class="fa-solid fa-square-poll-vertical"></i>
                    <span>Assessments &amp; Exams</span>
                </a>
            <?php endif; ?>
            <?php if ($canReports): ?>
                <a href="<?= View::url('/teacher/report-cards') ?>" class="sidebar-link <?= (str_contains($_SERVER['REQUEST_URI'] ?? '', '/teacher/report-cards')) ? 'active' : '' ?>">
                    <i class="fa-solid fa-file-invoice"></i>
                    <span>Term Report Cards</span>
                </a>
            <?php endif; ?>

            <?php if ($canLearning): ?>
                <div class="nav-section-title">Curriculum &amp; Resources</div>
                <a href="<?= View::url('/teacher/learning') ?>" class="sidebar-link <?= (str_contains($_SERVER['REQUEST_URI'] ?? '', '/teacher/learning')) ? 'active' : '' ?>">
                    <i class="fa-solid fa-book-open-reader"></i>
                    <span>Academic Work &amp; Materials</span>
                </a>
            <?php endif; ?>

            <div class="nav-section-title">School Access</div>
            <a href="<?= View::url('/') ?>" target="_blank" class="sidebar-link">
                <i class="fa-solid fa-arrow-up-right-from-square"></i>
                <span>Public Website</span>
            </a>
            <a href="<?= View::url('/logout') ?>" class="sidebar-link text-danger">
                <i class="fa-solid fa-arrow-right-from-bracket text-danger"></i>
                <span>Sign Out</span>
            </a>
        </nav>

        <!-- Current User Footer in Sidebar -->
        <div class="p-3 border-top bg-light d-flex align-items-center gap-2">
            <?php if (!empty($user['avatar'])): ?>
                <img src="<?= View::asset($user['avatar']) ?>" alt="<?= View::e($user['first_name'] ?? 'Teacher') ?>" class="rounded-circle border flex-shrink-0" style="width: 38px; height: 38px; object-fit: cover;" onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                <div style="display: none; width: 38px; height: 38px; border-radius: 50%; background: var(--eis-primary-subtle); color: var(--eis-primary); align-items: center; justify-content: center; font-weight: 700; font-size: 0.88rem; flex-shrink: 0;">
                    <?= strtoupper(substr($user['first_name'] ?? 'T', 0, 1)) ?>
                </div>
            <?php else: ?>
                <div style="width: 38px; height: 38px; border-radius: 50%; background: var(--eis-primary-subtle); color: var(--eis-primary); display: flex; align-items: center; justify-content: center; font-weight: 700; font-size: 0.88rem; flex-shrink: 0;">
                    <?= strtoupper(substr($user['first_name'] ?? 'T', 0, 1)) ?>
                </div>
            <?php endif; ?>
            <div class="overflow-hidden flex-grow-1">
                <div class="text-truncate fw-semibold" style="font-size: 0.85rem; color: var(--eis-text);">
                    <?= View::e(($user['first_name'] ?? '') . ' ' . ($user['last_name'] ?? 'Teacher')) ?>
                </div>
                <div class="text-muted text-truncate" style="font-size: 0.72rem;"><?= View::e($teacherRoleLabel) ?></div>
            </div>
        </div>
    </aside>

    <!-- Top Header -->
    <header class="teacher-header">
        <div class="d-flex align-items-center gap-3">
            <button class="btn btn-outline-secondary d-lg-none" id="toggleSidebarBtn" style="border-radius: 8px;">
                <i class="fa-solid fa-bars"></i>
            </button>

            <!-- Active Term Indicator -->
            <div class="d-none d-sm-flex align-items-center gap-2 px-3 py-1 bg-light rounded-pill border">
                <span class="badge bg-success rounded-circle p-1" style="width: 8px; height: 8px;"> </span>
                <span style="font-size: 0.82rem; font-weight: 500; color: var(--eis-text);">
                    <?= $currentTerm ? View::e($currentTerm['name'] . ' (' . $currentTerm['year_name'] . ')') : 'Academic Year 2025/2026' ?>
                </span>
            </div>
        </div>

        <div class="d-flex align-items-center gap-3">
            <!-- Quick Link / Shortcut -->
            <a href="<?= View::url('/teacher/attendance') ?>" class="btn btn-sm btn-primary-eis d-none d-md-inline-flex align-items-center gap-2">
                <i class="fa-solid fa-clipboard-check"></i>
                <span>Take Attendance</span>
            </a>

            <!-- User Dropdown Menu -->
            <div class="dropdown">
                <button class="btn btn-light d-flex align-items-center gap-2 px-2 py-1 border" data-bs-toggle="dropdown" style="border-radius: 10px;">
                    <?php if (!empty($user['avatar'])): ?>
                        <img src="<?= View::asset($user['avatar']) ?>" alt="<?= View::e($user['first_name'] ?? 'Teacher') ?>" class="rounded-circle flex-shrink-0" style="width: 32px; height: 32px; object-fit: cover;" onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                        <div style="display: none; width: 32px; height: 32px; border-radius: 50%; background: var(--eis-primary); color: white; align-items: center; justify-content: center; font-weight: 600; font-size: 0.85rem;">
                            <?= strtoupper(substr($user['first_name'] ?? 'T', 0, 1)) ?>
                        </div>
                    <?php else: ?>
                        <div style="width: 32px; height: 32px; border-radius: 50%; background: var(--eis-primary); color: white; display: flex; align-items: center; justify-content: center; font-weight: 600; font-size: 0.85rem;">
                            <?= strtoupper(substr($user['first_name'] ?? 'T', 0, 1)) ?>
                        </div>
                    <?php endif; ?>
                    <span class="d-none d-md-inline fw-semibold" style="font-size: 0.85rem; color: var(--eis-text);">
                        <?= View::e($user['first_name'] ?? 'Teacher') ?>
                    </span>
                    <i class="fa-solid fa-chevron-down" style="font-size: 0.7rem; color: var(--eis-text-muted);"></i>
                </button>
                <ul class="dropdown-menu dropdown-menu-end shadow-sm border-0 mt-2" style="border-radius: 12px; min-width: 200px;">
                    <li class="px-3 py-2 border-bottom">
                        <div class="fw-semibold text-truncate"><?= View::e(($user['first_name'] ?? '') . ' ' . ($user['last_name'] ?? '')) ?></div>
                        <div class="text-muted small text-truncate"><?= View::e($user['email'] ?? '') ?></div>
                    </li>
                    <li><a class="dropdown-item py-2" href="<?= View::url('/teacher/dashboard') ?>"><i class="fa-solid fa-gauge-high me-2 text-muted"></i> Dashboard</a></li>
                    <li><a class="dropdown-item py-2" href="<?= View::url('/') ?>" target="_blank"><i class="fa-solid fa-globe me-2 text-muted"></i> Public Website</a></li>
                    <li><hr class="dropdown-divider my-1"></li>
                    <li><a class="dropdown-item py-2 text-danger" href="<?= View::url('/logout') ?>"><i class="fa-solid fa-arrow-right-from-bracket me-2"></i> Sign Out</a></li>
                </ul>
            </div>
        </div>
    </header>

    <!-- Main Content Area -->
    <main class="teacher-main">
        <!-- Flash Alert Messages -->
        <?php if (Session::hasFlash('success')): ?>
            <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm mb-4" role="alert" style="border-radius: 12px;">
                <i class="fa-solid fa-circle-check me-2"></i>
                <?= View::e(Session::getFlash('success')) ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>

        <?php if (Session::hasFlash('danger')): ?>
            <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm mb-4" role="alert" style="border-radius: 12px;">
                <i class="fa-solid fa-circle-exclamation me-2"></i>
                <?= View::e(Session::getFlash('danger')) ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>

        <?php if (Session::hasFlash('info')): ?>
            <div class="alert alert-info alert-dismissible fade show border-0 shadow-sm mb-4" role="alert" style="border-radius: 12px;">
                <i class="fa-solid fa-circle-info me-2"></i>
                <?= View::e(Session::getFlash('info')) ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>

        <?= $content ?? '' ?>
    </main>

    <!-- Global Arrival Sound Alert Toast for Teacher -->
    <div id="teacherGlobalArrivalToast" class="position-fixed bottom-0 end-0 p-3" style="z-index: 9999; display: none;">
        <div class="toast show shadow-lg border-0 rounded-4 overflow-hidden" role="alert" style="min-width: 340px; background: #ffffff;">
            <div class="toast-header text-white bg-danger py-2 px-3 border-0">
                <i class="fa-solid fa-bell fa-shake me-2"></i>
                <strong class="me-auto text-uppercase" style="font-size: 0.8rem;">Parent at Campus Gate</strong>
                <small class="text-white-50">Just now</small>
                <button type="button" class="btn-close btn-close-white ms-2" onclick="document.getElementById('teacherGlobalArrivalToast').style.display='none';"></button>
            </div>
            <div class="toast-body p-3 bg-white">
                <div class="d-flex align-items-center gap-3">
                    <div class="rounded-circle p-2 bg-danger-subtle text-danger d-flex align-items-center justify-content-center flex-shrink-0" style="width: 44px; height: 44px;">
                        <i class="fa-solid fa-user-check fs-5"></i>
                    </div>
                    <div>
                        <div class="fw-bold text-dark" id="teacherGlobalToastTitle">Student Pickup Arrival</div>
                        <small class="text-muted d-block" id="teacherGlobalToastBody">Parent is waiting at the campus gate.</small>
                    </div>
                </div>
                <div class="mt-3 pt-2 border-top d-flex justify-content-end gap-2">
                    <a href="<?= View::url('/teacher/dashboard') ?>" class="btn btn-sm btn-primary-eis">
                        <i class="fa-solid fa-gauge-high me-1"></i> View Dashboard
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="<?= View::asset('js/app.js') ?>"></script>
    <script>
        // Sidebar drawer toggling for mobile
        const toggleBtn = document.getElementById('toggleSidebarBtn');
        const closeBtn = document.getElementById('closeSidebarBtn');
        const sidebar = document.getElementById('teacherSidebar');
        const backdrop = document.getElementById('sidebarBackdrop');

        function openSidebar() {
            sidebar.classList.add('show');
            backdrop.classList.add('show');
            document.body.style.overflow = 'hidden';
        }

        function closeSidebar() {
            sidebar.classList.remove('show');
            backdrop.classList.remove('show');
            document.body.style.overflow = '';
        }

        if (toggleBtn) toggleBtn.addEventListener('click', openSidebar);
        if (closeBtn) closeBtn.addEventListener('click', closeSidebar);
        if (backdrop) backdrop.addEventListener('click', closeSidebar);

        // Global Arrival Sound Monitor across Teacher Portal (runs if not on dashboard)
        (function() {
            if (window.location.pathname.indexOf('/teacher/dashboard') !== -1) return;

            var globalTeacherAudioCtx = null;
            var alertedTeacherIds = new Set();

            function initGlobalTeacherAudio() {
                if (!globalTeacherAudioCtx) {
                    globalTeacherAudioCtx = new (window.AudioContext || window.webkitAudioContext)();
                }
                if (globalTeacherAudioCtx.state === 'suspended') {
                    globalTeacherAudioCtx.resume();
                }
            }
            document.addEventListener('click', initGlobalTeacherAudio, { passive: true });
            document.addEventListener('touchstart', initGlobalTeacherAudio, { passive: true });

            function playTeacherArrivalChime() {
                initGlobalTeacherAudio();
                if (!globalTeacherAudioCtx) return;
                try {
                    var now = globalTeacherAudioCtx.currentTime;
                    var osc = globalTeacherAudioCtx.createOscillator();
                    var gain = globalTeacherAudioCtx.createGain();
                    osc.type = 'sine';
                    osc.frequency.setValueAtTime(587.33, now); // D5
                    gain.gain.setValueAtTime(0.25, now);
                    gain.gain.exponentialRampToValueAtTime(0.01, now + 0.35);
                    osc.connect(gain);
                    gain.connect(globalTeacherAudioCtx.destination);
                    osc.start(now);
                    osc.stop(now + 0.35);

                    var osc2 = globalTeacherAudioCtx.createOscillator();
                    var gain2 = globalTeacherAudioCtx.createGain();
                    osc2.type = 'triangle';
                    osc2.frequency.setValueAtTime(880, now + 0.15); // A5
                    gain2.gain.setValueAtTime(0.3, now + 0.15);
                    gain2.gain.exponentialRampToValueAtTime(0.01, now + 0.55);
                    osc2.connect(gain2);
                    gain2.connect(globalTeacherAudioCtx.destination);
                    osc2.start(now + 0.15);
                    osc2.stop(now + 0.55);
                } catch(e) {}
            }

            function checkTeacherArrivals() {
                fetch("<?= View::url('/teacher/pickup/live-feed') ?>")
                .then(function(r){ return r.json(); })
                .then(function(data){
                    if (!data.success || !data.approachingPickups) return;
                    var newArrivals = [];
                    data.approachingPickups.forEach(function(item) {
                        if (item.status === 'Parent on Campus') {
                            var id = Number(item.id);
                            if (!alertedTeacherIds.has(id)) {
                                alertedTeacherIds.add(id);
                                newArrivals.push(item);
                            }
                        }
                    });

                    if (newArrivals.length > 0) {
                        playTeacherArrivalChime();
                        var toastEl = document.getElementById('teacherGlobalArrivalToast');
                        var titleEl = document.getElementById('teacherGlobalToastTitle');
                        var bodyEl = document.getElementById('teacherGlobalToastBody');
                        var first = newArrivals[0];
                        if (titleEl) titleEl.innerText = (first.student_first_name + ' ' + first.student_last_name) + ' (' + (first.class_nickname || first.class_name) + ')';
                        if (bodyEl) bodyEl.innerText = 'Parent ' + (first.person_name || 'Parent') + ' has arrived at the gate for handover!';
                        if (toastEl) toastEl.style.display = 'block';
                    }
                })
                .catch(function(){});
            }

            setTimeout(checkTeacherArrivals, 2500);
            setInterval(checkTeacherArrivals, 6000);
        })();
    </script>
</body>
</html>
