<?php
require_once __DIR__ . '/config/app.php';

$pageTitle = 'Downloads · APEX Events & Competitions';
$pageDescription = 'Download the APEX Table Tennis League registration form, FAQs and related resources.';
$pageSlug = 'downloads';

include __DIR__ . '/includes/header.php';

$teamFormPath  = 'uploads/forms/apex-tt-league-team-registration-form.pdf';
$faqsPath      = 'uploads/forms/apex-tt-league-faqs.pdf';
$teamFormBytes = is_file(APP_ROOT . '/' . $teamFormPath) ? filesize(APP_ROOT . '/' . $teamFormPath) : 0;
$faqsBytes     = is_file(APP_ROOT . '/' . $faqsPath)     ? filesize(APP_ROOT . '/' . $faqsPath)     : 0;
$kb = fn(int $b) => $b >= 1024*1024 ? number_format($b/1024/1024, 1) . ' MB' : number_format(max(1, (int)round($b/1024))) . ' KB';
?>

<section class="hero">
  <div class="hero-inner reveal">
    <p class="eyebrow">DOWNLOADS</p>
    <h1 class="disp">Registration form, FAQs and resources</h1>
    <p class="lead">Everything you need for the All Karachi Table Tennis League 2026 — the printable registration form, the frequently asked questions, and quick links to the online form.</p>
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="grid grid-2 reveal" style="gap:24px">

      <article class="card" style="padding:28px;display:flex;flex-direction:column;gap:14px;background:#fff">
        <div style="display:flex;align-items:center;gap:14px">
          <div style="width:52px;height:52px;border-radius:12px;background:var(--navy);display:flex;align-items:center;justify-content:center;color:var(--ivory);font-weight:700;font-size:13px;letter-spacing:.1em">PDF</div>
          <div>
            <p class="eyebrow dark" style="margin:0 0 4px">REGISTRATION</p>
            <h2 style="margin:0">Team Registration Form</h2>
          </div>
        </div>
        <p class="text-slate" style="margin:0">The official one-page registration form for the All Karachi Table Tennis League 2026. Fill in CAPITAL letters, attach the JazzCash payment screenshot, and submit on WhatsApp or online. Always reflects the latest version of the online form.</p>
        <ul style="list-style:none;padding:0;margin:0;display:grid;gap:6px;font-size:14px;color:var(--navy)">
          <li>✓ All five categories (team, singles, mixed doubles)</li>
          <li>✓ Player details, student ID and contact fields</li>
          <li>✓ JazzCash payment + partner-institute free entry tick box</li>
          <li>✓ Print-ready A4, one page</li>
        </ul>
        <div style="display:flex;gap:10px;flex-wrap:wrap;margin-top:6px">
          <a class="btn btn-primary btn-lg" href="downloads/registration-form-pdf.php">Download Form (PDF)</a>
          <a class="btn btn-ghost" href="register-tt-league.php">Register Online</a>
        </div>
        <?php if ($teamFormBytes > 0): ?>
          <p style="margin:0;font-size:12.5px;color:var(--slate)">Also available as the designed partner-institute version: <a href="<?= e($teamFormPath) ?>" download>designed PDF (<?= e($kb($teamFormBytes)) ?>)</a>.</p>
        <?php endif; ?>
      </article>

      <article class="card" style="padding:28px;display:flex;flex-direction:column;gap:14px;background:#fff">
        <div style="display:flex;align-items:center;gap:14px">
          <div style="width:52px;height:52px;border-radius:12px;background:var(--orange);display:flex;align-items:center;justify-content:center;color:#fff;font-weight:700;font-size:13px;letter-spacing:.1em">FAQ</div>
          <div>
            <p class="eyebrow dark" style="margin:0 0 4px">FAQS</p>
            <h2 style="margin:0">League FAQs 2026</h2>
          </div>
        </div>
        <p class="text-slate" style="margin:0">39 ready-to-copy answers covering eligibility, categories, fees, payment, match day, prizes and sponsors. Print, share or paste into WhatsApp.</p>
        <ul style="list-style:none;padding:0;margin:0;display:grid;gap:6px;font-size:14px;color:var(--navy)">
          <li>✓ Event basics · categories &amp; format</li>
          <li>✓ Registration, fees &amp; payment</li>
          <li>✓ Prizes, certificates &amp; day-of logistics</li>
          <li>✓ Contact &amp; sponsors</li>
        </ul>
        <div style="display:flex;gap:10px;flex-wrap:wrap;margin-top:6px">
          <?php if ($faqsBytes > 0): ?>
            <a class="btn btn-primary btn-lg" href="<?= e($faqsPath) ?>" download>Download FAQs (PDF · <?= e($kb($faqsBytes)) ?>)</a>
          <?php endif; ?>
          <a class="btn btn-ghost" href="contact.php">Ask a Question</a>
        </div>
      </article>

    </div>

    <div class="reveal" style="margin-top:34px;padding:22px 24px;background:var(--ivory);border-radius:12px;border:1.5px solid var(--line)">
      <p class="eyebrow dark" style="margin:0 0 6px">STAY IN SYNC</p>
      <p style="margin:0;font-size:14.5px;color:var(--navy)">
        The <b>Download Form (PDF)</b> button above generates the PDF live from the same form definition used on the online registration page — so any edit to the form appears in the downloaded PDF immediately. Questions? WhatsApp
        <a href="https://wa.me/923302051914"><b>0330 2051914</b></a> or
        <a href="https://wa.me/923323872881"><b>0332 3872881-82</b></a>.
      </p>
    </div>
  </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
