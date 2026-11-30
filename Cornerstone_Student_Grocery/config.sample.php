<?php
// FAKE values. Copy this file to  C:\xampp\Cornerstone_Student_Grocery_private\config.php  (OUTSIDE htdocs, best)
// or  C:\xampp\htdocs\Cornerstone_Student_Grocery_private\config.php  and fill in your real values.
// config.php is listed in .gitignore. NEVER commit real passwords or keys.
return [
  'db_host' => 'localhost', 
  'db_name' => 'cornerstone_it107',
  'db_user' => 'cornerstone_app', 
  'db_pass' => 'CHANGE_ME_DB_PASSWORD',
  'enc_key' => 'CHANGE_ME_BASE64_32_BYTES',      // C:\xampp\php\php.exe -r "echo base64_encode(random_bytes(32));"
  'error_log' => __DIR__ . '/php-errors.log',
  'base_url' => 'http://localhost/Cornerstone%20Student%20Membership/Cornerstone_Student_Grocery',

  // 'log' = write emails into mail-outbox.log (for testing). 'smtp' = send real emails (needed for the demo).
  'mail_mode' => 'log',
  'mail_log'  => __DIR__ . '/mail-outbox.log',
  'smtp_host' => 'smtp.gmail.com', 'smtp_port' => 587,
  'smtp_user' => 'you@gmail.com',  'smtp_pass' => 'CHANGE_ME_APP_PASSWORD',   // Gmail App Password
  'smtp_from' => 'you@gmail.com',
];
