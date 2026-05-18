<?php
require_once 'includes/auth.php';

$success = '';
$error = '';

// Handle Updates
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_faq'])) {
    try {
        $pdo->beginTransaction();
        foreach ($_POST['faqs'] as $id => $item) {
            $update = $pdo->prepare("UPDATE faq SET question=?, answer=?, display_order=? WHERE id=?");
            $update->execute([$item['question'], $item['answer'], $item['display_order'], $id]);
        }
        $pdo->commit();
        $success = "FAQ updated successfully.";
    } catch(Exception $e) {
        $pdo->rollBack();
        $error = "Error updating FAQ: " . $e->getMessage();
    }
}

// Handle Add New
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_faq'])) {
    $question = $_POST['new_question'] ?? '';
    $answer = $_POST['new_answer'] ?? '';
    $display_order = $_POST['new_order'] ?? 0;

    if (!empty($question) && !empty($answer)) {
        $insert = $pdo->prepare("INSERT INTO faq (question, answer, display_order) VALUES (?, ?, ?)");
        $insert->execute([$question, $answer, $display_order]);
        $success = "New FAQ added successfully.";
    }
}

// Handle Delete
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $delete = $pdo->prepare("DELETE FROM faq WHERE id=?");
    $delete->execute([$id]);
    $success = "FAQ deleted.";
}

// Fetch FAQ
$stmt = $pdo->query("SELECT * FROM faq ORDER BY display_order ASC");
$faqs = $stmt->fetchAll();

include 'includes/admin_header.php';
include 'includes/admin_sidebar.php';
?>

<main class="flex-1 p-8 admin-content bg-background">
    <div class="max-w-7xl mx-auto">
        
        <div class="flex justify-between items-center mb-8 border-b border-white/10 pb-4">
            <div>
                <h1 class="font-serif text-3xl font-bold text-white">Manage FAQ</h1>
                <p class="text-muted text-sm mt-1">Update Frequently Asked Questions on the homepage.</p>
            </div>
            <button onclick="document.getElementById('addForm').classList.toggle('hidden')" class="px-6 py-2 bg-gold-500 text-background font-bold text-sm uppercase tracking-widest hover:bg-gold-400 transition-colors rounded">
                + Add FAQ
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
            <h3 class="font-serif text-xl font-bold text-white mb-4">Add New Question</h3>
            <form method="POST" class="flex flex-col gap-4">
                <div>
                    <label class="block text-xs uppercase tracking-wider text-muted font-bold mb-2">Question</label>
                    <input type="text" name="new_question" class="w-full bg-surface border border-white/10 rounded px-4 py-2 text-white focus:outline-none focus:border-gold-500" required>
                </div>
                <div>
                    <label class="block text-xs uppercase tracking-wider text-muted font-bold mb-2">Answer</label>
                    <textarea name="new_answer" rows="3" class="w-full bg-surface border border-white/10 rounded px-4 py-2 text-white focus:outline-none focus:border-gold-500" required></textarea>
                </div>
                <div class="w-48">
                    <label class="block text-xs uppercase tracking-wider text-muted font-bold mb-2">Display Order</label>
                    <input type="number" name="new_order" value="0" class="w-full bg-surface border border-white/10 rounded px-4 py-2 text-white focus:outline-none focus:border-gold-500" required>
                </div>
                <div class="text-right">
                    <button type="submit" name="add_faq" class="px-6 py-2 bg-gold-500 text-background font-bold text-sm uppercase tracking-widest hover:bg-gold-400 transition-colors rounded">
                        Save FAQ
                    </button>
                </div>
            </form>
        </div>

        <!-- Update Form -->
        <div class="bg-card border border-white/5 rounded-xl overflow-hidden">
            <form method="POST">
                <div class="p-6">
                    <?php if(empty($faqs)): ?>
                        <div class="text-center text-muted py-8">No FAQs found. Add one above.</div>
                    <?php endif; ?>
                    <?php foreach($faqs as $item): ?>
                        <div class="mb-6 pb-6 border-b border-white/5 last:border-0 last:mb-0 last:pb-0">
                            <div class="flex justify-between items-start mb-4">
                                <h4 class="text-lg font-bold text-white">FAQ #<?= $item['id'] ?></h4>
                                <a href="?delete=<?= $item['id'] ?>" onclick="return confirm('Delete this FAQ?');" class="text-red-400 hover:text-red-300 text-xs uppercase tracking-widest font-bold"><i class="fas fa-trash"></i> Delete</a>
                            </div>
                            
                            <div class="mb-4">
                                <label class="block text-xs text-muted font-bold mb-1">Question</label>
                                <input type="text" name="faqs[<?= $item['id'] ?>][question]" value="<?= htmlspecialchars($item['question']) ?>" class="w-full bg-surface border border-white/10 rounded px-3 py-2 text-white focus:outline-none focus:border-gold-500" required>
                            </div>
                            <div class="mb-4">
                                <label class="block text-xs text-muted font-bold mb-1">Answer</label>
                                <textarea name="faqs[<?= $item['id'] ?>][answer]" rows="2" class="w-full bg-surface border border-white/10 rounded px-3 py-2 text-white focus:outline-none focus:border-gold-500" required><?= htmlspecialchars($item['answer']) ?></textarea>
                            </div>
                            <div class="w-48">
                                <label class="block text-xs text-muted font-bold mb-1">Display Order</label>
                                <input type="number" name="faqs[<?= $item['id'] ?>][display_order]" value="<?= htmlspecialchars($item['display_order']) ?>" class="w-full bg-surface border border-white/10 rounded px-3 py-2 text-white focus:outline-none focus:border-gold-500" required>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
                <?php if(!empty($faqs)): ?>
                <div class="p-6 border-t border-white/5 bg-navy-900/50 text-right">
                    <button type="submit" name="update_faq" class="px-8 py-3 bg-gold-500 text-background font-bold text-sm uppercase tracking-widest hover:bg-gold-400 transition-colors rounded">
                        Update All FAQs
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
