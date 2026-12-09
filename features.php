<?php $page = 'features'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Features | Our Pharmacy Software</title><link rel="stylesheet" href="assets/css/style.css?v=8"><script src="assets/js/theme.js?v=2" defer></script>
</head>
<body>
<?php include __DIR__ . '/includes/header.php'; ?>
<main>
  <section class="page-hero">
    <div class="container page-hero-inner"><div class="trust-badge"><span>✦</span> Complete pharmacy toolkit</div><h1>Everything needed to run your pharmacy</h1><p>Replace manual registers and scattered tools with one fast, accurate and secure system.</p></div>
  </section>
  <section class="inner-section">
    <div class="container feature-grid large-features">
      <?php
      $features = [
        ['▦','Inventory Control','Batches, manufacturing dates, expiry dates, medicine alternatives, minimum stock and stock adjustments.','inventory.php'],
        ['＋','Point of Sale','Fast medicine search, cart billing, discounts, tax, cash/card/EasyPaisa and customer credit.','pos.php'],
        ['♙','Customer & Udhar','Customer profiles, allergies, refill reminders, payment history and complete Udhar khata.','customers.php'],
        ['↗','Profit Reports','Daily sales, COGS, refunds, margins, payment closing and top-selling medicine reports.','reports.php'],
        ['◇','Purchases & Suppliers','Purchase receiving, supplier invoices, GRNs, balances and near-expiry supplier returns.','purchases.php'],
        ['⌁','Smart Alerts','Low-stock, near-expiry, refill-due and outstanding balance alerts.','index.php'],
        ['☁','Secure Backups','Download complete CSV database backups and restore data whenever needed.','backup.php'],
        ['⚿','User Roles','Admin, POS Manager and Inventory Manager permissions for controlled access.','settings.php'],
        ['◷','Offline Ready','Designed for local and low-connectivity pharmacy operations without a third-party dependency.','index.php']
      ];
      foreach ($features as $feature): ?>
        <article class="feature-card detailed-card">
          <div class="feature-icon"><?= $feature[0] ?></div><h3><?= htmlspecialchars($feature[1]) ?></h3><p><?= htmlspecialchars($feature[2]) ?></p><a href="contact.php">Request a demo →</a>
        </article>
      <?php endforeach; ?>
    </div>
  </section>
  <?php
  $galleryTitle = 'See each tool in action';
  $galleryDescription = 'Real product screens from billing, medicine inventory, sales history and business reporting.';
  $screenshots = [
    ['src' => 'images/inventory.png', 'alt' => 'Medicine inventory page showing search, category filters, batch and expiry information', 'title' => 'Inventory at a glance', 'description' => 'Find medicines and see the stock information staff need to make confident dispensing and restocking decisions.', 'points' => ['Search by medicine, salt, manufacturer or batch', 'Check category, quantity and selling price', 'Spot manufacturing and expiry dates quickly']],
    ['src' => 'images/POS.png', 'alt' => 'POS screen with medicine selection, current bill, payment method and customer details', 'title' => 'Counter POS', 'description' => 'Build a customer bill in one workspace, from medicine selection to payment and checkout.', 'points' => ['Search and add medicines to the bill', 'Review subtotal, discount and final payable', 'Record payment method and customer details']],
    ['src' => 'images/sales%20history.png', 'alt' => 'Sales history page with invoice list, date search and refund actions', 'title' => 'Sales history & returns', 'description' => 'Keep invoice activity easy to review with date filters, customer details and return actions.', 'points' => ['Find invoices by date or search', 'Review items, payment method and totals', 'Open receipts and manage returns']],
    ['src' => 'images/repots.png', 'alt' => 'Reports page showing sales, profit, refunds and payment closing summaries', 'title' => 'Reports & profit', 'description' => 'Turn daily activity into clear summaries for sales, gross profit and payment closing.', 'points' => ['Compare sales across useful date ranges', 'Review COGS, refunds and margins', 'See payment-method closing and top sellers']],
  ];
  include __DIR__ . '/includes/screenshot_gallery.php';
  ?>
</main>
<?php include __DIR__ . '/includes/footer.php'; ?>
</body>
</html>
