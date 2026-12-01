<?php
// Server-side validation. These rules are the SAME as js/common.js, but the server never trusts the browser.
declare(strict_types=1);

const YEARS = ['1st Year', '2nd Year', '3rd Year', '4th Year', '5th Year'];
const SCHOOLS = ['CSUCC', 'FSUU', 'CITCI', 'CSU'];

function name_error(string $v, string $label, bool $optional = false, bool $roman = false): string
{
  if ($v === '') return $optional ? '' : "$label is required.";
  if ($roman && preg_match('/^[IVX]+$/D', $v)) return '';
  if ($v !== trim($v)) return 'Spaces at the start or end are not allowed.';
  if (preg_match('/\s{2,}/', $v)) return 'Double space is not allowed.';
  if (preg_match('/\d/', $v)) return "Numbers are not allowed in $label.";
  if (preg_match('/[^A-Za-z ]/', $v)) return "Special characters are not allowed in $label.";
  if (strlen($v) < 2) return "$label must be at least 2 characters.";
  if (strlen($v) > SEED['nameMax']) return "$label must not exceed " . SEED['nameMax'] . ' characters.';
  if (preg_match('/(.)\1\1/i', $v)) return 'Three consecutive identical letters are not allowed.';
  if ($v === strtoupper($v)) return 'Do not use all capital letters.';
  $words = explode(' ', $v);
  foreach ($words as $w) if (preg_match('/^[a-z]/', $w)) return 'First letter of your name must be capital.';
  foreach ($words as $w) if ($w !== ucfirst(strtolower($w))) return 'Only the first letter of each word may be capital.';
  return '';
}

function text_error(string $v, string $label, int $min, int $max, bool $digits, bool $title): string
{
  if ($v === '') return "$label is required.";
  if ($v !== trim($v)) return 'Spaces at the start or end are not allowed.';
  if (preg_match('/\s{2,}/', $v)) return 'Double space is not allowed.';
  if (!preg_match($digits ? '/^[A-Za-z0-9 ]+$/D' : '/^[A-Za-z ]+$/D', $v))
    return "$label may contain " . ($digits ? 'letters, numbers and spaces' : 'letters and spaces') . ' only.';
  if (strlen($v) < $min) return "$label must be at least $min characters.";
  if (strlen($v) > $max) return "$label must not exceed $max characters.";
  if ($title) foreach (explode(' ', $v) as $w) if ($w !== ucfirst(strtolower($w))) return "$label must be in Title Case.";
  return '';
}

function username_error(string $v): string
{
  if ($v === '') return 'Username is required.';
  if (!preg_match('/^[A-Za-z][A-Za-z0-9]*$/D', $v)) return 'Username must start with a letter and use letters and digits only.';
  if (strlen($v) < SEED['usernameMin']) return 'Username must be at least ' . SEED['usernameMin'] . ' characters.';
  if (strlen($v) > SEED['usernameMax']) return 'Username must not exceed ' . SEED['usernameMax'] . ' characters.';
  return '';
}

// Weak: shorter than the minimum, or fewer than 3 kinds of characters. Strong: all 4 kinds and min + 4 length.
function strength(string $p): string
{
  $kinds = (int) preg_match('/[a-z]/', $p) + (int) preg_match('/[A-Z]/', $p) + (int) preg_match('/\d/', $p) + (int) preg_match('/[^A-Za-z0-9]/', $p);
  if (strlen($p) < SEED['passwordMin'] || $kinds < 3) return 'Weak';
  return ($kinds === 4 && strlen($p) >= SEED['passwordMin'] + 4) ? 'Strong' : 'Medium';
}

function password_error(string $v): string
{
  if ($v === '') return 'Password is required.';
  if (strlen($v) < SEED['passwordMin']) return 'Password must be at least ' . SEED['passwordMin'] . ' characters.';
  if (strlen($v) > 64) return 'Password must not exceed 64 characters.';
  if (strength($v) === 'Weak') return 'Password is too weak. Mix upper and lower case letters, numbers and symbols.';
  return '';
}

