<?php

// php make-icon.php <source.png> <target.ico>
// Wraps a 256x256 PNG in an .ico file (Windows Vista+ reads PNG-in-ICO) for MobiPOS.exe.

[$script, $source, $target] = $argv + [null, null, null];
if (! $source || ! $target) {
    fwrite(STDERR, "Usage: php make-icon.php <source.png> <target.ico>\n");
    exit(1);
}

$image = imagecreatefromstring(file_get_contents($source));
$icon = imagecreatetruecolor(256, 256);
imagealphablending($icon, false);
imagesavealpha($icon, true);
imagefill($icon, 0, 0, imagecolorallocatealpha($icon, 0, 0, 0, 127));
imagecopyresampled($icon, $image, 0, 0, 0, 0, 256, 256, imagesx($image), imagesy($image));

ob_start();
imagepng($icon);
$png = ob_get_clean();

// ICONDIR (1 image) + ICONDIRENTRY (0 = 256 px) + PNG data
$ico = pack('vvv', 0, 1, 1)
     . pack('CCCCvvVV', 0, 0, 0, 0, 1, 32, strlen($png), 6 + 16)
     . $png;

file_put_contents($target, $ico);
