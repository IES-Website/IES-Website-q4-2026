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
    .feature-list li::before { content: '\F26E'; font-family: 'Bootstrap Icons'; position: absolute; left: 0; top: 9px; color: #087990; font-size: 1rem; }
    .spec-table { width: 100%; border-collapse: collapse; font-size: 0.9rem; border-radius: 8px; overflow: hidden; }
    .spec-table th { background: #052c65; color: #fff; padding: 11px 16px; text-align: left; font-weight: 600; }
    .spec-table td { padding: 10px 16px; border-bottom: 1px solid #dce8f0; color: #445; }
    .spec-table tr:last-child td { border-bottom: none; }
    .spec-table tr:nth-child(even) td { background: #f4f8fc; }
    .partner-badge { display: inline-flex; align-items: center; gap: 8px; background: #fff3cd; border: 1px solid #ffc107; border-radius: 6px; padding: 7px 14px; font-size: 0.82rem; font-weight: 700; color: #7a5800; margin-bottom: 16px; }
    .img-placeholder { width: 100%; border-radius: 10px; background: linear-gradient(135deg, #dce8f0 0%, #b8d9ee 100%); border: none; display: flex; flex-direction: column; align-items: center; justify-content: center; min-height: 340px; color: #5a87a8; font-size: 0.88rem; gap: 10px; }
    .img-placeholder i { font-size: 2.5rem; color: #87b8d8;}
    .img-placeholder img { width: 100%; height: 100%; display: block;}
    .cta-band { background: linear-gradient(135deg, #052c65 0%, #005baa 100%); padding: 56px 0; }
    .cta-band h2 { color: #fff; }
    .cta-band p { color: rgba(255,255,255,0.80); }
    .btn-cta-white { background: #fff; color: #052c65; font-weight: 700; border: none; padding: 12px 32px; border-radius: 6px; transition: background 0.2s, color 0.2s; text-decoration: none; display: inline-block; }
    .btn-cta-white:hover { background: #00c8ff; color: #fff; }
    .btn-cta-outline { border: 2px solid rgba(255,255,255,0.7); color: #fff; font-weight: 600; background: transparent; padding: 11px 30px; border-radius: 6px; transition: all 0.2s; text-decoration: none; display: inline-block; }
    .btn-cta-outline:hover { background: #fff; color: #052c65; }
    .btn-enquire {
        display: inline-flex; align-items: center; gap: 6px;
        font-size: 0.82rem; font-weight: 700; color: #005baa;
        text-decoration: none; background: #eaf4fb;
        padding: 6px 14px; border-radius: 6px;
        transition: all 0.2s; border: none; }
    .btn-enquire:hover { background: #005baa; color: #fff; }
</style>

<section class="page-hero">
    <div class="container position-relative">
        <nav aria-label="breadcrumb" class="mb-3">
            <ol class="breadcrumb mb-0" style="background:transparent; padding:0;">
                <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                <li class="breadcrumb-item"><a href="instruments-and-sensors.php">Application</a></li>
                <li class="breadcrumb-item"><a href="info-electronics-systems-Featued-Products4.php">Featured Products</a></li>
                <li class="breadcrumb-item active">Vantage Pro2 Plus</li>
            </ol>
        </nav>
        <span class="partner-badge"><i class="bi bi-building"></i> Field Grade Weather Stations</span>
        <h1 class="mb-3">Vantage Pro2 Plus Weather Station</h1>
        <p class="lead">Solar &amp; UV Monitoring — advanced environmental monitoring with integrated solar radiation and UV sensing for comprehensive research-grade data insights.</p>
    </div>
</section>

<section class="section bg-white">
    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-lg-6">
                <span class="sec-label">Overview</span>
                <h2>Vantage Pro2 Plus</h2>
                <div class="overview-highlight mb-4">
                    The Vantage Pro2 Plus delivers <strong>advanced environmental monitoring with integrated solar radiation and UV sensing</strong> for comprehensive data insights. Built on the proven Vantage Pro2 platform, the Plus model adds the measurement parameters critical for research-grade applications.
                </div>
                <h5 style="color:#052c65; font-weight:700; margin-bottom:12px;">Key Benefits</h5>
                <ul class="feature-list">
                    <li>Solar radiation and UV measurement included as standard</li>
                    <li>Ideal for research-grade monitoring programs</li>
                    <li>Enhanced environmental visibility across all parameters</li>
                    <li>Rugged construction for year-round unattended operation</li>
                </ul>
            </div>
            <div class="col-lg-6">
                <!-- Replace this div with <img src="/images/products/davis-vantage-pro2-plus.jpg" class="img-fluid rounded shadow-sm"> -->
                <div class="img-placeholder">
                   <div class="img-placeholder">
                    
                     <img src="images/Davis-Instruments/Davis-6262M.png" class="img-fluid rounded shadow-sm">
                    

            </div>
        </div>
    </div>
</section>

<section class="section projects">
    <div class="container">
        <div class="row g-5">
            <div class="col-lg-6">
                <span class="sec-label">Specifications</span>
                <h2>Primary Specifications</h2>
                <div style="border-radius:10px; overflow:hidden; box-shadow:0 3px 16px rgba(0,50,100,0.09); margin-top:20px;">
                    <table class="spec-table">
                        <thead><tr><th>Parameter</th><th>Value</th></tr></thead>
                        <tbody>
                            <tr><td>Measurement</td><td>Weather + solar radiation + UV</td></tr>
                            <tr><td>Temperature Range</td><td>-40 to 65°C</td></tr>
                            <tr><td>Solar Radiation Range</td><td>Up to 1800 W/m²</td></tr>
                            <tr><td>Temperature Accuracy</td><td>±0.5°C</td></tr>
                            <tr><td>Solar Accuracy</td><td>±5%</td></tr>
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
                        <h3 style="font-size:0.95rem;">Agriculture Optimization</h3>
                        <p style="font-size:0.84rem;">Solar and UV data for crop scheduling and growth modelling.</p>
                    </div>
                    <div class="card text-center" style="padding:22px;">
                        <div class="card-icon"><i class="bi bi-thermometer-sun" style="font-size:36px; color:#005baa;"></i></div>
                        <h3 style="font-size:0.95rem;">Climate Studies</h3>
                        <p style="font-size:0.84rem;">Long-term solar and environmental data collection programs.</p>
                    </div>
                    <div class="card text-center" style="padding:22px;">
                        <div class="card-icon"><i class="bi bi-tree" style="font-size:36px; color:#005baa;"></i></div>
                        <h3 style="font-size:0.95rem;">Environmental Research</h3>
                        <p style="font-size:0.84rem;">Comprehensive multi-parameter field monitoring stations.</p>
                    </div>
                    <div class="card text-center" style="padding:22px;">
                        <div class="card-icon"><i class="bi bi-lightning-charge" style="font-size:36px; color:#005baa;"></i></div>
                        <h3 style="font-size:0.95rem;">Renewable Energy</h3>
                        <p style="font-size:0.84rem;">Solar resource assessment for PV project planning.</p>
                    </div>
                </div>
            </div>
        </div>
        <div class="mt-4 text-end">
            <a href="data-sheets/Davis-Wx-Stations-Data-Sheet-2026-6-22.pdf" target="_blank" rel="noopener"
               class="btn-enquire" style="font-size:0.88rem;">
                <i class="bi bi-box-arrow-up-right"></i> Download Davis Wx stations data sheet 
            </a>
        </div>
    </div>
</section>

<section class="cta-band">
    <div class="container text-center">
        <h2 class="mb-3">Upgrade to Advanced Weather Monitoring</h2>
        <p class="mb-4" style="max-width:500px; margin:0 auto 32px;">Contact us today to discuss your requirements and receive a tailored quote for the Vantage Pro2 Plus.</p>
        <div class="d-flex justify-content-center gap-3 flex-wrap">
            <div class="contact-card">
    <h2 class="contact-title">Contact Us</h2>

  
            <a href="mailto:contact@info-electronics.com?subject=RFQ Vantage Pro2 Plus" class="btn-cta-white"><i class="bi bi-envelope me-2"></i>Request For Quote</a>
            <a href="/partners.php" class="btn-cta-outline"><i class="bi bi-building me-2"></i>About Davis Instruments</a>
        </div>
    </div>
</section>

<?php include 'footer.php'; ?>


