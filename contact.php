<?php
$page = 'contact';
$submitted = $_SERVER['REQUEST_METHOD'] === 'POST';
$name = trim($_POST['name'] ?? '');
$phone = trim($_POST['phone'] ?? '');
$message = trim($_POST['message'] ?? '');
?>
<!DOCTYPE html>
<html lang="en">
<head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0"><title>Contact | Our Pharmacy Software</title><link rel="stylesheet" href="assets/css/style.css?v=8"><script src="assets/js/theme.js?v=2" defer></script></head>
<body>
<?php include __DIR__ . '/includes/header.php'; ?>
<main>
  <section class="page-hero compact-page-hero"><div class="container page-hero-inner"><div class="trust-badge"><span>✦</span> Talk to our team</div><h1>Request a free pharmacy demo</h1><p>Tell us about your pharmacy and discover the right setup for your team.</p></div></section>
  <section class="inner-section"><div class="container contact-grid">
    <div class="contact-details"><span class="eyebrow">Get in touch</span><h2>Let's improve your pharmacy operations</h2><p>We can arrange a personalized walkthrough of inventory, POS, customer accounts and reporting.</p><div class="contact-method"><span>☎</span><div><small>Phone / WhatsApp</small><strong>+92 310 3932884</strong></div></div><div class="contact-method"><span>✉</span><div><small>Email</small><strong>za.software.solutions1326@gmail.com</strong></div></div><div class="contact-method"><span>◷</span><div><small>Availability</small><strong>Monday – Saturday, 9:00 AM – 8:00 PM</strong></div></div></div>
    <form class="contact-form" method="POST">
      <?php if ($submitted): ?><div class="form-success" role="status">Thank you<?= $name ? ', ' . htmlspecialchars($name) : '' ?>. Our team will contact you at <?= htmlspecialchars($phone ?: 'the provided number') ?>.</div><?php endif; ?>
      <div class="form-row"><label>Full name<input type="text" name="name" placeholder="Enter your name" required value="<?= htmlspecialchars($name) ?>"></label><label>Phone number<input type="tel" name="phone" placeholder="+92..." required value="<?= htmlspecialchars($phone) ?>"></label></div>
      <label>Pharmacy name<input type="text" name="pharmacy" placeholder="Your pharmacy name"></label>
      <label>How can we help?<textarea name="message" rows="5" placeholder="Tell us about your pharmacy requirements"><?= htmlspecialchars($message) ?></textarea></label>
      <button class="button button-primary" type="submit">Submit request <span>→</span></button>
    </form>
  </div></section>
  <?php
  $galleryTitle = 'See what we can walk you through';
  $galleryDescription = 'Request a demo to explore settings, inventory, billing and reports with our team.';
  $screenshots = [
    ['src' => 'images/settings.png', 'alt' => 'User and access settings screen for pharmacy staff accounts', 'title' => 'Team access', 'description' => 'During the walkthrough, explore how administrators maintain accounts and control staff access.', 'points' => ['Admin, POS and inventory roles', 'User account management', 'Pharmacy branding settings']],
    ['src' => 'images/repots.png', 'alt' => 'Pharmacy sales and profit reports screen', 'title' => 'Reporting workflow', 'description' => 'See how pharmacy activity becomes a practical financial overview for everyday decisions.', 'points' => ['Choose a report period', 'Review sales, profit and refunds', 'Check payment closing summaries']],
  ];
  include __DIR__ . '/includes/screenshot_gallery.php';
  ?>
</main>
<?php include __DIR__ . '/includes/footer.php'; ?>
</body>
</html>
