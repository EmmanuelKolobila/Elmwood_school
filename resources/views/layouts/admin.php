<?php
use App\Helpers\Auth;
use App\Helpers\Session;
use App\Helpers\View;
use App\Models\AcademicYear;

$user = Auth::user();
$currentTerm = null;
try {
    $currentTerm = AcademicYear::getCurrentTerm();
} catch (\Throwable $e) {}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= View::e($title ?? 'Admin Panel | Elmwood International School') ?></title>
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
        }

        /* Sidebar Styles */
        .admin-sidebar {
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
            padding: 0.65rem 1rem;
            margin: 0.12rem 0.75rem;
            border-radius: 10px;
            color: var(--eis-text);
            font-size: 0.9rem;
            font-weight: 500;
            text-decoration: none;
            transition: var(--eis-transition);
            border-left: 3.5px solid transparent;
        }

        .sidebar-link i {
            width: 20px;
            text-align: center;
            font-size: 1.02rem;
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
            background-color: var(--eis-primary);
            color: #ffffff;
            border-left-color: #3a4e1f;
            font-weight: 600;
            box-shadow: 0 4px 12px rgba(93, 121, 54, 0.25);
        }

        .sidebar-link.active:hover {
            background-color: var(--eis-primary-hover);
            color: #ffffff;
        }

        .sidebar-link.active i,
        .sidebar-link.active:hover i {
            color: #ffffff;
        }

        /* Top Header */
        .admin-header {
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
        .admin-main {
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
            .admin-sidebar {
                transform: translateX(-100%);
            }
            .admin-sidebar.show {
                transform: translateX(0);
            }
            .sidebar-backdrop.show {
                display: block;
            }
            .admin-header, .admin-main {
                margin-left: 0;
            }
        }
    </style>
</head>
<body>

    <!-- Mobile Backdrop -->
    <div class="sidebar-backdrop" id="sidebarBackdrop"></div>

    <!-- 1. Sidebar -->
    <aside class="admin-sidebar" id="adminSidebar">
        <!-- Brand -->
        <a href="<?= View::url('/admin/dashboard') ?>" class="sidebar-brand text-decoration-none">
            <div  style="background: transparent; idth: 130px; height: 65px; display: flex; align-items: center; justify-content: center; overflow: hidden;">
                     <img src="../images/logo_polished.png" alt="School Logo" style="idth: 80%; height: 100%; object-fit: contain;">
                </div>
            <div>
                <h5 class="brand-title mb-0" style="font-size: 1.05rem;">ELMWOOD</h5>
                <span class="brand-subtitle" style="font-size: 0.68rem;">ADMINISTRATION</span>
            </div>
        </a>

        <!-- Navigation Menu -->
        <div class="sidebar-nav">
            <div class="nav-section-title">Core Management</div>
            <a href="<?= View::url('/admin/dashboard') ?>" class="sidebar-link <?= View::isActive('/admin/dashboard') ? 'active' : '' ?>">
                <i class="fa-solid fa-gauge-high"></i> Dashboard
            </a>
            <a href="<?= View::url('/admin/structure') ?>" class="sidebar-link <?= View::isActive('/admin/structure') ? 'active' : '' ?>">
                <i class="fa-solid fa-sitemap"></i> School Structure
            </a>
            <a href="<?= View::url('/admin/calendar') ?>" class="sidebar-link <?= View::isActive('/admin/calendar') ? 'active' : '' ?>">
                <i class="fa-solid fa-calendar-days"></i> Academic Calendar
            </a>

            <div class="nav-section-title">Students &amp; Enrolment</div>
            <a href="<?= View::url('/admin/students') ?>" class="sidebar-link <?= (View::isActive('/admin/students') && !View::isActive('/admin/students/create') && !View::isActive('/admin/students/promote')) ? 'active' : '' ?>">
                <i class="fa-solid fa-user-graduate"></i> Student Directory
            </a>
            <a href="<?= View::url('/admin/students/create') ?>" class="sidebar-link <?= View::isActive('/admin/students/create') ? 'active' : '' ?>">
                <i class="fa-solid fa-user-plus"></i> Register Student
            </a>
            <a href="<?= View::url('/admin/students/promote') ?>" class="sidebar-link <?= View::isActive('/admin/students/promote') ? 'active' : '' ?>">
                <i class="fa-solid fa-arrow-up-right-dots"></i> Promotions &amp; Transfers
            </a>

            <div class="nav-section-title">Parents &amp; Guardians</div>
            <a href="<?= View::url('/admin/parents') ?>" class="sidebar-link <?= (View::isActive('/admin/parents') && !View::isActive('/admin/parents/create')) ? 'active' : '' ?>">
                <i class="fa-solid fa-hands-holding-child"></i> Parent Directory
            </a>
            <a href="<?= View::url('/admin/parents/create') ?>" class="sidebar-link <?= View::isActive('/admin/parents/create') ? 'active' : '' ?>">
                <i class="fa-solid fa-user-tag"></i> Add Parent Account
            </a>

            <div class="nav-section-title">Staff &amp; Educators</div>
            <a href="<?= View::url('/admin/teachers') ?>" class="sidebar-link <?= View::isActive('/admin/teachers') ? 'active' : '' ?>">
                <i class="fa-solid fa-chalkboard-user"></i> Teachers &amp; Classes
            </a>
            <a href="<?= View::url('/admin/staff') ?>" class="sidebar-link <?= View::isActive('/admin/staff') ? 'active' : '' ?>">
                <i class="fa-solid fa-id-badge"></i> Reception &amp; Security
            </a>

            <div class="nav-section-title">Academic &amp; Attendance</div>
            <a href="<?= View::url('/admin/attendance') ?>" class="sidebar-link <?= View::isActive('/admin/attendance') ? 'active' : '' ?>">
                <i class="fa-solid fa-clipboard-user"></i> School Attendance
            </a>
            <a href="<?= View::url('/admin/report-cards') ?>" class="sidebar-link <?= View::isActive('/admin/report-cards') ? 'active' : '' ?>">
                <i class="fa-solid fa-file-invoice"></i> Report Card Review
            </a>

            <div class="nav-section-title">Fee &amp; Accounts</div>
            <a href="<?= View::url('/admin/fees') ?>" class="sidebar-link <?= (View::isActive('/admin/fees') && !View::isActive('/admin/fees/record-payment') && !View::isActive('/admin/fees/notices') && !View::isActive('/admin/fees/structures')) ? 'active' : '' ?>">
                <i class="fa-solid fa-receipt"></i> Fee Dashboard
            </a>
            <a href="<?= View::url('/admin/fees/record-payment') ?>" class="sidebar-link <?= View::isActive('/admin/fees/record-payment') ? 'active' : '' ?>">
                <i class="fa-solid fa-hand-holding-dollar"></i> Record Payment
            </a>
            <a href="<?= View::url('/admin/fees/notices') ?>" class="sidebar-link <?= View::isActive('/admin/fees/notices') ? 'active' : '' ?>">
                <i class="fa-solid fa-file-invoice-dollar"></i> Term Invoices / Notices
            </a>
            <a href="<?= View::url('/admin/fees/structures') ?>" class="sidebar-link <?= View::isActive('/admin/fees/structures') ? 'active' : '' ?>">
                <i class="fa-solid fa-tags"></i> Fee Tariffs Catalog
            </a>

            <div class="nav-section-title">Gate Safety &amp; Drop-offs</div>
            <a href="<?= View::url('/admin/pickup') ?>" class="sidebar-link <?= (View::isActive('/admin/pickup') && !View::isActive('/admin/pickup/audit') && !View::isActive('/admin/pickup/settings')) ? 'active' : '' ?>">
                <i class="fa-solid fa-shield-cat"></i> Pickup Monitor
            </a>
            <a href="<?= View::url('/admin/movement-records') ?>" class="sidebar-link <?= View::isActive('/admin/movement-records') ? 'active' : '' ?>">
                <i class="fa-solid fa-clock-rotate-left"></i> Movement Records
            </a>
            <a href="<?= View::url('/security/scanner') ?>" class="sidebar-link" target="_blank">
                <i class="fa-solid fa-camera"></i> Gate Scanner Terminal
            </a>
            <a href="<?= View::url('/admin/pickup/audit') ?>" class="sidebar-link <?= View::isActive('/admin/pickup/audit') ? 'active' : '' ?>">
                <i class="fa-solid fa-clipboard-check"></i> Verification Audit
            </a>
            <a href="<?= View::url('/admin/pickup/settings') ?>" class="sidebar-link <?= View::isActive('/admin/pickup/settings') ? 'active' : '' ?>">
                <i class="fa-solid fa-map-location-dot"></i> Campus GPS &amp; Geofence
            </a>

            <div class="nav-section-title">Communication &amp; Notices</div>
            <a href="<?= View::url('/admin/communication/messages') ?>" class="sidebar-link <?= View::isActive('/admin/communication/messages') ? 'active' : '' ?>">
                <i class="fa-solid fa-paper-plane"></i> Bulk Messaging
            </a>
            <a href="<?= View::url('/admin/communication/announcements') ?>" class="sidebar-link <?= View::isActive('/admin/communication/announcements') ? 'active' : '' ?>">
                <i class="fa-solid fa-bullhorn"></i> Notice Board
            </a>
            <a href="<?= View::url('/admin/communication/inquiries') ?>" class="sidebar-link <?= View::isActive('/admin/communication/inquiries') ? 'active' : '' ?>">
                <i class="fa-solid fa-inbox"></i> Website Inquiries
            </a>

            <div class="nav-section-title">Website CMS &amp; Media</div>
            <a href="<?= View::url('/admin/cms/pages') ?>" class="sidebar-link <?= View::isActive('/admin/cms/pages') ? 'active' : '' ?>">
                <i class="fa-solid fa-pen-to-square"></i> Page Content Editor
            </a>
            <a href="<?= View::url('/admin/cms/events') ?>" class="sidebar-link <?= View::isActive('/admin/cms/events') ? 'active' : '' ?>">
                <i class="fa-solid fa-calendar-days"></i> School Calendar
            </a>
            <a href="<?= View::url('/admin/cms/activities') ?>" class="sidebar-link <?= View::isActive('/admin/cms/activities') ? 'active' : '' ?>">
                <i class="fa-solid fa-images"></i> Activities &amp; Gallery
            </a>

            <div class="nav-section-title">System &amp; Portals</div>
            <a href="<?= View::url('/') ?>" class="sidebar-link" target="_blank">
                <i class="fa-solid fa-arrow-up-right-from-square"></i> Public Website
            </a>
            <a href="<?= View::url('/logout') ?>" class="sidebar-link text-danger">
                <i class="fa-solid fa-right-from-bracket text-danger"></i> Sign Out
            </a>
        </div>
    </aside>

    <!-- 2. Header -->
    <header class="admin-header">
        <div class="d-flex align-items-center gap-3">
            <button class="btn btn-sm btn-outline-secondary d-lg-none" id="sidebarToggleBtn" type="button" aria-label="Toggle Navigation">
                <i class="fa-solid fa-bars"></i>
            </button>
            <?php if ($currentTerm): ?>
                <span class="badge-brand d-none d-sm-inline-flex align-items-center gap-2">
                    <i class="fa-regular fa-calendar-check text-primary-green"></i>
                    <span><?= View::e($currentTerm['year_name']) ?> &bull; <?= View::e($currentTerm['name']) ?></span>
                </span>
            <?php endif; ?>
        </div>

        <div class="d-flex align-items-center gap-3">
            <!-- User Dropdown -->
            <div class="dropdown">
                <button class="btn btn-sm d-flex align-items-center gap-2 p-1 border-0 shadow-none" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                    <div class="rounded-circle d-flex align-items-center justify-content-center fw-bold" style="width:36px; height:36px; background:var(--eis-primary); color:#ffffff; font-size:0.85rem;">
                        <?= strtoupper(substr($user['first_name'] ?? 'A', 0, 1) . substr($user['last_name'] ?? 'D', 0, 1)) ?>
                    </div>
                    <div class="text-start d-none d-md-block">
                        <div class="fw-bold small text-dark mb-0"><?= View::e(($user['first_name'] ?? 'Admin') . ' ' . ($user['last_name'] ?? '')) ?></div>
                        <div class="text-muted" style="font-size: 0.72rem;">Super Administrator</div>
                    </div>
                    <i class="fa-solid fa-chevron-down small text-muted ms-1"></i>
                </button>
                <ul class="dropdown-menu dropdown-menu-end shadow-sm border mt-2">
                    <li><span class="dropdown-item-text small text-muted">Signed in as <strong><?= View::e($user['email'] ?? 'admin') ?></strong></span></li>
                    <li><hr class="dropdown-divider"></li>
                    <li><a class="dropdown-item small" href="<?= View::url('/') ?>" target="_blank"><i class="fa-solid fa-globe me-2 text-muted"></i> View Website</a></li>
                    <li><hr class="dropdown-divider"></li>
                    <li><a class="dropdown-item small text-danger" href="<?= View::url('/logout') ?>"><i class="fa-solid fa-right-from-bracket me-2 text-danger"></i> Sign Out</a></li>
                </ul>
            </div>
        </div>
    </header>

    <!-- 3. Main Content Container -->
    <main class="admin-main">
        <!-- Flash Messages -->
        <?php if (Session::hasFlashes()): ?>
            <?php foreach (Session::getFlashes() as $type => $messages): ?>
                <?php foreach ($messages as $msg): ?>
                    <div class="alert alert-<?= View::e($type) ?> alert-dismissible fade show shadow-sm mb-4" role="alert">
                        <?= $msg ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                <?php endforeach; ?>
            <?php endforeach; ?>
        <?php endif; ?>

        <?= $content ?>
    </main>

    <!-- Global Arrival Sound Alert Toast for Admin -->
    <div id="adminGlobalArrivalToast" class="position-fixed bottom-0 end-0 p-3" style="z-index: 9999; display: none;">
        <div class="toast show shadow-lg border-0 rounded-4 overflow-hidden" role="alert" style="min-width: 340px; background: #ffffff;">
            <div class="toast-header text-white bg-danger py-2 px-3 border-0">
                <i class="fa-solid fa-bell fa-shake me-2"></i>
                <strong class="me-auto text-uppercase" style="font-size: 0.8rem;">Parent at Campus Gate</strong>
                <small class="text-white-50" id="adminToastTime">Just now</small>
                <button type="button" class="btn-close btn-close-white ms-2" onclick="document.getElementById('adminGlobalArrivalToast').style.display='none';"></button>
            </div>
            <div class="toast-body p-3 bg-white">
                <div class="d-flex align-items-center gap-3">
                    <div class="rounded-circle p-2 bg-danger-subtle text-danger d-flex align-items-center justify-content-center flex-shrink-0" style="width: 44px; height: 44px;">
                        <i class="fa-solid fa-car-side fs-5"></i>
                    </div>
                    <div>
                        <div class="fw-bold text-dark" id="adminToastTitle">Parent Arrival Detected</div>
                        <small class="text-muted d-block" id="adminToastBody">A parent has arrived at the campus gate.</small>
                    </div>
                </div>
                <div class="mt-3 pt-2 border-top d-flex justify-content-end gap-2">
                    <a href="<?= View::url('/admin/pickup') ?>" class="btn btn-sm btn-primary-eis">
                        <i class="fa-solid fa-shield-halved me-1"></i> Open Gate Dispatch
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap 5 JS Bundle & App Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="<?= View::asset('js/app.js') ?>"></script>
    <script>
        // Admin Mobile Sidebar Toggle
        const sidebar = document.getElementById('adminSidebar');
        const backdrop = document.getElementById('sidebarBackdrop');
        const toggleBtn = document.getElementById('sidebarToggleBtn');

        if (toggleBtn && sidebar && backdrop) {
            toggleBtn.addEventListener('click', () => {
                sidebar.classList.toggle('show');
                backdrop.classList.toggle('show');
            });

            backdrop.addEventListener('click', () => {
                sidebar.classList.remove('show');
                backdrop.classList.remove('show');
            });
        }

        // Keep selected sidebar item visibly highlighted & scrolled into view
        (function() {
            const navLinks = document.querySelectorAll('.admin-sidebar .sidebar-link:not([target="_blank"])');
            const activeLink = document.querySelector('.admin-sidebar .sidebar-link.active');
            if (activeLink) {
                activeLink.scrollIntoView({ block: 'nearest', behavior: 'auto' });
            }
            navLinks.forEach(function(link) {
                link.addEventListener('click', function() {
                    navLinks.forEach(function(item) { item.classList.remove('active'); });
                    link.classList.add('active');
                });
            });
        })();

        // Global Arrival Sound Alert Monitor for Administrator
        (function() {
            if (window.location.pathname.indexOf('/admin/pickup') !== -1) return;

            var globalAdminAudioCtx = null;
            var alertedAdminIds = new Set();

            function initGlobalAudio() {
                if (!globalAdminAudioCtx) {
                    globalAdminAudioCtx = new (window.AudioContext || window.webkitAudioContext)();
                }
                if (globalAdminAudioCtx.state === 'suspended') {
                    globalAdminAudioCtx.resume();
                }
            }
            document.addEventListener('click', initGlobalAudio, { passive: true });
            document.addEventListener('touchstart', initGlobalAudio, { passive: true });

            function playGlobalAdminChime() {
                initGlobalAudio();
                if (!globalAdminAudioCtx) return;
                try {
                    var now = globalAdminAudioCtx.currentTime;
                    var osc = globalAdminAudioCtx.createOscillator();
                    var gain = globalAdminAudioCtx.createGain();
                    osc.type = 'sine';
                    osc.frequency.setValueAtTime(659.25, now);
                    gain.gain.setValueAtTime(0.2, now);
                    gain.gain.exponentialRampToValueAtTime(0.01, now + 0.3);
                    osc.connect(gain);
                    gain.connect(globalAdminAudioCtx.destination);
                    osc.start(now);
                    osc.stop(now + 0.3);

                    var osc2 = globalAdminAudioCtx.createOscillator();
                    var gain2 = globalAdminAudioCtx.createGain();
                    osc2.type = 'triangle';
                    osc2.frequency.setValueAtTime(880, now + 0.15);
                    gain2.gain.setValueAtTime(0.25, now + 0.15);
                    gain2.gain.exponentialRampToValueAtTime(0.01, now + 0.5);
                    osc2.connect(gain2);
                    gain2.connect(globalAdminAudioCtx.destination);
                    osc2.start(now + 0.15);
                    osc2.stop(now + 0.5);
                } catch(e) {}
            }

            function checkArrivals() {
                fetch("<?= View::url('/admin/pickup/live-feed') ?>")
                .then(function(r){ return r.json(); })
                .then(function(data){
                    if (!data.success || !data.feed) return;
                    var newArrivals = [];
                    data.feed.forEach(function(item) {
                        if (item.status === 'Parent on Campus') {
                            var id = Number(item.id);
                            if (!alertedAdminIds.has(id)) {
                                alertedAdminIds.add(id);
                                newArrivals.push(item);
                            }
                        }
                    });

                    if (newArrivals.length > 0) {
                        playGlobalAdminChime();
                        var toastEl = document.getElementById('adminGlobalArrivalToast');
                        var titleEl = document.getElementById('adminToastTitle');
                        var bodyEl = document.getElementById('adminToastBody');
                        var first = newArrivals[0];
                        if (titleEl) titleEl.innerText = (first.person_name || 'Parent') + ' at Gate';
                        if (bodyEl) bodyEl.innerText = (first.student_first_name + ' ' + first.student_last_name) + ' (' + (first.class_nickname || first.class_name) + ')';
                        if (toastEl) toastEl.style.display = 'block';
                    }
                })
                .catch(function(){});
            }

            setTimeout(checkArrivals, 2500);
            setInterval(checkArrivals, 6000);
        })();
    </script>
</body>
</html>
