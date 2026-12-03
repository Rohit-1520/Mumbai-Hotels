<?php $__locs = require __DIR__ . '/../data/locations.php'; ?>
</main>

<footer class="footer">
  <div class="wrap">
    <div class="fg">
      <div>
        <a class="logo light" href="<?= e(url('index.php')) ?>"><i>◥</i><div><?= e(SITE_NAME) ?><small><?= e(SITE_TAGLINE) ?></small></div></a>
        <p>Verified partner hotels in Andheri and near Mumbai Airport, on one simple booking platform.</p>
        <p class="fc">
          <a href="tel:<?= e(CONTACT_PHONE) ?>">📞 <?= e(CONTACT_PHONE_DISPLAY) ?></a><br>
          <a href="mailto:<?= e(CONTACT_EMAIL) ?>">✉ <?= e(CONTACT_EMAIL) ?></a><br>
          📍 <?= e(CONTACT_ADDRESS) ?>
        </p>
      </div>
      <div><h4>Explore</h4><ul>
        <li><a href="<?= e(url('hotels.php')) ?>">All Hotels</a></li>
        <li><a href="<?= e(url('about.php')) ?>">About Us</a></li>
        <li><a href="<?= e(url('contact.php')) ?>">Contact Us</a></li>
        <li><a href="<?= e(url('faq.php')) ?>">FAQ</a></li>
      </ul></div>
      <div><h4>Top Locations</h4><ul>
        <?php foreach ($__locs as $l): if (!empty($l['big'])) continue; ?>
          <li><a href="<?= e(url('hotels.php?' . http_build_query(array_filter(['q' => $l['q'], 'near' => $l['near'] ?? ''])))) ?>"><?= e($l['name']) ?></a></li>
        <?php endforeach; ?>
      </ul></div>
      <div><h4>Near Metro Line 1</h4><ul>
        <?php foreach (['Airport Road', 'Chakala', 'Marol Naka', 'Andheri', 'Versova', 'WEH'] as $m): ?>
          <li><a href="<?= e(url('hotels.php?near=metro')) ?>"><?= e($m) ?></a></li>
        <?php endforeach; ?>
      </ul></div>
      <div><h4>Policies</h4><ul>
        <li><a href="<?= e(url('policy.php?p=terms')) ?>">Terms &amp; Conditions</a></li>
        <li><a href="<?= e(url('policy.php?p=privacy')) ?>">Privacy Policy</a></li>
        <li><a href="<?= e(url('policy.php?p=cancellation')) ?>">Cancellation Policy</a></li>
      </ul>
      <h4 class="mt">We accept</h4><p>UPI · Visa · Mastercard · RuPay · Netbanking</p></div>
    </div>
    <div class="fb2"><span>© <?= date('Y') ?> <?= e(SITE_NAME) ?>. All rights reserved.</span><span>🔒 Secure payments powered by Razorpay</span></div>
  </div>
</footer>

<!-- Floating WhatsApp + Call -->
<div class="fab">
  <a href="<?= e(wa_link('Hi, I want to book a hotel in Mumbai')) ?>" target="_blank" rel="noopener" class="fab-wa" aria-label="WhatsApp">💬</a>
  <a href="tel:<?= e(CONTACT_PHONE) ?>" class="fab-call" aria-label="Call">📞</a>
</div>

<!-- Mobile bottom navigation -->
<nav class="bnav">
  <a href="<?= e(url('index.php')) ?>" class="<?= ($active ?? '') === 'home' ? 'on' : '' ?>"><i>🏠</i>Home</a>
  <a href="<?= e(url('hotels.php')) ?>" class="<?= in_array($active ?? '', ['hotels', 'airport']) ? 'on' : '' ?>"><i>🔍</i>Hotels</a>
  <a href="<?= e(wa_link()) ?>" target="_blank" rel="noopener"><i>💬</i>WhatsApp</a>
  <a href="<?= e(url('faq.php')) ?>" class="<?= ($active ?? '') === 'faq' ? 'on' : '' ?>"><i>❓</i>FAQ</a>
  <a href="<?= e(url('contact.php')) ?>" class="<?= ($active ?? '') === 'contact' ? 'on' : '' ?>"><i>👤</i>Contact</a>
</nav>

<script src="<?= e(url('assets/js/main.js')) ?>?v=1"></script>
<?php if (!empty($extra_js)) echo $extra_js; ?>
</body>
</html>
