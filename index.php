<?php
require_once __DIR__ . '/config/app.php';

$pageTitle = 'All Karachi Table Tennis League 2026 | Free Entry | APEX Events & Competitions';
$pageDescription = "Karachi's college and university table tennis league. Sunday 20 Dec 2026, 12–5 PM at Al-Kawthar University. Free entry. Register now.";
$pageSlug = 'home';

include __DIR__ . '/includes/header.php';
?>

<!-- HERO — clean two-column layout: content left, table-tennis illustration right -->
<section class="hero hero-league">
  <div class="hero-league-inner">
    <div class="hero-league-grid">

      <div class="hero-league-text reveal">
        <p class="eyebrow">APEX SPORTS · PRESENTED BY APEX · VENUE PARTNER AL-KAWTHAR UNIVERSITY</p>
        <h1 class="disp hero-league-title">All Karachi Table Tennis <span class="accent-orange">League 2026</span></h1>
        <p class="hero-league-sub">Karachi's college and university players, one day of knockout table tennis, one title: <b>Apex All Karachi Champion</b></p>
        <p class="lead hero-league-lead">Bring your best game. APEX Events &amp; Competitions is bringing Karachi's student players together at Al-Kawthar University for a city-wide knockout league. Five categories, trophies, medals and certificates — and one champion's title. Entry is free, so all you need is your racket and your nerve.</p>

        <ul class="hero-info">
          <li>
            <span class="hero-info-label">EVENT DAY</span>
            <span class="hero-info-value">Sunday 20 December 2026</span>
            <span class="hero-info-sub">12 PM – 5 PM · Doors open from 11:30</span>
          </li>
          <li>
            <span class="hero-info-label">VENUE · FREE ENTRY</span>
            <span class="hero-info-value">Al-Kawthar University</span>
            <span class="hero-info-sub">Gulshan-e-Iqbal, Karachi · Free for referred students</span>
          </li>
        </ul>

        <div class="hero-actions">
          <a class="btn btn-primary btn-lg" href="competitions.php#register">Register Now</a>
          <a class="btn btn-outline-ivory btn-lg" href="competitions.php">View Categories</a>
        </div>
      </div>

      <!-- Original stylised SVG: table-tennis table with net, ball in flight -->
      <div class="hero-league-art reveal" aria-hidden="true">
        <svg viewBox="0 0 440 440" xmlns="http://www.w3.org/2000/svg" role="img" aria-label="Table tennis table with ball in play">
          <defs>
            <radialGradient id="glow" cx="50%" cy="55%" r="55%">
              <stop offset="0%" stop-color="#2E6DD6" stop-opacity=".45"/>
              <stop offset="70%" stop-color="#0E1A2B" stop-opacity="0"/>
            </radialGradient>
            <linearGradient id="tableTop" x1="0" y1="0" x2="0" y2="1">
              <stop offset="0%" stop-color="#1F4B99"/>
              <stop offset="100%" stop-color="#15356E"/>
            </linearGradient>
            <linearGradient id="tableSide" x1="0" y1="0" x2="0" y2="1">
              <stop offset="0%" stop-color="#0A1A3A"/>
              <stop offset="100%" stop-color="#050F22"/>
            </linearGradient>
            <radialGradient id="ballGrad" cx="35%" cy="30%" r="70%">
              <stop offset="0%" stop-color="#FFFFFF"/>
              <stop offset="60%" stop-color="#F0E8D6"/>
              <stop offset="100%" stop-color="#9F977F"/>
            </radialGradient>
          </defs>

          <!-- Soft stage glow behind -->
          <circle cx="220" cy="240" r="200" fill="url(#glow)"/>

          <!-- Isometric table (viewed slightly from above) -->
          <g>
            <polygon points="90,230 350,230 400,290 40,290" fill="url(#tableTop)" stroke="#5AA1FF" stroke-width="1.5"/>
            <line x1="220" y1="230" x2="220" y2="290" stroke="#9CC7FF" stroke-width="1.5" opacity=".6"/>
            <polyline points="90,230 350,230 400,290 40,290 90,230" fill="none" stroke="#FFFFFF" stroke-width="2" opacity=".85"/>
            <polygon points="40,290 400,290 400,300 40,300" fill="url(#tableSide)"/>
            <polygon points="70,300 100,300 105,370 75,370" fill="#0A1A3A"/>
            <polygon points="340,300 370,300 365,370 335,370" fill="#0A1A3A"/>
            <polygon points="195,300 245,300 240,340 200,340" fill="#0A1A3A" opacity=".65"/>
            <rect x="85" y="190" width="6" height="42" rx="2" fill="#F0F2F5"/>
            <rect x="349" y="190" width="6" height="42" rx="2" fill="#F0F2F5"/>
            <rect x="91" y="194" width="258" height="38" fill="rgba(240,242,245,.08)" stroke="#F0F2F5" stroke-width="1"/>
            <g stroke="#F0F2F5" stroke-width=".5" opacity=".55">
              <line x1="91" y1="202" x2="349" y2="202"/>
              <line x1="91" y1="212" x2="349" y2="212"/>
              <line x1="91" y1="222" x2="349" y2="222"/>
              <line x1="105" y1="194" x2="105" y2="232"/>
              <line x1="125" y1="194" x2="125" y2="232"/>
              <line x1="145" y1="194" x2="145" y2="232"/>
              <line x1="165" y1="194" x2="165" y2="232"/>
              <line x1="185" y1="194" x2="185" y2="232"/>
              <line x1="205" y1="194" x2="205" y2="232"/>
              <line x1="225" y1="194" x2="225" y2="232"/>
              <line x1="245" y1="194" x2="245" y2="232"/>
              <line x1="265" y1="194" x2="265" y2="232"/>
              <line x1="285" y1="194" x2="285" y2="232"/>
              <line x1="305" y1="194" x2="305" y2="232"/>
              <line x1="325" y1="194" x2="325" y2="232"/>
            </g>
            <rect x="85" y="190" width="270" height="6" fill="#FFFFFF" opacity=".9"/>
          </g>

          <g opacity=".4">
            <path d="M 110 230 Q 170 60 290 140" fill="none" stroke="#F5C542" stroke-width="2" stroke-dasharray="4 5"/>
          </g>
          <ellipse cx="300" cy="250" rx="18" ry="3" fill="#0A1422" opacity=".55"/>
          <circle cx="290" cy="140" r="18" fill="url(#ballGrad)"/>
          <circle cx="290" cy="140" r="18" fill="none" stroke="#FFFFFF" stroke-width=".8" opacity=".5"/>
          <circle cx="284" cy="134" r="4" fill="#FFFFFF" opacity=".7"/>
        </svg>
      </div>

    </div>
  </div>
