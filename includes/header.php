<?php
require_once __DIR__ . '/../config/app.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/data.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$app = app_config();
$lang = current_lang();
$L = load_lang($lang);
$nav = $L['nav'];
if (!isset($track) || !in_array($track, ['sap', 'odoo'], true)) {
    $track = isset($_GET['track']) && $_GET['track'] === 'odoo' ? 'odoo' : 'sap';
}

$appName = $app['app_name'] ?? 'ELEVATE By IBN';
if (isset($pageTitle) && $pageTitle !== '' && $pageTitle !== $appName) {
    $pageTitle = $pageTitle . ' | ' . $appName;
} else {
    $pageTitle = $appName;
}
$pageDescription = $pageDescription ?? ($lang === 'en'
    ? 'ELEVATE By IBN: practical SAP and Odoo training, business cases, learning paths and mock exams.'
    : 'ELEVATE By IBN : formations pratiques SAP et Odoo, cas métier, parcours et examens blancs.');
$bodyClass = $bodyClass ?? '';
?>
<!DOCTYPE html>
<html lang="<?php echo h($lang); ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo h($pageTitle); ?></title>
    <meta name="description" content="<?php echo h($pageDescription); ?>">
    <meta name="theme-color" content="#102b4e">
    <meta property="og:title" content="<?php echo h($pageTitle); ?>">
    <meta property="og:description" content="<?php echo h($pageDescription); ?>">
    <meta property="og:type" content="website">
    <link rel="icon" type="image/png" href="/assets/images/ibn-logo.png">
    <link rel="preconnect" href="https://cdn.jsdelivr.net" crossorigin>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="/assets/css/style.css">
</head>
<body class="<?php echo h($bodyClass); ?>">
    <a class="skip-link" href="#main-content"><?php echo $lang === 'en' ? 'Skip to content' : 'Aller au contenu'; ?></a>
    <?php require __DIR__ . '/navbar.php'; ?>
    <main id="main-content">
