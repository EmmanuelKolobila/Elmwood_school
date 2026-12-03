<?php
use App\Helpers\View;
use App\Helpers\Session;
use App\Helpers\Auth;

$currentUser = $user ?? Auth::user();
$isReception = Auth::hasRole('receptionist');
$roleTitle = $isReception ? 'RECEPTION' : 'GATE SECURITY';
$stationLabel = $isReception ? 'Reception Desk &bull; Arrivals & Handover' : 'Main Campus Gate &bull; Live Scanner';
$roleIcon = $isReception ? 'fa-bell-concierge' : 'fa-shield-halved';
$currentUri = $_SERVER['REQUEST_URI'] ?? '';
$isScannerActive = str_contains($currentUri, '/security/scanner') || str_contains($currentUri, '/security/dashboard') || str_contains($currentUri, '/reception/dashboard');
$isAuditActive = str_contains($currentUri, '/security/audit');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no, viewport-fit=cover">
    <title><?= View::e($title ?? ($isReception ? 'Reception Desk | Elmwood School' : 'Gate Security | Elmwood School')) ?></title>
    <meta name="csrf-token" content="<?= View::e(Session::getCsrfToken()) ?>">
    <meta name="theme-color" content="#5d7936">
    <meta name="mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="default">

    <!-- Google Fonts: Inter -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Bootstrap 5.3 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome 6 Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <!-- html5-qrcode Library for live camera scanning -->
    <script src="https://unpkg.com/html5-qrcode@2.3.8/html5-qrcode.min.js"></script>

    <style>
        :root {
            --eis-bg: #f8faf5;
            --eis-primary: #5d7936;
            --eis-primary-dark: #4a622b;
            --eis-primary-light: #eef4e8;
            --eis-accent: #a3d9f9;
            --eis-text: #2c3e50;
            --eis-border-subtle: #e5e7eb;
            --safe-bottom: env(safe-area-inset-bottom, 0px);
        }

        * {
            -webkit-tap-highlight-color: transparent;
        }

        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
            background-color: var(--eis-bg);
            color: var(--eis-text);
            min-height: 100vh;
            padding-bottom: calc(72px + var(--safe-bottom));
        }

        @media (min-width: 768px) {
            body {
                padding-bottom: 24px;
            }
        }

        /* Top Security Header */
        .security-header {
            background-color: #ffffff;
            border-bottom: 2px solid var(--eis-primary);
            box-shadow: 0 2px 8px rgba(0,0,0,0.06);
            position: sticky;
            top: 0;
            z-index: 1020;
        }

        .security-brand-badge {
            background: var(--eis-primary);
            color: #ffffff;
            border-radius: 6px;
            padding: 3px 8px;
            font-weight: 700;
            letter-spacing: 0.05em;
            font-size: 0.75rem;
        }

        .btn-primary-eis {
            background-color: var(--eis-primary);
            color: #ffffff;
            border: none;
            font-weight: 600;
            transition: all 0.2s ease;
        }

        .btn-primary-eis:hover, .btn-primary-eis:active {
            background-color: var(--eis-primary-dark);
            color: #ffffff;
        }

        .pulse-live {
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background: #10b981;
            display: inline-block;
            box-shadow: 0 0 0 rgba(16, 185, 129, 0.4);
            animation: pulse 1.8s infinite;
        }

        @keyframes pulse {
            0% { box-shadow: 0 0 0 0 rgba(16, 185, 129, 0.7); }
            70% { box-shadow: 0 0 0 8px rgba(16, 185, 129, 0); }
            100% { box-shadow: 0 0 0 0 rgba(16, 185, 129, 0); }
        }

        /* Mobile Bottom Nav Bar */
        .portal-bottom-nav {
            position: fixed;
            bottom: 0;
            left: 0;
            right: 0;
            height: calc(64px + var(--safe-bottom));
            padding-bottom: var(--safe-bottom);
            background: #ffffff;
            border-top: 1.5px solid var(--eis-border-subtle);
            display: flex;
            align-items: center;
            justify-content: space-around;
            z-index: 1040;
            box-shadow: 0 -3px 12px rgba(0, 0, 0, 0.06);
        }

        .bottom-nav-item {
            flex: 1;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            height: 100%;
            color: #64748b;
            text-decoration: none;
            font-size: 0.72rem;
            font-weight: 600;
            gap: 3px;
            position: relative;
            background: none;
            border: none;
            padding: 0;
        }

        .bottom-nav-item i {
            font-size: 1.25rem;
            transition: transform 0.2s ease, color 0.2s ease;
        }

        .bottom-nav-item.active {
            color: var(--eis-primary);
        }

        .bottom-nav-item.active i {
            transform: scale(1.15);
            color: var(--eis-primary);
        }

        /* Scan floating center action button */
        .bottom-nav-scan-btn {
            position: relative;
            top: -12px;
            width: 52px;
            height: 52px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--eis-primary), var(--eis-primary-dark));
            color: white !important;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 4px 14px rgba(93, 121, 54, 0.45);
            border: 3px solid #ffffff;
            flex-direction: column;
        }

        .bottom-nav-scan-btn i {
            font-size: 1.4rem !important;
            transform: none !important;
        }

        @media (min-width: 768px) {
            .portal-bottom-nav {
                display: none !important;
            }
        }

        /* Touch target improvements */
        .btn, .form-control, .input-group-text {
            touch-action: manipulation;
        }

        /* Mobile card styling */
        .mobile-touch-card {
            transition: transform 0.15s ease, box-shadow 0.15s ease;
        }
        .mobile-touch-card:active {
            transform: scale(0.98);
        }
    </style>
