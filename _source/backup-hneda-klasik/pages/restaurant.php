<?php
$meta = [
    'title'       => 'Reštaurácia Bystrička pri Martine – slovenská kuchyňa | Eso',
    'description' => 'Reštaurácia penziónu Eso v Bystričke: slovenská a medzinárodná kuchyňa, raňajky formou švédskych stolov, pizzeria a vináreň. Otvorené Po – So 10:00 – 20:00, kapacita 40 miest.',
    'hero'        => true,
];
$schema[] = schema_restaurant();
$schema[] = schema_breadcrumbs([['Domov', '/'], ['Reštaurácia', '/restauracia/']]);
$dm = data('daily-menu');
page_hero('Reštaurácia', 'Chute, ktoré <em>poznáte z domu</em>', 'Slovenská aj medzinárodná kuchyňa z čerstvých surovín. Kapacita reštaurácie je ' . cfg('facts.seats') . ' miest.', 'jedlo-stol', [['Reštaurácia', '/restauracia/']],
  '<div class="hero__actions"><a class="btn btn--accent btn--lg" href="tel:' . e(cfg('phone_intl')) . '">' . icon('phone') . 'Rezervovať stôl</a>' . open_badge('restaurant') . '</div>');
?>
<section class="section">
  <div class="container split">
    <div class="split__text" data-reveal>
      <p class="eyebrow">Naša kuchyňa</p>
      <h2>Tradičné recepty, <em>moderné nápady</em></h2>
      <p class="lead">Naša reštaurácia vás privíta útulnou atmosférou a vynikajúcou kuchyňou. Pripravujeme jedlá z čerstvých a kvalitných surovín, pričom kladieme dôraz na tradičné chute i moderné recepty.</p>
      <p>V ponuke sú jedlá slovenskej aj medzinárodnej kuchyne, pizze a rôzne špeciality reštaurácie. Je to ideálne miesto na rodinný obed, romantickú večeru alebo oslavu so svojimi blízkymi.</p>
      <ul class="tick-list">
        <li><?= icon('check') ?>Slovenská a medzinárodná kuchyňa</li>
        <li><?= icon('check') ?>Čerstvé, kvalitné suroviny</li>
        <li><?= icon('check') ?>Vegetariánske možnosti</li>
        <li><?= icon('check') ?>Oslavy a rodinné stretnutia</li>
      </ul>
    </div>
    <div class="split__media" data-reveal>
      <div class="collage collage--2">
        <?= img('jedlo-kuracie', 'Kuracie prsia s krémovou omáčkou a ryžou', ['class' => 'collage__a', 'sizes' => '(min-width: 900px) 30vw, 60vw']) ?>
        <?= img('jedlo-stol', 'Polievka, hlavné jedlo a nápoje na stole', ['class' => 'collage__b', 'sizes' => '(min-width: 900px) 25vw, 50vw']) ?>
      </div>
    </div>
  </div>
</section>

<section class="section section--sand" id="denne-menu">
  <div class="container">
    <?php section_head('Denné menu', 'Čo varíme <em>tento týždeň</em>'); ?>
    <?php if ($dm['days']): ?>
      <div class="daily" data-reveal>
        <?php if ($dm['valid']): ?><p class="daily__valid">Platí: <?= e($dm['valid']) ?></p><?php endif; ?>
        <?php foreach ($dm['days'] as $day => $items): ?>
          <div class="daily__day"><h3><?= e($day) ?></h3>
            <ul><?php foreach ($items as [$w, $n, $al]): ?><li><span class="w"><?= e($w) ?></span><span class="n"><?= e($n) ?></span><span class="al" title="Alergény"><?= e($al) ?></span></li><?php endforeach; ?></ul>
          </div>
        <?php endforeach; ?>
        <?php if ($dm['note']): ?><p class="muted"><?= e($dm['note']) ?></p><?php endif; ?>
      </div>
    <?php else: ?>
      <div class="notice notice--big" data-reveal>
        <?= icon('utensils') ?>
        <div><b>Aktuálne denné menu vám radi povieme telefonicky</b>
        <p>Zavolajte nám na <a href="tel:<?= e(cfg('phone_intl')) ?>"><?= e(cfg('phone')) ?></a> alebo sa pozrite na našu <a href="<?= e(cfg('social.facebook')) ?>" target="_blank" rel="noopener">Facebook stránku</a>.</p></div>
      </div>
    <?php endif; ?>
  </div>
