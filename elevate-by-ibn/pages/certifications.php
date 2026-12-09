<?php
require_once __DIR__ . '/../includes/header.php';
$track = isset($_GET['track']) && $_GET['track'] === 'odoo' ? 'odoo' : 'sap';
?>
    <section class="certifications-hero">
        <div class="certifications-hero-overlay"></div>
        <div class="certifications-hero-content container">
            <p class="certifications-track"><?php echo $track === 'sap' ? $L['nav']['sapTraining'] : $L['nav']['odooTraining']; ?></p>
            <h2 class="certifications-title"><?php echo $lang === 'fr' ? 'Certifications & Examens blancs' : 'Certifications & Mock Exams'; ?></h2>
            <p class="certifications-subtitle"><?php echo $lang === 'fr' ? 'Testez vos connaissances et prÃ©parez votre attestation ELEVATE By IBN.' : 'Test your knowledge and prepare your ELEVATE By IBN certificate.'; ?></p>
            <div class="catalogue-track-switch">
                <a href="/certifications?track=sap" class="track-btn <?php echo $track === 'sap' ? 'active' : ''; ?>"><?php echo h($L['nav']['sapTraining']); ?></a>
                <a href="/certifications?track=odoo" class="track-btn <?php echo $track === 'odoo' ? 'active' : ''; ?>"><?php echo h($L['nav']['odooTraining']); ?></a>
            </div>
        </div>
    </section>

    <section class="container">
        <section class="examens section">
            <div class="examens-header">
                <div>
                    <h3><?php echo $lang === 'fr' ? 'Espace A â€” Examens blancs gratuits' : 'Space A â€” Free Mock Exams'; ?></h3>
                    <p><?php echo $lang === 'fr' ? 'Ã‰valuez votre niveau sans connexion.' : 'Assess your level without login.'; ?></p>
                </div>
                <a href="/evaluation" class="btn btn-primary">
                    â–¶ <?php echo $lang === 'fr' ? 'Passer un examen' : 'Take an exam'; ?>
                </a>
            </div>
            <div class="examens-grid">
                <?php
                $examensSapFr = [
                    ['module' => 'SAP FI', 'title' => 'ComptabilitÃ© GÃ©nÃ©rale', 'questions' => 20, 'temps' => 30],
                    ['module' => 'SAP MM', 'title' => 'Achats & Stocks', 'questions' => 20, 'temps' => 30],
                    ['module' => 'SAP SD', 'title' => 'Ventes & Distribution', 'questions' => 20, 'temps' => 30],
                    ['module' => 'SAP ABAP', 'title' => 'DÃ©veloppement', 'questions' => 25, 'temps' => 45],
                ];
                $examensSapEn = [
                    ['module' => 'SAP FI', 'title' => 'General Ledger', 'questions' => 20, 'temps' => 30],
                    ['module' => 'SAP MM', 'title' => 'Purchasing & Inventory', 'questions' => 20, 'temps' => 30],
                    ['module' => 'SAP SD', 'title' => 'Sales & Distribution', 'questions' => 20, 'temps' => 30],
                    ['module' => 'SAP ABAP', 'title' => 'Development', 'questions' => 25, 'temps' => 45],
                ];
                $examensOdooFr = [
                    ['module' => 'Odoo', 'title' => 'ComptabilitÃ©', 'questions' => 20, 'temps' => 30],
                    ['module' => 'Odoo', 'title' => 'Ventes & Achats', 'questions' => 20, 'temps' => 30],
                    ['module' => 'Odoo', 'title' => 'Technique & Personnalisation', 'questions' => 20, 'temps' => 30],
                ];
                $examensOdooEn = [
                    ['module' => 'Odoo', 'title' => 'Accounting', 'questions' => 20, 'temps' => 30],
                    ['module' => 'Odoo', 'title' => 'Sales & Purchase', 'questions' => 20, 'temps' => 30],
                    ['module' => 'Odoo', 'title' => 'Technical & Customization', 'questions' => 20, 'temps' => 30],
                ];

                $examens = $track === 'sap' ? ($lang === 'fr' ? $examensSapFr : $examensSapEn) : ($lang === 'fr' ? $examensOdooFr : $examensOdooEn);
                $logoSrc = $track === 'odoo' ? '/assets/images/odoo-logo.svg' : '/assets/images/sap-logo.svg';
                foreach ($examens as $i => $exam):
                ?>
                <div class="examen-card card">
                    <div class="examen-header">
                        <img src="<?php echo h($logoSrc); ?>" alt="<?php echo h($exam['module']); ?>" class="examen-logo">
                        <span class="examen-module"><?php echo h($exam['module']); ?></span>
                    </div>
                    <h4 class="examen-title"><?php echo h($exam['title']); ?></h4>
                    <div class="examen-stats">
                        <div class="stat">
                            <span class="stat-number"><?php echo h($exam['questions']); ?></span>
                            <span class="stat-label"><?php echo $lang === 'fr' ? 'questions' : 'questions'; ?></span>
                        </div>
                        <div class="stat">
                            <span class="stat-number"><?php echo h($exam['temps']); ?> min</span>
                            <span class="stat-label"><?php echo $lang === 'fr' ? 'chrono' : 'timer'; ?></span>
                        </div>
                        <div class="stat stat-free">
                            <span class="stat-number"><?php echo $lang === 'fr' ? 'Gratuit' : 'Free'; ?></span>
                            <span class="stat-label"></span>
                        </div>
                    </div>
                    <a href="/evaluation?module=<?php echo urlencode($exam['module']); ?>" class="text-link"><?php echo $lang === 'fr' ? 'Commencer l\'examen' : 'Start exam'; ?> â†’</a>
                </div>
                <?php endforeach; ?>
            </div>

            <?php
            $certs = [
                [
                    'slug' => 'cert-s4hana-finance',
                    'title' => 'Certification S/4HANA Finance',
                    'titleEn' => 'S/4HANA Finance Certification',
                    'code' => 'C_TS4FI',
                    'officialName' => 'SAP Certified Associate â€“ SAP S/4HANA Cloud Private Edition, Financial Accounting',
                    'track' => 'sap',
                ],
                [
                    'slug' => 'cert-s4hana-logistique',
                    'title' => 'Certification S/4HANA Logistique',
                    'titleEn' => 'S/4HANA Logistics Certification',
                    'code' => 'C_S4CFI',
                    'officialName' => 'SAP Certified Associate â€“ SAP S/4HANA Cloud Public Edition, Implementation Consultant',
                    'track' => 'sap',
                ],
                [
                    'slug' => 'cert-abap',
                    'title' => 'Certification ABAP',
                    'titleEn' => 'ABAP Certification',
                    'code' => 'C_ABAPD_2309',
                    'officialName' => 'SAP Certified Development Associate â€“ ABAP',
                    'track' => 'sap',
                ],
                [
                    'slug' => 'cert-odoo-fonctionnel',
                    'title' => 'Certification Odoo Fonctionnel',
                    'titleEn' => 'Odoo Functional Certification',
                    'code' => 'ODOO-FUNC',
                    'officialName' => 'Certification fonctionnelle Odoo (ComptabilitÃ©, Ventes, Achats)',
                    'track' => 'odoo',
                ],
                [
                    'slug' => 'cert-odoo-technique',
                    'title' => 'Certification Odoo Technique',
                    'titleEn' => 'Odoo Technical Certification',
                    'code' => 'ODOO-TECH',
                    'officialName' => 'Certification technique Odoo (Personnalisation et dÃ©veloppement)',
                    'track' => 'odoo',
                ],
            ];
            $certsFiltered = array_filter($certs, function($c) use ($track) { return $c['track'] === $track; });
            if (!empty($certsFiltered)):
            ?>
            <div class="certifications-path">
                <h4><?php echo $lang === 'fr' ? 'Certifications du parcours' : 'Path certifications'; ?></h4>
                <div class="certs-grid">
                    <?php foreach ($certsFiltered as $c):
                    $ctitle = $lang === 'fr' ? $c['title'] : $c['titleEn'];
                    ?>
                    <div class="cert-card card">
                        <div class="cert-header">
                            <span>ðŸ†</span>
                            <span class="cert-code"><?php echo h($c['code']); ?></span>
                        </div>
                        <h5 class="cert-title"><?php echo h($ctitle); ?></h5>
                        <p class="cert-official"><?php echo h($c['officialName']); ?></p>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
            <?php endif; ?>

            <div class="exam-disclaimer card bg-amber">
                <div class="disclaimer-content">
                    <span>ðŸ›¡ï¸</span>
                    <p><?php echo $lang === 'fr' ? 'Ces examens blancs sont des outils d\'entraÃ®nement. Ils ne constituent pas une certification officielle et ne dÃ©livrent pas d\'attestation automatiquement.' : 'These mock exams are practice tools. They are not official certifications and do not automatically issue a certificate.'; ?></p>
                </div>
            </div>
        </section>

        <section class="attestation section">
            <div class="attestation-header">
                <h3><?php echo $lang === 'fr' ? 'Espace B â€” Attestations ELEVATE By IBN' : 'Space B â€” ELEVATE By IBN Certificates'; ?></h3>
                <p><?php echo $lang === 'fr' ? 'Comment obtenir votre attestation aprÃ¨s validation pÃ©dagogique.' : 'How to obtain your certificate after pedagogical validation.'; ?></p>
            </div>
            <div class="attestation-grid">
                <div class="attestation-steps">
                    <?php
                    $etapes = $lang === 'fr' ? [
                        'Contactez ELEVATE By IBN via le formulaire',
                        'Ã‰changez avec un formateur',
                        'DÃ©finissez votre parcours de formation',
                        'Suivez la formation convenue',
                        'RÃ©alisez les exercices et travaux pratiques',
                        'Passez l\'Ã©valuation finale',
                        'Recevez votre attestation ELEVATE By IBN',
                    ] : [
                        'Contact ELEVATE By IBN via the form',
                        'Talk with a trainer',
                        'Define your training path',
                        'Follow the agreed training',
                        'Complete exercises and practical work',
                        'Take the final assessment',
                        'Receive your ELEVATE By IBN certificate',
                    ];
                    foreach ($etapes as $i => $etape):
                    ?>
                    <div class="etape-item">
                        <div class="etape-number"><?php echo $i + 1; ?></div>
                        <p><?php echo h($etape); ?></p>
                    </div>
                    <?php endforeach; ?>
                </div>
                <div class="attestation-info card">
                    <h4><?php echo $lang === 'fr' ? 'Points importants' : 'Important notes'; ?></h4>
                    <ul class="attestation-list">
                        <li>âœ“ <?php echo $lang === 'fr' ? 'Aucune connexion requise pour les examens blancs' : 'No login required for mock exams'; ?></li>
                        <li>âœ“ <?php echo $lang === 'fr' ? 'L\'attestation est dÃ©livrÃ©e uniquement aprÃ¨s validation par un formateur' : 'Certificate issued only after trainer validation'; ?></li>
                        <li>âœ“ <?php echo $lang === 'fr' ? 'L\'attestation ELEVATE By IBN n\'est pas une certification officielle' : 'The ELEVATE By IBN certificate is not an official certification'; ?></li>
                        <li>âœ“ <?php echo $lang === 'fr' ? 'Contactez un formateur pour dÃ©finir votre parcours' : 'Contact a trainer to define your path'; ?></li>
                    </ul>
                    <a href="/contact" class="btn btn-primary">
                        ðŸ“§ <?php echo $lang === 'fr' ? 'Contacter un formateur' : 'Contact a trainer'; ?>
                    </a>
                </div>
            </div>
        </section>
    </section>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>


