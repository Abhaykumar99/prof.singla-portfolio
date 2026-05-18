<?php
require_once 'includes/auth.php';

$success = '';
$error = '';

// Handle Updates
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_testimonials'])) {
    try {
        $pdo->beginTransaction();
        foreach ($_POST['tests'] as $id => $item) {
            $update = $pdo->prepare("UPDATE testimonials SET quote=?, name=?, initials=?, designation=?, display_order=? WHERE id=?");
            $update->execute([$item['quote'], $item['name'], $item['initials'], $item['designation'], $item['display_order'], $id]);
        }
        $pdo->commit();
        $success = "Testimonials updated successfully.";
    } catch(Exception $e) {
        $pdo->rollBack();
        $error = "Error updating testimonials: " . $e->getMessage();
    }
}

// Handle Add New
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_testimonial'])) {
    $quote = $_POST['new_quote'] ?? '';
    $name = $_POST['new_name'] ?? '';
    $initials = $_POST['new_initials'] ?? '';
    $designation = $_POST['new_designation'] ?? '';
    $display_order = $_POST['new_order'] ?? 0;

    if (!empty($quote) && !empty($name)) {
        $insert = $pdo->prepare("INSERT INTO testimonials (quote, name, initials, designation, display_order) VALUES (?, ?, ?, ?, ?)");
        $insert->execute([$quote, $name, $initials, $designation, $display_order]);
        $success = "New testimonial added successfully.";
    }
}

// Handle Delete
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $delete = $pdo->prepare("DELETE FROM testimonials WHERE id=?");
    $delete->execute([$id]);
    $success = "Testimonial deleted.";
}

// Fetch testimonials
$stmt = $pdo->query("SELECT * FROM testimonials ORDER BY display_order ASC");
$testimonials = $stmt->fetchAll();

include 'includes/admin_header.php';
include 'includes/admin_sidebar.php';
?>

