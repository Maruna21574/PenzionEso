<?php
$meta = ['title' => 'Cookies | Penzión Eso', 'description' => 'Aké cookies používa web Penziónu Eso, čo pri návšteve ukladajú Mapy Google a ako si cookies môžete v prehliadači spravovať či zmazať.'];
$mail = '<a href="mailto:' . e(cfg('email')) . '">' . e(cfg('email')) . '</a>';
$tel = '<a href="tel:' . e(cfg('phone_intl')) . '">' . e(cfg('phone')) . '</a>';
$firm = e(cfg('legal_name')) . ', ' . e(cfg('address.street')) . ', ' . e(cfg('address.zip') . ' ' . cfg('address.city'));
page_hero('Právne informácie', 'Cookies', 'Čo sa ukladá do vášho zariadenia pri návšteve nášho webu.', 'budova', [['Cookies', '/cookies/']]);
?>
<section class="section"><div class="container container--narrow prose">
  <h2>Čo sú cookies</h2>
  <p>Cookies sú malé textové súbory, ktoré webová stránka ukladá do vášho prehliadača. Umožňujú napríklad udržať prihlásenie alebo zapamätať si nastavenia.</p>

  <h2>Naše cookies</h2>
  <p>Bežným návštevníkom náš web <strong>neukladá žiadne vlastné cookies</strong>. Nepoužívame analytické, reklamné ani sledovacie nástroje a písma načítavame z vlastného servera.</p>
  <p>Jedinou výnimkou je administrácia webu určená pre prevádzkovateľa:</p>
  <ul>
    <li><strong>PHPSESSID</strong> – nevyhnutná cookie, ktorá udržiava prihlásenie správcu. Platí do zatvorenia prehliadača.</li>
  </ul>

  <h2>Cookies tretích strán: Mapy Google</h2>
  <p>Na stránke <a href="/kontakt/#mapa">Kontakt</a> je vložená mapa Google, ktorá sa načíta hneď po otvorení stránky. Spoločnosť Google Ireland Ltd. pri tom získa vašu IP adresu a údaje o prehliadači a môže do vášho zariadenia ukladať vlastné cookies (napríklad NID alebo CONSENT). Ich obsah a dobu platnosti určuje Google, nie my. Viac v <a href="https://policies.google.com/technologies/cookies?hl=sk" target="_blank" rel="noopener">zásadách Google o cookies</a>.</p>
  <p>Ak o to nestojíte, zablokujte si v prehliadači cookies tretích strán alebo stránku Kontakt neotvárajte; adresu a telefón nájdete aj v päte každej stránky.</p>

  <h2>Odkazy na iné služby</h2>
  <p>Odkazy na Facebook a navigáciu Google vás presmerujú mimo nášho webu až po kliknutí. Od tej chvíle platia pravidlá danej služby.</p>

  <h2>Ako cookies spravovať</h2>
  <p>Cookies môžete kedykoľvek vymazať alebo blokovať v nastaveniach prehliadača:</p>
  <ul>
    <li><a href="https://support.google.com/chrome/answer/95647?hl=sk" target="_blank" rel="noopener">Google Chrome</a></li>
    <li><a href="https://support.mozilla.org/sk/kb/vymazanie-cookies" target="_blank" rel="noopener">Mozilla Firefox</a></li>
    <li><a href="https://support.apple.com/sk-sk/guide/safari/sfri11471/mac" target="_blank" rel="noopener">Safari</a></li>
    <li><a href="https://support.microsoft.com/sk-sk/microsoft-edge" target="_blank" rel="noopener">Microsoft Edge</a></li>
  </ul>

  <h2>Kontakt</h2>
  <p>Otázky nám pošlite na <?= $mail ?>. O spracúvaní údajov sa viac dočítate na stránke <a href="/ochrana-osobnych-udajov/">Ochrana osobných údajov</a>.</p>
  <p class="muted">Účinné od 24. 12. 2026.</p>
</div></section>
