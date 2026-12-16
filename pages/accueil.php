<?php
declare(strict_types=1);

require_once __DIR__ . '/../config/app.php';
require_once __DIR__ . '/../includes/data.php';

$appName = app_config()['app_name'];
$lang = current_lang();
$isEn = $lang === 'en';
$L = load_lang($lang);
$pageTitle = $appName;
$pageDescription = $L['accueil']['heroDesc'];

require_once __DIR__ . '/../includes/header.php';

$countCourses = count(elevate_courses());
$countTrainers = count(elevate_trainers());
$countPaths = count(elevate_parcours());
$countExams = count(elevate_exams());

$sapModules = [
    ['key' => 'fi', 'label' => $L['accueil']['sapDropdownFi'], 'url' => '/formation/fi-comptabilite-generale'],
    ['key' => 'mm', 'label' => $L['accueil']['sapDropdownMm'], 'url' => '/formation/mm-achats-stocks'],
    ['key' => 'sd', 'label' => $L['accueil']['sapDropdownSd'], 'url' => '/formation/sd-ventes-distribution'],
    ['key' => 'abap', 'label' => $L['accueil']['sapDropdownAbap'], 'url' => '/formation/abap-fondamentaux'],
    ['key' => 'bi', 'label' => $L['accueil']['sapDropdownBi'], 'url' => '/formation/bi-business-intelligence'],
    ['key' => 'sac', 'label' => $L['accueil']['sapDropdownSac'], 'url' => '/formation/analytics-cloud'],
    ['key' => 'btp', 'label' => $L['accueil']['sapDropdownBtp'], 'url' => '/formation/btp-business-technology-platform'],
    ['key' => 'hcm', 'label' => $L['accueil']['sapDropdownHcm'], 'url' => '/formation/hcm-successfactors'],
    ['key' => 'autres', 'label' => $L['accueil']['sapDropdownAutres'], 'url' => '/sap/catalogue'],
];

$odooModules = [
    ['key' => 'compta', 'label' => $L['accueil']['odooDropdownCompta'], 'url' => '/formation/odoo-comptabilite'],
    ['key' => 'ventes', 'label' => $L['accueil']['odooDropdownVentes'], 'url' => '/formation/odoo-ventes-achats'],
    ['key' => 'crm', 'label' => $L['accueil']['odooDropdownCrm'], 'url' => '/odoo/catalogue'],
    ['key' => 'stock', 'label' => $L['accueil']['odooDropdownStock'], 'url' => '/formation/odoo-inventaire'],
    ['key' => 'achats', 'label' => $L['accueil']['odooDropdownAchats'], 'url' => '/formation/odoo-ventes-achats'],
    ['key' => 'projet', 'label' => $L['accueil']['odooDropdownProjet'], 'url' => '/formation/odoo-rh-projets'],
    ['key' => 'technique', 'label' => $L['accueil']['odooDropdownTechnique'], 'url' => '/formation/odoo-technique'],
];

