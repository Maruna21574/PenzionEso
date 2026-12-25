<?php
$meta = ['title' => 'Ochrana osobných údajov | Penzión Eso', 'description' => 'Ako Penzión Eso v Bystričke spracúva osobné údaje z rezervácií, objednávok a formulárov, ako dlho ich uchováva a aké máte práva.'];
$mail = '<a href="mailto:' . e(cfg('email')) . '">' . e(cfg('email')) . '</a>';
$tel = '<a href="tel:' . e(cfg('phone_intl')) . '">' . e(cfg('phone')) . '</a>';
$firm = e(cfg('legal_name')) . ', ' . e(cfg('address.street')) . ', ' . e(cfg('address.zip') . ' ' . cfg('address.city'));
page_hero('Právne informácie', 'Ochrana osobných údajov', 'Aké údaje spracúvame, prečo, ako dlho a aké máte práva.', 'budova', [['Ochrana osobných údajov', '/ochrana-osobnych-udajov/']]);
?>
<section class="section"><div class="container container--narrow prose">
  <p>Tieto informácie poskytujeme podľa nariadenia Európskeho parlamentu a Rady (EÚ) 2016/679 (GDPR) a zákona č. 18/2018 Z. z. o ochrane osobných údajov.</p>

  <h2>1. Prevádzkovateľ</h2>
  <p><?= $firm ?><br>IČO: <?= e(cfg('company.ico')) ?>, DIČ: <?= e(cfg('company.dic')) ?>, IČ DPH: <?= e(cfg('company.ic_dph')) ?><br>E-mail: <?= $mail ?>, telefón: <?= $tel ?>, mobil: <?= e(cfg('mobile')) ?></p>

  <h2>2. Aké údaje spracúvame, prečo a na akom základe</h2>
  <h3>Kontaktný formulár a otázky</h3>
  <p>Meno, e-mail, telefón (ak ho uvediete) a text správy. Účel: odpovedať vám. Právny základ: opatrenia pred uzavretím zmluvy na vašu žiadosť, inak náš oprávnený záujem odpovedať na doručenú správu.</p>
  <h3>Rezervácia ubytovania</h3>
  <p>Meno, e-mail, telefón, termín pobytu, typ izby, počet hostí, vybrané služby a poznámka. Účel: vybavenie rezervácie a poskytnutie ubytovania. Právny základ: plnenie zmluvy.</p>
  <h3>Evidencia ubytovaných hostí</h3>
  <p>Pri ubytovaní zapisujeme údaje, ktoré od nás vyžaduje zákon (predpisy o hlásení pobytu a o miestnej dani za ubytovanie), najmä meno, priezvisko, dátum narodenia, adresu, číslo dokladu a dĺžku pobytu. Právny základ: zákonná povinnosť.</p>
  <h3>Objednávky z cukrárne</h3>
  <p>Meno, e-mail, telefón, termín vyzdvihnutia, objednané zákusky a poznámka. Účel: príprava a odovzdanie objednávky. Právny základ: plnenie zmluvy.</p>
  <h3>Objednávky pizze po telefóne</h3>
  <p>Meno, telefónne číslo a adresa doručenia. Účel: doručenie objednávky. Právny základ: plnenie zmluvy.</p>
  <h3>Reakcie na pracovné ponuky</h3>
  <p>Údaje, ktoré nám sami pošlete (kontakt, skúsenosti a podobne). Účel: výber zamestnancov. Právny základ: opatrenia pred uzavretím zmluvy na vašu žiadosť.</p>
  <h3>Recenzie</h3>
  <p>Meno alebo prezývka, počet hviezdičiek, text a dátum odoslania. Po schválení zverejníme meno, hodnotenie a text na webe. Právny základ: váš súhlas, ktorý môžete kedykoľvek odvolať a recenziu odstránime.</p>
  <h3>Kamerový systém</h3>
  <p>Parkovisko je monitorované kamerami z dôvodu ochrany majetku a bezpečnosti. Právny základ: oprávnený záujem. Bližšie informácie o zázname vám poskytneme na požiadanie.</p>
  <h3>Účtovníctvo</h3>
  <p>Údaje na faktúrach a dokladoch spracúvame, lebo nám to ukladá zákon o účtovníctve a daňové predpisy.</p>
  <h3>Ochrana webu pred zneužitím</h3>
  <p>Pri odoslaní formulára uložíme skrátený odtlačok (hash) vašej IP adresy a čas odoslania, aby sme zabránili hromadnému zasielaniu správ. Server hostingu zároveň vedie bežné technické záznamy o návštevách. Právny základ: oprávnený záujem na bezpečnosti webu.</p>

  <h2>3. Ako dlho údaje uchovávame</h2>
  <ul>
    <li>správy a dopyty z formulárov: najviac 12 mesiacov,</li>
    <li>rezervácie a objednávky: do ich vybavenia a potom po dobu, počas ktorej možno uplatniť nároky,</li>
    <li>evidencia ubytovaných a účtovné doklady: po dobu určenú zákonom (účtovné doklady spravidla 10 rokov),</li>
    <li>žiadosti o zamestnanie: počas výberového konania, najviac 12 mesiacov,</li>
    <li>recenzie: kým sú zverejnené alebo do odvolania súhlasu,</li>
    <li>odtlačky IP adries z formulárov: krátkodobo, spravidla najviac niekoľko dní.</li>
  </ul>

  <h2>4. Komu údaje sprístupňujeme</h2>
  <p>Údaje nepredávame. Dostávajú sa k nim len tí, ktorých potrebujeme na prevádzku: poskytovateľ webhostingu a e-mailu, účtovník a orgány verejnej moci, ak to vyžaduje zákon (napríklad cudzinecká polícia alebo obec). Na stránke Kontakt je vložená mapa od spoločnosti Google Ireland Ltd., ktorá pri jej načítaní získa vašu IP adresu. Spoločnosť Google môže údaje prenášať aj mimo Európskej únie, podľa vlastných <a href="https://policies.google.com/privacy?hl=sk" target="_blank" rel="noopener">zásad ochrany súkromia</a>.</p>

  <h2>5. Musíte nám údaje poskytnúť?</h2>
  <p>Údaje vo formulároch označené ako povinné potrebujeme na vybavenie vašej požiadavky; bez nich ju nevieme spracovať. Pri ubytovaní ste povinní poskytnúť údaje, ktoré vyžaduje zákon. Automatizované rozhodovanie ani profilovanie nepoužívame.</p>

  <h2>6. Vaše práva</h2>
  <ul>
    <li>právo na prístup k údajom a na ich kópiu,</li>
    <li>právo na opravu nesprávnych údajov,</li>
    <li>právo na vymazanie a na obmedzenie spracúvania,</li>
    <li>právo na prenosnosť údajov,</li>
    <li>právo namietať proti spracúvaniu na základe oprávneného záujmu,</li>
    <li>právo kedykoľvek odvolať súhlas.</li>
  </ul>
  <p>Žiadosť nám pošlite na <?= $mail ?>. Odpovieme najneskôr do jedného mesiaca.</p>

  <h2>7. Sťažnosť na úrad</h2>
  <p>Ak si myslíte, že vaše údaje spracúvame v rozpore s predpismi, môžete podať návrh na začatie konania na Úrad na ochranu osobných údajov Slovenskej republiky, Galvaniho 7/B, 821 04 Bratislava, <a href="https://dataprotection.gov.sk" target="_blank" rel="noopener">dataprotection.gov.sk</a>.</p>

  <h2>8. Cookies</h2>
  <p>Podrobnosti sú na stránke <a href="/cookies/">Cookies</a>.</p>
  <p class="muted">Účinné od 24. 12. 2026.</p>
</div></section>
