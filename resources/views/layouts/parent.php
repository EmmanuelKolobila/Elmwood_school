<?php
use App\Helpers\Auth;
use App\Helpers\Session;
use App\Helpers\View;
use App\Models\ParentModel;
use App\Models\AcademicYear;

$user = Auth::user();
$parent = null;
$children = [];
$activeChild = null;

if ($user) {
    try {
        $parent = ParentModel::findByUserId((int)$user['id']);
        if ($parent && !empty($parent['children'])) {
            $children = $parent['children'];

            // Child switcher logic
            $reqChildId = isset($_GET['child_id']) ? (int)$_GET['child_id'] : (int)Session::get('parent_active_child_id', 0);
            
            // Check if requested child belongs to this parent
            foreach ($children as $c) {
                if ((int)$c['id'] === $reqChildId) {
                    $activeChild = $c;
                    Session::set('parent_active_child_id', $c['id']);
                    break;
                }
            }

            // Fallback to primary or first child
            if (!$activeChild) {
                $activeChild = $children[0];
                Session::set('parent_active_child_id', $activeChild['id']);
            }
        }
    } catch (\Throwable $e) {}
}

$currentTerm = null;
try {
    $currentTerm = AcademicYear::getCurrentTerm();
} catch (\Throwable $e) {}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title><?= View::e($title ?? 'Parent Portal | Elmwood International School') ?></title>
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
        body {
            background-color: var(--eis-bg);
            font-family: 'Poppins', sans-serif;
            padding-bottom: 75px; /* Space for mobile bottom bar */
        }

        /* Parent Top Navigation */
        .parent-navbar {
            background-color: #ffffff;
            border-bottom: 1.5px solid var(--eis-border);
            padding: 0.75rem 1rem;
            position: sticky;
            top: 0;
            z-index: 1030;
            box-shadow: 0 2px 8px rgba(93, 121, 54, 0.05);
        }

        .parent-brand {
            display: flex;
            align-items: center;
            gap: 10px;
            text-decoration: none;
        }

        .parent-brand-icon {
            width: 36px;
            height: 36px;
            border-radius: 10px;
            background: linear-gradient(135deg, var(--eis-primary), #759846);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 1rem;
        }

        /* Child Selector Pills Banner */
        .child-switcher-bar {
            background-color: #ffffff;
            border-bottom: 1px solid var(--eis-border-subtle);
            padding: 0.6rem 1rem;
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 8px;
        }

        .child-pill {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 0.4rem 0.9rem;
            border-radius: 30px;
            font-size: 0.82rem;
            font-weight: 500;
            text-decoration: none;
            color: var(--eis-text);
            background: var(--eis-bg);
            border: 1.5px solid transparent;
            transition: all 0.2s ease;
        }

        .child-pill:hover {
            border-color: var(--eis-accent);
            color: var(--eis-primary);
        }

        .child-pill.active {
            background-color: var(--eis-primary);
            color: #ffffff;
            font-weight: 600;
            border-color: var(--eis-primary);
            box-shadow: 0 2px 6px rgba(93, 121, 54, 0.25);
        }

        .child-pill .child-avatar {
            width: 22px;
            height: 22px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.3);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 0.7rem;
            font-weight: 700;
        }

        /* Mobile Bottom Nav Bar */
        .parent-bottom-nav {
            position: fixed;
            bottom: 0;
            left: 0;
            right: 0;
            height: 64px;
            background: #ffffff;
            border-top: 1.5px solid var(--eis-border);
            display: flex;
            align-items: center;
            justify-content: space-around;
            z-index: 1040;
            box-shadow: 0 -2px 10px rgba(0, 0, 0, 0.05);
        }

        .bottom-nav-item {
            flex: 1;
            min-width: 0;
            padding: 0 2px;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            height: 100%;
            color: var(--eis-text-muted);
            text-decoration: none;
            font-size: clamp(0.58rem, 2.4vw, 0.72rem);
            font-weight: 500;
            transition: color 0.2s ease;
            gap: 2px;
        }

        .bottom-nav-item span {
            max-width: 100%;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
            display: block;
        }

        .bottom-nav-item i {
            font-size: clamp(1rem, 4.2vw, 1.15rem);
            transition: transform 0.2s ease;
        }

        .bottom-nav-item.active {
            color: var(--eis-primary);
            font-weight: 600;
        }

        .bottom-nav-item.active i {
            transform: scale(1.15);
        }

        /* Desktop Nav Links */
        .desktop-nav-link {
            font-size: 0.88rem;
            font-weight: 500;
            color: var(--eis-text);
            text-decoration: none;
            padding: 0.4rem 0.8rem;
            border-radius: 8px;
            transition: all 0.2s ease;
        }

        .desktop-nav-link:hover, .desktop-nav-link.active {
            background-color: var(--eis-primary-subtle);
            color: var(--eis-primary);
            font-weight: 600;
        }

        /* Main Container */
        .parent-main {
            padding: 1rem 0.75rem 5rem;
            max-width: 1200px;
            margin: 0 auto;
        }

        @media (min-width: 768px) {
            body {
                padding-bottom: 0; /* No bottom bar needed on desktop */
            }
            .parent-bottom-nav {
                display: none;
            }
            .parent-main {
                padding: 2rem 1.5rem 4rem;
            }
        }
    </style>
