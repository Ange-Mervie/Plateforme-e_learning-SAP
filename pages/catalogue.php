<?php
require_once __DIR__ . '/../config/app.php';
require_once __DIR__ . '/../includes/data.php';

$lang = current_lang();
$isEn = $lang === 'en';
$L = load_lang($lang);
$query = trim((string) ($_GET['q'] ?? ''));
$trackParam = isset($_GET['track']) ? (string) $_GET['track'] : '';
$track = $trackParam === 'odoo' ? 'odoo' : 'sap';
if ($trackParam !== 'sap' && $trackParam !== 'odoo' && $query !== '' && stripos($query, 'odoo') !== false) {
    $track = 'odoo';
}
$pageTitle = $L['catalogue']['title'];
$pageDescription = $L['catalogue']['subtitle'];

require_once __DIR__ . '/../includes/header.php';

$rawFamilies = $_GET['families'] ?? [];
if (!is_array($rawFamilies)) {
    $rawFamilies = explode(',', (string) $rawFamilies);
}
$selectedFamilies = array_values(array_filter(array_map('strval', $rawFamilies)));
$rawLevels = $_GET['levels'] ?? [];
if (!is_array($rawLevels)) {
    $rawLevels = explode(',', (string) $rawLevels);
}
$selectedLevels = array_values(array_filter(array_map('strval', $rawLevels)));
$labOnly = isset($_GET['lab']) && $_GET['lab'] !== '';
$trainerSlug = trim((string) ($_GET['trainer'] ?? ''));
$sort = (string) ($_GET['sort'] ?? 'relevance');

$trackCourses = elevate_courses_by_track($track);
$familyOptions = [];
foreach ($trackCourses as $course) {
    $familyOptions[$course['family']] = elevate_family_label($course['family'], $lang);
}
asort($familyOptions);
$levelOptions = [];
foreach ($trackCourses as $course) {
    $levelOptions[$course['level']] = elevate_level_label($course['level'], $lang);
}

$filtered = array_values(array_filter($trackCourses, static function (array $course) use ($query, $selectedFamilies, $selectedLevels, $labOnly, $trainerSlug): bool {
    if ($query !== '') {
        $haystack = implode(' ', [
            $course['title'] ?? '',
            $course['titleEn'] ?? '',
            $course['summary'] ?? '',
            $course['summaryEn'] ?? '',
            $course['module'] ?? '',
        ]);
        if (stripos($haystack, $query) === false) {
            return false;
        }
    }
    if ($selectedFamilies && !in_array($course['family'], $selectedFamilies, true)) {
        return false;
    }
    if ($selectedLevels && !in_array($course['level'], $selectedLevels, true)) {
        return false;
    }
    if ($labOnly && empty($course['labIncluded'])) {
        return false;
    }
    if ($trainerSlug !== '' && ($course['trainerSlug'] ?? '') !== $trainerSlug) {
        return false;
    }
    return true;
}));

usort($filtered, static function (array $a, array $b) use ($sort, $lang): int {
    if ($sort === 'duration') {
        return ($a['durationHours'] ?? 0) <=> ($b['durationHours'] ?? 0);
    }
    if ($sort === 'level') {
        return strcmp($a['level'] ?? '', $b['level'] ?? '');
    }
    return strcmp(elevate_course_title($a, $lang), elevate_course_title($b, $lang));
});

$selectedTrainer = $trainerSlug !== '' ? elevate_trainer($trainerSlug) : null;
$resetUrl = '/catalogue?track=' . $track;

// Track-specific hero background images
$heroBgImage = $track === 'odoo' 
    ? '/assets/images/hero-certifications.jpg' 
    : '/assets/images/hero-catalogue.jpg';
?>
<section class="page-hero page-hero-catalogue" style="background-image: linear-gradient(135deg, rgba(8, 28, 54, 0.92), rgba(13, 42, 77, 0.88)), url('<?php echo h($heroBgImage); ?>'); background-size: cover; background-position: center;">
    <div class="container">
        <nav class="breadcrumb-light" aria-label="Breadcrumb">
            <a href="/"><?php echo h($L['nav']['home']); ?></a>
            <span>/</span>
            <span><?php echo h($L['catalogue']['title']); ?></span>
        </nav>
        <div class="d-flex flex-column flex-lg-row justify-content-between align-items-lg-end gap-4">
            <div>
                <span class="eyebrow eyebrow-light"><?php echo h(elevate_track_label($track, $lang)); ?></span>
                <h1><?php echo h($L['catalogue']['title']); ?></h1>
                <p><?php echo h($L['catalogue']['subtitle']); ?></p>
            </div>
            <div class="track-switch" role="group" aria-label="<?php echo $L['catalogue']['trackLabel']; ?>">
                <a href="/sap/catalogue" class="<?php echo $track === 'sap' ? 'active' : ''; ?>"><?php echo h($L['nav']['sapTraining']); ?></a>
                <a href="/odoo/catalogue" class="<?php echo $track === 'odoo' ? 'active' : ''; ?>"><?php echo h($L['nav']['odooTraining']); ?></a>
            </div>
        </div>
    </div>
</section>