<main class="flex-1 p-8 admin-content bg-background">
    <div class="max-w-7xl mx-auto">
        
        <div class="flex justify-between items-center mb-8 border-b border-white/10 pb-4">
            <div>
                <h1 class="font-serif text-3xl font-bold text-white">Manage Testimonials</h1>
                <p class="text-muted text-sm mt-1">Update the quotes and recommendations shown on the homepage.</p>
            </div>
            <button onclick="document.getElementById('addForm').classList.toggle('hidden')" class="px-6 py-2 bg-gold-500 text-background font-bold text-sm uppercase tracking-widest hover:bg-gold-400 transition-colors rounded">
                + Add Testimonial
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
            <h3 class="font-serif text-xl font-bold text-white mb-4">Add New Testimonial</h3>
            <form method="POST" class="flex flex-col gap-4">
                <div>
                    <label class="block text-xs uppercase tracking-wider text-muted font-bold mb-2">Quote</label>
                    <textarea name="new_quote" rows="3" class="w-full bg-surface border border-white/10 rounded px-4 py-2 text-white focus:outline-none focus:border-gold-500" required></textarea>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                    <div class="md:col-span-2">
                        <label class="block text-xs uppercase tracking-wider text-muted font-bold mb-2">Name</label>
                        <input type="text" name="new_name" class="w-full bg-surface border border-white/10 rounded px-4 py-2 text-white focus:outline-none focus:border-gold-500" required>
                    </div>
                    <div>
                        <label class="block text-xs uppercase tracking-wider text-muted font-bold mb-2">Initials</label>
                        <input type="text" name="new_initials" placeholder="e.g. MS" class="w-full bg-surface border border-white/10 rounded px-4 py-2 text-white focus:outline-none focus:border-gold-500" required>
                    </div>
                    <div>
                        <label class="block text-xs uppercase tracking-wider text-muted font-bold mb-2">Order</label>
                        <input type="number" name="new_order" value="0" class="w-full bg-surface border border-white/10 rounded px-4 py-2 text-white focus:outline-none focus:border-gold-500" required>
                    </div>
                </div>
                <div>
                    <label class="block text-xs uppercase tracking-wider text-muted font-bold mb-2">Designation / Role</label>
                    <input type="text" name="new_designation" class="w-full bg-surface border border-white/10 rounded px-4 py-2 text-white focus:outline-none focus:border-gold-500" required>
                </div>
                <div class="text-right">
                    <button type="submit" name="add_testimonial" class="px-6 py-2 bg-gold-500 text-background font-bold text-sm uppercase tracking-widest hover:bg-gold-400 transition-colors rounded">
                        Save Testimonial
                    </button>
                </div>
            </form>
        </div>

        <!-- Update Form -->
        <div class="bg-card border border-white/5 rounded-xl overflow-hidden">
            <form method="POST">
                <div class="p-6">
                    <?php foreach($testimonials as $item): ?>
                        <div class="mb-6 pb-6 border-b border-white/5 last:border-0 last:mb-0 last:pb-0">
                            <div class="flex justify-between items-start mb-4">
                                <h4 class="text-lg font-bold text-white"><span class="w-8 h-8 rounded-full bg-navy-800 text-gold-500 inline-flex items-center justify-center text-xs mr-2 border border-white/10"><?= htmlspecialchars($item['initials']) ?></span> <?= htmlspecialchars($item['name']) ?></h4>
                                <a href="?delete=<?= $item['id'] ?>" onclick="return confirm('Delete this testimonial?');" class="text-red-400 hover:text-red-300 text-xs uppercase tracking-widest font-bold"><i class="fas fa-trash"></i> Delete</a>
                            </div>
                            
                            <div class="mb-4">
                                <label class="block text-xs text-muted font-bold mb-1">Quote</label>
                                <textarea name="tests[<?= $item['id'] ?>][quote]" rows="2" class="w-full bg-surface border border-white/10 rounded px-3 py-2 text-white focus:outline-none focus:border-gold-500" required><?= htmlspecialchars($item['quote']) ?></textarea>
                            </div>
                            <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                                <div class="md:col-span-2">
                                    <label class="block text-xs text-muted font-bold mb-1">Name</label>
                                    <input type="text" name="tests[<?= $item['id'] ?>][name]" value="<?= htmlspecialchars($item['name']) ?>" class="w-full bg-surface border border-white/10 rounded px-3 py-2 text-white focus:outline-none focus:border-gold-500" required>
                                </div>
                                <div>
                                    <label class="block text-xs text-muted font-bold mb-1">Initials</label>
                                    <input type="text" name="tests[<?= $item['id'] ?>][initials]" value="<?= htmlspecialchars($item['initials']) ?>" class="w-full bg-surface border border-white/10 rounded px-3 py-2 text-white focus:outline-none focus:border-gold-500" required>
                                </div>
                                <div>
                                    <label class="block text-xs text-muted font-bold mb-1">Order</label>
                                    <input type="number" name="tests[<?= $item['id'] ?>][display_order]" value="<?= htmlspecialchars($item['display_order']) ?>" class="w-full bg-surface border border-white/10 rounded px-3 py-2 text-white focus:outline-none focus:border-gold-500" required>
                                </div>
                            </div>
                            <div class="mt-4">
                                <label class="block text-xs text-muted font-bold mb-1">Designation</label>
                                <input type="text" name="tests[<?= $item['id'] ?>][designation]" value="<?= htmlspecialchars($item['designation']) ?>" class="w-full bg-surface border border-white/10 rounded px-3 py-2 text-white focus:outline-none focus:border-gold-500" required>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
                <div class="p-6 border-t border-white/5 bg-navy-900/50 text-right">
                    <button type="submit" name="update_testimonials" class="px-8 py-3 bg-gold-500 text-background font-bold text-sm uppercase tracking-widest hover:bg-gold-400 transition-colors rounded">
                        Update All Testimonials
                    </button>
                </div>
            </form>
        </div>

    </div>
</main>
</div>
</body>
</html>
