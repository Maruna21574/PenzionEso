<?php
declare(strict_types=1);
/**
 * Spracovanie formulárov (kontakt, rezervácia, kariéra).
 * Odpovedá JSON-om pre fetch() a presmerovaním pre klasické odoslanie bez JS.
 * Ochrana: podpísaný token + minimálny čas, honeypot, limit na IP, validácia.
 */
if (!function_exists('cfg')) { http_response_code(403); exit; }

$wantsJson = str_contains($_SERVER['HTTP_ACCEPT'] ?? '', 'application/json');
function respond(bool $ok, string $msg, int $code = 200): never
{
    global $wantsJson;
    http_response_code($code);
    if ($wantsJson) {
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode(['ok' => $ok, 'message' => $msg], JSON_UNESCAPED_UNICODE);
    } else {
        header('Content-Type: text/html; charset=utf-8');
        $back = e($_SERVER['HTTP_REFERER'] ?? '/');
        echo '<!DOCTYPE html><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>' . ($ok ? 'Ďakujeme' : 'Chyba') . '</title>'
           . '<body style="font-family:system-ui;max-width:32rem;margin:15vh auto;padding:1rem;text-align:center"><h1>' . ($ok ? 'Ďakujeme!' : 'Ups…') . '</h1><p>' . e($msg) . '</p><p><a href="' . $back . '">Späť</a></p></body>';
    }
    exit;
}

if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') respond(false, 'Neplatná požiadavka.', 405);

// Honeypot – boti vypĺňajú skryté pole. Tvárime sa, že sa podarilo.
if (trim((string)($_POST['website'] ?? '')) !== '') respond(true, 'Správa bola odoslaná.');

if (!form_token_ok((string)($_POST['token'] ?? ''))) {
    respond(false, 'Platnosť formulára vypršala alebo bol odoslaný príliš rýchlo. Obnovte stránku a skúste to znova.', 400);
}

// Limit: max. 6 odoslaní za hodinu z jednej IP
$dir = rtrim(storage_path(), '/');
$ipHash = hash('sha256', ($_SERVER['REMOTE_ADDR'] ?? '') . cfg('secret'));
$rl = $dir . '/rl-' . substr($ipHash, 0, 16) . '.json';
$hits = is_file($rl) ? (json_decode((string)file_get_contents($rl), true) ?: []) : [];
$hits = array_values(array_filter($hits, fn($t) => $t > time() - 3600));
if (count($hits) >= 6) respond(false, 'Príliš veľa správ za krátky čas. Skúste to neskôr alebo nám zavolajte.', 429);

$clean = fn(string $k, int $max = 2000): string => trim(mb_substr(preg_replace('/[\x00-\x08\x0B\x0C\x0E-\x1F]/', '', (string)($_POST[$k] ?? '')), 0, $max));
$type  = in_array($_POST['type'] ?? '', ['kontakt', 'rezervacia', 'kariera', 'torta', 'krabicka'], true) ? $_POST['type'] : 'kontakt';
$name  = $clean('name', 120);
$email = $clean('email', 160);
$phone = $clean('phone', 40);
$msg   = $clean('message', 4000);

$errors = [];
if (mb_strlen($name) < 2) $errors[] = 'Zadajte svoje meno.';
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Zadajte platný e-mail.';
if (empty($_POST['consent'])) $errors[] = 'Potvrďte súhlas so spracovaním osobných údajov.';
if ($type === 'kontakt' && mb_strlen($msg) < 5) $errors[] = 'Napíšte nám správu.';
if ($phone !== '' && !preg_match('/^[0-9 +().\/-]{6,40}$/', $phone)) $errors[] = 'Telefónne číslo má neplatný formát.';
if (preg_match('/[\r\n]/', $name . $email)) $errors[] = 'Neplatné údaje.';
if (preg_match_all('#https?://#i', $msg) > 2) $errors[] = 'Správa obsahuje príliš veľa odkazov.';

