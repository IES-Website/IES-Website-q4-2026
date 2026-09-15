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
    .policy-card h3 { color: #052c65; font-size: 1.05rem; margin-top: 20px; margin-bottom: 10px; }
    .policy-card p { color: #445; line-height: 1.75; font-size: 0.96rem; }
    .policy-card p + p { margin-top: 14px; }
    .policy-card a { color: #005baa; font-weight: 600; }
    .policy-card a:hover { color: #0d6efd; }
    .in-short {
        display: block; background: #f4f8fc; border-left: 3px solid #b8d9ee;
        border-radius: 0 6px 6px 0; padding: 12px 16px; margin-bottom: 14px;
        font-size: 0.92rem; color: #445;
    }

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
        max-height: calc(100vh - 120px); overflow-y: auto;
    }
    .toc-card h5 { color: #052c65; font-size: 0.9rem; font-weight: 700; text-transform: uppercase; letter-spacing: 1px; margin-bottom: 14px; }
    .toc-card ul { list-style: none; padding: 0; margin: 0; }
    .toc-card li { margin-bottom: 4px; }
    .toc-card a {
        display: block; padding: 6px 10px; border-radius: 6px;
        font-size: 0.85rem; color: #334; text-decoration: none;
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
                <li class="breadcrumb-item active">Privacy Notice</li>
            </ol>
        </nav>
        <h1 class="mb-3">Privacy Notice</h1>
        <p class="lead">How Info-Electronics Systems Inc. collects, uses, shares and protects your personal information when you use our website and services.</p>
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
                        <li><a href="#infocollect">1. What Information Do We Collect?</a></li>
                        <li><a href="#infouse">2. How Do We Process Your Information?</a></li>
                        <li><a href="#legalbases">3. Legal Bases We Rely On</a></li>
                        <li><a href="#whoshare">4. When &amp; With Whom We Share Information</a></li>
                        <li><a href="#3pwebsites">5. Third-Party Websites</a></li>
                        <li><a href="#cookies">6. Cookies &amp; Tracking Technologies</a></li>
                        <li><a href="#inforetain">7. How Long We Keep Your Information</a></li>
                        <li><a href="#infosafe">8. How We Keep Your Information Safe</a></li>
                        <li><a href="#infominors">9. Children's Privacy</a></li>
                        <li><a href="#privacyrights">10. Your Privacy Rights</a></li>
                        <li><a href="#DNT">11. Do-Not-Track Features</a></li>
                        <li><a href="#international-transfers">12. International Data Transfers</a></li>
                        <li><a href="#uslaws">13. U.S. Resident Rights</a></li>
                        <li><a href="#ca">14. Canadian Resident Rights</a></li>
                        <li><a href="#californiarights">15. California Resident Rights</a></li>
                        <li><a href="#euuk">16. EEA / UK Resident Rights</a></li>
                        <li><a href="#othersources">17. Information From Other Sources</a></li>
                        <li><a href="#updates">18. Updates to This Notice</a></li>
                        <li><a href="#contact">19. Contact Us</a></li>
                        <li><a href="#request">20. Review, Update or Delete Your Data</a></li>
                    </ul>
                </div>
            </div>

            <!-- CONTENT -->
            <div class="col-lg-9">

                <div class="overview-highlight mb-5">
                    This Privacy Notice for <strong>Info-Electronics Systems Inc.</strong> (doing business as <strong>IES</strong>) ("we," "us," or "our") describes how and why we may access, collect, store, use and/or share ("process") your personal information when you use our services ("Services"), including when you:
                    <ul class="feature-list mt-3 mb-3">
                        <li>Visit our website at <a href="http://www.info-electronics.com" target="_blank" rel="noopener">www.info-electronics.com</a>, or any website of ours that links to this Privacy Notice</li>
                        <li>Use our instrumentation, meteorology, hydrology, early warning system (EWS) software and scientific equipment reselling, systems integration, and software development services</li>
                        <li>Engage with us in other related ways, including sales, marketing or events</li>
                    </ul>
                    <strong>Questions or concerns?</strong> Reading this Privacy Notice will help you understand your privacy rights and choices. If you do not agree with our policies and practices, please do not use our Services. If you have further questions, please contact us at <a href="mailto:contact@info-electronics.com">contact@info-electronics.com</a>.
                </div>

                <section id="infocollect" class="policy-card">
                    <h2>1. What Information Do We Collect?</h2>
                    <span class="in-short"><strong>In Short:</strong> We collect personal information that you voluntarily provide to us, along with certain information automatically collected when you use our Services.</span>

                    <h3>Personal Information Provided by You</h3>
                    <p>The personal information we collect depends on the context of your interactions with us, the choices you make, and the products and features you use. This may include:</p>
                    <ul class="feature-list mb-3">
                        <li>Names</li>
                        <li>Email addresses</li>
                        <li>Phone numbers</li>
                        <li>Job titles</li>
                        <li>Mailing addresses</li>
                        <li>Usernames and passwords</li>
                        <li>Contact preferences</li>
                    </ul>

                    <h3>Sensitive Information</h3>
                    <p>We do not process sensitive information.</p>

                    <h3>Payment Data</h3>
                    <p>We may collect data necessary to process a payment, such as your payment instrument number and associated security code. All payment data is stored by our payment processor; you may review their privacy notice at <a href="https://www.paypal.com/privacy" target="_blank" rel="noopener">paypal.com/privacy</a>.</p>

                    <h3>Social Media Login Data</h3>
                    <p>We may give you the option to register using your existing social media account details (e.g. Facebook, X). If you register this way, we collect the information described under "How Do We Handle Your Social Logins?" below.</p>

                    <h3>Information Automatically Collected</h3>
                    <p>We automatically collect certain information when you visit or use the Services. This does not reveal your specific identity but may include your IP address, browser and device characteristics, operating system, language preferences, referring URLs, country, location, and information about how and when you use our Services. We use this primarily to maintain the security and operation of our Services and for internal analytics and reporting.</p>
                    <p>Like many businesses, we also collect information through cookies and similar technologies, including log and usage data, device data, and location data.</p>
                </section>

                <section id="infouse" class="policy-card">
                    <h2>2. How Do We Process Your Information?</h2>
                    <span class="in-short"><strong>In Short:</strong> We process your information to provide, improve and administer our Services, communicate with you, for security and fraud prevention, and to comply with law — and for other purposes only with your consent.</span>
                    <ul class="feature-list">
                        <li>To facilitate account creation, authentication and account management</li>
                        <li>To deliver and facilitate delivery of our Services</li>
                        <li>To respond to inquiries and offer support</li>
                        <li>To send administrative information</li>
                        <li>To fulfill and manage orders</li>
                        <li>To enable user-to-user communications</li>
                        <li>To request feedback</li>
                        <li>To send marketing and promotional communications (you can opt out any time)</li>
                        <li>To deliver targeted advertising — see our <a href="/info-electronics-systems-cookies.php">Cookie Notice</a></li>
                        <li>To protect our Services, including fraud monitoring and prevention</li>
                        <li>To evaluate and improve our Services, products, marketing and your experience</li>
                        <li>To identify usage trends and measure marketing effectiveness</li>
                        <li>To comply with our legal obligations</li>
                        <li>To save or protect an individual's vital interest where necessary</li>
                    </ul>
                </section>

                <section id="legalbases" class="policy-card">
                    <h2>3. What Legal Bases Do We Rely On?</h2>
                    <span class="in-short"><strong>In Short:</strong> We only process personal information when we have a valid legal reason to do so under applicable law.</span>
                    <ul class="feature-list mb-3">
                        <li><strong>Consent</strong> — where you have given clear consent for a specific purpose (you may withdraw consent at any time)</li>
                        <li><strong>Contract</strong> — processing necessary to perform a contract with you, or to take steps at your request before entering into one</li>
                        <li><strong>Legal obligation</strong> — processing necessary for us to comply with the law</li>
                        <li><strong>Legitimate interests</strong> — processing necessary for our (or a third party's) legitimate interests, provided your rights do not override those interests</li>
                        <li><strong>Vital interests</strong> — processing necessary to protect your or someone else's vital interests, such as in an emergency</li>
                    </ul>
                    <p>If you are located in Canada, we may process your information with your express or implied consent, or, in limited exceptional cases permitted by Canadian law, without consent — for example, for fraud detection and prevention, certain business transactions, insurance claims investigation, identifying and notifying next of kin, investigating breaches of an agreement, compliance with a subpoena or court order, or where the information is publicly available.</p>
                </section>

                <section id="whoshare" class="policy-card">
                    <h2>4. When and With Whom Do We Share Your Personal Information?</h2>
                    <span class="in-short"><strong>In Short:</strong> We may share information in the specific situations below and with the following categories of third parties.</span>
                    <ul class="feature-list mb-3">
                        <li><strong>Service providers</strong> — vendors, consultants and other third parties who perform services on our behalf, including data analytics services</li>
                        <li><strong>Business transfers</strong> — in connection with, or during negotiation of, a merger, sale of company assets, financing, or acquisition of all or part of our business</li>
                        <li><strong>Affiliates</strong> — companies under common control with us, who are required to honor this Privacy Notice</li>
                        <li><strong>Business partners</strong> — to offer you certain products, services or promotions</li>
                        <li><strong>Legal requirements</strong> — to comply with applicable laws, regulations, legal process or governmental request, or to protect our rights, privacy, safety or property</li>
                        <li><strong>With your consent</strong> — for any other purpose you explicitly agree to</li>
                    </ul>
                </section>

                <section id="3pwebsites" class="policy-card">
                    <h2>5. What Is Our Stance on Third-Party Websites?</h2>
                    <p>The Services may contain links to third-party websites, online services or applications, and may contain advertisements from third parties. We are not responsible for the privacy practices or content of these third-party services, and any data you provide to them is not covered by this Privacy Notice. We encourage you to review the privacy policy of each site you visit.</p>
                </section>

                <section id="cookies" class="policy-card">
                    <h2>6. Do We Use Cookies and Other Tracking Technologies?</h2>
                    <p>Yes. We use cookies and similar tracking technologies (such as web beacons and pixels) to access or store information when you interact with our Services. Some of these help maintain security, prevent crashes, fix bugs, save preferences, and support basic site functions. Third parties may also use tracking technologies for analytics and advertising to tailor content to your interests.</p>
                    <p>Specific information about how we use these technologies, and how you can control them, is set out in our <a href="/info-electronics-systems-cookies.php">Cookie Notice</a>.</p>
                    <h3>Google Analytics</h3>
                    <p>We may share information with Google Analytics to track and analyze use of our Services, which may include demographics and interests reporting. You can opt out via the <a href="https://tools.google.com/dlpage/gaoptout" target="_blank" rel="noopener">Google Analytics Opt-out</a> tool, or adjust your <a href="https://adssettings.google.com/" target="_blank" rel="noopener">Google Ads Settings</a>. For more information, see <a href="https://policies.google.com/privacy" target="_blank" rel="noopener">Google's Privacy &amp; Terms</a>.</p>
                </section>

                <section id="inforetain" class="policy-card">
                    <h2>7. How Long Do We Keep Your Information?</h2>
                    <span class="in-short"><strong>In Short:</strong> We keep your information only as long as necessary to fulfill the purposes outlined in this notice, unless a longer period is required or permitted by law.</span>
                    <p>Once we no longer need your personal information, we will securely delete or anonymize it, or, where that isn't possible (for example, information stored in backups), securely store and isolate it from further processing until deletion is possible.</p>
                </section>

                <section id="infosafe" class="policy-card">
                    <h2>8. How Do We Keep Your Information Safe?</h2>
                    <p>We have implemented appropriate technical and organizational security measures designed to protect the security of any personal information we process. However, no electronic transmission over the internet or information storage technology can be guaranteed to be 100% secure, so we cannot promise or guarantee that hackers, cybercriminals or unauthorized third parties will not be able to defeat our security.</p>
                </section>

                <section id="infominors" class="policy-card">
                    <h2>9. Do We Collect Information From Minors?</h2>
                    <span class="in-short"><strong>In Short:</strong> We do not knowingly collect data from or market to children under 13 years of age (or the applicable age of consent in your jurisdiction).</span>
                    <p>Our Services are not intended for children under 13. If we become aware that we have collected personal information from a child without verified parental consent, we will take steps to delete that information as soon as possible. If you believe we might have any information from or about a child, please contact us at <a href="mailto:contact@info-electronics.com">contact@info-electronics.com</a>.</p>
                </section>

                <section id="privacyrights" class="policy-card">
                    <h2>10. What Are Your Privacy Rights?</h2>
                    <p>Depending on where you are located, you may have rights regarding your personal information, which can include the right to:</p>
                    <ul class="feature-list mb-3">
                        <li>Request access to your personal information</li>
                        <li>Request correction of inaccurate or incomplete information</li>
                        <li>Request deletion of your personal information</li>
                        <li>Withdraw consent, where applicable</li>
                        <li>Object to or request restriction of processing</li>
                        <li>Request data portability</li>
                        <li>Lodge a complaint with a supervisory authority</li>
                    </ul>
                    <p>You can exercise these rights by contacting us using the details in the <a href="#contact">Contact Us</a> section below. We will consider and respond to any request in accordance with applicable law.</p>
                </section>

                <section id="DNT" class="policy-card">
                    <h2>11. Controls for Do-Not-Track Features</h2>
                    <p>Some browsers and mobile operating systems include a Do-Not-Track ("DNT") feature or setting you can activate to signal your preference not to have data about your online browsing activities monitored and collected. Because there is no uniform technology standard for recognizing and implementing DNT signals, we do not currently respond to DNT browser signals or any other mechanism that automatically communicates your choice not to be tracked online.</p>
                </section>

                <section id="international-transfers" class="policy-card">
                    <h2>12. International Data Transfers</h2>
                    <span class="in-short"><strong>In Short:</strong> Your information may be transferred to, and maintained on, servers located outside your country of residence, where data protection laws may differ.</span>
                    <p>We implement appropriate safeguards to ensure your personal information remains protected in accordance with this Privacy Notice and applicable law wherever it is processed.</p>
                </section>

                <section id="uslaws" class="policy-card">
                    <h2>13. Do United States Residents Have Specific Privacy Rights?</h2>
                    <span class="in-short"><strong>In Short:</strong> Yes, if you are a resident of certain U.S. states, you may have specific privacy rights under applicable state laws.</span>
                    <p>These rights may include the right to request access to your personal information; request correction or deletion of your personal information; opt out of the sale or sharing of your personal information, if applicable; and the right to non-discrimination for exercising your privacy rights. To exercise these rights, contact us using the details in the <a href="#contact">Contact Us</a> section; we will respond in accordance with applicable law.</p>
                </section>

                <section id="ca" class="policy-card">
                    <h2>14. Do Canadian Residents Have Specific Privacy Rights?</h2>
                    <p>Depending on your province of residence, you may have additional rights under applicable Canadian privacy legislation, including the right to access, correct or withdraw consent to the processing of your personal information, subject to certain exceptions. See the legal bases and privacy rights sections above for further detail, or contact us directly with any request.</p>
                </section>

                <section id="californiarights" class="policy-card">
                    <h2>15. Do California Residents Have Specific Privacy Rights?</h2>
                    <span class="in-short"><strong>In Short:</strong> Yes, if you are a California resident, you are granted specific rights regarding access to your personal information.</span>
                    <p>California Civil Code Section 1798.83, also known as the "Shine the Light" law, permits users who are California residents to request and obtain from us, once a year and free of charge, information about the categories of personal information we disclosed to third parties for direct marketing purposes, and the names and addresses of those third parties, during the immediately preceding calendar year.</p>
                </section>

                <section id="euuk" class="policy-card">
                    <h2>16. Do EEA or UK Residents Have Specific Privacy Rights?</h2>
                    <span class="in-short"><strong>In Short:</strong> Yes, if you are a resident of the European Economic Area (EEA) or the United Kingdom, you have specific rights regarding your personal information under applicable data protection laws.</span>
                    <p>These rights include the right to:</p>
                    <ul class="feature-list">
                        <li>Request access to your personal data</li>
                        <li>Request correction of your personal data</li>
                        <li>Request erasure of your personal data</li>
                        <li>Object to the processing of your personal data</li>
                        <li>Request restriction of processing your personal data</li>
                        <li>Request transfer (portability) of your personal data</li>
                        <li>Withdraw consent where we rely on consent to process your personal data</li>
                    </ul>
                </section>

                <section id="othersources" class="policy-card">
                    <h2>17. Information Collected From Other Sources</h2>
                    <span class="in-short"><strong>In Short:</strong> We may collect limited data from public databases, marketing partners and other outside sources to enhance our ability to provide relevant marketing, offers and services, and to keep our records up to date.</span>
                    <p>This may include mailing addresses, job titles, email addresses, phone numbers, intent or user-behaviour data, IP addresses, social media profiles and URLs, and custom profiles, used for purposes such as targeted advertising and event promotion.</p>
                </section>

                <section id="updates" class="policy-card">
                    <h2>18. Do We Make Updates to This Notice?</h2>
                    <p>Yes. We may update this Privacy Notice from time to time. The updated version will be indicated by a revised "Last updated" date and will be effective as soon as it is accessible. If we make material changes, we may notify you by prominently posting a notice of such changes or by directly notifying you. We encourage you to review this Privacy Notice periodically to stay informed.</p>
                </section>

                <section id="contact">
                    <div class="contact-callout mb-4">
                        <h5><i class="bi bi-envelope-fill me-2"></i>19. How Can You Contact Us About This Notice?</h5>
                        <p class="text-muted mb-2" style="font-size:0.93rem;">If you have questions or comments about this notice, or about the ways in which we collect and use your information, you may contact us at:</p>
                        <p class="mb-1" style="font-size:0.93rem;"><i class="bi bi-envelope me-2" style="color:#087990;"></i><a href="mailto:contact@info-electronics.com">contact@info-electronics.com</a></p>
                        <p class="mb-1" style="font-size:0.93rem;"><i class="bi bi-geo-alt-fill me-2" style="color:#087990;"></i>6600 Trans Canada Hwy, Suite #400, Pointe-Claire (Montréal), Québec, Canada H9R 4S2</p>
                        <p class="mb-0" style="font-size:0.93rem;"><i class="bi bi-telephone me-2" style="color:#087990;"></i>(514) 505-1996</p>
                    </div>
                </section>

                <section id="request" class="policy-card">
                    <h2>20. How Can You Review, Update or Delete the Data We Collect From You?</h2>
                    <p>Based on the laws of your country, you may have the right to request access to the personal information we collect from you, change that information, or delete it. To request to review, update or delete your personal information, please contact us at <a href="mailto:contact@info-electronics.com">contact@info-electronics.com</a>.</p>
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
            <a href="/info-electronics-systems-cookies.php" class="btn-cta-white"><i class="bi bi-cookie me-2"></i>Cookie Notice</a>
            <a href="/info-electronics-systems-contact-us.php" class="btn-cta-outline"><i class="bi bi-envelope me-2"></i>Contact Us</a>
        </div>
    </div>
</section>

<?php include 'footer.php'; ?>
