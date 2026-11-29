<?php
// "Stay logged in" button on the idle warning. web.php already refreshed the idle timer.
declare(strict_types=1);
require __DIR__ . '/inc/web.php';
require_post();
header('Content-Type: application/json; charset=utf-8');
if (!logged_in() || !csrf_ok()) { http_response_code(403); echo '{}'; exit; }
echo '{"ok":true}';
