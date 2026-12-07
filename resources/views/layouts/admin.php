<?php
use App\Helpers\Auth;
use App\Helpers\Session;
use App\Helpers\View;
use App\Models\AcademicYear;

$user = Auth::user();
$currentTerm = null;
$pendingVerificationCount = 0;
$pendingLiveActivityCount = 0;
try {
    $currentTerm = AcademicYear::getCurrentTerm();
    $pendingVerificationCount = (int)\App\Helpers\Database::fetchColumn(
        "SELECT COUNT(*) FROM offline_payment_submissions WHERE status IN ('Pending Verification', 'More Information Requested')"
    );
    $pendingLiveActivityCount = (int)\App\Helpers\Database::fetchColumn(
        "SELECT COUNT(*) FROM school_activity_posts WHERE status = 'PENDING_APPROVAL'"
    );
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
            --sidebar-width: 274px;
        }

        body {
            background-color: var(--eis-bg);
            overflow-x: hidden;
        }

        /* Redesigned Executive Sidebar */
        .admin-sidebar {
            width: var(--sidebar-width);
            height: 100vh;
            position: fixed;
            top: 0;
            left: 0;
            background: linear-gradient(180deg, #ffffff 0%, #fcfdf9 100%);
            border-right: 1px solid var(--eis-border);
            box-shadow: 4px 0 24px rgba(30, 38, 20, 0.04);
            z-index: 1040;
            display: flex;
            flex-direction: column;
            transition: transform 0.3s ease;
        }

        .sidebar-brand {
            padding: 1.05rem 1.25rem;
            display: flex;
            align-items: center;
            gap: 12px;
            background: linear-gradient(135deg, #fafaea 0%, #ffffff 100%);
            border-bottom: 1px solid var(--eis-border);
        }

        .sidebar-brand-logo {
            width: 48px;
            height: 48px;
            border-radius: 12px;
            background: #ffffff;
            border: 1.5px solid var(--eis-border);
            padding: 4px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            box-shadow: 0 3px 10px rgba(93, 121, 54, 0.1);
        }

        .sidebar-brand-logo img {
            width: 100%;
            height: 100%;
            object-fit: contain;
        }

        .sidebar-brand-pill {
            display: inline-block;
            font-size: 0.63rem;
            font-weight: 700;
            letter-spacing: 0.09em;
            color: var(--eis-primary);
            background: var(--eis-primary-subtle);
            padding: 2px 8px;
            border-radius: 999px;
            margin-top: 2px;
        }

        .sidebar-nav {
            padding: 0.75rem 0.65rem 1.5rem;
            overflow-y: auto;
            flex-grow: 1;
            scrollbar-width: thin;
            scrollbar-color: rgba(93, 121, 54, 0.25) transparent;
        }

        .sidebar-nav::-webkit-scrollbar {
            width: 5px;
        }

        .sidebar-nav::-webkit-scrollbar-track {
            background: transparent;
        }

        .sidebar-nav::-webkit-scrollbar-thumb {
            background: rgba(93, 121, 54, 0.25);
            border-radius: 10px;
        }

        .nav-group {
            margin-bottom: 0.55rem;
        }

        .nav-section-btn {
            width: 100%;
            background-color: var(--eis-accent-subtle);
            border: 0;
            border-left: 3px solid var(--eis-accent);
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            font-size: 0.7rem;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            color: #166596;
            font-weight: 700;
            padding: 0.48rem 0.75rem;
            margin-top: 0.25rem;
            margin-bottom: 0.25rem;
            cursor: pointer;
            transition: all 0.2s ease;
        }

        .nav-section-btn:hover {
            background-color: #e2f3fd;
            border-left-color: #5cb8ee;
            color: #0f4f77;
        }

        .nav-section-btn .section-caret {
            font-size: 0.65rem;
            transition: transform 0.22s ease;
            color: #166596;
            opacity: 0.85;
        }

        .nav-group.collapsed .section-caret {
            transform: rotate(-90deg);
        }

        .nav-group.collapsed .nav-group-items {
            display: none;
        }

        .sidebar-link {
            position: relative;
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 0.5rem 0.7rem;
            margin: 0.14rem 0;
            border-radius: 12px;
            color: var(--eis-text);
            font-size: 0.855rem;
            font-weight: 500;
            text-decoration: none;
            transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .sidebar-link .link-icon {
            width: 30px;
            height: 30px;
            border-radius: 9px;
            background-color: #f3f5ec;
            color: var(--eis-primary);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 0.88rem;
            flex-shrink: 0;
            transition: all 0.2s ease;
        }

        .sidebar-link .link-label {
            flex: 1;
            line-height: 1.25;
        }

        .sidebar-link:hover {
            background-color: var(--eis-primary-subtle);
            color: var(--eis-primary);
            transform: translateX(3px);
        }

        .sidebar-link:hover .link-icon {
            background-color: #ffffff;
            color: var(--eis-primary);
            box-shadow: 0 2px 6px rgba(93, 121, 54, 0.12);
        }

        .sidebar-link.active {
            background: linear-gradient(135deg, #5d7936 0%, #4a622a 100%);
            color: #ffffff !important;
            font-weight: 600;
            box-shadow: 0 6px 14px rgba(93, 121, 54, 0.28);
            transform: translateX(0);
        }

        .sidebar-link.active::before {
            content: '';
            position: absolute;
            left: -4px;
            top: 8px;
            bottom: 8px;
            width: 4px;
            border-radius: 4px;
            background-color: var(--eis-accent);
        }

        .sidebar-link.active .link-icon {
            background-color: rgba(255, 255, 255, 0.2);
            color: #ffffff;
            box-shadow: none;
        }

        .sidebar-link.active:hover {
            background: linear-gradient(135deg, #536d2f 0%, #415724 100%);
            color: #ffffff;
        }

        .sidebar-badge-pill {
            font-size: 0.68rem;
            padding: 2px 7px;
            border-radius: 999px;
            font-weight: 700;
        }

        .sidebar-link.text-danger .link-icon {
            background-color: #fdebee;
            color: #dc2626;
        }

        .sidebar-link.text-danger:hover {
            background-color: #fdebee;
            color: #b91c1c;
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
    <?php
        $sidebarGroups = [
            [
                'id'    => 'core',
                'title' => 'Core Management',
                'items' => [
                    ['url' => '/admin/dashboard', 'icon' => 'fa-gauge-high',    'label' => 'Dashboard',         'active' => View::isActive('/admin/dashboard')],
                    ['url' => '/admin/structure', 'icon' => 'fa-sitemap',       'label' => 'School Structure',  'active' => View::isActive('/admin/structure')],
                    ['url' => '/admin/calendar',  'icon' => 'fa-calendar-days', 'label' => 'Academic Calendar', 'active' => View::isActive('/admin/calendar')],
                ],
            ],
            [
                'id'    => 'students',
                'title' => 'Students & Enrolment',
                'items' => [
                    ['url' => '/admin/students',         'icon' => 'fa-user-graduate',        'label' => 'Student Directory',       'active' => View::isActive('/admin/students') && !View::isActive('/admin/students/create') && !View::isActive('/admin/students/promote')],
                    ['url' => '/admin/students/create',  'icon' => 'fa-user-plus',            'label' => 'Register Student',        'active' => View::isActive('/admin/students/create')],
                    ['url' => '/admin/students/promote', 'icon' => 'fa-arrow-up-right-dots',  'label' => 'Promotions & Transfers',  'active' => View::isActive('/admin/students/promote')],
                ],
            ],
            [
                'id'    => 'parents',
                'title' => 'Parents & Guardians',
                'items' => [
                    ['url' => '/admin/parents',        'icon' => 'fa-hands-holding-child', 'label' => 'Parent Directory',   'active' => View::isActive('/admin/parents') && !View::isActive('/admin/parents/create')],
                    ['url' => '/admin/parents/create', 'icon' => 'fa-user-tag',            'label' => 'Add Parent Account', 'active' => View::isActive('/admin/parents/create')],
                ],
            ],
            [
                'id'    => 'staff',
                'title' => 'Staff & Educators',
                'items' => [
                    ['url' => '/admin/teachers', 'icon' => 'fa-chalkboard-user', 'label' => 'Teachers & Classes',   'active' => View::isActive('/admin/teachers')],
                    ['url' => '/admin/staff',    'icon' => 'fa-id-badge',        'label' => 'Reception & Security', 'active' => View::isActive('/admin/staff')],
                ],
            ],
            [
                'id'    => 'academics',
                'title' => 'Academic Management',
                'items' => [
                    ['url' => '/admin/academic/dashboard',            'icon' => 'fa-chart-line',          'label' => 'Academic Dashboard',          'active' => View::isActive('/admin/academic/dashboard')],
                    ['url' => '/admin/academic/subjects',             'icon' => 'fa-book',                'label' => 'Subjects Management',         'active' => View::isActive('/admin/academic/subjects')],
                    ['url' => '/admin/academic/class-subjects',       'icon' => 'fa-layer-group',         'label' => 'Class & Subject Assignment',  'active' => View::isActive('/admin/academic/class-subjects')],
                    ['url' => '/admin/academic/assessments',          'icon' => 'fa-sliders',             'label' => 'Assessment Configuration',    'active' => View::isActive('/admin/academic/assessments')],
                    ['url' => '/admin/academic/grading',              'icon' => 'fa-award',               'label' => 'Grading System',              'active' => View::isActive('/admin/academic/grading')],
                    ['url' => '/admin/academic/teachers',             'icon' => 'fa-chalkboard-user',     'label' => 'Teacher & Lead Assignment',   'active' => View::isActive('/admin/academic/teachers')],
                    ['url' => '/admin/academic/permissions',          'icon' => 'fa-key',                 'label' => 'Result Entry Permissions',    'active' => View::isActive('/admin/academic/permissions')],
                    ['url' => '/admin/academic/results',              'icon' => 'fa-table-list',          'label' => 'Results Management',          'active' => View::isActive('/admin/academic/results')],
                    ['url' => '/admin/academic/approvals',            'icon' => 'fa-stamp',               'label' => 'Result Approval & Locks',     'active' => View::isActive('/admin/academic/approvals')],
                    ['url' => '/admin/academic/report-cards',         'icon' => 'fa-file-invoice',        'label' => 'Report Card Generation',      'active' => View::isActive('/admin/academic/report-cards') || View::isActive('/admin/report-cards')],
                    ['url' => '/admin/academic/report-card-settings', 'icon' => 'fa-file-pen',            'label' => 'Report Card Template',        'active' => View::isActive('/admin/academic/report-card-settings')],
                    ['url' => '/admin/academic/reports',              'icon' => 'fa-chart-column',        'label' => 'Academic Performance Reports','active' => View::isActive('/admin/academic/reports')],
                    ['url' => '/admin/academic/audit-logs',           'icon' => 'fa-clock-rotate-left',   'label' => 'Result History & Audit Logs', 'active' => View::isActive('/admin/academic/audit-logs')],
                    ['url' => '/admin/attendance',                    'icon' => 'fa-clipboard-user',      'label' => 'School Attendance',           'active' => View::isActive('/admin/attendance')],
                ],
            ],
            [
                'id'    => 'live_activities',
                'title' => 'LIVE ACTIVITIES MANAGEMENT',
                'items' => [
                    ['url' => '/admin/live-activities/dashboard',           'icon' => 'fa-camera-retro',       'label' => 'Live Activities Dashboard',  'active' => View::isExact('/admin/live-activities') || View::isActive('/admin/live-activities/dashboard')],
                    ['url' => '/admin/live-activities/posts',               'icon' => 'fa-newspaper',          'label' => 'Activity Posts',             'active' => View::isActive('/admin/live-activities/posts')],
                    ['url' => '/admin/live-activities/gallery',             'icon' => 'fa-photo-film',         'label' => 'Media Gallery',              'active' => View::isActive('/admin/live-activities/gallery')],
                    ['url' => '/admin/live-activities/teacher-permissions', 'icon' => 'fa-user-shield',        'label' => 'Teacher Permissions',        'active' => View::isActive('/admin/live-activities/teacher-permissions')],
                    ['url' => '/admin/live-activities/class-permissions',   'icon' => 'fa-school-circle-check','label' => 'Class Permissions',          'active' => View::isActive('/admin/live-activities/class-permissions')],
                    ['url' => '/admin/live-activities/consents',            'icon' => 'fa-file-signature',     'label' => 'Parent Consent Management',  'active' => View::isActive('/admin/live-activities/consents')],
                    ['url' => '/admin/live-activities/approvals',           'icon' => 'fa-check-double',       'label' => 'Pending Approvals',          'active' => View::isActive('/admin/live-activities/approvals'), 'badge' => $pendingLiveActivityCount > 0 ? $pendingLiveActivityCount : null],
                    ['url' => '/admin/live-activities/published',           'icon' => 'fa-circle-check',       'label' => 'Published Activities',       'active' => View::isActive('/admin/live-activities/published')],
                    ['url' => '/admin/live-activities/archived',            'icon' => 'fa-box-archive',        'label' => 'Archived Activities',        'active' => View::isActive('/admin/live-activities/archived')],
                    ['url' => '/admin/live-activities/storage',             'icon' => 'fa-hard-drive',         'label' => 'Media Storage Management',   'active' => View::isActive('/admin/live-activities/storage')],
                    ['url' => '/admin/live-activities/reports',             'icon' => 'fa-chart-pie',          'label' => 'Activity Reports',           'active' => View::isActive('/admin/live-activities/reports')],
                    ['url' => '/admin/live-activities/settings',            'icon' => 'fa-sliders',            'label' => 'Settings & Configuration',   'active' => View::isActive('/admin/live-activities/settings')],
                    ['url' => '/admin/live-activities/audit-logs',          'icon' => 'fa-clipboard-list',     'label' => 'Audit Logs',                 'active' => View::isActive('/admin/live-activities/audit-logs')],
                ],
            ],
            [
                'id'    => 'finance',
                'title' => 'Finance & Accounts',
                'items' => [
                    ['url' => '/admin/finance',                     'icon' => 'fa-chart-line',          'label' => 'Financial Overview',       'active' => View::isExact('/admin/finance') || View::isActive('/admin/fees')],
                    ['url' => '/admin/finance/academic-fees',       'icon' => 'fa-graduation-cap',      'label' => 'Academic Fees Management', 'active' => View::isActive('/admin/finance/academic-fees') || (View::isActive('/admin/finance/fees') && ($fee['fee_scope'] ?? '') !== 'Additional')],
                    ['url' => '/admin/finance/additional-fees',     'icon' => 'fa-layer-group',         'label' => 'Additional Fees',          'active' => View::isActive('/admin/finance/additional-fees') || (View::isActive('/admin/finance/fees') && ($fee['fee_scope'] ?? '') === 'Additional')],
                    ['url' => '/admin/finance/accounts',            'icon' => 'fa-address-book',        'label' => 'Student Fee Accounts',     'active' => View::isActive('/admin/finance/accounts')],
                    ['url' => '/admin/finance/transactions',        'icon' => 'fa-money-bill-transfer', 'label' => 'Payments & Transactions',  'active' => View::isActive('/admin/finance/transactions') || View::isActive('/admin/finance/record-payment') || View::isActive('/admin/finance/receipt')],
                    ['url' => '/admin/finance/verification',        'icon' => 'fa-file-shield',         'label' => 'Payment Verification',     'active' => View::isActive('/admin/finance/verification'), 'badge' => $pendingVerificationCount > 0 ? $pendingVerificationCount : null],
                    ['url' => '/admin/finance/notices',             'icon' => 'fa-bell-concierge',      'label' => 'Fee Notices & Reminders',  'active' => View::isActive('/admin/finance/notices')],
                    ['url' => '/admin/finance/instalments',         'icon' => 'fa-calendar-check',      'label' => 'Instalment Management',    'active' => View::isActive('/admin/finance/instalments')],
                    ['url' => '/admin/finance/income-expenses',     'icon' => 'fa-scale-balanced',      'label' => 'Income & Expenses',        'active' => View::isActive('/admin/finance/income-expenses')],
                    ['url' => '/admin/finance/reconciliation',      'icon' => 'fa-arrows-rotate',       'label' => 'Payment Reconciliation',   'active' => View::isActive('/admin/finance/reconciliation')],
                    ['url' => '/admin/finance/refunds-adjustments', 'icon' => 'fa-rotate-left',         'label' => 'Refunds & Adjustments',    'active' => View::isActive('/admin/finance/refunds-adjustments')],
                    ['url' => '/admin/finance/reports',             'icon' => 'fa-file-excel',          'label' => 'Financial Reports',        'active' => View::isActive('/admin/finance/reports')],
                    ['url' => '/admin/finance/audit-logs',          'icon' => 'fa-clock-rotate-left',   'label' => 'Financial Audit Trail',    'active' => View::isActive('/admin/finance/audit-logs')],
                ],
            ],
            [
                'id'    => 'gate',
                'title' => 'Gate Safety & Drop-offs',
                'items' => [
                    ['url' => '/admin/pickup',           'icon' => 'fa-shield-cat',        'label' => 'Pickup Monitor',        'active' => View::isActive('/admin/pickup') && !View::isActive('/admin/pickup/audit') && !View::isActive('/admin/pickup/settings')],
                    ['url' => '/admin/movement-records', 'icon' => 'fa-clock-rotate-left', 'label' => 'Movement Records',      'active' => View::isActive('/admin/movement-records')],
                    ['url' => '/security/scanner',       'icon' => 'fa-camera',            'label' => 'Gate Scanner Terminal', 'active' => false, 'blank' => true],
                    ['url' => '/admin/pickup/audit',     'icon' => 'fa-clipboard-check',   'label' => 'Verification Audit',    'active' => View::isActive('/admin/pickup/audit')],
                    ['url' => '/admin/pickup/settings',  'icon' => 'fa-map-location-dot',  'label' => 'Campus GPS & Geofence', 'active' => View::isActive('/admin/pickup/settings')],
                ],
            ],
            [
                'id'    => 'comm',
                'title' => 'Communication & Notices',
                'items' => [
                    ['url' => '/admin/communication/messages',      'icon' => 'fa-paper-plane', 'label' => 'Bulk Messaging',    'active' => View::isActive('/admin/communication/messages')],
                    ['url' => '/admin/communication/announcements', 'icon' => 'fa-bullhorn',    'label' => 'Notice Board',      'active' => View::isActive('/admin/communication/announcements')],
                    ['url' => '/admin/communication/inquiries',     'icon' => 'fa-inbox',       'label' => 'Website Inquiries', 'active' => View::isActive('/admin/communication/inquiries')],
                ],
            ],
            [
                'id'    => 'cms',
                'title' => 'Website CMS & Media',
                'items' => [
                    ['url' => '/admin/cms/pages',      'icon' => 'fa-pen-to-square', 'label' => 'Page Content Editor',  'active' => View::isActive('/admin/cms/pages')],
                    ['url' => '/admin/cms/events',     'icon' => 'fa-calendar-days', 'label' => 'School Calendar',      'active' => View::isActive('/admin/cms/events')],
                    ['url' => '/admin/cms/activities', 'icon' => 'fa-images',        'label' => 'Activities & Gallery', 'active' => View::isActive('/admin/cms/activities')],
                ],
            ],
            [
                'id'    => 'system',
                'title' => 'System & Portals',
                'items' => [
                    ['url' => '/',       'icon' => 'fa-arrow-up-right-from-square', 'label' => 'Public Website', 'active' => false, 'blank' => true],
                    ['url' => '/logout', 'icon' => 'fa-right-from-bracket',         'label' => 'Sign Out',       'active' => false, 'danger' => true],
                ],
            ],
        ];
    ?>
    <aside class="admin-sidebar" id="adminSidebar">
        <!-- Brand -->
        <a href="<?= View::url('/admin/dashboard') ?>" class="sidebar-brand text-decoration-none">
            <div class="sidebar-brand-logo">
                <img src="<?= View::url('/images/logo_polished.png') ?>" alt="Elmwood School Crest">
            </div>
            <div>
                <h5 class="brand-title mb-0" style="font-size: 1.05rem; letter-spacing: 0.03em; color: var(--eis-text);">ELMWOOD</h5>
                <span class="sidebar-brand-pill">ADMINISTRATION</span>
            </div>
        </a>

        <!-- Navigation Menu -->
        <div class="sidebar-nav" id="adminSidebarNav">
            <?php foreach ($sidebarGroups as $group): ?>
                <?php
                    $hasActive = false;
                    foreach ($group['items'] as $it) {
                        if (!empty($it['active'])) {
                            $hasActive = true;
                            break;
                        }
                    }
                ?>
                <div class="nav-group" data-group-id="<?= View::e($group['id']) ?>" data-has-active="<?= $hasActive ? '1' : '0' ?>">
                    <button type="button" class="nav-section-btn" aria-expanded="true">
                        <span><?= View::e($group['title']) ?></span>
                        <i class="fa-solid fa-chevron-down section-caret"></i>
                    </button>
                    <div class="nav-group-items">
                        <?php foreach ($group['items'] as $item): ?>
                            <a href="<?= View::url($item['url']) ?>"
                               <?= !empty($item['blank']) ? 'target="_blank"' : '' ?>
                               class="sidebar-link <?= !empty($item['active']) ? 'active' : '' ?> <?= !empty($item['danger']) ? 'text-danger' : '' ?>">
                                <span class="link-icon"><i class="fa-solid <?= View::e($item['icon']) ?>"></i></span>
                                <span class="link-label"><?= View::e($item['label']) ?></span>
                                <?php if (!empty($item['badge'])): ?>
                                    <span class="sidebar-badge-pill <?= !empty($item['active']) ? 'bg-white text-dark' : 'bg-danger text-white' ?>">
                                        <?= (int)$item['badge'] ?>
                                    </span>
                                <?php endif; ?>
                            </a>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endforeach; ?>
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

        // Keep selected sidebar item visibly highlighted, remember scroll position & collapsed groups
        (function() {
            const navContainer = document.getElementById('adminSidebarNav');
            const navLinks = document.querySelectorAll('.admin-sidebar .sidebar-link:not([target="_blank"])');
            const groups = document.querySelectorAll('.admin-sidebar .nav-group');
            const SCROLL_KEY = 'eis_admin_sidebar_scroll';
            const COLLAPSED_KEY = 'eis_admin_sidebar_collapsed';

            let collapsedMap = {};
            try {
                collapsedMap = JSON.parse(sessionStorage.getItem(COLLAPSED_KEY) || '{}') || {};
            } catch (e) {}

            groups.forEach(function(group) {
                const gid = group.getAttribute('data-group-id');
                const hasActive = group.getAttribute('data-has-active') === '1';
                const btn = group.querySelector('.nav-section-btn');

                // Always keep the group containing the active page open
                if (!hasActive && gid && collapsedMap[gid]) {
                    group.classList.add('collapsed');
                    if (btn) btn.setAttribute('aria-expanded', 'false');
                }

                if (btn) {
                    btn.addEventListener('click', function() {
                        const isCollapsed = group.classList.toggle('collapsed');
                        btn.setAttribute('aria-expanded', isCollapsed ? 'false' : 'true');
                        if (gid) {
                            collapsedMap[gid] = isCollapsed;
                            try { sessionStorage.setItem(COLLAPSED_KEY, JSON.stringify(collapsedMap)); } catch (e) {}
                        }
                    });
                }
            });

            if (navContainer) {
                try {
                    const savedScroll = sessionStorage.getItem(SCROLL_KEY);
                    if (savedScroll !== null) {
                        navContainer.scrollTop = parseInt(savedScroll, 10) || 0;
                    }
                } catch (e) {}
            }

            const activeLink = document.querySelector('.admin-sidebar .sidebar-link.active');
            if (activeLink && navContainer) {
                const cRect = navContainer.getBoundingClientRect();
                const aRect = activeLink.getBoundingClientRect();
                if (aRect.top < cRect.top || aRect.bottom > cRect.bottom) {
                    activeLink.scrollIntoView({ block: 'center', behavior: 'auto' });
                }
            }

            navLinks.forEach(function(link) {
                link.addEventListener('click', function() {
                    navLinks.forEach(function(item) { item.classList.remove('active'); });
                    link.classList.add('active');
                    if (navContainer) {
                        try { sessionStorage.setItem(SCROLL_KEY, String(navContainer.scrollTop)); } catch (e) {}
                    }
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
