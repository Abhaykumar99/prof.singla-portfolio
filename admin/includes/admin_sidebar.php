<?php
$currentPage = basename($_SERVER['PHP_SELF']);
?>
<!-- Sidebar -->
<aside class="w-64 bg-surface border-r border-white/5 sidebar flex flex-col shrink-0">
    <div class="p-6">
        <h5 class="text-xs font-bold uppercase tracking-widest text-muted mb-4">Core</h5>
        <a href="dashboard.php" class="flex items-center text-sm <?php echo $currentPage == 'dashboard.php' ? 'text-gold-500' : 'text-white hover:text-gold-500'; ?> transition-colors mb-4">
            <i class="fas fa-home w-6"></i> Dashboard
        </a>
        <a href="inbox.php" class="flex items-center text-sm <?php echo $currentPage == 'inbox.php' ? 'text-gold-500' : 'text-white hover:text-gold-500'; ?> transition-colors mb-4">
            <i class="fas fa-envelope w-6"></i> Inbox
        </a>
    </div>

    <div class="px-6 pb-6">
        <h5 class="text-xs font-bold uppercase tracking-widest text-muted mb-4">Manage Content</h5>
        <a href="manage_hero.php" class="flex items-center text-sm <?php echo $currentPage == 'manage_hero.php' ? 'text-gold-500' : 'text-white hover:text-gold-500'; ?> transition-colors mb-3">
            <i class="fas fa-star w-6 text-muted"></i> Hero Section
        </a>
        <a href="manage_stats.php" class="flex items-center text-sm <?php echo $currentPage == 'manage_stats.php' ? 'text-gold-500' : 'text-white hover:text-gold-500'; ?> transition-colors mb-3">
            <i class="fas fa-chart-bar w-6 text-muted"></i> Stats Counters
        </a>
        <a href="manage_bio.php" class="flex items-center text-sm <?php echo $currentPage == 'manage_bio.php' ? 'text-gold-500' : 'text-white hover:text-gold-500'; ?> transition-colors mb-3">
            <i class="fas fa-user w-6 text-muted"></i> Bio & About
        </a>
        <a href="manage_education.php" class="flex items-center text-sm <?php echo $currentPage == 'manage_education.php' ? 'text-gold-500' : 'text-white hover:text-gold-500'; ?> transition-colors mb-3">
            <i class="fas fa-graduation-cap w-6 text-muted"></i> Education
        </a>
        <a href="manage_career.php" class="flex items-center text-sm <?php echo $currentPage == 'manage_career.php' ? 'text-gold-500' : 'text-white hover:text-gold-500'; ?> transition-colors mb-3">
            <i class="fas fa-briefcase w-6 text-muted"></i> Career Journey
        </a>
        <a href="manage_skills.php" class="flex items-center text-sm <?php echo $currentPage == 'manage_skills.php' ? 'text-gold-500' : 'text-white hover:text-gold-500'; ?> transition-colors mb-3">
            <i class="fas fa-tasks w-6 text-muted"></i> Skills
        </a>
        <a href="manage_specializations.php" class="flex items-center text-sm <?php echo $currentPage == 'manage_specializations.php' ? 'text-gold-500' : 'text-white hover:text-gold-500'; ?> transition-colors mb-3">
            <i class="fas fa-project-diagram w-6 text-muted"></i> Specializations
        </a>
        <a href="manage_services.php" class="flex items-center text-sm <?php echo $currentPage == 'manage_services.php' ? 'text-gold-500' : 'text-white hover:text-gold-500'; ?> transition-colors mb-3">
            <i class="fas fa-handshake w-6 text-muted"></i> Services
        </a>
        <a href="manage_research.php" class="flex items-center text-sm <?php echo $currentPage == 'manage_research.php' ? 'text-gold-500' : 'text-white hover:text-gold-500'; ?> transition-colors mb-3">
            <i class="fas fa-book w-6 text-muted"></i> Research
        </a>
        <a href="manage_testimonials.php" class="flex items-center text-sm <?php echo $currentPage == 'manage_testimonials.php' ? 'text-gold-500' : 'text-white hover:text-gold-500'; ?> transition-colors mb-3">
            <i class="fas fa-quote-left w-6 text-muted"></i> Testimonials
        </a>
        <a href="manage_gallery.php" class="flex items-center text-sm <?php echo $currentPage == 'manage_gallery.php' ? 'text-gold-500' : 'text-white hover:text-gold-500'; ?> transition-colors mb-3">
            <i class="fas fa-images w-6 text-muted"></i> Gallery
        </a>
        <a href="manage_faq.php" class="flex items-center text-sm <?php echo $currentPage == 'manage_faq.php' ? 'text-gold-500' : 'text-white hover:text-gold-500'; ?> transition-colors mb-3">
            <i class="fas fa-question-circle w-6 text-muted"></i> FAQ
        </a>
    </div>

    <div class="px-6 pb-6 mt-auto">
        <h5 class="text-xs font-bold uppercase tracking-widest text-muted mb-4">Settings</h5>
        <a href="manage_contact_info.php" class="flex items-center text-sm <?php echo $currentPage == 'manage_contact_info.php' ? 'text-gold-500' : 'text-white hover:text-gold-500'; ?> transition-colors mb-3">
            <i class="fas fa-address-card w-6 text-muted"></i> Contact Info
        </a>
        <a href="manage_social.php" class="flex items-center text-sm <?php echo $currentPage == 'manage_social.php' ? 'text-gold-500' : 'text-white hover:text-gold-500'; ?> transition-colors mb-3">
            <i class="fas fa-share-alt w-6 text-muted"></i> Social Links
        </a>
        <a href="manage_admin.php" class="flex items-center text-sm <?php echo $currentPage == 'manage_admin.php' ? 'text-gold-500' : 'text-white hover:text-gold-500'; ?> transition-colors mb-3">
            <i class="fas fa-cog w-6 text-muted"></i> Admin Account
        </a>
    </div>
</aside>
