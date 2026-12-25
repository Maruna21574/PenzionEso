<?php
if (!function_exists('cfg')) { http_response_code(403); exit; }
// Sekcia Výlety na úvode. Mapka je schéma: smer je skutočný, vzdialenosť od stredu zhustená, aby sa zmestili aj ďalšie výlety.
$home = [49.0500, 18.8833];
$trips = data('trips');
foreach ($trips as &$t) {
    $dx = ($t['lon'] - $home[1]) * cos(deg2rad($home[0])) * 111.32;
    $dy = ($t['lat'] - $home[0]) * 111.32;
    $r = max(14, 45 * sqrt(min(hypot($dx, $dy), 29) / 29));
    $a = atan2($dy, $dx);
    $t['x'] = round(50 + $r * cos($a), 1);
    $t['y'] = round(50 - $r * sin($a), 1);
    $t['dist'] = !empty($t['walk']) ? $t['km'] . ' km pešo · asi ' . round($t['min'] / 60) . ' h' : $t['km'] . ' km · ' . $t['min'] . ' min autom';
}
unset($t);
?>
<section class="section trips" id="vylety" data-trips>
  <div class="container">
    <?php section_head('Výlety z penziónu', 'Zostaňte o deň dlhšie. <em>Je kam ísť.</em>', 'Malá Fatra za domom, hrady, skanzen a kúpele na skok autom. Vyberte si miesto na mapke alebo v zozname.', 'left'); ?>
    <div class="trips__filters" role="group" aria-label="Filter výletov">
      <?php foreach (['' => 'Všetky', 'pesi' => 'Na túru', 'deti' => 'S deťmi', 'den' => 'Na celý deň'] as $k => $l): ?>
      <button type="button" data-trip-filter="<?= $k ?>" aria-pressed="<?= $k === '' ? 'true' : 'false' ?>"><?= $l ?></button>
      <?php endforeach; ?>
    </div>
    <div class="trips__grid">
      <div class="trips__mapwrap">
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
      <ol class="trips__list">
        <?php foreach ($trips as $i => $t): ?>
        <li class="<?= $i === 0 ? 'is-on' : '' ?>" data-trip-item="<?= $i ?>" data-tags="<?= implode(' ', $t['tags']) ?>">
          <button type="button" data-trip="<?= $i ?>" aria-expanded="<?= $i === 0 ? 'true' : 'false' ?>"><i><?= $i + 1 ?></i><b><?= e($t['name']) ?></b><small><?= e($t['dist']) ?></small></button>
          <div class="trips__more">
            <p><?= e($t['text']) ?></p>
            <a href="https://www.google.com/maps/dir/?api=1&amp;origin=<?= $home[0] ?>,<?= $home[1] ?>&amp;destination=<?= $t['lat'] ?>,<?= $t['lon'] ?><?= !empty($t['walk']) ? '&amp;travelmode=walking' : '' ?>" target="_blank" rel="noopener">Ukázať trasu<?= icon('arrow') ?></a>
          </div>
        </li>
        <?php endforeach; ?>
      </ol>
    </div>
  </div>
</section>
