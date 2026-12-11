<?php
declare(strict_types=1);

$root = __DIR__;
$uri = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
$uri = rawurldecode($uri);
$uri = $uri === '/' ? '/' : rtrim($uri, '/');

$publicRoutes = [
    '/' => 'pages/accueil.php',
    '/accueil' => 'pages/accueil.php',
    '/catalogue' => 'pages/catalogue.php',
    '/parcours' => 'pages/parcours.php',
    '/formateurs' => 'pages/formateurs.php',
    '/certifications' => 'pages/certifications.php',
    '/evaluation' => 'pages/evaluation.php',
    '/contact' => 'pages/contact.php',
    '/ibn-group' => 'pages/ibn-group.php',
    '/api/chatbot' => 'api/chatbot.php',
    '/api/contact' => 'api/contact.php',
];

$trackedPages = ['catalogue', 'parcours', 'formateurs', 'certifications', 'evaluation'];
foreach (['sap', 'odoo'] as $trackName) {
    foreach ($trackedPages as $pageName) {
        $publicRoutes['/' . $trackName . '/' . $pageName] = 'pages/' . $pageName . '.php';
    }
}

$adminRoutes = [
    '/admin' => 'admin/index.php',
    '/admin/login' => 'admin/login.php',
    '/admin/logout' => 'admin/logout.php',
    '/admin/demandes' => 'admin/demandes.php',
    '/admin/formations' => 'admin/formations.php',
];

if (isset($publicRoutes[$uri])) {
    if (preg_match('#^/(sap|odoo)(/|$)#', $uri, $matches)) {
        $_GET['track'] = $matches[1];
    }
    require $root . DIRECTORY_SEPARATOR . $publicRoutes[$uri];
    exit;
}

if (isset($adminRoutes[$uri])) {
    require $root . DIRECTORY_SEPARATOR . $adminRoutes[$uri];
    exit;
}

if (preg_match('#^/formation/([a-z0-9-]+)$#', $uri, $matches)) {
    $_GET['slug'] = $matches[1];
    require $root . DIRECTORY_SEPARATOR . 'pages/formation.php';
    exit;
}

if ($uri === '/sap') {
    header('Location: /sap/catalogue', true, 301);
    exit;
}
if ($uri === '/odoo') {
    header('Location: /odoo/catalogue', true, 301);
    exit;
}

$relative = ltrim($uri, '/');
$blockedPrefixes = ['config/', 'database/', 'includes/', 'pages/', 'api/', 'archive-nextjs/', 'node_modules/', '.git/', '.kilo/'];
foreach ($blockedPrefixes as $prefix) {
    if (str_starts_with($relative, $prefix)) {
        http_response_code(404);
        require $root . DIRECTORY_SEPARATOR . 'pages/404.php';
        exit;
    }
}

$file = realpath($root . DIRECTORY_SEPARATOR . $relative);
if ($file !== false && is_file($file) && str_starts_with($file, $root . DIRECTORY_SEPARATOR)) {
    return false;
}

http_response_code(404);
require $root . DIRECTORY_SEPARATOR . 'pages/404.php';
