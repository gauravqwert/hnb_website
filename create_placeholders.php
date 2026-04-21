<?php
// Create assets/images folder if not exists
if (!file_exists('assets/images')) {
    mkdir('assets/images', 0777, true);
}

// Function to create a simple placeholder image
function createPlaceholder($filename, $text, $bgColor, $textColor) {
    $width = 500;
    $height = 400;
    $image = imagecreatetruecolor($width, $height);
    
    // Convert hex to RGB
    list($r, $g, $b) = sscanf($bgColor, "#%02x%02x%02x");
    $bg = imagecolorallocate($image, $r, $g, $b);
    imagefill($image, 0, 0, $bg);
    
    list($tr, $tg, $tb) = sscanf($textColor, "#%02x%02x%02x");
    $textColorAlloc = imagecolorallocate($image, $tr, $tg, $tb);
    
    // Add text
    $fontSize = 5;
    $textWidth = imagefontwidth($fontSize) * strlen($text);
    $textHeight = imagefontheight($fontSize);
    $x = ($width - $textWidth) / 2;
    $y = ($height - $textHeight) / 2;
    imagestring($image, $fontSize, $x, $y, $text, $textColorAlloc);
    
    imagejpeg($image, $filename);
    imagedestroy($image);
}

// Create placeholder images
createPlaceholder('assets/images/hero-illustration.png', 'Complete Development', '#FF6B35', '#FFFFFF');
createPlaceholder('assets/images/about-image.png', 'H&B Education', '#2D6A4F', '#FFFFFF');

echo "All placeholder images created successfully!";
?>