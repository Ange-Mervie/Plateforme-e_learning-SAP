<?php
$isCoursePage = str_starts_with(current_path(), '/formation/');
$isTrackPage = in_array(current_path(), ['/catalogue', '/parcours', '/formateurs', '/certifications', '/evaluation'], true) || $isCoursePage;
$isSapActive = is_active_path(['/sap']) || ($track === 'sap' && $isTrackPage);
$isOdooActive = is_active_path(['/odoo']) || ($track === 'odoo' && $isTrackPage);
$sapItems = [
    ['label' => $L['nav']['catalogue'], 'href' => '/sap/catalogue'],
    ['label' => $L['nav']['parcours'], 'href' => '/sap/parcours'],
    ['label' => $L['nav']['formateurs'], 'href' => '/sap/formateurs'],
    ['label' => $L['nav']['certifications'], 'href' => '/sap/certifications'],
    ['label' => $lang === 'en' ? 'Mock exams' : 'Examens blancs', 'href' => '/sap/evaluation'],
];
$odooItems = [
    ['label' => $L['nav']['catalogue'], 'href' => '/odoo/catalogue'],
    ['label' => $L['nav']['parcours'], 'href' => '/odoo/parcours'],
    ['label' => $L['nav']['formateurs'], 'href' => '/odoo/formateurs'],
    ['label' => $L['nav']['certifications'], 'href' => '/odoo/certifications'],
    ['label' => $lang === 'en' ? 'Mock exams' : 'Examens blancs', 'href' => '/odoo/evaluation'],
];
?>
<nav class="navbar navbar-expand-lg navbar-dark elevate-navbar sticky-top" aria-label="<?php echo $lang === 'en' ? 'Main navigation' : 'Navigation principale'; ?>">
    <div class="container">
        <a class="navbar-brand elevate-brand" href="/" aria-label="<?php echo h($appName); ?>">
            <img src="/assets/images/ibn-logo.png" alt="IBN Group" class="elevate-brand-logo" aria-hidden="true">
            <span class="elevate-brand-text">
                <span>ELEVATE</span>
                <small>BY IBN</small>
            </span>
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav" aria-controls="mainNav" aria-expanded="false" aria-label="<?php echo $lang === 'en' ? 'Toggle navigation' : 'Ouvrir le menu'; ?>">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="mainNav">
            <ul class="navbar-nav mx-auto align-items-lg-center">
                <li class="nav-item">
                    <a class="nav-link<?php echo current_path() === '/' ? ' active' : ''; ?>" href="/"><?php echo h($L['nav']['home']); ?></a>
                </li>
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle<?php echo $isSapActive ? ' active' : ''; ?>" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                        <img src="/assets/images/sap-logo.svg" alt="SAP" class="nav-logo" aria-hidden="true">
                        <?php echo h($L['nav']['sapTraining']); ?>
                    </a>
                    <ul class="dropdown-menu">
                        <li><h6 class="dropdown-header"><img src="/assets/images/sap-logo.svg" alt="SAP" class="dropdown-logo" aria-hidden="true"> <?php echo h($L['nav']['sapTraining']); ?></h6></li>
                        <?php foreach ($sapItems as $item): ?>
                        <li><a class="dropdown-item" href="<?php echo h($item['href']); ?>"><?php echo h($item['label']); ?></a></li>
                        <?php endforeach; ?>
                    </ul>
                </li>
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle<?php echo $isOdooActive ? ' active' : ''; ?>" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                        <img src="/assets/images/odoo-logo.svg" alt="Odoo" class="nav-logo" aria-hidden="true">
                        <?php echo h($L['nav']['odooTraining']); ?>
                    </a>
                    <ul class="dropdown-menu">
                        <li><h6 class="dropdown-header"><img src="/assets/images/odoo-logo.svg" alt="Odoo" class="dropdown-logo" aria-hidden="true"> <?php echo h($L['nav']['odooTraining']); ?></h6></li>
                        <?php foreach ($odooItems as $item): ?>
                        <li><a class="dropdown-item" href="<?php echo h($item['href']); ?>"><?php echo h($item['label']); ?></a></li>
                        <?php endforeach; ?>
                    </ul>
                </li>
                <li class="nav-item">
                    <a class="nav-link<?php echo is_active_path(['/contact']) ? ' active' : ''; ?>" href="/contact"><?php echo h($L['nav']['contact']); ?></a>
                </li>
            </ul>
            <div class="nav-actions d-flex align-items-center gap-2">
                <div class="language-switch" aria-label="<?php echo h($L['common']['language']); ?>">
                    <a href="<?php echo h(lang_url('fr')); ?>" class="<?php echo $lang === 'fr' ? 'active' : ''; ?>" lang="fr">FR</a>
                    <a href="<?php echo h(lang_url('en')); ?>" class="<?php echo $lang === 'en' ? 'active' : ''; ?>" lang="en">EN</a>
                </div>
                <a class="btn btn-sm btn-elevate-outline" href="/contact">
                    <?php echo $lang === 'en' ? 'Talk to us' : 'Nous contacter'; ?>
                </a>
            </div>
        </div>
    </div>
</nav>
