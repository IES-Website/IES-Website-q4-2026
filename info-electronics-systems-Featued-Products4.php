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
                <div class="product-card-img">
         				<img src=" images/Lufft/Lufft-WS600.png" alt="Compact Weather Station" />
				</div>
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
                <div class="product-card-img">
         				<img src=" images/Lufft/Lufft-NIRS31.png" alt="Road Sensor" />
				</div>
                <div class="product-card-body">
                    <span class="product-tag">Road Sensor</span>
                    <h4>Road Condition Sensor</h4>
                    <p>Optical road condition sensor that measures surface from a distance of up to 15 m. <p>
                </div>
                <div class="product-card-footer">
                    <span class="partner-name">Lufft</span>
                    <a href=" /lufft-nirs31-umb.php" class="btn-enquire">
                        <i class="bi bi-envelope"></i> View Product
                    </a>
                </div>
            </div>

            <!-- PRODUCT 3 -->
            <div class="product-card">
                <div class="product-card-img">
         				<img src=" images/Lufft/Lufft-SHM 30_31.png" alt="Snow Depth" />
				</div>
                <div class="product-card-body">
                    <span class="product-tag">Snow Depth Sensor</span>
                    <h4>Ultrasonic Snow Depth Sensor</h4>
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
                <div class="product-card-img">
         				<img src=" images/Lufft/Lufft-CHM 8K _ 15.png" alt="Ceilometer" />
				</div>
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
 <!-- PRODUCT 5 -->
            <div class="product-card">
                <div class="product-card-img">
         				<img src=" images/Lufft/Lufft-VS2k.png" alt="Visiibility" />
				</div>
                <div class="product-card-body">
                    <span class="product-tag">Visibility Sensor</span>
                    <h4>Compact Visibility Sensor</h4>
                    <p>Compact, reliable visibility sensor designed for short‑range applications up to 2km. It delivers accurate visibility measurements </p>
                </div>
                <div class="product-card-footer">
                    <span class="partner-name">Lufft</span>
                    <a href="lufft-vs2k.php" class="btn-enquire">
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

<!-- ═══════════════════════════════════════════════════════════════════
     OSI — OPTICAL SCIENTIFIC INC.
