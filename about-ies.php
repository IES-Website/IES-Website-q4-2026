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

</style>

<!-- HERO SECTION -->
<section class="page-hero">
    <div class="container position-relative">
        <nav aria-label="breadcrumb" class="mb-3">
            <ol class="breadcrumb mb-0" style="background:transparent; padding:0;">
                <li class="breadcrumb-item"><a href="professional-services.php">What We Do</a></li>
                <li class="breadcrumb-item active">About Us</li>
            </ol>
        </nav>
        <h1 class="mb-3">About Us</h1>
        <p class="lead"></p>
    </div>

<!--section class="hero" style="background-image: url('images/hero212529.png');">
    <div class="hero-content">
        <h1>About Us</h1>
        <h3></h3>      
    </div>
</section>


<!-- ABOUT US -->
<div class="card">
    <div class="card-body text-left">
        <div class="card card-img"> 
           
            <div class="card-body">
                <h2>Company</h2>
                <p>
                    Incorporated in 1981, Info-Electronics Systems Inc. (IES) is an engineering, integration and project management company. 
                    Working in the field of computer-based technologies, IES develops systems and application software for Meteorology, Hydrology, 
                    Remote Sensing, Environmental Monitoring, Communications and Instrumentation. With headquarters in Montreal, Canada, 
                    IES has an additional office in New Delhi, India. </p>
                    
                    <p>We have a strong Process Management Methodology as our Quality Management System (QMS)
                    is registered as being in conformity with ISO 9001:2015. IES’ success can be attributed to our experienced and motivated staff, 
                    the state-of-the-art technology we utilize and develop, and our dedication to Research & Development and Quality Assurance.
                    </p>
                          </div>
         </div>
</section>

<!-- FEATURE TILES WITH IMAGES -->
<section class="section">
    <div class="container card-grid">
        <div class="row">
             <div class="col-12 mb-4">

        <div class="card border-0 staff-card text-center ">

  <!--HA Photo -->
  <img src="images/staff/ha-profile.jpg"
    alt="Staff Photo"
    class="rounded-circle object-fit-cover mx-auto mt-3 staff-photo"
      style="width: 150px; height: 150px;"
      >

  <div class="card-body">

    <!-- Name -->
    <h5 class="fw-semibold mb-2">
      Dr. Harinder P.S. Ahluwalia<br>
      <span class="fw-normal">President & CEO</span>
    </h5>

    <!-- LinkedIn Icon -->
    <a  
      href="https://www.linkedin.com/in/harinder-ahluwalia-54091713/"
      class="linkedin-icon d-inline-block mt-1"
      target="_blank"
      rel="noopener noreferrer"
    >
      <svg xmlns="http://www.w3.org/2000/svg" 
           width="28" height="28" 
           fill="currentColor" 
           class="bi bi-linkedin"
           viewBox="0 0 16 16">
        <path d="M0 1.146C0 .513.526 0 1.175 0h13.65C15.474 0 16 .513 
                 16 1.146v13.708c0 .633-.526 1.146-1.175 
                 1.146H1.175C.526 16 0 15.487 0 14.854zm4.943 
                 12.248V6.169H2.542v7.225zm-1.2-8.212c.837 0 
                 1.358-.554 1.358-1.248-.015-.709-.52-1.248-1.342-1.248S2.4 
                 3.226 2.4 3.934c0 .694.521 1.248 1.327 
                 1.248zm4.908 8.212V9.359c0-.216.016-.432.08-.586.173-.431.568-.878 
                 1.232-.878.869 0 1.216.662 1.216 
                 1.634v3.865h2.401V9.25c0-2.22-1.184-3.252-2.764-3.252-1.274 
                 0-1.845.7-2.165 1.193v.025h-.016l.016-.025V6.169h-2.4c.03.678 
                 0 7.225 0 7.225z"/>
      </svg>
    </a>

  </div>
</div>
        
        <div class="card border-0 staff-card text-center mb-4">
            
