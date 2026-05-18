<?php
require_once 'includes/db.php';

// Fetch Research Projects
$stmtProjects = $pdo->query("SELECT * FROM research_projects ORDER BY display_order ASC");
$projects = $stmtProjects->fetchAll();

// Fetch Research Papers
$stmtPapers = $pdo->query("SELECT * FROM research_papers ORDER BY year DESC, display_order ASC");
$papers = $stmtPapers->fetchAll();

include 'includes/header.php';
?>

<!-- Page Header -->
<section class="pt-32 pb-16 bg-surface border-b border-white/5">
    <div class="max-w-7xl mx-auto px-6 text-center" data-aos="fade-up">
        <span class="text-gold-500 font-sans tracking-[0.2em] uppercase text-xs font-semibold">Academic Excellence</span>
        <h1 class="font-serif text-4xl md:text-6xl font-bold text-white mt-4 mb-4">Research & Publications</h1>
        <div class="flex items-center justify-center space-x-2 text-sm text-muted">
            <a href="index.php" class="hover:text-gold-500 transition-colors">Home</a>
            <span>/</span>
            <span class="text-white">Research & Publications</span>
        </div>
    </div>
</section>

<!-- SECTION: RESEARCH PROJECTS -->
<section class="py-24 bg-background border-b border-white/5">
    <div class="max-w-7xl mx-auto px-6">
        <div class="text-center mb-16" data-aos="fade-up">
            <h2 class="font-serif text-3xl md:text-4xl font-bold text-white">Research Projects</h2>
            <div class="w-16 h-1 bg-gold-500 mx-auto mt-6"></div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            <?php foreach($projects as $index => $project): ?>
            <div class="bg-card p-8 rounded-xl border border-white/5 hover:border-gold-500/50 transition-colors <?= (count($projects) % 3 !== 0 && $index === count($projects) - 1) ? 'lg:col-span-2' : '' ?>" data-aos="fade-up" data-aos-delay="<?= 100 * ($index + 1) ?>">
                <?php if(strpos(strtolower($project['title']), 'ibm') !== false || stripos($project['organisation'], 'ibm') !== false): ?>
                <div class="flex items-start">
                    <i class="fas fa-trophy text-gold-500 text-3xl mt-1 mr-5"></i>
                    <div>
                        <span class="text-xs uppercase tracking-widest text-gold-500 font-bold mb-2 block"><?= htmlspecialchars($project['organisation']) ?></span>
                        <h3 class="font-serif text-2xl font-bold text-white"><?= htmlspecialchars($project['title']) ?></h3>
                    </div>
                </div>
                <?php else: ?>
                <span class="text-xs uppercase tracking-widest text-gold-500 font-bold mb-4 block"><?= htmlspecialchars($project['organisation']) ?></span>
                <h3 class="font-serif text-xl font-bold text-white mb-4"><?= htmlspecialchars($project['title']) ?></h3>
                <?php endif; ?>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- SECTION: DOCTORAL GUIDANCE -->
