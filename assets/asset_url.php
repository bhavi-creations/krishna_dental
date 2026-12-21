<?php

require_once __DIR__ . '/image_variants.php';

function clinicAssetVersion(string $relativePath): ?string
{
    $file = dirname(__DIR__) . '/' . $relativePath;
    $info = is_file($file) ? @stat($file) : false;
    return $info ? $info['mtime'] . '-' . $info['ctime'] . '-' . $info['size'] : null;
}

function clinicAssetUrl(string $relativePath): string
{
    $version = clinicAssetVersion($relativePath);
    $url = $version === null ? $relativePath : $relativePath . '?v=' . $version;

    return htmlspecialchars($url, ENT_QUOTES, 'UTF-8');
}

function clinicRefreshPageCache(): void
{
    if (headers_sent() || ($_SERVER['REQUEST_METHOD'] ?? '') !== 'GET') {
        return;
    }

    $host = strtolower($_SERVER['HTTP_HOST'] ?? '');
    $https = !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off';
    $https = $https || ($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https';
    if (!$https || !in_array($host, ['krishnadentacureclinic.com', 'www.krishnadentacureclinic.com',
        'krishnadentacure.com', 'www.krishnadentacure.com'], true)) {
        return;
    }

    $releaseFiles = [
        'assets/asset_url.php', 'header.php', 'footer.php', 'assets/js/main.js',
        'assets/css/home.min.css', 'assets/css/doctors.min.css', 'assets/css/doctors-critical.min.css',
        'assets/css/style.min.css', 'assets/css/New_Stylings.min.css', 'assets/css/header_section.css',
        'assets/css/fontawesome.min.css',
    ];
    $revision = substr(hash('sha256', json_encode(array_map('clinicAssetVersion', $releaseFiles))), 0, 16);
    if (($_COOKIE['clinic_cache_revision'] ?? '') === $revision) {
        return;
    }

    if (setcookie('clinic_cache_revision', $revision, [
        'expires' => time() + 31536000,
        'path' => '/',
        'secure' => true,
        'httponly' => true,
        'samesite' => 'Lax',
    ])) {
        header('Cache-Control: private, no-store');
        // header('Clear-Site-Data: "cache"');
    }
}



function clinicBlogImageUrl(string $filename): string
{
    $original = 'admin/uploads/photos/' . basename($filename);
    $thumbnail = clinicBlogThumbnailPath($original);

    return clinicAssetUrl(is_file(dirname(__DIR__) . '/' . $thumbnail) ? $thumbnail : $original);
}
