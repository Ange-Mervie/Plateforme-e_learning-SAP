<?php
require_once __DIR__ . '/../config/app.php';
require_once __DIR__ . '/../config/database.php';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ELEVATE By IBN - Admin</title>
    <link rel="stylesheet" href="/assets/css/style.css">
</head>
<body>
<main class="container">
    <section class="section">
        <h1 class="section-title">Administration</h1>
        <p>Espace admin ELEVATE By IBN.</p>
        <p><a class="btn" href="/admin/demandes">Demandes</a></p>
        <p><a class="btn" href="/admin/formations">Formations</a></p>
    </section>
</main>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
