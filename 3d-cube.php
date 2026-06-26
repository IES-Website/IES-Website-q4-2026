<?php include 'header.php'; ?>

<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
<style>
    .page-hero { background: linear-gradient(135deg, #001829 0%, #0d3b1e 60%, #1a6b35 100%); padding: 56px 0 44px; position: relative; overflow: hidden; }
    .page-hero::after { content: ''; position: absolute; right: -60px; top: -60px; width: 340px; height: 340px; border-radius: 50%; border: 55px solid rgba(26,107,53,0.15); pointer-events: none; }
    .page-hero h1 { color: #fff; }
    .page-hero p.lead { color: rgba(255,255,255,0.80); max-width: 660px; }
    .breadcrumb-item a { color: #00c8ff; text-decoration: none; }
    .breadcrumb-item.active { color: rgba(255,255,255,0.55); }
    .breadcrumb-item + .breadcrumb-item::before { color: rgba(255,255,255,0.35); }
    .sec-label { font-size: 0.72rem; font-weight: 700; letter-spacing: 3px; text-transform: uppercase; color: #087990; display: block; margin-bottom: 6px; }
    .overview-highlight { border-left: 5px solid #1a6b35; background: #eafaf0; border-radius: 0 8px 8px 0; padding: 22px 26px; font-size: 1rem; line-height: 1.75; color: #222; }
    .feature-list { list-style: none; padding: 0; margin: 0; }
    .feature-list li { padding: 9px 0 9px 30px; position: relative; font-size: 0.93rem; border-bottom: 1px solid #edf3f8; color: #333; }
    .feature-list li:last-child { border-bottom: none; }
    .feature-list li::before { content: '\F26E'; font-family: 'Bootstrap Icons'; position: absolute; left: 0; top: 9px; color: #1a6b35; font-size: 1rem; }
    .deploy-card { border: 2px solid #b8d9ee; border-radius: 10px; padding: 28px; text-align: center; height: 100%; background: #fff; transition: border-color 0.2s, box-shadow 0.2s; }
    .deploy-card:hover { border-color: #005baa; box-shadow: 0 6px 22px rgba(0,91,170,0.13); }
    .deploy-card .deploy-icon { font-size: 2.4rem; color: #005baa; margin-bottom: 14px; }
    .deploy-card h5 { color: #052c65; font-weight: 700; margin-bottom: 10px; }
    .deploy-card p { font-size: 0.9rem; color: #556; margin: 0; }
    .cta-band { background: linear-gradient(135deg, #0d3b1e 0%, #1a6b35 100%); padding: 56px 0; }
    .cta-band h2 { color: #fff; }
    .cta-band p { color: rgba(255,255,255,0.80); }
    .btn-cta-white { background: #fff; color: #0d3b1e; font-weight: 700; border: none; padding: 12px 32px; border-radius: 6px; transition: background 0.2s, color 0.2s; text-decoration: none; display: inline-block; }
    .btn-cta-white:hover { background: #00c8ff; color: #fff; }
    .btn-cta-outline { border: 2px solid rgba(255,255,255,0.7); color: #fff; font-weight: 600; background: transparent; padding: 11px 30px; border-radius: 6px; transition: all 0.2s; text-decoration: none; display: inline-block; }
    .btn-cta-outline:hover { background: #fff; color: #0d3b1e; }
    #cubeCarousel .carousel-inner { border-radius: 10px; overflow: hidden; }
    #cubeCarousel .carousel-inner img { height: 420px; object-fit: cover; }
    #cubeCarousel .carousel-caption { background: linear-gradient(to top, rgba(0,18,41,0.88) 0%, transparent 100%); border-radius: 0 0 10px 10px; left: 0; right: 0; bottom: 0; padding: 20px 20px 16px; }
</style>

<!-- HERO -->
<section class="page-hero">
    <div class="container position-relative">
        <nav aria-label="breadcrumb" class="mb-3">
            <ol class="breadcrumb mb-0" style="background:transparent; padding:0;">
                <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                <li class="breadcrumb-item"><a href="webgis.php">Software Products</a></li>
                <li class="breadcrumb-item active">3DV-Cube</li>
            </ol>
        </nav>
        <h1 class="mb-3">3DV-Cube</h1>
        <p class="lead">An innovative 3D Volumetric module for rendering and interactively displaying atmospheric data in its real three-dimensional and temporal environment.</p>
    </div>
</section>

<!-- CAROUSEL -->
<section class="section bg-white">
    <div class="container">
        <div id="cubeCarousel" class="carousel slide shadow-sm" data-bs-ride="carousel" data-bs-interval="4500">
            <div class="carousel-indicators">
                <button type="button" data-bs-target="#cubeCarousel" data-bs-slide-to="0" class="active"></button>
                <button type="button" data-bs-target="#cubeCarousel" data-bs-slide-to="1"></button>
                <button type="button" data-bs-target="#cubeCarousel" data-bs-slide-to="2"></button>
            </div>
            <div class="carousel-inner">
                <div class="carousel-item active">
                    <img src="/images/contentslide5.png" class="d-block w-100" alt="3DV-Cube Overview">
                    <div class="carousel-caption d-none d-md-block"><h5>3DV-Cube Platform</h5><p>Volumetric 3D atmospheric data rendering and analysis</p></div>
                </div>
                <div class="carousel-item">
                    <img src="/images/contentslide4.png" class="d-block w-100" alt="3DV-Cube Cross Section">
                    <div class="carousel-caption d-none d-md-block"><h5>Surface Cross-Sections</h5><p>Interactive slicing and pivoting through 3D data columns</p></div>
                </div>
                <div class="carousel-item">
                    <img src="/images/contentslide3.png" class="d-block w-100" alt="3DV-Cube Animation">
                    <div class="carousel-caption d-none d-md-block"><h5>Time Animation</h5><p>Animate weather events through time in a 3D environment</p></div>
                </div>
            </div>
            <button class="carousel-control-prev" type="button" data-bs-target="#cubeCarousel" data-bs-slide="prev"><span class="carousel-control-prev-icon"></span></button>
            <button class="carousel-control-next" type="button" data-bs-target="#cubeCarousel" data-bs-slide="next"><span class="carousel-control-next-icon"></span></button>
        </div>
    </div>
</section>

<!-- OVERVIEW -->
<section class="section">
    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-lg-6">
                <span class="sec-label">About 3DV-Cube</span>
                <h2>What is 3DV-Cube?</h2>
                <div class="overview-highlight mb-4">
                    The <strong>3DV-Cube</strong> is an innovative version of the IES WebGIS platform for
                    <strong>3D Volumetric processing and rendering of weather information</strong>. It offers
                    a unique set of multidimensional tools to analyse weather events in their real-life
                    three-dimensional and temporal environment.
                </div>
                <p class="text-muted">
                    The 3DV-Cube allows users to render and interactively display, pan, zoom, rotate and
                    pivot a selected column of 3D atmospheric information. Users can perform surface
                    cross-sections and animations in time to appreciate local and varying weather situations
                    at any location and altitude.
                </p>
                <p class="text-muted">
                    It is particularly powerful for analyzing volumetric atmospheric data from Numerical
                    Weather Prediction models, radar networks and other 3D data sources, providing forecasters
                    and meteorologists with tools that go far beyond traditional 2D map display.
                </p>
            </div>
            <div class="col-lg-6">
                <img src="/images/contentslide4.png" alt="3DV-Cube Volumetric Display"
                     class="img-fluid rounded shadow-sm">
            </div>
        </div>
    </div>
</section>

<!-- CAPABILITIES — uses .card .card-grid .card-icon -->
<section class="section projects">
    <div class="container">
        <div class="text-center mb-5">
            <span class="sec-label">Module Capabilities</span>
            <h2>3DV-Cube Features</h2>
        </div>
        <div class="card-grid">
            <div class="card">
                <div class="card-icon"><i class="bi bi-box" style="font-size:45px; color:#005baa;"></i></div>
                <h3>Volumetric Rendering</h3>
                <p>Render and interactively display a selected column of 3D atmospheric information.
                Pan, zoom, rotate and pivot through volumetric weather data with ease.</p>
            </div>
            <div class="card">
                <div class="card-icon"><i class="bi bi-scissors" style="font-size:45px; color:#005baa;"></i></div>
                <h3>Surface Cross-Sections</h3>
                <p>Perform surface cross-sections through any axis of the 3D data cube to reveal
                internal atmospheric structures and vertical profiles at any point.</p>
            </div>
            <div class="card">
                <div class="card-icon"><i class="bi bi-play-circle" style="font-size:45px; color:#005baa;"></i></div>
                <h3>Time Animation</h3>
                <p>Animate weather data through time in full 3D — appreciate how local and regional
                weather situations evolve across time within the volumetric environment.</p>
            </div>
            <div class="card">
                <div class="card-icon"><i class="bi bi-layers" style="font-size:45px; color:#005baa;"></i></div>
                <h3>Isosurfaces &amp; Isolines</h3>
                <p>Render Numerical Weather Prediction model outputs in gridded point value or symbol,
                isolines and isosurfaces for precise quantitative analysis.</p>
            </div>
            <div class="card">
                <div class="card-icon"><i class="bi bi-search" style="font-size:45px; color:#005baa;"></i></div>
                <h3>Quantitative Tools</h3>
                <p>Easy-to-use quantitative and information-retrieval tools to enhance qualitative
                visualizations with precise data values at any 3D location.</p>
            </div>
            <!--div class="card">
                <div class="card-icon"><i class="bi bi-grid-3x3" style="font-size:45px; color:#005baa;"></i></div>
                <h3>Details on Demand</h3>
                <p>Smart display logic eliminates clutter by presenting the most important details
                first, with deeper information available on demand as users zoom and explore.</p>
        </div-->
        </div>
    </div>
</section>

<!-- FEATURE LIST + USE CASES -->
<section class="section partners">
    <div class="container">
        <div class="row g-5">
            <div class="col-lg-6">
                <span class="sec-label">Full Feature List</span>
                <h2>All Capabilities</h2>
                <ul class="feature-list mt-3">
                    <li>3D volumetric rendering of atmospheric data columns</li>
                    <li>Interactive pan, zoom, rotate and pivot controls</li>
                    <li>Surface cross-sections on any axis</li>
                    <li>Time animation of 3D weather data</li>
                    <li>NWP model output rendering: gridded points, isolines, isosurfaces</li>
                    <li>Quantitative data retrieval at any 3D position</li>
                    <li>Details-on-demand smart Level-of-Detail rendering</li>
                    <li>Integration with Met-WebGIS and WAFS-WebGIS platforms</li>
                    <li>Web-enabled — accessible from any standard browser</li>
                </ul>
            </div>
            <div class="col-lg-6">
                <span class="sec-label">Use Cases</span>
                <h2>Who Uses 3DV-Cube?</h2>
                <p class="text-muted mb-4">
                    The 3DV-Cube is designed for professionals who need to go beyond traditional 2D
                    map displays and work directly with volumetric atmospheric data.
                </p>
                <ul class="feature-list">
                    <li>Meteorologists analyzing 3D storm structures</li>
                    <li>Aviation forecasters reviewing atmospheric conditions at altitude</li>
                    <li>Hydrologists modeling 3D precipitation volumes</li>
                    <li>Research teams working with NWP model outputs</li>
                    <li>Disaster management teams assessing severe weather events</li>
                    <li>Environmental monitoring agencies tracking pollution dispersion</li>
                </ul>
            </div>
        </div>
    </div>
</section>

<!-- DEPLOYMENT -->
<section class="section bg-white">
    <div class="container">
        <div class="text-center mb-5">
            <span class="sec-label">Infrastructure</span>
            <h2>Deployment Options</h2>
            <p class="text-muted" style="max-width:520px; margin:0 auto;">
                The 3DV-Cube module can be added to an existing WebGIS deployment or accessed as a
                standalone cloud-hosted service.
            </p>
        </div>
        <div class="row g-4 justify-content-center">
            <div class="col-md-5">
                <div class="deploy-card">
                    <div class="deploy-icon"><i class="bi bi-server"></i></div>
                    <h5>Dedicated Server</h5>
                    <p>Add the 3DV-Cube module to your existing on-premise WebGIS installation.
                    Full control over data and configuration.</p>
                </div>
            </div>
            <div class="col-md-5">
                <div class="deploy-card">
                    <div class="deploy-icon"><i class="bi bi-cloud"></i></div>
                    <h5>SaaS / Cloud</h5>
                    <p>Subscribe to a monthly cloud-hosted service. No hardware required —
                    access 3DV-Cube from any browser, anywhere.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- CTA -->
<section class="cta-band">
    <div class="container text-center">
        <h2 class="mb-3">Interested in 3DV-Cube?</h2>
        <p class="mb-4" style="max-width:560px; margin:0 auto 32px;">
            Contact us to request a live demo or to learn how 3DV-Cube can be integrated into
            your existing WebGIS environment.
        </p>
        <div class="d-flex justify-content-center gap-3 flex-wrap">
            <a href="/info-electronics-systems-contact-us.php" class="btn-cta-white">
                <i class="bi bi-envelope me-2"></i>Contact Us
            </a>
            <a href="/info-electronics-systems-downloads.php" class="btn-cta-outline">
                <i class="bi bi-download me-2"></i>Download WebGIS Brochure
            </a>
        </div>
    </div>
</section>

<?php include 'footer.php'; ?>
