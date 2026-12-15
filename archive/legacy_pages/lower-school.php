<?php
$page_title = "Lower School (Grades K–5) | Mid Florida Scholars";
$page_description = "The Lower School at Mid Florida Scholars offers an accredited K-5 private elementary education in Orlando with intimate teacher ratios and visual conceptual learning.";
$current_page = "lower-school";
include_once __DIR__ . '/includes/header.php';
?>

<!-- Page Banner -->
<section class="page-banner-academic">
    <div class="container">
        <div class="page-tag">
            <i class="ri-shapes-line"></i> Kindergarten through Grade 5
        </div>
        <h1>Lower School: Joy in Discovery</h1>
        <p>
            The early elementary years shape how a child views learning for life. We nurture natural curiosity with visual models, phonics literacy, and dedicated mentorship.
        </p>
        <div class="breadcrumb-nav">
            <a href="index.php">Home</a>
            <i class="ri-arrow-right-s-line"></i>
            <a href="academics-overview.php">Academics</a>
            <i class="ri-arrow-right-s-line"></i>
            <strong style="color: var(--mfs-gold);">Lower School</strong>
        </div>
    </div>
</section>

<!-- Overview Grid -->
<section style="padding: 70px 0; background: #FFFFFF;">
    <div class="container">
        <div class="hero-grid" style="align-items: center;">
            <div>
                <span class="badge-pill badge-yellow" style="margin-bottom: 12px;">Nurturing Early Curiosity</span>
                <h2 style="font-size: 2.4rem; font-weight: 800; color: var(--ink); line-height: 1.2; margin-bottom: 18px;">
                    Where Young Learners <span class="text-brand">Build Confidence</span>
                </h2>
                <p style="font-size: 1.05rem; color: var(--ink-secondary); line-height: 1.6; margin-bottom: 16px;">
                    With our intimate teacher ratios and 1:1 supplementary mentoring, our educators know every single child's unique learning rhythm. No young learner gets lost in the back of a crowded room.
                </p>
                <p style="font-size: 1rem; color: var(--ink-muted); line-height: 1.6; margin-bottom: 24px;">
                    Students develop deep number sense, spatial geometry intuition, reading fluency, and hands-on scientific curiosity through visual models and story-based learning.
                </p>
                <button type="button" class="btn btn-primary open-trial-modal">
                    Book Free K–5 Trial Class <i class="ri-arrow-right-line"></i>
                </button>
            </div>
            <div>
                <div style="background: var(--bg-warm); border-radius: var(--radius-xl); padding: 14px; border: 1px solid var(--border); box-shadow: var(--shadow-md);">
                    <img src="https://images.unsplash.com/photo-1503676260728-1c00da094a0b?auto=format&fit=crop&w=1000&q=80" alt="Lower School students learning" style="border-radius: var(--radius-lg); width: 100%;">
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Curriculum Highlights (Elementary Core Pillars) -->
<section style="padding: 80px 0; background: var(--bg-gray);">
    <div class="container text-center">
        <span class="section-tag"><i class="ri-book-open-line"></i> Elementary Roadmap</span>
        <h2 class="section-title">Core Pillars of <span class="highlight">Lower School</span></h2>
        <p class="section-subtitle">
            Systematic foundational skills designed to transition young learners from concrete understanding to creative problem solving.
        </p>

        <div class="curriculum-card-grid text-left" style="margin-top: 48px;">
            <div class="curriculum-card">
                <div class="curriculum-icon-wrap"><i class="ri-book-read-line"></i></div>
                <h3 class="curriculum-card-title">Early Literacy &amp; Phonics</h3>
                <p class="curriculum-card-desc">Multisensory phonics, guided reading, vocabulary acquisition, and creative storytelling that build passionate, independent readers.</p>
                <div class="curriculum-topics-list">
                    <div class="curriculum-topic-item"><i class="ri-check-line"></i> Orton-Gillingham inspired phonics</div>
                    <div class="curriculum-topic-item"><i class="ri-check-line"></i> Vocabulary in rich story contexts</div>
                    <div class="curriculum-topic-item"><i class="ri-check-line"></i> Creative writing &amp; handwriting</div>
                </div>
            </div>

            <div class="curriculum-card blue-theme">
                <div class="curriculum-icon-wrap"><i class="ri-calculator-line"></i></div>
                <h3 class="curriculum-card-title">Conceptual Mathematics</h3>
                <p class="curriculum-card-desc">Concrete-Representational-Abstract (CRA) math methods: ten-frames, array multiplication, fraction bars, and structured visual problems that build intuitive mastery.</p>
                <div class="curriculum-topics-list">
                    <div class="curriculum-topic-item"><i class="ri-check-line"></i> Visual problem solving &amp; number lines</div>
                    <div class="curriculum-topic-item"><i class="ri-check-line"></i> Fact families &amp; mental math strategies</div>
                    <div class="curriculum-topic-item"><i class="ri-check-line"></i> 2D/3D geometry &amp; measurements</div>
                </div>
            </div>

            <div class="curriculum-card emerald-theme">
                <div class="curriculum-icon-wrap"><i class="ri-flask-line"></i></div>
                <h3 class="curriculum-card-title">Inquiry-Based Science</h3>
                <p class="curriculum-card-desc">Hands-on experimentation with plants, weather, simple machines, and basic ecosystem cycles to foster scientific observation.</p>
                <div class="curriculum-topics-list">
                    <div class="curriculum-topic-item"><i class="ri-check-line"></i> Scientific method through simple labs</div>
                    <div class="curriculum-topic-item"><i class="ri-check-line"></i> Life cycles, earth &amp; physical science</div>
                    <div class="curriculum-topic-item"><i class="ri-check-line"></i> Environmental curiosity &amp; nature study</div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Bottom CTA Banner -->
<?php include_once __DIR__ . '/includes/cta-tour.php'; ?>

<?php include_once __DIR__ . '/includes/footer.php'; ?>
