<?php
$meta = [
    'title'       => 'Reštaurácia Bystrička pri Martine – slovenská kuchyňa | Eso',
    'description' => 'Reštaurácia penziónu Eso v Bystričke pri Martine: slovenská a medzinárodná kuchyňa, denné menu, raňajky, pizza a vináreň. Príďte na obed.',
    'hero'        => true,
];
$schema[] = schema_restaurant();
$schema[] = schema_breadcrumbs([['Domov', '/'], ['Reštaurácia', '/restauracia/']]);
page_hero('Reštaurácia', 'Chute, ktoré <em>poznáte z domu</em>', 'Slovenská aj medzinárodná kuchyňa z čerstvých surovín. Kapacita reštaurácie je ' . cfg('facts.seats') . ' miest.', 'jedlo-obsluha', [['Reštaurácia', '/restauracia/']],
  '<div class="hero__actions"><a class="btn btn--accent btn--lg" href="tel:' . e(cfg('phone_intl')) . '">' . icon('phone') . 'Rezervovať stôl</a>' . open_badge('restaurant') . '</div>');
page_facts([
    ['clock', 'Otvorené', hours_line('restaurant')],
    ['coffee', 'Raňajky denne', breakfast_text()],
    ['users', 'Kapacita', 'miest', '', cfg('facts.seats')],
    ['phone', 'Rezervácia stola', cfg('phone'), 'tel:' . cfg('phone_intl')],
]);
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
      <div class="duo">
        <?= img('jedlo-kuracie', 'Kuracie prsia s krémovou omáčkou a ryžou', ['sizes' => '(min-width: 900px) 30vw, 60vw']) ?>
        <?= img('jedlo-stol', 'Polievka, hlavné jedlo a nápoje na stole', ['sizes' => '(min-width: 900px) 25vw, 50vw']) ?>
      </div>
    </div>
  </div>
</section>

<?php marquee(['Domáca kuchyňa', 'Raňajky', 'Denné menu', 'Vináreň', 'Rodinné oslavy']); ?>

<section class="section section--sand" id="denne-menu">
  <div class="container">
    <?php section_head('Denné menu', 'Čo varíme <em>tento týždeň</em>'); ?>
    <?php daily_menu_block(); ?>
    <p class="daily__more"><a class="btn btn--primary" href="/menu/#jedalny-listok">Celý jedálny lístok</a></p>
  </div>
</section>

<section class="section">
  <div class="container">
    <?php section_head('Raňajky, obed, večera', 'Dobre sa najete <em>počas celého dňa</em>'); ?>
    <div class="features features--3">
      <article class="feature" data-reveal><span class="feature__icon"><?= icon('coffee') ?></span><h3>Raňajky</h3><p>Široký sortiment studených a teplých jedál formou švédskych stolov. Denne <?= e(breakfast_text()) ?>, pre ubytovaných hostí v cene pobytu.</p></article>
      <article class="feature" data-reveal><span class="feature__icon"><?= icon('utensils') ?></span><h3>Obedy a večere</h3><p>Jedlá slovenskej aj medzinárodnej kuchyne a špeciality reštaurácie. <?= e(hours_line('restaurant')) ?>.</p></article>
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
      <?= hours_grouped('restaurant') ?>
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
    <div class="offer offer--3">
      <?php foreach ([
        ['/pizzeria/',   'pizza-margherita', 'Pizzeria',    'Pizza z tradičnej pece, rozvoz zdarma v Martine.', 'od ' . money(min_pizza_price())],
        ['/cukraren/',   'zakusky-rezy',     'Cukráreň',    'Domáce zákusky a torty na objednávku.',             'na objednávku'],
        ['/ubytovanie/', 'izba-1',           'Ubytovanie',  'Pohodlné izby s raňajkami v cene.',                 'od ' . money(min_room_price())],
      ] as [$href, $im, $t, $d, $tag]): ?>
      <a class="offer-card" href="<?= e($href) ?>" data-reveal>
        <?= img($im, '', ['sizes' => '(min-width: 900px) 30vw, 100vw']) ?>
        <div><h3><?= e($t) ?></h3><p><?= e($d) ?></p><span><?= e($tag) ?><?= icon('arrow') ?></span></div>
      </a>
      <?php endforeach; ?>
    </div>
  </div>
</section>
