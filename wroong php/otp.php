<?php
// One-time passwords: 6 digits, hashed, purpose-bound, expiring, 3 tries, single use.
declare(strict_types=1);

function otp_issue(array $user, string $purpose): bool
{
  q('UPDATE otps SET used = 1 WHERE id_number = ? AND purpose = ? AND used = 0', [$user['id_number'], $purpose]);   // a new code cancels the old one
  $code = str_pad((string) random_int(0, 999999), 6, '0', STR_PAD_LEFT);                                         // random_int, never rand()
  $expires = after(SEED['otpMinutes'] * 60);
  q('INSERT INTO otps (id_number, purpose, code_hash, expires_at, created_at) VALUES (?,?,?,?,?)',
    [$user['id_number'], $purpose, hash_secret($code), $expires, now()]);
  log_event('OTP_SENT', $user['username'], $user['id_number'], $purpose);
  return mail_otp($user, $purpose, $code, $expires);
}

// Returns '' when the code is right, otherwise the error message to show.
function otp_check(string $id, string $purpose, string $code): string
{
  if (!preg_match('/^\d{6}$/D', $code)) return 'Enter the 6-digit code.';
  $name = q('SELECT username FROM users WHERE id_number = ?', [$id])->fetchColumn() ?: null;
  $row = q('SELECT * FROM otps WHERE id_number = ? AND purpose = ? AND used = 0 ORDER BY id DESC LIMIT 1', [$id, $purpose])->fetch();
  if (!$row) { log_event('OTP_FAILED', $name, $id, 'no active code'); return 'This code is no longer valid. Please request a new one.'; }
  if (strtotime($row['expires_at']) < time()) {
    q('UPDATE otps SET used = 1 WHERE id = ?', [$row['id']]);
    log_event('OTP_FAILED', $name, $id, 'expired');
    return 'This code has expired. Please request a new one.';
  }
  if (!password_verify($code, $row['code_hash'])) {
    $att = (int) $row['attempts'] + 1;
    q('UPDATE otps SET attempts = ?, used = ? WHERE id = ?', [$att, $att >= 3 ? 1 : 0, $row['id']]);     // 3 wrong = cancelled
    log_event('OTP_FAILED', $name, $id, "wrong code, attempt $att");
    return $att >= 3 ? 'Too many wrong codes. This code is cancelled. Please request a new one.' : 'Incorrect code. ' . (3 - $att) . ' attempt(s) left.';
  }
  $st = q('UPDATE otps SET used = 1 WHERE id = ? AND used = 0', [$row['id']]);                            // single use
  if ($st->rowCount() !== 1) return 'This code is no longer valid. Please request a new one.';
  return '';
}

function otp_wait(string $id, string $purpose): int     // seconds left in the 60-second resend cooldown
{
  $t = q('SELECT created_at FROM otps WHERE id_number = ? AND purpose = ? ORDER BY id DESC LIMIT 1', [$id, $purpose])->fetchColumn();
  return $t ? max(0, 60 - (time() - strtotime((string) $t))) : 0;
}
function otp_recent_count(string $id, string $purpose): int   // codes sent in the last 15 minutes
{
  return (int) q('SELECT COUNT(*) FROM otps WHERE id_number = ? AND purpose = ? AND created_at >= ?', [$id, $purpose, date('Y-m-d H:i:s', time() - 900)])->fetchColumn();
}
