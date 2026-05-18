<?php
require_once 'includes/db.php';
include 'includes/header.php';
?>

<!-- Page Header -->
<section class="pt-32 pb-16 bg-surface border-b border-white/5">
    <div class="max-w-7xl mx-auto px-6 text-center" data-aos="fade-up">
        <span class="text-gold-500 font-sans tracking-[0.2em] uppercase text-xs font-semibold">Information</span>
        <h1 class="font-serif text-4xl md:text-6xl font-bold text-white mt-4 mb-4">Frequently Asked Questions</h1>
        <div class="flex items-center justify-center space-x-2 text-sm text-muted">
            <a href="index.php" class="hover:text-gold-500 transition-colors">Home</a>
            <span>/</span>
            <span class="text-white">FAQs</span>
        </div>
    </div>
</section>

<!-- FAQ Section -->
<section class="py-24 bg-background">
    <div class="max-w-4xl mx-auto px-6">
        <div class="space-y-6">
            
            <div class="bg-card p-6 md:p-8 rounded-xl border border-white/5" data-aos="fade-up">
                <h3 class="font-serif text-xl font-bold text-white mb-3">What types of organizations do you provide consulting for?</h3>
                <p class="text-muted leading-relaxed">
                    Prof. Singla offers management process consultancy services primarily to Small and Medium Businesses (SMEs) as well as Academic Institutions looking to optimize their management and IT processes.
                </p>
            </div>
            
            <div class="bg-card p-6 md:p-8 rounded-xl border border-white/5" data-aos="fade-up" data-aos-delay="100">
                <h3 class="font-serif text-xl font-bold text-white mb-3">How can a student book a mentoring session?</h3>
                <p class="text-muted leading-relaxed">
                    Students can book a session by visiting the <a href="appointment.php" class="text-gold-500 hover:text-white transition-colors">Appointment Booking</a> page and selecting "Career Mentoring" as the service type. Ensure you provide details about your current educational status in the message.
                </p>
            </div>
            
            <div class="bg-card p-6 md:p-8 rounded-xl border border-white/5" data-aos="fade-up" data-aos-delay="200">
                <h3 class="font-serif text-xl font-bold text-white mb-3">What is Business Process Re-engineering (BPR)?</h3>
                <p class="text-muted leading-relaxed">
                    BPR is the practice of rethinking and redesigning the way work is done to better support an organization's mission and reduce costs. Prof. Singla specializes in aligning IT with business strategies to achieve these re-engineering goals.
                </p>
            </div>
            
            <div class="bg-card p-6 md:p-8 rounded-xl border border-white/5" data-aos="fade-up" data-aos-delay="300">
                <h3 class="font-serif text-xl font-bold text-white mb-3">Is it possible to arrange a corporate workshop?</h3>
                <p class="text-muted leading-relaxed">
                    Yes. Prof. Singla conducts Management Development Programs and workshops focusing on Effective Communication, Time Management, and Strategic IT Management. Please contact us via the form for tailored corporate requests.
                </p>
            </div>

        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
