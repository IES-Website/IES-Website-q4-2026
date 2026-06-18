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
    /* Visibility range indicator */
    .range-bar{background:#eafaf0;border-radius:10px;padding:20px 24px;border:1px solid #b2dfc8;margin-top:16px}
    .range-bar .range-label{font-size:.78rem;font-weight:700;color:#0a4020;text-transform:uppercase;letter-spacing:1.5px;margin-bottom:10px;display:block}
    .range-track{height:10px;background:linear-gradient(to right,#d4edda,#1a6b35);border-radius:5px;position:relative}
    .range-track::after{content:'2 km';position:absolute;right:0;top:14px;font-size:.78rem;font-weight:700;color:#0a4020}
    .range-track::before{content:'0 m';position:absolute;left:0;top:14px;font-size:.78rem;font-weight:700;color:#0a4020}
    .app-chip{display:inline-flex;align-items:center;gap:7px;background:#fff;border:1.5px solid #b2dfc8;border-radius:30px;padding:7px 15px;font-size:.84rem;font-weight:600;color:#052c65;margin:4px 3px;transition:all .2s}
    .app-chip:hover{background:#1a6b35;color:#fff;border-color:#1a6b35}
    .app-chip i{color:#1a6b35}
    .app-chip:hover i{color:#fff}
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
                <li class="breadcrumb-item active">VS2k</li>
            </ol>
        </nav>
        <span class="partner-badge"><i class="bi bi-building"></i> Visibility Sensor</span>
        <h1 class="mb-3">VS2k Visibility Sensor</h1>
        <p class="lead">Compact, forward-scatter visibility measurement up to 2 km — reliable present weather detection for road and rail safety and meteorological observation networks.</p>
    </div>
</section>

<section class="section bg-white">
    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-lg-6">
                <span class="sec-label">Overview</span>
                <h2>VS2k Visibility Sensor</h2>
                <div class="overview-highlight mb-4">
                    The VS2k is a <strong>compact forward-scatter visibility and present weather sensor</strong> designed for continuous, unattended operation in demanding outdoor environments. Measuring meteorological optical range (MOR) up to 2 km with ±10% accuracy, it delivers the reliable visibility data that aviation, transportation and meteorological networks depend on.
                </div>
                <h5 style="color:#052c65;font-weight:700;margin-bottom:12px;">Key Benefits</h5>
                <ul class="feature-list">
                    <li>Compact design — easy to integrate into existing AWS installations</li>
                    <li>Forward-scatter optical technology for accurate MOR measurement</li>
                    <li>Detects precipitation type — rain, drizzle, snow and fog</li>
                    <li>UMB interface for direct integration with Lufft sensor networks</li>
                    <li>Heated optics for reliable measurement in icing conditions</li>
                    <li>Low maintenance — no moving parts and self-cleaning optics</li>
                </ul>
                <div class="range-bar mt-4">
                    <span class="range-label">Visibility Measurement Range</span>
                    <div class="range-track"></div>
                    <p class="mt-4 mb-0" style="font-size:.82rem;color:#556;">Measures meteorological optical range (MOR) from near-zero up to 2,000 m with ±10% accuracy across the full range.</p>
                </div>
            </div>
            <div class="col-lg-6">
                <!-- Replace with: <img src="/images/products/lufft-vs2k.jpg" class="img-fluid rounded shadow-sm"> -->
                <div class="img-placeholder">
                 <div class="img-placeholder">
                 <img src=" images/Lufft/Lufft-VS2k.png" class="img-fluid rounded shadow-sm">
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
                <div style="border-radius:10px;overflow:hidden;box-shadow:0 3px 16px rgba(0,50,100,0.09);margin-top:20px;">
                    <table class="spec-table">
                        <thead><tr><th>Parameter</th><th>Value</th></tr></thead>
                        <tbody>
                            <tr><td>Measurement Principle</td><td>Forward scatter optical</td></tr>
                            <tr><td>Visibility Range</td><td>0–2,000 m (MOR)</td></tr>
                            <tr><td>Accuracy</td><td>±10% at &lt;10,000 m</td></tr>
                            <tr><td>Present Weather</td><td>Rain, drizzle, snow, fog, haze</td></tr>
                            <tr><td>Interface</td><td>UMB (Universal Measurement Bus)</td></tr>
                            <tr><td>Heating</td><td>Optical head heated — icing protection</td></tr>
                            <tr><td>Operating Temperature</td><td>-40 to +60°C</td></tr>
                            <tr><td>Protection</td><td>IP66</td></tr>
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="col-lg-6">
                <span class="sec-label">Present Weather Detection</span>
                <h2>What the VS2k Detects</h2>
                <p class="text-muted mt-3 mb-4">Beyond a simple visibility number, the VS2k classifies current precipitation type — providing the present weather codes required for METAR reporting and automated alerting.</p>
                <div>
                    <span class="app-chip"><i class="bi bi-cloud-fog2"></i> Fog</span>
                    <span class="app-chip"><i class="bi bi-cloud-haze2"></i> Haze / Mist</span>
                    <span class="app-chip"><i class="bi bi-cloud-drizzle"></i> Drizzle</span>
                    <span class="app-chip"><i class="bi bi-cloud-rain"></i> Rain</span>
                    <span class="app-chip"><i class="bi bi-cloud-snow"></i> Snow</span>
                    <span class="app-chip"><i class="bi bi-wind"></i> Blowing Snow</span>
                    <span class="app-chip"><i class="bi bi-eye-slash"></i> Reduced Visibility</span>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="section bg-white">
    <div class="container">
        <div class="text-center mb-5">
            <span class="sec-label">Applications</span>
            <h2>Where the VS2k Is Used</h2>
        </div>
        <div class="card-grid">
            <div class="card">
                <div class="card-icon"><i class="bi bi-airplane" style="font-size:45px;color:#1a6b35;"></i></div>
                <h3>Aviation AWOS</h3>
                <p>Integrates into Automated Weather Observation Systems at airports and aerodromes to provide continuous visibility and present weather data for METAR generation and flight safety.</p>
            </div>
            <div class="card">
                <div class="card-icon"><i class="bi bi-sign-turn-right" style="font-size:45px;color:#1a6b35;"></i></div>
                <h3>Road Weather &amp; RWIS</h3>
                <p>Deployed at fixed road weather stations to detect reduced visibility events — fog, heavy precipitation and blowing snow — enabling highway variable message sign control and maintenance alerts.</p>
            </div>
            <div class="card">
                <div class="card-icon"><i class="bi bi-broadcast" style="font-size:45px;color:#1a6b35;"></i></div>
                <h3>Meteorological Networks</h3>
                <p>Compact form factor and UMB interface make the VS2k easy to add to existing AWS installations, providing the visibility and present weather parameters required for WMO observation standards.</p>
            </div>
             <div class="card-icon"><i class="bi bi-airplane" style="font-size:45px;color:#1a6b35;"></i></div>
                <h3>Marine</h3>
                <p>Integrates into Weather Station Systems to provide continuous visibility and present weather data for marine safety.</p>
            </div>
        </div>

        <div class="row g-4 mt-2">
            <div class="col-lg-6">
                <div class="card" style="border-left:5px solid #1a6b35;">
                    <div class="card-body" style="padding:24px;">
                        <h5 style="color:#052c65;margin-bottom:14px;"><i class="bi bi-plug me-2" style="color:#1a6b35;"></i>UMB System Integration</h5>
                        <p class="text-muted mb-3" style="font-size:.9rem;">
                            The VS2k connects via Lufft's Universal Measurement Bus (UMB) — the same interface used across the Lufft WS800 compact weather sensor family. Multiple Lufft sensors can share a single UMB bus, simplifying wiring at AWS sites.
                        </p>
                        <ul class="feature-list" style="font-size:.88rem;">
                            <li>Pairs directly with Lufft WS800 and WS600 compact sensors</li>
                            <li>Compatible with standard RWIS and AWS data acquisition systems</li>
                            <li>Data available via Modbus, SDI-12 and analogue outputs</li>
                            <li>Integrates into geospatial display</li>
                        </ul>
                    </div>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="card" style="border-left:5px solid #087990;">
                    <div class="card-body" style="padding:24px;">
                        <h5 style="color:#052c65;margin-bottom:14px;"><i class="bi bi-shield-check me-2" style="color:#087990;"></i>Reliable in Extreme Conditions</h5>
                        <p class="text-muted mb-3" style="font-size:.9rem;">
                            The VS2k is engineered for continuous outdoor deployment without intervention. Heated optics prevent ice build-up, and the IP66 housing protects internal electronics in driving rain and snow conditions.
                        </p>
                        <ul class="feature-list" style="font-size:.88rem;">
                            <li>Heated optical head prevents ice accumulation</li>
                            <li>IP66 weatherproof housing</li>
                            <li>Operates from -40°C to +60°C</li>
                            <li>No moving parts — long-term low-maintenance operation</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="cta-band">
    <div class="container text-center">
        <h2 class="mb-3">Add Reliable Visibility Sensing to Your Network</h2>
        <p class="mb-4" style="max-width:500px;margin:0 auto 32px;">Contact us to discuss the VS2k for your AWS, RWIS or AWOS installation.</p>
        <div class="d-flex justify-content-center gap-3 flex-wrap">
            <a href="/info-electronics-systems-contact-us.php" class="btn-cta-white"><i class="bi bi-envelope me-2"></i>Request a Quote</a>
            <a href="/partner-lufft.php" class="btn-cta-outline"><i class="bi bi-building me-2"></i>About Lufft</a>
        </div>
    </div>
</section>

<?php include 'footer.php'; ?>
