<?php
require_once __DIR__ . '/../config/app.php';
require_once __DIR__ . '/../includes/data.php';

if (!headers_sent()) {
    http_response_code(404);
}
$lang = current_lang();
$isEn = $lang === 'en';
$pageTitle = $isEn ? 'Page not found' : 'Page introuvable';
$pageDescription = $isEn ? 'The requested page could not be found.' : 'La page demandée est introuvable.';
require_once __DIR__ . '/../includes/header.php';
?>
<section class="section">
    <div class="container">
        <div class="error-page">
            <span class="error-code">404</span>
            <h1><?php echo $isEn ? 'This page does not exist.' : 'Cette page n’existe pas.'; ?></h1>
            <p><?php echo $isEn ? 'The link may be outdated, or the course may have moved.' : 'Le lien est peut-être obsolète ou la formation a été déplacée.'; ?></p>
            <div class="d-flex flex-wrap justify-content-center gap-2">
                <a href="/" class="btn btn-elevate"><?php echo $isEn ? 'Back home' : 'Retour à l’accueil'; ?></a>
                <a href="/catalogue" class="btn btn-elevate-outline"><?php echo $isEn ? 'Browse courses' : 'Voir le catalogue'; ?></a>
                <a href="/contact" class="btn btn-elevate-outline"><?php echo $isEn ? 'Contact us' : 'Nous contacter'; ?></a>
            </div>
        </div>
    </div>
</section>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
