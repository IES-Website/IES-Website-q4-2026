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
    .feature-list li::before { content: '\F26E'; font-family: 'Bootstrap Icons'; position: absolute; left: 0; top: 9px; color: #005baa; font-size: 1rem; }
    .spec-table { width: 100%; border-collapse: collapse; font-size: 0.9rem; border-radius: 8px; overflow: hidden; }
    .spec-table th { background: #052c65; color: #fff; padding: 11px 16px; text-align: left; font-weight: 600; }
    .spec-table td { padding: 10px 16px; border-bottom: 1px solid #dce8f0; color: #445; }
    .spec-table tr:last-child td { border-bottom: none; }
    .spec-table tr:nth-child(even) td { background: #f4f8fc; }
    .partner-badge { display: inline-flex; align-items: center; gap: 8px; background: #fff3cd; border: 1px solid #ffc107; border-radius: 6px; padding: 7px 14px; font-size: 0.82rem; font-weight: 700; color: #7a5800; margin-bottom: 16px; }
    .img-placeholder { width: 100%; border-radius: 10px; background: linear-gradient(135deg, #dce8f0 0%, #b8d9ee 100%); border: none; display: flex; flex-direction: column; align-items: center; justify-content: center; min-height: 340px; color: #5a87a8; font-size: 0.88rem; gap: 10px; }
    .img-placeholder i { font-size: 2.5rem; color: #87b8d8;}
    .img-placeholder img { width: 100%; height: 100%; display: block;}

    /* Connectivity chips */
    .conn-chip { display: inline-flex; align-items: center; gap: 7px; background: #eaf4fb; border: 1.5px solid #b8d9ee; border-radius: 30px; padding: 7px 15px; font-size: 0.84rem; font-weight: 600; color: #052c65; margin: 4px 3px; }
    .conn-chip i { color: #087990; }

    .cta-band { background: linear-gradient(135deg, #052c65 0%, #005baa 100%); padding: 56px 0; }
    .cta-band h2 { color: #fff; }
    .cta-band p { color: rgba(255,255,255,0.80); }
    .btn-cta-white { background: #fff; color: #052c65; font-weight: 700; border: none; padding: 12px 32px; border-radius: 6px; transition: background 0.2s, color 0.2s; text-decoration: none; display: inline-block; }
    .btn-cta-white:hover { background: #00c8ff; color: #fff; }
    .btn-cta-outline { border: 2px solid rgba(255,255,255,0.7); color: #fff; font-weight: 600; background: transparent; padding: 11px 30px; border-radius: 6px; transition: all 0.2s; text-decoration: none; display: inline-block; }
    .btn-cta-outline:hover { background: #fff; color: #052c65; }
</style>

<section class="page-hero">
    <div class="container position-relative">
        <nav aria-label="breadcrumb" class="mb-3">
            <ol class="breadcrumb mb-0" style="background:transparent; padding:0;">
                <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                <li class="breadcrumb-item"><a href="instruments-and-sensors.php">Applications</a></li>
                <li class="breadcrumb-item"><a href="info-electronics-systems-Featued-Products4.php">Featured Products</a></li>
                <li class="breadcrumb-item active">EnviroMonitor Gateway 6803</li>
            </ol>
        </nav>
        <span class="partner-badge"><i class="bi bi-building"></i>Gateway</span>
        <h1 class="mb-3">EnviroMonitor Gateway — Model 6803</h1>
        <p class="lead">Cellular IoT gateway for real-time environmental monitoring — connects multiple Davis sensors to the cloud with automatic data upload, remote configuration and API access.</p>
    </div>
</section>

<section class="section bg-white">
    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-lg-6">
                <span class="sec-label">Overview</span>
                <h2>EnviroMonitor Gateway — Model 6803</h2>
                <div class="overview-highlight mb-4">
                    The EnviroMonitor Gateway (Model 6803) is a <strong>cellular-connected IoT data hub</strong> that aggregates observations from multiple Davis sensors and transmits them automatically to the WeatherLink cloud platform. It enables real-time remote monitoring, API data access and alert management from any browser — without any on-site server infrastructure.
                </div>
                <h5 style="color:#052c65; font-weight:700; margin-bottom:12px;">Key Benefits</h5>
                <ul class="feature-list">
                    <li>Cellular connectivity — no local Wi-Fi or LAN required</li>
                    <li>Supports multiple sensor nodes from a single gateway</li>
                    <li>Automatic cloud upload to WeatherLink platform</li>
                    <li>Remote configuration and firmware updates over-the-air</li>
                    <li>RESTful API for integration with third-party platforms</li>
                    <li>Low power consumption — suitable for solar-powered sites</li>
                </ul>

                <h5 style="color:#052c65; font-weight:700; margin-bottom:12px; margin-top:24px;">Connectivity</h5>
                <div>
                    <span class="conn-chip"><i class="bi bi-reception-4"></i> Cellular (4G LTE / 3G)</span>
                    <span class="conn-chip"><i class="bi bi-cloud-upload"></i> WeatherLink Cloud</span>
                    <span class="conn-chip"><i class="bi bi-code-slash"></i> REST API</span>
                    <span class="conn-chip"><i class="bi bi-broadcast"></i> Davis Wireless Sensors</span>
                </div>
            </div>
            <div class="col-lg-6">
                <!-- Replace with: <img src="/images/products/davis-enviromonitor-gateway.jpg" class="img-fluid rounded shadow-sm"> -->
                <div class="img-placeholder">
                    <div class="img-placeholder">
                    
                     <img src="images/Davis-Instruments/Davis-6803.png" class="img-fluid rounded shadow-sm">
                </div>
            </div>
        </div>
    </div>
</section>

<section class="section" style="background:#f4f8fc;">
    <div class="container">
        <div class="row g-5">
            <div class="col-lg-6">
                <span class="sec-label">Specifications</span>
                <h2>Primary Specifications</h2>
                <div style="border-radius:10px; overflow:hidden; box-shadow:0 3px 16px rgba(0,50,100,0.09); margin-top:20px;">
                    <table class="spec-table">
                        <thead><tr><th>Parameter</th><th>Value</th></tr></thead>
                        <tbody>
                            <tr><td>Model</td><td>6803</td></tr>
                            <tr><td>Communication</td><td>4G LTE / 3G cellular</td></tr>
                            <tr><td>Sensor Nodes</td><td>Multiple simultaneous nodes supported</td></tr>
                            <tr><td>Upload Frequency</td><td>Configurable (every 1–60 min)</td></tr>
                            <tr><td>Power</td><td>AC adapter or 12 V DC / solar compatible</td></tr>
                            <tr><td>Data Platform</td><td>WeatherLink Cloud with REST API</td></tr>
                            <tr><td>Configuration</td><td>Remote via cloud — no on-site access required</td></tr>
                            <tr><td>Housing</td><td>IP67-rated weatherproof enclosure</td></tr>
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="col-lg-6">
                <span class="sec-label">Applications</span>
                <h2>Where It's Used</h2>
                <div class="card-grid" style="grid-template-columns: 1fr 1fr; margin-top:20px;">
                    <div class="card text-center" style="padding:22px;">
                        <div class="card-icon"><i class="bi bi-flower1" style="font-size:36px; color:#005baa;"></i></div>
                        <h3 style="font-size:0.95rem;">Precision Agriculture</h3>
                        <p style="font-size:0.84rem;">Remote farm and field sensor networks with cellular backhaul.</p>
                    </div>
                    <div class="card text-center" style="padding:22px;">
                        <div class="card-icon"><i class="bi bi-exclamation-triangle" style="font-size:36px; color:#005baa;"></i></div>
                        <h3 style="font-size:0.95rem;">Early Warning Systems</h3>
                        <p style="font-size:0.84rem;">Real-time environmental alerting for flood, fire and storm events.</p>
                    </div>
                    <div class="card text-center" style="padding:22px;">
                        <div class="card-icon"><i class="bi bi-buildings" style="font-size:36px; color:#005baa;"></i></div>
                        <h3 style="font-size:0.95rem;">Municipal Networks</h3>
                        <p style="font-size:0.84rem;">Distributed city-level environmental monitoring at scale.</p>
                    </div>
                    <div class="card text-center" style="padding:22px;">
                        <div class="card-icon"><i class="bi bi-cpu" style="font-size:36px; color:#005baa;"></i></div>
                        <h3 style="font-size:0.95rem;">IoT Integration</h3>
                        <p style="font-size:0.84rem;">API-driven data feeds for SCADA, WebGIS and analytics platforms.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="section bg-white">
    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-lg-6">
                <span class="sec-label">System Integration</span>
                <h2>Compatible with IES WebGIS</h2>
                <p class="text-muted">
                    EnviroMonitor Gateway data can be ingested directly into the IES Met-WebGIS platform via the WeatherLink REST API — enabling sensor observations to appear alongside NWP model outputs, satellite imagery and radar data in a single operational display environment.
                </p>
                <p class="text-muted">
                    This makes the EnviroMonitor Gateway a cost-effective field data acquisition solution for organizations deploying Davis sensor networks as part of a broader IES-managed meteorological or environmental monitoring system.
                </p>
                <ul class="feature-list mt-3">
                    <li>WeatherLink API feeds into IES WebGIS data ingest pipeline</li>
                    <li>Sensor observations displayed geospatially on WebGIS maps</li>
                    <li>Threshold alarms configurable in IES platform</li>
                    <li>Historical data archived for trend analysis and reporting</li>
                </ul>
            </div>
            <div class="col-lg-6">
                <div class="card" style="border-left: 5px solid #005baa;">
                    <div class="card-body" style="padding:24px;">
                        <h5 style="color:#052c65; margin-bottom:14px;"><i class="bi bi-diagram-3 me-2" style="color:#087990;"></i>Compatible Davis Sensor Nodes</h5>
                        <ul class="feature-list">
                            <li>Vantage Pro2 and Vantage Pro2 Plus weather stations</li>
                            <li>Leaf &amp; Soil Station — soil moisture and leaf wetness</li>
                            <li>AirLink PM2.5 air quality monitor</li>
                            <li>Temperature / Humidity sensors</li>
                            <li>Soil moisture sensors (multiple depths)</li>
                            <li>Wireless anemometer transmitters</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="cta-band">
    <div class="container text-center">
        <h2 class="mb-3">Connect Your Sensors to the Cloud</h2>
        <p class="mb-4" style="max-width:500px; margin:0 auto 32px;">Contact us to discuss the EnviroMonitor Gateway for your sensor network or to request a quote.</p>
        <div class="d-flex justify-content-center gap-3 flex-wrap">
            <a href="mailto:contact@info-electronics.com?subject=RFQ EnviroMonitor Gateway" class="btn-cta-white"><i class="bi bi-envelope me-2"></i>Request For Quote</a>
            <a href="/partner-davis.php" class="btn-cta-outline"><i class="bi bi-building me-2"></i>About Davis Instruments</a>
        </div>
    </div>
</section>

<?php include 'footer.php'; ?>
