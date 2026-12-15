<?php
$page_title = "Leadership & Faculty | Mid Florida Scholars Academy (Grades 9–12)";
$page_description = "Leadership and faculty information for Mid Florida Scholars Academy.";
$current_page = "leadership";
include_once __DIR__ . '/includes/header.php';
?>

<!-- Page Banner -->
<section class="page-banner-academic">
    <div class="container">
        <div class="page-tag">
            <i class="ri-team-line"></i> About MFSA
        </div>
        <h1>Leadership and Faculty</h1>
        <p>
            Introducing the Academy's governing leadership, administrator, teachers, and support personnel.
        </p>
        <div class="breadcrumb-nav">
            <a href="index.php">Home</a>
            <i class="ri-arrow-right-s-line"></i>
            <a href="about.php">About MFSA</a>
            <i class="ri-arrow-right-s-line"></i>
            <strong style="color: var(--mfs-gold);">Leadership</strong>
        </div>
    </div>
</section>

<!-- Leadership & Faculty Editorial Section -->
<section class="mfsa-values-section">
    <div class="container">
        <div class="mfsa-values-layout gsap-reveal">
            <div class="mfsa-values-intro">
                <span class="mfsa-eyebrow"><i class="ri-team-line"></i> Personnel</span>
                <h2 class="mfsa-values-heading">Leadership and faculty</h2>
                <p class="mfsa-values-lead" style="margin-bottom: 16px;">
                    MFSA is committed to building a qualified and dedicated team of educators and school professionals. This page should introduce the school's governing leadership, administrator, teachers, and support personnel.
                </p>
                <p class="mfsa-values-lead">
                    For each published profile, include the person's approved name, title, relevant educational credentials, professional experience, and a short biography. Obtain the individual's approval before publishing their photograph or biography.
                </p>
            </div>

            <div class="mfsa-values-list gsap-stagger-group">
                <div class="mfsa-value-row gsap-stagger-item">
                    <div class="mfsa-value-num">01</div>
                    <div class="mfsa-value-body">
                        <h3><i class="ri-user-star-line"></i> Founder / Chief Administrator</h3>
                        <p><strong>TBD</strong></p>
                    </div>
                </div>

                <div class="mfsa-value-row gsap-stagger-item">
                    <div class="mfsa-value-num">02</div>
                    <div class="mfsa-value-body">
                        <h3><i class="ri-user-settings-line"></i> Academic Administrator</h3>
                        <p><strong>TBD</strong></p>
                    </div>
                </div>

                <div class="mfsa-value-row gsap-stagger-item">
                    <div class="mfsa-value-num">03</div>
                    <div class="mfsa-value-body">
                        <h3><i class="ri-team-line"></i> Faculty profiles</h3>
                        <p><strong>TBD</strong></p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Bottom Admissions CTA -->
<?php include_once __DIR__ . '/includes/cta-tour.php'; ?>

<?php include_once __DIR__ . '/includes/footer.php'; ?>
