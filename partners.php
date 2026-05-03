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

    /* PARTNER CARDS */
    .partner-card {
        background: #fff; border-radius: 10px;
        box-shadow: 0 3px 16px rgba(0,50,100,0.09);
        transition: transform 0.22s, box-shadow 0.22s;
        height: 100%; overflow: hidden;
    }
    .partner-card:hover { transform: translateY(-5px); box-shadow: 0 12px 32px rgba(0,50,100,0.16); }
    .partner-logo-wrap {
        background: #f8fbfe;
        border-bottom: 1px solid #dce8f0;
        padding: 32px 24px;
        display: flex; align-items: center; justify-content: center;
        min-height: 140px;
    }
    .partner-logo-wrap img {
        max-height: 80px; max-width: 180px;
        width: auto; object-fit: contain;
        filter: grayscale(30%);
        transition: filter 0.3s;
    }
    .partner-card:hover .partner-logo-wrap img { filter: grayscale(0%); }
    .partner-card-body { padding: 24px; }
    .partner-card-body h4 { font-size: 1.05rem; font-weight: 700; color: #052c65; margin-bottom: 8px; }
    .partner-card-body .partner-tag {
        display: inline-block; font-size: 0.72rem; font-weight: 700;
        letter-spacing: 1.5px; text-transform: uppercase;
        background: #eaf4fb; color: #087990;
        padding: 3px 10px; border-radius: 20px; margin-bottom: 12px;
    }
    .partner-card-body p { font-size: 0.9rem; color: #556; line-height: 1.65; margin: 0; }
    .partner-card-footer {
        padding: 12px 24px; background: #f8fbfe;
        border-top: 1px solid #dce8f0;
    }
    .partner-card-footer a {
        font-size: 0.85rem; font-weight: 600;
        color: #005baa; text-decoration: none;
        display: inline-flex; align-items: center; gap: 6px;
    }
    .partner-card-footer a:hover { color: #087990; }

    /* OVERVIEW HIGHLIGHT */
    .overview-highlight {
        border-left: 5px solid #005baa; background: #eaf4fb;
        border-radius: 0 8px 8px 0; padding: 22px 26px;
        font-size: 1rem; line-height: 1.75; color: #222;
    }

    /* CTA */
    .cta-band { background: linear-gradient(135deg, #052c65 0%, #005baa 100%); padding: 56px 0; }
    .cta-band h2 { color: #fff; }
    .cta-band p { color: rgba(255,255,255,0.80); }
    .btn-cta-white { background: #fff; color: #052c65; font-weight: 700; border: none; padding: 12px 32px; border-radius: 6px; transition: background 0.2s, color 0.2s; text-decoration: none; display: inline-block; }
    .btn-cta-white:hover { background: #00c8ff; color: #fff; }
    .btn-cta-outline { border: 2px solid rgba(255,255,255,0.7); color: #fff; font-weight: 600; background: transparent; padding: 11px 30px; border-radius: 6px; transition: all 0.2s; text-decoration: none; display: inline-block; }
    .btn-cta-outline:hover { background: #fff; color: #052c65; }
</style>


<!-- HERO -->
<section class="page-hero">
    <div class="container position-relative">
        <nav aria-label="breadcrumb" class="mb-3">
            <ol class="breadcrumb mb-0" style="background:transparent; padding:0;">
                <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                <li class="breadcrumb-item active">Company</li>
                <li class="breadcrumb-item active">Partners</li>
            </ol>
        </nav>
        <h1 class="mb-3">Our Partners</h1>
        <p class="lead">IES collaborates with and serves as a value-added reseller for leading global manufacturers of meteorological, hydrological and environmental monitoring technologies.</p>
    </div>
</section>


<!-- OVERVIEW -->
<section class="section bg-white">
    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-lg-7">
                <span class="sec-label">Partnership Approach</span>
                <h2>How We Work With Partners</h2>
                <div class="overview-highlight mb-4">
                    IES is a partnership-oriented company. We collaborate with and represent numerous North American and European companies around the world. For our partners, we provide an <strong>established presence in global markets</strong> without requiring them to incur significant marketing costs.
                </div>
                <p class="text-muted">
                    Depending on project requirements, IES collaborates with several leading partners recognized for excellence in their respective fields. We supply equipment through our various partners and deliver software development, integration, training, installation and maintenance services alongside their hardware solutions.
                </p>
                <p class="text-muted">
                    This approach allows us to offer clients complete end-to-end turnkey solutions — combining IES software and project management expertise with best-in-class instruments and sensors from our global partner network.
                </p>
            </div>
            <div class="col-lg-5">
                <!-- Partner logo carousel strip -->
                <div class="partner-carousel">
                    <div class="partner-item"><img src="/images/partners/osi.jpg" alt="OSI"></div>
                    <div class="partner-item"><img src="/images/partners/davis.jpg" alt="Davis"></div>
                    <div class="partner-item"><img src="/images/partners/eko.jpg" alt="EKO"></div>
                    <div class="partner-item"><img src="/images/partners/lufft.jpg" alt="Lufft"></div>
                    <div class="partner-item"><img src="/images/partners/picarro.jpg" alt="Picarro"></div>
                    <div class="partner-item"><img src="/images/partners/rdx.jpg" alt="Radiometrics"></div>
                    <div class="partner-item"><img src="/images/partners/siapmicros.jpg" alt="SIAP-MICROS"></div>
                </div>
            </div>
        </div>
    </div>
</section>


<!-- PARTNER CARDS -->
<section class="section projects">
    <div class="container">
        <div class="text-center mb-5">
            <span class="sec-label">Instrument &amp; Sensor Partners</span>
            <h2>Our Partner Network</h2>
            <p class="text-muted" style="max-width:580px; margin:0 auto;">
                Each partner brings specialized expertise in a specific domain of environmental and meteorological instrumentation.
            </p>
        </div>

        <div class="card-grid">

            <!-- DAVIS -->
            <div class="partner-card">
                <div class="partner-logo-wrap">
                    <img src="/images/partners/davis.jpg" alt="Davis Instruments">
                </div>
                <div class="partner-card-body">
                    <span class="partner-tag">Weather Stations</span>
                    <h4>Davis Instruments</h4>
                    <p>Manufacturer of weather stations, gateways, repeaters, transmitters and sensors for applications such as early warning systems, horticulture and agriculture. Davis products are deployed globally for professional and research-grade environmental monitoring.</p>
                </div>
                <div class="partner-card-footer">
                    <a href="https://www.davisinstruments.com" target="_blank" rel="noopener">
                        <i class="bi bi-box-arrow-up-right"></i> Visit Website
                    </a>
                </div>
            </div>

            <!-- OSI -->
            <div class="partner-card">
                <div class="partner-logo-wrap">
                    <img src="/images/partners/osi.jpg" alt="Optical Scientific Inc.">
                </div>
                <div class="partner-card-body">
                    <span class="partner-tag">Optical Instruments</span>
                    <h4>Optical Scientific Inc. (OSI)</h4>
                    <p>Developer of advanced optical instruments for hydrometeorological and agrimet applications, including AWOS, airflow, turbulence and visibility systems. OSI instruments are trusted by aviation and meteorological organizations worldwide for critical visibility measurement.</p>
                </div>
                <div class="partner-card-footer">
                    <a href="https://www.opticalscientific.com" target="_blank" rel="noopener">
                        <i class="bi bi-box-arrow-up-right"></i> Visit Website
                    </a>
                </div>
            </div>

            <!-- LUFFT -->
            <div class="partner-card">
                <div class="partner-logo-wrap">
                    <img src="/images/partners/lufft.jpg" alt="Lufft">
                </div>
                <div class="partner-card-body">
                    <span class="partner-tag">Climate Monitoring</span>
                    <h4>Lufft</h4>
                    <p>A leading manufacturer of precision climate monitoring instruments, including compact weather stations and intelligent sensors for snow depth, visibility, wind, precipitation and ceilometer measurements. Lufft sensors are renowned for reliability in harsh environmental conditions.</p>
                </div>
                <div class="partner-card-footer">
                    <a href="https://www.lufft.com" target="_blank" rel="noopener">
                        <i class="bi bi-box-arrow-up-right"></i> Visit Website
                    </a>
                </div>
            </div>

            <!-- RADIOMETRICS -->
            <div class="partner-card">
                <div class="partner-logo-wrap">
                    <img src="/images/partners/rdx.jpg" alt="Radiometrics Corporation">
                </div>
                <div class="partner-card-body">
                    <span class="partner-tag">Atmospheric Profiling</span>
                    <h4>Radiometrics Corporation (RDX)</h4>
                    <p>Manufacturer of atmospheric profiling radiometers and RAPTOR® radar wind profilers for boundary layer, tropospheric and stratospheric applications. IES has supplied networks of Radiometrics profiling radiometers to organizations including the Indian Air Force.</p>
                </div>
                <div class="partner-card-footer">
                    <a href="https://www.radiometrics.com" target="_blank" rel="noopener">
                        <i class="bi bi-box-arrow-up-right"></i> Visit Website
                    </a>
                </div>
            </div>

            <!-- EKO -->
            <div class="partner-card">
                <div class="partner-logo-wrap">
                    <img src="/images/partners/eko.jpg" alt="EKO Instruments">
                </div>
                <div class="partner-card-body">
                    <span class="partner-tag">Solar Radiation</span>
                    <h4>EKO Instruments</h4>
                    <p>Provider of solar radiation measurement equipment for meteorological, agricultural and energy applications. EKO instruments deliver high-accuracy measurements of global, diffuse and direct solar radiation, essential for climate research and renewable energy planning.</p>
                </div>
                <div class="partner-card-footer">
                    <a href="https://www.eko-instruments.com" target="_blank" rel="noopener">
                        <i class="bi bi-box-arrow-up-right"></i> Visit Website
                    </a>
                </div>
            </div>

            <!-- PICARRO -->
            <div class="partner-card">
                <div class="partner-logo-wrap">
                    <img src="/images/partners/picarro.jpg" alt="Picarro Inc.">
                </div>
                <div class="partner-card-body">
                    <span class="partner-tag">Gas Analysis</span>
                    <h4>Picarro Inc.</h4>
                    <p>Manufacturer of gas concentration and stable isotope analysis instruments using laser Cavity Ring-Down Spectroscopy (CRDS) technology. Picarro instruments are used for greenhouse gas monitoring, atmospheric research and environmental compliance measurement worldwide.</p>
                </div>
                <div class="partner-card-footer">
                    <a href="https://www.picarro.com" target="_blank" rel="noopener">
                        <i class="bi bi-box-arrow-up-right"></i> Visit Website
                    </a>
                </div>
            </div>

            <!-- SIAP-MICROS -->
            <div class="partner-card">
                <div class="partner-logo-wrap">
                    <img src="/images/partners/siapmicros.jpg" alt="SIAP+MICROS">
                </div>
                <div class="partner-card-body">
                    <span class="partner-tag">Telecommunications</span>
                    <h4>SIAP+MICROS</h4>
                    <p>Specialist in telecommunications systems and data transmission networks compliant with the main international standards: WMO, UNI, CEI, ISO and EPA. SIAP+MICROS provides robust data acquisition and telemetry solutions for hydrometeorological networks.</p>
                </div>
                <div class="partner-card-footer">
                    <a href="https://www.siapmicros.com" target="_blank" rel="noopener">
                        <i class="bi bi-box-arrow-up-right"></i> Visit Website
                    </a>
                </div>
            </div>

        </div>
    </div>
</section>


<!-- BECOME A PARTNER -->
<section class="section bg-white">
    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-lg-6">
                <span class="sec-label">Work With IES</span>
                <h2>Become a Partner</h2>
                <p class="text-muted">
                    IES is always looking to expand its network of technology partners. If your company
                    manufactures or distributes meteorological, hydrological or environmental monitoring
                    products and is looking for an established presence in international markets, we'd
                    love to hear from you.
                </p>
                <p class="text-muted">
                    We offer our partners access to our long-standing relationships with national weather
                    services, government agencies and international organizations across more than
                    12 countries — without requiring significant marketing investment on their part.
                </p>
                <a href="/info-electronics-systems-contact-us.php" class="btn-cta-white"
                   style="background:#005baa; color:#fff; margin-top:8px;">
                    <i class="bi bi-envelope me-2"></i>Get in Touch
                </a>
            </div>
            <div class="col-lg-6">
                <div class="card">
                    <div class="card-icon"><i class="bi bi-award" style="font-size:45px; color:#005baa;"></i></div>
                    <h3>Why Partner With IES?</h3>
                    <p>IES provides partners with an established presence in global markets including Canada, India, Africa, the Middle East and the Pacific — backed by over 40 years of experience and an ISO 9001:2015 certified Quality Management System.</p>
                </div>
            </div>
        </div>
    </div>
</section>


<!-- CTA -->
<section class="cta-band">
    <div class="container text-center">
        <h2 class="mb-3">Interested in Our Instruments &amp; Sensors?</h2>
        <p class="mb-4" style="max-width:560px; margin:0 auto 32px;">
            Contact us to discuss your instrumentation requirements or to request product specifications
            from any of our partner manufacturers.
        </p>
        <div class="d-flex justify-content-center gap-3 flex-wrap">
            <a href="/info-electronics-systems-contact-us.php" class="btn-cta-white">
                <i class="bi bi-envelope me-2"></i>Contact Us
            </a>
            <a href="/info-electronics-systems-downloads.php" class="btn-cta-outline">
                <i class="bi bi-download me-2"></i>Download Brochure
            </a>
        </div>
    </div>
</section>

<?php include 'footer.php'; ?>
