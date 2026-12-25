<?php
declare(strict_types=1);
/** Kalendár izieb: týždeň / mesiac, detail rezervácie, zoznam izieb */
if (!function_exists('cfg')) { http_response_code(403); exit; }

$units = units_all();
$all   = bookings_all();
$names = array_column($units, 'name', 'id');
$today = date('Y-m-d');
$v     = ($_GET['v'] ?? '') === 'mesiac' ? 'mesiac' : 'tyzden';
$d     = DateTime::createFromFormat('!Y-m-d', (string)($_GET['d'] ?? '')) ?: new DateTime('today');
$day   = fn(DateTime $x, string $mod): string => (clone $x)->modify($mod)->format('Y-m-d');
$start = $v === 'mesiac' ? (clone $d)->modify('first day of this month') : (clone $d)->modify('-' . ((int)$d->format('N') - 1) . ' days');
$count = $v === 'mesiac' ? (int)$start->format('t') : 7;
$days  = [];
for ($i = 0; $i < $count; $i++) $days[] = $day($start, "+$i days");
$first = $days[0];
$end   = $day($start, "+$count days"); // prvý deň za obdobím

$link = fn(array $p = []): string => '/admin/?' . http_build_query(['s' => 'kalendar'] + $p + ['v' => $v, 'd' => $d->format('Y-m-d')]);
$unitName = fn($id): string => $names[(int)$id] ?? 'bez izby';

/* ---------- zoznam izieb ---------- */
if (isset($_GET['izby'])): ?>
<p><a class="btn" href="/admin/?s=kalendar">← Späť na kalendár</a></p>
<p class="help">Sem napíšte izby tak, ako ich voláte (čísla alebo názvy). V kalendári bude mať každá svoj riadok.</p>
<form method="post" class="card stack" data-dirty>
  <?= adm_hidden('units_save') ?>
  <div class="lines" data-rows><div data-list>
    <?php $row = function (string $i, array $u) { ?>
    <div class="line">
      <input type="hidden" name="units[<?= $i ?>][id]" value="<?= e($u['id'] ?? '') ?>">
      <label class="line__wide">Číslo / názov izby<input type="text" name="units[<?= $i ?>][name]" maxlength="40" value="<?= e($u['name'] ?? '') ?>"></label>
      <label class="line__small">Typ<select name="units[<?= $i ?>][type]"><?php foreach (['' => '— neurčený —', 'Standard' => 'Standard', 'Deluxe' => 'Deluxe', 'Rodinná' => 'Rodinná'] as $k => $t): ?><option value="<?= e($k) ?>"<?= ($u['type'] ?? '') === $k ? ' selected' : '' ?>><?= e($t) ?></option><?php endforeach; ?></select></label>
      <button type="button" class="btn btn--danger" data-remove>Zmazať</button>
    </div>
    <?php };
    foreach ($units as $i => $u) $row((string)$i, $u); ?>
  </div><template><?php $row('__i__', []); ?></template>
  <button type="button" class="btn btn--add" data-add>+ Pridať izbu</button></div>
  <button class="btn btn--primary btn--save btn--sticky">Uložiť zoznam izieb</button>
</form>
<?php return; endif;

/* ---------- detail / nová rezervácia ---------- */
$id = (string)($_GET['id'] ?? '');
if ($id !== '' || isset($_GET['new'])):
    $b = $id !== '' ? booking_find($id) : null;
    if ($id !== '' && !$b): ?><p class="card">Táto rezervácia už neexistuje. <a href="<?= e($link()) ?>">Späť na kalendár</a></p><?php return; endif;
    $qFrom = preg_match('/^\d{4}-\d\d-\d\d$/', (string)($_GET['from'] ?? '')) ? $_GET['from'] : '';
    $b ??= ['id' => '', 'unit' => (int)($_GET['unit'] ?? 0), 'room' => '', 'name' => '', 'phone' => '', 'email' => '', 'from' => $qFrom, 'to' => $qFrom ? date('Y-m-d', strtotime($qFrom . ' +1 day')) : '', 'guests' => 2, 'price' => '', 'note' => '', 'status' => 'confirmed'];
    $wasNew = $b['status'] === 'new';
    $checked = !empty($_SESSION['booking_form']) ? $_SESSION['booking_form']['status'] : 'confirmed';
    if (!empty($_SESSION['booking_form'])) { $b = array_merge($b, $_SESSION['booking_form']); unset($_SESSION['booking_form']); }
    $labels = array_column(reservation_options(), 'label');
    if ($b['room'] !== '' && !in_array($b['room'], $labels, true)) $labels[] = $b['room'];
    ?>
