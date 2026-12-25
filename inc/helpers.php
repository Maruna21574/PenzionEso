<?php
declare(strict_types=1);

require_once __DIR__ . '/store.php';
require_once __DIR__ . '/content.php';
require_once __DIR__ . '/catalog.php';
require_once __DIR__ . '/mail.php';
require_once __DIR__ . '/bookings.php';

/** Konfigurácia: cfg('address.city') */
function cfg(string $key, $default = null)
{
    static $c = null;
    // kontakty upravené v administrácii majú prednosť
    $c ??= array_merge(require __DIR__ . '/../config/site.php', store_read('settings'));
    $v = $c;
    foreach (explode('.', $key) as $k) {
        if (!is_array($v) || !array_key_exists($k, $v)) return $default;
        $v = $v[$k];
    }
    return $v;
}

function data(string $name)
{
    static $cache = [];
    if ($name === 'reviews') return reviews_approved();
    // čo klient upravil v administrácii (storage/data-*.json), má prednosť pred pôvodnými údajmi
    if (in_array($name, ['pizzas', 'cakes', 'rooms', 'menu-card'], true) && is_file(storage_path('data-' . $name . '.json'))) {
        return store_read('data-' . $name);
    }
    return $cache[$name] ??= require __DIR__ . '/../data/' . $name . '.php';
}

function e($s): string { return htmlspecialchars((string)$s, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); }

/** Absolútna URL */
function abs_url(string $path = '/'): string { return rtrim(cfg('base_url'), '/') . '/' . ltrim($path, '/'); }

/** Relatívna URL stránky (vždy s lomkou na konci) */
function url(string $path = ''): string
{
    $path = trim($path, '/');
    return $path === '' ? '/' : '/' . $path . '/';
}

/** Statický súbor s verziou podľa času úpravy (cache busting) */
function asset(string $path): string
{
    $file = __DIR__ . '/../' . ltrim($path, '/');
    $v = is_file($file) ? filemtime($file) : time();
    return '/' . ltrim($path, '/') . '?v=' . $v;
}

function phone_fmt(string $p): string
{
    $d = preg_replace('/\D/', '', $p);
    if (strlen($d) === 10) return substr($d, 0, 3) . ' ' . substr($d, 3, 3) . ' ' . substr($d, 6);
    if (strlen($d) === 9)  return '0' . substr($d, 0, 2) . ' ' . substr($d, 2, 3) . ' ' . substr($d, 5, 2) . ' ' . substr($d, 7);
    return $p;
}

function money($n, bool $decimals = true): string
{
    $n = (float)$n;
    $s = ($decimals && fmod($n, 1) !== 0.0) ? number_format($n, 2, ',', ' ') : number_format($n, 0, ',', ' ');
    return $s . ' €';
}

/** Manifest obrázkov (generuje build/images.mjs) */
function img_meta(string $slug): ?array
{
    static $m = null;
    // fotky vymenené v administrácii prekryjú pôvodné
    $m ??= array_merge(json_decode((string)@file_get_contents(__DIR__ . '/../data/images.json'), true) ?: [], store_read('images'));
    return $m[$slug] ?? null;
}

/** Adresa súboru fotky v danej šírke (pôvodná alebo vymenená) */
function img_file(string $slug, int $w): string
{
    $m = img_meta($slug);
    // ?v= obíde ročnú cache prehliadača po úprave fotiek; vymenené fotky majú vlastný názov
    return ($m['dir'] ?? '/assets/img/') . ($m['file'] ?? $slug) . '-' . $w . '.webp' . (isset($m['dir']) ? '' : '?v=2');
}

/** Fotky, ktoré sa dajú vymeniť: názov => skupina v administrácii */
function photo_slots(): array
{
    $all = json_decode((string)@file_get_contents(__DIR__ . '/../data/images.json'), true) ?: [];
    $groups = ['budova' => 'Penzión', 'izba' => 'Izby', 'jedlo' => 'Jedlá', 'pizza' => 'Pizzeria', 'torta' => 'Cukráreň', 'okolie' => 'Okolie'];
    $out = [];
    foreach (array_keys($all) as $slug) {
        if (str_starts_with($slug, 'logo')) continue;
        $out[$slug] = $groups[explode('-', $slug)[0]] ?? 'Ostatné';
    }
    // každá pizza z jedálneho lístka môže dostať vlastnú fotku
    foreach (data('pizzas') as $p) $out[pizza_photo($p[0])] = 'Pizze v jedálnom lístku';
    foreach (data('cakes') as $c) $out[cake_photo($c[0])] = 'Zákusky v ponuke';
    foreach (array_keys(store_read('images')) as $slug) if (str_starts_with($slug, 'room-')) unset($out[$slug]);
    return $out;
}

