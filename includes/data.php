<?php
/**
 * Donnees de reference ELEVATE By IBN.
 *
 * Contenu factuel (modules, objectifs pedagogiques) sans prix, sans
 * certification inventee et sans promesse d'emploi.
 */

if (!function_exists('elevate_loc')) {
    function elevate_loc(array $item, string $key, string $lang): string
    {
        if ($lang === 'en' && isset($item[$key . 'En']) && is_string($item[$key . 'En'])) {
            return $item[$key . 'En'];
        }
        return (string) ($item[$key] ?? '');
    }
}

if (!function_exists('elevate_courses')) {
    function elevate_courses(): array
    {
        static $courses = null;
        if ($courses !== null) {
            return $courses;
        }

        $courses = [
            [
                'slug' => 'fi-comptabilite-generale',
                'track' => 'sap',
                'module' => 'FI',
                'family' => 'finance',
                'level' => 'fondamentaux',
                'title' => "SAP FI - Comptabilité générale",
                'titleEn' => "SAP FI - General Ledger",
                'summary' => "Plan comptable, écritures, clôture mensuelle et annuelle, reporting légal.",
                'summaryEn' => "Chart of accounts, postings, monthly and annual closing, and legal reporting.",
                'durationHours' => 6,
                'labIncluded' => true,
                'trainerSlug' => 'mr-legima',
                'image' => '/assets/images/courses/fi.jpg',
                'objectives' => ["Comprendre le plan comptable", "Saisir les écritures comptables", "Réaliser les clôtures", "Produire les états financiers"],
                'objectivesEn' => ["Understand the chart of accounts", "Post accounting documents", "Perform period-end closing", "Produce financial statements"],
                'prerequisites' => ["Notions de base en comptabilité"],
                'prerequisitesEn' => ["Basic accounting notions"],
                'sections' => [
                    ['title' => "Fondamentaux de SAP FI", 'titleEn' => "SAP FI fundamentals", 'lessons' => [
                        ['title' => "Principes de base et structure organisationnelle", 'titleEn' => "Basic principles and organizational structure", 'minutes' => 30],
                        ['title' => "Plan comptable et comptes généraux", 'titleEn' => "Chart of accounts and G/L accounts", 'minutes' => 35],
                    ]],
                    ['title' => "Opérations et clôture", 'titleEn' => "Operations and closing", 'lessons' => [
                        ['title' => "Saisie des écritures et pièces comptables", 'titleEn' => "Posting documents and entries", 'minutes' => 40],
                        ['title' => "Clôture mensuelle et annuelle", 'titleEn' => "Monthly and annual closing", 'minutes' => 35],
                    ]],
                ],
            ],
            [
                'slug' => 'mm-achats-stocks',
                'track' => 'sap',
                'module' => 'MM',
                'family' => 'logistique',
                'level' => 'fondamentaux',
                'title' => "SAP MM - Achats et stocks",
                'titleEn' => "SAP MM - Purchasing and Inventory",
                'summary' => "Demandes d'achat, commandes, réception, factures fournisseurs et gestion des stocks.",
                'summaryEn' => "Purchase requisitions, orders, goods receipt, vendor invoices, and inventory management.",
                'durationHours' => 5,
                'labIncluded' => true,
                'trainerSlug' => 'mr-chami',
                'image' => '/assets/images/courses/mm.jpg',
                'objectives' => ["Gérer le processus d'achat", "Contrôler les réceptions", "Piloter les stocks", "Vérifier les factures fournisseurs"],
                'objectivesEn' => ["Manage the purchasing process", "Control goods receipts", "Monitor inventory", "Verify vendor invoices"],
                'prerequisites' => ["Notions de gestion des achats ou de logistique"],
                'prerequisitesEn' => ["Basic purchasing or logistics knowledge"],
                'sections' => [
                    ['title' => "Achats", 'titleEn' => "Purchasing", 'lessons' => [
                        ['title' => "Demandes d'achat et commandes", 'titleEn' => "Purchase requisitions and orders", 'minutes' => 30],
                        ['title' => "Réception et facture fournisseur", 'titleEn' => "Goods receipt and vendor invoice", 'minutes' => 35],
                    ]],
                    ['title' => "Stocks", 'titleEn' => "Inventory", 'lessons' => [
                        ['title' => "Mouvements de marchandises", 'titleEn' => "Goods movements", 'minutes' => 30],
                        ['title' => "Inventaire et valorisation", 'titleEn' => "Inventory and valuation", 'minutes' => 30],
                    ]],
                ],
            ],
            [
                'slug' => 'sd-ventes-distribution',
                'track' => 'sap',
                'module' => 'SD',
                'family' => 'logistique',
                'level' => 'fondamentaux',
                'title' => "SAP SD - Ventes et distribution",
                'titleEn' => "SAP SD - Sales and Distribution",
                'summary' => "Commandes clients, livraison, facturation, tarification et partenaires.",
                'summaryEn' => "Sales orders, delivery, billing, pricing, and business partners.",
                'durationHours' => 5,
                'labIncluded' => true,
                'trainerSlug' => 'mr-chami',
                'image' => '/assets/images/courses/sd.jpg',
                'objectives' => ["Gérer les commandes clients", "Organiser la livraison", "Facturer les ventes", "Comprendre la tarification"],
                'objectivesEn' => ["Manage sales orders", "Organize delivery", "Invoice sales", "Understand pricing"],
                'prerequisites' => ["Notions de commerce ou de relation client"],
                'prerequisitesEn' => ["Basic sales or customer relationship knowledge"],
                'sections' => [
                    ['title' => "Cycle de vente", 'titleEn' => "Sales cycle", 'lessons' => [
                        ['title' => "Devis et commande client", 'titleEn' => "Quotation and sales order", 'minutes' => 30],
                        ['title' => "Livraison et facturation", 'titleEn' => "Delivery and billing", 'minutes' => 35],
                    ]],
                    ['title' => "Configuration", 'titleEn' => "Configuration", 'lessons' => [
                        ['title' => "Partenaires et tarification", 'titleEn' => "Business partners and pricing", 'minutes' => 30],
                        ['title' => "Suivi des ventes", 'titleEn' => "Sales monitoring", 'minutes' => 25],
                    ]],
                ],
            ],
            [
                'slug' => 'abap-fondamentaux',
                'track' => 'sap',
                'module' => 'ABAP',
                'family' => 'technique',
                'level' => 'decouverte',
                'title' => "SAP ABAP - Fondamentaux",
                'titleEn' => "SAP ABAP - Fundamentals",
                'summary' => "Syntaxe, dictionnaire de données, programmes et rapports ABAP.",
                'summaryEn' => "Syntax, data dictionary, programs, and ABAP reports.",
                'durationHours' => 8,
                'labIncluded' => true,
                'trainerSlug' => 'mr-ivo-babila',
                'image' => '/assets/images/courses/abap.jpg',
                'objectives' => ["Comprendre la syntaxe ABAP", "Utiliser le dictionnaire de données", "Créer des rapports", "Manipuler les tables internes"],
                'objectivesEn' => ["Understand ABAP syntax", "Use the data dictionary", "Create reports", "Work with internal tables"],
                'prerequisites' => ["Notions de programmation recommandées"],
                'prerequisitesEn' => ["Basic programming notions recommended"],
                'sections' => [
                    ['title' => "Fondamentaux", 'titleEn' => "Fundamentals", 'lessons' => [
                        ['title' => "Environnement ABAP et premier programme", 'titleEn' => "ABAP environment and first program", 'minutes' => 35],
                        ['title' => "Variables, types et structures", 'titleEn' => "Variables, types and structures", 'minutes' => 35],
                    ]],
                    ['title' => "Données et rapports", 'titleEn' => "Data and reports", 'lessons' => [
                        ['title' => "Dictionnaire de données et Open SQL", 'titleEn' => "Data dictionary and Open SQL", 'minutes' => 40],
                        ['title' => "Tables internes et rapports ALV", 'titleEn' => "Internal tables and ALV reports", 'minutes' => 40],
                    ]],
                ],
            ],
            [
                'slug' => 'pp-planification-production',
                'track' => 'sap',
                'module' => 'PP',
                'family' => 'production',
                'level' => 'fondamentaux',
                'title' => "SAP PP - Planification de production",
                'titleEn' => "SAP PP - Production Planning",
                'summary' => "Nomenclatures, gammes, ordres de fabrication et planification des capacités.",
                'summaryEn' => "Bills of material, routings, production orders and capacity planning.",
                'durationHours' => 6,
                'labIncluded' => true,
                'trainerSlug' => 'mr-chami',
                'image' => '/assets/images/hero-catalogue.jpg',
                'objectives' => ["Comprendre les nomenclatures", "Créer des gammes", "Gérer les ordres de fabrication", "Planifier les capacités"],
                'objectivesEn' => ["Understand bills of material", "Create routings", "Manage production orders", "Plan capacities"],
                'prerequisites' => ["Notions de production industrielle"],
                'prerequisitesEn' => ["Basic manufacturing knowledge"],
                'sections' => [
                    ['title' => "Données de base", 'titleEn' => "Master data", 'lessons' => [
                        ['title' => "Articles, nomenclatures et postes de charge", 'titleEn' => "Materials, BOMs and work centers", 'minutes' => 35],
                    ]],
                    ['title' => "Exécution", 'titleEn' => "Execution", 'lessons' => [
                        ['title' => "Ordres de fabrication et confirmation", 'titleEn' => "Production orders and confirmation", 'minutes' => 35],
                    ]],
                ],
            ],
            [
                'slug' => 's4hana-fondamentaux',
                'track' => 'sap',
                'module' => 'S/4HANA',
                'family' => 'plateforme',
                'level' => 'decouverte',
                'title' => "SAP S/4HANA - Fondamentaux",
                'titleEn' => "SAP S/4HANA - Fundamentals",
                'summary' => "Architecture, nouveautés S/4HANA, Universal Journal et parcours de migration.",
                'summaryEn' => "Architecture, S/4HANA innovations, Universal Journal and migration paths.",
                'durationHours' => 4,
                'labIncluded' => false,
                'trainerSlug' => 'mr-ivo-babila',
                'image' => '/assets/images/WhatsApp Image 2026-11-11 at 15.56.36 copy.jpeg',
                'objectives' => ["Comprendre l'architecture S/4HANA", "Identifier les nouveautés clés", "Situer ECC et S/4HANA", "Comprendre les options de migration"],
                'objectivesEn' => ["Understand S/4HANA architecture", "Identify key innovations", "Distinguish ECC and S/4HANA", "Understand migration options"],
                'prerequisites' => ["Connaissance générale des ERP"],
                'prerequisitesEn' => ["General ERP knowledge"],
                'sections' => [
                    ['title' => "Architecture", 'titleEn' => "Architecture", 'lessons' => [
                        ['title' => "HANA, Fiori et Universal Journal", 'titleEn' => "HANA, Fiori and Universal Journal", 'minutes' => 40],
                    ]],
                    ['title' => "Migration", 'titleEn' => "Migration", 'lessons' => [
                        ['title' => "Approches de conversion et readiness", 'titleEn' => "Conversion approaches and readiness", 'minutes' => 35],
                    ]],
                ],
            ],
            [
                'slug' => 'fiori-ux',
                'track' => 'sap',
                'module' => 'Fiori',
                'family' => 'plateforme',
                'level' => 'fondamentaux',
                'title' => "SAP Fiori - Expérience utilisateur",
                'titleEn' => "SAP Fiori - User Experience",
                'summary' => "Principes Fiori, applications, tuiles, rôles et personnalisation de l'interface.",
                'summaryEn' => "Fiori principles, apps, tiles, roles and interface personalization.",
                'durationHours' => 3,
                'labIncluded' => false,
                'trainerSlug' => 'mr-ivo-babila',
                'image' => '/assets/images/hero-parcours.jpg',
                'objectives' => ["Comprendre les principes Fiori", "Naviguer dans le launchpad", "Gérer les rôles et tuiles", "Personnaliser l'expérience utilisateur"],
                'objectivesEn' => ["Understand Fiori principles", "Navigate the launchpad", "Manage roles and tiles", "Customize the user experience"],
                'prerequisites' => ["Aucun prérequis technique avancé"],
                'prerequisitesEn' => ["No advanced technical prerequisite"],
                'sections' => [
                    ['title' => "Fiori", 'titleEn' => "Fiori", 'lessons' => [
                        ['title' => "Design et applications Fiori", 'titleEn' => "Fiori design and apps", 'minutes' => 30],
                    ]],
                    ['title' => "Launchpad", 'titleEn' => "Launchpad", 'lessons' => [
                        ['title' => "Rôles, catalogues et tuiles", 'titleEn' => "Roles, catalogs and tiles", 'minutes' => 30],
                    ]],
                ],
            ],
            [
                'slug' => 'basis-administration',
                'track' => 'sap',
                'module' => 'BASIS',
                'family' => 'technique',
                'level' => 'consultant',
                'title' => "SAP BASIS - Administration système",
                'titleEn' => "SAP BASIS - System Administration",
                'summary' => "Installation, utilisateurs, autorisations, transports, sauvegardes et supervision.",
                'summaryEn' => "Installation, users, authorizations, transports, backups and monitoring.",
                'durationHours' => 8,
                'labIncluded' => true,
                'trainerSlug' => 'mr-ivo-babila',
                'image' => '/assets/images/hero-certifications.jpg',
                'objectives' => ["Administrer un système SAP", "Gérer utilisateurs et autorisations", "Organiser les transports", "Superviser les performances"],
                'objectivesEn' => ["Administer an SAP system", "Manage users and authorizations", "Organize transports", "Monitor performance"],
                'prerequisites' => ["Bases des systèmes d'exploitation et des bases de données"],
                'prerequisitesEn' => ["Operating systems and database basics"],
                'sections' => [
                    ['title' => "Administration", 'titleEn' => "Administration", 'lessons' => [
                        ['title' => "Utilisateurs, rôles et autorisations", 'titleEn' => "Users, roles and authorizations", 'minutes' => 40],
                    ]],
                    ['title' => "Exploitation", 'titleEn' => "Operations", 'lessons' => [
                        ['title' => "Transports, sauvegardes et supervision", 'titleEn' => "Transports, backups and monitoring", 'minutes' => 40],
                    ]],
                ],
            ],
            [
                'slug' => 'btp-business-technology-platform',
                'track' => 'sap',
                'module' => 'BTP',
                'family' => 'plateforme',
                'level' => 'consultant',
                'title' => "SAP BTP - Business Technology Platform",
                'titleEn' => "SAP BTP - Business Technology Platform",
                'summary' => "Extension, intégration et automatisation des processus avec la plateforme cloud SAP.",
                'summaryEn' => "Extension, integration and automation of processes with the SAP cloud platform.",
                'durationHours' => 6,
                'labIncluded' => false,
                'trainerSlug' => 'mr-ivo-babila',
                'image' => '/assets/images/hero-ibn-group.jpg',
                'objectives' => ["Comprendre les services BTP", "Intégrer des applications", "Automatiser des processus", "Sécuriser les extensions"],
                'objectivesEn' => ["Understand BTP services", "Integrate applications", "Automate processes", "Secure extensions"],
                'prerequisites' => ["Notions de cloud et d'intégration"],
                'prerequisitesEn' => ["Cloud and integration basics"],
                'sections' => [
                    ['title' => "BTP", 'titleEn' => "BTP", 'lessons' => [
                        ['title' => "Services, environnements et Integration Suite", 'titleEn' => "Services, environments and Integration Suite", 'minutes' => 40],
                    ]],
                    ['title' => "Extensions", 'titleEn' => "Extensions", 'lessons' => [
                        ['title' => "Développement et automatisation", 'titleEn' => "Development and automation", 'minutes' => 40],
                    ]],
                ],
            ],
            [
                'slug' => 'analytics-cloud',
                'track' => 'sap',
                'module' => 'SAC',
                'family' => 'donnees',
                'level' => 'fondamentaux',
                'title' => "SAP Analytics Cloud - Reporting et analyse",
                'titleEn' => "SAP Analytics Cloud - Reporting and Analytics",
                'summary' => "Tableaux de bord, modèles de données, planification et analyse décisionnelle.",
                'summaryEn' => "Dashboards, data models, planning and business analytics.",
                'durationHours' => 5,
                'labIncluded' => false,
                'trainerSlug' => 'mr-legima',
                'image' => '/assets/images/ibn-group-team.jpeg',
                'objectives' => ["Créer des tableaux de bord", "Modéliser les données", "Analyser les indicateurs", "Partager les rapports"],
                'objectivesEn' => ["Build dashboards", "Model data", "Analyze KPIs", "Share reports"],
                'prerequisites' => ["Notions de reporting ou de tableur"],
                'prerequisitesEn' => ["Reporting or spreadsheet basics"],
                'sections' => [
                    ['title' => "Analytics", 'titleEn' => "Analytics", 'lessons' => [
                        ['title' => "Modèles et histoires de données", 'titleEn' => "Models and data stories", 'minutes' => 35],
                    ]],
                    ['title' => "Planification", 'titleEn' => "Planning", 'lessons' => [
                        ['title' => "Indicateurs et partage", 'titleEn' => "KPIs and sharing", 'minutes' => 30],
                    ]],
                ],
            ],
            [
                'slug' => 'bi-business-intelligence',
                'track' => 'sap',
                'module' => 'BI',
                'family' => 'donnees',
                'level' => 'consultant',
                'title' => "SAP BI - Business Intelligence",
                'titleEn' => "SAP BI - Business Intelligence",
                'summary' => "Modélisation analytique, entrepôts de données et restitution des indicateurs.",
                'summaryEn' => "Analytical modeling, data warehousing and KPI delivery.",
                'durationHours' => 6,
                'labIncluded' => false,
                'trainerSlug' => 'mr-legima',
                'image' => '/assets/images/hero-catalogue.jpg',
                'objectives' => ["Comprendre l'architecture BI", "Modéliser un entrepôt", "Construire des rapports", "Fiabiliser les données"],
                'objectivesEn' => ["Understand BI architecture", "Model a data warehouse", "Build reports", "Ensure data quality"],
                'prerequisites' => ["Notions de bases de données"],
                'prerequisitesEn' => ["Database basics"],
                'sections' => [
                    ['title' => "BI", 'titleEn' => "BI", 'lessons' => [
                        ['title' => "Modélisation et flux de données", 'titleEn' => "Modeling and data flows", 'minutes' => 40],
                    ]],
                    ['title' => "Restitution", 'titleEn' => "Reporting", 'lessons' => [
                        ['title' => "Rapports et indicateurs", 'titleEn' => "Reports and KPIs", 'minutes' => 35],
                    ]],
                ],
            ],
            [
                'slug' => 'hcm-successfactors',
                'track' => 'sap',
                'module' => 'HCM',
                'family' => 'rh',
                'level' => 'fondamentaux',
                'title' => "SAP HCM et SuccessFactors - Ressources humaines",
                'titleEn' => "SAP HCM and SuccessFactors - Human Resources",
                'summary' => "Administration du personnel, paie, talents et gestion des formations.",
                'summaryEn' => "Personnel administration, payroll, talent and learning management.",
                'durationHours' => 5,
                'labIncluded' => false,
                'trainerSlug' => 'mr-legima',
                'image' => '/assets/images/ibn-group-team.jpeg',
                'objectives' => ["Comprendre les processus RH", "Administrer le personnel", "Gérer les talents", "Suivre les formations"],
                'objectivesEn' => ["Understand HR processes", "Administer personnel", "Manage talent", "Track training"],
                'prerequisites' => ["Notions de gestion des ressources humaines"],
                'prerequisitesEn' => ["Basic human resources knowledge"],
                'sections' => [
                    ['title' => "RH", 'titleEn' => "HR", 'lessons' => [
                        ['title' => "Administration du personnel et paie", 'titleEn' => "Personnel administration and payroll", 'minutes' => 35],
                    ]],
                    ['title' => "Talents", 'titleEn' => "Talent", 'lessons' => [
                        ['title' => "Recrutement, formation et performance", 'titleEn' => "Recruiting, learning and performance", 'minutes' => 35],
                    ]],
                ],
            ],
            [
                'slug' => 'business-ai-joule',
                'track' => 'sap',
                'module' => 'Business AI',
                'family' => 'donnees',
                'level' => 'decouverte',
                'title' => "SAP Business AI et Joule - Introduction",
                'titleEn' => "SAP Business AI and Joule - Introduction",
                'summary' => "Assistants intelligents, cas d'usage métier et principes de l'IA dans SAP.",
                'summaryEn' => "Intelligent assistants, business use cases and AI principles in SAP.",
                'durationHours' => 3,
                'labIncluded' => false,
                'trainerSlug' => 'mr-ivo-babila',
                'image' => '/assets/images/WhatsApp Image 2026-11-11 at 15.56.36 copy.jpeg',
                'objectives' => ["Comprendre les cas d'usage de l'IA", "Situer Joule dans les processus", "Identifier les limites", "Évaluer la valeur métier"],
                'objectivesEn' => ["Understand AI use cases", "Position Joule in processes", "Identify limitations", "Assess business value"],
                'prerequisites' => ["Aucun prérequis technique"],
                'prerequisitesEn' => ["No technical prerequisite"],
                'sections' => [
                    ['title' => "Business AI", 'titleEn' => "Business AI", 'lessons' => [
                        ['title' => "Assistants, agents et cas d'usage", 'titleEn' => "Assistants, agents and use cases", 'minutes' => 30],
                    ]],
                    ['title' => "Gouvernance", 'titleEn' => "Governance", 'lessons' => [
                        ['title' => "Qualité, sécurité et limites", 'titleEn' => "Quality, security and limitations", 'minutes' => 30],
                    ]],
                ],
            ],
            [
                'slug' => 'odoo-comptabilite',
                'track' => 'odoo',
                'module' => 'Comptabilité',
                'family' => 'odoo-fonctionnel',
                'level' => 'fondamentaux',
                'title' => "Odoo - Comptabilité",
                'titleEn' => "Odoo - Accounting",
                'summary' => "Plan comptable, facturation, paiements, rapprochement bancaire et rapports financiers.",
                'summaryEn' => "Chart of accounts, invoicing, payments, bank reconciliation, and financial reports.",
                'durationHours' => 6,
                'labIncluded' => true,
                'trainerSlug' => 'mr-legima',
                'image' => '/assets/images/courses/odoo-comptabilite.jpg',
                'objectives' => ["Configurer la comptabilité Odoo", "Gérer la facturation et les paiements", "Effectuer le rapprochement bancaire", "Produire des rapports financiers"],
                'objectivesEn' => ["Configure Odoo accounting", "Manage invoicing and payments", "Perform bank reconciliation", "Produce financial reports"],
                'prerequisites' => ["Notions de comptabilité"],
                'prerequisitesEn' => ["Accounting basics"],
                'sections' => [
                    ['title' => "Configuration", 'titleEn' => "Configuration", 'lessons' => [
                        ['title' => "Plan comptable et journaux", 'titleEn' => "Chart of accounts and journals", 'minutes' => 30],
                    ]],
                    ['title' => "Opérations", 'titleEn' => "Operations", 'lessons' => [
                        ['title' => "Facturation et rapprochement bancaire", 'titleEn' => "Invoicing and bank reconciliation", 'minutes' => 35],
                    ]],
                ],
            ],
            [
                'slug' => 'odoo-ventes-achats',
                'track' => 'odoo',
                'module' => 'Ventes & Achats',
                'family' => 'odoo-fonctionnel',
                'level' => 'fondamentaux',
                'title' => "Odoo - Ventes & Achats",
                'titleEn' => "Odoo - Sales & Purchase",
                'summary' => "Devis, commandes clients et fournisseurs, stocks et flux commerciaux.",
                'summaryEn' => "Quotations, sales and purchase orders, inventory and commercial flows.",
                'durationHours' => 6,
                'labIncluded' => true,
                'trainerSlug' => 'mr-chami',
                'image' => '/assets/images/courses/odoo-ventes.jpg',
                'objectives' => ["Créer des devis et commandes", "Gérer les achats et les stocks", "Suivre le cycle commercial", "Analyser les ventes"],
                'objectivesEn' => ["Create quotations and orders", "Manage purchases and inventory", "Track the sales cycle", "Analyze sales"],
                'prerequisites' => ["Notions de commerce ou de gestion"],
                'prerequisitesEn' => ["Sales or management basics"],
                'sections' => [
                    ['title' => "Ventes", 'titleEn' => "Sales", 'lessons' => [
                        ['title' => "Devis, commandes et facturation", 'titleEn' => "Quotations, orders and invoicing", 'minutes' => 30],
                    ]],
                    ['title' => "Achats", 'titleEn' => "Purchasing", 'lessons' => [
                        ['title' => "Commandes fournisseurs et réception", 'titleEn' => "Purchase orders and receipts", 'minutes' => 30],
                    ]],
                ],
            ],
            [
                'slug' => 'odoo-inventaire',
                'track' => 'odoo',
                'module' => 'Inventaire',
                'family' => 'odoo-fonctionnel',
                'level' => 'fondamentaux',
                'title' => "Odoo - Inventaire et logistique",
                'titleEn' => "Odoo - Inventory and Logistics",
                'summary' => "Emplacements, réceptions, livraisons, transferts et valorisation des stocks.",
                'summaryEn' => "Locations, receipts, deliveries, transfers and inventory valuation.",
                'durationHours' => 5,
                'labIncluded' => true,
                'trainerSlug' => 'mr-chami',
                'image' => '/assets/images/hero-catalogue.jpg',
                'objectives' => ["Organiser les emplacements", "Gérer les réceptions et livraisons", "Réaliser les transferts", "Suivre la valorisation"],
                'objectivesEn' => ["Organize locations", "Manage receipts and deliveries", "Perform transfers", "Track valuation"],
                'prerequisites' => ["Notions de logistique"],
                'prerequisitesEn' => ["Logistics basics"],
                'sections' => [
                    ['title' => "Stocks", 'titleEn' => "Inventory", 'lessons' => [
                        ['title' => "Emplacements et opérations", 'titleEn' => "Locations and operations", 'minutes' => 30],
                    ]],
                    ['title' => "Valorisation", 'titleEn' => "Valuation", 'lessons' => [
                        ['title' => "Inventaire et rapports", 'titleEn' => "Inventory and reports", 'minutes' => 30],
                    ]],
                ],
            ],
            [
                'slug' => 'odoo-fabrication',
                'track' => 'odoo',
                'module' => 'Fabrication',
                'family' => 'odoo-fonctionnel',
                'level' => 'consultant',
                'title' => "Odoo - Fabrication (MRP)",
                'titleEn' => "Odoo - Manufacturing (MRP)",
                'summary' => "Nomenclatures, ordres de fabrication, planification et contrôle qualité.",
                'summaryEn' => "Bills of material, manufacturing orders, planning and quality control.",
                'durationHours' => 6,
                'labIncluded' => true,
                'trainerSlug' => 'mr-chami',
                'image' => '/assets/images/hero-parcours.jpg',
                'objectives' => ["Créer des nomenclatures", "Gérer les ordres de fabrication", "Planifier la production", "Contrôler la qualité"],
                'objectivesEn' => ["Create bills of material", "Manage manufacturing orders", "Plan production", "Control quality"],
                'prerequisites' => ["Notions de production"],
                'prerequisitesEn' => ["Production basics"],
                'sections' => [
                    ['title' => "MRP", 'titleEn' => "MRP", 'lessons' => [
                        ['title' => "Nomenclatures et postes de charge", 'titleEn' => "BOMs and work centers", 'minutes' => 35],
                    ]],
                    ['title' => "Exécution", 'titleEn' => "Execution", 'lessons' => [
                        ['title' => "Ordres de fabrication et qualité", 'titleEn' => "Manufacturing orders and quality", 'minutes' => 35],
                    ]],
                ],
            ],
            [
                'slug' => 'odoo-rh-projets',
                'track' => 'odoo',
                'module' => 'RH & Projets',
                'family' => 'odoo-fonctionnel',
                'level' => 'fondamentaux',
                'title' => "Odoo - RH, Projets et collaboration",
                'titleEn' => "Odoo - HR, Projects and Collaboration",
                'summary' => "Employés, congés, recrutement, projets, tâches et suivi du temps.",
                'summaryEn' => "Employees, leave, recruiting, projects, tasks and timesheets.",
                'durationHours' => 5,
                'labIncluded' => true,
                'trainerSlug' => 'mr-legima',
                'image' => '/assets/images/ibn-group-team.jpeg',
                'objectives' => ["Gérer les employés et congés", "Suivre le recrutement", "Organiser les projets", "Suivre le temps passé"],
                'objectivesEn' => ["Manage employees and leave", "Track recruiting", "Organize projects", "Track time spent"],
                'prerequisites' => ["Notions de gestion d'équipe"],
                'prerequisitesEn' => ["Team management basics"],
                'sections' => [
                    ['title' => "RH", 'titleEn' => "HR", 'lessons' => [
                        ['title' => "Employés, congés et recrutement", 'titleEn' => "Employees, leave and recruiting", 'minutes' => 30],
                    ]],
                    ['title' => "Projets", 'titleEn' => "Projects", 'lessons' => [
                        ['title' => "Projets, tâches et feuilles de temps", 'titleEn' => "Projects, tasks and timesheets", 'minutes' => 30],
                    ]],
                ],
            ],
            [
                'slug' => 'odoo-technique',
                'track' => 'odoo',
                'module' => 'Technique',
                'family' => 'odoo-technique',
                'level' => 'consultant',
                'title' => "Odoo - Technique & Personnalisation",
                'titleEn' => "Odoo - Technical & Customization",
                'summary' => "Architecture, modules, vues XML, workflows métier et bonnes pratiques.",
                'summaryEn' => "Architecture, modules, XML views, business workflows and best practices.",
                'durationHours' => 8,
                'labIncluded' => true,
                'trainerSlug' => 'mr-ivo-babila',
                'image' => '/assets/images/courses/odoo-technique.jpg',
                'objectives' => ["Comprendre l'architecture Odoo", "Personnaliser modules et vues", "Adapter les workflows métier", "Préparer un déploiement"],
                'objectivesEn' => ["Understand Odoo architecture", "Customize modules and views", "Adapt business workflows", "Prepare a deployment"],
                'prerequisites' => ["Notions de Python et de bases de données"],
                'prerequisitesEn' => ["Python and database basics"],
                'sections' => [
                    ['title' => "Architecture", 'titleEn' => "Architecture", 'lessons' => [
                        ['title' => "Structure d'un module Odoo", 'titleEn' => "Structure of an Odoo module", 'minutes' => 35],
                    ]],
                    ['title' => "Personnalisation", 'titleEn' => "Customization", 'lessons' => [
                        ['title' => "Vues, champs et workflows", 'titleEn' => "Views, fields and workflows", 'minutes' => 40],
                    ]],
                ],
            ],
            [
                'slug' => 'odoo-developpement-python',
                'track' => 'odoo',
                'module' => 'Développement Python',
                'family' => 'odoo-technique',
                'level' => 'expert',
                'title' => "Odoo - Développement Python et API",
                'titleEn' => "Odoo - Python Development and API",
                'summary' => "ORM, modules Python, API, tests et intégration avec des systèmes externes.",
                'summaryEn' => "ORM, Python modules, API, tests and integration with external systems.",
                'durationHours' => 8,
                'labIncluded' => true,
                'trainerSlug' => 'mr-ivo-babila',
                'image' => '/assets/images/hero-certifications.jpg',
                'objectives' => ["Maîtriser l'ORM Odoo", "Créer des modules Python", "Exposer une API", "Écrire des tests"],
                'objectivesEn' => ["Master the Odoo ORM", "Create Python modules", "Expose an API", "Write tests"],
                'prerequisites' => ["Python et SQL"],
                'prerequisitesEn' => ["Python and SQL"],
                'sections' => [
                    ['title' => "Développement", 'titleEn' => "Development", 'lessons' => [
                        ['title' => "ORM, modèles et contrôleurs", 'titleEn' => "ORM, models and controllers", 'minutes' => 40],
                    ]],
                    ['title' => "Intégration", 'titleEn' => "Integration", 'lessons' => [
                        ['title' => "API, tests et déploiement", 'titleEn' => "API, tests and deployment", 'minutes' => 40],
                    ]],
                ],
            ],
        ];

        return $courses;
    }
}

