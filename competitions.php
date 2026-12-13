<?php
require_once __DIR__ . '/config/app.php';

$pageTitle = 'Competition · All Karachi Table Tennis League 2026 | APEX';
$pageDescription = "Karachi's college and university table tennis league. Sunday 20 Dec 2026, 12–5 PM at Al-Kawthar University. Free entry. Register now.";
$pageSlug = 'league';

// Where the registration form PDF should live. Admins upload via Media Library
// or drop into uploads/forms/ via FTP.
$regFormPath = 'uploads/forms/apex-tt-league-registration-form.pdf';
$regFormExists = is_file(APP_ROOT . '/' . $regFormPath);

include __DIR__ . '/includes/header.php';
?>

<!-- League page HERO -->
<section class="hero">
  <div class="hero-inner reveal">
    <p class="eyebrow">APEX SPORTS · INAUGURAL SEASON · KARACHI</p>
    <h1 class="disp">All Karachi Table Tennis League 2026</h1>
    <p class="hero-dates"><b>Sunday 20 December 2026</b> · 12 PM – 5 PM · Al-Kawthar University, Gulshan-e-Iqbal</p>
    <p class="lead">Karachi's first city-wide table tennis league for college and university students, organised by APEX Events &amp; Competitions and hosted by venue partner Al-Kawthar University. One day of straight knockout matches across five categories, played to official PTTF and ITTF rules with neutral umpires. Entry is free this season for students referred by their institute.</p>
    <div class="hero-actions">
      <a class="btn btn-primary btn-lg" href="#register">Register Now</a>
      <a class="btn btn-outline-ivory btn-lg" href="#format">View Categories</a>
    </div>
  </div>
</section>

<!-- At a glance strip -->
<section class="section-sm" style="background:var(--panel);color:var(--ivory)">
  <div class="container">
    <ul style="list-style:none;padding:0;margin:0;display:grid;grid-template-columns:repeat(auto-fit,minmax(240px,1fr));gap:14px;font-size:14.5px">
      <li><b style="color:var(--orange)">Sunday 20 Dec 2026</b> — 12 PM – 5 PM · One-day league</li>
      <li><b style="color:var(--orange)">5 categories</b> — Men's/Boys' &amp; Women's/Girls' Team and Singles, plus Mixed Doubles</li>
      <li><b style="color:var(--orange)">Straight knockout</b> — Win and advance, lose and you're out · Best of three games</li>
      <li><b style="color:var(--orange)">Al-Kawthar University</b> — Gulshan-e-Iqbal, Karachi · Free entry</li>
    </ul>
  </div>
</section>

<!-- About the League -->
<section class="section">
  <div class="container">
    <div class="reveal" style="max-width:720px;margin-bottom:28px">
      <p class="eyebrow dark">ABOUT THE LEAGUE</p>
      <h2 class="disp">One stage for Karachi's college and university players.</h2>
      <p class="lead">The All Karachi Table Tennis League is Karachi's first city-wide table tennis league for college and university students. It is organised by APEX Events &amp; Competitions and hosted by our venue partner, Al-Kawthar University.</p>
      <p class="lead">Karachi's campuses are full of talented players who rarely get a real stage. The league gives them one: a single day of straight knockout matches across five categories, played to official rules with neutral umpires, ending in an award ceremony where one player or team in each category is crowned Apex All Karachi Champion.</p>
    </div>
    <div class="grid grid-2 reveal">
      <article class="card" style="padding:28px">
        <h3 style="font-size:22px;margin:0 0 8px">Organiser</h3>
        <p class="text-slate" style="margin:0 0 14px">APEX Events &amp; Competitions designs, runs and judges competitions across Karachi — creating experiences, managing competitions, celebrating excellence.</p>
        <div style="display:grid;gap:6px;font-size:14px;color:var(--slate)">
          <div><b style="color:var(--navy)">Lead:</b> Muhammad Shahid, CEO</div>
          <div><b style="color:var(--navy)">WhatsApp:</b> 0330 2051914 · 0325 2804916</div>
          <div><b style="color:var(--navy)">Website:</b> apexcompetitions.org/table-tennis-league</div>
        </div>
      </article>
      <article class="card" style="padding:28px">
        <h3 style="font-size:22px;margin:0 0 8px">Venue partner</h3>
        <p class="text-slate" style="margin:0 0 14px">Al-Kawthar University is hosting the league on campus for the inaugural season — providing the hall, tables, officials' area and award stage for the day.</p>
        <div style="display:grid;gap:6px;font-size:14px;color:var(--slate)">
          <div><b style="color:var(--navy)">Campus:</b> Al-Kawthar University</div>
          <div><b style="color:var(--navy)">Address:</b> Street 9, Block 7, Main University Road, Gulshan-e-Iqbal, Karachi</div>
          <div><b style="color:var(--navy)">Spectators:</b> Supporters are welcome — entry is free for everyone on event day</div>
        </div>
      </article>
    </div>
  </div>
