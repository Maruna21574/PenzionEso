<?php
$meta = [
    'title'       => 'Cukráreň Bystrička – domáce zákusky a torty na objednávku | Eso',
    'description' => 'Domáca cukráreň penziónu Eso: čerstvé zákusky od 0,50 €, torty na svadby, oslavy a krstiny na objednávku. Cenník, trvanlivosť a objednávky na 043/413 51 54.',
    'hero'        => true,
];
$cakes = data('cakes');
$life = [1 => 'do 3 dní', 2 => 'do 10 dní', 3 => 'do 20 dní'];
$schema[] = schema_bakery();
$schema[] = schema_breadcrumbs([['Domov', '/'], ['Cukráreň', '/cukraren/']]);
page_hero('Cukráreň', 'Sladké <em>potešenie</em> z domácej výroby', 'Zákusky, torty a koláče pripravujeme z kvalitných surovín, s dôrazom na čerstvosť a presne podľa vašich predstáv.', 'torta-ovocna', [['Cukráreň', '/cukraren/']],
  '<div class="hero__actions"><a class="btn btn--accent btn--lg" href="tel:' . e(cfg('phone_intl')) . '">' . icon('phone') . 'Objednať tortu</a><a class="btn btn--ghost-light btn--lg" href="#cennik">Cenník zákuskov</a></div>');
?>
<section class="section">
  <div class="container split">
    <div class="split__text" data-reveal>
      <p class="eyebrow">Naša cukráreň</p>
      <h2>Torty na <em>najkrajšie chvíle</em></h2>
      <p class="lead">Objednať si u nás môžete torty na oslavy, svadby, krstiny či iné špeciálne príležitosti, ale aj menšie zákusky na posedenie s rodinou alebo priateľmi.</p>
      <p>Všetko vyrábame z kvalitných surovín a s dôrazom na čerstvosť, aby si každá sladkosť zachovala svoju chuť aj vzhľad.</p>
      <ul class="occasion-list">
        <li><?= icon('heart') ?>Svadby</li><li><?= icon('cake') ?>Oslavy</li><li><?= icon('baby') ?>Krstiny</li><li><?= icon('coffee') ?>Posedenie s rodinou</li>
      </ul>
    </div>
    <div class="split__media" data-reveal>
      <div class="mosaic">
        <?= img('zakusky-rezy', 'Zákusky s lesným ovocím', ['sizes' => '(min-width: 900px) 25vw, 50vw']) ?>
        <?= img('zakusky-cheesecake', 'Cheesecake s jahodou', ['sizes' => '(min-width: 900px) 20vw, 50vw']) ?>
        <?= img('zakusky-cokolada', 'Čokoládová torta', ['sizes' => '(min-width: 900px) 20vw, 50vw']) ?>
        <?= img('zakusky-kremes', 'Krémeš', ['sizes' => '(min-width: 900px) 25vw, 50vw']) ?>
      </div>
    </div>
  </div>
</section>

<section class="section section--sand" id="cennik">
  <div class="container container--narrow">
    <?php section_head('Cenník zákuskov', 'Čerstvé a <em>domáce</em>', 'Ceny sú za kus s DPH. Pri každom zákusku uvádzame odporúčanú dobu spotreby.'); ?>
    <div class="cake-list" data-reveal>
      <?php foreach ($cakes as [$n, $g, $p, $l]): ?>
      <div class="cake-row"><div><b><?= e($n) ?></b><small><?= (int)$g ?> g · spotrebujte <?= e($life[$l]) ?></small></div><i></i><span><?= e(money($p)) ?></span></div>
      <?php endforeach; ?>
    </div>
    <p class="muted center mt">Zákusky pripravujeme na objednávku – dostupnosť a čerstvosť vám radi potvrdíme telefonicky.</p>
  </div>
</section>

<section class="section">
  <div class="container">
    <?php section_head('Ako objednať', 'Objednávka <em>v troch krokoch</em>'); ?>
    <div class="order-steps">
      <div class="order-step" data-reveal><span><?= icon('phone') ?></span><div><b>1. Zavolajte</b><p>Na čísle <a href="tel:<?= e(cfg('phone_intl')) ?>"><?= e(cfg('phone')) ?></a> aspoň <strong>2 – 3 dni vopred</strong>.</p></div></div>
      <div class="order-step" data-reveal><span><?= icon('cake') ?></span><div><b>2. Dohodneme detaily</b><p>Veľkosť, príchuť, výzdoba a termín prevzatia.</p></div></div>
      <div class="order-step" data-reveal><span><?= icon('check') ?></span><div><b>3. Prevezmete čerstvé</b><p>Pri svadbách a veľkých zákazkách objednávajte s väčším predstihom.</p></div></div>
    </div>
  </div>
</section>

<section class="section section--sand">
  <div class="container reserve">
    <div class="reserve__form" data-reveal>
      <p class="eyebrow">Dopyt na tortu</p>
      <h2>Napíšte nám, <em>čo si predstavujete</em></h2>
      <p class="lead">Uveďte príležitosť, termín a počet osôb. Ozveme sa vám s návrhom.</p>
    </div>
    <div class="reserve__side" data-reveal><?php contact_form('kontakt', 'Objednávka torty', 'Napíšte príležitosť, termín a približný počet osôb.'); ?></div>
  </div>
</section>
