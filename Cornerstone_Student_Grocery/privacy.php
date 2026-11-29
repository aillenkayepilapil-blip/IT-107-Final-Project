<?php
declare(strict_types=1);
require __DIR__ . '/php/inc/layout.php';
page_start('Privacy Notice', 'privacy');
$mail = (string) (cfg('smtp_from') ?? '');
?>
<div class="card notice">
  <h1>Privacy Notice</h1>
  <p class="hint">Last updated: <?= e(date('F j, Y')) ?> · Applies to the Cornerstone Student Membership website</p>
  <p>This notice explains what personal information we collect when you register, why we need it, how we protect it, how long we keep it, and who to contact. We follow the Data Privacy Act of 2012 (Republic Act 10173) of the Philippines.</p>

  <div class="short"><strong>The short version</strong>
    <ul>
      <li>We collect only what we need to create your student membership and keep your account safe.</li>
      <li>Your password is never stored as readable text, and your mobile number is stored encrypted.</li>
      <li>We do not sell your information and we do not collect payment card details.</li>
      <li>You can ask to see, correct or delete your information at any time (section 5).</li>
    </ul>
  </div>

  <h2>1. What we collect and why</h2>
  <div class="scroll"><table class="tbl">
    <thead><tr><th>Information</th><th>Type under RA 10173</th><th>Why we need it</th></tr></thead>
    <tbody>
      <tr><td>Membership ID Number</td><td>Personal; the ID number issued to you is also a government-style identifier</td><td>Identify your membership and issue your card</td></tr>
      <tr><td>First, middle and family name, name extension</td><td>Personal</td><td>Address you and print your membership card</td></tr>
      <tr><td>Birthdate (and age)</td><td>Sensitive personal information (age and date of birth)</td><td>Check that you are at least 18 years old</td></tr>
      <tr><td>Home address (street, barangay, city, province, country, ZIP)</td><td>Personal</td><td>Identify your account and support deliveries</td></tr>
      <tr><td>Email address</td><td>Personal</td><td>Send one-time codes and security alerts</td></tr>
      <tr><td>Mobile number (stored encrypted)</td><td>Personal</td><td>Contact you about your account</td></tr>
      <tr><td>School, year level, student ID valid-until date</td><td>Personal; education details are sensitive personal information</td><td>Confirm you are a student and when your discount ends</td></tr>
      <tr><td>Username and password (stored as a one-way hash)</td><td>Personal</td><td>Let you log in securely</td></tr>
      <tr><td>Security question answers (stored as a one-way hash)</td><td>Personal</td><td>Verify your identity if you forget your password</td></tr>
      <tr><td>IP address, browser and activity records</td><td>Personal</td><td>Detect and stop attacks such as repeated failed log-ins</td></tr>
      <tr><td>Date and time you agreed to this notice</td><td>Personal</td><td>Prove that you gave your consent</td></tr>
    </tbody>
  </table></div>
  <p>We do not use your information for marketing. If that changes, we will ask for your separate consent first.</p>

  <h2>2. How we protect it</h2>
  <ul>
    <li>Passwords and security answers are stored only as one-way hashes, so nobody (including our staff) can read them.</li>
    <li>Your mobile number is encrypted with AES-256.</li>
    <li>Forms are protected against forged requests; the database is reached only through safe, parameterized queries.</li>
    <li>Repeated failed log-ins are slowed down or blocked, and every log-in is confirmed with a one-time code sent to your email.</li>
    <li>Secret settings are stored outside the public part of the website, and security events are recorded in a log that the website cannot edit or delete.</li>
    <li>If a breach affects your information, we will tell you and the National Privacy Commission within 72 hours.</li>
  </ul>

  <h2>3. How long we keep it</h2>
  <div class="scroll"><table class="tbl">
    <thead><tr><th>Information</th><th>How long</th></tr></thead>
    <tbody>
      <tr><td>Account and student details</td><td>While your account is active, plus 1 year after you close it</td></tr>
      <tr><td>Security answers</td><td>Deleted when your account is closed</td></tr>
      <tr><td>One-time codes</td><td>Valid for <?= (int) SEED['otpMinutes'] ?> minutes, then unusable</td></tr>
      <tr><td>Security log (IP address, log-in attempts)</td><td>1 year</td></tr>
      <tr><td>Consent record</td><td>As long as we keep your account</td></tr>
    </tbody>
  </table></div>

  <h2>4. Who we share it with</h2>
  <p>We do not sell your information. We share it only with service providers that host our system or send our emails, with your school when needed to confirm your student status, and with authorities when the law requires it.</p>

  <h2>5. Your rights and who to contact</h2>
  <p><strong>Data Protection Officer:</strong> Aillen Kaye D. Pilapil<br>
  <strong>Email:</strong> <?= e($mail) ?><br>
  <strong>Phone:</strong> 09000000000</p>
  <p>You have the right to be informed, to see a copy of your information, to correct it, to ask us to delete or block it, to object or withdraw your consent, and to receive your information in a common format. We will reply within 30 days. If you are not satisfied, you can file a complaint with the <a href="https://privacy.gov.ph" target="_blank" rel="noopener">National Privacy Commission</a>.</p>

  <h2>Cookies</h2>
  <p>We use one essential session cookie to keep you logged in and to protect your forms. We do not use advertising or tracking cookies.</p>
  <h2>Members under 18</h2>
  <p>You must be at least 18 years old to register. Registration is rejected if your birthdate shows you are younger.</p>
</div>
<?php page_end(); ?>
