<?php
$page_title = "Mid Florida Scholars Academy | Private Nonprofit Early College High School (Grades 9–12)";
$page_description = "Mid Florida Scholars Academy is a private nonprofit Early College High School serving Grades 9–12. MFSA is committed to preparing students for higher education, careers, and life through college preparatory academics, STEM education, technology, leadership development, innovation, and character formation.";
$current_page = "index";
include_once __DIR__ . '/includes/header.php';
?>

<!-- 1. Cinematic Centered Hero Section -->
<section class="nutri-hero-structure" id="heroInteractiveSection">
    <div class="hero-video-wrapper">
        <video class="hero-bg-video" id="heroCampusVideo" autoplay muted loop playsinline preload="auto" poster="https://images.unsplash.com/photo-1523240795612-9a054b0db644?auto=format&fit=crop&w=1600&q=80">
            <source src="assets/videos/crenshaw-hero.mp4" type="video/mp4">
        </video>
        <div class="hero-cinematic-overlay"></div>
    </div>

    <div class="hero-center-container">
        <h1 class="hero-center-title">
            At MFSA, Students Explore <br class="mobile-break">
            <span class="hero-rotating-wrapper" id="heroWordRotator" aria-live="polite">
                <span class="hero-rotating-word active" data-index="0">College Pathways</span>
                <span class="hero-rotating-word" data-index="1">STEM &amp; Technology</span>
                <span class="hero-rotating-word" data-index="2">Leadership</span>
                <span class="hero-rotating-word" data-index="3">Career Options</span>
                <span class="hero-rotating-word" data-index="4">Community Service</span>
            </span>
        </h1>

        <p class="hero-center-sub">
            Mid Florida Scholars Academy is a private nonprofit Early College High School for Grades 9–12. Students build academic skills, explore technology, and prepare for college and careers.
        </p>

        <div class="hero-center-pills">
            <span class="hero-chip"><i class="ri-government-line"></i> Private Nonprofit • IRS 501(c)(3)</span>
            <span class="hero-chip"><i class="ri-graduation-cap-line"></i> Grades 9–12 Early College</span>
            <span class="hero-chip"><i class="ri-cpu-line"></i> STEM &amp; Technology Focus</span>
        </div>

        <div class="hero-center-btns">
            <a href="how-to-apply.php#packet-form" class="btn-hero-solid">
                <i class="ri-file-edit-line" style="margin-right: 8px;"></i> Request Admissions Information
            </a>
            <a href="academics-overview.php" class="btn-hero-glass">
                <i class="ri-book-open-line" style="margin-right: 8px;"></i> Explore Academic Programs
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
                <span class="eq-pill eq-gold">Higher Education &amp; Career Readiness</span>
            </div>
        </div>
    </div>
</section>