════════════════════════════════════════════════════════════════════ -->
<section class="product-section" id="osi">
    <div class="container">
        <div class="accent-bar"></div>
        <div class="d-flex align-items-center gap-4 flex-wrap mb-4">
            <div class="partner-logo-wrap">
                <img src="/images/partners/osi.jpg" alt="Optical Scientific Inc.">
            </div>
            <div>
                <span class="sec-label">Optical Meteorological Instruments</span>
                <h2 class="mb-1">Optical Scientific Inc. (OSI)</h2>
                <p class="text-muted mb-0" style="font-size:0.93rem; max-width:560px;">
                    Developer of advanced optical instruments for aviation, AWOS, visibility, precipitation, airflow and turbulence measurement — trusted by meteorological organizations and airports worldwide.
                </p>
            </div>
        </div>
 
        <div class="row g-4 align-items-start">
            <div class="col-lg-7">
                <div class="card-grid" style="grid-template-columns: 1fr 1fr;">
 
                    <!-- PRODUCT 1 -->
                    <div class="product-card">
                        <div class="product-card-img">
         				<img src="images/Osi/OSI-430-DSP-WIVIS.png " alt="Visiibility" />
						</div>
                        <div class="product-card-body">
                            <span class="product-tag">Visibility</span>
                            <h4>OWI-430 — Present Weather &amp; Visibility Sensor</h4>
                            <p>Optical present weather sensor measuring visibility, precipitation type and intensity. Detects rain, drizzle, snow, freezing rain and mixed precipitation.</p>
                        </div>
                        <div class="product-card-footer">
                            <span class="partner-name">OSI</span>
                            <a href="osi-owi430.php" class="btn-enquire"><i class="bi bi-envelope"></i> View Product</a>
                        </div>
                    </div>
 
                    <!-- PRODUCT 2 -->
                    <div class="product-card">
                         <div class="product-card-img">
         				<img src="images/Osi/OSI-HazMET100.png" alt="Portable Weather Station" />
						</div>
                        <div class="product-card-body">
                            <span class="product-tag">Portable SAM</span>
                            <h4>Portable SAM (Station for Atmospheric Measurement)</h4>
                            <p> Rapid‑deploy atmospheric monitoring system engineered for emergency response</p>
                        </div>
                        <div class="product-card-footer">
                            <span class="partner-name">OSI</span>
                            <a href="osi-hazmet100.php" class="btn-enquire"><i class="bi bi-envelope"></i> View Product</a>
                        </div>
                    </div>
 
                    <!-- PRODUCT 3 -->
                    <div class="product-card">
                        <div class="product-card-img">
         				<img src="images/Osi/OSI-AWOS AV.png" alt="FAA AWOS" />
						</div>
                        <div class="product-card-body">
                            <span class="product-tag">FAA AWOS</span>
                            <h4>OSI AWOS</h4>
                            <p>Complete Automated Weather Observation System sensor package for airport and heliport meteorology. Measures all ICAO-required parameters.</p>
                        </div>
                        <div class="product-card-footer">
                            <span class="partner-name">OSI</span>
                            <a href="osi-awos-av.php" class="btn-enquire"><i class="bi bi-envelope"></i> Enquire</a>
                        </div>
                    </div>
 					<!-- PRODUCT 4 -->
                    <div class="product-card">
                        <div class="product-card-img">
         				<img src="images/Osi/OSI-MAWOS.png" alt="Modular AWOS" />
						</div>
                        <div class="product-card-body">
                            <span class="product-tag">Modular AWOS</span>
                            <h4>Modular AWOS</h4>
                            <p>Modular AWOS engineered to support airports and heliports with dependable, real‑time aviation weather intelligence.</p>
                        </div>
                        <div class="product-card-footer">
                            <span class="partner-name">OSI</span>
                            <a href="osi-m-awos-432.php" class="btn-enquire"><i class="bi bi-envelope"></i> View Product</a>
                        </div>
                    </div>
 
                    <!-- PRODUCT 5 -->
                    <div class="product-card">
                         <div class="product-card-img">
         				<img src="images/Osi/OSI-LOA-005.png" alt="Turbulance" />
						</div>
                        <div class="product-card-body">
                            <span class="product-tag">Turbulence</span>
                            <h4>OSI Turbulence Detection System</h4>
                            <p>Optical turbulence sensor for detecting low-level wind shear and atmospheric turbulence near runways.</p>
                        </div>
                        <div class="product-card-footer">
                            <span class="partner-name">OSI</span>
                            <a href="osi-loa005.php" class="btn-enquire"><i class="bi bi-envelope"></i> View Product</a>
                        </div>
                    </div>
 
                </div>
            </div>
            <div class="col-lg-5">
                <div class="card" style="border-left: 5px solid #005baa;">
                    <div class="card-icon"><i class="bi bi-airplane" style="font-size:40px; color:#005baa;"></i></div>
                    <h3>AWOS &amp; Aviation Meteorology</h3>
                    <p>IES has deployed OSI-based AWOS sensor suites across 10 heliport sites in India — providing precise, ICAO-compliant weather observations for safe aviation operations in diverse terrain and climate conditions.</p>
                    <ul class="feature-list mt-3">
                        <li>FAA and ICAO compliant sensor designs</li>
                        <li>Proven in tropical, desert and mountain climates</li>
                        <li>Compatible with IES WebGIS data display</li>
                        <li>Minimal maintenance no-moving-parts designs</li>
                    </ul>
                </div>
                <div class="mt-3 text-end">
                    <a href="https://www.opticalscientific.com" target="_blank" rel="noopener"
                       class="btn-enquire" style="font-size:0.88rem;">
                        <i class="bi bi-box-arrow-up-right"></i> Visit OSI Website
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>
 
 
<!-- ═══════════════════════════════════════════════════════════════════
     EKO INSTRUMENTS