</section>

<!-- Tagline strip -->
<section style="background:var(--panel);color:var(--ivory);padding:18px 0">
  <div class="container text-center" style="letter-spacing:.14em;font-family:Archivo,sans-serif;font-stretch:108%;font-weight:600;font-size:13px">
    CREATING EXPERIENCES · MANAGING COMPETITIONS · CELEBRATING EXCELLENCE
  </div>
</section>

<!-- At a glance -->
<section class="section">
  <div class="container reveal" style="max-width:860px">
    <p class="eyebrow dark">AT A GLANCE</p>
    <h2 class="disp">One city, one day, one champion per category.</h2>
    <p class="lead">The All Karachi Table Tennis League is Karachi's first city-wide table tennis league for college and university students. A single day of straight knockout matches across five categories, played to official PTTF and ITTF rules with neutral umpires, ending in an award ceremony where one player or team in each category is crowned Apex All Karachi Champion.</p>
  </div>

  <div class="container">
    <div class="grid grid-4 reveal" style="margin-top:24px">
      <div class="feature">
        <h3>Sunday 20 Dec 2026</h3>
        <p>12 PM – 5 PM. One-day city-wide league at Al-Kawthar University.</p>
      </div>
      <div class="feature">
        <h3>5 categories</h3>
        <p>Men's &amp; women's Team and Singles, plus Mixed Doubles.</p>
      </div>
      <div class="feature">
        <h3>Straight knockout</h3>
        <p>Win and advance, lose and you're out — best of three games per match.</p>
      </div>
      <div class="feature">
        <h3>Free entry</h3>
        <p>Regular fees waived this season for institute-referred students.</p>
      </div>
    </div>
  </div>
</section>

