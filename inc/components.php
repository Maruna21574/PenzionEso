<?php
/** Opakované časti šablón */

/** Hlavička vnútornej stránky s fotkou */
function page_hero(string $eyebrow, string $h1, string $lead, string $image, array $crumbs = [], string $extra = ''): void
{
    $GLOBALS['has_hero'] = true;
    ?>
    <section class="page-hero">
      <div class="page-hero__media"><?= img($image, '', ['eager' => true, 'sizes' => '(max-width: 900px) 1100px, 100vw']) ?></div>
      <div class="container page-hero__in">
        <?php if ($crumbs): ?>
        <nav class="crumbs" aria-label="Omrvinková navigácia"><ol>
          <li><a href="/">Domov</a></li>
          <?php foreach ($crumbs as $i => [$name, $path]): ?>
            <li<?= $i === count($crumbs) - 1 ? ' aria-current="page"' : '' ?>><?= $path && $i < count($crumbs) - 1 ? '<a href="' . e($path) . '">' . e($name) . '</a>' : e($name) ?></li>
          <?php endforeach; ?>
        </ol></nav>
        <?php endif; ?>
        <h1><?= $h1 ?></h1>
        <p class="lead"><?= e($lead) ?></p>
        <?= $extra ?>
      </div>
    </section>
    <?php
}

function section_head(string $eyebrow, string $title, string $lead = '', string $align = 'left'): void
{
    ?>
    <header class="section-head section-head--<?= e($align) ?>" data-reveal>
      <p class="eyebrow"><?= e($eyebrow) ?></p>
      <h2><?= $title ?></h2>
      <?php if ($lead): ?><p class="lead"><?= $lead ?></p><?php endif; ?>
    </header>
    <?php
}

/**
 * Biely panel s rýchlymi informáciami, prekrýva spodok fotky v hlavičke.
 * Položka: [ikona, popisok, hodnota, odkaz?, číslo na odpočítanie?]
 */
function page_facts(array $items): void
{
    ?>
    <section class="pfacts container" aria-label="Rýchle informácie">
      <ul>
        <?php foreach ($items as $item): [$ic, $label, $value] = $item; $href = $item[3] ?? ''; $num = $item[4] ?? null; ?>
        <li>
          <<?= $href ? 'a href="' . e($href) . '"' . (str_starts_with($href, 'http') ? ' target="_blank" rel="noopener"' : '') : 'div' ?> class="pfacts__item">
            <i><?= icon($ic) ?></i>
            <span><small><?= e($label) ?></small><b><?php if ($num !== null): ?><em data-count="<?= (int)$num ?>"><?= (int)$num ?></em> <?php endif; ?><?= e($value) ?></b></span>
          </<?= $href ? 'a' : 'div' ?>>
        </li>
        <?php endforeach; ?>
      </ul>
    </section>
    <?php
}

/** Výzva na rezerváciu s fotkou penziónu (stránky o ubytovaní) */
function stay_cta(): void
{
    ?>
  <section class="section stay">
    <div class="container">
    <div class="fcta">
      <div class="fcta__body">
        <p class="eyebrow">Tešíme sa na vás</p>
        <h2>Naplánujte si pobyt v Bystričke</h2>
        <div class="fcta__actions">
          <a class="btn btn--accent btn--lg" href="/rezervacia/"><?= icon('calendar') ?>Rezervovať izbu</a>
          <a class="btn btn--ghost-light btn--lg" href="tel:<?= e(cfg('phone_intl')) ?>"><?= icon('phone') ?><?= e(cfg('phone')) ?></a>
        </div>
      </div>
      <div class="fcta__media"><?= img('budova', 'Budova Penziónu Eso', ['sizes' => '(min-width: 900px) 540px, 100vw']) ?></div>
    </div>
    </div>
  </section>
    <?php
}

/** Nahrané strany menu: obrázky priamo na stránke, PDF ako tlačidlo */
function menu_files(array $files, string $label): void
{
    if (!$files) return;
    echo '<div class="sheets">';
    foreach ($files as $i => $f) {
        $url = '/assets/uploads/menu/' . $f;
        $name = $label . (count($files) > 1 ? ' – strana ' . ($i + 1) : '');
        if (str_ends_with($f, '.pdf')) echo '<a class="sheet sheet--pdf" href="' . e($url) . '" target="_blank" rel="noopener">' . icon('utensils') . '<b>' . e($name) . '</b><span>Otvoriť PDF</span></a>';
        else echo '<a class="sheet" href="' . e($url) . '" target="_blank" rel="noopener"><img src="' . e($url) . '" alt="' . e($name) . '" loading="lazy"></a>';
    }
    echo '</div>';
}