<!-- 2. Section: Mission, Vision & Student Experience Highlights -->
<section class="section-academy-community bg-grid-math" id="mission-vision">
    <div class="container">
        <div class="community-header">
            <h2 class="academy-heading">Our Mission &amp; Vision</h2>
            <p class="academy-subheading">
                We want students to think critically, communicate clearly, and approach new opportunities with curiosity and confidence.
            </p>
        </div>

        <div class="community-cards-grid-academy">
            <!-- Wide Mint Card: Our Mission -->
            <div class="community-card-wide">
                <div class="community-card-wide-left">
                    <div>
                        <span class="story-card-tag" style="background: rgba(255,255,255,0.85); padding: 4px 10px; border-radius: 4px; font-weight: 700; color: var(--mfs-navy);">OUR MISSION</span>
                        <h3 class="story-card-title" style="margin-top: 10px;">Preparing Students for College, Careers, and Life</h3>
                        <p class="story-card-text">
                            Our mission brings together college preparatory academics, STEM, leadership, and character development in a supportive and inclusive learning community.
                        </p>
                    </div>
                    <a href="about.php#mission-vision" class="story-card-link">Read Mission &amp; Vision &rarr;</a>
                </div>
                <div class="card-v-img">
                    <img src="https://images.unsplash.com/photo-1523240795612-9a054b0db644?auto=format&fit=crop&w=600&q=80" alt="High school scholars collaborating">
                </div>
            </div>

            <!-- Card 2: Peach -->
            <div class="community-card-vertical" style="background-color: #F8EFE4;">
                <div class="card-v-img">
                    <span class="card-v-tag">OUR VISION</span>
                    <img src="https://images.unsplash.com/photo-1577896851231-70ef18881754?auto=format&fit=crop&w=500&q=80" alt="Academic excellence and leadership">
                </div>
                <div class="card-v-body">
                    Graduates who are ready to lead, serve, and thrive in a changing world
                </div>
            </div>

            <!-- Card 3: Yellow -->
            <div class="community-card-vertical" style="background-color: #FAF4E1;">
                <div class="card-v-img">
                    <span class="card-v-tag">GRADES 9–12</span>
                    <img src="https://images.unsplash.com/photo-1524178232363-1fb2b075b655?auto=format&fit=crop&w=500&q=80" alt="High school classroom">
                </div>
                <div class="card-v-body">
                    From building study habits in Grade 9 to making plans after graduation in Grade 12
                </div>
            </div>

            <!-- Card 4: Sky Blue -->
            <div class="community-card-vertical" style="background-color: #E8F2FA;">
                <div class="card-v-img">
                    <span class="card-v-tag">STEM &amp; TECH</span>
                    <img src="https://images.unsplash.com/photo-1581092160607-ee22621dd758?auto=format&fit=crop&w=500&q=80" alt="STEM and technology education">
                </div>
                <div class="card-v-body">
                    Planned topics include programming, responsible AI use, and engineering design
                </div>
            </div>

            <!-- Card 5: Pink -->
            <div class="community-card-vertical" style="background-color: #F8EAEF;">
                <div class="card-v-img">
                    <span class="card-v-tag">EARLY COLLEGE</span>
                    <img src="https://images.unsplash.com/photo-1523050854058-8df90110c9f1?auto=format&fit=crop&w=500&q=80" alt="College readiness">
                </div>
                <div class="card-v-body">
                    Dual enrollment depends on college agreements and student eligibility
                </div>
            </div>
        </div>

        <div style="text-align: center; margin-top: 36px;">
            <a href="about.php" class="btn btn-primary btn-lg">
                About Mid Florida Scholars Academy <i class="ri-arrow-right-line"></i>
            </a>
        </div>
    </div>
</section>

<!-- 3. Section: Educational Philosophy & Core Pillars -->
<section class="section-tutor-expert bg-grid-math">
    <div class="container">
        <div class="community-header">
            <h2 class="academy-heading">Active Learning, Independent Thinking<br>&amp; Practical Application</h2>
            <p class="academy-subheading">
                Students take an active role in learning. They ask questions, apply ideas to practical problems, and consider how their decisions affect others.
            </p>
        </div>

        <div class="tutor-stage-wrap">
            <div class="tutor-flank-tile tutor-flank-left">
                <img src="https://images.unsplash.com/photo-1522202176988-66273c2fd55f?auto=format&fit=crop&w=400&q=80" alt="Students collaborating">
            </div>

            <div class="tutor-main-frame">
                <img src="https://images.unsplash.com/photo-1503676260728-1c00da094a0b?auto=format&fit=crop&w=1000&q=80" alt="High school classroom engagement">
            </div>

            <div class="tutor-flank-tile tutor-flank-right">
                <img src="https://images.unsplash.com/photo-1529156069898-49953e39b3ac?auto=format&fit=crop&w=400&q=80" alt="High school peers">
            </div>
        </div>

        <div style="text-align: center; margin-bottom: 40px;">
            <a href="student-experience.php#leadership" class="btn btn-outline btn-lg">
                Explore Student Life <i class="ri-arrow-right-line"></i>
            </a>
        </div>

        <div class="tutor-three-pills-bar">
            <div class="tutor-pill-card pill-yellow">
                <div class="tutor-pill-badge-top badge-yellow-top">
                    <i class="ri-book-open-line"></i>
                </div>
                <div class="pill-card-title">ACADEMIC EXCELLENCE</div>
                <p class="pill-card-desc">
                    We encourage students to ask questions, work consistently, and set high academic goals.
                </p>
            </div>

            <div class="tutor-pill-card pill-lavender">
                <div class="tutor-pill-badge-top badge-purple-top">
                    <i class="ri-scales-3-line"></i>
                </div>
                <div class="pill-card-title">INTEGRITY &amp; LEADERSHIP</div>
                <p class="pill-card-desc">
                    Students practice teamwork and accountability through shared projects and classroom responsibilities.
                </p>
            </div>

            <div class="tutor-pill-card pill-sky">
                <div class="tutor-pill-badge-top badge-blue-top">
                    <i class="ri-cpu-line"></i>
                </div>
                <div class="pill-card-title">INNOVATION &amp; LIFELONG LEARNING</div>
                <p class="pill-card-desc">
                    We encourage students to try new ideas, use technology thoughtfully, and keep learning beyond graduation.
                </p>
            </div>
        </div>
    </div>
