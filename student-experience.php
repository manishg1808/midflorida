<?php
$page_title = "Student Experience | Mid Florida Scholars Academy (Grades 9–12)";
$page_description = "Student experience at Mid Florida Scholars Academy: learning beyond the classroom, leadership and character development, clubs and student activities, athletics and wellness, and student support.";
$current_page = "student-experience";
include_once __DIR__ . '/includes/header.php';
?>

<!-- Page Banner -->
<section class="page-banner-academic">
    <div class="container">
        <div class="page-tag">
            <i class="ri-team-line"></i> Grades 9–12 Student Life
        </div>
        <h1>Student Experience</h1>
        <p>
            Opportunities to develop leadership, teamwork, creativity, responsibility, and a sense of community beyond the classroom.
        </p>
        <div class="breadcrumb-nav">
            <a href="index.php">Home</a>
            <i class="ri-arrow-right-s-line"></i>
            <strong style="color: var(--mfs-gold);">Student Experience</strong>
        </div>
    </div>
</section>

<!-- 1. Learning Beyond the Classroom -->
<section style="padding: 80px 0; background: #FFFFFF;" id="overview">
    <div class="container">
        <div class="hero-grid" style="align-items: center;">
            <div>
                <span class="mfsa-eyebrow"><i class="ri-compass-3-line"></i> Student Experience</span>
                <h2 style="font-size: 2.3rem; font-weight: 900; color: var(--ink); line-height: 1.2; margin-bottom: 18px;">
                    Learning Beyond the Classroom
                </h2>
                <p style="font-size: 1.05rem; color: var(--ink-secondary); line-height: 1.78; margin: 0;">
                    MFSA believes that a meaningful high school experience includes opportunities to develop leadership, teamwork, creativity, responsibility, and a sense of community. Student activities will be developed in accordance with school resources, student interest, staffing, and applicable requirements.
                </p>
            </div>
            <div>
                <div style="border-radius: 14px; overflow: hidden; border: 1px solid var(--border); aspect-ratio: 16 / 10;">
                    <img src="https://images.unsplash.com/photo-1529156069898-49953e39b3ac?auto=format&fit=crop&w=1000&q=80" alt="High school students collaborating" style="width: 100%; height: 100%; object-fit: cover; display: block;">
                </div>
            </div>
        </div>
    </div>
</section>

<!-- 2 & 3. Leadership & Character + Clubs & Activities (Alternating Photo Editorial Band) -->
<section class="mfsa-story-band">
    <div class="container">
        <div class="mfsa-story-stack">
            <!-- Row 1: Leadership and character development -->
            <div class="mfsa-story-row" id="leadership">
                <span id="character-development" style="display:none;"></span>
                <div class="mfsa-story-media">
                    <img src="https://images.unsplash.com/photo-1522202176988-66273c2fd55f?auto=format&fit=crop&w=1000&q=80" alt="Students collaborating on leadership and service projects">
                </div>
                <div class="mfsa-story-body">
                    <span class="mfsa-eyebrow"><i class="ri-scales-3-line"></i> 01 &mdash; Character &amp; Leadership</span>
                    <h3>Leadership and character development</h3>
                    <p>
                        Students will be encouraged to practice leadership through collaborative projects, classroom responsibilities, service-oriented activities, and opportunities to contribute ideas. MFSA emphasizes integrity, respect, accountability, perseverance, and responsible decision-making.
                    </p>
                </div>
            </div>

            <!-- Row 2: Clubs and student activities -->
            <div class="mfsa-story-row is-reversed" id="clubs-activities">
                <div class="mfsa-story-media">
                    <img src="https://images.unsplash.com/photo-1581092160607-ee22621dd758?auto=format&fit=crop&w=1000&q=80" alt="Students engaged in STEM, robotics, and coding activities">
                </div>
                <div class="mfsa-story-body">
                    <span class="mfsa-eyebrow"><i class="ri-robot-line"></i> 02 &mdash; Co-Curricular Enrichment</span>
                    <h3>Clubs and student activities</h3>
                    <p>
                        The Academy may develop student clubs and enrichment activities in areas such as STEM, robotics, coding, entrepreneurship, reading, public speaking, arts, and community service. Specific clubs, meeting schedules, and participation requirements will be announced when confirmed.
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- 4 & 5. Athletics & Wellness + Student Support (Photo Pair) -->
<section class="mfsa-photo-pair-section">
    <div class="container">
        <div class="mfsa-photo-pair">
            <!-- Athletics and wellness -->
            <div class="mfsa-photo-card" id="athletics-wellness">
                <div class="mfsa-photo-card-img">
                    <img src="https://images.unsplash.com/photo-1571019613454-1cb2f99b2d8b?auto=format&fit=crop&w=1000&q=80" alt="Students participating in athletics and physical wellness">
                </div>
                <div class="mfsa-photo-card-body">
                    <span class="mfsa-eyebrow"><i class="ri-heart-pulse-line"></i> 03 &mdash; Health &amp; Wellness</span>
                    <h3>Athletics and wellness</h3>
                    <p>
                        MFSA recognizes the importance of physical wellness, healthy habits, and positive social development. Any athletic teams, physical education offerings, or organized sports will be listed here once confirmed.
                    </p>
                </div>
            </div>

            <!-- Student support -->
            <div class="mfsa-photo-card" id="student-support">
                <div class="mfsa-photo-card-img">
                    <img src="https://images.unsplash.com/photo-1523240795612-9a054b0db644?auto=format&fit=crop&w=1000&q=80" alt="High school student advising and support">
                </div>
                <div class="mfsa-photo-card-body">
                    <span class="mfsa-eyebrow"><i class="ri-mental-health-line"></i> 04 &mdash; Guidance &amp; Advising</span>
                    <h3>Student support</h3>
                    <p>
                        MFSA aims to provide a respectful learning environment in which students are encouraged to seek guidance, communicate concerns, and take responsibility for their academic progress. Details about academic advising, counseling referrals, student accommodations, and support services will be provided in the student handbook and applicable school policies.
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Bottom Admissions CTA -->
<?php include_once __DIR__ . '/includes/cta-tour.php'; ?>

<?php include_once __DIR__ . '/includes/footer.php'; ?>
