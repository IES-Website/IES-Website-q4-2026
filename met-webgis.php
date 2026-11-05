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
    .overview-highlight { border-left: 5px solid #005baa; background: #eaf4fb; border-radius: 0 8px 8px 0; padding: 22px 26px; font-size: 1rem; line-height: 1.75; color: #222; }
    .feature-list { list-style: none; padding: 0; margin: 0; }
    .feature-list li { padding: 9px 0 9px 30px; position: relative; font-size: 0.93rem; border-bottom: 1px solid #edf3f8; color: #333; }
    .feature-list li:last-child { border-bottom: none; }
    .feature-list li::before { content: none; font-family: 'Bootstrap Icons'; position: absolute; left: 0; top: 9px; color: #087990; font-size: 1rem; }
    .deploy-card { border: 2px solid #b8d9ee; border-radius: 10px; padding: 28px; text-align: center; height: 100%; background: #fff; transition: border-color 0.2s, box-shadow 0.2s; }
    .deploy-card:hover { border-color: #005baa; box-shadow: 0 6px 22px rgba(0,91,170,0.13); }
    .deploy-card .deploy-icon { font-size: 2.4rem; color: #005baa; margin-bottom: 14px; }
    .deploy-card h5 { color: #052c65; font-weight: 700; margin-bottom: 10px; }
    .deploy-card p { font-size: 0.9rem; color: #556; margin: 0; }
    .app-chip { display: inline-flex; align-items: center; gap: 8px; background: #fff; border: 1.5px solid #b8d9ee; border-radius: 30px; padding: 8px 18px; font-size: 0.88rem; font-weight: 600; color: #052c65; transition: all 0.2s; margin: 5px 4px; text-decoration: none; }
    .app-chip:hover { background: #005baa; color: #fff; border-color: #005baa; }
    .app-chip i { color: #087990; }
    .app-chip:hover i { color: #fff; }
    .cta-band { background: linear-gradient(135deg, #052c65 0%, #005baa 100%); padding: 56px 0; }
    .cta-band h2 { color: #fff; }
    .cta-band p { color: rgba(255,255,255,0.80); }
    .btn-cta-white { background: #fff; color: #052c65; font-weight: 700; border: none; padding: 12px 32px; border-radius: 6px; transition: background 0.2s, color 0.2s; text-decoration: none; display: inline-block; }
    .btn-cta-white:hover { background: #00c8ff; color: #fff; }
    .btn-cta-outline { border: 2px solid rgba(255,255,255,0.7); color: #fff; font-weight: 600; background: transparent; padding: 11px 30px; border-radius: 6px; transition: all 0.2s; text-decoration: none; display: inline-block; }
    .btn-cta-outline:hover { background: #fff; color: #052c65; }
    #metCarousel .carousel-inner { border-radius: 10px; overflow: hidden; }
    #metCarousel .carousel-inner img { height: 420px; object-fit: cover; }
    #metCarousel .carousel-caption { background: linear-gradient(to top, rgba(0,18,41,0.88) 0%, transparent 100%); border-radius: 0 0 10px 10px; left: 0; right: 0; bottom: 0; padding: 20px 20px 16px; }
    .wis2-badge { display: inline-flex; align-items: center; gap: 8px; background: #fff3cd; border: 1px solid #ffc107; border-radius: 6px; padding: 7px 14px; font-size: 0.82rem; font-weight: 700; color: #7a5800; }
</style>

<section class="page-hero">
    <div class="container position-relative">
        <nav aria-label="breadcrumb" class="mb-3">
            <ol class="breadcrumb mb-0" style="background:transparent; padding:0;">
                <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                <li class="breadcrumb-item"><a href="webgis.php">Software Products</a></li>
                <li class="breadcrumb-item active">Met-WebGIS</li>
            </ol>
        </nav>
        <div class="d-flex align-items-center gap-3 flex-wrap mb-3">
            <h1 class="mb-0">Met-WebGIS</h1>
            <span class="wis2-badge"><i class="bi bi-patch-check-fill"></i> IWXXM / WIS 2 Compliant</span>
        </div>

        <p class="lead">A web-based meteorology data integration, visualization and forecasting platform — customizable for hydrology, environment and disaster management applications.</p>
    </div>
</section>

<section class="section bg-white">
    <div class="container">
        <div id="metCarousel" class="carousel slide shadow-sm" data-bs-ride="carousel" data-bs-interval="4500">
            <div class="carousel-indicators">
                <button type="button" data-bs-target="#metCarousel" data-bs-slide-to="0" class="active"></button>
                <button type="button" data-bs-target="#metCarousel" data-bs-slide-to="1"></button>
                <button type="button" data-bs-target="#metCarousel" data-bs-slide-to="2"></button>
            </div>
            <div class="carousel-inner">
                <div class="carousel-item active">
                    <img src="/images/webgis-dss-overview.png" class="d-block w-100" alt="Met-WebGIS Overview">
                    <div class="carousel-caption d-none d-md-block"><h5>Met-WebGIS Platform</h5><p>Web-based meteorology decision support system</p></div>
                </div>
                <div class="carousel-item">
                    <img src="/images/contentslide2.png" class="d-block w-100" alt="Met-WebGIS Data View">
                    <div class="carousel-caption d-none d-md-block"><h5>Multi-Source Data Integration</h5><p>Radar, satellite, NWP models and in-situ observations</p></div>
                </div>
                <div class="carousel-item">
                    <img src="/images/contentslide3.png" class="d-block w-100" alt="Met-WebGIS Analysis">
                    <div class="carousel-caption d-none d-md-block"><h5>Analysis &amp; Forecasting Tools</h5><p>Advanced contextual analysis and product generation</p></div>
                </div>
            </div>
            <button class="carousel-control-prev" type="button" data-bs-target="#metCarousel" data-bs-slide="prev"><span class="carousel-control-prev-icon"></span></button>
            <button class="carousel-control-next" type="button" data-bs-target="#metCarousel" data-bs-slide="next"><span class="carousel-control-next-icon"></span></button>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-lg-6">
                <span class="sec-label">About Met-WebGIS</span>
                <h2>Met-WebGIS</h2>
                <div class="overview-highlight mb-4">
                    Met-WebGIS is a customized version of the IES WebGIS package, designed specifically for <strong>meteorology forecasting services</strong>. It provides a complete solution for viewing and manipulating geographic information data for environmental applications, supporting multiple data sources and a wide range of processing and rendering features.
                </div>
                <p class="text-muted">The WebGIS package has the capabilities to be set up as a <strong>Decision Support System</strong> for applications such as hydro-met events monitoring, disaster management, weather aviation assistance and more. All generated products are web-enabled and accessible via any standard browser over Internet or LAN.</p>
            </div>
            <div class="col-lg-6">
                <img src="/images/webgis-dss-overview.png" alt="Met-WebGIS System Overview" class="img-fluid rounded shadow-sm">
            </div>
        </div>
    </div>
</section>

<!--section class="section projects">
    <div class="container text-center">
        <span class="sec-label">Domains of Application</span>
        <h2>Where Met-WebGIS is Used</h2>
        <p class="text-muted mb-5" style="max-width:600px; margin:0 auto 40px;">Met-WebGIS serves any industry that relies on environmental monitoring, weather assessment and decision-support.</p>
        <div class="d-flex flex-wrap justify-content-center">
            <span class="app-chip"><i class="bi bi-cloud-lightning-rain"></i> Meteorology</span>
            <span class="app-chip"><i class="bi bi-water"></i> Hydrology</span>
            <span class="app-chip"><i class="bi bi-tree"></i> Environment</span>
            <span class="app-chip"><i class="bi bi-exclamation-triangle"></i> Disaster Management</span>
            <span class="app-chip"><i class="bi bi-truck"></i> Road &amp; Rail Transport</span>
            <span class="app-chip"><i class="bi bi-lightning-charge"></i> Energy Production</span>
            <span class="app-chip"><i class="bi bi-flower1"></i> Crop Management</span>
            <span class="app-chip"><i class="bi bi-wind"></i> Pollution Monitoring</span>
        </div>
</div-->
</section>

<section class="section bg-white">
    <div class="container">
        <div class="text-center mb-5"><span class="sec-label">Platform Capabilities</span><h2>Functionalities</h2></div>
        <div class="card-grid">
            <div class="card"><div class="card-icon"><i class="bi bi-download" style="font-size:45px; color:#005baa;"></i></div><h3>Data Ingest &amp; Processing</h3><p>Automatic fetch from appropriate sources at the correct frequency. Pre-processes data into uniform types — points, polylines or images — ready for querying, rendering and distribution.</p></div>
            <div class="card"><div class="card-icon"><i class="bi bi-map" style="font-size:45px; color:#005baa;"></i></div><h3>Rendering &amp; Visualization</h3><p>Open-source libraries handling both vector and raster formats. Template &amp; Macros system lets users save customized product layouts and reload or schedule them automatically.</p></div>
            <div class="card"><div class="card-icon"><i class="bi bi-database" style="font-size:45px; color:#005baa;"></i></div><h3>Databasing &amp; Querying</h3><p>Geospatial database structure for dynamic and static GIS ancillary data. Supports ICAO IWXXM, TAC, XML and GML formats for METAR, SPECI, TAF, SIGMET and AIRMET queries.</p></div>
            <div class="card"><div class="card-icon"><i class="bi bi-graph-up" style="font-size:45px; color:#005baa;"></i></div><h3>Analysis Tools</h3><p>Compiles relevant data layers into derived products for advanced assessment and decision-making. Supports volcanic ash and tropical cyclone advisories.</p></div>
            <div class="card"><div class="card-icon"><i class="bi bi-bell" style="font-size:45px; color:#005baa;"></i></div><h3>Alerts &amp; Warnings</h3><p>Alarm/Alert system with warning generation and result validation. Pattern matching can be defined and applied to the database to generate automatic warnings.</p></div>
            <div class="card"><div class="card-icon"><i class="bi bi-share" style="font-size:45px; color:#005baa;"></i></div><h3>Web Publishing</h3><p>All products are web-enabled. Supports publishing and distribution of images, PDF reports, shapefiles and GML with full legends and identification metadata.</p></div>
        </div>
    </div>
</section>

<section class="section partners">
    <div class="container">
        <div class="row g-5 align-items-start">
            <div class="col-lg-6">
                <span class="sec-label">Data Sources</span>
                <h2>Supported Data Inputs</h2>
                <p class="text-muted mb-4">Met-WebGIS integrates data from all major meteorological and environmental data networks simultaneously.</p>
                <ul class="feature-list">
                    <li>Weather Radar Networks</li>
                    <li>Weather Satellites (geostationary &amp; polar orbiting)</li>
                    <li>Numerical Weather Prediction (NWP) Model outputs</li>
                    <li>In-situ Weather Observation Networks</li>
                    <li>Lightning Detection Networks</li>
                    <li>WAFS / SADIS / ISCS sources</li>
                    <li>GIS thematic datasets (DEM, coastlines, lat/long grids)</li>
                    <li>Other client-defined weather data sources</li>
                </ul>
            </div>
            <div class="col-lg-6">
                <span class="sec-label">Key Features</span>
                <h2>Features</h2>
                <p class="text-muted mb-4">A complete feature set for professional meteorological operations and forecasting workflows.</p>
                <ul class="feature-list">
                    <li>Georeferenced display with overlay and style customization</li>
                    <li>Filtering, derived product calculation and multi-panel overlay</li>
                    <li>Time animation of weather products</li>
                    <li>METAR, SPECI, TAF, SIGMET, AIRMET in TAC, XML and GML (ICAO IWXXM)</li>
                    <li>Volcanic ash and tropical cyclone advisory support</li>
                    <li>Template &amp; Macros for scheduled automatic product generation</li>
                    <li>Web publishing and distribution of all product formats</li>
                    <li>3D-Globe and 3D Volumetric Cube add-ins</li>
                    <li>Chart‑making tools for data visualization.</li>
                    <li>IWXXM / WIS 2.0 standards for next‑generation information services.</li>
                </ul>
            </div>
        </div>
    </div>
</section>
<!-- CONTENT SECTION WITH SLIDER -->
        
<section class="section projects">
    <div class="container">
        
     <div> <h2> <a class="icon-link icon-link-hover d-flex justify-content-center align-items-center" 
                    style="color: #052c65;--bs-icon-link-transform: translate3d(0, -.125rem, 0);" 
                    href="met-webgis.php"> 
        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-layers" viewBox="0 0 16 16">
          <path d="M8.235 1.559a.5.5 0 0 0-.47 0l-7.5 4a.5.5 0 0 0 0 .882L3.188 8 .264 9.559a.5.5 0 0 0 0 .882l7.5 4a.5.5 0 0 0 .47 0l7.5-4a.5.5 0 0 0 0-.882L12.813 8l2.922-1.559a.5.5 0 0 0 0-.882zm3.515 7.008L14.438 10 8 13.433 1.562 10 4.25 8.567l3.515 1.874a.5.5 0 0 0 .47 0zM8 9.433 1.562 6 8 2.567 14.438 6z"/>
</svg> IES-WebGIS </a> </h2>  
</div>
                     <div class="slider">
            <div class="slide active">
                <img src="/images/contentslide1.png" alt="Product-1">
                <h2 class="slide-desc">Met-WebGIS</h2>
            </div>

            <div class="slide">
                <img src="/images/contentslide2.png" alt="Product-2">
                <h2 class="slide-desc">WAFS-WebGIS</h2>
            </div>

            <div class="slide">
                <img src="/images/contentslide3.png" alt="Product-3">
                <h2 class="slide-desc">3D-Globe</h2>
            </div>
            <div class="slide">
                <img src="/images/contentslide4.png" alt="Producy-4">
                <h2 class="slide-desc">3DV-Cube</h2>
            </div>
            <div class="slide">
                <img src="/images/contentslide5.png" alt="Product-5">
                <h2 class="slide-desc">Chart maker</h2>
            </div>
            
           
            <button class="slide-btn prev">&#10094;</button>
            <button class="slide-btn next">&#10095;</button>
            
            </div>
    </div>
     
</section>
<!--section class="section bg-white">
    <div class="container">
        <div class="text-center mb-5"><span class="sec-label">Infrastructure</span><h2>Deployment Options</h2></div>
        <div class="row g-4 justify-content-center">
            <div class="col-md-5"><div class="deploy-card"><div class="deploy-icon"><i class="bi bi-server"></i></div><h5>Dedicated Server</h5><p>Purchase the system and manage servers locally on your own infrastructure. Full control over data, security and configuration.</p></div></div>
            <div class="col-md-5"><div class="deploy-card"><div class="deploy-icon"><i class="bi bi-cloud"></i></div><h5>SaaS / Cloud</h5><p>Subscribe to a monthly hosted service in the cloud. No hardware required — access Met-WebGIS from any browser, anywhere.</p></div></div>
        </div>
    </div>
</section-->
<!-- WIS 2.0 INTEGRATION -->
<section class="section bg-white">
    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-lg-6">
                <span class="sec-label">WMO Standard</span>
                <h2>WIS 2.0 Integration</h2>
                <div class="overview-highlight mb-4">
                    Met-WebGIS provides seamless <strong>two-way integration with the WMO Information System 2.0 (WIS 2.0 Box)</strong>, enabling efficient data exchange and enhanced collaboration within the global meteorological community.
                </div>
 
                <h5 style="color:#052c65; font-weight:700; margin-bottom:10px;">
                    <i class="bi bi-download me-2" style="color:#087990;"></i>Data Consumption at the Data Consumer Level
                </h5>
                <p class="text-muted mb-3">Met-WebGIS acts as a WIS 2.0 consumer, allowing users to:</p>
                <ul class="feature-list mb-4">
                    <li>Search and discover available datasets</li>
                    <li>Subscribe to relevant data streams</li>
                    <li>Download meteorological data in real time</li>
                </ul>
 
                <h5 style="color:#052c65; font-weight:700; margin-bottom:10px;">
                    <i class="bi bi-upload me-2" style="color:#087990;"></i>Data Publication at the WIS 2.0 Node
                </h5>
                <p class="text-muted mb-3">Met-WebGIS also enables the sharing of locally generated products by:</p>
                <ul class="feature-list">
                    <li>Cataloguing datasets and products within the system</li>
                    
                </ul>
 
                <p class="text-muted mt-4">
                    This bidirectional integration ensures that users can both <strong>access global meteorological data</strong> and <strong>contribute their own products</strong> through WIS 2.0.
                </p>
            </div>
            <div class="col-lg-6">
                <img src="/images/wis2_image.png" alt="WIS 2.0 Integration Diagram" class="img-fluid rounded shadow-sm">
            </div>
        </div>
    </div>
</section>
<section class="section projects">
    <div class="container text-center">
        <span class="sec-label">Domains of Application</span>
        <h2>Where Met-WebGIS is Used</h2>
        <p class="text-muted mb-5" style="max-width:600px; margin:0 auto 40px;">Met-WebGIS serves any industry that relies on environmental monitoring, weather assessment and decision-support.</p>
        <div class="d-flex flex-wrap justify-content-center">
            <span class="app-chip"><i class="bi bi-cloud-lightning-rain"></i> Meteorology</span>
            <span class="app-chip"><i class="bi bi-water"></i> Hydrology</span>
            <span class="app-chip"><i class="bi bi-tree"></i> Environment</span>
            <span class="app-chip"><i class="bi bi-exclamation-triangle"></i> Disaster Management</span>
            <span class="app-chip"><i class="bi bi-truck"></i> Road &amp; Rail Transport</span>
            <span class="app-chip"><i class="bi bi-lightning-charge"></i> Energy Production</span>
            <span class="app-chip"><i class="bi bi-flower1"></i> Crop Management</span>
            <span class="app-chip"><i class="bi bi-wind"></i> Pollution Monitoring</span>
        </div>
</div>
    </section>
<section class="section bg-white">
    <div class="container">
        <div class="text-center mb-5"><span class="sec-label">Infrastructure</span><h2>Deployment Options</h2></div>
        <div class="row g-4 justify-content-center">
            <div class="col-md-5"><div class="deploy-card"><div class="deploy-icon"><i class="bi bi-server"></i></div><h5>Dedicated Server</h5><p>Purchase the system and manage servers locally on your own infrastructure. Full control over data, security and configuration.</p></div></div>
            <div class="col-md-5"><div class="deploy-card"><div class="deploy-icon"><i class="bi bi-cloud"></i></div><h5>SaaS / Cloud</h5><p>Subscribe to a monthly hosted service in the cloud. No hardware required — access Met-WebGIS from any browser, anywhere.</p></div></div>
        </div>
    </div>
</section>
<section class="cta-band">
    <div class="container text-center">
        <h2 class="mb-3">Interested in Met-WebGIS?</h2>
        <p class="mb-4" style="max-width:560px; margin:0 auto 32px;">Contact us to request a live demo, trial access or purchase information for your organization.</p>
        <div class="d-flex justify-content-center gap-3 flex-wrap">
            <a href="/info-electronics-systems-contact-us.php" class="btn-cta-white"><i class="bi bi-envelope me-2"></i>Contact Us</a>
            <a href="/info-electronics-systems-downloads.php" class="btn-cta-outline"><i class="bi bi-download me-2"></i>Download Brochure</a>
        </div>
    </div>
</section>

<?php include 'footer.php'; ?>
