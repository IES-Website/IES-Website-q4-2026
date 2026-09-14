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

    .last-updated {
        display: inline-flex; align-items: center; gap: 8px;
        background: #eaf4fb; border: 1px solid #b8d9ee; border-radius: 6px;
        padding: 7px 14px; font-size: 0.85rem; font-weight: 600; color: #052c65;
    }

    .overview-highlight {
        border-left: 5px solid #005baa; background: #eaf4fb;
        border-radius: 0 8px 8px 0; padding: 22px 26px;
        font-size: 1rem; line-height: 1.75; color: #222;
    }

    /* POLICY CARD SECTIONS */
    .policy-card {
        background: #fff; border-radius: 10px;
        box-shadow: 0 3px 16px rgba(0,50,100,0.09);
        padding: 30px 32px; margin-bottom: 24px;
    }
    .policy-card h2 { color: #052c65; font-size: 1.3rem; margin-bottom: 16px; }
    .policy-card p { color: #445; line-height: 1.75; font-size: 0.96rem; }
    .policy-card p + p { margin-top: 14px; }
    .policy-card a { color: #005baa; font-weight: 600; }
    .policy-card a:hover { color: #0d6efd; }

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
    .feature-list li a { color: #005baa; }

    /* TOC SIDEBAR */
    .toc-card {
        background: #f8fbfe; border: 1px solid #dce8f0; border-radius: 10px;
        padding: 24px; position: sticky; top: 90px;
    }
    .toc-card h5 { color: #052c65; font-size: 0.9rem; font-weight: 700; text-transform: uppercase; letter-spacing: 1px; margin-bottom: 14px; }
    .toc-card ul { list-style: none; padding: 0; margin: 0; }
    .toc-card li { margin-bottom: 4px; }
    .toc-card a {
        display: block; padding: 6px 10px; border-radius: 6px;
        font-size: 0.86rem; color: #334; text-decoration: none;
        transition: background 0.15s, color 0.15s;
    }
    .toc-card a:hover { background: #eaf4fb; color: #005baa; }

    /* CONTACT CALLOUT */
    .contact-callout {
        border-left: 5px solid #005baa; background: #eaf4fb;
        border-radius: 0 8px 8px 0; padding: 24px 28px;
    }
    .contact-callout h5 { color: #052c65; font-weight: 700; margin-bottom: 8px; }
    .contact-callout a { color: #005baa; font-weight: 700; }

    /* CTA */
    .cta-band { background: linear-gradient(135deg, #052c65 0%, #005baa 100%); padding: 56px 0; }
    .cta-band h2 { color: #fff; }
    .cta-band p { color: rgba(255,255,255,0.80); }
    .btn-cta-white { background: #fff; color: #052c65; font-weight: 700; border: none; padding: 12px 32px; border-radius: 6px; transition: background 0.2s, color 0.2s; text-decoration: none; display: inline-block; }
    .btn-cta-white:hover { background: #00c8ff; color: #fff; }
    .btn-cta-outline { border: 2px solid rgba(255,255,255,0.7); color: #fff; font-weight: 600; background: transparent; padding: 11px 30px; border-radius: 6px; transition: all 0.2s; text-decoration: none; display: inline-block; }
    .btn-cta-outline:hover { background: #fff; color: #052c65; }

    section[id] { scroll-margin-top: 90px; }
</style>


<!-- HERO -->
<section class="page-hero">
    <div class="container position-relative">
        <nav aria-label="breadcrumb" class="mb-3">
            <ol class="breadcrumb mb-0" style="background:transparent; padding:0;">
                <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                <li class="breadcrumb-item active">Cookies</li>
            </ol>
        </nav>
        <h1 class="mb-3">Cookie Policy</h1>
        <p class="lead">How Info-Electronics Systems Inc. uses cookies and similar technologies on this website, and how you can control them.</p>
        <span class="last-updated"><i class="bi bi-calendar3 me-1"></i> Last updated: September 09, 2025</span>
    </div>
</section>


<section class="section bg-white">
    <div class="container">
        <div class="row g-5">

            <!-- SIDEBAR TOC -->
            <div class="col-lg-3 d-none d-lg-block">
                <div class="toc-card">
                    <h5>On This Page</h5>
                    <ul>
                        <li><a href="#what-are-cookies">What Are Cookies?</a></li>
                        <li><a href="#why-cookies">Why Do We Use Cookies?</a></li>
                        <li><a href="#control">How Can I Control Cookies?</a></li>
                        <li><a href="#browser-control">Controlling Cookies in Your Browser</a></li>
                        <li><a href="#other-tech">Other Tracking Technologies</a></li>
                        <li><a href="#flash">Flash Cookies</a></li>
                        <li><a href="#targeted-ads">Targeted Advertising</a></li>
                        <li><a href="#updates">Policy Updates</a></li>
                        <li><a href="#contact">Contact Us</a></li>
                    </ul>
                </div>
            </div>

            <!-- CONTENT -->
            <div class="col-lg-9">

                <div class="overview-highlight mb-5">
                    This Cookie Policy explains how <strong>Info-Electronics Systems Inc. (IES)</strong> ("Company," "we," "us," and "our") uses cookies and similar technologies to recognize you when you visit our website at
                    <a href="http://www.info-electronics.com" target="_blank" rel="noopener">www.info-electronics.com</a> (the "Website"). It explains what these technologies are and why we use them, as well as your rights to control our use of them. In some cases we may use cookies to collect personal information, or information that becomes personal when combined with other data.
                </div>

                <section id="what-are-cookies" class="policy-card">
                    <h2>What Are Cookies?</h2>
                    <p>Cookies are small data files that are placed on your computer or mobile device when you visit a website. Cookies are widely used by website owners in order to make their websites work, or to work more efficiently, as well as to provide reporting information.</p>
                    <p>Cookies set by the website owner (in this case, IES) are called "first-party cookies." Cookies set by parties other than the website owner are called "third-party cookies." Third-party cookies enable third-party features or functionality to be provided on or through the website (e.g., advertising, interactive content, and analytics). The parties that set these third-party cookies can recognize your computer both when it visits the website in question and also when it visits certain other websites.</p>
                </section>

                <section id="why-cookies" class="policy-card">
                    <h2>Why Do We Use Cookies?</h2>
                    <p>We use first- and third-party cookies for several reasons. Some cookies are required for technical reasons in order for our Website to operate, and we refer to these as "essential" or "strictly necessary" cookies. Other cookies also enable us to track and target the interests of our users to enhance the experience on our online properties. Third parties may serve cookies through our Website for advertising, analytics, and other purposes.</p>
                </section>

                <section id="control" class="policy-card">
                    <h2>How Can I Control Cookies?</h2>
                    <p>You have the right to decide whether to accept or reject cookies. You can exercise your cookie rights by setting your preferences in the Cookie Consent Manager. The Cookie Consent Manager allows you to select which categories of cookies you accept or reject. Essential cookies cannot be rejected as they are strictly necessary to provide you with services.</p>
                    <p>The Cookie Consent Manager can be found in the notification banner and on our Website. If you choose to reject cookies, you may still use our Website, though your access to some functionality and areas of the Website may be restricted. You may also set or amend your web browser controls to accept or refuse cookies.</p>
                </section>

                <section id="browser-control" class="policy-card">
                    <h2>How Can I Control Cookies on My Browser?</h2>
                    <p>As the means by which you can refuse cookies through your web browser controls vary from browser to browser, you should visit your browser's help menu for more information. The following links provide information on how to manage cookies in the most popular browsers:</p>
                    <ul class="feature-list mt-3 mb-4">
                        <li><a href="https://support.google.com/chrome/answer/95647" target="_blank" rel="noopener">Google Chrome</a></li>
                        <li><a href="https://support.microsoft.com/en-us/windows/delete-and-manage-cookies-168dab11-0753-043d-7c16-ede5947fc64d" target="_blank" rel="noopener">Internet Explorer</a></li>
                        <li><a href="https://support.mozilla.org/en-US/kb/enhanced-tracking-protection-firefox-desktop" target="_blank" rel="noopener">Mozilla Firefox</a></li>
                        <li><a href="https://support.apple.com/en-ie/guide/safari/sfri11471/mac" target="_blank" rel="noopener">Safari</a></li>
                        <li><a href="https://support.microsoft.com/en-us/windows/microsoft-edge-browsing-data-and-privacy-bb8174ba-9d73-dcf2-9b4a-c582b4e640dd" target="_blank" rel="noopener">Microsoft Edge</a></li>
                        <li><a href="https://help.opera.com/en/latest/web-preferences/" target="_blank" rel="noopener">Opera</a></li>
                    </ul>
                    <p>In addition, most advertising networks offer a way to opt out of targeted advertising. For more information, please visit:</p>
                    <ul class="feature-list mt-3">
                        <li><a href="http://www.aboutads.info/choices/" target="_blank" rel="noopener">Digital Advertising Alliance</a></li>
                        <li><a href="https://youradchoices.ca/" target="_blank" rel="noopener">Digital Advertising Alliance of Canada</a></li>
                        <li><a href="http://www.youronlinechoices.com/" target="_blank" rel="noopener">European Interactive Digital Advertising Alliance</a></li>
                    </ul>
                </section>

                <section id="other-tech" class="policy-card">
                    <h2>What About Other Tracking Technologies, Like Web Beacons?</h2>
                    <p>Cookies are not the only way to recognize or track visitors to a website. We may use other, similar technologies from time to time, such as web beacons (sometimes called "tracking pixels" or "clear gifs"). These are tiny graphics files containing a unique identifier that enables us to recognize when someone has visited our Website or opened an email including them.</p>
                    <p>This allows us, for example, to monitor traffic patterns of users from one page within a website to another, to deliver or communicate with cookies, to understand whether you have come to the website from an online advertisement displayed on a third-party website, to improve site performance, and to measure the success of email marketing campaigns. In many instances, these technologies rely on cookies to function properly, so declining cookies will impair their functioning.</p>
                </section>

                <section id="flash" class="policy-card">
                    <h2>Do You Use Flash Cookies or Local Shared Objects?</h2>
                    <p>Websites may also use so-called "Flash Cookies" (also known as Local Shared Objects or "LSOs") to, among other things, collect and store information about your use of our services, fraud prevention, and other site operations.</p>
                    <p>If you do not want Flash Cookies stored on your computer, you can adjust the settings of your Flash player to block Flash Cookies storage using the tools contained in the <a href="http://www.macromedia.com/support/documentation/en/flashplayer/help/settings_manager07.html" target="_blank" rel="noopener">Website Storage Settings Panel</a>. You can also control Flash Cookies by visiting the <a href="http://www.macromedia.com/support/documentation/en/flashplayer/help/settings_manager03.html" target="_blank" rel="noopener">Global Storage Settings Panel</a> and following the instructions provided there.</p>
                    <p>Please note that setting the Flash Player to restrict or limit acceptance of Flash Cookies may reduce or impede the functionality of some Flash applications, including, potentially, those used in connection with our services or online content.</p>
                </section>

                <section id="targeted-ads" class="policy-card">
                    <h2>Do You Serve Targeted Advertising?</h2>
                    <p>Third parties may serve cookies on your computer or mobile device to serve advertising through our Website. These companies may use information about your visits to this and other websites in order to provide relevant advertisements about goods and services that may interest you. They may also employ technology to measure the effectiveness of advertisements, using cookies or web beacons to collect information about your visits to this and other sites.</p>
                    <p>The information collected through this process does not enable us or them to identify your name, contact details, or other details that directly identify you, unless you choose to provide these.</p>
                </section>

                <section id="updates" class="policy-card">
                    <h2>How Often Will You Update This Cookie Policy?</h2>
                    <p>We may update this Cookie Policy from time to time in order to reflect, for example, changes to the cookies we use or for other operational, legal, or regulatory reasons. Please therefore revisit this Cookie Policy regularly to stay informed about our use of cookies and related technologies.</p>
                    <p>The date at the top of this Cookie Policy indicates when it was last updated.</p>
                </section>

                <section id="contact">
                    <div class="contact-callout">
                        <h5><i class="bi bi-envelope-fill me-2"></i>Where Can I Get Further Information?</h5>
                        <p class="text-muted mb-2" style="font-size:0.93rem;">If you have any questions about our use of cookies or other technologies, please contact us at:</p>
                        <a href="mailto:contact@info-electronics.com">contact@info-electronics.com</a>
                    </div>
                </section>

            </div>
        </div>
    </div>
</section>


<!-- CTA -->
<section class="cta-band">
    <div class="container text-center">
        <h2 class="mb-3">Have Questions About Our Policies?</h2>
        <p class="mb-4" style="max-width:520px; margin:0 auto 32px;">
            Read our related notices or reach out to our team directly with any privacy or cookie-related questions.
        </p>
        <div class="d-flex justify-content-center gap-3 flex-wrap">
            <a href="/info-electronics-systems-privacy-policy.php" class="btn-cta-white"><i class="bi bi-shield-lock me-2"></i>Privacy Notice</a>
            <a href="/info-electronics-systems-contact-us.php" class="btn-cta-outline"><i class="bi bi-envelope me-2"></i>Contact Us</a>
        </div>
    </div>
</section>

<?php include 'footer.php'; ?>