</section>

<!-- 4. Section: Grades 9–12 Pathway Explorer -->
<section class="section-personalized-journey bg-grid-math">
    <div class="container">
        <div class="community-header">
            <h2 class="academy-heading">Structured Four-Year Progression<br>for Grades 9–12</h2>
            <p class="academy-subheading">
                Students build study habits in Grade 9, explore careers in Grade 10, consider college-level opportunities in Grade 11, and finalize their plans in Grade 12.
            </p>
        </div>

        <div class="journey-grid">
            <div class="journey-left-portraits">
                <div class="student-circles-grid">
                    <div class="student-circle-cell bg-amber">
                        <img src="https://images.unsplash.com/photo-1544717302-de2939b7ef71?auto=format&fit=crop&w=300&q=80" alt="High school student">
                    </div>
                    <div class="student-circle-cell bg-cyan">
                        <img src="https://images.unsplash.com/photo-1534528741775-53994a69daeb?auto=format&fit=crop&w=300&q=80" alt="High school scholar">
                    </div>
                    <div class="student-circle-cell bg-pink">
                        <img src="https://images.unsplash.com/photo-1517841905240-472988babdf9?auto=format&fit=crop&w=300&q=80" alt="Student studying">
                    </div>
                    <div class="student-circle-cell bg-green">
                        <img src="https://images.unsplash.com/photo-1539571696357-5a69c17a67c6?auto=format&fit=crop&w=300&q=80" alt="High school student smiling">
                    </div>
                </div>

                <div class="journey-callout-box" style="display: flex; justify-content: space-between; align-items: center;">
                    <div>Students can plan for college, technical training, employment, or entrepreneurship.</div>
                    <div style="font-size: 1.8rem; color: #E57373; margin-left: 14px;"><i class="ri-bar-chart-fill"></i></div>
                </div>
            </div>

            <div>
                <div style="background: #FFE0B2; border-radius: 14px; padding: 20px 24px; display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
                    <div style="font-size: 1.05rem; font-weight: 800; color: #0D0D0D;">College Preparatory Academics and Early College Pathways</div>
                    <div style="font-size: 1.6rem; color: #FFBA07;"><i class="ri-star-fill"></i></div>
                </div>

                <div class="journey-right-screen">
                    <div class="screen-goals-title">Core Focus Areas</div>

                    <div class="goals-selector-grid">
                        <div class="goal-option-btn active" data-goal="school">
                            <span class="goal-option-icon goal-icon-1"><i class="ri-graduation-cap-line"></i></span>
                            <span class="goal-option-label">CORE ACADEMICS</span>
                        </div>

                        <div class="goal-option-btn" data-goal="stem">
                            <span class="goal-option-icon goal-icon-2"><i class="ri-cpu-line"></i></span>
                            <span class="goal-option-label">STEM &amp; TECHNOLOGY</span>
                        </div>

                        <div class="goal-option-btn" data-goal="early-college">
                            <span class="goal-option-icon goal-icon-3"><i class="ri-government-line"></i></span>
                            <span class="goal-option-label">EARLY COLLEGE</span>
                        </div>

                        <div class="goal-option-btn" data-goal="leadership">
                            <span class="goal-option-icon goal-icon-4"><i class="ri-team-line"></i></span>
                            <span class="goal-option-label">LEADERSHIP &amp; SERVICE</span>
                        </div>
                    </div>

                    <div style="font-size: 0.85rem; color: #94A3B8; margin-bottom: 10px; font-weight: 700; text-transform: uppercase;">
                        High School Grade Levels:
                    </div>

                    <div class="grade-chips-scroller">
                        <span class="grade-chip active">Grade 9</span>
                        <span class="grade-chip">Grade 10</span>
                        <span class="grade-chip">Grade 11</span>
                        <span class="grade-chip">Grade 12</span>
                    </div>
                </div>
            </div>
        </div>

        <div style="text-align: center; margin-top: 36px;">
            <a href="academics-overview.php#grades-9-12" class="academy-inter-cta-btn" style="display: inline-block; text-decoration: none;">
                Explore Grades 9–12
            </a>
        </div>
    </div>
