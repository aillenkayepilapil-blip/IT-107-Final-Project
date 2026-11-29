<?php
declare(strict_types=1);
require __DIR__ . '/php/inc/layout.php';
if (logged_in()) go('account');
page_start('Log-in', 'login');
?>
<form class="card narrow" id="login-form" action="php/login" method="post" novalidate>
  <h1>Log-in</h1>
  <?= csrf_field() ?>
  <p class="flash" id="flash-msg" role="status"></p>
  <p class="error" id="form-error" role="alert"></p>
  <div class="field"><label for="username">Username<span class="req">*</span></label><input id="username" name="username" autocomplete="username"></div>
  <div class="field">
    <label for="password">Password<span class="req">*</span></label>
    <input id="password" name="password" type="password" autocomplete="current-password">
    <label class="inline"><input type="checkbox" id="show-pw"> Show Password</label>
  </div>
  <?= captcha_block() ?>
  <p class="countdown" id="countdown" role="status"></p>
  <button class="btn" type="submit" id="login-btn">Log-in</button>
  <p class="links"><a id="forgot" href="forgot" hidden>Forgot Password? Reset Here</a></p>
  <p class="links">No account yet? <a id="register-link" href="register">Please register here</a></p>
</form>
<?php page_end(['login']); ?>
