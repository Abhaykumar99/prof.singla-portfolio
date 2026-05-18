<?php
require_once 'includes/auth.php';

$success = '';
$error = '';

// Handle Updates
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_education'])) {
    try {
        $pdo->beginTransaction();
        foreach ($_POST['edu'] as $id => $item) {
            $update = $pdo->prepare("UPDATE education SET degree=?, institution=?, year=?, display_order=? WHERE id=?");
            $update->execute([$item['degree'], $item['institution'], $item['year'], $item['display_order'], $id]);
        }
        $pdo->commit();
        $success = "Education entries updated successfully.";
    } catch(Exception $e) {
        $pdo->rollBack();
        $error = "Error updating entries: " . $e->getMessage();
    }
}

// Handle Add New
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_education'])) {
    $degree = $_POST['new_degree'] ?? '';
    $institution = $_POST['new_institution'] ?? '';
    $year = $_POST['new_year'] ?? '';
    $display_order = $_POST['new_order'] ?? 0;

    if (!empty($degree) && !empty($institution)) {
        $insert = $pdo->prepare("INSERT INTO education (degree, institution, year, display_order) VALUES (?, ?, ?, ?)");
        $insert->execute([$degree, $institution, $year, $display_order]);
        $success = "New education entry added successfully.";
    }
}

// Handle Delete
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $delete = $pdo->prepare("DELETE FROM education WHERE id=?");
    $delete->execute([$id]);
    $success = "Entry deleted.";
}

// Fetch education
$stmt = $pdo->query("SELECT * FROM education ORDER BY display_order ASC");
$education = $stmt->fetchAll();

include 'includes/admin_header.php';
include 'includes/admin_sidebar.php';
?>

<main class="flex-1 p-8 admin-content bg-background">
    <div class="max-w-6xl mx-auto">
        
        <div class="flex justify-between items-center mb-8 border-b border-white/10 pb-4">
            <div>
                <h1 class="font-serif text-3xl font-bold text-white">Manage Education</h1>
                <p class="text-muted text-sm mt-1">Update academic qualifications shown in the personal profile.</p>
            </div>
            <button onclick="document.getElementById('addForm').classList.toggle('hidden')" class="px-6 py-2 bg-gold-500 text-background font-bold text-sm uppercase tracking-widest hover:bg-gold-400 transition-colors rounded">
                + Add New Entry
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
            <h3 class="font-serif text-xl font-bold text-white mb-4">Add New Education</h3>
            <form method="POST" class="flex flex-wrap gap-4 items-end">
                <div class="flex-1 min-w-[200px]">
                    <label class="block text-xs uppercase tracking-wider text-muted font-bold mb-2">Degree / Subject</label>
                    <input type="text" name="new_degree" class="w-full bg-surface border border-white/10 rounded px-4 py-2 text-white focus:outline-none focus:border-gold-500" required>
                </div>
                <div class="flex-1 min-w-[200px]">
                    <label class="block text-xs uppercase tracking-wider text-muted font-bold mb-2">Institution</label>
                    <input type="text" name="new_institution" class="w-full bg-surface border border-white/10 rounded px-4 py-2 text-white focus:outline-none focus:border-gold-500" required>
                </div>
                <div class="w-32">
                    <label class="block text-xs uppercase tracking-wider text-muted font-bold mb-2">Year</label>
                    <input type="text" name="new_year" class="w-full bg-surface border border-white/10 rounded px-4 py-2 text-white focus:outline-none focus:border-gold-500" required>
                </div>
                <div class="w-24">
                    <label class="block text-xs uppercase tracking-wider text-muted font-bold mb-2">Order</label>
                    <input type="number" name="new_order" value="0" class="w-full bg-surface border border-white/10 rounded px-4 py-2 text-white focus:outline-none focus:border-gold-500" required>
                </div>
                <button type="submit" name="add_education" class="px-6 py-2 h-[42px] bg-gold-500 text-background font-bold text-sm uppercase tracking-widest hover:bg-gold-400 transition-colors rounded">
                    Save
                </button>
            </form>
        </div>

        <!-- Update Form -->
        <div class="bg-card border border-white/5 rounded-xl overflow-hidden">
            <form method="POST">
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-navy-800 border-b border-white/10 text-xs uppercase tracking-wider text-muted">
                                <th class="py-4 px-6 font-medium">Degree / Subject</th>
                                <th class="py-4 px-6 font-medium">Institution</th>
                                <th class="py-4 px-6 font-medium">Year</th>
                                <th class="py-4 px-6 font-medium">Display Order</th>
                                <th class="py-4 px-6 font-medium text-right">Action</th>
                            </tr>
                        </thead>
                        <tbody class="text-sm">
                            <?php foreach($education as $edu): ?>
                                <tr class="border-b border-white/5 hover:bg-navy-800/50 transition-colors">
                                    <td class="py-3 px-6">
                                        <input type="text" name="edu[<?= $edu['id'] ?>][degree]" value="<?= htmlspecialchars($edu['degree']) ?>" class="w-full bg-surface border border-white/10 rounded px-3 py-1.5 text-white focus:outline-none focus:border-gold-500" required>
                                    </td>
                                    <td class="py-3 px-6">
                                        <input type="text" name="edu[<?= $edu['id'] ?>][institution]" value="<?= htmlspecialchars($edu['institution']) ?>" class="w-full bg-surface border border-white/10 rounded px-3 py-1.5 text-white focus:outline-none focus:border-gold-500" required>
                                    </td>
                                    <td class="py-3 px-6 w-32">
                                        <input type="text" name="edu[<?= $edu['id'] ?>][year]" value="<?= htmlspecialchars($edu['year']) ?>" class="w-full bg-surface border border-white/10 rounded px-3 py-1.5 text-white focus:outline-none focus:border-gold-500" required>
                                    </td>
                                    <td class="py-3 px-6 w-32">
                                        <input type="number" name="edu[<?= $edu['id'] ?>][display_order]" value="<?= htmlspecialchars($edu['display_order']) ?>" class="w-full bg-surface border border-white/10 rounded px-3 py-1.5 text-white focus:outline-none focus:border-gold-500" required>
                                    </td>
                                    <td class="py-3 px-6 text-right">
                                        <a href="?delete=<?= $edu['id'] ?>" onclick="return confirm('Are you sure you want to delete this entry?');" class="text-red-400 hover:text-red-300 text-xs uppercase tracking-widest font-bold"><i class="fas fa-trash"></i></a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                <div class="p-6 border-t border-white/5 bg-navy-900/50 text-right">
                    <button type="submit" name="update_education" class="px-8 py-3 bg-gold-500 text-background font-bold text-sm uppercase tracking-widest hover:bg-gold-400 transition-colors rounded">
                        Update All Entries
                    </button>
                </div>
            </form>
        </div>

    </div>
</main>
</div>
</body>
</html>
