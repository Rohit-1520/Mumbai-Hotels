<?php
require __DIR__ . '/includes/functions.php';
require __DIR__ . '/includes/partials.php';
$active = 'about';
$page_title = 'About Us | ' . SITE_NAME;
require __DIR__ . '/includes/header.php';
?>
<section class="page-head"><div class="wrap">
  <div class="crumb"><a href="index.php">Home</a> / About</div>
  <h1>About <?= e(SITE_NAME) ?></h1>
  <p>Mumbai's multi-hotel booking platform for verified stays in Andheri and near the airport.</p>
</div></section>

<section class="wrap sec about">
  <div class="two-col">
    <div>
      <div class="kick">Our story</div>
      <h2 class="h2">One place to compare and book trusted hotels</h2>
      <p class="txt"><?= e(SITE_NAME) ?> brings together verified partner hotels in Andheri on one booking platform. Instead of calling hotel after hotel, you can compare rooms and prices, see each hotel's address, check-in times and cancellation policy, and book online in minutes.</p>
      <p class="txt">Whether you are catching an early flight, visiting MIDC or SEEPZ for work, or travelling with family, we help you find a clean, comfortable room close to where you need to be.</p>
    </div>
    <div class="stat-grid">
      <div><b><?= count(hotels()) ?>+</b><span>Verified partner hotels</span></div>
      <div><b>✈</b><span>Stays near Mumbai Airport</span></div>
      <div><b>₹0</b><span>Hidden charges</span></div>
      <div><b>🔒</b><span>Razorpay secure payments</span></div>
    </div>
  </div>
</section>

<section class="wrap sec">
  <div class="why">
    <div class="w"><div class="ic c1">💰</div><b>Best Price Guarantee</b><span>Direct rates from partner hotels — no middle-man markup.</span></div>
    <div class="w"><div class="ic c2">🛡</div><b>Verified Hotels Only</b><span>Every property checked for address, rooms and photos.</span></div>
    <div class="w"><div class="ic c3">🔒</div><b>Secure Payments</b><span>Razorpay encrypted checkout with UPI, cards &amp; wallets.</span></div>
    <div class="w"><div class="ic c4">↩</div><b>Clear Cancellation</b><span>Hotel-specific policy shown before you pay.</span></div>
  </div>
</section>

<?php render_cta(); ?>
<?php require __DIR__ . '/includes/footer.php'; ?>
