<?php
/** Hlavné rozloženie stránky. Premenné: $meta, $content, $schema, $route, $status */
$siteName = cfg('name');
$title    = $meta['title'] ?? $siteName . ' – ' . cfg('tagline');
if (!empty($meta['title']) && stripos($title, 'Eso') === false) $title .= ' | ' . $siteName;
$desc     = $meta['description'] ?? 'Penzión Eso v Bystričke pri Martine: komfortné izby, reštaurácia, pizzeria s rozvozom a domáca cukráreň pod Malou Fatrou.';
$canon    = abs_url($status === 404 ? '/' : ($route === '' ? '/' : '/' . $route . '/'));
// vlastný obrázok na zdieľanie pre stránku (build/seo.mjs)
$ogFile   = '/assets/img/og/' . ($route === '' ? 'home' : str_replace('/', '-', $route)) . '.jpg';
$ogPath   = is_file(__DIR__ . '/..' . $ogFile) ? $ogFile : ($meta['og_image'] ?? '/assets/img/og-image.jpg');
$ogImg    = abs_url($ogPath);
$robots   = $status === 404 || !empty($meta['noindex']) ? 'noindex, follow' : 'index, follow, max-image-preview:large, max-snippet:-1';
$hero     = !empty($meta['hero']) || !empty($GLOBALS['has_hero']);   // stránka začína fotkou -> priehľadná hlavička

$nav = [
    ['ubytovanie',   'Ubytovanie'],
    ['restauracia',  'Reštaurácia'],
    ['pizzeria',     'Pizzeria'],
    ['cukraren',     'Cukráreň'],
    ['relax-a-sport','Relax a šport'],
    ['galeria',      'Galéria'],
    ['recenzie',     'Recenzie'],
    ['kontakt',      'Kontakt'],
];
$isActive = fn(string $slug) => $route === $slug || str_starts_with($route, $slug . '/');

$menu = [
    ['Ubytovanie', '/ubytovanie/', ['ubytovanie', 'ubytovanie-sluzobne-cesty', 'rodinna-dovolenka'], [
        ...array_map(fn($r) => ['/ubytovanie/' . $r['slug'] . '/', $r['name'], $r['image'], 'od ' . money($r['from']) . ' za noc'], array_values(data('rooms')['rooms'])),
        ['/ubytovanie/#cennik',          'Cenník',            'izba-3', 'izby, prístelky, služby'],
        ['/ubytovanie-sluzobne-cesty/',  'Služobné cesty',    'izba-5', 'pre firmy a montérov'],
        ['/rodinna-dovolenka/',          'Rodinná dovolenka', 'izba-6', 's deťmi v Turci'],
    ]],
    ['Jedlo', '/restauracia/', ['restauracia', 'menu', 'pizzeria', 'cukraren', 'cennik-zakuskov', 'oslavy-a-svadby'], [
        ['/menu/',             'Denné menu',      'jedlo-kuracie',    'a jedálny lístok'],
        ['/restauracia/',      'Reštaurácia',     'jedlo-stol',       'denné menu a špeciality'],
        ['/pizzeria/',         'Pizzeria',        'pizza-margherita', 'rozvoz po Martine zdarma'],
        ['/cukraren/',         'Cukráreň',        'torta-ovocna',     'zákusky a torty'],
        ['/cennik-zakuskov/',  'Cenník zákuskov', 'zakusky-rezy',     'ceny a alergény'],
        ['/oslavy-a-svadby/',  'Oslavy a svadby', 'jedlo-oslava',     'priestor, jedlo aj torta'],
    ]],
    ['Relax a šport', '/relax-a-sport/', ['relax-a-sport'], [
        ['/relax-a-sport/',        'Šport a oddych', 'okolie-cyklistika',    'turistika, bicykel, lyže'],
        ['/relax-a-sport/#vylety', 'Tipy na výlety', 'okolie-certova-brana', 'kam sa vybrať z penziónu'],
    ]],
    ['Galéria',  '/galeria/',  ['galeria'],  []],
    ['Recenzie', '/recenzie/', ['recenzie'], []],
    ['Kontakt', '/kontakt/', ['kontakt', 'caste-otazky', 'kariera', 'rezervacia'], [
        ['/kontakt/',      'Kontakt a mapa', 'budova',        'telefón, e-mail, hodiny'],
        ['/rezervacia/',   'Rezervácia',     'izba-7',        'vyberte izbu a termín'],
        ['/caste-otazky/', 'Časté otázky',   'izba-1',        'odpovede na jednom mieste'],
        ['/kariera/',      'Kariéra',        'jedlo-obsluha', 'pridajte sa k nám'],
    ]],
];

$nodes = [];
if ($route === '' ) { $nodes[] = schema_hotel(); $nodes[] = ['@type' => 'WebSite', 'url' => abs_url('/'), 'name' => $siteName, 'inLanguage' => 'sk']; }
foreach ($schema as $n) $nodes[] = $n;
?><!DOCTYPE html>
<html lang="<?= e(cfg('lang')) ?>">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($title) ?></title>
<meta name="description" content="<?= e($desc) ?>">
<meta name="robots" content="<?= e($robots) ?>">
<link rel="canonical" href="<?= e($canon) ?>">
<meta name="theme-color" content="<?= e(cfg('theme_color')) ?>">
<meta name="format-detection" content="telephone=no">

