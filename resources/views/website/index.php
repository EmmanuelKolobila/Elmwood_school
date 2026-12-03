<?php
use App\Helpers\View;
?>

<!-- 1. Hero Section -->
<section class="hero-section">
    <div class="container">
        <div class="row align-items-center g-5">
            <!-- Left: Hero Text -->
            <div class="col-lg-7">
                <div class="hero-pill-badge">
                    <i class="fa-solid fa-award text-accent"></i>
                    <span>Excellence in British &amp; International Education</span>
                </div>
                <h1 class="hero-title">
                    Nurturing <span class="text-highlight">Inquiring Minds</span>, Inspiring Global Citizens.
                </h1>
                <p class="hero-lead">
                    Welcome to Elmwood International School. From our warm Early Years Foundation Stage (EYFS) to our vibrant Primary Department and specialized AROA iCan Centre (SEND), we inspire every child to flourish intellectually, emotionally, and socially.
                </p>
                <div class="d-flex flex-wrap gap-3">
                    <a href="<?= View::url('/admissions') ?>" class="btn btn-primary-green btn-lg">
                        <i class="fa-solid fa-graduation-cap me-2"></i> Apply for Admission
                    </a>
                    <a href="<?= View::url('/academics') ?>" class="btn btn-outline-green btn-lg">
                        <i class="fa-solid fa-book-open me-2"></i> Explore Academics
                    </a>
                </div>

                <!-- Fast Trust Highlights -->
                <div class="row mt-4 pt-3 border-top border-secondary border-opacity-10 g-3">
                    <div class="col-sm-4 col-6">
                        <div class="d-flex align-items-center gap-2">
                            <i class="fa-solid fa-check-circle text-primary fs-5" style="color: var(--eis-primary) !important;"></i>
                            <div>
                                <h6 class="mb-0 fw-bold">Small Classes</h6>
                                <span class="small text-muted">15-25 Students</span>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-4 col-6">
                        <div class="d-flex align-items-center gap-2">
                            <i class="fa-solid fa-check-circle text-primary fs-5" style="color: var(--eis-primary) !important;"></i>
                            <div>
                                <h6 class="mb-0 fw-bold">AROA iCan</h6>
                                <span class="small text-muted">SEND Specialists</span>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-4 col-12">
                        <div class="d-flex align-items-center gap-2">
                            <i class="fa-solid fa-check-circle text-primary fs-5" style="color: var(--eis-primary) !important;"></i>
                            <div>
                                <h6 class="mb-0 fw-bold">Parent Portal</h6>
                                <span class="small text-muted">Real-time Updates</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right: Hero Visual Card -->
            <div class="col-lg-5">
                <div class="hero-visual-card">
                    <!-- Top Floating Badge -->
                    <div class="hero-floating-stat hero-stat-top">
                        <div class="rounded-circle p-2" style="background: var(--eis-accent-subtle); color: #0c4a6e;">
                            <i class="fa-solid fa-shield-halved fa-lg"></i>
                        </div>
                        <div>
                            <div class="fw-bold small">Smart Safety</div>
                            <div class="text-muted" style="font-size:0.75rem;">Verified QR Pickups</div>
                        </div>
                    </div>

                    <!-- Campus Welcome Feature Box -->
                    <div class="p-4 rounded-3 text-center" style="background: linear-gradient(180deg, #f7fbf2 0%, #ffffff 100%); border: 1px solid var(--eis-border);">
                        <div class="brand-crest mx-auto mb-3"
                            style=" width: 72px; height: 72px; background: transparent; animation: gentleShake 2s ease-in-out infinite;">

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
                        <h4 class="fw-bold mb-1" style="color: var(--eis-primary);">Elmwood International</h4>
                        <p class="text-muted small mb-3">Kumasi Campus, Ghana</p>

                        <div class="d-flex justify-content-around py-3 px-2 bg-white rounded-3 shadow-sm border mb-3">
                            <div>
                                <div class="fs-4 fw-bold" style="color: var(--eis-primary);">3</div>
                                <div class="small text-muted text-uppercase" style="font-size: 0.7rem;">Departments</div>
                            </div>
                            <div class="border-end"></div>
                            <div>
                                <div class="fs-4 fw-bold" style="color: var(--eis-primary);">12</div>
                                <div class="small text-muted text-uppercase" style="font-size: 0.7rem;">Classes</div>
                            </div>
                            <div class="border-end"></div>
                            <div>
                                <div class="fs-4 fw-bold" style="color: var(--eis-primary);">100%</div>
                                <div class="small text-muted text-uppercase" style="font-size: 0.7rem;">Dedicated</div>
                            </div>
                        </div>

                        <a href="<?= View::url('/login') ?>" class="btn btn-primary-green w-100 py-2">
                            <i class="fa-solid fa-mobile-screen-button me-2"></i> Access Parent Portal
                        </a>
                    </div>

                    <!-- Bottom Floating Badge -->
                    <div class="hero-floating-stat hero-stat-bottom">
                        <div class="rounded-circle p-2" style="background: var(--eis-primary-subtle); color: var(--eis-primary);">
                            <i class="fa-solid fa-location-dot fa-lg"></i>
                        </div>
                        <div>
                            <div class="fw-bold small">Live Geofence</div>
                            <div class="text-muted" style="font-size:0.75rem;">Arrival Notifications</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- 2. Academic Departments & School Structure -->
