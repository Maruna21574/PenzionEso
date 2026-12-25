<?php if (!function_exists('cfg')) { http_response_code(403); exit; }
$list = data('cakes');
$form = function (string $id, ?array $c) {
    $info = $c ? cake_info($c[0]) : ['taste' => '', 'ingredients' => '', 'allergens' => [], 'verified' => false];
    require_once dirname(__DIR__) . '/cake-art.php';
    $group = $c ? ($c[4] ?? cake_look($c[0])[0]) : 'rezy'; ?>
  <form method="post" enctype="multipart/form-data" class="stack">
    <?= adm_hidden('cake_save', ['id' => $id]) ?>
    <div class="grid3">
      <label>Názov<input type="text" name="name" required maxlength="80" value="<?= e($c[0] ?? '') ?>"></label>
      <label>Cena za kus v €<input type="text" name="price" required inputmode="decimal" placeholder="2,50" value="<?= e(adm_price($c[2] ?? '')) ?>"></label>
      <label>Váha (g)<input type="text" name="weight" inputmode="numeric" value="<?= e((string)($c[1] ?? '')) ?>"></label>
      <label>Spotrebovať<select name="life"><?php foreach ([1 => 'do 3 dní', 2 => 'do 10 dní', 3 => 'do 20 dní'] as $k => $l): ?><option value="<?= $k ?>"<?= ($c[3] ?? 1) == $k ? ' selected' : '' ?>><?= $l ?></option><?php endforeach; ?></select></label>
      <label>Skupina<select name="group"><?php foreach (['rezy' => 'Rezy a kocky', 'drobne' => 'Guľky a venčeky', 'pecivo' => 'Drobné pečivo'] as $k => $l): ?><option value="<?= $k ?>"<?= $group === $k ? ' selected' : '' ?>><?= $l ?></option><?php endforeach; ?></select></label>
    </div>
    <label>Chuť<textarea name="taste" rows="2" maxlength="300"><?= e($info['taste']) ?></textarea></label>
    <label>Zloženie<textarea name="ingredients" rows="3" maxlength="800"><?= e($info['ingredients']) ?></textarea></label>
    <fieldset class="checks"><legend>Alergény</legend><?php foreach (allergen_names() as $k => $l): ?><label><input type="checkbox" name="allergens[]" value="<?= e($k) ?>"<?= in_array($k, $info['allergens'], true) ? ' checked' : '' ?>> <?= e($l) ?></label><?php endforeach; ?></fieldset>
    <label class="check1"><input type="checkbox" name="verified" value="1"<?= $info['verified'] ? ' checked' : '' ?>> Zloženie a alergény sú overené podľa našej receptúry</label>
    <?php adm_photo_field($c ? cake_photo($c[0]) : ''); ?>
    <button class="btn btn--primary btn--save">Uložiť zákusok</button>
  </form>
<?php }; ?>
<p class="help">Kliknite na zákusok, upravte ho a stlačte <b>Uložiť zákusok</b>. Kým nezaškrtnete „overené“, web pri zákusku upozorňuje, že údaje nie sú overené.</p>
<?php adm_filter('Hľadať zákusok'); ?>
<details class="card item item--new"><summary><span>+ Pridať nový zákusok</span></summary><?php $form('new', null); ?></details>
<?php foreach ($list as $i => $c): ?>
<details class="card item" data-row="<?= e($c[0]) ?>"><summary><span><?= e($c[0]) ?></span><em><?= e(money($c[2])) ?><?= cake_info($c[0])['verified'] ? '' : ' <i class="status status--new">neoverené</i>' ?></em></summary>
  <?php $form((string)$i, $c); ?>
  <form method="post" class="item__delete"><?= adm_hidden('cake_delete', ['id' => $i]) ?><button class="btn btn--danger" data-confirm="Naozaj zmazať zákusok <?= e($c[0]) ?>?">Zmazať zákusok</button></form>
</details>
<?php endforeach; ?>
