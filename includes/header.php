<?php
$page = $page ?? 'home';
?>
<header class="site-header">
  <div class="container header-inner">
    <a class="brand" href="index.php" aria-label="Our Pharmacy Software home">
      <span class="brand-mark" aria-hidden="true">
        <svg viewBox="0 0 64 64"><circle cx="32" cy="32" r="29" fill="#087f69"/><path d="M32 16v32M16 32h32" stroke="#fff" stroke-width="7" stroke-linecap="round"/><path d="M20 20c7-6 17-6 24 0M20 44c7 6 17 6 24 0" fill="none" stroke="#fff" stroke-width="3" stroke-linecap="round"/></svg>
      </span>
      <span class="brand-copy"><strong>Our Pharmacy Software</strong><small>Pharmacy Management System</small></span>
    </a>
    <nav class="main-nav" aria-label="Main navigation">
      <a class="<?= $page === 'home' ? 'active' : '' ?>" href="index.php">Home</a>
      <a class="<?= $page === 'features' ? 'active' : '' ?>" href="features.php">Features</a>
      <a class="<?= $page === 'solutions' ? 'active' : '' ?>" href="solutions.php">Solutions</a>
      <a class="<?= $page === 'pricing' ? 'active' : '' ?>" href="pricing.php">Pricing</a>
      <a class="<?= $page === 'about' ? 'active' : '' ?>" href="about.php">About</a>
    </nav>
    <div class="header-actions">
      <button class="theme-toggle" type="button" data-theme-toggle aria-label="Switch to dark mode">
        <svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="4"/><path d="M12 2v2M12 20v2M4.93 4.93l1.42 1.42M17.65 17.65l1.42 1.42M2 12h2M20 12h2M4.93 19.07l1.42-1.42M17.65 6.35l1.42-1.42"/></svg>
      </button>
      <a class="header-cta" href="contact.php">Book a demo</a>
      <button class="menu-toggle" type="button" aria-label="Open menu" aria-expanded="false"><span></span><span></span><span></span></button>
    </div>
  </div>
</header>
