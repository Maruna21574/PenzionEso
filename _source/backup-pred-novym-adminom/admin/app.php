<?php
declare(strict_types=1);
/** Administrácia: prihlásenie, recenzie, texty, fotky, kontakty. */
if (!function_exists('cfg')) { http_response_code(403); exit; }

header('X-Robots-Tag: noindex, nofollow');
header('Cache-Control: no-store');
header('X-Frame-Options: DENY');

session_name('eso_admin');
session_set_cookie_params(['path' => '/', 'httponly' => true, 'samesite' => 'Strict', 'secure' => !empty($_SERVER['HTTPS']) || ($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https']);
session_start();
$_SESSION['csrf'] ??= bin2hex(random_bytes(24));

function flash(string $msg, bool $ok = true): void { $_SESSION['flash'] = [$msg, $ok]; }
function go(string $to = ''): never { header('Location: /admin/' . $to); exit; }
require __DIR__ . '/ui.php';
function csrf_field(): string { return '<input type="hidden" name="csrf" value="' . e($_SESSION['csrf']) . '">'; }

/** Prvé nastavenie hesla: na vlastnom počítači voľne, na serveri len so znalosťou „secret“ z configu */
function setup_is_local(): bool
{
    return in_array($_SERVER['REMOTE_ADDR'] ?? '', ['127.0.0.1', '::1'], true)
        && preg_match('/^(localhost|127\.0\.0\.1|\[::1\]|[a-z0-9-]+\.test)(:\d+)?$/i', $_SERVER['HTTP_HOST'] ?? '');
}

$admin  = store_read('admin');
$post   = ($_SERVER['REQUEST_METHOD'] ?? '') === 'POST';
$action = $post ? (string)($_POST['action'] ?? '') : '';

if ($post && !hash_equals($_SESSION['csrf'], (string)($_POST['csrf'] ?? ''))) {
    // pri priveľkom súbore PHP zahodí celý formulár
    flash('Formulár sa nepodarilo overiť. Skúste to znova (príliš veľký súbor tiež spôsobí túto chybu).', false);
    go();
}

/* ---------- prvé nastavenie a prihlásenie ---------- */
if (!$admin) {
    $error = '';
    if ($action === 'setup') {
        $pw = (string)($_POST['password'] ?? '');
        $keyOk = setup_is_local() || (!str_starts_with((string)cfg('secret'), 'zmen-ma') && hash_equals((string)cfg('secret'), (string)($_POST['key'] ?? '')));
        if (rate_limited('setup', 8, 900)) $error = 'Priveľa pokusov. Počkajte 15 minút.';
        elseif (!$keyOk) $error = 'Nesprávny inštalačný kľúč.';
        elseif (mb_strlen(trim((string)($_POST['user'] ?? ''))) < 3) $error = 'Meno musí mať aspoň 3 znaky.';
        elseif (mb_strlen($pw) < 10) $error = 'Heslo musí mať aspoň 10 znakov.';
        elseif ($pw !== (string)($_POST['password2'] ?? '')) $error = 'Heslá sa nezhodujú.';
        else {
            store_write('admin', ['user' => trim((string)$_POST['user']), 'hash' => password_hash($pw, PASSWORD_DEFAULT)]);
            session_regenerate_id(true);
            $_SESSION['admin'] = time();
            flash('Heslo je nastavené. Vitajte v administrácii.');
            go();
        }
    }
    $view = 'setup';
    require __DIR__ . '/view.php';
    exit;
}

if (!empty($_SESSION['admin']) && time() - $_SESSION['admin'] > 7200) unset($_SESSION['admin']);

if (empty($_SESSION['admin'])) {
    $error = '';
    if ($action === 'login') {
        if (rate_limited('login', 6, 900, false)) $error = 'Priveľa pokusov. Počkajte 15 minút.';
        elseif (password_verify((string)($_POST['password'] ?? ''), $admin['hash'])
            && (empty($admin['user']) || mb_strtolower(trim((string)($_POST['user'] ?? ''))) === mb_strtolower($admin['user']))) {
            session_regenerate_id(true);
            $_SESSION['admin'] = time();
            go();
        } else { rate_limited('login', 6, 900); $error = 'Nesprávne meno alebo heslo.'; }
    }
    $view = 'login';
    require __DIR__ . '/view.php';
    exit;
}
$_SESSION['admin'] = time();

/* ---------- akcie ---------- */
if ($post) {
    try { require __DIR__ . '/actions.php'; }
    catch (Throwable $ex) { flash($ex->getMessage(), false); go('?s=' . rawurlencode((string)($_GET['s'] ?? ''))); }
}

$view = (string)($_GET['s'] ?? 'prehlad');
if (!in_array($view, ['prehlad', 'kalendar', 'spravy', 'menu', 'listok', 'pizza', 'zakusky', 'izby', 'fotky', 'texty', 'recenzie', 'nastavenia'], true)) $view = 'prehlad';
require __DIR__ . '/view.php';
