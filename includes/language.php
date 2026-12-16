<?php
/**
 * ELEVATE By IBN - système centralisé de gestion multilingue.
 *
 * Centralise toutes les fonctions de langue : détection, validation,
 * enregistrement en session, traduction et construction d'URLs préservant la langue.
 */

require_once __DIR__ . '/../config/app.php';

if (!function_exists('current_lang')) {
    function current_lang(): string
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        if (isset($_GET['lang']) && in_array($_GET['lang'], ['fr', 'en'], true)) {
            $_SESSION['lang'] = $_GET['lang'];
        }
        return isset($_SESSION['lang']) && in_array($_SESSION['lang'], ['fr', 'en'], true)
            ? $_SESSION['lang']
            : 'fr';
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
        }
    }
}

if (!function_exists('load_lang')) {
    function load_lang(string $lang): array
    {
        $file = __DIR__ . '/../languages/' . $lang . '.php';
        if (is_file($file)) {
            return require $file;
        }
        return require __DIR__ . '/../languages/fr.php';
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

if (!function_exists('lang_url')) {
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

if (!function_exists('current_path')) {
    function current_path(): string
    {
        $path = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
        $path = '/' . ltrim(rawurldecode($path), '/');
        return $path === '/' ? '/' : rtrim($path, '/');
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

return [
    'current_lang' => 'current_lang',
    'set_lang' => 'set_lang',
    'load_lang' => 'load_lang',
    't' => 't',
    'lang_url' => 'lang_url',
];
