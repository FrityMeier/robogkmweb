<?php
require_once __DIR__ . '/config.php';

function send_mail(string $to, string $subject, string $body): bool {
    $fp = @stream_socket_client('tcp://' . SMTP_HOST . ':' . SMTP_PORT, $errno, $errstr, 10);
    if (!$fp) return false;

    $read = fn() => fgets($fp, 512);
    $send = fn($cmd) => fputs($fp, $cmd . "\r\n");

    $read(); // 220 greeting
    $send('EHLO robo.schulehdm.de');
    $cap = '';
    while (($line = $read()) !== false) {
        $cap .= $line;
        if ($line[3] === ' ') break;
    }

    if (str_contains($cap, 'STARTTLS')) {
        $send('STARTTLS');
        $read();
        stream_socket_enable_crypto($fp, true, STREAM_CRYPTO_METHOD_TLS_CLIENT);
        $send('EHLO robo.schulehdm.de');
        while (($line = $read()) !== false) {
            if ($line[3] === ' ') break;
        }
    }

    $send('AUTH LOGIN');
    $read();
    $send(base64_encode(SMTP_USER));
    $read();
    $send(base64_encode(SMTP_PASS));
    $resp = $read();
    if (!str_starts_with($resp, '235')) { fclose($fp); return false; }

    $send('MAIL FROM:<' . SMTP_FROM . '>');
    $read();
    $send('RCPT TO:<' . $to . '>');
    $read();
    $send('DATA');
    $read();

    $headers  = "From: " . SMTP_NAME . " <" . SMTP_FROM . ">\r\n";
    $headers .= "To: <{$to}>\r\n";
    $headers .= "Subject: =?UTF-8?B?" . base64_encode($subject) . "?=\r\n";
    $headers .= "MIME-Version: 1.0\r\n";
    $headers .= "Content-Type: text/html; charset=UTF-8\r\n";

    $send($headers . "\r\n" . $body . "\r\n.");
    $resp = $read();

    $send('QUIT');
    fclose($fp);

    return str_starts_with($resp, '250');
}
