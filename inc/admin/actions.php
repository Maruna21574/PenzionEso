<?php
declare(strict_types=1);
/** Spracovanie odoslaných formulárov administrácie (prihlásenie a CSRF už overil app.php) */

$str = fn(string $k): string => trim((string)($_POST[$k] ?? ''));

require __DIR__ . '/catalog-actions.php';
require __DIR__ . '/booking-actions.php';

switch ($action) {
    case 'logout':
        $_SESSION = [];
        session_destroy();
        go();

    case 'review':
        $id = $str('id'); $do = $str('do');
        $new = [
            'name' => mb_substr($str('name'), 0, 60), 'stars' => max(1, min(5, (int)$str('stars'))), 'text' => mb_substr($str('text'), 0, 1500),
            'source' => $str('source') === 'web' ? 'web' : 'google', 'translated' => !empty($_POST['translated']),
        ];
        if (in_array($do, ['add', 'save'], true) && (mb_strlen($new['name']) < 2 || mb_strlen($new['text']) < 3)) {
            flash('Vyplňte meno aj text recenzie.', false);
            go('?s=recenzie&f=' . rawurlencode($str('filter')));
        }
        store_update('reviews', function (array $all) use ($id, $do, $new) {
            if ($do === 'add') array_unshift($all, $new + ['id' => bin2hex(random_bytes(6)), 'status' => 'approved', 'date' => date('Y-m-d H:i')]);
            foreach ($all as $i => $r) {
                if ($r['id'] !== $id) continue;
                if ($do === 'delete') unset($all[$i]);
                elseif ($do === 'save') $all[$i] = array_merge($r, $new);
                elseif ($do === 'top') { unset($all[$i]); array_unshift($all, $r); }
                elseif (in_array($do, ['approved', 'hidden'], true)) $all[$i]['status'] = $do;
                break;
            }
            return array_values($all);
        }, reviews_seed());
        flash(['add' => 'Recenzia je pridaná a zverejnená.', 'save' => 'Zmeny sú uložené.', 'top' => 'Recenzia je na začiatku.', 'approved' => 'Recenzia je zverejnená.', 'hidden' => 'Recenzia je skrytá.', 'delete' => 'Recenzia bola zmazaná.'][$do] ?? 'Hotovo.');
        go('?s=recenzie&f=' . rawurlencode($str('filter')));

    case 'texts':
        $scope = $str('scope');
        if (!isset(editable_pages()[$scope])) throw new RuntimeException('Neznáma stránka.');
        // ak server formulár skrátil (max_input_vars), nič neukladáme
        if (($_POST['end'] ?? '') !== '1') throw new RuntimeException('Formulár neprišiel celý, nič sa neuložilo.');
        $orig = (array)($_POST['orig'] ?? []); $val = (array)($_POST['val'] ?? []);
        store_update('content', function (array $map) use ($scope, $orig, $val) {
            foreach ($orig as $i => $o) {
                $new = trim(preg_replace('/\s+/u', ' ', (string)($val[$i] ?? '')) ?? '');
                if ($new === '' || $new === $o) unset($map[$scope][$o]);
                else $map[$scope][$o] = mb_substr($new, 0, 4000);
            }
            if (empty($map[$scope])) unset($map[$scope]);
            return $map;
        });
        flash('Texty sú uložené a na webe.');
        go('?s=texty&p=' . rawurlencode($scope));

    case 'photo':
        photo_replace($str('slug'), $_FILES['photo'] ?? []);
        flash('Fotka je nahradená.');
        go('?s=fotky#f-' . rawurlencode($str('slug')));

    case 'photo_reset':
        photo_reset($str('slug'));
        flash('Vrátená pôvodná fotka.');
        go('?s=fotky#f-' . rawurlencode($str('slug')));

    case 'menu':
        $kind = $str('kind') === 'card' ? 'card' : 'daily';
        $old = menus()[$kind]['files'];
        $files = empty($_POST['remove']) ? menu_upload($kind, $_FILES['files'] ?? []) : [];
        if (!$files && empty($_POST['remove'])) throw new RuntimeException('Najprv vyberte súbor.');
        store_update('menus', function (array $all) use ($kind, $files) { $all[$kind]['files'] = $files; return $all; });
        foreach ($old as $f) @unlink(__DIR__ . '/../../assets/uploads/menu/' . basename($f));
        flash('Uložené a na webe.');
        go($kind === 'card' ? '?s=listok' : '?s=menu');

    case 'contacts':
        $set = ['phone' => $str('phone'), 'mobile' => $str('mobile'), 'email' => $str('email')];
        foreach (['phone', 'mobile'] as $k) {
            if (!preg_match('~^\+?[0-9 /()-]{8,20}$~', $set[$k])) throw new RuntimeException('Telefónne číslo má neplatný formát.');
            $d = preg_replace('~[^0-9+]~', '', $set[$k]);
            $set[$k . '_intl'] = str_starts_with($d, '+') ? $d : '+421' . ltrim($d, '0');
        }
        if (!filter_var($set['email'], FILTER_VALIDATE_EMAIL)) throw new RuntimeException('E-mail má neplatný formát.');
        store_update('settings', fn(array $all) => array_merge($all, $set));
        flash('Kontakty sú uložené.');
        go('?s=nastavenia');

    case 'password':
        if (!password_verify((string)($_POST['current'] ?? ''), $admin['hash'])) throw new RuntimeException('Súčasné heslo nie je správne.');
        $pw = (string)($_POST['password'] ?? '');
        if (mb_strlen($pw) < 10) throw new RuntimeException('Nové heslo musí mať aspoň 10 znakov.');
        if ($pw !== (string)($_POST['password2'] ?? '')) throw new RuntimeException('Nové heslá sa nezhodujú.');
        store_write('admin', ['user' => $admin['user'] ?? '', 'hash' => password_hash($pw, PASSWORD_DEFAULT)]);
        session_regenerate_id(true);
        flash('Heslo je zmenené.');
        go('?s=nastavenia');
}
go();

