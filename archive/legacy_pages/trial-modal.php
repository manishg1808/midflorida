<?php
// Mid Florida Scholars Academy Interactive Diagnostic Trial & Video Modals
?>
<!-- Free Trial Multi-Step Interactive Modal -->
<div class="trial-modal-backdrop" id="trialModalBackdrop">
    <div class="trial-modal-card">
        <div class="modal-header-banner">
            <button type="button" class="modal-close-btn" id="closeTrialModal" aria-label="Close modal">&times;</button>
            <h3>Book a 1:1 Diagnostic Assessment &amp; Trial</h3>
            <p>Experience personalized learning with our certified Florida educators</p>
        </div>
        <div class="modal-step-progress">
            <div class="progress-fill" id="modalProgressFill"></div>
        </div>
        <div class="modal-body">
            <!-- Step 1: Grade Selection -->
            <div class="modal-step-pane active" id="modalStep1">
                <h4 style="font-size: 1.15rem; font-weight: 800; margin-bottom: 6px;">Select Your Student's Grade</h4>
                <p style="font-size: 0.88rem; color: var(--ink-muted); margin-bottom: 16px;">We calibrate our diagnostic evaluation to your student's specific grade level.</p>
                
                <div class="grade-options-grid">
                    <div class="grade-select-pill" data-val="Kindergarten">Kindergarten</div>
                    <div class="grade-select-pill" data-val="Grade 1">Grade 1</div>
                    <div class="grade-select-pill" data-val="Grade 2">Grade 2</div>
                    <div class="grade-select-pill" data-val="Grade 3">Grade 3</div>
                    <div class="grade-select-pill" data-val="Grade 4">Grade 4</div>
                    <div class="grade-select-pill selected" data-val="Grade 5">Grade 5</div>
                    <div class="grade-select-pill" data-val="Grade 6">Grade 6</div>
                    <div class="grade-select-pill" data-val="Grade 7">Grade 7</div>
                    <div class="grade-select-pill" data-val="Grade 8">Grade 8</div>
                    <div class="grade-select-pill" data-val="Grade 9">Grade 9</div>
                    <div class="grade-select-pill" data-val="Grade 10">Grade 10</div>
                    <div class="grade-select-pill" data-val="Grade 11-12">Grades 11–12</div>
                </div>

                <div style="margin-top: 24px; text-align: right;">
                    <button type="button" class="btn btn-primary" id="btnToStep2" style="width: 100%;">
                        Next: Academic Goals <i class="ri-arrow-right-line"></i>
                    </button>
                </div>
            </div>

            <!-- Step 2: Learning Goal & Contact -->
            <div class="modal-step-pane" id="modalStep2">
                <h4 style="font-size: 1.15rem; font-weight: 800; margin-bottom: 6px;">Primary Academic Objective</h4>
                <p style="font-size: 0.88rem; color: var(--ink-muted); margin-bottom: 16px;">This helps our mentor prepare a targeted assessment.</p>
                
                <div class="form-group">
                    <label>What is your primary academic goal?</label>
                    <select class="form-control" id="trialGoal">
                        <option value="Strong Foundations & Florida B.E.S.T. Standards">Master Foundational Concepts &amp; Florida B.E.S.T. Standards</option>
                        <option value="Exam Preparation & Honor Roll Achievement">Accelerate to Honor Roll &amp; School Exam Excellence</option>
                        <option value="Math Olympiad & Competition Training">Math Olympiad &amp; AMC 8/10 Competition Training</option>
                        <option value="Overcome Math Anxiety">Overcome Math Anxiety &amp; Build Confident Problem Solving</option>
                        <option value="AP Calculus & SAT/ACT Quantitative Prep">College Board AP® Calculus &amp; Digital SAT® Math Prep</option>
                    </select>
                </div>

                <div class="form-group">
                    <label>Parent / Guardian Phone Number</label>
                    <input type="tel" class="form-control" id="trialPhone" placeholder="(407) 555-0199" required>
                </div>

                <div class="form-group">
                    <label>Parent / Guardian Full Name</label>
                    <input type="text" class="form-control" id="trialParentName" placeholder="e.g. Eleanor Vance" required>
                </div>

                <div style="margin-top: 24px; display: flex; gap: 12px;">
                    <button type="button" class="btn btn-primary" id="btnToStep3" style="flex: 1;">
                        Continue <i class="ri-arrow-right-line"></i>
                    </button>
                </div>
            </div>

            <!-- Step 3: Schedule Confirmation -->
            <div class="modal-step-pane" id="modalStep3">
                <div style="text-align: center; padding: 10px 0 20px;">
                    <div style="width: 56px; height: 56px; background: var(--mfs-gold-light); color: var(--mfs-gold); border-radius: 50%; display: inline-flex; align-items: center; justify-content: center; font-size: 1.6rem; margin-bottom: 12px; border: 1px solid var(--mfs-gold-border);">
                        <i class="ri-calendar-check-line"></i>
                    </div>
                    <h4 style="font-size: 1.25rem; font-weight: 800; margin-bottom: 6px;">Select Preferred Diagnostic Session</h4>
                    <p style="font-size: 0.9rem; color: var(--ink-muted);">Grade: <strong id="trialConfirmGrade" style="color: var(--ink);">Grade 5</strong> • 1:1 Live 55-Min Diagnostic</p>
                </div>

                <div class="form-group">
                    <label>Select Preferred Timeframe</label>
                    <select class="form-control">
                        <option>Earliest Available Slot (Within 24 Hours)</option>
                        <option>Weekday Morning (10:00 AM – 12:00 PM EST)</option>
                        <option>Weekday Afternoon (3:30 PM – 6:30 PM EST)</option>
                        <option>Saturday Morning (9:00 AM – 1:00 PM EST)</option>
                    </select>
                </div>

                <div style="background: var(--bg-gray); padding: 14px; border-radius: var(--radius-sm); margin-bottom: 20px; font-size: 0.85rem; color: var(--ink-muted); display: flex; gap: 10px; align-items: center;">
                    <i class="ri-shield-check-line text-emerald" style="font-size: 1.2rem;"></i>
                    <span>100% Complimentary • No payment required • Includes written comprehensive diagnostic report.</span>
                </div>

                <button type="button" class="btn btn-primary" id="btnFinishTrial" style="width: 100%;">
                    Confirm &amp; Reserve Diagnostic Session <i class="ri-checkbox-circle-line"></i>
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Video Modal Player -->
<div class="video-modal-backdrop" id="videoModalBackdrop">
    <div class="video-modal-content">
        <button type="button" class="video-close-btn" id="closeVideoModal">&times;</button>
        <iframe id="videoPlayerFrame" width="100%" height="100%" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
    </div>
</div>
