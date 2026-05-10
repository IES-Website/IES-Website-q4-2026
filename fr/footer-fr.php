    <footer class="footer">
    <div class="footer-top">
        <div class="footer-container">

            <!-- À propos / Certification ISO -->
            <div class="footer-column about-flex">
                <div class="iso-and-title">
                    <img src="/images/ISO 9001_2015 blak.jpg" class="iso-cert" alt="Certification ISO">
                    <h3>Certification ISO</h3>
                </div>
                <div class="about-text">
                    <p>
                        Le Système de Management de la Qualité (SMQ) d'IES est enregistré comme étant conforme
                        à la norme ISO 9001:2015. Nous fournissons des méthodologies, techniques et solutions
                        concrètes et pratiques au quotidien pour les employés et les utilisateurs finaux
                        impliqués dans : Gestion de la qualité logicielle, Gestion des tests, Gestion des
                        problèmes et des changements, Méthodologies d'ingénierie des processus métier,
                        Mise en place et suivi de projets.
                    </p>
                </div>
            </div>

            <!-- Liens utiles -->
            <div class="footer-column">
                <h3>Liens utiles</h3>
                <ul class="footer-links">
                    <li><a href="/info-electronics-systems-downloads.php">Téléchargements</a></li>
                    <li><a href="/info-electronics-systems-sitemap.php">Plan du site</a></li>
                    <li><a href="https://webmail.easyhosting.com/#/login">Messagerie web</a></li>
                    <li><a href="/admin/" target="_blank">Connexion IES</a></li>
                    <li><a href="#" class="termly-display-preferences">Préférences</a></li>
                    <li><a href="/info-electronics-systems-cookies.php">Cookies</a></li>
                    <li><a href="/info-electronics-systems-privacy-policy.php">Politique de confidentialité</a></li>
                </ul>
            </div>

            <!-- Contactez-nous -->
            <div class="footer-column">
                <h3>Contactez-nous</h3>
                <div class="footer-contact">
                    <p><i class="fa fa-map-marker-alt" style="color:#fff;"></i>
                        6600, autoroute Transcanadienne, Suite #400,<br>
                        Pointe-Claire (Montréal), Québec, Canada H9R 4S2</p>
                    <p><i class="fa fa-phone" style="color:#fff;"></i> (514) 505-1996</p>
                    <p><i class="fa fa-fax" style="color:#fff;"></i> (514) 505-1997</p>
                    <p><i class="fa fa-envelope" style="color:#fff;"></i>
                        <a href="mailto:contact@info-electronics.com">contact@info-electronics.com</a></p>
                </div>
            </div>

        </div>
    </div>

    <div class="footer-bottom">
        <div class="footer-container bottom-flex">
            <p>2026 © Tous droits réservés — IES Inc.</p>
            <p>Géré par le Marketing IES</p>
        </div>
    </div>
</footer>

<!-- Bouton Retour en haut -->
<a id="backTop" style="
    position: fixed; bottom: 30px; right: 30px;
    background: #005baa; color: #fff;
    padding: 10px 18px; border-radius: 4px;
    cursor: pointer; display: none;
    font-size: 14px; z-index: 999;
    text-decoration: none;">&#8679; Haut de page</a>

<script>
// Slider
const slides  = document.querySelectorAll(".slide");
const nextBtn = document.querySelector(".next");
const prevBtn = document.querySelector(".prev");

if (slides.length && nextBtn && prevBtn) {
    let index = 0;
    nextBtn.onclick = () => {
        slides[index].classList.remove("active");
        index = (index + 1) % slides.length;
        slides[index].classList.add("active");
    };
    prevBtn.onclick = () => {
        slides[index].classList.remove("active");
        index = (index - 1 + slides.length) % slides.length;
        slides[index].classList.add("active");
    };
}
</script>

<script>
const backTop = document.getElementById('backTop');
window.addEventListener('scroll', () => {
    backTop.style.display = window.scrollY > 300 ? 'block' : 'none';
});
backTop.addEventListener('click', () => {
    window.scrollTo({ top: 0, behavior: 'smooth' });
});
</script>

   </body>
</html>
