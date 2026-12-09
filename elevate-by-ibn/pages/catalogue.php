<?php
require_once __DIR__ . '/../includes/header.php';
$track = isset($_GET['track']) && $_GET['track'] === 'odoo' ? 'odoo' : 'sap';
?>
    <section class="catalogue-hero">
        <div class="catalogue-hero-overlay"></div>
        <div class="catalogue-hero-content container">
            <p class="catalogue-track"><?php echo $track === 'sap' ? $L['nav']['sapTraining'] : $L['nav']['odooTraining']; ?></p>
            <h1 class="catalogue-title"><?php echo h($L['catalogue']['title']); ?></h1>
            <p class="catalogue-subtitle"><?php echo h($L['catalogue']['subtitle']); ?></p>
            <div class="catalogue-track-switch">
                <a href="/catalogue?track=sap" class="track-btn <?php echo $track === 'sap' ? 'active' : ''; ?>"><?php echo h($L['nav']['sapTraining']); ?></a>
                <a href="/catalogue?track=odoo" class="track-btn <?php echo $track === 'odoo' ? 'active' : ''; ?>"><?php echo h($L['nav']['odooTraining']); ?></a>
            </div>
        </div>
    </section>

    <section class="container">
        <div class="catalogue-layout">
            <aside class="catalogue-sidebar card">
                <div class="sidebar-header">
                    <h2 class="sidebar-title"><?php echo h($L['catalogue']['filters']); ?></h2>
                    <button class="sidebar-reset" onclick="resetFilters()"><?php echo h($L['catalogue']['reset']); ?></button>
                </div>
                <div class="sidebar-group">
                    <p class="sidebar-label"><?php echo $lang === 'fr' ? 'Domaines' : 'Domains'; ?></p>
                    <div class="sidebar-options">
                        <?php
                        $familyOptions = $track === 'sap' ? [
                            ['id' => 'finance', 'labelFr' => 'Finance (FI / CO)', 'labelEn' => 'Finance (FI / CO)'],
                            ['id' => 'logistique', 'labelFr' => 'Logistique & Supply (MM / SD)', 'labelEn' => 'Logistics & Supply (MM / SD)'],
                            ['id' => 'technique', 'labelFr' => 'Technique & Dev (ABAP)', 'labelEn' => 'Technical & Dev (ABAP)'],
                        ] : [
                            ['id' => 'odoo-fonctionnel', 'labelFr' => 'Odoo Fonctionnel', 'labelEn' => 'Odoo Functional'],
                            ['id' => 'odoo-technique', 'labelFr' => 'Odoo Technique', 'labelEn' => 'Odoo Technical'],
                        ];
                        $selectedFamilies = isset($_GET['families']) ? explode(',', $_GET['families']) : [];
                        foreach ($familyOptions as $opt):
                            $checked = in_array($opt['id'], $selectedFamilies) ? 'checked' : '';
                        ?>
                        <label class="checkbox-label">
                            <input type="checkbox" name="families[]" value="<?php echo h($opt['id']); ?>" <?php echo $checked; ?> onchange="this.form.submit()">
                            <span><?php echo $lang === 'fr' ? h($opt['labelFr']) : h($opt['labelEn']); ?></span>
                        </label>
                        <?php endforeach; ?>
                    </div>
                </div>
                <div class="sidebar-group">
                    <p class="sidebar-label"><?php echo $lang === 'fr' ? $L['catalogue']['niveau'] : $L['catalogue']['level']; ?></p>
                    <div class="sidebar-options">
                        <?php
                        $levelOptions = [
                            ['id' => 'decouverte', 'labelFr' => 'DÃ©couverte', 'labelEn' => 'Beginner'],
                            ['id' => 'fondamentaux', 'labelFr' => 'Fondamentaux', 'labelEn' => 'Fundamentals'],
                            ['id' => 'consultant', 'labelFr' => 'Consultant', 'labelEn' => 'Consultant'],
                            ['id' => 'expert', 'labelFr' => 'Expert', 'labelEn' => 'Expert'],
                        ];
                        $selectedLevels = isset($_GET['levels']) ? explode(',', $_GET['levels']) : [];
                        foreach ($levelOptions as $opt):
                            $checked = in_array($opt['id'], $selectedLevels) ? 'checked' : '';
                        ?>
                        <label class="checkbox-label">
                            <input type="checkbox" name="levels[]" value="<?php echo h($opt['id']); ?>" <?php echo $checked; ?> onchange="this.form.submit()">
                            <span><?php echo $lang === 'fr' ? h($opt['labelFr']) : h($opt['labelEn']); ?></span>
                        </label>
                        <?php endforeach; ?>
                    </div>
                </div>
                <div class="sidebar-group">
                    <label class="checkbox-label">
                        <input type="checkbox" name="lab" value="1" <?php echo isset($_GET['lab']) ? 'checked' : ''; ?> onchange="this.form.submit()">
                        <span><?php echo $lang === 'fr' ? 'Environnement Lab inclus' : 'Lab environment included'; ?></span>
                    </label>
                </div>
                <form method="GET" style="display:none;">
                    <input type="hidden" name="track" value="<?php echo $track; ?>">
                </form>
            </aside>

            <div class="catalogue-content">
                <div class="catalogue-toolbar">
                    <div class="search-box">
                        <span>ðŸ”</span>
                        <input type="text" name="q" placeholder="<?php echo $lang === 'fr' ? 'Rechercher une formationâ€¦' : 'Search a courseâ€¦'; ?>" value="<?php echo h($_GET['q'] ?? ''); ?>">
                    </div>
                    <div class="sort-box">
                        <label><?php echo $lang === 'fr' ? 'Trier :' : 'Sort:'; ?></label>
                        <select name="sort" onchange="this.form.submit()">
                            <option value="relevance"><?php echo $lang === 'fr' ? 'Pertinence' : 'Relevance'; ?></option>
                        </select>
                        <input type="hidden" name="track" value="<?php echo $track; ?>">
                        <input type="hidden" name="q" value="<?php echo h($_GET['q'] ?? ''); ?>">
                    </div>
                </div>

                <?php
                // Course data ported from Next.js
                $courses = [
                    [
                        'slug' => 'fi-comptabilite-generale',
                        'title' => 'SAP FI â€” ComptabilitÃ© gÃ©nÃ©rale',
                        'titleEn' => 'SAP FI â€” General Ledger',
                        'summary' => 'Plan comptable, Ã©critures, clÃ´ture mensuelle et annuelle, reporting lÃ©gal.',
                        'summaryEn' => 'Chart of accounts, postings, monthly and annual closing, and legal reporting.',
                        'module' => 'FI',
                        'family' => 'finance',
                        'level' => 'fondamentaux',
                        'durationHours' => 6,
                        'trainerSlug' => 'mr-legima',
                        'image' => '/assets/images/courses/fi.jpg',
                        'objectifs' => ['Comprendre le plan comptable', 'Saisir les Ã©critures comptables', 'RÃ©aliser les clÃ´tures'],
                        'track' => 'sap',
                    ],
                    [
                        'slug' => 'mm-achats-stocks',
                        'title' => 'SAP MM â€” Achats et stocks',
                        'titleEn' => 'SAP MM â€” Purchasing and Inventory',
                        'summary' => 'Demandes d\'achat, commandes, rÃ©ception, factures fournisseurs, gestion des stocks.',
                        'summaryEn' => 'Purchase requisitions, orders, goods receipt, vendor invoices, and inventory management.',
                        'module' => 'MM',
                        'family' => 'logistique',
                        'level' => 'fondamentaux',
                        'durationHours' => 5,
                        'trainerSlug' => 'mr-chami',
                        'image' => '/assets/images/courses/mm.jpg',
                        'objectifs' => ['GÃ©rer les achats', 'Piloter les stocks'],
                        'track' => 'sap',
                    ],
                    [
                        'slug' => 'sd-ventes-distribution',
                        'title' => 'SAP SD â€” Ventes et distribution',
                        'titleEn' => 'SAP SD â€” Sales and Distribution',
                        'summary' => 'Commandes clients, livraison, facturation, tarification et partenaires.',
                        'summaryEn' => 'Sales orders, delivery, billing, pricing, and business partners.',
                        'module' => 'SD',
                        'family' => 'logistique',
                        'level' => 'fondamentaux',
                        'durationHours' => 5,
                        'trainerSlug' => 'mr-chami',
                        'image' => '/assets/images/courses/sd.jpg',
                        'objectifs' => ['GÃ©rer les ventes', 'Piloter la distribution'],
                        'track' => 'sap',
                    ],
                    [
                        'slug' => 'abap-fondamentaux',
                        'title' => 'SAP ABAP â€” Fondamentaux',
                        'titleEn' => 'SAP ABAP â€” Fundamentals',
                        'summary' => 'Syntaxe, dictionnaire de donnÃ©es, programmes et rapports ABAP.',
                        'summaryEn' => 'Syntax, data dictionary, programs, and ABAP reports.',
                        'module' => 'ABAP',
                        'family' => 'technique',
                        'level' => 'decouverte',
                        'durationHours' => 8,
                        'trainerSlug' => 'mr-ivo-babila',
                        'image' => '/assets/images/courses/abap.jpg',
                        'objectifs' => ['Comprendre la syntaxe ABAP', 'Utiliser le dictionnaire de donnÃ©es', 'CrÃ©er des rapports'],
                        'track' => 'sap',
                    ],
                    [
                        'slug' => 'odoo-comptabilite',
                        'title' => 'Odoo â€” ComptabilitÃ©',
                        'titleEn' => 'Odoo â€” Accounting',
                        'summary' => 'Plan comptable, facturation, paiements, rapprochement bancaire et rapports financiers dans Odoo.',
                        'summaryEn' => 'Chart of accounts, invoicing, payments, bank reconciliation, and financial reports in Odoo.',
                        'module' => 'ComptabilitÃ©',
                        'family' => 'odoo-fonctionnel',
                        'level' => 'fondamentaux',
                        'durationHours' => 6,
                        'trainerSlug' => 'mr-legima',
                        'image' => '/assets/images/courses/odoo-comptabilite.jpg',
                        'objectifs' => ['Configurer la comptabilitÃ© Odoo', 'GÃ©rer la facturation et les paiements', 'Produire des rapports financiers'],
                        'track' => 'odoo',
                    ],
                    [
                        'slug' => 'odoo-ventes-achats',
                        'title' => 'Odoo â€” Ventes & Achats',
                        'titleEn' => 'Odoo â€” Sales & Purchase',
                        'summary' => 'Gestion des devis, commandes clients et fournisseurs, stocks et flux commerciaux dans Odoo.',
                        'summaryEn' => 'Manage quotations, sales and purchase orders, inventory, and commercial flows in Odoo.',
                        'module' => 'Ventes',
                        'family' => 'odoo-fonctionnel',
                        'level' => 'fondamentaux',
                        'durationHours' => 6,
                        'trainerSlug' => 'mr-chami',
                        'image' => '/assets/images/courses/odoo-ventes.jpg',
                        'objectifs' => ['CrÃ©er des devis et commandes', 'GÃ©rer les achats et les stocks', 'Suivre le cycle commercial'],
                        'track' => 'odoo',
                    ],
                    [
                        'slug' => 'odoo-technique',
                        'title' => 'Odoo â€” Technique & Personnalisation',
                        'titleEn' => 'Odoo â€” Technical & Customization',
                        'summary' => 'Bases techniques Odoo, personnalisation des modules, vues et workflows mÃ©tier.',
                        'summaryEn' => 'Odoo technical basics, module customization, views, and business workflows.',
                        'module' => 'Technique',
                        'family' => 'odoo-technique',
                        'level' => 'consultant',
                        'durationHours' => 8,
                        'trainerSlug' => 'mr-ivo-babila',
                        'image' => '/assets/images/courses/odoo-technique.jpg',
                        'objectifs' => ['Comprendre l\'architecture Odoo', 'Personnaliser modules et vues', 'Adapter les workflows mÃ©tier'],
                        'track' => 'odoo',
                    ],
                ];

                $q = strtolower($_GET['q'] ?? '');
                $selectedFamilies = isset($_GET['families']) ? $_GET['families'] : [];
                $selectedLevels = isset($_GET['levels']) ? $_GET['levels'] : [];
                $labFilter = isset($_GET['lab']);

                $filtered = array_filter($courses, function($c) use ($track, $q, $selectedFamilies, $selectedLevels, $labFilter) {
                    if ($c['track'] !== $track) return false;
                    if ($q && !stripos("{$c['title']} {$c['titleEn']} {$c['summary']} {$c['summaryEn']} {$c['module']}", $q)) return false;
                    if (!empty($selectedFamilies) && !in_array($c['family'], $selectedFamilies)) return false;
                    if (!empty($selectedLevels) && !in_array($c['level'], $selectedLevels)) return false;
                    return true;
                });
                ?>

                <?php if (empty($filtered)): ?>
                <div class="catalogue-empty card">
                    <h2><?php echo $lang === 'fr' ? 'Aucune formation trouvÃ©e' : 'No courses found'; ?></h2>
                    <button onclick="resetFilters()" class="btn btn-primary"><?php echo h($L['catalogue']['resetFilters']); ?></button>
                </div>
                <?php else: ?>
                <p class="catalogue-count"><?php echo count($filtered); ?> <?php echo h($L['catalogue']['results']); ?></p>
                <div class="courses-grid">
                    <?php foreach ($filtered as $course): ?>
                    <?php
                    $title = $lang === 'fr' ? $course['title'] : $course['titleEn'];
                    $summary = $lang === 'fr' ? $course['summary'] : $course['summaryEn'];
                    $levelLabel = $lang === 'fr' ? ($course['level'] === 'fondamentaux' ? 'Fondamentaux' : ($course['level'] === 'decouverte' ? 'DÃ©couverte' : ($course['level'] === 'consultant' ? 'Consultant' : 'Expert'))) : ($course['level'] === 'fondamentaux' ? 'Fundamentals' : ($course['level'] === 'decouverte' ? 'Beginner' : ($course['level'] === 'consultant' ? 'Consultant' : 'Expert')));
                    ?>
                    <article class="course-card card">
                        <div class="course-image">
                            <img src="<?php echo h($course['image']); ?>" alt="<?php echo h($title); ?>">
                        </div>
                        <div class="course-content">
                            <div class="course-meta">
                                <span class="course-family"><?php echo h($course['family']); ?></span>
                                <span class="course-module"><?php echo h($course['module']); ?></span>
                            </div>
                            <h3 class="course-title"><?php echo h($title); ?></h3>
                            <p class="course-summary"><?php echo h($summary); ?></p>
                            <a href="/formation/<?php echo h($course['slug']); ?>" class="btn btn-small"><?php echo h($L['catalogue']['discover']); ?> <span>â†’</span></a>
                        </div>
                    </article>
                    <?php endforeach; ?>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </section>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>


