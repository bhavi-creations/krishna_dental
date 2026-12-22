<?php
// Check the original path even when Apache internally rewrites to this script.
$from = parse_url($_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH);
if (is_string($from) && strpos($from, '/krishna_dental/') === 0) {
    $from = substr($from, strlen('/krishna_dental'));
}
if (!in_array($from, ['/fullblog', '/fullblog.php',
    '/service_detsils', '/service_detsils.php'], true)) {
    http_response_code(404);
    exit;
}

$id = $_GET['article'] ?? $_GET['id'] ?? '';
if ($id === 'Invisalign-aligners-treatment-in-rajahmundry') {
    $id = '78';
}

$paths = [
    75 => '/fullblog.php?slug=Celebrities%20Don%E2%80%99t%20Have%20Perfect'
        . '%20Teeth%20by%20Birth%20%E2%80%94%20Here%E2%80%99s%20the%20Truth',
    78 => '/Invisalign-aligners-treatment-in-rajahmundry',
    82 => '/chewing-gum-effects',
    83 => '/electric-vs-manual-toothbrush',
    84 => '/painless-dentistry',
    85 => '/child-orthodontic-signs',
    86 => '/sedation-dentistry',
    87 => '/tooth-stains-causes-types',
    88 => '/2-hour-zirconia-crowns-at-krishna-denta-cure',
    89 => '/one-day-root-canal-and-crown-treatment',
    90 => '/teeth-cleaning-vs-teeth-whitening',
    91 => '/7-things-you-must-know-before-starting-invisalign',
    92 => '/dental-checkup-before-pregnancy',
];
if (!is_string($id) || !isset($paths[$id])) {
    http_response_code(404);
    exit;
}

header('Location: https://krishnadentacureclinic.com' . $paths[$id], true, 301);
exit;
