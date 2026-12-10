<?php
declare(strict_types=1);

require_once __DIR__ . '/auth.php';

if (admin_logged_in()) {
    redirect('/admin');
}

$lang = current_lang();
$L = load_lang($lang);
$isEn = $lang === 'en';
$error = !empty($_GET['expired'])
    ? ($isEn ? 'Your session expired. Please sign in again.' : 'Votre session a expiré. Veuillez vous reconnecter.')
    : '';
$username = '';

if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST') {
    $username = trim((string) ($_POST['username'] ?? ''));
    $password = (string) ($_POST['password'] ?? '');
    $token = (string) ($_POST['csrf_token'] ?? '');
    $attempts = (int) ($_SESSION['admin_attempts'] ?? 0);

    if (!verify_csrf($token)) {
        $error = $isEn ? 'Your session expired. Please try again.' : 'Votre session a expiré. Veuillez réessayer.';
    } elseif ($attempts >= 6) {
        $error = $isEn ? 'Too many attempts. Close the browser and try again.' : 'Trop de tentatives. Fermez le navigateur puis réessayez.';
    } elseif (!admin_login($username, $password)) {
        $_SESSION['admin_attempts'] = $attempts + 1;
        $error = $isEn ? 'Invalid credentials.' : 'Identifiants invalides.';
    } else {
        unset($_SESSION['admin_attempts']);
        redirect('/admin');
    }
}

$adminTitle = $isEn ? 'Admin login' : 'Connexion admin';
require __DIR__ . '/_header.php';
?>
<div class="admin-login-wrap">
    <div class="admin-login-card">
        <div class="admin-login-brand">
            <span class="elevate-brand-mark" aria-hidden="true">E</span>
            <div>
                <strong>ELEVATE By IBN</strong>
                <span><?php echo $isEn ? 'Administration' : 'Administration'; ?></span>
            </div>
        </div>
        <h1><?php echo $isEn ? 'Sign in' : 'Connexion'; ?></h1>
        <?php if ($error !== ''): ?>
        <div class="alert alert-danger" role="alert"><?php echo h($error); ?></div>
        <?php endif; ?>
        <form method="post" action="/admin/login">
            <?php echo csrf_field(); ?>
            <div class="mb-3">
                <label class="form-label" for="username"><?php echo $isEn ? 'Username' : 'Identifiant'; ?></label>
                <input class="form-control" id="username" name="username" value="<?php echo h($username); ?>" autocomplete="username" required autofocus>
            </div>
            <div class="mb-3">
                <label class="form-label" for="password"><?php echo $isEn ? 'Password' : 'Mot de passe'; ?></label>
                <input class="form-control" id="password" name="password" type="password" autocomplete="current-password" required>
            </div>
            <button class="btn btn-elevate w-100" type="submit"><?php echo $isEn ? 'Sign in' : 'Se connecter'; ?></button>
        </form>
        <a class="admin-back-link" href="/"><?php echo $isEn ? 'Back to site' : 'Retour au site'; ?></a>
    </div>
</div>
<?php require __DIR__ . '/_footer.php'; ?>
