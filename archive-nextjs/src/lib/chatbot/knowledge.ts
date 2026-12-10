export type Lang = "fr" | "en";

export type KnowledgeCategory =
  | "ELEVATE"
  | "SAP"
  | "Odoo"
  | "Formations"
  | "Formateurs"
  | "Certifications"
  | "Examens blancs"
  | "Actualités"
  | "Support"
  | "IBN Group";

export interface KnowledgeEntry {
  id: string;
  category: KnowledgeCategory;
  keywords: string[];
  fr: string;
  en: string;
  links?: { label: string; url: string }[];
}

const LINKEDIN = "https://www.linkedin.com/in/ibn-group-755332227/";

export const KNOWLEDGE: KnowledgeEntry[] = [
  {
    id: "elevate-presentation",
    category: "ELEVATE",
    keywords: ["elevate", "plateforme", "présentation", "presentation", "c'est quoi", "about"],
    fr: "ELEVATE By IBN est la plateforme de formation professionnelle d'IBN Group, dédiée à l'apprentissage des solutions ERP (SAP et Odoo) et des technologies associées. Elle propose des catalogues de formation, des parcours pédagogiques, des formateurs, des examens blancs et un accompagnement vers les certifications. Je peux vous présenter SAP Training, Odoo Training, le catalogue, les parcours, les certifications ou vous orienter vers un formateur.",
    en: "ELEVATE By IBN is IBN Group's professional training platform, dedicated to learning ERP solutions (SAP and Odoo) and related technologies. It offers training catalogs, learning paths, trainers, mock exams and support toward certifications. I can introduce SAP Training, Odoo Training, the catalog, the paths, certifications, or connect you with a trainer.",
  },
  {
    id: "ibn-group",
    category: "IBN Group",
    keywords: ["ibn group", "entreprise", "company", "société", "societe", "qui êtes", "localisation", "douala"],
    fr: "IBN Group est une entreprise de conseil en technologies et solutions d'entreprise basée à Douala, Cameroun (Bonamoussadi), avec une présence à Yaoundé et un réseau de consultants en Afrique du Sud et en Allemagne. Fondée comme cabinet SAP spécialisé, elle accompagne les organisations africaines dans leur transformation digitale : conseil SAP, implémentation ERP (S/4HANA, SAP Business One), cybersécurité, forensic et formation. Contact : info@ibngroup.cm · +237 690128588 · +237 672746278 · ibngroup.cm.",
    en: "IBN Group is a technology and enterprise solutions consulting company based in Douala, Cameroon (Bonamoussadi), with a presence in Yaoundé and a network of consultants in South Africa and Germany. Founded as a SAP specialist firm, it supports African organizations in their digital transformation: SAP consulting, ERP implementation (S/4HANA, SAP Business One), cybersecurity, forensics and training. Contact: info@ibngroup.cm · +237 690128588 · +237 672746278 · ibngroup.cm.",
    links: [
      { label: "LinkedIn IBN Group", url: LINKEDIN },
      { label: "Site IBN Group", url: "https://ibngroup.cm" },
    ],
  },
  {
    id: "sap-intro",
    category: "SAP",
    keywords: ["sap", "erp", "qu'est-ce", "c'est quoi", "débutant", "debutant", "beginner"],
    fr: "SAP est un éditeur de logiciels ERP (Enterprise Resource Planning) : une suite qui relie les processus d'une entreprise (finance, logistique, ventes, production, RH) dans un système unique. SAP propose de nombreuses spécialisations : SAP FI (comptabilité), CO (contrôle de gestion), MM (achats/stocks), SD (ventes), PP (production), HCM/SuccessFactors (RH), ABAP (développement), BASIS (administration technique), Fiori (interface), S/4HANA (ERP nouvelle génération), BTP (plateforme cloud), Analytics Cloud (données). Pour vous orienter : préférez-vous la comptabilité, la logistique, la vente, la production, le développement, l'administration système ou la donnée ?",
    en: "SAP is an ERP (Enterprise Resource Planning) software vendor: a suite that connects a company's processes (finance, logistics, sales, production, HR) in a single system. SAP offers many specializations: SAP FI (accounting), CO (controlling), MM (purchasing/inventory), SD (sales), PP (production), HCM/SuccessFactors (HR), ABAP (development), BASIS (technical administration), Fiori (UI), S/4HANA (next-gen ERP), BTP (cloud platform), Analytics Cloud (data). To guide you: do you prefer accounting, logistics, sales, production, development, system administration or data?",
  },
  {
    id: "sap-fi-co",
    category: "SAP",
    keywords: ["fi", "co", "comptabilité", "comptabilite", "finance", "contrôle", "controle", "fico"],
    fr: "SAP FI (Financial Accounting) gère la comptabilité générale, les écritures, les clôtures et le reporting légal. SAP CO (Controlling) gère le contrôle de gestion : centres de coûts, imputations, budgets et analyse de rentabilité. FI répond à la conformité légale, CO aide au pilotage interne. Beaucoup d'entreprises utilisent les deux ensemble (FI-CO). Dans le catalogue ELEVATE, la formation « SAP FI — Comptabilité générale » couvre le plan comptable, les écritures et les clôtures.",
    en: "SAP FI (Financial Accounting) handles general ledger, postings, closing and legal reporting. SAP CO (Controlling) handles management controlling: cost centers, allocations, budgets and profitability analysis. FI ensures legal compliance, CO supports internal steering. Many companies use both (FI-CO). In the ELEVATE catalog, the « SAP FI — General Ledger » course covers chart of accounts, postings and closing.",
  },
  {
    id: "sap-mm-sd-pp",
    category: "SAP",
    keywords: ["mm", "sd", "pp", "logistique", "achats", "stocks", "ventes", "production", "materials", "sales"],
    fr: "SAP MM (Materials Management) gère les achats, les demandes d'achat, les commandes, les réceptions et les stocks. SAP SD (Sales and Distribution) gère les commandes clients, la livraison, la facturation et la tarification. SAP PP (Production Planning) planifie la production et les nomenclatures. Ces modules forment la chaîne logistique de l'entreprise. ELEVATE propose « SAP MM — Achats et stocks » et « SAP SD — Ventes et distribution ».",
    en: "SAP MM (Materials Management) handles purchasing, purchase requisitions, orders, goods receipt and inventory. SAP SD (Sales and Distribution) handles sales orders, delivery, billing and pricing. SAP PP (Production Planning) plans production and bills of material. These modules form the company's logistics chain. ELEVATE offers « SAP MM — Purchasing and Inventory » and « SAP SD — Sales and Distribution ».",
  },
  {
    id: "sap-abap",
    category: "SAP",
    keywords: ["abap", "développement", "developpement", "developer", "programmation", "code"],
    fr: "SAP ABAP est le langage de développement historique de SAP. Il sert à créer des programmes, des rapports, des interfaces et des extensions dans les systèmes SAP. On l'utilise avec le dictionnaire de données (DDIC) et de plus en plus avec les approches cloud (ABAP Cloud, RAP). Débouchés : développeur ABAP, consultant technique. ELEVATE propose « SAP ABAP — Fondamentaux » (syntaxe, dictionnaire de données, rapports).",
    en: "SAP ABAP is SAP's historical development language. It is used to build programs, reports, interfaces and extensions within SAP systems, together with the data dictionary (DDIC) and increasingly cloud approaches (ABAP Cloud, RAP). Career paths: ABAP developer, technical consultant. ELEVATE offers « SAP ABAP — Fundamentals » (syntax, data dictionary, reports).",
  },
  {
    id: "sap-basis",
    category: "SAP",
    keywords: ["basis", "administration", "système", "systeme", "system", "installation", "infrastructure"],
    fr: "SAP BASIS est l'administration technique des systèmes SAP : installation, configuration, gestion des utilisateurs et autorisations, transports, sauvegardes, performances et supervision. C'est le socle technique sur lequel reposent les modules fonctionnels. Débouchés : administrateur SAP Basis. La maîtrise dépend de la version (ECC, S/4HANA) et de l'environnement (sur site ou cloud).",
    en: "SAP BASIS is the technical administration of SAP systems: installation, configuration, user and authorization management, transports, backups, performance and monitoring. It is the technical foundation for functional modules. Career path: SAP Basis administrator. Mastery depends on the version (ECC, S/4HANA) and environment (on-premise or cloud).",
  },
  {
    id: "sap-s4hana",
    category: "SAP",
    keywords: ["s/4hana", "s4hana", "ecc", "fiori", "btp", "cloud", "integration suite"],
    fr: "SAP S/4HANA est l'ERP de nouvelle génération de SAP, avec une base de données en mémoire (HANA) et une interface Fiori. Il remplace progressivement SAP ECC. SAP BTP (Business Technology Platform) est la plateforme cloud pour étendre et intégrer les processus (Integration Suite). Il faut distinguer ECC, S/4HANA, les éditions Cloud (Public/Private) et les versions : une transaction ou fonctionnalité peut varier selon la version et la configuration.",
    en: "SAP S/4HANA is SAP's next-generation ERP with an in-memory database (HANA) and the Fiori UI. It progressively replaces SAP ECC. SAP BTP (Business Technology Platform) is the cloud platform to extend and integrate processes (Integration Suite). Distinguish ECC, S/4HANA, cloud editions (Public/Private) and versions: a transaction or feature may vary by version and configuration.",
  },
  {
    id: "sap-data",
    category: "SAP",
    keywords: ["analytics", "sac", "data", "données", "donnees", "reporting", "bi", "business data cloud"],
    fr: "SAP Analytics Cloud (SAC) permet le reporting, la planification et l'analyse des données. SAP Business Data Cloud unifie les données SAP pour l'analytics et l'IA. Ces solutions aident à construire des tableaux de bord et à exploiter les données de l'entreprise. Débouchés : analyste données SAP, consultant analytics.",
    en: "SAP Analytics Cloud (SAC) provides reporting, planning and data analysis. SAP Business Data Cloud unifies SAP data for analytics and AI. These solutions help build dashboards and leverage enterprise data. Career paths: SAP data analyst, analytics consultant.",
  },
  {
    id: "sap-hcm",
    category: "SAP",
    keywords: ["hcm", "successfactors", "rh", "ressources humaines", "hr", "recrutement"],
    fr: "SAP HCM et SAP SuccessFactors couvrent la gestion des ressources humaines : paie, administration du personnel, recrutement, gestion des talents et formation. SuccessFactors est la solution cloud RH de SAP. Débouchés : consultant RH SAP, spécialiste paie.",
    en: "SAP HCM and SAP SuccessFactors cover human resources management: payroll, personnel administration, recruiting, talent and learning management. SuccessFactors is SAP's cloud HR solution. Career paths: SAP HR consultant, payroll specialist.",
  },
  {
    id: "odoo-intro",
    category: "Odoo",
    keywords: ["odoo", "erp", "qu'est-ce", "c'est quoi", "débutant", "debutant"],
    fr: "Odoo est un ERP open source modulaire couvrant de nombreuses applications : CRM, Ventes, Achats, Comptabilité, Facturation, Inventaire, Fabrication (MRP), Point de vente, RH, Recrutement, Projets, Marketing, E-commerce, Site web, Helpdesk, Maintenance, Planning. Il existe en éditions Community et Enterprise, et les fonctionnalités varient selon l'édition et la version. Pour vous orienter : souhaitez-vous la gestion commerciale, la comptabilité, la logistique, la production, le développement technique ou le marketing ?",
    en: "Odoo is a modular open-source ERP covering many apps: CRM, Sales, Purchase, Accounting, Invoicing, Inventory, Manufacturing (MRP), Point of Sale, HR, Recruiting, Projects, Marketing, E-commerce, Website, Helpdesk, Maintenance, Planning. It comes in Community and Enterprise editions, and features vary by edition and version. To guide you: do you want sales management, accounting, logistics, manufacturing, technical development or marketing?",
  },
  {
    id: "odoo-functional",
    category: "Odoo",
    keywords: ["odoo crm", "odoo ventes", "odoo achats", "odoo comptabilité", "odoo comptabilite", "odoo inventaire", "fonctionnel"],
    fr: "Les applications fonctionnelles Odoo couvrent le cycle de gestion complet : devis et commandes (Ventes), commandes fournisseurs et réceptions (Achats), facturation et rapprochement bancaire (Comptabilité), stocks et emplacements (Inventaire), fabrication et nomenclatures (MRP). ELEVATE propose « Odoo — Comptabilité » et « Odoo — Ventes & Achats ».",
    en: "Odoo functional apps cover the full management cycle: quotations and orders (Sales), purchase orders and receipts (Purchase), invoicing and bank reconciliation (Accounting), stock and locations (Inventory), manufacturing and bills of material (MRP). ELEVATE offers « Odoo — Accounting » and « Odoo — Sales & Purchase ».",
  },
  {
    id: "odoo-technical",
    category: "Odoo",
    keywords: ["odoo technique", "odoo python", "odoo orm", "odoo développement", "odoo developpement", "odoo studio", "odoo api"],
    fr: "La partie technique d'Odoo repose sur Python, PostgreSQL, l'ORM Odoo, les vues XML et le framework web. Odoo Studio permet de personnaliser sans code, tandis que le développement de modules Python couvre les besoins avancés. ELEVATE propose « Odoo — Technique & Personnalisation » (architecture, vues, workflows). Les fonctionnalités varient selon Community/Enterprise et la version.",
    en: "Odoo's technical side relies on Python, PostgreSQL, the Odoo ORM, XML views and the web framework. Odoo Studio enables no-code customization, while Python module development covers advanced needs. ELEVATE offers « Odoo — Technical & Customization » (architecture, views, workflows). Features vary by Community/Enterprise and version.",
  },
  {
    id: "formations-catalog",
    category: "Formations",
    keywords: ["formation", "formations", "catalogue", "catalog", "cours", "course", "apprendre", "learn"],
    fr: "Le catalogue ELEVATE propose des formations SAP et Odoo. Côté SAP : SAP FI — Comptabilité générale, SAP MM — Achats et stocks, SAP SD — Ventes et distribution, SAP ABAP — Fondamentaux. Côté Odoo : Odoo — Comptabilité, Odoo — Ventes & Achats, Odoo — Technique & Personnalisation. Chaque formation comporte des objectifs, prérequis, modules et un suivi de progression. Je ne peux pas afficher de prix : les montants ont été retirés de la plateforme. Souhaitez-vous le détail d'une formation précise ?",
    en: "The ELEVATE catalog offers SAP and Odoo training. SAP side: SAP FI — General Ledger, SAP MM — Purchasing and Inventory, SAP SD — Sales and Distribution, SAP ABAP — Fundamentals. Odoo side: Odoo — Accounting, Odoo — Sales & Purchase, Odoo — Technical & Customization. Each course includes objectives, prerequisites, modules and progress tracking. I cannot display prices: amounts have been removed from the platform. Would you like details on a specific course?",
  },
  {
    id: "parcours",
    category: "Formations",
    keywords: ["parcours", "path", "progressif", "progressif", "spécialisation", "specialisation", "choisir"],
    fr: "Les parcours ELEVATE organisent les formations en étapes progressives. Exemples : « Consultant SAP Finance » (FI puis contrôle de gestion), « Consultant SAP Logistique » (MM puis SD), « Développeur SAP ABAP », et les parcours Odoo fonctionnel et technique. Pour un débutant, je recommande de partir d'un module de base (FI, MM ou Odoo Comptabilité) puis de progresser. Quel domaine vous attire le plus ?",
    en: "ELEVATE paths organize training into progressive steps. Examples: « SAP Finance Consultant » (FI then controlling), « SAP Logistics Consultant » (MM then SD), « SAP ABAP Developer », and the Odoo functional and technical paths. For a beginner, I recommend starting with a foundation module (FI, MM or Odoo Accounting) then progressing. Which field attracts you most?",
  },
  {
    id: "formateurs",
    category: "Formateurs",
    keywords: ["formateur", "formateurs", "trainer", "trainers", "contacter", "contact", "équipe", "equipe"],
    fr: "Les formateurs ELEVATE sont des experts SAP et Odoo. Mr. Legima (SAP FI/CO, Odoo Comptabilité, ERP), Mr. Chami (SAP MM/SD, Odoo Ventes & Achats, Logistique) et Mr. Ivo Babila (SAP ABAP, Odoo Technique, Intégration ERP). Pour être mis en relation avec un formateur, vous pouvez remplir le formulaire de demande de formation : l'équipe vous recontactera. Je ne peux pas affecter un formateur à votre place.",
    en: "ELEVATE trainers are SAP and Odoo experts. Mr. Legima (SAP FI/CO, Odoo Accounting, ERP), Mr. Chami (SAP MM/SD, Odoo Sales & Purchase, Logistics) and Mr. Ivo Babila (SAP ABAP, Odoo Technical, ERP Integration). To be connected with a trainer, fill in the training request form: the team will contact you back. I cannot assign a trainer on your behalf.",
    links: [{ label: "Formulaire de contact", url: "/contact" }],
  },
  {
    id: "certifications",
    category: "Certifications",
    keywords: ["certification", "certifications", "certificat", "examen officiel", "official", "coupon"],
    fr: "ELEVATE prépare aux certifications officielles SAP (ex. C_TS4FI S/4HANA Finance, C_S4CFI Logistique, C_ABAPD ABAP) et Odoo (fonctionnel et technique). Une certification officielle est délivrée par SAP ou l'organisme concerné, pas par ELEVATE. ELEVATE délivre ses propres attestations après validation des critères pédagogiques. Les examens blancs ELEVATE sont gratuits et ne constituent pas une certification officielle.",
    en: "ELEVATE prepares for official SAP certifications (e.g. C_TS4FI S/4HANA Finance, C_S4CFI Logistics, C_ABAPD ABAP) and Odoo (functional and technical). An official certification is issued by SAP or the relevant body, not by ELEVATE. ELEVATE issues its own certificates after validation of pedagogical criteria. ELEVATE mock exams are free and do not constitute an official certification.",
  },
  {
    id: "examens-blancs",
    category: "Examens blancs",
    keywords: ["examen blanc", "examens blancs", "mock", "préparer", "preparer", "qcm", "évaluation", "evaluation"],
    fr: "Les examens blancs ELEVATE sont gratuits et accessibles depuis la page Certifications. Ils servent à s'entraîner dans les conditions d'un examen. Ils ne sont pas des certifications officielles. Les évaluations de formation (seuil de réussite 70%) et les attestations ELEVATE sont délivrées après validation du parcours (évaluation finale, projet, soutenance). Je peux vous proposer des questions pédagogiques originales pour réviser.",
    en: "ELEVATE mock exams are free and available from the Certifications page. They help you practice under exam conditions. They are not official certifications. Course assessments (70% pass threshold) and ELEVATE certificates are issued after path validation (final assessment, project, defense). I can suggest original practice questions to revise.",
  },
  {
    id: "attestation",
    category: "Certifications",
    keywords: ["attestation", "attestations", "certificate", "certificat", "délivré", "delivre"],
    fr: "L'attestation ELEVATE By IBN est délivrée après validation de l'évaluation finale, du projet final et de la soutenance. Elle est téléchargeable depuis l'espace apprenant. Elle ne doit pas être confondue avec une certification officielle SAP ou Odoo. Je ne peux pas promettre une attestation sans formation et validation des critères requis.",
    en: "The ELEVATE By IBN certificate is issued after validation of the final assessment, final project and defense. It is downloadable from the learner space. It must not be confused with an official SAP or Odoo certification. I cannot promise a certificate without training and validation of the required criteria.",
  },
  {
    id: "demande-formation",
    category: "Formations",
    keywords: ["demande", "inscription", "register", "formulaire", "soumettre", "submit", "candidature"],
    fr: "Pour demander une formation, remplissez le formulaire de demande : il conserve vos informations réelles et génère un numéro de demande. Après soumission, l'équipe ELEVATE vous contacte. Je ne peux confirmer un enregistrement que s'il a réellement réussi, et je ne peux pas inventer de délai de réponse ni prétendre qu'un formateur est déjà affecté.",
    en: "To request training, fill in the request form: it stores your real information and generates a request number. After submission, the ELEVATE team contacts you. I can only confirm a submission if it actually succeeded, and I cannot invent response times or claim a trainer is already assigned.",
    links: [{ label: "Formulaire de contact", url: "/contact" }],
  },
  {
    id: "entreprise",
    category: "Formations",
    keywords: ["entreprise", "company", "équipe", "equipe", "team", "collaborateurs", "former", "formation entreprise"],
    fr: "Pour former une équipe à SAP ou Odoo, IBN Group propose un accompagnement sur mesure : conseil, implémentation, formation et support. Pour identifier les modules utiles à votre activité, vos besoins en reporting ou l'automatisation de vos processus, le mieux est de contacter l'équipe IBN Group (info@ibngroup.cm · +237 690128588) ou de remplir le formulaire de contact. Je ne peux pas inventer de prestations commerciales.",
    en: "To train a team on SAP or Odoo, IBN Group offers tailored support: consulting, implementation, training and support. To identify the modules useful to your business, your reporting needs or process automation, the best is to contact the IBN Group team (info@ibngroup.cm · +237 690128588) or fill in the contact form. I cannot invent commercial offerings.",
    links: [{ label: "Formulaire de contact", url: "/contact" }],
  },
  {
    id: "prix",
    category: "Support",
    keywords: ["prix", "price", "tarif", "coût", "cout", "coûte", "combien", "promo", "réduction", "reduction"],
    fr: "Je ne peux pas communiquer de prix : les montants ont été retirés de la plateforme et je ne dois jamais inventer de tarif, de réduction ou de promotion. Pour toute question tarifaire, contactez l'équipe IBN Group (info@ibngroup.cm · +237 690128588) ou utilisez le formulaire de contact.",
    en: "I cannot provide prices: amounts have been removed from the platform and I must never invent a price, discount or promotion. For any pricing question, contact the IBN Group team (info@ibngroup.cm · +237 690128588) or use the contact form.",
    links: [{ label: "Formulaire de contact", url: "/contact" }],
  },
  {
    id: "support",
    category: "Support",
    keywords: ["support", "problème", "probleme", "aide", "help", "connexion", "login", "bug", "erreur"],
    fr: "Pour toute difficulté technique (connexion, accès aux contenus, SAP GUI Labs), utilisez la messagerie pour contacter un formateur ou le support technique. Vous pouvez aussi écrire à info@ibngroup.cm.",
    en: "For any technical issue (login, content access, SAP GUI Labs), use the messaging system to contact a trainer or technical support. You can also write to info@ibngroup.cm.",
  },
  {
    id: "actualites",
    category: "Actualités",
    keywords: ["actualité", "actualite", "actualités", "nouveauté", "nouveaute", "news", "dernières", "dernieres", "2026", "joule", "business ai"],
    fr: "Pour les actualités SAP et Odoo, je m'appuie sur des sources officielles datées (news.sap.com, sap.com, learning.sap.com, odoo.com/blog, odoo.com/page/release-notes) et je ne présente jamais une fonctionnalité annoncée comme déjà disponible. Références à vérifier : SAP Business AI et Joule (assistants et agents spécialisés, 2026) ; Odoo 20 (notes de version, septembre 2026) et Odoo 19 (septembre 2025). Ces informations ne s'appliquent pas à toutes les éditions ou environnements. Si aucune source actualisée n'est disponible, je réponds à partir de ma base de connaissances et je le précise.",
    en: "For SAP and Odoo news, I rely on dated official sources (news.sap.com, sap.com, learning.sap.com, odoo.com/blog, odoo.com/page/release-notes) and never present an announced feature as already available. References to verify: SAP Business AI and Joule (specialized assistants and agents, 2026); Odoo 20 (release notes, September 2026) and Odoo 19 (September 2025). This does not apply to all editions or environments. If no up-to-date source is available, I answer from my knowledge base and state it.",
    links: [
      { label: "SAP News", url: "https://news.sap.com/" },
      { label: "Odoo Blog", url: "https://www.odoo.com/blog" },
      { label: "Odoo Release Notes", url: "https://www.odoo.com/page/release-notes" },
    ],
  },
  {
    id: "formateur-espace",
    category: "Formateurs",
    keywords: ["mes demandes", "formateur connecté", "trainer area", "statut", "évaluation", "evaluation", "qcm"],
    fr: "En tant que formateur connecté, vous retrouvez vos demandes affectées et les statuts des candidats dans votre espace. Je peux vous aider à préparer un programme de formation, construire des exercices, préparer des QCM originaux, expliquer des notions SAP/Odoo et structurer une séance. Je ne révèle jamais les informations confidentielles d'un candidat à un formateur non autorisé.",
    en: "As a connected trainer, you find your assigned requests and candidate statuses in your space. I can help you prepare a training program, build exercises, prepare original quizzes, explain SAP/Odoo concepts and structure a session. I never disclose a candidate's confidential information to an unauthorized trainer.",
  },
  {
    id: "confidentialite",
    category: "Support",
    keywords: ["données privées", "donnees privees", "confidentiel", "private", "mot de passe", "password", "secret"],
    fr: "Je ne peux pas divulguer de données personnelles ou confidentielles (candidats, comptes, conversations privées, informations administratives internes). Pour toute question légitime sur votre compte, utilisez votre espace sécurisé ou contactez le support à info@ibngroup.cm.",
    en: "I cannot disclose personal or confidential data (candidates, accounts, private conversations, internal administrative information). For any legitimate question about your account, use your secure space or contact support at info@ibngroup.cm.",
  },
];

