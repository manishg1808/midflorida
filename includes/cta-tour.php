<?php
/**
 * Mid Florida Scholars Academy - Admissions Call to Action Section
 */
if (!isset($cta_eyebrow)) {
    $cta_eyebrow = "Admissions Call to Action • Grades 9–12";
}
if (!isset($cta_title)) {
    $cta_title = "Begin Your Journey at <span class='highlight-gold'>Mid Florida Scholars Academy</span>";
}
if (!isset($cta_desc)) {
    $cta_desc = "Explore our private nonprofit Early College High School model, Grades 9–12 academic pathways, and dual enrollment opportunities.";
}
if (!isset($cta_primary_text)) {
    $cta_primary_text = "Request Admissions Information";
}
if (!isset($cta_primary_url)) {
    $cta_primary_url = "how-to-apply.php";
}
if (!isset($cta_secondary_text)) {
    $cta_secondary_text = "Contact the Academy";
}
if (!isset($cta_secondary_url)) {
    $cta_secondary_url = "contact.php";
}
?>

<!-- Curved White Bottom Admissions CTA Section -->
<section class="nutri-cta-wrapper">
    <div class="nutri-cta-white-card">
        <div class="container">
            <div class="nutri-cta-flex-row">
                <!-- Left Content -->
                <div class="nutri-cta-left">
                    <span class="nutri-cta-pill">
                        <i class="ri-graduation-cap-line"></i> <?php echo htmlspecialchars($cta_eyebrow); ?>
                    </span>
                    <h2 class="nutri-cta-heading"><?php echo $cta_title; ?></h2>
                    <p class="nutri-cta-desc"><?php echo $cta_desc; ?></p>
                </div>

                <!-- Right Action Buttons -->
                <div class="nutri-cta-right">
                    <a href="<?php echo htmlspecialchars($cta_primary_url); ?>" class="btn-nutri-dark">
                        <i class="ri-file-edit-line"></i>
                        <span><?php echo htmlspecialchars($cta_primary_text); ?></span>
                    </a>
                    <a href="<?php echo htmlspecialchars($cta_secondary_url); ?>" class="btn-nutri-gold">
                        <i class="ri-mail-send-line"></i>
                        <span><?php echo htmlspecialchars($cta_secondary_text); ?></span>
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>
