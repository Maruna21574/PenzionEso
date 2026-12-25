<?php
$meta = ['title' => 'Obchodné podmienky a storno podmienky | Penzión Eso', 'description' => 'Rezervačné, platobné a storno podmienky penziónu Eso v Bystričke.'];
$d = data('rooms');
page_hero('Právne informácie', 'Obchodné podmienky', 'Rezervácia, platba a zrušenie pobytu v penzióne Eso.', 'budova', [['Obchodné podmienky', '/obchodne-podmienky/']]);
?>
<section class="section"><div class="container container--narrow prose">
  <h2>Rezervácia</h2>
  <p>Rezerváciu môžete vykonať cez <a href="/rezervacia/">formulár na webe</a>, telefonicky na <a href="tel:<?= e(cfg('phone_intl')) ?>"><?= e(cfg('phone')) ?></a> alebo e-mailom. Rezervácia je záväzná po jej potvrdení penziónom.</p>
  <h2>Príchod a odchod</h2>
  <p>Ubytovanie je možné od <?= e(cfg('check_in')) ?>, izbu opúšťajú hostia do <?= e(cfg('check_out')) ?>. Neskorší odchod alebo skorší príchod je možný po dohode, podľa dostupnosti.</p>
  <h2>Ceny</h2>
  <p>Ceny sú uvedené v eurách za izbu a noc, vrátane DPH. V cene ubytovania sú raňajky, Wi-Fi a parkovanie. Aktuálny cenník nájdete na stránke <a href="/ubytovanie/#cennik">Ubytovanie</a>.</p>
  <h2>Storno podmienky</h2>
  <p><?= e($d['cancellation']) ?></p>
  <h2>Pravidlá pobytu</h2>
  <p>Hostia sú povinní dodržiavať domáci poriadok penziónu a nočný kľud. Za škody spôsobené na zariadení penziónu hosť zodpovedá.</p>
  <h2>Reklamácie</h2>
  <p>Prípadné výhrady nám prosím oznámte čo najskôr, ideálne priamo počas pobytu, aby sme ich mohli vyriešiť ihneď. Kontakt: <a href="mailto:<?= e(cfg('email')) ?>"><?= e(cfg('email')) ?></a>.</p>
  <h2>Údaje o predávajúcom</h2>
  <p><?= e(cfg('legal_name')) ?>, <?= e(cfg('address.street')) ?>, <?= e(cfg('address.zip')) ?> <?= e(cfg('address.city')) ?>, IČO: <?= e(cfg('company.ico')) ?>, DIČ: <?= e(cfg('company.dic')) ?>, IČ DPH: <?= e(cfg('company.ic_dph')) ?>.</p>
</div></section>
