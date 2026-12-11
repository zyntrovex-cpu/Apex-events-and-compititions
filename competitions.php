<?php
require_once __DIR__ . '/config/app.php';

$pageTitle = 'Sports & Academic Competitions in Karachi | APEX';
$pageDescription = 'More than 50 sports and academic competitions, from cricket, futsal and padel to Math Olympiad, robotics, debate and AI hackathons, run as leagues, tournaments or one-day championships.';
$pageSlug = 'competitions';

include __DIR__ . '/includes/header.php';
?>

<section class="hero">
  <div class="hero-inner reveal">
    <p class="eyebrow">COMPETITIONS</p>
    <h1 class="disp">A competition for every talent.</h1>
    <p class="lead">More than 50 sports and academic competitions, run as leagues, tournaments or one-day championships for schools, colleges, universities and companies.</p>
    <div class="hero-actions">
      <a class="btn btn-primary btn-lg" href="table-tennis-league.php#register">Register for the TT League</a>
      <a class="btn btn-outline-ivory btn-lg" href="https://wa.me/923302051914" target="_blank" rel="noopener">WhatsApp 0330 2051914</a>
    </div>
  </div>
</section>

<!-- Sports table -->
<section class="section">
  <div class="container">
    <div class="reveal" style="max-width:720px;margin-bottom:28px">
      <p class="eyebrow dark">SPORTS</p>
      <h2 class="disp">25+ sports for boys, girls and mixed teams.</h2>
    </div>
    <div class="reveal" style="overflow-x:auto">
      <table class="tbl" style="min-width:680px">
        <thead><tr><th style="width:220px">Category</th><th>Competitions</th></tr></thead>
        <tbody>
          <tr><td><b>Team sports</b></td><td>Cricket, Futsal, Basketball, Volleyball, Hockey, Throwball, Netball</td></tr>
          <tr><td><b>Racket sports</b></td><td>Table Tennis, Padel, Badminton, Tennis, Squash, Pickleball</td></tr>
          <tr><td><b>Athletics &amp; fitness</b></td><td>Track &amp; field, Relay races, Fun run, Swimming gala, Tug of war, Powerlifting</td></tr>
          <tr><td><b>Martial arts</b></td><td>Karate, Taekwondo, Judo, Boxing, Wrestling</td></tr>
          <tr><td><b>Mind sports &amp; e-sports</b></td><td>Chess, Scrabble, Snooker, E-sports, Mobile Gaming</td></tr>
        </tbody>
      </table>
    </div>
  </div>
</section>

<!-- Academic table -->
<section class="section section-panel" style="background:#fff">
  <div class="container">
    <div class="reveal" style="max-width:720px;margin-bottom:28px">
      <p class="eyebrow dark">ACADEMIC</p>
      <h2 class="disp">25+ academic contests across STEM, quizzes, debate, business and the arts.</h2>
    </div>
    <div class="reveal" style="overflow-x:auto">
      <table class="tbl" style="min-width:680px">
        <thead><tr><th style="width:220px">Category</th><th>Competitions</th></tr></thead>
        <tbody>
          <tr><td><b>Math &amp; logic</b></td><td>Math Olympiad, IQ Challenge, Puzzle &amp; Sudoku, Memory Championship</td></tr>
          <tr><td><b>Science &amp; technology</b></td><td>Science Olympiad, Science Fair, Robotics Challenge, Hackathon, Coding Contest, Cybersecurity CTF</td></tr>
          <tr><td><b>Artificial intelligence</b></td><td>AI Hackathon, AI Innovation Challenge, Prompt Engineering</td></tr>
          <tr><td><b>Quiz &amp; language</b></td><td>General Knowledge Quiz, Spelling Bee, Geography Bee, History Bee, Urdu &amp; English Contests</td></tr>
          <tr><td><b>Speech &amp; debate</b></td><td>Parliamentary Debate, Model UN, Mock Trial, Public Speaking</td></tr>
          <tr><td><b>Business &amp; finance</b></td><td>Trading League, Finance Guru, Business Case Challenge, Startup Pitch</td></tr>
          <tr><td><b>Creative</b></td><td>Essay &amp; Short Story, Poetry, Art, Music, Design Challenge</td></tr>
        </tbody>
      </table>
    </div>
  </div>
</section>

<!-- Don't see yours -->
<section class="section">
  <div class="container reveal" style="max-width:860px">
    <p class="eyebrow dark">DON'T SEE YOURS?</p>
    <h2 class="disp">We design custom competitions.</h2>
    <p class="lead">Built around your institution's or company's goals — from a one-day inter-department challenge to a full season of fixtures.</p>
    <div class="hero-actions" style="margin-top:14px">
      <a class="btn btn-primary" href="https://wa.me/923302051914?text=Hi%20APEX%2C%20I%27d%20like%20to%20discuss%20a%20custom%20competition" target="_blank" rel="noopener">WhatsApp 0330 2051914</a>
      <a class="btn btn-navy" href="contact.php">Send an Enquiry</a>
    </div>
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="cta-band reveal">
      <div>
        <p class="eyebrow">UPCOMING</p>
        <h2 class="disp">All Karachi Table Tennis League 2026</h2>
        <p>Sunday 19 December 2026 · Al-Kawthar University · Free for institute-referred students.</p>
      </div>
      <div style="display:flex;gap:10px;flex-wrap:wrap">
        <a class="btn btn-primary" href="table-tennis-league.php#register">Register Now</a>
        <a class="btn btn-outline-ivory" href="table-tennis-league.php">League Details</a>
      </div>
    </div>
  </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
