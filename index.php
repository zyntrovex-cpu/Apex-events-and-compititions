<?php
require_once __DIR__ . '/config/app.php';

$pageTitle = 'APEX Events & Competitions | Sports Leagues & Academic Competitions in Karachi';
$pageDescription = "Karachi's organiser of sports leagues, academic competitions and managed events for schools, colleges, universities and corporations. Play healthy. Compete fair. Grow together.";
$pageSlug = 'home';

include __DIR__ . '/includes/header.php';
?>

<!-- HERO -->
<section class="hero hero-league">
  <div class="hero-league-inner">
    <div class="hero-league-grid">

      <div class="hero-league-text reveal">
        <p class="eyebrow">APEX EVENTS &amp; COMPETITIONS · KARACHI</p>
        <h1 class="disp hero-league-title">Creating Experiences. <span class="accent-orange">Managing Competitions.</span> Celebrating Excellence.</h1>
        <p class="hero-league-sub"><b>Play healthy. Compete fair. Grow together.</b></p>
        <p class="lead hero-league-lead">Sports leagues, academic competitions and fully managed events for schools, colleges, universities and corporations across Karachi.</p>

        <div class="hero-actions">
          <a class="btn btn-primary btn-lg" href="table-tennis-league.php#register">Register Your Team</a>
          <a class="btn btn-outline-ivory btn-lg" href="partner.php">Partner With Us</a>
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
          <circle cx="220" cy="240" r="200" fill="url(#glow)"/>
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
              <line x1="165" y1="194" x2="165" y2="232"/>
              <line x1="225" y1="194" x2="225" y2="232"/>
              <line x1="285" y1="194" x2="285" y2="232"/>
              <line x1="325" y1="194" x2="325" y2="232"/>
            </g>
            <rect x="85" y="190" width="270" height="6" fill="#FFFFFF" opacity=".9"/>
          </g>
          <g opacity=".4"><path d="M 110 230 Q 170 60 290 140" fill="none" stroke="#F5C542" stroke-width="2" stroke-dasharray="4 5"/></g>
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
    PLAY HEALTHY · COMPETE FAIR · GROW TOGETHER
  </div>
</section>

<!-- Intro -->
<section class="section">
  <div class="container reveal" style="max-width:860px">
    <p class="eyebrow dark">INTRO</p>
    <h2 class="disp">Karachi's home for leagues, competitions and managed events.</h2>
    <p class="lead">APEX Events &amp; Competitions is a Karachi-based organiser founded in 2026 to grow Pakistan's sports culture. We give students and corporate professionals a professional stage to play, compete and shine, with published fixtures, qualified officials, live results, certificates for every participant and trophies for the winners.</p>
  </div>
</section>

<!-- Flagship leagues -->
<section class="section" style="padding-top:0">
  <div class="container reveal" style="max-width:860px">
    <p class="eyebrow dark">OUR FLAGSHIP LEAGUES</p>
    <h2 class="disp">Four flagship leagues.</h2>
    <p class="lead">Indoor Cricket League · Indoor Futsal League · Table Tennis League · Padel League</p>
    <div class="hero-actions" style="margin-top:12px">
      <a class="btn btn-navy" href="leagues.php">See All Leagues</a>
    </div>
  </div>
</section>

<!-- Upcoming highlight -->
<section class="section section-panel" style="background:#fff">
  <div class="container">
    <div class="reveal" style="max-width:720px;margin-bottom:28px">
      <p class="eyebrow dark">UPCOMING HIGHLIGHT</p>
      <h2 class="disp">All Karachi Table Tennis League 2026</h2>
      <p class="lead"><b>19 December 2026.</b> A university and college table tennis league with 10 categories. Free entry for spectators.</p>
    </div>
    <div class="reveal">
      <article class="card" style="padding:28px">
        <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(200px,1fr));gap:12px;font-size:14.5px;color:var(--slate)">
          <div><b style="color:var(--navy)">Date:</b><br>Sunday 19 December 2026</div>
          <div><b style="color:var(--navy)">Who:</b><br>University and college players</div>
          <div><b style="color:var(--navy)">Categories:</b><br>10 (Team · Singles · Mixed Doubles)</div>
          <div><b style="color:var(--navy)">Spectators:</b><br>Free entry</div>
          <div><b style="color:var(--navy)">Venue:</b><br>Al-Kawthar University, Gulshan-e-Iqbal</div>
        </div>
        <div style="margin-top:18px;display:flex;gap:10px;flex-wrap:wrap">
          <a class="btn btn-primary" href="table-tennis-league.php#register">Register Now</a>
          <a class="btn btn-ghost" href="table-tennis-league.php">League Details</a>
        </div>
      </article>
    </div>
  </div>
