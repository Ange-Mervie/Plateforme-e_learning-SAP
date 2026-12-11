<?php
require_once __DIR__ . '/../config/app.php';
require_once __DIR__ . '/../includes/data.php';

$lang = current_lang();
$isEn = $lang === 'en';
$track = isset($_GET['track']) && $_GET['track'] === 'odoo' ? 'odoo' : 'sap';
$pageTitle = $isEn ? 'Learning paths' : 'Parcours de formation';
$pageDescription = $isEn
    ? 'Structured SAP and Odoo learning paths, from fundamentals to consultant-level modules.'
    : 'Parcours SAP et Odoo structurés, des fondamentaux aux modules de niveau consultant.';

require_once __DIR__ . '/../includes/header.php';
$paths = elevate_parcours_by_track($track);
?>
<section class="page-hero page-hero-paths">
    <div class="container">
        <nav class="breadcrumb-light" aria-label="Breadcrumb">
            <a href="/"><?php echo h($nav['home']); ?></a>
            <span>/</span>
            <span><?php echo h($L['parcours']['title']); ?></span>
        </nav>
        <div class="d-flex flex-column flex-lg-row justify-content-between align-items-lg-end gap-4">
            <div>
                <span class="eyebrow eyebrow-light"><?php echo h(elevate_track_label($track, $lang)); ?></span>
                <h1><?php echo h($L['parcours']['title']); ?></h1>
                <p><?php echo h($L['parcours']['subtitle']); ?></p>
            </div>
            <div class="track-switch" role="group" aria-label="<?php echo $isEn ? 'Choose a track' : 'Choisir un parcours'; ?>">
                <a href="/sap/parcours" class="<?php echo $track === 'sap' ? 'active' : ''; ?>"><?php echo h($L['nav']['sapTraining']); ?></a>
                <a href="/odoo/parcours" class="<?php echo $track === 'odoo' ? 'active' : ''; ?>"><?php echo h($L['nav']['odooTraining']); ?></a>
            </div>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="section-heading">
            <span class="eyebrow"><?php echo $isEn ? 'Recommended order' : 'Ordre recommandé'; ?></span>
            <h2><?php echo $isEn ? 'Progress step by step' : 'Progressez étape par étape'; ?></h2>
            <p><?php echo $isEn
                ? 'A learning path is a recommendation. Your trainer can adapt it to your experience, availability and goals.'
                : 'Un parcours est une recommandation. Votre formateur peut l’adapter à votre expérience, vos disponibilités et vos objectifs.'; ?></p>
        </div>

        <div class="row g-4">
            <?php foreach ($paths as $path): ?>
            <?php
            $pathTitle = elevate_loc($path, 'title', $lang);
            $pathSummary = elevate_loc($path, 'summary', $lang);
            $audience = $isEn ? ($path['audienceEn'] ?? $path['audience']) : $path['audience'];
            $firstCourse = elevate_course($path['steps'][0] ?? '');
            $firstImage = $firstCourse ? elevate_course_image($firstCourse) : null;
            ?>
            <div class="col-lg-6">
                <article class="path-detail-card">
                    <div class="path-detail-visual">
                        <?php if ($firstImage): ?>
                        <img src="<?php echo h($firstImage); ?>" alt="<?php echo h($pathTitle); ?>" loading="lazy">
                        <?php else: ?>
                        <span class="course-placeholder course-placeholder-<?php echo h($path['track']); ?>">
                            <strong><?php echo h($path['certificationTarget'] ?: elevate_track_label($path['track'], $lang)); ?></strong>
                            <small><?php echo h(elevate_track_label($path['track'], $lang)); ?></small>
                        </span>
                        <?php endif; ?>
                        <span class="path-hours"><?php echo h((string) $path['totalHours']); ?> h</span>
                    </div>
                    <div class="path-detail-body">
                        <span class="path-track"><?php echo h(elevate_track_label($path['track'], $lang)); ?></span>
                        <h3><?php echo h($pathTitle); ?></h3>
                        <p><?php echo h($pathSummary); ?></p>
                        <div class="tag-list">
                            <?php foreach ($audience as $item): ?>
                            <span><?php echo h($item); ?></span>
                            <?php endforeach; ?>
                        </div>
                        <div class="path-module-list">
                            <h4><?php echo h($L['parcours']['modulesIncluded']); ?></h4>
                            <ol>
                                <?php foreach ($path['steps'] as $index => $stepSlug): ?>
                                <?php $stepCourse = elevate_course($stepSlug); ?>
                                <li>
                                    <span class="step-number"><?php echo h((string) ($index + 1)); ?></span>
                                    <?php if ($stepCourse): ?>
                                    <a href="/formation/<?php echo h($stepSlug); ?>"><?php echo h(elevate_course_title($stepCourse, $lang)); ?></a>
                                    <small><?php echo h((string) $stepCourse['durationHours']); ?> h · <?php echo h(elevate_level_label($stepCourse['level'], $lang)); ?></small>
                                    <?php else: ?>
                                    <span><?php echo h($stepSlug); ?></span>
                                    <?php endif; ?>
                                </li>
                                <?php endforeach; ?>
                            </ol>
                        </div>
                        <?php if (!empty($path['certificationTarget'])): ?>
                        <p class="path-target"><strong><?php echo h($L['parcours']['certificationTarget']); ?> :</strong> <?php echo h($path['certificationTarget']); ?></p>
                        <?php endif; ?>
                        <div class="d-flex flex-wrap gap-2 mt-3">
                            <?php if ($firstCourse): ?>
                            <a href="/formation/<?php echo h($firstCourse['slug']); ?>" class="btn btn-elevate"><?php echo h($L['parcours']['discover']); ?></a>
                            <?php endif; ?>
                            <a href="/contact?formation=<?php echo urlencode($firstCourse['slug'] ?? ''); ?>" class="btn btn-elevate-outline"><?php echo $isEn ? 'Ask about this path' : 'Poser une question'; ?></a>
                        </div>
                    </div>
                </article>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="section section-surface">
    <div class="container">
        <div class="cta-band">
            <div>
                <h2><?php echo $isEn ? 'Not sure where to start?' : 'Vous ne savez pas où commencer ?'; ?></h2>
                <p><?php echo $isEn ? 'Describe your background and target role. We will recommend a realistic path.' : 'Décrivez votre parcours et votre objectif professionnel. Nous proposerons un parcours réaliste.'; ?></p>
            </div>
            <a href="/contact" class="btn btn-elevate btn-lg"><?php echo $isEn ? 'Contact a trainer' : 'Contacter un formateur'; ?></a>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
