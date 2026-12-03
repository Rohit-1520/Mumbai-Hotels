<?php
require __DIR__ . '/includes/functions.php';
require __DIR__ . '/includes/partials.php';

$f = [
    'q'    => trim($_GET['q'] ?? ''),
    'near' => in_array($_GET['near'] ?? '', ['airport', 'metro'], true) ? $_GET['near'] : '',
    'max'  => (int)($_GET['max'] ?? 0),
    'free' => !empty($_GET['free']),
    'sort' => in_array($_GET['sort'] ?? '', ['price_asc', 'price_desc', 'airport'], true) ? $_GET['sort'] : 'price_asc',
];
$list = filter_hotels($f);
[$in, $out] = default_dates();
$guests = max(1, min(6, (int)($_GET['guests'] ?? 2)));
$rooms  = max(1, min(4, (int)($_GET['rooms'] ?? 1)));
$stay_qs = http_build_query(['checkin' => $in, 'checkout' => $out, 'guests' => $guests, 'rooms' => $rooms]);

$active = $f['near'] === 'airport' ? 'airport' : 'hotels';
$title_where = $f['q'] ?: ($f['near'] === 'airport' ? 'near Mumbai Airport' : ($f['near'] === 'metro' ? 'near Metro Line 1' : 'in Mumbai'));
$page_title = 'Hotels ' . ($f['q'] ? 'in ' . $f['q'] : $title_where) . ' | ' . SITE_NAME;

/** build link keeping current filters but changing some */
function qlink(array $f, array $change): string
{
    $p = array_merge($_GET, $change);
    $p = array_filter($p, fn($v) => $v !== '' && $v !== null && $v !== 0 && $v !== '0');
    return 'hotels.php?' . http_build_query($p);
}
require __DIR__ . '/includes/header.php';
?>

<section class="page-head">
  <div class="wrap">
    <div class="crumb"><a href="index.php">Home</a> / Hotels</div>
    <h1>Hotels <?= e($f['q'] ? 'in ' . $f['q'] : $title_where) ?></h1>
    <p><?= nice_date($in) ?> → <?= nice_date($out) ?> · <?= nights($in, $out) ?> night<?= nights($in, $out) > 1 ? 's' : '' ?> · <?= $guests ?> guest<?= $guests > 1 ? 's' : '' ?> · <?= $rooms ?> room<?= $rooms > 1 ? 's' : '' ?></p>
  </div>
</section>

<div class="wrap search-wrap tight"><?php render_search_box($f, true); ?></div>

<section class="wrap list-layout">
  <aside class="filters" id="filters">
    <div class="fh"><b>Filters</b><a href="hotels.php">Clear all</a></div>
    <div class="fgp"><h5>Location</h5>
      <a class="opt <?= $f['near'] === 'airport' ? 'on' : '' ?>" href="<?= e(qlink($f, ['near' => $f['near'] === 'airport' ? '' : 'airport'])) ?>">✈ Near Airport</a>
      <a class="opt <?= $f['near'] === 'metro' ? 'on' : '' ?>" href="<?= e(qlink($f, ['near' => $f['near'] === 'metro' ? '' : 'metro'])) ?>">🚇 Near Metro</a>
      <a class="opt <?= $f['q'] === 'Andheri East' ? 'on' : '' ?>" href="<?= e(qlink($f, ['q' => $f['q'] === 'Andheri East' ? '' : 'Andheri East'])) ?>">Andheri East</a>
      <a class="opt <?= $f['q'] === 'Andheri West' ? 'on' : '' ?>" href="<?= e(qlink($f, ['q' => $f['q'] === 'Andheri West' ? '' : 'Andheri West'])) ?>">Andheri West</a>
    </div>
    <div class="fgp"><h5>Price per night</h5>
      <?php foreach ([2300 => 'Under ₹2,300', 2500 => 'Under ₹2,500', 3000 => 'Under ₹3,000'] as $v => $lbl): ?>
        <a class="opt <?= $f['max'] === $v ? 'on' : '' ?>" href="<?= e(qlink($f, ['max' => $f['max'] === $v ? '' : $v])) ?>"><?= $lbl ?></a>
      <?php endforeach; ?>
    </div>
    <div class="fgp"><h5>Booking</h5>
      <a class="opt <?= $f['free'] ? 'on' : '' ?>" href="<?= e(qlink($f, ['free' => $f['free'] ? '' : 1])) ?>">✓ Free cancellation</a>
    </div>
    <div class="helpbox sm"><b>Need help?</b><p>Our team can book for you.</p>
      <a class="btn wa" href="<?= e(wa_link('Hi, I need help finding a hotel')) ?>" target="_blank" rel="noopener">💬 WhatsApp</a></div>
  </aside>

  <div>
    <div class="list-top">
      <span><b><?= count($list) ?></b> hotel<?= count($list) === 1 ? '' : 's' ?> found</span>
      <div class="lt-r">
        <button class="btn ghost sm show-sm" id="openFilters">⚙ Filters</button>
        <form method="get" class="sortf">
          <?php foreach ($_GET as $k => $v): if ($k === 'sort' || is_array($v)) continue; ?><input type="hidden" name="<?= e($k) ?>" value="<?= e($v) ?>"><?php endforeach; ?>
          <select name="sort" onchange="this.form.submit()" aria-label="Sort">
            <option value="price_asc" <?= $f['sort'] === 'price_asc' ? 'selected' : '' ?>>Sort: Price low → high</option>
            <option value="price_desc" <?= $f['sort'] === 'price_desc' ? 'selected' : '' ?>>Sort: Price high → low</option>
            <option value="airport" <?= $f['sort'] === 'airport' ? 'selected' : '' ?>>Sort: Nearest to airport</option>
          </select>
        </form>
      </div>
    </div>

    <?php if (!$list): ?>
      <div class="empty">
        <div class="big">🔍</div>
        <h3>No hotels match these filters</h3>
        <p>We currently list verified hotels in Andheri and near the airport. Try clearing a filter — or WhatsApp us and we'll find you a room.</p>
        <a class="btn pri" href="hotels.php">Show all hotels</a>
        <a class="btn ghost" href="<?= e(wa_link('Hi, I am looking for a hotel in ' . $f['q'])) ?>" target="_blank" rel="noopener">💬 WhatsApp us</a>
      </div>
    <?php else: ?>
      <div class="grid g2">
        <?php foreach ($list as $h) render_hotel_card($h, $stay_qs); ?>
      </div>
    <?php endif; ?>
  </div>
</section>

<?php render_cta(); ?>
<?php require __DIR__ . '/includes/footer.php'; ?>