</section>

<!-- Five ways to compete -->
<section class="section section-panel" style="background:#fff" id="format">
  <div class="container">
    <div class="reveal" style="max-width:720px;margin-bottom:28px">
      <p class="eyebrow dark">CATEGORIES AND FORMAT</p>
      <h2 class="disp">Five Ways to Compete</h2>
      <p class="lead">Every category is played as a straight knockout: win and you move on, lose and you are out. Enter one category or several, as long as your matches don't clash.</p>
    </div>
    <div class="grid grid-3 reveal">
      <div class="feature">
        <h3>Men's / Boys' Team</h3>
        <p>Teams of 2 players from the same institution. Straight knockout — win and advance, lose and you're out.</p>
      </div>
      <div class="feature">
        <h3>Women's / Girls' Team</h3>
        <p>A separate team championship for women and girls, with its own trophy, medals and Apex All Karachi Champion title.</p>
      </div>
      <div class="feature">
        <h3>Men's / Boys' Singles</h3>
        <p>Individual players compete for the Men's/Boys' Singles title and a place on the podium.</p>
      </div>
      <div class="feature">
        <h3>Women's / Girls' Singles</h3>
        <p>A separate women's and girls' draw with its own title and own podium.</p>
      </div>
      <div class="feature">
        <h3>Mixed Doubles</h3>
        <p>One man and one woman (or one boy and one girl) from the same institution play as a pair.</p>
      </div>
      <div class="feature">
        <h3>Official Match Play</h3>
        <p>Matches follow the official Laws of Table Tennis (PTTF and ITTF). Neutral umpires officiate every match.</p>
      </div>
    </div>
  </div>
</section>

<!-- How it runs -->
<section class="section">
  <div class="container">
    <div class="reveal" style="max-width:720px;margin-bottom:28px">
      <p class="eyebrow dark">HOW IT RUNS</p>
      <h2 class="disp">One Day, One Venue, One Champion per Category</h2>
    </div>
    <div class="steps reveal">
      <div class="step"><div class="n">01</div><div><h3>Register</h3><p>Fill in the registration form online or on WhatsApp. Choose your category or categories, and add partner or team member names where needed.</p></div></div>
      <div class="step"><div class="n">02</div><div><h3>Get referred</h3><p>Ask your college or university sports department to confirm your referral — this entitles you to free entry.</p></div></div>
      <div class="step"><div class="n">03</div><div><h3>Confirmation &amp; fixtures</h3><p>Receive your confirmation and the knockout draw with your match times on WhatsApp before event day.</p></div></div>
      <div class="step"><div class="n">04</div><div><h3>Check in · Sun 20 Dec, before 12 PM</h3><p>Arrive at Al-Kawthar University and check in with the APEX team. Doors open from 11:30.</p></div></div>
      <div class="step"><div class="n">05</div><div><h3>Compete &amp; collect</h3><p>Knockout rounds from 12 PM, quarter-finals, semi-finals and finals through the afternoon, award ceremony by 5 PM with trophies, medals, certificates and winners' photos.</p></div></div>
    </div>

    <div class="reveal" style="margin-top:26px">
      <p class="eyebrow dark">MATCH RULES AT A GLANCE</p>
      <p class="lead">Straight knockout · Best of three games per match (first to win 2 games wins the match) · Official Laws of Table Tennis (PTTF &amp; ITTF) · Neutral umpires · APEX provides tables, rackets and balls (bring your own racket if you prefer).</p>
    </div>
  </div>
