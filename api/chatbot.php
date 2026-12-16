<?php
declare(strict_types=1);

require_once __DIR__ . '/../config/app.php';
require_once __DIR__ . '/../config/llm.php';
require_once __DIR__ . '/../includes/data.php';
require_once __DIR__ . '/../includes/llm-provider.php';
require_once __DIR__ . '/../includes/llm-factory.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

header('Content-Type: application/json; charset=utf-8');

try {
    $app = app_config();
    $llmConfig = llm_config();
    $lang = (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST' && isset($_SERVER['CONTENT_TYPE']) && str_contains($_SERVER['CONTENT_TYPE'], 'application/json'))
        ? ((($_input = json_decode((string) file_get_contents('php://input'), true)) && isset($_input['lang']) && in_array($_input['lang'], ['fr', 'en'], true)) ? $_input['lang'] : current_lang())
        : current_lang();
    $isEn = $lang === 'en';

    if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
        http_response_code(405);
        echo json_encode([
            'reply' => $isEn ? 'Method not allowed.' : 'Méthode non autorisée.',
            'links' => [],
            'suggestions' => [],
            'error' => 'method_not_allowed',
        ], JSON_UNESCAPED_UNICODE);
        exit;
    }

    $input = json_decode((string) file_get_contents('php://input'), true);
    if (!is_array($input)) {
        http_response_code(400);
        echo json_encode([
            'reply' => $isEn ? 'Invalid request.' : 'Requête invalide.',
            'links' => [],
            'suggestions' => [],
            'error' => 'invalid_request',
        ], JSON_UNESCAPED_UNICODE);
        exit;
    }

    $message = trim((string) ($input['message'] ?? ''));
    $lang = in_array($input['lang'] ?? '', ['fr', 'en'], true) ? $input['lang'] : $lang;
    $isEn = $lang === 'en';

    $messageLength = preg_match_all('/./us', $message, $messageChars) ? count($messageChars[0]) : strlen($message);
    if ($message === '' || $messageLength > 800) {
        http_response_code(422);
        echo json_encode([
            'reply' => $isEn ? 'Please write a shorter question.' : 'Veuillez écrire une question plus courte.',
            'links' => [],
            'suggestions' => [],
            'error' => 'invalid_message',
        ], JSON_UNESCAPED_UNICODE);
        exit;
    }

    // Initialize conversation history in session
    if (!isset($_SESSION['eva_messages'])) {
        $_SESSION['eva_messages'] = [];
    }
    if (!isset($_SESSION['eva_conversation_id'])) {
        $_SESSION['eva_conversation_id'] = bin2hex(random_bytes(8));
    }

    $t = static fn (string $fr, string $en): string => $isEn ? $en : $fr;
    $normalized = strtolower($message);

    // Build conversation context for LLM
    $systemPrompt = build_system_prompt($lang);

    $llmMessages = [
        ['role' => 'system', 'content' => $systemPrompt],
    ];

    // Add recent conversation history (last N messages)
    $recentHistory = array_slice($_SESSION['eva_messages'], -$llmConfig['context']['max_messages']);
    foreach ($recentHistory as $histMsg) {
        $llmMessages[] = [
            'role' => $histMsg['role'],
            'content' => $histMsg['content'],
        ];
    }

    // Add current user message
    $llmMessages[] = [
        'role' => 'user',
        'content' => $message,
    ];

    // Create LLM provider and get response
    $provider = create_llm_provider();
    $providerName = $provider->getName();

    $result = $provider->chat($llmMessages, [
        'max_tokens' => $llmConfig[$providerName === 'OpenAI' ? 'openai' : ($providerName === 'Anthropic' ? 'anthropic' : 'local')]['max_tokens'] ?? 1000,
        'temperature' => $llmConfig[$providerName === 'OpenAI' ? 'openai' : ($providerName === 'Anthropic' ? 'anthropic' : 'local')]['temperature'] ?? 0.7,
    ]);

    if (!$result['success']) {
        // Fallback response when LLM is not available
        $fallbackReply = build_fallback_reply($normalized, $isEn, $app);
        $fallbackLinks = build_fallback_links($normalized, $isEn);
        $fallbackSuggestions = build_fallback_suggestions($isEn);

        // Still save to conversation history
        $_SESSION['eva_messages'][] = ['role' => 'user', 'content' => $message, 'ts' => time()];
        $_SESSION['eva_messages'][] = ['role' => 'assistant', 'content' => $fallbackReply, 'ts' => time(), 'fallback' => true];

        http_response_code(200);
        echo json_encode([
            'reply' => $fallbackReply,
            'links' => $fallbackLinks,
            'suggestions' => $fallbackSuggestions,
            'provider' => $providerName . ' (unavailable)',
            'error' => $result['error'],
            'fallback' => true,
        ], JSON_UNESCAPED_UNICODE);
        exit;
    }

    $assistantReply = $result['content'];

    // Save to conversation history
    $_SESSION['eva_messages'][] = ['role' => 'user', 'content' => $message, 'ts' => time()];
    $_SESSION['eva_messages'][] = ['role' => 'assistant', 'content' => $assistantReply, 'ts' => time(), 'provider' => $providerName, 'model' => $result['model'] ?? '', 'tokensUsed' => $result['tokensUsed'] ?? 0];

    // Build intelligent links and suggestions based on the conversation
    $links = build_intelligent_links($message, $normalized, $isEn, $assistantReply);
    $suggestions = build_intelligent_suggestions($message, $normalized, $isEn);

    echo json_encode([
        'reply' => $assistantReply,
        'links' => $links,
        'suggestions' => $suggestions,
        'provider' => $providerName,
        'model' => $result['model'] ?? '',
        'tokensUsed' => $result['tokensUsed'] ?? 0,
        'responseTimeMs' => $result['responseTimeMs'] ?? 0,
        'fallback' => false,
    ], JSON_UNESCAPED_UNICODE);

} catch (Throwable $e) {
    http_response_code(500);
    error_log('EVA Chatbot Error: ' . $e->getMessage() . ' in ' . $e->getFile() . ':' . $e->getLine());
    $isEn = current_lang() === 'en';
    echo json_encode([
        'reply' => $isEn ? 'An error occurred. Please try again or use the contact form.' : 'Une erreur est survenue. Veuillez réessayer ou utiliser le formulaire de contact.',
        'links' => [],
        'suggestions' => [],
        'error' => 'server_error',
    ], JSON_UNESCAPED_UNICODE);
}

