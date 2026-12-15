<?php
$page_title = "Admissions FAQ | Mid Florida Scholars Academy (Grades 9–12)";
$page_description = "Frequently asked questions about admissions, Early College, documents, transfer students, tuition, scholarships, and contact details at Mid Florida Scholars Academy.";
$current_page = "admissions-faq";
include_once __DIR__ . '/includes/header.php';
?>

<!-- Page Banner -->
<section class="page-banner-academic">
    <div class="container">
        <div class="page-tag">
            <i class="ri-question-line"></i> Admissions • Grades 9–12
        </div>
        <h1>Admissions FAQ</h1>
        <p>
            Answers to common questions about Mid Florida Scholars Academy admissions, Early College, requirements, and contact information.
        </p>
        <div class="breadcrumb-nav">
            <a href="index.php">Home</a>
            <i class="ri-arrow-right-s-line"></i>
            <a href="how-to-apply.php">Admissions</a>
            <i class="ri-arrow-right-s-line"></i>
            <strong style="color: var(--mfs-gold);">FAQs</strong>
        </div>
    </div>
</section>

<!-- FAQ Accordion Section -->
<section class="faq-section">
    <div class="container">
        <div class="faq-container text-left gsap-stagger-group">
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

        <div style="text-align: center; margin-top: 40px;">
            <a href="how-to-apply.php#packet-form" class="btn btn-primary btn-lg">
                REQUEST AN ADMISSIONS PACKET <i class="ri-arrow-right-line"></i>
            </a>
        </div>
    </div>
</section>

<!-- Bottom Admissions CTA -->
<?php include_once __DIR__ . '/includes/cta-tour.php'; ?>

<?php include_once __DIR__ . '/includes/footer.php'; ?>
