<?php
declare(strict_types=1);
/**
 * E-maily z webu: jedna HTML šablóna s logom pre hosťa aj pre penzión.
 * Logo je priložené priamo v správe (cid:logo), takže sa zobrazí v každej schránke.
 */

/**
 * $o: heading, intro, rows [názov => hodnota], block (viacriadkový text), block_title,
 *     button [text, url], note
 */
function mail_html(array $o): string
{
    $h = fn($s) => nl2br(e($s), false);
    $rows = '';
    foreach ($o['rows'] ?? [] as $k => $v) {
        $rows .= '<tr><td style="padding:10px 12px 10px 0;border-bottom:1px solid #eee5da;color:#74675b;font-size:14px;vertical-align:top;width:38%">' . e($k) . '</td>'
               . '<td style="padding:10px 0;border-bottom:1px solid #eee5da;font-size:15px;font-weight:bold;color:#19130e">' . $h($v) . '</td></tr>';
    }
    $block = ($o['block'] ?? '') === '' ? '' : '<p style="margin:22px 0 6px;color:#74675b;font-size:14px">' . e($o['block_title'] ?? 'Správa') . '</p>'
        . '<div style="background:#f6f2ec;border-radius:12px;padding:16px;font-size:15px;line-height:1.6;color:#19130e">' . $h($o['block']) . '</div>';
    $button = empty($o['button']) ? '' : '<p style="margin:26px 0 0"><a href="' . e($o['button'][1]) . '" style="display:inline-block;background:#6b4423;color:#ffffff;text-decoration:none;font-weight:bold;padding:13px 26px;border-radius:999px">' . e($o['button'][0]) . '</a></p>';
    $note = empty($o['note']) ? '' : '<p style="margin:22px 0 0;font-size:13px;line-height:1.6;color:#74675b">' . $h($o['note']) . '</p>';
    $address = cfg('address.street') . ', ' . cfg('address.zip') . ' ' . cfg('address.city');

    return '<!DOCTYPE html><html lang="sk"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"></head>'
        . '<body style="margin:0;padding:0;background:#f6f2ec;font-family:Arial,Helvetica,sans-serif">'
        . '<table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background:#f6f2ec;padding:24px 10px"><tr><td align="center">'
        . '<table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="max-width:580px;background:#ffffff;border-radius:18px;overflow:hidden">'
        . '<tr><td align="center" style="background:#1f1710;padding:26px 20px;border-bottom:4px solid #c98d35"><img src="cid:logo" width="120" alt="' . e(cfg('name')) . '" style="display:block;border:0;width:120px;height:auto;color:#ffffff"></td></tr>'
        . '<tr><td style="padding:30px 28px">'
        . '<h1 style="margin:0 0 12px;font-size:22px;line-height:1.3;color:#19130e">' . e($o['heading'] ?? '') . '</h1>'
        . '<p style="margin:0 0 20px;font-size:15px;line-height:1.6;color:#4a3f35">' . $h($o['intro'] ?? '') . '</p>'
        . ($rows ? '<table role="presentation" width="100%" cellpadding="0" cellspacing="0">' . $rows . '</table>' : '')
        . $block . $button . $note
        . '</td></tr>'
        . '<tr><td align="center" style="background:#f0e9df;padding:20px;font-size:13px;line-height:1.7;color:#5b4e42"><b>' . e(cfg('name')) . '</b><br>' . e($address) . '<br>'
        . e(cfg('phone')) . ' · ' . e(cfg('mobile')) . ' · ' . e(cfg('email')) . '</td></tr>'
        . '</table></td></tr></table></body></html>';
}

/** Textová verzia pre schránky bez HTML */
function mail_text(array $o): string
{
    $t = ($o['heading'] ?? '') . "\n\n" . ($o['intro'] ?? '') . "\n\n";
    foreach ($o['rows'] ?? [] as $k => $v) $t .= $k . ': ' . $v . "\n";
    if (($o['block'] ?? '') !== '') $t .= "\n" . ($o['block_title'] ?? 'Správa') . ":\n" . $o['block'] . "\n";
    if (!empty($o['button'])) $t .= "\n" . $o['button'][0] . ': ' . $o['button'][1] . "\n";
    if (!empty($o['note'])) $t .= "\n" . $o['note'] . "\n";
    return $t . "\n-- \n" . cfg('name') . ', ' . cfg('phone') . ', ' . cfg('email') . "\n";
}

function send_mail(string $to, string $subject, array $o, string $replyTo = ''): bool
{
    $b64 = fn(string $s) => chunk_split(base64_encode($s), 76, "\r\n");
    $utf = fn(string $s) => '=?UTF-8?B?' . base64_encode($s) . '?=';
    $rel = 'rel_' . bin2hex(random_bytes(12));
    $alt = 'alt_' . bin2hex(random_bytes(12));
    $logo = (string)@file_get_contents(__DIR__ . '/../assets/img/logo-biele.png');

    $body = "--$rel\r\nContent-Type: multipart/alternative; boundary=\"$alt\"\r\n\r\n"
        . "--$alt\r\nContent-Type: text/plain; charset=UTF-8\r\nContent-Transfer-Encoding: base64\r\n\r\n" . $b64(mail_text($o))
        . "--$alt\r\nContent-Type: text/html; charset=UTF-8\r\nContent-Transfer-Encoding: base64\r\n\r\n" . $b64(mail_html($o))
        . "--$alt--\r\n"
        . "--$rel\r\nContent-Type: image/png; name=\"logo.png\"\r\nContent-Transfer-Encoding: base64\r\nContent-ID: <logo>\r\nContent-Disposition: inline; filename=\"logo.png\"\r\n\r\n" . $b64($logo)
        . "--$rel--\r\n";

    $headers = [
        'From: ' . $utf(cfg('name')) . ' <' . cfg('mail_from') . '>',
        'MIME-Version: 1.0',
        'Content-Type: multipart/related; boundary="' . $rel . '"',
    ];
    if ($replyTo !== '' && filter_var($replyTo, FILTER_VALIDATE_EMAIL)) $headers[] = 'Reply-To: ' . $replyTo;

    require_once __DIR__ . '/smtp.php';
    if ($smtp = smtp_config()) {
        $head = array_merge(['Date: ' . date('r'), 'To: <' . $to . '>', 'Subject: ' . $utf($subject),
            'Message-ID: <' . bin2hex(random_bytes(16)) . '@' . substr((string)strrchr((string)cfg('mail_from'), '@'), 1) . '>'], $headers);
        return smtp_send($smtp, (string)cfg('mail_from'), $to, implode("\r\n", $head) . "\r\n\r\n" . $body);
    }
    return @mail($to, $utf($subject), $body, implode("\r\n", $headers), '-f' . cfg('mail_from'));
}
