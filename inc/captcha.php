<?php
session_start();
$string = md5(rand(0,99));
$new_string = substr($string, 17, 6);
$_SESSION['magic']=$new_string;
//imagecreate(width, height) of background
$im = imagecreate(90, 25);
$white = imagecolorallocate($im, 255, 255, 255);
$black = imagecolorallocate($im, 0, 0, 0);
imagefill($im, 0, 0, $black);
//imagestring("","", margin-left, margin-top, $string, $string_color)
imagestring($im, 5, 20, 5, $new_string, $white);
header("Content-Type: image/png");
imagepng($im);
imagedestroy($im);
?>