</head>
<body>

    <!-- Security & Reception Top Navigation Bar -->
    <header class="security-header py-2 px-2 px-sm-3 px-md-4">
        <div class="container-fluid d-flex justify-content-between align-items-center">
            <!-- Left Branding -->
            <div class="d-flex align-items-center gap-2 gap-sm-3">
                <a href="<?= View::url($isReception ? '/reception/dashboard' : '/security/scanner') ?>" class="text-decoration-none d-flex align-items-center gap-2">
                    <div style="width: 36px; height: 36px; border-radius: 10px; background: var(--eis-primary); color: white; display: flex; align-items: center; justify-content: center; font-size: 1.05rem; flex-shrink: 0;">
                        <i class="fa-solid <?= $roleIcon ?>"></i>
                    </div>
                    <div>
                        <div class="d-flex align-items-center gap-1 gap-sm-2">
                            <span class="fw-bold fs-6 text-dark mb-0 d-none d-sm-inline">ELMWOOD SCHOOL</span>
                            <span class="fw-bold fs-6 text-dark mb-0 d-inline d-sm-none">ELMWOOD</span>
                            <span class="security-brand-badge"><?= $roleTitle ?></span>
                        </div>
                        <small class="text-muted d-block" style="font-size: 0.72rem; line-height: 1.2;">
                            <span class="pulse-live me-1"></span> <?= $stationLabel ?>
                        </small>
                    </div>
                </a>
            </div>

            <!-- Right Controls -->
            <div class="d-flex align-items-center gap-1 gap-sm-2">
                <!-- Desktop Navigation Links -->
                <a href="<?= View::url('/security/scanner') ?>" class="btn btn-sm <?= $isScannerActive ? 'btn-success text-white' : 'btn-outline-success' ?> fw-semibold d-none d-md-inline-flex align-items-center">
                    <i class="fa-solid fa-qrcode me-1"></i> Scanner
                </a>
                <a href="<?= View::url('/security/audit') ?>" class="btn btn-sm <?= $isAuditActive ? 'btn-secondary text-white' : 'btn-outline-secondary' ?> fw-semibold d-none d-md-inline-flex align-items-center">
                    <i class="fa-solid fa-clipboard-list me-1"></i> Audit Trail
                </a>
                <?php if (Auth::hasRole('super_admin')): ?>
                    <a href="<?= View::url('/admin/dashboard') ?>" class="btn btn-sm btn-light border fw-semibold d-none d-sm-inline-flex align-items-center">
                        <i class="fa-solid fa-gauge me-1"></i> Admin
                    </a>
                <?php endif; ?>

                <!-- User Dropdown Menu -->
                <div class="dropdown">
                    <button class="btn btn-sm btn-light border dropdown-toggle fw-semibold py-1 px-2 px-sm-3 d-flex align-items-center gap-1" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                        <i class="fa-solid <?= $isReception ? 'fa-user-nurse' : 'fa-user-shield' ?> text-success"></i>
                        <span class="d-none d-sm-inline"><?= View::e($currentUser['first_name'] ?? 'Staff') ?></span>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end shadow border-0 mt-2" style="border-radius: 12px; min-width: 220px;">
                        <li class="px-3 py-2 border-bottom">
                            <div class="fw-bold text-dark text-truncate"><?= View::e(($currentUser['first_name'] ?? '') . ' ' . ($currentUser['last_name'] ?? '')) ?></div>
                            <small class="badge bg-light text-muted border text-uppercase" style="font-size: 0.7rem;"><?= $roleTitle ?></small>
                        </li>
                        <li><a class="dropdown-item py-2" href="<?= View::url('/security/scanner') ?>"><i class="fa-solid fa-camera me-2 text-success"></i> Gate Scanner</a></li>
                        <li><a class="dropdown-item py-2" href="<?= View::url('/security/audit') ?>"><i class="fa-solid fa-history me-2 text-secondary"></i> Verification Logs</a></li>
                        <?php if (Auth::hasRole('super_admin')): ?>
                            <li><a class="dropdown-item py-2" href="<?= View::url('/admin/dashboard') ?>"><i class="fa-solid fa-gauge me-2 text-primary"></i> Super Admin</a></li>
                        <?php endif; ?>
                        <li><hr class="dropdown-divider my-1"></li>
                        <li><a class="dropdown-item py-2 text-danger fw-semibold" href="<?= View::url('/logout') ?>"><i class="fa-solid fa-arrow-right-from-bracket me-2"></i> Sign Out</a></li>
                    </ul>
                </div>
            </div>
        </div>
    </header>

    <!-- Main Content -->
    <main class="container-fluid py-2 py-md-4 px-2 px-sm-3 px-md-4">
        <!-- Flash messages -->
        <?php if (Session::hasFlash('success')): ?>
            <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm mb-3" role="alert" style="border-radius: 12px;">
                <i class="fa-solid fa-circle-check me-2"></i> <?= View::e(Session::getFlash('success')) ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <?php if (Session::hasFlash('danger')): ?>
            <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm mb-3" role="alert" style="border-radius: 12px;">
                <i class="fa-solid fa-circle-exclamation me-2"></i> <?= View::e(Session::getFlash('danger')) ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <?= $content ?? '' ?>
    </main>

    <!-- Mobile App Bottom Navigation Bar (< 768px) -->
    <nav class="portal-bottom-nav">
        <!-- Live Queue tab -->
        <a href="<?= View::url('/security/scanner') ?>#feed-section" onclick="if(window.switchMobileTab){window.switchMobileTab('view-feed'); return false;}" class="bottom-nav-item <?= $isScannerActive ? '' : '' ?>" id="bottom-nav-feed">
            <i class="fa-solid fa-list-check"></i>
            <span>Queue</span>
        </a>

        <!-- Center Scan Action Button (Prominent Floating Button) -->
        <a href="<?= View::url('/security/scanner') ?>" onclick="if(window.activateMobileCameraModal){window.activateMobileCameraModal(); return false;}" class="bottom-nav-item bottom-nav-scan-btn" title="Scan Pass">
            <i class="fa-solid fa-qrcode"></i>
        </a>

        <!-- Enter Pass Code tab -->
        <a href="<?= View::url('/security/scanner') ?>#manual-section" onclick="if(window.focusManualInput){window.focusManualInput(); return false;}" class="bottom-nav-item">
            <i class="fa-solid fa-keyboard"></i>
            <span>Enter Code</span>
        </a>

        <!-- Audit History -->
        <a href="<?= View::url('/security/audit') ?>" class="bottom-nav-item <?= $isAuditActive ? 'active' : '' ?>">
            <i class="fa-solid fa-clock-rotate-left"></i>
            <span>Logs</span>
        </a>
    </nav>

    <!-- Bootstrap 5 JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="<?= View::asset('js/app.js') ?>"></script>
</body>
</html>