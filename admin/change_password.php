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

$current = (string)($_POST['current_password'] ?? '');
$new = (string)($_POST['new_password'] ?? '');
$confirm = (string)($_POST['confirm_password'] ?? '');
$phone = trim((string)($_POST['verify_phone'] ?? ''));

$error = '';
if (!admin_change_password($current, $new, $confirm, $phone, $error)) {
    header('Location: index.php?pwd_error=' . rawurlencode($error));
    exit;
}

header('Location: index.php?pwd=1');
exit;
