<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$page_title = "Contact MFSA | Mid Florida Scholars Academy (Grades 9–12)";
$page_description = "Contact Mid Florida Scholars Academy for admissions, academic programs, school policies, or enrollment opportunities. 4307 Vineland Road, Suite H-12, Orlando, FL 32811 | 407-533-9672.";
$current_page = "contact";

$flash_success = $_SESSION['contact_success'] ?? '';
$flash_error = $_SESSION['contact_error'] ?? '';
$old_input = $_SESSION['contact_old'] ?? [];
unset($_SESSION['contact_success'], $_SESSION['contact_error'], $_SESSION['contact_old']);

include_once __DIR__ . '/includes/header.php';
?>

<!-- Page Banner -->
<section class="page-banner-academic">
    <div class="container">
        <div class="page-tag">
            <i class="ri-customer-service-2-line"></i> Grades 9–12 Early College High School
        </div>
        <h1>Contact Mid Florida Scholars Academy</h1>
        <p>
            We welcome questions from parents, prospective students, and community members regarding admissions, academic programs, school policies, or upcoming enrollment opportunities.
        </p>
        <div class="breadcrumb-nav">
            <a href="index.php">Home</a>
            <i class="ri-arrow-right-s-line"></i>
            <strong style="color: var(--mfs-gold);">Contact</strong>
        </div>
    </div>
</section>

