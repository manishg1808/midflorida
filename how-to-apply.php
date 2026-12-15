<?php
$page_title = "Admissions | Mid Florida Scholars Academy (Grades 9–12)";
$page_description = "Mid Florida Scholars Academy Admissions: overview, how to apply, requirements, transfer students, tuition and fees, scholarships, and Admissions FAQ.";
$current_page = "how-to-apply";

$form_submitted = false;
$error_message = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $parent_name = trim($_POST['parent_name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $student_name = trim($_POST['student_name'] ?? '');
    $grade = trim($_POST['grade'] ?? '');
    $notes = trim($_POST['notes'] ?? '');

    if (!empty($parent_name) && !empty($email) && !empty($phone) && !empty($grade)) {
        if (file_exists(__DIR__ . '/admin/includes/db.php')) {
            require_once __DIR__ . '/admin/includes/db.php';
            JsonDb::insert('tours', [
                'parent_name' => $parent_name,
                'student_name' => !empty($student_name) ? $student_name : 'Prospective Scholar',
                'email' => $email,
                'phone' => $phone,
                'grade_level' => $grade,
                'tour_date' => date('Y-m-d', strtotime('+3 days')),
                'tour_time' => '10:00 AM',
                'status' => 'Pending',
                'interests' => $notes ?: 'Admissions Packet Request'
            ]);
        }
        $form_submitted = true;
    } else {
        $error_message = "Please complete all required fields.";
    }
}

include_once __DIR__ . '/includes/header.php';
?>

<!-- Page Banner -->
<section class="page-banner-academic">
    <div class="container">
        <div class="page-tag">
            <i class="ri-file-edit-line"></i> Admissions • Grades 9–12
        </div>
        <h1>Admissions</h1>
        <p>
            Welcoming inquiries from families seeking a college preparatory high school experience for students in Grades 9–12.
        </p>
        <div class="breadcrumb-nav">
            <a href="index.php">Home</a>
            <i class="ri-arrow-right-s-line"></i>
            <strong style="color: var(--mfs-gold);">Admissions</strong>
        </div>
    </div>
</section>

<!-- 1. Admissions Overview (Editorial Split + Clip Reveal) -->
<section style="padding: 88px 0; background: #FFFFFF;" id="overview">
    <div class="container">
        <div class="hero-grid" style="align-items: center; gap: 56px;">
            <div class="gsap-reveal">
                <span class="mfsa-eyebrow"><i class="ri-compass-3-line"></i> Admissions Overview</span>
                <h2 style="font-size: clamp(2rem, 3.2vw, 2.7rem); font-weight: 900; color: #1E1B38; line-height: 1.15; margin-bottom: 20px;">
                    Admissions Overview
                </h2>
                <p style="font-size: 1.06rem; color: var(--ink-secondary); line-height: 1.8; margin-bottom: 28px;">
                    Mid Florida Scholars Academy welcomes inquiries from families seeking a college preparatory high school experience for students in Grades 9–12. Our admissions process is designed to help families understand the Academy's educational approach, program expectations, and enrollment requirements.
                </p>
                <a href="#packet-form" class="btn btn-primary btn-lg">
                    REQUEST AN ADMISSIONS PACKET <i class="ri-arrow-right-line"></i>
                </a>
            </div>
            <div>
                <div class="gsap-clip-media" style="border-radius: 14px; overflow: hidden; border: 1px solid var(--border); aspect-ratio: 16 / 10;">
                    <img src="https://images.unsplash.com/photo-1523240795612-9a054b0db644?auto=format&fit=crop&w=1000&q=80" alt="High school students preparing for college" style="width: 100%; height: 100%; object-fit: cover; display: block;">
                </div>
            </div>
        </div>
    </div>
</section>

<!-- 2. How to Apply (GSAP Pinned Vertical Step Journey) -->
<section class="mfsa-vscroll-section" id="how-to-apply">
    <div class="container">
        <div class="mfsa-vscroll-layout">
            <div class="mfsa-vscroll-left">
                <span class="mfsa-eyebrow"><i class="ri-route-line"></i> Six-Step Admissions Journey</span>
                <h2 class="mfsa-values-heading" style="margin-bottom: 10px;">How to Apply</h2>
                <p class="mfsa-values-lead" style="margin-bottom: 28px;">
                    Scroll to move vertically through Steps 01–06, from initial family inquiry to enrollment and orientation.
                </p>

                <a href="#packet-form" class="btn btn-primary">
                    REQUEST AN ADMISSIONS PACKET <i class="ri-arrow-right-line"></i>
                </a>
            </div>

            <div class="mfsa-vscroll-viewport" id="admissionsVScrollViewport">
                <div class="mfsa-vscroll-track" id="admissionsVScrollTrack">
                    <div class="mfsa-vtree-rail">
                        <div class="mfsa-vtree-fill" id="admissionsVTreeFill"></div>
                    </div>

                    <!-- Step 01 -->
                    <div class="mfsa-vscroll-card is-active">
                        <span class="mfsa-vtree-node"></span>
                        <span class="mfsa-vtree-branch"></span>
                        <div class="mfsa-vscroll-num">01</div>
                        <div class="mfsa-vscroll-body">
                            <h3><i class="ri-mail-send-line"></i> Submit an inquiry</h3>
                            <p>A parent or guardian contacts MFSA to request admissions information.</p>
                        </div>
                    </div>

                    <!-- Step 02 -->
                    <div class="mfsa-vscroll-card">
                        <span class="mfsa-vtree-node"></span>
                        <span class="mfsa-vtree-branch"></span>
                        <div class="mfsa-vscroll-num">02</div>
                        <div class="mfsa-vscroll-body">
                            <h3><i class="ri-customer-service-2-line"></i> Speak with admissions</h3>
                            <p>The family receives information about grade placement, program availability, school expectations, tuition, and required documents.</p>
                        </div>
                    </div>

                    <!-- Step 03 -->
                    <div class="mfsa-vscroll-card">
                        <span class="mfsa-vtree-node"></span>
                        <span class="mfsa-vtree-branch"></span>
                        <div class="mfsa-vscroll-num">03</div>
                        <div class="mfsa-vscroll-body">
                            <h3><i class="ri-file-edit-line"></i> Submit an application</h3>
                            <p>Complete the official application and provide the requested student information and records.</p>
                        </div>
                    </div>

                    <!-- Step 04 -->
                    <div class="mfsa-vscroll-card">
                        <span class="mfsa-vtree-node"></span>
                        <span class="mfsa-vtree-branch"></span>
                        <div class="mfsa-vscroll-num">04</div>
                        <div class="mfsa-vscroll-body">
                            <h3><i class="ri-file-search-line"></i> Application review</h3>
                            <p>MFSA reviews the application and supporting documents in accordance with its admissions policies.</p>
                        </div>
                    </div>

                    <!-- Step 05 -->
                    <div class="mfsa-vscroll-card">
                        <span class="mfsa-vtree-node"></span>
                        <span class="mfsa-vtree-branch"></span>
                        <div class="mfsa-vscroll-num">05</div>
                        <div class="mfsa-vscroll-body">
                            <h3><i class="ri-checkbox-circle-line"></i> Enrollment decision</h3>
                            <p>The family is notified of the admissions decision and any next steps.</p>
                        </div>
                    </div>

                    <!-- Step 06 -->
                    <div class="mfsa-vscroll-card">
                        <span class="mfsa-vtree-node"></span>
                        <span class="mfsa-vtree-branch"></span>
                        <div class="mfsa-vscroll-num">06</div>
                        <div class="mfsa-vscroll-body">
                            <h3><i class="ri-graduation-cap-line"></i> Complete enrollment</h3>
                            <p>Accepted students complete required forms, agreements, payments, and orientation steps before beginning classes.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- 3. Admissions Requirements, Transfer Students & Packet Request Form -->
<section style="padding: 96px 0; background: #FFFFFF;" id="requirements">
    <div class="container">
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 60px; align-items: flex-start;">
            <!-- Left: Open Hairline Requirements + Transfer Students -->
            <div class="gsap-reveal">
                <span class="mfsa-eyebrow"><i class="ri-file-list-3-line"></i> Documentation</span>
                <h2 style="font-size: 2.1rem; font-weight: 900; color: #1E1B38; margin-bottom: 12px;">Admissions Requirements</h2>
                <p style="color: var(--ink-secondary); line-height: 1.72; margin-bottom: 24px;">
                    The following items may be requested as part of the admissions process. The final list will be set out in the official admissions policy.
                </p>

                <div class="mfsa-req-list gsap-stagger-group">
                    <div class="mfsa-req-row gsap-stagger-item"><i class="ri-check-line"></i><span>Completed student application</span></div>
                    <div class="mfsa-req-row gsap-stagger-item"><i class="ri-check-line"></i><span>Parent or legal guardian contact information</span></div>
                    <div class="mfsa-req-row gsap-stagger-item"><i class="ri-check-line"></i><span>Proof of age and identity, as required</span></div>
                    <div class="mfsa-req-row gsap-stagger-item"><i class="ri-check-line"></i><span>Prior school transcripts or report cards</span></div>
                    <div class="mfsa-req-row gsap-stagger-item"><i class="ri-check-line"></i><span>Academic records and course history</span></div>
                    <div class="mfsa-req-row gsap-stagger-item"><i class="ri-check-line"></i><span>Immunization and health documentation required by applicable law</span></div>
                    <div class="mfsa-req-row gsap-stagger-item"><i class="ri-check-line"></i><span>Any additional documents required for grade placement or student support</span></div>
                </div>

                <div id="transfer-students">
                    <span class="mfsa-eyebrow"><i class="ri-exchange-line"></i> Transfer Applicants</span>
                    <h3 style="font-size: 1.45rem; font-weight: 800; color: #1E1B38; margin-bottom: 10px;">Transfer Students</h3>
                    <p style="color: var(--ink-secondary); line-height: 1.75; margin: 0;">
                        Students transferring from another school may request consideration for admission, subject to available space, review of academic records, grade placement, and applicable requirements. Previous credits will be reviewed in accordance with MFSA policy and Florida requirements. Credit acceptance is not guaranteed until the review is complete.
                    </p>
                </div>
            </div>

            <!-- Right: Clean Sharp Packet Request Form -->
            <div id="packet-form" class="gsap-reveal" style="background: #F8F9FB; border-radius: 14px; border: 1px solid var(--border); padding: 36px;">
                <span class="mfsa-eyebrow"><i class="ri-mail-send-line"></i> Inquiry Form</span>
                <h3 style="font-size: 1.55rem; font-weight: 800; color: #1E1B38; margin-bottom: 6px;">Request an Admissions Packet</h3>
                <p style="font-size: 0.94rem; color: var(--ink-muted); margin-bottom: 24px;">
                    Submit your family's contact information to receive Grades 9–12 admissions details.
                </p>

                <?php if ($form_submitted): ?>
                    <div style="background: var(--accent-emerald-light); border: 1px solid var(--accent-emerald); color: #008760; padding: 20px; border-radius: var(--radius-md); margin-bottom: 24px; text-align: center;">
                        <i class="ri-checkbox-circle-fill" style="font-size: 2rem; margin-bottom: 10px;"></i>
                        <h4 style="font-weight: 800; margin-bottom: 6px;">Admissions Packet Request Received</h4>
                        <p style="margin: 0; font-size: 0.95rem;">Thank you, <?php echo htmlspecialchars($parent_name); ?>. Our admissions office will follow up regarding <?php echo htmlspecialchars($student_name ?: 'your student'); ?> (<?php echo htmlspecialchars($grade); ?>).</p>
                    </div>
                <?php endif; ?>

                <?php if (!empty($error_message)): ?>
                    <div style="background: #FEE2E2; border: 1px solid #EF4444; color: #DC2626; padding: 14px; border-radius: var(--radius-md); margin-bottom: 20px;">
                        <?php echo htmlspecialchars($error_message); ?>
                    </div>
                <?php endif; ?>

                <form method="POST" action="how-to-apply.php#packet-form">
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px;">
                        <div class="form-group">
                            <label>Parent / Guardian Name *</label>
                            <input type="text" name="parent_name" class="form-control" required placeholder="Full Name">
                        </div>
                        <div class="form-group">
                            <label>Student Name</label>
                            <input type="text" name="student_name" class="form-control" placeholder="Student Full Name">
                        </div>
                    </div>

                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px;">
                        <div class="form-group">
                            <label>Email Address *</label>
                            <input type="email" name="email" class="form-control" required placeholder="name@example.com">
                        </div>
                        <div class="form-group">
                            <label>Phone Number *</label>
                            <input type="tel" name="phone" class="form-control" required placeholder="407-555-0199">
                        </div>
                    </div>

                    <div class="form-group">
                        <label>Entering Grade Level (Grades 9–12) *</label>
                        <select name="grade" class="form-control" required>
                            <option value="">Select Grade Level</option>
                            <option value="Grade 9">Grade 9</option>
                            <option value="Grade 10">Grade 10</option>
                            <option value="Grade 11">Grade 11</option>
                            <option value="Grade 12">Grade 12</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Questions or Notes</label>
                        <textarea name="notes" class="form-control" rows="3" placeholder="Share any questions regarding admissions, transfers, or requirements..."></textarea>
                    </div>

                    <button type="submit" class="btn btn-primary btn-lg" style="width: 100%; margin-top: 8px;">
                        REQUEST AN ADMISSIONS PACKET <i class="ri-send-plane-fill"></i>
                    </button>
                </form>
            </div>
        </div>
    </div>
</section>

<!-- 4. Tuition and Fees + 5. Scholarships (Dark Navy Contrast Band with Top & Bottom Waves) -->
<section class="mfsa-dark-band" id="tuition-fees">
    <div class="mfsa-wave-top" aria-hidden="true">
        <svg viewBox="0 0 1440 70" preserveAspectRatio="none">
            <path d="M0,0 L1440,0 L1440,26 C1200,68 960,8 720,38 C480,68 240,12 0,44 Z" fill="#FFFFFF"></path>
        </svg>
    </div>

    <div class="container">
        <div class="mfsa-dark-grid">
            <div class="gsap-reveal">
                <span class="mfsa-dark-eyebrow"><i class="ri-copper-coin-line"></i> Tuition &amp; Fees</span>
                <h2 style="font-size: 2rem;">Tuition and Fees</h2>
                <p>
                    Tuition and fees for MFSA will be published in the official tuition schedule when approved. Families should contact the admissions office for current tuition, payment schedules, deposits, applicable fees, and refund information.
                </p>

                <div class="mfsa-ledger gsap-stagger-group">
                    <div class="mfsa-ledger-row gsap-stagger-item">
                        <strong>Tuition</strong>
                        <span>TBD</span>
                    </div>
                    <div class="mfsa-ledger-row gsap-stagger-item">
                        <strong>Application fee</strong>
                        <span>TBD</span>
                    </div>
                    <div class="mfsa-ledger-row gsap-stagger-item">
                        <strong>Enrollment deposit</strong>
                        <span>TBD</span>
                    </div>
                    <div class="mfsa-ledger-row gsap-stagger-item">
                        <strong>Payment plan options</strong>
                        <span>TBD</span>
                    </div>
                    <div class="mfsa-ledger-row gsap-stagger-item">
                        <strong>Refund and withdrawal policy</strong>
                        <span>TBD</span>
                    </div>
                </div>
            </div>

            <div class="gsap-reveal" id="scholarships">
                <span class="mfsa-dark-eyebrow"><i class="ri-hand-coin-line"></i> Financial Assistance</span>
                <h2 style="font-size: 2rem;">Scholarships and Financial Assistance</h2>
                <p style="margin-bottom: 18px;">
                    MFSA is committed to expanding access to educational opportunities. Scholarship or financial assistance opportunities may be offered when funding is available and eligibility requirements have been established.
                </p>
                <p style="margin-bottom: 24px;">
                    Information about external scholarship programs, including Florida school choice programs, will be posted only after MFSA's eligibility, provider status, and participation have been officially confirmed. Families should not assume that a particular scholarship can be used at MFSA until written confirmation is provided.
                </p>
                <div style="border-top: 1px solid rgba(255,255,255,0.16); padding-top: 20px;">
                    <span style="display: block; font-size: 0.82rem; text-transform: uppercase; letter-spacing: 0.08em; color: rgba(255,255,255,0.6); margin-bottom: 6px;">For current information, contact</span>
                    <a href="mailto:info@midfloridascholarsacademy.org" style="color: #E5B25D; font-weight: 700; font-size: 1.05rem;">
                        info@midfloridascholarsacademy.org
                    </a>
                </div>
            </div>
        </div>
    </div>

    <div class="mfsa-wave-bottom" aria-hidden="true">
        <svg viewBox="0 0 1440 70" preserveAspectRatio="none">
            <path d="M0,26 C240,68 480,8 720,38 C960,68 1200,12 1440,44 L1440,70 L0,70 Z" fill="#FFFFFF"></path>
        </svg>
    </div>
</section>

<!-- 6. Admissions FAQ (2-Column Sticky Editorial Split) -->
<section style="padding: 96px 0; background: #FFFFFF;" id="admissions-faq">
    <div class="container">
        <div class="mfsa-faq-split">
            <div class="mfsa-faq-sticky gsap-reveal">
                <span class="mfsa-eyebrow"><i class="ri-question-line"></i> Admissions FAQ</span>
                <h2 class="mfsa-values-heading">Frequently Asked Questions</h2>
                <p class="mfsa-values-lead" style="margin-bottom: 24px;">
                    Direct answers regarding grade levels, Early College expectations, required documents, transfer credits, and contacting our admissions office.
                </p>
                <div style="font-size: 0.94rem; color: var(--ink-secondary); line-height: 1.7;">
                    <strong>4307 Vineland Road, Suite H-12</strong><br>
                    Orlando, FL 32811<br>
                    407-533-9672<br>
                    <a href="mailto:info@midfloridascholarsacademy.org" style="color: #9A6917; font-weight: 700;">info@midfloridascholarsacademy.org</a>
                </div>
            </div>

            <div class="faq-container text-left gsap-stagger-group" style="margin: 0; max-width: 100%;">
                <div class="faq-item active gsap-stagger-item">
                    <button type="button" class="faq-question">
                        <span>What grades does MFSA serve?</span>
                        <span class="faq-toggle-icon"><i class="ri-add-line"></i></span>
                    </button>
                    <div class="faq-answer">
                        MFSA is designed to serve students in Grades 9–12.
                    </div>
                </div>

                <div class="faq-item gsap-stagger-item">
                    <button type="button" class="faq-question">
                        <span>Is MFSA a nonprofit school?</span>
                        <span class="faq-toggle-icon"><i class="ri-add-line"></i></span>
                    </button>
                    <div class="faq-answer">
                        Yes. MFSA is organized as a nonprofit educational institution. Additional organizational details may be provided upon request.
                    </div>
                </div>

                <div class="faq-item gsap-stagger-item">
                    <button type="button" class="faq-question">
                        <span>What is an Early College High School?</span>
                        <span class="faq-toggle-icon"><i class="ri-add-line"></i></span>
                    </button>
                    <div class="faq-answer">
                        An Early College approach emphasizes college preparation and may include opportunities for eligible high school students to take college courses. Any dual enrollment opportunity depends on formal college partnerships and eligibility requirements.
                    </div>
                </div>

                <div class="faq-item gsap-stagger-item">
                    <button type="button" class="faq-question">
                        <span>Does enrollment guarantee dual enrollment or college credit?</span>
                        <span class="faq-toggle-icon"><i class="ri-add-line"></i></span>
                    </button>
                    <div class="faq-answer">
                        No. Dual enrollment participation depends on college partner availability, admission criteria, prerequisites, and the college's policies. College credit is determined by the college.
                    </div>
                </div>

                <div class="faq-item gsap-stagger-item">
                    <button type="button" class="faq-question">
                        <span>What documents are needed to apply?</span>
                        <span class="faq-toggle-icon"><i class="ri-add-line"></i></span>
                    </button>
                    <div class="faq-answer">
                        Families may be asked to provide an application, prior academic records, proof of age, and other required enrollment documents. MFSA will provide the current checklist.
                    </div>
                </div>

                <div class="faq-item gsap-stagger-item">
                    <button type="button" class="faq-question">
                        <span>Can transfer students apply?</span>
                        <span class="faq-toggle-icon"><i class="ri-add-line"></i></span>
                    </button>
                    <div class="faq-answer">
                        Transfer students may apply, subject to application review, grade placement, available space, and the school's credit evaluation process.
                    </div>
                </div>

                <div class="faq-item gsap-stagger-item">
                    <button type="button" class="faq-question">
                        <span>How much is tuition?</span>
                        <span class="faq-toggle-icon"><i class="ri-add-line"></i></span>
                    </button>
                    <div class="faq-answer">
                        Please refer to the official tuition schedule or contact admissions for current approved tuition and fees.
                    </div>
                </div>

                <div class="faq-item gsap-stagger-item">
                    <button type="button" class="faq-question">
                        <span>Are scholarships available?</span>
                        <span class="faq-toggle-icon"><i class="ri-add-line"></i></span>
                    </button>
                    <div class="faq-answer">
                        Any scholarship or financial assistance opportunity will be announced when funding and eligibility have been confirmed.
                    </div>
                </div>

                <div class="faq-item gsap-stagger-item">
                    <button type="button" class="faq-question">
                        <span>Where is the school located?</span>
                        <span class="faq-toggle-icon"><i class="ri-add-line"></i></span>
                    </button>
                    <div class="faq-answer">
                        4307 Vineland Road, Suite H-12. Orlando, FL 32811
                    </div>
                </div>

                <div class="faq-item gsap-stagger-item">
                    <button type="button" class="faq-question">
                        <span>How can I contact admissions?</span>
                        <span class="faq-toggle-icon"><i class="ri-add-line"></i></span>
                    </button>
                    <div class="faq-answer">
                        407-533-9672<br>
                        <a href="mailto:info@midfloridascholarsacademy.org" style="color: #9A6917; font-weight: 700;">info@midfloridascholarsacademy.org</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Bottom Admissions CTA -->
<?php include_once __DIR__ . '/includes/cta-tour.php'; ?>

<?php include_once __DIR__ . '/includes/footer.php'; ?>
