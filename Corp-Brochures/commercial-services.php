<?php include 'header.php'; ?>

<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
<style>
    .page-hero { background: linear-gradient(135deg, #001829 0%, #052c65 60%, #005baa 100%); padding: 56px 0 44px; position: relative; overflow: hidden; }
    .page-hero::after { content: ''; position: absolute; right: -60px; top: -60px; width: 340px; height: 340px; border-radius: 50%; border: 55px solid rgba(8,121,144,0.10); pointer-events: none; }
    .page-hero h1 { color: #fff; }
    .page-hero p.lead { color: rgba(255,255,255,0.80); max-width: 660px; }
    .breadcrumb-item a { color: #00c8ff; text-decoration: none; }
    .breadcrumb-item.active { color: rgba(255,255,255,0.55); }
    .breadcrumb-item + .breadcrumb-item::before { color: rgba(255,255,255,0.35); }

    .sec-label { font-size: 0.72rem; font-weight: 700; letter-spacing: 3px; text-transform: uppercase; color: #087990; display: block; margin-bottom: 6px; }

    .overview-highlight {
        border-left: 5px solid #005baa; background: #eaf4fb;
        border-radius: 0 8px 8px 0; padding: 22px 26px;
        font-size: 1rem; line-height: 1.75; color: #222;
    }

    /* SECTOR NAV TABS */
    .sector-tabs {
        display: flex; flex-wrap: wrap; gap: 10px;
        margin-bottom: 50px; justify-content: center;
    }
    .sector-tab {
        display: inline-flex; align-items: center; gap: 8px;
        background: #fff; border: 2px solid #b8d9ee;
        border-radius: 8px; padding: 10px 20px;
        font-size: 0.88rem; font-weight: 600; color: #052c65;
        text-decoration: none; transition: all 0.2s;
        cursor: pointer;
    }
    .sector-tab:hover, .sector-tab.active {
        background: #005baa; color: #fff;
        border-color: #005baa;
    }
    .sector-tab i { font-size: 1rem; }
    .sector-tab:hover i, .sector-tab.active i { color: #fff; }

    /* SERVICE DETAIL SECTIONS */
    .service-section { padding: 70px 0; }
    .service-section:nth-child(odd)  { background: #fff; }
    .service-section:nth-child(even) { background: #f4f8fc; }

    .service-icon-wrap {
        width: 70px; height: 70px; border-radius: 16px;
        background: #eaf4fb; color: #005baa;
        display: flex; align-items: center; justify-content: center;
        font-size: 2rem; margin-bottom: 20px; flex-shrink: 0;
    }

    /* FEATURE LIST */
    .feature-list { list-style: none; padding: 0; margin: 0; }
    .feature-list li {
        padding: 9px 0 9px 30px; position: relative;
        font-size: 0.93rem; border-bottom: 1px solid #edf3f8; color: #333;
    }
    .feature-list li:last-child { border-bottom: none; }
    .feature-list li::before {
        content: '\F26E'; font-family: 'Bootstrap Icons';
        position: absolute; left: 0; top: 9px; color: #087990; font-size: 1rem;
    }

    /* USE CASE CHIPS */
    .use-chip {
        display: inline-flex; align-items: center; gap: 7px;
        background: #fff; border: 1.5px solid #b8d9ee; border-radius: 30px;
        padding: 7px 16px; font-size: 0.85rem; font-weight: 600;
        color: #052c65; margin: 5px 4px; transition: all 0.2s;
    }
    .use-chip:hover { background: #005baa; color: #fff; border-color: #005baa; }
    .use-chip i { color: #087990; }
    .use-chip:hover i { color: #fff; }

    /* DATA HIGHLIGHT BAND */
    .stats-band { background: linear-gradient(135deg, #052c65 0%, #005baa 100%); padding: 48px 0; }
    .stat-item { text-align: center; color: #fff; }
    .stat-item .stat-number { font-size: 2.6rem; font-weight: 700; line-height: 1; color: #00c8ff; }
    .stat-item .stat-label { font-size: 0.88rem; color: rgba(255,255,255,0.75); margin-top: 6px; }

    /* SECTOR CARDS ON OVERVIEW */
    .sector-card {
        background: #fff; border-radius: 10px;
        box-shadow: 0 3px 16px rgba(0,50,100,0.09);
        transition: transform 0.22s, box-shadow 0.22s;
        height: 100%; overflow: hidden;
        border-top: 4px solid transparent;
    }
    .sector-card:hover { transform: translateY(-5px); box-shadow: 0 12px 32px rgba(0,50,100,0.16); }
    .sector-card.aviation    { border-top-color: #0d6efd; }
    .sector-card.agriculture { border-top-color: #198754; }
    .sector-card.energy      { border-top-color: #ffc107; }
    .sector-card.insurance   { border-top-color: #6f42c1; }
    .sector-card.entertainment { border-top-color: #d63384; }
    .sector-card-body { padding: 28px 24px; }
    .sector-card-body .sector-icon { font-size: 2.8rem; margin-bottom: 14px; display: block; }
    .sector-card.aviation    .sector-icon { color: #0d6efd; }
    .sector-card.agriculture .sector-icon { color: #198754; }
    .sector-card.energy      .sector-icon { color: #ffc107; }
    .sector-card.insurance   .sector-icon { color: #6f42c1; }
    .sector-card.entertainment .sector-icon { color: #d63384; }
    .sector-card-body h4 { font-size: 1.1rem; font-weight: 700; color: #052c65; margin-bottom: 10px; }
    .sector-card-body p { font-size: 0.91rem; color: #556; line-height: 1.65; margin-bottom: 16px; }
    .sector-card-footer {
        padding: 14px 24px; background: #f8fbfe;
        border-top: 1px solid #dce8f0;
    }
    .sector-card-footer a {
        font-size: 0.85rem; font-weight: 600;
        color: #005baa; text-decoration: none;
        display: inline-flex; align-items: center; gap: 6px;
    }
    .sector-card-footer a:hover { color: #087990; }

    /* SECTION ANCHOR SCROLL OFFSET */
    .section-anchor { scroll-margin-top: 80px; }

    /* CTA */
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
        <p class="lead">IES delivers weather data integration, decision support systems and environmental monitoring solutions to commercial industries that depend on accurate, timely meteorological information.</p>
    </div>
</section>


<!-- ═══ OVERVIEW ══════════════════════════════════════════════════════ -->
<section class="section bg-white">
    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-lg-6">
                <span class="sec-label">Commercial Applications</span>
                <h2>Weather Intelligence for Industry</h2>
                <div class="overview-highlight mb-4">
                    Building on over 40 years of expertise in meteorological systems, IES extends its <strong>WebGIS platform and data integration capabilities</strong> to commercial sectors where weather intelligence drives critical decisions, risk management and operational efficiency.
                </div>
                <p class="text-muted">
                    From aviation pre-flight briefing systems to agricultural yield forecasting, renewable energy optimization and catastrophe risk modelling — IES adapts its proven software products and technical expertise to the specific data, visualization and alerting requirements of each commercial sector.
                </p>
                <p class="text-muted">
                    All IES commercial systems are web-enabled, accessible via any standard browser, and can be deployed as dedicated on-premise installations or as cloud-hosted SaaS subscriptions.
                </p>
            </div>
            <div class="col-lg-6">
                <!-- Sector quick-nav tabs -->
                <div class="sector-tabs" style="justify-content:flex-start;">
                    <a class="sector-tab" href="#aviation"><i class="bi bi-airplane"></i> Aviation</a>
                    <a class="sector-tab" href="#agriculture"><i class="bi bi-flower1"></i> Agriculture</a>
                    <a class="sector-tab" href="#energy"><i class="bi bi-lightning-charge"></i> Energy</a>
                    <a class="sector-tab" href="#insurance"><i class="bi bi-shield-check"></i> Insurance</a>
                    <a class="sector-tab" href="#entertainment"><i class="bi bi-camera-video"></i> Entertainment</a>
                </div>
            </div>
        </div>
    </div>
</section>


<!-- ═══ STATS BAND ════════════════════════════════════════════════════ -->
<section class="stats-band">
    <div class="container">
        <div class="row g-4 justify-content-center">
            <div class="col-6 col-md-3">
                <div class="stat-item">
                    <div class="stat-number">5</div>
                    <div class="stat-label">Commercial Sectors Served</div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="stat-item">
                    <div class="stat-number">40+</div>
                    <div class="stat-label">Years of Weather Expertise</div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="stat-item">
                    <div class="stat-number">12+</div>
                    <div class="stat-label">Countries Deployed</div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="stat-item">
                    <div class="stat-number">ISO</div>
                    <div class="stat-label">9001:2015 Certified</div>
                </div>
            </div>
        </div>
    </div>
</section>


<!-- ═══ SECTOR OVERVIEW CARDS ════════════════════════════════════════ -->
<section class="section projects">
    <div class="container">
        <div class="text-center mb-5">
            <span class="sec-label">Sectors We Serve</span>
            <h2>Commercial Industry Solutions</h2>
            <p class="text-muted" style="max-width:580px; margin:0 auto;">
                IES applies its meteorological data expertise to commercial industries that rely on accurate, timely weather intelligence.
            </p>
        </div>
        <div class="card-grid">

            <div class="sector-card aviation">
                <div class="sector-card-body">
                    <i class="bi bi-airplane sector-icon"></i>
                    <h4>Aviation</h4>
                    <p>SADIS-certified pre-flight briefing systems, OPMET data services, route weather folders and real-time aeronautical weather display for airlines, charter operators and fixed-base operators.</p>
                </div>
                <div class="sector-card-footer">
                    <a href="#aviation"><i class="bi bi-arrow-down-circle"></i> Learn More</a>
                </div>
            </div>

            <div class="sector-card agriculture">
                <div class="sector-card-body">
                    <i class="bi bi-flower1 sector-icon"></i>
                    <h4>Agriculture</h4>
                    <p>Precision agricultural weather monitoring, crop-specific decision support, frost and drought alerts, soil moisture integration and agrometeorological product generation for agribusinesses and cooperatives.</p>
                </div>
                <div class="sector-card-footer">
                    <a href="#agriculture"><i class="bi bi-arrow-down-circle"></i> Learn More</a>
                </div>
            </div>

            <div class="sector-card energy">
                <div class="sector-card-body">
                    <i class="bi bi-lightning-charge sector-icon"></i>
                    <h4>Energy</h4>
                    <p>Solar irradiance and wind resource assessment, NWP-driven energy production forecasting, grid operations weather support and renewable energy site monitoring for utilities and independent power producers.</p>
                </div>
                <div class="sector-card-footer">
                    <a href="#energy"><i class="bi bi-arrow-down-circle"></i> Learn More</a>
                </div>
            </div>

            <div class="sector-card insurance">
                <div class="sector-card-body">
                    <i class="bi bi-shield-check sector-icon"></i>
                    <h4>Insurance</h4>
                    <p>Catastrophe weather event monitoring, post-event weather data retrieval, parametric insurance data feeds and historical weather analysis for insurers, reinsurers and loss adjusters.</p>
                </div>
                <div class="sector-card-footer">
                    <a href="#insurance"><i class="bi bi-arrow-down-circle"></i> Learn More</a>
                </div>
            </div>

            <div class="sector-card entertainment">
                <div class="sector-card-body">
                    <i class="bi bi-camera-video sector-icon"></i>
                    <h4>Entertainment &amp; Media</h4>
                    <p>Broadcast-ready weather visualization, 2D and 3D graphical weather product generation, animated weather display for TV networks, digital platforms and public-facing media services.</p>
                </div>
                <div class="sector-card-footer">
                    <a href="#entertainment"><i class="bi bi-arrow-down-circle"></i> Learn More</a>
                </div>
            </div>

        </div>
    </div>
</section>


<!-- ═══════════════════════════════════════════════════════════════════
     SECTOR 1: AVIATION
════════════════════════════════════════════════════════════════════ -->
<section class="service-section section-anchor" id="aviation">
    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-lg-6">
                <div class="service-icon-wrap">
                    <i class="bi bi-airplane"></i>
                </div>
                <span class="sec-label">Sector 01</span>
                <h2>Aviation</h2>
                <p class="text-muted">
                    IES has over 40 years of experience providing aviation weather systems to national meteorological services, airlines and airport operators across more than 12 countries. Our WAFS-WebGIS platform, certified compliant with UK-Met <strong>SADIS FTP workstation</strong> evaluation criteria, is directly applicable to commercial aviation operators requiring professional aeronautical weather services.
                </p>
                <p class="text-muted">
                    From automated flight folder generation and SIGWX chart display to METAR/TAF retrieval and en-route weather briefing, IES delivers everything a commercial flight department needs in a single browser-accessible platform — with no software installation required.
                </p>
                <ul class="feature-list mt-3">
                    <li>SADIS-certified web-based aviation briefing system</li>
                    <li>Automated flight folder and route weather package generation</li>
                    <li>METAR, TAF, SIGMET, AIRMET in TAC, XML and IWXXM formats</li>
                    <li>WAFS SIGWX and Wind/Temperature chart display</li>
                    <li>BUFR and GRIB field rendering with vertical cross-sections</li>
                    <li>En-route weather forecast along planned flight routes</li>
                    <li>Multi-airport route planning and weather management</li>
                    <li>SaaS (cloud) or on-premise deployment options</li>
                </ul>
            </div>
            <div class="col-lg-6">
                <img src="/images/contentslide2.png" alt="IES Aviation Weather System"
                     class="img-fluid rounded shadow-sm mb-4">
                <div class="card" style="border-left: 5px solid #0d6efd;">
                    <div class="card-body" style="padding:20px;">
                        <h5 style="color:#052c65; margin-bottom:8px;">
                            <i class="bi bi-patch-check-fill me-2" style="color:#0d6efd;"></i>
                            UK-Met SADIS Certified
                        </h5>
                        <p class="text-muted mb-0" style="font-size:0.9rem;">
                            WAFS-WebGIS has been assessed by the UK-Met SADIS authority and certified as fully compliant with SADIS FTP workstation software evaluation criteria — the international benchmark for aviation weather briefing systems.
                        </p>
                    </div>
                </div>
            </div>
        </div>

        <div class="mt-5">
            <span class="sec-label">Proven Deployments</span>
            <h3 class="mb-4">Aviation Clients &amp; Installations</h3>
            <div class="card-grid">
                <div class="card">
                    <div class="card-icon"><i class="bi bi-airplane" style="font-size:45px; color:#0d6efd;"></i></div>
                    <h3>Kenya — 10 Airports</h3>
                    <p>SADIS-compliant web-based pre-flight briefing system deployed across 10 airports for the Kenya Meteorological Department in collaboration with partner New Edge Solutions Ltd.</p>
                </div>
                <div class="card">
                    <div class="card-icon"><i class="bi bi-globe" style="font-size:45px; color:#0d6efd;"></i></div>
                    <h3>12+ Country Deployments</h3>
                    <p>IES aviation weather systems in operation in Hong Kong, Venezuela, Brazil, Cuba, Somalia, Brunei, Bahrain, Korea, New Caledonia, Malta, Morocco, Algeria and India.</p>
                </div>
                <div class="card">
                    <div class="card-icon"><i class="bi bi-wind" style="font-size:45px; color:#0d6efd;"></i></div>
                    <h3>H-AWOS — India Heliports</h3>
                    <p>Automated Weather Observation System for Heliports delivered across 10 dispersed sites in India, completing a nationwide precision heliport weather monitoring deployment.</p>
                </div>
            </div>
        </div>
    </div>
</section>


<!-- ═══════════════════════════════════════════════════════════════════
     SECTOR 2: AGRICULTURE
════════════════════════════════════════════════════════════════════ -->
<section class="service-section section-anchor" id="agriculture">
    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-lg-6 order-lg-2">
                <div class="service-icon-wrap" style="background:#eafaf0; color:#198754;">
                    <i class="bi bi-flower1"></i>
                </div>
                <span class="sec-label" style="color:#198754;">Sector 02</span>
                <h2>Agriculture</h2>
                <p class="text-muted">
                    Weather is the single largest variable in agricultural production. IES provides agribusinesses, cooperatives, irrigation authorities and crop insurers with <strong>precision agrometeorological monitoring and decision support systems</strong> that translate raw weather data into actionable field intelligence.
                </p>
                <p class="text-muted">
                    Building on our Met-WebGIS platform, IES integrates in-situ AWS networks, satellite-derived vegetation and soil data, NWP model outputs and lightning observations into a single web-based decision support environment — enabling farm managers and agronomists to act on real-time and forecast weather conditions.
                </p>
                <ul class="feature-list mt-3">
                    <li>Real-time agrometeorological station network monitoring</li>
                    <li>Crop-specific weather alert and advisory generation</li>
                    <li>Frost, drought and heat stress warning systems</li>
                    <li>Satellite-derived soil moisture and vegetation index display</li>
                    <li>Irrigation scheduling decision support</li>
                    <li>Seasonal and short-range weather forecast integration</li>
                    <li>Lightning and severe weather alerting for field operations</li>
                    <li>Agrometeorological product archival and reporting</li>
                </ul>
            </div>
            <div class="col-lg-6 order-lg-1">
                <img src="/images/contentslide1.png" alt="IES Agrometeorological System"
                     class="img-fluid rounded shadow-sm mb-4">
                <div class="text-center">
                    <p class="text-muted mb-3" style="font-size:0.88rem; font-weight:600; text-transform:uppercase; letter-spacing:2px;">Supported Data Sources</p>
                    <div>
                        <span class="use-chip"><i class="bi bi-thermometer-half"></i> AWS Networks</span>
                        <span class="use-chip"><i class="bi bi-satellite"></i> Satellite Imagery</span>
                        <span class="use-chip"><i class="bi bi-cloud-rain"></i> NWP Models</span>
                        <span class="use-chip"><i class="bi bi-lightning"></i> Lightning Networks</span>
                        <span class="use-chip"><i class="bi bi-moisture"></i> Soil Sensors</span>
                        <span class="use-chip"><i class="bi bi-sun"></i> Solar Radiation</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>


<!-- ═══════════════════════════════════════════════════════════════════
     SECTOR 3: ENERGY
════════════════════════════════════════════════════════════════════ -->
<section class="service-section section-anchor" id="energy">
    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-lg-6">
                <div class="service-icon-wrap" style="background:#fff8e1; color:#d97706;">
                    <i class="bi bi-lightning-charge"></i>
                </div>
                <span class="sec-label" style="color:#d97706;">Sector 03</span>
                <h2>Energy</h2>
                <p class="text-muted">
                    The energy sector's shift toward renewables has created an acute need for high-resolution, site-specific meteorological forecasting. IES provides <strong>solar irradiance assessment, wind resource analysis and NWP-driven production forecasting</strong> solutions for utilities, independent power producers and grid operators.
                </p>
                <p class="text-muted">
                    Our WebGIS platform integrates EKO solar radiation instruments, Radiometrics wind profilers and NWP model outputs into a unified energy weather dashboard — delivering the continuous, precise environmental data that renewable energy operations require.
                </p>
                <ul class="feature-list mt-3">
                    <li>Solar irradiance monitoring and GHI/DNI/DHI product generation</li>
                    <li>Wind speed, direction and shear profiling at turbine heights</li>
                    <li>Short-range and day-ahead renewable energy production forecasting</li>
                    <li>NWP model-driven power output prediction</li>
                    <li>Severe weather alerting for grid and plant protection</li>
                    <li>Icing, fog and extreme temperature monitoring</li>
                    <li>Historical weather data archival for resource assessment</li>
                    <li>Integration with EKO, Lufft and Radiometrics instruments</li>
                </ul>
            </div>
            <div class="col-lg-6">
                <img src="/images/contentslide3.png" alt="IES Energy Weather Monitoring"
                     class="img-fluid rounded shadow-sm mb-4">
                <div class="row g-3">
                    <div class="col-6">
                        <div class="card text-center" style="padding:20px; border-top:4px solid #ffc107;">
                            <div class="card-icon"><i class="bi bi-sun" style="font-size:36px; color:#d97706;"></i></div>
                            <h3 style="font-size:0.95rem;">Solar</h3>
                            <p style="font-size:0.85rem;">GHI, DNI, DHI measurement and forecasting</p>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="card text-center" style="padding:20px; border-top:4px solid #ffc107;">
                            <div class="card-icon"><i class="bi bi-wind" style="font-size:36px; color:#d97706;"></i></div>
                            <h3 style="font-size:0.95rem;">Wind</h3>
                            <p style="font-size:0.85rem;">Multi-height profiling and turbine-level forecasts</p>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="card text-center" style="padding:20px; border-top:4px solid #ffc107;">
                            <div class="card-icon"><i class="bi bi-graph-up-arrow" style="font-size:36px; color:#d97706;"></i></div>
                            <h3 style="font-size:0.95rem;">Production Forecast</h3>
                            <p style="font-size:0.85rem;">NWP-driven output prediction</p>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="card text-center" style="padding:20px; border-top:4px solid #ffc107;">
                            <div class="card-icon"><i class="bi bi-bell" style="font-size:36px; color:#d97706;"></i></div>
                            <h3 style="font-size:0.95rem;">Grid Alerts</h3>
                            <p style="font-size:0.85rem;">Severe weather protection warnings</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>


<!-- ═══════════════════════════════════════════════════════════════════
     SECTOR 4: INSURANCE
════════════════════════════════════════════════════════════════════ -->
<section class="service-section section-anchor" id="insurance">
    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-lg-6 order-lg-2">
                <div class="service-icon-wrap" style="background:#f3eeff; color:#6f42c1;">
                    <i class="bi bi-shield-check"></i>
                </div>
                <span class="sec-label" style="color:#6f42c1;">Sector 04</span>
                <h2>Insurance</h2>
                <p class="text-muted">
                    Accurate, verifiable weather data is at the heart of catastrophe insurance, parametric risk products and post-event loss adjustment. IES provides insurers, reinsurers and catastrophe modelling firms with <strong>certified historical weather data retrieval, event monitoring and verification systems</strong> built on the same platforms used by national weather services worldwide.
                </p>
                <p class="text-muted">
                    Our Met-WebGIS platform enables insurers to monitor live weather events against policy triggers, retrieve time-stamped historical observations for claims processing, and build parametric product indices from reliable in-situ and remotely sensed weather data.
                </p>
                <ul class="feature-list mt-3">
                    <li>Post-event weather data retrieval and verification</li>
                    <li>Catastrophe event monitoring and real-time alerting</li>
                    <li>Historical weather archive access and data extraction</li>
                    <li>Parametric trigger index data feeds (wind, precipitation, temperature)</li>
                    <li>Multi-hazard monitoring: wind, flood, hail, lightning, drought</li>
                    <li>Geospatial mapping of event footprints</li>
                    <li>Data export in standard formats for actuarial integration</li>
                    <li>Custom weather reporting for claims documentation</li>
                </ul>
            </div>
            <div class="col-lg-6 order-lg-1">
                <img src="/images/contentslide4.png" alt="IES Insurance Weather System"
                     class="img-fluid rounded shadow-sm mb-4">
                <div class="overview-highlight" style="border-left-color:#6f42c1; background:#f3eeff;">
                    <strong>Parametric Insurance</strong> products require independently verifiable, high-quality weather data — exactly what IES systems, built to WMO and ISO standards, are designed to deliver. Our data sources include in-situ observation networks, radar, satellite and NWP model outputs, providing comprehensive multi-source event verification.
                </div>
            </div>
        </div>
    </div>
</section>


<!-- ═══════════════════════════════════════════════════════════════════
     SECTOR 5: ENTERTAINMENT & MEDIA
════════════════════════════════════════════════════════════════════ -->
<section class="service-section section-anchor" id="entertainment">
    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-lg-6">
                <div class="service-icon-wrap" style="background:#fdf2f8; color:#d63384;">
                    <i class="bi bi-camera-video"></i>
                </div>
                <span class="sec-label" style="color:#d63384;">Sector 05</span>
                <h2>Entertainment &amp; Media</h2>
                <p class="text-muted">
                    IES delivers <strong>broadcast-ready weather visualization and graphical product generation systems</strong> for television networks, digital media platforms and public-facing weather services. Our WebGIS and 3D visualization modules provide media producers with compelling, technically accurate weather displays — from 2D map overlays to fully interactive 3D globe presentations.
                </p>
                <p class="text-muted">
                    Drawing on the same rendering and product generation tools used by national meteorological services, IES media solutions provide the visual quality and data accuracy that professional broadcast weather demands, delivered via a web-based platform accessible from any production workstation.
                </p>
                <ul class="feature-list mt-3">
                    <li>Broadcast-quality 2D weather map and overlay generation</li>
                    <li>3D-Globe interactive display for on-air and digital use</li>
                    <li>Animated weather product generation with time loops</li>
                    <li>Customizable map backgrounds, colour palettes and branding</li>
                    <li>Satellite imagery, radar and NWP model visualization</li>
                    <li>Web-enabled product publishing for digital and social platforms</li>
                    <li>Template and Macros system for scheduled product generation</li>
                    <li>High-resolution image and PDF export for print and broadcast</li>
                </ul>
            </div>
            <div class="col-lg-6">
                <img src="/images/contentslide5.png" alt="IES 3D Weather Visualization for Broadcast"
                     class="img-fluid rounded shadow-sm mb-4">
                <div class="row g-3">
                    <div class="col-12">
                        <div class="card" style="border-left:5px solid #d63384;">
                            <div class="card-body" style="padding:20px;">
                                <h5 style="color:#052c65; margin-bottom:10px;"><i class="bi bi-globe me-2" style="color:#d63384;"></i>3D-Globe Module</h5>
                                <p class="text-muted mb-0" style="font-size:0.9rem;">
                                    The IES 3D-Globe provides an interactive global weather display with smooth pan and zoom, smart Level-of-Detail rendering and time animation — ideal for broadcast use to illustrate large-scale weather systems and global climate events.
                                </p>
                            </div>
                        </div>
                    </div>
                    <div class="col-12">
                        <div class="card" style="border-left:5px solid #d63384;">
                            <div class="card-body" style="padding:20px;">
                                <h5 style="color:#052c65; margin-bottom:10px;"><i class="bi bi-box me-2" style="color:#d63384;"></i>3DV-Cube Module</h5>
                                <p class="text-muted mb-0" style="font-size:0.9rem;">
                                    For advanced broadcast presentations, the 3DV-Cube delivers volumetric 3D rendering of atmospheric data, enabling visually compelling cross-section and isosurface displays of storm systems, fronts and severe weather events.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>


<!-- ═══ DEPLOYMENT OPTIONS ═══════════════════════════════════════════ -->
<section class="section bg-white">
    <div class="container">
        <div class="text-center mb-5">
            <span class="sec-label">Infrastructure</span>
            <h2>Deployment Options</h2>
            <p class="text-muted" style="max-width:520px; margin:0 auto;">
                All IES commercial solutions are available in two deployment models to match your organization's infrastructure and budget requirements.
            </p>
        </div>
        <div class="row g-4 justify-content-center">
            <div class="col-md-5">
                <div class="deploy-card" style="border: 2px solid #b8d9ee; border-radius: 10px; padding: 32px; text-align: center; background: #fff; transition: border-color 0.2s, box-shadow 0.2s;">
                    <div style="font-size: 2.4rem; color: #005baa; margin-bottom: 14px;"><i class="bi bi-server"></i></div>
                    <h5 style="color:#052c65; font-weight:700; margin-bottom:10px;">Dedicated Server / On-Premise</h5>
                    <p style="font-size:0.9rem; color:#556; margin:0; line-height:1.6;">Purchase the system and host it on your own infrastructure. Full control over data, security, integrations and configuration. Suited to organizations with existing IT infrastructure and data sovereignty requirements.</p>
                </div>
            </div>
            <div class="col-md-5">
                <div class="deploy-card" style="border: 2px solid #b8d9ee; border-radius: 10px; padding: 32px; text-align: center; background: #fff; transition: border-color 0.2s, box-shadow 0.2s;">
                    <div style="font-size: 2.4rem; color: #005baa; margin-bottom: 14px;"><i class="bi bi-cloud"></i></div>
                    <h5 style="color:#052c65; font-weight:700; margin-bottom:10px;">SaaS / Cloud Subscription</h5>
                    <p style="font-size:0.9rem; color:#556; margin:0; line-height:1.6;">Subscribe to a monthly hosted cloud service. No hardware required — access your commercial weather system from any web browser, anywhere. Fast deployment and minimal upfront investment.</p>
                </div>
            </div>
        </div>
    </div>
</section>


<!-- ═══ CTA ═══════════════════════════════════════════════════════════ -->
<section class="cta-band">
    <div class="container text-center">
        <h2 class="mb-3">Ready to Put Weather Data to Work?</h2>
        <p class="mb-4" style="max-width:560px; margin:0 auto 32px;">
            Contact us to discuss your sector's requirements, request a live product demonstration, or learn how IES commercial weather solutions can be customized for your organization.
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
