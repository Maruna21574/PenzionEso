<?php
$meta = [
    'title'       => 'Penzión Eso Bystrička – ubytovanie, reštaurácia, pizzeria | Martin',
    'description' => 'Ubytovanie v Bystričke pri Martine pod Malou Fatrou. 25 izieb, raňajky v cene, parkovanie a Wi-Fi zdarma, reštaurácia, pizzeria s rozvozom a domáca cukráreň.',
    'hero'        => true,
    'preload'     => 'budova',
];
$faq = data('faq');
$reviews = data('reviews');
$schema[] = schema_faq($faq);
?>
<section class="top">
  <?= img('budova', 'Penzión Eso v Bystričke', ['eager' => true, 'sizes' => '100vw']) ?>
  <div class="container top__grid">
    <div>
      <h1>Vyspite sa. Najedzte sa. <span>Zostaňte.</span></h1>
      <p class="top__lead">Penzión Eso v Bystričke pri Martine: izby, reštaurácia, pizza s rozvozom a domáca cukráreň pod jednou strechou.</p>
      <div class="top__actions">
        <a class="btn btn--accent btn--lg" href="/rezervacia/">Rezervovať izbu<?= icon('arrow') ?></a>
        <a class="btn btn--ghost-light btn--lg" href="#den">Pozrite si náš deň</a>
      </div>
      <ul class="top__ticks">
        <li><?= icon('check') ?>Raňajky v cene</li>
        <li><?= icon('check') ?>Parkovanie zdarma</li>
        <li><?= icon('check') ?>Wi-Fi na izbe</li>
      </ul>
    </div>
    <aside class="float">
      <span class="float__tag">Ubytovanie</span>
      <b><small>od </small>35 €<small> / noc</small></b>
      <p>Izba s vlastnou kúpeľňou. Bezplatné zrušenie do 1 dňa pred príchodom.</p>
      <a class="btn" href="#kalkulacka">Spočítať cenu</a>
    </aside>
  </div>
</section>

<form class="booking container" action="/rezervacia/" method="get" aria-label="Rýchle vyhľadanie izby">
  <div class="booking__field">
    <label for="b-izba">Typ izby</label>
    <select id="b-izba" name="izba">
      <option value="" disabled selected>Vyberte typ</option>
      <option value="standard">Standard od 35 €</option>
      <option value="deluxe">Deluxe od 45 €</option>
      <option value="rodinna">Rodinná 80 €</option>
    </select>
  </div>
  <div class="booking__field"><label for="b-od">Príchod</label><input id="b-od" type="date" name="od" data-date-from required></div>
  <div class="booking__field"><label for="b-do">Odchod</label><input id="b-do" type="date" name="do" data-date-to required></div>
  <div class="booking__field">
    <label for="b-hostia">Počet hostí</label>
    <select id="b-hostia" name="hostia">
      <option value="" disabled selected>Vyberte počet</option>
      <?php for ($i = 1; $i <= 6; $i++): ?><option value="<?= $i ?>"><?= $i ?></option><?php endfor; ?>
    </select>
  </div>
  <button class="btn booking__submit" type="submit">Hľadať</button>
</form>

<section class="day" id="den" data-day aria-label="Jeden deň v penzióne Eso">
  <div class="day__pin">
    <canvas aria-hidden="true"></canvas>
    <div class="day__head"><h2>Jeden deň v Ese</h2><p>Rolujte a sledujte, ako plynie čas.</p></div>
    <div class="day__panel">
      <span class="day__clock" data-clock>7:00</span>
      <div class="day__bar"><i data-bar></i></div>
      <ol>
        <?php foreach ([
          ['Raňajky',    '7:00',  'Švédske stoly od 7:00 do 9:00. Sú v cene ubytovania.',                 '/ubytovanie/',  'Izby a služby'],
          ['Obed',       '12:00', 'Reštaurácia varí slovenské jedlá a denné menu. Po – So 10:00 – 20:00.', '/restauracia/', 'Čo varíme'],
          ['Niečo sladké', '15:00', 'Domáce zákusky a torty z našej cukrárne, aj na objednávku.',          '/cukraren/',    'Cenník zákuskov'],
          ['Pizza vyráža', '18:30', 'Pizzu z pece privezieme v rámci Martina zadarmo.',                    '/pizzeria/',    'Vybrať pizzu'],
          ['Dobrú noc',  '22:00', 'Izba s vlastnou kúpeľňou od 35 € za noc.',                             '/rezervacia/',  'Rezervovať'],
        ] as $i => [$t, $h, $d, $u, $l]): ?>
        <li data-step<?= $i === 0 ? ' class="is-active"' : '' ?>>
          <button type="button"><?= e($t) ?><small><?= e($h) ?></small></button>
          <div class="day__more"><p><?= e($d) ?></p><a href="<?= e($u) ?>"><?= e($l) ?><?= icon('arrow') ?></a></div>
        </li>
        <?php endforeach; ?>
      </ol>
    </div>
  </div>