/* ---------- fotky ---------- */
function photo_delete_files(array $m): void
{
    foreach ($m['widths'] as $w) @unlink(__DIR__ . '/../../assets/uploads/' . $m['file'] . '-' . (int)$w . '.webp');
}

function photo_reset(string $slug): void
{
    store_update('images', function (array $all) use ($slug) {
        if (isset($all[$slug])) { photo_delete_files($all[$slug]); unset($all[$slug]); }
        return $all;
    });
}

/** Overí obrázok, znovu ho vykreslí cez GD a uloží vo viacerých veľkostiach ako WebP */
function photo_replace(string $slug, array $file): void
{
    if (!isset(photo_slots()[$slug])) throw new RuntimeException('Neznáma fotka.');
    photo_store($slug, $file);
}

/** Spracuje nahratý obrázok a uloží ho pod daným označením */
function photo_store(string $slug, array $file): void
{
    if (($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK || !is_uploaded_file($file['tmp_name'])) throw new RuntimeException('Súbor sa nenahral. Vyberte menšiu fotku a skúste znova.');
    $info = @getimagesize($file['tmp_name']);
    if (!$info || !in_array($info[2], [IMAGETYPE_JPEG, IMAGETYPE_PNG, IMAGETYPE_WEBP], true)) throw new RuntimeException('Nahrajte fotku vo formáte JPG, PNG alebo WebP.');
    if ($info[0] < 250 || $info[0] * $info[1] > 40_000_000) throw new RuntimeException('Fotka musí byť široká aspoň 250 px a mať najviac 40 megapixelov.');
    $src = @imagecreatefromstring((string)file_get_contents($file['tmp_name']));
    if (!$src) throw new RuntimeException('Fotku sa nepodarilo spracovať.');
    imagepalettetotruecolor($src);
    $w = imagesx($src); $h = imagesy($src);
    $max = min($w, 2400);
    $widths = array_values(array_unique(array_merge(array_filter([480, 800, 1200], fn($x) => $x < $max), [$max])));
    $dir = __DIR__ . '/../../assets/uploads';
    if (!is_dir($dir) && !mkdir($dir, 0755, true)) throw new RuntimeException('Priečinok assets/uploads nie je zapisovateľný.');
    $name = $slug . '-' . bin2hex(random_bytes(4));
    foreach ($widths as $x) {
        $dst = imagescale($src, $x, (int)round($h * $x / $w), IMG_BICUBIC);
        imagesavealpha($dst, true);
        if (!imagewebp($dst, "$dir/$name-$x.webp", 82)) throw new RuntimeException('Fotku sa nepodarilo uložiť.');
    }
    store_update('images', function (array $all) use ($slug, $name, $widths, $max, $w, $h) {
        if (isset($all[$slug])) photo_delete_files($all[$slug]);
        $all[$slug] = ['file' => $name, 'widths' => $widths, 'w' => $max, 'h' => (int)round($h * $max / $w), 'dir' => '/assets/uploads/'];
        return $all;
    });
}

/* ---------- denné menu a jedálny lístok ---------- */
/** Uloží nahrané strany; obrázky znovu vykreslí cez GD, PDF skopíruje. @return string[] názvy súborov */
function menu_upload(string $kind, array $in): array
{
    $list = [];
    foreach ((array)($in['error'] ?? []) as $i => $err) {
        if ($err === UPLOAD_ERR_NO_FILE) continue;
        if ($err === UPLOAD_ERR_INI_SIZE || $err === UPLOAD_ERR_FORM_SIZE) throw new RuntimeException('Súbor je príliš veľký. Najviac ' . ini_get('upload_max_filesize') . '.');
        $tmp = $in['tmp_name'][$i];
        if ($err !== UPLOAD_ERR_OK || !is_uploaded_file($tmp)) throw new RuntimeException('Súbor sa nepodarilo nahrať.');
        $type = (new finfo(FILEINFO_MIME_TYPE))->file($tmp);
        if (!in_array($type, ['application/pdf', 'image/jpeg', 'image/png', 'image/webp'], true)) throw new RuntimeException('Povolené sú len JPG, PNG, WebP a PDF.');
        $list[] = [$tmp, $type];
    }
    if (count($list) > 10) throw new RuntimeException('Najviac 10 súborov naraz.');
    $dir = __DIR__ . '/../../assets/uploads/menu/';
    if ($list && !is_dir($dir)) mkdir($dir, 0755, true);
    $out = [];
    foreach ($list as [$tmp, $type]) {
        $name = $kind . '-' . bin2hex(random_bytes(6));
        if ($type === 'application/pdf') {
            if (!move_uploaded_file($tmp, $dir . $name . '.pdf')) throw new RuntimeException('Súbor sa nepodarilo uložiť.');
            $out[] = $name . '.pdf';
            continue;
        }
        $img = @imagecreatefromstring((string)file_get_contents($tmp));
        if (!$img) throw new RuntimeException('Obrázok sa nepodarilo prečítať.');
        if ($type === 'image/jpeg' && function_exists('exif_read_data')) {
            $turn = [3 => 180, 6 => -90, 8 => 90][@exif_read_data($tmp)['Orientation'] ?? 1] ?? 0;
            if ($turn) $img = imagerotate($img, $turn, 0);
        }
        if (imagesx($img) > 1600) $img = imagescale($img, 1600);
        imagepalettetotruecolor($img);
        if (!imagewebp($img, $dir . $name . '.webp', 85)) throw new RuntimeException('Súbor sa nepodarilo uložiť.');
        $out[] = $name . '.webp';
    }
    return $out;
}
