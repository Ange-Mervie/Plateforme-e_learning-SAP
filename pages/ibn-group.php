<?php
require_once __DIR__ . '/../config/app.php';
require_once __DIR__ . '/../includes/data.php';

$lang = current_lang();
$isEn = $lang === 'en';
$pageTitle = 'IBN Group';
$pageDescription = $isEn
    ? 'IBN Group: SAP consulting, ERP implementation, training and technology services from Douala, Cameroon.'
    : 'IBN Group : conseil SAP, implémentation ERP, formation et services technologiques depuis Douala, Cameroun.';

require_once __DIR__ . '/../includes/header.php';

$services = [
    [
        'title' => $isEn ? 'SAP consulting and implementation' : 'Conseil et implémentation SAP',
        'text' => $isEn
            ? 'Functional and technical support for SAP projects, including S/4HANA, FI, MM, SD, ABAP and HCM.'
            : 'Accompagnement fonctionnel et technique des projets SAP, notamment S/4HANA, FI, MM, SD, ABAP et HCM.',
    ],
    [
        'title' => $isEn ? 'Digital transformation' : 'Transformation digitale',
        'text' => $isEn
            ? 'Support for organizations that need to structure, modernize or integrate their business processes.'
            : 'Accompagnement des organisations qui doivent structurer, moderniser ou intégrer leurs processus métier.',
    ],
    [
        'title' => $isEn ? 'Professional training' : 'Formation professionnelle',
        'text' => $isEn
            ? 'SAP and Odoo training built around practical cases, labs and trainer feedback.'
            : 'Formations SAP et Odoo construites autour de cas pratiques, de labs et du retour d’un formateur.',
    ],
    [
        'title' => $isEn ? 'Technology and risk services' : 'Services technologiques et risques',
        'text' => $isEn
            ? 'Technology services, cybersecurity awareness, forensic and risk advisory capabilities.'
            : 'Services technologiques, sensibilisation à la cybersécurité, forensique et conseil en gestion des risques.',
    ],
];
?>
<section class="page-hero page-hero-ibn">
    <div class="container">
        <nav class="breadcrumb-light" aria-label="Breadcrumb">
            <a href="/"><?php echo h($nav['home']); ?></a>
            <span>/</span>
            <span>IBN Group</span>
        </nav>
        <span class="eyebrow eyebrow-light"><?php echo $isEn ? 'Parent company' : 'Entreprise mère'; ?></span>
        <h1><?php echo $isEn ? 'A technology partner for SAP projects.' : 'Un partenaire technologique pour vos projets SAP.'; ?></h1>
        <p><?php echo $isEn
            ? 'IBN Group is a technology and enterprise solutions consulting company based in Douala, Cameroon, with an operational presence in Yaoundé and a consultant network in South Africa and Germany.'
            : 'IBN Group est une entreprise de conseil en technologies et solutions d’entreprise basée à Douala, au Cameroun, avec une présence opérationnelle à Yaoundé et un réseau de consultants en Afrique du Sud et en Allemagne.'; ?></p>
        <div class="d-flex flex-wrap gap-2">
            <a href="https://www.linkedin.com/in/ibn-group-755332227/" class="btn btn-light" target="_blank" rel="noopener">LinkedIn IBN Group</a>
            <a href="https://ibngroup.cm" class="btn btn-outline-light" target="_blank" rel="noopener">ibngroup.cm</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="row g-5 align-items-start">
            <div class="col-lg-7">
                <span class="eyebrow"><?php echo $isEn ? 'The company' : 'L’entreprise'; ?></span>
                <h2><?php echo $isEn ? 'SAP expertise, training and implementation.' : 'Expertise SAP, formation et implémentation.'; ?></h2>
                <p><?php echo $isEn
                    ? 'Founded as an SAP specialist firm, IBN Group supports African organizations in their digital transformation, from strategy to implementation. Its activities cover technology consulting, SAP ERP projects, professional training, cybersecurity and risk-related services.'
                    : 'Fondée comme cabinet SAP spécialisé, IBN Group accompagne les organisations africaines dans leur transformation digitale, de la stratégie à l’implémentation. Ses activités couvrent le conseil technologique, les projets ERP SAP, la formation professionnelle, la cybersécurité et les services liés aux risques.'; ?></p>
                <p><?php echo $isEn
                    ? 'ELEVATE By IBN is the training platform of the group. It focuses on practical SAP and Odoo skills, structured learning paths and trainer-validated certificates.'
                    : 'ELEVATE By IBN est la plateforme de formation du groupe. Elle met l’accent sur des compétences SAP et Odoo pratiques, des parcours structurés et des attestations validées par un formateur.'; ?></p>
            </div>
            <div class="col-lg-5">
                <div class="info-card">
                    <h3><?php echo $isEn ? 'Key information' : 'Informations clés'; ?></h3>
                    <dl>
                        <div><dt><?php echo $isEn ? 'Headquarters' : 'Siège'; ?></dt><dd>Bonamoussadi, Douala, Cameroun</dd></div>
                        <div><dt><?php echo $isEn ? 'Operational presence' : 'Présence opérationnelle'; ?></dt><dd>Douala, Yaoundé</dd></div>
                        <div><dt><?php echo $isEn ? 'Consultant network' : 'Réseau de consultants'; ?></dt><dd><?php echo $isEn ? 'Africa and Germany' : 'Afrique et Allemagne'; ?></dd></div>
                        <div><dt><?php echo $isEn ? 'SAP scope' : 'Périmètre SAP'; ?></dt><dd>S/4HANA, FI, MM, SD, ABAP, HCM</dd></div>
                    </dl>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="section section-surface">
    <div class="container">
        <div class="section-heading">
            <span class="eyebrow"><?php echo $isEn ? 'Activities' : 'Activités'; ?></span>
            <h2><?php echo $isEn ? 'Where IBN Group can help' : 'Ce que IBN Group peut apporter'; ?></h2>
        </div>
        <div class="row g-4">
            <?php foreach ($services as $service): ?>
            <div class="col-md-6">
                <article class="service-card">
                    <h3><?php echo h($service['title']); ?></h3>
                    <p><?php echo h($service['text']); ?></p>
                </article>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="row g-4 align-items-center">
            <div class="col-lg-8">
                <span class="eyebrow"><?php echo $isEn ? 'Partnership' : 'Partenariat'; ?></span>
                <h2><?php echo $isEn ? 'Work with IBN Group' : 'Travailler avec IBN Group'; ?></h2>
                <p><?php echo $isEn
                    ? 'For consulting, SAP implementation, enterprise training or partnership requests, contact the IBN Group team directly.'
                    : 'Pour une demande de conseil, d’implémentation SAP, de formation en entreprise ou de partenariat, contactez directement l’équipe IBN Group.'; ?></p>
                <div class="d-flex flex-wrap gap-2">
                    <a href="mailto:<?php echo h($app['support_email']); ?>" class="btn btn-elevate"><?php echo h($app['support_email']); ?></a>
                    <a href="tel:<?php echo h(preg_replace('/\s+/', '', $app['support_phone'])); ?>" class="btn btn-elevate-outline"><?php echo h($app['support_phone']); ?></a>
                </div>
            </div>
            <div class="col-lg-4">
                <a href="/catalogue?track=sap" class="btn btn-elevate-outline w-100 mb-2"><?php echo $isEn ? 'Explore the SAP catalog' : 'Découvrir le catalogue SAP'; ?></a>
                <a href="/contact" class="btn btn-elevate w-100"><?php echo $isEn ? 'Contact ELEVATE' : 'Contacter ELEVATE'; ?></a>
            </div>
        </div>
        <div class="notice-card mt-5">
            <strong><?php echo $isEn ? 'Verified information:' : 'Informations vérifiées :'; ?></strong>
            <?php echo h($L['ibnGroup']['noteContenuOfficiel']); ?>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
