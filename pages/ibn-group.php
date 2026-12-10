<?php
require_once __DIR__ . '/../includes/header.php';
?>
    <section class="ibn-group-hero">
        <div class="ibn-group-hero-overlay"></div>
        <div class="ibn-group-hero-content container">
            <span class="ibn-badge">
                <span>ðŸ¢</span> IBN Group
            </span>
            <h1 class="ibn-group-title"><?php echo $lang === 'fr' ? $L['ibnGroup']['heroTitle'] : $L['ibnGroup']['heroTitle']; ?></h1>
            <p class="ibn-group-subtitle"><?php echo $lang === 'fr' ? $L['ibnGroup']['heroSubtitle'] : $L['ibnGroup']['heroSubtitle']; ?></p>
            <div class="ibn-group-actions">
                <a href="<?php echo h($app['ibn_linkedin']); ?>" target="_blank" rel="noopener noreferrer" class="btn btn-outline-white">
                    <span>ðŸ”—</span> <?php echo $lang === 'fr' ? $L['ibnGroup']['followLinkedin'] : $L['ibnGroup']['followLinkedin']; ?>
                </a>
            </div>
        </div>
    </section>

    <section class="container">
        <section class="ibn-group-intro">
            <div class="intro-grid">
                <div class="intro-text">
                    <h2><?php echo $lang === 'fr' ? 'IBN Group Expert SAP en Afrique' : 'IBN Group SAP Expert in Africa'; ?></h2>
                    <p><?php echo $lang === 'fr' ? 'IBN Group est une entreprise de conseil en technologies et solutions d\'entreprise basÃ©e Ã  Douala, Cameroun, avec une prÃ©sence opÃ©rationnelle Ã  YaoundÃ© et un rÃ©seau de consultants en Afrique du Sud et en Allemagne. FondÃ©e comme cabinet SAP spÃ©cialisÃ©, IBN Group accompagne les organisations africaines dans leur transformation digitale, de la stratÃ©gie Ã  l\'implÃ©mentation.' : 'IBN Group is a technology and enterprise solutions consulting company based in Douala, Cameroon, with an operational presence in YaoundÃ© and a network of consultants in South Africa and Germany. Founded as a SAP specialist firm, it supports African organizations in their digital transformation, from strategy to implementation.'; ?></p>
                    <p><?php echo $lang === 'fr' ? 'Nous intervenons sur les modules SAP FI, CO, MM, SD, ABAP et S/4HANA, avec des certifications officielles et un partenariat avec IICFIP et Canopus pour les licences SAP.' : 'We work on SAP FI, CO, MM, SD, ABAP and S/4HANA modules, with official certifications and a partnership with IICFIP and Canopus for SAP licenses.'; ?></p>
                </div>
                <div class="intro-image">
                    <img src="/assets/images/ibn-group-team.jpeg" alt="IBN Group">
                </div>
            </div>
        </section>

        <section class="ibn-group-sections">
            <div class="container">
                <div class="sections-grid">
                    <?php
                    $sections = [
                        [
                            'id' => 'entreprise',
                            'title' => $lang === 'fr' ? $L['ibnGroup']['entreprise'] : $L['ibnGroup']['entreprise'],
                            'icon' => 'ðŸ¢',
                            'color' => 'text-navy',
                            'description' => $lang === 'fr' ? 'IBN Group est une entreprise de conseil en technologies et solutions d\'entreprise basÃ©e Ã  Douala, Cameroun, avec un rÃ©seau de consultants en Afrique du Sud et en Allemagne. FondÃ©e comme cabinet SAP spÃ©cialisÃ©, IBN Group accompagne les organisations africaines dans leur transformation digitale.' : 'IBN Group is a technology and enterprise solutions consulting company based in Douala, Cameroon, with a network of consultants in South Africa and Germany. Founded as a SAP specialist firm, it supports African organizations in their digital transformation.',
                            'details' => [
                                ['label' => $lang === 'fr' ? 'SiÃ¨ge social' : 'Headquarters', 'value' => 'Bonamoussadi, Douala, Cameroun'],
                                ['label' => $lang === 'fr' ? 'PrÃ©sence' : 'Presence', 'value' => 'Douala'],
                                ['label' => $lang === 'fr' ? 'SpÃ©cialitÃ©' : 'Specialty', 'value' => 'Conseil SAP'],
                            ],
                        ],
                        [
                            'id' => 'activites',
                            'title' => $lang === 'fr' ? $L['ibnGroup']['activites'] : $L['ibnGroup']['activites'],
                            'icon' => 'ðŸ“Š',
                            'color' => 'text-primary',
                            'description' => $lang === 'fr' ? 'IBN Group intervient sur l\'ensemble de la chaÃ®ne de valeur numÃ©rique: conseil en technologies, implÃ©mentation ERP SAP, formation professionnelle, cybersÃ©curitÃ© et services de forensic et d\'investigation.' : 'IBN Group operates across the entire digital value chain: technology consulting, SAP ERP implementation, professional training, cybersecurity, and forensic and investigation services.',
                            'details' => [
                                ['label' => 'SAP & ERP', 'value' => 'S/4HANA'],
                                ['label' => $lang === 'fr' ? 'CybersÃ©curitÃ©' : 'Cybersecurity', 'value' => $lang === 'fr' ? 'Protection des systÃ¨mes' : 'System protection'],
                                ['label' => $lang === 'fr' ? 'Formation' : 'Training', 'value' => 'SAP, cybersÃ©curitÃ©'],
                            ],
                        ],
                        [
                            'id' => 'services',
                            'title' => $lang === 'fr' ? $L['ibnGroup']['services'] : $L['ibnGroup']['services'],
                            'icon' => 'ðŸ’»',
                            'color' => 'text-emerald',
                            'description' => $lang === 'fr' ? 'Conseil SAP, implÃ©mentation, intÃ©gration, support et maintenance des environnements SAP, ainsi que la transformation digitale des entreprises et institutions publiques.' : 'SAP consulting, implementation, integration, support and maintenance of SAP environments, as well as digital transformation of companies and public institutions.',
                            'details' => [
                                ['label' => 'Business Tech Solutions', 'value' => $lang === 'fr' ? 'Solutions tech sur mesure et implÃ©mentation' : 'Custom tech solutions and implementation'],
                                ['label' => 'Digital Transformation', 'value' => 'SAP S/4HANA'],
                                ['label' => $lang === 'fr' ? 'Forensic & Risk Advisory' : 'Forensic & Risk Advisory', 'value' => $lang === 'fr' ? 'Audit, prÃ©vention de la fraude et contrÃ´le interne' : 'Audit, fraud prevention and internal control'],
                            ],
                        ],
                        [
                            'id' => 'expertises',
                            'title' => $lang === 'fr' ? $L['ibnGroup']['expertises'] : $L['ibnGroup']['expertises'],
                            'icon' => 'ðŸŒ',
                            'color' => 'text-amber',
                            'description' => $lang === 'fr' ? 'Expertise sur les modules SAP S/4HANA, ABAP, FI, MM, SD, SuccessFactors et les domaines fonctionnel, technique, data et cybersÃ©curitÃ©.' : 'Expertise in SAP S/4HANA, ABAP, FI, MM, SD, SuccessFactors modules and functional, technical, data and cybersecurity domains.',
                            'details' => [
                                ['label' => $lang === 'fr' ? 'Modules SAP' : 'SAP Modules', 'value' => 'FI, MM, SD, ABAP, S/4HANA, HCM'],
                                ['label' => $lang === 'fr' ? 'Certifications' : 'Certifications', 'value' => $lang === 'fr' ? 'PrÃ©paration aux certifications SAP officielles' : 'Preparation for official SAP certifications'],
                                ['label' => $lang === 'fr' ? 'Forensique numÃ©rique' : 'Digital Forensics', 'value' => 'IICFIP â€” Digital forensics et AML'],
                            ],
                        ],
                        [
                            'id' => 'accompagnement',
                            'title' => $lang === 'fr' ? $L['ibnGroup']['accompagnement'] : $L['ibnGroup']['accompagnement'],
                            'icon' => 'ðŸ¤',
                            'color' => 'text-violet',
                            'description' => $lang === 'fr' ? 'Accompagnement sur mesure pour les entreprises et universitÃ©s dans leurs projets SAP, de la stratÃ©gie Ã  l\'implÃ©mentation, avec support technique de niveau 3 (Tier-3).' : 'Tailored support for companies and universities in their SAP projects, from strategy to implementation, with Tier-3 technical support.',
                            'details' => [
                                ['label' => $lang === 'fr' ? 'ModalitÃ©s' : 'Terms', 'value' => $lang === 'fr' ? 'Conseil Â· ImplÃ©mentation Â· Formation Â· Support' : 'Consulting Â· Implementation Â· Training Â· Support'],
                                ['label' => $lang === 'fr' ? 'Canaux' : 'Channels', 'value' => $lang === 'fr' ? 'Appel de consultation' : 'Consultation call'],
                            ],
                        ],
                    ];
                    foreach ($sections as $section):
                    ?>
                    <article class="ibn-section-card card" id="<?php echo h($section['id']); ?>">
                        <div class="ibn-section-icon"><?php echo h($section['icon']); ?></div>
                        <h3><?php echo h($section['title']); ?></h3>
                        <p><?php echo h($section['description']); ?></p>
                        <ul class="ibn-section-details">
                            <?php foreach ($section['details'] as $detail): ?>
                            <li>
                                <span class="detail-label"><?php echo h($detail['label']); ?> :</span>
                                <span class="detail-value"><?php echo h($detail['value']); ?></span>
                            </li>
                            <?php endforeach; ?>
                        </ul>
                    </article>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>

        <section id="realisations" class="ibn-realisations bg-surface">
            <div class="container">
                <div class="text-center">
                    <span class="section-eyebrow"><?php echo $lang === 'fr' ? 'RÃ©alisations' : 'Our Projects'; ?></span>
                    <h2><?php echo $lang === 'fr' ? 'Projets SAP et transformation digitale' : 'SAP Projects and Digital Transformation'; ?></h2>
                    <p><?php echo $lang === 'fr' ? 'Des projets menÃ©s pour des entreprises et institutions publiques en Afrique, avec un rÃ©seau de consultants certifiÃ©s.' : 'Projects carried out for companies and public institutions in Africa, with a network of certified consultants.'; ?></p>
                </div>
                <div class="realisations-grid">
                    <?php
                    $realisations = [
                        ['label' => $lang === 'fr' ? 'Secteurs' : 'Sectors', 'value' => $lang === 'fr' ? 'Entreprises privÃ©es Â· Institutions publiques Â· Gouvernements' : 'Private companies Â· Public institutions Â· Governments'],
                        ['label' => $lang === 'fr' ? 'Partenariats' : 'Partnerships', 'value' => 'IICFIP Â· Canopus (licences SAP officielles)'],
                        ['label' => $lang === 'fr' ? 'RÃ©seau' : 'Network', 'value' => $lang === 'fr' ? 'Consultants certifiÃ©s en Afrique' : 'Certified consultants in Africa'],
                    ];
                    foreach ($realisations as $r):
                    ?>
                    <article class="realisation-card card">
                        <p class="realisation-label"><?php echo h($r['label']); ?></p>
                        <p class="realisation-value"><?php echo h($r['value']); ?></p>
                    </article>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>

        <section id="accompagnement" class="ibn-accompagnement">
            <div class="container">
                <div class="text-center">
                    <h2><?php echo $lang === 'fr' ? 'Offres d\'accompagnement' : 'Support offerings'; ?></h2>
                    <p><?php echo $lang === 'fr' ? 'IBN Group propose des offres d\'accompagnement adaptÃ©es aux besoins des entreprises et des universitÃ©s.' : 'IBN Group offers support offerings tailored to the needs of companies and universities.'; ?></p>
                </div>
                <div class="accompagnement-grid">
                    <?php
                    $offers = [
                        ['title' => $lang === 'fr' ? 'Conseil SAP' : 'SAP Consulting', 'desc' => $lang === 'fr' ? 'Accompagnement stratÃ©gique et fonctionnel sur les modules SAP (FI, MM, SD, ABAP, HCM).' : 'Strategic and functional support on SAP modules (FI, MM, SD, ABAP, HCM).'],
                        ['title' => $lang === 'fr' ? 'Transformation digitale' : 'Digital Transformation', 'desc' => $lang === 'fr' ? 'ImplÃ©mentation SAP S/4HANA et SAP Business One pour entreprises et institutions publiques.' : 'SAP S/4HANA and SAP Business One implementation for companies and public institutions.'],
                        ['title' => $lang === 'fr' ? 'Formation certifiante' : 'Certifying Training', 'desc' => $lang === 'fr' ? 'PrÃ©paration aux certifications SAP officielles avec labs pratiques et Ã©valuations.' : 'Preparation for official SAP certifications with practical labs and assessments.'],
                    ];
                    foreach ($offers as $i => $offer):
                    ?>
                    <article class="offer-card card">
                        <h3><?php echo h($offer['title']); ?></h3>
                        <p><?php echo h($offer['desc']); ?></p>
                        <a href="/catalogue?track=sap" class="text-link"><?php echo $lang === 'fr' ? 'En savoir plus' : 'Learn more'; ?> <span>â†’</span></a>
                    </article>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>

        <section id="contact" class="ibn-contact py-20">
            <div class="container">
                <div class="contact-card card bg-navy text-white">
                    <div class="contact-grid">
                        <div>
                            <h2><?php echo $lang === 'fr' ? 'Contactez IBN Group' : 'Contact IBN Group'; ?></h2>
                            <p><?php echo $lang === 'fr' ? 'Pour toute demande d\'information sur les services, les formations ou les partenariats avec IBN Group.' : 'For any information about services, training, or partnerships with IBN Group.'; ?></p>
                            <div class="contact-details">
                                <div class="contact-detail">
                                    <span>ðŸ“</span>
                                    <div>
                                        <div class="detail-title"><?php echo $lang === 'fr' ? 'Adresse' : 'Address'; ?></div>
                                        <div class="detail-value">Bonamoussadi, Douala, Cameroun</div>
                                    </div>
                                </div>
                                <div class="contact-detail">
                                    <span>ðŸ“ž</span>
                                    <div>
                                        <div class="detail-title"><?php echo $lang === 'fr' ? 'TÃ©lÃ©phone' : 'Phone'; ?></div>
                                        <div class="detail-value">+237 690128588 Â· +237 672746278</div>
                                    </div>
                                </div>
                                <div class="contact-detail">
                                    <span>âœ‰ï¸</span>
                                    <div>
                                        <div class="detail-title"><?php echo $lang === 'fr' ? 'Email' : 'Email'; ?></div>
                                        <div class="detail-value">info@ibngroup.cm</div>
                                    </div>
                                </div>
                                <div class="contact-detail">
                                    <span>ðŸŒ</span>
                                    <div>
                                        <div class="detail-title"><?php echo $lang === 'fr' ? 'Site web' : 'Website'; ?></div>
                                        <div class="detail-value">ibngroup.cm</div>
                                    </div>
                                </div>
                                <div class="contact-detail">
                                    <span>ðŸ”—</span>
                                    <div>
                                        <div class="detail-title">LinkedIn</div>
                                        <div class="detail-value"><a href="<?php echo h($app['ibn_linkedin']); ?>" target="_blank" rel="noopener noreferrer" class="text-link-white">IBN Group</a></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="contact-cta">
                            <a href="/catalogue?track=sap" class="btn btn-outline-white btn-full">
                                <?php echo $lang === 'fr' ? 'DÃ©couvrir le catalogue SAP' : 'Discover the SAP catalog'; ?> <span>â†’</span>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="ibn-disclaimer">
            <div class="container">
                <div class="disclaimer-card card bg-amber">
                    <span>ðŸ›¡ï¸</span>
                    <p><strong><?php echo $lang === 'fr' ? 'Informations vÃ©rifiÃ©es :' : 'Verified information:'; ?></strong> <?php echo $lang === 'fr' ? $L['ibnGroup']['noteContenuOfficiel'] : $L['ibnGroup']['noteContenuOfficiel']; ?></p>
                </div>
            </div>
        </section>
    </section>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>


