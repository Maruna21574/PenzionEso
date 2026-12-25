<?php if (!function_exists('cfg')) { http_response_code(403); exit; }
$d = data('rooms');
$form = function (string $id, ?array $r) { ?>
  <form method="post" enctype="multipart/form-data" class="stack">
    <?= adm_hidden('room_save', ['id' => $id]) ?>
    <div class="grid3">
      <label>Názov izby<input type="text" name="name" required maxlength="60" placeholder="Izba Komfort" value="<?= e($r['name'] ?? '') ?>"></label>
      <label>Koľko osôb<input type="text" name="guests" maxlength="40" value="<?= e($r['guests'] ?? '1 – 2 osoby') ?>"></label>
      <label>Lôžka<input type="text" name="beds" maxlength="80" value="<?= e($r['beds'] ?? 'Jedno- alebo dvojlôžková') ?>"></label>
    </div>
    <h3>Ceny za noc</h3>
    <?php adm_rows('prices', ['label' => ['Typ', 'wide', 'Dvojposteľová izba'], 'price' => ['Cena €', 'small', '70']], array_map(fn($p) => ['label' => $p[0], 'price' => adm_price($p[1])], $r['prices'] ?? [['Jednoposteľová izba', ''], ['Dvojposteľová izba', '']]), 'Pridať cenu'); ?>
    <label>Krátke heslo (v kalkulačke)<input type="text" name="tag" maxlength="60" value="<?= e($r['tag'] ?? '') ?>"></label>
    <label>Krátky popis (v zozname izieb)<textarea name="short" rows="2" maxlength="200"><?= e($r['short'] ?? '') ?></textarea></label>
    <label>Úvodná veta na stránke izby<textarea name="lead" rows="2" maxlength="400"><?= e($r['lead'] ?? '') ?></textarea></label>
    <label>Dlhší popis (každý odsek na nový riadok)<textarea name="text" rows="5"><?= e(implode("\n", $r['text'] ?? [])) ?></textarea></label>
    <div class="grid2">
      <label>Vybavenie izby (každé na nový riadok)<textarea name="amenities" rows="6"><?= e(implode("\n", $r['amenities'] ?? [])) ?></textarea></label>
      <label>Kúpeľňa (každé na nový riadok)<textarea name="bathroom" rows="6"><?= e(implode("\n", $r['bathroom'] ?? [])) ?></textarea></label>
    </div>
    <h3>Fotky izby</h3>
    <div class="thumbs"><?php foreach ($r['gallery'] ?? [] as $n => $g): ?>
      <figure><img src="<?= e(img_url($g, 480)) ?>" alt="" loading="lazy">
        <label class="check1"><input type="radio" name="main" value="<?= e($g) ?>"<?= $n === 0 ? ' checked' : '' ?>> Hlavná</label>
        <label class="check1"><input type="checkbox" name="remove[]" value="<?= e($g) ?>"> Odobrať</label></figure>
    <?php endforeach; ?></div>
    <label>Pridať nové fotky<input type="file" name="photos[]" multiple accept="image/jpeg,image/png,image/webp" data-shrink></label>
    <button class="btn btn--primary btn--save">Uložiť izbu</button>
  </form>
<?php }; ?>
<?php require __DIR__ . '/obsadenost.php'; ?>
<p class="help">Zmena ceny sa prejaví všade na webe: v cenníku, rezervácii aj kalkulačke. Text v okienku otvorte, upravte a uložte.</p>
<?php foreach ($d['rooms'] as $k => $r): ?>
<details class="card item"><summary><span><?= e($r['name']) ?></span><em>od <?= e(money($r['from'])) ?></em></summary>
  <?php $form((string)$k, $r); ?>
  <form method="post" class="item__delete"><?= adm_hidden('room_delete', ['id' => $k]) ?><button class="btn btn--danger" data-confirm="Naozaj zmazať <?= e($r['name']) ?>?">Zmazať izbu</button></form>
</details>
<?php endforeach; ?>
<details class="card item item--new"><summary><span>+ Pridať nový typ izby</span></summary><?php $form('new', null); ?></details>
<h2>Ostatné izby, príplatky a storno</h2>
<form method="post" class="card stack" data-dirty>
  <?= adm_hidden('stay_save') ?>
  <h3>Izby bez vlastnej stránky</h3>
  <?php adm_rows('other', ['name' => ['Názov', 'wide', 'Rodinná izba'], 'price' => ['Cena €', 'small', '80'], 'desc' => ['Popis', 'wide', 'Pre rodinu do 4 osôb']], array_map(fn($o) => ['name' => $o[0], 'price' => adm_price($o[1]), 'desc' => $o[2] ?? ''], $d['other'] ?? []), 'Pridať izbu'); ?>
  <h3>Príplatky a služby</h3>
  <?php adm_rows('extras', ['name' => ['Služba', 'wide', 'Prístelok'], 'price' => ['Cena (môže byť aj „zdarma“)', 'small', '20 €']], array_map(fn($o) => ['name' => $o[0], 'price' => $o[1]], $d['extras']), 'Pridať službu'); ?>
  <label>Storno podmienky<textarea name="cancellation" rows="3" maxlength="800"><?= e($d['cancellation']) ?></textarea></label>
  <button class="btn btn--primary btn--save">Uložiť</button>
</form>
