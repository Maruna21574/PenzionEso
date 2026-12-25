<?php if (!function_exists('cfg')) { http_response_code(403); exit; }
$units = units_all();
$names = array_column($units, 'name', 'id');
$today = date('Y-m-d');
$all   = bookings_all();
$ok    = array_filter($all, fn($b) => $b['status'] === 'confirmed');
$arrive = array_filter($ok, fn($b) => $b['from'] === $today);
$leave  = array_filter($ok, fn($b) => $b['to'] === $today);
$total  = count($units);
$busyOn = fn(string $x): int => count(array_unique(array_map(fn($b) => (int)$b['unit'], array_filter($all, fn($b) => isset($names[(int)$b['unit']]) && $b['from'] <= $x && $x < $b['to']))));
$busy   = $busyOn($today);
?>
<div class="stats">
  <a class="stat" href="#dnes"><?= adm_icon('in') ?><div><span>Dnes prídu</span><b><?= count($arrive) ?></b></div></a>
  <a class="stat" href="#dnes"><?= adm_icon('out') ?><div><span>Dnes odchádzajú</span><b><?= count($leave) ?></b></div></a>
  <a class="stat" href="/admin/?s=kalendar"><?= adm_icon('bed') ?><div><span>Obsadené izby</span><b><?= $busy ?> <small>z <?= $total ?></small></b></div></a>
  <a class="stat<?= $waiting ? ' stat--alert' : '' ?>" href="/admin/?s=kalendar"><?= adm_icon('inbox') ?><div><span>Nové žiadosti</span><b><?= $waiting ?></b></div></a>
</div>

<div class="dash">
  <section class="panel" id="dnes">
    <header class="panel__head"><h2>Dnešné príchody a odchody</h2><a href="/admin/?s=kalendar">Kalendár <?= adm_icon('right') ?></a></header>
    <?php foreach ([['Príchody', 'in', $arrive], ['Odchody', 'out', $leave]] as [$t, $ic, $list]): ?>
    <h3><?= $t ?></h3>
    <?php if (!$list): ?><p class="empty">Dnes nikto.</p><?php endif; ?>
    <?php foreach ($list as $b): ?>
    <a class="guest" href="/admin/?s=kalendar&amp;id=<?= e($b['id']) ?>">
      <?= adm_icon($ic) ?>
      <span><b><?= e($b['name']) ?></b><small><?= e($b['phone']) ?></small></span>
      <em><?= e($names[(int)$b['unit']] ?? 'bez izby') ?></em>
    </a>
    <?php endforeach; endforeach; ?>
  </section>

  <section class="panel">
    <header class="panel__head"><h2>Obsadenosť na 7 dní</h2><span class="muted">izby z <?= $total ?></span></header>
    <?php for ($i = 0; $i < 7; $i++): $x = date('Y-m-d', strtotime("+$i days")); $n = $busyOn($x); ?>
    <a class="occday" href="/admin/?s=kalendar&amp;d=<?= $x ?>" title="<?= e(day_label($x) . ': obsadené ' . $n . ' z ' . $total) ?>">
      <span><?= $i === 0 ? 'Dnes' : e(day_label($x)) ?></span>
      <i><i style="width:<?= $total ? round($n / $total * 100) : 0 ?>%"></i></i>
      <b><?= $n ?></b>
    </a>
    <?php endfor; ?>
  </section>
</div>

<?php require __DIR__ . '/obsadenost.php'; ?>

<section class="panel">
  <header class="panel__head"><h2>Správa webu</h2></header>
  <div class="quick">
    <?php foreach ([
      ['spravy', 'mail', 'Správy z webu', 'Objednávky a otázky'],
      ['menu', 'soup', 'Denné menu', 'Menu na tento týždeň'],
      ['recenzie', 'star', 'Recenzie', $pending ? 'Čaká na schválenie: ' . $pending : 'Schváliť alebo skryť'],
      ['listok', 'book', 'Jedálny lístok', 'Jedlá, nápoje a ceny'],
      ['pizza', 'pizza', 'Pizza', 'Ponuka a ceny'],
      ['zakusky', 'cake', 'Zákusky', 'Ceny a alergény'],
      ['izby', 'bed', 'Izby a ceny', 'Ceny, popisy, fotky'],
      ['fotky', 'image', 'Fotky', 'Výmena fotiek na webe'],
      ['texty', 'text', 'Texty', 'Úprava textov stránok'],
      ['nastavenia', 'settings', 'Kontakty a hodiny', 'Telefón, e-mail, otváracie hodiny'],
    ] as [$k, $ic, $t, $x]): ?>
    <a href="/admin/?s=<?= $k ?>"<?= $k === 'recenzie' && $pending ? ' class="is-alert"' : '' ?>><?= adm_icon($ic) ?><span><b><?= e($t) ?></b><small><?= e($x) ?></small></span></a>
    <?php endforeach; ?>
  </div>
</section>
