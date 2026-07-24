<?php

declare(strict_types=1);

session_start();

require_once __DIR__ . '/../lib/site_data.php';

function admin_config(): array
{
    return require __DIR__ . '/../config/admin.php';
}

function admin_save_config(array $config): bool
{
    $path = __DIR__ . '/../config/admin.php';
    $export = var_export($config, true);
    $content = "<?php\nreturn " . $export . ";\n";
    return file_put_contents($path, $content, LOCK_EX) !== false;
}

function admin_is_logged_in(): bool
{
    return isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true;
}

function admin_require_login(): void
{
    if (!admin_is_logged_in()) {
        header('Location: login.php');
        exit;
    }
}

function admin_login(string $username, string $password): bool
{
    $config = admin_config();
    if (!hash_equals((string)$config['username'], $username)) {
        return false;
    }

    if (!password_verify($password, (string)$config['password_hash'])) {
        return false;
    }

    $_SESSION['admin_logged_in'] = true;
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    return true;
}

function admin_logout(): void
{
    $_SESSION = [];
    if (ini_get('session.use_cookies')) {
        $params = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000, $params['path'], $params['domain'], $params['secure'], $params['httponly']);
    }
    session_destroy();
}

function admin_csrf_token(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return (string)$_SESSION['csrf_token'];
}

function admin_check_csrf(string $token): bool
{
    return isset($_SESSION['csrf_token']) && hash_equals((string)$_SESSION['csrf_token'], $token);
}

function admin_normalize_phone(string $value): string
{
    return preg_replace('/\D+/', '', $value) ?? '';
}

function admin_change_password(string $currentPassword, string $newPassword, string $confirmPassword, string $phone, string &$error): bool
{
    $config = admin_config();

    if (!password_verify($currentPassword, (string)$config['password_hash'])) {
        $error = '현재 비밀번호가 일치하지 않습니다.';
        return false;
    }

    $expectedPhone = admin_normalize_phone((string)($config['verify_phone'] ?? ''));
    $inputPhone = admin_normalize_phone($phone);
    if ($expectedPhone === '' || !hash_equals($expectedPhone, $inputPhone)) {
        $error = '휴대폰 인증 번호가 일치하지 않습니다.';
        return false;
    }

    if (strlen($newPassword) < 8) {
        $error = '새 비밀번호는 8자 이상이어야 합니다.';
        return false;
    }

    if (!hash_equals($newPassword, $confirmPassword)) {
        $error = '새 비밀번호 확인이 일치하지 않습니다.';
        return false;
    }

    $config['password_hash'] = password_hash($newPassword, PASSWORD_DEFAULT);
    if (!admin_save_config($config)) {
        $error = '비밀번호 저장 중 오류가 발생했습니다.';
        return false;
    }

    $error = '';
    return true;
}
