<?php
require_once 'includes/db.php';

// Fetch Hero Data
$stmtHero = $pdo->query("SELECT * FROM hero ORDER BY id ASC LIMIT 1");
$heroData = $stmtHero->fetch();

// Fetch Stats
$stmtStats = $pdo->query("SELECT * FROM stats ORDER BY display_order ASC LIMIT 3");
$statsData = $stmtStats->fetchAll();

// Fetch Specializations
$stmtSpecs = $pdo->query("SELECT * FROM specializations ORDER BY display_order ASC LIMIT 3");
$specsData = $stmtSpecs->fetchAll();

include 'includes/header.php';
?>

<!-- Hero Section -->
<section id="hero" class="relative min-h-screen bg-background overflow-hidden flex items-center pt-20">
    <!-- Diagonal Split Background & Particles (Simulated with CSS) -->
    <div class="absolute inset-0 z-0">
        <div class="absolute inset-0 bg-background"></div>
        <div class="absolute top-0 right-0 w-[60%] h-full bg-surface skew-x-[-12deg] origin-bottom-right shadow-2xl"></div>
        <!-- Particles -->
        <div class="absolute inset-0 pointer-events-none opacity-30">
            <div class="absolute w-1.5 h-1.5 bg-gold-500 rounded-full animate-float" style="top: 20%; left: 10%;"></div>
            <div class="absolute w-1.5 h-1.5 bg-gold-500 rounded-full animate-float" style="top: 80%; left: 30%; animation-delay: 1s;"></div>
            <div class="absolute w-1.5 h-1.5 bg-gold-500 rounded-full animate-float" style="top: 50%; left: 80%; animation-delay: 2s;"></div>
            <div class="absolute w-1.5 h-1.5 bg-gold-500 rounded-full animate-float" style="top: 15%; left: 70%; animation-delay: 0.5s;"></div>
        </div>
    </div>

    <div class="max-w-7xl mx-auto px-6 relative z-10 w-full pt-20 pb-20">
        <div class="flex flex-col lg:flex-row items-center gap-16 lg:gap-20">
            <!-- Left: Portrait -->
            <div class="w-full lg:w-5/12 flex justify-center lg:justify-end" data-aos="fade-right">
                <div class="relative w-64 h-64 md:w-80 md:h-80 lg:w-[400px] lg:h-[400px]">
                    <div class="absolute inset-[-15px] rounded-full border border-gold-500/30 animate-[spin_20s_linear_infinite]"></div>
                    <div class="absolute inset-[-30px] rounded-full border border-white/10 animate-[spin_30s_linear_infinite_reverse]"></div>
                    <div class="w-full h-full rounded-full border-4 border-gold-500 overflow-hidden shadow-gold relative bg-card">
                        <img src="<?= htmlspecialchars($heroData['profile_image'] ?? 'https://images.unsplash.com/photo-1560250097-0b93528c311a?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80') ?>" alt="<?= htmlspecialchars($heroData['name'] ?? 'Profile') ?>" class="w-full h-full object-cover object-top">
                    </div>
                </div>
            </div>

            <!-- Right: Typography & Stats -->
            <div class="w-full lg:w-7/12 text-center lg:text-left" data-aos="fade-left" data-aos-delay="200">
                <span class="inline-block font-sans tracking-[0.2em] uppercase text-gold-500 text-xs md:text-sm mb-4">
                    <?= htmlspecialchars($heroData['institution'] ?? '') ?>
                </span>
                <h1 class="font-serif text-5xl md:text-6xl lg:text-7xl xl:text-8xl font-bold text-white mb-4 leading-[1.1]">
                    <?php 
                        $nameParts = explode(' ', $heroData['name'] ?? '');
                        $lastName = array_pop($nameParts);
                        $firstName = implode(' ', $nameParts);
                    ?>
                    <?= htmlspecialchars($firstName) ?> <span class="text-gold-500"><?= htmlspecialchars($lastName) ?></span>
                </h1>
                <p class="font-sans text-xl md:text-2xl text-muted font-light mb-12 max-w-2xl mx-auto lg:mx-0">
                    <?= htmlspecialchars($heroData['tagline'] ?? '') ?>
                </p>

                <!-- Stats Row -->
                <div class="flex flex-wrap justify-center lg:justify-start gap-8 md:gap-12 mb-12">
                    <?php 
                    $statIcons = ['fas fa-briefcase', 'fas fa-file-alt', 'fas fa-award'];
                    foreach($statsData as $index => $stat): 
                        $icon = $statIcons[$index % count($statIcons)];
                    ?>
                    <div class="flex flex-col items-center lg:items-start group">
                        <i class="<?= $icon ?> text-2xl text-gold-500 mb-2 opacity-70 group-hover:opacity-100 transition-opacity"></i>
                        <span class="font-serif text-4xl md:text-5xl font-bold text-white mb-1"><?= htmlspecialchars($stat['value']) ?><?= htmlspecialchars($stat['suffix']) ?></span>
                        <span class="font-sans text-[10px] uppercase tracking-widest text-muted"><?= htmlspecialchars($stat['label']) ?></span>
                    </div>
                    <?php endforeach; ?>
                </div>

                <div class="flex flex-col sm:flex-row items-center justify-center lg:justify-start gap-4">
                    <a href="about.php" class="inline-flex items-center justify-center gap-2 px-8 py-4 bg-gold-gradient text-background font-bold tracking-widest uppercase text-sm rounded hover:shadow-gold transition-all duration-300 transform hover:-translate-y-1">
                        <i class="fas fa-book-open"></i> View Full Profile
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Services / Expertise Overview -->
<section class="py-32 bg-surface relative">
    <div class="max-w-7xl mx-auto px-6">
        <div class="text-center mb-20" data-aos="fade-up">
            <span class="text-gold-500 font-sans tracking-[0.2em] uppercase text-xs font-semibold">Specializations</span>
            <h2 class="font-serif text-4xl md:text-5xl font-bold text-white mt-4">Areas of Expertise</h2>
            <div class="w-24 h-1 bg-gold-500 mx-auto mt-6"></div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            <?php foreach($specsData as $index => $spec): ?>
            <div class="bg-card p-10 rounded-xl border border-white/5 hover:border-gold-500/50 transition-all duration-500 group" data-aos="fade-up" data-aos-delay="<?= 100 * ($index + 1) ?>">
                <div class="w-16 h-16 rounded-full bg-navy-800 flex items-center justify-center mb-8 group-hover:scale-110 transition-transform duration-500">
                    <i class="<?= htmlspecialchars($spec['icon_class']) ?> text-2xl text-gold-500"></i>
                </div>
                <h3 class="font-serif text-2xl font-bold text-white mb-4"><?= htmlspecialchars($spec['title']) ?></h3>
                <p class="text-muted leading-relaxed mb-6"><?= htmlspecialchars($spec['description']) ?></p>
                <a href="services.php" class="text-gold-500 text-sm tracking-wider uppercase font-semibold flex items-center hover:text-white transition-colors">
                    Explore <i class="fas fa-arrow-right ml-2 text-xs"></i>
                </a>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Call to Action -->
<section class="py-24 bg-hero-gradient relative border-y border-white/10 text-center">
    <div class="max-w-3xl mx-auto px-6 relative z-10" data-aos="zoom-in">
        <h2 class="font-serif text-4xl md:text-5xl font-bold text-white mb-6">Ready to optimize your processes?</h2>
        <p class="text-xl text-muted font-light mb-10">Get expert advice tailored to your organization's unique challenges and drive sustainable growth.</p>
        <a href="contact.php" class="inline-block px-10 py-4 border border-gold-500 text-gold-500 hover:bg-gold-500 hover:text-background transition-all duration-300 tracking-widest uppercase text-sm font-bold">
            Schedule a Consultation
        </a>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
