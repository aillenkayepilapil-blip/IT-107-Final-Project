<?php
// Email: PHPMailer + Gmail SMTP (mail_mode = 'smtp') or a text file for testing (mail_mode = 'log').
declare(strict_types=1);

function ph_time(): string { return date('F j, Y g:i A') . ' (Philippine Time)'; }

function mail_send(string $to, string $subject, string $body): bool
{
  if (cfg('mail_mode') !== 'smtp') {
    $line = "To: $to\nSubject: $subject\nDate: " . date('c') . "\n\n$body\n--------------------\n";
    return file_put_contents((string) cfg('mail_log'), $line, FILE_APPEND | LOCK_EX) !== false;
  }
  $dir = dirname(__DIR__) . '/lib/PHPMailer/src/';
  foreach (['Exception', 'PHPMailer', 'SMTP'] as $f) require_once $dir . $f . '.php';
  try {
    $m = new \PHPMailer\PHPMailer\PHPMailer(true);
    $m->isSMTP();
    $m->Host = (string) cfg('smtp_host');
    $m->SMTPAuth = true;
    $m->Username = (string) cfg('smtp_user');
    $m->Password = (string) cfg('smtp_pass');
    $m->SMTPSecure = 'tls';                       // STARTTLS on port 587
    $m->Port = (int) cfg('smtp_port');
    $m->CharSet = 'UTF-8';
    $m->setFrom((string) cfg('smtp_from'), SYSTEM_NAME);
    $m->addAddress($to);
    $m->Subject = $subject;
    $m->Body = $body;
    $m->isHTML(false);
    $m->send();
    return true;
  } catch (Throwable $ex) {
    error_log('Mail failed: ' . $ex->getMessage());   // the real reason goes to the log, not to the user
    return false;
  }
}

function mail_otp(array $user, string $purpose, string $code, string $expires): bool
{
  $title = ['register' => 'Verify your account', 'login' => 'Your log-in code', 'reset' => 'Password reset code'][$purpose];
  $body = SYSTEM_NAME . "\n$title\n\nHello {$user['first_name']},\n\n"
        . "Your code is: $code\n"
        . 'It expires at ' . date('g:i A', strtotime($expires)) . ' (in ' . SEED['otpMinutes'] . " minutes).\n\n"
        . "If you did not request this code, ignore this email and consider changing your password.\n";
  return mail_send($user['email'], SYSTEM_NAME . ' - ' . $title, $body);
}

// Sent once per lockout tier (3, 6, 9 failures). Never contains any password.
function mail_lockout_alert(array $user, int $failures): void
{
  $subject = 'Failed sign-in attempts on your account';
  $body = SYSTEM_NAME . "\n$subject\n\nHello {$user['first_name']},\n\n"
        . "There were $failures failed sign-in attempts on your account.\n"
        . 'Date and time: ' . ph_time() . "\n"
        . 'IP address: ' . client_ip() . "\n"
        . 'Browser / device: ' . client_ua() . "\n\n"
        . 'If this was not you, reset your password now: ' . rtrim((string) cfg('base_url'), '/') . "/forgot\n";
  mail_send($user['email'], $subject, $body);
  log_event('ALERT_EMAIL_SENT', $user['username'], $user['id_number'], $subject);
}

function mail_password_changed(array $user): void
{
  $subject = 'Your password was changed';
  $body = SYSTEM_NAME . "\n$subject\n\nHello {$user['first_name']},\n\n"
        . 'Your password was changed on ' . ph_time() . ".\n"
        . 'IP address: ' . client_ip() . "\n"
        . 'Browser / device: ' . client_ua() . "\n\n"
        . 'If this was not you, reset your password now: ' . rtrim((string) cfg('base_url'), '/') . "/forgot\n";
  mail_send($user['email'], $subject, $body);
  log_event('ALERT_EMAIL_SENT', $user['username'], $user['id_number'], $subject);
}
