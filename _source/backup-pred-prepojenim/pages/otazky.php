<?php
$meta = ['title' => 'Časté otázky o ubytovaní a rozvoze | Penzión Eso', 'description' => 'Odpovede na časté otázky: ceny izieb, rezervácia, raňajky, parkovanie, storno, rozvoz pizze po Martine a objednávky tort.'];
$more = [
    ['O koľkej je príchod a odchod?', 'Ubytovať sa môžete od ' . e(cfg('check_in')) . ', izbu uvoľnite do ' . e(cfg('check_out')) . '. Iný čas je možný po dohode.'],
    ['Aké sú storno podmienky?', e(data('rooms')['cancellation'])],
    ['Kedy je otvorená reštaurácia?', e(hours_line('restaurant')) . (closed_days('restaurant') ? '. Zatvorené: ' . e(closed_days('restaurant')) : '') . '.'],
    ['Máte denné menu?', 'Áno, aktuálne <a href="/menu/#denne-menu">denné menu</a> aj celý <a href="/menu/#jedalny-listok">jedálny lístok</a> nájdete na webe.'],
];
$all = array_merge(data('faq'), $more);
$schema[] = schema_faq($all);
$schema[] = schema_breadcrumbs([['Domov', '/'], ['Časté otázky', '/caste-otazky/']]);
page_hero('Pomoc', 'Časté <em>otázky</em>', 'Ubytovanie, jedlo, rozvoz aj objednávky na jednom mieste.', 'budova', [['Časté otázky', '']]);
faq_block($all, 'Na čo sa pýtate najčastejšie');
related_links('caste-otazky');
?>
