<?php
require_once 'includes/auth.php';

$success = '';
$error = '';

// Handle Updates
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_services'])) {
    try {
        $pdo->beginTransaction();
        foreach ($_POST['services'] as $id => $item) {
            $update = $pdo->prepare("UPDATE services SET category=?, title=?, description=?, anchor_slug=?, display_order=? WHERE id=?");
            $update->execute([$item['category'], $item['title'], $item['description'], $item['anchor_slug'], $item['display_order'], $id]);
        }
        $pdo->commit();
        $success = "Services updated successfully.";
    } catch(Exception $e) {
        $pdo->rollBack();
        $error = "Error updating services: " . $e->getMessage();
    }
}

// Handle Add New
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_service'])) {
    $category = $_POST['new_category'] ?? '';
    $title = $_POST['new_title'] ?? '';
    $description = $_POST['new_description'] ?? '';
    $anchor_slug = $_POST['new_anchor_slug'] ?? '';
    $display_order = $_POST['new_order'] ?? 0;

    if (!empty($title)) {
        $insert = $pdo->prepare("INSERT INTO services (category, title, description, anchor_slug, display_order) VALUES (?, ?, ?, ?, ?)");
        $insert->execute([$category, $title, $description, $anchor_slug, $display_order]);
        $success = "New service added successfully.";
    }
}

// Handle Delete
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $delete = $pdo->prepare("DELETE FROM services WHERE id=?");
    $delete->execute([$id]);
    $success = "Service deleted.";
}

// Fetch services
$stmt = $pdo->query("SELECT * FROM services ORDER BY display_order ASC");
$services = $stmt->fetchAll();

include 'includes/admin_header.php';
include 'includes/admin_sidebar.php';
?>

<main class="flex-1 p-8 admin-content bg-background">
    <div class="max-w-7xl mx-auto">
        
        <div class="flex justify-between items-center mb-8 border-b border-white/10 pb-4">
            <div>
                <h1 class="font-serif text-3xl font-bold text-white">Manage Services</h1>
                <p class="text-muted text-sm mt-1">Update professional offerings and consulting services.</p>
            </div>
            <button onclick="document.getElementById('addForm').classList.toggle('hidden')" class="px-6 py-2 bg-gold-500 text-background font-bold text-sm uppercase tracking-widest hover:bg-gold-400 transition-colors rounded">
                + Add New Service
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
            <h3 class="font-serif text-xl font-bold text-white mb-4">Add New Service</h3>
            <form method="POST" class="flex flex-col gap-4">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs uppercase tracking-wider text-muted font-bold mb-2">Category (Badge)</label>
                        <input type="text" name="new_category" class="w-full bg-surface border border-white/10 rounded px-4 py-2 text-white focus:outline-none focus:border-gold-500" required>
                    </div>
                    <div>
                        <label class="block text-xs uppercase tracking-wider text-muted font-bold mb-2">Title</label>
                        <input type="text" name="new_title" class="w-full bg-surface border border-white/10 rounded px-4 py-2 text-white focus:outline-none focus:border-gold-500" required>
                    </div>
                </div>
                <div>
                    <label class="block text-xs uppercase tracking-wider text-muted font-bold mb-2">Description</label>
                    <textarea name="new_description" rows="3" class="w-full bg-surface border border-white/10 rounded px-4 py-2 text-white focus:outline-none focus:border-gold-500" required></textarea>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs uppercase tracking-wider text-muted font-bold mb-2">Anchor Slug (e.g. fms-edge)</label>
                        <input type="text" name="new_anchor_slug" class="w-full bg-surface border border-white/10 rounded px-4 py-2 text-white focus:outline-none focus:border-gold-500" required>
                    </div>
                    <div>
                        <label class="block text-xs uppercase tracking-wider text-muted font-bold mb-2">Display Order</label>
                        <input type="number" name="new_order" value="0" class="w-full bg-surface border border-white/10 rounded px-4 py-2 text-white focus:outline-none focus:border-gold-500" required>
                    </div>
                </div>
                <div class="text-right">
                    <button type="submit" name="add_service" class="px-6 py-2 bg-gold-500 text-background font-bold text-sm uppercase tracking-widest hover:bg-gold-400 transition-colors rounded">
                        Save Service
                    </button>
                </div>
            </form>
        </div>

        <!-- Update Form -->
        <div class="bg-card border border-white/5 rounded-xl overflow-hidden">
            <form method="POST">
                <div class="p-6">
                    <?php foreach($services as $item): ?>
                        <div class="mb-6 pb-6 border-b border-white/5 last:border-0 last:mb-0 last:pb-0">
                            <div class="flex justify-between items-start mb-4">
                                <h4 class="text-lg font-bold text-white">Service #<?= $item['id'] ?></h4>
                                <a href="?delete=<?= $item['id'] ?>" onclick="return confirm('Delete this service?');" class="text-red-400 hover:text-red-300 text-xs uppercase tracking-widest font-bold"><i class="fas fa-trash"></i> Delete</a>
                            </div>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                                <div>
                                    <label class="block text-xs text-muted font-bold mb-1">Category</label>
                                    <input type="text" name="services[<?= $item['id'] ?>][category]" value="<?= htmlspecialchars($item['category']) ?>" class="w-full bg-surface border border-white/10 rounded px-3 py-2 text-white focus:outline-none focus:border-gold-500" required>
                                </div>
                                <div>
                                    <label class="block text-xs text-muted font-bold mb-1">Title</label>
                                    <input type="text" name="services[<?= $item['id'] ?>][title]" value="<?= htmlspecialchars($item['title']) ?>" class="w-full bg-surface border border-white/10 rounded px-3 py-2 text-white focus:outline-none focus:border-gold-500" required>
                                </div>
                            </div>
                            <div class="mb-4">
                                <label class="block text-xs text-muted font-bold mb-1">Description</label>
                                <textarea name="services[<?= $item['id'] ?>][description]" rows="2" class="w-full bg-surface border border-white/10 rounded px-3 py-2 text-white focus:outline-none focus:border-gold-500" required><?= htmlspecialchars($item['description']) ?></textarea>
                            </div>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-xs text-muted font-bold mb-1">Anchor Slug</label>
                                    <input type="text" name="services[<?= $item['id'] ?>][anchor_slug]" value="<?= htmlspecialchars($item['anchor_slug']) ?>" class="w-full bg-surface border border-white/10 rounded px-3 py-2 text-white focus:outline-none focus:border-gold-500" required>
                                </div>
                                <div>
                                    <label class="block text-xs text-muted font-bold mb-1">Display Order</label>
                                    <input type="number" name="services[<?= $item['id'] ?>][display_order]" value="<?= htmlspecialchars($item['display_order']) ?>" class="w-full bg-surface border border-white/10 rounded px-3 py-2 text-white focus:outline-none focus:border-gold-500" required>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
                <div class="p-6 border-t border-white/5 bg-navy-900/50 text-right">
                    <button type="submit" name="update_services" class="px-8 py-3 bg-gold-500 text-background font-bold text-sm uppercase tracking-widest hover:bg-gold-400 transition-colors rounded">
                        Update All Services
                    </button>
                </div>
            </form>
        </div>

    </div>
</main>
</div>
</body>
</html>
