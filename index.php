<?php
require __DIR__ . '/includes/functions.php';
require __DIR__ . '/includes/partials.php';
$active = 'home';
$locations = require __DIR__ . '/data/locations.php';
$faqs = require __DIR__ . '/data/faqs.php';
$featured = hotels();
$tab = $_GET['f'] ?? 'all';
require __DIR__ . '/includes/header.php';
?>

<section class="hero">
  <svg class="skyline" viewBox="0 0 1440 240" preserveAspectRatio="none" aria-hidden="true"><path fill="#0b1e34" d="M0 240V170h60v-40h30v40h40V90h20V60h10v30h20v150h30V140h50v-30h20v130h40V120h30V70h14v50h26v120h40v-90h60v-50h30v140h40V100h20V40h12v60h30v140h50v-80h40v-40h50v120h30V130h60v110h40V80h20V50h10v30h30v160h40v-90h50v90h40V110h30v-30h30v160h40v-70h60v70h40V140h50v100h30v-60h40v60h30v-90h40v90h40V160h40v80z"/></svg>
  <div class="wrap hero-in">
    <span class="pill"><b></b> Verified partner hotels in Andheri &amp; near Mumbai Airport</span>
    <h1>Find your perfect stay in <span>Mumbai</span> — in under 60 seconds.</h1>
    <p>Compare verified hotels near the airport, metro &amp; business hubs. Real-time prices, instant confirmation, transparent cancellation.</p>
  </div>
</section>

<div class="wrap search-wrap"><?php render_search_box(); ?></div>

<div class="wrap trust">
  <div class="t"><div class="ic c1">💰</div><div><b>Best Price Guarantee</b><span>Direct partner rates</span></div></div>
  <div class="t"><div class="ic c2">🔒</div><div><b>Secure Booking</b><span>Razorpay encrypted checkout</span></div></div>
  <div class="t"><div class="ic c3">↩</div><div><b>Easy Cancellation</b><span>Policy shown before you pay</span></div></div>
  <div class="t"><div class="ic c4">⚡</div><div><b>Instant Confirmation</b><span>Voucher on email &amp; SMS</span></div></div>
</div>

<section class="wrap sec" id="featured">
  <div class="sh">
    <div><div class="kick">Featured stays</div><h2>Top hotels in Andheri</h2><p>Hand-picked, verified 3-star properties close to the airport and metro.</p></div>
    <a class="link" href="hotels.php">View all hotels →</a>
  </div>
  <div class="fbar" id="ffilter">
    <button class="fb on" data-f="all">All</button>
    <button class="fb" data-f="Andheri East">Andheri East</button>
    <button class="fb" data-f="Andheri West">Andheri West</button>
    <button class="fb" data-f="airport">Near Airport</button>
    <a class="fb r" href="hotels.php?sort=price_asc">Sort: Price low → high ▾</a>
  </div>
  <div class="grid" id="fgrid">
    <?php foreach ($featured as $h): ?>
      <div class="gi" data-area="<?= e($h['area']) ?>" data-tags="<?= e(implode(' ', $h['tags'])) ?>"><?php render_hotel_card($h); ?></div>
    <?php endforeach; ?>
  </div>
</section>