</section>

<!-- 5. Section: All Academic Pathways Include (4x2 Architectural Grid) -->
<section class="section-all-plans-include">
    <div class="container">
        <div class="plans-guarantee-row">
            <div class="guarantee-chip-card">
                <div class="chip-icon-wrap" style="color: #00B4D8; background: #E0F7FA;">
                    <i class="ri-book-open-line"></i>
                </div>
                <span class="chip-text">Core College-Prep Curriculum</span>
            </div>

            <div class="guarantee-chip-card">
                <div class="chip-icon-wrap" style="color: #F97316; background: #FFEDD5;">
                    <i class="ri-cpu-line"></i>
                </div>
                <span class="chip-text">STEM, AI &amp; Digital Literacy</span>
            </div>

            <div class="guarantee-chip-card">
                <div class="chip-icon-wrap" style="color: #EC4899; background: #FCE7F3;">
                    <i class="ri-team-line"></i>
                </div>
                <span class="chip-text">Leadership &amp; Student Support</span>
            </div>
        </div>

        <div class="plans-include-heading-box">
            <h2 class="plans-include-title">Academic Subjects &amp; Readiness Skills</h2>
        </div>

        <div class="plans-include-grid">
            <div class="plan-feature-tile">
                <div class="math-symbol-icon" style="color: #FFBA07;">
                    <i class="ri-quill-pen-line"></i>
                </div>
                <h3 class="tile-feature-title">ELA &amp; Communication</h3>
            </div>

            <div class="plan-feature-tile">
                <div class="math-symbol-icon" style="color: #F97316;">
                    <i class="ri-functions"></i>
                </div>
                <h3 class="tile-feature-title">Mathematics</h3>
            </div>

            <div class="plan-feature-tile">
                <div class="math-symbol-icon" style="color: #A855F7;">
                    <i class="ri-flask-line"></i>
                </div>
                <h3 class="tile-feature-title">Science</h3>
            </div>

            <div class="plan-feature-tile">
                <div class="math-symbol-icon" style="color: #10B981;">
                    <i class="ri-government-line"></i>
                </div>
                <h3 class="tile-feature-title">Social Studies</h3>
            </div>

            <div class="plan-feature-tile">
                <div class="math-symbol-icon" style="color: #00B4D8;">
                    <i class="ri-code-s-slash-line"></i>
                </div>
                <h3 class="tile-feature-title">World Languages</h3>
            </div>

            <div class="plan-feature-tile">
                <div class="math-symbol-icon" style="color: #FF9800;">
                    <i class="ri-shield-check-line"></i>
                </div>
                <h3 class="tile-feature-title">Digital Literacy</h3>
            </div>

            <div class="plan-feature-tile">
                <div class="math-symbol-icon" style="color: #00C48C;">
                    <i class="ri-lightbulb-line"></i>
                </div>
                <h3 class="tile-feature-title">Business &amp; Innovation</h3>
            </div>

            <div class="plan-feature-tile">
                <div class="math-symbol-icon" style="color: #EF4444;">
                    <i class="ri-compass-3-line"></i>
                </div>
                <h3 class="tile-feature-title">Goal Setting</h3>
            </div>
        </div>

        <div class="plans-include-cta-wrap">
            <a href="academics-overview.php#early-college" class="btn-academy-gold" style="padding: 15px 44px; font-size: 1.1rem; display: inline-block; text-decoration: none;">
                Learn About Early College
            </a>
        </div>
    </div>
</section>

