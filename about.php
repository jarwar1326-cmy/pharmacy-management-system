<?php $page = 'about'; ?>
<!DOCTYPE html>
<html lang="en">
<head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0"><title>About | Our Pharmacy Software</title><link rel="stylesheet" href="assets/css/style.css?v=8"><script src="assets/js/theme.js?v=2" defer></script></head>
<body>
<?php include __DIR__ . '/includes/header.php'; ?>
<main>
  <section class="page-hero"><div class="container page-hero-inner"><div class="trust-badge"><span>✦</span> Practical software for real pharmacies</div><h1>Built for Pakistan's pharmacy teams</h1><p>Our Pharmacy Software turns everyday pharmacy work into a clearer, faster and more accountable process.</p></div></section>
  <section class="inner-section"><div class="container about-grid"><div><span class="eyebrow">Our mission</span><h2>Simple tools. Accurate operations. Better decisions.</h2><p>We combine inventory control, counter billing, customer accounts and financial reporting in a system designed for busy Pakistani pharmacies.</p><p>Every screen prioritizes speed, clear information and dependable daily workflows for owners and their staff.</p></div><div class="values-grid"><article><strong>13</strong><span>Connected data tables</span></article><article><strong>3</strong><span>Purpose-based staff roles</span></article><article><strong>7</strong><span>Excel-ready report files</span></article><article><strong>Local</strong><span>CSV-backed storage</span></article></div></div></section>
  <section class="inner-section soft-section"><div class="container"><div class="section-heading"><span>Why Our Pharmacy Software</span><h2>A system created around pharmacy realities</h2></div><div class="feature-grid"><article class="feature-card"><div class="feature-icon">✓</div><h3>Easy to use</h3><p>Clear screens and familiar workflows help staff become productive quickly.</p></article><article class="feature-card"><div class="feature-icon">◆</div><h3>Built for control</h3><p>Role-based permissions keep sensitive settings and financial tools protected.</p></article><article class="feature-card"><div class="feature-icon">⌁</div><h3>Ready for growth</h3><p>Start with one pharmacy and expand to broader workflows over time.</p></article></div></div></section>
  <?php
  $galleryTitle = 'A real look at the product';
  $galleryDescription = 'Our interface brings daily pharmacy work into a single, role-aware application.';
  $screenshots = [
    ['src' => 'images/dashboard.png?v=2', 'alt' => 'Pharmacy software control center displaying sales, stock and expiry indicators', 'title' => 'Dashboard', 'description' => 'The control center brings daily performance and pharmacy alerts into one quick overview.', 'points' => ['Today’s sales and profit indicators', 'Low stock and expiry alerts', 'Charts for revenue and inventory']],
    ['src' => 'images/settings.png', 'alt' => 'User and access settings with registered user management', 'title' => 'User access settings', 'description' => 'The administration tools help an owner manage staff accounts and keep access aligned with team roles.', 'points' => ['Maintain staff user accounts', 'Assign access levels by role', 'Manage pharmacy branding settings']],
    ['src' => 'images/POS.png', 'alt' => 'Pharmacy billing page showing medicines and current bill', 'title' => 'POS and billing', 'description' => 'A focused checkout screen keeps medicine selection and current bill details visible together.', 'points' => ['Search and select medicines', 'Review items, discounts and totals', 'Capture payment and customer details']],
  ];
  include __DIR__ . '/includes/screenshot_gallery.php';
  ?>
</main>
<?php include __DIR__ . '/includes/footer.php'; ?>
</body>
</html>
