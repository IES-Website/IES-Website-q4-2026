<?php include 'header.php'; ?>
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
<style>
    .page-hero{background:linear-gradient(135deg,#001829 0%,#0d3b1e 60%,#1a6b35 100%);padding:56px 0 44px;position:relative;overflow:hidden}
    .page-hero::after{content:'';position:absolute;right:-60px;top:-60px;width:340px;height:340px;border-radius:50%;border:55px solid rgba(26,107,53,0.12);pointer-events:none}
    .page-hero h1{color:#fff}.page-hero p.lead{color:rgba(255,255,255,0.80);max-width:660px}
    .breadcrumb-item a{color:#00c8ff;text-decoration:none}.breadcrumb-item.active{color:rgba(255,255,255,0.55)}
    .breadcrumb-item+.breadcrumb-item::before{color:rgba(255,255,255,0.35)}
    .sec-label{font-size:.72rem;font-weight:700;letter-spacing:3px;text-transform:uppercase;color:#087990;display:block;margin-bottom:6px}
    .overview-highlight{border-left:5px solid #1a6b35;background:#eafaf0;border-radius:0 8px 8px 0;padding:22px 26px;font-size:1rem;line-height:1.75;color:#222}
    .feature-list{list-style:none;padding:0;margin:0}
    .feature-list li{padding:9px 0 9px 30px;position:relative;font-size:.93rem;border-bottom:1px solid #edf3f8;color:#333}
    .feature-list li:last-child{border-bottom:none}
    .feature-list li::before{content:'\F26E';font-family:'Bootstrap Icons';position:absolute;left:0;top:9px;color:#1a6b35;font-size:1rem}
    .spec-table{width:100%;border-collapse:collapse;font-size:.9rem;border-radius:8px;overflow:hidden}
    .spec-table th{background:#0d3b1e;color:#fff;padding:11px 16px;text-align:left;font-weight:600}
    .spec-table td{padding:10px 16px;border-bottom:1px solid #dce8f0;color:#445}
    .spec-table tr:last-child td{border-bottom:none}
    .spec-table tr:nth-child(even) td{background:#f4f8fc}
    .partner-badge{display:inline-flex;align-items:center;gap:8px;background:#d4edda;border:1px solid #28a745;border-radius:6px;padding:7px 14px;font-size:.82rem;font-weight:700;color:#155724;margin-bottom:16px}
    .img-placeholder { width: 100%; border-radius: 10px; background: linear-gradient(135deg, #dce8f0 0%, #b8d9ee 100%); border: none; display: flex; flex-direction: column; align-items: center; justify-content: center; min-height: 340px; color: #5a87a8; font-size: 0.88rem; gap: 10px; }
    .img-placeholder i { font-size: 2.5rem; color: #87b8d8;}
    .img-placeholder img { width: 100%; height: 100%; display: block;}

    /* Parameter cards */
    .param-card{background:#fff;border-radius:10px;box-shadow:0 3px 16px rgba(0,50,100,0.09);padding:22px 20px;height:100%;border-top:4px solid #1a6b35;transition:transform 0.22s,box-shadow 0.22s}
    .param-card:hover{transform:translateY(-4px);box-shadow:0 10px 28px rgba(0,80,30,0.14)}
    .param-card .param-icon{font-size:2rem;color:#1a6b35;margin-bottom:10px;display:block}
    .param-card h5{font-size:.97rem;font-weight:700;color:#052c65;margin-bottom:4px}
    .param-card .param-range{font-size:.88rem;font-weight:700;color:#1a6b35;margin-bottom:4px}
    .param-card p{font-size:.83rem;color:#778;margin:0;line-height:1.5}

    /* App chips */
    .app-chip{display:inline-flex;align-items:center;gap:7px;background:#fff;border:1.5px solid #b2dfc8;border-radius:30px;padding:7px 15px;font-size:.84rem;font-weight:600;color:#052c65;margin:4px 3px;transition:all .2s}
    .app-chip:hover{background:#1a6b35;color:#fff;border-color:#1a6b35}
    .app-chip i{color:#1a6b35}
    .app-chip:hover i{color:#fff}

    /* Stats band */
    .stats-band{background:linear-gradient(135deg,#0d3b1e 0%,#1a6b35 100%);padding:44px 0}
    .stat-item{text-align:center;color:#fff}
    .stat-item .stat-number{font-size:2.4rem;font-weight:700;line-height:1;color:#fff}
    .stat-item .stat-label{font-size:.85rem;color:rgba(255,255,255,0.75);margin-top:6px}

    .cta-band{background:linear-gradient(135deg,#0d3b1e 0%,#1a6b35 100%);padding:56px 0}
    .cta-band h2{color:#fff}.cta-band p{color:rgba(255,255,255,0.80)}
    .btn-cta-white{background:#fff;color:#0d3b1e;font-weight:700;border:none;padding:12px 32px;border-radius:6px;transition:background .2s,color .2s;text-decoration:none;display:inline-block}
    .btn-cta-white:hover{background:#00c8ff;color:#fff}
    .btn-cta-outline{border:2px solid rgba(255,255,255,0.7);color:#fff;font-weight:600;background:transparent;padding:11px 30px;border-radius:6px;transition:all .2s;text-decoration:none;display:inline-block}
    .btn-cta-outline:hover{background:#fff;color:#0d3b1e}
</style>

<section class="page-hero">
    <div class="container position-relative">
        <nav aria-label="breadcrumb" class="mb-3">
            <ol class="breadcrumb mb-0" style="background:transparent;padding:0;">
                <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                <li class="breadcrumb-item"><a href="instruments-and-sensors.php">Instruments &amp; Sensors</a></li>
                <li class="breadcrumb-item"><a href="info-electronics-systems-Featued-Products.php">Solutions by Application</a></li>
                <li class="breadcrumb-item active">WS600</li>
            </ol>
        </nav>
        <span class="partner-badge"><i class="bi bi-building"></i> Lufft</span>
        <h1 class="mb-3">WS600 Compact Weather Sensor</h1>
        <p class="lead">Six parameters in one compact, maintenance-free housing — temperature, humidity, pressure, wind speed, wind direction and precipitation intensity for professional meteorological and infrastructure monitoring.</p>
    </div>
</section>

<!-- OVERVIEW -->
<section class="section bg-white">
    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-lg-6">
                <span class="sec-label">Overview</span>
                <h2>WS600 Compact Weather Sensor</h2>
                <div class="overview-highlight mb-4">
                    The WS600 is a <strong>professional all-in-one compact weather sensor</strong> that delivers six critical meteorological parameters from a single, maintenance-free unit. Using ultrasonic wind measurement and optical precipitation detection — both with no moving parts — the WS600 is built for long-term unattended deployment in demanding environments from alpine stations to urban infrastructure.
                </div>
                <h5 style="color:#052c65;font-weight:700;margin-bottom:12px;">Key Benefits</h5>
                <ul class="feature-list">
                    <li>Six parameters in one unit — reduces wiring, footprint and maintenance</li>
                    <li>No moving parts — ultrasonic wind and optical precipitation technology</li>
                    <li>Wide operating temperature range of -50 to +60°C</li>
                    <li>High wind speed capability up to 75 m/s</li>
                    <li>UMB interface for seamless integration into Lufft sensor networks</li>
                    <li>Compact, low-profile design ideal for space-constrained deployments</li>
                </ul>
            </div>
            <div class="col-lg-6">
               
                <div class="img-placeholder">
                  <div class="img-placeholder">
                     <img src=" images/Lufft/Lufft-WS600.png " class="img-fluid rounded shadow-sm">
                 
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
            <h2>Six Parameters — One Sensor</h2>
            <p class="text-muted" style="max-width:560px;margin:0 auto;">The WS600 replaces an array of individual sensors with a single compact unit, covering every core meteorological variable needed for professional monitoring.</p>
        </div>
        <div class="card-grid">

            <div class="param-card">
                <i class="bi bi-thermometer-half param-icon"></i>
                <h5>Air Temperature</h5>
                <div class="param-range">−50 to +60 °C</div>
                <p>Wide-range precision thermometry for all climatic zones from arctic to tropical environments.</p>
            </div>

            <div class="param-card">
                <i class="bi bi-droplet-half param-icon"></i>
                <h5>Relative Humidity</h5>
                <div class="param-range">0 – 100 % RH</div>
                <p>Full-range capacitive humidity measurement for dew point calculation and condensation monitoring.</p>
            </div>

            <div class="param-card">
                <i class="bi bi-speedometer2 param-icon"></i>
                <h5>Air Pressure</h5>
                <div class="param-range">300 – 1200 hPa</div>
                <p>Barometric pressure measurement covering sea level to high-altitude mountain station deployments.</p>
            </div>

            <div class="param-card">
                <i class="bi bi-wind param-icon"></i>
                <h5>Wind Speed</h5>
                <div class="param-range">0 – 75 m/s</div>
                <p>Ultrasonic anemometry — no moving parts, no stall speed and reliable measurement in gusts up to 75 m/s.</p>
            </div>

            <div class="param-card">
                <i class="bi bi-compass param-icon"></i>
                <h5>Wind Direction</h5>
                <div class="param-range">0 – 359.9°</div>
                <p>Full 360° directional measurement with no mechanical components to wear or require recalibration.</p>
            </div>

            <div class="param-card">
                <i class="bi bi-cloud-rain param-icon"></i>
                <h5>Precipitation Intensity</h5>
                <div class="param-range">~0.5 – 200 mm/h</div>
                <p>Optical precipitation detection providing real-time rainfall intensity without tipping bucket mechanisms.</p>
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
                    <div class="stat-label">Parameters in One Unit</div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="stat-item">
                    <div class="stat-number">75 m/s</div>
                    <div class="stat-label">Max Wind Speed</div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="stat-item">
                    <div class="stat-number">110°</div>
                    <div class="stat-label">Operating Temperature Range (°C)</div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="stat-item">
                    <div class="stat-number">Zero</div>
                    <div class="stat-label">Moving Parts</div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- SPECS + APPLICATIONS -->
<section class="section bg-white">
    <div class="container">
        <div class="row g-5">
            <div class="col-lg-6">
                <span class="sec-label">Specifications</span>
                <h2>Full Specification Table</h2>
                <div style="border-radius:10px;overflow:hidden;box-shadow:0 3px 16px rgba(0,50,100,0.09);margin-top:20px;">
                    <table class="spec-table">
                        <thead><tr><th>Parameter</th><th>Range</th></tr></thead>
                        <tbody>
                            <tr><td>Air Temperature</td><td>−50 to +60 °C</td></tr>
                            <tr><td>Relative Humidity</td><td>0 – 100 % RH</td></tr>
                            <tr><td>Air Pressure</td><td>300 – 1200 hPa</td></tr>
                            <tr><td>Wind Speed</td><td>0 – 75 m/s</td></tr>
                            <tr><td>Wind Direction</td><td>0 – 359.9°</td></tr>
                            <tr><td>Precipitation Intensity</td><td>~0.5 – 200 mm/h</td></tr>
                            <tr><td>Wind Technology</td><td>Ultrasonic — no moving parts</td></tr>
                            <tr><td>Precip. Technology</td><td>Optical detection</td></tr>
                            <tr><td>Interface</td><td>UMB (Universal Measurement Bus)</td></tr>
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="col-lg-6">
                <span class="sec-label">Applications</span>
                <h2>Where the WS600 Is Used</h2>
                <p class="text-muted mt-3 mb-4">The WS600's six-in-one design and no-moving-parts construction make it the go-to compact sensor across a wide range of monitoring applications.</p>
                <div class="mb-4">
                    <span class="app-chip"><i class="bi bi-sign-turn-right"></i> Railways</span>
                    <span class="app-chip"><i class="bi bi-buildings"></i> Smart Cities</span>
                    <span class="app-chip"><i class="bi bi-sign-turn-right"></i> Road &amp; RWIS Networks</span>
                    <span class="app-chip"><i class="bi bi-airplane"></i> Aviation AWOS</span>
                    <span class="app-chip"><i class="bi bi-lightning-charge"></i> Renewable Energy Sites</span>
                    <span class="app-chip"><i class="bi bi-mountain"></i> Alpine Stations</span>
                    <span class="app-chip"><i class="bi bi-anchor"></i> Ports &amp; Maritime</span>
                    <span class="app-chip"><i class="bi bi-broadcast"></i> Automatic Weather Stations</span>
                    <span class="app-chip"><i class="bi bi-cpu"></i> IoT &amp; Automation</span>
                </div>

                <div class="card" style="border-left:5px solid #1a6b35;">
                    <div class="card-body" style="padding:22px;">
                        <h5 style="color:#052c65;margin-bottom:12px;"><i class="bi bi-plug me-2" style="color:#1a6b35;"></i>UMB &amp; System Integration</h5>
                        <p class="text-muted mb-3" style="font-size:.9rem;">
                            The WS600 uses Lufft's Universal Measurement Bus (UMB) — the same standardized interface across the full Lufft sensor family. It pairs directly with the VS2k visibility sensor, NIRS31-UMB road condition sensor and third-party RWIS controllers, making multi-sensor site wiring straightforward.
                        </p>
                        <ul class="feature-list" style="font-size:.88rem;">
                            <li>Compatible with Lufft VS2k visibility sensor via shared UMB bus</li>
                            <li>Pairs with NIRS31-UMB road condition sensor for complete RWIS</li>
                            <li>Modbus, SDI-12 and analogue outputs available</li>
                            <li>Data feeds directly into geospatial display</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- RELATED PRODUCTS -->
<section class="section" style="background:#f4f8fc;">
    <div class="container">
        <div class="text-center mb-5">
            <span class="sec-label">Complete Your Station</span>
            <h2>Pair the WS600 with Other Lufft Sensors</h2>
            <p class="text-muted" style="max-width:560px;margin:0 auto;">Extend your monitoring capability by combining the WS600 with other Lufft instruments on a single UMB bus for a complete station in a minimal footprint.</p>
        </div>
        <div class="card-grid" style="grid-template-columns: repeat(auto-fit, minmax(240px,1fr));">
            <div class="card text-center" style="padding:28px; border-top:4px solid #1a6b35;">
                <div class="card-icon"><i class="bi bi-eye-fill" style="font-size:40px;color:#1a6b35;"></i></div>
                <h3 style="font-size:1rem;">VS2k Visibility Sensor</h3>
                <p style="font-size:.85rem;">Add forward-scatter visibility and present weather detection to your WS600 station.</p>
                <a href="/lufft-vs2k.php" class="link-info link-offset-2 link-underline-opacity-25 link-underline-opacity-100-hover" style="font-size:.85rem;">View Product</a>
            </div>
            <div class="card text-center" style="padding:28px; border-top:4px solid #1a6b35;">
                <div class="card-icon"><i class="bi bi-thermometer-snow" style="font-size:40px;color:#1a6b35;"></i></div>
                <h3 style="font-size:1rem;">NIRS31-UMB Road Sensor</h3>
                <p style="font-size:.85rem;">Add non-intrusive NIR road surface condition detection for RWIS deployments.</p>
                <a href="/lufft-nirs31-umb.php" class="link-info link-offset-2 link-underline-opacity-25 link-underline-opacity-100-hover" style="font-size:.85rem;">View Product</a>
            </div>
            <div class="card text-center" style="padding:28px; border-top:4px solid #1a6b35;">
                <div class="card-icon"><i class="bi bi-cloud-fill" style="font-size:40px;color:#1a6b35;"></i></div>
                <h3 style="font-size:1rem;">CHM Ceilometer</h3>
                <p style="font-size:.85rem;">Add LIDAR-based cloud height and aerosol profiling for aviation weather stations.</p>
                <a href="/lufft-chm-ceilometer.php" class="link-info link-offset-2 link-underline-opacity-25 link-underline-opacity-100-hover" style="font-size:.85rem;">View Product</a>
            </div>
        </div>
    </div>
</section>

<section class="cta-band">
    <div class="container text-center">
        <h2 class="mb-3">Simplify Your Weather Station with the WS600</h2>
        <p class="mb-4" style="max-width:520px;margin:0 auto 32px;">Contact us to discuss the WS600 for your AWS, RWIS or infrastructure monitoring project, or to request a full technical datasheet.</p>
        <div class="d-flex justify-content-center gap-3 flex-wrap">
            <a href="/info-electronics-systems-contact-us.php" class="btn-cta-white"><i class="bi bi-envelope me-2"></i>Request a Quote</a>
            <a href="/partner-lufft.php" class="btn-cta-outline"><i class="bi bi-building me-2"></i>About Lufft</a>
        </div>
    </div>
</section>

<?php include 'footer.php'; ?>