<!-- Two-card section: About the league + Event day -->
<section class="section section-panel" style="background:#fff">
  <div class="container">
    <div class="reveal" style="max-width:720px;margin-bottom:28px">
      <p class="eyebrow dark">THE LEAGUE</p>
      <h2 class="disp">Karachi's first city-wide student table tennis league.</h2>
      <p class="lead">Organised by APEX Events &amp; Competitions and hosted by venue partner Al-Kawthar University — a day built to give talented campus players a real stage.</p>
    </div>
    <div class="grid grid-2 reveal">
      <article class="card" style="padding:28px">
        <h3 style="font-size:22px;margin:0 0 8px">Who can take part</h3>
        <p class="text-slate" style="margin:0 0 14px">Open to students currently enrolled at a college or university in Karachi. Enter one category or several, as long as your matches don't clash.</p>
        <div style="display:grid;gap:6px;font-size:14px;color:var(--slate)">
          <div><b style="color:var(--navy)">Who:</b> College and university students in Karachi</div>
          <div><b style="color:var(--navy)">Categories:</b> Men's/Boys' Team · Women's/Girls' Team · Men's/Boys' Singles · Women's/Girls' Singles · Mixed Doubles</div>
          <div><b style="color:var(--navy)">Format:</b> Straight knockout, best of three games per match, official PTTF and ITTF rules</div>
          <div><b style="color:var(--navy)">Equipment:</b> APEX provides tables, rackets and balls — you may bring your own racket</div>
        </div>
        <a class="btn btn-primary" href="competitions.php#register" style="margin-top:18px;align-self:flex-start">Register for the League</a>
      </article>
      <article class="card" style="padding:28px">
        <h3 style="font-size:22px;margin:0 0 8px">Event day snapshot</h3>
        <p class="text-slate" style="margin:0 0 14px">One venue, one day. Check in before 12 PM, play through the afternoon, and lift a trophy at the award ceremony.</p>
        <div style="display:grid;gap:6px;font-size:14px;color:var(--slate)">
          <div><b style="color:var(--navy)">Date:</b> Sunday 20 December 2026</div>
          <div><b style="color:var(--navy)">Time:</b> 12 PM – 5 PM (check-in before 12 PM)</div>
          <div><b style="color:var(--navy)">Venue:</b> Al-Kawthar University, Street 9, Block 7, Main University Road, Gulshan-e-Iqbal, Karachi</div>
          <div><b style="color:var(--navy)">Entry:</b> FREE for students referred by their institute (regular fees Rs 500 singles / Rs 1,000 team &amp; doubles are waived)</div>
        </div>
        <a class="btn btn-primary" href="competitions.php" style="margin-top:18px;align-self:flex-start">See Full Details</a>
      </article>
    </div>
  </div>
</section>

<!-- CEO Message -->
<section class="section">
  <div class="container reveal" style="max-width:920px">
    <div class="ceo-card">
      <div class="ceo-card-head">
        <p class="eyebrow">A MESSAGE FROM OUR CEO</p>
        <h2 class="disp">Welcome to the All Karachi Table Tennis League 2026</h2>
      </div>
      <div class="ceo-card-body">
        <p>"Karachi's universities and colleges are full of talented players who rarely get a real stage. We created this league to give them one."</p>
        <p>One day. Five categories. Official rules, neutral umpires and a trophy for the best in each. Whether you have been playing for years or you are stepping up for your institution for the first time, we want to see you on court at Al-Kawthar University on Sunday 20 December.</p>
        <p>Entry is free this season for students referred by their institute. Pick your categories, team up with your partners, and come ready to compete.</p>
        <p class="ceo-sign">With warm regards,<br><b>Muhammad Shahid</b><br>Chief Executive Officer<br>APEX Events &amp; Competitions</p>
      </div>
    </div>
  </div>
</section>

<!-- Closing CTA -->
<section class="section">
  <div class="container">
    <div class="cta-band reveal">
      <div>
        <p class="eyebrow">ONE DAY · FIVE CATEGORIES · ONE TITLE</p>
        <h2 class="disp">Get your racket ready.</h2>
        <p>Register on WhatsApp at 0320 2051914 or 0325 2804916, or online at apexcompetitions.org/table-tennis-league. Ask your sports department to confirm your referral and your place is set.</p>
      </div>
      <div style="display:flex;gap:10px;flex-wrap:wrap">
        <a class="btn btn-primary" href="competitions.php#register">Register Now</a>
        <a class="btn btn-outline-ivory" href="competitions.php">See full details</a>
      </div>
    </div>
  </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
