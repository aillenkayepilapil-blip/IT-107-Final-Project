<?php
declare(strict_types=1);
require __DIR__ . '/php/inc/layout.php';
if (logged_in()) go('account');
page_start('Register', 'register');
$u = null;

// Month / Day / Year dropdowns. The hidden input (same id/name as before) carries YYYY-MM-DD to the server.
function date_selects(string $id, string $label): string
{
    $o = '';
    foreach (['m' => 'Month', 'd' => 'Day', 'y' => 'Year'] as $k => $word) {
        $o .= '<select id="' . $id . '_' . $k . '" aria-label="' . e($label . ' ' . strtolower($word)) . '"><option value="">' . $word . '</option></select>';
    }
    return '<div class="date-row" role="group" aria-labelledby="' . $id . '-label">' . $o . '</div>' .
           '<input type="hidden" id="' . $id . '" name="' . $id . '">';
}

modal_start();
modal_switch('Already have an account?', 'Sign in', 'login');
?>
<form class="pop-form" id="reg-form" action="php/register" method="post" novalidate>
  <h2 id="modal-title">Create your account</h2>
  <?= csrf_field() ?>
  <div class="hp" aria-hidden="true"><label for="website">Leave this field empty</label><input id="website" name="website" tabindex="-1" autocomplete="off"></div>
  <ol class="steps" id="steps" aria-label="Registration progress">
    <li data-n="1" class="active"><span class="dot">1</span><span class="lbl">Personal Information</span></li>
    <li data-n="2"><span class="dot">2</span><span class="lbl">Address &amp; College</span></li>
    <li data-n="3"><span class="dot">3</span><span class="lbl">Account &amp; Verification</span></li>
  </ol>
  <p class="error" id="form-error" role="alert"></p>

  <!-- Step 1: personal information -->
  <div class="step" data-step="1">
    <h3 class="step-title">Step 1 of 3 — Personal Information</h3>
    <div class="grid">
      <div class="field"><label for="idnum">ID Number<span class="req">*</span></label><input id="idnum" name="idnum" placeholder="xxxx-xxxx" maxlength="9"></div>
      <div class="field"><label for="first">First Name<span class="req">*</span></label><input id="first" name="first" placeholder="Enter your first name"></div>
      <div class="field"><label for="middle">Middle Name<span class="opt">optional</span></label><input id="middle" name="middle" placeholder="Enter your middle name"></div>
      <div class="field"><label for="family">Family Name<span class="req">*</span></label><input id="family" name="family" placeholder="Enter your family name"></div>
      <div class="field">
        <label for="ext">Name Extension<span class="opt">optional</span></label>
        <select id="ext" name="ext"><option value="">None</option><option>Jr.</option><option>Sr.</option><option>Other</option></select>
      </div>
      <div class="field" id="extother-field" hidden><label for="extother">Other Extension<span class="req">*</span></label><input id="extother" name="extother" placeholder="I, II, III, IV, IX, X"></div>
      <div class="field date-field"><label id="birth-label">Birthdate<span class="req">*</span></label><?= date_selects('birth', 'Birthdate') ?></div>
      <div class="field"><label for="age">Age</label><input id="age" readonly tabindex="-1"></div>
    </div>
  </div>

  <!-- Step 2: address and student membership (system) fields -->
  <div class="step" data-step="2">
    <h3 class="step-title">Step 2 of 3 — Address &amp; College Information</h3>
    <div class="grid">
      <div class="field"><label for="street">Purok / Street<span class="req">*</span></label><input id="street" name="street" placeholder="House no. / Purok / Street"></div>
      <div class="field"><label for="barangay">Barangay<span class="req">*</span></label><input id="barangay" name="barangay" placeholder="Enter your barangay"></div>
      <div class="field"><label for="city">Municipality / City<span class="req">*</span></label><input id="city" name="city" placeholder="Enter your municipality / city"></div>
      <div class="field"><label for="province">Province<span class="req">*</span></label><input id="province" name="province" placeholder="Enter your province"></div>
      <div class="field"><label for="country">Country<span class="req">*</span></label><input id="country" name="country" placeholder="Enter your country"></div>
      <div class="field"><label for="zip">ZIP Code<span class="req">*</span></label><input id="zip" name="zip" inputmode="numeric" maxlength="4" placeholder="4-digit ZIP code"></div>
      <div class="field">
        <label for="school">School / University<span class="req">*</span></label>
        <select id="school" name="school"><option value="">Select school / university</option>
          <?php foreach (SCHOOLS as $sc): ?><option><?= e($sc) ?></option><?php endforeach; ?>
        </select>
      </div>
      <div class="field">
        <label for="year">Year Level<span class="req">*</span></label>
        <select id="year" name="year"><option value="">Select year level</option>
          <?php foreach (YEARS as $y): ?><option><?= e($y) ?></option><?php endforeach; ?>
        </select>
      </div>
      <div class="field"><label for="mobile">Mobile Number<span class="req">*</span></label><input id="mobile" name="mobile" inputmode="numeric" placeholder="09000000000" maxlength="11"></div>
      <div class="field date-field"><label id="validuntil-label">Student ID Valid Until<span class="req">*</span></label><?= date_selects('validuntil', 'Student ID valid until') ?></div>
    </div>
  </div>

  <!-- Step 3: account, authentication questions, CAPTCHA, consent -->
  <div class="step" data-step="3">
    <h3 class="step-title">Step 3 of 3 — Account &amp; Verification</h3>
    <div class="grid">
      <div class="field"><label for="email">Email<span class="req">*</span></label><input id="email" name="email" type="email" placeholder="name@example.com"></div>
      <div class="field"><label for="username">Username<span class="req">*</span></label><input id="username" name="username" autocomplete="username" placeholder="7 to 19 letters and digits"><p class="note" id="username-note"></p></div>
      <div class="field">
        <label for="password">Password<span class="req">*</span></label>
        <div class="pw-wrap"><input id="password" name="password" type="password" autocomplete="new-password" placeholder="At least 8 characters"><button type="button" class="pw-toggle" data-target="password" aria-label="Show password" aria-pressed="false"></button></div>
        <div class="meter" id="meter"><span></span></div><p class="note" id="meter-label">Strength: -</p>
      </div>
      <div class="field"><label for="confirm">Re-enter Password<span class="req">*</span></label><div class="pw-wrap"><input id="confirm" name="confirm" type="password" autocomplete="new-password" placeholder="Re-enter your password"><button type="button" class="pw-toggle" data-target="confirm" aria-label="Show password" aria-pressed="false"></button></div></div>
      <?php foreach (SEED['questions'] as $i => $qn): $n = $i + 1; ?>
        <div class="field"><label for="qa<?= $n ?>"><?= e(QUESTIONS[$qn]) ?><span class="req">*</span></label><input id="qa<?= $n ?>" name="qa<?= $n ?>" autocomplete="off" placeholder="Enter your answer"></div>
      <?php endforeach; ?>
      <?= captcha_block() ?>
    </div>
    <div class="field check">
      <label><input type="checkbox" id="consent" name="consent"> <span>I have read the <a href="privacy" target="_blank" rel="noopener">Privacy Notice</a> and agree to the collection and processing of my personal data in accordance with the Data Privacy Act of 2012 (RA 10173).<span class="req">*</span></span></label>
    </div>
  </div>

  <div class="nav-row">
    <button class="btn ghost" type="button" id="prev" hidden>Back</button>
    <button class="btn" type="button" id="next" disabled>Next Step <span aria-hidden="true">→</span></button>
    <button class="btn" type="submit" id="reg-submit" hidden disabled>Register</button>
  </div>
</form>
<?php modal_end('images/student-shopping.jpg', 'Students laughing together in a grocery cart'); page_end(['register', 'steps', 'modal']); ?>