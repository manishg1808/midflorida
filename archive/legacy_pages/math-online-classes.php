<?php
$page_title = "1:1 Honors Mathematics & Diagnostic Mastery (Grades K–12) | Mid Florida Scholars Academy";
$page_description = "Accredited 1:1 mathematics mentorship and individualized diagnostic acceleration for Grades K–12. Aligned with Florida B.E.S.T. standards, Competition Math, and College Board AP® Calculus.";
$current_page = "math-online-classes";
include_once __DIR__ . '/includes/header.php';
?>

<!-- Institutional Page Banner -->
<section class="page-banner-academic">
    <div class="container">
        <div class="page-tag">
            <i class="ri-compass-3-line"></i> Accredited K–12 Mathematical Sciences
        </div>
        <h1>1:1 Honors Mathematics &amp; Diagnostic Mastery</h1>
        <p>
            Florida B.E.S.T. Standards aligned, College Board AP® certified faculty, and customized diagnostic roadmaps engineered for accelerated scholars and foundation-building students alike.
        </p>
        <div class="breadcrumb-nav">
            <a href="index.php">Home</a>
            <i class="ri-arrow-right-s-line"></i>
            <a href="academics-overview.php">Academics</a>
            <i class="ri-arrow-right-s-line"></i>
            <strong style="color: var(--mfs-gold);">1:1 Online Mathematics</strong>
        </div>
    </div>
</section>

<!-- Division Navigation Subnav -->
<nav class="cm-grade-subnav" aria-label="Curriculum Divisions">
    <div class="cm-grade-subnav-inner">
        <a href="math-online-classes-k2.php" class="cm-grade-nav-item">Primary (K–2)</a>
        <a href="math-online-classes-3-5.php" class="cm-grade-nav-item">Elementary (3–5)</a>
        <a href="math-online-classes.php" class="cm-grade-nav-item active">Middle School (6–8)</a>
        <a href="#grade-panel-9-12" class="cm-grade-nav-item">Upper School &amp; AP® (9–12)</a>
    </div>
</nav>

<!-- Pedagogical Trust & Accreditation Bar -->
<section style="background: var(--bg-warm); border-bottom: 1px solid var(--border); padding: 28px 0;">
    <div class="container">
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap: 24px; align-items: center; text-align: left;">
            <div style="display: flex; gap: 14px; align-items: center;">
                <div style="width: 44px; height: 44px; border-radius: 12px; background: #FFFFFF; border: 1px solid var(--border-gold); display: flex; align-items: center; justify-content: center; color: var(--mfs-gold); font-size: 1.3rem; flex-shrink: 0;">
                    <i class="ri-award-line"></i>
                </div>
                <div>
                    <strong style="color: var(--mfs-navy); font-size: 0.95rem; display: block;">Cognia / SACS Accredited</strong>
                    <span style="color: var(--ink-muted); font-size: 0.82rem;">Nationally recognized private school standards</span>
                </div>
            </div>

            <div style="display: flex; gap: 14px; align-items: center;">
                <div style="width: 44px; height: 44px; border-radius: 12px; background: #FFFFFF; border: 1px solid var(--border-gold); display: flex; align-items: center; justify-content: center; color: var(--mfs-gold); font-size: 1.3rem; flex-shrink: 0;">
                    <i class="ri-book-open-line"></i>
                </div>
                <div>
                    <strong style="color: var(--mfs-navy); font-size: 0.95rem; display: block;">Florida B.E.S.T. Aligned</strong>
                    <span style="color: var(--ink-muted); font-size: 0.82rem;">Benchmarks for Excellent Student Thinking</span>
                </div>
            </div>

            <div style="display: flex; gap: 14px; align-items: center;">
                <div style="width: 44px; height: 44px; border-radius: 12px; background: #FFFFFF; border: 1px solid var(--border-gold); display: flex; align-items: center; justify-content: center; color: var(--mfs-gold); font-size: 1.3rem; flex-shrink: 0;">
                    <i class="ri-user-star-line"></i>
                </div>
                <div>
                    <strong style="color: var(--mfs-navy); font-size: 0.95rem; display: block;">100% Dedicated 1:1 Instruction</strong>
                    <span style="color: var(--ink-muted); font-size: 0.82rem;">Certified career educators, never peer tutors</span>
                </div>
            </div>

            <div style="display: flex; gap: 14px; align-items: center;">
                <div style="width: 44px; height: 44px; border-radius: 12px; background: #FFFFFF; border: 1px solid var(--border-gold); display: flex; align-items: center; justify-content: center; color: var(--mfs-gold); font-size: 1.3rem; flex-shrink: 0;">
                    <i class="ri-file-chart-line"></i>
                </div>
                <div>
                    <strong style="color: var(--mfs-navy); font-size: 0.95rem; display: block;">Diagnostic Milestone Reports</strong>
                    <span style="color: var(--ink-muted); font-size: 0.82rem;">Detailed qualitative progress tracking for parents</span>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Grade Explorer Section -->
