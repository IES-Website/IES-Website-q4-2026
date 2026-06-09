<?php include 'header.php'; ?>

<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
<style>
    .page-hero { background: linear-gradient(135deg, #001829 0%, #0d3b1e 60%, #1a6b35 100%); padding: 56px 0 44px; position: relative; overflow: hidden; }
    .page-hero::after { content: ''; position: absolute; right: -60px; top: -60px; width: 340px; height: 340px; border-radius: 50%; border: 55px solid rgba(26,107,53,0.12); pointer-events: none; }
    .page-hero h1 { color: #fff; }
    .page-hero p.lead { color: rgba(255,255,255,0.80); max-width: 660px; }
    .breadcrumb-item a { color: #00c8ff; text-decoration: none; }
    .breadcrumb-item.active { color: rgba(255,255,255,0.55); }
    .breadcrumb-item + .breadcrumb-item::before { color: rgba(255,255,255,0.35); }
    .sec-label { font-size: 0.72rem; font-weight: 700; letter-spacing: 3px; text-transform: uppercase; color: #087990; display: block; margin-bottom: 6px; }
    .overview-highlight { border-left: 5px solid #1a6b35; background: #eafaf0; border-radius: 0 8px 8px 0; padding: 22px 26px; font-size: 1rem; line-height: 1.75; color: #222; }
    .feature-list { list-style: none; padding: 0; margin: 0; }
    .feature-list li { padding: 9px 0 9px 30px; position: relative; font-size: 0.93rem; border-bottom: 1px solid #edf3f8; color: #333; }
    .feature-list li:last-child { border-bottom: none; }
    .feature-list li::before { content: '\F26E'; font-family: 'Bootstrap Icons'; position: absolute; left: 0; top: 9px; color: #1a6b35; font-size: 1rem; }
    .spec-table { width: 100%; border-collapse: collapse; font-size: 0.9rem; border-radius: 8px; overflow: hidden; }
    .spec-table th { background: #0d3b1e; color: #fff; padding: 11px 16px; text-align: left; font-weight: 600; }
    .spec-table td { padding: 10px 16px; border-bottom: 1px solid #dce8f0; color: #445; }
    .spec-table tr:last-child td { border-bottom: none; }
    .spec-table tr:nth-child(even) td { background: #f4f8fc; }
    .partner-badge { display: inline-flex; align-items: center; gap: 8px; background: #d4edda; border: 1px solid #28a745; border-radius: 6px; padding: 7px 14px; font-size: 0.82rem; font-weight: 700; color: #155724; margin-bottom: 16px; }
    .img-placeholder { width: 100%; border-radius: 10px; background: linear-gradient(135deg, #dce8f0 0%, #b8d9ee 100%); border: 2px dashed #87b8d8; display: flex; flex-direction: column; align-items: center; justify-content: center; min-height: 340px; color: #5a87a8; font-size: 0.88rem; gap: 10px; }
    .img-placeholder i { font-size: 2.5rem; color: #87b8d8; }

    /* Road condition state chips */
    .state-chip { display: inline-flex; align-items: center; gap: 7px; border-radius: 8px; padding: 8px 16px; font-size: 0.84rem; font-weight: 700; margin: 5px 4px; }
    .state-dry     { background: #eafaf0; border: 1.5px solid #1a6b35; color: #0a4020; }
    .state-wet     { background: #e8f0fe; border: 1.5px solid #0d6efd; color: #0d3ba3; }
    .state-ice     { background: #e0f7fa; border: 1.5px solid #00acc1; color: #006064; }
    .state-snow    { background: #ede7f6; border: 1.5px solid #7e57c2; color: #4527a0; }
    .state-residue { background: #fff8e1; border: 1.5px solid #f9a825; color: #7a5800; }

    .cta-band { background: linear-gradient(135deg, #0d3b1e 0%, #1a6b35 100%); padding: 56px 0; }
    .cta-band h2 { color: #fff; }
    .cta-band p { color: rgba(255,255,255,0.80); }
    .btn-cta-white { background: #fff; color: #0d3b1e; font-weight: 700; border: none; padding: 12px 32px; border-radius: 6px; transition: background 0.2s, color 0.2s; text-decoration: none; display: inline-block; }
    .btn-cta-white:hover { background: #00c8ff; color: #fff; }
    .btn-cta-outline { border: 2px solid rgba(255,255,255,0.7); color: #fff; font-weight: 600; background: transparent; padding: 11px 30px; border-radius: 6px; transition: all 0.2s; text-decoration: none; display: inline-block; }
    .btn-cta-outline:hover { background: #fff; color: #0d3b1e; }
</style>

<section class="page-hero">
    <div class="container position-relative">
        <nav aria-label="breadcrumb" class="mb-3">
            <ol class="breadcrumb mb-0" style="background:transparent; padding:0;">
                <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                <li class="breadcrumb-item"><a href="instruments-and-sensors.php">Instruments &amp; Sensors</a></li>
                <li class="breadcrumb-item"><a href="info-electronics-systems-Featued-Products.php">Solutions by Application</a></li>
                <li class="breadcrumb-item active">NIRS31-UMB</li>
            </ol>
        </nav>
        <span class="partner-badge"><i class="bi bi-building"></i> Lufft</span>
        <h1 class="mb-3">NIRS31-UMB Road Condition Sensor</h1>
        <p class="lead">Non-intrusive near-infrared road condition sensing — precise surface state detection without contact with the road surface, for highways, bridges and critical infrastructure.</p>
    </div>
</section>

<section class="section bg-white">
    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-lg-6">
                <span class="sec-label">Overview</span>
                <h2>NIRS31-UMB Road Condition Sensor</h2>
                <div class="overview-highlight mb-4">
                    The NIRS31-UMB uses <strong>near-infrared spectroscopy to determine road surface conditions without any physical contact with the road</strong>. Mounted above the road surface, it classifies surface state with high accuracy — detecting dry, moist, wet, icy, snowy and frost conditions in real time, making it ideal for fixed RWIS deployments on highways and bridges.
                </div>
                <h5 style="color:#052c65; font-weight:700; margin-bottom:12px;">Key Benefits</h5>
                <ul class="feature-list">
                    <li>Non-intrusive — no road surface contact or in-pavement installation</li>
                    <li>NIR spectroscopy for precise surface state classification</li>
                    <li>Detects dry, moist, wet, icy, snowy, slushy and frost conditions</li>
                    <li>Measures water film height, ice percentage and salinity</li>
                    <li>UMB (Universal Measurement Bus) interface for easy integration</li>
                    <li>Robust design for long-term unattended roadside deployment</li>
                </ul>
            </div>
            <div class="col-lg-6">
                <!-- Replace with: <img src="/images/products/lufft-nirs31-umb.jpg" class="img-fluid rounded shadow-sm"> -->
                <div class="img-placeholder">
                    <i class="bi bi-image"></i>
                    <span>Insert product image here</span>
                    <small>Replace with: &lt;img src="/images/products/lufft-nirs31-umb.jpg"&gt;</small>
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
                            <tr><td>Technology</td><td>Near-infrared (NIR) spectroscopy</td></tr>
                            <tr><td>Mounting</td><td>Above road — non-intrusive</td></tr>
                            <tr><td>Water Film Height</td><td>0–2 mm</td></tr>
                            <tr><td>Ice Percentage</td><td>0–100%</td></tr>
                            <tr><td>Salinity</td><td>0–30% (estimated)</td></tr>
                            <tr><td>Interface</td><td>UMB (Universal Measurement Bus)</td></tr>
                            <tr><td>Output</td><td>Road condition classification + numeric values</td></tr>
                            <tr><td>Operating Temperature</td><td>-40 to +60°C</td></tr>
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="col-lg-6">
                <span class="sec-label">Detected Road States</span>
                <h2>Surface Condition Classification</h2>
                <p class="text-muted mt-3 mb-4">The NIRS31-UMB classifies the road surface into the following states in real time, enabling targeted maintenance and safety alerting.</p>
                <div>
                    <span class="state-chip state-dry"><i class="bi bi-sun"></i> Dry</span>
                    <span class="state-chip state-wet"><i class="bi bi-droplet-half"></i> Moist</span>
                    <span class="state-chip state-wet"><i class="bi bi-droplet-fill"></i> Wet</span>
                    <span class="state-chip state-ice"><i class="bi bi-thermometer-low"></i> Ice</span>
                    <span class="state-chip state-ice"><i class="bi bi-snow"></i> Frost</span>
                    <span class="state-chip state-snow"><i class="bi bi-cloud-snow"></i> Snow</span>
                    <span class="state-chip state-snow"><i class="bi bi-water"></i> Slush</span>
                    <span class="state-chip state-residue"><i class="bi bi-dash-circle"></i> Residual Salt</span>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="section bg-white">
    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-lg-6">
                <span class="sec-label">Applications</span>
                <h2>Where It's Used</h2>
                <div class="card-grid" style="grid-template-columns: 1fr 1fr; margin-top:20px;">
                    <div class="card text-center" style="padding:22px;">
                        <div class="card-icon"><i class="bi bi-sign-turn-right" style="font-size:36px; color:#1a6b35;"></i></div>
                        <h3 style="font-size:0.95rem;">Fixed RWIS Stations</h3>
                        <p style="font-size:0.84rem;">Permanent highway road weather stations for motorway safety networks.</p>
                    </div>
                    <div class="card text-center" style="padding:22px;">
                        <div class="card-icon"><i class="bi bi-bridge" style="font-size:36px; color:#1a6b35;"></i></div>
                        <h3 style="font-size:0.95rem;">Bridges &amp; Overpasses</h3>
                        <p style="font-size:0.84rem;">Ice detection at frost-prone elevated structures where conditions differ from surrounding roads.</p>
                    </div>
                    <div class="card text-center" style="padding:22px;">
                        <div class="card-icon"><i class="bi bi-airplane" style="font-size:36px; color:#1a6b35;"></i></div>
                        <h3 style="font-size:0.95rem;">Airport Runways</h3>
                        <p style="font-size:0.84rem;">Non-intrusive runway condition assessment for aviation safety compliance.</p>
                    </div>
                    <div class="card text-center" style="padding:22px;">
                        <div class="card-icon"><i class="bi bi-snow2" style="font-size:36px; color:#1a6b35;"></i></div>
                        <h3 style="font-size:0.95rem;">Winter Maintenance</h3>
                        <p style="font-size:0.84rem;">Targeted anti-icing and de-icing dispatch based on real-time surface state data.</p>
                    </div>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="card" style="border-left: 5px solid #1a6b35;">
                    <div class="card-body" style="padding:24px;">
                        <h5 style="color:#052c65; margin-bottom:14px;"><i class="bi bi-plug me-2" style="color:#1a6b35;"></i>UMB Integration</h5>
                        <p class="text-muted mb-3" style="font-size:0.9rem;">
                            The NIRS31-UMB uses Lufft's Universal Measurement Bus (UMB) protocol — a standardized serial interface that allows seamless integration with Lufft compact weather sensors (WS800 series), dataloggers and third-party RWIS controllers.
                        </p>
                        <ul class="feature-list" style="font-size:0.88rem;">
                            <li>Compatible with Lufft WS800 compact weather sensor</li>
                            <li>Integrates with standard RWIS data acquisition systems</li>
                            <li>NTCIP-compliant outputs available</li>
                            <li>Data feeds into IES WebGIS for road condition mapping</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="cta-band">
    <div class="container text-center">
        <h2 class="mb-3">Improve Road Safety with Precision Surface Sensing</h2>
        <p class="mb-4" style="max-width:500px; margin:0 auto 32px;">Contact us to discuss the NIRS31-UMB for your RWIS network or fixed highway monitoring deployment.</p>
        <div class="d-flex justify-content-center gap-3 flex-wrap">
            <a href="/info-electronics-systems-contact-us.php" class="btn-cta-white"><i class="bi bi-envelope me-2"></i>Request a Quote</a>
            <a href="/partner-lufft.php" class="btn-cta-outline"><i class="bi bi-building me-2"></i>About Lufft</a>
        </div>
    </div>
</section>

<?php include 'footer.php'; ?>
