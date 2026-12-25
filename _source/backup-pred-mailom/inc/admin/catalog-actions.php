<?php
declare(strict_types=1);
/** Ukladanie pizze, zákuskov, jedálneho lístka, denného menu, izieb a otváracích hodín (všetko do JSON v storage/) */
if (!function_exists('cfg')) { http_response_code(403); exit; }

$line = fn($v, int $max = 200): string => mb_substr(trim(preg_replace('/\s+/u', ' ', is_scalar($v) ? (string)$v : '') ?? ''), 0, $max);
$text = fn($v, int $max = 3000): string => mb_substr(trim(is_scalar($v) ? (string)$v : ''), 0, $max);
$lines = fn($v): array => array_values(array_filter(array_map(fn($x) => $line($x), preg_split('/\R/u', $text($v)) ?: []), 'strlen'));
$price = function ($v, string $what) use ($line): float {
    $s = str_replace([' ', '€', ','], ['', '', '.'], $line($v, 20));
    if (!is_numeric($s) || $s < 0 || $s > 10000) throw new RuntimeException('Skontrolujte cenu: ' . $what . '. Napíšte ju napríklad 7,50.');
    return round((float)$s, 2);
};
$rows = fn(string $k): array => array_values(array_filter((array)($_POST[$k] ?? []), 'is_array'));
$allergenNumbers = fn(): string => implode(', ', array_values(array_intersect(range(1, 14), array_map('intval', (array)($_POST['al'] ?? [])))));
// zlá fotka nesmie zahodiť vypísané údaje: uložia sa a chybu fotky len oznámime
$upload = function (string $slug, string $saved): void {
    try {
        if (($_FILES['photo']['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_NO_FILE) photo_store($slug, $_FILES['photo']);
        flash($saved);
    } catch (RuntimeException $ex) { flash($saved . ' Fotku sa však nepodarilo pridať: ' . $ex->getMessage(), false); }
};
// pri premenovaní ide fotka s položkou
$movePhoto = function (string $old, string $new): void {
    $m = $old !== $new ? img_meta($old) : null;
    if (!$m) return;
    store_update('images', function (array $all) use ($old, $new, $m) {
        $all[$new] = $m + ['file' => $old, 'dir' => '/assets/img/'];
        unset($all[$old]);
        return $all;
    });
};
// úprava existujúcej alebo nová položka v zozname; vráti [index, pôvodné meno]
$pick = function (array $list, string $name) use ($str): array {
    $id = $str('id');
    $i = $id === 'new' ? count($list) : (int)$id;
    if ($id !== 'new' && !isset($list[$i])) throw new RuntimeException('Položka už neexistuje.');
    foreach ($list as $k => $p) if ($k !== $i && mb_strtolower($p[0]) === mb_strtolower($name)) throw new RuntimeException('Položka s názvom „' . $name . '“ už existuje.');
    return [$i, $list[$i][0] ?? null];
};

switch ($action) {
    case 'pizza_save':
        $list = data('pizzas');
        $name = $line($_POST['name'] ?? '', 60);
        if ($name === '') throw new RuntimeException('Napíšte názov pizze.');
        [$i, $old] = $pick($list, $name);
        $list[$i] = [$name, (int)$str('weight'), $line($_POST['ingredients'] ?? '', 300), $price($_POST['price'] ?? '', $name),
            array_values(array_intersect(['maso', 'vege', 'more', 'syr'], (array)($_POST['cats'] ?? []))), $allergenNumbers()];
        store_write('data-pizzas', array_values($list));
        if ($old !== null) $movePhoto(pizza_photo($old), pizza_photo($name));
        $upload(pizza_photo($name), 'Pizza „' . $name . '“ je uložená a na webe.');
        go('?s=pizza');

    case 'pizza_delete':
        $list = data('pizzas'); $i = (int)$str('id');
        if (!isset($list[$i]) || count($list) < 2) throw new RuntimeException('Poslednú pizzu nie je možné zmazať.');
        $name = $list[$i][0]; unset($list[$i]);
        store_write('data-pizzas', array_values($list));
        flash('Pizza „' . $name . '“ je zmazaná.');
        go('?s=pizza');

    case 'cake_save':
        $list = data('cakes');
        $name = $line($_POST['name'] ?? '', 80);
        if ($name === '') throw new RuntimeException('Napíšte názov zákuska.');
        [$i, $old] = $pick($list, $name);
        $group = in_array($str('group'), ['rezy', 'drobne', 'pecivo'], true) ? $str('group') : 'rezy';
        $list[$i] = [$name, (int)$str('weight'), $price($_POST['price'] ?? '', $name), max(1, min(3, (int)$str('life'))), $group];
        $info = [
            'taste' => $line($_POST['taste'] ?? '', 300), 'ingredients' => $text($_POST['ingredients'] ?? '', 800),
            'allergens' => array_values(array_intersect(array_keys(allergen_names()), (array)($_POST['allergens'] ?? []))),
            'verified' => !empty($_POST['verified']),
        ];
        store_write('data-cakes', array_values($list));
        store_update('cakes', function (array $all) use ($old, $name, $info) { if ($old !== null) unset($all[$old]); $all[$name] = $info; return $all; });
        if ($old !== null) $movePhoto(cake_photo($old), cake_photo($name));
        $upload(cake_photo($name), 'Zákusok „' . $name . '“ je uložený a na webe.');
        go('?s=zakusky');

    case 'cake_delete':
        $list = data('cakes'); $i = (int)$str('id');
        if (!isset($list[$i]) || count($list) < 2) throw new RuntimeException('Posledný zákusok nie je možné zmazať.');
        $name = $list[$i][0]; unset($list[$i]);
        store_write('data-cakes', array_values($list));
        flash('Zákusok „' . $name . '“ je zmazaný.');
        go('?s=zakusky');

    case 'card_category':
        $card = data('menu-card');
        $group = $str('group');
        if (!isset($card['groups'][$group])) throw new RuntimeException('Neznáma časť lístka.');
        $cat = $str('cat') === 'new' ? 'k' . bin2hex(random_bytes(4)) : $str('cat');
        if (!empty($_POST['delete'])) {
            unset($card['groups'][$group][1][$cat]);
            store_write('data-menu-card', $card);
            flash('Kategória je zmazaná.');
            go('?s=listok');
        }
        $title = $line($_POST['title'] ?? '', 60);
        if ($title === '') throw new RuntimeException('Napíšte názov kategórie.');
        if (($_POST['end'] ?? '') !== '1') throw new RuntimeException('Formulár neprišiel celý, nič sa neuložilo.');
        $items = [];
        foreach ($rows('rows') as $r) {
            $name = $line($r['name'] ?? '', 250);
            if ($name === '') continue;
            $items[] = [$line($r['amount'] ?? '', 30), $name, $price($r['price'] ?? '', $name), $line($r['al'] ?? '', 40)];
        }
        $card['groups'][$group][1][$cat] = [$title, $items];
        store_write('data-menu-card', $card);
        flash('Kategória „' . $title . '“ je uložená a na webe.');
        go('?s=listok#k-' . $cat);

    case 'card_info':
        $card = data('menu-card');
        $card['valid'] = $line($_POST['valid'] ?? '', 40);
        $card['notes'] = $lines($_POST['notes'] ?? '');
        store_write('data-menu-card', $card);
        flash('Uložené a na webe.');
        go('?s=listok');

    case 'daily_text':
        $out = [];
        foreach (['Pondelok', 'Utorok', 'Streda', 'Štvrtok', 'Piatok', 'Sobota'] as $n => $day) {
            $dishes = [];
            foreach (['soup' => 'Polievka: ', 'day' => ''] as $field => $mark)
            foreach (array_values(array_filter((array)($_POST[$field][$n] ?? []), 'is_array')) as $r) {
                $name = str_replace('|', '/', $line($r['name'] ?? ''));
                if ($name === '') continue;
                $al = str_replace('|', '', $line($r['al'] ?? '', 40));
                $dishes[] = $mark . trim($line($r['amount'] ?? '', 20) . ' ' . $name) . ($al !== '' ? ' | ' . $al : '');
            }
            if ($dishes) array_push($out, $day, ...$dishes);
        }
        if (($_POST['end'] ?? '') !== '1') throw new RuntimeException('Formulár neprišiel celý, nič sa neuložilo.');
        $valid = $line($_POST['valid'] ?? '', 80);
        $menuPrice = $line($_POST['price'] ?? '', 20) === '' ? '' : $price($_POST['price'], 'denné menu');
        store_update('menus', function (array $all) use ($out, $valid, $menuPrice) {
            $all['daily']['text'] = implode("\n", $out);
            $all['daily']['valid'] = $valid;
            $all['daily']['price'] = $menuPrice;
            return $all;
        });
        flash('Denné menu je uložené a na webe.');
        go('?s=menu');

    case 'room_save':
        $d = data('rooms');
        $name = $line($_POST['name'] ?? '', 60);
        if ($name === '') throw new RuntimeException('Napíšte názov izby.');
        $key = $str('id');
        $new = $key === 'new';
        if ($new) {
            $base = preg_replace('/^izba-/', '', substr(pizza_photo($name), 5)) ?: 'nova';
            if (str_starts_with($base, 'ina-') || ctype_digit($base)) $base = 'izba-' . $base;
            for ($key = $base, $n = 2; isset($d['rooms'][$key]); $n++) $key = $base . '-' . $n;
        } elseif (!isset($d['rooms'][$key])) throw new RuntimeException('Izba už neexistuje.');
        $prices = [];
        foreach ($rows('prices') as $r) {
            $label = $line($r['label'] ?? '', 60);
            if ($label !== '') $prices[] = [$label, $price($r['price'] ?? '', $label)];
        }
        if (!$prices) throw new RuntimeException('Pridajte aspoň jednu cenu izby.');
        $old = $d['rooms'][$key] ?? ['slug' => 'izba-' . $key, 'gallery' => []];
        $gallery = array_values(array_diff($old['gallery'], (array)($_POST['remove'] ?? [])));
        foreach ((array)($_FILES['photos']['error'] ?? []) as $n => $err) {
            if ($err === UPLOAD_ERR_NO_FILE) continue;
            $slug = 'room-' . bin2hex(random_bytes(5));
            try { photo_store($slug, ['error' => $err, 'tmp_name' => $_FILES['photos']['tmp_name'][$n]]); $gallery[] = $slug; }
            catch (RuntimeException $ex) { $photoError = $ex->getMessage(); }
        }
        if (!$gallery) $gallery = ['budova'];
        $main = $str('main');
        if (in_array($main, $gallery, true)) $gallery = array_merge([$main], array_values(array_diff($gallery, [$main])));
        $d['rooms'][$key] = [
            'slug' => $old['slug'], 'name' => $name, 'tag' => $line($_POST['tag'] ?? '', 60), 'short' => $line($_POST['short'] ?? '', 200),
            'from' => min(array_column($prices, 1)), 'image' => $gallery[0], 'gallery' => $gallery,
            'beds' => $line($_POST['beds'] ?? '', 80), 'guests' => $line($_POST['guests'] ?? '', 40),
            'lead' => $line($_POST['lead'] ?? '', 400), 'text' => $lines($_POST['text'] ?? ''),
            'amenities' => $lines($_POST['amenities'] ?? ''), 'bathroom' => $lines($_POST['bathroom'] ?? ''), 'prices' => $prices,
        ];
        store_write('data-rooms', $d);
        flash($name . ': uložené a na webe.' . (isset($photoError) ? ' Niektorú fotku sa nepodarilo pridať: ' . $photoError : ''), !isset($photoError));
        go('?s=izby');

    case 'room_delete':
        $d = data('rooms');
        if (count($d['rooms']) < 2) throw new RuntimeException('Poslednú izbu nie je možné zmazať.');
        unset($d['rooms'][$str('id')]);
        store_write('data-rooms', $d);
        flash('Izba je zmazaná.');
        go('?s=izby');

    case 'stay_save':
        $d = data('rooms');
        $other = []; $extras = [];
        foreach ($rows('other') as $r) {
            $name = $line($r['name'] ?? '', 60);
            if ($name !== '') $other[] = [$name, $price($r['price'] ?? '', $name), $line($r['desc'] ?? '', 80)];
        }
        foreach ($rows('extras') as $r) {
            $name = $line($r['name'] ?? '', 80);
            if ($name !== '') $extras[] = [$name, $line($r['price'] ?? '', 30)];
        }
        $d['other'] = $other; $d['extras'] = $extras;
        $d['cancellation'] = $text($_POST['cancellation'] ?? '', 800);
        store_write('data-rooms', $d);
        flash('Cenník a storno podmienky sú uložené.');
        go('?s=izby');

    case 'occupancy':
        $on = $str('on') === '1';
        $until = preg_match('/^\d{4}-\d\d-\d\d$/', $str('until')) ? $str('until') : '';
        $set = ['full' => ['on' => $on, 'until' => $on ? $until : '', 'note' => $on ? $line($_POST['note'] ?? '') : '']];
        store_update('settings', fn(array $all) => array_merge($all, $set));
        flash($on ? 'Rezervácie sú vypnuté. Na webe je oznam, že izby sú plné.' : 'Rezervácie sú znova zapnuté.');
        go($str('back') === 'izby' ? '?s=izby' : '');

    case 'hours':
        $time = function ($v) { if (!preg_match('/^([01]\d|2[0-3]):[0-5]\d$/', (string)$v)) throw new RuntimeException('Skontrolujte časy (napr. 08:30).'); return $v; };
        $hours = [];
        foreach (['reception', 'restaurant'] as $k) for ($n = 1; $n <= 7; $n++) {
            $r = (array)($_POST['h'][$k][$n] ?? []);
            $hours[$k][$n] = !empty($r['closed']) ? null : [$time($r['from'] ?? ''), $time($r['to'] ?? '')];
        }
        $set = ['hours' => $hours, 'breakfast' => [$time($_POST['b_from'] ?? ''), $time($_POST['b_to'] ?? '')], 'check_in' => $time($_POST['check_in'] ?? ''), 'check_out' => $time($_POST['check_out'] ?? '')];
        store_update('settings', fn(array $all) => array_merge($all, $set));
        flash('Otváracie hodiny sú uložené.');
        go('?s=nastavenia');
}
