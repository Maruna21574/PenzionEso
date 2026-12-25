<?php
header('Content-Type: application/xml; charset=utf-8');
// všetky stránky zo smerovača; priorita a „naposledy zmenené“ podľa šablóny a úprav v administrácii
require_once __DIR__ . '/render.php';
$prio = ['' => 1.0, 'ubytovanie' => 0.9, 'pizzeria' => 0.9, 'menu' => 0.8, 'restauracia' => 0.8, 'rezervacia' => 0.8, 'kontakt' => 0.8, 'kariera' => 0.3,
    'ochrana-osobnych-udajov' => 0.1, 'obchodne-podmienky' => 0.1, 'cookies' => 0.1];
$edited = 0;
foreach (['content', 'images', 'menus', 'settings', 'data-pizzas', 'data-cakes', 'data-rooms', 'data-menu-card', 'cakes', 'reviews'] as $n) $edited = max($edited, (int)@filemtime(storage_path($n . '.json')));
echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n" . '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";
foreach (routes() as $path => $page) {
    $mod = max((int)filemtime(__DIR__ . '/../pages/' . $page . '.php'), in_array($prio[$path] ?? 0.7, [0.1, 0.3], true) ? 0 : $edited);
    echo '  <url><loc>' . e(abs_url(url($path))) . '</loc><lastmod>' . date('Y-m-d', $mod) . '</lastmod><priority>' . number_format($prio[$path] ?? 0.7, 1) . "</priority></url>\n";
}
echo '</urlset>';
