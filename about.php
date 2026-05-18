<?php
require_once 'includes/db.php';

// Fetch Bio
$stmtBio = $pdo->query("SELECT * FROM bio ORDER BY id ASC LIMIT 1");
$bio = $stmtBio->fetch();

// Fetch Education
$stmtEdu = $pdo->query("SELECT * FROM education ORDER BY display_order ASC");
$education = $stmtEdu->fetchAll();

// Fetch Career
$stmtCareer = $pdo->query("SELECT * FROM career ORDER BY display_order ASC");
$career = $stmtCareer->fetchAll();

// Fetch Skills
$stmtSkills = $pdo->query("SELECT * FROM skills ORDER BY category ASC, display_order ASC");
$skillsData = $stmtSkills->fetchAll();
$skills = ['Teaching' => [], 'Research' => [], 'Consulting' => []];
foreach ($skillsData as $skill) {
    if (isset($skills[$skill['category']])) {
        $skills[$skill['category']][] = $skill;
    } else {
        $skills[$skill['category']] = [$skill];
    }
}

// Stats for Bio sidebar
$stmtStats = $pdo->query("SELECT * FROM stats WHERE label LIKE '%Experience%' LIMIT 1");
$expStat = $stmtStats->fetch();

include 'includes/header.php';
?>

<!-- Page Header -->
<section class="pt-32 pb-16 bg-surface border-b border-white/5">
    <div class="max-w-7xl mx-auto px-6 text-center" data-aos="fade-up">
        <span class="text-gold-500 font-sans tracking-[0.2em] uppercase text-xs font-semibold">Profile</span>
        <h1 class="font-serif text-4xl md:text-6xl font-bold text-white mt-4 mb-4">Prof. M.L. Singla</h1>
        <div class="flex items-center justify-center space-x-2 text-sm text-muted">
            <a href="index.php" class="hover:text-gold-500 transition-colors">Home</a>
            <span>/</span>
            <span class="text-white">Profile</span>
        </div>
    </div>
</section>

<!-- SECTION 1: BIO SKETCH -->
<section class="py-24 bg-background">
    <div class="max-w-7xl mx-auto px-6">
        <div class="flex flex-col lg:flex-row gap-16 items-center">
            <div class="w-full lg:w-5/12" data-aos="fade-right">
                <div class="relative">
                    <div class="absolute -inset-4 border border-gold-500/20 translate-x-4 translate-y-4"></div>
                    <img src="https://images.unsplash.com/photo-1560250097-0b93528c311a?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" alt="Profile" class="w-full relative z-10 filter grayscale hover:grayscale-0 transition-all duration-700">
                    <?php if($expStat): ?>
                    <div class="absolute bottom-0 right-0 z-20 bg-gold-gradient p-6 translate-x-4 translate-y-4 text-background">
                        <h4 class="font-serif text-3xl font-bold mb-1"><?= htmlspecialchars($expStat['value']) ?><?= htmlspecialchars($expStat['suffix']) ?></h4>
                        <span class="text-xs font-bold uppercase tracking-widest"><?= htmlspecialchars($expStat['label']) ?></span>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
            
            <div class="w-full lg:w-7/12" data-aos="fade-left">
                <h2 class="font-serif text-3xl md:text-4xl font-bold text-white mb-6">Bio Sketch</h2>
                <div class="w-16 h-1 bg-gold-500 mb-8"></div>
                
                <div class="text-muted leading-relaxed space-y-6 bio-content">
                    <?= $bio ? $bio['content_html'] : '<p>Biography content not found.</p>' ?>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- SECTION 2: PERSONAL PROFILE -->
