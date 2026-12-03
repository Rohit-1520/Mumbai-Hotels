<?php
require __DIR__ . '/includes/functions.php';

$src = $_SERVER['REQUEST_METHOD'] === 'POST' ? $_POST : $_GET;
$h = find_hotel($src['slug'] ?? '');
if (!$h) { header('Location: hotels.php'); exit; }

$in  = valid_date($src['checkin'] ?? '') ?? date('Y-m-d');
$out = valid_date($src['checkout'] ?? '') ?? date('Y-m-d', strtotime($in . ' +1 day'));
if ($in < date('Y-m-d')) $in = date('Y-m-d');
if ($out <= $in) $out = date('Y-m-d', strtotime($in . ' +1 day'));
$ri = (int)($src['room'] ?? 0);
if (!isset($h['rooms'][$ri])) $ri = 0;
$room   = $h['rooms'][$ri];
$guests = max(1, min(6, (int)($src['guests'] ?? 2)));
$rooms  = max(1, min(4, (int)($src['rooms'] ?? 1)));
$n      = nights($in, $out);
$base   = $room['price'] * $n * $rooms;
$tax    = (int)round($base * TAX_PERCENT / 100);
$total  = $base + $tax;
$razorpay_on = RAZORPAY_KEY_ID !== '' && RAZORPAY_KEY_SECRET !== '';

