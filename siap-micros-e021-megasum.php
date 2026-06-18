<?php include 'header.php'; ?>
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
<style>
    .page-hero{background:linear-gradient(135deg,#1a0a2e 0%,#2d1b69 60%,#5c3d99 100%);padding:56px 0 44px;position:relative;overflow:hidden}
    .page-hero::after{content:'';position:absolute;right:-60px;top:-60px;width:340px;height:340px;border-radius:50%;pointer-events:none;border:55px solid rgba(120,80,200,0.12)}
    .page-hero h1{color:#fff}.page-hero p.lead{color:rgba(255,255,255,0.80);max-width:660px}
    .breadcrumb-item a{color:#c9b8ff;text-decoration:none}.breadcrumb-item.active{color:rgba(255,255,255,0.55)}
    .breadcrumb-item+.breadcrumb-item::before{color:rgba(255,255,255,0.35)}
    .sec-label{font-size:.72rem;font-weight:700;letter-spacing:3px;text-transform:uppercase;color:#6f42c1;display:block;margin-bottom:6px}
    .overview-highlight{border-left:5px solid #5c3d99;background:#f0ebff;border-radius:0 8px 8px 0;padding:22px 26px;font-size:1rem;line-height:1.75;color:#222}
    .feature-list{list-style:none;padding:0;margin:0}
    .feature-list li{padding:9px 0 9px 30px;position:relative;font-size:.93rem;border-bottom:1px solid #ede8f8;color:#333}
    .feature-list li:last-child{border-bottom:none}
    .feature-list li::before{content:'\F26E';font-family:'Bootstrap Icons';position:absolute;left:0;top:9px;color:#5c3d99;font-size:1rem}
    .spec-table{width:100%;border-collapse:collapse;font-size:.9rem;border-radius:8px;overflow:hidden}
    .spec-table th{background:#2d1b69;color:#fff;padding:11px 16px;text-align:left;font-weight:600}
    .spec-table td{padding:10px 16px;border-bottom:1px solid #e0d8f4;color:#445}
    .spec-table tr:last-child td{border-bottom:none}
    .spec-table tr:nth-child(even) td{background:#f5f0ff}
    .partner-badge{display:inline-flex;align-items:center;gap:8px;background:#f0ebff;border:1px solid #6f42c1;border-radius:6px;padding:7px 14px;font-size:.82rem;font-weight:700;color:#3d1f8c;margin-bottom:16px}
    .img-placeholder { width: 100%; border-radius: 10px; background: linear-gradient(135deg, #dce8f0 0%, #b8d9ee 100%); border: none; display: flex; flex-direction: column; align-items: center; justify-content: center; min-height: 340px; color: #5a87a8; font-size: 0.88rem; gap: 10px; }
    .img-placeholder i { font-size: 2.5rem; color: #87b8d8;}
    .img-placeholder img { width: 100%; height: 100%; display: block;}

    /* Interface cards */
    .iface-card{background:#fff;border-radius:10px;box-shadow:0 3px 16px rgba(60,30,120,0.09);padding:22px 20px;height:100%;border-top:4px solid #5c3d99;transition:transform 0.22s,box-shadow 0.22s}
    .iface-card:hover{transform:translateY(-4px);box-shadow:0 10px 28px rgba(92,61,153,0.16)}
    .iface-card .iface-icon{font-size:2rem;color:#5c3d99;margin-bottom:10px;display:block}
    .iface-card h5{font-size:.97rem;font-weight:700;color:#2d1b69;margin-bottom:4px}
    .iface-card p{font-size:.83rem;color:#778;margin:0;line-height:1.55}

    /* Protocol chips */
    .proto-chip{display:inline-flex;align-items:center;gap:7px;background:#f0ebff;border:1.5px solid #c9b8ff;border-radius:30px;padding:7px 15px;font-size:.84rem;font-weight:600;color:#3d1f8c;margin:4px 3px;transition:all .2s}
    .proto-chip:hover{background:#5c3d99;color:#fff;border-color:#5c3d99}
    .proto-chip i{color:#5c3d99}
    .proto-chip:hover i{color:#fff}

    /* Stats band */
    .stats-band{background:linear-gradient(135deg,#1a0a2e 0%,#5c3d99 100%);padding:44px 0}
    .stat-item{text-align:center;color:#fff}
    .stat-item .stat-number{font-size:2.4rem;font-weight:700;line-height:1;color:#c9b8ff}
    .stat-item .stat-label{font-size:.85rem;color:rgba(255,255,255,0.75);margin-top:6px}

    /* Highlight boxes */
    .hw-box{background:#fff;border-radius:10px;box-shadow:0 3px 16px rgba(60,30,120,0.09);padding:24px;border-left:4px solid #5c3d99;margin-bottom:16px}
    .hw-box h5{font-size:.97rem;font-weight:700;color:#2d1b69;margin-bottom:6px}
    .hw-box p{font-size:.86rem;color:#556;margin:0;line-height:1.6}

    .cta-band{background:linear-gradient(135deg,#1a0a2e 0%,#5c3d99 100%);padding:56px 0}
    .cta-band h2{color:#fff}.cta-band p{color:rgba(255,255,255,0.80)}
    .btn-cta-white{background:#fff;color:#2d1b69;font-weight:700;border:none;padding:12px 32px;border-radius:6px;transition:background .2s,color .2s;text-decoration:none;display:inline-block}
    .btn-cta-white:hover{background:#c9b8ff;color:#1a0a2e}
    .btn-cta-outline{border:2px solid rgba(255,255,255,0.7);color:#fff;font-weight:600;background:transparent;padding:11px 30px;border-radius:6px;transition:all .2s;text-decoration:none;display:inline-block}
    .btn-cta-outline:hover{background:#fff;color:#2d1b69}
</style>

<section class="page-hero">
    <div class="container position-relative">
        <nav aria-label="breadcrumb" class="mb-3">
            <ol class="breadcrumb mb-0" style="background:transparent;padding:0;">
                <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                <li class="breadcrumb-item"><a href="instruments-and-sensors.php">Instruments &amp; Sensors</a></li>
                <li class="breadcrumb-item"><a href="info-electronics-systems-Featued-Products.php">Solutions by Application</a></li>
                <li class="breadcrumb-item active">e021 MegaSUM</li>
            </ol>
        </nav>
        <div class="d-flex align-items-center gap-3 flex-wrap mb-3">
            <span class="partner-badge"><i class="bi bi-building"></i> Datalogger</span>
        </div>
        <h1 class="mb-3">e021 MegaSUM Datalogger</h1>
        <p class="lead">A high-performance 32-bit datalogger built for demanding environmental monitoring networks — combining a Cortex-M4 processor, flexible multi-protocol connectivity and industrial-grade ruggedness for reliable operation across the harshest field conditions.</p>
    </div>
</section>

<!-- OVERVIEW -->
<section class="section bg-white">
    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-lg-6">
                <span class="sec-label">Overview</span>
                <h2>e021 MegaSUM Datalogger</h2>
                <div class="overview-highlight mb-4">
                    The e021 MegaSUM is a <strong>professional environmental datalogger</strong> built around a 32-bit ARM Cortex-M4 processor running FreeRTOS — delivering the processing power and real-time scheduling needed for complex, multi-sensor monitoring networks. With an extensive suite of physical interfaces, telemetry protocols and rugged construction, it serves as the intelligent hub of any demanding monitoring installation.
                </div>
                <h5 style="color:#2d1b69;font-weight:700;margin-bottom:12px;">Key Features</h5>
                <ul class="feature-list">
                    <li>32-bit ARM Cortex-M4 with FreeRTOS — real-time, low-power operation</li>
                    <li>16 Mb internal flash + optional microSD for extended data storage</li>
                    <li>RS232, RS485, SDI-12, Ethernet, USB, Wi-Fi and Bluetooth interfaces</li>
                    <li>Optional integrated 4G/5G modem for cellular telemetry</li>
                    <li>Supports Modbus RTU/TCP, SDI-12, TCP/IP, FTP, SMS and UDP</li>
                    <li>Operates from –40 to +60 °C at up to 99% RH</li>
                </ul>
            </div>
            <div class="col-lg-6">
                <!-- Replace with: <img src="/images/products/siap-micros-e021-megasum.jpg" class="img-fluid rounded shadow-sm"> -->
                <div class="img-placeholder">
                   <div class="img-placeholder">
                     <img src="images/Siap-Micros/SIAP+MICROS-e021-MegaSUM.png" class="img-fluid rounded shadow-sm">
                </div>
            </div>
        </div>
    </div>
</section>

<!-- INTERFACE CARDS -->
<section class="section" style="background:#f7f4ff;">
    <div class="container">
        <div class="text-center mb-5">
            <span class="sec-label">Connectivity</span>
            <h2>Every Interface You Need</h2>
            <p class="text-muted" style="max-width:580px;margin:0 auto;">The MegaSUM integrates the full range of interfaces used across meteorological, hydrological and environmental monitoring — from legacy serial sensors to modern IP networks and wireless links.</p>
        </div>
        <div class="card-grid">

            <div class="iface-card">
                <i class="bi bi-usb-plug-fill iface-icon"></i>
                <h5>RS232 / RS485</h5>
                <p>Serial interfaces for legacy and modern meteorological sensors. RS485 supports multi-drop sensor buses for compact wiring in dense installations.</p>
            </div>

            <div class="iface-card">
                <i class="bi bi-broadcast-pin iface-icon"></i>
                <h5>SDI-12</h5>
                <p>Industry-standard SDI-12 interface for environmental sensors — direct compatibility with the majority of meteorological, hydrological and soil sensors in the field.</p>
            </div>

            <div class="iface-card">
                <i class="bi bi-ethernet iface-icon"></i>
                <h5>Ethernet</h5>
                <p>Wired LAN connectivity for high-reliability data transfer, firmware updates and remote management in networked station deployments.</p>
            </div>

            <div class="iface-card">
                <i class="bi bi-wifi iface-icon"></i>
                <h5>Wi-Fi</h5>
                <p>Integrated Wi-Fi for flexible wireless network connectivity — ideal for campus deployments, urban monitoring networks and sites with local wireless infrastructure.</p>
            </div>

            <div class="iface-card">
                <i class="bi bi-bluetooth iface-icon"></i>
                <h5>Bluetooth</h5>
                <p>Short-range Bluetooth for local configuration, diagnostics and data download without physical access to the logger enclosure.</p>
            </div>

            <div class="iface-card">
                <i class="bi bi-sim-fill iface-icon"></i>
                <h5>4G / 5G Modem (Optional)</h5>
                <p>Optional integrated cellular modem extends the MegaSUM to remote locations with no local network infrastructure — delivering data over 4G LTE or 5G networks.</p>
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
                    <div class="stat-number">32-bit</div>
                    <div class="stat-label">Cortex-M4 Processor</div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="stat-item">
                    <div class="stat-number">7+</div>
                    <div class="stat-label">Physical Interfaces</div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="stat-item">
                    <div class="stat-number">100°C</div>
                    <div class="stat-label">Operating Temperature Range</div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="stat-item">
                    <div class="stat-number">6</div>
                    <div class="stat-label">Telemetry Protocols</div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- SPECS + PROTOCOLS -->
<section class="section bg-white">
    <div class="container">
        <div class="row g-5">
            <div class="col-lg-6">
                <span class="sec-label">Specifications</span>
                <h2>Technical Specifications</h2>
                <div style="border-radius:10px;overflow:hidden;box-shadow:0 3px 16px rgba(60,30,120,0.09);margin-top:20px;">
                    <table class="spec-table">
                        <thead><tr><th>Parameter</th><th>Specification</th></tr></thead>
                        <tbody>
                            <tr><td>Processor</td><td>32-bit ARM Cortex-M4</td></tr>
                            <tr><td>Operating System</td><td>FreeRTOS (real-time, low-power)</td></tr>
                            <tr><td>Internal Flash</td><td>16 Mb</td></tr>
                            <tr><td>Extended Storage</td><td>Optional microSD card</td></tr>
                            <tr><td>Serial Interfaces</td><td>RS232, RS485</td></tr>
                            <tr><td>Sensor Bus</td><td>SDI-12</td></tr>
                            <tr><td>Network Interfaces</td><td>Ethernet, Wi-Fi</td></tr>
                            <tr><td>Local Wireless</td><td>Bluetooth</td></tr>
                            <tr><td>Cellular (optional)</td><td>4G LTE / 5G modem</td></tr>
                            <tr><td>USB</td><td>Yes</td></tr>
                            <tr><td>Telemetry Protocols</td><td>Modbus RTU/TCP, SDI-12, TCP/IP, FTP, SMS, UDP</td></tr>
                            <tr><td>Operating Temperature</td><td>–40 to +60 °C</td></tr>
                            <tr><td>Operating Humidity</td><td>Up to 99% RH</td></tr>
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="col-lg-6">
                <span class="sec-label">Telemetry Protocols</span>
                <h2>Speak Any Protocol</h2>
                <p class="text-muted mt-3 mb-4">The MegaSUM supports all major telemetry and data exchange protocols used in professional environmental monitoring networks — ensuring compatibility with SCADA systems, NMS platforms, cloud services and custom data pipelines.</p>
                <div class="d-flex flex-wrap mb-5">
                    <span class="proto-chip"><i class="bi bi-diagram-2"></i> Modbus RTU</span>
                    <span class="proto-chip"><i class="bi bi-diagram-2"></i> Modbus TCP</span>
                    <span class="proto-chip"><i class="bi bi-broadcast-pin"></i> SDI-12</span>
                    <span class="proto-chip"><i class="bi bi-globe"></i> TCP/IP</span>
                    <span class="proto-chip"><i class="bi bi-folder-symlink"></i> FTP</span>
                    <span class="proto-chip"><i class="bi bi-phone"></i> SMS</span>
                    <span class="proto-chip"><i class="bi bi-send"></i> UDP</span>
                </div>

                <span class="sec-label">Hardware Architecture</span>
                <h2>Built for Reliability</h2>
                <div class="mt-3">
                    <div class="hw-box">
                        <h5><i class="bi bi-cpu me-2" style="color:#5c3d99;"></i>FreeRTOS Real-Time Kernel</h5>
                        <p>The Cortex-M4 running FreeRTOS enables deterministic, real-time task scheduling — ensuring sensor polling, data logging and telemetry transmission occur precisely on schedule regardless of system load.</p>
                    </div>
                    <div class="hw-box">
                        <h5><i class="bi bi-sd-card me-2" style="color:#5c3d99;"></i>Layered Data Storage</h5>
                        <p>16 Mb of internal flash provides a reliable local buffer, while optional microSD expansion supports months of high-resolution data at remote sites with infrequent telemetry windows.</p>
                    </div>
                    <div class="hw-box">
                        <h5><i class="bi bi-thermometer-snow me-2" style="color:#5c3d99;"></i>Industrial-Grade Ruggedness</h5>
                        <p>The –40 to +60 °C operating range and 99% RH tolerance make the MegaSUM suitable for Arctic installations, tropical coastal stations and everything in between.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- APPLICATIONS -->
<section class="section" style="background:#f7f4ff;">
    <div class="container">
        <div class="text-center mb-5">
            <span class="sec-label">Applications</span>
            <h2>Networks Powered by the MegaSUM</h2>
            <p class="text-muted" style="max-width:560px;margin:0 auto;">The e021 MegaSUM is the intelligent core of a wide range of professional environmental monitoring networks — wherever multi-sensor, multi-protocol data acquisition is required.</p>
        </div>
        <div class="card-grid">
            <div class="card">
                <div class="card-icon"><i class="bi bi-cloud-sun" style="font-size:45px;color:#5c3d99;"></i></div>
                <h3>Automatic Weather Stations</h3>
                <p>Acquire data from wind, temperature, humidity, pressure, radiation and precipitation sensors simultaneously over SDI-12, RS485 and RS232 buses — transmitting to central servers via Ethernet, Wi-Fi or cellular.</p>
            </div>
            <div class="card">
                <div class="card-icon"><i class="bi bi-water" style="font-size:45px;color:#5c3d99;"></i></div>
                <h3>Hydrological Monitoring</h3>
                <p>Log water level, flow rate, turbidity and rainfall data across river and reservoir networks — with SMS and UDP alarm transmission for flood early warning system integration.</p>
            </div>
            <div class="card">
                <div class="card-icon"><i class="bi bi-lightning-charge" style="font-size:45px;color:#5c3d99;"></i></div>
                <h3>Energy Meteorology</h3>
                <p>Support solar irradiance monitoring networks and wind farm met masts — providing high-frequency data acquisition and reliable Modbus TCP communication with energy management systems.</p>
            </div>
            <div class="card">
                <div class="card-icon"><i class="bi bi-tree" style="font-size:45px;color:#5c3d99;"></i></div>
                <h3>Environmental Networks</h3>
                <p>Serve as the data acquisition hub for air quality, soil moisture and ecological monitoring networks — combining diverse sensor types on a single logger platform.</p>
            </div>
            <div class="card">
                <div class="card-icon"><i class="bi bi-building" style="font-size:45px;color:#5c3d99;"></i></div>
                <h3>Urban Climate Monitoring</h3>
                <p>Deploy across urban sensor networks with Wi-Fi or cellular backhaul — logging microclimate conditions for heat island studies, smart city platforms and municipal climate services.</p>
            </div>
            <div class="card">
                <div class="card-icon"><i class="bi bi-airplane" style="font-size:45px;color:#5c3d99;"></i></div>
                <h3>Aviation &amp; RWIS</h3>
                <p>Provide the data acquisition backbone for AWOS and Road Weather Information Systems — collecting multi-sensor data and distributing it to traffic management and aviation operations platforms.</p>
            </div>
        </div>
    </div>
</section>

<!-- IES INTEGRATION -->
<section class="section bg-white">
    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-lg-6">
                <span class="sec-label">IES Integration</span>
                <h2>The Backbone of IES Monitoring Networks</h2>
                <p class="text-muted">
                    The e021 MegaSUM's broad protocol support makes it a natural fit for IES-designed monitoring networks. Its native Modbus TCP and TCP/IP telemetry enable direct data feeds into the IES Met-WebGIS and WAFS-WebGIS platforms, while FTP and UDP transport are used for real-time sensor data pipelines in IES national network deployments.
                </p>
                <p class="text-muted">
                    IES integrates the MegaSUM as the field datalogger in AWS, RWIS and hydrological monitoring solutions, pairing it with partner sensors from Davis, Lufft, OSI and EKO Instruments to create complete, end-to-end monitoring stations.
                </p>
                <ul class="feature-list mt-3">
                    <li>Direct Modbus TCP and TCP/IP integration with IES WebGIS platforms</li>
                    <li>FTP push for automated data delivery to central data servers</li>
                    <li>Paired with Lufft WS600, Davis EnviroMonitor and OSI AWOS sensors</li>
                    <li>4G/5G modem option enables monitoring in remote locations with no fixed network</li>
                    <li>SMS alarm capability for early warning network integration</li>
                </ul>
            </div>
            <div class="col-lg-6">
                <div class="card" style="border-left:5px solid #5c3d99;">
                    <div class="card-body" style="padding:24px;">
                        <h5 style="color:#2d1b69;margin-bottom:12px;"><i class="bi bi-diagram-3 me-2" style="color:#6f42c1;"></i>Part of the SIAP+MICROS Family</h5>
                        <p class="text-muted mb-3" style="font-size:.9rem;">
                            SIAP+MICROS provides a full range of dataloggers, data transmission units and monitoring system software. The e021 MegaSUM sits at the top of the range — offering the highest connectivity and processing capability for large-scale, complex monitoring installations.
                        </p>
                        <a href="/partner-siap-micros.php" style="font-size:.85rem;font-weight:700;color:#5c3d99;text-decoration:none;">View all SIAP+MICROS products <i class="bi bi-arrow-right ms-1"></i></a>
                    </div>
                </div>
                <div class="card mt-3" style="border-left:5px solid #5c3d99;">
                    <div class="card-body" style="padding:24px;">
                        <h5 style="color:#2d1b69;margin-bottom:8px;"><i class="bi bi-tools me-2" style="color:#6f42c1;"></i>Pairs Well With</h5>
                        <div class="d-flex gap-2 flex-wrap mt-2">
                            <a href="/lufft-ws600.php" style="font-size:.82rem;font-weight:700;color:#5c3d99;text-decoration:none;background:#f0ebff;padding:5px 12px;border-radius:6px;border:1.5px solid #c9b8ff;">Lufft WS600</a>
                            <a href="/davis-enviromonitor-gateway.php" style="font-size:.82rem;font-weight:700;color:#5c3d99;text-decoration:none;background:#f0ebff;padding:5px 12px;border-radius:6px;border:1.5px solid #c9b8ff;">Davis EnviroMonitor</a>
                            <a href="/osi-m-awos-432.php" style="font-size:.82rem;font-weight:700;color:#5c3d99;text-decoration:none;background:#f0ebff;padding:5px 12px;border-radius:6px;border:1.5px solid #c9b8ff;">OSI M-AWOS-432</a>
                            <a href="/eko-ms57-pyrheliometer.php" style="font-size:.82rem;font-weight:700;color:#5c3d99;text-decoration:none;background:#f0ebff;padding:5px 12px;border-radius:6px;border:1.5px solid #c9b8ff;">EKO MS-57</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="cta-band">
    <div class="container text-center">
        <h2 class="mb-3">Ready to Build Your Monitoring Network?</h2>
        <p class="mb-4" style="max-width:520px;margin:0 auto;">Contact IES to discuss the e021 MegaSUM for your AWS, RWIS, hydrology or environmental monitoring project — or to request a full technical datasheet and integration guide.</p>
        <div class="d-flex justify-content-center gap-3 flex-wrap">
            <a href="/info-electronics-systems-contact-us.php" class="btn-cta-white"><i class="bi bi-envelope me-2"></i>Request a Quote</a>
            <a href="/partner-siap-micros.php" class="btn-cta-outline"><i class="bi bi-building me-2"></i>About SIAP+MICROS</a>
        </div>
    </div>
</section>

<?php include 'footer.php'; ?>
