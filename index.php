<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="theme-color" content="#087f69">
  <title>Pharmacy Management System | First Month Free</title>
  <meta name="description" content="Complete pharmacy management software for inventory, billing, customer accounts and business reports.">
  <link rel="stylesheet" href="assets/css/style.css?v=8">
  <script src="assets/js/theme.js?v=2" defer></script>
</head>
<body>
  <?php $page = 'home'; include __DIR__ . '/includes/header.php'; ?>

  <main>
    <section class="hero">
      <div class="hero-decor hero-decor-left"></div>
      <div class="container hero-grid">
        <div class="hero-copy">
          <div class="trust-badge">
            <span aria-hidden="true">✦</span>
            Pharmacy management, made practical
          </div>
          <h1>The complete <span>pharmacy management</span> system for Pakistan</h1>
          <p>Manage medicine inventory, counter billing, customer accounts, expiry alerts and daily reports — in one offline-ready workspace built for pharmacy teams.</p>
          <div class="hero-actions">
            <a class="button button-primary" href="contact.php">Request a demo <span>→</span></a>
            <a class="button button-outline" href="#dashboard">
              <span class="play-icon">▶</span> Take the tour
            </a>
          </div>
          <ul class="hero-checks" aria-label="Trial benefits">
            <li>Offline-ready workflows</li>
            <li>No MySQL required</li>
            <li>Role-based access</li>
          </ul>
        </div>

        <div class="hero-visual hero-real-shot" id="dashboard" aria-label="Screenshot of the pharmacy dashboard">
          <img src="images/dashboard.png?v=2" alt="Pharmacy dashboard showing sales, stock, expiry and refill alerts">
          <div class="hero-shot-note"><span class="note-check">✓</span><span><strong>One clear control center</strong><small>Sales, stock and alerts at a glance</small></span></div>
        </div>
      </div>
    </section>

    <?php
    $galleryTitle = 'See the real pharmacy workspace';
    $galleryDescription = 'Actual product screenshots show how sales, stock and pharmacy operations come together.';
    $screenshots = [
      ['src' => 'images/dashboard.png?v=2', 'alt' => 'Dashboard with sales and profit cards, expiry alerts and stock charts', 'title' => 'Owner dashboard', 'description' => 'See a live overview of sales, profit, inventory health and important pharmacy alerts from one control center.', 'points' => ['Today’s sales and gross profit summary', 'Low-stock, expiry and refill reminders', 'Revenue and stock analytics charts']],
      ['src' => 'images/inventory.png', 'alt' => 'Medicine inventory screen with batch and expiry details', 'title' => 'Medicine inventory', 'description' => 'Search your medicine catalog and check the batch, expiry, quantity and selling price for each item.', 'points' => ['Search by medicine, salt, manufacturer or batch', 'Review expiry dates and current stock', 'Add, update and restock medicine records']],
      ['src' => 'images/POS.png', 'alt' => 'Point of sale billing screen with medicine picker and current bill', 'title' => 'Fast counter billing', 'description' => 'Select medicines, review the running bill and capture customer and payment information at the counter.', 'points' => ['Search by brand, formula or manufacturer', 'Apply discounts and view payable totals', 'Record cash, card, EasyPaisa or Udhar']],
    ];
    include __DIR__ . '/includes/screenshot_gallery.php';
    ?>

    <section class="stats-strip" aria-label="Pharmacy software statistics">
      <div class="container stats-grid">
        <div><strong>13</strong><span>Connected data tables</span></div>
        <div><strong>3</strong><span>Staff access roles</span></div>
        <div><strong>7</strong><span>Excel-ready reports</span></div>
        <div><strong>CSV</strong><span>Local data storage</span></div>
        <div><strong>POS</strong><span>Fast counter billing</span></div>
      </div>
    </section>

    <section class="features-section" id="features">
      <div class="container">
        <div class="section-heading">
          <span>Everything in one place</span>
          <h2>One software for your whole pharmacy</h2>
          <p>From medicine purchasing to counter billing and reports, keep daily tasks in one clear, connected workspace.</p>
        </div>
        <div class="feature-grid">
          <article class="feature-card">
            <div class="feature-icon">▦</div>
            <h3>Inventory Management</h3>
            <p>Track batches, expiry dates, minimum stock and medicine shortages with real-time inventory updates.</p>
            <a href="#contact">Learn more →</a>
          </article>
          <article class="feature-card">
            <div class="feature-icon">＋</div>
            <h3>Fast Point of Sale</h3>
            <p>Complete customer sales quickly with cash, card or credit payments and instant receipts.</p>
            <a href="#contact">Learn more →</a>
          </article>
          <article class="feature-card">
            <div class="feature-icon">♙</div>
            <h3>Customer Accounts</h3>
            <p>Manage customer profiles, refill schedules, outstanding Udhar balances and payment records.</p>
            <a href="#contact">Learn more →</a>
          </article>
          <article class="feature-card">
            <div class="feature-icon">↗</div>
            <h3>Sales & Profit Reports</h3>
            <p>View daily sales, gross profit, refunds and best-selling medicines through clear reports.</p>
            <a href="#contact">Learn more →</a>
          </article>
          <article class="feature-card">
            <div class="feature-icon">◇</div>
            <h3>Purchases & Suppliers</h3>
            <p>Maintain supplier invoices, receiving notes, returns and outstanding supplier balances.</p>
            <a href="#contact">Learn more →</a>
          </article>
          <article class="feature-card">
            <div class="feature-icon">⌁</div>
            <h3>Business Alerts</h3>
            <p>Get warnings for low stock, near-expiry medicines and important account payments.</p>
            <a href="#contact">Learn more →</a>
          </article>
        </div>
      </div>
    </section>

    <section class="dashboard-section" id="portals">
      <div class="container dashboard-section-grid">
        <div class="dashboard-copy">
          <span>Complete visibility</span>
          <h2>A dashboard that answers your questions</h2>
          <p>Sales, profit, stock, customer Udhar and expiry risks are visible in one clear and current workspace.</p>
          <ul>
            <li>Live pharmacy sales and profit</li>
            <li>Low stock and expiry warnings</li>
            <li>Customer and supplier balances</li>
            <li>Daily, weekly and monthly reports</li>
          </ul>
          <a class="button button-primary" href="features.php">Explore all features <span>→</span></a>
        </div>
        <div class="report-preview">
          <div class="report-card report-card-main">
            <div class="panel-head"><strong>Income overview</strong><small>Last 6 months</small></div>
            <div class="line-chart">
              <svg viewBox="0 0 500 220" preserveAspectRatio="none" aria-hidden="true">
                <defs><linearGradient id="area" x1="0" y1="0" x2="0" y2="1"><stop offset="0" stop-color="#087f69" stop-opacity=".28"/><stop offset="1" stop-color="#087f69" stop-opacity="0"/></linearGradient></defs>
                <path d="M0 170 C70 160 85 135 145 145 S230 100 280 112 S350 75 390 88 S450 48 500 58 L500 220 L0 220 Z" fill="url(#area)"/>
                <path d="M0 170 C70 160 85 135 145 145 S230 100 280 112 S350 75 390 88 S450 48 500 58" fill="none" stroke="#087f69" stroke-width="5" stroke-linecap="round"/>
              </svg>
            </div>
          </div>
          <div class="report-card mini-report stock-report">
            <strong>Stock status</strong>
            <div class="mini-donut">94%</div>
          </div>
          <div class="report-card mini-report sales-report">
            <strong>Today's sales</strong>
            <b>Rs 48,900</b>
            <small>+12.5% from yesterday</small>
          </div>
        </div>
      </div>
    </section>

    <section class="trust-section">
      <div class="container trust-inner"><div><span class="eyebrow">Designed for daily use</span><h2>Made for the people behind every pharmacy counter</h2></div><p>From a quick customer sale to a complete stock review, keep everyday work organized and your team focused on customers.</p><a class="button button-outline" href="solutions.php">Explore solutions <span>→</span></a></div>
    </section>
  </main>

  <?php include __DIR__ . '/includes/footer.php'; ?>
</body>
</html>