════════════════════════════════════════════════════════════════════ -->
<section class="product-section" id="eko">
    <div class="container">
        <div class="accent-bar"></div>
        <div class="d-flex align-items-center gap-4 flex-wrap mb-4">
            <div class="partner-logo-wrap">
                <img src="/images/partners/eko.jpg" alt="EKO Instruments">
            </div>
            <div>
                <span class="sec-label">Solar Radiation Measurement</span>
                <h2 class="mb-1">EKO Instruments</h2>
                <p class="text-muted mb-0" style="font-size:0.93rem; max-width:560px;">
                    High-accuracy solar radiation measurement equipment for meteorology, agricultural research and renewable energy resource assessment — compliant with WMO and ISO 9060 standards.
                </p>
            </div>
        </div>
 
        <div class="row g-5 align-items-center">
            <div class="col-lg-6">
                <div class="card-grid">
 
                    <!-- PRODUCT 1 -->
                    <div class="product-card">
                        <div class="product-card-img-placeholder"><i class="bi bi-sun-fill" style="color:#d97706;"></i></div>
                        <div class="product-card-body">
                            <span class="product-tag">Pyranometer</span>
                            <h4>MS-80 Pyranometer</h4>
                            <p>Secondary standard pyranometer for global solar radiation measurement. ISO 9060:2018 Class A compliant. Used in climate research, solar energy assessment and professional weather stations requiring the highest accuracy.</p>
                        </div>
                        <div class="product-card-footer">
                            <span class="partner-name">EKO Instruments</span>
                            <a href="/info-electronics-systems-contact-us.php" class="btn-enquire"><i class="bi bi-envelope"></i> Enquire</a>
                        </div>
                    </div>
 
                    <!-- PRODUCT 2 -->
                    <div class="product-card">
                        <div class="product-card-img-placeholder"><i class="bi bi-brightness-high-fill" style="color:#d97706;"></i></div>
                        <div class="product-card-body">
                            <span class="product-tag">Pyrheliometer</span>
                            <h4>MS-57 Pyrheliometer</h4>
                            <p>World Meteorological Organization (WMO) secondary standard pyrheliometer for direct normal irradiance (DNI) measurement. Essential for Concentrated Solar Power (CSP) site assessment and climate observation networks.</p>
                        </div>
                        <div class="product-card-footer">
                            <span class="partner-name">EKO Instruments</span>
                            <a href="/info-electronics-systems-contact-us.php" class="btn-enquire"><i class="bi bi-envelope"></i> Enquire</a>
                        </div>
                    </div>
 
                    <!-- PRODUCT 3 -->
                    <div class="product-card">
                        <div class="product-card-img-placeholder"><i class="bi bi-lightning-charge-fill" style="color:#d97706;"></i></div>
                        <div class="product-card-body">
                            <span class="product-tag">Solar Tracker</span>
                            <h4>STR-22G Solar Tracker</h4>
                            <p>Two-axis solar tracker for pyrheliometer and shaded pyranometer mounting. GPS-synchronized tracking with high positional accuracy. Designed for unattended long-term deployment at remote monitoring stations.</p>
                        </div>
                        <div class="product-card-footer">
                            <span class="partner-name">EKO Instruments</span>
                            <a href="/info-electronics-systems-contact-us.php" class="btn-enquire"><i class="bi bi-envelope"></i> Enquire</a>
                        </div>
                    </div>
 
                    <!-- PRODUCT 4 -->
                    <div class="product-card">
                        <div class="product-card-img-placeholder"><i class="bi bi-graph-up" style="color:#d97706;"></i></div>
                        <div class="product-card-body">
                            <span class="product-tag">PAR Sensor</span>
                            <h4>ML-020 PAR Quantum Sensor</h4>
                            <p>Photosynthetically Active Radiation (PAR) quantum sensor for agricultural and ecological applications. Measures light in the 400–700 nm waveband critical for plant growth modelling and crop yield forecasting.</p>
                        </div>
                        <div class="product-card-footer">
                            <span class="partner-name">EKO Instruments</span>
                            <a href="/info-electronics-systems-contact-us.php" class="btn-enquire"><i class="bi bi-envelope"></i> Enquire</a>
                        </div>
                    </div>
 
                </div>
            </div>
            <div class="col-lg-6">
                <span class="sec-label">Applications</span>
                <h2>Where EKO Instruments Are Used</h2>
                <p class="text-muted mb-4">EKO solar radiation instruments serve a wide range of industries and research disciplines where accurate solar energy measurement is critical.</p>
                <div class="mb-4">
                    <span class="app-chip"><i class="bi bi-sun"></i> Climate Monitoring</span>
                    <span class="app-chip"><i class="bi bi-lightning-charge"></i> Solar Energy (PV &amp; CSP)</span>
                    <span class="app-chip"><i class="bi bi-flower1"></i> Crop Management</span>
                    <span class="app-chip"><i class="bi bi-tree"></i> Ecology Research</span>
                    <span class="app-chip"><i class="bi bi-thermometer-sun"></i> Evapotranspiration</span>
                    <span class="app-chip"><i class="bi bi-building"></i> Building Energy Modelling</span>
                </div>
                <div style="border-radius:10px; overflow:hidden; box-shadow:0 3px 16px rgba(0,50,100,0.09);">
                    <table class="spec-table">
                        <thead><tr><th>Parameter</th><th>Instrument Type</th></tr></thead>
                        <tbody>
                            <tr><td>Global Horizontal Irradiance (GHI)</td><td>Pyranometer</td></tr>
                            <tr><td>Direct Normal Irradiance (DNI)</td><td>Pyrheliometer + Tracker</td></tr>
                            <tr><td>Diffuse Horizontal Irradiance (DHI)</td><td>Shaded Pyranometer</td></tr>
                            <tr><td>Photosynthetically Active Radiation</td><td>PAR Quantum Sensor</td></tr>
                            <tr><td>Reflected Solar Radiation</td><td>Albedometer</td></tr>
                        </tbody>
                    </table>
                </div>
                <div class="mt-3 text-end">
                    <a href="https://www.eko-instruments.com" target="_blank" rel="noopener"
                       class="btn-enquire" style="font-size:0.88rem;">
                        <i class="bi bi-box-arrow-up-right"></i> Visit EKO Instruments Website
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>
 
 
<!-- ═══════════════════════════════════════════════════════════════════
     PICARRO
