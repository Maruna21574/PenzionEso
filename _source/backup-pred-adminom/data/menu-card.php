<?php
/**
 * Jedálny a nápojový lístok (prepis tlačeného lístka, ceny platné od 1. 7. 2025).
 * Položka: [množstvo, názov, cena, alergény]. Pizze sú v data/pizzas.php.
 */
return [
    'valid' => '1. 7. 2025',
    'groups' => [
        'jedlo' => ['Jedlá', [
            'polievky' => ['Polievky', [
                ['0,33 l', 'Polievka podľa dennej ponuky', 2.80, '1, 3, 4, 6, 7, 9, 10'],
                ['400/100 g', 'Držková polievka, 2 ks chleba', 4.50, '1, 3'],
                ['0,33 l', 'Cesnaková polievka s krutónmi a syrom', 3.50, '1, 3, 7, 9'],
                ['0,33 l', 'Domáca slepačia polievka s mäsom a rezancami', 3.50, '1, 3, 9'],
            ]],
            'slovenske' => ['Slovenské jedlá', [
                ['250 g', 'Zemiaková placka 3 ks', 4.00, '1, 3'],
                ['350/100 g', 'Turčianska pochúťka', 11.00, '1, 3'],
                ['350 g', 'Bryndzové halušky', 6.80, '1, 3, 7'],
                ['350 g', 'Zemiakové strapačky s kyslou kapustou', 6.80, '1, 3, 12'],
            ]],
            'hydina' => ['Jedlá z hydiny', [
                ['180/100 g', 'Gordon blue', 7.50, '1, 3, 7'],
                ['180/100 g', 'Kuracie soté s nivou', 7.20, '1, 3, 7'],
                ['210/100 g', 'Zapekané kuracie prsia s broskyňou', 6.50, '1, 7'],
                ['200/150 g', 'Husacia / kačacia pečeň na cibuľke', 8.50, ''],
                ['200/150 g', 'Kurací steak s nivovou omáčkou', 9.50, '1, 7'],
                ['180/100 g', 'Kurča Kung-Pao', 8.20, '1, 3, 5, 6'],
                ['220/100 g', 'Kuracie prsia na čínskej zelenine', 7.50, '6'],
            ]],
            'objednavka' => ['Jedlá na objednávku', [
                ['120/100 g', 'Mučkalica (bravčové stehno, čili papričky)', 7.50, ''],
                ['440/100 g', 'Francúzske špagety (bravčové stehno, kečup, syr)', 7.20, '1, 3, 7'],
                ['180/100 g', 'Zapekané bravčové medailónky (šunka, syr, kápia)', 7.50, '1, 3, 7'],
                ['300/200 g', 'Bravčová panenka na dubákovej omáčke', 12.50, '1, 7'],
                ['150/100 g', 'Vyprážaný kurací rezeň', 5.50, '1, 3, 7'],
                ['150/100 g', 'Vyprážaný bravčový rezeň', 5.50, '1, 3, 7'],
            ]],
            'bezmasite' => ['Bezmäsité jedlá a ryby', [
                ['130 g', 'Vyprážaný syr', 6.80, '1, 3, 7'],
                ['150 g', 'Pastiersky syr', 7.50, '1, 3, 7'],
                ['150 g', 'Syrový špíz', 6.80, '1, 3, 7'],
                ['250 g', 'Pstruh na masle (nadváha 10 g / 0,40 €)', 9.50, '1, 4'],
                ['150/300 g', 'Grilovaný filet zo pstruha s restovanou zeleninou na cesnaku a masle', 11.50, '7, 9'],
                ['200 g', 'Grilovaný losos na zelených fazuľkách', 12.00, '1, 4'],
            ]],
            'deti' => ['Pre deti', [
                ['250 g', 'Pizzové koláčiky', 5.80, ''],
                ['200 g', 'Klasické špagety pomodoro', 5.50, ''],
                ['120/80 g', 'Kuracie soté s kukuričkou', 5.80, ''],
            ]],
            'salaty' => ['Šaláty', [
                ['350/100 g', 'Caesar šalát (čerstvá zelenina, krutóny, kuracie mäso, dresing)', 8.50, '1, 3, 7'],
                ['350 g', 'Grécky šalát (olivy, feta syr, marinovaná cibuľka, pečivo)', 7.90, '1, 3, 7'],
                ['1 porcia', 'Šalát zo samoobslužného baru, voľný výber', 5.50, ''],
                ['1/2 porcie', 'Šalát zo samoobslužného baru, voľný výber', 3.80, ''],
            ]],
            'prilohy' => ['Prílohy', [
                ['200 g', 'Dusená ryža', 2.20, ''],
                ['200 g', 'Varené zemiaky', 2.50, ''],
                ['200 g', 'Tlačené zemiaky s maslom', 2.80, ''],
                ['200 g', 'Opekané zemiaky', 2.80, ''],
                ['200 g', 'Americké zemiaky', 2.50, ''],
                ['150 g', 'Hranolky', 2.50, ''],
                ['200 g', 'Grilovaná zelenina', 4.80, ''],
                ['50 g', 'Tatárska omáčka', 1.20, '3, 7'],
                ['50 g', 'Kečup', 1.20, ''],
                ['50 g', 'Dresing (bylinkový, cesnakový, jogurtový)', 1.20, '3, 5, 7, 9, 10'],
                ['200 ml', 'Mlieko', 1.50, '7'],
                ['40 g', 'Chlieb', 0.30, '1, 3, 7'],
                ['160 g / 4 ks', 'Kysnutá knedľa', 2.50, '1, 3, 7'],
                ['40 g / 1 ks', 'Hrianka', 0.50, '1, 3, 7'],
            ]],
        ]],
        'pizza' => ['Pizza', [
            'navyse' => ['Prísady navyše na pizzu', [
                ['250 g', 'Cesto na pizzu', 4.80, ''],
                ['50 g', 'Kuracie prsia', 2.50, ''],
                ['30 – 50 g', 'Bravčové stehno, bravčová šunka, hydinová šunka, šunková saláma, údená klobása, tuniak, sardinky, syr eidam, niva, balkánsky syr, šampiňóny, kukurica, zelenina, olivy, ananás, feferóny, cibuľa, kápia, cesnak, varené vajce', 2.50, '3, 4, 7'],
                ['50 g', 'Sardely, morské živočíchy, hríby', 3.00, '2, 4, 14'],
            ]],
        ]],
        'napoje' => ['Nápoje', [
            'teple' => ['Teplé nápoje', [
                ['7 g', 'Espresso', 2.00, ''], ['7 g', 'Espresso piccolo', 1.50, ''], ['7 g', 'Zalievaná káva', 2.00, ''], ['7 g', 'Cappuccino', 3.50, ''],
                ['7 g', 'Viedenská káva', 4.50, ''], ['6 g', 'Café latte', 3.50, ''], ['1 ks', 'Čaj z ponuky', 2.00, ''], ['25 g', 'Šľahačka', 1.50, ''],
                ['5 g', 'Cukor HB', 0.20, ''], ['5 g', 'Cukor trstinový HB', 0.20, ''], ['10 g', 'Smotana do kávy', 0.30, ''], ['20 g', 'Med', 0.40, ''], ['15 g', 'Citrón', 0.30, ''],
            ]],
            'nealko' => ['Nealko', [
                ['0,33 l', 'Coca-Cola', 2.80, ''], ['0,33 l', 'Coca-Cola Zero', 2.80, ''], ['0,33 l', 'Sprite', 2.80, ''], ['0,33 l', 'Fanta', 2.80, ''],
                ['0,25 l', 'Kinley tonic (podľa ponuky)', 2.50, ''], ['0,25 l', 'Cappy džús (podľa ponuky)', 2.50, ''], ['0,25 l', 'Nestea ľadový čaj (podľa ponuky)', 2.50, ''],
                ['0,33 l', 'Römerquelle (podľa ponuky)', 2.80, ''], ['0,25 l', 'Vinea (biela, červená)', 2.80, ''], ['0,1 l', 'Kofola originál čapovaná', 0.40, ''],
                ['0,1 l', 'Minerálka Budiš', 0.40, ''], ['0,1 l', 'Citronáda s mätou', 0.70, ''], ['0,1 l', 'Čistá pitná voda', 0.20, ''],
            ]],
            'pivo' => ['Pivo', [
                ['0,5 l', 'Zlatý Bažant 73, čapované', 2.50, ''], ['0,3 l', 'Zlatý Bažant 73, čapované', 1.80, ''],
                ['0,5 l', 'Radler čapovaný', 2.50, ''], ['0,3 l', 'Radler čapovaný', 1.80, ''],
                ['0,5 l', 'Zlatý Bažant 73, fľaškové', 2.50, ''], ['0,5 l', 'Zlatý Bažant fľaškové (10°, 10° tmavé)', 2.50, ''],
                ['0,5 l', 'Zlatý Bažant fľaškové (12°, nealko, nealko radler, radler)', 2.50, ''],
                ['0,5 l', 'Plzeň 12°', 3.00, ''], ['0,5 l', 'Radegast 12°', 3.00, ''], ['0,4 l', 'Heineken', 3.00, ''],
            ]],
            'vino' => ['Víno a sekt', [
                ['0,75 l', 'Pezinok VITIS, podľa ponuky (južnoslovenská oblasť)', 7.00, ''], ['0,1 l', 'Rozlievané víno, podľa ponuky', 1.40, ''],
                ['0,75 l', 'Masaryk, podľa ponuky (malokarpatská oblasť)', 10.00, ''],
                ['0,75 l', 'Hubert Club, podľa ponuky', 12.00, ''], ['0,75 l', 'Prosecco', 12.00, ''],
            ]],
            'alko' => ['Destiláty', [
                ['0,04 l', 'Borovička slovenská', 2.50, ''], ['0,04 l', 'Borovička spišská', 3.50, ''], ['0,04 l', 'Slivovica bošácka 52 %', 4.00, ''], ['0,04 l', 'Hruškovica', 3.50, ''],
                ['0,04 l', 'Vodka jemná 40 %', 2.50, ''], ['0,04 l', 'Tuzemský um', 2.50, ''], ['0,04 l', 'Fernet Stock', 2.80, ''], ['0,04 l', 'Fernet Stock Citrus', 2.80, ''],
                ['0,04 l', 'Demänovka likér (sladká, horká)', 2.80, ''], ['0,04 l', 'Becherovka', 2.80, ''], ['0,04 l', 'Jägermeister', 4.20, ''], ['0,04 l', 'Tatranský čaj 52 %', 4.20, ''],
                ['0,04 l', 'Karpatské brandy', 3.50, ''], ['0,04 l', 'KBŠ', 4.50, ''], ['0,04 l', 'Ballantine’s', 4.00, ''],
            ]],
            'miesane' => ['Miešané nápoje', [
                ['0,3 l', 'Cuba Libre', 7.50, ''], ['0,3 l', 'Gin tonik', 7.00, ''], ['0,3 l', 'Aperol', 7.00, ''],
            ]],
        ]],
    ],
    // alergény pizze podľa lístka (predvolene 1, 3, 7)
    'pizza_allergens' => ['Frutti di Mare' => '1, 2, 3, 7, 14', 'Sardelová' => '1, 3, 4, 7', 'Sicílska' => '1, 3, 4, 7', 'Tuniaková' => '1, 3, 4, 7'],
    'notes' => [
        'Váha mäsa, hydiny a rýb je uvedená v surovom stave, pri ostatných výrobkoch ide o čistú hmotnosť.',
        'Pri objednávke polovičnej porcie jedla účtujeme 70 %.',
        'Zákusky z našej výroby podľa dennej ponuky.',
        'Platbu stravovacími lístkami, prosím, nahláste pred účtovaním.',
    ],
    'allergens' => [
        1 => 'Obilniny s lepkom', 2 => 'Kôrovce', 3 => 'Vajcia', 4 => 'Ryby', 5 => 'Arašidy', 6 => 'Sójové bôby', 7 => 'Mlieko (vrátane laktózy)',
        8 => 'Orechy', 9 => 'Zeler', 10 => 'Horčica', 11 => 'Sezamové semená', 12 => 'Oxid siričitý a siričitany', 13 => 'Vlčí bôb', 14 => 'Mäkkýše',
    ],
];
