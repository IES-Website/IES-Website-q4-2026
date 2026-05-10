<?php include 'header-fr.php'; ?>

<!-- SECTION HÉRO -->
<section class="hero" style="background-image: url('/images/hero212529.png');">
    <div class="hero-content">
        <h1>Info-Electronics Systems</h1>
        <h3>Offrant l'innovation en météorologie, hydrologie, télédétection et surveillance environnementale depuis plus de 40 ans.</h3>

        <div class="hero-social">
            <a href="https://www.linkedin.com/company/info-electronics-systems-inc./"><i class="fab fa-linkedin"></i></a>
            <a href="https://www.facebook.com/infoelectronicssystems/"><i class="fab fa-facebook"></i></a>
            <a href="https://www.instagram.com/infoelectronicssystems/"><i class="fab fa-instagram"></i></a>
        </div>
    </div>
</section>


<!-- PRÉSENTATION DE L'ENTREPRISE -->
<div class="card">
    <div class="card-body text-left">
        <div class="card card-img">
            <div class="card-body">
                <h2>Entreprise</h2>
                <p>Constituée en société en 1981, Info-Electronics Systems Inc. (IES) est une entreprise
                    canadienne dont le siège social est situé à Montréal, Canada. Notre coentreprise
                    indienne, IES India, établie à New Delhi, a été fondée en 1994. Notre Système de
                    Management de la Qualité (SMQ) est certifié conforme à la norme ISO 9001:2015.</p>
                <p>IES est une entreprise axée sur le partenariat. Nous collaborons avec de nombreuses
                    entreprises nord-américaines et européennes à travers le monde et les représentons.
                    Pour nos partenaires, nous offrons une présence établie sur ces marchés sans qu'ils
                    aient à engager des coûts de commercialisation significatifs.</p>
                <a href="/fr/a-propos.php"
                   class="link-info link-offset-2 link-underline-opacity-25 link-underline-opacity-100-hover">
                   En savoir plus
                </a>
            </div>
        </div>
    </div>
</div>


<!-- TUILES DE SERVICES -->
<section class="section">
    <div class="container card-grid">

        <div class="card">
            <div class="card-body">
                <div class="card-icon">
                    <i class="fa-solid fa-gears"></i>
                </div>
                <h3>Intégration de systèmes</h3>
                <h6 class="justify-text">Nous offrons des capacités avancées d'ingénierie logicielle,
                    une intégration complète des systèmes et des services de revendeur à valeur ajoutée
                    adaptés aux exigences de votre projet.
                </h6>
                <a href="/fr/services-professionnels.php"
                   class="link-info link-offset-2 link-underline-opacity-25 link-underline-opacity-100-hover">
                   En savoir plus
                </a>
            </div>
        </div>

        <div class="card">
            <div class="card-body">
                <div class="card-icon">
                    <i class="fa-solid fa-microchip"></i>
                </div>
                <h3>Capteurs et instruments</h3>
                <h6 class="justify-text">Nous collaborons avec les principaux fabricants mondiaux de
                    technologies de surveillance météorologique, hydrologique et environnementale pour
                    garantir des performances de haut niveau et une valeur à long terme.</h6>
                <a href="/instruments-and-sensors.php"
                   class="link-info link-offset-2 link-underline-opacity-25 link-underline-opacity-100-hover">
                   En savoir plus
                </a>
            </div>
        </div>

        <div class="card">
            <div class="card-body justify-text">
                <div class="card-icon">
                    <i class="fa-solid fa-code"></i>
                </div>
                <h3>Logiciels WebGIS</h3>
                <h6 class="justify-text">IES conçoit, développe et personnalise des solutions logicielles
                    pour la météorologie, l'hydrologie, la télédétection, la surveillance
                    environnementale et les systèmes d'alerte précoce.</h6>
                <a href="/met-webgis.php"
                   class="link-info link-offset-2 link-underline-opacity-25 link-underline-opacity-100-hover">
                   En savoir plus
                </a>
            </div>
        </div>

    </div>
</section>


