<?php
header('Content-Type: application/xml; charset=utf-8');
$urls = [
    ['/', 1.0, 'weekly'], ['/ubytovanie/', 0.9, 'monthly'], ['/ubytovanie/izba-standard/', 0.8, 'monthly'], ['/ubytovanie/izba-deluxe/', 0.8, 'monthly'],
    ['/restauracia/', 0.8, 'weekly'], ['/menu/', 0.8, 'daily'], ['/pizzeria/', 0.9, 'monthly'], ['/cukraren/', 0.7, 'monthly'], ['/relax-a-sport/', 0.6, 'monthly'],
    ['/galeria/', 0.5, 'monthly'], ['/rezervacia/', 0.8, 'monthly'], ['/kontakt/', 0.8, 'yearly'], ['/kariera/', 0.3, 'monthly'],
    ['/ochrana-osobnych-udajov/', 0.1, 'yearly'], ['/obchodne-podmienky/', 0.1, 'yearly'], ['/cookies/', 0.1, 'yearly'],
];
echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n" . '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";
foreach ($urls as [$p, $prio, $freq]) {
    echo "  <url><loc>" . e(abs_url($p)) . "</loc><changefreq>$freq</changefreq><priority>" . number_format($prio, 1) . "</priority></url>\n";
}
echo '</urlset>';