<!--JA Photo-->
      <img src="images/staff/JA-Profile.jpg"
    alt="Staff Photo"
    class="rounded-circle object-fit-cover mx-auto mt-3 staff-photo"
      style="width: 150px; height: 150px;"
      >

  <div class="card-body">

    <!-- Name -->
    <h5 class="fw-semibold mb-2">
      Jaspal Ahluwalia<br>
      <span class="fw-normal">Vice President</span>
    </h5>

    <!-- LinkedIn Icon -->
    <a  
      href="https://www.linkedin.com/in/jaspal-ahluwalia-23517728/"
      class="linkedin-icon d-inline-block mt-1"
      target="_blank"
      rel="noopener noreferrer"
    >
      <svg xmlns="http://www.w3.org/2000/svg" 
           width="28" height="28" 
           fill="currentColor" 
           class="bi bi-linkedin"
           viewBox="0 0 16 16">
        <path d="M0 1.146C0 .513.526 0 1.175 0h13.65C15.474 0 16 .513 
                 16 1.146v13.708c0 .633-.526 1.146-1.175 
                 1.146H1.175C.526 16 0 15.487 0 14.854zm4.943 
                 12.248V6.169H2.542v7.225zm-1.2-8.212c.837 0 
                 1.358-.554 1.358-1.248-.015-.709-.52-1.248-1.342-1.248S2.4 
                 3.226 2.4 3.934c0 .694.521 1.248 1.327 
                 1.248zm4.908 8.212V9.359c0-.216.016-.432.08-.586.173-.431.568-.878 
                 1.232-.878.869 0 1.216.662 1.216 
                 1.634v3.865h2.401V9.25c0-2.22-1.184-3.252-2.764-3.252-1.274 
                 0-1.845.7-2.165 1.193v.025h-.016l.016-.025V6.169h-2.4c.03.678 
                 0 7.225 0 7.225z"/>
      </svg>
    </a>

  </div>
</div>
        
        <div class="card border-0 staff-card text-center mb-4">      
  <!--AB Photo -->
  <img 
    src="images/staff/ab-profile.jpg"
    alt="Staff Photo"
     class="rounded-circle object-fit-cover mx-auto mt-3 staff-photo"
      style="width: 150px; height: 150px;">

  <div class="card-body">

    <!-- Name -->
    <h5 class="fw-semibold mb-2">
      Abdelmounim Brahm<br>
      <span class="fw-normal">Business Development</span>
    </h5>

    <!-- LinkedIn Icon -->
    <a  
      href="https://www.linkedin.com/in/abdel-brahm-5aab752a/"
      class="linkedin-icon d-inline-block mt-1"
      target="_blank"
      rel="noopener noreferrer"
    >
      <svg xmlns="http://www.w3.org/2000/svg" 
           width="28" height="28" 
           fill="currentColor" 
           class="bi bi-linkedin"
           viewBox="0 0 16 16">
        <path d="M0 1.146C0 .513.526 0 1.175 0h13.65C15.474 0 16 .513 
                 16 1.146v13.708c0 .633-.526 1.146-1.175 
                 1.146H1.175C.526 16 0 15.487 0 14.854zm4.943 
                 12.248V6.169H2.542v7.225zm-1.2-8.212c.837 0 
                 1.358-.554 1.358-1.248-.015-.709-.52-1.248-1.342-1.248S2.4 
                 3.226 2.4 3.934c0 .694.521 1.248 1.327 
                 1.248zm4.908 8.212V9.359c0-.216.016-.432.08-.586.173-.431.568-.878 
                 1.232-.878.869 0 1.216.662 1.216 
                 1.634v3.865h2.401V9.25c0-2.22-1.184-3.252-2.764-3.252-1.274 
                 0-1.845.7-2.165 1.193v.025h-.016l.016-.025V6.169h-2.4c.03.678 
                 0 7.225 0 7.225z"/>
      </svg>
    </a>

  </div>
</div>

<div class="card border-0 staff-card text-center mb-4">

  <!--KV Photo -->
  <img 
    src="images/staff/Kevin-S-Vohra.png"
    alt="Staff Photo"
    class="rounded-circle object-fit-cover mx-auto mt-3 staff-photo"
      style="width: 150px; height: 150px;"
  >

  <div class="card-body">

    <!-- Name -->
    <h5 class="fw-semibold mb-2">
      Kevin Vohra<br>
      <span class="fw-normal">Marketing Executive</span>
    </h5>

    <!-- LinkedIn Icon -->
    <a  
      href="https://www.linkedin.com/in/sanjiv-kevin-vohra-30910414a/"
      class="linkedin-icon d-inline-block mt-1"
      target="_blank"
      rel="noopener noreferrer"
    >
      <svg xmlns="http://www.w3.org/2000/svg" 
           width="28" height="28" 
           fill="currentColor" 
           class="bi bi-linkedin"
           viewBox="0 0 16 16">
        <path d="M0 1.146C0 .513.526 0 1.175 0h13.65C15.474 0 16 .513 
                 16 1.146v13.708c0 .633-.526 1.146-1.175 
                 1.146H1.175C.526 16 0 15.487 0 14.854zm4.943 
                 12.248V6.169H2.542v7.225zm-1.2-8.212c.837 0 
                 1.358-.554 1.358-1.248-.015-.709-.52-1.248-1.342-1.248S2.4 
                 3.226 2.4 3.934c0 .694.521 1.248 1.327 
                 1.248zm4.908 8.212V9.359c0-.216.016-.432.08-.586.173-.431.568-.878 
                 1.232-.878.869 0 1.216.662 1.216 
                 1.634v3.865h2.401V9.25c0-2.22-1.184-3.252-2.764-3.252-1.274 
                 0-1.845.7-2.165 1.193v.025h-.016l.016-.025V6.169h-2.4c.03.678 
                 0 7.225 0 7.225z"/>
      </svg>
    </a>

  </div>
