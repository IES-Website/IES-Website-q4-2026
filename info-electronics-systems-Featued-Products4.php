<?php include 'header.php'; ?>

<link href="bootstrap-icons.min.css" rel="stylesheet">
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

    /* ── STICKY FILTER NAV ── */
    .filter-nav {
        position: sticky; top: 56px; z-index: 900;
        background: #fff; border-bottom: 2px solid #dce8f0;
    }
    .filter-nav-inner {
        display: flex; overflow-x: auto;
        max-width: 1300px; margin: 0 auto; padding: 0 5%;
        scrollbar-width: none;
    }
    .filter-nav-inner::-webkit-scrollbar { display: none; }
    .filter-tab {
        display: inline-flex; align-items: center; gap: 7px;
        padding: 13px 20px; font-size: 0.85rem; font-weight: 600;
        color: #445; text-decoration: none; white-space: nowrap;
        border-bottom: 3px solid transparent;
        transition: color 0.2s, border-color 0.2s; flex-shrink: 0;
    }
    .filter-tab:hover, .filter-tab.active { color: #005baa; border-bottom-color: #005baa; }

    /* ── OVERVIEW HIGHLIGHT ── */
    .overview-highlight {
        border-left: 5px solid #005baa; background: #eaf4fb;
        border-radius: 0 8px 8px 0; padding: 22px 26px;
        font-size: 1rem; line-height: 1.75; color: #222;
    }

    /* ── PRODUCT SECTIONS ── */
    .product-section { scroll-margin-top: 110px; padding: 70px 0; }
    .product-section:nth-child(odd)  { background: #fff; }
    .product-section:nth-child(even) { background: #f4f8fc; }

    /* ── PARTNER LOGO STRIP ── */
    .partner-logo-wrap {
        background: #fff; border: 2px solid #dce8f0; border-radius: 10px;
        padding: 24px 32px; display: inline-flex; align-items: center;
        justify-content: center; margin-bottom: 20px;
        box-shadow: 0 2px 10px rgba(0,50,100,0.07);
    }
    .partner-logo-wrap img {
        height: 72px; width: auto; object-fit: contain; display: block;
    }

    /* ── PRODUCT CARDS ── */
    .product-card {
        background: #fff; border-radius: 10px;
        box-shadow: 0 3px 16px rgba(0,50,100,0.09);
        transition: transform 0.22s, box-shadow 0.22s;
        height: 100%; overflow: hidden; display: flex; flex-direction: column;
    }
    .product-card:hover { transform: translateY(-5px); box-shadow: 0 12px 32px rgba(0,50,100,0.16); }

    .product-card-img {
        width: 100%; height: 190px; object-fit: cover; display: flex;
        align-items: center; justify-content: center; background: #dce8f0;
    }

    .product-card-img img {
        width: 100%;
        height: 100%;
        object-fit: contain;
    }

    /* Image placeholder when no image available */
    .product-card-img-placeholder {
        width: 100%; height: 190px;
        background: linear-gradient(135deg, #dce8f0 0%, #b8d9ee 100%);
        display: flex; align-items: center; justify-content: center;
        font-size: 3rem; color: #87b8d8;
    }

    .product-card-body { padding: 22px; flex: 1; }
    .product-card-body .product-tag {
        font-size: 0.7rem; font-weight: 700; letter-spacing: 2px;
        text-transform: uppercase; color: #087990;
        display: block; margin-bottom: 8px;
    }
    .product-card-body h4 {
        font-size: 1rem; font-weight: 700; color: #052c65;
        margin-bottom: 10px; line-height: 1.3;
    }
    .product-card-body p {
        font-size: 0.88rem; color: #556; line-height: 1.65; margin: 0; text-align: justify;  
    }

    .product-card-footer {
        padding: 14px 22px; background: #f8fbfe;
        border-top: 1px solid #dce8f0;
        display: flex; align-items: center; justify-content: space-between;
        flex-wrap: wrap; gap: 8px;
    }
    .product-card-footer .partner-name {
        font-size: 0.78rem; font-weight: 700; color: #778;
        text-transform: uppercase; letter-spacing: 1px;
    }
    .btn-enquire {
        display: inline-flex; align-items: center; gap: 6px;
        font-size: 0.82rem; font-weight: 700; color: #005baa;
        text-decoration: none; background: #eaf4fb;
        padding: 6px 14px; border-radius: 6px;
        transition: all 0.2s; border: none;
    }
    .btn-enquire:hover { background: #005baa; color: #fff; }

    /* ── FEATURE LIST ── */
    .feature-list { list-style: none; padding: 0; margin: 0; }
    .feature-list li {
        padding: 9px 0 9px 30px; position: relative;
        font-size: 0.93rem; border-bottom: 1px solid #edf3f8; color: #333;
		 text-align: left;
    }
    .feature-list li:last-child { border-bottom: none; }
    .feature-list li::before {
        content: '\F26E'; font-family: 'Bootstrap Icons';
        position: absolute; left: 0; top: 9px; color: #087990; font-size: 1rem;
    }

    /* ── ACCENT BAR ── */
    .accent-bar { width: 48px; height: 4px; border-radius: 2px; margin-bottom: 18px; background: #005baa; }

    /* ── SPEC TABLE ── */
    .spec-table { width: 100%; border-collapse: collapse; font-size: 0.88rem; border-radius: 8px; overflow: hidden; }
    .spec-table th {
        background: #052c65; color: #fff; padding: 10px 16px;
        text-align: left; font-weight: 600;
    }
    .spec-table td { padding: 9px 16px; border-bottom: 1px solid #dce8f0; color: #445; }
    .spec-table tr:last-child td { border-bottom: none; }
    .spec-table tr:nth-child(even) td { background: #f4f8fc; }

    /* ── PARTNER OVERVIEW CARDS (intro) ── */
    .partner-overview-card {
        background: #fff; border-radius: 10px;
        box-shadow: 0 3px 16px rgba(0,50,100,0.09);
        padding: 28px 24px; height: 100%;
        border-top: 4px solid #005baa;
        transition: transform 0.22s, box-shadow 0.22s;
        text-decoration: none; display: block; color: inherit;
    }
    .partner-overview-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 12px 32px rgba(0,50,100,0.16); color: inherit;
    }
    .partner-overview-card img {
        height: 72px; width: auto; object-fit: contain;
        display: block; margin-bottom: 16px;
    }
    .partner-overview-card h5 { font-size: 0.97rem; font-weight: 700; color: #052c65; margin-bottom: 6px; }
    .partner-overview-card p { font-size: 0.85rem; color: #556; line-height: 1.6; margin: 0; text-align: justify; }

    /* ── APP CHIPS ── */
    .app-chip {
        display: inline-flex; align-items: center; gap: 7px;
        background: #fff; border: 1.5px solid #b8d9ee; border-radius: 30px;
        padding: 7px 16px; font-size: 0.85rem; font-weight: 600;
        color: #052c65; margin: 4px 3px; transition: all 0.2s;
    }
    .app-chip:hover { background: #005baa; color: #fff; border-color: #005baa; }
    .app-chip i { color: #087990; }
    .app-chip:hover i { color: #fff; }

    /* ── CTA BAND ── */
    .cta-band { background: linear-gradient(135deg, #052c65 0%, #005baa 100%); padding: 56px 0; }
    .cta-band h2 { color: #fff; }
    .cta-band p { color: rgba(255,255,255,0.80); }
    .btn-cta-white {
        background: #fff; color: #052c65; font-weight: 700; border: none;
        padding: 12px 32px; border-radius: 6px; transition: background 0.2s, color 0.2s;
        text-decoration: none; display: inline-block;
    }
    .btn-cta-white:hover { background: #00c8ff; color: #fff; }
    .btn-cta-outline {
        border: 2px solid rgba(255,255,255,0.7); color: #fff; font-weight: 600;
        background: transparent; padding: 11px 30px; border-radius: 6px;
        transition: all 0.2s; text-decoration: none; display: inline-block;
    }
    .btn-cta-outline:hover { background: #fff; color: #052c65; }
</style>


<!-- ═══ HERO ═══════════════════════════════════════════════════════════ -->
<section class="page-hero">
    <div class="container position-relative">
        <nav aria-label="breadcrumb" class="mb-3">
            <ol class="breadcrumb mb-0" style="background:transparent; padding:0;">
                <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                <li class="breadcrumb-item"><a href="instruments-and-sensors.php">Instruments &amp; Sensors</a></li>
                <li class="breadcrumb-item active">Featured Products</li>
            </ol>
        </nav>
        <h1 class="mb-3">Featured Products</h1>
        <p class="lead">Instruments and sensors, covering meteorology, hydrometeorology, atmospheric profiling, solar radiation, air quality, ag‑horti applications, and early warning systems. </p>
    </div>
</section>


<!-- ═══ STICKY FILTER NAV ════════════════════════════════════════════ -->
<nav class="filter-nav">
    <div class="filter-nav-inner">
        <a class="filter-tab active" href="#davis">   <i class="bi bi-cloud-sun"></i>Davis Instruments</a>
        <a class="filter-tab"        href="#lufft">   <i class="bi bi-thermometer-half"></i> Lufft</a>
        <a class="filter-tab"        href="#osi">     <i class="bi bi-eye"></i>OSI</a>
        <a class="filter-tab"        href="#eko">     <i class="bi bi-sun"></i>EKO Instruments</a>
        <a class="filter-tab"        href="#picarro"> <i class="bi bi-wind"></i>Picarro</a>
        <a class="filter-tab"        href="#rdx">     <i class="bi bi-broadcast-pin"></i>Radiometrics</a>
        <a class="filter-tab"        href="#siap">    <i class="bi bi-hdd-network"></i>SIAP+MICROS</a>
    </div>
</nav>


<!-- ═══ PARTNER OVERVIEW ═════════════════════════════════════════════ -->
<section class="section bg-white">
    <div class="container">
        <div class="text-center mb-5">
            <span class="sec-label">Our Partners</span>
            <h2>Industry-Leading Manufacturers</h2>
            <p class="text-muted" style="max-width:580px; margin:0 auto;">
                IES collaborates with globally recognized manufacturers of hydrometeorological, environmental and meteorological instrumentation. Click any partner to jump to their featured products.
            </p>
        </div>
        <div class="card-grid">

            <a class="partner-overview-card" href="#davis">
                <img src="/images/partners/davis.jpg" alt="Davis Instruments">
                <h5>Davis Instruments</h5>
                <p>Advanced, Field-Grade weather stations, gateways, sensors for early warning systems, agricultural & horticultural applications. </p>
            </a>

            <a class="partner-overview-card" href="#lufft">
                <img src="/images/partners/lufft.jpg" alt="Lufft">
                <h5>Lufft</h5>
                <p>Precision climate sensors — Premium compact weather stations, road weather, visibility and ceilometer systems.</p>
            </a>

            <a class="partner-overview-card" href="#osi">
                <img src="/images/partners/osi.jpg" alt="OSI">
                <h5>Optical Scientific Inc. (OSI)</h5>
                <p>Advanced optical instruments for hydrometeorological and aviation applications including AWOS and visibility systems.</p>
            </a>

            <a class="partner-overview-card" href="#eko">
                <img src="/images/partners/eko.jpg" alt="EKO Instruments">
                <h5>EKO Instruments</h5>
                <p>High-accuracy solar radiation measurement equipment for meteorology, agriculture and renewable energy. </p>
            </a>

            <a class="partner-overview-card" href="#picarro">
                <img src="/images/partners/picarro.jpg" alt="Picarro">
                <h5>Picarro Inc.</h5>
                <p>Top-Tier, CRDS gas analyzers for greenhouse gas monitoring, stable isotope analysis and air quality measurement.</p>
            </a>

            <a class="partner-overview-card" href="#rdx">
                <img src="/images/partners/rdx.jpg" alt="Radiometrics">
                <h5>Radiometrics Corporation</h5>
                <p> Mission Critical, Microwave radiometers and RAPTOR® radar wind profilers for boundary layer and tropospheric atmospheric profiling. </p>
            </a>

            <a class="partner-overview-card" href="#siap">
                <img src="/images/partners/siapmicros.jpg" alt="SIAP+MICROS">
                <h5>SIAP+MICROS</h5>
                <p> Advanced, Hydrometric Measurements, dataloggers, water level sensors, atmospheric precipitation compliant with WMO, ISO and EPA standards.</p>
            </a>

        </div>
    </div>
</section>


<!-- ═════════════════════════════════════════════════════════════════
     DAVIS INSTRUMENTS
══════════════════════════════════════════════════════════════════ -->
<section class="product-section" id="davis">
    <div class="container">
        <div class="accent-bar"></div>
        <div class="d-flex align-items-center gap-4 flex-wrap mb-4">
            <div class="partner-logo-wrap">
                <img src="/images/partners/davis.jpg" alt="Davis Instruments">
            </div>
            <div>
                <span class="sec-label">Weather Stations &amp; Sensors</span>
                <h2 class="mb-1">Davis Instruments</h2>
                <p class="text-muted mb-0" style="font-size:0.93rem; max-width:560px;">
                    Manufacturer of field-grade weather stations, gateways and sensors for agriculture, horticulture, early warning systems and environmental monitoring.
                </p>
            </div>
        </div>

        <div class="card-grid">

            <!-- PRODUCT 1 -->
            <!--div class="product-card"changed-2026-6-15>
                <div class="product-card-img-placeholder"><i class="bi bi-cloud-sun-fill"></i></div>
                <div class="product-card-body">
                    <span class="product-tag">Weather Station</span>
                    <h4>Vantage Pro2 Plus™</h4>
                    <p>Advanced, wireless weather stations measuring temperature, humidity, barometric pressure, wind speed and direction, rainfall, UV and solar radiation. Ideal for research, agricul[...]
                </div>
                <div class="product-card-footer">
                    <span class="partner-name">Davis Instruments</span>
                    <a href="/davis-vantage-pro2.php" class="btn-enquire">
                        <i class="bi bi-envelope"></i> View Product
                    </a>
                </div>
		</div-->
			
<div class="product-card">
    <div class="product-card-img">
        <img src="images/Davis-Instruments/Davis-6262M.png" alt="Davis Vantage Pro2 Plus" />
    </div>

    <div class="product-card-body">
        <span class="product-tag">Weather Station</span>
        <h4>Vantage Pro2 Plus™</h4>
        <p>
            Advanced, wireless weather stations measuring temperature, humidity, barometric pressure,
            wind speed and direction, rainfall, UV and solar radiation. Ideal for research,
            agriculture and early warning networks.
        </p>
    </div>

    <div class="product-card-footer">
        <span class="partner-name">Davis Instruments</span>
        <a href="/davis-vantage-pro2.php" class="btn-enquire">
            <i class="bi bi-envelope"></i> View Product
        </a>
    </div>
</div>	

            <!-- PRODUCT 2 -->
            <div class="product-card">
				 <div class="product-card-img">
         				<img src=" images/Davis-Instruments/Davis-6803.png" alt="Enviromonitor" />
              </div>
                <div class="product-card-body">
                    <span class="product-tag">IoT Gateway</span>
                    <h4>EnviroMonitor™ Gateway</h4>
                    <p>Cellular-connected IoT gateway that aggregates data from multiple Davis sensors and transmits to the cloud in real time. Supports remote configuration, automated alerts, and API[...]
<p>
                </div>
                <div class="product-card-footer">
                    <span class="partner-name">Davis Instruments</span>
                    <a href=" /davis-enviromonitor-gateway.php" class="btn-enquire">
                        <i class="bi bi-envelope"></i> View Product
                    </a>
                </div>
            </div>

            <!-- PRODUCT 3 -->
            <div class="product-card">
                <!--div class="product-card-img-placeholder"><i class="bi bi-flower1"></i></div-->
				<div class="product-card-img">
         				<img src=" images/Davis-Instruments/Davis-6345.png" alt="Soil Station" />
					</div>
                <div class="product-card-body">
                    <span class="product-tag">Agricultural Station</span>
                    <h4>Leaf &amp; Soil Station</h4>
                    <p>Measures soil temperature, soil moisture and leaf wetness — critical parameters for disease risk modelling, irrigation scheduling and crop management. Compatible with Vantage [...]
                </div>
                <div class="product-card-footer">
                    <span class="partner-name">Davis Instruments</span>
                    <a href="/davis-leaf-soil-station.php" class="btn-enquire">
                        <i class="bi bi-envelope"></i> View Product
                    </a>
                </div>
            </div>

            <!-- PRODUCT 4 -->
            <div class="product-card">
                <!--div class="product-card-img-placeholder"><i class="bi bi-cloud-rain-fill"></i></div-->
				<div class="product-card-img">
         				<img src="images/Davis-Instruments/Davis-7210.png" alt="Air Quality" />
				</div>
                <div class="product-card-body">
                    <span class="product-tag">Sensor</span>
                    <h4>AirLink-Indoor/Outdoor Air Quality</h4>
                    <p>Affordable indoor/outdoor air quality node for hyper-local AQ awareness. <p>
                </div>
                <div class="product-card-footer">
                    <span class="partner-name">Davis Instruments</span>
                    <a href="/davis-airlink-aq.php" class="btn-enquire">
                        <i class="bi bi-envelope"></i> View product
                    </a>
                </div>
            </div>

<!--PRODUCT 5-->            
<div class="product-card">
                <!--div class="product-card-img-placeholder"><i class="bi bi-flower1"></i></div-->
				<div class="product-card-img">
         				<img src=" images/Davis-Instruments/Davis-6252M.png" alt="Ag Station" />
				</div>
                <div class="product-card-body">
                    <span class="product-tag">Agricultural Station</span>
                    <h4>Vantage Pro2</h4>
<p>Essentials, weather station ideal for school networks, farm networks, and community monitoring programs across Canada. <p>
                </div>
                <div class="product-card-footer">
                    <span class="partner-name">Davis Instruments</span>
                    <a href="/davis-vantage-pro2.php" class="btn-enquire">
                        <i class="bi bi-envelope"></i> View Product
                    </a>
                </div>
            </div>
        </div>

        <div class="mt-4 text-end">
            <a href="https://www.davisinstruments.com" target="_blank" rel="noopener"
               class="btn-enquire" style="font-size:0.88rem;">
                <i class="bi bi-box-arrow-up-right"></i> Visit Davis Instruments Website
            </a>
        </div>
    </div>
</section>


<!-- ═════════════════════════════════════════════════════════════════
     LUFFT
══════════════════════════════════════════════════════════════════ -->
<section class="product-section" id="lufft">
    <div class="container">
        <div class="accent-bar"></div>
        <div class="d-flex align-items-center gap-4 flex-wrap mb-4">
            <div class="partner-logo-wrap">
                <img src="/images/partners/lufft.jpg" alt="Lufft">
            </div>
            <div>
                <span class="sec-label">Precision Environment Monitoring Instruments</span>
                <h2 class="mb-1">Lufft</h2>
                <p class="text-muted mb-0" style="font-size:0.93rem; max-width:560px;">
                    Manufacturer of precision meteorological sensors renowned for reliability in harsh conditions from compact weather stations to road weather, visibility and ceilometer systems.
                </p>
            </div>
        </div>

        <div class="card-grid">

            <!-- PRODUCT 1 -->
            <div class="product-card">
                <div class="product-card-img-placeholder"><i class="bi bi-asterisk"></i></div>
                <div class="product-card-body">
                    <span class="product-tag">Compact Weather Station</span>
                    <h4>WS Series 600 — Compact Weather Sensor</h4>
                    <p>All-in-one compact weather sensors measuring multi-parameters in a single compact housing. <p>
                </div>
                <div class="product-card-footer">
                    <span class="partner-name">Lufft</span>
                    <a href="/lufft-ws600.php" class="btn-enquire">
                        <i class="bi bi-envelope"></i> View Product
                    </a>
                </div>
            </div>

            <!-- PRODUCT 2 -->
            <div class="product-card">
                <div class="product-card-img-placeholder"><i class="bi bi-eye-fill"></i></div>
                <div class="product-card-body">
                    <span class="product-tag">Road Sensor</span>
                    <h4>Road Condition Sensor</h4>
                    <p>Optical road condition sensor that measures surface from a distance of up to 15 m. <p>
                </div>
                <div class="product-card-footer">
                    <span class="partner-name">Lufft</span>
                    <a href=" /lufft-nirs31-umb.php" class="btn-enquire">
                        <i class="bi bi-envelope"></i> Enquire
                    </a>
                </div>
            </div>

            <!-- PRODUCT 3 -->
            <div class="product-card">
                <div class="product-card-img-placeholder"><i class="bi bi-snow2"></i></div>
                <div class="product-card-body">
                    <span class="product-tag">Snow Depth Sensor</span>
                    <h4>SONI Ultrasonic Snow Depth Sensor</h4>
                    <p>Non-contact ultrasonic sensor for precise snow depth measurement. Automatic temperature compensation ensures accuracy across wide temperature ranges. Used in avalanche warning s[...]
                </div>
                <div class="product-card-footer">
                    <span class="partner-name">Lufft</span>
                    <a href="/lufft-soni-snow-sensor.php" class="btn-enquire">
                        <i class="bi bi-envelope"></i> View Product
                    </a>
                </div>
            </div>

            <!-- PRODUCT 4 -->
            <div class="product-card">
                <div class="product-card-img-placeholder"><i class="bi bi-cloud-fill"></i></div>
                <div class="product-card-body">
                    <span class="product-tag">Ceilometer</span>
                    <h4>CHM 15k — Nimbus Ceilometer</h4>
                    <p>High-performance laser ceilometer measuring cloud base height up to 15 km, aerosol backscatter profiles and boundary layer height. Provides critical data for aviation meteorolog[...]
                </div>
                <div class="product-card-footer">
                    <span class="partner-name">Lufft</span>
                    <a href="/lufft-chm15k.php" class="btn-enquire">
                        <i class="bi bi-envelope"></i> View Product
                    </a>
                </div>
            </div>

        </div>

        <div class="mt-4 text-end">
            <a href="https://www.lufft.com" target="_blank" rel="noopener"
               class="btn-enquire" style="font-size:0.88rem;">
                <i class="bi bi-box-arrow-up-right"></i> Visit Lufft Website
            </a>
        </div>
    </div>
</section>

