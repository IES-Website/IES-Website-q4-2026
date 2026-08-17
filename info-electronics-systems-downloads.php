<?php include 'header.php'; ?>

<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
<style>
    /* ── HERO ── */
    .page-hero { background: linear-gradient(135deg, #001829 0%, #052c65 60%, #005baa 100%); padding: 56px 0 44px; position: relative; overflow: hidden; }
    .page-hero::after { content: ''; position: absolute; right: -60px; top: -60px; width: 340px; height: 340px; border-radius: 50%; border: 55px solid rgba(8,121,144,0.10); pointer-events: none; }
    .page-hero h1 { color: #fff; }
    .page-hero p.lead { color: rgba(255,255,255,0.80); max-width: 660px; }
    .breadcrumb-item a { color: #00c8ff; text-decoration: none; }
    .breadcrumb-item.active { color: rgba(255,255,255,0.55); }
    .breadcrumb-item + .breadcrumb-item::before { color: rgba(255,255,255,0.35); }

    /* ── LABELS ── */
    .sec-label { font-size: 0.72rem; font-weight: 700; letter-spacing: 3px; text-transform: uppercase; color: #087990; display: block; margin-bottom: 6px; }

    /* ── DOWNLOAD CARD ── */
    .dl-card {
        background: #fff;
        border-radius: 12px;
        box-shadow: 0 3px 18px rgba(0,50,100,0.10);
        overflow: hidden;
        height: 100%;
        display: flex;
        flex-direction: column;
        transition: transform 0.22s, box-shadow 0.22s;
    }
    .dl-card:hover { transform: translateY(-5px); box-shadow: 0 14px 36px rgba(0,50,100,0.16); }

    .dl-card-header {
        padding: 28px 28px 20px;
        border-bottom: 1px solid #e8f1f8;
        display: flex;
        align-items: flex-start;
        gap: 16px;
    }
    .dl-icon-wrap {
        width: 56px; height: 56px; border-radius: 12px;
        display: flex; align-items: center; justify-content: center;
        font-size: 1.6rem; flex-shrink: 0;
    }
    .dl-icon-wrap.corp    { background: #eaf4fb; color: #005baa; }
    .dl-icon-wrap.wafs    { background: #fff3e0; color: #e65100; }
    .dl-icon-wrap.met     { background: #e8f5e9; color: #2e7d32; }

    .dl-card-header-text h4 { font-size: 1.05rem; font-weight: 700; color: #052c65; margin: 0 0 4px; line-height: 1.3; }
    .dl-card-header-text .dl-type { font-size: 0.72rem; font-weight: 700; letter-spacing: 2px; text-transform: uppercase; color: #087990; }

    .dl-card-body { padding: 20px 28px; flex: 1; }
    .dl-card-body p { font-size: 0.91rem; color: #556; line-height: 1.7; margin: 0; }

    .dl-card-meta {
        display: flex; gap: 16px; flex-wrap: wrap;
        padding: 14px 28px;
        background: #f4f8fc;
        border-top: 1px solid #dce8f0;
        font-size: 0.8rem; color: #778;
    }
    .dl-card-meta span { display: inline-flex; align-items: center; gap: 5px; }

    .dl-card-footer {
        padding: 18px 28px;
        border-top: 1px solid #e8f1f8;
    }
    .btn-download {
        display: inline-flex; align-items: center; gap: 9px;
        font-weight: 700; font-size: 0.9rem;
        padding: 11px 24px; border-radius: 7px;
        text-decoration: none; transition: all 0.2s;
        width: 100%; justify-content: center;
    }
    .btn-download.corp  { background: #005baa; color: #fff; }
    .btn-download.corp:hover  { background: #052c65; color: #fff; }
    .btn-download.wafs  { background: #e65100; color: #fff; }
    .btn-download.wafs:hover  { background: #bf360c; color: #fff; }
    .btn-download.met   { background: #2e7d32; color: #fff; }
    .btn-download.met:hover   { background: #1b5e20; color: #fff; }

    /* ── PDF PREVIEW STRIP ── */
    .pdf-thumb {
        width: 100%; height: 140px;
        background: linear-gradient(135deg, #dce8f0 0%, #b8d9ee 100%);
        display: flex; align-items: center; justify-content: center;
        font-size: 3.5rem; color: #005baa;
        position: relative; overflow: hidden;
    }
    .pdf-thumb::after {
        content: 'PDF';
        position: absolute; bottom: 10px; right: 14px;
        font-size: 0.65rem; font-weight: 800; letter-spacing: 2px;
        color: #005baa; opacity: 0.4;
    }
    .pdf-thumb.wafs { background: linear-gradient(135deg, #fff3e0 0%, #ffe0b2 100%); color: #e65100; }
    .pdf-thumb.wafs::after { color: #e65100; }
    .pdf-thumb.met  { background: linear-gradient(135deg, #e8f5e9 0%, #c8e6c9 100%); color: #2e7d32; }
    .pdf-thumb.met::after  { color: #2e7d32; }

    /* ── INFO BAND ── */
    .info-band {
        background: #f4f8fc;
        border-top: 1px solid #dce8f0;
        border-bottom: 1px solid #dce8f0;
        padding: 28px 0;
    }
    .info-band .info-item {
        display: flex; align-items: flex-start; gap: 14px;
    }
    .info-band .info-icon {
        width: 40px; height: 40px; border-radius: 10px;
        background: #eaf4fb; color: #005baa;
        display: flex; align-items: center; justify-content: center;
        font-size: 1.1rem; flex-shrink: 0;
    }
    .info-band .info-text h6 { font-weight: 700; color: #052c65; margin: 0 0 3px; font-size: 0.9rem; }
    .info-band .info-text p { font-size: 0.83rem; color: #778; margin: 0; }

    /* ── CTA ── */
    .cta-band { background: linear-gradient(135deg, #052c65 0%, #005baa 100%); padding: 56px 0; }
    .cta-band h2 { color: #fff; }
    .cta-band p { color: rgba(255,255,255,0.80); }
    .btn-cta-white { background: #fff; color: #052c65; font-weight: 700; border: none; padding: 12px 32px; border-radius: 6px; transition: background 0.2s, color 0.2s; text-decoration: none; display: inline-block; }
    .btn-cta-white:hover { background: #00c8ff; color: #fff; }
    .btn-cta-outline { border: 2px solid rgba(255,255,255,0.7); color: #fff; font-weight: 600; background: transparent; padding: 11px 30px; border-radius: 6px; transition: all 0.2s; text-decoration: none; display: inline-block; }
    .btn-cta-outline:hover { background: #fff; color: #052c65; }
</style>


<!-- ═══ HERO ══════════════════════════════════════════════════════════ -->
<section class="page-hero">
    <div class="container position-relative">
        <nav aria-label="breadcrumb" class="mb-3">
            <ol class="breadcrumb mb-0" style="background:transparent; padding:0;">
                <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                <li class="breadcrumb-item active">Downloads</li>
            </ol>
        </nav>
        <h1 class="mb-3">Downloads</h1>
        <p class="lead">Access the latest IES corporate and product brochures. All documents are available in PDF format and are free to download.</p>
    </div>
</section>


<!-- ═══ INFO BAND ══════════════════════════════════════════════════════ -->
<div class="info-band">
    <div class="container">
        <div class="row g-4 justify-content-center">
            <div class="col-md-4">
                <div class="info-item">
                    <div class="info-icon"><i class="bi bi-file-earmark-pdf"></i></div>
                    <div class="info-text">
                        <h6>PDF Format</h6>
                        <p>All brochures are provided as PDF files, viewable in any standard PDF reader.</p>
                    </div>
                </div>
            </div>
            <!--div class="col-md-4">
                <div class="info-item">
                    <div class="info-icon"><i class="bi bi-download"></i></div>
                    <div class="info-text">
                        <h6>Free to Download</h6>
                        <p>No registration required. Click any download button to save the file directly.</p>
                    </div>
                </div>
        </div-->
            <div class="col-md-4">
                <div class="info-item">
                    <div class="info-icon"><i class="bi bi-arrow-clockwise"></i></div>
                    <div class="info-text">
                        <h6>Up to Date</h6>
                        <p>Documents are updated regularly. Check back for the latest versions and new releases.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>


<!-- ═══ CORPORATE BROCHURES ════════════════════════════════════════════ -->
<section class="section bg-white">
    <div class="container">
        <div class="mb-5">
            <span class="sec-label">Corporate</span>
            <h2>Corporate Brochures</h2>
        </div>
        <div class="row g-4">

            <!-- IES Corporate Summary -->
            <div class="col-lg-4 col-md-6">
                <div class="dl-card">
                    <div class="pdf-thumb">
                        <i class="bi bi-building"></i>
                    </div>
                    <div class="dl-card-header">
                        <div class="dl-icon-wrap corp">
                            <i class="bi bi-file-earmark-pdf-fill"></i>
                        </div>
                        <div class="dl-card-header-text">
                            <div class="dl-type">Corporate Brochure</div>
                            <h4>IES Corporate Summary</h4>
                        </div>
                    </div>
                    <div class="dl-card-body">
                        <p>An overview of Info-Electronics Systems Inc. — covering our background, core competencies, quality management credentials, global project experience, and technology capabilities in meteorology, hydrology, remote sensing and environmental monitoring.</p>
                    </div>
                    <div class="dl-card-meta">
                        <span><i class="bi bi-file-earmark"></i> PDF</span>
                        <span><i class="bi bi-calendar3"></i> 2026</span>
                        <span><i class="bi bi-translate"></i> English / French</span>
                    </div>
                    <div class="dl-card-footer">
                        <a href="Corp-Brochures/IES-Doc-Corp-Summary-V4.2-2026-6-23-EN .pdf"
                           class="btn-download corp"
                           download="IESCorpSummaryV32026EN.pdf">
                            <i class="bi bi-download"></i> Download EN Brochure 
                        </a>
                          </div>
                            <div class="dl-card-footer"> 
                            <a href="Corp-Brochures/IES-Corp-Sommaire-V4.2-2026-6-23-FR .pdf"
                           class="btn-download corp"
                           download="IESCorpSummaryV32026EN.pdf">
                            <i class="bi bi-download"></i> Download FR Brochure
                        </a>
                      </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>


<!-- ═══ PRODUCT BROCHURES ══════════════════════════════════════════════ -->
<section class="section projects">
    <div class="container">
        <div class="mb-5">
            <span class="sec-label">Software Products</span>
            <h2>Product Brochures</h2>
        </div>

        <div class="row g-4">

            <!-- WAFS-WebGIS Brochure -->
            <div class="col-lg-4 col-md-6">
                <div class="dl-card">
                    <div class="pdf-thumb wafs">
                        <i class="bi bi-airplane"></i>
                    </div>
                    <div class="dl-card-header">
                        <div class="dl-icon-wrap wafs">
                            <i class="bi bi-file-earmark-pdf-fill"></i>
                        </div>
                        <div class="dl-card-header-text">
                            <div class="dl-type">Product Brochure</div>
                            <h4>WAFS-WebGIS</h4>
                        </div>
                    </div>
                    <div class="dl-card-body">
                        <p>Product brochure for the IES WAFS-WebGIS aviation weather system — including the SADIS-certified flight briefing system, Flight Plan Module, BUFR &amp; GRIB2 data handling, OPMET retrieval, and deployment options. Includes UK-Met SADIS certification details.</p>
                    </div>
                    <div class="dl-card-meta">
                        <span><i class="bi bi-file-earmark"></i> PDF</span>
                        <span><i class="bi bi-calendar3"></i> Q3 2026</span>
                        <span><i class="bi bi-translate"></i> English / French </span>
                    </div>
                    <div class="dl-card-footer">
                        <a href="Product-Brochures/IES-Brochure-WAFS-WebGIS-2026-Aug-07-EN.pdf"
                           class="btn-download wafs"
                           download="IES-Brochure-WAFS-WebGIS-2026-Aug-07-EN.pdf">
                            <i class="bi bi-download"></i> Download EN Brochure
                        </a>
                    </div>
                    <div class="dl-card-footer">
                        <a href="Product-Brochures/IES-Brochure-WAFS-WebGIS-2026-Aug-07-FR.pdf"
                           class="btn-download wafs"
                           download="IES-Brochure-WAFS-WebGIS-2026-Aug-07-FR.pdf">
                            <i class="bi bi-download"></i> Download FR Brochure
                             </a>
                </div>
            </div>
</div>
            <!-- Met-WebGIS Brochure -->
            <div class="col-lg-4 col-md-6">
                <div class="dl-card">
                    <div class="pdf-thumb met">
                        <i class="bi bi-cloud-sun"></i>
                    </div>
                    <div class="dl-card-header">
                        <div class="dl-icon-wrap met">
                            <i class="bi bi-file-earmark-pdf-fill"></i>
                        </div>
                        <div class="dl-card-header-text">
                            <div class="dl-type">Product Brochure</div>
                            <h4>Met-WebGIS &amp; 3D Modules</h4>
                        </div>
                    </div>
                    <div class="dl-card-body">
                        <p>Full product brochure for the IES Met-WebGIS meteorological forecasting platform and 3D visualization modules — covering data ingest &amp; processing, rendering &amp; visualization, analysis tools, alerts &amp; warnings, web publishing, and the 3D-Globe and 3DV-Cube add-in modules.</p>
                    </div>
                    <div class="dl-card-meta">
                        <span><i class="bi bi-file-earmark"></i> PDF</span>
                        <span><i class="bi bi-calendar3"></i> Q3 2026</span>
                        <span><i class="bi bi-translate"></i> English / French</span>
                    </div>
                    <div class="dl-card-footer">
                        <a href="Product-Brochures/IES-Met-WebGIS-with-3D-2026-Aug-12-EN.pdf"
                           class="btn-download met"
                           download="IES-Met-WebGIS-with-3D-2026-Aug-12-EN.pdf">
                            <i class="bi bi-download"></i> Download EN Brochure
                        </a>
                    </div>
                    <div class="dl-card-footer">
                        <a href="Product-Brochures/IES-Met-WebGiS-with-3D-2026-Aug-12-FR.pdf"
                           class="btn-download corp"
                           download="IES-Met-WebGiS-with-3D-2026-Aug-12-FR.pdf">
                            <i class="bi bi-download"></i> Download FR Brochure
                        </a>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>


<!-- ═══ ALL DOCUMENTS TABLE ════════════════════════════════════════════ -->
<section class="section bg-white">
    <div class="container">
        <div class="mb-4">
            <span class="sec-label">All Documents</span>
            <h2> Document Library</h2>
        </div>

        <div class="table-responsive" style="border-radius:10px; overflow:hidden; box-shadow: 0 3px 16px rgba(0,50,100,0.09);">
            <table class="table mb-0" style="font-size:0.9rem;">
                <thead style="background: #052c65; color: #fff;">
                    <tr>
                        <th style="padding:14px 20px; font-weight:600; border:none;">Document</th>
                        <th style="padding:14px 20px; font-weight:600; border:none;">Category</th>
                        <th style="padding:14px 20px; font-weight:600; border:none;">Date</th>
                        <th style="padding:14px 20px; font-weight:600; border:none;">Language</th>
                        <th style="padding:14px 20px; font-weight:600; border:none;">Brochure</th>
                        <th style="padding:14px 20px; font-weight:600; border:none;"></th>
                    </tr>
                </thead>
                <tbody>
                    <tr style="background:#fff; border-bottom:1px solid #e8f1f8;">
                        <td style="padding:14px 20px; vertical-align:middle;">
                            <div style="display:flex; align-items:center; gap:10px;">
                                <i class="bi bi-file-earmark-pdf-fill" style="font-size:1.3rem; color:#005baa;"></i>
                                <span style="font-weight:600; color:#052c65;">IES Project Profile Summary</span>
                            </div>
                        </td>
                           <!-- Project profile Download -->
                        <td style="padding:14px 20px; vertical-align:middle; color:#556;">Project profile</td>
                        <td style="padding:14px 20px; vertical-align:middle; color:#556;">Q3 2026</td>
                        <td style="padding:14px 20px; vertical-align:middle; color:#556;">EN/FR</td>
                        <td style="padding:14px 20px; vertical-align:middle;">
                            <a href="Corp-Brochures/IES-CURRENT-PROJECTS-2025-2026-EN.pdf"
                               download="IES-CURRENT-PROJECTS-2025-2026-EN.pdf"
                               style="display:inline-flex; align-items:center; gap:6px; font-weight:700; font-size:0.82rem; color:#005baa; text-decoration:none; background:#eaf4fb; padding:6px 14px; border-radius:6px; transition:all 0.2s;"
                               onmouseover="this.style.background='#005baa'; this.style.color='#fff';"
                               onmouseout="this.style.background='#eaf4fb'; this.style.color='#005baa';">
                                <i class="bi bi-download"></i> EN Download
                            </a>
                             <br><br>
                            <!-- FR Download -->
                            <a href="Corp-Brochures/IES-CURRENT-PROJECTS-2025-2026-FR.pdf"
                           download="IES-CURRENT-PROJECTS-2025-2026-FR.pdff"
                           style="display:inline-flex; align-items:center; gap:6px; font-weight:700; font-size:0.82rem; color:#005baa; text-decoration:none; background:#eaf4fb; padding:6px 14px; border-radius:6px; transition:all 0.2s;"
                           onmouseover="this.style.background='#005baa'; this.style.color='#fff';"
                           onmouseout="this.style.background='#eaf4fb'; this.style.color='#005baa';">
                            <i class="bi bi-download"></i> FR Download
                            </a>
                        </td>
                    </tr>
                      <!-- EWS4All Download -->
                    <tr style="background:#fafcfe; border-bottom:1px solid #e8f1f8;">
                        <td style="padding:14px 20px; vertical-align:middle;">
                            <div style="display:flex; align-items:center; gap:10px;">
                                <i class="bi bi-file-earmark-pdf-fill" style="font-size:1.3rem; color:#e65100;"></i>
                                <span style="font-weight:600; color:#052c65;">IES-HYDS-EW4All Brochure</span>
                            </div>
                        </td>
                        <td style="padding:14px 20px; vertical-align:middle; color:#556;">Software Product</td>
                        <td style="padding:14px 20px; vertical-align:middle; color:#556;">Q3 2026</td>
                        <td style="padding:14px 20px; vertical-align:middle; color:#556;">EN/FR</td>
                        <td style="padding:14px 20px; vertical-align:middle;">
                            <a href="Product-Brochures/IES-EWS-Introduction-2026-Aug-07-EN.pdf"
                               download="IES-EWS-Introduction-2026-Aug-07-EN.pdf"
                               style="display:inline-flex; align-items:center; gap:6px; font-weight:700; font-size:0.82rem; color:#e65100; text-decoration:none; background:#fff3e0; padding:6px 14px; border-radius:6px; transition:all 0.2s;"
                               onmouseover="this.style.background='#e65100'; this.style.color='#fff';"
                               onmouseout="this.style.background='#fff3e0'; this.style.color='#e65100';">
                                <i class="bi bi-download"></i> EN Download
                            </a>
                             <br><br>
                    <!-- FR Download -->
                    <a href="Product-Brochures/IES-EWS-Introduction-2026-Aug-07-FR.pdf"
                     download="IES-EWS-Introduction-2026-Aug-07-FR.pdf"
                       style="display:inline-flex; align-items:center; gap:6px; font-weight:700; font-size:0.82rem; color:#e65100; text-decoration:none; background:#fff3e0; padding:6px 14px; border-radius:6px; transition:all 0.2s;"
                   onmouseover="this.style.background='#e65100'; this.style.color='#fff';"
                   onmouseout="this.style.background='#fff3e0'; this.style.color='#e65100';">
                    <i class="bi bi-download"></i> FR Download
                        </a>
                        </td>
                    </tr>

                    <!-- ARGOS Download -->
                    <tr style="background:#fafcfe; border-bottom:1px solid #e8f1f8;">
                        <td style="padding:14px 20px; vertical-align:middle;">
                            <div style="display:flex; align-items:center; gap:10px;">
                                <i class="bi bi-file-earmark-pdf-fill" style="font-size:1.3rem; color:#e65100;"></i>
                                <span style="font-weight:600; color:#052c65;">IES-HYDS-ARGOS Brochure</span>
                            </div>
                        </td>
                        <td style="padding:14px 20px; vertical-align:middle; color:#556;">Software Product</td>
                        <td style="padding:14px 20px; vertical-align:middle; color:#556;">Q3 2026</td>
                        <td style="padding:14px 20px; vertical-align:middle; color:#556;">EN/FR</td>
                        <td style="padding:14px 20px; vertical-align:middle;">
                            <a href="Product-Brochures/IES-HYDS-System-2026-Aug-07-EN.pdf"
                               download="IES-HYDS-System-2026-Aug-07-EN.pdf"
                               style="display:inline-flex; align-items:center; gap:6px; font-weight:700; font-size:0.82rem; color:#e65100; text-decoration:none; background:#fff3e0; padding:6px 14px; border-radius:6px; transition:all 0.2s;"
                               onmouseover="this.style.background='#e65100'; this.style.color='#fff';"
                               onmouseout="this.style.background='#fff3e0'; this.style.color='#e65100';">
                                <i class="bi bi-download"></i> EN Download
                            </a>
                             <br><br>
                    <!-- FR Download -->
                    <a href="Product-Brochures/IES-HYDS-System-2026-Aug-17-FR.pdf"
                     download="IES-HYDS-System-2026-Aug-17-FR.pdf"
                       style="display:inline-flex; align-items:center; gap:6px; font-weight:700; font-size:0.82rem; color:#e65100; text-decoration:none; background:#fff3e0; padding:6px 14px; border-radius:6px; transition:all 0.2s;"
                   onmouseover="this.style.background='#e65100'; this.style.color='#fff';"
                   onmouseout="this.style.background='#fff3e0'; this.style.color='#e65100';">
                    <i class="bi bi-download"></i> FR Download
                        </a>
                        </td>
                    </tr>
                     <!-- AMDAR Download -->
                    <tr style="background:#fff;">
                        <td style="padding:14px 20px; vertical-align:middle;">
                            <div style="display:flex; align-items:center; gap:10px;">
                                <i class="bi bi-file-earmark-pdf-fill" style="font-size:1.3rem; color:#2e7d32;"></i>
                                <span style="font-weight:600; color:#052c65;">AMDAR</span>
                            </div>
                        </td>
                        <td style="padding:14px 20px; vertical-align:middle; color:#556;">Software Product</td>
                        <td style="padding:14px 20px; vertical-align:middle; color:#556;">Q1 2026</td>
                        <td style="padding:14px 20px; vertical-align:middle; color:#556;">EN/FR</td>
                        <td style="padding:14px 20px; vertical-align:middle;">
                            <a href="Product-Brochures/AMDAR-brochure-V1-2026-EN.pdf"
                               download="AMDAR-brochure-V1-2026-EN.pdf"
                               style="display:inline-flex; align-items:center; gap:6px; font-weight:700; font-size:0.82rem; color:#2e7d32; text-decoration:none; background:#e8f5e9; padding:6px 14px; border-radius:6px; transition:all 0.2s;"
                               onmouseover="this.style.background='#2e7d32'; this.style.color='#fff';"
                               onmouseout="this.style.background='#e8f5e9'; this.style.color='#2e7d32';">
                                <i class="bi bi-download"></i> EN Download
                            </a>
                            <br><br>
            <!-- FR Download -->
                <a href="Product-Brochures/IES-AMDAR-Tri-V1-2026-FR.pdf"
       download="AMDAR-brochure-V1-2026-FR.pdf"
       style="display:inline-flex; align-items:center; gap:6px; font-weight:700; font-size:0.82rem; color:#2e7d32; text-decoration:none; background:#e8f5e9; padding:6px 14px; border-radius:6px; transition:all 0.2s;"
       onmouseover="this.style.background='#2e7d32'; this.style.color='#fff';"
       onmouseout="this.style.background='#e8f5e9'; this.style.color='#2e7d32';">
        <i class="bi bi-download"></i> FR Download
    </a>

</td>            
</tr>
                     <!-- Davis Download -->
                     <tr style="background:#fff;">
                        <td style="padding:14px 20px; vertical-align:middle;">
                            <div style="display:flex; align-items:center; gap:10px;">
                                <i class="bi bi-file-earmark-pdf-fill" style="font-size:1.3rem; color:#2e7d32;"></i>
                                <span style="font-weight:600; color:#052c65;">Davis Instruments</span>
                            </div>
                        </td>
                        <td style="padding:14px 20px; vertical-align:middle; color:#556;">Equipment Partners</td>
                        <td style="padding:14px 20px; vertical-align:middle; color:#556;">Q4 2025</td>
                        <td style="padding:14px 20px; vertical-align:middle; color:#556;">EN/FR</td>
                        <td style="padding:14px 20px; vertical-align:middle;">
                            <a href="Product-Brochures/IES-Davis-AgS-BrochVT9.1-2025-12-1-ENFR.pdf"
                               download="IES-Davis-AgS-BrochVT9.1-2025-12-1-ENFR.pdf"
                               style="display:inline-flex; align-items:center; gap:6px; font-weight:700; font-size:0.82rem; color:#2e7d32; text-decoration:none; background:#e8f5e9; padding:6px 14px; border-radius:6px; transition:all 0.2s;"
                               onmouseover="this.style.background='#2e7d32'; this.style.color='#fff';"
                               onmouseout="this.style.background='#e8f5e9'; this.style.color='#2e7d32';">
                                <i class="bi bi-download"></i> EN/FR Download
                            </a> 
                        </td>            
                    </tr>
                      <!-- Eko Download -->
                     <tr style="background:#fff;">
                        <td style="padding:14px 20px; vertical-align:middle;">
                            <div style="display:flex; align-items:center; gap:10px;">
                                <i class="bi bi-file-earmark-pdf-fill" style="font-size:1.3rem; color:#2e7d32;"></i>
                                <span style="font-weight:600; color:#052c65;">Eko Instruments</span>
                            </div>
                        </td>
                        <td style="padding:14px 20px; vertical-align:middle; color:#556;">Equipment Partners</td>
                        <td style="padding:14px 20px; vertical-align:middle; color:#556;">Q3 2025</td>
                        <td style="padding:14px 20px; vertical-align:middle; color:#556;">EN/FR</td>
                        <td style="padding:14px 20px; vertical-align:middle;">
                            <a href="Product-Product-Brochures/IES-Eko-BrochV2-2025-Q3-ENFR.pdf"
                               download="IES-Eko-BrochV2-2025-Q3-ENFR.pd"
                               style="display:inline-flex; align-items:center; gap:6px; font-weight:700; font-size:0.82rem; color:#2e7d32; text-decoration:none; background:#e8f5e9; padding:6px 14px; border-radius:6px; transition:all 0.2s;"
                               onmouseover="this.style.background='#2e7d32'; this.style.color='#fff';"
                               onmouseout="this.style.background='#e8f5e9'; this.style.color='#2e7d32';">
                                <i class="bi bi-download"></i> EN/FR Download
                            </a> 
                        </td>            
                    </tr>
                     <!-- Lufft Download -->
                     <tr style="background:#fff;">
                        <td style="padding:14px 20px; vertical-align:middle;">
                            <div style="display:flex; align-items:center; gap:10px;">
                                <i class="bi bi-file-earmark-pdf-fill" style="font-size:1.3rem; color:#2e7d32;"></i>
                                <span style="font-weight:600; color:#052c65;">Lufft Instruments</span>
                            </div>
                        </td>
                        <td style="padding:14px 20px; vertical-align:middle; color:#556;">Equipment Partners</td>
                        <td style="padding:14px 20px; vertical-align:middle; color:#556;">Q3 2026</td>
                        <td style="padding:14px 20px; vertical-align:middle; color:#556;">EN/FR</td>
                        <td style="padding:14px 20px; vertical-align:middle;">
                            <a href="Product-Brochures/IES-Lufft-BrochureV3-2026-6.pdf"
                               download="IES-Lufft-BrochureV3-2026-6.pdf"
                               style="display:inline-flex; align-items:center; gap:6px; font-weight:700; font-size:0.82rem; color:#2e7d32; text-decoration:none; background:#e8f5e9; padding:6px 14px; border-radius:6px; transition:all 0.2s;"
                               onmouseover="this.style.background='#2e7d32'; this.style.color='#fff';"
                               onmouseout="this.style.background='#e8f5e9'; this.style.color='#2e7d32';">
                                <i class="bi bi-download"></i> EN/FR Download
                            </a> 
                        </td>            
                    </tr>
                    <!-- OSI Download -->
                     <tr style="background:#fff;">
                        <td style="padding:14px 20px; vertical-align:middle;">
                            <div style="display:flex; align-items:center; gap:10px;">
                                <i class="bi bi-file-earmark-pdf-fill" style="font-size:1.3rem; color:#2e7d32;"></i>
                                <span style="font-weight:600; color:#052c65;">OSI Instruments</span>
                            </div>
                        </td>
                        <td style="padding:14px 20px; vertical-align:middle; color:#556;">Equipment Partners</td>
                        <td style="padding:14px 20px; vertical-align:middle; color:#556;">Q3 2026</td>
                        <td style="padding:14px 20px; vertical-align:middle; color:#556;">EN/FR</td>
                        <td style="padding:14px 20px; vertical-align:middle;">
                            <a href="Product-Brochures/IES-OSI-BrochureV3-2026-6-ENFR.pdf"
                               download="IES-OSI-BrochureV3-2026-6-ENFR.pdf"
                               style="display:inline-flex; align-items:center; gap:6px; font-weight:700; font-size:0.82rem; color:#2e7d32; text-decoration:none; background:#e8f5e9; padding:6px 14px; border-radius:6px; transition:all 0.2s;"
                               onmouseover="this.style.background='#2e7d32'; this.style.color='#fff';"
                               onmouseout="this.style.background='#e8f5e9'; this.style.color='#2e7d32';">
                                <i class="bi bi-download"></i> EN/FR Download
                            </a> 
                        </td>            
                    </tr>
                    <!-- RDX Download -->
                     <tr style="background:#fff;">
                        <td style="padding:14px 20px; vertical-align:middle;">
                            <div style="display:flex; align-items:center; gap:10px;">
                                <i class="bi bi-file-earmark-pdf-fill" style="font-size:1.3rem; color:#2e7d32;"></i>
                                <span style="font-weight:600; color:#052c65;">RDX Instruments</span>
                            </div>
                        </td>
                        <td style="padding:14px 20px; vertical-align:middle; color:#556;">Equipment Partners</td>
                        <td style="padding:14px 20px; vertical-align:middle; color:#556;">Q3 2025</td>
                        <td style="padding:14px 20px; vertical-align:middle; color:#556;">EN/FR</td>
                        <td style="padding:14px 20px; vertical-align:middle;">
                            <a href="Product-Brochures/IES-RDX-V5-Q32025-ENFR.pdf"
                               download="IES-RDX-V5-Q32025-ENFR.pdf"
                               style="display:inline-flex; align-items:center; gap:6px; font-weight:700; font-size:0.82rem; color:#2e7d32; text-decoration:none; background:#e8f5e9; padding:6px 14px; border-radius:6px; transition:all 0.2s;"
                               onmouseover="this.style.background='#2e7d32'; this.style.color='#fff';"
                               onmouseout="this.style.background='#e8f5e9'; this.style.color='#2e7d32';">
                                <i class="bi bi-download"></i> EN/FR Download
                            </a> 
                        </td>            
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</section>


<!-- ═══ CTA ═══════════════════════════════════════════════════════════ -->
<section class="cta-band">
    <div class="container text-center">
        <h2 class="mb-3">Need More Information?</h2>
        <p class="mb-4" style="max-width:520px; margin:0 auto 32px;">
            Can't find what you're looking for? Contact us directly and our team will be happy to send you the documentation you need.
        </p>
        <div class="d-flex justify-content-center gap-3 flex-wrap">
            <a href="/info-electronics-systems-contact-us.php" class="btn-cta-white">
                <i class="bi bi-envelope me-2"></i>Contact Us
            </a>
            <a href="/about-ies.php" class="btn-cta-outline">
                <i class="bi bi-building me-2"></i>About IES
            </a>
        </div>
    </div>
</section>

<?php include 'footer.php'; ?>
