<!-- FOOTER START -->
<footer class="footer">
    <div class="footer-top">
        <div class="footer-container">

            <!-- About -->
            <div class="footer-column about-flex">
                <div class="iso-and-title">
                    <img src="/images/ISO 9001_2015 blak.jpg" class="iso-cert" alt="ISO Certification">
                    <h3>ISO Certification</h3>
                </div>

                <div class="about-text">
                    <p>
                        IES' Quality Management System (QMS) is registered as being in conformity with ISO 9001:2015. 
                        We provide concrete, practical, day-to-day implementation methodologies, techniques and solutions 
                        for employees and end-users involved in adherence to the following: Software Quality Management, 
                        Test Management, Problem and Change Management, Business Process Engineering Methodologies, 
                        Project Set-up & Monitoring.
                    </p>
                </div>
            </div>

            <!-- Useful Links -->
            <div class="footer-column">
                <h3>Useful Links</h3>

                <ul class="footer-links">
                    <li><a href="/info-electronics-systems-downloads.php">Downloads</a></li>
                    <li><a href="/info-electronics-systems-sitemap.php">Site Map</a></li>
                    <li><a href="http://www.info-electronics.com/French/index.html">Legacy site-IES FR</a></li>
                    <li><a href="https://www.info-electronics.co.in/contactus.html" target="_blank">Legacy site-IES India</a></li>
                    <li><a href="#" class="termly-display-preferences">Preferences</a></li>
                    <li><a href="/info-electronics-systems-cookies.php">Cookies</a></li>
                    <li><a href="http://www.info-electronics.com/info-electronics-systems-privacy-policy.php">Privacy Notice</a></li>
                    <li><a href="https://webmail.easyhosting.com/#/login">Webmail</a></li>
                </ul>
            </div>

            <!-- CONTACT US -->
            <div class="footer-column">
                <h3>Contact Us</h3>

                <div class="footer-contact">
                    <p><i class="fa fa-map-marker-alt" style="color: #fff;"></i> 
                        6600 Trans Canada Hwy, Suite #400,<br>
                        Pointe-Claire (Montréal), Quebec, Canada H9R 4S2
                    </p>
                    <p><i class="fa fa-phone" style="color: #fff;"></i> (514)505-1996</p>
                    <p><i class="fa fa-fax" style="color: #fff;"></i> (514) 505-1997</p>
                    <p><i class="fa fa-envelope" style="color: #fff;"></i> 
                        <a href="mailto:contact@info-electronics.com">contact@info-electronics.com</a>
                    </p>
                </div>
            </div>

        </div>
    </div>

    <div class="footer-bottom">
        <div class="footer-container bottom-flex">
            <p>2026 © All rights reserved for IES Inc.</p>
            <p>Maintained By IES Marketing</p>
        </div>
    </div>
</footer>

<!-- Back To Top Button -->
<a id="backTop">Back To Top</a>

<script>
// Slider functionality for custom slider on index.php
let slides = document.querySelectorAll(".slide");
if (slides.length > 0) {
    let index = 0;

    let nextBtn = document.querySelector(".next");
    let prevBtn = document.querySelector(".prev");
    
    if (nextBtn) {
        nextBtn.onclick = () => {
            slides[index].classList.remove("active");
            index = (index + 1) % slides.length;
            slides[index].classList.add("active");
        };
    }

    if (prevBtn) {
        prevBtn.onclick = () => {
            slides[index].classList.remove("active");
            index = (index - 1 + slides.length) % slides.length;
            slides[index].classList.add("active");
        };
    }
}

// Back to top button
const backTop = document.getElementById('backTop');

if (backTop) {
    window.addEventListener('scroll', () => {
        if (window.scrollY > 300) {
            backTop.style.display = 'block';
        } else {
            backTop.style.display = 'none';
        }
    });

    backTop.addEventListener('click', () => {
        window.scrollTo({ top: 0, behavior: 'smooth' });
    });
}
</script>

</body>
</html>
