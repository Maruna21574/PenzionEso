<?php
require_once __DIR__ . '/../inc/cake-art.php';
$meta = [
    'title'       => 'Cukráreň Bystrička – zákusky a torty na objednávku | Eso',
    'description' => 'Domáca cukráreň penziónu Eso: čerstvé zákusky od 0,50 €, torty na svadby, oslavy a krstiny na objednávku. Vyskladajte si vlastnú krabičku a objednajte online.',
    'hero'        => true,
];
$cakes = data('cakes');
$life = [1 => 'do 3 dní', 2 => 'do 10 dní', 3 => 'do 20 dní'];
$groups = ['rezy' => 'Rezy a kocky', 'drobne' => 'Guľky a venčeky', 'pecivo' => 'Drobné pečivo'];
// skupinu si klient volí v administrácii, inak sa určí podľa názvu
$looks = array_map(function ($c) { $l = cake_look($c[0]); if (!empty($c[4])) $l[0] = $c[4]; return $l; }, $cakes);
$today = new DateTimeImmutable('today', new DateTimeZone('Europe/Bratislava'));
$dayNames = [1 => 'po', 'ut', 'st', 'št', 'pi', 'so', 'ne'];

$schema[] = schema_bakery();
$schema[] = schema_breadcrumbs([['Domov', '/'], ['Cukráreň', '/cukraren/']]);
page_hero('Cukráreň', 'Sladké <em>potešenie</em> z domácej výroby', 'Zákusky, torty a koláče pripravujeme z kvalitných surovín, s dôrazom na čerstvosť a presne podľa vašich predstáv.', 'torta-cokoladova', [['Cukráreň', '/cukraren/']],
  '<div class="hero__actions"><a class="btn btn--accent btn--lg" href="#cennik">' . icon('cake') . 'Poskladať krabičku</a><a class="btn btn--ghost-light btn--lg" href="#objednavka">Objednať tortu</a></div>');
page_facts([
    ['cake', 'Torty na mieru', 'svadby aj oslavy', '#objednavka'],
    ['calendar', 'Objednajte vopred', '2 – 3 dni'],
    ['heart', 'Cenník zákuskov', 'od 0,50 €', '/cennik-zakuskov/'],
    ['phone', 'Objednávky', cfg('phone'), 'tel:' . cfg('phone_intl')],
]);
?>
<section class="section">
  <div class="container split">
    <div class="split__text" data-reveal>
      <p class="eyebrow">Naša cukráreň</p>
      <h2>Torty na <em>najkrajšie chvíle</em></h2>
      <p class="lead">Objednať si u nás môžete torty na oslavy, svadby, krstiny či iné špeciálne príležitosti, ale aj menšie zákusky na posedenie s rodinou alebo priateľmi.</p>
      <p>Všetko vyrábame z kvalitných surovín a s dôrazom na čerstvosť, aby si každá sladkosť zachovala svoju chuť aj vzhľad.</p>
      <ul class="occasion-list">
        <li><?= icon('heart') ?>Svadby</li><li><?= icon('cake') ?>Oslavy</li><li><?= icon('baby') ?>Krstiny</li><li><?= icon('coffee') ?>Posedenie s rodinou</li>
      </ul>
      <div class="hero__actions">
        <a class="btn btn--primary" href="/cennik-zakuskov/">Cenník a alergény<?= icon('arrow') ?></a>
        <a class="btn btn--text" href="/oslavy-a-svadby/">Oslavy a svadby<?= icon('arrow') ?></a>
      </div>
    </div>
    <div class="split__media" data-reveal>
      <div class="mosaic">
        <?= img('zakusky-rezy', 'Zákusky s lesným ovocím', ['sizes' => '(min-width: 900px) 25vw, 50vw']) ?>
        <?= img('zakusky-cheesecake', 'Cheesecake s jahodou', ['sizes' => '(min-width: 900px) 20vw, 50vw']) ?>
        <?= img('zakusky-cokolada', 'Čokoládová torta', ['sizes' => '(min-width: 900px) 20vw, 50vw']) ?>
        <?= img('zakusky-kremes', 'Krémeš', ['sizes' => '(min-width: 900px) 25vw, 50vw']) ?>
      </div>
    </div>
  </div>