</div>

      
  <!-- LM Photo -->
 <div class="card border-0 staff-card text-center mb-4">
  <img 
    src="images/staff/lm-profile.jpg"
    alt="Staff Photo"
    class="rounded-circle object-fit-cover mx-auto mt-3 staff-photo"
       style="width: 150px; height: 150px;"
  >

  <div class="card-body">

    <!-- Name -->
    <h5 class="fw-semibold mb-2">
      Leonardo Matos<br>
      <span class="fw-normal">Hydrology and Meteorology Systems Specialist</span>
    </h5>

    <!-- LinkedIn Icon -->
    <a  
      href="https://www.linkedin.com/in/leonardo-matos-31b1804/"
      class="linkedin-icon d-inline-block mt-1"
      target="_blank"
      rel="noopener noreferrer"
    >
      <svg xmlns="http://www.w3.org/2000/svg" 
           width="28" height="28" 
           fill="currentColor" 
           class="bi bi-linkedin"
           viewBox="0 0 16 16">
        <path d="M0 1.146C0 .513.526 0 1.175 0h13.65C15.474 0 16 .513 
                 16 1.146v13.708c0 .633-.526 1.146-1.175 
                 1.146H1.175C.526 16 0 15.487 0 14.854zm4.943 
                 12.248V6.169H2.542v7.225zm-1.2-8.212c.837 0 
                 1.358-.554 1.358-1.248-.015-.709-.52-1.248-1.342-1.248S2.4 
                 3.226 2.4 3.934c0 .694.521 1.248 1.327 
                 1.248zm4.908 8.212V9.359c0-.216.016-.432.08-.586.173-.431.568-.878 
                 1.232-.878.869 0 1.216.662 1.216 
                 1.634v3.865h2.401V9.25c0-2.22-1.184-3.252-2.764-3.252-1.274 
                 0-1.845.7-2.165 1.193v.025h-.016l.016-.025V6.169h-2.4c.03.678 
                 0 7.225 0 7.225z"/>
      </svg>
    </a>

  </div>
</div>
<div class="card border-0 staff-card text-center mb-4">

  <!-- SC Photo -->
  <img 
    src="images/staff/sc-profile.jpg"
    alt="Staff Photo"
    class="rounded-circle object-fit-cover mx-auto mt-3 staff-photo"
       style="width: 150px; height: 150px;"

  >

  <div class="card-body">

    <!-- Name -->
    <h5 class="fw-semibold mb-2">
      Samuel Yee Chau, 
<br>
      <span class="fw-normal">Sr. Software Developer</span>
    </h5>

    <!-- LinkedIn Icon -->
    <a  
      href="https://www.linkedin.com/in/samuelkingyeechau/"
      class="linkedin-icon d-inline-block mt-1"
      target="_blank"
      rel="noopener noreferrer"
    >
      <svg xmlns="http://www.w3.org/2000/svg" 
           width="28" height="28" 
           fill="currentColor" 
           class="bi bi-linkedin"
           viewBox="0 0 16 16">
        <path d="M0 1.146C0 .513.526 0 1.175 0h13.65C15.474 0 16 .513 
                 16 1.146v13.708c0 .633-.526 1.146-1.175 
                 1.146H1.175C.526 16 0 15.487 0 14.854zm4.943 
                 12.248V6.169H2.542v7.225zm-1.2-8.212c.837 0 
                 1.358-.554 1.358-1.248-.015-.709-.52-1.248-1.342-1.248S2.4 
                 3.226 2.4 3.934c0 .694.521 1.248 1.327 
                 1.248zm4.908 8.212V9.359c0-.216.016-.432.08-.586.173-.431.568-.878 
                 1.232-.878.869 0 1.216.662 1.216 
                 1.634v3.865h2.401V9.25c0-2.22-1.184-3.252-2.764-3.252-1.274 
                 0-1.845.7-2.165 1.193v.025h-.016l.016-.025V6.169h-2.4c.03.678 
                 0 7.225 0 7.225z"/>
      </svg>
    </a>

  </div>
