<?php if (!function_exists('cfg')) { http_response_code(403); exit; } ?>
<p class="muted">Tieto údaje vidia zákazníci po kliknutí na „i“ pri zákusku. Predvyplnené sú <strong>len podľa bežnej receptúry</strong>. Upravte ich podľa vašich receptov a zaškrtnite „Údaje sú overené“. Kým to neurobíte, web pri zákusku upozorňuje, že údaje nie sú overené.</p>
<?php
$all = data('cakes');
$done = count(array_filter($all, fn($c) => cake_info($c[0])['verified']));
?>
<p><strong>Overené: <?= $done ?> z <?= count($all) ?></strong></p>
<?php foreach ($all as $i => [$name]): $info = cake_info($name); ?>
<details class="card cake-edit" id="z-<?= $i ?>">
  <summary><span><?= e($name) ?></span><em class="<?= $info['verified'] ? 'is-ok' : '' ?>"><?= $info['verified'] ? 'overené' : 'neoverené' ?></em></summary>
  <form method="post">
    <?= csrf_field() ?><input type="hidden" name="action" value="cake_info"><input type="hidden" name="id" value="<?= $i ?>">
    <label>Chuť<textarea name="taste" rows="2" maxlength="300"><?= e($info['taste']) ?></textarea></label>
    <label>Zloženie<textarea name="ingredients" rows="3" maxlength="800"><?= e($info['ingredients']) ?></textarea></label>
    <fieldset><legend>Alergény</legend>
      <?php foreach (allergen_names() as $key => $label): ?>
      <label><input type="checkbox" name="allergens[]" value="<?= e($key) ?>"<?= in_array($key, $info['allergens'], true) ? ' checked' : '' ?>> <?= e($label) ?></label>
      <?php endforeach; ?>
    </fieldset>
    <label class="cake-edit__ok"><input type="checkbox" name="verified" value="1"<?= $info['verified'] ? ' checked' : '' ?>> Údaje sú overené podľa našej receptúry</label>
    <button class="btn btn--primary">Uložiť</button>
  </form>
</details>
<?php endforeach; ?>
