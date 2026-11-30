<?php
// Shared by the website AND the command-line scripts: config, database, log, encryption.
declare(strict_types=1);
date_default_timezone_set('Asia/Manila');

const SYSTEM_NAME = 'Cornerstone Student Membership';

// Seed values for D1 = 1, D2 = 8 (handout section 2.2)
const SEED = [
  'usernameMin' => 7,  'usernameMax' => 19, 'passwordMin' => 8, 'nameMax' => 28,
  'forgotAfter' => 3,  'lock' => [16, 32, 64],
  'otpMinutes'  => 5,  'idleMinutes' => 6,  'ipThreshold' => 16,
  'questions'   => [1, 4, 6],               // Auth question A, B, C
];

const QUESTIONS = [
  1 => 'What was the name of your first pet?',
  2 => 'Who was your best friend in elementary school?',
  3 => 'Who was your favorite teacher in high school?',
  4 => "What is your mother's maiden first name?",
  5 => 'What street did you live on in Grade 1?',
  6 => 'What was the first song you learned by heart?',
  7 => 'What was the name of your elementary school?',
  8 => 'What dish did you cook for the first time?',
];

const EVENT_TYPES = [
  'REGISTERED', 'ACCOUNT_VERIFIED', 'LOGIN_SUCCESS', 'LOGIN_FAILED', 'OTP_SENT', 'OTP_FAILED',
  'LOCKOUT_TIER_1', 'LOCKOUT_TIER_2', 'LOCKOUT_TIER_3', 'IP_BLOCKED', 'ALERT_EMAIL_SENT',
  'RESET_REQUESTED', 'PASSWORD_CHANGED', 'CAPTCHA_FAILED', 'CSRF_REJECTED',
  'ADMIN_VIEWED_DASHBOARD', 'ADMIN_ACCESS_DENIED',
];

// ---- Protection 11: secrets live in config.php OUTSIDE the project folder ----
function cfg(string $key)
{
  static $c = null;
  if ($c === null) {
    $root = dirname(__DIR__, 2);                                   // .../htdocs/CornerstoneStudent_Grocery
    foreach ([dirname($root, 2) . '/cornerstone_student_grocery_private/config.php',   // C:\xampp\CornerstoneStudent_Grocery_private
              dirname($root)    . '/cornerstone_student_grocery_private/config.php'] as $file) {  // htdocs\CornerstoneStudent_Grocery_private
      if (is_file($file)) { $c = require $file; break; }
    }
    if ($c === null) {
      http_response_code(500);
      echo PHP_SAPI === 'cli' ? "config.php not found in cornerstone_student_grocery_private\n" : 'The server is not configured.';
      exit(1);
    }
  }
  return $c[$key] ?? null;
}

// ---- Protection 10: users never see PHP or SQL errors; they go to a log file ----
ini_set('display_errors', '0');
ini_set('log_errors', '1');
ini_set('error_log', (string) cfg('error_log'));
set_exception_handler(function (Throwable $e): void {
  error_log(get_class($e) . ': ' . $e->getMessage() . ' @ ' . $e->getFile() . ':' . $e->getLine());
  if (PHP_SAPI === 'cli') { fwrite(STDERR, 'Error: ' . $e->getMessage() . "\n"); exit(1); }
  http_response_code(500);
  echo 'Something went wrong. Please try again later.';
  exit;
});

function e($v): string { return htmlspecialchars((string) $v, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); }

// ---- Protection 1: every query goes through a prepared statement ----
function db(): PDO
{
  static $pdo = null;
  if ($pdo === null) {
    $pdo = new PDO(
      'mysql:host=' . cfg('db_host') . ';dbname=' . cfg('db_name') . ';charset=utf8mb4',
      (string) cfg('db_user'), (string) cfg('db_pass'),
      [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC, PDO::ATTR_EMULATE_PREPARES => false]
    );
    $pdo->exec("SET time_zone = '+08:00'");            // Philippine time
  }
  return $pdo;
}
function q(string $sql, array $params = []): PDOStatement
{
  $st = db()->prepare($sql);
  $st->execute($params);
  return $st;
}

function now(): string { return date('Y-m-d H:i:s'); }
function after(int $seconds): string { return date('Y-m-d H:i:s', time() + $seconds); }

// REMOTE_ADDR only. X-Forwarded-For can be faked by the attacker, so we never trust it.
function client_ip(): string { return substr((string) ($_SERVER['REMOTE_ADDR'] ?? 'CLI'), 0, 45); }
function client_ua(): string { return substr(mb_scrub((string) ($_SERVER['HTTP_USER_AGENT'] ?? (PHP_SAPI === 'cli' ? 'CLI' : ''))), 0, 255); }

// ---- Protection 9: activity log (rows are only ever ADDED) ----
function log_event(string $type, ?string $typed = null, ?string $uid = null, ?string $details = null): void
{
  q('INSERT INTO activity_log (event_type, username_typed, user_id, ip_address, user_agent, details, created_at) VALUES (?,?,?,?,?,?,?)', [
    $type,
    $typed === null ? null : substr(mb_scrub($typed), 0, 255),   // exactly as typed (escaped later when displayed)
    $uid, client_ip(), client_ua(),
    $details === null ? null : substr(mb_scrub($details), 0, 500),
    now(),
  ]);
}

// ---- Protection 13: AES-256-GCM with a random IV for each value ----
function enc_key(): string
{
  $k = base64_decode((string) cfg('enc_key'), true);
  if ($k === false || strlen($k) !== 32) throw new RuntimeException('enc_key must be 32 random bytes, base64-encoded.');
  return $k;
}
function encrypt_field(string $plain): string
{
  $iv = random_bytes(12); $tag = '';
  $c = openssl_encrypt($plain, 'aes-256-gcm', enc_key(), OPENSSL_RAW_DATA, $iv, $tag);
  return base64_encode($iv . $tag . $c);
}
function decrypt_field(string $stored): string
{
  $raw = base64_decode($stored, true);
  if ($raw === false || strlen($raw) < 28) return '';
  $p = openssl_decrypt(substr($raw, 28), 'aes-256-gcm', enc_key(), OPENSSL_RAW_DATA, substr($raw, 0, 12), substr($raw, 12, 16));
  return $p === false ? '' : $p;
}

// ---- Hashing (bcrypt cost 10: strong, but light on a student laptop) ----
function hash_secret(string $s): string { return password_hash($s, PASSWORD_BCRYPT, ['cost' => 10]); }
function dummy_hash(): string { static $h = null; return $h ??= hash_secret('dummy-value-for-timing'); }