</div>

        <div class="card border-0 staff-card text-center mb-4">

  <!-- YW Photo -->
  <img 
    src="images/staff/Yong-Wang.png"
    alt="Staff Photo"
    class="rounded-circle object-fit-cover mx-auto mt-3 staff-photo"
      style="width: 150px; height: 150px;"
  >

  <div class="card-body">

    <!-- Name -->
    <h5 class="fw-semibold mb-2">
      Yong Wang<br>
      <span class="fw-normal">Full-Stack Dev.</span>
    </h5>

    <!-- LinkedIn Icon -->
    <a  
      href="https://www.linkedin.com/in/yong-wang-b6113216a/"
      class="linkedin-icon d-inline-block mt-1"
      target="_blank"
      rel="noopener noreferrer"
    >
      <svg xmlns="http://www.w3.org/2000/svg" 
           width="28" height="28" 
           fill="currentColor" 
           class="bi bi-linkedin"
           viewBox="0 0 16 16">
        <path d="M0 1.146C0 .513.526 0 1.175 0h13.65C15.474 0 16 .513 
                 16 1.146v13.708c0 .633-.526 1.146-1.175 
                 1.146H1.175C.526 16 0 15.487 0 14.854zm4.943 
                 12.248V6.169H2.542v7.225zm-1.2-8.212c.837 0 
                 1.358-.554 1.358-1.248-.015-.709-.52-1.248-1.342-1.248S2.4 
                 3.226 2.4 3.934c0 .694.521 1.248 1.327 
                 1.248zm4.908 8.212V9.359c0-.216.016-.432.08-.586.173-.431.568-.878 
                 1.232-.878.869 0 1.216.662 1.216 
                 1.634v3.865h2.401V9.25c0-2.22-1.184-3.252-2.764-3.252-1.274 
                 0-1.845.7-2.165 1.193v.025h-.016l.016-.025V6.169h-2.4c.03.678 
                 0 7.225 0 7.225z"/>
      </svg>
    </a>

  </div>
</div>

    <div class="card border-0 staff-card text-center mb-4">

  <!-- AS Photo -->
  <img 
    src="images/staff/as-profile.png"
    alt="Staff Photo"
    class="rounded-circle object-fit-cover mx-auto mt-3 staff-photo"
    style="width: 150px; height: 150px;"
      
  >

  <div class="card-body">

    <!-- Name -->
    <h5 class="fw-semibold mb-2">
     Abhi Shah<br>
      <span class="fw-normal">Full-Stack Dev.</span>
    </h5>

    <!-- LinkedIn Icon -->
    <a  
      href="https://www.linkedin.com/in/abhi-shah1608/"
      class="linkedin-icon d-inline-block mt-1"
      target="_blank"
      rel="noopener noreferrer"
    >
      <svg xmlns="http://www.w3.org/2000/svg" 
           width="28" height="28" 
           fill="currentColor" 
           class="bi bi-linkedin"
           viewBox="0 0 16 16">
        <path d="M0 1.146C0 .513.526 0 1.175 0h13.65C15.474 0 16 .513 
                 16 1.146v13.708c0 .633-.526 1.146-1.175 
                 1.146H1.175C.526 16 0 15.487 0 14.854zm4.943 
                 12.248V6.169H2.542v7.225zm-1.2-8.212c.837 0 
                 1.358-.554 1.358-1.248-.015-.709-.52-1.248-1.342-1.248S2.4 
                 3.226 2.4 3.934c0 .694.521 1.248 1.327 
                 1.248zm4.908 8.212V9.359c0-.216.016-.432.08-.586.173-.431.568-.878 
                 1.232-.878.869 0 1.216.662 1.216 
                 1.634v3.865h2.401V9.25c0-2.22-1.184-3.252-2.764-3.252-1.274 
                 0-1.845.7-2.165 1.193v.025h-.016l.016-.025V6.169h-2.4c.03.678 
                 0 7.225 0 7.225z"/>
      </svg>
    </a>

  </div>
</div>
   
      
       
    </div>
</div>
    
    
</div>
    </div>
</section>

<?php include 'footer.php'; ?>
