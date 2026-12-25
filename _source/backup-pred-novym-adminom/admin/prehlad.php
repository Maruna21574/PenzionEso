<?php if (!function_exists('cfg')) { http_response_code(403); exit; }
$units = units_all();
$names = array_column($units, 'name', 'id');
$today = date('Y-m-d');
$all   = bookings_all();
$ok    = array_filter($all, fn($b) => $b['status'] === 'confirmed');
$arrive = array_filter($ok, fn($b) => $b['from'] === $today);
$leave  = array_filter($ok, fn($b) => $b['to'] === $today);
$busy   = count(array_unique(array_map(fn($b) => (int)$b['unit'], array_filter($all, fn($b) => isset($names[(int)$b['unit']]) && $b['from'] <= $today && $today < $b['to']))));
?>
<section class="today">
  <h2>Dnes, <?= e(day_label($today, true)) ?></h2>
  <div class="today__grid">
    <?php foreach ([['Dnes prídu', $arrive], ['Dnes odchádzajú', $leave]] as [$t, $list]): ?>
    <div class="card today__box">
      <h3><?= $t ?></h3>
      <?php if (!$list): ?><p class="muted">Nikto</p><?php endif; ?>
      <?php foreach ($list as $b): ?><a href="/admin/?s=kalendar&amp;id=<?= e($b['id']) ?>"><b><?= e($names[(int)$b['unit']] ?? 'bez izby') ?></b> <?= e($b['name']) ?></a><?php endforeach; ?>
    </div>
    <?php endforeach; ?>
    <a class="card today__box today__num" href="/admin/?s=kalendar"><h3>Obsadené izby</h3><p><b><?= $busy ?></b> z <?= count($units) ?></p><span>Otvoriť kalendár →</span></a>
    <a class="card today__box today__num<?= $waiting ? ' tile--alert' : '' ?>" href="/admin/?s=kalendar"><h3>Nové žiadosti</h3><p><b><?= $waiting ?></b></p><span><?= $waiting ? 'Vybaviť →' : 'Všetko je vybavené' ?></span></a>
  </div>
</section>
<?php require __DIR__ . '/obsadenost.php'; ?>
<h2>Čo chcete urobiť?</h2>
<div class="tiles">
  <?php foreach ([
    ['kalendar', '📅', 'Kalendár izieb', 'Kto, kedy a v ktorej izbe'],
    ['spravy', '✉️', 'Správy z webu', 'Objednávky a otázky'],
    ['menu', '🍲', 'Denné menu', 'Napísať menu na tento týždeň'],
    ['listok', '📖', 'Jedálny lístok', 'Jedlá, nápoje a ceny'],
    ['pizza', '🍕', 'Pizza', 'Pridať pizzu, zmeniť cenu'],
    ['zakusky', '🍰', 'Zákusky', 'Koláče, ceny, alergény'],
    ['izby', '🛏️', 'Izby a ceny', 'Ceny, popisy a fotky izieb'],
    ['fotky', '🖼️', 'Fotky', 'Vymeniť fotky na webe'],
    ['texty', '✏️', 'Texty', 'Prepísať text na stránke'],
    ['recenzie', '⭐', 'Recenzie', $pending ? 'Čaká na schválenie: ' . $pending : 'Schváliť alebo skryť'],
    ['nastavenia', '☎️', 'Kontakty a hodiny', 'Telefón, e-mail, otváracie hodiny'],
  ] as [$k, $ic, $t, $x]): ?>
  <a class="card task<?= $k === 'recenzie' && $pending ? ' tile--alert' : '' ?>" href="/admin/?s=<?= $k ?>"><i aria-hidden="true"><?= $ic ?></i><b><?= e($t) ?></b><span><?= e($x) ?></span></a>
  <?php endforeach; ?>
</div>
