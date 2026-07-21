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

    .overview-highlight {
        border-left: 5px solid #005baa; background: #eaf4fb;
        border-radius: 0 8px 8px 0; padding: 22px 26px;
        font-size: 1rem; line-height: 1.75; color: #222;
    }

    /* SERVICE DETAIL SECTIONS */
    .service-section {
        padding: 60px 0;
    }
    .service-section:nth-child(odd) { background: #fff; }
    .service-section:nth-child(even) { background: #f9f9f9; }

    .service-icon-wrap {
        width: 70px; height: 70px; border-radius: 16px;
        background: #eaf4fb; color: #005baa;
        display: flex; align-items: center; justify-content: center;
        font-size: 2rem; margin-bottom: 20px;
        flex-shrink: 0;
    }

    /* FEATURE LIST */
    .feature-list { list-style: none; padding: 0; margin: 0; }
    .feature-list li {
        padding: 9px 0 9px 30px; position: relative;
        font-size: 0.93rem; border-bottom: 1px solid #edf3f8; color: #333;
    }
    .feature-list li:last-child { border-bottom: none; }
    .feature-list li::before {
        content: '\F26E'; font-family: 'Bootstrap Icons';
        position: absolute; left: 0; top: 9px; color: #087990; font-size: 1rem;
    }

    /* PROCESS STEPS */
    .process-step {
        display: flex; gap: 20px; align-items: flex-start;
        padding: 20px; background: #fff; border-radius: 10px;
        box-shadow: 0 2px 12px rgba(0,50,100,0.08);
        height: 100%;
        transition: box-shadow 0.2s;
    }
    .process-step:hover { box-shadow: 0 6px 22px rgba(0,50,100,0.14); }
    .step-number {
        width: 42px; height: 42px; border-radius: 50%;
        background: #005baa; color: #fff;
        display: flex; align-items: center; justify-content: center;
        font-weight: 700; font-size: 1.1rem; flex-shrink: 0;
    }
    .process-step h6 { font-weight: 700; color: #052c65; margin-bottom: 6px; font-size: 0.95rem; }
    .process-step p { font-size: 0.88rem; color: #556; margin: 0; line-height: 1.5; }

    /* PWGSC BAND */
    .pwgsc-band {
        background: linear-gradient(135deg, #001829 0%, #052c65 100%);
        padding: 56px 0; color: #fff;
    }
    .pwgsc-band h2 { color: #fff; }
    .pwgsc-band p { color: rgba(255,255,255,0.80); }
    .contract-badge {
        display: inline-flex; align-items: center; gap: 8px;
        background: rgba(255,255,255,0.12); border: 1px solid rgba(255,255,255,0.25);
        border-radius: 8px; padding: 10px 18px;
        font-size: 0.88rem; font-weight: 600; color: #fff;
        margin: 6px 4px;
    }
    .contract-badge i { color: #00c8ff; }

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
                <li class="breadcrumb-item active">Professional Services</li>
            </ol>
        </nav>
        <h1 class="mb-3">Professional Services</h1>
        <p class="lead">From software development and systems integration to quality management and government contracting — IES delivers end-to-end technical services backed by over 40 years of experience and ISO 9001:2015 certification.</p>
    </div>
</section>


<!-- OVERVIEW -->
<section class="section bg-white">
    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-lg-6">
                <span class="sec-label">Our Expertise</span>
                <h2>What We Do</h2>
                <div class="overview-highlight mb-4">
                    Operating in the field of computer-based technologies in Hydrometeorology, Remote Sensing and Environmental Monitoring, IES functions as a <strong>systems engineering and integration company</strong>. We supply equipment through our various partners and deliver software development, integration, training, installation and maintenance services.
                </div>
                <p class="text-muted">
                    IES provides comprehensive project management services alongside our technical delivery capabilities. Our team is highly experienced and utilizes state-of-the-art tools and technologies, with robust processes for verification, validation, issue reporting and tracking.
                </p>
                <p class="text-muted">
                    With headquarters in Montreal, Canada and an office in New Delhi, India, IES has successfully delivered mission-critical systems to government agencies, national weather services and international organizations across more than 12 countries.
                </p>
            </div>
            <div class="col-lg-6">
                <div class="card-grid" style="grid-template-columns: 1fr 1fr;">
                      <a href="#software-development" class="card text-center" style="padding:24px;">
                        <div class="card-icon">
                            <i class="bi bi-code-slash" style="font-size:40px; color:#005baa;"></i></div>
                        <h3 style="font-size:1rem;">Software Development</h3>
                    </a>
                    <a href="#systems-integration"  class="card text-center" style="padding:24px;">
                        <div class="card-icon">
                            <i class="bi bi-diagram-3" style="font-size:40px; color:#005baa;"></i></div>
                        <h3 style="font-size:1rem;">Systems Integration</h3>
                    </a>
                    <a href="#quality-management"  class="card text-center" style="padding:24px;">
                        <div class="card-icon">
                            <i class="bi bi-patch-check" style="font-size:40px; color:#005baa;"></i></div>
                        <h3 style="font-size:1rem;">Quality Management</h3>
                    </a>
                    <a href="#pwgsc-contracting" class="card text-center" style="padding:24px;">
                        <div class="card-icon">
                            <i class="bi bi-building-check" style="font-size:40px; color:#005baa;"></i></div>
                        <h3 style="font-size:1rem;">PWGSC Contracting</h3>
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>


<!-- ═══════════════════════════════════════
     SERVICE 1: SOFTWARE DEVELOPMENT
════════════════════════════════════════ -->
<section class="service-section" id="software-development">
    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-lg-6">
                <div class="service-icon-wrap">
                    <i class="bi bi-code-slash"></i>
                </div>
                <span class="sec-label">Service 01</span>
                <h2>Software Development</h2>
                <p class="text-muted">
                    IES provides software development services to clients worldwide. With our ISO 9001:2015-certified Quality Management System, we follow a well-defined <strong>Software Development Life Cycle (SDLC)</strong> that incorporates all key processes, including configuration management, verification and validation.
                </p>
                <p class="text-muted">
                    Our team is highly experienced in software development and utilizes state-of-the-art tools and technologies. We also employ robust tools for verification and validation, as well as for issue reporting and tracking.
                </p>
                <ul class="feature-list mt-3" style="list-style:none !important; padding-left:0 !important; margin-left:0 !important;">>
                    <li>Custom web-based GIS and environmental monitoring applications</li>
                    <li>Data integration, processing and visualization platforms</li>
                    <li>Decision Support Systems for meteorology and hydrology</li>
                    <li>Early Warning System software and alert management</li>
                    <li>Mobile application development</li>
                    <li>ISO 9001:2015 compliant SDLC methodology</li>
                    <li>Configuration management, verification and validation</li>
                    <li>Issue reporting and tracking systems</li>
                </ul>
            </div>
            <div class="col-lg-6">
                <div class="row g-3">
                    <div class="col-12">
                        <div class="process-step">
                            <div class="step-number">1</div>
                            <div>
                                <h6>Requirements Analysis</h6>
                                <p>In-depth review of client needs, existing infrastructure and technical requirements to define the scope and architecture of the solution.</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-12">
                        <div class="process-step">
                            <div class="step-number">2</div>
                            <div>
                                <h6>Design &amp; Development</h6>
                                <p>System architecture design followed by iterative development using state-of-the-art tools, frameworks and best practices.</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-12">
                        <div class="process-step">
                            <div class="step-number">3</div>
                            <div>
                                <h6>Testing &amp; Validation</h6>
                                <p>Rigorous Factory Acceptance Testing (FAT) and Site Acceptance Testing (SAT) to ensure full compliance with specifications.</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-12">
                        <div class="process-step">
                            <div class="step-number">4</div>
                            <div>
                                <h6>Deployment, Training &amp; Support</h6>
                                <p>On-site installation, comprehensive user training and ongoing maintenance and technical support post-deployment.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>


<!-- ═══════════════════════════════════════
     SERVICE 2: SYSTEMS INTEGRATION
════════════════════════════════════════ -->
<section class="service-section" id="systems-integration">
    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-lg-6 order-lg-2">
                <div class="service-icon-wrap">
                    <i class="bi bi-diagram-3"></i>
                </div>
                <span class="sec-label">Service 02</span>
                <h2>Systems Integration</h2>
                <p class="text-muted">
                    IES delivers advanced end-to-end systems integration services, combining our proprietary software platforms with best-in-class hardware from our global partner network. We provide value-added reseller services tailored to your specific project requirements and operational environment.
                </p>
                <p class="text-muted">
                    From Automated Weather Stations and satellite reception systems to atmospheric profiling radiometers and LIDAR sensors — IES manages the complete integration of hardware and software into fully operational turnkey systems.
                </p>
                <ul class="feature-list mt-3">
                    <li>Turnkey hydrometeorological system delivery</li>
                    <li>Satellite ground reception and data processing systems</li>
                    <li>Automated Weather Station (AWS) network integration</li>
                    <li>Sensor and instrument installation and commissioning</li>
                    <li>Data communications and telemetry network setup</li>
                    <li>Legacy system migration and modernization</li>
                    <li>Third-party hardware and software integration</li>
                    <li>On-site commissioning and acceptance testing</li>
                </ul>
            </div>
            <div class="col-lg-6 order-lg-1">
                <img src="images/systems-integration.png" alt="IES Systems Integration"
                     class="img-fluid rounded shadow-sm">
            </div>
        </div>
    </div>
</section>


<!-- ═══════════════════════════════════════
     SERVICE 3: QUALITY MANAGEMENT
════════════════════════════════════════ -->
<section class="service-section" id="quality-management">
    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-lg-6">
                <div class="service-icon-wrap">
                    <i class="bi bi-patch-check"></i>
                </div>
                <span class="sec-label">Service 03</span>
                <h2>Quality Management</h2>
                <p class="text-muted">
                    IES' Quality Management System (QMS) is registered as being in conformity with <strong>ISO 9001:2015</strong>. We provide concrete, practical, day-to-day implementation methodologies, techniques and solutions for employees and end-users.
                </p>
                <p class="text-muted">
                    Our QMS governs all aspects of project delivery — from initial requirements capture through to final acceptance testing — ensuring consistent, high-quality outcomes on every engagement.
                </p>
                <ul class="feature-list mt-3">
                    <li>ISO 9001:2015 certified Quality Management System</li>
                    <li>Software Quality Management processes</li>
                    <li>Test Management and acceptance testing procedures</li>
                    <li>Problem and Change Management workflows</li>
                    <li>Business Process Engineering methodologies</li>
                    <li>Project set-up and progress monitoring</li>
                    <li>Configuration management and version control</li>
                    <li>Documentation and deliverable management</li>
                </ul>
            </div>
            <div class="col-lg-6">
                <div class="row g-3">
                    <div class="col-12">
                        <div class="card" style="border-left: 5px solid #005baa;">
                            <div class="card-body" style="padding:20px;">
                                <div class="d-flex align-items-center gap-3 mb-2">
                                    <img src="/images/ISO 9001_2015 blak.jpg" alt="ISO 9001:2015"
                                         style="height:50px; width:auto;">
                                    <h5 class="mb-0" style="color:#052c65;">ISO 9001:2015 Certified</h5>
                                </div>
                                <p class="text-muted mb-0" style="font-size:0.9rem;">
                                    IES' QMS is registered as being in conformity with ISO 9001:2015, covering all software development, integration and project management activities.
                                </p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="card text-center" style="padding:20px;">
                            <div class="card-icon"><i class="bi bi-shield-check" style="font-size:36px; color:#005baa;"></i></div>
                            <h3 style="font-size:0.95rem;">Test Management</h3>
                            <p style="font-size:0.85rem;">FAT and SAT testing procedures for every delivery</p>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="card text-center" style="padding:20px;">
                            <div class="card-icon"><i class="bi bi-arrow-repeat" style="font-size:36px; color:#005baa;"></i></div>
                            <h3 style="font-size:0.95rem;">Change Management</h3>
                            <p style="font-size:0.85rem;">Structured processes for issue tracking and resolution</p>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="card text-center" style="padding:20px;">
                            <div class="card-icon"><i class="bi bi-clipboard-data" style="font-size:36px; color:#005baa;"></i></div>
                            <h3 style="font-size:0.95rem;">Project Monitoring</h3>
                            <p style="font-size:0.85rem;">Set-up and progress tracking on all engagements</p>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="card text-center" style="padding:20px;">
                            <div class="card-icon"><i class="bi bi-file-earmark-check" style="font-size:36px; color:#005baa;"></i></div>
                            <h3 style="font-size:0.95rem;">Documentation</h3>
                            <p style="font-size:0.85rem;">Complete deliverable and compliance documentation</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>


<!-- ═══════════════════════════════════════
     SERVICE 4: PWGSC CONTRACTING
════════════════════════════════════════ -->
<section class="pwgsc-band" id="pwgsc-contracting">
    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-lg-6">
                <div class="service-icon-wrap" style="background:rgba(255,255,255,0.12); color:#00c8ff;">
                    <i class="bi bi-building-check"></i>
                </div>
                <span class="sec-label" style="color:#00c8ff;">Service 04</span>
                <h2>PWGSC Contracting</h2>
                <p style="color:rgba(255,255,255,0.85); line-height:1.7;">
                    IES is an established supplier to the Government of Canada through Public Works and Government Services Canada (<strong>PWGSC</strong>). We have a long-standing track record of delivering technology solutions and professional services to Canadian federal government departments and agencies.
                </p>
                <p style="color:rgba(255,255,255,0.85); line-height:1.7;">
                    Our experience includes contracts with the Meteorological Service of Canada, the Department of National Defence and the Canadian Space Agency — covering software development, systems integration and environmental monitoring projects.
                </p>
            </div>
            <div class="col-lg-6">
                <h5 class="mb-4" style="color:#fff;">Government Clients &amp; Contracts</h5>
                <div class="d-flex flex-wrap">
                    <span class="contract-badge"><i class="bi bi-building"></i> Meteorological Service of Canada (MSC)</span>
                    <span class="contract-badge"><i class="bi bi-shield"></i> Department of National Defence (DND)</span>
                    <span class="contract-badge"><i class="bi bi-rocket"></i> Canadian Space Agency</span>
                    <span class="contract-badge"><i class="bi bi-droplet"></i> Hydro-Québec</span>
                </div>
                <div class="mt-4 p-4 rounded" style="background:rgba(255,255,255,0.08); border:1px solid rgba(255,255,255,0.15);">
                    <h6 style="color:#00c8ff; margin-bottom:10px;"><i class="bi bi-info-circle me-2"></i>Procurement Vehicle</h6>
                    <p style="color:rgba(255,255,255,0.75); font-size:0.9rem; margin:0; line-height:1.6;">
                        IES is available for contracting through PWGSC procurement vehicles. Contact us to discuss how we can support your department's technology requirements within government procurement frameworks.
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>


<!-- PROJECT EXAMPLES -->
<!--section class="section bg-white">
    <div class="container">
        <div class="text-center mb-5">
            <span class="sec-label">Proven Track Record</span>
            <h2>Recent Service Deliveries</h2>
            <p class="text-muted" style="max-width:580px; margin:0 auto;">
                Examples of IES professional services delivered to clients worldwide.
            </p>
        </div>
        <div class="card-grid">

            <div class="card">
                <div class="card-icon"><i class="bi bi-globe-americas" style="font-size:45px; color:#005baa;"></i></div>
                <h3>Tonga — World Bank</h3>
                <p>Full software development and systems integration for an Integrated Forecasting Platform and Early Warning System for the Tonga Meteorological Service, in partnership with HYDS.</p>
            </div>

            <div class="card">
                <div class="card-icon"><i class="bi bi-globe-africa" style="font-size:45px; color:#005baa;"></i></div>
                <h3>Burkina Faso — WMO</h3>
                <p>Complete supply, installation and commissioning of a data integration, visualization, surveillance and weather forecasting system for ANAM under a WMO contract.</p>
            </div>

            <div class="card">
                <div class="card-icon"><i class="bi bi-building" style="font-size:45px; color:#005baa;"></i></div>
                <h3>Saudi Arabia — NCM</h3>
                <p>Systems integration for a 600-station dust and sandstorm monitoring network with LIDAR sensors, WebGIS data management and mobile application delivery for the National Centre for Meteorology.</p>
            </div>

            <div class="card">
                <div class="card-icon"><i class="bi bi-airplane" style="font-size:45px; color:#005baa;"></i></div>
                <h3>Kenya — Aviation</h3>
                <p>Supply and deployment of a SADIS-certified Aviation Weather Briefing System across 10 airports in Kenya for the Kenya Meteorological Department.</p>
            </div>

            <div class="card">
                <div class="card-icon"><i class="bi bi-water" style="font-size:45px; color:#005baa;"></i></div>
                <h3>India — CWC Flood System</h3>
                <p>Installation of a large Water Management and Flood Forecasting System across two major Indian river basins, including 55 AWS stations with INSAT satellite data transmission.</p>
            </div>

            <div class="card">
                <div class="card-icon"><i class="bi bi-shield" style="font-size:45px; color:#005baa;"></i></div>
                <h3>Canada — DND</h3>
                <p>Environmental Sensing Capability project for the Department of National Defence, involving installation of MODIS satellite earth reception systems under the Polar Epsilon project.</p>
            </div>

        </div>
    </div>
</section-->


<!-- CTA -->
<section class="cta-band">
    <div class="container text-center">
        <h2 class="mb-3">Let's Work Together</h2>
        <p class="mb-4" style="max-width:560px; margin:0 auto 32px;">
            Contact us to discuss your project requirements or to learn how IES professional services
            can support your organization's technical objectives.
        </p>
        <div class="d-flex justify-content-center gap-3 flex-wrap">
            <a href="/info-electronics-systems-contact-us.php" class="btn-cta-white">
                <i class="bi bi-envelope me-2"></i>Contact Us
            </a>
            <a href="/info-electronics-systems-downloads.php" class="btn-cta-outline">
                <i class="bi bi-download me-2"></i>Download Corporate Brochure
            </a>
        </div>
    </div>
</section>

<?php include 'footer.php'; ?>