<section class="py-5" style="background-color: #ffffff;">
    <div class="container py-4">
        <div class="text-center max-w-700 mx-auto mb-5">
            <span class="badge-brand mb-2 d-inline-block">Curriculum &amp; Stages</span>
            <h2 class="fw-bold">Our School Structure &amp; Departments</h2>
            <p class="text-muted">
                Each child's developmental path is purposefully designed from their earliest curiosity to senior primary achievements and special educational empowerment.
            </p>
        </div>

        <div class="row g-4">
            <!-- Department 1: EYFS -->
            <div class="col-lg-4 col-md-6">
                <div class="dept-card">
                    <div class="dept-card-header">
                        <div class="dept-card-icon">
                            <i class="fa-solid fa-seedling"></i>
                        </div>
                        <h4 class="fw-bold mb-1">Early Years (EYFS)</h4>
                        <span class="text-muted small">Foundation Stage &bull; Ages 1 - 5 Years</span>
                    </div>
                    <div class="dept-card-body">
                        <p class="text-muted small mb-3">
                            Play-based inquiry, phonics literacy, sensory motor discovery, and gentle social development in an affectionate, safe environment.
                        </p>
                        <h6 class="fw-bold small text-uppercase text-muted mb-2">EYFS Classes &amp; Nicknames:</h6>
                        <div class="mb-3">
                            <span class="class-tag"><i class="fa-solid fa-leaf me-1 text-success"></i> Little Tots (Sprouts)</span>
                            <span class="class-tag"><i class="fa-solid fa-leaf me-1 text-success"></i> Pre Nursery (Saplings)</span>
                            <span class="class-tag"><i class="fa-solid fa-leaf me-1 text-success"></i> Nursery 1 (Birch Grove)</span>
                            <span class="class-tag"><i class="fa-solid fa-leaf me-1 text-success"></i> Nursery 2 (Apple Blossom)</span>
                            <span class="class-tag"><i class="fa-solid fa-leaf me-1 text-success"></i> Reception (Tulip Tree)</span>
                        </div>
                        <a href="<?= View::url('/academics#eyfs') ?>" class="text-decoration-none fw-semibold small text-primary-green">
                            Learn more about EYFS &rarr;
                        </a>
                    </div>
                </div>
            </div>

            <!-- Department 2: Primary -->
            <div class="col-lg-4 col-md-6">
                <div class="dept-card">
                    <div class="dept-card-header">
                        <div class="dept-card-icon">
                            <i class="fa-solid fa-graduation-cap"></i>
                        </div>
                        <h4 class="fw-bold mb-1">Primary Department</h4>
                        <span class="text-muted small">Key Stage 1 &amp; 2 &bull; Ages 5 - 11 Years</span>
                    </div>
                    <div class="dept-card-body">
                        <p class="text-muted small mb-3">
                            International curriculum focusing on English, Mathematics, Sciences, Computing &amp; Coding, Music, French, Arts, and Competitive Athletics.
                        </p>
                        <h6 class="fw-bold small text-uppercase text-muted mb-2">Key Stage 1 &amp; 2 Classes:</h6>
                        <div class="mb-3">
                            <span class="class-tag"><i class="fa-solid fa-tree me-1 text-success"></i> Year 1 (Cedar)</span>
                            <span class="class-tag"><i class="fa-solid fa-tree me-1 text-success"></i> Year 2 (Maple)</span>
                            <span class="class-tag"><i class="fa-solid fa-tree me-1 text-success"></i> Year 3 (Oak)</span>
                            <span class="class-tag"><i class="fa-solid fa-tree me-1 text-success"></i> Year 4 (Aspen)</span>
                            <span class="class-tag"><i class="fa-solid fa-tree me-1 text-success"></i> Year 5 (Pine)</span>
                            <span class="class-tag"><i class="fa-solid fa-tree me-1 text-success"></i> Year 6 (Elm)</span>
                        </div>
                        <a href="<?= View::url('/academics#primary') ?>" class="text-decoration-none fw-semibold small text-primary-green">
                            Learn more about Primary &rarr;
                        </a>
                    </div>
                </div>
            </div>

            <!-- Department 3: SEND AROA iCan Centre -->
            <div class="col-lg-4 col-md-12">
                <div class="dept-card">
                    <div class="dept-card-header">
                        <div class="dept-card-icon" style="background: var(--eis-accent-subtle); color: #0c4a6e;">
                            <i class="fa-solid fa-heart-pulse"></i>
                        </div>
                        <h4 class="fw-bold mb-1">AROA iCan Centre</h4>
                        <span class="text-muted small">Special Education Needs (SEND) Department</span>
                    </div>
                    <div class="dept-card-body">
                        <p class="text-muted small mb-3">
                            A compassionate, dedicated centre providing Individualised Education Plans (IEPs), speech &amp; occupational therapies, sensory stimulation, and integrated inclusion.
                        </p>
                        <h6 class="fw-bold small text-uppercase text-muted mb-2">Centre Focus:</h6>
                        <div class="mb-3">
                            <span class="class-tag"><i class="fa-solid fa-star me-1 text-info"></i> Individualised Learning Plans</span>
                            <span class="class-tag"><i class="fa-solid fa-star me-1 text-info"></i> Sensory Discovery Therapy</span>
                            <span class="class-tag"><i class="fa-solid fa-star me-1 text-info"></i> Speech &amp; Motor Support</span>
                            <span class="class-tag"><i class="fa-solid fa-star me-1 text-info"></i> Mainstream Inclusion</span>
                        </div>
                        <a href="<?= View::url('/academics#send') ?>" class="text-decoration-none fw-semibold small text-primary-green">
                            Discover AROA iCan Centre &rarr;
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- 3. Smart School Safety & Parent Experience -->
<section class="py-5" style="background-color: var(--eis-bg); border-top: 1px solid var(--eis-border); border-bottom: 1px solid var(--eis-border);">
    <div class="container py-4">
        <div class="row align-items-center g-5">
            <div class="col-lg-6">
                <span class="badge-brand mb-2 d-inline-block">Child Safeguarding First</span>
                <h2 class="fw-bold mb-3">Pioneering School Safety with Smart Pickups &amp; GPS Geofencing</h2>
                <p class="text-muted">
                    At Elmwood International School, student security is paramount. Our proprietary Parent Portal empowers parents with instant QR-code pickup authorisations and live arrival notifications, ensuring complete verification before any child is released.
                </p>

                <div class="d-flex flex-column gap-3 mt-4">
                    <div class="d-flex gap-3 align-items-start">
                        <div class="dept-card-icon mb-0 flex-shrink-0" style="width:44px; height:44px; font-size:1.1rem;">
                            <i class="fa-solid fa-qrcode"></i>
                        </div>
                        <div>
                            <h6 class="fw-bold mb-1">Encrypted Single-Use QR Authorisation</h6>
                            <p class="text-muted small mb-0">Parents generate secure, time-bounded QR passes for designated drivers or guardians. Verified via camera scanner at reception &amp; security gates.</p>
                        </div>
                    </div>

                    <div class="d-flex gap-3 align-items-start">
                        <div class="dept-card-icon mb-0 flex-shrink-0" style="width:44px; height:44px; font-size:1.1rem; background: var(--eis-accent-subtle); color: #0c4a6e;">
                            <i class="fa-solid fa-location-crosshairs"></i>
                        </div>
                        <div>
                            <h6 class="fw-bold mb-1">Approaching &amp; On-Campus Geofence Alerts</h6>
                            <p class="text-muted small mb-0">With explicit parent consent during active pickups, reception is alerted when a parent reaches the 1 km perimeter and enters campus, streamlining dismissals.</p>
                        </div>
                    </div>

                    <div class="d-flex gap-3 align-items-start">
                        <div class="dept-card-icon mb-0 flex-shrink-0" style="width:44px; height:44px; font-size:1.1rem;">
                            <i class="fa-solid fa-file-invoice-dollar"></i>
                        </div>
                        <div>
                            <h6 class="fw-bold mb-1">Fee Notices &amp; Payment Records</h6>
                            <p class="text-muted small mb-0">Transparent fee statements, administrator-recorded receipts, and balance breakdowns accessible on mobile phones anytime.</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-6">
                <div class="card-modern p-4 p-md-5 text-center shadow-lg border-2" style="border-color: rgba(93, 121, 54, 0.25);">
                    <div class="mb-3">
                        <span class="badge-accent py-2 px-3 fs-6">
                            <i class="fa-solid fa-mobile-screen me-2"></i> Dedicated Parent Portal
                        </span>
                    </div>
                    <h3 class="fw-bold mb-2">Designed for Busy Families</h3>
                    <p class="text-muted small mb-4">
                        Access attendance records, published terminal report cards, fee updates, and student handover approvals right from your smartphone.
                    </p>

                    <div class="d-grid gap-2 mb-3">
                        <a href="<?= View::url('/login') ?>" class="btn btn-primary-green btn-lg py-3">
                            <i class="fa-solid fa-right-to-bracket me-2"></i> Sign In to Parent Portal
                        </a>
                        <a href="<?= View::url('/contact') ?>" class="btn btn-outline-green">
                            <i class="fa-solid fa-circle-question me-2"></i> Inquire About Portal Access
                        </a>
                    </div>
                    <div class="text-muted small">
                        <i class="fa-solid fa-lock text-success me-1"></i> 256-bit Secure Session &bull; Role Protected
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- 4. Latest News, Announcements & Activities -->
<section class="py-5" style="background-color: #ffffff;">
    <div class="container py-4">
        <div class="d-flex flex-wrap justify-content-between align-items-end mb-4">
            <div>
                <span class="badge-brand mb-2 d-inline-block">School Life</span>
                <h2 class="fw-bold mb-0">Latest News &amp; Campus Activities</h2>
            </div>
            <div>
                <a href="<?= View::url('/gallery') ?>" class="btn btn-outline-green btn-sm">
                    View All Activities <i class="fa-solid fa-arrow-right ms-1"></i>
                </a>
            </div>
        </div>

        <div class="row g-4">
            <?php if (!empty($activities)): ?>
                <?php foreach ($activities as $act): ?>
                    <div class="col-lg-4 col-md-6">
                        <div class="gallery-card">
                            <div class="gallery-img-container d-flex align-items-center justify-content-center text-muted">
                                <i class="fa-solid fa-camera fa-3x" style="color: var(--eis-primary); opacity: 0.4;"></i>
                                <span class="gallery-badge"><?= View::e($act['category']) ?></span>
                            </div>
                            <div class="p-3">
                                <div class="text-muted small mb-1">
                                    <i class="fa-regular fa-calendar me-1"></i> <?= date('F j, Y', strtotime($act['activity_date'])) ?>
                                </div>
                                <h5 class="fw-bold mb-2 fs-6"><?= View::e($act['title']) ?></h5>
                                <p class="text-muted small mb-0">
                                    <?= View::e(substr($act['description'], 0, 110)) ?>...
                                </p>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="col-12 text-center py-4">
                    <p class="text-muted">Stay tuned! Exciting school activities and gallery moments are coming soon.</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>

<!-- 5. Call To Action (Admission) -->
<section class="py-5 text-white" style="background: linear-gradient(135deg, #445927 0%, var(--eis-primary) 100%);">
    <div class="container py-3 text-center">
        <h2 class="fw-bold text-white mb-3">Begin Your Child's Journey at Elmwood</h2>
        <p class="lead text-white-50 max-w-700 mx-auto mb-4">
            Admissions are open for our Early Years Foundation Stage, Primary Key Stages 1 &amp; 2, and the AROA iCan Centre. Schedule a personalized campus tour today.
        </p>
        <div class="d-flex flex-wrap justify-content-center gap-3">
            <a href="<?= View::url('/admissions') ?>" class="btn btn-accent-blue btn-lg">
                <i class="fa-solid fa-file-pen me-2"></i> Apply for 2026/2027
            </a>
            <a href="<?= View::url('/contact') ?>" class="btn btn-outline-light btn-lg">
                <i class="fa-solid fa-phone me-2"></i> Book a Campus Tour
            </a>
        </div>
    </div>
</section>