════════════════════════════════════════════════════════════════════ -->
<section class="product-section" id="picarro">
    <div class="container">
        <div class="accent-bar"></div>
        <div class="d-flex align-items-center gap-4 flex-wrap mb-4">
            <div class="partner-logo-wrap">
                <img src="/images/partners/picarro.jpg" alt="Picarro Inc.">
            </div>
            <div>
                <span class="sec-label">Gas Analysis &amp; Trace Detection</span>
                <h2 class="mb-1">Picarro Inc.</h2>
                <p class="text-muted mb-0" style="font-size:0.93rem; max-width:560px;">
                    Manufacturer of Cavity Ring-Down Spectroscopy (CRDS) analyzers for greenhouse gas monitoring, stable isotope analysis and industrial emissions measurement — with parts-per-billion sensitivity.
                </p>
            </div>
        </div>
 
        <div class="row g-5 align-items-start">
            <div class="col-lg-5">
                <span class="sec-label">Technology</span>
                <h3>Cavity Ring-Down Spectroscopy (CRDS)</h3>
                <div class="overview-highlight mb-4" style="border-left-color:#198754; background:#eafaf0;">
                    Picarro analyzers use <strong>laser-based CRDS technology</strong> to measure gas concentrations with unmatched precision — detecting molecules at parts-per-billion and parts-per-trillion levels without consumables, calibration gas or complex maintenance procedures.
                </div>
                <ul class="feature-list">
                    <li>Parts-per-billion (ppb) and parts-per-trillion (ppt) sensitivity</li>
                    <li>No consumables or carrier gases required</li>
                    <li>Minimal calibration and maintenance</li>
                    <li>Continuous, unattended long-term operation</li>
                    <li>Simultaneous multi-gas measurement</li>
                    <li>Portable and rack-mount form factors available</li>
                </ul>
                <div class="mt-3 text-end">
                    <a href="https://www.picarro.com" target="_blank" rel="noopener"
                       class="btn-enquire" style="font-size:0.88rem;">
                        <i class="bi bi-box-arrow-up-right"></i> Visit Picarro Website
                    </a>
                </div>
            </div>
 
            <div class="col-lg-7">
                <div class="card-grid">
 
                    <!-- PRODUCT 1 -->
                    <div class="product-card">
                        <div class="product-card-img-placeholder"><i class="bi bi-wind" style="color:#198754;"></i></div>
                        <div class="product-card-body">
                            <span class="product-tag">Greenhouse Gas Analyzer</span>
                            <h4>G2301 — CO₂ / CH₄ / H₂O Analyzer</h4>
                            <p>Simultaneous measurement of carbon dioxide, methane and water vapor. WMO-compatible precision for atmospheric monitoring networks, flux tower deployments and greenhouse gas compliance reporting.</p>
                        </div>
                        <div class="product-card-footer">
                            <span class="partner-name">Picarro</span>
                            <a href="/info-electronics-systems-contact-us.php" class="btn-enquire"><i class="bi bi-envelope"></i> Enquire</a>
                        </div>
                    </div>
 
                    <!-- PRODUCT 2 -->
                    <div class="product-card">
                        <div class="product-card-img-placeholder"><i class="bi bi-droplet" style="color:#198754;"></i></div>
                        <div class="product-card-body">
                            <span class="product-tag">Isotope Analyzer</span>
                            <h4>L2140-i — Water Isotope Analyzer</h4>
                            <p>High-precision liquid and vapor water isotope analyzer (δ¹⁸O, δD, δ¹⁷O). Used for hydrology, paleoclimate research, atmospheric water cycle studies and source partitioning applications.</p>
                        </div>
                        <div class="product-card-footer">
                            <span class="partner-name">Picarro</span>
                            <a href="/info-electronics-systems-contact-us.php" class="btn-enquire"><i class="bi bi-envelope"></i> Enquire</a>
                        </div>
                    </div>
 
                    <!-- PRODUCT 3 -->
                    <div class="product-card">
                        <div class="product-card-img-placeholder"><i class="bi bi-broadcast" style="color:#198754;"></i></div>
                        <div class="product-card-body">
                            <span class="product-tag">Emissions Monitoring</span>
                            <h4>G4302 — N₂O / CO Emissions Analyzer</h4>
                            <p>Simultaneous nitrous oxide and carbon monoxide measurement for industrial stack monitoring, agricultural emissions studies and urban air quality research. Meets EPA performance specifications.</p>
                        </div>
                        <div class="product-card-footer">
                            <span class="partner-name">Picarro</span>
                            <a href="/info-electronics-systems-contact-us.php" class="btn-enquire"><i class="bi bi-envelope"></i> Enquire</a>
                        </div>
                    </div>
 
                    <!-- PRODUCT 4 -->
                    <div class="product-card">
                        <div class="product-card-img-placeholder"><i class="bi bi-geo-alt-fill" style="color:#198754;"></i></div>
                        <div class="product-card-body">
                            <span class="product-tag">Mobile / Survey</span>
                            <h4>Surveyor — Mobile Gas Mapping System</h4>
                            <p>Vehicle-mounted gas detection and mapping system. Combines CRDS analyzer with GPS to produce high-resolution geospatial maps of gas concentrations — used for pipeline leak surveys and urban greenhouse gas mapping.</p>
                        </div>
                        <div class="product-card-footer">
                            <span class="partner-name">Picarro</span>
                            <a href="/info-electronics-systems-contact-us.php" class="btn-enquire"><i class="bi bi-envelope"></i> Enquire</a>
                        </div>
                    </div>
 
                </div>
            </div>
        </div>
    </div>
