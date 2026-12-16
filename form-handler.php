<?php
declare(strict_types=1);
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');
function out(bool $ok,string $message,int $code=200): never { http_response_code($code); echo json_encode(compact('ok','message')); exit; }
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { header('Allow: POST'); out(false,'Method not allowed.',405); }
if (!empty($_POST['website_trap'])) out(false,'Unable to submit.',400);
$type=$_POST['form_type']??'';
$required=['contact'=>['name','email','message'],'quick-quote'=>['property_type','service','zip','phone'],'quote'=>['full_name','phone','email','service','address','zip','visit_date']];
if (!is_string($type)||!isset($required[$type])) out(false,'Invalid form or request too large.',400);
$fields=[];
foreach (['name','full_name','email','phone','subject','message','property_type','service','zip','address','description','visit_date','visit_time','tips'] as $key) {
 if (!isset($_POST[$key])) continue;
 if (!is_string($_POST[$key])||strlen($_POST[$key])>10000) out(false,'Invalid field.',400);
 $fields[$key]=trim($_POST[$key]);
}
foreach ($required[$type] as $key) if (($fields[$key]??'')==='') out(false,'Please complete all required fields.',422);
if (!empty($fields['email'])&&!filter_var($fields['email'],FILTER_VALIDATE_EMAIL)) out(false,'Invalid email address.',422);
if (isset($fields['zip'])&&!preg_match('/^\d{5}$/D',$fields['zip'])) out(false,'Enter a valid ZIP code.',422);
if (!empty($fields['phone'])&&strlen(preg_replace('/\D/','',$fields['phone']))<7) out(false,'Enter a valid phone number.',422);
if (!empty($fields['visit_date'])) { $d=DateTimeImmutable::createFromFormat('!Y-m-d',$fields['visit_date']); if (!$d||$d->format('Y-m-d')!==$fields['visit_date']) out(false,'Invalid visit date.',422); }
$id=date('Ymd-His').'-'.bin2hex(random_bytes(8));
$files=[]; $pending=[];
if (isset($_FILES['photos'])) {
 $u=$_FILES['photos']; if ($type!=='quote'||!is_array($u['name'])||count($u['name'])>6) out(false,'Maximum six photos.',422);
 $allowed=['image/jpeg'=>'jpg','image/png'=>'png','image/webp'=>'webp','image/heic'=>'heic','image/heif'=>'heif'];
 foreach ($u['name'] as $i=>$name) {
  if ($u['error'][$i]===UPLOAD_ERR_NO_FILE) continue;
  if ($u['error'][$i]!==UPLOAD_ERR_OK||$u['size'][$i]>8*1024*1024||!is_uploaded_file($u['tmp_name'][$i])) out(false,'Photo upload failed. Maximum 8 MB per photo.',422);
  $mime=(new finfo(FILEINFO_MIME_TYPE))->file($u['tmp_name'][$i]); if (!isset($allowed[$mime])) out(false,'Unsupported photo format.',422);
  $pending[]=[$u['tmp_name'][$i],$id.'-'.$i.'.'.$allowed[$mime]];
 }
}
foreach ($pending as [$tmp,$name]) { if (!move_uploaded_file($tmp,__DIR__.'/uploads/'.$name)) { foreach ($files as $old) unlink(__DIR__.'/uploads/'.$old); out(false,'Unable to save photos. Please retry.',500); } $files[]=$name; }
$record=['id'=>$id,'type'=>$type,'received'=>date(DATE_ATOM),'fields'=>$fields,'photos'=>$files];
$path=__DIR__.'/submissions/'.$id.'.json';
if (file_put_contents($path,json_encode($record,JSON_PRETTY_PRINT|JSON_INVALID_UTF8_SUBSTITUTE),LOCK_EX)===false) { foreach ($files as $old) unlink(__DIR__.'/uploads/'.$old); out(false,'Unable to save request. Please retry.',500); }

// The lead has already been saved. A failed notification must not trigger a resubmission.
$stage = 'configuration';
try {
    $config = require __DIR__ . '/includes/mail-config.php';
    if ($config['transport'] !== 'smtp' || $config['password'] === '') {
        throw new RuntimeException('SMTP configuration incomplete');
    }

    $stage = 'mailer setup';
    require __DIR__ . '/vendor/autoload.php';
    $mail = new PHPMailer\PHPMailer\PHPMailer(true);
    $mail->isSMTP();
    $mail->Host = $config['host'];
    $mail->Port = $config['port'];
    $mail->SMTPSecure = $config['encryption'];
    $mail->SMTPAuth = true;
    $mail->Username = $config['username'];
    $mail->Password = $config['password'];
    $mail->Timeout = 15;
    $mail->CharSet = 'UTF-8';
    $mail->setFrom($config['from'], "Nature's Preserve Landscaping");
    $mail->addAddress($config['to']);
    if (!empty($fields['email'])) {
        $mail->addReplyTo($fields['email']);
    }
    $mail->Subject = 'Website request: ' . $type;
    $body = "New website request: $type\nReference: $id\n";
    foreach ($fields as $key => $value) {
        $body .= ucwords(str_replace('_', ' ', $key)) . ": $value\n";
    }
    if ($files) {
        $body .= 'Private photos in uploads/: ' . implode(', ', $files) . "\n";
    }
    $mail->Body = $body;
    $stage = 'SMTP delivery';
    $mail->send();
} catch (Throwable $error) {
    // Do not expose credentials, SMTP responses or customer details in logs.
    $line = date('c') . " Notification not sent ($stage): $id\n";
    if (!@error_log($line, 3, __DIR__ . '/submissions/mail-errors.log')) {
        error_log($line);
    }
}
out(true, 'Thanks! Your request has been received.');
