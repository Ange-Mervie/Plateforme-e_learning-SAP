<?php
require_once __DIR__ . '/../includes/header.php';
$track = isset($_GET['track']) && $_GET['track'] === 'odoo' ? 'odoo' : 'sap';
?>
    <section class="catalogue-hero">
        <div class="catalogue-hero-overlay"></div>
        <div class="catalogue-hero-content container">
            <p class="catalogue-track"><?php echo $track === 'sap' ? $L['nav']['sapTraining'] : $L['nav']['odooTraining']; ?></p>
            <h1 class="catalogue-title"><?php echo h($L['parcours']['title']); ?></h1>
            <p class="catalogue-subtitle"><?php echo h($L['parcours']['subtitle']); ?></p>
            <div class="catalogue-track-switch">
                <a href="/parcours?track=sap" class="track-btn <?php echo $track === 'sap' ? 'active' : ''; ?>"><?php echo h($L['nav']['sapTraining']); ?></a>
                <a href="/parcours?track=odoo" class="track-btn <?php echo $track === 'odoo' ? 'active' : ''; ?>"><?php echo h($L['nav']['odooTraining']); ?></a>
            </div>
        </div>
    </section>

    <section class="container">
        <div class="parcours-grid">
            <?php
            $parcours = [
                [
                    'slug' => 'sap-functional-consultant',
                    'title' => 'Consultant SAP Finance',
                    'titleEn' => 'SAP Finance Consultant',
                    'summary' => 'De la comptabilitÃ© gÃ©nÃ©rale au contrÃ´le de gestion, jusqu\'Ã  S/4HANA Finance.',
                    'summaryEn' => 'From general ledger to controlling, up to S/4HANA Finance.',
                    'family' => 'finance',
                    'audience' => ['Comptables', 'ContrÃ´leurs de gestion'],
                    'steps' => [
                        ['courseSlug' => 'fi-comptabilite-generale', 'order' => 1],
                    ],
                    'totalHours' => 6,
                    'certificationTarget' => 'S/4HANA Finance',
                    'track' => 'sap',
                ],
                [
                    'slug' => 'sap-logistique',
                    'title' => 'Consultant SAP Logistique',
                    'titleEn' => 'SAP Logistics Consultant',
                    'summary' => 'Achats, stocks, ventes et distribution : la chaÃ®ne logistique complÃ¨te.',
                    'summaryEn' => 'Purchasing, inventory, sales, and distribution: the complete logistics chain.',
                    'family' => 'logistique',
                    'audience' => ['Acheteurs', 'Logisticiens'],
                    'steps' => [
                        ['courseSlug' => 'mm-achats-stocks', 'order' => 1],
                        ['courseSlug' => 'sd-ventes-distribution', 'order' => 2],
                    ],
                    'totalHours' => 10,
                    'certificationTarget' => 'Logistique',
                    'track' => 'sap',
                ],
                [
                    'slug' => 'sap-abap-dev',
                    'title' => 'DÃ©veloppeur SAP ABAP',
                    'titleEn' => 'SAP ABAP Developer',
                    'summary' => 'Apprenez les fondamentaux du dÃ©veloppement ABAP pour SAP.',
                    'summaryEn' => 'Learn the fundamentals of ABAP development for SAP.',
                    'family' => 'technique',
                    'audience' => ['DÃ©veloppeurs', 'Ã‰tudiants'],
                    'steps' => [
                        ['courseSlug' => 'abap-fondamentaux', 'order' => 1],
                    ],
                    'totalHours' => 8,
                    'certificationTarget' => 'ABAP',
                    'track' => 'sap',
                ],
                [
                    'slug' => 'odoo-fonctionnel',
                    'title' => 'Parcours Odoo Fonctionnel',
                    'titleEn' => 'Odoo Functional Path',
                    'summary' => 'MaÃ®trisez les applications Odoo ComptabilitÃ©, Ventes et Achats pour piloter votre activitÃ©.',
                    'summaryEn' => 'Master Odoo Accounting, Sales, and Purchase apps to run your business.',
                    'family' => 'odoo-fonctionnel',
                    'audience' => ['Comptables', 'Responsables commerciaux', 'Gestionnaires'],
                    'steps' => [
                        ['courseSlug' => 'odoo-comptabilite', 'order' => 1],
                        ['courseSlug' => 'odoo-ventes-achats', 'order' => 2],
                    ],
                    'totalHours' => 12,
                    'certificationTarget' => 'Odoo Functional',
                    'track' => 'odoo',
                ],
                [
                    'slug' => 'odoo-technique',
                    'title' => 'Parcours Odoo Technique',
                    'titleEn' => 'Odoo Technical Path',
                    'summary' => 'Apprenez Ã  personnaliser et adapter Odoo aux besoins mÃ©tier de votre organisation.',
                    'summaryEn' => 'Learn to customize and adapt Odoo to your organization\'s business needs.',
                    'family' => 'odoo-technique',
                    'audience' => ['DÃ©veloppeurs', 'Consultants techniques'],
                    'steps' => [
                        ['courseSlug' => 'odoo-technique', 'order' => 1],
                    ],
                    'totalHours' => 8,
                    'certificationTarget' => 'Odoo Technical',
                    'track' => 'odoo',
                ],
            ];

            $courses = [
                'fi-comptabilite-generale' => ['title' => 'SAP FI â€” ComptabilitÃ© gÃ©nÃ©rale', 'titleEn' => 'SAP FI â€” General Ledger', 'level' => 'Fondamentaux', 'image' => '/assets/images/courses/fi.jpg'],
                'mm-achats-stocks' => ['title' => 'SAP MM â€” Achats et stocks', 'titleEn' => 'SAP MM â€” Purchasing and Inventory', 'level' => 'Fondamentaux', 'image' => '/assets/images/courses/mm.jpg'],
                'sd-ventes-distribution' => ['title' => 'SAP SD â€” Ventes et distribution', 'titleEn' => 'SAP SD â€” Sales and Distribution', 'level' => 'Fondamentaux', 'image' => '/assets/images/courses/sd.jpg'],
                'abap-fondamentaux' => ['title' => 'SAP ABAP â€” Fondamentaux', 'titleEn' => 'SAP ABAP â€” Fundamentals', 'level' => 'DÃ©couverte', 'image' => '/assets/images/courses/abap.jpg'],
                'odoo-comptabilite' => ['title' => 'Odoo â€” ComptabilitÃ©', 'titleEn' => 'Odoo â€” Accounting', 'level' => 'Fondamentaux', 'image' => '/assets/images/courses/odoo-comptabilite.jpg'],
                'odoo-ventes-achats' => ['title' => 'Odoo â€” Ventes & Achats', 'titleEn' => 'Odoo â€” Sales & Purchase', 'level' => 'Fondamentaux', 'image' => '/assets/images/courses/odoo-ventes.jpg'],
                'odoo-technique' => ['title' => 'Odoo â€” Technique & Personnalisation', 'titleEn' => 'Odoo â€” Technical & Customization', 'level' => 'Consultant', 'image' => '/assets/images/courses/odoo-technique.jpg'],
            ];

            $filtered = array_filter($parcours, function($p) use ($track) { return $p['track'] === $track; });

            foreach ($filtered as $p):
            $firstStep = $p['steps'][0] ?? null;
            $firstCourse = $firstStep ? ($courses[$firstStep['courseSlug']] ?? null) : null;
            $title = $lang === 'fr' ? $p['title'] : $p['titleEn'];
            $summary = $lang === 'fr' ? $p['summary'] : $p['summaryEn'];
            $cover = $p['track'] === 'odoo' ? '/assets/images/odoo-logo.svg' : ($firstCourse ? $firstCourse['image'] : '/assets/images/courses/hero.svg');
            $logo = $p['track'] === 'odoo' ? '/assets/images/odoo-logo.svg' : '/assets/images/sap-logo.svg';
            $targetUrl = $firstStep ? '/formation/' . $firstStep['courseSlug'] : ('/catalogue?track=' . $track);
            ?>
            <article class="parcours-card card">
                <div class="parcours-image">
                    <img src="<?php echo h($cover); ?>" alt="<?php echo h($title); ?>">
                    <div class="parcours-badge">
                        <img src="<?php echo h($logo); ?>" alt="<?php echo h($p['track']); ?>" class="track-logo">
                        <span class="parcours-hours"><?php echo h($p['totalHours']); ?> h</span>
                    </div>
                </div>
                <div class="parcours-content">
                    <span class="parcours-family"><?php echo h($p['family']); ?></span>
                    <h2 class="parcours-title"><?php echo h($title); ?></h2>
                    <p class="parcours-summary"><?php echo h($summary); ?></p>
                    <div class="parcours-audience">
                        <?php foreach ($p['audience'] as $aud): ?>
                            <span class="audience-tag"><?php echo h($aud); ?></span>
                        <?php endforeach; ?>
                    </div>
                    <div class="parcours-modules">
                        <p class="modules-label"><?php echo h($L['parcours']['modulesIncluded']); ?></p>
                        <ol class="modules-list">
                            <?php foreach ($p['steps'] as $step): ?>
                            <?php $sc = $courses[$step['courseSlug']] ?? null; ?>
                            <li class="module-item">
                                <span class="module-number"><?php echo h($step['order']); ?></span>
                                <div class="module-info">
                                    <div class="module-title"><?php echo h($sc ? ($lang === 'fr' ? $sc['title'] : $sc['titleEn']) : $step['courseSlug']); ?></div>
                                    <?php if ($sc): ?><div class="module-level"><?php echo h($sc['level']); ?></div><?php endif; ?>
                                </div>
                            </li>
                            <?php endforeach; ?>
                        </ol>
                    </div>
                    <?php if ($p['certificationTarget']): ?>
                    <div class="parcours-cert">
                        <span>ðŸ†</span> <?php echo h($L['parcours']['target']); ?> <strong><?php echo h($p['certificationTarget']); ?></strong>
                    </div>
                    <?php endif; ?>
                    <a href="<?php echo h($targetUrl); ?>" class="btn btn-primary"><?php echo h($L['parcours']['discover']); ?> <span>â†’</span></a>
                </div>
            </article>
            <?php endforeach; ?>
        </div>
    </section>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>


