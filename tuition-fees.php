<?php
$page_title = "Tuition & Fees | Mid Florida Scholars Academy (Grades 9–12)";
$page_description = "Tuition and fees information for Mid Florida Scholars Academy (Grades 9–12).";
$current_page = "tuition-fees";
include_once __DIR__ . '/includes/header.php';
?>

<!-- Page Banner -->
<section class="page-banner-academic">
    <div class="container">
        <div class="page-tag">
            <i class="ri-copper-coin-line"></i> Admissions • Grades 9–12
        </div>
        <h1>Tuition and Fees</h1>
        <p>
            Official tuition schedule, payment schedules, deposits, applicable fees, and refund policy information for Mid Florida Scholars Academy.
        </p>
        <div class="breadcrumb-nav">
            <a href="index.php">Home</a>
            <i class="ri-arrow-right-s-line"></i>
            <a href="how-to-apply.php">Admissions</a>
            <i class="ri-arrow-right-s-line"></i>
            <strong style="color: var(--mfs-gold);">Tuition &amp; Fees</strong>
        </div>
    </div>
</section>

<!-- Tuition and Fees Section -->
<section class="mfsa-values-section">
    <div class="container">
        <div class="mfsa-values-layout gsap-reveal">
            <div class="mfsa-values-intro">
                <span class="mfsa-eyebrow"><i class="ri-copper-coin-line"></i> Tuition Schedule</span>
                <h2 class="mfsa-values-heading">Tuition and Fees</h2>
                <p class="mfsa-values-lead">
                    Tuition and fees for MFSA will be published in the official tuition schedule when approved. Families should contact the admissions office for current tuition, payment schedules, deposits, applicable fees, and refund information.
                </p>
                <div style="margin-top: 24px;">
                    <a href="how-to-apply.php#packet-form" class="btn btn-primary">
                        REQUEST AN ADMISSIONS PACKET <i class="ri-arrow-right-line"></i>
                    </a>
                </div>
            </div>

            <div class="mfsa-values-list gsap-stagger-group">
                <div class="mfsa-value-row gsap-stagger-item">
                    <div class="mfsa-value-num">01</div>
                    <div class="mfsa-value-body">
                        <h3><i class="ri-money-dollar-circle-line"></i> Tuition</h3>
                        <p><strong>TBD</strong></p>
                    </div>
                </div>

                <div class="mfsa-value-row gsap-stagger-item">
                    <div class="mfsa-value-num">02</div>
                    <div class="mfsa-value-body">
                        <h3><i class="ri-file-edit-line"></i> Application fee</h3>
                        <p><strong>TBD</strong></p>
                    </div>
                </div>

                <div class="mfsa-value-row gsap-stagger-item">
                    <div class="mfsa-value-num">03</div>
                    <div class="mfsa-value-body">
                        <h3><i class="ri-bank-card-line"></i> Enrollment deposit</h3>
                        <p><strong>TBD</strong></p>
                    </div>
                </div>

                <div class="mfsa-value-row gsap-stagger-item">
                    <div class="mfsa-value-num">04</div>
                    <div class="mfsa-value-body">
                        <h3><i class="ri-calendar-check-line"></i> Payment plan options</h3>
                        <p><strong>TBD</strong></p>
                    </div>
                </div>

                <div class="mfsa-value-row gsap-stagger-item">
                    <div class="mfsa-value-num">05</div>
                    <div class="mfsa-value-body">
                        <h3><i class="ri-refund-2-line"></i> Refund and withdrawal policy</h3>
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
