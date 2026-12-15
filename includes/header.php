<?php
if (!isset($page_title)) {
    $page_title = "Mid Florida Scholars Academy | Private Nonprofit Early College High School (Grades 9–12)";
}
if (!isset($page_description)) {
    $page_description = "Mid Florida Scholars Academy is a private nonprofit Early College High School serving Grades 9–12 with college-preparatory academics, STEM, and dual enrollment.";
}
if (!isset($current_page)) {
    $current_page = basename($_SERVER['PHP_SELF'], ".php");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="<?php echo htmlspecialchars($page_description); ?>">
    <title><?php echo htmlspecialchars($page_title); ?></title>

    <!-- Favicon -->
    <link rel="icon" type="image/svg+xml" href="assets/images/midflorida-logo-white.svg">

    <!-- Google Fonts: Plus Jakarta Sans, Inter, & Cinzel -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@600;700;800&family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@500;600;700;800;900&display=swap" rel="stylesheet">

    <!-- Remix Icon CDN -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/remixicon@4.6.0/fonts/remixicon.css">

    <!-- Master Stylesheet -->
    <link rel="stylesheet" href="assets/css/style.css?v=<?php echo file_exists(__DIR__ . '/../assets/css/style.css') ? filemtime(__DIR__ . '/../assets/css/style.css') : '4.0'; ?>">
</head>
<body>

    <!-- 2-Tier Header: Mid Florida Scholars Academy Navigation System -->
    <header class="crenshaw-header-wrapper <?php echo ($current_page == 'index') ? 'header-transparent-floating' : ''; ?>">
        <!-- Tier 1: Clean White Utility Top Bar -->
        <div class="crenshaw-top-bar">
            <div class="crenshaw-container">
                <div class="crenshaw-top-inner">
                    <!-- Brand Shield Logo -->
                    <a href="index.php" class="crenshaw-brand-link" title="Mid Florida Scholars Academy | Private Nonprofit Early College High School (Grades 9–12)">
                        <img src="assets/images/midflorida-logo-dark.svg" alt="Mid Florida Scholars Academy" class="crenshaw-brand-logo">
                    </a>

                    <!-- Right Utility Actions -->
                    <div class="crenshaw-top-right">
                        <a href="tel:4075339672" class="crenshaw-phone-link" title="Call Mid Florida Scholars Academy">
                            <span class="phone-number">407-533-9672</span>
                        </a>

                        <a href="how-to-apply.php" class="crenshaw-portal-pill" title="Request an Admissions Packet">
                            <i class="ri-file-edit-line"></i>
                            <span>Apply Now</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Tier 2: Deep Navy Main Navigation Bar -->
        <nav class="crenshaw-main-nav" id="crenshawMainNav">
            <div class="crenshaw-container">
                <div class="crenshaw-nav-inner">
                    <!-- Brand Logo -->
                    <a href="index.php" class="crenshaw-sticky-brand" title="Mid Florida Scholars Academy">
                        <img src="assets/images/midflorida-logo-white.svg" alt="Mid Florida Scholars Academy">
                    </a>

                    <!-- Menu Links (Strictly 7 Recommended Navigation Items) -->
                    <ul class="crenshaw-menu-list" id="navMenu">
                        <!-- 1. Home -->
                        <li class="crenshaw-menu-item <?php echo ($current_page == 'index') ? 'active' : ''; ?>">
                            <a href="index.php" class="crenshaw-nav-link">Home</a>
                        </li>

                        <!-- 2. About MFSA -->
                        <li class="crenshaw-menu-item has-dropdown <?php echo in_array($current_page, ['about', 'leadership']) ? 'active' : ''; ?>">
                            <a href="about.php" class="crenshaw-nav-link">
                                About MFSA <i class="ri-arrow-down-s-line nav-caret"></i>
                            </a>
                            <div class="crenshaw-dropdown">
                                <a href="about.php#academy" class="crenshaw-drop-link <?php echo ($current_page == 'about') ? 'active' : ''; ?>">
                                    About the Academy
                                </a>
                                <a href="about.php#mission-vision" class="crenshaw-drop-link">
                                    Mission &amp; Vision
                                </a>
                                <a href="about.php#philosophy" class="crenshaw-drop-link">
                                    Educational Philosophy
                                </a>
                                <a href="leadership.php" class="crenshaw-drop-link <?php echo ($current_page == 'leadership') ? 'active' : ''; ?>">
                                    Leadership
                                </a>
                            </div>
                        </li>

                        <!-- 3. Academics -->
                        <li class="crenshaw-menu-item has-dropdown <?php echo in_array($current_page, ['academics-overview', 'upper-school', 'dual-enrollment']) ? 'active' : ''; ?>">
                            <a href="academics-overview.php" class="crenshaw-nav-link">
                                Academics <i class="ri-arrow-down-s-line nav-caret"></i>
                            </a>
                            <div class="crenshaw-dropdown">
                                <a href="academics-overview.php" class="crenshaw-drop-link <?php echo ($current_page == 'academics-overview') ? 'active' : ''; ?>">
                                    Academic Overview
                                </a>
                                <a href="upper-school.php" class="crenshaw-drop-link <?php echo ($current_page == 'upper-school') ? 'active' : ''; ?>">
                                    Grades 9–12
                                </a>
                                <a href="academics-overview.php#curriculum" class="crenshaw-drop-link">
                                    Curriculum
                                </a>
                                <a href="academics-overview.php#stem-technology" class="crenshaw-drop-link">
                                    STEM &amp; Technology
                                </a>
                                <a href="dual-enrollment.php" class="crenshaw-drop-link <?php echo ($current_page == 'dual-enrollment') ? 'active' : ''; ?>">
                                    Early College &amp; Dual Enrollment
                                </a>
                            </div>
                        </li>

                        <!-- 4. Student Experience -->
                        <li class="crenshaw-menu-item has-dropdown <?php echo in_array($current_page, ['student-experience', 'clubs-activities']) ? 'active' : ''; ?>">
                            <a href="student-experience.php" class="crenshaw-nav-link">
                                Student Experience <i class="ri-arrow-down-s-line nav-caret"></i>
                            </a>
                            <div class="crenshaw-dropdown">
                                <a href="student-experience.php#leadership" class="crenshaw-drop-link">
                                    Leadership
                                </a>
                                <a href="student-experience.php#character-development" class="crenshaw-drop-link">
                                    Character Development
                                </a>
                                <a href="student-experience.php#clubs-activities" class="crenshaw-drop-link">
                                    Clubs &amp; Activities
                                </a>
                                <a href="student-experience.php#student-support" class="crenshaw-drop-link">
                                    Student Support
                                </a>
                            </div>
                        </li>

                        <!-- 5. Admissions -->
                        <li class="crenshaw-menu-item has-dropdown <?php echo in_array($current_page, ['how-to-apply', 'tuition-fees', 'scholarships', 'admissions-faq']) ? 'active' : ''; ?>">
                            <a href="how-to-apply.php" class="crenshaw-nav-link">
                                Admissions <i class="ri-arrow-down-s-line nav-caret"></i>
                            </a>
                            <div class="crenshaw-dropdown">
                                <a href="how-to-apply.php" class="crenshaw-drop-link <?php echo ($current_page == 'how-to-apply') ? 'active' : ''; ?>">
                                    How to Apply
                                </a>
                                <a href="how-to-apply.php#requirements" class="crenshaw-drop-link">
                                    Requirements
                                </a>
                                <a href="tuition-fees.php" class="crenshaw-drop-link <?php echo ($current_page == 'tuition-fees') ? 'active' : ''; ?>">
                                    Tuition &amp; Fees
                                </a>
                                <a href="scholarships.php" class="crenshaw-drop-link <?php echo ($current_page == 'scholarships') ? 'active' : ''; ?>">
                                    Scholarships &amp; Financial Assistance
                                </a>
                                <a href="admissions-faq.php" class="crenshaw-drop-link <?php echo ($current_page == 'admissions-faq') ? 'active' : ''; ?>">
                                    FAQs
                                </a>
                            </div>
                        </li>

                        <!-- 6. School Information -->
                        <li class="crenshaw-menu-item has-dropdown <?php echo in_array($current_page, ['school-information', 'calendar', 'ethics-policy', 'privacy-policy']) ? 'active' : ''; ?>">
                            <a href="school-information.php" class="crenshaw-nav-link">
                                School Information <i class="ri-arrow-down-s-line nav-caret"></i>
                            </a>
                            <div class="crenshaw-dropdown">
                                <a href="calendar.php" class="crenshaw-drop-link <?php echo ($current_page == 'calendar') ? 'active' : ''; ?>">
                                    Calendar
                                </a>
                                <a href="school-information.php#policies" class="crenshaw-drop-link">
                                    Policies
                                </a>
                                <a href="school-information.php#notices" class="crenshaw-drop-link">
                                    Notices
                                </a>
                                <a href="school-information.php#documents" class="crenshaw-drop-link">
                                    Frequently Requested Documents
                                </a>
                            </div>
                        </li>

                        <!-- 7. Contact -->
                        <li class="crenshaw-menu-item <?php echo ($current_page == 'contact') ? 'active' : ''; ?>">
                            <a href="contact.php" class="crenshaw-nav-link">Contact</a>
                        </li>
                    </ul>

                    <!-- Right CTA & Mobile Toggle -->
                    <div class="crenshaw-nav-actions">
                        <a href="how-to-apply.php" class="btn-crenshaw-tour" id="headerTourBtn">
                            <i class="ri-file-edit-line"></i>
                            <span>Apply Now</span>
                        </a>

                        <button type="button" class="crenshaw-mobile-toggle" id="mobileNavToggle" aria-label="Toggle navigation">
                            <i class="ri-menu-line"></i>
                        </button>
                    </div>
                </div>
            </div>
        </nav>
    </header>
