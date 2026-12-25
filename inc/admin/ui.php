<?php
declare(strict_types=1);
/** Pomocné kúsky formulárov administrácie */
if (!function_exists('cfg')) { http_response_code(403); exit; }

function adm_hidden(string $action, array $more = []): string
{
    $o = csrf_field() . '<input type="hidden" name="action" value="' . e($action) . '">';
    foreach ($more as $k => $v) $o .= '<input type="hidden" name="' . e($k) . '" value="' . e($v) . '">';
    return $o;
}

function adm_price($v): string { return $v === '' ? '' : str_replace('.', ',', number_format((float)$v, 2, '.', '')); }

/** Zoznam riadkov s tlačidlom „Pridať“. $fields: názov => [popis, typ šírky, nápoveda] */
function adm_rows(string $name, array $fields, array $rows, string $addLabel): void
{
    $row = function (string $i, array $v) use ($name, $fields) {
        echo '<div class="line">';
        foreach ($fields as $key => [$label, $size, $hint]) {
            echo '<label class="line__' . $size . '">' . e($label) . '<input type="text" name="' . e($name) . '[' . $i . '][' . e($key) . ']" value="' . e($v[$key] ?? '') . '" placeholder="' . e($hint) . '"></label>';
        }
        echo '<button type="button" class="btn btn--danger" data-remove>Zmazať riadok</button></div>';
    };
    echo '<div class="lines" data-rows><div data-list>';
    foreach (array_values($rows) as $i => $v) $row((string)$i, $v);
    echo '</div><template>'; $row('__i__', []); echo '</template>';
    echo '<button type="button" class="btn btn--add" data-add>+ ' . e($addLabel) . '</button></div>';
}

function adm_photo_field(string $slug): void
{
    echo '<div class="photo-field">';
    if ($slug !== '' && img_meta($slug)) echo '<img src="' . e(img_url($slug, 480)) . '" alt="">';
    echo '<label>Fotka (nepovinné) – vyberte z počítača alebo mobilu<input type="file" name="photo" accept="image/jpeg,image/png,image/webp" data-shrink></label></div>';
}

/** Jednotné čiarové ikony administrácie (24×24, farba podľa textu) */
function adm_icon(string $name): string
{
    static $p = [
        'home'     => '<path d="M3 11l9-7 9 7"/><path d="M5 10v10h14V10"/><path d="M10 20v-6h4v6"/>',
        'calendar' => '<rect x="3" y="5" width="18" height="16" rx="2"/><path d="M3 10h18M8 3v4M16 3v4"/>',
        'mail'     => '<rect x="3" y="5" width="18" height="14" rx="2"/><path d="M3 7l9 6 9-6"/>',
        'soup'     => '<path d="M4 11h16a8 8 0 0 1-16 0z"/><path d="M8 21h8M9 3c-1 1.5 1 2.500 0 4M14 3c-1 1.500 1 2.500 0 4"/>',
        'star'     => '<path d="M12 3.500l2.600 5.300 5.900.900-4.200 4.100 1 5.800-5.300-2.700-5.300 2.700 1-5.800-4.200-4.100 5.900-.900z"/>',
        'book'     => '<path d="M12 6c-2-1.500-5-2-8-1.500v14c3-.5 6 0 8 1.500 2-1.500 5-2 8-1.500v-14c-3-.500-6 0-8 1.500zM12 6v14"/>',
        'pizza'    => '<path d="M12 21L3.500 7a17 17 0 0 1 17 0z"/><circle cx="10" cy="10" r="1.200"/><circle cx="14.500" cy="11" r="1.200"/><circle cx="12" cy="15" r="1.200"/>',
        'cake'     => '<path d="M4 20v-7a2 2 0 0 1 2-2h12a2 2 0 0 1 2 2v7M3 20h18M4 15.500c2 1.500 3.500 1.500 5.300 0 1.800 1.500 3.600 1.500 5.400 0 1.800 1.500 3.300 1.500 5.300 0M12 11V7M12 4.500v.100"/>',
        'bed'      => '<path d="M3 19V6M3 15h18v4M21 15v-3a3 3 0 0 0-3-3h-7v6"/><circle cx="7" cy="11" r="2"/>',
        'image'    => '<rect x="3" y="4" width="18" height="16" rx="2"/><circle cx="9" cy="10" r="1.600"/><path d="M21 16l-5-5-9 9"/>',
        'text'     => '<path d="M4 20h4L19 9l-4-4L4 16zM13.500 6.500l4 4"/>',
        'settings' => '<circle cx="12" cy="12" r="9"/><path d="M12 7v5l3.500 2"/>',
        'external' => '<path d="M14 4h6v6M20 4l-9 9M19 14v5a1 1 0 0 1-1 1H5a1 1 0 0 1-1-1V6a1 1 0 0 1 1-1h5"/>',
        'logout'   => '<path d="M15 4h4a1 1 0 0 1 1 1v14a1 1 0 0 1-1 1h-4M10 16l-4-4 4-4M6 12h10"/>',
        'plus'     => '<path d="M12 5v14M5 12h14"/>',
        'left'     => '<path d="M15 5l-7 7 7 7"/>',
        'right'    => '<path d="M9 5l7 7-7 7"/>',
        'menu'     => '<path d="M4 7h16M4 12h16M4 17h16"/>',
        'phone'    => '<path d="M5 4h4l2 5-2.500 1.500a12 12 0 0 0 5 5L15 13l5 2v4a1 1 0 0 1-1 1C11 20 4 13 4 5a1 1 0 0 1 1-1z"/>',
        'search'   => '<circle cx="11" cy="11" r="7"/><path d="M20 20l-4-4"/>',
        'print'    => '<path d="M7 9V3h10v6M7 18H4v-7a2 2 0 0 1 2-2h12a2 2 0 0 1 2 2v7h-3M7 15h10v6H7z"/>',
        'sliders'  => '<path d="M4 7h10M18 7h2M4 17h2M10 17h10"/><circle cx="16" cy="7" r="2"/><circle cx="8" cy="17" r="2"/>',
        'in'       => '<path d="M11 4h8v16h-8M4 12h11M11 8l4 4-4 4"/>',
        'out'      => '<path d="M13 4H5v16h8M9 12h11M16 8l4 4-4 4"/>',
        'inbox'    => '<path d="M4 13l2-8h12l2 8v6H4zM4 13h5l1 2h4l1-2h5"/>',
    ];
    return '<svg class="ic" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">' . ($p[$name] ?? '') . '</svg>';
}

