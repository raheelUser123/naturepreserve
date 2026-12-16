<?php
declare(strict_types=1);

/** Build both email parts from the same saved submission. */
function leadEmail(array $record): array
{
    $f = $record['fields'];
    $type = $record['type'];
    $title = match ($type) {
        'quote' => 'New quote request',
        'quick-quote' => 'Quick quote request',
        'contact' => 'New contact message',
    };
    $name = $f['full_name'] ?? $f['name'] ?? '';
    $phone = $f['phone'] ?? '';
    $email = $f['email'] ?? '';
    $service = $f['service'] ?? '';
    $topic = $type === 'contact' ? $name : $service;
    $short = preg_replace('/[\x00-\x1F\x7F]+/', ' ', $topic);
    $short = preg_match('/^.{1,70}/us', $short, $match) ? $match[0] : '';
    $subject = $title . ($short !== '' ? ' - ' . $short : '');
    $received = (new DateTimeImmutable($record['received']))
        ->setTimezone(new DateTimeZone('America/Chicago'))->format('M j, Y · g:i a T');
    $sections = [
        'Contact details' => ['Name' => $name, 'Phone' => $phone, 'Email' => $email],
        'Message' => ['Subject' => $f['subject'] ?? '', 'Message' => $f['message'] ?? ''],
        'Project details' => [
            'Service' => $service, 'Property' => $f['property_type'] ?? '',
            'Address' => $f['address'] ?? '', 'ZIP code' => $f['zip'] ?? '',
            'Notes' => $f['description'] ?? '',
        ],
    ];
    if (!empty($f['visit_date'])) {
        $sections['Requested visit'] = [
            'Date' => (new DateTimeImmutable($f['visit_date']))->format('l, M j, Y'),
            'Time' => $f['visit_time'] ?? '',
            'Status' => 'Awaiting confirmation',
        ];
    }
    if ($record['photos']) {
        $sections['Private uploads'] = ['Files' => implode("\n", $record['photos'])];
    }
    if ($type === 'quote') {
        $sections['Email preference'] = ['Seasonal tips' => ($f['tips'] ?? '') === 'on' ? 'Opted in' : 'No opt-in'];
    }
    $escape = static fn(string $value): string => htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    $tel = preg_replace('/\D/', '', $phone);
    $tel = (str_starts_with($phone, '+') ? '+' : '') . $tel;
    $mailto = 'mailto:' . str_replace('%40', '@', rawurlencode($email));
    $plain = "$title\n$received\n";
    $preview = implode(' · ', array_filter([$name, $service, $f['zip'] ?? '', $f['subject'] ?? '', $phone]));
    ob_start();
    ?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= $escape($title) ?></title>
<style>
@media screen and (max-width:480px){
  .outer{padding:8px!important}
  .pad{padding-left:18px!important;padding-right:18px!important}
  .details,.details tbody,.details tr{display:block!important;width:100%!important}
  .label,.value{display:block!important;width:auto!important}
  .label{padding-bottom:1px!important}
  .value{padding-top:0!important}
}
</style>
</head>
<body style="margin:0;background:#f3f3ed;color:#22392e;font:15px Arial,sans-serif">
<div style="display:none;max-height:0;overflow:hidden;mso-hide:all"><?= $escape($preview) ?></div>
<table role="presentation" width="100%" cellpadding="0" cellspacing="0" bgcolor="#f3f3ed">
<tr><td class="outer" align="center" style="padding:24px 12px">
<table role="presentation" width="100%" cellpadding="0" cellspacing="0" bgcolor="#ffffff" style="max-width:600px;table-layout:fixed;border-radius:15px;overflow:hidden;text-align:left;font-family:Arial,sans-serif">
<tr><td class="pad" bgcolor="#173c30" style="padding:24px 32px;border-bottom:4px solid #bc9051">
<div style="font:26px Georgia,serif;color:#fffaf0">Nature&rsquo;s Preserve</div>
<div style="font:bold 10px Arial,sans-serif;color:#e6c58f;letter-spacing:3px;margin-top:5px">LANDSCAPING</div>
</td></tr>
<tr><td class="pad" style="padding:25px 32px 20px">
<h1 style="margin:0 0 7px;color:#173c30;font:30px/1.2 Georgia,serif"><?= $title ?></h1>
<div style="color:#62716b;font-size:13px"><?= $escape($received) ?></div>
</td></tr>
<?php foreach ($sections as $heading => $rows):
    $rows = array_filter($rows, static fn($v) => $v !== '');
    if (!$rows) continue;
    $plain .= "\n$heading\n";
?>
<tr><td class="pad" style="padding:0 32px 18px">
<div style="background:#edf3ed;padding:10px 12px;font:bold 12px Arial,sans-serif;letter-spacing:1px;text-transform:uppercase;color:#28523e;border-radius:5px"><?= $heading ?></div>
<table class="details" role="presentation" cellpadding="0" cellspacing="0" width="100%" style="table-layout:fixed;text-align:left">
<?php foreach ($rows as $label => $value):
    $plain .= "$label: $value\n";
    $href = match ($label) { 'Email' => $mailto, 'Phone' => 'tel:' . $tel, default => '' };
?>
<tr>
<td class="label" width="30%" valign="top" style="width:30%;padding:9px 10px;color:#64716b;font:13px/21px Arial,sans-serif"><?= $label ?></td>
<td class="value" valign="top" style="padding:9px 10px;border-bottom:1px solid #edf0eb;color:#20372d;font:15px/21px Arial,sans-serif;overflow-wrap:anywhere;word-break:break-word">
<?php if ($href): ?><a href="<?= $escape($href) ?>" style="color:#236343"><?= $escape($value) ?></a>
<?php else: ?><?= nl2br($escape($value)) ?><?php endif; ?>
</td></tr>
<?php endforeach; ?>
</table>
<?php if ($heading === 'Contact details'): ?>
<div style="padding-top:16px">
<?php if ($email): ?><a href="<?= $escape($mailto) ?>" style="display:inline-block;margin-right:8px;background:#173c30;border:12px solid #173c30;border-radius:6px;color:white;font:bold 14px Arial,sans-serif;text-decoration:none">Email customer</a><?php endif; ?>
<?php if ($tel): ?><a href="tel:<?= $tel ?>" style="display:inline-block;background:#f4e6cc;border:12px solid #f4e6cc;border-radius:6px;color:#493418;font:bold 14px Arial,sans-serif;text-decoration:none">Call customer</a><?php endif; ?>
</div>
<?php endif; ?>
</td></tr>
<?php endforeach; ?>
<tr><td class="pad" bgcolor="#f8f7f2" style="padding:17px 32px;color:#59675d;font:12px/19px Arial,sans-serif;overflow-wrap:anywhere">
Reference &nbsp; <?= $escape($record['id']) ?>
</td></tr>
</table>
</td></tr></table>
</body></html>
<?php
    $plain .= "\nReference: " . $record['id'];
    return ['subject' => $subject, 'html' => ob_get_clean(), 'text' => $plain];
}
