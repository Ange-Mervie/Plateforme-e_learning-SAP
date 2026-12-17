<?php
declare(strict_types=1);

require_once __DIR__ . '/auth.php';
admin_require_login();

$lang = current_lang();
$L = load_lang($lang);
$isEn = $lang === 'en';
$dbReady = db_available();
$counts = [
    'total' => 0,
    'nouvelle' => 0,
    'affectee' => 0,
    'en_formation' => 0,
];
$latest = [];

if ($dbReady) {
    try {
        $counts['total'] = (int) db()->query('SELECT COUNT(*) FROM demandes_contact')->fetchColumn();
        $stmt = db()->query("SELECT statut, COUNT(*) AS total FROM demandes_contact GROUP BY statut");
        foreach ($stmt->fetchAll() as $row) {
            if (isset($counts[$row['statut']])) {
                $counts[$row['statut']] = (int) $row['total'];
            }
        }
        $latest = db()->query('SELECT id, reference, nom, formation, statut, created_at FROM demandes_contact ORDER BY id DESC LIMIT 6')->fetchAll();
    } catch (Throwable $exception) {
        $dbReady = false;
        error_log('ELEVATE admin dashboard: ' . $exception->getMessage());
    }
}

$adminTitle = $isEn ? 'Dashboard' : 'Tableau de bord';
require __DIR__ . '/_header.php';
?>
<div class="container py-4">
    <div class="admin-page-head">
        <div>
            <span class="eyebrow"><?php echo $isEn ? 'Overview' : 'Vue d’ensemble'; ?></span>
            <h1><?php echo $isEn ? 'Dashboard' : 'Tableau de bord'; ?></h1>
        </div>
        <a href="/admin/demandes" class="btn btn-elevate"><?php echo $isEn ? 'Manage requests' : 'Gérer les demandes'; ?></a>
    </div>

    <?php if (!$dbReady): ?>
    <div class="alert alert-warning" role="alert">
        <?php echo $isEn
            ? 'The database is unavailable. Check database configuration and import database/schema.sql.'
            : 'La base de données est indisponible. Vérifiez la configuration et importez database/schema.sql.'; ?>
    </div>
    <?php endif; ?>

    <div class="admin-stats">
        <div class="admin-stat"><span><?php echo $isEn ? 'Total requests' : 'Demandes totales'; ?></span><strong><?php echo h((string) $counts['total']); ?></strong></div>
        <div class="admin-stat"><span><?php echo $isEn ? 'New' : 'Nouvelles'; ?></span><strong><?php echo h((string) $counts['nouvelle']); ?></strong></div>
        <div class="admin-stat"><span><?php echo $isEn ? 'Assigned' : 'Affectées'; ?></span><strong><?php echo h((string) $counts['affectee']); ?></strong></div>
        <div class="admin-stat"><span><?php echo $isEn ? 'In training' : 'En formation'; ?></span><strong><?php echo h((string) $counts['en_formation']); ?></strong></div>
    </div>

    <div class="admin-panel">
        <div class="admin-panel-head">
            <h2><?php echo $isEn ? 'Latest requests' : 'Dernières demandes'; ?></h2>
            <a href="/admin/demandes"><?php echo $isEn ? 'View all' : 'Tout voir'; ?> →</a>
        </div>
        <?php if (!$latest): ?>
        <p class="admin-empty"><?php echo $isEn ? 'No requests yet.' : 'Aucune demande pour le moment.'; ?></p>
        <?php else: ?>
        <div class="table-responsive">
            <table class="table admin-table align-middle">
                <thead>
                    <tr>
                        <th><?php echo $isEn ? 'Reference' : 'Référence'; ?></th>
                        <th><?php echo $isEn ? 'Candidate' : 'Candidat'; ?></th>
                        <th><?php echo $isEn ? 'Course' : 'Formation'; ?></th>
                        <th><?php echo $isEn ? 'Status' : 'Statut'; ?></th>
                        <th><?php echo $isEn ? 'Date' : 'Date'; ?></th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($latest as $request): ?>
                    <tr>
                        <td><a href="/admin/demandes?id=<?php echo h((string) $request['id']); ?>"><?php echo h($request['reference']); ?></a></td>
                        <td><?php echo h($request['nom']); ?></td>
                        <td><?php echo h($request['formation']); ?></td>
                        <td><span class="status-pill status-<?php echo h($request['statut']); ?>"><?php echo h($L['status'][$request['statut']] ?? $request['statut']); ?></span></td>
                        <td><?php echo h(date('d/m/Y H:i', strtotime((string) $request['created_at']))); ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <?php endif; ?>
    </div>

    <div class="admin-panel">
        <div class="admin-panel-head">
            <h2><?php echo $isEn ? 'Quick links' : 'Accès rapides'; ?></h2>
        </div>
        <div class="admin-quick-links">
            <a href="/admin/demandes"><?php echo $isEn ? 'Training requests' : 'Demandes de formation'; ?></a>
            <a href="/admin/formations"><?php echo $isEn ? 'Catalog overview' : 'Aperçu du catalogue'; ?></a>
            <a href="/sap/catalogue" target="_blank" rel="noopener"><?php echo $isEn ? 'SAP catalog' : 'Catalogue SAP'; ?></a>
            <a href="/odoo/catalogue" target="_blank" rel="noopener"><?php echo $isEn ? 'Odoo catalog' : 'Catalogue Odoo'; ?></a>
        </div>
    </div>
</div>
<?php require __DIR__ . '/_footer.php'; ?>
