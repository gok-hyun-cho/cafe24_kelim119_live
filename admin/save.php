<?php

declare(strict_types=1);

require_once __DIR__ . '/_common.php';
admin_require_login();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

$token = (string)($_POST['csrf_token'] ?? '');
if (!admin_check_csrf($token)) {
    http_response_code(400);
    echo '잘못된 요청입니다.';
    exit;
}

$data = site_load_data();
$fields = [
    'site_title', 'site_subtitle', 'hero_title', 'hero_desc', 'hero_badge1', 'hero_badge2', 'hero_badge3',
    'pill_fire', 'pill_smart', 'pill_mode', 'hero_notice_title', 'hero_notice_desc',
    'hero_metric1_title', 'hero_metric1_desc', 'hero_metric2_title', 'hero_metric2_desc',
    'hero_metric3_title', 'hero_metric3_desc', 'hero_metric4_title', 'hero_metric4_desc',
    'hero_metric5_title', 'hero_metric5_desc', 'hero_metric6_title', 'hero_metric6_desc',
    'ceo_name', 'phone', 'address', 'company_intro_title', 'company_intro_desc',
    'services_intro_title', 'services_intro_desc', 'fire_company_title', 'fire_company_desc',
    'smart_company_title', 'smart_company_desc', 'fire_services_title', 'fire_services_desc',
    'smart_services_title', 'smart_services_desc', 'orbit_section_title', 'orbit_section_desc',
    'orbit_card1_title', 'orbit_card1_desc', 'orbit_card2_title', 'orbit_card2_desc',
    'orbit_card3_title', 'orbit_card3_desc', 'orbit_card4_title', 'orbit_card4_desc',
    'orbit_card5_title', 'orbit_card5_desc', 'orbit_card6_title', 'orbit_card6_desc',
    'logo_fire', 'logo_smart', 'cert_pdf', 'cert_pdf_title',
    'hero_image', 'company_image', 'service_image'
];

foreach ($fields as $field) {
    if (isset($_POST[$field])) {
        $data[$field] = trim((string)$_POST[$field]);
    }
}

$uploadMap = [
    'logo_fire_file' => 'logo_fire',
    'logo_smart_file' => 'logo_smart',
    'hero_image_file' => 'hero_image',
    'company_image_file' => 'company_image',
    'service_image_file' => 'service_image',
    'cert_pdf_file' => 'cert_pdf',
];

$uploadDir = __DIR__ . '/../uploads';
if (!is_dir($uploadDir)) {
    mkdir($uploadDir, 0755, true);
}

$allowedExtByField = [
    'logo_fire_file' => ['png', 'jpg', 'jpeg', 'webp', 'svg'],
    'logo_smart_file' => ['png', 'jpg', 'jpeg', 'webp', 'svg'],
    'hero_image_file' => ['png', 'jpg', 'jpeg', 'webp', 'svg'],
    'company_image_file' => ['png', 'jpg', 'jpeg', 'webp', 'svg'],
    'service_image_file' => ['png', 'jpg', 'jpeg', 'webp', 'svg'],
    'cert_pdf_file' => ['pdf'],
];

foreach ($uploadMap as $fileField => $targetField) {
    if (!isset($_FILES[$fileField]) || (int)$_FILES[$fileField]['error'] !== UPLOAD_ERR_OK) {
        continue;
    }

    $tmp = (string)$_FILES[$fileField]['tmp_name'];
    $name = (string)$_FILES[$fileField]['name'];
    $ext = strtolower(pathinfo($name, PATHINFO_EXTENSION));

    $allowedExt = $allowedExtByField[$fileField] ?? [];
    if (!in_array($ext, $allowedExt, true)) {
        continue;
    }

    if ((int)$_FILES[$fileField]['size'] > 5 * 1024 * 1024) {
        continue;
    }

    $base = preg_replace('/[^a-zA-Z0-9_-]/', '-', pathinfo($name, PATHINFO_FILENAME));
    $base = trim((string)$base, '-');
    if ($base === '') {
        $base = 'upload';
    }

    $filename = date('YmdHis') . '-' . $base . '.' . $ext;
    $dest = $uploadDir . '/' . $filename;

    if (move_uploaded_file($tmp, $dest)) {
        $data[$targetField] = 'uploads/' . $filename;
    }
}

if (isset($_FILES['gallery_files']) && is_array($_FILES['gallery_files']['name'] ?? null)) {
    $galleryAllowedExt = ['png', 'jpg', 'jpeg', 'webp', 'svg'];
    $existingGallery = site_gallery_paths($data['gallery_images'] ?? []);
    $count = count($_FILES['gallery_files']['name']);

    for ($i = 0; $i < $count; $i++) {
        $error = (int)($_FILES['gallery_files']['error'][$i] ?? UPLOAD_ERR_NO_FILE);
        if ($error !== UPLOAD_ERR_OK) {
            continue;
        }

        $tmp = (string)($_FILES['gallery_files']['tmp_name'][$i] ?? '');
        $name = (string)($_FILES['gallery_files']['name'][$i] ?? '');
        $size = (int)($_FILES['gallery_files']['size'][$i] ?? 0);
        $ext = strtolower(pathinfo($name, PATHINFO_EXTENSION));

        if ($tmp === '' || !in_array($ext, $galleryAllowedExt, true) || $size > 5 * 1024 * 1024) {
            continue;
        }

        $base = preg_replace('/[^a-zA-Z0-9_-]/', '-', pathinfo($name, PATHINFO_FILENAME));
        $base = trim((string)$base, '-');
        if ($base === '') {
            $base = 'gallery';
        }

        $filename = date('YmdHis') . '-' . $i . '-' . $base . '.' . $ext;
        $dest = $uploadDir . '/' . $filename;
        if (move_uploaded_file($tmp, $dest)) {
            $existingGallery[] = 'uploads/' . $filename;
        }
    }

    $data['gallery_images'] = array_values(array_unique($existingGallery));
}

$galleryImages = site_gallery_paths($data['gallery_images'] ?? []);
$postedCaptionBulk = trim((string)($_POST['gallery_caption_bulk'] ?? ''));
$captionMap = [];
if ($postedCaptionBulk !== '') {
    $lines = preg_split('/\r\n|\r|\n/', $postedCaptionBulk) ?: [];
    foreach ($lines as $line) {
        $line = trim((string)$line);
        if ($line === '') {
            continue;
        }

        $parts = explode('|', $line, 2);
        if (count($parts) < 2) {
            continue;
        }

        $path = site_asset_path(trim($parts[0]), '');
        $caption = trim($parts[1]);
        if ($path === '' || $caption === '') {
            continue;
        }

        $captionMap[$path] = $caption;
    }
}

$validCaptions = [];
foreach ($galleryImages as $path) {
    if (isset($captionMap[$path])) {
        $validCaptions[$path] = $captionMap[$path];
    }
}
$data['gallery_captions'] = $validCaptions;

site_save_data($data);
header('Location: index.php?saved=1');
exit;
