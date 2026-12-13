<?php
require_once __DIR__ . '/config/app.php';
freeze_if_minimal();

$pageTitle = 'Our Services | Sports Leagues, Academic Competitions & Event Management | APEX';
$pageDescription = 'Five ways APEX gets people playing: sports leagues, academic competitions, student resources, corporate events and full event management in Karachi.';
$pageSlug = 'services';

include __DIR__ . '/includes/header.php';
?>

<section class="hero">
  <div class="hero-inner reveal">
    <p class="eyebrow">OUR SERVICES</p>
    <h1 class="disp">Five ways APEX gets people playing.</h1>
    <p class="lead">Leagues, competitions, student support, corporate events and full event production — delivered to the same APEX standard across Karachi's schools, colleges, universities and companies.</p>
    <div class="hero-actions">
      <a class="btn btn-primary btn-lg" href="contact.php">Talk to Our Team</a>
      <a class="btn btn-outline-ivory btn-lg" href="event-management.php">Event Management</a>
    </div>
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="grid grid-2 reveal">

      <article class="card" style="padding:28px">
        <p class="eyebrow dark" style="margin-bottom:6px">01 · SPORTS LEAGUES</p>
        <h3 style="font-size:22px;margin:0 0 8px">Sports Leagues</h3>
        <p class="text-slate" style="margin:0 0 14px">Leagues and tournaments in over 25 sports, with boys', girls' and mixed categories.</p>
        <p class="text-slate" style="margin:0 0 14px;font-size:14px"><i>For schools, colleges and universities.</i></p>
        <a class="btn btn-primary" href="leagues.php" style="align-self:flex-start">See all sports</a>
      </article>

      <article class="card" style="padding:28px">
        <p class="eyebrow dark" style="margin-bottom:6px">02 · ACADEMIC COMPETITIONS</p>
        <h3 style="font-size:22px;margin:0 0 8px">Academic Competitions</h3>
        <p class="text-slate" style="margin:0 0 14px">Over 25 competitions across STEM, quizzes, debate, business and the arts.</p>
        <p class="text-slate" style="margin:0 0 14px;font-size:14px"><i>For schools, colleges and universities.</i></p>
        <a class="btn btn-primary" href="competitions.php" style="align-self:flex-start">See all competitions</a>
      </article>

      <article class="card" style="padding:28px">
        <p class="eyebrow dark" style="margin-bottom:6px">03 · STUDENT RESOURCES</p>
        <h3 style="font-size:22px;margin:0 0 8px">Student Resources</h3>
        <p class="text-slate" style="margin:0 0 14px">Trainers, tutors, career counselling, guest speakers, industry visits and career fairs.</p>
        <p class="text-slate" style="margin:0 0 14px;font-size:14px"><i>For students and institutions.</i></p>
        <a class="btn btn-ghost" href="community-card.php" style="align-self:flex-start">APEX Community Card</a>
      </article>

      <article class="card" style="padding:28px">
        <p class="eyebrow dark" style="margin-bottom:6px">04 · CORPORATE EVENTS</p>
        <h3 style="font-size:22px;margin:0 0 8px">Corporate Events</h3>
        <p class="text-slate" style="margin:0 0 14px">Inter-company leagues, team-building days and sports events that keep professionals active.</p>
        <p class="text-slate" style="margin:0 0 14px;font-size:14px"><i>For companies and HR teams.</i></p>
        <a class="btn btn-ghost" href="partner.php" style="align-self:flex-start">Work with APEX</a>
      </article>

      <article class="card" style="padding:28px;grid-column:1 / -1">
        <p class="eyebrow dark" style="margin-bottom:6px">05 · EVENT MANAGEMENT</p>
        <h3 style="font-size:22px;margin:0 0 8px">Event Management</h3>
        <p class="text-slate" style="margin:0 0 14px">Ceremonies, seminars, exhibitions, open houses and corporate events, delivered start to finish.</p>
        <p class="text-slate" style="margin:0 0 14px;font-size:14px"><i>For institutions, corporations and sponsors.</i></p>
        <a class="btn btn-primary" href="event-management.php" style="align-self:flex-start">Explore event management</a>
      </article>

    </div>
  </div>
</section>

<section class="section section-panel" style="background:#fff">
  <div class="container">
    <div class="reveal" style="max-width:720px;margin-bottom:28px">
      <p class="eyebrow dark">HOW WE WORK</p>
      <h2 class="disp">From first brief to final photo.</h2>
      <p class="lead">A five-step process we follow for every league, competition and managed event.</p>
    </div>
    <div class="reveal" style="overflow-x:auto">
      <table class="tbl" style="min-width:560px">
        <thead><tr><th>Step</th><th>What happens</th></tr></thead>
        <tbody>
          <tr><td><b>1. Brief</b></td><td>Goals, audience, format, dates and budget.</td></tr>
          <tr><td><b>2. Plan</b></td><td>Venues, rules, fixtures, officials and safety.</td></tr>
          <tr><td><b>3. Register</b></td><td>Online sign-up, teams and sponsor branding.</td></tr>
          <tr><td><b>4. Deliver</b></td><td>On-site team, live results, first aid and trophies.</td></tr>
          <tr><td><b>5. Report</b></td><td>Results, photos and figures shared after the event.</td></tr>
        </tbody>
      </table>
    </div>
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="cta-band reveal">
      <div>
        <p class="eyebrow">LET'S PLAY</p>
        <h2 class="disp">Bring an APEX league, competition or event to your campus or company.</h2>
        <p>WhatsApp 0330 2051914 · 0325 2804916 · <a href="mailto:<?= e(setting('contact_email','info@apexcompetitions.org')) ?>" style="color:var(--yellow-accent)"><?= e(setting('contact_email','info@apexcompetitions.org')) ?></a></p>
      </div>
      <div style="display:flex;gap:10px;flex-wrap:wrap">
        <a class="btn btn-primary" href="contact.php">Talk to Our Team</a>
        <a class="btn btn-outline-ivory" href="partner.php">Partner With Us</a>
      </div>
    </div>
  </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
