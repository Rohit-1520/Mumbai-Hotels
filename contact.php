<?php
require __DIR__ . '/includes/functions.php';
$active = 'contact';
$page_title = 'Contact Us | ' . SITE_NAME;

$sent = false;
$errors = [];
$old = ['name' => '', 'phone' => '', 'email' => '', 'message' => ''];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($old as $k => $_) $old[$k] = trim((string)($_POST[$k] ?? ''));
    if (!csrf_ok()) $errors[] = 'Your session expired. Please submit again.';
    if (mb_strlen($old['name']) < 2) $errors[] = 'Please enter your name.';
    if (!preg_match('/^\+?[\d\s-]{10,15}$/', $old['phone'])) $errors[] = 'Please enter a valid phone number.';
    if ($old['email'] !== '' && !filter_var($old['email'], FILTER_VALIDATE_EMAIL)) $errors[] = 'Please enter a valid email.';
    if (mb_strlen($old['message']) < 5) $errors[] = 'Please write a short message.';
    if (!empty($_POST['website'])) $errors[] = 'Spam detected.';
    if (!$errors) {
        $row = ['time' => date('Y-m-d H:i:s')] + $old;
        store_row('contacts.csv', $row);
        notify_admin('New contact message – ' . $old['name'], $row);
        $sent = true;
        $old = array_map(fn() => '', $old);
    }
}
require __DIR__ . '/includes/header.php';
?>
<section class="page-head"><div class="wrap">
  <div class="crumb"><a href="index.php">Home</a> / Contact</div>
  <h1>Contact us</h1>
  <p>Group bookings, corporate stays or any question — we're happy to help.</p>
</div></section>

<section class="wrap sec contact">
  <div class="two-col">
    <div class="cards">
      <a class="ccard" href="tel:<?= e(CONTACT_PHONE) ?>"><div class="ic c1">📞</div><div><b>Call us</b><span><?= e(CONTACT_PHONE_DISPLAY) ?></span></div></a>
      <a class="ccard" href="<?= e(wa_link('Hi')) ?>" target="_blank" rel="noopener"><div class="ic c2">💬</div><div><b>WhatsApp</b><span>Quick replies, 7 days a week</span></div></a>
      <a class="ccard" href="mailto:<?= e(CONTACT_EMAIL) ?>"><div class="ic c3">✉</div><div><b>Email</b><span><?= e(CONTACT_EMAIL) ?></span></div></a>
      <div class="ccard"><div class="ic c4">📍</div><div><b>Office</b><span><?= e(CONTACT_ADDRESS) ?></span></div></div>
    </div>
    <form method="post" class="panel" novalidate>
      <h2 class="h3">Send us a message</h2>
      <?php if ($sent): ?><div class="alert ok">✅ Thank you! We'll get back to you shortly.</div><?php endif; ?>
      <?php if ($errors): ?><div class="alert"><?php foreach ($errors as $er) echo '<div>⚠ ' . e($er) . '</div>'; ?></div><?php endif; ?>
      <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
      <div class="hp"><label>Website <input name="website" tabindex="-1" autocomplete="off"></label></div>
      <div class="form-grid">
        <label class="fi full">Name*<input name="name" value="<?= e($old['name']) ?>" required></label>
        <label class="fi">Phone*<input name="phone" type="tel" value="<?= e($old['phone']) ?>" required></label>
        <label class="fi">Email<input name="email" type="email" value="<?= e($old['email']) ?>"></label>
        <label class="fi full">Message*<textarea name="message" rows="5" required><?= e($old['message']) ?></textarea></label>
      </div>
      <button class="btn pri lg" type="submit">Send message →</button>
    </form>
  </div>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