<!-- Contact Directory & Form Split -->
<section style="padding: 84px 0; background: #FFFFFF;" id="mapSection">
    <div class="container">
        <div style="display: grid; grid-template-columns: 0.88fr 1.12fr; gap: 56px; align-items: flex-start;">
            <!-- Left: Official MFSA Directory -->
            <div class="gsap-reveal">
                <span class="mfsa-eyebrow"><i class="ri-building-2-line"></i> Contact MFSA</span>
                <h2 style="font-size: 2rem; font-weight: 900; color: #1E1B38; margin-bottom: 14px;">
                    Contact Mid Florida Scholars Academy
                </h2>
                <p style="font-size: 1rem; color: var(--ink-secondary); line-height: 1.75; margin-bottom: 28px;">
                    We welcome questions from parents, prospective students, and community members. Contact MFSA to request information about admissions, academic programs, school policies, or upcoming enrollment opportunities.
                </p>

                <div style="border-top: 1px solid #1E1B38;">
                    <div style="padding: 16px 0; border-bottom: 1px solid var(--border);">
                        <div style="font-size: 0.78rem; font-weight: 800; text-transform: uppercase; letter-spacing: 0.06em; color: #9A6917; margin-bottom: 4px;">School name</div>
                        <div style="font-weight: 700; color: #1E1B38;">Mid Florida Scholars Academy</div>
                    </div>

                    <div style="padding: 16px 0; border-bottom: 1px solid var(--border);">
                        <div style="font-size: 0.78rem; font-weight: 800; text-transform: uppercase; letter-spacing: 0.06em; color: #9A6917; margin-bottom: 4px;">Address</div>
                        <div style="font-weight: 600; color: var(--ink-secondary);">4307 Vineland Road, Suite H-12. Orlando, FL 32811</div>
                    </div>

                    <div style="padding: 16px 0; border-bottom: 1px solid var(--border);">
                        <div style="font-size: 0.78rem; font-weight: 800; text-transform: uppercase; letter-spacing: 0.06em; color: #9A6917; margin-bottom: 4px;">Mailing address</div>
                        <div style="font-weight: 600; color: var(--ink-secondary);">4307 Vineland Road, Suite H-12. Orlando, FL 32811</div>
                    </div>

                    <div style="padding: 16px 0; border-bottom: 1px solid var(--border);">
                        <div style="font-size: 0.78rem; font-weight: 800; text-transform: uppercase; letter-spacing: 0.06em; color: #9A6917; margin-bottom: 4px;">Telephone</div>
                        <div><a href="tel:4075339672" style="font-weight: 700; color: #1E1B38;">407-533-9672</a></div>
                    </div>

                    <div style="padding: 16px 0; border-bottom: 1px solid var(--border);">
                        <div style="font-size: 0.78rem; font-weight: 800; text-transform: uppercase; letter-spacing: 0.06em; color: #9A6917; margin-bottom: 4px;">Admissions email &amp; General inquiries</div>
                        <div><a href="mailto:info@midfloridascholarsacademy.org" style="font-weight: 700; color: #1E1B38;">info@midfloridascholarsacademy.org</a></div>
                    </div>

                    <div style="padding: 16px 0; border-bottom: 1px solid var(--border);">
                        <div style="font-size: 0.78rem; font-weight: 800; text-transform: uppercase; letter-spacing: 0.06em; color: #9A6917; margin-bottom: 4px;">Website</div>
                        <div><a href="https://www.midfloridascholarsacademy.org" target="_blank" rel="noopener noreferrer" style="font-weight: 700; color: #1E1B38;">www.midfloridascholarsacademy.org</a></div>
                    </div>
                </div>
            </div>

            <!-- Right: Contact Form -->
            <div class="gsap-reveal" style="background: #F8F9FB; border-radius: 14px; border: 1px solid var(--border); padding: 36px;">
                <span class="mfsa-eyebrow"><i class="ri-mail-send-line"></i> Inquiry Form</span>
                <h3 style="font-size: 1.55rem; font-weight: 800; color: #1E1B38; margin-bottom: 8px;">
                    Send Us a Message
                </h3>
                <p style="color: var(--ink-muted); font-size: 0.94rem; margin-bottom: 24px;">
                    Complete all required fields below and a member of our team will follow up.
                </p>

                <div id="contactFormAlert">
                    <?php if (!empty($flash_success)): ?>
                        <div style="background: var(--accent-emerald-light); border: 1px solid var(--accent-emerald); color: #008760; padding: 14px; border-radius: var(--radius-sm); margin-bottom: 20px;">
                            <?php echo htmlspecialchars($flash_success); ?>
                        </div>
                    <?php endif; ?>
                    <?php if (!empty($flash_error)): ?>
                        <div style="background: #FEE2E2; border: 1px solid #EF4444; color: #DC2626; padding: 14px; border-radius: var(--radius-sm); margin-bottom: 20px;">
                            <?php echo htmlspecialchars($flash_error); ?>
                        </div>
                    <?php endif; ?>
                </div>

                <form id="contactForm" method="POST" action="api/contact.php">
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px;">
                        <div class="form-group">
                            <label>Parent/Guardian Name *</label>
                            <input type="text" id="full_name" name="full_name" class="form-control" placeholder="Parent/Guardian Name" required value="<?php echo htmlspecialchars($old_input['full_name'] ?? ''); ?>">
                        </div>
                        <div class="form-group">
                            <label>Student Name</label>
                            <input type="text" id="student_name" name="student_name" class="form-control" placeholder="Student Name" value="<?php echo htmlspecialchars($old_input['student_name'] ?? ''); ?>">
                        </div>
                    </div>

                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px;">
                        <div class="form-group">
                            <label>Email *</label>
                            <input type="email" id="email" name="email" class="form-control" placeholder="name@example.com" required value="<?php echo htmlspecialchars($old_input['email'] ?? ''); ?>">
                        </div>
                        <div class="form-group">
                            <label>Phone</label>
                            <input type="tel" id="phone" name="phone" class="form-control" placeholder="407-555-0199" value="<?php echo htmlspecialchars($old_input['phone'] ?? ''); ?>">
                        </div>
                    </div>

                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px;">
                        <div class="form-group">
                            <label>Grade Applying For</label>
                            <select id="grade_applying" name="grade_applying" class="form-control">
                                <option value="">Select Grade</option>
                                <option value="Grade 9" <?php echo (($old_input['grade_applying'] ?? '') === 'Grade 9') ? 'selected' : ''; ?>>Grade 9</option>
                                <option value="Grade 10" <?php echo (($old_input['grade_applying'] ?? '') === 'Grade 10') ? 'selected' : ''; ?>>Grade 10</option>
                                <option value="Grade 11" <?php echo (($old_input['grade_applying'] ?? '') === 'Grade 11') ? 'selected' : ''; ?>>Grade 11</option>
                                <option value="Grade 12" <?php echo (($old_input['grade_applying'] ?? '') === 'Grade 12') ? 'selected' : ''; ?>>Grade 12</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Preferred Contact Method</label>
                            <select id="preferred_contact" name="preferred_contact" class="form-control">
                                <option value="Email">Email</option>
                                <option value="Phone">Phone</option>
                                <option value="Either">Either Email or Phone</option>
                            </select>
                        </div>
                    </div>

                    <div class="form-group">
                        <label>Subject</label>
                        <select id="subject" name="subject" class="form-control">
                            <option value="Admissions">Admissions</option>
                            <option value="Academic Programs">Academic Programs</option>
                            <option value="School Policies">School Policies</option>
                            <option value="Upcoming Enrollment Opportunities">Upcoming Enrollment Opportunities</option>
                            <option value="General Inquiry">General Inquiry</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Message *</label>
                        <textarea id="message" name="message" class="form-control" rows="4" placeholder="How can our team assist your family?" required><?php echo htmlspecialchars($old_input['message'] ?? ''); ?></textarea>
                    </div>

                    <div class="form-group" style="display: flex; align-items: flex-start; gap: 10px; margin-top: 4px;">
                        <input type="checkbox" id="consent" name="consent" value="1" required style="margin-top: 4px; width: 16px; height: 16px;">
                        <label for="consent" style="margin: 0; font-weight: 500; font-size: 0.9rem; color: var(--ink-secondary); cursor: pointer;">
                            I consent to be contacted by Mid Florida Scholars Academy regarding this inquiry. *
                        </label>
                    </div>

                    <button type="submit" id="contactSubmitBtn" class="btn btn-primary btn-lg" style="width: 100%; margin-top: 12px;">
                        <span class="btn-text"><i class="ri-send-plane-fill"></i> Send Message</span>
                        <span class="btn-loading" style="display: none;"><i class="ri-loader-4-line ri-spin"></i> Sending...</span>
                    </button>
                </form>
            </div>
        </div>
    </div>
</section>

<!-- Bottom Admissions CTA -->
<?php include_once __DIR__ . '/includes/cta-tour.php'; ?>

<?php include_once __DIR__ . '/includes/footer.php'; ?>
