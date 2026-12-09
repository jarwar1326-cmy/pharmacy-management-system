<?php $page = 'solutions'; ?>
<!DOCTYPE html>
<html lang="en">
<head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0"><title>Solutions | Our Pharmacy Software</title><link rel="stylesheet" href="assets/css/style.css?v=8"><script src="assets/js/theme.js?v=2" defer></script></head>
<body>
<?php include __DIR__ . '/includes/header.php'; ?>
<main>
  <section class="page-hero"><div class="container page-hero-inner"><div class="trust-badge"><span>✦</span> Built for every pharmacy team</div><h1>One platform, practical solutions</h1><p>Give owners, cashiers and inventory staff exactly the tools they need.</p></div></section>
  <section class="inner-section"><div class="container solution-list">
    <article class="solution-row"><div class="solution-number">01</div><div><span>For pharmacy owners</span><h2>Know the business at a glance</h2><p>Monitor sales, profit, customer balances, stock and expiry risks from a focused control-center dashboard.</p><ul><li>Live daily KPIs</li><li>Owner-level reports</li><li>Complete audit-ready records</li></ul></div><div class="solution-preview chart-preview"><div class="mini-bars"><i></i><i></i><i></i><i></i><i></i></div></div></article>
    <article class="solution-row reverse"><div class="solution-number">02</div><div><span>For POS staff</span><h2>Fast and friendly counter billing</h2><p>Find medicines, verify stock, select customers and complete receipts without slowing down the counter.</p><ul><li>Quick medicine search</li><li>Partial and Udhar payments</li><li>WhatsApp-ready receipt workflow</li></ul></div><div class="solution-preview pos-preview"><div class="pos-line"><b>Panadol Extra</b><span>2 × 125</span></div><div class="pos-line"><b>Augmentin 625</b><span>1 × 680</span></div><div class="pos-total">Total <b>Rs 930</b></div></div></article>
    <article class="solution-row"><div class="solution-number">03</div><div><span>For inventory teams</span><h2>Never lose track of stock</h2><p>Maintain batches and expiry records, handle restocking and prevent low inventory surprises.</p><ul><li>Expiry alerts</li><li>Batch and manufacturer records</li><li>Stock movement accuracy</li></ul></div><div class="solution-preview stock-preview"><div class="stock-ring">94%<small>Healthy</small></div></div></article>
  </div></section>
  <?php
  $galleryTitle = 'A closer look at each workflow';
  $galleryDescription = 'Screenshots show how owners, counter teams and stock managers use one connected pharmacy system.';
  $screenshots = [
    ['src' => 'images/dashboard.png?v=2', 'alt' => 'Pharmacy dashboard with daily sales, stock, refill and expiry information', 'title' => 'Owner control center', 'description' => 'Owners can check pharmacy performance at a glance and quickly see where attention is needed.', 'points' => ['Daily sales and profit indicators', 'Stock and expiry warning cards', 'Revenue and category analytics']],
    ['src' => 'images/POS.png', 'alt' => 'Pharmacy point of sale screen showing medicine picker and current customer bill', 'title' => 'Cashier billing screen', 'description' => 'Cashiers can build a bill and keep payment and customer information together in the checkout workflow.', 'points' => ['Find products and add them to the bill', 'Review discounts and payable amount', 'Record customer and payment method']],
    ['src' => 'images/inventory.png', 'alt' => 'Medicine inventory table with batch, expiry and stock columns', 'title' => 'Inventory team view', 'description' => 'Inventory staff can maintain medicine records and identify stock that needs attention.', 'points' => ['Review batch and expiry information', 'Check current quantities and prices', 'Maintain medicine catalog records']],
  ];
  include __DIR__ . '/includes/screenshot_gallery.php';
  ?>
</main>
<?php include __DIR__ . '/includes/footer.php'; ?>
</body>
</html>
