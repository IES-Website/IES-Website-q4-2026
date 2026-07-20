<?php
$status = $_GET['status'] ?? '';
?>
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

    /* CONTACT INFO CARDS */
    .contact-info-card {
        border: none; border-radius: 10px;
        box-shadow: 0 3px 16px rgba(0,50,100,0.10);
        padding: 28px 24px; height: 100%;
        transition: transform 0.22s, box-shadow 0.22s;
        background: #fff;
    }
    .contact-info-card:hover { transform: translateY(-4px); box-shadow: 0 10px 28px rgba(0,50,100,0.16); }
    .contact-info-card .ci-icon {
        width: 52px; height: 52px; border-radius: 12px;
        background: #eaf4fb; color: #005baa;
        display: flex; align-items: center; justify-content: center;
        font-size: 1.4rem; margin-bottom: 16px;
    }
    .contact-info-card h5 { font-weight: 700; color: #052c65; margin-bottom: 8px; font-size: 1rem; }
    .contact-info-card p, .contact-info-card a { font-size: 0.93rem; color: #556; margin: 0; text-decoration: none; line-height: 1.6; }
    .contact-info-card a:hover { color: #005baa; }

    /* CONTACT FORM */
    .contact-form-wrap {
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

    /* MAP EMBED */
    .map-wrap { border-radius: 12px; overflow: hidden; box-shadow: 0 4px 20px rgba(0,50,100,0.12); }

    /* OFFICE CARDS */
    .office-card {
        border: 2px solid #b8d9ee; border-radius: 10px;
        padding: 28px; height: 100%;
        transition: border-color 0.2s, box-shadow 0.2s;
    }
    .office-card:hover { border-color: #005baa; box-shadow: 0 6px 22px rgba(0,91,170,0.13); }
    .office-card h5 { color: #052c65; font-weight: 700; margin-bottom: 14px; }
    .office-card p { font-size: 0.92rem; color: #556; margin-bottom: 6px; line-height: 1.6; }
    .office-flag { font-size: 1.8rem; margin-bottom: 10px; display: block; }
</style>


<!-- HERO -->
<section class="page-hero">
    <div class="container position-relative">
        <nav aria-label="breadcrumb" class="mb-3">
            <ol class="breadcrumb mb-0" style="background:transparent; padding:0;">
                <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                <li class="breadcrumb-item active">Contact Us</li>
            </ol>
        </nav>
        <h1 class="mb-3">Contact Us</h1>
        <p class="lead">Have a question about our products or services? We'd love to hear from you. Reach out to our team and we'll get back to you promptly.</p>
    </div>
</section>

class TurnstileValidator {
  constructor(secretKey, timeout = 10000) {
    this.secretKey = secretKey;
    this.timeout = timeout;
  }

  async validate(token, remoteip, options = {}) {
    // Input validation
    if (!token || typeof token !== "string") {
      return { success: false, error: "Invalid token format" };
    }

    if (token.length > 2048) {
      return { success: false, error: "Token too long" };
    }

    // Prepare request
    const controller = new AbortController();
    const timeoutId = setTimeout(() => controller.abort(), this.timeout);

    try {
      const formData = new FormData();
      formData.append("secret", this.secretKey);
      formData.append("response", token);

      if (remoteip) {
        formData.append("remoteip", remoteip);
      }

      if (options.idempotencyKey) {
        formData.append("idempotency_key", options.idempotencyKey);
      }

      const response = await fetch(
        "https://challenges.cloudflare.com/turnstile/v0/siteverify",
        {
          method: "POST",
          body: formData,
          signal: controller.signal,
        },
      );

      const result = await response.json();

      // Additional validation
      if (result.success) {
        if (
          options.expectedAction &&
          result.action !== options.expectedAction
        ) {
          return {
            success: false,
            error: "Action mismatch",
            expected: options.expectedAction,
            received: result.action,
          };
        }

        if (
          options.expectedHostname &&
          result.hostname !== options.expectedHostname
        ) {
          return {
            success: false,
            error: "Hostname mismatch",
            expected: options.expectedHostname,
            received: result.hostname,
          };
        }
      }

      return result;
    } catch (error) {
      if (error.name === "AbortError") {
        return { success: false, error: "Validation timeout" };
      }

      console.error("Turnstile validation error:", error);
      return { success: false, error: "Internal error" };
    } finally {
      clearTimeout(timeoutId);
    }
  }
}

// Usage
const validator = new TurnstileValidator(process.env.TURNSTILE_SECRET_KEY);

const result = await validator.validate(token, remoteip, {
  expectedAction: "login",
  expectedHostname: "example.com",
});

if (result.success) {
  // Process the request
} else {
  // Handle failure
  console.log("Validation failed:", result.error);
}
<!-- STATUS ALERTS -->
<?php if ($status === 'success'): ?>
<div class="container mt-4">
    <div class="alert alert-success d-flex align-items-center gap-3 rounded-3 shadow-sm" role="alert">
        <i class="bi bi-check-circle-fill fs-4"></i>
        <div>
            <strong>Message sent successfully!</strong> Thank you for contacting us. We'll get back to you within 1–2 business days. An auto-reply has been sent to your email.
        </div>
    </div>
</div>
<?php elseif ($status === 'error'): ?>
<div class="container mt-4">
    <div class="alert alert-danger d-flex align-items-center gap-3 rounded-3 shadow-sm" role="alert">
        <i class="bi bi-exclamation-triangle-fill fs-4"></i>
        <div>
            <strong>Something went wrong.</strong> Your message could not be sent. Please try again or email us directly at
            <a href="mailto:contact@info-electronics.com" class="alert-link">contact@info-electronics.com</a>.
        </div>
    </div>
</div>
<?php endif; ?>

<!-- CONTACT INFO CARDS -->
<section class="section bg-white">
    <div class="container">
        <div class="row g-4">

            <div class="col-md-6 col-lg-3">
                <div class="contact-info-card">
                    <div class="ci-icon"><i class="bi bi-geo-alt-fill"></i></div>
                    <h5>Head Office</h5>
                    <p>6600 Trans Canada Hwy, Suite #400,<br>
                    Pointe-Claire (Montréal),<br>
                    Québec, Canada H9R 4S2</p>
                </div>
            </div>

            <div class="col-md-6 col-lg-3">
                <div class="contact-info-card">
                    <div class="ci-icon"><i class="bi bi-telephone-fill"></i></div>
                    <h5>Phone &amp; Fax</h5>
                    <p>
                        <a href="tel:+15145051996"><i class="bi bi-telephone me-1"></i> (514) 505-1996</a><br>
                        <span><i class="bi bi-printer me-1"></i> (514) 505-1997 ext.230</span>
                    </p>
                </div>
            </div>

            <div class="col-md-6 col-lg-3">
                <div class="contact-info-card">
                    <div class="ci-icon"><i class="bi bi-envelope-fill"></i></div>
                    <h5>Email</h5>
                    <p>
                        <a href="mailto:contact@info-electronics.com">contact@info-electronics.com</a>
                    </p>
                </div>
            </div>

            <div class="col-md-6 col-lg-3">
                <div class="contact-info-card">
                    <div class="ci-icon"><i class="bi bi-globe2"></i></div>
                    <h5>Follow Us</h5>
                    <p>
                        <a href="https://www.linkedin.com/company/info-electronics-systems-inc./" target="_blank" rel="noopener">
                            <i class="bi bi-linkedin me-1"></i> LinkedIn
                        </a><br>
                        <a href="https://www.facebook.com/infoelectronicssystems/" target="_blank" rel="noopener">
                            <i class="bi bi-facebook me-1"></i> Facebook
                        </a><br>
                        <a href="https://www.instagram.com/infoelectronicssystems/" target="_blank" rel="noopener">
                            <i class="bi bi-instagram me-1"></i> Instagram
                        </a>
                    </p>
                </div>
            </div>

        </div>
    </div>
</section>


<!-- CONTACT FORM + MAP -->
<section class="section projects">
    <div class="container">
        <div class="row g-5 align-items-start">

            <!-- FORM -->
            <div class="col-lg-6">
                <span class="sec-label">Send Us a Message</span>
                <h2 class="mb-4">Get in Touch</h2>
                <div class="contact-form-wrap">
                    <form action="send-mail.php" method="POST" novalidate>
                        <!-- Honeypot: hidden from real users, bots will fill it -->
                        <input type="text" name="website" style="display:none;" tabindex="-1" autocomplete="off">

                        <div class="row g-3 mb-3">
                            <div class="col-sm-6">
                                <label class="form-label" for="fname">First Name <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="fname" name="fname" placeholder="John" required>
                            </div>
                            <div class="col-sm-6">
                                <label class="form-label" for="lname">Last Name <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="lname" name="lname" placeholder="Smith" required>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label" for="email">Email Address <span class="text-danger">*</span></label>
                            <input type="email" class="form-control" id="email" name="email" placeholder="you@organization.com" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label" for="organization">Organization</label>
                            <input type="text" class="form-control" id="organization" name="organization" placeholder="Your company or agency">
                        </div>

                        <div class="mb-3">
                            <label class="form-label" for="subject">Subject <span class="text-danger">*</span></label>
                            <select class="form-select" id="subject" name="subject" required>
                                <option value="" disabled selected>Select a topic...</option>
                                <option value="Met-WebGIS">Met-WebGIS Enquiry</option>
                                <option value="WAFS-WebGIS">WAFS-WebGIS Enquiry</option>
                                <option value="3DV-Cube">3DV-Cube Enquiry</option>
                                <option value="3D-Globe">3D-Globe Enquiry</option>
                                <option value="Instruments">Instruments &amp; Sensors</option>
                                <option value="Professional Services">Professional Services</option>
                                <option value="Partnership">Partnership Opportunity</option>
                                <option value="General">General Enquiry</option>
                            </select>
                        </div>

                        <div class="mb-4">
                            <label class="form-label" for="message">Message <span class="text-danger">*</span></label>
                            <textarea class="form-control" id="message" name="message" rows="5"
                                      placeholder="Tell us about your project or requirements..." required></textarea>
                        </div>
                             <div class="cf-turnstile"
                         data-sitekey="1x00000000000000000000AA">
                    </div>
                        <button type="submit" class="btn-submit">
                            <i class="bi bi-send me-2"></i>Send Message
                        </button>

                               

                    </form>
                </div>
            </div>

            <!-- MAP -->
            <div class="col-lg-6">
                <span class="sec-label">Find Us</span>
                <h2 class="mb-4">Our Location</h2>
                <div class="map-wrap mb-4">
                    <iframe
                        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d2797.0!2d-73.8185!3d45.4576!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x4cc93f5b3b3b3b3b%3A0x0!2s6600+Trans-Canada+Hwy%2C+Pointe-Claire%2C+QC+H9R+4S2!5e0!3m2!1sen!2sca!4v1"
                        width="100%" height="320" style="border:0; display:block;"
                        allowfullscreen="" loading="lazy"
                        referrerpolicy="no-referrer-when-downgrade"
                        title="IES Office Location — Pointe-Claire, Montréal">
                    </iframe>
                </div>
                <div class="row g-3">
                    <div class="col-sm-6">
                        <div class="office-card">
                            <span class="office-flag">🇨🇦</span>
                            <h5>Canada — Head Office</h5>
                            <p>6600 Trans Canada Hwy, Suite #400<br>
                            Pointe-Claire (Montréal)<br>
                            Québec, H9R 4S2</p>
                            <p><i class="bi bi-telephone me-1" style="color:#005baa;"></i> (514) 505-1996</p>
                            <p><i class="bi bi-envelope me-1" style="color:#005baa;"></i>
                                <a href="mailto:contact@info-electronics.com" style="color:#005baa;">contact@info-electronics.com</a>
                            </p>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="office-card">
                            <span class="office-flag">🇮🇳</span>
                            <h5>India — IES India</h5>
                            <p>New Delhi, India<br><br>
                            Joint-venture office established in 1994, supporting projects across South Asia and the Indian subcontinent.</p>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>


<!-- ISO CERTIFICATION BAND -->
<section class="section bg-white">
    <div class="container">
        <div class="row align-items-center g-4 justify-content-center text-center text-md-start">
            <div class="col-md-auto">
                <img src="/images/ISO 9001_2015 blak.jpg" alt="ISO 9001:2015 Certified"
                     style="height:80px; width:auto;">
            </div>
            <div class="col-md-7">
                <h5 class="mb-1" style="color:#052c65;">ISO 9001:2015 Certified</h5>
                <p class="text-muted mb-0" style="font-size:0.93rem;">
                    IES' Quality Management System (QMS) is registered as being in conformity with
                    ISO 9001:2015. Our processes ensure consistent, high-quality delivery across all
                    software development, integration and project management services.
                </p>
            </div>
        </div>
    </div>
</section>

<?php include 'footer.php'; ?>
