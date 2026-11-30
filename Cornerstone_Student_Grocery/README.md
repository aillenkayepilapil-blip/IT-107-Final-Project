# Cornerstone Student Membership (IT 107) - setup

Folders (inside C:\xampp\htdocs):
  Cornerstone_Student_Grocery\            the website
  Cornerstone_Student_Grocery_private\    secrets (config.php). Best place: C:\xampp\Cornerstone_Student_Grocery_private (outside htdocs).
                                 The code looks there first, then in htdocs\Cornerstone_Student_Grocery_private.

1. DATABASE  - phpMyAdmin > SQL tab: paste sql/schema.sql and run. Then run the CREATE USER / GRANT lines at the
               bottom (uncommented, with YOUR password). The app account has no UPDATE/DELETE on activity_log.
2. CONFIG    - copy config.sample.php to ...\Cornerstone_Student_Grocery_private\config.php and fill in:
               db_pass, enc_key (C:\xampp\php\php.exe -r "echo base64_encode(random_bytes(32));"), smtp_user/pass/from.
               mail_mode 'log' writes emails to mail-outbox.log (testing). Use 'smtp' for the demo.
3. PHPMAILER - NOT included in XAMPP. Download https://github.com/PHPMailer/PHPMailer (Code > Download ZIP) and copy
               src/Exception.php, src/PHPMailer.php, src/SMTP.php into php/lib/PHPMailer/src/
               Gmail: turn on 2-Step Verification, create an "App Password", use it as smtp_pass (no spaces).
4. LOGO      - put your logo at images/logo.webp
5. XAMPP     - Apache + MySQL running. In C:\xampp\php\php.ini make sure extension=gd, extension=mbstring, extension=openssl
               and extension=pdo_mysql are enabled (they are by default). mod_rewrite must be on (default).
6. TEST DATA - C:\xampp\php\php.exe scripts\seed_test_data.php   (1 admin + 5 users, asks for password; nothing secret in code)
7. OPEN      - http://localhost/Cornerstone_Student_Grocery/
8. MONITOR   - C:\xampp\php\php.exe scripts\monitor.php   (run it, then look at the dashboard "Flags" table)

Notes
- Pages use clean URLs (/login, /php/login). Typing any ".php" address gives "Page Not Found" (.htaccess).
- Seed (D1=1, D2=8): username 7-19, password min 8, name max 28, Forgot link after 3 fails, locks 16/32/64 s,
  OTP 5 min, idle 6 min, IP block 16 fails / 10 min, questions Q1, Q4, Q6.
- Never commit config.php. .gitignore already excludes it.

Suggested Git commits (one per step): project structure + .gitignore; schema.sql; core/config; register page+JS;
register endpoint; CAPTCHA; login endpoint + lockout; OTP; forgot password; change password + history; idle timeout;
IP blocking; activity log; alert emails; dashboard; monitor script; seed script; privacy notice; fixes after testing.
