<?php
declare(strict_types=1);
require __DIR__ . '/inc/web.php';
require_post();
check_csrf('otp');
$pre = pre_state();
if (!$pre) go('login');
ip_guard('otp');

$wait = otp_wait($pre['id'], $pre['purpose']);
if ($wait > 0) fail_back('otp', ['form' => "Please wait $wait seconds before asking for a new code."]);
if (otp_recent_count($pre['id'], $pre['purpose']) >= 4)          // the first code + 3 resends per 15 minutes
  fail_back('otp', ['form' => 'Resend limit reached (3 per 15 minutes). Please try again later.']);
$user = user_by_id($pre['id']);
if (!$user) go('login');
if (otp_issue($user, $pre['purpose'])) flash_set(['msg' => 'A new code was sent to your email.']);
else flash_set(['errors' => ['form' => 'We could not send the email. Please try again.']]);
go('otp');
