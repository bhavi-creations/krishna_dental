<?php
/**
 * sitemap.xml (served through the RewriteRule in .htaccess).
 * Lists the working .php pages plus every blog post from the database, using the
 * same blog URL format the site links to. New blog posts appear automatically.
 */
$base = 'https://krishnadentacureclinic.com';

$staticPages = [
    '/'                                                                  => 'home.php',
    '/about.php'                                                         => 'about.php',
    '/doctors.php'                                                       => 'doctors.php',
    '/services.php'                                                      => 'services.php',
    '/contact.php'                                                       => 'contact.php',
    '/appointment.php'                                                   => 'appointment.php',
    '/blogs.php'                                                         => 'blogs.php',
    '/root-canal-treatment-in-rajahmundry.php'                           => 'root-canal-treatment-in-rajahmundry.php',
    '/wisdom-teeth-treatment-in-rajahmundry.php'                         => 'wisdom-teeth-treatment-in-rajahmundry.php',
    '/bad-breath-treatment-in-rajahmundry.php'                           => 'bad-breath-treatment-in-rajahmundry.php',
    '/gum-care-treatment-in-rajahmundry.php'                             => 'gum-care-treatment-in-rajahmundry.php',
    '/teeth-cleaning-treatment-in-rajahmundry.php'                       => 'teeth-cleaning-treatment-in-rajahmundry.php',
    '/orthodontic-treatment-in-rajahmundry.php'                          => 'orthodontic-treatment-in-rajahmundry.php',
    '/dental-crown-bridge-treatment-in-rajahmundry.php'                  => 'dental-crown-bridge-treatment-in-rajahmundry.php',
    '/dental-veneers-treatment-in-rajahmundry.php'                       => 'dental-veneers-treatment-in-rajahmundry.php',
    '/smile-makeover-treatment-in-rajahmundry.php'                       => 'smile-makeover-treatment-in-rajahmundry.php',
    '/teeth-whitening-treatment-in-rajahmundry.php'                      => 'teeth-whitening-treatment-in-rajahmundry.php',
    '/invisalign-aligners-treatment-in-rajahmundry.php'                  => 'invisalign-aligners-treatment-in-rajahmundry.php',
    '/dental-implants-treatment-in-rajahmundry.php'                      => 'dental-implants-treatment-in-rajahmundry.php',
    '/dental-dentures-treatment-in-rajahmundry.php'                      => 'dental-dentures-treatment-in-rajahmundry.php',
    '/fluoride-application-and-dental-sealant-treatment-in-rajahmundry.php' => 'fluoride-application-and-dental-sealant-treatment-in-rajahmundry.php',
    '/full-mouth-rehabilitation-treatment-in-rajahmundry.php'            => 'full-mouth-rehabilitation-treatment-in-rajahmundry.php',
    '/privacy.php'                                                       => 'privacy.php',
    '/terms.php'                                                         => 'terms.php',
];

$urls = [];
foreach ($staticPages as $path => $file) {
    $mtime = @filemtime(__DIR__ . '/' . $file);
    $urls[] = [$base . $path, $mtime ? date('Y-m-d', $mtime) : null];
}

// Confirmed content revisions until the editor tracks modification dates.
// Update individual IDs for later edits. Rebuilding the sitemap must not advance them.
$kdcBlogEdits = array_fill_keys([
    92, 91, 90, 89, 88, 87, 82, 83, 84, 85, 86,
    78, 75, 73, 72, 71, 68, 63, 61, 58, 56, 54,
], '2026-12-22');

// Blog posts. If the database is unreachable, still serve the static pages.
try {
    mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
    include __DIR__ . '/db.connection/db_connection.php';
    $result = $conn->query('SELECT id, slug, created_at FROM blogs ORDER BY created_at DESC');
    while ($row = $result->fetch_assoc()) {
        $slug = (string) ($row['slug'] ?? '');
        if ($slug !== '' && preg_match('/^[a-zA-Z0-9_-]+$/D', $slug)) {
            $loc = $base . '/' . rawurlencode($slug);
        } elseif ($slug !== '') {
            $loc = $base . '/fullblog.php?slug=' . rawurlencode($slug);
        } else {
            $loc = $base . '/fullblog.php?id=' . (int) $row['id'];
        }
        $time = strtotime((string) $row['created_at']);
        $publishedYmd = $time ? date('Y-m-d', $time) : '';
        $lastmod = max($publishedYmd, $kdcBlogEdits[(int) $row['id']] ?? '');
        $urls[] = [$loc, $lastmod];
    }
} catch (Throwable $e) {
    error_log('sitemap.php: blog list unavailable: ' . $e->getMessage());
}

header('Content-Type: application/xml; charset=UTF-8');
echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
echo '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";
foreach ($urls as [$loc, $lastmod]) {
    echo "  <url>\n    <loc>" . htmlspecialchars($loc, ENT_XML1 | ENT_QUOTES, 'UTF-8') . "</loc>\n";
    if ($lastmod) {
        echo "    <lastmod>{$lastmod}</lastmod>\n";
    }
    echo "  </url>\n";
}
echo "</urlset>\n";
