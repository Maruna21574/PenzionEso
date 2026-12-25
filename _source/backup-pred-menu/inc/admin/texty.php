<?php if (!function_exists('cfg')) { http_response_code(403); exit; }
$pages = editable_pages();
$scope = (string)($_GET['p'] ?? 'home');
if (!isset($pages[$scope])) $scope = 'home';

// stránku vykreslíme s pôvodnými textami a vyzbierame ich po sekciách
[, $html] = render_page($pages[$scope][1]);
$groups = []; $seen = [];
walk_texts($html, $scope === 'common' ? 'home' : $scope, function ($s, $key, $tag, $section) use ($scope, &$groups, &$seen) {
    if (($scope === 'common') !== ($s === 'common') || isset($seen[$key])) return null;
    $seen[$key] = true;
    $groups[$section][] = [$key, $tag];
    return null;
});
$saved = store_read('content')[$scope] ?? [];
$kind = fn(string $tag): string => ['h1' => 'Hlavný nadpis', 'h2' => 'Nadpis', 'h3' => 'Podnadpis', 'h4' => 'Podnadpis', 'em' => 'Zvýraznená časť nadpisu', 'p' => 'Text', 'li' => 'Položka zoznamu', 'a' => 'Odkaz / tlačidlo', 'button' => 'Tlačidlo', 'summary' => 'Otázka'][$tag] ?? 'Text';
?>
<div class="split">
  <nav class="card pages" aria-label="Stránky">
    <?php foreach ($pages as $k => [$label]): ?>
    <a href="/admin/?s=texty&amp;p=<?= e(rawurlencode($k)) ?>"<?= $k === $scope ? ' aria-current="page"' : '' ?>><?= e($label) ?></a>
    <?php endforeach; ?>
  </nav>
  <form method="post" class="editor" data-guard>
    <?= csrf_field() ?><input type="hidden" name="action" value="texts"><input type="hidden" name="scope" value="<?= e($scope) ?>">
    <input type="search" class="search" placeholder="Hľadať v textoch tejto stránky…" data-search aria-label="Hľadať v textoch">
    <?php $i = 0; $n = 0; foreach ($groups as $items):
        $title = $scope === 'common' ? 'Menu a päta' : '';
        foreach ($items as [$key, $tag]) { if ($title === '' && in_array($tag, ['h1', 'h2'], true)) $title = $key; }
        $n++; ?>
    <details class="card group"<?= $n === 1 ? ' open' : '' ?>>
      <summary><?= e($title ?: 'Sekcia ' . $n) ?> <small><?= count($items) ?></small></summary>
      <?php foreach ($items as [$key, $tag]): $val = $saved[$key] ?? $key; ?>
      <label class="field<?= isset($saved[$key]) ? ' is-changed' : '' ?>">
        <span><?= e($kind($tag)) ?><?php if (isset($saved[$key])): ?> <em>upravené – pôvodne: <?= e($key) ?></em><?php endif; ?></span>
        <input type="hidden" name="orig[<?= $i ?>]" value="<?= e($key) ?>">
        <textarea name="val[<?= $i ?>]" rows="<?= max(1, (int)ceil(mb_strlen($val) / 70)) ?>"><?= e($val) ?></textarea>
      </label>
      <?php $i++; endforeach; ?>
    </details>
    <?php endforeach; ?>
    <input type="hidden" name="end" value="1">
    <div class="savebar"><span class="muted">Prázdne pole vráti pôvodný text.</span><a class="btn" href="<?= e(url($pages[$scope][1])) ?>" target="_blank" rel="noopener">Zobraziť stránku ↗</a><button class="btn btn--primary">Uložiť zmeny</button></div>
  </form>
</div>
