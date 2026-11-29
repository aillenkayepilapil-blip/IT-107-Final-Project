<?php
declare(strict_types=1);
require __DIR__ . '/php/inc/layout.php';
if (logged_in()) go('account');
if (isset($_GET['restart'])) { unset($_SESSION['fp']); go('forgot'); }
$fp = $_SESSION['fp'] ?? null;
$step2 = is_array($fp) && time() - (int) $fp['t'] <= 1800;
page_start('Forgot Password', 'forgot');
if (!$step2): ?>
<form class="card narrow" id="fp1" action="php/forgot_start" method="post" novalidate>
  <h1>Forgot Password</h1>
  <?= csrf_field() ?>
  <p class="error" id="form-error" role="alert"></p>
  <div class="field"><label for="username">Username<span class="req">*</span></label><input id="username" name="username" autocomplete="username"></div>
  <?= captcha_block() ?>
  <button class="btn" type="submit">Continue</button>
  <p class="links"><a href="login">Back to log-in</a></p>
</form>
<?php else: ?>
<form class="card narrow" id="fp2" action="php/forgot_answer" method="post" novalidate>
  <h1>Forgot Password</h1>
  <?= csrf_field() ?>
  <p class="error" id="form-error" role="alert"></p>
  <p class="countdown" id="countdown" role="status"></p>
  <div class="field">
    <p class="label">Choose the following question<span class="req">*</span></p>
    <?php foreach (SEED['questions'] as $k => $qn): ?>
      <label class="inline"><input type="radio" name="question" value="<?= (int) $qn ?>"<?= $k === 0 ? ' checked' : '' ?>> <span><?= e(QUESTIONS[$qn]) ?></span></label>
    <?php endforeach; ?>
  </div>
  <div class="field"><label for="answer">Your Answer<span class="req">*</span></label><input id="answer" name="answer" autocomplete="off"></div>
  <div class="field"><label for="answer2">Re-enter Answer<span class="req">*</span></label><input id="answer2" name="answer2" autocomplete="off"></div>
  <button class="btn" type="submit" id="fp-btn">Send reset code</button>
  <p class="links"><a href="forgot?restart=1">Start over</a></p>
</form>
<?php endif; page_end(['forgot']); ?>
