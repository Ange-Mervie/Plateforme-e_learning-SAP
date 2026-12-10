<?php
$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$routes = [
  '/' => 'index.php',
  '/accueil' => 'pages/accueil.php',
  '/catalogue' => 'pages/catalogue.php',
  '/parcours' => 'pages/parcours.php',
  '/formateurs' => 'pages/formateurs.php',
  '/certifications' => 'pages/certifications.php',
  '/contact' => 'pages/contact.php',
  '/ibn-group' => 'pages/ibn-group.php',
];
if (isset($routes[$uri])) {
    require __DIR__ . '/' . $routes[$uri];
    return;
}
$file = __DIR__ . $uri;
if (is_file($file)) {
    return false;
}
http_response_code(404);
echo '404';
