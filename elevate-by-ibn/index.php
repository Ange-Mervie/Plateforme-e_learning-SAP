<?php
require_once __DIR__ . '/config/app.php';
require_once __DIR__ . '/config/database.php';
session_start();
$lang = current_lang();
$L = load_lang($lang);
require_once __DIR__ . '/includes/header.php';
?>
    <section class="hero">
        <div class="hero-overlay"></div>
        <div class="hero-content container">
            <div class="hero-badge">
                <span class="hero-icon">✨</span>
                <?php echo h($L['hero']['badge']); ?>
            </div>
            <h1 class="hero-title"><?php echo h($L['hero']['welcome']); ?> <span class="hero-brand"><?php echo h($L['hero']['brand']); ?></span></h1>
            <p class="hero-subtitle"><?php echo h($L['hero']['subtitle']); ?></p>
            <form class="hero-search" action="/catalogue" method="GET">
                <div class="search-wrapper">
                    <span class="search-icon">🔍</span>
                    <input type="text" name="q" placeholder="<?php echo h($L['hero']['searchPlaceholder']); ?>" value="<?php echo h($_GET['q'] ?? ''); ?>">
                    <button type="submit"><?php echo h($L['hero']['searchButton']); ?></button>
                </div>
            </form>
            <div class="hero-ctas">
                <a href="/catalogue?track=sap" class="btn btn-primary"><?php echo h($L['hero']['explore']); ?> <span>→</span></a>
                <a href="/parcours?track=sap" class="btn btn-outline"><?php echo h($L['hero']['discover']); ?></a>
            </div>
        </div>
        <div class="hero-stats card">
            <div class="stat-item">
                <div class="stat-label"><?php echo h($L['hero']['accreditation']); ?></div>
                <div class="stat-value"><?php echo h($L['hero']['cursus']); ?></div>
                <div class="stat-status"><?php echo h($L['hero']['online']); ?></div>
            </div>
            <div class="stat-divider"></div>
            <div class="stat-item">
                <div class="stat-feature"><span>✓</span> <?php echo h($L['hero']['feature1']); ?></div>
                <div class="stat-feature"><span>✓</span> <?php echo h($L['hero']['feature2']); ?></div>
                <div class="stat-feature"><span>✓</span> <?php echo h($L['hero']['feature3']); ?></div>
            </div>
            <div class="stat-divider"></div>
            <div class="stat-item">
                <div class="stat-number"><?php echo h($L['hero']['learners']); ?></div>
                <div class="stat-number"><?php echo h($L['hero']['successRate']); ?></div>
            </div>
        </div>
    </section>

    <section class="domains section">
        <div class="container">
            <div class="section-header">
                <p class="section-eyebrow"><?php echo h($L['domains']['title']); ?></p>
                <h2 class="section-title"><?php echo h($L['domains']['subtitle']); ?></h2>
                <a href="/catalogue" class="section-link"><?php echo h($L['popular']['catalogue']); ?> →</a>
            </div>
            <div class="domains-grid">
                <?php
                $domains = [
                    [
                        'image' => '/assets/images/parcours/functional-consultant.svg',
                        'title' => $L['domains']['cards']['fonctionnelTitle'],
                        'desc' => $L['domains']['cards']['fonctionnelDesc'],
                        'modules' => ['FI', 'CO', 'MM', 'SD', 'PP', 'HCM'],
                        'skills' => ['Finance', 'Comptabilité', 'Achats', 'Ventes'],
                    ],
                    [
                        'image' => '/assets/images/parcours/abap-developer.svg',
                        'title' => $L['domains']['cards']['techniqueTitle'],
                        'desc' => $L['domains']['cards']['techniqueDesc'],
                        'modules' => ['ABAP', 'Fiori', 'BTP', 'Basis', 'Sécurité'],
                        'skills' => ['ABAP RAP', 'Fiori', 'BTP', 'Basis'],
                    ],
                    [
                        'image' => '/assets/images/parcours/data-analyst.svg',
                        'title' => $L['domains']['cards']['dataTitle'],
                        'desc' => $L['domains']['cards']['dataDesc'],
                        'modules' => ['HANA', 'BW/4', 'SAC', 'Datasphere', 'AI'],
                        'skills' => ['HANA', 'BW/4HANA', 'Analytics Cloud'],
                    ],
                    [
                        'image' => '/assets/images/courses/hero.svg',
                        'title' => $L['domains']['cards']['solutionsTitle'],
                        'desc' => $L['domains']['cards']['solutionsDesc'],
                        'modules' => ['Ariba', 'SuccessFactors', 'Concur', 'Signavio'],
                        'skills' => ['Ariba', 'SuccessFactors', 'Transformation'],
                    ],
                ];
                foreach ($domains as $domain):
                ?>
                <div class="domain-card card">
                    <div class="domain-image">
                        <img src="<?php echo h($domain['image']); ?>" alt="<?php echo h($domain['title']); ?>">
                    </div>
                    <div class="domain-content">
                        <h3><?php echo h($domain['title']); ?></h3>
                        <p><?php echo h($domain['desc']); ?></p>
                        <div class="domain-modules">
                            <?php foreach ($domain['modules'] as $module): ?>
                                <span class="module-tag"><?php echo h($module); ?></span>
                            <?php endforeach; ?>
                        </div>
                        <a href="/catalogue" class="btn btn-small"><?php echo h($L['domains']['discoverCourses']); ?> <span>→</span></a>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <section class="popular-courses section bg-surface">
        <div class="container">
            <div class="section-header">
                <p class="section-eyebrow"><?php echo h($L['popular']['title']); ?></p>
                <h2 class="section-title"><?php echo h($L['popular']['catalogue']); ?></h2>
                <a href="/catalogue?track=sap" class="section-link"><?php echo h($L['popular']['viewAll']); ?></a>
            </div>
            <div class="courses-grid">
                <?php
                $popularCourses = [
                    ['code' => 'FI', 'title' => 'SAP FI — Comptabilité générale', 'desc' => 'Plan comptable, écritures, clôture mensuelle et annuelle, reporting légal.', 'rating' => '4.8', 'students' => '2,4k'],
                    ['code' => 'MM', 'title' => 'SAP MM — Achats et stocks', 'desc' => 'Demandes d\'achat, commandes, réception, factures fournisseurs, gestion des stocks.', 'rating' => '4.7', 'students' => '1,9k'],
                    ['code' => 'SD', 'title' => 'SAP SD — Ventes et distribution', 'desc' => 'Commandes clients, livraison, facturation, tarification et partenaires.', 'rating' => '4.8', 'students' => '2,1k'],
                    ['code' => 'ABAP', 'title' => 'SAP ABAP — Fondamentaux', 'desc' => 'Syntaxe, dictionnaire de données, programmes, rapports, exercices de programmation.', 'rating' => '4.9', 'students' => '1,2k'],
                ];
                foreach ($popularCourses as $course):
                ?>
                <div class="course-card card">
                    <div class="course-code"><?php echo h($course['code']); ?></div>
                    <div class="course-info">
                        <h3><?php echo h($course['title']); ?></h3>
                        <p><?php echo h($course['desc']); ?></p>
                        <div class="course-meta">
                            <span><?php echo h($course['students']); ?></span>
                        </div>
                        <div class="course-action">
                            <span class="course-rating">★ <?php echo h($course['rating']); ?></span>
                            <a href="/cours/<?php echo strtolower($course['code']); ?>" class="text-link"><?php echo h($L['popular']['viewCourse']); ?></a>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <section class="stats section bg-navy text-white">
        <div class="container">
            <h2 class="section-title text-white"><?php echo h($L['stats']['title']); ?></h2>
            <div class="stats-grid">
                <?php
                $stats = [
                    ['value' => '120+', 'label' => $L['stats']['courses'], 'image' => '/assets/images/courses/hero.svg'],
                    ['value' => '45', 'label' => $L['stats']['trainers'], 'image' => '/assets/images/courses/abap.svg'],
                    ['value' => '25 000+', 'label' => $L['stats']['learners'], 'image' => '/assets/images/parcours/data-analyst.svg'],
                    ['value' => '96 %', 'label' => $L['stats']['satisfaction'], 'image' => '/assets/images/parcours/functional-consultant.svg'],
                ];
                foreach ($stats as $stat):
                ?>
                <div class="stat-card card">
                    <img src="<?php echo h($stat['image']); ?>" alt="" class="stat-icon">
                    <div class="stat-value" data-target="<?php echo h($stat['value']); ?>"><?php echo h($stat['value']); ?></div>
                    <div class="stat-label"><?php echo h($L[$stat['label']] ?? $stat['label']); ?></div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <section class="parcours-apprenant section">
        <div class="container">
            <div class="text-center">
                <h2 class="section-title"><?php echo $lang === 'fr' ? 'Votre parcours ELEVATE By IBN' : 'Your ELEVATE By IBN journey'; ?></h2>
                <p class="section-subtitle"><?php echo $lang === 'fr' ? 'Un parcours simple, sans connexion obligatoire, pour monter en compétences SAP à votre rythme.' : 'A simple journey, no login required, to build your SAP skills at your own pace.'; ?></p>
            </div>
            <div class="steps-grid">
                <?php
                $steps = $lang === 'fr' ? [
                    ['title' => 'Découvrir et tester', 'desc' => 'Explorez le catalogue SAP et passez gratuitement un examen blanc pour évaluer votre niveau.', 'icon' => '🔍', 'href' => '/catalogue', 'label' => 'Voir le catalogue'],
                    ['title' => 'Contacter un formateur', 'desc' => 'Remplissez le formulaire de demande et soyez mis en relation avec un formateur certifié IBN Group.', 'icon' => '📧', 'href' => '/contact', 'label' => 'Accéder au formulaire'],
                    ['title' => 'Suivre sa formation', 'desc' => 'Accompagné par votre formateur, suivez le parcours de formation défini ensemble, avec labs et exercices pratiques.', 'icon' => '📖', 'href' => '/catalogue', 'label' => 'Découvrir les formations'],
                    ['title' => 'Valider et obtenir son attestation', 'desc' => 'Après réussite de l\'évaluation finale et validation pédagogique, recevez votre attestation ELEVATE By IBN.', 'icon' => '🏆', 'href' => '/certifications', 'label' => 'Voir les conditions'],
                ] : [
                    ['title' => 'Discover and test', 'desc' => 'Explore the SAP catalog and take a free mock exam to assess your level.', 'icon' => '🔍', 'href' => '/catalogue', 'label' => 'View catalog'],
                    ['title' => 'Contact a trainer', 'desc' => 'Fill out the request form and be put in touch with a certified IBN Group trainer.', 'icon' => '📧', 'href' => '/contact', 'label' => 'Access the form'],
                    ['title' => 'Follow your training', 'desc' => 'With your trainer, follow the defined training path with labs and practical exercises.', 'icon' => '📖', 'href' => '/catalogue', 'label' => 'Discover training'],
                    ['title' => 'Validate and get your certificate', 'desc' => 'After passing the final assessment and pedagogical validation, receive your ELEVATE By IBN certificate.', 'icon' => '🏆', 'href' => '/certifications', 'label' => 'See conditions'],
                ];
                foreach ($steps as $i => $step):
                ?>
                <div class="step-card card">
                    <div class="step-number"><?php echo $i + 1; ?></div>
                    <div class="step-icon"><?php echo h($step['icon']); ?></div>
                    <h3><?php echo h($step['title']); ?></h3>
                    <p><?php echo h($step['desc']); ?></p>
                    <a href="<?php echo h($step['href']); ?>" class="text-link"><?php echo h($step['label']); ?> <span>→</span></a>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <section class="paths section bg-surface">
        <div class="container">
            <div class="section-header">
                <p class="section-eyebrow"><?php echo h($L['paths']['eyebrow']); ?></p>
                <h2 class="section-title"><?php echo h($L['paths']['title']); ?></h2>
                <a href="/parcours" class="section-link"><?php echo h($L['paths']['all']); ?></a>
            </div>
            <div class="paths-grid">
                <?php
                $paths = [
                    ['title' => 'SAP ABAP Developer', 'image' => '/assets/images/parcours/abap-developer.svg', 'objective' => $lang === 'fr' ? 'Former des développeurs capables de créer, maintenir et faire évoluer des applications dans l\'environnement SAP S/4HANA.' : 'Train developers able to create, maintain and evolve applications in the SAP S/4HANA environment.', 'project' => $lang === 'fr' ? 'Atelier pratique de développement RAP & Fiori' : 'Practical RAP & Fiori development workshop'],
                    ['title' => 'SAP Basis Administrator', 'image' => '/assets/images/parcours/basis-administrator.svg', 'objective' => $lang === 'fr' ? 'Participer à l\'installation, l\'administration, la surveillance et la maintenance des architectures techniques SAP.' : 'Participate in the installation, administration, monitoring and maintenance of SAP technical architectures.', 'project' => $lang === 'fr' ? 'Projet d\'administration système & transports' : 'System administration & transport project'],
                    ['title' => 'SAP Functional Consultant', 'image' => '/assets/images/parcours/functional-consultant.svg', 'objective' => $lang === 'fr' ? 'Maîtriser les processus d\'entreprise (FI, MM, SD) et les traduire en solutions paramétrées dans l\'ERP SAP.' : 'Master business processes (FI, MM, SD) and translate them into configured solutions in the SAP ERP.', 'project' => $lang === 'fr' ? 'Étude de cas d\'intégration inter-modules' : 'Inter-module integration case study'],
                    ['title' => 'SAP Data Analyst', 'image' => '/assets/images/parcours/data-analyst.svg', 'objective' => $lang === 'fr' ? 'Exploiter les données d\'entreprise et produire des tableaux de bord analytiques décisionnels avec SAP Analytics Cloud.' : 'Leverage enterprise data and produce analytical decision dashboards with SAP Analytics Cloud.', 'project' => $lang === 'fr' ? 'Projet décisionnel & KPIs d\'entreprise' : 'Decision project & enterprise KPIs'],
                ];
                foreach ($paths as $path):
                ?>
                <div class="path-card card">
                    <div class="path-image">
                        <img src="<?php echo h($path['image']); ?>" alt="<?php echo h($path['title']); ?>">
                        <span class="path-badge">Cursus Certifiant</span>
                    </div>
                    <div class="path-content">
                        <h3><?php echo h($path['title']); ?></h3>
                        <p><?php echo h($path['objective']); ?></p>
                        <div class="path-project">
                            <span>✓</span> <?php echo h($path['project']); ?>
                        </div>
                        <a href="/parcours" class="btn btn-small"><?php echo h($L['paths']['discover']); ?> <span>→</span></a>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <section class="testimonials section">
        <div class="container">
            <div class="text-center">
                <p class="section-eyebrow"><?php echo h($L['testimonials']['eyebrow']); ?></p>
                <h2 class="section-title"><?php echo $lang === 'fr' ? $L['testimonials']['title'] : $L['testimonials']['title']; ?></h2>
            </div>
            <div class="testimonials-grid">
                <?php
                $testimonials = [
                    ['quote' => $lang === 'fr' ? 'Les cas métier nous font progresser le bon rythme. On passe de la théorie à la pratique dès le premier module.' : 'Business cases help us progress at the right pace. We move from theory to practice from the first module.', 'name' => 'Sophie Martin', 'role' => $lang === 'fr' ? 'Consultante SAP FI/CO, IBN Group' : 'SAP FI/CO Consultant, IBN Group'],
                    ['quote' => $lang === 'fr' ? 'La plateforme est d\'une fluidité exceptionnelle. Les exercices guidés sur notre système de training ont transformé notre façon d\'enseigner.' : 'The platform is exceptionally smooth. The guided exercises on our training system have transformed our way of teaching.', 'name' => 'Karim Benali', 'role' => $lang === 'fr' ? 'Formateur SAP MM/SD, IBN Group' : 'SAP MM/SD Trainer, IBN Group'],
                    ['quote' => $lang === 'fr' ? 'Enfin une offre bilingue FR/EN avec des examens blancs originaux. La certification nous a permis de sécuriser nos offres clients.' : 'Finally a bilingual FR/EN offering with original mock exams. Certification allowed us to secure our client offers.', 'name' => 'Claire Dubois', 'role' => $lang === 'fr' ? 'Architecte SAP Fiori & BTP, IBN Group' : 'SAP Fiori & BTP Architect, IBN Group'],
                ];
                foreach ($testimonials as $testimonial):
                ?>
                <div class="testimonial-card card">
                    <blockquote><?php echo h($testimonial['quote']); ?></blockquote>
                    <figcaption>
                        <div class="testimonial-name"><?php echo h($testimonial['name']); ?></div>
                        <div class="testimonial-role"><?php echo h($testimonial['role']); ?></div>
                    </figcaption>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <section class="certifications-promo section bg-surface">
        <div class="container">
            <div class="cert-promo card">
                <div class="cert-promo-content">
                    <p class="cert-eyebrow"><?php echo h($L['nav']['certifications']); ?></p>
                    <h2 class="cert-title"><?php echo h($L['certifications']['title']); ?></h2>
                    <p class="cert-subtitle"><?php echo h($L['certifications']['subtitle']); ?></p>
                </div>
                <a href="/certifications" class="btn btn-primary"><?php echo h($L['certifications']['cta']); ?></a>
            </div>
        </div>
    </section>

    <section class="ibn-group-section section bg-navy text-white">
        <div class="container">
            <div class="ibn-card card">
                <div class="ibn-content">
                    <h2 class="ibn-title">Partenariat avec IBN Group / Partnership with IBN Group</h2>
                    <p class="ibn-desc"><?php echo $lang === 'fr' ? 'Services, solutions et formations SAP pour accompagner votre transformation digitale.' : 'SAP services, solutions, and training to support your digital transformation.'; ?></p>
                    <div class="ibn-actions">
                        <a href="/ibn-group" class="btn btn-outline-white"><?php echo $lang === 'fr' ? 'Découvrir IBN Group' : 'Discover IBN Group'; ?></a>
                        <a href="<?php echo h($app['ibn_linkedin']); ?>" target="_blank" rel="noopener noreferrer" class="btn btn-outline-white">
                            <span>🔗</span> LinkedIn
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
