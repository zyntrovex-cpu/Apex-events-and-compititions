<?php
require_once __DIR__ . '/config/app.php';

$pageTitle = 'APEX Leagues & Events | Upcoming and Past Events in Karachi';
$pageDescription = "See APEX's flagship leagues: Indoor Cricket, Indoor Futsal, Table Tennis and Padel. Register for the All Karachi Table Tennis League on 19 December 2026.";
$pageSlug = 'leagues';

include __DIR__ . '/includes/header.php';
?>

<section class="hero">
  <div class="hero-inner reveal">
    <p class="eyebrow">EVENTS &amp; LEAGUES</p>
    <h1 class="disp">Four flagship leagues.</h1>
    <p class="lead">Indoor Cricket · Indoor Futsal · Table Tennis · Padel — citywide leagues built for Karachi's students, with published fixtures, qualified officials and trophies for the winners.</p>
    <div class="hero-actions">
      <a class="btn btn-primary btn-lg" href="table-tennis-league.php#register">Register Your Team</a>
      <a class="btn btn-outline-ivory btn-lg" href="competitions.php">See the Upcoming League</a>
    </div>
  </div>
</section>

<!-- Upcoming highlight -->
<section class="section">
  <div class="container">
    <div class="reveal" style="max-width:720px;margin-bottom:28px">
      <p class="eyebrow dark">UPCOMING</p>
      <h2 class="disp">All Karachi Table Tennis League 2026</h2>
    </div>
    <div class="reveal">
      <article class="card" style="padding:28px">
        <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(200px,1fr));gap:12px;font-size:14.5px;color:var(--slate)">
          <div><b style="color:var(--navy)">Date:</b><br>19 December 2026</div>
          <div><b style="color:var(--navy)">Who:</b><br>University and college players</div>
          <div><b style="color:var(--navy)">Categories:</b><br>10 (Team · Singles · Mixed Doubles)</div>
          <div><b style="color:var(--navy)">Spectators:</b><br>Free entry</div>
          <div><b style="color:var(--navy)">Venue:</b><br>Al-Kawthar University, Gulshan-e-Iqbal</div>
        </div>
        <div style="margin-top:18px;display:flex;gap:10px;flex-wrap:wrap">
          <a class="btn btn-primary" href="table-tennis-league.php#register">Register Your Team</a>
          <a class="btn btn-ghost" href="table-tennis-league.php">View League Details</a>
        </div>
      </article>
    </div>
  </div>
</section>

<!-- Coming next -->
<section class="section section-panel" style="background:#fff">
  <div class="container">
    <div class="reveal" style="max-width:720px;margin-bottom:28px">
      <p class="eyebrow dark">COMING NEXT</p>
      <h2 class="disp">Padel. Indoor Futsal. And many more.</h2>
      <p class="lead">Follow APEX on social media or join the Community Card list to hear about new leagues first.</p>
    </div>
    <div class="grid grid-3 reveal">
      <div class="feature">
        <h3>Padel League</h3>
        <p>A new citywide padel league for Karachi's players — dates announced soon.</p>
      </div>
      <div class="feature">
        <h3>Indoor Futsal League</h3>
        <p>Fast-paced 5-a-side indoor futsal for university and college teams.</p>
      </div>
      <div class="feature">
        <h3>And many more</h3>
        <p>Over 25 sports in the pipeline. <a href="community-card.php">Join the Community Card list</a> to hear first.</p>
      </div>
    </div>
  </div>
</section>

<!-- Past: Cricket League -->
<section class="section">
  <div class="container reveal" style="max-width:860px">
    <p class="eyebrow dark">PAST EVENTS</p>
    <h2 class="disp">APEX Cricket League · January 2026</h2>
    <p class="lead"><b>Kaptan Sports Club, Karachi.</b> APEX's first league brought university teams together for a professionally run cricket competition with published fixtures, neutral officials and trophies for the winners.</p>
    <p class="text-slate" style="margin-top:14px"><b style="color:var(--navy)">Universities that took part:</b> IoBM · Salim Habib University · Usman Institute · SZABIST Gharo · ILMA University · Bahria University</p>
  </div>
</section>

<!-- Flagship league cards -->
<section class="section section-panel" style="background:#fff">
  <div class="container">
    <div class="reveal" style="max-width:720px;margin-bottom:28px">
      <p class="eyebrow dark">FLAGSHIP LEAGUES</p>
      <h2 class="disp">Season status</h2>
    </div>
    <div class="reveal" style="overflow-x:auto">
      <table class="tbl" style="min-width:560px">
        <thead><tr><th>League</th><th>Status</th></tr></thead>
        <tbody>
          <tr><td><b>Indoor Cricket League</b></td><td>Held January 2026 · next season coming soon</td></tr>
          <tr><td><b>Table Tennis League</b></td><td>19 December 2026 · <a href="table-tennis-league.php#register">Register now</a></td></tr>
          <tr><td><b>Indoor Futsal League</b></td><td>Coming next</td></tr>
          <tr><td><b>Padel League</b></td><td>Coming next</td></tr>
        </tbody>
      </table>
    </div>
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="cta-band reveal">
      <div>
        <h2 class="disp">Host a league on your campus.</h2>
        <p>Universities, colleges, companies and clubs — contact APEX to bring a league to your venue.</p>
      </div>
      <div style="display:flex;gap:10px;flex-wrap:wrap">
        <a class="btn btn-primary" href="contact.php?subject=Host%20a%20league">Talk to Our Team</a>
        <a class="btn btn-outline-ivory" href="partner.php">Partner With Us</a>
      </div>
    </div>
  </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