$trainers = elevate_trainers();
?>
<section class="home-hero" style="background-image: linear-gradient(135deg, rgba(4, 16, 32, 0.97), rgba(8, 28, 54, 0.95)), url('/assets/images/hero-africain.svg'); background-size: cover; background-position: center;">
    <div class="hero-overlay" aria-hidden="true"></div>
    <div class="container position-relative">
        <div class="row align-items-center g-5">
            <div class="col-lg-6">
                <span class="eyebrow"><?php echo h($L['accueil']['eyebrow']); ?></span>
                <h1 class="home-hero-title"><?php echo h($L['accueil']['heroTitle']); ?></h1>
                <p class="home-hero-text"><?php echo h($L['accueil']['heroDesc']); ?></p>
                <div class="d-flex flex-wrap gap-3 mt-4">
                    <a href="/sap/catalogue" class="btn btn-elevate btn-lg"><?php echo h($L['accueil']['btnSap']); ?></a>
                    <a href="/odoo/catalogue" class="btn btn-elevate-outline btn-lg"><?php echo h($L['accueil']['btnOdoo']); ?></a>
                </div>
                <div class="hero-points mt-4">
                    <span><?php echo h($L['accueil']['businessCases']); ?></span>
                    <span><?php echo h($L['accueil']['guidedLabs']); ?></span>
                    <span><?php echo h($L['accueil']['bilingual']); ?></span>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="hero-visual" aria-hidden="true">
                    <div class="hero-visual-card hero-visual-card-main">
                        <span class="hero-visual-label"><?php echo h($L['accueil']['heroVisualLabel']); ?></span>
                        <strong><?php echo h($L['accueil']['heroVisualText']); ?></strong>
                        <div class="hero-progress"><span></span></div>
                        <small><?php echo h($L['accueil']['heroVisualSub']); ?></small>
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
            <div><strong><?php echo h((string) $countCourses); ?></strong><span><?php echo h($L['accueil']['statsCourses']); ?></span></div>
            <div><strong><?php echo h((string) $countPaths); ?></strong><span><?php echo h($L['accueil']['statsPaths']); ?></span></div>
            <div><strong><?php echo h((string) $countTrainers); ?></strong><span><?php echo h($L['accueil']['statsTrainers']); ?></span></div>
            <div><strong><?php echo h((string) $countExams); ?></strong><span><?php echo h($L['accueil']['statsExams']); ?></span></div>
        </div>
    </div>
    </div>
</section>