<meta property="og:type" content="<?= e($meta['og_type'] ?? 'website') ?>">
<meta property="og:site_name" content="<?= e($siteName) ?>">
<meta property="og:locale" content="<?= e(cfg('locale')) ?>">
<meta property="og:title" content="<?= e($title) ?>">
<meta property="og:description" content="<?= e($desc) ?>">
<meta property="og:url" content="<?= e($canon) ?>">
<meta property="og:image" content="<?= e($ogImg) ?>">
<?php if (str_ends_with($ogPath, '.jpg')): ?><meta property="og:image:width" content="1200"><meta property="og:image:height" content="630"><?php endif; ?>
<meta property="og:image:alt" content="<?= e($title) ?>">
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="<?= e($title) ?>">
<meta name="twitter:description" content="<?= e($desc) ?>">
<meta name="twitter:image" content="<?= e($ogImg) ?>">

<script>document.documentElement.className+=" js"</script>
<link rel="icon" href="/favicon.ico" sizes="48x48">
<link rel="icon" href="/favicon.svg" type="image/svg+xml">
<link rel="apple-touch-icon" href="/apple-touch-icon.png">
<link rel="manifest" href="/site.webmanifest">

<link rel="preload" href="/assets/fonts/inter-latin-wght-normal.woff2" as="font" type="font/woff2" crossorigin>
<link rel="preload" href="/assets/fonts/bricolage-grotesque-latin-wght-normal.woff2" as="font" type="font/woff2" crossorigin>
<?php if (!empty($meta['preload'])): ?>
<link rel="preload" as="image" href="<?= e(img_url($meta['preload'], 1200)) ?>" imagesrcset="<?= e(implode(', ', array_map(fn($w) => img_file($meta['preload'], $w) . ' ' . $w . 'w', img_meta($meta['preload'])['widths']))) ?>" imagesizes="100vw" fetchpriority="high">
<?php endif; ?>
<link rel="stylesheet" href="<?= e(asset('assets/css/main.css')) ?>">
<?= schema_render($nodes) ?>
</head>
<body class="page-<?= e($route === '' ? 'home' : str_replace('/', '-', $route)) ?><?= $hero ? ' has-hero' : '' ?>">
<?php require __DIR__ . '/sprite.php'; ?>
<a class="skip-link" href="#obsah">Preskočiť na obsah</a>

<header class="site-header<?= $hero ? ' is-transparent' : '' ?>" id="top">
  <div class="topbar">
    <div class="container topbar__in">
      <a class="topbar__hot" href="/menu/#denne-menu"><?= icon('utensils') ?>Denné menu</a>
      <a href="/menu/#jedalny-listok">Jedálny lístok</a>
    </div>
  </div>
  <div class="container">
    <div class="nav-wrap">
      <a class="brand" href="/" aria-label="<?= e($siteName) ?> – domov">
        <img class="brand__logo brand__logo--light" src="/assets/img/logo-biele.webp" width="96" height="60" alt="">
        <img class="brand__logo brand__logo--dark" src="/assets/img/logo-hnede.webp" width="96" height="60" alt="">
      </a>
      <nav class="nav" id="nav" aria-label="Hlavná navigácia">
        <ul class="nav__list">
          <?php foreach ($menu as $i => [$label, $href, $slugs, $sub]): $active = (bool)array_filter($slugs, $isActive); ?>
          <li class="nav__item<?= $sub ? ' has-sub' : '' ?>">
            <a class="nav__link" href="<?= e($href) ?>"<?= $active ? ' aria-current="page"' : '' ?>><?= e($label) ?></a>
            <?php if ($sub): ?>
            <button class="nav__more" type="button" aria-expanded="false" aria-controls="sub-<?= $i ?>" aria-label="<?= e($label) ?> – podmenu">
              <svg viewBox="0 0 24 24" aria-hidden="true"><path d="m6 9 6 6 6-6"/></svg>
            </button>
            <div class="sub<?= count($sub) > 4 ? ' sub--wide' : '' ?><?= $label === 'Kontakt' ? ' sub--end' : '' ?>" id="sub-<?= $i ?>">
              <ul>
                <?php foreach ($sub as [$url, $name, $photo, $note]): ?>
                <li><a href="<?= e($url) ?>"><?= img($photo, '', ['sizes' => '64px']) ?><span><b><?= e($name) ?></b><small><?= e($note) ?></small></span></a></li>
                <?php endforeach; ?>
              </ul>
            </div>
            <?php endif; ?>
          </li>
          <?php endforeach; ?>
        </ul>
        <a class="nav__phone" href="tel:<?= e(cfg('phone_intl')) ?>"><i class="nav__phone-ico"><?= icon('phone') ?></i><span><?= e(cfg('phone')) ?></span></a>
        <a class="btn btn--accent nav__cta" href="/rezervacia/"><?= icon('calendar') ?>Rezervovať</a>
      </nav>
      <button class="nav-toggle" type="button" aria-expanded="false" aria-controls="nav" aria-label="Menu">
        <?= icon('menu', 'icon icon--open') ?><?= icon('x', 'icon icon--close') ?>
      </button>
    </div>
  </div>
