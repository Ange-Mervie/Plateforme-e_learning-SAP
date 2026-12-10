<?php
require_once __DIR__ . '/../includes/header.php';
?>
    <section class="formateurs-hero">
        <div class="formateurs-hero-overlay"></div>
        <div class="formateurs-hero-content container">
            <p class="formateurs-eyebrow"><?php echo h($nav['formateurs'] ?? 'Formateurs'); ?></p>
            <h1 class="formateurs-title"><?php echo h($L['formateurs']['title']); ?></h1>
            <p class="formateurs-subtitle"><?php echo h($L['formateurs']['subtitle']); ?></p>
        </div>
    </section>

    <section class="container">
        <div class="trainers-grid">
            <?php
            $trainers = [
                [
                    'slug' => 'mr-legima',
                    'name' => 'Mr. Legima',
                    'title' => 'Formateur SAP & Odoo',
                    'photo' => '/assets/images/2.jpg',
                    'specialties' => ['SAP FI/CO', 'Odoo ComptabilitÃ©', 'ERP'],
                    'yearsExperience' => null,
                    'bio' => 'Formateur spÃ©cialisÃ© en solutions ERP, il accompagne les apprenants sur les modules financiers SAP et les applications de comptabilitÃ© Odoo avec une approche pratique orientÃ©e mÃ©tier.',
                    'bioEn' => 'ERP trainer specializing in SAP financial modules and Odoo accounting applications, supporting learners with a practical, business-oriented approach.',
                    'courseSlugs' => ['fi-comptabilite-generale', 'odoo-comptabilite'],
                    'tracks' => ['sap', 'odoo'],
                ],
                [
                    'slug' => 'mr-chami',
                    'name' => 'Mr. Chami',
                    'title' => 'Formateur SAP & Odoo',
                    'photo' => '/assets/images/3.jpg',
                    'specialties' => ['SAP MM/SD', 'Odoo Ventes & Achats', 'Logistique'],
                    'yearsExperience' => null,
                    'bio' => 'Formateur expert en processus logistiques et commerciaux, il intervient sur SAP MM/SD ainsi que sur les applications Odoo Ventes, Achats et Inventaire.',
                    'bioEn' => 'Trainer expert in logistics and commercial processes, delivering courses on SAP MM/SD as well as Odoo Sales, Purchase, and Inventory apps.',
                    'courseSlugs' => ['mm-achats-stocks', 'sd-ventes-distribution', 'odoo-ventes-achats'],
                    'tracks' => ['sap', 'odoo'],
                ],
                [
                    'slug' => 'mr-ivo-babila',
                    'name' => 'Mr. Ivo Babila',
                    'title' => 'Formateur SAP & Odoo',
                    'photo' => '/assets/images/4.jpg',
                    'specialties' => ['SAP ABAP', 'Odoo Technique', 'IntÃ©gration ERP'],
                    'yearsExperience' => null,
                    'bio' => 'Formateur technique SAP et Odoo, il accompagne les apprenants sur le dÃ©veloppement, la personnalisation et l\'intÃ©gration des solutions ERP.',
                    'bioEn' => 'Technical SAP and Odoo trainer, supporting learners in development, customization, and integration of ERP solutions.',
                    'courseSlugs' => ['abap-fondamentaux', 'odoo-technique'],
                    'tracks' => ['sap', 'odoo'],
                ],
            ];
            foreach ($trainers as $trainer):
            $name = $trainer['name'];
            $bio = $lang === 'fr' ? $trainer['bio'] : $trainer['bioEn'];
            $initials = strtoupper(substr(str_replace(' ', '', $name), 0, 2));
            ?>
            <article class="trainer-card card">
                <div class="trainer-image">
                    <img src="<?php echo h($trainer['photo']); ?>" alt="<?php echo h($name); ?>">
                    <span class="trainer-cert">Expert certifiÃ©</span>
                </div>
                <div class="trainer-content">
                    <div class="trainer-header">
                        <div class="trainer-avatar"><?php echo h($initials); ?></div>
                        <div class="trainer-info">
                            <h2><?php echo h($name); ?></h2>
                            <p class="trainer-role"><?php echo h($trainer['title']); ?></p>
                            <p class="trainer-org">Cabinet IBN Group</p>
                        </div>
                    </div>
                    <div class="trainer-tags">
                        <?php foreach ($trainer['tracks'] as $track): ?>
                            <span class="track-tag track-<?php echo h($track); ?>"><?php echo $track === 'sap' ? 'SAP Training' : 'Odoo Training'; ?></span>
                        <?php endforeach; ?>
                        <?php foreach ($trainer['specialties'] as $spec): ?>
                            <span class="specialty-tag"><?php echo h($spec); ?></span>
                        <?php endforeach; ?>
                    </div>
                    <div class="trainer-stats grid-2">
                        <div class="stat">
                            <div class="stat-label"><?php echo h($L['formateurs']['experience']); ?></div>
                            <div class="stat-value"><?php echo $trainer['yearsExperience'] !== null ? h($trainer['yearsExperience'] . ' ' . $L['formateurs']['years']) : 'â€”'; ?></div>
                        </div>
                        <div class="stat">
                            <div class="stat-label"><?php echo h($L['formateurs']['coursesTaught']); ?></div>
                            <div class="stat-value"><?php echo count($trainer['courseSlugs']); ?> modules</div>
                        </div>
                    </div>
                    <p class="trainer-bio"><?php echo h($bio); ?></p>
                    <div class="trainer-actions">
                        <a href="/contact" class="btn btn-primary btn-full">
                            ðŸ“§ <?php echo $lang === 'fr' ? 'Contacter le formateur' : 'Contact trainer'; ?>
                        </a>
                        <a href="/catalogue" class="btn btn-outline btn-full">
                            <?php echo $lang === 'fr' ? 'Consulter ses cours' : 'View courses'; ?>
                        </a>
                    </div>
                </div>
            </article>
            <?php endforeach; ?>
        </div>

        <div class="trainer-banner card bg-navy text-white text-center">
            <h2><?php echo $lang === 'fr' ? $L['formateurs']['expertTitle'] : $L['formateurs']['expertTitle']; ?></h2>
            <p><?php echo $lang === 'fr' ? $L['formateurs']['expertText'] : $L['formateurs']['expertText']; ?></p>
            <a href="/contact" class="btn btn-outline-white">
                <?php echo $lang === 'fr' ? $L['formateurs']['proposeCourse'] : $L['formateurs']['proposeCourse']; ?> <span>â†’</span>
            </a>
        </div>
    </section>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>


