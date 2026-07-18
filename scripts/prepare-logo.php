<?php

$srcPath = __DIR__.'/../storage/app/public/image/logo/logo.png';
$src = imagecreatefrompng($srcPath);

if (! $src) {
    fwrite(STDERR, "Failed to read {$srcPath}\n");
    exit(1);
}

$w = imagesx($src);
$h = imagesy($src);

$out = imagecreatetruecolor($w, $h);
imagealphablending($out, false);
imagesavealpha($out, true);
$transparent = imagecolorallocatealpha($out, 0, 0, 0, 127);
imagefilledrectangle($out, 0, 0, $w, $h, $transparent);

for ($y = 0; $y < $h; $y++) {
    for ($x = 0; $x < $w; $x++) {
        $rgb = imagecolorat($src, $x, $y);
        $r = ($rgb >> 16) & 0xFF;
        $g = ($rgb >> 8) & 0xFF;
        $b = $rgb & 0xFF;
        // GD truecolor alpha is 0–127 in high bits
        $a = ($rgb & 0x7F000000) >> 24;

        // Treat near-black as transparent (logo plate background)
        if ($r <= 40 && $g <= 40 && $b <= 40) {
            imagesetpixel($out, $x, $y, $transparent);

            continue;
        }

        $col = imagecolorallocatealpha($out, $r, $g, $b, $a);
        imagesetpixel($out, $x, $y, $col);
    }
}

$dir = __DIR__.'/../public/images/logo';
if (! is_dir($dir)) {
    mkdir($dir, 0777, true);
}

imagepng($out, $dir.'/logo.png');
imagepng($out, __DIR__.'/../public/favicon.png');

foreach ([16 => 'favicon-16x16.png', 32 => 'favicon-32x32.png', 180 => 'apple-touch-icon.png'] as $size => $name) {
    $canvas = imagecreatetruecolor($size, $size);
    imagealphablending($canvas, false);
    imagesavealpha($canvas, true);
    $t = imagecolorallocatealpha($canvas, 0, 0, 0, 127);
    imagefilledrectangle($canvas, 0, 0, $size, $size, $t);
    imagealphablending($canvas, true);
    imagecopyresampled($canvas, $out, 0, 0, 0, 0, $size, $size, $w, $h);
    imagepng($canvas, __DIR__.'/../public/'.$name);
    imagedestroy($canvas);
}

copy(__DIR__.'/../public/favicon-32x32.png', __DIR__.'/../public/favicon.ico');
copy($dir.'/logo.png', __DIR__.'/../storage/app/public/image/logo/logo-transparent.png');

imagedestroy($src);
imagedestroy($out);

echo "OK transparent logo {$w}x{$h}\n";
