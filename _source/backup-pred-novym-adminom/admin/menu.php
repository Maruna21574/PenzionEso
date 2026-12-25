<?php if (!function_exists('cfg')) { http_response_code(403); exit; }
$daily = menus()['daily'];
$days = trim($daily['text']) !== '' ? daily_days() : [];
$fields = ['name' => ['Jedlo', 'wide', 'napr. Slepačí vývar s rezancami'], 'amount' => ['Množstvo', 'small', '0,33 l'], 'al' => ['Alergény', 'small', '1, 3']];
?>
<p class="help">Pri každom dni napíšte jedlá a dole stlačte <b>Uložiť denné menu</b>. Nový týždeň: prepíšte staré jedlá, prázdne riadky sa na webe neukážu.</p>
<form method="post" class="stack" data-dirty>
  <?= adm_hidden('daily_text') ?>
  <label class="card">Platnosť (napr. 28. – 31. 12. 2026)<input type="text" name="valid" maxlength="80" value="<?= e($daily['valid']) ?>"></label>
  <?php foreach (['Pondelok', 'Utorok', 'Streda', 'Štvrtok', 'Piatok', 'Sobota'] as $n => $day):
      $items = [];
      foreach ($days as $name => $list) if (mb_stripos($name, $day) === 0 || ($n === 0 && $name === 'Dnes')) foreach ($list as [$am, $dish, $al]) $items[] = ['amount' => $am, 'name' => $dish, 'al' => $al]; ?>
  <details class="card item"<?= $items || $n === 0 ? ' open' : '' ?>><summary><span><?= $day ?></span><em><?= count($items) ?> jedál</em></summary>
    <?php adm_rows("day[$n]", $fields, $items, 'Pridať jedlo'); ?>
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
