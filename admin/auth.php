<?php
declare(strict_types=1);

require_once __DIR__ . '/../config/app.php';
require_once __DIR__ . '/../config/database.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!function_exists('admin_logged_in')) {
    function admin_logged_in(): bool
    {
        return !empty($_SESSION['admin_logged_in']);
    }
}

if (!function_exists('admin_require_login')) {
    function admin_require_login(): void
    {
        if (!admin_logged_in()) {
            redirect('/admin/login');
        }
        $lastActivity = (int) ($_SESSION['admin_last_activity'] ?? 0);
        if ($lastActivity > 0 && time() - $lastActivity > 7200) {
            admin_logout();
            redirect('/admin/login?expired=1');
        }
        $_SESSION['admin_last_activity'] = time();
    }
}

if (!function_exists('admin_check_credentials')) {
    function admin_check_credentials(string $username, string $password): bool
    {
        $config = app_config();
        $expectedUser = (string) ($config['admin_user'] ?? 'admin');
        $expectedPassword = (string) ($config['admin_password'] ?? '');

        if (!hash_equals($expectedUser, $username)) {
            return false;
        }
        if ($expectedPassword === '') {
            return false;
        }
        if (password_get_info($expectedPassword)['algo'] !== null && str_starts_with($expectedPassword, '$')) {
            return password_verify($password, $expectedPassword);
        }
        return hash_equals($expectedPassword, $password);
    }
}

if (!function_exists('admin_login')) {
    function admin_login(string $username, string $password): bool
    {
        if (!admin_check_credentials($username, $password)) {
            return false;
        }
        session_regenerate_id(true);
        $_SESSION['admin_logged_in'] = true;
        $_SESSION['admin_user'] = $username;
        $_SESSION['admin_last_activity'] = time();
        return true;
    }
}

if (!function_exists('admin_logout')) {
    function admin_logout(): void
    {
        unset($_SESSION['admin_logged_in'], $_SESSION['admin_user'], $_SESSION['admin_last_activity']);
        session_regenerate_id(true);
    }
}

if (!function_exists('admin_csrf_ok')) {
    function admin_csrf_ok(string $token): bool
    {
        return verify_csrf($token);
    }
}
