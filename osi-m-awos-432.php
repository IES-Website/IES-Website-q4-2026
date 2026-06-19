<?php include 'header.php'; ?>
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
<style>
    .page-hero{background:linear-gradient(135deg,#001829 0%,#0a2a4a 60%,#0055a5 100%);padding:56px 0 44px;position:relative;overflow:hidden}
    .page-hero::after{content:'';position:absolute;right:-60px;top:-60px;width:340px;height:340px;border-radius:50%;pointer-events:none;border:55px solid rgba(0,120,180,0.12)}
    .page-hero h1{color:#fff}.page-hero p.lead{color:rgba(255,255,255,0.80);max-width:660px}
    .breadcrumb-item a{color:#00c8ff;text-decoration:none}.breadcrumb-item.active{color:rgba(255,255,255,0.55)}
    .breadcrumb-item+.breadcrumb-item::before{color:rgba(255,255,255,0.35)}
    .sec-label{font-size:.72rem;font-weight:700;letter-spacing:3px;text-transform:uppercase;color:#087990;display:block;margin-bottom:6px}
    .overview-highlight{border-left:5px solid #0055a5;background:#e8f0fe;border-radius:0 8px 8px 0;padding:22px 26px;font-size:1rem;line-height:1.75;color:#222}
    .feature-list{list-style:none;padding:0;margin:0}
    .feature-list li{padding:9px 0 9px 30px;position:relative;font-size:.93rem;border-bottom:1px solid #edf3f8;color:#333}
    .feature-list li:last-child{border-bottom:none}
    .feature-list li::before{content:'\F26E';font-family:'Bootstrap Icons';position:absolute;left:0;top:9px;color:#0055a5;font-size:1rem}
    .spec-table{width:100%;border-collapse:collapse;font-size:.9rem;border-radius:8px;overflow:hidden}
    .spec-table th{background:#0a2a4a;color:#fff;padding:11px 16px;text-align:left;font-weight:600}
    .spec-table td{padding:10px 16px;border-bottom:1px solid #dce8f0;color:#445}
    .spec-table tr:last-child td{border-bottom:none}
    .spec-table tr:nth-child(even) td{background:#f4f8fc}
    .partner-badge{display:inline-flex;align-items:center;gap:8px;background:#e8f0fe;border:1px solid #0d6efd;border-radius:6px;padding:7px 14px;font-size:.82rem;font-weight:700;color:#0d3ba3;margin-bottom:16px}
    .cert-badge{display:inline-flex;align-items:center;gap:8px;background:#fff3cd;border:1px solid #ffc107;border-radius:6px;padding:7px 14px;font-size:.82rem;font-weight:700;color:#7a5800;margin-bottom:16px}
    .img-placeholder { width: 100%; border-radius: 10px; background: linear-gradient(135deg, #dce8f0 0%, #b8d9ee 100%); border: none; display: flex; flex-direction: column; align-items: center; justify-content: center; min-height: 340px; color: #5a87a8; font-size: 0.88rem; gap: 10px; }
    .img-placeholder i { font-size: 2.5rem; color: #87b8d8;}
    .img-placeholder img { width: 100%; height: 100%; display: block;}

    /* Parameter cards */
    .param-card{background:#fff;border-radius:10px;box-shadow:0 3px 16px rgba(0,50,100,0.09);padding:22px 20px;height:100%;border-top:4px solid #0055a5;transition:transform 0.22s,box-shadow 0.22s}
    .param-card:hover{transform:translateY(-4px);box-shadow:0 10px 28px rgba(0,50,165,0.14)}
    .param-card .param-icon{font-size:2rem;color:#0055a5;margin-bottom:10px;display:block}
    .param-card h5{font-size:.97rem;font-weight:700;color:#052c65;margin-bottom:4px}
    .param-card .param-range{font-size:.88rem;font-weight:700;color:#0055a5;margin-bottom:4px}
    .param-card p{font-size:.83rem;color:#778;margin:0;line-height:1.5}

    /* Present weather chips */
    .wx-chip{display:inline-flex;align-items:center;gap:7px;background:#e8f0fe;border:1.5px solid #b8d0f8;border-radius:30px;padding:7px 15px;font-size:.84rem;font-weight:600;color:#0d3ba3;margin:4px 3px;transition:all .2s}
    .wx-chip:hover{background:#0055a5;color:#fff;border-color:#0055a5}
    .wx-chip i{color:#0055a5}
    .wx-chip:hover i{color:#fff}

    /* Stats band */
    .stats-band{background:linear-gradient(135deg,#0a2a4a 0%,#0055a5 100%);padding:44px 0}
    .stat-item{text-align:center;color:#fff}
    .stat-item .stat-number{font-size:2.4rem;font-weight:700;line-height:1;color:#00c8ff}
    .stat-item .stat-label{font-size:.85rem;color:rgba(255,255,255,0.75);margin-top:6px}

    /* Compliance band */
    .compliance-band{background:#f4f8fc;border-top:1px solid #dce8f0;border-bottom:1px solid #dce8f0;padding:40px 0}
    .compliance-badge{display:inline-flex;align-items:center;gap:8px;background:#fff;border:2px solid #b8d0f8;border-radius:8px;padding:12px 20px;font-size:.88rem;font-weight:700;color:#052c65;margin:6px 5px;transition:border-color .2s}
    .compliance-badge:hover{border-color:#0055a5}
    .compliance-badge i{color:#0055a5;font-size:1rem}

    .cta-band{background:linear-gradient(135deg,#0a2a4a 0%,#0055a5 100%);padding:56px 0}
    .cta-band h2{color:#fff}.cta-band p{color:rgba(255,255,255,0.80)}
    .btn-cta-white{background:#fff;color:#0a2a4a;font-weight:700;border:none;padding:12px 32px;border-radius:6px;transition:background .2s,color .2s;text-decoration:none;display:inline-block}
    .btn-cta-white:hover{background:#00c8ff;color:#fff}
    .btn-cta-outline{border:2px solid rgba(255,255,255,0.7);color:#fff;font-weight:600;background:transparent;padding:11px 30px;border-radius:6px;transition:all .2s;text-decoration:none;display:inline-block}
    .btn-cta-outline:hover{background:#fff;color:#0a2a4a}
</style>

<section class="page-hero">
    <div class="container position-relative">
        <nav aria-label="breadcrumb" class="mb-3">
            <ol class="breadcrumb mb-0" style="background:transparent;padding:0;">
                <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                <li class="breadcrumb-item"><a href="instruments-and-sensors.php">Applications</a></li>
                <li class="breadcrumb-item"><a href="info-electronics-systems-Featued-Products4.php">Featured Products</a></li>
                <li class="breadcrumb-item active">M-AWOS-432</li>
            </ol>
        </nav>
        <div class="d-flex align-items-center gap-3 flex-wrap mb-3">
            <span class="partner-badge"><i class="bi bi-building"></i> AWOS</span>
            <span class="cert-badge"><i class="bi bi-patch-check-fill"></i> FAA Advisory Circular (AC) & Transport Canada (CAR 804) compliant</span>
        </div>
        <h1 class="mb-3">M-AWOS-432 Aviation Weather Observation System</h1>
        <p class="lead">A fully integrated, aviation-grade automated weather observation system — delivering FAA and ICAO compliant measurements of pressure, wind, temperature, humidity, visibility and present weather for airports and aerodromes of all sizes.</p>
    </div>
</section>

<!-- OVERVIEW -->
<section class="section bg-white">
    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-lg-6">
                <span class="sec-label">Overview</span>
                <h2>M-AWOS-432 Aviation Weather Observation System</h2>
                <div class="overview-highlight mb-4">
                    The M-AWOS-432 is OSI's <strong>aviation-grade automated weather observation system</strong>, purpose-built to meet the stringent requirements of FAA and ICAO aeronautical weather standards. It integrates six sensor parameters — pressure, wind, temperature, humidity, visibility and present weather — into a single, certified platform delivering continuous METAR-ready observations around the clock.
                </div>
                <h5 style="color:#052c65;font-weight:700;margin-bottom:12px;">Key Benefits</h5>
                <ul class="feature-list">
                    <li>FAA and ICAO compliant — meets all aeronautical weather observation standards</li>
                    <li>Full parameter suite in one integrated system — no multi-vendor complexity</li>
                    <li>Continuous 24/7 automated operation with no operator intervention</li>
                    <li>Aviation-grade visibility measurement from 20 ft to 10 miles</li>
                    <li>Precision present weather discrimination — rain, snow, fog and precipitation type</li>
                    <li>Proven in demanding field deployments at airports and remote aerodromes</li>
                    <li>Supports automated METAR, SPECI and ATIS generation</li>
                </ul>
            </div>
            <div class="col-lg-6">
                <!-- Replace with: <img src="/images/products/osi-m-awos-432.jpg" class="img-fluid rounded shadow-sm"> -->
                <div class="img-placeholder">
                  
              <div class="img-placeholder">
             <img src="images/Osi/OSI-MAWOS.png" class="img-fluid rounded shadow-sm">

                </div>
            </div>
        </div>
    </div>
</section>

<!-- PARAMETER CARDS -->
<section class="section" style="background:#f4f8fc;">
    <div class="container">
        <div class="text-center mb-5">
            <span class="sec-label">Measured Parameters</span>
            <h2>Complete Aviation Weather Coverage</h2>
            <p class="text-muted" style="max-width:560px;margin:0 auto;">The M-AWOS-432 delivers every parameter required for ICAO and FAA aeronautical weather observation reporting in a single certified platform.</p>
        </div>
        <div class="card-grid">

            <div class="param-card">
                <i class="bi bi-speedometer2 param-icon"></i>
                <h5>Barometric Pressure</h5>
                <div class="param-range">17.6 – 35.6 inHg</div>
                <p>High-accuracy pressure sensing covering the full operational altitude range for altimeter setting and QNH/QFE reporting.</p>
            </div>

            <div class="param-card">
                <i class="bi bi-wind param-icon"></i>
                <h5>Wind Speed &amp; Direction</h5>
                <div class="param-range">0 – 60 m/s &nbsp;|&nbsp; 0 – 360°</div>
                <p>Precision ultrasonic wind measurement with no moving parts — reliable in icing conditions and gusts up to 60 m/s.</p>
            </div>

            <div class="param-card">
                <i class="bi bi-thermometer-half param-icon"></i>
                <h5>Air Temperature</h5>
                <div class="param-range">−40 to +85 °C</div>
                <p>Wide-range temperature measurement covering arctic deployments through to hot desert airfield environments.</p>
            </div>

            <div class="param-card">
                <i class="bi bi-droplet-half param-icon"></i>
                <h5>Relative Humidity</h5>
                <div class="param-range">0 – 100% RH</div>
                <p>Full-range humidity measurement for dew point calculation and fog likelihood assessment in aviation briefings.</p>
            </div>

            <div class="param-card">
                <i class="bi bi-eye param-icon"></i>
                <h5>Visibility (MOR)</h5>
                <div class="param-range">20 ft – 10 miles</div>
                <p>Aviation-grade forward-scatter optical visibility measurement from Category III minima to clear-sky visual range.</p>
            </div>

            <div class="param-card">
                <i class="bi bi-cloud-rain param-icon"></i>
                <h5>Present Weather</h5>
                <div class="param-range">WMO Codes</div>
                <p>Automated discrimination of rain, snow, fog and precipitation type — delivering standardized WMO present weather codes for METAR reporting.</p>
            </div>

        </div>
    </div>
</section>

<!-- STATS BAND -->
<section class="stats-band">
    <div class="container">
        <div class="row g-4 justify-content-center">
            <div class="col-6 col-md-3">
                <div class="stat-item">
                    <div class="stat-number">6</div>
                    <div class="stat-label">Integrated Parameters</div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="stat-item">
                    <div class="stat-number">10 mi</div>
                    <div class="stat-label">Max Visibility Range</div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="stat-item">
                    <div class="stat-number">24/7</div>
                    <div class="stat-label">Unattended Automated Operation</div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="stat-item">
                    <div class="stat-number">FAA</div>
                    <div class="stat-label">&amp; ICAO Certified</div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- FULL SPECS -->
<section class="section bg-white">
    <div class="container">
        <div class="row g-5">
            <div class="col-lg-6">
                <span class="sec-label">Specifications</span>
                <h2>Primary Specifications</h2>
                <div style="border-radius:10px;overflow:hidden;box-shadow:0 3px 16px rgba(0,50,100,0.09);margin-top:20px;">
                    <table class="spec-table">
                        <thead><tr><th>Parameter</th><th>Range / Value</th></tr></thead>
                        <tbody>
                            <tr><td>Barometric Pressure</td><td>17.6 – 35.6 inHg</td></tr>
                            <tr><td>Wind Speed</td><td>0 – 60 m/s</td></tr>
                            <tr><td>Wind Direction</td><td>0 – 360°</td></tr>
                            <tr><td>Air Temperature</td><td>−40 to +85 °C</td></tr>
                            <tr><td>Relative Humidity</td><td>0 – 100% RH</td></tr>
                            <tr><td>Visibility (MOR)</td><td>20 ft – 10 miles</td></tr>
                            <tr><td>Present Weather</td><td>Rain, snow, fog, precipitation type</td></tr>
                            <tr><td>Compliance</td><td>FAA and ICAO aeronautical standards</td></tr>
                            <tr><td>Operation</td><td>Automated, continuous, unattended</td></tr>
                            <tr><td>Output</td><td>METAR, SPECI, ATIS compatible</td></tr>
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="col-lg-6">
                <span class="sec-label">Present Weather Detection</span>
                <h2>What the M-AWOS-432 Reports</h2>
                <p class="text-muted mt-3 mb-4">The system automatically classifies current weather conditions and outputs standardized WMO present weather codes — ready for direct insertion into METAR and SPECI reports.</p>
                <div class="mb-4">
                    <span class="wx-chip"><i class="bi bi-cloud-rain-fill"></i> Rain</span>
                    <span class="wx-chip"><i class="bi bi-cloud-drizzle-fill"></i> Drizzle</span>
                    <span class="wx-chip"><i class="bi bi-cloud-snow-fill"></i> Snow</span>
                    <span class="wx-chip"><i class="bi bi-cloud-fog2-fill"></i> Fog</span>
                    <span class="wx-chip"><i class="bi bi-cloud-haze2-fill"></i> Mist / Haze</span>
                    <span class="wx-chip"><i class="bi bi-thermometer-low"></i> Freezing Rain</span>
                    <span class="wx-chip"><i class="bi bi-water"></i> Mixed Precipitation</span>
                </div>

                <div class="card" style="border-left:5px solid #0055a5;">
                    <div class="card-body" style="padding:22px;">
                        <h5 style="color:#052c65;margin-bottom:12px;"><i class="bi bi-info-circle me-2" style="color:#0055a5;"></i>IES Deployment — India Heliports</h5>
                        <p class="text-muted mb-0" style="font-size:.9rem;">
                            IES deployed OSI-based AWOS sensor suites across <strong>10 heliport sites in India</strong>, providing precise ICAO-compliant weather observations for safe aviation operations across diverse terrain and climate conditions — completing a nationwide precision heliport weather monitoring deployment in September 2023.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- COMPLIANCE BAND -->
<section class="compliance-band">
    <div class="container text-center">
        <span class="sec-label">Standards &amp; Compliance</span>
        <h2 class="mb-3">Built to Aviation Standards</h2>
        <p class="text-muted mb-4" style="max-width:520px;margin:0 auto 24px;">The M-AWOS-432 meets the principal international standards governing aeronautical weather observation systems.</p>
        <div>
            <span class="compliance-badge"><i class="bi bi-airplane-fill"></i> FAA Advisory Circulars</span>
            <span class="compliance-badge"><i class="bi bi-globe-americas"></i> ICAO Annex 3</span>
            <span class="compliance-badge"><i class="bi bi-cloud-sun"></i> WMO Present Weather Codes</span>
            <span class="compliance-badge"><i class="bi bi-file-earmark-text"></i> METAR / SPECI Reporting</span>
            <span class="compliance-badge"><i class="bi bi-broadcast"></i> ATIS Compatible Output</span>
        </div>
    </div>
</section>

<!-- APPLICATIONS -->
<section class="section bg-white">
    <div class="container">
        <div class="text-center mb-5">
            <span class="sec-label">Applications</span>
            <h2>Where the M-AWOS-432 Is Deployed</h2>
        </div>
        <div class="card-grid">
            <div class="card">
                <div class="card-icon"><i class="bi bi-airplane-fill" style="font-size:45px;color:#0055a5;"></i></div>
                <h3>Commercial &amp; Regional Airports</h3>
                <p>Provides certified automated weather observations to support ATC operations, runway selection, approach procedures and pilot briefings at commercial and regional airports worldwide.</p>
            </div>
            <div class="card">
                <div class="card-icon"><i class="bi bi-geo-alt-fill" style="font-size:45px;color:#0055a5;"></i></div>
                <h3>Remote Aerodromes &amp; Heliports</h3>
                <p>Ideal for unmanned remote aerodromes and heliports where continuous certified weather observation is required without on-site personnel — proven across IES deployments in India and internationally.</p>
            </div>
            <div class="card">
                <div class="card-icon"><i class="bi bi-shield-fill" style="font-size:45px;color:#0055a5;"></i></div>
                <h3>Military Airfields</h3>
                <p>Ruggedized aviation-grade performance for military airfield applications requiring reliable operations across extreme temperature ranges and demanding environmental conditions.</p>
            </div>
            <div class="card">
                <div class="card-icon"><i class="bi bi-arrow-repeat" style="font-size:45px;color:#0055a5;"></i></div>
                <h3>AWOS Modernization</h3>
                <p>A drop-in replacement for legacy AWOS systems — delivering modern sensor technology, digital output formats and current FAA/ICAO compliance without requiring runway infrastructure changes.</p>
            </div>
        </div>
    </div>
</section>

<!-- IES INTEGRATION -->
<section class="section" style="background:#f4f8fc;">
    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-lg-6">
                <span class="sec-label">IES Integration</span>
                <h2>Connected to IES WebGIS</h2>
                <p class="text-muted">
                    M-AWOS-432 observations integrate directly into the IES WAFS-WebGIS and Met-WebGIS platforms — enabling airport weather data to be displayed alongside NWP model outputs, radar, satellite imagery and OPMET data in a single operational environment.
                </p>
                <p class="text-muted">
                    This makes the M-AWOS-432 the natural ground sensor choice for airports already using IES aviation weather software solutions, creating a seamless pipeline from in-situ observation through to flight briefing.
                </p>
                <ul class="feature-list mt-3">
                    <li>METAR output feeds directly into IES WAFS-WebGIS OPMET display</li>
                    <li>Sensor observations mapped geospatially in Met-WebGIS</li>
                    <li>Visibility and present weather alerts configurable in IES platform</li>
                    <li>Historical observation archive for climate analysis and reporting</li>
                </ul>
            </div>
            <div class="col-lg-6">
                <div class="card" style="border-left:5px solid #0055a5; margin-bottom:16px;">
                    <div class="card-body" style="padding:22px;">
                        <h5 style="color:#052c65;margin-bottom:10px;"><i class="bi bi-airplane me-2" style="color:#0055a5;"></i>Pair with WAFS-WebGIS</h5>
                        <p class="text-muted mb-0" style="font-size:.9rem;">The IES WAFS-WebGIS aviation briefing system is UK-Met SADIS certified and displays METAR, TAF, SIGMET and WAFS products alongside local M-AWOS-432 observations in one browser-accessible platform.</p>
                    </div>
                </div>
                <div class="card" style="border-left:5px solid #087990;">
                    <div class="card-body" style="padding:22px;">
                        <h5 style="color:#052c65;margin-bottom:10px;"><i class="bi bi-cloud-sun me-2" style="color:#087990;"></i>Pair with Met-WebGIS</h5>
                        <p class="text-muted mb-0" style="font-size:.9rem;">For National Meteorological Services, M-AWOS-432 data feeds into the IES Met-WebGIS forecasting platform, contributing surface observations to the national synoptic network and NWP model data assimilation.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="cta-band">
    <div class="container text-center">
        <h2 class="mb-3">Equip Your Airport with Certified Weather Observation</h2>
        <p class="mb-4" style="max-width:520px;margin:0 auto 32px;">Contact IES to discuss the M-AWOS-432 for your airport or aerodrome, request a technical specification sheet, or learn how it integrates with our aviation weather software solutions.</p>
        <div class="d-flex justify-content-center gap-3 flex-wrap">
            <a href="/info-electronics-systems-contact-us.php" class="btn-cta-white"><i class="bi bi-envelope me-2"></i>Request a Quote</a>
            <a href="/partner-osi.php" class="btn-cta-outline"><i class="bi bi-building me-2"></i>About OSI</a>
        </div>
    </div>
</section>

<?php include 'footer.php'; ?>