/**
 * Build fallback reply when LLM is not available.
 */
function build_fallback_reply(string $normalized, bool $isEn, array $app): string
{
    $t = static fn (string $fr, string $en): string => $isEn ? $en : $fr;

    if (preg_match('/^(bonjour|salut|bonsoir|hello|hi|hey|good morning|good evening)/', $normalized)) {
        return $t(
            'Bonjour ! Je suis EVA, l\'assistante virtuelle d\'ELEVATE By IBN. Je peux vous aider sur les formations SAP et Odoo, les parcours, les examens blancs et le contact avec les formateurs. Quel est votre objectif ?',
            'Hello! I am EVA, the virtual assistant of ELEVATE By IBN. I can help you with SAP and Odoo training, learning paths, mock exams, and contacting trainers. What is your goal?'
        );
    }
    if (preg_match('/(merci|thanks|thank you)/', $normalized)) {
        return $t(
            'Avec plaisir ! Je peux aussi vous aider à comparer des formations ou trouver un examen blanc.',
            'You\'re welcome! I can also help you compare courses or find a mock exam.'
        );
    }
    if (preg_match('/(prix|tarif|coût|cost|price|combien)/', $normalized)) {
        return $t(
            'Les tarifs ne sont pas affichés en ligne. Le périmètre et les conditions dépendent de votre objectif et sont confirmés après échange avec l\'équipe. Vous pouvez envoyer une demande via le formulaire de contact.',
            'Training prices are not displayed online. The scope and terms depend on your goal and are confirmed after discussion with the team. You can send a request via the contact form.'
        ) . ' ' . $t('Contact : ', 'Contact: ') . $app['support_email'] . ' / ' . $app['support_phone'];
    }
    if (preg_match('/(contact|email|téléphone|phone|whatsapp|adresse)/', $normalized)) {
        return $t(
            'Vous pouvez contacter l\'équipe par email à ' . $app['support_email'] . ' ou par téléphone au ' . $app['support_phone'] . '.',
            'You can contact the team by email at ' . $app['support_email'] . ' or by phone at ' . $app['support_phone'] . '.'
        );
    }
    if (preg_match('/(sap)/', $normalized)) {
        return $t(
            'Les formations SAP couvrent FI (finance), MM (achats/stocks), SD (ventes), ABAP (développement), BI, Analytics Cloud, BTP, HCM et S/4HANA. Quel module vous intéresse ?',
            'SAP training covers FI (finance), MM (purchasing/inventory), SD (sales), ABAP (development), BI, Analytics Cloud, BTP, HCM and S/4HANA. Which module interests you?'
        );
    }
    if (preg_match('/(odoo)/', $normalized)) {
        return $t(
            'Les formations Odoo couvrent la comptabilité, les ventes, le CRM, les achats, les stocks, la gestion de projet et le développement technique. Quelle application vous intéresse ?',
            'Odoo training covers accounting, sales, CRM, purchasing, inventory, project management and technical development. Which application interests you?'
        );
    }
    if (preg_match('/(formateur|trainer)/', $normalized)) {
        return $t(
            'Nos formateurs sont Mr. Legima (SAP FI/CO, Odoo Comptabilité), Mr. Chami (SAP MM/SD, Odoo Ventes/Achats) et Mr. Ivo Babila (SAP ABAP, Odoo Technique).',
            'Our trainers are Mr. Legima (SAP FI/CO, Odoo Accounting), Mr. Chami (SAP MM/SD, Odoo Sales/Purchase) and Mr. Ivo Babila (SAP ABAP, Odoo Technical).'
        );
    }
    if (preg_match('/(parcours|learning path)/', $normalized)) {
        return $t(
            'Nous proposons des parcours structurés : Consultant SAP Finance, Consultant SAP Logistique, Développeur SAP ABAP, Consultant Data & Analytics, Parcours Odoo Fonctionnel et Parcours Odoo Technique.',
            'We offer structured learning paths: SAP Finance Consultant, SAP Logistics Consultant, SAP ABAP Developer, SAP Data & Analytics Consultant, Odoo Functional Path and Odoo Technical Path.'
        );
    }

    return $t(
        'Je peux vous aider sur les formations SAP et Odoo, les parcours, les examens blancs et les formateurs. Dites-moi ce que vous cherchez.',
        'I can help you with SAP and Odoo training, learning paths, mock exams and trainers. Tell me what you are looking for.'
    );
}

