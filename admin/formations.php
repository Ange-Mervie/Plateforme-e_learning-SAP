<?php
declare(strict_types=1);

require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/../includes/data.php';
admin_require_login();

$lang = current_lang();
$L = load_lang($lang);
$isEn = $lang === 'en';
$track = isset($_GET['track']) && $_GET['track'] === 'odoo' ? 'odoo' : 'sap';
$courses = elevate_courses_by_track($track);

$adminTitle = $isEn ? 'Courses' : 'Formations';
require __DIR__ . '/_header.php';
?>
<div class="container py-4">
    <div class="admin-page-head">
        <div>
            <span class="eyebrow"><?php echo $isEn ? 'Catalog' : 'Catalogue'; ?></span>
            <h1><?php echo $isEn ? 'Courses' : 'Formations'; ?></h1>
            <p><?php echo $isEn ? 'Reference catalog used by the public site. No price is stored or displayed.' : 'Catalogue de référence utilisé par le site public. Aucun prix n’est stocké ni affiché.'; ?></p>
        </div>
        <div class="track-switch track-switch-dark">
            <a href="/admin/formations?track=sap" class="<?php echo $track === 'sap' ? 'active' : ''; ?>">SAP</a>
            <a href="/admin/formations?track=odoo" class="<?php echo $track === 'odoo' ? 'active' : ''; ?>">Odoo</a>
        </div>
    </div>

    <div class="admin-panel">
        <div class="admin-panel-head">
            <h2><?php echo h(elevate_track_label($track, $lang)); ?> · <?php echo h((string) count($courses)); ?></h2>
            <a href="/<?php echo h($track); ?>/catalogue" target="_blank" rel="noopener"><?php echo $isEn ? 'Open public catalog' : 'Ouvrir le catalogue public'; ?></a>
        </div>
        <div class="table-responsive">
            <table class="table admin-table align-middle">
                <thead>
                    <tr>
                        <th><?php echo $isEn ? 'Module' : 'Module'; ?></th>
                        <th><?php echo $isEn ? 'Course' : 'Formation'; ?></th>
                        <th><?php echo $isEn ? 'Family' : 'Famille'; ?></th>
                        <th><?php echo $isEn ? 'Level' : 'Niveau'; ?></th>
                        <th><?php echo $isEn ? 'Duration' : 'Durée'; ?></th>
                        <th><?php echo $isEn ? 'Trainer' : 'Formateur'; ?></th>
                        <th><?php echo $isEn ? 'Lab' : 'Lab'; ?></th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($courses as $course): ?>
                    <?php $trainer = elevate_trainer((string) ($course['trainerSlug'] ?? '')); ?>
                    <tr>
                        <td><strong><?php echo h($course['module']); ?></strong></td>
                        <td><?php echo h(elevate_course_title($course, $lang)); ?></td>
                        <td><?php echo h(elevate_family_label($course['family'], $lang)); ?></td>
                        <td><?php echo h(elevate_level_label($course['level'], $lang)); ?></td>
                        <td><?php echo h((string) $course['durationHours']); ?> h</td>
                        <td><?php echo h($trainer['name'] ?? '—'); ?></td>
                        <td><?php echo !empty($course['labIncluded']) ? ($isEn ? 'Yes' : 'Oui') : '—'; ?></td>
                        <td><a href="/formation/<?php echo h($course['slug']); ?>" target="_blank" rel="noopener"><?php echo $isEn ? 'View' : 'Voir'; ?></a></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?php require __DIR__ . '/_footer.php'; ?>
