<?php
$app = require_once __DIR__ . '/../config/app.php';
require_once __DIR__ . '/../config/database.php';
if (session_status() === PHP_SESSION_NONE) { session_start(); }
$lang = current_lang();
$L = load_lang($lang);
$nav = $L['nav'];
?>
<!DOCTYPE html>
<html lang="<?php echo h($lang); ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo h($L['app_name'] ?? $app['app_name']); ?></title>
    <meta name="description" content="ELEVATE By IBN - Plateforme e-learning SAP et Odoo">
    <link rel="stylesheet" href="/assets/css/style.css">
    <link rel="icon" href="/assets/images/ibn-logo.png">
</head>
<body>
    <?php require_once __DIR__ . '/navbar.php'; ?>
    <main>