function daily_menu_block(): void
{
    $daily = menus()['daily'];
    $days = daily_days();
    $valid = $daily['valid'] ?: (data('daily-menu')['valid'] ?? '');
    if (!$days && !$daily['files']): ?>
      <div class="notice notice--big" data-reveal>
        <?= icon('utensils') ?>
        <div><b>Aktuálne denné menu vám radi povieme telefonicky</b>
        <p>Zavolajte nám na <a href="tel:<?= e(cfg('phone_intl')) ?>"><?= e(cfg('phone')) ?></a> alebo sa pozrite na našu <a href="<?= e(cfg('social.facebook')) ?>" target="_blank" rel="noopener">Facebook stránku</a>.</p></div>
      </div>
    <?php return; endif; ?>
      <div class="daily" data-noedit>
        <?php if ($valid): ?><p class="daily__valid">Platí: <?= e($valid) ?></p><?php endif; ?>
        <?php if ($daily['price'] !== ''): ?><p class="daily__price">Cena menu <b><?= e(money($daily['price'])) ?></b></p><?php endif; ?>
        <?php foreach ($days as $day => $items): ?>
          <div class="daily__day"><h3><?= e($day) ?></h3>
            <?php
            $soups = array_filter($items, fn($i) => !empty($i[3]));
            $mains = array_filter($items, fn($i) => empty($i[3]));
            foreach ([['Polievka', $soups, ' daily__soup'], [$soups ? 'Hlavné jedlá' : '', $mains, '']] as [$course, $list, $cls]):
                if (!$list) continue;
                if ($course !== ''): ?><h4 class="daily__course"><?= $course ?></h4><?php endif; ?>
            <ul class="daily__list<?= $cls ?>"><?php foreach ($list as [$w, $n, $al]): ?><li><span class="w"><?= e($w) ?></span><span class="n"><?= e($n) ?></span><span class="al" title="Alergény"><?= e($al) ?></span></li><?php endforeach; ?></ul>
            <?php endforeach; ?>
          </div>
        <?php endforeach; ?>
        <?php menu_files($daily['files'], 'Denné menu'); ?>
      </div>
    <?php
}

/** Bežiaci pás so slovami (ozdobný, čítačky ho preskočia) */
function marquee(array $words): void
{
    ?>
    <div class="marquee" aria-hidden="true" data-noedit>
      <div class="marquee__track">
        <?php for ($i = 0; $i < 2; $i++): ?>
        <ul><?php foreach (array_merge($words, $words) as $w): ?><li><?= e($w) ?></li><?php endforeach; ?></ul>
        <?php endfor; ?>
      </div>
    </div>
    <?php
}

/** Otváracie hodiny zlúčené po dňoch s rovnakým časom, napr. „Po – So 10:00 – 20:00“ */
function hours_grouped(string $key): string
{
    $short = [1 => 'Po', 2 => 'Ut', 3 => 'St', 4 => 'Št', 5 => 'Pi', 6 => 'So', 7 => 'Ne'];
    $groups = [];
    foreach (hours_table($key) as $r) {
        $time = $r['open'] ? $r['open'] . ' – ' . $r['close'] : 'Zatvorené';
        $last = count($groups) - 1;
        if ($last >= 0 && $groups[$last]['time'] === $time) $groups[$last]['to'] = $r['n'];
        else $groups[] = ['from' => $r['n'], 'to' => $r['n'], 'time' => $time];
    }
    $today = (int)(new DateTime('now', new DateTimeZone('Europe/Bratislava')))->format('N');
    $o = '<dl class="hours hours--grouped">';
    foreach ($groups as $g) {
        $days = $g['from'] === 1 && $g['to'] === 7 ? 'Každý deň' : ($g['from'] === $g['to'] ? $short[$g['from']] : $short[$g['from']] . ' – ' . $short[$g['to']]);
        $o .= '<div' . ($today >= $g['from'] && $today <= $g['to'] ? ' class="is-today"' : '') . '><dt>' . e($days) . '</dt><dd>' . e($g['time']) . '</dd></div>';
    }
    return $o . '</dl>';
}

