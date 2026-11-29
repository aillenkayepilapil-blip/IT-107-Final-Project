<?php
declare(strict_types=1);
require __DIR__ . '/inc/web.php';
require_post();
check_csrf('login');
ip_guard('login');

$u = (string) ($_POST['username'] ?? '');
$pw = (string) ($_POST['password'] ?? '');
$errors = [];
if ($u === '') $errors['username'] = 'Username is required.';
if ($pw === '') $errors['password'] = 'Password is required.';
$cap = captcha_error((string) ($_POST['captcha'] ?? ''));      // a failed CAPTCHA is logged but does NOT count as a failed log-in
if ($cap !== '') $errors['captcha'] = $cap;
if ($errors) fail_back('login', $errors);

// Locked? The server decides, so reloading or clearing cookies changes nothing.
$st = lock_status($u);
if ($st['remaining'] > 0) {
  fail_back('login', ['form' => 'Too many attempts. Try again in ' . $st['remaining'] . ' seconds.'],
            ['lock' => $st['remaining'], 'forgot' => $st['count'] >= SEED['forgotAfter']]);
}

// A username with the wrong format simply cannot exist, so it fails exactly like a wrong password.
$user = username_error($u) === '' ? user_by_username($u) : null;
$ok = password_verify($pw, $user['password_hash'] ?? dummy_hash());   // same work whether or not the user exists
if (!$user || !$ok) {
  $r = record_failure($u, $user, 'wrong username or password');
  fail_back('login', ['form' => 'Invalid username or password.'], ['lock' => $r['lock'], 'forgot' => $r['count'] >= SEED['forgotAfter']]);
}

reset_failures($u);
$purpose = $user['status'] === 'active' ? 'login' : 'register';   // correct password but never verified: verify the email first
$sent = otp_issue($user, $purpose);
start_pre($user['id_number'], $purpose);                         // NO session yet: that only happens after the OTP
if (!$sent) flash_set(['errors' => ['form' => 'We could not send the email. Press "Resend OTP" to try again.']]);
go('otp');
