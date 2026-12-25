<?php
declare(strict_types=1);
/**
 * Úložisko administrácie: JSON súbory v priečinku storage/ (bez databázy).
 * Iný priečinok sa dá nastaviť premennou prostredia PENZION_STORAGE (testovanie).
 */
function storage_path(string $file = ''): string
{
    $dir = getenv('PENZION_STORAGE') ?: __DIR__ . '/../storage';
    if (!is_dir($dir)) @mkdir($dir, 0755, true);
    return $dir . ($file === '' ? '' : '/' . $file);
}

function store_read(string $name, array $default = []): array
{
    $f = storage_path($name . '.json');
    if (!is_file($f)) return $default;
    $d = json_decode((string)file_get_contents($f), true);
    return is_array($d) ? $d : $default;
}

/** Zapíše atomicky: najprv do dočasného súboru, potom premenuje */
function store_write(string $name, array $data): void
{
    $f = storage_path($name . '.json');
    $tmp = $f . '.' . bin2hex(random_bytes(4)) . '.tmp';
    $json = json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT | JSON_THROW_ON_ERROR);
    if (file_put_contents($tmp, $json, LOCK_EX) === false || !rename($tmp, $f)) {
        @unlink($tmp);
        throw new RuntimeException('Nepodarilo sa uložiť. Skontrolujte, či je priečinok storage/ zapisovateľný.');
    }
}

/** Úprava súboru pod zámkom, aby sa dva súčasné zápisy neprepísali */
function store_update(string $name, callable $fn, array $default = []): void
{
    $lock = fopen(storage_path($name . '.lock'), 'c');
    flock($lock, LOCK_EX);
    try { store_write($name, $fn(store_read($name, $default))); }
    finally { flock($lock, LOCK_UN); fclose($lock); }
}

/** Obmedzenie počtu pokusov z jednej IP adresy */
function rate_limited(string $bucket, int $max, int $window, bool $count = true): bool
{
    $name = 'rl-' . $bucket . '-' . substr(hash('sha256', ($_SERVER['REMOTE_ADDR'] ?? '') . cfg('secret')), 0, 16);
    $hits = array_values(array_filter(store_read($name), fn($t) => $t > time() - $window));
    if (count($hits) >= $max) return true;
    if ($count) { $hits[] = time(); store_write($name, $hits); }
    return false;
}

/* ---------- recenzie ---------- */
function reviews_seed(): array
{
    $out = [];
    foreach (require __DIR__ . '/../data/reviews.php' as $i => [$name, $stars, $text]) {
        $out[] = ['id' => 'seed' . $i, 'name' => $name, 'stars' => $stars, 'text' => $text, 'status' => 'approved', 'date' => '', 'source' => 'web'];
    }
    foreach (require __DIR__ . '/../data/google-reviews.php' as $i => $r) {
        $out[] = ['id' => 'g' . $i, 'name' => $r[0], 'stars' => $r[1], 'text' => $r[2], 'translated' => !empty($r[3]), 'status' => 'approved', 'date' => '', 'source' => 'google'];
    }
    return $out;
}

function reviews_all(): array
{
    return array_map(fn($r) => $r + ['source' => 'web', 'translated' => false], store_read('reviews', reviews_seed()));
}

/** Schválené recenzie vo formáte [meno, hviezdy, text] */
function reviews_approved(): array
{
    $ok = array_filter(reviews_all(), fn($r) => $r['status'] === 'approved' && $r['source'] === 'web');
    return array_values(array_map(fn($r) => [$r['name'], (int)$r['stars'], $r['text']], $ok));
}