<p><a class="btn" href="<?= e($link()) ?>">← Späť na kalendár</a></p>
<?php if ($wasNew && $id !== ''): ?><p class="help"><b>Nová žiadosť z webu.</b> Vyberte hosťovi voľnú izbu, nechajte stav „Potvrdená“ a kliknite na Uložiť.</p><?php endif; ?>
<form method="post" class="card stack booking" data-dirty data-booking>
  <?= adm_hidden('booking_save', ['id' => $b['id'], 'v' => $v, 'd' => $d->format('Y-m-d')]) ?>
  <h2><?= $id !== '' ? 'Rezervácia – ' . e($b['name']) : 'Nová rezervácia' ?></h2>
  <div class="grid2">
    <label>Príchod<input type="date" name="from" value="<?= e($b['from']) ?>" required></label>
    <label>Odchod<input type="date" name="to" value="<?= e($b['to']) ?>" required></label>
  </div>
  <label>Izba
    <select name="unit">
      <option value="0">— zatiaľ nepridelená —</option>
      <?php foreach ($units as $u):
          $busy = $b['from'] && $b['to'] ? booking_conflict($all, $u['id'], $b['from'], $b['to'], $b['id']) : null; ?>
      <option value="<?= $u['id'] ?>"<?= (int)$b['unit'] === $u['id'] ? ' selected' : '' ?>><?= e($u['name'] . ($u['type'] ? ' (' . $u['type'] . ')' : '') . ($busy ? ' – obsadená: ' . $busy['name'] : ' – voľná')) ?></option>
      <?php endforeach; ?>
    </select>
  </label>
  <div class="grid2">
    <label>Meno hosťa<input type="text" name="name" maxlength="120" value="<?= e($b['name']) ?>" required></label>
    <label>Telefón<input type="text" name="phone" inputmode="tel" maxlength="40" value="<?= e($b['phone']) ?>"></label>
    <label>E-mail (nepovinné)<input type="email" name="email" maxlength="160" value="<?= e($b['email']) ?>"></label>
  </div>
  <?php if ($b['phone']): ?><p><a class="btn" href="tel:<?= e(preg_replace('/[^0-9+]/', '', $b['phone'])) ?>">📞 Zavolať <?= e($b['phone']) ?></a></p><?php endif; ?>
  <div class="grid3">
    <label>Typ izby<select name="room"><option value="">— neurčený —</option><?php foreach ($labels as $l): ?><option<?= $b['room'] === $l ? ' selected' : '' ?>><?= e($l) ?></option><?php endforeach; ?></select></label>
    <label>Počet hostí<input type="number" name="guests" min="1" max="12" value="<?= e($b['guests']) ?>"></label>
    <label>Cena spolu (€)<input type="text" name="price" inputmode="decimal" value="<?= e(adm_price($b['price'])) ?>"></label>
  </div>
  <label>Poznámka<textarea name="note" rows="3" maxlength="2000"><?= e($b['note']) ?></textarea></label>
  <fieldset>
    <legend>Stav</legend>
    <div class="checks">
      <label><input type="radio" name="status" value="confirmed"<?= $checked === 'confirmed' ? ' checked' : '' ?>> Potvrdená</label>
      <label><input type="radio" name="status" value="new"<?= $checked === 'new' ? ' checked' : '' ?>> Ešte nepotvrdená</label>
    </div>
  </fieldset>
  <label class="check1"><input type="checkbox" name="notify" value="1"<?= $wasNew && $b['email'] ? ' checked' : '' ?>> Poslať hosťovi e-mail s potvrdením</label>
  <button class="btn btn--primary btn--save">Uložiť rezerváciu</button>
</form>
<?php if ($id !== ''): ?>
<form method="post" class="item__delete">
  <?= adm_hidden('booking_delete', ['id' => $id, 'v' => $v, 'd' => $d->format('Y-m-d')]) ?>
  <button class="btn btn--danger" data-confirm="Naozaj zrušiť rezerváciu hosťa <?= e($b['name']) ?>?">Zrušiť rezerváciu</button>
</form>
<?php endif;
return; endif;

