<?php if (!function_exists('cfg')) { http_response_code(403); exit; }
$labels = ['pending' => 'Čakajú', 'approved' => 'Na webe', 'hidden' => 'Skryté'];
$sources = ['google' => 'Google', 'web' => 'Napísané na webe'];
$filter = (string)($_GET['f'] ?? '');
if (!isset($labels[$filter])) $filter = $pending ? 'pending' : 'approved';
$list = array_filter($reviews, fn($r) => $r['status'] === $filter);

// polia spoločné pre pridanie aj úpravu
$fields = function (array $r) use ($sources): void { ?>
  <label>Meno<input type="text" name="name" maxlength="60" required value="<?= e($r['name'] ?? '') ?>"></label>
  <label>Hviezdičky<select name="stars"><?php for ($i = 5; $i >= 1; $i--): ?><option value="<?= $i ?>"<?= (int)($r['stars'] ?? 5) === $i ? ' selected' : '' ?>><?= $i ?></option><?php endfor; ?></select></label>
  <label>Odkiaľ<select name="source"><?php foreach ($sources as $k => $l): ?><option value="<?= $k ?>"<?= ($r['source'] ?? 'google') === $k ? ' selected' : '' ?>><?= e($l) ?></option><?php endforeach; ?></select></label>
  <label>Text recenzie<textarea name="text" rows="4" maxlength="1500" required><?= e($r['text'] ?? '') ?></textarea></label>
  <label style="display:flex;align-items:center;gap:.6rem"><input type="checkbox" name="translated" value="1"<?= !empty($r['translated']) ? ' checked' : '' ?>> Preložené z iného jazyka</label>
<?php };
?>
<p class="help">Poradie na webe je rovnaké ako tu. Na úvodnej stránke sa ukáže prvých 12 recenzií z Google, na podstránke Recenzie všetky.</p>

<details class="card">
  <summary><b>+ Pridať recenziu</b></summary>
  <form method="post" class="stack">
    <?= adm_hidden('review', ['do' => 'add', 'filter' => 'approved']) ?>
    <?php $fields([]); ?>
    <button class="btn btn--primary">Pridať a zverejniť</button>
  </form>
</details>

<div class="tabs">
  <?php foreach ($labels as $k => $label): ?>
  <a href="/admin/?s=recenzie&amp;f=<?= $k ?>"<?= $filter === $k ? ' aria-current="page"' : '' ?>><?= e($label) ?> <b><?= count(array_filter($reviews, fn($r) => $r['status'] === $k)) ?></b></a>
  <?php endforeach; ?>
</div>
<?php if (!$list): ?><p class="card empty">Tu zatiaľ nič nie je.</p><?php endif; ?>
<?php foreach ($list as $r): $keep = ['id' => $r['id'], 'filter' => $filter]; ?>
<article class="card review">
  <header><div><b><?= e($r['name']) ?></b> <span class="stars"><?= str_repeat('★', (int)$r['stars']) . str_repeat('☆', 5 - (int)$r['stars']) ?></span></div><small><?= e($sources[$r['source']] ?? '') ?><?= $r['date'] ? ' · ' . e(date('j. n. Y', strtotime($r['date']))) : '' ?></small></header>
  <p><?= nl2br(e($r['text'])) ?></p>
  <form method="post" class="row">
    <?= adm_hidden('review', $keep) ?>
    <?php if ($r['status'] !== 'approved'): ?><button class="btn btn--primary" name="do" value="approved">Schváliť a zverejniť</button><?php endif; ?>
    <?php if ($r['status'] !== 'hidden'): ?><button class="btn" name="do" value="hidden"><?= $r['status'] === 'pending' ? 'Zamietnuť' : 'Skryť z webu' ?></button><?php endif; ?>
    <button class="btn" name="do" value="top">Posunúť na začiatok</button>
    <button class="btn btn--danger" name="do" value="delete" data-confirm="Naozaj natrvalo zmazať túto recenziu?">Zmazať</button>
  </form>
  <details>
    <summary>Upraviť</summary>
    <form method="post" class="stack">
      <?= adm_hidden('review', $keep + ['do' => 'save']) ?>
      <?php $fields($r); ?>
      <button class="btn btn--primary">Uložiť zmeny</button>
    </form>
  </details>
</article>
<?php endforeach; ?>