if (!function_exists('elevate_course')) {
    function elevate_course(string $slug): ?array
    {
        foreach (elevate_courses() as $course) {
            if ($course['slug'] === $slug) {
                return $course;
            }
        }
        return null;
    }
}

if (!function_exists('elevate_courses_by_track')) {
    function elevate_courses_by_track(string $track): array
    {
        return array_values(array_filter(elevate_courses(), static fn ($c) => $c['track'] === $track));
    }
}

if (!function_exists('elevate_trainers')) {
    function elevate_trainers(): array
    {
        return [
            [
                'slug' => 'mr-legima',
                'name' => 'Mr. Legima',
                'title' => 'Formateur SAP & Odoo',
                'titleEn' => 'SAP & Odoo Trainer',
                'photo' => '/assets/images/2.jpg',
                'specialties' => ['SAP FI/CO', 'Odoo Comptabilité', 'ERP'],
                'courseSlugs' => ['fi-comptabilite-generale', 'odoo-comptabilite', 'analytics-cloud', 'bi-business-intelligence', 'hcm-successfactors', 'odoo-rh-projets'],
                'tracks' => ['sap', 'odoo'],
                'bio' => "Formateur spécialisé en solutions ERP, il accompagne les apprenants sur les modules financiers SAP et les applications de comptabilité Odoo avec une approche pratique orientée métier.",
                'bioEn' => "ERP trainer specializing in SAP financial modules and Odoo accounting applications, supporting learners with a practical, business-oriented approach.",
            ],
            [
                'slug' => 'mr-chami',
                'name' => 'Mr. Chami',
                'title' => 'Formateur SAP & Odoo',
                'titleEn' => 'SAP & Odoo Trainer',
                'photo' => '/assets/images/3.jpg',
                'specialties' => ['SAP MM/SD', 'Odoo Ventes & Achats', 'Logistique'],
                'courseSlugs' => ['mm-achats-stocks', 'sd-ventes-distribution', 'pp-planification-production', 'odoo-ventes-achats', 'odoo-inventaire', 'odoo-fabrication'],
                'tracks' => ['sap', 'odoo'],
                'bio' => "Formateur expert en processus logistiques et commerciaux, il intervient sur SAP MM/SD ainsi que sur les applications Odoo Ventes, Achats et Inventaire.",
                'bioEn' => "Trainer expert in logistics and commercial processes, delivering courses on SAP MM/SD as well as Odoo Sales, Purchase, and Inventory apps.",
            ],
            [
                'slug' => 'mr-ivo-babila',
                'name' => 'Mr. Ivo Babila',
                'title' => 'Formateur SAP & Odoo',
                'titleEn' => 'SAP & Odoo Trainer',
                'photo' => '/assets/images/4.jpg',
                'specialties' => ['SAP ABAP', 'Odoo Technique', 'Intégration ERP'],
                'courseSlugs' => ['abap-fondamentaux', 's4hana-fondamentaux', 'fiori-ux', 'basis-administration', 'btp-business-technology-platform', 'business-ai-joule', 'odoo-technique', 'odoo-developpement-python'],
                'tracks' => ['sap', 'odoo'],
                'bio' => "Formateur technique SAP et Odoo, il accompagne les apprenants sur le développement, la personnalisation et l'intégration des solutions ERP.",
                'bioEn' => "Technical SAP and Odoo trainer, supporting learners in development, customization, and integration of ERP solutions.",
            ],
        ];
    }
}

