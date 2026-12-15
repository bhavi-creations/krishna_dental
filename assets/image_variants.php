<?php

function clinicBlogThumbnailPath(string $imagePath): string
{
    return dirname($imagePath) . '/640x400/' . basename($imagePath) . '.webp';
}

function clinicCreateWebpVariant(string $source, string $target, int $maxWidth, ?int $maxHeight): bool
{
    if (!function_exists('imagewebp') || !is_file($source)) {
        return false;
    }

    $size = @getimagesize($source);
    if (!$size || $size[0] * $size[1] > 24000000) {
        return false;
    }

    $scale = min(1, $maxWidth / $size[0], $maxHeight === null ? 1 : $maxHeight / $size[1]);
    $width = max(1, (int) round($size[0] * $scale));
    $height = max(1, (int) round($size[1] * $scale));
    if (is_file($target) && filemtime($target) >= filemtime($source)) {
        $existing = @getimagesize($target);
        if ($existing && $existing[0] === $width && $existing[1] === $height && $existing[2] === IMAGETYPE_WEBP) {
            return true;
        }
    }

    $directory = dirname($target);
    if (!is_dir($directory) && !@mkdir($directory, 0755, true) && !is_dir($directory)) {
        return false;
    }

    $temporary = @tempnam($directory, 'webp-');
    if ($temporary === false) {
        return false;
    }

    try {
        if ($scale === 1 && $size[2] === IMAGETYPE_WEBP) {
            if (!@copy($source, $temporary)) {
                return false;
            }
        } else {
            $image = match ($size[2]) {
                IMAGETYPE_JPEG => @imagecreatefromjpeg($source),
                IMAGETYPE_PNG => @imagecreatefrompng($source),
                IMAGETYPE_WEBP => @imagecreatefromwebp($source),
                default => false,
            };
            if (!$image) {
                return false;
            }

            $canvas = imagecreatetruecolor($width, $height);
            imagealphablending($canvas, false);
            imagesavealpha($canvas, true);
            imagecopyresampled($canvas, $image, 0, 0, 0, 0, $width, $height, $size[0], $size[1]);
            if (!@imagewebp($canvas, $temporary, 80)) {
                return false;
            }
        }

        $encoded = @getimagesize($temporary);
        if (!$encoded || $encoded[0] !== $width || $encoded[1] !== $height || $encoded[2] !== IMAGETYPE_WEBP) {
            return false;
        }

        @chmod($temporary, 0644);
        return @rename($temporary, $target);
    } finally {
        if (is_file($temporary)) {
            @unlink($temporary);
        }
    }
}
