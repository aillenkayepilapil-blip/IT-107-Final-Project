<?php
// The layout every page shares: system name ABOVE the header, header links by log-in state, footer.
declare(strict_types=1);
require_once __DIR__ . '/web.php';

function nav_links(string $page): string
{
  $home = '<a href="index">Home</a>';
  if (logged_in()) {
    return $home . '<form class="logout-form" method="post" action="php/logout">' . csrf_field() . '<button type="submit" class="linkbtn">Log-out</button></form>';
  }
  if ($page === 'login') return $home . '<a href="register">Register</a>';
  if ($page === 'register') return $home . '<a href="login">Log-in</a>';
  return $home . '<a href="register">Register</a><a href="login">Log-in</a>';
}

function page_start(string $title, string $page, string $mainClass = ''): void
{
  $flash = flash_take();
  $idle = logged_in() ? SEED['idleMinutes'] : 0;
  echo '<!DOCTYPE html><html lang="en"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1">'
     . '<meta name="csrf" content="' . e(csrf_token()) . '"><title>' . e($title) . ' - ' . e(SYSTEM_NAME) . '</title>'
     . '<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">'
     . '<link rel="stylesheet" href="css/style.css"></head>'
     . '<body data-flash="' . e(json_encode($flash, JSON_INVALID_UTF8_SUBSTITUTE)) . '" data-idle="' . $idle . '">'
     . '<div class="system-name">' . e(SYSTEM_NAME) . '</div>'
     . '<header class="site-header"><a class="brand" href="index"><img src="images/logo.webp" alt="Cornerstone Logo" class="brand-logo">Cornerstone</a>'
     . '<nav aria-label="Main">' . nav_links($page) . '</nav></header>'
     . '<main' . ($mainClass ? ' class="' . e($mainClass) . '"' : '') . '>';
}

function page_end(array $scripts = []): void
{
  echo '</main><footer class="site-footer">© 2026 Aillen Kaye D. Pilapil. All rights reserved.</footer>';
  if (logged_in()) {
    echo '<div class="idle-box" id="idle-box" role="alertdialog" aria-labelledby="idle-title" hidden>'
       . '<h2 id="idle-title">Are you still there?</h2><p>You will be logged out in <b id="idle-left">60</b> seconds because of inactivity.</p>'
       . '<button type="button" class="btn" id="idle-stay">Stay logged in</button></div>';
  }
  echo '<script src="js/common.js"></script>';
  foreach ($scripts as $s) echo '<script src="js/' . e($s) . '.js"></script>';
  if (logged_in()) echo '<script src="js/idle.js"></script>';
  echo '</body></html>';
}

function captcha_block(): string
{
  return '<div class="field"><label for="captcha">Type the characters shown<span class="req">*</span></label>'
       . '<div class="captcha"><img id="captcha-img" class="captcha-img" src="php/captcha" width="170" height="56" alt="CAPTCHA image">'
       . '<button type="button" class="btn ghost" id="captcha-refresh">Refresh</button></div>'
       . '<input id="captcha" name="captcha" autocomplete="off"></div>';
}
