<?php
declare(strict_types=1);
/**
 * Front controller – všetky požiadavky smerujú sem cez .htaccess
 */
require __DIR__ . '/inc/helpers.php';
require __DIR__ . '/inc/seo.php';
require __DIR__ . '/inc/components.php';

date_default_timezone_set('Europe/Bratislava');

$path = trim((string)parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH), '/');
$path = preg_replace('#/+#', '/', $path);

// Pomocné koncové body
if ($path === 'sitemap.xml')        { require __DIR__ . '/inc/sitemap.php'; exit; }
if ($path === 'api/kontakt')        { require __DIR__ . '/api/contact.php'; exit; }
if ($path === 'index.php')          { header('Location: /', true, 301); exit; }

/** Mapa trás: cesta => [súbor, vrstva] */
$routes = [
    ''                         => 'home',
    'ubytovanie'               => 'accommodation',
    'ubytovanie/izba-standard' => 'room',
    'ubytovanie/izba-deluxe'   => 'room',
    'restauracia'              => 'restaurant',
    'pizzeria'                 => 'pizzeria',
    'cukraren'                 => 'bakery',
    'relax-a-sport'            => 'relax',
    'galeria'                  => 'gallery',
    'rezervacia'               => 'reservation',
    'kontakt'                  => 'contact',
    'kariera'                  => 'career',
    'ochrana-osobnych-udajov'  => 'privacy',
    'obchodne-podmienky'       => 'terms',
];

// Stránky bez koncovej lomky -> 301 na verziu s lomkou (jedna kanonická adresa)
$uri = (string)parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);
if ($path !== '' && substr($uri, -1) !== '/' && isset($routes[$path]) && ($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'GET') {
    header('Location: /' . $path . '/', true, 301); exit;
}

$status = 200;
if (!isset($routes[$path])) { $status = 404; $page = 'notfound'; }
else { $page = $routes[$path]; }

$route = $path;                 // dostupné v šablónach
$meta  = [];                    // šablóna naplní
$schema = [];                   // ďalšie JSON-LD uzly

ob_start();
require __DIR__ . '/pages/' . $page . '.php';
$content = (string)ob_get_clean();

http_response_code($status);
require __DIR__ . '/inc/layout.php';
