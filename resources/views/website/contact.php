<?php
use App\Helpers\View;
?>

<!-- Header Banner -->
<section class="py-5 text-center" style="background: linear-gradient(135deg, rgba(250, 250, 234, 0.95) 0%, rgba(222, 239, 252, 0.8) 100%); border-bottom: 1px solid var(--eis-border);">
    <div class="container py-3">
        <span class="badge-brand mb-2">Get in Touch</span>
        <h1 class="fw-bold display-5 mb-2">Contact Elmwood International School</h1>
        <p class="text-muted max-w-700 mx-auto">
            We would love to hear from you. Reach out to our admissions desk, administration, or schedule an in-person campus consultation.
        </p>
    </div>
</section>

<!-- Contact Form & Info -->
<section class="py-5 bg-white">
    <div class="container py-3">
        <div class="row g-5">
            <!-- Left: Contact Information Cards -->
            <div class="col-lg-5">
                <span class="badge-brand mb-2">Campus Location</span>
                <h3 class="fw-bold mb-4">Visit or Call Us</h3>

                <div class="d-flex flex-column gap-3 mb-4">
                    <div class="card-modern p-3 d-flex align-items-start gap-3">
                        <div class="dept-card-icon mb-0 flex-shrink-0" style="width:46px; height:46px; font-size:1.2rem;">
                            <i class="fa-solid fa-location-dot"></i>
                        </div>
                        <div>
                            <h6 class="fw-bold mb-1">Campus Address</h6>
                            <p class="text-muted small mb-0">Plot 14, Acacia Avenue, Kololo, Kampala, Uganda</p>
                        </div>
                    </div>

                    <div class="card-modern p-3 d-flex align-items-start gap-3">
                        <div class="dept-card-icon mb-0 flex-shrink-0" style="width:46px; height:46px; font-size:1.2rem;">
                            <i class="fa-solid fa-phone"></i>
                        </div>
                        <div>
                            <h6 class="fw-bold mb-1">Direct Phone Lines</h6>
                            <p class="text-muted small mb-0">+256 700 123 456<br>+256 780 123 456</p>
                        </div>
                    </div>

                    <div class="card-modern p-3 d-flex align-items-start gap-3">
                        <div class="dept-card-icon mb-0 flex-shrink-0" style="width:46px; height:46px; font-size:1.2rem;">
                            <i class="fa-solid fa-envelope"></i>
                        </div>
                        <div>
                            <h6 class="fw-bold mb-1">Email Inquiries</h6>
                            <p class="text-muted small mb-0">admissions@elmwoodschool.ac<br>info@elmwoodschool.ac</p>
                        </div>
                    </div>

                    <div class="card-modern p-3 d-flex align-items-start gap-3">
                        <div class="dept-card-icon mb-0 flex-shrink-0" style="width:46px; height:46px; font-size:1.2rem;">
                            <i class="fa-solid fa-clock"></i>
                        </div>
                        <div>
                            <h6 class="fw-bold mb-1">Office Hours</h6>
                            <p class="text-muted small mb-0">Monday – Friday: 7:30 AM – 4:30 PM<br>Saturday (Tours by Appointment): 9:00 AM – 1:00 PM</p>
                        </div>
                    </div>
                </div>

                <!-- GPS Coordinates Note -->
                <div class="p-3 rounded-3" style="background: var(--eis-accent-subtle); border: 1px solid rgba(163,217,249,0.5);">
                    <div class="fw-bold small text-dark mb-1"><i class="fa-solid fa-crosshairs me-1 text-info"></i> School GPS Coordinates</div>
                    <div class="small text-muted">Latitude: <?= View::e((string)($campus['latitude'] ?? '0.347596')) ?>, Longitude: <?= View::e((string)($campus['longitude'] ?? '32.582520')) ?></div>
                </div>
            </div>

            <!-- Right: Send an Inquiry Form -->
            <div class="col-lg-7">
                <div class="card-modern p-4 p-md-5 shadow-sm">
                    <span class="badge-brand mb-2">Online Message</span>
                    <h3 class="fw-bold mb-3">Send Us an Inquiry</h3>
                    <p class="text-muted small mb-4">Please complete the form below and our admissions registrar or school reception will get back to you promptly.</p>

                    <form action="<?= View::url('/contact/submit') ?>" method="POST">
                        <?= View::csrfField() ?>

                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label" for="full_name">Your Full Name <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="full_name" name="full_name" placeholder="e.g. Sarah Mukasa" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label" for="email">Email Address <span class="text-danger">*</span></label>
                                <input type="email" class="form-control" id="email" name="email" placeholder="e.g. sarah@example.com" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label" for="phone">Phone / WhatsApp <span class="text-danger">*</span></label>
                                <input type="tel" class="form-control" id="phone" name="phone" placeholder="e.g. +256 700 000 000" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label" for="subject">Department / Subject <span class="text-danger">*</span></label>
                                <select class="form-select" id="subject" name="subject" required>
                                    <option value="" selected disabled>Select Inquiry Subject</option>
                                    <option value="EYFS (Early Years) Admission">EYFS (Early Years) Admission</option>
                                    <option value="Primary Key Stage 1 Admission">Primary Key Stage 1 Admission</option>
                                    <option value="Primary Key Stage 2 Admission">Primary Key Stage 2 Admission</option>
                                    <option value="AROA iCan Centre (SEND) Placement">AROA iCan Centre (SEND) Placement</option>
                                    <option value="Book a Guided Campus Tour">Book a Guided Campus Tour</option>
                                    <option value="General Information Inquiry">General Information Inquiry</option>
                                </select>
                            </div>
                            <div class="col-12">
                                <label class="form-label" for="message">Message / Questions <span class="text-danger">*</span></label>
                                <textarea class="form-control" id="message" name="message" rows="5" placeholder="Tell us about your child's age, current class, or any specific questions..." required></textarea>
                            </div>
                            <div class="col-12 mt-4">
                                <button type="submit" class="btn btn-primary-green btn-lg w-100 py-3">
                                    <i class="fa-solid fa-paper-plane me-2"></i> Submit Inquiry to Elmwood
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>
