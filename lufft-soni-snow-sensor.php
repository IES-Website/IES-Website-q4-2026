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
                <li class="breadcrumb-item active">Snow Sensor</li>
            </ol>
        </nav>
        <span class="partner-badge"><i class="bi bi-building"></i> Snow Depth Sensor</span>
        <h1 class="mb-3">SHM 31 Snow Depth Sensor</h1>
        <p class="lead">Reliable, maintenance-free snow depth measurement — no moving parts, high precision, proven in the most extreme winter environments.</p>
    </div>
</section>
<section class="section bg-white">
    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-lg-6">
                <span class="sec-label">Overview</span>
                <h2>SHM 31 Snow Depth Sensor</h2>
                <div class="overview-highlight mb-4">Lufft delivers <strong>accurate reliable snow depth measurements in extreme winter environments</strong> with maintenance-free laser-based, optoelectronic technology. 
                    The sensor provides long-term millimetre-precise measurement of layers of snow – regardless of prevailing weather conditions.</div>
                <h5 style="color:#052c65;font-weight:700;margin-bottom:12px;">Key Benefits</h5>
                <ul class="feature-list">
                    <li>No moving parts — fully maintenance-free operation</li>
                    <li>Long-term reliability in extreme winter conditions</li>
                    <li>High measurement precision with 1 mm resolution</li>
                    <li>Automatic temperature compensation for consistent accuracy</li>
                </ul>
            </div>
            <div class="col-lg-6">
                <div class="img-placeholder">
                    <div class="img-placeholder">
                 <img src=" images/Lufft/Lufft-SHM 30_31.png " class="img-fluid rounded shadow-sm">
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
                            <tr><td>Measurement Range</td><td>Up to 10 m</td></tr>
                            <tr><td>Accuracy</td><td>±0.1%</td></tr>
                            <tr><td>Resolution</td><td>1 mm</td></tr>
                            <tr><td>Technology</td><td>Ultrasonic — no moving parts</td></tr>
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="col-lg-6">
                <span class="sec-label">Applications</span>
                <h2>Where It's Used</h2>
                <div class="card-grid" style="grid-template-columns:1fr 1fr;margin-top:20px;">
                    <div class="card text-center" style="padding:22px;"><div class="card-icon"><i class="bi bi-mountain" style="font-size:36px;color:#1a6b35;"></i></div><h3 style="font-size:.95rem;">Alpine Monitoring</h3><p style="font-size:.84rem;">Continuous snow depth at remote mountain stations.</p></div>
                    <div class="card text-center" style="padding:22px;"><div class="card-icon"><i class="bi bi-snow2" style="font-size:36px;color:#1a6b35;"></i></div><h3 style="font-size:.95rem;">Ski Resorts</h3><p style="font-size:.84rem;">Real-time snow depth for operations and guest information.</p></div>
                    <div class="card text-center" style="padding:22px;"><div class="card-icon"><i class="bi bi-broadcast" style="font-size:36px;color:#1a6b35;"></i></div><h3 style="font-size:.95rem;">Weather Stations</h3><p style="font-size:.84rem;">Automated snow reporting for meteorological networks.</p></div>
                    <div class="card text-center" style="padding:22px;"><div class="card-icon"><i class="bi bi-exclamation-triangle" style="font-size:36px;color:#1a6b35;"></i></div><h3 style="font-size:.95rem;">Avalanche Warning</h3><p style="font-size:.84rem;">Snow accumulation data for avalanche risk assessment systems.</p>
                    <div class="card text-center" style="padding:22px;"><div class="card-icon"><i class="bi bi-exclamation-triangle" style="font-size:36px;color:#1a6b35;"></i></div><h3 style="font-size:.95rem;">Road Weather Monitoring </h3><p style="font-size:.84rem;"> Can provide the necessary signals when snow and ice needs removing from roadways</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<section class="cta-band">
    <div class="container text-center">
        <h2 class="mb-3">Ensure Accurate Snow Monitoring</h2>
        <p class="mb-4" style="max-width:500px;margin:0 auto 32px;">Contact us today to discuss your snow depth monitoring requirements.</p>
        <div class="d-flex justify-content-center gap-3 flex-wrap">
            <a href="/info-electronics-systems-contact-us.php" class="btn-cta-white"><i class="bi bi-envelope me-2"></i>Request a Quote</a>
            <a href="/partners.php" class="btn-cta-outline"><i class="bi bi-building me-2"></i>About Lufft</a>
        </div>
    </div>
</section>
<?php include 'footer.php'; ?>