</section>

<!-- Event day schedule -->
<section class="section section-panel" style="background:#fff">
  <div class="container">
    <div class="reveal" style="max-width:720px;margin-bottom:28px">
      <p class="eyebrow dark">EVENT DAY SCHEDULE</p>
      <h2 class="disp">Sunday 20 December 2026</h2>
      <p class="lead">Matches are played across the afternoon at Al-Kawthar University. Exact match times for every tie are shared with registered players along with the draw.</p>
    </div>
    <div class="reveal" style="overflow-x:auto">
      <table class="tbl" style="min-width:600px">
        <thead><tr><th>Time</th><th>What happens</th></tr></thead>
        <tbody>
          <tr><td><b>Before 12 PM</b></td><td>Player check-in at Al-Kawthar University · doors open from 11:30</td></tr>
          <tr><td><b>12 PM</b></td><td>First serve · knockout rounds begin in all five categories</td></tr>
          <tr><td><b>Through the afternoon</b></td><td>Quarter-finals, semi-finals and finals</td></tr>
          <tr><td><b>By 5 PM</b></td><td>Award ceremony: trophies, medals, certificates and winners' photos</td></tr>
        </tbody>
      </table>
    </div>
    <p class="text-slate" style="margin-top:14px">Exact match times are shared with registered players along with the draw.</p>
  </div>
</section>

<!-- Venue -->
<section class="section">
  <div class="container reveal" style="max-width:860px">
    <p class="eyebrow dark">VENUE</p>
    <h2 class="disp">Al-Kawthar University, Gulshan-e-Iqbal</h2>
    <p class="lead">The entire league is hosted on campus at Al-Kawthar University — our venue partner for the inaugural season. Supporters are welcome: friends, family and classmates can watch every match free of charge.</p>
    <div class="grid grid-2 reveal" style="margin-top:14px">
      <div class="feature">
        <h3>Getting there</h3>
        <p>Street 9, Block 7, Main University Road, Gulshan-e-Iqbal, Karachi. Easy access from across the city; parking is available on campus.</p>
      </div>
      <div class="feature">
        <h3>On the day</h3>
        <p>Players: check in with APEX staff before 12 PM to confirm your entry and receive your first match time. Supporters: entry is free; please follow university security instructions on arrival.</p>
      </div>
    </div>
  </div>
</section>

<!-- Eligibility -->
<section class="section section-panel" style="background:#fff">
  <div class="container">
    <div class="reveal" style="max-width:720px;margin-bottom:28px">
      <p class="eyebrow dark">ELIGIBILITY</p>
      <h2 class="disp">Who Can Play</h2>
      <p class="lead">Open to students currently enrolled at a college or university in Karachi. Every player's details are confirmed at check-in against their student ID.</p>
    </div>
    <div class="grid grid-3 reveal">
      <article class="card" style="padding:24px">
        <h3 style="font-size:18px;color:var(--orange-dark);margin:0 0 10px">College and university players</h3>
        <ul style="list-style:none;padding:0;margin:0;display:grid;gap:8px;font-size:14.5px;color:var(--slate)">
          <li>• Currently enrolled at a college or university in Karachi</li>
          <li>• Valid student ID card (bring it on event day)</li>
          <li>• College players: also carry a CNIC or B-Form</li>
        </ul>
      </article>
      <article class="card" style="padding:24px">
        <h3 style="font-size:18px;color:var(--orange-dark);margin:0 0 10px">Team and partner rules</h3>
        <ul style="list-style:none;padding:0;margin:0;display:grid;gap:8px;font-size:14.5px;color:var(--slate)">
          <li>• <b>Team:</b> 2 players from the same institution</li>
          <li>• <b>Singles:</b> 1 player</li>
          <li>• <b>Mixed Doubles:</b> 2 players — one man/boy and one woman/girl, both from the same institution</li>
          <li>• A player represents only one institution for this league</li>
        </ul>
      </article>
      <article class="card" style="padding:24px">
        <h3 style="font-size:18px;color:var(--orange-dark);margin:0 0 10px">Kit and equipment</h3>
        <ul style="list-style:none;padding:0;margin:0;display:grid;gap:8px;font-size:14.5px;color:var(--slate)">
          <li>• Matching kit for teams and mixed doubles pairs (same shirt and shorts colours)</li>
          <li>• Non-marking sports shoes</li>
          <li>• APEX provides tables, rackets, balls and neutral umpires</li>
          <li>• Players are welcome to bring their own rackets</li>
        </ul>
      </article>
    </div>
  </div>
