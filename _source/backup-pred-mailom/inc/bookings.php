<?php
declare(strict_types=1);
/**
 * Rezervácie izieb pre kalendár v administrácii.
 * storage/units.json    – zoznam skutočných izieb [{id, name, type}]
 * storage/bookings.json – rezervácie; „unit“ = 0 znamená, že ešte nemá pridelenú izbu
 * Deň odchodu jednej rezervácie môže byť zároveň dňom príchodu ďalšej.
 */
if (!function_exists('cfg')) { http_response_code(403); exit; }

function units_all(): array
{
    $u = store_read('units');
    if ($u) return $u;
    $out = [];
    for ($i = 1; $i <= (int)cfg('facts.rooms', 25); $i++) $out[] = ['id' => $i, 'name' => 'Izba ' . $i, 'type' => ''];
    return $out;
}

function bookings_all(): array { return store_read('bookings'); }

function booking_find(string $id): ?array
{
    foreach (bookings_all() as $b) if ($b['id'] === $id) return $b;
    return null;
}

function booking_overlaps(array $b, string $from, string $to): bool { return $b['from'] < $to && $from < $b['to']; }

/** Iná rezervácia, ktorá v tom termíne drží tú istú izbu */
function booking_conflict(array $all, int $unit, string $from, string $to, string $ignoreId = ''): ?array
{
    if (!$unit) return null;
    foreach ($all as $b) if ((int)$b['unit'] === $unit && $b['id'] !== $ignoreId && booking_overlaps($b, $from, $to)) return $b;
    return null;
}

function booking_id(): string { return 'r' . bin2hex(random_bytes(6)); }

function booking_nights(string $from, string $to): int { return (int)(new DateTime($from))->diff(new DateTime($to))->days; }

function nights_label(int $n): string { return $n . ' ' . ($n === 1 ? 'noc' : ($n < 5 ? 'noci' : 'nocí')); }

/** „pi 3. 1.“ */
function day_label(string $ymd, bool $year = false): string
{
    $t = strtotime($ymd);
    return ['ne', 'po', 'ut', 'st', 'št', 'pi', 'so'][(int)date('w', $t)] . ' ' . date($year ? 'j. n. Y' : 'j. n.', $t);
}

/** Žiadosť z webového formulára sa hneď objaví v kalendári ako nepotvrdená */
function booking_add_web(array $d): void
{
    store_update('bookings', function (array $all) use ($d) {
        $all[] = $d + ['id' => booking_id(), 'unit' => 0, 'status' => 'new', 'source' => 'web', 'created' => date('c')];
        return $all;
    });
}