$errors = [];
$old = ['name' => '', 'phone' => '', 'email' => '', 'notes' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($old as $k => $_) $old[$k] = trim((string)($_POST[$k] ?? ''));
    if (!csrf_ok()) $errors[] = 'Your session expired. Please submit again.';
    if (mb_strlen($old['name']) < 2) $errors[] = 'Please enter your full name.';
    if (!preg_match('/^[6-9]\d{9}$/', preg_replace('/\D/', '', preg_replace('/^\+?91/', '', $old['phone'])))) $errors[] = 'Please enter a valid 10-digit mobile number.';
    if (!filter_var($old['email'], FILTER_VALIDATE_EMAIL)) $errors[] = 'Please enter a valid email address.';
    if (!empty($_POST['website'])) $errors[] = 'Spam detected.'; // honeypot

    if (!$errors) {
        $ref = 'HM' . date('ymd') . strtoupper(bin2hex(random_bytes(2)));
        $booking = [
            'ref' => $ref, 'created' => date('Y-m-d H:i:s'), 'status' => $razorpay_on ? 'pending_payment' : 'request',
            'hotel' => $h['name'], 'slug' => $h['slug'], 'room' => $room['name'],
            'checkin' => $in, 'checkout' => $out, 'nights' => $n, 'rooms' => $rooms, 'guests' => $guests,
            'amount' => $total, 'name' => $old['name'], 'phone' => $old['phone'], 'email' => $old['email'], 'notes' => $old['notes'],
            'razorpay_order_id' => '', 'razorpay_payment_id' => '',
        ];

        if ($razorpay_on) {
            // Create Razorpay order (amount in paise)
            $ch = curl_init('https://api.razorpay.com/v1/orders');
            curl_setopt_array($ch, [
                CURLOPT_RETURNTRANSFER => true, CURLOPT_POST => true,
                CURLOPT_USERPWD => RAZORPAY_KEY_ID . ':' . RAZORPAY_KEY_SECRET,
                CURLOPT_HTTPHEADER => ['Content-Type: application/json'],
                CURLOPT_POSTFIELDS => json_encode(['amount' => $total * 100, 'currency' => 'INR', 'receipt' => $ref]),
                CURLOPT_TIMEOUT => 20,
            ]);
            $res = json_decode((string)curl_exec($ch), true);
            curl_close($ch);
            if (empty($res['id'])) {
                $errors[] = 'Payment could not be started. Please try again or WhatsApp us.';
            } else {
                $booking['razorpay_order_id'] = $res['id'];
            }
        }

        if (!$errors) {
            if (!is_dir(__DIR__ . '/storage/bookings')) mkdir(__DIR__ . '/storage/bookings', 0750, true);
            file_put_contents(__DIR__ . "/storage/bookings/$ref.json", json_encode($booking, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
            store_row('bookings.csv', $booking);
            $_SESSION['last_booking'] = $ref;

            if (!$razorpay_on) {
                notify_admin("New booking request $ref – {$h['name']}", $booking);
                header('Location: confirmation.php?ref=' . urlencode($ref));
                exit;
            }
            $pay = $booking; // show Razorpay checkout below
        }
    }
}

$active = 'hotels';
$page_title = 'Book ' . $h['name'] . ' | ' . SITE_NAME;
require __DIR__ . '/includes/header.php';
?>

<section class="page-head sm"><div class="wrap">
  <div class="crumb"><a href="index.php">Home</a> / <a href="hotel.php?slug=<?= e($h['slug']) ?>"><?= e($h['name']) ?></a> / Booking</div>
  <h1>Complete your booking</h1>
  <div class="steps-bar"><span class="done">1 Select room</span><span class="on">2 Guest details</span><span>3 Payment &amp; confirmation</span></div>
</div></section>

<section class="wrap checkout">
  <div class="co-main">
    <?php if ($errors): ?><div class="alert"><?php foreach ($errors as $er) echo '<div>⚠ ' . e($er) . '</div>'; ?></div><?php endif; ?>

    <?php if (!empty($pay)): ?>
      <div class="panel center">
        <div class="big">🔒</div>
        <h2>Opening secure payment…</h2>
        <p>Booking reference <b><?= e($pay['ref']) ?></b>. Pay <?= inr($total) ?> to confirm your room.</p>
        <button class="btn pri" id="payBtn">Pay <?= inr($total) ?> now</button>
      </div>
      <script src="https://checkout.razorpay.com/v1/checkout.js"></script>
      <script>
        (function () {
          var opts = {
            key: <?= json_encode(RAZORPAY_KEY_ID) ?>,
            amount: <?= (int)$total * 100 ?>, currency: 'INR',
            name: <?= json_encode(SITE_NAME) ?>, description: <?= json_encode($h['name'] . ' – ' . $room['name']) ?>,
            order_id: <?= json_encode($pay['razorpay_order_id']) ?>,
            prefill: { name: <?= json_encode($pay['name']) ?>, email: <?= json_encode($pay['email']) ?>, contact: <?= json_encode($pay['phone']) ?> },
            theme: { color: '#ff6a3d' },
            handler: function (r) {
              var f = document.createElement('form'); f.method = 'post'; f.action = 'payment-verify.php';
              var d = { ref: <?= json_encode($pay['ref']) ?>, razorpay_payment_id: r.razorpay_payment_id, razorpay_order_id: r.razorpay_order_id, razorpay_signature: r.razorpay_signature };
              for (var k in d) { var i = document.createElement('input'); i.type = 'hidden'; i.name = k; i.value = d[k]; f.appendChild(i); }
              document.body.appendChild(f); f.submit();
            }
          };
          var rzp = new Razorpay(opts);
          document.getElementById('payBtn').onclick = function () { rzp.open(); };
          rzp.open();
        })();
      </script>
    <?php else: ?>
      <form method="post" class="panel" novalidate>
        <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
        <?php foreach (['slug' => $h['slug'], 'room' => $ri, 'checkin' => $in, 'checkout' => $out, 'guests' => $guests, 'rooms' => $rooms] as $k => $v): ?>
          <input type="hidden" name="<?= e($k) ?>" value="<?= e($v) ?>">
        <?php endforeach; ?>
        <div class="hp"><label>Website <input name="website" tabindex="-1" autocomplete="off"></label></div>
        <h2 class="h3">Guest details</h2>
        <div class="form-grid">
          <label class="fi full">Full name*<input name="name" value="<?= e($old['name']) ?>" required autocomplete="name" placeholder="As on your ID"></label>
          <label class="fi">Mobile number*<input name="phone" type="tel" value="<?= e($old['phone']) ?>" required autocomplete="tel" placeholder="10-digit mobile"></label>
          <label class="fi">Email*<input name="email" type="email" value="<?= e($old['email']) ?>" required autocomplete="email" placeholder="Voucher will be sent here"></label>
          <label class="fi full">Special requests (optional)<textarea name="notes" rows="3" placeholder="Early check-in, airport pickup, extra bed…"><?= e($old['notes']) ?></textarea></label>
        </div>
        <p class="muted">By continuing you agree to our <a href="policy.php?p=terms">Terms</a> and the hotel's <a href="policy.php?p=cancellation">cancellation policy</a>.</p>
        <button class="btn pri lg" type="submit"><?= $razorpay_on ? '🔒 Continue to pay ' . inr($total) : 'Confirm booking request →' ?></button>
        <?php if (!$razorpay_on): ?><p class="muted sm">Our team will call / WhatsApp you to confirm availability and share the payment link.</p><?php endif; ?>
      </form>
    <?php endif; ?>
  </div>

  <aside class="co-side">
    <div class="side-card">
      <div class="mini-h" style="<?= hotel_bg($h) ?>"></div>
      <h3><?= e($h['name']) ?></h3>
      <p class="loc">📍 <?= e($h['locality']) ?> · <span class="stars"><?= stars($h['stars']) ?></span></p>
      <dl class="sum">
        <dt>Room</dt><dd><?= e($room['name']) ?></dd>
        <dt>Check-in</dt><dd><?= nice_date($in) ?> · <?= e($h['checkin']) ?></dd>
        <dt>Check-out</dt><dd><?= nice_date($out) ?> · <?= e($h['checkout']) ?></dd>
        <dt>Guests</dt><dd><?= $guests ?> guest(s) · <?= $rooms ?> room(s)</dd>
        <dt><?= inr($room['price']) ?> × <?= $n ?> night(s) × <?= $rooms ?></dt><dd><?= inr($base) ?></dd>
        <?php if ($tax): ?><dt>Taxes (<?= TAX_PERCENT ?>%)</dt><dd><?= inr($tax) ?></dd><?php endif; ?>
      </dl>
      <div class="tot"><span>Total to pay</span><b><?= inr($total) ?></b></div>
      <a class="link sm" href="hotel.php?slug=<?= e($h['slug']) ?>&checkin=<?= e($in) ?>&checkout=<?= e($out) ?>">✎ Change room or dates</a>
    </div>
  </aside>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
