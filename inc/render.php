<?php
declare(strict_types=1);
/** Mapa trás a vykreslenie stránky do reťazca */
function routes(): array
{
    $rooms = [];
    foreach (data('rooms')['rooms'] as $r) $rooms['ubytovanie/' . $r['slug']] = 'room';
    return $rooms + [
    ''                         => 'home',
    'ubytovanie'               => 'accommodation',
    'restauracia'              => 'restaurant',
    'menu'                     => 'menu',
    'pizzeria'                 => 'pizzeria',
    'cukraren'                 => 'bakery',
    'relax-a-sport'            => 'relax',
    'galeria'                  => 'gallery',
    'recenzie'                 => 'recenzie',
    'rezervacia'               => 'reservation',
    'kontakt'                  => 'contact',
    'kariera'                  => 'career',
    'ochrana-osobnych-udajov'  => 'privacy',
    'cookies'                  => 'cookies',
    'ubytovanie-sluzobne-cesty' => 'sluzobne',
    'rodinna-dovolenka'        => 'rodina',
    'oslavy-a-svadby'          => 'oslavy',
    'cennik-zakuskov'          => 'zakusky',
    'caste-otazky'             => 'otazky',
    'obchodne-podmienky'       => 'terms',
];
}

/** @return array{0:int,1:string} stavový kód a HTML */
function render_page(string $path): array
{
    $routes = routes();
    $status = isset($routes[$path]) ? 200 : 404;
    $page   = $routes[$path] ?? 'notfound';
    $route  = $path;            // dostupné v šablónach
    $meta   = [];               // šablóna naplní
    $schema = [];               // ďalšie JSON-LD uzly
    unset($GLOBALS['has_hero']);

    ob_start();
    require __DIR__ . '/../pages/' . $page . '.php';
    $content = (string)ob_get_clean();

    ob_start();
    require __DIR__ . '/layout.php';
    return [$status, (string)ob_get_clean()];
}
