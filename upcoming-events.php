<?php
require_once __DIR__ . '/config/app.php';

$pageTitle = 'Upcoming Events · APEX Events & Competitions';
$pageDescription = "Leagues, competitions and events for students across Karachi — see what's coming up, register your institution and get ready to compete.";
$pageSlug = 'upcoming-events';

include __DIR__ . '/includes/header.php';

// Hero countdown target — matches the featured event.
$eventStart = strtotime('2026-12-20 12:00:00');
$deadline   = strtotime('2026-12-19 00:00:00');
$isRegOpen  = time() < $deadline;

$comingSoon = [
    [
        'name'  => 'Indoor Futsal League',
        'desc'  => 'Five-a-side indoor football for university and college teams across Karachi.',
        'icon'  => 'soccer',
    ],
    [
        'name'  => 'Padel League',
        'desc'  => "Karachi's fast-growing racket sport, with categories for students and institutions.",
        'icon'  => 'padel',
    ],
    [
        'name'  => 'Indoor Cricket League',
        'desc'  => 'After our APEX Cricket League in January 2026, indoor cricket is next.',
        'icon'  => 'cricket',
    ],
];

$pastUniversities = ['IoBM','Salim Habib University','Usman Institute','SZABIST Gharo','ILMA University','Bahria University'];
?>

<section class="hero">
  <div class="hero-inner reveal">
    <p class="eyebrow">UPCOMING EVENTS</p>
    <h1 class="disp">Leagues, competitions and events — all in one place.</h1>
    <p class="lead">Leagues, competitions and events for students across Karachi. See what's coming up, register your institution and get ready to compete.</p>
  </div>
</section>

