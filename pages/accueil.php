<?php
require_once __DIR__ . '/../config/app.php';
require_once __DIR__ . '/../includes/data.php';

$appName = app_config()['app_name'];
$lang = current_lang();
$isEn = $lang === 'en';
$pageTitle = $appName;
$pageDescription = $isEn
    ? 'Practical SAP and Odoo training with business cases, learning paths, trainer support and free mock exams.'
    : 'Formations pratiques SAP et Odoo avec cas métier, parcours structurés, accompagnement formateur et examens blancs gratuits.';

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
        'title' => $isEn ? 'SAP Functional' : 'SAP Fonctionnel',
        'text' => $isEn
            ? 'Finance, logistics, production and HR: the business modules that drive SAP processes.'
            : 'Finance, logistique, production et RH : les modules métier qui pilotent les processus SAP.',
        'url' => '/catalogue?track=sap&families=finance,logistique,production,rh',
        'tag' => 'FI · CO · MM · SD · PP · HCM',
    ],
    [
        'title' => $isEn ? 'SAP Technical' : 'SAP Technique',
        'text' => $isEn
            ? 'ABAP, Basis, and Fiori: architecture, development and operations of SAP solutions.'
            : 'ABAP, Basis and Fiori: architecture, développement et exploitation des solutions SAP.',
        'url' => '/catalogue?track=sap&families=technique,plateforme',
        'tag' => 'ABAP · BASIS · Fiori',
    ],
    [
        'title' => $isEn ? 'Data & Analytics' : 'Data & Analytics',
        'text' => $isEn
            ? 'BI, Analytics Cloud and business AI: modeling, reporting and data-driven decisions.'
            : 'BI, Analytics Cloud et Business AI : modélisation, reporting et décisions guidées par les données.',
        'url' => '/catalogue?track=sap&families=donnees',
        'tag' => 'BI · HANA · AI',
    ],
    [
        'title' => $isEn ? 'Odoo Business Apps' : 'Applications Odoo',
        'text' => $isEn
            ? 'Accounting, sales, purchasing, inventory, manufacturing and technical customization.'
            : 'Comptabilité, ventes, achats, inventaire, fabrication et personnalisation technique.',
        'url' => '/catalogue?track=odoo',
        'tag' => 'Accounting · Sales · MRP',
    ],
];
?>
<section class="home-hero" style="background-image: linear-gradient(135deg, rgba(8, 28, 54, 0.92), rgba(13, 42, 77, 0.88)), url('/assets/images/hero-catalogue.jpg');">
    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-lg-6">
                <span class="eyebrow"><?php echo $isEn ? 'Training platform · IBN Group' : 'Plateforme de formation · IBN Group'; ?></span>
                <h1 class="home-hero-title">
                    <?php echo $isEn ? 'Build practical SAP and Odoo skills for real projects.' : 'Développez des compétences SAP et Odoo utiles sur de vrais projets.'; ?>
                </h1>
                <p class="home-hero-text">
                    <?php echo $isEn
                        ? 'Structured courses, business cases, guided labs and trainer support to prepare your next professional step  without invented promises.'
                        : 'Des cours structurés, des cas métier, des labs guidés et un accompagnement formateur pour préparer votre prochaine étape professionnelle sans promesse trompeuse.'; ?>
                </p>
                <form class="hero-search" action="/catalogue" method="get" role="search">
                    <label class="visually-hidden" for="home-search"><?php echo $isEn ? 'Search for a course' : 'Rechercher une formation'; ?></label>
                    <input id="home-search" type="search" name="q" placeholder="<?php echo $isEn ? 'Search: FI, MM, SD, ABAP, Odoo…' : 'Rechercher : FI, MM, SD, ABAP, Odoo…'; ?>">
                    <button type="submit" class="btn btn-elevate"><?php echo $isEn ? 'Search' : 'Rechercher'; ?></button>
                </form>
                <div class="d-flex flex-wrap gap-3 mt-4">
                    <a href="/catalogue" class="btn btn-elevate btn-lg"><?php echo $isEn ? 'Explore courses' : 'Explorer les formations'; ?></a>
                    <a href="/parcours" class="btn btn-elevate-outline btn-lg"><?php echo $isEn ? 'View learning paths' : 'Voir les parcours'; ?></a>
                </div>
                <div class="hero-points">
                    <span><?php echo $isEn ? 'Business cases' : 'Cas métier'; ?></span>
                    <span><?php echo $isEn ? 'Guided labs' : 'Labs guidés'; ?></span>
                    <span><?php echo $isEn ? 'Bilingual FR/EN' : 'Bilingue FR/EN'; ?></span>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="hero-visual" aria-hidden="true">
                    <div class="hero-visual-card hero-visual-card-main">
                        <span class="hero-visual-label">ELEVATE</span>
                        <strong><?php echo $isEn ? 'SAP & Odoo learning' : 'Apprentissage SAP & Odoo'; ?></strong>
                        <div class="hero-progress"><span></span></div>
                        <small><?php echo $isEn ? 'Courses, labs and mock exams' : 'Cours, labs et examens blancs'; ?></small>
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
            <div><strong><?php echo h((string) $countCourses); ?></strong><span><?php echo $isEn ? 'courses in the catalog' : 'formations au catalogue'; ?></span></div>
            <div><strong><?php echo h((string) $countPaths); ?></strong><span><?php echo $isEn ? 'structured learning paths' : 'parcours structurés'; ?></span></div>
            <div><strong><?php echo h((string) $countTrainers); ?></strong><span><?php echo $isEn ? 'trainers in the team' : 'formateurs dans l’équipe'; ?></span></div>
            <div><strong><?php echo h((string) $countExams); ?></strong><span><?php echo $isEn ? 'free mock exams' : 'examens blancs gratuits'; ?></span></div>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="section-heading text-center">
            <span class="eyebrow"><?php echo $isEn ? 'Learning areas' : 'Domaines de formation'; ?></span>
            <h2><?php echo $isEn ? 'Find the right SAP or Odoo path' : 'Trouvez le parcours SAP ou Odoo adapté'; ?></h2>
            <p><?php echo $isEn ? 'Choose a domain, then refine by level, duration and lab availability.' : 'Choisissez un domaine, puis affinez par niveau, durée et disponibilité des labs.'; ?></p>
        </div>
        <div class="row g-4 mt-2">
            <?php foreach ($domains as $domain): ?>
            <div class="col-md-6 col-xl-3">
                <a class="domain-card" href="<?php echo h($domain['url']); ?>">
                    <span class="domain-tag"><?php echo h($domain['tag']); ?></span>
                    <h3><?php echo h($domain['title']); ?></h3>
                    <p><?php echo h($domain['text']); ?></p>
                    <span class="domain-link"><?php echo $isEn ? 'Explore courses' : 'Découvrir les formations'; ?> →</span>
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
                <span class="eyebrow"><?php echo $isEn ? 'Catalog highlights' : 'Sélection du catalogue'; ?></span>
                <h2><?php echo $isEn ? 'Courses to start with' : 'Formations pour commencer'; ?></h2>
            </div>
            <a href="/catalogue" class="btn btn-elevate-outline"><?php echo $isEn ? 'View all courses' : 'Voir tout le catalogue'; ?> →</a>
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
                        <a class="text-link" href="/formation/<?php echo h($course['slug']); ?>"><?php echo $isEn ? 'View course' : 'Voir la formation'; ?> →</a>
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
                <span class="eyebrow"><?php echo $isEn ? 'Structured journeys' : 'Parcours structurés'; ?></span>
                <h2><?php echo $isEn ? 'Learn in a logical order' : 'Apprenez dans un ordre logique'; ?></h2>
            </div>
            <a href="/parcours" class="btn btn-elevate-outline"><?php echo $isEn ? 'All learning paths' : 'Tous les parcours'; ?> →</a>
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
                        <a class="text-link" href="<?php echo $firstCourse ? '/formation/' . h($firstCourse['slug']) : '/parcours'; ?>"><?php echo $isEn ? 'Start the path' : 'Commencer le parcours'; ?> →</a>
                    </div>
                </article>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="section section-dark">
    <div class="container">
        <div class="row align-items-center g-4">
            <div class="col-lg-7">
                <span class="eyebrow eyebrow-light"><?php echo $isEn ? 'Assess your level' : 'Évaluez votre niveau'; ?></span>
                <h2><?php echo $isEn ? 'Free mock exams, with no account required.' : 'Des examens blancs gratuits, sans création de compte.'; ?></h2>
                <p><?php echo $isEn
                    ? 'Practice on SAP FI, MM, SD, ABAP and Odoo topics. Results include explanations; they are not official certifications.'
                    : 'Entraînez-vous sur les sujets SAP FI, MM, SD, ABAP et Odoo. Les résultats incluent des explications ; il ne s’agit pas de certifications officielles.'; ?></p>
            </div>
            <div class="col-lg-5 text-lg-end">
                <a href="/evaluation" class="btn btn-light btn-lg me-2 mb-2"><?php echo $isEn ? 'Take a mock exam' : 'Passer un examen blanc'; ?></a>
                <a href="/certifications" class="btn btn-outline-light btn-lg mb-2"><?php echo $isEn ? 'Certification track' : 'Parcours certification'; ?></a>
            </div>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="row g-4 align-items-center">
            <div class="col-lg-7">
                <span class="eyebrow">IBN Group</span>
                <h2><?php echo $isEn ? 'Training backed by an SAP consulting firm.' : 'Une formation adossée à un cabinet de conseil SAP.'; ?></h2>
                <p><?php echo $isEn
                    ? 'ELEVATE By IBN is the learning platform of IBN Group. Courses are designed around business cases, implementation practices and the realities of SAP and Odoo projects.'
                    : 'ELEVATE By IBN est la plateforme de formation d’IBN Group. Les cours sont conçus autour de cas métier, de pratiques d’implémentation et des réalités des projets SAP et Odoo.'; ?></p>
                <div class="d-flex flex-wrap gap-3">
                    <a href="/ibn-group" class="btn btn-elevate"><?php echo $isEn ? 'Discover IBN Group' : 'Découvrir IBN Group'; ?></a>
                    <a href="/contact" class="btn btn-elevate-outline"><?php echo $isEn ? 'Discuss your project' : 'Parler de votre projet'; ?></a>
                </div>
            </div>
            <div class="col-lg-5">
                <div class="contact-panel">
                    <h3><?php echo $isEn ? 'Need guidance?' : 'Besoin d’être guidé ?'; ?></h3>
                    <p><?php echo $isEn ? 'Tell us your level and goal. We will point you to the most relevant course or learning path.' : 'Indiquez votre niveau et votre objectif. Nous vous orientons vers la formation ou le parcours le plus pertinent.'; ?></p>
                    <a href="/contact" class="text-link"><?php echo $isEn ? 'Contact a trainer' : 'Contacter un formateur'; ?> →</a>
                </div>
            </div>
        </div>
    </div>
</section>

<?php require __DIR__ . '/../includes/footer.php'; ?>
