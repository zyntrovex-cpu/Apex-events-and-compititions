<?php
require_once __DIR__ . '/config/app.php';

$pageTitle = 'Register for the All Karachi Table Tennis League 2026 | APEX';
$pageDescription = 'Fill the registration form for the All Karachi Table Tennis League 2026. Sunday 20 December · 12 PM–5 PM · Al-Kawthar University. Last date: 18 December.';
$pageSlug = 'register-tt-league';

include __DIR__ . '/includes/header.php';

$errors = errors_get();
$ok     = flash_get('register_tt_ok');

// Deadline from the spec: close after Friday 18 December 2026
$deadline  = strtotime('2026-12-19 00:00:00'); // closes at end of 18 Dec
$isClosed  = time() >= $deadline;

$categories = [
  'mens_team'     => "Men's / Boys' Team (2 players)",
  'womens_team'   => "Women's / Girls' Team (2 players)",
  'mens_singles'  => "Men's / Boys' Singles (1 player)",
  'womens_singles'=> "Women's / Girls' Singles (1 player)",
  'mixed_doubles' => 'Mixed Doubles (2 players: 1 male + 1 female)',
];
// Which categories require Player 2
$twoPlayerCats = ['mens_team','womens_team','mixed_doubles'];
?>

<section class="hero">
  <div class="hero-inner reveal">
    <p class="eyebrow">REGISTRATION</p>
    <h1 class="disp">Register for the All Karachi Table Tennis League 2026</h1>
    <p class="lead"><b>Sunday 20 December 2026</b> · 12 PM – 5 PM · Al-Kawthar University, Gulshan-e-Iqbal · <b style="color:var(--yellow-accent)">Prize pool Rs 25,000</b> · Last date to register: <b>Friday 18 December 2026</b>.</p>
  </div>
</section>

