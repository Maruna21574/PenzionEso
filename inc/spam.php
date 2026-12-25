<?php
declare(strict_types=1);
/**
 * Ochrana formulárov pred spamom (bez captchy a bez cudzích služieb):
 * skryté pole, podpísaný token s minimálnym časom, výpočtová úloha pre prehliadač,
 * každý token len raz, kontrola obsahu a e-mailu, limity počtu.
 */

const POW_PREFIX = '0000';   // prehliadač musí nájsť číslo, pri ktorom sha256 začína takto

function pow_ok(string $token, string $pow): bool
{
    return ctype_digit($pow) && strlen($pow) < 12 && str_starts_with(hash('sha256', $token . ':' . $pow), POW_PREFIX);
}

function token_used(string $token): bool
{
    return isset(store_read('used-tokens')[hash('sha256', $token)]);
}

function token_mark_used(string $token): void
{
    store_update('used-tokens', function (array $all) use ($token) {
        $all = array_filter($all, fn($t) => $t > time() - 14400);
        $all[hash('sha256', $token)] = time();
        return $all;
    });
}

/** Spoločná kontrola robotov; vráti chybovú hlášku alebo null */
function bot_error(): ?string
{
    $token = (string)($_POST['token'] ?? '');
    if (!form_token_ok($token)) return 'Platnosť formulára vypršala alebo bol odoslaný príliš rýchlo. Obnovte stránku a skúste to znova.';
    if (!pow_ok($token, (string)($_POST['pow'] ?? ''))) return 'Formulár sa nepodarilo overiť. Zapnite JavaScript a obnovte stránku, alebo nám zavolajte.';
    if (token_used($token)) return 'Tento formulár už bol odoslaný. Obnovte stránku.';
    return null;
}

/** Kontrola textu: odkazy, cudzie písma, typické reklamné slová */
function spam_text_error(string $name, string $message, string $type): ?string
{
    $link = '~(https?://|www\.|\[url|<a\s|href=)~i';
    if (preg_match($link, $name) || preg_match('~[<>]~', $name)) return 'Meno nesmie obsahovať odkazy ani značky.';
    // uchádzač o prácu môže priložiť odkaz na životopis
    if (preg_match_all($link, $message) > ($type === 'kariera' ? 2 : 0)) return 'Odkazy v správe nie sú povolené. Napíšte nám text bez odkazov.';
    if ($type !== 'kariera' && preg_match('/[\p{Cyrillic}\p{Han}\p{Arabic}\p{Thai}\p{Hangul}]{3,}/u', $name . ' ' . $message)) return 'Správu nám prosím napíšte latinkou.';
    if (preg_match('/\b(viagra|cialis|casino|kasíno|bitcoin|crypto|forex|backlinks?|seo services?|porn|sex ?dating|payday loan|make money)\b/iu', $name . ' ' . $message)) return 'Správa vyzerá ako reklama, preto sme ju neprijali. Ak ide o omyl, zavolajte nám.';
    return null;
}

/** Doména e-mailu musí existovať (ak DNS na serveri nefunguje, neblokuje sa) */
function email_domain_ok(string $email): bool
{
    $domain = substr((string)strrchr($email, '@'), 1);
    if ($domain === '' || !function_exists('checkdnsrr')) return true;
    return checkdnsrr($domain, 'MX') || checkdnsrr($domain, 'A') || !checkdnsrr('websupport.sk', 'MX');
}

/** Limit spoločný pre všetkých návštevníkov alebo pre jeden e-mail; true = prekročený */
function limit_reached(string $key, int $max, int $window): bool
{
    $name = 'rl-x-' . substr(hash('sha256', $key . cfg('secret')), 0, 20);
    $hits = array_values(array_filter(store_read($name), fn($t) => $t > time() - $window));
    if (count($hits) >= $max) return true;
    $hits[] = time();
    store_write($name, $hits);
    return false;
}
