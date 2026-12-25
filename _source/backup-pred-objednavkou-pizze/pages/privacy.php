<?php
$meta = ['title' => 'Ochrana osobných údajov | Penzión Eso', 'description' => 'Informácie o spracúvaní osobných údajov na webe penzioneso.sk.', 'noindex' => false];
page_hero('Právne informácie', 'Ochrana osobných údajov', 'Ako spracúvame údaje, ktoré nám pošlete cez formuláre na tomto webe.', 'budova', [['Ochrana osobných údajov', '/ochrana-osobnych-udajov/']]);
?>
<section class="section"><div class="container container--narrow prose">
  <h2>1. Prevádzkovateľ</h2>
  <p><?= e(cfg('legal_name')) ?>, <?= e(cfg('address.street')) ?>, <?= e(cfg('address.zip')) ?> <?= e(cfg('address.city')) ?>, IČO: <?= e(cfg('company.ico')) ?>, e-mail: <a href="mailto:<?= e(cfg('email')) ?>"><?= e(cfg('email')) ?></a>, telefón: <?= e(cfg('phone')) ?>.</p>
  <h2>2. Aké údaje spracúvame a prečo</h2>
  <ul>
    <li><strong>Kontaktný formulár a dopyty</strong> – meno, e-mail, telefón a text správy. Účel: odpoveď na vašu otázku. Právny základ: súhlas, resp. opatrenia pred uzavretím zmluvy.</li>
    <li><strong>Rezervácia ubytovania</strong> – meno, kontakt, termín, počet hostí, poznámky. Účel: vybavenie rezervácie a plnenie zmluvy. Právny základ: plnenie zmluvy, zákonné povinnosti (evidencia hostí a účtovníctvo).</li>
    <li><strong>Pracovné ponuky</strong> – údaje, ktoré uvediete v správe. Účel: výber zamestnancov. Právny základ: súhlas.</li>
  </ul>
  <h2>3. Doba uchovávania</h2>
  <p>Údaje z dopytov uchovávame najviac po dobu nevyhnutnú na vybavenie dopytu a následne najviac 12 mesiacov. Údaje súvisiace s ubytovaním a účtovníctvom uchovávame po dobu určenú zákonom.</p>
  <h2>4. Príjemcovia</h2>
  <p>Údaje nepredávame. Sprístupniť ich môžeme len poskytovateľom hostingu a e-mailových služieb, ktorí pre nás zabezpečujú prevádzku webu, alebo orgánom verejnej moci, ak to vyžaduje zákon.</p>
  <h2>5. Cookies a analytika</h2>
  <p>Web nepoužíva marketingové ani analytické cookies. Písma sú hostované priamo na našom serveri. Na stránke Kontakt je vložená mapa Google. Pri jej zobrazení sa nadviaže spojenie so službou Google, ktorá získa vašu IP adresu a môže ukladať vlastné cookies.</p>
  <h2>6. Vaše práva</h2>
  <p>Máte právo na prístup k údajom, ich opravu, vymazanie, obmedzenie spracúvania, prenosnosť, právo namietať a právo kedykoľvek odvolať súhlas. Žiadosť nám môžete poslať na <a href="mailto:<?= e(cfg('email')) ?>"><?= e(cfg('email')) ?></a>. Máte tiež právo podať sťažnosť Úradu na ochranu osobných údajov SR (<a href="https://dataprotection.gov.sk" target="_blank" rel="noopener">dataprotection.gov.sk</a>).</p>
  <p class="muted">Posledná aktualizácia: <?= date('d.m.Y') ?></p>
</div></section>
