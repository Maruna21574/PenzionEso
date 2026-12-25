<?php
$meta = [
    'title'       => 'Pizzeria Martin – pizza z pece s rozvozom zdarma | Eso',
    'description' => 'Pizzeria Eso: ' . count(data('pizzas')) . ' druhov pizze od ' . money(min_pizza_price()) . ' pečených v tradičnej peci. Rozvoz pizze zadarmo v rámci Martina, objednávky na 043/413 51 54.',
    'hero'        => true,
];
$pizzas = data('pizzas');
$cats = ['maso' => 'Mäsové', 'vege' => 'Vegetariánske', 'more' => 'Ryby a morské plody', 'syr' => 'Syrové'];

$short = allergen_short();

$items = [];
foreach ($pizzas as [$n, $g, $ing, $p]) {
    $items[] = ['@type' => 'MenuItem', 'name' => 'Pizza ' . $n, 'description' => $ing . ', ' . $g . ' g',
        'offers' => ['@type' => 'Offer', 'price' => number_format($p, 2, '.', ''), 'priceCurrency' => 'EUR']];
}
$rest = schema_restaurant();
$rest['hasMenu'] = ['@type' => 'Menu', 'name' => 'Pizza menu', 'hasMenuSection' => [['@type' => 'MenuSection', 'name' => 'Pizze', 'hasMenuItem' => $items]]];
$schema[] = $rest;
$schema[] = schema_breadcrumbs([['Domov', '/'], ['Pizzeria', '/pizzeria/']]);
page_hero('Pizzeria', 'Pizza z pece <em>až k vašim dverám</em>', 'Kvalitné suroviny, tradičná pec a ' . count($pizzas) . ' chutných kombinácií. Rozvoz v rámci Martina je zadarmo.', 'pizza-pec', [['Pizzeria', '/pizzeria/']],
  '<div class="hero__actions"><a class="btn btn--accent btn--lg" href="tel:' . e(cfg('phone_intl')) . '">' . icon('phone') . 'Objednať: ' . e(cfg('phone')) . '</a><a class="btn btn--ghost-light btn--lg" href="#menu">Pozrieť menu</a></div>');
