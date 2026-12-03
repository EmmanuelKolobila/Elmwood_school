<?php
use App\Helpers\View;
?>

<!-- Header Banner -->
<section class="py-5 text-center" style="background: linear-gradient(135deg, rgba(250, 250, 234, 0.95) 0%, rgba(222, 239, 252, 0.8) 100%); border-bottom: 1px solid var(--eis-border);">
    <div class="container py-3">
        <span class="badge-brand mb-2">Join Our School Family</span>
        <h1 class="fw-bold display-5 mb-2">Admissions &amp; Enrolment</h1>
        <p class="text-muted max-w-700 mx-auto">
            Applications are warmly welcomed for the 2026/2027 Academic Year across Early Years, Primary, and the AROA iCan Centre.
        </p>
    </div>
</section>

<!-- Admissions Steps -->
<section class="py-5 bg-white">
    <div class="container py-3">
        <div class="text-center max-w-700 mx-auto mb-5">
            <span class="badge-brand mb-2">Simple 4-Step Process</span>
            <h2 class="fw-bold">How to Enrol at Elmwood</h2>
            <p class="text-muted">Our admissions desk ensures a smooth, transparent transition for both local and international families.</p>
        </div>

        <div class="row g-4">
            <div class="col-lg-3 col-sm-6">
                <div class="card-modern p-4 text-center h-100 card-lift">
                    <div class="rounded-circle mx-auto mb-3 d-flex align-items-center justify-content-center fw-bold fs-4" style="width:52px; height:52px; background:var(--eis-primary-subtle); color:var(--eis-primary);">
                        1
                    </div>
                    <h5 class="fw-bold fs-6">Submit Inquiry</h5>
                    <p class="small text-muted mb-0">Fill out our online contact form or phone our admissions desk to express your interest and request a prospectus.</p>
                </div>
            </div>

            <div class="col-lg-3 col-sm-6">
                <div class="card-modern p-4 text-center h-100 card-lift">
                    <div class="rounded-circle mx-auto mb-3 d-flex align-items-center justify-content-center fw-bold fs-4" style="width:52px; height:52px; background:var(--eis-accent-subtle); color:#0c4a6e;">
                        2
                    </div>
                    <h5 class="fw-bold fs-6">Campus Tour</h5>
                    <p class="small text-muted mb-0">Visit our leafy campus on Acacia Avenue, Kololo. Meet the Head Teacher, explore classrooms, and experience school life.</p>
                </div>
            </div>

            <div class="col-lg-3 col-sm-6">
                <div class="card-modern p-4 text-center h-100 card-lift">
                    <div class="rounded-circle mx-auto mb-3 d-flex align-items-center justify-content-center fw-bold fs-4" style="width:52px; height:52px; background:var(--eis-primary-subtle); color:var(--eis-primary);">
                        3
                    </div>
                    <h5 class="fw-bold fs-6">Informal Assessment</h5>
                    <p class="small text-muted mb-0">An encouraging, age-appropriate observation session to understand your child's literacy, numeracy, and developmental strengths.</p>
                </div>
            </div>

            <div class="col-lg-3 col-sm-6">
                <div class="card-modern p-4 text-center h-100 card-lift">
                    <div class="rounded-circle mx-auto mb-3 d-flex align-items-center justify-content-center fw-bold fs-4" style="width:52px; height:52px; background:var(--eis-accent-subtle); color:#0c4a6e;">
                        4
                    </div>
                    <h5 class="fw-bold fs-6">Offer &amp; Portal Setup</h5>
                    <p class="small text-muted mb-0">Receive formal letter of admission, fee schedule, uniform pack, and credentials for the smart Parent Portal.</p>
                </div>
            </div>
        </div>

        <!-- Admissions Criteria & Age Guidelines Table -->
        <div class="mt-5 pt-4">
            <h4 class="fw-bold mb-3">Age Guidelines for Enrolment</h4>
            <div class="table-responsive-wrapper">
                <table class="table table-modern">
                    <thead>
                        <tr>
                            <th>Department</th>
                            <th>Class Name</th>
                            <th>Class Nickname</th>
                            <th>Age Requirement</th>
                            <th>Entry Schedule</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td><strong>EYFS</strong></td>
                            <td>Little Tots</td>
                            <td><span class="badge-brand">Sprouts</span></td>
                            <td>1 – 2 Years</td>
                            <td>Rolling Admission</td>
                        </tr>
                        <tr>
                            <td><strong>EYFS</strong></td>
                            <td>Pre Nursery</td>
                            <td><span class="badge-brand">Saplings</span></td>
                            <td>2 – 3 Years</td>
                            <td>Rolling Admission</td>
                        </tr>
                        <tr>
                            <td><strong>EYFS</strong></td>
                            <td>Nursery 1</td>
                            <td><span class="badge-brand">Birch Grove</span></td>
                            <td>3 – 4 Years</td>
                            <td>Termly Intake</td>
                        </tr>
                        <tr>
                            <td><strong>EYFS</strong></td>
                            <td>Nursery 2</td>
                            <td><span class="badge-brand">Apple Blossom</span></td>
                            <td>4 – 5 Years</td>
                            <td>Termly Intake</td>
                        </tr>
                        <tr>
                            <td><strong>EYFS</strong></td>
                            <td>Reception</td>
                            <td><span class="badge-brand">Tulip Tree</span></td>
                            <td>4.5 – 5.5 Years</td>
                            <td>September &amp; January</td>
                        </tr>
                        <tr>
                            <td><strong>Primary KS1</strong></td>
                            <td>Year 1 &amp; Year 2</td>
                            <td><span class="badge-brand">Cedar &amp; Maple</span></td>
                            <td>5 – 7 Years</td>
                            <td>Termly Intake</td>
                        </tr>
                        <tr>
                            <td><strong>Primary KS2</strong></td>
                            <td>Year 3 to Year 6</td>
                            <td><span class="badge-brand">Oak, Aspen, Pine, Elm</span></td>
                            <td>7 – 11 Years</td>
                            <td>Termly Intake</td>
                        </tr>
                        <tr>
                            <td><strong>SEND</strong></td>
                            <td>AROA iCan Centre</td>
                            <td><span class="badge-accent">AROA iCan Centre</span></td>
                            <td>2 – 12 Years</td>
                            <td>Individual Assessment Placement</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Inquire CTA -->
        <div class="card-modern p-4 mt-5 text-center" style="background: var(--eis-primary-subtle); border-color: rgba(93,121,54,0.3);">
            <h4 class="fw-bold mb-2">Ready to take the next step?</h4>
            <p class="text-muted small mb-3">Our friendly admissions registrar is ready to answer questions regarding tuition, transport, uniforms, and meals.</p>
            <div>
                <a href="<?= View::url('/contact') ?>" class="btn btn-primary-green">
                    <i class="fa-solid fa-paper-plane me-1"></i> Send Admissions Inquiry
                </a>
            </div>
        </div>
    </div>
</section>
