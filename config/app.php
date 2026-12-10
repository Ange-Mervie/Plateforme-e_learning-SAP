<?php
return [
    'base_url' => 'https://elevate-by-ibn.com',
    'app_name' => 'ELEVATE By IBN',
    'default_lang' => 'fr',
    'available_langs' => ['fr', 'en'],
    'support_email' => 'info@ibngroup.cm',
    'support_phone' => '+237 690128588',
    'ibn_website' => 'https://ibngroup.cm',
    'ibn_linkedin' => 'https://www.linkedin.com/in/ibn-group-755332227/',
];

function t(string $key, array $lang): string {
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

function h($s): string {
    return htmlspecialchars((string)$s, ENT_QUOTES | ENT_HTML5, 'UTF-8');
}

function csrf_token(): string {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function csrf_field(): string {
    return '<input type="hidden" name="csrf_token" value="' . h(csrf_token()) . '">';
}

function verify_csrf(string $token): bool {
    if (!isset($_SESSION['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $token)) {
        return false;
    }
    return true;
}

function redirect(string $url): void {
    header('Location: ' . $url);
    exit;
}

function current_lang(): string {
    return isset($_SESSION['lang']) && in_array($_SESSION['lang'], ['fr', 'en']) ? $_SESSION['lang'] : 'fr';
}

function set_lang(string $lang): void {
    if (in_array($lang, ['fr', 'en'])) {
        $_SESSION['lang'] = $lang;
    }
}

function get_lang_dir(): string {
    return __DIR__ . '/../languages/';
}

function load_lang(string $lang): array {
    $file = get_lang_dir() . $lang . '.php';
    if (file_exists($file)) {
        return require $file;
    }
    return require get_lang_dir() . 'fr.php';
}
