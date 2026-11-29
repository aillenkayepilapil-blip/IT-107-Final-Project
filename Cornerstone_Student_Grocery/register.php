<?php
declare(strict_types=1);
require __DIR__ . '/php/inc/layout.php';
if (logged_in()) go('account');
page_start('Register', 'register');
?>
<form class="card" id="reg-form" action="php/register" method="post" novalidate>
  <h1>Register</h1>
  <?= csrf_field() ?>
  <p class="error" id="form-error" role="alert"></p>
  <div class="hp" aria-hidden="true"><label for="website">Leave this field empty</label><input id="website" name="website" tabindex="-1" autocomplete="off"></div>

  <h2>Personal information</h2>
  <div class="grid">
    <div class="field"><label for="idnum">ID Number<span class="req">*</span></label><input id="idnum" name="idnum" placeholder="xxxx-xxxx" maxlength="9"></div>
    <div class="field"><label for="first">First Name<span class="req">*</span></label><input id="first" name="first"></div>
    <div class="field"><label for="middle">Middle Name<span class="opt">optional</span></label><input id="middle" name="middle"></div>
    <div class="field"><label for="family">Family Name<span class="req">*</span></label><input id="family" name="family"></div>
    <div class="field">
      <label for="ext">Name Extension<span class="opt">optional</span></label>
      <select id="ext" name="ext"><option value="">None</option><option>Jr.</option><option>Sr.</option><option>Other</option></select>
    </div>
    <div class="field" id="extother-field" hidden><label for="extother">Other Extension<span class="req">*</span></label><input id="extother" name="extother" placeholder="I, II, III, IV, IX, X"></div>
    <div class="field"><label for="birth">Birthdate<span class="req">*</span></label><input id="birth" name="birth" type="date"></div>
    <div class="field"><label for="age">Age</label><input id="age" readonly tabindex="-1"></div>
  </div>

  <h2>Address</h2>
  <div class="grid">
    <div class="field"><label for="street">Purok / Street<span class="req">*</span></label><input id="street" name="street"></div>
    <div class="field"><label for="barangay">Barangay<span class="req">*</span></label><input id="barangay" name="barangay"></div>
    <div class="field"><label for="city">Municipality / City<span class="req">*</span></label><input id="city" name="city"></div>
    <div class="field"><label for="province">Province<span class="req">*</span></label><input id="province" name="province"></div>
    <div class="field"><label for="country">Country<span class="req">*</span></label><input id="country" name="country"></div>
    <div class="field"><label for="zip">ZIP Code<span class="req">*</span></label><input id="zip" name="zip" inputmode="numeric" maxlength="4"></div>
  </div>

  <h2>Student membership details</h2>
  <div class="grid">
    <div class="field"><label for="school">School / University<span class="req">*</span></label><input id="school" name="school"></div>
    <div class="field">
      <label for="year">Year Level<span class="req">*</span></label>
      <select id="year" name="year"><option value="">Select year level</option>
        <?php foreach (YEARS as $y): ?><option><?= e($y) ?></option><?php endforeach; ?>
      </select>
    </div>
    <div class="field"><label for="mobile">Mobile Number<span class="req">*</span></label><input id="mobile" name="mobile" inputmode="numeric" placeholder="09000000000" maxlength="11"></div>
    <div class="field"><label for="validuntil">Student ID Valid Until<span class="req">*</span></label><input id="validuntil" name="validuntil" type="date"></div>
  </div>

  <h2>Account</h2>
  <div class="grid">
    <div class="field"><label for="email">Email<span class="req">*</span></label><input id="email" name="email" type="email"></div>
    <div class="field"><label for="username">Username<span class="req">*</span></label><input id="username" name="username" autocomplete="username"><p class="note" id="username-note"></p></div>
    <div class="field">
      <label for="password">Password<span class="req">*</span></label>
      <input id="password" name="password" type="password" autocomplete="new-password">
      <div class="meter" id="meter"><span></span></div><p class="note" id="meter-label">Strength: -</p>
    </div>
    <div class="field"><label for="confirm">Re-enter Password<span class="req">*</span></label><input id="confirm" name="confirm" type="password" autocomplete="new-password"></div>
  </div>

  <h2>Authentication questions</h2>
  <div class="grid">
    <?php foreach (SEED['questions'] as $i => $qn): $n = $i + 1; ?>
      <div class="field"><label for="qa<?= $n ?>"><?= e(QUESTIONS[$qn]) ?><span class="req">*</span></label><input id="qa<?= $n ?>" name="qa<?= $n ?>" autocomplete="off"></div>
    <?php endforeach; ?>
  </div>

  <h2>Verification</h2>
  <?= captcha_block() ?>

  <div class="field check">
    <label><input type="checkbox" id="consent" name="consent"> <span>I have read the <a href="privacy" target="_blank" rel="noopener">Privacy Notice</a> and agree to the collection and processing of my personal data in accordance with the Data Privacy Act of 2012 (RA 10173).<span class="req">*</span></span></label>
  </div>

  <button class="btn" type="submit">Register</button>
</form>
<?php page_end(['register']); ?>
