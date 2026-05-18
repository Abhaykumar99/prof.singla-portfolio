<?php
require_once 'includes/auth.php';

// Fetch quick stats for overview
$stmtPics = $pdo->query("SELECT COUNT(*) FROM gallery");
$totalGallery = $stmtPics->fetchColumn();

$stmtPapers = $pdo->query("SELECT COUNT(*) FROM research_papers");
$totalPapers = $stmtPapers->fetchColumn();

$stmtTesti = $pdo->query("SELECT COUNT(*) FROM testimonials");
$totalTestimonials = $stmtTesti->fetchColumn();

$stmtMsg = $pdo->query("SELECT COUNT(*) FROM contact_submissions WHERE is_read = 0");
$unreadMsgs = $stmtMsg->fetchColumn();

// Fetch recent messages
$stmtRecent = $pdo->query("SELECT * FROM contact_submissions ORDER BY submitted_at DESC LIMIT 5");
$recentMessages = $stmtRecent->fetchAll();

include 'includes/admin_header.php';
include 'includes/admin_sidebar.php';
?>

<!-- Main Content -->
<main class="flex-1 p-8 admin-content bg-background">
    <div class="max-w-6xl mx-auto">
        
        <div class="flex justify-between items-center mb-8">
            <div>
                <h1 class="font-serif text-3xl font-bold text-white">Dashboard Overview</h1>
                <p class="text-muted text-sm mt-1">Welcome back, Admin. Here is what's happening today.</p>
            </div>
            <a href="inbox.php" class="px-6 py-2 bg-gold-500 text-background font-bold text-sm uppercase tracking-widest hover:bg-gold-400 transition-colors rounded">
                View Inbox
            </a>
        </div>

        <!-- Stats Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-10">
            <div class="bg-card border border-white/5 p-6 rounded-xl flex items-center space-x-4">
                <div class="w-12 h-12 rounded-full bg-navy-800 flex items-center justify-center text-gold-500 text-xl border border-gold-500/20">
                    <i class="fas fa-images"></i>
                </div>
                <div>
                    <p class="text-xs uppercase tracking-widest text-muted font-bold">Gallery Photos</p>
                    <h3 class="font-serif text-2xl font-bold text-white"><?= $totalGallery ?></h3>
                </div>
            </div>
            
            <div class="bg-card border border-white/5 p-6 rounded-xl flex items-center space-x-4">
                <div class="w-12 h-12 rounded-full bg-navy-800 flex items-center justify-center text-gold-500 text-xl border border-gold-500/20">
                    <i class="fas fa-file-alt"></i>
                </div>
                <div>
                    <p class="text-xs uppercase tracking-widest text-muted font-bold">Research Papers</p>
                    <h3 class="font-serif text-2xl font-bold text-white"><?= $totalPapers ?></h3>
                </div>
            </div>
            
            <div class="bg-card border border-white/5 p-6 rounded-xl flex items-center space-x-4">
                <div class="w-12 h-12 rounded-full bg-navy-800 flex items-center justify-center text-gold-500 text-xl border border-gold-500/20">
                    <i class="fas fa-quote-left"></i>
                </div>
                <div>
                    <p class="text-xs uppercase tracking-widest text-muted font-bold">Testimonials</p>
                    <h3 class="font-serif text-2xl font-bold text-white"><?= $totalTestimonials ?></h3>
                </div>
            </div>
            
            <div class="bg-card border border-gold-500/30 p-6 rounded-xl flex items-center space-x-4 relative overflow-hidden">
                <div class="absolute right-0 top-0 w-2 h-full bg-gold-500"></div>
                <div class="w-12 h-12 rounded-full bg-navy-800 flex items-center justify-center text-gold-500 text-xl border border-gold-500/20">
                    <i class="fas fa-envelope"></i>
                </div>
                <div>
                    <p class="text-xs uppercase tracking-widest text-muted font-bold">Unread Messages</p>
                    <h3 class="font-serif text-2xl font-bold text-white"><?= $unreadMsgs ?></h3>
                </div>
            </div>
        </div>

        <!-- Recent Activity / Messages -->
        <div class="bg-card border border-white/5 rounded-xl overflow-hidden">
            <div class="p-6 border-b border-white/5 flex justify-between items-center">
                <h3 class="font-serif text-xl font-bold text-white"><i class="fas fa-history text-gold-500 mr-2"></i> Recent Contact Submissions</h3>
                <a href="inbox.php" class="text-xs uppercase tracking-widest text-gold-500 hover:text-white transition-colors font-bold">View All</a>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-navy-800 border-b border-white/10 text-xs uppercase tracking-wider text-muted">
                            <th class="py-4 px-6 font-medium">Date</th>
                            <th class="py-4 px-6 font-medium">Name</th>
                            <th class="py-4 px-6 font-medium">Subject</th>
                            <th class="py-4 px-6 font-medium text-right">Status</th>
                        </tr>
                    </thead>
                    <tbody class="text-sm">
                        <?php if(empty($recentMessages)): ?>
                            <tr><td colspan="4" class="text-center text-muted py-8">No messages found.</td></tr>
                        <?php endif; ?>
                        <?php foreach($recentMessages as $msg): ?>
                            <tr class="border-b border-white/5 hover:bg-navy-800/50 transition-colors">
                                <td class="py-4 px-6 text-muted"><?= date('M d, Y', strtotime($msg['submitted_at'])) ?></td>
                                <td class="py-4 px-6 text-white font-medium"><?= htmlspecialchars($msg['full_name']) ?></td>
                                <td class="py-4 px-6 text-muted"><?= htmlspecialchars($msg['subject']) ?></td>
                                <td class="py-4 px-6 text-right">
                                    <?php if($msg['is_read']): ?>
                                        <span class="inline-block px-3 py-1 bg-white/5 text-muted text-xs rounded-full border border-white/10">Read</span>
                                    <?php else: ?>
                                        <span class="inline-block px-3 py-1 bg-gold-500/10 text-gold-500 text-xs rounded-full border border-gold-500/20">New</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>

    </div>
</main>

</div> <!-- End flex wrapper from header -->
</body>
</html>
