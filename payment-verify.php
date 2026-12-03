<?php
require __DIR__ . '/includes/functions.php';

$ref = preg_replace('/[^A-Z0-9]/', '', (string)($_POST['ref'] ?? ''));
$file = __DIR__ . "/storage/bookings/$ref.json";
if (!$ref || !is_file($file)) { header('Location: index.php'); exit; }

$b = json_decode(file_get_contents($file), true);
$order = (string)($_POST['razorpay_order_id'] ?? '');
$payment = (string)($_POST['razorpay_payment_id'] ?? '');
$sig = (string)($_POST['razorpay_signature'] ?? '');

$expected = hash_hmac('sha256', $order . '|' . $payment, RAZORPAY_KEY_SECRET);
if ($order === $b['razorpay_order_id'] && hash_equals($expected, $sig)) {
    $b['status'] = 'paid';
    $b['razorpay_payment_id'] = $payment;
    file_put_contents($file, json_encode($b, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
    store_row('payments.csv', ['ref' => $ref, 'time' => date('Y-m-d H:i:s'), 'payment_id' => $payment, 'amount' => $b['amount']]);
    notify_admin("PAID booking $ref – {$b['hotel']}", $b);
    @mail($b['email'], "Booking confirmed – $ref", "Hi {$b['name']},\n\nYour booking at {$b['hotel']} ({$b['room']}) from {$b['checkin']} to {$b['checkout']} is confirmed.\nAmount paid: Rs {$b['amount']}\nReference: $ref\n\nShow this email and a valid photo ID at check-in.\n\n" . SITE_NAME . "\n" . CONTACT_PHONE_DISPLAY, 'From: ' . CONTACT_EMAIL);
} else {
    $b['status'] = 'payment_failed';
    file_put_contents($file, json_encode($b, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
}
$_SESSION['last_booking'] = $ref;
header('Location: confirmation.php?ref=' . urlencode($ref));
