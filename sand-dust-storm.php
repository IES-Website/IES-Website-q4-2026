<?php include 'header.php'; ?>

<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
<style>
    .page-hero { background: linear-gradient(135deg, #1a0a00 0%, #3d1f00 60%, #8b4513 100%); padding: 56px 0 44px; position: relative; overflow: hidden; }
    .page-hero::after { content: ''; position: absolute; right: -60px; top: -60px; width: 340px; height: 340px; border-radius: 50%; border: 55px solid rgba(180,100,0,0.15); pointer-events: none; }
    .page-hero h1 { color: #fff; }
    .page-hero p.lead { color: rgba(255,255,255,0.80); max-width: 700px; }
    .breadcrumb-item a { color: #f0a500; text-decoration: none; }
    .breadcrumb-item.active { color: rgba(255,255,255,0.55); }
    .breadcrumb-item + .breadcrumb-item::before { color: rgba(255,255,255,0.35); }

    .sec-label { font-size: 0.72rem; font-weight: 700; letter-spacing: 3px; text-transform: uppercase; color: #c47a00; display: block; margin-bottom: 6px; }
    .overview-highlight { border-left: 5px solid #c47a00; background: #fff8e1; border-radius: 0 8px 8px 0; padding: 22px 26px; font-size: 1rem; line-height: 1.75; color: #222; }

    .ncm-badge { display: inline-flex; align-items: center; gap: 8px; background: #fff3cd; border: 1px solid #ffc107; border-radius: 6px; padding: 7px 14px; font-size: 0.82rem; font-weight: 700; color: #7a5800; }
    .ongoing-badge { display: inline-flex; align-items: center; gap: 8px; background: #fff3cd; border: 1px solid #ffc107; border-radius: 6px; padding: 7px 14px; font-size: 0.82rem; font-weight: 700; color: #7a5800; }

    /* IMAGE PLACEHOLDER */
    .img-placeholder { width: 100%; border-radius: 10px; background: #f5e6cc; border: 2px dashed #c47a00; display: flex; flex-direction: column; align-items: center; justify-content: center; min-height: 340px; color: #a06000; font-size: 0.88rem; gap: 10px; }
    .img-placeholder i { font-size: 2.5rem; color: #c47a00; }
    .img-placeholder span { font-weight: 600; }

    /* DATA FLOW */
    .data-flow { display: flex; align-items: center; flex-wrap: wrap; justify-content: center; gap: 0; margin: 32px 0; }
    .flow-node { background: #fff; border: 2px solid #f0c97a; border-radius: 10px; padding: 16px 14px; text-align: center; min-width: 100px; flex: 1; max-width: 140px; transition: border-color 0.2s, box-shadow 0.2s; }
    .flow-node:hover { border-color: #c47a00; box-shadow: 0 4px 16px rgba(180,100,0,0.15); }
    .flow-node i { font-size: 1.7rem; color: #c47a00; display: block; margin-bottom: 8px; }
    .flow-node span { font-size: 0.74rem; font-weight: 700; color: #3d1f00; display: block; line-height: 1.3; }
    .flow-arrow { font-size: 1.4rem; color: #f0c97a; padding: 0 2px; flex-shrink: 0; }

    .feature-list { list-style: none; padding: 0; margin: 0; }
    .feature-list li { padding: 9px 0 9px 30px; position: relative; font-size: 0.93rem; border-bottom: 1px solid #f5ead5; color: #333; }
    .feature-list li:last-child { border-bottom: none; }
    .feature-list li::before { content: none; font-family: 'Bootstrap Icons'; position: absolute; left: 0; top: 9px; color: #c47a00; font-size: 1rem; }

    .stats-band { background: linear-gradient(135deg, #3d1f00 0%, #8b4513 100%); padding: 48px 0; }
    .stat-item { text-align: center; color: #fff; }
    .stat-item .stat-number { font-size: 2.8rem; font-weight: 700; line-height: 1; color: #f0a500; }
    .stat-item .stat-label { font-size: 0.88rem; color: rgba(255,255,255,0.75); margin-top: 6px; }

    .deploy-card { border: 2px solid #f0c97a; border-radius: 10px; padding: 20px; background: #fff; transition: border-color 0.2s, box-shadow 0.2s; }
    .deploy-card:hover { border-color: #c47a00; box-shadow: 0 6px 22px rgba(180,100,0,0.15); }
    .deploy-card h5 { color: #3d1f00; font-weight: 700; margin-bottom: 8px; font-size: 0.97rem; }
    .deploy-card p { font-size: 0.88rem; color: #556; margin: 0; }

    .app-chip { display: inline-flex; align-items: center; gap: 8px; background: #fff; border: 1.5px solid #f0c97a; border-radius: 30px; padding: 8px 18px; font-size: 0.88rem; font-weight: 600; color: #3d1f00; transition: all 0.2s; margin: 5px 4px; }
    .app-chip:hover { background: #c47a00; color: #fff; border-color: #c47a00; }
    .app-chip i { color: #c47a00; }
    .app-chip:hover i { color: #fff; }

    /* CAROUSEL */
    #sdsCarousel .carousel-inner { border-radius: 10px; overflow: hidden; }
    #sdsCarousel .carousel-inner img { height: 420px; object-fit: cover; }
    #sdsCarousel .carousel-caption { background: linear-gradient(to top, rgba(61,31,0,0.90) 0%, transparent 100%); border-radius: 0 0 10px 10px; left: 0; right: 0; bottom: 0; padding: 20px 20px 16px; }

    /* PROTOCOL TABLE */
    .protocol-table { width: 100%; border-collapse: collapse; font-size: 0.9rem; }
    .protocol-table th { background: #3d1f00; color: #fff; padding: 12px 16px; text-align: left; font-weight: 600; }
    .protocol-table td { padding: 11px 16px; border-bottom: 1px solid #f5ead5; color: #445; vertical-align: top; }
    .protocol-table tr:last-child td { border-bottom: none; }
    .protocol-table tr:nth-child(even) td { background: #fffbf2; }
    .proto-badge { display: inline-block; font-size: 0.72rem; font-weight: 700; letter-spacing: 1px; text-transform: uppercase; background: #fff8e1; color: #c47a00; padding: 3px 9px; border-radius: 4px; }

    .cta-band { background: linear-gradient(135deg, #3d1f00 0%, #8b4513 100%); padding: 56px 0; }
    .cta-band h2 { color: #fff; }
    .cta-band p { color: rgba(255,255,255,0.80); }
    .btn-cta-white { background: #fff; color: #3d1f00; font-weight: 700; border: none; padding: 12px 32px; border-radius: 6px; transition: background 0.2s, color 0.2s; text-decoration: none; display: inline-block; }
    .btn-cta-white:hover { background: #f0a500; color: #fff; }
    .btn-cta-outline { border: 2px solid rgba(255,255,255,0.7); color: #fff; font-weight: 600; background: transparent; padding: 11px 30px; border-radius: 6px; transition: all 0.2s; text-decoration: none; display: inline-block; }
    .btn-cta-outline:hover { background: #fff; color: #3d1f00; }
</style>


<!-- HERO -->
<section class="page-hero">
    <div class="container position-relative">
        <nav aria-label="breadcrumb" class="mb-3">
            <ol class="breadcrumb mb-0" style="background:transparent; padding:0;">
                <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                <!--li class="breadcrumb-item"><a href="met-webgis.php">Met-WebGIS</a></li-->
                <li class="breadcrumb-item active">Sand &amp; Dust Storm Warning System</li>
            </ol>
        </nav>
        <div class="d-flex align-items-center gap-3 flex-wrap mb-3">
            <h1 class="mb-0">Sand &amp; Dust Storm Warning System</h1>
            
        </div>
        <p class="lead">A large-scale national monitoring and early warning platform — integrating 600 Automated Weather Stations, camera networks and LIDAR sensors to detect, track and alert on sand and dust storm events across Saudi Arabia in real time.</p>
    </div>
</section>


<!-- CAROUSEL -->
<section class="section bg-white">
    <div class="container">
        <div id="sdsCarousel" class="carousel slide shadow-sm" data-bs-ride="carousel" data-bs-interval="4500">
            <div class="carousel-indicators">
                <button type="button" data-bs-target="#sdsCarousel" data-bs-slide-to="0" class="active"></button>
                <button type="button" data-bs-target="#sdsCarousel" data-bs-slide-to="1"></button>
                <button type="button" data-bs-target="#sdsCarousel" data-bs-slide-to="2"></button>
            </div>
            <div class="carousel-inner">

                <!-- SLIDE 1 — replace src with your uploaded image -->
                <div class="carousel-item active">
                    <img src="/images/saudi-aws.jpg"
                         class="d-block w-100"
                         alt="Sand and Dust Storm AWS Network"
                         onerror="this.parentElement.innerHTML='<div style=\'height:420px;background:#f5e6cc;display:flex;align-items:center;justify-content:center;flex-direction:column;gap:10px;color:#a06000;\'><i class=\'bi bi-image\' style=\'font-size:2.5rem;color:#c47a00;\'></i><span style=\'font-weight:600;\'>Replace with your image — /images/saudi-aws.jpg</span></div>'">
                    <div class="carousel-caption d-none d-md-block">
                        <h5>600-Station AWS Network</h5>
                        <p>Nationwide automated weather station deployment for real-time dust monitoring</p>
                    </div>
                </div>

                <!-- SLIDE 2 — replace src with your uploaded image -->
                <div class="carousel-item">
                    <img src="/images/saudi-lidar.jpg"
                         class="d-block w-100"
                         alt="LIDAR Dust Detection"
                         onerror="this.parentElement.innerHTML='<div style=\'height:420px;background:#f5e6cc;display:flex;align-items:center;justify-content:center;flex-direction:column;gap:10px;color:#a06000;\'><i class=\'bi bi-image\' style=\'font-size:2.5rem;color:#c47a00;\'></i><span style=\'font-weight:600;\'>Replace with your image — /images/saudi-lidar.jpg</span></div>'">
                    <div class="carousel-caption d-none d-md-block">
                        <h5>Mobile LIDAR Sensors</h5>
                        <p>Aerosol detection and dust layer profiling across key corridors</p>
                    </div>
                </div>

                <!-- SLIDE 3 — WebGIS dashboard placeholder -->
                <div class="carousel-item">
                    <img src="/images/contentslide1.png" class="d-block w-100" alt="WebGIS Dashboard">
                    <div class="carousel-caption d-none d-md-block">
                        <h5>WebGIS Monitoring Dashboard</h5>
                        <p>Real-time data acquisition, processing and alert management</p>
                    </div>
                </div>

            </div>
            <button class="carousel-control-prev" type="button" data-bs-target="#sdsCarousel" data-bs-slide="prev"><span class="carousel-control-prev-icon"></span></button>
            <button class="carousel-control-next" type="button" data-bs-target="#sdsCarousel" data-bs-slide="next"><span class="carousel-control-next-icon"></span></button>
        </div>
    </div>
</section>


<!-- WHAT IS THE SYSTEM -->
<section class="section">
    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-lg-6">
                <span class="sec-label">About the System</span>
                <h2>What is the Sand &amp; Dust Storm Warning System?</h2>
                <div class="overview-highlight mb-4">
                    A large-scale project for the National Centre for Meteorology (<strong>NCM</strong>) of Saudi Arabia, the system will upon completion comprise <strong>600 Automated Weather Stations (AWSs), 600 cameras and 4 LIDAR systems</strong> measuring various atmospheric parameters and transmitting data to a central location.
                </div>
                <p class="text-muted">
                    IES software handles data collection, processing and alarm generation — with alerts delivered directly to mobile phones. A dedicated mobile application provides the public with real-time route mapping and dust condition visibility across the kingdom's major highways, enabling drivers, authorities and emergency services to respond rapidly to deteriorating visibility and air quality caused by sand and dust events.
                </p>
                <p class="text-muted">
                    The system integrates hardware from multiple sensor types into a single WebGIS-based operational platform, providing the NCM with complete situational awareness of dust and sand storm events as they develop and move across the country.
                </p>
            </div>
            <div class="col-lg-6">

                <!-- ════════════════════════════════════════════════════
                     IMAGE PLACEHOLDER
                     Upload your image then replace this entire div with:
                     <img src="/images/YOUR-IMAGE.jpg" class="img-fluid rounded shadow-sm">
                ════════════════════════════════════════════════════ -->
                <div class="img-placeholder">
                    
                <img src="images/system-SDS.png"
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
            <h2>System Data Pipeline</h2>
            <p class="text-muted" style="max-width:620px; margin:0 auto;">Sensor data from 600+ field stations flows through the IES platform — processed, analysed and distributed to operators and the public in real time.</p>
        </div>
        <div class="data-flow">
            <div class="flow-node">
                <i class="bi bi-broadcast-pin"></i>
                <span>AWS + Camera + LIDAR Sensors</span>
            </div>
            <div class="flow-arrow"><i class="bi bi-arrow-right-short"></i></div>
            <div class="flow-node">
                <i class="bi bi-cloud-upload"></i>
                <span>Data Transmission to Central Server</span>
            </div>
            <div class="flow-arrow"><i class="bi bi-arrow-right-short"></i></div>
            <div class="flow-node">
                <i class="bi bi-cpu"></i>
                <span>WebGIS Processing &amp; QC</span>
            </div>
            <div class="flow-arrow"><i class="bi bi-arrow-right-short"></i></div>
            <div class="flow-node">
                <i class="bi bi-bell-fill"></i>
                <span>Alarm Generation</span>
            </div>
            <div class="flow-arrow"><i class="bi bi-arrow-right-short"></i></div>
            <div class="flow-node">
                <i class="bi bi-phone"></i>
                <span>Mobile App &amp; NMS Alerts</span>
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
                    <div class="stat-number">600</div>
                    <div class="stat-label">Automated Weather Stations</div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="stat-item">
                    <div class="stat-number">600</div>
                    <div class="stat-label">Camera Units</div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="stat-item">
                    <div class="stat-number">4</div>
                    <div class="stat-label">LIDAR Systems</div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="stat-item">
                    <div class="stat-number">24/7</div>
                    <div class="stat-label">Real-Time Monitoring</div>
                </div>
            </div>
        </div>
    </div>
</section>


<!-- SENSOR TYPES -->
<section class="section bg-white">
    <div class="container">
        <div class="text-center mb-5">
            <span class="sec-label">Field Infrastructure</span>
            <h2>Sensor Network &amp; Measured Parameters</h2>
            <p class="text-muted" style="max-width:580px; margin:0 auto;">Each station in the network captures a comprehensive set of atmospheric and visibility parameters critical for sand and dust storm detection.</p>
        </div>
        <div class="d-flex flex-wrap justify-content-center mb-4">
            <span class="app-chip"><i class="bi bi-wind"></i> Wind Speed &amp; Direction</span>
            <span class="app-chip"><i class="bi bi-thermometer-half"></i> Air Temperature</span>
            <span class="app-chip"><i class="bi bi-moisture"></i> Relative Humidity</span>
            <span class="app-chip"><i class="bi bi-eye"></i> Visibility</span>
            <span class="app-chip"><i class="bi bi-layers"></i> Atmospheric Pressure</span>
            <span class="app-chip"><i class="bi bi-broadcast-pin"></i> Aerosol &amp; Dust Concentration</span>
            <span class="app-chip"><i class="bi bi-camera-video"></i> Visual Camera Feed</span>
            <span class="app-chip"><i class="bi bi-bar-chart-line"></i> LIDAR Dust Layer Profiling</span>
        </div>
    </div>
</section>


<!-- FEATURES GRID -->
<section class="section projects">
    <div class="container">
        <div class="text-center mb-5">
            <span class="sec-label">Platform Capabilities</span>
            <h2>System Features</h2>
        </div>
        <div class="card-grid">

            <div class="card">
                <div class="card-icon"><i class="bi bi-hdd-network" style="font-size:45px; color:#c47a00;"></i></div>
                <h3>Data Acquisition &amp; Telemetry</h3>
                <p>Continuous automated data collection from 600 AWS stations, 600 cameras and 4 LIDAR systems. All sensor data transmitted to a central processing server with configurable acquisition intervals and redundant communications paths.</p>
            </div>

            <div class="card">
                <div class="card-icon"><i class="bi bi-map" style="font-size:45px; color:#c47a00;"></i></div>
                <h3>WebGIS Monitoring Dashboard</h3>
                <p>Real-time geospatial display of all sensor observations on the IES WebGIS platform — including station status maps, visibility contours, dust concentration overlays and LIDAR aerosol profiles displayed across the national highway network.</p>
            </div>

            <div class="card">
                <div class="card-icon"><i class="bi bi-bell-fill" style="font-size:45px; color:#c47a00;"></i></div>
                <h3>Automated Alarm Generation</h3>
                <p>Configurable threshold-based alarm generation for dust concentration, visibility degradation and wind speed exceedances. Alarms delivered directly to NCM operators, civil authorities and the public via the mobile application in real time.</p>
            </div>

            <div class="card">
                <div class="card-icon"><i class="bi bi-phone" style="font-size:45px; color:#c47a00;"></i></div>
                <h3>Public Mobile Application</h3>
                <p>A dedicated mobile app provides the public and transport operators with real-time route mapping and dust condition visibility across major highways. Users receive push alerts for deteriorating conditions along their planned routes.</p>
            </div>

            <div class="card">
                <div class="card-icon"><i class="bi bi-broadcast-pin" style="font-size:45px; color:#c47a00;"></i></div>
                <h3>LIDAR Dust Profiling</h3>
                <p>Four mobile LIDAR systems provide vertical aerosol profiling — detecting the height, density and movement of dust layers. LIDAR data is integrated with AWS observations and camera feeds to provide a complete three-dimensional picture of each event.</p>
            </div>

            <div class="card">
                <div class="card-icon"><i class="bi bi-camera-video" style="font-size:45px; color:#c47a00;"></i></div>
                <h3>Camera Network Integration</h3>
                <p>600 cameras co-located with AWS stations provide visual confirmation of dust and sand storm events. Camera feeds are integrated into the WebGIS platform, enabling operators to visually verify conditions and assess visibility levels at any station.</p>
            </div>

        </div>
    </div>
</section>


<!-- FULL FEATURE LIST + HARDWARE -->
<section class="section partners">
    <div class="container">
        <div class="row g-5">

            <div class="col-lg-6">
                <span class="sec-label">All Capabilities</span>
                <h2>Complete Feature List</h2>
                <ul class="feature-list mt-3">
                    <li>600 Automated Weather Stations measuring atmospheric parameters</li>
                    <li>600 co-located cameras for visual event confirmation</li>
                    <li>4 mobile LIDAR systems for aerosol and dust layer profiling</li>
                    <li>Centralized data acquisition and telemetry management</li>
                    <li>WebGIS real-time geospatial display of all sensor data</li>
                    <li>Configurable alarm thresholds for visibility, dust and wind</li>
                    <li>Automated alarm generation and multi-channel alert distribution</li>
                    <li>Direct mobile phone alert delivery to operators and public</li>
                    <li>Public mobile application with real-time route dust mapping</li>
                    <li>Highway visibility condition display across major road corridors</li>
                    <li>Station health monitoring and fault detection</li>
                    <li>Historical event archive and data retrieval</li>
                    <li>Integration with NCM NWP models for dust storm forecasting</li>
                    <li>Dust concentration contour mapping and trend analysis</li>
                </ul>
            </div>

            <div class="col-lg-6">
                <span class="sec-label">Hardware Components</span>
                <h2>Network Infrastructure</h2>
                <p class="text-muted mb-4">The system integrates three complementary sensor technologies to provide comprehensive sand and dust storm monitoring coverage across the kingdom.</p>

                <div style="border-radius:10px; overflow:hidden; box-shadow:0 3px 16px rgba(0,50,100,0.09);">
                    <table class="protocol-table">
                        <thead>
                            <tr>
                                <th>Component</th>
                                <th>Quantity &amp; Role</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td><span class="proto-badge">AWS Units</span></td>
                                <td>600 stations measuring wind, temperature, humidity, pressure, visibility and dust concentration</td>
                            </tr>
                            <tr>
                                <td><span class="proto-badge">Cameras</span></td>
                                <td>600 units co-located with AWSs for visual confirmation of conditions and visibility assessment</td>
                            </tr>
                            <tr>
                                <td><span class="proto-badge">LIDAR Systems</span></td>
                                <td>4 mobile units providing vertical aerosol and dust layer profiling at key locations</td>
                            </tr>
                            <tr>
                                <td><span class="proto-badge">Central Server</span></td>
                                <td>IES WebGIS processing hub for data ingestion, QC, alarm generation and distribution</td>
                            </tr>
                            <tr>
                                <td><span class="proto-badge">Mobile App</span></td>
                                <td>Public-facing application for real-time route dust mapping and push alert delivery</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>
</section>


<!-- PROJECT STATUS -->
<section class="section bg-white">
    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-lg-6 order-lg-2">
                <span class="sec-label">Project Status</span>
                <h2>Ongoing Deployment — Saudi Arabia NCM</h2>
                <p class="text-muted">
                    This large-scale project is currently underway for the <strong>National Centre for Meteorology (NCM) of Saudi Arabia</strong>. Upon completion, it will represent one of the most comprehensive sand and dust storm monitoring networks deployed anywhere in the world.
                </p>
                <p class="text-muted">
                    The system directly addresses a critical public safety need in the Arabian Peninsula, where sudden sand and dust storms cause significant disruptions to road transport, aviation and daily life — and can develop rapidly with little warning across vast desert terrain.
                </p>
                <ul class="feature-list mt-3">
                    <li>Client: National Centre for Meteorology (NCM), Saudi Arabia</li>
                    <li>Status: Ongoing deployment</li>
                    <li>Coverage: Kingdom-wide highway and desert corridor network</li>
                    <li>Software: IES WebGIS platform with custom alarm management</li>
                    <li>Public-facing: Dedicated mobile application for drivers and the public</li>
                </ul>
            </div>
            <div class="col-lg-6 order-lg-1">

                <!-- ════════════════════════════════════════════════════
                     SECOND IMAGE PLACEHOLDER
                     Replace with your uploaded image when ready
                ════════════════════════════════════════════════════ -->

                <img src="images/SWM-Image.png"
                     class="img-fluid rounded shadow-sm"
                     alt="Sand and dust WebGIS"
                 style="height:400px; width:100%; object-fit:cover;">
                 
                                                 </div>
                <!--div class="img-placeholder">
                    <i class="bi bi-image"></i>
                    <span>Upload a second image here</span>
                    <small>Replace this div with: &lt;img src="images/SWM-Image.png" 
                        class="img-fluid rounded shadow-sm"&gt;</small>
            </div-->

            </div>
        </div>
    </div>
</section>


<!-- WEBGIS INTEGRATION -->
<section class="section projects">
    <div class="container">
        <div class="text-center mb-5">
            <span class="sec-label">Platform Integration</span>
            <h2>Powered by IES WebGIS</h2>
            <p class="text-muted" style="max-width:620px; margin:0 auto;">The Sand &amp; Dust Storm Warning System is built on the IES WebGIS platform — the same proven technology deployed for national weather services across more than 12 countries.</p>
        </div>
        <div class="card-grid">
            <div class="card">
                <div class="card-icon"><i class="bi bi-cloud-sun" style="font-size:45px; color:#c47a00;"></i></div>
                <h3>Met-WebGIS Core</h3>
                <p>The system is built on Met-WebGIS — providing the data ingest, geospatial rendering, alert management and web publishing capabilities that form the operational backbone of the monitoring platform.</p>
            </div>
            <div class="card">
                <div class="card-icon"><i class="bi bi-globe" style="font-size:45px; color:#c47a00;"></i></div>
                <h3>3D-Globe Visualization</h3>
                <p>Dust storm event tracks and sensor observation coverage displayed on the IES 3D-Globe — providing operators and NCM forecasters with a broad situational awareness view of developing events across the region.</p>
            </div>
            <div class="card">
                <div class="card-icon"><i class="bi bi-phone" style="font-size:45px; color:#c47a00;"></i></div>
                <h3>Mobile App Integration</h3>
                <p>Alarm outputs from the WebGIS platform feed directly into the public mobile application, providing drivers and citizens with real-time dust condition maps and push notifications for high-risk route segments.</p>
            </div>
        </div>
    </div>
</section>


<!-- CTA -->
<section class="cta-band">
    <div class="container text-center">
        <h2 class="mb-3">Interested in a Sand &amp; Dust Storm Warning System?</h2>
        <p class="mb-4" style="max-width:560px; margin:0 auto 32px;">
            Contact us to learn more about our dust and sand storm monitoring capabilities, or to discuss how IES can design a similar system for your national meteorological service or civil protection agency.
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