page_facts([
    ['phone', '1. Zavolajte', cfg('phone'), 'tel:' . cfg('phone_intl')],
    ['flame', '2. Upečieme', 'v tradičnej peci'],
    ['truck', '3. Privezieme', 'zadarmo po Martine'],
    ['pizza', 'Na výber', 'druhov pizze', '#menu', count($pizzas)],
]);
marquee(['Čerstvé cesto', 'Tradičná pec', 'Rozvoz zdarma', 'Kvalitné suroviny']);
?>
<section class="section" id="menu">
  <div class="container">
    <?php section_head('Ponuka pizze', 'Vyberte si <em>svoju obľúbenú</em>', 'Ceny sú uvedené s DPH. Gramáž pizze je orientačná.'); ?>
    <div class="menu-tools" data-reveal>
      <div class="chips-filter" role="group" aria-label="Filter pizze">
        <button type="button" class="chip is-active" data-filter="all">Všetky <small><?= count($pizzas) ?></small></button>
        <?php foreach ($cats as $k => $l): $c = count(array_filter($pizzas, fn($p) => in_array($k, $p[4], true))); ?>
          <button type="button" class="chip" data-filter="<?= e($k) ?>"><?= e($l) ?> <small><?= $c ?></small></button>
        <?php endforeach; ?>
      </div>
      <label class="search"><?= icon('compass') ?><input type="search" placeholder="Hľadať podľa názvu alebo suroviny…" data-menu-search aria-label="Hľadať pizzu"></label>
    </div>
    <?php $withPhotos = (bool)array_filter($pizzas, fn($p) => img_meta(pizza_photo($p[0])) !== null); ?>
    <div class="pizza-grid" data-menu-grid>
      <?php foreach ($pizzas as $row): [$n, $g, $ing, $p, $c] = $row; $photo = pizza_photo($n); ?>
      <article class="pizza-card" data-cats="<?= e(implode(' ', $c)) ?>" data-text="<?= e(mb_strtolower($n . ' ' . $ing)) ?>">
        <?php if (img_meta($photo)): ?>
        <a class="pizza-card__photo" href="<?= e(img_url($photo, 1800)) ?>" data-lightbox="pizza" data-caption="<?= e('Pizza ' . $n) ?>"><?= img($photo, 'Pizza ' . $n, ['sizes' => '(min-width: 1100px) 33vw, (min-width: 600px) 50vw, 100vw']) ?></a>
        <?php elseif ($withPhotos): ?>
        <div class="pizza-card__photo pizza-card__photo--none" aria-hidden="true"><?= icon('pizza') ?></div>
        <?php endif; ?>
        <div class="pizza-card__top"><h3><?= e($n) ?></h3><span class="price"><?= e(money($p)) ?></span></div>
        <p><?= e($ing) ?></p>
        <div class="pizza-card__foot"><span class="weight"><?= (int)$g ?> g</span>
          <?php foreach ($c as $k): ?><span class="tag tag--<?= e($k) ?>"><?= e($cats[$k]) ?></span><?php endforeach; ?>
        </div>
        <?php $al = array_values(array_filter(array_map('intval', explode(',', pizza_allergens($row))), fn($a) => isset($short[$a]))); if ($al): ?>
        <div class="pizza-card__al"><b>Alergény:</b> <?= e(implode(', ', array_map(fn($a) => $a . ' ' . $short[$a], $al))) ?></div>
        <?php endif; ?>
        <a class="btn btn--primary btn--block pizza-card__order" href="tel:<?= e(cfg('phone_intl')) ?>" aria-label="Objednať telefonicky: pizza <?= e($n) ?>"><?= icon('phone') ?>Objednať</a>
      </article>
      <?php endforeach; ?>
    </div>
    <p class="allergen-legend">Alergény sú uvedené podľa nášho jedálneho lístka. Ak máte potravinovú alergiu, povedzte nám to, prosím, pri objednávke.</p>
    <p class="menu-empty" hidden>Nič sme nenašli. Skúste iný výraz alebo zrušte filter.</p>
  </div>
</section>

<section class="section section--dark">
  <div class="container split">
    <div class="split__text" data-reveal>
      <p class="eyebrow eyebrow--amber">Objednanie a rozvoz</p>
      <h2>Stačí <em>zavolať</em></h2>
      <p class="lead">Ak si chcete pochutnať na našej pizzi, zavolajte nám na <a href="tel:<?= e(cfg('phone_intl')) ?>"><?= e(cfg('phone')) ?></a>. Radi vám poradíme s výberom a pripravíme pizzu presne podľa vašej chuti.</p>
      <p>Dovoz pizze do Martina je pre našich zákazníkov <strong>zadarmo</strong>, takže si môžete vychutnať čerstvú a horúcu pizzu v pohodlí domova.</p>
      <div class="hero__actions"><a class="btn btn--accent btn--lg" href="tel:<?= e(cfg('phone_intl')) ?>"><?= icon('phone') ?>Zavolať a objednať</a></div>
    </div>
    <div class="split__media" data-reveal><div class="frame"><?= img('pizza-margherita', 'Pizza Margherita z tradičnej pece', ['sizes' => '(min-width: 900px) 45vw, 100vw']) ?></div></div>
  </div>
</section>

<?php $f = array_values(array_filter(data('faq'), fn($q) => str_contains($q[0], 'pizze') || str_contains($q[0], 'Kde presne'))); faq_block($f ?: array_slice(data('faq'), 5, 2), 'Otázky k pizzerii'); $schema[] = schema_faq($f ?: array_slice(data('faq'), 5, 2)); ?>
