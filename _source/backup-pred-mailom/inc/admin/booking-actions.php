<?php
declare(strict_types=1);
/** Ukladanie rezervácií a zoznamu izieb (volá actions.php) */
if (!function_exists('cfg')) { http_response_code(403); exit; }

$calBack = function (string $date = '') use ($str): never {
    $v = $str('v') === 'mesiac' ? 'mesiac' : 'tyzden';
    $d = $date ?: $str('d');
    go('?s=kalendar&v=' . $v . (preg_match('/^\d{4}-\d\d-\d\d$/', $d) ? '&d=' . $d : ''));
};

if ($action === 'booking_delete') {
    $id = $str('id');
    store_update('bookings', fn(array $all) => array_values(array_filter($all, fn($b) => $b['id'] !== $id)));
    unset($_SESSION['booking_form']);
    flash('Rezervácia bola zrušená a izba je opäť voľná.');
    $calBack();
}

if ($action === 'booking_save') {
    $id = $str('id');
    $isDate = fn(string $s): bool => ($d = DateTime::createFromFormat('!Y-m-d', $s)) && $d->format('Y-m-d') === $s;
    $f = [
        'unit'   => (int)$str('unit'),
        'room'   => mb_substr($str('room'), 0, 80),
        'name'   => mb_substr($str('name'), 0, 120),
        'phone'  => mb_substr($str('phone'), 0, 40),
        'email'  => mb_substr($str('email'), 0, 160),
        'from'   => $str('from'),
        'to'     => $str('to'),
        'guests' => max(1, min(12, (int)$str('guests'))),
        'price'  => is_numeric($p = str_replace([',', ' ', '€'], ['.', '', ''], $str('price'))) ? round((float)$p, 2) : '',
        'note'   => mb_substr($str('note'), 0, 2000),
        'status' => $str('status') === 'new' ? 'new' : 'confirmed',
    ];
    // pri chybe sa vyplnené údaje nestratia
    $retry = function (string $msg) use ($f, $id, $str): never {
        $_SESSION['booking_form'] = $f;
        flash($msg, false);
        go('?s=kalendar&v=' . ($str('v') === 'mesiac' ? 'mesiac' : 'tyzden') . '&d=' . rawurlencode($str('d')) . ($id !== '' ? '&id=' . rawurlencode($id) : '&new=1'));
    };
    if (mb_strlen($f['name']) < 2) $retry('Napíšte meno hosťa.');
    if (!$isDate($f['from']) || !$isDate($f['to'])) $retry('Vyplňte dátum príchodu aj odchodu.');
    if ($f['to'] <= $f['from']) $retry('Odchod musí byť neskôr ako príchod.');
    if (booking_nights($f['from'], $f['to']) > 180) $retry('Pobyt je dlhší ako pol roka. Skontrolujte dátumy.');
    if ($f['unit'] && !in_array($f['unit'], array_column(units_all(), 'id'), true)) $retry('Táto izba neexistuje.');
    if ($f['email'] !== '' && !filter_var($f['email'], FILTER_VALIDATE_EMAIL)) $retry('E-mail nemá správny tvar.');

    $conflict = null;
    store_update('bookings', function (array $all) use ($f, $id, &$conflict) {
        // kontrola obsadenosti beží pod zámkom spolu so zápisom
        if ($conflict = booking_conflict($all, $f['unit'], $f['from'], $f['to'], $id)) return $all;
        $found = false;
        foreach ($all as $i => $b) if ($b['id'] === $id) { $all[$i] = array_merge($b, $f); $found = true; }
        if (!$found) $all[] = $f + ['id' => booking_id(), 'source' => 'admin', 'created' => date('c')];
        // pobyty staršie ako 12 mesiacov sa zmažú
        $old = date('Y-m-d', strtotime('-12 months'));
        return array_values(array_filter($all, fn($b) => $b['to'] >= $old));
    });
    if ($conflict) $retry('Táto izba je už v tom termíne obsadená: ' . $conflict['name'] . ' (' . day_label($conflict['from']) . ' – ' . day_label($conflict['to']) . '). Vyberte inú izbu alebo iný termín.');
    unset($_SESSION['booking_form']);

    $msg = 'Rezervácia je uložená.';
    if (!empty($_POST['notify']) && $f['email'] !== '' && $f['status'] === 'confirmed') {
        $unitName = '';
        foreach (units_all() as $u) if ($u['id'] === $f['unit']) $unitName = $u['name'];
        $rows = ['Izba' => $f['room'] ?: $unitName, 'Príchod' => date('d.m.Y', strtotime($f['from'])), 'Odchod' => date('d.m.Y', strtotime($f['to'])), 'Počet hostí' => (string)$f['guests']];
        if ($f['price'] !== '') $rows['Cena spolu'] = money($f['price']);
        $sent = send_mail($f['email'], 'Potvrdenie rezervácie – ' . cfg('name'), [
            'heading' => 'Rezervácia je potvrdená',
            'intro'   => "Dobrý deň,\nvašu rezerváciu potvrdzujeme. Tešíme sa na vás.",
            'rows'    => $rows,
            'note'    => 'Ak potrebujete niečo zmeniť, volajte ' . cfg('phone') . '.',
        ], cfg('email'));
        $msg .= $sent ? ' Hosťovi sme poslali potvrdenie e-mailom.' : ' E-mail hosťovi sa však nepodarilo odoslať, zavolajte mu.';
    }
    flash($msg);
    $calBack($f['from']);
}

if ($action === 'units_save') {
    $types = ['', 'Standard', 'Deluxe', 'Rodinná'];
    $old = units_all();
    $next = $old ? max(array_column($old, 'id')) + 1 : 1;
    $units = [];
    foreach ((array)($_POST['units'] ?? []) as $row) {
        $name = mb_substr(trim((string)($row['name'] ?? '')), 0, 40);
        if ($name === '') continue;
        $uid = (int)($row['id'] ?? 0);
        if (!$uid || isset($units[$uid])) $uid = $next++;
        $units[$uid] = ['id' => $uid, 'name' => $name, 'type' => in_array($row['type'] ?? '', $types, true) ? $row['type'] : ''];
    }
    if (!$units) throw new RuntimeException('Musí zostať aspoň jedna izba.');
    $gone = array_diff(array_column($old, 'id'), array_keys($units));
    $today = date('Y-m-d');
    foreach (bookings_all() as $b) if (in_array((int)$b['unit'], $gone, true) && $b['to'] > $today) {
        throw new RuntimeException('Izbu, ktorá má ešte rezervácie, nemožno zmazať. Najprv presuňte rezerváciu hosťa ' . $b['name'] . '.');
    }
    store_write('units', array_values($units));
    flash('Zoznam izieb je uložený.');
    go('?s=kalendar&izby=1');
}
