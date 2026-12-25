<?php
declare(strict_types=1);
/** Spracovanie odoslaných formulárov administrácie (prihlásenie a CSRF už overil app.php) */

$str = fn(string $k): string => trim((string)($_POST[$k] ?? ''));

switch ($action) {
    case 'logout':
        $_SESSION = [];
        session_destroy();
        go();

    case 'review':
        $id = $str('id'); $do = $str('do');
        store_update('reviews', function (array $all) use ($id, $do) {
            foreach ($all as $i => $r) {
                if ($r['id'] !== $id) continue;
                if ($do === 'delete') unset($all[$i]);
                elseif (in_array($do, ['approved', 'hidden'], true)) $all[$i]['status'] = $do;
            }
            return array_values($all);
        }, reviews_seed());
        flash(['approved' => 'Recenzia je zverejnená.', 'hidden' => 'Recenzia je skrytá.', 'delete' => 'Recenzia bola zmazaná.'][$do] ?? 'Hotovo.');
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

    case 'cake_info':
        $cake = data('cakes')[(int)$str('id')] ?? null;
        if (!$cake) throw new RuntimeException('Neznámy zákusok.');
        $info = [
            'taste'       => mb_substr($str('taste'), 0, 300),
            'ingredients' => mb_substr($str('ingredients'), 0, 800),
            'allergens'   => array_values(array_intersect(array_keys(allergen_names()), (array)($_POST['allergens'] ?? []))),
            'verified'    => !empty($_POST['verified']),
        ];
        store_update('cakes', function (array $all) use ($cake, $info) { $all[$cake[0]] = $info; return $all; });
        flash('Uložené: ' . $cake[0]);
        go('?s=zakusky');

    case 'contacts':
        $set = ['phone' => $str('phone'), 'mobile' => $str('mobile'), 'email' => $str('email')];
        foreach (['phone', 'mobile'] as $k) {
            if (!preg_match('~^\+?[0-9 /()-]{8,20}$~', $set[$k])) throw new RuntimeException('Telefónne číslo má neplatný formát.');
            $d = preg_replace('~[^0-9+]~', '', $set[$k]);
            $set[$k . '_intl'] = str_starts_with($d, '+') ? $d : '+421' . ltrim($d, '0');
        }
        if (!filter_var($set['email'], FILTER_VALIDATE_EMAIL)) throw new RuntimeException('E-mail má neplatný formát.');
        store_write('settings', $set);
        flash('Kontakty sú uložené.');
        go('?s=nastavenia');

    case 'password':
        if (!password_verify((string)($_POST['current'] ?? ''), $admin['hash'])) throw new RuntimeException('Súčasné heslo nie je správne.');
        $pw = (string)($_POST['password'] ?? '');
        if (mb_strlen($pw) < 10) throw new RuntimeException('Nové heslo musí mať aspoň 10 znakov.');
        if ($pw !== (string)($_POST['password2'] ?? '')) throw new RuntimeException('Nové heslá sa nezhodujú.');
        store_write('admin', ['hash' => password_hash($pw, PASSWORD_DEFAULT)]);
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
    if (($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK || !is_uploaded_file($file['tmp_name'])) throw new RuntimeException('Súbor sa nenahral. Vyberte menšiu fotku a skúste znova.');
    $info = @getimagesize($file['tmp_name']);
    if (!$info || !in_array($info[2], [IMAGETYPE_JPEG, IMAGETYPE_PNG, IMAGETYPE_WEBP], true)) throw new RuntimeException('Nahrajte fotku vo formáte JPG, PNG alebo WebP.');
    if ($info[0] < 400 || $info[0] * $info[1] > 40_000_000) throw new RuntimeException('Fotka musí byť široká aspoň 400 px a mať najviac 40 megapixelov.');
    $src = @imagecreatefromstring((string)file_get_contents($file['tmp_name']));
    if (!$src) throw new RuntimeException('Fotku sa nepodarilo spracovať.');
    imagepalettetotruecolor($src);
    $w = imagesx($src); $h = imagesy($src);
    $max = min($w, 1920);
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
