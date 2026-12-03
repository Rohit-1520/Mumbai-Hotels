<?php
require __DIR__ . '/includes/functions.php';
require __DIR__ . '/includes/partials.php';

$h = find_hotel($_GET['slug'] ?? '');
if (!$h) {
    http_response_code(404);
    $page_title = 'Hotel not found | ' . SITE_NAME;
    require __DIR__ . '/includes/header.php';
    echo '<section class="wrap empty" style="margin:80px auto"><div class="big">🏨</div><h3>Hotel not found</h3><p>This hotel may have been removed.</p><a class="btn pri" href="hotels.php">See all hotels</a></section>';
    require __DIR__ . '/includes/footer.php';
    exit;
}

[$in, $out] = default_dates();
$guests = max(1, min(6, (int)($_GET['guests'] ?? 2)));
$rooms  = max(1, min(4, (int)($_GET['rooms'] ?? 1)));
$n = nights($in, $out);
$sel = 0;
$active = 'hotels';
$page_title = $h['name'] . ', ' . $h['locality'] . ' – from ' . inr($h['price']) . ' | ' . SITE_NAME;
$page_desc = $h['description'];
$photos = max(1, count($h['images']));
$free = in_array('free-cancel', $h['tags'], true);
require __DIR__ . '/includes/header.php';
?>

<div class="wrap crumb pt"><a href="index.php">Home</a> / <a href="hotels.php">Hotels</a> / <a href="hotels.php?q=<?= urlencode($h['area']) ?>"><?= e($h['area']) ?></a> / <?= e($h['name']) ?></div>

<section class="wrap gallery">
  <div class="g-main" style="<?= hotel_bg($h, 0) ?>"><?php if (!$h['images']): ?><span class="ph">Hotel photo</span><?php endif; ?><span class="cnt"><?= $h['images'] ? "1 / $photos photos" : "📷 Photos coming soon" ?></span></div>
  <div class="g-side">
    <?php for ($i = 1; $i <= 4; $i++): ?>
      <div style="<?= !empty($h['images'][$i]) ? hotel_bg($h, $i) : 'background:linear-gradient(' . (135 + $i * 20) . 'deg,' . $h['colors'][0] . ',' . $h['colors'][1] . ')' ?>"><?php if (empty($h['images'][$i])): ?><span class="ph">Photo</span><?php endif; ?></div>
    <?php endfor; ?>
  </div>
</section>

