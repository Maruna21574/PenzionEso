<?php
$meta = ['title' => 'Priestor na oslavu a svadobné torty pri Martine | Penzión Eso', 'description' => 'Rodinné oslavy, krstiny, jubileá a firemné posedenia v Bystričke pri Martine. Reštaurácia, torta z vlastnej cukrárne a ubytovanie pre hostí.', 'hero' => true];
$schema[] = schema_restaurant();
$schema[] = schema_breadcrumbs([['Domov', '/'], ['Reštaurácia', '/restauracia/'], ['Oslavy a svadby', '/oslavy-a-svadby/']]);
page_hero('Oslavy a stretnutia', 'Oslava, na ktorú sa <em>bude spomínať</em>', 'Jedlo, torta aj nocľah pre hostí na jednom mieste.', 'jedlo-oslava', [['Reštaurácia', '/restauracia/'], ['Oslavy a svadby', '']],
  '<div class="hero__actions"><a class="btn btn--accent btn--lg" href="#dopyt">' . icon('mail') . 'Poslať dopyt</a><a class="btn btn--ghost-light btn--lg" href="tel:' . e(cfg('phone_intl')) . '">' . icon('phone') . e(cfg('phone')) . '</a></div>');
page_facts([
    ['users', 'Reštaurácia', 'miest', '', cfg('facts.seats')],
    ['cake', 'Torta z našej cukrárne', 'pozrieť ponuku', '/cukraren/'],
    ['bed', 'Nocľah pre hostí', 'izby a ceny', '/ubytovanie/'],
    ['mail', 'Nezáväzný dopyt', 'vyplniť formulár', '#dopyt'],
]);
?>
<section class="section">
  <div class="container split">
    <div class="split__text prose" data-reveal>
      <h2>Na aké príležitosti</h2>
      <p>Narodeninové oslavy, jubileá, krstiny, rodinné obedy, kary aj firemné posedenia. Reštaurácia má <?= (int)cfg('facts.seats') ?> miest, k dispozícii je aj vináreň s výberom slovenských a zahraničných vín.</p>
      <h2>Jedlo a torta</h2>
      <p>Menu zostavíme podľa vašej predstavy zo slovenskej aj medzinárodnej kuchyne. Torty a zákusky pripravujeme vo vlastnej <a href="/cukraren/">cukrárni</a>. Objednajte ich aspoň 2 – 3 dni vopred, na svadby a väčšie zákazky s väčším predstihom. Zákusky na oslavný stôl si vyberiete v <a href="/cennik-zakuskov/">cenníku zákuskov</a>.</p>
      <h2>Hostia môžu prespať</h2>
      <p>Kto prišiel zďaleka, nemusí sa večer nikam ponáhľať. Máme <?= (int)cfg('facts.rooms') ?> izieb, parkovanie zdarma a ráno raňajky v cene ubytovania. Pozrite si <a href="/ubytovanie/">izby a ceny</a>.</p>
    </div>
    <div class="split__media" data-reveal>
      <div class="duo">
        <?= img('jedlo-oslava', 'Prestretý stôl na oslavu', ['sizes' => '(min-width: 900px) 30vw, 60vw']) ?>
        <?= img('torta-ovocna', 'Ovocná torta z našej cukrárne', ['sizes' => '(min-width: 900px) 25vw, 50vw']) ?>
      </div>
    </div>
  </div>
</section>

<section class="section section--sand" id="dopyt">
  <div class="container cake-order">
    <div class="cake-order__info" data-reveal>
      <p class="eyebrow eyebrow--amber">Ako postupovať</p>
      <h2>Povedzte nám termín a počet hostí</h2>
      <ol class="steps">
        <li><b>Pošlite dopyt</b><span>Stačí termín, počet hostí a o akú príležitosť ide.</span></li>
        <li><b>Dohodneme detaily</b><span>Menu, tortu, priebeh a prípadne izby pre hostí.</span></li>
        <li><b>Potvrdíme termín</b><span>A vy sa už len tešíte.</span></li>
      </ol>
      <a class="btn btn--ghost-light" href="tel:<?= e(cfg('phone_intl')) ?>"><?= icon('phone') ?><?= e(cfg('phone')) ?></a>
    </div>

    <form class="form card-form cake-order__form" method="post" action="/api/kontakt" data-ajax-form novalidate data-reveal>
      <h3>Nezáväzný dopyt na oslavu</h3>
      <input type="hidden" name="type" value="oslava">
      <input type="hidden" name="token" value="<?= e(form_token()) ?>">
      <div class="hp" aria-hidden="true"><label>Web <input type="text" name="website" tabindex="-1" autocomplete="off"></label></div>
      <div class="extras">
        <span class="extras__label">Príležitosť</span>
        <?php foreach ([['Svadba', 'heart'], ['Oslava', 'cake'], ['Krstiny', 'baby'], ['Firemné posedenie', 'briefcase'], ['Iné', 'star']] as $i => [$label, $ic]): ?>
        <label class="check check--pill"><input type="radio" name="occasion" value="<?= e($label) ?>"<?= $i === 1 ? ' checked' : '' ?>><span><?= icon($ic) ?><?= e($label) ?></span></label>
        <?php endforeach; ?>
      </div>
      <div class="field-row">
        <div class="field"><label for="os-date">Termín *</label><input id="os-date" name="date" type="date" min="<?= date('Y-m-d', strtotime('+2 days')) ?>" required></div>
        <div class="field"><label for="os-people">Počet hostí</label><input id="os-people" name="people" type="text" inputmode="numeric" maxlength="5" placeholder="napr. 30"></div>
      </div>
      <div class="field"><label for="os-msg">Vaša predstava *</label><textarea id="os-msg" name="message" rows="4" required placeholder="Menu, torta, nocľah pre hostí…"></textarea></div>
      <div class="field"><label for="os-name">Meno a priezvisko *</label><input id="os-name" name="name" type="text" required autocomplete="name"></div>
      <div class="field-row">
        <div class="field"><label for="os-phone">Telefón *</label><input id="os-phone" name="phone" type="tel" required autocomplete="tel"></div>
        <div class="field"><label for="os-email">E-mail *</label><input id="os-email" name="email" type="email" required autocomplete="email"></div>
      </div>
      <label class="check"><input type="checkbox" name="consent" value="1" required><span>Súhlasím so spracovaním osobných údajov na účely vybavenia dopytu (<a href="/ochrana-osobnych-udajov/" target="_blank">viac</a>).</span></label>
      <button class="btn btn--primary btn--lg" type="submit"><span>Odoslať dopyt</span><?= icon('arrow') ?></button>
      <p class="form-status" role="status" aria-live="polite"></p>
    </form>
  </div>
</section>
