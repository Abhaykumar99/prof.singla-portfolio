<?php
require_once 'includes/db.php';
include 'includes/header.php';
?>

<!-- Page Header -->
<section class="pt-32 pb-16 bg-surface border-b border-white/5">
    <div class="max-w-7xl mx-auto px-6 text-center" data-aos="fade-up">
        <span class="text-gold-500 font-sans tracking-[0.2em] uppercase text-xs font-semibold">Feedback</span>
        <h1 class="font-serif text-4xl md:text-6xl font-bold text-white mt-4 mb-4">Testimonials</h1>
        <div class="flex items-center justify-center space-x-2 text-sm text-muted">
            <a href="index.php" class="hover:text-gold-500 transition-colors">Home</a>
            <span>/</span>
            <span class="text-white">Testimonials</span>
        </div>
    </div>
</section>

<!-- Testimonials List -->
<section class="py-24 bg-background">
    <div class="max-w-4xl mx-auto px-6">
        
        <!-- Testimonial 1 -->
        <div class="bg-card p-8 md:p-10 rounded-2xl border border-white/5 mb-8 relative" data-aos="fade-up">
            <i class="fas fa-quote-right absolute top-8 right-10 text-4xl text-white/5"></i>
            <div class="flex flex-col sm:flex-row items-start sm:items-center gap-6">
                <div class="w-16 h-16 rounded-full bg-navy-800 border border-gold-500/30 flex items-center justify-center flex-shrink-0">
                    <span class="font-serif text-xl font-bold text-gold-500">AR</span>
                </div>
                <div>
                    <div class="flex text-gold-500 text-sm mb-3">
                        <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i>
                    </div>
                    <p class="font-serif text-lg md:text-xl text-white italic mb-4 leading-relaxed">
                        "Prof. Singla's insights into strategic IT management fundamentally transformed how our organization approaches digital innovation. His consulting was invaluable."
                    </p>
                    <h5 class="font-sans font-bold text-white tracking-wide">Amit R.</h5>
                    <span class="text-muted text-sm">Corporate Executive</span>
                </div>
            </div>
        </div>

        <!-- Testimonial 2 -->
        <div class="bg-card p-8 md:p-10 rounded-2xl border border-white/5 mb-8 relative" data-aos="fade-up" data-aos-delay="100">
            <i class="fas fa-quote-right absolute top-8 right-10 text-4xl text-white/5"></i>
            <div class="flex flex-col sm:flex-row items-start sm:items-center gap-6">
                <div class="w-16 h-16 rounded-full bg-navy-800 border border-gold-500/30 flex items-center justify-center flex-shrink-0">
                    <span class="font-serif text-xl font-bold text-gold-500">SK</span>
                </div>
                <div>
                    <div class="flex text-gold-500 text-sm mb-3">
                        <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i>
                    </div>
                    <p class="font-serif text-lg md:text-xl text-white italic mb-4 leading-relaxed">
                        "As a student at FMS, the mentorship provided by Prof. Singla gave me the exact clarity I needed for my career path. Highly recommended for young students!"
                    </p>
                    <h5 class="font-sans font-bold text-white tracking-wide">Sneha K.</h5>
                    <span class="text-muted text-sm">Alumni, FMS-DU</span>
                </div>
            </div>
        </div>
        
        <!-- Testimonial 3 -->
        <div class="bg-card p-8 md:p-10 rounded-2xl border border-white/5 mb-8 relative" data-aos="fade-up" data-aos-delay="200">
            <i class="fas fa-quote-right absolute top-8 right-10 text-4xl text-white/5"></i>
            <div class="flex flex-col sm:flex-row items-start sm:items-center gap-6">
                <div class="w-16 h-16 rounded-full bg-navy-800 border border-gold-500/30 flex items-center justify-center flex-shrink-0">
                    <span class="font-serif text-xl font-bold text-gold-500">MP</span>
                </div>
                <div>
                    <div class="flex text-gold-500 text-sm mb-3">
                        <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i>
                    </div>
                    <p class="font-serif text-lg md:text-xl text-white italic mb-4 leading-relaxed">
                        "His approach to Business Process Re-engineering helped our SME drastically reduce operational delays and improve quality metrics within just a few months."
                    </p>
                    <h5 class="font-sans font-bold text-white tracking-wide">Mohit P.</h5>
                    <span class="text-muted text-sm">SME Director</span>
                </div>
            </div>
        </div>

    </div>
</section>

<?php include 'includes/footer.php'; ?>