<section class="py-24 bg-surface border-b border-white/5">
    <div class="max-w-7xl mx-auto px-6">
        <div class="flex flex-col lg:flex-row gap-16 items-center">
            <div class="w-full lg:w-4/12" data-aos="fade-right">
                <h2 class="font-serif text-3xl md:text-4xl font-bold text-white mb-6">Doctoral (Ph.D.) Guidance</h2>
                <div class="w-16 h-1 bg-gold-500 mb-8"></div>
                <div class="flex flex-col gap-6">
                    <div class="flex items-center gap-4">
                        <div class="w-16 h-16 rounded-full bg-navy-800 flex items-center justify-center border border-gold-500/30">
                            <span class="font-serif text-2xl text-gold-500 font-bold">13</span>
                        </div>
                        <span class="text-white font-semibold uppercase tracking-wider text-sm">Completed PhDs</span>
                    </div>
                    <div class="flex items-center gap-4">
                        <div class="w-16 h-16 rounded-full bg-navy-800 flex items-center justify-center border border-gold-500/30">
                            <span class="font-serif text-2xl text-gold-500 font-bold">3</span>
                        </div>
                        <span class="text-white font-semibold uppercase tracking-wider text-sm">Currently Registered</span>
                    </div>
                    <div class="flex items-center gap-4">
                        <div class="w-16 h-16 rounded-full bg-navy-800 flex items-center justify-center border border-gold-500/30">
                            <span class="font-serif text-lg text-gold-500 font-bold">1200+</span>
                        </div>
                        <span class="text-white font-semibold uppercase tracking-wider text-sm">MBA Dissertations Guided</span>
                    </div>
                </div>
            </div>
            <div class="w-full lg:w-8/12" data-aos="fade-left">
                <h3 class="font-serif text-2xl font-bold text-gold-500 mb-6">Selected Scholars</h3>
                <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-4 text-muted">
                    <div class="flex items-center"><i class="fas fa-user-graduate text-gold-500/50 mr-3 text-sm"></i> Dr. Rajesh Bheda (2002)</div>
                    <div class="flex items-center"><i class="fas fa-user-graduate text-gold-500/50 mr-3 text-sm"></i> Dr. Ahmad Ali Mohammed (2004)</div>
                    <div class="flex items-center"><i class="fas fa-user-graduate text-gold-500/50 mr-3 text-sm"></i> Dr. C.S. Arora</div>
                    <div class="flex items-center"><i class="fas fa-user-graduate text-gold-500/50 mr-3 text-sm"></i> Dr. Reena Sethi (2007)</div>
                    <div class="flex items-center"><i class="fas fa-user-graduate text-gold-500/50 mr-3 text-sm"></i> Dr. Harman Preet Singh (2011)</div>
                    <div class="flex items-center"><i class="fas fa-user-graduate text-gold-500/50 mr-3 text-sm"></i> Dr. Mojtaba Pour Salimi (2012)</div>
                    <div class="flex items-center"><i class="fas fa-user-graduate text-gold-500/50 mr-3 text-sm"></i> Dr. Anuj K. Srivastava (2016)</div>
                    <div class="flex items-center"><i class="fas fa-user-graduate text-gold-500/50 mr-3 text-sm"></i> Dr. Navneet Kr. Sharma (2017)</div>
                    <div class="flex items-center"><i class="fas fa-user-graduate text-gold-500/50 mr-3 text-sm"></i> Dr. Sandeep Goyal (2018)</div>
                    <div class="flex items-center"><i class="fas fa-user-graduate text-gold-500/50 mr-3 text-sm"></i> Dr. Apoorv Durga (2018)</div>
                    <div class="flex items-center"><i class="fas fa-user-graduate text-gold-500/50 mr-3 text-sm"></i> Dr. Virander Kumar (2019)</div>
                    <div class="flex items-center"><i class="fas fa-user-graduate text-gold-500/50 mr-3 text-sm"></i> Dr. Apeksha Hooda (2021)</div>
                    <div class="flex items-center"><i class="fas fa-user-graduate text-gold-500/50 mr-3 text-sm"></i> Dr. Praveen Kumar (2022)</div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- SECTION: PUBLICATIONS (BOOKS & PAPERS) -->
<section class="py-24 bg-background border-b border-white/5">
    <div class="max-w-7xl mx-auto px-6">
        <div class="text-center mb-16" data-aos="fade-up">
            <h2 class="font-serif text-3xl md:text-4xl font-bold text-white">Publications</h2>
            <div class="w-16 h-1 bg-gold-500 mx-auto mt-6 mb-4"></div>
            <p class="text-muted text-sm uppercase tracking-widest">42 Total Articles & 2 Complete Texts</p>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-12">
            <!-- Books -->
            <div class="lg:col-span-1" data-aos="fade-right">
                <div class="bg-card p-10 rounded-xl border border-white/5 h-full">
                    <h3 class="font-serif text-2xl font-bold text-gold-500 mb-8 flex items-center">
                        <i class="fas fa-book mr-4"></i> Published Books
                    </h3>
                    <ul class="space-y-8">
                        <li class="relative pl-6 border-l-2 border-gold-500/30">
                            <div class="absolute w-3 h-3 bg-gold-500 rounded-full -left-[7px] top-1.5"></div>
                            <h4 class="text-white font-bold mb-1">MIS in Public Sector</h4>
                            <p class="text-muted text-sm">Delhi: Puja Publishers, 1992</p>
                        </li>
                        <li class="relative pl-6 border-l-2 border-gold-500/30">
                            <div class="absolute w-3 h-3 bg-gold-500 rounded-full -left-[7px] top-1.5"></div>
                            <h4 class="text-white font-bold mb-1">Digital Business: Concepts and Applications</h4>
                            <p class="text-muted text-sm">New Delhi: Galgotia, 2021</p>
                        </li>
                    </ul>
                </div>
            </div>

            <!-- Selected Papers -->
            <div class="lg:col-span-2" data-aos="fade-left">
                <h3 class="font-serif text-2xl font-bold text-white mb-8">Selected Research Articles</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <?php foreach($papers as $paper): ?>
                    <div class="p-6 bg-navy-800 rounded-lg border border-white/5">
                        <span class="text-gold-500 text-xs font-bold uppercase tracking-widest block mb-2"><?= htmlspecialchars($paper['year']) ?></span>
                        <p class="text-white text-sm leading-relaxed">"<?= htmlspecialchars($paper['title']) ?>", <?= htmlspecialchars($paper['publisher']) ?></p>
                        <?php if($paper['award_label']): ?>
                        <span class="mt-2 inline-block text-[10px] uppercase tracking-widest bg-gold-500/10 text-gold-500 px-2 py-1 rounded border border-gold-500/20"><?= htmlspecialchars($paper['award_label']) ?></span>
                        <?php endif; ?>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- SECTION: RECENT PRESENTATIONS & OUTREACH -->