/**
 * Build fallback links when LLM is not available.
 */
function build_fallback_links(string $normalized, bool $isEn): array
{
    $links = [];
    if (preg_match('/(sap)/', $normalized)) {
        $links[] = ['label' => $isEn ? 'SAP catalog' : 'Catalogue SAP', 'url' => '/sap/catalogue'];
    }
    if (preg_match('/(odoo)/', $normalized)) {
        $links[] = ['label' => $isEn ? 'Odoo catalog' : 'Catalogue Odoo', 'url' => '/odoo/catalogue'];
    }
    if (preg_match('/(contact|email|telephone|téléphone)/', $normalized)) {
        $links[] = ['label' => $isEn ? 'Contact form' : 'Formulaire de contact', 'url' => '/contact'];
    }
    if (preg_match('/(examen|mock exam|évaluation)/', $normalized)) {
        $links[] = ['label' => $isEn ? 'Mock exams' : 'Examens blancs', 'url' => '/evaluation'];
    }
    if (preg_match('/(formateur|trainer)/', $normalized)) {
        $links[] = ['label' => $isEn ? 'Trainers' : 'Formateurs', 'url' => '/formateurs'];
    }
    if (preg_match('/(parcours|learning path)/', $normalized)) {
        $links[] = ['label' => $isEn ? 'Learning paths' : 'Parcours', 'url' => '/parcours'];
    }
    return array_slice($links, 0, 3);
}

