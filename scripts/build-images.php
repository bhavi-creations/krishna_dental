<?php

if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}

require_once dirname(__DIR__) . '/assets/image_variants.php';

chdir(dirname(__DIR__));

$about = 'assets/img/about/';
$doctors = glob($about . 'Dr-*.webp');
$treatmentPhotos = array_filter(glob($about . '*.webp'), static function (string $file): bool {
    return (bool) preg_match(
        '/^(?:Dental-implants-step-|Root-canal-1|Wisdom-teeth-removal-1|Gun-treatment-1|root_canal_(?:lg|sm)|'
        . 'kroshnadentacure_bad_breath_treatment_(?:home\.webp|image\.webp)|'
        . 'krishandentacureSmile_Makeover_home|keishnadentacure_teeth_whitening_|'
        . 'krishnadentacure_(?:Fluoride application strengthens|Orthodontic_service|crown|dental_|dentures_|'
        . 'fullmouthrestoration_|gum_treatment|invisible_aligners|root_canal_|smilemakeover_service|teethcleaning_|wisdom_toothremoval_))/i',
        basename($file)
    );
});

$groups = [
    'doctors' => [400, 500, $doctors],
    'team' => [300, 300, [...$doctors, $about . 'divya.webp', $about . 'sravani.webp']],
    'hospital' => [800, 600, [
        $about . 'krishandentalcure_staff_and_hospital.webp',
        $about . 'krishnadentalcure_equipment_chair.webp',
        $about . 'kroshnadentacure_bad_breath_treatment_image_building_hospital.webp',
    ]],
    'treatments' => [600, 400, [
        ...$treatmentPhotos,
        ...glob('assets/img/services_steps/*.webp'),
        ...glob('assets/img/service_sliders/*.webp'),
    ]],
    'service-icons/menu' => [96, 96, glob('assets/img/icons/*.webp')],
    'service-icons/cards' => [96, 96, glob('assets/img/service img/*.webp')],
    'logos' => [400, null, glob('assets/img/logo/*.webp')],
];

$manifest = [];
foreach ($groups as $group => [$width, $height, $images]) {
    foreach ($images as $source) {
        $target = 'assets/img/sized/' . $group . '/' . basename($source);
        if (!clinicCreateWebpVariant($source, $target, $width, $height)) {
            fwrite(STDERR, "Could not resize $source\n");
            exit(1);
        }
        $manifest[$group][$source] = $target;
    }
}

foreach (glob('admin/uploads/photos/*') as $source) {
    if (!preg_match('/\.(?:jpe?g|png|webp)$/i', $source)) {
        continue;
    }
    $target = clinicBlogThumbnailPath($source);
    if (!clinicCreateWebpVariant($source, $target, 640, 400)) {
        fwrite(STDERR, "Could not resize $source\n");
        exit(1);
    }
    $manifest['blog'][$source] = $target;
}

if (in_array('--json', $argv, true)) {
    echo json_encode($manifest, JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR), PHP_EOL;
} else {
    foreach ($manifest as $group => $images) {
        printf("%s %d\n", $group, count($images));
    }
}
