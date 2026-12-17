<?php
declare(strict_types=1);

require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/../includes/data.php';
admin_require_login();

$lang = current_lang();
$L = load_lang($lang);
$isEn = $lang === 'en';
$dbReady = db_available();
$trainers = elevate_trainers();
$statuses = array_keys($L['status']);
$detailId = isset($_GET['id']) ? (int) $_GET['id'] : 0;
$saved = isset($_GET['saved']);
$error = '';

if ($dbReady && ($_SERVER['REQUEST_METHOD'] ?? '') === 'POST') {
    $token = (string) ($_POST['csrf_token'] ?? '');
    $requestId = (int) ($_POST['id'] ?? 0);
    $statut = (string) ($_POST['statut'] ?? '');
    $assignedTrainer = (string) ($_POST['assigned_trainer'] ?? '');
    $internalComment = trim((string) ($_POST['internal_comment'] ?? ''));

    if (!verify_csrf($token)) {
        $error = $isEn ? 'Session expired. Please try again.' : 'Session expirée. Veuillez réessayer.';
    } elseif ($requestId <= 0 || !in_array($statut, $statuses, true)) {
        $error = $isEn ? 'Invalid update data.' : 'Données de mise à jour invalides.';
    } else {
        if ($assignedTrainer !== '' && !elevate_trainer($assignedTrainer)) {
            $assignedTrainer = '';
        }
        try {
            $stmt = db()->prepare('UPDATE demandes_contact SET statut = :statut, assigned_trainer = :assigned_trainer, internal_comment = :internal_comment, updated_at = NOW() WHERE id = :id');
            $stmt->execute([
                'statut' => $statut,
                'assigned_trainer' => $assignedTrainer !== '' ? $assignedTrainer : null,
                'internal_comment' => $internalComment !== '' ? $internalComment : null,
                'id' => $requestId,
            ]);
            redirect('/admin/demandes?id=' . $requestId . '&saved=1');
        } catch (Throwable $exception) {
            error_log('ELEVATE admin request update: ' . $exception->getMessage());
            $error = $isEn ? 'The update could not be saved.' : 'La mise à jour n’a pas pu être enregistrée.';
        }
    }
}

$detail = null;
if ($dbReady && $detailId > 0) {
    try {
        $stmt = db()->prepare('SELECT * FROM demandes_contact WHERE id = :id LIMIT 1');
        $stmt->execute(['id' => $detailId]);
        $detail = $stmt->fetch() ?: null;
    } catch (Throwable $exception) {
        error_log('ELEVATE admin request detail: ' . $exception->getMessage());
        $dbReady = false;
    }
}

$statusFilter = (string) ($_GET['status'] ?? '');
if (!in_array($statusFilter, $statuses, true)) {
    $statusFilter = '';
}
$search = trim((string) ($_GET['q'] ?? ''));
$requests = [];
if ($dbReady && !$detail) {
    try {
        $where = [];
        $params = [];
        if ($statusFilter !== '') {
            $where[] = 'statut = :statut';
            $params['statut'] = $statusFilter;
        }
        if ($search !== '') {
            $where[] = '(reference LIKE :search OR nom LIKE :search OR email LIKE :search OR formation LIKE :search)';
            $params['search'] = '%' . $search . '%';
        }
        $sql = 'SELECT * FROM demandes_contact';
        if ($where) {
            $sql .= ' WHERE ' . implode(' AND ', $where);
        }
        $sql .= ' ORDER BY id DESC LIMIT 100';
        $stmt = db()->prepare($sql);
        $stmt->execute($params);
        $requests = $stmt->fetchAll();
    } catch (Throwable $exception) {
        error_log('ELEVATE admin request list: ' . $exception->getMessage());
        $dbReady = false;
    }
}

