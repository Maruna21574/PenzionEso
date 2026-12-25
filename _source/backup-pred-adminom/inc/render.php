<?php
declare(strict_types=1);
/** Mapa trás a vykreslenie stránky do reťazca */
function routes(): array
{
    return [
    ''                         => 'home',
    'ubytovanie'               => 'accommodation',
    'ubytovanie/izba-standard' => 'room',
    'ubytovanie/izba-deluxe'   => 'room',
    'restauracia'              => 'restaurant',
    'menu'                     => 'menu',
    'pizzeria'                 => 'pizzeria',
    'cukraren'                 => 'bakery',
    'relax-a-sport'            => 'relax',
    'galeria'                  => 'gallery',
    'rezervacia'               => 'reservation',
    'kontakt'                  => 'contact',
    'kariera'                  => 'career',
    'ochrana-osobnych-udajov'  => 'privacy',
    'cookies'                  => 'cookies',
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
