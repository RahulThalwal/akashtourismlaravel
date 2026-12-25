<?php

/*
 * Makes the WebP photos the site serves from the originals in design/photos/.
 *
 *   php scripts/make-photos.php            resize originals wider than 2560px, then write the WebP files
 *   php scripts/make-photos.php jaisalmer  only this photo
 *
 * Reads config/photos.php: a photo's optional 'crop' => [left, top, right, bottom], as fractions
 * of the original, is cut first (for example to remove sky). Writes
 * public/images/photos/{key}-{width}.webp at 480, 800, 1200, 1600 and 2000px (never wider than
 * the cropped photo, which is added as the last size), and prints the width, height and widths
 * to copy into config/photos.php. Needs PHP's GD extension with WebP support.
 */

$root = dirname(__DIR__);
$photos = require $root.'/config/photos.php';
$only = $argv[1] ?? null;
$out = $root.'/public/images/photos';

foreach ($photos as $key => $photo) {
    if ($only && $only !== $key) {
        continue;
    }

    $source = $root.'/design/photos/'.$key.'.jpg';
    if (! is_file($source)) {
        fwrite(STDERR, "Missing $source\n");
        continue;
    }

    $image = imagecreatefromjpeg($source);

    // Originals are kept at most 2560px wide, so the repository stays small.
    if (imagesx($image) > 2560) {
        $image = imagescale($image, 2560, (int) round(imagesy($image) * 2560 / imagesx($image)), IMG_BICUBIC);
        imagejpeg($image, $source, 85);
    }

    if (isset($photo['crop'])) {
        [$left, $top, $right, $bottom] = $photo['crop'];
        $w = imagesx($image);
        $h = imagesy($image);
        $image = imagecrop($image, [
            'x' => (int) round($left * $w),
            'y' => (int) round($top * $h),
            'width' => (int) round(($right - $left) * $w),
            'height' => (int) round(($bottom - $top) * $h),
        ]);
    }

    $width = imagesx($image);
    $height = imagesy($image);
    $widths = array_values(array_filter([480, 800, 1200, 1600, 2000], fn ($size) => $size < $width));
    $widths[] = min($width, 2000);
    $widths = array_values(array_unique($widths));

    foreach (glob("$out/$key-*.webp") as $old) {
        unlink($old);
    }

    foreach ($widths as $size) {
        $resized = $size === $width ? $image : imagescale($image, $size, (int) round($height * $size / $width), IMG_BICUBIC);
        imagewebp($resized, "$out/$key-$size.webp", 80);
    }

    $last = end($widths);
    printf("%-12s width %d, height %d, widths [%s]\n", $key, $last, (int) round($height * $last / $width), implode(', ', $widths));
}
