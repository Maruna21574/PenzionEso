<?php
declare(strict_types=1);

/** Adresa pre schema.org */
function schema_address(): array
{
    return [
        '@type'           => 'PostalAddress',
        'streetAddress'   => cfg('address.street'),
        'addressLocality' => cfg('address.city'),
        'postalCode'      => str_replace(' ', '', cfg('address.zip')),
        'addressRegion'   => cfg('address.region'),
        'addressCountry'  => cfg('address.country'),
    ];
}

function schema_hours(string $key): array
{
    $names = [1 => 'Monday', 2 => 'Tuesday', 3 => 'Wednesday', 4 => 'Thursday', 5 => 'Friday', 6 => 'Saturday', 7 => 'Sunday'];
    $out = [];
    foreach (hours_table($key) as $r) {
        if ($r['open']) $out[] = ['@type' => 'OpeningHoursSpecification', 'dayOfWeek' => $names[$r['n']], 'opens' => $r['open'], 'closes' => $r['close']];
    }
    return $out;
}

/** Hlavná entita – penzión */
function schema_hotel(): array
{
    return [
        '@type'       => ['Hotel', 'LodgingBusiness'],
        '@id'         => abs_url('/') . '#hotel',
        'name'        => cfg('name'),
        'legalName'   => cfg('legal_name'),
        'description' => 'Penzión s reštauráciou, pizzeriou a cukrárňou v Bystričke pri Martine, pod pohorím Malá Fatra. 25 izieb, raňajky v cene, parkovanie a Wi-Fi zdarma.',
        'url'         => abs_url('/'),
        'image'       => [abs_url('/assets/img/og-image.jpg')],
        'logo'        => abs_url('/assets/img/logo-hnede.png'),
        'telephone'   => cfg('phone_intl'),
        'email'       => cfg('email'),
        'address'     => schema_address(),
        'priceRange'  => money(min_room_price()) . ' – ' . money(max_room_price()),
        'starRating'  => ['@type' => 'Rating', 'ratingValue' => '3'],
        'numberOfRooms' => cfg('facts.rooms'),
        'checkinTime' => cfg('check_in'),
        'checkoutTime'=> cfg('check_out'),
        'petsAllowed' => false,
        'sameAs'      => array_values(cfg('social')),
        'amenityFeature' => array_map(fn($n) => ['@type' => 'LocationFeatureSpecification', 'name' => $n, 'value' => true],
            ['Bezplatné Wi-Fi', 'Bezplatné parkovanie', 'Reštaurácia', 'Raňajky v cene', 'Pizzeria s rozvozom', 'Cukráreň', 'Vináreň']),
        'openingHoursSpecification' => schema_hours('reception'),
        'areaServed'  => ['Martin', 'Bystrička', 'Turiec'],
    ];
}

function schema_restaurant(): array
{
    return [
        '@type'          => ['Restaurant', 'FoodEstablishment'],
        '@id'            => abs_url('/restauracia/') . '#restaurant',
        'name'           => 'Reštaurácia a pizzeria Eso',
        'url'            => abs_url('/restauracia/'),
        'image'          => [abs_url('/assets/img/og-image.jpg')],
        'telephone'      => cfg('phone_intl'),
        'servesCuisine'  => ['Slovenská', 'Medzinárodná', 'Pizza'],
        'priceRange'     => '€€',
        'address'        => schema_address(),
        'openingHoursSpecification' => schema_hours('restaurant'),
        'parentOrganization' => ['@id' => abs_url('/') . '#hotel'],
        'hasMenu'        => abs_url('/pizzeria/'),
        'acceptsReservations' => true,
        'potentialAction' => ['@type' => 'OrderAction', 'target' => 'tel:' . cfg('phone_intl'), 'deliveryMethod' => 'http://purl.org/goodrelations/v1#DeliveryModeOwnFleet'],
    ];
}

function schema_bakery(): array
{
    return [
        '@type'      => 'Bakery',
        '@id'        => abs_url('/cukraren/') . '#bakery',
        'name'       => 'Cukráreň Eso',
        'url'        => abs_url('/cukraren/'),
        'image'      => [abs_url('/assets/img/og-image.jpg')],
        'telephone'  => cfg('phone_intl'),
        'priceRange' => '€',
        'address'    => schema_address(),
        'parentOrganization' => ['@id' => abs_url('/') . '#hotel'],
    ];
}

function schema_faq(array $faq): array
{
    return [
        '@type'      => 'FAQPage',
        'mainEntity' => array_map(fn($q) => [
            '@type' => 'Question', 'name' => $q[0],
            'acceptedAnswer' => ['@type' => 'Answer', 'text' => strip_tags($q[1])],
        ], $faq),
    ];
}

function schema_breadcrumbs(array $crumbs): array
{
    $items = [];
    foreach ($crumbs as $i => [$name, $path]) {
        $items[] = ['@type' => 'ListItem', 'position' => $i + 1, 'name' => $name, 'item' => abs_url($path)];
    }
    return ['@type' => 'BreadcrumbList', 'itemListElement' => $items];
}

function schema_render(array $nodes): string
{
    if (!$nodes) return '';
    $graph = ['@context' => 'https://schema.org', '@graph' => array_values($nodes)];
    return '<script type="application/ld+json">' . json_encode($graph, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG) . '</script>';
}
