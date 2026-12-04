<?php
declare(strict_types=1);
require __DIR__ . '/php/inc/layout.php';
require_login();
$u = current_user();
if (!$u) { end_session(); go('login'); }

$name = preg_replace('/\s+/', ' ', trim($u['first_name'] . ' ' . ($u['middle_name'] ?? '') . ' ' . $u['family_name'] . ' ' . ($u['name_ext'] ?? '')));
$initial = strtoupper(substr($u['first_name'], 0, 1));
$mobile = decrypt_field($u['mobile_enc']);          // decrypted only to show it to its owner
$isAdmin = $u['role'] === 'admin';
$flash = flash_take();
$points = (float) ($u['points'] ?? 0);               // column added by sql/upgrade_profile.sql
$validUntil = date('m/d/Y', strtotime((string) $u['valid_until']));
$address = "{$u['street']}, {$u['barangay']}, {$u['city']}, {$u['province']}, {$u['country']} {$u['zip']}";
$qrText = 'CORNERSTONE|' . $u['id_number'] . '|' . $u['valid_until'];   // drawn as a real QR code by js/qr.js
$ext = (string) ($u['name_ext'] ?? '');
$extKnown = in_array($ext, ['', 'Jr.', 'Sr.'], true);
$rows = ['ID Number' => $u['id_number'], 'Name' => $name, 'Birthdate' => $u['birthdate'], 'Username' => $u['username']];
$sel = fn(bool $on): string => $on ? ' selected' : '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="csrf" content="<?= e(csrf_token()) ?>">
  <title>My Profile - <?= e(SYSTEM_NAME) ?></title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&family=Cormorant+Garamond:wght@600;700&display=swap" rel="stylesheet">
  <script src="js/theme.js"></script>
  <link rel="stylesheet" href="css/profile.css">
