<?php
// Creates 1 admin + 5 test users (all active) so you have test accounts and test records for the SQL dump.
// Run:  C:\xampp\php\php.exe scripts\seed_test_data.php
// Passwords and answers are typed here, so NO password is ever written in the code or in Git.
declare(strict_types=1);
if (PHP_SAPI !== 'cli') { http_response_code(404); echo 'Page Not Found'; exit; }
require __DIR__ . '/../php/inc/core.php';
require __DIR__ . '/../php/inc/validate.php';

function ask(string $label): string { echo $label . ': '; return trim((string) fgets(STDIN)); }

echo "Use a Gmail address you can open on demo day. Each account gets its own +alias (all arrive in the same inbox).\n";
$gmail = ask('Your Gmail address (e.g. juan@gmail.com)');
if (!filter_var($gmail, FILTER_VALIDATE_EMAIL) || !str_contains($gmail, '@')) exit("That is not a valid email.\n");
[$local, $domain] = explode('@', $gmail, 2);
do { $pw = ask('Password for ALL test accounts (' . SEED['passwordMin'] . '+ chars, mixed)'); $m = password_error($pw); if ($m) echo "  $m\n"; } while ($m);
do { $ans = ask('Answer used for ALL security questions (letters and spaces, 2-50)'); $m = text_error($ans, 'Answer', 2, 50, false, false); if ($m) echo "  $m\n"; } while ($m);

$people = [
  // id, first, family, username, role
  ['0000-0001', 'Admin',  'Cornerstone', 'cornerstoneadmin', 'admin'],
  ['2026-0001', 'Maria',  'Santos',      'testuser1', 'user'],
  ['2026-0002', 'Juan',   'Reyes',       'testuser2', 'user'],
  ['2026-0003', 'Ana',    'Cruz',        'testuser3', 'user'],
  ['2026-0004', 'Pedro',  'Gomez',       'testuser4', 'user'],
  ['2026-0005', 'Liza',   'Ramos',       'testuser5', 'user'],
];
$hash = hash_secret($pw);
foreach ($people as [$id, $first, $family, $user, $role]) {
  if (q('SELECT 1 FROM users WHERE id_number = ? OR username = ?', [$id, $user])->fetch()) { echo "Skipped $user (already exists)\n"; continue; }
  q('INSERT INTO users (id_number, first_name, middle_name, family_name, name_ext, birthdate, street, barangay, city, province, country, zip,
                        email, username, password_hash, mobile_enc, school, year_level, valid_until, role, status, consented_at, created_at)
     VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)', [
    $id, $first, null, $family, null, '2000-01-15', 'Colon Street', 'Poblacion', 'Cebu City', 'Cebu', 'Philippines', '6000',
    strtolower("$local+$user@$domain"), $user, $hash, encrypt_field('09000000000'), 'Sample University', '1st Year',
    date('Y-m-d', strtotime('+3 years')), $role, 'active', now(), now(),
  ]);
  foreach ([1, 2, 3] as $i) q('INSERT INTO security_answers (id_number, slot, question_no, answer_hash) VALUES (?,?,?,?)', [$id, $i, SEED['questions'][$i - 1], hash_secret(strtolower($ans))]);
  q('INSERT INTO password_history (id_number, password_hash, created_at) VALUES (?,?,?)', [$id, $hash, now()]);
  echo "Created $role: $user  <" . strtolower("$local+$user@$domain") . ">\n";
}
echo "Done. Note the password and answer somewhere safe for demo day (not in Git).\n";