</section>

<?php marquee(['Domáca výroba', 'Svadobné torty', 'Krstiny', 'Oslavy', 'Čerstvé zákusky']); ?>

<section class="section section--sand" id="cennik">
  <div class="container">
    <?php section_head('Vaša krabička', 'Vyskladajte si <em>vlastnú krabičku</em>', 'Pridajte zákusky, na ktoré máte chuť, a pošlite nám objednávku. Ceny sú za kus s DPH, platíte pri prevzatí.'); ?>
    <noscript><p class="notice">Skladanie krabičky potrebuje zapnutý JavaScript. Zákusky si môžete objednať aj formulárom nižšie alebo telefonicky.</p></noscript>

    <div class="builder" data-builder>
      <?= cake_defs() ?>
      <div class="builder__list">
        <div class="chips-filter" role="group" aria-label="Druh zákuskov">
          <button type="button" class="chip is-active" data-cake-filter="all">Všetky <small><?= count($cakes) ?></small></button>
          <?php foreach ($groups as $k => $label): ?>
          <button type="button" class="chip" data-cake-filter="<?= e($k) ?>"><?= e($label) ?> <small><?= count(array_filter($looks, fn($l) => $l[0] === $k)) ?></small></button>
          <?php endforeach; ?>
        </div>
        <div class="cakes">
          <?php foreach ($cakes as $i => [$n, $g, $p, $l]): [$group, $shape, $a, $b, $c, $deco] = $looks[$i]; $info = cake_info($n); $photo = cake_photo($n); ?>
          <article class="cake" data-cake="<?= $i ?>" data-group="<?= e($group) ?>" data-name="<?= e($n) ?>" data-price="<?= number_format((float)$p, 2, '.', '') ?>">
            <button type="button" class="cake__info-btn" data-info aria-label="Zloženie a alergény: <?= e($n) ?>">i</button>
            <span class="cake__art"><?= img_meta($photo) ? img($photo, $n, ['sizes' => '200px']) : cake_svg($shape, $a, $b, $c, $deco) ?></span>
            <div class="cake__info">
              <b><?= e($n) ?></b>
              <small><?= (int)$g ?> g · spotrebujte <?= e($life[$l]) ?></small>
            </div>
            <template data-more-info>
              <?php if ($info['taste']): ?><h4>Chuť</h4><p><?= e($info['taste']) ?></p><?php endif; ?>
              <?php if ($info['ingredients']): ?><h4>Zloženie</h4><p><?= e($info['ingredients']) ?></p><?php endif; ?>
              <h4>Alergény</h4>
              <ul class="allergens"><?php foreach (allergen_names() as $key => $label): if (in_array($key, $info['allergens'], true)): ?><li><?= e($label) ?></li><?php endif; endforeach; ?><?php if (!$info['allergens']): ?><li>Informácie na vyžiadanie</li><?php endif; ?></ul>
              <?php if (!$info['verified']): ?>
              <p class="cake-warn"><strong>Orientačné údaje podľa bežnej receptúry, zatiaľ neoverené.</strong> Ak máte alergiu alebo intoleranciu, pred objednaním si zloženie overte na čísle <a href="tel:<?= e(cfg('phone_intl')) ?>"><?= e(cfg('phone')) ?></a>.</p>
              <?php else: ?>
              <p class="cake-warn">Pripravujeme v jednej kuchyni, stopy ďalších alergénov nemožno vylúčiť.</p>
              <?php endif; ?>
            </template>
            <div class="cake__foot">
              <span class="cake__price"><?= e(money($p)) ?></span>
            <div class="qty">
              <button type="button" data-less aria-label="Ubrať: <?= e($n) ?>" disabled>−</button>
              <input type="number" name="items[<?= $i ?>]" value="0" min="0" max="99" form="box-order" readonly aria-label="Počet: <?= e($n) ?>">
              <button type="button" data-more aria-label="Pridať: <?= e($n) ?>">+</button>
            </div>
            </div>
          </article>
          <?php endforeach; ?>
        </div>
        <button type="button" class="btn btn--primary cakes-all" data-cakes-all hidden></button>
        <p class="builder__more"><a href="/cennik-zakuskov/">Celý cenník so zložením a alergénmi</a></p>
      </div>

      <aside class="builder__side" id="krabicka">
        <div class="box">
          <div class="box__lid" data-noedit>
            <img src="/assets/img/logo-hnede.webp" width="72" height="45" alt="" loading="lazy">
            <span>Domáca cukráreň</span>
          </div>
          <div class="box__sizes" role="group" aria-label="Veľkosť krabičky">
            <?php foreach ([6, 12, 24] as $size): ?>
            <button type="button" data-size="<?= $size ?>" aria-pressed="<?= $size === 6 ? 'true' : 'false' ?>"><?= $size ?> ks</button>
            <?php endforeach; ?>
          </div>
          <div class="box__tray" data-tray data-noedit></div>
          <p class="box__hint" data-out="hint" aria-live="polite">Krabička je prázdna, pridajte prvý zákusok.</p>
          <div class="box__sum">
            <span><b data-out="count">0</b> ks</span>
            <output data-out="total">0,00 €</output>
          </div>
          <button type="button" class="btn btn--accent btn--lg btn--block" data-order disabled>Objednať krabičku<?= icon('arrow') ?></button>
          <button type="button" class="box__clear" data-clear hidden>Vysypať krabičku</button>
        </div>
      </aside>

      <button type="button" class="builder__float" data-float hidden><?= icon('cake') ?><span><b data-out="float">0 ks</b></span><em>Zobraziť krabičku</em></button>

      <dialog class="rv-dialog cake-dialog" data-info-dialog data-noedit aria-labelledby="cake-dialog-name">
        <button class="rv-dialog__close" type="button" data-info-close aria-label="Zavrieť"><?= icon('x') ?></button>
        <div class="cake-dialog__art" data-info-art></div>
        <h3 id="cake-dialog-name" data-info-name></h3>
        <p class="cake-dialog__meta" data-info-meta></p>
        <div class="cake-dialog__body" data-info-body></div>
        <button type="button" class="btn btn--primary btn--block btn--lg" data-info-add><?= icon('cake') ?>Pridať do krabičky</button>
      </dialog>

      <dialog class="rv-dialog order-dialog" data-order-dialog>
        <form id="box-order" method="post" action="/api/kontakt" data-ajax-form novalidate>
          <button class="rv-dialog__close" type="button" data-order-close aria-label="Zavrieť"><?= icon('x') ?></button>
          <h3>Dokončenie objednávky</h3>
          <ul class="order-list" data-noedit data-summary-list></ul>
          <p class="order-total"><span>Spolu</span><b data-out="sum">0,00 €</b></p>
          <input type="hidden" name="type" value="krabicka">
          <input type="hidden" name="token" value="<?= e(form_token()) ?>">
          <input type="hidden" name="box" value="6">
          <div class="hp" aria-hidden="true"><label>Web <input type="text" name="website" tabindex="-1" autocomplete="off"></label></div>

          <fieldset class="days" data-noedit>
            <legend>Kedy si krabičku vyzdvihnete? *</legend>
            <div class="days__row">
              <?php for ($i = 2; $i <= 22; $i++): $d = $today->modify("+$i day"); ?>
              <label><input type="radio" name="date" value="<?= $d->format('Y-m-d') ?>" required><span><small><?= $dayNames[(int)$d->format('N')] ?></small><b><?= $d->format('j') ?></b><small><?= $d->format('n') ?>.</small></span></label>
              <?php endfor; ?>
            </div>
          </fieldset>

          <div class="field"><label for="bx-name">Meno a priezvisko *</label><input id="bx-name" name="name" type="text" required autocomplete="name"></div>
          <div class="field-row">
            <div class="field"><label for="bx-phone">Telefón *</label><input id="bx-phone" name="phone" type="tel" required autocomplete="tel"></div>
            <div class="field"><label for="bx-email">E-mail *</label><input id="bx-email" name="email" type="email" required autocomplete="email"></div>
          </div>
          <div class="field"><label for="bx-note">Poznámka</label><textarea id="bx-note" name="message" rows="3" placeholder="Čas vyzdvihnutia, alergie, želanie…"></textarea></div>
          <label class="check"><input type="checkbox" name="consent" value="1" required><span>Súhlasím so spracovaním osobných údajov na účely vybavenia objednávky (<a href="/ochrana-osobnych-udajov/" target="_blank">viac</a>).</span></label>
          <button class="btn btn--primary btn--lg" type="submit"><span>Odoslať objednávku</span><?= icon('arrow') ?></button>
          <p class="form-status" role="status" aria-live="polite"></p>
          <p class="muted">Objednávku vám potvrdíme telefonicky alebo e-mailom.</p>
        </form>
      </dialog>
    </div>
  </div>
