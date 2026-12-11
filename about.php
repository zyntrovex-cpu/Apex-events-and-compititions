<?php
require_once __DIR__ . '/config/app.php';

$pageTitle = 'About APEX | Building Pakistan\'s Sports Culture';
$pageDescription = 'APEX Events & Competitions is a Karachi-based organiser of sports leagues, academic competitions and student development programmes, founded in 2026.';
$pageSlug = 'about';

include __DIR__ . '/includes/header.php';
?>

<section class="hero">
  <div class="hero-inner reveal">
    <p class="eyebrow">ABOUT APEX</p>
    <h1 class="disp">Building Pakistan's sports culture, one competition at a time.</h1>
    <p class="lead">APEX Events &amp; Competitions is a Karachi-based organiser of sports leagues, academic competitions and student development programmes — founded in 2026.</p>
  </div>
</section>

<!-- Who we are -->
<section class="section">
  <div class="container reveal" style="max-width:860px">
    <p class="eyebrow dark">WHO WE ARE</p>
    <h2 class="disp">A Karachi-based organiser with a national ambition.</h2>
    <p class="lead">APEX Events &amp; Competitions is a Karachi-based organiser of sports leagues, academic competitions and student development programmes. We exist to grow the sports culture of Pakistan by giving students and corporate professionals a professional stage to play, compete and shine.</p>
    <p class="lead">We run our own citywide leagues and manage events from start to finish for institutions and companies. Every APEX event has published fixtures, qualified officials, live results, certificates for every participant and trophies for the winners.</p>
  </div>
</section>

<!-- Mission + Vision -->
<section class="section section-panel" style="background:#fff">
  <div class="container">
    <div class="grid grid-2 reveal">
      <article class="card" style="padding:28px">
        <p class="eyebrow dark" style="margin-bottom:6px">OUR MISSION</p>
        <h3 style="font-size:22px;margin:0 0 10px">Make healthy competition part of everyday life.</h3>
        <p class="text-slate" style="margin:0">To make healthy competition part of everyday life in Pakistan, through well-run sports and academic events that are open to all.</p>
      </article>
      <article class="card" style="padding:28px">
        <p class="eyebrow dark" style="margin-bottom:6px">OUR VISION</p>
        <h3 style="font-size:22px;margin:0 0 10px">A Pakistan where every talent gets a stage.</h3>
        <p class="text-slate" style="margin:0">A Pakistan where every student and professional can discover their talent, stay active and compete with pride.</p>
      </article>
    </div>
  </div>
</section>

<!-- Our values -->
<section class="section">
  <div class="container">
    <div class="reveal" style="max-width:720px;margin-bottom:28px">
      <p class="eyebrow dark">OUR VALUES</p>
      <h2 class="disp">Play healthy. Compete fair. Grow together.</h2>
    </div>
    <div class="grid grid-2 reveal">
      <div class="feature">
        <h3>Health first</h3>
        <p>An active body and a sharp mind go together.</p>
      </div>
      <div class="feature">
        <h3>Fair play</h3>
        <p>Neutral venues, qualified officials and published rules.</p>
      </div>
      <div class="feature">
        <h3>Opportunity for all</h3>
        <p>Boys', girls' and mixed categories in every league.</p>
      </div>
      <div class="feature">
        <h3>Community</h3>
        <p>Sport brings campuses, companies and families together.</p>
      </div>
    </div>
  </div>
</section>

<!-- At a glance -->
<section class="section section-panel" style="background:#fff">
  <div class="container">
    <div class="reveal" style="max-width:720px;margin-bottom:28px">
      <p class="eyebrow dark">AT A GLANCE</p>
      <h2 class="disp">APEX in numbers.</h2>
    </div>
    <div class="reveal" style="overflow-x:auto">
      <table class="tbl" style="min-width:560px">
        <tbody>
          <tr><td style="font-weight:700;width:200px">Head office</td><td>Karachi, Pakistan</td></tr>
          <tr><td style="font-weight:700">Established</td><td>2026</td></tr>
          <tr><td style="font-weight:700">Registration</td><td><span style="background:#FFF2C5;padding:2px 8px;border-radius:4px;color:var(--dgold)">[SECP / NTN number]</span></td></tr>
          <tr><td style="font-weight:700">Clients</td><td>Schools, colleges, universities, institutions, corporations</td></tr>
          <tr><td style="font-weight:700">Flagship leagues</td><td>Indoor Cricket · Indoor Futsal · Table Tennis · Padel</td></tr>
        </tbody>
      </table>
    </div>
  </div>
</section>

<!-- Our standards -->
<section class="section">
  <div class="container reveal" style="max-width:860px">
    <p class="eyebrow dark">OUR STANDARDS</p>
    <h2 class="disp">What you can expect from every APEX event.</h2>
    <ul style="list-style:none;padding:0;margin:14px 0 0;display:grid;gap:10px;font-size:15px;color:var(--slate)">
      <li>• Published rules and fixtures before the first match</li>
      <li>• Qualified, neutral officials and judges</li>
      <li>• Female staff for girls' events</li>
      <li>• First aid and an APEX coordinator at each venue</li>
      <li>• A certificate for every participant</li>
    </ul>
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="cta-band reveal">
      <div>
        <h2 class="disp">Work with APEX.</h2>
        <p>Bring a league or competition to your institution, or partner with us on a season.</p>
      </div>
      <div style="display:flex;gap:10px;flex-wrap:wrap">
        <a class="btn btn-primary" href="contact.php">Talk to Our Team</a>
        <a class="btn btn-outline-ivory" href="partner.php">Partner With Us</a>
      </div>
    </div>
  </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
