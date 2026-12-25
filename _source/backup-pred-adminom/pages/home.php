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

<section class="section about" id="o-penzione">
  <div class="container">
    <div class="about__head" data-reveal>
      <h2>Viac než ubytovanie. <em>Miesto, kam sa budete vracať.</em></h2>
      <div>
        <p>V pokojnej Bystričke pod Malou Fatrou, len kúsok od Martina, nájdete čisté izby, poctivú kuchyňu a domácu cukráreň. Na víkend, na rodinnú dovolenku, na túry aj na služobnú cestu.</p>
        <a class="btn btn--primary" href="/ubytovanie/">Pozrieť ubytovanie<?= icon('arrow') ?></a>
      </div>
    </div>
    <div class="about__photos" data-reveal>
      <figure>
        <?= img('izba-2', 'Dvojlôžková izba v penzióne Eso', ['sizes' => '(min-width: 900px) 65vw, 100vw']) ?>
        <figcaption><b><?= (int)cfg('facts.rooms') ?></b> izieb s vlastnou kúpeľňou</figcaption>
      </figure>
      <figure><?= img('izba-7', 'Izba Deluxe v penzióne Eso', ['sizes' => '(min-width: 900px) 35vw, 100vw']) ?></figure>
    </div>
    <ul class="about__perks">
      <?php foreach ([
        ['bath',   'Pohodlie na izbe', 'Vlastná kúpeľňa, TV, Wi-Fi a trezor na každej izbe.'],
        ['coffee', 'Raňajky v cene',   'Bohaté švédske stoly každé ráno od 7:00 do 9:00.'],
        ['car',    'Parkovanie zdarma', 'Monitorované a uzamykateľné, priamo pri penzióne.'],
      ] as [$ico, $t, $d]): ?>
      <li data-reveal><span><?= icon($ico) ?></span><div><h3><?= e($t) ?></h3><p><?= e($d) ?></p></div></li>
      <?php endforeach; ?>
    </ul>
  </div>
</section>

