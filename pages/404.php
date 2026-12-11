<?php
require_once __DIR__ . '/../config/app.php';
require_once __DIR__ . '/../includes/data.php';

if (!headers_sent()) {
    http_response_code(404);
}
$lang = current_lang();
$isEn = $lang === 'en';
$L = load_lang($lang);
$pageTitle = $L['error_404']['title'];
$pageDescription = $L['error_404']['description'];
require_once __DIR__ . '/../includes/header.php';
?>
<section class="section">
    <div class="container">
        <div class="error-page">
            <span class="error-code">404</span>
            <h1><?php echo $L['error_404']['notExist']; ?></h1>
            <p><?php echo $L['error_404']['outdated']; ?></p>
            <div class="d-flex flex-wrap justify-content-center gap-2">
                <a href="/" class="btn btn-elevate"><?php echo $L['error_404']['backHome']; ?></a>
                <a href="/catalogue" class="btn btn-elevate-outline"><?php echo $L['error_404']['browseCourses']; ?></a>
                <a href="/contact" class="btn btn-elevate-outline"><?php echo $L['error_404']['contactUs']; ?></a>
            </div>
        </div>
    </div>
</section>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
