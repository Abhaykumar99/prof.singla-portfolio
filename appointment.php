<?php
require_once 'includes/db.php';

$success = false;
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = htmlspecialchars(trim($_POST['name'] ?? ''));
    $email = htmlspecialchars(trim($_POST['email'] ?? ''));
    $phone = htmlspecialchars(trim($_POST['phone'] ?? ''));
    $service = htmlspecialchars(trim($_POST['service'] ?? ''));
    $date = htmlspecialchars(trim($_POST['date'] ?? ''));
    $message = htmlspecialchars(trim($_POST['message'] ?? ''));
    
    if (empty($name) || empty($email) || empty($phone) || empty($service) || empty($date)) {
        $error = "Please fill in all required fields.";
    } else {
        try {
            $stmt = $pdo->prepare("INSERT INTO appointments (name, email, phone, service, appointment_date, message) VALUES (?, ?, ?, ?, ?, ?)");
            $stmt->execute([$name, $email, $phone, $service, $date, $message]);
            $success = true;
        } catch(PDOException $e) {
            $error = "There was an error saving your appointment request. Please try again later.";
        }
    }
}

include 'includes/header.php';
?>

<!-- Page Header -->
<section class="pt-32 pb-16 bg-surface border-b border-white/5">
    <div class="max-w-7xl mx-auto px-6 text-center" data-aos="fade-up">
        <span class="text-gold-500 font-sans tracking-[0.2em] uppercase text-xs font-semibold">Booking</span>
        <h1 class="font-serif text-4xl md:text-6xl font-bold text-white mt-4 mb-4">Schedule a Consultation</h1>
        <div class="flex items-center justify-center space-x-2 text-sm text-muted">
            <a href="index.php" class="hover:text-gold-500 transition-colors">Home</a>
            <span>/</span>
            <span class="text-white">Book</span>
        </div>
    </div>
</section>

<section class="py-24 bg-background">
    <div class="max-w-4xl mx-auto px-6">
        <div class="bg-card rounded-2xl border border-white/5 overflow-hidden shadow-2xl" data-aos="fade-up">
            <div class="bg-hero-gradient p-10 text-center border-b border-white/10">
                <h3 class="font-serif text-3xl font-bold text-white mb-2">Request an Appointment</h3>
                <p class="text-gold-500 font-light">Fill out the form below and we will contact you to confirm the time and date.</p>
            </div>
            
            <div class="p-8 md:p-12">
                <?php if($success): ?>
                    <div class="bg-green-500/10 border border-green-500/50 text-green-500 p-4 rounded-lg flex items-center mb-8">
                        <i class="fas fa-check-circle mr-3 text-xl"></i>
                        <div>Your appointment request has been submitted successfully. We will get back to you shortly.</div>
                    </div>
                <?php endif; ?>
                
                <?php if($error): ?>
                    <div class="bg-red-500/10 border border-red-500/50 text-red-500 p-4 rounded-lg flex items-center mb-8">
                        <i class="fas fa-exclamation-circle mr-3 text-xl"></i>
                        <div><?= $error ?></div>
                    </div>
                <?php endif; ?>

                <form method="POST" action="appointment.php" class="space-y-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-xs uppercase tracking-wider text-muted font-bold mb-2">Full Name *</label>
                            <input type="text" name="name" required class="w-full bg-surface border border-white/10 rounded-lg px-4 py-3 text-white focus:outline-none focus:border-gold-500 transition-colors">
                        </div>
                        <div>
                            <label class="block text-xs uppercase tracking-wider text-muted font-bold mb-2">Email Address *</label>
                            <input type="email" name="email" required class="w-full bg-surface border border-white/10 rounded-lg px-4 py-3 text-white focus:outline-none focus:border-gold-500 transition-colors">
                        </div>
                        <div>
                            <label class="block text-xs uppercase tracking-wider text-muted font-bold mb-2">Phone Number *</label>
                            <input type="tel" name="phone" required class="w-full bg-surface border border-white/10 rounded-lg px-4 py-3 text-white focus:outline-none focus:border-gold-500 transition-colors">
                        </div>
                        <div>
                            <label class="block text-xs uppercase tracking-wider text-muted font-bold mb-2">Preferred Date *</label>
                            <input type="date" name="date" required class="w-full bg-surface border border-white/10 rounded-lg px-4 py-3 text-white focus:outline-none focus:border-gold-500 transition-colors" style="color-scheme: dark;">
                        </div>
                    </div>
                    
                    <div>
                        <label class="block text-xs uppercase tracking-wider text-muted font-bold mb-2">Service / Subject *</label>
                        <select name="service" required class="w-full bg-surface border border-white/10 rounded-lg px-4 py-3 text-white focus:outline-none focus:border-gold-500 transition-colors">
                            <option value="" selected disabled class="text-gray-500">Select an option...</option>
                            <option value="Consulting Services">Management Consulting</option>
                            <option value="Process Re-engineering">Process Re-engineering</option>
                            <option value="Career Mentoring">Career Mentoring</option>
                            <option value="Corporate Training">Corporate Training / Workshop</option>
                            <option value="Other">Other</option>
                        </select>
                    </div>
                    
                    <div>
                        <label class="block text-xs uppercase tracking-wider text-muted font-bold mb-2">Additional Notes</label>
                        <textarea name="message" rows="4" placeholder="Briefly describe your requirements..." class="w-full bg-surface border border-white/10 rounded-lg px-4 py-3 text-white focus:outline-none focus:border-gold-500 transition-colors"></textarea>
                    </div>
                    
                    <div class="text-center pt-6">
                        <button type="submit" class="inline-block px-10 py-4 bg-gold-gradient text-background font-bold tracking-widest uppercase text-sm rounded hover:shadow-gold transition-all duration-300 transform hover:-translate-y-1 w-full md:w-auto">
                            Confirm Appointment Request
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
