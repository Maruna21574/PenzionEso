<?php
$all = data('rooms')['rooms'];
$key = null;
foreach ($all as $k => $o) if ('ubytovanie/' . $o['slug'] === $route) $key = $k;
$r = $all[$key] ?? reset($all);
$meta = [
    'title'       => $r['name'] . ' – ubytovanie v Bystričke od ' . $r['from'] . ' € | Penzión Eso',
    'description' => $r['name'] . ' v penzióne Eso pri Martine: ' . mb_strtolower(mb_substr($r['short'], 0, 1)) . mb_substr($r['short'], 1) . ' Od ' . $r['from'] . ' € za noc, raňajky v cene.',
    'hero'        => true,
    'og_image'    => img_url($r['image'], 1200),
];
$schema[] = schema_breadcrumbs([['Domov', '/'], ['Ubytovanie', '/ubytovanie/'], [$r['name'], '/ubytovanie/' . $r['slug'] . '/']]);
$schema[] = [
    '@type' => 'HotelRoom', 'name' => $r['name'], 'description' => $r['lead'],
    'image' => array_map(fn($s) => abs_url(img_url($s, 1200)), $r['gallery']),
    'bed'   => ['@type' => 'BedDetails', 'typeOfBed' => 'Dvojlôžková / jednolôžková'],
    'occupancy' => ['@type' => 'QuantitativeValue', 'minValue' => 1, 'maxValue' => 3],
    'amenityFeature' => array_map(fn($a) => ['@type' => 'LocationFeatureSpecification', 'name' => $a, 'value' => true], $r['amenities']),
    'containedInPlace' => ['@id' => abs_url('/') . '#hotel'],
];
page_hero('Ubytovanie', e($r['name']), $r['lead'], $r['image'], [['Ubytovanie', '/ubytovanie/'], [$r['name'], '']],
  '<div class="hero__actions"><span class="price-pill"><small>od</small> ' . e(money($r['from'])) . ' <small>/ noc</small></span><a class="btn btn--accent btn--lg" href="/rezervacia/?izba=' . e($key) . '">' . icon('calendar') . 'Rezervovať túto izbu</a></div>');
?>
<section class="section">
  <div class="container room-layout">
    <div class="room-main">
      <?php if (rooms_full()) full_notice(); ?>
      <div class="gallery-strip" data-reveal>
        <?php foreach ($r['gallery'] as $i => $g): ?>
          <a href="<?= e(img_url($g, 1800)) ?>" class="gallery-strip__item<?= $i === 0 ? ' is-big' : '' ?>" data-lightbox="room" data-caption="<?= e($r['name'] . ' – fotografia ' . ($i + 1)) ?>">
            <?= img($g, $r['name'] . ' – fotografia ' . ($i + 1), ['sizes' => $i === 0 ? '(min-width: 900px) 50vw, 100vw' : '(min-width: 900px) 25vw, 50vw']) ?>
          </a>
        <?php endforeach; ?>
      </div>

      <div class="prose" data-reveal>
        <h2>O izbe</h2>
        <?php foreach ($r['text'] as $t): ?><p><?= e($t) ?></p><?php endforeach; ?>
      </div>

      <div class="amenities" data-reveal>
        <div>
          <h3><?= icon('bed') ?>Základné vybavenie</h3>
          <ul class="tick-list"><?php foreach ($r['amenities'] as $a): ?><li><?= icon('check') ?><?= e($a) ?></li><?php endforeach; ?></ul>
        </div>
        <div>
          <h3><?= icon('bath') ?>Kúpeľňa</h3>
          <ul class="tick-list"><?php foreach ($r['bathroom'] as $a): ?><li><?= icon('check') ?><?= e($a) ?></li><?php endforeach; ?></ul>
        </div>
      </div>
    </div>

    <aside class="room-side" data-reveal>
      <div class="side-card">
        <p class="side-card__price"><small>od</small> <b><?= e(money($r['from'], false)) ?></b> <small>/ noc</small></p>
        <ul class="side-card__list">
          <?php foreach ($r['prices'] as [$n, $p]): ?><li><span><?= e($n) ?></span><b><?= e(money($p, false)) ?></b></li><?php endforeach; ?>
        </ul>
        <dl class="side-card__facts">
          <dt><?= icon('users') ?>Kapacita</dt><dd><?= e($r['guests']) ?></dd>
          <dt><?= icon('bed') ?>Lôžka</dt><dd><?= e($r['beds']) ?></dd>
          <dt><?= icon('key') ?>Príchod od</dt><dd><?= e(cfg('check_in')) ?></dd>
          <dt><?= icon('clock') ?>Odchod do</dt><dd><?= e(cfg('check_out')) ?></dd>
          <dt><?= icon('coffee') ?>Raňajky</dt><dd>v cene</dd>
        </dl>
        <a class="btn btn--primary btn--block btn--lg" href="/rezervacia/?izba=<?= e($key) ?>">Rezervovať<?= icon('arrow') ?></a>
        <a class="btn btn--outline btn--block" href="tel:<?= e(cfg('phone_intl')) ?>"><?= icon('phone') ?><?= e(cfg('phone')) ?></a>
        <p class="side-card__note">Bezplatné zrušenie do 1 dňa pred príchodom.</p>
      </div>
    </aside>
  </div>
</section>

<section class="section section--sand">
  <div class="container">
    <?php section_head('Pozrite aj', 'Ďalšia <em>izba</em>'); ?>
    <div class="room-rows">
      <?php foreach ($all as $k => $o) if ($k !== $key) room_card($o); ?>
    </div>
  </div>
</section>

<?php faq_block(array_slice(data('faq'), 0, 5), 'Otázky k ubytovaniu'); ?>
