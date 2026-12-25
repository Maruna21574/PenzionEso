<?php
$cakes = data('cakes');
$meta = ['title' => 'Cenník zákuskov, zloženie a alergény | Cukráreň Eso', 'description' => 'Cenník ' . count($cakes) . ' zákuskov z cukrárne Eso v Bystričke pri Martine: cena za kus, váha, zloženie a alergény. Objednávky aspoň 2 dni vopred.'];
$schema[] = schema_bakery();
$schema[] = schema_breadcrumbs([['Domov', '/'], ['Cukráreň', '/cukraren/'], ['Cenník zákuskov', '/cennik-zakuskov/']]);
page_hero('Cukráreň', 'Cenník <em>zákuskov</em>', 'Ceny za kus s DPH. Zákusky si vyzdvihnete u nás, objednajte ich aspoň 2 dni vopred.', 'torta-malinova', [['Cukráreň', '/cukraren/'], ['Cenník zákuskov', '']],
  '<div class="hero__actions"><a class="btn btn--accent btn--lg" href="/cukraren/#cennik">' . icon('cake') . 'Poskladať krabičku</a><a class="btn btn--ghost-light btn--lg" href="/cukraren/#objednavka">Objednať tortu</a></div>');
?>
<section class="section"><div class="container">
  <ul class="cake-list">
    <?php foreach ($cakes as [$n, $g, $p]): $i = cake_info($n); ?>
    <li>
      <h2><?= e($n) ?></h2><b><?= e(money($p)) ?></b>
      <p><?= (int)$g ?> g<?= $i['taste'] ? ' · ' . e($i['taste']) : '' ?></p>
      <?php if ($i['ingredients']): ?><p><strong>Zloženie:</strong> <?= e($i['ingredients']) ?></p><?php endif; ?>
      <p><strong>Alergény:</strong> <?= e(implode(', ', array_values(array_intersect_key(allergen_names(), array_flip($i['allergens'])))) ?: 'informácie na vyžiadanie') ?><?= $i['verified'] ? '' : ' (orientačné, neoverené)' ?></p>
    </li>
    <?php endforeach; ?>
  </ul>
</div></section>

