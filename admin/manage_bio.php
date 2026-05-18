<?php
require_once 'includes/auth.php';

// Fetch current bio data
$stmt = $pdo->query("SELECT * FROM bio ORDER BY id ASC LIMIT 1");
$bio = $stmt->fetch();

$success = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $content_html = $_POST['content_html'] ?? '';

    if (empty($content_html)) {
        $error = "Bio content is required.";
    } else {
        if ($bio) {
            $update = $pdo->prepare("UPDATE bio SET content_html=? WHERE id=?");
            $update->execute([$content_html, $bio['id']]);
        } else {
            $insert = $pdo->prepare("INSERT INTO bio (content_html) VALUES (?)");
            $insert->execute([$content_html]);
        }
        $success = "Bio updated successfully.";
        // Refresh data
        $stmt = $pdo->query("SELECT * FROM bio ORDER BY id ASC LIMIT 1");
        $bio = $stmt->fetch();
    }
}

include 'includes/admin_header.php';
include 'includes/admin_sidebar.php';
?>

<main class="flex-1 p-8 admin-content bg-background">
    <div class="max-w-5xl mx-auto">
        
        <div class="mb-8 border-b border-white/10 pb-4">
            <h1 class="font-serif text-3xl font-bold text-white">Manage Bio / About Text</h1>
            <p class="text-muted text-sm mt-1">Update the HTML content of the biography section.</p>
        </div>

        <?php if($success): ?>
            <div class="bg-green-500/10 border border-green-500/50 text-green-500 p-4 rounded-lg mb-6"><?= $success ?></div>
        <?php endif; ?>
        <?php if($error): ?>
            <div class="bg-red-500/10 border border-red-500/50 text-red-500 p-4 rounded-lg mb-6"><?= $error ?></div>
        <?php endif; ?>

        <div class="bg-card border border-white/5 rounded-xl p-6">
            <form method="POST">
                <div class="mb-6">
                    <label class="block text-xs uppercase tracking-wider text-muted font-bold mb-2">HTML Content</label>
                    <textarea name="content_html" rows="15" class="w-full bg-surface border border-white/10 rounded px-4 py-3 text-white focus:outline-none focus:border-gold-500 font-mono text-sm leading-relaxed" required><?= htmlspecialchars($bio['content_html'] ?? '') ?></textarea>
                    <p class="text-xs text-muted mt-2">You can use standard HTML tags like &lt;p&gt;, &lt;strong&gt;, &lt;ul&gt;, etc.</p>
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
