<?php
require_once __DIR__ . '/../config/app.php';
require_once __DIR__ . '/../includes/data.php';

$lang = current_lang();
$isEn = $lang === 'en';
$L = load_lang($lang);
$pageTitle = 'IBN Group';
$pageDescription = $L['ibnGroup']['heroSubtitle'];

require_once __DIR__ . '/../includes/header.php';

$services = [
    [
        'title' => $L['ibnGroup']['service1Title'],
        'text' => $L['ibnGroup']['service1Text'],
    ],
    [
        'title' => $L['ibnGroup']['service2Title'],
        'text' => $L['ibnGroup']['service2Text'],
    ],
    [
        'title' => $L['ibnGroup']['service3Title'],
        'text' => $L['ibnGroup']['service3Text'],
    ],
    [
        'title' => $L['ibnGroup']['service4Title'],
        'text' => $L['ibnGroup']['service4Text'],
    ],
];
?>
<section class="page-hero page-hero-ibn" style="background-image: linear-gradient(135deg, rgba(8, 28, 54, 0.92), rgba(13, 42, 77, 0.88)), url('/assets/images/hero-ibn-group.jpg'); background-size: cover; background-position: center;">
    <div class="container">
        <nav class="breadcrumb-light" aria-label="Breadcrumb">
            <a href="/"><?php echo h($nav['home']); ?></a>
            <span>/</span>
            <span>IBN Group</span>
        </nav>
        <span class="eyebrow eyebrow-light"><?php echo h($L['ibnGroup']['parentCompany']); ?></span>
        <h1><?php echo h($L['ibnGroup']['heroTitle']); ?></h1>
        <p><?php echo h($L['ibnGroup']['heroDescription']); ?></p>
        <div class="d-flex flex-wrap gap-2">
            <a href="https://www.linkedin.com/in/ibn-group-755332227/" class="btn btn-light" target="_blank" rel="noopener">LinkedIn IBN Group</a>
            <a href="https://ibngroup.cm" class="btn btn-outline-light" target="_blank" rel="noopener">ibngroup.cm</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="row g-5 align-items-start">
            <div class="col-lg-7">
                <span class="eyebrow"><?php echo h($L['ibnGroup']['theCompany']); ?></span>
                <h2><?php echo h($L['ibnGroup']['sapExpertiseTraining']); ?></h2>
                <p><?php echo h($L['ibnGroup']['companyDescription1']); ?></p>
                <p><?php echo h($L['ibnGroup']['companyDescription2']); ?></p>
            </div>
            <div class="col-lg-5">
                <div class="info-card">
                    <h3><?php echo h($L['ibnGroup']['keyInformation']); ?></h3>
                    <dl>
                        <div><dt><?php echo h($L['ibnGroup']['headquarters']); ?></dt><dd>Bonamoussadi, Douala, Cameroun</dd></div>
                        <div><dt><?php echo h($L['ibnGroup']['operationalPresence']); ?></dt><dd>Douala, Yaoundé</dd></div>
                        <div><dt><?php echo h($L['ibnGroup']['consultantNetwork']); ?></dt><dd><?php echo h($L['ibnGroup']['consultantNetworkValue']); ?></dd></div>
                        <div><dt><?php echo h($L['ibnGroup']['sapScope']); ?></dt><dd>S/4HANA, FI, MM, SD, ABAP, HCM</dd></div>
                    </dl>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="section section-surface">
    <div class="container">
        <div class="section-heading">
            <span class="eyebrow"><?php echo h($L['ibnGroup']['activities']); ?></span>
            <h2><?php echo h($L['ibnGroup']['whereCanHelp']); ?></h2>
        </div>
        <div class="row g-4">
            <?php foreach ($services as $service): ?>
            <div class="col-md-6">
                <article class="service-card">
                    <h3><?php echo h($service['title']); ?></h3>
                    <p><?php echo h($service['text']); ?></p>
                </article>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="row g-4 align-items-center">
            <div class="col-lg-8">
                <span class="eyebrow"><?php echo h($L['ibnGroup']['partnership']); ?></span>
                <h2><?php echo h($L['ibnGroup']['workWithIbnGroup']); ?></h2>
                <p><?php echo h($L['ibnGroup']['partnershipDescription']); ?></p>
                <div class="d-flex flex-wrap gap-2">
                    <a href="mailto:<?php echo h($app['support_email']); ?>" class="btn btn-elevate"><?php echo h($app['support_email']); ?></a>
                    <a href="tel:<?php echo h(preg_replace('/\s+/', '', $app['support_phone'])); ?>" class="btn btn-elevate-outline"><?php echo h($app['support_phone']); ?></a>
                </div>
            </div>
            <div class="col-lg-4">
                <a href="/catalogue?track=sap" class="btn btn-elevate-outline w-100 mb-2"><?php echo h($L['ibnGroup']['exploreSapCatalog']); ?></a>
                <a href="/contact" class="btn btn-elevate w-100"><?php echo h($L['ibnGroup']['contactElevate']); ?></a>
            </div>
        </div>
        <div class="notice-card mt-5">
            <strong><?php echo h($L['ibnGroup']['verifiedInfo']); ?></strong>
            <?php echo h($L['ibnGroup']['noteContenuOfficiel']); ?>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
