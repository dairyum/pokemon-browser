<?php
session_start();
$captcha_code = '';
$captcha_image_height = 45;
$captcha_image_width = 180;
$total_characters_on_image = 6;

$possible_captcha_letters = '23456789bcdfghjkmnpqrstvwxyz';
$captcha_font = dirname(__FILE__) . '/elephant.ttf';

$captcha_code = substr(str_shuffle($possible_captcha_letters), 0, $total_characters_on_image);

$_SESSION['captcha_code'] = $captcha_code;

$captcha_image = imagecreate($captcha_image_width, $captcha_image_height);

$background_color = imagecolorallocate($captcha_image, 255, 255, 255);
$text_color = imagecolorallocate($captcha_image, 0, 0, 0);
$noise_color = imagecolorallocate($captcha_image, 100, 120, 180);

for ($i = 0; $i < ($captcha_image_width * $captcha_image_height) / 3; $i++) {
  imagefilledellipse($captcha_image, mt_rand(0, $captcha_image_width), mt_rand(0, $captcha_image_height), 1, 1, $noise_color);
}

for ($i = 0; $i < ($captcha_image_width * $captcha_image_height) / 150; $i++) {
  imageline($captcha_image, mt_rand(0, $captcha_image_width), mt_rand(0, $captcha_image_height), mt_rand(0, $captcha_image_width), mt_rand(0, $captcha_image_height), $noise_color);
}

$font_size = $captcha_image_height * 0.65;
$captcha_text_box = imagettfbbox($font_size, 0, $captcha_font, $captcha_code);
$x = ($captcha_image_width - $captcha_text_box[4]) / 2;
$y = ($captcha_image_height - $captcha_text_box[5]) / 2;
imagettftext($captcha_image, $font_size, 0, $x, $y, $text_color, $captcha_font, $captcha_code);

header('Content-Type: image/jpeg');
imagejpeg($captcha_image);
imagedestroy($captcha_image);
?>