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
    .portable-badge{display:inline-flex;align-items:center;gap:8px;background:#d4edda;border:1px solid #28a745;border-radius:6px;padding:7px 14px;font-size:.82rem;font-weight:700;color:#155724;margin-bottom:16px}
    .img-placeholder{width:100%;border-radius:10px;background:linear-gradient(135deg,#dce8f0 0%,#b8d9ee 100%);border:2px dashed #87b8d8;display:flex;flex-direction:column;align-items:center;justify-content:center;min-height:340px;color:#5a87a8;font-size:.88rem;gap:10px}
    .img-placeholder i{font-size:2.5rem;color:#87b8d8}

    /* Parameter cards */
    .param-card{background:#fff;border-radius:10px;box-shadow:0 3px 16px rgba(0,50,100,0.09);padding:22px 20px;height:100%;border-top:4px solid #0055a5;transition:transform 0.22s,box-shadow 0.22s}
    .param-card:hover{transform:translateY(-4px);box-shadow:0 10px 28px rgba(0,50,165,0.14)}
    .param-card .param-icon{font-size:2rem;color:#0055a5;margin-bottom:10px;display:block}
    .param-card h5{font-size:.97rem;font-weight:700;color:#052c65;margin-bottom:4px}
    .param-card .param-range{font-size:.88rem;font-weight:700;color:#0055a5;margin-bottom:4px}
    .param-card .param-tech{font-size:.74rem;font-weight:700;letter-spacing:1.5px;text-transform:uppercase;color:#087990;margin-bottom:6px;display:block}
    .param-card p{font-size:.83rem;color:#778;margin:0;line-height:1.5}

    /* Use case chips */
    .use-chip{display:inline-flex;align-items:center;gap:7px;background:#e8f0fe;border:1.5px solid #b8d0f8;border-radius:30px;padding:7px 15px;font-size:.84rem;font-weight:600;color:#0d3ba3;margin:4px 3px;transition:all .2s}
    .use-chip:hover{background:#0055a5;color:#fff;border-color:#0055a5}
    .use-chip i{color:#0055a5}
    .use-chip:hover i{color:#fff}

    /* Stats band */
    .stats-band{background:linear-gradient(135deg,#0a2a4a 0%,#0055a5 100%);padding:44px 0}
    .stat-item{text-align:center;color:#fff}
    .stat-item .stat-number{font-size:2.4rem;font-weight:700;line-height:1;color:#00c8ff}
    .stat-item .stat-label{font-size:.85rem;color:rgba(255,255,255,0.75);margin-top:6px}

    /* Portability highlights */
    .portability-card{background:#fff;border-radius:10px;box-shadow:0 3px 16px rgba(0,50,100,0.09);padding:24px;height:100%;border-left:4px solid #0055a5;transition:transform 0.22s,box-shadow 0.22s}
    .portability-card:hover{transform:translateY(-4px);box-shadow:0 10px 28px rgba(0,50,165,0.14)}
    .portability-card i{font-size:2rem;color:#0055a5;margin-bottom:12px;display:block}
    .portability-card h5{font-size:.97rem;font-weight:700;color:#052c65;margin-bottom:6px}
    .portability-card p{font-size:.86rem;color:#556;margin:0;line-height:1.6}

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
                <li class="breadcrumb-item"><a href="instruments-and-sensors.php">Instruments &amp; Sensors</a></li>
                <li class="breadcrumb-item"><a href="info-electronics-systems-Featued-Products.php">Solutions by Application</a></li>
                <li class="breadcrumb-item active">HazMet100</li>
            </ol>
        </nav>
        <div class="d-flex align-items-center gap-3 flex-wrap mb-3">
            <span class="partner-badge"><i class="bi bi-building"></i> Optical Scientific Inc. (OSI)</span>
            <span class="portable-badge"><i class="bi bi-backpack2-fill"></i> Portable — Deploy Anywhere</span>
        </div>
        <h1 class="mb-3">HazMet100 Portable SAM</h1>
        <p class="lead">A rugged, man-portable Station for Atmospheric Measurement — delivering GPS-tagged wind, temperature, humidity and pressure data wherever conditions demand immediate, on-the-spot meteorological intelligence.</p>
    </div>
</section>

<!-- OVERVIEW -->
<section class="section bg-white">
    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-lg-6">
                <span class="sec-label">Overview</span>
                <h2>HazMet100 Portable SAM</h2>
                <div class="overview-highlight mb-4">
                    The HazMet100 is a <strong>self-contained portable atmospheric measurement station</strong> designed for rapid deployment in the field. Combining ultrasonic wind sensing, solid-state temperature and pressure sensors and capacitive humidity measurement with integrated GPS, it delivers accurate, geolocated weather data in minutes — with no fixed infrastructure required.
                </div>
                <h5 style="color:#052c65;font-weight:700;margin-bottom:12px;">Key Benefits</h5>
                <ul class="feature-list">
                    <li>Man-portable — deploy anywhere within minutes, no site preparation needed</li>
                    <li>Integrated GPS (3 m accuracy) for precise geolocation of every observation</li>
                    <li>Ultrasonic wind sensor — no moving parts, reliable in all conditions</li>
                    <li>Solid-state temperature and pressure sensors for long-term stability</li>
                    <li>Ideal for hazmat response, military, field research and emergency operations</li>
                    <li>Operates independently of fixed infrastructure — fully self-contained</li>
                </ul>
            </div>
            <div class="col-lg-6">
                <!-- Replace with: <img src="/images/products/osi-hazmet100.jpg" class="img-fluid rounded shadow-sm"> -->
                <div class="img-placeholder">
                    <i class="bi bi-image"></i>
                    <span>Insert product image here</span>
                    <small>Replace with: &lt;img src="/images/products/osi-hazmet100.jpg"&gt;</small>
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
            <h2>Five Sensors — One Portable Unit</h2>
            <p class="text-muted" style="max-width:560px;margin:0 auto;">Every sensor in the HazMet100 is selected for accuracy, reliability and suitability for field conditions — from calm laboratory environments to active incident scenes.</p>
        </div>
        <div class="card-grid">

            <div class="param-card">
                <i class="bi bi-wind param-icon"></i>
                <h5>Wind Speed</h5>
                <span class="param-tech">Ultrasonic</span>
                <div class="param-range">0 – 90 mph</div>
                <p>No moving parts — reliable measurement in rain, dust and extreme conditions. Covers tropical storm wind speeds for emergency response use.</p>
            </div>

            <div class="param-card">
                <i class="bi bi-thermometer-half param-icon"></i>
                <h5>Air Temperature</h5>
                <span class="param-tech">Solid-State</span>
                <div class="param-range">Accuracy: ±0.6 °F</div>
                <p>Solid-state sensing delivers stable, drift-resistant temperature readings without the maintenance requirements of traditional thermistors.</p>
            </div>

            <div class="param-card">
                <i class="bi bi-droplet-half param-icon"></i>
                <h5>Relative Humidity</h5>
                <span class="param-tech">Capacitive</span>
                <div class="param-range">Accuracy: ±4% RH</div>
                <p>Capacitive humidity measurement across the full 0–100% RH range for dew point calculation and atmospheric stability assessment.</p>
            </div>

            <div class="param-card">
                <i class="bi bi-speedometer2 param-icon"></i>
                <h5>Barometric Pressure</h5>
                <span class="param-tech">Solid-State</span>
                <div class="param-range">Accuracy: ±0.03 inHg</div>
                <p>High-accuracy solid-state pressure sensor for altimeter setting, weather analysis and atmospheric dispersion modelling support.</p>
            </div>

            <div class="param-card">
                <i class="bi bi-geo-alt-fill param-icon"></i>
                <h5>GPS Position</h5>
                <span class="param-tech">Integrated GPS</span>
                <div class="param-range">Accuracy: 3 m</div>
                <p>Every observation is automatically geotagged with 3 m GPS accuracy — enabling precise spatial mapping of atmospheric conditions across an incident area.</p>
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
                    <div class="stat-number">5</div>
                    <div class="stat-label">Integrated Sensors</div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="stat-item">
                    <div class="stat-number">90 mph</div>
                    <div class="stat-label">Max Wind Speed</div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="stat-item">
                    <div class="stat-number">3 m</div>
                    <div class="stat-label">GPS Accuracy</div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="stat-item">
                    <div class="stat-number">Zero</div>
                    <div class="stat-label">Fixed Infrastructure Required</div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- PORTABILITY + SPECS -->
<section class="section bg-white">
    <div class="container">
        <div class="row g-5">
            <div class="col-lg-6">
                <span class="sec-label">Specifications</span>
                <h2>Primary Specifications</h2>
                <div style="border-radius:10px;overflow:hidden;box-shadow:0 3px 16px rgba(0,50,100,0.09);margin-top:20px;">
                    <table class="spec-table">
                        <thead><tr><th>Sensor</th><th>Technology</th><th>Range / Accuracy</th></tr></thead>
                        <tbody>
                            <tr><td>Wind Speed</td><td>Ultrasonic</td><td>0 – 90 mph</td></tr>
                            <tr><td>Temperature</td><td>Solid-State</td><td>±0.6 °F accuracy</td></tr>
                            <tr><td>Relative Humidity</td><td>Capacitive</td><td>±4% RH accuracy</td></tr>
                            <tr><td>Barometric Pressure</td><td>Solid-State</td><td>±0.03 inHg accuracy</td></tr>
                            <tr><td>GPS Position</td><td>Integrated GPS</td><td>3 m accuracy</td></tr>
                            <tr><td>Wind Sensor Moving Parts</td><td>—</td><td>None — ultrasonic</td></tr>
                            <tr><td>Deployment</td><td>—</td><td>Portable — no fixed infrastructure</td></tr>
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="col-lg-6">
                <span class="sec-label">Portability Advantages</span>
                <h2>Built for the Field</h2>
                <p class="text-muted mt-3 mb-4">The HazMet100 is engineered from the ground up for rapid, flexible deployment in environments where fixed weather stations cannot be installed or where conditions are too unpredictable to rely on stationary infrastructure.</p>
                <div class="row g-3">
                    <div class="col-sm-6">
                        <div class="portability-card">
                            <i class="bi bi-lightning-charge-fill"></i>
                            <h5>Rapid Deployment</h5>
                            <p>Set up and collecting data in minutes — no site preparation, cabling or network infrastructure required.</p>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="portability-card">
                            <i class="bi bi-geo-alt-fill"></i>
                            <h5>GPS-Tagged Data</h5>
                            <p>Every measurement is automatically geolocated — enabling atmospheric mapping across multiple deployment points.</p>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="portability-card">
                            <i class="bi bi-shield-fill"></i>
                            <h5>No Moving Parts</h5>
                            <p>Ultrasonic wind technology means no cups or vanes to break, clog or require calibration in the field.</p>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="portability-card">
                            <i class="bi bi-arrows-move"></i>
                            <h5>Relocatable</h5>
                            <p>Move the station as an incident evolves — continuous monitoring without committing to a fixed location.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- APPLICATIONS -->
<section class="section" style="background:#f4f8fc;">
    <div class="container">
        <div class="text-center mb-5">
            <span class="sec-label">Applications</span>
            <h2>Where the HazMet100 Is Deployed</h2>
            <p class="text-muted" style="max-width:560px;margin:0 auto;">Wherever accurate, geolocated atmospheric data is needed immediately and a fixed station is not an option, the HazMet100 delivers.</p>
        </div>
        <div class="card-grid">
            <div class="card">
                <div class="card-icon"><i class="bi bi-exclamation-octagon-fill" style="font-size:45px;color:#0055a5;"></i></div>
                <h3>Hazmat Incident Response</h3>
                <p>Provides first responders with real-time wind speed and direction for plume modelling and evacuation zone decisions during chemical, biological or industrial incidents.</p>
            </div>
            <div class="card">
                <div class="card-icon"><i class="bi bi-fire" style="font-size:45px;color:#0055a5;"></i></div>
                <h3>Wildfire Operations</h3>
                <p>Deploy at the fire perimeter or in advance of a fire front to track wind shifts and atmospheric conditions that drive fire behaviour and crew safety decisions.</p>
            </div>
            <div class="card">
                <div class="card-icon"><i class="bi bi-shield-shaded" style="font-size:45px;color:#0055a5;"></i></div>
                <h3>Military &amp; Defence</h3>
                <p>Portable atmospheric sensing for forward operating locations, artillery meteorology, CBRN assessment and tactical weather support where fixed infrastructure is unavailable.</p>
            </div>
            <div class="card">
                <div class="card-icon"><i class="bi bi-search" style="font-size:45px;color:#0055a5;"></i></div>
                <h3>Search &amp; Rescue</h3>
                <p>Real-time local weather data for SAR coordinators — supporting helicopter operations, sea state assessment and personnel safety during complex rescue operations.</p>
            </div>
            <div class="card">
                <div class="card-icon"><i class="bi bi-flask-fill" style="font-size:45px;color:#0055a5;"></i></div>
                <h3>Field Research</h3>
                <p>Compact, accurate atmospheric measurement for environmental scientists, hydrologists and meteorologists conducting surveys at remote or temporary field sites.</p>
            </div>
            <div class="card">
                <div class="card-icon"><i class="bi bi-tsunami" style="font-size:45px;color:#0055a5;"></i></div>
                <h3>Disaster Assessment</h3>
                <p>Rapid post-disaster atmospheric monitoring in areas where permanent infrastructure has been damaged or destroyed, supporting recovery and reconstruction operations.</p>
            </div>
        </div>

        <div class="mt-5">
            <div class="text-center mb-4">
                <span class="sec-label">Typical Use Cases</span>
                <h3>Deploy Scenarios</h3>
            </div>
            <div class="d-flex flex-wrap justify-content-center">
                <span class="use-chip"><i class="bi bi-cloud-haze2"></i> Plume Dispersion Modelling</span>
                <span class="use-chip"><i class="bi bi-wind"></i> Wind Shear Assessment</span>
                <span class="use-chip"><i class="bi bi-geo-alt"></i> Atmospheric Mapping</span>
                <span class="use-chip"><i class="bi bi-broadcast-pin"></i> Temporary AWS Deployment</span>
                <span class="use-chip"><i class="bi bi-clipboard-data"></i> Environmental Surveys</span>
                <span class="use-chip"><i class="bi bi-airplane"></i> Airstrip Weather Support</span>
                <span class="use-chip"><i class="bi bi-camera-video"></i> Event Meteorology</span>
                <span class="use-chip"><i class="bi bi-person-walking"></i> Expedition Weather</span>
            </div>
        </div>
    </div>
</section>

<!-- IES INTEGRATION -->
<section class="section bg-white">
    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-lg-6">
                <span class="sec-label">IES Integration</span>
                <h2>Field Data into WebGIS</h2>
                <p class="text-muted">
                    HazMet100 observations — automatically geotagged with GPS coordinates — can be ingested into the IES Met-WebGIS platform, allowing field measurements to be displayed geospatially alongside fixed station networks, NWP model outputs and satellite imagery.
                </p>
                <p class="text-muted">
                    This makes the HazMet100 a powerful complement to fixed AWS infrastructure — filling spatial gaps during incidents, surveys or events where permanent station coverage is insufficient.
                </p>
                <ul class="feature-list mt-3">
                    <li>GPS-tagged observations mapped automatically in Met-WebGIS</li>
                    <li>Field data displayed alongside fixed station networks</li>
                    <li>Wind and atmospheric conditions overlaid with NWP model outputs</li>
                    <li>Supports multi-unit deployment for area-wide atmospheric mapping</li>
                </ul>
            </div>
            <div class="col-lg-6">
                <div class="card" style="border-left:5px solid #0055a5;">
                    <div class="card-body" style="padding:24px;">
                        <h5 style="color:#052c65;margin-bottom:12px;"><i class="bi bi-diagram-3 me-2" style="color:#087990;"></i>Part of the OSI Instrument Family</h5>
                        <p class="text-muted mb-3" style="font-size:.9rem;">
                            The HazMet100 complements OSI's broader range of atmospheric measurement instruments — from fixed AWOS systems and precision visibility sensors to portable field units — giving IES clients a complete spectrum of meteorological sensing solutions for any operational context.
                        </p>
                        <div class="d-flex gap-2 flex-wrap">
                            <a href="/osi-awos-av.php" style="font-size:.82rem;font-weight:700;color:#0055a5;text-decoration:none;background:#e8f0fe;padding:5px 12px;border-radius:6px;border:1.5px solid #b8d0f8;">AWOS-AV System</a>
                            <a href="/osi-m-awos-432.php" style="font-size:.82rem;font-weight:700;color:#0055a5;text-decoration:none;background:#e8f0fe;padding:5px 12px;border-radius:6px;border:1.5px solid #b8d0f8;">M-AWOS-432</a>
                            <a href="/osi-owi430.php" style="font-size:.82rem;font-weight:700;color:#0055a5;text-decoration:none;background:#e8f0fe;padding:5px 12px;border-radius:6px;border:1.5px solid #b8d0f8;">OWI-430 Visibility</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="cta-band">
    <div class="container text-center">
        <h2 class="mb-3">Ready to Deploy Atmospheric Sensing Anywhere?</h2>
        <p class="mb-4" style="max-width:520px;margin:0 auto 32px;">Contact IES to discuss the HazMet100 for your emergency response, field research or military application, or to request a full technical datasheet.</p>
        <div class="d-flex justify-content-center gap-3 flex-wrap">
            <a href="/info-electronics-systems-contact-us.php" class="btn-cta-white"><i class="bi bi-envelope me-2"></i>Request a Quote</a>
            <a href="/partner-osi.php" class="btn-cta-outline"><i class="bi bi-building me-2"></i>About OSI</a>
        </div>
    </div>
</section>

<?php include 'footer.php'; ?>
