<?php

session_start();

if (!extension_loaded('gd')) {
    die("GD extension is NOT enabled");
}

$width = 150;
$height = 50;

$image = imagecreatetruecolor($width, $height);

$white = imagecolorallocate($image, 255, 255, 255);
$black = imagecolorallocate($image, 0, 0, 0);
$gray  = imagecolorallocate($image, 200, 200, 200);

imagefill($image, 0, 0, $white);

// Generate CAPTCHA text
$characters = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789';
$captcha = '';

for ($i = 0; $i < 6; $i++) {
    $captcha .= $characters[random_int(0, strlen($characters) - 1)];
}

$_SESSION['captcha'] = $captcha;

// Add noise
for ($i = 0; $i < 5; $i++) {
    imageline(
        $image,
        rand(0, $width),
        rand(0, $height),
        rand(0, $width),
        rand(0, $height),
        $gray
    );
}

// Add CAPTCHA text
imagestring(
    $image,
    5,
    35,
    17,
    $captcha,
    $black
);

header('Content-Type: image/png');

imagepng($image);

imagedestroy($image);