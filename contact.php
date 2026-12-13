<?php
require_once __DIR__ . '/config/app.php';

$pageTitle = 'Contact · APEX Events & Competitions';
$pageDescription = 'Contact APEX Events & Competitions — WhatsApp 0330 2051914 / 0332 3872881-82, email info@apexcompetitions.org, or visit our office in Scheme 33, Karachi.';

$prefillSubject = $_GET['subject'] ?? '';

include __DIR__ . '/includes/header.php';

$errors = errors_get();
$ok = flash_get('contact_ok');

// Contact details per the APEX Contact Page spec (Dec 2026).
$phone1 = '0330 2051914';
$phone2 = '0332 3872881-82';
$wa1    = '923302051914';
$wa2    = '923323872881';

$emails = [
    ['addr' => 'info@apexcompetitions.org',    'use' => 'General questions, registrations, partnerships'],
    ['addr' => 'Founder@apexcompetitions.org', 'use' => 'The Founder'],
    ['addr' => 'CEO@apexcompetitions.org',     'use' => 'The CEO'],
    ['addr' => 'HR@apexcompetitions.org',      'use' => 'Jobs, internships and volunteering'],
];
$socials = [
    ['platform' => 'Facebook',  'url' => 'https://qrfy.io/-JNc8ylkhl',                       'label' => 'APEX on Facebook',       'cta' => 'Follow us on Facebook'],
    ['platform' => 'Instagram', 'url' => 'https://instagram.com/apexeventcompetition',       'label' => '@apexeventcompetition',  'cta' => 'Follow us on Instagram'],
    ['platform' => 'TikTok',    'url' => 'https://www.tiktok.com/@apexcompetitions.org',     'label' => '@apexcompetitions.org',  'cta' => 'Follow us on TikTok'],
    ['platform' => 'YouTube',   'url' => 'https://www.youtube.com/channel/UCBdeJLtz_01OReUXPLd3JrQ', 'label' => 'APEX on YouTube', 'cta' => 'Subscribe on YouTube'],
];
$address = 'Ground Floor, Al Rehman Residency, Al Rehman Road, Sector 40, off Jinnah Avenue, Scheme 33 (opposite Malir Cantt Check Post 6), Karachi, Pakistan';
$mapQuery = urlencode('Al Rehman Residency, Al Rehman Road, Sector 40, Scheme 33, Karachi');
?>

<section class="hero">
  <div class="hero-inner reveal">
    <p class="eyebrow">CONTACT</p>
    <h1 class="disp">Talk to the APEX team.</h1>
    <p class="lead">Have a question about our leagues, competitions or events, or want your institution to become an APEX partner? Call, WhatsApp, email or follow us. We usually reply within one working day.</p>
  </div>
</section>

