<?php
// Change Password: only reachable after the reset OTP. The permission is used up on success.
declare(strict_types=1);
require __DIR__ . '/inc/web.php';
require_post();
$ok = $_SESSION['reset_ok'] ?? null;
if (!is_array($ok) || time() - (int) $ok['t'] > 600) { unset($_SESSION['reset_ok']); go('login'); }
check_csrf('change_password');

$user = user_by_id((string) $ok['id']);
if (!$user) go('login');
$pw = (string) ($_POST['password'] ?? '');
$cf = (string) ($_POST['confirm'] ?? '');
$errors = [];
$m = password_error($pw);
if ($m !== '') $errors['password'] = $m;
elseif ($pw !== $cf) $errors['confirm'] = 'Mismatch Password';
else {
  foreach (q('SELECT password_hash FROM password_history WHERE id_number = ? ORDER BY id DESC LIMIT 3', [$user['id_number']])->fetchAll() as $h) {
    if (password_verify($pw, $h['password_hash'])) { $errors['password'] = 'You cannot reuse a recent password.'; break; }   // protection 7
  }
}
if ($errors) fail_back('change_password', $errors);

$hash = hash_secret($pw);
$pdo = db();
$pdo->beginTransaction();
q('UPDATE users SET password_hash = ? WHERE id_number = ?', [$hash, $user['id_number']]);
q('INSERT INTO password_history (id_number, password_hash, created_at) VALUES (?,?,?)', [$user['id_number'], $hash, now()]);
q('UPDATE otps SET used = 1 WHERE id_number = ? AND used = 0', [$user['id_number']]);
$pdo->commit();
unset($_SESSION['reset_ok']);                         // the reset is used up: reload or back button cannot replay it
reset_failures($user['username']);
log_event('PASSWORD_CHANGED', $user['username'], $user['id_number']);
mail_password_changed($user);
flash_set(['msg' => 'Successfully Change Password']);
go('login');
