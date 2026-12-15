<?php
if (!isset($banner_title)) {
    $banner_title = "Mid Florida Scholars Academy";
}
if (!isset($banner_subtitle)) {
    $banner_subtitle = "Private Nonprofit Early College High School • Grades 9–12";
}
if (!isset($breadcrumb_parent)) {
    $breadcrumb_parent = "";
}
?>
<section class="page-banner-academic">
    <div class="container">
        <div class="page-tag">
            <i class="ri-graduation-cap-line"></i> <?php echo htmlspecialchars($banner_subtitle); ?>
        </div>
        <h1><?php echo htmlspecialchars($banner_title); ?></h1>
        <div class="breadcrumb-nav">
            <a href="index.php">Home</a>
            <i class="ri-arrow-right-s-line"></i>
            <?php if (!empty($breadcrumb_parent)): ?>
                <span><?php echo htmlspecialchars($breadcrumb_parent); ?></span>
                <i class="ri-arrow-right-s-line"></i>
            <?php endif; ?>
            <strong style="color: var(--mfs-gold);"><?php echo htmlspecialchars($banner_title); ?></strong>
        </div>
    </div>
</section>
