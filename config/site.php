<?php
/**
 * Základné údaje o prevádzke. Všetko, čo sa zobrazuje v hlavičke, päte,
 * kontakte a štruktúrovaných dátach (SEO), sa berie odtiaľto.
 */
return [
    'name'        => 'Penzión Eso',
    'legal_name'  => 'Penzión a pizzéria Eso',
    'tagline'     => 'Ubytovanie, reštaurácia, pizzeria a cukráreň v Bystričke pri Martine',
    'base_url'    => 'https://www.penzioneso.sk',   // bez lomky na konci
    'lang'        => 'sk',
    'locale'      => 'sk_SK',
    'theme_color' => '#2b1d12',

    // Komu chodia správy z formulárov
    'mail_to'     => 'penzioneso@penzioneso.sk',
    'mail_from'   => 'penzioneso@penzioneso.sk',     // musí byť rovnaká schránka ako v config/mail.php
    // ZMEŇTE na vlastný náhodný reťazec – podpisuje ochranný token formulárov
    'secret'      => is_file(__DIR__ . '/secret.php') ? require __DIR__ . '/secret.php' : 'zmen-ma-na-nahodny-retazec',

    'phone'       => '043/413 51 54',
    'phone_intl'  => '+421434135154',
    'mobile'      => '0905 634 832',
    'mobile_intl' => '+421905634832',
    'email'       => 'penzioneso@penzioneso.sk',

    'address' => [
        'street'   => 'Bystrička 235',
        'zip'      => '038 04',
        'city'     => 'Bystrička',
        'district' => 'okres Martin',
        'region'   => 'Žilinský kraj',
        'country'  => 'SK',
    ],
    'map_query'   => 'Penzión Eso, Bystrička 235, 038 04 Bystrička',

    'social' => [
        'facebook' => 'https://www.facebook.com/penzion.a.pizzeria.eso/',
    ],

    'company' => [
        'ico'    => '10 873 988',
        'dic'    => '1020487644',
        'ic_dph' => 'SK1020487644',
    ],

    // Otváracie hodiny: 1 = pondelok … 7 = nedeľa; null = zatvorené
    'hours' => [
        'reception'  => [1 => ['08:30','16:30'], 2 => ['08:30','16:30'], 3 => ['08:30','16:30'], 4 => ['08:30','16:30'], 5 => ['08:30','16:30'], 6 => ['08:30','16:30'], 7 => ['08:30','16:30']],
        'restaurant' => [1 => ['10:00','20:00'], 2 => ['10:00','20:00'], 3 => ['10:00','20:00'], 4 => ['10:00','20:00'], 5 => ['10:00','20:00'], 6 => ['10:00','20:00'], 7 => null],
    ],
    'breakfast'   => ['07:00', '09:00'],
    'check_in'    => '14:00',
    'check_out'   => '10:00',

    'rating' => ['value' => '4,3', 'count' => 236, 'source' => 'Google'],

    'facts' => [
        'rooms'    => 25,
        'beds'     => 60,
        'seats'    => 40,
    ],
];
