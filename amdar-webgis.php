<?php include 'header.php'; ?>

<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
<style>
    .page-hero { background: linear-gradient(135deg, #001829 0%, #0a2a4a 60%, #0055a5 100%); padding: 56px 0 44px; position: relative; overflow: hidden; }
    .page-hero::after { content: ''; position: absolute; right: -60px; top: -60px; width: 340px; height: 340px; border-radius: 50%; border: 55px solid rgba(0,120,180,0.12); pointer-events: none; }
    .page-hero h1 { color: #fff; }
    .page-hero p.lead { color: rgba(255,255,255,0.80); max-width: 700px; }
    .breadcrumb-item a { color: #00c8ff; text-decoration: none; }
    .breadcrumb-item.active { color: rgba(255,255,255,0.55); }
    .breadcrumb-item + .breadcrumb-item::before { color: rgba(255,255,255,0.35); }

    .sec-label { font-size: 0.72rem; font-weight: 700; letter-spacing: 3px; text-transform: uppercase; color: #087990; display: block; margin-bottom: 6px; }
    .overview-highlight { border-left: 5px solid #0055a5; background: #eaf4fb; border-radius: 0 8px 8px 0; padding: 22px 26px; font-size: 1rem; line-height: 1.75; color: #222; }

    .wmo-badge { display: inline-flex; align-items: center; gap: 8px; background: #fff3cd; border: 1px solid #ffc107; border-radius: 6px; padding: 7px 14px; font-size: 0.82rem; font-weight: 700; color: #7a5800; }

    /* IMAGE PLACEHOLDER */
    .img-placeholder {
        width: 100%;
        border-radius: 10px;
        background: #dce8f0;
        border: 2px dashed #87b8d8;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        min-height: 340px;
        color: #5a87a8;
        font-size: 0.88rem;
        gap: 10px;
    }
    .img-placeholder i { font-size: 2.5rem; color: #87b8d8; }
    .img-placeholder span { font-weight: 600; }

    /* DATA FLOW */
    .data-flow { display: flex; align-items: center; flex-wrap: wrap; justify-content: center; gap: 0; margin: 32px 0; }
    .flow-node { background: #fff; border: 2px solid #b8d9ee; border-radius: 10px; padding: 16px 14px; text-align: center; min-width: 100px; flex: 1; max-width: 145px; transition: border-color 0.2s, box-shadow 0.2s; }
    .flow-node:hover { border-color: #0055a5; box-shadow: 0 4px 16px rgba(0,85,165,0.13); }
    .flow-node i { font-size: 1.7rem; color: #0055a5; display: block; margin-bottom: 8px; }
    .flow-node span { font-size: 0.74rem; font-weight: 700; color: #052c65; display: block; line-height: 1.3; }
    .flow-arrow { font-size: 1.4rem; color: #b8d9ee; padding: 0 2px; flex-shrink: 0; }

    .feature-list { list-style: none; padding: 0; margin: 0; }
    .feature-list li { padding: 9px 0 9px 30px; position: relative; font-size: 0.93rem; border-bottom: 1px solid #edf3f8; color: #333; }
    .feature-list li:last-child { border-bottom: none; }
    .feature-list li::before { content: '\F26E'; font-family: 'Bootstrap Icons'; position: absolute; left: 0; top: 9px; color: #087990; font-size: 1rem; }

    .stats-band { background: linear-gradient(135deg, #0a2a4a 0%, #0055a5 100%); padding: 48px 0; }
    .stat-item { text-align: center; color: #fff; }
    .stat-item .stat-number { font-size: 2.8rem; font-weight: 700; line-height: 1; color: #00c8ff; }
    .stat-item .stat-label { font-size: 0.88rem; color: rgba(255,255,255,0.75); margin-top: 6px; }

    .deploy-card { border: 2px solid #b8d9ee; border-radius: 10px; padding: 20px; background: #fff; transition: border-color 0.2s, box-shadow 0.2s; }
    .deploy-card:hover { border-color: #0055a5; box-shadow: 0 6px 22px rgba(0,85,165,0.13); }
    .deploy-card h5 { color: #052c65; font-weight: 700; margin-bottom: 8px; font-size: 0.97rem; }
    .deploy-card p { font-size: 0.88rem; color: #556; margin: 0; }

    .app-chip { display: inline-flex; align-items: center; gap: 8px; background: #fff; border: 1.5px solid #b8d9ee; border-radius: 30px; padding: 8px 18px; font-size: 0.88rem; font-weight: 600; color: #052c65; transition: all 0.2s; margin: 5px 4px; }
    .app-chip:hover { background: #0055a5; color: #fff; border-color: #0055a5; }
    .app-chip i { color: #087990; }
    .app-chip:hover i { color: #fff; }

    /* CAROUSEL */
    #amdarCarousel .carousel-inner { border-radius: 10px; overflow: hidden; }
    #amdarCarousel .carousel-inner img { height: 420px; object-fit: cover; }
    #amdarCarousel .carousel-caption { background: linear-gradient(to top, rgba(0,18,41,0.88) 0%, transparent 100%); border-radius: 0 0 10px 10px; left: 0; right: 0; bottom: 0; padding: 20px 20px 16px; }

    /* PROTOCOL TABLE */
    .protocol-table { width: 100%; border-collapse: collapse; font-size: 0.9rem; }
    .protocol-table th { background: #0a2a4a; color: #fff; padding: 12px 16px; text-align: left; font-weight: 600; }
    .protocol-table td { padding: 11px 16px; border-bottom: 1px solid #dce8f0; color: #445; vertical-align: top; }
    .protocol-table tr:last-child td { border-bottom: none; }
    .protocol-table tr:nth-child(even) td { background: #f4f8fc; }
    .proto-badge { display: inline-block; font-size: 0.72rem; font-weight: 700; letter-spacing: 1px; text-transform: uppercase; background: #eaf4fb; color: #087990; padding: 3px 9px; border-radius: 4px; }

    .cta-band { background: linear-gradient(135deg, #0a2a4a 0%, #0055a5 100%); padding: 56px 0; }
    .cta-band h2 { color: #fff; }
    .cta-band p { color: rgba(255,255,255,0.80); }
    .btn-cta-white { background: #fff; color: #0a2a4a; font-weight: 700; border: none; padding: 12px 32px; border-radius: 6px; transition: background 0.2s, color 0.2s; text-decoration: none; display: inline-block; }
    .btn-cta-white:hover { background: #00c8ff; color: #fff; }
    .btn-cta-outline { border: 2px solid rgba(255,255,255,0.7); color: #fff; font-weight: 600; background: transparent; padding: 11px 30px; border-radius: 6px; transition: all 0.2s; text-decoration: none; display: inline-block; }
    .btn-cta-outline:hover { background: #fff; color: #0a2a4a; }
</style>


<!-- HERO -->
<section class="page-hero">
    <div class="container position-relative">
        <nav aria-label="breadcrumb" class="mb-3">
            <ol class="breadcrumb mb-0" style="background:transparent; padding:0;">
                <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                <li class="breadcrumb-item"><a href="#">Software Products</a></li>
                <li class="breadcrumb-item active">AMDAR System</li>
            </ol>
        </nav>
        <div class="d-flex align-items-center gap-3 flex-wrap mb-3">
            <h1 class="mb-0">AMDAR System</h1>
            <span class="wmo-badge"><i class="bi bi-patch-check-fill"></i> WMO BUFR Compliant</span>
        </div>
        <p class="lead">A fully automated Aircraft Meteorological Data Relay system — collecting, processing and distributing high-resolution atmospheric profile data from commercial aircraft directly into NWP models and operational forecasting workflows.</p>
    </div>
</section>


<!-- CAROUSEL -->
<section class="section bg-white">
    <div class="container">
        <div id="amdarCarousel" class="carousel slide shadow-sm" data-bs-ride="carousel" data-bs-interval="4500">
            <div class="carousel-indicators">
                <button type="button" data-bs-target="#amdarCarousel" data-bs-slide-to="0" class="active"></button>
                <button type="button" data-bs-target="#amdarCarousel" data-bs-slide-to="1"></button>
                <button type="button" data-bs-target="#amdarCarousel" data-bs-slide-to="2"></button>
            </div>
            <div class="carousel-inner">

                <!-- ════ SLIDE 1 — REPLACE src with your uploaded image ════ -->
                <div class="carousel-item active">
                    <img src="/images/amdar-system.jpg"
                         class="d-block w-100"
                         alt="AMDAR System"
                         onerror="this.parentElement.innerHTML='<div class=\'img-placeholder\' style=\'height:420px;border-radius:0;\'><i class=\'bi bi-image\'></i><span>Replace src with your image path</span><small>/images/amdar-system.jpg</small></div>'">
                    <div class="carousel-caption d-none d-md-block">
                        <h5>AMDAR Ground Processing System</h5>
                        <p>Automated collection and processing of aircraft meteorological observations</p>
                    </div>
                </div>

                <div class="carousel-item">
                    <img src="/images/contentslide2.png" class="d-block w-100" alt="AMDAR BUFR Processing">
                    <div class="carousel-caption d-none d-md-block">
                        <h5>WMO BUFR Encoding &amp; Distribution</h5>
                        <p>Compliant bulletin generation and multi-channel GTS distribution</p>
                    </div>
                </div>

                <div class="carousel-item">
                    <img src="/images/contentslide1.png" class="d-block w-100" alt="AMDAR WebGIS Display">
                    <div class="carousel-caption d-none d-md-block">
                        <h5>WebGIS Real-Time Display</h5>
                        <p>Aircraft observations visualized alongside NWP and in-situ data</p>
                    </div>
                </div>

            </div>
            <button class="carousel-control-prev" type="button" data-bs-target="#amdarCarousel" data-bs-slide="prev"><span class="carousel-control-prev-icon"></span></button>
            <button class="carousel-control-next" type="button" data-bs-target="#amdarCarousel" data-bs-slide="next"><span class="carousel-control-next-icon"></span></button>
        </div>
    </div>
</section>


<!-- WHAT IS AMDAR -->
<section class="section">
    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-lg-6">
                <span class="sec-label">About the AMDAR System</span>
                <h2>What is the IES AMDAR System?</h2>
                <div class="overview-highlight mb-4">
                    The IES AMDAR System is a complete ground-based solution for the <strong>automated collection, encoding and distribution of Aircraft Meteorological Data Relay (AMDAR) observations</strong>. It captures data transmitted by commercial aircraft, processes it to WMO standards, and delivers it to NWP centres, forecast offices and real-time display platforms.
                </div>
                <p class="text-muted">
                    Working with partner Nudhum, IES delivered the AMDAR system for the National Centre for Meteorology (<strong>NCM</strong>) of Saudi Arabia. The system captures and transmits meteorological data from aircraft platforms — including Saudi Arabian Airlines (Saudia) — encoding it into <strong>WMO AMDAR format and WMO BUFR bulletins</strong> for NWP model integration and real-time display.
                </p>
                <p class="text-muted">
                    AMDAR provides high-resolution vertical profiles of wind, temperature and humidity across all flight phases — take-off, ascent, cruise and descent — filling critical gaps in the upper-air observation network that radiosondes and satellites alone cannot cover.
                </p>
            </div>
            <div class="col-lg-6">

                <!-- ════════════════════════════════════════════════════
                     IMAGE PLACEHOLDER
                     Replace the src below with your uploaded image path
                     e.g. src="/images/amdar-diagram.jpg"
                ════════════════════════════════════════════════════ -->
                <div class="img-placeholder">
                    
                <img src="images/amdar-overview.png"
                 class="img-fluid rounded shadow-sm"
                 style="height:400px; width:100%; object-fit:cover;"
                 alt="AMDAR System GUI">

                </div>

            </div>
        </div>
    </div>
</section>


<!-- DATA FLOW -->
<section class="section projects">
    <div class="container">
        <div class="text-center mb-4">
            <span class="sec-label">End-to-End Architecture</span>
            <h2>AMDAR Data Pipeline</h2>
            <p class="text-muted" style="max-width:600px; margin:0 auto;">The IES AMDAR System manages the complete observation pipeline — from raw aircraft transmission to operational model ingestion and WebGIS display.</p>
        </div>
        <div class="data-flow">
            <div class="flow-node">
                <i class="bi bi-airplane-fill"></i>
                <span>Aircraft ACARS Transmission</span>
            </div>
            <div class="flow-arrow"><i class="bi bi-arrow-right-short"></i></div>
            <div class="flow-node">
                <i class="bi bi-reception-4"></i>
                <span>Ground Station Reception</span>
            </div>
            <div class="flow-arrow"><i class="bi bi-arrow-right-short"></i></div>
            <div class="flow-node">
                <i class="bi bi-cpu"></i>
                <span>Decode &amp; QC Processing</span>
            </div>
            <div class="flow-arrow"><i class="bi bi-arrow-right-short"></i></div>
            <div class="flow-node">
                <i class="bi bi-file-code"></i>
                <span>WMO BUFR Encoding</span>
            </div>
            <div class="flow-arrow"><i class="bi bi-arrow-right-short"></i></div>
            <div class="flow-node">
                <i class="bi bi-cloud-upload"></i>
                <span>GTS / NWP Distribution</span>
            </div>
            <div class="flow-arrow"><i class="bi bi-arrow-right-short"></i></div>
            <div class="flow-node">
                <i class="bi bi-map"></i>
                <span>WebGIS Visualization</span>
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
                    <div class="stat-number">24/7</div>
                    <div class="stat-label">Continuous Automated Operation</div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="stat-item">
                    <div class="stat-number">WMO</div>
                    <div class="stat-label">BUFR Ed.4 Compliant Output</div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="stat-item">
                    <div class="stat-number">Multi</div>
                    <div class="stat-label">Airline &amp; Fleet Support</div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="stat-item">
                    <div class="stat-number">ISO</div>
                    <div class="stat-label">9001:2015 Certified Delivery</div>
                </div>
            </div>
        </div>
    </div>
</section>

-----------------------------------
<!-- OBSERVED PARAMETERS -->
------------------------------------
<section class="section bg-white">
    <div class="container">
        <div class="text-center mb-5">
            <span class="sec-label">Meteorological Coverage</span>
            <h2>Observed Parameters</h2>
            <p class="text-muted" style="max-width:580px; margin:0 auto;">The AMDAR system captures a comprehensive set of meteorological parameters across all phases of flight.</p>
        </div>
        <div class="d-flex flex-wrap justify-content-center">
            <span class="app-chip"><i class="bi bi-thermometer-half"></i> Air Temperature</span>
            <span class="app-chip"><i class="bi bi-wind"></i> Wind Speed &amp; Direction</span>
            <span class="app-chip"><i class="bi bi-moisture"></i> Relative Humidity (E-AMDAR)</span>
            <span class="app-chip"><i class="bi bi-layers"></i> Pressure Altitude</span>
            <span class="app-chip"><i class="bi bi-activity"></i> Turbulence Index</span>
            <span class="app-chip"><i class="bi bi-geo-alt"></i> Position &amp; Timestamp</span>
            <span class="app-chip"><i class="bi bi-cloud-lightning"></i> Icing Detection</span>
            <span class="app-chip"><i class="bi bi-speedometer2"></i> Aircraft Derived Wind</span>
        </div>
    </div>
</section>

<!--SLIDER-->


<section class="section projects">
    <div class="container">
        
     <div> <h2> <a class="icon-link icon-link-hover d-flex justify-content-center align-items-center" style="color: #052c65;
--bs-icon-link-transform: translate3d(0, -.125rem, 0);" 
        " href="#"> 
    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-airplane" viewBox="0 0 16 16">
  <path d="M6.428 1.151C6.708.591 7.213 0 8 0s1.292.592 1.572 1.151C9.861 1.73 10 2.431 10 3v3.691l5.17 2.585a1.5 1.5 0 0 1 .83 1.342V12a.5.5 0 0 1-.582.493l-5.507-.918-.375 2.253 1.318 1.318A.5.5 0 0 1 10.5 16h-5a.5.5 0 0 1-.354-.854l1.319-1.318-.376-2.253-5.507.918A.5.5 0 0 1 0 12v-1.382a1.5 1.5 0 0 1 .83-1.342L6 6.691V3c0-.568.14-1.271.428-1.849m.894.448C7.111 2.02 7 2.569 7 3v4a.5.5 0 0 1-.276.447l-5.448 2.724a.5.5 0 0 0-.276.447v.792l5.418-.903a.5.5 0 0 1 .575.41l.5 3a.5.5 0 0 1-.14.437L6.708 15h2.586l-.647-.646a.5.5 0 0 1-.14-.436l.5-3a.5.5 0 0 1 .576-.411L15 11.41v-.792a.5.5 0 0 0-.276-.447L9.276 7.447A.5.5 0 0 1 9 7V3c0-.432-.11-.979-.322-1.401C8.458 1.159 8.213 1 8 1s-.458.158-.678.599"/>
</svg> IES-AMDAR </a> </h2>  

        </div>
                     <div class="slider">
            <div class="slide active">
                <img src="/images/amdar-gui.jpg" alt="Product-1">
                <h2 class="slide-desc">Messages-Generation</h2>
            </div>

            <div class="slide">
                <img src="/images/amdar-gui2.png" alt="Product-2">
                <h2 class="slide-desc">Messages-Statistics</h2>
            </div>

            <div class="slide">
                <img src="/images/" alt="Product-3">
                <h2 class="slide-desc">Interactive-Display</h2>
            </div>
            </div>
            
           
            <button class="slide-btn prev">&#10094;</button>
            <button class="slide-btn next">&#10095;</button>
            
            </div>
    </div>
     
</section>


<!-- FEATURES GRID -->

<section class="section projects">
    <div class="container">
        <div class="text-center mb-5">
            <span class="sec-label">System Capabilities</span>
            <h2>AMDAR System Features</h2>
        </div>
        <div class="card-grid">

            <div class="card">
                <div class="card-icon"><i class="bi bi-reception-4" style="font-size:45px; color:#0055a5;"></i></div>
                <h3>Multi-Source Ingest</h3>
                <p>Receives raw ACARS AMDAR messages from multiple airline feeds simultaneously. Compatible with ARINC, SITA and direct airline data streams, handling all message types across take-off, climb, cruise, descent and landing phases.</p>
            </div>

            <div class="card">
                <div class="card-icon"><i class="bi bi-shield-check" style="font-size:45px; color:#0055a5;"></i></div>
                <h3>Quality Control Engine</h3>
                <p>Automated multi-level QC checks covering range validation, internal consistency, temporal and spatial buddy checks. Suspect reports are flagged and rejected before encoding, protecting NWP model data integrity.</p>
            </div>

            <div class="card">
                <div class="card-icon"><i class="bi bi-file-code" style="font-size:45px; color:#0055a5;"></i></div>
                <h3>WMO BUFR Encoding</h3>
                <p>Generates fully compliant WMO BUFR Edition 4 bulletins using current AMDAR BUFR templates. Also produces legacy TAC AMDAR bulletins for backward-compatible distribution — both formats available simultaneously.</p>
            </div>

            <div class="card">
                <div class="card-icon"><i class="bi bi-broadcast" style="font-size:45px; color:#0055a5;"></i></div>
                <h3>GTS &amp; Direct Distribution</h3>
                <p>Distributes encoded BUFR bulletins to the WMO Global Telecommunication System (GTS), NWP centres and forecast offices via FTP, SFTP and socket channels. Configurable distribution schedules and bulletin intervals.</p>
            </div>

            <div class="card">
                <div class="card-icon"><i class="bi bi-graph-up" style="font-size:45px; color:#0055a5;"></i></div>
                <h3>Real-Time WebGIS Display</h3>
                <p>Decoded AMDAR reports ingested directly into IES WebGIS — enabling forecasters to visualize aircraft vertical profiles, aircraft track maps and time-height cross-sections alongside radar, satellite and NWP model data.</p>
            </div>

            <div class="card">
                <div class="card-icon"><i class="bi bi-activity" style="font-size:45px; color:#0055a5;"></i></div>
                <h3>System Monitoring</h3>
                <p>Comprehensive real-time monitoring of all system components — ingest rates, processing throughput, QC statistics, BUFR generation status and distribution confirmations — with automated alerts for any pipeline interruption.</p>
            </div>

        </div>
    </div>
</section>


<!-- FULL FEATURE LIST + PROTOCOLS -->
<section class="section partners">
    <div class="container">
        <div class="row g-5">

            <div class="col-lg-6">
                <span class="sec-label">All Capabilities</span>
                <h2>Complete Feature List</h2>
                <ul class="feature-list mt-3">
                    <li>Automated reception of ACARS AMDAR messages from multiple airlines</li>
                    <li>Support for ARINC 620, SITA and direct airline data streams</li>
                    <li>Decoding of all flight-phase message types: takeoff, climb, cruise, descent, landing</li>
                    <li>Multi-level QC: range, consistency, buddy and climatological checks</li>
                    <li>WMO BUFR Edition 4 encoding — compliant with AMDAR BUFR templates</li>
                    <li>TAC AMDAR bulletin generation for backward compatibility</li>
                    <li>GTS distribution via FTP, SFTP and socket channels</li>
                    <li>Direct NWP data feed integration</li>
                    <li>Real-time WebGIS display: vertical profiles, track maps, cross-sections</li>
                    <li>Configurable bulletin generation intervals and distribution schedules</li>
                    <li>Enhanced humidity data support (E-AMDAR)</li>
                    <li>Turbulence and icing report handling</li>
                    <li>Multi-airline and multi-fleet configuration</li>
                    <li>Full observation archive and data retrieval</li>
                    <li>System health monitoring dashboard with automated alerts</li>
                    <li>WIS 2.0 ready for next-generation WMO data distribution</li>
                </ul>
            </div>

            <div class="col-lg-6">
                <span class="sec-label">Standards &amp; Formats</span>
                <h2>Supported Protocols</h2>
                <p class="text-muted mb-4">Built around international standards to ensure full interoperability with NWP centres and meteorological networks worldwide.</p>

                <div style="border-radius:10px; overflow:hidden; box-shadow:0 3px 16px rgba(0,50,100,0.09);">
                    <table class="protocol-table">
                        <thead>
                            <tr>
                                <th>Standard / Format</th>
                                <th>Description</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td><span class="proto-badge">WMO BUFR Ed.4</span></td>
                                <td>Primary output — fully GTS compliant AMDAR bulletins</td>
                            </tr>
                            <tr>
                                <td><span class="proto-badge">AMDAR TAC</span></td>
                                <td>Legacy alphanumeric code for backward-compatible distribution</td>
                            </tr>
                            <tr>
                                <td><span class="proto-badge">ACARS</span></td>
                                <td>Aircraft Communications Addressing and Reporting System datalink</td>
                            </tr>
                            <tr>
                                <td><span class="proto-badge">ARINC 620</span></td>
                                <td>Aircraft data communication specification for meteorological data</td>
                            </tr>
                            <tr>
                                <td><span class="proto-badge">WMO GTS</span></td>
                                <td>Global Telecommunication System for international data exchange</td>
                            </tr>
                            <tr>
                                <td><span class="proto-badge">E-AMDAR</span></td>
                                <td>Enhanced AMDAR with humidity profiling capability</td>
                            </tr>
                            <tr>
                                <td><span class="proto-badge">WIS 2.0</span></td>
                                <td>Next-generation WMO Information System — distribution ready</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>
</section>


<!-- DEPLOYMENT + PROVEN DEPLOYMENT -->
<section class="section bg-white">
    <div class="container">
        <div class="row g-5 align-items-start">

            <div class="col-lg-6">
                <span class="sec-label">Infrastructure</span>
                <h2>Deployment Options</h2>
                <p class="text-muted mb-4">The IES AMDAR System is delivered as a complete turnkey solution, configurable for national meteorological centres, civil aviation authorities and private operators.</p>
                <div class="d-flex flex-column gap-3">

                    <div class="deploy-card d-flex align-items-start gap-3">
                        <div style="font-size:1.8rem; color:#0055a5; flex-shrink:0;"><i class="bi bi-server"></i></div>
                        <div>
                            <h5>National Meteorological Centre</h5>
                            <p>On-premise installation at the national weather service data centre. Full integration with GTS, NWP model input systems and existing operational infrastructure. Includes FAT, SAT and on-site user training.</p>
                        </div>
                    </div>

                    <div class="deploy-card d-flex align-items-start gap-3">
                        <div style="font-size:1.8rem; color:#0055a5; flex-shrink:0;"><i class="bi bi-building"></i></div>
                        <div>
                            <h5>Civil Aviation Authority</h5>
                            <p>Co-located deployment at the CAA or ANSP data centre, with direct feeds from airline datalink providers. Data distributed to the national meteorological service and aviation forecast offices.</p>
                        </div>
                    </div>

                    <div class="deploy-card d-flex align-items-start gap-3">
                        <div style="font-size:1.8rem; color:#0055a5; flex-shrink:0;"><i class="bi bi-cloud"></i></div>
                        <div>
                            <h5>SaaS / Cloud</h5>
                            <p>Fully managed cloud-hosted service. No hardware investment required. Data delivered to the client's NWP systems via secure API and FTP. Monthly subscription model available.</p>
                        </div>
                    </div>

                </div>
            </div>

            <div class="col-lg-6">
                <span class="sec-label">Proven Deployment</span>
                <h2>AMDAR in Operation</h2>
                <div class="card mb-3">
                    <div class="card-icon"><i class="bi bi-globe2" style="font-size:45px; color:#0055a5;"></i></div>
                    <h3>Saudi Arabia — NCM</h3>
                    <p>Working with partner Nudhum, IES delivered a complete AMDAR system for the National Centre for Meteorology (NCM) of Saudi Arabia. The system captures and transmits meteorological data from aircraft platforms including Saudi Arabian Airlines (Saudia), encoding observations into WMO AMDAR format and WMO BUFR bulletins for direct NWP model integration and real-time WebGIS display across the kingdom.</p>
                </div>
                <div class="card">
                    <div class="card-icon"><i class="bi bi-airplane" style="font-size:45px; color:#0055a5;"></i></div>
                    <h3>Multi-Airline Scalability</h3>
                    <p>The system is designed to scale across all airline fleets operating within a country's airspace — from a single national carrier to the full complement of domestic and international operators — without changes to the core platform architecture.</p>
                </div>
            </div>

        </div>
    </div>
</section>


<!-- WEBGIS INTEGRATION -->
<section class="section projects">
    <div class="container">
        <div class="text-center mb-5">
            <span class="sec-label">Platform Integration</span>
            <h2>AMDAR within the IES WebGIS Suite</h2>
            <p class="text-muted" style="max-width:620px; margin:0 auto;">The AMDAR System feeds directly into the IES WebGIS visualization platform, making aircraft observations available alongside all other meteorological data sources in a single operational environment.</p>
        </div>
        <div class="card-grid">
            <div class="card">
                <div class="card-icon"><i class="bi bi-cloud-sun" style="font-size:45px; color:#0055a5;"></i></div>
                <h3>Met-WebGIS</h3>
                <p>AMDAR observations are decoded and ingested into Met-WebGIS alongside radar, satellite and NWP model data — enabling forecasters to visualize aircraft profiles in full meteorological context on a single platform.</p>
            </div>
            <div class="card">
                <div class="card-icon"><i class="bi bi-box" style="font-size:45px; color:#0055a5;"></i></div>
                <h3>3DV-Cube</h3>
                <p>Aircraft vertical profiles rendered in the IES 3DV-Cube module allow forecasters to explore AMDAR soundings in a fully interactive 3D environment alongside NWP model outputs and radar reflectivity.</p>
            </div>
            <div class="card">
                <div class="card-icon"><i class="bi bi-globe" style="font-size:45px; color:#0055a5;"></i></div>
                <h3>3D-Globe</h3>
                <p>Aircraft tracks and observation locations visualized on the IES 3D-Globe module — providing an at-a-glance situational view of AMDAR coverage density and recent flight paths across any region.</p>
            </div>
        </div>
    </div>
</section>


<!-- CTA -->
<section class="cta-band">
    <div class="container text-center">
        <h2 class="mb-3">Interested in the IES AMDAR System?</h2>
        <p class="mb-4" style="max-width:560px; margin:0 auto 32px;">
            Contact us to request a live demonstration, technical specifications or deployment information for your national meteorological centre or aviation authority.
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
