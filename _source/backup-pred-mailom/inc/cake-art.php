<?php
declare(strict_types=1);
/**
 * Kreslené zákusky do skladača krabičky (pohľad šikmo zhora, tiene, polevy, posypy).
 * Spoločné tieňovanie je v cake_defs(), vkladá sa na stránku raz.
 */
function cake_look(string $name): array
{
    // názov => [skupina, tvar, telo, krém, vrch, ozdoba]
    $map = [
        'Čokoládová roláda'          => ['rezy',   'roll',     '#5a3019', '#f6e3bd', '#3b1d0d', ''],
        'Francúzska kocka'           => ['rezy',   'cube',     '#e2a956', '#fdf0cd', '#fbeec9', 'powder'],
        'Guľka čokoládová'           => ['drobne', 'ball',     '#46240f', '#6b3d22', '#c8945c', 'sprinkle'],
        'Haboš'                      => ['drobne', 'cube',     '#c4883f', '#fffaf0', '#f0d6a4', 'peaks'],
        'Jahodová svieženka'         => ['rezy',   'cube',     '#e7bd74', '#fbdfe4', '#d8607a', 'strawberry'],
        'Karamelový veterník'        => ['drobne', 'puff',     '#d29445', '#fbe9c4', '#9a5516', ''],
        'Kávové zrno'                => ['pecivo', 'bean',     '#4e2a14', '#2a1409', '#8a5a39', ''],
        'Kokosový trojhran'          => ['rezy',   'triangle', '#c6975a', '#fbf6ea', '#4a2613', 'coconut'],
        'Laskonka'                   => ['pecivo', 'sandwich', '#f1cf94', '#b4713a', '#f8e2b4', 'nuts'],
        'Linecké pečivo'             => ['pecivo', 'linzer',   '#dda04f', '#9c3d66', '#f3cf8e', 'powder'],
        'Malinová kocka / rez'       => ['rezy',   'cube',     '#d59a52', '#f8cdd8', '#a93a6a', 'raspberry'],
        'Mandarinkový trasený koláč' => ['rezy',   'cube',     '#dfa248', '#fbe3a8', '#f3b13c', 'mandarin'],
        'Medový krémeš'              => ['rezy',   'layers',   '#bd7526', '#fbe9bd', '#b06a20', 'powder'],
        'Oblíž prst'                 => ['rezy',   'layers',   '#d89a48', '#fdf1d4', '#4a2411', 'drizzle'],
        'Parížske rožky'             => ['pecivo', 'crescent', '#4c2812', '#2f1608', '#c98d4b', 'nuts'],
        'Parížska kocka'             => ['rezy',   'cube',     '#3f2010', '#a06c48', '#2e1508', 'cream'],
        'Punčové rezy'               => ['rezy',   'layers',   '#ecc078', '#ec9fb0', '#f7c6d0', 'drizzle'],
        'Špic likérový'              => ['drobne', 'cone',     '#44210d', '#d39c55', '#f6e0b0', ''],
        'Torta čoko-rez (sacher)'    => ['rezy',   'slice',    '#4e2914', '#c87722', '#2c1407', 'curl'],
        'Torta punčová rez'          => ['rezy',   'slice',    '#eabb78', '#e98fa2', '#f6bcc8', 'cream'],
        'Torta havana rez'           => ['rezy',   'slice',    '#7d4c2c', '#f1d9ae', '#452311', 'nuts'],
        'Trenčianky'                 => ['pecivo', 'sandwich', '#c27d34', '#4c2812', '#d99a4c', 'drizzle'],
        'Vanilkový rožok'            => ['pecivo', 'crescent', '#e9bd72', '#c99443', '#fffaf0', 'powder'],
        'Venček vaječný'             => ['drobne', 'ring',     '#d4964a', '#f7d159', '#fff1c8', 'powder'],
        'Guľka zemiak'               => ['drobne', 'potato',   '#87562f', '#5f381d', '#eccb94', ''],
    ];
    return $map[$name] ?? ['rezy', 'cube', '#d9a35c', '#fbe8c0', '#6b4423', ''];
}

