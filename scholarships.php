<?php
$page_title = "Scholarships & Financial Assistance | Mid Florida Scholars Academy";
$page_description = "Scholarships and financial assistance information for Mid Florida Scholars Academy (Grades 9–12).";
$current_page = "scholarships";
include_once __DIR__ . '/includes/header.php';
?>

<!-- Page Banner -->
<section class="page-banner-academic">
    <div class="container">
        <div class="page-tag">
            <i class="ri-hand-coin-line"></i> Admissions • Financial Assistance
        </div>
        <h1>Scholarships and Financial Assistance</h1>
        <p>
            Expanding access to educational opportunities for Grades 9–12 families.
        </p>
        <div class="breadcrumb-nav">
            <a href="index.php">Home</a>
            <i class="ri-arrow-right-s-line"></i>
            <a href="how-to-apply.php">Admissions</a>
            <i class="ri-arrow-right-s-line"></i>
            <strong style="color: var(--mfs-gold);">Scholarships &amp; Financial Assistance</strong>
        </div>
    </div>
</section>

<!-- Scholarships & Financial Assistance -->
<section class="mfsa-mv-section">
    <div class="container">
        <div class="mfsa-mv-header gsap-reveal">
            <div>
                <span class="mfsa-eyebrow"><i class="ri-hand-coin-line"></i> Financial Assistance</span>
                <h2 class="mfsa-mv-title">Scholarships and Financial Assistance</h2>
            </div>
            <p class="mfsa-mv-sub">
                For current information, contact <a href="mailto:info@midfloridascholarsacademy.org" style="color: #9A6917; font-weight: 700;">info@midfloridascholarsacademy.org</a>
            </p>
        </div>

        <div class="mfsa-mv-grid gsap-reveal">
            <div class="mfsa-mv-col">
                <div class="mfsa-mv-kicker"><i class="ri-award-line"></i> 01 &mdash; Institutional Access</div>
                <h3>Institutional Opportunities</h3>
                <p>
                    MFSA is committed to expanding access to educational opportunities. Scholarship or financial assistance opportunities may be offered when funding is available and eligibility requirements have been established.
                </p>
            </div>

            <div class="mfsa-mv-col">
                <div class="mfsa-mv-kicker"><i class="ri-shield-check-line"></i> 02 &mdash; External Scholarship Programs</div>
                <h3>Written Confirmation Policy</h3>
                <p>
                    Information about external scholarship programs, including Florida school choice programs, will be posted only after MFSA's eligibility, provider status, and participation have been officially confirmed. Families should not assume that a particular scholarship can be used at MFSA until written confirmation is provided.
                </p>
            </div>
        </div>
    </div>
</section>

<!-- Bottom Admissions CTA -->
<?php include_once __DIR__ . '/includes/cta-tour.php'; ?>

<?php include_once __DIR__ . '/includes/footer.php'; ?>