$lines = [];
if ($type === 'rezervacia') {
    $from = $clean('from', 10); $to = $clean('to', 10);
    $d1 = DateTime::createFromFormat('Y-m-d', $from); $d2 = DateTime::createFromFormat('Y-m-d', $to);
    if (!$d1 || !$d2 || $d2 <= $d1) $errors[] = 'Skontrolujte dátum príchodu a odchodu.';
    if ($phone === '') $errors[] = 'Zadajte telefón.';
    $extras = array_map(fn($x) => mb_substr(strip_tags((string)$x), 0, 60), array_slice((array)($_POST['extra'] ?? []), 0, 6));
    $lines = [
        'Izba'          => $clean('room', 40),
        'Príchod'       => $d1 ? $d1->format('d.m.Y') : '',
        'Odchod'        => $d2 ? $d2->format('d.m.Y') : '',
        'Počet hostí'   => $clean('guests', 3),
        'Doplnkové služby' => $extras ? implode(', ', $extras) : '–',
        'Odhad ceny'    => $clean('estimate', 40) ?: '–',
    ];
}
// objednávky z cukrárne: termín aspoň 2 dni vopred
$extraBlock = '';
if ($type === 'torta' || $type === 'krabicka') {
    $day = DateTime::createFromFormat('!Y-m-d', $clean('date', 10), new DateTimeZone('Europe/Bratislava'));
    if (!$day || $day < new DateTime('today +2 days', new DateTimeZone('Europe/Bratislava'))) $errors[] = 'Vyberte termín aspoň 2 dni vopred.';
    if ($phone === '') $errors[] = 'Zadajte telefón.';
}
if ($type === 'torta') {
    if (mb_strlen($msg) < 5) $errors[] = 'Napíšte, čo si predstavujete.';
    $lines = [
        'Príležitosť' => $clean('occasion', 30) ?: '–',
        'Termín'      => $day ? $day->format('d.m.Y') : '',
        'Počet osôb'  => $clean('people', 5) ?: '–',
    ];
}
if ($type === 'krabicka') {
    // ceny a názvy sa berú zo servera, z formulára len počty
    $cakes = data('cakes');
    $pieces = 0; $total = 0.0;
    foreach ((array)($_POST['items'] ?? []) as $i => $qty) {
        $qty = min(99, max(0, (int)(is_scalar($qty) ? $qty : 0)));
        if (!$qty || !isset($cakes[$i])) continue;
        [$cake, , $price] = $cakes[$i];
        $pieces += $qty; $total += $qty * $price;
        $extraBlock .= str_pad($qty . '×', 6, ' ') . $cake . '  (' . money($price) . ' / ks) = ' . money($qty * $price) . "\n";
    }
    if (!$pieces) $errors[] = 'Krabička je prázdna.';
    if ($pieces > 300) $errors[] = 'Pri takom množstve nám prosím zavolajte.';
    $size = in_array((int)($_POST['box'] ?? 6), [6, 12, 24], true) ? (int)$_POST['box'] : 6;
    $lines = [
        'Vyzdvihnutie' => $day ? $day->format('d.m.Y') : '',
        'Krabička'     => ($pieces > $size ? (int)ceil($pieces / $size) . '× ' : '') . $size . ' ks',
        'Počet kusov'  => (string)$pieces,
        'Cena spolu'   => money($total),
    ];
    $extraBlock = "\nObjednané zákusky:\n" . $extraBlock;
}
if ($errors) respond(false, implode(' ', $errors), 422);

$subjects = ['kontakt' => 'Správa z webu', 'rezervacia' => 'Dopyt na ubytovanie', 'kariera' => 'Reakcia na pracovnú ponuku', 'torta' => 'Objednávka zákuskov / torty', 'krabicka' => 'Objednávka krabičky zákuskov'];
$subject = $subjects[$type] . ' – ' . $name;

$body  = $subjects[$type] . " (penzioneso.sk)\n" . str_repeat('=', 40) . "\n\n";
$body .= "Meno:    $name\nE-mail:  $email\nTelefón: " . ($phone ?: '–') . "\n";
foreach ($lines as $k => $v) $body .= $k . ':' . str_repeat(' ', max(1, 18 - mb_strlen($k . ':'))) . $v . "\n";
$body .= $extraBlock;
$body .= "\nSpráva:\n" . ($msg ?: '–') . "\n\n--\nOdoslané " . date('d.m.Y H:i') . " z " . abs_url('/');

$encSubject = '=?UTF-8?B?' . base64_encode($subject) . '?=';
$headers = [
    'From: ' . cfg('name') . ' web <' . cfg('mail_from') . '>',
    'Reply-To: ' . $email,
    'MIME-Version: 1.0',
    'Content-Type: text/plain; charset=UTF-8',
    'Content-Transfer-Encoding: 8bit',
    'X-Mailer: PenzionEso-web',
];
$sent = @mail(cfg('mail_to'), $encSubject, $body, implode("\r\n", $headers), '-f' . cfg('mail_from'));

// Záloha: každú správu uložíme aj do súboru, aby sa nestratila pri výpadku pošty
@file_put_contents($dir . '/messages.log', '[' . date('c') . '] ' . ($sent ? 'MAIL_OK' : 'MAIL_FAIL') . "\n" . $body . "\n\n", FILE_APPEND | LOCK_EX);
// údaje staršie ako 12 mesiacov zmažeme zo zálohy, staré odtlačky IP tiež
if (is_file($dir . '/messages.log')) {
    $old = time() - 365 * 86400;
    $blocks = preg_split('/(?=^\[\d{4}-\d\d-\d\dT)/m', (string)file_get_contents($dir . '/messages.log'), -1, PREG_SPLIT_NO_EMPTY);
    $keep = array_filter($blocks, fn($b) => (strtotime(substr($b, 1, 25)) ?: time()) > $old);
    if (count($keep) < count($blocks)) @file_put_contents($dir . '/messages.log', implode('', $keep), LOCK_EX);
}
foreach (glob($dir . '/rl-*.json') ?: [] as $f) if (filemtime($f) < time() - 2 * 86400) @unlink($f);
$hits[] = time();
@file_put_contents($rl, json_encode($hits), LOCK_EX);

if (!$sent && !is_file($dir . '/messages.log')) respond(false, 'Správu sa nepodarilo odoslať. Zavolajte nám prosím na ' . cfg('phone') . '.', 500);

respond(true, match ($type) {
    'rezervacia' => 'Ďakujeme! Vašu rezerváciu sme prijali. Potvrdenie vám pošleme e-mailom alebo telefonicky.',
    'torta', 'krabicka' => 'Ďakujeme! Objednávku sme prijali a potvrdíme vám ju telefonicky alebo e-mailom.',
    default => 'Ďakujeme! Správu sme prijali a čoskoro sa vám ozveme.',
});
