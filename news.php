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

    /* NEWS CARDS */
    .news-card {
        background: #fff; border-radius: 10px;
        box-shadow: 0 3px 16px rgba(0,50,100,0.09);
        transition: transform 0.22s, box-shadow 0.22s;
        height: 100%; overflow: hidden;
        display: flex; flex-direction: column;
    }
    .news-card:hover { transform: translateY(-5px); box-shadow: 0 12px 32px rgba(0,50,100,0.16); }

    /* Card image — swap src when you have real photos */
    .news-card-img {
        width: 100%; height: 210px;
        object-fit: cover; display: block;
        background: #dce8f0; /* fallback if image missing */
    }

    .news-card-body { padding: 24px; flex: 1; }
    .news-meta { display: flex; align-items: center; gap: 10px; margin-bottom: 12px; flex-wrap: wrap; }
    .news-date { font-size: 0.8rem; color: #778; }
    .news-badge { font-size: 0.7rem; font-weight: 700; letter-spacing: 1.5px; text-transform: uppercase; padding: 3px 10px; border-radius: 20px; display: inline-block; }
    .badge-completed { background: #d4edda; color: #155724; }
    .badge-ongoing   { background: #fff3cd; color: #856404; }
    .badge-update    { background: #cce5ff; color: #004085; }
    .badge-event     { background: #e2d9f3; color: #4a1a8a; }
    .news-card-body h4 { font-size: 1.05rem; font-weight: 700; color: #052c65; margin-bottom: 10px; line-height: 1.4; }
    .news-card-body p { font-size: 0.91rem; color: #556; line-height: 1.65; margin: 0; }
    .news-card-footer {
        padding: 14px 24px; background: #f8fbfe;
        border-top: 1px solid #dce8f0;
        font-size: 0.8rem; color: #778;
        display: flex; align-items: center; gap: 8px;
    }

    /* FEATURED NEWS */
    .news-featured {
        background: #fff; border-radius: 12px;
        box-shadow: 0 4px 24px rgba(0,50,100,0.12);
        overflow: hidden; margin-bottom: 50px;
    }
    /* Featured image — swap src when you have the real photo */
    .news-featured-img {
        width: 100%; height: 100%;
        min-height: 340px;
        object-fit: cover; display: block;
        background: #dce8f0;
    }
    .news-featured-body { padding: 36px 40px; }
    .news-featured-body h2 { color: #052c65; margin-bottom: 16px; line-height: 1.3; }
    .news-featured-body p { font-size: 0.97rem; color: #445; line-height: 1.75; margin-bottom: 12px; }

    /* CTA */
    .cta-band { background: linear-gradient(135deg, #052c65 0%, #005baa 100%); padding: 56px 0; }
    .cta-band h2 { color: #fff; }
    .cta-band p { color: rgba(255,255,255,0.80); }
    .btn-cta-white { background: #fff; color: #052c65; font-weight: 700; border: none; padding: 12px 32px; border-radius: 6px; transition: background 0.2s, color 0.2s; text-decoration: none; display: inline-block; }
    .btn-cta-white:hover { background: #00c8ff; color: #fff; }
    .btn-cta-outline { border: 2px solid rgba(255,255,255,0.7); color: #fff; font-weight: 600; background: transparent; padding: 11px 30px; border-radius: 6px; transition: all 0.2s; text-decoration: none; display: inline-block; }
    .btn-cta-outline:hover { background: #fff; color: #052c65; }
    
    /*Include the React widget styles*/
    <link rel="stylesheet" href="./assets/index.css">
</style>


<!-- HERO -->
<section class="page-hero">
    <div class="container position-relative">
        <nav aria-label="breadcrumb" class="mb-3">
            <ol class="breadcrumb mb-0" style="background:transparent; padding:0;">
                <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                <li class="breadcrumb-item active">IES News Page</li>
            </ol>
        </nav>
        <h1 class="mb-3">News &amp; Updates</h1>
        <p class="lead">Stay up to date with IES project completions, new contracts, product upgrades and company announcements.</p>
    </div>
</section>


<!-- ═══════════════════════════════════════
     FEATURED STORY
     IMAGE: replace src with /images/news/tonga-sat.jpg (or similar)
════════════════════════════════════════ -->
<section class="section bg-white">
    <div class="container">
        <span class="sec-label">Featured Story — December 2025</span>
        <div class="news-featured mt-3">
            <div class="row g-0 align-items-stretch">
                <div class="col-lg-5">
                    <!-- REPLACE src with your real photo e.g. /images/news/tonga-team.jpg -->
                    <img src="/images/news/tonga-team.jpg"
                         alt="IES, HYDS and Tonga Meteorological Service team at Site Acceptance Testing"
                         class="news-featured-img">
                </div>
                <div class="col-lg-7">
                    <div class="news-featured-body">
                        <div class="news-meta">
                            <span class="news-badge badge-completed">Completed</span>
                            <span class="news-date"><i class="bi bi-calendar3 me-1"></i> December 2025</span>
                            <span class="news-date"><i class="bi bi-geo-alt me-1"></i> Tonga, Pacific</span>
                        </div>
                        <h2>IES &amp; HYDS Complete Early Warning System Project in Tonga</h2>
                        <p>In December 2025, IES and HYDS successfully completed the Site Acceptance Tests (SAT) of their fully Integrated Forecasting Platform (IFP) and Early Warning System for the Tonga Meteorological Service (TMS). Built on IES's Met-WebGIS platform and Argos from HYDS, the system represents a major advancement in Tonga's national forecasting and warning capabilities.</p>
                        <p>The integrated platform provides forecasters with a single, intuitive environment to seamlessly access, visualize, and analyze diverse meteorological data sources — including in-situ observations, remotely sensed data and Numerical Weather Prediction (NWP) model outputs. It enables the rapid dissemination of high-quality forecasts and warnings to government authorities, media, aviation, marine users, and the general public.</p>
                        <p>Beyond weather services, the platform also strengthens national resilience by supporting the rapid dissemination of tsunami warnings and volcanic information, helping protect lives, infrastructure, and livelihoods.</p>
                        <div class="mt-3" style="font-size:0.82rem; color:#087990; font-weight:600;">
                            <i class="bi bi-tag-fill me-1"></i> Met-WebGIS &nbsp;|&nbsp; Early Warning System &nbsp;|&nbsp; World Bank &nbsp;|&nbsp; HYDS Partnership
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>


<!-- ═══════════════════════════════════════
     NEWS GRID
     IMAGE GUIDE (replace src for each card):
     Card 1 — Burkina Faso:  /images/news/anam-sat.jpg
     Card 2 — Kenya:         /images/news/kenya-airports.jpg
     Card 3 — Saudi Dust:    /images/news/saudi-aws.jpg
     Card 4 — AMDAR:         /images/news/amdar-system.jpg
     Card 5 — WebGIS Update: /images/news/webgis-upgrade.jpg
     Card 6 — Met Tech Conf: /images/news/mettech-booth.jpg
════════════════════════════════════════ -->
<section class="section projects">
    <div class="container">
        <div class="text-center mb-5">
            <span class="sec-label">Q4 2025 Newsletter</span>
            <h2>Latest News</h2>
        </div>
        <div class="card-grid">

            <!-- CARD 1: ANAM BURKINA FASO -->
            <div class="news-card">
                <!-- REPLACE src: /images/news/anam-sat.jpg -->
                <img src="/images/news/anam-sat.jpg"
                     alt="IES team at ANAM site acceptance in Burkina Faso"
                     class="news-card-img">
                <div class="news-card-body">
                    <div class="news-meta">
                        <span class="news-badge badge-completed">Completed</span>
                        <span class="news-date"><i class="bi bi-calendar3 me-1"></i> November 2025</span>
                    </div>
                    <h4>Site Acceptance Completed with ANAM in Burkina Faso</h4>
                    <p>IES was awarded a WMO contract in January 2025 for a complete data integration, visualization, surveillance and weather forecasting system for the Agence Nationale de la météorologie (ANAM) in Burkina Faso. The SAT and user training were successfully completed in November 2025 — fully operational and on schedule.</p>
                </div>
                <div class="news-card-footer">
                    <i class="bi bi-tag-fill" style="color:#005baa;"></i> Met-WebGIS &nbsp;|&nbsp; WMO Contract &nbsp;|&nbsp; Burkina Faso
                </div>
            </div>

            <!-- CARD 2: KENYA AVIATION -->
            <div class="news-card">
                <!-- REPLACE src: /images/news/kenya-airports.jpg -->
                <img src="/images/news/kenya-airports.jpg"
                     alt="WAFS-WebGIS deployed at Kenya airports"
                     class="news-card-img">
                <div class="news-card-body">
                    <div class="news-meta">
                        <span class="news-badge badge-completed">Completed</span>
                        <span class="news-date"><i class="bi bi-calendar3 me-1"></i> 2025</span>
                    </div>
                    <h4>IES Deploys Aviation WebGIS System Across 10 Airports in Kenya</h4>
                    <p>In collaboration with partner New Edge Solutions Ltd., IES was awarded a contract to supply a SADIS and Aeronautical Meteorological Online Pre-Flight Web-Based Briefing System for the Kenya Meteorological Department. Built on WAFS-WebGIS and installed at 10 airports across Kenya — FAT completed in June 2025 at IES head office in Montreal.</p>
                </div>
                <div class="news-card-footer">
                    <i class="bi bi-tag-fill" style="color:#005baa;"></i> WAFS-WebGIS &nbsp;|&nbsp; SADIS &nbsp;|&nbsp; Kenya &nbsp;|&nbsp; 10 Airports
                </div>
            </div>

            <!-- CARD 3: SAUDI DUST STORM -->
            <div class="news-card">
                <!-- REPLACE src: /images/news/saudi-aws.jpg -->
                <img src="/images/news/saudi-aws.jpg"
                     alt="WebGIS Sand Storm Monitoring system for Saudi Arabia"
                     class="news-card-img">
                <div class="news-card-body">
                    <div class="news-meta">
                        <span class="news-badge badge-ongoing">Ongoing</span>
                        <span class="news-date"><i class="bi bi-calendar3 me-1"></i> 2025</span>
                    </div>
                    <h4>Dust &amp; Sand Storm Monitoring Alert System — Saudi Arabia</h4>
                    <p>Saudi Arabia is deploying a state-of-the-art monitoring system featuring 600 AWS stations, mobile LIDAR sensors and IES WebGIS for real-time data acquisition, processing and intelligent alerting. A dedicated mobile application will provide the public with real-time route mapping and dust condition visibility across the kingdom's major highways.</p>
                </div>
                <div class="news-card-footer">
                    <i class="bi bi-tag-fill" style="color:#005baa;"></i> WebGIS &nbsp;|&nbsp; 600 AWSs &nbsp;|&nbsp; LIDAR &nbsp;|&nbsp; NCM Saudi Arabia
                </div>
            </div>

            <!-- CARD 4: AMDAR -->
            <div class="news-card">
                <!-- REPLACE src: /images/news/amdar-system.jpg -->
                <img src="/images/news/amdar-system.jpg"
                     alt="AMDAR atmospheric profiling system for Saudi Arabia"
                     class="news-card-img">
                <div class="news-card-body">
                    <div class="news-meta">
                        <span class="news-badge badge-ongoing">Ongoing</span>
                        <span class="news-date"><i class="bi bi-calendar3 me-1"></i> 2025</span>
                    </div>
                    <h4>AMDAR Atmospheric Profiling System — Saudi Arabia</h4>
                    <p>Working with partner Nudhum, IES is delivering an Aircraft Meteorological Data Relay (AMDAR) system for the NCM of Saudi Arabia. The system captures and transmits meteorological data from aircraft platforms — including Saudi Arabian Airlines (Saudia) — encoding it into WMO AMDAR format and WMO BUFR bulletins for NWP model integration and real-time display.</p>
                </div>
                <div class="news-card-footer">
                    <i class="bi bi-tag-fill" style="color:#005baa;"></i> AMDAR &nbsp;|&nbsp; NWP &nbsp;|&nbsp; WMO BUFR &nbsp;|&nbsp; NCM Saudi Arabia
                </div>
            </div>

            <!-- CARD 5: WEBGIS UPGRADE -->
            <div class="news-card">
                <!-- REPLACE src: /images/news/webgis-upgrade.jpg -->
                <img src="/images/news/webgis-upgrade.jpg"
                     alt="IES WebGIS platform upgrade to WIS 2.0 and IWXXM"
                     class="news-card-img">
                <div class="news-card-body">
                    <div class="news-meta">
                        <span class="news-badge badge-update">Product Update</span>
                        <span class="news-date"><i class="bi bi-calendar3 me-1"></i> 2025</span>
                    </div>
                    <h4>IES WebGIS Platform Upgrades — WIS 2.0 &amp; IWXXM Support</h4>
                    <p>IES is upgrading its WebGIS platform to support the latest WMO and ICAO standards. The new version delivers support for the WMO Information System (<strong>WIS 2.0</strong>), the ICAO Meteorological Information Exchange Model (<strong>IWXXM</strong>), improved Flight Folder functionality for aviation users, and enhanced user management features across the platform.</p>
                </div>
                <div class="news-card-footer">
                    <i class="bi bi-tag-fill" style="color:#005baa;"></i> WebGIS &nbsp;|&nbsp; WIS 2.0 &nbsp;|&nbsp; IWXXM &nbsp;|&nbsp; Product Update
                </div>
            </div>

            <!-- CARD 6: MET TECH CONFERENCE -->
            <div class="news-card">
                <!-- REPLACE src: /images/news/mettech-booth.jpg -->
                <img src="/images/news/mettech-booth.jpg"
                     alt="IES booth at Met Tech 2025 Conference in Vienna Austria"
                     class="news-card-img">
                <div class="news-card-body">
                    <div class="news-meta">
                        <span class="news-badge badge-event">Event</span>
                        <span class="news-date"><i class="bi bi-calendar3 me-1"></i> 2025</span>
                        <span class="news-date"><i class="bi bi-geo-alt me-1"></i> Vienna, Austria</span>
                    </div>
                    <h4>IES Exhibits at Met Tech 2025 Conference in Vienna, Austria</h4>
                    <p>IES participated in the Met Tech 2025 Conference in Vienna, Austria, showcasing its latest WebGIS software products and systems integration capabilities to an international audience of meteorological and environmental monitoring professionals. The conference provided a key opportunity to connect with national weather services and international organizations from around the world.</p>
                </div>
                <div class="news-card-footer">
                    <i class="bi bi-tag-fill" style="color:#005baa;"></i> Met Tech 2025 &nbsp;|&nbsp; Vienna &nbsp;|&nbsp; Conference
                </div>
            </div>

        </div>
    </div>
</section>


<!-- CTA -->
<section class="cta-band">
    <div class="container text-center">
        <h2 class="mb-3">Want to Know More?</h2>
        <p class="mb-4" style="max-width:560px; margin:0 auto 32px;">
            Contact us to learn more about our latest projects or to discuss how IES can help
            your organization with meteorological systems and software solutions.
        </p>
        <div class="d-flex justify-content-center gap-3 flex-wrap">
            <a href="/info-electronics-systems-contact-us.php" class="btn-cta-white">
                <i class="bi bi-envelope me-2"></i>Contact Us
            </a>
            <a href="/info-electronics-systems-downloads.php" class="btn-cta-outline">
                <i class="bi bi-download me-2"></i>Download Newsletter
            </a>
             <div id="my-embedded-widget"></div>
             <script src="./assets/index.js"></script>
        </div>
    </div>
</section>

<?php include 'footer.php'; ?>