/**
 * Build fallback suggestions when LLM is not available.
 */
function build_fallback_suggestions(bool $isEn): array
{
    return $isEn
        ? ['I want to learn SAP', 'I want to learn Odoo', 'Contact a trainer', 'Show mock exams']
        : ['Je veux apprendre SAP', 'Je veux apprendre Odoo', 'Contacter un formateur', 'Voir les examens blancs'];
}

/**
 * Build intelligent links based on message content.
 */
function build_intelligent_links(string $message, string $normalized, bool $isEn, string $assistantReply): array
{
    $links = [];

    // SAP module detection
    if (preg_match('/(fi|finance|comptab|grand livre)/i', $normalized)) {
        $links[] = ['label' => $isEn ? 'SAP FI course' : 'Formation SAP FI', 'url' => '/formation/fi-comptabilite-generale'];
    }
    if (preg_match('/(mm|achat|stock|inventaire)/i', $normalized)) {
        $links[] = ['label' => $isEn ? 'SAP MM course' : 'Formation SAP MM', 'url' => '/formation/mm-achats-stocks'];
    }
    if (preg_match('/(sd|vente|distribution)/i', $normalized)) {
        $links[] = ['label' => $isEn ? 'SAP SD course' : 'Formation SAP SD', 'url' => '/formation/sd-ventes-distribution'];
    }
    if (preg_match('/(abap|développement|development)/i', $normalized)) {
        $links[] = ['label' => $isEn ? 'SAP ABAP course' : 'Formation SAP ABAP', 'url' => '/formation/abap-fondamentaux'];
    }
    if (preg_match('/(s4hana)/i', $normalized)) {
        $links[] = ['label' => $isEn ? 'SAP S/4HANA course' : 'Formation SAP S/4HANA', 'url' => '/formation/s4hana-fondamentaux'];
    }
    if (preg_match('/(btp|business technology)/i', $normalized)) {
        $links[] = ['label' => $isEn ? 'SAP BTP course' : 'Formation SAP BTP', 'url' => '/formation/btp-business-technology-platform'];
    }
    if (preg_match('/(analytics|sac|bi|business intelligence)/i', $normalized)) {
        $links[] = ['label' => $isEn ? 'SAP Analytics/BI course' : 'Formation SAP Analytics/BI', 'url' => '/formation/analytics-cloud'];
    }
    if (preg_match('/(hcm|successfactors|rh|ressources humaines)/i', $normalized)) {
        $links[] = ['label' => $isEn ? 'SAP HCM course' : 'Formation SAP HCM', 'url' => '/formation/hcm-successfactors'];
    }

    // Odoo module detection
    if (preg_match('/(odoo.*compta|compta.*odoo)/i', $normalized)) {
        $links[] = ['label' => $isEn ? 'Odoo Accounting course' : 'Formation Odoo Comptabilité', 'url' => '/formation/odoo-comptabilite'];
    }
    if (preg_match('/(odoo.*vente|vente.*odoo)/i', $normalized)) {
        $links[] = ['label' => $isEn ? 'Odoo Sales course' : 'Formation Odoo Ventes', 'url' => '/formation/odoo-ventes-achats'];
    }
    if (preg_match('/(odoo.*stock|stock.*odoo|inventaire.*odoo)/i', $normalized)) {
        $links[] = ['label' => $isEn ? 'Odoo Inventory course' : 'Formation Odoo Inventaire', 'url' => '/formation/odoo-inventaire'];
    }
    if (preg_match('/(odoo.*technique|technique.*odoo|python.*odoo)/i', $normalized)) {
        $links[] = ['label' => $isEn ? 'Odoo Technical course' : 'Formation Odoo Technique', 'url' => '/formation/odoo-technique'];
    }

    // General links
    if (preg_match('/(catalogue|catalog)/i', $normalized) && empty($links)) {
        $links[] = ['label' => $isEn ? 'Full catalog' : 'Catalogue complet', 'url' => '/catalogue'];
    }
    if (preg_match('/(contact|formateur|trainer)/i', $normalized)) {
        $links[] = ['label' => $isEn ? 'Contact form' : 'Formulaire de contact', 'url' => '/contact'];
    }
    if (preg_match('/(examen|mock exam|évaluation)/i', $normalized)) {
        $links[] = ['label' => $isEn ? 'Mock exams' : 'Examens blancs', 'url' => '/evaluation'];
    }

    return array_slice(array_unique($links, SORT_REGULAR), 0, 4);
}

