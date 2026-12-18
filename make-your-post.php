<?php
require_once __DIR__ . '/config/app.php';
freeze_if_minimal();

$pageTitle = 'Make Your "I Will Be Attending" Post · APEX';
$pageDescription = "Create your own 'I Will Be Attending' poster for the All Karachi Table Tennis League 2026. Add your photo and details and your post is made for you.";
$pageSlug = 'make-your-post';

include __DIR__ . '/includes/header.php';
?>

<section class="hero" style="padding-bottom:24px">
  <div class="hero-inner reveal">
    <p class="eyebrow">MAKE YOUR POST</p>
    <h1 class="disp">Share that you'll be at the league.</h1>
    <p class="lead">Build your own "I Will Be Attending" poster for the All Karachi Table Tennis League 2026. Add your photo, your name and institute, and the picture is drawn for you — ready to save and share.</p>
  </div>
</section>

<section class="section" style="padding-top:12px">
  <div class="container">
    <div id="apex-post-mount" data-csrf="<?= e(csrf_token()) ?>">
      <?php
        $widget = __DIR__ . '/assets/widgets/make-your-post-widget.html';
        if (is_file($widget)) {
            readfile($widget);
        } else {
            echo '<p class="alert err">The post builder is temporarily unavailable. Please WhatsApp 0330 2051914.</p>';
        }
      ?>
    </div>
  </div>
</section>

<style>
  /* Stop the dark-themed widget from leaking into the rest of the site:
     the widget's own <style> blocks use #apex-post-mount{...} (rewritten
     from the original "body{...}") and absolute-positioned descendants,
     so a plain container boundary is enough. */
  #apex-post-mount { display:block; border-radius:16px; overflow:hidden; box-shadow:0 10px 40px rgba(14,26,43,.15); }
  #apex-post-mount main { margin:0 auto; }
</style>

<?php include __DIR__ . '/includes/footer.php'; ?>