const normalize = (s: string) =>
  s
    .toLowerCase()
    .normalize("NFD")
    .replace(/[\u0300-\u036f]/g, "");

export interface RetrievalResult {
  entry: KnowledgeEntry;
  score: number;
}

export function retrieveKnowledge(query: string, lang: Lang, limit = 3): RetrievalResult[] {
  const q = normalize(query);
  const tokens = q.split(/[^a-z0-9]+/).filter((t) => t.length > 2);

  const scored = KNOWLEDGE.map((entry) => {
    let score = 0;
    for (const kw of entry.keywords) {
      const k = normalize(kw);
      if (q.includes(k)) score += 2 + k.length;
      else if (tokens.some((t) => k.includes(t) || t.includes(k))) score += 1;
    }
    return { entry, score };
  })
    .filter((r) => r.score > 0)
    .sort((a, b) => b.score - a.score);

  if (scored.length === 0) return [];
  return scored.slice(0, limit);
}

export function entryText(entry: KnowledgeEntry, lang: Lang): string {
  return lang === "en" ? entry.en : entry.fr;
}

const DEFAULT_SUGGESTIONS: Record<Lang, string[]> = {
  fr: [
    "Je veux apprendre SAP.",
    "Je veux apprendre Odoo.",
    "Quelle formation me conseillez-vous ?",
    "Je souhaite contacter un formateur.",
  ],
  en: [
    "I want to learn SAP.",
    "I want to learn Odoo.",
    "Which training do you recommend?",
    "I'd like to contact a trainer.",
  ],
};