/** Tieňovanie a lesk spoločné pre všetky kresby (nezávislé od farby) */
function cake_defs(): string
{
    return '<svg width="0" height="0" style="position:absolute" aria-hidden="true" focusable="false"><defs>'
        . '<linearGradient id="ck-l" x1="0" y1="0" x2="1" y2="0"><stop offset="0" stop-color="#fff" stop-opacity=".14"/><stop offset="1" stop-color="#000" stop-opacity=".1"/></linearGradient>'
        . '<linearGradient id="ck-r" x1="0" y1="0" x2="1" y2="1"><stop offset="0" stop-color="#000" stop-opacity=".18"/><stop offset="1" stop-color="#000" stop-opacity=".38"/></linearGradient>'
        . '<linearGradient id="ck-t" x1="0" y1="0" x2="1" y2="1"><stop offset="0" stop-color="#fff" stop-opacity=".35"/><stop offset=".6" stop-color="#fff" stop-opacity="0"/><stop offset="1" stop-color="#000" stop-opacity=".12"/></linearGradient>'
        . '<radialGradient id="ck-s" cx=".36" cy=".3" r=".75"><stop offset="0" stop-color="#fff" stop-opacity=".42"/><stop offset=".5" stop-color="#fff" stop-opacity="0"/><stop offset="1" stop-color="#000" stop-opacity=".42"/></radialGradient>'
        . '<radialGradient id="ck-g"><stop offset="0" stop-color="#2b1505" stop-opacity=".45"/><stop offset="1" stop-color="#2b1505" stop-opacity="0"/></radialGradient>'
        . '</defs></svg>';
}

/** Body rozhádzané po elipse – vždy rovnaké pre rovnaké zadanie */
function cake_dots(int $n, float $cx, float $cy, float $rx, float $ry, float $r, string $fill, int $seed = 7): string
{
    $rnd = function () use (&$seed) { $seed = ($seed * 1103515245 + 12345) % 2147483648; return ($seed >> 8) / 8388608; };
    $o = "<g fill='$fill'>";
    for ($i = 0; $i < $n; $i++) {
        $a = $rnd() * 6.2832; $d = sqrt($rnd());
        $o .= sprintf("<circle cx='%.1f' cy='%.1f' r='%.2f'/>", $cx + cos($a) * $d * $rx, $cy + sin($a) * $d * $ry, $r * (.6 + $rnd() * .8));
    }
    return $o . '</g>';
}

/** Ozdoba na vrchu so stredom v [x, y] */
function cake_deco(string $kind, float $x, float $y, string $cream, string $top): string
{
    $leaf = "<path d='M" . ($x + 6) . ' ' . ($y - 2) . "c6-9 14-7 15-6-2 7-8 10-15 6z' fill='#5f8a3a'/><path d='M" . ($x + 7) . ' ' . ($y - 2.5) . "q6-3 11-5' stroke='#8fbb5e' stroke-width='1' fill='none'/>";
    return match ($kind) {
        'powder'     => cake_dots(70, $x, $y, 24, 11, .8, '#fffdf6', 11),
        'sprinkle'   => cake_dots(46, $x, $y, 25, 20, 1.7, $top, 5),
        'coconut'    => cake_dots(90, $x, $y, 15, 22, 1.1, '#fffdf8', 3),
        'nuts'       => cake_dots(20, $x, $y, 18, 8, 2.4, '#c98b46', 9) . cake_dots(10, $x, $y, 16, 7, 1.4, '#f1d3a0', 21),
        'drizzle'    => "<path d='M" . ($x - 24) . ' ' . $y . "q6-9 10-1t11-3 9 6 11-3 9 2' fill='none' stroke='$cream' stroke-width='2.6' stroke-linecap='round' opacity='.95'/>",
        'cream'      => "<g transform='translate($x $y)'><ellipse cx='0' cy='1' rx='12' ry='6.5' fill='#f3e2c0'/><ellipse cx='0' cy='-2.5' rx='9' ry='5' fill='#fbefd6'/><ellipse cx='0' cy='-6' rx='5.5' ry='3.6' fill='#fff8ea'/><path d='M-2 -8q2-6 5-5-2 2-1 4z' fill='#fff8ea'/><circle cx='1' cy='-12' r='3.4' fill='#5a2f16'/><circle cx='0' cy='-13' r='1' fill='#fff' opacity='.5'/></g>",
        'peaks'      => "<g fill='#fff8e8' stroke='#c8924a' stroke-width='1.4' stroke-linejoin='round'>" . implode('', array_map(fn($p) => sprintf("<path d='M%.1f %.1fq8 1 9-6 1-8 4-10 0 7 4 10t-1 7q-8 4-16-1z'/>", $x + $p[0], $y + $p[1]), [[-20, -1], [-7, -8], [3, 1], [-9, 5]])) . '</g>',
        'strawberry' => $leaf . "<path d='M" . ($x - 9) . ' ' . ($y - 6) . "c0-9 18-9 18 0 0 7-6 14-9 14s-9-7-9-14z' fill='#d9506a'/>" . cake_dots(9, $x, $y - 3, 6, 6, .8, '#ffe9a8', 4) . "<path d='M" . ($x - 6) . ' ' . ($y - 9) . "q4-3 8 0' stroke='#fff' stroke-opacity='.5' stroke-width='2' fill='none' stroke-linecap='round'/>",
        'raspberry'  => $leaf . "<g fill='#b02e66' stroke='#7e1c48' stroke-width='.6'>" . implode('', array_map(fn($p) => "<circle cx='" . ($x + $p[0]) . "' cy='" . ($y + $p[1]) . "' r='3.6'/>", [[-4, -8], [3, -8], [-7, -3], [0, -3], [7, -3], [-4, 2], [3, 2]])) . '</g>' . cake_dots(8, $x, $y - 4, 7, 6, .9, '#f7b3cd', 8),
        'mandarin'   => $leaf . "<path d='M" . ($x - 15) . ' ' . ($y + 2) . "q14-20 27-6-12 2-27 6z' fill='#f59a22'/><path d='M" . ($x - 15) . ' ' . ($y + 2) . "q14-13 27-6' stroke='#ffd58a' stroke-width='1.6' fill='none'/>",
        'curl'       => "<g transform='translate($x $y)' fill='none' stroke='#8a5533' stroke-width='3' stroke-linecap='round'><path d='M-8 0c0-9 14-10 15-3s-9 8-9 3 5-5 6-2'/></g><circle cx='" . ($x + 12) . "' cy='" . ($y - 3) . "' r='2.6' fill='#e9b949'/>",
        default      => '',
    };
}