<section class="section">
  <div class="container" style="display:grid;grid-template-columns:1.4fr 1fr;gap:36px;align-items:start" id="contact-grid">
    <div>
      <?php if ($ok): ?>
        <div class="alert ok"><h3>Thank you — your message is in!</h3><p><?= e($ok) ?></p></div>
      <?php endif; ?>
      <?php if ($errors): ?>
        <div class="alert err"><h3>Please check the form</h3><ul><?php foreach ($errors as $er): ?><li><?= e($er) ?></li><?php endforeach; ?></ul></div>
      <?php endif; ?>

      <form class="form card" style="padding:32px" method="POST" action="handlers/contact.php" data-validate novalidate>
        <?= csrf_field() ?>
        <p class="hidden-h"><label>Leave this empty: <input name="website_url" tabindex="-1" autocomplete="off"></label></p>

        <div class="form-grid">
          <label class="f" data-req><span>Your name <span class="req">*</span></span>
            <input type="text" name="name" value="<?= e(old('name')) ?>" required>
            <span class="err-msg">Please enter your name.</span>
          </label>
          <label class="f" data-req data-email><span>Email <span class="req">*</span></span>
            <input type="email" name="email" value="<?= e(old('email')) ?>" required>
            <span class="err-msg">Please check the email address.</span>
          </label>
          <label class="f" data-req><span>Phone / WhatsApp <span class="req">*</span></span>
            <input type="tel" name="phone" value="<?= e(old('phone')) ?>" placeholder="+92 3XX XXXXXXX" required>
            <span class="err-msg">Please enter a valid phone number.</span>
          </label>
          <label class="f"><span>I am a / an</span>
            <select name="role">
              <option value="">Select…</option>
              <option>Sports department / institution</option>
              <option>Player / student</option>
              <option>Parent / guardian</option>
              <option>Sponsor</option>
              <option>Media</option>
              <option>Other</option>
            </select>
          </label>
          <label class="f full"><span>Subject</span>
            <input type="text" name="subject" value="<?= e(old('subject', $prefillSubject)) ?>" placeholder="e.g. Registration form, Sponsorship, Finals Day">
          </label>
          <label class="f full" data-req><span>Message <span class="req">*</span></span>
            <textarea name="message" required placeholder="Tell us how we can help…"><?= e(old('message')) ?></textarea>
            <span class="err-msg">Please add a short message.</span>
          </label>
        </div>

        <div class="form" style="gap:10px">
          <label class="consent" data-consent><input type="checkbox" name="consent" value="yes" required><span>I agree that APEX may contact me about this enquiry. <span class="req">*</span></span></label>
          <span class="err-msg" style="margin-left:32px">Please tick to let us contact you.</span>
        </div>

        <div class="actions">
          <button class="btn btn-primary btn-lg" type="submit">Send Message</button>
          <span class="text-slate" style="font-size:13px">We'll reply within <?= e(setting('response_time','one working day')) ?>.</span>
        </div>
      </form>
    </div>

    <aside class="reveal" style="position:sticky;top:90px">
      <div class="card card-navy" style="padding:28px">
        <p class="eyebrow">CALL / WHATSAPP</p>
        <ul style="list-style:none;padding:0;margin:12px 0 0;display:grid;gap:10px;color:var(--mist);font-size:14.5px;line-height:1.55">
          <li>
            <b style="color:var(--ivory);display:block;margin-bottom:2px">Cell</b>
            <a href="tel:+923302051914" style="color:var(--orange);display:block;text-decoration:none"><?= e($phone1) ?></a>
            <a href="tel:+923323872881" style="color:var(--orange);display:block;margin-top:2px;text-decoration:none"><?= e($phone2) ?></a>
          </li>
        </ul>
        <a class="btn btn-primary" style="margin-top:14px;display:inline-flex;align-items:center;gap:8px" href="https://wa.me/<?= e($wa1) ?>" target="_blank" rel="noopener">
          <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M20.5 3.5A11 11 0 0 0 3.6 17.2L2 22l4.9-1.6a11 11 0 0 0 13.6-16.9ZM12 20.1a8.2 8.2 0 0 1-4.2-1.2l-.3-.2-2.9 1 1-2.8-.2-.3A8.1 8.1 0 1 1 20.1 12 8.2 8.2 0 0 1 12 20.1Zm4.5-6c-.2-.1-1.4-.7-1.6-.8s-.4-.1-.5.1-.6.7-.7.8-.3.1-.5 0a6.6 6.6 0 0 1-2-1.2 7.4 7.4 0 0 1-1.3-1.7c-.1-.2 0-.3.1-.4l.3-.4a1.3 1.3 0 0 0 .2-.3.4.4 0 0 0 0-.4l-.7-1.6c-.2-.5-.4-.4-.5-.4h-.5a.9.9 0 0 0-.7.3 2.8 2.8 0 0 0-.9 2.1 4.9 4.9 0 0 0 1 2.6 11.1 11.1 0 0 0 4.3 3.8c.6.2 1 .4 1.3.5a3 3 0 0 0 1.4.1 2.3 2.3 0 0 0 1.5-1.1 1.8 1.8 0 0 0 .1-1.1c-.1 0-.3-.1-.5-.2Z"/></svg>
          Chat on WhatsApp
        </a>
      </div>

      <div class="card" style="padding:24px;margin-top:16px;background:#fff">
        <p class="eyebrow dark">EMAIL</p>
        <ul style="list-style:none;padding:0;margin:10px 0 0;display:grid;gap:10px;font-size:14px">
          <?php foreach ($emails as $em): ?>
            <li>
              <a href="mailto:<?= e($em['addr']) ?>" style="color:var(--navy);font-weight:700;text-decoration:none"><?= e($em['addr']) ?></a>
              <span style="display:block;color:var(--slate);font-size:12.5px;margin-top:2px"><?= e($em['use']) ?></span>
            </li>
          <?php endforeach; ?>
        </ul>
      </div>

      <div class="card" style="padding:24px;margin-top:16px;background:#fff">
        <p class="eyebrow dark">FOLLOW US</p>
        <ul style="list-style:none;padding:0;margin:10px 0 0;display:grid;gap:10px;font-size:14px">
          <?php foreach ($socials as $s): ?>
            <li style="display:flex;justify-content:space-between;gap:10px;align-items:baseline">
              <span style="color:var(--navy);font-weight:600;min-width:84px"><?= e($s['platform']) ?></span>
              <a href="<?= e($s['url']) ?>" target="_blank" rel="noopener" style="color:var(--orange);text-align:right"><?= e($s['cta']) ?> →</a>
            </li>
          <?php endforeach; ?>
        </ul>
      </div>

      <div class="card" style="padding:24px;margin-top:16px;background:#fff">
        <p class="eyebrow dark">QUICK LINKS</p>
        <ul style="list-style:none;padding:0;margin:10px 0 0;display:grid;gap:10px;font-size:14.5px">
          <li>→ <a href="competitions.php">League details</a></li>
          <li>→ <a href="register-tt-league.php">Register for the TT League</a></li>
          <li>→ <a href="downloads.php">Downloads (registration form &amp; FAQs)</a></li>
          <li>→ <a href="about.php">About APEX</a></li>
        </ul>
      </div>
    </aside>
  </div>
