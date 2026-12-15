<?php
$page_title = "School Calendar | Mid Florida Scholars Academy (Grades 9–12)";
$page_description = "Official academic calendar details for Mid Florida Scholars Academy (Academic year 2027).";
$current_page = "calendar";
include_once __DIR__ . '/includes/header.php';
?>

<!-- Page Banner -->
<section class="page-banner-academic">
    <div class="container">
        <div class="page-tag">
            <i class="ri-calendar-line"></i> School Information • School Calendar
        </div>
        <h1>School Calendar</h1>
        <p>
            Academic year dates, holidays, school closures, grading periods, examination periods, and parent conferences.
        </p>
        <div class="breadcrumb-nav">
            <a href="index.php">Home</a>
            <i class="ri-arrow-right-s-line"></i>
            <a href="school-information.php">School Information</a>
            <i class="ri-arrow-right-s-line"></i>
            <strong style="color: var(--mfs-gold);">Calendar</strong>
        </div>
    </div>
</section>

<!-- School Calendar Editorial Ledger -->
<section class="mfsa-values-section">
    <div class="container">
        <div class="mfsa-values-layout gsap-reveal">
            <div class="mfsa-values-intro">
                <span class="mfsa-eyebrow"><i class="ri-calendar-line"></i> Academic Schedule</span>
                <h2 class="mfsa-values-heading">School calendar</h2>
                <p class="mfsa-values-lead">
                    The official academic calendar will be posted here after approval. It will include the first and last days of instruction, holidays, school closures, grading periods, examination periods, parent conferences, and other important dates.
                </p>
            </div>

            <div class="mfsa-values-list gsap-stagger-group">
                <div class="mfsa-value-row gsap-stagger-item">
                    <div class="mfsa-value-num">01</div>
                    <div class="mfsa-value-body">
                        <h3><i class="ri-calendar-2-line"></i> Academic year</h3>
                        <p><strong>2027</strong></p>
                    </div>
                </div>

                <div class="mfsa-value-row gsap-stagger-item">
                    <div class="mfsa-value-num">02</div>
                    <div class="mfsa-value-body">
                        <h3><i class="ri-calendar-check-line"></i> First day of school</h3>
                        <p><strong>8/10/2027</strong></p>
                    </div>
                </div>

                <div class="mfsa-value-row gsap-stagger-item">
                    <div class="mfsa-value-num">03</div>
                    <div class="mfsa-value-body">
                        <h3><i class="ri-flag-line"></i> Last day of school</h3>
                        <p><strong>5/26/2027</strong></p>
                    </div>
                </div>

                <div class="mfsa-value-row gsap-stagger-item">
                    <div class="mfsa-value-num">04</div>
                    <div class="mfsa-value-body">
                        <h3><i class="ri-download-2-line"></i> Download the official calendar</h3>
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
