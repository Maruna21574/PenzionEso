<?php
declare(strict_types=1);
/** Vzhľad administrácie. Premenné: $view, $error */
if (!function_exists('cfg')) { http_response_code(403); exit; }

$auth    = !in_array($view, ['login', 'setup'], true);
$reviews = $auth ? reviews_all() : [];
$pending = count(array_filter($reviews, fn($r) => $r['status'] === 'pending'));
$flash   = $_SESSION['flash'] ?? null;
unset($_SESSION['flash']);
$groups = [
    'Každý deň'     => ['prehlad' => 'Domov', 'kalendar' => 'Kalendár izieb', 'spravy' => 'Správy', 'menu' => 'Denné menu', 'recenzie' => 'Recenzie'],
    'Ponuka a ceny' => ['listok' => 'Jedálny lístok', 'pizza' => 'Pizza', 'zakusky' => 'Zákusky', 'izby' => 'Izby a ceny'],
    'Web'           => ['fotky' => 'Fotky', 'texty' => 'Texty', 'nastavenia' => 'Kontakty a hodiny'],
];
$menu = array_merge(...array_values($groups));
$icons = ['prehlad' => 'home', 'kalendar' => 'calendar', 'spravy' => 'mail', 'menu' => 'soup', 'recenzie' => 'star', 'listok' => 'book', 'pizza' => 'pizza', 'zakusky' => 'cake', 'izby' => 'bed', 'fotky' => 'image', 'texty' => 'text', 'nastavenia' => 'settings'];
$waiting = $auth ? count(array_filter(bookings_all(), fn($b) => ($b['status'] === 'new' || !(int)$b['unit']) && $b['to'] >= date('Y-m-d'))) : 0;
$badges = ['recenzie' => $pending, 'kalendar' => $waiting];
?><!DOCTYPE html>
<html lang="sk">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex, nofollow">
<title>Administrácia – <?= e(cfg('name')) ?></title>
<link rel="icon" href="/favicon.svg" type="image/svg+xml">
<link rel="stylesheet" href="<?= e(asset('assets/css/admin.css')) ?>">
</head>
<body class="<?= $auth ? 'app' : 'gate' ?>">
<?php if (!$auth): ?>
  <main class="card gate__card">
    <img src="/assets/img/logo-hnede.webp" width="96" height="58" alt="<?= e(cfg('name')) ?>">
    <h1><?= $view === 'setup' ? 'Nastavte si heslo' : 'Prihlásenie' ?></h1>
    <?php if ($view === 'setup'): ?><p class="muted">Toto uvidíte len prvýkrát. Heslo musí mať aspoň 10 znakov.</p><?php endif; ?>
    <?php if (!empty($error)): ?><p class="alert alert--err"><?= e($error) ?></p><?php endif; ?>
    <form method="post" class="stack">
      <?= csrf_field() ?><input type="hidden" name="action" value="<?= e($view) ?>">
      <?php if ($view === 'setup' && !setup_is_local()): ?><label>Inštalačný kľúč (hodnota „secret“ z config/site.php)<input type="password" name="key" required></label><?php endif; ?>
      <label>Prihlasovacie meno<input type="text" name="user" required autofocus autocomplete="username" autocapitalize="none"></label>
      <label>Heslo<input type="password" name="password" required autocomplete="<?= $view === 'setup' ? 'new-password' : 'current-password' ?>"></label>
      <?php if ($view === 'setup'): ?><label>Heslo ešte raz<input type="password" name="password2" required autocomplete="new-password"></label><?php endif; ?>
      <button class="btn btn--primary"><?= $view === 'setup' ? 'Uložiť a vstúpiť' : 'Prihlásiť sa' ?></button>
    </form>
  </main>
<?php else: ?>
  <aside class="side">
    <a class="side__brand" href="/admin/"><img src="/assets/img/logo-biele.webp" width="80" height="48" alt=""><span>Penzión Eso<small>Administrácia</small></span></a>
    <button type="button" class="side__toggle" data-menu aria-expanded="false"><?= adm_icon('menu') ?> Menu<?php if ($waiting + $pending): ?> <b><?= $waiting + $pending ?></b><?php endif; ?></button>
    <nav>
      <?php foreach ($groups as $group => $items): ?>
      <p><?= e($group) ?></p>
      <?php foreach ($items as $k => $label): ?>
      <a href="/admin/?s=<?= $k ?>"<?= $view === $k ? ' aria-current="page"' : '' ?>><?= adm_icon($icons[$k]) ?><span><?= e($label) ?></span><?php if (!empty($badges[$k])): ?><b><?= $badges[$k] ?></b><?php endif; ?></a>
      <?php endforeach; endforeach; ?>
    </nav>
    <div class="side__foot">
      <a href="/" target="_blank" rel="noopener"><?= adm_icon('external') ?><span>Otvoriť web</span></a>
      <form method="post"><?= csrf_field() ?><input type="hidden" name="action" value="logout"><button><?= adm_icon('logout') ?><span>Odhlásiť sa</span></button></form>
    </div>
  </aside>
  <main class="main<?= $view === 'kalendar' ? ' main--wide' : '' ?>">
    <header class="main__head">
      <div><p><?= e(['Nedeľa','Pondelok','Utorok','Streda','Štvrtok','Piatok','Sobota'][(int)date('w')] . ' ' . date('j. n. Y')) ?></p><h1><?= e($menu[$view]) ?></h1></div>
      <?php if (in_array($view, ['prehlad', 'kalendar'], true)): ?><a class="btn btn--primary" href="/admin/?s=kalendar&amp;new=1"><?= adm_icon('plus') ?> Nová rezervácia</a><?php endif; ?>
    </header>
    <?php if ($flash): ?><p class="alert alert--<?= $flash[1] ? 'ok' : 'err' ?>" role="status"><?= e($flash[0]) ?></p><?php endif; ?>
    <?php require __DIR__ . '/' . $view . '.php'; ?>
  </main>
  <script src="<?= e(asset('assets/js/admin.js')) ?>" defer></script>
<?php endif; ?>
</body>
</html>