/**
 * Build intelligent suggestions based on message content.
 */
function build_intelligent_suggestions(string $message, string $normalized, bool $isEn): array
{
    if (preg_match('/^(bonjour|salut|hello|hi|hey)/i', $normalized)) {
        return $isEn
            ? ['I want to learn SAP', 'I want to learn Odoo', 'Which course for beginners?', 'Contact a trainer']
            : ['Je veux apprendre SAP', 'Je veux apprendre Odoo', 'Quelle formation pour débuter ?', 'Contacter un formateur'];
    }
    if (preg_match('/(sap)/i', $normalized) && !preg_match('/(odoo)/i', $normalized)) {
        return $isEn
            ? ['SAP FI finance', 'SAP MM logistics', 'SAP ABAP development', 'SAP S/4HANA']
            : ['SAP FI finance', 'SAP MM logistique', 'SAP ABAP développement', 'SAP S/4HANA'];
    }
    if (preg_match('/(odoo)/i', $normalized)) {
        return $isEn
            ? ['Odoo accounting', 'Odoo sales', 'Odoo inventory', 'Odoo technical']
            : ['Odoo comptabilité', 'Odoo ventes', 'Odoo stocks', 'Odoo technique'];
    }
    if (preg_match('/(parcours|learning path|recommand|conseil)/i', $normalized)) {
        return $isEn
            ? ['SAP finance path', 'Odoo functional path', 'SAP ABAP path', 'Beginner recommendation']
            : ['Parcours finance SAP', 'Parcours Odoo fonctionnel', 'Parcours ABAP SAP', 'Recommandation débutant'];
    }
    if (preg_match('/(contact|formateur|trainer)/i', $normalized)) {
        return $isEn
            ? ['Contact Mr. Legima', 'Contact Mr. Chami', 'Contact Mr. Ivo Babila', 'Send training request']
            : ['Contacter Mr. Legima', 'Contacter Mr. Chami', 'Contacter Mr. Ivo Babila', 'Envoyer une demande de formation'];
    }
    if (preg_match('/(examen|mock exam|évaluation)/i', $normalized)) {
        return $isEn
            ? ['SAP FI mock exam', 'SAP MM mock exam', 'Odoo accounting mock exam', 'All mock exams']
            : ['Examen blanc SAP FI', 'Examen blanc SAP MM', 'Examen blanc Odoo comptabilité', 'Tous les examens blancs'];
    }

    return $isEn
        ? ['I want to learn SAP', 'I want to learn Odoo', 'Contact a trainer', 'Show mock exams']
        : ['Je veux apprendre SAP', 'Je veux apprendre Odoo', 'Contacter un formateur', 'Voir les examens blancs'];
}