<section class="py-24 bg-surface">
    <div class="max-w-7xl mx-auto px-6">
        <div class="text-center mb-16" data-aos="fade-up">
            <h2 class="font-serif text-3xl md:text-4xl font-bold text-white">Recent Presentations & Outreach</h2>
            <div class="w-16 h-1 bg-gold-500 mx-auto mt-6"></div>
        </div>

        <div class="relative border-l border-gold-500/30 pl-8 ml-4 md:ml-0 space-y-12 max-w-4xl mx-auto">
            <div class="relative" data-aos="fade-up">
                <div class="absolute w-4 h-4 bg-gold-500 rounded-full -left-[41px] top-1.5 shadow-[0_0_10px_rgba(200,164,93,0.5)]"></div>
                <h3 class="font-serif text-xl font-bold text-white">Resource Person & Administrative Training (2022)</h3>
                <p class="text-muted mt-2">UGC-Human Resource Development Centre on "MIS and Emerging Technologies" and "Re-engineering at Work" for University of Delhi.</p>
            </div>
            
            <div class="relative" data-aos="fade-up">
                <div class="absolute w-4 h-4 bg-gold-500 rounded-full -left-[41px] top-1.5 shadow-[0_0_10px_rgba(200,164,93,0.5)]"></div>
                <h3 class="font-serif text-xl font-bold text-white">Chief Guest & Webinar Speaker (2020)</h3>
                <p class="text-muted mt-2">MAIMS International Conference on "Impact of Digitization on Education" and Webinar on "Virtual Teaching" at Ramanujan College.</p>
            </div>
            
            <div class="relative" data-aos="fade-up">
                <div class="absolute w-4 h-4 bg-gold-500 rounded-full -left-[41px] top-1.5 shadow-[0_0_10px_rgba(200,164,93,0.5)]"></div>
                <h3 class="font-serif text-xl font-bold text-white">Keynote Speaker & FDP Speaker (2019)</h3>
                <p class="text-muted mt-2">"Technological Intervention in Business and Management" at Gauhati University and FDP on MOOCs on "IT and Research" at Sri Aurobindo College.</p>
            </div>
            
            <div class="relative" data-aos="fade-up">
                <div class="absolute w-4 h-4 bg-gold-500 rounded-full -left-[41px] top-1.5 shadow-[0_0_10px_rgba(200,164,93,0.5)]"></div>
                <h3 class="font-serif text-xl font-bold text-white">Round Table & Skill Enhancement (2017)</h3>
                <p class="text-muted mt-2">Speaker at Round Table on "Building World Class Universities" by QS Rankings & O.P. Jindal Global University, and Talk at Ramanujan College.</p>
            </div>
            
            <div class="relative" data-aos="fade-up">
                <div class="absolute w-4 h-4 bg-gold-500 rounded-full -left-[41px] top-1.5 shadow-[0_0_10px_rgba(200,164,93,0.5)]"></div>
                <h3 class="font-serif text-xl font-bold text-white">Directors' Round Table (2014)</h3>
                <p class="text-muted mt-2">"Vision 2025" at 5th Indian Management Conclave.</p>
            </div>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
