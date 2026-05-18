<?php
require_once 'includes/auth.php';

$success = '';
$error = '';

// Handle Updates
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_social'])) {
    try {
        $pdo->beginTransaction();
        foreach ($_POST['social'] as $id => $item) {
            $update = $pdo->prepare("UPDATE social_links SET platform=?, url=?, icon_class=? WHERE id=?");
            $update->execute([$item['platform'], $item['url'], $item['icon_class'], $id]);
        }
        $pdo->commit();
        $success = "Social links updated successfully.";
    } catch(Exception $e) {
        $pdo->rollBack();
        $error = "Error updating social links: " . $e->getMessage();
    }
}

// Handle Add New
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_social'])) {
    $platform = $_POST['new_platform'] ?? '';
    $url = $_POST['new_url'] ?? '';
    $icon_class = $_POST['new_icon'] ?? 'fas fa-link';

    if (!empty($platform) && !empty($url)) {
        $insert = $pdo->prepare("INSERT INTO social_links (platform, url, icon_class) VALUES (?, ?, ?)");
        $insert->execute([$platform, $url, $icon_class]);
        $success = "New social link added successfully.";
    }
}

// Handle Delete
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $delete = $pdo->prepare("DELETE FROM social_links WHERE id=?");
    $delete->execute([$id]);
    $success = "Social link deleted.";
}

// Fetch social links
$stmt = $pdo->query("SELECT * FROM social_links ORDER BY id ASC");
$social_links = $stmt->fetchAll();

include 'includes/admin_header.php';
include 'includes/admin_sidebar.php';
?>

<main class="flex-1 p-8 admin-content bg-background">
    <div class="max-w-6xl mx-auto">
        
        <div class="flex justify-between items-center mb-8 border-b border-white/10 pb-4">
            <div>
                <h1 class="font-serif text-3xl font-bold text-white">Manage Social Links</h1>
                <p class="text-muted text-sm mt-1">Update social media profile links displayed in the footer.</p>
            </div>
            <button onclick="document.getElementById('addForm').classList.toggle('hidden')" class="px-6 py-2 bg-gold-500 text-background font-bold text-sm uppercase tracking-widest hover:bg-gold-400 transition-colors rounded">
                + Add Social Link
            </button>
        </div>

        <?php if($success): ?>
            <div class="bg-green-500/10 border border-green-500/50 text-green-500 p-4 rounded-lg mb-6"><?= $success ?></div>
        <?php endif; ?>
        <?php if($error): ?>
            <div class="bg-red-500/10 border border-red-500/50 text-red-500 p-4 rounded-lg mb-6"><?= $error ?></div>
        <?php endif; ?>

        <!-- Add New Form -->
        <div id="addForm" class="bg-card border border-white/5 rounded-xl p-6 mb-8 hidden">
            <h3 class="font-serif text-xl font-bold text-white mb-4">Add New Social Link</h3>
            <form method="POST" class="flex flex-wrap gap-4 items-end">
                <div class="flex-1 min-w-[200px]">
                    <label class="block text-xs uppercase tracking-wider text-muted font-bold mb-2">Platform Name</label>
                    <input type="text" name="new_platform" placeholder="e.g. LinkedIn" class="w-full bg-surface border border-white/10 rounded px-4 py-2 text-white focus:outline-none focus:border-gold-500" required>
                </div>
                <div class="flex-[2] min-w-[300px]">
                    <label class="block text-xs uppercase tracking-wider text-muted font-bold mb-2">Profile URL</label>
                    <input type="url" name="new_url" placeholder="https://" class="w-full bg-surface border border-white/10 rounded px-4 py-2 text-white focus:outline-none focus:border-gold-500" required>
                </div>
                <div class="flex-1 min-w-[150px]">
                    <label class="block text-xs uppercase tracking-wider text-muted font-bold mb-2">Icon (FontAwesome)</label>
                    <input type="text" name="new_icon" placeholder="fab fa-linkedin-in" class="w-full bg-surface border border-white/10 rounded px-4 py-2 text-white focus:outline-none focus:border-gold-500" required>
                </div>
                <button type="submit" name="add_social" class="px-6 py-2 h-[42px] bg-gold-500 text-background font-bold text-sm uppercase tracking-widest hover:bg-gold-400 transition-colors rounded">
                    Save
                </button>
            </form>
        </div>

        <!-- Update Form -->
        <div class="bg-card border border-white/5 rounded-xl overflow-hidden">
            <form method="POST">
                <div class="p-6">
                    <?php if(empty($social_links)): ?>
                        <div class="text-center text-muted py-8">No social links found.</div>
                    <?php endif; ?>
                    <?php foreach($social_links as $item): ?>
                        <div class="mb-6 pb-6 border-b border-white/5 last:border-0 last:mb-0 last:pb-0">
                            <div class="flex justify-between items-start mb-4">
                                <h4 class="text-lg font-bold text-white"><i class="<?= htmlspecialchars($item['icon_class']) ?> text-gold-500 mr-2"></i> <?= htmlspecialchars($item['platform']) ?></h4>
                                <a href="?delete=<?= $item['id'] ?>" onclick="return confirm('Delete this link?');" class="text-red-400 hover:text-red-300 text-xs uppercase tracking-widest font-bold"><i class="fas fa-trash"></i> Delete</a>
                            </div>
                            
                            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                                <div>
                                    <label class="block text-xs text-muted font-bold mb-1">Platform</label>
                                    <input type="text" name="social[<?= $item['id'] ?>][platform]" value="<?= htmlspecialchars($item['platform']) ?>" class="w-full bg-surface border border-white/10 rounded px-3 py-2 text-white focus:outline-none focus:border-gold-500" required>
                                </div>
                                <div>
                                    <label class="block text-xs text-muted font-bold mb-1">URL</label>
                                    <input type="url" name="social[<?= $item['id'] ?>][url]" value="<?= htmlspecialchars($item['url']) ?>" class="w-full bg-surface border border-white/10 rounded px-3 py-2 text-white focus:outline-none focus:border-gold-500" required>
                                </div>
                                <div>
                                    <label class="block text-xs text-muted font-bold mb-1">Icon Class</label>
                                    <input type="text" name="social[<?= $item['id'] ?>][icon_class]" value="<?= htmlspecialchars($item['icon_class']) ?>" class="w-full bg-surface border border-white/10 rounded px-3 py-2 text-white focus:outline-none focus:border-gold-500" required>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
                <?php if(!empty($social_links)): ?>
                <div class="p-6 border-t border-white/5 bg-navy-900/50 text-right">
                    <button type="submit" name="update_social" class="px-8 py-3 bg-gold-500 text-background font-bold text-sm uppercase tracking-widest hover:bg-gold-400 transition-colors rounded">
                        Update All Links
                    </button>
                </div>
                <?php endif; ?>
            </form>
        </div>

    </div>
</main>
</div>
</body>
</html>