<!-- 6. Split Sticky Scroll Section: Admissions Journey Overview -->
<section class="academy-sticky-features-section" id="howItWorksSteps">
    <div class="sticky-pay-left-col">
        <div class="sticky-pay-content">
            <h2 class="sticky-pay-headline">
                Grades 9–12 Admissions.<br>Clear &amp; Guided.
            </h2>
            <p class="sticky-pay-sub">
                Families can request an admissions packet to learn about grade placement, program availability, tuition, and enrollment requirements.
            </p>
            <a href="how-to-apply.php#packet-form" class="btn-academy-pill-gold" style="text-decoration: none;">
                <i class="ri-file-edit-line"></i> Request an Admissions Packet
            </a>
        </div>
    </div>

    <div class="sticky-pay-right-col">
        <div class="pay-step-card step-yellow">
            <div class="step-card-inner">
                <div class="step-card-text">
                    <h3 class="step-card-title">1. Submit an inquiry</h3>
                    <p class="step-card-desc">
                        A parent or guardian contacts MFSA to request admissions information for Grades 9–12.
                    </p>
                </div>
                <div class="step-card-icon-wrap">
                    <i class="ri-mail-send-line" style="font-size: 1.8rem; color: #000;"></i>
                </div>
            </div>
        </div>

        <div class="pay-step-card step-orange">
            <div class="step-card-inner">
                <div class="step-card-text">
                    <h3 class="step-card-title">2. Speak with admissions</h3>
                    <p class="step-card-desc">
                        Discuss grade placement, program availability, school expectations, tuition, and required documents.
                    </p>
                </div>
                <div class="step-card-icon-wrap">
                    <i class="ri-customer-service-2-line" style="font-size: 1.8rem; color: #000;"></i>
                </div>
            </div>
        </div>

        <div class="pay-step-card step-magenta">
            <div class="step-card-inner">
                <div class="step-card-text">
                    <h3 class="step-card-title">3. Application &amp; review</h3>
                    <p class="step-card-desc">
                        Submit the application and requested records. MFSA reviews them under its admissions policies.
                    </p>
                </div>
                <div class="step-card-icon-wrap">
                    <i class="ri-file-edit-line" style="font-size: 1.8rem; color: #fff;"></i>
                </div>
            </div>
        </div>

        <div class="pay-step-card step-green">
            <div class="step-card-inner">
                <div class="step-card-text">
                    <h3 class="step-card-title">4. Decision &amp; enrollment</h3>
                    <p class="step-card-desc">
                        MFSA shares its decision and next steps. Accepted students complete forms, agreements, payments, and orientation.
                    </p>
                </div>
                <div class="step-card-icon-wrap">
                    <i class="ri-graduation-cap-line" style="font-size: 1.8rem; color: #fff;"></i>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- 7. Frequently Asked Questions -->
<section class="section-doubts-faq">
    <div class="container">
        <div class="community-header">
            <h2 class="academy-heading">Frequently Asked Questions</h2>
        </div>

        <div class="faq-academy-list">
            <div class="faq-academy-item active">
                <div class="faq-academy-header">
                    <span class="faq-academy-question">What grades does MFSA serve?</span>
                    <span class="faq-academy-icon"><i class="ri-add-line"></i></span>
                </div>
                <div class="faq-academy-body">
                    MFSA is designed to serve students in Grades 9–12.
                </div>
            </div>

            <div class="faq-academy-item">
                <div class="faq-academy-header">
                    <span class="faq-academy-question">Is MFSA a nonprofit school?</span>
                    <span class="faq-academy-icon"><i class="ri-add-line"></i></span>
                </div>
                <div class="faq-academy-body">
                    Yes. MFSA is organized as a nonprofit educational institution. Additional organizational details may be provided upon request.
                </div>
            </div>

            <div class="faq-academy-item">
                <div class="faq-academy-header">
                    <span class="faq-academy-question">What is an Early College High School?</span>
                    <span class="faq-academy-icon"><i class="ri-add-line"></i></span>
                </div>
                <div class="faq-academy-body">
                    An Early College approach emphasizes college preparation and may include opportunities for eligible high school students to take college courses. Any dual enrollment opportunity depends on formal college partnerships and eligibility requirements.
                </div>
            </div>

            <div class="faq-academy-item">
                <div class="faq-academy-header">
                    <span class="faq-academy-question">Does enrollment guarantee dual enrollment or college credit?</span>
                    <span class="faq-academy-icon"><i class="ri-add-line"></i></span>
                </div>
                <div class="faq-academy-body">
                    No. Dual enrollment participation depends on college partner availability, admission criteria, prerequisites, and the college's policies. College credit is determined by the college.
                </div>
            </div>

            <div class="faq-academy-item">
                <div class="faq-academy-header">
                    <span class="faq-academy-question">Where is the school located and how can I contact admissions?</span>
                    <span class="faq-academy-icon"><i class="ri-add-line"></i></span>
                </div>
                <div class="faq-academy-body">
                    4307 Vineland Road, Suite H-12, Orlando, FL 32811 &bull; Phone: 407-533-9672 &bull; Email: info@midfloridascholarsacademy.org.
                </div>
            </div>
        </div>

        <div style="text-align: center; margin-top: 32px;">
            <a href="how-to-apply.php#admissions-faq" style="font-weight: 800; color: #0D0D0D; text-decoration: underline; font-size: 1.05rem;">
                See All Admissions FAQs
            </a>
        </div>
    </div>
