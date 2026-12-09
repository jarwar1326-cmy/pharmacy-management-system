<?php
$galleryTitle = $galleryTitle ?? 'Explore Our Pharmacy Software';
$galleryDescription = $galleryDescription ?? 'A closer look at the tools your pharmacy team uses every day.';
$screenshots = $screenshots ?? [];
?>
<?php if ($screenshots): ?>
<section class="screenshot-gallery">
  <div class="container">
    <div class="section-heading">
      <span>Inside the platform</span>
      <h2><?= htmlspecialchars($galleryTitle, ENT_QUOTES, 'UTF-8') ?></h2>
      <p><?= htmlspecialchars($galleryDescription, ENT_QUOTES, 'UTF-8') ?></p>
    </div>
    <div class="screenshot-grid">
      <?php foreach ($screenshots as $shot): ?>
        <figure class="screenshot-card animate-on-scroll">
          <div class="screenshot-frame">
            <img src="<?= htmlspecialchars($shot['src'], ENT_QUOTES, 'UTF-8') ?>" alt="<?= htmlspecialchars($shot['alt'], ENT_QUOTES, 'UTF-8') ?>" loading="lazy">
          </div>
          <figcaption>
            <span class="showcase-eyebrow">Product screen</span>
            <h3><?= htmlspecialchars($shot['title'], ENT_QUOTES, 'UTF-8') ?></h3>
            <p><?= htmlspecialchars($shot['description'], ENT_QUOTES, 'UTF-8') ?></p>
            <?php if (!empty($shot['points'])): ?>
              <ul class="showcase-benefits">
                <?php foreach ($shot['points'] as $point): ?>
                  <li><?= htmlspecialchars($point, ENT_QUOTES, 'UTF-8') ?></li>
                <?php endforeach; ?>
              </ul>
            <?php endif; ?>
            <a class="showcase-link" href="contact.php">Explore it in a demo <span>→</span></a>
          </figcaption>
        </figure>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<?php endif; ?>
