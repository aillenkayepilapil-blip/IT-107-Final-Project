<?php
// Bootstrap for every web request: headers, hardened session, CSRF, CAPTCHA, lockout, IP blocking.
declare(strict_types=1);
require_once __DIR__ . '/core.php';
require_once __DIR__ . '/validate.php';
require_once __DIR__ . '/mail.php';
require_once __DIR__ . '/otp.php';

// ---- Protection 12 + back-button defence: headers on every page ----
header('X-Frame-Options: DENY');
header('X-Content-Type-Options: nosniff');
header('Referrer-Policy: same-origin');
header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
header('Pragma: no-cache');

// ---- Protection 6: session hardening ----
ini_set('session.use_strict_mode', '1');
ini_set('session.use_only_cookies', '1');
session_name('CSMSESSID');
session_set_cookie_params(['lifetime' => 0, 'path' => '/', 'httponly' => true, 'samesite' => 'Lax', 'secure' => !empty($_SERVER['HTTPS'])]);
session_start();

$__dir = rtrim(str_replace('\\', '/', dirname((string) $_SERVER['SCRIPT_NAME'])), '/');
define('BASE_PATH', (string) preg_replace('#/php$#', '', $__dir));        // e.g. /Cornerstone_Student_Grocery

function go(string $page): void { header('Location: ' . BASE_PATH . '/' . $page); exit; }
function not_found(): void
{
  http_response_code(404);
  echo '<!DOCTYPE html><title>Page Not Found</title><h1>Page Not Found</h1>';
  exit;
}
function require_post(): void { if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') not_found(); }

// ---- Flash messages: survive exactly one redirect ----
function flash_set(array $d): void { $_SESSION['flash'] = $d; }
function flash_take(): array { $f = $_SESSION['flash'] ?? []; unset($_SESSION['flash']); return is_array($f) ? $f : []; }

// Send the person back to a page with errors under their fields. Passwords and CAPTCHA are never sent back.
function fail_back(string $page, array $errors, array $extra = []): void
{
  $skip = ['password', 'confirm', 'captcha', 'csrf', 'website', 'answer', 'answer2'];
  $old = [];
  foreach ($_POST as $k => $v) if (is_string($v) && !in_array($k, $skip, true)) $old[$k] = mb_substr(mb_scrub($v), 0, 200);
  flash_set(['errors' => $errors, 'old' => $old] + $extra);
  go($page);
}

// ---- Protection 3: CSRF token in every POST form ----
function csrf_token(): string { return $_SESSION['csrf'] ??= bin2hex(random_bytes(32)); }
function csrf_field(): string { return '<input type="hidden" name="csrf" value="' . e(csrf_token()) . '">'; }
function csrf_ok(): bool { $t = $_POST['csrf'] ?? ''; return is_string($t) && $t !== '' && hash_equals(csrf_token(), $t); }
function check_csrf(string $backPage): void
{
  if (csrf_ok()) return;
  log_event('CSRF_REJECTED', isset($_POST['username']) && is_string($_POST['username']) ? $_POST['username'] : null, null, basename((string) $_SERVER['SCRIPT_NAME']));
  fail_back($backPage, ['form' => 'Your session expired or the form was invalid. Please try again.']);
}

// ---- CAPTCHA: the answer lives only in the server-side session ----
function captcha_error(string $typed): string
{
  $code = (string) ($_SESSION['captcha'] ?? '');
  unset($_SESSION['captcha']);                       // every attempt needs a fresh image
  if ($typed === '') return 'Please enter the characters shown.';
  if ($code === '' || !hash_equals($code, strtoupper(trim($typed)))) {
    log_event('CAPTCHA_FAILED', isset($_POST['username']) && is_string($_POST['username']) ? $_POST['username'] : null, null, basename((string) $_SERVER['SCRIPT_NAME']));
    return 'CAPTCHA does not match. Try the new image.';
  }
  return '';
}

// ---- Sessions: login state, idle timeout, logout ----
function end_session(): void
{
  $_SESSION = [];
  $p = session_get_cookie_params();
  setcookie(session_name(), '', ['expires' => time() - 42000, 'path' => $p['path'], 'httponly' => true, 'samesite' => 'Lax']);
  session_destroy();
  session_start();                                   // a brand-new empty session (for flash messages)
}
function logged_in(): bool { return !empty($_SESSION['uid']); }
function session_is_admin(): bool { return logged_in() && ($_SESSION['role'] ?? '') === 'admin'; }
function require_login(): void { if (!logged_in()) go('login'); }
function current_user(): ?array
{
  if (!logged_in()) return null;
  $u = q('SELECT * FROM users WHERE id_number = ? AND status = ?', [$_SESSION['uid'], 'active'])->fetch();
  return $u ?: null;
}
function user_by_id(string $id): ?array { $u = q('SELECT * FROM users WHERE id_number = ?', [$id])->fetch(); return $u ?: null; }
function user_by_username(string $name): ?array { $u = q('SELECT * FROM users WHERE username = ?', [$name])->fetch(); return $u ?: null; }

if (logged_in()) {                                   // idle timeout is enforced HERE, on the server (administrator sessions only)
  if (session_is_admin() && time() - (int) ($_SESSION['last'] ?? 0) > SEED['idleMinutes'] * 60) {
    end_session();
    flash_set(['msg' => 'You were logged out because of inactivity.']);
    go('login');
  }
  if (!defined('NO_TOUCH')) $_SESSION['last'] = time();
}

// +0.5 Student Points for the first sign-in of each day. Quietly does nothing until the points columns exist (sql/upgrade_profile.sql).
function award_signin_points(string $id): void
{
  try { q('UPDATE users SET points = points + 0.5, points_day = ? WHERE id_number = ? AND (points_day IS NULL OR points_day <> ?)', [date('Y-m-d'), $id, date('Y-m-d')]); }
  catch (Throwable $e) { /* points columns not added yet */ }
}

// The "half logged-in" state between password and OTP. It is NOT a session login.
function start_pre(string $id, string $purpose): void
{
  session_regenerate_id(true);
  $_SESSION['pre'] = ['id' => $id, 'purpose' => $purpose, 't' => time()];
}
function pre_state(): ?array
{
  $p = $_SESSION['pre'] ?? null;
  if (!is_array($p) || time() - (int) $p['t'] > 1800) { unset($_SESSION['pre']); return null; }
  return $p;
}

// ---- Lockout (server side). Keyed by the TYPED username so real and fake usernames behave the same. ----
function lock_key(string $typed): string { return mb_strtolower(mb_substr(mb_scrub($typed), 0, 50)); }

function lock_status(string $typed): array
{
  $r = q('SELECT failed_count, locked_until FROM lockouts WHERE username = ?', [lock_key($typed)])->fetch();
  if (!$r) return ['count' => 0, 'remaining' => 0];
  return ['count' => (int) $r['failed_count'], 'remaining' => $r['locked_until'] ? max(0, strtotime($r['locked_until']) - time()) : 0];
}
function reset_failures(string $typed): void
{
  q('UPDATE lockouts SET failed_count = 0, lock_tier = 0, locked_until = NULL WHERE username = ?', [lock_key($typed)]);
}

// Called for every wrong password / wrong security answer. Returns ['count' => n, 'lock' => seconds locked now].
function record_failure(string $typed, ?array $user, string $why): array
{
  log_event('LOGIN_FAILED', $typed, $user['id_number'] ?? null, $why);
  $key = lock_key($typed);
  q('INSERT INTO lockouts (username, failed_count) VALUES (?, 1) ON DUPLICATE KEY UPDATE failed_count = failed_count + 1', [$key]);
  $n = (int) q('SELECT failed_count FROM lockouts WHERE username = ?', [$key])->fetchColumn();
  $lock = 0;
  if ($n % 3 === 0 || $n > 9) {                      // 3, 6, 9 -> tiers 1, 2, 3; after 9 every failure re-locks at tier 3
    $tier = min(3, intdiv($n, 3));
    $lock = SEED['lock'][$tier - 1];
    q('UPDATE lockouts SET lock_tier = ?, locked_until = ? WHERE username = ?', [$tier, after($lock), $key]);
    log_event('LOCKOUT_TIER_' . $tier, $typed, $user['id_number'] ?? null, "$n consecutive failures, locked $lock seconds");
    if ($user && $n <= 9) mail_lockout_alert($user, $n);   // once per tier, never once per attempt
  }
  maybe_block_ip();
  return ['count' => $n, 'lock' => $lock];
}

// ---- Protection 5: IP blocking (any account, 10 minutes) ----
function ip_block_remaining(): int
{
  $t = q('SELECT blocked_until FROM ip_blocks WHERE ip_address = ?', [client_ip()])->fetchColumn();
  return $t ? max(0, strtotime((string) $t) - time()) : 0;
}
function maybe_block_ip(): void
{
  $c = (int) q("SELECT COUNT(*) FROM activity_log WHERE ip_address = ? AND event_type = 'LOGIN_FAILED' AND created_at >= ?",
               [client_ip(), date('Y-m-d H:i:s', time() - 600)])->fetchColumn();
  if ($c >= SEED['ipThreshold'] && ip_block_remaining() === 0) {
    q('INSERT INTO ip_blocks (ip_address, blocked_until) VALUES (?, ?) ON DUPLICATE KEY UPDATE blocked_until = VALUES(blocked_until)', [client_ip(), after(600)]);
    log_event('IP_BLOCKED', null, null, "$c failures in 10 minutes");
  }
}
function ip_guard(string $backPage): void
{
  $r = ip_block_remaining();
  if ($r > 0) fail_back($backPage, ['form' => 'Too many failed attempts from your network. Try again in ' . (int) ceil($r / 60) . ' minute(s).']);
}

function mask_email(string $m): string
{
  [$a, $b] = array_pad(explode('@', $m, 2), 2, '');
  return substr($a, 0, 1) . str_repeat('*', max(2, strlen($a) - 1)) . '@' . $b;
}
