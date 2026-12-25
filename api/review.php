<?php
declare(strict_types=1);
/** Nová recenzia od hosťa – uloží sa ako čakajúca na schválenie. */
if (!function_exists('cfg')) { http_response_code(403); exit; }

$wantsJson = str_contains($_SERVER['HTTP_ACCEPT'] ?? '', 'application/json');
function review_respond(bool $ok, string $msg, int $code = 200): never
{
    global $wantsJson;
    http_response_code($code);
    if ($wantsJson) {
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode(['ok' => $ok, 'message' => $msg] + ($ok ? ['token' => form_token()] : []), JSON_UNESCAPED_UNICODE);
    } else {
        header('Content-Type: text/html; charset=utf-8');
        echo '<!DOCTYPE html><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Recenzia</title>'
           . '<body style="font-family:system-ui;max-width:32rem;margin:15vh auto;padding:1rem;text-align:center"><p>' . e($msg) . '</p><p><a href="/">Späť na web</a></p></body>';
    }
    exit;
}

$thanks = 'Ďakujeme za recenziu! Zverejníme ju po schválení.';
if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') review_respond(false, 'Neplatná požiadavka.', 405);
if (trim((string)($_POST['website'] ?? '')) !== '') review_respond(true, $thanks);
if ($bot = bot_error()) review_respond(false, $bot, 400);

$clean = fn(string $k, int $max): string => trim(mb_substr(preg_replace('/[\x00-\x08\x0B\x0C\x0E-\x1F]/', '', (string)($_POST[$k] ?? '')), 0, $max));
$name  = $clean('name', 60);
$text  = $clean('text', 900);
$stars = (int)($_POST['stars'] ?? 0);

$errors = [];
if (mb_strlen($name) < 2) $errors[] = 'Zadajte svoje meno.';
if ($stars < 1 || $stars > 5) $errors[] = 'Vyberte počet hviezdičiek.';
if (mb_strlen($text) < 20) $errors[] = 'Napíšte aspoň pár viet (20 znakov).';
if ($spam = spam_text_error($name, $text, 'recenzia')) $errors[] = $spam;
if (empty($_POST['consent'])) $errors[] = 'Potvrďte súhlas so zverejnením.';
if ($errors) review_respond(false, implode(' ', $errors), 422);
if (rate_limited('review', 3, 3600)) review_respond(false, 'Príliš veľa recenzií za krátky čas. Skúste to neskôr.', 429);

if (limit_reached('reviews', 20, 86400)) review_respond(false, 'Príliš veľa recenzií za krátky čas. Skúste to zajtra.', 429);
token_mark_used((string)$_POST['token']);

store_update('reviews', function (array $all) use ($name, $stars, $text) {
    array_unshift($all, ['id' => bin2hex(random_bytes(6)), 'name' => $name, 'stars' => $stars, 'text' => $text, 'status' => 'pending', 'date' => date('Y-m-d H:i'), 'source' => 'web']);
    return $all;
}, reviews_seed());

send_mail(cfg('mail_to'), 'Nová recenzia čaká na schválenie', [
    'heading'     => 'Nová recenzia čaká na schválenie',
    'intro'       => 'Na webe sa zobrazí až po vašom schválení.',
    'rows'        => ['Meno' => $name, 'Hodnotenie' => str_repeat('★', $stars) . str_repeat('☆', 5 - $stars)],
    'block'       => $text,
    'block_title' => 'Recenzia',
    'button'      => ['Schváliť alebo skryť', abs_url('/admin/?s=recenzie')],
]);

review_respond(true, $thanks);