</section>

<!-- What we do (short cards) -->
<section class="section">
  <div class="container">
    <div class="reveal" style="max-width:720px;margin-bottom:28px">
      <p class="eyebrow dark">WHAT WE DO</p>
      <h2 class="disp">Five ways APEX gets people playing.</h2>
    </div>
    <div class="grid grid-3 reveal">
      <div class="feature">
        <h3>Sports Leagues</h3>
        <p>25+ sports for boys, girls and mixed teams.</p>
      </div>
      <div class="feature">
        <h3>Academic Competitions</h3>
        <p>25+ contests in STEM, quizzes, debate, business and the arts.</p>
      </div>
      <div class="feature">
        <h3>Event Management</h3>
        <p>Ceremonies, seminars, exhibitions and open houses, start to finish.</p>
      </div>
      <div class="feature">
        <h3>Corporate Events</h3>
        <p>Inter-company leagues and team-building days.</p>
      </div>
      <div class="feature">
        <h3>Student Resources</h3>
        <p>Trainers, counselling, guest speakers and career fairs.</p>
      </div>
      <div class="feature" style="background:var(--navy);color:var(--ivory);display:flex;flex-direction:column;justify-content:center;align-items:flex-start;gap:12px">
        <h3 style="color:var(--ivory);margin:0">See everything →</h3>
        <a class="btn btn-primary btn-sm" href="services.php">All Services</a>
      </div>
    </div>
  </div>
</section>

<!-- Past event strip -->
<section class="section section-panel" style="background:#fff">
  <div class="container reveal" style="max-width:860px">
    <p class="eyebrow dark">PAST EVENT</p>
    <h2 class="disp">APEX Cricket League · January 2026</h2>
    <p class="lead"><b>Kaptan Sports Club, Karachi.</b> Teams from IoBM, Salim Habib University, Usman Institute, SZABIST Gharo, ILMA University and Bahria University.</p>
    <a class="btn btn-navy" href="leagues.php" style="margin-top:8px">See Past &amp; Upcoming Events</a>
  </div>
</section>

<!-- Community Card banner -->
<section class="section">
  <div class="container">
    <div class="cta-band reveal" style="background:linear-gradient(135deg,var(--navy),var(--panel))">
      <div>
        <p class="eyebrow">JOIN THE APEX COMMUNITY</p>
        <h2 class="disp">Get the APEX Community Card.</h2>
        <p>Free training, certificates, networking events and discounts at partner institutions and brands.</p>
      </div>
      <div style="display:flex;gap:10px;flex-wrap:wrap">
        <a class="btn btn-primary" href="community-card.php">Get Your Card</a>
        <a class="btn btn-outline-ivory" href="community-card.php#benefits">See Benefits</a>
      </div>
    </div>
  </div>
</section>

<!-- Closing line -->
<section class="section">
  <div class="container reveal" style="max-width:860px;text-align:center">
    <p class="eyebrow dark">LET'S PLAY</p>
    <h2 class="disp">Bring an APEX league, competition or event to your campus or company.</h2>
    <div class="hero-actions" style="justify-content:center;margin-top:14px">
      <a class="btn btn-primary btn-lg" href="https://wa.me/923302051914?text=Hi%20APEX%2C%20I%27d%20like%20to%20bring%20an%20APEX%20event%20to%20my%20institution" target="_blank" rel="noopener">WhatsApp 0330 2051914</a>
      <a class="btn btn-navy btn-lg" href="contact.php">Talk to APEX</a>
    </div>
  </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
