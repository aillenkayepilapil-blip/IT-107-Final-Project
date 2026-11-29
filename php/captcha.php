<?php
// Image CAPTCHA (PHP GD). The answer is kept only in the session. Opening this file in the address bar -> Page Not Found.
declare(strict_types=1);
require __DIR__ . '/inc/web.php';
if (($_SERVER['HTTP_SEC_FETCH_DEST'] ?? 'image') !== 'image') not_found();

$chars = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789';        // no 0/O/1/I to avoid confusion
$code = '';
for ($i = 0; $i < 5; $i++) $code .= $chars[random_int(0, strlen($chars) - 1)];
$_SESSION['captcha'] = $code;

$small = imagecreatetruecolor(85, 28);
imagefilledrectangle($small, 0, 0, 85, 28, imagecolorallocate($small, 236, 232, 214));
for ($i = 0; $i < 5; $i++) {
  $col = imagecolorallocate($small, random_int(0, 110), random_int(0, 80), random_int(0, 110));
  imagestring($small, 5, 6 + $i * 15 + random_int(-1, 2), random_int(3, 9), $code[$i], $col);
}
$img = imagecreatetruecolor(170, 56);
imagecopyresampled($img, $small, 0, 0, 0, 0, 170, 56, 85, 28);        // bigger letters
for ($i = 0; $i < 7; $i++) {                                          // noise lines
  imageline($img, random_int(0, 170), random_int(0, 56), random_int(0, 170), random_int(0, 56),
            imagecolorallocate($img, random_int(60, 190), random_int(60, 190), random_int(60, 190)));
}
for ($i = 0; $i < 120; $i++) {                                        // noise dots
  imagesetpixel($img, random_int(0, 169), random_int(0, 55), imagecolorallocate($img, random_int(0, 200), random_int(0, 200), random_int(0, 200)));
}
header('Content-Type: image/png');
imagepng($img);