</section>

<section class="section">
  <div class="container">
    <?php section_head('Raňajky, obed, večera', 'Dobre sa najete <em>počas celého dňa</em>'); ?>
    <div class="features features--3">
      <article class="feature" data-reveal><span class="feature__icon"><?= icon('coffee') ?></span><h3>Raňajky</h3><p>Široký sortiment studených a teplých jedál formou švédskych stolov. Denne 7:00 – 9:00, pre ubytovaných hostí v cene pobytu.</p></article>
      <article class="feature" data-reveal><span class="feature__icon"><?= icon('utensils') ?></span><h3>Obedy a večere</h3><p>Jedlá slovenskej aj medzinárodnej kuchyne a špeciality reštaurácie. Po – So 10:00 – 20:00.</p></article>
      <article class="feature" data-reveal><span class="feature__icon"><?= icon('wine') ?></span><h3>Vináreň</h3><p>Starostlivo vybraný sortiment slovenských aj zahraničných vín a príjemné posedenie v dobrej spoločnosti.</p></article>
    </div>
  </div>
</section>

<section class="section section--dark">
  <div class="container split">
    <div class="split__text" data-reveal>
      <p class="eyebrow eyebrow--amber">Otváracie hodiny</p>
      <h2>Kedy máme <em>otvorené</em></h2>
      <p class="lead">Reštauráciu môžete kontaktovať telefonicky každý deň, aj cez víkend, na čísle <a href="tel:<?= e(cfg('phone_intl')) ?>"><?= e(cfg('phone')) ?></a>.</p>
      <?= hours_html('restaurant') ?>
    </div>
    <div class="split__media" data-reveal>
      <div class="side-card side-card--dark">
        <h3>Radi sa o vás postaráme</h3>
        <p>Plánujete rodinnú oslavu, krstiny alebo firemné stretnutie? Ozvite sa nám a pripravíme ponuku na mieru, vrátane torty z našej cukrárne.</p>
        <a class="btn btn--accent btn--block btn--lg" href="/kontakt/"><?= icon('mail') ?>Napísať nám</a>
        <a class="btn btn--ghost-light btn--block" href="tel:<?= e(cfg('phone_intl')) ?>"><?= icon('phone') ?><?= e(cfg('phone')) ?></a>
      </div>
    </div>
  </div>
</section>

<section class="section">
  <div class="container">
    <?php section_head('Preskúmajte viac', 'Ďalšie chute <em>u nás</em>'); ?>
    <div class="cards-3">
      <a class="mini-card" href="/pizzeria/" data-reveal><?= img('pizza-margherita', '', ['sizes' => '(min-width: 900px) 30vw, 100vw']) ?><div><h3>Pizzeria</h3><p>Pizza z tradičnej pece, rozvoz zdarma v Martine.</p></div></a>
      <a class="mini-card" href="/cukraren/" data-reveal><?= img('zakusky-rezy', '', ['sizes' => '(min-width: 900px) 30vw, 100vw']) ?><div><h3>Cukráreň</h3><p>Domáce zákusky a torty na objednávku.</p></div></a>
      <a class="mini-card" href="/ubytovanie/" data-reveal><?= img('izba-1', '', ['sizes' => '(min-width: 900px) 30vw, 100vw']) ?><div><h3>Ubytovanie</h3><p>Pohodlné izby od 35 € za noc.</p></div></a>
    </div>
  </div>
</section>
