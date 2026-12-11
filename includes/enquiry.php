<?php
/**
 * Contact form processing: validation, spam protection, delivery.
 */

const ENQUIRY_PROBLEMS = [
    'No picture / black screen',
    'Sound but no picture',
    'Lines or patches on screen',
    'Cracked or damaged screen',
    'TV not turning on',
    'TV turns off / restarts',
    'No sound or bad sound',
    'Smart TV / Wi-Fi / apps',
    'Installation or wall mounting',
    'Other / not sure',
];

function enquiry_brands(): array
{
    global $B;
    return array_merge(array_values($B['brands']), ['Other brand']);
}

/** One-line clean text: strip control chars, collapse whitespace. */
function clean_line(string $v): string
{
    $v = preg_replace('/[\x00-\x1F\x7F]+/u', ' ', $v) ?? '';
    return trim(preg_replace('/\s+/u', ' ', $v) ?? '');
}

function clean_text(string $v): string
{
    $v = str_replace(["\r\n", "\r"], "\n", $v);
    $v = preg_replace('/[\x00-\x08\x0B\x0C\x0E-\x1F\x7F]+/u', '', $v) ?? '';
    return trim($v);
}

/**
 * Validate a submission. Returns [cleanData, errors, isSpam].
 */
function enquiry_validate(array $in): array
{
    $errors = [];
    $spam = false;

    // Honeypot: real people never see or fill this field.
    if (!empty($in['website'])) $spam = true;

    // Time trap: forms submitted within 3 seconds of rendering are bots.
    $rendered = $_SESSION['form_ts'] ?? 0;
    if (!$rendered || (time() - (int) $rendered) < 3) $spam = true;

    $d = [
        'name'    => clean_line((string) ($in['name'] ?? '')),
        'phone'   => clean_line((string) ($in['phone'] ?? '')),
        'brand'   => clean_line((string) ($in['brand'] ?? '')),
        'problem' => clean_line((string) ($in['problem'] ?? '')),
        'message' => clean_text((string) ($in['message'] ?? '')),
    ];

    $len = fn($s) => mb_strlen($s, 'UTF-8');

    if ($d['name'] === '') $errors['name'] = 'Please enter your name.';
    elseif ($len($d['name']) < 2 || $len($d['name']) > 80) $errors['name'] = 'Name should be 2 to 80 characters.';
    elseif (!preg_match("/^[\p{L}\p{M} .'-]+$/u", $d['name'])) $errors['name'] = 'Please use letters only in your name.';

    $digits = preg_replace('/\D+/', '', $d['phone']) ?? '';
    if (strlen($digits) === 12 && str_starts_with($digits, '91')) $digits = substr($digits, 2);
    if ($d['phone'] === '') $errors['phone'] = 'Please enter your phone number.';
    elseif (!preg_match('/^[6-9]\d{9}$/', $digits)) $errors['phone'] = 'Enter a valid 10-digit Indian mobile number.';
    else $d['phone'] = '+91 ' . substr($digits, 0, 5) . ' ' . substr($digits, 5);

    if (!in_array($d['brand'], enquiry_brands(), true)) $errors['brand'] = 'Please choose your TV brand.';
    if (!in_array($d['problem'], ENQUIRY_PROBLEMS, true)) $errors['problem'] = 'Please choose the problem.';

    if ($len($d['message']) > 1000) $errors['message'] = 'Please keep the message under 1000 characters.';
    if (preg_match_all('#https?://#i', $d['message']) > 1) $spam = true;

    return [$d, $errors, $spam];
}

/** Deliver the enquiry by email and save a CSV backup. Returns true if at least one succeeded. */
function enquiry_deliver(array $d): bool
{
    global $B;
    $m = $B['mail'];
    $ok = false;

    $body = "New TV repair enquiry from the website\n\n"
        . "Name:    {$d['name']}\n"
        . "Phone:   {$d['phone']}\n"
        . "Brand:   {$d['brand']}\n"
        . "Problem: {$d['problem']}\n\n"
        . "Message:\n" . ($d['message'] !== '' ? $d['message'] : '(none)') . "\n\n"
        . 'Sent: ' . date('d M Y, h:i A') . "\n"
        . 'IP:   ' . ($_SERVER['REMOTE_ADDR'] ?? '-') . "\n";
    $subject = 'TV repair enquiry: ' . $d['problem'] . ' (' . $d['brand'] . ')';

    // 1. Email via PHPMailer (SMTP) when available, otherwise PHP mail().
    $autoload = ROOT . '/vendor/autoload.php';
    if ($m['smtp_host'] !== '' && is_file($autoload)) {
        require_once $autoload;
        try {
            $mail = new PHPMailer\PHPMailer\PHPMailer(true);
            $mail->isSMTP();
            $mail->Host = $m['smtp_host'];
            $mail->Port = (int) $m['smtp_port'];
            $mail->SMTPAuth = true;
            $mail->Username = $m['smtp_user'];
            $mail->Password = $m['smtp_pass'];
            $mail->SMTPSecure = $m['smtp_secure'];
            $mail->CharSet = 'UTF-8';
            $mail->setFrom($m['from'], $m['from_name']);
            $mail->addAddress($m['to']);
            $mail->Subject = $subject;
            $mail->Body = $body;
            $mail->send();
            $ok = true;
        } catch (Throwable $ex) {
            error_log('Enquiry mail failed: ' . $ex->getMessage());
        }
    } elseif (function_exists('mail')) {
        $headers = 'From: ' . $m['from_name'] . ' <' . $m['from'] . ">\r\n"
            . "Content-Type: text/plain; charset=UTF-8\r\n"
            . "X-Mailer: PHP\r\n";
        $ok = @mail($m['to'], '=?UTF-8?B?' . base64_encode($subject) . '?=', $body, $headers) || $ok;
    }

    // 2. CSV backup (outside public access; /storage is blocked by .htaccess).
    if (!empty($m['log_to_file'])) {
        $dir = ROOT . '/storage';
        if (!is_dir($dir)) @mkdir($dir, 0750, true);
        $safe = fn($v) => preg_match('/^[=+\-@\t\r]/', $v) ? "'" . $v : $v; // spreadsheet formula injection guard
        $fh = @fopen($dir . '/enquiries.csv', 'ab');
        if ($fh) {
            if (flock($fh, LOCK_EX)) {
                if (filesize($dir . '/enquiries.csv') === 0) fputcsv($fh, ['date', 'name', 'phone', 'brand', 'problem', 'message', 'ip']);
                fputcsv($fh, [date('c'), $safe($d['name']), $d['phone'], $d['brand'], $d['problem'], $safe($d['message']), $_SERVER['REMOTE_ADDR'] ?? '']); // phone is already normalised
                flock($fh, LOCK_UN);
                $ok = true;
            }
            fclose($fh);
        }
    }
    return $ok;
}