if (!function_exists('elevate_trainer')) {
    function elevate_trainer(string $slug): ?array
    {
        foreach (elevate_trainers() as $trainer) {
            if ($trainer['slug'] === $slug) {
                return $trainer;
            }
        }
        return null;
    }
}

if (!function_exists('elevate_parcours')) {
    function elevate_parcours(): array
    {
        return [
            [
                'slug' => 'sap-functional-consultant',
                'track' => 'sap',
                'title' => 'Consultant SAP Finance',
                'titleEn' => 'SAP Finance Consultant',
                'summary' => "De la comptabilité générale au contrôle de gestion, jusqu'à S/4HANA Finance.",
                'summaryEn' => "From general ledger to controlling, up to S/4HANA Finance.",
                'audience' => ['Comptables', 'Contrôleurs de gestion'],
                'audienceEn' => ['Accountants', 'Management controllers'],
                'steps' => ['fi-comptabilite-generale', 's4hana-fondamentaux'],
                'totalHours' => 10,
                'certificationTarget' => 'S/4HANA Finance',
            ],
            [
                'slug' => 'sap-logistique',
                'track' => 'sap',
                'title' => 'Consultant SAP Logistique',
                'titleEn' => 'SAP Logistics Consultant',
                'summary' => "Achats, stocks, ventes et distribution : la chaîne logistique complète.",
                'summaryEn' => "Purchasing, inventory, sales and distribution: the complete logistics chain.",
                'audience' => ['Acheteurs', 'Logisticiens'],
                'audienceEn' => ['Buyers', 'Logistics specialists'],
                'steps' => ['mm-achats-stocks', 'sd-ventes-distribution'],
                'totalHours' => 10,
                'certificationTarget' => 'Logistique',
            ],
            [
                'slug' => 'sap-abap-dev',
                'track' => 'sap',
                'title' => 'Développeur SAP ABAP',
                'titleEn' => 'SAP ABAP Developer',
                'summary' => "Apprenez les fondamentaux du développement ABAP pour SAP.",
                'summaryEn' => "Learn the fundamentals of ABAP development for SAP.",
                'audience' => ['Développeurs', 'Étudiants'],
                'audienceEn' => ['Developers', 'Students'],
                'steps' => ['abap-fondamentaux', 'fiori-ux'],
                'totalHours' => 11,
                'certificationTarget' => 'ABAP',
            ],
            [
                'slug' => 'sap-data-analytics',
                'track' => 'sap',
                'title' => 'Consultant Data & Analytics SAP',
                'titleEn' => 'SAP Data & Analytics Consultant',
                'summary' => "Reporting, modélisation et analyse des données avec SAP BI et Analytics Cloud.",
                'summaryEn' => "Reporting, modeling and data analysis with SAP BI and Analytics Cloud.",
                'audience' => ['Analystes', 'Contrôleurs de gestion'],
                'audienceEn' => ['Analysts', 'Management controllers'],
                'steps' => ['analytics-cloud', 'bi-business-intelligence'],
                'totalHours' => 11,
                'certificationTarget' => 'SAP Analytics Cloud',
            ],
            [
                'slug' => 'odoo-fonctionnel',
                'track' => 'odoo',
                'title' => 'Parcours Odoo Fonctionnel',
                'titleEn' => 'Odoo Functional Path',
                'summary' => "Maîtrisez les applications Odoo Comptabilité, Ventes et Achats pour piloter votre activité.",
                'summaryEn' => "Master Odoo Accounting, Sales and Purchase apps to run your business.",
                'audience' => ['Comptables', 'Responsables commerciaux', 'Gestionnaires'],
                'audienceEn' => ['Accountants', 'Sales managers', 'Managers'],
                'steps' => ['odoo-comptabilite', 'odoo-ventes-achats', 'odoo-inventaire'],
                'totalHours' => 17,
                'certificationTarget' => 'Odoo Functional',
            ],
            [
                'slug' => 'odoo-technique',
                'track' => 'odoo',
                'title' => 'Parcours Odoo Technique',
                'titleEn' => 'Odoo Technical Path',
                'summary' => "Apprenez à personnaliser et adapter Odoo aux besoins métier de votre organisation.",
                'summaryEn' => "Learn to customize and adapt Odoo to your organization's business needs.",
                'audience' => ['Développeurs', 'Consultants techniques'],
                'audienceEn' => ['Developers', 'Technical consultants'],
                'steps' => ['odoo-technique', 'odoo-developpement-python'],
                'totalHours' => 16,
                'certificationTarget' => 'Odoo Technical',
            ],
        ];
    }
}

