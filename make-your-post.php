<?php
require_once __DIR__ . '/config/app.php';
freeze_if_minimal();

$pageTitle = 'Make Your "I Will Be Attending" Post · APEX';
$pageDescription = "Create your own 'I Will Be Attending' poster for the All Karachi Table Tennis League 2026. Add your photo, name, role and institute — the picture is drawn for you, ready to download, share, and send to the APEX team.";
$pageSlug = 'make-your-post';

// Cache-busters keyed on the file's mtime so the browser never serves
// a stale copy of the stylesheet or script after a deploy.
$cssVer = @filemtime(__DIR__ . '/assets/css/make-your-post.css') ?: time();
$jsVer  = @filemtime(__DIR__ . '/assets/js/make-your-post.js')  ?: time();

include __DIR__ . '/includes/header.php';
?>

<!-- Defensive inline critical CSS: these two rules must be in effect
     even if the external stylesheet is slow or cached stale, otherwise
     the native file picker shows alongside the styled label. -->
<style>
  #myp-page .myp-photo input[type=file]{position:absolute !important;opacity:0 !important;width:1px !important;height:1px !important;overflow:hidden !important;pointer-events:none !important}
  #myp-page .myp-grid{display:grid;grid-template-columns:minmax(0,1fr) minmax(0,1fr);gap:clamp(20px,2.5vw,32px);align-items:start}
  @media (max-width:980px){#myp-page .myp-grid{grid-template-columns:1fr}}
</style>
<link rel="stylesheet" href="assets/css/make-your-post.css?v=<?= (int)$cssVer ?>">

<section class="hero">
  <div class="hero-inner reveal">
    <p class="eyebrow">MAKE YOUR POST</p>
    <h1 class="disp">Share that you'll be at the league.</h1>
    <p class="lead">Build your own <b style="color:var(--yellow-accent)">"I Will Be Attending"</b> poster for the All Karachi Table Tennis League 2026. Add your photo and details, and the picture is drawn for you — ready to save, share, and send to the APEX team.</p>
  </div>
</section>

<section class="section" style="padding-top:clamp(28px,4vw,56px)">
  <div class="container">
    <div class="myp-grid" id="myp-page" data-csrf="<?= e(csrf_token()) ?>">

      <!-- Left: form -->
      <form class="form card myp-form-card" id="myp-form" method="post" action="handlers/make_your_post.php" novalidate>
        <p class="eyebrow dark" style="margin:0">YOUR DETAILS</p>
        <h2 class="disp" style="font-size:clamp(22px,2vw,28px);margin:4px 0 6px">Fill in and the poster draws itself.</h2>
        <p class="text-slate" style="margin:0 0 6px;font-size:14.5px">Your contact number stays off the poster; it's sent to the APEX team so they can confirm your entry.</p>

        <!-- Photo picker -->
        <div class="myp-photo">
          <input type="file" id="myp-file" accept="image/*">
          <label class="myp-pick" for="myp-file" id="myp-pick">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="4" width="18" height="16" rx="2"/><circle cx="9" cy="10" r="2"/><path d="M21 15l-5-5L5 21"/></svg>
            <span>Add your photo</span>
          </label>
          <div id="myp-adjust" class="myp-adjust" hidden>
            <label>Zoom
              <input type="range" id="myp-zoom" min="1" max="3" step=".01" value="1">
            </label>
            <label>Left / right
              <input type="range" id="myp-px" min="0" max="1" step=".01" value=".5">
            </label>
            <label>Up / down
              <input type="range" id="myp-py" min="0" max="1" step=".01" value=".25">
            </label>
          </div>
        </div>

        <div class="form-grid">
          <label class="f" data-req>
            <span>Your name <span class="req">*</span></span>
            <input type="text" id="myp-name" name="name" maxlength="40" autocomplete="name" required>
            <span class="err-msg">Please add your name.</span>
          </label>

          <label class="f">
            <span>Your role <span class="text-slate" style="font-weight:400;font-size:12.5px">(optional)</span></span>
            <input type="text" id="myp-role" name="role" maxlength="30" placeholder="Player, Coach, Student">
          </label>

          <label class="f full" data-req>
            <span>Institute or company <span class="req">*</span></span>
            <input type="text" id="myp-inst" name="institute" maxlength="45" autocomplete="organization" required>
            <span class="err-msg">Please add your institute or company.</span>
          </label>

          <label class="f full" data-req>
            <span>Contact number (WhatsApp) <span class="req">*</span></span>
            <input type="tel" id="myp-tel" name="contact" maxlength="18" autocomplete="tel" placeholder="03XX XXXXXXX" required>
            <span class="err-msg">Please add a valid contact number.</span>
          </label>
        </div>

        <p class="text-slate myp-privacy" id="myp-privacy" style="margin:4px 0 0;font-size:13.5px">Your number isn't printed on your post, and your photo stays on your device. In the next step you send your name, role, institute and contact number to the APEX team.</p>

        <div class="actions">
          <button class="btn btn-primary btn-lg" type="submit">Get my post</button>
          <span class="text-slate" style="font-size:13px">It takes about a second.</span>
        </div>
        <p id="myp-msg" role="status" style="min-height:22px;margin:0;font-weight:600;color:var(--red)"></p>
      </form>

      <!-- Right: live preview -->
      <aside class="myp-preview-card reveal">
        <p class="eyebrow dark" style="margin:0 0 12px">LIVE PREVIEW</p>
        <div class="myp-canvas-wrap">
          <canvas id="myp-canvas" width="1080" height="1350" role="img" aria-label="Live preview of your attending post"></canvas>
        </div>
        <p class="text-slate" style="margin:12px 0 0;font-size:13px;text-align:center">The poster updates as you type.</p>
      </aside>

      <!-- Below: your finished post + caption -->
      <section id="myp-out" class="myp-out" hidden>
        <div class="myp-out-img">
          <img id="myp-img" alt="Your finished attending post">
          <div style="display:flex;flex-wrap:wrap;gap:10px;margin-top:14px">
            <button type="button" class="btn btn-primary" id="myp-save" hidden>Download picture</button>
            <button type="button" class="btn btn-ghost" id="myp-share" hidden>Share my post</button>
          </div>
          <p class="text-slate" style="margin:10px 0 0;font-size:13px">On a phone, press and hold the picture to save it.</p>
          <p id="myp-note" role="status" style="margin:10px 0 0;font-weight:600;color:var(--navy)"></p>
        </div>
        <div class="myp-out-copy">
          <h2 class="disp" style="font-size:clamp(22px,2vw,28px);margin:0 0 6px">Your post is ready.</h2>

          <div id="myp-tell" class="card" style="padding:18px;background:var(--navy);color:var(--ivory);border:0;margin:14px 0 22px">
            <div id="myp-sendbox">
              <p style="margin:0 0 10px;color:var(--mist);font-size:14.5px">Last step: send your name, institute and contact number to the APEX team.</p>
              <a class="btn btn-primary" id="myp-send" href="https://wa.me/923302051914" target="_blank" rel="noopener">Send my details on WhatsApp</a>
            </div>
            <p id="myp-sent" role="status" style="margin:10px 0 0;font-weight:600;color:var(--yellow-accent);min-height:20px"></p>
          </div>

          <h3 style="margin:0 0 8px;font-family:Archivo,sans-serif;font-stretch:108%;font-size:20px">Caption</h3>
          <div id="myp-cap" class="myp-caption"></div>
          <button type="button" class="btn btn-ghost" id="myp-copy" style="margin-top:12px">Copy caption</button>
        </div>
      </section>

    </div>
  </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>

<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=Archivo+Black&family=Montserrat:wght@500;700;800&display=swap" rel="stylesheet">
<script defer src="assets/js/make-your-post.js?v=<?= (int)$jsVer ?>"></script>
