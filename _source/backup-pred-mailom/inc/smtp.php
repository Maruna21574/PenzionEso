<?php
declare(strict_types=1);
/** Jednoduché odoslanie cez SMTP so SSL (bez knižníc). Údaje sú v config/mail.php. */

function smtp_config(): ?array
{
    // pri testovaní s dočasným úložiskom sa na skutočný server nič neposiela
    if (getenv('PENZION_STORAGE')) return null;
    $f = __DIR__ . '/../config/mail.php';
    $c = is_file($f) ? require $f : null;
    return is_array($c) && !empty($c['host']) && !empty($c['password']) ? $c : null;
}

/** $message = hlavičky + prázdny riadok + telo, riadky oddelené CRLF */
function smtp_send(array $c, string $from, string $to, string $message): bool
{
    if (!filter_var($to, FILTER_VALIDATE_EMAIL) || !filter_var($from, FILTER_VALIDATE_EMAIL)) return false;
    $socket = @stream_socket_client('ssl://' . $c['host'] . ':' . (int)$c['port'], $errno, $error, 15);
    if (!$socket) { error_log("smtp: spojenie zlyhalo ($errno) $error"); return false; }
    stream_set_timeout($socket, 15);

    // odošle príkaz a skontroluje kód odpovede (odpoveď môže mať viac riadkov)
    $say = function (?string $command, string $expect, string $label) use ($socket): bool {
        if ($command !== null) fwrite($socket, $command . "\r\n");
        do { $line = (string)fgets($socket, 1024); } while (strlen($line) > 3 && $line[3] === '-');
        if (str_starts_with($line, $expect)) return true;
        error_log('smtp: ' . $label . ' zlyhalo: ' . trim($line));
        return false;
    };

    $host = parse_url((string)cfg('base_url'), PHP_URL_HOST) ?: 'localhost';
    $ok = $say(null, '220', 'pozdrav')
        && $say('EHLO ' . $host, '250', 'EHLO')
        && $say('AUTH LOGIN', '334', 'AUTH')
        && $say(base64_encode($c['user']), '334', 'meno')
        && $say(base64_encode($c['password']), '235', 'prihlásenie')
        && $say('MAIL FROM:<' . $from . '>', '250', 'odosielateľ')
        && $say('RCPT TO:<' . $to . '>', '25', 'príjemca')
        && $say('DATA', '354', 'DATA')
        && $say(preg_replace('/^\./m', '..', $message) . "\r\n.", '250', 'odoslanie');
    @fwrite($socket, "QUIT\r\n");
    fclose($socket);
    return $ok;
}
