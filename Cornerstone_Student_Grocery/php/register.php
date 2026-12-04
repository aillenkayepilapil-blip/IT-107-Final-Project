<?php
declare(strict_types=1);
require __DIR__ . '/inc/web.php';
require_post();
check_csrf('register');

// Protection 8: honeypot. A real person never sees this field. If it is filled, a bot did it: refuse silently.
if (trim((string) ($_POST['website'] ?? '')) !== '') go('index');

ip_guard('register');
$p = array_map(fn($v) => is_string($v) ? $v : '', $_POST);

$errors = validate_registration($p);
$cap = captcha_error($p['captcha'] ?? '');
if ($cap !== '') $errors['captcha'] = $cap;

// Unique ID Number, email and username
if (!$errors) {
  $email = strtolower($p['email']);
  foreach (q('SELECT id_number, email, username FROM users WHERE id_number = ? OR email = ? OR username = ?', [$p['idnum'], $email, $p['username']])->fetchAll() as $d) {
    if ($d['id_number'] === $p['idnum']) $errors['idnum'] = 'This ID Number is already registered.';
    if (strtolower($d['email']) === $email) $errors['email'] = 'This email is already registered.';
    if (strtolower($d['username']) === strtolower($p['username'])) $errors['username'] = 'Username is already taken.';
  }
}
if ($errors) fail_back('register', $errors);

$ext = $p['ext'] === 'Other' ? $p['extother'] : ($p['ext'] === '' ? null : $p['ext']);   // "Other": save exactly what was typed
$hash = hash_secret($p['password']);
// The form no longer asks for "Student ID Valid Until", but users.valid_until is NOT NULL, so set it here (1 year from sign-up).
$validUntil = date('Y-m-d', strtotime('+1 year'));
$pdo = db();
$pdo->beginTransaction();
try {
  q('INSERT INTO users (id_number, first_name, middle_name, family_name, name_ext, birthdate, street, barangay, city, province, country, zip,
                        email, username, password_hash, mobile_enc, school, year_level, valid_until, role, status, consented_at, created_at)
     VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)', [
    $p['idnum'], $p['first'], $p['middle'] === '' ? null : $p['middle'], $p['family'], $ext, $p['birth'],
    $p['street'], $p['barangay'], $p['city'], $p['province'], $p['country'], $p['zip'],
    strtolower($p['email']), $p['username'], $hash, encrypt_field($p['mobile']),
    $p['school'], $p['year'], $validUntil, 'user', 'pending', now(), now(),
  ]);
  foreach ([1, 2, 3] as $i) {
    q('INSERT INTO security_answers (id_number, slot, question_no, answer_hash) VALUES (?,?,?,?)',
      [$p['idnum'], $i, SEED['questions'][$i - 1], hash_secret(strtolower($p["qa$i"]))]);   // lowercase first, then hash
  }
  q('INSERT INTO password_history (id_number, password_hash, created_at) VALUES (?,?,?)', [$p['idnum'], $hash, now()]);
  $pdo->commit();
} catch (PDOException $ex) {
  $pdo->rollBack();
  error_log('REGISTER DB error: ' . $ex->getMessage());   // log the real cause BEFORE the generic message
  if ($ex->getCode() === '23000') fail_back('register', ['form' => 'This ID Number, email or username is already registered.']);
  throw $ex;
}

log_event('REGISTERED', $p['username'], $p['idnum']);
$user = user_by_id($p['idnum']);
$sent = otp_issue($user, 'register');
start_pre($user['id_number'], 'register');
if (!$sent) flash_set(['errors' => ['form' => 'We could not send the email. Press "Resend OTP" to try again.']]);
go('otp');