if (!function_exists('elevate_parcours_by_track')) {
    function elevate_parcours_by_track(string $track): array
    {
        return array_values(array_filter(elevate_parcours(), static fn ($p) => $p['track'] === $track));
    }
}

if (!function_exists('elevate_certifications')) {
    function elevate_certifications(): array
    {
        return [
            [
                'slug' => 'cert-s4hana-finance',
                'track' => 'sap',
                'title' => 'Certification S/4HANA Finance',
                'titleEn' => 'S/4HANA Finance Certification',
                'code' => 'C_TS4FI',
                'officialName' => 'SAP Certified - SAP S/4HANA Cloud Private Edition, Financial Accounting',
                'officialNameEn' => 'SAP Certified - SAP S/4HANA Cloud Private Edition, Financial Accounting',
                'prepParcoursSlug' => 'sap-functional-consultant',
            ],
            [
                'slug' => 'cert-s4hana-logistique',
                'track' => 'sap',
                'title' => 'Certification S/4HANA Achats & Approvisionnements',
                'titleEn' => 'S/4HANA Sourcing and Procurement Certification',
                'code' => 'C_TS452',
                'officialName' => 'SAP Certified - SAP S/4HANA Cloud Private Edition, Sourcing and Procurement',
                'officialNameEn' => 'SAP Certified - SAP S/4HANA Cloud Private Edition, Sourcing and Procurement',
                'prepParcoursSlug' => 'sap-logistique',
            ],
            [
                'slug' => 'cert-abap',
                'track' => 'sap',
                'title' => 'Certification ABAP',
                'titleEn' => 'ABAP Certification',
                'code' => 'C_ABAPD',
                'officialName' => 'SAP Certified - Backend Developer - ABAP Cloud (Beta Version)',
                'officialNameEn' => 'SAP Certified - Backend Developer - ABAP Cloud (Beta Version)',
                'prepParcoursSlug' => 'sap-abap-dev',
            ],
            [
                'slug' => 'cert-odoo-fonctionnel',
                'track' => 'odoo',
                'title' => 'Certification Odoo Fonctionnel',
                'titleEn' => 'Odoo Functional Certification',
                'code' => 'Odoo 19',
                'officialName' => 'Odoo 19 Functional Certification',
                'officialNameEn' => 'Odoo 19 Functional Certification',
                'prepParcoursSlug' => 'odoo-fonctionnel',
            ],
            [
                'slug' => 'cert-odoo-technique',
                'track' => 'odoo',
                'title' => 'Certification Odoo Technique',
                'titleEn' => 'Odoo Technical Certification',
                'code' => 'Odoo 19',
                'officialName' => 'Odoo 19 Technical Certification',
                'officialNameEn' => 'Odoo 19 Technical Certification',
                'prepParcoursSlug' => 'odoo-technique',
            ],
        ];
    }
}

