<?php
/**
 * ELEVATE By IBN - configuration applicative.
 *
 * Le fichier peut etre inclus plusieurs fois : les fonctions sont protegees
 * par function_exists() et la configuration est servie par app_config().
 */

if (session_status() === PHP_SESSION_NONE) {
    ini_set('session.use_strict_mode', '1');
    ini_set('session.use_only_cookies', '1');
    ini_set('session.cookie_httponly', '1');
    ini_set('session.cookie_samesite', 'Lax');
    if (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') {
        ini_set('session.cookie_secure', '1');
    }
}

if (!function_exists('app_config')) {
    function app_config(): array
    {
        static $config = null;
        if ($config === null) {
            $config = [
                'base_url' => getenv('APP_URL') ?: '',
                'app_name' => 'ELEVATE By IBN',
                'default_lang' => 'fr',
                'available_langs' => ['fr', 'en'],
                'support_email' => 'info@ibngroup.cm',
                'support_phone' => '+237 690128588',
                'support_phone_alt' => '+237 672746278',
                'ibn_website' => 'https://ibngroup.cm',
                'ibn_linkedin' => 'https://www.linkedin.com/in/ibn-group-755332227/',
                'admin_user' => getenv('ELEVATE_ADMIN_USER') ?: 'admin',
                // A personnaliser avant la mise en production (variable d'environnement conseillee).
                'admin_password' => getenv('ELEVATE_ADMIN_PASSWORD') ?: 'Elevate2026!',
            ];
        }
        return $config;
    }
}

if (!function_exists('t')) {
    function t(string $key, array $lang): string
    {
        $keys = explode('.', $key);
        $value = $lang;
        foreach ($keys as $k) {
            if (is_array($value) && isset($value[$k])) {
                $value = $value[$k];
            } else {
                return $key;
            }
        }
        return is_string($value) ? $value : $key;
    }
}

if (!function_exists('h')) {
    function h($s): string
    {
        return htmlspecialchars((string) $s, ENT_QUOTES | ENT_HTML5, 'UTF-8');
    }
}

if (!function_exists('csrf_token')) {
    function csrf_token(): string
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        if (empty($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }
        return $_SESSION['csrf_token'];
    }
}

if (!function_exists('csrf_field')) {
    function csrf_field(): string
    {
        return '<input type="hidden" name="csrf_token" value="' . h(csrf_token()) . '">';
    }
}

if (!function_exists('verify_csrf')) {
    function verify_csrf(string $token): bool
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        return isset($_SESSION['csrf_token']) && $token !== '' && hash_equals($_SESSION['csrf_token'], $token);
    }
}

if (!function_exists('redirect')) {
    function redirect(string $url): void
    {
        header('Location: ' . $url);
        exit;
    }
}

if (!function_exists('remember_lang')) {
    function remember_lang(string $lang): void
    {
        if (!in_array($lang, ['fr', 'en'], true)) {
            return;
        }
        $_COOKIE['elevate_lang'] = $lang;
        static $sent = [];
        if (isset($sent[$lang]) || headers_sent()) {
            return;
        }
        setcookie('elevate_lang', $lang, [
            'expires' => time() + 60 * 60 * 24 * 365,
            'path' => '/',
            'domain' => '',
            'secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
            'httponly' => true,
            'samesite' => 'Lax',
        ]);
        $sent[$lang] = true;
    }
}

if (!function_exists('current_lang')) {
    function current_lang(): string
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        if (isset($_GET['lang']) && in_array($_GET['lang'], ['fr', 'en'], true)) {
            $_SESSION['lang'] = $_GET['lang'];
            remember_lang($_GET['lang']);
        }
        if (isset($_SESSION['lang']) && in_array($_SESSION['lang'], ['fr', 'en'], true)) {
            return $_SESSION['lang'];
        }
        if (isset($_COOKIE['elevate_lang']) && in_array($_COOKIE['elevate_lang'], ['fr', 'en'], true)) {
            $_SESSION['lang'] = $_COOKIE['elevate_lang'];
            return $_SESSION['lang'];
        }
        return 'fr';
    }
}

if (!function_exists('set_lang')) {
    function set_lang(string $lang): void
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        if (in_array($lang, ['fr', 'en'], true)) {
            $_SESSION['lang'] = $lang;
            remember_lang($lang);
        }
    }
}

if (!function_exists('get_lang_dir')) {
    function get_lang_dir(): string
    {
        return __DIR__ . '/../languages/';
    }
}

if (!function_exists('load_lang')) {
    function load_lang(string $lang): array
    {
        $file = get_lang_dir() . $lang . '.php';
        if (is_file($file)) {
            return require $file;
        }
        return require get_lang_dir() . 'fr.php';
    }
}

if (!function_exists('current_path')) {
    function current_path(): string
    {
        $path = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
        $path = '/' . ltrim(rawurldecode($path), '/');
        return $path === '/' ? '/' : rtrim($path, '/');
    }
}

if (!function_exists('lang_url')) {
    /**
     * Construit le lien de changement de langue en conservant la page et la query.
     */
    function lang_url(string $lang): string
    {
        $uri = $_SERVER['REQUEST_URI'] ?? '/';
        $parts = parse_url($uri);
        $path = $parts['path'] ?? '/';
        $query = [];
        if (!empty($parts['query'])) {
            parse_str($parts['query'], $query);
        }
        unset($query['lang']);
        $query['lang'] = $lang;
        return $path . '?' . http_build_query($query);
    }
}

if (!function_exists('is_active_path')) {
    function is_active_path(array $prefixes): bool
    {
        $path = current_path();
        foreach ($prefixes as $prefix) {
            if ($prefix === '/') {
                if ($path === '/') {
                    return true;
                }
                continue;
            }
            if ($path === $prefix || str_starts_with($path, $prefix . '/')) {
                return true;
            }
        }
        return false;
    }
}

return app_config();
