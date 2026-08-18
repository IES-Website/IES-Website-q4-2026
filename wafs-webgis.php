<?php include 'header.php'; ?>

<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
<style>
    .page-hero { background: linear-gradient(135deg, #001829 0%, #0a3d6b 60%, #0066bb 100%); padding: 56px 0 44px; position: relative; overflow: hidden; }
    .page-hero::after { content: ''; position: absolute; right: -60px; top: -60px; width: 340px; height: 340px; border-radius: 50%; border: 55px solid rgba(8,121,144,0.10); pointer-events: none; }
    .page-hero h1 { color: #fff; }
    .page-hero p.lead { color: rgba(255,255,255,0.80); max-width: 660px; }
    .breadcrumb-item a { color: #00c8ff; text-decoration: none; }
    .breadcrumb-item.active { color: rgba(255,255,255,0.55); }
    .breadcrumb-item + .breadcrumb-item::before { color: rgba(255,255,255,0.35); }
    .sec-label { font-size: 0.72rem; font-weight: 700; letter-spacing: 3px; text-transform: uppercase; color: #087990; display: block; margin-bottom: 6px; }
    .overview-highlight { border-left: 5px solid #005baa; background: #eaf4fb; border-radius: 0 8px 8px 0; padding: 22px 26px; font-size: 1rem; line-height: 1.75; color: #222; }
    .feature-list { list-style: none; padding: 0; margin: 0; }
    .feature-list li { padding: 9px 0 9px 30px; position: relative; font-size: 0.93rem; border-bottom: 1px solid #edf3f8; color: #333; }
    .feature-list li:last-child { border-bottom: none; }
    .feature-list li::before { content: none; font-family: 'Bootstrap Icons'; position: absolute; left: 0; top: 9px; color: #087990; font-size: 1rem; }
    .sadis-badge { display: inline-flex; align-items: center; gap: 8px; background: #fff8e1; border: 1px solid #ffc107; border-radius: 6px; padding: 7px 14px; font-size: 0.82rem; font-weight: 700; color: #7a5800; }
    .iwxxm-badge { display: inline-flex; align-items: center; gap: 8px; background: #fff3cd; border: 1px solid #ffc107; border-radius: 6px; padding: 7px 14px; font-size: 0.82rem; font-weight: 700; color: #7a5800; }
    .deploy-card { border: 2px solid #b8d9ee; border-radius: 10px; padding: 28px; text-align: center; height: 100%; background: #fff; transition: border-color 0.2s, box-shadow 0.2s; }
    .deploy-card:hover { border-color: #005baa; box-shadow: 0 6px 22px rgba(0,91,170,0.13); }
    .deploy-card .deploy-icon { font-size: 2.4rem; color: #005baa; margin-bottom: 14px; }
    .deploy-card h5 { color: #052c65; font-weight: 700; margin-bottom: 10px; }
    .deploy-card p { font-size: 0.9rem; color: #556; margin: 0; }
    .cta-band { background: linear-gradient(135deg, #052c65 0%, #005baa 100%); padding: 56px 0; }
    .cta-band h2 { color: #fff; }
    .cta-band p { color: rgba(255,255,255,0.80); }
    .btn-cta-white { background: #fff; color: #052c65; font-weight: 700; border: none; padding: 12px 32px; border-radius: 6px; transition: background 0.2s, color 0.2s; text-decoration: none; display: inline-block; }
    .btn-cta-white:hover { background: #00c8ff; color: #fff; }
    .btn-cta-outline { border: 2px solid rgba(255,255,255,0.7); color: #fff; font-weight: 600; background: transparent; padding: 11px 30px; border-radius: 6px; transition: all 0.2s; text-decoration: none; display: inline-block; }
    .btn-cta-outline:hover { background: #fff; color: #052c65; }
    #wafsCarousel .carousel-inner { border-radius: 10px; overflow: hidden; }
    #wafsCarousel .carousel-inner img { height: 420px; object-fit: cover; }
    #wafsCarousel .carousel-caption { background: linear-gradient(to top, rgba(0,18,41,0.88) 0%, transparent 100%); border-radius: 0 0 10px 10px; left: 0; right: 0; bottom: 0; padding: 20px 20px 16px; }
</style>

<section class="page-hero">
    <div class="container position-relative">
        <nav aria-label="breadcrumb" class="mb-3">
            <ol class="breadcrumb mb-0" style="background:transparent; padding:0;">
                <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                <li class="breadcrumb-item"><a href="webgis.php">Software Products</a></li>
                <li class="breadcrumb-item active">WAFS-WebGIS</li>
            </ol>
        </nav>
        <div class="d-flex align-items-center gap-3 flex-wrap mb-3">
            <h1 class="mb-0">WAFS-WebGIS</h1>
            <span class="sadis-badge"><i class="bi bi-patch-check-fill"></i> UK-Met SADIS Certified</span>
             <span class="iwxxm-badge"><i class="bi bi-patch-check-fill"></i> IWXXM Compliant</span>
         </div>

        <p class="lead">A certified aviation weather information system — delivering SADIS-compliant flight briefing, weather product generation and distribution via standard web browser.</p>
    </div>
</section>

<section class="section bg-white">
    <div class="container">
        <div id="wafsCarousel" class="carousel slide shadow-sm" data-bs-ride="carousel" data-bs-interval="4500">
            <div class="carousel-indicators">
                <button type="button" data-bs-target="#wafsCarousel" data-bs-slide-to="0" class="active"></button>
                <button type="button" data-bs-target="#wafsCarousel" data-bs-slide-to="1"></button>
                <button type="button" data-bs-target="#wafsCarousel" data-bs-slide-to="2"></button>
            </div>
            <div class="carousel-inner">
                <div class="carousel-item active">
                    <img src="/images/contentslide2.png" class="d-block w-100" alt="WAFS-WebGIS Flight Plan">
                    <div class="carousel-caption d-none d-md-block"><h5>Flight Plan Module</h5><p>Automated flight folder generation and route planning</p></div>
                </div>
                <div class="carousel-item">
                    <img src="/images/contentslide3.png" class="d-block w-100" alt="WAFS-WebGIS Charts">
                    <div class="carousel-caption d-none d-md-block"><h5>WAFS Charts &amp; BUFR Data</h5><p>SIGWX, Wind-temp charts and decoded aviation weather</p></div>
                </div>
                <div class="carousel-item">
                    <img src="/images/contentslide4.png" class="d-block w-100" alt="WAFS-WebGIS 3D">
                    <div class="carousel-caption d-none d-md-block"><h5>3D Rendering Module</h5><p>3D volumetric cube and globe for visual analysis</p></div>
                </div>
            </div>
            <button class="carousel-control-prev" type="button" data-bs-target="#wafsCarousel" data-bs-slide="prev"><span class="carousel-control-prev-icon"></span></button>
            <button class="carousel-control-next" type="button" data-bs-target="#wafsCarousel" data-bs-slide="next"><span class="carousel-control-next-icon"></span></button>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-lg-6">
                <span class="sec-label">About WAFS-WebGIS</span>
                <h2>What is WAFS-WebGIS?</h2>
                <div class="overview-highlight mb-4">
                    WAFS-WebGIS is based on the IES WebGIS package, configured as a <strong>Decision Support System for aviation weather assistance</strong>. It has been assessed by the UK-Met SADIS authority and certified as fully compliant with the SADIS FTP workstation software evaluation criteria.
                </div>
                <p class="text-muted">It operates as a web application hosted on central servers, enabling users to access data, generate custom weather flight folders, and save or print outputs using only a standard web browser — no special software installation required.</p>
                <p class="text-muted">As a separate module, WAFS-WebGIS also features an add-in 3D volumetric cube and globe for visual analysis, and can integrate other data sources such as satellite and radar imagery and lightning data.</p>
            </div>
            <div class="col-lg-6">
                <img src="images/wafs-overview.png" alt="WAFS-WebGIS System" class="img-fluid rounded shadow-sm">
            </div>
        </div>
    </div>
</section>

<!-- FLIGHT PLAN MODULE -->
<section class="section projects">
    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-lg-6 order-lg-2">
                <span class="sec-label">Pilot Briefing</span>
                <h2>Flight Plan Module</h2>
                <p class="text-muted">Designed specifically for pilot flight weather briefing. It provides easy access to critical aviation weather products, including up-to-date weather conditions for flight take-off and forecast for en-route conditions.</p>
                <p class="text-muted">Pilots can plan, store and manage multiple flight routes with ease, all in one centralized location. Equipped with integrated mapping tools, automated flight folder generation and easy sharing options — it is the pilot's all-in-one briefing tool for safe and efficient flight operations.</p>
                <ul class="feature-list mt-3">
                    <li>Up-to-date take-off weather conditions</li>
                    <li>En-route weather forecast along planned routes</li>
                    <li>Multiple flight route planning and storage</li>
                    <li>Automated flight folder generation</li>
                    <li>Integrated mapping tools</li>
                    <li>Easy sharing and printing options</li>
                </ul>
            </div>
            <div class="col-lg-6 order-lg-1">
                <img src="images/wafs-fm.png" alt="Flight Plan Module" class="img-fluid rounded shadow-sm">
            </div>
        </div>
    </div>
</section>

<!-- FEATURES GRID -->
<section class="section bg-white">
    <div class="container">
        <div class="text-center mb-5"><span class="sec-label">Full Feature Set</span><h2>WAFS-WebGIS Features</h2></div>
        <div class="card-grid">
            <div class="card"><div class="card-icon"><i class="bi bi-broadcast" style="font-size:45px; color:#005baa;"></i></div><h3>SADIS &amp; WIFS Interface</h3><p>Direct integration with both SADIS and WIFS, ensuring seamless access to WAFC London and WAFC Washington WAFS products. Fully compliant with the UK Met Office SADIS FTP Workstation Software Evaluation Criteria, delivering reliable, standards‑based interoperability across global aviation meteorological networks.</p></div>
            <div class="card"><div class="card-icon"><i class="bi bi-file-earmark-bar-graph" style="font-size:45px; color:#005baa;"></i></div><h3>GRIB/GRIB2 Data</h3><p>IWXXM data decoded to deliver T4‑equivalent significant weather views with precise structural detail. GRIB2 fields rendered as raw data, contour maps, wind barbs or arrows, including vertical cross‑section displays for deeper atmospheric insight.</p></div>
            <div class="card"><div class="card-icon"><i class="bi bi-map" style="font-size:45px; color:#005baa;"></i></div><h3>Charts Viewer</h3><p>PNG charts viewer for WAFS T4 charts with zoom, rotate, crop, annotate and print functions. Skew-T and Hodograph applications for UPPERAIR data display.</p></div>
            <div class="card"><div class="card-icon"><i class="bi bi-search" style="font-size:45px; color:#005baa;"></i></div><h3>OPMET Data Retrieval</h3><p>TAF, METAR and SIGMET retrieved, decoded and displayed in tabular and graphical formats. Generates automatic warnings for specified conditions.</p></div>
            <div class="card"><div class="card-icon"><i class="bi bi-activity" style="font-size:45px; color:#005baa;"></i></div><h3>System Monitoring</h3><p>Complete visibility into system performance, metric monitoring, anomaly detection and real-time alerts to address potential problems before they impact operations.</p></div>
            <div class="card"><div class="card-icon"><i class="bi bi-file-code" style="font-size:45px; color:#005baa;"></i></div><h3>IWXXM Module</h3><p>Supports the new IWXXM format introduced by ICAO on SADIS and WIFS. Handles seamless decoding, ingestion, and display.</p></div>
        </div>
    </div>
</section>

<!-- FULL FEATURE LIST -->
<section class="section partners">
    <div class="container">
        <div class="row g-5">
            <div class="col-lg-6">
                <span class="sec-label">Complete Features</span>
                <h2>All Capabilities</h2>
                <ul class="feature-list mt-3">
                    <li>Interfaces with SADIS and ISCS WAFS sources</li>
                    <li>Supports GIS layer for map background customization</li>
                    <li>Simultaneous reception, display and print capability</li>
                    <li>Handles Bulletins, PNG Charts, BUFR and GRIB/GRIB2 data</li>
                    <li>Aviation charts: SIGWX, Wind-temp and more</li>
                    <li>Query and parse TAC & IWXXM formats; METAR, SPECI, TAF, SIGMET, AIRMET in TAC, XML and GML</li>
                    <li>Selective reception of user-defined products</li>
                    <li>Alert messages for user-specified products</li>
                    <li>Display vertical cross-section along a route</li>
                    <li>Product archival and web-enabled product distribution</li>
                    <li>System monitoring with real-time alerts</li>
                    <li>Enhanced user management</li>
                    <li>Data Integration from other sources</li>
                    <li>Meteograms, time series of atmosphere weather conditions</li>
                </ul>
            </div>
            <div class="col-lg-6">
                <span class="sec-label">Infrastructure</span>
                <h2>Deployment Options</h2>
                <p class="text-muted mb-4">Choose the deployment model that best fits your organization's needs.</p>
                <div class="row g-3">
                    <div class="col-12"><div class="deploy-card d-flex align-items-start gap-3 text-start" style="padding:20px;"><div class="deploy-icon" style="font-size:1.8rem; flex-shrink:0;"><i class="bi bi-server"></i></div><div><h5 class="mb-1">Local / On-Premise</h5><p>The customer hosts the server and manages data locally on their own infrastructure. Full control over data and security.</p></div></div></div>
                    <div class="col-12"><div class="deploy-card d-flex align-items-start gap-3 text-start" style="padding:20px;"><div class="deploy-icon" style="font-size:1.8rem; flex-shrink:0;"><i class="bi bi-cloud"></i></div><div><h5 class="mb-1">SaaS / Cloud</h5><p>Subscribe to a monthly service hosted in the cloud. No hardware required — access from any browser anywhere.</p></div></div></div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- DEPLOYMENTS -->
<section class="section bg-white">
    <div class="container">
        <div class="text-center mb-5"><span class="sec-label">Proven Deployments</span><h2>WAFS-WebGIS in Operation</h2></div>
        <div class="card-grid">
            <div class="card"><div class="card-icon"><i class="bi bi-airplane" style="font-size:45px; color:#005baa;"></i></div><h3>Kenya — 10 Airports</h3><p>In 2025, IES and partner New Edge Solutions Ltd. deployed WAFS-WebGIS for the Kenya Meteorological Department across 10 airports.</p></div>
            <div class="card"><div class="card-icon"><i class="bi bi-globe-africa" style="font-size:45px; color:#005baa;"></i></div><h3>Cuba &amp; Somalia</h3><p>WAFS-WebGIS successfully operationalized by the national weather services of Cuba and Somalia for aviation meteorology operations.</p></div>
            <div class="card"><div class="card-icon"><i class="bi bi-flag" style="font-size:45px; color:#005baa;"></i></div><h3>12+ Countries</h3><p>IES aviation weather systems deployed in Hong Kong, Venezuela, Brazil, Somalia, Kenya, Canada, Brunei, Bahrain, Korea, New Caledonia, Malta, Morocco, Algeria and India.</p></div>
        </div>
    </div>
</section>

<section class="cta-band">
    <div class="container text-center">
        <h2 class="mb-3">Interested in WAFS-WebGIS?</h2>
        <p class="mb-4" style="max-width:560px; margin:0 auto 32px;">Contact us to request a live demo, SADIS certification details or purchase information for your organization.</p>
        <div class="d-flex justify-content-center gap-3 flex-wrap">
            <a href="/info-electronics-systems-contact-us.php" class="btn-cta-white"><i class="bi bi-envelope me-2"></i>Contact Us</a>
            <a href="/info-electronics-systems-downloads.php" class="btn-cta-outline"><i class="bi bi-download me-2"></i>Download Brochure</a>
        </div>
    </div>
</section>

<?php include 'footer.php'; ?>
