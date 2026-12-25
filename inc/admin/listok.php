<?php if (!function_exists('cfg')) { http_response_code(403); exit; }
$card = data('menu-card');
$fields = ['name' => ['Názov jedla alebo nápoja', 'wide', ''], 'price' => ['Cena €', 'small', '6,50'], 'amount' => ['Množstvo', 'small', '150 g'], 'al' => ['Alergény', 'small', '1, 3, 7']];
$form = function (string $group, string $cat, string $title, array $items) use ($fields) { ?>
  <form method="post" class="stack" data-dirty>
    <?= adm_hidden('card_category', ['group' => $group, 'cat' => $cat]) ?>
    <label>Názov kategórie<input type="text" name="title" required maxlength="60" value="<?= e($title) ?>"></label>
    <?php adm_rows('rows', $fields, array_map(fn($x) => ['amount' => $x[0], 'name' => $x[1], 'price' => adm_price($x[2]), 'al' => $x[3]], $items), 'Pridať položku'); ?>
    <input type="hidden" name="end" value="1">
    <div class="row"><button class="btn btn--primary btn--save">Uložiť kategóriu</button>
    <?php if ($cat !== 'new'): ?><button class="btn btn--danger" name="delete" value="1" formnovalidate data-confirm="Naozaj zmazať celú kategóriu aj s položkami?">Zmazať kategóriu</button><?php endif; ?></div>
  </form>
<?php }; ?>
<p class="help">Otvorte kategóriu, prepíšte cenu alebo pridajte nové jedlo a stlačte <b>Uložiť kategóriu</b>. Pizze sa upravujú v časti <a href="/admin/?s=pizza">Pizza</a>.</p>
<p class="help">Alergény píšte číslami: <?php foreach (allergen_short() as $n => $l) echo '<b>' . $n . '</b> ' . e($l) . ($n < 14 ? ', ' : ''); ?></p>
<?php foreach ($card['groups'] as $g => [$label, $cats]): ?>
<h2><?= e($g === 'pizza' ? 'Prísady k pizzi' : $label) ?></h2>
<?php foreach ($cats as $id => [$title, $items]): ?>
<details class="card item" id="k-<?= e($id) ?>"><summary><span><?= e($title) ?></span><em><?= adm_count(count($items), 'položka', 'položky', 'položiek') ?></em></summary><?php $form($g, $id, $title, $items); ?></details>
<?php endforeach; ?>
<details class="card item item--new"><summary><span>+ Pridať novú kategóriu</span></summary><?php $form($g, 'new', '', []); ?></details>
<?php endforeach; ?>
<h2>Platnosť a poznámky pod lístkom</h2>
<form method="post" class="card stack">
  <?= adm_hidden('card_info') ?>
  <label>Ceny platné od<input type="text" name="valid" maxlength="40" value="<?= e($card['valid']) ?>"></label>
  <label>Poznámky (každá na nový riadok)<textarea name="notes" rows="4"><?= e(implode("\n", $card['notes'])) ?></textarea></label>
  <button class="btn btn--primary btn--save">Uložiť</button>
</form>
<?php $cur = menus()['card']; ?>
<h2>Naskenovaný lístok (nepovinné)</h2>
<form method="post" enctype="multipart/form-data" class="card stack">
  <?= adm_hidden('menu', ['kind' => 'card']) ?>
  <p class="help">Ak nahráte fotky alebo PDF lístka, zobrazia sa na webe nad textovým lístkom.</p>
  <?php if ($cur['files']): ?><p>Teraz na webe: <?php foreach ($cur['files'] as $i => $f): ?><a href="/assets/uploads/menu/<?= e($f) ?>" target="_blank" rel="noopener">súbor <?= $i + 1 ?></a> <?php endforeach; ?></p><?php endif; ?>
  <label>Vyberte súbory<input type="file" name="files[]" multiple accept="image/jpeg,image/png,image/webp,application/pdf"></label>
  <div class="row"><button class="btn btn--primary">Nahrať</button><?php if ($cur['files']): ?><button class="btn btn--danger" name="remove" value="1">Odstrániť z webu</button><?php endif; ?></div>
</form>
