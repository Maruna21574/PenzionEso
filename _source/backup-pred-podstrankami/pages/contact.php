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
?>
<section class="section">
  <div class="container contact-grid">
    <div class="contact-info" data-reveal>
      <h2>Spojte sa s nami</h2>
      <div class="info-cards">
        <a class="info-card info-card--link" href="tel:<?= e(cfg('phone_intl')) ?>"><?= icon('phone') ?><div><b>Telefón</b><span><?= e(cfg('phone')) ?></span></div></a>
        <a class="info-card info-card--link" href="tel:<?= e(cfg('mobile_intl')) ?>"><?= icon('phone') ?><div><b>Mobil</b><span><?= e(cfg('mobile')) ?></span></div></a>
        <a class="info-card info-card--link" href="mailto:<?= e(cfg('email')) ?>"><?= icon('mail') ?><div><b>E-mail</b><span><?= e(cfg('email')) ?></span></div></a>
        <div class="info-card"><?= icon('pin') ?><div><b>Adresa</b><span><?= e(cfg('address.street')) ?><br><?= e(cfg('address.zip')) ?> <?= e(cfg('address.city')) ?></span></div></div>
        <a class="info-card info-card--link" href="<?= e(cfg('social.facebook')) ?>" target="_blank" rel="noopener"><?= icon('facebook') ?><div><b>Facebook</b><span>penzion.a.pizzeria.eso</span></div></a>
      </div>

      <h3>Otváracie hodiny</h3>
      <div class="hours-pair">
        <div><h4>Recepcia penziónu</h4><?= hours_html('reception') ?></div>
        <div><h4>Reštaurácia a pizzeria <?= open_badge('restaurant') ?></h4><?= hours_html('restaurant') ?></div>
      </div>
      <p class="muted">Penzión môžete kontaktovať telefonicky každý deň, aj počas víkendov.</p>

      <h3>Fakturačné údaje</h3>
      <dl class="company">
        <dt>Obchodný názov</dt><dd><?= e(cfg('legal_name')) ?></dd>
        <dt>IČO</dt><dd><?= e(cfg('company.ico')) ?></dd>
        <dt>DIČ</dt><dd><?= e(cfg('company.dic')) ?></dd>
        <dt>IČ DPH</dt><dd><?= e(cfg('company.ic_dph')) ?></dd>
      </dl>
    </div>
    <div data-reveal><?php contact_form('kontakt', 'Napíšte nám', 'Máte otázku k ubytovaniu, pizzerii alebo cukrárni? Odpovieme čo najskôr.'); ?></div>
  </div>
</section>

<section class="section section--sand" id="mapa">
  <div class="container">
    <?php section_head('Kde nás nájdete', 'Bystrička 235, <em>pod Malou Fatrou</em>', 'Sme len niekoľko minút autom od Martina. Parkovanie pri penzióne je zdarma.'); ?>
    <div class="map" data-reveal data-map="https://www.google.com/maps?q=<?= $q ?>&output=embed">
      <div class="map__placeholder">
        <?= icon('pin') ?>
        <p>Mapa sa načíta až po vašom súhlase, aby sme šetrili vaše súkromie.</p>
        <button class="btn btn--primary" type="button" data-map-load>Zobraziť mapu</button>
        <a class="btn btn--text" href="https://www.google.com/maps/search/?api=1&query=<?= $q ?>" target="_blank" rel="noopener">Otvoriť v Mapách Google <?= icon('arrow-up-right') ?></a>
      </div>
    </div>
    <p class="center mt"><a class="btn btn--primary" href="https://www.google.com/maps/dir/?api=1&destination=<?= $q ?>" target="_blank" rel="noopener"><?= icon('car') ?>Navigovať k nám</a></p>
  </div>
</section>

<?php faq_block(data('faq')); ?>
