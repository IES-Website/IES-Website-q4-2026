<?php include 'header.php'; ?>
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
<style>
    .page-hero{padding:56px 0 44px;position:relative;overflow:hidden;background:linear-gradient(135deg,#001829 0%,#0a2a4a 60%,#0055a5 100%)}
    .page-hero::after{content:'';position:absolute;right:-60px;top:-60px;width:340px;height:340px;border-radius:50%;pointer-events:none;border:55px solid rgba(255,255,255,0.07)}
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
    .img-placeholder{width:100%;border-radius:10px;background:linear-gradient(135deg,#dce8f0 0%,#b8d9ee 100%);border:2px dashed #87b8d8;display:flex;flex-direction:column;align-items:center;justify-content:center;min-height:340px;color:#5a87a8;font-size:.88rem;gap:10px}
    .img-placeholder i{font-size:2.5rem;color:#87b8d8}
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
                <li class="breadcrumb-item active">WindObserver II</li>
            </ol>
        </nav>
        <span class="partner-badge"><i class="bi bi-building"></i> OSI</span>
        <h1 class="mb-3">WindObserver II Ultrasonic Wind Sensor</h1>
        <p class="lead">Robust, no-moving-parts ultrasonic wind sensor — reliable wind speed and direction in demanding environments.</p>
    </div>
</section>

<section class="section bg-white">
    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-lg-6">
                <span class="sec-label">Overview</span>
                <h2>WindObserver II Ultrasonic Wind Sensor</h2>
                <div class="overview-highlight mb-4">The WindObserver II is a <strong>robust ultrasonic wind sensor</strong> delivering precise wind speed and direction measurements with no moving parts. Designed for demanding environments including aviation, industrial sites and the energy sector.</div>
                <h5 style="color:#052c65;font-weight:700;margin-bottom:12px;">Key Benefits</h5>
                <ul class="feature-list"><li>No moving parts — maintenance-free operation</li><li>High durability for long-term field deployment</li><li>Precise measurements across full operational range</li><li>Ideal for safety-critical and industrial applications</li></ul>
            </div>
            <div class="col-lg-6">
                <div class="img-placeholder"><i class="bi bi-image"></i><span>Insert product image here</span><small>Replace with: &lt;img src="/images/products/osi-windobserver2.jpg"&gt;</small></div>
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
                        <tbody><tr><td>Wind Speed Range</td><td>0–65 m/s</td></tr><tr><td>Accuracy</td><td>±2%</td></tr><tr><td>Technology</td><td>Ultrasonic — no moving parts</td></tr><tr><td>Output</td><td>Speed and direction</td></tr></tbody>
                    </table>
                </div>
            </div>
            <div class="col-lg-6">
                <span class="sec-label">Applications</span>
                <h2>Where It's Used</h2>
                <ul class="feature-list mt-3"><li>Aviation weather systems and airports</li><li>Industrial site environmental monitoring</li><li>Renewable energy wind assessment</li></ul>
            </div>
        </div>
    </div>
</section>

<section class="cta-band">
    <div class="container text-center">
        <h2 class="mb-3">Upgrade Your Wind Monitoring System</h2>
        <p class="mb-4" style="max-width:500px;margin:0 auto 32px;">Contact us today to discuss your wind sensing requirements.</p>
        <div class="d-flex justify-content-center gap-3 flex-wrap">
            <a href="/info-electronics-systems-contact-us.php" class="btn-cta-white"><i class="bi bi-envelope me-2"></i>Request a Quote</a>
            <a href="/partners.php" class="btn-cta-outline"><i class="bi bi-building me-2"></i>About OSI</a>
        </div>
    </div>
</section>

<?php include 'footer.php'; ?>