<section class="section pt-4">
    <div class="container">
        <form id="catalogue-filters" method="get" action="/catalogue">
            <input type="hidden" name="track" value="<?php echo h($track); ?>">
            <?php if ($trainerSlug !== ''): ?>
            <input type="hidden" name="trainer" value="<?php echo h($trainerSlug); ?>">
            <?php endif; ?>
            <div class="catalogue-layout">
                <aside class="catalogue-sidebar">
                    <div class="filter-head">
                        <h2><?php echo h($L['catalogue']['filters']); ?></h2>
                        <a href="<?php echo h($resetUrl); ?>"><?php echo h($L['catalogue']['reset']); ?></a>
                    </div>

                    <?php if ($selectedTrainer): ?>
                    <div class="filter-note">
                        <span><?php echo h($L['catalogue']['trainer']); ?></span>
                        <strong><?php echo h($selectedTrainer['name']); ?></strong>
                        <a href="<?php echo h($resetUrl); ?>" aria-label="<?php echo h($L['catalogue']['removeTrainerFilter']); ?>">×</a>
                    </div>
                    <?php endif; ?>

                    <fieldset class="filter-group">
                        <legend><?php echo h($L['catalogue']['family']); ?></legend>
                        <?php foreach ($familyOptions as $familyId => $familyLabel): ?>
                        <label class="filter-option">
                            <input type="checkbox" name="families[]" value="<?php echo h($familyId); ?>" <?php echo in_array($familyId, $selectedFamilies, true) ? 'checked' : ''; ?> data-auto-submit>
                            <span><?php echo h($familyLabel); ?></span>
                        </label>
                        <?php endforeach; ?>
                    </fieldset>

                    <fieldset class="filter-group">
                        <legend><?php echo h($L['catalogue']['level']); ?></legend>
                        <?php foreach ($levelOptions as $levelId => $levelLabel): ?>
                        <label class="filter-option">
                            <input type="checkbox" name="levels[]" value="<?php echo h($levelId); ?>" <?php echo in_array($levelId, $selectedLevels, true) ? 'checked' : ''; ?> data-auto-submit>
                            <span><?php echo h($levelLabel); ?></span>
                        </label>
                        <?php endforeach; ?>
                    </fieldset>

                    <fieldset class="filter-group">
                        <legend><?php echo h($L['catalogue']['practicalOptions']); ?></legend>
                        <label class="filter-option">
                            <input type="checkbox" name="lab" value="1" <?php echo $labOnly ? 'checked' : ''; ?> data-auto-submit>
                            <span><?php echo h($L['catalogue']['labIncluded']); ?></span>
                        </label>
                    </fieldset>
                </aside>

                <div class="catalogue-content">
                    <div class="catalogue-toolbar">
                        <div class="catalogue-search">
                            <label class="visually-hidden" for="catalogue-q"><?php echo h($L['catalogue']['searchLabel']); ?></label>
                            <input id="catalogue-q" type="search" name="q" value="<?php echo h($query); ?>" placeholder="<?php echo h($L['catalogue']['searchPlaceholder']); ?>">
                            <button type="submit" class="btn btn-elevate"><?php echo h($L['catalogue']['searchButton']); ?></button>
                        </div>
                        <div class="catalogue-sort">
                            <label for="catalogue-sort"><?php echo h($L['catalogue']['sortLabel']); ?></label>
                            <select id="catalogue-sort" name="sort" data-auto-submit>
                                <option value="relevance" <?php echo $sort === 'relevance' ? 'selected' : ''; ?>><?php echo h($L['catalogue']['sortTitle']); ?></option>
                                <option value="duration" <?php echo $sort === 'duration' ? 'selected' : ''; ?>><?php echo h($L['catalogue']['sortDuration']); ?></option>
                                <option value="level" <?php echo $sort === 'level' ? 'selected' : ''; ?>><?php echo h($L['catalogue']['sortLevel']); ?></option>
                            </select>
                        </div>
                    </div>

                    <p class="catalogue-count"><strong><?php echo h((string) count($filtered)); ?></strong> <?php echo h($L['catalogue']['results']); ?></p>

                    <?php if (!$filtered): ?>
                    <div class="empty-state">
                        <h2><?php echo h($L['catalogue']['emptyTitle']); ?></h2>
                        <p><?php echo h($L['catalogue']['emptyText']); ?></p>
                        <a href="<?php echo h($resetUrl); ?>" class="btn btn-elevate"><?php echo h($L['catalogue']['resetFilters']); ?></a>
                    </div>
                    <?php else: ?>
                    <div class="row g-4">
                        <?php foreach ($filtered as $course): ?>
                        <?php
                        $courseTitle = elevate_course_title($course, $lang);
                        $courseImage = elevate_course_image($course);
                        $trainer = elevate_trainer((string) ($course['trainerSlug'] ?? ''));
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
                                    <?php if ($trainer): ?>
                                    <p class="course-trainer"><?php echo h($L['catalogue']['withTrainer']); ?> <?php echo h($trainer['name']); ?></p>
                                    <?php endif; ?>
                                    <a class="text-link" href="/formation/<?php echo h($course['slug']); ?>"><?php echo h($L['catalogue']['discover']); ?> →</a>
                                </div>
                            </article>
                        </div>
                        <?php endforeach; ?>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </form>
    </div>
</section>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
