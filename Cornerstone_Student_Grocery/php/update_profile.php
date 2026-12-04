<?php
declare(strict_types=1);
require __DIR__ . '/inc/web.php';
require_post();
require_login();
check_csrf('account');
$u = current_user();
if (!$u) { end_session(); go('login'); }
ip_guard('account');

// Only the owner may change the details: the current password is required (and never sent back to the page).
$cur = (string) ($_POST['current'] ?? '');
unset($_POST['current']);
if (!password_verify($cur, $u['password_hash'])) {
  log_event('PROFILE_PASSWORD_FAIL', $u['username'], $u['id_number']);
  $_SESSION['pw_fail'] = (int) ($_SESSION['pw_fail'] ?? 0) + 1;
  if ($_SESSION['pw_fail'] >= 5) { end_session(); flash_set(['msg' => 'Too many wrong passwords. Please log in again.']); go('login'); }
  fail_back('account', ['current' => 'That is not your current password.']);
}
unset($_SESSION['pw_fail']);

$p = array_map(fn($v) => is_string($v) ? trim($v) : '', $_POST);
$errors = validate_profile($p);

$email = strtolower($p['email'] ?? '');
if (!$errors) {
  foreach (q('SELECT id_number, email FROM users WHERE (id_number = ? OR email = ?) AND id_number <> ?', [$p['idnum'], $email, $u['id_number']])->fetchAll() as $d) {
    if ($d['id_number'] === $p['idnum']) $errors['idnum'] = 'This ID Number is already registered.';
    if (strtolower($d['email']) === $email) $errors['email'] = 'This email is already registered.';
  }
}
if ($errors) fail_back('account', $errors);

$ext = $p['ext'] === 'Other' ? $p['extother'] : ($p['ext'] === '' ? null : $p['ext']);
$oldId = $u['id_number'];
$pdo = db();
$pdo->beginTransaction();
try {
  q('UPDATE users SET id_number = ?, first_name = ?, middle_name = ?, family_name = ?, name_ext = ?, birthdate = ?,
                      street = ?, barangay = ?, city = ?, province = ?, country = ?, zip = ?,
                      email = ?, mobile_enc = ?, school = ?, year_level = ?
     WHERE id_number = ?', [
    $p['idnum'], $p['first'], $p['middle'] === '' ? null : $p['middle'], $p['family'], $ext, $p['birth'],
    $p['street'], $p['barangay'], $p['city'], $p['province'], $p['country'], $p['zip'],
    $email, encrypt_field($p['mobile']), $p['school'], $p['year'], $oldId,
  ]);
  $pdo->commit();
} catch (PDOException $ex) {
  $pdo->rollBack();
  if ($ex->getCode() === '23000') {
    fail_back('account', $p['idnum'] !== $oldId
      ? ['idnum' => 'The Student ID cannot be changed yet: run sql/upgrade_profile.sql once on the database.']
      : ['email' => 'This email is already registered.']);
  }
  throw $ex;
}

$_SESSION['uid'] = $p['idnum'];                      // the Student ID is the account key
log_event('PROFILE_UPDATED', $u['username'], $p['idnum'], $p['idnum'] !== $oldId ? 'student id changed' : null);
flash_set(['msg' => 'Your information was updated.']);
go('account');
