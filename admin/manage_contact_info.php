<?php
require_once 'includes/auth.php';

$success = '';
$error = '';

// Handle Updates
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_contacts'])) {
    try {
        $pdo->beginTransaction();
        foreach ($_POST['contacts'] as $id => $item) {
            $update = $pdo->prepare("UPDATE contact_info SET field_label=?, field_value=?, icon_class=?, link_prefix=?, display_order=? WHERE id=?");
            $update->execute([$item['field_label'], $item['field_value'], $item['icon_class'], $item['link_prefix'], $item['display_order'], $id]);
        }
        $pdo->commit();
        $success = "Contact info updated successfully.";
    } catch(Exception $e) {
        $pdo->rollBack();
        $error = "Error updating contacts: " . $e->getMessage();
    }
}

// Fetch contact info
$stmt = $pdo->query("SELECT * FROM contact_info ORDER BY display_order ASC");
$contacts = $stmt->fetchAll();

include 'includes/admin_header.php';
include 'includes/admin_sidebar.php';
?>

<main class="flex-1 p-8 admin-content bg-background">
    <div class="max-w-6xl mx-auto">
        
        <div class="mb-8 border-b border-white/10 pb-4">
            <h1 class="font-serif text-3xl font-bold text-white">Manage Contact Information</h1>
            <p class="text-muted text-sm mt-1">Update phone numbers, email addresses, and physical locations.</p>
        </div>

        <?php if($success): ?>
            <div class="bg-green-500/10 border border-green-500/50 text-green-500 p-4 rounded-lg mb-6"><?= $success ?></div>
        <?php endif; ?>
        <?php if($error): ?>
            <div class="bg-red-500/10 border border-red-500/50 text-red-500 p-4 rounded-lg mb-6"><?= $error ?></div>
        <?php endif; ?>

        <div class="bg-card border border-white/5 rounded-xl overflow-hidden">
            <form method="POST">
                <div class="p-6">
                    <?php foreach($contacts as $item): ?>
                        <div class="mb-6 pb-6 border-b border-white/5 last:border-0 last:mb-0 last:pb-0">
                            <div class="flex items-center mb-4">
                                <i class="<?= htmlspecialchars($item['icon_class']) ?> text-gold-500 text-xl w-8 text-center mr-3"></i>
                                <h4 class="text-lg font-bold text-white"><?= htmlspecialchars($item['field_label']) ?></h4>
                            </div>
                            
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                                <div>
                                    <label class="block text-xs text-muted font-bold mb-1">Field Label</label>
                                    <input type="text" name="contacts[<?= $item['id'] ?>][field_label]" value="<?= htmlspecialchars($item['field_label']) ?>" class="w-full bg-surface border border-white/10 rounded px-3 py-2 text-white focus:outline-none focus:border-gold-500" required>
                                </div>
                                <div>
                                    <label class="block text-xs text-muted font-bold mb-1">Value (The actual address/phone/email)</label>
                                    <input type="text" name="contacts[<?= $item['id'] ?>][field_value]" value="<?= htmlspecialchars($item['field_value']) ?>" class="w-full bg-surface border border-white/10 rounded px-3 py-2 text-white focus:outline-none focus:border-gold-500" required>
                                </div>
                            </div>
                            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                                <div>
                                    <label class="block text-xs text-muted font-bold mb-1">Icon Class (FontAwesome)</label>
                                    <input type="text" name="contacts[<?= $item['id'] ?>][icon_class]" value="<?= htmlspecialchars($item['icon_class']) ?>" class="w-full bg-surface border border-white/10 rounded px-3 py-2 text-white focus:outline-none focus:border-gold-500" required>
                                </div>
                                <div>
                                    <label class="block text-xs text-muted font-bold mb-1">Link Prefix (e.g. mailto: or tel:)</label>
                                    <input type="text" name="contacts[<?= $item['id'] ?>][link_prefix]" value="<?= htmlspecialchars($item['link_prefix']) ?>" class="w-full bg-surface border border-white/10 rounded px-3 py-2 text-white focus:outline-none focus:border-gold-500">
                                </div>
                                <div>
                                    <label class="block text-xs text-muted font-bold mb-1">Display Order</label>
                                    <input type="number" name="contacts[<?= $item['id'] ?>][display_order]" value="<?= htmlspecialchars($item['display_order']) ?>" class="w-full bg-surface border border-white/10 rounded px-3 py-2 text-white focus:outline-none focus:border-gold-500" required>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
                <div class="p-6 border-t border-white/5 bg-navy-900/50 text-right">
                    <button type="submit" name="update_contacts" class="px-8 py-3 bg-gold-500 text-background font-bold text-sm uppercase tracking-widest hover:bg-gold-400 transition-colors rounded">
                        Update Contact Info
                    </button>
                </div>
            </form>
        </div>

    </div>
</main>
</div>
</body>
</html>