const SUGGESTIONS: Record<string, Record<Lang, string[]>> = {
  "elevate-presentation": {
    fr: ["Je veux apprendre SAP.", "Je veux apprendre Odoo.", "Quelles sont les dernières actualités SAP ?"],
    en: ["I want to learn SAP.", "I want to learn Odoo.", "What are the latest SAP news?"],
  },
  "sap-intro": {
    fr: ["Je veux découvrir SAP FI.", "Je veux découvrir SAP MM.", "Je souhaite devenir développeur ABAP.", "Je veux apprendre SAP BASIS."],
    en: ["I want to discover SAP FI.", "I want to discover SAP MM.", "I want to become an ABAP developer.", "I want to learn SAP BASIS."],
  },
  "sap-fi-co": {
    fr: ["Je veux découvrir SAP MM.", "Quelle formation me conseillez-vous ?", "Je souhaite contacter un formateur."],
    en: ["I want to discover SAP MM.", "Which training do you recommend?", "I'd like to contact a trainer."],
  },
  "sap-mm-sd-pp": {
    fr: ["Je veux découvrir SAP SD.", "Je veux découvrir SAP FI.", "Quelle formation me conseillez-vous ?"],
    en: ["I want to discover SAP SD.", "I want to discover SAP FI.", "Which training do you recommend?"],
  },
  "sap-abap": {
    fr: ["Je veux préparer un examen blanc.", "Je souhaite contacter un formateur.", "Quelles sont les dernières actualités SAP ?"],
    en: ["I want to prepare a mock exam.", "I'd like to contact a trainer.", "What are the latest SAP news?"],
  },
  "sap-basis": {
    fr: ["Je veux découvrir SAP ABAP.", "Je souhaite contacter un formateur.", "Quelles sont les dernières actualités SAP ?"],
    en: ["I want to discover SAP ABAP.", "I'd like to contact a trainer.", "What are the latest SAP news?"],
  },
  "sap-s4hana": {
    fr: ["Je veux découvrir SAP Fiori.", "Je veux préparer un examen blanc.", "Quelles sont les dernières actualités SAP ?"],
    en: ["I want to discover SAP Fiori.", "I want to prepare a mock exam.", "What are the latest SAP news?"],
  },
  "sap-data": {
    fr: ["Je veux découvrir SAP Analytics Cloud.", "Je souhaite contacter un formateur.", "Je représente une entreprise et je souhaite former mon équipe."],
    en: ["I want to discover SAP Analytics Cloud.", "I'd like to contact a trainer.", "I represent a company and want to train my team."],
  },
  "odoo-intro": {
    fr: ["Je veux découvrir Odoo Comptabilité.", "Je veux découvrir Odoo Ventes & Achats.", "Je veux apprendre Odoo Technique.", "Quelles sont les nouveautés Odoo ?"],
    en: ["I want to discover Odoo Accounting.", "I want to discover Odoo Sales & Purchase.", "I want to learn Odoo Technical.", "What are the latest Odoo news?"],
  },
  "odoo-functional": {
    fr: ["Je veux découvrir Odoo Technique.", "Quelle formation me conseillez-vous ?", "Je souhaite contacter un formateur."],
    en: ["I want to discover Odoo Technical.", "Which training do you recommend?", "I'd like to contact a trainer."],
  },
  "odoo-technical": {
    fr: ["Je veux découvrir Odoo Comptabilité.", "Je veux préparer un examen blanc.", "Quelles sont les nouveautés Odoo ?"],
    en: ["I want to discover Odoo Accounting.", "I want to prepare a mock exam.", "What are the latest Odoo news?"],
  },
  "formations-catalog": {
    fr: ["Je veux découvrir SAP FI.", "Je veux découvrir Odoo Comptabilité.", "Quelle formation me conseillez-vous ?"],
    en: ["I want to discover SAP FI.", "I want to discover Odoo Accounting.", "Which training do you recommend?"],
  },
  parcours: {
    fr: ["Je veux apprendre SAP.", "Je veux apprendre Odoo.", "Je souhaite contacter un formateur."],
    en: ["I want to learn SAP.", "I want to learn Odoo.", "I'd like to contact a trainer."],
  },
  formateurs: {
    fr: ["Je veux préparer un examen blanc.", "Quelle formation me conseillez-vous ?", "Je représente une entreprise et je souhaite former mon équipe."],
    en: ["I want to prepare a mock exam.", "Which training do you recommend?", "I represent a company and want to train my team."],
  },
  certifications: {
    fr: ["Je veux préparer un examen blanc.", "Quelle formation me conseillez-vous ?", "Je souhaite contacter un formateur."],
    en: ["I want to prepare a mock exam.", "Which training do you recommend?", "I'd like to contact a trainer."],
  },
  "examens-blancs": {
    fr: ["Je veux découvrir SAP FI.", "Je veux découvrir Odoo Comptabilité.", "Je souhaite contacter un formateur."],
    en: ["I want to discover SAP FI.", "I want to discover Odoo Accounting.", "I'd like to contact a trainer."],
  },
  "demande-formation": {
    fr: ["Je souhaite contacter un formateur.", "Quelle formation me conseillez-vous ?", "Je représente une entreprise et je souhaite former mon équipe."],
    en: ["I'd like to contact a trainer.", "Which training do you recommend?", "I represent a company and want to train my team."],
  },
  entreprise: {
    fr: ["Je veux former mon équipe à SAP.", "Je veux former mon équipe à Odoo.", "Je souhaite contacter un formateur."],
    en: ["I want to train my team on SAP.", "I want to train my team on Odoo.", "I'd like to contact a trainer."],
  },
  actualites: {
    fr: ["Quelles sont les nouveautés Odoo ?", "Je veux découvrir SAP Business AI.", "Je souhaite contacter un formateur."],
    en: ["What are the latest Odoo news?", "I want to discover SAP Business AI.", "I'd like to contact a trainer."],
  },
  support: {
    fr: ["Je souhaite contacter un formateur.", "Je veux préparer un examen blanc.", "Quelle formation me conseillez-vous ?"],
    en: ["I'd like to contact a trainer.", "I want to prepare a mock exam.", "Which training do you recommend?"],
  },
  prix: {
    fr: ["Je souhaite contacter un formateur.", "Quelle formation me conseillez-vous ?", "Je représente une entreprise et je souhaite former mon équipe."],
    en: ["I'd like to contact a trainer.", "Which training do you recommend?", "I represent a company and want to train my team."],
  },
};

export function getSuggestions(entryId: string | undefined, lang: Lang): string[] {
  if (entryId && SUGGESTIONS[entryId]) return SUGGESTIONS[entryId][lang];
  return DEFAULT_SUGGESTIONS[lang];
}