</head>
<body data-flash="<?= e(json_encode($flash, JSON_INVALID_UTF8_SUBSTITUTE)) ?>" data-idle="<?= $isAdmin ? (int) SEED['idleMinutes'] : 0 ?>" data-uid="<?= e($u['id_number']) ?>">
  <div class="system-name"><?= e(SYSTEM_NAME) ?></div>

  <svg class="sprite" aria-hidden="true">
    <symbol id="i-spark" viewBox="0 0 24 24"><path d="M12 1l2.5 8.5L23 12l-8.5 2.5L12 23l-2.5-8.5L1 12l8.5-2.5z"/></symbol>
    <symbol id="i-home" viewBox="0 0 24 24"><path d="M3 11l9-8 9 8M5 10v10h14V10"/></symbol>
    <symbol id="i-user" viewBox="0 0 24 24"><circle cx="12" cy="8" r="4"/><path d="M4 21c0-4 4-6 8-6s8 2 8 6"/></symbol>
    <symbol id="i-logout" viewBox="0 0 24 24"><path d="M9 21H5V3h4M16 17l5-5-5-5M21 12H9"/></symbol>
    <symbol id="i-mail" viewBox="0 0 24 24"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="M3 7l9 6 9-6"/></symbol>
    <symbol id="i-phone" viewBox="0 0 24 24"><path d="M5 3h4l2 5-3 2a11 11 0 006 6l2-3 5 2v4a2 2 0 01-2 2A16 16 0 013 5a2 2 0 012-2"/></symbol>
    <symbol id="i-pencil" viewBox="0 0 24 24"><path d="M4 20l4-1 11-11-3-3L5 16z"/></symbol>
    <symbol id="i-shield" viewBox="0 0 24 24"><path d="M12 3l8 3v6c0 5-3.5 8-8 9-4.5-1-8-4-8-9V6z"/></symbol>
    <symbol id="i-bag" viewBox="0 0 24 24"><path d="M5 8h14l-1 12H6zM9 8V6a3 3 0 016 0v2"/></symbol>
    <symbol id="i-tag" viewBox="0 0 24 24"><path d="M3 12V3h9l9 9-9 9zM8 8h.01"/></symbol>
    <symbol id="i-brush" viewBox="0 0 24 24"><circle cx="12" cy="12" r="9"/><path d="M12 3v18M12 3a9 9 0 010 18"/></symbol>
    <symbol id="i-coin" viewBox="0 0 24 24"><circle cx="12" cy="12" r="9"/><path d="M12 7v10M9.5 9.5c0-1 1-1.5 2.5-1.5s2.5.6 2.5 1.7-1 1.4-2.5 1.8-2.5.8-2.5 1.8 1 1.7 2.5 1.7 2.5-.5 2.5-1.5"/></symbol>
  </svg>

  <div class="app">
    <aside class="sidebar">
      <div class="brand">
        <img class="brand-logo" src="images/logo.webp" alt="Cornerstone logo">
        <p class="brand-name">CORNERSTONE</p>
        <p class="brand-tag">Best Deals Right Around the Corner!</p>
      </div>

      <div class="profile-pic">
        <label class="avatar-btn" for="avatar-input" title="Change profile picture">
          <span class="avatar big" data-avatar><img alt="Your profile picture" hidden><b><?= e($initial) ?></b></span>
          <span class="badge-edit"><svg><use href="#i-pencil"/></svg></span>
        </label>
        <input id="avatar-input" class="visually-hidden" type="file" accept="image/png,image/jpeg,image/webp">
        <p class="pic-name"><?= e($name) ?></p>
        <p class="pic-role"><?= $isAdmin ? 'Administrator' : 'Student Member' ?></p>
        <p class="error" id="avatar-msg" role="alert"></p>
        <button class="link-btn" type="button" id="avatar-remove" hidden>Remove photo</button>
      </div>

      <nav class="side-nav" aria-label="Member">
        <a href="index"><svg><use href="#i-home"/></svg> Home</a>
        <a href="account" aria-current="page"><svg><use href="#i-user"/></svg> Profile</a>
        <button type="button" class="nav-soon" title="Coming soon"><svg><use href="#i-bag"/></svg> My Orders</button>
        <button type="button" class="nav-soon" title="Coming soon"><svg><use href="#i-tag"/></svg> Exclusive Student Deals</button>
        <?php if ($isAdmin): ?><a href="dashboard"><svg><use href="#i-shield"/></svg> Security dashboard</a><?php endif; ?>
      </nav>

      <form class="logout-form" action="php/logout" method="post">
        <?= csrf_field() ?>
        <button class="logout" type="submit"><svg><use href="#i-logout"/></svg> Log Out</button>
      </form>
    </aside>

    <main class="content">
      <header class="topbar">
        <div>
          <h1>My Profile</h1>
          <p class="lead">Welcome, <?= e($u['first_name']) ?>! You are logged in as <b><?= e($u['username']) ?></b>.</p>
        </div>
        <div class="top-actions">
          <div class="menu-wrap">
            <button class="avatar-trigger" type="button" id="menu-btn" aria-haspopup="menu" aria-expanded="false" aria-controls="avatar-menu" aria-label="Account menu">
              <span class="avatar" data-avatar><img alt="" hidden><b><?= e($initial) ?></b></span>
            </button>
            <div class="menu" id="avatar-menu" role="menu" hidden>
              <button type="button" role="menuitem" id="appearance-btn" aria-expanded="false"><svg><use href="#i-brush"/></svg> Appearance</button>
              <div class="theme-options" id="theme-options" hidden>
                <label><input type="radio" name="theme" value="light"> Light</label>
                <label><input type="radio" name="theme" value="dark"> Dark</label>
                <label><input type="radio" name="theme" value="system"> Use my device setting</label>
              </div>
              <form action="php/logout" method="post">
                <?= csrf_field() ?>
                <button type="submit" role="menuitem"><svg><use href="#i-logout"/></svg> Log Out</button>
              </form>
            </div>
          </div>
        </div>
      </header>

      <p class="flash-msg" id="flash-msg" role="status"></p>

      <section class="top-cards">
        <article class="member-card">
          <div class="card-brand"><img class="card-logo" src="images/logo.webp" alt="Cornerstone logo"> CORNERSTONE</div>
          <div class="card-body">
            <div>
              <p class="card-label">STUDENT MEMBER</p>
              <p class="card-name"><?= e($name) ?></p>
              <p><?= e($u['id_number']) ?></p>
              <p class="small">Valid until: <?= e($validUntil) ?></p>
            </div>
            <div class="qr" role="img" aria-label="Membership QR code for <?= e($u['id_number']) ?>" data-qr="<?= e($qrText) ?>"></div>
          </div>
        </article>

        <article class="points-card">
          <h2 class="card-title">Student Points</h2>
          <div class="points-top">
            <div class="coin"><svg><use href="#i-coin"/></svg></div>
            <div>
              <p class="points-label">Current balance</p>
              <p class="points-value"><?= e(number_format($points, 1)) ?> <span>pts</span></p>
            </div>
            <p class="points-bubble">Sign in to get 0.5 points</p>
          </div>
        </article>
      </section>

      <section class="card">
        <div class="acct-head">
          <h2><svg><use href="#i-user"/></svg> Account Information</h2>
          <button class="btn btn-update" type="button" id="edit-open"><svg><use href="#i-pencil"/></svg> Update Information</button>
        </div>
        <div class="account-row">
          <div class="who">
            <span class="avatar" data-avatar><img alt="" hidden><b><?= e($initial) ?></b></span>
            <div><p class="who-name"><?= e($name) ?></p><p class="small"><?= e($u['id_number']) ?></p></div>
          </div>
          <?php if ($isAdmin): ?><a class="btn dark" href="dashboard">Open the security dashboard</a><?php endif; ?>
        </div>
        <dl class="info-grid">
          <div class="info-item"><dt>School / University</dt><dd><?= e($u['school']) ?></dd></div>
          <div class="info-item"><dt>Year Level</dt><dd><?= e($u['year_level']) ?></dd></div>
          <div class="info-item"><dt>Student ID</dt><dd><?= e($u['id_number']) ?></dd></div>
          <div class="info-item"><dt>Student ID Valid Until</dt><dd><?= e($validUntil) ?></dd></div>
          <div class="info-item wide"><dt>Address</dt><dd><?= e($address) ?></dd></div>
          <div class="info-item"><dt>Email</dt><dd><?= e($u['email']) ?></dd></div>
          <div class="info-item"><dt>Contact Number</dt><dd><?= e($mobile) ?></dd></div>
        </dl>
      </section>

      <section class="card">
        <h2><svg><use href="#i-spark"/></svg> Registration Details</h2>
        <dl class="detail-list">
          <?php foreach ($rows as $k => $v): ?><dt><?= e($k) ?></dt><dd><?= e($v) ?></dd><?php endforeach; ?>
        </dl>
      </section>
    </main>
  </div>

  <footer class="site-footer">© 2026 Aillen Kaye D. Pilapil. All rights reserved.</footer>

  <!-- Update Information: the registration fields again, pre-filled -->
  <div class="edit-modal" id="edit-modal" data-open="<?= empty($flash['errors']) ? '0' : '1' ?>" hidden>
    <form class="edit-box" id="edit-form" action="php/update_profile" method="post" novalidate role="dialog" aria-modal="true" aria-labelledby="edit-title">
      <button class="edit-x" type="button" id="edit-x" aria-label="Close">×</button>
      <h2 id="edit-title">Update Information</h2>
      <p class="small muted">Change your registration details. Your membership validity (<?= e($validUntil) ?>) is set automatically and cannot be edited.</p>
      <?= csrf_field() ?>
      <p class="error" id="form-error" role="alert"></p>
      <div class="edit-grid">
        <div class="field"><label for="idnum">Student ID<span class="req">*</span></label><input id="idnum" name="idnum" maxlength="9" value="<?= e($u['id_number']) ?>" placeholder="xxxx-xxxx"></div>
        <div class="field"><label for="school">School / University<span class="req">*</span></label>
          <select id="school" name="school"><?php foreach (SCHOOLS as $sc): ?><option<?= $sel($sc === $u['school']) ?>><?= e($sc) ?></option><?php endforeach; ?></select></div>
        <div class="field"><label for="first">First Name<span class="req">*</span></label><input id="first" name="first" value="<?= e($u['first_name']) ?>" placeholder="Enter your first name"></div>
        <div class="field"><label for="middle">Middle Name<span class="opt">optional</span></label><input id="middle" name="middle" value="<?= e($u['middle_name'] ?? '') ?>" placeholder="Enter your middle name"></div>
        <div class="field"><label for="family">Family Name<span class="req">*</span></label><input id="family" name="family" value="<?= e($u['family_name']) ?>" placeholder="Enter your family name"></div>
        <div class="field"><label for="ext">Name Extension<span class="opt">optional</span></label>
          <select id="ext" name="ext"><option value=""<?= $sel($ext === '') ?>>None</option><option<?= $sel($ext === 'Jr.') ?>>Jr.</option><option<?= $sel($ext === 'Sr.') ?>>Sr.</option><option<?= $sel(!$extKnown) ?>>Other</option></select></div>
        <div class="field" id="extother-field" hidden><label for="extother">Other Extension<span class="req">*</span></label><input id="extother" name="extother" value="<?= e($extKnown ? '' : $ext) ?>" placeholder="I, II, III, IV, IX, X"></div>
        <div class="field"><label id="birth-label">Birthdate<span class="req">*</span></label>
          <div class="date-row" role="group" aria-labelledby="birth-label">
            <select id="birth_m" aria-label="Birthdate month"><option value="">Month</option></select>
            <select id="birth_d" aria-label="Birthdate day"><option value="">Day</option></select>
            <select id="birth_y" aria-label="Birthdate year"><option value="">Year</option></select>
          </div>
          <input type="hidden" id="birth" name="birth" value="<?= e($u['birthdate']) ?>"></div>
        <div class="field"><label for="year">Year Level<span class="req">*</span></label>
          <select id="year" name="year"><?php foreach (YEARS as $y): ?><option<?= $sel($y === $u['year_level']) ?>><?= e($y) ?></option><?php endforeach; ?></select></div>
        <div class="field"><label for="street">Purok / Street<span class="req">*</span></label><input id="street" name="street" value="<?= e($u['street']) ?>" placeholder="House no. / Purok / Street"></div>
        <div class="field"><label for="barangay">Barangay<span class="req">*</span></label><input id="barangay" name="barangay" value="<?= e($u['barangay']) ?>" placeholder="Enter your barangay"></div>
        <div class="field"><label for="city">Municipality / City<span class="req">*</span></label><input id="city" name="city" value="<?= e($u['city']) ?>" placeholder="Enter your municipality / city"></div>
        <div class="field"><label for="province">Province<span class="req">*</span></label><input id="province" name="province" value="<?= e($u['province']) ?>" placeholder="Enter your province"></div>
        <div class="field"><label for="country">Country<span class="req">*</span></label><input id="country" name="country" value="<?= e($u['country']) ?>" placeholder="Enter your country"></div>
        <div class="field"><label for="zip">ZIP Code<span class="req">*</span></label><input id="zip" name="zip" inputmode="numeric" maxlength="4" value="<?= e($u['zip']) ?>" placeholder="4-digit ZIP code"></div>
        <div class="field"><label for="email">Email<span class="req">*</span></label><input id="email" name="email" type="email" value="<?= e($u['email']) ?>" placeholder="name@example.com"></div>
        <div class="field"><label for="mobile">Contact Number<span class="req">*</span></label><input id="mobile" name="mobile" inputmode="numeric" maxlength="11" value="<?= e($mobile) ?>" placeholder="09000000000"></div>
        <div class="field wide"><label for="current">Current password<span class="req">*</span></label><input id="current" name="current" type="password" autocomplete="current-password" placeholder="Enter your password to confirm the changes"></div>
      </div>
      <div class="edit-actions">
        <button class="btn" type="button" id="edit-cancel">Cancel</button>
        <button class="btn dark" type="submit">Save changes</button>
      </div>
    </form>
  </div>

  <?php if ($isAdmin): ?>
  <div class="idle-box" id="idle-box" role="alertdialog" aria-labelledby="idle-title" hidden>
    <h2 id="idle-title">Are you still there?</h2>
    <p>You will be logged out in <b id="idle-left">10</b> seconds because of inactivity.</p>
    <button type="button" class="btn" id="idle-stay">Stay logged in</button>
  </div>
  <?php endif; ?>

  <script src="js/common.js"></script>
  <script src="js/qr.js"></script>
  <script src="js/profile.js"></script>
  <script src="js/profile-ui.js"></script>
  <script src="js/profile-edit.js"></script>
  <?php if ($isAdmin): ?><script src="js/idle.js"></script><?php endif; ?>
</body>
</html>
