<?php
require_once __DIR__ . '/../config/app.php';
require_once __DIR__ . '/../includes/data.php';

$lang = current_lang();
$isEn = $lang === 'en';
$L = load_lang($lang);
$track = isset($_GET['track']) && $_GET['track'] === 'odoo' ? 'odoo' : 'sap';
$pageTitle = $L['formateurs']['title'];
$pageDescription = $L['formateurs']['subtitle'];

require_once __DIR__ . '/../includes/header.php';
$trainers = elevate_trainers();
?>
<section class="page-hero page-hero-trainers" style="background-image: linear-gradient(135deg, rgba(8, 28, 54, 0.92), rgba(13, 42, 77, 0.88)), url('/assets/images/ibn-group-team.jpeg'); background-size: cover; background-position: center;">
    <div class="container">
        <nav class="breadcrumb-light" aria-label="Breadcrumb">
            <a href="/"><?php echo h($nav['home']); ?></a>
            <span>/</span>
            <span><?php echo h($L['nav']['formateurs']); ?></span>
        </nav>
        <div class="d-flex flex-column flex-lg-row justify-content-between align-items-lg-end gap-4">
            <div>
                <span class="eyebrow eyebrow-light"><?php echo h(elevate_track_label($track, $lang)); ?></span>
                <h1><?php echo h($L['formateurs']['title']); ?></h1>
                <p><?php echo h($L['formateurs']['subtitle']); ?></p>
            </div>
            <div class="track-switch" role="group" aria-label="<?php echo $L['catalogue']['trackLabel']; ?>">
                <a href="/sap/formateurs" class="<?php echo $track === 'sap' ? 'active' : ''; ?>"><?php echo h($L['nav']['sapTraining']); ?></a>
                <a href="/odoo/formateurs" class="<?php echo $track === 'odoo' ? 'active' : ''; ?>"><?php echo h($L['nav']['odooTraining']); ?></a>
            </div>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="row g-4">
            <?php foreach ($trainers as $trainer): ?>
            <?php
            $trainerTitle = $isEn ? ($trainer['titleEn'] ?? $trainer['title']) : $trainer['title'];
            $trainerBio = $isEn ? ($trainer['bioEn'] ?? $trainer['bio']) : $trainer['bio'];
            $trainerCourses = array_values(array_filter(array_map('elevate_course', $trainer['courseSlugs'])));
            ?>
            <div class="col-lg-4">
                <article class="trainer-card">
                    <div class="trainer-photo">
                        <img src="<?php echo h($trainer['photo']); ?>" alt="<?php echo h($trainer['name']); ?>" loading="lazy">
                        <span><?php echo h($L['formateurs']['trainerBadge']); ?></span>
                    </div>
                    <div class="trainer-body">
                        <h2><?php echo h($trainer['name']); ?></h2>
                        <p class="trainer-role"><?php echo h($trainerTitle); ?></p>
                        <p><?php echo h($trainerBio); ?></p>
                        <div class="tag-list">
                            <?php foreach ($trainer['specialties'] as $specialty): ?>
                            <span><?php echo h($specialty); ?></span>
                            <?php endforeach; ?>
                        </div>
                        <h3 class="trainer-courses-title"><?php echo h($L['formateurs']['coursesLabel']); ?></h3>
                        <ul class="trainer-course-list">
                            <?php foreach ($trainerCourses as $course): ?>
                            <li><a href="/formation/<?php echo h($course['slug']); ?>"><?php echo h(elevate_course_title($course, $lang)); ?></a></li>
                            <?php endforeach; ?>
                        </ul>
                        <div class="d-grid gap-2 mt-3">
                            <a href="/contact?formateur=<?php echo urlencode($trainer['slug']); ?>" class="btn btn-elevate"><?php echo h($L['formateurs']['contactTrainer']); ?></a>
                            <a href="/catalogue?track=<?php echo h($track); ?>&trainer=<?php echo urlencode($trainer['slug']); ?>" class="btn btn-elevate-outline"><?php echo h($L['formateurs']['viewCourses']); ?></a>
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
                <h2><?php echo h($L['formateurs']['expertTitle']); ?></h2>
                <p><?php echo h($L['formateurs']['expertText']); ?></p>
            </div>
            <a href="/contact" class="btn btn-elevate btn-lg"><?php echo h($L['formateurs']['proposeCourse']); ?></a>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