if (!function_exists('elevate_exams')) {
    function elevate_exams(): array
    {
        return [
            ['slug' => 'fi-comptabilite-generale', 'track' => 'sap', 'module' => 'SAP FI', 'title' => 'Comptabilité générale', 'titleEn' => 'General Ledger', 'questionCount' => 5, 'minutes' => 15],
            ['slug' => 'mm-achats-stocks', 'track' => 'sap', 'module' => 'SAP MM', 'title' => 'Achats & Stocks', 'titleEn' => 'Purchasing & Inventory', 'questionCount' => 5, 'minutes' => 15],
            ['slug' => 'sd-ventes-distribution', 'track' => 'sap', 'module' => 'SAP SD', 'title' => 'Ventes & Distribution', 'titleEn' => 'Sales & Distribution', 'questionCount' => 5, 'minutes' => 15],
            ['slug' => 'abap-fondamentaux', 'track' => 'sap', 'module' => 'SAP ABAP', 'title' => 'Développement', 'titleEn' => 'Development', 'questionCount' => 5, 'minutes' => 20],
            ['slug' => 'odoo-comptabilite', 'track' => 'odoo', 'module' => 'Odoo', 'title' => 'Comptabilité', 'titleEn' => 'Accounting', 'questionCount' => 5, 'minutes' => 15],
            ['slug' => 'odoo-ventes-achats', 'track' => 'odoo', 'module' => 'Odoo', 'title' => 'Ventes & Achats', 'titleEn' => 'Sales & Purchase', 'questionCount' => 5, 'minutes' => 15],
            ['slug' => 'odoo-technique', 'track' => 'odoo', 'module' => 'Odoo', 'title' => 'Technique & Personnalisation', 'titleEn' => 'Technical & Customization', 'questionCount' => 5, 'minutes' => 15],
        ];
    }
}

