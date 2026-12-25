<?php if (!function_exists('cfg')) { http_response_code(403); exit; }
$f = storage_path('messages.log');
$blocks = is_file($f) ? preg_split('/(?=^\[\d{4}-\d\d-\d\dT)/m', (string)file_get_contents($f), -1, PREG_SPLIT_NO_EMPTY) : [];
?>
<p class="help">Rezervácie, objednávky a správy z webu, najnovšie hore. Chodia aj na e-mail <b><?= e(cfg('mail_to')) ?></b>. Staršie ako 12 mesiacov sa mažú.</p>
<?php if (!$blocks): ?><p class="card">Zatiaľ žiadne správy.</p><?php endif; ?>
<?php foreach (array_slice(array_reverse($blocks), 0, 100) as $i => $b):
    if (!preg_match('/^\[([^\]]+)\] (MAIL_\w+)\R(.*)$/s', $b, $m)) continue;
    [$title, $rest] = explode("\n", $m[3], 2) + [1 => ''];
    $rest = trim(preg_replace('/^=+\s*|\n--\nOdoslané.*$/s', '', $rest));
    preg_match('/^Meno:\s*(.+)$/m', $rest, $who); ?>
<details class="card item"<?= $i === 0 ? ' open' : '' ?>><summary><span><?= e(trim(str_replace('(penzioneso.sk)', '', $title))) ?> – <?= e($who[1] ?? '') ?></span><em><?= e(date('j. n. Y H:i', strtotime($m[1]))) ?></em></summary>
  <pre class="msg"><?= e($rest) ?></pre>
  <?php if ($m[2] === 'MAIL_FAIL'): ?><p class="alert alert--err">E-mail sa nepodarilo odoslať, ozvite sa zákazníkovi.</p><?php endif; ?>
</details>
<?php endforeach; ?>