/** Skloňovanie počtu: 1 položka, 2 položky, 5 položiek */
function adm_count(int $n, string $one, string $few, string $many): string
{
    return $n . ' ' . ($n === 1 ? $one : ($n >= 2 && $n <= 4 ? $few : $many));
}

/** Zrozumiteľný názov fotky z jej technického označenia */
function adm_photo_name(string $slug): string
{
    $known = ['budova' => 'Budova penziónu', 'jedlo-kuchyna' => 'Kuchyňa', 'jedlo-kuracie' => 'Kuracie jedlo', 'jedlo-obsluha' => 'Obsluha', 'jedlo-oslava' => 'Slávnostné prestieranie', 'jedlo-steak' => 'Steak', 'jedlo-stol' => 'Prestretý stôl',
        'okolie-bezky' => 'Bežky', 'okolie-certova-brana' => 'Čertova brána', 'okolie-cyklistika' => 'Cyklistika', 'okolie-hrebene' => 'Hrebene', 'okolie-lyziarske-stredisko' => 'Lyžiarske stredisko', 'okolie-lyzovanie' => 'Lyžovanie', 'okolie-martin-zima' => 'Martin v zime', 'okolie-skanzen' => 'Skanzen', 'okolie-turistika' => 'Turistika', 'okolie-wellness' => 'Wellness',
        'pizza-margherita' => 'Pizza Margherita', 'pizza-pec' => 'Pec na pizzu', 'pizza-syr' => 'Syrová pizza', 'torta-cokoladova' => 'Čokoládová torta', 'torta-malinova' => 'Malinová torta', 'torta-ovocna' => 'Ovocná torta',
        'zakusky-brownies' => 'Brownies', 'zakusky-cheesecake' => 'Cheesecake', 'zakusky-cokolada' => 'Čokoládový zákusok', 'zakusky-kremes' => 'Krémeš', 'zakusky-malina' => 'Malinový zákusok', 'zakusky-rezy' => 'Rezy'];
    if (isset($known[$slug])) return $known[$slug];
    if (preg_match('/^izba-(\d+)$/', $slug, $m)) return 'Izba – fotka ' . $m[1];
    return mb_strtoupper(mb_substr($slug, 0, 1)) . str_replace('-', ' ', mb_substr($slug, 1));
}

/** Políčko na rýchle hľadanie v dlhom zozname */
function adm_filter(string $label): void
{
    echo '<label class="find find--list">' . adm_icon('search') . '<input type="search" placeholder="' . e($label) . '" aria-label="' . e($label) . '" data-filter></label>';
}