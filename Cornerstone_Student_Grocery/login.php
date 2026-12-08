<?php
declare(strict_types=1);
require __DIR__ . '/php/inc/layout.php';
if (logged_in()) go(session_is_admin() ? 'dashboard' : 'account');
page_start('Log-in', 'login');
$u = null;
modal_start('left');
modal_switch('No account yet?', 'Register', 'register');
?>
<form class="pop-form" id="login-form" action="php/login" method="post" novalidate>
  <h2 id="modal-title">Welcome back</h2>
  <?= csrf_field() ?>
  <p class="flash" id="flash-msg" role="status"></p>
  <p class="error" id="form-error" role="alert"></p>
  <div class="field"><label for="username">Username<span class="req">*</span></label><input id="username" name="username" autocomplete="username" placeholder="Enter your username"></div>
  <div class="field">
    <label for="password">Password<span class="req">*</span></label>
    <input id="password" name="password" type="password" autocomplete="current-password" placeholder="Enter your password">
    <label class="inline"><input type="checkbox" id="show-pw"> Show Password</label>
  </div>
  <?= captcha_block() ?>
  <p class="countdown" id="countdown" role="status"></p>
  <button class="btn" type="submit" id="login-btn">Log-in</button>
  <p class="links"><a id="forgot" href="forgot" hidden>Forgot Password? Reset Here</a></p>
  <p class="links">No account yet? <a id="register-link" href="register">Please register here</a></p>
</form>
<?php modal_end('images/grocery-basket.jpg', 'A shopping cart full of fresh groceries'); page_end(['login', 'modal']); ?>