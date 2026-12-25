<?php
$meta = [
    'title'       => 'Penzión Eso Bystrička – ubytovanie a reštaurácia pri Martine',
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
      <b><small>od </small><?= e(money(min_room_price())) ?><small> / noc</small></b>
      <p>Izba s vlastnou kúpeľňou. Bezplatné zrušenie do 1 dňa pred príchodom.</p>
      <a class="btn" href="#kalkulacka">Spočítať cenu</a>
    </aside>
  </div>
</section>

<?php if (rooms_full()): ?>
<div class="container"><?php full_notice('full-note--home'); ?></div>
<?php else: ?>
<form class="booking container" action="/rezervacia/" method="get" aria-label="Rýchle vyhľadanie izby" data-booking>
  <div class="booking__field">
    <label for="b-izba">Typ izby</label>
    <select id="b-izba" name="izba">
      <option value="" disabled selected>Vyberte typ</option>
      <?php foreach (data('rooms')['rooms'] as $k => $r): ?><option value="<?= e($k) ?>" data-name="<?= e(room_short($r)) ?>" data-note="od <?= e(money($r['from'])) ?> / noc"><?= e(room_short($r) . ' od ' . money($r['from'])) ?></option><?php endforeach; ?>
      <?php foreach (data('rooms')['other'] ?? [] as $i => $o): ?><option value="ina-<?= $i + 1 ?>" data-name="<?= e($o[0]) ?>" data-note="<?= e(money($o[1])) ?> / noc"><?= e($o[0] . ' ' . money($o[1])) ?></option><?php endforeach; ?>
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
<?php endif; ?>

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
        ['coffee', 'Raňajky v cene',   'Bohaté švédske stoly každé ráno, ' . breakfast_text() . '.'],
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
        ['ubytovanie',  'izba-2',           'Ubytovanie',  'Standard a Deluxe izby, jedno- aj dvojlôžkové.', 'od ' . money(min_room_price())],
        ['restauracia', 'jedlo-stol',       'Reštaurácia', 'Slovenská a medzinárodná kuchyňa, denné menu.',  'Po – So'],
        ['pizzeria',    'pizza-margherita', 'Pizzeria',    'Pizza z pece s rozvozom po Martine.',            'od ' . money(min_pizza_price())],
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

<?php
$seasons = [
    'leto' => ['Leto', [
        ['okolie-hrebene',    'Turistika',  'Od nenáročných prechádzok po výstupy pre skúsených turistov. Veľká lúka, Veterné či Valčianska dolina sú na dosah.'],
        ['okolie-cyklistika', 'Cyklistika', 'Cyklotrasy pre rodiny aj športových nadšencov.'],
        ['okolie-skanzen',    'Skanzen',    'Múzeum slovenskej dediny v Martine.'],
    ]],
    'zima' => ['Zima', [
        ['okolie-lyzovanie',   'Lyžovanie',     'V okolí sú tri obľúbené lyžiarske strediská.'],
        ['okolie-bezky',       'Bežky',         'Upravené bežecké trate v okolí.'],
        ['okolie-martin-zima', 'Martin v zime', 'Mesto je od penziónu len na skok.'],
    ]],
];
$now = in_array((int)date('n'), [11, 12, 1, 2, 3], true) ? 'zima' : 'leto';
?>
<section class="section seasons" data-seasons>
  <div class="container">
    <div class="seasons__head">
      <?php section_head('Okolie', 'Čo tu robiť <em>v&nbsp;lete a v&nbsp;zime</em>', '', 'left'); ?>
      <div class="seasons__switch" role="group" aria-label="Ročné obdobie" data-noedit hidden>
        <?php foreach ($seasons as $k => [$label]): ?><button type="button" data-season="<?= $k ?>" aria-pressed="<?= $k === $now ? 'true' : 'false' ?>"><?= $label ?></button><?php endforeach; ?>
      </div>
    </div>
    <?php foreach ($seasons as $k => [$label, $items]): ?>
    <div class="seasons__grid" data-season-panel="<?= $k ?>">
      <?php foreach ($items as [$im, $t, $d]): ?>
      <a class="season-card" href="/relax-a-sport/">
        <?= img($im, $t, ['sizes' => '(min-width: 900px) 60vw, 100vw']) ?>
        <div><h3><?= e($t) ?></h3><p><?= e($d) ?></p></div>
      </a>
      <?php endforeach; ?>
    </div>
    <?php endforeach; ?>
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
          <?php
          $calc = [];
          foreach (data('rooms')['rooms'] as $k => $r) $calc[] = [$k, room_short($r), $r['name'], $r['tag'] ?? '', $r['prices'][0][1] ?? $r['from'], $r['prices'][1][1] ?? $r['prices'][0][1] ?? $r['from'], 2];
          foreach (data('rooms')['other'] ?? [] as $k => $o) $calc[] = ['ina-' . ($k + 1), $o[0], $o[0], $o[2] ?? '', $o[1], $o[1], 4];
          foreach ($calc as $i => [$v, $n, $full, $d, $p1, $p2, $max]): ?>
          <label class="calc__room">
            <input type="radio" name="izba" value="<?= e($v) ?>" data-name="<?= e($full) ?>" data-p1="<?= (float)$p1 ?>" data-p2="<?= (float)$p2 ?>" data-max="<?= $max ?>"<?= $i === 0 ? ' checked' : '' ?>>
            <span><b><?= e($n) ?></b><small><?= e($d) ?></small><em><?= $p1 == $p2 ? '' : 'od ' ?><strong><?= e(money($p1)) ?></strong> / noc</em></span>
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
        <?php if (rooms_full()): ?><p class="calc__note"><strong>Momentálne máme plno.</strong> Zavolajte nám na <a href="tel:<?= e(cfg('phone_intl')) ?>" style="color:inherit"><?= e(cfg('phone')) ?></a>.</p>
        <?php else: ?><button class="btn btn--accent btn--lg" type="submit">Vybrať termín<?= icon('arrow') ?></button><?php endif; ?>
        <p class="calc__note">Orientačná cena. Raňajky a parkovanie sú v cene.</p>
      </div>
    </form>
  </div>
</section>

<section class="section">
  <div class="container">
    <?php section_head('Recenzie', 'Čo hovoria <em>naši hostia</em>', '', 'left'); ?>
  </div>
  <div class="rvm" data-marquee data-noedit>
    <?php
    $cards = array_slice(google_reviews(), 0, 12);
    foreach ($reviews as [$who, $n, $text]) $cards[] = [$who, $n, $text, false, false];
    foreach (array_chunk($cards, max(1, (int)ceil(count($cards) / 2))) as $row): ?>
    <div class="rvm__row">
      <div class="rvm__track">
        <?php foreach ([false, true] as $copy): // druhá kópia len pre plynulú slučku ?>
        <div class="rvm__set"<?= $copy ? ' aria-hidden="true"' : '' ?>><?php foreach ($row as $r) review_card(...$r); ?></div>
        <?php endforeach; ?>
      </div>
    </div>
    <?php endforeach; ?>
  </div>
  <div class="container">
    <div class="rv__bar">
      <button class="btn btn--primary" type="button" data-review-open>Napísať recenziu</button>
      <a class="btn btn--text" href="/recenzie/">Všetky recenzie <?= icon('arrow') ?></a>
      <button class="rvm__pause" type="button" data-marquee-pause aria-pressed="false">Zastaviť pohyb</button>
    </div>
  </div>
  <?php review_dialog(); ?>
</section>

<?php faq_block($faq, 'Často kladené otázky', false); ?>
