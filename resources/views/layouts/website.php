<?php
use App\Helpers\Auth;
use App\Helpers\Session;
use App\Helpers\View;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= View::e($title ?? 'Elmwood International School') ?></title>
    <meta name="description" content="Elmwood International School offers exceptional British & international early years, primary education, and SEND support at the AROA iCan Centre.">
    <meta name="csrf-token" content="<?= View::e(Session::getCsrfToken()) ?>">

    <!-- Google Fonts: Poppins -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Bootstrap 5 & Font Awesome 6 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <!-- Elmwood Custom Stylesheets -->
    <link rel="stylesheet" href="<?= View::asset('css/style.css') ?>">
    <link rel="stylesheet" href="<?= View::asset('css/website.css') ?>">
</head>
<body>

    <!-- 1. Top Info Bar -->
    <div class="top-info-bar d-none d-md-block">
        <div class="container">
            <div class="d-flex justify-content-between align-items-center">
                <div class="d-flex gap-4">
                    <span><i class="fa-solid fa-phone me-1 text-accent"></i> +233 540 323 877</span>
                    <span><i class="fa-solid fa-envelope me-1 text-accent"></i> info@elmwoodschool.com</span>
                    <span><i class="fa-solid fa-location-dot me-1 text-accent"></i> Ghana, Kumasi, Ahoju </span>
                </div>
                <div class="d-flex gap-3 align-items-center">
                    <span><i class="fa-regular fa-clock me-1 text-accent"></i> Mon - Fri: 7:30 AM - 4:30 PM</span>
                    <?php if (Auth::check()): ?>
                        <a href="<?= View::url(Auth::getDashboardUrl()) ?>" class="badge-accent text-decoration-none">
                            <i class="fa-solid fa-user-check me-1"></i> Dashboard (<?= View::e(Auth::user()['first_name'] ?? 'User') ?>)
                        </a>
                    <?php else: ?>
                        <a href="<?= View::url('/login') ?>" class="text-white text-decoration-none">
                            <i class="fa-solid fa-arrow-right-to-bracket me-1 text-accent"></i> Staff Portal
                        </a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <!-- 2. Main Navigation Bar -->
    <nav class="navbar navbar-expand-lg navbar-elmwood sticky-top">
        <div class="container">
            <a class="navbar-brand navbar-brand-wrapper" href="<?= View::url('/') ?>">
                <!-- <div class="brand-crest"  style="background: transparent; width: 130px; height: 65px; display: flex; align-items: center; justify-content: center; overflow: hidden;">
                     <img src="images/logo.png" alt="School Logo" style="width: 80%; height: 100%; object-fit: contain;">
                </div> -->
                 <div class="brand-crest mx-auto mb-3"
                            style=" width: 130px; height: 65px; background: transparent; animation: gentleShake 2s ease-in-out infinite;">

                            <img src="images/logo.png"
                                alt="School Logo"
                                style="width: 80%; height: 100%; object-fit: contain;">

                        </div>

                        <style>
                        @keyframes gentleShake {
                            0%, 100% { transform: translateX(0) rotate(0deg); }
                            25% { transform: translateX(-3px) rotate(-2deg); }
                            50% { transform: translateX(3px) rotate(2deg); }
                            75% { transform: translateX(-2px) rotate(-1deg); }
                        }
                        </style>
                 <!-- <div class="brand-crest" style="background: transparent; idth: 130px; height: 50px; display: flex; align-items: center; justify-content: center; overflow: hidden;">
                     <img src="images/logo_polished.png" alt="School Logo" style="idth: 80%; height: 100%; object-fit: contain;">
                </div> -->
                 <div class="brand-crest mx-auto mb-3"
                            style=" idth: 72px; height: 50px; background: transparent; animation: gentleShake 2s ease-in-out infinite;">

                            <img src="images/logo_polished.png"
                                alt="School Logo"
                                style="width: 80%; height: 100%; object-fit: contain;">

                        </div>

                        <style>
                        @keyframes gentleShake {
                            0%, 100% { transform: translateX(0) rotate(0deg); }
                            25% { transform: translateX(-3px) rotate(-2deg); }
                            50% { transform: translateX(3px) rotate(2deg); }
                            75% { transform: translateX(-2px) rotate(-1deg); }
                        }
                        </style>
                <div style="cursor: pointer;">
                    <h1 class="brand-title"
                        style="color: #83cbf7; transition: color 0.6s ease-in-out; margin-bottom: 0;"
                        onmouseover="this.style.color='#4283ab'; this.nextElementSibling.style.color='#6d973a';"
                        onmouseout="this.style.color='#83cbf7'; this.nextElementSibling.style.color='#132f4a';">
                        ELMWOOD
                    </h1>

                    <p class="brand-subtitle"
                    style="color: #132f4a; transition: color 0.6s ease-in-out; margin-bottom: 0;">
                        INTERNATIONAL SCHOOL
                    </p>

                </div>
            </a>

            <!-- Mobile Toggle Button -->
            <button class="navbar-toggler border-0 shadow-none" type="button" data-bs-toggle="collapse" data-bs-target="#elmwoodNavbar" aria-controls="elmwoodNavbar" aria-expanded="false" aria-label="Toggle navigation">
                <i class="fa-solid fa-bars-staggered fs-3 text-primary-green" style="color: var(--eis-primary);"></i>
            </button>

            <!-- Navbar Links -->
            <div class="collapse navbar-collapse" id="elmwoodNavbar" style="order: 1px solid red;";>
                <ul class="navbar-nav ms-auto mb-2 mb-lg-0" style="order: 1px solid blue">
                    <li class="nav-item">
                        <a class="nav-link <?= View::isActive('/') ? 'active' : '' ?>" href="<?= View::url('/') ?>">Home</a>
                    </li>
                    
                    
                    <li class="nav-item dropdown"
                        style="position:relative;">

                        <a class="nav-link dropdown-toggle"
                        href="#"
                        role="button"
                        aria-expanded="false"
                        onclick="event.preventDefault(); 
                                    let menu=this.nextElementSibling;
                                    menu.style.display=menu.style.display==='block'?'none':'block';
                                    this.setAttribute('aria-expanded',menu.style.display==='block');"
                        onmouseover="if(window.innerWidth > 991) this.nextElementSibling.style.display='block';"
                        style="font-weight:500; cursor:pointer; color: #1e2614">
                            Explore Elmwood
                        </a>

                        <div class="elmwood-dropdown"
                            style="
                                display:none;
                                position:absolute;
                                top:100%;
                                left:50%;
                                transform:translateX(-50%);
                                width:650px;
                                max-width:calc(100vw - 30px);
                                background:#fff;
                                padding:20px;
                                border-radius:12px;
                                box-shadow:0 10px 35px rgba(0,0,0,0.15);
                                border-top:4px solid #f5c400;
                                z-index:9999;
                                box-sizing:border-box;
                            "
                            onmouseover="if(window.innerWidth > 991) this.style.display='block';"
                            onmouseout="if(window.innerWidth > 991) this.style.display='none';">

                            <div class="row g-2">

                                <div class="col-6">
                                    <a href="<?= View::url('/about') ?>"
                                    style="display:block;padding:13px;text-decoration:none;color:#333;border-radius:8px;"
                                    onmouseover="this.style.background='#fff8dc'"
                                    onmouseout="this.style.background='transparent'">
                                        <strong>About Us</strong><br>
                                        <small style="color:#777;">Discover who we are</small>
                                    </a>
                                </div>

                                <div class="col-6">
                                    <a href="<?= View::url('/academics') ?>"
                                    style="display:block;padding:13px;text-decoration:none;color:#333;border-radius:8px;"
                                    onmouseover="this.style.background='#fff8dc'"
                                    onmouseout="this.style.background='transparent'">
                                        <strong>Academics</strong><br>
                                        <small style="color:#777;">Our academic programmes</small>
                                    </a>
                                </div>

                                <div class="col-6">
                                    <a href="<?= View::url('/admissions') ?>"
                                    style="display:block;padding:13px;text-decoration:none;color:#333;border-radius:8px;"
                                    onmouseover="this.style.background='#fff8dc'"
                                    onmouseout="this.style.background='transparent'">
                                        <strong>Admissions</strong><br>
                                        <small style="color:#777;">Join the Elmwood family</small>
                                    </a>
                                </div>

                                <div class="col-6">
                                    <a href="<?= View::url('/gallery') ?>"
                                    style="display:block;padding:13px;text-decoration:none;color:#333;border-radius:8px;"
                                    onmouseover="this.style.background='#fff8dc'"
                                    onmouseout="this.style.background='transparent'">
                                        <strong>Gallery</strong><br>
                                        <small style="color:#777;">Explore school moments</small>
                                    </a>
                                </div>

                                <div class="col-6">
                                    <a href="<?= View::url('/news') ?>"
                                    style="display:block;padding:13px;text-decoration:none;color:#333;border-radius:8px;"
                                    onmouseover="this.style.background='#fff8dc'"
                                    onmouseout="this.style.background='transparent'">
                                        <strong>News</strong><br>
                                        <small style="color:#777;">Latest school updates</small>
                                    </a>
                                </div>

                                <div class="col-6">
                                    <a href="<?= View::url('/events') ?>"
                                    style="display:block;padding:13px;text-decoration:none;color:#333;border-radius:8px;"
                                    onmouseover="this.style.background='#fff8dc'"
                                    onmouseout="this.style.background='transparent'">
                                        <strong>Events</strong><br>
                                        <small style="color:#777;">School activities</small>
                                    </a>
                                </div>

                                <div class="col-12">
                                    <a href="<?= View::url('/contact') ?>"
                                    style="display:block;padding:13px;text-decoration:none;color:#333;border-radius:8px;"
                                    onmouseover="this.style.background='#fff8dc'"
                                    onmouseout="this.style.background='transparent'">
                                        <strong>Contact Us</strong><br>
                                        <small style="color:#777;">Get in touch with us</small>
                                    </a>
                                </div>

                            </div>
                        </div>
                    </li>

                </ul>

                <!-- Action Button -->
                <div class="d-flex align-items-center gap-2 mt-3 mt-lg-0">
                    <?php if (Auth::check()): ?>
                        <a href="<?= View::url(Auth::getDashboardUrl()) ?>" class="btn btn-primary-green w-100">
                            <i class="fa-solid fa-gauge-high me-1"></i> Go to Dashboard
                        </a>
                    <?php else: ?>
                        <a href="<?= View::url('/login') ?>" class="btn btn-primary-green w-100">
                            <!-- <i class="fa-solid fa-user-shield me-1"></i>Login -->
                              <i class=""></i>Parent Login 
                        </a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </nav>

    <!-- Flash Messages Container -->
    <?php if (Session::hasFlashes()): ?>
        <div class="container mt-3">
            <?php foreach (Session::getFlashes() as $type => $messages): ?>
                <?php foreach ($messages as $msg): ?>
                    <div class="alert alert-<?= View::e($type) ?> alert-dismissible fade show shadow-sm" role="alert">
                        <?= $msg ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                <?php endforeach; ?>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <!-- Main Content Injection -->
    <main>
        <?= $content ?>
    </main>

    <!-- 3. Footer -->
    <footer class="footer-elmwood">
        <div class="container">
            <div class="row g-4">
                <!-- Col 1: Brand Info -->
                <div class="col-lg-4 col-md-6">
                    <div class="d-flex align-items-center gap-2 mb-3">
                        <div class="brand-crest" style="width:42px; height:42px; font-size:1.2rem;">
                            <i class="fa-solid fa-tree"></i>
                        </div>
                        <div>
                            <h4 class="text-white mb-0 fs-5 fw-bold">ELMWOOD</h4>
                            <span class="text-white-50 small text-uppercase" style="letter-spacing:1px;">International School</span>
                        </div>
                    </div>
                    <p class="text-white-50 small mb-3">
                        Nurturing Inquiring Minds, Inspiring Global Citizens. Delivering outstanding early years, primary education, and inclusive learning through the AROA iCan Centre.
                    </p>
                    <div class="d-flex gap-2">
                        <a href="#" class="btn btn-sm btn-outline-light rounded-circle" style="width:36px; height:36px; line-height:22px;"><i class="fa-brands fa-facebook-f"></i></a>
                        <a href="#" class="btn btn-sm btn-outline-light rounded-circle" style="width:36px; height:36px; line-height:22px;"><i class="fa-brands fa-instagram"></i></a>
                        <a href="#" class="btn btn-sm btn-outline-light rounded-circle" style="width:36px; height:36px; line-height:22px;"><i class="fa-brands fa-linkedin-in"></i></a>
                        <a href="#" class="btn btn-sm btn-outline-light rounded-circle" style="width:36px; height:36px; line-height:22px;"><i class="fa-brands fa-youtube"></i></a>
                    </div>
                </div>

                <!-- Col 2: Quick Links -->
                <div class="col-lg-2 col-md-6 col-6">
                    <h5>Quick Links</h5>
                    <ul class="list-unstyled d-flex flex-column gap-2 small">
                        <li><a href="<?= View::url('/') ?>">Home</a></li>
                        <li><a href="<?= View::url('/about') ?>">About Us</a></li>
                        <li><a href="<?= View::url('/academics') ?>">Academics</a></li>
                        <li><a href="<?= View::url('/admissions') ?>">Admissions</a></li>
                        <li><a href="<?= View::url('/gallery') ?>">Activities & Gallery</a></li>
                        <li><a href="<?= View::url('/news') ?>">News & Notices</a></li>
                        <li><a href="<?= View::url('/events') ?>">School Calendar</a></li>
                        <li><a href="<?= View::url('/contact') ?>">Contact Admissions</a></li>
                    </ul>
                </div>

                <!-- Col 3: Academic Departments -->
                <div class="col-lg-3 col-md-6 col-6">
                    <h5>Departments</h5>
                    <ul class="list-unstyled d-flex flex-column gap-2 small">
                        <li><span class="text-white fw-semibold">EYFS (Early Years)</span></li>
                        <li class="ps-2 text-white-50">Sprouts, Saplings, Birch Grove, Apple Blossom, Tulip Tree</li>
                        <li class="mt-2"><span class="text-white fw-semibold">Primary Key Stage 1</span></li>
                        <li class="ps-2 text-white-50">Cedar (Yr 1) &amp; Maple (Yr 2)</li>
                        <li class="mt-2"><span class="text-white fw-semibold">Primary Key Stage 2</span></li>
                        <li class="ps-2 text-white-50">Oak (Yr 3), Aspen (Yr 4), Pine (Yr 5), Elm (Yr 6)</li>
                        <li class="mt-2"><span class="text-white fw-semibold">SEND Centre</span></li>
                        <li class="ps-2 text-white-50">AROA iCan Centre</li>
                    </ul>
                </div>

                <!-- Col 4: Contact & Portals -->
                <div class="col-lg-3 col-md-6">
                    <h5>Campus Contact</h5>
                    <ul class="list-unstyled d-flex flex-column gap-2 small text-white-50">
                        <li><i class="fa-solid fa-location-dot me-2 text-accent"></i> Plot 14, Acacia Avenue, Kololo, Kampala</li>
                        <li><i class="fa-solid fa-phone me-2 text-accent"></i> +256 700 123 456 / +256 780 123 456</li>
                        <li><i class="fa-solid fa-envelope me-2 text-accent"></i> admissions@elmwoodschool.ac</li>
                        <li><i class="fa-solid fa-clock me-2 text-accent"></i> Office Hours: 7:30 AM - 4:30 PM</li>
                    </ul>
                    <div class="mt-3 pt-2 border-top border-secondary">
                        <a href="<?= View::url('/login') ?>" class="btn btn-sm btn-outline-green text-white border-white w-100 mb-2">
                            <i class="fa-solid fa-lock me-1"></i> Parent Portal Login
                        </a>
                        <a href="<?= View::url('/login') ?>" class="small text-white-50 text-decoration-none d-block text-center">
                            Staff &amp; Security Sign In &rarr;
                        </a>
                    </div>
                </div>
            </div>

            <!-- Bottom Bar -->
            <div class="footer-bottom d-flex flex-column flex-md-row justify-content-between align-items-center gap-2">
                <div>
                    &copy; <?= date('Y') ?> Elmwood International School. All rights reserved.
                </div>
                <div class="d-flex gap-3">
                    <a href="#" class="text-white-50 text-decoration-none">Privacy Policy</a>
                    <span>&bull;</span>
                    <a href="#" class="text-white-50 text-decoration-none">Terms of Enrolment</a>
                    <span>&bull;</span>
                    <a href="#" class="text-white-50 text-decoration-none">Child Safeguarding</a>
                </div>
            </div>
        </div>
    </footer>

    <!-- Bootstrap 5 JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="<?= View::asset('js/app.js') ?>"></script>
    <script src="<?= View::asset('js/website.js') ?>"></script>
</body>
</html>
