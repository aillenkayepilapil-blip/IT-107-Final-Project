<?php
declare(strict_types=1);
require __DIR__ . '/php/inc/layout.php';
require_login();
$u = current_user();
if (!$u) { end_session(); go('login'); }
page_start('My Account', 'account');
$name = trim($u['first_name'] . ' ' . ($u['middle_name'] ?? '') . ' ' . $u['family_name'] . ' ' . ($u['name_ext'] ?? ''));
$rows = [
  'ID Number' => $u['id_number'], 'Name' => $name, 'Birthdate' => $u['birthdate'],
  'Address' => "{$u['street']}, {$u['barangay']}, {$u['city']}, {$u['province']}, {$u['country']} {$u['zip']}",
  'Email' => $u['email'], 'Username' => $u['username'],
  'School / University' => $u['school'], 'Year Level' => $u['year_level'], 'Student ID Valid Until' => $u['valid_until'],
  'Mobile Number' => decrypt_field($u['mobile_enc']),            // decrypted only to show it to its owner
];
?>
<div class="card">
  <h1>Welcome, <?= e($u['first_name']) ?>!</h1>
  <p class="hint">You are logged in as <b><?= e($u['username']) ?></b> (<?= e($u['role']) ?>).</p>
  <div class="scroll"><table class="tbl">
    <?php foreach ($rows as $k => $v): ?><tr><th scope="row"><?= e($k) ?></th><td><?= e($v) ?></td></tr><?php endforeach; ?>
  </table></div>
  <?php if ($u['role'] === 'admin'): ?><p class="links"><a href="dashboard">Open the security dashboard</a></p><?php endif; ?>
</div>
<?php page_end(); ?>
