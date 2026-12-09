<nav class="navbar">
    <div class="navbar-container container">
        <div class="navbar-brand">
            <a href="/" class="navbar-logo">
                <img src="/assets/images/sap-logo.svg" alt="SAP" width="70" height="35">
                <img src="/assets/images/ibn-logo.png" alt="IBN Group" width="30" height="30">
                <span class="navbar-title">ELEVATE <span class="navbar-title-accent">By IBN Group</span></span>
            </a>
        </div>

        <div class="navbar-menu desktop-menu">
            <?php
            $homeItems = [
                ['label' => $nav['ibnGroup'], 'href' => '/ibn-group'],
                ['label' => $nav['realisations'], 'href' => '/ibn-group#realisations'],
            ];
            $sapItems = [
                ['label' => $nav['catalogue'], 'href' => '/catalogue?track=sap'],
                ['label' => $nav['formateurs'], 'href' => '/formateurs?track=sap'],
                ['label' => $nav['certifications'], 'href' => '/certifications?track=sap'],
                ['label' => $nav['parcours'], 'href' => '/parcours?track=sap'],
            ];
            $odooItems = [
                ['label' => $nav['catalogue'], 'href' => '/catalogue?track=odoo'],
                ['label' => $nav['formateurs'], 'href' => '/formateurs?track=odoo'],
                ['label' => $nav['certifications'], 'href' => '/certifications?track=odoo'],
                ['label' => $nav['parcours'], 'href' => '/parcours?track=odoo'],
            ];
            ?>
            <div class="dropdown">
                <button class="dropdown-btn" aria-haspopup="true" aria-expanded="false"><?php echo h($nav['home']); ?> ▾</button>
                <div class="dropdown-menu">
                    <?php foreach ($homeItems as $item): ?>
                        <a href="<?php echo h($item['href']); ?>"><?php echo h($item['label']); ?></a>
                    <?php endforeach; ?>
                    <div class="dropdown-divider"></div>
                    <a href="<?php echo h($app['ibn_linkedin']); ?>" target="_blank" rel="noopener noreferrer">
                        <span>🔗</span> <?php echo h($nav['elevateLinkedin']); ?>
                    </a>
                </div>
            </div>
            <div class="dropdown">
                <button class="dropdown-btn" aria-haspopup="true" aria-expanded="false"><?php echo h($nav['sapTraining']); ?> ▾</button>
                <div class="dropdown-menu">
                    <?php foreach ($sapItems as $item): ?>
                        <a href="<?php echo h($item['href']); ?>"><?php echo h($item['label']); ?></a>
                    <?php endforeach; ?>
                </div>
            </div>
            <div class="dropdown">
                <button class="dropdown-btn" aria-haspopup="true" aria-expanded="false"><?php echo h($nav['odooTraining']); ?> ▾</button>
                <div class="dropdown-menu">
                    <?php foreach ($odooItems as $item): ?>
                        <a href="<?php echo h($item['href']); ?>"><?php echo h($item['label']); ?></a>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>

        <div class="navbar-actions">
            <div class="lang-switcher">
                <button class="lang-btn <?php echo $lang === 'fr' ? 'active' : ''; ?>" onclick="setLang('fr')">FR</button>
                <button class="lang-btn <?php echo $lang === 'en' ? 'active' : ''; ?>" onclick="setLang('en')">EN</button>
            </div>
            <button class="mobile-menu-btn" id="mobile-menu-btn" aria-label="<?php echo h($nav['menu']); ?>" aria-expanded="false">
                ☰
            </button>
        </div>
    </div>

    <div class="mobile-menu-overlay" id="mobile-menu-overlay"></div>
    <div class="mobile-menu" id="mobile-menu">
        <div class="mobile-menu-header">
            <button class="mobile-menu-close" id="mobile-menu-close" aria-label="Fermer">✕</button>
        </div>
        <div class="mobile-menu-content">
            <?php
            $mobileSections = [
                ['key' => 'home', 'label' => $nav['home'], 'items' => $homeItems, 'external' => ['label' => $nav['elevateLinkedin'], 'href' => $app['ibn_linkedin']]],
                ['key' => 'sap', 'label' => $nav['sapTraining'], 'items' => $sapItems],
                ['key' => 'odoo', 'label' => $nav['odooTraining'], 'items' => $odooItems],
            ];
            foreach ($mobileSections as $section):
            ?>
            <div class="mobile-menu-section">
                <button class="mobile-menu-section-btn" id="mobile-section-<?php echo $section['key']; ?>" aria-expanded="false">
                    <?php echo h($section['label']); ?> ▾
                </button>
                <div class="mobile-menu-subitems" id="mobile-subitems-<?php echo $section['key']; ?>">
                    <?php foreach ($section['items'] as $item): ?>
                        <a href="<?php echo h($item['href']); ?>" class="mobile-menu-item"><?php echo h($item['label']); ?></a>
                    <?php endforeach; ?>
                    <?php if (!empty($section['external'])): ?>
                        <a href="<?php echo h($section['external']['href']); ?>" target="_blank" rel="noopener noreferrer" class="mobile-menu-item external">
                            <span>🔗</span> <?php echo h($section['external']['label']); ?>
                        </a>
                    <?php endif; ?>
                </div>
            </div>
            <?php endforeach; ?>
            <div class="mobile-menu-divider"></div>
            <a href="/contact" class="mobile-menu-item"><?php echo h($nav['contact']); ?></a>
        </div>
    </div>
</nav>
