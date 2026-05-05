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

    /* ── STICKY CATEGORY NAV ── */
    .cat-nav {
        position: sticky;
        top: 56px;
        z-index: 900;
        background: #fff;
        border-bottom: 2px solid #dce8f0;
    }
    .cat-nav-inner {
        display: flex;
        overflow-x: auto;
        max-width: 1300px;
        margin: 0 auto;
        padding: 0 5%;
        scrollbar-width: none;
    }
    .cat-nav-inner::-webkit-scrollbar { display: none; }
    .cat-nav-tab {
        display: inline-flex; align-items: center; gap: 8px;
        padding: 14px 20px;
        font-size: 0.85rem; font-weight: 600;
        color: #445; text-decoration: none;
        white-space: nowrap;
        border-bottom: 3px solid transparent;
        transition: color 0.2s, border-color 0.2s;
        flex-shrink: 0;
    }
    .cat-nav-tab:hover { color: #005baa; border-bottom-color: #005baa; }

    /* ── CATEGORY SECTIONS ── */
    .cat-section { scroll-margin-top: 110px; padding: 72px 0; }
    .cat-section:nth-child(odd)  { background: #fff; }
    .cat-section:nth-child(even) { background: #f4f8fc; }

    /* ── ACCENT BAR ── */
    .accent-bar { width: 48px; height: 4px; border-radius: 2px; margin-bottom: 20px; background: #005baa; }

    /* ── CATEGORY ICON ── */
    .cat-icon-wrap {
        width: 70px; height: 70px; border-radius: 16px;
        background: #eaf4fb; color: #005baa;
        display: flex; align-items: center; justify-content: center;
        font-size: 2rem; margin-bottom: 20px;
    }

    /* ── OVERVIEW HIGHLIGHT ── */
    .overview-highlight {
        border-left: 5px solid #005baa; background: #eaf4fb;
        border-radius: 0 8px 8px 0; padding: 22px 26px;
        font-size: 1rem; line-height: 1.75; color: #222;
    }

    /* ── FEATURE LIST ── */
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

    /* ── PRODUCT MINI CARDS ── */
    .product-tag-grid {
        display: flex; flex-wrap: wrap; gap: 10px; margin-top: 20px;
    }
    .product-tag {
        display: inline-flex; align-items: center; gap: 8px;
        background: #fff; border: 1.5px solid #b8d9ee; border-radius: 8px;
        padding: 10px 16px; font-size: 0.85rem; font-weight: 600;
        color: #052c65; transition: all 0.2s;
    }
    .product-tag:hover { background: #005baa; color: #fff; border-color: #005baa; }
    .product-tag i { color: #087990; }
    .product-tag:hover i { color: #fff; }

    /* ── SECTOR IMAGE ── */
    .cat-img {
        width: 100%; border-radius: 10px;
        box-shadow: 0 4px 24px rgba(0,50,100,0.14);
        object-fit: cover; height: 340px; display: block;
    }

    /* ── PARTNER CHIPS ── */
    .partner-chip {
        display: inline-flex; align-items: center; gap: 7px;
        background: #fff; border: 1.5px solid #dce8f0; border-radius: 30px;
        padding: 6px 14px; font-size: 0.82rem; font-weight: 600;
        color: #052c65; margin: 4px 3px; transition: all 0.2s;
        text-decoration: none;
    }
    .partner-chip:hover { background: #052c65; color: #fff; border-color: #052c65; }

    /* ── OVERVIEW CARDS (top section) ── */
    .overview-card {
        background: #fff; border-radius: 10px;
        box-shadow: 0 3px 16px rgba(0,50,100,0.09);
        padding: 28px 24px; height: 100%;
        border-top: 4px solid #005baa;
        transition: transform 0.22s, box-shadow 0.22s;
        text-decoration: none; display: block; color: inherit;
    }
    .overview-card:hover { transform: translateY(-5px); box-shadow: 0 12px 32px rgba(0,50,100,0.16); color: inherit; }
    .overview-card .ov-icon { font-size: 2.4rem; color: #005baa; margin-bottom: 14px; display: block; }
    .overview-card h4 { font-size: 1rem; font-weight: 700; color: #052c65; margin-bottom: 8px; }
    .overview-card p { font-size: 0.88rem; color: #556; line-height: 1.6; margin: 0; }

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
                <li class="breadcrumb-item active">Instruments &amp; Sensors</li>
            </ol>
        </nav>
        <h1 class="mb-3">Instruments &amp; Sensors</h1>
        <p class="lead">IES partners with top-level manufacturers to provide state-of-the-art instrumentation in Meteorology and Environmental Monitoring — from simple product delivery to fully designed, integrated and supported monitoring solutions.</p>
    </div>
</section>


<!-- ═══ STICKY CATEGORY NAV ═══════════════════════════════════════════ -->
<nav class="cat-nav">
    <div class="cat-nav-inner">
        <a class="cat-nav-tab" href="#weather">    <i class="bi bi-cloud-sun"></i>         Weather Sensors</a>
        <a class="cat-nav-tab" href="#water">      <i class="bi bi-droplet-half"></i>       Water Measurement</a>
        <a class="cat-nav-tab" href="#airquality"> <i class="bi bi-wind"></i>               Air Quality</a>
        <a class="cat-nav-tab" href="#soil">       <i class="bi bi-flower1"></i>            Soil &amp; Agriculture</a>
        <a class="cat-nav-tab" href="#dataacq">    <i class="bi bi-hdd-network"></i>        Data Acquisition</a>
        <a class="cat-nav-tab" href="#remote">     <i class="bi bi-broadcast-pin"></i>      Atmospheric Profiling</a>
    </div>
</nav>


<!-- ═══ OVERVIEW INTRO ════════════════════════════════════════════════ -->
<section class="section bg-white">
    <div class="container">
        <div class="row align-items-center g-5 mb-5">
            <div class="col-lg-6">
                <span class="sec-label">Our Approach</span>
                <h2>End-to-End Instrumentation Support</h2>
                <div class="overview-highlight mb-4">
                    IES partners with many top-level manufacturers to provide <strong>state-of-the-art instrumentation in Meteorology and Environmental Monitoring</strong>. With our staff's expertise, we make sure our clients get the most out of their investment in measurement systems.
                </div>
                <p class="text-muted">
                    We can provide anything from a simple delivery of a known product chosen from our partner manufacturers, to a full design of a solution to fulfil the client's monitoring needs — including guidance on what measurements are needed, choosing the most adequate equipment and software combination, integration, installation, and user training and support for operation and maintenance.
                </p>
            </div>
            <div class="col-lg-6">
                <div class="card-grid" style="grid-template-columns: 1fr 1fr;">
                    <a class="overview-card" href="#weather">
                        <i class="bi bi-cloud-sun ov-icon"></i>
                        <h4>Weather Sensors</h4>
                        <p>Compact and agricultural weather stations for any monitoring need</p>
                    </a>
                    <a class="overview-card" href="#water">
                        <i class="bi bi-droplet-half ov-icon"></i>
                        <h4>Water Measurement</h4>
                        <p>Hydrology, irrigation, flood monitoring and oceanography</p>
                    </a>
                    <a class="overview-card" href="#airquality">
                        <i class="bi bi-wind ov-icon"></i>
                        <h4>Air Quality</h4>
                        <p>Trace gas detection, greenhouse gases and optical flow meters</p>
                    </a>
                    <a class="overview-card" href="#soil">
                        <i class="bi bi-flower1 ov-icon"></i>
                        <h4>Soil &amp; Agriculture</h4>
                        <p>Soil temperature, moisture, leaf wetness and evaporation</p>
                    </a>
                    <a class="overview-card" href="#dataacq">
                        <i class="bi bi-hdd-network ov-icon"></i>
                        <h4>Data Acquisition</h4>
                        <p>Dataloggers, modems, satellite transmitters and power components</p>
                    </a>
                    <a class="overview-card" href="#remote">
                        <i class="bi bi-broadcast-pin ov-icon"></i>
                        <h4>Atmospheric Profiling</h4>
                        <p>Microwave radiometers, radar profilers and LIDAR systems</p>
                    </a>
                </div>
            </div>
        </div>

        <!-- Partner strip -->
        <div class="text-center">
            <p class="text-muted mb-3" style="font-size:0.85rem; font-weight:600; text-transform:uppercase; letter-spacing:2px;">Our Instrument Partners</p>
            <div class="partner-carousel" style="justify-content:center;">
                <div class="partner-item"><img src="/images/partners/osi.jpg"        alt="OSI"></div>
                <div class="partner-item"><img src="/images/partners/davis.jpg"      alt="Davis Instruments"></div>
                <div class="partner-item"><img src="/images/partners/eko.jpg"        alt="EKO Instruments"></div>
                <div class="partner-item"><img src="/images/partners/lufft.jpg"      alt="Lufft"></div>
                <div class="partner-item"><img src="/images/partners/picarro.jpg"    alt="Picarro"></div>
                <div class="partner-item"><img src="/images/partners/rdx.jpg"        alt="Radiometrics"></div>
                <div class="partner-item"><img src="/images/partners/siapmicros.jpg" alt="SIAP+MICROS"></div>
            </div>
        </div>
    </div>
</section>


<!-- ═══════════════════════════════════════════════════════════════════
     SECTION 1 — WEATHER SENSORS
════════════════════════════════════════════════════════════════════ -->
<section class="cat-section" id="weather">
    <div class="container">
        <div class="row align-items-center g-5">

            <div class="col-lg-6">
                <div class="accent-bar"></div>
                <div class="cat-icon-wrap"><i class="bi bi-cloud-sun"></i></div>
                <span class="sec-label">Category 01</span>
                <h2>Weather Sensors</h2>

                <div class="overview-highlight mb-4">
                    Today's weather monitoring systems need to be not only <strong>reliable in terms of durability and data quality</strong>, but must also provide ease of operation, reduced maintenance requirements and energy demand efficiency while working continuously and often in remote, mostly unattended sites.
                </div>

                <p class="text-muted">
                    These features are expected for the best possible acquisition of weather information in the most diverse applications — be it for remote sensing validation or for indispensable local measurements — all of which demand accurate and readily available weather data.
                </p>

                <ul class="feature-list mt-3">
                    <li>Agriculture Weather Stations for precision field monitoring</li>
                    <li>Compact Weather Stations for space-constrained deployments</li>
                    <li>Wind speed, direction, temperature, humidity and pressure sensors</li>
                    <li>Precipitation gauges and snow depth sensors</li>
                    <li>Solar radiation measurement (pyranometers, pyrheliometers)</li>
                    <li>Visibility and present weather sensors</li>
                    <li>Road weather and runway monitoring instruments</li>
                    <li>Low-power designs for remote and off-grid installations</li>
                </ul>

                <div class="mt-4">
                    <p class="text-muted mb-2" style="font-size:0.85rem; font-weight:600; text-transform:uppercase; letter-spacing:1.5px;">Key Partners</p>
                    <a class="partner-chip" href="partners.php"><i class="bi bi-building"></i> Davis Instruments</a>
                    <a class="partner-chip" href="partners.php"><i class="bi bi-building"></i> Lufft</a>
                    <a class="partner-chip" href="partners.php"><i class="bi bi-building"></i> OSI</a>
                    <a class="partner-chip" href="partners.php"><i class="bi bi-building"></i> EKO Instruments</a>
                </div>
            </div>

            <div class="col-lg-6">
                <img src="/images/snow.jpg" alt="Weather Monitoring Stations"
                     class="cat-img" onerror="this.src='/images/contentslide1.png'">
            </div>

        </div>
    </div>
</section>


<!-- ═══════════════════════════════════════════════════════════════════
     SECTION 2 — WATER MEASUREMENT
════════════════════════════════════════════════════════════════════ -->
<section class="cat-section" id="water">
    <div class="container">
        <div class="row align-items-center g-5">

            <div class="col-lg-6 order-lg-2">
                <div class="accent-bar" style="background:#0d6efd;"></div>
                <div class="cat-icon-wrap" style="background:#e8f0fe; color:#0d6efd;"><i class="bi bi-droplet-half"></i></div>
                <span class="sec-label" style="color:#0d6efd;">Category 02</span>
                <h2>Water Measurement</h2>

                <div class="overview-highlight" style="border-left-color:#0d6efd; background:#e8f0fe; margin-bottom:1.5rem;">
                    Water is at the same time a <strong>vital need, an element of potentially immense threats, an irreplaceable source of food</strong>, and a priceless medium of transportation. IES partners with manufacturers of top-quality water measurement instrumentation across a broad range of applications.
                </div>

                <p class="text-muted">
                    Our water measurement solutions cover applications in Hydrology, Irrigation, Water Quality, Flood Monitoring, Oceanography, Climate and other fields of science, industry and technology that deal with this most important element.
                </p>

                <ul class="feature-list mt-3">
                    <li>Water level sensors and gauges for rivers, lakes and reservoirs</li>
                    <li>Streamflow measurement and discharge monitoring</li>
                    <li>Precipitation measurement — rain gauges and weighing gauges</li>
                    <li>Evaporation monitoring instruments</li>
                    <li>Water quality sampling and analysis systems</li>
                    <li>Flood early warning instrumentation</li>
                    <li>Oceanographic sensors and buoy-based monitoring</li>
                    <li>Irrigation network measurement and control instruments</li>
                </ul>

                <div class="mt-4">
                    <p class="text-muted mb-2" style="font-size:0.85rem; font-weight:600; text-transform:uppercase; letter-spacing:1.5px;">Key Partners</p>
                    <a class="partner-chip" href="partners.php"><i class="bi bi-building"></i> SIAP+MICROS</a>
                    <a class="partner-chip" href="partners.php"><i class="bi bi-building"></i> Davis Instruments</a>
                </div>
            </div>

            <div class="col-lg-6 order-lg-1">
                <img src="/images/tides.jpg" alt="Water Measurement Instrumentation"
                     class="cat-img" onerror="this.src='/images/contentslide2.png'">
            </div>

        </div>
    </div>
</section>


<!-- ═══════════════════════════════════════════════════════════════════
     SECTION 3 — AIR QUALITY
════════════════════════════════════════════════════════════════════ -->
<section class="cat-section" id="airquality">
    <div class="container">
        <div class="row align-items-center g-5">

            <div class="col-lg-6">
                <div class="accent-bar" style="background:#198754;"></div>
                <div class="cat-icon-wrap" style="background:#eafaf0; color:#198754;"><i class="bi bi-wind"></i></div>
                <span class="sec-label" style="color:#198754;">Category 03</span>
                <h2>Air Quality</h2>

                <div class="overview-highlight" style="border-left-color:#198754; background:#eafaf0; margin-bottom:1.5rem;">
                    The WMO's Global Atmosphere Watch (GAW) defines the application and maintenance of <strong>global, long-term observations of the chemical composition and selected physical characteristics of the atmosphere</strong> with emphasis on quality assurance and control.
                </div>

                <p class="text-muted">
                    The socio-economic consequences of human influence on the atmosphere affect human and ecosystem health, water quality, water supply and agricultural production. In support of Atmospheric Monitoring sciences, IES provides state-of-the-art air quality monitoring solutions. IES also supports the monitoring of emissions from industrial activities with the supply of high-accuracy measurement systems.
                </p>

                <ul class="feature-list mt-3">
                    <li>Trace gas detection including greenhouse gases (CO₂, CH₄, N₂O, H₂O)</li>
                    <li>Portable gas analyzers for field and mobile deployment</li>
                    <li>Stack, duct and tunnel optical flow meters</li>
                    <li>High-accuracy air flow sensors for stacks, ducts and channels</li>
                    <li>Long-base flow sensors for ambient safety in aluminium smelters</li>
                    <li>Cavity Ring-Down Spectroscopy (CRDS) analyzers</li>
                    <li>Aerosol concentration and particle size measurement</li>
                    <li>Ambient air quality monitoring network integration</li>
                </ul>

                <div class="mt-4">
                    <p class="text-muted mb-2" style="font-size:0.85rem; font-weight:600; text-transform:uppercase; letter-spacing:1.5px;">Key Partners</p>
                    <a class="partner-chip" href="partners.php"><i class="bi bi-building"></i> Picarro Inc.</a>
                </div>
            </div>

            <div class="col-lg-6">
                <img src="/images/airquality.jpg" alt="Air Quality Monitoring"
                     class="cat-img" onerror="this.src='/images/contentslide3.png'">
            </div>

        </div>
    </div>
</section>


<!-- ═══════════════════════════════════════════════════════════════════
     SECTION 4 — SOIL & AGRICULTURE
════════════════════════════════════════════════════════════════════ -->
<section class="cat-section" id="soil">
    <div class="container">
        <div class="row align-items-center g-5">

            <div class="col-lg-6 order-lg-2">
                <div class="accent-bar" style="background:#d97706;"></div>
                <div class="cat-icon-wrap" style="background:#fff8e1; color:#d97706;"><i class="bi bi-flower1"></i></div>
                <span class="sec-label" style="color:#d97706;">Category 04</span>
                <h2>Soil &amp; Agriculture</h2>

                <div class="overview-highlight" style="border-left-color:#d97706; background:#fff8e1; margin-bottom:1.5rem;">
                    Timely, accurate and site-specific environment conditions can be <strong>key for decision making in the Agriculture sector</strong>. Ultimately, yield can be greatly dependent on actions and procedures based on the proper assessment of critical environmental variables.
                </div>

                <p class="text-muted">
                    IES provides instrumentation tailored to agricultural and soil science applications — enabling farmers, agronomists and researchers to monitor the variables that directly drive crop productivity and field management decisions.
                </p>

                <ul class="feature-list mt-3">
                    <li>Soil temperature sensors at multiple depths</li>
                    <li>Soil moisture and volumetric water content sensors</li>
                    <li>Leaf wetness measurement for disease risk assessment</li>
                    <li>Evaporation and evapotranspiration monitoring</li>
                    <li>Photosynthetically Active Radiation (PAR) sensors</li>
                    <li>Agricultural weather stations with crop-specific configurations</li>
                    <li>In-field sensor networks for precision agriculture</li>
                    <li>Data logging and telemetry for remote farm sites</li>
                </ul>

                <div class="mt-4">
                    <p class="text-muted mb-2" style="font-size:0.85rem; font-weight:600; text-transform:uppercase; letter-spacing:1.5px;">Key Partners</p>
                    <a class="partner-chip" href="partners.php"><i class="bi bi-building"></i> Davis Instruments</a>
                    <a class="partner-chip" href="partners.php"><i class="bi bi-building"></i> EKO Instruments</a>
                </div>
            </div>

            <div class="col-lg-6 order-lg-1">
                <img src="/images/agriculture.jpg" alt="Soil and Agriculture Sensors"
                     class="cat-img" onerror="this.src='/images/contentslide4.png'">
            </div>

        </div>
    </div>
</section>


<!-- ═══════════════════════════════════════════════════════════════════
     SECTION 5 — DATA ACQUISITION & COMMUNICATIONS
════════════════════════════════════════════════════════════════════ -->
<section class="cat-section" id="dataacq">
    <div class="container">
        <div class="row align-items-center g-5">

            <div class="col-lg-6">
                <div class="accent-bar" style="background:#6f42c1;"></div>
                <div class="cat-icon-wrap" style="background:#f3eeff; color:#6f42c1;"><i class="bi bi-hdd-network"></i></div>
                <span class="sec-label" style="color:#6f42c1;">Category 05</span>
                <h2>Data Acquisition &amp; Communications</h2>

                <div class="overview-highlight" style="border-left-color:#6f42c1; background:#f3eeff; margin-bottom:1.5rem;">
                    Hydrometeorological and environmental data often need to be acquired <strong>continuously, from various types of instruments in remote, harsh and unattended conditions</strong>. High programmability, reliability, durability, power economy and flexibility are essential.
                </div>

                <p class="text-muted">
                    IES can select the most adequate configurations to offer clients in response to their data acquisition requirements, adapting to the needs and conditions of each case. Whether it's a single AWS site or a national network of hundreds of stations, we match the right hardware to your operational environment.
                </p>

                <ul class="feature-list mt-3">
                    <li>Dataloggers — programmable, multi-channel, low-power designs</li>
                    <li>Radio modems for point-to-point and mesh network telemetry</li>
                    <li>Cellular modems (2G/3G/4G/LTE) for networked deployments</li>
                    <li>Satellite transmitters (Argos, Iridium, GOES, Meteosat) for remote sites</li>
                    <li>Power components: solar panels, batteries, charge controllers</li>
                    <li>Enclosures and mounting systems for harsh environments</li>
                    <li>Data quality control and validation software integration</li>
                    <li>SCADA and central data management system connectivity</li>
                </ul>

                <div class="mt-4">
                    <p class="text-muted mb-2" style="font-size:0.85rem; font-weight:600; text-transform:uppercase; letter-spacing:1.5px;">Key Partners</p>
                    <a class="partner-chip" href="partners.php"><i class="bi bi-building"></i> SIAP+MICROS</a>
                    <a class="partner-chip" href="partners.php"><i class="bi bi-building"></i> Davis Instruments</a>
                </div>
            </div>

            <div class="col-lg-6">
                <img src="/images/loggers.png" alt="Data Acquisition and Communications"
                     class="cat-img" style="object-fit:contain; background:#f4f8fc;"
                     onerror="this.src='/images/contentslide5.png'">
            </div>

        </div>
    </div>
</section>


<!-- ═══════════════════════════════════════════════════════════════════
     SECTION 6 — ATMOSPHERIC PROFILING & REMOTE SENSING
════════════════════════════════════════════════════════════════════ -->
<section class="cat-section" id="remote">
    <div class="container">
        <div class="row align-items-center g-5">

            <div class="col-lg-6 order-lg-2">
                <div class="accent-bar" style="background:#d63384;"></div>
                <div class="cat-icon-wrap" style="background:#fdf2f8; color:#d63384;"><i class="bi bi-broadcast-pin"></i></div>
                <span class="sec-label" style="color:#d63384;">Category 06</span>
                <h2>Atmospheric Profiling &amp; Remote Sensing</h2>

                <div class="overview-highlight" style="border-left-color:#d63384; background:#fdf2f8; margin-bottom:1.5rem;">
                    Measurements of air temperature, humidity, pressure and winds through the <strong>full height of the atmospheric layers</strong> are crucial for accurate understanding and forecasting of weather. Remote sensing allows more economic, continuous and flexible gathering of this data across the atmosphere's depth.
                </div>

                <p class="text-muted">
                    IES partners with manufacturers of state-of-the-art instruments for profiling the troposphere, stratosphere and boundary layer. These systems are used by meteorological services, research institutions, military agencies and energy operators worldwide for applications ranging from weather forecasting to wind energy resource assessment.
                </p>

                <ul class="feature-list mt-3">
                    <li>Microwave Radiometers for temperature and humidity profiling</li>
                    <li>Radar Wind Profilers (RAPTOR® boundary layer and tropospheric)</li>
                    <li>LIDAR Aerosol Detection — concentration and particle characterization</li>
                    <li>LIDAR Wind Profiling for boundary layer and turbine height assessment</li>
                    <li>Ceilometers for cloud base height and aerosol layer detection</li>
                    <li>Aerosol and particle concentration quantification</li>
                    <li>Greenhouse effect and radiation study instrumentation</li>
                    <li>Wind energy resource characterization at hub height</li>
                </ul>

                <div class="mt-4">
                    <p class="text-muted mb-2" style="font-size:0.85rem; font-weight:600; text-transform:uppercase; letter-spacing:1.5px;">Key Partners</p>
                    <a class="partner-chip" href="partners.php"><i class="bi bi-building"></i> Radiometrics Corporation</a>
                    <a class="partner-chip" href="partners.php"><i class="bi bi-building"></i> Lufft</a>
                </div>
            </div>

            <div class="col-lg-6 order-lg-1">
                <img src="/images/remotesensing.jpg" alt="Atmospheric Profiling and Remote Sensing"
                     class="cat-img" onerror="this.src='/images/contentslide5.png'">

                <!-- Key deployment callout -->
                <div class="card mt-4" style="border-left:5px solid #d63384;">
                    <div class="card-body" style="padding:20px;">
                        <h5 style="color:#052c65; margin-bottom:8px;">
                            <i class="bi bi-award-fill me-2" style="color:#d63384;"></i>
                            Notable Deployment
                        </h5>
                        <p class="text-muted mb-0" style="font-size:0.9rem;">
                            IES supplied a network of <strong>20 Radiometrics microwave atmospheric profiling radiometers</strong> to the Indian Air Force in partnership with Radiometrics Corporation — one of the largest single-order deployments of this technology in the region.
                        </p>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>


<!-- ═══ CTA ═══════════════════════════════════════════════════════════ -->
<section class="cta-band">
    <div class="container text-center">
        <h2 class="mb-3">Looking for a Specific Instrument?</h2>
        <p class="mb-4" style="max-width:560px; margin:0 auto 32px;">
            Contact us to discuss your monitoring requirements. Our team will recommend the right instruments, partners and configuration for your application.
        </p>
        <div class="d-flex justify-content-center gap-3 flex-wrap">
            <a href="/info-electronics-systems-contact-us.php" class="btn-cta-white">
                <i class="bi bi-envelope me-2"></i>Contact Us
            </a>
            <a href="/partners.php" class="btn-cta-outline">
                <i class="bi bi-people me-2"></i>View Our Partners
            </a>
        </div>
    </div>
</section>

<?php include 'footer.php'; ?>
