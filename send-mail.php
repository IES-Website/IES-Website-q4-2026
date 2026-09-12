<?php
/**
 * send-mail.php
 * Handles contact form submission from info-electronics-systems-contact-us.php
 * Sends email to contact@info-electronics.com
 */

// ── CONFIG ──────────────────────────────────────────────
$recipient    = 'contact@info-electronics.com';
$from_name    = 'IES Website Contact Form';
$from_email   = 'noreply@info-electronics.com';
$redirect_ok  = '/info-electronics-systems-contact-us.php?status=success';
$redirect_err = '/info-electronics-systems-contact-us.php?status=error';

// ── ERROR LOGGING ───────────────────────────────────────
$log_file = __DIR__ . '/mail_errors.log';

function log_error($message) {
    global $log_file;
    $timestamp = date('Y-m-d H:i:s');
    error_log("[{$timestamp}] {$message}\n", 3, $log_file);
}

// ── TURNSTILE CAPTCHA CONFIG ────────────────────────────
// $turnstile_secret = 'YOUR_TURNSTILE_SECRET_KEY'; // Replace with your secret key
// CAPTCHA validation currently disabled — uncomment above and set secret key to enable
// ────────────────────────────────────────────────────────

// Only accept POST requests
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: /info-electronics-systems-contact-us.php');
    exit;
}

// ── VALIDATE TURNSTILE CAPTCHA ──────────────────────────
// CAPTCHA validation currently disabled
// Uncomment the following block and configure $turnstile_secret to enable:
/*
$turnstile_token = $_POST['cf-turnstile-response'] ?? '';

if (empty($turnstile_token)) {
    header('Location: ' . $redirect_err);
    exit;
}

$captcha_response = @file_get_contents('https://challenges.cloudflare.com/turnstile/v0/siteverify', false, 
    stream_context_create([
        'http' => [
            'method'  => 'POST',
            'header'  => "Content-Type: application/json\r\n",
            'content' => json_encode([
                'secret'   => $turnstile_secret,
                'response' => $turnstile_token
            ])
        ]
    ])
);

$captcha_result = json_decode($captcha_response, true);

if (!$captcha_result['success']) {
    header('Location: ' . $redirect_err);
    exit;
}
*/

// ── SANITIZE INPUTS ──────────────────────────────────────
function clean($value) {
    return htmlspecialchars(strip_tags(trim($value)), ENT_QUOTES, 'UTF-8');
}

$fname        = clean($_POST['fname']        ?? '');
$lname        = clean($_POST['lname']        ?? '');
$email        = filter_var(trim($_POST['email'] ?? ''), FILTER_SANITIZE_EMAIL);
$organization = clean($_POST['organization'] ?? '');
$subject      = clean($_POST['subject']      ?? '');
$message      = clean($_POST['message']      ?? '');

// ── VALIDATE REQUIRED FIELDS ─────────────────────────────
$errors = [];

if (empty($fname))                        $errors[] = 'First name is required.';
if (empty($lname))                        $errors[] = 'Last name is required.';
if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL))
                                          $errors[] = 'A valid email address is required.';
if (empty($subject))                      $errors[] = 'Please select a subject.';
if (empty($message))                      $errors[] = 'Message cannot be empty.';
if (strlen($message) < 10)               $errors[] = 'Message is too short.';

// Basic spam honeypot (add a hidden field named "website" to the form)
if (!empty($_POST['website'])) {
    // Silent discard — bot filled in the honeypot
    header('Location: ' . $redirect_ok);
    exit;
}

if (!empty($errors)) {
    // Store errors in session and redirect back
    session_start();
    $_SESSION['form_errors']  = $errors;
    $_SESSION['form_data']    = $_POST;
    header('Location: ' . $redirect_err);
    exit;
}

// ── BUILD EMAIL ──────────────────────────────────────────
$full_name = $fname . ' ' . $lname;
$date_sent = date('Y-m-d H:i:s T');

$email_subject = '[IES Website] ' . $subject . ' — ' . $full_name;

$email_body = "
========================================
 NEW CONTACT FORM SUBMISSION
 Info-Electronics Systems Inc. Website
========================================

Date:         {$date_sent}
Name:         {$full_name}
Email:        {$email}
Organization: " . ($organization ?: 'Not provided') . "
Subject:      {$subject}

--- MESSAGE ---

{$message}

========================================
 This message was sent via the IES website contact form.
 Reply directly to this email to respond to {$full_name}.
========================================
";

// ── EMAIL HEADERS ────────────────────────────────────────
$headers  = "From: {$from_name} <{$from_email}>\r\n";
$headers .= "Reply-To: {$full_name} <{$email}>\r\n";
$headers .= "X-Mailer: PHP/" . phpversion() . "\r\n";
$headers .= "MIME-Version: 1.0\r\n";
$headers .= "Content-Type: text/plain; charset=UTF-8\r\n";
$headers .= "Content-Transfer-Encoding: 8bit\r\n";

// ── SEND ─────────────────────────────────────────────────
log_error("Attempting to send email to {$recipient} from {$email}");
$sent = @mail($recipient, $email_subject, $email_body, $headers);

if (!$sent) {
    log_error("FAILED: mail() returned false for {$email}");
    header('Location: ' . $redirect_err);
    exit;
}

log_error("SUCCESS: Email sent to {$recipient} from {$email}");

// ── SEND AUTO-REPLY TO SENDER ────────────────────────────
$auto_subject = 'Thank you for contacting Info-Electronics Systems Inc.';
$auto_body = "Dear {$fname},

Thank you for reaching out to Info-Electronics Systems Inc.

We have received your message regarding \"{$subject}\" and a member of our team will get back to you as soon as possible, typically within 1-2 business days.

If your matter is urgent, please contact us directly:
  Phone: (514) 505-1996
  Email: contact@info-electronics.com

Best regards,
Info-Electronics Systems Inc.
6600 Trans Canada Hwy, Suite #400
Pointe-Claire (Montréal), Québec, H9R 4S2, Canada
www.info-electronics.com

--
This is an automated response. Please do not reply to this email.
";

$auto_headers  = "From: Info-Electronics Systems Inc. <{$from_email}>\r\n";
$auto_headers .= "Reply-To: {$recipient}\r\n";
$auto_headers .= "MIME-Version: 1.0\r\n";
$auto_headers .= "Content-Type: text/plain; charset=UTF-8\r\n";

$auto_sent = @mail($email, $auto_subject, $auto_body, $auto_headers);

if ($auto_sent) {
    log_error("AUTO-REPLY sent to {$email}");
} else {
    log_error("AUTO-REPLY FAILED for {$email}");
}

// ── REDIRECT ─────────────────────────────────────────────
header('Location: ' . $redirect_ok);
exit;