<section class="section">
  <div class="container" style="max-width:920px;margin-left:auto;margin-right:auto">

    <?php if ($ok): ?>
      <div class="alert ok">
        <h3>Thank you! Your registration has been received.</h3>
        <p>We'll check your payment and confirm on WhatsApp. Fixtures will be shared on 19 December. Please report by 11:30 AM on 20 December at Al-Kawthar University. Questions? WhatsApp <a href="https://wa.me/923302051914">0330 2051914</a> · <a href="https://wa.me/923323872881">0332 3872881-82</a></p>
      </div>
    <?php endif; ?>

    <?php if ($errors): ?>
      <div class="alert err">
        <h3>Please check the form</h3>
        <ul><?php foreach ($errors as $er): ?><li><?= e($er) ?></li><?php endforeach; ?></ul>
      </div>
    <?php endif; ?>

    <?php if ($isClosed): ?>
      <div class="alert err">
        <h3>Registration closed</h3>
        <p>The online form closed on Friday 18 December 2026. For late entries please WhatsApp <a href="https://wa.me/923302051914" style="color:inherit;text-decoration:underline">0330 2051914</a> or <a href="https://wa.me/923323872881" style="color:inherit;text-decoration:underline">0332 3872881-82</a>.</p>
      </div>
    <?php endif; ?>

    <form class="form card" style="padding:32px" method="POST" action="handlers/register_tt_league.php" enctype="multipart/form-data" data-validate novalidate<?= $isClosed ? ' aria-disabled="true"' : '' ?>>
      <?= csrf_field() ?>
      <p class="hidden-h"><label>Leave this empty: <input name="website_url" tabindex="-1" autocomplete="off"></label></p>

      <div class="form-grid">
        <!-- 1. Category -->
        <label class="f full" data-req>
          <span>Category for entry <span class="req">*</span></span>
          <select name="category" required id="cat-select">
            <option value="">Choose a category…</option>
            <?php foreach ($categories as $key => $label): ?>
              <option value="<?= e($key) ?>"<?= old('category')===$key?' selected':'' ?>><?= e($label) ?></option>
            <?php endforeach; ?>
          </select>
          <span class="err-msg">Please choose a category.</span>
          <small style="font-size:12.5px;color:var(--slate);margin-top:4px">A category is dropped if it has fewer than 4 registrations. You can then move to another category or get a refund.</small>
        </label>

        <!-- 2. Institute -->
        <label class="f full" data-req>
          <span>Institute name <span class="req">*</span></span>
          <input type="text" name="institute_name" value="<?= e(old('institute_name')) ?>" placeholder="e.g. Al-Kawthar University" required>
          <span class="err-msg">Please enter your institute.</span>
        </label>

        <!-- 3. Player names -->
        <label class="f" data-req>
          <span>Player 1 name <span class="req">*</span></span>
          <input type="text" name="player1_name" value="<?= e(old('player1_name')) ?>" placeholder="FULL NAME IN CAPITALS" required style="text-transform:uppercase">
          <span class="err-msg">Please enter Player 1 name.</span>
        </label>

        <label class="f" data-req-p2>
          <span>Player 2 name <span class="req p2-required-mark">*</span></span>
          <input type="text" name="player2_name" value="<?= e(old('player2_name')) ?>" placeholder="FULL NAME IN CAPITALS (team / mixed doubles)" style="text-transform:uppercase">
          <span class="err-msg">Player 2 is required for Team and Mixed Doubles.</span>
        </label>

        <!-- 4. Student IDs -->
        <label class="f" data-req>
          <span>Player 1 · Student ID / registration no. <span class="req">*</span></span>
          <input type="text" name="player1_student_id" value="<?= e(old('player1_student_id')) ?>" required>
          <span class="err-msg">Please enter the student ID.</span>
          <small style="font-size:12.5px;color:var(--slate);margin-top:4px">Just the number. No ID card copy needed.</small>
        </label>

        <label class="f" data-req-p2>
          <span>Player 2 · Student ID / registration no. <span class="req p2-required-mark">*</span></span>
          <input type="text" name="player2_student_id" value="<?= e(old('player2_student_id')) ?>">
          <span class="err-msg">Player 2 ID is required for Team and Mixed Doubles.</span>
        </label>

        <!-- 5. WhatsApp -->
        <label class="f full" data-req>
          <span>Contact no. (WhatsApp) <span class="req">*</span></span>
          <input type="tel" name="contact_whatsapp" value="<?= e(old('contact_whatsapp')) ?>" placeholder="03XX XXXXXXX" pattern="^03\d{2}\s?\d{7}$" inputmode="numeric" required>
          <span class="err-msg">Please enter 11 digits starting with 03 (e.g. 0330 2051914).</span>
          <small style="font-size:12.5px;color:var(--slate);margin-top:4px">We'll send your confirmation and fixtures on this number.</small>
        </label>

        <!-- 6. Payment + partner free entry -->
        <div class="full" style="background:var(--ivory);border-radius:12px;padding:20px;margin-top:4px">
          <div style="display:grid;grid-template-columns:150px 1fr;gap:20px;align-items:start" class="qr-row">
            <div style="background:#fff;border:1.5px solid var(--line);border-radius:10px;padding:10px;text-align:center">
              <div style="font-size:11px;color:var(--slate);letter-spacing:.14em;margin-bottom:6px">JAZZCASH QR</div>
              <?php
                $qrPath = 'uploads/forms/jazzcash-qr.png';
                $qrExists = is_file(APP_ROOT . '/' . $qrPath);
              ?>
              <?php if ($qrExists): ?>
                <img src="<?= e($qrPath) ?>" alt="JazzCash payment QR code" style="width:100%;max-width:130px;height:auto">
              <?php else: ?>
                <div style="width:130px;height:130px;border:2px dashed var(--line);border-radius:8px;display:flex;align-items:center;justify-content:center;font-size:11px;color:var(--slate);text-align:center;padding:8px">Upload QR to<br>uploads/forms/<br>jazzcash-qr.png</div>
              <?php endif; ?>
              <div style="font-size:12px;color:var(--navy);margin-top:8px"><b>Wajeeha Siddique</b></div>
            </div>
            <div>
              <label class="f" data-req-screenshot>
                <span>Screenshot of payment <span class="req screenshot-required-mark">*</span></span>
                <input type="file" name="payment_screenshot" accept="image/jpeg,image/png,image/webp,application/pdf" id="pay-file">
                <span class="err-msg">Please upload your JazzCash payment screenshot (JPG, PNG or PDF, max 5 MB).</span>
                <small style="font-size:12.5px;color:var(--slate);margin-top:4px"><b>Fees:</b> Singles Rs 500 · Team / Mixed Doubles Rs 1,000. Pay via JazzCash to <b>Wajeeha Siddique</b> and upload the screenshot.</small>
              </label>

              <label class="chip" style="margin-top:12px;display:flex;align-items:center;gap:10px;padding:10px 12px;background:#fff;border:1.5px solid var(--line);border-radius:10px;cursor:pointer">
                <input type="checkbox" name="partner_free_entry" value="yes" id="partner-chk"<?= old('partner_free_entry')==='yes'?' checked':'' ?> style="width:18px;height:18px;accent-color:var(--navy)">
                <span style="font-size:14px;color:var(--navy)">Partner free entry — 1 free entry per partner institute. Payment screenshot not required.</span>
              </label>
            </div>
          </div>
        </div>
      </div>

      <div class="actions">
        <button class="btn btn-primary btn-lg" type="submit"<?= $isClosed ? ' disabled' : '' ?>>Submit Registration</button>
        <a class="btn btn-ghost" href="https://wa.me/923302051914?text=I%20want%20to%20register%20for%20the%20All%20Karachi%20Table%20Tennis%20League%202026" target="_blank" rel="noopener">Open Chat in WhatsApp</a>
      </div>

      <p style="margin:14px 0 0;font-size:13px;color:var(--slate)">
        Questions? WhatsApp <a href="https://wa.me/923302051914">0330 2051914</a> · <a href="https://wa.me/923323872881">0332 3872881-82</a>
      </p>
    </form>
  </div>