if (!function_exists('elevate_evaluation_banks')) {
    function elevate_evaluation_banks(): array
    {
        return [
            'fi-comptabilite-generale' => [
                [
                    'q' => "Quel code transaction SAP permet la saisie d'une pièce comptable au grand livre ?",
                    'qEn' => "Which SAP transaction code is used to post a G/L account document?",
                    'options' => ['FB50', 'FS00', 'F110', 'OB52'],
                    'optionsEn' => ['FB50', 'FS00', 'F110', 'OB52'],
                    'correct' => 0,
                    'explanation' => "FB50 permet la saisie rapide des écritures au grand livre.",
                    'explanationEn' => "FB50 is used to quickly post general ledger documents.",
                ],
                [
                    'q' => "Quelle entité organisationnelle est requise pour publier des états financiers légaux ?",
                    'qEn' => "Which organizational unit is required to publish legal financial statements?",
                    'options' => ['Le domaine de contrôle', 'Le code société', 'Le secteur d\'activité', 'Le périmètre de résultat'],
                    'optionsEn' => ['Controlling area', 'Company code', 'Business area', 'Profit center'],
                    'correct' => 1,
                    'explanation' => "Le code société est l'entité juridique et légale autonome dans SAP FI.",
                    'explanationEn' => "The company code is the independent legal entity in SAP FI.",
                ],
                [
                    'q' => "Que contrôle le groupe de statuts de zones d'un compte général ?",
                    'qEn' => "What does the field status group of a G/L account control?",
                    'options' => ['Les autorisations utilisateur', 'Le caractère obligatoire, facultatif ou masqué des champs', 'La devise de la banque', 'La date de clôture'],
                    'optionsEn' => ['User authorizations', 'Whether fields are required, optional or hidden', 'The bank currency', 'The closing date'],
                    'correct' => 1,
                    'explanation' => "Le field status group définit l'affichage des champs lors de la saisie.",
                    'explanationEn' => "The field status group defines field display during entry.",
                ],
                [
                    'q' => "Quelle clé de comptabilisation correspond au débit d'un compte général ?",
                    'qEn' => "Which posting key corresponds to a G/L account debit?",
                    'options' => ['01', '40', '50', '31'],
                    'optionsEn' => ['01', '40', '50', '31'],
                    'correct' => 1,
                    'explanation' => "La clé 40 est le débit compte général, la clé 50 le crédit.",
                    'explanationEn' => "Key 40 is the G/L debit, key 50 is the G/L credit.",
                ],
                [
                    'q' => "Quelle table universelle regroupe les données financières dans S/4HANA ?",
                    'qEn' => "Which universal table consolidates financial data in S/4HANA?",
                    'options' => ['BKPF', 'BSEG', 'ACDOCA', 'COEP'],
                    'optionsEn' => ['BKPF', 'BSEG', 'ACDOCA', 'COEP'],
                    'correct' => 2,
                    'explanation' => "ACDOCA est le journal universel qui regroupe FI et CO.",
                    'explanationEn' => "ACDOCA is the universal journal combining FI and CO.",
                ],
            ],
            'mm-achats-stocks' => [
                [
                    'q' => "Quelle transaction permet de créer une commande d'achat dans SAP MM ?",
                    'qEn' => "Which transaction is used to create a purchase order in SAP MM?",
                    'options' => ['ME21N', 'ME51N', 'MIGO', 'MIRO'],
                    'optionsEn' => ['ME21N', 'ME51N', 'MIGO', 'MIRO'],
                    'correct' => 0,
                    'explanation' => "ME21N est la transaction standard de création d'une commande d'achat.",
                    'explanationEn' => "ME21N is the standard transaction to create a purchase order.",
                ],
                [
                    'q' => "Quel code mouvement correspond à une réception de marchandises contre commande ?",
                    'qEn' => "Which movement type is used for a goods receipt against a purchase order?",
                    'options' => ['101', '201', '261', '501'],
                    'optionsEn' => ['101', '201', '261', '501'],
                    'correct' => 0,
                    'explanation' => "Le mouvement 101 enregistre l'entrée de marchandises.",
                    'explanationEn' => "Movement type 101 records the goods receipt.",
                ],
                [
                    'q' => "Quelle transaction enregistre la facture fournisseur logistique ?",
                    'qEn' => "Which transaction records the logistics vendor invoice?",
                    'options' => ['MIRO', 'MIGO', 'FB60', 'ME23N'],
                    'optionsEn' => ['MIRO', 'MIGO', 'FB60', 'ME23N'],
                    'correct' => 0,
                    'explanation' => "MIRO gère la vérification des factures avec rapprochement à trois voies.",
                    'explanationEn' => "MIRO handles invoice verification with three-way matching.",
                ],
                [
                    'q' => "Quelle organisation négocie les conditions d'achat avec les fournisseurs ?",
                    'qEn' => "Which organization negotiates purchasing conditions with vendors?",
                    'options' => ['L\'organisation d\'achats', 'Le magasin', 'La division', 'Le groupe d\'acheteurs'],
                    'optionsEn' => ['Purchasing organization', 'Storage location', 'Division', 'Purchasing group'],
                    'correct' => 0,
                    'explanation' => "L'organisation d'achats négocie les prix et conditions.",
                    'explanationEn' => "The purchasing organization negotiates prices and conditions.",
                ],
                [
                    'q' => "Quel objet centralise clients et fournisseurs dans S/4HANA ?",
                    'qEn' => "Which object centralizes customers and vendors in S/4HANA?",
                    'options' => ['Le Business Partner', 'L\'info-record', 'La fiche article', 'La nomenclature'],
                    'optionsEn' => ['Business Partner', 'Info record', 'Material master', 'Bill of material'],
                    'correct' => 0,
                    'explanation' => "Le Business Partner (BP) centralise clients et fournisseurs dans S/4HANA.",
                    'explanationEn' => "The Business Partner (BP) centralizes customers and vendors in S/4HANA.",
                ],
            ],
            'sd-ventes-distribution' => [
                [
                    'q' => "Quel document précède généralement la commande client dans SAP SD ?",
                    'qEn' => "Which document usually precedes the sales order in SAP SD?",
                    'options' => ['Le devis', 'La facture', 'La livraison', 'L\'avoir'],
                    'optionsEn' => ['Quotation', 'Invoice', 'Delivery', 'Credit memo'],
                    'correct' => 0,
                    'explanation' => "Le devis précède la commande client dans le cycle de vente.",
                    'explanationEn' => "The quotation precedes the sales order in the sales cycle.",
                ],
                [
                    'q' => "Quelle transaction crée une commande client dans SAP SD ?",
                    'qEn' => "Which transaction creates a sales order in SAP SD?",
                    'options' => ['VA01', 'VL01N', 'VF01', 'ME21N'],
                    'optionsEn' => ['VA01', 'VL01N', 'VF01', 'ME21N'],
                    'correct' => 0,
                    'explanation' => "VA01 crée une commande client.",
                    'explanationEn' => "VA01 creates a sales order.",
                ],
                [
                    'q' => "Quelle étape suit la livraison dans le cycle de vente ?",
                    'qEn' => "Which step follows delivery in the sales cycle?",
                    'options' => ['La facturation', 'La demande d\'achat', 'La réception', 'Le transport'],
                    'optionsEn' => ['Billing', 'Purchase requisition', 'Goods receipt', 'Shipping'],
                    'correct' => 0,
                    'explanation' => "La facturation suit généralement la livraison.",
                    'explanationEn' => "Billing generally follows delivery.",
                ],
                [
                    'q' => "Quel élément détermine le prix d'un article dans une commande ?",
                    'qEn' => "What determines an item's price in a sales order?",
                    'options' => ['La procédure de tarification', 'Le plan comptable', 'Le code mouvement', 'La nomenclature'],
                    'optionsEn' => ['Pricing procedure', 'Chart of accounts', 'Movement type', 'Bill of material'],
                    'correct' => 0,
                    'explanation' => "La procédure de tarification calcule les prix et remises.",
                    'explanationEn' => "The pricing procedure calculates prices and discounts.",
                ],
                [
                    'q' => "Quel partenaire est associé au client dans une commande ?",
                    'qEn' => "Which partner role is associated with the customer in an order?",
                    'options' => ['Le donneur d\'ordre', 'Le fournisseur', 'Le transporteur', 'Le banquier'],
                    'optionsEn' => ['Sold-to party', 'Vendor', 'Carrier', 'Bank'],
                    'correct' => 0,
                    'explanation' => "Le donneur d'ordre (sold-to party) est le client de la commande.",
                    'explanationEn' => "The sold-to party is the customer of the order.",
                ],
            ],
            'abap-fondamentaux' => [
                [
                    'q' => "Quel éditeur est l'outil standard pour écrire un programme ABAP ?",
                    'qEn' => "Which editor is the standard tool to write an ABAP program?",
                    'options' => ['SE38', 'SE11', 'SE80', 'Toutes ces réponses'],
                    'optionsEn' => ['SE38', 'SE11', 'SE80', 'All of these answers'],
                    'correct' => 3,
                    'explanation' => "SE38, SE11 et SE80 font partie de l'ABAP Workbench.",
                    'explanationEn' => "SE38, SE11 and SE80 are part of the ABAP Workbench.",
                ],
                [
                    'q' => "Quelle transaction gère le dictionnaire de données ABAP ?",
                    'qEn' => "Which transaction manages the ABAP data dictionary?",
                    'options' => ['SE11', 'SE16N', 'SE24', 'SM59'],
                    'optionsEn' => ['SE11', 'SE16N', 'SE24', 'SM59'],
                    'correct' => 0,
                    'explanation' => "SE11 est le dictionnaire de données.",
                    'explanationEn' => "SE11 is the data dictionary.",
                ],
                [
                    'q' => "Comment se termine chaque instruction ABAP ?",
                    'qEn' => "How does each ABAP statement end?",
                    'options' => ['Par un point', 'Par un point-virgule', 'Par deux-points', 'Par une accolade'],
                    'optionsEn' => ['With a period', 'With a semicolon', 'With a colon', 'With a brace'],
                    'correct' => 0,
                    'explanation' => "Chaque instruction ABAP se termine par un point.",
                    'explanationEn' => "Each ABAP statement ends with a period.",
                ],
                [
                    'q' => "Quelle structure manipule plusieurs lignes de données en mémoire ?",
                    'qEn' => "Which structure manipulates multiple data rows in memory?",
                    'options' => ['Une table interne', 'Un work area unique', 'Un paramètre de sélection', 'Un domaine'],
                    'optionsEn' => ['An internal table', 'A single work area', 'A selection parameter', 'A domain'],
                    'correct' => 0,
                    'explanation' => "Les tables internes stockent des ensembles de données.",
                    'explanationEn' => "Internal tables store sets of data.",
                ],
                [
                    'q' => "Quel modèle de programmation moderne SAP recommande-t-il pour le cloud ?",
                    'qEn' => "Which modern programming model does SAP recommend for the cloud?",
                    'options' => ['ABAP RESTful Application Programming Model (RAP)', 'Web Dynpro classique', 'Dynpro SAPscript', 'BAPI obsolètes'],
                    'optionsEn' => ['ABAP RESTful Application Programming Model (RAP)', 'Classic Web Dynpro', 'Dynpro SAPscript', 'Obsolete BAPIs'],
                    'correct' => 0,
                    'explanation' => "RAP est le standard moderne pour les applications Fiori et cloud.",
                    'explanationEn' => "RAP is the modern standard for Fiori and cloud applications.",
                ],
            ],
            'odoo-comptabilite' => [
                [
                    'q' => "Quel module Odoo gère la facturation et les paiements ?",
                    'qEn' => "Which Odoo app manages invoicing and payments?",
                    'options' => ['Comptabilité', 'Inventaire', 'Projet', 'Fabrication'],
                    'optionsEn' => ['Accounting', 'Inventory', 'Project', 'Manufacturing'],
                    'correct' => 0,
                    'explanation' => "Le module Comptabilité gère factures, paiements et rapports.",
                    'explanationEn' => "The Accounting app manages invoices, payments and reports.",
                ],
                [
                    'q' => "Quel document enregistre une vente avant facturation dans Odoo ?",
                    'qEn' => "Which document records a sale before invoicing in Odoo?",
                    'options' => ['Le devis', 'Le bon de livraison', 'L\'avoir', 'Le paiement'],
                    'optionsEn' => ['Quotation', 'Delivery order', 'Credit note', 'Payment'],
                    'correct' => 0,
                    'explanation' => "Le devis devient une commande client après confirmation.",
                    'explanationEn' => "The quotation becomes a sales order after confirmation.",
                ],
                [
                    'q' => "Quel outil permet de rapprocher les opérations bancaires ?",
                    'qEn' => "Which tool reconciles bank transactions?",
                    'options' => ['Le rapprochement bancaire', 'Le plan comptable', 'Le journal des achats', 'La taxe'],
                    'optionsEn' => ['Bank reconciliation', 'Chart of accounts', 'Purchase journal', 'Tax'],
                    'correct' => 0,
                    'explanation' => "Le rapprochement bancaire associe les relevés aux écritures.",
                    'explanationEn' => "Bank reconciliation matches statements with entries.",
                ],
                [
                    'q' => "Où configure-t-on les journaux comptables dans Odoo ?",
                    'qEn' => "Where are accounting journals configured in Odoo?",
                    'options' => ['Dans la configuration de la comptabilité', 'Dans les projets', 'Dans l\'inventaire', 'Dans le site web'],
                    'optionsEn' => ['In accounting configuration', 'In projects', 'In inventory', 'In the website'],
                    'correct' => 0,
                    'explanation' => "Les journaux se configurent dans les paramètres comptables.",
                    'explanationEn' => "Journals are configured in accounting settings.",
                ],
                [
                    'q' => "Quel rapport présente la situation financière de l'entreprise ?",
                    'qEn' => "Which report presents the company's financial position?",
                    'options' => ['Le bilan', 'Le planning', 'La nomenclature', 'Le CRM'],
                    'optionsEn' => ['Balance sheet', 'Planning', 'Bill of material', 'CRM'],
                    'correct' => 0,
                    'explanation' => "Le bilan présente l'actif et le passif.",
                    'explanationEn' => "The balance sheet presents assets and liabilities.",
                ],
            ],
            'odoo-ventes-achats' => [
                [
                    'q' => "Quel module Odoo gère les devis et commandes clients ?",
                    'qEn' => "Which Odoo app manages quotations and sales orders?",
                    'options' => ['Ventes', 'Achats', 'Inventaire', 'Projet'],
                    'optionsEn' => ['Sales', 'Purchase', 'Inventory', 'Project'],
                    'correct' => 0,
                    'explanation' => "Le module Ventes gère devis, commandes et facturation.",
                    'explanationEn' => "The Sales app manages quotations, orders and invoicing.",
                ],
                [
                    'q' => "Quel module gère les commandes fournisseurs ?",
                    'qEn' => "Which app manages purchase orders?",
                    'options' => ['Achats', 'Ventes', 'Comptabilité', 'Site web'],
                    'optionsEn' => ['Purchase', 'Sales', 'Accounting', 'Website'],
                    'correct' => 0,
                    'explanation' => "Le module Achats gère les commandes fournisseurs.",
                    'explanationEn' => "The Purchase app manages purchase orders.",
                ],
                [
                    'q' => "Que devient un devis après confirmation du client ?",
                    'qEn' => "What does a quotation become after customer confirmation?",
                    'options' => ['Une commande client', 'Une facture payée', 'Un avoir', 'Un transfert de stock'],
                    'optionsEn' => ['A sales order', 'A paid invoice', 'A credit note', 'A stock transfer'],
                    'correct' => 0,
                    'explanation' => "Le devis confirmé devient une commande client.",
                    'explanationEn' => "The confirmed quotation becomes a sales order.",
                ],
                [
                    'q' => "Quel module suit les réceptions et livraisons ?",
                    'qEn' => "Which app tracks receipts and deliveries?",
                    'options' => ['Inventaire', 'Comptabilité', 'CRM', 'Projet'],
                    'optionsEn' => ['Inventory', 'Accounting', 'CRM', 'Project'],
                    'correct' => 0,
                    'explanation' => "L'Inventaire suit les mouvements de stock.",
                    'explanationEn' => "Inventory tracks stock movements.",
                ],
                [
                    'q' => "Quel document est généré après livraison pour demander le paiement ?",
                    'qEn' => "Which document is generated after delivery to request payment?",
                    'options' => ['La facture', 'Le devis', 'Le bon de commande', 'Le ticket de caisse'],
                    'optionsEn' => ['The invoice', 'The quotation', 'The purchase order', 'The receipt'],
                    'correct' => 0,
                    'explanation' => "La facture demande le paiement au client.",
                    'explanationEn' => "The invoice requests payment from the customer.",
                ],
            ],
            'odoo-technique' => [
                [
                    'q' => "Quel langage est utilisé pour développer des modules Odoo ?",
                    'qEn' => "Which language is used to develop Odoo modules?",
                    'options' => ['Python', 'Java', 'PHP', 'C#'],
                    'optionsEn' => ['Python', 'Java', 'PHP', 'C#'],
                    'correct' => 0,
                    'explanation' => "Odoo repose sur Python et PostgreSQL.",
                    'explanationEn' => "Odoo relies on Python and PostgreSQL.",
                ],
                [
                    'q' => "Quelle base de données utilise Odoo ?",
                    'qEn' => "Which database does Odoo use?",
                    'options' => ['PostgreSQL', 'MySQL', 'Oracle', 'SQL Server'],
                    'optionsEn' => ['PostgreSQL', 'MySQL', 'Oracle', 'SQL Server'],
                    'correct' => 0,
                    'explanation' => "Odoo utilise PostgreSQL.",
                    'explanationEn' => "Odoo uses PostgreSQL.",
                ],
                [
                    'q' => "Que permet l'ORM Odoo ?",
                    'qEn' => "What does the Odoo ORM allow?",
                    'options' => ['Manipuler les données via des modèles Python', 'Compiler du Java', 'Créer des feuilles CSS', 'Gérer le réseau'],
                    'optionsEn' => ['Manipulate data through Python models', 'Compile Java', 'Create CSS files', 'Manage the network'],
                    'correct' => 0,
                    'explanation' => "L'ORM relie les modèles Python à la base PostgreSQL.",
                    'explanationEn' => "The ORM links Python models to the PostgreSQL database.",
                ],
                [
                    'q' => "Quel outil permet de personnaliser Odoo sans code ?",
                    'qEn' => "Which tool allows no-code Odoo customization?",
                    'options' => ['Odoo Studio', 'Odoo CRM', 'Odoo Inventory', 'Odoo Website'],
                    'optionsEn' => ['Odoo Studio', 'Odoo CRM', 'Odoo Inventory', 'Odoo Website'],
                    'correct' => 0,
                    'explanation' => "Odoo Studio permet des personnalisations sans code.",
                    'explanationEn' => "Odoo Studio enables no-code customizations.",
                ],
                [
                    'q' => "Quel format décrit les vues Odoo ?",
                    'qEn' => "Which format describes Odoo views?",
                    'options' => ['XML', 'JSON', 'YAML', 'CSV'],
                    'optionsEn' => ['XML', 'JSON', 'YAML', 'CSV'],
                    'correct' => 0,
                    'explanation' => "Les vues Odoo sont définies en XML.",
                    'explanationEn' => "Odoo views are defined in XML.",
                ],
            ],
        ];
    }
}