<section class="grade-explorer-section" style="padding: 60px 0;">
    <div class="container text-center">
        <!-- Division Tabs Nav -->
        <div class="grade-tabs-nav" style="margin-bottom: 40px;">
            <button type="button" class="grade-tab-btn active" data-grade="k-2">
                Kindergarten – Grade 2 <span class="tab-badge">Ages 4–7</span>
            </button>
            <button type="button" class="grade-tab-btn" data-grade="3-5">
                Grades 3 – 5 <span class="tab-badge">Ages 8–10</span>
            </button>
            <button type="button" class="grade-tab-btn" data-grade="6-8">
                Grades 6 – 8 <span class="tab-badge">Ages 11–13</span>
            </button>
            <button type="button" class="grade-tab-btn" data-grade="9-12">
                Grades 9 – 12 &amp; AP® <span class="tab-badge">Ages 14–18</span>
            </button>
        </div>

        <!-- Grade K-2 Details -->
        <div class="grade-content-panel active" id="grade-panel-k-2">
            <div class="mfs-grade-card">
                <div class="mfs-grade-card-header">
                    <div>
                        <span class="badge-pill badge-yellow">Early Number Sense &amp; Reasoning</span>
                        <h2>Kindergarten to Grade 2 Curriculum</h2>
                        <p>
                            Grounded in the Concrete-Representational-Abstract (CRA) pedagogical framework. Students construct deep mathematical intuition through structured visual modeling, ten-frames, and tactile problem solving before progressing to abstract symbolic notation.
                        </p>
                    </div>
                    <button type="button" class="btn btn-primary open-trial-modal">
                        Schedule K–2 Diagnostic <i class="ri-arrow-right-line"></i>
                    </button>
                </div>

                <div class="curriculum-card-grid">
                    <div class="curriculum-card">
                        <div class="curriculum-icon-wrap"><i class="ri-copper-coin-line"></i></div>
                        <h3 class="curriculum-card-title">Number Sense &amp; Place Value</h3>
                        <p class="curriculum-card-desc">Establishing robust mental models for quantity, base-10 structure, subitizing, and skip counting patterns.</p>
                        <div class="curriculum-topics-list">
                            <div class="curriculum-topic-item"><i class="ri-check-line"></i> 10-Frame decomposition &amp; subitizing</div>
                            <div class="curriculum-topic-item"><i class="ri-check-line"></i> Relational quantity comparison (&gt;, &lt;, =)</div>
                            <div class="curriculum-topic-item"><i class="ri-check-line"></i> Base-10 structure: bundles of tens &amp; ones</div>
                        </div>
                    </div>

                    <div class="curriculum-card blue-theme">
                        <div class="curriculum-icon-wrap"><i class="ri-add-line"></i></div>
                        <h3 class="curriculum-card-title">Additive Reasoning &amp; Fact Fluency</h3>
                        <p class="curriculum-card-desc">Transitioning students away from rote finger-counting toward structural fact families and mental decomposition strategies.</p>
                        <div class="curriculum-topics-list">
                            <div class="curriculum-topic-item"><i class="ri-check-line"></i> Make-10 and bridge-through-10 methods</div>
                            <div class="curriculum-topic-item"><i class="ri-check-line"></i> Doubles, near-doubles &amp; inverse operations</div>
                            <div class="curriculum-topic-item"><i class="ri-check-line"></i> Multi-step word problem narrative parsing</div>
                        </div>
                    </div>

                    <div class="curriculum-card emerald-theme">
                        <div class="curriculum-icon-wrap"><i class="ri-box-3-line"></i></div>
                        <h3 class="curriculum-card-title">Geometry, Spatial Sense &amp; Units</h3>
                        <p class="curriculum-card-desc">Analyzing 2D/3D attributes, composing and decomposing shapes, analog time reading, and standard measurement benchmarks.</p>
                        <div class="curriculum-topics-list">
                            <div class="curriculum-topic-item"><i class="ri-check-line"></i> Defining vs non-defining geometric attributes</div>
                            <div class="curriculum-topic-item"><i class="ri-check-line"></i> Analog clock reading &amp; elapsed time cycles</div>
                            <div class="curriculum-topic-item"><i class="ri-check-line"></i> Standard US customary &amp; metric length basics</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Grade 3-5 Details -->
        <div class="grade-content-panel" id="grade-panel-3-5">
            <div class="mfs-grade-card">
                <div class="mfs-grade-card-header">
                    <div>
                        <span class="badge-pill badge-blue">Intermediate Operational Mastery</span>
                        <h2>Grades 3 to 5 Curriculum</h2>
                        <p>
                            Bridging procedural fluency with abstract conceptual rigor. Students master multi-digit operations, unpack fractions via area and number-line models, and begin early algebraic generalizations aligned with Florida B.E.S.T. Standards.
                        </p>
                    </div>
                    <button type="button" class="btn btn-primary open-trial-modal">
                        Schedule Grade 3–5 Diagnostic <i class="ri-arrow-right-line"></i>
                    </button>
                </div>

                <div class="curriculum-card-grid">
                    <div class="curriculum-card">
                        <div class="curriculum-icon-wrap"><i class="ri-close-line"></i></div>
                        <h3 class="curriculum-card-title">Multiplicative &amp; Algebraic Thought</h3>
                        <p class="curriculum-card-desc">Advancing from repeated addition to area models, prime factorization, multi-digit division algorithms, and order of operations.</p>
                        <div class="curriculum-topics-list">
                            <div class="curriculum-topic-item"><i class="ri-check-line"></i> Partial products &amp; standard algorithm mastery</div>
                            <div class="curriculum-topic-item"><i class="ri-check-line"></i> Divisibility logic, prime &amp; composite numbers</div>
                            <div class="curriculum-topic-item"><i class="ri-check-line"></i> Parenthetical order of operations (PEMDAS)</div>
                        </div>
                    </div>

                    <div class="curriculum-card blue-theme">
                        <div class="curriculum-icon-wrap"><i class="ri-pie-chart-line"></i></div>
                        <h3 class="curriculum-card-title">Fractions, Decimals &amp; Rational Numbers</h3>
                        <p class="curriculum-card-desc">Establishing a cohesive understanding of rational numbers: equivalence, unlike denominators, decimal place value, and percentage ratios.</p>
                        <div class="curriculum-topics-list">
                            <div class="curriculum-topic-item"><i class="ri-check-line"></i> Fraction addition &amp; multiplication proofs</div>
                            <div class="curriculum-topic-item"><i class="ri-check-line"></i> Mixed numbers &amp; improper fraction equivalence</div>
                            <div class="curriculum-topic-item"><i class="ri-check-line"></i> Decimal conversions to thousandths place</div>
                        </div>
                    </div>

                    <div class="curriculum-card emerald-theme">
                        <div class="curriculum-icon-wrap"><i class="ri-ruler-line"></i></div>
                        <h3 class="curriculum-card-title">Geometric Measurement &amp; Data Analysis</h3>
                        <p class="curriculum-card-desc">Classifying polygons by angle and side properties, deriving 2D perimeter/area and 3D rectangular prism volume formulas.</p>
                        <div class="curriculum-topics-list">
                            <div class="curriculum-topic-item"><i class="ri-check-line"></i> Angle classification &amp; protractor precision</div>
                            <div class="curriculum-topic-item"><i class="ri-check-line"></i> Derivation of composite figure area &amp; volume</div>
                            <div class="curriculum-topic-item"><i class="ri-check-line"></i> Interpreting line plots, histograms &amp; coordinate grids</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Grade 6-8 Details -->
        <div class="grade-content-panel" id="grade-panel-6-8">
            <div class="mfs-grade-card">
                <div class="mfs-grade-card-header">
                    <div>
                        <span class="badge-pill badge-emerald">Middle School Pre-Algebra &amp; Honors</span>
                        <h2>Grades 6 to 8 Curriculum</h2>
                        <p>
                            Transitioning students into rigorous high-school preparatory tracks. We focus on proportional relationships, linear functions, coordinate transformations, and formal geometric proofs—positioning scholars for early Algebra I and Geometry honors matriculation.
                        </p>
                    </div>
                    <button type="button" class="btn btn-primary open-trial-modal">
                        Schedule Grade 6–8 Diagnostic <i class="ri-arrow-right-line"></i>
                    </button>
                </div>

                <div class="curriculum-card-grid">
                    <div class="curriculum-card">
                        <div class="curriculum-icon-wrap"><i class="ri-percent-line"></i></div>
                        <h3 class="curriculum-card-title">Proportional Reasoning &amp; Rates</h3>
                        <p class="curriculum-card-desc">Mastering unit rates, constant of proportionality (k = y/x), percentage changes, and real-world linear financial models.</p>
                        <div class="curriculum-topics-list">
                            <div class="curriculum-topic-item"><i class="ri-check-line"></i> Constant of proportionality &amp; table analysis</div>
                            <div class="curriculum-topic-item"><i class="ri-check-line"></i> Multi-step percentage markup, margin &amp; interest</div>
                            <div class="curriculum-topic-item"><i class="ri-check-line"></i> Direct vs inverse variation models</div>
                        </div>
                    </div>

                    <div class="curriculum-card blue-theme">
                        <div class="curriculum-icon-wrap"><i class="ri-subscript"></i></div>
                        <h3 class="curriculum-card-title">Algebra I Readiness &amp; Functions</h3>
                        <p class="curriculum-card-desc">Working fluidly with signed integers, multi-step linear equations, inequalities, slope analysis, and systems of equations.</p>
                        <div class="curriculum-topics-list">
                            <div class="curriculum-topic-item"><i class="ri-check-line"></i> Multi-step equations with variables on both sides</div>
                            <div class="curriculum-topic-item"><i class="ri-check-line"></i> Slope-intercept form (y = mx + b) &amp; rate of change</div>
                            <div class="curriculum-topic-item"><i class="ri-check-line"></i> Linear systems by graphing and substitution</div>
                        </div>
                    </div>

                    <div class="curriculum-card emerald-theme">
                        <div class="curriculum-icon-wrap"><i class="ri-shapes-line"></i></div>
                        <h3 class="curriculum-card-title">Geometric Transformations &amp; Proofs</h3>
                        <p class="curriculum-card-desc">Rigid transformations (reflections, rotations, translations), dilations, Pythagorean theorem applications, and curved solids volume.</p>
                        <div class="curriculum-topics-list">
                            <div class="curriculum-topic-item"><i class="ri-check-line"></i> Pythagorean theorem in 2D &amp; 3D coordinate planes</div>
                            <div class="curriculum-topic-item"><i class="ri-check-line"></i> Congruence &amp; similarity scale factor proofs</div>
                            <div class="curriculum-topic-item"><i class="ri-check-line"></i> Cylinders, cones &amp; spheres surface area/volume</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Grade 9-12 Details -->
        <div class="grade-content-panel" id="grade-panel-9-12">
            <div class="mfs-grade-card">
                <div class="mfs-grade-card-header">
                    <div>
                        <span class="badge-pill badge-yellow">College Preparatory &amp; Advanced Placement</span>
                        <h2>Grades 9 to 12 &amp; AP® Curriculum</h2>
                        <p>
                            Rigorous college preparatory pathways designed to maximize transcripts and competitive university admissions. Includes comprehensive coverage of Algebra II, Pre-Calculus, College Board AP® Calculus AB/BC, AP® Statistics, and Digital SAT® quantitative strategy.
                        </p>
                    </div>
                    <button type="button" class="btn btn-primary open-trial-modal">
                        Schedule High School Diagnostic <i class="ri-arrow-right-line"></i>
                    </button>
                </div>

                <div class="curriculum-card-grid">
                    <div class="curriculum-card">
                        <div class="curriculum-icon-wrap"><i class="ri-git-merge-line"></i></div>
                        <h3 class="curriculum-card-title">Algebra II &amp; Advanced Functions</h3>
                        <p class="curriculum-card-desc">Quadratics, complex number arithmetic, polynomial functions, rational expressions, logarithms, and matrix algebra.</p>
                        <div class="curriculum-topics-list">
                            <div class="curriculum-topic-item"><i class="ri-check-line"></i> Quadratic conic sections &amp; complex roots</div>
                            <div class="curriculum-topic-item"><i class="ri-check-line"></i> Exponential modeling &amp; logarithmic properties</div>
                            <div class="curriculum-topic-item"><i class="ri-check-line"></i> Rational functions, asymptotes &amp; domain limits</div>
                        </div>
                    </div>

                    <div class="curriculum-card blue-theme">
                        <div class="curriculum-icon-wrap"><i class="ri-infinity-line"></i></div>
                        <h3 class="curriculum-card-title">AP® Calculus AB &amp; BC</h3>
                        <p class="curriculum-card-desc">Rigorous single-variable differential and integral calculus directly aligned with College Board course and exam descriptions.</p>
                        <div class="curriculum-topics-list">
                            <div class="curriculum-topic-item"><i class="ri-check-line"></i> Limits, continuity, chain rule &amp; implicit diff</div>
                            <div class="curriculum-topic-item"><i class="ri-check-line"></i> Fundamental theorem, Riemann sums &amp; volume integrals</div>
                            <div class="curriculum-topic-item"><i class="ri-check-line"></i> Taylor series, parametric &amp; polar curves (BC)</div>
                        </div>
                    </div>

                    <div class="curriculum-card emerald-theme">
                        <div class="curriculum-icon-wrap"><i class="ri-award-line"></i></div>
                        <h3 class="curriculum-card-title">Digital SAT® &amp; ACT® Quantitative Mastery</h3>
                        <p class="curriculum-card-desc">Strategic preparation targeting 750+ SAT Math scores through modular adaptive pacing, Desmos calculator techniques, and error analysis.</p>
                        <div class="curriculum-topics-list">
                            <div class="curriculum-topic-item"><i class="ri-check-line"></i> Adaptive digital module question classification</div>
                            <div class="curriculum-topic-item"><i class="ri-check-line"></i> Advanced Desmos graphing &amp; regression strategies</div>
                            <div class="curriculum-topic-item"><i class="ri-check-line"></i> Diagnostic timed simulations with personalized review</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Bottom CTA Banner -->
<?php include_once __DIR__ . '/includes/cta-tour.php'; ?>

<?php include_once __DIR__ . '/includes/footer.php'; ?>
