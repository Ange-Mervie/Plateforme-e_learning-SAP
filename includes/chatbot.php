<?php
$chatbotLang = $lang ?? current_lang();
$chatbotIsEn = $chatbotLang === 'en';
$chatbotFr = load_lang('fr')['chatbot'];
$chatbotEn = load_lang('en')['chatbot'];
$chatbotWelcome = $L['chatbot']['welcome'] ?? ($chatbotIsEn ? $chatbotEn['welcome'] : $chatbotFr['welcome']);
$chatbotQuickFr = array_values(array_filter([
    $chatbotFr['quick1'] ?? '',
    $chatbotFr['quick2'] ?? '',
    $chatbotFr['quick3'] ?? '',
    $chatbotFr['quick4'] ?? '',
    $chatbotFr['quick5'] ?? '',
]));
$chatbotQuickEn = array_values(array_filter([
    $chatbotEn['quick1'] ?? '',
    $chatbotEn['quick2'] ?? '',
    $chatbotEn['quick3'] ?? '',
    $chatbotEn['quick4'] ?? '',
    $chatbotEn['quick5'] ?? '',
]));
?>
<div id="chatbot-root"
     class="chatbot-root"
     data-lang="<?php echo h($chatbotLang); ?>"
     data-welcome-fr="<?php echo h($chatbotFr['welcome'] ?? ''); ?>"
     data-welcome-en="<?php echo h($chatbotEn['welcome'] ?? ''); ?>"
     data-welcome-current="<?php echo h($chatbotWelcome); ?>"
     data-quick-fr="<?php echo h(json_encode($chatbotQuickFr, JSON_UNESCAPED_UNICODE)); ?>"
     data-quick-en="<?php echo h(json_encode($chatbotQuickEn, JSON_UNESCAPED_UNICODE)); ?>"
     data-typing-fr="<?php echo h($chatbotFr['typing'] ?? 'EVA est en train d’écrire…'); ?>"
     data-typing-en="<?php echo h($chatbotEn['typing'] ?? 'EVA is typing…'); ?>"
     data-error-fr="La réponse est momentanément indisponible. Vous pouvez réessayer ou utiliser le formulaire de contact."
     data-error-en="The answer is temporarily unavailable. You can try again or use the contact form.">
    <button id="chatbot-fab" class="chatbot-fab" type="button" aria-label="<?php echo h($L['chatbot']['ariaLabel'] ?? 'Ouvrir l’assistant EVA'); ?>" aria-expanded="false" aria-controls="chatbot-panel">
        <svg viewBox="0 0 24 24" aria-hidden="true" focusable="false">
            <path d="M4 5.5A2.5 2.5 0 0 1 6.5 3h11A2.5 2.5 0 0 1 20 5.5v7a2.5 2.5 0 0 1-2.5 2.5H10l-4.7 3.7c-.5.4-1.3 0-1.3-.7V15A2.5 2.5 0 0 1 2 13V5.5A2.5 2.5 0 0 1 4.5 3" />
        </svg>
        <span>EVA</span>
    </button>
    <section id="chatbot-panel" class="chatbot-panel" role="dialog" aria-modal="true" aria-labelledby="chatbot-title" aria-hidden="true">
        <header class="chatbot-header">
            <div class="chatbot-identity">
                <span class="chatbot-avatar" aria-hidden="true">E</span>
                <div>
                    <h2 class="chatbot-title" id="chatbot-title"><?php echo h($L['chatbot']['title'] ?? 'EVA'); ?></h2>
                    <p class="chatbot-subtitle"><?php echo h($L['chatbot']['subtitle'] ?? 'Assistante virtuelle · ELEVATE By IBN'); ?></p>
                </div>
            </div>
            <div class="chatbot-actions">
                <button id="chatbot-lang-btn" type="button" class="chatbot-icon-btn" title="<?php echo h($L['chatbot']['langLabel'] ?? 'Langue'); ?>" aria-label="<?php echo h($L['chatbot']['langLabel'] ?? 'Langue'); ?>"><?php echo $chatbotIsEn ? 'EN' : 'FR'; ?></button>
                <button id="chatbot-reset-btn" type="button" class="chatbot-icon-btn" title="<?php echo h($L['chatbot']['newConversation'] ?? 'Nouvelle conversation'); ?>" aria-label="<?php echo h($L['chatbot']['newConversation'] ?? 'Nouvelle conversation'); ?>">↻</button>
                <button id="chatbot-close-btn" type="button" class="chatbot-icon-btn" title="<?php echo h($L['chatbot']['close'] ?? 'Fermer'); ?>" aria-label="<?php echo h($L['chatbot']['close'] ?? 'Fermer'); ?>">×</button>
            </div>
        </header>
        <div class="chatbot-status">
            <span class="chatbot-status-dot" aria-hidden="true"></span>
            <?php echo $chatbotIsEn ? 'Virtual assistant, available 24/7' : 'Assistante virtuelle, disponible 24/7'; ?>
        </div>
        <div id="chatbot-messages" class="chatbot-messages" role="log" aria-live="polite" aria-relevant="additions"></div>
        <div id="chatbot-suggestions" class="chatbot-suggestions" aria-label="<?php echo $chatbotIsEn ? 'Suggested questions' : 'Questions suggérées'; ?>"></div>
        <form id="chatbot-form" class="chatbot-form" autocomplete="off">
            <label class="visually-hidden" for="chatbot-input"><?php echo h($L['chatbot']['placeholder'] ?? 'Écrivez votre question…'); ?></label>
            <input id="chatbot-input" name="message" type="text" maxlength="800" placeholder="<?php echo h($L['chatbot']['placeholder'] ?? 'Écrivez votre question…'); ?>" required>
            <button type="submit" class="chatbot-send" aria-label="<?php echo $chatbotIsEn ? 'Send' : 'Envoyer'; ?>">
                <svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M3.5 3.8 21 12 3.5 20.2l2.9-7.1L21 12 6.4 10.9z" /></svg>
            </button>
        </form>
        <div class="chatbot-footer">
            <span><?php echo $chatbotIsEn ? 'EVA is not a human trainer.' : 'EVA ne remplace pas un formateur humain.'; ?></span>
            <a href="/contact"><?php echo h($L['chatbot']['handoff'] ?? 'Parler à un membre de l’équipe'); ?></a>
        </div>
    </section>
</div>
