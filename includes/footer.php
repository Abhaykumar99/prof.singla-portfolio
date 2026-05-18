<?php
// Fetch social links for footer
$stmtFooterSocial = $pdo->query("SELECT * FROM social_links ORDER BY id ASC");
$footerSocialLinks = $stmtFooterSocial->fetchAll();

// Fetch contact info for footer
$stmtFooterContact = $pdo->query("SELECT * FROM contact_info ORDER BY display_order ASC LIMIT 3");
$footerContactInfo = $stmtFooterContact->fetchAll();

// Fetch site title/copyright
$stmtSettings = $pdo->query("SELECT * FROM site_settings");
$siteSettings = [];
while($row = $stmtSettings->fetch()) {
    $siteSettings[$row['setting_key']] = $row['setting_value'];
}
?>
<!-- Footer -->
<footer class="bg-navy-900 border-t border-white/10 pt-20 pb-10 mt-auto">
    <div class="max-w-7xl mx-auto px-6">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-12 mb-16">
            <div class="lg:col-span-2">
                <a href="<?= $base_url ?>/index.php" class="font-serif text-3xl font-bold tracking-wider inline-block mb-6">
                    Prof. M.L. <span class="text-gold-500">Singla</span>
                </a>
                <p class="text-muted text-sm leading-relaxed max-w-md mb-8">
                    <?= htmlspecialchars($siteSettings['site_title'] ?? 'Senior Professor of Information Technology Management (Retd.), empowering organizations and individuals through process re-engineering and strategic IT management.') ?>
                </p>
                <div class="flex space-x-4">
                    <?php foreach($footerSocialLinks as $social): ?>
                        <a href="<?= htmlspecialchars($social['url']) ?>" target="_blank" class="w-10 h-10 rounded-full border border-white/20 flex items-center justify-center hover:border-gold-500 hover:text-gold-500 transition-colors"><i class="<?= htmlspecialchars($social['icon_class']) ?>"></i></a>
                    <?php endforeach; ?>
                </div>
            </div>
            
            <div>
                <h4 class="font-serif text-lg text-white mb-6">Quick Links</h4>
                <ul class="space-y-4">
                    <li><a href="<?= $base_url ?>/about.php" class="text-muted hover:text-gold-500 transition-colors text-sm">Profile</a></li>
                    <li><a href="<?= $base_url ?>/research.php" class="text-muted hover:text-gold-500 transition-colors text-sm">Research & Publications</a></li>
                    <li><a href="<?= $base_url ?>/exposure.php" class="text-muted hover:text-gold-500 transition-colors text-sm">Admin & Industry Exposure</a></li>
                    <li><a href="<?= $base_url ?>/services.php" class="text-muted hover:text-gold-500 transition-colors text-sm">Professional Offerings</a></li>
                </ul>
            </div>
            
            <div>
                <h4 class="font-serif text-lg text-white mb-6">Contact</h4>
                <ul class="space-y-4 text-muted text-sm">
                    <?php foreach($footerContactInfo as $info): ?>
                    <li class="flex items-start">
                        <i class="<?= htmlspecialchars($info['icon_class']) ?> mt-1 text-gold-500 mr-3 w-4 text-center"></i>
                        <?php if($info['link_prefix']): ?>
                            <a href="<?= htmlspecialchars($info['link_prefix'] . $info['field_value']) ?>" class="hover:text-gold-500 transition-colors truncate block"><?= htmlspecialchars($info['field_value']) ?></a>
                        <?php else: ?>
                            <span><?= htmlspecialchars($info['field_value']) ?></span>
                        <?php endif; ?>
                    </li>
                    <?php endforeach; ?>
                </ul>
            </div>
        </div>
        
        <div class="border-t border-white/10 pt-8 flex flex-col md:flex-row justify-between items-center text-xs text-muted">
            <p>&copy; <?= date('Y') ?> <?= htmlspecialchars($siteSettings['footer_copyright'] ?? 'Prof. M.L. Singla. All Rights Reserved.') ?></p>
            <a href="<?= $base_url ?>/admin/login.php" class="mt-4 md:mt-0 hover:text-white transition-colors"><i class="fas fa-lock mr-1"></i> Admin Login</a>
        </div>
    </div>
</footer>

<!-- Floating WhatsApp Button -->
<a href="https://wa.me/919811278555" class="floating-whatsapp" target="_blank">
    <i class="fab fa-whatsapp"></i>
</a>

<!-- AOS Animation JS -->
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script>
    AOS.init({
        duration: 800,
        once: true,
        offset: 50
    });
    
    // Navbar scroll effect
    window.addEventListener("scroll", function() {
        const navbar = document.getElementById("mainNavbar");
        if (window.scrollY > 50) {
            navbar.classList.add("shadow-lg", "bg-navy-900");
            navbar.classList.remove("bg-navy-900/90");
        } else {
            navbar.classList.remove("shadow-lg", "bg-navy-900");
            navbar.classList.add("bg-navy-900/90");
        }
    });
</script>
</body>
</html>