</section>

<!-- Entry fee -->
<section class="section">
  <div class="container">
    <div class="reveal" style="max-width:720px;margin-bottom:28px">
      <p class="eyebrow dark">ENTRY FEE</p>
      <h2 class="disp">Free this Season</h2>
      <p class="lead">Entry is free this season for students referred by their institute. The regular fees are waived — no payment is needed when your referral is confirmed by the teacher-in-charge's signature and the institution stamp on your form.</p>
    </div>
    <div class="reveal" style="overflow-x:auto">
      <table class="tbl" style="min-width:420px">
        <thead><tr><th>Event</th><th>Regular fee</th><th>This season</th></tr></thead>
        <tbody>
          <tr><td><b>Singles</b></td><td style="text-decoration:line-through;color:var(--slate)">Rs 500</td><td><b style="color:var(--orange-dark)">Free</b></td></tr>
          <tr><td><b>Doubles</b></td><td style="text-decoration:line-through;color:var(--slate)">Rs 1,000</td><td><b style="color:var(--orange-dark)">Free</b></td></tr>
          <tr><td><b>Team</b></td><td style="text-decoration:line-through;color:var(--slate)">Rs 1,000</td><td><b style="color:var(--orange-dark)">Free</b></td></tr>
        </tbody>
      </table>
    </div>
  </div>
</section>

<!-- Register Your Institution -->
<section class="section section-panel" style="background:#fff" id="register">
  <div class="container">
    <div class="reveal" style="max-width:720px;margin-bottom:12px">
      <p class="eyebrow dark">REGISTER FOR THE LEAGUE</p>
      <h2 class="disp">One form per entry</h2>
      <p class="lead">A team, a singles player or a mixed doubles pair, in any of the five categories. Places are limited, so submit as early as possible on WhatsApp or online.</p>
    </div>

    <div class="register-grid reveal">
      <div class="register-card">
        <h3>How to register</h3>
        <ol>
          <li>Open the online registration form and choose your category.</li>
          <li>Enter your institute, player name(s) and student ID / registration number(s).</li>
          <li>Pay the fee (Rs 500 singles · Rs 1,000 team / mixed doubles) by JazzCash to <b>Wajeeha Siddique</b> and upload the screenshot — or tick the partner-institute free entry.</li>
          <li>Receive your confirmation and fixtures on WhatsApp before event day.</li>
        </ol>
        <p class="text-slate" style="margin:0 0 14px;font-size:13.5px"><b>Questions about registration:</b> WhatsApp <a href="https://wa.me/923302051914">0330 2051914</a> or <a href="https://wa.me/923323872881">0332 3872881-82</a>.</p>
        <a class="btn btn-primary btn-lg" href="register-tt-league.php">Open Registration Form</a>
        <a class="btn btn-ghost" style="margin-left:8px" href="https://wa.me/923302051914?text=I%20want%20to%20register%20for%20the%20All%20Karachi%20Table%20Tennis%20League%202026" target="_blank" rel="noopener">Open Chat in WhatsApp</a>
        <?php if (!empty($regFormExists)): ?>
          <p style="margin:10px 0 0;font-size:12.5px;color:var(--slate)">Prefer the printable form? <a href="<?= e($regFormPath) ?>" download>Download PDF</a>.</p>
        <?php endif; ?>
      </div>

      <div class="register-card" style="background:var(--navy);color:var(--ivory);border-color:var(--navy)">
        <h3 style="color:var(--ivory)">Before you submit</h3>
        <ul style="list-style:none;padding:0;margin:8px 0 14px;display:grid;gap:8px;color:var(--mist);font-size:14.5px;line-height:1.55">
          <li style="display:flex;gap:10px"><span style="color:var(--yellow-accent)">✓</span> One form per entry (team, singles player or mixed doubles pair)</li>
          <li style="display:flex;gap:10px"><span style="color:var(--yellow-accent)">✓</span> Full name in CAPITALS and your student ID or registration number</li>
          <li style="display:flex;gap:10px"><span style="color:var(--yellow-accent)">✓</span> WhatsApp number — fixtures and confirmation are sent on it</li>
          <li style="display:flex;gap:10px"><span style="color:var(--yellow-accent)">✓</span> JazzCash payment screenshot (Rs 500 singles · Rs 1,000 team / mixed doubles)</li>
          <li style="display:flex;gap:10px"><span style="color:var(--yellow-accent)">✓</span> Matching kit colours agreed with your partner/team</li>
        </ul>
        <p style="color:var(--mist);font-size:13.5px;margin:0"><b style="color:var(--yellow-accent)">Contact:</b><br>WhatsApp 0330 2051914 or 0332 3872881-82<br>apexcompetitions.org/table-tennis-league</p>
      </div>
    </div>
  </div>
