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
$rows = [
  'ID Number' => $u['id_number'], 'Name' => $name, 'Birthdate' => $u['birthdate'],
  'Address' => "{$u['street']}, {$u['barangay']}, {$u['city']}, {$u['province']}, {$u['country']} {$u['zip']}",
  'Email' => $u['email'], 'Username' => $u['username'], 'Mobile Number' => $mobile,
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="csrf" content="<?= e(csrf_token()) ?>">
  <title>My Profile - <?= e(SYSTEM_NAME) ?></title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&family=Cormorant+Garamond:wght@600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="css/profile.css">
</head>
<body data-flash="<?= e(json_encode($flash, JSON_INVALID_UTF8_SUBSTITUTE)) ?>" data-idle="<?= (int)SEED['idleMinutes'] ?>" data-uid="<?= e($u['id_number']) ?>">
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
  </svg>

  <div class="app">
    <aside class="sidebar">
      <div class="brand">
        <svg class="spark"><use href="#i-spark"/></svg>
        <p class="brand-name">CORNERSTONE</p>
        <p class="brand-tag">Grocer • More for you</p>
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
          <span class="avatar" data-avatar><img alt="" hidden><b><?= e($initial) ?></b></span>
        </div>
      </header>

      <section class="top-cards">
        <article class="member-card">
          <div class="card-brand"><svg class="spark"><use href="#i-spark"/></svg> CORNERSTONE</div>
          <div class="card-body">
            <div>
              <p class="card-label">STUDENT MEMBER</p>
              <p class="card-name"><?= e($name) ?></p>
              <p><?= e($u['id_number']) ?></p>
              <p class="small">Valid until: <?= e($u['valid_until']) ?></p>
            </div>
            <div class="qr" role="img" aria-label="Decorative membership code"></div>
          </div>
        </article>

        <article class="points-card">
          <h2 class="card-title">Student Details</h2>
          <dl class="detail-list">
            <dt>School / University</dt><dd><?= e($u['school']) ?></dd>
            <dt>Year Level</dt><dd><?= e($u['year_level']) ?></dd>
            <dt>Student ID Valid Until</dt><dd><?= e($u['valid_until']) ?></dd>
          </dl>
        </article>
      </section>

      <section class="card">
        <h2><svg><use href="#i-user"/></svg> Account Information</h2>
        <div class="account-row">
          <div class="who">
            <span class="avatar" data-avatar><img alt="" hidden><b><?= e($initial) ?></b></span>
            <div><p class="who-name"><?= e($name) ?></p><p class="small"><?= e($u['id_number']) ?></p></div>
          </div>
          <div class="contact">
            <p><svg><use href="#i-mail"/></svg> <?= e($u['email']) ?></p>
            <p><svg><use href="#i-phone"/></svg> <?= e($mobile) ?></p>
          </div>
          <?php if ($isAdmin): ?><a class="btn dark" href="dashboard">Open the security dashboard</a><?php endif; ?>
        </div>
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

  <div class="idle-box" id="idle-box" role="alertdialog" aria-labelledby="idle-title" hidden>
    <h2 id="idle-title">Are you still there?</h2>
    <p>You will be logged out in <b id="idle-left">10</b> seconds because of inactivity.</p>
    <button type="button" class="btn" id="idle-stay">Stay logged in</button>
  </div>

  <script src="js/common.js"></script>
  <script src="js/profile.js"></script>
  <script src="js/idle.js"></script>
</body>
</html>