</header>

<main id="obsah">
<?= $content ?>
<?php if ($status === 200) page_follow($route); ?>
</main>

<footer class="site-footer">
  <div class="container">
    <address class="freach">
      <div class="freach__item">
        <i><?= icon('phone') ?></i>
        <span class="freach__label">Zavolajte nám</span>
        <a class="freach__big" href="tel:<?= e(cfg('phone_intl')) ?>"><?= e(cfg('phone')) ?></a>
        <a href="tel:<?= e(cfg('mobile_intl')) ?>"><?= e(cfg('mobile')) ?></a>
      </div>
      <div class="freach__item">
        <i><?= icon('mail') ?></i>
        <span class="freach__label">Napíšte nám</span>
        <a class="freach__big" href="mailto:<?= e(cfg('email')) ?>"><?= e(cfg('email')) ?></a>
        <a href="/kontakt/">Kontaktný formulár</a>
      </div>
      <div class="freach__item">
        <i><?= icon('pin') ?></i>
        <span class="freach__label">Nájdete nás</span>
        <span class="freach__big"><?= e(cfg('address.street')) ?></span>
        <a href="/kontakt/#mapa"><?= e(cfg('address.zip')) ?> <?= e(cfg('address.city')) ?> · zobraziť na mape</a>
      </div>
    </address>

    <div class="footer-grid">
      <div class="footer-about">
        <a class="brand brand--footer" href="/"><img src="/assets/img/logo-biele.webp" width="96" height="60" alt="<?= e($siteName) ?>" loading="lazy"></a>
        <p>Štýlové ubytovanie s rodinnou atmosférou. Ideálne miesto na oddych a spoznávanie krás regiónu pod Malou Fatrou.</p>
        <a class="social" href="<?= e(cfg('social.facebook')) ?>" target="_blank" rel="noopener"><?= icon('facebook') ?>Sledujte nás na Facebooku</a>
      </div>
      <div>
        <h3>Navigácia</h3>
        <ul class="footer-links">
          <?php foreach ($nav as [$slug, $label]): ?><li><a href="<?= e(url($slug)) ?>"><?= e($label) ?></a></li><?php endforeach; ?>
          <li><a href="/menu/">Denné menu</a></li>
          <li><a href="/rezervacia/">Rezervácia</a></li>
          <li><a href="/kariera/">Kariéra</a></li>
          <?php foreach (info_pages() as $slug => [$t]): ?><li><a href="/<?= e($slug) ?>/"><?= e($t) ?></a></li><?php endforeach; ?>
        </ul>
      </div>
      <div class="footer-open">
        <div class="footer-open__head">
          <h3>Otvorené</h3>
        </div>
        <dl class="footer-hours">
          <div><dt>Recepcia</dt><dd><?= e(hours_line('reception')) ?></dd></div>
          <div><dt>Reštaurácia a pizzeria</dt><dd><?= e(hours_line('restaurant')) ?></dd></div>
          <div><dt>Raňajky pre hostí</dt><dd>denne <?= e(breakfast_text()) ?></dd></div>
          <?php if (closed_days('restaurant')): ?><div><dt><?= e(closed_days('restaurant')) ?></dt><dd>reštaurácia zatvorená</dd></div><?php endif; ?>
        </dl>
      </div>
    </div>

    <p class="footer-word" aria-hidden="true" data-noedit>Penzión Eso</p>

    <div class="footer-bottom">
      <p>© <?= date('Y') ?> <?= e(cfg('legal_name')) ?> · IČO <?= e(cfg('company.ico')) ?> · DIČ <?= e(cfg('company.dic')) ?> · IČ DPH <?= e(cfg('company.ic_dph')) ?></p>
      <p><a href="/ochrana-osobnych-udajov/">Ochrana osobných údajov</a> · <a href="/obchodne-podmienky/">Obchodné podmienky</a> · <a href="/cookies/">Cookies</a></p>
      <a class="footer-up" href="#obsah" aria-label="Späť hore"><?= icon('arrow') ?></a>
    </div>
  </div>
</footer>

<div class="mobile-bar" role="region" aria-label="Rýchle akcie">
  <a href="tel:<?= e(cfg('phone_intl')) ?>"><?= icon('phone') ?>Zavolať</a>
  <a href="/menu/"><?= icon('utensils') ?>Menu</a>
  <a href="/rezervacia/" class="is-primary"><?= icon('calendar') ?>Rezervovať</a>
  <a href="/kontakt/#mapa"><?= icon('pin') ?>Mapa</a>
</div>

<script src="<?= e(asset('assets/js/main.min.js')) ?>" defer></script>
</body>
</html>