if (!function_exists('elevate_course_title')) {
    function elevate_course_title(array $course, string $lang): string
    {
        return elevate_loc($course, 'title', $lang);
    }
}

if (!function_exists('elevate_course_summary')) {
    function elevate_course_summary(array $course, string $lang): string
    {
        return elevate_loc($course, 'summary', $lang);
    }
}

if (!function_exists('elevate_course_objectives')) {
    function elevate_course_objectives(array $course, string $lang): array
    {
        if ($lang === 'en' && !empty($course['objectivesEn'])) {
            return $course['objectivesEn'];
        }
        return $course['objectives'] ?? [];
    }
}

if (!function_exists('elevate_course_prerequisites')) {
    function elevate_course_prerequisites(array $course, string $lang): array
    {
        if ($lang === 'en' && !empty($course['prerequisitesEn'])) {
            return $course['prerequisitesEn'];
        }
        return $course['prerequisites'] ?? [];
    }
}

if (!function_exists('elevate_course_image')) {
    function elevate_course_image(array $course): ?string
    {
        $image = $course['image'] ?? null;
        if (is_string($image) && $image !== '' && is_file(__DIR__ . '/..' . $image)) {
            return $image;
        }
        $fallback = (($course['track'] ?? '') === 'odoo')
            ? '/assets/images/hero-certifications.jpg'
            : '/assets/images/hero-catalogue.jpg';
        return is_file(__DIR__ . '/..' . $fallback) ? $fallback : null;
    }
}

