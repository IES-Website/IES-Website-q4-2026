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

    /* STATS BAND */
    .stats-band { background: linear-gradient(135deg, #052c65 0%, #005baa 100%); padding: 48px 0; }
    .stat-item { text-align: center; color: #fff; }
    .stat-item .stat-number { font-size: 2.8rem; font-weight: 700; line-height: 1; color: #00c8ff; }
    .stat-item .stat-label { font-size: 0.9rem; color: rgba(255,255,255,0.75); margin-top: 6px; }

    /* PROJECT CARDS */
    .project-card {
        background: #fff; border-radius: 10px;
        box-shadow: 0 3px 16px rgba(0,50,100,0.10);
        transition: transform 0.22s, box-shadow 0.22s;
        height: 100%; overflow: hidden;
    }
    .project-card:hover { transform: translateY(-5px); box-shadow: 0 12px 32px rgba(0,50,100,0.16); }
    .project-card-header {
        background: linear-gradient(135deg, #052c65, #005baa);
        padding: 20px 24px 16px;
    }
    .project-card-header .badge-status {
        font-size: 0.7rem; font-weight: 700; letter-spacing: 1.5px;
        text-transform: uppercase; padding: 4px 12px; border-radius: 20px;
        display: inline-block; margin-bottom: 10px;
    }
    .badge-recent { background: #00c8ff; color: #001829; }
    .badge-ongoing { background: #ffc107; color: #001829; }
    .badge-past { background: rgba(255,255,255,0.2); color: #fff; }
    .badge-legacy { background: rgba(255,255,255,0.15); color: rgba(255,255,255,0.85); }
    .project-card-header h4 { color: #fff; font-size: 1.1rem; font-weight: 700; margin: 0; line-height: 1.3; }
    .project-card-body { padding: 20px 24px 24px; }
    .project-card-body .location {
        font-size: 0.82rem; font-weight: 600; color: #087990;
        display: flex; align-items: center; gap: 6px; margin-bottom: 10px;
    }
    .project-card-body p { font-size: 0.92rem; color: #556; line-height: 1.65; margin: 0; }
    .project-card-footer {
        padding: 12px 24px; background: #f8fbfe;
        border-top: 1px solid #dce8f0;
        font-size: 0.8rem; color: #778; display: flex; align-items: center; gap: 8px;
    }

    /* TIMELINE for old projects */
    .timeline { position: relative; padding-left: 32px; }
    .timeline::before { content: ''; position: absolute; left: 8px; top: 0; bottom: 0; width: 2px; background: #b8d9ee; }
    .timeline-item { position: relative; margin-bottom: 36px; }
    .timeline-item:last-child { margin-bottom: 0; }
    .timeline-dot {
        position: absolute; left: -28px; top: 4px;
        width: 14px; height: 14px; border-radius: 50%;
        background: #005baa; border: 3px solid #eaf4fb;
        box-shadow: 0 0 0 2px #005baa;
    }
    .timeline-item h5 { font-size: 1rem; font-weight: 700; color: #052c65; margin-bottom: 6px; }
    .timeline-item p { font-size: 0.92rem; color: #556; line-height: 1.65; margin: 0; }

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
                <li class="breadcrumb-item active">Projects</li>
            </ol>
        </nav>
        <h1 class="mb-3">Our Projects</h1>
        <p class="lead">From national weather services to World Bank-funded early warning systems — IES has delivered mission-critical meteorological systems across more than 12 countries since 1981.</p>
    </div>
</section>


<!-- STATS BAND -->
<section class="stats-band">
    <div class="container">
        <div class="row g-4 justify-content-center">
            <div class="col-6 col-md-3">
                <div class="stat-item">
                    <div class="stat-number">40+</div>
                    <div class="stat-label">Years of Experience</div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="stat-item">
                    <div class="stat-number">12+</div>
                    <div class="stat-label">Countries Served</div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="stat-item">
                    <div class="stat-number">50+</div>
                    <div class="stat-label">Systems Deployed</div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="stat-item">
                    <div class="stat-number">ISO</div>
                    <div class="stat-label">9001:2015 Certified</div>
                </div>
            </div>
        </div>
    </div>
</section>


<!-- RECENT PROJECTS -->
<section class="section bg-white">
    <div class="container">
        <div class="text-center mb-5">
            <span class="sec-label">2023 — 2025</span>
            <h2>Recently Completed Projects</h2>
        </div>
        <div class="card-grid">

            <!-- TONGA -->
            <div class="project-card">
                <div class="project-card-header">
                    <span class="badge-status badge-recent">Completed</span>
                    <h4>Integrated Forecasting Platform &amp; Early Warning System — Tonga</h4>
                </div>
                <div class="project-card-body">
                    <div class="location"><i class="bi bi-geo-alt-fill"></i> Tonga, Pacific Region</div>
                    <p>In 2024, IES and Spanish partner HYDS — involved in the Early Warning System (EWS) "Anywhere for Europe (A4EU)" — won a <strong>World Bank</strong> project for a fully Integrated Forecasting Platform (Met-WebGIS) and an ARGOS-based Early Warning System for the Tonga Meteorological Service (TMS). Factory Acceptance Testing (FAT) was held in May 2025 and Site Acceptance Testing (SAT) and user training were successfully completed by end of 2025.</p>
                </div>
                <div class="project-card-footer">
                    <i class="bi bi-tag-fill" style="color:#005baa;"></i> Met-WebGIS &nbsp;|&nbsp; Early Warning System &nbsp;|&nbsp; World Bank
                </div>
            </div>

            <!-- BURKINA FASO -->
            <div class="project-card">
                <div class="project-card-header">
                    <span class="badge-status badge-recent">Completed</span>
                    <h4>Data Integration, Visualization &amp; Forecasting System — ANAM, Burkina Faso</h4>
                </div>
                <div class="project-card-body">
                    <div class="location"><i class="bi bi-geo-alt-fill"></i> Burkina Faso, West Africa</div>
                    <p>In January 2025, IES completed a <strong>WMO</strong> project to supply and install a complete system for data integration, visualization, surveillance and weather forecasting for the Agence Nationale de la Météorologie (<strong>ANAM</strong>) in Burkina Faso. FAT was completed mid-2025 and SAT with user training was successfully completed in November 2025. The system is fully operational and was delivered on schedule.</p>
                </div>
                <div class="project-card-footer">
                    <i class="bi bi-tag-fill" style="color:#005baa;"></i> Met-WebGIS &nbsp;|&nbsp; WMO Contract &nbsp;|&nbsp; Weather Forecasting
                </div>
            </div>

            <!-- INDIA HELIPORT -->
            <!--div class="project-card">
                <div class="project-card-header">
                    <span class="badge-status badge-recent">Completed 2023</span>
                    <h4>Automated Weather Observation System for Heliports — India</h4>
                </div>
                <div class="project-card-body">
                    <div class="location"><i class="bi bi-geo-alt-fill"></i> India (10 dispersed sites)</div>
                    <p>IES completed a project for an Automated Weather Observation System for Heliport (<strong>H-AWOS</strong>) across 10 dispersed sites in India. The final site was successfully commissioned in September 2023, completing a nationwide deployment of precision weather observation infrastructure for heliport operations.</p>
                </div>
                <div class="project-card-footer">
                    <i class="bi bi-tag-fill" style="color:#005baa;"></i> AWOS &nbsp;|&nbsp; Aviation &nbsp;|&nbsp; India
                </div>
        </div-->
    
            <!-- KENYA AVIATION -->
<!--div class="project-card">
    <div class="project-card-header">
        <span class="badge-status badge-recent">Completed 2025</span>
        <h4>SADIS Aviation Weather Briefing System — Kenya Meteorological Department</h4>
    </div>
    <div class="project-card-body">
        <div class="location"><i class="bi bi-geo-alt-fill"></i> Kenya — 10 Airports</div>
        <p>In collaboration with partner New Edge Solutions Ltd., IES was awarded a contract to supply a SADIS and Aeronautical Meteorological Online Pre-Flight Web-Based Briefing System for the <strong>Kenya Meteorological Department</strong>. Built on the IES WAFS-WebGIS platform and deployed across 10 airports nationwide, Factory Acceptance Testing was completed in June 2025 at IES head office in Montréal.</p>
    </div>
    <div class="project-card-footer">
        <i class="bi bi-tag-fill" style="color:#005baa;"></i> WAFS-WebGIS &nbsp;|&nbsp; SADIS Certified &nbsp;|&nbsp; 10 Airports &nbsp;|&nbsp; Kenya
    </div>
        </div-->
        </div>
    </div>
</section>


<!-- ONGOING PROJECTS -->
<section class="section projects">
    <div class="container">
        <div class="text-center mb-5">
            <span class="sec-label">In Progress</span>
            <h2>Ongoing Projects</h2>
        </div>
        <div class="card-grid">
<!-- KENYA AVIATION -->
<div class="project-card">
    <div class="project-card-header">
        <span class="badge-status badge-ongoing">Ongoing</span>
        <h4>SADIS Aviation Weather Briefing System — Kenya Meteorological Department</h4>
    </div>
    <div class="project-card-body">
        <div class="location"><i class="bi bi-geo-alt-fill"></i> Kenya — 10 Airports</div>
        <p>In collaboration with partner New Edge Solutions Ltd., IES was awarded a contract to supply a SADIS and Aeronautical Meteorological Online Pre-Flight Web-Based Briefing System for the <strong>Kenya Meteorological Department</strong>. Built on the IES WAFS-WebGIS platform and deployed across 10 airports nationwide, Factory Acceptance Testing was completed in 2025 at IES head office in Montréal.</p>
    </div>
    <div class="project-card-footer">
        <i class="bi bi-tag-fill" style="color:#005baa;"></i> WAFS-WebGIS &nbsp;|&nbsp; SADIS Certified &nbsp;|&nbsp; 10 Airports &nbsp;|&nbsp; Kenya
    </div>
</div>
            <!-- SAUDI SAND STORM -->
            <div class="project-card">
                <div class="project-card-header">
                    <span class="badge-status badge-ongoing">Ongoing</span>
                    <h4>Sand &amp; Dust Storm Warning System — Saudi Arabia</h4>
                </div>
                <div class="project-card-body">
                    <div class="location"><i class="bi bi-geo-alt-fill"></i> Kingdom of Saudi Arabia</div>
                    <p>A large-scale project for the National Centre for Meteorology (<strong>NCM</strong>) of Saudi Arabia. Upon completion the system will comprise 600 Automated Weather Stations (AWSs), 600 cameras and 4 LIDAR systems measuring various atmospheric parameters and transmitting data to a central location. IES software handles data collection, processing and alarm generation delivered directly to mobile phones.</p>
                </div>
                <div class="project-card-footer">
                    <i class="bi bi-tag-fill" style="color:#005baa;"></i> 600 AWSs &nbsp;|&nbsp; LIDAR &nbsp;|&nbsp; Mobile App &nbsp;|&nbsp; NCM Saudi Arabia
                </div>
            </div>

            <!-- AMDAR -->
            <div class="project-card">
                <div class="project-card-header">
                    <span class="badge-status badge-ongoing">Ongoing</span>
                    <h4>AMDAR Atmospheric Profiling System — Saudi Arabia</h4>
                </div>
                <div class="project-card-body">
                    <div class="location"><i class="bi bi-geo-alt-fill"></i> Kingdom of Saudi Arabia</div>
                    <p>A second project for the National Centre for Meteorology (<strong>NCM</strong>) of Saudi Arabia involving the collection of Aircraft Meteorological Data Relay (<strong>AMDAR</strong>) data from various aircraft. The system provides high-resolution atmospheric profiles to the NCM Numerical Weather Prediction model, improving forecast accuracy across the region.</p>
                </div>
                <div class="project-card-footer">
                    <i class="bi bi-tag-fill" style="color:#005baa;"></i> AMDAR &nbsp;|&nbsp; NWP &nbsp;|&nbsp; Aviation Data &nbsp;|&nbsp; NCM Saudi Arabia
                </div>
            </div>

        </div>
    </div>
</section>


<!-- PAST PROJECTS -->
<section class="section bg-white">
    <div class="container">
        <div class="row g-5">
            <div class="col-lg-6">
                <span class="sec-label">Past Projects</span>
                <h2 class="mb-4">Selected Past Projects</h2>

                <div class="timeline">

                    <div class="timeline-item">
                        <div class="timeline-dot"></div>
                        <h5>Automated Weather Observation System for Heliports — India</h5>
                        <p>IES completed a project for an Automated Weather Observation System for Heliport (<strong>H-AWOS</strong>) across 10 dispersed sites in India.</p>
                    </div>
                    
                    <div class="timeline-item">
                        <div class="timeline-dot"></div>
                        <h5>INSAT Satellite Data Processing — India Meteorological Department</h5>
                        <p>Development and installation of a Satellite Data Processing Ground Station for INSAT-2E — India's geostationary remote sensing satellite — known as the IMDPS for IMD. The system processes raw remotely sensed data to generate imagery and derived meteorological products.</p>
                    </div>

                    <div class="timeline-item">
                        <div class="timeline-dot"></div>
                        <h5>Flood Forecasting System — Central Water Commission of India</h5>
                        <p>Installation of a large Water Management and Flood Forecasting System across two major Indian river basins. IES installed 55 Automated Weather Stations with INSAT Satellite Data Transmission, with data fed into the MIKE-11 Flood Forecasting System.</p>
                    </div>

                    <div class="timeline-item">
                        <div class="timeline-dot"></div>
                        <h5>Microwave Radiometer Network — Indian Air Force</h5>
                        <p>Supply of a network of 20 microwave atmospheric profiling radiometers for the Indian Air Force, in partnership with Radiometrics Corporation.</p>
                    </div>

                    <div class="timeline-item">
                        <div class="timeline-dot"></div>
                        <h5>WAFS-WebGIS Aviation Systems — Cuba &amp; Somalia</h5>
                        <p>Installation of web-based Aviation Weather Information Rendering and Display Systems (WAFS-WebGIS) successfully operationalized by the national weather services of Cuba and Somalia.</p>
                    </div>

                    <div class="timeline-item">
                        <div class="timeline-dot"></div>
                        <h5>ULTIMA Aviation System — 12+ Countries</h5>
                        <p>Installation of IES-developed ULTIMA Aviation Weather Information Processing and Presentation System in Hong Kong, Venezuela, Cuba, Brazil, Somalia, Kenya, Canada, Brunei, USA, Bahrain, Korea, New Caledonia, Malta, Morocco, and India.</p>
                    </div>

                    <div class="timeline-item">
                        <div class="timeline-dot"></div>
                        <h5>Polar Epsilon Project — Department of National Defence Canada</h5>
                        <p>Environmental Sensing Capability project for the DND of Canada, involving installation of two MODIS satellite earth reception systems along with provision of related equipment and services, in collaboration with Global Imaging.</p>
                    </div>

                    <div class="timeline-item">
                        <div class="timeline-dot"></div>
                        <h5>Tiger Project — Water Resources Management, Morocco</h5>
                        <p>Completion of the Tiger Project for Water Resources Management in Morocco, conducted through the Canadian Space Agency.</p>
                    </div>

                    <div class="timeline-item">
                        <div class="timeline-dot"></div>
                        <h5>Weather Forecasting Facility — Bahrain Meteorological Service</h5>
                        <p>Installation of a comprehensive weather forecasting and TV weather rendering system at the Bahrain Meteorological Service.</p>
                    </div>

                </div>
            </div>

            <div class="col-lg-6">
                <span class="sec-label">1980s — Legacy Projects</span>
                <h2 class="mb-4">Foundational Work</h2>

                <div class="card mb-4">
                    <div class="card-icon"><i class="bi bi-broadcast" style="font-size:45px; color:#005baa;"></i></div>
                    <h3>METSIS &amp; SATNET — Meteorological Data Distribution Network</h3>
                    <p>Developed to replace aging multi-drop systems for distributing Weather Charts and Satellite Imagery across Canada. Before VSAT technology existed, IES used custom-made transmitters and receivers to build a network of two transmission sites and <strong>72 reception systems</strong> nationwide, distributing weather charts, satellite imagery and bulk alphanumeric data.</p>
                    <p class="mt-2" style="font-size:0.88rem; color:#087990; font-weight:600;">This project directly gave rise to the SADIS (UK), ISCS, and the WIFS system of the USA.</p>
                </div>

                <div class="card">
                    <div class="card-icon"><i class="bi bi-hdd-network" style="font-size:45px; color:#005baa;"></i></div>
                    <h3>National Computer Communications System (NCCS)</h3>
                    <p>IES developed and managed the NCCS — a network of 10 computers across major Canadian cities providing interactive access and data entry for alphanumeric weather data. This replaced a legacy multi-drop network of teletypes, modernizing the national weather data communications infrastructure of Canada.</p>
                </div>

            </div>
        </div>
    </div>
</section>


<!-- CUSTOMERS -->
<section class="section partners">
    <div class="container">
        <div class="text-center mb-5">
            <span class="sec-label">Our Clients</span>
            <h2>Customers &amp; Organizations</h2>
            <p class="text-muted" style="max-width:580px; margin:0 auto;">IES has delivered products and services to government organizations and private companies across Canada and internationally.</p>
        </div>
        <div class="card-grid">

            <div class="card">
                <div class="card-icon"><i class="bi bi-flag" style="font-size:45px; color:#005baa;"></i></div>
                <h3>Canadian Organizations</h3>
                <p>Meteorological Service of Canada (MSC), Department of National Defence (DND), Canadian Space Agency, Hydro-Québec.</p>
            </div>
            <div class="card">
                <div class="card-icon"><i class="bi bi-globe-americas" style="font-size:45px; color:#005baa;"></i></div>
                <h3>International</h3>
                <p>India Meteorological Department (IMD), Central Water Commission (CWC), Snow and Avalanche Study Establishment (SASE), Tonga Meteorological Services (TMS), Hong Kong, Brunei, Korea.</p>
		<p>Kenya Meteorological Department (KMD), Burkina Faso ANAM, Saudi National Meteorological Center (NCM), Bahrain Meteorological Service, Morocco, Somalia.</p>
            </div>

            <!--div class="card">
                <div class="card-icon"><i class="bi bi-globe-americas" style="font-size:45px; color:#005baa;"></i></div>
                <h3>Asian &amp; Pacific Clients</h3>
                <p>India Meteorological Department (IMD), Central Water Commission (CWC), Snow and Avalanche Study Establishment (SASE), Tonga Meteorological Services (TMS), Hong Kong, Brunei, Korea.</p>
        </div-->

            <!--div class="card">
                <div class="card-icon"><i class="bi bi-globe-africa" style="font-size:45px; color:#005baa;"></i></div>
                <h3>African &amp; Middle East Clients</h3>
                <p>Kenya Meteorological Department (KMD), Burkina Faso ANAM, Saudi National Meteorological Center (NCM), Bahrain Meteorological Service, Morocco, Somalia.</p>
        </div-->

        </div>
    </div>
</section>

<div id="globe-container">

    <div id="globeViz"></div>

    <div id="ies-panel">

        <h3>IES Global Deployments</h3>

        <div class="legend-item">
            <span class="legend awos"></span>
            AWOS & Observation Systems
        </div>

        <div class="legend-item">
            <span class="legend aviation"></span>
            Aviation Weather Systems
        </div>

        <div class="legend-item">
            <span class="legend forecast"></span>
            Forecasting & Hydromet
        </div>

        <div class="legend-item">
            <span class="legend env"></span>
            Environmental Monitoring
        </div>

    </div>

</div>

<style>

#globe-container{
    position:relative;
    width:100%;
    height:850px;
    background:#244a65;
    border-radius:12px;
    overflow:hidden;
}

#globeViz{
    width:100%;
    height:100%;
}

#ies-panel{
    position:absolute;
    top:20px;
    left:20px;
    z-index:1000;
    background:rgba(0,0,0,.55);
    backdrop-filter:blur(4px);
    color:#fff;
    padding:15px;
    border-radius:10px;
    min-width:240px;
}

#ies-panel h3{
    margin-top:0;
    margin-bottom:12px;
}

.legend-item{
    margin-bottom:8px;
    font-size:14px;
}

.legend{
    display:inline-block;
    width:12px;
    height:12px;
    border-radius:50%;
    margin-right:8px;
}

.awos{background:#00ff66;}
.aviation{background:#0099ff;}
.forecast{background:#ff9900;}
.env{background:#cc66ff;}

.globe-tooltip{
    padding:10px;
    min-width:220px;
}

.globe-tooltip h4{
    margin:0 0 8px 0;
}

.globe-tooltip ul{
    margin:0;
    padding-left:18px;
}

</style>

<script src="https://unpkg.com/three@0.160.0/build/three.min.js"></script>
<script src="https://unpkg.com/globe.gl"></script>

<script>

const locations = [

{
country:"India",
lat:20.5937,
lng:78.9629,
color:"#00ff66",
category:"AWOS & Observation Systems",
size:2.5,
projects:[
"H-AWOS (10 Heliports)",
"INSAT Satellite Data Processing",
"Flood Forecasting System",
"55 AWS Network",
"Microwave Radiometer Network",
"ULTIMA Aviation System"
]
},

{
country:"Canada",
lat:56.1304,
lng:-106.3468,
color:"#cc66ff",
category:"Environmental Monitoring",
size:1.5,
projects:[
"Polar Epsilon Project",
"ULTIMA Aviation System"
]
},

{
country:"Cuba",
lat:21.5218,
lng:-77.7812,
color:"#0099ff",
category:"Aviation Weather Systems",
size:1.3,
projects:[
"WAFS-WebGIS",
"ULTIMA Aviation System"
]
},

{
country:"Somalia",
lat:5.1521,
lng:46.1996,
color:"#0099ff",
category:"Aviation Weather Systems",
size:1.3,
projects:[
"WAFS-WebGIS",
"ULTIMA Aviation System"
]
},

{
country:"Kenya",
lat:-0.0236,
lng:37.9062,
color:"#0099ff",
category:"Aviation Weather Systems",
size:1.0,
projects:[
"ULTIMA Aviation System"
]
},

{
country:"Brazil",
lat:-14.2350,
lng:-51.9253,
color:"#0099ff",
category:"Aviation Weather Systems",
size:1.0,
projects:[
"ULTIMA Aviation System"
]
},

{
country:"Venezuela",
lat:6.4238,
lng:-66.5897,
color:"#0099ff",
category:"Aviation Weather Systems",
size:1.0,
projects:[
"ULTIMA Aviation System"
]
},

{
country:"Morocco",
lat:31.7917,
lng:-7.0926,
color:"#ff9900",
category:"Forecasting & Hydromet",
size:1.6,
projects:[
"Tiger Project",
"ULTIMA Aviation System"
]
},

{
country:"Bahrain",
lat:26.0667,
lng:50.5577,
color:"#ff9900",
category:"Forecasting & Hydromet",
size:1.5,
projects:[
"Weather Forecasting Facility",
"ULTIMA Aviation System"
]
},

{
country:"Hong Kong",
lat:22.3193,
lng:114.1694,
color:"#0099ff",
category:"Aviation Weather Systems",
size:1.0,
projects:[
"ULTIMA Aviation System"
]
},

{
country:"USA",
lat:39.8283,
lng:-98.5795,
color:"#0099ff",
category:"Aviation Weather Systems",
size:1.0,
projects:[
"ULTIMA Aviation System"
]
},

{
country:"Brunei",
lat:4.5353,
lng:114.7277,
color:"#0099ff",
category:"Aviation Weather Systems",
size:1.0,
projects:[
"ULTIMA Aviation System"
]
},

{
country:"South Korea",
lat:35.9078,
lng:127.7669,
color:"#0099ff",
category:"Aviation Weather Systems",
size:1.0,
projects:[
"ULTIMA Aviation System"
]
},

{
country:"Malta",
lat:35.9375,
lng:14.3754,
color:"#0099ff",
category:"Aviation Weather Systems",
size:1.0,
projects:[
"ULTIMA Aviation System"
]
},

{
country:"New Caledonia",
lat:-20.9043,
lng:165.618,
color:"#0099ff",
category:"Aviation Weather Systems",
size:1.0,
projects:[
"ULTIMA Aviation System"
]
}

];

const globe = Globe()
(document.getElementById('globeViz'))

.globeImageUrl(
'https://unpkg.com/three-globe/example/img/earth-blue-marble.jpg'
)

.bumpImageUrl(
'https://unpkg.com/three-globe/example/img/earth-topology.png'
)

.backgroundColor('#244a65')

.showAtmosphere(true)
.atmosphereColor('#69b6ff')
.atmosphereAltitude(0.18)

.pointsData(locations)
.pointLat('lat')
.pointLng('lng')
.pointAltitude(0.08)
.pointRadius(d => d.size)
.pointColor('color')

.pointLabel(d => `

<div class="globe-tooltip">

.category}</strong>

<hr>

<ul>
${d.projects.map(p => `<li>${p}</li>`).join('')}
</ul>

</div>

`);

globe.controls().autoRotate = true;
globe.controls().autoRotateSpeed = 0.25;

globe.pointOfView(
{
 lat:20,
 lng:0,
 altitude:2.2
},
0
);

</script>

<!-- CTA -->
<section class="cta-band">
    <div class="container text-center">
        <h2 class="mb-3">Ready to Work With IES?</h2>
        <p class="mb-4" style="max-width:560px; margin:0 auto 32px;">
            Contact us to discuss your project requirements or to learn more about our capabilities and past deployments.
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
