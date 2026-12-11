<?php
require_once __DIR__ . '/../config/app.php';
require_once __DIR__ . '/../includes/data.php';

$appName = app_config()['app_name'];
$lang = current_lang();
$isEn = $lang === 'en';
$L = load_lang($lang);
$pageTitle = $appName;
$pageDescription = $L['hero']['subtitle'];

require_once __DIR__ . '/../includes/header.php';
$featuredCourses = array_merge(
    array_slice(elevate_courses_by_track('sap'), 0, 3),
    array_slice(elevate_courses_by_track('odoo'), 0, 3)
);
$featuredPaths = array_slice(elevate_parcours(), 0, 3);
$countCourses = count(elevate_courses());
$countTrainers = count(elevate_trainers());
$countPaths = count(elevate_parcours());
$countExams = count(elevate_exams());

$domains = [
    [
        'title' => $L['accueil']['sapFunctional'],
        'text' => $L['domains']['cards']['fonctionnelDesc'],
        'url' => '/catalogue?track=sap&families=finance,logistique,production,rh',
        'tag' => 'FI · CO · MM · SD · PP · HCM',
    ],
    [
        'title' => $L['accueil']['sapTechnical'],
        'text' => $L['domains']['cards']['techniqueDesc'],
        'url' => '/catalogue?track=sap&families=technique,plateforme',
        'tag' => 'ABAP · BASIS · Fiori',
    ],
    [
        'title' => $L['accueil']['dataAnalytics'],
        'text' => $L['domains']['cards']['dataDesc'],
        'url' => '/catalogue?track=sap&families=donnees',
        'tag' => 'BI · HANA · AI',
    ],
    [
        'title' => $L['accueil']['odooApps'],
        'text' => $L['domains']['cards']['solutionsDesc'],
        'url' => '/catalogue?track=odoo',
        'tag' => 'Accounting · Sales · MRP',
    ],
];
?>
<section class="home-hero" style="background-image: linear-gradient(135deg, rgba(8, 28, 54, 0.92), rgba(13, 42, 77, 0.88)), url('/assets/images/hero-catalogue.jpg');">
    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-lg-6">
                <span class="eyebrow"><?php echo $L['accueil']['eyebrow']; ?></span>
                <h1 class="home-hero-title">
                    <?php echo $L['accueil']['subtitle']; ?>
                </h1>
                <p class="home-hero-text">
                    <?php echo $L['hero']['subtitle']; ?>
                </p>
                <form class="hero-search" action="/catalogue" method="get" role="search">
                    <label class="visually-hidden" for="home-search"><?php echo $L['hero']['searchButton']; ?></label>
                    <input id="home-search" type="search" name="q" placeholder="<?php echo $L['accueil']['searchPlaceholder']; ?>">
                    <button type="submit" class="btn btn-elevate"><?php echo $L['accueil']['searchButton']; ?></button>
                </form>
                <div class="d-flex flex-wrap gap-3 mt-4">
                    <a href="/catalogue" class="btn btn-elevate btn-lg"><?php echo $L['accueil']['explore']; ?></a>
                    <a href="/parcours" class="btn btn-elevate-outline btn-lg"><?php echo $L['accueil']['discover']; ?></a>
                </div>
                <div class="hero-points">
                    <span><?php echo $L['accueil']['businessCases']; ?></span>
                    <span><?php echo $L['accueil']['guidedLabs']; ?></span>
                    <span><?php echo $L['accueil']['bilingual']; ?></span>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="hero-visual" aria-hidden="true">
                    <div class="hero-visual-card hero-visual-card-main">
                        <span class="hero-visual-label">ELEVATE</span>
                        <strong><?php echo $L['accueil']['sapOdooLearning']; ?></strong>
                        <div class="hero-progress"><span></span></div>
                        <small><?php echo $L['accueil']['coursesLabsExams']; ?></small>
                    </div>
                    <div class="hero-visual-card hero-visual-card-sap">
                        <span>SAP</span>
                        <small>FI · MM · SD · ABAP</small>
                    </div>
                    <div class="hero-visual-card hero-visual-card-odoo">
                        <span>Odoo</span>
                        <small>Accounting · Sales · MRP</small>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="stats-band">
    <div class="container">
        <div class="stats-grid">
            <div><strong><?php echo h((string) $countCourses); ?></strong><span><?php echo $L['accueil']['statsCourses']; ?></span></div>
            <div><strong><?php echo h((string) $countPaths); ?></strong><span><?php echo $L['accueil']['statsPaths']; ?></span></div>
            <div><strong><?php echo h((string) $countTrainers); ?></strong><span><?php echo $L['accueil']['statsTrainers']; ?></span></div>
            <div><strong><?php echo h((string) $countExams); ?></strong><span><?php echo $L['accueil']['statsExams']; ?></span></div>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="section-heading text-center">
            <span class="eyebrow"><?php echo $L['accueil']['domainsEyebrow']; ?></span>
            <h2><?php echo $L['accueil']['domainsTitle']; ?></h2>
            <p><?php echo $L['accueil']['domainsSubtitle']; ?></p>
        </div>
        <div class="row g-4 mt-2">
            <?php foreach ($domains as $domain): ?>
            <div class="col-md-6 col-xl-3">
                <a class="domain-card" href="<?php echo h($domain['url']); ?>">
                    <span class="domain-tag"><?php echo h($domain['tag']); ?></span>
                    <h3><?php echo h($domain['title']); ?></h3>
                    <p><?php echo h($domain['text']); ?></p>
                    <span class="domain-link"><?php echo $L['accueil']['domainLink']; ?></span>
                </a>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="section section-surface">
    <div class="container">
        <div class="section-heading d-flex flex-column flex-md-row justify-content-between align-items-md-end gap-3">
            <div>
                <span class="eyebrow"><?php echo $L['accueil']['catalogHighlights']; ?></span>
                <h2><?php echo $L['accueil']['catalogTitle']; ?></h2>
            </div>
            <a href="/catalogue" class="btn btn-elevate-outline"><?php echo $L['accueil']['viewAllCourses']; ?></a>
        </div>
        <div class="row g-4 mt-2">
            <?php foreach ($featuredCourses as $course): ?>
            <?php
            $courseTitle = elevate_course_title($course, $lang);
            $courseImage = elevate_course_image($course);
            ?>
            <div class="col-md-6 col-xl-4">
                <article class="course-card">
                    <a class="course-card-visual" href="/formation/<?php echo h($course['slug']); ?>">
                        <?php if ($courseImage): ?>
                            <img src="<?php echo h($courseImage); ?>" alt="<?php echo h($courseTitle); ?>" loading="lazy">
                        <?php else: ?>
                            <span class="course-placeholder course-placeholder-<?php echo h($course['track']); ?>">
                                <strong><?php echo h($course['module']); ?></strong>
                                <small><?php echo h(elevate_track_label($course['track'], $lang)); ?></small>
                            </span>
                        <?php endif; ?>
                        <span class="course-badge"><?php echo h(elevate_track_label($course['track'], $lang)); ?></span>
                    </a>
                    <div class="course-card-body">
                        <div class="course-meta">
                            <span><?php echo h($course['module']); ?></span>
                            <span><?php echo h((string) $course['durationHours']); ?> h</span>
                            <span><?php echo h(elevate_level_label($course['level'], $lang)); ?></span>
                        </div>
                        <h3><a href="/formation/<?php echo h($course['slug']); ?>"><?php echo h($courseTitle); ?></a></h3>
                        <p><?php echo h(elevate_course_summary($course, $lang)); ?></p>
                        <a class="text-link" href="/formation/<?php echo h($course['slug']); ?>"><?php echo $L['accueil']['viewCourse']; ?></a>
                    </div>
                </article>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="section-heading d-flex flex-column flex-md-row justify-content-between align-items-md-end gap-3">
            <div>
                <span class="eyebrow"><?php echo $L['accueil']['pathsEyebrow']; ?></span>
                <h2><?php echo $L['accueil']['pathsTitle']; ?></h2>
            </div>
            <a href="/parcours" class="btn btn-elevate-outline"><?php echo $L['accueil']['allPaths']; ?></a>
        </div>
        <div class="row g-4 mt-2">
            <?php foreach ($featuredPaths as $path): ?>
            <?php
            $pathTitle = elevate_loc($path, 'title', $lang);
            $pathSummary = elevate_loc($path, 'summary', $lang);
            $firstCourse = elevate_course($path['steps'][0] ?? '');
            ?>
            <div class="col-lg-4">
                <article class="path-card">
                    <span class="path-track"><?php echo h(elevate_track_label($path['track'], $lang)); ?></span>
                    <h3><?php echo h($pathTitle); ?></h3>
                    <p><?php echo h($pathSummary); ?></p>
                    <ul class="path-steps">
                        <?php foreach ($path['steps'] as $index => $stepSlug): ?>
                        <?php $stepCourse = elevate_course($stepSlug); ?>
                        <li>
                            <span><?php echo h((string) ($index + 1)); ?></span>
                            <?php if ($stepCourse): ?>
                            <a href="/formation/<?php echo h($stepSlug); ?>"><?php echo h(elevate_course_title($stepCourse, $lang)); ?></a>
                            <?php else: ?>
                            <?php echo h($stepSlug); ?>
                            <?php endif; ?>
                        </li>
                        <?php endforeach; ?>
                    </ul>
                    <div class="path-footer">
                        <span><?php echo h((string) $path['totalHours']); ?> h</span>
                        <a class="text-link" href="<?php echo $firstCourse ? '/formation/' . h($firstCourse['slug']) : '/parcours'; ?>"><?php echo $L['accueil']['startPath']; ?></a>
                    </div>
                </article>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="section section-dark" style="background-image: linear-gradient(135deg, rgba(8, 28, 54, 0.95), rgba(13, 42, 77, 0.9)), url('/assets/images/WhatsApp Image 2026-11-11 at 15.56.36 copy.jpeg'); background-size: cover; background-position: center;">
    <div class="container">
        <div class="row align-items-center g-4">
            <div class="col-lg-7">
                <span class="eyebrow eyebrow-light"><?php echo $L['accueil']['assessmentEyebrow']; ?></span>
                <h2><?php echo $L['accueil']['assessmentTitle']; ?></h2>
                <p><?php echo $isEn
                    ? 'Practice on SAP FI, MM, SD, ABAP and Odoo topics. Results include explanations; they are not official certifications.'
                    : 'Entraînez-vous sur les sujets SAP FI, MM, SD, ABAP et Odoo. Les résultats incluent des explications ; il ne s\'agit pas de certifications officielles.'; ?></p>
            </div>
            <div class="col-lg-5 text-lg-end">
                <a href="/evaluation" class="btn btn-light btn-lg me-2 mb-2"><?php echo $L['accueil']['takeExam']; ?></a>
                <a href="/certifications" class="btn btn-outline-light btn-lg mb-2"><?php echo $L['accueil']['certificationTrack']; ?></a>
            </div>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="row g-4 align-items-center">
            <div class="col-lg-7">
                <span class="eyebrow">IBN Group</span>
                <h2><?php echo $L['accueil']['backedBy']; ?></h2>
                <p><?php echo $isEn
                    ? 'ELEVATE By IBN is the learning platform of IBN Group. Courses are designed around business cases, implementation practices and the realities of SAP and Odoo projects.'
                    : 'ELEVATE By IBN est la plateforme de formation d\'IBN Group. Les cours sont conçus autour de cas métier, de pratiques d\'implémentation et des réalités des projets SAP et Odoo.'; ?></p>
                <div class="d-flex flex-wrap gap-3">
                    <a href="/ibn-group" class="btn btn-elevate"><?php echo $L['accueil']['discoverIbn']; ?></a>
                    <a href="/contact" class="btn btn-elevate-outline"><?php echo $L['accueil']['discussProject']; ?></a>
                </div>
            </div>
            <div class="col-lg-5">
                <div class="contact-panel">
                    <h3><?php echo $L['accueil']['needGuidance']; ?></h3>
                    <p><?php echo $L['accueil']['guidanceText']; ?></p>
                    <a href="/contact" class="text-link"><?php echo $L['accueil']['contactTrainer']; ?></a>
                </div>
            </div>
        </div>
    </div>
</section>

<?php require __DIR__ . '/../includes/footer.php'; ?>
