<?php
declare(strict_types=1);
/**
 * Front controller – všetky požiadavky smerujú sem cez .htaccess
 */
require __DIR__ . '/inc/helpers.php';
require __DIR__ . '/inc/seo.php';
require __DIR__ . '/inc/components.php';
require __DIR__ . '/inc/spam.php';

date_default_timezone_set('Europe/Bratislava');

$path = trim((string)parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH), '/');
$path = preg_replace('#/+#', '/', $path);

// Pomocné koncové body
if ($path === 'sitemap.xml')        { require __DIR__ . '/inc/sitemap.php'; exit; }
if ($path === 'api/kontakt')        { require __DIR__ . '/api/contact.php'; exit; }
if ($path === 'api/recenzia')       { require __DIR__ . '/api/review.php'; exit; }
if ($path === 'index.php')          { header('Location: /', true, 301); exit; }

require __DIR__ . '/inc/render.php';
$routes = routes();

if ($path === 'admin')              { require __DIR__ . '/inc/admin/app.php'; exit; }

// Stránky bez koncovej lomky -> 301 na verziu s lomkou (jedna kanonická adresa)
$uri = (string)parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);
if ($path !== '' && substr($uri, -1) !== '/' && isset($routes[$path]) && ($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'GET') {
    $query = (string)($_SERVER['QUERY_STRING'] ?? '');
    header('Location: /' . $path . '/' . ($query === '' ? '' : '?' . $query), true, 301); exit;
}

[$status, $html] = render_page($path);
http_response_code($status);
echo apply_texts($html, $path === '' ? 'home' : $path);
