<?php
$footerYear = date('Y');
$supportEmail = $app['support_email'] ?? 'info@ibngroup.cm';
$supportPhone = $app['support_phone'] ?? '+237 690128588';
$supportPhoneAlt = $app['support_phone_alt'] ?? '';
$ibnWebsite = $app['ibn_website'] ?? 'https://ibngroup.cm';
$ibnLinkedin = $app['ibn_linkedin'] ?? 'https://www.linkedin.com/in/ibn-group-755332227/';
?>
    </main>
    <footer class="elevate-footer">
        <div class="container">
            <div class="row g-4 py-5">
                <div class="col-lg-4">
                    <a class="elevate-brand elevate-brand-footer" href="/" aria-label="<?php echo h($appName); ?>">
                        <img src="/assets/images/ibn-logo.png" alt="IBN Group" class="elevate-brand-logo" aria-hidden="true">
                        <span class="elevate-brand-text">
                            <span>ELEVATE</span>
                            <small>BY IBN</small>
                        </span>
                    </a>
                    <p class="footer-text mt-3"><?php echo h($L['footer']['tagline']); ?></p>
                    <p class="footer-text"><?php echo h($L['footer']['tagline2']); ?></p>
                    <div class="footer-logos d-flex gap-3 mt-3">
                        <img src="/assets/images/sap-logo.svg" alt="SAP" class="footer-logo" aria-hidden="true">
                        <img src="/assets/images/odoo-logo.svg" alt="Odoo" class="footer-logo" aria-hidden="true">
                    </div>
                </div>
                <div class="col-6 col-lg-2">
                    <h2 class="footer-heading"><?php echo h($L['footer']['platform']); ?></h2>
                    <ul class="footer-links">
                        <li><a href="/sap/catalogue"><?php echo $lang === 'en' ? 'SAP catalog' : 'Catalogue SAP'; ?></a></li>
                        <li><a href="/odoo/catalogue"><?php echo $lang === 'en' ? 'Odoo catalog' : 'Catalogue Odoo'; ?></a></li>
                        <li><a href="/parcours"><?php echo h($L['nav']['parcours']); ?></a></li>
                        <li><a href="/formateurs"><?php echo h($L['nav']['formateurs']); ?></a></li>
                    </ul>
                </div>
                <div class="col-6 col-lg-2">
                    <h2 class="footer-heading"><?php echo h($L['footer']['resources']); ?></h2>
                    <ul class="footer-links">
                        <li><a href="/certifications"><?php echo h($L['nav']['certifications']); ?></a></li>
                        <li><a href="/evaluation"><?php echo $lang === 'en' ? 'Mock exams' : 'Examens blancs'; ?></a></li>
                        <li><a href="/contact"><?php echo h($L['nav']['contact']); ?></a></li>
                    </ul>
                </div>
                <div class="col-lg-4">
                    <h2 class="footer-heading"><?php echo h($L['footer']['enterprise']); ?></h2>
                    <ul class="footer-contact">
                        <li><a href="mailto:<?php echo h($supportEmail); ?>"><?php echo h($supportEmail); ?></a></li>
                        <li><a href="tel:<?php echo h(preg_replace('/\s+/', '', $supportPhone)); ?>"><?php echo h($supportPhone); ?></a></li>
                        <?php if ($supportPhoneAlt !== ''): ?>
                        <li><a href="tel:<?php echo h(preg_replace('/\s+/', '', $supportPhoneAlt)); ?>"><?php echo h($supportPhoneAlt); ?></a></li>
                        <?php endif; ?>
                    </ul>
                    <div class="footer-social">
                        <a href="<?php echo h($ibnWebsite); ?>" target="_blank" rel="noopener">ibngroup.cm</a>
                        <a href="<?php echo h($ibnLinkedin); ?>" target="_blank" rel="noopener">LinkedIn IBN Group</a>
                    </div>
                </div>
            </div>
            <div class="footer-bottom d-flex flex-column flex-md-row justify-content-between gap-2 py-3">
                <p class="mb-0">© <?php echo h($footerYear); ?> ELEVATE By IBN. <?php echo $lang === 'en' ? 'All rights reserved.' : 'Tous droits réservés.'; ?></p>
                <p class="mb-0"><?php echo $lang === 'en' ? 'Powered by IBN Group' : 'Propulsé par IBN Group'; ?></p>
            </div>
        </div>
    </footer>

    <?php require __DIR__ . '/chatbot.php'; ?>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="/assets/js/main.js" defer></script>
</body>
</html>
