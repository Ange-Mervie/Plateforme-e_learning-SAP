<?php
require_once __DIR__ . '/../config/app.php';
require_once __DIR__ . '/../includes/data.php';

$lang = current_lang();
$isEn = $lang === 'en';
$L = load_lang($lang);
$track = isset($_GET['track']) && $_GET['track'] === 'odoo' ? 'odoo' : 'sap';
$pageTitle = $L['nav']['certifications'];
$pageDescription = $L['certifications']['pageDescription'];

require_once __DIR__ . '/../includes/header.php';
$exams = array_values(array_filter(elevate_exams(), static fn (array $exam): bool => $exam['track'] === $track));
$certifications = array_values(array_filter(elevate_certifications(), static fn (array $certification): bool => $certification['track'] === $track));
?>
<section class="page-hero page-hero-certifications" style="background-image: linear-gradient(135deg, rgba(8, 28, 54, 0.92), rgba(13, 42, 77, 0.88)), url('/assets/images/hero-certifications.jpg'); background-size: cover; background-position: center;">
    <div class="container">
        <nav class="breadcrumb-light" aria-label="Breadcrumb">
            <a href="/"><?php echo h($nav['home']); ?></a>
            <span>/</span>
            <span><?php echo h($L['nav']['certifications']); ?></span>
        </nav>
        <div class="d-flex flex-column flex-lg-row justify-content-between align-items-lg-end gap-4">
            <div>
                <span class="eyebrow eyebrow-light"><?php echo h(elevate_track_label($track, $lang)); ?></span>
                <h1><?php echo h($L['nav']['certifications']); ?></h1>
                <p><?php echo h($L['certifications_page']['prepareText']); ?></p>
            </div>
            <div class="track-switch" role="group" aria-label="<?php echo $L['certifications_page']['trackLabel']; ?>">
                <a href="/sap/certifications" class="<?php echo $track === 'sap' ? 'active' : ''; ?>"><?php echo h($L['nav']['sapTraining']); ?></a>
                <a href="/odoo/certifications" class="<?php echo $track === 'odoo' ? 'active' : ''; ?>"><?php echo h($L['nav']['odooTraining']); ?></a>
            </div>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="section-heading d-flex flex-column flex-md-row justify-content-between align-items-md-end gap-3">
            <div>
                <span class="eyebrow"><?php echo h($L['certifications_page']['freePractice']); ?></span>
                <h2><?php echo h($L['certifications_page']['mockExams']); ?></h2>
                <p><?php echo h($L['certifications_page']['mockExamsDesc']); ?></p>
            </div>
            <a href="/evaluation?track=<?php echo h($track); ?>" class="btn btn-elevate-outline"><?php echo h($L['certifications_page']['chooseExam']); ?></a>
        </div>
        <div class="row g-4">
            <?php foreach ($exams as $exam): ?>
            <div class="col-md-6 col-xl-3">
                <article class="exam-card">
                    <span class="exam-module"><?php echo h($exam['module']); ?></span>
                    <h3><?php echo h($isEn ? $exam['titleEn'] : $exam['title']); ?></h3>
                    <div class="exam-meta">
                        <span><?php echo h((string) $exam['questionCount']); ?> <?php echo h($L['certifications_page']['questions']); ?></span>
                        <span><?php echo h((string) $exam['minutes']); ?> min</span>
                        <span><?php echo h($L['certifications_page']['free']); ?></span>
                    </div>
                    <a href="/evaluation?module=<?php echo urlencode($exam['slug']); ?>&track=<?php echo h($exam['track']); ?>" class="text-link"><?php echo h($L['certifications_page']['startExam']); ?></a>
                </article>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="section section-surface">
    <div class="container">
        <div class="section-heading">
            <span class="eyebrow"><?php echo h($L['certifications_page']['sapOdooCredentials']); ?></span>
            <h2><?php echo h($L['certifications_page']['certPrepTracks']); ?></h2>
            <p><?php echo h($L['certifications_page']['officialNote']); ?></p>
        </div>
        <div class="row g-4">
            <?php foreach ($certifications as $certification): ?>
            <div class="col-md-6 col-xl-4">
                <article class="cert-card">
                    <span class="cert-code"><?php echo h($certification['code']); ?></span>
                    <h3><?php echo h($isEn ? $certification['titleEn'] : $certification['title']); ?></h3>
                    <p><?php echo h($isEn ? $certification['officialNameEn'] : $certification['officialName']); ?></p>
                    <?php $prepPath = null; foreach (elevate_parcours() as $path) { if ($path['slug'] === $certification['prepParcoursSlug']) { $prepPath = $path; break; } } ?>
                    <?php if ($prepPath): ?>
                    <a class="text-link" href="/parcours?track=<?php echo h($certification['track']); ?>"><?php echo h($L['certifications_page']['seePrepPath']); ?></a>
                    <?php endif; ?>
                </article>
            </div>
            <?php endforeach; ?>
        </div>
        <div class="notice-card mt-4">
            <strong><?php echo h($L['certifications_page']['important']); ?></strong>
            <?php echo h($L['certifications_page']['mockExamNotice']); ?>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="row g-5">
            <div class="col-lg-6">
                <span class="eyebrow"><?php echo h($L['certifications_page']['elevateCert']); ?></span>
                <h2><?php echo h($L['certifications_page']['elevateProcess']); ?></h2>
                <p><?php echo h($L['certifications_page']['elevateProcessDesc']); ?></p>
                <a href="/contact" class="btn btn-elevate"><?php echo h($L['certifications_page']['startProcess']); ?></a>
            </div>
            <div class="col-lg-6">
                <ol class="certificate-steps">
                    <?php
                    $steps = $L['certifications_page']['steps'];
                    foreach ($steps as $index => $step): ?>
                    <li>
                        <span><?php echo h((string) ($index + 1)); ?></span>
                        <p><?php echo h($step); ?></p>
                    </li>
                    <?php endforeach; ?>
                </ol>
            </div>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
