<?php
$meta = [
    'title'       => 'Denné menu a jedálny lístok – Penzión Eso, Bystrička',
    'description' => 'Denné menu a celý jedálny lístok reštaurácie Eso v Bystričke pri Martine: polievky, hlavné jedlá, pizza a nápoje s cenami a alergénmi.',
    'hero'        => true,
];
$schema[] = schema_breadcrumbs([['Domov', '/'], ['Menu', '/menu/']]);
$card = menus()['card'];
page_hero('Kuchyňa', 'Denné menu a <em>jedálny lístok</em>', 'Pozrite sa, čo dnes varíme. Stôl si rezervujete telefonicky.', 'jedlo-steak', [['Menu', '/menu/']],
  '<div class="hero__actions"><a class="btn btn--accent btn--lg" href="#denne-menu">' . icon('utensils') . 'Denné menu</a><a class="btn btn--ghost-light btn--lg" href="#jedalny-listok">Jedálny lístok</a></div>');
?>
<section class="section section--sand" id="denne-menu">
  <div class="container">
    <?php section_head('Denné menu', 'Čo <em>dnes varíme</em>'); ?>
    <?php daily_menu_block(); ?>
  </div>
</section>

<section class="section" id="jedalny-listok">
  <div class="container">
    <?php $mc = data('menu-card'); section_head('Jedálny lístok', 'Celá naša <em>ponuka</em>'); ?>
    <?php if ($card['files']) menu_files($card['files'], 'Jedálny lístok'); ?>

    <div class="mcard" data-noedit data-mcard>
      <nav class="chips-filter mcard__nav" aria-label="Kategórie lístka">
        <?php foreach ($mc['groups'] as $key => [$label]): ?><a class="chip" href="#listok-<?= $key ?>"><?= e($label) ?></a><?php endforeach; ?>
      </nav>

      <?php foreach ($mc['groups'] as $key => [$label, $cats]): ?>
      <h3 class="mcard__title" id="listok-<?= $key ?>"><?= e($label) ?></h3>
      <div class="mcard__cols">
        <?php if ($key === 'pizza'): ?>
        <details class="mcat" open>
          <summary>Pizza z našej pece <span><?= count(data('pizzas')) ?></span></summary>
          <ul>
            <?php foreach (data('pizzas') as $row): [$n, $g, $ing, $price] = $row; ?>
            <li><b><?= e($n) ?></b><span><?= e(money($price)) ?></span><small><?= (int)$g ?> g · <?= e($ing) ?> <?= pizza_allergens($row) !== '' ? ' · alergény ' . e(pizza_allergens($row)) : '' ?></small></li>
            <?php endforeach; ?>
          </ul>
        </details>
        <?php endif; ?>
        <?php foreach ($cats as $id => [$title, $items]): ?>
        <details class="mcat"<?= $id === array_key_first($cats) && $key !== 'pizza' ? ' open' : '' ?>>
          <summary><?= e($title) ?> <span><?= count($items) ?></span></summary>
          <ul>
            <?php foreach ($items as [$amount, $name, $price, $al]): ?>
            <li><b><?= e($name) ?></b><span><?= e(money($price)) ?></span><small><?= e($amount) ?><?= $al !== '' ? ' · alergény ' . e($al) : '' ?></small></li>
            <?php endforeach; ?>
          </ul>
        </details>
        <?php endforeach; ?>
      </div>
      <?php if ($key === 'pizza'): ?><p><a class="btn btn--primary" href="/pizzeria/"><?= icon('phone') ?>Pizzeria a rozvoz</a></p><?php endif; ?>
      <?php endforeach; ?>

      <div class="mcard__foot">
        <p><b>Ceny platné od <?= e($mc['valid']) ?>.</b> <?= e(implode(' ', $mc['notes'])) ?></p>
        <p><b>Alergény:</b> <?php foreach ($mc['allergens'] as $no => $name) echo $no . ' – ' . e($name) . ($no < 14 ? ', ' : '.'); ?></p>
      </div>
    </div>
  </div>
</section>
