<?php include 'header.php'; ?>
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
<style>
    .page-hero{background:linear-gradient(135deg,#1a0f00 0%,#5a3000 60%,#d97706 100%);padding:56px 0 44px;position:relative;overflow:hidden}
    .page-hero::after{content:'';position:absolute;right:-60px;top:-60px;width:340px;height:340px;border-radius:50%;pointer-events:none;border:55px solid rgba(255,255,255,0.07)}
    .page-hero h1{color:#fff}.page-hero p.lead{color:rgba(255,255,255,0.80);max-width:660px}
    .breadcrumb-item a{color:#00c8ff;text-decoration:none}.breadcrumb-item.active{color:rgba(255,255,255,0.55)}
    .breadcrumb-item+.breadcrumb-item::before{color:rgba(255,255,255,0.35)}
    .sec-label{font-size:.72rem;font-weight:700;letter-spacing:3px;text-transform:uppercase;color:#087990;display:block;margin-bottom:6px}
    .overview-highlight{border-left:5px solid #d97706;background:#fff8e1;border-radius:0 8px 8px 0;padding:22px 26px;font-size:1rem;line-height:1.75;color:#222}
    .feature-list{list-style:none;padding:0;margin:0}
    .feature-list li{padding:9px 0 9px 30px;position:relative;font-size:.93rem;border-bottom:1px solid #edf3f8;color:#333}
    .feature-list li:last-child{border-bottom:none}
    .feature-list li::before{content:'\F26E';font-family:'Bootstrap Icons';position:absolute;left:0;top:9px;color:#d97706;font-size:1rem}
    .spec-table{width:100%;border-collapse:collapse;font-size:.9rem;border-radius:8px;overflow:hidden}
    .spec-table th{background:#5a3000;color:#fff;padding:11px 16px;text-align:left;font-weight:600}
    .spec-table td{padding:10px 16px;border-bottom:1px solid #dce8f0;color:#445}
    .spec-table tr:last-child td{border-bottom:none}
    .spec-table tr:nth-child(even) td{background:#f4f8fc}
    .partner-badge{display:inline-flex;align-items:center;gap:8px;background:#fff8e1;border:1px solid #d97706;border-radius:6px;padding:7px 14px;font-size:.82rem;font-weight:700;color:#7a4000;margin-bottom:16px}
    .img-placeholder{width:100%;border-radius:10px;background:linear-gradient(135deg,#dce8f0 0%,#b8d9ee 100%);border:2px dashed #87b8d8;display:flex;flex-direction:column;align-items:center;justify-content:center;min-height:340px;color:#5a87a8;font-size:.88rem;gap:10px}
    .img-placeholder i{font-size:2.5rem;color:#87b8d8}

    /* ISO badge */
    .iso-badge{display:inline-flex;align-items:center;gap:8px;background:#fff8e1;border:1.5px solid #d97706;border-radius:6px;padding:8px 16px;font-size:.82rem;font-weight:700;color:#7a4000;margin-top:12px}

    /* Application chips */
    .app-chip{display:inline-flex;align-items:center;gap:7px;background:#fff;border:1.5px solid #f0d99a;border-radius:30px;padding:7px 15px;font-size:.84rem;font-weight:600;color:#052c65;margin:4px 3px;transition:all .2s}
    .app-chip:hover{background:#d97706;color:#fff;border-color:#d97706}
    .app-chip i{color:#d97706}
    .app-chip:hover i{color:#fff}

    /* Stats band */
    .stats-band{background:linear-gradient(135deg,#5a3000 0%,#d97706 100%);padding:44px 0}
    .stat-item{text-align:center;color:#fff}
    .stat-item .stat-number{font-size:2.4rem;font-weight:700;line-height:1;color:#fff}
    .stat-item .stat-label{font-size:.85rem;color:rgba(255,255,255,0.75);margin-top:6px}

    .cta-band{background:linear-gradient(135deg,#5a3000 0%,#d97706 100%);padding:56px 0}
    .cta-band h2{color:#fff}.cta-band p{color:rgba(255,255,255,0.80)}
    .btn-cta-white{background:#fff;color:#5a3000;font-weight:700;border:none;padding:12px 32px;border-radius:6px;transition:background .2s,color .2s;text-decoration:none;display:inline-block}
    .btn-cta-white:hover{background:#00c8ff;color:#fff}
    .btn-cta-outline{border:2px solid rgba(255,255,255,0.7);color:#fff;font-weight:600;background:transparent;padding:11px 30px;border-radius:6px;transition:all .2s;text-decoration:none;display:inline-block}
    .btn-cta-outline:hover{background:#fff;color:#5a3000}
</style>

<section class="page-hero">
    <div class="container position-relative">
        <nav aria-label="breadcrumb" class="mb-3">
            <ol class="breadcrumb mb-0" style="background:transparent;padding:0;">
                <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                <li class="breadcrumb-item"><a href="instruments-and-sensors.php">Instruments &amp; Sensors</a></li>
                <li class="breadcrumb-item"><a href="info-electronics-systems-Featued-Products.php">Solutions by Application</a></li>
                <li class="breadcrumb-item active">MS-57</li>
            </ol>
        </nav>
        <span class="partner-badge"><i class="bi bi-building"></i> EKO Instruments</span>
        <h1 class="mb-3">MS-57 Pyrheliometer</h1>
        <p class="lead">Secondary standard pyrheliometer for direct normal irradiance (DNI) measurement — NMI-traceable calibration, sub-second response time and 200–4000 nm spectral range for the most demanding solar research and energy applications.</p>
    </div>
</section>

<!-- OVERVIEW -->
<section class="section bg-white">
    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-lg-6">
                <span class="sec-label">Overview</span>
                <h2>MS-57 Pyrheliometer</h2>
                <div class="overview-highlight mb-4">
                    The MS-57 is EKO Instruments' <strong>secondary standard pyrheliometer for direct normal irradiance (DNI) measurement</strong>. With a spectral range of 200–4000 nm, individually calibrated responsivity traceable to National Metrology Institutes (NMI) and a response time of under one second, it sets the benchmark for precision DNI measurement in solar energy, climate research and calibration reference networks.
                </div>
                <h5 style="color:#052c65;font-weight:700;margin-bottom:12px;">Key Benefits</h5>
                <ul class="feature-list">
                    <li>NMI-traceable individual calibration for maximum measurement confidence</li>
                    <li>Ultra-fast response time — less than 1 second for dynamic tracking applications</li>
                    <li>Broad spectral range (200–4000 nm) capturing the full solar spectrum</li>
                    <li>Designed for long-term unattended solar tracker deployment</li>
                    <li>Thermopile detector with high sensitivity and low zero offset</li>
                    <li>Compatible with EKO STR-series two-axis solar trackers</li>
                </ul>
                <span class="iso-badge"><i class="bi bi-patch-check-fill"></i> WMO Secondary Standard Class — ISO 9060</span>
            </div>
            <div class="col-lg-6">
                <!-- Replace with: <img src="/images/products/eko-ms57-pyrheliometer.jpg" class="img-fluid rounded shadow-sm"> -->
                <div class="img-placeholder">
                    <i class="bi bi-image"></i>
                    <span>Insert product image here</span>
                    <small>Replace with: &lt;img src="/images/products/eko-ms57-pyrheliometer.jpg"&gt;</small>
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
                    <div class="stat-number">200–4000</div>
                    <div class="stat-label">Spectral Range (nm)</div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="stat-item">
                    <div class="stat-number">&lt; 1 s</div>
                    <div class="stat-label">Response Time</div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="stat-item">
                    <div class="stat-number">NMI</div>
                    <div class="stat-label">Traceable Calibration</div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="stat-item">
                    <div class="stat-number">ISO</div>
                    <div class="stat-label">9060 Secondary Standard</div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- SPECIFICATIONS -->
<section class="section" style="background:#f4f8fc;">
    <div class="container">
        <div class="row g-5">
            <div class="col-lg-6">
                <span class="sec-label">Specifications</span>
                <h2>Primary Specifications</h2>
                <div style="border-radius:10px;overflow:hidden;box-shadow:0 3px 16px rgba(0,50,100,0.09);margin-top:20px;">
                    <table class="spec-table">
                        <thead><tr><th>Parameter</th><th>Value</th></tr></thead>
                        <tbody>
                            <tr><td>Spectral Range</td><td>200–4000 nm</td></tr>
                            <tr><td>Responsivity</td><td>Individually calibrated (NMI-traceable)</td></tr>
                            <tr><td>Response Time</td><td>&lt; 1 s</td></tr>
                            <tr><td>Classification</td><td>ISO 9060 Secondary Standard</td></tr>
                            <tr><td>Detector</td><td>Thermopile</td></tr>
                            <tr><td>Measurement</td><td>Direct Normal Irradiance (DNI)</td></tr>
                            <tr><td>Mounting</td><td>Solar tracker (2-axis) required</td></tr>
                            <tr><td>Calibration</td><td>Individual — NMI-traceable certificate supplied</td></tr>
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="col-lg-6">
                <span class="sec-label">What is DNI?</span>
                <h2>Direct Normal Irradiance Explained</h2>
                <p class="text-muted mt-3">
                    Direct Normal Irradiance (DNI) is the component of solar radiation received from the direct beam of the sun, measured on a surface perpendicular to the sun's rays. It is the critical parameter for:
                </p>
                <ul class="feature-list mt-3">
                    <li>Concentrated Solar Power (CSP) plant design and performance</li>
                    <li>Separation of GHI into direct and diffuse components</li>
                    <li>Solar resource assessment for high-value energy projects</li>
                    <li>Climate monitoring and aerosol optical depth studies</li>
                    <li>WMO Baseline Surface Radiation Network (BSRN) stations</li>
                </ul>
                <div class="card mt-4" style="border-left:5px solid #d97706;">
                    <div class="card-body" style="padding:20px;">
                        <h6 style="color:#052c65;margin-bottom:8px;"><i class="bi bi-info-circle me-2" style="color:#d97706;"></i>Tracker Required</h6>
                        <p class="text-muted mb-0" style="font-size:.88rem;">
                            A pyrheliometer must be continuously pointed at the centre of the solar disc to measure DNI accurately. The MS-57 is designed for use with EKO's <a href="/eko-str21g-solar-tracker.php" style="color:#d97706;">STR-21G two-axis solar tracker</a> or equivalent precision tracking systems.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- FEATURES AND APPLICATIONS -->
<section class="section bg-white">
    <div class="container">
        <div class="row align-items-start g-5">
            <div class="col-lg-6">
                <span class="sec-label">Features</span>
                <h2>Full Feature Set</h2>
                <ul class="feature-list mt-3">
                    <li>Full solar spectrum coverage — 200 to 4000 nm spectral range</li>
                    <li>Individual NMI-traceable calibration certificate supplied with each unit</li>
                    <li>Sub-second response time supports dynamic solar tracking applications</li>
                    <li>High sensitivity thermopile detector with low zero offset</li>
                    <li>Precision collimator tube with correct 5° opening half-angle (WMO standard)</li>
                    <li>Desiccant cartridge protects detector from humidity ingress</li>
                    <li>Analogue millivolt output compatible with standard dataloggers</li>
                    <li>Robust stainless steel and anodized aluminium construction</li>
                    <li>Designed for continuous outdoor deployment with minimal maintenance</li>
                    <li>Recalibration service available through EKO calibration laboratory</li>
                </ul>
            </div>
            <div class="col-lg-6">
                <span class="sec-label">Applications</span>
                <h2>Where the MS-57 Is Used</h2>
                <p class="text-muted mb-4">The MS-57 is the instrument of choice wherever the highest DNI measurement accuracy is required.</p>
                <div class="mb-4">
                    <span class="app-chip"><i class="bi bi-lightning-charge"></i> Concentrated Solar Power (CSP)</span>
                    <span class="app-chip"><i class="bi bi-sun"></i> Solar Resource Assessment</span>
                    <span class="app-chip"><i class="bi bi-flask"></i> Climate Research Stations</span>
                    <span class="app-chip"><i class="bi bi-globe-americas"></i> BSRN / Reference Networks</span>
                    <span class="app-chip"><i class="bi bi-rulers"></i> Instrument Calibration Facilities</span>
                    <span class="app-chip"><i class="bi bi-graph-up"></i> PV Performance Modelling</span>
                </div>

                <div class="card" style="border-left:5px solid #d97706;">
                    <div class="card-body" style="padding:22px;">
                        <h5 style="color:#052c65;margin-bottom:12px;"><i class="bi bi-award-fill me-2" style="color:#d97706;"></i>Part of a Complete Solar Measurement System</h5>
                        <p class="text-muted mb-3" style="font-size:.9rem;">
                            Combine the MS-57 with the EKO MS-80 pyranometer and STR-21G solar tracker to build a full GHI / DNI / DHI measurement station — providing all three irradiance components needed for comprehensive solar resource characterization.
                        </p>
                        <div class="d-flex gap-2 flex-wrap">
                            <a href="/eko-ms80-pyranometer.php" style="font-size:.82rem;font-weight:700;color:#d97706;text-decoration:none;background:#fff8e1;padding:5px 12px;border-radius:6px;border:1.5px solid #f0d99a;">MS-80 Pyranometer</a>
                            <a href="/eko-str21g-solar-tracker.php" style="font-size:.82rem;font-weight:700;color:#d97706;text-decoration:none;background:#fff8e1;padding:5px 12px;border-radius:6px;border:1.5px solid #f0d99a;">STR-21G Solar Tracker</a>
                            <a href="/eko-ms60-pyranometer.php" style="font-size:.82rem;font-weight:700;color:#d97706;text-decoration:none;background:#fff8e1;padding:5px 12px;border-radius:6px;border:1.5px solid #f0d99a;">MS-60 Pyranometer</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="cta-band">
    <div class="container text-center">
        <h2 class="mb-3">Measure Direct Normal Irradiance with Confidence</h2>
        <p class="mb-4" style="max-width:520px;margin:0 auto 32px;">Contact us to request a quote, discuss NMI-traceable calibration requirements, or explore how the MS-57 fits into your solar monitoring station.</p>
        <div class="d-flex justify-content-center gap-3 flex-wrap">
            <a href="/info-electronics-systems-contact-us.php" class="btn-cta-white"><i class="bi bi-envelope me-2"></i>Request a Quote</a>
            <a href="/partner-eko.php" class="btn-cta-outline"><i class="bi bi-building me-2"></i>About EKO Instruments</a>
        </div>
    </div>
</section>

<?php include 'footer.php'; ?>
