<?php
$meta = [
    'title'       => 'Relax a šport v okolí Bystričky – turistika, lyžovanie, cyklistika',
    'description' => 'Tipy na výlety z penziónu Eso: turistika v Malej Fatre, cyklotrasy, lyžiarske strediská, Čertova brána a Múzeum slovenskej dediny v Martine.',
    'hero'        => true,
];
$schema[] = schema_breadcrumbs([['Domov', '/'], ['Relax a šport', '/relax-a-sport/']]);
page_hero('Relax a šport', 'Aktívny pobyt aj <em>ticho prírody</em>', 'V okolí Bystričky a Martina nájdete množstvo turistických a cyklistických trás, lyžovanie aj pokojné prechádzky v Malej Fatre.', 'okolie-hrebene', [['Relax a šport', '/relax-a-sport/']]);
page_facts([
    ['mountain', 'Turistika', 'Malá Fatra'],
    ['bike', 'Cyklotrasy', 'Turiec'],
    ['snow', 'V zime', 'lyže a bežky'],
    ['compass', 'Mesto Martin', 'pár minút autom'],
]);
?>
<section class="section">
  <div class="container">
    <?php section_head('Čo robiť', 'Štyri dôvody, prečo sa <em>vrátiť</em>', 'U nás si prídu na svoje všetci – milovníci aktívneho pohybu aj tí, ktorí uprednostňujú oddych v tichu prírody.'); ?>
    <div class="activity-grid">
      <?php foreach (data('activities') as [$id, $t, $im, $d]): ?>
      <article class="activity" data-reveal>
        <?= img($im, $t, ['sizes' => '(min-width: 900px) 25vw, 100vw']) ?>
        <div><h3><?= e($t) ?></h3><p><?= e($d) ?></p></div>
      </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<?php marquee(['Veľká lúka', 'Martinské hole', 'Valčianska dolina', 'Čertova brána', 'Skanzen v Martine']); ?>

<section class="section section--forest">
  <div class="container split">
    <div class="split__media" data-reveal>
      <div class="frame"><?= img('okolie-skanzen', 'Drevené domy v Múzeu slovenskej dediny v Martine', ['sizes' => '(min-width: 900px) 45vw, 100vw']) ?></div>
    </div>
    <div class="split__text" data-reveal>
      <p class="eyebrow eyebrow--amber">Tipy na výlety</p>
      <h2>Kam sa <em>vyberiete</em> z penziónu</h2>
      <ul class="poi-list">
        <li><?= icon('mountain') ?><div><b>Veľká lúka a Veterné</b><span>Obľúbené túry v Lúčanskej Malej Fatre a na Martinských holiach.</span></div></li>
        <li><?= icon('compass') ?><div><b>Valčianska dolina</b><span>Prechádzky a túry v krásnom prostredí Malej Fatry.</span></div></li>
        <li><?= icon('leaf') ?><div><b>Čertova brána</b><span>Skalná brána uprostred lesa, vhodná aj pre rodiny s deťmi.</span></div></li>
        <li><?= icon('heart') ?><div><b>Múzeum slovenskej dediny</b><span>Skanzen v Martine s ľudovou architektúrou z celého regiónu.</span></div></li>
        <li><?= icon('bike') ?><div><b>Drevená rozhľadňa</b><span>Pri obci na bývalej vojenskej trase, súčasť cykloturistickej magistrály. Dostupná aj autom, vhodná pre deti.</span></div></li>
      </ul>
    </div>
  </div>
</section>

<section class="section">
  <div class="container split">
    <div class="split__text" data-reveal>
      <p class="eyebrow">O obci</p>
      <h2>Bystrička <em>pod Malou Fatrou</em></h2>
      <p class="lead">Bystrička je obec v okrese Martin, v Žilinskom kraji, v regióne Turiec. Leží na západnej strane Turčianskej kotliny, pod pohorím Malá Fatra (Lúčanská Fatra a Martinské hole).</p>
      <dl class="facts">
        <div><dt>Nadmorská výška</dt><dd>cca 450 m</dd></div>
        <div><dt>Rozloha</dt><dd>cca 19 km²</dd></div>
        <div><dt>Obyvateľov</dt><dd>cca 1 490</dd></div>
        <div><dt>Prvá zmienka</dt><dd>1258</dd></div>
      </dl>
      <p>Obec je vynikajúcou východiskovou oblasťou pre turistiku. Po dni plnom zážitkov si môžete dopriať zaslúžený oddych v pokojnom prostredí penziónu, kde načerpáte nové sily.</p>
    </div>
    <div class="split__media" data-reveal>
      <div class="mosaic mosaic--3">
        <?= img('okolie-lyziarske-stredisko', 'Lyžiarske stredisko v okolí', ['sizes' => '(min-width: 900px) 25vw, 50vw']) ?>
        <?= img('okolie-bezky', 'Bežkár v zasneženom lese', ['sizes' => '(min-width: 900px) 20vw, 50vw']) ?>
        <?= img('okolie-martin-zima', 'Martin v zime', ['sizes' => '(min-width: 900px) 25vw, 50vw']) ?>
      </div>
    </div>
  </div>
</section>