</section>

<!-- 8. Dark Institutional Section: Nonprofit Commitment & Student Experience -->
<section class="section-global-movement">
    <div class="container">
        <div style="display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 16px; margin-bottom: 40px;">
            <div style="aspect-ratio: 16/10; border-radius: 10px; overflow: hidden;">
                <img src="https://images.unsplash.com/photo-1577896851231-70ef18881754?auto=format&fit=crop&w=600&q=80" alt="High school students collaborating">
            </div>
            <div style="aspect-ratio: 16/10; border-radius: 10px; overflow: hidden;">
                <img src="https://images.unsplash.com/photo-1581092160607-ee22621dd758?auto=format&fit=crop&w=600&q=80" alt="STEM and technology learning">
            </div>
            <div style="aspect-ratio: 16/10; border-radius: 10px; overflow: hidden;">
                <img src="https://images.unsplash.com/photo-1523580846011-d3a5bc25702b?auto=format&fit=crop&w=600&q=80" alt="Student achievement and graduation readiness">
            </div>
        </div>

        <div class="movement-grid">
            <div>
                <h2 class="movement-heading">About Mid Florida Scholars Academy</h2>
                <p class="movement-text">
                    MFSA is a private nonprofit high school serving students in Grades 9–12 in Orlando, Florida. Its Early College approach connects high school learning with preparation for further study and careers.
                </p>
                <p class="movement-text" style="font-weight: 700; color: #FFFFFF;">
                    Our educational philosophy emphasizes independent thinking, practical application, ethical decision-making, and continuous improvement.
                </p>
                <a href="school-information.php#calendar" class="movement-cta-block">
                    <span>View School Calendar &amp; Policies</span>
                    <span>&rarr;</span>
                </a>
            </div>

            <div class="movement-right-founder">
                <div class="founder-video-preview">
                    <img src="https://images.unsplash.com/photo-1524178232363-1fb2b075b655?auto=format&fit=crop&w=700&q=80" alt="Mid Florida Scholars Academy high school learning environment">
                </div>
                <div class="founder-info-box">
                    <div class="founder-name">MID FLORIDA SCHOLARS ACADEMY</div>
                    <ul class="founder-bullets">
                        <li>Grades 9–12 High School</li>
                        <li>IRS 501(c)(3) Nonprofit</li>
                        <li>STEM &amp; Early College Focus</li>
                        <li>Orlando, Florida</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- 9. Bottom Admissions Call to Action -->
<?php
$cta_eyebrow = "Admissions & Inquiries • Grades 9–12";
$cta_title = "Ready to Learn More About <span class='highlight-gold'>Mid Florida Scholars Academy</span>?";
$cta_desc = "Contact MFSA to ask about academic programs, enrollment opportunities, or the documents your family may need to apply.";
$cta_primary_text = "Request Admissions Information";
$cta_primary_url = "how-to-apply.php#packet-form";
$cta_secondary_text = "Contact the Academy";
$cta_secondary_url = "contact.php";
include_once __DIR__ . '/includes/cta-tour.php';
?>

<?php include_once __DIR__ . '/includes/footer.php'; ?>
