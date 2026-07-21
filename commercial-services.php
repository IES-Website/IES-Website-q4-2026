<?php include 'header.php'; ?>

<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
<style>
    /* ── HERO ── */
    .page-hero { background: linear-gradient(135deg, #001829 0%, #052c65 60%, #005baa 100%); padding: 56px 0 44px; position: relative; overflow: hidden; }
    .page-hero::after { content: ''; position: absolute; right: -60px; top: -60px; width: 340px; height: 340px; border-radius: 50%; border: 55px solid rgba(8,121,144,0.10); pointer-events: none; }
    .page-hero h1 { color: #fff; }
    .page-hero p.lead { color: rgba(255,255,255,0.80); max-width: 660px; }
    .breadcrumb-item a { color: #00c8ff; text-decoration: none; }
    .breadcrumb-item.active { color: rgba(255,255,255,0.55); }
    .breadcrumb-item + .breadcrumb-item::before { color: rgba(255,255,255,0.35); }

    /* ── LABELS ── */
    .sec-label { font-size: 0.72rem; font-weight: 700; letter-spacing: 3px; text-transform: uppercase; color: #087990; display: block; margin-bottom: 6px; }

    /* ── STICKY SECTOR NAV ── */
    .sector-nav {
        position: sticky;
        top: 5px;
        z-index: 900;
        background: rgba(255, 255, 255, 0.85);
        border-bottom: 2px solid rgba(220, 232, 240, 0.8);
       
    }
    .sector-nav-inner {
        display: flex;
        overflow-x: auto;
        max-width: 1300px;
        margin: 0 auto;
        padding: 0 5%;
        scrollbar-width: none;
    }
    .sector-nav-inner::-webkit-scrollbar { display: none; }
    .sector-nav-tab {
        display: inline-flex; align-items: center; gap: 8px;
        padding: 14px 22px;
        font-size: 0.88rem; font-weight: 600;
        color: #445; text-decoration: none;
        white-space: nowrap;
        border-bottom: 3px solid transparent;
        transition: color 0.2s, border-color 0.2s;
        flex-shrink: 0;
    }
    .sector-nav-tab.aviation:hover    { color: #0d6efd; border-bottom-color: #0d6efd; }
    .sector-nav-tab.agriculture:hover { color: #198754; border-bottom-color: #198754; }
    .sector-nav-tab.energy:hover      { color: #d97706; border-bottom-color: #d97706; }
    .sector-nav-tab.insurance:hover   { color: #6f42c1; border-bottom-color: #6f42c1; }
    .sector-nav-tab.recreation:hover  { color: #d63384; border-bottom-color: #d63384; }

    /* ── SECTOR SECTIONS ── */
    .sector-section { scroll-margin-top: 110px; padding: 72px 0; }
    .sector-section:nth-child(odd)  { background: #fff; }
    .sector-section:nth-child(even) { background: #f4f8fc; }

    /* ── ACCENT BAR ── */
    .accent-bar { width: 48px; height: 4px; border-radius: 2px; margin-bottom: 12px;}
    .aviation-bar    { background: #0d6efd; }
    .agriculture-bar { background: #198754; }
    .energy-bar      { background: #d97706; }
    .insurance-bar   { background: #6f42c1; }
    .recreation-bar  { background: #d63384; }

    /* ── SECTOR ICON ── */
    .sector-icon-wrap {
        width: 70px; height: 70px; border-radius: 16px;
        display: flex; align-items: center; justify-content: center;
        font-size: 2rem; margin-bottom: 20px;
    }
    .aviation-icon    { background: #e8f0fe; color: #0d6efd; }
    .agriculture-icon { background: #eafaf0; color: #198754; }
    .energy-icon      { background: #fff8e1; color: #d97706; }
    .insurance-icon   { background: #f3eeff; color: #6f42c1; }
    .recreation-icon  { background: #fdf2f8; color: #d63384; }

    /* ── FEATURE LIST ── */
    .feature-list { list-style: none; padding: 0; margin: 0; }
    .feature-list li {
        padding: 9px 0 9px 30px; position: relative;
        font-size: 0.93rem; border-bottom: 1px solid #edf3f8; color: #333;
    }
    .feature-list li:last-child { border-bottom: none; }
    .feature-list li::before {
        content: none; font-family: 'Bootstrap Icons';
        position: absolute; left: 0; top: 9px; color: #087990; font-size: 1rem;
    }

    /* ── OVERVIEW HIGHLIGHT ── */
    .overview-highlight {
        border-radius: 0 8px 8px 0; padding: 22px 26px;
        font-size: 1rem; line-height: 1.75; color: #222;
        border-left: 5px solid;
    }
    .overview-highlight.aviation    { border-left-color: #0d6efd; background: #e8f0fe; }
    .overview-highlight.agriculture { border-left-color: #198754; background: #eafaf0; }
    .overview-highlight.energy      { border-left-color: #d97706; background: #fff8e1; }
    .overview-highlight.insurance   { border-left-color: #6f42c1; background: #f3eeff; }
    .overview-highlight.recreation  { border-left-color: #d63384; background: #fdf2f8; }

    /* ── LEARN MORE BUTTON ── */
    .btn-sector {
        display: inline-flex; align-items: center; gap: 8px;
        font-weight: 700; font-size: 0.88rem;
        padding: 11px 24px; border-radius: 7px;
        text-decoration: none; border: 2px solid;
        transition: all 0.2s; margin-top: 24px;
    }
    .btn-sector.aviation    { color: #0d6efd; border-color: #0d6efd; }
    .btn-sector.aviation:hover    { background: #0d6efd; color: #fff; }
    .btn-sector.agriculture { color: #198754; border-color: #198754; }
    .btn-sector.agriculture:hover { background: #198754; color: #fff; }
    .btn-sector.energy      { color: #d97706; border-color: #d97706; }
    .btn-sector.energy:hover      { background: #d97706; color: #fff; }
    .btn-sector.insurance   { color: #6f42c1; border-color: #6f42c1; }
    .btn-sector.insurance:hover   { background: #6f42c1; color: #fff; }
    .btn-sector.recreation  { color: #d63384; border-color: #d63384; }
    .btn-sector.recreation:hover  { background: #d63384; color: #fff; }

    /* ── SECTOR IMAGE ── */
    .sector-img {
        width: 100%; border-radius: 10px;
        box-shadow: 0 4px 24px rgba(0,50,100,0.14);
        object-fit: cover; height: 340px; display: block;
    }

    /* ── PRODUCT CHIPS ── */
    .product-chip {
        display: inline-flex; align-items: center; gap: 7px;
        background: #fff; border: 1.5px solid #b8d9ee; border-radius: 30px;
        padding: 6px 15px; font-size: 0.82rem; font-weight: 600;
        color: #052c65; margin: 4px 3px;
        text-decoration: none; transition: all 0.2s;
    }
    .product-chip:hover { background: #005baa; color: #fff; border-color: #005baa; }
    .product-chip i { color: #087990; font-size: 0.9rem; }
    .product-chip:hover i { color: #fff; }

    /* ── CTA ── */
    .cta-band { background: linear-gradient(135deg, #052c65 0%, #005baa 100%); padding: 56px 0; }
    .cta-band h2 { color: #fff; }
    .cta-band p { color: rgba(255,255,255,0.80); }
    .btn-cta-white { background: #fff; color: #052c65; font-weight: 700; border: none; padding: 12px 32px; border-radius: 6px; transition: background 0.2s, color 0.2s; text-decoration: none; display: inline-block; }
    .btn-cta-white:hover { background: #00c8ff; color: #fff; }
    .btn-cta-outline { border: 2px solid rgba(255,255,255,0.7); color: #fff; font-weight: 600; background: transparent; padding: 11px 30px; border-radius: 6px; transition: all 0.2s; text-decoration: none; display: inline-block; }
    .btn-cta-outline:hover { background: #fff; color: #052c65; }
</style>


<!-- ═══ HERO ══════════════════════════════════════════════════════════ -->
<section class="page-hero">
    <div class="container position-relative">
        <nav aria-label="breadcrumb" class="mb-3">
            <ol class="breadcrumb mb-0" style="background:transparent; padding:0;">
                <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                <li class="breadcrumb-item active">Commercial Services</li>
            </ol>
        </nav>
        <h1 class="mb-3">Commercial Services</h1>
        <p class="lead">IES delivers weather intelligence, decision support systems and environmental monitoring solutions to commercial industries that depend on accurate, timely meteorological information.</p>
    </div>
</section>


<!-- ═══ STICKY SECTOR NAV ═════════════════════════════════════════════ -->
<nav class="sector-nav">
    <div class="sector-nav-inner">
        <a class="sector-nav-tab aviation"    href="#aviation">   <i class="bi bi-airplane"></i>         Aviation</a>
        <a class="sector-nav-tab agriculture" href="#agriculture"><i class="bi bi-flower1"></i>          Agriculture</a>
        <a class="sector-nav-tab energy"      href="#energy">     <i class="bi bi-lightning-charge"></i> Energy</a>
        <a class="sector-nav-tab insurance"   href="#insurance">  <i class="bi bi-shield-check"></i>     Insurance &amp; Financial</a>
        <a class="sector-nav-tab recreation"  href="#recreation"> <i class="bi bi-camera-video"></i>     Recreation</a>
    </div>
</nav>


<!-- ═══════════════════════════════════════════════════════════════════
     SECTOR 1 — AVIATION
════════════════════════════════════════════════════════════════════ -->
<section class="sector-section" id="aviation">
    <div class="container">
        <div class="row align-items-start g-5">

            <div class="col-lg-6">
                <div class="accent-bar aviation-bar"></div>
                <div class="sector-icon-wrap aviation-icon"><i class="bi bi-airplane"></i></div>
                <span class="sec-label">Sector 01</span>
                <h2>Aviation</h2>

                <div class="overview-highlight aviation mb-4">
                    IES developed the WebGIS package as a generic viewer and handler of geographical information-based data for environmental applications. Configured as a <strong>Decision Support System for weather aviation assistance</strong>, it operates as a fully web-based three-tier client/server application — no proprietary software installation required on the end-user workstation.
                </div>

                <p class="text-muted">
                    Our aviation weather products cover the full range of aeronautical meteorological data — from SADIS-sourced WAFS charts and BUFR/GRIB fields to OPMET bulletins, TAF, METAR and SIGMET — displayed in tabular and graphical formats with automated alerting for user-specified conditions.
                </p>

                <ul class="feature-list mt-3">
                    <li>WAFS-WebGIS: UK-Met SADIS FTP workstation certified</li>
                    <li>Met-WebGIS: meteorological data integration and processing platform</li>
                    <li>3D-Globe module with GRIB wind animation and parameter overlay</li>
                    <li>Flight Plan Module for route weather briefing and folder generation</li>
                    <li>METAR, TAF, SIGMET, AIRMET in TAC, XML and IWXXM formats</li>
                    <li>IWXXM data decoded to reproduce SIGWX equivalent charts</li>
                    <li>Vertical cross-section display along a planned route</li>
                    <li>SaaS cloud or dedicated on-premise deployment</li>
                </ul>

                <div class="mt-4">
                    <p class="text-muted mb-2" style="font-size:0.85rem; font-weight:600; text-transform:uppercase; letter-spacing:1.5px;">Relevant Products</p>
                    <a class="product-chip" href="wafs-webgis.php"><i class="bi bi-airplane"></i> WAFS-WebGIS</a>
                    <a class="product-chip" href="met-webgis.php"><i class="bi bi-cloud-sun"></i> Met-WebGIS</a>
                    <a class="product-chip" href="info-electronics-systems-Featued-Products4.php"><i class="bi bi-globe"></i> OSI</a>
                     <a class="product-chip" href="info-electronics-systems-Featued-Products4.php"><i class="bi bi-airplane"></i> Lufft</a>
                </div>

               
            </div>

            <div class="col-lg-6">
                <img src="images/commerical-aviation.jpg" alt="IES Aviation Weather Systems"
                     class="sector-img" onerror="this.src='images/commerical-aviation.jpg'">
            </div>

        </div>
    </div>
</section>


<!-- ═══════════════════════════════════════════════════════════════════
     SECTOR 2 — AGRICULTURE
════════════════════════════════════════════════════════════════════ -->
<section class="sector-section" id="agriculture">
    <div class="container">
        <div class="row align-items-start g-5">

            <div class="col-lg-6 order-lg-2">
                <div class="accent-bar agriculture-bar"></div>
                <div class="sector-icon-wrap agriculture-icon"><i class="bi bi-flower1"></i></div>
                <span class="sec-label" style="color:#198754;">Sector 02</span>
                <h2>Agriculture</h2>

                <div class="overview-highlight agriculture mb-4">
                    IES provides the agriculture industry with <strong>weather and climate information suitable for planning and decision making</strong> — site-specific forecasts, real-time observations and historical data that assist growers, farmers and producers in making timely business decisions.
                </div>

                <p class="text-muted">
                    Products of interest include meteorological variables, weather forecasts, historical data archives, customized alerts and warnings, and climate and weather reports — all delivered via a web-based platform accessible from any browser. IES integrates AWS station networks, satellite-derived datasets, NWP model outputs and lightning observations into a single agricultural decision support environment.
                </p>

                <ul class="feature-list mt-3">
                    <li>Site-specific weather forecast and now-cast for field operations</li>
                    <li>Real-time agrometeorological station network monitoring</li>
                    <li>Historical weather data archive access and extraction</li>
                    <li>Customized frost, drought and heat stress alerts and warnings</li>
                    <li>Satellite-derived soil moisture and vegetation index display</li>
                    <li>Irrigation scheduling decision support</li>
                    <li>Seasonal outlook and climate report generation</li>
                    <li>Lightning and severe weather alerting for field safety</li>
                </ul>

                <div class="mt-4">
                    <p class="text-muted mb-2" style="font-size:0.85rem; font-weight:600; text-transform:uppercase; letter-spacing:1.5px;">Relevant Products</p>
                    <a class="product-chip" href="met-webgis.php"><i class="bi bi-cloud-sun"></i> Met-WebGIS</a>
                    <a class="product-chip" href=""><i class="bi bi-sun"></i> Davis Instruments</a>
                 
                </div>

            </div>

            <div class="col-lg-6 order-lg-1">
                <img src="images/commerical-agri.jpg" alt="IES Agriculture Weather Services"
                     class="sector-img" onerror="this.src='images/commerical-agri.jpg'">
            </div>

        </div>
    </div>
</section>


<!-- ═══════════════════════════════════════════════════════════════════
     SECTOR 3 — ENERGY
════════════════════════════════════════════════════════════════════ -->
<section class="sector-section" id="energy">
    <div class="container">
        <div class="row align-items-start g-5">

            <div class="col-lg-6">
                <div class="accent-bar energy-bar"></div>
                <div class="sector-icon-wrap energy-icon"><i class="bi bi-lightning-charge"></i></div>
                <span class="sec-label" style="color:#d97706;">Sector 03</span>
                <h2>Energy</h2>

                <div class="overview-highlight energy mb-4">
                    Energy &amp; Utilities Custom Weather Services (CWSs) represent a <strong>powerful tool for the energy and utility industry</strong> — providing prompt, accurate short-term now-casting and forecasting so companies can effectively make decisions in power generation, transmission, distribution planning and unplanned disruptions.
                </div>

                <p class="text-muted">
                    Information provided by IES Energy CWSs increases operational efficiency by enabling corrections to electricity demand predictions, protecting infrastructure, managing assets and supporting market transaction decisions. Our platform integrates solar irradiance sensors, wind profilers and NWP model outputs into a unified energy weather dashboard.
                </p>

                <ul class="feature-list mt-3">
                    <li>Accurate now-casting for power generation and transmission decisions</li>
                    <li>Solar irradiance monitoring: GHI, DNI and DHI product generation</li>
                    <li>Wind speed, direction and shear profiling at turbine heights</li>
                    <li>Short-range and day-ahead renewable energy production forecasting</li>
                    <li>Electricity demand prediction correction and market transaction support</li>
                    <li>Severe weather alerting for grid and infrastructure protection</li>
                    <li>Asset management and energy savings weather intelligence</li>
                    <li>Integration with EKO, Lufft and Radiometrics instruments</li>
                </ul>

                <div class="mt-4">
                    <p class="text-muted mb-2" style="font-size:0.85rem; font-weight:600; text-transform:uppercase; letter-spacing:1.5px;">Relevant Products</p>
                    <a class="product-chip" href="met-webgis.php"><i class="bi bi-cloud-sun"></i> Met-WebGIS</a>
                    <a class="product-chip" href="info-electronics-systems-Featued-Products4.php"><i class="bi bi-sun"></i> EKO Solar Instruments</a>
                         <a class="product-chip" href="info-electronics-systems-Featued-Products4.php"><i class="bi bi-sun"></i> Davis Instruments</a>
                 
                </div>

               
            </div>

            <div class="col-lg-6">
                <img src="images/commercial-energy.jpg" alt="IES Energy Weather Monitoring"
                     class="sector-img" onerror="this.src='images/commercial-energy.jpg'">
            </div>

        </div>
    </div>
</section>


<!-- ═══════════════════════════════════════════════════════════════════
     SECTOR 4 — INSURANCE & FINANCIAL
════════════════════════════════════════════════════════════════════ -->
<section class="sector-section" id="insurance">
    <div class="container">
        <div class="row align-items-start g-5">

            <div class="col-lg-6 order-lg-2">
                <div class="accent-bar insurance-bar"></div>
                <div class="sector-icon-wrap insurance-icon"><i class="bi bi-shield-check"></i></div>
                <span class="sec-label" style="color:#6f42c1;">Sector 04</span>
                <h2>Insurance &amp; Financial</h2>

                <div class="overview-highlight insurance mb-4">
                    IES weather systems assist the <strong>banking, financial and insurance sectors</strong> in assessing weather impact across lending, asset management, property &amp; casualty, and life &amp; annuities — with primary focus on agricultural insurance companies that play a decisive role in protecting farmers.
                </div>

                <p class="text-muted">
                    With IES Custom Weather Services, financial and insurance companies can better assess the provision of insurance protection and financial benefits to farmers against adverse weather incidence — including deficit and excess rainfall, extreme temperatures, humidity, flooding and drought. Our certified historical weather data systems provide the independently verifiable records that parametric products require.
                </p>

                <ul class="feature-list mt-3">
                    <li>Agricultural insurance weather assessment and verification</li>
                    <li>Adverse weather event monitoring: rainfall, temperature and humidity extremes</li>
                    <li>Historical weather archive access for claims processing</li>
                    <li>Parametric trigger index data feeds (wind, precipitation, temperature)</li>
                    <li>Multi-hazard monitoring: flood, hail, lightning, drought</li>
                    <li>Geospatial event footprint mapping for loss adjustment</li>
                    <li>Data export in standard formats for actuarial integration</li>
                    <li>Custom weather reporting for policy documentation</li>
                </ul>
  <div class="mt-4">
                    <p class="text-muted mb-2" style="font-size:0.85rem; font-weight:600; text-transform:uppercase; letter-spacing:1.5px;">Relevant Products</p>
                    <a class="product-chip" href="met-webgis.php"><i class="bi bi-cloud-sun"></i> Met-WebGIS</a>
                         <a class="product-chip" href="info-electronics-systems-Featued-Products4.php"><i class="bi bi-sun"></i> Davis Instruments</a>
                  <a class="product-chip" href="info-electronics-systems-Featued-Products4.php"><i class="bi bi-cloud-sun"></i> Lufft</a>
                 <a class="product-chip" href="info-electronics-systems-Featued-Products4.php"><i class="bi bi-cloud-sun"></i> Siap+Micros</a>
                </div>
                
            </div>

            <div class="col-lg-6 order-lg-1">
                <img src="images/commercial-insurance.jpg" alt="IES Insurance and Financial Weather Services"
                     class="sector-img" onerror="this.src='images/commercial-insurance.jpg'">
            </div>

        </div>
    </div>
</section>


<!-- ═══════════════════════════════════════════════════════════════════
     SECTOR 5 — RECREATION & ENTERTAINMENT
════════════════════════════════════════════════════════════════════ -->
<section class="sector-section" id="recreation">
    <div class="container">
        <div class="row align-items-start g-5">

            <div class="col-lg-6">
                <div class="accent-bar recreation-bar"></div>
                <div class="sector-icon-wrap recreation-icon"><i class="bi bi-camera-video"></i></div>
                <span class="sec-label" style="color:#d63384;">Sector 05</span>
                <h2>Recreation &amp; Entertainment</h2>

                <div class="overview-highlight recreation mb-4">
                    IES Custom Weather Services provide <strong>weather now-cast and forecast to media agencies and the recreation industry</strong> on an hourly, daily, weekly and yearly basis — so that broadcasters, organizers, logistics operators and the general public can plan and prepare for day-to-day activities and special events of any scale.
                </div>

                <p class="text-muted">
                    From broadcast-ready 2D and 3D weather visualizations to animated forecast products for digital and social platforms, IES delivers the visual quality and data accuracy that professional media weather demands. Our WebGIS platform and 3D-Globe module provide media producers with compelling, technically accurate displays accessible from any production workstation.
                </p>

                <ul class="feature-list mt-3">
                    <li>Hourly, daily, weekly and seasonal weather now-cast and forecast</li>
                    <li>Broadcast-quality 2D weather map and overlay generation</li>
                    <li>3D-Globe interactive display for on-air and digital use</li>
                    <li>Animated forecast products and time-loop animations</li>
                    <li>Event weather planning for organizers and logistics operators</li>
                    <li>Public-facing weather portal and web publishing tools</li>
                    <li>Customizable map backgrounds, colour palettes and branding</li>
                    <li>High-resolution image and PDF export for print and broadcast</li>
                </ul>

                <div class="mt-4">
                    <p class="text-muted mb-2" style="font-size:0.85rem; font-weight:600; text-transform:uppercase; letter-spacing:1.5px;">Relevant Products</p>
                   
                    <a class="product-chip" href="met-webgis.php"><i class="bi bi-cloud-sun"></i> Met-WebGIS</a>
                     <a class="product-chip" href="info-electronics-systems-Featued-Products4.php"><i class="bi bi-sun"></i> Davis Instruments</a>
                </div>

              
            </div>

            <div class="col-lg-6">
                <img src="images/commercial-entertainment.jpg" alt="IES Recreation and Entertainment Weather Services"
                     class="sector-img" onerror="this.src='images/commercial-entertainment.jpg'">
            </div>

        </div>
    </div>
</section>


<!-- ═══ CTA ═══════════════════════════════════════════════════════════ -->
<section class="cta-band">
    <div class="container text-center">
        <h2 class="mb-3">Ready to Put Weather Data to Work?</h2>
        <p class="mb-4" style="max-width:560px; margin:0 auto 32px;">
            Contact us to discuss your sector's requirements or request a live demonstration of any IES commercial weather solution.
        </p>
        <div class="d-flex justify-content-center gap-3 flex-wrap">
            <a href="info-electronics-systems-contact-us.php" class="btn-cta-white">
                <i class="bi bi-envelope me-2"></i>Contact Us
            </a>
            <a href="info-electronics-systems-downloads.php" class="btn-cta-outline">
                <i class="bi bi-download me-2"></i>Download Corporate Brochure
            </a>
        </div>
    </div>
</section>

<?php include 'footer.php'; ?>
