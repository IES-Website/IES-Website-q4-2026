<?php include 'header.php'; ?>
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
<style>
    .page-hero{background:linear-gradient(135deg,#001829 0%,#052c65 60%,#005baa 100%);padding:56px 0 44px;position:relative;overflow:hidden}
    .page-hero::after{content:'';position:absolute;right:-60px;top:-60px;width:340px;height:340px;border-radius:50%;pointer-events:none;border:55px solid rgba(8,121,144,0.10)}
    .page-hero h1{color:#fff}.page-hero p.lead{color:rgba(255,255,255,0.80);max-width:660px}
    .breadcrumb-item a{color:#00c8ff;text-decoration:none}.breadcrumb-item.active{color:rgba(255,255,255,0.55)}
    .breadcrumb-item+.breadcrumb-item::before{color:rgba(255,255,255,0.35)}
    .sec-label{font-size:.72rem;font-weight:700;letter-spacing:3px;text-transform:uppercase;color:#087990;display:block;margin-bottom:6px}
    .overview-highlight{border-left:5px solid #005baa;background:#eaf4fb;border-radius:0 8px 8px 0;padding:22px 26px;font-size:1rem;line-height:1.75;color:#222}
    .feature-list{list-style:none;padding:0;margin:0}
    .feature-list li{padding:9px 0 9px 30px;position:relative;font-size:.93rem;border-bottom:1px solid #edf3f8;color:#333}
    .feature-list li:last-child{border-bottom:none}
    .feature-list li::before{content:'\F26E';font-family:'Bootstrap Icons';position:absolute;left:0;top:9px;color:#005baa;font-size:1rem}
    .spec-table{width:100%;border-collapse:collapse;font-size:.9rem;border-radius:8px;overflow:hidden}
    .spec-table th{background:#052c65;color:#fff;padding:11px 16px;text-align:left;font-weight:600}
    .spec-table td{padding:10px 16px;border-bottom:1px solid #dce8f0;color:#445}
    .spec-table tr:last-child td{border-bottom:none}
    .spec-table tr:nth-child(even) td{background:#f4f8fc}
    .partner-badge{display:inline-flex;align-items:center;gap:8px;background:#fff3cd;border:1px solid #ffc107;border-radius:6px;padding:7px 14px;font-size:.82rem;font-weight:700;color:#7a5800;margin-bottom:16px}
    .noncontact-badge{display:inline-flex;align-items:center;gap:8px;background:#e8f0fe;border:1px solid #005baa;border-radius:6px;padding:7px 14px;font-size:.82rem;font-weight:700;color:#052c65;margin-bottom:16px}
    .img-placeholder { width: 100%; border-radius: 10px; background: linear-gradient(135deg, #dce8f0 0%, #b8d9ee 100%); border: none; display: flex; flex-direction: column; align-items: center; justify-content: center; min-height: 340px; color: #5a87a8; font-size: 0.88rem; gap: 10px; }
    .img-placeholder i { font-size: 2.5rem; color: #87b8d8;}
    .img-placeholder img { width: 100%; height: 100%; display: block;}

    /* Key spec cards */
    .ks-card{background:#fff;border-radius:10px;box-shadow:0 3px 16px rgba(0,50,100,0.09);padding:28px 22px;height:100%;border-top:4px solid #005baa;text-align:center;transition:transform 0.22s,box-shadow 0.22s}
    .ks-card:hover{transform:translateY(-4px);box-shadow:0 10px 28px rgba(0,91,170,0.14)}
    .ks-card i{font-size:2.4rem;color:#005baa;margin-bottom:14px;display:block}
    .ks-card h5{font-size:.97rem;font-weight:700;color:#052c65;margin-bottom:6px}
    .ks-card .ks-value{font-size:1.6rem;font-weight:800;color:#005baa;line-height:1;margin-bottom:6px}
    .ks-card p{font-size:.83rem;color:#778;margin:0;line-height:1.5}

    /* Non-contact advantage cards */
    .adv-card{background:#fff;border-radius:10px;box-shadow:0 3px 16px rgba(0,50,100,0.09);padding:22px;height:100%;border-left:4px solid #087990;transition:transform 0.22s,box-shadow 0.22s}
    .adv-card:hover{transform:translateY(-4px);box-shadow:0 10px 28px rgba(0,91,170,0.14)}
    .adv-card i{font-size:1.8rem;color:#087990;margin-bottom:10px;display:block}
    .adv-card h5{font-size:.97rem;font-weight:700;color:#052c65;margin-bottom:6px}
    .adv-card p{font-size:.86rem;color:#556;margin:0;line-height:1.6}

    /* Application chips */
    .app-chip{display:inline-flex;align-items:center;gap:7px;background:#eaf4fb;border:1.5px solid #b8d9ee;border-radius:30px;padding:7px 15px;font-size:.84rem;font-weight:600;color:#052c65;margin:4px 3px;transition:all .2s}
    .app-chip:hover{background:#005baa;color:#fff;border-color:#005baa}
    .app-chip i{color:#087990}
    .app-chip:hover i{color:#fff}

    /* Stats band */
    .stats-band{background:linear-gradient(135deg,#052c65 0%,#005baa 100%);padding:44px 0}
    .stat-item{text-align:center;color:#fff}
    .stat-item .stat-number{font-size:2.4rem;font-weight:700;line-height:1;color:#00c8ff}
    .stat-item .stat-label{font-size:.85rem;color:rgba(255,255,255,0.75);margin-top:6px}

    .cta-band{background:linear-gradient(135deg,#052c65 0%,#005baa 100%);padding:56px 0}
    .cta-band h2{color:#fff}.cta-band p{color:rgba(255,255,255,0.80)}
    .btn-cta-white{background:#fff;color:#052c65;font-weight:700;border:none;padding:12px 32px;border-radius:6px;transition:background .2s,color .2s;text-decoration:none;display:inline-block}
    .btn-cta-white:hover{background:#00c8ff;color:#fff}
    .btn-cta-outline{border:2px solid rgba(255,255,255,0.7);color:#fff;font-weight:600;background:transparent;padding:11px 30px;border-radius:6px;transition:all .2s;text-decoration:none;display:inline-block}
    .btn-cta-outline:hover{background:#fff;color:#052c65}
</style>

<section class="page-hero">
    <div class="container position-relative">
        <nav aria-label="breadcrumb" class="mb-3">
            <ol class="breadcrumb mb-0" style="background:transparent;padding:0;">
                <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                <li class="breadcrumb-item"><a href="instruments-and-sensors.php">Instruments &amp; Sensors</a></li>
                <li class="breadcrumb-item"><a href="info-electronics-systems-Featued-Products.php">Solutions by Application</a></li>
                <li class="breadcrumb-item active">011d TBAR</li>
            </ol>
        </nav>
        <div class="d-flex align-items-center gap-3 flex-wrap mb-3">
            <span class="partner-badge"><i class="bi bi-building"></i>Hydrometric Sensor</span>
            <span class="noncontact-badge"><i class="bi bi-broadcast-pin"></i> Non-Contact Measurement</span>
        </div>
        <h1 class="mb-3">011d TBAR Ultrasonic Hydrometric Sensor</h1>
        <p class="lead">A non-contact ultrasonic water level sensor for rivers, reservoirs, canals and flood monitoring networks — delivering 1 mm resolution and temperature-compensated accuracy without ever touching the water surface.</p>
    </div>
</section>

<!-- OVERVIEW -->
<section class="section bg-white">
    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-lg-6">
                <span class="sec-label">Overview</span>
                <h2>011d TBAR Ultrasonic Hydrometric Sensor</h2>
                <div class="overview-highlight mb-4">
                    The 011d TBAR is a <strong>non-contact ultrasonic sensor for continuous water level and hydrometric height measurement</strong>. Mounted above the water surface, it transmits ultrasonic pulses and measures the return time to calculate water level with millimetre resolution — with no moving parts, no submersion and no contact with the water being measured.
                </div>
                <h5 style="color:#052c65;font-weight:700;margin-bottom:12px;">Key Benefits</h5>
                <ul class="feature-list">
                    <li>Non-contact measurement — no submersion or water contact required</li>
                    <li>1 mm resolution for precise hydrological monitoring</li>
                    <li>Temperature-compensated accuracy across the full operating range</li>
                    <li>No moving parts — long-term, low-maintenance field deployment</li>
                    <li>Suitable for rivers, reservoirs, canals, weirs and flood gauges</li>
                    <li>Compatible with SIAP+MICROS dataloggers and telemetry systems</li>
                </ul>
            </div>
            <div class="col-lg-6">
                <!-- Replace with: <img src="/images/products/siap-011d-tbar-ultrasonic.jpg" class="img-fluid rounded shadow-sm"> -->
                <div class="img-placeholder">
                     <div class="img-placeholder">
                 <img src="images/Siap-Micros/SIAP+MICROS- t011d.png" class="img-fluid rounded shadow-sm">
                </div>
            </div>
        </div>
    </div>
</section>

<!-- KEY SPEC CARDS -->
<section class="section" style="background:#f4f8fc;">
    <div class="container">
        <div class="text-center mb-5">
            <span class="sec-label">Performance at a Glance</span>
            <h2>Key Specifications</h2>
        </div>
        <div class="row g-4 justify-content-center">
            <div class="col-sm-6 col-lg-3">
                <div class="ks-card">
                    <i class="bi bi-rulers"></i>
                    <h5>Measurement Range</h5>
                    <div class="ks-value">0.5–12 m</div>
                    <p>Model-dependent range from 0.5 m up to 10–12 m — covering shallow gauge boards through to large reservoir monitoring.</p>
                </div>
            </div>
            <div class="col-sm-6 col-lg-3">
                <div class="ks-card">
                    <i class="bi bi-bullseye"></i>
                    <h5>Accuracy</h5>
                    <div class="ks-value">±0.25%</div>
                    <p>±0.25% to ±0.5% of full scale with temperature compensation — meeting WMO hydrological observation standards.</p>
                </div>
            </div>
            <div class="col-sm-6 col-lg-3">
                <div class="ks-card">
                    <i class="bi bi-zoom-in"></i>
                    <h5>Resolution</h5>
                    <div class="ks-value">1 mm</div>
                    <p>1 mm or better resolution — capturing subtle water level changes critical for flood forecasting and stage-discharge rating.</p>
                </div>
            </div>
            <div class="col-sm-6 col-lg-3">
                <div class="ks-card">
                    <i class="bi bi-thermometer-half"></i>
                    <h5>Temperature Compensation</h5>
                    <div class="ks-value">Auto</div>
                    <p>Automatic temperature compensation corrects for acoustic velocity variation — maintaining accuracy across seasonal and diurnal temperature cycles.</p>
                </div>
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
                    <div class="stat-number">1 mm</div>
                    <div class="stat-label">Resolution</div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="stat-item">
                    <div class="stat-number">12 m</div>
                    <div class="stat-label">Max Measurement Range</div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="stat-item">
                    <div class="stat-number">Zero</div>
                    <div class="stat-label">Moving Parts</div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="stat-item">
                    <div class="stat-number">Non-Contact</div>
                    <div class="stat-label">No Submersion Required</div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- NON-CONTACT ADVANTAGES + SPECS -->
<section class="section bg-white">
    <div class="container">
        <div class="row g-5">
            <div class="col-lg-6">
                <span class="sec-label">Specifications</span>
                <h2>Technical Specifications</h2>
                <div style="border-radius:10px;overflow:hidden;box-shadow:0 3px 16px rgba(0,50,100,0.09);margin-top:20px;">
                    <table class="spec-table">
                        <thead><tr><th>Parameter</th><th>Value</th></tr></thead>
                        <tbody>
                            <tr><td>Measurement Principle</td><td>Non-contact ultrasonic distance</td></tr>
                            <tr><td>Measured Parameter</td><td>Water level / hydrometric height</td></tr>
                            <tr><td>Range</td><td>0.5 m – 10/12 m (model-dependent)</td></tr>
                            <tr><td>Accuracy</td><td>±0.25% to ±0.5% of full scale</td></tr>
                            <tr><td>Resolution</td><td>1 mm or better</td></tr>
                            <tr><td>Temperature Compensation</td><td>Automatic</td></tr>
                            <tr><td>Contact with Water</td><td>None — mounted above surface</td></tr>
                            <tr><td>Moving Parts</td><td>None</td></tr>
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="col-lg-6">
                <span class="sec-label">Why Non-Contact?</span>
                <h2>Advantages of Ultrasonic Level Sensing</h2>
                <p class="text-muted mt-3 mb-4">Non-contact ultrasonic measurement offers significant operational and accuracy advantages over traditional float, pressure and shaft-encoder gauges in demanding hydrological environments.</p>
                <div class="row g-3">
                    <div class="col-12">
                        <div class="adv-card">
                            <i class="bi bi-shield-check"></i>
                            <h5>No Fouling or Clogging</h5>
                            <p>No sensor submersion means no risk of debris, sediment, ice or biological fouling affecting measurement — critical in rivers carrying high sediment loads.</p>
                        </div>
                    </div>
                    <div class="col-12">
                        <div class="adv-card">
                            <i class="bi bi-tools"></i>
                            <h5>Minimal Maintenance</h5>
                            <p>No float cables, counterweights or submerged electronics to inspect, clean or replace — significantly reducing site visit frequency and operational cost.</p>
                        </div>
                    </div>
                    <div class="col-12">
                        <div class="adv-card">
                            <i class="bi bi-lightning-charge"></i>
                            <h5>Fast Response to Rapid Changes</h5>
                            <p>Ultrasonic pulse-echo measurement responds immediately to sudden level changes — essential for flash flood detection and real-time early warning alerting.</p>
                        </div>
                    </div>
                    <div class="col-12">
                        <div class="adv-card">
                            <i class="bi bi-thermometer-half"></i>
                            <h5>Temperature-Compensated Accuracy</h5>
                            <p>Automatic compensation for acoustic velocity changes with temperature maintains the specified ±0.25% accuracy across all seasons and climates.</p>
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
            <h2>Where the 011d TBAR Is Deployed</h2>
            <p class="text-muted" style="max-width:560px;margin:0 auto;">The 011d TBAR suits any application requiring accurate, continuous water level monitoring without submerging sensors in the water being measured.</p>
        </div>
        <div class="card-grid">
            <div class="card">
                <div class="card-icon"><i class="bi bi-water" style="font-size:45px;color:#005baa;"></i></div>
                <h3>River Stage Monitoring</h3>
                <p>Continuous water level measurement at river gauging stations for flow estimation, stage-discharge rating and flood warning trigger management.</p>
            </div>
            <div class="card">
                <div class="card-icon"><i class="bi bi-exclamation-triangle" style="font-size:45px;color:#005baa;"></i></div>
                <h3>Flood Early Warning</h3>
                <p>Real-time level monitoring at critical river cross-sections feeding directly into flood early warning systems — with SMS and UDP alarm outputs via SIAP+MICROS dataloggers.</p>
            </div>
            <div class="card">
                <div class="card-icon"><i class="bi bi-droplet-fill" style="font-size:45px;color:#005baa;"></i></div>
                <h3>Reservoir &amp; Dam Monitoring</h3>
                <p>Long-range models cover large reservoir level monitoring for water resources management, dam safety inspection programs and hydropower operations.</p>
            </div>
            <div class="card">
                <div class="card-icon"><i class="bi bi-arrow-left-right" style="font-size:45px;color:#005baa;"></i></div>
                <h3>Canal &amp; Irrigation Networks</h3>
                <p>Precise level control in irrigation distribution canals and drainage networks — supporting automated gate control and water allocation management.</p>
            </div>
            <div class="card">
                <div class="card-icon"><i class="bi bi-graph-up" style="font-size:45px;color:#005baa;"></i></div>
                <h3>Weir &amp; Flume Flow Measurement</h3>
                <p>Accurate head measurement at calibrated weirs and flumes for discharge calculation in hydrological networks and industrial effluent monitoring.</p>
            </div>
            <div class="card">
                <div class="card-icon"><i class="bi bi-buildings" style="font-size:45px;color:#005baa;"></i></div>
                <h3>Urban Drainage &amp; Sewer</h3>
                <p>Non-contact installation above drainage channels and culverts for urban flood monitoring — no confined space entry required for installation or maintenance.</p>
            </div>
        </div>

        <div class="mt-5 text-center">
            <p class="text-muted mb-3" style="font-weight:600;font-size:.85rem;text-transform:uppercase;letter-spacing:2px;">Typical Deployment Environments</p>
            <div class="d-flex flex-wrap justify-content-center">
                <span class="app-chip"><i class="bi bi-water"></i> Rivers &amp; Streams</span>
                <span class="app-chip"><i class="bi bi-droplet-fill"></i> Reservoirs</span>
                <span class="app-chip"><i class="bi bi-arrow-left-right"></i> Irrigation Canals</span>
                <span class="app-chip"><i class="bi bi-tsunami"></i> Flood Plains</span>
                <span class="app-chip"><i class="bi bi-building"></i> Urban Drainage</span>
                <span class="app-chip"><i class="bi bi-gear-wide-connected"></i> Weirs &amp; Flumes</span>
                <span class="app-chip"><i class="bi bi-shield-check"></i> Dam Safety Monitoring</span>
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
                <h2>Connected to IES Hydrological Systems</h2>
                <p class="text-muted">
                    The 011d TBAR connects directly to SIAP+MICROS dataloggers — including the e021 MegaSUM — for automated data acquisition, telemetry and alarm management. Water level data feeds into the IES Met-WebGIS platform for geospatial display alongside rainfall, satellite imagery and NWP model outputs.
                </p>
                <p class="text-muted">
                    IES has deployed SIAP+MICROS hydrological sensor networks as part of large-scale flood forecasting and water management systems — including a major deployment across two river basins in India for the Central Water Commission, integrating automated water level sensors with IES data management software.
                </p>
                <ul class="feature-list mt-3">
                    <li>Connects to SIAP+MICROS e021 MegaSUM via SDI-12 or RS485</li>
                    <li>Data transmitted to IES WebGIS via Modbus TCP, FTP or UDP</li>
                    <li>Threshold alarms configured in IES platform for flood alerting</li>
                    <li>Historical level data archived for hydrological analysis and reporting</li>
                    <li>Compatible with SIAP+MICROS HydroDB database and SCADA software</li>
                </ul>
            </div>
            <div class="col-lg-6">
                <div class="card" style="border-left:5px solid #005baa; margin-bottom:16px;">
                    <div class="card-body" style="padding:22px;">
                        <h5 style="color:#052c65;margin-bottom:10px;"><i class="bi bi-award-fill me-2" style="color:#087990;"></i>IES Deployment — India CWC</h5>
                        <p class="text-muted mb-0" style="font-size:.9rem;">IES installed a large Water Management and Flood Forecasting System across two major Indian river basins for the Central Water Commission — incorporating automated weather and water level stations with INSAT satellite data transmission and MIKE-11 Flood Forecasting System integration.</p>
                    </div>
                </div>
                <div class="card" style="border-left:5px solid #087990;">
                    <div class="card-body" style="padding:22px;">
                        <h5 style="color:#052c65;margin-bottom:10px;"><i class="bi bi-diagram-3 me-2" style="color:#087990;"></i>Pairs Well With</h5>
                        <div class="d-flex gap-2 flex-wrap mt-2">
                            <a href="/siap-micros-e021-megasum.php" style="font-size:.82rem;font-weight:700;color:#005baa;text-decoration:none;background:#eaf4fb;padding:5px 12px;border-radius:6px;border:1.5px solid #b8d9ee;">e021 MegaSUM Logger</a>
                            <a href="/siap-tp200-rain-gauge.php" style="font-size:.82rem;font-weight:700;color:#005baa;text-decoration:none;background:#eaf4fb;padding:5px 12px;border-radius:6px;border:1.5px solid #b8d9ee;">TP200 Rain Gauge</a>
                            <a href="/siap-tbar-barometer.php" style="font-size:.82rem;font-weight:700;color:#005baa;text-decoration:none;background:#eaf4fb;padding:5px 12px;border-radius:6px;border:1.5px solid #b8d9ee;">TBAR Barometer</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="cta-band">
    <div class="container text-center">
        <h2 class="mb-3">Monitor Water Levels with Confidence</h2>
        <p class="mb-4" style="max-width:520px;margin:0 auto 32px;">Contact IES to discuss the 011d TBAR for your hydrological monitoring network, flood early warning system or water resources project.</p>
        <div class="d-flex justify-content-center gap-3 flex-wrap">
            <a href="/info-electronics-systems-contact-us.php" class="btn-cta-white"><i class="bi bi-envelope me-2"></i>Request a Quote</a>
            <a href="/partner-siap.php" class="btn-cta-outline"><i class="bi bi-building me-2"></i>About SIAP+MICROS</a>
        </div>
    </div>
</section>

<?php include 'footer.php'; ?>
