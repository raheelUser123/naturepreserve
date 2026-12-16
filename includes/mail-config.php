<?php
declare(strict_types=1);

// Production secret stays outside public_html and out of release archives.
$password = getenv('NP_SMTP_PASSWORD');
if ($password === false || $password === '') {
    $file = dirname(__DIR__, 2) . '/np-smtp-password.txt';
    $password = @is_readable($file) ? rtrim((string) @file_get_contents($file), "\r\n") : '';
}
$mailbox = 'info@naturespreservelandscaping.com';
return [
    'transport' => 'smtp',
    'host' => 'smtp.hostinger.com',
    'port' => 465,
    'encryption' => 'ssl',
    'username' => $mailbox,
    'password' => $password,
    'from' => $mailbox,
    'to' => $mailbox,
];
