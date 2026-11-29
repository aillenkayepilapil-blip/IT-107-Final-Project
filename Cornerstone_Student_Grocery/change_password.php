<?php
declare(strict_types=1);
require __DIR__ . '/php/inc/layout.php';
$ok = $_SESSION['reset_ok'] ?? null;
if (!is_array($ok) || time() - (int) $ok['t'] > 600) { unset($_SESSION['reset_ok']); go('login'); }   // direct URL -> back to log-in
page_start('Change Password', 'change');
?>
<form class="card narrow" id="change-form" action="php/change_password" method="post" novalidate>
  <h1>Change Password</h1>
  <?= csrf_field() ?>
  <p class="error" id="form-error" role="alert"></p>
  <div class="field">
    <label for="password">Enter Password<span class="req">*</span></label>
    <input id="password" name="password" type="password" autocomplete="new-password">
    <div class="meter" id="meter"><span></span></div><p class="note" id="meter-label">Strength: -</p>
  </div>
  <div class="field"><label for="confirm">Re-enter Password<span class="req">*</span></label><input id="confirm" name="confirm" type="password" autocomplete="new-password"></div>
  <button class="btn" type="submit">Change Password</button>
</form>
<?php page_end(['change']); ?>
