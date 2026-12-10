<?php
declare(strict_types=1);

$root = __DIR__;

$uri = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
$uri = rawurldecode($uri);

if ($uri !== '/') {
    $uri = rtrim($uri, '/');
}

$routes = [
    '/' => 'index.php',
    '/accueil' => 'pages/accueil.php',

    '/catalogue' => 'pages/catalogue.php',
    '/sap' => 'pages/catalogue.php',
    '/sap/catalogue' => 'pages/catalogue.php',
    '/odoo' => 'pages/catalogue.php',
    '/odoo/catalogue' => 'pages/catalogue.php',

    '/parcours' => 'pages/parcours.php',
    '/sap/parcours' => 'pages/parcours.php',
    '/odoo/parcours' => 'pages/parcours.php',

    '/formateurs' => 'pages/formateurs.php',
    '/sap/formateurs' => 'pages/formateurs.php',
    '/odoo/formateurs' => 'pages/formateurs.php',

    '/certifications' => 'pages/certifications.php',
    '/sap/certifications' => 'pages/certifications.php',
    '/odoo/certifications' => 'pages/certifications.php',

    '/contact' => 'pages/contact.php',
    '/ibn-group' => 'pages/ibn-group.php',
];

if (isset($routes[$uri])) {

    if (str_starts_with($uri, '/sap')) {
        $_GET['track'] = 'sap';
    } elseif (str_starts_with($uri, '/odoo')) {
        $_GET['track'] = 'odoo';
    }

    $target = $root . DIRECTORY_SEPARATOR . $routes[$uri];

    if (is_file($target)) {
        require $target;
        exit;
    }

    http_response_code(500);
    echo 'Erreur : fichier de page introuvable.';
    exit;
}

// Laisser PHP servir directement les CSS, JS, images et autres fichiers existants.
$file = realpath($root . $uri);
$archive = realpath($root . DIRECTORY_SEPARATOR . 'archive-nextjs');

if (
    $file !== false &&
    is_file($file) &&
    str_starts_with($file, $root . DIRECTORY_SEPARATOR) &&
    ($archive === false || !str_starts_with($file, $archive . DIRECTORY_SEPARATOR))
) {
    return false;
}

http_response_code(404);
echo 'Page introuvable';