</section>
 
 
<!-- ═══════════════════════════════════════════════════════════════════
     RADIOMETRICS CORPORATION
════════════════════════════════════════════════════════════════════ -->
<section class="product-section" id="rdx">
    <div class="container">
        <div class="accent-bar"></div>
        <div class="d-flex align-items-center gap-4 flex-wrap mb-4">
            <div class="partner-logo-wrap">
                <img src="/images/partners/rdx.jpg" alt="Radiometrics Corporation">
            </div>
            <div>
                <span class="sec-label">Atmospheric Profiling</span>
                <h2 class="mb-1">Radiometrics Corporation (RDX)</h2>
                <p class="text-muted mb-0" style="font-size:0.93rem; max-width:560px;">
                    World-leading manufacturer of microwave radiometers and RAPTOR® radar wind profilers for boundary layer and tropospheric atmospheric profiling — used by military, aviation and meteorological organizations globally.
                </p>
            </div>
        </div>
 
        <div class="row g-5 align-items-start">
            <div class="col-lg-7">
                <div class="card-grid">
 
                    <!-- PRODUCT 1 -->
                    <div class="product-card">
                        <div class="product-card-img-placeholder"><i class="bi bi-broadcast-pin" style="color:#6f42c1;"></i></div>
                        <div class="product-card-body">
                            <span class="product-tag">Microwave Radiometer</span>
                            <h4>MP-3000A Microwave Profiler</h4>
                            <p>35-channel passive microwave radiometer producing continuous temperature, humidity and liquid water profiles through the full troposphere. Provides sounding data at high temporal resolution without radiosondes — ideal for nowcasting and NWP data assimilation.</p>
                        </div>
                        <div class="product-card-footer">
                            <span class="partner-name">Radiometrics</span>
                            <a href="/info-electronics-systems-contact-us.php" class="btn-enquire"><i class="bi bi-envelope"></i> Enquire</a>
                        </div>
                    </div>
 
                    <!-- PRODUCT 2 -->
                    <div class="product-card">
                        <div class="product-card-img-placeholder"><i class="bi bi-reception-4" style="color:#6f42c1;"></i></div>
                        <div class="product-card-body">
                            <span class="product-tag">Radar Wind Profiler</span>
                            <h4>RAPTOR® Radar Wind Profiler</h4>
                            <p>Boundary layer and lower tropospheric radar wind profiler measuring horizontal wind speed and direction profiles up to 4 km altitude. Used for aviation weather support, NWP model validation and severe weather monitoring.</p>
                        </div>
                        <div class="product-card-footer">
                            <span class="partner-name">Radiometrics</span>
                            <a href="/info-electronics-systems-contact-us.php" class="btn-enquire"><i class="bi bi-envelope"></i> Enquire</a>
                        </div>
                    </div>
 
                    <!-- PRODUCT 3 -->
                    <div class="product-card">
                        <div class="product-card-img-placeholder"><i class="bi bi-layers-fill" style="color:#6f42c1;"></i></div>
                        <div class="product-card-body">
                            <span class="product-tag">Boundary Layer Profiler</span>
                            <h4>TP/WVP-3000 Tropospheric Profiler</h4>
                            <p>Combined temperature and water vapor profiler optimized for boundary layer applications including renewable energy siting, dispersion modelling and urban heat island research.</p>
                        </div>
                        <div class="product-card-footer">
                            <span class="partner-name">Radiometrics</span>
                            <a href="/info-electronics-systems-contact-us.php" class="btn-enquire"><i class="bi bi-envelope"></i> Enquire</a>
                        </div>
                    </div>
 
                    <!-- PRODUCT 4 -->
                    <div class="product-card">
                        <div class="product-card-img-placeholder"><i class="bi bi-wind" style="color:#6f42c1;"></i></div>
                        <div class="product-card-body">
                            <span class="product-tag">Wind Energy</span>
                            <h4>WP-3100 Wind Profiling Radiometer</h4>
                            <p>Purpose-built for wind energy resource assessment — provides continuous hub-height and rotor-swept-zone wind profiles without the cost and permitting challenges of tall met masts. Compliant with IEA Task 32 guidelines.</p>
                        </div>
                        <div class="product-card-footer">
                            <span class="partner-name">Radiometrics</span>
                            <a href="/info-electronics-systems-contact-us.php" class="btn-enquire"><i class="bi bi-envelope"></i> Enquire</a>
                        </div>
                    </div>
 
                </div>
            </div>
            <div class="col-lg-5">
                <div class="card" style="border-left: 5px solid #6f42c1;">
                    <div class="card-icon"><i class="bi bi-award-fill" style="font-size:40px; color:#6f42c1;"></i></div>
                    <h3>Notable IES Deployment</h3>
                    <p>IES supplied a network of <strong>20 Radiometrics microwave atmospheric profiling radiometers</strong> to the Indian Air Force — one of the largest single-order deployments of this technology in the region, providing continuous upper-air profiling across strategic air bases.</p>
                </div>
                <div class="card mt-3">
                    <div class="card-body" style="padding:20px;">
                        <h5 style="color:#052c65; margin-bottom:12px;">Advantages Over Radiosondes</h5>
                        <ul class="feature-list">
                            <li>Continuous profiles — no balloon launches required</li>
                            <li>No consumables or disposable sondes</li>
                            <li>High temporal resolution (every 60 seconds)</li>
                            <li>Fully unattended autonomous operation</li>
                            <li>Lower long-term operational costs</li>
                        </ul>
                    </div>
                </div>
                <div class="mt-3 text-end">
                    <a href="https://www.radiometrics.com" target="_blank" rel="noopener"
                       class="btn-enquire" style="font-size:0.88rem;">
                        <i class="bi bi-box-arrow-up-right"></i> Visit Radiometrics Website
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>
 
 
<!-- ═══════════════════════════════════════════════════════════════════
     SIAP+MICROS
