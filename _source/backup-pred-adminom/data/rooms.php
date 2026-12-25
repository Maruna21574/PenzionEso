<?php
/** Izby a cenník. Ceny sú za izbu a noc (EUR). */
return [
    'rooms' => [
        'standard' => [
            'slug'    => 'izba-standard',
            'name'    => 'Izba Standard',
            'short'   => 'Útulná, praktická a výhodná – ideálna na prespanie aj dlhší pobyt.',
            'from'    => 35,
            'image'   => 'izba-2',
            'gallery' => ['izba-2', 'izba-3', 'izba-4', 'izba-5', 'izba-1'],
            'beds'    => 'Jedno- alebo dvojlôžková',
            'guests'  => '1 – 3 osoby',
            'lead'    => 'Svetlá izba s pohodlnými posteľami, vlastnou kúpeľňou a všetkým, čo na pokojný pobyt potrebujete. Vhodná pre jednotlivcov, páry aj služobné cesty.',
            'text'    => [
                'Izby Standard sú zariadené účelne a útulne. Nájdete v nich pohodlné postele, televízor, telefón, trezor a vlastnú kúpeľňu so sprchovým kútom. Wi-Fi je v cene.',
                'Penzión Eso leží v pokojnej Bystričke len niekoľko minút od Martina, takže sa k nám dostanete rýchlo a po dni plnom výletov alebo pracovných stretnutí si naozaj oddýchnete.',
            ],
            'amenities' => ['Manželská posteľ', 'Sprchový kút', 'Wi-Fi zdarma', 'TV', 'Trezor', 'Telefón', 'Sušič vlasov', 'Uteráky a osušky'],
            'bathroom'  => ['Sprchový kút', 'Sušič vlasov', 'Uteráky a osušky', 'Toaletné potreby', 'Kozmetické zrkadlo'],
            'prices'    => [['Jednoposteľová izba', 35], ['Dvojposteľová izba', 70]],
        ],
        'deluxe' => [
            'slug'    => 'izba-deluxe',
            'name'    => 'Izba Deluxe',
            'short'   => 'Priestrannejšia izba s vaňou a viac komfortu pre náročnejších hostí.',
            'from'    => 45,
            'image'   => 'izba-7',
            'gallery' => ['izba-7', 'izba-1', 'izba-6', 'izba-3', 'izba-2'],
            'beds'    => 'Jedno- alebo dvojlôžková',
            'guests'  => '1 – 3 osoby',
            'lead'    => 'Väčší priestor, kúpeľňa s vaňou a viac komfortu. Izba Deluxe je voľbou pre romantický víkend aj pre tých, ktorí chcú trochu viac pohodlia.',
            'text'    => [
                'Izby Deluxe sú priestrannejšie, vybavené vaňou a dôrazom na detail. Sú vhodné pre páry, ale vďaka prístelku sa v nich pohodlne ubytuje aj malá rodina.',
                'Po náročnom dni v prírode alebo na ceste si doprajte horúci kúpeľ, ráno zostúpte na bohaté raňajky v našej reštaurácii.',
            ],
            'amenities' => ['Manželská posteľ', 'Vaňa', 'Sprchový kút', 'Wi-Fi zdarma', 'TV', 'Trezor', 'Telefón', 'Sušič vlasov', 'Uteráky a osušky'],
            'bathroom'  => ['Vaňa a sprchový kút', 'Sušič vlasov', 'Uteráky a osušky', 'Toaletné potreby', 'Kozmetické zrkadlo'],
            'prices'    => [['Jednoposteľová izba', 45], ['Dvojposteľová izba', 80]],
        ],
    ],

    // Úplný cenník (zobrazuje sa na stránke Ubytovanie a v rezervácii)
    'pricelist' => [
        ['Jednoposteľová izba Standard', 35],
        ['Dvojposteľová izba Standard',  70],
        ['Jednoposteľová izba Deluxe',   45],
        ['Dvojposteľová izba Deluxe',    80],
        ['Rodinná izba',                 80],
    ],
    'extras' => [
        ['Detská postieľka', 'zdarma'],
        ['Prístelok – deti do 6 rokov', 'zdarma'],
        ['Prístelok – deti 6 – 18 rokov', '28 €'],
        ['Prístelok na izbe Deluxe – 1 osoba', '20 €'],
        ['Raňajky (7:00 – 9:00)', 'v cene'],
        ['Parkovanie', 'zdarma'],
        ['Wi-Fi', 'zdarma'],
    ],
    'cancellation' => 'Rezerváciu môžete bezplatne zrušiť alebo zmeniť najneskôr 1 deň pred dátumom príchodu. Pri neskoršom zrušení alebo nedostavení sa na pobyt účtujeme 100 % ceny za prvú noc.',
];
