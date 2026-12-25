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
        <a class="btn btn--ghost-light btn--lg" href="#o-penzione">O penzióne</a>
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

<form class="booking container" action="/rezervacia/" method="get" aria-label="Rýchle vyhľadanie izby" data-booking>
  <div class="booking__field">
    <label for="b-izba">Typ izby</label>
    <select id="b-izba" name="izba">
      <option value="" disabled selected>Vyberte typ</option>
      <option value="standard" data-name="Standard" data-note="od 35 € / noc">Standard od 35 €</option>
      <option value="deluxe" data-name="Deluxe" data-note="od 45 € / noc">Deluxe od 45 €</option>
      <option value="rodinna" data-name="Rodinná" data-note="80 € / noc">Rodinná 80 €</option>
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

<section class="section" id="o-penzione">
  <div class="container split">
    <div class="split__media" data-reveal>
      <div class="collage">
        <?= img('izba-1', 'Izba v penzióne Eso', ['class' => 'collage__a', 'sizes' => '(min-width: 900px) 30vw, 60vw']) ?>
        <?= img('jedlo-stol', 'Tradičné slovenské jedlá v reštaurácii Eso', ['class' => 'collage__b', 'sizes' => '(min-width: 900px) 25vw, 50vw']) ?>
        <div class="collage__badge"><b>25</b><span>izieb pre<br>vaše pohodlie</span></div>
      </div>
    </div>
    <div class="split__text" data-reveal>
      <p class="eyebrow">O penzióne</p>
      <h2>Viac než ubytovanie. <em>Miesto, kam sa budete vracať.</em></h2>
      <p class="lead">Penzión Eso je miesto, kde sa spája komfortné ubytovanie, poctivá kuchyňa a sladké potešenie z vlastnej cukrárne. Sídlime v pokojnej Bystričke, na úpätí Malej Fatry a len kúsok od Martina.</p>
      <p>Či hľadáte rodinnú dovolenku, víkendový únik, základňu pre túry a lyžovanie alebo ubytovanie počas služobnej cesty, u nás nájdete čisté izby, ústretový prístup a atmosféru, v ktorej sa cítite ako doma.</p>
      <ul class="tick-list">
        <li><?= icon('check') ?>Vlastná kúpeľňa, TV, Wi-Fi a trezor na každej izbe</li>
        <li><?= icon('check') ?>Bohaté raňajky formou švédskych stolov v cene</li>
        <li><?= icon('check') ?>Parkovanie zdarma, monitorované a uzamykateľné</li>
      </ul>
      <a class="btn btn--primary" href="/ubytovanie/">Pozrieť ubytovanie<?= icon('arrow') ?></a>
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