// Age from the server's own clock. -2 = not a real date, -1 = in the future.
function age_of(string $v): int
{
  $b = DateTime::createFromFormat('!Y-m-d', $v);
  if (!$b || $b->format('Y-m-d') !== $v) return -2;
  $t = new DateTime('today');
  if ($b > $t) return -1;
  return $b->diff($t)->y;
}

function valid_date(string $v): bool
{
  $d = DateTime::createFromFormat('!Y-m-d', $v);
  return $d && $d->format('Y-m-d') === $v;
}

// Returns [field id => message] for every broken rule. Empty array = everything valid.
function validate_registration(array $p): array
{
  $g = fn(string $k): string => (string) ($p[$k] ?? '');
  $e = [];

  $id = $g('idnum');
  $e['idnum'] = $id === '' ? 'ID Number is required.' : (preg_match('/^\d{4}-\d{4}$/D', $id) ? '' : 'ID Number must follow the format xxxx-xxxx.');
  $e['first']  = name_error($g('first'), 'First Name');
  $e['middle'] = name_error($g('middle'), 'Middle Name', true);
  $e['family'] = name_error($g('family'), 'Family Name');
  $e['ext'] = in_array($g('ext'), ['', 'Jr.', 'Sr.', 'Other'], true) ? '' : 'Please select a valid name extension.';
  $e['extother'] = $g('ext') === 'Other' ? name_error($g('extother'), 'Name Extension', false, true) : '';

  $b = $g('birth');
  if ($b === '') $e['birth'] = 'Birthdate is required.';
  else {
    $a = age_of($b);
    $e['birth'] = $a === -2 ? 'Please enter a valid birthdate.' : ($a === -1 ? 'Birthdate cannot be in the future.' : ($a < 18 ? 'You must be at least 18 years old to register.' : ''));
  }

  $e['street']   = text_error($g('street'), 'Purok / Street', 3, 50, true, false);
  $e['barangay'] = text_error($g('barangay'), 'Barangay', 2, 50, false, true);
  $e['city']     = text_error($g('city'), 'Municipality / City', 2, 50, false, true);
  $e['province'] = text_error($g('province'), 'Province', 2, 50, false, true);
  $e['country']  = text_error($g('country'), 'Country', 2, 50, false, true);
  $z = $g('zip');
  $e['zip'] = $z === '' ? 'ZIP Code is required.' : (preg_match('/^\d{4}$/D', $z) ? '' : 'ZIP Code must be exactly 4 digits.');

  // Student membership (system) fields
   $e['school'] = in_array($g('school'), SCHOOLS, true) ? '' : 'Please select a valid school / university.';   // dropdown whitelist $e['school'] = text_error($g('school'), 'School / University', 2, 50, false, false);
  $e['year']   = in_array($g('year'), YEARS, true) ? '' : 'Please select a valid year level.';      // dropdown whitelist
  $e['mobile'] = preg_match('/^09\d{9}$/D', $g('mobile')) ? '' : 'Mobile number must be 11 digits and start with 09.';
  $v = $g('validuntil');
  if ($v === '') $e['validuntil'] = 'Student ID validity date is required.';
  elseif (!valid_date($v)) $e['validuntil'] = 'Please enter a valid date.';
  else $e['validuntil'] = $v < date('Y-m-d') ? 'Student ID must still be valid today.' : '';

  $m = $g('email');
  $e['email'] = ($m === '' ) ? 'Email is required.' : ((strlen($m) > 100 || !preg_match('/^[^\s@]+@[^\s@]+\.[^\s@]+$/D', $m) || !filter_var($m, FILTER_VALIDATE_EMAIL)) ? 'Please enter a valid email address.' : '');

  $e['username'] = username_error($g('username'));
  $e['password'] = password_error($g('password'));
  $e['confirm']  = $g('confirm') === $g('password') ? '' : 'Passwords do not match.';
  foreach ([1, 2, 3] as $i) $e["qa$i"] = text_error($g("qa$i"), 'Answer', 2, 50, false, false);
  $e['consent'] = isset($p['consent']) ? '' : 'You must agree to the Privacy Notice to register.';

  return array_filter($e, fn($m) => $m !== '');
}