</section>

<section class="section" id="objednavka">
  <div class="container cake-order">
    <div class="cake-order__info" data-reveal>
      <p class="eyebrow eyebrow--amber">Zákusky a torty na objednávku</p>
      <h2>Napíšte nám, čo si predstavujete</h2>
      <ol class="steps">
        <li><b>Pošlite dopyt</b><span>Aspoň 2 – 3 dni vopred, svadby a veľké zákazky s väčším predstihom.</span></li>
        <li><b>Dohodneme detaily</b><span>Veľkosť, príchuť, výzdoba a termín prevzatia.</span></li>
        <li><b>Prevezmete čerstvé</b><span>Pripravíme z kvalitných surovín na dohodnutý deň.</span></li>
      </ol>
      <a class="btn btn--ghost-light" href="tel:<?= e(cfg('phone_intl')) ?>"><?= icon('phone') ?><?= e(cfg('phone')) ?></a>
    </div>

    <form class="form card-form cake-order__form" method="post" action="/api/kontakt" data-ajax-form novalidate data-reveal>
      <h3>Objednať zákusky alebo tortu</h3>
      <input type="hidden" name="type" value="torta">
      <input type="hidden" name="token" value="<?= e(form_token()) ?>">
      <div class="hp" aria-hidden="true"><label>Web <input type="text" name="website" tabindex="-1" autocomplete="off"></label></div>
      <div class="extras">
        <span class="extras__label">Príležitosť</span>
        <?php foreach ([['Svadba', 'heart'], ['Oslava', 'cake'], ['Krstiny', 'baby'], ['Posedenie', 'coffee'], ['Iné', 'star']] as $i => [$label, $ic]): ?>
        <label class="check check--pill"><input type="radio" name="occasion" value="<?= e($label) ?>"<?= $i === 1 ? ' checked' : '' ?>><span><?= icon($ic) ?><?= e($label) ?></span></label>
        <?php endforeach; ?>
      </div>
      <div class="field-row">
        <div class="field"><label for="ck-date">Na kedy *</label><input id="ck-date" name="date" type="date" min="<?= $today->modify('+2 day')->format('Y-m-d') ?>" required></div>
        <div class="field"><label for="ck-people">Počet osôb</label><input id="ck-people" name="people" type="text" inputmode="numeric" maxlength="5" placeholder="napr. 20"></div>
      </div>
      <div class="field"><label for="ck-msg">Čo si predstavujete? *</label><textarea id="ck-msg" name="message" rows="4" required placeholder="Druh torty alebo zákuskov, príchuť, výzdoba…"></textarea></div>
      <div class="field"><label for="ck-name">Meno a priezvisko *</label><input id="ck-name" name="name" type="text" required autocomplete="name"></div>
      <div class="field-row">
        <div class="field"><label for="ck-phone">Telefón *</label><input id="ck-phone" name="phone" type="tel" required autocomplete="tel"></div>
        <div class="field"><label for="ck-email">E-mail *</label><input id="ck-email" name="email" type="email" required autocomplete="email"></div>
      </div>
      <label class="check"><input type="checkbox" name="consent" value="1" required><span>Súhlasím so spracovaním osobných údajov na účely vybavenia objednávky (<a href="/ochrana-osobnych-udajov/" target="_blank">viac</a>).</span></label>
      <button class="btn btn--primary btn--lg" type="submit"><span>Odoslať dopyt</span><?= icon('arrow') ?></button>
      <p class="form-status" role="status" aria-live="polite"></p>
    </form>
  </div>
</section>