function cake_svg(string $shape, string $a, string $b, string $c, string $deco = ''): string
{
    // tvar aj s tieňovaním: farba + priehľadný prechod navrch
    $face = fn(string $d, string $fill, string $sh) => "<path d='$d' fill='$fill'/><path d='$d' fill='url(#ck-$sh)'/>";
    $oval = fn(float $cx, float $cy, float $rx, float $ry, string $fill, string $sh = '') => "<ellipse cx='$cx' cy='$cy' rx='$rx' ry='$ry' fill='$fill'/>" . ($sh ? "<ellipse cx='$cx' cy='$cy' rx='$rx' ry='$ry' fill='url(#ck-$sh)'/>" : '');
    $ground = $oval(60, 94, 50, 15, 'url(#ck-g)');

    $s = match ($shape) {
        // kocka: spodné cesto, krém, horné cesto, krém a poleva
        'cube' => $face('M16 50 60 70V96L16 76Z', $a, 'l') . $face('M104 50 60 70V96L104 76Z', $a, 'r')
            . "<path d='M16 57 60 77 104 57v7L60 84 16 64Z' fill='$b'/><path d='M60 77 104 57v7L60 84Z' fill='#000' opacity='.14'/>"
            . "<path d='M16 70 60 90 104 70v3L60 93 16 73Z' fill='$b' opacity='.85'/>"
            . "<path d='M16 50 60 70 104 50v5q-4 5-8 2t-7 4-8 3-7 4-7 4-7-4-8-1-8-6-8-3-8-5-8-3Z' fill='$c'/>"
            . $face('M60 30 104 50 60 70 16 50Z', $c, 't') . cake_dots(14, 60, 82, 38, 8, .9, 'rgba(90,45,10,.35)', 31),
        // rez: viac vrstiev
        'layers' => $face('M12 46 60 66V98L12 78Z', $a, 'l') . $face('M108 46 60 66V98L108 78Z', $a, 'r')
            . implode('', array_map(fn($y) => "<path d='M12 " . (46 + $y) . ' 60 ' . (66 + $y) . ' 108 ' . (46 + $y) . "v4.500L60 " . (70.5 + $y) . ' 12 ' . (50.5 + $y) . "Z' fill='$b'/>", [6, 15, 24]))
            . "<path d='M60 66 108 46V78L60 98Z' fill='#000' opacity='.12'/>"
            . $face('M60 26 108 46 60 66 12 46Z', $c, 't')
            . "<path d='M30 47 76 30M42 53 90 36' stroke='#fff' stroke-opacity='.28' stroke-width='2.4' stroke-linecap='round'/>",
        // klin torty
        'slice' => $face('M10 54 80 68v28L10 80Z', $a, 'l') . $face('M80 68 110 48v27L80 96Z', $a, 'r')
            . "<path d='M10 62 80 77 110 56v5L80 82 10 67ZM10 72 80 88l30-21v3L80 91 10 75Z' fill='$b'/>"
            . "<path d='M80 68 110 48v27L80 96Z' fill='#000' opacity='.14'/>"
            . "<path d='M10 54 80 68 110 48v6q-4 4-7 2t-6 6-7 4-10 8q-5 2-8-2t-9 1-10-4-11 0-10-4-11-1-11-5Z' fill='$c'/>"
            . $face('M10 54 68 30q20 4 42 18L80 68Z', $c, 't') . "<path d='M26 52 70 34' stroke='#fff' stroke-opacity='.35' stroke-width='3' stroke-linecap='round'/>",
        'roll' => $oval(70, 62, 34, 32, $a, 'r') . "<path d='M54 30h16M54 94h16' stroke='$a' stroke-width='1'/>" . "<path d='M52 30h18v64H52z' fill='$a'/>" . $oval(52, 62, 34, 32, $c, 'l') . $oval(52, 62, 29, 27, $b)
            . "<path d='M52 62c0-6 9-6 9 1s-7 12-15 10-13-10-9-18 14-15 24-11 15 13 12 23' fill='none' stroke='$a' stroke-width='6' stroke-linecap='round'/>" . $oval(52, 62, 29, 27, 'url(#ck-t)')
            . "<path d='M44 33q18-6 34 4' stroke='#fff' stroke-opacity='.25' stroke-width='3' fill='none' stroke-linecap='round'/>",
        'ball' => $oval(60, 62, 34, 33, $a, 's') . cake_dots(40, 60, 60, 29, 27, 1.1, 'rgba(0,0,0,.28)', 17),
        // veterník: korpus, šľahačka, karamelový vrch
        'puff' => $face('M20 64c2 20 20 32 40 32s38-12 40-32Z', $a, 's')
            . "<path d='M16 63c5-9 11 3 17-5s11 5 18-2 12 6 19 0 12 2 18-2 16 1 16 7c-3 8-11 7-17 5-4 6-13 7-19 2-5 6-15 6-20 0-5 5-15 4-18-2-5 4-13 2-14-3Z' fill='$b'/>"
            . "<path d='M18 66q6 5 14 1M38 70q9 6 19 0M63 71q10 5 19-1M86 66q7 3 13-1' stroke='#d8bd8c' stroke-width='1.5' fill='none'/>"
            . $face('M24 55c0-19 16-31 36-31s36 12 36 31q-7 7-12-1-6 10-12 2-6 8-12 1-6 9-13 0-5 8-11-1-6 7-12-1Z', $c, 's')
            . "<path d='M36 40q10-11 27-9' stroke='#fff' stroke-opacity='.55' stroke-width='4' fill='none' stroke-linecap='round'/>",
        'ring' => $oval(60, 68, 42, 27, $a, 's')
            . "<path d='M19 62c3-14 19-24 41-24s38 10 41 24c-6 8-11-1-17 6s-11-1-17 5-12 0-18 1-9-7-16-5-9-3-14-7Z' fill='$b'/>"
            . $oval(60, 55, 40, 19, $a, 't') . $oval(60, 56, 15, 7.5, $a, 'r') . $oval(60, 58, 12, 5, '#7a4a1c')
            . "<path d='M28 52q10-12 32-12' stroke='$c' stroke-width='3' fill='none' stroke-linecap='round'/>",
        'bean' => "<g transform='rotate(34 60 60)'>" . $oval(60, 60, 28, 40, $a, 's') . "<path d='M64 24C44 38 74 54 58 66S46 86 56 97' fill='none' stroke='$b' stroke-width='7' stroke-linecap='round'/><path d='M68 27C51 40 78 54 63 68' fill='none' stroke='$c' stroke-width='1.6' opacity='.6'/></g>",
        'triangle' => $face('M42 40 74 24 108 68 76 90Z', $c, 'l') . $face('M12 82 42 40 76 90Z', $a, 'l')
            . "<path d='M21 77 43 47 68 85Z' fill='$b'/><path d='M29 74 43 55 59 80Z' fill='$a'/><path d='M36 72 43 63 51 76Z' fill='$b'/>"
            . "<path d='M12 82 42 40 76 90' fill='none' stroke='$c' stroke-width='5' stroke-linejoin='round' stroke-linecap='round'/><path d='M46 39 74 26' stroke='#fff' stroke-opacity='.3' stroke-width='3' stroke-linecap='round'/>",
        // dve polovice zlepené krémom
        'sandwich' => $oval(60, 77, 39, 19, $a, 'r') . $oval(60, 68, 36, 17, $b, 'l') . "<path d='M26 70q8 7 17 2t17 5 18-3 17-2' stroke='$b' stroke-width='5' fill='none' stroke-linecap='round'/>"
            . $oval(60, 56, 39, 20, $a, 'l') . $oval(60, 53, 34, 16, $c, 't') . cake_dots(30, 60, 53, 30, 13, .9, 'rgba(120,60,10,.4)', 41),
        'linzer' => $oval(60, 76, 40, 20, $a, 'r') . $oval(60, 69, 38, 18, $b) . $oval(60, 58, 40, 24, $a, 'l') . $oval(60, 56, 36, 21, $c, 't')
            . $oval(60, 57, 14, 8.500, $b, 't') . "<ellipse cx='60' cy='57' rx='14' ry='8.500' fill='none' stroke='$a' stroke-width='2.500'/><ellipse cx='55' cy='54' rx='4' ry='2' fill='#fff' opacity='.45'/>",
        'crescent' => $face('M18 50c-8 30 14 50 40 50 24 0 44-16 46-42-8-9-19-3-20 6-3 14-13 20-25 19-15-1-23-13-20-31-4-9-17-9-21-2Z', $a, 's')
            . "<path d='M24 62c4 18 18 28 38 27M92 62c-3 12-10 19-19 22' stroke='$c' stroke-width='5' fill='none' stroke-linecap='round' opacity='.9'/><path d='M36 88l6-13M62 98l-2-14M88 84 77 74' stroke='$b' stroke-width='2.500' stroke-linecap='round' opacity='.7'/>",
        'cone' => $oval(60, 86, 33, 12, $b, 'r') . $face('M27 84c12-18 22-44 33-68 11 24 21 50 33 68-6 13-60 13-66 0Z', $a, 's')
            . "<path d='M47 46q14 9 27 0M37 66q22 13 46 0M30 80q30 14 60 0' stroke='$c' stroke-width='2.600' fill='none' stroke-linecap='round'/><circle cx='60' cy='18' r='6' fill='$c'/><circle cx='60' cy='18' r='6' fill='url(#ck-s)'/><path d='M50 56q5-13 8-24' stroke='#fff' stroke-opacity='.4' stroke-width='3' fill='none' stroke-linecap='round'/>",
        'potato' => $face('M19 66c0-20 18-33 42-33s40 13 40 30-17 31-42 31-40-11-40-28Z', $a, 's') . cake_dots(60, 60, 62, 34, 24, .9, 'rgba(50,25,8,.45)', 13)
            . "<g fill='$c'><ellipse cx='42' cy='56' rx='3.500' ry='2.600'/><ellipse cx='66' cy='47' rx='3' ry='2.200'/><ellipse cx='79' cy='65' rx='3.500' ry='2.400'/><ellipse cx='53' cy='76' rx='2.800' ry='2'/></g>",
        default => $oval(60, 60, 34, 34, $a, 's'),
    };

    // miesto ozdoby podľa tvaru
    [$x, $y] = match ($shape) { 'ball' => [60, 60], 'cube' => [60, 49], 'layers' => [60, 45], 'slice' => [68, 46], 'triangle' => [76, 55], 'sandwich' => [60, 53], 'linzer' => [60, 50], 'crescent' => [60, 82], 'ring' => [60, 50], default => [60, 50] };
    if ($deco === 'powder' && $shape === 'linzer') $y = 44;

    return '<svg viewBox="0 0 120 112" aria-hidden="true" focusable="false">' . $ground . $s . ($deco ? cake_deco($deco, $x, $y, $deco === 'drizzle' ? $b : $b, $c) : '') . '</svg>';
}
