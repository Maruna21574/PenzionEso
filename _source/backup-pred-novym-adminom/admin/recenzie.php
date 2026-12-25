<?php if (!function_exists('cfg')) { http_response_code(403); exit; }
$labels = ['pending' => 'Čakajú', 'approved' => 'Na webe', 'hidden' => 'Skryté'];
$filter = (string)($_GET['f'] ?? '');
if (!isset($labels[$filter])) $filter = $pending ? 'pending' : 'approved';
$list = array_filter($reviews, fn($r) => $r['status'] === $filter);
?>
<div class="tabs">
  <?php foreach ($labels as $k => $label): ?>
  <a href="/admin/?s=recenzie&amp;f=<?= $k ?>"<?= $filter === $k ? ' aria-current="page"' : '' ?>><?= e($label) ?> <b><?= count(array_filter($reviews, fn($r) => $r['status'] === $k)) ?></b></a>
  <?php endforeach; ?>
</div>
<?php if (!$list): ?><p class="card empty">Tu zatiaľ nič nie je.</p><?php endif; ?>
<?php foreach ($list as $r): ?>
<article class="card review">
  <header><div><b><?= e($r['name']) ?></b> <span class="stars"><?= str_repeat('★', (int)$r['stars']) . str_repeat('☆', 5 - (int)$r['stars']) ?></span></div><small><?= $r['date'] ? e(date('j. n. Y H:i', strtotime($r['date']))) : 'pôvodná' ?></small></header>
  <p><?= nl2br(e($r['text'])) ?></p>
  <form method="post" class="row">
    <?= csrf_field() ?><input type="hidden" name="action" value="review"><input type="hidden" name="id" value="<?= e($r['id']) ?>"><input type="hidden" name="filter" value="<?= e($filter) ?>">
    <?php if ($r['status'] !== 'approved'): ?><button class="btn btn--primary" name="do" value="approved">Schváliť a zverejniť</button><?php endif; ?>
    <?php if ($r['status'] !== 'hidden'): ?><button class="btn" name="do" value="hidden"><?= $r['status'] === 'pending' ? 'Zamietnuť' : 'Skryť z webu' ?></button><?php endif; ?>
    <button class="btn btn--danger" name="do" value="delete" data-confirm="Naozaj natrvalo zmazať túto recenziu?">Zmazať</button>
  </form>
</article>
<?php endforeach; ?>