/* ---------- kalendár ---------- */
$visible = array_values(array_filter($all, fn($b) => booking_overlaps($b, $first, $end)));
usort($visible, fn($a, $b) => [$a['from'], (int)$a['unit']] <=> [$b['from'], (int)$b['unit']]);
$waiting = array_values(array_filter($all, fn($b) => ($b['status'] === 'new' || !(int)$b['unit']) && $b['to'] >= $today));
usort($waiting, fn($a, $b) => $a['from'] <=> $b['from']);

$mon = [1 => 'januára', 'februára', 'marca', 'apríla', 'mája', 'júna', 'júla', 'augusta', 'septembra', 'októbra', 'novembra', 'decembra'];
$monNom = [1 => 'Január', 'Február', 'Marec', 'Apríl', 'Máj', 'Jún', 'Júl', 'August', 'September', 'Október', 'November', 'December'];
$last = end($days);
$title = $v === 'mesiac' ? $monNom[(int)$start->format('n')] . ' ' . $start->format('Y')
    : $start->format('j.') . (substr($first, 0, 7) !== substr($last, 0, 7) ? ' ' . $mon[(int)$start->format('n')] : '') . ' – ' . (int)substr($last, 8) . '. ' . $mon[(int)substr($last, 5, 2)] . ' ' . substr($last, 0, 4);
$step = $v === 'mesiac' ? '1 month' : '7 days';
$base = $v === 'mesiac' ? $start : $d;

// poloha pruhu: každý deň má dve polovice, pobyt ide od poludnia príchodu do poludnia odchodu
$span = function (array $b) use ($first, $count): array {
    $offset = fn(string $x): int => (int)(new DateTime($first))->diff(new DateTime($x))->format('%r%a');
    $a = max(0, $offset($b['from']) * 2 + 1);
    $z = min($count * 2, $offset($b['to']) * 2 + 1);
    return [$a + 1, $z + 1];
};
$bar = function (array $b, int $lane = 1) use ($span, $link, $first, $end) {
    [$a, $z] = $span($b);
    if ($z <= $a) return;
    $cls = ($b['status'] === 'new' ? ' is-new' : '') . ($b['from'] < $first ? ' cut-l' : '') . ($b['to'] >= $end ? ' cut-r' : '');
    $tip = $b['name'] . ': ' . day_label($b['from']) . ' – ' . day_label($b['to']) . ' (' . nights_label(booking_nights($b['from'], $b['to'])) . ')';
    echo '<a class="cal__bar' . $cls . '" style="grid-column:' . $a . '/' . $z . ';grid-row:' . $lane . '" href="' . e($link(['id' => $b['id']])) . '" title="' . e($tip) . '"><span>' . e($b['name']) . '</span></a>';
};
$dayClass = fn(string $x): string => ($x === $today ? ' is-today' : '') . ((int)date('N', strtotime($x)) > 5 ? ' is-weekend' : '') . ($x < $today ? ' is-past' : '');
?>
<?php if ($waiting): ?>
<section class="card stack wait">
  <h2>Čakajú na vybavenie (<?= count($waiting) ?>)</h2>
  <?php foreach ($waiting as $b): ?>
  <a class="wait__row" href="<?= e($link(['id' => $b['id']])) ?>">
    <span><b><?= e($b['name']) ?></b> <?= e($b['room']) ?></span>
    <span><?= e(day_label($b['from'])) ?> – <?= e(day_label($b['to'])) ?> · <?= nights_label(booking_nights($b['from'], $b['to'])) ?></span>
    <em>Vybaviť →</em>
  </a>
  <?php endforeach; ?>
</section>
<?php endif; ?>

<div class="calbar">
  <div class="calbar__nav">
    <a class="btn" href="<?= e($link(['d' => $day($base, "-$step")])) ?>" aria-label="Predchádzajúce obdobie">←</a>
    <a class="btn" href="<?= e($link(['d' => $today])) ?>">Dnes</a>
    <a class="btn" href="<?= e($link(['d' => $day($base, "+$step")])) ?>" aria-label="Ďalšie obdobie">→</a>
  </div>
  <h2 class="calbar__title"><?= e($title) ?></h2>
  <div class="calbar__view">
    <a href="<?= e($link(['v' => 'tyzden'])) ?>"<?= $v === 'tyzden' ? ' aria-current="true"' : '' ?>>Týždeň</a>
    <a href="<?= e($link(['v' => 'mesiac'])) ?>"<?= $v === 'mesiac' ? ' aria-current="true"' : '' ?>>Mesiac</a>
  </div>
  <a class="btn btn--primary" href="<?= e($link(['new' => 1])) ?>">+ Nová rezervácia</a>
