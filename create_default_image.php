<?php
// create_default_image.php - Run this file once to create default product image
$default_image_path = 'assets/default-product.png';

// Create assets directory if not exists
if (!file_exists('assets')) {
    mkdir('assets', 0777, true);
}

// Create a simple colored image with text
$width = 300;
$height = 200;
$image = imagecreate($width, $height);

// Colors
$green = imagecolorallocate($image, 31, 109, 57); // #1f6d39
$white = imagecolorallocate($image, 255, 255, 255);
$light_green = imagecolorallocate($image, 232, 245, 232); // #e8f5e8

// Fill background
imagefilledrectangle($image, 0, 0, $width, $height, $light_green);

// Draw border
imagerectangle($image, 0, 0, $width-1, $height-1, $green);

// Add icon (simple drawing)
imagefilledrectangle($image, 120, 50, 180, 100, $green);
imagefilledrectangle($image, 140, 100, 160, 150, $green);

// Add text
$text = "No Image";
$font_size = 5;
$text_width = imagefontwidth($font_size) * strlen($text);
$text_x = ($width - $text_width) / 2;
$text_y = 160;
imagestring($image, $font_size, $text_x, $text_y, $text, $green);

// Save image
imagepng($image, $default_image_path);
imagedestroy($image);

echo "✅ Default product image created at: " . $default_image_path;
echo "<br><br>";
echo '<img src="assets/default-product.png" style="border:2px solid green; border-radius:10px;">';
?>