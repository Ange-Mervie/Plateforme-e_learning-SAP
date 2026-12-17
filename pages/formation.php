<?php
require_once __DIR__ . '/../config/app.php';
require_once __DIR__ . '/../includes/data.php';

$lang = current_lang();
$isEn = $lang === 'en';
$slug = trim((string) ($_GET['slug'] ?? ''));
$course = $slug !== '' ? elevate_course($slug) : null;

if (!$course) {
    http_response_code(404);
    require __DIR__ . '/404.php';
    exit;
}

$track = (string) $course['track'];
$courseTitle = elevate_course_title($course, $lang);
$pageTitle = $courseTitle;
$pageDescription = elevate_course_summary($course, $lang);
require_once __DIR__ . '/../includes/header.php';

$trainer = elevate_trainer((string) ($course['trainerSlug'] ?? ''));
$exam = elevate_exam_for_slug($course['slug']);
$parcoursList = elevate_parcours_for_course($course['slug']);
$courseImage = elevate_course_image($course);
$objectives = elevate_course_objectives($course, $lang);
$prerequisites = elevate_course_prerequisites($course, $lang);
$contactUrl = '/contact?formation=' . urlencode($course['slug']);
if ($trainer) {
    $contactUrl .= '&formateur=' . urlencode($trainer['slug']);
}
?>
<section class="course-hero">
    <div class="container">
        <nav class="breadcrumb-light" aria-label="Breadcrumb">
            <a href="/"><?php echo h($nav['home']); ?></a>
            <span>/</span>
            <a href="/<?php echo h($course['track']); ?>/catalogue"><?php echo h(elevate_track_label($course['track'], $lang)); ?></a>
            <span>/</span>
            <span><?php echo h($courseTitle); ?></span>
        </nav>
        <div class="row g-5 align-items-center">
            <div class="col-lg-7">
                <div class="d-flex flex-wrap gap-2 mb-3">
                    <span class="hero-pill"><?php echo h($course['module']); ?></span>
                    <span class="hero-pill"><?php echo h(elevate_level_label($course['level'], $lang)); ?></span>
                    <span class="hero-pill"><?php echo h((string) $course['durationHours']); ?> h</span>
                    <?php if (!empty($course['labIncluded'])): ?><span class="hero-pill"><?php echo h($L['formation']['labIncluded']); ?></span><?php endif; ?>
                </div>
                <h1><?php echo h($courseTitle); ?></h1>
                <p class="course-hero-summary"><?php echo h(elevate_course_summary($course, $lang)); ?></p>
                <div class="d-flex flex-wrap gap-3">
                    <a href="<?php echo h($contactUrl); ?>" class="btn btn-elevate btn-lg"><?php echo h($L['formation']['askAboutCourse']); ?></a>
                    <?php if ($exam): ?>
                    <a href="/evaluation?module=<?php echo urlencode($course['slug']); ?>&track=<?php echo h($course['track']); ?>" class="btn btn-elevate-outline btn-lg"><?php echo h($L['formation']['takeMockExam']); ?></a>
                    <?php endif; ?>
                </div>
            </div>
            <div class="col-lg-5">
                <div class="course-hero-visual">
                    <?php if ($courseImage): ?>
                    <img src="<?php echo h($courseImage); ?>" alt="<?php echo h($courseTitle); ?>">
                    <?php else: ?>
                    <span class="course-placeholder course-placeholder-<?php echo h($course['track']); ?>">
                        <strong><?php echo h($course['module']); ?></strong>
                        <small><?php echo h(elevate_track_label($course['track'], $lang)); ?></small>
                    </span>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="section pt-4">
    <div class="container">
        <div class="row g-5">
            <div class="col-lg-8">
                <div class="content-card">
                    <h2><?php echo h($L['formation']['courseObjectives']); ?></h2>
                    <ul class="check-list">
                        <?php foreach ($objectives as $objective): ?>
                        <li><?php echo h($objective); ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>

                <?php if ($prerequisites): ?>
                <div class="content-card">
                    <h2><?php echo h($L['formation']['prerequisites']); ?></h2>
                    <ul class="check-list check-list-neutral">
                        <?php foreach ($prerequisites as $prerequisite): ?>
                        <li><?php echo h($prerequisite); ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
                <?php endif; ?>

                <div class="content-card">
                    <h2><?php echo h($L['formation']['program']); ?></h2>
                    <?php foreach ($course['sections'] as $sectionIndex => $section): ?>
                    <div class="program-section">
                        <h3>
                            <span><?php echo h((string) ($sectionIndex + 1)); ?></span>
                            <?php echo h(elevate_loc($section, 'title', $lang)); ?>
                        </h3>
                        <ul class="lesson-list">
                            <?php foreach ($section['lessons'] as $lesson): ?>
                            <li>
                                <span><?php echo h(elevate_loc($lesson, 'title', $lang)); ?></span>
                                <small><?php echo h((string) $lesson['minutes']); ?> min</small>
                            </li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                    <?php endforeach; ?>
                </div>

                <?php if ($parcoursList): ?>
                <div class="content-card">
                    <h2><?php echo h($L['formation']['partOfPaths']); ?></h2>
                    <div class="row g-3">
                        <?php foreach ($parcoursList as $path): ?>
                        <div class="col-md-6">
                            <a class="related-link" href="/parcours?track=<?php echo h($path['track']); ?>">
                                <strong><?php echo h(elevate_loc($path, 'title', $lang)); ?></strong>
                                <span><?php echo h((string) $path['totalHours']); ?> h · <?php echo h(elevate_track_label($path['track'], $lang)); ?></span>
                            </a>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
                <?php endif; ?>
            </div>

            <div class="col-lg-4">
                <aside class="course-sidebar">
                    <div class="course-sidebar-card">
                        <h2><?php echo h($L['formation']['atAGlance']); ?></h2>
                        <dl>
                            <div><dt><?php echo h($L['formation']['trackLabel']); ?></dt><dd><?php echo h(elevate_track_label($course['track'], $lang)); ?></dd></div>
                            <div><dt><?php echo h($L['formation']['moduleLabel']); ?></dt><dd><?php echo h($course['module']); ?></dd></div>
                            <div><dt><?php echo h($L['formation']['levelLabel']); ?></dt><dd><?php echo h(elevate_level_label($course['level'], $lang)); ?></dd></div>
                            <div><dt><?php echo h($L['formation']['durationLabel']); ?></dt><dd><?php echo h((string) $course['durationHours']); ?> h</dd></div>
                            <div><dt><?php echo h($L['formation']['labLabel']); ?></dt><dd><?php echo !empty($course['labIncluded']) ? h($L['formation']['included']) : h($L['formation']['optional']); ?></dd></div>
                        </dl>
                        <?php if ($trainer): ?>
                        <div class="sidebar-trainer">
                            <img src="<?php echo h($trainer['photo']); ?>" alt="<?php echo h($trainer['name']); ?>" loading="lazy">
                            <div>
                                <span><?php echo h($L['formation']['trainerLabel']); ?></span>
                                <strong><?php echo h($trainer['name']); ?></strong>
                                <small><?php echo h($isEn ? ($trainer['titleEn'] ?? $trainer['title']) : $trainer['title']); ?></small>
                            </div>
                        </div>
                        <?php endif; ?>
                        <a href="<?php echo h($contactUrl); ?>" class="btn btn-elevate w-100"><?php echo h($L['formation']['contactTrainer']); ?></a>
                        <p class="small-text mt-3"><?php echo h($L['formation']['noPriceOnline']); ?></p>
                    </div>
                    <?php if ($exam): ?>
                    <div class="course-sidebar-card course-sidebar-accent">
                        <h2><?php echo h($L['formation']['testYourself']); ?></h2>
                        <p><?php echo h($L['formation']['testYourselfDesc']); ?></p>
                        <a href="/evaluation?module=<?php echo urlencode($course['slug']); ?>&track=<?php echo h($course['track']); ?>" class="btn btn-light w-100"><?php echo h($L['formation']['startMockExam']); ?></a>
                    </div>
                    <?php endif; ?>
                </aside>
            </div>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
