<?php
require_once 'includes/db.php';

$success = false;
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = htmlspecialchars(trim($_POST['name'] ?? ''));
    $email = htmlspecialchars(trim($_POST['email'] ?? ''));
    $subject = htmlspecialchars(trim($_POST['subject'] ?? ''));
    $message = htmlspecialchars(trim($_POST['message'] ?? ''));
    
    if (empty($name) || empty($email) || empty($subject) || empty($message)) {
        $error = "Please fill in all required fields.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Please enter a valid email address.";
    } else {
        try {
            $stmt = $pdo->prepare("INSERT INTO contact_submissions (full_name, email, subject, message) VALUES (?, ?, ?, ?)");
            $stmt->execute([$name, $email, $subject, $message]);
            $success = true;
        } catch(PDOException $e) {
            $error = "There was an error saving your message. Please try again later.";
        }
    }
}

// Fetch Contact Info
$stmtInfo = $pdo->query("SELECT * FROM contact_info ORDER BY display_order ASC");
$contactInfo = $stmtInfo->fetchAll();

// Fetch Social Links
$stmtSocial = $pdo->query("SELECT * FROM social_links ORDER BY id ASC");
$socialLinks = $stmtSocial->fetchAll();

include 'includes/header.php';
?>

<!-- Page Header -->
<section class="pt-32 pb-16 bg-surface border-b border-white/5">
    <div class="max-w-7xl mx-auto px-6 text-center" data-aos="fade-up">
        <span class="text-gold-500 font-sans tracking-[0.2em] uppercase text-xs font-semibold">Connect</span>
        <h1 class="font-serif text-4xl md:text-6xl font-bold text-white mt-4 mb-4">Contact Us</h1>
        <div class="flex items-center justify-center space-x-2 text-sm text-muted">
            <a href="index.php" class="hover:text-gold-500 transition-colors">Home</a>
            <span>/</span>
            <span class="text-white">Contact</span>
        </div>
    </div>
</section>

<section class="py-24 bg-background">
    <div class="max-w-7xl mx-auto px-6">
        <div class="flex flex-col lg:flex-row gap-16">
            <div class="w-full lg:w-5/12" data-aos="fade-right">
                <div class="bg-card p-10 rounded-2xl border border-white/5 h-full">
                    <h3 class="font-serif text-3xl font-bold text-white mb-6">Get in Touch</h3>
                    <p class="text-muted mb-10 leading-relaxed">Have a question about our services or want to discuss a specific consulting need? Reach out today.</p>
                    
                    <div class="space-y-8">
                        <?php foreach($contactInfo as $info): ?>
                        <div class="flex items-start group">
                            <div class="w-12 h-12 rounded-full bg-navy-800 flex items-center justify-center flex-shrink-0 group-hover:bg-gold-500 transition-colors duration-300">
                                <i class="<?= htmlspecialchars($info['icon_class']) ?> text-lg text-gold-500 group-hover:text-background transition-colors duration-300"></i>
                            </div>
                            <div class="ml-6">
                                <h6 class="font-bold text-white mb-1"><?= htmlspecialchars($info['field_label']) ?></h6>
                                <p class="text-muted text-sm leading-relaxed mb-1">
                                    <?php if($info['link_prefix']): ?>
                                        <a href="<?= htmlspecialchars($info['link_prefix'] . $info['field_value']) ?>" class="hover:text-gold-500 transition-colors"><?= htmlspecialchars($info['field_value']) ?></a>
                                    <?php else: ?>
                                        <?= htmlspecialchars($info['field_value']) ?>
                                    <?php endif; ?>
                                </p>
                            </div>
                        </div>
                        <?php endforeach; ?>

                        <div class="flex items-center space-x-4 pt-4 border-t border-white/10">
                            <?php foreach($socialLinks as $social): ?>
                            <a href="<?= htmlspecialchars($social['url']) ?>" target="_blank" class="w-10 h-10 rounded-full border border-white/20 flex items-center justify-center hover:bg-gold-500 hover:border-gold-500 text-white hover:text-background transition-all duration-300">
                                <i class="<?= htmlspecialchars($social['icon_class']) ?>"></i>
                            </a>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="w-full lg:w-7/12" data-aos="fade-left" data-aos-delay="100">
                <h3 class="font-serif text-3xl font-bold text-white mb-8">Send a Message</h3>
                
                <?php if($success): ?>
                    <div class="bg-green-500/10 border border-green-500/50 text-green-500 p-4 rounded-lg flex items-center mb-8">
                        <i class="fas fa-check-circle mr-3 text-xl"></i>
                        <div>Your message has been sent successfully. We will get back to you soon.</div>
                    </div>
                <?php endif; ?>
                
                <?php if($error): ?>
                    <div class="bg-red-500/10 border border-red-500/50 text-red-500 p-4 rounded-lg flex items-center mb-8">
                        <i class="fas fa-exclamation-circle mr-3 text-xl"></i>
                        <div><?= $error ?></div>
                    </div>
                <?php endif; ?>

                <form method="POST" action="contact.php" class="space-y-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label for="name" class="block text-xs uppercase tracking-wider text-muted font-bold mb-2">Your Name *</label>
                            <input type="text" id="name" name="name" required class="w-full bg-surface border border-white/10 rounded-lg px-4 py-3 text-white focus:outline-none focus:border-gold-500 transition-colors">
                        </div>
                        <div>
                            <label for="email" class="block text-xs uppercase tracking-wider text-muted font-bold mb-2">Your Email *</label>
                            <input type="email" id="email" name="email" required class="w-full bg-surface border border-white/10 rounded-lg px-4 py-3 text-white focus:outline-none focus:border-gold-500 transition-colors">
                        </div>
                    </div>
                    <div>
                        <label for="subject" class="block text-xs uppercase tracking-wider text-muted font-bold mb-2">Subject *</label>
                        <input type="text" id="subject" name="subject" required class="w-full bg-surface border border-white/10 rounded-lg px-4 py-3 text-white focus:outline-none focus:border-gold-500 transition-colors">
                    </div>
                    <div>
                        <label for="message" class="block text-xs uppercase tracking-wider text-muted font-bold mb-2">Message *</label>
                        <textarea id="message" name="message" rows="5" required class="w-full bg-surface border border-white/10 rounded-lg px-4 py-3 text-white focus:outline-none focus:border-gold-500 transition-colors"></textarea>
                    </div>
                    <div>
                        <button type="submit" class="inline-block px-10 py-4 bg-gold-gradient text-background font-bold tracking-widest uppercase text-sm rounded hover:shadow-gold transition-all duration-300 transform hover:-translate-y-1">
                            Send Message <i class="fas fa-paper-plane ml-2"></i>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
