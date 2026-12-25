<?php if (!function_exists('cfg')) { http_response_code(403); exit; }
$daily = menus()['daily'];
$days = trim($daily['text']) !== '' ? daily_days() : [];
$fields = ['name' => ['Jedlo', 'wide', 'napr. Bravčové soté, tarhoňa'], 'amount' => ['Množstvo', 'small', '120 g'], 'al' => ['Alergény', 'small', '1, 7']];
$soupFields = ['name' => ['Názov polievky', 'wide', 'napr. Slepačí vývar s rezancami'], 'amount' => ['Množstvo', 'small', '0,33 l'], 'al' => ['Alergény', 'small', '1, 3, 9']];
?>
<p class="help">Pri každom dni napíšte zvlášť polievku a zvlášť hlavné jedlá, potom dole stlačte <b>Uložiť denné menu</b>. Nový týždeň: prepíšte staré jedlá, prázdne riadky sa na webe neukážu.</p>
<p class="help">Alergény píšte číslami: <?php foreach (allergen_short() as $no => $l) echo '<b>' . $no . '</b> ' . e($l) . ($no < 14 ? ', ' : ''); ?></p>
<form method="post" class="stack" data-dirty>
  <?= adm_hidden('daily_text') ?>
  <div class="card grid2">
    <label>Platnosť (napr. 28. – 31. 12. 2026)<input type="text" name="valid" maxlength="80" value="<?= e($daily['valid']) ?>"></label>
    <label>Cena menu v € (nemusí byť)<input type="text" name="price" inputmode="decimal" maxlength="12" placeholder="6,50" pattern="\s*\d{1,4}([,.]\d{1,2})?\s*€?\s*" title="Napíšte cenu napríklad 6,50" value="<?= e(adm_price($daily['price'])) ?>"></label>
  </div>
  <?php foreach (['Pondelok', 'Utorok', 'Streda', 'Štvrtok', 'Piatok', 'Sobota'] as $n => $day):
      $items = []; $soups = [];
      foreach ($days as $name => $list) if (mb_stripos($name, $day) === 0 || ($n === 0 && $name === 'Dnes')) foreach ($list as $x) {
          $row = ['amount' => $x[0], 'name' => $x[1], 'al' => $x[2]];
          if (!empty($x[3])) $soups[] = $row; else $items[] = $row;
      } ?>
  <details class="card item"<?= $items || $soups || $n === 0 ? ' open' : '' ?>><summary><span><?= $day ?></span><em><?= $items || $soups ? adm_count(count($soups), 'polievka', 'polievky', 'polievok') . ' · ' . adm_count(count($items), 'hlavné jedlo', 'hlavné jedlá', 'hlavných jedál') : 'zatiaľ prázdne' ?></em></summary>
    <section class="course course--soup">
      <h3><?= adm_icon('soup') ?> Polievka</h3>
      <?php adm_rows("soup[$n]", $soupFields, $soups ?: [[]], 'Pridať ďalšiu polievku'); ?>
    </section>
    <section class="course">
      <h3><?= adm_icon('book') ?> Hlavné jedlá</h3>
      <?php adm_rows("day[$n]", $fields, $items ?: [[]], 'Pridať hlavné jedlo'); ?>
    </section>
  </details>
  <?php endforeach; ?>
  <input type="hidden" name="end" value="1">
  <button class="btn btn--primary btn--save btn--sticky">Uložiť denné menu</button>
</form>
<h2>Alebo nahrajte menu ako fotku či PDF</h2>
<form method="post" enctype="multipart/form-data" class="card stack">
  <?= adm_hidden('menu', ['kind' => 'daily']) ?>
  <?php if ($daily['files']): ?><p>Teraz na webe: <?php foreach ($daily['files'] as $i => $f): ?><a href="/assets/uploads/menu/<?= e($f) ?>" target="_blank" rel="noopener">súbor <?= $i + 1 ?></a> <?php endforeach; ?></p><?php endif; ?>
  <label>Vyberte súbory<input type="file" name="files[]" multiple accept="image/jpeg,image/png,image/webp,application/pdf"></label>
  <div class="row"><button class="btn btn--primary">Nahrať</button><?php if ($daily['files']): ?><button class="btn btn--danger" name="remove" value="1">Odstrániť z webu</button><?php endif; ?></div>
</form>
