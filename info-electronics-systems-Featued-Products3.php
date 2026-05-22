<?php include 'header.php'; ?>

<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
<style>
    /* ── HERO ── */
    .page-hero {
        background: linear-gradient(135deg, #001829 0%, #052c65 55%, #005baa 100%);
        padding: 56px 0 44px; position: relative; overflow: hidden;
    }
    .page-hero::after {
        content: ''; position: absolute; right: -60px; top: -60px;
        width: 340px; height: 340px; border-radius: 50%;
        border: 55px solid rgba(8,121,144,0.10); pointer-events: none;
    }
    .page-hero h1 { color: #fff; }
    .page-hero p.lead { color: rgba(255,255,255,0.80); max-width: 680px; }
    .breadcrumb-item a { color: #00c8ff; text-decoration: none; }
    .breadcrumb-item.active { color: rgba(255,255,255,0.55); }
    .breadcrumb-item + .breadcrumb-item::before { color: rgba(255,255,255,0.35); }

    /* ── LABELS ── */
    .sec-label {
        font-size: 0.72rem; font-weight: 700; letter-spacing: 3px;
        text-transform: uppercase; color: #087990; display: block; margin-bottom: 6px;
    }

    /* ── STICKY CATEGORY NAV ── */
    .cat-nav {
        position: sticky; top: 56px; z-index: 900;
        background: #fff; border-bottom: 2px solid #dce8f0;
    }
    .cat-nav-inner {
        display: flex; overflow-x: auto;
        max-width: 1300px; margin: 0 auto; padding: 0 5%;
        scrollbar-width: none;
    }
    .cat-nav-inner::-webkit-scrollbar { display: none; }
    .cat-nav-tab {
        display: inline-flex; align-items: center; gap: 8px;
        padding: 14px 22px; font-size: 0.85rem; font-weight: 600;
        color: #445; text-decoration: none; white-space: nowrap;
        border-bottom: 3px solid transparent;
        transition: color 0.2s, border-color 0.2s; flex-shrink: 0;
    }
    .cat-nav-tab.aviation:hover    { color: #0d6efd; border-bottom-color: #0d6efd; }
    .cat-nav-tab.road:hover        { color: #198754; border-bottom-color: #198754; }
    .cat-nav-tab.solar:hover       { color: #d97706; border-bottom-color: #d97706; }
    .cat-nav-tab.atmospheric:hover { color: #6f42c1; border-bottom-color: #6f42c1; }
    .cat-nav-tab.active-scroll { font-weight: 700; }

    /* ── CATEGORY SECTIONS ── */
    .cat-section { scroll-margin-top: 110px; padding: 72px 0; }
    .cat-section:nth-child(odd)  { background: #fff; }
    .cat-section:nth-child(even) { background: #f4f8fc; }

    /* ── ACCENT BAR ── */
    .accent-bar { width: 52px; height: 4px; border-radius: 2px; margin-bottom: 20px; }
    .accent-aviation    { background: #0d6efd; }
    .accent-road        { background: #198754; }
    .accent-solar       { background: #d97706; }
    .accent-atmospheric { background: #6f42c1; }

    /* ── CATEGORY ICON WRAP ── */
    .cat-icon-wrap {
        width: 70px; height: 70px; border-radius: 16px;
        display: flex; align-items: center; justify-content: center;
        font-size: 2rem; margin-bottom: 20px;
    }
    .icon-aviation    { background: #e8f0fe; color: #0d6efd; }
    .icon-road        { background: #eafaf0; color: #198754; }
    .icon-solar       { background: #fff8e1; color: #d97706; }
    .icon-atmospheric { background: #f3eeff; color: #6f42c1; }

    /* ── OVERVIEW HIGHLIGHT ── */
    .overview-highlight {
        border-radius: 0 8px 8px 0; padding: 22px 26px;
        font-size: 1rem; line-height: 1.75; color: #222;
        border-left: 5px solid;
    }
    .overview-highlight.aviation    { border-left-color: #0d6efd; background: #e8f0fe; }
    .overview-highlight.road        { border-left-color: #198754; background: #eafaf0; }
    .overview-highlight.solar       { border-left-color: #d97706; background: #fff8e1; }
    .overview-highlight.atmospheric { border-left-color: #6f42c1; background: #f3eeff; }

    /* ── FEATURE LIST ── */
    .feature-list { list-style: none; padding: 0; margin: 0; }
    .feature-list li {
        padding: 9px 0 9px 30px; position: relative;
        font-size: 0.93rem; border-bottom: 1px solid #edf3f8; color: #333;
    }
    .feature-list li:last-child { border-bottom: none; }
    .feature-list li::before {
        content: '\F26E'; font-family: 'Bootstrap Icons';
        position: absolute; left: 0; top: 9px; font-size: 1rem;
    }
    .feature-list.aviation li::before    { color: #0d6efd; }
    .feature-list.road li::before        { color: #198754; }
    .feature-list.solar li::before       { color: #d97706; }
    .feature-list.atmospheric li::before { color: #6f42c1; }

    /* ── SOLUTION PRODUCT CARDS ── */
    .solution-card {
        background: #fff; border-radius: 10px;
        box-shadow: 0 3px 16px rgba(0,50,100,0.09);
        padding: 22px 20px; height: 100%;
        transition: transform 0.22s, box-shadow 0.22s;
        border-top: 4px solid transparent;
    }
    .solution-card:hover { transform: translateY(-4px); box-shadow: 0 12px 30px rgba(0,50,100,0.15); }
    .solution-card.aviation    { border-top-color: #0d6efd; }
    .solution-card.road        { border-top-color: #198754; }
    .solution-card.solar       { border-top-color: #d97706; }
    .solution-card.atmospheric { border-top-color: #6f42c1; }
    .solution-card .sol-icon { font-size: 1.8rem; margin-bottom: 10px; display: block; }
    .solution-card.aviation    .sol-icon { color: #0d6efd; }
    .solution-card.road        .sol-icon { color: #198754; }
    .solution-card.solar       .sol-icon { color: #d97706; }
    .solution-card.atmospheric .sol-icon { color: #6f42c1; }
    .solution-card h5 { font-size: 0.97rem; font-weight: 700; color: #052c65; margin-bottom: 6px; }
    .solution-card p  { font-size: 0.86rem; color: #556; line-height: 1.6; margin: 0; }
    a.solution-card { cursor: pointer; color: inherit; }
    a.solution-card:hover { color: inherit; }

    /* ── APPLICATION CHIPS ── */
    .app-chip {
        display: inline-flex; align-items: center; gap: 7px;
        background: #fff; border-radius: 30px;
        padding: 7px 15px; font-size: 0.84rem; font-weight: 600;
        color: #052c65; margin: 4px 3px; transition: all 0.2s;
        border: 1.5px solid;
    }
    .app-chip.aviation    { border-color: #b8d0f8; }
    .app-chip.aviation:hover    { background: #0d6efd; color: #fff; border-color: #0d6efd; }
    .app-chip.road        { border-color: #b2dfc8; }
    .app-chip.road:hover        { background: #198754; color: #fff; border-color: #198754; }
    .app-chip.solar       { border-color: #f0d99a; }
    .app-chip.solar:hover       { background: #d97706; color: #fff; border-color: #d97706; }
    .app-chip.atmospheric { border-color: #d4bef8; }
    .app-chip.atmospheric:hover { background: #6f42c1; color: #fff; border-color: #6f42c1; }

    /* ── WHY CHOOSE BOX ── */
    .why-box {
        border-radius: 12px; padding: 28px 30px;
    }
    .why-box.aviation    { background: linear-gradient(135deg, #e8f0fe 0%, #cfe0fc 100%); border: 1px solid #b8d0f8; }
    .why-box.road        { background: linear-gradient(135deg, #eafaf0 0%, #c8eedd 100%); border: 1px solid #b2dfc8; }
    .why-box.solar       { background: linear-gradient(135deg, #fff8e1 0%, #fdecc8 100%); border: 1px solid #f0d99a; }
    .why-box.atmospheric { background: linear-gradient(135deg, #f3eeff 0%, #e2d2fc 100%); border: 1px solid #d4bef8; }
    .why-box h5 { font-weight: 700; margin-bottom: 14px; font-size: 1rem; }
    .why-box.aviation h5    { color: #0d3ba3; }
    .why-box.road h5        { color: #0a5232; }
    .why-box.solar h5       { color: #7a4000; }
    .why-box.atmospheric h5 { color: #3d1b7a; }
    .why-box ul { list-style: none; padding: 0; margin: 0; }
    .why-box ul li { padding: 7px 0 7px 28px; position: relative; font-size: 0.9rem; color: #334; border-bottom: 1px solid rgba(0,0,0,0.06); }
    .why-box ul li:last-child { border-bottom: none; }
    .why-box ul li::before { content: '\F26E'; font-family: 'Bootstrap Icons'; position: absolute; left: 0; top: 7px; font-size: 0.95rem; }
    .why-box.aviation    ul li::before { color: #0d6efd; }
    .why-box.road        ul li::before { color: #198754; }
    .why-box.solar       ul li::before { color: #d97706; }
    .why-box.atmospheric ul li::before { color: #6f42c1; }

    /* ── CTA BUTTONS ── */
    .btn-cat {
        display: inline-flex; align-items: center; gap: 8px;
        font-weight: 700; font-size: 0.9rem;
        padding: 11px 26px; border-radius: 7px;
        text-decoration: none; border: none; cursor: pointer;
        transition: all 0.22s; margin-top: 6px;
    }
    .btn-cat-primary.aviation    { background: #0d6efd; color: #fff; }
    .btn-cat-primary.aviation:hover    { background: #0a58ca; color: #fff; }
    .btn-cat-primary.road        { background: #198754; color: #fff; }
    .btn-cat-primary.road:hover        { background: #146c43; color: #fff; }
    .btn-cat-primary.solar       { background: #d97706; color: #fff; }
    .btn-cat-primary.solar:hover       { background: #b45309; color: #fff; }
    .btn-cat-primary.atmospheric { background: #6f42c1; color: #fff; }
    .btn-cat-primary.atmospheric:hover { background: #59339d; color: #fff; }
    .btn-cat-outline { background: transparent; border: 2px solid currentColor; }
    .btn-cat-outline.aviation    { color: #0d6efd; }
    .btn-cat-outline.aviation:hover    { background: #0d6efd; color: #fff; }
    .btn-cat-outline.road        { color: #198754; }
    .btn-cat-outline.road:hover        { background: #198754; color: #fff; }
    .btn-cat-outline.solar       { color: #d97706; }
    .btn-cat-outline.solar:hover       { background: #d97706; color: #fff; }
    .btn-cat-outline.atmospheric { color: #6f42c1; }
    .btn-cat-outline.atmospheric:hover { background: #6f42c1; color: #fff; }

    /* ── STATS BAND ── */
    .stats-band { background: linear-gradient(135deg, #052c65 0%, #005baa 100%); padding: 44px 0; }
    .stat-item { text-align: center; color: #fff; }
    .stat-item .stat-number { font-size: 2.6rem; font-weight: 700; line-height: 1; color: #00c8ff; }
    .stat-item .stat-label  { font-size: 0.88rem; color: rgba(255,255,255,0.75); margin-top: 6px; }

    /* ── OVERVIEW GRID (intro) ── */
    .category-overview-card {
        background: #fff; border-radius: 10px;
        box-shadow: 0 3px 16px rgba(0,50,100,0.09);
        padding: 28px 22px; height: 100%;
        transition: transform 0.22s, box-shadow 0.22s;
        text-decoration: none; display: block; color: inherit;
        border-top: 4px solid;
    }
    .category-overview-card:hover { transform: translateY(-5px); box-shadow: 0 12px 32px rgba(0,50,100,0.16); color: inherit; }
    .category-overview-card.aviation    { border-top-color: #0d6efd; }
    .category-overview-card.road        { border-top-color: #198754; }
    .category-overview-card.solar       { border-top-color: #d97706; }
    .category-overview-card.atmospheric { border-top-color: #6f42c1; }
    .category-overview-card .ov-icon { font-size: 2.4rem; margin-bottom: 14px; display: block; }
    .category-overview-card.aviation    .ov-icon { color: #0d6efd; }
    .category-overview-card.road        .ov-icon { color: #198754; }
    .category-overview-card.solar       .ov-icon { color: #d97706; }
    .category-overview-card.atmospheric .ov-icon { color: #6f42c1; }
    .category-overview-card h4 { font-size: 1.05rem; font-weight: 700; color: #052c65; margin-bottom: 8px; }
    .category-overview-card p  { font-size: 0.88rem; color: #556; line-height: 1.6; margin: 0; }

    /* ── GLOBAL CTA BAND ── */
    .cta-band { background: linear-gradient(135deg, #052c65 0%, #005baa 100%); padding: 56px 0; }
    .cta-band h2 { color: #fff; }
    .cta-band p  { color: rgba(255,255,255,0.80); }
    .btn-cta-white {
        background: #fff; color: #052c65; font-weight: 700; border: none;
        padding: 12px 32px; border-radius: 6px;
        transition: background 0.2s, color 0.2s;
        text-decoration: none; display: inline-block;
    }
    .btn-cta-white:hover { background: #00c8ff; color: #fff; }
    .btn-cta-outline-white {
        border: 2px solid rgba(255,255,255,0.7); color: #fff; font-weight: 600;
        background: transparent; padding: 11px 30px; border-radius: 6px;
        transition: all 0.2s; text-decoration: none; display: inline-block;
    }
    .btn-cta-outline-white:hover { background: #fff; color: #052c65; }
</style>


<!-- ═══ HERO ═══════════════════════════════════════════════════════════ -->
<section class="page-hero">
    <div class="container position-relative">
        <nav aria-label="breadcrumb" class="mb-3">
            <ol class="breadcrumb mb-0" style="background:transparent; padding:0;">
                <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                <li class="breadcrumb-item"><a href="instruments-and-sensors.php">Instruments &amp; Sensors</a></li>
                <li class="breadcrumb-item active">Solutions by Application</li>
            </ol>
        </nav>
        <h1 class="mb-3">Solutions by Application</h1>
        <p class="lead">Explore our instrumentation and monitoring solutions organized by application — from airport weather systems and road condition sensors to solar energy monitoring and atmospheric research.</p>
    </div>
</section>


<!-- ═══ STICKY CATEGORY NAV ═══════════════════════════════════════════ -->
<nav class="cat-nav">
    <div class="cat-nav-inner">
        <a class="cat-nav-tab aviation"    href="#aviation">    <i class="bi bi-airplane"></i>         Aviation Weather</a>
        <a class="cat-nav-tab road"        href="#road">        <i class="bi bi-sign-turn-right"></i>  Road Weather / RWIS</a>
        <a class="cat-nav-tab solar"       href="#solar">       <i class="bi bi-sun"></i>              Solar &amp; Renewable</a>
        <a class="cat-nav-tab atmospheric" href="#atmospheric"> <i class="bi bi-broadcast-pin"></i>    Atmospheric Research</a>
    </div>
</nav>


<!-- ═══ INTRO OVERVIEW ════════════════════════════════════════════════ -->
<section class="section bg-white">
    <div class="container">
        <div class="text-center mb-5">
            <span class="sec-label">Application Categories</span>
            <h2>Find the Right Solution for Your Needs</h2>
            <p class="text-muted" style="max-width:600px; margin:0 auto;">
                IES partners with world-leading manufacturers to supply state-of-the-art instruments across four major application domains. Explore each category for capabilities, featured products and use cases.
            </p>
        </div>
        <div class="card-grid">

            <a class="category-overview-card aviation" href="#aviation">
                <i class="bi bi-airplane ov-icon"></i>
                <h4>Aviation Weather Systems</h4>
                <p>AWOS, ceilometers, visibility sensors and integrated aviation weather for airports and aerodromes — FAA and ICAO compliant.</p>
            </a>

            <a class="category-overview-card road" href="#road">
                <i class="bi bi-sign-turn-right ov-icon"></i>
                <h4>Road Weather / RWIS</h4>
                <p>Fixed and mobile road weather systems for surface condition monitoring, highway visibility and winter road management.</p>
            </a>

            <a class="category-overview-card solar" href="#solar">
                <i class="bi bi-sun ov-icon"></i>
                <h4>Solar Energy &amp; Renewable Monitoring</h4>
                <p>ISO 9060-compliant pyranometers, solar trackers and irradiance monitoring systems for PV performance and energy research.</p>
            </a>

            <a class="category-overview-card atmospheric" href="#atmospheric">
                <i class="bi bi-broadcast-pin ov-icon"></i>
                <h4>Atmospheric Research &amp; Climate</h4>
                <p>Microwave radiometers, radar wind profilers, SODARs and greenhouse gas analyzers for research-grade atmospheric monitoring.</p>
            </a>

        </div>
    </div>
</section>


<!-- ═══ STATS BAND ════════════════════════════════════════════════════ -->
<section class="stats-band">
    <div class="container">
        <div class="row g-4 justify-content-center">
            <div class="col-6 col-md-3">
                <div class="stat-item">
                    <div class="stat-number">7+</div>
                    <div class="stat-label">Instrument Partners Worldwide</div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="stat-item">
                    <div class="stat-number">4</div>
                    <div class="stat-label">Application Domains</div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="stat-item">
                    <div class="stat-number">40+</div>
                    <div class="stat-label">Years of Instrumentation Experience</div>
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


<!-- ═══════════════════════════════════════════════════════════════════
     SECTION 1 — AVIATION WEATHER SYSTEMS
════════════════════════════════════════════════════════════════════ -->
<section class="cat-section" id="aviation">
    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-lg-6">
                <div class="accent-bar accent-aviation"></div>
                <div class="cat-icon-wrap icon-aviation"><i class="bi bi-airplane"></i></div>
                <span class="sec-label">Application 01</span>
                <h2>Aviation Weather Systems for Airports &amp; Aerodromes</h2>

                <div class="overview-highlight aviation mb-4">
                    Accurate and reliable weather data is critical for safe and efficient aviation operations. Our aviation weather systems provide <strong>real-time monitoring of wind, visibility, cloud height and atmospheric conditions</strong>, supporting airport operations, flight safety and regulatory compliance. Designed for deployment in both major airports and remote aerodromes, our solutions meet <strong>FAA and ICAO standards</strong>.
                </div>

                <h5 style="color:#052c65; font-weight:700; margin-bottom:12px;">Key Capabilities</h5>
                <ul class="feature-list aviation mb-4">
                    <li>Real-time automated weather observations (AWOS)</li>
                    <li>Cloud base and ceiling detection (LIDAR ceilometry)</li>
                    <li>Visibility and present weather monitoring</li>
                    <li>High-precision wind speed and direction measurement</li>
                    <li>Fully integrated aviation weather systems</li>
                </ul>

                <h5 style="color:#052c65; font-weight:700; margin-bottom:12px;">Applications</h5>
                <div class="mb-4">
                    <span class="app-chip aviation"><i class="bi bi-airplane-engines"></i> Regional &amp; International Airports</span>
                    <span class="app-chip aviation"><i class="bi bi-geo-alt-fill"></i> Remote Aerodromes &amp; Heliports</span>
                    <span class="app-chip aviation"><i class="bi bi-tools"></i> Aviation Weather Modernization</span>
                    <span class="app-chip aviation"><i class="bi bi-shield-fill"></i> Military &amp; Defence Aviation</span>
                </div>

                <div class="d-flex gap-3 flex-wrap">
                    <a href="/info-electronics-systems-contact-us.php" class="btn-cat btn-cat-primary aviation">
                        <i class="bi bi-send"></i> Request a Quote
                    </a>
                    <a href="/info-electronics-systems-contact-us.php" class="btn-cat btn-cat-outline aviation">
                        <i class="bi bi-person-lines-fill"></i> Speak with a Specialist
                    </a>
                </div>
            </div>

            <div class="col-lg-6">
                <h5 style="color:#052c65; font-weight:700; margin-bottom:18px;">Featured Solutions</h5>
                <div class="row g-3 mb-4">
                    <div class="col-sm-6">
                        <a href="/osi-awos-av.php" class="solution-card aviation text-decoration-none d-block">
                            <i class="bi bi-broadcast sol-icon"></i>
                            <h5>AWOS-AV System</h5>
                            <p>FAA-certified automated weather observation system for airports and aerodromes.</p>
                        </a>
                    </div>
                    <div class="col-sm-6">
                        <a href="/lufft-chm-ceilometer.php" class="solution-card aviation text-decoration-none d-block">
                            <i class="bi bi-cloud-fill sol-icon"></i>
                            <h5>CHM Ceilometer</h5>
                            <p>LIDAR-based cloud height detection up to 15 km. Precision ceiling measurement for aviation safety.</p>
                        </a>
                    </div>
                    <div class="col-sm-6">
                        <a href="/osi-owi430.php" class="solution-card aviation text-decoration-none d-block">
                            <i class="bi bi-eye-fill sol-icon"></i>
                            <h5>OWI-430 Visibility Sensor</h5>
                            <p>High-accuracy visibility and precipitation detection — present weather discrimination.</p>
                        </a>
                    </div>
                    <div class="col-sm-6">
                        <a href="/osi-windobserver2.php" class="solution-card aviation text-decoration-none d-block">
                            <i class="bi bi-wind sol-icon"></i>
                            <h5>WindObserver II</h5>
                            <p>Ultrasonic wind sensor for aviation — no moving parts, minimal maintenance requirements.</p>
                        </a>
                    </div>
                </div>

                <div class="why-box aviation">
                    <h5><i class="bi bi-patch-check-fill me-2" style="color:#0d6efd;"></i>Why Choose Our Aviation Solutions</h5>
                    <ul>
                        <li>Multi-brand, best-in-class instrumentation (OSI, Lufft and others)</li>
                        <li>Proven performance in harsh Canadian and international environments</li>
                        <li>Scalable — from single sensors to full AWOS networks</li>
                        <li>Expertise in aviation and atmospheric monitoring since 1981</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</section>


<!-- ═══════════════════════════════════════════════════════════════════
     SECTION 2 — ROAD WEATHER / RWIS
════════════════════════════════════════════════════════════════════ -->
<section class="cat-section" id="road">
    <div class="container">
        <div class="row align-items-center g-5">

            <div class="col-lg-6 order-lg-2">
                <div class="accent-bar accent-road"></div>
                <div class="cat-icon-wrap icon-road"><i class="bi bi-sign-turn-right"></i></div>
                <span class="sec-label" style="color:#198754;">Application 02</span>
                <h2>Road Weather Information Systems (RWIS) &amp; Road Condition Sensors</h2>

                <div class="overview-highlight road mb-4">
                    Road weather conditions directly impact transportation safety and operational efficiency. Our RWIS solutions provide <strong>real-time data on road surface conditions, weather and visibility</strong> to support winter maintenance, traffic management and infrastructure monitoring.
                </div>

                <h5 style="color:#052c65; font-weight:700; margin-bottom:12px;">Key Capabilities</h5>
                <ul class="feature-list road mb-4">
                    <li>Road surface condition detection — water, ice and snow</li>
                    <li>Mobile and fixed RWIS solutions for any deployment context</li>
                    <li>Visibility monitoring for highways and critical corridors</li>
                    <li>All-in-one weather measurement for transportation networks</li>
                    <li>Real-time data integration for decision support systems</li>
                </ul>

                <h5 style="color:#052c65; font-weight:700; margin-bottom:12px;">Applications</h5>
                <div class="mb-4">
                    <span class="app-chip road"><i class="bi bi-map-fill"></i> Highway &amp; Road Networks</span>
                    <span class="app-chip road"><i class="bi bi-snow2"></i> Winter Maintenance Fleets</span>
                    <span class="app-chip road"><i class="bi bi-building-fill"></i> Provincial Transportation Agencies</span>
                    <span class="app-chip road"><i class="bi bi-cpu-fill"></i> Smart Transportation Systems</span>
                </div>

                <div class="d-flex gap-3 flex-wrap">
                    <a href="/info-electronics-systems-contact-us.php" class="btn-cat btn-cat-primary road">
                        <i class="bi bi-tag-fill"></i> Request Pricing
                    </a>
                    <a href="/info-electronics-systems-contact-us.php" class="btn-cat btn-cat-outline road">
                        <i class="bi bi-person-lines-fill"></i> Talk to an RWIS Expert
                    </a>
                </div>
            </div>

            <div class="col-lg-6 order-lg-1">
                <h5 style="color:#052c65; font-weight:700; margin-bottom:18px;">Featured Solutions</h5>
                <div class="row g-3 mb-4">
                    <div class="col-sm-6">
                        <a href="/lufft-marwis.php" class="solution-card road text-decoration-none d-block">
                            <i class="bi bi-truck sol-icon"></i>
                            <h5>MARWIS Mobile Road Sensor</h5>
                            <p>Real-time road condition measurement for maintenance vehicles and mobile fleet deployments.</p>
                        </a>
                    </div>
                    <div class="col-sm-6">
                        <a href="/lufft-ws800.php" class="solution-card road text-decoration-none d-block">
                            <i class="bi bi-thermometer-half sol-icon"></i>
                            <h5>WS800 Compact Weather Sensor</h5>
                            <p>All-in-one compact weather monitoring — wind, temperature, humidity and pressure in one unit.</p>
                        </a>
                    </div>
                    <div class="col-sm-6">
                        <a href="/osi-owi430.php" class="solution-card road text-decoration-none d-block">
                            <i class="bi bi-eye-fill sol-icon"></i>
                            <h5>OWI-430 Visibility Sensor</h5>
                            <p>Visibility and precipitation monitoring for highway safety and fog warning applications.</p>
                        </a>
                    </div>
                    <div class="col-sm-6">
                        <a href="/info-electronics-systems-contact-us.php" class="solution-card road text-decoration-none d-block">
                            <i class="bi bi-hdd-network-fill sol-icon"></i>
                            <h5>Fixed RWIS Stations</h5>
                            <p>Permanent road weather monitoring infrastructure for critical highway corridors and bridges.</p>
                        </a>
                    </div>
                </div>

                <div class="why-box road">
                    <h5><i class="bi bi-patch-check-fill me-2" style="color:#198754;"></i>Why Choose Our RWIS Solutions</h5>
                    <ul>
                        <li>Mobile + stationary monitoring options for any deployment scenario</li>
                        <li>High-accuracy sensors proven in harsh winter environments</li>
                        <li>Integration-ready for smart traffic and ITS platforms</li>
                        <li>Trusted by transportation agencies and road authorities</li>
                    </ul>
                </div>
            </div>

        </div>
    </div>
</section>


<!-- ═══════════════════════════════════════════════════════════════════
     SECTION 3 — SOLAR ENERGY & RENEWABLE MONITORING
════════════════════════════════════════════════════════════════════ -->
<section class="cat-section" id="solar">
    <div class="container">
        <div class="row align-items-center g-5">

            <div class="col-lg-6">
                <div class="accent-bar accent-solar"></div>
                <div class="cat-icon-wrap icon-solar"><i class="bi bi-sun"></i></div>
                <span class="sec-label" style="color:#d97706;">Application 03</span>
                <h2>Solar Radiation Sensors &amp; Monitoring Systems for PV Performance</h2>

                <div class="overview-highlight solar mb-4">
                    Accurate solar radiation measurement is essential for optimizing photovoltaic performance and ensuring reliable energy production. Our solar monitoring solutions include <strong>ISO 9060-compliant pyranometers and high-precision solar trackers</strong>, designed for solar farms, research facilities and environmental monitoring applications.
                </div>

                <h5 style="color:#052c65; font-weight:700; margin-bottom:12px;">Key Capabilities</h5>
                <ul class="feature-list solar mb-4">
                    <li>High-accuracy solar irradiance measurement (GHI, DNI, DHI)</li>
                    <li>ISO Class A, B and C pyranometers for every accuracy requirement</li>
                    <li>Two-axis solar tracking systems for direct normal irradiance</li>
                    <li>Long-term stability and calibration traceability</li>
                    <li>Integration with PV performance monitoring systems</li>
                </ul>

                <h5 style="color:#052c65; font-weight:700; margin-bottom:12px;">Applications</h5>
                <div class="mb-4">
                    <span class="app-chip solar"><i class="bi bi-lightning-charge-fill"></i> Utility-Scale Solar Farms</span>
                    <span class="app-chip solar"><i class="bi bi-graph-up-arrow"></i> PV Performance Monitoring</span>
                    <span class="app-chip solar"><i class="bi bi-flask-fill"></i> Research Laboratories</span>
                    <span class="app-chip solar"><i class="bi bi-globe-americas"></i> Environmental &amp; Climate Monitoring</span>
                </div>

                <div class="d-flex gap-3 flex-wrap">
                    <a href="/info-electronics-systems-contact-us.php" class="btn-cat btn-cat-primary solar">
                        <i class="bi bi-send"></i> Request a Quote
                    </a>
                    <a href="/info-electronics-systems-downloads.php" class="btn-cat btn-cat-outline solar">
                        <i class="bi bi-download"></i> Download Brochure
                    </a>
                </div>
            </div>

            <div class="col-lg-6">
                <h5 style="color:#052c65; font-weight:700; margin-bottom:18px;">Featured Solutions</h5>
                <div class="row g-3 mb-4">
                    <div class="col-sm-6">
                        <a href="/eko-ms80-pyranometer.php" class="solution-card solar text-decoration-none d-block">
                            <i class="bi bi-brightness-high-fill sol-icon"></i>
                            <h5>MS-80 Pyranometer</h5>
                            <p>ISO 9060 Class A — the reference standard for GHI measurement at professional monitoring sites.</p>
                        </a>
                    </div>
                    <div class="col-sm-6">
                        <a href="/eko-ms60-pyranometer.php" class="solution-card solar text-decoration-none d-block">
                            <i class="bi bi-sun sol-icon"></i>
                            <h5>MS-60 Pyranometer</h5>
                            <p>ISO 9060 Class B — excellent performance for PV monitoring, agriculture and operational networks.</p>
                        </a>
                    </div>
                    <div class="col-sm-6">
                        <a href="/eko-ms40-pyranometer.php" class="solution-card solar text-decoration-none d-block">
                            <i class="bi bi-cloud-sun-fill sol-icon"></i>
                            <h5>MS-40 Pyranometer</h5>
                            <p>ISO 9060 Class C — cost-effective irradiance measurement for distributed monitoring networks.</p>
                        </a>
                    </div>
                    <div class="col-sm-6">
                        <a href="/eko-str21g-solar-tracker.php" class="solution-card solar text-decoration-none d-block">
                            <i class="bi bi-arrow-repeat sol-icon"></i>
                            <h5>STR-21G Solar Tracker</h5>
                            <p>High-precision two-axis tracking — GPS-synchronized positioning for pyrheliometer and DNI measurement.</p>
                        </a>
                    </div>
                </div>

                <div class="why-box solar">
                    <h5><i class="bi bi-patch-check-fill me-2" style="color:#d97706;"></i>Why Choose Our Solar Solutions</h5>
                    <ul>
                        <li>Industry-leading accuracy and full ISO 9060 compliance</li>
                        <li>Designed for long-term unattended outdoor deployment</li>
                        <li>Trusted in global solar energy and climate projects</li>
                        <li>Full range from entry-level to WMO reference-grade instruments</li>
                    </ul>
                </div>
            </div>

        </div>
    </div>
</section>


<!-- ═══════════════════════════════════════════════════════════════════
     SECTION 4 — ATMOSPHERIC RESEARCH & CLIMATE MONITORING
════════════════════════════════════════════════════════════════════ -->
<section class="cat-section" id="atmospheric">
    <div class="container">
        <div class="row align-items-center g-5">

            <div class="col-lg-6 order-lg-2">
                <div class="accent-bar accent-atmospheric"></div>
                <div class="cat-icon-wrap icon-atmospheric"><i class="bi bi-broadcast-pin"></i></div>
                <span class="sec-label" style="color:#6f42c1;">Application 04</span>
                <h2>Atmospheric Monitoring &amp; Climate Research Instrumentation</h2>

                <div class="overview-highlight atmospheric mb-4">
                    Advanced atmospheric measurements are essential for climate research, weather forecasting and environmental monitoring. Our instrumentation provides <strong>high-resolution data on temperature profiles, wind fields, greenhouse gases and atmospheric composition</strong>, supporting research networks and government programs.
                </div>

                <h5 style="color:#052c65; font-weight:700; margin-bottom:12px;">Key Capabilities</h5>
                <ul class="feature-list atmospheric mb-4">
                    <li>Vertical atmospheric profiling — temperature, humidity and wind</li>
                    <li>Greenhouse gas and stable isotope analysis</li>
                    <li>Boundary layer and turbulence monitoring</li>
                    <li>High-altitude atmospheric sensing without radiosondes</li>
                    <li>Integration into national research and monitoring networks</li>
                </ul>

                <h5 style="color:#052c65; font-weight:700; margin-bottom:12px;">Applications</h5>
                <div class="mb-4">
                    <span class="app-chip atmospheric"><i class="bi bi-snow"></i> Climate Research Programs</span>
                    <span class="app-chip atmospheric"><i class="bi bi-mortarboard-fill"></i> Universities &amp; Research Institutes</span>
                    <span class="app-chip atmospheric"><i class="bi bi-flag-fill"></i> Government Meteorological Agencies</span>
                    <span class="app-chip atmospheric"><i class="bi bi-tree-fill"></i> Environmental Monitoring Networks</span>
                </div>

                <div class="d-flex gap-3 flex-wrap">
                    <a href="/info-electronics-systems-contact-us.php" class="btn-cat btn-cat-primary atmospheric">
                        <i class="bi bi-person-lines-fill"></i> Speak with a Research Specialist
                    </a>
                    <a href="/info-electronics-systems-contact-us.php" class="btn-cat btn-cat-outline atmospheric">
                        <i class="bi bi-pencil-fill"></i> Request a Custom Solution
                    </a>
                </div>
            </div>

            <div class="col-lg-6 order-lg-1">
                <h5 style="color:#052c65; font-weight:700; margin-bottom:18px;">Featured Solutions</h5>
                <div class="row g-3 mb-4">
                    <div class="col-sm-6">
                        <a href="/radiometrics-mp3000a.php" class="solution-card atmospheric text-decoration-none d-block">
                            <i class="bi bi-reception-4 sol-icon"></i>
                            <h5>MP-3000A Microwave Radiometer</h5>
                            <p>Temperature profiling up to ~10 km — continuous unattended operation without radiosondes.</p>
                        </a>
                    </div>
                    <div class="col-sm-6">
                        <a href="/radiometrics-xbs-bl-profiler.php" class="solution-card atmospheric text-decoration-none d-block">
                            <i class="bi bi-layers-fill sol-icon"></i>
                            <h5>Radar Wind Profilers</h5>
                            <p>Wind measurement up to ~16 km altitude — RAPTOR® boundary layer and tropospheric configurations.</p>
                        </a>
                    </div>
                    <div class="col-sm-6">
                        <a href="/radiometrics-awp4500-sodar.php" class="solution-card atmospheric text-decoration-none d-block">
                            <i class="bi bi-arrow-up-circle-fill sol-icon"></i>
                            <h5>AWP-4500 SODAR</h5>
                            <p>Boundary-layer wind profiling using acoustic remote sensing — ideal for wind energy and air quality.</p>
                        </a>
                    </div>
                    <div class="col-sm-6">
                        <a href="/picarro-g2401-analyzer.php" class="solution-card atmospheric text-decoration-none d-block">
                            <i class="bi bi-wind sol-icon"></i>
                            <h5>Picarro Gas Analyzers</h5>
                            <p>Ultra-high precision GHG measurement using CRDS technology — CO₂, CH₄, N₂O, H₂O and isotopes.</p>
                        </a>
                    </div>
                </div>

                <div class="why-box atmospheric">
                    <h5><i class="bi bi-patch-check-fill me-2" style="color:#6f42c1;"></i>Why Choose Our Research Solutions</h5>
                    <ul>
                        <li>Research-grade accuracy and reliability for long-term programs</li>
                        <li>Trusted by global research institutions and meteorological agencies</li>
                        <li>Full atmospheric measurement capability from surface to stratosphere</li>
                        <li>Scalable — from single instruments to full national networks</li>
                    </ul>
                </div>
            </div>

        </div>
    </div>
</section>


<!-- ═══ GLOBAL CTA ════════════════════════════════════════════════════ -->
<section class="cta-band">
    <div class="container text-center">
        <h2 class="mb-3">Not Sure Which Solution Fits Your Needs?</h2>
        <p class="mb-4" style="max-width:560px; margin:0 auto 32px;">
            Contact our team to discuss your monitoring requirements. We'll recommend the right instruments, partners and system configuration for your application.
        </p>
        <div class="d-flex justify-content-center gap-3 flex-wrap">
            <a href="/info-electronics-systems-contact-us.php" class="btn-cta-white">
                <i class="bi bi-envelope me-2"></i>Contact Us
            </a>
            <a href="/partners.php" class="btn-cta-outline-white">
                <i class="bi bi-people me-2"></i>View Our Partners
            </a>
        </div>
    </div>
</section>


<script>
// Highlight active category tab on scroll
const tabs     = document.querySelectorAll('.cat-nav-tab');
const sections = document.querySelectorAll('.cat-section[id]');

const observer = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
        if (entry.isIntersecting) {
            tabs.forEach(t => t.classList.remove('active-scroll'));
            const match = document.querySelector('.cat-nav-tab[href="#' + entry.target.id + '"]');
            if (match) {
                match.classList.add('active-scroll');
                match.scrollIntoView({ behavior: 'smooth', block: 'nearest', inline: 'center' });
            }
        }
    });
}, { rootMargin: '-20% 0px -60% 0px' });

sections.forEach(s => observer.observe(s));
</script>

<?php include 'footer.php'; ?>