/** Denné menu a jedálny lístok nahrané v administrácii */
function menus(): array
{
    $m = store_read('menus');
    return [
        'daily' => ($m['daily'] ?? []) + ['files' => [], 'valid' => '', 'text' => '', 'price' => ''],
        'card'  => ($m['card'] ?? []) + ['files' => []],
    ];
}

/** @return array<string,array<array{0:string,1:string,2:string,3?:bool}>> deň => [množstvo, jedlo, alergény, je polievka] */
function daily_days(): array
{
    $text = trim(menus()['daily']['text']);
    if ($text === '') return menus()['daily']['files'] ? [] : data('daily-menu')['days'];
    $days = []; $day = 'Dnes';
    foreach (preg_split('/\R/u', $text) as $line) {
        $line = trim($line);
        if ($line === '') continue;
        if (preg_match('/^(pondelok|utorok|streda|štvrtok|piatok|sobota|nedeľa)(?!\p{L})/iu', $line)) { $day = rtrim($line, ' :'); continue; }
        $soup = (bool)preg_match('/^polievka\s*:\s*/iu', $line);
        if ($soup) $line = preg_replace('/^polievka\s*:\s*/iu', '', $line);
        [$dish, $allergens] = array_map('trim', explode('|', $line, 2) + [1 => '']);
        $amount = '';
        if (preg_match('/^(\d+(?:[.,\/]\d+)*\s?(?:g|ml|l|ks))\s+(.+)$/u', $dish, $mm)) [, $amount, $dish] = $mm;
        $days[$day][] = [$amount, $dish, $allergens, $soup];
    }
    return $days;
}

/** Alergény používané pri zákuskoch (číslovanie podľa nariadenia EÚ 1169/2011) */
function allergen_names(): array
{
    return ['lepok' => '1 · Obilniny s lepkom', 'vajcia' => '3 · Vajcia', 'arasidy' => '5 · Arašidy', 'soja' => '6 · Sója', 'mlieko' => '7 · Mlieko', 'orechy' => '8 · Orechy', 'siricitany' => '12 · Siričitany'];
}

/** Chuť, zloženie a alergény zákuska; údaje z administrácie prekryjú orientačné */
function cake_info(string $name): array
{
    static $base = null, $saved = null;
    $base ??= require __DIR__ . '/../data/cakes-info.php';
    $saved ??= store_read('cakes');
    if (isset($saved[$name])) return $saved[$name];
    [$taste, $ingredients, $allergens] = $base[$name] ?? ['', '', []];
    return ['taste' => $taste, 'ingredients' => $ingredients, 'allergens' => $allergens, 'verified' => false];
}

/** Označenie vlastnej fotky zákuska */
function cake_photo(string $name): string { return 'menu-z-' . substr(pizza_photo($name), 5); }

/** Označenie fotky pizze, napr. „Quatro formagi“ -> menu-quatro-formagi */
function pizza_photo(string $name): string
{
    $ascii = strtr(mb_strtolower($name), ['á' => 'a', 'ä' => 'a', 'č' => 'c', 'ď' => 'd', 'é' => 'e', 'í' => 'i', 'ĺ' => 'l', 'ľ' => 'l', 'ň' => 'n', 'ó' => 'o', 'ô' => 'o', 'ŕ' => 'r', 'š' => 's', 'ť' => 't', 'ú' => 'u', 'ý' => 'y', 'ž' => 'z']);
    return 'menu-' . trim(preg_replace('/[^a-z0-9]+/', '-', $ascii), '-');
}

/**
 * Responzívny <img> (WebP, srcset, lazy). $o: class, sizes, eager, fetchpriority, ratio
 */