</div>

<p class="legend"><span><i class="l-ok"></i> Potvrdená</span><span><i class="l-new"></i> Čaká na potvrdenie</span><span>Kliknite na voľné políčko a pridáte rezerváciu.</span></p>

<div class="cal cal--<?= $v ?>" style="--days:<?= $count ?>" tabindex="0" role="region" aria-label="Kalendár obsadenosti izieb">
  <div class="cal__row cal__head">
    <div class="cal__room">Izba</div>
    <div class="cal__track">
      <?php foreach ($days as $i => $x):
          $taken = count(array_unique(array_map(fn($b) => (int)$b['unit'], array_filter($visible, fn($b) => (int)$b['unit'] && isset($names[(int)$b['unit']]) && $b['from'] <= $x && $x < $b['to'])))); ?>
      <div class="cal__day<?= $dayClass($x) ?>" style="grid-column:<?= $i * 2 + 1 ?>/span 2">
        <span><?= ['po', 'ut', 'st', 'št', 'pi', 'so', 'ne'][(int)date('N', strtotime($x)) - 1] ?></span>
        <b><?= (int)substr($x, 8) ?>.<?= $v === 'tyzden' ? (int)substr($x, 5, 2) . '.' : '' ?></b>
        <small title="voľné izby"><?= count($units) - $taken ?><?= $v === 'tyzden' ? '<i> voľných</i>' : '' ?></small>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
  <?php
  $loose = array_values(array_filter($visible, fn($b) => !isset($names[(int)$b['unit']])));
  if ($loose):
      $lanes = []; ?>
  <div class="cal__row cal__row--loose">
    <div class="cal__room">Bez izby</div>
    <div class="cal__track">
      <?php foreach ($loose as $b) {
          $lane = 0;
          while (isset($lanes[$lane]) && $lanes[$lane] > $b['from']) $lane++;
          $lanes[$lane] = $b['to'];
          $bar($b, $lane + 1);
      } ?>
    </div>
  </div>
  <?php endif; ?>
  <?php foreach ($units as $u): ?>
  <div class="cal__row">
    <div class="cal__room"><b><?= e($u['name']) ?></b><?php if ($u['type']): ?><small><?= e($u['type']) ?></small><?php endif; ?></div>
    <div class="cal__track">
      <?php foreach ($days as $i => $x): ?><a class="cal__cell<?= $dayClass($x) ?>" style="grid-column:<?= $i * 2 + 1 ?>/span 2" href="<?= e($link(['new' => 1, 'unit' => $u['id'], 'from' => $x])) ?>" tabindex="-1" aria-label="<?= e('Nová rezervácia, ' . $u['name'] . ', ' . day_label($x)) ?>"></a><?php endforeach; ?>
      <?php foreach ($visible as $b) if ((int)$b['unit'] === $u['id']) $bar($b); ?>
    </div>
  </div>
  <?php endforeach; ?>
</div>
<p class="cal__tools"><a class="btn" href="/admin/?s=kalendar&amp;izby=1">⚙ Upraviť zoznam izieb (<?= count($units) ?>)</a></p>

<h2>Kto je ubytovaný – <?= e($title) ?></h2>
<?php if (!$visible): ?><p class="card empty">V tomto období nie je žiadna rezervácia.</p><?php endif; ?>
<div class="stays">
  <?php foreach ($visible as $b): ?>
  <a class="stay<?= $b['status'] === 'new' ? ' is-new' : '' ?>" href="<?= e($link(['id' => $b['id']])) ?>">
    <b class="stay__room"><?= e($unitName($b['unit'])) ?></b>
    <span><b><?= e($b['name']) ?></b><small><?= e($b['phone']) ?><?= $b['status'] === 'new' ? ' · čaká na potvrdenie' : '' ?></small></span>
    <span><?= e(day_label($b['from'])) ?> – <?= e(day_label($b['to'])) ?><small><?= nights_label(booking_nights($b['from'], $b['to'])) ?> · <?= (int)$b['guests'] ?> os.</small></span>
  </a>
  <?php endforeach; ?>
</div>
