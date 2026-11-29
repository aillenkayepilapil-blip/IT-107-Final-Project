<?php
// Forgot Password, step 1: username + CAPTCHA.
declare(strict_types=1);
require __DIR__ . '/inc/web.php';
require_post();
check_csrf('forgot');
ip_guard('forgot');

$u = (string) ($_POST['username'] ?? '');
$errors = [];
if ($u === '') $errors['username'] = 'Username is required.';
$cap = captcha_error((string) ($_POST['captcha'] ?? ''));
if ($cap !== '') $errors['captcha'] = $cap;
if ($errors) fail_back('forgot', $errors);

$st = lock_status($u);
if ($st['remaining'] > 0) fail_back('forgot', ['form' => 'Too many attempts. Try again in ' . $st['remaining'] . ' seconds.'], ['lock' => $st['remaining']]);

$user = username_error($u) === '' ? user_by_username($u) : null;
log_event('RESET_REQUESTED', $u, $user['id_number'] ?? null);
$_SESSION['fp'] = ['u' => mb_substr(mb_scrub($u), 0, 50), 't' => time()];   // same screen whether or not the user exists
go('forgot');