<section class="wrap detail">
  <div class="d-main">
    <div class="row"><h1><?= e($h['name']) ?></h1><span class="stars lg"><?= stars($h['stars']) ?></span></div>
    <p class="loc">📍 <?= e($h['locality']) ?> · <a href="<?= e($h['map']) ?>" target="_blank" rel="noopener">View on map</a></p>

    <div class="hl">
      <div>🕑 Check-in <?= e($h['checkin']) ?><span>Check-out <?= e($h['checkout']) ?></span></div>
      <div>✈ <?= e($h['airport_km']) ?> km<span>to Mumbai Airport</span></div>
      <div>↩ <?= $free ? 'Free cancellation' : 'Cancellation policy' ?><span><?= $free ? 'till ' . (int)$h['free_cancel_hours'] . ' hrs before check-in*' : 'see policy below' ?></span></div>
      <div>⭐ <?= (int)$h['stars'] ?>-star hotel<span>Verified partner</span></div>
    </div>

    <h2 class="h3">About this hotel</h2>
    <p class="txt"><?= e($h['description']) ?></p>

    <h2 class="h3">Amenities</h2>
    <div class="am lg"><?php foreach ($h['amenities'] as $a): ?><span>✓ <?= e($a) ?></span><?php endforeach; ?></div>

    <h2 class="h3" id="rooms">Choose your room</h2>
    <form action="booking.php" method="get" id="roomForm">
      <input type="hidden" name="slug" value="<?= e($h['slug']) ?>">
      <div class="dates-inline">
        <label>Check-in<input type="date" name="checkin" id="checkin" value="<?= e($in) ?>" min="<?= date('Y-m-d') ?>"></label>
        <label>Check-out<input type="date" name="checkout" id="checkout" value="<?= e($out) ?>" min="<?= date('Y-m-d', strtotime('+1 day')) ?>"></label>
        <label>Guests<select name="guests"><?php for ($i = 1; $i <= 6; $i++): ?><option <?= $i === $guests ? 'selected' : '' ?>><?= $i ?></option><?php endfor; ?></select></label>
        <label>Rooms<select name="rooms" id="roomsQty"><?php for ($i = 1; $i <= 4; $i++): ?><option <?= $i === $rooms ? 'selected' : '' ?>><?= $i ?></option><?php endfor; ?></select></label>
      </div>
      <?php foreach ($h['rooms'] as $i => $r): ?>
        <label class="room <?= $i === $sel ? 'sel' : '' ?>">
          <input type="radio" name="room" value="<?= $i ?>" data-price="<?= (int)$r['price'] ?>" <?= $i === $sel ? 'checked' : '' ?>>
          <div><b><?= e($r['name']) ?></b><span><?= e($r['bed']) ?> · up to <?= (int)$r['guests'] ?> guests</span></div>
          <strong><?= inr($r['price']) ?><small>/ night</small></strong>
        </label>
      <?php endforeach; ?>

      <h2 class="h3">Policies</h2>
      <ul class="policy">
        <li>Check-in from <?= e($h['checkin']) ?>, check-out by <?= e($h['checkout']) ?>.</li>
        <li>Valid government photo ID is required for all guests at check-in.</li>
        <li><?= $free ? 'Free cancellation up to ' . (int)$h['free_cancel_hours'] . ' hours before check-in.' : 'Cancellation charges as per hotel policy.' ?> <a href="policy.php?p=cancellation">Read full policy</a></li>
      </ul>

      <!-- sticky summary (sidebar on desktop, bottom bar on mobile) -->
      <div class="book-bar" id="bookBar">
        <div><small><span id="bbNights"><?= $n ?></span> night(s) · <span id="bbRooms"><?= $rooms ?></span> room(s)</small>
          <strong id="bbTotal"><?= inr($h['rooms'][$sel]['price'] * $n * $rooms) ?></strong></div>
        <button class="btn pri" type="submit">Book Now →</button>
      </div>
    </form>
  </div>

  <aside class="d-side">
    <div class="side-card">
      <small>Starting from</small>
      <div class="sp"><?= inr($h['price']) ?> <span>/ night</span></div>
      <?php if ($free): ?><div class="free">✓ Free cancellation*</div><?php endif; ?>
      <a class="btn pri full" href="#rooms">Select room</a>
      <a class="btn wa full" href="<?= e(wa_link('Hi, I want to book ' . $h['name'] . ' from ' . $in . ' to ' . $out)) ?>" target="_blank" rel="noopener">💬 Book on WhatsApp</a>
      <a class="btn ghost full" href="tel:<?= e(CONTACT_PHONE) ?>">📞 <?= e(CONTACT_PHONE_DISPLAY) ?></a>
      <ul class="ticks"><li>🔒 Secure Razorpay payment</li><li>⚡ Instant confirmation</li><li>💰 No hidden charges</li></ul>
    </div>
  </aside>
</section>

<?php
$others = array_slice(array_values(array_filter(hotels(), fn($x) => $x['slug'] !== $h['slug'] && $x['area'] === $h['area'])), 0, 3);
if ($others): ?>
<section class="wrap sec">
  <div class="sh"><div><div class="kick">Similar stays</div><h2>More hotels in <?= e($h['area']) ?></h2></div><a class="link" href="hotels.php?q=<?= urlencode($h['area']) ?>">View all →</a></div>
  <div class="grid"><?php foreach ($others as $o) render_hotel_card($o); ?></div>
</section>
<?php endif; ?>

<?php
$schema = [
    '@context' => 'https://schema.org', '@type' => 'Hotel', 'name' => $h['name'],
    'address' => ['@type' => 'PostalAddress', 'addressLocality' => $h['locality'], 'addressRegion' => 'Maharashtra', 'addressCountry' => 'IN'],
    'starRating' => ['@type' => 'Rating', 'ratingValue' => $h['stars']],
    'priceRange' => 'From ' . inr($h['price']), 'amenityFeature' => array_map(fn($a) => ['@type' => 'LocationFeatureSpecification', 'name' => $a, 'value' => true], $h['amenities']),
];
$extra_js = '<script type="application/ld+json">' . json_encode($schema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) . '</script>';
require __DIR__ . '/includes/footer.php';
