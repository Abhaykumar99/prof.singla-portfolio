<?php
require_once 'includes/auth.php';

// Fetch current hero data
$stmt = $pdo->query("SELECT * FROM hero ORDER BY id ASC LIMIT 1");
$hero = $stmt->fetch();

$success = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'] ?? '';
    $tagline = $_POST['tagline'] ?? '';
    $designation = $_POST['designation'] ?? '';
    $institution = $_POST['institution'] ?? '';
    $profile_image = $_POST['profile_image'] ?? '';

    if (empty($name) || empty($tagline)) {
        $error = "Name and Tagline are required.";
    } else {
        if ($hero) {
            $update = $pdo->prepare("UPDATE hero SET name=?, tagline=?, designation=?, institution=?, profile_image=? WHERE id=?");
            $update->execute([$name, $tagline, $designation, $institution, $profile_image, $hero['id']]);
        } else {
            $insert = $pdo->prepare("INSERT INTO hero (name, tagline, designation, institution, profile_image) VALUES (?, ?, ?, ?, ?)");
            $insert->execute([$name, $tagline, $designation, $institution, $profile_image]);
        }
        $success = "Hero section updated successfully.";
        // Refresh data
        $stmt = $pdo->query("SELECT * FROM hero ORDER BY id ASC LIMIT 1");
        $hero = $stmt->fetch();
    }
}

include 'includes/admin_header.php';
include 'includes/admin_sidebar.php';
?>

<main class="flex-1 p-8 admin-content bg-background">
    <div class="max-w-4xl mx-auto">
        
        <div class="mb-8 border-b border-white/10 pb-4">
            <h1 class="font-serif text-3xl font-bold text-white">Manage Hero Section</h1>
            <p class="text-muted text-sm mt-1">Update the main homepage introduction.</p>
        </div>

        <?php if($success): ?>
            <div class="bg-green-500/10 border border-green-500/50 text-green-500 p-4 rounded-lg mb-6"><?= $success ?></div>
        <?php endif; ?>
        <?php if($error): ?>
            <div class="bg-red-500/10 border border-red-500/50 text-red-500 p-4 rounded-lg mb-6"><?= $error ?></div>
        <?php endif; ?>

        <div class="bg-card border border-white/5 rounded-xl p-6">
            <form method="POST">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                    <div>
                        <label class="block text-xs uppercase tracking-wider text-muted font-bold mb-2">Name</label>
                        <input type="text" name="name" value="<?= htmlspecialchars($hero['name'] ?? '') ?>" class="w-full bg-surface border border-white/10 rounded px-4 py-2 text-white focus:outline-none focus:border-gold-500" required>
                    </div>
                    <div>
                        <label class="block text-xs uppercase tracking-wider text-muted font-bold mb-2">Designation</label>
                        <input type="text" name="designation" value="<?= htmlspecialchars($hero['designation'] ?? '') ?>" class="w-full bg-surface border border-white/10 rounded px-4 py-2 text-white focus:outline-none focus:border-gold-500">
                    </div>
                </div>
                
                <div class="mb-6">
                    <label class="block text-xs uppercase tracking-wider text-muted font-bold mb-2">Tagline</label>
                    <input type="text" name="tagline" value="<?= htmlspecialchars($hero['tagline'] ?? '') ?>" class="w-full bg-surface border border-white/10 rounded px-4 py-2 text-white focus:outline-none focus:border-gold-500" required>
                </div>
                
                <div class="mb-6">
                    <label class="block text-xs uppercase tracking-wider text-muted font-bold mb-2">Institution</label>
                    <input type="text" name="institution" value="<?= htmlspecialchars($hero['institution'] ?? '') ?>" class="w-full bg-surface border border-white/10 rounded px-4 py-2 text-white focus:outline-none focus:border-gold-500">
                </div>

                <div class="mb-6">
                    <label class="block text-xs uppercase tracking-wider text-muted font-bold mb-2">Profile Image URL</label>
                    <input type="text" name="profile_image" value="<?= htmlspecialchars($hero['profile_image'] ?? '') ?>" class="w-full bg-surface border border-white/10 rounded px-4 py-2 text-white focus:outline-none focus:border-gold-500">
                    <?php if(!empty($hero['profile_image'])): ?>
                        <div class="mt-4">
                            <img src="<?= htmlspecialchars($hero['profile_image']) ?>" alt="Preview" class="w-32 h-32 object-cover rounded-full border-4 border-gold-500 shadow-gold">
                        </div>
                    <?php endif; ?>
                </div>

                <button type="submit" class="px-8 py-3 bg-gold-500 text-background font-bold text-sm uppercase tracking-widest hover:bg-gold-400 transition-colors rounded">
                    Save Changes
                </button>
            </form>
        </div>

    </div>
</main>
</div>
</body>
</html>