function faq_block(array $faq, string $title = 'Často kladené otázky', bool $split = true): void
{
    ?>
    <section class="section section--sand" id="faq">
      <div class="container <?= $split ? 'faq-split' : 'container--narrow' ?>">
        <?php if ($split): ?>
        <div class="faq-split__head">
          <?php section_head('FAQ', $title, 'Odpovede na to, čo sa nás hostia pýtajú najčastejšie. Nenašli ste svoju otázku? Zavolajte nám.'); ?>
          <a class="btn btn--primary" href="tel:<?= e(cfg('phone_intl')) ?>"><?= icon('phone') ?><?= e(cfg('phone')) ?></a>
        </div>
        <?php else: section_head('FAQ', $title, 'Odpovede na to, čo sa nás hostia pýtajú najčastejšie. Nenašli ste svoju otázku? Zavolajte nám.', 'center'); endif; ?>
        <div class="faq" data-reveal>
          <?php foreach ($faq as $i => [$q, $a]): ?>
          <details class="faq__item"<?= $i === 0 ? ' open' : '' ?>>
            <summary><span><?= e($q) ?></span><i aria-hidden="true"></i></summary>
            <div class="faq__body"><p><?= $a ?></p></div>
          </details>
          <?php endforeach; ?>
        </div>
      </div>
    </section>
    <?php
}

/** Kontaktný formulár (odosiela sa cez fetch -> /api/kontakt/, funguje aj bez JS) */
function contact_form(string $type = 'kontakt', string $title = 'Napíšte nám', string $lead = 'Odpovieme vám zvyčajne do niekoľkých hodín v pracovných dňoch.'): void
{
    static $n = 0; $n++;
    $id = 'cf' . $n;
    ?>
    <form class="form card-form" id="<?= $id ?>" method="post" action="/api/kontakt" data-ajax-form novalidate>
      <h3><?= e($title) ?></h3>
      <p class="muted"><?= e($lead) ?></p>
      <input type="hidden" name="type" value="<?= e($type) ?>">
      <input type="hidden" name="token" value="<?= e(form_token()) ?>">
      <div class="hp" aria-hidden="true"><label>Web <input type="text" name="website" tabindex="-1" autocomplete="off"></label></div>
      <div class="field"><label for="<?= $id ?>-name">Vaše meno *</label><input id="<?= $id ?>-name" name="name" type="text" required autocomplete="name"></div>
      <div class="field-row">
        <div class="field"><label for="<?= $id ?>-email">E-mail *</label><input id="<?= $id ?>-email" name="email" type="email" required autocomplete="email"></div>
        <div class="field"><label for="<?= $id ?>-phone">Telefón</label><input id="<?= $id ?>-phone" name="phone" type="tel" autocomplete="tel"></div>
      </div>
      <div class="field"><label for="<?= $id ?>-msg">Správa *</label><textarea id="<?= $id ?>-msg" name="message" rows="5" required></textarea></div>
      <label class="check"><input type="checkbox" name="consent" value="1" required><span>Súhlasím so spracovaním osobných údajov na účely vybavenia správy (<a href="/ochrana-osobnych-udajov/" target="_blank">viac</a>).</span></label>
      <button class="btn btn--primary btn--lg" type="submit"><span>Odoslať správu</span><?= icon('arrow') ?></button>
      <p class="form-status" role="status" aria-live="polite"></p>
    </form>
    <?php
}

/** Karta izby */
function room_card(array $r): void
{
    ?>
    <article class="room-card" data-reveal>
      <a class="room-card__media" href="<?= e(url('ubytovanie/' . $r['slug'])) ?>" tabindex="-1" aria-hidden="true">
        <?= img($r['image'], '', ['sizes' => '(min-width: 900px) 45vw, 100vw']) ?>
        <span class="room-card__price"><small>od</small> <?= e(money($r['from'])) ?> <small>/ noc</small></span>
      </a>
      <div class="room-card__body">
        <h3><a href="<?= e(url('ubytovanie/' . $r['slug'])) ?>"><?= e($r['name']) ?></a></h3>
        <p><?= e($r['short']) ?></p>
        <ul class="chips">
          <?php foreach (array_slice($r['amenities'], 0, 5) as $a): ?><li><?= e($a) ?></li><?php endforeach; ?>
        </ul>
        <div class="room-card__actions">
          <a class="btn btn--primary" href="<?= e(url('ubytovanie/' . $r['slug'])) ?>">Zobraziť izbu</a>
          <a class="btn btn--text" href="/rezervacia/?izba=<?= e(str_replace('izba-', '', $r['slug'])) ?>">Rezervovať <?= icon('arrow') ?></a>
        </div>
      </div>
    </article>
    <?php
}

