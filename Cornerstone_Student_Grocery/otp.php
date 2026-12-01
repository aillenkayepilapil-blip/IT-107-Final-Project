<?php
declare(strict_types=1);
require __DIR__ . '/php/inc/layout.php';
$pre = pre_state();
if (!$pre) go('login');                       // typing /otp directly without a password step -> back to log-in
$user = user_by_id($pre['id']);
if (!$user) go('login');
$titles = ['register' => 'Verify your account', 'login' => 'Your log-in code', 'reset' => 'Password reset code'];
$wait = otp_wait($pre['id'], $pre['purpose']);
page_start($titles[$pre['purpose']], 'otp');
$u = null;
require __DIR__ . '/php/inc/home.php';
modal_start();
?>
<form class="pop-form" id="otp-form" action="php/otp_verify" method="post" novalidate>
  <h2 id="modal-title"><?= e($titles[$pre['purpose']]) ?></h2>
  <?= csrf_field() ?>
  <p class="flash" id="flash-msg" role="status"></p>
  <p class="error" id="form-error" role="alert"></p>
  <p>We sent a 6-digit code to <b><?= e(mask_email($user['email'])) ?></b>. It expires in <?= (int) SEED['otpMinutes'] ?> minutes.</p>
  <div class="field"><label for="code">6-digit code<span class="req">*</span></label><input id="code" name="code" inputmode="numeric" maxlength="6" autocomplete="one-time-code"></div>
  <button class="btn" type="submit">Verify</button>
</form>
<form class="pop-form otp-resend" action="php/otp_resend" method="post" data-wait="<?= $wait ?>">
  <?= csrf_field() ?>
  <button class="btn ghost" type="submit" id="resend-btn">Resend OTP</button>
  <p class="links"><a href="login">Back to log-in</a></p>
</form>
<?php modal_end(); page_end(['otp', 'modal']); ?>