</section>

<!-- Awards -->
<section class="section">
  <div class="container">
    <div class="reveal" style="max-width:720px;margin-bottom:28px">
      <p class="eyebrow dark">AWARDS</p>
      <h2 class="disp">One Title: Apex All Karachi Champion</h2>
      <p class="lead">Every category ends with one champion, presented at the award ceremony at the end of event day. Official winners' photos are shared on APEX channels.</p>
    </div>
    <div class="grid grid-3 reveal">
      <div class="feature"><h3>Trophies</h3><p>Trophies for the champions in every category.</p></div>
      <div class="feature"><h3>Medals</h3><p>Medals for podium finishers in every category.</p></div>
      <div class="feature"><h3>Certificates</h3><p>Participation certificates for every registered player.</p></div>
    </div>
  </div>
</section>

<!-- Rules & fair play -->
<section class="section section-panel" style="background:#fff">
  <div class="container reveal" style="max-width:860px">
    <p class="eyebrow dark">RULES &amp; REGULATIONS</p>
    <h2 class="disp">Fair Matches, Every Time</h2>
    <p class="lead">The league follows the international Laws of Table Tennis of the Pakistan Table Tennis Federation (PTTF) and the International Table Tennis Federation (ITTF), with APEX league rules for check-in and conduct.</p>
    <ul style="list-style:none;padding:0;margin:14px 0 0;display:grid;gap:10px;font-size:15px;color:var(--slate)">
      <li>• All matches are played under the official Laws of Table Tennis of the PTTF and ITTF.</li>
      <li>• Straight knockout format: the winner advances and the loser is out of that category. There are no replays.</li>
      <li>• Each match is best of three games (the first to win two games wins the match).</li>
      <li>• Players in a team or mixed doubles pair must wear matching kit (same shirt and shorts colours) with non-marking sports shoes.</li>
      <li>• APEX Competitions provides the tables, rackets, balls and neutral umpires for every match.</li>
      <li>• Players must report to Al-Kawthar University 30 minutes before their scheduled match time. If they arrive late, APEX Competitions may cancel their registration.</li>
      <li>• Respect for opponents, umpires and spectators at all times. Misconduct may lead to a warning, penalty, disqualification or removal from the venue.</li>
    </ul>

    <div class="reveal" style="margin-top:26px">
      <p class="eyebrow dark">TERMS &amp; CONDITIONS</p>
      <p class="text-slate" style="margin:6px 0 10px">By registering, we agree that:</p>
      <ul style="list-style:none;padding:0;margin:0;display:grid;gap:10px;font-size:14.5px;color:var(--slate)">
        <li>• Every player listed is a currently enrolled student of the institution named above, meets the eligibility rules and plays for no other institution in this league.</li>
        <li>• All information and documents given with this form are true and complete.</li>
        <li>• Every player is referred by their institution, which entitles them to free entry.</li>
        <li>• Every player will maintain discipline and good sportsmanship at all times and follow the league's code of conduct, the decisions of the umpires and the Referee, and the rules of the venue.</li>
        <li>• APEX Competitions may photograph, film and livestream matches and use the footage to promote the league.</li>
        <li>• APEX Competitions may change the schedule, venue or rules if needed, and will inform the players.</li>
      </ul>
      <p class="text-slate" style="margin-top:12px;font-size:13.5px"><b>If any of these conditions is not met, APEX Competitions has the right to cancel the registration at any stage of the league.</b></p>
    </div>
  </div>