<!-- Featured event -->
<section class="section section-panel" style="background:#fff" id="featured">
  <div class="container">
    <div class="reveal" style="max-width:780px;margin-bottom:22px">
      <p class="eyebrow dark">FEATURED EVENT</p>
      <h2 class="disp">All Karachi Table Tennis League 2026</h2>
      <p class="lead">A one-day table tennis league for university, college and institute students in Karachi. Presented by Dada Farm.</p>
    </div>

    <div class="reveal" style="display:grid;grid-template-columns:1.1fr 1fr;gap:28px;align-items:start" id="featured-grid">

      <div class="card" style="padding:28px;background:#fff">
        <?php if ($isRegOpen): ?>
          <span class="chip" style="display:inline-block;background:var(--orange);color:#fff;padding:5px 12px;border-radius:999px;font-size:12px;font-weight:700;letter-spacing:.14em;margin-bottom:14px">REGISTRATION OPEN</span>
        <?php else: ?>
          <span class="chip" style="display:inline-block;background:var(--slate);color:#fff;padding:5px 12px;border-radius:999px;font-size:12px;font-weight:700;letter-spacing:.14em;margin-bottom:14px">REGISTRATION CLOSED</span>
        <?php endif; ?>

        <dl style="margin:0;display:grid;grid-template-columns:140px 1fr;gap:10px 16px;font-size:14.5px;line-height:1.55">
          <dt style="color:var(--slate);font-weight:600">Date</dt>
          <dd style="margin:0;color:var(--navy)"><b>Sunday, 20 December 2026</b></dd>

          <dt style="color:var(--slate);font-weight:600">Time</dt>
          <dd style="margin:0;color:var(--navy)">12 PM – 5 PM <span style="color:var(--slate)">(check-in 11:30 AM)</span></dd>

          <dt style="color:var(--slate);font-weight:600">Venue</dt>
          <dd style="margin:0;color:var(--navy)">Al-Kawthar University, Street 9, Block 7, Main University Road, Gulshan-e-Iqbal, Karachi</dd>

          <dt style="color:var(--slate);font-weight:600">Categories</dt>
          <dd style="margin:0;color:var(--navy)">Men's / Boys' Team · Women's / Girls' Team · Men's / Boys' Singles · Women's / Girls' Singles · Mixed Doubles</dd>

          <dt style="color:var(--slate);font-weight:600">Prize pool</dt>
          <dd style="margin:0;color:var(--navy)"><b style="color:var(--yellow-accent)">Rs 25,000</b> (Rs 5,000 to each category winner), plus trophies, medals and certificates</dd>

          <dt style="color:var(--slate);font-weight:600">Entry fee</dt>
          <dd style="margin:0;color:var(--navy)">Singles Rs 500 · Team / Mixed Doubles Rs 1,000 · 1 free entry for each APEX partner institute</dd>

          <dt style="color:var(--slate);font-weight:600">Last date</dt>
          <dd style="margin:0;color:var(--navy)"><b>Friday 18 December 2026</b></dd>

          <dt style="color:var(--slate);font-weight:600">Spectators</dt>
          <dd style="margin:0;color:var(--navy)">Free entry</dd>
        </dl>

        <!-- Countdown -->
        <div id="countdown" style="margin-top:22px;padding:16px 18px;background:var(--navy);border-radius:12px;color:var(--ivory);display:grid;grid-template-columns:repeat(4,1fr);gap:8px;text-align:center" data-target="<?= $eventStart ?>" aria-live="polite">
          <div><div id="cd-d" style="font:700 26px/1 Archivo,sans-serif;color:var(--yellow-accent)">–</div><div style="font-size:11px;letter-spacing:.14em;opacity:.8;margin-top:4px">DAYS</div></div>
          <div><div id="cd-h" style="font:700 26px/1 Archivo,sans-serif;color:var(--yellow-accent)">–</div><div style="font-size:11px;letter-spacing:.14em;opacity:.8;margin-top:4px">HRS</div></div>
          <div><div id="cd-m" style="font:700 26px/1 Archivo,sans-serif;color:var(--yellow-accent)">–</div><div style="font-size:11px;letter-spacing:.14em;opacity:.8;margin-top:4px">MIN</div></div>
          <div><div id="cd-s" style="font:700 26px/1 Archivo,sans-serif;color:var(--yellow-accent)">–</div><div style="font-size:11px;letter-spacing:.14em;opacity:.8;margin-top:4px">SEC</div></div>
        </div>

        <div class="actions" style="margin-top:20px">
          <?php if ($isRegOpen): ?>
            <a class="btn btn-primary btn-lg" href="register-tt-league.php">Register Now</a>
          <?php endif; ?>
          <a class="btn btn-ghost" href="downloads.php#faqs">View FAQs</a>
          <a class="btn btn-ghost" href="assets/images/tt-league-poster.jpg" target="_blank" rel="noopener" download>Download Poster</a>
        </div>
      </div>

      <figure class="reveal" style="margin:0;background:var(--ivory);border-radius:14px;overflow:hidden;border:1.5px solid var(--line)">
        <img src="assets/images/tt-league-poster.jpg" alt="All Karachi Table Tennis League 2026 poster — 20 December at Al-Kawthar University" style="width:100%;height:auto;display:block" loading="lazy">
        <figcaption style="padding:12px 14px;font-size:13px;color:var(--slate);text-align:center">Event poster · All Karachi Table Tennis League 2026</figcaption>
      </figure>

    </div>
  </div>
</section>

<!-- Coming soon -->
<section class="section" id="coming-soon">
  <div class="container">
    <div class="reveal" style="max-width:720px;margin-bottom:22px">
      <p class="eyebrow dark">COMING SOON</p>
      <h2 class="disp">More leagues on the way</h2>
      <p class="lead">Dates will be announced on our social media. Follow us to be the first to know.</p>
    </div>

    <div class="grid grid-3 reveal" style="gap:20px">
      <?php foreach ($comingSoon as $ev): ?>
        <article class="card" style="padding:26px;display:flex;flex-direction:column;gap:12px;background:#fff">
          <span style="display:inline-block;background:var(--yellow-accent);color:var(--navy);padding:4px 10px;border-radius:999px;font-size:11px;font-weight:700;letter-spacing:.14em;align-self:flex-start">COMING SOON</span>
          <h3 style="margin:0;color:var(--navy)"><?= e($ev['name']) ?></h3>
          <p style="margin:0;color:var(--slate);font-size:14.5px;line-height:1.55"><?= e($ev['desc']) ?></p>
        </article>
      <?php endforeach; ?>
    </div>

    <div class="reveal" style="margin-top:26px;padding:22px 24px;background:var(--navy);border-radius:14px;color:var(--ivory);display:flex;justify-content:space-between;gap:18px;flex-wrap:wrap;align-items:center">
      <p style="margin:0;font-size:15px;line-height:1.5">
        <b style="color:var(--yellow-accent)">Get notified when registration opens.</b><br>
        WhatsApp <a href="https://wa.me/923302051914" style="color:var(--orange)">0330 2051914</a> or email <a href="mailto:info@apexcompetitions.org" style="color:var(--orange)">info@apexcompetitions.org</a>.
      </p>
      <a class="btn btn-primary" href="https://wa.me/923302051914?text=Please%20notify%20me%20when%20the%20next%20APEX%20league%20opens" target="_blank" rel="noopener">Get Notified</a>
    </div>
  </div>
