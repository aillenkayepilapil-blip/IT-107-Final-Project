<?php
// Forgot Password, step 2: security answer. A wrong answer counts toward the SAME lockout as log-in.
declare(strict_types=1);
require __DIR__ . '/inc/web.php';
require_post();
check_csrf('forgot');
$fp = $_SESSION['fp'] ?? null;
if (!is_array($fp) || time() - (int) $fp['t'] > 1800) { unset($_SESSION['fp']); go('forgot'); }
ip_guard('forgot');

$typed = (string) $fp['u'];
$qn = (int) ($_POST['question'] ?? 0);
$a1 = (string) ($_POST['answer'] ?? '');
$a2 = (string) ($_POST['answer2'] ?? '');
$errors = [];
if (!in_array($qn, SEED['questions'], true)) $errors['form'] = 'Please choose one of the questions.';
$m = text_error($a1, 'Answer', 2, 50, false, false);
if ($m !== '') $errors['answer'] = $m;
if ($a2 !== $a1) $errors['answer2'] = 'Answers do not match.';
if ($errors) fail_back('forgot', $errors);

$st = lock_status($typed);
if ($st['remaining'] > 0) fail_back('forgot', ['form' => 'Too many attempts. Try again in ' . $st['remaining'] . ' seconds.'], ['lock' => $st['remaining']]);

$user = username_error($typed) === '' ? user_by_username($typed) : null;
if ($user && $user['status'] !== 'active') $user = null;
$hash = $user ? q('SELECT answer_hash FROM security_answers WHERE id_number = ? AND question_no = ?', [$user['id_number'], $qn])->fetchColumn() : false;
$ok = password_verify(strtolower($a1), $hash ?: dummy_hash()) && $user && $hash;

if (!$ok) {
  $r = record_failure($typed, $user, 'wrong security answer');
  fail_back('forgot', ['form' => 'Incorrect answer.'], ['lock' => $r['lock']]);
}
reset_failures($typed);
unset($_SESSION['fp']);
$sent = otp_issue($user, 'reset');
start_pre($user['id_number'], 'reset');
if (!$sent) flash_set(['errors' => ['form' => 'We could not send the email. Press "Resend OTP" to try again.']]);
go('otp');
