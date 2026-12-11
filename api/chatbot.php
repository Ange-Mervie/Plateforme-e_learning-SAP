<?php
declare(strict_types=1);

require_once __DIR__ . '/../config/app.php';
require_once __DIR__ . '/../includes/data.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

header('Content-Type: application/json; charset=utf-8');

try {
    if (!function_exists('eva_normalize')) {
        function eva_normalize(string $value): string
        {
            $value = strtolower($value);
            $value = strtr($value, [
                'à' => 'a', 'á' => 'a', 'â' => 'a', 'ä' => 'a', 'ã' => 'a', 'å' => 'a',
                'À' => 'a', 'Á' => 'a', 'Â' => 'a', 'Ä' => 'a', 'Ã' => 'a', 'Å' => 'a',
                'ç' => 'c', 'Ç' => 'c',
                'è' => 'e', 'é' => 'e', 'ê' => 'e', 'ë' => 'e',
                'È' => 'e', 'É' => 'e', 'Ê' => 'e', 'Ë' => 'e',
                'ì' => 'i', 'í' => 'i', 'î' => 'i', 'ï' => 'i',
                'Ì' => 'i', 'Í' => 'i', 'Î' => 'i', 'Ï' => 'i',
                'ñ' => 'n', 'Ñ' => 'n',
                'ò' => 'o', 'ó' => 'o', 'ô' => 'o', 'ö' => 'o', 'õ' => 'o',
                'Ò' => 'o', 'Ó' => 'o', 'Ô' => 'o', 'Ö' => 'o', 'Õ' => 'o',
                'ù' => 'u', 'ú' => 'u', 'û' => 'u', 'ü' => 'u',
                'Ù' => 'u', 'Ú' => 'u', 'Û' => 'u', 'Ü' => 'u',
                'ý' => 'y', 'ÿ' => 'y', 'Ý' => 'y', 'Ÿ' => 'y',
                'œ' => 'oe', 'Œ' => 'oe', 'æ' => 'ae', 'Æ' => 'ae',
            ]);
            $value = preg_replace('/[^a-z0-9\s\/-]/', ' ', $value) ?? $value;
            return trim(preg_replace('/\s+/', ' ', $value) ?? $value);
        }
    }

    $requestLang = current_lang();
    if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
        http_response_code(405);
        echo json_encode([
            'reply' => $requestLang === 'en' ? 'Method not allowed.' : 'Méthode non autorisée.',
            'links' => [],
            'suggestions' => [],
        ], JSON_UNESCAPED_UNICODE);
        exit;
    }

    $input = json_decode((string) file_get_contents('php://input'), true);
    if (!is_array($input)) {
        http_response_code(400);
        echo json_encode([
            'reply' => $requestLang === 'en' ? 'Invalid request.' : 'Requête invalide.',
            'links' => [],
            'suggestions' => [],
        ], JSON_UNESCAPED_UNICODE);
        exit;
    }

    $message = trim((string) ($input['message'] ?? ''));
    $lang = (($input['lang'] ?? '') === 'en') ? 'en' : (($input['lang'] ?? '') === 'fr' ? 'fr' : current_lang());
    $isEn = $lang === 'en';

    $messageLength = preg_match_all('/./us', $message, $messageChars) ? count($messageChars[0]) : strlen($message);
    if ($message === '' || $messageLength > 800) {
        http_response_code(422);
        echo json_encode([
            'reply' => $isEn ? 'Please write a shorter question.' : 'Veuillez écrire une question plus courte.',
            'links' => [],
            'suggestions' => [],
        ], JSON_UNESCAPED_UNICODE);
        exit;
    }

    $app = app_config();
    $t = static fn (string $fr, string $en): string => $isEn ? $en : $fr;
    $normalized = eva_normalize($message);
    $lastTopic = (string) ($_SESSION['eva_context']['topic'] ?? '');
    $lastCourseSlug = (string) ($_SESSION['eva_context']['course'] ?? '');
    $lastCourse = $lastCourseSlug !== '' ? elevate_course($lastCourseSlug) : null;

    $links = [];
    $suggestions = [];
    $topic = '';
    $course = null;

    $addCourseLinks = static function (array $course, array &$links) use ($isEn): void {
        $links[] = [
            'label' => $isEn ? 'View the course' : 'Voir la formation',
            'url' => '/formation/' . $course['slug'],
        ];
        if (elevate_exam_for_slug($course['slug'])) {
            $links[] = [
                'label' => $isEn ? 'Take the mock exam' : 'Passer l\'examen blanc',
                'url' => '/evaluation?module=' . urlencode($course['slug']) . '&track=' . urlencode($course['track']),
            ];
        }
        $links[] = [
            'label' => $isEn ? 'Ask a question' : 'Poser une question',
            'url' => '/contact?formation=' . urlencode($course['slug']),
        ];
    };

    $courseReply = static function (array $course) use ($isEn, $t, &$links, &$suggestions, &$topic, &$lastCourseSlug): string {
        $title = elevate_course_title($course, $isEn ? 'en' : 'fr');
        $summary = elevate_course_summary($course, $isEn ? 'en' : 'fr');
        $level = elevate_level_label($course['level'], $isEn ? 'en' : 'fr');
        $trainer = elevate_trainer((string) ($course['trainerSlug'] ?? ''));
        $parts = [];
        $parts[] = $isEn
            ? "{$title} — {$course['durationHours']} h, {$level} level."
            : "{$title} — {$course['durationHours']} h, niveau {$level}.";
        $parts[] = $summary;
        if (!empty($course['labIncluded'])) {
            $parts[] = $isEn ? 'A practical lab is included.' : 'Un lab pratique est inclus.';
        }
        if ($trainer) {
            $parts[] = ($isEn ? 'Trainer: ' : 'Formateur : ') . $trainer['name'] . '.';
        }
        $topic = 'course';
        $lastCourseSlug = $course['slug'];
        $suggestions = $isEn
            ? ['Show the program', 'What are the prerequisites?', 'Take the mock exam', 'See the learning paths']
            : ['Voir le programme', 'Quels sont les prérequis ?', 'Passer l\'examen blanc', 'Voir les parcours'];
        return implode(' ', $parts);
    };

    $matchCourseKeywords = static function (string $text): ?array {
        $map = [
            '/(\bfi\b|finance|compta|comptab|gl\b|grand livre)/' => 'fi-comptabilite-generale',
            '/(\bmm\b|achat|approvision|stock|inventaire)/' => 'mm-achats-stocks',
            '/(\bsd\b|vente|distribution|commande client)/' => 'sd-ventes-distribution',
            '/(\babap\b|developp|programmation|rap\b)/' => 'abap-fondamentaux',
            '/(\bpp\b|production|mrp|fabrication)/' => 'pp-planification-production',
            '/(\bbasis\b|administration systeme|autorisation|transport)/' => 'basis-administration',
            '/(\bbtp\b|business technology platform|integration suite)/' => 'btp-business-technology-platform',
            '/(fiori|ux\b|launchpad)/' => 'fiori-ux',
            '/(analytics|sac\b|reporting|tableau de bord)/' => 'analytics-cloud',
            '/(\bbi\b|business intelligence|data warehouse|donnees)/' => 'bi-business-intelligence',
            '/(\brh\b|successfactors|ressources humaines|hcm)/' => 'hcm-successfactors',
            '/(\bai\b|intelligence artificielle|joule|business ai)/' => 'business-ai-joule',
            '/(s4hana|s\/4hana|hana)/' => 's4hana-fondamentaux',
            '/(odoo.*compta|compta.*odoo)/' => 'odoo-comptabilite',
            '/(odoo.*vente|odoo.*achat)/' => 'odoo-ventes-achats',
            '/(odoo.*stock|odoo.*inventaire)/' => 'odoo-inventaire',
            '/(odoo.*fabrication|odoo.*mrp)/' => 'odoo-fabrication',
            '/(odoo.*technique|odoo.*personnalisation|odoo.*python)/' => 'odoo-technique',
        ];
        foreach ($map as $pattern => $slug) {
            if (preg_match($pattern, $text)) {
                return elevate_course($slug);
            }
        }
        return null;
    };

    if (preg_match('/^(bonjour|salut|bonsoir|hello|hi|hey|good morning|good evening)/', $normalized)) {
        $reply = $isEn
            ? 'Hello! I am EVA, the ELEVATE By IBN virtual assistant. I can help you find an SAP or Odoo course, understand a learning path, prepare a mock exam or contact a trainer. What is your goal?'
            : 'Bonjour ! Je suis EVA, l\'assistante virtuelle d\'ELEVATE By IBN. Je peux vous aider à trouver une formation SAP ou Odoo, comprendre un parcours, préparer un examen blanc ou contacter un formateur. Quel est votre objectif ?';
        $suggestions = $isEn
            ? ['I want to learn SAP', 'I want to learn Odoo', 'Which course fits a beginner?', 'Contact a trainer']
            : ['Je veux apprendre SAP', 'Je veux apprendre Odoo', 'Quelle formation pour débuter ?', 'Contacter un formateur'];
        $topic = 'greeting';
    } elseif (preg_match('/(merci|thanks|thank you)/', $normalized)) {
        $reply = $isEn
            ? 'You are welcome. I can also help you compare courses, find a mock exam or send a training request.'
            : 'Avec plaisir. Je peux aussi vous aider à comparer des formations, trouver un examen blanc ou envoyer une demande de formation.';
        $suggestions = $isEn ? ['Compare SAP and Odoo', 'Show mock exams', 'Contact a trainer'] : ['Comparer SAP et Odoo', 'Voir les examens blancs', 'Contacter un formateur'];
        $topic = 'thanks';
    } elseif (preg_match('/(prix|tarif|cout|coût|combien.*(coute|coûte)|price|cost|fee)/', $normalized)) {
        $reply = $isEn
            ? 'Training prices are not displayed online. The scope, format and terms depend on your goal and are confirmed after a discussion with the team. You can send a request and receive a clear answer.'
            : 'Les tarifs ne sont pas affichés en ligne. Le périmètre, le format et les conditions dépendent de votre objectif et sont confirmés après échange avec l\'équipe. Vous pouvez envoyer une demande pour recevoir une réponse claire.';
        $links[] = ['label' => $isEn ? 'Request information' : 'Demander des informations', 'url' => '/contact'];
        $suggestions = $isEn ? ['Show the catalog', 'Contact a trainer'] : ['Voir le catalogue', 'Contacter un formateur'];
        $topic = 'price';
    } elseif (preg_match('/(contact|telephone|téléphone|email|e-mail|whatsapp|appeler|joindre|adresse)/', $normalized)) {
        $reply = $isEn
            ? 'You can contact the team by email at ' . $app['support_email'] . ' or by phone at ' . $app['support_phone'] . '. The contact form lets you describe your level and goal so the reply is useful.'
            : 'Vous pouvez contacter l\'équipe par email à ' . $app['support_email'] . ' ou par téléphone au ' . $app['support_phone'] . '. Le formulaire de contact permet de décrire votre niveau et votre objectif pour une réponse utile.';
        $links[] = ['label' => $isEn ? 'Open the contact form' : 'Ouvrir le formulaire', 'url' => '/contact'];
        $links[] = ['label' => 'LinkedIn IBN Group', 'url' => $app['ibn_linkedin']];
        $suggestions = $isEn ? ['I want to learn SAP', 'Show the learning paths'] : ['Je veux apprendre SAP', 'Voir les parcours'];
        $topic = 'contact';
    } elseif (preg_match('/(certification|attestation|certificate|diplome|diplôme)/', $normalized)) {
        $reply = $isEn
            ? 'Two different things: official SAP/Odoo certifications are delivered by the vendors and require their exams. The ELEVATE By IBN certificate is issued after a trainer validates your training, practical work and final assessment. It is not an official vendor certification.'
            : 'Deux choses différentes : les certifications officielles SAP/Odoo sont délivrées par les éditeurs et nécessitent leurs examens. L\'attestation ELEVATE By IBN est délivrée après validation par un formateur de la formation, des travaux pratiques et de l\'évaluation finale. Ce n\'est pas une certification officielle d\'éditeur.';
        $links[] = ['label' => $isEn ? 'Certification page' : 'Page certifications', 'url' => '/certifications'];
        $links[] = ['label' => $isEn ? 'Start the process' : 'Démarrer le parcours', 'url' => '/contact'];
        $suggestions = $isEn ? ['Show mock exams', 'Show learning paths'] : ['Voir les examens blancs', 'Voir les parcours'];
        $topic = 'certification';
    } elseif (preg_match('/(examen|evaluation|évaluation|quiz|test|mock exam)/', $normalized)) {
        $reply = $isEn
            ? 'Free mock exams are available without an account. You get an immediate score and explanations. They are practice tools, not official certification exams.'
            : 'Des examens blancs gratuits sont disponibles sans compte. Vous obtenez immédiatement un score et des explications. Ce sont des outils d\'entraînement, pas des examens de certification officiels.';
        $links[] = ['label' => $isEn ? 'Take a mock exam' : 'Passer un examen blanc', 'url' => '/evaluation'];
        $suggestions = $isEn ? ['SAP FI mock exam', 'SAP MM mock exam', 'Odoo accounting mock exam'] : ['Examen blanc SAP FI', 'Examen blanc SAP MM', 'Examen blanc Odoo comptabilité'];
        $topic = 'evaluation';
    } elseif (preg_match('/(formateur|trainer|professeur|enseignant)/', $normalized)) {
        $names = array_map(static fn (array $trainer): string => $trainer['name'], elevate_trainers());
        $reply = $isEn
            ? 'The ELEVATE team includes ' . implode(', ', $names) . '. They cover SAP finance, logistics, ABAP/technical topics and Odoo functional or technical courses. You can request a specific trainer in the contact form.'
            : 'L\'équipe ELEVATE comprend ' . implode(', ', $names) . '. Elle couvre la finance SAP, la logistique, les sujets techniques ABAP et les formations Odoo fonctionnelles ou techniques. Vous pouvez demander un formateur précis dans le formulaire.';
        $links[] = ['label' => $isEn ? 'Meet the trainers' : 'Voir les formateurs', 'url' => '/formateurs'];
        $links[] = ['label' => $isEn ? 'Contact a trainer' : 'Contacter un formateur', 'url' => '/contact'];
        $suggestions = $isEn ? ['Which trainer teaches SAP FI?', 'Show SAP courses'] : ['Qui forme sur SAP FI ?', 'Voir les formations SAP'];
        $topic = 'trainer';
    } elseif (preg_match('/(parcours|learning path|chemin|programme complet|roadmap)/', $normalized)) {
        $pathTitles = array_map(static fn (array $path): string => elevate_loc($path, 'title', $isEn ? 'en' : 'fr'), elevate_parcours());
        $reply = $isEn
            ? 'The main learning paths are: ' . implode('; ', $pathTitles) . '. A path gives you a recommended order. Your trainer can adapt it to your experience and availability.'
            : 'Les principaux parcours sont : ' . implode(' ; ', $pathTitles) . '. Un parcours donne un ordre recommandé. Votre formateur peut l\'adapter à votre expérience et vos disponibilités.';
        $links[] = ['label' => $isEn ? 'View all learning paths' : 'Voir tous les parcours', 'url' => '/parcours'];
        $suggestions = $isEn ? ['SAP finance path', 'SAP ABAP path', 'Odoo functional path'] : ['Parcours finance SAP', 'Parcours ABAP SAP', 'Parcours Odoo fonctionnel'];
        $topic = 'paths';
    } elseif (preg_match('/(debutant|débutant|beginner|commencer|start|de zero|from scratch)/', $normalized)) {
        $recommended = $isEn
            ? ['s4hana-fondamentaux', 'fi-comptabilite-generale', 'odoo-comptabilite']
            : ['s4hana-fondamentaux', 'fi-comptabilite-generale', 'odoo-comptabilite'];
        $reply = $isEn
            ? 'To start, choose one track first: SAP or Odoo. For SAP, a good discovery sequence is S/4HANA fundamentals, then one functional module such as FI, MM or SD. For Odoo, start with Accounting or Sales & Purchase. Tell me whether you prefer finance, logistics, technical work or Odoo.'
            : 'Pour débuter, choisissez d\'abord un axe : SAP ou Odoo. En SAP, une bonne séquence de découverte est les fondamentaux S/4HANA, puis un module fonctionnel comme FI, MM ou SD. En Odoo, commencez par la comptabilité ou les ventes et achats. Dites-moi si vous préférez la finance, la logistique, la technique ou Odoo.';
        foreach ($recommended as $slug) {
            $recommendedCourse = elevate_course($slug);
            if ($recommendedCourse) {
                $links[] = ['label' => elevate_course_title($recommendedCourse, $lang), 'url' => '/formation/' . $slug];
            }
        }
        $suggestions = $isEn ? ['I prefer finance', 'I prefer logistics', 'I prefer technical', 'I prefer Odoo'] : ['Je préfère la finance', 'Je préfère la logistique', 'Je préfère la technique', 'Je préfère Odoo'];
        $topic = 'beginner';
    } elseif (preg_match('/(recommand|conseil|quelle formation|which course|orient|best course|meilleur)/', $normalized)) {
        $reply = $isEn
            ? 'I can recommend a course if you tell me three things: (1) SAP, Odoo or both; (2) your current level; (3) your goal, for example finance, logistics, development, data or project work. You can also use the catalog filters and the learning paths.'
            : 'Je peux recommander une formation si vous précisez trois éléments : (1) SAP, Odoo ou les deux ; (2) votre niveau actuel ; (3) votre objectif, par exemple finance, logistique, développement, data ou gestion de projet. Vous pouvez aussi utiliser les filtres du catalogue et les parcours.';
        $links[] = ['label' => $isEn ? 'Open the catalog' : 'Ouvrir le catalogue', 'url' => '/catalogue'];
        $links[] = ['label' => $isEn ? 'View learning paths' : 'Voir les parcours', 'url' => '/parcours'];
        $suggestions = $isEn ? ['SAP for beginners', 'Odoo for beginners', 'SAP finance', 'SAP technical'] : ['SAP pour débuter', 'Odoo pour débuter', 'Finance SAP', 'Technique SAP'];
        $topic = 'recommendation';
    } elseif (($keywordCourse = $matchCourseKeywords($normalized)) !== null) {
        $course = $keywordCourse;
        $reply = $courseReply($course);
        $addCourseLinks($course, $links);
        $topic = 'course';
    } elseif (preg_match('/(odoo)/', $normalized)) {
        $odooCourses = elevate_courses_by_track('odoo');
        $titles = array_map(static fn (array $item): string => elevate_course_title($item, $isEn ? 'en' : 'fr'), array_slice($odooCourses, 0, 6));
        $reply = $isEn
            ? 'Odoo training covers functional and technical topics: ' . implode('; ', $titles) . '. If you tell me your role (accounting, sales, inventory, manufacturing, development), I can point to a specific course.'
            : 'Les formations Odoo couvrent des sujets fonctionnels et techniques : ' . implode(' ; ', $titles) . '. Si vous précisez votre rôle (comptabilité, ventes, inventaire, fabrication, développement), je peux pointer une formation précise.';
        $links[] = ['label' => $isEn ? 'Odoo catalog' : 'Catalogue Odoo', 'url' => '/odoo/catalogue'];
        $links[] = ['label' => $isEn ? 'Odoo learning paths' : 'Parcours Odoo', 'url' => '/odoo/parcours'];
        $suggestions = $isEn ? ['Odoo accounting', 'Odoo sales and purchase', 'Odoo technical'] : ['Odoo comptabilité', 'Odoo ventes et achats', 'Odoo technique'];
        $topic = 'odoo';
    } elseif (preg_match('/(sap)/', $normalized)) {
        $reply = $isEn
            ? 'SAP training covers functional modules (FI, MM, SD, PP, HCM), technical topics (ABAP, Basis, Fiori, BTP) and data (BI, Analytics Cloud, Business AI). Tell me your target area and level, or open the catalog filters.'
            : 'Les formations SAP couvrent les modules fonctionnels (FI, MM, SD, PP, HCM), les sujets techniques (ABAP, Basis, Fiori, BTP) et la data (BI, Analytics Cloud, Business AI). Indiquez votre domaine cible et votre niveau, ou utilisez les filtres du catalogue.';
        $links[] = ['label' => $isEn ? 'SAP catalog' : 'Catalogue SAP', 'url' => '/sap/catalogue'];
        $links[] = ['label' => $isEn ? 'SAP learning paths' : 'Parcours SAP', 'url' => '/sap/parcours'];
        $suggestions = $isEn ? ['SAP finance', 'SAP logistics', 'SAP ABAP', 'SAP data'] : ['Finance SAP', 'Logistique SAP', 'ABAP SAP', 'Data SAP'];
        $topic = 'sap';
    } else {
        if ($lastCourse && preg_match('/(plus|detail|détail|programme|prerequis|prérequis|duration|duree|durée|hours|heures|info|encore|oui)/', $normalized)) {
            $course = $lastCourse;
            $reply = $courseReply($course);
            if (preg_match('/(prerequis|prérequis|prerequisite)/', $normalized)) {
                $prerequisites = elevate_course_prerequisites($course, $lang);
                $reply .= ' ' . ($isEn ? 'Prerequisites: ' : 'Prérequis : ') . implode('; ', $prerequisites);
            } elseif (preg_match('/(programme|detail|détail|plus|encore)/', $normalized)) {
                $sections = array_map(static fn (array $section): string => elevate_loc($section, 'title', $lang), $course['sections']);
                $reply .= ' ' . ($isEn ? 'Program sections: ' : 'Sections du programme : ') . implode('; ', $sections) . '.';
            }
            $addCourseLinks($course, $links);
            $topic = 'course';
        } else {
            $reply = $isEn
                ? 'I can help with SAP and Odoo courses, learning paths, levels, prerequisites, mock exams, certificates and contact details. Tell me your goal, for example "I want to move into SAP finance" or "show Odoo accounting".'
                : 'Je peux aider sur les formations SAP et Odoo, les parcours, les niveaux, les prérequis, les examens blancs, les attestations et le contact. Indiquez votre objectif, par exemple "je veux me former en finance SAP" ou "voir Odoo comptabilité".';
            $suggestions = $isEn
                ? ['I want to learn SAP', 'I want to learn Odoo', 'Show mock exams', 'Contact a trainer']
                : ['Je veux apprendre SAP', 'Je veux apprendre Odoo', 'Voir les examens blancs', 'Contacter un formateur'];
            $topic = 'fallback';
        }
    }

    if (!$course && $lastCourse && in_array($topic, ['sap', 'odoo'], true) && $lastCourse['track'] !== $topic) {
        $lastCourseSlug = '';
    }

    $_SESSION['eva_context'] = [
        'topic' => $topic !== '' ? $topic : $lastTopic,
        'course' => $course['slug'] ?? ($lastCourseSlug !== '' ? $lastCourseSlug : null),
        'updated' => time(),
    ];

    echo json_encode([
        'reply' => $reply,
        'links' => $links,
        'suggestions' => $suggestions,
        'topic' => $topic,
    ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
} catch (Throwable $e) {
    http_response_code(500);
    error_log('EVA Chatbot Error: ' . $e->getMessage() . ' in ' . $e->getFile() . ':' . $e->getLine());
    echo json_encode([
        'reply' => ($isEn ?? false) ? 'An error occurred. Please try again or use the contact form.' : 'Une erreur est survenue. Veuillez réessayer ou utiliser le formulaire de contact.',
        'links' => [],
        'suggestions' => [],
        'topic' => 'error',
    ], JSON_UNESCAPED_UNICODE);
}