</section>

<script>
(function(){
  var catSelect = document.getElementById('cat-select');
  var p2Fields  = document.querySelectorAll('[data-req-p2]');
  var p2Marks   = document.querySelectorAll('.p2-required-mark');
  var p2Inputs  = document.querySelectorAll('input[name="player2_name"],input[name="player2_student_id"]');
  var partnerChk = document.getElementById('partner-chk');
  var screenshotWrap = document.querySelector('[data-req-screenshot]');
  var screenshotMark = document.querySelector('.screenshot-required-mark');
  var payFile = document.getElementById('pay-file');
  var twoPlayerCats = <?= json_encode($twoPlayerCats) ?>;

  function syncPlayer2() {
    var needP2 = twoPlayerCats.indexOf(catSelect.value) !== -1;
    p2Fields.forEach(function(f){ f.style.opacity = needP2 ? '1' : '.6'; });
    p2Marks.forEach(function(m){ m.style.display = needP2 ? '' : 'none'; });
    p2Inputs.forEach(function(i){
      if (needP2) { i.setAttribute('required', 'required'); }
      else { i.removeAttribute('required'); }
    });
  }
  function syncPayment() {
    var free = partnerChk && partnerChk.checked;
    if (free) {
      payFile.removeAttribute('required');
      screenshotMark.style.display = 'none';
      screenshotWrap.removeAttribute('data-req-screenshot');
    } else {
      payFile.setAttribute('required', 'required');
      screenshotMark.style.display = '';
      screenshotWrap.setAttribute('data-req-screenshot', '');
    }
  }
  catSelect.addEventListener('change', syncPlayer2);
  if (partnerChk) partnerChk.addEventListener('change', syncPayment);
  syncPlayer2();
  syncPayment();

  // Mark the screenshot field as required for validation when needed
  var form = catSelect.closest('form');
  form.addEventListener('submit', function(){
    // Convert data-req-screenshot to data-req for the validator
    if (screenshotWrap.hasAttribute('data-req-screenshot')) {
      screenshotWrap.setAttribute('data-req', '');
    } else {
      screenshotWrap.removeAttribute('data-req');
    }
    // Same for player 2 fields
    p2Fields.forEach(function(f){
      if (f.querySelector('input').hasAttribute('required')) f.setAttribute('data-req', '');
      else f.removeAttribute('data-req');
    });
  });
})();
</script>

<style>
  @media (max-width:600px){
    .qr-row{grid-template-columns:1fr !important}
  }
</style>

<?php include __DIR__ . '/includes/footer.php'; ?>
