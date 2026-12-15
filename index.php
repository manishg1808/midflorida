<?php
$page_title = "Mid Florida Scholars Academy | Private Nonprofit Early College High School (Grades 9–12)";
$page_description = "Mid Florida Scholars Academy is a private nonprofit Early College High School for Grades 9–12 offering college-preparatory academics, STEM, dual enrollment, and character leadership.";
$current_page = "index";
include_once __DIR__ . '/includes/header.php';
?>

<!-- 1. Homepage Hero -->
<section class="nutri-hero-structure" id="heroInteractiveSection">
    <div class="hero-video-wrapper">
        <video class="hero-bg-video" id="heroCampusVideo" autoplay muted loop playsinline preload="auto" poster="https://images.unsplash.com/photo-1523240795612-9a054b0db644?auto=format&fit=crop&w=1600&q=80">
            <source src="assets/videos/crenshaw-hero.mp4" type="video/mp4">
        </video>
        <div class="hero-cinematic-overlay"></div>
    </div>

    <div class="hero-center-container">
        <div class="hero-center-pills" style="margin-bottom: 18px;">
            <span class="hero-chip"><i class="ri-government-line"></i> Private Nonprofit Early College High School</span>
            <span class="hero-chip"><i class="ri-graduation-cap-line"></i> Grades 9–12</span>
        </div>

        <h1 class="hero-center-title">
            Preparing Grades 9–12 Scholars for <br class="mobile-break">
            <span class="hero-rotating-wrapper" id="heroWordRotator" aria-live="polite">
                <span class="hero-rotating-word active" data-index="0">Early College</span>
                <span class="hero-rotating-word" data-index="1">STEM Innovation</span>
                <span class="hero-rotating-word" data-index="2">Ethical Leadership</span>
                <span class="hero-rotating-word" data-index="3">University Success</span>
            </span>
        </h1>

        <p class="hero-center-sub">
            Mid Florida Scholars Academy is a private nonprofit Early College High School serving Grades 9–12 through rigorous college-preparatory academics, STEM and technology integration, dual enrollment pathways, and dedicated student support.
        </p>

        <div class="hero-center-btns">
            <a href="how-to-apply.php" class="btn-hero-solid">
                <i class="ri-file-edit-line" style="margin-right: 8px;"></i> Apply for Admission
            </a>
            <a href="academics-overview.php" class="btn-hero-glass">
                <i class="ri-book-open-line" style="margin-right: 8px;"></i> Explore Academics
            </a>
        </div>

        <div class="hero-center-bottom-bar">
            <div class="hero-bottom-equation">
                <span class="eq-pill">Grades 9–12</span>
                <span class="eq-symbol">+</span>
                <span class="eq-pill">STEM &amp; Technology</span>
                <span class="eq-symbol">+</span>
                <span class="eq-pill">Early College</span>
                <span class="eq-symbol">=</span>
                <span class="eq-pill eq-gold">College &amp; Career Readiness</span>
            </div>
        </div>
    </div>
</section>

<!-- 2. Mission & Vision -->
<section class="mfsa-mv-section" id="mission-vision">
    <div class="container">
        <div class="mfsa-mv-header">
            <div>
                <span class="mfsa-eyebrow"><i class="ri-compass-3-line"></i> Mission &amp; Vision</span>
                <h2 class="mfsa-mv-title">Purpose &amp; Direction</h2>
            </div>
            <p class="mfsa-mv-sub">
                Every academic and student support decision at Mid Florida Scholars Academy centers on college readiness, STEM fluency, and character formation for Grades 9–12.
            </p>
        </div>

        <div class="mfsa-mv-grid">
            <div class="mfsa-mv-col">
                <div class="mfsa-mv-kicker"><i class="ri-compass-3-line"></i> 01 &mdash; Our Mission</div>
                <h3>Our Mission</h3>
                <p>
                    The mission of Mid Florida Scholars Academy is to prepare students for success in higher education, careers, and life by providing a rigorous Early College High School experience that integrates college preparatory academics, dual enrollment opportunities, STEM education, leadership development, innovation, and character formation within a supportive and inclusive learning community.
                </p>
            </div>

            <div class="mfsa-mv-col">
                <div class="mfsa-mv-kicker"><i class="ri-focus-3-line"></i> 02 &mdash; Our Vision</div>
                <h3>Our Vision</h3>
                <p>
                    Mid Florida Scholars Academy envisions becoming a premier private Early College High School recognized for academic excellence, innovation, student achievement, and the successful preparation of graduates who are equipped to lead, serve, and thrive in an increasingly global and technology-driven society.
                </p>
            </div>
        </div>
    </div>
