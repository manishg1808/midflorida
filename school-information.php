<?php
$page_title = "School Calendar and Policies | MFSA";
$page_description = "MFSA School Information: school calendar, student and parent handbook, policies and notices, accreditation and school status, leadership and faculty, and student achievements.";
$current_page = "school-information";
include_once __DIR__ . '/includes/header.php';
?>

<!-- Page Banner -->
<section class="page-banner-academic">
    <div class="container">
        <div class="page-tag">
            <i class="ri-information-line"></i> Grades 9–12 • Institutional Records
        </div>
        <h1>School Information</h1>
        <p>
            Official academic calendar, student and parent handbook, institutional policies, school status, leadership and faculty, and achievement standards.
        </p>
        <div class="breadcrumb-nav">
            <a href="index.php">Home</a>
            <i class="ri-arrow-right-s-line"></i>
            <strong style="color: var(--mfs-gold);">School Information</strong>
        </div>
    </div>
</section>

<!-- 1. School Calendar (4-Column Typographic Date Strip) -->
<section class="mfsa-cal-section" id="calendar">
    <div class="container">
        <div class="mfsa-cal-head gsap-reveal">
            <span class="mfsa-eyebrow"><i class="ri-calendar-line"></i> Academic Schedule</span>
            <h2>School calendar</h2>
            <p>
                The official academic calendar will be posted here after approval. It will include the first and last days of instruction, holidays, school closures, grading periods, examination periods, parent conferences, and other important dates.
            </p>
        </div>

        <div class="mfsa-date-strip gsap-stagger-group">
            <div class="mfsa-date-tile gsap-stagger-item">
                <div class="mfsa-date-label">
                    <span>Academic year</span>
                    <i class="ri-calendar-2-line"></i>
                </div>
                <div class="mfsa-date-val">2027</div>
            </div>

            <div class="mfsa-date-tile gsap-stagger-item">
                <div class="mfsa-date-label">
                    <span>First day of school</span>
                    <i class="ri-calendar-check-line"></i>
                </div>
                <div class="mfsa-date-val">8/10/2027</div>
            </div>

            <div class="mfsa-date-tile gsap-stagger-item">
                <div class="mfsa-date-label">
                    <span>Last day of school</span>
                    <i class="ri-flag-line"></i>
                </div>
                <div class="mfsa-date-val">5/26/2027</div>
            </div>

            <div class="mfsa-date-tile gsap-stagger-item">
                <div class="mfsa-date-label">
                    <span>Download the official calendar</span>
                    <i class="ri-download-2-line"></i>
                </div>
                <div class="mfsa-date-val is-gold">TBD</div>
            </div>
        </div>
    </div>
</section>

<!-- 2. Student and Parent Handbook (Asymmetric Photo Band) -->
<section class="mfsa-handbook-band" id="documents">
    <div class="container">
        <div class="mfsa-handbook-grid">
            <div class="mfsa-handbook-media gsap-clip-media">
                <img src="https://images.unsplash.com/photo-1456513080510-7bf3a84b82f8?auto=format&fit=crop&w=1000&q=80" alt="Student and parent handbook planning">
            </div>

            <div class="gsap-reveal">
                <span class="mfsa-eyebrow"><i class="ri-book-2-line"></i> Family Guide</span>
                <h2 style="font-size: clamp(1.85rem, 3vw, 2.35rem); font-weight: 900; color: #1E1B38; margin-bottom: 14px;">
                    Student and parent handbook
                </h2>
                <p style="font-size: 1.03rem; line-height: 1.78; color: var(--ink-secondary); margin: 0;">
                    The MFSA Student and Parent Handbook will explain school expectations, attendance, academic integrity, grading, student conduct, dress requirements if applicable, technology use, safety procedures, parent communication, and disciplinary processes.
                </p>
                <div class="mfsa-status-chip">
                    <i class="ri-file-text-line" style="color: #9A6917;"></i>
                    Download the Student and Parent Handbook: <span>TBD</span>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- 3. Policies and Notices (Open Typographic Ledger) -->
