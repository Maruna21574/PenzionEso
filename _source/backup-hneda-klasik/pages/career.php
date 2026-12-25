<?php
$meta = [
    'title'       => 'Kariéra – pracovné ponuky Penzión Eso, Bystrička',
    'description' => 'Pracujte v penzióne Eso v Bystričke pri Martine. Aktuálne hľadáme pomocného kuchára – rodinná atmosféra, zamestnanecké zľavy a férové ohodnotenie.',
];
$schema[] = schema_breadcrumbs([['Domov', '/'], ['Kariéra', '/kariera/']]);
page_hero('Kariéra', 'Staňte sa súčasťou <em>nášho tímu</em>', 'Hľadáte prácu v príjemnom prostredí s priateľskou atmosférou? Penzión Eso neustále hľadá šikovných a nadšených ľudí.', 'jedlo-kuracie', [['Kariéra', '/kariera/']]);
?>
<section class="section">
  <div class="container reserve">
    <div class="reserve__form">
      <?php section_head('Voľné pozície', 'Aktuálna <em>ponuka</em>', '', 'left'); ?>
      <article class="job" data-reveal>
        <header><h3>Pomocný kuchár</h3><span class="tag">Plný úväzok</span></header>
        <dl class="job__facts">
          <div><dt><?= icon('pin') ?>Miesto</dt><dd>Bystrička, okres Martin</dd></div>
          <div><dt><?= icon('clock') ?>Nástup</dt><dd>Ihneď</dd></div>
          <div><dt><?= icon('briefcase') ?>Úväzok</dt><dd>Plný</dd></div>
          <div><dt><?= icon('check') ?>Mzda (brutto)</dt><dd>1 000 € / mesiac</dd></div>
        </dl>
        <h4>Čo ponúkame</h4>
        <ul class="tick-list">
          <li><?= icon('check') ?>Príjemné a moderné pracovné prostredie</li>
          <li><?= icon('check') ?>Rodinnú a priateľskú atmosféru</li>
          <li><?= icon('check') ?>Zamestnanecké zľavy na ubytovanie a stravu</li>
          <li><?= icon('check') ?>Férové finančné ohodnotenie a flexibilné pracovné podmienky</li>
        </ul>
      </article>
      <p class="muted mt">Ak máte radi prácu s ľuďmi, záleží vám na kvalite služieb a chcete pracovať v krásnom prostredí Bystričky, ste na správnom mieste. Môžete nám napísať aj bez konkrétnej pozície.</p>
    </div>
    <div class="reserve__side"><?php contact_form('kariera', 'Mám záujem o prácu', 'Napíšte nám pár slov o sebe a priložte odkaz na životopis, alebo ho pošlite na ' . cfg('email') . '.'); ?></div>
  </div>
</section>
