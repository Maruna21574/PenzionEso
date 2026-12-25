<?php
$meta = [
    'title'       => 'Penzión Eso Bystrička – ubytovanie, reštaurácia, pizzeria | Martin',
    'description' => 'Ubytovanie v Bystričke pri Martine pod Malou Fatrou. 25 izieb, raňajky v cene, parkovanie a Wi-Fi zdarma, reštaurácia, pizzeria s rozvozom a domáca cukráreň.',
    'hero'        => true,
    'preload'     => 'budova',
];
$rooms = data('rooms')['rooms'];
$faq = data('faq');
$reviews = data('reviews');
$schema[] = schema_faq($faq);
?>
<section class="intro">
  <?= img('budova', 'Penzión Eso v Bystričke – budova penziónu s kvetmi na oknách', ['eager' => true, 'sizes' => '100vw']) ?>
  <div class="container intro__title">
    <h1>Penzión Eso,<br>viac než ubytovanie</h1>
    <p>Komfort, chuť a oddych v Bystričke pri Martine.</p>
  </div>
  <form class="booking container" action="/rezervacia/" method="get" aria-label="Rýchle vyhľadanie izby">
    <div class="booking__field">
      <label for="b-izba">Typ izby</label>
      <select id="b-izba" name="izba">
        <option value="standard">Standard od 35 €</option>
        <option value="deluxe">Deluxe od 45 €</option>
        <option value="rodinna">Rodinná izba 80 €</option>
      </select>
    </div>
    <div class="booking__field"><label for="b-od">Príchod</label><input id="b-od" type="date" name="od" data-date-from required></div>
    <div class="booking__field"><label for="b-do">Odchod</label><input id="b-do" type="date" name="do" data-date-to required></div>
    <div class="booking__field">
      <label for="b-hostia">Počet hostí</label>
      <select id="b-hostia" name="hostia">
        <?php for ($i = 1; $i <= 6; $i++): ?><option value="<?= $i ?>"<?= $i === 2 ? ' selected' : '' ?>><?= $i ?> <?= $i === 1 ? 'osoba' : ($i < 5 ? 'osoby' : 'osôb') ?></option><?php endfor; ?>
      </select>
    </div>
    <button class="btn btn--primary booking__submit" type="submit">Hľadať</button>
  </form>
  <div class="container intro__links">
    <div>
      <a href="/restauracia/#denne-menu">Denné menu</a>
      <a href="/pizzeria/">Pizza s rozvozom</a>
    </div>
    <a href="tel:<?= e(cfg('phone_intl')) ?>"><?= icon('phone') ?><?= e(cfg('phone')) ?></a>
  </div>
</section>