<!-- SECTION AVEC DIAPORAMA — PRODUITS WEBGIS -->
<section class="section projects">
    <div class="container">

        <div>
            <h2>
                <a class="icon-link icon-link-hover d-flex justify-content-center align-items-center"
                   style="color:#052c65; --bs-icon-link-transform: translate3d(0, -.125rem, 0);"
                   href="/met-webgis.php">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor"
                         class="bi bi-layers" viewBox="0 0 16 16">
                        <path d="M8.235 1.559a.5.5 0 0 0-.47 0l-7.5 4a.5.5 0 0 0 0 .882L3.188 8
                                 .264 9.559a.5.5 0 0 0 0 .882l7.5 4a.5.5 0 0 0 .47 0l7.5-4a.5.5
                                 0 0 0 0-.882L12.813 8l2.922-1.559a.5.5 0 0 0 0-.882zm3.515
                                 7.008L14.438 10 8 13.433 1.562 10 4.25 8.567l3.515 1.874a.5.5 0
                                 0 0 .47 0zM8 9.433 1.562 6 8 2.567 14.438 6z"/>
                    </svg>
                    IES-WebGIS
                </a>
            </h2>
        </div>

        <div class="slider">
            <div class="slide active">
                <img src="/images/contentslide1.png" alt="Produit-1">
                <h2 class="slide-desc">Met-WebGIS</h2>
            </div>
            <div class="slide">
                <img src="/images/contentslide2.png" alt="Produit-2">
                <h2 class="slide-desc">WAFS-WebGIS</h2>
            </div>
            <div class="slide">
                <img src="/images/contentslide3.png" alt="Produit-3">
                <h2 class="slide-desc">3D-Globe</h2>
            </div>
            <div class="slide">
                <img src="/images/contentslide4.png" alt="Produit-4">
                <h2 class="slide-desc">3DV-Cube</h2>
            </div>
            <div class="slide">
                <img src="/images/contentslide5.png" alt="Produit-5">
                <h2 class="slide-desc">Générateur de graphiques</h2>
            </div>

            <button class="slide-btn prev">&#10094;</button>
            <button class="slide-btn next">&#10095;</button>
        </div>

    </div>
</section>


<!-- CARROUSEL DES PARTENAIRES -->
<section class="section partners">
    <div class="container">

        <div>
            <h2>
                <a class="icon-link icon-link-hover d-flex justify-content-center align-items-center"
                   style="color:#052c65; --bs-icon-link-transform: translate3d(0, -.125rem, 0);"
                   href="/partners.php">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor"
                         class="bi bi-cloud-sun" viewBox="0 0 16 16">
                        <path d="M7 8a3.5 3.5 0 0 1 3.5 3.555.5.5 0 0 0 .624.492A1.503 1.503 0 0 1
                                 13 13.5a1.5 1.5 0 0 1-1.5 1.5H3a2 2 0 1 1 .1-3.998.5.5 0 0 0
                                 .51-.375A3.5 3.5 0 0 1 7 8m4.473 3a4.5 4.5 0 0 0-8.72-.99A3 3 0
                                 0 0 3 16h8.5a2.5 2.5 0 0 0 0-5z"/>
                        <path d="M10.5 1.5a.5.5 0 0 0-1 0v1a.5.5 0 0 0 1 0zm3.743 1.964a.5.5 0 1
                                 0-.707-.707l-.708.707a.5.5 0 0 0 .708.708zm-7.779-.707a.5.5 0 0
                                 0-.707.707l.707.708a.5.5 0 1 0 .708-.708zm1.734 3.374a2 2 0 1 1
                                 3.296 2.198q.3.423.516.898a3 3 0 1 0-4.84-3.225q.529.017
                                 1.028.129m4.484 4.074c.6.215 1.125.59 1.522 1.072a.5.5 0 0
                                 0 .039-.742l-.707-.707a.5.5 0 0 0-.854.377M14.5 6.5a.5.5 0 0 0
                                 0 1h1a.5.5 0 0 0 0-1z"/>
                    </svg>
                    Partenaires — Instruments et capteurs
                </a>
            </h2>
        </div>

        <div class="partner-carousel">
            <div class="partner-item"><img src="/images/partners/osi.jpg"        alt="OSI"></div>
            <div class="partner-item"><img src="/images/partners/davis.jpg"      alt="Davis"></div>
            <div class="partner-item"><img src="/images/partners/eko.jpg"        alt="EKO"></div>
            <div class="partner-item"><img src="/images/partners/lufft.jpg"      alt="Lufft"></div>
            <div class="partner-item"><img src="/images/partners/picarro.jpg"    alt="Picarro"></div>
            <div class="partner-item"><img src="/images/partners/rdx.jpg"        alt="Radiometrics"></div>
            <div class="partner-item"><img src="/images/partners/siapmicros.jpg" alt="SIAP+MICROS"></div>
        </div>

    </div>
</section>

<?php include 'footer-fr.php'; ?>
