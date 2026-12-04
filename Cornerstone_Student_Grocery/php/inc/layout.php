<?php
declare(strict_types=1);

require_once __DIR__ . '/web.php';

function nav_links(string $page): string
{
    $home = '<a href="index">Home</a>';

    if (logged_in()) {
        return $home .
            '<a href="account">Profile</a>' .
            '<form class="logout-form" method="post" action="php/logout">' .
            csrf_field() .
            '<button type="submit" class="linkbtn">Log-out</button>' .
            '</form>';
    }

    if ($page === 'login') {
        return $home . '<a href="register">Register</a>';
    }

    if ($page === 'register') {
        return $home . '<a href="login">Log-in</a>';
    }

    return $home .
        '<a href="register">Register</a>' .
        '<a href="login">Log-in</a>';
}

function page_start(
    string $title,
    string $page,
    string $mainClass = ''
): void {

    $flash = flash_take();
    $idle = session_is_admin() ? SEED['idleMinutes'] : 0;   // the inactivity timeout is for administrators only

    echo '<!DOCTYPE html><html lang="en"><head>';

    echo '<meta charset="UTF-8">';
    echo '<meta name="viewport" content="width=device-width, initial-scale=1">';
    echo '<meta name="csrf" content="' . e(csrf_token()) . '">';

    echo '<title>' . e($title) . ' - ' .
        e(SYSTEM_NAME) . '</title>';

    echo '<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">';

    echo '<link rel="stylesheet" href="css/style.css">';
    echo '<link rel="stylesheet" href="css/modal.css">';
    echo '<link rel="stylesheet" href="css/public.css">';

    echo '</head>';

    echo '<body data-flash="' .
        e(json_encode($flash, JSON_INVALID_UTF8_SUBSTITUTE)) .
        '" data-idle="' . $idle . '" data-auth="' . (logged_in() ? 'in' : 'out') . '">';

    // TOP SYSTEM NAME
    echo '<div class="system-name">' .
        e(SYSTEM_NAME) .
        '</div>';

    // HEADER
    echo '<header class="site-header">';

    echo '<a class="brand" href="index">';

    // REPLACE THIS PLACEHOLDER WITH YOUR OWN LOGO LATER
    echo '<img src="images/logo.webp" alt="Cornerstone Logo" class="site-logo">';

    echo '<span class="brand-name">Cornerstone</span>';

    echo '</a>';

    echo '<nav aria-label="Main">' .
        nav_links($page) .
        '</nav>';

    echo '</header>';

    // MAIN CONTENT
    echo '<main' .
        ($mainClass ? ' class="' . e($mainClass) . '"' : '') .
        '>';
}

function page_end(array $scripts = [], bool $showFooter = true): void
{
    echo '</main>';

    if ($showFooter) {
        echo '<footer class="site-footer">';
        echo '© 2026 Aillen Kaye D. Pilapil. All rights reserved.';
        echo '</footer>';
    }

    if (session_is_admin()) {
        echo '<div class="idle-box" id="idle-box" role="alertdialog" aria-labelledby="idle-title" hidden>';
        echo '<h2 id="idle-title">Are you still there?</h2>';
        echo '<p>You will be logged out in <b id="idle-left">10</b> seconds because of inactivity.</p>';
        echo '<button type="button" class="btn" id="idle-stay">Stay logged in</button>';
        echo '</div>';
    }

    echo '<script src="js/common.js"></script>';

    foreach ($scripts as $s) {
        echo '<script src="js/' . e($s) . '.js"></script>';
    }

    if (session_is_admin()) {
        echo '<script src="js/idle.js"></script>';
    }

    echo '</body></html>';
}

function captcha_block(): string
{
    return '<div class="field">' .
        '<label for="captcha">Type the characters shown<span class="req">*</span></label>' .
        '<div class="captcha">' .
        '<img id="captcha-img" class="captcha-img" src="php/captcha" width="170" height="56" alt="CAPTCHA image">' .
        '<button type="button" class="btn ghost" id="captcha-refresh">Refresh</button>' .
        '</div>' .
        '<input id="captcha" name="captcha" autocomplete="off" placeholder="Enter the characters shown">' .
        '</div>';
}
// ---- Pop-up helpers ----
function modal_start(string $art_side = 'right'): void
{
    // Home page shown dimmed behind the pop-up
    require_once __DIR__ . '/home_view.php';
    echo '<div class="home-backdrop" aria-hidden="true" inert>';
    home_view(null);
    echo '</div>';
    echo '<div class="modal" id="modal">';
    echo '<div class="modal-box' . ($art_side === 'left' ? ' art-left' : '') . '" role="dialog" aria-modal="true" aria-labelledby="modal-title">';
    echo '<a class="close" href="index" aria-label="Close">×</a>';
    echo '<div class="modal-form">';
}

function modal_switch(string $text, string $label, string $href): void
{
    echo '<p class="switch-row">' . e($text) . ' <a href="' . e($href) . '">' . e($label) . '</a></p>';
}

// $img = a picture for the side panel (path from the site root). Without one, the old tagline panel is shown (OTP page).
function modal_end(?string $img = null, string $alt = ''): void
{
    echo '</div>';
    if ($img !== null) {
        echo '<aside class="modal-art has-photo"><img src="' . e($img) . '" alt="' . e($alt) . '"></aside>';
    } else {
        echo '<aside class="modal-art"><p class="tagline">Best Deals Right <span>around the Corner!</span></p></aside>';
    }
    echo '</div></div>';
}