<section class="py-24 bg-surface border-t border-white/5">
    <div class="max-w-7xl mx-auto px-6">
        <div class="text-center mb-16" data-aos="fade-up">
            <h2 class="font-serif text-3xl md:text-4xl font-bold text-white">Personal Profile</h2>
            <div class="w-16 h-1 bg-gold-500 mx-auto mt-6"></div>
        </div>

        <!-- Education Table -->
        <div class="mb-16" data-aos="fade-up" data-aos-delay="100">
            <h3 class="font-serif text-2xl font-bold text-gold-500 mb-6">Education</h3>
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="border-b border-white/10 text-white font-sans uppercase tracking-wider text-sm">
                            <th class="py-4 px-6 bg-navy-800">Subject</th>
                            <th class="py-4 px-6 bg-navy-800">Institution</th>
                            <th class="py-4 px-6 bg-navy-800">Year</th>
                        </tr>
                    </thead>
                    <tbody class="text-muted text-sm md:text-base">
                        <?php foreach($education as $edu): ?>
                        <tr class="border-b border-white/5 hover:bg-navy-900 transition-colors">
                            <td class="py-4 px-6"><?= htmlspecialchars($edu['degree']) ?></td>
                            <td class="py-4 px-6"><?= htmlspecialchars($edu['institution']) ?></td>
                            <td class="py-4 px-6"><?= htmlspecialchars($edu['year']) ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Career Chart Table -->
        <div data-aos="fade-up" data-aos-delay="200">
            <h3 class="font-serif text-2xl font-bold text-gold-500 mb-6">Career Chart</h3>
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="border-b border-white/10 text-white font-sans uppercase tracking-wider text-sm">
                            <th class="py-4 px-6 bg-navy-800">Organisation / Institution</th>
                            <th class="py-4 px-6 bg-navy-800">Designation</th>
                            <th class="py-4 px-6 bg-navy-800">Duration</th>
                            <th class="py-4 px-6 bg-navy-800">Role</th>
                        </tr>
                    </thead>
                    <tbody class="text-muted text-sm md:text-base">
                        <?php foreach($career as $item): ?>
                        <tr class="border-b border-white/5 hover:bg-navy-900 transition-colors">
                            <td class="py-4 px-6"><?= htmlspecialchars($item['organisation']) ?></td>
                            <td class="py-4 px-6"><?= htmlspecialchars($item['designation']) ?></td>
                            <td class="py-4 px-6"><?= htmlspecialchars($item['duration']) ?></td>
                            <td class="py-4 px-6"><?= htmlspecialchars($item['role']) ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</section>

<!-- SECTION 3: PROFESSIONAL SKILLS -->
<section class="py-24 bg-background border-t border-white/5">
    <div class="max-w-7xl mx-auto px-6">
        <div class="text-center mb-16" data-aos="fade-up">
            <h2 class="font-serif text-3xl md:text-4xl font-bold text-white">Professional Skills</h2>
            <div class="w-16 h-1 bg-gold-500 mx-auto mt-6"></div>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-12">
            <!-- Teaching -->
            <?php if(!empty($skills['Teaching'])): ?>
            <div class="bg-card p-10 rounded-xl border border-white/5" data-aos="fade-right">
                <h3 class="font-serif text-2xl font-bold text-gold-500 mb-6">Teaching / Subjects Taught</h3>
                <ul class="space-y-4 text-muted">
                    <?php foreach($skills['Teaching'] as $skill): ?>
                    <li class="flex items-start">
                        <i class="fas fa-book-open text-gold-500 mt-1 mr-3"></i>
                        <span><?= htmlspecialchars($skill['skill_name']) ?></span>
                    </li>
                    <?php endforeach; ?>
                </ul>
            </div>
            <?php endif; ?>

            <!-- Research -->
            <?php if(!empty($skills['Research'])): ?>
            <div class="bg-card p-10 rounded-xl border border-white/5" data-aos="fade-left">
                <h3 class="font-serif text-2xl font-bold text-gold-500 mb-6">Research Interests</h3>
                <ul class="space-y-4 text-muted">
                    <?php foreach($skills['Research'] as $skill): ?>
                    <li class="flex items-center">
                        <div class="w-2 h-2 bg-gold-500 rounded-full mr-3"></div>
                        <span><?= htmlspecialchars($skill['skill_name']) ?></span>
                    </li>
                    <?php endforeach; ?>
                </ul>
            </div>
            <?php endif; ?>

            <!-- Consulting -->
            <?php if(!empty($skills['Consulting'])): ?>
            <div class="bg-card p-10 rounded-xl border border-white/5 md:col-span-2" data-aos="fade-up" data-aos-delay="100">
                <h3 class="font-serif text-2xl font-bold text-gold-500 mb-6">Consulting & Areas of Specialization</h3>
                <ul class="space-y-4 text-muted grid grid-cols-1 md:grid-cols-2 gap-x-8">
                    <?php foreach($skills['Consulting'] as $skill): ?>
                    <li class="flex items-start">
                        <i class="fas fa-check text-gold-500 mt-1 mr-3"></i>
                        <span><?= htmlspecialchars($skill['skill_name']) ?></span>
                    </li>
                    <?php endforeach; ?>
                </ul>
            </div>
            <?php endif; ?>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
