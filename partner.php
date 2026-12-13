<?php
require_once __DIR__ . '/config/app.php';
freeze_if_minimal();

$pageTitle = 'Partner With APEX | Sponsorship & Brand Campaigns in Karachi';
$pageDescription = 'Enter teams, host matches, sponsor an APEX league or run brand campaigns that reach students, parents and young professionals across Karachi.';
$pageSlug = 'partner';

include __DIR__ . '/includes/header.php';
?>

<section class="hero">
  <div class="hero-inner reveal">
    <p class="eyebrow">PARTNER &amp; SPONSOR</p>
    <h1 class="disp">Work with APEX.</h1>
    <p class="lead">Enter teams, host matches on campus, sponsor a league or run a brand campaign that reaches students, parents and young professionals across Karachi.</p>
    <div class="hero-actions">
      <a class="btn btn-primary btn-lg" href="contact.php?subject=Partnership%20enquiry">Talk to Our Partnerships Team</a>
      <a class="btn btn-outline-ivory btn-lg" href="#sponsorship">Sponsorship Packages</a>
    </div>
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="grid grid-2 reveal">
      <article class="card" style="padding:28px">
        <p class="eyebrow dark" style="margin-bottom:6px">INSTITUTIONS</p>
        <h3 style="font-size:22px;margin:0 0 8px">Institutions</h3>
        <p class="text-slate" style="margin:0">Enter teams, host matches on campus, or hand us your own sports day or festival.</p>
        <a class="btn btn-primary" href="contact.php?subject=Institution%20partnership" style="margin-top:14px;align-self:flex-start">Enter or Host</a>
      </article>

      <article class="card" style="padding:28px">
        <p class="eyebrow dark" style="margin-bottom:6px">PARTNER INSTITUTIONS</p>
        <h3 style="font-size:22px;margin:0 0 8px">Partner institutions</h3>
        <p class="text-slate" style="margin:0">Offer discounts to APEX Community Card holders and reach an active student community.</p>
        <a class="btn btn-primary" href="community-card.php" style="margin-top:14px;align-self:flex-start">About the Community Card</a>
      </article>
    </div>
  </div>
</section>

<section class="section section-panel" style="background:#fff" id="sponsorship">
  <div class="container">
    <div class="reveal" style="max-width:720px;margin-bottom:28px">
      <p class="eyebrow dark">SPONSORS</p>
      <h2 class="disp">Back an APEX league.</h2>
      <p class="lead">From <b>Silver (PKR 15,000)</b> to <b>Title (PKR 100,000)</b> — packages shaped around your brand goals.</p>
    </div>
    <div class="grid grid-3 reveal">
      <div class="tier">
        <h3>Silver</h3>
        <p class="tagline">Entry tier · a visible, respected sponsor</p>
        <div class="price">PKR 15,000</div>
        <ul>
          <li>Logo on event banners and backdrop</li>
          <li>Social media mention during the league</li>
          <li>Thank-you from the award stage</li>
        </ul>
      </div>
      <div class="tier">
        <h3>Gold</h3>
        <p class="tagline">Headline presence across the league</p>
        <div class="price">PKR 50,000</div>
        <ul>
          <li>Logo on stage, backdrop, trophies and certificates</li>
          <li>Named prize category</li>
          <li>Social features and press mentions</li>
        </ul>
      </div>
      <div class="tier featured">
        <span class="ribbon">Headline</span>
        <h3>Title</h3>
        <p class="tagline">League named after the sponsor</p>
        <div class="price">PKR 100,000</div>
        <ul>
          <li>Championship named after the sponsor</li>
          <li>Logo lock-up on all branding</li>
          <li>Prime stage time at opening and finals</li>
          <li>Dedicated media release and campaign</li>
        </ul>
      </div>
    </div>
    <p class="text-slate" style="margin-top:14px;font-size:13.5px">Custom packages available on request.</p>
  </div>
</section>

<section class="section">
  <div class="container reveal" style="max-width:860px">
    <p class="eyebrow dark">BRAND PUBLICITY CAMPAIGNS</p>
    <h2 class="disp">Put your brand in front of students and professionals.</h2>
    <p class="lead">Reach students, parents and young professionals across Karachi through APEX events, campuses and digital coverage.</p>

    <div class="grid grid-2 reveal" style="margin-top:14px">
      <div class="feature">
        <h3>Brand activations</h3>
        <p>Stalls, sampling and branded zones at APEX matches and finals.</p>
      </div>
      <div class="feature">
        <h3>Campus campaigns</h3>
        <p>Brand drives and student ambassador programmes across partner campuses.</p>
      </div>
      <div class="feature">
        <h3>Digital campaigns</h3>
        <p>Social media, video content and live-match coverage featuring your brand.</p>
      </div>
      <div class="feature">
        <h3>Naming rights</h3>
        <p>Your brand on the league name, trophies, kits, backdrops and certificates.</p>
      </div>
    </div>
  </div>
</section>

<section class="section section-panel" style="background:#fff">
  <div class="container">
    <div class="reveal" style="max-width:720px;margin-bottom:28px">
      <p class="eyebrow dark">CONTACTS FOR PARTNERS</p>
      <h2 class="disp">Talk to the right person.</h2>
    </div>
    <div class="grid grid-3 reveal">
      <article class="card" style="padding:24px">
        <h3 style="font-size:18px;color:var(--navy);margin:0 0 4px">Laiba Hasan</h3>
        <p class="text-slate" style="margin:0;font-size:14px">Partnerships Manager</p>
      </article>
      <article class="card" style="padding:24px">
        <h3 style="font-size:18px;color:var(--navy);margin:0 0 4px">Shahan Qamar</h3>
        <p class="text-slate" style="margin:0;font-size:14px">Consultant · Sponsorships and Relationships</p>
      </article>
      <article class="card" style="padding:24px">
        <h3 style="font-size:18px;color:var(--navy);margin:0 0 4px">Zaid Hasan</h3>
        <p class="text-slate" style="margin:0;font-size:14px">Focal Person for Corporations</p>
      </article>
    </div>
    <p class="text-slate" style="margin-top:18px;font-size:14px">WhatsApp 0330 2051914 · 0325 2804916 · <a href="mailto:<?= e(setting('contact_email','info@apexcompetitions.org')) ?>"><?= e(setting('contact_email','info@apexcompetitions.org')) ?></a></p>
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="cta-band reveal">
      <div>
        <h2 class="disp">Ready to work with APEX?</h2>
        <p>Send us a short brief and we'll come back with the right package for your goals.</p>
      </div>
      <div style="display:flex;gap:10px;flex-wrap:wrap">
        <a class="btn btn-primary" href="contact.php?subject=Partnership%20enquiry">Talk to Our Partnerships Team</a>
        <a class="btn btn-outline-ivory" href="leagues.php">See Our Leagues</a>
      </div>
    </div>
  </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
