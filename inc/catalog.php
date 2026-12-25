<?php
declare(strict_types=1);
/** Izby, ceny a pizza: odvodené údaje na jednom mieste */

function room_short(array $r): string { return trim(preg_replace('/^izba\s+/iu', '', $r['name'])) ?: $r['name']; }

/** Najnižšia cena izby za noc */
function min_room_price(): float
{
    $d = data('rooms');
    $p = [];
    foreach ($d['rooms'] as $r) foreach ($r['prices'] as [, $v]) $p[] = (float)$v;
    foreach ($d['other'] ?? [] as $o) $p[] = (float)$o[1];
    return $p ? min($p) : 0;
}

function max_room_price(): float
{
    $d = data('rooms');
    $p = [0];
    foreach ($d['rooms'] as $r) foreach ($r['prices'] as [, $v]) $p[] = (float)$v;
    foreach ($d['other'] ?? [] as $o) $p[] = (float)$o[1];
    return max($p);
}

/** Cenník izieb: [názov, cena] */
function rooms_pricelist(): array
{
    $d = data('rooms');
    $out = [];
    foreach ($d['rooms'] as $r) foreach ($r['prices'] as [$label, $price]) {
        $out[] = [preg_replace('/\s*izba$/iu', '', $label) . ' izba ' . room_short($r), $price];
    }
    foreach ($d['other'] ?? [] as $o) $out[] = [$o[0], $o[1]];
    return $out;
}

/** Možnosti v rezervácii */
function reservation_options(): array
{
    $d = data('rooms');
    $out = [];
    foreach ($d['rooms'] as $key => $r) foreach ($r['prices'] as $i => [$label, $price]) {
        $sub = mb_strtolower(trim(preg_replace('/\s*izba$/iu', '', $label)));
        $out[] = ['value' => $key . '-' . ($i + 1), 'key' => (string)$key, 'label' => $r['name'] . ' – ' . $sub, 'name' => $r['name'], 'sub' => $sub, 'price' => (float)$price, 'image' => $r['image']];
    }
    foreach ($d['other'] ?? [] as $i => $o) {
        $out[] = ['value' => 'ina-' . ($i + 1), 'key' => 'ina-' . ($i + 1), 'label' => $o[0], 'name' => $o[0], 'sub' => $o[2] ?? '', 'price' => (float)$o[1], 'image' => 'izba-1'];
    }
    return $out;
}

/** Alergény pizze (čísla), napr. „1, 3, 7“ */
function pizza_allergens(array $p): string
{
    return $p[5] ?? data('menu-card')['pizza_allergens'][$p[0]] ?? '1, 3, 7';
}

function min_pizza_price(): float
{
    $p = array_map(fn($x) => (float)$x[3], data('pizzas'));
    return $p ? min($p) : 0;
}

/** Skrátené názvy alergénov podľa čísla (nariadenie EÚ 1169/2011) */
function allergen_short(): array
{
    return [1 => 'lepok', 2 => 'kôrovce', 3 => 'vajcia', 4 => 'ryby', 5 => 'arašidy', 6 => 'sója', 7 => 'mlieko', 8 => 'orechy', 9 => 'zeler', 10 => 'horčica', 11 => 'sezam', 12 => 'siričitany', 13 => 'vlčí bôb', 14 => 'mäkkýše'];
}

/** Sú izby plné? Zapína sa v administrácii; po zadanom dátume sa samo vypne. */
function rooms_full(): bool
{
    if (!cfg('full.on')) return false;
    $until = (string)cfg('full.until', '');
    return $until === '' || (new DateTime('now', new DateTimeZone('Europe/Bratislava')))->format('Y-m-d') <= $until;
}

/** Oznam pre hostí */
function full_message(): string
{
    $own = trim((string)cfg('full.note', ''));
    if ($own !== '') return $own;
    $until = (string)cfg('full.until', '');
    return 'Ospravedlňujeme sa, všetky izby sú momentálne obsadené' . ($until !== '' ? ' do ' . date('j. n. Y', strtotime($until)) : '') . '. Online rezerváciu sme preto dočasne vypli.';
}

/** Otvorené dni v jednom riadku, napr. „Po – So 10:00 – 20:00“ */
function hours_line(string $key): string
{
    $short = [1 => 'Po', 'Ut', 'St', 'Št', 'Pi', 'So', 'Ne'];
    $g = [];
    foreach (hours_table($key) as $r) {
        $t = $r['open'] ? $r['open'] . ' – ' . $r['close'] : '';
        $l = count($g) - 1;
        if ($l >= 0 && $g[$l][2] === $t) $g[$l][1] = $r['n']; else $g[] = [$r['n'], $r['n'], $t];
    }
    $out = [];
    foreach ($g as [$a, $b, $t]) if ($t !== '') $out[] = ($a === 1 && $b === 7 ? 'denne' : ($a === $b ? $short[$a] : $short[$a] . ' – ' . $short[$b])) . ' ' . $t;
    return implode(', ', $out);
}

function closed_days(string $key): string
{
    $out = [];
    foreach (hours_table($key) as $r) if (!$r['open']) $out[] = $r['day'];
    return implode(', ', $out);
}

function breakfast_text(): string
{
    return ltrim((string)cfg('breakfast.0'), '0') . ' – ' . ltrim((string)cfg('breakfast.1'), '0');
}