</head>
<body>

    <!-- Parent Top Navbar -->
    <header class="parent-navbar">
        <div class="d-flex align-items-center justify-content-between max-w-1200 mx-auto" style="max-width: 1200px;">
            <!-- Brand -->
            <a href="<?= View::url('/parent/dashboard') ?>" class="parent-brand">
                <div class="parent-brand-icon">
                    <i class="fa-solid fa-graduation-cap"></i>
                </div>
                <div>
                    <span style="font-weight: 700; color: var(--eis-primary); font-size: 1rem; display: block; line-height: 1.1;">ELMWOOD</span>
                    <span style="font-size: 0.68rem; color: var(--eis-text-muted); font-weight: 600; letter-spacing: 0.05em; text-transform: uppercase;">Parent Portal</span>
                </div>
            </a>

            <!-- Desktop Navigation Links -->
            <nav class="d-none d-md-flex align-items-center gap-2">
                <a href="<?= View::url('/parent/dashboard') ?>" class="desktop-nav-link <?= str_contains($_SERVER['REQUEST_URI'] ?? '', '/parent/dashboard') ? 'active' : '' ?>">
                    <i class="fa-solid fa-house-chimney me-1"></i> Dashboard
                </a>
                <a href="<?= View::url('/parent/academics/attendance') ?>" class="desktop-nav-link <?= str_contains($_SERVER['REQUEST_URI'] ?? '', '/attendance') ? 'active' : '' ?>">
                    <i class="fa-solid fa-clipboard-user me-1"></i> Attendance
                </a>
                <a href="<?= View::url('/parent/academics/results') ?>" class="desktop-nav-link <?= str_contains($_SERVER['REQUEST_URI'] ?? '', '/results') ? 'active' : '' ?>">
                    <i class="fa-solid fa-square-poll-vertical me-1"></i> Results
                </a>
                <a href="<?= View::url('/parent/academic-reports') ?>" class="desktop-nav-link <?= (str_contains($_SERVER['REQUEST_URI'] ?? '', '/report-card') || str_contains($_SERVER['REQUEST_URI'] ?? '', '/academic-reports')) ? 'active' : '' ?>">
                    <i class="fa-solid fa-file-invoice me-1"></i> Academic Reports
                </a>
                <a href="<?= View::url('/parent/fees') ?>" class="desktop-nav-link <?= str_contains($_SERVER['REQUEST_URI'] ?? '', '/parent/fees') ? 'active' : '' ?>">
                    <i class="fa-solid fa-wallet me-1"></i> Fees &amp; Payments
                </a>
                <a href="<?= View::url('/parent/pickup') ?>" class="desktop-nav-link <?= (str_contains($_SERVER['REQUEST_URI'] ?? '', '/parent/pickup') && !str_contains($_SERVER['REQUEST_URI'] ?? '', 'movement-history')) ? 'active' : '' ?>">
                    <i class="fa-solid fa-qrcode me-1"></i> Pickup &amp; QR
                </a>
                <a href="<?= View::url('/parent/movement-history') ?>" class="desktop-nav-link <?= str_contains($_SERVER['REQUEST_URI'] ?? '', 'movement-history') ? 'active' : '' ?>">
                    <i class="fa-solid fa-clock-rotate-left me-1"></i> Movement History
                </a>
                <a href="<?= View::url('/parent/academics/learning') ?>" class="desktop-nav-link <?= str_contains($_SERVER['REQUEST_URI'] ?? '', '/learning') ? 'active' : '' ?>">
                    <i class="fa-solid fa-book-open-reader me-1"></i> Learning
                </a>
                <a href="<?= View::url('/parent/live-activities') ?>" class="desktop-nav-link <?= str_contains($_SERVER['REQUEST_URI'] ?? '', '/parent/live-activities') ? 'active' : '' ?>">
                    <i class="fa-solid fa-camera-retro me-1"></i> Live Activities
                </a>
            </nav>

            <!-- User Menu & Notices -->
            <div class="d-flex align-items-center gap-2">
                <a href="<?= View::url('/parent/announcements') ?>" class="btn btn-light border p-2 text-muted position-relative" style="border-radius: 10px;" title="Notices &amp; Messages">
                    <i class="fa-solid fa-bell"></i>
                </a>
                <div class="dropdown">
                    <button class="btn btn-light d-flex align-items-center gap-2 px-2 py-1 border" data-bs-toggle="dropdown" style="border-radius: 10px;">
                        <?php if (!empty($user['avatar'])): ?>
                            <img src="<?= View::asset($user['avatar']) ?>" alt="<?= View::e($user['first_name'] ?? 'Parent') ?>" class="rounded-circle flex-shrink-0" style="width: 30px; height: 30px; object-fit: cover;" onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                            <div style="display: none; width: 30px; height: 30px; border-radius: 50%; background: var(--eis-primary); color: white; align-items: center; justify-content: center; font-weight: 600; font-size: 0.8rem;">
                                <?= strtoupper(substr($user['first_name'] ?? 'P', 0, 1)) ?>
                            </div>
                        <?php else: ?>
                            <div style="width: 30px; height: 30px; border-radius: 50%; background: var(--eis-primary); color: white; display: flex; align-items: center; justify-content: center; font-weight: 600; font-size: 0.8rem;">
                                <?= strtoupper(substr($user['first_name'] ?? 'P', 0, 1)) ?>
                            </div>
                        <?php endif; ?>
                        <span class="d-none d-sm-inline fw-semibold text-truncate" style="max-width: 120px; font-size: 0.85rem; color: var(--eis-text);">
                            <?= View::e($user['first_name'] ?? 'Parent') ?>
                        </span>
                        <i class="fa-solid fa-chevron-down" style="font-size: 0.65rem; color: var(--eis-text-muted);"></i>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end shadow-sm border-0 mt-2" style="border-radius: 12px; min-width: 200px;">
                        <li class="px-3 py-2 border-bottom">
                            <div class="fw-semibold text-truncate"><?= View::e(($user['first_name'] ?? '') . ' ' . ($user['last_name'] ?? '')) ?></div>
                            <div class="text-muted small text-truncate"><?= View::e($user['email'] ?? '') ?></div>
                        </li>
                        <li><a class="dropdown-item py-2" href="<?= View::url('/parent/dashboard') ?>"><i class="fa-solid fa-house-chimney me-2 text-muted"></i> Dashboard</a></li>
                        <li><a class="dropdown-item py-2" href="<?= View::url('/parent/movement-history') ?>"><i class="fa-solid fa-clock-rotate-left me-2 text-muted"></i> Movement History</a></li>
                        <li><a class="dropdown-item py-2" href="<?= View::url('/parent/announcements') ?>"><i class="fa-solid fa-bullhorn me-2 text-muted"></i> Notices &amp; Circulars</a></li>
                        <li><a class="dropdown-item py-2" href="<?= View::url('/') ?>" target="_blank"><i class="fa-solid fa-globe me-2 text-muted"></i> Public Website</a></li>
                        <li><hr class="dropdown-divider my-1"></li>
                        <li><a class="dropdown-item py-2 text-danger" href="<?= View::url('/logout') ?>"><i class="fa-solid fa-arrow-right-from-bracket me-2"></i> Sign Out</a></li>
                    </ul>
                </div>
            </div>
        </div>
    </header>

    <!-- Child Selector Pills Bar (Crucial for Multi-Child Families) -->
    <?php if (!empty($children)): ?>
        <div class="child-switcher-bar">
            <span class="d-none d-sm-inline text-muted me-1" style="font-size: 0.78rem; font-weight: 600; text-transform: uppercase;">
                <i class="fa-solid fa-children me-1"></i> Active Child:
            </span>
            <?php foreach ($children as $ch): ?>
                <?php 
                    $isActive = ($activeChild && (int)$activeChild['id'] === (int)$ch['id']);
                    // Preserve current path when switching children
                    $currentUri = parse_url($_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH);
                ?>
                <a href="<?= View::e($currentUri) ?>?child_id=<?= (int)$ch['id'] ?>" class="child-pill <?= $isActive ? 'active' : '' ?>">
                    <span class="child-avatar">
                        <?= strtoupper(substr($ch['first_name'], 0, 1)) ?>
                    </span>
                    <span><?= View::e($ch['first_name']) ?></span>
                    <span class="badge <?= $isActive ? 'bg-light text-dark' : 'bg-secondary' ?>" style="font-size: 0.65rem; border-radius: 20px;">
                        <?= View::e($ch['class_nickname'] ?: $ch['class_name']) ?>
                    </span>
                </a>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <!-- Main Content Container -->
    <main class="parent-main">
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

    <!-- Mobile Bottom Navigation Bar -->
    <nav class="parent-bottom-nav">
        <a href="<?= View::url('/parent/dashboard') ?>" class="bottom-nav-item <?= str_contains($_SERVER['REQUEST_URI'] ?? '', '/parent/dashboard') ? 'active' : '' ?>">
            <i class="fa-solid fa-house-chimney"></i>
            <span>Home</span>
        </a>
        <a href="<?= View::url('/parent/academics/attendance') ?>" class="bottom-nav-item <?= str_contains($_SERVER['REQUEST_URI'] ?? '', '/attendance') ? 'active' : '' ?>">
            <i class="fa-solid fa-clipboard-user"></i>
            <span>Attendance</span>
        </a>
        <a href="<?= View::url('/parent/academics/results') ?>" class="bottom-nav-item <?= str_contains($_SERVER['REQUEST_URI'] ?? '', '/results') ? 'active' : '' ?>">
            <i class="fa-solid fa-square-poll-vertical"></i>
            <span>Results</span>
        </a>
        <a href="<?= View::url('/parent/academic-reports') ?>" class="bottom-nav-item <?= (str_contains($_SERVER['REQUEST_URI'] ?? '', '/report-card') || str_contains($_SERVER['REQUEST_URI'] ?? '', '/academic-reports')) ? 'active' : '' ?>">
            <i class="fa-solid fa-file-invoice"></i>
            <span>Reports</span>
        </a>
        <a href="<?= View::url('/parent/fees') ?>" class="bottom-nav-item <?= str_contains($_SERVER['REQUEST_URI'] ?? '', '/parent/fees') ? 'active' : '' ?>">
            <i class="fa-solid fa-wallet"></i>
            <span>Fees</span>
        </a>
        <a href="<?= View::url('/parent/live-activities') ?>" class="bottom-nav-item <?= str_contains($_SERVER['REQUEST_URI'] ?? '', '/live-activities') ? 'active' : '' ?>">
            <i class="fa-solid fa-camera-retro"></i>
            <span>Live Feed</span>
        </a>
        <a href="<?= View::url('/parent/pickup') ?>" class="bottom-nav-item <?= str_contains($_SERVER['REQUEST_URI'] ?? '', '/pickup') ? 'active' : '' ?>">
            <i class="fa-solid fa-qrcode"></i>
            <span>Pickup</span>
        </a>
        <a href="<?= View::url('/parent/academics/learning') ?>" class="bottom-nav-item <?= str_contains($_SERVER['REQUEST_URI'] ?? '', '/learning') ? 'active' : '' ?>">
            <i class="fa-solid fa-book-open-reader"></i>
            <span>Learning</span>
        </a>
    </nav>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="<?= View::asset('js/app.js') ?>"></script>
</body>
</html>