<section class="section">
  <div class="container">
    <?php section_head('Ponuka', 'Štyri dôvody <em>zastaviť sa</em>', '', 'left'); ?>
    <div class="offer">
      <?php foreach ([
        ['ubytovanie',  'izba-2',           'Ubytovanie',  'Standard a Deluxe izby, jedno- aj dvojlôžkové.', 'od 35 €'],
        ['restauracia', 'jedlo-stol',       'Reštaurácia', 'Slovenská a medzinárodná kuchyňa, denné menu.',  'Po – So'],
        ['pizzeria',    'pizza-margherita', 'Pizzeria',    'Pizza z pece s rozvozom po Martine.',            'od 7,50 €'],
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
    <form class="calc" action="/rezervacia/" method="get" data-calc>
      <div class="calc__form">
        <fieldset class="calc__rooms">
          <legend>Vyberte izbu</legend>
          <div class="calc__grid">
          <?php foreach ([
            ['standard', 'Standard', 'Útulná a výhodná', 35, 70],
            ['deluxe',   'Deluxe',   'Priestrannejšia, s vaňou', 45, 80],
            ['rodinna',  'Rodinná',  'Pre rodinu do 4 osôb', 80, 80],
          ] as $i => [$v, $n, $d, $p1, $p2]): ?>
          <label class="calc__room">
            <input type="radio" name="izba" value="<?= $v ?>" data-name="<?= e($v === 'rodinna' ? 'Rodinná izba' : 'Izba ' . $n) ?>" data-p1="<?= $p1 ?>" data-p2="<?= $p2 ?>"<?= $i === 0 ? ' checked' : '' ?>>
            <span><b><?= e($n) ?></b><small><?= e($d) ?></small><em><?= $p1 === $p2 ? '' : 'od ' ?><strong><?= $p1 ?> €</strong> / noc</em></span>
          </label>
          <?php endforeach; ?>
          </div>
        </fieldset>
        <div class="calc__counts">
          <?php foreach ([['hostia', 'Hostia', 2, 2], ['noci', 'Noci', 2, 30]] as [$name, $label, $value, $max]): ?>
          <div class="calc__count">
            <label for="c-<?= $name ?>"><?= $label ?></label>
            <div>
              <button type="button" data-step="-1" aria-label="<?= $label ?>: menej">−</button>
              <input id="c-<?= $name ?>" type="number" name="<?= $name ?>" min="1" max="<?= $max ?>" value="<?= $value ?>" inputmode="numeric">
              <button type="button" data-step="1" aria-label="<?= $label ?>: viac">+</button>
            </div>
          </div>
          <?php endforeach; ?>
        </div>
        <div class="calc__quick" role="group" aria-label="Rýchla voľba dĺžky pobytu">
          <?php foreach ([2 => 'Víkend', 3 => '3 noci', 5 => '5 nocí', 7 => 'Týždeň'] as $n => $label): ?>
          <button type="button" data-nights="<?= $n ?>"><?= $label ?></button>
          <?php endforeach; ?>
        </div>
      </div>
      <div class="calc__total">
        <h3 data-out="izba">Izba Standard</h3>
        <dl>
          <div><dt>Cena za noc</dt><dd data-out="cena">70 €</dd></div>
          <div><dt>Počet hostí</dt><dd data-out="hostia">2</dd></div>
          <div><dt>Počet nocí</dt><dd data-out="noci">2</dd></div>
        </dl>
        <p class="calc__sum"><span>Spolu</span><output data-out="spolu" aria-live="polite">140 €</output></p>
        <button class="btn btn--accent btn--lg" type="submit">Vybrať termín<?= icon('arrow') ?></button>
        <p class="calc__note">Orientačná cena. Raňajky a parkovanie sú v cene.</p>
      </div>
    </form>
  </div>
</section>

<section class="section">
  <div class="container">
    <?php section_head('Recenzie', 'Čo hovoria <em>naši hostia</em>', '', 'left'); ?>
    <div class="rv" data-slider>
      <div class="rv__track" tabindex="0" aria-label="Recenzie hostí">
        <?php foreach ($reviews as [$who, $n, $text]): ?>
        <figure class="review">
          <?= stars($n) ?>
          <blockquote><p>„<?= e($text) ?>“</p></blockquote>
          <figcaption><span class="avatar"><?= e(mb_strtoupper(mb_substr($who, 0, 1))) ?></span><b><?= e($who) ?></b></figcaption>
        </figure>
        <?php endforeach; ?>
      </div>
      <div class="rv__bar">
        <button class="btn btn--primary" type="button" data-review-open>Napísať recenziu</button>
        <div class="rv__nav">
          <button type="button" data-slide="-1" aria-label="Predchádzajúce recenzie"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="m15 6-6 6 6 6"/></svg></button>
          <button type="button" data-slide="1" aria-label="Ďalšie recenzie"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="m9 6 6 6-6 6"/></svg></button>
        </div>
      </div>
    </div>
  </div>
  <dialog class="rv-dialog" data-review-dialog aria-labelledby="rv-title">
    <form class="form" method="post" action="/api/recenzia" data-ajax-form novalidate>
      <button class="rv-dialog__close" type="button" data-review-close aria-label="Zavrieť"><?= icon('x') ?></button>
      <h3 id="rv-title">Ako sa vám u nás páčilo?</h3>
      <input type="hidden" name="token" value="<?= e(form_token()) ?>">
      <div class="hp" aria-hidden="true"><label>Web <input type="text" name="website" tabindex="-1" autocomplete="off"></label></div>
      <fieldset class="rate">
        <legend>Hodnotenie *</legend>
        <div>
          <?php for ($i = 5; $i >= 1; $i--): ?><input type="radio" id="rate-<?= $i ?>" name="stars" value="<?= $i ?>" required><label for="rate-<?= $i ?>" title="<?= $i ?> z 5">★<span class="sr-only"><?= $i ?> z 5 hviezdičiek</span></label><?php endfor; ?>
        </div>
      </fieldset>
      <div class="field"><label for="rv-name">Vaše meno *</label><input id="rv-name" name="name" type="text" required maxlength="60" autocomplete="name"></div>
      <div class="field"><label for="rv-text">Vaša recenzia *</label><textarea id="rv-text" name="text" rows="5" required minlength="20" maxlength="900"></textarea></div>
      <label class="check"><input type="checkbox" name="consent" value="1" required><span>Súhlasím so zverejnením mena a recenzie na webe (<a href="/ochrana-osobnych-udajov/" target="_blank">ochrana údajov</a>).</span></label>
      <button class="btn btn--primary btn--lg" type="submit"><span>Odoslať recenziu</span></button>
      <p class="form-status" role="status" aria-live="polite"></p>
    </form>
  </dialog>
</section>

<?php faq_block($faq, 'Často kladené otázky', false); ?>