</section>

<!-- Past events -->
<section class="section section-panel" style="background:#fff" id="past-events">
  <div class="container">
    <div class="reveal" style="max-width:720px;margin-bottom:22px">
      <p class="eyebrow dark">PAST EVENTS</p>
      <h2 class="disp">APEX Cricket League</h2>
      <p class="lead">January 2026 · Kaptan Sports Club, Karachi</p>
    </div>

    <div class="reveal card" style="padding:28px;background:var(--ivory)">
      <p style="margin:0 0 14px;color:var(--navy);font-size:15px"><b>Universities that took part:</b></p>
      <ul style="list-style:none;padding:0;margin:0;display:flex;flex-wrap:wrap;gap:10px">
        <?php foreach ($pastUniversities as $u): ?>
          <li style="background:#fff;border:1.5px solid var(--line);padding:8px 14px;border-radius:999px;font-size:14px;color:var(--navy);font-weight:600"><?= e($u) ?></li>
        <?php endforeach; ?>
      </ul>
    </div>
  </div>
</section>

<!-- Bottom banner -->
<section class="section" id="partner-banner">
  <div class="container">
    <div class="reveal" style="padding:34px 32px;background:linear-gradient(135deg,var(--navy) 0%,#1a2c47 100%);border-radius:18px;color:var(--ivory);display:flex;justify-content:space-between;gap:24px;flex-wrap:wrap;align-items:center">
      <div style="max-width:620px">
        <p class="eyebrow" style="color:var(--yellow-accent);margin:0 0 8px">HOST OR JOIN</p>
        <h2 style="margin:0 0 10px;color:var(--ivory);font:700 28px/1.2 Archivo,sans-serif">Want your university or college to host or join an APEX event?</h2>
        <p style="margin:0;color:var(--mist);font-size:15px;line-height:1.55">Become an APEX partner institute — bring our leagues to your campus and give your students one free entry per league.</p>
      </div>
      <a class="btn btn-primary btn-lg" href="contact.php?subject=Partner%20institute%20enquiry">Become a Partner</a>
    </div>
  </div>
</section>

<script>
(function(){
  var el = document.getElementById('countdown'); if (!el) return;
  var target = parseInt(el.getAttribute('data-target'), 10) * 1000;
  var dEl = document.getElementById('cd-d');
  var hEl = document.getElementById('cd-h');
  var mEl = document.getElementById('cd-m');
  var sEl = document.getElementById('cd-s');
  function tick(){
    var ms = target - Date.now();
    if (ms <= 0) { dEl.textContent='0'; hEl.textContent='0'; mEl.textContent='0'; sEl.textContent='0'; return; }
    var s = Math.floor(ms/1000);
    var d = Math.floor(s/86400); s -= d*86400;
    var h = Math.floor(s/3600);  s -= h*3600;
    var m = Math.floor(s/60);    s -= m*60;
    dEl.textContent = d; hEl.textContent = h; mEl.textContent = m; sEl.textContent = s;
  }
  tick(); setInterval(tick, 1000);
})();
</script>

<style>
  @media (max-width:880px){
    #featured-grid{grid-template-columns:1fr !important}
  }
</style>

<?php include __DIR__ . '/includes/footer.php'; ?>
