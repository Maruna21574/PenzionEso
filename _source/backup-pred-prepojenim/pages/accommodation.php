<?php
$meta = [
    'title'       => 'Ubytovanie Bystrička pri Martine od ' . money(min_room_price()) . ' | Penzión Eso',
    'description' => 'Ubytovanie v penzióne Eso v Bystričke: izby od ' . money(min_room_price()) . ' za noc, raňajky v cene, Wi-Fi a parkovanie zdarma. Pozrite si cenník a rezervujte online.',
    'hero'        => true,
];
$d = data('rooms');
$schema[] = schema_breadcrumbs([['Domov', '/'], ['Ubytovanie', '/ubytovanie/']]);
page_hero('Ubytovanie', 'Izby, v ktorých sa <em>dobre oddýchne</em>', 'Kapacita penziónu je ' . cfg('facts.rooms') . ' izieb a ' . cfg('facts.beds') . ' lôžok vrátane prístelkov. Vyberte si izbu podľa seba.', 'budova', [['Ubytovanie', '/ubytovanie/']],
  '<div class="hero__actions"><a class="btn btn--accent btn--lg" href="/rezervacia/">' . icon('calendar') . 'Rezervovať</a><a class="btn btn--ghost-light btn--lg" href="#cennik">Cenník</a></div>');
page_facts([
    ['bed', 'Kapacita', 'izieb', '', cfg('facts.rooms')],
    ['users', 'Vrátane prístelkov', 'lôžok', '', cfg('facts.beds')],
    ['calendar', 'Cena za noc', 'od ' . money(min_room_price()), '#cennik'],
    ['coffee', 'V cene pobytu', 'raňajky'],
]);
?>
<section class="section">
  <div class="container">
    <?php if (rooms_full()) { full_notice(); echo '<br>'; } ?>
    <?php section_head('Typy izieb', 'Vyberte si <em>svoju izbu</em>', 'Všetky izby majú vlastnú kúpeľňu, televízor, Wi-Fi, telefón a trezor. Raňajky a parkovanie sú v cene.'); ?>
    <div class="room-rows">
      <?php foreach ($d['rooms'] as $r) room_card($r); ?>
    </div>
  </div>
</section>

<section class="section section--sand">
  <div class="container">
    <?php section_head('V cene pobytu', 'Čo máte <em>vždy zahrnuté</em>'); ?>
    <div class="features features--4">
      <?php foreach ([
        ['coffee', 'Raňajky', 'Švédske stoly denne ' . breakfast_text() . ', teplé aj studené jedlá.'],
        ['wifi', 'Wi-Fi', 'Rýchle pripojenie v celom penzióne zdarma.'],
        ['car', 'Parkovanie', 'Monitorované a uzamykateľné parkovisko pri budove.'],
        ['baby', 'Detská postieľka', 'Pre rodiny s najmenšími zdarma na požiadanie.'],
      ] as [$ic, $t, $x]): ?>
      <article class="feature" data-reveal><span class="feature__icon"><?= icon($ic) ?></span><h3><?= e($t) ?></h3><p><?= e($x) ?></p></article>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<?php marquee(['Raňajky v cene', 'Wi-Fi zdarma', 'Parkovanie zdarma', 'Vlastná kúpeľňa', 'Pod Malou Fatrou']); ?>

<section class="section" id="cennik">
  <div class="container">
    <?php section_head('Cenník ubytovania', 'Jasné ceny, <em>žiadne prekvapenia</em>', 'Ceny sú uvedené v eurách za izbu a noc.'); ?>
    <div class="price-cols">
    <div>
    <h3>Izby</h3>
    <div class="price-table" data-reveal>
      <?php foreach (rooms_pricelist() as [$name, $price]): ?>
      <div class="price-row"><span><?= e($name) ?></span><i></i><b><?= e(money($price, false)) ?></b></div>
      <?php endforeach; ?>
    </div>
    </div>
    <div>
    <h3>Doplnkové služby</h3>
    <div class="price-table price-table--soft" data-reveal>
      <?php foreach ($d['extras'] as [$name, $price]): ?>
      <div class="price-row"><span><?= e($name) ?></span><i></i><b><?= e($price) ?></b></div>
      <?php endforeach; ?>
    </div>
    <aside class="notice" data-reveal>
      <?= icon('shield') ?>
      <div><b>Storno podmienky</b><p><?= e($d['cancellation']) ?></p></div>
    </aside>
    </div>
    </div>
    <p class="center mt"><a class="btn btn--primary btn--lg" href="/rezervacia/"><?= icon('calendar') ?>Rezervovať pobyt</a></p>
  </div>
</section>

<section class="section section--dark">
  <div class="container split">
    <div class="split__text" data-reveal>
      <p class="eyebrow eyebrow--amber">Raňajky a večere</p>
      <h2>Stravovanie <em>priamo v penzióne</em></h2>
      <p class="lead">Ráno vás čakajú bohaté raňajky, cez deň a večer reštaurácia so slovenskou aj medzinárodnou kuchyňou, pizzeria a vináreň.</p>
      <a class="btn btn--accent" href="/restauracia/">Pozrieť reštauráciu<?= icon('arrow') ?></a>
    </div>
    <div class="split__media" data-reveal><div class="frame"><?= img('jedlo-kuracie', 'Podávané jedlo v reštaurácii penziónu', ['sizes' => '(min-width: 900px) 45vw, 100vw']) ?></div></div>
  </div>
</section>

<?php stay_cta(); ?>
<?php faq_block(array_slice(data('faq'), 0, 5), 'Otázky k ubytovaniu'); ?>
<?php $schema[] = schema_faq(array_slice(data('faq'), 0, 5)); ?>
