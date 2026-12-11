<?php
require_once __DIR__ . '/../config/app.php';
require_once __DIR__ . '/../includes/data.php';

$lang = current_lang();
$isEn = $lang === 'en';
$L = load_lang($lang);
$pageTitle = $L['contact']['title'];
$pageDescription = $L['contact']['subtitle'];

require_once __DIR__ . '/../includes/header.php';

$formationParam = trim((string) ($_GET['formation'] ?? ''));
$moduleParam = trim((string) ($_GET['module'] ?? ''));
$trainerParam = trim((string) ($_GET['formateur'] ?? ''));
$prefilledCourse = $formationParam !== '' ? elevate_course($formationParam) : null;
if ($prefilledCourse) {
    $moduleParam = $moduleParam !== '' ? $moduleParam : (string) $prefilledCourse['module'];
    $trainerParam = $trainerParam !== '' ? $trainerParam : (string) ($prefilledCourse['trainerSlug'] ?? '');
}
$sentReference = trim((string) ($_GET['sent'] ?? ''));
$hasError = isset($_GET['error']);
$courses = elevate_courses();
$trainers = elevate_trainers();
?>
<section class="page-hero page-hero-contact" style="background-image: linear-gradient(135deg, rgba(8, 28, 54, 0.92), rgba(13, 42, 77, 0.88)), url('/assets/images/WhatsApp Image 2026-11-11 at 15.56.36 copy.jpeg'); background-size: cover; background-position: center;">
    <div class="container">
        <nav class="breadcrumb-light" aria-label="Breadcrumb">
            <a href="/"><?php echo h($nav['home']); ?></a>
            <span>/</span>
            <span><?php echo h($L['contact']['title']); ?></span>
        </nav>
        <span class="eyebrow eyebrow-light"><?php echo h($L['contact_page']['humanSupport']); ?></span>
        <h1><?php echo h($L['contact']['title']); ?></h1>
        <p><?php echo h($L['contact']['subtitle']); ?></p>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="row g-5">
            <div class="col-lg-8">
                <?php if ($sentReference !== ''): ?>
                <div class="success-card" role="status">
                    <span class="success-mark" aria-hidden="true">✓</span>
                    <h2><?php echo h($L['contact_form']['successTitle']); ?></h2>
                    <p><?php echo h($L['contact_form']['successMessage']); ?></p>
                    <p class="success-reference"><?php echo h($L['contact_form']['requestNumber']); ?> : <strong><?php echo h($sentReference); ?></strong></p>
                    <div class="d-flex flex-wrap gap-2">
                        <a href="/catalogue" class="btn btn-elevate"><?php echo h($L['contact_form']['back']); ?></a>
                        <a href="/contact" class="btn btn-elevate-outline"><?php echo h($L['contact_page']['sendAnother']); ?></a>
                    </div>
                </div>
                <?php else: ?>
                <?php if ($hasError): ?>
                <div class="alert alert-danger" role="alert">
                    <?php echo h($L['contact_page']['saveError']); ?>
                </div>
                <?php endif; ?>

                <form id="contact-form" class="contact-form" action="/api/contact" method="post" data-contact-form
                      data-success-title="<?php echo h($L['contact_form']['successTitle']); ?>"
                      data-success-message="<?php echo h($L['contact_form']['successMessage']); ?>"
                      data-request-label="<?php echo h($L['contact_form']['requestNumber']); ?>"
                      data-back-label="<?php echo h($L['contact_form']['back']); ?>"
                      data-again-label="<?php echo h($L['contact_page']['sendAnother']); ?>">
                    <?php echo csrf_field(); ?>
                    <div class="hp-field" aria-hidden="true">
                        <label for="website">Website</label>
                        <input id="website" type="text" name="website" tabindex="-1" autocomplete="off">
                    </div>

                    <fieldset class="form-section">
                        <legend><span>1</span><?php echo h($L['contact_form']['personalInfo']); ?></legend>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label" for="nom"><?php echo h($L['contact_form']['nom']); ?></label>
                                <input class="form-control" id="nom" name="nom" type="text" required autocomplete="name">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label" for="email"><?php echo h($L['contact_form']['email']); ?></label>
                                <input class="form-control" id="email" name="email" type="email" required autocomplete="email">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label" for="telephone"><?php echo h($L['contact_form']['telephone']); ?></label>
                                <input class="form-control" id="telephone" name="telephone" type="tel" required autocomplete="tel" placeholder="+237 6XX XXX XXX">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label" for="situation"><?php echo h($L['contact_form']['situation']); ?></label>
                                <select class="form-select" id="situation" name="situation" required>
                                    <option value=""><?php echo h($L['contact_page']['select']); ?></option>
                                    <?php foreach ($L['contact_form']['situations'] as $option): ?>
                                    <option value="<?php echo h($option); ?>"><?php echo h($option); ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label" for="ville"><?php echo h($L['contact_form']['ville']); ?></label>
                                <input class="form-control" id="ville" name="ville" type="text" autocomplete="address-level2">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label" for="pays"><?php echo h($L['contact_form']['pays']); ?></label>
                                <input class="form-control" id="pays" name="pays" type="text" value="<?php echo h($L['contact_page']['countryDefault']); ?>" autocomplete="country-name">
                            </div>
                        </div>
                    </fieldset>

                    <fieldset class="form-section">
                        <legend><span>2</span><?php echo h($L['contact_form']['formationInfo']); ?></legend>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label" for="formation"><?php echo h($L['contact_form']['formationLabel']); ?></label>
                                <select class="form-select" id="formation" name="formation" required>
                                    <option value=""><?php echo h($L['contact_page']['selectCourse']); ?></option>
                                    <?php foreach (['sap', 'odoo'] as $trackName): ?>
                                    <optgroup label="<?php echo h(elevate_track_label($trackName, $lang)); ?>">
                                        <?php foreach ($courses as $course): ?>
                                        <?php if ($course['track'] !== $trackName) { continue; } ?>
                                        <option value="<?php echo h($course['slug']); ?>" <?php echo $prefilledCourse && $prefilledCourse['slug'] === $course['slug'] ? 'selected' : ''; ?>>
                                            <?php echo h(elevate_course_title($course, $lang)); ?>
                                        </option>
                                        <?php endforeach; ?>
                                    </optgroup>
                                    <?php endforeach; ?>
                                    <option value="autre" <?php echo ($formationParam !== '' && !$prefilledCourse) ? 'selected' : ''; ?>><?php echo h($L['contact_page']['otherNotSure']); ?></option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label" for="module"><?php echo h($L['contact_form']['moduleLabel']); ?></label>
                                <input class="form-control" id="module" name="module" type="text" value="<?php echo h($moduleParam); ?>">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label" for="formateur"><?php echo h($L['contact_form']['formateurLabel']); ?></label>
                                <select class="form-select" id="formateur" name="formateur">
                                    <option value=""><?php echo h($L['contact_page']['noPreference']); ?></option>
                                    <?php foreach ($trainers as $trainer): ?>
                                    <option value="<?php echo h($trainer['slug']); ?>" <?php echo $trainerParam === $trainer['slug'] ? 'selected' : ''; ?>><?php echo h($trainer['name']); ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label" for="niveau"><?php echo h($L['contact_form']['niveau']); ?></label>
                                <select class="form-select" id="niveau" name="niveau" required>
                                    <option value=""><?php echo h($L['contact_page']['select']); ?></option>
                                    <?php foreach ($L['contact_form']['niveaux'] as $option): ?>
                                    <option value="<?php echo h($option); ?>"><?php echo h($option); ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                    </fieldset>

                    <fieldset class="form-section">
                        <legend><span>3</span><?php echo h($L['contact_form']['complementaryInfo']); ?></legend>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label" for="objectif"><?php echo h($L['contact_form']['objectif']); ?></label>
                                <select class="form-select" id="objectif" name="objectif" required>
                                    <option value=""><?php echo h($L['contact_page']['select']); ?></option>
                                    <?php foreach ($L['contact_form']['objectifs'] as $option): ?>
                                    <option value="<?php echo h($option); ?>"><?php echo h($option); ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label" for="mode"><?php echo h($L['contact_form']['mode']); ?></label>
                                <select class="form-select" id="mode" name="mode" required>
                                    <option value=""><?php echo h($L['contact_page']['select']); ?></option>
                                    <?php foreach ($L['contact_form']['modes'] as $option): ?>
                                    <option value="<?php echo h($option); ?>"><?php echo h($option); ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label" for="disponibilite"><?php echo h($L['contact_form']['disponibilite']); ?></label>
                                <select class="form-select" id="disponibilite" name="disponibilite" required>
                                    <option value=""><?php echo h($L['contact_page']['select']); ?></option>
                                    <?php foreach ($L['contact_form']['disponibilites'] as $option): ?>
                                    <option value="<?php echo h($option); ?>"><?php echo h($option); ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label" for="date_debut"><?php echo h($L['contact_form']['dateDebut']); ?></label>
                                <input class="form-control" id="date_debut" name="date_debut" type="date">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label" for="deja_utilise_sap"><?php echo h($L['contact_form']['dejaUtiliseSAP']); ?></label>
                                <select class="form-select" id="deja_utilise_sap" name="deja_utilise_sap" required>
                                    <option value=""><?php echo h($L['contact_page']['select']); ?></option>
                                    <?php foreach ($L['contact_form']['ouiNon'] as $option): ?>
                                    <option value="<?php echo h($option); ?>"><?php echo h($option); ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label" for="deja_formation_sap"><?php echo h($L['contact_form']['dejaFormationSAP']); ?></label>
                                <select class="form-select" id="deja_formation_sap" name="deja_formation_sap" required>
                                    <option value=""><?php echo h($L['contact_page']['select']); ?></option>
                                    <?php foreach ($L['contact_form']['ouiNon'] as $option): ?>
                                    <option value="<?php echo h($option); ?>"><?php echo h($option); ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-12">
                                <label class="form-label" for="attentes"><?php echo h($L['contact_form']['attentes']); ?></label>
                                <textarea class="form-control" id="attentes" name="attentes" rows="3" required></textarea>
                            </div>
                            <div class="col-12">
                                <label class="form-label" for="message"><?php echo h($L['contact_form']['message']); ?></label>
                                <textarea class="form-control" id="message" name="message" rows="3"></textarea>
                            </div>
                        </div>
                        <div class="form-check mt-3">
                            <input class="form-check-input" id="consentement" name="consentement" type="checkbox" value="1" required>
                            <label class="form-check-label" for="consentement"><?php echo h($L['contact_form']['consentement']); ?></label>
                        </div>
                    </fieldset>

                    <div id="contact-feedback" class="form-feedback" role="alert" hidden></div>
                    <button class="btn btn-elevate btn-lg w-100" id="contact-submit" type="submit"><?php echo h($L['contact_form']['submit']); ?></button>
                </form>
                <?php endif; ?>
            </div>

            <div class="col-lg-4">
                <aside class="contact-aside">
                    <h2><?php echo h($L['contact_page']['whatNext']); ?></h2>
                    <ol>
                        <li><?php echo h($L['contact_page']['step1']); ?></li>
                        <li><?php echo h($L['contact_page']['step2']); ?></li>
                        <li><?php echo h($L['contact_page']['step3']); ?></li>
                    </ol>
                    <div class="contact-aside-box">
                        <strong><?php echo h($L['contact_page']['directContact']); ?></strong>
                        <a href="mailto:<?php echo h($app['support_email']); ?>"><?php echo h($app['support_email']); ?></a>
                        <a href="tel:<?php echo h(preg_replace('/\s+/', '', $app['support_phone'])); ?>"><?php echo h($app['support_phone']); ?></a>
                    </div>
                    <p class="small-text"><?php echo h($L['contact_page']['noPrices']); ?></p>
                </aside>
            </div>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