</section>

<!-- Visit us / Address -->
<section class="section section-panel" style="background:#fff" id="visit">
  <div class="container">
    <div class="reveal" style="max-width:720px;margin-bottom:18px">
      <p class="eyebrow dark">VISIT US</p>
      <h2 class="disp">Our Office</h2>
      <p class="lead">APEX Events &amp; Competitions, Karachi.</p>
    </div>

    <div class="grid grid-2 reveal" style="gap:24px;align-items:stretch">
      <div class="card" style="padding:26px;background:var(--ivory);display:flex;flex-direction:column;gap:12px">
        <b style="color:var(--navy);font-size:15.5px">APEX Events &amp; Competitions</b>
        <p style="margin:0;font-size:14.5px;color:var(--slate);line-height:1.6"><?= e($address) ?></p>
        <div style="display:flex;gap:10px;flex-wrap:wrap;margin-top:6px">
          <a class="btn btn-primary" href="https://www.google.com/maps/dir/?api=1&amp;destination=<?= $mapQuery ?>" target="_blank" rel="noopener">Get Directions</a>
          <a class="btn btn-ghost" href="https://www.google.com/maps/search/?api=1&amp;query=<?= $mapQuery ?>" target="_blank" rel="noopener">Open in Google Maps</a>
        </div>
      </div>

      <div class="card" style="padding:0;overflow:hidden;background:#fff;min-height:320px">
        <iframe
          title="APEX Events &amp; Competitions — office location"
          src="https://www.google.com/maps?q=<?= $mapQuery ?>&amp;output=embed"
          style="width:100%;height:100%;min-height:320px;border:0;display:block"
          loading="lazy"
          referrerpolicy="no-referrer-when-downgrade"
          allowfullscreen></iframe>
      </div>
    </div>
  </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
<style>@media (max-width:860px){#contact-grid{grid-template-columns:1fr !important}}</style>