$adminTitle = $isEn ? 'Training requests' : 'Demandes de formation';
require __DIR__ . '/_header.php';
?>
<div class="container py-4">
    <div class="admin-page-head">
        <div>
            <span class="eyebrow"><?php echo $isEn ? 'Requests' : 'Demandes'; ?></span>
            <h1><?php echo $isEn ? 'Training requests' : 'Demandes de formation'; ?></h1>
            <p><?php echo $isEn ? 'Review candidate requests, assign a trainer and update the status.' : 'Consultez les demandes, affectez un formateur et mettez à jour le statut.'; ?></p>
        </div>
        <?php if ($detail): ?><a href="/admin/demandes" class="btn btn-elevate-outline"><?php echo $isEn ? 'Back to list' : 'Retour à la liste'; ?></a><?php endif; ?>
    </div>

    <?php if (!$dbReady): ?>
    <div class="alert alert-warning" role="alert"><?php echo $isEn ? 'The database is unavailable. Check configuration and schema.sql.' : 'La base de données est indisponible. Vérifiez la configuration et schema.sql.'; ?></div>
    <?php endif; ?>
    <?php if ($error !== ''): ?><div class="alert alert-danger" role="alert"><?php echo h($error); ?></div><?php endif; ?>
    <?php if ($saved): ?><div class="alert alert-success" role="alert"><?php echo $isEn ? 'Request updated.' : 'Demande mise à jour.'; ?></div><?php endif; ?>

    <?php if ($detail): ?>
    <div class="row g-4">
        <div class="col-lg-8">
            <div class="admin-panel">
                <div class="admin-panel-head">
                    <h2><?php echo h($detail['reference']); ?></h2>
                    <span class="status-pill status-<?php echo h($detail['statut']); ?>"><?php echo h($L['status'][$detail['statut']] ?? $detail['statut']); ?></span>
                </div>
                <div class="request-detail-grid">
                    <div><span><?php echo $isEn ? 'Candidate' : 'Candidat'; ?></span><strong><?php echo h($detail['nom']); ?></strong></div>
                    <div><span>Email</span><strong><a href="mailto:<?php echo h($detail['email']); ?>"><?php echo h($detail['email']); ?></a></strong></div>
                    <div><span><?php echo $isEn ? 'Phone' : 'Téléphone'; ?></span><strong><a href="tel:<?php echo h($detail['telephone']); ?>"><?php echo h($detail['telephone']); ?></a></strong></div>
                    <div><span><?php echo $isEn ? 'Location' : 'Localisation'; ?></span><strong><?php echo h(trim(($detail['ville'] ?? '') . ', ' . ($detail['pays'] ?? ''), ', ')); ?></strong></div>
                    <div><span><?php echo $isEn ? 'Situation' : 'Situation'; ?></span><strong><?php echo h($detail['situation'] ?? '—'); ?></strong></div>
                    <div><span><?php echo $isEn ? 'Course requested' : 'Formation demandée'; ?></span><strong><?php echo h($detail['formation'] ?? '—'); ?></strong></div>
                    <div><span><?php echo $isEn ? 'Module' : 'Module'; ?></span><strong><?php echo h($detail['module'] ?? '—'); ?></strong></div>
                    <div><span><?php echo $isEn ? 'Level' : 'Niveau'; ?></span><strong><?php echo h($detail['niveau'] ?? '—'); ?></strong></div>
                    <div><span><?php echo $isEn ? 'Objective' : 'Objectif'; ?></span><strong><?php echo h($detail['objectif'] ?? '—'); ?></strong></div>
                    <div><span><?php echo $isEn ? 'Format' : 'Modalité'; ?></span><strong><?php echo h($detail['mode'] ?? '—'); ?></strong></div>
                    <div><span><?php echo $isEn ? 'Availability' : 'Disponibilité'; ?></span><strong><?php echo h($detail['disponibilite'] ?? '—'); ?></strong></div>
                    <div><span><?php echo $isEn ? 'Start date' : 'Date de début'; ?></span><strong><?php echo h($detail['date_debut'] ?: '—'); ?></strong></div>
                    <div><span><?php echo $isEn ? 'Used SAP before' : 'Déjà utilisé SAP'; ?></span><strong><?php echo h($detail['deja_utilise_sap'] ?? '—'); ?></strong></div>
                    <div><span><?php echo $isEn ? 'Previous SAP training' : 'Déjà formé SAP'; ?></span><strong><?php echo h($detail['deja_formation_sap'] ?? '—'); ?></strong></div>
                    <div><span><?php echo $isEn ? 'Submitted' : 'Soumise le'; ?></span><strong><?php echo h(date('d/m/Y H:i', strtotime((string) $detail['created_at']))); ?></strong></div>
                </div>
                <div class="request-text-block">
                    <h3><?php echo $isEn ? 'Expectations' : 'Attentes'; ?></h3>
                    <p><?php echo nl2br(h((string) ($detail['attentes'] ?? '—'))); ?></p>
                </div>
                <?php if (!empty($detail['message'])): ?>
                <div class="request-text-block">
                    <h3><?php echo $isEn ? 'Message' : 'Message'; ?></h3>
                    <p><?php echo nl2br(h((string) $detail['message'])); ?></p>
                </div>
                <?php endif; ?>
            </div>
        </div>
        <div class="col-lg-4">
            <form method="post" action="/admin/demandes?id=<?php echo h((string) $detail['id']); ?>" class="admin-panel">
                <?php echo csrf_field(); ?>
                <input type="hidden" name="id" value="<?php echo h((string) $detail['id']); ?>">
                <h2><?php echo $isEn ? 'Follow-up' : 'Suivi'; ?></h2>
                <div class="mb-3">
                    <label class="form-label" for="statut"><?php echo $isEn ? 'Status' : 'Statut'; ?></label>
                    <select class="form-select" id="statut" name="statut">
                        <?php foreach ($statuses as $status): ?>
                        <option value="<?php echo h($status); ?>" <?php echo $detail['statut'] === $status ? 'selected' : ''; ?>><?php echo h($L['status'][$status]); ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label" for="assigned_trainer"><?php echo $isEn ? 'Assigned trainer' : 'Formateur affecté'; ?></label>
                    <select class="form-select" id="assigned_trainer" name="assigned_trainer">
                        <option value=""><?php echo $isEn ? 'Unassigned' : 'Non affecté'; ?></option>
                        <?php foreach ($trainers as $trainer): ?>
                        <option value="<?php echo h($trainer['slug']); ?>" <?php echo ($detail['assigned_trainer'] ?? '') === $trainer['slug'] ? 'selected' : ''; ?>><?php echo h($trainer['name']); ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label" for="internal_comment"><?php echo $isEn ? 'Internal comment' : 'Commentaire interne'; ?></label>
                    <textarea class="form-control" id="internal_comment" name="internal_comment" rows="5"><?php echo h((string) ($detail['internal_comment'] ?? '')); ?></textarea>
                </div>
                <button class="btn btn-elevate w-100" type="submit"><?php echo $isEn ? 'Save' : 'Enregistrer'; ?></button>
                <a class="btn btn-elevate-outline w-100 mt-2" href="mailto:<?php echo h($detail['email']); ?>"><?php echo $isEn ? 'Reply by email' : 'Répondre par email'; ?></a>
            </form>
        </div>
    </div>

    <?php else: ?>
    <form class="admin-filters" method="get" action="/admin/demandes">
        <div>
            <label class="visually-hidden" for="q"><?php echo $isEn ? 'Search' : 'Rechercher'; ?></label>
            <input class="form-control" id="q" name="q" type="search" value="<?php echo h($search); ?>" placeholder="<?php echo $isEn ? 'Reference, name, email, course…' : 'Référence, nom, email, formation…'; ?>">
        </div>
        <div>
            <label class="visually-hidden" for="status">Statut</label>
            <select class="form-select" id="status" name="status">
                <option value=""><?php echo $isEn ? 'All statuses' : 'Tous les statuts'; ?></option>
                <?php foreach ($statuses as $status): ?>
                <option value="<?php echo h($status); ?>" <?php echo $statusFilter === $status ? 'selected' : ''; ?>><?php echo h($L['status'][$status]); ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <button class="btn btn-elevate" type="submit"><?php echo $isEn ? 'Filter' : 'Filtrer'; ?></button>
        <a class="btn btn-elevate-outline" href="/admin/demandes"><?php echo $isEn ? 'Reset' : 'Réinitialiser'; ?></a>
    </form>

    <div class="admin-panel">
        <div class="admin-panel-head">
            <h2><?php echo h((string) count($requests)); ?> <?php echo $isEn ? 'request(s)' : 'demande(s)'; ?></h2>
        </div>
        <?php if (!$requests): ?>
        <p class="admin-empty"><?php echo $isEn ? 'No request found.' : 'Aucune demande trouvée.'; ?></p>
        <?php else: ?>
        <div class="table-responsive">
            <table class="table admin-table align-middle">
                <thead>
                    <tr>
                        <th><?php echo $isEn ? 'Reference' : 'Référence'; ?></th>
                        <th><?php echo $isEn ? 'Candidate' : 'Candidat'; ?></th>
                        <th><?php echo $isEn ? 'Course' : 'Formation'; ?></th>
                        <th><?php echo $isEn ? 'Trainer' : 'Formateur'; ?></th>
                        <th><?php echo $isEn ? 'Status' : 'Statut'; ?></th>
                        <th><?php echo $isEn ? 'Date' : 'Date'; ?></th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($requests as $request): ?>
                    <?php $assigned = elevate_trainer((string) ($request['assigned_trainer'] ?? '')); ?>
                    <tr>
                        <td><strong><?php echo h($request['reference']); ?></strong></td>
                        <td><?php echo h($request['nom']); ?><br><small><?php echo h($request['email']); ?></small></td>
                        <td><?php echo h($request['formation']); ?><br><small><?php echo h($request['module'] ?? ''); ?></small></td>
                        <td><?php echo h($assigned['name'] ?? '—'); ?></td>
                        <td><span class="status-pill status-<?php echo h($request['statut']); ?>"><?php echo h($L['status'][$request['statut']] ?? $request['statut']); ?></span></td>
                        <td><?php echo h(date('d/m/Y', strtotime((string) $request['created_at']))); ?></td>
                        <td><a class="btn btn-sm btn-elevate-outline" href="/admin/demandes?id=<?php echo h((string) $request['id']); ?>"><?php echo $isEn ? 'Open' : 'Ouvrir'; ?></a></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <?php endif; ?>
    </div>
    <?php endif; ?>
</div>
<?php require __DIR__ . '/_footer.php'; ?>
