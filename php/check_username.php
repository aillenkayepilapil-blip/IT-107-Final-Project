<?php
// Live "is this username taken?" check while typing (handout 4.9). JSON only, POST only.
declare(strict_types=1);
require __DIR__ . '/inc/web.php';
require_post();
header('Content-Type: application/json; charset=utf-8');
if (!csrf_ok()) { http_response_code(403); echo '{}'; exit; }
$u = (string) ($_POST['u'] ?? '');
if (username_error($u) !== '') { echo json_encode(['taken' => false, 'valid' => false]); exit; }
echo json_encode(['taken' => user_by_username($u) !== null, 'valid' => true]);
