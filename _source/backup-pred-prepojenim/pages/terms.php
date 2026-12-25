<?php
$meta = ['title' => 'Obchodné podmienky a storno podmienky | Penzión Eso', 'description' => 'Obchodné podmienky Penziónu Eso: rezervácia ubytovania, ceny, storno, rozvoz pizze, objednávky z cukrárne, reklamácie a riešenie sporov.'];
$mail = '<a href="mailto:' . e(cfg('email')) . '">' . e(cfg('email')) . '</a>';
$tel = '<a href="tel:' . e(cfg('phone_intl')) . '">' . e(cfg('phone')) . '</a>';
$firm = e(cfg('legal_name')) . ', ' . e(cfg('address.street')) . ', ' . e(cfg('address.zip') . ' ' . cfg('address.city'));
$d = data('rooms');
page_hero('Právne informácie', 'Obchodné podmienky', 'Ubytovanie, objednávky, storno a reklamácie.', 'budova', [['Obchodné podmienky', '/obchodne-podmienky/']]);
?>
<section class="section"><div class="container container--narrow prose">
  <h2>1. Predávajúci a poskytovateľ služieb</h2>
  <p><?= $firm ?><br>IČO: <?= e(cfg('company.ico')) ?>, DIČ: <?= e(cfg('company.dic')) ?>, IČ DPH: <?= e(cfg('company.ic_dph')) ?><br>E-mail: <?= $mail ?>, telefón: <?= $tel ?>, mobil: <?= e(cfg('mobile')) ?></p>
  <p>Tieto podmienky platia pre ubytovanie, stravovacie služby, rozvoz pizze a objednávky z cukrárne. Vzťahy so spotrebiteľom sa riadia Občianskym zákonníkom a zákonom č. 108/2024 Z. z. o ochrane spotrebiteľa.</p>

  <h2>2. Rezervácia ubytovania</h2>
  <p>O ubytovanie môžete požiadať cez <a href="/rezervacia/">formulár na webe</a>, telefonicky alebo e-mailom. Odoslaný formulár je žiadosťou o rezerváciu; rezervácia je záväzná až po jej potvrdení penziónom. Cena z kalkulačky na webe je orientačná.</p>

  <h2>3. Príchod a odchod</h2>
  <p>Ubytovať sa môžete od <?= e(cfg('check_in')) ?> a izbu je potrebné uvoľniť do <?= e(cfg('check_out')) ?>. Skorší príchod alebo neskorší odchod je možný po dohode a podľa dostupnosti. Pri ubytovaní predložte doklad totožnosti.</p>

  <h2>4. Ceny a platba</h2>
  <p>Ceny sú v eurách za izbu a noc vrátane DPH. V cene sú raňajky, Wi-Fi a parkovanie. Miestna daň za ubytovanie sa účtuje podľa platného nariadenia obce, ak nie je zahrnutá v potvrdenej cene. Spôsob platby si dohodnete pri rezervácii. Aktuálny cenník je na stránke <a href="/ubytovanie/#cennik">Ubytovanie</a>.</p>
  <ul>
    <?php foreach ($d['extras'] as [$name, $price]): ?><li><?= e($name) ?>: <?= e($price) ?></li><?php endforeach; ?>
  </ul>

  <h2>5. Storno podmienky ubytovania</h2>
  <p><?= e($d['cancellation']) ?></p>
  <p>Zrušenie alebo zmenu nahláste e-mailom na <?= $mail ?> alebo telefonicky na <?= $tel ?>.</p>

  <h2>6. Pravidlá pobytu</h2>
  <p>Hosť dodržiava domáci poriadok a nočný kľud, používa zariadenie šetrne a zodpovedá za škodu, ktorú spôsobí. Za deti zodpovedá ich sprievod. Pri hrubom porušení poriadku môžeme pobyt ukončiť.</p>

  <h2>7. Rozvoz pizze</h2>
  <p>Pizzu objednáte telefonicky na <?= $tel ?>. Rozvoz v rámci Martina je zadarmo. Cenu a predpokladaný čas doručenia vám potvrdíme pri objednávke. Platbu stravovacími lístkami nahláste vopred.</p>

  <h2>8. Objednávky z cukrárne</h2>
  <p>Zákusky a torty objednávajte aspoň 2 dni vopred, väčšie množstvá skôr. Objednávka je záväzná po našom potvrdení. Zmenu alebo zrušenie nahláste čo najskôr telefonicky.</p>

  <h2>9. Odstúpenie od zmluvy</h2>
  <p>Pri ubytovaní a stravovaní na dohodnutý termín, pri tovare, ktorý rýchlo podlieha skaze, a pri tovare vyrobenom podľa želania zákazníka spotrebiteľ podľa zákona č. 108/2024 Z. z. nemá právo odstúpiť od zmluvy bez udania dôvodu. Storno ubytovania sa riadi bodom 5.</p>

  <h2>10. Reklamácie</h2>
  <p>Výhrady k ubytovaniu, jedlu alebo objednávke nám povedzte čo najskôr, ideálne priamo na mieste alebo pri prevzatí, aby sme ich mohli hneď napraviť. Reklamáciu môžete poslať aj na <?= $mail ?>. Prijatie reklamácie vám potvrdíme a vybavíme ju bez zbytočného odkladu, najneskôr do 30 dní.</p>

  <h2>11. Alternatívne riešenie sporov</h2>
  <p>Ak nie ste spokojní so spôsobom vybavenia reklamácie, požiadajte nás o nápravu na <?= $mail ?>. Ak žiadosť zamietneme alebo do 30 dní neodpovieme, môžete podať návrh na alternatívne riešenie spotrebiteľského sporu podľa zákona č. 391/2015 Z. z. Príslušná je najmä Slovenská obchodná inšpekcia, Ústredný inšpektorát, Bajkalská 21/A, P. O. Box 29, 827 99 Bratislava 27, <a href="mailto:ars@soi.sk">ars@soi.sk</a>, <a href="https://www.soi.sk" target="_blank" rel="noopener">www.soi.sk</a>, alebo iný subjekt zo zoznamu Ministerstva hospodárstva SR.</p>

  <h2>12. Orgán dozoru</h2>
  <p>Inšpektorát Slovenskej obchodnej inšpekcie so sídlom v Žiline pre Žilinský kraj, Predmestská 71, 011 79 Žilina.</p>

  <h2>13. Osobné údaje</h2>
  <p>Ako spracúvame osobné údaje, opisuje stránka <a href="/ochrana-osobnych-udajov/">Ochrana osobných údajov</a>.</p>
  <p class="muted">Účinné od 24. 12. 2026.</p>
</div></section>
