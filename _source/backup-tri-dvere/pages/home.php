<?php
$meta = [
    'title'       => 'Penzión Eso Bystrička – ubytovanie, reštaurácia, pizzeria | Martin',
    'description' => 'Ubytovanie v Bystričke pri Martine pod Malou Fatrou. 25 izieb, raňajky v cene, parkovanie a Wi-Fi zdarma, reštaurácia, pizzeria s rozvozom a domáca cukráreň.',
    'hero'        => true,
];
$rooms = data('rooms')['rooms'];
$pizzas = data('pizzas');
$faq = data('faq');
$reviews = data('reviews');
$schema[] = schema_faq($faq);
?>
<nav class="doors" aria-label="Čo u nás nájdete">
  <?php foreach ([
    ['ubytovanie',  'izba-2',     'Prespať', 'Izby s vlastnou kúpeľňou. Raňajky a parkovanie máte v cene.',            'Ubytovanie'],
    ['restauracia', 'jedlo-stol', 'Najesť',  'Slovenská kuchyňa, denné menu a pizza z pece s rozvozom po Martine.', 'Reštaurácia a pizzeria'],
    ['cukraren',    'torta-ovocna', 'Osladiť', 'Domáce zákusky a torty na oslavy, svadby aj len tak ku káve.',        'Cukráreň'],
  ] as [$slug, $im, $word, $text, $label]): ?>
  <a class="door" href="<?= e(url($slug)) ?>">
    <?= img($im, '', ['eager' => true, 'sizes' => '(min-width: 900px) 55vw, 100vw']) ?>
    <span class="door__word"><?= e($word) ?></span>
    <span class="door__text"><?= e($text) ?></span>
    <span class="door__go"><?= e($label) ?><?= icon('arrow') ?></span>
  </a>
  <?php endforeach; ?>
</nav>

<section class="hello">
  <h1>Penzión Eso. <span>Pod Malou Fatrou,</span> pár minút od Martina.</h1>
  <p>Jeden dom v Bystričke, kde sa dá vyspať, dobre najesť a odniesť si tortu domov. Príďte na noc, na týždeň alebo len na obed.</p>
</section>

<form class="booking" action="/rezervacia/" method="get" aria-label="Rýchle vyhľadanie izby">
  <div class="booking__field">
    <label for="b-izba">Izba</label>
    <select id="b-izba" name="izba">
      <option value="standard">Standard od 35 €</option>
      <option value="deluxe">Deluxe od 45 €</option>
      <option value="rodinna">Rodinná 80 €</option>
    </select>
  </div>
  <div class="booking__field"><label for="b-od">Príchod</label><input id="b-od" type="date" name="od" data-date-from required></div>
  <div class="booking__field"><label for="b-do">Odchod</label><input id="b-do" type="date" name="do" data-date-to required></div>
  <div class="booking__field">
    <label for="b-hostia">Hostia</label>
    <select id="b-hostia" name="hostia">
      <?php for ($i = 1; $i <= 6; $i++): ?><option value="<?= $i ?>"<?= $i === 2 ? ' selected' : '' ?>><?= $i ?> <?= $i === 1 ? 'osoba' : ($i < 5 ? 'osoby' : 'osôb') ?></option><?php endfor; ?>
    </select>
  </div>
  <button class="btn booking__submit" type="submit">Overiť termín<?= icon('arrow') ?></button>
</form>

<section class="rates">
  <h2>Koľko stojí noc</h2>
  <div class="rates__list">
    <?php foreach ($rooms as $r): ?>
    <a class="rate" href="<?= e(url('ubytovanie/' . $r['slug'])) ?>">
      <b><?= e($r['name']) ?></b><strong><small>od </small><?= e(money($r['from'])) ?></strong>
      <span><?= e($r['short']) ?></span>
      <?= img($r['image'], '', ['sizes' => '(min-width: 900px) 42vw, 1px']) ?>
    </a>
    <?php endforeach; ?>
    <a class="rate" href="/rezervacia/?izba=rodinna">
      <b>Rodinná izba</b><strong>80 €</strong>
      <span>Jedna izba pre celú rodinu. Detská postieľka a prístelok pre deti do 6 rokov zadarmo.</span>
      <?= img('izba-4', '', ['sizes' => '(min-width: 900px) 42vw, 1px']) ?>
    </a>
    <p class="rates__note">Ceny sú za izbu a noc, raňajky a parkovanie sú v nich. <a href="/ubytovanie/#cennik">Celý cenník</a></p>
  </div>
</section>

<section class="oven">
  <div>
    <h2>Pizza z pece. Privezieme.</h2>
    <p class="oven__intro"><?= count($pizzas) ?> druhov. V rámci Martina vozíme zadarmo, stačí zavolať.</p>
    <ul>
      <?php foreach (array_slice($pizzas, 0, 5) as [$name, $g, $ing, $price]): ?>
      <li><b><?= e($name) ?></b><span><?= e(money($price)) ?></span><small><?= e($ing) ?></small></li>
      <?php endforeach; ?>
    </ul>
    <div class="oven__actions">
      <a class="btn btn--accent btn--lg" href="tel:<?= e(cfg('phone_intl')) ?>"><?= icon('phone') ?><?= e(cfg('phone')) ?></a>
      <a class="btn btn--ghost-light btn--lg" href="/pizzeria/">Všetky pizze</a>
    </div>
  </div>
  <div class="oven__pie"><?= img('pizza-syr', 'Pizza so syrom a špenátom', ['sizes' => '(min-width: 900px) 65vw, 100vw']) ?></div>
</section>

<section class="outside">
  <?= img('okolie-hrebene', 'Hrebene Malej Fatry', ['sizes' => '100vw']) ?>
  <h2>Von je Malá Fatra.</h2>
  <div>
    <ul>
      <li><b>Pešo</b>Veľká lúka, Veterné, Valčianska dolina</li>
      <li><b>Na bicykli</b>Trasy pre rodiny aj skúsených cyklistov</li>
      <li><b>Na lyžiach</b>Tri obľúbené strediská v okolí</li>
    </ul>
    <a class="btn btn--accent btn--lg" href="/relax-a-sport/">Kam na výlet<?= icon('arrow') ?></a>
  </div>
</section>

<section class="says">
  <h2><?= e(cfg('rating.value')) ?> z 5 na Googli</h2>
  <div class="says__track" tabindex="0">
    <?php foreach ($reviews as [$who, $n, $text]): ?>
    <figure>
      <blockquote><p>„<?= e($text) ?>“</p></blockquote>
      <figcaption><?= e($who) ?></figcaption>
    </figure>
    <?php endforeach; ?>
  </div>
</section>

<section class="ask" id="faq">
  <h2>Pýtate sa často</h2>
  <div class="faq">
    <?php foreach ($faq as [$q, $a]): ?>
    <details class="faq__item">
      <summary><span><?= e($q) ?></span><i aria-hidden="true"></i></summary>
      <div class="faq__body"><p><?= $a ?></p></div>
    </details>
    <?php endforeach; ?>
  </div>
</section>
