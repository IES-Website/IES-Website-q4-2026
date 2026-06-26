<?php include 'header.php'; ?>

<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
<style>
    /* ── HERO ── */
    .page-hero {
        background: linear-gradient(135deg, #0a0f1e 0%, #0d2137 50%, #1a3a5c 100%);
        padding: 60px 0 48px; position: relative; overflow: hidden;
    }
    .page-hero::before {
        content: '';
        position: absolute; inset: 0;
        background: radial-gradient(ellipse at 70% 40%, rgba(255,100,0,0.08) 0%, transparent 60%),
                    radial-gradient(ellipse at 20% 80%, rgba(0,180,255,0.07) 0%, transparent 50%);
        pointer-events: none;
    }
    .page-hero::after {
        content: ''; position: absolute; right: -80px; top: -80px;
        width: 420px; height: 420px; border-radius: 50%;
        border: 60px solid rgba(255,120,0,0.07); pointer-events: none;
    }
    .page-hero h1 { color: #fff; }
    .page-hero p.lead { color: rgba(255,255,255,0.80); max-width: 700px; }
    .breadcrumb-item a { color: #00c8ff; text-decoration: none; }
    .breadcrumb-item.active { color: rgba(255,255,255,0.55); }
    .breadcrumb-item + .breadcrumb-item::before { color: rgba(255,255,255,0.35); }

    /* EWS BADGE */
    .ews-badge {
        display: inline-flex; align-items: center; gap: 8px;
        background: rgba(255,100,0,0.15); border: 1px solid rgba(255,140,0,0.5);
        border-radius: 6px; padding: 7px 14px;
        font-size: 0.82rem; font-weight: 700; color: #ffb347;
    }
    .un-badge {
        display: inline-flex; align-items: center; gap: 8px;
        background: rgba(0,200,255,0.12); border: 1px solid rgba(0,180,255,0.4);
        border-radius: 6px; padding: 7px 14px;
        font-size: 0.82rem; font-weight: 700; color: #00c8ff;
    }

    /* ── LABELS ── */
    .sec-label {
        font-size: 0.72rem; font-weight: 700; letter-spacing: 3px;
        text-transform: uppercase; color: #087990; display: block; margin-bottom: 6px;
    }
    .sec-label.orange { color: #c95e00; }

    /* ── OVERVIEW HIGHLIGHT ── */
    .overview-highlight {
        border-left: 5px solid #005baa; background: #eaf4fb;
        border-radius: 0 8px 8px 0; padding: 22px 26px;
        font-size: 1rem; line-height: 1.75; color: #222;
    }
    .overview-highlight.orange {
        border-left-color: #e05a00; background: #fff5ed;
    }

    /* ── UN ALERT BAND ── */
    .un-band {
        background: linear-gradient(135deg, #001829 0%, #0d2d4a 100%);
        padding: 36px 0; border-top: 3px solid rgba(0,200,255,0.25);
        border-bottom: 3px solid rgba(0,200,255,0.25);
    }
    .un-band .un-text { color: rgba(255,255,255,0.90); font-size: 1.05rem; line-height: 1.7; }
    .un-band .un-year {
        font-size: 4rem; font-weight: 800; color: #00c8ff;
        line-height: 1; display: block; margin-bottom: 4px;
    }
    .un-band .un-year-label { font-size: 0.82rem; color: rgba(255,255,255,0.55); font-weight: 600; letter-spacing: 2px; text-transform: uppercase; }

    /* ── PIPELINE FLOW ── */
    .pipeline { display: flex; align-items: stretch; flex-wrap: nowrap; overflow-x: auto; gap: 0; margin: 40px 0; }
    .pipeline-step {
        flex: 1; min-width: 170px; background: #fff;
        border: 2px solid #dce8f0; border-radius: 0;
        padding: 28px 20px; text-align: center;
        position: relative; transition: transform 0.2s, box-shadow 0.2s;
    }
    .pipeline-step:first-child { border-radius: 10px 0 0 10px; }
    .pipeline-step:last-child  { border-radius: 0 10px 10px 0; }
    .pipeline-step:not(:last-child)::after {
        content: '›';
        position: absolute; right: -18px; top: 50%;
        transform: translateY(-50%);
        font-size: 2rem; color: #b8d9ee; z-index: 2;
        background: #fff; padding: 0 4px;
    }
    .pipeline-step:hover { transform: translateY(-4px); box-shadow: 0 8px 24px rgba(0,50,100,0.14); z-index: 3; }
    .pipeline-step .step-num {
        width: 42px; height: 42px; border-radius: 50%;
        display: flex; align-items: center; justify-content: center;
        font-weight: 800; font-size: 1.2rem; color: #fff;
        margin: 0 auto 14px;
    }
    .pipeline-step h5 { font-size: 0.88rem; font-weight: 700; color: #052c65; margin-bottom: 8px; line-height: 1.3; }
    .pipeline-step p  { font-size: 0.78rem; color: #778; margin: 0; line-height: 1.5; }
    .pipeline-step .step-tag {
        font-size: 0.65rem; font-weight: 700; letter-spacing: 2px;
        text-transform: uppercase; display: block; margin-bottom: 8px;
    }

    /* Step colors */
    .step-1 .step-num  { background: #0d6efd; }
    .step-1 .step-tag  { color: #0d6efd; }
    .step-2 .step-num  { background: #087990; }
    .step-2 .step-tag  { color: #087990; }
    .step-3 .step-num  { background: #005baa; }
    .step-3 .step-tag  { color: #005baa; }
    .step-4 .step-num  { background: linear-gradient(135deg, #c95e00, #e07000); }
    .step-4 .step-tag  { color: #c95e00; }
    .step-4            { border-color: #f0c080; background: #fffbf2; }

    /* ── SOLUTION CARDS ── */
    .solution-card {
        background: #fff; border-radius: 12px;
        box-shadow: 0 4px 20px rgba(0,50,100,0.10);
        overflow: hidden; height: 100%;
        transition: transform 0.22s, box-shadow 0.22s;
    }
    .solution-card:hover { transform: translateY(-5px); box-shadow: 0 14px 36px rgba(0,50,100,0.16); }

    .solution-card-header { padding: 28px 28px 20px; }
    .solution-card-header.blue  { background: linear-gradient(135deg, #052c65, #005baa); }
    .solution-card-header.teal  { background: linear-gradient(135deg, #004d5e, #087990); }
    .solution-card-header.orange{ background: linear-gradient(135deg, #6b2800, #c95e00); }

    .solution-card-header .partner-badge {
        font-size: 0.68rem; font-weight: 700; letter-spacing: 2px; text-transform: uppercase;
        padding: 4px 10px; border-radius: 4px; display: inline-block; margin-bottom: 12px;
    }
    .solution-card-header.blue   .partner-badge { background: rgba(255,255,255,0.15); color: #fff; }
    .solution-card-header.teal   .partner-badge { background: rgba(255,255,255,0.15); color: #fff; }
    .solution-card-header.orange .partner-badge { background: rgba(255,255,255,0.15); color: #fff; }
    .solution-card-header h4 { color: #fff; font-size: 1.15rem; font-weight: 700; margin: 0; line-height: 1.3; }

    .solution-card-body { padding: 24px 28px; }
    .solution-card-body p { font-size: 0.9rem; color: #556; line-height: 1.7; margin-bottom: 14px; }

    /* ── FEATURE LIST ── */
    .feature-list { list-style: none; padding: 0; margin: 0; }
    .feature-list li {
        padding: 9px 0 9px 30px; position: relative;
        font-size: 0.91rem; border-bottom: 1px solid #edf3f8; color: #333;
    }
    .feature-list li:last-child { border-bottom: none; }
    .feature-list li::before {
        content: '\F26E'; font-family: 'Bootstrap Icons';
        position: absolute; left: 0; top: 9px; color: #087990; font-size: 1rem;
    }
    .feature-list.orange li::before { color: #c95e00; }

    /* ── ARGOS FEATURES NUMBERED ── */
    .argos-feature {
        display: flex; align-items: flex-start; gap: 16px;
        padding: 18px 20px; background: #fff; border-radius: 10px;
        box-shadow: 0 2px 12px rgba(0,50,100,0.08); height: 100%;
        border-left: 4px solid #c95e00;
        transition: box-shadow 0.2s;
    }
    .argos-feature:hover { box-shadow: 0 6px 22px rgba(180,80,0,0.14); }
    .argos-num {
        width: 36px; height: 36px; border-radius: 50%;
        background: linear-gradient(135deg, #c95e00, #e07000);
        color: #fff; display: flex; align-items: center; justify-content: center;
        font-weight: 800; font-size: 0.9rem; flex-shrink: 0;
    }
    .argos-feature h6 { font-weight: 700; color: #3d1f00; margin-bottom: 4px; font-size: 0.92rem; }
    .argos-feature p  { font-size: 0.84rem; color: #556; margin: 0; line-height: 1.5; }

    /* ── HAZARD CHIPS ── */
    .hazard-chip {
        display: inline-flex; align-items: center; gap: 7px;
        background: #fff5ed; border: 1.5px solid #f0c080;
        border-radius: 30px; padding: 7px 16px;
        font-size: 0.85rem; font-weight: 600; color: #7a3800;
        margin: 4px 3px; transition: all 0.2s;
    }
    .hazard-chip:hover { background: #c95e00; color: #fff; border-color: #c95e00; }
    .hazard-chip i { color: #c95e00; }
    .hazard-chip:hover i { color: #fff; }

    /* ── STATS BAND ── */
    .stats-band { background: linear-gradient(135deg, #0a0f1e 0%, #0d2d4a 100%); padding: 48px 0; }
    .stat-item { text-align: center; color: #fff; }
    .stat-item .stat-number { font-size: 2.8rem; font-weight: 700; line-height: 1; color: #00c8ff; }
    .stat-item .stat-label  { font-size: 0.88rem; color: rgba(255,255,255,0.70); margin-top: 6px; }

    /* ── SCALES BAND ── */
    .scale-card {
        background: rgba(255,255,255,0.07);
        border: 1px solid rgba(255,255,255,0.12);
        border-radius: 10px; padding: 24px; text-align: center;
        transition: background 0.2s;
    }
    .scale-card:hover { background: rgba(255,255,255,0.12); }
    .scale-card i { font-size: 2.2rem; color: #ffb347; margin-bottom: 12px; display: block; }
    .scale-card h5 { color: #fff; font-weight: 700; font-size: 1rem; margin-bottom: 8px; }
    .scale-card p  { color: rgba(255,255,255,0.70); font-size: 0.85rem; margin: 0; }

    /* ── PARTNER SECTION ── */
    .partner-strip {
        background: #f4f8fc; border-top: 1px solid #dce8f0; border-bottom: 1px solid #dce8f0;
        padding: 28px 0;
    }
    .partner-logo-box {
        background: #fff; border: 2px solid #dce8f0; border-radius: 10px;
        padding: 14px 24px; display: inline-flex; align-items: center;
        justify-content: center; box-shadow: 0 2px 10px rgba(0,50,100,0.07);
    }
    .partner-logo-box img { height: 40px; width: auto; object-fit: contain; }

    /* ── CTA ── */
    .cta-band { background: linear-gradient(135deg, #0a0f1e 0%, #0d2d4a 60%, #1a3a5c 100%); padding: 60px 0; }
    .cta-band h2 { color: #fff; }
    .cta-band p  { color: rgba(255,255,255,0.80); }
    .btn-cta-white {
        background: #fff; color: #052c65; font-weight: 700; border: none;
        padding: 12px 32px; border-radius: 6px;
        transition: background 0.2s, color 0.2s;
        text-decoration: none; display: inline-block;
    }
    .btn-cta-white:hover { background: #00c8ff; color: #fff; }
    .btn-cta-orange {
        background: #c95e00; color: #fff; font-weight: 700; border: none;
        padding: 12px 32px; border-radius: 6px;
        transition: background 0.2s, color 0.2s;
        text-decoration: none; display: inline-block;
    }
    .btn-cta-orange:hover { background: #e07000; color: #fff; }
    .btn-cta-outline {
        border: 2px solid rgba(255,255,255,0.65); color: #fff; font-weight: 600;
        background: transparent; padding: 11px 30px; border-radius: 6px;
        transition: all 0.2s; text-decoration: none; display: inline-block;
    }
    .btn-cta-outline:hover { background: #fff; color: #052c65; }

    /* ── ARGOS SCALES DARK BAND ── */
    .argos-scales-band {
        background: linear-gradient(135deg, #3d1f00 0%, #6b2800 100%);
        padding: 56px 0;
    }
    .argos-scales-band h2 { color: #fff; }
    .argos-scales-band p  { color: rgba(255,255,255,0.80); }

    /* ── SCROLLING FIX FOR STICKY NAV ── */
    section[id] { scroll-margin-top: 80px; }
</style>


<!-- ═══ HERO ═══════════════════════════════════════════════════════════ -->
<section class="page-hero">
    <div class="container position-relative">
        <nav aria-label="breadcrumb" class="mb-3">
            <ol class="breadcrumb mb-0" style="background:transparent; padding:0;">
                <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                <!--li class="breadcrumb-item"><a href="professional-services.php">Services</a></li-->
                <li class="breadcrumb-item active">EWS &amp; Impact-Based Forecasting</li>
            </ol>
        </nav>
        <div class="d-flex align-items-center gap-3 flex-wrap mb-3">
            <h1 class="mb-0">EWS4All — Impact-Based Forecasting</h1>
        </div>
        <div class="d-flex gap-2 flex-wrap mb-4">
            <span class="ews-badge"><i class="bi bi-shield-exclamation"></i> Multi-Hazard IbF Early Warning</span>
            <span class="un-badge"><i class="bi bi-globe-americas"></i> Aligned with UN EWS Initiative 2027</span>
        </div>
        <p class="lead">IES and HYDS deliver Impact-based Multi-Hazard Early Warning Systems (MH-IbF-EWS) — a complete solution combining web-based forecasting workstations with real-time alerting to protect communities from weather-induced disasters.</p>
    </div>
</section>


<!-- ═══ UN ALERT BAND ════════════════════════════════════════════════ -->
<div class="un-band">
    <div class="container">
        <div class="row align-items-center g-4">
            <div class="col-md-auto text-center text-md-start">
                <span class="un-year">2027</span>
                <span class="un-year-label">UN Target Year</span>
            </div>
            <div class="col-md-1 d-none d-md-block text-center" style="color: rgba(255,255,255,0.2); font-size: 2rem;">|</div>
            <div class="col-md">
                <p class="un-text mb-0">
                    Due to Climate Change, disasters caused by weather-related events are expected to intensify.
                    The <strong style="color:#00c8ff;">United Nations</strong> is working to have
                    <strong style="color:#00c8ff;">Early Warning Systems in every country by 2027</strong>.
                    IES and HYDS are ready to help nations meet this critical goal.
                </p>
            </div>
        </div>
    </div>
</div>


<!-- ═══ OVERVIEW ═════════════════════════════════════════════════════ -->
<section class="section bg-white">
    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-lg-6">
                <span class="sec-label">Our Proposed Solution</span>
                <h2>What is EWS4All?</h2>
                <div class="overview-highlight mb-4">
                    IES, a Montreal-based pioneer with <strong>over four decades of experience</strong> in software development for Meteorology, Hydrology, Environment and Remote Sensing, has integrated a web-based Weather Forecasting System for Weather and Aviation Services — and extended it into a full <strong>Multi-Hazard Early Warning System</strong> in collaboration with HYDS of Spain.
                </div>
                <p class="text-muted">
                    Our group — IES and HYDS — brings extensive experience in all aspects of meteorology and hydrology, including the implementation of the A4EU project and the development of web-based Forecasting Workstations. This depth of experience in implementing comprehensive warning systems is ample.
                </p>
                <p class="text-muted">
                    Countries including Spain, Ireland, Andorra and Sri Lanka have already deployed systems based on <strong>Impact-based Forecasting Technology</strong> and timely alerting paradigms. IES and HYDS are positioned to bring this capability to any nation.
                </p>
            </div>
            <div class="col-lg-6">
                <div class="row g-3">
                    <div class="col-12">
                        <div class="card" style="border-left:5px solid #c95e00; background:#fffbf2;">
                            <div class="card-body" style="padding:22px;">
                                <h5 style="color:#3d1f00; margin-bottom:12px;">
                                    <i class="bi bi-layers-fill me-2" style="color:#c95e00;"></i>
                                    The EWS4All Solution Package
                                </h5>
                                <ul class="feature-list orange">
                                    <li><strong>IES Met-WebGIS</strong> — Impact-based Forecasting Workstation</li>
                                    <li><strong>IES Met-WebGIS / WAFS</strong> — Aviation Weather Services</li>
                                    <li><strong>HYDS ARGOS</strong> — Multi-Hazard Early Warning System (MHEWS)</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="card text-center" style="padding:22px; border-top:4px solid #005baa;">
                            <div class="card-icon"><i class="bi bi-globe-americas" style="font-size:38px; color:#005baa;"></i></div>
                            <h3 style="font-size:0.95rem;">International Reach</h3>
                            <p style="font-size:0.84rem;">Operational in Europe, Latin America, the Pacific and Africa</p>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="card text-center" style="padding:22px; border-top:4px solid #c95e00;">
                            <div class="card-icon"><i class="bi bi-bell-fill" style="font-size:38px; color:#c95e00;"></i></div>
                            <h3 style="font-size:0.95rem;">Proactive Alerting</h3>
                            <p style="font-size:0.84rem;">Moves emergency management from reactive to proactive</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>


<!-- ═══ FOUR-STEP PIPELINE ════════════════════════════════════════════ -->
<section class="section projects">
    <div class="container">
        <div class="text-center mb-5">
            <span class="sec-label">System Architecture</span>
            <h2>The MH-IbF-EWS Pipeline</h2>
            <p class="text-muted" style="max-width:620px; margin:0 auto;">
                A complete Early Warning System integrates four essential components — from global model data to community-level warnings. IES and HYDS cover all four stages.
            </p>
        </div>

        <div class="pipeline">

            <div class="pipeline-step step-1">
                <span class="step-tag">Stage 01</span>
                <div class="step-num">1</div>
                <h5>Global Forecast Models</h5>
                <p>Super-computer centres run global NWP models: NOAA, UK-Met, ECMWF, CMC and others — producing objective forecast data on a global basis.</p>
            </div>

            <div class="pipeline-step step-2">
                <span class="step-tag">Stage 02</span>
                <div class="step-num">2</div>
                <h5>National &amp; Regional Models</h5>
                <p>Countries run their own downscaled models — DWD, Météo-France, ECCC and others — producing higher-resolution Objective Forecasting for their domain.</p>
            </div>

            <div class="pipeline-step step-3">
                <span class="step-tag">Stage 03 — IES</span>
                <div class="step-num">3</div>
                <h5>Subjective Analysis</h5>
                <p>Forecasters use <strong>IES Met-WebGIS</strong> to apply expertise to model outputs — integrating GRIB, satellite, radar, OPMET, lightning, radiosonde and more into impact-based analysis.</p>
            </div>

            <div class="pipeline-step step-4">
                <span class="step-tag">Stage 04 — HYDS</span>
                <div class="step-num">4</div>
                <h5>Early Warning System</h5>
                <p><strong>HYDS ARGOS</strong> performs Impact-based Forecasting, generating targeted alerts and warnings for communities, assets and infrastructure across multiple hazard types.</p>
            </div>

        </div>

        <p class="text-center text-muted" style="font-size:0.88rem; margin-top:12px;">
            <i class="bi bi-info-circle me-1" style="color:#087990;"></i>
            IES Met-WebGIS handles Stage 3 (Subjective Analysis) · HYDS ARGOS handles Stage 4 (MHEWS) · Together they deliver a complete MH-IbF-EWS solution.
        </p>
    </div>
</section>


<!-- ═══ STATS BAND ════════════════════════════════════════════════════ -->
<section class="stats-band">
    <div class="container">
        <div class="row g-4 justify-content-center">
            <div class="col-6 col-md-3">
                <div class="stat-item">
                    <div class="stat-number">40+</div>
                    <div class="stat-label">Years of Meteorological Software Experience</div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="stat-item">
                    <div class="stat-number">12+</div>
                    <div class="stat-label">Countries with IES Systems Deployed</div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="stat-item">
                    <div class="stat-number">2027</div>
                    <div class="stat-label">UN Target — EWS in Every Country</div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="stat-item">
                    <div class="stat-number">ISO</div>
                    <div class="stat-label">9001:2015 Certified Delivery</div>
                </div>
            </div>
        </div>
    </div>
</section>


<!-- ═══ THREE SOLUTION CARDS ══════════════════════════════════════════ -->
<section class="section bg-white" id="solutions">
    <div class="container">
        <div class="text-center mb-5">
            <span class="sec-label">Solution Components</span>
            <h2>The Three-Part EWS4All System</h2>
            <p class="text-muted" style="max-width:580px; margin:0 auto;">
                Each component of EWS4All addresses a distinct layer of the warning chain — together they form a complete, end-to-end solution.
            </p>
        </div>

        <div class="row g-4">

            <!-- CARD 1 — Met-WebGIS IbF -->
            <div class="col-lg-4">
                <div class="solution-card">
                    <div class="solution-card-header blue">
                        <span class="partner-badge">IES Software</span>
                        <h4><i class="bi bi-cloud-sun me-2"></i>Met-WebGIS<br><small style="font-weight:400; font-size:0.85rem;">Impact-Based Forecasting</small></h4>
                    </div>
                    <div class="solution-card-body">
                        <p>Met-WebGIS is the IES forecasting workstation — configured as a Decision Support System for Impact-based Forecasting. Fully developed and supported by IES with over 40 years of experience, it serves national meteorological organizations worldwide.</p>
                        <ul class="feature-list">
                            <li>Fetching, processing and display of all meteorological products</li>
                            <li>GRIB, alphanumeric, satellite and radar imagery management</li>
                            <li>Lightning data integration and display</li>
                            <li>Vertical and horizontal profiles, hodographs and tephigrams</li>
                            <li>Interactive 3D globe module for global navigation</li>
                            <li>3DV-Cube for multi-dimensional atmospheric analysis</li>
                            <li>WIS 2.0 and IWXXM compliant data exchange</li>
                        </ul>
                        <div class="mt-3">
                            <a href="met-webgis.php" class="btn-enquire" style="display:inline-flex; align-items:center; gap:6px; font-size:0.85rem; font-weight:700; color:#005baa; text-decoration:none; background:#eaf4fb; padding:8px 16px; border-radius:6px; transition:all 0.2s;"
                               onmouseover="this.style.background='#005baa'; this.style.color='#fff';"
                               onmouseout="this.style.background='#eaf4fb'; this.style.color='#005baa';">
                                <i class="bi bi-arrow-right-circle"></i> Met-WebGIS Product Page
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- CARD 2 — WAFS Aviation -->
            <div class="col-lg-4">
                <div class="solution-card">
                    <div class="solution-card-header teal">
                        <span class="partner-badge">IES Software</span>
                        <h4><i class="bi bi-airplane me-2"></i>WAFS-WebGIS<br><small style="font-weight:400; font-size:0.85rem;">Aviation Weather Services</small></h4>
                    </div>
                    <div class="solution-card-body">
                        <p>A SADIS-certified version of the IES WebGIS platform configured specifically for aviation weather assistance — delivering flight briefing, WAFS product display and OPMET data management via a standard web browser with no software installation required.</p>
                        <ul class="feature-list">
                            <li>UK-Met SADIS FTP workstation certified</li>
                            <li>Interfaces with SADIS and ISCS WAFS sources</li>
                            <li>BUFR data decoded to reproduce SIGWX T4 charts</li>
                            <li>Flight Plan Module for pilot pre-flight briefing</li>
                            <li>TAF, METAR, SIGMET in TAC, XML and IWXXM</li>
                            <li>Vertical cross-section display along planned routes</li>
                            <li>Automated flight folder generation</li>
                        </ul>
                        <div class="mt-3">
                            <a href="wafs-webgis.php" class="btn-enquire" style="display:inline-flex; align-items:center; gap:6px; font-size:0.85rem; font-weight:700; color:#087990; text-decoration:none; background:#e0f4f7; padding:8px 16px; border-radius:6px; transition:all 0.2s;"
                               onmouseover="this.style.background='#087990'; this.style.color='#fff';"
                               onmouseout="this.style.background='#e0f4f7'; this.style.color='#087990';">
                                <i class="bi bi-arrow-right-circle"></i> WAFS-WebGIS Product Page
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- CARD 3 — ARGOS MHEWS -->
            <div class="col-lg-4">
                <div class="solution-card">
                    <div class="solution-card-header orange">
                        <span class="partner-badge">HYDS Partner — Spain</span>
                        <h4><i class="bi bi-exclamation-triangle me-2"></i>HYDS ARGOS<br><small style="font-weight:400; font-size:0.85rem;">Multi-Hazard Early Warning System</small></h4>
                    </div>
                    <div class="solution-card-body">
                        <p>ARGOS was developed within the A4EU project framework — creating cutting-edge technology to enhance risk management of emergencies caused by weather-induced events. It provides solutions at continental, national and regional scales, already implemented in several European countries.</p>
                        <ul class="feature-list orange">
                            <li>Hydrometeorological Forecasts</li>
                            <li>Impact-based Forecasting at community level</li>
                            <li>Exposure &amp; Vulnerability assessment</li>
                            <li>Early Warning detection and trigger management</li>
                            <li>Dissemination of alerts to at-risk populations</li>
                            <li>Management Protocols for emergency response</li>
                            <li>Seamless harmonization across scales: continental, national, regional</li>
                        </ul>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>


<!-- ═══ MET-WEBGIS IBF DEEP DIVE ══════════════════════════════════════ -->
<section class="section projects" id="ibf">
    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-lg-6">
                <span class="sec-label">IES WebGIS</span>
                <h2>Impact-Based Forecasting with Met-WebGIS</h2>
                <div class="overview-highlight mb-4">
                    Met-WebGIS provides the <strong>Subjective Forecasting Workstation</strong> — the critical layer where an experienced forecaster's judgment transforms model outputs into actionable, impact-based products. The system integrates data from every available source into a single, web-based decision support environment.
                </div>
                <p class="text-muted">
                    Input for the workstation arrives in the form of model output (GRIB format), Alphanumeric OPMET data, Satellite Imagery, Radar Imagery, Radiosonde data and any other available data including Lightning, Microwave Radiometer Data and Wind Profiler data.
                </p>
                <p class="text-muted">
                    All generated products are web-enabled and accessible via any standard browser over Internet or LAN — with no proprietary software required at the end-user workstation.
                </p>
                <div class="d-flex flex-wrap gap-2 mt-3">
                    <a href="3d-globe.php" style="display:inline-flex; align-items:center; gap:6px; background:#fff; border:1.5px solid #b8d9ee; border-radius:20px; padding:6px 14px; font-size:0.82rem; font-weight:600; color:#052c65; text-decoration:none;">
                        <i class="bi bi-globe" style="color:#087990;"></i> 3D-Globe Module
                    </a>
                    <a href="3d-cube.php" style="display:inline-flex; align-items:center; gap:6px; background:#fff; border:1.5px solid #b8d9ee; border-radius:20px; padding:6px 14px; font-size:0.82rem; font-weight:600; color:#052c65; text-decoration:none;">
                        <i class="bi bi-box" style="color:#087990;"></i> 3DV-Cube Module
                    </a>
                    <a href="wafs-webgis.php" style="display:inline-flex; align-items:center; gap:6px; background:#fff; border:1.5px solid #b8d9ee; border-radius:20px; padding:6px 14px; font-size:0.82rem; font-weight:600; color:#052c65; text-decoration:none;">
                        <i class="bi bi-airplane" style="color:#087990;"></i> WAFS Aviation Version
                    </a>
                </div>
            </div>
            <div class="col-lg-6">
                <img src="/images/contentslide1.png" alt="Met-WebGIS Impact-Based Forecasting"
                     class="img-fluid rounded shadow-sm mb-3">
                <div class="card" style="border-left:5px solid #005baa;">
                    <div class="card-body" style="padding:20px;">
                        <h6 style="color:#052c65; margin-bottom:10px;"><i class="bi bi-layers me-2" style="color:#087990;"></i>Application Domains</h6>
                        <p class="text-muted mb-0" style="font-size:0.88rem;">
                            Met-WebGIS supports: Meteorology · Hydrology · Environment · Disaster Management · Road &amp; Rail Transport · Energy Production · Crop Management · Pollution Monitoring · Air Transportation
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>


<!-- ═══ ARGOS DEEP DIVE ═══════════════════════════════════════════════ -->
<section class="section bg-white" id="argos">
    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-lg-6 order-lg-2">
                <span class="sec-label orange">HYDS ARGOS — Partner System</span>
                <h2>ARGOS: The Early Warning Layer</h2>
                <div class="overview-highlight orange mb-4">
                    ARGOS helps organizations <strong>move the paradigm from reactive to proactive emergency management services</strong>. Developed within the A4EU project, it delivers cutting-edge technology for risk management of weather-induced emergencies at any scale.
                </div>
                <p class="text-muted">
                    The ARGOS platform is built around interconnected Central Node and National Node(s), enabling large-scale information sharing and highly localized warnings — including impacts and response protocols — in one integrated solution.
                </p>
                <p class="text-muted">
                    Droughts, floods, forest fires, air pollution, heat and cold waves, snowfalls — ARGOS covers every major hazard type, adapted to each region's specific risk profile and exposure.
                </p>
            </div>
            <div class="col-lg-6 order-lg-1">
                <!-- ARGOS FEATURES NUMBERED -->
                <div class="row g-3">
                    <div class="col-12">
                        <div class="argos-feature">
                            <div class="argos-num">1</div>
                            <div>
                                <h6>Hydrometeorological Forecasts</h6>
                                <p>Ingests and processes forecasts from national and regional NWP models to assess hydrometeorological conditions across the warning domain.</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-12">
                        <div class="argos-feature">
                            <div class="argos-num">2</div>
                            <div>
                                <h6>Impact-Based Forecasting</h6>
                                <p>Translates meteorological conditions into expected impacts on people, property and infrastructure — the core of modern warning systems.</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-12">
                        <div class="argos-feature">
                            <div class="argos-num">3</div>
                            <div>
                                <h6>Exposure &amp; Vulnerability</h6>
                                <p>Combines hazard information with exposure and vulnerability data to quantify and map risk for communities and critical assets.</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-12">
                        <div class="argos-feature">
                            <div class="argos-num">4</div>
                            <div>
                                <h6>Early Warning Detection</h6>
                                <p>Automated threshold monitoring and trigger management — detecting warning conditions and initiating the alert workflow in real time.</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-12">
                        <div class="argos-feature">
                            <div class="argos-num">5</div>
                            <div>
                                <h6>Dissemination of Alerts</h6>
                                <p>Multi-channel alert dissemination to government authorities, media, aviation, marine users and the general public via web, mobile and WMO CAP standard.</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-12">
                        <div class="argos-feature">
                            <div class="argos-num">6</div>
                            <div>
                                <h6>Management Protocols</h6>
                                <p>Structured emergency management protocols guide response activities — from initial alert through to all-clear — integrated directly into the ARGOS workflow.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>


<!-- ═══ ARGOS SCALES BAND ══════════════════════════════════════════════ -->
<section class="argos-scales-band">
    <div class="container">
        <div class="text-center mb-5">
            <span class="sec-label" style="color: #ffb347;">Operational Scales</span>
            <h2>ARGOS Coverage — Every Scale</h2>
            <p style="color:rgba(255,255,255,0.75); max-width:540px; margin:0 auto;">
                The ARGOS family of products enables seamless harmonization of emergency management across all operational scales — in a single integrated solution.
            </p>
        </div>
        <div class="row g-4 justify-content-center">
            <div class="col-sm-6 col-lg-3">
                <div class="scale-card">
                    <i class="bi bi-globe-americas"></i>
                    <h5>Continental</h5>
                    <p>Pan-regional hazard monitoring and cross-border alert coordination</p>
                </div>
            </div>
            <div class="col-sm-6 col-lg-3">
                <div class="scale-card">
                    <i class="bi bi-flag-fill"></i>
                    <h5>National</h5>
                    <p>Country-wide warning management at the national meteorological service level</p>
                </div>
            </div>
            <div class="col-sm-6 col-lg-3">
                <div class="scale-card">
                    <i class="bi bi-map-fill"></i>
                    <h5>Regional</h5>
                    <p>Province and state-level impact assessment with localized warning zones</p>
                </div>
            </div>
            <div class="col-sm-6 col-lg-3">
                <div class="scale-card">
                    <i class="bi bi-buildings-fill"></i>
                    <h5>Community</h5>
                    <p>Argos City and Argos Site deliver impact-specific warnings at the community and asset level</p>
                </div>
            </div>
        </div>
    </div>
</section>


<!-- ═══ HAZARD COVERAGE ═══════════════════════════════════════════════ -->
<section class="section bg-white">
    <div class="container">
        <div class="text-center mb-5">
            <span class="sec-label">Multi-Hazard Coverage</span>
            <h2>One System — Every Hazard</h2>
            <p class="text-muted" style="max-width:560px; margin:0 auto;">
                The MH-IbF-EWS solution covers all major weather-induced and environmental hazards — adapted to each country's specific risk profile and regional conditions.
            </p>
        </div>
        <div class="d-flex flex-wrap justify-content-center mb-5">
            <span class="hazard-chip"><i class="bi bi-water"></i> Floods</span>
            <span class="hazard-chip"><i class="bi bi-cloud-drizzle"></i> Droughts</span>
            <span class="hazard-chip"><i class="bi bi-fire"></i> Forest Fires</span>
            <span class="hazard-chip"><i class="bi bi-wind"></i> Air Pollution</span>
            <span class="hazard-chip"><i class="bi bi-thermometer-high"></i> Heat Waves</span>
            <span class="hazard-chip"><i class="bi bi-thermometer-low"></i> Cold Waves</span>
            <span class="hazard-chip"><i class="bi bi-snow2"></i> Heavy Snowfalls</span>
            <span class="hazard-chip"><i class="bi bi-lightning-charge"></i> Severe Storms</span>
            <span class="hazard-chip"><i class="bi bi-cloud-lightning-rain"></i> Flash Floods</span>
            <span class="hazard-chip"><i class="bi bi-tsunami"></i> Storm Surge</span>
            <span class="hazard-chip"><i class="bi bi-activity"></i> Landslides</span>
            <span class="hazard-chip"><i class="bi bi-broadcast-pin"></i> Dust Storms</span>
        </div>

        <!-- PROVEN DEPLOYMENT -->
        <div class="row g-4 justify-content-center">
            <div class="col-lg-10">
                <div class="card">
                    <div class="card-icon"><i class="bi bi-award-fill" style="font-size:45px; color:#c95e00;"></i></div>
                    <h3>Proven Deployment — Tonga Early Warning System</h3>
                    <p>In 2024–2025, IES and HYDS won a <strong>World Bank</strong> project to deliver a fully Integrated Forecasting Platform (IES Met-WebGIS) and ARGOS-based Early Warning System for the <strong>Tonga Meteorological Service (TMS)</strong>. Factory Acceptance Testing was completed in May 2025 and Site Acceptance Testing with user training was successfully completed by end of 2025.</p>
                    <p class="mb-0" style="font-size:0.88rem;">Beyond weather services, the platform also strengthens national resilience by supporting the rapid dissemination of <strong>tsunami warnings and volcanic information</strong>, helping protect lives, infrastructure and livelihoods across the Tonga island group.</p>
                </div>
            </div>
        </div>
    </div>
</section>


<!-- ═══ PARTNER SECTION ═══════════════════════════════════════════════ -->
<div class="partner-strip">
    <div class="container">
        <div class="row align-items-center g-4">
            <div class="col-md-auto text-center">
                <p class="text-muted mb-2" style="font-size:0.8rem; font-weight:700; text-transform:uppercase; letter-spacing:2px;">Solution Providers</p>
                <div class="d-flex gap-3 flex-wrap justify-content-center">
                    <div class="partner-logo-box">
                        <span style="font-weight:800; font-size:1.1rem; color:#052c65; letter-spacing:1px;">IES</span>
                        <span style="font-size:0.7rem; color:#778; margin-left:6px;">Montréal, Canada</span>
                    </div>
                    <div style="display:flex; align-items:center; color:#b8d9ee; font-size:1.4rem;">+</div>
                    <div class="partner-logo-box">
                        <span style="font-weight:800; font-size:1.1rem; color:#c95e00; letter-spacing:1px;">HYDS</span>
                        <span style="font-size:0.7rem; color:#778; margin-left:6px;">Spain</span>
                    </div>
                </div>
            </div>
            <div class="col-md">
                <p class="text-muted mb-0" style="font-size:0.9rem; line-height:1.7;">
                    Our group — <strong>IES (Canada) and HYDS (Spain)</strong> — brings extensive combined experience in all aspects of meteorology, hydrology and impact-based forecasting, including the implementation of the A4EU project and the deployment of web-based Forecasting Workstations for national meteorological services around the world.
                </p>
            </div>
            <div class="col-md-auto text-center">
                <a href="/info-electronics-systems-contact-us.php"
                   style="display:inline-flex; align-items:center; gap:8px; background:#c95e00; color:#fff; font-weight:700; font-size:0.88rem; padding:11px 22px; border-radius:7px; text-decoration:none; transition:background 0.2s;"
                   onmouseover="this.style.background='#a04800';"
                   onmouseout="this.style.background='#c95e00';">
                    <i class="bi bi-envelope"></i> Contact Us
                </a>
            </div>
        </div>
    </div>
</div>


<!-- ═══ HOW IT FITS TOGETHER ══════════════════════════════════════════ -->
<section class="section projects">
    <div class="container">
        <div class="text-center mb-5">
            <span class="sec-label">End-to-End Solution</span>
            <h2>How IES and HYDS Work Together</h2>
            <p class="text-muted" style="max-width:580px; margin:0 auto;">
                IES and HYDS deliver complementary, deeply integrated systems — covering the full chain from data ingestion to community-level impact alerting.
            </p>
        </div>
        <div class="card-grid">
            <div class="card">
                <div class="card-icon"><i class="bi bi-cloud-sun" style="font-size:45px; color:#005baa;"></i></div>
                <h3>Forecasting Workstation</h3>
                <p>IES Met-WebGIS provides the forecaster with a complete decision support environment — integrating all data sources, rendering georeferenced products and enabling impact-based analysis using 2D and 3D tools.</p>
            </div>
            <div class="card">
                <div class="card-icon"><i class="bi bi-diagram-3" style="font-size:45px; color:#005baa;"></i></div>
                <h3>Seamless Integration</h3>
                <p>Forecast outputs and impact assessments from Met-WebGIS feed directly into the ARGOS MHEWS — enabling the warning pipeline to operate as a single, coherent system from analysis to alert dissemination.</p>
            </div>
            <div class="card">
                <div class="card-icon"><i class="bi bi-bell-fill" style="font-size:45px; color:#c95e00;"></i></div>
                <h3>Community-Level Warnings</h3>
                <p>ARGOS translates forecast outputs into specific warnings tailored to communities, assets and infrastructure — including response protocols, exposure mapping and multi-channel alert delivery to authorities and the public.</p>
            </div>
            <div class="card">
                <div class="card-icon"><i class="bi bi-arrows-fullscreen" style="font-size:45px; color:#005baa;"></i></div>
                <h3>Scalable Architecture</h3>
                <p>The combined IES + HYDS solution operates across all scales — from small island nations like Tonga to large continental countries — with configurable Central Node and National Node architectures to match any deployment context.</p>
            </div>
            <div class="card">
                <div class="card-icon"><i class="bi bi-phone" style="font-size:45px; color:#005baa;"></i></div>
                <h3>Multi-Channel Alerting</h3>
                <p>ARGOS disseminates warnings through government portals, broadcast media, mobile push notifications and WMO CAP-compliant feeds — ensuring alerts reach at-risk populations through every available channel.</p>
            </div>
            <div class="card">
                <div class="card-icon"><i class="bi bi-patch-check" style="font-size:45px; color:#005baa;"></i></div>
                <h3>ISO-Certified Delivery</h3>
                <p>IES delivers every project under its ISO 9001:2015-certified Quality Management System — including Factory Acceptance Testing (FAT), Site Acceptance Testing (SAT) and on-site user training for all EWS deployments.</p>
            </div>
        </div>
    </div>
</section>


<!-- ═══ CTA ════════════════════════════════════════════════════════════ -->
<section class="cta-band">
    <div class="container text-center">
        <span class="sec-label" style="color:#ffb347;">EWS4All — IES &amp; HYDS</span>
        <h2 class="mb-3 mt-2">Ready to Build Your Early Warning System?</h2>
        <p class="mb-4" style="max-width:580px; margin:0 auto 32px;">
            Contact IES to discuss how our EWS4All solution — combining Met-WebGIS and HYDS ARGOS — can be deployed for your national meteorological service, civil protection agency or regional authority.
        </p>
        <div class="d-flex justify-content-center gap-3 flex-wrap">
            <a href="/info-electronics-systems-contact-us.php" class="btn-cta-white">
                <i class="bi bi-envelope me-2"></i>Contact Us
            </a>
            <a href="/info-electronics-systems-downloads.php" class="btn-cta-outline">
                <i class="bi bi-download me-2"></i>Download Corporate Brochure
            </a>
        </div>
    </div>
</section>

<?php include 'footer.php'; ?>
