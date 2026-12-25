<?php
declare(strict_types=1);
/**
 * Úprava textov bez zásahu do šablón.
 * Hotové HTML sa rozdelí na značky a texty; texty, ktoré klient v administrácii
 * zmenil, sa vymenia. Kľúčom je pôvodný text, rozsah je stránka alebo „common“
 * (hlavička, päta).
 */

/** Stránky, ktoré sa dajú upravovať: rozsah => [názov, adresa] */
function editable_pages(): array
{
    $rooms = [];
    foreach (data('rooms')['rooms'] as $r) $rooms['ubytovanie/' . $r['slug']] = [$r['name'], 'ubytovanie/' . $r['slug']];
    return $rooms + [
        'home'                     => ['Úvodná stránka', ''],
        'ubytovanie'               => ['Ubytovanie', 'ubytovanie'],
        'restauracia'              => ['Reštaurácia', 'restauracia'],
        'pizzeria'                 => ['Pizzeria', 'pizzeria'],
        'cukraren'                 => ['Cukráreň', 'cukraren'],
        'relax-a-sport'            => ['Relax a šport', 'relax-a-sport'],
        'galeria'                  => ['Galéria', 'galeria'],
        'rezervacia'               => ['Rezervácia', 'rezervacia'],
        'recenzie'                 => ['Recenzie', 'recenzie'],
        'kontakt'                  => ['Kontakt', 'kontakt'],
        'kariera'                  => ['Kariéra', 'kariera'],
        'ochrana-osobnych-udajov'  => ['Ochrana osobných údajov', 'ochrana-osobnych-udajov'],
        'obchodne-podmienky'       => ['Obchodné podmienky', 'obchodne-podmienky'],
        'cookies'                  => ['Cookies', 'cookies'],
        'ubytovanie-sluzobne-cesty' => ['Služobné cesty', 'ubytovanie-sluzobne-cesty'],
        'rodinna-dovolenka'        => ['Rodinná dovolenka', 'rodinna-dovolenka'],
        'oslavy-a-svadby'          => ['Oslavy a svadby', 'oslavy-a-svadby'],
        'cennik-zakuskov'          => ['Cenník zákuskov', 'cennik-zakuskov'],
        'caste-otazky'             => ['Časté otázky', 'caste-otazky'],
        'common'                   => ['Menu a päta (všetky stránky)', ''],
    ];
}

/**
 * Prejde HTML a pre každý upraviteľný text zavolá $fn(rozsah, kľúč, značka, sekcia).
 * Ak $fn vráti reťazec, text sa ním nahradí.
 */
function walk_texts(string $html, string $page, callable $fn): string
{
    $re = '~(<!--.*?-->|<script\b.*?</script>|<style\b.*?</style>|<svg\b.*?</svg>|<select\b.*?</select>|<textarea\b.*?</textarea>|<[/!]?[a-zA-Z-](?:[^>"\']|"[^"]*"|\'[^\']*\')*>)~s';
    $parts = preg_split($re, $html, -1, PREG_SPLIT_DELIM_CAPTURE);
    if ($parts === false) return $html;
    $void = ['area','base','br','col','embed','hr','img','input','link','meta','source','track','wbr'];
    $stack = [];          // [značka, preskočiť, v <main>]
    $section = 0;
    foreach ($parts as $i => $part) {
        if ($i % 2) {
            if (preg_match('~^</([a-zA-Z0-9-]+)~', $part, $m)) {
                $tag = strtolower($m[1]);
                for ($k = count($stack) - 1; $k >= 0; $k--) {
                    if ($stack[$k][0] === $tag) { array_splice($stack, $k); break; }
                }
            } elseif (preg_match('~^<([a-zA-Z][a-zA-Z0-9-]*)~', $part, $m)) {
                $tag = strtolower($m[1]);
                if (in_array($tag, $void, true) || in_array($tag, ['script','style','svg','select','textarea'], true) || substr($part, -2) === '/>') continue;
                $top = end($stack) ?: [null, false, false];
                $skip = $top[1] || $tag === 'head'
                    || preg_match('~class="(?:[^"]*\s)?(rv|rv-dialog|hours|calc__total|open-badge|hp|form-status|crumbs|stars)(?:\s[^"]*)?"~', $part)
                    || preg_match('~\sdata-(noedit|out|count)\b~', $part);
                $main = $top[2] || $tag === 'main';
                if ($tag === 'section' && $main) $section++;
                $stack[] = [$tag, (bool)$skip, $main];
            }
            continue;
        }
        $top = end($stack);
        if (!$top || $top[1]) continue;
        $key = trim(preg_replace('/\s+/u', ' ', html_entity_decode($part, ENT_QUOTES | ENT_HTML5, 'UTF-8')) ?? '');
        if (mb_strlen($key) < 2 || !preg_match('/\p{L}|€/u', $key)) continue;
        $scope = $top[2] ? $page : 'common';
        $new = $fn($scope, $key, $top[0], $top[2] ? $section : 0);
        if (is_string($new)) {
            preg_match('/^(\s*).*?(\s*)$/su', $part, $w);
            $parts[$i] = ($w[1] ?? '') . e($new) . ($w[2] ?? '');
        }
    }
    return implode('', $parts);
}

function apply_texts(string $html, string $page): string
{
    $map = store_read('content');
    if (empty($map[$page]) && empty($map['common'])) return $html;
    return walk_texts($html, $page, fn($scope, $key) => $map[$scope][$key] ?? null);
}
