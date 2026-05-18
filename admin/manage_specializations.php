<?php
require_once 'includes/auth.php';

$success = '';
$error = '';

// Handle Updates
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_specs'])) {
    try {
        $pdo->beginTransaction();
        foreach ($_POST['specs'] as $id => $item) {
            $update = $pdo->prepare("UPDATE specializations SET title=?, description=?, icon_class=?, display_order=? WHERE id=?");
            $update->execute([$item['title'], $item['description'], $item['icon_class'], $item['display_order'], $id]);
        }
        $pdo->commit();
        $success = "Specializations updated successfully.";
    } catch(Exception $e) {
        $pdo->rollBack();
        $error = "Error updating specializations: " . $e->getMessage();
    }
}

// Handle Add New
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_spec'])) {
    $title = $_POST['new_title'] ?? '';
    $description = $_POST['new_description'] ?? '';
    $icon_class = $_POST['new_icon_class'] ?? 'fas fa-star';
    $display_order = $_POST['new_order'] ?? 0;

    if (!empty($title)) {
        $insert = $pdo->prepare("INSERT INTO specializations (title, description, icon_class, display_order) VALUES (?, ?, ?, ?)");
        $insert->execute([$title, $description, $icon_class, $display_order]);
        $success = "New specialization added successfully.";
    }
}

// Handle Delete
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $delete = $pdo->prepare("DELETE FROM specializations WHERE id=?");
    $delete->execute([$id]);
    $success = "Specialization deleted.";
}

// Fetch specializations
$stmt = $pdo->query("SELECT * FROM specializations ORDER BY display_order ASC");
$specs = $stmt->fetchAll();

include 'includes/admin_header.php';
include 'includes/admin_sidebar.php';
?>

<main class="flex-1 p-8 admin-content bg-background">
    <div class="max-w-7xl mx-auto">
        
        <div class="flex justify-between items-center mb-8 border-b border-white/10 pb-4">
            <div>
                <h1 class="font-serif text-3xl font-bold text-white">Manage Specializations</h1>
                <p class="text-muted text-sm mt-1">Update the expertise cards shown on the homepage.</p>
            </div>
            <button onclick="document.getElementById('addForm').classList.toggle('hidden')" class="px-6 py-2 bg-gold-500 text-background font-bold text-sm uppercase tracking-widest hover:bg-gold-400 transition-colors rounded">
                + Add New Expertise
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
            <h3 class="font-serif text-xl font-bold text-white mb-4">Add New Specialization</h3>
            <form method="POST" class="flex flex-col gap-4">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs uppercase tracking-wider text-muted font-bold mb-2">Title</label>
                        <input type="text" name="new_title" class="w-full bg-surface border border-white/10 rounded px-4 py-2 text-white focus:outline-none focus:border-gold-500" required>
                    </div>
                    <div>
                        <label class="block text-xs uppercase tracking-wider text-muted font-bold mb-2">Icon Class (FontAwesome)</label>
                        <input type="text" name="new_icon_class" placeholder="fas fa-laptop-code" class="w-full bg-surface border border-white/10 rounded px-4 py-2 text-white focus:outline-none focus:border-gold-500" required>
                    </div>
                </div>
                <div>
                    <label class="block text-xs uppercase tracking-wider text-muted font-bold mb-2">Description</label>
                    <textarea name="new_description" rows="2" class="w-full bg-surface border border-white/10 rounded px-4 py-2 text-white focus:outline-none focus:border-gold-500" required></textarea>
                </div>
                <div class="w-48">
                    <label class="block text-xs uppercase tracking-wider text-muted font-bold mb-2">Display Order</label>
                    <input type="number" name="new_order" value="0" class="w-full bg-surface border border-white/10 rounded px-4 py-2 text-white focus:outline-none focus:border-gold-500" required>
                </div>
                <div class="text-right">
                    <button type="submit" name="add_spec" class="px-6 py-2 bg-gold-500 text-background font-bold text-sm uppercase tracking-widest hover:bg-gold-400 transition-colors rounded">
                        Save Specialization
                    </button>
                </div>
            </form>
        </div>

        <!-- Update Form -->
        <div class="bg-card border border-white/5 rounded-xl overflow-hidden">
            <form method="POST">
                <div class="p-6">
                    <?php foreach($specs as $item): ?>
                        <div class="mb-6 pb-6 border-b border-white/5 last:border-0 last:mb-0 last:pb-0">
                            <div class="flex justify-between items-start mb-4">
                                <h4 class="text-lg font-bold text-white"><i class="<?= htmlspecialchars($item['icon_class']) ?> text-gold-500 mr-2"></i> <?= htmlspecialchars($item['title']) ?></h4>
                                <a href="?delete=<?= $item['id'] ?>" onclick="return confirm('Delete this specialization?');" class="text-red-400 hover:text-red-300 text-xs uppercase tracking-widest font-bold"><i class="fas fa-trash"></i> Delete</a>
                            </div>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                                <div>
                                    <label class="block text-xs text-muted font-bold mb-1">Title</label>
                                    <input type="text" name="specs[<?= $item['id'] ?>][title]" value="<?= htmlspecialchars($item['title']) ?>" class="w-full bg-surface border border-white/10 rounded px-3 py-2 text-white focus:outline-none focus:border-gold-500" required>
                                </div>
                                <div>
                                    <label class="block text-xs text-muted font-bold mb-1">Icon Class</label>
                                    <input type="text" name="specs[<?= $item['id'] ?>][icon_class]" value="<?= htmlspecialchars($item['icon_class']) ?>" class="w-full bg-surface border border-white/10 rounded px-3 py-2 text-white focus:outline-none focus:border-gold-500" required>
                                </div>
                            </div>
                            <div class="mb-4">
                                <label class="block text-xs text-muted font-bold mb-1">Description</label>
                                <textarea name="specs[<?= $item['id'] ?>][description]" rows="2" class="w-full bg-surface border border-white/10 rounded px-3 py-2 text-white focus:outline-none focus:border-gold-500" required><?= htmlspecialchars($item['description']) ?></textarea>
                            </div>
                            <div class="w-48">
                                <label class="block text-xs text-muted font-bold mb-1">Display Order</label>
                                <input type="number" name="specs[<?= $item['id'] ?>][display_order]" value="<?= htmlspecialchars($item['display_order']) ?>" class="w-full bg-surface border border-white/10 rounded px-3 py-2 text-white focus:outline-none focus:border-gold-500" required>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
                <div class="p-6 border-t border-white/5 bg-navy-900/50 text-right">
                    <button type="submit" name="update_specs" class="px-8 py-3 bg-gold-500 text-background font-bold text-sm uppercase tracking-widest hover:bg-gold-400 transition-colors rounded">
                        Update All Specializations
                    </button>
                </div>
            </form>
        </div>

    </div>
</main>
</div>
</body>
</html>
