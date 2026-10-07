<?php include 'header.php'; ?>

<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
<style>
    /* ── HERO ── */
    .page-hero {
        background: linear-gradient(135deg, #001829 0%, #052c65 55%, #005baa 100%);
        padding: 56px 0 44px; position: relative; overflow: hidden;
    }
    .page-hero::after {
        content: ''; position: absolute; right: -60px; top: -60px;
        width: 340px; height: 340px; border-radius: 50%;
        border: 55px solid rgba(8,121,144,0.10); pointer-events: none;
    }
    .page-hero h1 { color: #fff; }
    .page-hero p.lead { color: rgba(255,255,255,0.80); max-width: 680px; }
    .breadcrumb-item a { color: #00c8ff; text-decoration: none; }
    .breadcrumb-item.active { color: rgba(255,255,255,0.55); }
    .breadcrumb-item + .breadcrumb-item::before { color: rgba(255,255,255,0.35); }

    /* ── LABELS ── */
    .sec-label {
        font-size: 0.72rem; font-weight: 700; letter-spacing: 3px;
        text-transform: uppercase; color: #087990; display: block; margin-bottom: 6px;
    }

    /* ── OVERVIEW HIGHLIGHT ── */
    .overview-highlight {
        border-left: 5px solid #005baa; background: #eaf4fb;
        border-radius: 0 8px 8px 0; padding: 22px 26px;
        font-size: 1rem; line-height: 1.75; color: #222;
    }

    /* ── FEATURE LIST ── */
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

    /* ── STATS BAND ── */
    .stats-band { background: linear-gradient(135deg, #052c65 0%, #005baa 100%); padding: 48px 0; }
    .stat-item { text-align: center; color: #fff; }
    .stat-item .stat-number { font-size: 2.8rem; font-weight: 700; line-height: 1; color: #00c8ff; }
    .stat-item .stat-label  { font-size: 0.88rem; color: rgba(255,255,255,0.75); margin-top: 6px; }

    /* ── VALUE CARDS ── */
    .value-card {
        background: #fff; border-radius: 10px;
        box-shadow: 0 3px 16px rgba(0,50,100,0.09);
        padding: 32px 26px; height: 100%;
        border-top: 4px solid #005baa;
        transition: transform 0.22s, box-shadow 0.22s;
    }
    .value-card:hover { transform: translateY(-5px); box-shadow: 0 12px 32px rgba(0,50,100,0.16); }
    .value-card .value-icon { font-size: 2.4rem; color: #005baa; margin-bottom: 16px; display: block; }
    .value-card h4 { font-size: 1.05rem; font-weight: 700; color: #052c65; margin-bottom: 10px; }
    .value-card p  { font-size: 0.9rem; color: #556; line-height: 1.65; margin: 0; }

    /* ── JOB LISTING CARDS ── */
    .job-card {
        background: #fff; border-radius: 10px;
        box-shadow: 0 3px 16px rgba(0,50,100,0.09);
        transition: transform 0.22s, box-shadow 0.22s;
        overflow: hidden;
    }
    .job-card:hover { transform: translateY(-4px); box-shadow: 0 12px 32px rgba(0,50,100,0.16); }

    .job-card-header {
        background: linear-gradient(135deg, #052c65, #005baa);
        padding: 22px 26px 18px;
    }
    .job-card-header .job-dept {
        font-size: 0.7rem; font-weight: 700; letter-spacing: 2px;
        text-transform: uppercase; color: #00c8ff; display: block; margin-bottom: 8px;
    }
    .job-card-header h4 { color: #fff; font-size: 1.1rem; font-weight: 700; margin: 0; line-height: 1.3; }

    .job-card-body { padding: 22px 26px; }
    .job-meta {
        display: flex; flex-wrap: wrap; gap: 14px;
        margin-bottom: 14px;
    }
    .job-meta span {
        display: inline-flex; align-items: center; gap: 5px;
        font-size: 0.82rem; color: #778; font-weight: 500;
    }
    .job-meta span i { color: #087990; }
    .job-card-body p { font-size: 0.9rem; color: #556; line-height: 1.65; margin: 0 0 16px; }

    .job-skills {
        display: flex; flex-wrap: wrap; gap: 6px; margin-bottom: 18px;
    }
    .skill-chip {
        display: inline-block; font-size: 0.72rem; font-weight: 700;
        letter-spacing: 1px; text-transform: uppercase;
        background: #eaf4fb; color: #087990;
        padding: 4px 10px; border-radius: 4px;
    }

    .job-card-footer {
        padding: 14px 26px; background: #f8fbfe;
        border-top: 1px solid #dce8f0;
        display: flex; align-items: center; justify-content: space-between; gap: 10px;
    }
    .job-type-badge {
        font-size: 0.72rem; font-weight: 700; letter-spacing: 1.5px;
        text-transform: uppercase; padding: 5px 12px; border-radius: 20px;
    }
    .badge-fulltime  { background: #d4edda; color: #155724; }
    .badge-contract  { background: #fff3cd; color: #856404; }
    .badge-internship { background: #cce5ff; color: #004085; }

    .btn-apply {
        display: inline-flex; align-items: center; gap: 6px;
        font-size: 0.85rem; font-weight: 700; color: #005baa;
        text-decoration: none; background: #eaf4fb;
        padding: 8px 18px; border-radius: 6px; transition: all 0.2s;
    }
    .btn-apply:hover { background: #005baa; color: #fff; }

    /* ── NO OPENINGS NOTICE ── */
    .no-openings {
        background: #fff; border-radius: 12px;
        box-shadow: 0 4px 24px rgba(0,50,100,0.10);
        padding: 56px 40px; text-align: center;
        border-top: 4px solid #00c8ff;
    }
    .no-openings i { font-size: 3.5rem; color: #b8d9ee; margin-bottom: 20px; display: block; }
    .no-openings h3 { color: #052c65; margin-bottom: 12px; }
    .no-openings p  { color: #556; font-size: 0.97rem; max-width: 500px; margin: 0 auto 24px; line-height: 1.7; }

    /* ── PROCESS STEPS ── */
    .process-step {
        display: flex; gap: 20px; align-items: flex-start;
        padding: 22px; background: #fff; border-radius: 10px;
        box-shadow: 0 2px 12px rgba(0,50,100,0.08);
        height: 100%; transition: box-shadow 0.2s;
    }
    .process-step:hover { box-shadow: 0 6px 22px rgba(0,50,100,0.14); }
    .step-number {
        width: 44px; height: 44px; border-radius: 50%;
        background: #005baa; color: #fff;
        display: flex; align-items: center; justify-content: center;
        font-weight: 700; font-size: 1.1rem; flex-shrink: 0;
    }
    .process-step h6 { font-weight: 700; color: #052c65; margin-bottom: 6px; font-size: 0.97rem; }
    .process-step p  { font-size: 0.88rem; color: #556; margin: 0; line-height: 1.55; }

    /* ── SPONTANEOUS APPLICATION FORM ── */
    .apply-form-wrap {
        background: #fff; border-radius: 12px;
        box-shadow: 0 4px 24px rgba(0,50,100,0.10);
        padding: 40px;
    }
    .form-label { font-weight: 600; font-size: 0.9rem; color: #052c65; margin-bottom: 6px; }
    .form-control, .form-select {
        border: 1.5px solid #cce4f5; border-radius: 8px;
        padding: 10px 14px; font-size: 0.93rem;
        transition: border-color 0.2s, box-shadow 0.2s;
    }
    .form-control:focus, .form-select:focus {
        border-color: #005baa;
        box-shadow: 0 0 0 3px rgba(0,91,170,0.12);
        outline: none;
    }
    .btn-submit {
        background: #005baa; color: #fff; font-weight: 700;
        border: none; padding: 12px 36px; border-radius: 8px;
        font-size: 1rem; transition: background 0.2s, transform 0.2s;
        width: 100%;
    }
    .btn-submit:hover { background: #052c65; transform: translateY(-2px); }

    /* ── CTA ── */
    .cta-band { background: linear-gradient(135deg, #052c65 0%, #005baa 100%); padding: 56px 0; }
    .cta-band h2 { color: #fff; }
    .cta-band p  { color: rgba(255,255,255,0.80); }
    .btn-cta-white {
        background: #fff; color: #052c65; font-weight: 700; border: none;
        padding: 12px 32px; border-radius: 6px;
        transition: background 0.2s, color 0.2s;
        text-decoration: none; display: inline-block;
    }
    .btn-cta-white:hover { background: #00c8ff; color: #fff; }
    .btn-cta-outline {
        border: 2px solid rgba(255,255,255,0.7); color: #fff; font-weight: 600;
        background: transparent; padding: 11px 30px; border-radius: 6px;
        transition: all 0.2s; text-decoration: none; display: inline-block;
    }
    .btn-cta-outline:hover { background: #fff; color: #052c65; }
</style>


<!-- ═══ HERO ═══════════════════════════════════════════════════════════ -->
<section class="page-hero">
    <div class="container position-relative">
        <nav aria-label="breadcrumb" class="mb-3">
            <ol class="breadcrumb mb-0" style="background:transparent; padding:0;">
                <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                <li class="breadcrumb-item"><a href="about-ies.php">Company</a></li>
                <li class="breadcrumb-item active">Careers</li>
            </ol>
        </nav>
        <h1 class="mb-3">Careers at IES</h1>
        <p class="lead">Join a team of engineers, scientists and developers delivering mission-critical meteorological and environmental systems to governments and organizations worldwide for over 40 years.</p>
    </div>
</section>


<!-- ═══ ABOUT WORKING AT IES ══════════════════════════════════════════ -->
<section class="section bg-white">
    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-lg-6">
                <span class="sec-label">Why Join IES</span>
                <h2>Work That Matters</h2>
                <div class="overview-highlight mb-4">
                    At IES, you'll work on <strong>real-world systems that protect lives, support national weather services and advance environmental monitoring</strong> across more than 12 countries — from early warning systems in the Pacific to aviation weather platforms in Africa and the Middle East.
                </div>
                <p class="text-muted">
                    Incorporated in 1981 and ISO 9001:2015 certified, IES is a stable, experienced company headquartered in Pointe-Claire, Montréal, Canada with an additional office in New Delhi, India. Our team is small enough that every person's contribution is visible and meaningful, yet our project reach is truly global.
                </p>
                <p class="text-muted">
                    We work across meteorology, hydrology, remote sensing, environmental monitoring, systems integration and software development — offering a technically rich environment where you'll continuously learn and grow.
                </p>
            </div>
            <div class="col-lg-6">
                <div class="card-grid" style="grid-template-columns: 1fr 1fr;">
                    <div class="value-card">
                        <i class="bi bi-globe-americas value-icon"></i>
                        <h4>Global Impact</h4>
                        <p>Your work reaches national weather services, aviation authorities and environmental agencies across Africa, Asia, the Middle East and the Pacific.</p>
                    </div>
                    <div class="value-card">
                        <i class="bi bi-cpu value-icon"></i>
                        <h4>Technical Depth</h4>
                        <p>Work with cutting-edge technologies in WebGIS, NWP data processing, satellite systems, IoT sensor networks and real-time data pipelines.</p>
                    </div>
                    <div class="value-card">
                        <i class="bi bi-patch-check value-icon"></i>
                        <h4>Quality Culture</h4>
                        <p>ISO 9001:2015 certified processes mean you'll work in a structured environment with clear standards, strong documentation and professional delivery.</p>
                    </div>
                    <div class="value-card">
                        <i class="bi bi-people value-icon"></i>
                        <h4>Collaborative Team</h4>
                        <p>A close-knit, experienced and motivated team where your ideas are heard, your skills are developed and your contributions directly shape project outcomes.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>


<!-- ═══ STATS BAND ════════════════════════════════════════════════════ -->
<section class="stats-band">
    <div class="container">
        <div class="row g-4 justify-content-center">
            <div class="col-6 col-md-3">
                <div class="stat-item">
                    <div class="stat-number">40+</div>
                    <div class="stat-label">Years in Operation</div>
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
                    <div class="stat-number">2</div>
                    <div class="stat-label">Office Locations — Canada &amp; India</div>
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


<!-- ═══ WHAT WE LOOK FOR ══════════════════════════════════════════════ -->
<section class="section projects">
    <div class="container">
        <div class="row g-5 align-items-start">
            <div class="col-lg-6">
                <span class="sec-label">Disciplines We Hire In</span>
                <h2>What We Look For</h2>
                <p class="text-muted mb-4">IES draws talent from a range of technical and scientific disciplines. If you have expertise in any of the following areas, we'd love to hear from you.</p>
                <ul class="feature-list">
                    <li>Software development — web, backend, GIS and systems programming</li>
                    <li>Meteorology, climatology, hydrology and atmospheric science</li>
                    <li>Systems integration and hardware commissioning</li>
                    <li>Remote sensing and satellite data processing</li>
                    <li>Environmental monitoring and sensor networks</li>
                    <li>Project management and technical coordination</li>
                </ul>
            </div>
            <div class="col-lg-6">
                <span class="sec-label">Technologies &amp; Skills</span>
                <h2>Our Technical Stack</h2>
                <p class="text-muted mb-4">Some of the technologies and tools our team works with regularly.</p>
                <div class="card">
                    <div class="card-body" style="padding:24px;">
                        <div class="row g-3">
                            <div class="col-sm-6">
                                <h6 style="color:#052c65; font-weight:700; margin-bottom:10px;">
                                    <i class="bi bi-code-slash me-2" style="color:#087990;"></i>Software
                                </h6>
                                <ul class="feature-list" style="font-size:0.88rem;">
                                    <li>OGC</li>
                                    <li>WebGIS</li>
                                    <li>OpenLayers</li>
                                </ul>
                            </div>
                            <div class="col-sm-6">
                                <h6 style="color:#052c65; font-weight:700; margin-bottom:10px;">
                                    <i class="bi bi-cloud-sun me-2" style="color:#087990;"></i>Met &amp; Science
                                </h6>
                                <ul class="feature-list" style="font-size:0.88rem;">
                                    <li>WMO data standards</li>
                                    <li>ICAO data standards</li>
                                    <li>AWS network integration</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>


<!-- ═══ CURRENT OPENINGS ══════════════════════════════════════════════ -->
<section class="section bg-white">
    <div class="container">
        <div class="text-center mb-5">
            <span class="sec-label">Open Positions</span>
            <h2>Current Openings</h2>
            <p class="text-muted" style="max-width:560px; margin:0 auto;">
                We hire across disciplines as project needs evolve. Check back regularly or submit a spontaneous application below — we keep strong CVs on file for future opportunities.
            </p>
        </div>

        <!-- ══════════════════════════════════════════════════════════════
             JOB LISTINGS
             To add a real job: duplicate a .job-card block and fill in the details.
             To show "no openings": remove the job cards and uncomment the no-openings div.
        ══════════════════════════════════════════════════════════════ -->

        <div class="row g-4">

<!-- JOB 1 -->
            <div class="col-lg-6">
                <div class="job-card">
                    <div class="job-card-header">
                        <span class="job-dept">Software Development</span>
                        <h4>Advanced Full-Stack Software Developer (GIS) for IES Canada</h4>
                    </div>
                    <div class="job-card-body">
                        <div class="job-meta">
                            <span><i class="bi bi-geo-alt-fill"></i> Pointe-Claire, Montréal, QC</span>
                            <span><i class="bi bi-clock-fill"></i> Full-Time</span>
                            <span><i class="bi bi-building"></i> On-Site</span>
                        </div>
                        <p>We are looking for a JavaScript developer who is proficient with JavaScript libraries, such as React.js and to build interactive web applications. Your primary focus will be developing and implementing user interface components following well-known React.js workflows.You will ensure that these components and the overall application are robust and easy to maintain. You will coordinate with the rest of the team working on different layers of the infrastructure. Therefore, a commitment to collaborative problem-solving, sophisticated design, and quality products is important.</p>

                            <p>Responsibilities:</p>

<p>Developing new user-facing features using React.js<br>
Building reusable components and front-end libraries for future use<br>
Translating designs and wireframes into high-quality code<br>
Optimizing components for maximum performance across a vast array of web-capable devices and browsers<br></p>
                       
<p>Mandatory experience:</p>
<p>1. 3-5 years of OO development experience with excellent expertise in Java and Python.</p>                       
<p>2. Experience with the following environments:</p>
<p>a. OGC Standards<br> 
b. OpenLayers<br> 
c. Java EE development language with Eclipse IDE<br> 
d. Databases (PostgreSQL or equivalent)<br> 
e. Web Server applications (Apache & Apache Tomcat or equivalent)<br> 
f. Web Services, Micro services<br> 
g. React<br> 
h. Spring framework<br> 
i. Version Control Systems<br> 
j. API, REST</p>

<p>3. Excellent communication skills in English and also French.</p>

<p>4. Fluency in English in both writing and verbal.</p>

<p>Highly Desirable experience:</p>

<p>1. 3D WEB Development: Three.js and/or Cesium.js<br> 
2. Mobile apps development<br> 
3. Experience with Docker development environment.<br> 
4. Experience with the development of cloud-enabled solutions<br> 
5. Experience with system design and integration in at least one of the following domains of applications: earth observation, remote sensing, image processing, and rendering<br> 
6. Experience in supporting and monitoring IT corporate infrastructure including application servers and networks in both Linux and Windows environments.<br> 
7. Experience with AI agents<br> 
8. Understanding geospatial data formats<br> 
9. Experience integrating real‑time data streams.<br> 
10. Strong troubleshooting and customer‑support mindset.</p>

<p>Job Function: </p>

<p>1. System design and programming, integration, and testing.<br> 
2. Designing, developing, and integrating solutions for earth observation and environment monitoring.<br> 
3. Work predominantly on new development as well as on enhancements and maintenance of existing products.<br> 
4. Collaborating closely with the client, ensuring the most effective solution for addressing their needs.<br> 
5. Assisting in managing, monitoring and supporting the corporate IT infrastructure.<br> 
6. Commitment to staying current with emerging technologies and familiarity with the application of AI agents in software development.</p>
                        <div class="job-skills">
                            <span class="skill-chip">MID-Level Full-Stack</span>
                    
                        </div>
                    </div>
                    <div class="job-card-footer">
                        <span class="job-type-badge badge-fulltime">Full-Stack</span>
                        <a href="https://ca.indeed.com/viewjob?jk=ff5d85415067b0d8&from=shareddesktop_copy" class="btn-apply">
                            <i class="bi bi-file-person"></i> Apply Now
                    </a>
                    </div>
                </div>
            </div>
            <!-- JOB 2 -->
            <div class="col-lg-6">
                <div class="job-card">
                    <div class="job-card-header">
                        <span class="job-dept">Software Development</span>
                        <h4>Sr. Full-Stack Software Developer (GIS) for IES Canada</h4>
                    </div>
                    <div class="job-card-body">
                        <div class="job-meta">
                            <span><i class="bi bi-geo-alt-fill"></i> Pointe-Claire, Montréal, QC</span>
                            <span><i class="bi bi-clock-fill"></i> Full-Time</span>
                            <span><i class="bi bi-building"></i> On-Site</span>
                        </div>
                        <p>This is a full-time on-site role for a Sr. Lead Full-Stack Software Developer, to be based in Montreal, Québec, Canada.As we respond to customer project bids, the candidate must demonstrate not only strong development capabilities, as outlined below, but also the ability to accurately estimate the effort required to deliver the project. This includes a solid understanding of project estimation methodologies and proven experience in applying project management best practices. </p>
<p>The role involves developing and maintaining both front-end and back-end components of software applications, ensuring their seamless integration and functionality. Daily tasks include collaborating with cross-functional teams, troubleshooting, and optimizing system performance. The role also requires staying up to date with emerging technologies to innovate and enhance software solutions.</p>

 <p>Job Qualifications<p>

<p> Bachelor's degree in Computer Science, Software Engineering, or a related field.<br> 
10+ years of experience in Full-Stack Software Development & Systems Integration with the ability to troubleshoot, fix, and optimize.<br> 
Expertise in Front-End Development (Web Mapping Frameworks).<br> 
Expertise in Back-End Web Development (Integration).<br> 
Experience with WebGIS workflows such as OGC Standards.<br> 
Experience working Geospatial Data Processing<br> 
Experience working Spatial Databases<br> 
Domain Specific Experience: Understanding the software development for hydromet, environmental monitoring, or early‑warning systems is a bonus.<br> 
Additionally, commitment to staying current with emerging technologies and familiarity with the application of AI agents in software development would be considered an asset.<br> 
Strong problem-solving and critical-thinking abilities.<br> 
A solid understanding of project estimation methodologies<br> 
Sr. level experience applying project management best practices<br> 
Demonstrated expertise in English is required; expertise in French is considered a strong asset.<br> 
Proven ability to lead teams<br> 
</P>


                        <div class="job-skills">
                            <span class="skill-chip">Sr Level Expert Full-Stack</span>
                    
                        </div>
                    </div>
                    <div class="job-card-footer">
                        <span class="job-type-badge badge-fulltime">Sr. Lvl. Full-Stack</span>
                        <a href="https://ca.indeed.com/viewjob?jk=c01a09a4cd6fa9f8&from=shareddesktop_copy"  class="btn-apply">
                            <i class="bi bi-file-person"></i> Apply Now
                    </a>
                    </div> 
                    
                </div>
            </div>
<!-- JOB 3 -->
              <div class="col-lg-6">
                <div class="job-card">
                    <div class="job-card-header">
                        <span class="job-dept">Software Development</span>
                        <h4>Sr. Software Developer (GIS) for IES India</h4>
                    </div>
                    <div class="job-card-body">
                        <div class="job-meta">
                            <span><i class="bi bi-geo-alt-fill"></i> Noida, UP, India</span>
                            <span><i class="bi bi-clock-fill"></i> Full-Time</span>
                            <span><i class="bi bi-building"></i> On-Site</span>
                        </div>
                        <p>We are looking for 1 experienced Full-time, Senior Full-Stack Software Developer to join our Noida, India team. The ideal candidate will have demonstrated experience developing enterprise web applications and be comfortable contributing to software design, development, testing, and project estimation. Therefore, a commitment to collaborative problem-solving, and quality products is important.</p>

<p>Responsibilities:</p>

<p>Design, develop, test, and deploy web applications.<br>
Build scalable solutions using Java, Spring Boot, React, and JavaScript.<br>
Analyze requirements and translate them into technical solutions.<br>
Troubleshoot, optimize, and maintain applications.<br>
Prepare development estimates and support project planning.<br>
Collaborate with cross-functional teams.<br>
Stay up to date with emerging technologies, frameworks, and industry best practices<br>
Assisting in managing, monitoring and supporting the corporate IT infrastructure.<br>
</p>
                       
<p>Mandatory experience:</p>
<p>8+ years of software development experience.<br>
Bachelor's degree in Computer Science or related field.<br>
Excellent problem-solving and communication skills.<br>
Experience with Git and modern development practices.<br>
Expert level skills in: Java , Spring Boot, React.j, JavaScript, Database Development<br>
Fluency in English in both writing and verbal.<br>
</p>

<p>Nice to Have / Bonus Skills</p>

<p>Three.js and/or Cesium.js<br> 
AI/ML application development experience.<br>
Knowledge of WebGIS or geospatial technologies.<br>
Domain knowledge in environmental, meteorological, or hydrological forecasting systems.<br>
Knowledge algorithm design and development.<br>
</p>


                        <div class="job-skills">
                            <span class="skill-chip">Sr. Software-Developer</span>
                    
                        </div>
                    </div>
                    <div class="job-card-footer">
                        <span class="job-type-badge badge-fulltime">Expert</span>
                        <a href="https://in.indeed.com/viewjob?jk=0c592aa11fbd8528&from=shareddesktop_copy" class="btn-apply">
                            <i class="bi bi-file-person"></i> Apply Now
                    </a>
                    </div>
                </div>
            </div>
            
<!-- JOB 4 -->
            
            <div class="col-lg-6">
                <div class="job-card">
                    <div class="job-card-header">
                        <span class="job-dept">Software Development</span>
                        <h4>Advanced Software Developer (GIS) for IES India</h4>
                    </div>
                    <div class="job-card-body">
                        <div class="job-meta">
                            <span><i class="bi bi-geo-alt-fill"></i> Noida, UP, India</span>
                            <span><i class="bi bi-clock-fill"></i> Full-Time</span>
                            <span><i class="bi bi-building"></i> On-Site</span>
                        </div>
                        <p>We are looking for 1 experienced Full-time, Mid Full-Stack Software Developer to join our Noida, India team. The ideal candidate will have demonstrated experience developing enterprise web applications and be comfortable contributing to software design, development, testing. Therefore, a commitment to collaborative problem-solving and quality products is important.</p>

<p>Responsibilities:</p>

<p>Design, develop, test, and deploy web applications.<br>
Build scalable solutions using Java, Spring Boot, React, and JavaScript.<br>
Analyze requirements and translate them into technical solutions.<br>
Troubleshoot, optimize, and maintain applications.<br>
Collaborate with cross-functional teams.<br>
Stay up to date with emerging technologies, frameworks, and industry best practices<br>
Assisting in managing, monitoring and supporting the corporate IT infrastructure.<br>
</p>
                       
<p>Mandatory experience:</p>
<p>5+ years of software development experience.<br>
Bachelor's degree in Computer Science or related field.<br>
Excellent problem-solving and communication skills.<br>
Experience with Git and modern development practices.<br>
Advanced-level skills in: Java, Spring Boot, React.j, JavaScript, Database Development<br>
Fluency in English in both writing and verbal.<br>
</p>


<p>Nice to Have / Bonus Skills</p>

<p>3D WEB Development: Three.js and/or Cesium.js<br> 
AI/ML application development experience.<br>
Knowledge of WebGIS or geospatial technologies.<br>
Domain knowledge in environmental, meteorological, or hydrological forecasting systems.<br>
Knowledge of algorithm design and development.<br>
</p>

                        <div class="job-skills">
                            <span class="skill-chip">Mid Software-Developer</span>
                    
                        </div>
                    </div>
                    <div class="job-card-footer">
                        <span class="job-type-badge badge-fulltime">Advanced</span>
                        <a href="https://in.indeed.com/viewjob?jk=265b19c977d40525&from=shareddesktop_copy" class="btn-apply">
                            <i class="bi bi-file-person"></i> Apply Now
                    </a>
                    </div>
                </div>
            </div>

    <!-- JOB 5 -->
            <!--div class="col-lg-6">
                <div class="job-card">
                    <div class="job-card-header">
                        <span class="job-dept">Meteorology &amp; Science</span>
                        <h4>Meteorology &amp; Systems Specialist</h4>
                    </div>
                    <div class="job-card-body">
                        <div class="job-meta">
                            <span><i class="bi bi-geo-alt-fill"></i> Pointe-Claire, Montréal, QC</span>
                            <span><i class="bi bi-clock-fill"></i> Full-Time</span>
                            <span><i class="bi bi-airplane"></i> Travel Required</span>
                        </div>
                        <p>Support the integration, configuration and deployment of IES meteorological software systems at client sites worldwide. You'll work with national weather services, conduct training sessions and provide technical support for Met-WebGIS, WAFS-WebGIS and related platforms.</p>
                        <div class="job-skills">
                            <span class="skill-chip">Meteorology</span>
                            <span class="skill-chip">WMO Standards</span>
                            <span class="skill-chip">GRIB / BUFR</span>
                            <span class="skill-chip">Linux</span>
                            <span class="skill-chip">Technical Training</span>
                        </div>
                    </div>
                    <div class="job-card-footer">
                        <span class="job-type-badge badge-fulltime">Full-Time</span>
                        <a href="#apply" class="btn-apply">
                            <i class="bi bi-file-person"></i> Apply Now
                        </a>
                    </div>
                </div>
            </div>

            

    <!-- JOB 6 -->
            <!--div class="col-lg-6">
                <div class="job-card">
                    <div class="job-card-header">
                        <span class="job-dept">Business Development</span>
                        <h4>Technical Sales &amp; Business Development</h4>
                    </div>
                    <div class="job-card-body">
                        <div class="job-meta">
                            <span><i class="bi bi-geo-alt-fill"></i> Pointe-Claire, Montréal, QC</span>
                            <span><i class="bi bi-clock-fill"></i> Full-Time</span>
                            <span><i class="bi bi-globe"></i> International Markets</span>
                        </div>
                        <p>Identify and develop new business opportunities for IES products and services in international meteorological and environmental markets. Prepare proposals, respond to tenders and build relationships with government agencies, international organizations and partner companies.</p>
                        <div class="job-skills">
                            <span class="skill-chip">Proposal Writing</span>
                            <span class="skill-chip">International Sales</span>
                            <span class="skill-chip">Met / Hydro Sector</span>
                            <span class="skill-chip">French / English</span>
                        </div>
                    </div>
                    <div class="job-card-footer">
                        <span class="job-type-badge badge-fulltime">Full-Time</span>
                        <a href="#apply" class="btn-apply">
                            <i class="bi bi-send"></i> Apply Now
                        </a>
                    </div>
                </div>
            </div>

<!-- JOB 7 — INTERNSHIP -->
            <!---div class="col-lg-6">
                <div class="job-card">
                    <div class="job-card-header">
                        <span class="job-dept">Software Development — Internship</span>
                        <h4>Software Developer Intern</h4>
                    </div>
                    <div class="job-card-body">
                        <div class="job-meta">
                            <span><i class="bi bi-geo-alt-fill"></i> Pointe-Claire, Montréal, QC</span>
                            <span><i class="bi bi-clock-fill"></i> 4–8 Months</span>
                            <span><i class="bi bi-mortarboard-fill"></i> Student / Co-op</span>
                        </div>
                        <p>Join the IES development team as a co-op or internship student. You'll contribute to real product features and internal tools — gaining hands-on experience with geospatial web applications, data processing pipelines and professional software development practices.</p>
                        <div class="job-skills">
                            <span class="skill-chip">Python or JavaScript</span>
                            <span class="skill-chip">Web Development</span>
                            <span class="skill-chip">Databases</span>
                            <span class="skill-chip">Git</span>
                        </div>
                    </div>
                    <div class="job-card-footer">
                        <span class="job-type-badge badge-internship">Internship / Co-op</span>
                        <a href="#apply" class="btn-apply">
                            <i class="bi bi-send"></i> Apply Now
                        </a>
                    </div>
                </div>
            </div>

        </div>

        <!-- ══════════════════════════════════════════════════════════════
             UNCOMMENT THE BLOCK BELOW AND REMOVE THE JOB CARDS ABOVE
             when there are no current openings:

        <div class="no-openings">
            <i class="bi bi-inbox"></i>
            <h3>No Current Openings</h3>
            <p>We don't have any open positions at the moment, but we're always interested in connecting with talented people. Submit a spontaneous application below and we'll keep your CV on file for future opportunities.</p>
            <a href="#apply" class="btn-cta-white" style="background:#005baa; color:#fff;">
                <i class="bi bi-send me-2"></i>Submit Your CV
            </a>
        </div>
        ══════════════════════════════════════════════════════════════ -->

    </div>
</section>


<!-- ═══ HIRING PROCESS ════════════════════════════════════════════════ -->
<section class="section projects">
    <div class="container">
        <div class="text-center mb-5">
            <span class="sec-label">What to Expect</span>
            <h2>Our Hiring Process</h2>
            <p class="text-muted" style="max-width:560px; margin:0 auto;">
                We keep our process straightforward and respectful of your time.
            </p>
        </div>
        <div class="row g-3">
            <div class="col-md-6 col-lg-3">
                <div class="process-step">
                    <div class="step-number">1</div>
                    <div>
                        <h6>Application Screening</h6>
                        <p>We screen your application carefully. If your experiences are a good match, we'll short-list you and contact you.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-lg-3">
                <div class="process-step">
                    <div class="step-number">2</div>
                    <div>
                        <h6>Stage 1- Assessment</h6>
                        <p>We will also ask you to provide more details regarding your application so we can further assess your applications</p>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-lg-3">
                <div class="process-step">
                    <div class="step-number">3</div>
                    <div>
                        <h6>Technical Interview</h6>
                        <p>If your experiences match the role. You will be invited for a technical discussion with members of software development team</p>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-lg-3">
                <div class="process-step">
                    <div class="step-number">4</div>
                    <div>
                        <h6>Offer &amp; Onboarding</h6>
                        <p>If it's a mutual fit, we'll extend an offer and work with you on a smooth start date and onboarding plan.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>



                        

<!-- ═══ CTA ════════════════════════════════════════════════════════════ -->
<section class="cta-band">
    <div class="container text-center">
        <h2 class="mb-3">Want to Learn More About IES?</h2>
        <p class="mb-4" style="max-width:560px; margin:0 auto 32px;">
            Read about our company history, team and global project work before applying.
        </p>
        <div class="d-flex justify-content-center gap-3 flex-wrap">
            <a href="/about-ies.php" class="btn-cta-white">
                <i class="bi bi-building me-2"></i>About IES
            </a>
            <a href="/projects.php" class="btn-cta-outline">
                <i class="bi bi-layers me-2"></i>Our Projects
            </a>
        </div>
    </div>
</section>

<?php include 'footer.php'; ?>