════════════════════════════════════════════════════════════════════ -->
<section class="product-section" id="siap">
    <div class="container">
        <div class="accent-bar"></div>
        <div class="d-flex align-items-center gap-4 flex-wrap mb-4">
            <div class="partner-logo-wrap">
                <img src="/images/partners/siapmicros.jpg" alt="SIAP+MICROS">
            </div>
            <div>
                <span class="sec-label">Telemetry &amp; Data Acquisition</span>
                <h2 class="mb-1">SIAP+MICROS</h2>
                <p class="text-muted mb-0" style="font-size:0.93rem; max-width:560px;">
                    Specialist in hydrometeorological telemetry and data acquisition systems, compliant with WMO, ISO, CEI and EPA standards — providing robust data transmission infrastructure for national monitoring networks.
                </p>
            </div>
        </div>
 
        <div class="row g-5 align-items-start">
            <div class="col-lg-6">
                <div class="card-grid">
 
                    <!-- PRODUCT 1 -->
                    <div class="product-card">
                        <div class="product-card-img-placeholder"><i class="bi bi-hdd-stack-fill"></i></div>
                        <div class="product-card-body">
                            <span class="product-tag">Data Logger</span>
                            <h4>DATALOG — Multi-Channel Datalogger</h4>
                            <p>Ruggedized multi-channel datalogger for hydrometeorological stations. Programmable sampling intervals, onboard storage, multiple communication interfaces (serial, GSM, PSTN, radio, satellite) and low-power design for solar-powered remote sites.</p>
                        </div>
                        <div class="product-card-footer">
                            <span class="partner-name">SIAP+MICROS</span>
                            <a href="/info-electronics-systems-contact-us.php" class="btn-enquire"><i class="bi bi-envelope"></i> Enquire</a>
                        </div>
                    </div>
 
                    <!-- PRODUCT 2 -->
                    <div class="product-card">
                        <div class="product-card-img-placeholder"><i class="bi bi-droplet-half"></i></div>
                        <div class="product-card-body">
                            <span class="product-tag">Hydrological Sensor</span>
                            <h4>Water Level Sensor &amp; Gauge</h4>
                            <p>Pressure-based water level sensor for rivers, lakes and reservoirs. High accuracy, low drift, suitable for flood monitoring and early warning systems. Compatible with SIAP+MICROS dataloggers and telemetry systems.</p>
                        </div>
                        <div class="product-card-footer">
                            <span class="partner-name">SIAP+MICROS</span>
                            <a href="/info-electronics-systems-contact-us.php" class="btn-enquire"><i class="bi bi-envelope"></i> Enquire</a>
                        </div>
                    </div>
 
                    <!-- PRODUCT 3 -->
                    <div class="product-card">
                        <div class="product-card-img-placeholder"><i class="bi bi-satellite-fill"></i></div>
                        <div class="product-card-body">
                            <span class="product-tag">Satellite Telemetry</span>
                            <h4>GOES / Meteosat Satellite Transmitter</h4>
                            <p>Self-timed or interrogated satellite data transmitter for GOES and Meteosat DCS platforms. Ideal for remote hydrological and meteorological stations beyond cellular and radio coverage. Low power, high reliability.</p>
                        </div>
                        <div class="product-card-footer">
                            <span class="partner-name">SIAP+MICROS</span>
                            <a href="/info-electronics-systems-contact-us.php" class="btn-enquire"><i class="bi bi-envelope"></i> Enquire</a>
                        </div>
                    </div>
 
                    <!-- PRODUCT 4 -->
                    <div class="product-card">
                        <div class="product-card-img-placeholder"><i class="bi bi-diagram-3-fill"></i></div>
                        <div class="product-card-body">
                            <span class="product-tag">Network Software</span>
                            <h4>HydroDB — Hydrological Database &amp; SCADA</h4>
                            <p>Central data management, archival and SCADA software for hydrometeorological station networks. Real-time data display, alarm management, historical query and report generation — fully compliant with WMO data exchange standards.</p>
                        </div>
                        <div class="product-card-footer">
                            <span class="partner-name">SIAP+MICROS</span>
                            <a href="/info-electronics-systems-contact-us.php" class="btn-enquire"><i class="bi bi-envelope"></i> Enquire</a>
                        </div>
                    </div>
 
                </div>
            </div>
            <div class="col-lg-6">
                <span class="sec-label">Standards Compliance</span>
                <h2>Built for Professional Networks</h2>
                <p class="text-muted mb-4">All SIAP+MICROS products are designed to comply with major international standards — ensuring interoperability across national hydrometeorological networks and WMO data exchange requirements.</p>
 
                <div style="border-radius:10px; overflow:hidden; box-shadow:0 3px 16px rgba(0,50,100,0.09); margin-bottom:24px;">
                    <table class="spec-table">
                        <thead><tr><th>Standard</th><th>Application</th></tr></thead>
                        <tbody>
                            <tr><td>WMO Guidelines</td><td>Hydrometeorological data acquisition and exchange</td></tr>
                            <tr><td>ISO 9000 Series</td><td>Quality management and product conformity</td></tr>
                            <tr><td>CEI / IEC Standards</td><td>Electrical safety and electromagnetic compatibility</td></tr>
                            <tr><td>EPA Methods</td><td>Environmental monitoring and emissions measurement</td></tr>
                            <tr><td>GOES / Meteosat DCS</td><td>Satellite data collection system compatibility</td></tr>
                        </tbody>
                    </table>
                </div>
 
                <ul class="feature-list">
                    <li>Solar-powered designs for off-grid remote sites</li>
                    <li>Multiple communication paths — GSM, radio, PSTN, satellite</li>
                    <li>Configurable data acquisition intervals down to 1 second</li>
                    <li>Redundant communication path switching</li>
                    <li>Fully compatible with IES WebGIS data ingest platform</li>
                </ul>
 
                <div class="mt-3 text-end">
                    <a href="https://www.siapmicros.com" target="_blank" rel="noopener"
                       class="btn-enquire" style="font-size:0.88rem;">
                        <i class="bi bi-box-arrow-up-right"></i> Visit SIAP+MICROS Website
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>
 
 
<!-- ═══ CTA ════════════════════════════════════════════════════════════ -->
<section class="cta-band">
    <div class="container text-center">
        <h2 class="mb-3">Looking for a Specific Product?</h2>
        <p class="mb-4" style="max-width:560px; margin:0 auto 32px;">
            Contact us to request datasheets, pricing or technical specifications for any product listed here, or to discuss a custom monitoring solution for your project.
        </p>
        <div class="d-flex justify-content-center gap-3 flex-wrap">
            <a href="/info-electronics-systems-contact-us.php" class="btn-cta-white">
                <i class="bi bi-envelope me-2"></i>Contact Us
            </a>
            <a href="/partners.php" class="btn-cta-outline">
                <i class="bi bi-people me-2"></i>View All Partners
            </a>
        </div>
    </div>
</section>
 
<script>
// Highlight the active filter tab based on scroll position
const tabs   = document.querySelectorAll('.filter-tab');
const sections = document.querySelectorAll('.product-section[id]');
 
const observer = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
        if (entry.isIntersecting) {
            tabs.forEach(t => t.classList.remove('active'));
            const active = document.querySelector(`.filter-tab[href="#${entry.target.id}"]`);
            if (active) {
                active.classList.add('active');
                active.scrollIntoView({ behavior: 'smooth', block: 'nearest', inline: 'center' });
            }
        }
    });
}, { rootMargin: '-30% 0px -60% 0px' });
 
sections.forEach(s => observer.observe(s));
</script>
 
<?php include 'footer.php'; ?>
