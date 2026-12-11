<?php
$socials       = social_links_all();
$footerCompany = nav_items('footer_company');
$footerServices= nav_items('footer_services');
$footerFor     = nav_items('footer_for');
$footerCard    = nav_items('footer_card');
$hasManualCols = $footerCompany || $footerServices || $footerFor || $footerCard;
?>
</main>

<footer class="site-footer site-footer-min">
  <div class="container">
    <div class="footer-min">
      <div class="footer-brand-min">
        <a href="index.php" aria-label="APEX Events &amp; Competitions — home">
          <svg viewBox="0 0 120 100" width="36" height="30" aria-hidden="true">
            <polygon points="15,95 50,15 85,95" fill="#F6F3EC"/>
            <polygon points="55,95 85,45 115,95" fill="#F56E2E"/>
          </svg>
          <span>
            <span class="name">APEX</span>
            <span class="sub">EVENTS &amp; COMPETITIONS</span>
          </span>
        </a>
      </div>

      <nav class="footer-nav-min" aria-label="Footer primary">
        <a href="index.php">Home</a>
        <a href="competitions.php">Competition</a>
        <a href="about.php">About</a>
        <a href="contact.php">Contact</a>
      </nav>

      <div class="footer-contact-min">
        <?php if (setting('contact_phone')): ?><a href="tel:<?= e(preg_replace('/[^0-9+]/','',setting('contact_phone'))) ?>"><?= e(setting('contact_phone')) ?></a><?php endif; ?>
        <?php if (setting('contact_email')): ?><a href="mailto:<?= e(setting('contact_email')) ?>"><?= e(setting('contact_email')) ?></a><?php endif; ?>
      </div>
    </div>

    <?php if ($hasManualCols): ?>
    <div class="footer-explore" aria-label="Explore the APEX site">
      <?php if ($footerCompany): ?>
      <div class="footer-col">
        <h4>Company</h4>
        <ul>
          <?php foreach ($footerCompany as $it): ?>
            <li><a href="<?= e($it['url']) ?>"><?= e($it['label']) ?></a></li>
          <?php endforeach; ?>
        </ul>
      </div>
      <?php endif; ?>

      <?php if ($footerServices): ?>
      <div class="footer-col">
        <h4>Services</h4>
        <ul>
          <?php foreach ($footerServices as $it): ?>
            <li><a href="<?= e($it['url']) ?>"><?= e($it['label']) ?></a></li>
          <?php endforeach; ?>
        </ul>
      </div>
      <?php endif; ?>

      <?php if ($footerFor): ?>
      <div class="footer-col">
        <h4>For</h4>
        <ul>
          <?php foreach ($footerFor as $it): ?>
            <li><a href="<?= e($it['url']) ?>"><?= e($it['label']) ?></a></li>
          <?php endforeach; ?>
        </ul>
      </div>
      <?php endif; ?>

      <?php if ($footerCard): ?>
      <div class="footer-col">
        <h4>APEX Card</h4>
        <ul>
          <?php foreach ($footerCard as $it): ?>
            <li><a href="<?= e($it['url']) ?>"><?= e($it['label']) ?></a></li>
          <?php endforeach; ?>
        </ul>
      </div>
      <?php endif; ?>
    </div>
    <?php endif; ?>

    <?php if ($socials): ?>
    <div class="footer-social-min">
      <?php foreach ($socials as $s): ?>
        <a href="<?= e($s['url']) ?>" target="_blank" rel="noopener" aria-label="<?= e($s['label']) ?>" title="<?= e($s['label']) ?>">
          <?= e(strtoupper(substr($s['platform'],0,1))) ?>
        </a>
      <?php endforeach; ?>
    </div>
    <?php endif; ?>

    <div class="footer-bottom-min">
      © <?= date('Y') ?> <?= e(setting('site_name','APEX Events &amp; Competitions')) ?>. Creating Experiences. Managing Competitions. Celebrating Excellence.
    </div>
  </div>
</footer>

<script src="assets/js/main.js" defer></script>
</body>
</html>
