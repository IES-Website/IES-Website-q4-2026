<?php include 'header.php'; ?>
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
<style>
    .page-hero{padding:56px 0 44px;position:relative;overflow:hidden;background:linear-gradient(135deg,#001829 0%,#052c65 60%,#005baa 100%)}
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
    .all-weather-badge{display:inline-flex;align-items:center;gap:8px;background:#eaf4fb;border:1px solid #005baa;border-radius:6px;padding:7px 14px;font-size:.82rem;font-weight:700;color:#052c65;margin-bottom:16px}
    .img-placeholder { width: 100%; border-radius: 10px; background: linear-gradient(135deg, #dce8f0 0%, #b8d9ee 100%); border: none; display: flex; flex-direction: column; align-items: center; justify-content: center; min-height: 340px; color: #5a87a8; font-size: 0.88rem; gap: 10px; }
    .img-placeholder i { font-size: 2.5rem; color: #87b8d8;}
    .img-placeholder img { width: 100%; height: 100%; display: block;}

    /* Key spec highlight cards */
    .ks-card{background:#fff;border-radius:10px;box-shadow:0 3px 16px rgba(0,50,100,0.09);padding:28px 22px;height:100%;border-top:4px solid #005baa;text-align:center;transition:transform .22s,box-shadow .22s}
    .ks-card:hover{transform:translateY(-4px);box-shadow:0 10px 28px rgba(0,91,170,0.14)}
    .ks-card i{font-size:2.4rem;color:#005baa;margin-bottom:14px;display:block}
    .ks-card h5{font-size:.97rem;font-weight:700;color:#052c65;margin-bottom:6px}
    .ks-card .ks-value{font-size:1.6rem;font-weight:800;color:#005baa;line-height:1;margin-bottom:6px}
    .ks-card p{font-size:.83rem;color:#778;margin:0;line-height:1.5}

    /* Advantage cards */
    .adv-card{background:#fff;border-radius:10px;box-shadow:0 3px 16px rgba(0,50,100,0.09);padding:22px;height:100%;border-left:4px solid #087990;transition:transform .22s,box-shadow .22s}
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

    /* vs tipping bucket band */
    .vs-band{background:#f4f8fc;border-top:1px solid #dce8f0;border-bottom:1px solid #dce8f0;padding:48px 0}
    .vs-item{background:#fff;border-radius:10px;box-shadow:0 3px 16px rgba(0,50,100,0.09);padding:22px;height:100%;border-top:4px solid #005baa}
    .vs-item i{font-size:1.8rem;color:#005baa;margin-bottom:10px;display:block}
    .vs-item h5{font-size:.95rem;font-weight:700;color:#052c65;margin-bottom:6px}
    .vs-item p{font-size:.84rem;color:#556;margin:0;line-height:1.6}

    .cta-band{background:linear-gradient(135deg,#052c65 0%,#005baa 100%);padding:56px 0}
    .cta-band h2{color:#fff}.cta-band p{color:rgba(255,255,255,0.80)}
    .btn-cta-white{background:#fff;color:#052c65;font-weight:700;border:none;padding:12px 32px;border-radius:6px;transition:background .2s,color .2s;text-decoration:none;display:inline-block}
    .btn-cta-white:hover{background:#00c8ff;color:#fff}
    .btn-cta-outline{border:2px solid rgba(255,255,255,0.7);color:#fff;font-weight:600;background:transparent;padding:11px 30px;border-radius:6px;transition:all .2s;text-decoration:none;display:inline-block}
    .btn-cta-outline:hover{background:#fff;color:#052c65}
</style>

<!-- HERO -->
<section class="page-hero">
    <div class="container position-relative">
        <nav aria-label="breadcrumb" class="mb-3">
            <ol class="breadcrumb mb-0" style="background:transparent;padding:0;">
                <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                <li class="breadcrumb-item"><a href="instruments-and-sensors.php">Instruments &amp; Sensors</a></li>
                <li class="breadcrumb-item"><a href="info-electronics-systems-Featued-Products.php">Solutions by Application</a></li>
                <li class="breadcrumb-item active">t041-TPW</li>
            </ol>
        </nav>
        <div class="d-flex align-items-center gap-3 flex-wrap mb-3">
            <span class="partner-badge"><i class="bi bi-building"></i>Precipitation Gauge</span>
            <span class="all-weather-badge"><i class="bi bi-thermometer-snow"></i> Heated — All-Season Measurement</span>
        </div>
        <h1 class="mb-3">t041-TPW Weighing Rain &amp; Snow Gauge</h1>
        <p class="lead">A heated, vibration-compensated weighing precipitation gauge measuring all forms of solid and liquid precipitation — 1500 mm range, 0.001 mm resolution and ±0.1% accuracy for the most demanding hydrometeorological applications.</p>
    </div>
</section>


<!-- OVERVIEW -->
<section class="section bg-white">
    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-lg-6">
                <span class="sec-label">Overview</span>
                <h2>t041-TPW Weighing Rain &amp; Snow Gauge</h2>
                <div class="overview-highlight mb-4">
                    The t041-TPW is a <strong>heated, vibration-compensated weighing precipitation gauge</strong> designed to measure all forms of precipitation — rain, snow, sleet, hail and mixed events — with exceptional accuracy. Unlike tipping bucket gauges, the weighing principle captures every drop and snowflake, including solid and frozen precipitation, without evaporation loss, making it the reference instrument for mountain stations, cold-climate hydrology and national precipitation networks.
                </div>
                <h5 style="color:#052c65;font-weight:700;margin-bottom:12px;">Key Benefits</h5>
                <ul class="feature-list">
                    <li>Measures all precipitation types — rain, snow, sleet, hail and mixed</li>
                    <li>1500 mm capacity — suitable for high-precipitation mountain environments</li>
                    <li>0.001 mm resolution — the highest precision for climatological reference</li>
                    <li>±0.1% accuracy — meets WMO Class A precipitation measurement standards</li>
                    <li>Heated design prevents ice formation in the collector and mechanism</li>
                    <li>Vibration compensation eliminates wind-induced false readings</li>
                    <li>IP65 housing for long-term unattended deployment in extreme conditions</li>
                    <li>RS485 (Modbus), SDI-12 and pulse output interfaces</li>
                </ul>
            </div>
            <div class="col-lg-6">
                <!-- Replace with: <img src="/images/products/siap-t041-tpw-weighing-gauge.jpg" class="img-fluid rounded shadow-sm"> -->
                <div class="img-placeholder">
                   <div class="img-placeholder">
                 <img src="images/Siap-Micros/SIAP+MICROS-  t041-TPW.png" class="img-fluid rounded shadow-sm">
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
            <p class="text-muted" style="max-width:560px;margin:0 auto;">Four numbers that define why the t041-TPW is specified for reference-grade and challenging-climate precipitation monitoring.</p>
        </div>
        <div class="row g-4 justify-content-center">
            <div class="col-sm-6 col-lg-3">
                <div class="ks-card">
                    <i class="bi bi-rulers"></i>
                    <h5>Measurement Range</h5>
                    <div class="ks-value">1500 mm</div>
                    <p>Total accumulated precipitation capacity — covers even the highest annual rainfall and snowpack depths found in mountain and tropical environments.</p>
                </div>
            </div>
            <div class="col-sm-6 col-lg-3">
                <div class="ks-card">
                    <i class="bi bi-zoom-in"></i>
                    <h5>Resolution</h5>
                    <div class="ks-value">0.001 mm</div>
                    <p>Sub-millimetre resolution — capturing light drizzle, mist and trace precipitation events that tipping bucket gauges miss entirely.</p>
                </div>
            </div>
            <div class="col-sm-6 col-lg-3">
                <div class="ks-card">
                    <i class="bi bi-bullseye"></i>
                    <h5>Accuracy</h5>
                    <div class="ks-value">±0.1%</div>
                    <p>±0.1% of reading across the full measurement range — compliant with WMO standards for Class A precipitation measurement.</p>
                </div>
            </div>
            <div class="col-sm-6 col-lg-3">
                <div class="ks-card">
                    <i class="bi bi-thermometer-snow"></i>
                    <h5>Operating Temperature</h5>
                    <div class="ks-value">−40 to +70 °C</div>
                    <p>110°C operating range with integrated heating for cold-climate deployments — from arctic monitoring stations to hot desert environments.</p>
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
                    <div class="stat-number">1500 mm</div>
                    <div class="stat-label">Precipitation Capacity</div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="stat-item">
                    <div class="stat-number">0.001 mm</div>
                    <div class="stat-label">Resolution</div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="stat-item">
                    <div class="stat-number">120 mm/min</div>
                    <div class="stat-label">Max Intensity</div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="stat-item">
                    <div class="stat-number">All Types</div>
                    <div class="stat-label">Rain + Snow + Sleet + Hail</div>
                </div>
            </div>
        </div>
    </div>
</section>


<!-- FULL SPECS + INTERFACES -->
<section class="section bg-white">
    <div class="container">
        <div class="row g-5">
            <div class="col-lg-6">
                <span class="sec-label">Specifications</span>
                <h2>Full Technical Specifications</h2>
                <div style="border-radius:10px;overflow:hidden;box-shadow:0 3px 16px rgba(0,50,100,0.09);margin-top:20px;">
                    <table class="spec-table">
                        <thead><tr><th>Parameter</th><th>Value</th></tr></thead>
                        <tbody>
                            <tr><td>Measurement Principle</td><td>Weighing — load cell</td></tr>
                            <tr><td>Precipitation Types</td><td>Rain, snow, sleet, hail, mixed</td></tr>
                            <tr><td>Measurement Range</td><td>Up to 1500 mm</td></tr>
                            <tr><td>Max Intensity</td><td>Up to 120 mm/min</td></tr>
                            <tr><td>Resolution</td><td>0.001 mm</td></tr>
                            <tr><td>Accuracy</td><td>±0.1% of reading</td></tr>
                            <tr><td>Operating Temperature</td><td>−40 to +70 °C</td></tr>
                            <tr><td>Heating</td><td>Integrated — collector and mechanism</td></tr>
                            <tr><td>Vibration Compensation</td><td>Yes — wind-induced error suppressed</td></tr>
                            <tr><td>Output Interfaces</td><td>RS485 (Modbus RTU), SDI-12, Pulse</td></tr>
                            <tr><td>Housing Protection</td><td>IP65</td></tr>
                            <tr><td>Standards</td><td>WMO, ISO, CEI / IEC</td></tr>
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="col-lg-6">
                <span class="sec-label">Interfaces &amp; Connectivity</span>
                <h2>Integration-Ready Output</h2>
                <p class="text-muted mt-3 mb-4">The t041-TPW supports the three standard interfaces used across professional hydrometeorological networks — ensuring compatibility with SIAP+MICROS dataloggers, third-party systems and legacy infrastructure.</p>

                <div class="row g-3">
                    <div class="col-12">
                        <div class="adv-card">
                            <i class="bi bi-diagram-2"></i>
                            <h5>RS485 — Modbus RTU</h5>
                            <p>Industry-standard serial communication for connection to SIAP+MICROS dataloggers (including the e021 MegaSUM), SCADA systems and telemetry units. Supports multi-drop bus wiring for compact multi-sensor installations.</p>
                        </div>
                    </div>
                    <div class="col-12">
                        <div class="adv-card">
                            <i class="bi bi-broadcast-pin"></i>
                            <h5>SDI-12</h5>
                            <p>Universal environmental sensor protocol supported by the majority of hydrometeorological dataloggers. SDI-12 simplifies wiring and allows multiple sensors on a single bus alongside other meteorological instruments.</p>
                        </div>
                    </div>
                    <div class="col-12">
                        <div class="adv-card">
                            <i class="bi bi-lightning-charge"></i>
                            <h5>Pulse Output</h5>
                            <p>Classic reed switch or optocoupler pulse output for direct connection to legacy dataloggers and simple counting systems — maintaining backward compatibility with older station infrastructure.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>


<!-- WHY WEIGHING GAUGE -->
<section class="vs-band">
    <div class="container">
        <div class="text-center mb-5">
            <span class="sec-label">Technology</span>
            <h2>Why a Weighing Gauge?</h2>
            <p class="text-muted" style="max-width:580px;margin:0 auto;">The weighing principle offers fundamental measurement advantages over tipping bucket technology — especially for solid precipitation and high-accuracy climatological monitoring.</p>
        </div>
        <div class="row g-4 justify-content-center">
            <div class="col-sm-6 col-lg-3">
                <div class="vs-item">
                    <i class="bi bi-snow2"></i>
                    <h5>Solid Precipitation</h5>
                    <p>Snow, sleet and hail accumulate in the collector and are weighed continuously — no melting, no heating delay and no missed events during blizzards.</p>
                </div>
            </div>
            <div class="col-sm-6 col-lg-3">
                <div class="vs-item">
                    <i class="bi bi-cloud-drizzle"></i>
                    <h5>Trace &amp; Light Rain</h5>
                    <p>0.001 mm resolution captures trace precipitation and light drizzle that falls below the 0.2 mm tip threshold of standard tipping bucket gauges.</p>
                </div>
            </div>
            <div class="col-sm-6 col-lg-3">
                <div class="vs-item">
                    <i class="bi bi-graph-up"></i>
                    <h5>High Intensity Events</h5>
                    <p>Up to 120 mm/min intensity capacity — tipping bucket mechanisms undercount during extreme convective rainfall; the weighing method captures the full total without saturation.</p>
                </div>
            </div>
            <div class="col-sm-6 col-lg-3">
                <div class="vs-item">
                    <i class="bi bi-wind"></i>
                    <h5>Vibration Compensation</h5>
                    <p>Integrated vibration compensation eliminates false weight changes caused by wind gusts — a critical feature for exposed mountain station deployments.</p>
                </div>
            </div>
        </div>
    </div>
</section>


<!-- ADVANTAGES + APPLICATIONS -->
<section class="section bg-white">
    <div class="container">
        <div class="row g-5 align-items-start">
            <div class="col-lg-6">
                <span class="sec-label">Design Features</span>
                <h2>Built for Extreme Conditions</h2>
                <p class="text-muted mb-4">The t041-TPW is engineered for the most challenging precipitation monitoring environments — cold-climate mountain stations, remote unattended sites and national reference networks where data quality cannot be compromised.</p>
                <ul class="feature-list">
                    <li>Heated collector prevents ice bridging and snow adhesion</li>
                    <li>Heated mechanism protects the weighing cell in sub-zero conditions</li>
                    <li>IP65 weatherproof housing for long-term outdoor deployment</li>
                    <li>Vibration compensation algorithm filters wind-induced noise</li>
                    <li>Anti-evaporation oil layer option preserves accumulated water</li>
                    <li>Stainless steel and UV-stabilised components for longevity</li>
                    <li>No moving parts in the weighing mechanism — low maintenance</li>
                    <li>WMO, ISO and CEI/IEC standards compliant</li>
                </ul>
            </div>
            <div class="col-lg-6">
                <span class="sec-label">Applications</span>
                <h2>Where It&apos;s Used</h2>
                <p class="text-muted mb-4">The t041-TPW is the gauge of choice wherever tipping buckets fall short — in cold climates, reference networks and applications demanding the highest measurement accuracy.</p>
                <div class="mb-4">
                    <span class="app-chip"><i class="bi bi-mountain"></i> Alpine &amp; Mountain Stations</span>
                    <span class="app-chip"><i class="bi bi-snow2"></i> Cold-Climate Hydrology</span>
                    <span class="app-chip"><i class="bi bi-globe-americas"></i> National Reference Networks</span>
                    <span class="app-chip"><i class="bi bi-water"></i> Flood Forecasting Networks</span>
                    <span class="app-chip"><i class="bi bi-cloud-lightning-rain"></i> Severe Weather Monitoring</span>
                    <span class="app-chip"><i class="bi bi-tree"></i> Climate Research Stations</span>
                    <span class="app-chip"><i class="bi bi-flower1"></i> Agricultural Hydrology</span>
                    <span class="app-chip"><i class="bi bi-broadcast"></i> WMO OSCAR Network Sites</span>
                </div>

                <div class="card" style="border-left:5px solid #005baa;">
                    <div class="card-body" style="padding:22px;">
                        <h5 style="color:#052c65;margin-bottom:10px;"><i class="bi bi-diagram-3 me-2" style="color:#087990;"></i>Part of the SIAP+MICROS Family</h5>
                        <p class="text-muted mb-3" style="font-size:.9rem;">The t041-TPW integrates seamlessly with SIAP+MICROS dataloggers and telemetry systems — pair it with the e021 MegaSUM for full cellular, Wi-Fi or satellite telemetry, or with the DA18K for a compact solar-powered field station.</p>
                        <div class="d-flex gap-2 flex-wrap">
                            <a href="/siap-micros-e021-megasum.php" style="font-size:.82rem;font-weight:700;color:#005baa;text-decoration:none;background:#eaf4fb;padding:5px 12px;border-radius:6px;border:1.5px solid #b8d9ee;">e021 MegaSUM Logger</a>
                            <a href="/siap-da18k-datalogger.php" style="font-size:.82rem;font-weight:700;color:#005baa;text-decoration:none;background:#eaf4fb;padding:5px 12px;border-radius:6px;border:1.5px solid #b8d9ee;">DA18K Datalogger</a>
                            <a href="/siap-tbar-barometer.php" style="font-size:.82rem;font-weight:700;color:#005baa;text-decoration:none;background:#eaf4fb;padding:5px 12px;border-radius:6px;border:1.5px solid #b8d9ee;">TBAR Barometer</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>


<!-- RELATED SIAP PRODUCTS -->
<section class="section" style="background:#f4f8fc;">
    <div class="container">
        <div class="text-center mb-5">
            <span class="sec-label">Complete Your Station</span>
            <h2>More SIAP+MICROS Precipitation Sensors</h2>
            <p class="text-muted" style="max-width:540px;margin:0 auto;">The t041-TPW sits alongside the full SIAP+MICROS precipitation sensor range — choose the right gauge for your climate, accuracy requirement and budget.</p>
        </div>
        <div class="card-grid" style="grid-template-columns:repeat(auto-fit,minmax(240px,1fr));">
            <div class="card text-center" style="padding:28px;border-top:4px solid #ffc107;">
                <div class="card-icon"><i class="bi bi-cloud-rain-fill" style="font-size:40px;color:#856404;"></i></div>
                <h3 style="font-size:1rem;">TP200 Tipping Bucket Rain Gauge</h3>
                <p style="font-size:.85rem;">0.2 mm resolution tipping bucket — the cost-effective choice for liquid precipitation in temperate climates.</p>
                <a href="/siap-tp200-rain-gauge.php" class="link-info link-offset-2 link-underline-opacity-25 link-underline-opacity-100-hover" style="font-size:.85rem;">View Product</a>
            </div>
            <div class="card text-center" style="padding:28px;border-top:4px solid #ffc107;">
                <div class="card-icon"><i class="bi bi-snow2" style="font-size:40px;color:#856404;"></i></div>
                <h3 style="font-size:1rem;">t043 Extreme Climate Precipitation Sensor</h3>
                <p style="font-size:.85rem;">Precision snow and mixed precipitation sensor engineered for arctic and mountain environments.</p>
                <a href="/siap-t043-extreme-rain-sensor.php" class="link-info link-offset-2 link-underline-opacity-25 link-underline-opacity-100-hover" style="font-size:.85rem;">View Product</a>
            </div>
            <div class="card text-center" style="padding:28px;border-top:4px solid #ffc107;">
                <div class="card-icon"><i class="bi bi-speedometer2" style="font-size:40px;color:#856404;"></i></div>
                <h3 style="font-size:1rem;">TBAR Digital Barometer</h3>
                <p style="font-size:.85rem;">High-accuracy ±0.5 hPa barometer for professional meteorological stations.</p>
                <a href="/siap-tbar-barometer.php" class="link-info link-offset-2 link-underline-opacity-25 link-underline-opacity-100-hover" style="font-size:.85rem;">View Product</a>
            </div>
        </div>
    </div>
</section>


<!-- CTA -->
<section class="cta-band">
    <div class="container text-center">
        <h2 class="mb-3">Measure Every Drop — and Every Snowflake</h2>
        <p class="mb-4" style="max-width:520px;margin:0 auto 32px;">Contact IES to discuss the t041-TPW for your precipitation monitoring network, or to request a full technical datasheet and integration guide.</p>
        <div class="d-flex justify-content-center gap-3 flex-wrap">
            <a href="/info-electronics-systems-contact-us.php" class="btn-cta-white"><i class="bi bi-envelope me-2"></i>Request a Quote</a>
            <a href="/partner-siap.php" class="btn-cta-outline"><i class="bi bi-building me-2"></i>About SIAP+MICROS</a>
        </div>
    </div>
</section>

<?php include 'footer.php'; ?>
