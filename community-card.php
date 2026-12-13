<?php
require_once __DIR__ . '/config/app.php';
freeze_if_minimal();

$pageTitle = 'APEX Community Card | Training, Certificates & Discounts for Members';
$pageDescription = "Join the APEX community. Card holders get free training, event and experience certificates, networking events, priority access and discounts at partner institutions and brands.";
$pageSlug = 'community-card';

include __DIR__ . '/includes/header.php';
?>

<section class="hero">
  <div class="hero-inner reveal">
    <p class="eyebrow">APEX COMMUNITY CARD</p>
    <h1 class="disp">Be part of the APEX community.</h1>
    <p class="lead">The APEX Community Card connects students and young professionals to APEX events, training and opportunities across Karachi.</p>
    <div class="hero-actions">
      <a class="btn btn-primary btn-lg" href="https://wa.me/923302051914?text=I%20want%20to%20apply%20for%20the%20APEX%20Community%20Card" target="_blank" rel="noopener">Apply for the Card</a>
      <a class="btn btn-outline-ivory btn-lg" href="#benefits">Member Benefits</a>
    </div>
  </div>
</section>

<section class="section" id="benefits">
  <div class="container">
    <div class="reveal" style="max-width:720px;margin-bottom:28px">
      <p class="eyebrow dark">MEMBER BENEFITS</p>
      <h2 class="disp">What you get as a member.</h2>
    </div>
    <div class="reveal" style="overflow-x:auto">
      <table class="tbl" style="min-width:620px">
        <tbody>
          <tr><td style="font-weight:700;width:220px">Events by interest</td><td>Take part in APEX events matched to your interests and our needs.</td></tr>
          <tr><td style="font-weight:700">Networking events</td><td>Meet students, institutions and industry professionals.</td></tr>
          <tr><td style="font-weight:700">Free training</td><td>Skills training arranged by APEX.</td></tr>
          <tr><td style="font-weight:700">Event certificates</td><td>A certificate for every event you serve.</td></tr>
          <tr><td style="font-weight:700">Experience certificate</td><td>Awarded on your performance.</td></tr>
          <tr><td style="font-weight:700">Member discounts</td><td>At partner institutions and brands.</td></tr>
          <tr><td style="font-weight:700">Priority access</td><td>Early registration and member rates.</td></tr>
          <tr><td style="font-weight:700">Career support</td><td>Counselling and references for top members.</td></tr>
        </tbody>
      </table>
    </div>
  </div>
</section>

<section class="section section-panel" style="background:#fff">
  <div class="container">
    <div class="reveal" style="max-width:720px;margin-bottom:28px">
      <p class="eyebrow dark">HOW TO JOIN</p>
      <h2 class="disp">Three steps to your card.</h2>
    </div>
    <div class="steps reveal">
      <div class="step"><div class="n">01</div><div><h3>Message APEX</h3><p>WhatsApp us on 0330 2051914 or 0325 2804916, or fill in the online form.</p></div></div>
      <div class="step"><div class="n">02</div><div><h3>Tell us about you</h3><p>Share your institution and the interests you'd like to be matched to.</p></div></div>
      <div class="step"><div class="n">03</div><div><h3>Receive your card</h3><p>Get your card number on WhatsApp and join your first APEX event.</p></div></div>
    </div>

    <div class="reveal" style="margin-top:26px">
      <p class="text-slate" style="font-size:14.5px"><b style="color:var(--navy)">Card coordinator:</b> Farwa Aslam, Community Card Coordinator</p>
    </div>
  </div>
</section>

<section class="section">
  <div class="container reveal" style="max-width:860px">
    <p class="eyebrow dark">PARTNER INSTITUTIONS AND BRANDS</p>
    <h2 class="disp">Offer discounts to APEX Community Card holders.</h2>
    <p class="lead">Reach an active student community across Karachi. Institutions and brands can join the APEX partner network and share exclusive discounts and offers with card holders throughout the year.</p>
    <div class="hero-actions" style="margin-top:14px">
      <a class="btn btn-primary" href="partner.php">Become a Card Partner</a>
      <a class="btn btn-ghost" href="contact.php?subject=Community%20Card%20partner%20enquiry">Partner Enquiries</a>
    </div>
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="cta-band reveal">
      <div>
        <h2 class="disp">Ready to join?</h2>
        <p>Message us and your card is on its way.</p>
      </div>
      <div style="display:flex;gap:10px;flex-wrap:wrap">
        <a class="btn btn-primary" href="https://wa.me/923302051914?text=I%20want%20to%20apply%20for%20the%20APEX%20Community%20Card" target="_blank" rel="noopener">WhatsApp 0330 2051914</a>
        <a class="btn btn-outline-ivory" href="contact.php">Online Enquiry</a>
      </div>
    </div>
  </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
