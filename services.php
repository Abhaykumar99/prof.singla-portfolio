<?php
require_once 'includes/db.php';

// Fetch Services
$stmt = $pdo->query("SELECT * FROM services ORDER BY display_order ASC");
$services = $stmt->fetchAll();

include 'includes/header.php';
?>

<!-- Page Header -->
<section class="pt-32 pb-16 bg-surface border-b border-white/5">
    <div class="max-w-7xl mx-auto px-6 text-center" data-aos="fade-up">
        <span class="text-gold-500 font-sans tracking-[0.2em] uppercase text-xs font-semibold">Our Expertise</span>
        <h1 class="font-serif text-4xl md:text-6xl font-bold text-white mt-4 mb-4">Professional Offerings</h1>
        <div class="flex items-center justify-center space-x-2 text-sm text-muted">
            <a href="index.php" class="hover:text-gold-500 transition-colors">Home</a>
            <span>/</span>
            <span class="text-white">Offerings</span>
        </div>
    </div>
</section>

<!-- Dynamic Services Section -->
<section class="py-24 bg-background">
    <div class="max-w-7xl mx-auto px-6">
        
        <?php if(empty($services)): ?>
            <div class="text-center text-muted py-12">No professional offerings listed at the moment.</div>
        <?php else: ?>
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-16">
                <?php foreach($services as $index => $service): ?>
                <div id="<?= htmlspecialchars($service['anchor_slug']) ?>" data-aos="fade-up" data-aos-delay="<?= 100 * ($index % 2 + 1) ?>" class="bg-card p-8 rounded-xl border border-white/5 hover:border-gold-500/50 transition-colors">
                    <div class="flex items-center mb-6">
                        <div class="w-12 h-12 rounded-full bg-navy-800 flex items-center justify-center border border-gold-500/30 mr-4">
                            <i class="fas fa-briefcase text-gold-500"></i>
                        </div>
                        <h2 class="font-serif text-3xl font-bold text-white"><?= htmlspecialchars($service['title']) ?></h2>
                    </div>
                    <span class="inline-block px-3 py-1 bg-gold-500/10 text-gold-500 text-xs uppercase tracking-widest font-bold rounded mb-6 border border-gold-500/20">
                        <?= htmlspecialchars($service['category']) ?>
                    </span>
                    <div class="w-16 h-1 bg-gold-500 mb-6"></div>
                    <div class="text-muted leading-relaxed whitespace-pre-line text-sm">
                        <?= htmlspecialchars($service['description']) ?>
                    </div>
                    <div class="mt-8">
                        <a href="contact.php" class="text-gold-500 text-sm font-bold uppercase tracking-wider hover:text-white transition-colors">Contact to Discuss <i class="fas fa-arrow-right ml-2"></i></a>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

    </div>
</section>

<?php include 'includes/footer.php'; ?>
