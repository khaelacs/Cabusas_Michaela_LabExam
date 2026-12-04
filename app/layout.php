<?php
function logo(string $variant = 'green'): void {
    $file = $variant === 'white' ? 'logo-white.png' : 'logo-green.png';
?>
<a class="brand" href="login.php" aria-label="MediLuna login"><img src="assets/<?= e($file) ?>" alt="MediLuna — Care that never sleeps" width="200" height="52"></a>
<?php }
function page_start(string $title): void { ?>
<!DOCTYPE html><html lang="en"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title><?= e($title) ?> | MediLuna</title><link rel="stylesheet" href="assets/style.css"><script src="assets/script.js" defer></script></head><body>
<div class="announcement">📍 Serving Davao City · Orders accepted 24/7 · Delivery and pharmacist review subject to availability.</div>
<header class="site-header"><div class="header-inner"><?php logo(); ?><nav aria-label="Main navigation"><span>Home</span><span>Shop</span><span>How It Works</span><span>Prescriptions</span><span>Track Order</span><span>Help</span></nav><div class="header-actions"><a class="button outline" href="login.php">Log in</a><a class="button" href="register.php">Sign Up</a></div></div></header>
<?php }
function hero(string $heading,string $description,string $image,string $alt): void { ?>
<aside class="hero"><h2><?= e($heading) ?></h2><p><?= e($description) ?></p><img src="assets/<?= e($image) ?>" alt="<?= e($alt) ?>" width="576" height="440"></aside>
<?php }
function page_end(): void { ?>
<footer class="site-footer"><div class="footer-inner"><div class="footer-brand"><?php logo('white'); ?></div><section><h3>Quick Links</h3><span>Home</span><span>Shop Medicines</span><span>How It Works</span></section><section><h3>Customer Support</h3><span>Help Center &amp; FAQs</span><span>Contact Us</span><span>Track Order</span></section><section><h3>Legal &amp; Information</h3><button type="button" class="footer-link" data-dialog="terms">Terms &amp; Conditions</button><button type="button" class="footer-link" data-dialog="privacy">Privacy Policy</button><span>About MediLuna</span></section></div><div class="copyright">© MediLuna. All Rights Reserved.</div></footer>
<dialog id="terms" class="legal-dialog" aria-labelledby="terms-title">
  <h2 id="terms-title">Terms &amp; Conditions</h2>
  <p class="legal-date">Effective December 3, 2026</p>
  <div class="legal-content">
    <h3>1. About MediLuna</h3>
    <p>MediLuna is a prototype of an online pharmacy and medicine delivery platform. This website is an academic demonstration of account registration and login. It does not accept actual orders, payments or prescriptions, dispense medicines, or provide medical consultations or delivery services.</p>
    <h3>2. Account registration and security</h3>
    <p>To create an account, you must provide a name, a valid-format email address and a password that meets the stated requirements. Use fictional test details and a unique test password. You are responsible for protecting your login credentials and signing out after using a shared device.</p>
    <h3>3. Acceptable use</h3>
    <p>Use the website only for legitimate testing and educational purposes. Do not impersonate another person, access accounts without permission, submit malicious content, or interfere with the operation or security of the system.</p>
    <h3>4. Medicine and delivery services</h3>
    <p>Product, prescription and delivery references are illustrative only. The prototype does not verify prescriptions or provide medical advice. Consult a licensed healthcare professional for actual medication concerns and contact local emergency services in an emergency.</p>
    <h3>5. Availability and limitations</h3>
    <p>This prototype is provided for demonstration as available. Features may change, and test accounts may be reset or removed. Do not rely on the system for medical, commercial or other essential services.</p>
    <h3>6. Privacy and acceptance</h3>
    <p>Your account information is handled as described in our Privacy Policy. By selecting the agreement checkbox during registration, you acknowledge these conditions and the educational scope of the website. You may stop using the demo at any time.</p>
  </div>
  <form method="dialog" class="legal-actions"><button class="button">Close</button></form>
</dialog>
<dialog id="privacy" class="legal-dialog" aria-labelledby="privacy-title">
  <h2 id="privacy-title">Privacy Policy</h2>
  <p class="legal-date">Effective December 3, 2026</p>
  <div class="legal-content">
    <h3>1. Information we collect</h3>
    <p>Registration requests your name, email address, password and password confirmation. The system also processes your agreement to the terms and your optional Remember email preference. Only the name, email address and password hash are saved in the account record; password confirmation is not stored.</p>
    <h3>2. How information is used</h3>
    <p>Information is used to create accounts, prevent duplicate email registrations, validate credentials and display the signed-in account page. This demo does not collect payment details, health records or prescriptions.</p>
    <h3>3. Storage and security</h3>
    <p>Account records are saved in a local JSON file outside the public website directory when the project is run as instructed. Passwords are hashed using PHP password hashing functions rather than stored in plain text. PHP sessions and form security tokens help protect authentication. These safeguards are intended for local testing and do not guarantee production-level security.</p>
    <h3>4. Cookies and external resources</h3>
    <p>A PHP session cookie supports login and form security. If you choose Remember email, an optional cookie saves your email address for up to 30 days to prefill the login form. It does not save your password or keep you signed in. You can remove cookies using your browser settings. The interface loads Inter from Google Fonts when available; this request may disclose ordinary connection information, such as your IP address, to Google. A local fallback font is used when the request is unavailable.</p>
    <h3>5. Sharing and retention</h3>
    <p>The prototype does not sell account information or send it to a marketing, pharmacy or payment service. The person operating the local server can access stored account records. Records remain until the operator deletes or resets the storage file; there is no automatic account deletion schedule. Runtime account data should not be uploaded to a public repository.</p>
    <h3>6. Your choices and requests</h3>
    <p>Use fictional information only. You may ask the student or local system operator to review, correct or remove your test account. The demo does not provide a self-service account deletion or editing feature. You may decline optional email remembering or clear the cookie at any time.</p>
    <h3>7. Policy updates</h3>
    <p>This notice describes the current classroom prototype. Any future live pharmacy service would need its own verified privacy practices and notice before processing real customer information.</p>
  </div>
  <form method="dialog" class="legal-actions"><button class="button">Close</button></form>
</dialog>
</body></html>
<?php }
function password_field(string $key,string $label,string $placeholder,array $errors,string $autocomplete): void { ?>
<div class="field"><label for="<?= e($key) ?>"><?= e($label) ?></label><div class="password-wrap"><input type="password" id="<?= e($key) ?>" name="<?= e($key) ?>" placeholder="<?= e($placeholder) ?>" autocomplete="<?= e($autocomplete) ?>" required<?= error_attrs($errors,$key) ?>><button type="button" class="toggle-password" data-password="<?= e($key) ?>" aria-label="Show password" aria-pressed="false"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true"><path d="M2 12s4-7 10-7 10 7 10 7-4 7-10 7S2 12 2 12Z"/><circle cx="12" cy="12" r="3"/><path class="eye-slash" d="M3 3l18 18"/></svg></button></div><?php field_error($errors,$key); ?></div>
<?php }
