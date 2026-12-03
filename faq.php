<?php
require __DIR__ . '/includes/functions.php';
require __DIR__ . '/includes/partials.php';
$active = 'faq';
$faqs = require __DIR__ . '/data/faqs.php';
$page_title = 'FAQ | ' . SITE_NAME;
require __DIR__ . '/includes/header.php';
?>
<section class="page-head"><div class="wrap">
  <div class="crumb"><a href="index.php">Home</a> / FAQ</div>
  <h1>Frequently asked questions</h1>
  <p>Everything you need to know about booking with <?= e(SITE_NAME) ?>.</p>
</div></section>

<section class="wrap sec">
  <div class="faqw">
    <div class="faq">
      <?php foreach ($faqs as $i => $f): ?>
        <details <?= $i === 0 ? 'open' : '' ?>><summary><?= e($f['q']) ?></summary><p><?= e($f['a']) ?></p></details>
      <?php endforeach; ?>
    </div>
    <div>
      <div class="helpbox"><b>Still have a question?</b><p>Our team replies quickly on WhatsApp and phone.</p>
        <a class="btn wa" href="<?= e(wa_link('Hi, I have a question')) ?>" target="_blank" rel="noopener">💬 WhatsApp us</a>
        <a class="btn ghost" href="tel:<?= e(CONTACT_PHONE) ?>">📞 <?= e(CONTACT_PHONE_DISPLAY) ?></a></div>
    </div>
  </div>
</section>
<?php
$schema = ['@context' => 'https://schema.org', '@type' => 'FAQPage', 'mainEntity' => array_map(fn($f) => ['@type' => 'Question', 'name' => $f['q'], 'acceptedAnswer' => ['@type' => 'Answer', 'text' => $f['a']]], $faqs)];
$extra_js = '<script type="application/ld+json">' . json_encode($schema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) . '</script>';
render_cta();
require __DIR__ . '/includes/footer.php';
