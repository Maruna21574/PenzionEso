<?php
$meta = [
    'title'       => 'Kontakt a mapa – Penzión Eso, Bystrička 235 | Martin',
    'description' => 'Kontakt na penzión Eso: Bystrička 235, 038 04 Bystrička. Telefón 043/413 51 54, e-mail, otváracie hodiny, mapa a fakturačné údaje.',
];
$schema[] = schema_hotel();
$schema[] = schema_breadcrumbs([['Domov', '/'], ['Kontakt', '/kontakt/']]);
$schema[] = schema_faq(data('faq'));
$q = rawurlencode(cfg('map_query'));
page_hero('Kontakt', 'Ozvite sa, <em>radi poradíme</em>', 'Máte otázky alebo si chcete rezervovať pobyt? Náš tím je tu pre vás a pomôže vám s čímkoľvek, čo potrebujete.', 'budova', [['Kontakt', '/kontakt/']]);
page_facts([
    ['phone', 'Telefón', cfg('phone'), 'tel:' . cfg('phone_intl')],
    ['phone', 'Mobil', cfg('mobile'), 'tel:' . cfg('mobile_intl')],
    ['mail', 'E-mail', cfg('email'), 'mailto:' . cfg('email')],
    ['facebook', 'Facebook', 'Penzión Eso', cfg('social.facebook')],
]);
?>
<section class="section">
  <div class="container contact">
    <div class="contact__form" data-reveal><?php contact_form('kontakt', 'Napíšte nám', 'Máte otázku k ubytovaniu, pizzerii alebo cukrárni? Odpovieme čo najskôr.'); ?></div>

    <div class="contact__hours" data-reveal>
      <p class="eyebrow eyebrow--amber">Kedy nás zastihnete</p>
      <h2>Otváracie hodiny</h2>
      <div class="open-card">
        <div class="open-card__head"><h3>Recepcia penziónu</h3><?= open_badge('reception') ?></div>
        <?= hours_grouped('reception') ?>
      </div>
      <div class="open-card">
        <div class="open-card__head"><h3>Reštaurácia a pizzeria</h3><?= open_badge('restaurant') ?></div>
        <?= hours_grouped('restaurant') ?>
      </div>
      <p class="contact__note"><?= icon('phone') ?>Penzión môžete kontaktovať telefonicky každý deň, aj počas víkendov.</p>
    </div>
  </div>
</section>

<section class="section section--tight contact-map" id="mapa">
  <div class="container">
    <?php section_head('Kde nás nájdete', 'Bystrička 235, <em>pod Malou Fatrou</em>', 'Sme len niekoľko minút autom od Martina. Parkovanie pri penzióne je zdarma.'); ?>
    <div class="where">
      <div class="where__card" data-reveal>
        <i><?= icon('pin') ?></i>
        <address><b><?= e(cfg('address.street')) ?></b><?= e(cfg('address.zip')) ?> <?= e(cfg('address.city')) ?></address>
        <a class="btn btn--accent btn--block" href="https://www.google.com/maps/dir/?api=1&destination=<?= $q ?>" target="_blank" rel="noopener"><?= icon('car') ?>Navigovať k nám</a>
        <button class="btn btn--ghost-light btn--block" type="button" data-copy="<?= e(cfg('address.street') . ', ' . cfg('address.zip') . ' ' . cfg('address.city')) ?>">Kopírovať adresu</button>
      </div>
      <div class="map" data-reveal data-map="https://www.google.com/maps?q=<?= $q ?>&output=embed">
        <div class="map__placeholder">
          <?= icon('pin') ?>
          <p>Mapa sa načíta až po vašom súhlase, aby sme šetrili vaše súkromie.</p>
          <button class="btn btn--primary" type="button" data-map-load>Zobraziť mapu</button>
          <a class="btn btn--text" href="https://www.google.com/maps/search/?api=1&query=<?= $q ?>" target="_blank" rel="noopener">Otvoriť v Mapách Google <?= icon('arrow-up-right') ?></a>
        </div>
      </div>
    </div>

    <div class="billing" data-reveal>
      <h3>Fakturačné údaje</h3>
      <dl>
        <?php foreach ([['Obchodný názov', cfg('legal_name')], ['IČO', cfg('company.ico')], ['DIČ', cfg('company.dic')], ['IČ DPH', cfg('company.ic_dph')]] as [$label, $value]): ?>
        <div><dt><?= e($label) ?></dt><dd><button type="button" data-copy="<?= e($value) ?>" title="Kliknutím skopírujete"><?= e($value) ?></button></dd></div>
        <?php endforeach; ?>
      </dl>
    </div>
  </div>
</section>

<?php faq_block(data('faq')); ?>