<section class="mfsa-policy-section" id="policies" style="scroll-margin-top: 80px;">
    <div class="container">
        <div class="mfsa-policy-split">
            <div class="mfsa-policy-sticky gsap-reveal">
                <span class="mfsa-eyebrow"><i class="ri-shield-check-line"></i> Governance &amp; Standards</span>
                <h2 class="mfsa-values-heading" id="notices" style="scroll-margin-top: 90px;">Policies and notices</h2>
                <p class="mfsa-values-lead">
                    The website should provide access to current, approved institutional policies and notices. The following pages should be created or linked once the documents have been adopted:
                </p>
            </div>

            <div class="mfsa-policy-ledger gsap-stagger-group" id="policiesDirectoryGrid">
                <div class="mfsa-policy-row gsap-stagger-item">
                    <span class="mfsa-policy-row-title">Admissions and enrollment policy</span>
                    <i class="ri-arrow-right-line"></i>
                </div>
                <div class="mfsa-policy-row gsap-stagger-item">
                    <span class="mfsa-policy-row-title">Tuition, fees, payment, withdrawal, and refund policy</span>
                    <i class="ri-arrow-right-line"></i>
                </div>
                <div class="mfsa-policy-row gsap-stagger-item">
                    <span class="mfsa-policy-row-title">Attendance and tardiness policy</span>
                    <i class="ri-arrow-right-line"></i>
                </div>
                <a href="ethics-policy.php" class="mfsa-policy-row gsap-stagger-item" style="text-decoration: none;">
                    <span class="mfsa-policy-row-title">Academic integrity and student conduct policy</span>
                    <i class="ri-arrow-right-line"></i>
                </a>
                <div class="mfsa-policy-row gsap-stagger-item">
                    <span class="mfsa-policy-row-title">Grading, credits, and graduation requirements</span>
                    <i class="ri-arrow-right-line"></i>
                </div>
                <div class="mfsa-policy-row gsap-stagger-item">
                    <span class="mfsa-policy-row-title">Bullying, harassment, discrimination, and complaint procedures</span>
                    <i class="ri-arrow-right-line"></i>
                </div>
                <a href="ethics-policy.php" class="mfsa-policy-row gsap-stagger-item" style="text-decoration: none;">
                    <span class="mfsa-policy-row-title">Child safety and mandatory reporting procedures</span>
                    <i class="ri-arrow-right-line"></i>
                </a>
                <a href="privacy-policy.php" class="mfsa-policy-row gsap-stagger-item" style="text-decoration: none;">
                    <span class="mfsa-policy-row-title">Student records and privacy policy</span>
                    <i class="ri-arrow-right-line"></i>
                </a>
                <div class="mfsa-policy-row gsap-stagger-item">
                    <span class="mfsa-policy-row-title">Technology and acceptable use policy</span>
                    <i class="ri-arrow-right-line"></i>
                </div>
                <div class="mfsa-policy-row gsap-stagger-item">
                    <span class="mfsa-policy-row-title">Non-discrimination statement</span>
                    <i class="ri-arrow-right-line"></i>
                </div>
                <div class="mfsa-policy-row gsap-stagger-item">
                    <span class="mfsa-policy-row-title">Emergency and school closure procedures</span>
                    <i class="ri-arrow-right-line"></i>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- 4. Accreditation, Authorization & School Status + 5. Leadership and Faculty (Dark Navy Band) -->
<section class="mfsa-dark-band" id="accreditation-status" style="padding: 96px 0;">
    <div class="container">
        <div class="mfsa-dark-grid" style="grid-template-columns: 1.05fr 0.95fr;">
            <div class="gsap-reveal">
                <span class="mfsa-dark-eyebrow"><i class="ri-government-line"></i> School Status</span>
                <h2 style="font-size: 1.95rem;">Accreditation, authorization, and school status</h2>
                <p style="margin-bottom: 18px;">
                    MFSA is a private nonprofit high school. The Academy will provide accurate information about its school status, registrations, authorizations, and any accreditation process as applicable.
                </p>
                <p style="margin-bottom: 0;">
                    MFSA is not to be described as accredited unless and until accreditation has been formally granted by a recognized accrediting organization. Do not use accreditation logos, accreditation seals, claims of accredited diplomas, or language suggesting that accreditation is pending or guaranteed unless the exact status and permitted wording have been confirmed in writing.
                </p>
            </div>

            <div id="leadership-faculty">
                <div class="gsap-reveal">
                    <span class="mfsa-dark-eyebrow"><i class="ri-team-line"></i> Personnel</span>
                    <h2 style="font-size: 1.95rem;">Leadership and faculty</h2>
                    <p style="margin-bottom: 14px;">
                        MFSA is committed to building a qualified and dedicated team of educators and school professionals. This page should introduce the school's governing leadership, administrator, teachers, and support personnel.
                    </p>
                    <p style="margin-bottom: 18px;">
                        For each published profile, include the person's approved name, title, relevant educational credentials, professional experience, and a short biography. Obtain the individual's approval before publishing their photograph or biography.
                    </p>
                </div>

                <div class="mfsa-ledger gsap-stagger-group">
                    <div class="mfsa-ledger-row gsap-stagger-item">
                        <strong>Founder / Chief Administrator</strong>
                        <span>TBD</span>
                    </div>
                    <div class="mfsa-ledger-row gsap-stagger-item">
                        <strong>Academic Administrator</strong>
                        <span>TBD</span>
                    </div>
                    <div class="mfsa-ledger-row gsap-stagger-item">
                        <strong>Faculty profiles</strong>
                        <span>TBD</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- 6. Testimonials and Student Achievements (Editorial Photo Split) -->
<section class="mfsa-handbook-band" id="achievements" style="border-bottom: none;">
    <div class="container">
        <div class="mfsa-handbook-grid" style="grid-template-columns: 1.05fr 0.95fr;">
            <div class="gsap-reveal">
                <span class="mfsa-eyebrow"><i class="ri-award-line"></i> Student Recognition</span>
                <h2 style="font-size: clamp(1.85rem, 3vw, 2.35rem); font-weight: 900; color: #1E1B38; margin-bottom: 16px;">
                    Testimonials and student achievements
                </h2>
                <p style="font-size: 1.02rem; line-height: 1.78; color: var(--ink-secondary); margin-bottom: 16px;">
                    This section may feature authentic comments from parents and students, student projects, awards, and verified academic accomplishments. Obtain written permission before publishing names, photographs, student work, or identifiable information about minors.
                </p>
                <p style="font-size: 0.98rem; line-height: 1.78; color: var(--ink-muted); margin: 0; padding-top: 16px; border-top: 1px solid var(--border);">
                    Do not publish invented testimonials, sample names, fabricated test scores, unverified college admissions, or unsupported graduation and placement statistics.
                </p>
            </div>

            <div class="mfsa-handbook-media gsap-clip-media">
                <img src="https://images.unsplash.com/photo-1523580846011-d3a5bc25702b?auto=format&fit=crop&w=1000&q=80" alt="High school students celebrating academic achievement">
            </div>
        </div>
    </div>
</section>

<!-- Bottom Admissions CTA -->
<?php include_once __DIR__ . '/includes/cta-tour.php'; ?>

<?php include_once __DIR__ . '/includes/footer.php'; ?>
