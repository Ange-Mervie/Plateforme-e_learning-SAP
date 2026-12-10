<?php
require_once __DIR__ . '/../includes/header.php';
$formation = $_GET['formation'] ?? '';
$module = $_GET['module'] ?? '';
$formateur = $_GET['formateur'] ?? '';
?>
    <section class="contact-hero">
        <div class="container">
            <div class="contact-breadcrumb">
                <a href="/"><?php echo h($nav['home']); ?></a> <span>â€º</span> <a href="/catalogue"><?php echo h($nav['catalogue']); ?></a> <span>â€º</span> <span><?php echo h($L['contact']['title']); ?></span>
            </div>
            <h1 class="contact-title"><?php echo h($L['contact']['title']); ?></h1>
            <p class="contact-subtitle"><?php echo h($L['contact']['subtitle']); ?></p>
            <a href="/catalogue" class="btn btn-outline"><?php echo h($L['contact']['back']); ?></a>
        </div>
    </section>

    <section class="container">
        <form id="contact-form" action="/api/contact.php" method="POST" class="contact-form card">
            <?php echo csrf_field(); ?>
            <input type="hidden" name="formation" value="<?php echo h($formation); ?>">
            <input type="hidden" name="module" value="<?php echo h($module); ?>">
            <input type="hidden" name="formateur" value="<?php echo h($formateur); ?>">

            <div class="form-section">
                <h3 class="form-section-title">ðŸ‘¤ <?php echo h($L['contact_form']['personalInfo']); ?></h3>
                <div class="form-grid">
                    <div class="form-group">
                        <label><?php echo h($L['contact_form']['nom']); ?></label>
                        <input type="text" name="nom" required value="">
                        <span class="form-error" id="err-nom"></span>
                    </div>
                    <div class="form-group">
                        <label><?php echo h($L['contact_form']['email']); ?></label>
                        <input type="email" name="email" required value="">
                        <span class="form-error" id="err-email"></span>
                    </div>
                    <div class="form-group">
                        <label><?php echo h($L['contact_form']['telephone']); ?></label>
                        <input type="tel" name="telephone" required value="">
                        <span class="form-error" id="err-telephone"></span>
                    </div>
                    <div class="form-group">
                        <label><?php echo h($L['contact_form']['ville']); ?></label>
                        <input type="text" name="ville" required value="">
                        <span class="form-error" id="err-ville"></span>
                    </div>
                    <div class="form-group">
                        <label><?php echo h($L['contact_form']['pays']); ?></label>
                        <input type="text" name="pays" required value="<?php echo $lang === 'fr' ? 'Cameroun' : 'Cameroon'; ?>">
                        <span class="form-error" id="err-pays"></span>
                    </div>
                    <div class="form-group">
                        <label><?php echo h($L['contact_form']['situation']); ?></label>
                        <select name="situation" required>
                            <option value=""><?php echo $lang === 'fr' ? 'SÃ©lectionner' : 'Select'; ?></option>
                            <?php foreach ($L['contact_form']['situations'] as $sit): ?>
                                <option value="<?php echo h($sit); ?>"><?php echo h($sit); ?></option>
                            <?php endforeach; ?>
                        </select>
                        <span class="form-error" id="err-situation"></span>
                    </div>
                </div>
            </div>

            <div class="form-section">
                <h3 class="form-section-title">ðŸ“š <?php echo h($L['contact_form']['formationInfo']); ?></h3>
                <div class="form-grid">
                    <div class="form-group">
                        <label><?php echo h($L['contact_form']['formationLabel']); ?></label>
                        <input type="text" name="formation" required value="<?php echo h($formation); ?>">
                        <span class="form-error" id="err-formation"></span>
                    </div>
                    <div class="form-group">
                        <label><?php echo h($L['contact_form']['moduleLabel']); ?></label>
                        <input type="text" name="module" value="<?php echo h($module); ?>">
                        <span class="form-error" id="err-module"></span>
                    </div>
                    <div class="form-group">
                        <label><?php echo h($L['contact_form']['formateurLabel']); ?></label>
                        <input type="text" name="formateur" value="<?php echo h($formateur); ?>">
                        <span class="form-error" id="err-formateur"></span>
                    </div>
                    <div class="form-group">
                        <label><?php echo h($L['contact_form']['niveau']); ?></label>
                        <select name="niveau" required>
                            <option value=""><?php echo $lang === 'fr' ? 'SÃ©lectionner' : 'Select'; ?></option>
                            <?php foreach ($L['contact_form']['niveaux'] as $niv): ?>
                                <option value="<?php echo h($niv); ?>"><?php echo h($niv); ?></option>
                            <?php endforeach; ?>
                        </select>
                        <span class="form-error" id="err-niveau"></span>
                    </div>
                    <div class="form-group">
                        <label><?php echo h($L['contact_form']['objectif']); ?></label>
                        <select name="objectif" required>
                            <option value=""><?php echo $lang === 'fr' ? 'SÃ©lectionner' : 'Select'; ?></option>
                            <?php foreach ($L['contact_form']['objectifs'] as $obj): ?>
                                <option value="<?php echo h($obj); ?>"><?php echo h($obj); ?></option>
                            <?php endforeach; ?>
                        </select>
                        <span class="form-error" id="err-objectif"></span>
                    </div>
                    <div class="form-group">
                        <label><?php echo h($L['contact_form']['mode']); ?></label>
                        <select name="mode" required>
                            <option value=""><?php echo $lang === 'fr' ? 'SÃ©lectionner' : 'Select'; ?></option>
                            <?php foreach ($L['contact_form']['modes'] as $mode): ?>
                                <option value="<?php echo h($mode); ?>"><?php echo h($mode); ?></option>
                            <?php endforeach; ?>
                        </select>
                        <span class="form-error" id="err-mode"></span>
                    </div>
                    <div class="form-group">
                        <label><?php echo h($L['contact_form']['disponibilite']); ?></label>
                        <select name="disponibilite" required>
                            <option value=""><?php echo $lang === 'fr' ? 'SÃ©lectionner' : 'Select'; ?></option>
                            <?php foreach ($L['contact_form']['disponibilites'] as $disp): ?>
                                <option value="<?php echo h($disp); ?>"><?php echo h($disp); ?></option>
                            <?php endforeach; ?>
                        </select>
                        <span class="form-error" id="err-disponibilite"></span>
                    </div>
                    <div class="form-group">
                        <label><?php echo h($L['contact_form']['dateDebut']); ?></label>
                        <input type="date" name="dateDebut">
                        <span class="form-error" id="err-dateDebut"></span>
                    </div>
                </div>
            </div>

            <div class="form-section">
                <h3 class="form-section-title">âš ï¸ <?php echo h($L['contact_form']['complementaryInfo']); ?></h3>
                <div class="form-grid">
                    <div class="form-group">
                        <label><?php echo h($L['contact_form']['dejaUtiliseSAP']); ?></label>
                        <select name="dejaUtiliseSAP" required>
                            <option value=""><?php echo $lang === 'fr' ? 'SÃ©lectionner' : 'Select'; ?></option>
                            <?php foreach ($L['contact_form']['ouiNon'] as $opt): ?>
                                <option value="<?php echo h($opt); ?>"><?php echo h($opt); ?></option>
                            <?php endforeach; ?>
                        </select>
                        <span class="form-error" id="err-dejaUtiliseSAP"></span>
                    </div>
                    <div class="form-group">
                        <label><?php echo h($L['contact_form']['dejaFormationSAP']); ?></label>
                        <select name="dejaFormationSAP" required>
                            <option value=""><?php echo $lang === 'fr' ? 'SÃ©lectionner' : 'Select'; ?></option>
                            <?php foreach ($L['contact_form']['ouiNon'] as $opt): ?>
                                <option value="<?php echo h($opt); ?>"><?php echo h($opt); ?></option>
                            <?php endforeach; ?>
                        </select>
                        <span class="form-error" id="err-dejaFormationSAP"></span>
                    </div>
                    <div class="form-group full-width">
                        <label><?php echo h($L['contact_form']['attentes']); ?></label>
                        <textarea name="attentes" rows="3" required></textarea>
                        <span class="form-error" id="err-attentes"></span>
                    </div>
                    <div class="form-group full-width">
                        <label><?php echo h($L['contact_form']['message']); ?></label>
                        <textarea name="message" rows="3"></textarea>
                        <span class="form-error" id="err-message"></span>
                    </div>
                </div>
                <div class="form-group consent-group">
                    <input type="checkbox" name="consentement" id="consentement" required>
                    <label for="consentement"><?php echo h($L['contact_form']['consentement']); ?></label>
                    <span class="form-error" id="err-consentement"><?php echo h($L['contact_form']['consentRequired']); ?></span>
                </div>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-primary btn-full" id="submit-btn"><?php echo h($L['contact_form']['submit']); ?></button>
            </div>
        </form>

        <div id="contact-success" class="contact-success card" style="display:none;">
            <div class="success-icon">âœ“</div>
            <h2><?php echo h($L['contact_form']['successTitle']); ?></h2>
            <p><?php echo h($L['contact_form']['successMessage']); ?></p>
            <div class="success-number">
                <span><?php echo h($L['contact_form']['requestNumber']); ?> :</span>
                <span id="request-number">â€”</span>
            </div>
            <a href="/catalogue" class="btn btn-primary"><?php echo h($L['contact_form']['back']); ?></a>
        </div>
    </section>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>


