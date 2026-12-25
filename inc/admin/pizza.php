<?php if (!function_exists('cfg')) { http_response_code(403); exit; }
$list = data('pizzas');
$cats = ['maso' => 'Mäsová', 'vege' => 'Vegetariánska', 'more' => 'Ryby a morské plody', 'syr' => 'Syrová'];
$form = function (string $id, ?array $p) use ($cats) {
    $al = $p ? array_map('intval', explode(',', pizza_allergens($p))) : [1, 7]; ?>
  <form method="post" enctype="multipart/form-data" class="stack">
    <?= adm_hidden('pizza_save', ['id' => $id]) ?>
    <div class="grid3">
      <label>Názov<input type="text" name="name" required maxlength="60" value="<?= e($p[0] ?? '') ?>"></label>
      <label>Cena v €<input type="text" name="price" required inputmode="decimal" placeholder="8,50" value="<?= e(adm_price($p[3] ?? '')) ?>"></label>
      <label>Gramáž (g)<input type="text" name="weight" inputmode="numeric" value="<?= e((string)($p[1] ?? '')) ?>"></label>
    </div>
    <label>Zloženie<textarea name="ingredients" rows="2" maxlength="300"><?= e($p[2] ?? '') ?></textarea></label>
    <fieldset class="checks"><legend>Druh</legend><?php foreach ($cats as $k => $l): ?><label><input type="checkbox" name="cats[]" value="<?= $k ?>"<?= in_array($k, $p[4] ?? [], true) ? ' checked' : '' ?>> <?= e($l) ?></label><?php endforeach; ?></fieldset>
    <fieldset class="checks"><legend>Alergény</legend><?php foreach (allergen_short() as $n => $l): ?><label><input type="checkbox" name="al[]" value="<?= $n ?>"<?= in_array($n, $al, true) ? ' checked' : '' ?>> <?= $n ?> · <?= e($l) ?></label><?php endforeach; ?></fieldset>
    <?php adm_photo_field($p ? pizza_photo($p[0]) : ''); ?>
    <button class="btn btn--primary btn--save">Uložiť pizzu</button>
  </form>
<?php }; ?>
<p class="help">Kliknite na pizzu, upravte čo treba a dole stlačte <b>Uložiť pizzu</b>. Novú pridáte cez „+ Pridať novú pizzu“.</p>
<?php adm_filter('Hľadať pizzu'); ?>
<details class="card item item--new"><summary><span>+ Pridať novú pizzu</span></summary><?php $form('new', null); ?></details>
<?php foreach ($list as $i => $p): ?>
<details class="card item" data-row="<?= e($p[0]) ?>"><summary><span><?= e($p[0]) ?></span><em><?= e(money($p[3])) ?></em></summary>
  <?php $form((string)$i, $p); ?>
  <form method="post" class="item__delete"><?= adm_hidden('pizza_delete', ['id' => $i]) ?><button class="btn btn--danger" data-confirm="Naozaj zmazať pizzu <?= e($p[0]) ?>?">Zmazať pizzu</button></form>
</details>
<?php endforeach; ?>