if (!function_exists('elevate_track_label')) {
    function elevate_track_label(string $track, string $lang): string
    {
        if ($track === 'odoo') {
            return $lang === 'en' ? 'Odoo Training' : 'Formation Odoo';
        }
        return $lang === 'en' ? 'SAP Training' : 'Formation SAP';
    }
}

if (!function_exists('elevate_exam_for_slug')) {
    function elevate_exam_for_slug(string $slug): ?array
    {
        foreach (elevate_exams() as $exam) {
            if ($exam['slug'] === $slug) {
                return $exam;
            }
        }
        return null;
    }
}

if (!function_exists('elevate_parcours_for_course')) {
    function elevate_parcours_for_course(string $slug): array
    {
        return array_values(array_filter(elevate_parcours(), static function (array $parcours) use ($slug): bool {
            return in_array($slug, $parcours['steps'], true);
        }));
    }
}

if (!function_exists('elevate_certification_for_parcours')) {
    function elevate_certification_for_parcours(string $slug): ?array
    {
        foreach (elevate_certifications() as $certification) {
            if (($certification['prepParcoursSlug'] ?? '') === $slug) {
                return $certification;
            }
        }
        return null;
    }
}

if (!function_exists('elevate_level_label')) {
    function elevate_level_label(string $level, string $lang): string
    {
        $labels = [
            'decouverte' => ['fr' => 'Découverte', 'en' => 'Beginner'],
            'fondamentaux' => ['fr' => 'Base', 'en' => 'Fundamentals'],
            'consultant' => ['fr' => 'Consultant', 'en' => 'Consultant'],
            'expert' => ['fr' => 'Expert', 'en' => 'Expert'],
        ];
        return $labels[$level][$lang] ?? $level;
    }
}

if (!function_exists('elevate_family_label')) {
    function elevate_family_label(string $family, string $lang): string
    {
        $labels = [
            'finance' => ['fr' => 'Finance', 'en' => 'Finance'],
            'logistique' => ['fr' => 'Logistique & Supply', 'en' => 'Logistics & Supply'],
            'production' => ['fr' => 'Production', 'en' => 'Production'],
            'rh' => ['fr' => 'Ressources humaines', 'en' => 'Human Resources'],
            'technique' => ['fr' => 'Technique & Développement', 'en' => 'Technical & Development'],
            'donnees' => ['fr' => 'Data & Analytics', 'en' => 'Data & Analytics'],
            'plateforme' => ['fr' => 'Plateforme & Cloud', 'en' => 'Platform & Cloud'],
            'odoo-fonctionnel' => ['fr' => 'Odoo Fonctionnel', 'en' => 'Odoo Functional'],
            'odoo-technique' => ['fr' => 'Odoo Technique', 'en' => 'Odoo Technical'],
        ];
        return $labels[$family][$lang] ?? $family;
    }
}
