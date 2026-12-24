<?php
$page_title = "Ethics, Student Safety & Reporting | Mid Florida Scholars Academy";
$page_description = "Ethics, Student Safety, and Reporting Page Content Framework for Mid Florida Scholars Academy (Grades 9–12).";
$current_page = "ethics-policy";
include_once __DIR__ . '/includes/header.php';
?>

<!-- Page Banner -->
<section class="page-banner-academic">
    <div class="container">
        <div class="page-tag">
            <i class="ri-scales-3-line"></i> School Information • Policies
        </div>
        <h1>Ethics, Student Safety, and Reporting</h1>
        <p>
            MFSA is committed to a school environment that respects the dignity, safety, and educational development of every student.
        </p>
        <div class="breadcrumb-nav">
            <a href="index.php">Home</a>
            <i class="ri-arrow-right-s-line"></i>
            <a href="school-information.php">School Information</a>
            <i class="ri-arrow-right-s-line"></i>
            <strong style="color: var(--mfs-gold);">Ethics &amp; Student Safety</strong>
        </div>
    </div>
</section>

<!-- Ethics, Student Safety & Reporting Content Framework -->
<section style="padding: 80px 0 96px; background: #FFFFFF;">
    <div class="container" style="max-width: 880px;">
        <!-- Framework Intro Notice -->
        <div class="gsap-reveal" style="border-left: 4px solid #C99238; background: #F8F9FB; padding: 22px 26px; border-radius: 0 10px 10px 0; margin-bottom: 44px;">
            <div style="font-size: 0.8rem; font-weight: 800; text-transform: uppercase; letter-spacing: 0.08em; color: #9A6917; margin-bottom: 6px;">
                <i class="ri-shield-check-line"></i> Content Framework
            </div>
            <p style="color: #1E1B38; line-height: 1.72; margin: 0; font-size: 0.98rem;">
                MFSA is committed to a school environment that respects the dignity, safety, and educational development of every student. The final page should reflect policies adopted by the Academy and applicable Florida requirements.
            </p>
        </div>

        <div class="gsap-stagger-group" style="border-top: 1px solid #1E1B38;">
            <!-- 1. Professional conduct -->
            <div class="gsap-stagger-item" style="padding: 28px 0; border-bottom: 1px solid var(--border);">
                <div class="mfsa-eyebrow"><i class="ri-user-star-line"></i> 01</div>
                <h2 style="font-size: 1.45rem; font-weight: 800; color: #1E1B38; margin-bottom: 10px;">Professional conduct</h2>
                <p style="color: var(--ink-secondary); line-height: 1.78; margin: 0;">
                    Employees and representatives are expected to act professionally, communicate honestly, maintain appropriate boundaries, protect confidential information, and treat students and families with respect.
                </p>
            </div>

            <!-- 2. Student safety and mandatory reporting -->
            <div class="gsap-stagger-item" style="padding: 28px 0; border-bottom: 1px solid var(--border);">
                <div class="mfsa-eyebrow"><i class="ri-heart-pulse-line"></i> 02</div>
                <h2 style="font-size: 1.45rem; font-weight: 800; color: #1E1B38; margin-bottom: 10px;">Student safety and mandatory reporting</h2>
                <p style="color: var(--ink-secondary); line-height: 1.78; margin-bottom: 18px;">
                    MFSA will maintain procedures for responding to concerns about student safety, suspected abuse or neglect, harassment, discrimination, and misconduct. Staff reporting responsibilities, designated school contacts, and external reporting instructions must be confirmed against current law and adopted school procedures before publication.
                </p>
                <div style="display: flex; flex-direction: column; gap: 8px; font-size: 0.96rem; color: var(--ink-secondary); background: #F8F9FB; padding: 18px 22px; border-radius: 10px; border: 1px solid var(--border);">
                    <div><strong style="color: #1E1B38;">Designated school safety contact:</strong> [NAME / TITLE]</div>
                    <div><strong style="color: #1E1B38;">School reporting phone:</strong> [OFFICIAL PHONE]</div>
                    <div><strong style="color: #1E1B38;">External reporting resources:</strong> [INSERT VERIFIED CURRENT OFFICIAL RESOURCES]</div>
                </div>
            </div>

            <!-- 3. Complaints and concerns -->
            <div class="gsap-stagger-item" style="padding: 28px 0; border-bottom: 1px solid var(--border);">
                <div class="mfsa-eyebrow"><i class="ri-feedback-line"></i> 03</div>
                <h2 style="font-size: 1.45rem; font-weight: 800; color: #1E1B38; margin-bottom: 10px;">Complaints and concerns</h2>
                <p style="color: var(--ink-secondary); line-height: 1.78; margin-bottom: 18px;">
                    Parents, students, and community members may submit concerns through the school's designated complaint process. The final policy should identify how to submit a concern, who receives it, expected response steps, escalation procedures, and any applicable timelines.
                </p>
                <div style="display: flex; flex-direction: column; gap: 8px; font-size: 0.96rem; color: var(--ink-secondary); background: #F8F9FB; padding: 18px 22px; border-radius: 10px; border: 1px solid var(--border);">
                    <div><strong style="color: #1E1B38;">Complaint contact:</strong> TBD</div>
                    <div><strong style="color: #1E1B38;">Complaint email:</strong> TBD</div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Bottom Admissions CTA -->
<?php include_once __DIR__ . '/includes/cta-tour.php'; ?>

<?php include_once __DIR__ . '/includes/footer.php'; ?>