</section>

<!-- 3. Key Features -->
<section style="padding: 85px 0; background: var(--bg-gray);" id="key-features">
    <div class="container text-center">
        <span class="section-tag blue"><i class="ri-star-line"></i> Key Features</span>
        <h2 class="section-title">The MFSA Early College <span class="highlight">Advantage</span></h2>
        <p class="section-subtitle">
            Designed specifically for Grades 9–12 students seeking academic challenge, college credit access, and individualized support.
        </p>

        <div class="methodology-grid text-left" style="grid-template-columns: repeat(4, 1fr); gap: 24px; margin-top: 44px;">
            <div class="method-card">
                <div class="method-icon"><i class="ri-graduation-cap-line"></i></div>
                <h3 class="method-title">Grades 9–12 Focus</h3>
                <p class="method-desc">A dedicated high school academic sequence built to prepare scholars from Grade 9 orientation through Grade 12 graduation.</p>
                <a href="upper-school.php" style="display: inline-block; margin-top: 12px; font-weight: 700; color: var(--accent-blue); font-size: 0.9rem;">Explore Grades 9–12 &rarr;</a>
            </div>

            <div class="method-card">
                <div class="method-icon" style="background: var(--accent-blue); color: #fff;"><i class="ri-government-line"></i></div>
                <h3 class="method-title">Early College &amp; Dual Enrollment</h3>
                <p class="method-desc">Qualified high school students earn transferable college credits alongside high school diploma requirements.</p>
                <a href="dual-enrollment.php" style="display: inline-block; margin-top: 12px; font-weight: 700; color: var(--accent-blue); font-size: 0.9rem;">Explore Early College &rarr;</a>
            </div>

            <div class="method-card">
                <div class="method-icon" style="background: var(--accent-emerald); color: #fff;"><i class="ri-cpu-line"></i></div>
                <h3 class="method-title">STEM &amp; Technology</h3>
                <p class="method-desc">Applied science, mathematics, computing, and modern technology skills woven across core coursework and labs.</p>
                <a href="academics-overview.php#stem-technology" style="display: inline-block; margin-top: 12px; font-weight: 700; color: var(--accent-blue); font-size: 0.9rem;">View STEM Program &rarr;</a>
            </div>

            <div class="method-card">
                <div class="method-icon" style="background: #9333EA; color: #fff;"><i class="ri-team-line"></i></div>
                <h3 class="method-title">Leadership &amp; Student Support</h3>
                <p class="method-desc">Character development, student clubs, and individualized academic advising to keep every scholar on track.</p>
                <a href="student-experience.php" style="display: inline-block; margin-top: 12px; font-weight: 700; color: var(--accent-blue); font-size: 0.9rem;">Student Experience &rarr;</a>
            </div>
        </div>
    </div>
</section>

<!-- 4. Admissions Call to Action -->
<?php
$cta_eyebrow = "Admissions Call to Action • Grades 9–12";
$cta_title = "Take the Next Step Toward <span class='highlight-gold'>Early College Success</span>";
$cta_desc = "Review admissions requirements, explore tuition and financial assistance options, or submit an admissions inquiry for Grades 9–12.";
$cta_primary_text = "How to Apply";
$cta_primary_url = "how-to-apply.php";
$cta_secondary_text = "Contact Admissions";
$cta_secondary_url = "contact.php";
include_once __DIR__ . '/includes/cta-tour.php';
?>

<?php include_once __DIR__ . '/includes/footer.php'; ?>