<section class="section section-surface" id="formations">
    <div class="container">
        <div class="section-heading text-center">
            <span class="eyebrow"><?php echo h($L['accueil']['domainsEyebrow']); ?></span>
            <h2><?php echo h($L['accueil']['domainsTitle']); ?></h2>
            <p><?php echo h($L['accueil']['domainsSubtitle']); ?></p>
        </div>
        <div class="row g-4">
            <div class="col-lg-6">
                <div class="domain-card-large">
                    <div class="domain-card-header d-flex align-items-center gap-3 mb-3">
                        <img src="/assets/images/sap-logo.svg" alt="SAP" class="domain-logo" width="48" height="48">
                        <div>
                            <span class="domain-tag"><?php echo h($L['accueil']['sapCardTag']); ?></span>
                            <h3 class="domain-card-title mb-1"><?php echo h($L['accueil']['sapCardTitle']); ?></h3>
                        </div>
                    </div>
                    <p class="domain-card-text mb-4"><?php echo h($L['accueil']['sapCardDesc']); ?></p>
                    <div class="domain-dropdown">
                        <label class="dropdown-label"><?php echo h($L['accueil']['sapDropdownLabel']); ?></label>
                        <select class="form-select sap-domain-select" id="sapDomainSelect">
                            <?php foreach ($sapModules as $module): ?>
                            <option value="<?php echo h($module['url']); ?>"><?php echo h($module['label']); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <a href="/sap/catalogue" class="domain-card-link mt-3"><?php echo h($L['accueil']['sapCardLink']); ?></a>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="domain-card-large">
                    <div class="domain-card-header d-flex align-items-center gap-3 mb-3">
                        <img src="/assets/images/odoo-logo.svg" alt="Odoo" class="domain-logo" width="48" height="48">
                        <div>
                            <span class="domain-tag"><?php echo h($L['accueil']['odooCardTag']); ?></span>
                            <h3 class="domain-card-title mb-1"><?php echo h($L['accueil']['odooCardTitle']); ?></h3>
                        </div>
                    </div>
                    <p class="domain-card-text mb-4"><?php echo h($L['accueil']['odooCardDesc']); ?></p>
                    <div class="domain-dropdown">
                        <label class="dropdown-label"><?php echo h($L['accueil']['odooDropdownLabel']); ?></label>
                        <select class="form-select odoo-domain-select" id="odooDomainSelect">
                            <?php foreach ($odooModules as $module): ?>
                            <option value="<?php echo h($module['url']); ?>"><?php echo h($module['label']); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <a href="/odoo/catalogue" class="domain-card-link mt-3"><?php echo h($L['accueil']['odooCardLink']); ?></a>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="section" id="pourquoi">
    <div class="container">
        <div class="section-heading text-center">
            <span class="eyebrow"><?php echo h($L['accueil']['whyEyebrow']); ?></span>
            <h2><?php echo h($L['accueil']['whyTitle']); ?></h2>
            <p><?php echo h($L['accueil']['whySubtitle']); ?></p>
        </div>
        <div class="row g-4">
            <div class="col-md-6 col-lg-3">
                <div class="feature-card">
                    <div class="feature-icon">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"></circle><line x1="12" y1="2" x2="12" y2="22"></line><line x1="2" y1="12" x2="22" y2="12"></line></svg>
                    </div>
                    <h3><?php echo h($L['accueil']['why1Title']); ?></h3>
                    <p><?php echo h($L['accueil']['why1Text']); ?></p>
                </div>
            </div>
            <div class="col-md-6 col-lg-3">
                <div class="feature-card">
                    <div class="feature-icon">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="7" width="20" height="14" rx="2" ry="2"></rect><line x1="16" y1="21" x2="16" y2="23"></line><line x1="8" y1="21" x2="8" y2="23"></line><line x1="3" y1="11" x2="21" y2="11"></line><line x1="16" y1="11" x2="16" y2="13"></line><line x1="8" y1="11" x2="8" y2="13"></line></svg>
                    </div>
                    <h3><?php echo h($L['accueil']['why2Title']); ?></h3>
                    <p><?php echo h($L['accueil']['why2Text']); ?></p>
                </div>
            </div>
            <div class="col-md-6 col-lg-3">
                <div class="feature-card">
                    <div class="feature-icon">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 12h-4l-3 9L9 3l-3 9H2"></path></svg>
                    </div>
                    <h3><?php echo h($L['accueil']['why3Title']); ?></h3>
                    <p><?php echo h($L['accueil']['why3Text']); ?></p>
                </div>
            </div>
            <div class="col-md-6 col-lg-3">
                <div class="feature-card">
                    <div class="feature-icon">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path><circle cx="9" cy="7" r="4"></circle><path d="M23 21v-2a4 4 0 0 0-3-3.87"></path><path d="M16 3.13a4 4 0 0 1 0 7.75"></path></svg>
                    </div>
                    <h3><?php echo h($L['accueil']['why4Title']); ?></h3>
                    <p><?php echo h($L['accueil']['why4Text']); ?></p>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="section section-surface" id="expertise">
    <div class="container">
        <div class="section-heading text-center">
            <span class="eyebrow"><?php echo h($L['accueil']['expertiseEyebrow']); ?></span>
            <h2><?php echo h($L['accueil']['expertiseTitle']); ?></h2>
            <p><?php echo h($L['accueil']['expertiseSubtitle']); ?></p>
        </div>
        <div class="row g-4">
            <div class="col-md-6 col-lg-4">
                <div class="expertise-card">
                    <h3><?php echo h($L['accueil']['exp1Title']); ?></h3>
                    <p><?php echo h($L['accueil']['exp1Text']); ?></p>
                </div>
            </div>
            <div class="col-md-6 col-lg-4">
                <div class="expertise-card">
                    <h3><?php echo h($L['accueil']['exp2Title']); ?></h3>
                    <p><?php echo h($L['accueil']['exp2Text']); ?></p>
                </div>
            </div>
            <div class="col-md-6 col-lg-4">
                <div class="expertise-card">
                    <h3><?php echo h($L['accueil']['exp3Title']); ?></h3>
                    <p><?php echo h($L['accueil']['exp3Text']); ?></p>
                </div>
            </div>
            <div class="col-md-6 col-lg-4">
                <div class="expertise-card">
                    <h3><?php echo h($L['accueil']['exp4Title']); ?></h3>
                    <p><?php echo h($L['accueil']['exp4Text']); ?></p>
                </div>
            </div>
            <div class="col-md-6 col-lg-4">
                <div class="expertise-card">
                    <h3><?php echo h($L['accueil']['exp5Title']); ?></h3>
                    <p><?php echo h($L['accueil']['exp5Text']); ?></p>
                </div>
            </div>
            <div class="col-md-6 col-lg-4">
                <div class="expertise-card">
                    <h3><?php echo h($L['accueil']['exp6Title']); ?></h3>
                    <p><?php echo h($L['accueil']['exp6Text']); ?></p>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="section" id="pedagogie">
    <div class="container">
        <div class="section-heading text-center">
            <span class="eyebrow"><?php echo h($L['accueil']['pedagoEyebrow']); ?></span>
            <h2><?php echo h($L['accueil']['pedagoTitle']); ?></h2>
            <p><?php echo h($L['accueil']['pedagoSubtitle']); ?></p>
        </div>
        <div class="row g-4">
            <div class="col-lg-6">
                <div class="pedago-visual" style="background-image: linear-gradient(135deg, rgba(8, 28, 54, 0.9), rgba(13, 42, 77, 0.85)), url('/assets/images/hero-parcours.jpg'); background-size: cover; background-position: center;">
                    <div class="pedago-overlay"></div>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="row g-4">
                    <div class="col-6">
                        <div class="pedago-item">
                            <span class="pedago-number">1</span>
                            <div>
                                <h4><?php echo h($L['accueil']['pedago1Title']); ?></h4>
                                <p><?php echo h($L['accueil']['pedago1Text']); ?></p>
                            </div>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="pedago-item">
                            <span class="pedago-number">2</span>
                            <div>
                                <h4><?php echo h($L['accueil']['pedago2Title']); ?></h4>
                                <p><?php echo h($L['accueil']['pedago2Text']); ?></p>
                            </div>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="pedago-item">
                            <span class="pedago-number">3</span>
                            <div>
                                <h4><?php echo h($L['accueil']['pedago3Title']); ?></h4>
                                <p><?php echo h($L['accueil']['pedago3Text']); ?></p>
                            </div>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="pedago-item">
                            <span class="pedago-number">4</span>
                            <div>
                                <h4><?php echo h($L['accueil']['pedago4Title']); ?></h4>
                                <p><?php echo h($L['accueil']['pedago4Text']); ?></p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="section section-surface" id="formateurs">
    <div class="container">
        <div class="section-heading text-center">
            <span class="eyebrow"><?php echo h($L['accueil']['formateursEyebrow']); ?></span>
            <h2><?php echo h($L['accueil']['formateursTitle']); ?></h2>
            <p><?php echo h($L['accueil']['formateursSubtitle']); ?></p>
        </div>
        <div class="row g-4">
            <?php foreach ($trainers as $trainer): ?>
            <?php
            $trainerTitle = $isEn ? ($trainer['titleEn'] ?? $trainer['title']) : $trainer['title'];
            $trainerBio = $isEn ? ($trainer['bioEn'] ?? $trainer['bio']) : $trainer['bio'];
            ?>
            <div class="col-lg-4">
                <article class="trainer-card-sm">
                    <div class="trainer-photo-sm">
                        <img src="<?php echo h($trainer['photo']); ?>" alt="<?php echo h($trainer['name']); ?>" loading="lazy">
                    </div>
                    <div class="trainer-body-sm">
                        <h3><?php echo h($trainer['name']); ?></h3>
                        <p class="trainer-role-sm"><?php echo h($trainerTitle); ?></p>
                        <p class="trainer-bio-sm"><?php echo h($trainerBio); ?></p>
                        <div class="tag-list mt-3">
                            <?php foreach (array_slice($trainer['specialties'], 0, 3) as $specialty): ?>
                            <span><?php echo h($specialty); ?></span>
                            <?php endforeach; ?>
                        </div>
                    </div>
                    <a href="/formateurs" class="trainer-card-link mt-3"><?php echo h($L['formateurs']['viewCourses']); ?></a>
                </article>
            </div>
            <?php endforeach; ?>
        </div>
        <div class="text-center mt-4">
            <a href="/formateurs" class="btn btn-elevate-outline"><?php echo h($L['accueil']['formateursCta']); ?></a>
        </div>
    </div>
