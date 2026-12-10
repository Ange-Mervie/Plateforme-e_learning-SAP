<?php
$adminTitle = $adminTitle ?? 'Administration';
$lang = current_lang();
$isEn = $lang === 'en';
?>
<!DOCTYPE html>
<html lang="<?php echo h($lang); ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex,nofollow">
    <title><?php echo h($adminTitle); ?> | ELEVATE By IBN</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="/assets/css/style.css">
</head>
<body class="admin-body">
<?php if (admin_logged_in()): ?>
<header class="admin-header">
    <div class="container d-flex flex-wrap justify-content-between align-items-center gap-3">
        <a class="admin-brand" href="/admin">
            <span class="elevate-brand-mark" aria-hidden="true">E</span>
            <span>ELEVATE <small>Admin</small></span>
        </a>
        <nav class="admin-nav" aria-label="Administration">
            <a href="/admin"><?php echo $isEn ? 'Dashboard' : 'Tableau de bord'; ?></a>
            <a href="/admin/demandes"><?php echo $isEn ? 'Requests' : 'Demandes'; ?></a>
            <a href="/admin/formations"><?php echo $isEn ? 'Courses' : 'Formations'; ?></a>
            <a href="/" target="_blank" rel="noopener"><?php echo $isEn ? 'View site' : 'Voir le site'; ?></a>
            <a href="/admin/logout" class="admin-logout"><?php echo $isEn ? 'Log out' : 'Déconnexion'; ?></a>
        </nav>
    </div>
</header>
<?php endif; ?>
<main class="admin-main">