function img(string $slug, string $alt, array $o = []): string
{
    $m = img_meta($slug);
    if (!$m) return '';
    $sizes = $o['sizes'] ?? '(min-width: 1100px) 50vw, 100vw';
    $srcset = [];
    foreach ($m['widths'] as $w) $srcset[] = img_file($slug, $w) . ' ' . $w . 'w';
    $largest = end($m['widths']);
    $eager = !empty($o['eager']);
    $a = [
        'src'      => img_file($slug, $largest),
        'srcset'   => implode(', ', $srcset),
        'sizes'    => $sizes,
        'width'    => (string)$m['w'],
        'height'   => (string)$m['h'],
        'alt'      => $alt,
        'loading'  => $eager ? 'eager' : 'lazy',
        'decoding' => $eager ? 'sync' : 'async',
    ];
    if (!empty($o['class'])) $a['class'] = $o['class'];
    if ($eager) $a['fetchpriority'] = 'high';
    $out = '<img';
    foreach ($a as $k => $v) $out .= ' ' . $k . '="' . e($v) . '"';
    return $out . '>';
}

function img_url(string $slug, int $w = 1200): string
{
    $m = img_meta($slug);
    if (!$m) return '';
    $best = end($m['widths']);
    foreach ($m['widths'] as $x) { if ($x >= $w) { $best = $x; break; } }
    return img_file($slug, $best);
}

/** Inline SVG ikona zo spritu */
function icon(string $name, string $class = 'icon'): string
{
    return '<svg class="' . e($class) . '" aria-hidden="true" focusable="false"><use href="#i-' . e($name) . '"/></svg>';
}

/** Hviezdičky */
function stars(int $n = 5): string
{
    return '<span class="stars" role="img" aria-label="' . $n . ' z 5 hviezdičiek">' . str_repeat('★', $n) . str_repeat('☆', 5 - $n) . '</span>';
}

/** Zhrnutie otváracích hodín pre schému a výpis */
function hours_table(string $key): array
{
    $days = [1 => 'Pondelok', 2 => 'Utorok', 3 => 'Streda', 4 => 'Štvrtok', 5 => 'Piatok', 6 => 'Sobota', 7 => 'Nedeľa'];
    $out = [];
    foreach ($days as $i => $name) {
        $h = cfg("hours.$key.$i");
        $out[] = ['day' => $name, 'n' => $i, 'open' => $h[0] ?? null, 'close' => $h[1] ?? null];
    }
    return $out;
}

function hours_html(string $key): string
{
    $today = (int)(new DateTime('now', new DateTimeZone('Europe/Bratislava')))->format('N');
    $o = '<table class="hours" data-hours="' . e($key) . '"><tbody>';
    foreach (hours_table($key) as $r) {
        $o .= '<tr' . ($r['n'] === $today ? ' class="is-today"' : '') . '><th scope="row">' . e($r['day']) . '</th><td>'
            . ($r['open'] ? e($r['open']) . ' – ' . e($r['close']) : 'Zatvorené') . '</td></tr>';
    }
    return $o . '</tbody></table>';
}

/** Odznak „Teraz otvorené" – dopĺňa JS podľa hodín v data-atribúte */
function open_badge(string $key): string
{
    $json = [];
    foreach (hours_table($key) as $r) $json[$r['n']] = $r['open'] ? [$r['open'], $r['close']] : null;
    return '<span class="open-badge" data-open-badge=\'' . e(json_encode($json)) . '\' hidden><i></i><b></b></span>';
}

/** Podpísaný token formulára (ochrana pred botmi bez session) */
function form_token(): string
{
    $t = time() . '.' . bin2hex(random_bytes(8));
    return $t . '.' . hash_hmac('sha256', $t, cfg('secret'));
}

function form_token_ok(string $tok, int $minAge = 3, int $maxAge = 14400): bool
{
    $p = explode('.', $tok);
    if (count($p) !== 3 || !ctype_digit($p[0])) return false;
    if (!hash_equals(hash_hmac('sha256', $p[0] . '.' . $p[1], cfg('secret')), $p[2])) return false;
    $age = time() - (int)$p[0];
    return $age >= $minAge && $age <= $maxAge;
}

