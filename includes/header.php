<?php
/** @var string $page_title */
/** @var string $active */
$page_title = $page_title ?? SITE_NAME . ' – Find, Book & Stay in Mumbai';
$page_desc  = $page_desc ?? 'Book verified hotels in Andheri and near Mumbai Airport. Real-time prices, secure Razorpay payments and clear cancellation policies.';
$active     = $active ?? '';
?><!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($page_title) ?></title>
<meta name="description" content="<?= e($page_desc) ?>">
<meta name="theme-color" content="#0f1b2d">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Poppins:wght@600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="<?= e(url('assets/css/style.css')) ?>?v=1">
<link rel="icon" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 32 32'><rect rx='8' width='32' height='32' fill='%23ff6a3d'/><path d='M8 8h16L8 24z' fill='white'/></svg>">
</head>
<body>

<div class="strip">
  <div class="wrap">
    <span>🔒 Secure payments by Razorpay <span class="hide-sm">· Pay exactly what you see — no hidden charges</span></span>
    <span><a href="tel:<?= e(CONTACT_PHONE) ?>">📞 <b><?= e(CONTACT_PHONE_DISPLAY) ?></b></a><span class="hide-sm"> · <a href="mailto:<?= e(CONTACT_EMAIL) ?>">✉ <?= e(CONTACT_EMAIL) ?></a></span></span>
  </div>
</div>

<header class="nav" id="nav">
  <div class="wrap nav-in">
    <a class="logo" href="<?= e(url('index.php')) ?>"><i>◥</i><div><?= e(SITE_NAME) ?><small><?= e(SITE_TAGLINE) ?></small></div></a>
    <nav class="menu" id="menu">
      <a href="<?= e(url('index.php')) ?>" class="<?= $active === 'home' ? 'on' : '' ?>">Home</a>
      <a href="<?= e(url('hotels.php')) ?>" class="<?= $active === 'hotels' ? 'on' : '' ?>">Hotels</a>
      <a href="<?= e(url('hotels.php?near=airport')) ?>" class="<?= $active === 'airport' ? 'on' : '' ?>">Near Airport</a>
      <a href="<?= e(url('index.php#locations')) ?>">Areas</a>
      <a href="<?= e(url('about.php')) ?>" class="<?= $active === 'about' ? 'on' : '' ?>">About</a>
      <a href="<?= e(url('faq.php')) ?>" class="<?= $active === 'faq' ? 'on' : '' ?>">FAQ</a>
      <a href="<?= e(url('contact.php')) ?>" class="<?= $active === 'contact' ? 'on' : '' ?>">Contact</a>
    </nav>
    <div class="nav-r">
      <a class="btn ghost hide-sm" href="tel:<?= e(CONTACT_PHONE) ?>">📞 Call us</a>
      <a class="btn dark hide-sm" href="<?= e(url('hotels.php')) ?>">Book a Hotel</a>
      <button class="burger" id="burger" aria-label="Open menu"><span></span><span></span><span></span></button>
    </div>
  </div>
</header>

<main>