<section class="block">
  <div class="container">
    <div class="lede">
      <h2>Naše služby</h2>
      <p>Penzión Eso stojí v pokojnej Bystričke na úpätí Malej Fatry. Máme <strong>25 izieb</strong>, reštauráciu so <strong>40 miestami</strong>, vináreň, pizzeriu a vlastnú cukráreň – všetko v jednom dome, pár minút od Martina.</p>
    </div>
    <div class="services">
      <?php foreach ([
        ['ubytovanie',  'izba-2',           'Ubytovanie',  'Jedno- a dvojlôžkové izby Standard a Deluxe s vlastnou kúpeľňou. Raňajky a parkovanie sú v cene.', 'Pozrieť izby'],
        ['restauracia', 'jedlo-stol',       'Reštaurácia', 'Tradičné slovenské jedlá aj medzinárodná kuchyňa z čerstvých surovín. Cez týždeň denné menu.', 'Jedálny lístok'],
        ['pizzeria',    'pizza-margherita', 'Pizzeria',    'Pizza z pece od 7,80 €. V rámci Martina ju privezieme zadarmo.', 'Vybrať pizzu'],
        ['cukraren',    'torta-ovocna',     'Cukráreň',    'Domáce zákusky, torty a koláče na oslavy a svadby, aj na objednávku.', 'Cenník zákuskov'],
      ] as [$slug, $im, $t, $d, $more]): ?>
      <article>
        <?= img($im, '', ['sizes' => '(min-width: 1100px) 25vw, (min-width: 600px) 50vw, 100vw']) ?>
        <h3><?= e($t) ?></h3>
        <p><?= e($d) ?></p>
        <a class="more" href="<?= e(url($slug)) ?>"><?= e($more) ?></a>
      </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section class="block block--tint">
  <div class="container">
    <div class="lede">
      <h2>Naše izby</h2>
      <p>Každá izba má <strong>vlastnú kúpeľňu, televízor a Wi-Fi</strong>. Ráno vás čakajú raňajky formou švédskych stolov a auto necháte na uzamykateľnom parkovisku zadarmo.</p>
    </div>
    <?php foreach ($rooms as $r): $href = url('ubytovanie/' . $r['slug']); ?>
    <article class="stay">
      <div class="stay__photo"><?= img($r['image'], $r['name'], ['sizes' => '(min-width: 900px) 60vw, 100vw']) ?></div>
      <div class="stay__panel">
        <h3><?= e($r['name']) ?></h3>
        <p class="stay__price">od <?= e(money($r['from'])) ?> <small>/ noc</small></p>
        <p><?= e($r['short']) ?></p>
        <ul><?php foreach (array_slice($r['amenities'], 0, 4) as $a): ?><li><?= e($a) ?></li><?php endforeach; ?></ul>
        <a class="btn" href="<?= e($href) ?>">Zobraziť izbu</a>
      </div>
    </article>
    <?php endforeach; ?>
  </div>
</section>

<section class="block block--flush">
  <div class="container">
    <div class="lede">
      <h2>Z našej kuchyne</h2>
      <div>
        <p>Na rodinný obed, večeru vo dvojici aj oslavu s blízkymi. Varíme z čerstvých surovín, pečieme pizzu aj vlastné torty.</p>
        <p><a class="more" href="/restauracia/#denne-menu">Čo varíme tento týždeň</a></p>
      </div>
    </div>
  </div>
  <div class="strip" tabindex="0" aria-label="Fotografie jedál">
    <?php foreach ([['jedlo-stol', 'Polievka a hlavné jedlo'], ['jedlo-kuracie', 'Kuracie mäso s ryžou'], ['pizza-syr', 'Syrová pizza'], ['torta-ovocna', 'Ovocná torta'], ['pizza-margherita', 'Pizza Margherita'], ['zakusky-kremes', 'Kremeš']] as [$im, $alt]): ?>
      <?= img($im, $alt, ['sizes' => '40vw']) ?>
    <?php endforeach; ?>
  </div>
</section>

<section class="block">
  <div class="container">
    <div class="lede">
      <h2>Recenzie</h2>
      <p>Na Googli máme hodnotenie <strong><?= e(cfg('rating.value')) ?> z 5</strong> z <?= e(cfg('rating.count')) ?> recenzií. Toto o pobyte napísali naši hostia.</p>
    </div>
    <div class="voices" tabindex="0">
      <?php foreach ($reviews as [$who, $n, $text]): ?>
      <figure>
        <figcaption><?= e($who) ?></figcaption>
        <?= stars($n) ?>
        <blockquote><p>„<?= e($text) ?>“</p></blockquote>
      </figure>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section class="answers block--tint" id="faq">
  <div class="answers__photo"><?= img('budova', '', ['sizes' => '100vw']) ?></div>
  <div class="answers__body">
    <h2>Často kladené otázky</h2>
    <div class="faq">
      <?php foreach ($faq as [$q, $a]): ?>
      <details class="faq__item">
        <summary><span><?= e($q) ?></span><i aria-hidden="true"></i></summary>
        <div class="faq__body"><p><?= $a ?></p></div>
      </details>
      <?php endforeach; ?>
    </div>
  </div>
</section>