<section class="wrap sec" id="locations">
  <div class="sh">
    <div><div class="kick">Explore by location</div><h2>Stay close to where you need to be</h2><p>Pick an area — or tap a price on the map to open the hotel.</p></div>
    <a class="link" href="hotels.php">All locations →</a>
  </div>
  <div class="areas">
    <div class="map">
      <svg viewBox="0 0 700 420" preserveAspectRatio="none" aria-hidden="true"><path d="M0 0h140c30 80-20 160 10 240s-10 120 0 180H0z" fill="#cfe0ec"/><path d="M200 0 C260 120 240 260 320 420" stroke="#fff" stroke-width="14" fill="none"/><path d="M0 230 C200 210 420 250 700 200" stroke="#fff" stroke-width="10" fill="none"/><path d="M420 0 C430 150 470 280 520 420" stroke="#ffd7c7" stroke-width="8" fill="none"/><path d="M0 300 C250 290 450 320 700 290" stroke="#c7d6f5" stroke-width="6" stroke-dasharray="14 8" fill="none"/></svg>
      <span class="pin o" style="left:63%;top:34%">✈ Airport T2</span>
      <?php
      // Approximate pin positions on the illustrated map (percent). Adjust as needed.
      $pins = ['uma-residency' => [42, 58], 'ar-residency' => [24, 44], 'ark-residency' => [20, 20], 'lucky-galaxy-hotel' => [70, 56], 'aai-om-residency' => [52, 72], 'byland-international' => [36, 80]];
      foreach (hotels() as $h): if (!isset($pins[$h['slug']])) continue; [$x, $y] = $pins[$h['slug']]; ?>
        <a class="pin" style="left:<?= $x ?>%;top:<?= $y ?>%" href="hotel.php?slug=<?= e($h['slug']) ?>" title="<?= e($h['name']) ?>"><?= inr($h['price']) ?></a>
      <?php endforeach; ?>
      <span class="maptag">🗺 Tap a price to open the hotel</span>
    </div>
    <div class="alist">
      <?php foreach ($locations as $l):
        $qs = http_build_query(array_filter(['q' => $l['q'], 'near' => $l['near'] ?? ''])); ?>
        <a class="ac<?= !empty($l['big']) ? ' big' : '' ?>" href="hotels.php?<?= e($qs) ?>">
          <div><b><?= !empty($l['big']) ? '✈ ' : '' ?><?= e($l['name']) ?></b><span><?= e($l['sub']) ?></span></div><i>→</i>
        </a>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<div class="wrap">
  <div class="how">
    <div><div class="kick">How it works</div><h2>Book in 3 simple steps</h2><p>No calls, no hidden charges. The total you see is the total you pay.</p></div>
    <div class="steps">
      <div class="st"><div class="n">01</div><b>🔍 Search &amp; compare</b><span>Filter by area, price, airport distance and amenities.</span></div>
      <div class="st"><div class="n">02</div><b>🛏 Pick your room</b><span>See photos, room types, check-in time &amp; cancellation policy.</span></div>
      <div class="st"><div class="n">03</div><b>✅ Pay &amp; relax</b><span>UPI, cards or netbanking via Razorpay. Instant voucher.</span></div>
    </div>
  </div>
</div>

<section class="wrap sec">
  <div class="sh"><div><div class="kick">Why <?= e(SITE_NAME) ?></div><h2>Booking made honest &amp; easy</h2></div></div>
  <div class="why">
    <div class="w"><div class="ic c1">💰</div><b>Best Price Guarantee</b><span>Direct rates from partner hotels — no middle-man markup.</span></div>
    <div class="w"><div class="ic c2">🛡</div><b>Verified Hotels Only</b><span>Every property checked for address, rooms and photos.</span></div>
    <div class="w"><div class="ic c3">🔒</div><b>Secure Payments</b><span>Razorpay encrypted checkout with UPI, cards &amp; wallets.</span></div>
    <div class="w"><div class="ic c4">↩</div><b>Clear Cancellation</b><span>Hotel-specific policy shown before you pay.</span></div>
  </div>
</section>

<section class="wrap sec">
  <div class="faqw">
    <div>
      <div class="kick">FAQ</div><h2 class="h2">Questions? We've got answers.</h2>
      <div class="helpbox"><b>Need help booking?</b><p>Talk to our team for group bookings, corporate stays or special requests.</p>
        <a class="btn wa" href="<?= e(wa_link('Hi, I need help with a hotel booking')) ?>" target="_blank" rel="noopener">💬 WhatsApp us</a>
        <a class="btn ghost" href="tel:<?= e(CONTACT_PHONE) ?>">📞 <?= e(CONTACT_PHONE_DISPLAY) ?></a></div>
    </div>
    <div class="faq">
      <?php foreach ($faqs as $i => $f): ?>
        <details <?= $i === 0 ? 'open' : '' ?>><summary><?= e($f['q']) ?></summary><p><?= e($f['a']) ?></p></details>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<?php render_cta(); ?>

<?php require __DIR__ . '/includes/footer.php'; ?>