/** Oznam „plne obsadené“ namiesto rezervácie */
function full_notice(string $class = ''): void
{
    ?>
    <div class="full-note <?= e($class) ?>" data-noedit>
      <?= icon('bed') ?>
      <div><b>Izby sú plne obsadené</b><p><?= e(full_message()) ?></p></div>
      <a class="btn btn--primary" href="tel:<?= e(cfg('phone_intl')) ?>"><?= icon('phone') ?><?= e(cfg('phone')) ?></a>
    </div>
    <?php
}

/** Stránky s tipmi a informáciami: adresa => [názov, popis] (odkazy v päte aj medzi stránkami) */
function info_pages(): array
{
    return [
        'ubytovanie-sluzobne-cesty' => ['Ubytovanie na služobnú cestu', 'Pre firmy, montérov a pracovné tímy pri Martine.'],
        'rodinna-dovolenka'         => ['Rodinná dovolenka v Turci', 'Rodinná izba, postieľka a tipy na výlety s deťmi.'],
        'oslavy-a-svadby'           => ['Oslavy a rodinné stretnutia', 'Priestor, jedlo, torta aj ubytovanie na jednom mieste.'],
        'cennik-zakuskov'           => ['Cenník zákuskov', 'Ceny, zloženie a alergény našich zákuskov.'],
        'caste-otazky'              => ['Časté otázky', 'Ubytovanie, jedlo, rozvoz a objednávky.'],
    ];
}

function related_links(string $skip = ''): void
{
    ?>
    <section class="section section--sand">
      <div class="container">
        <?php section_head('Mohlo by vás zaujímať', 'Ďalšie <em>informácie</em>'); ?>
        <div class="info-links">
          <?php foreach (info_pages() as $slug => [$t, $d]): if ($slug === $skip) continue; ?>
          <a href="/<?= e($slug) ?>/"><b><?= e($t) ?></b><span><?= e($d) ?></span><?= icon('arrow') ?></a>
          <?php endforeach; ?>
        </div>
      </div>
    </section>
    <?php
}

/** Vybrané recenzie z Google vo formáte [meno, hviezdy, text, preložené?] */
function google_reviews(): array
{
    // spravujú sa v administrácii, data/google-reviews.php je len počiatočný zoznam
    $ok = array_filter(reviews_all(), fn($r) => $r['status'] === 'approved' && $r['source'] === 'google');
    return array_values(array_map(fn($r) => [$r['name'], (int)$r['stars'], $r['text'], (bool)$r['translated']], $ok));
}

function google_reviews_url(): string
{
    return 'https://www.google.com/maps/search/?api=1&query=' . rawurlencode('Penzión Eso, ' . cfg('address.street') . ', ' . cfg('address.city'));
}

/** Farebné logo Google (G) */
function google_logo(): string
{
    return '<svg class="glogo" viewBox="0 0 48 48" role="img" aria-label="Google">'
        . '<path fill="#EA4335" d="M24 9.5c3.54 0 6.71 1.22 9.21 3.6l6.85-6.85C35.9 2.38 30.47 0 24 0 14.62 0 6.51 5.38 2.56 13.22l7.98 6.19C12.43 13.72 17.74 9.5 24 9.5z"/>'
        . '<path fill="#4285F4" d="M46.98 24.55c0-1.57-.15-3.09-.38-4.55H24v9.02h12.94c-.58 2.96-2.26 5.48-4.78 7.18l7.73 6c4.51-4.18 7.09-10.36 7.09-17.65z"/>'
        . '<path fill="#FBBC05" d="M10.53 28.59c-.48-1.45-.76-2.99-.76-4.59s.27-3.14.76-4.59l-7.98-6.19C.92 16.46 0 20.12 0 24c0 3.88.92 7.54 2.56 10.78l7.97-6.19z"/>'
        . '<path fill="#34A853" d="M24 48c6.48 0 11.93-2.13 15.89-5.81l-7.73-6c-2.15 1.45-4.92 2.3-8.16 2.3-6.26 0-11.57-4.22-13.47-9.91l-7.98 6.19C6.51 42.62 14.62 48 24 48z"/></svg>';
}

