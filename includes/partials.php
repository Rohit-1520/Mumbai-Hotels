<?php
/** Reusable UI blocks */

function render_hotel_card(array $h, string $qs = ''): void
{
    $link = url('hotel.php?slug=' . urlencode($h['slug']) . ($qs ? '&' . $qs : ''));
    $free = in_array('free-cancel', $h['tags'], true);
    $count = max(1, count($h['images']));
    ?>
    <article class="card">
      <a href="<?= e($link) ?>" class="img" style="<?= hotel_bg($h) ?>">
        <?php if (empty($h['images'])): ?><span class="ph">Hotel photo</span><?php endif; ?>
        <span class="badge"><?= e($h['badge']) ?></span>
        <span class="dots"><?php for ($i = 0; $i < min(4, max(4, $count)); $i++): ?><i></i><?php endfor; ?></span>
      </a>
      <button class="heart" data-fav="<?= e($h['slug']) ?>" aria-label="Save">♡</button>
      <div class="cb">
        <div class="row"><h3><a href="<?= e($link) ?>"><?= e($h['name']) ?></a></h3><span class="stars"><?= stars($h['stars']) ?></span></div>
        <div class="loc">📍 <?= e($h['locality']) ?></div>
        <div class="am"><?php foreach (array_slice($h['amenities'], 0, 4) as $a): ?><span><?= e($a) ?></span><?php endforeach; ?></div>
        <div class="row end">
          <div class="price"><small>Starting from</small><b><?= inr($h['price']) ?> <span>/ night</span></b>
            <?php if ($free): ?><div class="free">✓ Free cancellation*</div><?php endif; ?></div>
          <a class="btn pri" href="<?= e($link) ?>">Book Now</a>
        </div>
      </div>
    </article>
    <?php
}

function render_search_box(array $v = [], bool $compact = false): void
{
    [$in, $out] = default_dates();
    $q = $v['q'] ?? '';
    $near = $v['near'] ?? '';
    $guests = (int)($v['guests'] ?? ($_GET['guests'] ?? 2));
    $rooms = (int)($v['rooms'] ?? ($_GET['rooms'] ?? 1));
    ?>
    <form class="search<?= $compact ? ' compact' : '' ?>" action="<?= e(url('hotels.php')) ?>" method="get" id="searchbox">
      <?php if (!$compact): ?>
      <div class="tabs" role="tablist">
        <button type="button" class="tab <?= $near === '' ? 'on' : '' ?>" data-near="">🏨 Hotels</button>
        <button type="button" class="tab <?= $near === 'airport' ? 'on' : '' ?>" data-near="airport">✈ Near Airport</button>
        <button type="button" class="tab <?= $near === 'metro' ? 'on' : '' ?>" data-near="metro">🚇 Near Metro</button>
      </div>
      <?php endif; ?>
      <input type="hidden" name="near" value="<?= e($near) ?>" id="near">
      <div class="fields">
        <label class="f f-where"><span>Where</span>
          <input type="text" name="q" value="<?= e($q) ?>" placeholder="📍 Area or hotel name" list="areas" autocomplete="off">
        </label>
        <label class="f"><span>Check-in</span><input type="date" name="checkin" value="<?= e($in) ?>" min="<?= date('Y-m-d') ?>" id="checkin"></label>
        <label class="f"><span>Check-out</span><input type="date" name="checkout" value="<?= e($out) ?>" min="<?= date('Y-m-d', strtotime('+1 day')) ?>" id="checkout"></label>
        <label class="f"><span>Guests &amp; Rooms</span>
          <div class="gr">
            <select name="guests" aria-label="Guests"><?php for ($i = 1; $i <= 6; $i++): ?><option value="<?= $i ?>" <?= $i === $guests ? 'selected' : '' ?>><?= $i ?> Guest<?= $i > 1 ? 's' : '' ?></option><?php endfor; ?></select>
            <select name="rooms" aria-label="Rooms"><?php for ($i = 1; $i <= 4; $i++): ?><option value="<?= $i ?>" <?= $i === $rooms ? 'selected' : '' ?>><?= $i ?> Room<?= $i > 1 ? 's' : '' ?></option><?php endfor; ?></select>
          </div>
        </label>
        <button class="btn pri go" type="submit">Search Hotels →</button>
      </div>
      <datalist id="areas">
        <?php foreach (['Andheri East', 'Andheri West', 'Marol', 'Chakala', 'Juhu', 'Powai', 'BKC', 'Goregaon East', 'Jogeshwari', 'Vile Parle', 'Lokhandwala'] as $a): ?><option value="<?= e($a) ?>"><?php endforeach; ?>
        <?php foreach (hotels() as $h): ?><option value="<?= e($h['name']) ?>"><?php endforeach; ?>
      </datalist>
      <?php if (!$compact): ?>
      <div class="chips">
        <span class="l">Popular:</span>
        <a class="chip hot" href="<?= e(url('hotels.php?near=airport')) ?>">✈ Near T2 Airport</a>
        <a class="chip" href="<?= e(url('hotels.php?q=Andheri+East')) ?>">Andheri East</a>
        <a class="chip" href="<?= e(url('hotels.php?q=Andheri+West')) ?>">Andheri West</a>
        <a class="chip" href="<?= e(url('hotels.php?q=Marol')) ?>">Marol</a>
        <a class="chip" href="<?= e(url('hotels.php?near=metro')) ?>">Chakala Metro</a>
        <a class="chip" href="<?= e(url('hotels.php?q=Juhu')) ?>">Juhu</a>
        <a class="chip" href="<?= e(url('hotels.php?q=Powai')) ?>">Powai</a>
        <a class="chip" href="<?= e(url('hotels.php?q=BKC')) ?>">BKC</a>
        <a class="chip" href="<?= e(url('hotels.php?max=2500')) ?>">Under ₹2,500</a>
      </div>
      <?php endif; ?>
    </form>
    <?php
}

function render_cta(): void
{ ?>
  <div class="wrap cta">
    <div><h2>Ready to find your stay?</h2><p>Compare verified hotels near Mumbai Airport &amp; Andheri — book in under a minute.</p></div>
    <a class="btn white" href="<?= e(url('hotels.php')) ?>">Browse all hotels →</a>
  </div>
<?php }
