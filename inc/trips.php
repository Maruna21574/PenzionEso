<?php
if (!function_exists('cfg')) { http_response_code(403); exit; }
// Sekcia Výlety (stránka Relax a šport). Mapka je schéma: smer je skutočný, vzdialenosť od stredu zhustená.
$home = [49.0500, 18.8833];
$trips = data('trips');
$credits = data('trips-photos');
foreach ($trips as &$t) {
    $dx = ($t['lon'] - $home[1]) * cos(deg2rad($home[0])) * 111.32;
    $dy = ($t['lat'] - $home[0]) * 111.32;
    $r = max(14, 45 * sqrt(min(hypot($dx, $dy), 29) / 29));
    $a = atan2($dy, $dx);
    $t['x'] = round(50 + $r * cos($a), 1);
    $t['y'] = round(50 - $r * sin($a), 1);
    $t['dist'] = !empty($t['walk']) ? $t['km'] . ' km pešo' : $t['km'] . ' km';
    $t['time'] = !empty($t['walk']) ? 'asi ' . round($t['min'] / 60) . ' h chôdze' : $t['min'] . ' min autom';
}
unset($t);
// $later: veľká fotka sa stiahne až po výbere výletu
$photo = function (array $t, string $sizes, bool $later = false): string {
    if ($t['photo'][0] === '@') return img(substr($t['photo'], 1), $t['name'], ['sizes' => $sizes]);
    $base = '/assets/img/vylety/' . $t['photo'];
    $p = $later ? 'data-' : '';
    return '<img ' . $p . 'src="' . $base . '-1280.webp" ' . $p . 'srcset="' . $base . '-640.webp 640w, ' . $base . '-1280.webp 1280w" sizes="' . e($sizes) . '" alt="' . e($t['name']) . '" loading="lazy" decoding="async">';
};
?>
<section class="section trips" id="vylety" data-trips>
  <div class="container">
    <?php section_head('Tipy na výlety', 'Kam sa <em>vyberiete</em> z penziónu', 'Malá Fatra za domom, hrady, skanzen a kúpele na skok autom. Vyberte si, kam to bude dnes.', 'left'); ?>
    <div class="trips__filters" role="group" aria-label="Filter výletov">
      <?php foreach (['' => 'Všetky', 'pesi' => 'Na túru', 'deti' => 'S deťmi', 'den' => 'Na celý deň'] as $k => $l): ?>
      <button type="button" data-trip-filter="<?= $k ?>" aria-pressed="<?= $k === '' ? 'true' : 'false' ?>"><?= $l ?></button>
      <?php endforeach; ?>
    </div>

    <div class="trips__top">
      <div class="trips__stage">
        <?php foreach ($trips as $i => $t): $c = $credits[$t['photo']] ?? null; ?>
        <article class="trips__slide<?= $i === 0 ? ' is-on' : '' ?>" data-trip-slide="<?= $i ?>">
          <?= $photo($t, '(min-width: 900px) 62vw, 100vw', $i > 0) ?>
          <div class="trips__info">
            <ul><li><?= e($t['dist']) ?></li><li><?= e($t['time']) ?></li></ul>
            <h3><?= e($t['name']) ?></h3>
            <p><?= e($t['text']) ?></p>
            <a class="btn btn--accent" href="https://www.google.com/maps/dir/?api=1&amp;origin=<?= $home[0] ?>,<?= $home[1] ?>&amp;destination=<?= $t['lat'] ?>,<?= $t['lon'] ?><?= !empty($t['walk']) ? '&amp;travelmode=walking' : '' ?>" target="_blank" rel="noopener">Ukázať trasu<?= icon('arrow') ?></a>
          </div>
          <?php if (!empty($t['note']) || $c): ?><small class="trips__credit"><?= e($t['note'] ?? '') ?><?php if ($c): ?><?= !empty($t['note']) ? ' · ' : '' ?><a href="<?= e($c['page']) ?>" target="_blank" rel="noopener">Foto: <?= e($c['author']) ?>, <?= e($c['license']) ?></a><?php endif; ?></small><?php endif; ?>
        </article>
        <?php endforeach; ?>
      </div>

      <div class="trips__panel">
        <div class="trips__map">
          <svg viewBox="0 0 100 100" aria-hidden="true">
            <circle cx="50" cy="50" r="16"/><circle cx="50" cy="50" r="31"/><circle cx="50" cy="50" r="46"/>
            <line x1="50" y1="50" x2="<?= $trips[0]['x'] ?>" y2="<?= $trips[0]['y'] ?>" data-trip-line/>
          </svg>
          <span class="trips__north" aria-hidden="true">S</span>
          <span class="trips__home"><?= icon('pin') ?><b>Penzión Eso</b></span>
          <?php foreach ($trips as $i => $t): ?>
          <button type="button" class="trips__pin<?= $i === 0 ? ' is-on' : '' ?>" style="left:<?= $t['x'] ?>%;top:<?= $t['y'] ?>%" data-trip="<?= $i ?>" data-x="<?= $t['x'] ?>" data-y="<?= $t['y'] ?>" data-tags="<?= implode(' ', $t['tags']) ?>" aria-label="<?= e($t['name']) ?>"><?= $i + 1 ?></button>
          <?php endforeach; ?>
        </div>
        <p class="trips__note">Schematická mapka. Vzdialenosti a časy sú približné, údaje © OpenStreetMap.</p>
      </div>
    </div>

    <ol class="trips__cards">
      <?php foreach ($trips as $i => $t): ?>
      <li data-tags="<?= implode(' ', $t['tags']) ?>">
        <button type="button" class="<?= $i === 0 ? 'is-on' : '' ?>" data-trip="<?= $i ?>" aria-pressed="<?= $i === 0 ? 'true' : 'false' ?>">
          <span class="trips__thumb"><?= $photo($t, '(min-width: 900px) 20vw, 60vw') ?><i><?= $i + 1 ?></i></span>
          <b><?= e($t['name']) ?></b><small><?= e($t['dist'] . ' · ' . $t['time']) ?></small>
        </button>
      </li>
      <?php endforeach; ?>
    </ol>

    <details class="trips__authors">
      <summary>Autori fotiek</summary>
      <ul><?php foreach ($trips as $t): if (!($c = $credits[$t['photo']] ?? null)) continue; ?><li><?= e($t['name']) ?>: <a href="<?= e($c['page']) ?>" target="_blank" rel="noopener"><?= e($c['author']) ?></a>, <?= e($c['license']) ?> (Wikimedia Commons, zmenšené a orezané)</li><?php endforeach; ?></ul>
    </details>
  </div>
</section>