function review_card(string $who, int $stars, string $text, bool $translated = false, bool $google = true, ?string $topics = null): void
{
    ?>
    <figure class="review<?= $google ? ' review--google' : '' ?>"<?= $topics !== null ? ' data-topics="' . e($topics) . '"' : '' ?>>
      <?= stars($stars) ?>
      <blockquote><p>„<?= e($text) ?>“</p></blockquote>
      <figcaption>
        <span class="avatar"><?= e(mb_strtoupper(mb_substr($who, 0, 1))) ?></span>
        <span class="review__who"><b><?= e($who) ?></b><?php if ($google): ?><small>Recenzia z Google<?= $translated ? ' · preložené' : '' ?></small><?php endif; ?></span>
        <?php if ($google) echo google_logo(); ?>
      </figcaption>
    </figure>
    <?php
}

/** Okno s formulárom na novú recenziu */
function review_dialog(): void
{
    ?>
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
    <?php
}

/** Témy, ktorých sa recenzia dotýka (podľa slov v texte) */
function review_topics(string $text): string
{
    $words = [
        'ubytovanie' => 'ubytov|ubytk|izb|posteľ|sprch|prespa|prenocova|nocľah|bývali',
        'jedlo'      => 'jedl|pizz|raňaj|ranaj|káv|kuchyň|varia|večera|zákus|zakus|kolac|koláč|halušk|pivk|obede',
        'obsluha'    => 'obsluh|person|majite|vedúc|veduc|hostite',
    ];
    return implode(' ', array_keys(array_filter($words, fn($re) => preg_match('/' . $re . '/iu', $text))));
}

