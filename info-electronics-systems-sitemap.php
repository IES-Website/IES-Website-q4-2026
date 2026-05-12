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

    .sec-label { font-size: 0.72rem; font-weight: 700; letter-spacing: 3px; text-transform: uppercase; color: #087990; display: block; margin-bottom: 16px; }

    /* ── SITEMAP CARDS ── */
    .sitemap-card {
        background: #fff;
        border-radius: 10px;
        box-shadow: 0 3px 16px rgba(0,50,100,0.09);
        padding: 28px 28px 24px;
        height: 100%;
        border-top: 4px solid #005baa;
        transition: transform 0.22s, box-shadow 0.22s;
    }
    .sitemap-card:hover { transform: translateY(-4px); box-shadow: 0 10px 28px rgba(0,50,100,0.14); }

    .sitemap-card-header {
        display: flex;
        align-items: center;
        gap: 12px;
        margin-bottom: 18px;
        padding-bottom: 14px;
        border-bottom: 1px solid #edf3f8;
    }
    .sitemap-card-header .cat-icon {
        width: 42px; height: 42px;
        border-radius: 10px;
        background: #eaf4fb;
        color: #005baa;
        display: flex; align-items: center; justify-content: center;
        font-size: 1.2rem; flex-shrink: 0;
    }
    .sitemap-card-header h3 {
        font-size: 1rem;
        font-weight: 700;
        color: #052c65;
        margin: 0;
    }

    /* ── SITEMAP LINKS ── */
    .sitemap-links { list-style: none; padding: 0; margin: 0; }
    .sitemap-links li { margin-bottom: 2px; }
    .sitemap-links a {
        display: flex;
        align-items: center;
        gap: 8px;
        padding: 7px 10px;
        border-radius: 6px;
        font-size: 0.9rem;
        color: #334;
        text-decoration: none;
        transition: background 0.18s, color 0.18s;
    }
    .sitemap-links a i {
        font-size: 0.8rem;
        color: #b8d9ee;
        transition: color 0.18s;
        flex-shrink: 0;
    }
    .sitemap-links a:hover { background: #eaf4fb; color: #005baa; }
    .sitemap-links a:hover i { color: #005baa; }

    /* Sub-links (indented) */
    .sitemap-links .sub-link a {
        padding-left: 28px;
        font-size: 0.85rem;
        color: #556;
    }
    .sitemap-links .sub-link a::before {
        content: '—';
        font-size: 0.7rem;
        color: #b8d9ee;
        margin-right: 4px;
    }
    .sitemap-links .sub-link a i { display: none; }

    /* ── XML NOTICE ── */
    .xml-notice {
        background: #eaf4fb;
        border: 1px solid #b8d9ee;
        border-radius: 8px;
        padding: 16px 20px;
        display: flex;
        align-items: center;
        gap: 14px;
        font-size: 0.88rem;
        color: #334;
    }
    .xml-notice i { font-size: 1.4rem; color: #087990; flex-shrink: 0; }
    .xml-notice a { color: #005baa; font-weight: 600; }
</style>


<!-- HERO -->
<section class="page-hero">
    <div class="container position-relative">
        <nav aria-label="breadcrumb" class="mb-3">
            <ol class="breadcrumb mb-0" style="background:transparent; padding:0;">
                <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                <li class="breadcrumb-item active">Site Map</li>
            </ol>
        </nav>
        <h1 class="mb-3">Site Map</h1>
        <p class="lead">A complete overview of all pages on the Info-Electronics Systems website.</p>
    </div>
</section>


<section class="section bg-white">
    <div class="container">

        <!-- XML notice -->
        <div class="xml-notice mb-5">
            <i class="bi bi-filetype-xml"></i>
            <div>
                Looking for the XML sitemap for search engines?
                <a href="/sitemap.xml" target="_blank">View sitemap.xml</a>
            </div>
        </div>

        <div class="row g-4">

            <!-- ── HOME ── -->
            <div class="col-md-6 col-lg-4">
                <div class="sitemap-card">
                    <div class="sitemap-card-header">
                        <div class="cat-icon"><i class="bi bi-house-fill"></i></div>
                        <h3>Home</h3>
                    </div>
                    <ul class="sitemap-links">
                        <li><a href="index.php"><i class="bi bi-chevron-right"></i> Home</a></li>
                    </ul>
                </div>
            </div>

            <!-- ── COMPANY ── -->
            <div class="col-md-6 col-lg-4">
                <div class="sitemap-card">
                    <div class="sitemap-card-header">
                        <div class="cat-icon"><i class="bi bi-building"></i></div>
                        <h3>Company</h3>
                    </div>
                    <ul class="sitemap-links">
                        <li><a href="about-ies.php"><i class="bi bi-chevron-right"></i> About IES</a></li>
                        <li><a href="projects.php"><i class="bi bi-chevron-right"></i> Projects</a></li>
                        <li class="sub-link"><a href="projects.php#recent">Recently Completed</a></li>
                        <li class="sub-link"><a href="projects.php#ongoing">Ongoing Projects</a></li>
                        <li class="sub-link"><a href="projects.php#past">Past Projects</a></li>
                        <li><a href="partners.php"><i class="bi bi-chevron-right"></i> Partners</a></li>
                        <li><a href="news.php"><i class="bi bi-chevron-right"></i> News &amp; Updates</a></li>
                        <li><a href="info-electronics-systems-careers.php"><i class="bi bi-chevron-right"></i> Careers</a></li>
                    </ul>
                </div>
            </div>

            <!-- ── PROFESSIONAL SERVICES ── -->
            <div class="col-md-6 col-lg-4">
                <div class="sitemap-card">
                    <div class="sitemap-card-header">
                        <div class="cat-icon"><i class="bi bi-gear-fill"></i></div>
                        <h3>Professional Services</h3>
                    </div>
                    <ul class="sitemap-links">
                        <li><a href="professional-services.php"><i class="bi bi-chevron-right"></i> Overview</a></li>
                        <li class="sub-link"><a href="professional-services.php#software-development">Software Development</a></li>
                        <li class="sub-link"><a href="professional-services.php#systems-integration">Systems Integration</a></li>
                        <li class="sub-link"><a href="professional-services.php#quality-management">Quality Management</a></li>
                        <li class="sub-link"><a href="professional-services.php#pwgsc-contracting">PWGSC Contracting</a></li>
                    </ul>
                </div>
            </div>

            <!-- ── COMMERCIAL SERVICES ── -->
            <div class="col-md-6 col-lg-4">
                <div class="sitemap-card">
                    <div class="sitemap-card-header">
                        <div class="cat-icon"><i class="bi bi-briefcase-fill"></i></div>
                        <h3>Commercial Services</h3>
                    </div>
                    <ul class="sitemap-links">
                        <li><a href="commercial-services.php"><i class="bi bi-chevron-right"></i> Overview</a></li>
                        <li class="sub-link"><a href="commercial-services.php#aviation">Aviation</a></li>
                        <li class="sub-link"><a href="commercial-services.php#agriculture">Agriculture</a></li>
                        <li class="sub-link"><a href="commercial-services.php#energy">Energy</a></li>
                        <li class="sub-link"><a href="commercial-services.php#insurance">Insurance &amp; Financial</a></li>
                        <li class="sub-link"><a href="commercial-services.php#recreation">Recreation &amp; Entertainment</a></li>
                    </ul>
                </div>
            </div>

            <!-- ── SOFTWARE PRODUCTS ── -->
            <div class="col-md-6 col-lg-4">
                <div class="sitemap-card">
                    <div class="sitemap-card-header">
                        <div class="cat-icon"><i class="bi bi-code-slash"></i></div>
                        <h3>Software Products</h3>
                    </div>
                    <ul class="sitemap-links">
                        <li><a href="met-webgis.php"><i class="bi bi-chevron-right"></i> Met-WebGIS</a></li>
                        <li><a href="wafs-webgis.php"><i class="bi bi-chevron-right"></i> WAFS-WebGIS</a></li>
                        <li><a href="3d-cube.php"><i class="bi bi-chevron-right"></i> 3DV-Cube</a></li>
                        <li><a href="3d-globe.php"><i class="bi bi-chevron-right"></i> 3D-Globe</a></li>
                        <li><a href="amdar-webgis.php"><i class="bi bi-chevron-right"></i> AMDAR System</a></li>
                        <li><a href="sand-dust-storm.php"><i class="bi bi-chevron-right"></i> Sand &amp; Dust Storm Warning</a></li>
                        <li><a href="ews-ibf.php"><i class="bi bi-chevron-right"></i> EWS &amp; Impact-Based Forecasting</a></li>
                    </ul>
                </div>
            </div>

            <!-- ── INSTRUMENTS & SENSORS ── -->
            <div class="col-md-6 col-lg-4">
                <div class="sitemap-card">
                    <div class="sitemap-card-header">
                        <div class="cat-icon"><i class="bi bi-thermometer-half"></i></div>
                        <h3>Instruments &amp; Sensors</h3>
                    </div>
                    <ul class="sitemap-links">
                        <li><a href="instruments-and-sensors.php"><i class="bi bi-chevron-right"></i> Overview</a></li>
                        <li class="sub-link"><a href="instruments-and-sensors.php#weather">Weather Sensors</a></li>
                        <li class="sub-link"><a href="instruments-and-sensors.php#water">Water Measurement</a></li>
                        <li class="sub-link"><a href="instruments-and-sensors.php#airquality">Air Quality</a></li>
                        <li class="sub-link"><a href="instruments-and-sensors.php#soil">Soil &amp; Agriculture</a></li>
                        <li class="sub-link"><a href="instruments-and-sensors.php#dataacq">Data Acquisition</a></li>
                        <li class="sub-link"><a href="instruments-and-sensors.php#remote">Atmospheric Profiling</a></li>
                        <li><a href="info-electronics-systems-Featued-Products.php"><i class="bi bi-chevron-right"></i> Featured Products</a></li>
                        <li class="sub-link"><a href="info-electronics-systems-Featued-Products.php#davis">Davis Instruments</a></li>
                        <li class="sub-link"><a href="info-electronics-systems-Featued-Products.php#lufft">Lufft</a></li>
                        <li class="sub-link"><a href="info-electronics-systems-Featued-Products.php#osi">OSI</a></li>
                        <li class="sub-link"><a href="info-electronics-systems-Featued-Products.php#eko">EKO Instruments</a></li>
                        <li class="sub-link"><a href="info-electronics-systems-Featued-Products.php#picarro">Picarro</a></li>
                        <li class="sub-link"><a href="info-electronics-systems-Featued-Products.php#rdx">Radiometrics</a></li>
                        <li class="sub-link"><a href="info-electronics-systems-Featued-Products.php#siap">SIAP+MICROS</a></li>
                    </ul>
                </div>
            </div>

            <!-- ── UTILITY PAGES ── -->
            <div class="col-md-6 col-lg-4">
                <div class="sitemap-card">
                    <div class="sitemap-card-header">
                        <div class="cat-icon"><i class="bi bi-info-circle-fill"></i></div>
                        <h3>Utility Pages</h3>
                    </div>
                    <ul class="sitemap-links">
                        <li><a href="info-electronics-systems-contact-us.php"><i class="bi bi-chevron-right"></i> Contact Us</a></li>
                        <li><a href="info-electronics-systems-downloads.php"><i class="bi bi-chevron-right"></i> Downloads</a></li>
                        <li><a href="info-electronics-systems-sitemap.php"><i class="bi bi-chevron-right"></i> Site Map</a></li>
                        <li><a href="info-electronics-systems-privacy-policy.php"><i class="bi bi-chevron-right"></i> Privacy Notice</a></li>
                        <li><a href="info-electronics-systems-cookies.php"><i class="bi bi-chevron-right"></i> Cookies</a></li>
                        <li><a href="https://webmail.easyhosting.com/#/login" target="_blank" rel="noopener"><i class="bi bi-chevron-right"></i> Webmail <i class="bi bi-box-arrow-up-right ms-1" style="font-size:0.7rem;"></i></a></li>
                    </ul>
                </div>
            </div>

        </div>
    </div>
</section>

<?php include 'footer.php'; ?>
