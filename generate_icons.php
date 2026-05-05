<?php
// Run this locally to generate simple icons
$sizes = [72, 96, 128, 144, 152, 192, 384, 512];

foreach ($sizes as $size) {
    $img = imagecreatetruecolor($size, $size);
    $bg = imagecolorallocate($img, 10, 75, 51); // #0a4b33
    $text = imagecolorallocate($img, 255, 255, 255);
    
    imagefill($img, 0, 0, $bg);
    $text_to_draw = 'T';
    $font_size = $size * 0.5;
    imagettftext($img, $font_size, 0, $size/3, $size/1.5, $text, null, $text_to_draw);
    
    imagepng($img, "assets/images/icon-{$size}x{$size}.png");
    imagedestroy($img);
}
echo "Icons generated successfully!";
?>
