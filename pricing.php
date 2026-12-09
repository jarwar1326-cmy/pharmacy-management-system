<?php $page = 'pricing'; ?>
<!DOCTYPE html>
<html lang="en">
<head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0"><title>Pricing | Our Pharmacy Software</title><link rel="stylesheet" href="assets/css/style.css?v=8"><script src="assets/js/theme.js?v=2" defer></script></head>
<body>
<?php include __DIR__ . '/includes/header.php'; ?>
<main>
  <section class="page-hero"><div class="container page-hero-inner"><div class="trust-badge"><span>✦</span> Simple, transparent plans</div><h1>Choose the right plan for your pharmacy</h1><p>Start with the complete system and scale when your team is ready.</p></div></section>
  <section class="inner-section"><div class="container pricing-grid">
    <article class="price-card"><span class="plan-name">Starter</span><h2>For one counter</h2><div class="price"><small>Starting at</small><strong>Custom</strong></div><p>Essential tools for a growing independent pharmacy.</p><ul><li>Inventory management</li><li>Fast POS billing</li><li>Customer records</li><li>Basic reports</li></ul><a class="button button-outline" href="contact.php">Request details</a></article>
    <article class="price-card featured"><div class="popular">Most popular</div><span class="plan-name">Professional</span><h2>For busy pharmacies</h2><div class="price"><small>Starting at</small><strong>Custom</strong></div><p>The complete connected pharmacy workspace.</p><ul><li>Everything in Starter</li><li>Udhar and supplier accounts</li><li>Profit and sales reports</li><li>Staff role management</li><li>Database backup tools</li></ul><a class="button button-primary" href="contact.php">Book a free demo</a></article>
    <article class="price-card"><span class="plan-name">Enterprise</span><h2>For pharmacy chains</h2><div class="price"><small>Starting at</small><strong>Custom</strong></div><p>Deployment and support for multiple pharmacy locations.</p><ul><li>Multi-location setup</li><li>Advanced reporting</li><li>Priority onboarding</li><li>Custom workflows</li></ul><a class="button button-outline" href="contact.php">Contact us</a></article>
  </div></section>
  <?php
  $galleryTitle = 'What your team can manage';
  $galleryDescription = 'Explore the actual screens included in the pharmacy workspace. Contact us for plan availability and a tailored walkthrough.';
  $screenshots = [
    ['src' => 'images/repots.png', 'alt' => 'Business reports screen with sales totals, profit, refunds and payment-method closing', 'title' => 'Business reporting', 'description' => 'Review key financial activity and understand sales performance over a selected time period.', 'points' => ['Sales totals and gross profit summaries', 'Refunds, costs and margin visibility', 'Payment closing and top-selling products']],
    ['src' => 'images/sales%20history.png', 'alt' => 'Sales history screen with invoice records, date filtering and returns', 'title' => 'Sales records', 'description' => 'Search past invoices and see customer, medicine and payment information when reviewing a transaction.', 'points' => ['Filter sales by date', 'Review invoice lines and totals', 'Open, print or process returns']],
  ];
  include __DIR__ . '/includes/screenshot_gallery.php';
  ?>
</main>
<?php include __DIR__ . '/includes/footer.php'; ?>
</body>
</html>
