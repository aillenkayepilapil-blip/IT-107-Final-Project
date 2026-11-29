<?php
// Monitoring script (handout section 11). Run from the command line ONLY:  C:\xampp\php\php.exe scripts\monitor.php
declare(strict_types=1);
if (PHP_SAPI !== 'cli') { http_response_code(404); echo 'Page Not Found'; exit; }
require __DIR__ . '/../php/inc/core.php';

$since = date('Y-m-d H:i:s', time() - 86400);
$total = (int) q('SELECT COUNT(*) FROM activity_log WHERE created_at >= ?', [$since])->fetchColumn();
$found = [];   // [pattern, severity, target, details]

// 1. IP over the failure threshold (HIGH)
foreach (q("SELECT ip_address, COUNT(*) c, COUNT(DISTINCT username_typed) u FROM activity_log
            WHERE event_type = 'LOGIN_FAILED' AND created_at >= ? GROUP BY ip_address HAVING c >= ?", [$since, SEED['ipThreshold']])->fetchAll() as $r)
  $found[] = ['IP over threshold', 'HIGH', $r['ip_address'], "{$r['c']} failures, {$r['u']} usernames"];

// 2. One account attacked from 3 or more different IPs (MED)
foreach (q("SELECT username_typed, COUNT(DISTINCT ip_address) i FROM activity_log
            WHERE event_type = 'LOGIN_FAILED' AND username_typed IS NOT NULL AND created_at >= ? GROUP BY username_typed HAVING i >= 3", [$since])->fetchAll() as $r)
  $found[] = ['Account targeted', 'MED', (string) $r['username_typed'], "failed log-ins from {$r['i']} different IPs"];

// 3. OTP guessing: 5 or more wrong codes for one account within 10 minutes (MED)
$by = [];
foreach (q("SELECT user_id, created_at FROM activity_log WHERE event_type = 'OTP_FAILED' AND user_id IS NOT NULL AND created_at >= ? ORDER BY user_id, created_at", [$since])->fetchAll() as $r)
  $by[$r['user_id']][] = strtotime($r['created_at']);
foreach ($by as $uid => $ts) {
  for ($i = 0; $i + 4 < count($ts); $i++) {
    if ($ts[$i + 4] - $ts[$i] <= 600) {
      $name = q('SELECT username FROM users WHERE id_number = ?', [$uid])->fetchColumn() ?: $uid;
      $found[] = ['OTP guessing', 'MED', (string) $name, '5+ wrong OTP codes within 10 minutes'];
      break;
    }
  }
}

// 4. Successful log-in between 12:00 AM and 5:00 AM Philippine time (LOW)
foreach (q("SELECT username_typed, MIN(created_at) t FROM activity_log
            WHERE event_type = 'LOGIN_SUCCESS' AND created_at >= ? AND HOUR(created_at) < 5 GROUP BY username_typed", [$since])->fetchAll() as $r)
  $found[] = ['Off-hours log-in', 'LOW', (string) $r['username_typed'], 'log-in at ' . date('g:i A', strtotime($r['t']))];

echo "Cornerstone Student Membership - Monitoring Report\n";
echo 'Run at ' . date('Y-m-d g:i A') . " (PHT). Looked at $total events from the last 24 hours.\n\n";
$new = 0;
foreach ($found as [$pattern, $sev, $target, $details]) {
  $st = q('INSERT IGNORE INTO security_flags (pattern, severity, target, details, flag_date) VALUES (?,?,?,?,CURDATE())',
          [$pattern, $sev, mb_substr($target, 0, 100), mb_substr($details, 0, 255)]);
  $isNew = $st->rowCount() === 1;
  $new += $isNew ? 1 : 0;
  printf("[%-4s] %-18s %-22s %s%s\n", $sev, $pattern, mb_substr($target, 0, 22), $details, $isNew ? '' : '  (already flagged today)');
}
echo "\n" . count($found) . " pattern(s) found, $new new flag(s) saved.\n";
