<?php
require_once __DIR__ . '/../config/app.php';
require_once __DIR__ . '/../includes/data.php';

$lang = current_lang();
$isEn = $lang === 'en';
$pageTitle = $isEn ? 'Contact a trainer' : 'Contacter un formateur';
$pageDescription = $isEn
    ? 'Describe your SAP or Odoo training goal. ELEVATE By IBN will reply with a realistic next step.'
    : 'Décrivez votre objectif de formation SAP ou Odoo. ELEVATE By IBN vous répondra avec une prochaine étape réaliste.';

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
<section class="page-hero page-hero-contact">
    <div class="container">
        <nav class="breadcrumb-light" aria-label="Breadcrumb">
            <a href="/"><?php echo h($nav['home']); ?></a>
            <span>/</span>
            <span><?php echo h($L['contact']['title']); ?></span>
        </nav>
        <span class="eyebrow eyebrow-light"><?php echo $isEn ? 'Human support' : 'Accompagnement humain'; ?></span>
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
                        <a href="/contact" class="btn btn-elevate-outline"><?php echo $isEn ? 'Send another request' : 'Envoyer une autre demande'; ?></a>
                    </div>
                </div>
                <?php else: ?>
                <?php if ($hasError): ?>
                <div class="alert alert-danger" role="alert">
                    <?php echo $isEn ? 'The request could not be saved. Please check the fields and try again.' : 'La demande n’a pas pu être enregistrée. Vérifiez les champs et réessayez.'; ?>
                </div>
                <?php endif; ?>

                <form id="contact-form" class="contact-form" action="/api/contact" method="post" data-contact-form
                      data-success-title="<?php echo h($L['contact_form']['successTitle']); ?>"
                      data-success-message="<?php echo h($L['contact_form']['successMessage']); ?>"
                      data-request-label="<?php echo h($L['contact_form']['requestNumber']); ?>"
                      data-back-label="<?php echo h($L['contact_form']['back']); ?>"
                      data-again-label="<?php echo $isEn ? 'Send another request' : 'Envoyer une autre demande'; ?>">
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
                                    <option value=""><?php echo $isEn ? 'Select' : 'Sélectionner'; ?></option>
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
                                <input class="form-control" id="pays" name="pays" type="text" value="<?php echo $isEn ? 'Cameroon' : 'Cameroun'; ?>" autocomplete="country-name">
                            </div>
                        </div>
                    </fieldset>

                    <fieldset class="form-section">
                        <legend><span>2</span><?php echo h($L['contact_form']['formationInfo']); ?></legend>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label" for="formation"><?php echo h($L['contact_form']['formationLabel']); ?></label>
                                <select class="form-select" id="formation" name="formation" required>
                                    <option value=""><?php echo $isEn ? 'Select a course' : 'Sélectionner une formation'; ?></option>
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
                                    <option value="autre" <?php echo ($formationParam !== '' && !$prefilledCourse) ? 'selected' : ''; ?>><?php echo $isEn ? 'Other / not sure yet' : 'Autre / pas encore décidé'; ?></option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label" for="module"><?php echo h($L['contact_form']['moduleLabel']); ?></label>
                                <input class="form-control" id="module" name="module" type="text" value="<?php echo h($moduleParam); ?>">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label" for="formateur"><?php echo h($L['contact_form']['formateurLabel']); ?></label>
                                <select class="form-select" id="formateur" name="formateur">
                                    <option value=""><?php echo $isEn ? 'No preference' : 'Sans préférence'; ?></option>
                                    <?php foreach ($trainers as $trainer): ?>
                                    <option value="<?php echo h($trainer['slug']); ?>" <?php echo $trainerParam === $trainer['slug'] ? 'selected' : ''; ?>><?php echo h($trainer['name']); ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label" for="niveau"><?php echo h($L['contact_form']['niveau']); ?></label>
                                <select class="form-select" id="niveau" name="niveau" required>
                                    <option value=""><?php echo $isEn ? 'Select' : 'Sélectionner'; ?></option>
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
                                    <option value=""><?php echo $isEn ? 'Select' : 'Sélectionner'; ?></option>
                                    <?php foreach ($L['contact_form']['objectifs'] as $option): ?>
                                    <option value="<?php echo h($option); ?>"><?php echo h($option); ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label" for="mode"><?php echo h($L['contact_form']['mode']); ?></label>
                                <select class="form-select" id="mode" name="mode" required>
                                    <option value=""><?php echo $isEn ? 'Select' : 'Sélectionner'; ?></option>
                                    <?php foreach ($L['contact_form']['modes'] as $option): ?>
                                    <option value="<?php echo h($option); ?>"><?php echo h($option); ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label" for="disponibilite"><?php echo h($L['contact_form']['disponibilite']); ?></label>
                                <select class="form-select" id="disponibilite" name="disponibilite" required>
                                    <option value=""><?php echo $isEn ? 'Select' : 'Sélectionner'; ?></option>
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
                                    <option value=""><?php echo $isEn ? 'Select' : 'Sélectionner'; ?></option>
                                    <?php foreach ($L['contact_form']['ouiNon'] as $option): ?>
                                    <option value="<?php echo h($option); ?>"><?php echo h($option); ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label" for="deja_formation_sap"><?php echo h($L['contact_form']['dejaFormationSAP']); ?></label>
                                <select class="form-select" id="deja_formation_sap" name="deja_formation_sap" required>
                                    <option value=""><?php echo $isEn ? 'Select' : 'Sélectionner'; ?></option>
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
                    <h2><?php echo $isEn ? 'What happens next?' : 'Et ensuite ?'; ?></h2>
                    <ol>
                        <li><?php echo $isEn ? 'Your request is recorded with a reference number.' : 'Votre demande est enregistrée avec un numéro de référence.'; ?></li>
                        <li><?php echo $isEn ? 'A team member reviews your goal and current level.' : 'Un membre de l’équipe examine votre objectif et votre niveau.'; ?></li>
                        <li><?php echo $isEn ? 'We contact you to clarify the format, pace and next steps.' : 'Nous vous contactons pour préciser le format, le rythme et les prochaines étapes.'; ?></li>
                    </ol>
                    <div class="contact-aside-box">
                        <strong><?php echo $isEn ? 'Direct contact' : 'Contact direct'; ?></strong>
                        <a href="mailto:<?php echo h($app['support_email']); ?>"><?php echo h($app['support_email']); ?></a>
                        <a href="tel:<?php echo h(preg_replace('/\s+/', '', $app['support_phone'])); ?>"><?php echo h($app['support_phone']); ?></a>
                    </div>
                    <p class="small-text"><?php echo $isEn ? 'We do not display prices online. The scope and terms are confirmed after discussion.' : 'Nous n’affichons pas de prix en ligne. Le périmètre et les conditions sont confirmés après échange.'; ?></p>
                </aside>
            </div>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
