<?php
if (!function_exists('rooms_answer')) {
    function rooms_answer(): string
    {
        $parts = [];
        foreach (rooms_pricelist() as [$name, $price]) $parts[] = e($name) . ' ' . e(money($price));
        $extras = [];
        foreach (data('rooms')['extras'] as [$name, $price]) if (str_contains($name, 'Prístelok') || str_contains($name, 'postieľka')) $extras[] = e($name) . ': ' . e($price);
        return 'Ceny za noc: ' . implode(', ', $parts) . '. ' . implode(', ', $extras) . '.';
    }
}
return [
    ['Aké typy izieb ponúkate a aké sú ich ceny?', rooms_answer()],
    ['Je u vás možná online rezervácia?',
     'Áno. Stačí vyplniť <a href="/rezervacia/">rezervačný formulár</a>, vybrať termín a typ izby. Vašu rezerváciu vám potvrdíme e-mailom alebo telefonicky.'],
    ['Máte parkovanie pre hostí?',
     'Áno, parkovanie priamo pri penzióne je pre hostí zdarma. Parkovisko je monitorované kamerovým systémom a chránené uzamykateľnou bránou.'],
    ['Je v izbách Wi-Fi?',
     'Áno, všetky izby sú vybavené rýchlym Wi-Fi pripojením, ktoré je pre hostí zdarma.'],
    ['Sú raňajky v cene ubytovania?',
     'Áno, raňajky podávame každý deň (' . breakfast_text() . ') v našej reštaurácii. Máte na výber teplé aj studené jedlá vrátane vegetariánskych možností, formou švédskych stolov.'],
    ['Robíte rozvoz pizze?',
     'Áno, pizzu vám privezieme <strong>zadarmo v rámci Martina</strong>. Objednávky prijímame telefonicky na čísle <a href="tel:+421434135154">043/413 51 54</a>.'],
    ['Pripravujete torty na oslavy a svadby?',
     'Áno. Torty, zákusky a koláče pripravujeme na objednávku – na oslavy, svadby, krstiny aj na posedenie s rodinou. Objednávajte aspoň 2 – 3 dni vopred, pri veľkých zákazkách s väčším predstihom.'],
    ['Kde presne sa nachádzate?',
     'Sme v obci Bystrička (okres Martin), na adrese Bystrička 235, 038 04 Bystrička – pod pohorím Malá Fatra, len niekoľko minút autom od Martina.'],
];
