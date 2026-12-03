<?php
require __DIR__ . '/includes/functions.php';

$ref = preg_replace('/[^A-Z0-9]/', '', (string)($_GET['ref'] ?? ''));
// Only show the booking to the visitor who made it (same session)
if (!$ref || ($_SESSION['last_booking'] ?? '') !== $ref || !is_file(__DIR__ . "/storage/bookings/$ref.json")) {
    header('Location: index.php'); exit;
}
$b = json_decode(file_get_contents(__DIR__ . "/storage/bookings/$ref.json"), true);
$paid = $b['status'] === 'paid';
$failed = $b['status'] === 'payment_failed';
$page_title = 'Booking ' . $ref . ' | ' . SITE_NAME;
require __DIR__ . '/includes/header.php';
?>
<section class="wrap confirm">
  <div class="panel center">
    <div class="big"><?= $failed ? '⚠️' : '✅' ?></div>
    <h1><?= $paid ? 'Booking confirmed!' : ($failed ? 'Payment not completed' : 'Booking request received!') ?></h1>
    <p class="lead">
      <?php if ($paid): ?>Your voucher has been sent to <b><?= e($b['email']) ?></b>.
      <?php elseif ($failed): ?>We could not verify your payment. If money was deducted, contact us with your reference.
      <?php else: ?>Our team will call / WhatsApp you on <b><?= e($b['phone']) ?></b> shortly to confirm availability and payment.<?php endif; ?>
    </p>
    <div class="refbox">Reference <b><?= e($b['ref']) ?></b></div>
    <dl class="sum wide">
      <dt>Hotel</dt><dd><?= e($b['hotel']) ?></dd>
      <dt>Room</dt><dd><?= e($b['room']) ?> × <?= (int)$b['rooms'] ?></dd>
      <dt>Dates</dt><dd><?= nice_date($b['checkin']) ?> → <?= nice_date($b['checkout']) ?> (<?= (int)$b['nights'] ?> night<?= $b['nights'] > 1 ? 's' : '' ?>)</dd>
      <dt>Guests</dt><dd><?= (int)$b['guests'] ?></dd>
      <dt>Total</dt><dd><b><?= inr($b['amount']) ?></b></dd>
    </dl>
    <a class="btn wa" href="<?= e(wa_link('Hi, my booking reference is ' . $b['ref'])) ?>" target="_blank" rel="noopener">💬 WhatsApp us</a>
    <a class="btn ghost" href="index.php">Back to home</a>
  </div>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
