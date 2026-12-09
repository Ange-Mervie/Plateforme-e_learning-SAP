<!-- Chatbot EVA -->
<div id="chatbot-container">
    <button id="chatbot-fab" type="button" aria-label="<?php echo h($L['chatbot']['ariaLabel'] ?? 'Ouvrir l\'assistant EVA'); ?>" title="<?php echo h($L['chatbot']['title'] ?? 'EVA'); ?>">
        💬
    </button>
    <div id="chatbot-panel" class="chatbot-panel" role="dialog" aria-modal="true" aria-labelledby="chatbot-header">
        <div id="chatbot-header" class="chatbot-header">
            <div class="chatbot-header-left">
                <div class="chatbot-avatar">E</div>
                <div class="chatbot-header-info">
                    <div class="chatbot-title"><?php echo h($L['chatbot']['title'] ?? 'EVA'); ?></div>
                    <div class="chatbot-subtitle"><?php echo h($L['chatbot']['subtitle'] ?? 'Assistante virtuelle · ELEVATE By IBN'); ?></div>
                </div>
            </div>
            <div class="chatbot-header-actions">
                <button id="chatbot-lang-btn" type="button" class="chatbot-icon-btn" title="<?php echo h($L['chatbot']['langLabel'] ?? 'Langue'); ?>" aria-label="<?php echo h($L['chatbot']['langLabel'] ?? 'Langue'); ?>">G</button>
                <button id="chatbot-reset-btn" type="button" class="chatbot-icon-btn" title="<?php echo h($L['chatbot']['newConversation'] ?? 'Nouvelle conversation'); ?>" aria-label="<?php echo h($L['chatbot']['newConversation'] ?? 'Nouvelle conversation'); ?>">R</button>
                <button id="chatbot-close-btn" type="button" class="chatbot-icon-btn" title="<?php echo h($L['chatbot']['close'] ?? 'Fermer'); ?>" aria-label="<?php echo h($L['chatbot']['close'] ?? 'Fermer'); ?>">×</button>
            </div>
        </div>
        <div id="chatbot-messages" class="chatbot-messages" aria-live="polite"></div>
        <button id="chatbot-scroll-bottom" class="chatbot-scroll-bottom" style="display:none;">↓</button>
        <div id="chatbot-suggestions" class="chatbot-suggestions"></div>
        <form id="chatbot-form" class="chatbot-form">
            <input id="chatbot-input" type="text" placeholder="<?php echo h($L['chatbot']['placeholder'] ?? 'Écrivez votre question…'); ?>" autocomplete="off" required>
            <button type="submit">➤</button>
        </form>
        <div class="chatbot-handoff">
            <a href="/contact"><?php echo h($L['chatbot']['handoff'] ?? 'Parler à un membre de l\'équipe'); ?></a>
        </div>
    </div>
</div>