</section>

<!-- Sponsorship banner -->
<section class="section">
  <div class="container">
    <div class="cta-band reveal">
      <div>
        <p class="eyebrow">SPONSORSHIP</p>
        <h2 class="disp">Sponsor the All Karachi Table Tennis League</h2>
        <p>Put your brand in front of Karachi's students on the poster, at the venue, on stage at the award ceremony and across our online coverage. Packages start at <b>PKR 15,000</b>. Contact us on WhatsApp 0330 2051914 or 0325 2804916 for the sponsorship proposal.</p>
      </div>
      <a class="btn btn-primary" href="contact.php?subject=Sponsorship">Enquire About Sponsorship</a>
    </div>
  </div>
</section>

<!-- FAQ -->
<section class="section section-panel" style="background:#fff">
  <div class="container" style="max-width:920px">
    <div class="reveal" style="margin-bottom:24px">
      <p class="eyebrow dark">FAQ</p>
      <h2 class="disp">Questions About the League</h2>
    </div>

    <?php
    $faqs = [
      ['Who can take part?',
       'Students of colleges and universities in Karachi.'],
      ['Does it cost anything?',
       'No. Entry is free this season for students referred by their institute.'],
      ['Can I enter more than one category?',
       'Yes, as long as your matches don\'t clash. The draw is shared before event day.'],
      ['Do I need my own racket?',
       'No. APEX provides tables, rackets and balls. You may bring your own racket if you prefer.'],
      ['What format is used?',
       'Straight knockout in every category, under the official Laws of Table Tennis (PTTF and ITTF), with neutral umpires. Each match is best of three games.'],
      ['Can friends and family come to watch?',
       'Yes. Supporters are welcome at Al-Kawthar University on event day.'],
      ['How will I get my fixtures?',
       'Your draw and match times are sent on WhatsApp after you register.'],
      ['What time do I need to arrive?',
       'Check in before 12 PM so you don\'t miss your first match. Doors open from 11:30 and the first serve is at 12 PM sharp. Players must report 30 minutes before their scheduled match time.'],
      ['What should I bring on the day?',
       'Your student ID card (and CNIC or B-Form for college players), matching kit with your partner/team if you are entered in Team or Mixed Doubles, and non-marking sports shoes.'],
      ['How is "referred by institute" confirmed?',
       'Your registration form includes a section for the teacher-in-charge\'s signature and the institution stamp. When that section is completed, your free-entry place is confirmed.'],
    ];
    foreach ($faqs as $f): ?>
      <details class="acc">
        <summary><?= e($f[0]) ?></summary>
        <div class="body"><?= e($f[1]) ?></div>
      </details>
    <?php endforeach; ?>
  </div>
</section>

<!-- Final CTA -->
<section class="section">
  <div class="container reveal" style="max-width:860px;text-align:center">
    <p class="eyebrow dark">REGISTER FOR THE LEAGUE</p>
    <h2 class="disp">One day. Five categories. One champion each.</h2>
    <p class="lead">Submit your entry as early as possible — places are limited. WhatsApp us on <a href="https://wa.me/923302051914">0330 2051914</a> or <a href="https://wa.me/923252804916">0325 2804916</a>, or register at <a href="<?= e(setting('site_url','https://apexcompetitions.org')) ?>">apexcompetitions.org/table-tennis-league</a>.</p>
    <div class="hero-actions" style="justify-content:center">
      <a class="btn btn-primary btn-lg" href="#register">Register Now</a>
      <a class="btn btn-navy btn-lg" href="contact.php">Talk to APEX</a>
    </div>
  </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
