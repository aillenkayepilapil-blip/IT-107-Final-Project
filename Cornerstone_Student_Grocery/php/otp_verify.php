<?php
declare(strict_types=1);
require __DIR__ . '/inc/web.php';
require_post();
check_csrf('otp');
$pre = pre_state();
if (!$pre) go('login');                                  // the OTP step cannot be skipped or reused
ip_guard('otp');

$err = otp_check($pre['id'], $pre['purpose'], trim((string) ($_POST['code'] ?? '')));
if ($err !== '') fail_back('otp', ['code' => $err]);

$user = user_by_id($pre['id']);
if (!$user) go('login');
unset($_SESSION['pre']);

if ($pre['purpose'] === 'register') {
  q("UPDATE users SET status = 'active' WHERE id_number = ?", [$user['id_number']]);
  log_event('ACCOUNT_VERIFIED', $user['username'], $user['id_number']);
  session_regenerate_id(true);
  $_SESSION = ['uid' => $user['id_number'], 'role' => $user['role'], 'last' => time()];
  log_event('LOGIN_SUCCESS', $user['username'], $user['id_number']);
  go('account');
if ($pre['purpose'] === 'register') {
  q("UPDATE users SET status = 'active' WHERE id_number = ?", [$user['id_number']]);
  log_event('ACCOUNT_VERIFIED', $user['username'], $user['id_number']);
  session_regenerate_id(true);
  $_SESSION = ['uid' => $user['id_number'], 'role' => $user['role'], 'last' => time()];
  log_event('LOGIN_SUCCESS', $user['username'], $user['id_number']);
  go('account');
}
if ($pre['purpose'] === 'reset') {
  $_SESSION['reset_ok'] = ['id' => $user['id_number'], 't' => time()];   // the server remembers: steps 1-5 are done
  go('change_password');
}
if ($pre['purpose'] === 'reset') {
  $_SESSION['reset_ok'] = ['id' => $user['id_number'], 't' => time()];   // the server remembers: steps 1-5 are done
  go('change_password');
}


if ($pre['purpose'] === 'reset') {
  $_SESSION['reset_ok'] = ['id' => $user['id_number'], 't' => time()];   // the server remembers: steps 1-5 are done
  go('change_password');
}
// log-in: only now is a session created
if ($user['status'] !== 'active') go('login');
session_regenerate_id(true);
$_SESSION = ['uid' => $user['id_number'], 'role' => $user['role'], 'last' => time()];
log_event('LOGIN_SUCCESS', $user['username'], $user['id_number']);
go('account');
