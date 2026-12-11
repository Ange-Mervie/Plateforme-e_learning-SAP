<?php
/**
 * ELEVATE By IBN - configuration MySQL / PDO.
 *
 * Les valeurs peuvent etre surchargees par variables d'environnement.
 * Ne jamais exposer ce fichier publiquement (voir .htaccess et router.php).
 */

if (!defined('DB_HOST')) {
    define('DB_HOST', getenv('ELEVATE_DB_HOST') ?: 'localhost');
}
if (!defined('DB_PORT')) {
    define('DB_PORT', getenv('ELEVATE_DB_PORT') ?: '3306');
}
if (!defined('DB_NAME')) {
    define('DB_NAME', getenv('ELEVATE_DB_NAME') ?: 'elevate_db');
}
if (!defined('DB_USER')) {
    define('DB_USER', getenv('ELEVATE_DB_USER') ?: 'root');
}
if (!defined('DB_PASS')) {
    define('DB_PASS', getenv('ELEVATE_DB_PASS') ?: '');
}
if (!defined('DB_CHARSET')) {
    define('DB_CHARSET', 'utf8mb4');
}

if (!function_exists('db')) {
    function db(): PDO
    {
        static $pdo = null;
        if ($pdo instanceof PDO) {
            return $pdo;
        }
        $dsn = 'mysql:host=' . DB_HOST . ';port=' . DB_PORT . ';dbname=' . DB_NAME . ';charset=' . DB_CHARSET;
        $pdo = new PDO($dsn, DB_USER, DB_PASS, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]);
        return $pdo;
    }
}

if (!function_exists('db_available')) {
    function db_available(): bool
    {
        try {
            db()->query('SELECT 1');
            return true;
        } catch (Throwable $e) {
            return false;
        }
    }
}
