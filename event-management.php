<?php
require_once __DIR__ . '/config/app.php';
freeze_if_minimal();

$pageTitle = 'Event Management in Karachi | Ceremonies, Open Houses & Corporate Events | APEX';
$pageDescription = "APEX plans and runs convocations, award ceremonies, seminars, exhibitions, admission campaigns, open houses and corporate events from first brief to final photo.";
$pageSlug = 'event-management';

include __DIR__ . '/includes/header.php';
?>

<section class="hero">
  <div class="hero-inner reveal">
    <p class="eyebrow">EVENT MANAGEMENT</p>
    <h1 class="disp">Your event, fully managed.</h1>
    <p class="lead">Beyond competitions, APEX plans and runs the occasions that shape an institution's or company's year — from first brief to final photo.</p>
    <p class="text-slate" style="color:var(--mist);font-size:14px;margin-top:10px"><b>For:</b> Schools · Colleges · Universities · Corporate</p>
    <div class="hero-actions">
      <a class="btn btn-primary btn-lg" href="contact.php?subject=Plan%20My%20Event">Plan My Event</a>
      <a class="btn btn-outline-ivory btn-lg" href="services.php">All Services</a>
    </div>
  </div>
</section>

<!-- Five categories -->
<section class="section">
  <div class="container">
    <div class="grid grid-2 reveal">

      <article class="card" style="padding:28px">
        <h3 style="font-size:20px;color:var(--orange-dark);margin:0 0 12px">Ceremonies and celebrations</h3>
        <ul style="list-style:none;padding:0;margin:0;display:grid;gap:8px;font-size:14.5px;color:var(--slate)">
          <li>• Welcome and orientation ceremonies</li>
          <li>• Farewell parties</li>
          <li>• Prize and certificate distribution</li>
          <li>• Convocations</li>
          <li>• Award ceremonies</li>
          <li>• Independence Day celebrations</li>
          <li>• Teachers' Day and appreciation events</li>
          <li>• Employee appreciation days</li>
          <li>• Annual and departmental dinners</li>
        </ul>
      </article>

      <article class="card" style="padding:28px">
        <h3 style="font-size:20px;color:var(--orange-dark);margin:0 0 12px">Exhibitions and showcases</h3>
        <ul style="list-style:none;padding:0;margin:0;display:grid;gap:8px;font-size:14.5px;color:var(--slate)">
          <li>• Science exhibitions</li>
          <li>• Art exhibitions</li>
          <li>• Book fairs</li>
          <li>• Student talent shows</li>
        </ul>

        <h3 style="font-size:20px;color:var(--orange-dark);margin:22px 0 12px">Learning and careers</h3>
        <ul style="list-style:none;padding:0;margin:0;display:grid;gap:8px;font-size:14.5px;color:var(--slate)">
          <li>• Seminars and workshops</li>
          <li>• Guest and motivational speakers</li>
          <li>• Panel discussions</li>
          <li>• Career guidance and counselling</li>
          <li>• Job fairs</li>
          <li>• Research presentations</li>
          <li>• Corporate training sessions</li>
        </ul>
      </article>

      <article class="card" style="padding:28px">
        <h3 style="font-size:20px;color:var(--orange-dark);margin:0 0 12px">Networking and corporate</h3>
        <ul style="list-style:none;padding:0;margin:0;display:grid;gap:8px;font-size:14.5px;color:var(--slate)">
          <li>• Alumni meetups</li>
          <li>• Networking sessions</li>
          <li>• Team-building days</li>
          <li>• Product presentations and launches</li>
          <li>• Press conferences</li>
          <li>• Business meetings</li>
        </ul>
      </article>

      <article class="card" style="padding:28px">
        <h3 style="font-size:20px;color:var(--orange-dark);margin:0 0 12px">Admission campaigns and open houses</h3>
        <ul style="list-style:none;padding:0;margin:0;display:grid;gap:8px;font-size:14.5px;color:var(--slate)">
          <li>• Open house planning and management</li>
          <li>• Admission fairs</li>
          <li>• Open house activity zones</li>
          <li>• Campus outreach and school visits</li>
          <li>• Mini competitions and sports trials</li>
          <li>• Scholarship and entry test days</li>
        </ul>
        <p class="text-slate" style="margin:14px 0 0;font-size:13.5px;font-style:italic"><a href="community-card.php">Linked to the APEX Community Card.</a></p>
      </article>

    </div>
  </div>
</section>

<!-- Every managed event includes -->
<section class="section section-panel" style="background:#fff">
  <div class="container">
    <div class="reveal" style="max-width:720px;margin-bottom:28px">
      <p class="eyebrow dark">EVERY MANAGED EVENT INCLUDES</p>
      <h2 class="disp">A single, accountable team for the day.</h2>
    </div>
    <div class="reveal" style="overflow-x:auto">
      <table class="tbl" style="min-width:620px">
        <tbody>
          <tr><td style="font-weight:700;width:220px">Event manager</td><td>Planning, client contact and supervision</td></tr>
          <tr><td style="font-weight:700">On-site coordinators</td><td>Schedule, vendors, venue and guests</td></tr>
          <tr><td style="font-weight:700">Sound and screens</td><td>Microphones, speakers, projector or LED</td></tr>
          <tr><td style="font-weight:700">Registration desk</td><td>Guest check-in and backstage support</td></tr>
          <tr><td style="font-weight:700">Branding and print</td><td>Backdrop, banners, signage and certificates</td></tr>
          <tr><td style="font-weight:700">Photo and video</td><td>Coverage on request</td></tr>
        </tbody>
      </table>
    </div>
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="cta-band reveal">
      <div>
        <h2 class="disp">Have a date in mind?</h2>
        <p>Share your brief and we'll come back with a plan, timeline and quote.</p>
      </div>
      <div style="display:flex;gap:10px;flex-wrap:wrap">
        <a class="btn btn-primary" href="contact.php?subject=Plan%20My%20Event">Plan My Event</a>
        <a class="btn btn-outline-ivory" href="partner.php">Partner With Us</a>
      </div>
    </div>
  </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
