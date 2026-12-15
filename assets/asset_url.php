<?php

function clinicAssetUrl(string $relativePath): string
{
    $file = dirname(__DIR__) . '/' . $relativePath;
    $version = is_file($file) ? filemtime($file) : false;
    $url = $version === false ? $relativePath : $relativePath . '?v=' . $version;

    return htmlspecialchars($url, ENT_QUOTES, 'UTF-8');
}