</section>

<section class="section">
  <div class="container">
    <?php section_head('Ponuka', 'Štyri dôvody <em>zastaviť sa</em>', '', 'left'); ?>
    <div class="offer">
      <?php foreach ([
        ['ubytovanie',  'izba-2',           'Ubytovanie',  'Standard a Deluxe izby, jedno- aj dvojlôžkové.', 'od 35 €'],
        ['restauracia', 'jedlo-stol',       'Reštaurácia', 'Slovenská a medzinárodná kuchyňa, denné menu.',  'Po – So'],
        ['pizzeria',    'pizza-margherita', 'Pizzeria',    'Pizza z pece s rozvozom po Martine.',            'od 7,80 €'],
        ['cukraren',    'torta-ovocna',     'Cukráreň',    'Zákusky a torty na oslavy a svadby.',            'na objednávku'],
      ] as [$slug, $im, $t, $d, $tag]): ?>
      <a class="offer-card" href="<?= e(url($slug)) ?>" data-reveal>
        <?= img($im, '', ['sizes' => '(min-width: 1100px) 25vw, (min-width: 600px) 50vw, 100vw']) ?>
        <div><h3><?= e($t) ?></h3><p><?= e($d) ?></p><span><?= e($tag) ?><?= icon('arrow') ?></span></div>
      </a>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section class="section section--sand" id="kalkulacka">
  <div class="container">
    <?php section_head('Kalkulačka', 'Koľko bude stáť <em>váš pobyt?</em>', '', 'left'); ?>
    <div class="calc" data-calc>
      <form class="calc__form" action="/rezervacia/" method="get" id="calc-form">
        <fieldset>
          <legend>Izba</legend>
          <?php foreach ([['standard', 'Standard', 35, 70], ['deluxe', 'Deluxe', 45, 80], ['rodinna', 'Rodinná', 80, 80]] as $i => [$v, $n, $p1, $p2]): ?>
          <label class="calc__pick"><input type="radio" name="izba" value="<?= $v ?>" data-p1="<?= $p1 ?>" data-p2="<?= $p2 ?>"<?= $i === 0 ? ' checked' : '' ?>><span><?= $n ?></span></label>
          <?php endforeach; ?>
        </fieldset>
        <label class="calc__range"><div>Počet hostí<output data-out="hostia">2</output></div><input type="range" name="hostia" min="1" max="2" value="2"></label>
        <label class="calc__range"><div>Počet nocí<output data-out="noci">2</output></div><input type="range" name="noci" min="1" max="14" value="2"></label>
      </form>
      <div class="calc__total">
        <p>Orientačná cena pobytu</p>
        <output data-out="spolu" aria-live="polite">140 €</output>
        <p>Raňajky a parkovanie sú v cene.</p>
        <button class="btn btn--accent btn--lg" type="submit" form="calc-form">Vybrať termín<?= icon('arrow') ?></button>
      </div>
    </div>
  </div>
</section>

<section class="section">
  <div class="container">
    <?php section_head('Recenzie', 'Čo hovoria <em>naši hostia</em>', '', 'left'); ?>
    <div class="reviews">
      <?php foreach ($reviews as [$who, $n, $text]): ?>
      <figure class="review" data-reveal>
        <?= stars($n) ?>
        <blockquote><p>„<?= e($text) ?>“</p></blockquote>
        <figcaption><span class="avatar"><?= e(mb_strtoupper(mb_substr($who, 0, 1))) ?></span><b><?= e($who) ?></b></figcaption>
      </figure>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<?php faq_block($faq); ?>

<script src="<?= e(asset('assets/js/den.min.js')) ?>" defer></script>
