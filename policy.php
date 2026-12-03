<?php
require __DIR__ . '/includes/functions.php';

/**
 * Policy pages. These are placeholder texts – replace them with your current
 * Terms, Privacy and Cancellation policy wording (ideally reviewed by your legal advisor).
 */
$pages = [
    'terms' => ['Terms & Conditions', [
        'Bookings made on ' . SITE_NAME . ' are subject to availability and confirmation by the partner hotel.',
        'Guests must carry a valid government photo ID at check-in. Hotels may refuse check-in without valid ID.',
        'Room rates, taxes and inclusions are shown on the booking page before payment.',
        'Hotel-specific rules (check-in time, occupancy, local ID, couples policy) apply and are shown on each hotel page.',
    ]],
    'privacy' => ['Privacy Policy', [
        'We collect your name, phone number and email only to process your booking and contact you about it.',
        'Payments are processed by Razorpay. We do not store your card or bank details.',
        'We share guest details only with the hotel you book.',
        'To request deletion of your data, email ' . CONTACT_EMAIL . '.',
    ]],
    'cancellation' => ['Cancellation Policy', [
        'Each hotel has its own cancellation policy, which is shown on the hotel page before you book.',
        'Where free cancellation is offered, cancel within the stated time before check-in for a full refund.',
        'Refunds are processed to the original payment method, usually within 5–7 working days.',
        'To cancel, contact us on ' . CONTACT_PHONE_DISPLAY . ' or ' . CONTACT_EMAIL . ' with your booking reference.',
    ]],
];
$key = $_GET['p'] ?? 'terms';
if (!isset($pages[$key])) $key = 'terms';
[$title, $items] = $pages[$key];
$page_title = $title . ' | ' . SITE_NAME;
require __DIR__ . '/includes/header.php';
?>
<section class="page-head"><div class="wrap">
  <div class="crumb"><a href="index.php">Home</a> / <?= e($title) ?></div>
  <h1><?= e($title) ?></h1>
</div></section>
<section class="wrap sec narrow">
  <div class="tabs pol">
    <?php foreach ($pages as $k => $p): ?><a class="tab <?= $k === $key ? 'on' : '' ?>" href="policy.php?p=<?= $k ?>"><?= e($p[0]) ?></a><?php endforeach; ?>
  </div>
  <ul class="policy lg"><?php foreach ($items as $it): ?><li><?= e($it) ?></li><?php endforeach; ?></ul>
  <p class="muted">Last updated: <?= date('F Y') ?></p>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
