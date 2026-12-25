<?php
$meta = [
    'title'       => 'Denné menu a jedálny lístok – Penzión Eso, Bystrička',
    'description' => 'Aktuálne denné menu a jedálny lístok reštaurácie a pizzerie Eso v Bystričke pri Martine.',
    'hero'        => true,
];
$schema[] = schema_breadcrumbs([['Domov', '/'], ['Menu', '/menu/']]);
$card = menus()['card'];
page_hero('Kuchyňa', 'Denné menu a <em>jedálny lístok</em>', 'Pozrite sa, čo dnes varíme. Stôl si rezervujete telefonicky.', 'jedlo-stol', [['Menu', '/menu/']],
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
    <?php section_head('Jedálny lístok', 'Celá naša <em>ponuka</em>'); ?>
    <?php if ($card['files']): menu_files($card['files'], 'Jedálny lístok'); else: ?>
      <div class="notice notice--big">
        <?= icon('utensils') ?>
        <div><b>Celý jedálny lístok vám radi povieme telefonicky</b>
        <p>Zavolajte nám na <a href="tel:<?= e(cfg('phone_intl')) ?>"><?= e(cfg('phone')) ?></a>. Ponuku pizze nájdete nižšie.</p></div>
      </div>
    <?php endif; ?>

    <h3 class="plist__title">Pizza z našej pece</h3>
    <ul class="plist">
      <?php foreach (data('pizzas') as [$n, $g, $ing, $price]): ?>
      <li><b><?= e($n) ?></b><span><?= e(money($price)) ?></span><small><?= (int)$g ?> g · <?= e($ing) ?></small></li>
      <?php endforeach; ?>
    </ul>
    <p><a class="btn btn--primary" href="/pizzeria/">Pizzeria a rozvoz</a></p>
  </div>
</section>