</section>

<section class="section section-dark" id="ibn-group">
    <div class="container">
        <div class="row g-4 align-items-center">
            <div class="col-lg-7">
                <span class="eyebrow eyebrow-light"><?php echo h($L['accueil']['ibnEyebrow']); ?></span>
                <h2><?php echo h($L['accueil']['ibnTitle']); ?></h2>
                <p><?php echo h($L['accueil']['ibnText']); ?></p>
                <div class="d-flex flex-wrap gap-2 mt-4">
                    <a href="/ibn-group" class="btn btn-light btn-lg me-2"><?php echo h($L['accueil']['discoverIbn']); ?></a>
                    <a href="/contact" class="btn btn-outline-light btn-lg"><?php echo h($L['accueil']['discussProject']); ?></a>
                </div>
            </div>
            <div class="col-lg-5">
                <div class="ibn-visual" style="background-image: linear-gradient(135deg, rgba(8, 28, 54, 0.6), rgba(13, 42, 77, 0.5)), url('/assets/images/ibn-group-team.jpeg'); background-size: cover; background-position: center;">
                    <div class="ibn-overlay"></div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="section" id="partenaires">
    <div class="container">
        <div class="section-heading text-center">
            <span class="eyebrow"><?php echo h($L['accueil']['partnersEyebrow']); ?></span>
            <h2><?php echo h($L['accueil']['partnersTitle']); ?></h2>
            <p><?php echo h($L['accueil']['partnersSubtitle']); ?></p>
        </div>
        <div class="partners-grid">
            <div class="partner-card">
                <img src="/assets/images/sap-logo.svg" alt="SAP" class="partner-logo" aria-hidden="true">
                <span class="partner-name">SAP</span>
            </div>
            <div class="partner-card">
                <img src="/assets/images/odoo-logo.svg" alt="Odoo" class="partner-logo" aria-hidden="true">
                <span class="partner-name">Odoo</span>
            </div>
            <div class="partner-card">
                <div class="partner-typo" aria-hidden="true">
                    <span class="partner-typo-text">NDOUMBI CONSULTING</span>
                </div>
                <span class="partner-name">NDOUMBI CONSULTING</span>
                <span class="partner-placeholder">Logo à venir</span>
            </div>
        </div>
        <p class="partner-note text-center mt-4 text-muted small">
            Espace réservé pour le logo officiel et la présentation de NDOUMBI CONSULTING.
        </p>
    </div>
</section>

<section class="section section-surface" id="contact">
    <div class="container">
        <div class="cta-card">
            <div class="row g-4 align-items-center">
                <div class="col-lg-8">
                    <span class="eyebrow"><?php echo h($L['accueil']['ctaEyebrow']); ?></span>
                    <h2><?php echo h($L['accueil']['ctaTitle']); ?></h2>
                    <p><?php echo h($L['accueil']['ctaText']); ?></p>
                </div>
                <div class="col-lg-4 text-lg-end">
                    <a href="/contact" class="btn btn-elevate btn-lg"><?php echo h($L['accueil']['ctaBtn']); ?></a>
                </div>
            </div>
        </div>
    </div>
</section>

<?php require __DIR__ . '/../includes/footer.php'; ?>
