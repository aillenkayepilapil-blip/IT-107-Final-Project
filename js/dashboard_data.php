<?php
// JSON for the dashboard. Admin session only; read-only (SELECT only, never UPDATE/DELETE on the log).
declare(strict_types=1);
define('NO_TOUCH', true);                      // the 60-second auto-refresh must NOT keep an idle session alive
require __DIR__ . '/inc/web.php';
if (($_SESSION['role'] ?? '') !== 'admin') { http_response_code(403); exit; }     // logged out or not admin: nothing at all
header('Content-Type: application/json; charset=utf-8');

$today = date('Y-m-d 00:00:00');
$count = fn(string $type, string $since): int => (int) q('SELECT COUNT(*) FROM activity_log WHERE event_type = ? AND created_at >= ?', [$type, $since])->fetchColumn();

$summary = [
  ['Successful log-ins', $count('LOGIN_SUCCESS', $today)],
  ['Failed log-ins', $count('LOGIN_FAILED', $today)],
  ['Accounts locked now', (int) q('SELECT COUNT(*) FROM lockouts WHERE locked_until > ?', [now()])->fetchColumn()],
  ['IPs blocked now', (int) q('SELECT COUNT(*) FROM ip_blocks WHERE blocked_until > ?', [now()])->fetchColumn()],
  ['OTPs sent', $count('OTP_SENT', $today)],
  ['OTPs failed', $count('OTP_FAILED', $today)],
  ['Alert emails sent', $count('ALERT_EMAIL_SENT', $today)],
];

$since24 = date('Y-m-d H:i:s', time() - 86400);
$per = [];
foreach (q("SELECT DATE_FORMAT(created_at, '%Y-%m-%d %H') AS h, COUNT(*) AS c FROM activity_log WHERE event_type = 'LOGIN_FAILED' AND created_at >= ? GROUP BY h", [$since24])->fetchAll() as $r) $per[$r['h']] = (int) $r['c'];
$hours = [];
for ($i = 23; $i >= 0; $i--) { $k = date('Y-m-d H', time() - $i * 3600); $hours[] = ['label' => date('ga', time() - $i * 3600), 'count' => $per[$k] ?? 0]; }

$ips = [];
foreach (q("SELECT ip_address, COUNT(*) AS c FROM activity_log WHERE event_type = 'LOGIN_FAILED' AND created_at >= ? GROUP BY ip_address ORDER BY c DESC LIMIT 5", [$since24])->fetchAll() as $r) {
  $blocked = (int) q('SELECT COUNT(*) FROM ip_blocks WHERE ip_address = ? AND blocked_until > ?', [$r['ip_address'], now()])->fetchColumn() > 0;
  $ips[] = ['ip' => $r['ip_address'], 'failures' => (int) $r['c'], 'blocked' => $blocked];
}

$flags = q('SELECT severity, pattern, target, details, flag_date FROM security_flags ORDER BY id DESC LIMIT 50')->fetchAll();

// Filters: every value goes in as a bound parameter
$w = []; $p = [];
$from = (string) ($_GET['from'] ?? ''); $to = (string) ($_GET['to'] ?? '');
if (valid_date($from)) { $w[] = 'created_at >= ?'; $p[] = $from . ' 00:00:00'; }
if (valid_date($to))   { $w[] = 'created_at <= ?'; $p[] = $to . ' 23:59:59'; }
$type = (string) ($_GET['type'] ?? '');
if (in_array($type, EVENT_TYPES, true)) { $w[] = 'event_type = ?'; $p[] = $type; }
$user = mb_substr((string) ($_GET['user'] ?? ''), 0, 50);
if ($user !== '') { $w[] = 'username_typed LIKE ?'; $p[] = '%' . addcslashes($user, '%_\\') . '%'; }
$ip = mb_substr((string) ($_GET['ip'] ?? ''), 0, 45);
if ($ip !== '') { $w[] = 'ip_address LIKE ?'; $p[] = addcslashes($ip, '%_\\') . '%'; }
$events = q('SELECT created_at, event_type, username_typed, user_id, ip_address, user_agent, details FROM activity_log'
          . ($w ? ' WHERE ' . implode(' AND ', $w) : '') . ' ORDER BY id DESC LIMIT 50', $p)->fetchAll();

echo json_encode([
  'summary' => $summary, 'hours' => $hours, 'ips' => $ips, 'flags' => $flags, 'events' => $events,
  'types' => EVENT_TYPES, 'time' => date('g:i:s A'),
], JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_INVALID_UTF8_SUBSTITUTE);