/** Ukončenie stránky: výzva na akciu a tri nadväzujúce stránky */
function page_follow(string $route): void
{
    $room = str_starts_with($route, 'ubytovanie/');
    // adresa => [fotka, názov, popis, štítok]
    $cards = [
        'ubytovanie'                => ['izba-2', 'Ubytovanie', 'Izby Standard a Deluxe s raňajkami v cene.', 'od ' . money(min_room_price())],
        'rodinna-dovolenka'         => ['okolie-turistika', 'Rodinná dovolenka', 'Priestor pre rodinu a tipy na výlety s deťmi.', 'pre rodiny'],
        'ubytovanie-sluzobne-cesty' => ['izba-5', 'Služobné cesty', 'Ubytovanie pre firmy a pracovné tímy.', 'pre firmy'],
        'restauracia'               => ['jedlo-stol', 'Reštaurácia', 'Slovenská a medzinárodná kuchyňa.', 'denné menu'],
        'menu'                      => ['jedlo-kuracie', 'Denné menu', 'Čo varíme tento týždeň a celý jedálny lístok.', 's cenami'],
        'pizzeria'                  => ['pizza-margherita', 'Pizzeria', 'Pizza z pece s rozvozom po Martine.', 'od ' . money(min_pizza_price())],
        'cukraren'                  => ['torta-ovocna', 'Cukráreň', 'Poskladajte si krabičku alebo objednajte tortu.', 'na objednávku'],
        'cennik-zakuskov'           => ['zakusky-rezy', 'Cenník zákuskov', 'Ceny, zloženie a alergény.', 'za kus'],
        'oslavy-a-svadby'           => ['jedlo-oslava', 'Oslavy a svadby', 'Priestor, jedlo, torta aj nocľah pre hostí.', 'na dopyt'],
        'relax-a-sport'             => ['okolie-cyklistika', 'Relax a šport', 'Turistika, bicykel, lyže a tipy na výlety.', 'v okolí'],
        'galeria'                   => ['izba-7', 'Galéria', 'Izby, jedlo a okolie na fotkách.', 'fotky'],
        'recenzie'                  => ['izba-1', 'Recenzie', 'Čo o nás píšu hostia.', 'z Google'],
        'rezervacia'                => ['budova', 'Rezervácia', 'Vyberte izbu a termín, cenu uvidíte hneď.', 'online'],
        'kontakt'                   => ['budova', 'Kontakt a mapa', 'Telefón, e-mail a cesta k nám.', 'ozvite sa'],
        'caste-otazky'              => ['izba-3', 'Časté otázky', 'Ubytovanie, jedlo, rozvoz a objednávky.', 'odpovede'],
        'kariera'                   => ['jedlo-kuchyna', 'Kariéra', 'Pridajte sa do nášho tímu.', 'voľné miesto'],
    ];
    // stránka => [druh výzvy, odkazy]
    $map = [
        'ubytovanie'                => ['stay',  ['rodinna-dovolenka', 'ubytovanie-sluzobne-cesty', 'restauracia']],
        'ubytovanie-sluzobne-cesty' => ['stay',  ['ubytovanie', 'restauracia', 'caste-otazky']],
        'rodinna-dovolenka'         => ['stay',  ['ubytovanie', 'relax-a-sport', 'cennik-zakuskov']],
        'restauracia'               => ['party', ['menu', 'pizzeria', 'cukraren']],
        'menu'                      => ['party', ['restauracia', 'pizzeria', 'cukraren']],
        'pizzeria'                  => ['food',  ['menu', 'cukraren', 'oslavy-a-svadby']],
        'cukraren'                  => ['party', ['cennik-zakuskov', 'oslavy-a-svadby', 'restauracia']],
        'cennik-zakuskov'           => ['cake',  ['cukraren', 'oslavy-a-svadby', 'restauracia']],
        'oslavy-a-svadby'           => ['',      ['cukraren', 'cennik-zakuskov', 'ubytovanie']],
        'relax-a-sport'             => ['stay',  ['rodinna-dovolenka', 'galeria', 'ubytovanie']],
        'galeria'                   => ['stay',  ['ubytovanie', 'restauracia', 'relax-a-sport']],
        'recenzie'                  => ['stay',  ['ubytovanie', 'restauracia', 'galeria']],
        'caste-otazky'              => ['stay',  ['kontakt', 'ubytovanie', 'menu']],
        'kontakt'                   => ['',      ['rezervacia', 'caste-otazky', 'recenzie']],
        'kariera'                   => ['',      ['restauracia', 'kontakt', 'galeria']],
    ];
    $conf = $room ? ['stay', ['rodinna-dovolenka', 'ubytovanie-sluzobne-cesty', 'recenzie']] : ($map[$route] ?? null);
    if (!$conf) return;
    [$type, $links] = $conf;
    ?>
    <section class="section section--sand">
      <div class="container">
        <?php section_head('Pokračujte', 'Mohlo by vás <em>zaujímať</em>'); ?>
        <div class="offer offer--3">
          <?php foreach ($links as $slug): [$im, $t, $d, $tag] = $cards[$slug]; ?>
          <a class="offer-card" href="/<?= e($slug) ?>/">
            <?= img($im, '', ['sizes' => '(min-width: 900px) 30vw, 100vw']) ?>
            <div><h3><?= e($t) ?></h3><p><?= e($d) ?></p><span><?= e($tag) ?><?= icon('arrow') ?></span></div>
          </a>
          <?php endforeach; ?>
        </div>
      </div>
    </section>
    <?php
    if ($type === 'stay') { stay_cta(); return; }
    $tel = 'tel:' . cfg('phone_intl');
    // [nadpis nad, nadpis, hlavné tlačidlo (adresa, ikona, text), fotka]
    $cta = [
        'party' => ['Oslavy a stretnutia', 'Plánujete oslavu alebo svadbu?', ['/oslavy-a-svadby/#dopyt', 'mail', 'Poslať dopyt'], 'torta-malinova'],
        'food'  => ['Rozvoz po Martine zdarma', 'Máte chuť na pizzu?', [$tel, 'phone', 'Zavolať a objednať'], 'pizza-syr'],
        'cake'  => ['Na objednávku', 'Chcete tortu alebo zákusky?', ['/cukraren/#objednavka', 'cake', 'Objednať'], 'torta-malinova'],
    ][$type] ?? null;
    if (!$cta) return;
    [$eyebrow, $title, [$href, $ic, $label], $photo] = $cta;
    ?>
    <section class="section stay">
      <div class="container">
        <div class="fcta">
          <div class="fcta__body">
            <p class="eyebrow"><?= e($eyebrow) ?></p>
            <h2><?= e($title) ?></h2>
            <div class="fcta__actions">
              <a class="btn btn--accent btn--lg" href="<?= e($href) ?>"><?= icon($ic) ?><?= e($label) ?></a>
              <?php if ($href !== $tel): ?><a class="btn btn--ghost-light btn--lg" href="<?= e($tel) ?>"><?= icon('phone') ?><?= e(cfg('phone')) ?></a>
              <?php else: ?><a class="btn btn--ghost-light btn--lg" href="/pizzeria/#menu">Pozrieť menu</a><?php endif; ?>
            </div>
          </div>
          <div class="fcta__media"><?= img($photo, '', ['sizes' => '(min-width: 900px) 540px, 100vw']) ?></div>
        </div>
      </div>
    </section>
    <?php
}
